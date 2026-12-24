<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\{BelongsTo,HasMany};
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
class Vehicle extends Model
{
 use SoftDeletes,LogsActivity;
 protected $fillable=['vehicle_model_id','internal_code','registration_number','vin','year','color','seats','transmission','fuel_type','current_mileage','operational_status','has_driver_option','self_drive_allowed','is_published','description','features'];
 protected function casts():array{return ['features'=>'array','has_driver_option'=>'boolean','self_drive_allowed'=>'boolean','is_published'=>'boolean'];}
 public function model():BelongsTo{return $this->belongsTo(VehicleModel::class,'vehicle_model_id');}
 public function photos():HasMany{return $this->hasMany(VehiclePhoto::class);}
 public function documents():HasMany{return $this->hasMany(VehicleDocument::class);}
 public function pricingRules():HasMany{return $this->hasMany(VehiclePricingRule::class);}
 public function blockouts():HasMany{return $this->hasMany(VehicleBlockout::class);}
 public function reservations():HasMany{return $this->hasMany(ReservationVehicle::class);}
 public function statusHistories():HasMany{return $this->hasMany(VehicleStatusHistory::class);}
 public function getActivitylogOptions():LogOptions{return LogOptions::defaults()->logFillable()->logOnlyDirty();}
}