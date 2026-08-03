<?php

namespace App\Console\Commands;

use App\Services\NiamweziActivationService;
use Illuminate\Console\Command;

class ActivateCurrentNiamwezi extends Command
{
    protected $signature = 'niamwezi:activate-current';

    protected $description = 'Active automatiquement la Niya ya mwezi du mois en cours';

    public function handle(): int
    {
        $current = NiamweziActivationService::activateForCurrentMonth();

        if (! $current) {
            $this->warn('Aucune Niya ya mwezi trouvee pour '.NiamweziActivationService::currentMonthLabel().'.');

            return self::SUCCESS;
        }

        $this->info('Niya activee: '.$current->designation.' ('.$current->mois.')');

        return self::SUCCESS;
    }
}
