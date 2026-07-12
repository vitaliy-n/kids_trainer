<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExerciseTranslation extends Model
{
    public $timestamps = false;

    protected $fillable = ['title', 'description', 'steps', 'benefit'];
}
