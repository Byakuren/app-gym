<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inscripciones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('socio_id')
                ->constrained('socios')
                ->onDelete('cascade');

            $table->foreignId('membresia_id')
                ->constrained('membresias')
                ->onDelete('cascade');

            $table->date('fecha_inicio');
            $table->date('fecha_vencimiento');

            $table->enum('estado', [
                'activa',
                'vencida',
                'cancelada'
            ]);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscripciones');
    }
};