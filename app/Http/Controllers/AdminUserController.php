<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Allows administrators to list registered users and remove accounts.
 */
class AdminUserController extends Controller
{
    /**
     * Display a paginated list of registered users.
     */
    public function index(): View
    {
        $users = User::query()
            ->orderByDesc('is_admin')
            ->latest('id')
            ->paginate(10);

        return view('admin.users.index', [
            'users' => $users,
        ]);
    }

    /**
     * Remove a registered user account from MySQL.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        // Prevent an admin from deleting their own currently active account
        if ($request->user()->id === $user->id) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'You cannot delete your own active administrator account.');
        }

        $deletedEmail = $user->email;
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Removed user account ({$deletedEmail}).");
    }
}