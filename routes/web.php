<?php

use App\Http\Controllers\AdminPostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserPostController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $posts = Post::where('status', 'published')->get();
    return view('welcome', compact('posts'));
})->name('home');
Route::get('/show/{id}', function () {
    $posts = Post::all();
    return view('welcome', compact('posts'));
})->name('posts.show');




Route::middleware('auth')->group(function () {
    Route::get('/post', [UserPostController::class, 'index'])->name('post');
    Route::post('/post.store', [UserPostController::class, 'store'])->name('post.store');
    Route::get('/post/destroy/{id}', [UserPostController::class, 'destroy'])->name('post.destroy');
});
Route::get('dashboard/post/{post}/approve', [AdminPostController::class, 'approve'])->middleware(['auth', 'verified', 'isAdmin'])->name('dashboard.post.approve');
Route::get('dashboard/post/{post}/reject', [AdminPostController::class, 'reject'])->middleware(['auth', 'verified', 'isAdmin'])->name('dashboard.post.reject');

Route::get('/dashboard', [AdminPostController::class, 'index'])->middleware(['auth', 'verified', 'isAdmin'])->name('dashboard');
Route::get('/dashboard/post/{post}', [AdminPostController::class, 'show'])->middleware(['auth', 'verified', 'isAdmin'])->name('dashboard.post.show');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
