<?php

namespace App\Livewire\Frontend;

use App\Models\PhotoVideo;
use Livewire\Component;
use Livewire\WithPagination;

class GalerieLivewire extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $galeries = PhotoVideo::with(['doyenne', 'paroisse'])->orderByDesc('id')->paginate(9);
        $cover = $galeries->first(fn (PhotoVideo $media) => ! $media->is_video);

        return view('livewire.frontend.galerie-livewire', [
            'galeries' => $galeries,
        ])->layout('layouts.defaultfrontend', [
            'title' => 'Galerie photos',
            'metaDescription' => 'Découvrez et partagez les photos des activités, célébrations et événements de la Croisade Eucharistique du Diocèse de Goma.',
            'metaImage' => $cover?->media_url ?? asset('asset_frontend/images/logoce.png'),
            'metaUrl' => route('galleriephoto'),
        ]);
    }
}
