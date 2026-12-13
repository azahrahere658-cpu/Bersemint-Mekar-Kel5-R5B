<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Promo extends Model {
    protected $fillable = ['code','name','type','value','min_order','start_date','end_date','is_active'];
    protected $casts = ['value'=>'integer','min_order'=>'integer','is_active'=>'boolean','start_date'=>'date','end_date'=>'date'];
}
