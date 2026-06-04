<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('canciones', function (Blueprint $table) {
            // URL del preview de 30s en Spotify. Nullable porque no todas las
            // canciones tienen preview disponible.
            $table->string('preview_url', 500)->nullable()->after('duracion');
        });
    }

    public function down(): void
    {
        Schema::table('canciones', function (Blueprint $table) {
            $table->dropColumn('preview_url');
        });
    }
};
