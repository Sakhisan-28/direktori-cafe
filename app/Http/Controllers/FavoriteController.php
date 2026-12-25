<?php

namespace App\Http\Controllers;

use App\Models\Kafe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * Toggle kafe favorit untuk user yang sedang login.
     */
    public function toggle(Request $request, Kafe $kafe): RedirectResponse
    {
        $user = $request->user();

        if ($user->favorites()->whereKey($kafe->id)->exists()) {
            $user->favorites()->detach($kafe->id);

            return redirect()->back()->with('status', 'Kafe dihapus dari favorit.');
        }

        $user->favorites()->attach($kafe->id);

        return redirect()->back()->with('status', 'Kafe ditambahkan ke favorit.');
    }
}
