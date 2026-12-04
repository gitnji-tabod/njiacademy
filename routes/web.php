<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Manager\ManagerAcademicController;
use App\Http\Controllers\Manager\ManagerContentController;
use App\Http\Controllers\Manager\ManagerDashboardController;
use App\Http\Controllers\Manager\ManagerProductController;
use App\Http\Controllers\StudentPortalController;
use App\Http\Controllers\SuperAdmin\InstitutionApplicationController;
use App\Http\Controllers\SuperAdmin\SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\SuperAdminInstitutionController;
use App\Http\Controllers\SuperAdmin\SuperAdminRoleController;
use App\Http\Controllers\SuperAdmin\SuperAdminUserController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::redirect('/pages', '/login');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:login');

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:5,1');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->prefix('student')->name('student.')->group(function (): void {
    Route::get('/', StudentPortalController::class)
        ->defaults('screen', 'dashboard')
        ->name('dashboard');

    Route::get('/{screen}', StudentPortalController::class)
        ->whereIn('screen', [
            'learning',
            'catalogue',
            'course',
            'lesson',
            'quiz',
            'exams',
            'exam',
            'results',
            'progress',
            'resources',
            'payments',
            'profile',
            'onboarding',
        ])
        ->name('screen');
});

Route::middleware(['auth', 'can:super-admin-dashboard'])
    ->prefix('super-admin')
    ->name('super-admin.')
    ->group(function (): void {
        Route::get('/', SuperAdminDashboardController::class)->name('dashboard');
        Route::get('/users', [SuperAdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [SuperAdminUserController::class, 'show'])->name('users.show');
        Route::get('/roles', [SuperAdminRoleController::class, 'index'])->name('roles.index');

        Route::middleware('can:institutions.view')->group(function (): void {
            Route::get('/institutions', [SuperAdminInstitutionController::class, 'index'])->name('institutions.index');
            Route::get('/institutions/{institution}', [SuperAdminInstitutionController::class, 'show'])->name('institutions.show');
        });

        Route::middleware('can:institutions.review')->group(function (): void {
            Route::get('/institution-applications', [InstitutionApplicationController::class, 'index'])
                ->name('applications.index');
            Route::get('/institution-applications/{application}', [InstitutionApplicationController::class, 'show'])
                ->name('applications.show');
            Route::post('/institution-applications/{application}/approve', [InstitutionApplicationController::class, 'approve'])
                ->name('applications.approve');
        });
    });

Route::middleware(['auth', 'can:manager-dashboard'])
    ->prefix('manager')
    ->name('manager.')
    ->group(function (): void {
        Route::get('/', ManagerDashboardController::class)->name('dashboard');
        Route::get('/profile', [ManagerDashboardController::class, 'profile'])->name('profile');

        Route::middleware('can:academics.manage')->group(function (): void {
            Route::get('/academics', [ManagerAcademicController::class, 'index'])->name('academics.index');
            Route::post('/departments', [ManagerAcademicController::class, 'storeDepartment'])->name('departments.store');
            Route::put('/departments/{department}', [ManagerAcademicController::class, 'updateDepartment'])->name('departments.update');
            Route::post('/programmes', [ManagerAcademicController::class, 'storeProgramme'])->name('programmes.store');
            Route::put('/programmes/{programme}', [ManagerAcademicController::class, 'updateProgramme'])->name('programmes.update');
            Route::post('/specialties', [ManagerAcademicController::class, 'storeSpecialty'])->name('specialties.store');
            Route::put('/specialties/{specialty}', [ManagerAcademicController::class, 'updateSpecialty'])->name('specialties.update');
            Route::put('/levels/{level}', [ManagerAcademicController::class, 'updateLevel'])->name('levels.update');
            Route::post('/academic-years', [ManagerAcademicController::class, 'storeAcademicYear'])->name('academic-years.store');
            Route::put('/academic-years/{academicYear}', [ManagerAcademicController::class, 'updateAcademicYear'])->name('academic-years.update');
            Route::post('/academic-years/{academicYear}/semesters', [ManagerAcademicController::class, 'storeSemester'])->name('semesters.store');
            Route::put('/semesters/{semester}', [ManagerAcademicController::class, 'updateSemester'])->name('semesters.update');
            Route::post('/courses', [ManagerAcademicController::class, 'storeCourse'])->name('courses.store');
            Route::put('/courses/{course}', [ManagerAcademicController::class, 'updateCourse'])->name('courses.update');
            Route::post('/courses/{course}/curriculum', [ManagerAcademicController::class, 'storeCourseMapping'])->name('courses.curriculum.store');
            Route::patch('/courses/{course}/archive', [ManagerAcademicController::class, 'archiveCourse'])->name('courses.archive');
            Route::post('/courses/{course}/modules', [ManagerAcademicController::class, 'storeModule'])->name('modules.store');
            Route::put('/modules/{module}', [ManagerAcademicController::class, 'updateModule'])->name('modules.update');
            Route::patch('/modules/{module}/position', [ManagerAcademicController::class, 'moveModule'])->name('modules.position');
        });

        Route::middleware('can:content.manage')->group(function (): void {
            Route::get('/content', [ManagerContentController::class, 'index'])->name('content.index');
            Route::post('/lessons', [ManagerContentController::class, 'storeLesson'])->name('lessons.store');
            Route::put('/lessons/{lesson}', [ManagerContentController::class, 'updateLesson'])->name('lessons.update');
            Route::post('/lessons/{lesson}/versions', [ManagerContentController::class, 'storeLessonVersion'])->name('lessons.versions.store');
            Route::post('/lesson-versions/{version}/submit-review', [ManagerContentController::class, 'submitVersionForReview'])->name('content.submit-review');
            Route::post('/lessons/{lesson}/resources', [ManagerContentController::class, 'storeResource'])->name('resources.store');
            Route::put('/resources/{resource}', [ManagerContentController::class, 'updateResource'])->name('resources.update');
            Route::delete('/resources/{resource}', [ManagerContentController::class, 'destroyResource'])->name('resources.destroy');
            Route::get('/resources/{resource}/download', [ManagerContentController::class, 'downloadResource'])->name('resources.download');
            Route::post('/lessons/{lesson}/links', [ManagerContentController::class, 'storeLessonLink'])->name('links.store');
            Route::put('/lesson-links/{link}', [ManagerContentController::class, 'updateLessonLink'])->name('links.update');
            Route::delete('/lesson-links/{link}', [ManagerContentController::class, 'destroyLessonLink'])->name('links.destroy');
            Route::post('/lessons/{lesson}/quizzes', [ManagerContentController::class, 'storeQuiz'])->name('quizzes.store');
            Route::put('/quizzes/{quiz}', [ManagerContentController::class, 'updateQuiz'])->name('quizzes.update');
            Route::patch('/quizzes/{quiz}/status', [ManagerContentController::class, 'updateQuizStatus'])->name('quizzes.status');
            Route::post('/quizzes/{quiz}/questions', [ManagerContentController::class, 'storeQuestion'])->name('questions.store');
            Route::put('/questions/{question}', [ManagerContentController::class, 'updateQuestion'])->name('questions.update');
            Route::patch('/questions/{question}/position', [ManagerContentController::class, 'moveQuestion'])->name('questions.position');
            Route::delete('/questions/{question}', [ManagerContentController::class, 'destroyQuestion'])->name('questions.destroy');
        });

        Route::middleware('can:content.review')->group(function (): void {
            Route::post('/lesson-versions/{version}/review', [ManagerContentController::class, 'reviewVersion'])
                ->name('content.review');
        });

        Route::middleware('can:content.publish')->group(function (): void {
            Route::patch('/courses/{course}/publish', [ManagerAcademicController::class, 'publishCourse'])
                ->name('courses.publish');
            Route::post('/lesson-versions/{version}/publish', [ManagerContentController::class, 'publishVersion'])
                ->name('content.publish');
            Route::delete('/lesson-versions/{version}/publication', [ManagerContentController::class, 'unpublishVersion'])
                ->name('content.unpublish');
        });

        Route::middleware('can:products.manage')->group(function (): void {
            Route::get('/products', [ManagerProductController::class, 'index'])->name('products.index');
            Route::post('/products/packages', [ManagerProductController::class, 'storePackage'])->name('packages.store');
            Route::put('/products/packages/{package}', [ManagerProductController::class, 'updatePackage'])->name('packages.update');
            Route::patch('/products/packages/{package}/status', [ManagerProductController::class, 'updatePackageStatus'])->name('packages.status');
            Route::put('/products/packages/{package}/price', [ManagerProductController::class, 'updatePrice'])->name('packages.price');
        });
    });
