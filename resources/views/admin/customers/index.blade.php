@extends('layouts.main')

@section('css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('content')
    <div class="col-md">
        <div class="card card-action mb-4">
            <div class="card-header">
                <h5 class="card-action-title">Customers</h5>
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
                <form action="{{ route('customers.index') }}" method="GET">
                    <div class="d-flex row">
                        <!-- Search by Name -->
                        <div class="col-md-3 mt-3">
                            <div class="form-group">
                                <input type="search" name="search" class="form-control" placeholder="Search by Name"
                                    value="{{ $filter['search'] ?? '' }}">
                            </div>
                        </div>

                        <!-- Filter by Status -->
                        <div class="col-md-2 mt-3">
                            <select id="status" name="status" class="form-select">
                                <option value="" @selected(($filter['status'] ?? '') == '')>Select Status</option>
                                <option value="1" @selected(($filter['status'] ?? '') == '1')>Active</option>
                                <option value="0" @selected(($filter['status'] ?? '') == '0')>Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-4 mt-3">
                            <button type="submit" class="btn rounded-pill btn-label-danger">
                                <i class="fa-solid fa-filter"></i>
                            </button>
                            <a class="ms-2" href="{{ route('customers.index') }}">
                                <button type="button" class="btn rounded-pill btn-label-primary">
                                    <i class="fa-solid fa-arrows-rotate"></i>
                                </button>
                            </a>
                        </div>

                        @can('customer-add')
                            <div class="col-md-3 mt-3 text-end">
                                <a href="{{ route('customers.create') }}">
                                    <button class="btn rounded-pill btn-primary" type="button">
                                        Add Customer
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
                                        <th class="text-center">Phone</th>
                                        <th class="text-center">Village</th>
                                        <th class="text-center">Note</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($customers as $customer)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>

                                            <td class="text-center">{{ $customer->name }}</td>

                                            <td class="text-center">{{ $customer->phone }}</td>

                                            <td class="text-center">{{ $customer->village }}</td>

                                            <td class="text-center">{{ $customer->note ?? '-' }}</td>

                                            <td class="text-center">
                                                @can('customer-status')
                                                    <form method="POST"
                                                        action="{{ route('customers.changeStatus', $customer->id) }}">
                                                        @csrf
                                                        <label class="switch switch-danger me-0">
                                                            <input type="checkbox" class="switch-input show_confirm"
                                                                @checked($customer->is_active)>
                                                            <span class="switch-toggle-slider">
                                                                <span class="switch-on"><i class="bx bx-check"></i></span>
                                                                <span class="switch-off"><i class="bx bx-x"></i></span>
                                                            </span>
                                                            <span class="switch-label"></span>
                                                        </label>
                                                    </form>
                                                @endcan
                                            </td>

                                            <td class="text-center">
                                                @can('customer-edit')
                                                    <a href="{{ route('customers.edit', $customer->id) }}" target="_blank"
                                                        class="link-primary">
                                                        <i class="bx bx-edit bx-burst-hover bx-sm me-1"></i>
                                                    </a>
                                                @endcan

                                                @can('customer-delete')
                                                    <form style="display:inline-block" method="POST"
                                                        action="{{ route('customers.destroy', $customer->id) }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <a type="button" class="link-danger show_confirm_role">
                                                            <i class="bx bx-trash bx-tada-hover bx-sm text-center"></i>
                                                        </a>
                                                    </form>
                                                @endcan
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
                        @include('layouts.page_records', ['module' => $customers])
                        {{ $customers->appends($_REQUEST)->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>

    @section('scripts')
        <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>

        <script type="text/javascript">
            $('.show_confirm').click(function(event) {
                var form = $(this).closest("form");
                event.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "You are about to change customer status.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, update it!",
                    customClass: {
                        confirmButton: "btn btn-label-success me-3",
                        cancelButton: "btn btn-label-secondary",
                    },
                    buttonsStyling: false,
                }).then(function(result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        </script>
    @endsection

@endsection
