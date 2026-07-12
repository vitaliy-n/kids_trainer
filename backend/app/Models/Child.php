<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Child extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'birth_date', 'age_group', 'is_active', 'avatar', 'notes'];

    protected $casts = [
        'birth_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function exerciseLogs()
    {
        return $this->hasMany(ExerciseLog::class);
    }

    public function checklistItems()
    {
        return $this->belongsToMany(ChecklistItem::class, 'child_checklist_items')->withPivot('achieved_at');
    }

    public function developmentPlans()
    {
        return $this->hasMany(DevelopmentPlan::class);
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    protected static function booted()
    {
        static::saving(function (self $child) {
            $child->age_group = self::calculateAgeGroup($child->birth_date);
        });
    }

    public static function calculateAgeGroup($birthDate): string
    {
        $age = \Carbon\Carbon::parse($birthDate)->diffInMonths(now());

        return match (true) {
            $age < 6 => '0-6m',
            $age < 12 => '6-12m',
            $age < 24 => '1-2y',
            $age < 36 => '2-3y',
            $age < 48 => '3-4y',
            $age < 60 => '4-5y',
            $age < 72 => '5-6y',
            $age < 84 => '6-7y',
            default => '7-8y',
        };
    }
}
