@extends('layouts.main')

@section('content')
    <div class="row">
        <!-- Outer Class -->
        <div class="col-12">
            <div class="card">
                <h5 class="card-header">Add Admin User</h5>
                <div class="card-body">
                    <form action="{{ route('users.store') }}" class="row g-3 fv-plugins-bootstrap5 fv-plugins-framework"
                        method="POST">
                        @csrf

                        <!-- Personal Details -->
                        <div class="col-12">
                            <h6 class="fw-normal">Details</h6>
                            <hr class="mt-0">
                        </div>

                        <div class="col-md-4 fv-plugins-icon-container">
                            <small class="text-light fw-semibold d-block">Name</small>
                            <div class="input-group input-group-merge mt-2">
                                <input type="text" name="name" id="name" class="form-control" placeholder="Name"
                                    value="{{ old('name') }}" required>
                                <span class="input-group-text">
                                    <i class="bx bx-user"></i>
                                </span>
                            </div>
                            @error('name')
                                <span class="fv-plugins-message-container invalid-feedback" role="alert"
                                    style="display:block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            @if (session('error'))
                                <span class="invalid-feedback" role="alert" style="display:block;">
                                    <strong>{{ session('error') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="col-md-4 fv-plugins-icon-container">
                            <small class="text-light fw-semibold d-block">Email</small>
                            <div class="input-group input-group-merge mt-2">
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                                    placeholder="{{ 'example@' . strtolower(env('APP_NAME')) . '.com' }}" required>
                                <span class="input-group-text">
                                    <i class="bx bx-mail-send"></i>
                                </span>
                            </div>
                            @error('email')
                                <span class="fv-plugins-message-container invalid-feedback" role="alert"
                                    style="display:block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            @if (session('error'))
                                <span class="invalid-feedback" role="alert" style="display:block;">
                                    <strong>{{ session('error') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="col-md-4 fv-plugins-icon-container">
                            <small class="text-light fw-semibold d-block">Phone</small>
                            <div class="input-group input-group-merge mt-2">
                                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                                    class="form-control" pattern="[0-9]{10}" placeholder="e.g. 9988776655" required>
                                <span class="input-group-text">
                                    <i class="bx bx-phone"></i>
                                </span>
                            </div>
                            @error('phone')
                                <span class="fv-plugins-message-container invalid-feedback" role="alert"
                                    style="display:block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            @if (session('error'))
                                <span class="invalid-feedback" role="alert" style="display:block;">
                                    <strong>{{ session('error') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="col-md-4 fv-plugins-icon-container">
                            <small class="text-light fw-semibold d-block">Role</small>
                            <div class="input-group input-group-merge mt-2">
                                <select id="role" name="role" class="form-select">
                                    <option value="0">
                                        Select Role
                                    </option>
                                    @foreach ($roles as $key => $value)
                                        <option value="{{ $value }}" @selected(old('role') == $value)>
                                            {{ strtoupper($key) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('role')
                                <span class="fv-plugins-message-container invalid-feedback" role="alert"
                                    style="display:block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            @if (session('error'))
                                <span class="invalid-feedback" role="alert" style="display:block;">
                                    <strong>{{ session('error') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="col-md-4 form-password-toggle">
                            <small class="text-light fw-semibold d-block">Password</small>
                            <div class="input-group input-group-merge mt-2">
                                <input class="form-control" type="password" name="password" placeholder="············">
                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                            @error('password')
                                <span class="fv-plugins-message-container invalid-feedback" role="alert"
                                    style="display:block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            @if (session('error'))
                                <span class="invalid-feedback" role="alert" style="display:block;">
                                    <strong>{{ session('error') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="col-md-4 form-password-toggle">
                            <small class="text-light fw-semibold d-block">Confirm Password</small>
                            <div class="input-group input-group-merge mt-2">
                                <input class="form-control" type="password" name="password_confirmation"
                                    placeholder="············">
                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                            @error('password_confirmation')
                                <span class="fv-plugins-message-container invalid-feedback" role="alert"
                                    style="display:block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            @if (session('error'))
                                <span class="invalid-feedback" role="alert" style="display:block;">
                                    <strong>{{ session('error') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                            <a href="{{ route('users.index') }}">
                                <button type="button" class="btn btn-label-secondary">Cancel</button>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /Outer Class -->
    </div>
@endsection
