<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * School ERP Management System with Multiple Branches
     * Laravel 12 single-file migration blueprint.
     *
     * Notes:
     * - Run on a clean database or remove duplicate default Laravel migrations first.
     * - For very large production systems, split this file by module after review.
     * - The schema includes ISO 9001:2015 support tables: QMS process control,
     *   document control, audit, risk, nonconformity, corrective action, KPIs,
     *   approval workflows, and traceability logs.
     */
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Laravel Foundation Tables
        |--------------------------------------------------------------------------
        */
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });

        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->integer('total_jobs');
            $table->integer('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->mediumText('options')->nullable();
            $table->integer('cancelled_at')->nullable();
            $table->integer('created_at');
            $table->integer('finished_at')->nullable();
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });

        /*
        |--------------------------------------------------------------------------
        | Core Organization / Multi Branch
        |--------------------------------------------------------------------------
        */
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('legal_name')->nullable();
            $table->string('owner_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->text('address')->nullable();
            $table->string('logo')->nullable();
            $table->string('tax_no')->nullable();
            $table->string('license_no')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('branch_code');
            $table->string('name');
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->unsignedBigInteger('manager_id')->nullable();
            $table->time('open_time')->nullable();
            $table->time('close_time')->nullable();
            $table->string('timezone')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'branch_code']);
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('phone')->nullable()->index();
            $table->string('password');
            $table->string('user_type', 50)->default('staff')->index();
            $table->string('avatar')->nullable();
            $table->boolean('is_super_admin')->default(false);
            $table->timestamp('last_login_at')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('branches', function (Blueprint $table) {
            $table->foreign('manager_id')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index()->constrained('users')->nullOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('branch_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->string('timezone')->nullable();
            $table->string('currency', 10)->default('USD');
            $table->string('language', 20)->default('en');
            $table->string('invoice_prefix')->nullable();
            $table->string('receipt_format')->nullable();
            $table->json('settings_json')->nullable();
            $table->timestamps();
            $table->unique('branch_id');
        });

        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('name');
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_current')->default(false)->index();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'branch_id', 'name']);
        });

        Schema::create('terms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->string('name');
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedSmallInteger('sequence')->default(1);
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('name');
            $table->string('type', 50)->default('academic');
            $table->unsignedBigInteger('head_id')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('school_shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->string('name');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->string('room_no');
            $table->string('room_type', 50)->default('classroom');
            $table->unsignedInteger('capacity')->default(0);
            $table->string('floor')->nullable();
            $table->string('building')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['branch_id', 'room_no']);
        });

        /*
        |--------------------------------------------------------------------------
        | RBAC / Security Foundation
        |--------------------------------------------------------------------------
        */
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('gender', 20)->nullable();
            $table->date('dob')->nullable();
            $table->string('national_id')->nullable();
            $table->text('address')->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->timestamps();
            $table->unique('user_id');
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->string('name');
            $table->string('guard_name')->default('web');
            $table->text('description')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'name', 'guard_name']);
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('module');
            $table->string('name');
            $table->string('action', 100);
            $table->string('guard_name')->default('web');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->unique(['module', 'name', 'action', 'guard_name'], 'permissions_module_name_action_guard_unique');
        });

        Schema::create('role_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'role_id', 'branch_id']);
        });

        Schema::create('permission_role', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['role_id', 'permission_id']);
        });

        Schema::create('user_branch', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            $table->unique(['user_id', 'branch_id']);
        });

        Schema::create('login_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('device')->nullable();
            $table->string('browser')->nullable();
            $table->timestamp('login_at')->nullable();
            $table->timestamp('logout_at')->nullable();
            $table->boolean('is_success')->default(true);
            $table->timestamps();
            $table->index(['user_id', 'login_at']);
        });

        /*
        |--------------------------------------------------------------------------
        | Academic Setup
        |--------------------------------------------------------------------------
        */
        Schema::create('education_levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->unsignedSmallInteger('sequence')->default(1);
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('level_id')->nullable()->constrained('education_levels')->nullOnDelete();
            $table->string('name');
            $table->string('code');
            $table->unsignedSmallInteger('sequence')->default(1);
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'code']);
        });

        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('shift_id')->nullable()->constrained('school_shifts')->nullOnDelete();
            $table->string('name');
            $table->unsignedInteger('capacity')->default(0);
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['branch_id', 'class_id', 'name']);
        });

        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('code');
            $table->string('name');
            $table->string('type', 50)->default('theory');
            $table->decimal('credit_hours', 8, 2)->default(0);
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'code']);
        });

        Schema::create('class_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->boolean('is_required')->default(true);
            $table->timestamps();
            $table->unique(['academic_year_id', 'class_id', 'subject_id']);
        });

        Schema::create('designations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        /*
        |--------------------------------------------------------------------------
        | Staff / HR Master
        |--------------------------------------------------------------------------
        */
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('designation_id')->nullable()->constrained('designations')->nullOnDelete();
            $table->string('staff_code');
            $table->string('name');
            $table->string('gender', 20)->nullable();
            $table->date('dob')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->date('joining_date')->nullable();
            $table->decimal('basic_salary', 15, 2)->default(0);
            $table->string('employment_type', 50)->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'staff_code']);
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->foreign('head_id')->references('id')->on('staff')->nullOnDelete();
        });

        Schema::create('teacher_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('staff')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['teacher_id', 'subject_id', 'branch_id', 'academic_year_id'], 'teacher_subject_branch_year_unique');
        });

        Schema::create('class_teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('staff')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('section_id')->constrained('sections')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['class_id', 'section_id', 'academic_year_id']);
        });

        /*
        |--------------------------------------------------------------------------
        | Student Admission / Profile
        |--------------------------------------------------------------------------
        */
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('student_code');
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('gender', 20)->nullable();
            $table->date('dob')->nullable();
            $table->string('photo')->nullable();
            $table->string('blood_group', 10)->nullable();
            $table->string('nationality')->nullable();
            $table->string('religion')->nullable();
            $table->text('address')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'student_code']);
        });

        Schema::create('guardians', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->string('phone')->nullable()->index();
            $table->string('email')->nullable()->index();
            $table->string('occupation')->nullable();
            $table->text('address')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('guardian_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('guardian_id')->constrained('guardians')->cascadeOnDelete();
            $table->string('relationship', 50);
            $table->boolean('is_primary')->default(false);
            $table->boolean('can_pickup')->default(false);
            $table->timestamps();
            $table->unique(['student_id', 'guardian_id']);
        });

        Schema::create('student_admissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->foreignId('applied_grade_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->string('application_no');
            $table->date('application_date')->nullable();
            $table->date('admission_date')->nullable();
            $table->string('source')->nullable();
            $table->text('remarks')->nullable();
            $table->string('status', 50)->default('pending')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['branch_id', 'application_no']);
        });

        Schema::create('student_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections')->nullOnDelete();
            $table->string('admission_no');
            $table->string('roll_no')->nullable();
            $table->date('enrollment_date')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['student_id', 'academic_year_id']);
            $table->unique(['academic_year_id', 'branch_id', 'admission_no'], 'student_enrollment_year_branch_admission_unique');
        });

        Schema::create('student_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('document_type');
            $table->string('document_no')->nullable();
            $table->string('file_path');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->string('status', 50)->default('pending')->index();
            $table->timestamps();
        });

        Schema::create('student_health_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->text('allergies')->nullable();
            $table->text('medical_conditions')->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->string('doctor_name')->nullable();
            $table->string('doctor_phone')->nullable();
            $table->timestamps();
            $table->unique('student_id');
        });

        Schema::create('student_previous_schools', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('school_name');
            $table->string('grade')->nullable();
            $table->string('year')->nullable();
            $table->string('result')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('student_branch_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('from_branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('to_branch_id')->constrained('branches')->cascadeOnDelete();
            $table->date('transfer_date');
            $table->text('reason')->nullable();
            $table->string('status', 50)->default('pending')->index();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('student_promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('from_class_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->foreignId('to_class_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->string('result', 50)->nullable();
            $table->string('status', 50)->default('draft')->index();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | Curriculum / Lesson Planning
        |--------------------------------------------------------------------------
        */
        Schema::create('curriculums', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->string('name');
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('syllabus_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_id')->constrained('curriculums')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->string('title');
            $table->unsignedSmallInteger('sequence')->default(1);
            $table->decimal('hours', 8, 2)->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('lesson_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('staff')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections')->nullOnDelete();
            $table->date('lesson_date');
            $table->string('topic');
            $table->text('objectives')->nullable();
            $table->text('activities')->nullable();
            $table->text('remarks')->nullable();
            $table->string('status', 50)->default('draft')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        /*
        |--------------------------------------------------------------------------
        | Timetable
        |--------------------------------------------------------------------------
        */
        Schema::create('periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->string('name');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedSmallInteger('sequence')->default(1);
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('week_days', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedSmallInteger('sequence')->default(1);
            $table->boolean('is_school_day')->default(true);
            $table->timestamps();
            $table->unique('name');
        });

        Schema::create('timetables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('term_id')->nullable()->constrained('terms')->nullOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections')->nullOnDelete();
            $table->string('name')->nullable();
            $table->string('status', 50)->default('draft')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('timetable_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('timetable_id')->constrained('timetables')->cascadeOnDelete();
            $table->foreignId('day_id')->constrained('week_days')->cascadeOnDelete();
            $table->foreignId('period_id')->constrained('periods')->cascadeOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->nullOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('staff')->nullOnDelete();
            $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->string('type', 50)->default('class');
            $table->timestamps();
            $table->unique(['timetable_id', 'day_id', 'period_id']);
            $table->index(['teacher_id', 'day_id', 'period_id']);
            $table->index(['room_id', 'day_id', 'period_id']);
        });

        Schema::create('timetable_substitutions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('timetable_item_id')->constrained('timetable_items')->cascadeOnDelete();
            $table->foreignId('original_teacher_id')->nullable()->constrained('staff')->nullOnDelete();
            $table->foreignId('substitute_teacher_id')->nullable()->constrained('staff')->nullOnDelete();
            $table->date('substitution_date');
            $table->text('reason')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | Attendance
        |--------------------------------------------------------------------------
        */
        Schema::create('student_attendance_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections')->nullOnDelete();
            $table->foreignId('period_id')->nullable()->constrained('periods')->nullOnDelete();
            $table->date('attendance_date');
            $table->foreignId('taken_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 50)->default('submitted')->index();
            $table->timestamps();
            $table->unique(['branch_id', 'academic_year_id', 'class_id', 'section_id', 'period_id', 'attendance_date'], 'student_attendance_session_unique');
        });

        Schema::create('student_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('student_attendance_sessions')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('status', 50)->default('present')->index();
            $table->unsignedInteger('late_minutes')->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
            $table->unique(['session_id', 'student_id']);
        });

        Schema::create('staff_attendance_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('shift_id')->nullable()->constrained('school_shifts')->nullOnDelete();
            $table->date('attendance_date');
            $table->foreignId('taken_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 50)->default('submitted')->index();
            $table->timestamps();
            $table->unique(['branch_id', 'shift_id', 'attendance_date']);
        });

        Schema::create('staff_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('staff_attendance_sessions')->cascadeOnDelete();
            $table->foreignId('staff_id')->constrained('staff')->cascadeOnDelete();
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();
            $table->string('status', 50)->default('present')->index();
            $table->text('note')->nullable();
            $table->timestamps();
            $table->unique(['session_id', 'staff_id']);
        });

        Schema::create('attendance_correction_requests', function (Blueprint $table) {
            $table->id();
            $table->string('attendance_type', 50);
            $table->unsignedBigInteger('attendance_id');
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->text('reason');
            $table->string('requested_status', 50)->nullable();
            $table->string('status', 50)->default('pending')->index();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->index(['attendance_type', 'attendance_id']);
        });

        /*
        |--------------------------------------------------------------------------
        | Exams / Assessment / Results
        |--------------------------------------------------------------------------
        */
        Schema::create('exam_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->decimal('weight_percentage', 8, 2)->default(0);
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('term_id')->nullable()->constrained('terms')->nullOnDelete();
            $table->foreignId('exam_type_id')->nullable()->constrained('exam_types')->nullOnDelete();
            $table->string('name');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('status', 50)->default('draft')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('exam_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections')->nullOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('staff')->nullOnDelete();
            $table->decimal('max_marks', 8, 2)->default(100);
            $table->decimal('pass_marks', 8, 2)->default(50);
            $table->date('exam_date')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->timestamps();
            $table->unique(['exam_id', 'class_id', 'section_id', 'subject_id'], 'exam_subject_unique');
        });

        Schema::create('assessment_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_subject_id')->constrained('exam_subjects')->cascadeOnDelete();
            $table->string('name');
            $table->decimal('max_marks', 8, 2)->default(0);
            $table->decimal('weight_percentage', 8, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('student_marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_subject_id')->constrained('exam_subjects')->cascadeOnDelete();
            $table->foreignId('component_id')->nullable()->constrained('assessment_components')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->decimal('marks_obtained', 8, 2)->default(0);
            $table->string('grade', 20)->nullable();
            $table->text('remarks')->nullable();
            $table->foreignId('entered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['exam_subject_id', 'component_id', 'student_id'], 'student_marks_unique');
        });

        Schema::create('grade_scales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->decimal('min_score', 8, 2);
            $table->decimal('max_score', 8, 2);
            $table->string('grade', 20);
            $table->decimal('gpa', 5, 2)->nullable();
            $table->string('remark')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('report_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('term_id')->nullable()->constrained('terms')->nullOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections')->nullOnDelete();
            $table->decimal('total_marks', 10, 2)->default(0);
            $table->decimal('average', 8, 2)->default(0);
            $table->unsignedInteger('rank')->nullable();
            $table->string('status', 50)->default('draft')->index();
            $table->timestamps();
            $table->unique(['student_id', 'academic_year_id', 'term_id'], 'report_card_student_year_term_unique');
        });

        Schema::create('report_card_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_card_id')->constrained('report_cards')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->decimal('marks', 8, 2)->default(0);
            $table->string('grade', 20)->nullable();
            $table->text('remark')->nullable();
            $table->timestamps();
            $table->unique(['report_card_id', 'subject_id']);
        });

        Schema::create('exam_publish_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->string('status', 50)->default('published')->index();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | Finance / Fees / Accounting
        |--------------------------------------------------------------------------
        */
        Schema::create('fee_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('code')->nullable();
            $table->string('name');
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('fee_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->string('name');
            $table->string('status', 50)->default('draft')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('fee_structure_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fee_structure_id')->constrained('fee_structures')->cascadeOnDelete();
            $table->foreignId('fee_category_id')->constrained('fee_categories')->cascadeOnDelete();
            $table->decimal('amount', 15, 2)->default(0);
            $table->date('due_date')->nullable();
            $table->boolean('is_required')->default(true);
            $table->timestamps();
        });

        Schema::create('scholarships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->string('type', 50)->default('percentage');
            $table->decimal('value', 15, 2)->default(0);
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('student_scholarships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('scholarship_id')->constrained('scholarships')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->unique(['student_id', 'scholarship_id', 'academic_year_id'], 'student_scholarship_unique');
        });

        Schema::create('student_fee_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('fee_structure_id')->constrained('fee_structures')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('discount_id')->nullable()->constrained('scholarships')->nullOnDelete();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->unique(['student_id', 'fee_structure_id', 'academic_year_id'], 'student_fee_assignment_unique');
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('invoice_no');
            $table->date('invoice_date');
            $table->date('due_date')->nullable();
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('tax', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->decimal('balance', 15, 2)->default(0);
            $table->string('status', 50)->default('unpaid')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['branch_id', 'invoice_no']);
            $table->index(['student_id', 'invoice_date']);
        });

        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->foreignId('fee_category_id')->nullable()->constrained('fee_categories')->nullOnDelete();
            $table->string('description');
            $table->decimal('qty', 10, 2)->default(1);
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->decimal('amount', 15, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('payment_no');
            $table->date('payment_date');
            $table->string('payment_method', 50);
            $table->decimal('amount', 15, 2)->default(0);
            $table->string('reference_no')->nullable();
            $table->string('receipt_path')->nullable();
            $table->string('status', 50)->default('paid')->index();
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['branch_id', 'payment_no']);
        });

        Schema::create('payment_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->cascadeOnDelete();
            $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->decimal('amount', 15, 2)->default(0);
            $table->timestamps();
            $table->unique(['payment_id', 'invoice_id']);
        });

        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
            $table->decimal('amount', 15, 2)->default(0);
            $table->text('reason')->nullable();
            $table->string('status', 50)->default('pending')->index();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('chart_of_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('chart_of_accounts')->nullOnDelete();
            $table->string('account_code');
            $table->string('name');
            $table->string('type', 50);
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'account_code']);
        });

        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('entry_no')->unique();
            $table->date('entry_date');
            $table->text('description')->nullable();
            $table->string('source_type')->nullable();
            $table->unsignedBigInteger('source_id')->nullable();
            $table->string('status', 50)->default('posted')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['source_type', 'source_id']);
        });

        Schema::create('journal_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journal_entry_id')->constrained('journal_entries')->cascadeOnDelete();
            $table->foreignId('account_id')->constrained('chart_of_accounts')->cascadeOnDelete();
            $table->decimal('debit', 15, 2)->default(0);
            $table->decimal('credit', 15, 2)->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('expense_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('expense_categories')->nullOnDelete();
            $table->string('expense_no')->nullable();
            $table->decimal('amount', 15, 2)->default(0);
            $table->date('expense_date');
            $table->string('payment_method', 50)->nullable();
            $table->string('receipt_path')->nullable();
            $table->text('note')->nullable();
            $table->string('status', 50)->default('approved')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        /*
        |--------------------------------------------------------------------------
        | HR / Payroll Detail
        |--------------------------------------------------------------------------
        */
        Schema::create('staff_contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->cascadeOnDelete();
            $table->foreignId('designation_id')->nullable()->constrained('designations')->nullOnDelete();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->decimal('salary', 15, 2)->default(0);
            $table->string('contract_type', 50)->nullable();
            $table->string('file_path')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('staff_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->cascadeOnDelete();
            $table->string('document_type');
            $table->string('file_path');
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->decimal('days_allowed', 8, 2)->default(0);
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->cascadeOnDelete();
            $table->foreignId('leave_type_id')->constrained('leave_types')->cascadeOnDelete();
            $table->date('from_date');
            $table->date('to_date');
            $table->decimal('total_days', 8, 2)->default(0);
            $table->text('reason')->nullable();
            $table->string('status', 50)->default('pending')->index();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('payroll_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status', 50)->default('draft')->index();
            $table->timestamps();
            $table->unique(['branch_id', 'month', 'year']);
        });

        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->cascadeOnDelete();
            $table->foreignId('payroll_period_id')->constrained('payroll_periods')->cascadeOnDelete();
            $table->decimal('basic_salary', 15, 2)->default(0);
            $table->decimal('gross_salary', 15, 2)->default(0);
            $table->decimal('deduction', 15, 2)->default(0);
            $table->decimal('net_salary', 15, 2)->default(0);
            $table->string('payment_method', 50)->nullable();
            $table->date('payment_date')->nullable();
            $table->string('status', 50)->default('draft')->index();
            $table->timestamps();
            $table->unique(['staff_id', 'payroll_period_id']);
        });

        Schema::create('payroll_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_id')->constrained('payrolls')->cascadeOnDelete();
            $table->string('type', 50);
            $table->string('name');
            $table->decimal('amount', 15, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('staff_performance_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->cascadeOnDelete();
            $table->string('review_period');
            $table->decimal('score', 8, 2)->default(0);
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('staff_branch_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->cascadeOnDelete();
            $table->foreignId('from_branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('to_branch_id')->constrained('branches')->cascadeOnDelete();
            $table->date('transfer_date');
            $table->text('reason')->nullable();
            $table->string('status', 50)->default('pending')->index();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | Behavior / Discipline / Counseling
        |--------------------------------------------------------------------------
        */
        Schema::create('behavior_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->string('severity', 50)->default('low');
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('student_behavior_incidents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('behavior_categories')->nullOnDelete();
            $table->date('incident_date');
            $table->text('description');
            $table->foreignId('reported_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 50)->default('open')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('disciplinary_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incident_id')->constrained('student_behavior_incidents')->cascadeOnDelete();
            $table->string('action_type');
            $table->text('description')->nullable();
            $table->date('action_date')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('counseling_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('counselor_id')->nullable()->constrained('staff')->nullOnDelete();
            $table->dateTime('session_date');
            $table->longText('notes')->nullable();
            $table->date('follow_up_date')->nullable();
            $table->string('status', 50)->default('completed')->index();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | LMS / Homework / Online Class
        |--------------------------------------------------------------------------
        */
        Schema::create('learning_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('staff')->nullOnDelete();
            $table->foreignId('class_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections')->nullOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('file_path')->nullable();
            $table->string('url')->nullable();
            $table->string('status', 50)->default('published')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('homeworks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('staff')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections')->nullOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->nullOnDelete();
            $table->string('title');
            $table->longText('description')->nullable();
            $table->dateTime('due_date')->nullable();
            $table->string('attachment')->nullable();
            $table->string('status', 50)->default('published')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('homework_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('homework_id')->constrained('homeworks')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->string('file_path')->nullable();
            $table->longText('answer_text')->nullable();
            $table->decimal('marks', 8, 2)->nullable();
            $table->text('feedback')->nullable();
            $table->string('status', 50)->default('submitted')->index();
            $table->timestamps();
            $table->unique(['homework_id', 'student_id']);
        });

        Schema::create('online_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('staff')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections')->nullOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->nullOnDelete();
            $table->string('title');
            $table->string('meeting_url')->nullable();
            $table->dateTime('start_time');
            $table->dateTime('end_time')->nullable();
            $table->string('status', 50)->default('scheduled')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('online_class_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('online_class_id')->constrained('online_classes')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->timestamp('joined_at')->nullable();
            $table->timestamp('left_at')->nullable();
            $table->string('status', 50)->default('present')->index();
            $table->timestamps();
            $table->unique(['online_class_id', 'student_id']);
        });

        /*
        |--------------------------------------------------------------------------
        | Library
        |--------------------------------------------------------------------------
        */
        Schema::create('library_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('library_categories')->nullOnDelete();
            $table->string('isbn')->nullable()->index();
            $table->string('title');
            $table->string('author')->nullable();
            $table->string('publisher')->nullable();
            $table->string('edition')->nullable();
            $table->unsignedSmallInteger('published_year')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('book_copies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->string('barcode');
            $table->string('shelf_no')->nullable();
            $table->string('condition', 50)->default('good');
            $table->string('status', 50)->default('available')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['branch_id', 'barcode']);
        });

        Schema::create('library_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->string('member_type', 50);
            $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->foreignId('staff_id')->nullable()->constrained('staff')->nullOnDelete();
            $table->string('membership_no');
            $table->date('joined_date')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['branch_id', 'membership_no']);
        });

        Schema::create('book_loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_copy_id')->constrained('book_copies')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('library_members')->cascadeOnDelete();
            $table->dateTime('issued_at');
            $table->dateTime('due_at');
            $table->dateTime('returned_at')->nullable();
            $table->string('status', 50)->default('issued')->index();
            $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('returned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('library_fines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_loan_id')->constrained('book_loans')->cascadeOnDelete();
            $table->decimal('amount', 15, 2)->default(0);
            $table->string('reason')->nullable();
            $table->string('paid_status', 50)->default('unpaid')->index();
            $table->date('paid_date')->nullable();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | Transport
        |--------------------------------------------------------------------------
        */
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->string('vehicle_no');
            $table->string('type')->nullable();
            $table->unsignedInteger('capacity')->default(0);
            $table->string('insurance_no')->nullable();
            $table->date('insurance_expiry')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['branch_id', 'vehicle_no']);
        });

        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('staff_id')->nullable()->constrained('staff')->nullOnDelete();
            $table->string('name')->nullable();
            $table->string('phone')->nullable();
            $table->string('license_no')->nullable();
            $table->date('license_expiry')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('transport_routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->string('route_code');
            $table->string('name');
            $table->string('start_point')->nullable();
            $table->string('end_point')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['branch_id', 'route_code']);
        });

        Schema::create('route_stops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->constrained('transport_routes')->cascadeOnDelete();
            $table->string('stop_name');
            $table->unsignedSmallInteger('sequence')->default(1);
            $table->time('pickup_time')->nullable();
            $table->time('drop_time')->nullable();
            $table->decimal('fee_amount', 15, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('vehicle_route_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->foreignId('route_id')->constrained('transport_routes')->cascadeOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained('drivers')->nullOnDelete();
            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('student_transport_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('route_id')->constrained('transport_routes')->cascadeOnDelete();
            $table->foreignId('stop_id')->nullable()->constrained('route_stops')->nullOnDelete();
            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();
            $table->decimal('fee_amount', 15, 2)->default(0);
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('transport_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('route_id')->constrained('transport_routes')->cascadeOnDelete();
            $table->date('attendance_date');
            $table->string('pickup_status', 50)->nullable();
            $table->string('drop_status', 50)->nullable();
            $table->timestamps();
            $table->unique(['student_id', 'route_id', 'attendance_date']);
        });

        /*
        |--------------------------------------------------------------------------
        | Hostel / Dormitory
        |--------------------------------------------------------------------------
        */
        Schema::create('hostels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('warden_id')->nullable()->constrained('staff')->nullOnDelete();
            $table->string('name');
            $table->string('type', 50)->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('hostel_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hostel_id')->constrained('hostels')->cascadeOnDelete();
            $table->string('room_no');
            $table->unsignedInteger('capacity')->default(0);
            $table->string('floor')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['hostel_id', 'room_no']);
        });

        Schema::create('hostel_beds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hostel_room_id')->constrained('hostel_rooms')->cascadeOnDelete();
            $table->string('bed_no');
            $table->string('status', 50)->default('available')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['hostel_room_id', 'bed_no']);
        });

        Schema::create('hostel_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('hostel_id')->constrained('hostels')->cascadeOnDelete();
            $table->foreignId('room_id')->constrained('hostel_rooms')->cascadeOnDelete();
            $table->foreignId('bed_id')->constrained('hostel_beds')->cascadeOnDelete();
            $table->date('from_date');
            $table->date('to_date')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('hostel_fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hostel_id')->constrained('hostels')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();
            $table->string('room_type')->nullable();
            $table->decimal('amount', 15, 2)->default(0);
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('hostel_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('hostel_id')->constrained('hostels')->cascadeOnDelete();
            $table->date('attendance_date');
            $table->string('status', 50)->default('present')->index();
            $table->foreignId('taken_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['student_id', 'hostel_id', 'attendance_date']);
        });

        /*
        |--------------------------------------------------------------------------
        | Inventory / Procurement / Assets
        |--------------------------------------------------------------------------
        */
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('supplier_code')->nullable();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('tax_no')->nullable();
            $table->decimal('opening_balance', 15, 2)->default(0);
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('item_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('item_categories')->nullOnDelete();
            $table->string('item_code');
            $table->string('name');
            $table->string('unit', 50)->default('unit');
            $table->decimal('min_stock', 15, 2)->default(0);
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'item_code']);
        });

        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->string('name');
            $table->string('location')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('stock_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->string('batch_no')->nullable();
            $table->decimal('qty', 15, 2)->default(0);
            $table->decimal('cost_price', 15, 2)->default(0);
            $table->date('expiry_date')->nullable();
            $table->timestamps();
            $table->index(['warehouse_id', 'item_id']);
        });

        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->string('movement_type', 50);
            $table->decimal('qty', 15, 2)->default(0);
            $table->string('source_type')->nullable();
            $table->unsignedBigInteger('source_id')->nullable();
            $table->dateTime('movement_date');
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['source_type', 'source_id']);
        });

        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->string('po_no');
            $table->date('order_date');
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('tax', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);
            $table->string('status', 50)->default('draft')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['branch_id', 'po_no']);
        });

        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained('purchase_orders')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->decimal('qty', 15, 2)->default(0);
            $table->decimal('unit_cost', 15, 2)->default(0);
            $table->decimal('amount', 15, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('goods_received_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->nullable()->constrained('purchase_orders')->nullOnDelete();
            $table->string('grn_no')->unique();
            $table->date('received_date');
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 50)->default('received')->index();
            $table->timestamps();
        });

        Schema::create('goods_received_note_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grn_id')->constrained('goods_received_notes')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->string('batch_no')->nullable();
            $table->decimal('qty_received', 15, 2)->default(0);
            $table->date('expiry_date')->nullable();
            $table->timestamps();
        });

        Schema::create('asset_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->decimal('depreciation_rate', 8, 2)->default(0);
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('asset_categories')->nullOnDelete();
            $table->string('asset_code');
            $table->string('name');
            $table->date('purchase_date')->nullable();
            $table->decimal('cost', 15, 2)->default(0);
            $table->string('location')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['branch_id', 'asset_code']);
        });

        Schema::create('asset_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->string('assigned_to_type');
            $table->unsignedBigInteger('assigned_to_id');
            $table->date('assigned_date');
            $table->date('return_date')->nullable();
            $table->string('status', 50)->default('assigned')->index();
            $table->timestamps();
            $table->index(['assigned_to_type', 'assigned_to_id']);
        });

        /*
        |--------------------------------------------------------------------------
        | Communication / Notification / Support
        |--------------------------------------------------------------------------
        */
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('title');
            $table->longText('message');
            $table->string('audience_type', 50)->default('all');
            $table->timestamp('publish_at')->nullable();
            $table->string('status', 50)->default('draft')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('announcement_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('announcement_id')->constrained('announcements')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('student_id')->nullable()->constrained('students')->cascadeOnDelete();
            $table->foreignId('guardian_id')->nullable()->constrained('guardians')->cascadeOnDelete();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('message_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('template_key');
            $table->string('title');
            $table->longText('body');
            $table->string('channel', 50)->default('email');
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->unique(['company_id', 'template_key', 'channel']);
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('title');
            $table->longText('message');
            $table->string('channel', 50)->default('system');
            $table->string('source_type')->nullable();
            $table->unsignedBigInteger('source_id')->nullable();
            $table->timestamps();
            $table->index(['source_type', 'source_id']);
        });

        Schema::create('notification_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notification_id')->constrained('notifications')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->string('status', 50)->default('pending')->index();
            $table->timestamps();
        });

        Schema::create('parent_meetings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('staff')->nullOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('guardian_id')->nullable()->constrained('guardians')->nullOnDelete();
            $table->dateTime('meeting_date');
            $table->string('meeting_type', 50)->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 50)->default('scheduled')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('category')->nullable();
            $table->string('subject');
            $table->string('priority', 50)->default('medium');
            $table->string('status', 50)->default('open')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('support_ticket_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('support_tickets')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->longText('message');
            $table->string('attachment')->nullable();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | ISO 9001:2015 QMS Support
        |--------------------------------------------------------------------------
        */
        Schema::create('qms_processes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('process_code');
            $table->string('name');
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('objective')->nullable();
            $table->text('scope')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'process_code']);
        });

        Schema::create('qms_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('process_id')->nullable()->constrained('qms_processes')->nullOnDelete();
            $table->string('document_code');
            $table->string('title');
            $table->string('document_type', 50)->default('procedure');
            $table->string('current_version')->nullable();
            $table->string('status', 50)->default('draft')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'document_code']);
        });

        Schema::create('qms_document_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('qms_documents')->cascadeOnDelete();
            $table->string('version_no');
            $table->string('file_path')->nullable();
            $table->text('change_summary')->nullable();
            $table->foreignId('prepared_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('effective_date')->nullable();
            $table->string('status', 50)->default('draft')->index();
            $table->timestamps();
            $table->unique(['document_id', 'version_no']);
        });

        Schema::create('qms_document_acknowledgements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_version_id')->constrained('qms_document_versions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('acknowledged_at')->nullable();
            $table->timestamps();
            $table->unique(['document_version_id', 'user_id'], 'qms_doc_ack_unique');
        });

        Schema::create('qms_risks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('process_id')->constrained('qms_processes')->cascadeOnDelete();
            $table->string('risk_code');
            $table->longText('description');
            $table->unsignedTinyInteger('likelihood')->default(1);
            $table->unsignedTinyInteger('impact')->default(1);
            $table->unsignedSmallInteger('risk_score')->default(1);
            $table->longText('mitigation_plan')->nullable();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 50)->default('open')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('qms_opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('process_id')->constrained('qms_processes')->cascadeOnDelete();
            $table->longText('description');
            $table->text('expected_benefit')->nullable();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 50)->default('open')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('qms_nonconformities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('process_id')->nullable()->constrained('qms_processes')->nullOnDelete();
            $table->string('nc_no');
            $table->longText('description');
            $table->string('severity', 50)->default('minor');
            $table->date('detected_date');
            $table->foreignId('detected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 50)->default('open')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['branch_id', 'nc_no']);
        });

        Schema::create('qms_corrective_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nonconformity_id')->constrained('qms_nonconformities')->cascadeOnDelete();
            $table->longText('root_cause')->nullable();
            $table->longText('action_plan')->nullable();
            $table->foreignId('responsible_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('due_date')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->string('effectiveness_status', 50)->nullable();
            $table->string('status', 50)->default('open')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('qms_internal_audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('audit_no');
            $table->date('audit_date');
            $table->text('scope')->nullable();
            $table->foreignId('lead_auditor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 50)->default('planned')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'audit_no']);
        });

        Schema::create('qms_audit_findings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('audit_id')->constrained('qms_internal_audits')->cascadeOnDelete();
            $table->foreignId('process_id')->nullable()->constrained('qms_processes')->nullOnDelete();
            $table->string('finding_type', 50);
            $table->longText('description');
            $table->string('severity', 50)->nullable();
            $table->longText('evidence')->nullable();
            $table->string('status', 50)->default('open')->index();
            $table->timestamps();
        });

        Schema::create('qms_kpis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('process_id')->constrained('qms_processes')->cascadeOnDelete();
            $table->string('kpi_code');
            $table->string('name');
            $table->decimal('target_value', 15, 2)->default(0);
            $table->string('unit', 50)->nullable();
            $table->string('frequency', 50)->default('monthly');
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('qms_kpi_measurements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kpi_id')->constrained('qms_kpis')->cascadeOnDelete();
            $table->date('period_start');
            $table->date('period_end');
            $table->decimal('actual_value', 15, 2)->default(0);
            $table->decimal('variance', 15, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->foreignId('measured_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('qms_customer_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->foreignId('guardian_id')->nullable()->constrained('guardians')->nullOnDelete();
            $table->unsignedTinyInteger('rating')->nullable();
            $table->string('category')->nullable();
            $table->longText('comment')->nullable();
            $table->string('status', 50)->default('new')->index();
            $table->timestamps();
        });

        Schema::create('qms_change_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('request_no');
            $table->string('module');
            $table->longText('description');
            $table->longText('impact_analysis')->nullable();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 50)->default('pending')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'request_no']);
        });

        Schema::create('approval_workflows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('module');
            $table->string('name');
            $table->decimal('min_amount', 15, 2)->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('approval_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workflow_id')->constrained('approval_workflows')->cascadeOnDelete();
            $table->unsignedSmallInteger('step_no');
            $table->foreignId('role_id')->nullable()->constrained('roles')->nullOnDelete();
            $table->boolean('is_required')->default(true);
            $table->timestamps();
            $table->unique(['workflow_id', 'step_no']);
        });

        Schema::create('approval_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workflow_id')->nullable()->constrained('approval_workflows')->nullOnDelete();
            $table->string('source_type');
            $table->unsignedBigInteger('source_id');
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 50)->default('pending')->index();
            $table->timestamps();
            $table->index(['source_type', 'source_id']);
        });

        Schema::create('approval_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('approval_request_id')->constrained('approval_requests')->cascadeOnDelete();
            $table->unsignedSmallInteger('step_no');
            $table->foreignId('approver_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 50);
            $table->text('remarks')->nullable();
            $table->timestamp('action_at')->nullable();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | Reporting / Dashboard / Exports
        |--------------------------------------------------------------------------
        */
        Schema::create('report_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->string('name');
            $table->string('code')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('report_definitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('report_categories')->cascadeOnDelete();
            $table->string('report_code')->unique();
            $table->string('name');
            $table->string('module');
            $table->text('description')->nullable();
            $table->string('query_type', 50)->default('query_builder');
            $table->string('view_path')->nullable();
            $table->boolean('allow_export_pdf')->default(true);
            $table->boolean('allow_export_excel')->default(true);
            $table->boolean('allow_export_csv')->default(true);
            $table->string('status', 50)->default('active')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('report_filters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('report_definitions')->cascadeOnDelete();
            $table->string('filter_key');
            $table->string('label');
            $table->string('input_type', 50)->default('text');
            $table->string('default_value')->nullable();
            $table->boolean('is_required')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->json('options_json')->nullable();
            $table->timestamps();
        });

        Schema::create('report_columns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('report_definitions')->cascadeOnDelete();
            $table->string('column_key');
            $table->string('label');
            $table->string('data_type', 50)->default('string');
            $table->boolean('is_visible')->default(true);
            $table->boolean('is_sortable')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('report_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('report_definitions')->cascadeOnDelete();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('run_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('filters_json')->nullable();
            $table->unsignedInteger('total_rows')->default(0);
            $table->timestamp('run_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
            $table->index(['company_id', 'branch_id']);
            $table->index(['report_id', 'run_at']);
        });

        Schema::create('report_exports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_run_id')->constrained('report_runs')->cascadeOnDelete();
            $table->string('export_type', 50);
            $table->string('file_path')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('status', 50)->default('completed')->index();
            $table->timestamp('downloaded_at')->nullable();
            $table->timestamps();
        });

        Schema::create('scheduled_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('report_definitions')->cascadeOnDelete();
            $table->string('frequency', 50)->default('monthly');
            $table->string('send_to_email')->nullable();
            $table->json('send_to_roles')->nullable();
            $table->json('filters_json')->nullable();
            $table->timestamp('next_run_at')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('dashboard_widgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('widget_key');
            $table->string('title');
            $table->string('module')->nullable();
            $table->json('config_json')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('saved_report_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('report_id')->constrained('report_definitions')->cascadeOnDelete();
            $table->string('name');
            $table->json('filters_json')->nullable();
            $table->json('columns_json')->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        Schema::create('daily_branch_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->date('summary_date');
            $table->unsignedInteger('total_students')->default(0);
            $table->unsignedInteger('present_students')->default(0);
            $table->unsignedInteger('absent_students')->default(0);
            $table->decimal('fee_collected', 15, 2)->default(0);
            $table->decimal('outstanding_fee', 15, 2)->default(0);
            $table->decimal('expenses', 15, 2)->default(0);
            $table->unsignedInteger('new_admissions')->default(0);
            $table->unsignedInteger('open_corrective_actions')->default(0);
            $table->timestamps();
            $table->unique(['branch_id', 'summary_date']);
        });

        Schema::create('monthly_branch_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');
            $table->unsignedInteger('total_students')->default(0);
            $table->decimal('attendance_rate', 8, 2)->default(0);
            $table->decimal('fee_collected', 15, 2)->default(0);
            $table->decimal('outstanding_fee', 15, 2)->default(0);
            $table->decimal('expenses', 15, 2)->default(0);
            $table->decimal('exam_pass_rate', 8, 2)->default(0);
            $table->timestamps();
            $table->unique(['branch_id', 'month', 'year']);
        });

        Schema::create('student_attendance_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();
            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');
            $table->unsignedInteger('present_days')->default(0);
            $table->unsignedInteger('absent_days')->default(0);
            $table->unsignedInteger('late_days')->default(0);
            $table->decimal('attendance_rate', 8, 2)->default(0);
            $table->timestamps();
            $table->unique(['student_id', 'month', 'year']);
        });

        Schema::create('fee_collection_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->date('summary_date');
            $table->string('payment_method', 50)->nullable();
            $table->decimal('amount', 15, 2)->default(0);
            $table->unsignedInteger('payment_count')->default(0);
            $table->timestamps();
            $table->index(['branch_id', 'summary_date']);
        });

        Schema::create('exam_performance_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('class_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections')->nullOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->nullOnDelete();
            $table->decimal('average_marks', 8, 2)->default(0);
            $table->decimal('pass_rate', 8, 2)->default(0);
            $table->unsignedInteger('total_students')->default(0);
            $table->timestamps();
        });

        Schema::create('staff_attendance_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->cascadeOnDelete();
            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');
            $table->unsignedInteger('present_days')->default(0);
            $table->unsignedInteger('absent_days')->default(0);
            $table->unsignedInteger('late_days')->default(0);
            $table->decimal('attendance_rate', 8, 2)->default(0);
            $table->timestamps();
            $table->unique(['staff_id', 'month', 'year']);
        });

        Schema::create('qms_kpi_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kpi_id')->constrained('qms_kpis')->cascadeOnDelete();
            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');
            $table->decimal('target_value', 15, 2)->default(0);
            $table->decimal('actual_value', 15, 2)->default(0);
            $table->decimal('variance', 15, 2)->default(0);
            $table->string('status', 50)->nullable();
            $table->timestamps();
            $table->unique(['kpi_id', 'month', 'year']);
        });

        /*
        |--------------------------------------------------------------------------
        | Audit / Security / Settings
        |--------------------------------------------------------------------------
        */
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('module')->nullable();
            $table->string('action');
            $table->nullableMorphs('auditable');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
            $table->index(['company_id', 'branch_id']);
            $table->index(['module', 'action']);
        });

        Schema::create('data_access_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('module');
            $table->string('record_type');
            $table->unsignedBigInteger('record_id');
            $table->text('access_reason')->nullable();
            $table->timestamp('accessed_at')->useCurrent();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->index(['record_type', 'record_id']);
        });

        Schema::create('system_error_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('level', 50)->default('error');
            $table->longText('message');
            $table->json('context')->nullable();
            $table->timestamps();
        });

        Schema::create('backup_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->string('file_path')->nullable();
            $table->string('backup_type', 50)->default('database');
            $table->string('status', 50)->default('completed')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('api_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('token_name');
            $table->string('token', 80)->unique();
            $table->json('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('setting_key');
            $table->longText('setting_value')->nullable();
            $table->string('data_type', 50)->default('string');
            $table->timestamps();
            $table->unique(['company_id', 'branch_id', 'setting_key'], 'system_settings_scope_key_unique');
        });

        Schema::create('number_sequences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('module');
            $table->string('prefix')->nullable();
            $table->unsignedBigInteger('next_number')->default(1);
            $table->unsignedTinyInteger('padding')->default(5);
            $table->timestamps();
            $table->unique(['company_id', 'branch_id', 'module'], 'number_sequences_scope_module_unique');
        });

        Schema::create('print_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('template_type');
            $table->longText('html_content')->nullable();
            $table->string('paper_size', 50)->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('email_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->string('mailer')->default('smtp');
            $table->string('host')->nullable();
            $table->unsignedInteger('port')->nullable();
            $table->string('username')->nullable();
            $table->text('encrypted_password')->nullable();
            $table->string('encryption')->nullable();
            $table->string('from_address')->nullable();
            $table->string('from_name')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('sms_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->string('provider')->nullable();
            $table->text('api_key')->nullable();
            $table->string('sender_id')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('telegram_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->text('bot_token')->nullable();
            $table->string('chat_id')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('import_export_logs', function (Blueprint $table) {
            $table->id();
            $table->string('module');
            $table->string('operation', 50)->default('import');
            $table->string('file_path')->nullable();
            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('success_rows')->default(0);
            $table->unsignedInteger('failed_rows')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('errors_json')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        foreach (array_reverse([
            'password_reset_tokens',
            'cache',
            'cache_locks',
            'jobs',
            'job_batches',
            'failed_jobs',
            'companies',
            'branches',
            'users',
            'sessions',
            'branch_settings',
            'academic_years',
            'terms',
            'departments',
            'school_shifts',
            'rooms',
            'user_profiles',
            'roles',
            'permissions',
            'role_user',
            'permission_role',
            'user_branch',
            'login_histories',
            'education_levels',
            'classes',
            'sections',
            'subjects',
            'class_subjects',
            'designations',
            'staff',
            'teacher_subjects',
            'class_teachers',
            'students',
            'guardians',
            'guardian_student',
            'student_admissions',
            'student_enrollments',
            'student_documents',
            'student_health_records',
            'student_previous_schools',
            'student_branch_transfers',
            'student_promotions',
            'curriculums',
            'syllabus_units',
            'lesson_plans',
            'periods',
            'week_days',
            'timetables',
            'timetable_items',
            'timetable_substitutions',
            'student_attendance_sessions',
            'student_attendances',
            'staff_attendance_sessions',
            'staff_attendances',
            'attendance_correction_requests',
            'exam_types',
            'exams',
            'exam_subjects',
            'assessment_components',
            'student_marks',
            'grade_scales',
            'report_cards',
            'report_card_subjects',
            'exam_publish_logs',
            'fee_categories',
            'fee_structures',
            'fee_structure_items',
            'scholarships',
            'student_scholarships',
            'student_fee_assignments',
            'invoices',
            'invoice_items',
            'payments',
            'payment_allocations',
            'refunds',
            'chart_of_accounts',
            'journal_entries',
            'journal_items',
            'expense_categories',
            'expenses',
            'staff_contracts',
            'staff_documents',
            'leave_types',
            'leave_requests',
            'payroll_periods',
            'payrolls',
            'payroll_items',
            'staff_performance_reviews',
            'staff_branch_transfers',
            'behavior_categories',
            'student_behavior_incidents',
            'disciplinary_actions',
            'counseling_sessions',
            'learning_materials',
            'homeworks',
            'homework_submissions',
            'online_classes',
            'online_class_attendances',
            'library_categories',
            'books',
            'book_copies',
            'library_members',
            'book_loans',
            'library_fines',
            'vehicles',
            'drivers',
            'transport_routes',
            'route_stops',
            'vehicle_route_assignments',
            'student_transport_assignments',
            'transport_attendances',
            'hostels',
            'hostel_rooms',
            'hostel_beds',
            'hostel_allocations',
            'hostel_fees',
            'hostel_attendances',
            'suppliers',
            'item_categories',
            'items',
            'warehouses',
            'stock_batches',
            'stock_movements',
            'purchase_orders',
            'purchase_order_items',
            'goods_received_notes',
            'goods_received_note_items',
            'asset_categories',
            'assets',
            'asset_assignments',
            'announcements',
            'announcement_recipients',
            'message_templates',
            'notifications',
            'notification_recipients',
            'parent_meetings',
            'support_tickets',
            'support_ticket_replies',
            'qms_processes',
            'qms_documents',
            'qms_document_versions',
            'qms_document_acknowledgements',
            'qms_risks',
            'qms_opportunities',
            'qms_nonconformities',
            'qms_corrective_actions',
            'qms_internal_audits',
            'qms_audit_findings',
            'qms_kpis',
            'qms_kpi_measurements',
            'qms_customer_feedback',
            'qms_change_requests',
            'approval_workflows',
            'approval_steps',
            'approval_requests',
            'approval_actions',
            'report_categories',
            'report_definitions',
            'report_filters',
            'report_columns',
            'report_runs',
            'report_exports',
            'scheduled_reports',
            'dashboard_widgets',
            'saved_report_views',
            'daily_branch_summaries',
            'monthly_branch_summaries',
            'student_attendance_summaries',
            'fee_collection_summaries',
            'exam_performance_summaries',
            'staff_attendance_summaries',
            'qms_kpi_summaries',
            'audit_logs',
            'data_access_logs',
            'system_error_logs',
            'backup_logs',
            'api_tokens',
            'system_settings',
            'number_sequences',
            'print_templates',
            'email_settings',
            'sms_settings',
            'telegram_settings',
            'import_export_logs',
        ]) as $table) {
            Schema::dropIfExists($table);
        }

        Schema::enableForeignKeyConstraints();
    }
};
