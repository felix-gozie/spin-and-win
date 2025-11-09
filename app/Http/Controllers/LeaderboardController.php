<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class LeaderboardController extends Controller
{
    public function index()
    {
        $players = User::leftJoin('spins', 'users.id', '=', 'spins.user_id')
            ->select('users.id', 'users.name')
            ->selectRaw('
                COUNT(spins.id) as total_spins,
                SUM(CASE WHEN spins.value > 0 THEN 1 ELSE 0 END) as total_wins,
                COALESCE(SUM(spins.value), 0) as earnings
            ')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('earnings')
            ->take(10)
            ->get();

        return view('leaderboard', compact('players'));
    }
}
