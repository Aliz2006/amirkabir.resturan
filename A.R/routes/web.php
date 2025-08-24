<?php

use App\Http\Controllers\AuthCTRL;
use App\Http\Controllers\homeCTRL;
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


route::prefix('/Auth')->group(function () {
    route::get('/login', [AuthCTRL::class, 'login'])->name('login');
    route::post('/login', [AuthCTRL::class, 'enter'])->name('login.user');
    route::get('/register', [AuthCTRL::class, 'register'])->name('register');
    route::post('/register', [AuthCTRL::class, 'create'])->name('create.user');
    Route::post('/logout', [AuthCTRL::class, 'logout'])->name('logout');
});

route::prefix('/home')->group(function () {
    route::get('/homepage', [homeCTRL::class, 'gotohome'])->name('home.page');
    route::get('/menu', [homeCTRL::class, 'menu'])->name('home.menu');
    route::get('/about', [homeCTRL::class, 'about'])->name('home.about');
    route::get('/call', [homeCTRL::class, 'call'])->name('home.call');
});
