<?php

namespace App\Livewire\Frontend;

use App\Models\Doyenne;
use Illuminate\Support\Str;
use Livewire\Component;

class DoyenneDetailLivewire extends Component
{
    public Doyenne $doyenne;

    public function mount(Doyenne $doyenne)
    {
        $this->doyenne = $doyenne->load([
            'paroisses' => fn ($query) => $query->orderBy('designation'),
        ])->loadCount('paroisses');

        $this->doyenne->setAttribute(
            'paroisses_sum_count_croisillons',
            $this->doyenne->paroisses->sum('count_croisillons')
        );
        $this->doyenne->setAttribute(
            'paroisses_sum_count_feunouveau',
            $this->doyenne->paroisses->sum('count_feunouveau')
        );
        $this->doyenne->setAttribute(
            'paroisses_sum_count_cadets',
            $this->doyenne->paroisses->sum('count_cadets')
        );
        $this->doyenne->setAttribute(
            'paroisses_sum_count_equap',
            $this->doyenne->paroisses->sum('count_equap')
        );
    }

    public function render()
    {
        $description = Str::limit(strip_tags($this->doyenne->designation.' '.$this->doyenne->localisation), 160);

        return view('livewire.frontend.doyenne-detail-livewire', [
            'doyenne' => $this->doyenne,
        ])->layout('layouts.defaultfrontend', [
            'title' => $this->doyenne->designation,
            'metaDescription' => $description ?: 'Decouvrez les informations detaillees de ce doyenne.',
            'metaImage' => asset('asset_frontend/images/about-us-img-3.jpg'),
            'metaUrl' => route('doyennes.show', ['doyenne' => $this->doyenne->id]),
            'metaType' => 'article',
        ]);
    }
}