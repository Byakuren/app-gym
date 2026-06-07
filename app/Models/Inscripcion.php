<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    use HasFactory;

    protected $table = 'inscripciones';

    protected $fillable = [
        'socio_id',
        'membresia_id',
        'fecha_inicio',
        'fecha_vencimiento',
        'estado',
    ];

    public function socio()
    {
        return $this->belongsTo(Socio::class);
    }

    public function membresia()
    {
        return $this->belongsTo(Membresia::class);
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }
}