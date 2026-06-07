<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id();

            $table->foreignId('socio_id')
                ->constrained('socios')
                ->onDelete('cascade');

            $table->foreignId('clase_id')
                ->constrained('clases')
                ->onDelete('cascade');

            $table->dateTime('hora_entrada');
            $table->dateTime('hora_salida')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};