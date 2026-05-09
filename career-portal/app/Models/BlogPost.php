<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BlogPost extends Model {
    protected $fillable = ['user_id','title','slug','excerpt','content','category','cover_image','tags','status','views','published_at'];
    protected $casts = ['tags'=>'array','published_at'=>'datetime'];
    public function author() { return $this->belongsTo(User::class,'user_id'); }
    public function scopePublished($q) { return $q->where('status','published'); }
    public function incrementViews() { $this->increment('views'); }
}
