<?php

namespace App\Http\Requests;

use App\Models\WorkoutPlan;
use Illuminate\Foundation\Http\FormRequest;

class WorkoutPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'plan_name' => ['required', 'string', 'min:2', 'max:120'],
            'member_name' => ['nullable', 'string', 'max:80'],
            'fitness_goal' => ['required', 'string', 'in:'.implode(',', WorkoutPlan::FITNESS_GOALS)],
            'difficulty_level' => ['required', 'string', 'in:'.implode(',', WorkoutPlan::DIFFICULTY_LEVELS)],
            'duration_value' => ['required', 'integer', 'min:1'],
            'duration_unit' => ['required', 'string', 'in:days,weeks,months'],
            'assigned_trainer' => ['required', 'string', 'min:2', 'max:80'],
            'status' => ['required', 'string', 'in:'.implode(',', WorkoutPlan::STATUSES)],
            'notes' => ['nullable', 'string', 'max:2000'],

            'exercises' => ['required', 'array', 'min:1', 'max:50'],
            'exercises.*.day_label' => ['nullable', 'string', 'max:40'],
            'exercises.*.exercise_name' => ['required', 'string', 'max:100'],
            'exercises.*.sets' => ['required', 'string', 'max:30'],
            'exercises.*.reps' => ['required', 'string', 'max:40'],
            'exercises.*.rest_period' => ['nullable', 'string', 'max:30'],
            'exercises.*.notes' => ['nullable', 'string', 'max:250'],
        ];
    }

    public function messages(): array
    {
        return [
            'plan_name.required' => 'Plan name is required.',
            'plan_name.min' => 'Plan name must be between 2 and 120 characters.',
            'plan_name.max' => 'Plan name must be between 2 and 120 characters.',
            'fitness_goal.required' => 'Fitness goal is required.',
            'fitness_goal.in' => 'Select a valid fitness goal.',
            'difficulty_level.required' => 'Difficulty level is required.',
            'difficulty_level.in' => 'Select a valid difficulty level.',
            'duration_value.required' => 'Duration is required.',
            'duration_value.integer' => 'Duration must be a positive whole number.',
            'duration_value.min' => 'Duration must be at least 1.',
            'duration_unit.required' => 'Duration unit is required.',
            'duration_unit.in' => 'Duration unit must be days, weeks, or months.',
            'assigned_trainer.required' => 'Assigned trainer is required.',
            'assigned_trainer.min' => 'Assigned trainer must be between 2 and 80 characters.',
            'assigned_trainer.max' => 'Assigned trainer must be between 2 and 80 characters.',
            'status.required' => 'Status is required.',
            'status.in' => 'Select a valid plan status.',
            'notes.max' => 'Program notes cannot exceed 2000 characters.',
            'exercises.required' => 'At least one exercise is required.',
            'exercises.min' => 'At least one exercise is required.',
            'exercises.max' => 'A workout plan can include at most 50 exercises.',
            'exercises.*.exercise_name.required' => 'Exercise name is required.',
            'exercises.*.sets.required' => 'Sets are required.',
            'exercises.*.reps.required' => 'Reps or duration is required.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $unit = $this->input('duration_unit', 'weeks');
            $value = (int) $this->input('duration_value', 0);
            $limits = WorkoutPlan::DURATION_LIMITS[$unit] ?? WorkoutPlan::DURATION_LIMITS['weeks'];

            if ($value < $limits['min'] || $value > $limits['max']) {
                $validator->errors()->add(
                    'duration_value',
                    sprintf('Duration must be between %d and %d %s.', $limits['min'], $limits['max'], $unit)
                );
            }
        });
    }
}
