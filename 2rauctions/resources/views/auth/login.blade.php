@extends('frontend.layouts.app')

@section('title', 'Sign In - 2RAuctions')

@section('content')
<section class="my-12">
    <div class="container max-w-md mx-auto">
        <div class="border border-gray-300 rounded-lg bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-bold text-gray-900 mb-1">Sign In to 2RAuctions</h1>
            <p class="text-sm text-gray-500 mb-6">Enter your email or username to continue.</p>

            @if ($errors->any())
                <div class="mb-4 p-3 rounded bg-red-50 border border-red-200 text-red-700 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email or Username</label>
                    <input type="text" name="login" value="{{ old('login') }}" required autofocus
                        class="border border-gray-300 rounded-lg p-2.5 w-full text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required
                        class="border border-gray-300 rounded-lg p-2.5 w-full text-sm">
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center gap-2 text-gray-600">
                        <input type="checkbox" name="remember" class="rounded border-gray-300">
                        <span>Remember me</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-green-600 text-white hover:bg-green-700 font-semibold text-sm">
                    Sign In
                </button>
            </form>

            <p class="text-center text-sm text-gray-600 mt-5">
                Don't have an account? <a href="{{ route('register') }}" class="text-green-600 font-medium hover:underline">Register</a>
            </p>
        </div>
    </div>
</section>
@endsection