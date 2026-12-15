<header class="border-b bg-white">
    <!-- Baris Atas: Logo, Search, Ikon -->
    <div class="pt-5 pb-3">
        <div class="container">
            <div class="flex flex-wrap w-full items-center justify-between">
                <!-- Logo -->
                <div class="lg:w-1/6 md:w-1/2 w-2/5">
                    <a class="navbar-brand" href="{{ route('home') }}">
<img src="{{ asset('frontend/assets/images/logo/2rauctions.svg') }}"
    alt="2RAuctions" style="width: 150px; height: auto;" />                    </a>
                </div>

                <!-- Search Bar -->
                <div class="lg:w-2/5 hidden lg:block">
                    <form action="{{ route('auctions.index') }}" method="GET">
                        <div class="relative">
                            <label for="searchProducts" class="invisible hidden">Search</label>
                            <input
                                class="border border-gray-300 text-gray-900 rounded-lg focus:shadow-[0_0_0_.25rem_rgba(10,173,10,.25)] focus:ring-green-600 focus:ring-0 focus:border-green-600 block p-2 px-3 w-full text-base"
                                type="search" name="q" value="{{ request('q') }}"
                                placeholder="Search for products" id="searchProducts" />
                            <button class="absolute right-0 top-0 p-3 text-gray-600 hover:text-green-600"
                                type="submit">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-search"
                                    width="16" height="16" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                    <path d="M21 21l-6 -6" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Ikon Kanan Atas (Watchlist / User / Won Items) -->
                <div class="lg:w-1/5 text-end md:w-1/2 w-3/5">
                    <div class="flex gap-7 items-center justify-end">
                        <!-- Ikon Heart -> Lelang Saya / Watchlist -->
                        <div>
                            <a href="{{ auth()->check() ? route('my-auctions.index') : '#!' }}"
                                @guest data-bs-toggle="modal" data-bs-target="#userModal" @endguest
                                class="relative text-gray-600 hover:text-green-600" title="My Auctions">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-heart"
                                    width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path
                                        d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" />
                                </svg>
                                <span
                                    class="absolute top-0 -mt-1 left-full rounded-full h-5 w-5 -ml-2 bg-green-600 text-white text-center font-semibold text-xs leading-5">
                                    {{ auth()->check() ? \App\Models\Auction::where('user_id', auth()->id())->count() : 0 }}
                                </span>
                            </a>
                        </div>

                        <!-- Ikon User -> Modal Sign In (Guest) atau Dropdown Akun (Auth) -->
                        <div>
                            @auth
                                <div class="dropdown inline-block">
                                    <a href="#!" class="text-gray-700 inline-flex items-center gap-1.5 font-medium"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user"
                                            width="22" height="22" viewBox="0 0 24 24" stroke-width="2"
                                            stroke="currentColor" fill="none" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                            <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                        </svg>
                                        <span class="hidden md:inline text-sm">{{ auth()->user()->username }}</span>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        @if (auth()->user()->isAdmin())
                                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin
                                                    Dashboard</a></li>
                                        @else
                                            <li><a class="dropdown-item" href="{{ route('my-auctions.index') }}">My
                                                    Auctions</a></li>
                                            <li><a class="dropdown-item" href="{{ route('settlement.wins') }}">Won
                                                    Auctions</a></li>
                                            <li><a class="dropdown-item" href="{{ route('settlement.sales') }}">Sold
                                                    Auctions</a></li>
                                            <li><a class="dropdown-item" href="{{ route('messages.index') }}">Messages</a>
                                            </li>
                                        @endif
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li>
                                            <form action="{{ route('logout') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="dropdown-item text-red-600">Sign Out</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            @else
                                <a href="#!" class="text-gray-600 hover:text-green-600" data-bs-toggle="modal"
                                    data-bs-target="#userModal" title="Sign In">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user"
                                        width="22" height="22" viewBox="0 0 24 24" stroke-width="2"
                                        stroke="currentColor" fill="none" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                        <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                    </svg>
                                </a>
                            @endauth
                        </div>

                        <!-- Ikon Bag -> Lelang Dimenangkan -->
                        <div>
                            <a href="{{ auth()->check() ? route('settlement.wins') : '#!' }}"
                                @guest data-bs-toggle="modal" data-bs-target="#userModal" @endguest
                                class="text-gray-600 hover:text-green-600 relative inline-block" title="Won Auctions">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="icon icon-tabler icon-tabler-shopping-bag" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path
                                        d="M6.331 8h11.339a2 2 0 0 1 1.977 2.304l-1.255 8.152a3 3 0 0 1 -2.966 2.544h-6.852a3 3 0 0 1 -2.965 -2.544l-1.255 -8.152a2 2 0 0 1 1.977 -2.304z" />
                                    <path d="M9 11v-5a3 3 0 0 1 6 0v5" />
                                </svg>
                                <span id="cartCount"
                                    class="absolute top-0 -mt-1 left-full rounded-full h-5 w-5 -ml-3 bg-green-600 text-white text-center font-semibold text-xs leading-5">
                                    {{ auth()->check() ? \App\Models\Auction::whereHas('winningBid', fn($q) => $q->where('user_id', auth()->id()))->count() : 0 }}
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris Bawah: Tombol Create & Menu Navigasi -->
    <nav class="py-3 bg-white">
        <div class="container">
            <div class="flex flex-wrap items-center gap-6">
                <!-- Tombol Create Pemicu Modal Create Product -->
                <div>
                    @auth
                        @if (!auth()->user()->isAdmin())
                            <button
                                class="btn inline-flex items-center gap-x-2 bg-green-600 text-white border-green-600 hover:text-white hover:bg-green-700 hover:border-green-700 focus:outline-none focus:ring-4 focus:ring-green-300"
                                type="button" data-bs-toggle="modal" data-bs-target="#createProductModal">
                                Create
                            </button>
                        @endif
                    @else
                        <button
                            class="btn inline-flex items-center gap-x-2 bg-green-600 text-white border-green-600 hover:text-white hover:bg-green-700 hover:border-green-700 focus:outline-none focus:ring-4 focus:ring-green-300"
                            type="button" data-bs-toggle="modal" data-bs-target="#userModal">
                            Create
                        </button>
                    @endauth
                </div>

                <!-- Menu Utama -->
                <ul class="flex flex-wrap items-center gap-6 text-gray-800 font-medium">
                    <li>
                        <a class="{{ request()->routeIs('home', 'auctions.index') ? 'text-green-600 font-semibold' : 'hover:text-green-600' }} transition"
                            href="{{ route('home') }}">Home</a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('about') ? 'text-green-600 font-semibold' : 'hover:text-green-600' }} transition"
                            href="{{ route('about') }}">About</a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('panduan') ? 'text-green-600 font-semibold' : 'hover:text-green-600' }} transition"
                            href="{{ route('panduan') }}">How It Works</a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('contact') ? 'text-green-600 font-semibold' : 'hover:text-green-600' }} transition"
                            href="{{ route('contact') }}">Contact</a>
                    </li>
                    @auth
                        @if (!auth()->user()->isAdmin() && !auth()->user()->isBlocked())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('my-auctions.*') ? 'active font-semibold text-green-600' : 'hover:text-green-600' }}"
                                    href="{{ route('my-auctions.index') }}">My Auctions</a>
                            </li>

                            {{-- Menu Messages --}}
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('messages.*') ? 'active font-semibold text-green-600' : 'hover:text-green-600' }}"
                                    href="{{ route('messages.index') }}">
                                    <i class="ti ti-message-circle"></i>
                                    Messages
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
</header>
