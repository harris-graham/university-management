<?php

declare(strict_types=1);

use App\Http\Controllers\LogoutController;
use App\Livewire\Auth\Login;
use App\Livewire\Profile\EditProfile;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::livewire('/login', Login::class)->name('login');
});

Route::middleware('auth')->group(function (): void {
    Route::redirect('/', '/tableau-de-bord');
    Route::view('/tableau-de-bord', 'dashboard')->name('dashboard');
    Route::livewire('/profil', EditProfile::class)->name('profile');
    Route::post('/deconnexion', LogoutController::class)->name('logout');
});
