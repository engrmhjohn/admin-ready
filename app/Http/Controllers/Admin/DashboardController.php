<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isDown = file_exists(storage_path('framework/down'));

        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('status', true)->count(),
            'inactive_users' => User::where('status', false)->count(),
            'verified_users' => User::whereNotNull('email_verified_at')->count(),
            'superadmins' => User::where('is_superadmin', true)->count(),
            'new_this_month' => User::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count(),
            'total_roles' => Role::count(),
        ];

        $recentUsers = User::with(['roles'])->latest()->take(6)->get();

        // Chart Data: New registrations over the last 6 months
        $monthlyLabels = [];
        $monthlyCounts = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyLabels[] = $date->format('M Y');

            $monthlyCounts[] = User::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        }

        // Role Breakdown Stats
        $roleBreakdown = Role::withCount('users')->get()->map(fn ($role) => [
            'name' => $role->name,
            'count' => $role->users_count,
        ])->sortByDesc('count')->values();

        return view('admin.dashboard', compact(
            'isDown',
            'stats',
            'recentUsers',
            'user',
            'monthlyLabels',
            'monthlyCounts',
            'roleBreakdown'
        ));
    }
}
