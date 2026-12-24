<?php

use App\Http\Controllers\AdminKafeController;
use App\Http\Controllers\KafeController;
use App\Http\Controllers\ProfileController;
use App\Models\Kafe;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', [KafeController::class, 'index']);
Route::get('/kafe/{id}', [KafeController::class, 'show']);

Route::get('/dashboard', function () {
    $kafePerKategori = Kafe::query()
        ->whereNotNull('category')
        ->select('category')
        ->selectRaw('count(*) as total')
        ->groupBy('category')
        ->pluck('total', 'category');

    $kafePerHarga = Kafe::query()
        ->whereNotNull('price_range')
        ->select('price_range')
        ->selectRaw('count(*) as total')
        ->groupBy('price_range')
        ->pluck('total', 'price_range');

    $kategoriLabels = ['Outdoor', 'Co-Working', 'Tenang', '24 Jam', 'Instagramable'];
    $hargaLabels = ['Murah', 'Sedang', 'Premium'];

    return view('dashboard', [
        'totalKafe' => Kafe::count(),
        'totalUser' => User::count(),
        'kafeTerbaru' => Kafe::latest('created_at')->take(5)->get(),
        'kategoriChart' => [
            'labels' => $kategoriLabels,
            'data' => array_map(fn ($label) => (int) ($kafePerKategori[$label] ?? 0), $kategoriLabels),
        ],
        'hargaChart' => [
            'labels' => $hargaLabels,
            'data' => array_map(fn ($label) => (int) ($kafePerHarga[$label] ?? 0), $hargaLabels),
        ],
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminKafeController::class, 'index'])->name('index');
    Route::get('/create', [AdminKafeController::class, 'create'])->name('create');
    Route::post('/', [AdminKafeController::class, 'store'])->name('store');
    Route::get('/{kafe}/edit', [AdminKafeController::class, 'edit'])->name('edit');
    Route::put('/{kafe}', [AdminKafeController::class, 'update'])->name('update');
    Route::delete('/{kafe}', [AdminKafeController::class, 'destroy'])->name('destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
