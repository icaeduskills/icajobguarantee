<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('post_schedulers', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->string('type')->nullable();
            $table->string('category')->nullable();
            $table->string('topic')->nullable();
            $table->string('url')->nullable();
            $table->enum('image_type', ['single', 'carasol'])->default('single');
            $table->string('image_count')->nullable();
            $table->string('primary_keyword')->nullable();
            $table->string('secondary_keyword')->nullable();
            $table->string('final_prompt')->nullable();
            $table->text('instruction')->nullable();
            $table->text('audience')->nullable();
            $table->text('hashtags')->nullable();
            $table->text('pain_points')->nullable();
            $table->string('competitor_url')->nullable();
            $table->text('settings')->nullable();
            $table->dateTime('schedule_date')->nullable();
            $table->enum('status', ['pending', 'scheduled', 'published', 'failed'])->default('pending');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_schedulers');
    }
};