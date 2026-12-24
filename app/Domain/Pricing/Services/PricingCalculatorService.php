<?php
namespace App\Domain\Pricing\Services;
use App\Models\{Vehicle,VehiclePricingRule};use Illuminate\Support\Carbon;use Illuminate\Validation\ValidationException;
class PricingCalculatorService
{
 public function quote(Vehicle $vehicle,string $mode,Carbon $from,Carbon $to,string $unit='day',int $duration=1,array $extraIds=[]):array
 {
  $rule=VehiclePricingRule::with(['periods','extras'])->where('vehicle_id',$vehicle->id)->where('rental_mode',$mode)->where('is_active',true)->where(fn($q)=>$q->whereNull('valid_from')->orWhereDate('valid_from','<=',$from))->where(fn($q)=>$q->whereNull('valid_until')->orWhereDate('valid_until','>=',$from))->orderByDesc('is_default')->first();
  if(!$rule)throw ValidationException::withMessages(['pricing'=>'Aucune grille tarifaire active pour ce véhicule et ce mode.']);
  $period=$rule->periods->first(fn($p)=>$p->billing_unit===$unit&&(int)$p->duration===$duration);
  if(!$period)throw ValidationException::withMessages(['pricing'=>'Aucun tarif ne correspond à cette durée.']);
  $extras=$rule->extras->where('is_active',true)->filter(fn($e)=>$e->is_mandatory||in_array($e->id,$extraIds));
  $extrasAmount='0.00';foreach($extras as $extra)$extrasAmount=bcadd($extrasAmount,(string)$extra->price,2);
  $base=(string)$period->base_price;$total=bcadd($base,$extrasAmount,2);
  return ['currency_code'=>$rule->currency_code,'pricing_rule_id'=>$rule->id,'base_amount'=>$base,'extras_amount'=>$extrasAmount,'total_amount'=>$total,'included_kilometers'=>$period->included_kilometers,'snapshot'=>['rule'=>$rule->only(['id','name','rental_mode','currency_code']),'period'=>$period->only(['billing_unit','duration','base_price','included_kilometers','extra_kilometer_price','extra_hour_price','minimum_duration']),'extras'=>$extras->map(fn($e)=>$e->only(['id','name','pricing_type','price']))->values()->all(),'calculated_at'=>now()->toISOString()]];
 }
}