<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workout_plans', function (Blueprint $table) {
            $table->id();
            $table->string('plan_name', 120);
            $table->string('member_name', 80)->nullable()->default('');
            $table->string('fitness_goal', 50);
            $table->string('difficulty_level', 20);
            $table->unsignedInteger('duration_value');
            $table->string('duration_unit', 10)->default('weeks');
            $table->unsignedInteger('duration_days');
            $table->string('assigned_trainer', 80);
            $table->string('status', 20)->default('Active');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('fitness_goal');
            $table->index('difficulty_level');
            $table->index('assigned_trainer');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workout_plans');
    }
};
