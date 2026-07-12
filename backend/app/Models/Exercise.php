<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exercise extends Model implements TranslatableContract
{
    use HasFactory, Translatable;

    protected $fillable = [
        'category', 'age_group', 'difficulty', 'duration',
        'repetitions', 'video_url', 'is_active'
    ];

    public $translatedAttributes = ['title', 'description', 'steps', 'benefit'];

    public function programs()
    {
        return $this->belongsToMany(Program::class, 'program_exercises')
            ->withPivot('order', 'repetitions')
            ->orderByPivot('order');
    }

    public function logs()
    {
        return $this->hasMany(ExerciseLog::class);
    }
}
