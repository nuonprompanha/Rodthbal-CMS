<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:permission.create'])->only(['store']);
        $this->middleware(['permission:permission.update'])->only(['update']);
        $this->middleware(['permission:permission.delete'])->only(['destroy']);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'permission_name' => ['required', 'string', 'max:255', 'unique:permissions,name'],
        ]);

        Permission::create([
            'name' => $data['permission_name'],
            'guard_name' => 'web',
        ]);

        return redirect()->route('Admin.users.index')->with('success', 'Permission created.');
    }

    public function update(Request $request, Permission $permission): RedirectResponse
    {
        $data = $request->validate([
            'permission_name' => ['required', 'string', 'max:255', Rule::unique('permissions', 'name')->ignore($permission->id)],
        ]);

        $permission->update(['name' => $data['permission_name']]);

        return redirect()->route('Admin.users.index')->with('success', 'Permission updated.');
    }

    public function destroy(Permission $permission): RedirectResponse
    {
        $permission->delete();

        return redirect()->route('Admin.users.index')->with('success', 'Permission deleted.');
    }
}
