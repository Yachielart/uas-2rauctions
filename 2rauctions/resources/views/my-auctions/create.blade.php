@extends('frontend.layouts.app')

@section('title', 'Submit Auction Item - 2RAuctions')

@section('content')
    <section class="my-10">
        <div class="container max-w-2xl mx-auto">
            <div class="border border-gray-300 rounded-lg bg-white p-6 shadow-sm">
                <h1 class="text-2xl font-bold text-gray-900 mb-1">Submit New Auction Item</h1>
                <p class="text-sm text-gray-500 mb-6">Your submission will be reviewed by an admin before going live.</p>

                @if ($errors->any())
                    <div class="mb-4 p-3 rounded bg-red-50 border border-red-200 text-red-700 text-sm">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('my-auctions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="border border-gray-300 rounded-lg p-2.5 w-full text-sm">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                            <select name="category" required class="border border-gray-300 rounded-lg p-2.5 w-full text-sm">
                                <option value="Electronics & Gadgets">Electronics &amp; Gadgets</option>
                                <option value="Fashion & Accessories">Fashion &amp; Accessories</option>
                                <option value="Collectibles & Art">Collectibles &amp; Art</option>
                                <option value="Automotive">Automotive</option>
                                <option value="Hobbies & Sports">Hobbies &amp; Sports</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Starting Price (Rp)</label>
                            <input type="number" name="starting_price" value="{{ old('starting_price') }}" min="1000"
                                step="1000" required class="border border-gray-300 rounded-lg p-2.5 w-full text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Start Time</label>
                            <input type="datetime-local" name="start_time"
                                value="{{ old('start_time', now()->timezone('Asia/Jakarta')->addMinutes(10)->format('Y-m-d\TH:i')) }}"
                                required class="border border-gray-300 rounded-lg p-2.5 w-full text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">End Time</label>
                            <input type="datetime-local" name="end_time"
                                value="{{ old('end_time', now()->timezone('Asia/Jakarta')->addDays(2)->format('Y-m-d\TH:i')) }}"
                                class="border border-gray-300 rounded-lg p-2.5 w-full text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Item Photo (max 2MB)</label>
                        <input type="file" name="image" accept="image/*" required
                            class="border border-gray-300 rounded-lg p-2 w-full text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="4" required class="border border-gray-300 rounded-lg p-2.5 w-full text-sm">{{ old('description') }}</textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t">
                        <a href="{{ route('my-auctions.index') }}"
                            class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 text-sm">Cancel</a>
                        <button type="submit"
                            class="px-5 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 font-semibold text-sm">
                            Submit Item
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
