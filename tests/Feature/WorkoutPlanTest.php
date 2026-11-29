<?php

namespace Tests\Feature;

use App\Models\PlanExercise;
use App\Models\WorkoutPlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkoutPlanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_index_page_loads_successfully_with_plans(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Workout Plan Management System');
        $response->assertSee('12-Week Lean Hypertrophy');
    }

    public function test_api_list_returns_plans_and_meta(): void
    {
        $response = $this->getJson('/api/plans');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        $this->assertCount(7, $response->json('plans'));
        $this->assertEquals(7, $response->json('meta.stats.total_plans'));
        $this->assertEquals(30, $response->json('meta.stats.total_exercises'));
    }

    public function test_api_filtering_by_fitness_goal(): void
    {
        $response = $this->getJson('/api/plans?fitness_goal=Muscle+Gain');

        $response->assertStatus(200);
        $plans = $response->json('plans');
        $this->assertNotEmpty($plans);
        foreach ($plans as $p) {
            $this->assertEquals('Muscle Gain', $p['fitness_goal']);
        }
    }

    public function test_api_filtering_by_difficulty_level(): void
    {
        $response = $this->getJson('/api/plans?difficulty_level=Beginner');

        $response->assertStatus(200);
        $plans = $response->json('plans');
        $this->assertNotEmpty($plans);
        foreach ($plans as $p) {
            $this->assertEquals('Beginner', $p['difficulty_level']);
        }
    }

    public function test_api_filtering_by_assigned_trainer(): void
    {
        $response = $this->getJson('/api/plans?trainer=Marcus+Vance');

        $response->assertStatus(200);
        $plans = $response->json('plans');
        $this->assertNotEmpty($plans);
        foreach ($plans as $p) {
            $this->assertEquals('Marcus Vance', $p['assigned_trainer']);
        }
    }

    public function test_api_filtering_by_status(): void
    {
        $response = $this->getJson('/api/plans?status=Paused');

        $response->assertStatus(200);
        $plans = $response->json('plans');
        $this->assertNotEmpty($plans);
        foreach ($plans as $p) {
            $this->assertEquals('Paused', $p['status']);
        }
    }

    public function test_api_search_filter(): void
    {
        $response = $this->getJson('/api/plans?search=Hypertrophy');

        $response->assertStatus(200);
        $plans = $response->json('plans');
        $this->assertCount(1, $plans);
        $this->assertEquals('12-Week Lean Hypertrophy', $plans[0]['plan_name']);
    }

    public function test_api_can_show_single_plan(): void
    {
        $firstPlan = WorkoutPlan::first();

        $response = $this->getJson("/api/plans/{$firstPlan->id}");

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'plan' => [
                'id' => $firstPlan->id,
                'plan_name' => $firstPlan->plan_name,
            ],
        ]);
        $this->assertGreaterThan(0, count($response->json('plan.exercises')));
    }

    public function test_api_cannot_show_nonexistent_plan(): void
    {
        $response = $this->getJson('/api/plans/999999');

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false,
            'message' => 'Workout plan not found.',
        ]);
    }

    public function test_api_validates_required_fields_on_create(): void
    {
        $response = $this->postJson('/api/plans', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors([
            'plan_name',
            'fitness_goal',
            'difficulty_level',
            'duration_value',
            'duration_unit',
            'assigned_trainer',
            'status',
            'exercises',
        ]);
    }

    public function test_api_validates_duration_limits(): void
    {
        // Weeks > 52 should fail
        $response = $this->postJson('/api/plans', [
            'plan_name' => 'Invalid Duration Plan',
            'fitness_goal' => 'Muscle Gain',
            'difficulty_level' => 'Beginner',
            'duration_value' => 60,
            'duration_unit' => 'weeks',
            'assigned_trainer' => 'Trainer Dan',
            'status' => 'Active',
            'exercises' => [
                ['exercise_name' => 'Pushups', 'sets' => '3', 'reps' => '10'],
            ],
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['duration_value']);
        $this->assertStringContainsString('Duration must be between 1 and 52 weeks.', $response->json('errors.duration_value.0'));

        // Days > 365 should fail
        $responseDays = $this->postJson('/api/plans', [
            'plan_name' => 'Invalid Days Plan',
            'fitness_goal' => 'Muscle Gain',
            'difficulty_level' => 'Beginner',
            'duration_value' => 400,
            'duration_unit' => 'days',
            'assigned_trainer' => 'Trainer Dan',
            'status' => 'Active',
            'exercises' => [
                ['exercise_name' => 'Pushups', 'sets' => '3', 'reps' => '10'],
            ],
        ]);

        $responseDays->assertStatus(422);
        $responseDays->assertJsonValidationErrors(['duration_value']);
    }

    public function test_api_validates_exercise_fields(): void
    {
        $response = $this->postJson('/api/plans', [
            'plan_name' => 'Plan Missing Exercise Fields',
            'fitness_goal' => 'Strength',
            'difficulty_level' => 'Advanced',
            'duration_value' => 4,
            'duration_unit' => 'weeks',
            'assigned_trainer' => 'Trainer Dan',
            'status' => 'Active',
            'exercises' => [
                ['exercise_name' => '', 'sets' => '', 'reps' => ''],
            ],
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors([
            'exercises.0.exercise_name',
            'exercises.0.sets',
            'exercises.0.reps',
        ]);
    }

    public function test_api_can_create_workout_plan_with_exercises(): void
    {
        $payload = [
            'plan_name' => 'Hypertrophy Specialization',
            'member_name' => 'Samantha Reed',
            'fitness_goal' => 'Muscle Gain',
            'difficulty_level' => 'Advanced',
            'duration_value' => 8,
            'duration_unit' => 'weeks',
            'assigned_trainer' => 'Alexandre Dubois',
            'status' => 'Active',
            'notes' => 'Focus on deltoid and upper back volume.',
            'exercises' => [
                [
                    'day_label' => 'Day 1',
                    'exercise_name' => 'Seated Dumbbell Overhead Press',
                    'sets' => '4',
                    'reps' => '8-10',
                    'rest_period' => '90s',
                    'notes' => 'Full lockout',
                ],
                [
                    'day_label' => 'Day 1',
                    'exercise_name' => 'Rear Delt Flyes',
                    'sets' => '3',
                    'reps' => '12-15',
                    'rest_period' => '60s',
                    'notes' => 'Hold top squeeze',
                ],
            ],
        ];

        $response = $this->postJson('/api/plans', $payload);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'message' => 'Workout plan created successfully.',
            'plan' => [
                'plan_name' => 'Hypertrophy Specialization',
                'member_name' => 'Samantha Reed',
                'duration_days' => 56, // 8 * 7
                'duration_label' => '8 weeks',
                'exercise_count' => 2,
            ],
        ]);

        $this->assertDatabaseHas('workout_plans', [
            'plan_name' => 'Hypertrophy Specialization',
            'member_name' => 'Samantha Reed',
            'duration_days' => 56,
        ]);

        $this->assertDatabaseHas('plan_exercises', [
            'exercise_name' => 'Seated Dumbbell Overhead Press',
            'sets' => '4',
        ]);
    }

    public function test_api_can_update_workout_plan_and_exercises(): void
    {
        $plan = WorkoutPlan::first();

        $updatePayload = [
            'plan_name' => 'Updated Plan Name',
            'member_name' => 'Updated Member',
            'fitness_goal' => 'Strength',
            'difficulty_level' => 'Advanced',
            'duration_value' => 5,
            'duration_unit' => 'months',
            'assigned_trainer' => 'Elena Rostova',
            'status' => 'Completed',
            'notes' => 'Updated program notes.',
            'exercises' => [
                [
                    'day_label' => 'Push Day',
                    'exercise_name' => 'Weighted Dips',
                    'sets' => '4',
                    'reps' => '6-8',
                    'rest_period' => '120s',
                    'notes' => 'Chest lean',
                ],
            ],
        ];

        $response = $this->putJson("/api/plans/{$plan->id}", $updatePayload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Workout plan updated successfully.',
            'plan' => [
                'plan_name' => 'Updated Plan Name',
                'member_name' => 'Updated Member',
                'duration_days' => 150, // 5 * 30
                'duration_label' => '5 months',
                'exercise_count' => 1,
            ],
        ]);

        $this->assertDatabaseHas('workout_plans', [
            'id' => $plan->id,
            'plan_name' => 'Updated Plan Name',
            'status' => 'Completed',
        ]);

        $this->assertDatabaseHas('plan_exercises', [
            'plan_id' => $plan->id,
            'exercise_name' => 'Weighted Dips',
        ]);
    }

    public function test_api_can_delete_workout_plan_and_cascades_exercises(): void
    {
        $plan = WorkoutPlan::first();
        $planId = $plan->id;
        $this->assertGreaterThan(0, $plan->exercises()->count());

        $response = $this->deleteJson("/api/plans/{$planId}");

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Workout plan deleted successfully.',
        ]);

        $this->assertDatabaseMissing('workout_plans', ['id' => $planId]);
        $this->assertEquals(0, PlanExercise::where('plan_id', $planId)->count());
    }
}
