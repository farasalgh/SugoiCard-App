<?php

use App\Http\Controllers\AdminLevelController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\TrainingController;
use App\Models\Level;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/card/generate', [CardController::class, 'generate']);


Route::get('/card/{uuid}', [CardController::class, 'openCard']);


Route::get('/level', function () {
    $levels = Level::orderBy('order')->get();
    return view('levels.list', ['levels' => $levels]);
});


Route::get('/level/{level_id}/lessons', [LevelController::class, 'showLessons']);

Route::get('/training/{level_id}/{index}', [TrainingController::class, 'run']);
Route::post('/training/next', [TrainingController::class, 'next']);
Route::get('/training/{level_id}', [TrainingController::class, 'start']);

Route::get('/debug/level/{level_id}', function ($level_id) {
    return redirect("/training/{$level_id}");
});

Route::get('/debug/generate-qr', [CardController::class, 'debugQR']);


Route::get('/debug-levels', function () {
    $levels = Level::orderBy('order')->get();
    // dd($levels);
    return view('levels.list', ['levels' => $levels]);
});

// AUTH
Route::get('/admin/login', [AuthController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login']);

// PROTECTED ADMIN AREA
Route::middleware(['admin'])->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // LEVEL CRUD
    Route::get('/level', [AdminLevelController::class, 'index'])->name('admin.level.index');

    Route::get('/level/create', [AdminLevelController::class, 'create'])->name('admin.level.create');
    Route::post('/level/store', [AdminLevelController::class, 'store'])->name('admin.level.store');

    Route::get('/level/{id}/edit', [AdminLevelController::class, 'edit'])->name('admin.level.edit');

    Route::put('/level/{id}', [AdminLevelController::class, 'update'])->name('admin.level.update');

});
