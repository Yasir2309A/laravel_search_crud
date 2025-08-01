<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CrudController;
use App\Http\Middleware\login;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::middleware('guest')->group(function (){
// Route::View('form','Admin.form');
Route::resource('form',CrudController::class);
Route::get('/',[CrudController::class,'loginform']);
Route::post('login',[CrudController::class,'login'])->name('Admin.login');

});

Route::get('logout', [CrudController::class, 'logout'])->name('logout');


 Route::middleware(UserAuth::class)->group(function (){

    // Route::View('/','Admin.layout');

Route::get('search',[CrudController::class,'search'])->name('search');
Route::get('table', [CrudController::class, 'showdata'])->name('Admin.table');

 });



