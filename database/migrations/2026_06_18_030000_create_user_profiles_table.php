<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('avatar_path')->nullable();
            $table->float('weight_kg')->nullable();
            $table->float('height_cm')->nullable();
            $table->string('fitness_goal')->default('maintenance');
            $table->integer('daily_calorie_target')->default(2000);
            $table->integer('daily_protein_target')->default(120);
            $table->integer('daily_carbs_target')->default(250);
            $table->integer('daily_fat_target')->default(65);
            $table->string('diet_method')->nullable();
            $table->string('diet_schedule')->nullable();
            $table->boolean('diet_active')->default(false);
            $table->json('connected_apps')->nullable();
            $table->boolean('is_premium')->default(false);
            $table->boolean('meal_reminder_active')->default(false);
            $table->timestamp('reminder_time')->nullable();
            $table->date('member_since');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
