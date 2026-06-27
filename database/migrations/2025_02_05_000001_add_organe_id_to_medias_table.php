<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Les actualités, projets et organes peuvent avoir plusieurs images via la table medias.
     */
    public function up(): void
    {
        Schema::table('medias', function (Blueprint $table) {
            $table->foreignId('organe_id')->nullable()->after('projet_id')->constrained('organes')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('medias', function (Blueprint $table) {
            $table->dropForeign(['organe_id']);
        });
    }
};
