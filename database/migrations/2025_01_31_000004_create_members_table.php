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
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number', 50)->nullable()->unique();
            $table->string('lastname');
            $table->string('firstname');
            $table->enum('gender', ['M', 'F'])->nullable()->default('M');
            $table->date('birth_date')->nullable();
            $table->string('birth_place')->nullable();
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('grandfather_full_name')->nullable();
            $table->string('national_id_number')->nullable()->unique();
            $table->string('marital_status', 50)->nullable();
            $table->string('profession')->nullable();
            $table->string('phone', 50);
            $table->string('phone_secondary', 50)->nullable();
            $table->string('email')->nullable();
            $table->string('postal_box')->nullable();
            $table->text('address')->nullable();
            $table->string('country')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->string('residence')->nullable();
            $table->string('neighborhood')->nullable();
            $table->foreignId('ville_id')->constrained()->cascadeOnDelete();
            $table->foreignId('famille_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('member_categories')->cascadeOnDelete();
            $table->string('status', 30)->default('pending'); // pending, approved, rejected, suspended
            $table->timestamp('adhesion_validated_at')->nullable();
            $table->foreignId('adhesion_validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('rejection_reason')->nullable();
            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
