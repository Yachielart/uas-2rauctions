@extends('frontend.layouts.app')

@section('title', '2RAuctions - Online Auction Platform')

@section('content')
<section class="mt-8">
    <div class="container">
        <div class="rounded-lg relative overflow-hidden"
            style="background: url('{{ asset('frontend/assets/images/slider/slide-1.jpg') }}') no-repeat; background-size: cover; background-position: center;">
            <div class="lg:py-24 md:py-16 py-10 lg:px-12 px-6 lg:w-1/2">
                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-yellow-400 text-gray-900 mb-4">
                    Live Online Auctions
                </span>
                <h1 class="text-gray-900 text-3xl md:text-5xl font-bold leading-tight mb-4">
                    Discover Exclusive Items &amp; Win Your Bid
                </h1>
                <p class="text-gray-600 text-base md:text-lg mb-6">
                    Place real-time bids transparently or list your own items for auction with ease.
                </p>
                <a href="#daily-best-sells"
                    class="btn inline-flex items-center gap-x-2 bg-gray-800 text-white border-gray-800 hover:bg-gray-900 px-5 py-2.5 rounded-lg font-medium">
                    Explore Auctions &rarr;
                </a>
            </div>
        </div>
    </div>
</section>

<!-- FEATURED CATEGORIES (Static visual showcase — non-interactive) -->
<section class="my-10">
    <div class="container">
        <div class="mb-6">
            <h2 class="text-xl md:text-2xl font-bold text-gray-900">Featured Categories</h2>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @forelse ($auctions as $showcase)
                @php
                    $showcaseImg = \Illuminate\Support\Str::startsWith($showcase->image, 'frontend/')
                        ? asset($showcase->image)
                        : asset('storage/' . $showcase->image);
                @endphp
                <div class="border border-gray-300 rounded-lg bg-white p-4 text-center select-none pointer-events-none">
                    <div class="flex justify-center items-center h-28 mb-3">
                        <img src="{{ $showcaseImg }}" alt="{{ $showcase->name }}" class="max-h-24 w-auto object-contain" />
                    </div>
                    <div class="text-sm font-medium text-gray-700 truncate">{{ $showcase->name }}</div>
                </div>
            @empty
                <div class="col-span-full text-sm text-gray-500">No featured items available yet.</div>
            @endforelse
        </div>
    </div>
</section>

