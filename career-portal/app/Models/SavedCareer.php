<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SavedCareer extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'career_id'];

    /**
     * The career that was saved.
     */
    public function career()
    {
        return $this->belongsTo(Career::class);
    }

    /**
     * The user who saved the career.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
