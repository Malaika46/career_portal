<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Booking extends Model {
    protected $fillable = ['user_id','counselor_id','booking_date','booking_time','meeting_type',
        'student_message','status','fee','meeting_link','rating','review',
        'stripe_session_id','stripe_payment_intent','payment_status'];
    protected $casts = ['booking_date'=>'date'];
    public function user()      { return $this->belongsTo(User::class); }
    public function counselor() { return $this->belongsTo(Counselor::class); }
}
