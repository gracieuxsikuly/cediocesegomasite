<?php

namespace App\Livewire\Frontend;

use App\Livewire\Concerns\RecordsResourceViews;
use App\Models\Ressource;
use Livewire\Component;
use Livewire\WithPagination;

class RessourceLivewire extends Component
{
    use RecordsResourceViews;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        return view('livewire.frontend.ressource-livewire', [
            'resources' => Ressource::latest()->paginate(6),
        ])->layout('layouts.defaultfrontend', [
            'title' => 'Ressources spirituelles',
            'metaDescription' => 'Consultez, téléchargez et partagez les ressources spirituelles, documents, audios, vidéos et supports de la Croisade Eucharistique du Diocèse de Goma.',
            'metaImage' => asset('asset_frontend/images/logoce.png'),
            'metaUrl' => route('ressources'),
        ]);
    }
}
