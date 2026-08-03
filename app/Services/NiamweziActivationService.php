<?php

namespace App\Services;

use App\Models\Niamwezi;
use Carbon\Carbon;

class NiamweziActivationService
{
    public static function currentMonthLabel(?Carbon $date = null): string
    {
        $months = [
            1 => 'janvier',
            2 => 'février',
            3 => 'mars',
            4 => 'avril',
            5 => 'mai',
            6 => 'juin',
            7 => 'juillet',
            8 => 'août',
            9 => 'septembre',
            10 => 'octobre',
            11 => 'novembre',
            12 => 'décembre',
        ];

        $date ??= now();

        return $months[(int) $date->month] ?? 'janvier';
    }

    public static function activateForCurrentMonth(): ?Niamwezi
    {
        $currentMonth = self::currentMonthLabel();

        Niamwezi::query()
            ->where('mois', '!=', $currentMonth)
            ->where('statut', 'actif')
            ->update(['statut' => 'inactif']);

        $current = Niamwezi::query()->where('mois', $currentMonth)->first();

        if ($current && $current->statut !== 'actif') {
            $current->update(['statut' => 'actif']);
        }

        return $current?->fresh();
    }
}
