@extends('frontend.layouts.app')

@section('title', 'Edit Auction Item - 2RAuctions')

@section('content')
    <section class="my-10">
        <div class="container max-w-2xl mx-auto">
            <div class="border border-gray-300 rounded-lg bg-white p-6 shadow-sm">

                <h1 class="text-2xl font-bold text-gray-900 mb-1">
                    Edit Auction Item
                </h1>

                <p class="text-sm text-gray-500 mb-6">
                    Your updated item will be reviewed again by an admin.
                </p>

                <form action="{{ route('my-auctions.update', $auction->id) }}" method="POST" enctype="multipart/form-data"
                    class="space-y-4">

                    @csrf
                    @method('PUT')

                    {{-- Nama barang --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Item Name
                        </label>

                        <input type="text" name="name" value="{{ old('name', $auction->name) }}" maxlength="150"
                            required class="border border-gray-300 rounded-lg p-2.5 w-full text-sm">
                    </div>

                    {{-- Kategori dan harga --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Category
                            </label>

                            <select name="category" required class="border border-gray-300 rounded-lg p-2.5 w-full text-sm">

                                @php
                                    $categories = [
                                        'Elektronik & Gadget',
                                        'Fashion & Aksesoris',
                                        'Collectibles & Art',
                                        'Otomotif',
                                        'Olahraga & Hobi',
                                    ];

                                    $selectedCategory = old('category', $auction->category);
                                @endphp

                                @if (!in_array($selectedCategory, $categories))
                                    <option value="{{ $selectedCategory }}" selected>
                                        {{ $selectedCategory }}
                                    </option>
                                @endif

                                @foreach ($categories as $category)
                                    <option value="{{ $category }}" @selected($selectedCategory === $category)>
                                        {{ $category }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Starting Price (Rp)
                            </label>

                            <input type="number" name="starting_price"
                                value="{{ old('starting_price', $auction->starting_price) }}" min="1000" step="1"
                                required class="border border-gray-300 rounded-lg p-2.5 w-full text-sm">
                        </div>

                    </div>

                    {{-- Jadwal lelang --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Start Time
                            </label>

                            <input type="datetime-local" name="start_time"
                                value="{{ old('start_time', $auction->start_time->copy()->timezone('Asia/Jakarta')->format('Y-m-d\TH:i')) }}"
                                required class="border border-gray-300 rounded-lg p-2.5 w-full text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                End Time
                            </label>

                            <input type="datetime-local" name="end_time"
                                value="{{ old('end_time', $auction->end_time->copy()->timezone('Asia/Jakarta')->format('Y-m-d\TH:i')) }}"
                                required class="border border-gray-300 rounded-lg p-2.5 w-full text-sm">
                        </div>

                    </div>

                    {{-- Gambar barang saat ini --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Current Photo
                        </label>

                        @php
                            $imgUrl = \Illuminate\Support\Str::startsWith($auction->image, 'frontend/')
                                ? asset($auction->image)
                                : asset('storage/' . $auction->image);
                        @endphp

                        <img src="{{ $imgUrl }}" alt="{{ $auction->name }}" class="border rounded-lg p-2 mb-3"
                            style="width: 150px; height: 150px; object-fit: contain;">
                    </div>

                    {{-- Upload gambar baru (opsional) --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            New Photo (Optional)
                        </label>

                        <input type="file" name="image" accept="image/*"
                            class="border border-gray-300 rounded-lg p-2 w-full text-sm">

                        <p class="text-xs text-gray-500 mt-1">
                            Maximum file size: 2 MB.
                            Leave empty to keep the current photo.
                        </p>
                    </div>

                    {{-- Deskripsi --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Description
                        </label>

                        <textarea name="description" rows="4" required class="border border-gray-300 rounded-lg p-2.5 w-full text-sm">{{ old('description', $auction->description) }}</textarea>
                    </div>

                    {{-- Tombol aksi --}}
                    <div class="flex justify-end gap-2 pt-3 border-t">

                        <a href="{{ route('my-auctions.index') }}"
                            class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 text-sm">
                            Cancel
                        </a>

                        <button type="submit"
                            class="px-5 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 font-semibold text-sm">
                            Save Changes
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </section>
@endsection
