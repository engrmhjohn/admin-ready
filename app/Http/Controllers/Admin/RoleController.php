<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:role-view', ['only' => ['index']]);
        $this->middleware('permission:role-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:role-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:role-delete', ['only' => ['destroy']]);
        $this->middleware('permission:role-show-permissions', ['only' => ['showPermissionsForm']]);
        $this->middleware('permission:role-assign-permissions', ['only' => ['assignPermissions']]);
    }

    public function index()
    {
        $roles = Role::with('permissions')->get();
        return view('admin.roles.index', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name',
        ]);

        Role::create(['name' => $request->name]);

        return redirect()->route('roles.index')->with('success', 'Role created successfully.');
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name,'.$role->id,
        ]);

        $role->update(['name' => $request->name]);

        return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        if ($role->users()->exists()) {
            return redirect()->back()->with('error', 'The role "' . $role->name . '" cannot be deleted because it is currently assigned to one or more users.');
        }
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Role deleted successfully.');
    }

    public function showPermissionsForm(Role $role)
    {
        $permissions = Permission::all()->groupBy(function ($item) {
            $parts = explode('-', $item->name);
            $compound = $parts[0] . '-' . ($parts[1] ?? '');
            $knownCompounds = ['warehouse-shift', 'product-group', 'current-stock', 'stock-in'];
            $group = in_array($compound, $knownCompounds) ? $compound : $parts[0];
            return str_replace('-', ' ', $group);
        });

        return view('admin.roles.assign-permission', compact('role', 'permissions'));
    }

    public function assignPermissions(Request $request, Role $role)
    {
        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role->syncPermissions($request->permissions ?? []);

        return redirect()->route('roles.index')->with('success', 'Permissions assigned successfully.');
    }
}
