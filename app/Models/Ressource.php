<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ressource extends Model
{
    protected $fillable = ['titre', 'description', 'typeressource','file','formatressource', 'nombre_vues'];

    protected $casts = [
        'nombre_vues' => 'integer',
    ];
}
