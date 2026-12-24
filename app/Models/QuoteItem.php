<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class QuoteItem extends Model
{
 protected $fillable=['quote_id','description','quantity','unit_price','total','metadata'];
 protected function casts():array{return ['quantity'=>'decimal:2','unit_price'=>'decimal:2','total'=>'decimal:2','metadata'=>'array'];}
 public function quote():BelongsTo{return $this->belongsTo(Quote::class);}
}