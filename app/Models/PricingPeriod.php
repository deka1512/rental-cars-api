<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class PricingPeriod extends Model
{
 protected $fillable=['vehicle_pricing_rule_id','billing_unit','duration','base_price','included_kilometers','extra_kilometer_price','extra_hour_price','minimum_duration'];
 protected function casts():array{return ['base_price'=>'decimal:2','extra_kilometer_price'=>'decimal:2','extra_hour_price'=>'decimal:2'];}
 public function rule():BelongsTo{return $this->belongsTo(VehiclePricingRule::class,'vehicle_pricing_rule_id');}
}