@extends('frontend.layouts.app')

@section('title', $auction->name . ' - 2RAuctions')

@section('content')
@php
    $highest = $auction->bids->max('amount') ?? $auction->starting_price;
    $minBid  = $highest + 1000;
    $imgUrl  = \Illuminate\Support\Str::startsWith($auction->image, 'frontend/')
        ? asset($auction->image)
        : asset('storage/' . $auction->image);
@endphp

<section class="my-10">
    <div class="container">
        <div class="mb-4">
            <a href="{{ route('home') }}" class="text-sm text-green-600 hover:underline">&larr; Back to Auctions</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 bg-white border border-gray-300 rounded-lg p-6">
            <div class="flex justify-center items-center bg-gray-50 rounded-lg p-6 border">
                <img src="{{ $imgUrl }}" alt="{{ $auction->name }}" class="max-h-80 object-contain">
            </div>

            <div>
                <span class="text-xs font-semibold text-green-600 uppercase">{{ $auction->category }}</span>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mt-1 mb-2">{{ $auction->name }}</h1>
                <p class="text-sm text-gray-500 mb-4">
                    Seller: <strong>{{ '@' . $auction->seller->username }}</strong>
                    @auth
                        @if(!auth()->user()->isAdmin() && (int) $auction->user_id !== (int) auth()->id())
                            &middot; <a href="{{ route('messages.show', [$auction->id, $auction->user_id]) }}" class="text-green-600 hover:underline">Chat Seller</a>
                        @endif
                    @endauth
                </p>

                <p class="text-gray-700 text-sm mb-6">{{ $auction->description }}</p>

                <div class="bg-gray-100 rounded-lg p-4 mb-6 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Starting Price:</span>
                        <span>Rp {{ number_format($auction->starting_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Current Highest Bid:</span>
                        <strong class="text-green-600 text-base">Rp {{ number_format($highest, 0, ',', '.') }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Closes At:</span>
                        <span class="text-red-600 font-medium">{{ $auction->end_time->copy()->timezone('Asia/Jakarta')->format('d M Y, H:i') }}</span>
                    </div>
                </div>

                @auth
                    @if (!auth()->user()->isAdmin() && (int) $auction->user_id !== (int) auth()->id() && $auction->status === 'approved' && now()->lt($auction->end_time))
                        <form action="{{ route('bids.store', $auction->id) }}" method="POST">
                            @csrf
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Your Bid Amount (Min. Rp {{ number_format($minBid, 0, ',', '.') }})
                            </label>
                            <div class="flex gap-3">
                                <input type="number" name="amount" min="{{ $minBid }}" value="{{ $minBid }}" step="1000" required
                                    class="border border-gray-300 rounded-lg p-2.5 w-full font-bold">
                                <button type="submit" class="px-6 py-2.5 rounded-lg bg-green-600 text-white hover:bg-green-700 font-semibold text-sm whitespace-nowrap">
                                    Place Bid
                                </button>
                            </div>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="block text-center w-full py-2.5 px-4 rounded-lg bg-green-600 text-white hover:bg-green-700 font-semibold text-sm">
                        Sign In to Place a Bid
                    </a>
                @endauth
            </div>
        </div>

        <!-- Bid History -->
        <div class="mt-8 bg-white border border-gray-300 rounded-lg p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Bid History ({{ $auction->bids->count() }})</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-700 text-xs uppercase border-b">
                        <tr>
                            <th class="px-4 py-2">Bidder</th>
                            <th class="px-4 py-2">Bid Amount</th>
                            <th class="px-4 py-2">Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($auction->bids->sortByDesc('amount') as $bid)
                            <tr>
                                <td class="px-4 py-2 font-medium">{{ '@' . $bid->user->username }}</td>
                                <td class="px-4 py-2 font-bold text-green-600">Rp {{ number_format($bid->amount, 0, ',', '.') }}</td>
                                <td class="px-4 py-2 text-gray-500">{{ $bid->created_at->copy()->timezone('Asia/Jakarta')->format('d M Y, H:i:s') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-4 text-center text-gray-500">No bids placed yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection