<?php

namespace App\Livewire\Concerns;

use App\Models\Ressource;
use Livewire\Attributes\Renderless;

trait RecordsResourceViews
{
    /**
     * Compte une vue (une fois par session). Renderless : aucun re-rendu du
     * composant, sinon Livewire « morphe » le DOM et referme le modal ouvert.
     */
    #[Renderless]
    public function recordView($resourceId): void
    {
        $resourceId = (int) $resourceId;
        $sessionKey = 'resource_viewed_'.$resourceId;

        if ($resourceId <= 0 || session()->has($sessionKey)) {
            return;
        }

        Ressource::whereKey($resourceId)->increment('nombre_vues');
        session()->put($sessionKey, true);
    }
}
