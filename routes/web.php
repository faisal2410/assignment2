<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Backend\BlogPostController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Frontend\CategoryController as FrontendCategoryController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\PagesController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;



Route::name('frontend.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/categories', [FrontendCategoryController::class, 'categories'])->name('categories');
    Route::get('/profile', [UserProfileController::class, 'profile'])->name('profile');
    Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::get('/category/{slug}', [FrontendCategoryController::class, 'category'])->name('category.show');
    Route::get('about', [PagesController::class, 'about'])->name('about');
    Route::get('contact', [PagesController::class, 'contact'])->name('contact');
});



Route::name('dashboard.')->prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');

    Route::get('category-create', [CategoryController::class, 'create'])->name('category.create');
    Route::get('categories', [CategoryController::class, 'index'])->name('category.index');
    Route::post('category-store', [CategoryController::class, 'store'])->name('category.store');
    Route::get('category-edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
    Route::put('category-update/{id}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('category-destroy/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');

    Route::get('post-create', [BlogPostController::class, 'create'])->name('post.create');
    Route::post('post-store', [BlogPostController::class, 'store'])->name('post.store');
    Route::get('posts', [BlogPostController::class, 'index'])->name('post.index');
    Route::get('post-edit/{id}', [BlogPostController::class, 'edit'])->name('post.edit');
    Route::put('post-update/{id}', [BlogPostController::class, 'update'])->name('post.update');
    Route::delete('post-destroy/{id}',[BlogPostController::class, 'destroy'])->name('post.destroy');
});




