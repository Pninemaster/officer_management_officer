@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card">
            <div class="card-header text-center"><h1 class="h4 mb-0">Register Form</h1></div>
            <div class="card-body">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    @foreach (['name' => ['Name', 'text'], 'email' => ['Email address', 'email'], 'password' => ['Password', 'password']] as $field => [$label, $type])
                        <div class="mb-3">
                            <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                            <input type="{{ $type }}" id="{{ $field }}" name="{{ $field }}"
                                   class="form-control @error($field) is-invalid @enderror"
                                   value="{{ $type === 'password' ? '' : old($field) }}" required>
                            @error($field)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach

                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection