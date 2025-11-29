@extends('layouts.main')

@section('css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('content')
    <div class="col-md">
        <div class="card card-action mb-4">
            <div class="card-header">
                <h5 class="card-action-title">Admin Users</h5>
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
                <form action="{{ route('users.index') }}" method="GET">
                    <div class="d-flex row">
                        <div class="col-md-3 mt-3">
                            <div class="form-group">
                                <div class="position-relative has-icon-left">
                                    <input type="search" name="search" class="form-control" placeholder="Search by Name"
                                        value="{{ $search ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mt-3">
                            <button type="submit" class="btn rounded-pill btn-label-danger">
                                <i class="fa-solid fa-filter"></i>
                            </button>
                            <a class="ms-2" href="{{ route('users.index') }}">
                                <button type="button" class="btn rounded-pill btn-label-primary">
                                    <i class="fa-solid fa-arrows-rotate"></i>
                                </button>
                            </a>
                        </div>

                        @can('user-add')
                            <div class="col-md-3 mt-3 text-end">
                                <a href="{{ route('users.create') }}">
                                    <button class="btn rounded-pill btn-primary" tabindex="0" type="button">
                                        <span>
                                            <span class="d-lg-inline-block">
                                                Add Admin User
                                            </span>
                                        </span>
                                    </button>
                                </a>
                            </div>
                        @endcan
                    </div>
                </form>

                <div class="row mt-4">
                    <div class="card-content collapse show">
                        <div class="table-responsive">
                            <table class="table table-bordered table-responsive-lg">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">Name</th>
                                        <th class="text-center">Email</th>
                                        <th class="text-center">Role</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Phone</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($adminUsers as $adminUser)
                                        <tr>
                                            <input type="hidden" class="serviceUpdateId" value="{{ $adminUser->id }}">
                                            <td class="text-center">
                                                {{ $loop->iteration }}
                                            </td>
                                            <td class="text-center">
                                                {{ $adminUser->name }}
                                            </td>
                                            <td class="text-center">
                                                {{ $adminUser->email }}
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-label-primary me-1">
                                                    {{ strtoupper($adminUser->roles[0]->name) }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                @can('user-status')
                                                    <form method="POST"
                                                        action="{{ route('users.changeStatus', $adminUser->id) }}">
                                                        @csrf
                                                        <label class="switch switch-danger me-0">
                                                            <input type="checkbox" class="switch-input show_confirm"
                                                                @checked($adminUser->is_active) @disabled($adminUser->roles[0]->id == 1)>
                                                            <span class="switch-toggle-slider">
                                                                <span class="switch-on">
                                                                    <i class="bx bx-check"></i>
                                                                </span>
                                                                <span class="switch-off">
                                                                    <i class="bx bx-x"></i>
                                                                </span>
                                                            </span>
                                                            <span class="switch-label"></span>
                                                        </label>
                                                    </form>
                                                @endcan
                                            </td>
                                            <td class="text-center">
                                                {{ $adminUser->phone ?? '-' }}
                                            </td>
                                            <td colspan="3" class="text-center ml-2">
                                                @if ($adminUser->roles[0]->id != 1)
                                                    @can('user-edit')
                                                        <a href="{{ route('users.edit', $adminUser->id) }}" target="_blank"
                                                            class="link-primary">
                                                            <i class="bx bx-edit bx-burst-hover bx-sm me-1"></i>
                                                        </a>
                                                    @endcan

                                                    @can('user-delete')
                                                        <form style="display:inline-block" method="POST"
                                                            action="{{ route('users.destroy', $adminUser->id) }}">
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
                            'module' => $adminUsers,
                        ])
                        {{ $adminUsers->appends($_REQUEST)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- / Content -->

    @section('scripts')
        <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>

        <script type="text/javascript">
            $('.show_confirm').click(function(event) {
                var form = $(this).closest("form");
                event.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "If you disable this employee then he/she will not be able to send message in slack.",
                    icon: "warning",
                    showCancelButton: !0,
                    confirmButtonText: "Yes, update it!",
                    customClass: {
                        confirmButton: "btn btn-label-success me-3",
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
