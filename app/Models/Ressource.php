<?php

namespace App\Models;

use App\Support\PublicMedia;
use Illuminate\Database\Eloquent\Model;

class Ressource extends Model
{
    protected $fillable = ['titre', 'description', 'typeressource', 'file', 'formatressource', 'nombre_vues'];

    protected $casts = [
        'nombre_vues' => 'integer',
    ];

    /** URL publique du fichier (gère aussi les anciens chemins "storage/..."). */
    public function getFileUrlAttribute(): ?string
    {
        return PublicMedia::encodedUrl($this->file);
    }

    public function getFileExistsAttribute(): bool
    {
        return PublicMedia::exists($this->file);
    }

    public function getFileExtensionAttribute(): string
    {
        return strtolower(pathinfo((string) $this->file, PATHINFO_EXTENSION));
    }

    /** Type d'aperçu : pdf, audio, video, image ou file. */
    public function getPreviewTypeAttribute(): string
    {
        $ext = $this->file_extension;

        return match (true) {
            $ext === 'pdf' => 'pdf',
            in_array($ext, ['mp3', 'wav', 'm4a', 'aac', 'oga'], true) => 'audio',
            in_array($ext, ['mp4', 'webm', 'ogg', 'ogv', 'mov'], true) => 'video',
            in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp'], true) => 'image',
            default => $this->formatressource ?: 'file',
        };
    }
}
