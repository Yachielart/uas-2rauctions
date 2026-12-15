@extends('frontend.layouts.app')

@section('title', 'Payment - 2RAuctions')

@section('content')
<section class="my-10">
    <div class="container">

        <div class="mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                Payment
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Complete your winning auction payment.
            </p>
        </div>

        <div class="bg-white border border-gray-300 rounded-lg p-6">

            @php
                $imgUrl = \Illuminate\Support\Str::startsWith($auction->image, 'frontend/')
                    ? asset($auction->image)
                    : asset('storage/' . $auction->image);
            @endphp

            {{-- Informasi barang --}}
            <div class="flex items-center gap-4 mb-6">
                <img src="{{ $imgUrl }}"
                     alt="{{ $auction->name }}"
                     class="w-24 h-24 object-contain border rounded-lg">

                <div>
                    <h3 class="font-bold text-gray-900">
                        {{ $auction->name }}
                    </h3>
                    <p class="text-sm text-gray-500">
                        {{ $auction->category }}
                    </p>
                    <p class="text-sm text-gray-500">
                        Seller: &#64;{{ $auction->seller->username }}
                    </p>
                </div>
            </div>

            {{-- Ringkasan pembayaran --}}
            <div class="bg-gray-100 rounded-lg p-4 mb-6">

                <div class="flex justify-between mb-3">
                    <span>Invoice Number</span>
                    <strong>
                        INV-{{ str_pad($auction->id, 5, '0', STR_PAD_LEFT) }}
                    </strong>
                </div>

                <div class="flex justify-between mb-3">
                    <span>Payment Status</span>
                    <strong>{{ ucfirst($auction->payment_status) }}</strong>
                </div>

                <hr class="my-3">

                <div class="flex justify-between">
                    <strong>Total Payment</strong>
                    <strong class="text-xl text-green-600">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </strong>
                </div>

            </div>

            {{-- Simulasi pembayaran --}}
            @if ($auction->payment_status === 'unpaid')

                <p class="text-sm text-gray-500 mb-4">
                    This is a simulated payment.
                    No real money will be charged.
                </p>

                <form action="{{ route('payments.pay', $auction->id) }}"
                      method="POST"
                      onsubmit="return confirm('Confirm this payment?');">

                    @csrf

                    <button type="submit"
                            class="btn text-white rounded-lg px-6 py-3"
                            style="background-color: #0aad0a;">
                        Confirm Payment
                    </button>

                </form>

            @elseif ($auction->payment_status === 'paid')

                <div class="text-green-600 font-semibold mb-4">
                    Payment completed successfully.
                </div>

                <p class="text-sm text-gray-500">
                    Paid at:
                    {{ $auction->paid_at?->copy()->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                </p>

            @endif

            <div class="mt-4">
                <a href="{{ route('settlement.wins') }}"
                   class="text-sm text-green-600 hover:underline">
                    &larr; Back to Won Auctions
                </a>
            </div>

        </div>
    </div>
</section>
@endsection
