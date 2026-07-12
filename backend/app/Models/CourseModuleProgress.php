<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseModuleProgress extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_enrollment_id', 'course_module_id', 'status', 'started_at', 'completed_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function enrollment()
    {
        return $this->belongsTo(CourseEnrollment::class);
    }

    public function module()
    {
        return $this->belongsTo(CourseModule::class);
    }
}
