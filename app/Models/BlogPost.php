<?php

namespace App\Models;

use App\Support\PublicMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    public const STATUT_BROUILLON = 'brouillon';
    public const STATUT_PUBLIE = 'publie';

    /** Nombre de photos supplémentaires (en plus de la couverture). */
    public const MAX_PHOTOS = 4;

    protected $fillable = [
        'blog_category_id', 'user_id', 'titre', 'slug', 'extrait', 'contenu',
        'image_couverture', 'legende_image', 'images', 'tags', 'meta_description',
        'statut', 'publie_le', 'en_vedette', 'nombre_vues',
    ];

    protected $casts = [
        'publie_le' => 'datetime',
        'en_vedette' => 'boolean',
        'nombre_vues' => 'integer',
        'images' => 'array',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => \App\Support\BlogSidebar::forget());
        static::deleted(fn () => \App\Support\BlogSidebar::forget());
    }

    public static function uniqueSlug(string $titre, ?int $ignoreId = null): string
    {
        $base = Str::limit(static::slugify($titre), 180, '') ?: 'article';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    /** Slug lisible : les apostrophes séparent les mots (« l'adoration » → « l-adoration »). */
    public static function slugify(?string $text): string
    {
        return Str::slug(str_replace(["'", '’', '`'], ' ', (string) $text));
    }

    /** Articles visibles par le public : publiés et dont la date de publication est passée. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('statut', self::STATUT_PUBLIE)
            ->whereNotNull('publie_le')
            ->where('publie_le', '<=', now());
    }

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getIsPublishedAttribute(): bool
    {
        return $this->statut === self::STATUT_PUBLIE && $this->publie_le && $this->publie_le->lte(now());
    }

    public function getIsScheduledAttribute(): bool
    {
        return $this->statut === self::STATUT_PUBLIE && $this->publie_le && $this->publie_le->isFuture();
    }

    /** Date de publication à l'heure locale (Goma), pour l'affichage et la saisie. */
    public function getPublieLeLocalAttribute(): ?\Illuminate\Support\Carbon
    {
        return $this->publie_le?->copy()->setTimezone(config('app.local_timezone', config('app.timezone')));
    }

    /**
     * Photos supplémentaires, indexées de 1 à 4 (numéro utilisé par le repère [photoN]).
     *
     * @return array<int, array{numero:int, path:string, url:string, legende:?string}>
     */
    public function getPhotosAttribute(): array
    {
        $photos = [];
        foreach ((array) $this->images as $numero => $photo) {
            $numero = (int) $numero;
            if ($numero < 1 || $numero > self::MAX_PHOTOS || empty($photo['path'])) {
                continue;
            }
            $photos[$numero] = [
                'numero' => $numero,
                'path' => $photo['path'],
                'url' => PublicMedia::encodedUrl($photo['path']),
                'legende' => $photo['legende'] ?? null,
            ];
        }
        ksort($photos);

        return $photos;
    }

    /**
     * Remplace les repères [photo1]…[photo4] du contenu (déjà nettoyé) par les photos.
     *
     * @return array{0:string, 1:array<int,int>} le HTML et les numéros de photos placées
     */
    public function contentWithPhotos(string $html): array
    {
        $photos = $this->photos;
        $used = [];

        $figure = function (int $numero) use ($photos, &$used): string {
            if (! isset($photos[$numero])) {
                return '';
            }
            $used[$numero] = $numero;
            $photo = $photos[$numero];
            $alt = e($photo['legende'] ?: $this->titre);
            $caption = $photo['legende'] ? '<figcaption>'.e($photo['legende']).'</figcaption>' : '';

            return '<figure class="blog-inline-photo"><img src="'.e($photo['url']).'" alt="'.$alt.'" loading="lazy">'.$caption.'</figure>';
        };

        // Repère seul dans son paragraphe : on remplace tout le paragraphe.
        $html = preg_replace_callback(
            '#<p[^>]*>\s*\[\s*photo\s*([1-9])\s*\]\s*</p>#iu',
            fn ($m) => $figure((int) $m[1]),
            $html
        );
        // Repère au milieu d'un texte.
        $html = preg_replace_callback(
            '#\[\s*photo\s*([1-9])\s*\]#iu',
            fn ($m) => $figure((int) $m[1]),
            $html
        );

        return [$html, array_values($used)];
    }

    /** Retire les repères [photoN] d'un texte brut (résumé, temps de lecture). */
    public static function stripPhotoMarkers(string $text): string
    {
        return preg_replace('#\[\s*photo\s*[1-9]\s*\]#iu', ' ', $text);
    }

    public function getCoverUrlAttribute(): string
    {
        return PublicMedia::encodedUrl($this->image_couverture) ?? asset('asset_frontend/images/post-1.png');
    }

    public function getUrlAttribute(): string
    {
        return route('blog.show', ['slug' => $this->slug]);
    }

    /** Résumé : l'extrait saisi, sinon le début du contenu. */
    public function getResumeAttribute(): string
    {
        $text = $this->extrait ?: static::stripPhotoMarkers(html_entity_decode(strip_tags($this->contenu ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        return Str::limit(trim(preg_replace('/\s+/u', ' ', $text)), 180);
    }

    /** Temps de lecture estimé (200 mots / minute). */
    public function getReadingTimeAttribute(): int
    {
        $words = str_word_count(static::stripPhotoMarkers(strip_tags($this->contenu ?? '')));

        return max(1, (int) ceil($words / 200));
    }

    public function getTagListAttribute(): array
    {
        return collect(explode(',', (string) $this->tags))
            ->map(fn ($tag) => trim($tag))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    public function getAuthorNameAttribute(): string
    {
        return $this->author->name ?? 'Croisade Eucharistique';
    }
}
