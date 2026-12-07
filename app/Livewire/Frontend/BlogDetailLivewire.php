<?php

namespace App\Livewire\Frontend;

use App\Models\BlogPost;
use App\Support\BlogSidebar;
use App\Support\BlogContentRenderer;
use Illuminate\Support\Str;
use Livewire\Component;

class BlogDetailLivewire extends Component
{
    public int $postId;

    public function mount(string $slug): void
    {
        $post = BlogPost::published()->where('slug', $slug)->firstOrFail();
        $this->postId = $post->id;

        // Une lecture comptée par session (requête directe : pas d'événement de modèle).
        $key = 'blog_viewed_'.$post->id;
        if (! session()->has($key)) {
            BlogPost::whereKey($post->id)->increment('nombre_vues');
            session()->put($key, true);
        }
    }

    public function render()
    {
        $post = BlogPost::with(['category', 'author'])->findOrFail($this->postId);

        $published = BlogPost::published();
        $previous = (clone $published)->where('publie_le', '<', $post->publie_le)->latest('publie_le')->first(['id', 'titre', 'slug']);
        $next = (clone $published)->where('publie_le', '>', $post->publie_le)->oldest('publie_le')->first(['id', 'titre', 'slug']);

        $related = BlogPost::published()
            ->with('category')
            ->whereKeyNot($post->id)
            ->when($post->blog_category_id, fn ($q) => $q->orderByRaw('blog_category_id = ? desc', [$post->blog_category_id]))
            ->latest('publie_le')
            ->take(3)
            ->get();

        // Photos placées dans le texte, citations et listes mises en forme ; le reste en galerie.
        $rendered = BlogContentRenderer::render($post);

        $description = $post->meta_description ?: Str::limit($post->resume, 160);

        return view('livewire.frontend.blog-detail-livewire', [
            'post' => $post,
            'contenu' => $rendered['html'],
            'gallery' => $rendered['gallery'],
            'previous' => $previous,
            'next' => $next,
            'related' => $related,
            'sidebar' => BlogSidebar::data(),
        ])->layout('layouts.defaultfrontend', [
            'title' => $post->titre,
            'metaDescription' => $description,
            'metaImage' => $post->cover_url,
            'metaUrl' => $post->url,
            'metaType' => 'article',
            'metaKeywords' => $post->tags ?: null,
        ]);
    }
}
