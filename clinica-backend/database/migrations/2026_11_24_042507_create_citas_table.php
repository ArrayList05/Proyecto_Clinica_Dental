<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->string('rut', 12);
            $table->string('nombre', 100);
            $table->string('apellido', 100);
            $table->string('telefono', 15)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('sucursal', 100);
            $table->string('profesional', 100);
            $table->string('box', 50);
            $table->string('hora', 10);
            $table->date('fecha');
            $table->string('procedimiento', 100);
            $table->integer('duracion')->default('30');
            $table->integer('valor_tratamiento')->default('0');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
