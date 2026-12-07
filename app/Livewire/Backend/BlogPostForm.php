<?php

namespace App\Livewire\Backend;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Support\HtmlSanitizer;
use App\Support\PublicMedia;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class BlogPostForm extends Component
{
    use WithFileUploads;

    public ?BlogPost $post = null;

    public $titre = '';
    public $slug = '';
    public $extrait = '';
    public $contenu = '';
    public $blog_category_id = '';
    public $tags = '';
    public $meta_description = '';
    public $legende_image = '';
    public $publie_le = '';
    public $en_vedette = false;
    public $image = null;
    public $currentImage = null;
    public $removeImage = false;

    /** Photos supplémentaires enregistrées : [numéro 1-4 => ['path' => ..., 'legende' => ...]]. */
    public array $photos = [];

    /** Nouvelles photos envoyées, par numéro (1-4). */
    public array $newPhotos = [];

    /** Légendes des photos supplémentaires, par numéro. */
    public array $photoLegendes = [];

    /** Numéros des photos enregistrées à supprimer à l'enregistrement. */
    public array $removedPhotos = [];

    /** Document PDF joint (facultatif). */
    public $pdf = null;
    public $currentPdf = null;
    public $pdfNom = '';
    public $removePdf = false;

    /** Image insérée dans le corps de l'article depuis l'éditeur. */
    public $editorImage = null;

    public bool $slugTouched = false;

    public function mount(?BlogPost $post = null): void
    {
        if ($post && $post->exists) {
            $this->post = $post;
            $this->fill($post->only([
                'titre', 'slug', 'extrait', 'contenu', 'tags', 'meta_description', 'legende_image', 'en_vedette',
            ]));
            $this->blog_category_id = $post->blog_category_id ?? '';
            $this->publie_le = $post->publie_le_local?->format('Y-m-d\TH:i') ?? '';
            $this->currentImage = $post->image_couverture;
            $this->currentPdf = $post->fichier_pdf;
            $this->pdfNom = $post->fichier_pdf_nom ?? '';
            foreach ($post->photos as $numero => $photo) {
                $this->photos[$numero] = ['path' => $photo['path'], 'legende' => $photo['legende']];
                $this->photoLegendes[$numero] = $photo['legende'] ?? '';
            }
            $this->slugTouched = true;
        }
    }

    public function updatedTitre($value): void
    {
        if (! $this->slugTouched) {
            $this->slug = BlogPost::slugify($value);
        }
    }

    public function updatedSlug($value): void
    {
        $this->slugTouched = true;
        $this->slug = BlogPost::slugify($value);
    }

    protected function rules(): array
    {
        return [
            'titre' => 'required|string|max:255',
            'slug' => 'nullable|string|max:200',
            'extrait' => 'nullable|string|max:500',
            'contenu' => 'required|string',
            'blog_category_id' => 'nullable|exists:blog_categories,id',
            'tags' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:300',
            'legende_image' => 'nullable|string|max:255',
            'publie_le' => 'nullable|date',
            'en_vedette' => 'boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'newPhotos' => 'array|max:'.BlogPost::MAX_PHOTOS,
            'newPhotos.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'photoLegendes.*' => 'nullable|string|max:255',
            'pdf' => 'nullable|file|mimes:pdf|max:20480',
            'pdfNom' => 'nullable|string|max:150',
        ];
    }

    protected $messages = [
        'titre.required' => 'Le titre est obligatoire.',
        'contenu.required' => 'Le contenu de l\'article est vide.',
        'image.image' => 'La couverture doit être une image.',
        'image.max' => 'La couverture ne doit pas dépasser 5 Mo.',
        'newPhotos.*.image' => 'Le fichier doit être une image.',
        'newPhotos.*.mimes' => 'Formats acceptés : JPG, PNG, WEBP.',
        'newPhotos.*.max' => 'Une photo ne doit pas dépasser 5 Mo.',
        'pdf.mimes' => 'Le document joint doit être un fichier PDF.',
        'pdf.max' => 'Le PDF ne doit pas dépasser 20 Mo.',
        'pdf.uploaded' => 'Le PDF n\'a pas pu être envoyé (fichier trop lourd pour le serveur ?).',
    ];

    /** Retire une photo supplémentaire (supprimée du serveur à l'enregistrement). */
    public function removePhoto(int $numero): void
    {
        unset($this->newPhotos[$numero]);
        if (isset($this->photos[$numero])) {
            $this->removedPhotos[$numero] = $numero;
        }
        $this->resetValidation('newPhotos.'.$numero);
    }

    /** Un nouveau PDF : son nom de fichier sert de nom affiché par défaut. */
    public function updatedPdf(): void
    {
        $this->removePdf = false;
        if ($this->pdf && trim((string) $this->pdfNom) === '') {
            $this->pdfNom = pathinfo($this->pdf->getClientOriginalName(), PATHINFO_FILENAME);
        }
    }

    /** Annule le retrait d'une photo enregistrée. */
    public function restorePhoto(int $numero): void
    {
        unset($this->removedPhotos[$numero]);
    }

    /** Publie immédiatement un article programmé (date de publication = maintenant). */
    public function publishNow()
    {
        $this->publie_le = '';

        return $this->save(BlogPost::STATUT_PUBLIE);
    }

    /** Appelé par l'éditeur après l'envoi d'une image : renvoie son URL publique. */
    public function storeEditorImage(): ?string
    {
        $this->validate(['editorImage' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:5120']);

        $path = PublicMedia::store($this->editorImage, 'uploads/blog/contenu');
        $this->reset('editorImage');

        return PublicMedia::encodedUrl($path);
    }

    public function saveDraft()
    {
        return $this->save(BlogPost::STATUT_BROUILLON);
    }

    public function publish()
    {
        return $this->save(BlogPost::STATUT_PUBLIE);
    }

    private function save(string $statut)
    {
        $this->contenu = HtmlSanitizer::clean($this->contenu);
        $this->validate();

        if (trim(strip_tags($this->contenu, '<img><iframe>')) === '') {
            $this->addError('contenu', 'Le contenu de l\'article est vide.');

            return null;
        }

        // La date est saisie à l'heure de Goma ; elle est stockée dans le fuseau de l'application (UTC).
        $publieLe = $this->publie_le
            ? Carbon::parse($this->publie_le, config('app.local_timezone', config('app.timezone')))->setTimezone(config('app.timezone'))
            : null;
        if ($statut === BlogPost::STATUT_PUBLIE && ! $publieLe) {
            $publieLe = now();
        }

        $data = [
            'titre' => trim($this->titre),
            'slug' => BlogPost::uniqueSlug($this->slug ?: $this->titre, $this->post?->id),
            'extrait' => $this->extrait ?: null,
            'contenu' => $this->contenu,
            'blog_category_id' => $this->blog_category_id ?: null,
            'tags' => $this->normalizeTags($this->tags),
            'meta_description' => $this->meta_description ?: null,
            'legende_image' => $this->legende_image ?: null,
            'statut' => $statut,
            'publie_le' => $publieLe,
            'en_vedette' => (bool) $this->en_vedette,
        ];

        if ($this->image) {
            PublicMedia::delete($this->currentImage);
            $data['image_couverture'] = PublicMedia::store($this->image, 'uploads/blog');
        } elseif ($this->removeImage) {
            PublicMedia::delete($this->currentImage);
            $data['image_couverture'] = null;
        }

        $data['images'] = $this->storePhotos();

        if ($this->pdf) {
            PublicMedia::delete($this->currentPdf);
            $data['fichier_pdf'] = PublicMedia::store($this->pdf, 'uploads/blog/documents');
        } elseif ($this->removePdf) {
            PublicMedia::delete($this->currentPdf);
            $data['fichier_pdf'] = null;
        }
        $hasPdf = $this->pdf || ($this->currentPdf && ! $this->removePdf);
        $data['fichier_pdf_nom'] = $hasPdf ? (trim((string) $this->pdfNom) ?: null) : null;

        if ($this->post) {
            $this->post->update($data);
        } else {
            $this->post = BlogPost::create($data + ['user_id' => auth()->id()]);
        }

        session()->flash('message', $statut === BlogPost::STATUT_PUBLIE
            ? ($publieLe->isFuture()
                ? 'Article programmé : il sera visible sur le site le '.$publieLe->copy()->setTimezone(config('app.local_timezone'))->translatedFormat('d F Y à H:i').'.'
                : 'Article publié avec succès. Il est visible sur le site.')
            : 'Brouillon enregistré.');

        return $this->redirectRoute('blog.admin.edit', ['post' => $this->post], navigate: false);
    }

    /** Enregistre / remplace / supprime les photos supplémentaires et renvoie la liste à stocker. */
    private function storePhotos(): ?array
    {
        $images = [];

        for ($numero = 1; $numero <= BlogPost::MAX_PHOTOS; $numero++) {
            $existing = $this->photos[$numero]['path'] ?? null;
            $upload = $this->newPhotos[$numero] ?? null;
            $path = $existing;

            if ($upload) {
                PublicMedia::delete($existing);
                $path = PublicMedia::store($upload, 'uploads/blog/photos', 'photo-'.$numero.'-'.$upload->getClientOriginalName());
            } elseif (isset($this->removedPhotos[$numero])) {
                PublicMedia::delete($existing);
                $path = null;
            }

            if ($path) {
                $legende = trim((string) ($this->photoLegendes[$numero] ?? ''));
                $images[$numero] = ['path' => $path, 'legende' => $legende !== '' ? $legende : null];
            }
        }

        return $images ?: null;
    }

    private function normalizeTags(?string $tags): ?string
    {
        $list = collect(explode(',', (string) $tags))->map(fn ($t) => trim($t))->filter()->unique()->take(10);

        return $list->isEmpty() ? null : $list->implode(', ');
    }

    public function render()
    {
        return view('livewire.backend.blog-post-form', [
            'categories' => BlogCategory::orderBy('nom')->get(),
        ])->layout('layouts.defaultbackend', [
            'title' => $this->post ? 'Modifier l\'article' : 'Nouvel article',
        ]);
    }
}
