<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case StockManager = 'stock_manager';
    case ProcurementManager = 'procurement_manager'; // Responsable des achats
    case Worker = 'worker'; // Magasinier
}
