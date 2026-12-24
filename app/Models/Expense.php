<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Expense extends Model
{
 protected $fillable=['expense_category_id','reference','description','amount','currency_code','expense_date','payment_method','receipt_path','recorded_by'];
 protected function casts():array{return ['amount'=>'decimal:2','expense_date'=>'date'];}
 public function category():BelongsTo{return $this->belongsTo(ExpenseCategory::class,'expense_category_id');}
}