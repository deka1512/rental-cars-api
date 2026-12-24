<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class PricingExtra extends Model
{
 protected $fillable=['vehicle_pricing_rule_id','name','description','pricing_type','price','is_mandatory','is_active'];
 protected function casts():array{return ['price'=>'decimal:2','is_mandatory'=>'boolean','is_active'=>'boolean'];}
 public function rule():BelongsTo{return $this->belongsTo(VehiclePricingRule::class,'vehicle_pricing_rule_id');}
}