@extends('frontend.layouts.app')

@section('title', $auction->name . ' - 2RAuctions')

@section('content')
    @php
        $imgUrl = \Illuminate\Support\Str::startsWith($auction->image, 'frontend/')
            ? asset($auction->image)
            : asset('storage/' . $auction->image);

        $highestBid = $bids->first();
        $isCurrentHighestBidder = auth()->check() && $highestBid && (int) $highestBid->user_id === (int) auth()->id();

        $consecutiveBidMessage =
            session('consecutive_bid_error') ??
            'Anda sudah melakukan bid tertinggi saat ini. Untuk melakukan bid selanjutnya, tunggu ada penawar lain yang melakukan bid terlebih dahulu.';
    @endphp

    <section style="margin-top: 40px; margin-bottom: 64px; padding-bottom: 16px;">
        <div class="container">
            <div class="mb-4">
                <a href="{{ route('auctions.index') }}" class="text-sm text-green-600 hover:underline">&larr; Back to
                    Auctions</a>
            </div>

            @if ($errors->any())
                <div class="mb-4 p-3 rounded bg-red-50 border border-red-200 text-red-700 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('consecutive_bid_error'))
                <div class="mb-4 p-3 rounded-lg bg-amber-50 border border-amber-300 text-amber-800 text-sm font-medium"
                    role="alert">
                    {{ session('consecutive_bid_error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 bg-white border border-gray-300 rounded-lg"
                style="padding: 28px;">
                <div class="flex justify-center items-center bg-gray-50 rounded-lg p-6 border"
                    style="height: 360px; overflow: hidden;">
                    <img src="{{ $imgUrl }}" alt="{{ $auction->name }}"
                        style="max-height: 260px; max-width: 100%; width: auto; height: auto; object-fit: contain;">
                </div>

                <div>
                    <span class="text-xs font-semibold text-green-600 uppercase">{{ $auction->category }}</span>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mt-1 mb-2">{{ $auction->name }}</h1>
                    <p class="text-sm text-gray-500 mb-4">
                        Seller: <strong>{{ '@' . $auction->seller->username }}</strong>
                    </p>

                    <p class="text-gray-700 text-sm mb-6">{{ $auction->description }}</p>

                    <div class="bg-gray-100 rounded-lg mb-6 text-sm" style="padding: 16px 24px;">
                        <div class="flex justify-between gap-4" style="margin-bottom: 10px;">
                            <span class="text-gray-600">Starting Price:</span>
                            <span>Rp {{ number_format($auction->starting_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between gap-4" style="margin-bottom: 10px;">
                            <span class="text-gray-600">Current Highest Bid:</span>
                            <strong class="text-green-600 text-base">Rp
                                {{ number_format($currentPrice, 0, ',', '.') }}</strong>
                        </div>
                        <div class="flex justify-between gap-4" style="margin-bottom: 10px;">
                            <span class="text-gray-600">Minimum Next Bid:</span>
                            <strong class="text-gray-900">Rp {{ number_format($minimumBid, 0, ',', '.') }}</strong>
                        </div>
                        <div class="flex justify-between gap-4">
                            <span class="text-gray-600">Closes At:</span>
                            <span class="text-red-600 font-medium">{{ $auction->end_time->format('d M Y, H:i') }}</span>
                        </div>
                    </div>

                    @auth
                        @if (!auth()->user()->isAdmin() && !$isOwner && $auction->isOpen())
                            <form id="placeBidForm" action="{{ route('bids.store', $auction->id) }}" method="POST">
                                @csrf
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Your Bid Amount (Min. Rp {{ number_format($minimumBid, 0, ',', '.') }})
                                </label>
                                <div class="flex gap-3">
                                    <input type="number" name="amount" min="{{ $minimumBid }}"
                                        value="{{ old('amount', $minimumBid) }}" required
                                        class="border border-gray-300 rounded-lg p-2.5 w-full font-bold">
                                    <button type="submit"
                                        class="px-6 py-2.5 rounded-lg bg-green-600 text-white hover:bg-green-700 font-semibold text-sm whitespace-nowrap">
                                        Place Bid
                                    </button>
                                </div>
                            </form>
                        @elseif ($auction->status === 'sold')
                            <div class="rounded-lg bg-blue-50 border border-blue-200 text-blue-800 text-sm"
                                style="padding: 12px 20px;">
                                Auction Ended &mdash; Winner:
                                <strong>{{ '@' . ($auction->winningBid->user->username ?? '-') }}</strong>
                            </div>

                            @if ($auction->winningBid && (int) $auction->winningBid->user_id === (int) auth()->id())
                                <div class="mt-3 rounded-lg border border-gray-200 bg-gray-50" style="padding: 14px 20px;">
                                    @if ($auction->payment_status === 'paid')
                                        <div class="flex items-center justify-between gap-4">
                                            <span class="text-sm font-semibold text-green-700">Payment Status: Paid</span>
                                            <span class="text-xs text-gray-500">
                                                {{ $auction->paid_at?->format('d M Y, H:i') }}
                                            </span>
                                        </div>
                                    @else
                                        <div class="flex items-center justify-between gap-4">
                                            <div>
                                                <div class="text-sm font-semibold text-gray-900">You won this auction!</div>
                                                <div class="text-xs text-gray-500">
                                                    Total: Rp
                                                    {{ number_format((int) $auction->winningBid->amount, 0, ',', '.') }}
                                                </div>
                                            </div>
                                            <a href="{{ route('payments.show', $auction->id) }}"
                                                class="px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-semibold hover:bg-green-700">
                                                Pay Now
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('login') }}" data-bs-toggle="modal" data-bs-target="#userModal"
                            class="block text-center w-full py-2.5 px-4 rounded-lg bg-green-600 text-white hover:bg-green-700 font-semibold text-sm">
                            Sign In to Place a Bid
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Top 10 Bid History -->
            <div class="mt-8 bg-white border border-gray-300 rounded-lg" style="padding: 24px 28px;">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Top Bids ({{ $bids->count() }})</h3>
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
                            @forelse ($bids as $bid)
                                <tr>
                                    <td class="px-4 py-2 font-medium">{{ '@' . $bid->user->username }}</td>
                                    <td class="px-4 py-2 font-bold text-green-600">Rp
                                        {{ number_format($bid->amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2 text-gray-500">{{ $bid->created_at->format('d M Y, H:i:s') }}</td>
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

    <!-- Pop-up Peringatan Harus Menunggu Bidder Lain -->
    <div class="modal fade" id="consecutiveBidModal" tabindex="-1" aria-labelledby="consecutiveBidModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 430px; margin: 1.25rem auto;">
            <div class="modal-content border-0 shadow-xl overflow-hidden" style="border-radius: 16px;">
                <div class="px-5 py-4 bg-amber-50 border-b border-amber-100 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <span
                            class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-amber-100 text-amber-600 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M12 9v4"></path>
                                <path d="M12 17h.01"></path>
                                <path
                                    d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z">
                                </path>
                            </svg>
                        </span>
                        <h5 class="modal-title font-bold text-gray-900 text-base mb-0" id="consecutiveBidModalLabel">
                            Informasi Bid
                        </h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="px-5 py-4 text-sm text-gray-600 leading-relaxed bg-white">
                    <p id="consecutiveBidMessage" class="mb-0">
                        {{ $consecutiveBidMessage }}
                    </p>
                </div>

                <div class="px-5 py-3 bg-gray-50 border-t border-gray-100 flex justify-end">
                    <button type="button"
                        class="px-4 py-2 rounded-lg bg-green-600 hover:bg-green-700 text-white text-sm font-semibold transition cursor-pointer"
                        data-bs-dismiss="modal">
                        Mengerti
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const bidForm = document.getElementById('placeBidForm');
            const modalEl = document.getElementById('consecutiveBidModal');
            const msgEl = document.getElementById('consecutiveBidMessage');
            const isHighestBidder = @json($isCurrentHighestBidder);
            const popupMessage = @json($consecutiveBidMessage);
            const hasServerError = @json((bool) session('consecutive_bid_error'));

            function showBidPopup(text) {
                if (msgEl) {
                    msgEl.textContent = text || popupMessage;
                }
                if (modalEl && typeof bootstrap !== 'undefined') {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                } else {
                    alert(text || popupMessage);
                }
            }

            if (bidForm) {
                bidForm.addEventListener('submit', function(e) {
                    if (isHighestBidder) {
                        e.preventDefault();
                        showBidPopup(popupMessage);
                    }
                });
            }

            if (hasServerError) {
                showBidPopup(popupMessage);
            }
        });
    </script>
@endsection
