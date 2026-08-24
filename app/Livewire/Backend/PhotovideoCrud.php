<?php

namespace App\Livewire\Backend;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\PhotoVideo;
use App\Models\Doyenne;
use App\Models\Paroisse;
use Livewire\WithFileUploads;
use Livewire\Attributes\On;
use App\Support\PublicMedia;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;

class PhotovideoCrud extends Component
{
    use WithPagination, WithFileUploads;

    public $searchTerm = '';
    public $editMode = false;
    public $photoVideoId;

    public $designation = '';
    public $lien = [];
    public $origine_type = PhotoVideo::ORIGINE_DIOCESE;
    public $doyenne_id = '';
    public $paroisse_id = '';
    public $paroisses = [];

    public function render()
    {
        $query = PhotoVideo::with(['doyenne', 'paroisse']);

        if ($this->searchTerm) {
            $term = '%'.$this->searchTerm.'%';
            $query->where(function ($q) use ($term) {
                $q->where('designation', 'like', $term)
                    ->orWhere('origine_type', 'like', $term)
                    ->orWhereHas('doyenne', fn ($q2) => $q2->where('designation', 'like', $term))
                    ->orWhereHas('paroisse', fn ($q2) => $q2->where('designation', 'like', $term));
            });
        }

        return view('livewire.backend.photovideo-crud', [
            'photosVideos' => $query->orderBy('id', 'desc')->paginate(10),
            'doyennes' => Doyenne::orderBy('designation')->get(),
            'origineOptions' => PhotoVideo::origineOptions(),
        ])->layout('layouts.defaultbackend', ['title' => 'Photo & Video']);
    }

    public function updatedOrigineType(): void
    {
        $this->doyenne_id = '';
        $this->paroisse_id = '';
        $this->paroisses = [];
    }

    public function updatedDoyenneId($value): void
    {
        $this->paroisse_id = '';
        $this->paroisses = $value
            ? Paroisse::where('doyenne_id', $value)->orderBy('designation')->get()
            : [];
    }

    public function addPhotoVideo()
    {
        $this->validate($this->rulesForCreate());

        $uploadedFiles = [];
        foreach ($this->lien as $file) {
            $folder = $this->getFileType($file) === 'video' ? 'videos' : 'photos';
            $uploadedFiles[] = PublicMedia::store($file, "uploads/photovideo/{$folder}");
        }

        foreach ($uploadedFiles as $filePath) {
            PhotoVideo::create($this->payload($filePath));
        }

        $this->resetForm();
        $this->dispatch('photoVideoAdded');
        session()->flash('message', count($uploadedFiles).' fichier(s) ajoute(s) avec succes.');
    }

    public function editPhotoVideo($id)
    {
        $photoVideo = PhotoVideo::findOrFail($id);

        $this->photoVideoId = $id;
        $this->designation = $photoVideo->designation;
        $this->origine_type = $photoVideo->origine_type ?: PhotoVideo::ORIGINE_DIOCESE;
        $this->doyenne_id = $photoVideo->doyenne_id ?: '';
        $this->paroisse_id = $photoVideo->paroisse_id ?: '';
        $this->lien = [];

        if ($this->doyenne_id) {
            $this->paroisses = Paroisse::where('doyenne_id', $this->doyenne_id)->orderBy('designation')->get();
        } elseif ($this->paroisse_id) {
            $paroisse = Paroisse::find($this->paroisse_id);
            if ($paroisse) {
                $this->doyenne_id = $paroisse->doyenne_id;
                $this->paroisses = Paroisse::where('doyenne_id', $this->doyenne_id)->orderBy('designation')->get();
            }
        }

        $this->editMode = true;
        $this->dispatch('openModal');
    }

    public function updatePhotoVideo()
    {
        $this->validate($this->rulesForUpdate());

        $photoVideo = PhotoVideo::findOrFail($this->photoVideoId);
        $data = $this->payload();

        if ($this->lien && count($this->lien) > 0) {
            PublicMedia::delete($photoVideo->liens);
            $file = $this->lien[0];
            $folder = $this->getFileType($file) === 'video' ? 'videos' : 'photos';
            $data['liens'] = PublicMedia::store($file, "uploads/photovideo/{$folder}");
        }

        $photoVideo->update($data);

        $this->resetForm();
        $this->dispatch('photoVideoUpdated');
        session()->flash('message', 'Photo/Video modifiee avec succes.');
    }

