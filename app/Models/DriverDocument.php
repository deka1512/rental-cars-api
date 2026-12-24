<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class DriverDocument extends Model
{
 protected $fillable=['driver_id','document_type','file_path','expires_at'];
 protected function casts():array{return ['expires_at'=>'date'];}
 public function driver():BelongsTo{return $this->belongsTo(Driver::class)->withTrashed();}
}