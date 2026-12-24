<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class VehiclePhoto extends Model
{
 protected $fillable=['vehicle_id','path','alt_text','position','is_cover'];
 protected function casts():array{return ['is_cover'=>'boolean'];}
 public function vehicle():BelongsTo{return $this->belongsTo(Vehicle::class)->withTrashed();}
}