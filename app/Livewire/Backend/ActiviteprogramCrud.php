<?php

namespace App\Livewire\Backend;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Activiteprogramme;
use App\Models\Doyenne;
use App\Models\Paroisse;
use Livewire\WithFileUploads;
use App\Support\PublicMedia;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Illuminate\Support\Str;

class ActiviteprogramCrud extends Component
{
    use WithPagination, WithFileUploads;

    public $searchTerm = '';
    public $editMode = false;
    public $activiteId;

    // Champs du formulaire
    public $titre = '';
    public $description = '';
    public $dateactivite = '';
    public $emplacement = '';
    public $typeactivite = '';
    public $image1 = null;
    public $image2 = null;
    public $image3 = null;
    public $doyenne_id = '';
    public $paroisse_id = '';
    public $slug = '';
    public $start_time = '';
    public $end_time = '';
        public $paroisses = [];

    protected $rules = [
        'titre' => 'required|string|max:255',
        'description' => 'required|string',
        'dateactivite' => 'required|date',
        'emplacement' => 'required|string|max:255',
        'typeactivite' => 'required|string|max:255',
        'image1' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
        'image2' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
        'image3' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
        'doyenne_id' => 'nullable|exists:doyennes,id',
        'paroisse_id' => 'nullable|exists:paroisses,id',
        'start_time' => 'nullable|date_format:H:i',
        'end_time' => 'nullable|date_format:H:i|after_or_equal:start_time',
    ];

    protected $messages = [
        'start_time.date_format' => 'L\'heure de debut doit etre au format HH:MM.',
        'end_time.date_format' => 'L\'heure de fin doit etre au format HH:MM.',
        'end_time.after_or_equal' => 'L\'heure de fin doit etre apres ou egale a l\'heure de debut.',
    ];

    public function updatedTitre($value)
    {
        $this->slug = Str::slug($value);
    }

    public function updatedStartTime($value)
    {
        $this->start_time = $this->normalizeTime($value);
    }

    public function updatedEndTime($value)
    {
        $this->end_time = $this->normalizeTime($value);
    }

    private function normalizeTime($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('H:i');
        }

        $value = trim((string) $value);

        if (preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', $value)) {
            [$h, $m] = explode(':', $value);

            return sprintf('%02d:%02d', (int) $h, (int) $m);
        }

