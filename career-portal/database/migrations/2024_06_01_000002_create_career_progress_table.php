<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Career roadmap steps
        if (!Schema::hasTable('career_roadmap_steps')) {
            Schema::create('career_roadmap_steps', function (Blueprint $table) {
                $table->id();
                $table->foreignId('career_id')
                    ->constrained()
                    ->cascadeOnDelete();

                $table->string('title');
                $table->text('description')->nullable();
                $table->integer('step_order')->default(0);
                $table->string('duration')->nullable(); // e.g. 3-6 months
                $table->string('resources')->nullable();
                $table->timestamps();
            });
        }

        // Student progress
        if (!Schema::hasTable('student_progress')) {
            Schema::create('student_progress', function (Blueprint $table) {
                $table->id();

                $table->foreignId('user_id')
                    ->constrained()
                    ->cascadeOnDelete();

                $table->foreignId('career_roadmap_step_id')
                    ->constrained()
                    ->cascadeOnDelete();

                $table->boolean('is_completed')->default(false);
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();

                $table->unique([
                    'user_id',
                    'career_roadmap_step_id'
                ]);
            });
        }

        // Followed careers
        if (!Schema::hasTable('student_followed_careers')) {
            Schema::create('student_followed_careers', function (Blueprint $table) {
                $table->id();

                $table->foreignId('user_id')
                    ->constrained()
                    ->cascadeOnDelete();

                $table->foreignId('career_id')
                    ->constrained()
                    ->cascadeOnDelete();

                $table->timestamps();

                $table->unique([
                    'user_id',
                    'career_id'
                ]);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('student_followed_careers');
        Schema::dropIfExists('student_progress');
        Schema::dropIfExists('career_roadmap_steps');
    }
};