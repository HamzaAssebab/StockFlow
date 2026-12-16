<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Ordered = 'ordered';
    case Received = 'received';
    case Cancelled = 'cancelled';
}
