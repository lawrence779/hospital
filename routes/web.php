<?php

use App\Http\Controllers\HealthyController;
use Illuminate\Support\Facades\Route;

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
    return view('welcome');
});
Route::get('/index',[HealthyController::class,'index']);
Route::get('/contact',[HealthyController::class,'contact']);
Route::get('/dashboard',[HealthyController::class,'dashboard']);
Route::get('/booking',[HealthyController::class,'booking']);
Route::get('/register',[HealthyController::class,'register']);
Route::get('/login',[HealthyController::class,'login']);
Route::post('/store',[HealthyController::class,'store'])->name('store');
Route::get('/display',[HealthyController::class,'display'])->name('display');
