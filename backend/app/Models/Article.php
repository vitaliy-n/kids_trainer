<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model implements TranslatableContract
{
    use HasFactory, Translatable;

    protected $fillable = ['category', 'age_group', 'is_published', 'author_id'];

    public $translatedAttributes = ['title', 'excerpt', 'content'];

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}
