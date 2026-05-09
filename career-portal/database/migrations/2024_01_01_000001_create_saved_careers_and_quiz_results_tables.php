<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // saved_careers table
        if (!Schema::hasTable('saved_careers')) {
            Schema::create('saved_careers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('career_id')->constrained()->onDelete('cascade');
                $table->timestamps();

                // Prevent duplicate saves
                $table->unique(['user_id', 'career_id']);
            });
        }

        // quiz_results table
        if (!Schema::hasTable('quiz_results')) {
            Schema::create('quiz_results', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->text('analysis')->nullable();
                $table->json('recommended_career_ids')->nullable();
                $table->json('scores')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('saved_careers');
        Schema::dropIfExists('quiz_results');
    }
};
