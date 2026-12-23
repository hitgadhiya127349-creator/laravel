<?php

namespace App\Http\Controllers;

use App\Http\Requests\WorkoutPlanRequest;
use App\Models\PlanExercise;
use App\Models\WorkoutPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkoutPlanController extends Controller
{
    /**
     * Serve the SPA-style Blade page with bootstrapped data.
     */
    public function index(): View
    {
        $plans = $this->listPlans(request());
        $meta = $this->buildMeta();

        return view('workout-plans.index', compact('plans', 'meta'));
    }

    /**
     * API: list plans with filters.
     */
    public function apiList(Request $request): JsonResponse
    {
        $plans = $this->listPlans($request);
        $meta = $this->buildMeta();

        return response()->json([
            'success' => true,
            'plans' => $plans,
            'meta' => $meta,
        ]);
    }

    /**
     * API: get meta/stats only.
     */
    public function apiMeta(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'meta' => $this->buildMeta(),
        ]);
    }

    /**
     * API: get a single plan.
     */
    public function apiShow(int $id): JsonResponse
    {
        $plan = WorkoutPlan::with('exercises')->find($id);

        if (! $plan) {
            return response()->json([
                'success' => false,
                'message' => 'Workout plan not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'plan' => $this->formatPlan($plan),
        ]);
    }

    /**
     * API: create a new plan.
     */
    public function apiStore(WorkoutPlanRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['member_name'] = $data['member_name'] ?? '';
        $data['notes'] = $data['notes'] ?? '';
        $data['duration_days'] = WorkoutPlan::computeDurationDays(
            (int) $data['duration_value'],
            $data['duration_unit']
        );

        $plan = WorkoutPlan::create($data);
        $this->syncExercises($plan, $data['exercises'] ?? []);

        $plan->load('exercises');

        return response()->json([
            'success' => true,
            'message' => 'Workout plan created successfully.',
            'plan' => $this->formatPlan($plan),
            'meta' => $this->buildMeta(),
        ], 201);
    }

    /**
     * API: update an existing plan.
     */
    public function apiUpdate(WorkoutPlanRequest $request, int $id): JsonResponse
    {
        $plan = WorkoutPlan::find($id);

        if (! $plan) {
            return response()->json([
                'success' => false,
                'message' => 'Workout plan not found.',
            ], 404);
        }

        $data = $request->validated();
        $data['member_name'] = $data['member_name'] ?? '';
        $data['notes'] = $data['notes'] ?? '';
        $data['duration_days'] = WorkoutPlan::computeDurationDays(
            (int) $data['duration_value'],
            $data['duration_unit']
        );

        $plan->update($data);
        $this->syncExercises($plan, $data['exercises'] ?? []);

        $plan->load('exercises');

        return response()->json([
            'success' => true,
            'message' => 'Workout plan updated successfully.',
            'plan' => $this->formatPlan($plan),
            'meta' => $this->buildMeta(),
        ]);
    }

    /**
     * API: delete a plan.
     */
    public function apiDestroy(int $id): JsonResponse
    {
        $plan = WorkoutPlan::find($id);

        if (! $plan) {
            return response()->json([
                'success' => false,
                'message' => 'Workout plan not found.',
            ], 404);
        }

        $plan->delete(); // cascade deletes exercises via FK

        return response()->json([
            'success' => true,
            'message' => 'Workout plan deleted successfully.',
            'meta' => $this->buildMeta(),
        ]);
    }

    // ─── Helpers ──────────────────────────────────────────────

    private function listPlans(Request $request): array
    {
        $query = WorkoutPlan::with('exercises');

        if ($goal = $request->input('fitness_goal')) {
            $query->where('fitness_goal', $goal);
        }

        if ($difficulty = $request->input('difficulty_level')) {
            $query->where('difficulty_level', $difficulty);
        }

        if ($trainer = $request->input('trainer')) {
            $query->where('assigned_trainer', $trainer);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $term = '%'.mb_strtolower($search).'%';
            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(plan_name) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(member_name) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(assigned_trainer) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(fitness_goal) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(notes) LIKE ?', [$term])
                    ->orWhereHas('exercises', function ($q2) use ($term) {
                        $q2->whereRaw('LOWER(exercise_name) LIKE ?', [$term]);
                    });
            });
        }

        $sort = $request->input('sort', 'updated_desc');
        $query->orderBy(...match ($sort) {
            'name_asc' => ['plan_name', 'asc'],
            'duration_asc' => ['duration_days', 'asc'],
            'duration_desc' => ['duration_days', 'desc'],
            'oldest' => ['id', 'asc'],
            default => ['updated_at', 'desc'],
        });

        return $query->get()->map(fn ($p) => $this->formatPlan($p))->toArray();
    }

    private function formatPlan(WorkoutPlan $plan): array
    {
        $exercises = $plan->exercises->map(fn ($ex) => [
            'id' => $ex->id,
            'day_label' => $ex->day_label ?? '',
            'exercise_name' => $ex->exercise_name,
            'sets' => $ex->sets,
            'reps' => $ex->reps,
            'rest_period' => $ex->rest_period ?? '',
            'notes' => $ex->notes ?? '',
        ])->toArray();

        return [
            'id' => $plan->id,
            'plan_name' => $plan->plan_name,
            'member_name' => $plan->member_name ?? '',
            'fitness_goal' => $plan->fitness_goal,
            'difficulty_level' => $plan->difficulty_level,
            'duration_value' => $plan->duration_value,
            'duration_unit' => $plan->duration_unit,
            'duration_label' => $plan->duration_label,
            'duration_days' => $plan->duration_days,
            'assigned_trainer' => $plan->assigned_trainer,
            'status' => $plan->status,
            'notes' => $plan->notes ?? '',
            'exercises' => $exercises,
            'exercise_count' => count($exercises),
            'created_at' => $plan->created_at?->toIso8601String(),
            'updated_at' => $plan->updated_at?->toIso8601String(),
        ];
    }

    private function syncExercises(WorkoutPlan $plan, array $exercises): void
    {
        $plan->exercises()->delete();

        foreach (array_values($exercises) as $idx => $ex) {
            $plan->exercises()->create([
                'sort_order' => $idx + 1,
                'day_label' => $ex['day_label'] ?? '',
                'exercise_name' => $ex['exercise_name'],
                'sets' => $ex['sets'],
                'reps' => $ex['reps'],
                'rest_period' => $ex['rest_period'] ?? '',
                'notes' => $ex['notes'] ?? '',
            ]);
        }
    }

    private function buildMeta(): array
    {
        $stats = WorkoutPlan::selectRaw("
            COUNT(*) as total_plans,
            SUM(CASE WHEN status = 'Active' THEN 1 ELSE 0 END) as active_plans,
            COUNT(DISTINCT assigned_trainer) as trainer_count,
            ROUND(AVG(duration_days) / 7.0, 1) as avg_weeks
        ")->first();

        $totalExercises = PlanExercise::count();

        $trainers = WorkoutPlan::where('assigned_trainer', '!=', '')
            ->distinct()
            ->orderBy('assigned_trainer')
            ->pluck('assigned_trainer')
            ->toArray();

        return [
            'fitness_goals' => WorkoutPlan::FITNESS_GOALS,
            'difficulty_levels' => WorkoutPlan::DIFFICULTY_LEVELS,
            'statuses' => WorkoutPlan::STATUSES,
            'duration_units' => array_keys(WorkoutPlan::DURATION_LIMITS),
            'duration_limits' => WorkoutPlan::DURATION_LIMITS,
            'trainers' => $trainers,
            'stats' => [
                'total_plans' => (int) ($stats->total_plans ?? 0),
                'active_plans' => (int) ($stats->active_plans ?? 0),
                'trainer_count' => (int) ($stats->trainer_count ?? 0),
                'avg_weeks' => $stats->avg_weeks !== null ? (float) $stats->avg_weeks : 0.0,
                'total_exercises' => $totalExercises,
            ],
        ];
    }
}
