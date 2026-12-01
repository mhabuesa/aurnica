@extends('backend.layouts.app')
@section('title', 'Nav Menu Settings')

@push('style')
    <link rel="stylesheet" href="{{ asset('assets') }}/js/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.15.2/css/selectize.default.min.css"
        integrity="sha512-pTaEn+6gF1IeWv3W1+7X7eM60TFu/agjgoHmYhAfLEU8Phuf6JKiiE8YmsNC0aCgQv4192s4Vai8YZ6VNM6vyQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        #main-container .content {
            padding-top: 0 !important;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid mt-4">
        <div class="row">
            {{-- Add New Data Form --}}
            <div class="col-lg-6 m-auto" id="addMenuField" style="display:none;">
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Add New Menu</h3>
                        <button type="button" id="closeMenuForm" class="btn btn-sm btn-danger">
                            <i class="fas fa-x"></i>
                        </button>
                    </div>
                    <div class="block-content block-content-full overflow-x-auto">
                        <form action="{{ route('admin.navMenu.navItem.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-lg-6 m-auto">
                                    <div class="mb-4">
                                        <label class="form-label" for="name">Name</label>
                                        <input type="text" class="form-control" id="name" name="name"
                                            placeholder="Enter menu name.." value="{{ old('name') }}" required>
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label" for="icon">Icon</label>
                                        <input type="file" class="form-control" id="icon" name="icon" accept="image/*">
                                        @error('icon')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6 m-auto">
                                    <div class="mb-4 text-center">
                                        <img src="" width="150" id="add_icon_preview" alt="Icon preview"
                                            style="display: none;">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-0 text-end">
                                <button type="submit" class="btn btn-primary mt-4">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Data List Table --}}
            <div class="col-lg-10 m-auto mt-2">
                <div class="block block-rounded">
                    @include('backend.navmenu.partials.tab_header')
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Menu List</h3>
                        <button id="addMenu" class="btn btn-sm btn-primary" type="button">
                            <i class="fas fa-plus"></i> Add Menu
                        </button>
                    </div>
                    <div class="block-content block-content-full overflow-x-auto">
                        <table class="table table-bordered table-striped table-vcenter" id="navMenuTable">
                            <thead>
                                <tr>
                                    <th class="text-center">SL</th>
                                    <th>Icon</th>
                                    <th>Menu</th>
                                    <th>Priority</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($navMenus as $key => $menu)
                                    <tr>
                                        <td class="text-center fs-sm">{{ $key + 1 }}</td>
                                       <td class="text-center fs-sm">
                                            @if ($menu->icon)
                                                <img class="rounded" src="{{ asset($menu->icon) }}" alt="Icon" width="50">
                                            @else
                                               <img class="rounded" src="https://placehold.co/500" alt="" width="50">
                                            @endif
                                        </td>
                                        <td class="fw-semibold fs-sm text-capitalize">{{ $menu->name }}</td>
                                        <td class="fw-semibold fs-sm">{{ $menu->priority }}</td>
                                        <td class="fw-semibold fs-sm">
                                            <div class="form-check form-switch text-center">
                                                <input class="form-check-input status-toggle" type="checkbox"
                                                    {{ $menu->status == '1' ? 'checked' : '' }}
                                                    data-id="{{ $menu->id }}" onchange="updateMenuStatus(this)">
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.navMenu.product.assign', $menu->id) }}"
                                                class="border-0 btn btn-sm">
                                                <i class="fa fa-cart-plus text-primary fa-xl"></i>
                                            </a>
                                            <button type="button" class="border-0 btn btn-sm editMenuBtn"
                                                data-id="{{ $menu->id }}" data-name="{{ $menu->name }}"
                                                data-slug="{{ $menu->slug }}"
                                                data-icon="{{ $menu->icon ? asset($menu->icon) : '' }}"
                                                data-priority="{{ $menu->priority }}" title="Edit Menu">
                                                <i class="fa fa-pencil text-secondary fa-xl"></i>
                                            </button>
                                            <button type="button" class="border-0 btn btn-sm"
                                                onclick="deleteMenu(this)" data-id="{{ $menu->id }}"
                                                title="Delete">
                                                <i class="fa fa-trash text-danger fa-xl"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No Data Found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Menu Modal --}}
    <div class="modal fade" id="editMenuModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Menu</h5>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="edit_menu_id">

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" id="edit_name" class="form-control">
                        <small class="text-danger d-none" id="nameError"></small>
                    </div>

                    <div class="mb-3">
                        <label>Slug</label>
                        <input type="text" id="edit_slug" class="form-control">
                        <small class="text-danger d-none" id="slugError"></small>
                    </div>
                    <div class="mb-3">
                        <label for="edit_icon">Icon</label>
                        <input type="file" id="edit_icon" class="form-control" accept="image/*">
                        <small class="text-danger d-none" id="iconError"></small>
                    </div>
                    <div class="mb-3 text-center">
                        <label class="d-block text-start">Preview</label>
                        <img src="" alt="Icon preview" id="edit_preview" width="150" style="display: none;">
                    </div>

                    <div class="mb-3">
                        <label>Priority</label>
                        <input type="number" id="edit_priority" class="form-control">
                        <small class="text-danger d-none" id="priorityError"></small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="closeEditModal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="updateMenuBtn">Update</button>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('footer_scripts')
    <script>
        const csrfToken = $('meta[name="csrf-token"]').attr('content');

        $('#icon').on('change', function() {
            if (!this.files || !this.files[0]) {
                $('#add_icon_preview').hide().attr('src', '');
                return;
            }

            const reader = new FileReader();
            reader.onload = function(event) {
                $('#add_icon_preview').attr('src', event.target.result).show();
            };
            reader.readAsDataURL(this.files[0]);
        });

        // Show / Hide Add Form
        $('#addMenu').on('click', function() {
            $('#addMenuField').slideDown(300);
            $(this).hide();
        });

        $('#closeMenuForm').on('click', function() {
            $('#addMenuField').slideUp(300);
            $('#addMenu').show();
        });

        // Delete Menu Item
        function deleteMenu(button) {
            const id = $(button).data('id');

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (!result.isConfirmed) return;

                let url = "{{ route('admin.navMenu.navItem.destroy', ':id') }}".replace(':id', id);

                $.ajax({
                    url: url,
                    type: 'DELETE',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    success: function(data) {
                        if (data.success) {
                            showToast(data.message, "success");
                            $(button).closest('tr').remove();
                        } else {
                            showToast(data.message || 'Could not delete', "error");
                        }
                    },
                    error: function(xhr) {
                        let msg = xhr.responseJSON?.message || 'Something went wrong';
                        showToast("An error occurred: " + msg, "error");
                    }
                });
            });
        }

        // Update Menu Status
        function updateMenuStatus(element) {
            Swal.fire({
                title: "Are you sure?",
                text: "Will update status",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, update it!"
            }).then((result) => {
                if (!result.isConfirmed) {
                    element.checked = !element.checked;
                    return;
                }

                updateMenuStatusAjax(element);
            });
        }

        function updateMenuStatusAjax(element) {
            const id = $(element).data('id');
            let url = "{{ route('admin.navMenu.navItem.status.update', ':id') }}".replace(':id', id);

            $.ajax({
                url: url,
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                success: function(data) {
                    if (data.success) {
                        showToast(data.message, "success");
                    } else {
                        element.checked = !element.checked;
                        showToast(data.message || 'Failed to update status', "error");
                    }
                },
                error: function(xhr) {
                    element.checked = !element.checked;
                    let msg = xhr.responseJSON?.message || 'Something went wrong';
                    showToast(msg, "error");
                }
            });
        }

        // Edit menu fields and icon
        function resetEditErrors() {
            $('#nameError, #slugError, #iconError, #priorityError').addClass('d-none').text('');
            $('#edit_name, #edit_slug, #edit_icon, #edit_priority').removeClass('is-invalid');
        }

        $(document).on('click', '.editMenuBtn', function() {
            $('#edit_menu_id').val($(this).data('id'));
            $('#edit_name').val($(this).data('name'));
            $('#edit_slug').val($(this).data('slug'));
            $('#edit_priority').val($(this).data('priority'));
            $('#edit_icon').val('');

            const icon = $(this).data('icon');
            if (icon) {
                $('#edit_preview').attr('src', icon).show();
            } else {
                $('#edit_preview').hide().attr('src', '');
            }

            resetEditErrors();
            $('#editMenuModal').modal('show');
        });

        $('#edit_icon').on('change', function() {
            if (!this.files || !this.files[0]) {
                return;
            }

            const reader = new FileReader();
            reader.onload = function(event) {
                $('#edit_preview').attr('src', event.target.result).show();
            };
            reader.readAsDataURL(this.files[0]);
        });

        $(document).on('input change', '#edit_name, #edit_slug, #edit_icon, #edit_priority', function() {
            resetEditErrors();
        });

        $(document).on('click', '#closeEditModal', function() {
            resetEditErrors();
            $('#editMenuModal').modal('hide');
        });

        $(document).on('click', '#updateMenuBtn', function() {
            const formData = new FormData();
            formData.append('_token', csrfToken);
            formData.append('id', $('#edit_menu_id').val());
            formData.append('name', $('#edit_name').val().trim());
            formData.append('slug', $('#edit_slug').val().trim());
            formData.append('priority', $('#edit_priority').val());

            const iconFile = $('#edit_icon')[0].files[0];
            if (iconFile) {
                formData.append('icon', iconFile);
            }

            resetEditErrors();

            $.ajax({
                url: "{{ route('admin.navMenu.navItem.update') }}",
                type: "POST",
                dataType: "json",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('#updateMenuBtn').prop('disabled', true).text('Updating...');
                },
                success: function(res) {
                    if (res.errors) {
                        if (res.errors.name) {
                            $('#nameError').removeClass('d-none').text(res.errors.name[0]);
                            $('#edit_name').addClass('is-invalid');
                        }
                        if (res.errors.slug) {
                            $('#slugError').removeClass('d-none').text(res.errors.slug[0]);
                            $('#edit_slug').addClass('is-invalid');
                        }
                        if (res.errors.icon) {
                            $('#iconError').removeClass('d-none').text(res.errors.icon[0]);
                            $('#edit_icon').addClass('is-invalid');
                        }
                        if (res.errors.id) {
                            showToast(res.errors.id[0], 'error');
                        }
                        if (res.errors.priority) {
                            $('#priorityError').removeClass('d-none').text(res.errors.priority[0]);
                            $('#edit_priority').addClass('is-invalid');
                        }
                        return;
                    }

                    if (res.success) {
                        $('#editMenuModal').modal('hide');
                        showToast(res.message || 'Menu updated successfully.', 'success');
                        window.location.reload();
                    } else {
                        showToast(res.message || 'Could not update menu.', 'error');
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON || {};
                    if (response.errors) {
                        Object.keys(response.errors).forEach(function(field) {
                            const error = response.errors[field][0];
                            if (field === 'id') {
                                showToast(error, 'error');
                                return;
                            }

                            const errorId = field === 'icon' ? '#iconError' : `#${field}Error`;
                            const inputId = field === 'icon' ? '#edit_icon' : `#edit_${field}`;
                            if ($(errorId).length) {
                                $(errorId).removeClass('d-none').text(error);
                                $(inputId).addClass('is-invalid');
                            } else {
                                showToast(error, 'error');
                            }
                        });
                        return;
                    }

                    const msg = response.message || 'Something went wrong while updating.';
                    showToast(msg, 'error');
                },
                complete: function() {
                    $('#updateMenuBtn').prop('disabled', false).text('Update');
                }
            });
        });
    </script>

    @if ($errors->any())
        <script>
            $(document).ready(function() {
                $('#addMenuField').show();
                $('#addMenu').hide();
            });
        </script>
    @endif
@endpush
