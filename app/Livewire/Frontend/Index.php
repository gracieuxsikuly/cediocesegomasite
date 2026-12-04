<?php

namespace App\Livewire\Frontend;

use App\Livewire\Concerns\RecordsResourceViews;
use Livewire\Component;
use App\Models\Niamwezi;
use App\Models\Activiteprogramme;
use App\Models\Ressource;
use App\Models\Paroisse;
use App\Models\Slider;
use App\Services\NiamweziActivationService;
class Index extends Component
{
    use RecordsResourceViews;

    public $mois;
    public $designation;

    public $count_croisions=0;
    public $count_feunouveau=0;
    public $count_cadets=0;
    public $count_equaps=0;
    public $total_ce=0;
    
public function mount()
    {
        $niaye = NiamweziActivationService::activateForCurrentMonth()
            ?? Niamwezi::where('statut', 'actif')->first();

        if ($niaye) {
            $this->mois = $niaye->mois;
            $this->designation = $niaye->designation;
        } else {
            $this->mois = "Aucune Niya pour ce mois";
            $this->designation = "";
        }

        $this->count_croisions = (int) Paroisse::sum('count_croisillons');
        $this->count_feunouveau = (int) Paroisse::sum('count_feunouveau');
        $this->count_cadets = (int) Paroisse::sum('count_cadets');
        $this->count_equaps = (int) Paroisse::sum('count_equap');
        $this->total_ce = $this->count_croisions + $this->count_feunouveau + $this->count_cadets + $this->count_equaps;
    }
    public function render()
    {
        $activities=Activiteprogramme::where('statut','effectif')->orderBy('dateactivite','DESC')->take(3)->get();
        $resources= Ressource::orderBy('created_at','DESC')->take(3)->get();
        $sliders = Slider::where('statut', 'actif')->orderBy('ordre')->get();
        return view('livewire.frontend.index',[
            'activities'=>$activities,
            'resources'=>$resources,
            'sliders'=>$sliders,
        ])->layout('layouts.defaultfrontend', [
            'title' => 'Accueil',
            'metaDescription' => 'Plateforme officielle de la Croisade Eucharistique du Diocèse de Goma : activités, ressources spirituelles, galerie, Radio Maria et informations du mouvement.',
            'metaImage' => asset('asset_frontend/images/logoce.png'),
            'metaUrl' => route('acceuil'),
            'metaType' => 'website',
        ]);
    }
}
