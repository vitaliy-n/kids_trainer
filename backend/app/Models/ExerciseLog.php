<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExerciseLog extends Model
{
    use HasFactory;

    protected $fillable = ['child_id', 'exercise_id', 'date', 'duration', 'rating'];

    protected $casts = [
        'date' => 'date',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }
}
