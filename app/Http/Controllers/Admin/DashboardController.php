<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers      = User::count();
        $totalSongs      = Song::count();
        $totalAlbums     = Album::count();
        $totalPlaylists  = Playlist::count();

        $latestUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalSongs',
            'totalAlbums',
            'totalPlaylists',
            'latestUsers'
        ));
    }
}
