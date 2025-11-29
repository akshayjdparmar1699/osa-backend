@extends('layouts.main')

@section('css')
    <style>
        span {
            display: inline-block;
            vertical-align: middle;
            line-height: normal;
        }
    </style>
@endsection

@section('content')
    <div class="d-flex h-100 align-items-center justify-content-center">
        <h1 style="color: #5a8dee">Welcome to {{ env('APP_NAME') }} Managment </h1>
    </div>
@section('scripts')
@endsection
@endsection
