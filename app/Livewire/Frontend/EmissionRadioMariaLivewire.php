<?php

namespace App\Livewire\Frontend;

use App\Models\EmissionRadioMariaCommentaire;
use App\Models\EmissionRadioMaria;
use App\Models\Paroisse;
use App\Livewire\Concerns\ThrottlesSubmissions;
use Livewire\Component;
use Livewire\WithPagination;

class EmissionRadioMariaLivewire extends Component
{
    use ThrottlesSubmissions;
    use WithPagination;

    public $paroisseId = '';
    public $dateEmission = '';
    public $searchTerm = '';
    public $emission = '';
    public $nom = '';
    public $content = '';

    protected $queryString = [
        'emission' => ['except' => ''],
    ];

    public function updatingParoisseId()
    {
        $this->emission = '';
        $this->resetPage();
    }

    public function updatingDateEmission()
    {
        $this->emission = '';
        $this->resetPage();
    }

    public function updatingSearchTerm()
    {
        $this->emission = '';
        $this->resetPage();
    }

    public function recordListen($emissionId)
    {
        $this->skipRender();

        // Une écoute par session : play/pause successifs ne gonflent pas le compteur.
        $sessionKey = 'emission_listened_'.(int) $emissionId;
        if (session()->has($sessionKey)) {
            return;
        }

        EmissionRadioMaria::whereKey($emissionId)
            ->where('statut', 'publie')
            ->increment('nombre_ecoutes');
        session()->put($sessionKey, true);
    }

    protected function rules()
    {
        return [
            'nom' => 'required|string|max:255',
            'content' => 'required|string|max:1000',
        ];
    }

    public function selectEmission($emissionId)
    {
        $this->emission = (string) $emissionId;
        $this->dispatch('scroll-to', target: 'emission-featured-'.(int) $emissionId);
    }

    public function toggleLike($emissionId)
    {
        $emission = EmissionRadioMaria::whereKey($emissionId)
            ->where('statut', 'publie')
            ->firstOrFail();

        $sessionKey = $this->likeSessionKey($emissionId);

        if (session()->has($sessionKey)) {
            if (($emission->nombre_jaimes ?? 0) > 0) {
                $emission->decrement('nombre_jaimes');
            }

            session()->forget($sessionKey);

            return;
        }

        $emission->increment('nombre_jaimes');
        session()->put($sessionKey, true);
    }

    public function addCommentaire($emissionId)
    {
        $this->validate();
        $this->throttleSubmission('comment-radio', 'content');

        EmissionRadioMariaCommentaire::create([
            'emission_radio_maria_id' => $emissionId,
            'nom' => $this->nom,
            'content' => $this->content,
        ]);

        $this->emission = (string) $emissionId;
        $this->reset('content');

        session()->flash('emission_commentaire_message', 'Votre commentaire a ete ajoute avec succes.');
    }

    public function render()
    {
        $query = EmissionRadioMaria::with('paroisse.doyenne')
            ->withCount('commentaires')
            ->where('statut', 'publie')
            ->when($this->paroisseId, function ($subQuery) {
                $subQuery->where('paroisse_id', $this->paroisseId);
            })
            ->when($this->dateEmission, function ($subQuery) {
                $subQuery->whereDate('date_emission', $this->dateEmission);
            })
            ->when($this->searchTerm, function ($subQuery) {
                $subQuery->where(function ($searchQuery) {
                    $searchQuery->where('titre', 'like', '%'.$this->searchTerm.'%')
                        ->orWhere('description', 'like', '%'.$this->searchTerm.'%')
                        ->orWhereHas('paroisse', function ($paroisseQuery) {
                            $paroisseQuery->where('designation', 'like', '%'.$this->searchTerm.'%');
                        });
                });
            })
            ->orderByDesc('date_emission');

        $selectedEmission = $this->emission
            ? EmissionRadioMaria::with([
                'paroisse.doyenne',
                'commentaires' => fn ($query) => $query->latest()->take(10),
            ])
                ->withCount('commentaires')
                ->where('statut', 'publie')
                ->find($this->emission)
            : null;

        $latestEmission = $selectedEmission ?: (clone $query)->first();

        if ($latestEmission && ! $latestEmission->relationLoaded('commentaires')) {
            $latestEmission->load([
                'commentaires' => fn ($query) => $query->latest()->take(10),
            ]);
        }

        return view('livewire.frontend.emission-radio-maria-livewire', [
            'latestEmission' => $latestEmission,
            'emissions' => $query->paginate(6),
            'topEmissions' => EmissionRadioMaria::with('paroisse.doyenne')
                ->withCount('commentaires')
                ->where('statut', 'publie')
                ->orderByDesc('nombre_ecoutes')
                ->orderByDesc('date_emission')
                ->take(3)
                ->get(),
            'paroisses' => Paroisse::with('doyenne')->orderBy('designation')->get(),
        ])->layout('layouts.defaultfrontend', ['title' => 'Emissions Radio Maria']);
    }

    private function likeSessionKey(int $emissionId): string
    {
        return 'emission_liked_'.$emissionId;
    }
}
