<?php

namespace App\Http\Controllers;

use App\Models\PointLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LeaderboardController extends Controller
{
    public function index(Request $request): View
    {
        $allTime = User::where('role', 'student')
            ->withCount('badges')
            ->orderByDesc('xp')
            ->take(25)
            ->get(['id', 'name', 'avatar', 'xp', 'level', 'streak']);

        $weekly = PointLog::query()
            ->select('user_id', DB::raw('SUM(points) as weekly_xp'))
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('user_id')
            ->orderByDesc('weekly_xp')
            ->with('user:id,name,avatar,xp,level,streak,role')
            ->take(25)
            ->get()
            ->filter(fn ($row) => $row->user && $row->user->role === 'student')
            ->values();

        $myRank = null;
        if ($user = $request->user()) {
            $myRank = User::where('role', 'student')
                ->where('xp', '>', $user->xp)
                ->count() + 1;
        }

        return view('pages.leaderboard', compact('allTime', 'weekly', 'myRank'));
    }
}
