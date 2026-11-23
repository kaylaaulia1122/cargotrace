<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::withCount('shipments');

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('company_name', 'like', "%{$s}%");
            });
        }

        $users = $query->orderBy('name')->paginate(12)->withQueryString();

        return view('users.index', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:admin,staff,customer'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);
        AuditLog::record('USER_CREATED', $user, null, [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ]);

        return redirect()->route('users.index')
            ->with('success', "User '{$user->name}' created successfully with role: {$user->role}.");
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:admin,staff,customer'],
        ]);

        // Prevent admin from demoting themselves if they are the only admin
        if ($user->id === auth()->id() && $validated['role'] !== 'admin') {
            return redirect()->route('users.index')
                ->with('error', "You cannot remove your own administrator privileges.");
        }

        $oldRole = $user->role;
        $user->update(['role' => $validated['role']]);

        AuditLog::record('ROLE_CHANGED', $user, ['role' => $oldRole], ['role' => $validated['role']]);

        return redirect()->route('users.index')
            ->with('success', "Role for user '{$user->name}' changed from {$oldRole} to {$validated['role']}.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', "You cannot delete your own account while logged in.");
        }

        if ($user->shipments()->exists() || $user->createdShipments()->exists()) {
            return redirect()->route('users.index')
                ->with('error', "Cannot delete user '{$user->name}' because existing consignments reference this account.");
        }

        $old = $user->toArray();
        $user->delete();
        AuditLog::record('USER_DELETED', $user, $old, null);

        return redirect()->route('users.index')
            ->with('success', "User '{$user->name}' deleted successfully.");
    }
}
