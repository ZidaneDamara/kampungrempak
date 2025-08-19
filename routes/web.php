<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\VillageProfileController;
use App\Http\Controllers\Admin\DemographicController;
use App\Http\Controllers\Admin\OccupationController;
use App\Http\Controllers\Admin\ReligionController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\LandUseController;
use App\Http\Controllers\Admin\VillageFinanceController;
use App\Http\Controllers\Admin\VillageOfficialController;
use App\Http\Controllers\Admin\AchievementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Dashboard

    // Profil Kelurahan
    Route::resource('village-profile', VillageProfileController::class)->except(['show', 'destroy']);

    // Data Demografi
    Route::resource('demographics', DemographicController::class)->except(['show']);

    // Data Pekerjaan
    Route::resource('occupations', OccupationController::class);

    // Data Agama
    Route::resource('religions', ReligionController::class);

    // Data Pendidikan
    Route::resource('educations', EducationController::class);

    // Sarana & Prasarana
    Route::resource('facilities', FacilityController::class);

    // Penggunaan Lahan
    Route::resource('land-uses', LandUseController::class);

    // Keuangan Desa
    Route::resource('village-finances', VillageFinanceController::class);

    // Perangkat Desa
    Route::resource('village-officials', VillageOfficialController::class);

    // Prestasi
    Route::resource('achievements', AchievementController::class);
});

require __DIR__ . '/auth.php';
