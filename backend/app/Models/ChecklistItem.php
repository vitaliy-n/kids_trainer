<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChecklistItem extends Model implements TranslatableContract
{
    use HasFactory, Translatable;

    protected $fillable = ['checklist_id', 'category', 'age_group', 'sort_order'];

    public $translatedAttributes = ['description'];

    public function checklist()
    {
        return $this->belongsTo(DevelopmentChecklist::class);
    }

    public function children()
    {
        return $this->belongsToMany(Child::class, 'child_checklist_items')->withPivot('achieved_at');
    }
}
