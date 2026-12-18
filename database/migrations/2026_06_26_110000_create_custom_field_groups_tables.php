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
        // 1. Create Custom Field Groups Table
        Schema::create('custom_field_groups', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('title');
            $table->string('status')->default('active'); // active, inactive
            $table->timestamps();
        });

        // 2. Create Custom Field Group Model Pivot Table
        Schema::create('custom_field_group_model', function (Blueprint $table) {
            $table->id();
            $table->foreignId('custom_field_group_id')->constrained('custom_field_groups')->onDelete('cascade');
            $table->string('model_type');
            $table->index(['custom_field_group_id', 'model_type'], 'cfg_model_index');
        });

        // 3. Update Custom Fields Table to associate with Group instead of model directly
        Schema::table('custom_fields', function (Blueprint $table) {
            $table->foreignId('custom_field_group_id')->nullable()->after('id')->constrained('custom_field_groups')->onDelete('cascade');
        });

        // 4. Drop obsolete Custom Field Model Pivot Table
        Schema::dropIfExists('custom_field_model');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate obsolete pivot table
        Schema::create('custom_field_model', function (Blueprint $table) {
            $table->id();
            $table->foreignId('custom_field_id')->constrained('custom_fields')->onDelete('cascade');
            $table->string('model_type');
            $table->index(['custom_field_id', 'model_type']);
        });

        // Remove column from custom_fields
        Schema::table('custom_fields', function (Blueprint $table) {
            $table->dropForeign(['custom_field_group_id']);
            $table->dropColumn('custom_field_group_id');
        });

        Schema::dropIfExists('custom_field_group_model');
        Schema::dropIfExists('custom_field_groups');
    }
};
