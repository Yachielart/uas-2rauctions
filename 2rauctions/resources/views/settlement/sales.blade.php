@extends('frontend.layouts.app')

@section('title', 'Sold Auctions - 2RAuctions')

@section('content')
<section class="my-10">
    <div class="container">

        <div class="mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                Sold Auctions
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                View your completed auctions and payment status.
            </p>
        </div>

        <div class="bg-white border border-gray-300 rounded-lg overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-100 text-gray-700 text-xs uppercase border-b">
                    <tr>
                        <th class="px-4 py-3">Item</th>
                        <th class="px-4 py-3">Winner</th>
                        <th class="px-4 py-3">Final Price</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Payment Status</th>
                        <th class="px-4 py-3">Action</th>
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

                            {{-- Pemenang lelang --}}
                            <td class="px-4 py-3">
                                @if ($auction->winningBid)
                                    &#64;{{ $auction->winningBid->user->username }}
                                @else
                                    -
                                @endif
                            </td>

                            {{-- Harga akhir --}}
                            <td class="px-4 py-3 font-semibold">
                                @if ($auction->winningBid)
                                    Rp {{ number_format($auction->winningBid->amount, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>

                            {{-- Status lelang --}}
                            <td class="px-4 py-3">
                                @if ($auction->status === 'sold')
                                    <span class="text-green-600 font-semibold">
                                        Sold
                                    </span>
                                @else
                                    <span class="text-gray-500">
                                        Unsold
                                    </span>
                                @endif
                            </td>

                            {{-- Status pembayaran --}}
                            <td class="px-4 py-3">
                                @if ($auction->payment_status === 'paid')
                                    <span class="text-green-600 font-semibold">
                                        Paid
                                    </span>
                                @elseif ($auction->payment_status === 'unpaid')
                                    <span class="text-yellow-600">
                                        Unpaid
                                    </span>
                                @else
                                    -
                                @endif
                            </td>

                            {{-- Tombol aksi --}}
                            <td class="px-4 py-3">
                                <a href="{{ route('auctions.show', $auction->id) }}"
                                   class="text-xs font-semibold text-green-600 hover:underline">
                                    View
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                You don't have any completed auctions yet.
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
