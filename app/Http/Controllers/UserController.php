<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display list of users and staff management.
     */
    public function index(Request $request): View|RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak: Menu ini khusus Administrator.');
        }

        $query = User::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->orderBy('id', 'desc')->paginate(12)->withQueryString();

        $stats = [
            'total_staff' => User::whereIn('role', ['admin', 'operator', 'manager'])->count(),
            'total_operator' => User::where('role', 'operator')->count(),
            'total_admin' => User::where('role', 'admin')->count(),
            'total_customer' => User::where('role', 'customer')->count(),
        ];

        return view('users.index', compact('users', 'stats'));
    }

    /**
     * Store new internal staff member.
     */
    public function store(Request $request): RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak: Hanya Administrator yang dapat mendaftarkan staf baru.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'role' => 'required|string|in:operator,admin,manager',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        $roleLabel = match($user->role) {
            'admin' => 'Administrator',
            'operator' => 'Staf Operasional Logistik',
            'manager' => 'Manajer Operasional',
            default => 'Staf',
        };

        return redirect()->route('users.index')->with('success', "Akun {$roleLabel} ({$user->name}) berhasil didaftarkan secara resmi ke sistem!");
    }
}
