<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id', 'title', 'description', 'goal', 'order', 'duration_weeks',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function exercises()
    {
        return $this->belongsToMany(Exercise::class, 'course_module_exercises')
            ->withPivot('order', 'repetitions', 'duration_minutes')
            ->orderByPivot('order');
    }

    public function progress()
    {
        return $this->hasMany(CourseModuleProgress::class);
    }
}
