<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CareerRoadmapStep extends Model {
    protected $fillable = ['career_id','title','description','step_order','duration','resources'];
    public function career() { return $this->belongsTo(Career::class); }
    public function progressRecords() { return $this->hasMany(StudentProgress::class); }
    public function isCompletedBy($userId) {
        return $this->progressRecords()->where('user_id',$userId)->where('is_completed',true)->exists();
    }
}
