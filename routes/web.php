<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\ResearcherController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{news:slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/publikasi', [PublicationController::class, 'index'])->name('publications.index');
Route::get('/publikasi/{publication:slug}', [PublicationController::class, 'show'])->name('publications.show');
Route::get('/peneliti', [ResearcherController::class, 'index'])->name('researchers.index');
Route::get('/peneliti/{researcher:slug}', [ResearcherController::class, 'show'])->name('researchers.show');
