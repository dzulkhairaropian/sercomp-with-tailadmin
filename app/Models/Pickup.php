<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pickup extends Model
{
    protected $fillable = [
        'technician_id', 'departed_at', 'collected_at', 'photo_path',
        'customer_confirmed_at', 'received_at', 'received_by',
    ];

    protected $hidden = ['photo_path'];

    protected function casts(): array
    {
        return [
            'departed_at' => 'datetime',
            'collected_at' => 'datetime',
            'customer_confirmed_at' => 'datetime',
            'received_at' => 'datetime',
        ];
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }
}
