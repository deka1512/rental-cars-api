<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class ReservationVehicle extends Model
{
 protected $fillable=['reservation_id','vehicle_id','vehicle_pricing_rule_id','pricing_snapshot','included_kilometers','base_amount','extras_amount','discount_amount','total_amount'];
 protected function casts():array{return ['pricing_snapshot'=>'array','base_amount'=>'decimal:2','extras_amount'=>'decimal:2','discount_amount'=>'decimal:2','total_amount'=>'decimal:2'];}
 public function reservation():BelongsTo{return $this->belongsTo(Reservation::class);}
 public function vehicle():BelongsTo{return $this->belongsTo(Vehicle::class)->withTrashed();}
 public function pricingRule():BelongsTo{return $this->belongsTo(VehiclePricingRule::class,'vehicle_pricing_rule_id');}
}