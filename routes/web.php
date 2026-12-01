<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GroqAiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/buat-video', [DashboardController::class, 'createVideo'])->name('videos.create');
Route::get('/riwayat', [DashboardController::class, 'videoHistory'])->name('videos.index');
Route::delete('/riwayat/{id}', [DashboardController::class, 'deleteVideo'])->name('videos.destroy');

Route::post('/api/groq/design-recommendation', [GroqAiController::class, 'askDesignRecommendation'])->name('groq.recommendation');
Route::post('/api/groq/generate-scenes', [GroqAiController::class, 'generateSceneScript'])->name('groq.scenes');
Route::post('/api/groq/generate-single-scene', [GroqAiController::class, 'generateSingleScene'])->name('groq.single_scene');
Route::post('/api/groq/generate-caption', [GroqAiController::class, 'generateSocialCaption'])->name('groq.caption');

Route::post('/api/remotion/render', [DashboardController::class, 'renderVideo'])->name('remotion.render');
