<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Payment extends Model
{
 protected $fillable=['reservation_id','payment_reference','currency_code','amount','payment_method','transaction_reference','status','paid_at','received_by','notes'];
 protected function casts():array{return ['amount'=>'decimal:2','paid_at'=>'datetime'];}
 public function reservation():BelongsTo{return $this->belongsTo(Reservation::class);}
}