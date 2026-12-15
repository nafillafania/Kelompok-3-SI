<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alternative extends Model
{
    protected $guarded = [];

    public function supplier()    { return $this->belongsTo(Supplier::class); }
    public function assessments() { return $this->hasMany(Assessment::class); }
    public function result()      { return $this->hasOne(Result::class); }
    public function manual()      { return $this->hasOne(ManualDecision::class); }

    public function getNamaAttribute(): string
    {
        return $this->kategori . ' — ' . ($this->supplier->nama ?? '?');
    }
}
