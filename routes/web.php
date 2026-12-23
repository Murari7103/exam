<?php

use Illuminate\Support\Facades\Route;
use App\Models\MockTest;

// Authentication Controllers
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// Admin Controllers
use App\Http\Controllers\Admin\MockTestController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\QuestionImportController;

// Student Controllers
use App\Http\Controllers\Student\MockTestController as StudentMockTestController;
use App\Http\Controllers\Student\TestAttemptController;
use App\Http\Controllers\Student\ProfileController;


// ========================================
// PUBLIC HOMEPAGE
// ========================================

Route::get('/', function () {

    if (auth()->check()) {

        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('student.dashboard');
    }

    return redirect()->route('login');

})->name('home');


// ========================================
// GUEST ROUTES
// ========================================

Route::middleware('guest')->group(function () {

    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->name('register.store');

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');

});


// ========================================
// STUDENT ROUTES
// ========================================

Route::middleware(['auth', 'student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {

        // Student Dashboard
        Route::get('/dashboard', function () {

            // Latest published mock tests
            $availableMockTests = MockTest::where('is_published', true)
                ->withCount('questions')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->take(6)
                ->get();

            // Total published tests
            $totalAvailableTests = MockTest::where('is_published', true)
                ->count();

            return view('student.dashboard', compact(
                'availableMockTests',
                'totalAvailableTests'
            ));

        })->name('dashboard');


        // Student Profile
        Route::get('/profile', [ProfileController::class, 'index'])
            ->name('profile');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');


        // Mock Tests
        Route::get('/mock-tests', [StudentMockTestController::class, 'index'])
            ->name('mock-tests.index');

        Route::get('/mock-tests/{mockTest}', [StudentMockTestController::class, 'show'])
            ->name('mock-tests.show');


        // Test Attempt
        Route::post('/mock-tests/{mockTest}/start', [TestAttemptController::class, 'start'])
            ->name('mock-tests.start');

        Route::get('/attempts/{attempt}', [TestAttemptController::class, 'show'])
            ->name('attempts.show');

        Route::post('/attempts/{attempt}/answer', [TestAttemptController::class, 'saveAnswer'])
            ->name('attempts.answer');

        Route::post('/attempts/{attempt}/submit', [TestAttemptController::class, 'submit'])
            ->name('attempts.submit');

        Route::post('/attempts/{attempt}/expire', [TestAttemptController::class, 'submit'])
            ->name('attempts.expire');


        // Results
        Route::get('/results/{attempt}', [TestAttemptController::class, 'result'])
            ->name('results.show');

        Route::get('/results/{attempt}/review', [TestAttemptController::class, 'review'])
            ->name('results.review');

    });


// ========================================
// ADMIN ROUTES
// ========================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Admin Dashboard
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');


        // Mock Test Publish / Unpublish
        Route::patch(
            '/mock-tests/{mockTest}/publish',
            [MockTestController::class, 'togglePublish']
        )->name('mock-tests.toggle-publish');


        // Mock Test Management
        Route::resource('mock-tests', MockTestController::class)
            ->except(['show']);


        // Question Bank Management
        Route::resource('questions', QuestionController::class)
            ->except(['show']);


        // CSV Question Import
        Route::get('/questions/import', [QuestionImportController::class, 'index'])
            ->name('questions.import');

        Route::post('/questions/import', [QuestionImportController::class, 'import'])
            ->name('questions.import.process');


        // Download CSV Template
        Route::get('/questions/download-template', [QuestionImportController::class, 'downloadTemplate'])
            ->name('questions.download-template');

    });


// ========================================
// LOGOUT
// ========================================

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');