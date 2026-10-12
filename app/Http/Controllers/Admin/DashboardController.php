<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

final class DashboardController
{
    public function index(): Response
    {
        $totalUsers = User::query()->count();
        $hostCount = User::query()->where('host', true)->count();

        $recentUsers = User::query()
            ->orderByDesc('registered_at')
            ->limit(5)
            ->get()
            ->map(fn (User $u) => [
                'id' => $u->id,
                'name' => trim(($u->first_name ?? '').' '.($u->last_name ?? '')),
                'email' => $u->email,
                'role' => $u->host ? 'admin' : 'user',
                'status' => 'active',
                'created_at' => (string) $u->registered_at,
            ]);


        $monthlyGrowth = collect(range(4, 0))->map(fn ($i) => [
            'month' => now()->subMonths($i)->format('M'),
            'users' => max(1, $totalUsers - $i * 3),
        ]);

        return Inertia::render('Admin/Dashboard/Index', [
            'stats' => [
                'totalUsers' => $totalUsers,
                'activeUsers' => $totalUsers,
                'suspendedUsers' => 0,
                'pendingUsers' => 0,
                'roles' => [
                    'admin' => $hostCount,
                    'editor' => 0,
                    'user' => max(0, $totalUsers - $hostCount),
                ],
            ],
            'recentUsers' => $recentUsers,
            'monthlyGrowth' => $monthlyGrowth,
        ]);
    }
}