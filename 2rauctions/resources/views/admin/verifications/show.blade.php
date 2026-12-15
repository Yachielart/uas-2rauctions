@extends('admin.layouts.app')

@section('title', 'Auction Detail - Admin')

@section('content')
    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Auction Detail</h2>

            <a href="{{ route('admin.verifications.index') }}" class="btn btn-outline-secondary btn-sm">
                &larr; Back to Verifications
            </a>
        </div>

        {{-- Pesan validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <div class="row g-4">

                    {{-- Foto barang --}}
                    <div class="col-md-5">

                        @php
                            $imgUrl = \Illuminate\Support\Str::startsWith($auction->image, 'frontend/')
                                ? asset($auction->image)
                                : asset('storage/' . $auction->image);
                        @endphp

                        <img src="{{ $imgUrl }}" alt="{{ $auction->name }}" class="img-fluid rounded border w-100"
                            style="height: 320px; object-fit: contain;">
                    </div>

                    {{-- Informasi barang --}}
                    <div class="col-md-7">

                        <span class="badge bg-secondary mb-2">
                            {{ ucfirst($auction->status) }}
                        </span>

                        <h2 class="fw-bold">{{ $auction->name }}</h2>

                        <p class="text-muted">
                            {{ $auction->category }}
                        </p>

                        <hr>

                        <h5 class="fw-bold">Seller Information</h5>

                        <p class="mb-1">
                            Name: {{ $auction->seller->name }}
                        </p>

                        <p class="mb-1">
                            Username: &#64;{{ $auction->seller->username }}
                        </p>

                        <p class="mb-3">
                            Email: {{ $auction->seller->email }}
                        </p>

                        <hr>

                        <h5 class="fw-bold">Auction Information</h5>

                        <table class="table">
                            <tr>
                                <td>Starting Price</td>
                                <td class="fw-bold">
                                    Rp {{ number_format($auction->starting_price, 0, ',', '.') }}
                                </td>
                            </tr>

                            <tr>
                                <td>Start Time (UTC)</td>
                                <td>
                                    {{ $auction->start_time->copy()->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
                                </td>
                            </tr>

                            <tr>
                                <td>End Time (UTC)</td>
                                <td>
                                    {{ $auction->end_time->copy()->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
                                </td>
                            </tr>
                        </table>

                        <h5 class="fw-bold">Description</h5>

                        <p style="white-space: pre-wrap;">{{ $auction->description }}</p>

                    </div>
                </div>

                <hr class="my-4">

                {{-- Form verifikasi --}}
                @if ($auction->status === 'pending')

                    <h5 class="fw-bold mb-3">Verification Action</h5>

                    <form action="{{ route('admin.verifications.approve', $auction->id) }}" method="POST" class="mb-4"
                        onsubmit="return confirm('Approve this auction?');">

                        @csrf

                        <button type="submit" class="btn btn-success" @disabled($auction->end_time->lte(now()))>
                            Approve Auction
                        </button>

                    </form>

                    @if ($auction->end_time->lte(now()))
                        <div class="alert alert-warning">
                            This auction has passed its end time and cannot be approved.
                        </div>
                    @endif

                    <form action="{{ route('admin.verifications.reject', $auction->id) }}" method="POST"
                        onsubmit="return confirm('Reject this auction?');">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Rejection Reason
                            </label>

                            <textarea name="admin_note" class="form-control" rows="3" maxlength="1000"
                                placeholder="Explain why this auction is rejected..." required>{{ old('admin_note') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-danger">
                            Reject Auction
                        </button>

                    </form>
                @else
                    <div class="alert alert-info mb-0">
                        This auction is no longer pending verification.
                    </div>

                    @if ($auction->admin_note)
                        <div class="mt-3">
                            <strong>Admin Note:</strong>
                            <p>{{ $auction->admin_note }}</p>
                        </div>
                    @endif

                @endif

            </div>
        </div>
    </div>
@endsection
