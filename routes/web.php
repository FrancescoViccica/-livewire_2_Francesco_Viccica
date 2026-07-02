<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ArticleController;

Route::get('/', [PublicController::class, 'home'])->name('homepage');

Route::get('article/create', [ArticleController::class, 'create'])->name('article.create')->middleware('auth');

Route::get('article/index', [ArticleController::class, 'index'])->name('article.index');

Route::get('article/show/{article}', [ArticleController::class, 'show'])->name('article.show')->middleware('auth');

Route::get('article/edit/{article}', [ArticleController::class, 'edit'])->name('article.edit')->middleware('auth');
