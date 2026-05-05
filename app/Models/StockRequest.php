<?php

namespace App\Models;


use App\Enums\RequestStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockRequest extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'request_number',
        'user_id',
        'item_id',
        'quantity_requested',
        'status',
        'reason',
        'notes',
        'approved_by',
        'approved_at',
        'client_uuid',
        'is_synced',
    ];

    protected $casts = [
        'status'      => RequestStatus::class,
        'approved_at' => 'datetime',
        'is_synced'   => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopePending($q)
    {
        return $q->where('status', RequestStatus::Pending);
    }

    public function scopeByUser($q, $userId)
    {
        return $q->where('user_id', $userId);
    }

    protected static function booted(): void
    {
        static::creating(function (StockRequest $request) {
            $year  = now()->year;
            $count = (int) self::withTrashed()
                ->whereYear('created_at', $year)
                ->count();

            $request->request_number = sprintf('REQ-%s-%04d', $year, $count + 1);
        });
    }
}
