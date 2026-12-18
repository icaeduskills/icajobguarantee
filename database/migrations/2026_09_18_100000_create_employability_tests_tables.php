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
        Schema::create('employability_tests', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('instructions')->nullable();
            $table->decimal('total_marks', 8, 2)->default(100.00);
            $table->integer('total_time_limit')->comment('Duration in minutes')->default(60);
            $table->decimal('pass_marks', 8, 2)->default(40.00);
            $table->decimal('negative_marks_per_question', 5, 2)->default(0.00);
            $table->boolean('randomize_questions')->default(false);
            $table->boolean('prevent_copy_paste')->default(true);
            $table->boolean('prevent_right_click')->default(true);
            $table->boolean('prevent_dev_tools')->default(true);
            $table->enum('status', ['active', 'inactive', 'draft'])->default('active');
            $table->timestamps();
        });

        Schema::create('employability_question_sets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employability_test_id')->constrained('employability_tests')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('set_time_limit')->nullable()->comment('Set time limit in minutes');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('employability_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employability_test_id')->constrained('employability_tests')->onDelete('cascade');
            $table->foreignId('question_set_id')->nullable()->constrained('employability_question_sets')->onDelete('set null');
            $table->longText('question');
            $table->enum('question_type', ['mcq', 'text'])->default('mcq');
            $table->decimal('marks', 5, 2)->default(1.00);
            $table->decimal('negative_marks', 5, 2)->default(0.00);
            $table->integer('time_limit')->nullable()->comment('Question time limit in seconds');
            $table->text('explanation')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('employability_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('employability_questions')->onDelete('cascade');
            $table->text('option_text');
            $table->boolean('is_correct')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('employability_test_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employability_test_id')->constrained('employability_tests')->onDelete('cascade');
            $table->string('candidate_name');
            $table->string('candidate_email');
            $table->string('candidate_phone')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->dateTime('start_time');
            $table->dateTime('end_time')->nullable();
            $table->integer('time_taken')->nullable()->comment('Time taken in seconds');
            $table->decimal('total_score', 8, 2)->default(0.00);
            $table->decimal('percentage', 5, 2)->default(0.00);
            $table->enum('status', ['in_progress', 'completed', 'timed_out'])->default('in_progress');
            $table->json('answers_data')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employability_test_attempts');
        Schema::dropIfExists('employability_answers');
        Schema::dropIfExists('employability_questions');
        Schema::dropIfExists('employability_question_sets');
        Schema::dropIfExists('employability_tests');
    }
};
