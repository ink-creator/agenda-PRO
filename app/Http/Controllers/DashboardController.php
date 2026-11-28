<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $categoryCounts = $user->contacts()
            ->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $stats = [
            'total_contacts' => $categoryCounts->sum(),
            'pessoal' => (int) ($categoryCounts['Pessoal'] ?? 0),
            'trabalho' => (int) ($categoryCounts['Trabalho'] ?? 0),
            'outros' => (int) ($categoryCounts['Outros'] ?? 0),
        ];

        if ($user->role === 'admin') {
            $stats += [
                'total_users' => User::count(),
                'active_users' => User::where('active', true)->count(),
                'pending_users' => User::where('active', false)->count(),
            ];
        }

        return view('dashboard', compact('stats'));
    }
}
