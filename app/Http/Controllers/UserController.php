<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function __construct()
    {
        // Only admin can access user management
        $this->middleware(function ($request, $next) {
            if (auth()->user()->role !== 'admin') {
                abort(403, 'Unauthorized action.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        return view('users.index');
    }

    public function data()
    {
        $users = User::select(['id', 'username', 'name', 'email', 'role', 'created_at', 'updated_at']);

        return DataTables::of($users)
            ->addColumn('role_badge', function ($user) {
                $badgeClass = match($user->role) {
                    'admin' => 'bg-purple',
                    'petugas' => 'bg-primary',
                    'viewer' => 'bg-secondary',
                    default => 'bg-dark'
                };
                return '<span class="badge ' . $badgeClass . '">' . ucfirst($user->role) . '</span>';
            })
            ->addColumn('action', function ($user) {
                $editBtn = '<a href="' . route('users.edit', $user->id) . '" class="btn btn-sm btn-warning" title="Edit">
                    <i class="bi bi-pencil"></i>
                </a>';
                
                $deleteBtn = '';
                if ($user->id !== auth()->id()) {
                    $deleteBtn = '<button type="button" class="btn btn-sm btn-danger" onclick="deleteUser(' . $user->id . ')" title="Hapus">
                        <i class="bi bi-trash"></i>
                    </button>';
                }
                
                return '<div class="btn-group" role="group">' . $editBtn . $deleteBtn . '</div>';
            })
            ->editColumn('created_at', function ($user) {
                return $user->created_at->format('d/m/Y H:i');
            })
            ->rawColumns(['role_badge', 'action'])
            ->make(true);
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users,username|alpha_dash',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
            'role' => 'required|in:admin,petugas,viewer',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'role' => 'required|in:admin,petugas,viewer',
        ]);

        // Only update password if provided
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        // Prevent deleting self
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'Tidak dapat menghapus akun sendiri');
        }

        // Check if user has created berkas or arsip
        $berkasCount = \App\Models\Berkas::where('created_by', $user->id)->count();
        $arsipCount = \App\Models\Arsip::where('created_by', $user->id)->count();

        if ($berkasCount > 0 || $arsipCount > 0) {
            return redirect()->route('users.index')
                ->with('error', 'Tidak dapat menghapus user yang memiliki data berkas atau arsip');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus');
    }
}
