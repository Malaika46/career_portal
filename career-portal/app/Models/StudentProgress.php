<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StudentProgress extends Model {
    protected $fillable = ['user_id','career_roadmap_step_id','is_completed','completed_at'];
    protected $casts = ['is_completed'=>'boolean','completed_at'=>'datetime'];
    public function user() { return $this->belongsTo(User::class); }
    public function step() { return $this->belongsTo(CareerRoadmapStep::class,'career_roadmap_step_id'); }
}
