<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleManagementController extends Controller
{
    private const SUPER_ADMIN_ROLE = 'Super Admin';

    public function index(Request $request)
    {
        $roles = Role::query()
            ->where('guard_name', 'web')
            ->withCount('permissions')
            ->orderBy('name')
            ->get();

        $assignableRoles = $roles->reject(
            fn (Role $role) => $role->name === self::SUPER_ADMIN_ROLE
        );
        $users = $request->user()->can('roles.assign')
            ? User::query()
                ->select('id', 'name', 'email')
                ->with('roles')
                ->orderBy('name')
                ->paginate(25)
            : null;

        return view('backend.roles.index', compact('roles', 'users', 'assignableRoles'));
    }

    public function create()
    {
        return view('backend.roles.create', $this->permissionFormData());
    }

    public function edit(Role $role)
    {
        abort_unless($role->guard_name === 'web', 404);
        abort_if($role->name === self::SUPER_ADMIN_ROLE, 403);

        return view('backend.roles.edit', array_merge(
            $this->permissionFormData(),
            ['role' => $role->load('permissions')]
        ));
    }

    public function store(Request $request)
    {
        $request->merge(['name' => trim((string) $request->input('name'))]);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::notIn([self::SUPER_ADMIN_ROLE]),
                Rule::unique('roles', 'name')->where('guard_name', 'web'),
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'distinct', 'exists:permissions,id'],
        ]);

        $role = Role::create([
            'name' => trim($validated['name']),
            'guard_name' => 'web',
        ]);

        $role->syncPermissions($this->selectedPermissions($validated['permissions'] ?? []));

        return redirect()->route('admin.roles.index')->with('success', 'Role created successfully.');
    }

    public function update(Request $request, Role $role)
    {
        abort_unless($role->guard_name === 'web', 404);
        abort_if($role->name === self::SUPER_ADMIN_ROLE, 403);

        $request->merge(['name' => trim((string) $request->input('name'))]);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::notIn([self::SUPER_ADMIN_ROLE]),
                Rule::unique('roles', 'name')->where('guard_name', 'web')->ignore($role->id),
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'distinct', 'exists:permissions,id'],
        ]);

        $role->update(['name' => trim($validated['name'])]);
        $role->syncPermissions($this->selectedPermissions($validated['permissions'] ?? []));

        return redirect()->route('admin.roles.index')->with('success', 'Role and permissions updated successfully.');
    }

    public function destroy(Role $role)
    {
        abort_unless($role->guard_name === 'web', 404);
        abort_if($role->name === self::SUPER_ADMIN_ROLE, 403);

        $role->delete();

        return back()->with('success', 'Role deleted successfully.');
    }

    public function assignUserRole(Request $request, User $user)
    {
        abort_if($user->id === $request->user()->id || $user->hasRole(self::SUPER_ADMIN_ROLE), 403);

        $validated = $request->validate([
            'role_id' => ['nullable', 'integer', 'exists:roles,id'],
        ]);

        $role = isset($validated['role_id'])
            ? Role::query()
                ->where('guard_name', 'web')
                ->whereKey($validated['role_id'])
                ->where('name', '!=', self::SUPER_ADMIN_ROLE)
                ->firstOrFail()
            : null;

        $user->syncRoles($role ? [$role] : []);

        return back()->with('success', 'User role updated successfully.');
    }

    private function selectedPermissions(array $permissionIds)
    {
        return Permission::query()
            ->where('guard_name', 'web')
            ->whereIn('name', array_keys(config('admin_permissions', [])))
            ->whereIn('id', $permissionIds)
            ->get();
    }

    private function permissionFormData(): array
    {
        $permissions = Permission::query()
            ->where('guard_name', 'web')
            ->whereIn('name', array_keys(config('admin_permissions', [])))
            ->orderBy('name')
            ->get()
            ->keyBy('name');

        $permissionGroups = collect(config('admin_permissions', []))
            ->map(fn (array $metadata, string $name) => ['name' => $name] + $metadata)
            ->groupBy('group');

        return compact('permissions', 'permissionGroups');
    }
}
