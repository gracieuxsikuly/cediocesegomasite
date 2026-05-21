<?php

namespace App\Livewire\Frontend;

use App\Models\Activiteprogramme;
use App\Models\Commentaire;
use Illuminate\Support\Str;
use Livewire\Component;

class Detailactivite extends Component
{
    public $slug;
    public $activityId;
    public $nom = '';
    public $content = '';

    public function mount($slug)
    {
        $this->slug = $slug;

        $activity = Activiteprogramme::where('slug', $this->slug)->firstOrFail();

        $this->activityId = $activity->id;

        if (! session()->has($this->viewSessionKey($activity->id))) {
            $activity->increment('nombre_vues');
            session()->put($this->viewSessionKey($activity->id), true);
        }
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

        return view('livewire.frontend.detailactivite', [
            'activity' => $activity,
        ])->layout('layouts.defaultfrontend', [
            'title' => $activity->titre,
            'metaDescription' => $description ?: 'Découvrez cette activité de la Croisade Eucharistique du Diocèse de Goma.',
            'metaImage' => asset('asset_frontend/images/logoce.png'),
            'metaUrl' => route('detailactivite', ['slug' => $activity->slug]),
            'metaType' => 'article',
        ]);
    }

    private function viewSessionKey(int $activityId): string
    {
        return 'activity_viewed_'.$activityId;
    }
}
