@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="card">
        <div class="card-body">
            <h1 class="h3">Welcome, {{ auth()->user()->name }}</h1>
            <p>Officer Management System</p>
            <a href="{{ route('officers.index') }}" class="btn btn-primary">Manage Officers</a>
            <a href="{{ route('departments.index') }}" class="btn btn-outline-primary">Manage Departments</a>
        </div>
    </div>
@endsection