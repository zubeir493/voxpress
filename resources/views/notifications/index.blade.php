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

    @if(auth()->user()->isAdmin())
        <div class="mb-6 bg-surface rounded-xl border border-line p-5 shadow-card"
             x-data="pushToggle()"
             x-init="init()"
             @studio-push-changed.window="state = $event.detail.state">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="text-[14.5px] font-semibold text-ink">Browser Push Alerts</h2>
                        <span x-show="state === 'subscribed'" x-cloak
                              class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-forest-wash text-forest ring-1 ring-inset ring-forest-ring">
                            Active on this browser
                        </span>
                        <span x-show="state === 'denied'" x-cloak
                              class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-crimson-wash text-crimson ring-1 ring-inset ring-crimson-ring">
                            Blocked by browser
                        </span>
                    </div>
                    <p class="text-[13px] text-ink-muted mt-1">
                        Receive instant desktop or mobile push notifications whenever a narrator finishes a book and submits it for review.
                    </p>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <button type="button"
                            x-show="state === 'subscribed'" x-cloak
                            @click="sendTest()"
                            :disabled="busy"
                            class="px-3.5 py-2 rounded-lg border border-line-strong/80 bg-surface hover:bg-mist/70 text-[13px] font-medium text-ink transition shadow-card disabled:opacity-60">
                        Send Test
                    </button>

                    <button type="button"
                            @click="toggle()"
                            :disabled="busy || state === 'loading' || state === 'unsupported' || state === 'denied' || state === 'unconfigured'"
                            class="px-4 py-2 rounded-lg text-[13px] font-medium transition shadow-card disabled:opacity-60 disabled:cursor-not-allowed"
                            :class="state === 'subscribed' ? 'border border-line-strong/80 bg-surface hover:bg-crimson-wash hover:border-crimson-ring hover:text-crimson text-ink-muted' : 'bg-forest hover:bg-forest-dark text-white'">
                        <span x-text="state === 'subscribed' ? 'Disable' : (state === 'loading' ? 'Checking...' : 'Enable Push Alerts')"></span>
                    </button>
                </div>
            </div>

            <p x-show="state === 'denied'" x-cloak class="text-[12.5px] text-crimson mt-3">
                Notifications are blocked for this site. Allow them in your browser site settings and reload the page.
            </p>
            <p x-show="state === 'unsupported'" x-cloak class="text-[12.5px] text-ink-subtle mt-3">
                This browser does not support Web Push notifications on this origin (requires HTTPS or localhost).
            </p>
            <p x-show="state === 'unconfigured'" x-cloak class="text-[12.5px] text-ink-subtle mt-3">
                Run <code class="px-1.5 py-0.5 rounded bg-mist text-ink text-[12px]">php artisan webpush:vapid</code> on the server to configure VAPID keys.
            </p>
            <p x-show="message" x-cloak
               class="text-[12.5px] mt-3 font-medium"
               :class="messageKind === 'error' ? 'text-crimson' : (messageKind === 'success' ? 'text-forest' : 'text-ink-muted')"
               x-text="message"></p>
        </div>
    @endif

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
