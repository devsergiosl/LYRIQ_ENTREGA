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
        Schema::create('listas_de_reproduccion', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_lista');
            $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade');
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->enum('privacidad', ['público', 'privado']);
            $table->timestamps();
        });

        Schema::create('cancion_lista', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lista_id')->constrained('listas_de_reproduccion')->onDelete('cascade');
            $table->foreignId('cancion_id')->constrained('canciones')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cancion_lista');
        Schema::dropIfExists('listas_de_reproduccion');
    }
};
