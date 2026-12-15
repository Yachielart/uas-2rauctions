@extends('admin.layouts.app')

@section('title', 'Auction Winners - Admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Auction Winners</h2>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">&larr; Back to Dashboard</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Auction Item</th>
                        <th>Seller</th>
                        <th>Winner</th>
                        <th>Winning Bid</th>
                        <th>Payment</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($winners as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->name }}</td>
                            <td>{{ '@' . ($item->seller->username ?? '-') }}</td>
                            <td>
                                @if ($item->winningBid && $item->winningBid->user)
                                    <span class="fw-semibold text-success">{{ $item->winningBid->user->name }}</span>
                                    <small class="d-block text-muted">{{ $item->winningBid->user->email }}</small>
                                @else
                                    <span class="text-muted">No winner</span>
                                @endif
                            </td>
                            <td class="fw-bold">Rp {{ number_format($item->winningBid->amount ?? $item->starting_price, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $item->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ strtoupper($item->payment_status ?? 'UNPAID') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No completed auctions with winners yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $winners->links() }}</div>
</div>
@endsection