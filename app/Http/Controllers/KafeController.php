<?php

namespace App\Http\Controllers;

use App\Models\Kafe;
use Illuminate\Http\Request;

class KafeController extends Controller
{
    /**
     * Menampilkan halaman utama daftar kafe dengan search & filter kategori.
     */
    public function index(Request $request)
    {
        $kafes = Kafe::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('name', 'like', '%'.$request->q.'%')
                        ->orWhere('description', 'like', '%'.$request->q.'%')
                        ->orWhere('area', 'like', '%'.$request->q.'%');
                });
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category', $request->category);
            })
            ->when($request->sort === 'nama', fn ($query) => $query->orderBy('name'))
            ->when($request->sort === 'harga', fn ($query) => $query->orderByRaw(
                "CASE price_range WHEN 'Murah' THEN 1 WHEN 'Sedang' THEN 2 WHEN 'Premium' THEN 3 ELSE 4 END"
            ))
            ->when(! in_array($request->sort, ['nama', 'harga']), fn ($query) => $query->latest())
            ->paginate(8);

        $categories = Kafe::distinct()->orderBy('category')->pluck('category');

        return view('kafe.index', compact('kafes', 'categories'));
    }

    /**
     * Menampilkan detail kafe berdasarkan ID.
     */
    public function show($id)
    {
        $kafe = Kafe::findOrFail($id);
        return view('kafe.show', ['kafe' => $kafe]);
    }
}
