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
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 50)->nullable()->unique();
            $table->string('donor_name');
            $table->string('phone', 50)->nullable();
            $table->string('email')->nullable();
            $table->unsignedDecimal('amount', 12, 0);
            $table->text('description')->nullable();
            $table->date('date');
            $table->string('payment_method', 50)->nullable(); // cash, transfer, check, mobile_money, etc.
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
