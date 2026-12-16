<?php

namespace App\Enums;

enum AlertType: string
{
    case LowStock = 'low_stock';
    case OutOfStock = 'out_of_stock';
}
