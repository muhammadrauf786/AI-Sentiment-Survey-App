<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'feedback',
        'sentiment_score',
        'keywords',
        'processed_at'
    ];

    protected $casts = [
        'keywords' => 'array',
        'sentiment_score' => 'float',
        'processed_at' => 'datetime',
    ];
}
