<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Instructor extends Model
{
    use HasFactory;

    protected $table = 'instructores';

    protected $fillable = [
        'nombre',
        'especialidad',
        'telefono',
        'email',
        'activo',
    ];

    public function clases()
    {
        return $this->hasMany(Clase::class);
    }
}