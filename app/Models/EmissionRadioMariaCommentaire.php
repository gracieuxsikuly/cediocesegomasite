<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmissionRadioMariaCommentaire extends Model
{
    protected $fillable = [
        'emission_radio_maria_id',
        'nom',
        'content',
    ];

    public function emission()
    {
        return $this->belongsTo(EmissionRadioMaria::class, 'emission_radio_maria_id');
    }
}