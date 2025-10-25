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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->enum('type', ['cours', 'pitch', 'mentoring', 'traduction', 'autre']);
            $table->enum('role', ['client', 'prestataire']);
            $table->string('location')->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
            
            $table->index(['type', 'role', 'is_available']);
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};