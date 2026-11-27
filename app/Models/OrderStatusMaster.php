<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderStatusMaster extends Model
{
    use HasFactory;

    protected $table = 'order_statuses';

    protected $fillable = [
        'code',
        'name',
        'step',
        'badge_color',
        'description',
        'is_terminal',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'step' => 'integer',
            'sort_order' => 'integer',
            'is_terminal' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
