<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class VehicleDocument extends Model
{
 protected $fillable=['vehicle_id','document_type','document_number','issued_at','expires_at','file_path','status','notes'];
 protected function casts():array{return ['issued_at'=>'date','expires_at'=>'date'];}
 public function vehicle():BelongsTo{return $this->belongsTo(Vehicle::class)->withTrashed();}
}