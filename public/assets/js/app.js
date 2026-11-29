(() => {
    'use strict';

    const bootstrap = window.__BOOTSTRAP_DATA__ || { plans: [], meta: {} };

    const getCsrfToken = () => {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    };

    const state = {
        plans: Array.isArray(bootstrap.plans) ? bootstrap.plans : [],
        meta: bootstrap.meta || {},
        filters: {
            fitness_goal: '',
            difficulty_level: '',
            trainer: '',
            status: '',
            search: '',
            sort: 'updated_desc',
        },
        activeViewId: null,
        pendingDeleteId: null,
        searchTimer: null,
        isSubmitting: false,
    };

    const el = {
        statTotalPlans: document.getElementById('statTotalPlans'),
        statActivePlans: document.getElementById('statActivePlans'),
        statTrainerCount: document.getElementById('statTrainerCount'),
        statAvgWeeks: document.getElementById('statAvgWeeks'),
        statTotalExercises: document.getElementById('statTotalExercises'),

        statusTabs: document.getElementById('statusTabs'),
        filterSearch: document.getElementById('filterSearch'),
        filterGoal: document.getElementById('filterGoal'),
        filterDifficulty: document.getElementById('filterDifficulty'),
        filterTrainer: document.getElementById('filterTrainer'),
        filterSort: document.getElementById('filterSort'),
        btnResetFilters: document.getElementById('btnResetFilters'),
        resultsCount: document.getElementById('resultsCount'),

        plansTableWrap: document.getElementById('plansTableWrap'),
        plansTableBody: document.getElementById('plansTableBody'),
        emptyState: document.getElementById('emptyState'),
        emptyTitle: document.getElementById('emptyTitle'),
        emptyDescription: document.getElementById('emptyDescription'),
        btnEmptyReset: document.getElementById('btnEmptyReset'),
        btnEmptyCreate: document.getElementById('btnEmptyCreate'),

        btnNewPlan: document.getElementById('btnNewPlan'),

        viewModal: document.getElementById('viewModal'),
        viewModalTitle: document.getElementById('viewModalTitle'),
        viewModalBadges: document.getElementById('viewModalBadges'),
        viewModalBody: document.getElementById('viewModalBody'),
        btnViewEdit: document.getElementById('btnViewEdit'),
        btnViewDelete: document.getElementById('btnViewDelete'),

        formModal: document.getElementById('formModal'),
        formModalTitle: document.getElementById('formModalTitle'),
        planForm: document.getElementById('planForm'),
        formErrorSummary: document.getElementById('formErrorSummary'),
        fieldPlanId: document.getElementById('fieldPlanId'),
        fieldPlanName: document.getElementById('fieldPlanName'),
        fieldMemberName: document.getElementById('fieldMemberName'),
        fieldAssignedTrainer: document.getElementById('fieldAssignedTrainer'),
        trainerSuggestions: document.getElementById('trainerSuggestions'),
        fieldFitnessGoal: document.getElementById('fieldFitnessGoal'),
        fieldDifficultyLevel: document.getElementById('fieldDifficultyLevel'),
        fieldDurationValue: document.getElementById('fieldDurationValue'),
        fieldDurationUnit: document.getElementById('fieldDurationUnit'),
        durationHint: document.getElementById('durationHint'),
        fieldStatus: document.getElementById('fieldStatus'),
        fieldNotes: document.getElementById('fieldNotes'),
        exerciseList: document.getElementById('exerciseList'),
        btnAddExercise: document.getElementById('btnAddExercise'),
        btnSubmitPlan: document.getElementById('btnSubmitPlan'),

        deleteModal: document.getElementById('deleteModal'),
        deletePlanName: document.getElementById('deletePlanName'),
        btnConfirmDelete: document.getElementById('btnConfirmDelete'),

        toastContainer: document.getElementById('toastContainer'),
    };

    const DURATION_LIMITS = {
        days: { min: 1, max: 365 },
        weeks: { min: 1, max: 52 },
        months: { min: 1, max: 24 },
    };

    function init() {
        bindEvents();
        syncTrainerOptions();
        renderStats();
        renderPlans();
        updateDurationHint();
    }

    function bindEvents() {
        el.btnNewPlan?.addEventListener('click', () => openCreateModal());
        el.btnEmptyCreate?.addEventListener('click', () => openCreateModal());

        el.statusTabs?.addEventListener('click', (event) => {
            const tab = event.target.closest('.status-tab');
            if (!tab) return;
            state.filters.status = tab.dataset.status || '';
            updateStatusTabActiveState();
            fetchFilteredPlans();
        });

        el.filterGoal?.addEventListener('change', () => {
            state.filters.fitness_goal = el.filterGoal.value;
            fetchFilteredPlans();
        });

        el.filterDifficulty?.addEventListener('change', () => {
            state.filters.difficulty_level = el.filterDifficulty.value;
            fetchFilteredPlans();
        });

        el.filterTrainer?.addEventListener('change', () => {
            state.filters.trainer = el.filterTrainer.value;
            fetchFilteredPlans();
        });

        el.filterSort?.addEventListener('change', () => {
            state.filters.sort = el.filterSort.value;
            fetchFilteredPlans();
        });

        el.filterSearch?.addEventListener('input', () => {
            window.clearTimeout(state.searchTimer);
            state.searchTimer = window.setTimeout(() => {
                state.filters.search = el.filterSearch.value.trim();
                fetchFilteredPlans();
            }, 220);
        });

        el.btnResetFilters?.addEventListener('click', resetAllFilters);
        el.btnEmptyReset?.addEventListener('click', resetAllFilters);

        el.plansTableBody?.addEventListener('click', (event) => {
            const actionTarget = event.target.closest('[data-action]');
            if (!actionTarget) return;
            const id = Number(actionTarget.dataset.id);
            const action = actionTarget.dataset.action;

            if (action === 'view') {
                openViewModal(id);
            } else if (action === 'edit') {
                openEditModal(id);
            } else if (action === 'delete') {
                openDeleteModal(id);
            }
        });

        el.btnViewEdit?.addEventListener('click', () => {
            if (!state.activeViewId) return;
            const id = state.activeViewId;
            closeModal('viewModal');
            openEditModal(id);
        });

        el.btnViewDelete?.addEventListener('click', () => {
            if (!state.activeViewId) return;
            const id = state.activeViewId;
            closeModal('viewModal');
            openDeleteModal(id);
        });

        el.btnAddExercise?.addEventListener('click', () => {
            appendExerciseRow();
            clearFieldError('exercises');
        });

        el.exerciseList?.addEventListener('click', (event) => {
            const removeBtn = event.target.closest('[data-remove-exercise]');
            if (!removeBtn) return;
            const rows = el.exerciseList.querySelectorAll('.exercise-row');
            if (rows.length <= 1) {
                setFieldError('exercises', 'At least one exercise is required.');
                return;
            }
            const row = removeBtn.closest('.exercise-row');
            if (row) {
                row.remove();
                reindexExerciseRows();
            }
        });

        el.fieldDurationUnit?.addEventListener('change', updateDurationHint);
        el.planForm?.addEventListener('submit', handleFormSubmit);
        el.planForm?.addEventListener('input', handleFormInputClearError);
        el.planForm?.addEventListener('change', handleFormInputClearError);

        el.btnConfirmDelete?.addEventListener('click', handleConfirmDelete);

        document.querySelectorAll('[data-close-modal]').forEach((btn) => {
            btn.addEventListener('click', () => closeModal(btn.dataset.closeModal));
        });

        document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
            backdrop.addEventListener('click', (event) => {
                if (event.target === backdrop) {
                    closeModal(backdrop.id);
                }
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            ['formModal', 'viewModal', 'deleteModal'].forEach((id) => {
                const modal = document.getElementById(id);
                if (modal && !modal.hidden) {
                    closeModal(id);
                }
            });
        });
    }

    async function fetchFilteredPlans() {
        const params = new URLSearchParams();
        Object.entries(state.filters).forEach(([key, value]) => {
            if (value !== '') {
                params.set(key, value);
            }
        });

        try {
            const res = await fetch(`/api/plans?${params.toString()}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
            const payload = await res.json();
            if (!res.ok || !payload.success) {
                throw new Error(payload.message || 'Failed to load workout plans.');
            }
            state.plans = payload.plans || [];
            if (payload.meta) {
                state.meta = payload.meta;
            }
            syncTrainerOptions();
            renderStats();
            renderPlans();
        } catch (err) {
            showToast(err.message || 'Unable to fetch workout plans.', true);
        }
    }

    function resetAllFilters() {
        state.filters = {
            fitness_goal: '',
            difficulty_level: '',
            trainer: '',
            status: '',
            search: '',
            sort: 'updated_desc',
        };
        if (el.filterSearch) el.filterSearch.value = '';
        if (el.filterGoal) el.filterGoal.value = '';
        if (el.filterDifficulty) el.filterDifficulty.value = '';
        if (el.filterTrainer) el.filterTrainer.value = '';
        if (el.filterSort) el.filterSort.value = 'updated_desc';
        updateStatusTabActiveState();
        fetchFilteredPlans();
    }

    function hasActiveFilters() {
        return Boolean(
            state.filters.fitness_goal ||
            state.filters.difficulty_level ||
            state.filters.trainer ||
            state.filters.status ||
            state.filters.search
        );
    }

    function updateStatusTabActiveState() {
        el.statusTabs?.querySelectorAll('.status-tab').forEach((tab) => {
            const active = (tab.dataset.status || '') === state.filters.status;
            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
        });
    }

    function syncTrainerOptions() {
        if (!el.filterTrainer || !el.trainerSuggestions) return;
        const trainers = Array.isArray(state.meta.trainers) ? state.meta.trainers : [];
        const currentFilter = el.filterTrainer.value;

        el.filterTrainer.innerHTML = '<option value="">All Trainers</option>';
        el.trainerSuggestions.innerHTML = '';

        trainers.forEach((trainer) => {
            const opt = document.createElement('option');
            opt.value = trainer;
            opt.textContent = trainer;
            el.filterTrainer.appendChild(opt);

            const sug = document.createElement('option');
            sug.value = trainer;
            el.trainerSuggestions.appendChild(sug);
        });

        if (currentFilter && trainers.includes(currentFilter)) {
            el.filterTrainer.value = currentFilter;
        } else if (state.filters.trainer && !trainers.includes(state.filters.trainer)) {
            state.filters.trainer = '';
            el.filterTrainer.value = '';
        }
    }

    function renderStats() {
        const stats = state.meta.stats || {};
        if (el.statTotalPlans) el.statTotalPlans.textContent = String(stats.total_plans ?? 0);
        if (el.statActivePlans) el.statActivePlans.textContent = String(stats.active_plans ?? 0);
        if (el.statTrainerCount) el.statTrainerCount.textContent = String(stats.trainer_count ?? 0);
        if (el.statAvgWeeks) el.statAvgWeeks.textContent = `${stats.avg_weeks ?? 0} wks`;
        if (el.statTotalExercises) el.statTotalExercises.textContent = String(stats.total_exercises ?? 0);
    }

    function renderPlans() {
        if (!el.plansTableWrap || !el.plansTableBody) return;
        const plans = state.plans;
        const totalInDb = state.meta.stats?.total_plans ?? plans.length;
        const filtered = hasActiveFilters();

        if (el.btnResetFilters) el.btnResetFilters.hidden = !filtered;
        if (el.resultsCount) {
            el.resultsCount.textContent = filtered
                ? `Showing ${plans.length} matching plan${plans.length === 1 ? '' : 's'} (out of ${totalInDb})`
                : `Showing ${plans.length} workout plan${plans.length === 1 ? '' : 's'}`;
        }

        if (plans.length === 0) {
            el.plansTableWrap.hidden = true;
            if (el.emptyState) {
                el.emptyState.hidden = false;
                if (el.btnEmptyReset) el.btnEmptyReset.hidden = !filtered;
                if (el.emptyTitle) {
                    el.emptyTitle.textContent = filtered
                        ? 'No plans match your filters'
                        : 'No workout plans created yet';
                }
                if (el.emptyDescription) {
                    el.emptyDescription.textContent = filtered
                        ? 'Try clearing or broadening your fitness goal, difficulty level, or trainer filters.'
                        : 'Create your first workout plan to start assigning structured training routines to gym members.';
                }
            }
            el.plansTableBody.innerHTML = '';
            return;
        }

        el.plansTableWrap.hidden = false;
        if (el.emptyState) el.emptyState.hidden = true;

        el.plansTableBody.innerHTML = plans.map((plan) => {
            const exerciseNames = (plan.exercises || []).map((ex) => ex.exercise_name).filter(Boolean);
            const previewText = exerciseNames.slice(0, 2).join(', ') + (exerciseNames.length > 2 ? ` +${exerciseNames.length - 2} more` : '');
            const initials = getInitials(plan.assigned_trainer);
            const memberMarkup = plan.member_name
                ? `<div class="plan-cell-member">Member: ${escapeHtml(plan.member_name)}</div>`
                : '';

            return `
                <tr data-plan-id="${plan.id}">
                    <td>
                        <button type="button" class="plan-cell-title" data-action="view" data-id="${plan.id}">
                            ${escapeHtml(plan.plan_name)}
                        </button>
                        ${memberMarkup}
                    </td>
                    <td><span class="badge badge-goal">${escapeHtml(plan.fitness_goal)}</span></td>
                    <td><span class="badge ${difficultyBadgeClass(plan.difficulty_level)}">${escapeHtml(plan.difficulty_level)}</span></td>
                    <td class="duration-text">${escapeHtml(plan.duration_label)}</td>
                    <td>
                        <div class="exercise-summary">
                            <span class="exercise-count-pill">${plan.exercise_count} exercise${plan.exercise_count === 1 ? '' : 's'}</span>
                            <span class="exercise-preview" title="${escapeHtml(exerciseNames.join(', '))}">${escapeHtml(previewText)}</span>
                        </div>
                    </td>
                    <td>
                        <div class="trainer-cell">
                            <span class="trainer-avatar" aria-hidden="true">${escapeHtml(initials)}</span>
                            <span>${escapeHtml(plan.assigned_trainer)}</span>
                        </div>
                    </td>
                    <td><span class="badge badge-status ${statusBadgeClass(plan.status)}">${escapeHtml(plan.status)}</span></td>
                    <td class="col-actions">
                        <div class="row-actions">
                            <button type="button" class="action-btn" data-action="view" data-id="${plan.id}">View</button>
                            <button type="button" class="action-btn" data-action="edit" data-id="${plan.id}">Edit</button>
                            <button type="button" class="action-btn action-btn-danger" data-action="delete" data-id="${plan.id}">Delete</button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    async function openViewModal(id) {
        let plan = state.plans.find((item) => item.id === id);
        if (!plan) {
            try {
                const res = await fetch(`/api/plans/${id}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const payload = await res.json();
                if (!res.ok || !payload.success) {
                    throw new Error(payload.message || 'Plan not found.');
                }
                plan = payload.plan;
            } catch (err) {
                showToast(err.message, true);
                return;
            }
        }

        state.activeViewId = plan.id;
        el.viewModalTitle.textContent = plan.plan_name;
        el.viewModalBadges.innerHTML = `
            <span class="badge badge-status ${statusBadgeClass(plan.status)}">${escapeHtml(plan.status)}</span>
            <span class="badge ${difficultyBadgeClass(plan.difficulty_level)}">${escapeHtml(plan.difficulty_level)}</span>
            <span class="badge badge-goal">${escapeHtml(plan.fitness_goal)}</span>
        `;

        const exerciseRows = (plan.exercises || []).map((ex, idx) => `
            <tr>
                <td>${idx + 1}</td>
                <td>${ex.day_label ? escapeHtml(ex.day_label) : '<span class="field-hint">—</span>'}</td>
                <td><strong>${escapeHtml(ex.exercise_name)}</strong></td>
                <td>${escapeHtml(ex.sets)}</td>
                <td>${escapeHtml(ex.reps)}</td>
                <td>${ex.rest_period ? escapeHtml(ex.rest_period) : '<span class="field-hint">—</span>'}</td>
                <td>${ex.notes ? escapeHtml(ex.notes) : '<span class="field-hint">—</span>'}</td>
            </tr>
        `).join('');

        el.viewModalBody.innerHTML = `
            <div class="detail-meta-grid">
                <div class="detail-meta-item">
                    <span class="detail-meta-label">Assigned Trainer</span>
                    <span class="detail-meta-value">${escapeHtml(plan.assigned_trainer)}</span>
                </div>
                <div class="detail-meta-item">
                    <span class="detail-meta-label">Duration</span>
                    <span class="detail-meta-value">${escapeHtml(plan.duration_label)}</span>
                </div>
                <div class="detail-meta-item">
                    <span class="detail-meta-label">Prepared For (Member)</span>
                    <span class="detail-meta-value">${plan.member_name ? escapeHtml(plan.member_name) : 'General Member Plan'}</span>
                </div>
            </div>

            ${plan.notes ? `
                <div>
                    <h3 class="detail-section-title">Coaching &amp; Progression Notes</h3>
                    <p class="detail-notes">${escapeHtml(plan.notes)}</p>
                </div>
            ` : ''}

            <div>
                <h3 class="detail-section-title">Exercise Program (${plan.exercise_count} Exercise${plan.exercise_count === 1 ? '' : 's'})</h3>
                <div class="table-wrap">
                    <table class="detail-exercises-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Day / Split</th>
                                <th>Exercise</th>
                                <th>Sets</th>
                                <th>Reps / Target</th>
                                <th>Rest</th>
                                <th>Notes / Cue</th>
                            </tr>
                        </thead>
                        <tbody>${exerciseRows}</tbody>
                    </table>
                </div>
            </div>
        `;

        openModal('viewModal');
    }

    function openCreateModal() {
        resetFormState();
        el.formModalTitle.textContent = 'Create Workout Plan';
        el.btnSubmitPlan.textContent = 'Create Workout Plan';
        el.fieldPlanId.value = '';
        el.fieldDurationUnit.value = 'weeks';
        el.fieldStatus.value = 'Active';
        updateDurationHint();
        appendExerciseRow();
        openModal('formModal');
        el.fieldPlanName.focus();
    }

    function openEditModal(id) {
        const plan = state.plans.find((item) => item.id === id);
        if (!plan) {
            showToast('Could not load workout plan for editing.', true);
            return;
        }

        resetFormState();
        el.formModalTitle.textContent = 'Update Workout Plan';
        el.btnSubmitPlan.textContent = 'Save Changes';

        el.fieldPlanId.value = String(plan.id);
        el.fieldPlanName.value = plan.plan_name;
        el.fieldMemberName.value = plan.member_name || '';
        el.fieldAssignedTrainer.value = plan.assigned_trainer;
        el.fieldFitnessGoal.value = plan.fitness_goal;
        el.fieldDifficultyLevel.value = plan.difficulty_level;
        el.fieldDurationValue.value = String(plan.duration_value);
        el.fieldDurationUnit.value = plan.duration_unit || 'weeks';
        el.fieldStatus.value = plan.status;
        el.fieldNotes.value = plan.notes || '';
        updateDurationHint();

        if (Array.isArray(plan.exercises) && plan.exercises.length > 0) {
            plan.exercises.forEach((ex) => appendExerciseRow(ex));
        } else {
            appendExerciseRow();
        }

        openModal('formModal');
        el.fieldPlanName.focus();
    }

    function openDeleteModal(id) {
        const plan = state.plans.find((item) => item.id === id);
        if (!plan) return;
        state.pendingDeleteId = id;
        el.deletePlanName.textContent = plan.plan_name;
        openModal('deleteModal');
    }

    async function handleConfirmDelete() {
        if (!state.pendingDeleteId) return;
        const id = state.pendingDeleteId;
        el.btnConfirmDelete.disabled = true;

        try {
            const res = await fetch(`/api/plans/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': getCsrfToken(),
                },
            });
            const payload = await res.json();
            if (!res.ok || !payload.success) {
                throw new Error(payload.message || 'Failed to delete workout plan.');
            }
            closeModal('deleteModal');
            state.pendingDeleteId = null;
            showToast(payload.message || 'Workout plan deleted.');
            await fetchFilteredPlans();
        } catch (err) {
            showToast(err.message || 'Unable to delete workout plan.', true);
        } finally {
            el.btnConfirmDelete.disabled = false;
        }
    }

    function appendExerciseRow(data = {}) {
        const idx = el.exerciseList.querySelectorAll('.exercise-row').length;
        const row = document.createElement('div');
        row.className = 'exercise-row';
        row.dataset.exerciseIndex = String(idx);

        row.innerHTML = `
            <div class="exercise-row-top">
                <span class="exercise-row-index">Exercise #${idx + 1}</span>
                <button type="button" class="action-btn action-btn-danger" data-remove-exercise>Remove</button>
            </div>
            <div class="exercise-row-grid">
                <div class="exercise-field" data-ex-field="day_label">
                    <label>Day / Split</label>
                    <input type="text" data-ex-input="day_label" maxlength="40" placeholder="e.g., Day 1" value="${escapeAttr(data.day_label || '')}">
                    <p class="field-error"></p>
                </div>
                <div class="exercise-field" data-ex-field="exercise_name">
                    <label>Exercise Name <span class="req">*</span></label>
                    <input type="text" data-ex-input="exercise_name" maxlength="100" placeholder="e.g., Barbell Squat" value="${escapeAttr(data.exercise_name || '')}">
                    <p class="field-error"></p>
                </div>
                <div class="exercise-field" data-ex-field="sets">
                    <label>Sets <span class="req">*</span></label>
                    <input type="text" data-ex-input="sets" maxlength="30" placeholder="e.g., 4" value="${escapeAttr(data.sets || '')}">
                    <p class="field-error"></p>
                </div>
                <div class="exercise-field" data-ex-field="reps">
                    <label>Reps / Target <span class="req">*</span></label>
                    <input type="text" data-ex-input="reps" maxlength="40" placeholder="e.g., 8-10" value="${escapeAttr(data.reps || '')}">
                    <p class="field-error"></p>
                </div>
                <div class="exercise-field" data-ex-field="rest_period">
                    <label>Rest</label>
                    <input type="text" data-ex-input="rest_period" maxlength="30" placeholder="e.g., 90s" value="${escapeAttr(data.rest_period || '')}">
                    <p class="field-error"></p>
                </div>
            </div>
            <div class="exercise-row-notes">
                <input type="text" data-ex-input="notes" maxlength="250" placeholder="Optional tempo or form cue (e.g., Control eccentric for 3 seconds)" value="${escapeAttr(data.notes || '')}">
            </div>
        `;

        el.exerciseList.appendChild(row);
    }

    function reindexExerciseRows() {
        el.exerciseList.querySelectorAll('.exercise-row').forEach((row, idx) => {
            row.dataset.exerciseIndex = String(idx);
            const label = row.querySelector('.exercise-row-index');
            if (label) {
                label.textContent = `Exercise #${idx + 1}`;
            }
        });
    }

    function collectFormData() {
        const exercises = [];
        el.exerciseList.querySelectorAll('.exercise-row').forEach((row) => {
            exercises.push({
                day_label: row.querySelector('[data-ex-input="day_label"]').value.trim(),
                exercise_name: row.querySelector('[data-ex-input="exercise_name"]').value.trim(),
                sets: row.querySelector('[data-ex-input="sets"]').value.trim(),
                reps: row.querySelector('[data-ex-input="reps"]').value.trim(),
                rest_period: row.querySelector('[data-ex-input="rest_period"]').value.trim(),
                notes: row.querySelector('[data-ex-input="notes"]').value.trim(),
            });
        });

        return {
            plan_name: el.fieldPlanName.value.trim(),
            member_name: el.fieldMemberName.value.trim(),
            assigned_trainer: el.fieldAssignedTrainer.value.trim(),
            fitness_goal: el.fieldFitnessGoal.value,
            difficulty_level: el.fieldDifficultyLevel.value,
            duration_value: el.fieldDurationValue.value.trim(),
            duration_unit: el.fieldDurationUnit.value,
            status: el.fieldStatus.value,
            notes: el.fieldNotes.value.trim(),
            exercises,
        };
    }

    function validateClient(payload) {
        const errors = {};

        if (!payload.plan_name) {
            errors.plan_name = 'Plan name is required.';
        } else if (payload.plan_name.length < 2 || payload.plan_name.length > 120) {
            errors.plan_name = 'Plan name must be between 2 and 120 characters.';
        }

        if (!payload.assigned_trainer) {
            errors.assigned_trainer = 'Assigned trainer is required.';
        } else if (payload.assigned_trainer.length < 2 || payload.assigned_trainer.length > 80) {
            errors.assigned_trainer = 'Assigned trainer must be between 2 and 80 characters.';
        }

        if (!payload.fitness_goal) {
            errors.fitness_goal = 'Fitness goal is required.';
        }

        if (!payload.difficulty_level) {
            errors.difficulty_level = 'Difficulty level is required.';
        }

        if (!payload.status) {
            errors.status = 'Status is required.';
        }

        const unit = payload.duration_unit || 'weeks';
        const limits = DURATION_LIMITS[unit] || DURATION_LIMITS.weeks;

        if (el.fieldDurationValue.validity && el.fieldDurationValue.validity.badInput) {
            errors.duration_value = 'Duration must be a positive whole number.';
        } else if (!payload.duration_value) {
            errors.duration_value = 'Duration is required.';
        } else if (!/^\d+$/.test(payload.duration_value)) {
            errors.duration_value = 'Duration must be a positive whole number.';
        } else {
            const num = Number(payload.duration_value);
            if (num < limits.min || num > limits.max) {
                errors.duration_value = `Duration must be between ${limits.min} and ${limits.max} ${unit}.`;
            }
        }

        if (!payload.exercises.length) {
            errors.exercises = 'At least one exercise is required.';
        } else {
            let hasExerciseRowError = false;
            payload.exercises.forEach((ex, idx) => {
                if (!ex.exercise_name) {
                    errors[`exercises.${idx}.exercise_name`] = 'Exercise name is required.';
                    hasExerciseRowError = true;
                }
                if (!ex.sets) {
                    errors[`exercises.${idx}.sets`] = 'Sets are required.';
                    hasExerciseRowError = true;
                } else if (/^-?\d+(\.\d+)?$/.test(ex.sets) && Number(ex.sets) <= 0) {
                    errors[`exercises.${idx}.sets`] = 'Sets must be greater than zero.';
                    hasExerciseRowError = true;
                }
                if (!ex.reps) {
                    errors[`exercises.${idx}.reps`] = 'Reps or duration is required.';
                    hasExerciseRowError = true;
                }
            });
            if (hasExerciseRowError) {
                errors.exercises = 'Complete all required fields for each exercise row.';
            }
        }

        return errors;
    }

    async function handleFormSubmit(event) {
        event.preventDefault();
        if (state.isSubmitting) return;

        clearAllValidationErrors();
        const payload = collectFormData();
        const clientErrors = validateClient(payload);

        if (Object.keys(clientErrors).length > 0) {
            applyValidationErrors(clientErrors, 'Please correct the highlighted fields before saving.');
            return;
        }

        const planId = el.fieldPlanId.value;
        const isEdit = planId !== '';
        const url = isEdit ? `/api/plans/${encodeURIComponent(planId)}` : '/api/plans';
        const method = isEdit ? 'PUT' : 'POST';

        state.isSubmitting = true;
        el.btnSubmitPlan.disabled = true;

        try {
            const res = await fetch(url, {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': getCsrfToken(),
                },
                body: JSON.stringify(payload),
            });

            const responseData = await res.json();
            if (res.status === 422 && responseData.errors) {
                applyValidationErrors(responseData.errors, responseData.message);
                return;
            }

            if (!res.ok || !responseData.success) {
                throw new Error(responseData.message || 'Unable to save workout plan.');
            }

            closeModal('formModal');
            showToast(responseData.message || (isEdit ? 'Workout plan updated.' : 'Workout plan created.'));
            await fetchFilteredPlans();
        } catch (err) {
            el.formErrorSummary.textContent = err.message || 'An unexpected error occurred.';
            el.formErrorSummary.hidden = false;
        } finally {
            state.isSubmitting = false;
            el.btnSubmitPlan.disabled = false;
        }
    }

    function applyValidationErrors(errors, summaryMessage) {
        el.formErrorSummary.textContent = summaryMessage || 'Please fix the highlighted validation errors.';
        el.formErrorSummary.hidden = false;

        Object.entries(errors).forEach(([key, msg]) => {
            const errorText = Array.isArray(msg) ? msg[0] : msg;
            if (key.startsWith('exercises.')) {
                const parts = key.split('.');
                const indexStr = parts[1];
                const fieldName = parts[2];
                const row = el.exerciseList.querySelector(`.exercise-row[data-exercise-index="${indexStr}"]`);
                if (row) {
                    const cell = row.querySelector(`[data-ex-field="${fieldName}"]`);
                    if (cell) {
                        cell.classList.add('has-error');
                        const errEl = cell.querySelector('.field-error');
                        if (errEl) errEl.textContent = errorText;
                    }
                }
                return;
            }

            setFieldError(key, errorText);
        });

        const firstInvalid = el.planForm.querySelector('.has-error input, .has-error select, .has-error textarea');
        if (firstInvalid) {
            firstInvalid.focus();
        }
    }

    function setFieldError(field, message) {
        const errEl = document.getElementById(`error_${field}`);
        if (errEl) {
            errEl.textContent = message;
        }
        const wrap = el.planForm.querySelector(`[data-field-wrap="${field}"]`);
        if (wrap) {
            wrap.classList.add('has-error');
        }
    }

    function clearFieldError(field) {
        const errEl = document.getElementById(`error_${field}`);
        if (errEl) {
            errEl.textContent = '';
        }
        const wrap = el.planForm.querySelector(`[data-field-wrap="${field}"]`);
        if (wrap) {
            wrap.classList.remove('has-error');
        }
    }

    function handleFormInputClearError(event) {
        const target = event.target;
        if (target.name) {
            clearFieldError(target.name);
            if (target.name === 'duration_unit') {
                clearFieldError('duration_value');
            }
        }
        const exCell = target.closest('[data-ex-field]');
        if (exCell) {
            exCell.classList.remove('has-error');
            const errEl = exCell.querySelector('.field-error');
            if (errEl) errEl.textContent = '';
            clearFieldError('exercises');
        }
    }

    function clearAllValidationErrors() {
        el.formErrorSummary.hidden = true;
        el.formErrorSummary.textContent = '';
        el.planForm.querySelectorAll('.has-error').forEach((node) => node.classList.remove('has-error'));
        el.planForm.querySelectorAll('.field-error').forEach((node) => {
            node.textContent = '';
        });
    }

    function resetFormState() {
        el.planForm.reset();
        el.exerciseList.innerHTML = '';
        clearAllValidationErrors();
    }

    function updateDurationHint() {
        const unit = el.fieldDurationUnit.value || 'weeks';
        const limits = DURATION_LIMITS[unit] || DURATION_LIMITS.weeks;
        el.fieldDurationValue.max = String(limits.max);
        el.fieldDurationValue.min = String(limits.min);
        el.durationHint.textContent = `Allowed: ${limits.min} to ${limits.max} ${unit}`;
    }

    function openModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.hidden = true;
        const anyOpen = ['viewModal', 'formModal', 'deleteModal'].some(
            (modalId) => !document.getElementById(modalId)?.hidden
        );
        if (!anyOpen) {
            document.body.style.overflow = '';
        }
    }

    function showToast(message, isError = false) {
        const toast = document.createElement('div');
        toast.className = isError ? 'toast toast-error' : 'toast';
        toast.textContent = message;
        el.toastContainer.appendChild(toast);

        window.setTimeout(() => {
            toast.remove();
        }, 3600);
    }

    function difficultyBadgeClass(level) {
        const map = {
            Beginner: 'badge-diff-beginner',
            Intermediate: 'badge-diff-intermediate',
            Advanced: 'badge-diff-advanced',
        };
        return map[level] || 'badge-goal';
    }

    function statusBadgeClass(status) {
        const map = {
            Active: 'badge-status-active',
            Draft: 'badge-status-draft',
            Paused: 'badge-status-paused',
            Completed: 'badge-status-completed',
            Archived: 'badge-status-archived',
        };
        return map[status] || 'badge-status-draft';
    }

    function getInitials(name) {
        return String(name || '')
            .trim()
            .split(/\s+/)
            .slice(0, 2)
            .map((part) => part[0] || '')
            .join('')
            .toUpperCase() || '?';
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function escapeAttr(str) {
        return escapeHtml(str);
    }

    init();
})();
