<?php

use App\Http\Controllers\ContactController;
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

Route::get('/', [ContactController::class, 'index']);
Route::get('/contact/create', [ContactController::class, 'create']);
Route::get('/contact/{contact}', [ContactController::class, 'show']);
Route::post('/contact/{contact}', [ContactController::class, 'store']);
Route::delete('/contact/{contact}', [ContactController::class, 'destroy']);
Route::put('/contact/{contact}', [ContactController::class, 'update']);


