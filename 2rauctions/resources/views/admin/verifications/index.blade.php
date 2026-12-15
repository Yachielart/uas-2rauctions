@extends('admin.layouts.app')

@section('title', 'Auction Verification - Admin')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Pending Auction Verifications</h2>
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
                            <th>Item &amp; Photo</th>
                            <th>Seller</th>
                            <th>Starting Price</th>
                            <th>Schedule</th>
                            <th class="text-end">Verification Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($auctions as $item)
                            @php
                                $imgUrl = \Illuminate\Support\Str::startsWith($item->image, 'frontend/')
                                    ? asset($item->image)
                                    : asset('storage/' . $item->image);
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
                                <td>{{ '@' . $item->seller->username }}</td>
                                <td class="fw-semibold">Rp {{ number_format($item->starting_price, 0, ',', '.') }}</td>
                                <td>
                                    <small class="d-block">Start: {{ $item->start_time->copy()->timezone('Asia/Jakarta')->format('d M Y H:i') }}</small>
                                    <small class="d-block text-danger">End:
                                        {{ $item->end_time->copy()->timezone('Asia/Jakarta')->format('d M Y H:i') }}</small>
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('admin.verifications.approve', $item->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                    </form>
                                    <a href="{{ route('admin.verifications.show', $item->id) }}"
                                        class="btn btn-sm btn-outline-primary me-1">
                                        Detail
                                    </a>
                                    <form action="{{ route('admin.verifications.reject', $item->id) }}" method="POST"
                                        class="d-inline ms-1"
                                        onsubmit="var note = prompt('Rejection reason:'); if(!note) return false; this.querySelector('[name=admin_note]').value = note;">
                                        @csrf
                                        <input type="hidden" name="admin_note" value="">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Reject</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No pending auctions waiting for
                                    verification.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">{{ $auctions->links() }}</div>
    </div>
@endsection
