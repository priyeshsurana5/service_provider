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
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('provider_id')->constrained('users')->cascadeOnDelete();
            
            $table->string('subject');
            $table->longText('message');
            
            $table->enum('status', ['open', 'replied', 'closed'])->default('open')->index();
            
            $table->timestamp('replied_at')->nullable();
            $table->timestamps();
            
            // Indexes for common queries
            $table->index(['customer_id', 'created_at']);
            $table->index(['provider_id', 'created_at']);
            $table->index(['listing_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