<!-- DAILY BEST SELLS (Click card / button to join auction & place bid) -->
<section class="my-10" id="daily-best-sells">
    <div class="container">
        <div class="mb-6 flex flex-wrap justify-between items-center gap-3">
            <h2 class="text-xl md:text-2xl font-bold text-gray-900">Daily Best Sells</h2>
            @if(request('q'))
                <a href="{{ route('home') }}" class="text-sm text-green-600 hover:underline">Clear Search ({{ request('q') }})</a>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-lg p-6 flex flex-col justify-between min-h-[380px]"
                style="background: url('{{ asset('frontend/assets/images/banner/banner-deal.jpg') }}') no-repeat; background-size: cover; background-position: center;">
                <div>
                    <h3 class="text-white text-2xl font-bold mb-2">Top Live Auctions Today.</h3>
                    <p class="text-gray-200 text-sm mb-5">Place the highest bid before the countdown ends.</p>
                    @auth
                        @if(!auth()->user()->isAdmin())
                            <a href="{{ route('my-auctions.create') }}"
                                class="btn inline-flex items-center gap-x-2 bg-green-600 text-white hover:bg-green-700 px-4 py-2 rounded-lg text-sm font-medium">
                                List an Item &rarr;
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                            class="btn inline-flex items-center gap-x-2 bg-green-600 text-white hover:bg-green-700 px-4 py-2 rounded-lg text-sm font-medium">
                            Sign In to Bid &rarr;
                        </a>
                    @endauth
                </div>
            </div>

            @forelse ($auctions as $auction)
                @php
                    $highest   = $auction->bids_max_amount ?? $auction->starting_price;
                    $isStarted = now()->gte($auction->start_time);
                    $imgUrl    = \Illuminate\Support\Str::startsWith($auction->image, 'frontend/')
                        ? asset($auction->image)
                        : asset('storage/' . $auction->image);
                @endphp

                <div class="border border-gray-300 rounded-lg bg-white p-4 flex flex-col justify-between hover:border-green-600 transition">
                    <div>
                        <a href="{{ route('auctions.show', $auction->id) }}" class="relative flex justify-center items-center h-44 mb-3 overflow-hidden">
                            <img src="{{ $imgUrl }}" alt="{{ $auction->name }}" class="max-h-40 w-auto object-contain" />
                        </a>

                        <div class="text-xs text-gray-500 mb-1">{{ $auction->category }}</div>

                        <h3 class="text-base font-semibold text-gray-900 mb-1 line-clamp-1">
                            <a href="{{ route('auctions.show', $auction->id) }}" class="hover:text-green-600">
                                {{ $auction->name }}
                            </a>
                        </h3>

                        <div class="flex justify-between items-center mt-2 mb-3">
                            <div>
                                <span class="text-gray-900 font-bold text-base">
                                    Rp {{ number_format($highest, 0, ',', '.') }}
                                </span>
                                @if ($auction->bids_max_amount)
                                    <span class="block text-xs text-gray-400 line-through">
                                        Rp {{ number_format($auction->starting_price, 0, ',', '.') }}
                                    </span>
                                @endif
                            </div>
                            <span class="text-xs font-medium text-yellow-600">
                                &#9733; {{ $auction->bids_count }} {{ \Illuminate\Support\Str::plural('Bid', $auction->bids_count) }}
                            </span>
                        </div>
                    </div>

                    <div>
                        @auth
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('auctions.show', $auction->id) }}"
                                    class="block text-center w-full py-2 px-3 rounded-lg bg-gray-200 text-gray-700 text-sm font-medium">
                                    View Details
                                </a>
                            @elseif ((int) $auction->user_id === (int) auth()->id())
                                <a href="{{ route('my-auctions.index') }}"
                                    class="block text-center w-full py-2 px-3 rounded-lg border border-green-600 text-green-600 hover:bg-green-50 text-sm font-medium">
                                    Your Listing
                                </a>
                            @elseif (! $isStarted)
                                <button type="button" disabled
                                    class="w-full py-2 px-3 rounded-lg bg-yellow-100 text-yellow-800 text-sm font-medium cursor-not-allowed">
                                    Starts at {{ $auction->start_time->copy()->timezone('Asia/Jakarta')->format('H:i') }}
                                </button>
                            @else
                                <a href="{{ route('auctions.show', $auction->id) }}"
                                    class="block text-center w-full py-2 px-3 rounded-lg bg-green-600 text-white hover:bg-green-700 text-sm font-medium">
                                    + Place Bid
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                                class="block text-center w-full py-2 px-3 rounded-lg bg-green-600 text-white hover:bg-green-700 text-sm font-medium">
                                + Place Bid
                            </a>
                        @endauth

                        <div class="grid grid-cols-4 gap-1.5 mt-3 text-center countdown-box"
                            data-endtime="{{ $auction->end_time->toIso8601String() }}">
                            <div class="border border-gray-200 rounded py-1.5">
                                <span class="block text-xs font-bold text-gray-800 cd-days">0</span>
                                <span class="block text-[10px] text-gray-500">Days</span>
                            </div>
                            <div class="border border-gray-200 rounded py-1.5">
                                <span class="block text-xs font-bold text-gray-800 cd-hours">0</span>
                                <span class="block text-[10px] text-gray-500">Hours</span>
                            </div>
                            <div class="border border-gray-200 rounded py-1.5">
                                <span class="block text-xs font-bold text-gray-800 cd-mins">0</span>
                                <span class="block text-[10px] text-gray-500">Mins</span>
                            </div>
                            <div class="border border-gray-200 rounded py-1.5">
                                <span class="block text-xs font-bold text-gray-800 cd-secs">0</span>
                                <span class="block text-[10px] text-gray-500">Sec</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 border border-gray-300 rounded-lg p-8 text-center text-gray-500 flex items-center justify-center">
                    No active auctions available right now.
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $auctions->links() }}
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    function updateCountdowns() {
        const now = new Date().getTime();
        document.querySelectorAll('.countdown-box').forEach(function (box) {
            const endTime = new Date(box.getAttribute('data-endtime')).getTime();
            const diff = endTime - now;

            if (diff <= 0) {
                box.querySelector('.cd-days').textContent = '0';
                box.querySelector('.cd-hours').textContent = '0';
                box.querySelector('.cd-mins').textContent = '0';
                box.querySelector('.cd-secs').textContent = '0';
                return;
            }

            box.querySelector('.cd-days').textContent  = Math.floor(diff / (1000 * 60 * 60 * 24));
            box.querySelector('.cd-hours').textContent = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            box.querySelector('.cd-mins').textContent  = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            box.querySelector('.cd-secs').textContent  = Math.floor((diff % (1000 * 60)) / 1000);
        });
    }
    updateCountdowns();
    setInterval(updateCountdowns, 1000);
});
</script>
@endpush