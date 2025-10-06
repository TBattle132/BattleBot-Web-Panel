<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\DiscordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuildSettingsController;
use App\Http\Controllers\HealthController;

// Health (auth required)
Route::get('/health', [HealthController::class, 'index'])
    ->name('health')
    ->middleware('auth');

// Bot leave (auth required)
Route::post('/guilds/{id}/leave', [GuildSettingsController::class, 'leave'])
    ->name('guilds.leave')
    ->middleware('auth');

// Home -> dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Auth routes
Route::get('/login', [DiscordController::class, 'redirect'])->name('login');
Route::get('/auth/discord/callback', [DiscordController::class, 'callback'])->name('discord.callback');
Route::post('/logout', [DiscordController::class, 'logout'])->name('logout');

// Auth-protected app
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/guilds/{id}', [GuildSettingsController::class, 'show'])->name('guilds.show');
    Route::post('/guilds/{id}', [GuildSettingsController::class, 'update'])->name('guilds.update');
});
