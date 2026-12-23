<?php

namespace App\Http\Controllers;

use App\Models\Kafe;
use Illuminate\Http\Request;

class AdminKafeController extends Controller
{
    /** Aturan validasi form kafe. */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'price_range' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'area' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'hours' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image_url' => ['nullable', 'url', 'max:255'],
            'map_url' => ['nullable', 'url', 'max:255'],
        ];
    }

    public function index()
    {
        $kafes = Kafe::latest()->paginate(10);

        return view('admin.index', compact('kafes'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        Kafe::create($request->validate($this->rules()));

        return redirect()->route('admin.index')->with('status', 'Kafe berhasil ditambahkan.');
    }

    public function edit(Kafe $kafe)
    {
        return view('admin.edit', compact('kafe'));
    }

    public function update(Request $request, Kafe $kafe)
    {
        $kafe->update($request->validate($this->rules()));

        return redirect()->route('admin.index')->with('status', 'Kafe berhasil diperbarui.');
    }

    public function destroy(Kafe $kafe)
    {
        $kafe->delete();

        return redirect()->route('admin.index')->with('status', 'Kafe berhasil dihapus.');
    }
}
