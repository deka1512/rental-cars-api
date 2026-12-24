<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Driver extends Model
{
 use SoftDeletes;
 protected $fillable=['first_name','last_name','phone','email','license_number','license_category','license_expires_at','date_of_birth','address','status','daily_cost','cost_currency','notes'];
 protected function casts():array{return ['license_expires_at'=>'date','date_of_birth'=>'date','daily_cost'=>'decimal:2'];}
 public function assignments():HasMany{return $this->hasMany(DriverAssignment::class);}
 public function documents():HasMany{return $this->hasMany(DriverDocument::class);}
}