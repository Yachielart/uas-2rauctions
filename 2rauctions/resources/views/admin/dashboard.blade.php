@extends('admin.layouts.app')

@section('title', 'Admin Dashboard - 2RAuctions')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Admin Dashboard</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.verifications.index') }}" class="btn btn-success">Auction Approvals ({{ $pendingAuctions }})</a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Manage Users</a>
            <a href="{{ route('home') }}" class="btn btn-outline-dark">View Storefront</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-warning shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Pending Approval</div>
                    <h3 class="fw-bold text-warning mb-0">{{ $pendingAuctions }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-success shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Active Auctions</div>
                    <h3 class="fw-bold text-success mb-0">{{ $activeAuctions }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-primary shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Sold Auctions ({{ $paidAuctions }} Paid)</div>
                    <h3 class="fw-bold text-primary mb-0">{{ $soldAuctions }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-secondary shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Users ({{ $blockedUsers }} Blocked)</div>
                    <h3 class="fw-bold mb-0">{{ $totalUsers }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
            <span>Latest Pending Auction Submissions</span>
            <a href="{{ route('admin.verifications.index') }}" class="btn btn-sm btn-link">View All &rarr;</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Item</th>
                        <th>Seller</th>
                        <th>Starting Price</th>
                        <th>End Time</th>
                        <th class="text-end">Quick Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestPending as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->name }} <span class="badge bg-light text-dark border">{{ $item->category }}</span></td>
                            <td>{{ '@' . ($item->seller->username ?? '-') }}</td>
                            <td>Rp {{ number_format($item->starting_price, 0, ',', '.') }}</td>
                            <td>{{ $item->end_time->format('d M Y, H:i') }}</td>
                            <td class="text-end text-nowrap">
                                <form action="{{ route('admin.verifications.approve', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                </form>
                                <form action="{{ route('admin.verifications.reject', $item->id) }}" method="POST" class="d-inline ms-1"
                                    onsubmit="var note = prompt('Alasan penolakan:'); if(!note) return false; this.querySelector('[name=admin_note]').value = note;">
                                    @csrf
                                    <input type="hidden" name="admin_note" value="">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Reject</button>
                                </form>
                                <a href="{{ route('admin.verifications.show', $item->id) }}" class="btn btn-sm btn-outline-primary ms-1">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No pending auction submissions.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection