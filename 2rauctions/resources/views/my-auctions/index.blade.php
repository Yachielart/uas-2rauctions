@extends('frontend.layouts.app')

@section('title', 'My Auctions - 2RAuctions')

@section('content')
    <section class="my-10">
        <div class="container">
            <div class="mb-6">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900">My Auctions</h1>
                <p class="text-sm text-gray-500 mt-1">
                    Manage your submitted auction items. Click <strong>Create</strong> in the top menu to list a new item.
                </p>
            </div>

            <div class="bg-white border border-gray-300 rounded-lg overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-700 text-xs uppercase border-b">
                        <tr>
                            <th class="px-4 py-3">Item</th>
                            <th class="px-4 py-3">Category</th>
                            <th class="px-4 py-3">Starting Price</th>
                            <th class="px-4 py-3">Schedule</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($auctions as $auction)
                            @php
                                $imgUrl = \Illuminate\Support\Str::startsWith($auction->image, 'frontend/')
                                    ? asset($auction->image)
                                    : asset('storage/' . $auction->image);
                            @endphp
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $imgUrl }}" alt="{{ $auction->name }}"
                                            class="w-12 h-12 object-contain border rounded p-1 bg-white">
                                        <div>
                                            <div class="font-semibold text-gray-900">{{ $auction->name }}</div>
                                            <div class="text-xs text-gray-500">
                                                {{ $auction->bids_count ?? $auction->bids()->count() }} bids</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ $auction->category }}</td>
                                <td class="px-4 py-3 font-semibold text-gray-900">
                                    Rp {{ number_format($auction->starting_price, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-600">
                                    <div>Start: {{ $auction->start_time->copy()->timezone('Asia/Jakarta')->format('d M Y, H:i') }}</div>
                                    <div>End: {{ $auction->end_time->copy()->timezone('Asia/Jakarta')->format('d M Y, H:i') }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($auction->status === 'pending')
                                        <span
                                            class="px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">Pending</span>
                                    @elseif ($auction->status === 'approved')
                                        <span
                                            class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">Approved</span>
                                    @elseif ($auction->status === 'rejected')
                                        <span
                                            class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                            Rejected
                                        </span>

                                        @if ($auction->admin_note)
                                            <div class="text-xs mt-2"
                                                style="color: #dc2626; max-width: 200px; overflow-wrap: anywhere;">
                                                <strong>Reason:</strong>
                                                {{ $auction->admin_note }}
                                            </div>
                                        @endif
                                    @elseif ($auction->status === 'sold')
                                        <span
                                            class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">Sold</span>
                                    @else
                                        <span
                                            class="px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">{{ ucfirst($auction->status) }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    <a href="{{ route('auctions.show', $auction->id) }}"
                                        class="text-xs font-semibold text-green-600 hover:underline">
                                        View
                                    </a>
                                    @if (in_array($auction->status, ['pending', 'rejected']))
                                        <a href="{{ route('my-auctions.edit', $auction->id) }}"
                                            class="text-xs font-semibold text-blue-600 hover:underline">
                                            Edit
                                        </a>
                                        {{-- Tombol pembatalan lelang --}}
                                        @if (in_array($auction->status, ['pending', 'approved']) && $auction->bids_count == 0)
                                            <form action="{{ route('my-auctions.cancel', $auction->id) }}" method="POST"
                                                class="inline-block"
                                                onsubmit="return confirm('Are you sure you want to cancel this auction?');">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="text-xs font-semibold hover:underline"
                                                    style="color: #dc2626;">
                                                    Cancel
                                                </button>

                                            </form>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                    You haven't listed any items yet. Click <strong>Create</strong> in the navbar to add
                                    your first item.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($auctions, 'links'))
                <div class="mt-4">
                    {{ $auctions->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
