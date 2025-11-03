<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengunjungController;
use App\Http\Middleware\Authenticate;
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

//Auth
Route::get('/',[AuthController::class ,'login']);
Route::post('/login',[AuthController::class ,'authenticate']);
Route::post('/logout',[AuthController::class ,'logout']);
Route::get('/register',[AuthController::class ,'registerView']);
Route::post('/register',[AuthController::class ,'register']);

Route::get('/dashboard', function () {
    return view('pages.dashboard');
});

Route::get('/pengunjung',[PengunjungController::class,'index']);
Route::get('/pengunjung/create', [PengunjungController::class,'create']);
Route::get('/pengunjung/{id}',[PengunjungController::class,'edit']);
Route::post('/pengunjung',[PengunjungController::class,'store']);
Route::put('/pengunjung/{id}',[PengunjungController::class,'update']);
Route::delete('/pengunjung/{id}',[PengunjungController::class,'destroy']);
