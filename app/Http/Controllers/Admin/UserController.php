<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:user-view')->only(['index']);
        $this->middleware('permission:user-create')->only(['create', 'store']);
        $this->middleware('permission:user-edit')->only(['edit', 'update']);
        $this->middleware('permission:user-delete')->only(['destroy']);
        $this->middleware('permission:user-toggle')->only(['toggleStatus', 'toggleEmailVerification']);
        $this->middleware('permission:user-restore')->only(['restore']);
        $this->middleware('permission:user-trashed')->only(['trashed']);
    }

    public function index()
    {
        $users = User::with(['roles'])->get();
        $roles = Role::all();
        return view('admin.users.index', compact('users', 'roles'));
    }

    public function trashed()
    {
        $users = User::onlyTrashed()->with(['roles'])->get();
        $roles = Role::all();
        return view('admin.users.trashed', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|numeric',
            'password' => 'required|string|min:8',
            'status' => 'required|boolean',
            'roles' => 'required|array',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'status' => $request->status,
            'email_verified_at' => now(),
        ]);

        $user->syncRoles($request->roles);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,'.$user->id,
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'phone' => 'nullable|numeric',
            'roles' => 'required|array',
        ]);

        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'phone' => $request->phone,
        ];

        $user->update($data);
        $user->syncRoles($request->roles);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }

    public function toggleStatus(User $user)
    {
        $user->update(['status' => !$user->status]);
        return redirect()->route('users.index')->with('success', 'User status updated successfully.');
    }

    public function toggleEmailVerification(User $user)
    {
        $user->update([
            'email_verified_at' => $user->hasVerifiedEmail() ? null : now(),
        ]);
        return redirect()->route('users.index')->with('success', 'Email verification status updated successfully.');
    }

    public function restore($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();
        return redirect()->route('users.index')->with('success', 'User restored successfully.');
    }

    public function impersonate(User $user)
    {
        if (!auth()->user()->is_superadmin) {
            return redirect()->route('users.index')->with('error', 'Only superadmin can impersonate users.');
        }

        if ($user->is_superadmin) {
            return redirect()->route('users.index')->with('error', 'Cannot impersonate another superadmin.');
        }

        session(['impersonator_id' => auth()->id()]);
        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Now viewing as ' . $user->name);
    }

    public function leaveImpersonation()
    {
        $impersonatorId = session('impersonator_id');
        if (!$impersonatorId) {
            return redirect()->route('dashboard');
        }

        $impersonator = User::findOrFail($impersonatorId);
        session()->forget('impersonator_id');
        Auth::login($impersonator);

        return redirect()->route('users.index')->with('success', 'Switched back to admin.');
    }
}
