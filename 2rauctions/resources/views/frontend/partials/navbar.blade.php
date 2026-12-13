<header class="border-b">
    <!-- Baris Atas: Logo, Search, Ikon -->
    <div class="pt-5 pb-3">
        <div class="container">
            <div class="flex flex-wrap w-full items-center justify-between">
                <div class="lg:w-1/6 md:w-1/2 w-2/5">
                    <a class="navbar-brand" href="{{ url('/') }}">
                        <img src="{{ asset('frontend/assets/images/logo/freshcart-logo.svg') }}"
                            alt="FreshCart Logo" />
                    </a>
                </div>
                <div class="lg:w-2/5 hidden lg:block">
                    <form action="#">
                        <div class="relative">
                            <label for="searchProducts" class="invisible hidden">Search</label>
                            <input
                                class="border border-gray-300 text-gray-900 rounded-lg focus:shadow-[0_0_0_.25rem_rgba(10,173,10,.25)] focus:ring-green-600 focus:ring-0 focus:border-green-600 block p-2 px-3 disabled:opacity-50 disabled:pointer-events-none w-full text-base"
                                type="search" placeholder="Search for products" id="searchProducts" />
                            <button class="absolute right-0 top-0 p-3" type="button">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-search"
                                    width="16" height="16" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                    <path d="M21 21l-6 -6" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
                <div class="lg:w-1/5 text-end md:w-1/2 w-3/5">
                    <div class="flex gap-7 items-center justify-end">
                        <div>
                            <a href="#!" class="relative">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-heart"
                                    width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path
                                        d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" />
                                </svg>
                                <span
                                    class="absolute top-0 -mt-1 left-full rounded-full h-5 w-5 -ml-2 bg-green-600 text-white text-center font-semibold text-sm">
                                    5
                                </span>
                            </a>
                        </div>
                        <div>
                            <a href="#!" class="text-gray-600" data-bs-toggle="modal" data-bs-target="#userModal">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user"
                                    width="22" height="22" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                    <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                </svg>
                            </a>
                        </div>
                        <div>
                            <button type="button" class="text-gray-600 relative" data-bs-toggle="offcanvas"
                                data-bs-target="#offcanvasRight" role="button" aria-controls="offcanvasRight">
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
                                    class="absolute top-0 -mt-1 left-full rounded-full h-5 w-5 -ml-3 bg-green-600 text-white text-center font-semibold text-sm">
                                    0
                                </span>
                            </button>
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
                <!-- Tombol Create Pemicu Modal Gambar 1 -->
                <div>
                    <button
                        class="btn inline-flex items-center gap-x-2 bg-green-600 text-white border-green-600 hover:text-white hover:bg-green-700 hover:border-green-700 focus:outline-none focus:ring-4 focus:ring-green-300"
                        type="button" data-bs-toggle="modal" data-bs-target="#createProductModal">
                        Create
                    </button>
                </div>

                <!-- Menu Utama -->
                <ul class="flex flex-wrap items-center gap-6 text-gray-800 font-medium">
                    <li>
                        <a class="hover:text-green-600 transition" href="{{ url('/') }}">Home</a>
                    </li>
                    <li>
                        <a class="hover:text-green-600 transition" href="{{ url('/about') }}">About</a>
                    </li>
                    <li>
                        <a class="hover:text-green-600 transition" href="{{ url('/ikut') }}">Cara Ikut</a>
                    </li>
                    <li>
                        <a class="hover:text-green-600 transition" href="{{ url('/contact') }}">Contact</a>
                    </li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('lelang.saya') ? 'active' : '' }} font-semibold text-green-600" href="{{ route('lelang.saya') }}">Lelang Saya</a>
