<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Ajoute la colonne slug à la table regions si elle n'existe pas.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('regions', 'slug')) {
            Schema::table('regions', function (Blueprint $table) {
                $table->string('slug')->unique()->nullable()->after('name');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('regions', 'slug')) {
            Schema::table('regions', function (Blueprint $table) {
                $table->dropColumn('slug');
            });
        }
    }
};
