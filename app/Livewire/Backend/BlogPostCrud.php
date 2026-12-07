<?php

namespace App\Livewire\Backend;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Support\PublicMedia;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class BlogPostCrud extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    #[Url(except: '')]
    public $search = '';

    #[Url(except: '')]
    public $statut = '';

    #[Url(except: '')]
    public $categorie = '';

    public function updating($property): void
    {
        if (in_array($property, ['search', 'statut', 'categorie'], true)) {
            $this->resetPage();
        }
    }

    public function togglePublish(int $id): void
    {
        $post = BlogPost::findOrFail($id);

        if ($post->is_scheduled) {
            // Article programmé : on le publie tout de suite.
            $post->update(['publie_le' => now()]);
            $message = 'Article publié maintenant.';
        } elseif ($post->statut === BlogPost::STATUT_PUBLIE) {
            $post->update(['statut' => BlogPost::STATUT_BROUILLON]);
            $message = 'Article repassé en brouillon.';
        } else {
            $post->update([
                'statut' => BlogPost::STATUT_PUBLIE,
                'publie_le' => $post->publie_le ?? now(),
            ]);
            $message = 'Article publié.';
        }

        LivewireAlert::title('Succès')->text($message)->success()->timer(3000)->show();
    }

    public function toggleFeatured(int $id): void
    {
        $post = BlogPost::findOrFail($id);
        $post->update(['en_vedette' => ! $post->en_vedette]);
    }

    public function deletePost(int $id): void
    {
        LivewireAlert::title('Supprimer l\'article')
            ->text('Cette action est définitive. Continuer ?')
            ->asConfirm()
            ->onConfirm('deleteItem', ['id' => $id])
            ->show();
    }

    public function deleteItem($data): void
    {
        $post = BlogPost::find($data['id'] ?? null);
        if (! $post) {
            return;
        }

        PublicMedia::delete($post->image_couverture);
        PublicMedia::delete($post->fichier_pdf);
        foreach ($post->photos as $photo) {
            PublicMedia::delete($photo['path']);
        }
        $post->delete();

        LivewireAlert::title('Succès')->text('Article supprimé.')->success()->timer(3000)->show();
    }

    public function render()
    {
        $posts = BlogPost::with(['category', 'author'])
            ->when($this->search, fn ($q) => $q->where(function ($sub) {
                $sub->where('titre', 'like', '%'.$this->search.'%')
                    ->orWhere('tags', 'like', '%'.$this->search.'%');
            }))
            ->when($this->statut === 'publie', fn ($q) => $q->published())
            ->when($this->statut === 'programme', fn ($q) => $q->where('statut', BlogPost::STATUT_PUBLIE)->where('publie_le', '>', now()))
            ->when($this->statut === 'brouillon', fn ($q) => $q->where('statut', BlogPost::STATUT_BROUILLON))
            ->when($this->categorie, fn ($q) => $q->where('blog_category_id', $this->categorie))
            ->latest('updated_at')
            ->paginate(10);

        return view('livewire.backend.blog-post-crud', [
            'posts' => $posts,
            'categories' => BlogCategory::orderBy('nom')->get(),
            'stats' => [
                'total' => BlogPost::count(),
                'publies' => BlogPost::published()->count(),
                'programmes' => BlogPost::where('statut', BlogPost::STATUT_PUBLIE)->where('publie_le', '>', now())->count(),
                'brouillons' => BlogPost::where('statut', BlogPost::STATUT_BROUILLON)->count(),
                'vues' => (int) BlogPost::sum('nombre_vues'),
            ],
        ])->layout('layouts.defaultbackend', ['title' => 'Blog - Articles']);
    }
}
