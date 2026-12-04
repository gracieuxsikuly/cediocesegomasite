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
            $this->publie_le = $post->publie_le?->format('Y-m-d\TH:i') ?? '';
            $this->currentImage = $post->image_couverture;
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
        ];
    }

    protected $messages = [
        'titre.required' => 'Le titre est obligatoire.',
        'contenu.required' => 'Le contenu de l\'article est vide.',
        'image.image' => 'La couverture doit être une image.',
        'image.max' => 'La couverture ne doit pas dépasser 5 Mo.',
    ];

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

        $publieLe = $this->publie_le ? Carbon::parse($this->publie_le) : null;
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

        if ($this->post) {
            $this->post->update($data);
        } else {
            $this->post = BlogPost::create($data + ['user_id' => auth()->id()]);
        }

        session()->flash('message', $statut === BlogPost::STATUT_PUBLIE
            ? ($publieLe->isFuture() ? 'Article programmé pour le '.$publieLe->translatedFormat('d F Y à H:i').'.' : 'Article publié avec succès.')
            : 'Brouillon enregistré.');

        return $this->redirectRoute('blog.admin.edit', ['post' => $this->post], navigate: false);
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
