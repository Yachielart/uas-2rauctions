@extends('frontend.layouts.app')

@section('title', 'Chat - 2RAuctions')

@section('content')
    <section class="my-10">
        <div class="container">

            <a href="{{ route('messages.index') }}" class="text-sm text-green-600 hover:underline">
                &larr; Back to Messages
            </a>

            <div class="bg-white border border-gray-300 rounded-lg mt-4 overflow-hidden">

                {{-- Header percakapan --}}
                <div class="p-4 border-b flex items-center gap-3">

                    <div class="flex items-center justify-center w-12 h-12 rounded-full bg-gray-200">
                        <i class="ti ti-user text-xl"></i>
                    </div>

                    <div>
                        <h3 class="font-bold text-gray-900">
                            &#64;{{ $other->username }}
                        </h3>

                        <a href="{{ route('auctions.show', $auction->id) }}" class="text-sm text-green-600">
                            {{ $auction->name }}
                        </a>
                    </div>

                </div>

                {{-- Riwayat percakapan --}}
                <div id="chatBox" class="p-4 bg-gray-100" style="height: 400px; overflow-y: auto;">

                    @forelse ($messages as $message)

                        @php
                            $isMine = (int) $message->sender_id === $me;
                        @endphp

                        <div class="flex mb-4 {{ $isMine ? 'justify-end' : 'justify-start' }}">

                            <div class="rounded-lg px-4 py-3 {{ $isMine ? 'bg-green-600 text-white' : 'bg-white text-gray-900 border' }}"
                                style="max-width: 75%; overflow-wrap: anywhere;">

                                <div class="text-sm" style="white-space: pre-wrap;">{{ $message->message }}</div>

                                <div class="text-xs mt-2 opacity-75">
                                    {{ $message->created_at->copy()->timezone('Asia/Jakarta')->format('d M, H:i') }}

                                    @if ($isMine)
                                        @if ($message->read_at)
                                            <i class="ti ti-checks" title="Read"></i>
                                        @else
                                            <i class="ti ti-check" title="Sent"></i>
                                        @endif
                                    @endif
                                </div>

                            </div>
                        </div>

                    @empty

                        <div class="text-center text-gray-500 mt-10">
                            No messages yet. Start your conversation!
                        </div>

                    @endforelse

                </div>

                {{-- Form pengiriman pesan --}}
                <div class="p-4 border-t">

                    <form action="{{ route('messages.store', [$auction->id, $other->id]) }}" method="POST">

                        @csrf

                        <div class="flex items-center gap-3">

                            <input type="text" name="message"
                                class="form-control border border-gray-300 rounded-lg p-3 w-full"
                                placeholder="Type your message..." maxlength="1000" value="{{ old('message') }}"
                                autocomplete="off" required>

                            <button type="submit" class="btn bg-green-600 text-white px-5 py-3 rounded-lg">
                                <i class="ti ti-send"></i>
                                Send
                            </button>

                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        // Scroll otomatis menuju pesan terakhir
        const chatBox = document.getElementById('chatBox');

        if (chatBox) {
            chatBox.scrollTop = chatBox.scrollHeight;
        }
    </script>
@endpush
