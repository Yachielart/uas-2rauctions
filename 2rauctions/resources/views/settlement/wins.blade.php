@extends('frontend.layouts.app')

@section('title', 'Won Auctions - 2RAuctions')

@section('content')
<section class="my-10">
    <div class="container">

        <div class="mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                Won Auctions
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                View your winning auctions and complete your payments.
            </p>
        </div>

        <div class="bg-white border border-gray-300 rounded-lg overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-100 text-gray-700 text-xs uppercase border-b">
                    <tr>
                        <th class="px-4 py-3">Item</th>
                        <th class="px-4 py-3">Seller</th>
                        <th class="px-4 py-3">Winning Price</th>
                        <th class="px-4 py-3">Payment Status</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse ($auctions as $auction)

                        @php
                            $imgUrl = \Illuminate\Support\Str::startsWith($auction->image, 'frontend/')
                                ? asset($auction->image)
                                : asset('storage/' . $auction->image);
                        @endphp

                        <tr>
                            {{-- Informasi barang --}}
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $imgUrl }}"
                                         alt="{{ $auction->name }}"
                                         class="w-12 h-12 object-contain border rounded p-1 bg-white">

                                    <div>
                                        <div class="font-semibold text-gray-900">
                                            {{ $auction->name }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $auction->category }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Username seller --}}
                            <td class="px-4 py-3 text-gray-600">
                                &#64;{{ $auction->seller->username }}
                            </td>

                            {{-- Harga kemenangan --}}
                            <td class="px-4 py-3 font-semibold text-gray-900">
                                Rp {{ number_format($auction->winningBid->amount, 0, ',', '.') }}
                            </td>

                            {{-- Status pembayaran --}}
                            <td class="px-4 py-3">
                                @if ($auction->payment_status === 'paid')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                        Paid
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                        Unpaid
                                    </span>
                                @endif
                            </td>

                            {{-- Tombol aksi --}}
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('auctions.show', $auction->id) }}"
                                   class="text-xs font-semibold text-green-600 hover:underline">
                                    View
                                </a>

                                @if ($auction->payment_status === 'unpaid')
                                    <a href="{{ route('payments.show', $auction->id) }}"
                                       class="text-xs font-semibold text-blue-600 hover:underline">
                                        Pay Now
                                    </a>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                You haven't won any auctions yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-4">
            {{ $auctions->links() }}
        </div>

    </div>
</section>
@endsection
