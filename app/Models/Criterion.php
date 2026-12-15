<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criterion extends Model
{
    protected $table = 'criteria';
    protected $guarded = [];

    public function scaleLevels()
    {
        return $this->hasMany(ScaleLevel::class, 'criterion_id')->orderBy('nilai');
    }
}
