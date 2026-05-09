<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail {
    use Notifiable;

    protected $fillable = ['name','email','phone','role','city','education_level','password'];
    protected $hidden   = ['password','remember_token'];
    protected $casts    = ['email_verified_at'=>'datetime'];

    public function quizResults()      { return $this->hasMany(QuizResult::class); }
    public function bookings()         { return $this->hasMany(Booking::class); }
    public function savedCareers()     { return $this->belongsToMany(Career::class, 'saved_careers'); }
    public function followedCareers()  { return $this->belongsToMany(Career::class, 'student_followed_careers'); }
    public function counselorProfile() { return $this->hasOne(Counselor::class); }
    public function progressRecords()  { return $this->hasMany(StudentProgress::class); }

    public function isAdmin()     { return $this->role === 'admin'; }
    public function isCounselor() { return $this->role === 'counselor'; }
    public function isStudent()   { return $this->role === 'student'; }

    public function getCareerProgressPercent($careerId) {
        $steps = CareerRoadmapStep::where('career_id',$careerId)->count();
        if (!$steps) return 0;
        $done = StudentProgress::where('user_id',$this->id)
            ->whereHas('step',fn($q)=>$q->where('career_id',$careerId))
            ->where('is_completed',true)->count();
        return round(($done/$steps)*100);
    }
}
