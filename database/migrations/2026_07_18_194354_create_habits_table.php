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
        Schema::create('habits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('color')->default('primary'); // Bootstrap class name (e.g. primary, success, danger, warning)
            $table->string('icon')->default('check-circle'); // Bootstrap Icon name
            $table->enum('frequency', ['daily', 'weekly'])->default('daily');
            $table->unsignedInteger('target_count')->default(1);
            $table->time('reminder_time')->nullable();
            $table->enum('status', ['active', 'archived'])->default('active');
            $table->timestamps();
            $table->softDeletes(); // Support restore / soft delete feature

            // Add index for performance optimization when searching/filtering
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('habits');
    }
};
