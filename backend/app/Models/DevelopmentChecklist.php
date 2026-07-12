<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DevelopmentChecklist extends Model
{
    use HasFactory;

    protected $fillable = ['age_group', 'category'];

    public function items()
    {
        return $this->hasMany(ChecklistItem::class, 'checklist_id');
    }
}
