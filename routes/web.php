<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AIAnalysisController;
use App\Http\Controllers\AnalisisController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SurveyController;

// Rutas públicas
Route::get('/', function () {
    return view('welcome');
});

// Ruta para la página "Sobre Nosotros"
Route::get('/about', function () {
    return view('about');
})->name('about');

// Rutas para encuestas
Route::prefix('surveys')->name('surveys.')->group(function () {
    // Rutas públicas para estudiantes
    Route::get('/', [SurveyController::class, 'index'])->name('index');
    Route::post('/access', [SurveyController::class, 'validateAccessCode'])->name('access');
    Route::get('/thankyou', [SurveyController::class, 'thankYou'])->name('thankyou');
    
    // Rutas para mostrar y enviar encuestas (usando parámetros)
    Route::get('/{survey}', [SurveyController::class, 'show'])->name('show')->where('survey', '[0-9]+');
    Route::get('/code/{access_code}', [SurveyController::class, 'showByCode'])->name('show.by.code');
    Route::get('/code/{access_code}/dimension/{dimension}', [SurveyController::class, 'showByCodePaginated'])->name('show.by.code.paginated');
    Route::post('/{survey}/submit', [SurveyController::class, 'submit'])->name('submit')->where('survey', '[0-9]+');
    Route::post('/code/{access_code}/submit', [SurveyController::class, 'submitByCode'])->name('submit.by.code');
    
    // Rutas para profesores (protegidas por middleware)
    Route::middleware(['auth', 'check.role:profesor'])->group(function () {
        // Gestión de encuestas
        Route::get('/manage/mysurveys', [SurveyController::class, 'mysurveys'])->name('mysurveys');
        Route::get('/manage/create', [SurveyController::class, 'create'])->name('create');
        Route::post('/manage', [SurveyController::class, 'store'])->name('store');
        Route::get('/manage/{survey}/edit', [SurveyController::class, 'edit'])->name('edit');
        Route::put('/manage/{survey}', [SurveyController::class, 'update'])->name('update');
        Route::delete('/manage/{survey}', [SurveyController::class, 'destroy'])->name('destroy');
        Route::get('/manage/{survey}/responses', [SurveyController::class, 'viewResponses'])->name('responses');
        Route::get('/manage/{survey}/dynamic-charts', [SurveyController::class, 'dynamicCharts'])->name('dynamic.charts');
        Route::get('/manage/{survey}/sentiment-analysis', [SurveyController::class, 'sentimentAnalysis'])->name('sentiment.analysis');
Route::post('/manage/{survey}/generate-sentiment-report', [SurveyController::class, 'generateSentimentReport'])->name('generate.sentiment.report');
        Route::post('/manage/{survey}/cancel-sentiment-analysis', [SurveyController::class, 'cancelSentimentAnalysis'])->name('cancel-sentiment-analysis');
        Route::get('/manage/{survey}/analysis-progress', [SurveyController::class, 'getAnalysisProgress'])->name('analysis.progress');
        Route::delete('/manage/{survey}/clear-analysis-cache', [SurveyController::class, 'clearAnalysisCache'])->name('clear.analysis.cache');
        Route::get('/manage/{survey}/response-matrix', [SurveyController::class, 'getResponseMatrix'])->name('response.matrix');
        
        // Gestión de preguntas
        Route::get('/manage/{survey}/questions/create', [SurveyController::class, 'createQuestion'])->name('questions.create');
        Route::post('/manage/{survey}/questions', [SurveyController::class, 'storeQuestion'])->name('questions.store');
        Route::get('/manage/{survey}/questions/{question}/edit', [SurveyController::class, 'editQuestion'])->name('questions.edit');
        Route::put('/manage/{survey}/questions/{question}', [SurveyController::class, 'updateQuestion'])->name('questions.update');
        Route::delete('/manage/{survey}/questions/{question}', [SurveyController::class, 'destroyQuestion'])->name('questions.destroy');
    });
});

// Rutas de autenticación
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {
    // Dashboard principal que redirige según el rol
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    
    // Rutas del controlador de análisis
    Route::get('/analisis', [AnalisisController::class, 'index'])->name('analisis.index');
    
    // Rutas para verificación de DNI, usuario y correo (accesibles para todos los roles autenticados)
    Route::get('/analisis/get-user/{user}', [AnalisisController::class, 'getUser'])->name('users.get');
    Route::get('/analisis/check-dni', [AnalisisController::class, 'checkDni'])->name('check.dni');
    Route::get('/analisis/check-usuario', [AnalisisController::class, 'checkUsuario'])->name('check.usuario');
    Route::get('/analisis/check-email', [AnalisisController::class, 'checkEmail'])->name('check.email');
    
    // Ruta para análisis de IA de respuestas abiertas
    Route::post('/ai-analysis/analyze-response', [AIAnalysisController::class, 'analyzeResponse'])->name('ai.analyze.response');
    
    // Ruta para análisis asíncrono de respuesta individual
    Route::post('/ai-analysis/analyze-single-response', [AIAnalysisController::class, 'analyzeSingleResponse'])->name('ai.analyze.single.response');
    
    // Ruta para convertir respuestas abiertas a escala Likert 1-6
    Route::post('/ai-analysis/convert-to-likert', [AIAnalysisController::class, 'convertToLikertScale'])->name('ai.convert.likert');
    
    // Rutas para gestión de usuarios (solo administradores)
    Route::middleware(['check.role:administrador'])->group(function () {
        Route::post('/users', [AnalisisController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{user}', [AnalisisController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [AnalisisController::class, 'destroyUser'])->name('users.destroy');
    });
    
    // Rutas para gestión de profesores (solo directores)
    Route::middleware(['check.role:director'])->group(function () {
        Route::post('/profesores', [AnalisisController::class, 'storeProfesor'])->name('profesores.store');
        Route::put('/profesores/{user}', [AnalisisController::class, 'updateProfesor'])->name('profesores.update');
        Route::delete('/profesores/{user}', [AnalisisController::class, 'destroyProfesor'])->name('profesores.destroy');
    });
});

