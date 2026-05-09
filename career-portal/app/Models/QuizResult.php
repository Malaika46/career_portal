<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QuizResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'analysis',
        'recommended_career_ids',
        'scores',
    ];

    protected $casts = [
        'recommended_career_ids' => 'array',
        'scores'                 => 'array',
    ];

    /**
     * The user who took the quiz.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Recommended careers based on quiz result.
     */
    public function recommendedCareers()
    {
        $ids = $this->recommended_career_ids ?? [];
        return Career::whereIn('id', $ids)->get();
    }
}
