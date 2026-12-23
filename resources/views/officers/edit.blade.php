@extends('layouts.app')

@section('title', 'Edit Officer')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header"><h1 class="h4 mb-0">Edit Officer</h1></div>
            <div class="card-body">
                <form method="POST" action="{{ route('officers.update', $officer) }}">
                    @csrf
                    @method('PUT')
                    @include('officers._form')
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('officers.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection