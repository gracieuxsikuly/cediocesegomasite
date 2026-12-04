<?php

namespace App\Support;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Support\Facades\Cache;

/** Données de la barre latérale du blog (catégories, populaires, mots-clés), mises en cache 10 min. */
class BlogSidebar
{
    public static function data(): array
    {
        return Cache::remember('blog.sidebar', now()->addMinutes(10), function () {
            return [
                'categories' => BlogCategory::withCount('publishedPosts')
                    ->orderBy('nom')
                    ->get()
                    ->filter(fn ($c) => $c->published_posts_count > 0)
                    ->values(),
                'popular' => BlogPost::published()
                    ->orderByDesc('nombre_vues')
                    ->latest('publie_le')
                    ->take(4)
                    ->get(['id', 'titre', 'slug', 'image_couverture', 'publie_le', 'nombre_vues']),
                'tags' => BlogPost::published()
                    ->latest('publie_le')
                    ->take(50)
                    ->pluck('tags')
                    ->flatMap(fn ($tags) => array_map('trim', explode(',', (string) $tags)))
                    ->filter()
                    ->countBy()
                    ->sortDesc()
                    ->take(15)
                    ->keys()
                    ->all(),
            ];
        });
    }

    public static function forget(): void
    {
        Cache::forget('blog.sidebar');
    }
}