</li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<!-- Modal Sign In (Gambar 2: Muncul saat ikon orang di kanan atas diklik) -->
<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-8">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-gray-900" id="userModalLabel">Sign In</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-x text-gray-700"
                        width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M18 6l-12 12" />
                        <path d="M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="modal-body p-0">
                <form action="#" method="POST" class="needs-validation" novalidate>
                    <div class="mb-4">
                        <label for="signInEmail" class="mb-2 block text-sm font-medium text-gray-800">Email Address</label>
                        <input type="email" name="email"
                            class="form-control border border-gray-300 text-gray-900 rounded-lg focus:shadow-[0_0_0_.25rem_rgba(10,173,10,.25)] focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-base"
                            id="signInEmail" placeholder="Enter your email" required />
                        <div class="invalid-feedback">Please enter your email.</div>
                    </div>
                    <div class="mb-4">
                        <label for="signInPassword" class="mb-2 block text-sm font-medium text-gray-800">Password</label>
                        <div class="relative">
                            <input type="password" name="password"
                                class="form-control border border-gray-300 text-gray-900 rounded-lg focus:shadow-[0_0_0_.25rem_rgba(10,173,10,.25)] focus:ring-green-600 focus:border-green-600 block p-2.5 pr-14 w-full text-base"
                                id="signInPassword" placeholder="Enter your password" required />
                            <button type="button"
                                onclick="const p = document.getElementById('signInPassword'); p.type = p.type === 'password' ? 'text' : 'password'; this.textContent = p.type === 'password' ? 'Show' : 'Hide';"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-green-600 text-sm font-medium cursor-pointer">
                                Show
                            </button>
                        </div>
                        <div class="invalid-feedback">Please enter your password.</div>
                    </div>

                    <div class="flex justify-between items-center mb-5 text-sm">
                        <div class="flex items-center gap-2">
                            <input type="checkbox" id="rememberMe" name="remember"
                                class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-600">
                            <label for="rememberMe" class="text-gray-600">Remember Me</label>
                        </div>
                        <a href="#!" class="text-green-600 hover:underline">Forgot Password?</a>
                    </div>

                    <button type="submit"
                        class="btn w-full inline-flex items-center justify-center bg-green-600 text-white border-green-600 hover:bg-green-700 py-2.5 font-medium">
                        Sign In
                    </button>
                </form>
            </div>
            <div class="modal-footer flex border-0 justify-center mt-4 p-0 text-sm text-gray-600">
                Don't have an account?
                <a href="#!" class="text-green-600 font-medium ml-1" data-bs-toggle="modal" data-bs-target="#signUpModal">Sign Up</a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Sign Up (Muncul saat klik "Sign Up" di bagian bawah modal Sign In) -->
<div class="modal fade" id="signUpModal" tabindex="-1" aria-labelledby="signUpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-8">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-gray-900" id="signUpModalLabel">Sign Up</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-x text-gray-700"
                        width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M18 6l-12 12" />
                        <path d="M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="modal-body p-0">
                <form action="#" method="POST" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="fullName" class="mb-2 block text-sm font-medium text-gray-800">Name</label>
                        <input type="text" name="name"
                            class="form-control border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-base"
                            id="fullName" placeholder="Enter Your Name" required />
                    </div>
                    <div class="mb-3">
                        <label for="signUpEmail" class="mb-2 block text-sm font-medium text-gray-800">Email address</label>
                        <input type="email" name="email"
                            class="form-control border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-base"
                            id="signUpEmail" placeholder="Enter Email address" required />
                    </div>
                    <div class="mb-5">
                        <label for="signUpPassword" class="mb-2 block text-sm font-medium text-gray-800">Password</label>
                        <input type="password" name="password"
                            class="form-control border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-base"
                            id="signUpPassword" placeholder="Enter Password" required />
                    </div>
                    <button type="submit"
                        class="btn w-full inline-flex items-center justify-center bg-green-600 text-white border-green-600 hover:bg-green-700 py-2.5 font-medium">
                        Sign Up
                    </button>
                </form>
            </div>
            <div class="modal-footer flex border-0 justify-center mt-4 p-0 text-sm text-gray-600">
                Already have an account?
                <a href="#!" class="text-green-600 font-medium ml-1" data-bs-toggle="modal" data-bs-target="#userModal">Sign in</a>
            </div>
        </div>
    </div>
</div>