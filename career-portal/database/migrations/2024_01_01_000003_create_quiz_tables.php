<?php
// database/migrations/2024_01_01_000003_create_quiz_tables.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {

        Schema::create('quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->text('question');
            $table->string('category'); // interest, skill, personality, value
            $table->json('options'); // [{"text": "...", "score": {"Engineering": 3, "Arts": 1}}]
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('quiz_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('session_id')->nullable(); // for guests
            $table->json('answers'); // {question_id: option_index}
            $table->json('scores'); // {Engineering: 25, Medical: 18, ...}
            $table->json('recommended_careers'); // top 3 career IDs
            $table->text('analysis')->nullable();
            $table->timestamps();
        });

        Schema::create('counselors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title'); // "Senior Career Counselor"
            $table->text('bio');
            $table->string('specialization'); // "Engineering & Technology"
            $table->json('expertise_areas'); // ["Engineering", "IT", "Abroad Studies"]
            $table->integer('experience_years')->default(1);
            $table->decimal('session_fee', 8, 2); // PKR
            $table->string('session_duration')->default('60 min');
            $table->json('availability'); // {"monday": ["10:00","11:00",...], ...}
            $table->string('photo')->nullable();
            $table->string('linkedin')->nullable();
            $table->decimal('rating', 3, 2)->default(5.00);
            $table->integer('total_sessions')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('counselor_id')->constrained()->onDelete('cascade');
            $table->date('booking_date');
            $table->time('booking_time');
            $table->string('meeting_type')->default('online'); // online, in-person
            $table->text('student_message')->nullable();
            $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled'])->default('pending');
            $table->decimal('fee', 8, 2);
            $table->enum('payment_status', ['unpaid', 'paid', 'refunded'])->default('unpaid');
            $table->string('meeting_link')->nullable();
            $table->text('counselor_notes')->nullable();
            $table->integer('rating')->nullable();
            $table->text('review')->nullable();
            $table->timestamps();
        });

        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt');
            $table->longText('content');
            $table->string('category'); // Career Tips, Success Stories, Field Guide, Abroad Studies
            $table->string('cover_image')->nullable();
            $table->json('tags')->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->integer('views')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('counselors');
        Schema::dropIfExists('quiz_results');
        Schema::dropIfExists('quiz_questions');
    }
};
