@extends('frontend.layouts.app')

@section('title', 'Messages - 2RAuctions')

@section('content')
<section class="my-10">
    <div class="container">

        <div class="mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                Messages
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                View and manage your private conversations.
            </p>
        </div>

        <div class="bg-white border border-gray-300 rounded-lg">

            @forelse ($conversations as $conversation)

                {{-- Menentukan lawan bicara --}}
                @php
                    $other = (int) $conversation->sender_id === $me
                        ? $conversation->receiver
                        : $conversation->sender;

                    $unread = (int) $conversation->receiver_id === $me
                        && is_null($conversation->read_at);
                @endphp

                {{-- Satu baris percakapan --}}
                <a href="{{ route('messages.show', [$conversation->auction_id, $other->id]) }}"
                   class="block p-4 border-b hover:bg-gray-100">

                    <div class="flex items-center gap-4">

                        {{-- Avatar --}}
                        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-gray-200">
                            <i class="ti ti-user text-xl"></i>
                        </div>

                        <div class="flex-1">

                            {{-- Username lawan bicara --}}
                            <div class="font-semibold text-gray-900">
                                &#64;{{ $other->username }}

                                @if ($unread)
                                    <span class="text-xs text-green-600">
                                        • New
                                    </span>
                                @endif
                            </div>

                            {{-- Nama barang lelang --}}
                            <div class="text-xs text-green-600 mb-1">
                                {{ $conversation->auction->name }}
                            </div>

                            {{-- Preview pesan terakhir --}}
                            <div class="text-sm text-gray-500">
                                @if ((int) $conversation->sender_id === $me)
                                    You:
                                @endif

                                {{ \Illuminate\Support\Str::limit($conversation->message, 80) }}
                            </div>

                        </div>

                        {{-- Waktu pesan terakhir --}}
                        <div class="text-xs text-gray-500">
                            {{ $conversation->created_at->diffForHumans() }}
                        </div>

                    </div>
                </a>

            @empty

                <div class="text-center py-10">
                    <i class="ti ti-message-circle text-4xl text-gray-400"></i>

                    <h3 class="font-semibold text-gray-900 mt-3">
                        No conversations yet
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Start a conversation with a seller.
                    </p>

                    <a href="{{ route('auctions.index') }}"
                       class="inline-block mt-4 text-green-600 font-semibold">
                        Browse Auctions
                    </a>
                </div>

            @endforelse

        </div>
    </div>
</section>
@endsection