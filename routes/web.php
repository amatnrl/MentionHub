<?php

use App\Http\Controllers\RecapExportController;
use App\Livewire\Beranda;
use App\Livewire\CaptureList;
use App\Livewire\Help;
use App\Livewire\KeywordManager;
use App\Livewire\OnboardingWizard;
use App\Livewire\Recap;
use App\Livewire\Settings;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::get('onboarding', OnboardingWizard::class)
    ->middleware(['auth', 'verified'])
    ->name('onboarding');

Route::get('bantuan', Help::class)
    ->middleware(['auth', 'verified'])
    ->name('help');

Route::middleware(['auth', 'verified', 'onboarded'])->group(function () {
    Route::get('dashboard', Beranda::class)->name('dashboard');
    Route::get('tangkapan', CaptureList::class)->name('captures.index');
    Route::get('kata-kunci', KeywordManager::class)->name('keywords.index');
    Route::get('pengaturan', Settings::class)->name('settings');
    Route::get('rekap', Recap::class)->name('recap.index');
    Route::get('rekap/ekspor-pdf', [RecapExportController::class, 'pdf'])->name('recap.export-pdf');
    Route::get('rekap/ekspor-excel', [RecapExportController::class, 'excel'])->name('recap.export-excel');
});

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
