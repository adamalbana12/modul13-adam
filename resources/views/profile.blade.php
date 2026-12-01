@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">My Profile</h5>
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>Nama:</strong> {{ $user?->name }}</p>
                <p class="mb-0"><strong>Email:</strong> {{ $user?->email }}</p>
            </div>
        </div>

        @include('default')
    </div>
@endsection
