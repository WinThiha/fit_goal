<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FoodLogController;
use App\Http\Controllers\FoodHistoryController;
use App\Http\Controllers\SuggestionController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MealPlanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Profile setup (no RequireProfile middleware here to avoid loop)
Route::middleware('auth')->group(function () {
    Route::get('/profile/setup', [UserProfileController::class, 'create'])->name('profile.create');
    Route::post('/profile/setup', [UserProfileController::class, 'store'])->name('profile.store');
});

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Health profile
    Route::get('/profile/health', [UserProfileController::class, 'edit'])->name('profile.health.edit');
    Route::put('/profile/health', [UserProfileController::class, 'update'])->name('profile.update');

    // Food logging
    Route::get('/food/log', [FoodLogController::class, 'create'])->name('food.create');
    Route::post('/food/analyze', [FoodLogController::class, 'analyze'])->name('food.analyze');
    Route::post('/food/log', [FoodLogController::class, 'store'])->name('food.store');

    // Food history
    Route::get('/food/history', [FoodHistoryController::class, 'index'])->name('food.history');
    Route::get('/food/history/{date}', [FoodHistoryController::class, 'detail'])->name('food.history.detail');

    // AI Suggestions
    Route::post('/suggestions/generate', [SuggestionController::class, 'generate'])->name('suggestions.generate');

    // Meal plan
    Route::get('/meal-plan', [MealPlanController::class, 'index'])->name('meal-plan.index');
    Route::post('/meal-plan', [MealPlanController::class, 'store'])->name('meal-plan.store');

    // Locale
    Route::patch('/locale', [LocaleController::class, 'update'])->name('locale.update');
});

// Breeze account settings
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.settings.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
