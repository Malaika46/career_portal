<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Counselor extends Model {
    protected $fillable = ['user_id','title','bio','specialization','expertise_areas','experience_years',
        'session_fee','session_duration','availability','photo','linkedin','rating','total_sessions','is_active','is_verified'];
    protected $casts = ['expertise_areas'=>'array','availability'=>'array','is_active'=>'boolean','is_verified'=>'boolean'];
    public function user() { return $this->belongsTo(User::class); }
    public function bookings() { return $this->hasMany(Booking::class); }
}
