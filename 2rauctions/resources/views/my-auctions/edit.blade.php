@extends('frontend.layouts.app')

@section('title', 'Edit Auction - 2RAuctions')

@section('content')
@php
    $imgUrl = \Illuminate\Support\Str::startsWith($auction->image, 'frontend/')
        ? asset($auction->image)
        : asset('storage/' . $auction->image);
@endphp

<section class="my-10">
    <div class="container">
        <div class="mb-4">
            <a href="{{ route('my-auctions.index') }}" class="text-sm text-green-600 hover:underline">
                &larr; Back to My Auctions
            </a>
        </div>

        <div class="max-w-2xl mx-auto bg-white border border-gray-300 rounded-xl p-6 md:p-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-1">Edit Auction Item</h1>
            <p class="text-sm text-gray-500 mb-6">
                Update your item details before resubmitting for verification.
            </p>

            @if ($errors->any())
                <div class="mb-5 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('my-auctions.update', $auction->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="editName" class="block text-sm font-semibold text-gray-800 mb-1.5">Product Name</label>
                    <input type="text" id="editName" name="name" value="{{ old('name', $auction->name) }}" required
                        class="border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-sm" />
                </div>

                <div class="mb-4">
                    <label for="editCategory" class="block text-sm font-semibold text-gray-800 mb-1.5">Category</label>
                    <select id="editCategory" name="category" required
                        class="border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-sm">
                        @foreach (['Elektronik & Gadget', 'Fashion & Aksesoris', 'Collectibles & Art', 'Otomotif', 'Olahraga & Hobi'] as $cat)
                            <option value="{{ $cat }}" @selected(old('category', $auction->category) === $cat)>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label for="editStartingPrice" class="block text-sm font-semibold text-gray-800 mb-1.5">Starting Price (Rp)</label>
                    <input type="number" id="editStartingPrice" name="starting_price" min="1000" step="1000"
                        value="{{ old('starting_price', $auction->starting_price) }}" required
                        class="border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-sm" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="editStartTime" class="block text-sm font-semibold text-gray-800 mb-1.5">Start Time</label>
                        <input type="datetime-local" id="editStartTime" name="start_time"
                            value="{{ old('start_time', $auction->start_time?->format('Y-m-d\TH:i')) }}" required
                            class="border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-sm" />
                    </div>
                    <div>
                        <label for="editEndTime" class="block text-sm font-semibold text-gray-800 mb-1.5">End Time</label>
                        <input type="datetime-local" id="editEndTime" name="end_time"
                            value="{{ old('end_time', $auction->end_time?->format('Y-m-d\TH:i')) }}" required
                            class="border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-sm" />
                    </div>
                </div>

                <div class="mb-4">
                    <label for="editDescription" class="block text-sm font-semibold text-gray-800 mb-1.5">Description</label>
                    <textarea id="editDescription" name="description" rows="4" required
                        class="border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-sm">{{ old('description', $auction->description) }}</textarea>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Current Image</label>
                    <div class="mb-3 p-3 border border-gray-200 rounded-lg bg-gray-50 inline-flex items-center justify-center"
                        style="height: 150px; overflow: hidden;">
                        <img src="{{ $imgUrl }}" alt="{{ $auction->name }}"
                            style="max-height: 130px; max-width: 100%; width: auto; height: auto; object-fit: contain;" />
                    </div>

                    <label for="editImage" class="block text-sm font-semibold text-gray-800 mb-1.5">
                        Replace Image <span class="text-xs font-normal text-gray-500">(optional)</span>
                    </label>
                    <input type="file" id="editImage" name="image" accept="image/*"
                        class="border border-gray-300 text-gray-900 rounded-lg p-2 w-full text-sm" />
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('my-auctions.index') }}"
                        class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 text-sm font-semibold">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-6 py-2.5 rounded-lg bg-green-600 text-white hover:bg-green-700 text-sm font-semibold">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection