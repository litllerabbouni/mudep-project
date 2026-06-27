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
        Schema::create('mutuelle_infos', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sigle', 50);
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->text('historique')->nullable();
            $table->text('missions')->nullable();
            $table->text('vision')->nullable();
            $table->text('valeurs')->nullable();
            $table->text('objectifs')->nullable();
            $table->text('adresse')->nullable();
            $table->string('telephone', 50)->nullable();
            $table->string('telephone_secondaire', 50)->nullable();
            $table->string('email')->nullable();
            $table->string('boite_postale', 50)->nullable();
            $table->string('site_web')->nullable();
            $table->string('pays', 100)->nullable();
            $table->string('ville', 100)->nullable();
            $table->date('date_creation')->nullable();
            $table->string('numero_agrement', 100)->nullable();
            $table->unsignedInteger('nombre_membres_approx')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutuelle_infos');
    }
};
