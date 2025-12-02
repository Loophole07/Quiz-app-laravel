<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;

Route::get('/', [QuizController::class, 'home'])->name('quiz.home');
Route::post('/save-name', [QuizController::class, 'saveName'])->name('save.name');

Route::get('/quiz/{category}', [QuizController::class, 'startQuiz'])->name('quiz.start');
Route::post('/quiz/submit', [QuizController::class, 'submit'])->name('quiz.submit');

Route::get('/leaderboard', [QuizController::class, 'leaderboard'])->name('quiz.leaderboard');
