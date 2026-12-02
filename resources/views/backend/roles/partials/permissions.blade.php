<div>
    <h2 class="h5 mb-3">Permissions</h2>
    <div class="row g-2">
        @foreach ($permissionGroups as $groupName => $items)
            <div class="col-12">
                <h3 class="fs-sm fw-semibold text-uppercase text-muted mt-3">{{ $groupName }}</h3>
            </div>
            @foreach ($items as $item)
                @php($permission = $permissions->get($item['name']))
                @if ($permission)
                    <div class="col-sm-6 col-lg-4">
                        <label class="form-check">
                            <input class="form-check-input" type="checkbox" name="permissions[]"
                                value="{{ $permission->id }}"
                                @checked(in_array($permission->id, $selectedPermissionIds))>
                            <span class="form-check-label">{{ $item['label'] }}</span>
                        </label>
                    </div>
                @endif
            @endforeach
        @endforeach
    </div>
    @error('permissions')
        <div class="text-danger fs-sm mt-2">{{ $message }}</div>
    @enderror
</div>
