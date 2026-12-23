# Workout Plan Management System (Laravel / PHP 8.4)

A modern, responsive, production-ready Laravel web application for designing, organizing, and assigning workout plans to gym members with full exercise-level breakdown and real-time coaching analytics.

---

## 🌟 Key Features

- **Workout Plan Management**: Maintain complete workout plans with Plan Name, Assigned Gym Member, Fitness Goal, Difficulty Level, Flexible Duration (Days, Weeks, Months with strict range validation), Assigned Trainer, Status, and Coaching Notes.
- **Dynamic Exercise Breakdown**: Add multiple exercise blocks per plan specifying Day/Split, Exercise Name, Sets, Reps/Target, Rest Period, and Coaching Cues.
- **Cascading Integrity**: Full relational database schema with cascading deletions and foreign key constraints between plans and exercises.
- **Interactive Multi-Criteria Filtering**: Instant client & server-side filtering by **Fitness Goal**, **Difficulty Level**, **Assigned Trainer**, and **Status Tabs** (Draft, Active, Paused, Completed, Archived), alongside real-time full-text search.
- **KPI Metrics Dashboard**: Live analytics calculating Total Plans, Active Programs, Coach Roster Count, Average Duration in weeks, and Total Logged Exercises.
- **Modern RESTful API**: Full RESTful endpoints under `/api/plans` with FormRequest validation (HTTP 422 with granular field errors) and CSRF protection.
- **High Performance & Zero Build Complexity**: Vanilla JS with Blade views, responsive mobile-friendly UI, and MySQL persistence.

---

## 🏗️ Architecture & Technology Stack

- **Framework**: Laravel 13.x on PHP 8.4
- **Database**: MySQL 8.0+ / MariaDB (`workout_plan_management_system`, InnoDB with cascading foreign keys, dump included at `database/workout_plan_management_system.sql`)
- **Models**:
  - `App\Models\WorkoutPlan` (hasMany `PlanExercise`)
  - `App\Models\PlanExercise` (belongsTo `WorkoutPlan`)
- **Controller**: `App\Http\Controllers\WorkoutPlanController`
- **Validation**: `App\Http\Requests\WorkoutPlanRequest`
- **Views**: Blade template `resources/views/workout-plans/index.blade.php`
- **Frontend**: Clean vanilla JavaScript (`public/assets/js/app.js`) and CSS (`public/assets/css/app.css`)
- **Testing**: PHPUnit feature test suite (`tests/Feature/WorkoutPlanTest.php`) with 100% pass rate across 17 test cases.

---

## 🚀 Quick Start & Setup (Laragon / XAMPP / MySQL)

### 1. Requirements
- PHP 8.3+ / 8.4 with `pdo_mysql`, `mysqli`, `pdo_sqlite`, `cURL`, and `mbstring` extensions enabled
- MySQL 8.0+ or MariaDB (via Laragon, XAMPP, or standalone MySQL)
- Composer 2.x (vendor dependencies are already included)

### 2. Database Import (phpMyAdmin / HeidiSQL / CLI)
You can import the ready-made database dump directly:
1. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) or **HeidiSQL** in Laragon.
2. Click **Import** and choose [`database/workout_plan_management_system.sql`](database/workout_plan_management_system.sql).
   - This automatically creates the `workout_plan_management_system` database, all tables, and 7 sample workout plans with 30 exercises.
3. Alternatively, via MySQL CLI:
   ```bash
   mysql -u root < database/workout_plan_management_system.sql
   ```

### 3. Environment & Application Setup
```bash
# Install dependencies (optional if vendor/ is already present)
composer install

# Environment setup (configured for MySQL by default)
cp .env.example .env
php artisan key:generate

# Or recreate schema & seed fresh data via Artisan
php artisan migrate:fresh --seed
```

### 3. Running the Application
```bash
php artisan serve
```
Visit **[http://127.0.0.1:8000](http://127.0.0.1:8000)** in your web browser.

---

## 🧪 Running Automated Tests

Run the complete feature and unit test suite:
```bash
php artisan test
```

All 17 test cases cover:
- Application home page loading and initial state
- API list retrieval and KPI stats computation
- Filtering by Goal, Difficulty, Trainer, Status, and Search keywords
- Granular field validation and duration boundaries (1-365 days, 1-52 weeks, 1-24 months)
- Full CRUD operations with nested exercise insertion, updating, and cascade deletion
