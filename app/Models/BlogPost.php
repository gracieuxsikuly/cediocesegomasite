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
        'image_couverture', 'legende_image', 'images', 'fichier_pdf', 'fichier_pdf_nom', 'tags', 'meta_description',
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
                'portrait' => static::isPortrait($photo['path']),
            ];
        }
        ksort($photos);

        return $photos;
    }

    /** Document PDF joint (facultatif). */
    public function getPdfUrlAttribute(): ?string
    {
        return $this->fichier_pdf ? PublicMedia::encodedUrl($this->fichier_pdf) : null;
    }

    /** Nom affiché et proposé au téléchargement, toujours terminé par .pdf. */
    public function getPdfNameAttribute(): ?string
    {
        if (! $this->fichier_pdf) {
            return null;
        }
        $name = trim((string) $this->fichier_pdf_nom) ?: Str::limit(static::slugify($this->titre), 80, '').'.pdf';

        return Str::endsWith(Str::lower($name), '.pdf') ? $name : $name.'.pdf';
    }

    /** Taille lisible du PDF (ex. « 1,2 Mo »). */
    public function getPdfSizeAttribute(): ?string
    {
        $bytes = $this->fichier_pdf ? @filesize(public_path($this->fichier_pdf)) : false;
        if (! $bytes) {
            return null;
        }

        return $bytes >= 1048576
            ? number_format($bytes / 1048576, 1, ',', ' ').' Mo'
            : max(1, (int) round($bytes / 1024)).' Ko';
    }

    /** Photo plus haute que large (sert à choisir la mise en page). */
    public static function isPortrait(string $path): bool
    {
        static $cache = [];

        if (! array_key_exists($path, $cache)) {
            $size = @getimagesize(public_path($path));
            $cache[$path] = $size ? $size[1] > $size[0] * 1.05 : false;
        }

        return $cache[$path];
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
        // Espace après chaque bloc pour ne pas coller les mots (« spectacleAu cours »).
        $html = preg_replace('#</(p|h[1-6]|li|blockquote|div|pre)>|<br\s*/?>#i', '$0 ', $this->contenu ?? '');
        $text = $this->extrait ?: static::stripPhotoMarkers(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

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
