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
        Schema::create('post_types', function (Blueprint $table) {
           $table->id(); 
            $table->string('name')->unique(); 
            $table->decimal('fee_percentage', 5, 2)->nullable()->comment('Fee applied for loans, e.g., 5%');
            $table->decimal('profit_share_percentage', 5, 2)->nullable()->comment('Profit/Loss share for investment posts');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_types');
    }
};
