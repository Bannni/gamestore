<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Jika user biasa, redirect ke home
        if (!$user->isAdmin()) {
            return redirect('/')->with('info', 'Welcome back!');
        }
        
        // Jika admin, tampilkan dashboard admin
        $stats = [
            'totalGames' => Game::count(),
            'totalRevenue' => Game::sum('price'),
            'totalUsers' => User::count(),
            'totalReviews' => Review::count(),
            'recentGames' => Game::latest()->take(5)->get()
        ];

        return view('admin.dashboard', $stats);
    }
}