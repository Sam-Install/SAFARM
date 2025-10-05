<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\ContactController;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('authenticate', [AuthenticationController::class,'authenticate']);
Route::get('logout', [AuthenticationController::class, 'logout']);

//Route::get('/user', function (Request $request) {
  //  return $request->user();
// })->middleware('auth:sanctum');


Route::group(['middleware' => [`auth:sanctum`]], function(){


     Route::post('dashboard', [DashboardController::class, 'index']);


});




     Route::post('products', [ProductController::class, 'store']);
     Route::get('products', [ProductController::class, 'index']);
     Route::post('products/{id}', [ProductController::class, 'update']);
     Route::get('products/{id}', [ProductController::class, 'show']);
     Route::delete('products/{id}', [ProductController::class, 'destroy']);


     Route::post('/contact', [ContactController::class, 'send']);
     
