<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Une ligne par année couverte par un paiement (1 000 FCFA = 1 année).
     */
    public function up(): void
    {
        Schema::create('cotisation_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cotisation_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('annee');
            $table->unsignedDecimal('montant', 12, 0)->default(1000);
            $table->timestamps();

            $table->unique(['cotisation_id', 'annee']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cotisation_details');
    }
};
