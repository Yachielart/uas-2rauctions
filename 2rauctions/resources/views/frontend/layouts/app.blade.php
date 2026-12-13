<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Website Lelang - 2RAuctions')</title>

    <!-- Tiny Slider & Swiper CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.4/tiny-slider.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Head Partial -->
    @include('frontend.partials.head')

    <!-- CSS Tambahan -->
    @stack('styles')
</head>

<body>

    <!-- Navbar -->
    @include('frontend.partials.navbar')

    <!-- Konten Halaman -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @include('frontend.partials.footer')

    <!-- Modal Quick View & Create Barang Lelang -->
    @include('frontend.partials.modal-product')

    <!-- Libs JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simplebar@6.2.5/dist/simplebar.min.js"></script>

    <!-- Theme JS -->
    <script src="{{ asset('frontend/assets/js/main.js') }}"></script>

    <!-- Countdown -->
    <script src="{{ asset('frontend/assets/js/vendors/countdown.js') }}"></script>

    <!-- Tiny Slider -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.2/min/tiny-slider.js"></script>
    <script src="{{ asset('frontend/assets/js/vendors/tns-slider.js') }}"></script>

    <!-- Zoom -->
    <script src="{{ asset('frontend/assets/js/vendors/zoom.js') }}"></script>

    <!-- Language -->
    <script src="{{ asset('frontend/assets/js/vendors/language.js') }}"></script>

    <!-- Swiper -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="{{ asset('frontend/assets/js/vendors/swiper.js') }}"></script>

    <!-- Validation -->
    <script src="{{ asset('frontend/assets/js/vendors/validation.js') }}"></script>

    <!-- Script Tambahan Setiap Halaman -->
    @stack('scripts')

</body>

</html>