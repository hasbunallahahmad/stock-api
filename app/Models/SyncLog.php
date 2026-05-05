<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SyncLog extends Model
{
    protected $fillable = [
        'user_id',
        'device_id',
        'last_sync_at',
        'records_pulled',
        'records_pushed',
        'status',
        'error_message',
    ];

    protected $casts = ['last_sync_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
