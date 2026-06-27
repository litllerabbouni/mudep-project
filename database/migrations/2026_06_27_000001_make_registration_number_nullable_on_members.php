<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // SQLite (tests in-memory) : la colonne est déjà nullable dans la migration de création.
        // ->change() sur SQLite exige doctrine/dbal — on le skippe.
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        Schema::table('members', function (Blueprint $table): void {
            $table->string('registration_number', 50)->nullable()->unique()->change();
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        Schema::table('members', function (Blueprint $table): void {
            $table->string('registration_number', 50)->nullable(false)->unique()->change();
        });
    }
};
