@extends('backend.layouts.app')

@section('title', 'Role Management System')

@section('content')
    <div class="content">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center py-3">
            <div>
                <h1 class="h3 fw-bold mb-1">Role Management System</h1>
                <p class="text-muted mb-0">Review roles and assign them to admin users.</p>
            </div>
            @can('roles.manage')
                <a class="btn btn-primary mt-3 mt-md-0" href="{{ route('admin.roles.create') }}">
                    <i class="fa fa-plus me-1"></i> Create role
                </a>
            @endcan
        </div>

        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Roles</h3>
            </div>
            <div class="block-content">
                <div class="table-responsive">
                    <table class="table table-vcenter">
                        <thead>
                            <tr>
                                <th>Role name</th>
                                <th>Permissions</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($roles as $role)
                                <tr>
                                    <td>
                                        <span class="fw-semibold">{{ $role->name }}</span>
                                        @if ($role->name === 'Super Admin')
                                            <span class="badge bg-warning text-dark ms-2">Protected</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($role->name === 'Super Admin')
                                            All registered permissions
                                        @else
                                            {{ $role->permissions_count }}
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($role->name === 'Super Admin')
                                            <span class="text-muted">Managed through CLI</span>
                                        @else
                                            <div class="d-inline-flex flex-wrap justify-content-end gap-2">
                                                @can('roles.manage')
                                                    <a class="btn btn-sm btn-alt-primary"
                                                        href="{{ route('admin.roles.edit', $role) }}">
                                                        <i class="fa fa-pen me-1"></i> Edit
                                                    </a>
                                                    <form method="POST" action="{{ route('admin.roles.destroy', $role) }}"
                                                        onsubmit="return confirm('Delete this role? Users assigned to it will lose these permissions.')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-alt-danger" type="submit">Delete</button>
                                                    </form>
                                                @endcan
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center py-4" colspan="3">No roles have been created yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @can('roles.assign')
            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Assign roles to users</h3>
                </div>
                <div class="block-content">
                    <div class="table-responsive">
                        <table class="table table-vcenter">
                            <thead>
                                <tr>
                                    <th>Admin user</th>
                                    <th>Current role</th>
                                    <th>Assign role</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    @php($isProtectedUser = $user->hasRole('Super Admin'))
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $user->name }}</div>
                                            <div class="fs-sm text-muted">{{ $user->email }}</div>
                                        </td>
                                        <td>{{ $user->roles->pluck('name')->join(', ') ?: 'No role' }}</td>
                                        <td>
                                            @if ($isProtectedUser || $user->id === auth()->id())
                                                <span class="text-muted">
                                                    {{ $isProtectedUser ? 'Protected Super Admin' : 'Your own role cannot be changed here' }}
                                                </span>
                                            @else
                                                <form class="d-flex gap-2" method="POST"
                                                    action="{{ route('admin.roles.users.assign-role', $user) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <select class="form-select" name="role_id"
                                                        aria-label="Role for {{ $user->name }}">
                                                        <option value="">No role</option>
                                                        @foreach ($assignableRoles as $role)
                                                            <option value="{{ $role->id }}"
                                                                @selected($user->roles->contains('id', $role->id))>
                                                                {{ $role->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <button class="btn btn-alt-primary" type="submit">Save</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $users->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endcan
    </div>
@endsection
