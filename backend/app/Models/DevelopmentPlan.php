<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DevelopmentPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'child_id', 'title', 'description', 'categories', 'age_group',
        'weeks', 'start_date', 'end_date', 'status', 'is_template', 'created_by',
    ];

    protected $casts = [
        'categories' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_template' => 'boolean',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    public function days()
    {
        return $this->hasMany(PlanDay::class)->orderBy('week_number')->orderBy('day_number');
    }
}
