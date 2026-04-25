<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'content',
        'type',
        'options',
        'correct_answer',
        'points',
        'order',
    ];

    protected $casts = [
        'options'        => 'array',
        'correct_answer' => 'array',
        'points'         => 'integer',
        'order'          => 'integer',
    ];

    protected $hidden = ['correct_answer'];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
}
