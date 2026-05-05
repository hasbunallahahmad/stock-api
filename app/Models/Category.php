<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'code', 'requires_approval', 'description', 'is_active'];
    protected $casts    = ['requires_approval' => 'boolean', 'is_active' => 'boolean'];

    public function items()
    {
        return $this->hasMany(Item::class);
    }
    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }
}
