@extends('layouts.AdminLTE')
@section('title', 'Manage Users | Rodthbal Kromchomnoum CMS')
@section('sidebar')
    @include('layouts.admin-sidebar')
@endsection

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h3 class="mb-0">Manage Users</h3>
                </div>
                <div class="col-sm-6 text-end">
                    <ol class="breadcrumb float-sm-end mb-0">
                        <li class="breadcrumb-item"><a href="/Admin">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Users</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row g-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title mb-0">User Accounts</h3>
                            <div class="card-tools">
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createUserModal">
                                    <i class="fa-solid fa-circle-plus"></i> Add User
                                </button>
                            </div>
                        </div>
                        <div class="card-body table-responsive">
                            <table id="DataTable1" class="table table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Department</th>
                                        <th>Status</th>
                                        <th>Roles</th>
                                        <th>Permissions</th>
                                        <th class="text-center" width="10%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                        <tr>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td>{{ $user->department?->name ?? '-' }}</td>
                                            <td>
                                                @if($user->is_approved)
                                                    <span class="badge text-bg-success">Approved</span>
                                                @else
                                                    <span class="badge text-bg-warning">Pending</span>
                                                @endif
                                            </td>
                                            <td>{{ $user->roles->pluck('name')->join(', ') ?: '-' }}</td>
                                            <td>{{ $user->permissions->pluck('name')->join(', ') ?: '-' }}</td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editUserModal-{{ $user->id }}">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <form action="{{ route('Admin.users.destroy', $user) }}" method="POST" class="d-inline delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger" type="submit"><i class="fa-solid fa-trash-can"></i></button>
                                                </form>
                                            </td>
                                        </tr>

                                        <div class="modal fade" id="editUserModal-{{ $user->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <form action="{{ route('Admin.users.update', $user) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Edit {{ $user->name }}</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row g-3">
                                                                <div class="col-md-6">
                                                                    <label class="form-label">Name</label>
                                                                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label class="form-label">Email</label>
                                                                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label class="form-label">Department</label>
                                                                    <select name="department_id" class="form-select">
                                                                        <option value="">No department</option>
                                                                        @foreach($departments as $department)
                                                                            <option value="{{ $department->id }}" @selected(old('department_id', $user->department_id) == $department->id)>{{ $department->name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label class="form-label">Account Status</label>
                                                                    <select name="is_approved" class="form-select">
                                                                        <option value="1" @selected(old('is_approved', $user->is_approved) == true)>Approved</option>
                                                                        <option value="0" @selected(old('is_approved', $user->is_approved) == false)>Pending</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label class="form-label">New Password (optional)</label>
                                                                    <input type="password" name="password" class="form-control" autocomplete="new-password">
                                                                    <small class="text-muted">Leave blank to keep current password.</small>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label class="form-label">Confirm Password</label>
                                                                    <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label class="form-label">Roles</label>
                                                                    <select name="roles[]" class="form-select" multiple>
                                                                        @php $userRoles = $user->roles->pluck('name')->toArray(); @endphp
                                                                        @foreach($roles as $role)
                                                                            <option value="{{ $role->name }}" @selected(in_array($role->name, old('roles', $userRoles)))>{{ ucfirst($role->name) }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div class="col-12">
                                                                    <label class="form-label">Permissions</label>
                                                                    <select name="permissions[]" class="form-select" multiple>
                                                                        @php $userPerms = $user->permissions->pluck('name')->toArray(); @endphp
                                                                        @foreach($permissions as $permission)
                                                                            <option value="{{ $permission->name }}" @selected(in_array($permission->name, old('permissions', $userPerms)))>{{ $permission->name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    <small class="text-muted">If no permissions are selected, role defaults apply.</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary">Save changes</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <h3 class="card-title mb-0">Departments</h3>
                            <span class="ms-3 badge text-bg-secondary">{{ $departments->count() }}</span>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('Admin.departments.store') }}" method="POST" class="mb-3">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label">Department name</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Description (optional)</label>
                                    <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-success w-100">Add Department</button>
                            </form>

                            <div class="table-responsive">
                                <table class="table table-sm align-middle">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th class="text-center" width="15%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($departments as $department)
                                            <tr>
                                                <td>{{ $department->name }}</td>
                                                <td class="text-center">
                                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editDepartmentModal-{{ $department->id }}">Edit</button>
                                                    <form action="{{ route('Admin.departments.destroy', $department) }}" method="POST" class="d-inline delete-form">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>

                                            <div class="modal fade" id="editDepartmentModal-{{ $department->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <form action="{{ route('Admin.departments.update', $department) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Edit Department</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Name</label>
                                                                    <input type="text" name="name" class="form-control" value="{{ old('name', $department->name) }}" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Description</label>
                                                                    <textarea name="description" class="form-control" rows="3">{{ old('description', $department->description) }}</textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                <button type="submit" class="btn btn-primary">Save changes</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <h3 class="card-title mb-0">Roles</h3>
                            <span class="ms-3 badge text-bg-secondary">{{ $roles->count() }}</span>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('Admin.roles.store') }}" method="POST" class="mb-3">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label">Role name</label>
                                    <input type="text" name="role_name" class="form-control" value="{{ old('role_name') }}" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Permissions (optional)</label>
                                    <select name="role_permissions[]" class="form-select" multiple>
                                        @foreach($permissions as $permission)
                                            <option value="{{ $permission->name }}" @selected(collect(old('role_permissions', []))->contains($permission->name))>{{ $permission->name }}</option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Permissions can be adjusted later.</small>
                                </div>
                                <button type="submit" class="btn btn-success w-100">Add Role</button>
                            </form>

                            <div class="table-responsive">
                                <table class="table table-sm align-middle">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Permissions</th>
                                            <th class="text-center" width="15%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($roles as $role)
                                            <tr>
                                                <td>{{ $role->name }}</td>
                                                <td>{{ $role->permissions->pluck('name')->join(', ') ?: '-' }}</td>
                                                <td class="text-center">
                                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editRoleModal-{{ $role->id }}">Edit</button>
                                                    <form action="{{ route('Admin.roles.destroy', $role) }}" method="POST" class="d-inline delete-form">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>

                                            <div class="modal fade" id="editRoleModal-{{ $role->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <form action="{{ route('Admin.roles.update', $role) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Edit Role</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Name</label>
                                                                    <input type="text" name="role_name" class="form-control" value="{{ old('role_name', $role->name) }}" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Permissions</label>
                                                                    @php $rolePerms = $role->permissions->pluck('name')->toArray(); @endphp
                                                                    <select name="role_permissions[]" class="form-select" multiple>
                                                                        @foreach($permissions as $permission)
                                                                            <option value="{{ $permission->name }}" @selected(in_array($permission->name, old('role_permissions', $rolePerms)))>{{ $permission->name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                <button type="submit" class="btn btn-primary">Save changes</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <h3 class="card-title mb-0">Permissions</h3>
                            <span class="ms-3 badge text-bg-secondary">{{ $permissions->count() }}</span>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('Admin.permissions.store') }}" method="POST" class="mb-3">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label">Permission name</label>
                                    <input type="text" name="permission_name" class="form-control" value="{{ old('permission_name') }}" required>
                                </div>
                                <button type="submit" class="btn btn-success w-100">Add Permission</button>
                            </form>

                            <div class="table-responsive">
                                <table class="table table-sm align-middle">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Roles</th>
                                            <th class="text-center" width="15%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($permissions as $permission)
                                            <tr>
                                                <td>{{ $permission->name }}</td>
                                                <td>{{ $permission->roles->pluck('name')->join(', ') ?: '-' }}</td>
                                                <td class="text-center">
                                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editPermissionModal-{{ $permission->id }}">Edit</button>
                                                    <form action="{{ route('Admin.permissions.destroy', $permission) }}" method="POST" class="d-inline delete-form">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>

                                            <div class="modal fade" id="editPermissionModal-{{ $permission->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <form action="{{ route('Admin.permissions.update', $permission) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Edit Permission</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Name</label>
                                                                    <input type="text" name="permission_name" class="form-control" value="{{ old('permission_name', $permission->name) }}" required>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                <button type="submit" class="btn btn-primary">Save changes</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('Admin.users.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Department</label>
                            <select name="department_id" class="form-select">
                                <option value="">No department</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>{{ $department->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required autocomplete="new-password">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Roles</label>
                            <select name="roles[]" class="form-select" multiple>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" @selected(collect(old('roles', []))->contains($role->name))>{{ ucfirst($role->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Permissions</label>
                            <select name="permissions[]" class="form-select" multiple>
                                @foreach($permissions as $permission)
                                    <option value="{{ $permission->name }}" @selected(collect(old('permissions', []))->contains($permission->name))>{{ $permission->name }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Leave empty to rely on role permissions.</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create User</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
