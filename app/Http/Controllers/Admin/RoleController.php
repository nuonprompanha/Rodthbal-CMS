<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:role.create'])->only(['store']);
        $this->middleware(['permission:role.update'])->only(['update']);
        $this->middleware(['permission:role.delete'])->only(['destroy']);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'role_name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'role_permissions' => ['nullable', 'array'],
            'role_permissions.*' => ['string', Rule::exists('permissions', 'name')],
        ]);

        $role = Role::create(['name' => $data['role_name']]);
        $role->syncPermissions($data['role_permissions'] ?? []);

        return redirect()->route('Admin.users.index')->with('success', 'Role created.');
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $data = $request->validate([
            'role_name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->ignore($role->id)],
            'role_permissions' => ['nullable', 'array'],
            'role_permissions.*' => ['string', Rule::exists('permissions', 'name')],
        ]);

        $role->update(['name' => $data['role_name']]);
        $role->syncPermissions($data['role_permissions'] ?? []);

        return redirect()->route('Admin.users.index')->with('success', 'Role updated.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->name === 'Super Admin') {
            return redirect()->route('Admin.users.index')->with('success', 'Protected role cannot be deleted.');
        }

        $role->delete();

        return redirect()->route('Admin.users.index')->with('success', 'Role deleted.');
    }
}
