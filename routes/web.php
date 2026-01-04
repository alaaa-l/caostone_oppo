<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;



// Home Page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Member Routes
Route::middleware(['auth', 'role:member'])->prefix('member')->group(function () {
    //dashboard
    Route::get('/dashboard', [MemberController::class, 'dashboard'])->name('member.dashboard');
    // Step 1: choose post type (loan / investment / charity)
    Route::get('/posts/create/type', [PostController::class, 'chooseType'])->name('member.posts.chooseType');

    // Step 2: show create post form
    Route::get('/posts/create', [PostController::class, 'create'])->name('member.posts.create');

    // Step 3: store post
    Route::post('/posts', [PostController::class, 'store'])->name('member.posts.store');

    // View own posts
    Route::get('/posts/my', [PostController::class, 'myPosts'])->name('member.posts.my');

    // Edit post
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('member.posts.edit');

    // Update post
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('member.posts.update');

    // Delete post
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('member.posts.destroy');
});

// view posts for anyone
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

// admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

   // Manage Members
    Route::post('/members', [AdminController::class, 'storeMember'])->name('admin.members.store');

    Route::put('/members/{id}', [AdminController::class, 'updateMember'])->name('admin.members.update');

    Route::delete('/members/{id}', [AdminController::class, 'deleteMember'])->name('admin.members.delete');

    // Manage Posts
    Route::post('/posts', [AdminController::class, 'storePost'])->name('admin.posts.store');

    Route::put('/posts/{id}', [AdminController::class, 'updatePost'])->name('admin.posts.update');

    Route::delete('/posts/{id}', [AdminController::class, 'deletePost'])->name('admin.posts.delete');
});





Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
