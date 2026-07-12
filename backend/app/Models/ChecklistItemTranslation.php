<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChecklistItemTranslation extends Model
{
    public $timestamps = false;

    protected $fillable = ['description'];
}
