<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Auction Admin')</title>

    <meta name="description" content="Halaman Admin E-Auction">
    <meta name="author" content="E-Auction">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('admin/assets/images/favicon.ico') }}">

    <!-- Local Third-Party Libraries -->
    <link rel="stylesheet" href="{{ asset('admin/assets/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/libs/apexcharts/apexcharts.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/libs/flatpickr/flatpickr.min.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/main.css') }}">

    @stack('styles')
</head>

<body>

    <!-- Sidebar -->
    @include('admin.partials.sidebar')

    <div class="main-wrapper">

        <!-- Navbar -->
        @include('admin.partials.navbar')

        <!-- Konten Utama -->
        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        @include('admin.partials.footer')

    </div>

    <!-- Scripts -->
    <script src="{{ asset('admin/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/dashboard.js') }}"></script>

    @stack('scripts')

</body>

</html>