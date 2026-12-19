<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Ordered = 'ordered';
    case Received = 'received';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'En attente',
            self::Ordered => 'Commandée',
            self::Received => 'Réceptionnée',
            self::Cancelled => 'Annulée',
        };
    }
}