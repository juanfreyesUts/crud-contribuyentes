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
        Schema::create('contribuyentes', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('tipo_documento')->nullable();
            $table->string('documento', 20)->unique()->nullable();
            $table->string('nombres', 255)->nullable();
            $table->string('apellidos', 255)->nullable();
            $table->string('direccion', 255)->nullable();
            $table->string('telefono', 10);
            $table->string('celular', 10)->nullable();
            $table->string('email', 255)->unique()->nullable();
            $table->unsignedSmallInteger('usuario')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contribuyentes');
    }
};
