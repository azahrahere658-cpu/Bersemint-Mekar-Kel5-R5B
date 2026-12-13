<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Expense extends Model {
    protected $fillable = ['title','amount','category','expense_date','note','user_id'];
    protected $casts = ['amount'=>'integer','expense_date'=>'date'];
    public function user() { return $this->belongsTo(User::class); }
}
