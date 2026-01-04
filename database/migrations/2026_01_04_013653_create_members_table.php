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
            $table->foreignId('id')->constrained('users')->onDelete('cascade')->primary();
            $table->enum('gender', ['male', 'female'])->nullable();

            $table->date('date_of_birth')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('location', 100)->nullable();
            $table->enum('occupation', ['student', 'employed', 'unemployed', 'freelancer', 'small_business', 'other'])->nullable();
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
