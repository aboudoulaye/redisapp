<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class UserCacheController extends Controller
{
     public function index(Request $request)
    {
        $search = $request->input('search', '');
        $selected = $request->input('selected', []);

        // 📦 CACHE la liste complète (1x DB)
        $allUsers = Cache::rememberForever('users_array', function () {
            return \App\Models\User::select('id', 'name', 'email')->get()->toArray();
        });

        // ⚡ Recherche dans RAM (0ms DB)
        $users = collect($allUsers)
            ->filter(fn($user) => empty($search) || str_contains($user['name'], $search))
            ->when($selected, fn($coll, $selected) => $coll->whereIn('id', $selected))
            ->take(10)
            ->values()
            ->toArray();

        return response()->json($users);
    }
}