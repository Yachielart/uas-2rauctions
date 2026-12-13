@extends('frontend.layouts.app')

@section('title', 'Beranda - 2RAuctions')

@push('styles')
<style>
    /* Hilangkan ikon error bawaan Bootstrap */
    .form-control.is-invalid,
    .was-validated .form-control:invalid {
        background-image: none !important;
        padding-right: 12px !important;
    }

    /* Pesan error di bawah input */
    .invalid-feedback {
        display: none;
        width: 100%;
        margin-top: 5px;
        font-size: 14px;
        color: #dc3545;
    }

    .was-validated .form-control:invalid ~ .invalid-feedback {
        display: block;
    }

    .was-validated .relative:has(.form-control:invalid) + .invalid-feedback {
        display: block;
    }

    /* Posisi tombol Show */
    [data-toggle-password] {
        z-index: 2;
    }
</style>
@endpush

@section('content')

    <!-- Hero Section -->
    <section class="mt-8">
        <div class="container">
            <div class="swiper-container swiper" id="swiper-1" data-pagination-type="" data-speed="400"
                data-space-between="100" data-pagination="true" data-navigation="false" data-autoplay="true"
                data-autoplay-delay="3000" data-effect="fade"
                data-breakpoints='{"480": {"slidesPerView": 1}, "768": {"slidesPerView": 1}, "1024": {"slidesPerView": 1}}'>

                <div class="swiper-wrapper pb-8">
                    <!-- Slide 1 -->
                    <div class="swiper-slide rounded-lg"
                        style="background: url({{ asset('frontend/assets/images/slider/slide-1.jpg') }}) no-repeat; background-size: cover; border-radius: 0.5rem; background-position: center">
                        <div class="lg:py-32 p-12 lg:pl-12 xl:w-2/5 md:w-3/5">
                            <span
                                class="inline-block p-2 text-sm align-baseline leading-none rounded-lg bg-yellow-500 text-gray-900 font-semibold">
                                Opening Sale Discount 50%
                            </span>

                            <div class="my-7 flex flex-col gap-2">
                                <h1 class="text-gray-900 text-xl lg:text-5xl font-bold leading-tight">
                                    SuperMarket For Fresh Grocery
                                </h1>

                                <p class="text-md font-light">
                                    Introduced a new model for online grocery shopping and convenient home delivery.
                                </p>
                            </div>

                            <a href="#!"
                                class="btn inline-flex items-center gap-x-2 bg-gray-800 text-white border-gray-800 disabled:opacity-50 disabled:pointer-events-none hover:text-white hover:bg-gray-900 hover:border-gray-900 active:bg-gray-900 active:border-gray-900 focus:outline-none focus:ring-4 focus:ring-gray-300">
                                Shop Now
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="icon icon-tabler icon-tabler-arrow-right inline-block"
                                    width="14" height="14" viewBox="0 0 24 24"
                                    stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M5 12l14 0" />
                                    <path d="M13 18l6 -6" />
                                    <path d="M13 6l6 6" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="swiper-slide rounded-lg"
                        style="background: url({{ asset('frontend/assets/images/slider/slider-2.jpg') }}) no-repeat; background-size: cover; border-radius: 0.5rem; background-position: center">
                        <div class="lg:py-32 lg:pl-12 lg:pr-6 px-12 py-12 xl:w-2/5 md:w-3/5">
                            <span
                                class="inline-block p-2 text-sm align-baseline leading-none rounded-lg bg-yellow-500 text-gray-900 font-semibold">
                                Free Shipping - orders over $100
                            </span>
                            <div class="my-7 flex flex-col gap-2">
                                <h2 class="text-gray-900 text-xl lg:text-5xl font-bold leading-tight">
                                    Free Shipping on <br /> orders over <span class="text-green-600">$100</span>
                                </h2>
                                <p class="text-md font-light">
                                    Free Shipping to First-Time Customers Only, After promotions and discounts are applied.
                                </p>
                            </div>
                            <a href="#!"
                                class="btn inline-flex items-center gap-x-2 bg-gray-800 text-white border-gray-800 hover:text-white hover:bg-gray-900">
                                Shop Now
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="icon icon-tabler icon-tabler-arrow-right inline-block"
                                    width="14" height="14" viewBox="0 0 24 24"
                                    stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M5 12l14 0" />
                                    <path d="M13 18l6 -6" />
                                    <path d="M13 6l6 6" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="swiper-pagination !bottom-14"></div>

                <!-- Navigation -->
                <div class="swiper-navigation">
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Categories -->
    <section class="mt-8">
        <div class="container">
            <div class="flex flex-wrap">
                <div class="w-full">
                    <h2 class="text-lg absolute z-10">Featured Categories</h2>
                </div>
            </div>

            <div class="swiper-container swiper" id="swiper-categories" data-pagination-type="" data-speed="400"
                data-space-between="20" data-pagination="false" data-navigation="true" data-autoplay="true"
                data-autoplay-delay="3000" data-effect="slide"
                data-breakpoints='{"480": {"slidesPerView": 2}, "768": {"slidesPerView": 3}, "1024": {"slidesPerView": 6}}'>

                <div class="swiper-wrapper py-12">
                    <div class="swiper-slide">
                        <a href="#!">
                            <div
                                class="relative rounded-lg break-words border bg-white border-gray-300 transition duration-75 hover:transition hover:duration-500 ease-in-out hover:border-green-600 hover:shadow-md">
                                <div class="py-8 text-center">
                                    <img src="{{ asset('frontend/assets/images/category/category-dairy-bread-eggs.jpg') }}"
                                        alt="Dairy, Bread & Eggs" class="mb-3 m-auto" />
                                    <div class="text-base">Dairy, Bread & Eggs</div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="swiper-slide">
                        <a href="#!">
                            <div
                                class="relative rounded-lg break-words border bg-white border-gray-300 transition duration-75 hover:transition hover:duration-500 ease-in-out hover:border-green-600 hover:shadow-md">
                                <div class="py-8 text-center">
                                    <img src="{{ asset('frontend/assets/images/category/category-snack-munchies.jpg') }}"
                                        alt="Snack & Munchies" class="mb-3 m-auto" />
                                    <div class="text-base">Snack & Munchies</div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="swiper-slide">
                        <a href="#!">
                            <div
                                class="relative rounded-lg break-words border bg-white border-gray-300 transition duration-75 hover:transition hover:duration-500 ease-in-out hover:border-green-600 hover:shadow-md">
                                <div class="py-8 text-center">
                                    <img src="{{ asset('frontend/assets/images/category/category-bakery-biscuits.jpg') }}"
                                        alt="Bakery & Biscuits" class="mb-3 m-auto" />
                                    <div class="text-base">Bakery & Biscuits</div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="swiper-slide">
                        <a href="#!">
                            <div
                                class="relative rounded-lg break-words border bg-white border-gray-300 transition duration-75 hover:transition hover:duration-500 ease-in-out hover:border-green-600 hover:shadow-md">
                                <div class="py-8 text-center">
                                    <img src="{{ asset('frontend/assets/images/category/category-instant-food.jpg') }}"
                                        alt="Instant Food" class="mb-3 m-auto" />
                                    <div class="text-base">Instant Food</div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="swiper-slide">
                        <a href="#!">
                            <div
                                class="relative rounded-lg break-words border bg-white border-gray-300 transition duration-75 hover:transition hover:duration-500 ease-in-out hover:border-green-600 hover:shadow-md">
                                <div class="py-8 text-center">
                                    <img src="{{ asset('frontend/assets/images/category/category-tea-coffee-drinks.jpg') }}"
                                        alt="Tea, Coffee & Drinks" class="mb-3 m-auto" />
                                    <div class="text-base">Tea, Coffee & Drinks</div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="swiper-slide">
                        <a href="#!">
                            <div
                                class="relative rounded-lg break-words border bg-white border-gray-300 transition duration-75 hover:transition hover:duration-500 ease-in-out hover:border-green-600 hover:shadow-md">
                                <div class="py-8 text-center">
                                    <img src="{{ asset('frontend/assets/images/category/category-fruits-vegetables.jpg') }}"
                                        alt="Fruits & Vegetables" class="mb-3 m-auto" />
                                    <div class="text-base">Fruits & Vegetables</div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="swiper-pagination"></div>

                <!-- Navigation -->
                <div class="swiper-navigation">
                    <div class="swiper-button-next top-[28px]"></div>
                    <div class="swiper-button-prev top-[28px] !right-0 !left-auto mx-10"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Daily Best Sells -->
    <section>
        <div class="container">
            <div class="flex flex-wrap">
                <div class="md:w-full mb-6">
                    <h2 class="text-lg">Daily Best Sells</h2>
                </div>
            </div>

            <div class="block w-full overflow-x-auto scrolling-touch pb-6">
                <div class="xl:grid gap-4 grid-cols-1 md:grid-cols-2 xl:grid-cols-4 flex-nowrap flex">

                    <!-- Banner -->
                    <div class="flex-0 block w-full md:w-auto">
                        <div class="pt-8 px-6 rounded-lg"
                            style="background: url({{ asset('frontend/assets/images/banner/banner-deal.jpg') }}) no-repeat; background-size: cover; height: 470px">

                            <div class="flex flex-col gap-5">
                                <div class="flex flex-col gap-2">
                                    <h3 class="text-lg text-white">
                                        100% Organic Coffee Beans.
                                    </h3>

                                    <p class="text-white text-base">
                                        Get the best deal before close.
                                    </p>
                                </div>

                                <div>
                                    <a href="#!"
                                        class="btn inline-flex items-center gap-x-2 bg-green-600 text-white border-green-600 disabled:opacity-50 disabled:pointer-events-none hover:text-white hover:bg-green-700 hover:border-green-700 active:bg-green-700 active:border-green-700 focus:outline-none focus:ring-4 focus:ring-green-300">
                                        <span>Shop Now</span>
                                        <span>
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="icon icon-tabler icon-tabler-arrow-right"
                                                width="14" height="14" viewBox="0 0 24 24"
                                                stroke-width="2" stroke="currentColor" fill="none"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M5 12l14 0"></path>
                                                <path d="M13 18l6 -6"></path>
                                                <path d="M13 6l6 6"></path>
                                            </svg>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- LOOP: kartu produk best seller harian -->
                    <div class="flex-0 block w-full md:w-auto">
                        <div
                            class="relative flex flex-col min-w-0 rounded-lg break-words border bg-white border-gray-300 card-product">

                            <div class="flex-auto p-4">

                                <!-- Gambar Produk -->
                                <div class="text-center relative flex justify-center">
                                    <a href="#!" data-bs-toggle="modal" data-bs-target="#quickViewModal">
                                        <img src="{{ asset('frontend/assets/images/products/product-img-11.jpg') }}"
                                            alt="Roast Ground Coffee" class="mb-3 m-auto" />
                                    </a>
                                </div>

                                <div class="flex flex-col gap-3">
                                    <a href="#!" class="text-decoration-none text-gray-500">
                                        <small>Tea, Coffee & Drinks</small>
                                    </a>

                                    <div class="flex flex-col gap-2">
                                        <h3 class="text-base truncate">
                                            <a href="#!" data-bs-toggle="modal" data-bs-target="#quickViewModal">Roast Ground Coffee</a>
                                        </h3>

                                        <div class="flex justify-between items-center">
                                            <div>
                                                <span class="text-gray-900 font-semibold">$13</span>
                                                <span class="line-through text-gray-500">$18</span>
                                            </div>

                                            <div>
                                                <div class="flex items-center">
                                                    <small class="text-yellow-500 flex items-center">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="icon icon-tabler icon-tabler-star-filled"
                                                            width="14" height="14" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path
                                                                d="M8.243 7.34l-6.38 .925l-.113 .023a1 1 0 0 0 -.44 1.684l4.622 4.499l-1.09 6.355l-.013 .11a1 1 0 0 0 1.464 .944l5.706 -3l5.693 3l.1 .046a1 1 0 0 0 1.352 -1.1l-1.091 -6.355l4.624 -4.5l.078 -.085a1 1 0 0 0 -.633 -1.62l-6.38 -.926l-2.852 -5.78a1 1 0 0 0 -1.794 0l-2.853 5.78z"
                                                                stroke-width="0" fill="currentColor" />
                                                        </svg>
                                                    </small>

                                                    <span class="text-gray-700 text-sm ml-2">4.5</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Tombol Pemicu Quick View Modal -->
                                    <div class="grid">
                                        <button type="button"
                                            data-bs-toggle="modal"
                                            data-bs-target="#quickViewModal"
                                            class="btn bg-green-600 text-white border-green-600 disabled:opacity-50 disabled:pointer-events-none hover:text-white hover:bg-green-700 hover:border-green-700 active:bg-green-700 active:border-green-700 focus:outline-none focus:ring-4 focus:ring-green-300">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="icon icon-tabler icon-tabler-plus"
                                                width="14" height="14" viewBox="0 0 24 24"
                                                stroke-width="3" stroke="currentColor" fill="none"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M12 5l0 14"></path>
                                                <path d="M5 12l14 0"></path>
                                            </svg>

                                            Add to Cart
                                        </button>
                                    </div>

                                    <div class="flex justify-start text-center">
                                        <div class="deals-countdown w-full"
                                            data-countdown="2028/10/10 00:00:00">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END LOOP -->

                </div>
            </div>
        </div>
    </section>

@endsection