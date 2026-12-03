<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentController;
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
    return view('auth.login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');





Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DocumentController::class, 'index'])
        ->name('dashboard');

    Route::post('/documents', [DocumentController::class, 'store'])
        ->name('documents.store');

    Route::get('/documents/{document}', [DocumentController::class, 'edit'])
        ->name('documents.edit');

    Route::put('/documents/{document}', [DocumentController::class, 'update'])
        ->name('documents.update');

    Route::patch('/documents/{document}/rename', [DocumentController::class, 'rename'])
        ->name('documents.rename');
    
    Route::get('/documents/{document}/share',
    [DocumentController::class, 'sharePage']
)->name('documents.share');

Route::get('/users/search',
    [DocumentController::class, 'searchUsers']
)->name('users.search');

Route::post('/documents/{document}/share',
    [DocumentController::class, 'share']
)->name('documents.share.store');

Route::delete('/documents/{document}/share/{user}',
    [DocumentController::class, 'removeShare']
)->name('documents.share.remove');
        
});


