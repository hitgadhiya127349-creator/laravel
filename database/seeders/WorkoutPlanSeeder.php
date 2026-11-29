<?php

namespace Database\Seeders;

use App\Models\WorkoutPlan;
use Illuminate\Database\Seeder;

class WorkoutPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'plan_name' => '12-Week Lean Hypertrophy',
                'member_name' => 'Jordan Alvarez',
                'fitness_goal' => 'Muscle Gain',
                'difficulty_level' => 'Intermediate',
                'duration_value' => 12,
                'duration_unit' => 'weeks',
                'assigned_trainer' => 'Marcus Vance',
                'status' => 'Active',
                'notes' => 'Upper/Lower 4-day split. Add 2.5 kg when hitting top of rep range across all working sets.',
                'exercises' => [
                    ['day_label' => 'Upper A', 'exercise_name' => 'Incline Dumbbell Press', 'sets' => '4', 'reps' => '8-10', 'rest_period' => '90s', 'notes' => '2s controlled eccentric'],
                    ['day_label' => 'Upper A', 'exercise_name' => 'Chest-Supported Row', 'sets' => '4', 'reps' => '10-12', 'rest_period' => '90s', 'notes' => 'Pause 1s at peak contraction'],
                    ['day_label' => 'Lower A', 'exercise_name' => 'Barbell Back Squat', 'sets' => '4', 'reps' => '6-8', 'rest_period' => '150s', 'notes' => 'RPE 8 working sets'],
                    ['day_label' => 'Lower A', 'exercise_name' => 'Romanian Deadlift', 'sets' => '3', 'reps' => '8-10', 'rest_period' => '120s', 'notes' => 'Keep bar close to shins'],
                    ['day_label' => 'Accessory', 'exercise_name' => 'Cable Lateral Raise', 'sets' => '3', 'reps' => '12-15', 'rest_period' => '60s', 'notes' => 'Slow tempo, avoid momentum'],
                ],
            ],
            [
                'plan_name' => 'Beginner Full-Body Foundation',
                'member_name' => 'Priya Nair',
                'fitness_goal' => 'General Fitness',
                'difficulty_level' => 'Beginner',
                'duration_value' => 6,
                'duration_unit' => 'weeks',
                'assigned_trainer' => 'Elena Rostova',
                'status' => 'Active',
                'notes' => '3 non-consecutive days per week (Mon/Wed/Fri). Prioritize technique and full range of motion.',
                'exercises' => [
                    ['day_label' => 'Session A', 'exercise_name' => 'Goblet Squat', 'sets' => '3', 'reps' => '10-12', 'rest_period' => '75s', 'notes' => 'Elbows inside knees at bottom'],
                    ['day_label' => 'Session A', 'exercise_name' => 'Machine Chest Press', 'sets' => '3', 'reps' => '10-12', 'rest_period' => '75s', 'notes' => 'Scapula retracted on pad'],
                    ['day_label' => 'Session A', 'exercise_name' => 'Lat Pulldown', 'sets' => '3', 'reps' => '10-12', 'rest_period' => '75s', 'notes' => 'Pull to upper clavicle'],
                    ['day_label' => 'Session B', 'exercise_name' => 'Dumbbell Step-Up', 'sets' => '3', 'reps' => '10 / leg', 'rest_period' => '60s', 'notes' => 'Drive through front heel'],
                    ['day_label' => 'Core', 'exercise_name' => 'Front Plank Hold', 'sets' => '3', 'reps' => '35-45 sec', 'rest_period' => '45s', 'notes' => 'Ribs tucked, glutes engaged'],
                ],
            ],
            [
                'plan_name' => 'Metabolic Fat-Loss Conditioning',
                'member_name' => 'Devon Brooks',
                'fitness_goal' => 'Weight Loss',
                'difficulty_level' => 'Intermediate',
                'duration_value' => 8,
                'duration_unit' => 'weeks',
                'assigned_trainer' => 'Tariq Hassan',
                'status' => 'Active',
                'notes' => 'Combine compound strength supersets with Zone 2 & HIIT intervals. Track weekly waist & step avg.',
                'exercises' => [
                    ['day_label' => 'Circuit 1', 'exercise_name' => 'Kettlebell Swing', 'sets' => '4', 'reps' => '15-20', 'rest_period' => '45s', 'notes' => 'Crisp hip hinge snap'],
                    ['day_label' => 'Circuit 1', 'exercise_name' => 'Push-Up to Renegade Row', 'sets' => '4', 'reps' => '10 total', 'rest_period' => '60s', 'notes' => 'Minimize hip rotation'],
                    ['day_label' => 'Circuit 2', 'exercise_name' => 'Walking Dumbbell Lunge', 'sets' => '3', 'reps' => '20 steps', 'rest_period' => '60s', 'notes' => 'Upright torso'],
                    ['day_label' => 'Finisher', 'exercise_name' => 'Assault Bike Sprints', 'sets' => '8', 'reps' => '20s on / 40s off', 'rest_period' => '40s', 'notes' => '85-90% max effort'],
                ],
            ],
            [
                'plan_name' => 'Powerlifting Peak Block',
                'member_name' => 'Kieran Patel',
                'fitness_goal' => 'Strength',
                'difficulty_level' => 'Advanced',
                'duration_value' => 10,
                'duration_unit' => 'weeks',
                'assigned_trainer' => 'Marcus Vance',
                'status' => 'Active',
                'notes' => 'Competition prep wave loading. Deload scheduled on Week 5 and Week 9 prior to opener testing.',
                'exercises' => [
                    ['day_label' => 'Day 1 - Squat', 'exercise_name' => 'Competition Back Squat', 'sets' => '5', 'reps' => '3-5', 'rest_period' => '180s', 'notes' => '80-87% 1RM'],
                    ['day_label' => 'Day 2 - Bench', 'exercise_name' => 'Paused Barbell Bench Press', 'sets' => '5', 'reps' => '3-4', 'rest_period' => '180s', 'notes' => '1s competition pause on chest'],
                    ['day_label' => 'Day 3 - Pull', 'exercise_name' => 'Sumo Deadlift', 'sets' => '4', 'reps' => '2-4', 'rest_period' => '210s', 'notes' => 'Wedge hips tight before pull'],
                    ['day_label' => 'Accessory', 'exercise_name' => 'Weighted Chin-Up', 'sets' => '4', 'reps' => '6-8', 'rest_period' => '120s', 'notes' => 'Full dead-hang bottom'],
                ],
            ],
            [
                'plan_name' => 'Half-Marathon Endurance Prep',
                'member_name' => 'Maya Chen',
                'fitness_goal' => 'Endurance',
                'difficulty_level' => 'Intermediate',
                'duration_value' => 16,
                'duration_unit' => 'weeks',
                'assigned_trainer' => 'Elena Rostova',
                'status' => 'Paused',
                'notes' => 'Paused for 1 week during travel. Resume at Week 7 mileage progression with single-leg stability work.',
                'exercises' => [
                    ['day_label' => 'Track Day', 'exercise_name' => '800m Tempo Intervals', 'sets' => '6', 'reps' => '800m', 'rest_period' => '90s jog', 'notes' => 'Target 10K pace'],
                    ['day_label' => 'Strength', 'exercise_name' => 'Bulgarian Split Squat', 'sets' => '3', 'reps' => '10 / leg', 'rest_period' => '75s', 'notes' => 'Improves running economy'],
                    ['day_label' => 'Strength', 'exercise_name' => 'Single-Leg Calf Raise', 'sets' => '4', 'reps' => '15 / side', 'rest_period' => '45s', 'notes' => 'Full stretch at bottom'],
                    ['day_label' => 'Long Run', 'exercise_name' => 'Zone 2 Aerobic Run', 'sets' => '1', 'reps' => '60-75 min', 'rest_period' => '0s', 'notes' => 'Conversational heart rate 140-152 bpm'],
                ],
            ],
            [
                'plan_name' => 'Desk-Worker Mobility & Core Reset',
                'member_name' => "Liam O'Connor",
                'fitness_goal' => 'Flexibility & Mobility',
                'difficulty_level' => 'Beginner',
                'duration_value' => 4,
                'duration_unit' => 'weeks',
                'assigned_trainer' => 'Sofia Lindqvist',
                'status' => 'Completed',
                'notes' => 'Member completed all 4 weeks pain-free and improved overhead reach by 15 degrees.',
                'exercises' => [
                    ['day_label' => 'Warm-Up', 'exercise_name' => 'Thoracic Open-Book Rotation', 'sets' => '3', 'reps' => '10 / side', 'rest_period' => '30s', 'notes' => 'Exhale into end range'],
                    ['day_label' => 'Mobility', 'exercise_name' => '90/90 Hip Switch Flow', 'sets' => '3', 'reps' => '8 / side', 'rest_period' => '30s', 'notes' => 'Keep chest tall'],
                    ['day_label' => 'Stability', 'exercise_name' => 'Dead Bug Control', 'sets' => '3', 'reps' => '12 alternating', 'rest_period' => '45s', 'notes' => 'Press lower back gently to floor'],
                    ['day_label' => 'Posterior', 'exercise_name' => 'Face Pull with External Rotation', 'sets' => '3', 'reps' => '15', 'rest_period' => '45s', 'notes' => 'Light band, thumbs back'],
                ],
            ],
            [
                'plan_name' => 'Athletic Explosiveness & Agility',
                'member_name' => 'Member Template',
                'fitness_goal' => 'Athletic Performance',
                'difficulty_level' => 'Advanced',
                'duration_value' => 21,
                'duration_unit' => 'days',
                'assigned_trainer' => 'Tariq Hassan',
                'status' => 'Draft',
                'notes' => '3-week court & turf speed microcycle. Ready for review before assigning to preseason athletes.',
                'exercises' => [
                    ['day_label' => 'Power', 'exercise_name' => 'Trap Bar Vertical Jump', 'sets' => '4', 'reps' => '5', 'rest_period' => '120s', 'notes' => 'Maximal intent every rep'],
                    ['day_label' => 'Plyometrics', 'exercise_name' => 'Single-Leg Lateral Bound', 'sets' => '4', 'reps' => '6 / side', 'rest_period' => '90s', 'notes' => 'Stick landing for 2s'],
                    ['day_label' => 'Speed', 'exercise_name' => 'Heavy Sled Push Sprint', 'sets' => '6', 'reps' => '20 meters', 'rest_period' => '120s', 'notes' => '45-degree shin drive angle'],
                    ['day_label' => 'Core', 'exercise_name' => 'Rotational Med-Ball Slam', 'sets' => '3', 'reps' => '8 / side', 'rest_period' => '60s', 'notes' => 'Explosive hip rotation'],
                ],
            ],
        ];

        foreach ($plans as $planData) {
            $exercises = $planData['exercises'];
            unset($planData['exercises']);

            $planData['duration_days'] = WorkoutPlan::computeDurationDays(
                $planData['duration_value'],
                $planData['duration_unit']
            );

            $plan = WorkoutPlan::create($planData);

            foreach (array_values($exercises) as $idx => $ex) {
                $plan->exercises()->create(array_merge($ex, [
                    'sort_order' => $idx + 1,
                    'day_label' => $ex['day_label'] ?? '',
                    'rest_period' => $ex['rest_period'] ?? '',
                    'notes' => $ex['notes'] ?? '',
                ]));
            }
        }
    }
}
