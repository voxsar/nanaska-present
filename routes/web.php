<?php

use App\Http\Controllers\PresentationController;
use App\Http\Controllers\PresentationAttemptController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Models\Presentation;
use App\Models\PresentationAttempt;
use App\Models\PresentationEvaluation;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    $userId = Auth::id();

    $presentationsTotal = Presentation::count();
    $attemptsLast30 = PresentationAttempt::where('user_id', $userId)
        ->where('created_at', '>=', now()->subDays(30))
        ->count();
    $recentAvgScore = PresentationEvaluation::whereHas('attempt', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->whereNotNull('score')
        ->orderByDesc('created_at')
        ->take(20)
        ->avg('score');

    $recentAttempts = PresentationAttempt::where('user_id', $userId)
        ->latest()
        ->take(5)
        ->get(['id','presentation_id','created_at']);
    $recentEvaluations = PresentationEvaluation::whereHas('attempt', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->latest()
        ->take(5)
        ->get(['id','presentation_attempt_id','score','created_at']);

    return Inertia::render('Dashboard', [
        'stats' => [
            'presentationsTotal' => $presentationsTotal,
            'attemptsLast30' => $attemptsLast30,
            'recentAvgScore' => $recentAvgScore,
        ],
        'recent' => [
            'attempts' => $recentAttempts,
            'evaluations' => $recentEvaluations,
        ],
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Presentation routes
    Route::resource('presentations', PresentationController::class);
    Route::post('/presentations/{presentation}/upload-media', [PresentationController::class, 'uploadMedia'])
        ->name('presentations.upload-media');

    // Presentation Attempt routes
    Route::get('/presentations/{presentation}/attempts/create', [PresentationAttemptController::class, 'create'])
        ->name('presentation-attempts.create');
    Route::post('/presentations/{presentation}/attempts', [PresentationAttemptController::class, 'store'])
        ->name('presentation-attempts.store');
});

require __DIR__.'/auth.php';
