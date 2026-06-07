<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membresia extends Model
{
    use HasFactory;

    protected $table = 'membresias';

    protected $fillable = [
        'tipo',
        'precio',
        'cantidad_clases',
    ];

    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class);
    }
}