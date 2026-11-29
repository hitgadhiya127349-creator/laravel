<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_exercises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')->constrained('workout_plans')->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('day_label', 40)->default('');
            $table->string('exercise_name', 100);
            $table->string('sets', 30);
            $table->string('reps', 40);
            $table->string('rest_period', 30)->default('');
            $table->string('notes', 250)->default('');

            $table->index(['plan_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_exercises');
    }
};
