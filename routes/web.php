<?php


/*
Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});
/*
Route::prefix('admin')->group(function(){
    Route::get('dashboard', function(){
        return "dashboard";
    });
    Route::get('users', function(){
        return "users";
    });
    Route::get('clients', function(){
        return "clients";
    });   
});*/

/*Route::group([
    'prefix'=>'name',
    'as'=>'admin.',
],function(){

    Route::get('dashboard', function(){
        return "dashboard";        
    })->name('dashboard');

    Route::get('users', function(){
        return "users";
    })->name('users');

    Route::get('clients', function(){
        return "clients";
    })->name('clients');   

});*/

/*-----------------------------------------------CONTROLLERS---------------------------------------------------*/

use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

Route::get('/',[ProdutoController::class, 'index'] );

       