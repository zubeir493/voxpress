<!DOCTYPE html>
<html lang="en" class="h-full antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@hasSection('title')@yield('title') — @endif Studio</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%23004C3F'/%3E%3Crect x='10' y='11' width='2.6' height='10' rx='1.3' fill='%23F4F5F4'/%3E%3Crect x='14.7' y='7.5' width='2.6' height='17' rx='1.3' fill='%23F4F5F4'/%3E%3Crect x='19.4' y='12.5' width='2.6' height='7' rx='1.3' fill='%23F4F5F4'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Inter', 'system-ui', '-apple-system', 'BlinkMacSystemFont', '"Segoe UI"', 'sans-serif'],
                        serif: ['Inter', 'system-ui', '-apple-system', 'BlinkMacSystemFont', '"Segoe UI"', 'sans-serif'],
                        body: ['Inter', 'system-ui', '-apple-system', 'BlinkMacSystemFont', '"Segoe UI"', 'sans-serif'],
                        sans: ['Inter', 'system-ui', '-apple-system', 'BlinkMacSystemFont', '"Segoe UI"', 'sans-serif'],
                        mono: ['Inter', 'system-ui', '-apple-system', 'BlinkMacSystemFont', '"Segoe UI"', 'sans-serif'],
                    },
                    colors: {
                        canvas: '#F4F5F4',
                        surface: '#FFFFFF',
                        mist: '#EEF0EF',
                        line: {
                            DEFAULT: '#DFE3E1',
                            soft: '#ECEFED',
                            strong: '#C9D0CC',
                        },
                        ink: {
                            DEFAULT: '#16201B',
                            muted: '#4A5751',
                            subtle: '#65736C',
                        },
                        forest: {
                            DEFAULT: '#004C3F',
                            dark: '#00382E',
                            light: '#006E52',
                            wash: '#E8F1ED',
                            hover: '#DCEAE4',
                            ring: '#BDD4C9',
                        },
                        crimson: {
                            DEFAULT: '#8E2430',
                            dark: '#721B25',
                            wash: '#FBEFF0',
                            ring: '#EAC8CC',
                        },
                    },
                    boxShadow: {
                        card: '0 1px 2px rgba(22, 32, 27, 0.04)',
                        popover: '0 10px 30px -8px rgba(22, 32, 27, 0.12), 0 2px 6px rgba(22, 32, 27, 0.05)',
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        html, body, button, input, select, textarea {
            font-family: "Inter", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        body {
            background-color: #F4F5F4;
            color: #16201B;
            font-feature-settings: "cv02", "cv03", "cv04", "cv11";
        }
        input[type="checkbox"] {
            accent-color: #004C3F;
        }
    </style>
</head>
<body class="min-h-full bg-canvas text-ink font-sans selection:bg-forest-wash selection:text-forest">
    @auth
    @php
        $user = auth()->user();
        $unreadCount = $user->unreadNotifications()->count();
        $recentNotifications = $user->notifications()->latest()->limit(5)->get();
        $pendingReviewCount = $user->isAdmin() ? \App\Models\Book::pendingReview()->count() : 0;
        $userInitial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1));
    @endphp
    <header class="sticky top-0 z-30 bg-surface/95 backdrop-blur border-b border-line">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-8 min-w-0">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group">
                    <span class="w-8 h-8 rounded-lg bg-forest flex items-center justify-center shadow-card group-hover:bg-forest-dark transition">
                        <svg class="w-4 h-4 text-canvas" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <rect x="3.5" y="6.5" width="2.5" height="7" rx="1.25"/>
                            <rect x="8.75" y="3" width="2.5" height="14" rx="1.25"/>
                            <rect x="14" y="7.75" width="2.5" height="4.5" rx="1.25"/>
                        </svg>
                    </span>
                    <span class="text-[18px] font-semibold tracking-[-0.025em] text-ink leading-none">Studio</span>
                </a>

                <nav class="hidden sm:flex items-center gap-1" aria-label="Primary navigation">
                    @if($user->isAdmin())
                        <a href="{{ route('admin.books.index') }}"
                           class="px-3 py-1.5 rounded-lg text-[13.5px] transition {{ request()->routeIs('admin.books.*') ? 'bg-forest-wash text-forest font-medium' : 'text-ink-muted hover:text-ink hover:bg-mist' }}">
                            Catalog
                        </a>
                        <a href="{{ route('admin.reviews.index') }}"
                           class="px-3 py-1.5 rounded-lg text-[13.5px] transition inline-flex items-center gap-2 {{ request()->routeIs('admin.reviews.*') ? 'bg-forest-wash text-forest font-medium' : 'text-ink-muted hover:text-ink hover:bg-mist' }}">
                            <span>Review Queue</span>
                            @if($pendingReviewCount > 0)
                                <span class="px-1.5 py-0.5 text-[11px] font-semibold leading-none rounded-full bg-forest-wash text-forest ring-1 ring-inset ring-forest-ring tabular-nums">{{ $pendingReviewCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('admin.narrators.index') }}"
                           class="px-3 py-1.5 rounded-lg text-[13.5px] transition {{ request()->routeIs('admin.narrators.*') ? 'bg-forest-wash text-forest font-medium' : 'text-ink-muted hover:text-ink hover:bg-mist' }}">
                            Narrators
                        </a>
                    @else
                        <a href="{{ route('narrator.catalog.index') }}"
                           class="px-3 py-1.5 rounded-lg text-[13.5px] transition {{ request()->routeIs('narrator.catalog.*') ? 'bg-forest-wash text-forest font-medium' : 'text-ink-muted hover:text-ink hover:bg-mist' }}">
                            Available Books
                        </a>
                        <a href="{{ route('narrator.workspace.index') }}"
                           class="px-3 py-1.5 rounded-lg text-[13.5px] transition {{ request()->routeIs('narrator.workspace.*') ? 'bg-forest-wash text-forest font-medium' : 'text-ink-muted hover:text-ink hover:bg-mist' }}">
                            My Studio
                        </a>
                    @endif
                </nav>
            </div>

            <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                {{-- Notifications Dropdown --}}
                <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                    <button @click="open = !open" type="button"
                            class="relative p-2 rounded-lg text-ink-muted hover:text-forest hover:bg-mist transition"
                            :aria-expanded="open.toString()"
                            aria-label="Notifications">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>
                        </svg>
                        @if($unreadCount > 0)
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-forest ring-2 ring-surface"></span>
                        @endif
                    </button>

                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         class="absolute right-0 mt-2 w-80 sm:w-96 bg-surface rounded-xl border border-line shadow-popover overflow-hidden z-40">
                        <div class="px-4 py-3 border-b border-line-soft flex items-center justify-between bg-canvas/60">
                            <span class="text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle">Notifications</span>
                            @if($unreadCount > 0)
                                <form method="POST" action="{{ route('notifications.read-all') }}">
                                    @csrf
                                    <button type="submit" class="text-[12px] font-medium text-forest hover:text-forest-dark underline underline-offset-2">
                                        Mark all read
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="divide-y divide-line-soft max-h-80 overflow-y-auto">
                            @forelse($recentNotifications as $notification)
                                <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-3 hover:bg-canvas/80 transition flex items-start gap-3 {{ is_null($notification->read_at) ? 'bg-forest-wash/40' : '' }}">
                                        <span class="mt-1.5 w-1.5 h-1.5 rounded-full shrink-0 {{ is_null($notification->read_at) ? 'bg-forest' : 'bg-transparent' }}"></span>
                                        <div class="min-w-0">
                                            <p class="text-[13px] text-ink leading-snug">{{ $notification->data['message'] ?? 'Update' }}</p>
                                            <p class="text-[11.5px] text-ink-subtle mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                        </div>
                                    </button>
                                </form>
                            @empty
                                <div class="px-4 py-8 text-center text-[13px] text-ink-subtle">
                                    No notifications yet.
                                </div>
                            @endforelse
                        </div>

                        <div class="px-4 py-2.5 border-t border-line-soft bg-canvas/60 flex items-center justify-between gap-2">
                            @if($user->isAdmin())
                                <button type="button"
                                        x-data="pushToggle()"
                                        x-init="init()"
                                        @click="toggle()"
                                        :disabled="busy || state === 'unsupported' || state === 'denied' || state === 'unconfigured'"
                                        class="text-[12px] font-medium inline-flex items-center gap-1.5 transition disabled:opacity-60 disabled:cursor-not-allowed"
                                        :class="state === 'subscribed' ? 'text-forest hover:text-forest-dark' : 'text-ink-muted hover:text-forest'">
                                    <span class="w-1.5 h-1.5 rounded-full"
                                          :class="state === 'subscribed' ? 'bg-forest' : (state === 'denied' ? 'bg-crimson' : 'bg-line-strong')"></span>
                                    <span x-text="shortLabel">Push alerts</span>
                                </button>
                            @else
                                <span></span>
                            @endif
                            <a href="{{ route('notifications.index') }}" class="text-[12px] font-medium text-forest hover:text-forest-dark shrink-0">
                                View all &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                {{-- User Identity & Logout --}}
                <div class="hidden sm:flex items-center gap-2.5 pl-3 border-l border-line">
                    <span class="w-8 h-8 rounded-full bg-forest-wash text-forest ring-1 ring-inset ring-forest-ring flex items-center justify-center text-[12.5px] font-semibold">
                        {{ $userInitial }}
                    </span>
                    <div class="leading-tight">
                        <div class="text-[13px] font-medium text-ink">{{ $user->name }}</div>
                        <div class="text-[11px] text-ink-subtle capitalize">{{ $user->role }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 text-[12.5px] font-medium text-ink-muted hover:text-ink border border-line-strong/80 hover:border-line-strong rounded-lg bg-surface hover:bg-mist/60 transition shadow-card">
                        Sign out
                    </button>
                </form>
            </div>
        </div>

        {{-- Mobile Nav --}}
        <div class="sm:hidden border-t border-line-soft px-5 py-2 flex flex-wrap items-center gap-1.5 bg-canvas/60">
            @if($user->isAdmin())
                <a href="{{ route('admin.books.index') }}" class="px-3 py-1 rounded-md text-[12.5px] {{ request()->routeIs('admin.books.*') ? 'bg-forest-wash text-forest font-medium' : 'text-ink-muted' }}">Catalog</a>
                <a href="{{ route('admin.reviews.index') }}" class="px-3 py-1 rounded-md text-[12.5px] {{ request()->routeIs('admin.reviews.*') ? 'bg-forest-wash text-forest font-medium' : 'text-ink-muted' }}">Reviews ({{ $pendingReviewCount }})</a>
                <a href="{{ route('admin.narrators.index') }}" class="px-3 py-1 rounded-md text-[12.5px] {{ request()->routeIs('admin.narrators.*') ? 'bg-forest-wash text-forest font-medium' : 'text-ink-muted' }}">Narrators</a>
            @else
                <a href="{{ route('narrator.catalog.index') }}" class="px-3 py-1 rounded-md text-[12.5px] {{ request()->routeIs('narrator.catalog.*') ? 'bg-forest-wash text-forest font-medium' : 'text-ink-muted' }}">Available Books</a>
                <a href="{{ route('narrator.workspace.index') }}" class="px-3 py-1 rounded-md text-[12.5px] {{ request()->routeIs('narrator.workspace.*') ? 'bg-forest-wash text-forest font-medium' : 'text-ink-muted' }}">My Studio</a>
            @endif
        </div>
    </header>
    @endauth

    <main class="max-w-6xl mx-auto px-5 sm:px-8 py-8 sm:py-10">
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition
                 class="mb-6 px-4 py-3 rounded-xl bg-forest-wash/75 border border-forest-ring text-[13.5px] text-forest font-medium flex items-center justify-between gap-3 shadow-card">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-2 h-2 rounded-full bg-forest shrink-0"></span>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" @click="show = false" class="text-forest/70 hover:text-forest px-1 text-base leading-none" aria-label="Dismiss message">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-transition
                 class="mb-6 px-4 py-3 rounded-xl bg-crimson-wash border border-crimson-ring text-[13.5px] text-crimson font-medium flex items-center justify-between gap-3 shadow-card">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-2 h-2 rounded-full bg-crimson shrink-0"></span>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" @click="show = false" class="text-crimson/70 hover:text-crimson px-1 text-base leading-none" aria-label="Dismiss error">&times;</button>
            </div>
        @endif

        @yield('content')
    </main>

    @auth
    @if(auth()->user()->isAdmin())
    <script>
        window.StudioPushConfig = {
            vapidPublicKey: @js(config('webpush.vapid.public_key')),
            storeUrl: @js(route('admin.push.store')),
            destroyUrl: @js(route('admin.push.destroy')),
            testUrl: @js(route('admin.push.test')),
            swUrl: '/sw.js',
            csrfToken: @js(csrf_token()),
        };

        function urlBase64ToUint8Array(base64String) {
            const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
            const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
            const rawData = window.atob(base64);
            const output = new Uint8Array(rawData.length);
            for (let i = 0; i < rawData.length; i++) {
                output[i] = rawData.charCodeAt(i);
            }
            return output;
        }

        function pushToggle() {
            return {
                state: 'loading',
                busy: false,
                message: '',
                messageKind: 'info',

                get shortLabel() {
                    if (this.busy) return 'Working...';
                    if (this.state === 'subscribed') return 'Push alerts on';
                    if (this.state === 'denied') return 'Push blocked';
                    if (this.state === 'unsupported') return 'Push unavailable';
                    if (this.state === 'unconfigured') return 'Push not set up';
                    return 'Enable push alerts';
                },

                async init() {
                    const cfg = window.StudioPushConfig;
                    if (!cfg.vapidPublicKey) {
                        this.state = 'unconfigured';
                        return;
                    }
                    if (!('serviceWorker' in navigator) || !('PushManager' in window) || !('Notification' in window)) {
                        this.state = 'unsupported';
                        return;
                    }
                    if (Notification.permission === 'denied') {
                        this.state = 'denied';
                        return;
                    }
                    try {
                        const reg = await navigator.serviceWorker.register(cfg.swUrl);
                        const existing = await reg.pushManager.getSubscription();
                        this.state = existing ? 'subscribed' : 'idle';
                    } catch {
                        this.state = 'unsupported';
                    }
                },

                async toggle() {
                    if (this.state === 'subscribed') {
                        await this.unsubscribe();
                    } else {
                        await this.subscribe();
                    }
                },

                async subscribe() {
                    const cfg = window.StudioPushConfig;
                    this.busy = true;
                    this.message = '';
                    try {
                        const permission = await Notification.requestPermission();
                        if (permission !== 'granted') {
                            this.state = permission === 'denied' ? 'denied' : 'idle';
                            this.messageKind = 'error';
                            this.message = 'Browser notification permission was not granted.';
                            return;
                        }

                        const reg = await navigator.serviceWorker.ready;
                        const subscription = await reg.pushManager.subscribe({
                            userVisibleOnly: true,
                            applicationServerKey: urlBase64ToUint8Array(cfg.vapidPublicKey),
                        });

                        const json = subscription.toJSON();
                        const res = await fetch(cfg.storeUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': cfg.csrfToken,
                            },
                            body: JSON.stringify({
                                endpoint: json.endpoint,
                                keys: json.keys,
                                contentEncoding: (PushManager.supportedContentEncodings && PushManager.supportedContentEncodings[0]) || 'aes128gcm',
                            }),
                        });

                        if (!res.ok) {
                            throw new Error('Failed to save push subscription.');
                        }

                        this.state = 'subscribed';
                        this.messageKind = 'success';
                        this.message = 'Push notifications enabled on this browser.';
                        window.dispatchEvent(new CustomEvent('studio-push-changed', { detail: { state: 'subscribed' } }));
                    } catch (err) {
                        this.messageKind = 'error';
                        this.message = err.message || 'Could not enable push notifications.';
                    } finally {
                        this.busy = false;
                    }
                },

                async unsubscribe() {
                    const cfg = window.StudioPushConfig;
                    this.busy = true;
                    this.message = '';
                    try {
                        const reg = await navigator.serviceWorker.ready;
                        const existing = await reg.pushManager.getSubscription();
                        if (existing) {
                            await fetch(cfg.destroyUrl, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': cfg.csrfToken,
                                },
                                body: JSON.stringify({ endpoint: existing.endpoint }),
                            });
                            await existing.unsubscribe();
                        }

                        this.state = 'idle';
                        this.messageKind = 'info';
                        this.message = 'Push notifications disabled on this browser.';
                        window.dispatchEvent(new CustomEvent('studio-push-changed', { detail: { state: 'idle' } }));
                    } catch (err) {
                        this.messageKind = 'error';
                        this.message = err.message || 'Could not disable push notifications.';
                    } finally {
                        this.busy = false;
                    }
                },

                async sendTest() {
                    const cfg = window.StudioPushConfig;
                    this.busy = true;
                    this.message = '';
                    try {
                        const res = await fetch(cfg.testUrl, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': cfg.csrfToken,
                            },
                        });
                        const data = await res.json().catch(() => ({}));
                        this.messageKind = res.ok ? 'success' : 'error';
                        this.message = data.message || (res.ok ? 'Test push sent.' : 'Could not send test push.');
                    } catch {
                        this.messageKind = 'error';
                        this.message = 'Could not send test push notification.';
                    } finally {
                        this.busy = false;
                    }
                },
            };
        }
    </script>
    @endif
    @endauth
</body>
</html>
