@extends('backend.layouts.app')

@section('title', 'Edit Role')

@section('content')
    <div class="content">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center py-3">
            <div>
                <h1 class="h3 fw-bold mb-1">Edit role: {{ $role->name }}</h1>
                <p class="text-muted mb-0">Update the role name and its assigned permissions.</p>
            </div>
            <a class="btn btn-alt-secondary mt-3 mt-md-0" href="{{ route('admin.roles.index') }}">
                <i class="fa fa-arrow-left me-1"></i> Role Management
            </a>
        </div>

        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Role details and permissions</h3>
            </div>
            <div class="block-content">
                <form method="POST" action="{{ route('admin.roles.update', $role) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-4 col-lg-6">
                        <label class="form-label" for="role-name">Role name</label>
                        <input class="form-control" id="role-name" name="name"
                            value="{{ old('name', $role->name) }}" maxlength="100" required>
                        @error('name')
                            <div class="text-danger fs-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    @include('backend.roles.partials.permissions', [
                        'selectedPermissionIds' => old('permissions', $role->permissions->pluck('id')->all()),
                    ])

                    <div class="mt-4">
                        <button class="btn btn-primary" type="submit">Save role changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
