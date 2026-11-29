<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlanExercise extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'plan_id',
        'sort_order',
        'day_label',
        'exercise_name',
        'sets',
        'reps',
        'rest_period',
        'notes',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function workoutPlan(): BelongsTo
    {
        return $this->belongsTo(WorkoutPlan::class, 'plan_id');
    }
}
