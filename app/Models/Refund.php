<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Refund extends Model
{
 protected $fillable=['payment_id','amount','reason','status','refunded_at','processed_by'];
 protected function casts():array{return ['amount'=>'decimal:2','refunded_at'=>'datetime'];}
 public function payment():BelongsTo{return $this->belongsTo(Payment::class);}
}