<?php

namespace App\Livewire\Frontend;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Support\BlogSidebar;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class BlogLivewire extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    #[Url(as: 'q', except: '')]
    public $search = '';

    #[Url(except: '')]
    public $categorie = '';

    #[Url(except: '')]
    public $tag = '';

    public function updating($property): void
    {
        if (in_array($property, ['search', 'categorie', 'tag'], true)) {
            $this->resetPage();
        }
    }

    public function filterCategory(string $slug = ''): void
    {
        $this->categorie = $this->categorie === $slug ? '' : $slug;
        $this->resetPage();
    }

    public function filterTag(string $tag = ''): void
    {
        $this->tag = $tag;
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'categorie', 'tag']);
        $this->resetPage();
    }

    public function render()
    {
        $filtering = $this->search !== '' || $this->categorie !== '' || $this->tag !== '';
        $base = BlogPost::published()->with(['category', 'author']);

        // Article « à la une » : seulement sur la première page sans filtre.
        $featured = (! $filtering && $this->getPage() === 1)
            ? (clone $base)->orderByDesc('en_vedette')->latest('publie_le')->first()
            : null;

        $posts = (clone $base)
            ->when($featured, fn ($q) => $q->whereKeyNot($featured->id))
            ->when($this->search, fn ($q) => $q->where(function ($sub) {
                $sub->where('titre', 'like', '%'.$this->search.'%')
                    ->orWhere('extrait', 'like', '%'.$this->search.'%')
                    ->orWhere('tags', 'like', '%'.$this->search.'%');
            }))
            ->when($this->categorie, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $this->categorie)))
            ->when($this->tag, fn ($q) => $q->where('tags', 'like', '%'.$this->tag.'%'))
            ->latest('publie_le')
            ->paginate(9);

        $activeCategory = $this->categorie ? BlogCategory::where('slug', $this->categorie)->first() : null;

        return view('livewire.frontend.blog-livewire', [
            'featured' => $featured,
            'posts' => $posts,
            'activeCategory' => $activeCategory,
            'filtering' => $filtering,
            'sidebar' => BlogSidebar::data(),
        ])->layout('layouts.defaultfrontend', [
            'title' => $activeCategory ? $activeCategory->nom.' — Blog' : 'Blog',
            'metaDescription' => $activeCategory?->description
                ?: 'Actualités, réflexions, témoignages et informations de la Croisade Eucharistique du Diocèse de Goma.',
            'metaImage' => $featured?->cover_url ?? asset('asset_frontend/images/logoce.png'),
            'metaUrl' => route('blog.index'),
        ]);
    }
}
