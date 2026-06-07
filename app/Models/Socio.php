<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Socio extends Model
{
    use HasFactory;

    protected $table = 'socios';

    protected $fillable = [
        'nombre',
        'documento',
        'email',
        'telefono',
        'fecha_nacimiento',
        'fecha_alta',
        'activo',
    ];

    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class);
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }
}