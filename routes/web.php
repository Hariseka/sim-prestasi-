
<?php

use App\Http\Controllers\Dosen\DashboardController as DosenDashboardController;
use App\Http\Controllers\Mahasiswa\AchievementController as MahasiswaAchievementController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\KaprodiAuthController;

use App\Http\Controllers\Kaprodi\DashboardController as KaprodiDashboardController;
use App\Http\Controllers\Kaprodi\AchievementController;
use App\Http\Controllers\Kaprodi\LecturerController;

use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\ProfileController;


// Halaman utama
Route::get('/', function () {
   if (\Illuminate\Support\Facades\Auth::check()) {
    return redirect()->route('dashboard');
}

    return redirect()->route('login');
});


// Login
Route::middleware('guest')->group(function () {

    Route::get('/login', [
        KaprodiAuthController::class,
        'showLogin',
    ])->name('login');

    Route::post('/login', [
        KaprodiAuthController::class,
        'login',
    ])
        ->middleware('throttle:5,1')
        ->name('login.store');

});


// Pengarah dashboard sesuai role
Route::get('/dashboard', function () {

    $user = Auth::user();

    $role = strtolower((string) $user->role);

    if ($role === 'kaprodi') {
        return redirect()->route('kaprodi.dashboard');
    }

    if ($role === 'mahasiswa') {
        return redirect()->route('mahasiswa.dashboard');
    }

    if ($role === 'dosen') {
        return redirect()->route('dosen.dashboard');
    }

    abort(403, 'Role pengguna tidak dikenali.');

})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// ROUTE KAPRODI
Route::middleware(['auth', 'kaprodi'])
    ->prefix('kaprodi')
    ->name('kaprodi.')
    ->group(function () {

        Route::get('/dashboard', [
            KaprodiDashboardController::class,
            'index',
        ])->name('dashboard');

        Route::resource('prestasi', AchievementController::class)
             ->only(['index', 'edit', 'update', 'destroy']);

        Route::resource('dosen', LecturerController::class)
            ->except(['show']);

    });


// ROUTE MAHASISWA
Route::middleware(['auth', 'mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {

        Route::get('/dashboard', [
            MahasiswaDashboardController::class,
            'index',
        ])->name('dashboard');

        // Melihat prestasi milik sendiri.
        Route::get('/prestasi', [
            MahasiswaAchievementController::class,
            'index',
        ])->name('prestasi.index');

        // Menampilkan form unggah prestasi.
        Route::get('/prestasi/create', [
            MahasiswaAchievementController::class,
            'create',
        ])->name('prestasi.create');

        // Menyimpan prestasi yang diunggah.
        Route::post('/prestasi', [
            MahasiswaAchievementController::class,
            'store',
        ])->name('prestasi.store');
    });

    // ROUTE DOSEN
Route::middleware(['auth', 'dosen'])
    ->prefix('dosen')
    ->name('dosen.')
    ->group(function () {

        Route::get('/dashboard', [
            DosenDashboardController::class,
            'index',
        ])->name('dashboard');

    });

// LOGOUT
Route::post('/logout', [
    KaprodiAuthController::class,
    'logout',
])
    ->middleware('auth')
    ->name('logout');
