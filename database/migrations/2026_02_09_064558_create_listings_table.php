<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();

            $table->string('title');
            $table->longText('description');

            $table->enum('pricing_type', ['hourly', 'fixed']);
            $table->decimal('price', 10, 2);

            $table->string('city')->index();
            $table->string('suburb')->index();

            $table->enum('status', ['draft', 'pending', 'approved', 'suspended'])->default('draft')->index();

            $table->timestamps();

            // Fulltext search (works on MySQL 5.7+)
            $table->fullText(['title', 'description']);
            
            // Composite indexes for filtering queries
            $table->index(['category_id', 'status', 'created_at']);
            $table->index(['status', 'city', 'suburb']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