    public function deletePhotoVideo($id)
    {
        LivewireAlert::title('Suppression Photo/Video')
            ->text('Etes-vous sur de vouloir supprimer cet element ?')
            ->asConfirm()
            ->onConfirm('deleteItem', ['id' => $id])
            ->show();
    }

    public function deleteItem($data)
    {
        $photoVideo = PhotoVideo::find($data['id'] ?? null);

        if ($photoVideo) {
            PublicMedia::delete($photoVideo->liens);
            $photoVideo->delete();

            LivewireAlert::title('Success')
                ->text('Photo/Video supprimee avec succes')
                ->success()
                ->timer(5000)
                ->show();

            session()->flash('message', 'Photo/Video supprimee avec succes.');
        }
    }

    public function downloadFile($id)
    {
        $photoVideo = PhotoVideo::findOrFail($id);
        $download = PublicMedia::download($photoVideo->liens);

        if ($download) {
            return $download;
        }

        session()->flash('error', 'Fichier non trouve.');

        return redirect()->back();
    }

    public function isImage($filePath): bool
    {
        return in_array(strtolower(pathinfo((string) $filePath, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
    }

    public function isVideo($filePath): bool
    {
        return in_array(strtolower(pathinfo((string) $filePath, PATHINFO_EXTENSION)), ['mp4', 'avi', 'mov', 'wmv'], true);
    }

    public function removeUploadedFile($index): void
    {
        if (isset($this->lien[$index])) {
            unset($this->lien[$index]);
            $this->lien = array_values($this->lien);
        }
    }

    #[On('resetForm')]
    public function resetFormFromModal(): void
    {
        $this->resetForm();
    }

    private function rulesForCreate(): array
    {
        return array_merge($this->baseRules(), [
            'lien' => 'required|array|min:1',
            'lien.*' => 'file|mimes:jpg,jpeg,png,gif,mp4,avi,mov,wmv|max:10240',
        ]);
    }

    private function rulesForUpdate(): array
    {
        return array_merge($this->baseRules(), [
            'lien' => 'nullable|array',
            'lien.*' => 'file|mimes:jpg,jpeg,png,gif,mp4,avi,mov,wmv|max:10240',
        ]);
    }

    private function baseRules(): array
    {
        return [
            'designation' => 'required|string|max:255',
            'origine_type' => 'required|in:diocese,doyenne,paroisse,autre',
            'doyenne_id' => $this->origine_type === PhotoVideo::ORIGINE_DOYENNE || $this->origine_type === PhotoVideo::ORIGINE_PAROISSE
                ? 'required|exists:doyennes,id'
                : 'nullable',
            'paroisse_id' => $this->origine_type === PhotoVideo::ORIGINE_PAROISSE
                ? 'required|exists:paroisses,id'
                : 'nullable',
        ];
    }

    private function payload(?string $filePath = null): array
    {
        $doyenneId = null;
        $paroisseId = null;

        if ($this->origine_type === PhotoVideo::ORIGINE_DOYENNE) {
            $doyenneId = $this->doyenne_id ?: null;
        } elseif ($this->origine_type === PhotoVideo::ORIGINE_PAROISSE) {
            $doyenneId = $this->doyenne_id ?: null;
            $paroisseId = $this->paroisse_id ?: null;
        }

        $data = [
            'designation' => $this->designation,
            'origine_type' => $this->origine_type,
            'doyenne_id' => $doyenneId,
            'paroisse_id' => $paroisseId,
        ];

        if ($filePath !== null) {
            $data['liens'] = $filePath;
        }

        return $data;
    }

    private function getFileType($file): string
    {
        $mimeType = $file->getMimeType();

        if (str_starts_with((string) $mimeType, 'image/')) {
            return 'photo';
        }

        if (str_starts_with((string) $mimeType, 'video/')) {
            return 'video';
        }

        return 'other';
    }

    private function resetForm(): void
    {
        $this->reset([
            'photoVideoId',
            'designation',
            'lien',
            'doyenne_id',
            'paroisse_id',
            'editMode',
        ]);
        $this->origine_type = PhotoVideo::ORIGINE_DIOCESE;
        $this->paroisses = [];
        $this->resetErrorBag();
    }
}
