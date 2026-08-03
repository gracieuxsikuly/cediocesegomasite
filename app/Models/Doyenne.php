<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doyenne extends Model
{
    protected $fillable = [
        'designation',
        'localisation',
        'responsable',
        'fonction',
        'contact',
    ];

    public function activitedoyenne()
    {
        return $this->hasMany(Activiteprogramme::class);
    }

    public function paroisse()
    {
        return $this->hasMany(Paroisse::class);
    }

    public function paroisses()
    {
        return $this->hasMany(Paroisse::class);
    }

    public function rapportdoyennes()
    {
        return $this->hasMany(Rapportdoyenne::class);
    }

    public function getCountCroisillonsAttribute(): int
    {
        if (array_key_exists('paroisses_sum_count_croisillons', $this->attributes)) {
            return (int) $this->attributes['paroisses_sum_count_croisillons'];
        }

        return (int) $this->paroisses()->sum('count_croisillons');
    }

    public function getCountFeunouveauAttribute(): int
    {
        if (array_key_exists('paroisses_sum_count_feunouveau', $this->attributes)) {
            return (int) $this->attributes['paroisses_sum_count_feunouveau'];
        }

        return (int) $this->paroisses()->sum('count_feunouveau');
    }

    public function getCountCadetsAttribute(): int
    {
        if (array_key_exists('paroisses_sum_count_cadets', $this->attributes)) {
            return (int) $this->attributes['paroisses_sum_count_cadets'];
        }

        return (int) $this->paroisses()->sum('count_cadets');
    }

    public function getCountEquapAttribute(): int
    {
        if (array_key_exists('paroisses_sum_count_equap', $this->attributes)) {
            return (int) $this->attributes['paroisses_sum_count_equap'];
        }

        return (int) $this->paroisses()->sum('count_equap');
    }

    public function getTotalMembresAttribute(): int
    {
        return $this->count_croisillons
            + $this->count_feunouveau
            + $this->count_cadets
            + $this->count_equap;
    }

    public function scopeWithMemberStats($query)
    {
        return $query
            ->withSum('paroisses as paroisses_sum_count_croisillons', 'count_croisillons')
            ->withSum('paroisses as paroisses_sum_count_feunouveau', 'count_feunouveau')
            ->withSum('paroisses as paroisses_sum_count_cadets', 'count_cadets')
            ->withSum('paroisses as paroisses_sum_count_equap', 'count_equap');
    }
}
