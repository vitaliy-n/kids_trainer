<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model implements TranslatableContract
{
    use HasFactory, Translatable;

    protected $fillable = ['age_group', 'is_active'];

    public $translatedAttributes = ['title', 'description'];

    public function exercises()
    {
        return $this->belongsToMany(Exercise::class, 'program_exercises')
            ->withPivot('order', 'repetitions')
            ->orderByPivot('order');
    }
}
