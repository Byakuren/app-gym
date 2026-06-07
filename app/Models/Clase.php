<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clase extends Model
{
    use HasFactory;

    protected $table = 'clases';

    protected $fillable = [
        'nombre',
        'tipo',
        'instructor_id',
        'dias_horario',
        'cupo_maximo',
    ];

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }
}