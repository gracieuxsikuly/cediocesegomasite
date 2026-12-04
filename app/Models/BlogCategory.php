<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogCategory extends Model
{
    protected $fillable = ['nom', 'slug', 'description', 'couleur'];

    protected static function booted(): void
    {
        static::saving(function (BlogCategory $category) {
            if (! $category->slug || $category->isDirty('nom')) {
                $category->slug = static::uniqueSlug($category->nom, $category->id);
            }
        });
        static::saved(fn () => \App\Support\BlogSidebar::forget());
        static::deleted(fn () => \App\Support\BlogSidebar::forget());
    }

    public static function uniqueSlug(string $nom, ?int $ignoreId = null): string
    {
        $base = Str::slug($nom) ?: 'categorie';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function posts()
    {
        return $this->hasMany(BlogPost::class);
    }

    public function publishedPosts()
    {
        return $this->hasMany(BlogPost::class)->published();
    }
}
