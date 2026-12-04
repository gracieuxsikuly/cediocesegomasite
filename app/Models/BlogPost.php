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

    protected $fillable = [
        'blog_category_id', 'user_id', 'titre', 'slug', 'extrait', 'contenu',
        'image_couverture', 'legende_image', 'tags', 'meta_description',
        'statut', 'publie_le', 'en_vedette', 'nombre_vues',
    ];

    protected $casts = [
        'publie_le' => 'datetime',
        'en_vedette' => 'boolean',
        'nombre_vues' => 'integer',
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
        $text = $this->extrait ?: html_entity_decode(strip_tags($this->contenu ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return Str::limit(trim(preg_replace('/\s+/u', ' ', $text)), 180);
    }

    /** Temps de lecture estimé (200 mots / minute). */
    public function getReadingTimeAttribute(): int
    {
        $words = str_word_count(strip_tags($this->contenu ?? ''));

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
