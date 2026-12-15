@extends('admin.layouts.app')

@section('title', 'Data Barang - E-Auction Admin')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.barang.index') }}"
                class="btn btn-sm {{ empty($status) ? 'btn-dark' : 'btn-outline-secondary' }}">
                Semua ({{ $counts['all'] ?? $auctions->total() }})
            </a>
            <a href="{{ route('admin.barang.index', ['status' => 'pending']) }}"
                class="btn btn-sm {{ ($status ?? '') === 'pending' ? 'btn-warning' : 'btn-outline-warning' }}">
                Pending ({{ $counts['pending'] ?? 0 }})
            </a>
            <a href="{{ route('admin.barang.index', ['status' => 'approved']) }}"
                class="btn btn-sm {{ ($status ?? '') === 'approved' ? 'btn-primary' : 'btn-outline-primary' }}">
                Approved ({{ $counts['approved'] ?? 0 }})
            </a>
            <a href="{{ route('admin.barang.index', ['status' => 'sold']) }}"
                class="btn btn-sm {{ ($status ?? '') === 'sold' ? 'btn-success' : 'btn-outline-success' }}">
                Sold ({{ $counts['sold'] ?? 0 }})
            </a>
            <a href="{{ route('admin.barang.index', ['status' => 'rejected']) }}"
                class="btn btn-sm {{ ($status ?? '') === 'rejected' ? 'btn-danger' : 'btn-outline-danger' }}">
                Rejected ({{ $counts['rejected'] ?? 0 }})
            </a>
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

    <div class="table-card-custom">
        <div class="table-header-control">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" id="barangSearchInput" class="table-search-input"
                    placeholder="Search item, seller, or category...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-custom" id="barangTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Seller</th>
                        <th>Item Info</th>
                        <th>Category</th>
                        <th>Starting Price</th>
                        <th>End Time</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($auctions as $auction)
                        @php
                            $imgUrl = \Illuminate\Support\Str::startsWith($auction->image, 'frontend/')
                                ? asset($auction->image)
                                : asset('storage/' . $auction->image);
                            $sellerName = $auction->seller->name ?? ($auction->seller->username ?? '-');
                            $sellerHandle = '@' . ($auction->seller->username ?? '-');
                        @endphp
                        <tr>
                            <td class="table-order-id">#{{ $auction->id }}</td>
                            <td>
                                <div class="table-user-cell">
                                    <div>
                                        <div class="table-user-name">{{ $sellerName }}</div>
                                        <div class="table-user-sub">{{ $sellerHandle }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="table-user-cell">
                                    <img src="{{ $imgUrl }}" alt="{{ $auction->name }}" class="table-user-avatar"
                                        onerror="this.src='{{ asset('admin/assets/images/avatar.png') }}'">
                                    <div>
                                        <div class="table-product-name">{{ $auction->name }}</div>
                                        @if ($auction->status === 'sold' && $auction->winningBid?->user)
                                            <div class="table-user-sub">Winner: {{ '@' . $auction->winningBid->user->username }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $auction->category }}</td>
                            <td class="table-amount">Rp {{ number_format($auction->starting_price, 0, ',', '.') }}</td>
                            <td>{{ $auction->end_time?->format('d M Y, H:i') ?? '-' }}</td>
                            <td>
                                @if ($auction->status === 'sold')
                                    <span class="badge-table success">
                                        Sold · {{ strtoupper($auction->payment_status ?? 'unpaid') }}
                                    </span>
                                @elseif ($auction->status === 'approved')
                                    <span class="badge-table success">Approved</span>
                                @elseif ($auction->status === 'pending')
                                    <span class="badge-table warning">Pending</span>
                                @elseif ($auction->status === 'rejected')
                                    <span class="badge-table danger">Rejected</span>
                                @else
                                    <span class="badge-table">{{ ucfirst($auction->status) }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center align-items-center gap-1">
                                    @if ($auction->status === 'pending')
                                        <form action="{{ route('admin.verifications.approve', $auction->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm py-1 px-2">Approve</button>
                                        </form>
                                        <button type="button" class="btn btn-danger btn-sm py-1 px-2"
                                            data-bs-toggle="modal" data-bs-target="#rejectModal-{{ $auction->id }}">
                                            Reject
                                        </button>
                                    @endif
                                    <a href="{{ route('auctions.show', $auction->id) }}" class="table-btn-action" title="View auction">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Belum ada data barang lelang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer-control">
            <span class="table-pagination-info">
                Showing {{ $auctions->firstItem() ?? 0 }} to {{ $auctions->lastItem() ?? 0 }} of {{ $auctions->total() }} entries
            </span>
            <div>
                {{ $auctions->links() }}
            </div>
        </div>
    </div>

    @foreach ($auctions as $auction)
        @if ($auction->status === 'pending')
            <div class="modal fade" id="rejectModal-{{ $auction->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('admin.verifications.reject', $auction->id) }}" method="POST" class="modal-content">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Tolak Lelang: {{ $auction->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <label for="admin_note_{{ $auction->id }}" class="form-label">Alasan Penolakan</label>
                            <textarea name="admin_note" id="admin_note_{{ $auction->id }}" rows="3" class="form-control" required
                                placeholder="Masukkan alasan penolakan lelang..."></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">Tolak Lelang</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endforeach

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const input = document.getElementById('barangSearchInput');
            const rows = document.querySelectorAll('#barangTable tbody tr');

            if (!input || !rows.length) return;

            input.addEventListener('input', function () {
                const q = this.value.toLowerCase().trim();
                rows.forEach(function (row) {
                    if (row.querySelector('td[colspan]')) return;
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(q) ? '' : 'none';
                });
            });
        });
    </script>
@endsection