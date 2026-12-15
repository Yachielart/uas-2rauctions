@extends('admin.layouts.app')

@section('title', 'Detail Barang Lelang - Admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Detail Barang Lelang</h2>
            <p class="text-muted mb-0">Informasi lengkap barang, jadwal lelang, penjual, dan status verifikasi.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.barang.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Barang
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-dark btn-sm">
                Dashboard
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

    @php
        $imgUrl = \Illuminate\Support\Str::startsWith($auction->image, 'frontend/')
            ? asset($auction->image)
            : asset('storage/' . $auction->image);

        $badgeClass = match ($auction->status) {
            'pending'   => 'bg-warning text-dark',
            'approved'  => 'bg-success',
            'sold'      => 'bg-primary',
            'rejected'  => 'bg-danger',
            'cancelled' => 'bg-secondary',
            default     => 'bg-secondary',
        };
    @endphp

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex flex-column align-items-center justify-content-center p-4">
                    <img src="{{ $imgUrl }}" alt="{{ $auction->name }}"
                        class="img-fluid rounded border mb-3"
                        style="max-height: 320px; object-fit: contain;">
                    <span class="badge {{ $badgeClass }} text-uppercase px-3 py-2">
                        {{ $auction->status }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <div class="text-muted small mb-1">{{ $auction->category }}</div>
                    <h3 class="fw-bold mb-3">{{ $auction->name }}</h3>

                    <p class="text-secondary mb-4">{{ $auction->description ?? 'Tidak ada deskripsi barang.' }}</p>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="border rounded p-3 bg-light">
                                <div class="text-muted small">Starting Price</div>
                                <div class="fw-bold fs-5 text-dark">
                                    Rp {{ number_format($auction->starting_price, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="border rounded p-3 bg-light">
                                <div class="text-muted small">Seller</div>
                                <div class="fw-semibold">
                                    {{ $auction->seller->name ?? '-' }}
                                    <span class="text-muted small">({{ '@' . ($auction->seller->username ?? '-') }})</span>
                                </div>
                                <div class="text-muted small">{{ $auction->seller->email ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="border rounded p-3">
                                <div class="text-muted small">Start Time</div>
                                <div class="fw-semibold">{{ optional($auction->start_time)->format('d M Y H:i') ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="border rounded p-3">
                                <div class="text-muted small">End Time</div>
                                <div class="fw-semibold text-danger">{{ optional($auction->end_time)->format('d M Y H:i') ?? '-' }}</div>
                            </div>
                        </div>
                    </div>

                    @if ($auction->verified_at)
                        <div class="text-muted small mb-2">
                            Diverifikasi pada: {{ $auction->verified_at->format('d M Y H:i') }}
                        </div>
                    @endif

                    @if ($auction->admin_note)
                        <div class="alert alert-danger py-2 px-3 small mb-4">
                            <strong>Catatan Admin:</strong> {{ $auction->admin_note }}
                        </div>
                    @endif

                    @if ($auction->status === 'pending')
                        <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                            <form action="{{ route('admin.verifications.approve', $auction->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-lg me-1"></i> Approve
                                </button>
                            </form>

                            <form action="{{ route('admin.verifications.reject', $auction->id) }}" method="POST"
                                onsubmit="var note = prompt('Alasan penolakan:'); if(!note) return false; this.querySelector('[name=admin_note]').value = note;">
                                @csrf
                                <input type="hidden" name="admin_note" value="">
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="bi bi-x-lg me-1"></i> Reject
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection