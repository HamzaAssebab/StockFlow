<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case StockManager = 'stock_manager';
    case ProcurementManager = 'procurement_manager'; // Responsable des achats
    case Worker = 'worker'; // Magasinier

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrateur',
            self::StockManager => 'Gestionnaire de stock',
            self::ProcurementManager => 'Responsable des achats',
            self::Worker => 'Magasinier',
        };
    }
}
