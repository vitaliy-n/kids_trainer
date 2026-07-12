<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgeGroup extends Model
{
    use HasFactory;

    protected $fillable = ['slug', 'name', 'min_months', 'max_months'];

    public function exercises()
    {
        return $this->hasMany(Exercise::class, 'age_group_id');
    }

    public function programs()
    {
        return $this->hasMany(Program::class, 'age_group_id');
    }

    public function checklists()
    {
        return $this->hasMany(DevelopmentChecklist::class, 'age_group_id');
    }
}
