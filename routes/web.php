<?php

use App\Http\Controllers\FormSubmissionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::redirect('/', '/admin');

Route::get('/forms/{form}', [FormSubmissionController::class, 'create'])->name('forms.show');
Route::post('/forms/{form}', [FormSubmissionController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('forms.submit');
