<?php

namespace App\Enums;

enum MovementReason: string
{
    case Purchase = 'purchase';
    case Delivery = 'delivery';
    case Sale = 'sale';
    case InternalUse = 'internal_use';
    case Adjustment = 'adjustment';
}
