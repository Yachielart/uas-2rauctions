@extends('frontend.layouts.app')

@section('title', 'Payment - ' . $auction->name . ' - 2RAuctions')

@section('content')
@php
    $imgUrl = \Illuminate\Support\Str::startsWith($auction->image, 'frontend/')
        ? asset($auction->image)
        : asset('storage/' . $auction->image);
@endphp

<section style="margin-top: 40px; margin-bottom: 64px; padding-bottom: 16px;">
    <div class="container">
        <div class="mb-4">
            <a href="{{ route('settlement.wins') }}" class="text-sm text-green-600 hover:underline">&larr; Back to Won Auctions</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 bg-white border border-gray-300 rounded-lg" style="padding: 28px;">
            <!-- Preview Gambar Barang (Sisi Kiri) -->
            <div class="flex justify-center items-center bg-gray-50 rounded-lg p-6 border" style="height: 360px; overflow: hidden;">
                <img src="{{ $imgUrl }}" alt="{{ $auction->name }}" style="max-height: 260px; max-width: 100%; width: auto; height: auto; object-fit: contain;">
            </div>

            <!-- Detail & Konfirmasi Pembayaran (Sisi Kanan) -->
            <div class="flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-green-600 uppercase">{{ $auction->category }}</span>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mt-1 mb-2">{{ $auction->name }}</h1>
                    <p class="text-sm text-gray-500 mb-4">
                        Seller: <strong>{{ '@' . ($auction->seller->username ?? '-') }}</strong>
                        &middot; <a href="{{ route('auctions.show', $auction->id) }}" class="text-green-600 hover:underline">View Item Details</a>
                    </p>

                    <p class="text-gray-700 text-sm mb-6">
                        Confirm payment simulation for your won item below.
                    </p>

                    <div class="bg-gray-100 rounded-lg mb-6 text-sm" style="padding: 16px 24px;">
                        <div class="flex justify-between gap-4" style="margin-bottom: 10px;">
                            <span class="text-gray-600">Starting Price:</span>
                            <span>Rp {{ number_format($auction->starting_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between gap-4" style="margin-bottom: 10px;">
                            <span class="text-gray-600">Winning Amount:</span>
                            <strong class="text-green-600 text-base">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                        </div>
                        <div class="flex justify-between gap-4" style="margin-bottom: 10px;">
                            <span class="text-gray-600">Ended At:</span>
                            <span class="text-gray-800">{{ $auction->end_time?->copy()->timezone('Asia/Jakarta')->format('d M Y, H:i') ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between items-center gap-4 border-t border-gray-200" style="padding-top: 10px;">
                            <span class="text-gray-600">Payment Status:</span>
                            @if ($auction->payment_status === 'paid')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                    Paid {{ $auction->paid_at ? '(' . $auction->paid_at->copy()->timezone('Asia/Jakarta')->format('d M Y, H:i') . ')' : '' }}
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                    Unpaid
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                @if ($auction->payment_status === 'paid')
                    <div class="rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm flex items-center justify-between gap-4" style="padding: 14px 20px;">
                        <span>Payment completed for this auction.</span>
                        <a href="{{ route('settlement.wins') }}" class="font-semibold text-green-700 hover:underline">Done</a>
                    </div>
                @else
                    <form action="{{ route('payments.pay', $auction->id) }}" method="POST" class="flex items-center gap-3">
                        @csrf
                        <a href="{{ route('auctions.show', $auction->id) }}"
                            class="w-1/3 text-center py-2.5 px-4 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 font-semibold text-sm">
                            Cancel
                        </a>
                        <button type="submit"
                            class="w-2/3 py-2.5 px-4 rounded-lg bg-green-600 text-white hover:bg-green-700 font-semibold text-sm">
                            Confirm Payment (Rp {{ number_format($total, 0, ',', '.') }})
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection