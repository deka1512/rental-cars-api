<?php
namespace App\Domain\Bookings\Services;

use App\Enums\RentalMode;
use App\Domain\Fleet\Services\VehicleAvailabilityService;use App\Domain\Pricing\Services\PricingCalculatorService;use App\Models\{Customer,Reservation,ReservationVehicle,Vehicle};use Illuminate\Support\Carbon;use Illuminate\Support\Facades\DB;use Illuminate\Support\Str;use Illuminate\Validation\ValidationException;
class BookingService
{
 public function __construct(private VehicleAvailabilityService $availability,private PricingCalculatorService $pricing,private BookingConfirmationPolicy $confirmationPolicy,private ReservationStatusService $statuses){}
 public function create(array $data,?int $actor=null):Reservation
 {
  return DB::transaction(function()use($data,$actor){
   if(!RentalMode::tryFrom($data['rental_mode']))throw ValidationException::withMessages(['rental_mode'=>'Mode de location invalide.']);\n   $startsAt=Carbon::parse($data['starts_at'])->utc();$endsAt=Carbon::parse($data['ends_at'])->utc();
   if(!$startsAt->lt($endsAt))throw ValidationException::withMessages(['ends_at'=>'Le retour doit être postérieur au départ.']);
   $customer=Customer::query()->findOrFail($data['customer_id']);$vehicle=Vehicle::query()->lockForUpdate()->findOrFail($data['vehicle_id']);
   $this->availability->assertAvailable($vehicle,$startsAt,$endsAt);
   if($data['rental_mode']==='with_driver'&&!$vehicle->has_driver_option)throw ValidationException::withMessages(['rental_mode'=>'Ce véhicule ne propose pas de chauffeur.']);
   if($data['rental_mode']==='self_drive'&&!$vehicle->self_drive_allowed)throw ValidationException::withMessages(['rental_mode'=>'La conduite sans chauffeur est interdite pour ce véhicule.']);
   $quote=$this->pricing->quote($vehicle,$data['rental_mode'],$startsAt,$endsAt,$data['billing_unit']??'day',(int)($data['duration']??1),$data['extra_ids']??[]);
   $reservation=Reservation::create(['reference'=>'RSV-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),'customer_id'=>$customer->id,'rental_mode'=>$data['rental_mode'],'status'=>'request_received','booking_source'=>$data['booking_source']??'backoffice','starts_at'=>$startsAt,'ends_at'=>$endsAt,'pickup_location'=>$data['pickup_location'],'return_location'=>$data['return_location']??$data['pickup_location'],'currency_code'=>$quote['currency_code'],'subtotal'=>$quote['total_amount'],'total_amount'=>$quote['total_amount'],'customer_notes'=>$data['customer_notes']??null,'created_by'=>$actor]);
   ReservationVehicle::create(['reservation_id'=>$reservation->id,'vehicle_id'=>$vehicle->id,'vehicle_pricing_rule_id'=>$quote['pricing_rule_id'],'pricing_snapshot'=>$quote['snapshot'],'included_kilometers'=>$quote['included_kilometers'],'base_amount'=>$quote['base_amount'],'extras_amount'=>$quote['extras_amount'],'discount_amount'=>'0.00','total_amount'=>$quote['total_amount']]);
   $reservation->statusHistories()->create(['to_status'=>'request_received','reason'=>'Création de la demande','changed_by'=>$actor,'changed_at'=>now()]);
   $reservation->load('customer');
   if($this->confirmationPolicy->allowsAutomaticConfirmation($reservation))$reservation=$this->statuses->transition($reservation,'confirmed',$actor,'Confirmation automatique : disponibilité validée et identité client renseignée.');
   return $reservation->load(['customer','vehicles.vehicle.model.brand']);
  },3);
 }
}
