@extends('layouts.main')

@section('css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/tagify/tagify.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/bootstrap-select/bootstrap-select.css') }}" />
@endsection

@section('content')

    {{-- Content Start --}}
    <div class="row">
        <!-- Select2 -->
        <div class="col-12">
            <div class="card mb-4">
                <h5 class="card-header"> {{ strtoupper($roleWithPermissions->name) }} Permissions </h5>
                <div class="card-body">
                    <div class="row">

                        <form action="{{ route('roles.update', $roleWithPermissions->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            {{-- Not Super admin --}}
                            @if ($roleWithPermissions->id != 1)
                                <div class="row">
                                    @foreach ($modules as $key => $value)
                                        <div class="col-md-4 mb-4">
                                            <div class="text-body h4 mb-0">{{ getModuleDisplayName($value) }}
                                            </div>

                                            @forelse ($permissions as $permission)
                                                @if ($value == explode('-', $permission->name)[0])
                                                    <div class="mt-2">
                                                        <input class="form-check-input me-1" type="checkbox"
                                                            id="permission{{ $permission->id }}" name="permission[]"
                                                            value="{{ $permission->id }}" @checked(in_array($permission->id, $assignedPermissionIds))>
                                                        <label class="form-check-label"
                                                            for="permission{{ $permission->id }}">{{ $permission->title }}</label>
                                                    </div>
                                                @endif
                                            @empty
                                                <div class="alert alert-danger mt-3" role="alert">
                                                    No records found!
                                                </div>
                                            @endforelse
                                        </div>
                                    @endforeach
                                </div>
                                <div class="pt-4">
                                    <button type="submit"
                                        class="btn btn-label-primary me-sm-3 me-1">{{ __('Save') }}</button>
                                    <a href="{{ route('roles.show', $roleWithPermissions->id) }}">
                                        <button type="button" class="btn btn-label-danger">{{ __('Reset') }}</button>
                                    </a>
                                </div>
                            @else
                                <div class="alert alert-primary mt-3" role="alert">
                                    {{ __('Super admin is Granted with all the permissions by default') }}
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Select2 -->
    </div>
    {{-- Content End --}}

    @section('scripts')
        <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>

        <script src="{{ asset('assets/js/forms-typeahead.js') }}"></script>
        <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
        <script src="{{ asset('assets/vendor/libs/tagify/tagify.js') }}"></script>

        <script src="{{ asset('assets/vendor/libs/bloodhound/bloodhound.js') }}"></script>

        <script src="{{ asset('assets/js/forms-selects.js') }}"></script>
        <script src="{{ asset('assets/js/forms-tagify.js') }}"></script>
        <script src="{{ asset('assets/js/forms-typeahead.js') }}"></script>
    @endsection
@endsection
