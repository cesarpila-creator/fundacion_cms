<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdultoMayor extends Model
{
    protected $table = 'adultos_mayores';

    protected $fillable = [
        'nombre',
        'edad',
        'ciudad',
        'historia_corta',
        'foto',
        'fecha_nacimiento',
        'activo'
    ];
}