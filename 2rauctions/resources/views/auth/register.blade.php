@extends('frontend.layouts.app')

@section('title', 'Register - 2RAuctions')

@section('content')
<section class="my-12">
    <div class="container max-w-md mx-auto">
        <div class="border border-gray-300 rounded-lg bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-bold text-gray-900 mb-1">Create an Account</h1>
            <p class="text-sm text-gray-500 mb-6">Join 2RAuctions to bid and list items for auction.</p>

            @if ($errors->any())
                <div class="mb-4 p-3 rounded bg-red-50 border border-red-200 text-red-700 text-sm">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="border border-gray-300 rounded-lg p-2.5 w-full text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" required
                        class="border border-gray-300 rounded-lg p-2.5 w-full text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="border border-gray-300 rounded-lg p-2.5 w-full text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password (min. 8 characters)</label>
                    <input type="password" name="password" required
                        class="border border-gray-300 rounded-lg p-2.5 w-full text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                        class="border border-gray-300 rounded-lg p-2.5 w-full text-sm">
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-green-600 text-white hover:bg-green-700 font-semibold text-sm">
                    Register
                </button>
            </form>

            <p class="text-center text-sm text-gray-600 mt-5">
                Already have an account? <a href="{{ route('login') }}" class="text-green-600 font-medium hover:underline">Sign In</a>
            </p>
        </div>
    </div>
</section>
@endsection