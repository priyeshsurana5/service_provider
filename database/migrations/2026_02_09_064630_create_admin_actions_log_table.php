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
        Schema::create('admin_actions_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
            
            $table->string('action'); // suspend, approve, reject, etc.
            $table->string('model_type'); // Listing, Enquiry, etc.
            $table->unsignedBigInteger('model_id');
            $table->longText('reason')->nullable();
            
            $table->timestamps();
            
            // Index for audit trails
            $table->index(['admin_id', 'created_at']);
            $table->index(['model_type', 'model_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_actions_log');
    }
};
