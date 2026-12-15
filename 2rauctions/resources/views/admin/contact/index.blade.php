@extends('admin.layouts.app')

@section('title', 'Messages & Inquiries - Admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">User Messages</h2>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">&larr; Back to Dashboard</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Auction Item</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Message</th>
                        <th>Sent At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($messages as $msg)
                        <tr>
                            <td class="fw-semibold">{{ $msg->auction->name ?? '-' }}</td>
                            <td>{{ '@' . ($msg->sender->username ?? '-') }}</td>
                            <td>{{ '@' . ($msg->receiver->username ?? '-') }}</td>
                            <td>{{ $msg->message }}</td>
                            <td>{{ $msg->created_at->copy()->timezone('Asia/Jakarta')->format('d M Y, H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No messages recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $messages->links() }}</div>
</div>
@endsection