@extends('layouts.main')

@section('content')
    <div class="row">
        <!-- Outer Class -->
        <div class="col-12">
            <div class="card">
                <h5 class="card-header">Edit Customer</h5>
                <div class="card-body">

                    <form action="{{ route('customers.update', $customer->id) }}"
                        class="row g-3 fv-plugins-bootstrap5 fv-plugins-framework" method="POST">

                        @csrf
                        @method('PUT')

                        <!-- Personal Details -->
                        <div class="col-12">
                            <h6 class="fw-normal">Details</h6>
                            <hr class="mt-0">
                        </div>

                        <!-- Name -->
                        <div class="col-md-4 fv-plugins-icon-container">
                            <small class="text-light fw-semibold d-block">Name</small>
                            <div class="input-group input-group-merge mt-2">
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $customer->name) }}" placeholder="Customer Name" required>
                                <span class="input-group-text">
                                    <i class="bx bx-user"></i>
                                </span>
                            </div>
                            @error('name')
                                <span class="fv-plugins-message-container invalid-feedback" style="display:block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div class="col-md-4 fv-plugins-icon-container">
                            <small class="text-light fw-semibold d-block">Phone</small>
                            <div class="input-group input-group-merge mt-2">
                                <input type="tel" name="phone" class="form-control"
                                    value="{{ old('phone', $customer->phone) }}" pattern="[0-9]{10}"
                                    placeholder="e.g. 9876543210" required>
                                <span class="input-group-text">
                                    <i class="bx bx-phone"></i>
                                </span>
                            </div>
                            @error('phone')
                                <span class="fv-plugins-message-container invalid-feedback" style="display:block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Village -->
                        <div class="col-md-4 fv-plugins-icon-container">
                            <small class="text-light fw-semibold d-block">Village</small>
                            <div class="input-group input-group-merge mt-2">
                                <input type="text" name="village" class="form-control"
                                    value="{{ old('village', $customer->village) }}" placeholder="Village name" required>
                                <span class="input-group-text">
                                    <i class="bx bx-home"></i>
                                </span>
                            </div>
                            @error('village')
                                <span class="fv-plugins-message-container invalid-feedback" style="display:block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Note -->
                        <div class="col-md-12 fv-plugins-icon-container">
                            <small class="text-light fw-semibold d-block">Note</small>
                            <div class="input-group input-group-merge mt-2">
                                <textarea name="note" rows="3" class="form-control" placeholder="Optional note...">{{ old('note', $customer->note) }}</textarea>
                                <span class="input-group-text">
                                    <i class="bx bx-edit"></i>
                                </span>
                            </div>
                            @error('note')
                                <span class="fv-plugins-message-container invalid-feedback" style="display:block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="pt-4">
                            <button type="submit" class="btn btn-primary me-sm-3 me-1">Update</button>

                            <a href="{{ route('customers.index') }}">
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
