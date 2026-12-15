@extends('frontend.layouts.app')

@section('title', '2RAuctions - Online Auction Platform')

@section('content')
<style>
    .fc-cat-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 1rem;
    }
    .fc-bestsell-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1.25rem;
        align-items: stretch;
    }
    @media (max-width: 1024px) {
        .fc-cat-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .fc-bestsell-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .fc-cat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .fc-bestsell-grid { grid-template-columns: 1fr; }
    }

    /* Banner utama: gambar tidak terpotong, teks tidak menimpa foto */
    .fc-hero {
        display: flex;
        align-items: center;
        aspect-ratio: 1660 / 625;
        margin-bottom: 2.5rem;
        border-radius: 0.5rem;
        overflow: hidden;
        background-color: #cfe7d9;
        background-repeat: no-repeat;
        background-size: cover;
        background-position: right center;
    }
    .fc-hero-body { width: 48%; padding: 1.5rem clamp(1.5rem, 4vw, 3.5rem); }
    .fc-hero-badge {
        display: inline-block;
        margin-bottom: 1rem;
        padding: 0.375rem 0.75rem;
        border-radius: 0.5rem;
        background-color: #eab308;
        color: #001e2b;
        font-size: 0.75rem;
        font-weight: 600;
        line-height: 1;
    }
    .fc-hero-title { margin-bottom: 1rem; font-size: clamp(1.75rem, 3.4vw, 3.05rem); line-height: 1.15; font-weight: 700; }
    .fc-hero-text { margin-bottom: 1.5rem; font-size: clamp(0.95rem, 1.5vw, 1.125rem); line-height: 1.6; }
    .fc-bestsell-empty { grid-column: 1 / -1; }
    /* Layar sedang dan HP: teks di atas, foto di bawah */
    @media (max-width: 1024px) {
        .fc-hero {
            display: block;
            aspect-ratio: auto;
            padding-bottom: 300px;
            background-size: auto 300px;
            background-position: 85% bottom;
        }
        .fc-hero-body { width: 100%; padding: 2.5rem 2rem 1.5rem; }
        .fc-hero-title { font-size: 2.25rem; }
        .fc-hero-text { font-size: 1.0625rem; }
    }
    @media (max-width: 767px) {
        .fc-hero { padding-bottom: 240px; background-size: auto 240px; }
        .fc-hero-body { padding: 2rem 1.5rem 1.5rem; }
        .fc-hero-title { font-size: 1.875rem; }
        .fc-hero-text { font-size: 1rem; }
    }
</style>

<!-- 1. HERO BANNER -->
<section class="mt-8">
    <div class="container">
        <div class="fc-hero"
            style="background-image: url('{{ asset('frontend/assets/images/slider/slide-1.jpg') }}');">
            <div class="fc-hero-body">
                <span class="fc-hero-badge">
                    Live Online Auctions
                </span>
                <h1 class="fc-hero-title text-gray-900">
                    Discover Exclusive Items &amp; Win Your Bid
                </h1>
                <p class="fc-hero-text text-gray-600">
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

<!-- 2. FEATURED CATEGORIES (Compact visual showcase cards) -->
<section class="my-10">
    <div class="container">
        <div class="mb-6">
            <h2 class="text-xl md:text-2xl font-bold text-gray-900">Featured Categories</h2>
        </div>

        <div class="fc-cat-grid">
            @forelse ($auctions->take(6) as $showcase)
                @php
                    $showcaseImg = \Illuminate\Support\Str::startsWith($showcase->image, 'frontend/')
                        ? asset($showcase->image)
                        : asset('storage/' . $showcase->image);
                @endphp
                <div class="border border-gray-300 rounded-lg bg-white p-4 text-center select-none pointer-events-none flex flex-col items-center justify-center">
                    <div style="height: 110px; width: 100%; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; overflow: hidden;">
                        <img src="{{ $showcaseImg }}" alt="{{ $showcase->name }}" style="max-height: 100px; max-width: 100%; object-fit: contain;" />
                    </div>
                    <div class="text-sm font-medium text-gray-700 w-full truncate">{{ $showcase->name }}</div>
                </div>
            @empty
                <div class="text-sm text-gray-500">No featured items available yet.</div>
            @endforelse
        </div>
    </div>
</section>

<!-- 3. AVAILABLE AUCTION ITEMS (4-Column Layout: Auction Cards) -->
<section class="my-10" id="daily-best-sells">
    <div class="container">
        <div class="mb-6 flex flex-wrap justify-between items-center gap-3">
            <h2 class="text-xl md:text-2xl font-bold text-gray-900">Available Auction Items</h2>

            <div class="flex flex-wrap items-center gap-2">
                @if (!empty($categories) && count($categories) > 0)
                    <a href="{{ route('auctions.index') }}"
                        class="px-3 py-1 rounded-full text-xs font-medium border {{ !request('category') ? 'bg-green-600 text-white border-green-600' : 'text-gray-700 border-gray-300 hover:border-green-600' }}">
                        All
                    </a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('auctions.index', ['category' => $cat]) }}"
                            class="px-3 py-1 rounded-full text-xs font-medium border {{ request('category') === $cat ? 'bg-green-600 text-white border-green-600' : 'text-gray-700 border-gray-300 hover:border-green-600' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                @endif
            </div>
        </div>

        <div class="fc-bestsell-grid">
            <!-- Active Auction Cards -->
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
                        <a href="{{ route('auctions.show', $auction->id) }}"
                            style="height: 170px; display: flex; align-items: center; justify-content: center; margin-bottom: 12px; overflow: hidden;">
                            <img src="{{ $imgUrl }}" alt="{{ $auction->name }}" style="max-height: 155px; max-width: 100%; object-fit: contain;" />
                        </a>

                        <div class="text-xs text-gray-500 mb-1">{{ $auction->category }}</div>

                        <h3 class="text-base font-semibold text-gray-900 mb-1 truncate">
                            <a href="{{ route('auctions.show', $auction->id) }}" class="hover:text-green-600">
                                {{ $auction->name }}
                            </a>
                        </h3>

                        <div class="flex justify-between items-center mt-2 mb-3">
                            <div>
                                <span class="text-gray-900 font-bold text-sm">
                                    Rp {{ number_format($highest, 0, ',', '.') }}
                                </span>
                                @if ($auction->bids_max_amount)
                                    <span class="text-xs text-gray-400 line-through ml-1">
                                        Rp {{ number_format($auction->starting_price, 0, ',', '.') }}
                                    </span>
                                @endif
                            </div>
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
                            <button type="button" data-bs-toggle="modal" data-bs-target="#userModal"
                                class="w-full py-2 px-3 rounded-lg bg-green-600 text-white hover:bg-green-700 text-sm font-medium">
                                + Place Bid
                            </button>
                        @endauth

                        <!-- 4-Box Horizontal Countdown Timer -->
                        <div class="countdown-box" data-endtime="{{ $auction->end_time->toIso8601String() }}"
                            style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px; margin-top: 12px; text-align: center;">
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
                <div class="fc-bestsell-empty border border-gray-300 rounded-lg p-8 text-center text-gray-500 flex items-center justify-center">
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