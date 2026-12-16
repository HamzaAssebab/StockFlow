<?php

namespace App\Models;

use App\Enums\MovementReason;
use App\Enums\MovementType;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'product_id',
        'user_id',
        'order_id',
        'type',
        'reason',
        'quantity',
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            "type"   => MovementType::class,
            "reason" => MovementReason::class,
        ];
    }
}
