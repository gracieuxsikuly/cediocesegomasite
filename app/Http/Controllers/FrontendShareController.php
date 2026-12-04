<?php

namespace App\Http\Controllers;

use App\Models\PhotoVideo;
use App\Models\EmissionRadioMaria;
use App\Models\Ressource;
use Illuminate\Support\Str;

class FrontendShareController extends Controller
{
    public function gallery()
    {
        $photo = PhotoVideo::orderByDesc('id')->take(20)->get()->first(fn (PhotoVideo $media) => ! $media->is_video);

        return view('frontend.share-preview', [
            'title' => 'Galerie photos',
            'description' => 'Découvrez les photos des activités, célébrations et événements de la Croisade Eucharistique du Diocèse de Goma.',
            'image' => $photo?->media_url ?? $this->defaultShareImage(),
            'url' => route('partage.galerie'),
            'backUrl' => route('galleriephoto'),
            'backLabel' => 'Voir toute la galerie',
            'type' => 'website',
        ]);
    }

    public function photo(PhotoVideo $photo)
    {
        $title = $photo->designation ?: 'Photo de la Croisade Eucharistique';

        return view('frontend.share-preview', [
            'title' => $title,
            'description' => 'Photo partagée depuis la galerie officielle de la Croisade Eucharistique du Diocèse de Goma.',
            'image' => $photo->is_video ? $this->defaultShareImage() : ($photo->media_url ?? $this->defaultShareImage()),
            'url' => route('partage.photo', ['photo' => $photo->id]),
            'backUrl' => route('galleriephoto'),
            'backLabel' => 'Voir la galerie',
            'type' => 'article',
        ]);
    }

    public function resource(Ressource $resource)
    {
        $description = Str::limit(strip_tags($resource->description ?? ''), 160);

        return view('frontend.share-preview', [
            'title' => $resource->titre,
            'description' => $description ?: 'Ressource spirituelle partagée depuis la Croisade Eucharistique du Diocèse de Goma.',
            'image' => $this->defaultShareImage(),
            'url' => route('partage.ressource', ['resource' => $resource->id]),
            'backUrl' => route('ressources'),
            'backLabel' => 'Voir les ressources',
            'type' => 'article',
            'fileUrl' => $resource->file_url,
            'fileFormat' => $resource->formatressource,
        ]);
    }

    public function radioMaria(EmissionRadioMaria $emission)
    {
        abort_unless($emission->statut === 'publie', 404);

        $date = optional($emission->date_emission)->format('d/m/Y');
        $paroisse = $emission->paroisse->designation ?? 'N/A';
        $title = 'Emission Radio Maria - Date : '.$date.' - Paroisse : '.$paroisse;
        $theme = 'Theme : '.$emission->titre;
        $description = Str::limit(trim($theme.'. '.strip_tags($emission->description ?? '')), 180);

        return view('frontend.share-preview', [
            'title' => $title,
            'description' => $description ?: 'Emission Radio Maria partagee depuis la Croisade Eucharistique du Diocese de Goma.',
            'image' => $this->defaultShareImage(),
            'url' => route('partage.radio-maria', ['emission' => $emission->id]),
            'backUrl' => route('emissions.radio-maria.frontend', ['emission' => $emission->id]),
            'backLabel' => 'Ecouter cette emission',
            'type' => 'music.radio_station',
        ]);
    }

    private function defaultShareImage(): string
    {
        return asset('asset_frontend/images/logoce.png');
    }
}