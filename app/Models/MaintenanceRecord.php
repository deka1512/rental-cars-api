<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class MaintenanceRecord extends Model
{
 protected $fillable=['vehicle_id','maintenance_type','status','provider','scheduled_at','completed_at','mileage','cost','currency_code','description'];
 protected function casts():array{return ['scheduled_at'=>'date','completed_at'=>'date','cost'=>'decimal:2'];}
 public function vehicle():BelongsTo{return $this->belongsTo(Vehicle::class)->withTrashed();}
}