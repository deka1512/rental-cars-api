<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class VehicleInspection extends Model
{
 protected $fillable=['reservation_id','vehicle_id','inspection_type','mileage','fuel_level','condition_snapshot','notes','inspected_by','inspected_at'];
 protected function casts():array{return ['condition_snapshot'=>'array','inspected_at'=>'datetime'];}
 public function reservation():BelongsTo{return $this->belongsTo(Reservation::class);}
 public function vehicle():BelongsTo{return $this->belongsTo(Vehicle::class)->withTrashed();}
}