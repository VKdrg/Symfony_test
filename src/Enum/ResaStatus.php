<?php
namespace App\Enum;

enum ResaStatus: string
{
    case RESERVED = 'reserved';
    case AVAILABLE = 'available';
    case BORROWED = 'borrowed';
    case CANCELLED = 'cancelled';
    case RETURNED = 'returned';

    public function checkStatus() : string
    {
        return match($this)
        {
            self::RESERVED => 'Ovrage réservé, en attente de retrait.',
            self::AVAILABLE => 'Ouvrage disponible à la réservation.',
            self::BORROWED => 'Ouvrage indisponible, emprunté.',
            self::CANCELLED => 'Réservation annulée.',
            self::RETURNED => 'Ouvrage rendu.',
        };
    }
}
?>