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
        Schema::create('adultos_mayores', function (Blueprint $table) {
            $table->id();

            $table->string('nombre');
            $table->integer('edad');

            $table->string('ciudad');

            $table->text('historia_corta')->nullable();

            $table->string('foto')->nullable();

            $table->date('fecha_nacimiento')->nullable();

            $table->boolean('activo')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adulto_mayors');
    }
};
