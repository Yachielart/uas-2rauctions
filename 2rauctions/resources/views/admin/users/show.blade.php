@extends('admin.layouts.app')

@section('title', 'User Details - Admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">User Profile: {{ $user->name }}</h2>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Back to Users</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <p><strong>Username:</strong> {{ '@' . $user->username }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Status:</strong> {{ $user->is_blocked ? 'Blocked (' . $user->block_reason . ')' : 'Active' }}</p>
            <p><strong>Total Listed Auctions:</strong> {{ $user->auctions_count ?? 0 }}</p>
            <p class="mb-0"><strong>Total Bids Placed:</strong> {{ $user->bids_count ?? 0 }}</p>
        </div>
    </div>
</div>
@endsection