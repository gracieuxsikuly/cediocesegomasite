<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paroisse extends Model
{
    protected $fillable = [
        'designation',
        'localisation',
        'longitude',
        'latitude',
        'responsable',
        'fonction',
        'contact',
        'count_croisillons',
        'count_feunouveau',
        'count_cadets',
        'count_equap',
        'doyenne_id',
    ];

    protected $casts = [
        'count_croisillons' => 'integer',
        'count_feunouveau' => 'integer',
        'count_cadets' => 'integer',
        'count_equap' => 'integer',
    ];

    public function activitepparoisse()
    {
        return $this->hasMany(Activiteprogramme::class);
    }

    public function doyenne()
    {
        return $this->belongsTo(Doyenne::class, 'doyenne_id');
    }

    public function emissionsRadioMaria()
    {
        return $this->hasMany(EmissionRadioMaria::class);
    }

    public function getTotalMembresAttribute(): int
    {
        return (int) $this->count_croisillons
            + (int) $this->count_feunouveau
            + (int) $this->count_cadets
            + (int) $this->count_equap;
    }
}
