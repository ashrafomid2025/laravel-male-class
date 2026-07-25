<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/posts', [PostController::class, 'index']);

Route::view('create-post','create-post');
Route::post('store-post', [PostController::class, 'create']);
Route::delete('delete/{id}',[PostController::class, 'destroy'] );
Route::get('update-post/{id}', [PostController::class, 'edit']);
Route::put('edit-post/{id}',[PostController::class, 'update']);
