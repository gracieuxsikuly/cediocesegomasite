<?php

namespace App\Models;

use App\Support\PublicMedia;
use Illuminate\Database\Eloquent\Model;

class PhotoVideo extends Model
{
    public const ORIGINE_DIOCESE = 'diocese';
    public const ORIGINE_DOYENNE = 'doyenne';
    public const ORIGINE_PAROISSE = 'paroisse';
    public const ORIGINE_AUTRE = 'autre';

    protected $fillable = [
        'designation',
        'liens',
        'origine_type',
        'doyenne_id',
        'paroisse_id',
    ];

    public static function origineOptions(): array
    {
        return [
            self::ORIGINE_DIOCESE => 'Diocese',
            self::ORIGINE_DOYENNE => 'Doyenne',
            self::ORIGINE_PAROISSE => 'Paroisse',
            self::ORIGINE_AUTRE => 'Autre',
        ];
    }

    public function doyenne()
    {
        return $this->belongsTo(Doyenne::class);
    }

    public function paroisse()
    {
        return $this->belongsTo(Paroisse::class);
    }

    public function getOrigineLabelAttribute(): string
    {
        return match ($this->origine_type) {
            self::ORIGINE_DOYENNE => $this->doyenne->designation ?? 'Doyenne',
            self::ORIGINE_PAROISSE => $this->paroisse->designation
                ?? ($this->doyenne->designation ?? 'Paroisse'),
            self::ORIGINE_AUTRE => 'Autre',
            default => 'Diocese',
        };
    }

    /** URL publique encodée (noms avec espaces/accents) du média. */
    public function getMediaUrlAttribute(): ?string
    {
        return PublicMedia::encodedUrl($this->liens);
    }

    public function getIsVideoAttribute(): bool
    {
        return in_array(strtolower(pathinfo((string) $this->liens, PATHINFO_EXTENSION)), ['mp4', 'webm', 'mov', 'ogv'], true);
    }
}
