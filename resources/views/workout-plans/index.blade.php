@php
    $bootstrapJson = json_encode(
        ['plans' => $plans, 'meta' => $meta],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
    );
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Workout Plan Management System</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%230F766E'/%3E%3Cpath d='M7 13v6M10 10v12M22 10v12M25 13v6M10 16h12' stroke='%23ffffff' stroke-width='2.5' stroke-linecap='round'/%3E%3C/svg%3E">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <div class="brand">
                <div class="brand-mark" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6.5 6.5v11M17.5 6.5v11M3 9.5v5M21 9.5v5M6.5 12h11"/>
                    </svg>
                </div>
                <div>
                    <h1 class="brand-title">Workout Plan Management System</h1>
                    <p class="brand-subtitle">Program design, exercise blocks, and trainer assignments for gym members</p>
                </div>
            </div>
            <div class="topbar-actions">
                <button type="button" id="btnNewPlan" class="btn btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    <span>New Workout Plan</span>
                </button>
            </div>
        </div>
    </header>

    <main class="container main-content">
        {{-- KPI Summary Strip --}}
        <section class="stats-grid" aria-label="Program summary metrics">
            <article class="stat-card">
                <span class="stat-label">Total Plans</span>
                <strong class="stat-value" id="statTotalPlans">{{ (int) $meta['stats']['total_plans'] }}</strong>
                <span class="stat-hint">Across all statuses</span>
            </article>
            <article class="stat-card">
                <span class="stat-label">Active Programs</span>
                <strong class="stat-value stat-accent" id="statActivePlans">{{ (int) $meta['stats']['active_plans'] }}</strong>
                <span class="stat-hint">Currently running with members</span>
            </article>
            <article class="stat-card">
                <span class="stat-label">Assigned Trainers</span>
                <strong class="stat-value" id="statTrainerCount">{{ (int) $meta['stats']['trainer_count'] }}</strong>
                <span class="stat-hint">Active coaching roster</span>
            </article>
            <article class="stat-card">
                <span class="stat-label">Avg. Duration</span>
                <strong class="stat-value" id="statAvgWeeks">{{ $meta['stats']['avg_weeks'] }} wks</strong>
                <span class="stat-hint"><span id="statTotalExercises">{{ (int) $meta['stats']['total_exercises'] }}</span> total exercises logged</span>
            </article>
        </section>

        {{-- Filter & Search Controls --}}
        <section class="panel filter-panel" aria-label="Filter and search workout plans">
            <div class="status-tabs" id="statusTabs" role="tablist" aria-label="Filter by status">
                <button type="button" class="status-tab is-active" data-status="" role="tab" aria-selected="true">All Statuses</button>
                @foreach(\App\Models\WorkoutPlan::STATUSES as $statusOption)
                    <button type="button" class="status-tab" data-status="{{ $statusOption }}" role="tab" aria-selected="false">
                        {{ $statusOption }}
                    </button>
                @endforeach
            </div>

            <div class="filter-controls">
                <div class="filter-field filter-search">
                    <label for="filterSearch">Search</label>
                    <div class="input-icon-wrap">
                        <svg class="input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-3.5-3.5"/>
                        </svg>
                        <input type="search" id="filterSearch" placeholder="Plan, member, trainer, or exercise...">
                    </div>
                </div>

                <div class="filter-field">
                    <label for="filterGoal">Fitness Goal</label>
                    <select id="filterGoal">
                        <option value="">All Fitness Goals</option>
                        @foreach(\App\Models\WorkoutPlan::FITNESS_GOALS as $goal)
                            <option value="{{ $goal }}">{{ $goal }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="filterDifficulty">Difficulty Level</label>
                    <select id="filterDifficulty">
                        <option value="">All Difficulty Levels</option>
                        @foreach(\App\Models\WorkoutPlan::DIFFICULTY_LEVELS as $level)
                            <option value="{{ $level }}">{{ $level }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="filterTrainer">Assigned Trainer</label>
                    <select id="filterTrainer">
                        <option value="">All Trainers</option>
                        @foreach($meta['trainers'] as $trainer)
                            <option value="{{ $trainer }}">{{ $trainer }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field filter-sort">
                    <label for="filterSort">Sort By</label>
                    <select id="filterSort">
                        <option value="updated_desc">Recently Updated</option>
                        <option value="name_asc">Plan Name (A–Z)</option>
                        <option value="duration_asc">Duration (Shortest)</option>
                        <option value="duration_desc">Duration (Longest)</option>
                        <option value="oldest">Oldest Created</option>
                    </select>
                </div>

                <div class="filter-actions">
                    <button type="button" id="btnResetFilters" class="btn btn-ghost" hidden>Clear Filters</button>
                </div>
            </div>

            <div class="results-bar">
                <p id="resultsCount" class="results-count">Showing {{ count($plans) }} workout plans</p>
            </div>
        </section>

        {{-- Plans List Panel --}}
        <section class="panel table-panel" aria-label="Workout plans directory">
            <div class="table-wrap" id="plansTableWrap">
                <table class="plans-table">
                    <thead>
                        <tr>
                            <th>Plan &amp; Member</th>
                            <th>Fitness Goal</th>
                            <th>Difficulty</th>
                            <th>Duration</th>
                            <th>Exercise Details</th>
                            <th>Assigned Trainer</th>
                            <th>Status</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="plansTableBody"></tbody>
                </table>
            </div>

            <div id="emptyState" class="empty-state" hidden>
                <div class="empty-icon" aria-hidden="true">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                        <path d="M6.5 6.5v11M17.5 6.5v11M3 9.5v5M21 9.5v5M6.5 12h11"/>
                    </svg>
                </div>
                <h2 id="emptyTitle">No workout plans found</h2>
                <p id="emptyDescription">Adjust your active filters or create a new workout plan for a gym member.</p>
                <div class="empty-actions">
                    <button type="button" id="btnEmptyReset" class="btn btn-secondary">Clear Filters</button>
                    <button type="button" id="btnEmptyCreate" class="btn btn-primary">New Workout Plan</button>
                </div>
            </div>
        </section>
    </main>

    {{-- View Plan Modal --}}
    <div id="viewModal" class="modal-backdrop" hidden role="dialog" aria-modal="true" aria-labelledby="viewModalTitle">
        <div class="modal modal-lg">
            <div class="modal-header">
                <div>
                    <div class="modal-badges" id="viewModalBadges"></div>
                    <h2 id="viewModalTitle" class="modal-title">Workout Plan Details</h2>
                </div>
                <button type="button" class="icon-btn modal-close" data-close-modal="viewModal" aria-label="Close details">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="modal-body" id="viewModalBody"></div>
            <div class="modal-footer modal-footer-split">
                <button type="button" id="btnViewDelete" class="btn btn-danger-outline">Delete Plan</button>
                <div class="modal-footer-group">
                    <button type="button" class="btn btn-secondary" data-close-modal="viewModal">Close</button>
                    <button type="button" id="btnViewEdit" class="btn btn-primary">Edit Plan</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Create / Edit Plan Modal --}}
    <div id="formModal" class="modal-backdrop" hidden role="dialog" aria-modal="true" aria-labelledby="formModalTitle">
        <div class="modal modal-xl">
            <div class="modal-header">
                <div>
                    <h2 id="formModalTitle" class="modal-title">Create Workout Plan</h2>
                    <p class="modal-subtitle">Fields marked with <span class="req">*</span> are required.</p>
                </div>
                <button type="button" class="icon-btn modal-close" data-close-modal="formModal" aria-label="Close form">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <form id="planForm" novalidate>
                <input type="hidden" id="fieldPlanId" value="">
                <div class="modal-body">
                    <div id="formErrorSummary" class="alert alert-error" hidden role="alert"></div>

                    <div class="form-grid">
                        <div class="form-group form-span-2" data-field-wrap="plan_name">
                            <label for="fieldPlanName">Plan Name <span class="req">*</span></label>
                            <input type="text" id="fieldPlanName" name="plan_name" maxlength="120" placeholder="e.g., 12-Week Lean Hypertrophy">
                            <p class="field-error" id="error_plan_name"></p>
                        </div>

                        <div class="form-group" data-field-wrap="member_name">
                            <label for="fieldMemberName">Prepared For (Gym Member)</label>
                            <input type="text" id="fieldMemberName" name="member_name" maxlength="80" placeholder="e.g., Jordan Alvarez (optional)">
                            <p class="field-error" id="error_member_name"></p>
                        </div>

                        <div class="form-group" data-field-wrap="assigned_trainer">
                            <label for="fieldAssignedTrainer">Assigned Trainer <span class="req">*</span></label>
                            <input type="text" id="fieldAssignedTrainer" name="assigned_trainer" list="trainerSuggestions" maxlength="80" placeholder="e.g., Marcus Vance">
                            <datalist id="trainerSuggestions"></datalist>
                            <p class="field-error" id="error_assigned_trainer"></p>
                        </div>

                        <div class="form-group" data-field-wrap="fitness_goal">
                            <label for="fieldFitnessGoal">Fitness Goal <span class="req">*</span></label>
                            <select id="fieldFitnessGoal" name="fitness_goal">
                                <option value="">Select fitness goal...</option>
                                @foreach(\App\Models\WorkoutPlan::FITNESS_GOALS as $goal)
                                    <option value="{{ $goal }}">{{ $goal }}</option>
                                @endforeach
                            </select>
                            <p class="field-error" id="error_fitness_goal"></p>
                        </div>

                        <div class="form-group" data-field-wrap="difficulty_level">
                            <label for="fieldDifficultyLevel">Difficulty Level <span class="req">*</span></label>
                            <select id="fieldDifficultyLevel" name="difficulty_level">
                                <option value="">Select difficulty...</option>
                                @foreach(\App\Models\WorkoutPlan::DIFFICULTY_LEVELS as $level)
                                    <option value="{{ $level }}">{{ $level }}</option>
                                @endforeach
                            </select>
                            <p class="field-error" id="error_difficulty_level"></p>
                        </div>

                        <div class="form-group" data-field-wrap="duration_value">
                            <label for="fieldDurationValue">Duration <span class="req">*</span></label>
                            <div class="duration-input-group">
                                <input type="number" id="fieldDurationValue" name="duration_value" min="1" max="52" step="1" placeholder="e.g., 8">
                                <select id="fieldDurationUnit" name="duration_unit" aria-label="Duration unit">
                                    <option value="weeks" selected>Weeks</option>
                                    <option value="days">Days</option>
                                    <option value="months">Months</option>
                                </select>
                            </div>
                            <p class="field-hint" id="durationHint">Allowed: 1 to 52 weeks</p>
                            <p class="field-error" id="error_duration_value"></p>
                        </div>

                        <div class="form-group" data-field-wrap="status">
                            <label for="fieldStatus">Status <span class="req">*</span></label>
                            <select id="fieldStatus" name="status">
                                @foreach(\App\Models\WorkoutPlan::STATUSES as $statusOption)
                                    <option value="{{ $statusOption }}"{{ $statusOption === 'Active' ? ' selected' : '' }}>
                                        {{ $statusOption }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="field-error" id="error_status"></p>
                        </div>
                    </div>

                    <div class="exercises-section" data-field-wrap="exercises">
                        <div class="exercises-header">
                            <div>
                                <h3>Exercise Details <span class="req">*</span></h3>
                                <p class="section-hint">Define at least one exercise with target sets and reps or duration.</p>
                            </div>
                            <button type="button" id="btnAddExercise" class="btn btn-secondary btn-sm">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                <span>Add Exercise</span>
                            </button>
                        </div>
                        <p class="field-error" id="error_exercises"></p>
                        <div id="exerciseList" class="exercise-list"></div>
                    </div>

                    <div class="form-group" data-field-wrap="notes">
                        <label for="fieldNotes">Coaching &amp; Progression Notes</label>
                        <textarea id="fieldNotes" name="notes" rows="3" maxlength="2000" placeholder="Optional warm-up cues, weekly split overview, or progression guidelines..."></textarea>
                        <p class="field-error" id="error_notes"></p>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-close-modal="formModal">Cancel</button>
                    <button type="submit" id="btnSubmitPlan" class="btn btn-primary">Save Workout Plan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div id="deleteModal" class="modal-backdrop" hidden role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
        <div class="modal modal-sm">
            <div class="modal-header">
                <h2 id="deleteModalTitle" class="modal-title">Delete Workout Plan?</h2>
                <button type="button" class="icon-btn modal-close" data-close-modal="deleteModal" aria-label="Cancel deletion">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="modal-body">
                <p class="delete-copy">
                    Are you sure you want to delete <strong id="deletePlanName"></strong>?
                    This will permanently remove the plan and all of its exercise details.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-close-modal="deleteModal">Cancel</button>
                <button type="button" id="btnConfirmDelete" class="btn btn-danger">Delete Plan</button>
            </div>
        </div>
    </div>

    <div id="toastContainer" class="toast-container" aria-live="polite" aria-atomic="true"></div>

    <script>
        window.__BOOTSTRAP_DATA__ = {!! $bootstrapJson !!};
    </script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
