<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class CustomerDocument extends Model
{
 protected $fillable=['customer_id','document_type','document_number','expires_at','file_path'];
 protected function casts():array{return ['expires_at'=>'date'];}
 public function customer():BelongsTo{return $this->belongsTo(Customer::class)->withTrashed();}
}