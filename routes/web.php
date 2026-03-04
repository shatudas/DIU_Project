<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\PostController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Frontend\homeController;
use App\Http\Controllers\Auth\LoginController;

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

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/',[homeController::class,'homepage'])->name('/');
Route::get('search',[homeController::class,'searchmethod'])->name('search');
Route::get('single_page/{slug}',[homeController::class,'single_page'])->name('single_page');
Route::get('category_blog/{slug}',[homeController::class,'category_blog'])->name('category_blog');


Auth::routes();
Route::group(['middleware' => 'auth'],function(){


	//--facebook login----//
	Route::get('/login/facebook',[LoginController::class,'redirectToFacebook'])->name('login.facebook');
	Route::get('/login/facebook/cellback',[LoginController::class,'hendelFacebookCellback']);

	
	//--google login----//
	Route::get('/login/google',[LoginController::class,'redirectToGoogle'])->name('login.google');
	Route::get('/login/google/cellback',[LoginController::class,'hendelGoogleCellback']);

 

//-------category---------//
	Route::prefix('category')->group(function()
	{
			Route::get('/view',[CategoryController::class,'view'])->name('category.view');
			Route::get('/add',[CategoryController::class,'add'])->name('category.add');
			Route::post('/store',[CategoryController::class,'store'])->name('category.store');
			Route::get('/edit/{id}',[CategoryController::class,'edit'])->name('category.edit');
			Route::post('/update/{id}',[CategoryController::class,'update'])->name('category.update');
			Route::get('/delete/{id}',[CategoryController::class,'delete'])->name('category.delete');
			Route::get('/active/{id}',[CategoryController::class,'active'])->name('category.active');
			Route::get('/inactive/{id}',[CategoryController::class,'inactive'])->name('category.inactive');
	});
 

 //-------user---------//
	Route::prefix('blog')->group(function()
	{
			Route::get('/view',[PostController::class,'view'])->name('blog.view');
			Route::get('/add',[PostController::class,'add'])->name('blog.add');
			Route::post('/store',[PostController::class,'store'])->name('blog.store');
			Route::get('/edit/{id}',[PostController::class,'edit'])->name('blog.edit');
			Route::post('/update/{id}',[PostController::class,'update'])->name('blog.update');
			Route::get('/delete/{id}',[PostController::class,'delete'])->name('blog.delete');
			Route::get('/active/{id}',[PostController::class,'active'])->name('blog.active');
			Route::get('/inactive/{id}',[PostController::class,'inactive'])->name('blog.inactive');
	});



});







