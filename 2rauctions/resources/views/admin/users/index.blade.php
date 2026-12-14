@extends('admin.layouts.app')

@section('title', 'User Management - Admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Registered Users</h2>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">&larr; Back to Dashboard</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Account Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                        <tr>
                            <td class="fw-semibold">{{ $u->name }}</td>
                            <td>{{ '@' . $u->username }}</td>
                            <td>{{ $u->email }}</td>
                            <td><span class="badge bg-light text-dark border">{{ strtoupper($u->role) }}</span></td>
                            <td>
                                @if ($u->is_blocked)
                                    <span class="badge bg-danger">Blocked</span>
                                    <small class="d-block text-muted">Reason: {{ $u->block_reason }}</small>
                                @else
                                    <span class="badge bg-success">Active</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if (!$u->isAdmin() && !$u->is_blocked)
                                    <form action="{{ route('admin.users.block', $u->id) }}" method="POST" class="d-inline"
                                        onsubmit="var reason = prompt('Enter permanent ban reason:'); if(!reason) return false; this.querySelector('[name=block_reason]').value = reason;">
                                        @csrf
                                        <input type="hidden" name="block_reason" value="">
                                        <button type="submit" class="btn btn-sm btn-danger">Block User</button>
                                    </form>
                                @else
                                    <small class="text-muted">{{ $u->isAdmin() ? 'Protected' : 'Locked' }}</small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No registered users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $users->links() }}</div>
</div>
@endsection