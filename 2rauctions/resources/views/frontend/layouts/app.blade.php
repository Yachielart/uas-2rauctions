<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', '2RAuctions - Online Auction Platform')</title>

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend/assets/images/favicon/favicon.ico') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.46.0/tabler-icons.min.css" />
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/theme.css') }}" />
    @stack('styles')
</head>

<body>
    @include('frontend.partials.navbar')

    @if (session('success'))
        <div class="container mt-4">
            <div class="p-3 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm flex justify-between items-center">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="font-bold">&times;</button>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="container mt-4">
            <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    @include('frontend.partials.footer')

    @include('frontend.partials.modal-auth')
    @include('frontend.partials.modal-product')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('frontend/assets/js/vendors/language.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/vendors/validation.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/theme.min.js') }}"></script>
    @stack('scripts')
</body>

</html>