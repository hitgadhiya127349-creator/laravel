<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkoutPlan extends Model
{
    protected $fillable = [
        'plan_name',
        'member_name',
        'fitness_goal',
        'difficulty_level',
        'duration_value',
        'duration_unit',
        'duration_days',
        'assigned_trainer',
        'status',
        'notes',
    ];

    protected $casts = [
        'duration_value' => 'integer',
        'duration_days' => 'integer',
    ];

    public const FITNESS_GOALS = [
        'Weight Loss',
        'Muscle Gain',
        'Strength',
        'Endurance',
        'Flexibility & Mobility',
        'Athletic Performance',
        'General Fitness',
    ];

    public const DIFFICULTY_LEVELS = [
        'Beginner',
        'Intermediate',
        'Advanced',
    ];

    public const STATUSES = [
        'Draft',
        'Active',
        'Paused',
        'Completed',
        'Archived',
    ];

    public const DURATION_LIMITS = [
        'days' => ['min' => 1, 'max' => 365, 'multiplier' => 1],
        'weeks' => ['min' => 1, 'max' => 52,  'multiplier' => 7],
        'months' => ['min' => 1, 'max' => 24,  'multiplier' => 30],
    ];

    public function exercises(): HasMany
    {
        return $this->hasMany(PlanExercise::class, 'plan_id')->orderBy('sort_order')->orderBy('id');
    }

    public function getDurationLabelAttribute(): string
    {
        $singularMap = ['days' => 'day', 'weeks' => 'week', 'months' => 'month'];
        $unit = $this->duration_value === 1
            ? ($singularMap[$this->duration_unit] ?? $this->duration_unit)
            : $this->duration_unit;

        return "{$this->duration_value} {$unit}";
    }

    public static function computeDurationDays(int $value, string $unit): int
    {
        $multiplier = self::DURATION_LIMITS[$unit]['multiplier'] ?? 7;

        return max(1, $value) * $multiplier;
    }
}
