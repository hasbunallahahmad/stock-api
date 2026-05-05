<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'code',
        'unit',
        'stock_current',
        'stock_minimum',
        'stock_maximum',
        'description',
        'photo',
        'is_active',
    ];

    protected $casts = [
        'stock_current' => 'integer',
        'stock_minimum' => 'integer',
        'is_active'     => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function stockRequests()
    {
        return $this->hasMany(StockRequest::class);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function scopeLowStock($q)
    {
        return $q->whereColumn('stock_current', '<=', 'stock_minimum');
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->stock_current <= $this->stock_minimum;
    }
}
