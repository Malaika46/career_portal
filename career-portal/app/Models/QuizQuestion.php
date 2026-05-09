<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class QuizQuestion extends Model {
    protected $fillable = ['question','category','options','order','is_active'];
    protected $casts = ['options'=>'array','is_active'=>'boolean'];
    public function scopeActive($q) { return $q->where('is_active',true)->orderBy('order'); }
}
