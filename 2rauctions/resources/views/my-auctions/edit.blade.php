@extends('frontend.layouts.app')

@section('title', 'Edit Auction - 2RAuctions')

@section('content')
    @php
        $imgUrl = \Illuminate\Support\Str::startsWith($auction->image, 'frontend/')
            ? asset($auction->image)
            : asset('storage/' . $auction->image);
    @endphp

    <section class="py-10 bg-gray-50" style="padding: 40px 16px;">
        <div style="max-width: 760px; width: 100%; margin: 0 auto;">
            <div class="mb-4" style="margin-bottom: 16px;">
                <a href="{{ route('my-auctions.index') }}"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-green-600 hover:text-green-700 hover:underline">
                    &larr; Back to My Auctions
                </a>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl shadow-sm"
                style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 28px;">
                <div class="border-b border-gray-100 pb-4 mb-6"
                    style="padding-bottom: 16px; margin-bottom: 24px; border-bottom: 1px solid #f3f4f6;">
                    <h1 class="text-2xl font-bold text-gray-900 mb-1" style="margin: 0 0 4px 0;">Edit Auction Item</h1>
                    <p class="text-sm text-gray-500 mb-0" style="margin: 0;">
                        Update your item details before resubmitting for verification.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 p-3.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm"
                        style="margin-bottom: 20px; padding: 12px 14px; border-radius: 8px; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('my-auctions.update', $auction->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4" style="margin-bottom: 16px;">
                        <label for="editName" class="block text-sm font-semibold text-gray-800 mb-1.5">Product Name</label>
                        <input type="text" id="editName" name="name" value="{{ old('name', $auction->name) }}"
                            required
                            class="border border-gray-300 text-gray-900 rounded-lg focus:ring-2 focus:ring-green-600/20 focus:border-green-600 block px-3.5 py-2.5 w-full text-sm" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4" style="margin-bottom: 16px;">
                        <div>
                            <label for="editCategory"
                                class="block text-sm font-semibold text-gray-800 mb-1.5">Category</label>
                            <select id="editCategory" name="category" required
                                class="border border-gray-300 text-gray-900 bg-white rounded-lg focus:ring-2 focus:ring-green-600/20 focus:border-green-600 block px-3.5 py-2.5 w-full text-sm">
                                @foreach (['Elektronik & Gadget', 'Fashion & Aksesoris', 'Collectibles & Art', 'Otomotif', 'Olahraga & Hobi'] as $cat)
                                    <option value="{{ $cat }}" @selected(old('category', $auction->category) === $cat)>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="editStartingPrice" class="block text-sm font-semibold text-gray-800 mb-1.5">Starting
                                Price (Rp)</label>
                            <input type="number" id="editStartingPrice" name="starting_price" min="1000" step="1"
                                value="{{ old('starting_price', $auction->starting_price) }}" required
                                class="border border-gray-300 text-gray-900 rounded-lg focus:ring-2 focus:ring-green-600/20 focus:border-green-600 block px-3.5 py-2.5 w-full text-sm" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4" style="margin-bottom: 16px;">
                        <div>
                            <label for="editStartTime" class="block text-sm font-semibold text-gray-800 mb-1.5">Start
                                Time</label>
                            <input type="datetime-local" id="editStartTime" name="start_time"
                                value="{{ old('start_time', $auction->start_time?->copy()->timezone('Asia/Jakarta')->format('Y-m-d\TH:i')) }}"
                                required
                                class="border border-gray-300 text-gray-900 rounded-lg focus:ring-2 focus:ring-green-600/20 focus:border-green-600 block px-3.5 py-2.5 w-full text-sm" />
                        </div>
                        <div>
                            <label for="editEndTime" class="block text-sm font-semibold text-gray-800 mb-1.5">End
                                Time</label>
                            <input type="datetime-local" id="editEndTime" name="end_time"
                                value="{{ old('end_time', $auction->end_time?->copy()->timezone('Asia/Jakarta')->format('Y-m-d\TH:i')) }}"
                                required
                                class="border border-gray-300 text-gray-900 rounded-lg focus:ring-2 focus:ring-green-600/20 focus:border-green-600 block px-3.5 py-2.5 w-full text-sm" />
                        </div>
                    </div>

                    <div class="mb-5" style="margin-bottom: 20px;">
                        <label for="editDescription"
                            class="block text-sm font-semibold text-gray-800 mb-1.5">Description</label>
                        <textarea id="editDescription" name="description" rows="4" required
                            class="border border-gray-300 text-gray-900 rounded-lg focus:ring-2 focus:ring-green-600/20 focus:border-green-600 block px-3.5 py-2.5 w-full text-sm">{{ old('description', $auction->description) }}</textarea>
                    </div>

                    <div class="mb-6 pt-4 border-t border-gray-100"
                        style="margin-bottom: 24px; padding-top: 16px; border-top: 1px solid #f3f4f6;">
                        <div class="flex flex-col sm:flex-row sm:items-start gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-gray-800 mb-2">Current Image</label>
                                <div class="p-3 border border-gray-200 rounded-xl bg-gray-50 inline-flex items-center justify-center"
                                    style="width: 148px; height: 148px; overflow: hidden;">
                                    <img src="{{ $imgUrl }}" alt="{{ $auction->name }}"
                                        style="max-height: 124px; max-width: 100%; width: auto; height: auto; object-fit: contain;" />
                                </div>
                            </div>

                            <div class="flex-1">
                                <label for="editImage" class="block text-sm font-semibold text-gray-800 mb-1.5">
                                    Replace Image <span class="text-xs font-normal text-gray-500">(optional)</span>
                                </label>
                                <input type="file" id="editImage" name="image" accept="image/*"
                                    class="border border-gray-300 bg-gray-50 text-gray-900 rounded-lg p-2 w-full text-sm" />
                                <p class="text-xs text-gray-500 mt-1.5 mb-0">
                                    Upload gambar baru jika ingin mengganti foto barang saat ini.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-5 border-t border-gray-100 flex justify-end gap-3"
                        style="padding-top: 20px; border-top: 1px solid #f3f4f6; display: flex; justify-content: flex-end; gap: 12px;">
                        <a href="{{ route('my-auctions.index') }}"
                            class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 text-sm font-semibold transition">
                            Cancel
                        </a>
                        <button type="submit"
                            class="px-6 py-2.5 rounded-lg bg-green-600 text-white hover:bg-green-700 text-sm font-semibold transition">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
