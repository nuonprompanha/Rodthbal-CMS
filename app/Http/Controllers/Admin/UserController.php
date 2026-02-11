<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:user.view'])->only(['index']);
        $this->middleware(['permission:user.view'])->only(['required']);
        $this->middleware(['permission:user.view'])->only(['suspended']);
        $this->middleware(['permission:user.create'])->only(['store']);
        $this->middleware(['permission:user.update'])->only(['update']);
        $this->middleware(['permission:user.delete'])->only(['destroy']);
        $this->middleware(['permission:user.update'])->only(['approve']);
    }

    public function index(): View
    {
        $users = User::with(['department', 'roles', 'permissions'])
            ->orderBy('name')
            ->get();

        return view('Admin.users.index', [
            'users' => $users,
            'departments' => Department::orderBy('name')->get(),
            'roles' => Role::orderBy('name')->get(),
            'permissions' => Permission::with('roles')->orderBy('name')->get(),
        ]);
    }

    public function store(UserStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $isApproved = array_key_exists('is_approved', $data)
            ? filter_var($data['is_approved'], FILTER_VALIDATE_BOOLEAN)
            : false;

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'department_id' => $data['department_id'] ?? null,
            'password' => Hash::make($data['password']),
            'is_approved' => $isApproved,
            'approved_at' => $isApproved ? now() : null,
        ]);

        if (!empty($data['roles'])) {
            $user->syncRoles($data['roles']);
        }

        if (!empty($data['permissions'])) {
            $user->syncPermissions($data['permissions']);
        }

        return redirect()->route('Admin.users.index')->with('success', 'User created.');
    }

    public function update(UserUpdateRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'department_id' => $data['department_id'] ?? null,
        ];

        if (array_key_exists('is_approved', $data)) {
            $payload['is_approved'] = filter_var($data['is_approved'], FILTER_VALIDATE_BOOLEAN);

            // Preserve the first approval timestamp so we can distinguish suspended accounts.
            $payload['approved_at'] = $payload['is_approved']
                ? now()
                : $user->approved_at;
        }

        if (!empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);

        $user->syncRoles($data['roles'] ?? []);
        $user->syncPermissions($data['permissions'] ?? []);

        return redirect()->route('Admin.users.index')->with('success', 'User updated.');
    }

    public function required(): View
    {
        $pendingUsers = User::with(['department'])->where('is_approved', false)->orderBy('created_at')->get();

        return view('Admin.users.user-required', [
            'pendingUsers' => $pendingUsers,
        ]);
    }

    public function suspended(): View
    {
        $suspendedUsers = User::with(['department'])
            ->where('is_approved', false)
            ->whereNotNull('approved_at')
            ->orderByDesc('updated_at')
            ->get();

        return view('Admin.users.user-suspent', [
            'suspendedUsers' => $suspendedUsers,
        ]);
    }

    public function approve(User $user): RedirectResponse
    {
        $user->update([
            'is_approved' => true,
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'User approved successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if (auth()->id() === $user->id) {
            return redirect()->route('Admin.users.index')->with('success', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('Admin.users.index')->with('success', 'User deleted.');
    }
}
