<?php

use App\Http\Controllers\CommunityController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/facilities')->name('home');
Route::get('/facilities', [FacilityController::class, 'index'])->name('facilities.index');
Route::get('/facilities/{facility}', [FacilityController::class, 'show'])->name('facilities.show');
Route::get('/communities', [CommunityController::class, 'index'])->name('communities.index');
Route::post('/communities/{slug}/join', [CommunityController::class, 'join'])->name('communities.join');
Route::post('/communities/{slug}/messages', [CommunityController::class, 'sendMessage'])->name('communities.messages.store');
Route::get('/communities/{slug}', [CommunityController::class, 'show'])->name('communities.show');
Route::get('/notices', [NoticeController::class, 'index'])->name('notices.index');
Route::get('/notices/{slug}', [NoticeController::class, 'show'])->name('notices.show');
Route::get('/reserve', [ReservationController::class, 'index'])->name('reservations.index');
Route::get('/reservations/status', [ReservationController::class, 'status'])->name('reservations.status');
Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
Route::get('/reservations/{reservation}/edit', [ReservationController::class, 'edit'])->name('reservations.edit');
Route::put('/reservations/{reservation}', [ReservationController::class, 'update'])->name('reservations.update');
Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy'])->name('reservations.destroy');

Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'sendContact'])->name('contact.send');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
