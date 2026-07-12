<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduledExercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'child_id', 'exercise_id', 'plan_day_exercise_id',
        'scheduled_date', 'scheduled_time', 'duration_minutes',
        'is_completed', 'completed_at', 'notes',
        'recurrence', 'recurrence_end_date',
        'custom_title', 'custom_description',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'scheduled_time' => 'datetime:H:i',
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
        'recurrence_end_date' => 'date',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }

    public function reminder()
    {
        return $this->hasOne(Reminder::class);
    }
}
