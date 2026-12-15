@extends('frontend.layouts.app')

@section('title', 'Sold Auctions - 2RAuctions')

@section('content')
<section class="my-10">
    <div class="container">
        <div class="mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">Sold &amp; Ended Auctions</h1>
            <p class="text-sm text-gray-500 mt-1">Your auction items that have ended, including winner details and payment status.</p>
        </div>

        <div class="bg-white border border-gray-300 rounded-lg overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-700 text-xs uppercase border-b">
                    <tr>
                        <th class="px-4 py-3">Item</th>
                        <th class="px-4 py-3">Winner</th>
                        <th class="px-4 py-3">Final Price</th>
                        <th class="px-4 py-3">Ended At</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($auctions as $auction)
                        @php
                            $imgUrl = \Illuminate\Support\Str::startsWith($auction->image, 'frontend/') ? asset($auction->image) : asset('storage/' . $auction->image);
                            $finalPrice = $auction->winningBid->amount ?? $auction->currentPrice();
                        @endphp
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $imgUrl }}" alt="{{ $auction->name }}" class="w-12 h-12 object-contain border rounded p-1 bg-white">
                                    <div>
                                        <div class="font-semibold text-gray-900">{{ $auction->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $auction->category }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 font-medium text-gray-900">
                                @if ($auction->status === 'sold')
                                    {{ '@' . ($auction->winningBid->user->username ?? '-') }}
                                @else
                                    <span class="text-gray-400 text-xs">No bidder</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-bold text-green-600">Rp {{ number_format($finalPrice, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-xs text-gray-600">{{ $auction->end_time?->copy()->timezone('Asia/Jakarta')->format('d M Y, H:i') ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @if ($auction->status === 'unsold')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">Unsold</span>
                                @elseif ($auction->payment_status === 'paid')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">Sold &middot; Paid</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">Sold &middot; Unpaid</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('auctions.show', $auction->id) }}" class="text-xs font-semibold text-green-600 hover:underline">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">None of your auction items have ended yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $auctions->links() }}</div>
    </div>
</section>
@endsection
