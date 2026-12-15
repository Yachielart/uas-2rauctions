@extends('admin.layouts.app')

@section('title', 'Manajemen Barang Lelang - Admin')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Manajemen Barang Lelang</h2>
            <p class="text-muted mb-0">Kelola verifikasi, status lelang, dan daftar barang yang diajukan penjual.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
        </a>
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

    <!-- Filter Status Pills -->
    @php
        $currentRoute = request()->routeIs('admin.barang.*') ? 'admin.barang.index' : 'admin.verifications.index';
    @endphp
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route($currentRoute) }}"
            class="btn btn-sm {{ empty($status) ? 'btn-dark' : 'btn-outline-secondary' }}">
            Semua <span class="badge bg-light text-dark ms-1">{{ $counts['all'] ?? $auctions->total() }}</span>
        </a>
        <a href="{{ route($currentRoute, ['status' => 'pending']) }}"
            class="btn btn-sm {{ $status === 'pending' ? 'btn-warning text-dark fw-semibold' : 'btn-outline-secondary' }}">
            Pending <span class="badge bg-warning text-dark ms-1">{{ $counts['pending'] ?? 0 }}</span>
        </a>
        <a href="{{ route($currentRoute, ['status' => 'approved']) }}"
            class="btn btn-sm {{ $status === 'approved' ? 'btn-success' : 'btn-outline-secondary' }}">
            Approved <span class="badge bg-success ms-1">{{ $counts['approved'] ?? 0 }}</span>
        </a>
        <a href="{{ route($currentRoute, ['status' => 'sold']) }}"
            class="btn btn-sm {{ $status === 'sold' ? 'btn-primary' : 'btn-outline-secondary' }}">
            Sold <span class="badge bg-primary ms-1">{{ $counts['sold'] ?? 0 }}</span>
        </a>
        <a href="{{ route($currentRoute, ['status' => 'rejected']) }}"
            class="btn btn-sm {{ $status === 'rejected' ? 'btn-danger' : 'btn-outline-secondary' }}">
            Rejected <span class="badge bg-danger ms-1">{{ $counts['rejected'] ?? 0 }}</span>
        </a>
    </div>

    <!-- Tabel Data Barang -->
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Item &amp; Photo</th>
                        <th>Seller</th>
                        <th>Starting Price</th>
                        <th>Schedule</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($auctions as $item)
                        @php
                            $imgUrl = \Illuminate\Support\Str::startsWith($item->image, 'frontend/')
                                ? asset($item->image)
                                : asset('storage/' . $item->image);

                            $badgeClass = match ($item->status) {
                                'pending'   => 'bg-warning text-dark',
                                'approved'  => 'bg-success',
                                'sold'      => 'bg-primary',
                                'rejected'  => 'bg-danger',
                                'cancelled' => 'bg-secondary',
                                default     => 'bg-secondary',
                            };
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $imgUrl }}" alt="{{ $item->name }}" class="rounded border"
                                        style="width: 56px; height: 56px; object-fit: cover;">
                                    <div>
                                        <div class="fw-bold">{{ $item->name }}</div>
                                        <small class="text-muted">{{ $item->category }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ '@' . ($item->seller->username ?? '-') }}</td>
                            <td class="fw-semibold">Rp {{ number_format($item->starting_price, 0, ',', '.') }}</td>
                            <td>
                                <small class="d-block">Start: {{ $item->start_time->format('d M Y H:i') }}</small>
                                <small class="d-block text-danger">End: {{ $item->end_time->format('d M Y H:i') }}</small>
                            </td>
                            <td>
                                <span class="badge {{ $badgeClass }} text-uppercase">{{ $item->status }}</span>
                                @if ($item->status === 'sold' && $item->winningBid?->user)
                                    <small class="d-block text-muted mt-1">
                                        Winner: {{ '@' . $item->winningBid->user->username }}
                                    </small>
                                @elseif ($item->status === 'rejected' && $item->admin_note)
                                    <small class="d-block text-danger mt-1" title="{{ $item->admin_note }}">
                                        Note: {{ \Illuminate\Support\Str::limit($item->admin_note, 30) }}
                                    </small>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                @if ($item->status === 'pending')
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
                                @endif

                                <a href="{{ route('admin.verifications.show', $item->id) }}"
                                    class="btn btn-sm btn-outline-primary ms-1">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data barang lelang pada filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $auctions->links() }}</div>
</div>
@endsection