        return $value;
    }

    public function render()
    {
        $query = Activiteprogramme::with(['doyenne', 'paroisse']);

        if ($this->searchTerm) {
            $query->where(function($q) {
                $q->where('titre', 'like', '%'.$this->searchTerm.'%')
                  ->orWhere('description', 'like', '%'.$this->searchTerm.'%')
                  ->orWhere('emplacement', 'like', '%'.$this->searchTerm.'%')
                  ->orWhere('typeactivite', 'like', '%'.$this->searchTerm.'%')
                  ->orWhereHas('doyenne', function($q2) {
                      $q2->where('designation', 'like', '%'.$this->searchTerm.'%');
                  })
                  ->orWhereHas('paroisse', function($q2) {
                      $q2->where('designation', 'like', '%'.$this->searchTerm.'%');
                  });
            });
        }

        $activites = $query->orderBy('dateactivite', 'desc')->paginate(10);
        $doyennes = Doyenne::all();

        return view('livewire.backend.activiteprogram-crud', [
            'activites' => $activites,
            'doyennes' => $doyennes,
        ])->layout('layouts.defaultbackend', ['title' => 'Activités Programmées']);
    }

    public function addActivite()
    {
        $this->start_time = $this->normalizeTime($this->start_time);
        $this->end_time = $this->normalizeTime($this->end_time);
        $this->validate();

        $data = [
            'titre' => $this->titre,
            'description' => $this->description,
            'dateactivite' => $this->dateactivite,
            'emplacement' => $this->emplacement,
            'typeactivite' => $this->typeactivite,
            'doyenne_id' => $this->doyenne_id ?: null,
            'paroisse_id' => $this->paroisse_id ?: null,
            'start_time' => $this->start_time ?: null,
            'end_time' => $this->end_time ?: null,
            'slug' => $this->slug ?: Str::slug($this->titre),
        ];

        // Gestion des images uploadées
        if ($this->image1) {
            $data['image1'] = PublicMedia::store($this->image1, 'activites');
        }

        if ($this->image2) {
            $data['image2'] = PublicMedia::store($this->image2, 'activites');
        }

        if ($this->image3) {
            $data['image3'] = PublicMedia::store($this->image3, 'activites');
        }

        Activiteprogramme::create($data);

        $this->resetForm();
        // $this->dispatch('activiteAdded');
        session()->flash('message', 'Activité ajoutée avec succès.');
    }

    public function editActivite($id)
    {
        $activite = Activiteprogramme::findOrFail($id);

        $this->activiteId = $id;
        $this->titre = $activite->titre;
        $this->description = $activite->description;
        $this->dateactivite = $activite->dateactivite;
        $this->emplacement = $activite->emplacement;
        $this->typeactivite = $activite->typeactivite;
        $this->doyenne_id = $activite->doyenne_id ?? '';
        $this->paroisse_id = $activite->paroisse_id ?? '';
        $this->slug = $activite->slug;
        $this->start_time = $this->normalizeTime($activite->start_time);
        $this->end_time = $this->normalizeTime($activite->end_time);
        $this->paroisses = $this->doyenne_id
            ? Paroisse::where('doyenne_id', $this->doyenne_id)->get()
            : [];

        $this->editMode = true;
        $this->dispatch('openModal');
    }

    public function updateActivite()
    {
        $this->start_time = $this->normalizeTime($this->start_time);
        $this->end_time = $this->normalizeTime($this->end_time);
        $this->validate();

        $activite = Activiteprogramme::findOrFail($this->activiteId);

        $data = [
            'titre' => $this->titre,
            'description' => $this->description,
            'dateactivite' => $this->dateactivite,
            'emplacement' => $this->emplacement,
            'typeactivite' => $this->typeactivite,
            'doyenne_id' => $this->doyenne_id ?: null,
            'paroisse_id' => $this->paroisse_id ?: null,
            'slug' => $this->slug ?: Str::slug($this->titre),
            'start_time' => $this->start_time ?: null,
            'end_time' => $this->end_time ?: null,
        ];

        // Gestion des images uploadées
        $images = ['image1', 'image2', 'image3'];
        
        foreach ($images as $imageField) {
            if ($this->$imageField) {
                PublicMedia::delete($activite->$imageField);
                $data[$imageField] = PublicMedia::store($this->$imageField, 'activites');
            }
        }

        $activite->update($data);

        $this->resetForm();
        // $this->dispatch('activiteUpdated');
        session()->flash('message', 'Activité modifiée avec succès.');
    }

    public function deleteActivite($id)
    {
        LivewireAlert::title('Suppression Activité')
            ->text('Êtes-vous sûr de vouloir supprimer cette activité ?')
            ->asConfirm()
            ->onConfirm('deleteItem', ['id' => $id])
            ->show();
    }

    public function deleteItem($data)
    {
        $itemId = $data['id'];
        $activite = Activiteprogramme::find($itemId);
            
        if ($activite) {
            // Supprimer les images associées
            $images = ['image1', 'image2', 'image3'];
            foreach ($images as $imageField) {
                PublicMedia::delete($activite->$imageField);
            }
            
            $activite->delete();
            
            LivewireAlert::title('Success')
                ->text('Activité supprimée avec succès')
                ->success()
                ->timer(5000)
                ->show();
            
            session()->flash('message', 'Activité supprimée avec succès.');
        }
    }

    public function toggleStatus($id)
    {
        $activite = Activiteprogramme::findOrFail($id);
        $activite->statut = $activite->statut === 'effectif' ? 'en attente' : 'effectif';
        $activite->save();

        session()->flash('message', 'Statut modifié avec succès.');
    }

    public function viewImage($imagePath)
    {
        return PublicMedia::url($imagePath);
    }

    private function resetForm()
    {
        $this->reset([
            'activiteId', 'titre', 'description', 'dateactivite', 'emplacement',
            'typeactivite', 'image1', 'image2', 'image3', 
            'doyenne_id', 'paroisse_id', 'slug', 'editMode', 'start_time', 'end_time', 'paroisses'
        ]);
        $this->resetErrorBag();
    }

    public function updatedDoyenneId($value)
    {
        if (! $value) {
            $this->paroisse_id = '';
            $this->paroisses = [];

            return;
        }

        $this->paroisses = Paroisse::where('doyenne_id', $value)->get();

        if ($this->paroisse_id && ! $this->paroisses->contains('id', (int) $this->paroisse_id)) {
            $this->paroisse_id = '';
        }
    }

    public function removeImage($imageField)
    {
        if ($this->$imageField) {
            $this->$imageField = null;
        }
    }
}