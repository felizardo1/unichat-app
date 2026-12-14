<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\PendingController;
use Illuminate\Support\Facades\Route;

// Rota raiz → redireciona para login
Route::get('/', function () {
    return redirect('/login');
});

// Rotas públicas
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Rotas do estudante
Route::middleware(['auth', 'role:student'])
    ->prefix('student')
    ->group(function () {
        Route::get('/chat', [ChatController::class, 'index'])
            ->name('student.chat');
        Route::post('/chat', [ChatController::class, 'sendMessage'])
            ->name('student.message');
        Route::get('/history', [ChatController::class, 'history'])
            ->name('student.history');
        Route::get('/notifications', [PendingController::class, 'notifications'])
            ->name('student.notifications');
    });

// Rotas do administrador
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {
        Route::get('/dashboard', [PendingController::class, 'index'])
            ->name('admin.dashboard');
        Route::post('/pending/{pending}', [PendingController::class, 'answer'])
            ->name('admin.pending.answer');
        Route::get('/documents', [DocumentController::class, 'index'])
            ->name('admin.documents');
        Route::post('/documents', [DocumentController::class, 'upload'])
            ->name('admin.documents.upload');
        Route::delete('/documents/{document}', [DocumentController::class, 'delete'])
            ->name('admin.documents.delete');
        Route::post('/students', [AuthController::class, 'registerStudent'])
            ->name('admin.students');
    });
