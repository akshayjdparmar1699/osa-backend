@extends('layouts.main')

@section('css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('content')

    {{-- Add Role Modal --}}

    <div class="modal fade" id="addNewRoleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addRoleModalId">Add Role</h5>
                </div>
                <div class="modal-body">
                    <form action="{{ route('roles.store') }}" method="POST" id="addRoleForm" class="needs-validation"
                        novalidate>
                        @csrf <div class="row">
                            <div class="col mb-3">
                                <label for="nameBasic" class="form-label">Role Name</label>
                                <input type="text" id="name" name="name" class="form-control"
                                    placeholder="Enter Name">
                                @error('name')
                                    <span class="invalid-feedback" role="alert" style="display:block;">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
                </form>
            </div>
        </div>
    </div>
    {{-- /Add Role Modal --}}


    <div class="col-md">
        <div class="card card-action mb-4">
            <div class="card-header">
                <h5 class="card-action-title">Roles</h5>
                <div class="card-action-element">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="card-expand">
                                <i class="tf-icons bx bx-fullscreen"></i>
                            </a>
                        </li>

                        <li class="list-inline-item">
                            <a href="javascript:void(0);" class="card-collapsible">
                                <i class="tf-icons bx bx-chevron-up"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card-body">

                <form action="#" method="GET">
                    <div class="d-flex row">
                        <div class="col-md-3 mt-3">
                            <div class="form-group">
                                <div class="position-relative has-icon-left">
                                    <input type="search" name="search" class="form-control"
                                        placeholder="Search by Role Name" value="{{ $search ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mt-3">
                            <button type="submit" class="btn rounded-pill btn-label-danger">
                                <i class="fa-solid fa-filter"></i>
                            </button>
                            <a class="ms-2" href="{{ route('roles.index') }}">
                                <button type="button" class="btn rounded-pill btn-label-primary">
                                    <i class="fa-solid fa-arrows-rotate"></i>
                                </button>
                            </a>
                        </div>

                        @can('role-add')
                            <div class="col-md-3 mt-3 text-end">
                                <button class="btn rounded-pill btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#addNewRoleModal" tabindex="0" type="button">
                                    <span>
                                        <span class="d-lg-inline-block">
                                            Add Role
                                        </span>
                                    </span>
                                </button>
                            </div>
                        @endcan
                    </div>
                </form>

                <div class="row mt-4">
                    <div class="card-content collapse show">
                        <div class="table-responsive">
                            <table id="dataTable" class="table table-bordered table-responsive-lg">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">Role Id</th>
                                        <th class="text-center">Role Name</th>
                                        <th class="text-center">@sortablelink('created_at', 'Created At')</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($roles as $role)
                                        <tr>
                                            <input type="hidden" class="serviceUpdateId" value="{{ $role->id }}">
                                            <td class="text-center">
                                                {{ $loop->iteration }}
                                            </td>
                                            <td class="text-center">
                                                {{ $role->id }}
                                            </td>
                                            <td class="text-center">
                                                {{ $role->name }}
                                            </td>
                                            <td class="text-center">
                                                {{ $role->created_at }}
                                            </td>
                                            <td colspan="3" class="text-center ml-2">
                                                {{-- <a href="#" class="link-success" target="_blank">
                                                    <i class="bx bx-receipt bx-tada-hover bx-sm me-1"></i>
                                                </a> --}}
                                                @if ($role->id != 1)
                                                    @can('role-permissionEdit')
                                                        <a href="{{ route('roles.show', $role->id) }}" target="_blank"
                                                            class="link-primary">
                                                            <i class="bx bx-check-shield bx-spin-hover bx-sm me-1"></i>
                                                        </a>
                                                    @endcan

                                                    @can('role-delete')
                                                        <form style="display:inline-block" method="POST"
                                                            action="{{ route('roles.destroy', $role->id) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <a type="button" class="link-danger show_confirm_role">
                                                                <i class="bx bx-trash bx-tada-hover bx-sm text-center"></i>
                                                            </a>
                                                        </form>
                                                    @endcan
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12" class="text-center">
                                                <div class="alert alert-danger mt-3" role="alert">
                                                    No records found!
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        @include('layouts.page_records', [
                            'module' => $roles,
                        ])
                        {{ $roles->appends($_REQUEST)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- / Content -->

    @section('scripts')
        <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>

        <script type="text/javascript">
            $('.show_confirm_role').click(function(event) {
                var form = $(this).closest("form");
                event.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: !0,
                    confirmButtonText: "Yes, delete it!",
                    customClass: {
                        confirmButton: "btn btn-primary me-3",
                        cancelButton: "btn btn-label-secondary",
                    },
                    buttonsStyling: !1,
                }).then(function(result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        </script>
    @endsection
@endsection
