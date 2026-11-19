<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display users available for administration.
     */
    public function index(): View
    {
        $users = User::query()
            ->whereKeyNot(auth()->id())
            ->orderBy('name')
            ->get();

        return view('admin.users', compact('users'));
    }

    /**
     * Toggle a user's active status.
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->is(auth()->user())) {
            return back()->with('error', 'O administrador logado não pode desativar a própria conta.');
        }

        $user->update(['active' => ! $user->active]);

        return back()->with('success', 'Status do usuário atualizado com sucesso.');
    }
}
