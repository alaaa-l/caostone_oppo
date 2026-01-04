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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained('members', 'id')
                  ->onDelete('cascade');

            
            $table->foreignId('post_type_id')
                  ->constrained('post_types', 'id')
                  ->onDelete('restrict');
            $table->string('title');
            $table->text('description');
            $table->decimal('amount_requested', 15, 2);
            $table->decimal('amount_funded', 15, 2)->default(0);

            
            $table->enum('status', ['pending','open', 'funded', 'closed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
