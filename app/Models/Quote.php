<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo,HasMany};
class Quote extends Model
{
 protected $fillable=['reference','customer_id','reservation_id','status','currency_code','subtotal','discount_amount','total_amount','valid_until','notes','created_by'];
 protected function casts():array{return ['subtotal'=>'decimal:2','discount_amount'=>'decimal:2','total_amount'=>'decimal:2','valid_until'=>'date'];}
 public function customer():BelongsTo{return $this->belongsTo(Customer::class);}
 public function reservation():BelongsTo{return $this->belongsTo(Reservation::class);}
 public function items():HasMany{return $this->hasMany(QuoteItem::class);}
}