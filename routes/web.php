<?php

use App\Facades\MyCarFacade;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;

// $router = app(Router::class);
// Route::get('/', [WelcomeController::class, 'index']);
// Route::get('/users/{id}', [WelcomeController::class, 'users']);
// Route::get('/login', function(){
//     return 'Please Login';
// })->name('login');


// $router = app('router');  // Route
// $database = app('db');   // DB 


// Route::group(['prefix' => 'admin'], function() use ($router) {


// // $router->get('/', [WelcomeController::class, 'index']);

// Route::get('/', [WelcomeController::class, 'index'])->name('welcome');


// $router->get('/session', [WelcomeController::class,'registerInsession']);

// Route::get('/service', function(){

//      $car = app('car');

//      // return $car->setName('Avalon 2020')->getName();
//      return MyCarFacade::setName('Camry 2025')->getName();
// });

// });
// return dd($database->table('users')->where('id',100)->first());

Route::view('/','welcome');
Route::get('users', [UserController::class, 'index'])->name('users.index');
Route::get('users/create', [UserController::class,'create'])->name('users.create');
Route::post('users/store', [UserController::class,'store'])->name('users.store');
Route::get('users/{id}/edit', [UserController::class,'edit'])->name('users.edit');
Route::put('users/{id}/update', [UserController::class,'update'])->name('users.update');
Route::delete('users/{id}/destroy', [UserController::class, 'destroy'])->name('users.destroy');




 
