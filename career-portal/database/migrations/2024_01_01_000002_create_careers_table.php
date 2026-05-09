<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('careers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category');
            $table->text('description');
            $table->text('overview')->nullable();
            $table->json('key_skills')->nullable();
            $table->json('subjects_needed')->nullable();
            $table->string('min_salary')->nullable();
            $table->string('max_salary')->nullable();
            $table->string('international_salary')->nullable();
            $table->enum('difficulty', ['easy','moderate','hard'])->default('moderate');
            $table->integer('years_to_complete')->default(4);
            $table->json('top_universities_pk')->nullable();
            $table->json('job_titles')->nullable();
            $table->text('scope_in_pakistan')->nullable();
            $table->string('icon')->default('💼');
            $table->boolean('is_featured')->default(false);
            $table->integer('popularity_score')->default(0);
            $table->timestamps();
        });
        Schema::create('saved_careers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('career_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->unique(['user_id','career_id']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('saved_careers');
        Schema::dropIfExists('careers');
    }
};
