<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BackupTriggerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Aberto / Sem Auth
Route::match(['get', 'post'], '/api/backup/trigger', BackupTriggerController::class);

Route::get('/', function () {
    // Redirecionar para dashboard se logado, ou tela de login
    return redirect()->route('login');
});

// Mock Auth routes para o Frontend (A implementar depois no passo de frontend)
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function () {
    // mock login action
})->name('login.post');

use App\Models\BackupRequest;

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $backups = BackupRequest::latest()->get();
        return view('dashboard', compact('backups'));
    })->name('dashboard');
});
