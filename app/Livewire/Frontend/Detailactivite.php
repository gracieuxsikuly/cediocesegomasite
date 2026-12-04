<?php

namespace App\Livewire\Frontend;

use App\Models\Activiteprogramme;
use App\Models\Commentaire;
use App\Support\PublicMedia;
use Illuminate\Support\Str;
use App\Livewire\Concerns\ThrottlesSubmissions;
use Livewire\Component;

class Detailactivite extends Component
{
    use ThrottlesSubmissions;
    public $slug;
    public $activityId;
    public $nom = '';
    public $content = '';

    public function mount($slug)
    {
        $this->slug = $slug;

        $activity = Activiteprogramme::where('slug', $this->slug)->firstOrFail();

        $this->activityId = $activity->id;

        $this->registerUniqueView($activity);
    }

    /**
     * Incrémente le compteur de vues au maximum une fois par visiteur.
     * Deux garde-fous combinés :
     *  - la session (une vue par session de navigation) ;
     *  - un cookie de 24h (évite de recompter après expiration/renouvellement
     *    de la session ou fermeture/réouverture du navigateur).
     */
    private function registerUniqueView(Activiteprogramme $activity): void
    {
        $key = $this->viewSessionKey($activity->id);

        if (session()->has($key) || request()->cookie($key)) {
            return;
        }

        $activity->increment('nombre_vues');

        session()->put($key, true);
        cookie()->queue(cookie($key, '1', 60 * 24)); // 24 heures
    }

    protected function rules()
    {
        return [
            'nom' => 'required|string|max:255',
            'content' => 'required|string|max:1000',
        ];
    }

    public function addCommentaire()
    {
        $this->validate();
        $this->throttleSubmission('comment-activite', 'content');

        Commentaire::create([
            'nom' => $this->nom,
            'content' => $this->content,
            'activiteprogramme_id' => $this->activityId,
        ]);

        $this->reset('content');
        session()->flash('commentaire_message', 'Votre commentaire a ete ajoute avec succes.');
    }

    public function render()
    {
        $activity = Activiteprogramme::with([
            'doyenne',
            'paroisse',
            'commentaire' => fn ($query) => $query->latest(),
        ])
            ->withCount('commentaire')
            ->whereKey($this->activityId)
            ->firstOrFail();

        $description = Str::limit(strip_tags($activity->description ?? ''), 160);

        $images = collect([$activity->image1, $activity->image2, $activity->image3])
            ->filter()
            ->map(fn ($path) => PublicMedia::encodedUrl($path))
            ->values();

        $autres = Activiteprogramme::where('statut', 'effectif')
            ->whereKeyNot($activity->id)
            ->latest('dateactivite')
            ->take(4)
            ->get(['id', 'titre', 'slug', 'image1', 'dateactivite', 'emplacement']);

        return view('livewire.frontend.detailactivite', [
            'activity' => $activity,
            'images' => $images,
            'autres' => $autres,
        ])->layout('layouts.defaultfrontend', [
            'title' => $activity->titre,
            'metaDescription' => $description ?: 'Découvrez cette activité de la Croisade Eucharistique du Diocèse de Goma.',
            'metaImage' => $images->first() ?? asset('asset_frontend/images/logoce.png'),
            'metaUrl' => route('detailactivite', ['slug' => $activity->slug]),
            'metaType' => 'article',
        ]);
    }

    private function viewSessionKey(int $activityId): string
    {
        return 'activity_viewed_'.$activityId;
    }
}
