<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    /**
     * Daftar pengguna terdaftar (read-only, tanpa email).
     */
    public function index(Request $request): View
    {
        $users = User::query()
            ->select('id', 'name', 'role', 'created_at')
            ->withCount('favorites')
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->q.'%');
            })
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }
}
