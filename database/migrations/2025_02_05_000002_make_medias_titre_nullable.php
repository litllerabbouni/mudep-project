<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // SQLite (tests in-memory) : titre est déjà nullable dans la migration de création.
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        Schema::table('medias', function (Blueprint $table) {
            $table->string('titre')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        Schema::table('medias', function (Blueprint $table) {
            $table->string('titre')->nullable(false)->change();
        });
    }
};
