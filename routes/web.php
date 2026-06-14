<?php

use App\Http\Controllers\PostsController;
use Illuminate\Support\Facades\Route;

Route::resource("posts", PostsController::class);
Route::get('/', function () {
    return redirect()->route("posts.index");
});
Route::delete('/posts/{id}', [PostsController::class, 'destroy'])->name('posts.destroy');
Route::patch('/posts/{id}/restore', [PostsController::class, 'restore'])->name('posts.restore');
