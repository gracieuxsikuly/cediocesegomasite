<?php

namespace App\Livewire\Backend;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Paroisse;
use App\Models\Doyenne;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;

class ParoisseCrud extends Component
{
    use WithPagination;

    public $searchTerm = '';
    public $designation, $localisation, $longitude, $latitude, $responsable, $fonction, $contact, $doyenne_id;
    public $count_croisillons = 0;
    public $count_feunouveau = 0;
    public $count_cadets = 0;
    public $count_equap = 0;
    public $editMode = false;
    public $paroisseId;

    protected $rules = [
        'designation' => 'required|string|max:255',
        'localisation' => 'required|string|max:255',
        'responsable' => 'nullable|string|max:255',
        'count_croisillons' => 'required|integer|min:0',
        'count_feunouveau' => 'required|integer|min:0',
        'count_cadets' => 'required|integer|min:0',
        'count_equap' => 'required|integer|min:0',
        'fonction' => 'nullable|string|max:255',
        'contact' => 'nullable|string|max:255',
        'doyenne_id' => 'required|exists:doyennes,id',
    ];

    public function render()
    {
        $doyennes = Doyenne::all();
        $query = Paroisse::query();

        if ($this->searchTerm) {
            $query->where(function ($q) {
                $q->where('designation', 'like', '%'.$this->searchTerm.'%')
                    ->orWhere('localisation', 'like', '%'.$this->searchTerm.'%')
                    ->orWhere('responsable', 'like', '%'.$this->searchTerm.'%');
            });
        }

        $paroisses = $query->orderBy('id', 'desc')->paginate(10);

        return view('livewire.backend.paroisse-crud', [
            'paroisses' => $paroisses,
            'doyennes' => $doyennes,
        ])->layout('layouts.defaultbackend', ['title' => 'Paroisse']);
    }

    public function addParoisse()
    {
        $this->validate();

        Paroisse::create($this->payload());

        $this->resetForm();
        session()->flash('message', 'Paroisse ajoutée avec succès.');
    }

    public function editParoisse($id)
    {
        $paroisse = Paroisse::findOrFail($id);

        $this->paroisseId = $id;
        $this->designation = $paroisse->designation;
        $this->localisation = $paroisse->localisation;
        $this->longitude = $paroisse->longitude;
        $this->latitude = $paroisse->latitude;
        $this->responsable = $paroisse->responsable ?? '';
        $this->count_croisillons = $paroisse->count_croisillons;
        $this->count_feunouveau = $paroisse->count_feunouveau;
        $this->count_cadets = $paroisse->count_cadets;
        $this->count_equap = $paroisse->count_equap;
        $this->fonction = $paroisse->fonction ?? '';
        $this->contact = $paroisse->contact ?? '';
        $this->doyenne_id = $paroisse->doyenne_id;

        $this->editMode = true;
        $this->dispatch('openModal');
    }

    public function updateParoisse()
    {
        $this->validate();

        Paroisse::findOrFail($this->paroisseId)->update($this->payload());

        $this->resetForm();
        $this->dispatch('paroisseUpdated');
        session()->flash('message', 'Paroisse modifiée avec succès.');
    }

    private function payload(): array
    {
        return [
            'designation' => $this->designation,
            'localisation' => $this->localisation,
            'longitude' => $this->longitude,
            'latitude' => $this->latitude,
            'responsable' => $this->responsable ?: null,
            'count_croisillons' => (int) $this->count_croisillons,
            'count_feunouveau' => (int) $this->count_feunouveau,
            'count_cadets' => (int) $this->count_cadets,
            'count_equap' => (int) $this->count_equap,
            'fonction' => $this->fonction ?: null,
            'contact' => $this->contact ?: null,
            'doyenne_id' => $this->doyenne_id,
        ];
    }

    private function resetForm()
    {
        $this->reset([
            'paroisseId', 'designation', 'localisation',
            'longitude', 'latitude', 'responsable',
            'fonction', 'contact', 'doyenne_id', 'editMode',
        ]);
        $this->count_croisillons = 0;
        $this->count_feunouveau = 0;
        $this->count_cadets = 0;
        $this->count_equap = 0;
    }

    public function deleteParoisse($id)
    {
        LivewireAlert::title('Supression Paroisse')
            ->text('Êtes-vous sûr de vouloir supprimer cet élément ?')
            ->asConfirm()
            ->onConfirm('deleteItem', ['id' => $id])
            ->show();
    }

    public function deleteItem($data)
    {
        $itemId = $data['id'];
        Paroisse::find($itemId)->delete();
        LivewireAlert::title('Success')
            ->text('Paroisse Suprimé avec success')
            ->success()
            ->timer(5000)
            ->show();
    }
}
