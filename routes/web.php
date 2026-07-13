<?php

use App\Http\Controllers\WelcomeController;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;


// $router = app(Router::class);


Route::get('/{id?}', [WelcomeController::class, 'index']);
// Route::get('/users/{id}', [WelcomeController::class, 'users']);
// Route::get('/login', function(){
//     return 'Please Login';
// })->name('login');

// Route::get('/', [WelcomeController::class, 'index'])->name('welcome')->middleware('test');



