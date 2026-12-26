@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-end justify-between gap-4 mb-7">
        <div>
            <p class="text-[11px] uppercase tracking-[0.08em] text-forest font-semibold">Activity Log</p>
            <h1 class="text-[28px] leading-tight tracking-[-0.025em] text-ink mt-1 font-semibold">Notifications</h1>
        </div>

        @if(auth()->user()->unreadNotifications()->exists())
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="px-3.5 py-2 rounded-lg border border-line-strong/80 bg-surface hover:bg-mist/60 text-[13px] font-medium text-ink transition shadow-card">
                    Mark all read
                </button>
            </form>
        @endif
    </div>

    <div class="bg-surface rounded-xl border border-line divide-y divide-line-soft overflow-hidden shadow-card">
        @forelse($notifications as $notification)
            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                @csrf
                <button type="submit" class="w-full text-left px-5 py-4 hover:bg-canvas/70 transition flex items-start gap-3.5 {{ is_null($notification->read_at) ? 'bg-forest-wash/35' : '' }}">
                    <span class="mt-2 w-2 h-2 rounded-full shrink-0 {{ is_null($notification->read_at) ? 'bg-forest' : 'bg-line-strong/70' }}"></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-[13.5px] text-ink leading-snug">{{ $notification->data['message'] ?? 'Notification' }}</p>
                        <p class="text-[12px] text-ink-subtle mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                    <span class="text-[12px] font-medium text-forest/80 shrink-0 self-center hidden sm:inline">Open &rarr;</span>
                </button>
            </form>
        @empty
            <div class="px-6 py-16 text-center">
                <p class="text-[16px] font-semibold text-ink-muted">All quiet here</p>
                <p class="text-[13.5px] text-ink-subtle mt-1">You have no notifications yet.</p>
            </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div class="mt-6">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
