<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostsController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource("posts", PostsController::class)->except(['destroy'])->middleware(['auth']);
Route::get('/', function () {
    return redirect()->route("posts.index");
});
Route::delete('/posts/{id}', [PostsController::class, 'destroy'])->name('posts.destroy');
Route::patch('/posts/{id}/restore', [PostsController::class, 'restore'])->name('posts.restore');


require __DIR__ . '/auth.php';
