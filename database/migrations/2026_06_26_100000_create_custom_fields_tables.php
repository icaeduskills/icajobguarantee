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
        // Custom Fields Table
        Schema::create('custom_fields', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name')->unique();
            $table->string('label');
            $table->string('type'); // text, textarea, select, checkbox, radio, date, etc.
            $table->text('options')->nullable(); // choices for select, checkbox, radio
            $table->boolean('is_required')->default(false);
            $table->timestamps();
        });

        // Custom Field Model Assignment Table
        Schema::create('custom_field_model', function (Blueprint $table) {
            $table->id();
            $table->foreignId('custom_field_id')->constrained('custom_fields')->onDelete('cascade');
            $table->string('model_type');
            $table->index(['custom_field_id', 'model_type']);
        });

        // Custom Field Values Table
        Schema::create('custom_field_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('custom_field_id')->constrained('custom_fields')->onDelete('cascade');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->longText('value')->nullable();
            $table->timestamps();

            $table->index(['model_type', 'model_id']);
            $table->unique(['custom_field_id', 'model_type', 'model_id'], 'cf_values_unique_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_field_values');
        Schema::dropIfExists('custom_field_model');
        Schema::dropIfExists('custom_fields');
    }
};
