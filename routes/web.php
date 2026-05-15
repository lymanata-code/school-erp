<?php

use App\Http\Controllers\Admin\BranchSwitcherController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\LocaleController;
use App\Livewire\Admin\AcademicYears\AcademicYearManager;
use App\Livewire\Admin\Branches\BranchManager;
use App\Livewire\Admin\Classes\ClassManager;
use App\Livewire\Admin\Companies\CompanyManager;
use App\Livewire\Admin\Departments\DepartmentManager;
use App\Livewire\Admin\Designations\DesignationManager;
use App\Livewire\Admin\EducationLevels\EducationLevelManager;
use App\Livewire\Admin\Guardians\GuardianManager;
use App\Livewire\Admin\Permissions\PermissionManager;
use App\Livewire\Admin\Roles\RoleManager;
use App\Livewire\Admin\Rooms\RoomManager;
use App\Livewire\Admin\SchoolShifts\SchoolShiftManager;
use App\Livewire\Admin\Sections\SectionManager;
use App\Livewire\Admin\Staff\StaffManager;
use App\Livewire\Admin\Students\StudentManager;
use App\Livewire\Admin\Subjects\SubjectManager;
use App\Livewire\Admin\Terms\TermManager;
use App\Livewire\Admin\Users\UserManager;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('admin.dashboard'));

// Locale switch (no refresh) + dictionary endpoint
Route::post('/locale/switch/{lang}', [LocaleController::class, 'switch'])->name('locale.switch');
Route::get('/locale/dictionary', [LocaleController::class, 'dictionary'])->name('locale.dictionary');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/branch/switch', BranchSwitcherController::class)->name('branch.switch');

    Route::get('/companies', CompanyManager::class)->name('companies.index');
    Route::get('/branches', BranchManager::class)->name('branches.index');
    Route::get('/users', UserManager::class)->name('users.index');
    Route::get('/roles', RoleManager::class)->name('roles.index');
    Route::get('/permissions', PermissionManager::class)->name('permissions.index');

    Route::get('/academic-years', AcademicYearManager::class)->name('academic-years.index');
    Route::get('/terms', TermManager::class)->name('terms.index');
    Route::get('/departments', DepartmentManager::class)->name('departments.index');
    Route::get('/rooms', RoomManager::class)->name('rooms.index');
    Route::get('/school-shifts', SchoolShiftManager::class)->name('school-shifts.index');
    Route::get('/education-levels', EducationLevelManager::class)->name('education-levels.index');
    Route::get('/classes', ClassManager::class)->name('classes.index');
    Route::get('/sections', SectionManager::class)->name('sections.index');
    Route::get('/subjects', SubjectManager::class)->name('subjects.index');

    Route::get('/designations', DesignationManager::class)->name('designations.index');
    Route::get('/staff', StaffManager::class)->name('staff.index');
    Route::get('/students', StudentManager::class)->name('students.index');
    Route::get('/guardians', GuardianManager::class)->name('guardians.index');
});
