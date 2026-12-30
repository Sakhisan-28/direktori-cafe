<?php

use App\Http\Controllers\AdminKafeController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\KafeController;
use App\Http\Controllers\ProfileController;
use App\Models\Kafe;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [KafeController::class, 'index']);
Route::get('/kafe/{id}', [KafeController::class, 'show']);

Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

Route::get('/dashboard', function (Request $request) {
    if (! $request->user()->isAdmin()) {
        $user = $request->user();

        $query = $user->favorites();

        if ($request->filled('q')) {
            $query->where(function ($sub) use ($request) {
                $sub->where('kafes.name', 'like', '%'.$request->q.'%')
                    ->orWhere('kafes.area', 'like', '%'.$request->q.'%')
                    ->orWhere('kafes.description', 'like', '%'.$request->q.'%');
            });
        }

        if ($request->filled('category')) {
            $query->where('kafes.category', $request->category);
        }

        $favorites = $query
            ->orderByPivot('created_at', 'desc')
            ->paginate(8)
            ->appends($request->query());

        $categories = Kafe::query()
            ->select('category')
            ->distinct()
            ->whereNotNull('category')
            ->orderBy('category')
            ->pluck('category');

        return view('dashboard.user', [
            'favorites' => $favorites,
            'categories' => $categories,
            'totalFavorit' => $user->favorites()->count(),
        ]);
    }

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
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/create', [AdminKafeController::class, 'create'])->name('create');
    Route::post('/', [AdminKafeController::class, 'store'])->name('store');
    Route::get('/{kafe}/edit', [AdminKafeController::class, 'edit'])->name('edit');
    Route::put('/{kafe}', [AdminKafeController::class, 'update'])->name('update');
    Route::delete('/{kafe}', [AdminKafeController::class, 'destroy'])->name('destroy');
});

Route::middleware('auth')->group(function () {
    Route::post('/kafe/{kafe}/favorite', [FavoriteController::class, 'toggle'])->name('kafe.favorite');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
