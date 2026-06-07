<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    use HasFactory;

    protected $table = 'asistencias';

    protected $fillable = [
        'socio_id',
        'clase_id',
        'hora_entrada',
        'hora_salida',
    ];

    public function socio()
    {
        return $this->belongsTo(Socio::class);
    }

    public function clase()
    {
        return $this->belongsTo(Clase::class);
    }
}