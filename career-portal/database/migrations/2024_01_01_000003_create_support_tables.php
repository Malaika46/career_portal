<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        // Quiz Questions
        if (!Schema::hasTable('quiz_questions')) {
            Schema::create('quiz_questions', function (Blueprint $table) {
                $table->id();
                $table->text('question');
                $table->string('category')->default('interest');
                $table->json('options');
                $table->integer('order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // Quiz Results
        if (!Schema::hasTable('quiz_results')) {
            Schema::create('quiz_results', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained()
                    ->nullOnDelete();

                $table->string('session_id')->nullable();
                $table->json('answers');
                $table->json('scores');
                $table->json('recommended_careers')->nullable();
                $table->text('analysis')->nullable();
                $table->timestamps();
            });
        }

        // Counselors
        if (!Schema::hasTable('counselors')) {
            Schema::create('counselors', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')
                    ->constrained()
                    ->cascadeOnDelete();

                $table->string('title');
                $table->text('bio');
                $table->string('specialization');
                $table->json('expertise_areas')->nullable();
                $table->integer('experience_years')->default(1);
                $table->decimal('session_fee', 8, 2);
                $table->string('session_duration')->default('60 min');
                $table->json('availability')->nullable();
                $table->string('photo')->nullable();
                $table->string('linkedin')->nullable();
                $table->decimal('rating', 3, 2)->default(5.00);
                $table->integer('total_sessions')->default(0);
                $table->boolean('is_active')->default(true);
                $table->boolean('is_verified')->default(false);
                $table->timestamps();
            });
        }

        // Bookings
        if (!Schema::hasTable('bookings')) {
            Schema::create('bookings', function (Blueprint $table) {
                $table->id();

                $table->foreignId('user_id')
                    ->constrained()
                    ->cascadeOnDelete();

                $table->foreignId('counselor_id')
                    ->constrained()
                    ->cascadeOnDelete();

                $table->date('booking_date');
                $table->time('booking_time');
                $table->string('meeting_type')->default('online');
                $table->text('student_message')->nullable();

                $table->enum('status', [
                    'pending',
                    'confirmed',
                    'completed',
                    'cancelled'
                ])->default('pending');

                $table->decimal('fee', 8, 2);
                $table->string('meeting_link')->nullable();
                $table->integer('rating')->nullable();
                $table->text('review')->nullable();

                $table->timestamps();
            });
        }

        // Blog Posts
        if (!Schema::hasTable('blog_posts')) {
            Schema::create('blog_posts', function (Blueprint $table) {
                $table->id();

                $table->foreignId('user_id')
                    ->constrained()
                    ->cascadeOnDelete();

                $table->string('title');
                $table->string('slug')->unique();
                $table->text('excerpt');
                $table->longText('content');
                $table->string('category');
                $table->string('cover_image')->nullable();
                $table->json('tags')->nullable();

                $table->enum('status', [
                    'draft',
                    'published'
                ])->default('draft');

                $table->integer('views')->default(0);
                $table->timestamp('published_at')->nullable();

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('counselors');
        Schema::dropIfExists('quiz_results');
        Schema::dropIfExists('quiz_questions');
    }
};