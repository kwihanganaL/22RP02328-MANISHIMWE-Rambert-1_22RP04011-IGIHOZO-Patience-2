<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Xml\Project;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('category.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';




Route::prefix('/category')->group(function(){

    Route::get('/',[CategoryController::class,'index'])->name('category.index');
    Route::get('/add',[CategoryController::class,'create'])->name('category.add');
    Route::post('/save',[CategoryController::class,'store'])->name('category.save');
    Route::get('/view',[CategoryController::class,'show'])->name('category.view');
    Route::delete('/delete/{id}',[CategoryController::class,'destroy'])->name('category.delete');
    Route::get('edit/{id}',[CategoryController::class,'edit'])->name('category.edit');
    Route::put('update/{id}',[CategoryController::class,'update'])->name('category.update');

});


Route::prefix('/product')->group(function(){

    Route::get('/',[ProductController::class,'index'])->name('product.index');
    Route::get('/add',[ProductController::class,'create'])->name('product.add');
    Route::post('/save',[ProductController::class,'store'])->name('product.save');
    Route::get('/view',[ProductController::class,'show'])->name('product.view');
    Route::delete('/delete/{id}',[ProductController::class,'destroy'])->name('product.delete');
    Route::get('edit/{id}',[ProductController::class,'edit'])->name('product.edit');
    Route::put('update/{id}',[ProductController::class,'update'])->name('product.update');


});

