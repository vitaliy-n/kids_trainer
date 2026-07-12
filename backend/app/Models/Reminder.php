<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'child_id', 'development_plan_id', 'enabled',
        'time', 'frequency', 'days_of_week', 'exercise_categories', 'message',
    ];

    protected $casts = [
        'enabled' => 'boolean',
        'days_of_week' => 'array',
        'exercise_categories' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function child()
    {
        return $this->belongsTo(Child::class);
    }
}
