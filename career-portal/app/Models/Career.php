<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Career extends Model {
    protected $fillable = ['name','slug','category','description','overview','key_skills','subjects_needed',
        'min_salary','max_salary','international_salary','difficulty','years_to_complete',
        'top_universities_pk','job_titles','scope_in_pakistan','icon','is_featured','popularity_score'];
    protected $casts = ['key_skills'=>'array','subjects_needed'=>'array','top_universities_pk'=>'array',
        'job_titles'=>'array','is_featured'=>'boolean'];

    public function savedByUsers()    { return $this->belongsToMany(User::class, 'saved_careers'); }
    public function followedByUsers() { return $this->belongsToMany(User::class, 'student_followed_careers'); }
    public function roadmapSteps()    { return $this->hasMany(CareerRoadmapStep::class)->orderBy('step_order'); }

    public static function getCategories() {
        return ['Engineering','Medical','Business','Information Technology','Law','Arts & Design','Education','Media & Communication'];
    }

    // Education level difficulty mapping
    public static function getDifficultyByEducation($level) {
        return match($level) {
            'matric'        => ['easy'],
            'fsc','inter'   => ['easy','moderate'],
            'graduate','postgraduate','phd' => ['easy','moderate','hard'],
            default         => ['easy','moderate'],
        };
    }
}
