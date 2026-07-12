<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanDay extends Model
{
    use HasFactory;

    protected $fillable = [
        'development_plan_id', 'week_number', 'day_number',
        'planned_date', 'is_completed', 'completed_at',
    ];

    protected $casts = [
        'planned_date' => 'date',
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function plan()
    {
        return $this->belongsTo(DevelopmentPlan::class);
    }

    public function exercises()
    {
        return $this->belongsToMany(Exercise::class, 'plan_day_exercises')
            ->withPivot('order', 'is_completed', 'completed_at')
            ->orderByPivot('order');
    }
}
