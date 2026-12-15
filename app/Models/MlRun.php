<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MlRun extends Model
{
    protected $guarded = [];
    protected $casts = ['metrics' => 'array', 'confusion' => 'array', 'is_active' => 'boolean'];

    public function getModelNameAttribute(): string
    {
        return $this->model === 'tree' ? 'Pohon Keputusan (CART)' : 'Backpropagation NN';
    }
}
