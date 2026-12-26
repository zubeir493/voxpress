@extends('layouts.app')

@section('title', 'Sign in')

@section('content')
<div class="min-h-[76vh] flex items-center justify-center py-6">
    <div class="w-full max-w-[420px]">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-forest shadow-card mb-4">
                <svg class="w-5 h-5 text-canvas" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <rect x="3.5" y="6.5" width="2.5" height="7" rx="1.25"/>
                    <rect x="8.75" y="3" width="2.5" height="14" rx="1.25"/>
                    <rect x="14" y="7.75" width="2.5" height="4.5" rx="1.25"/>
                </svg>
            </div>
            <h1 class="text-[28px] leading-tight tracking-[-0.03em] text-ink font-semibold">
                VoxPress <span class="text-forest">Studio</span>
            </h1>
            <p class="text-[14px] text-ink-muted mt-1.5">Audiobook production &amp; narration workspace</p>
        </div>

        <div class="bg-surface rounded-xl border border-line p-7 sm:p-8 shadow-card">
            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle mb-1.5">Email Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           placeholder="you@voxpress.test"
                           class="w-full px-3.5 py-2.5 rounded-lg border border-line-strong/90 bg-surface text-[14px] text-ink placeholder:text-ink-subtle/60 focus:outline-none focus:border-forest focus:ring-2 focus:ring-forest/15 transition">
                    @error('email')
                        <p class="text-[12.5px] text-crimson mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle mb-1.5">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                           class="w-full px-3.5 py-2.5 rounded-lg border border-line-strong/90 bg-surface text-[14px] text-ink placeholder:text-ink-subtle/60 focus:outline-none focus:border-forest focus:ring-2 focus:ring-forest/15 transition">
                    @error('password')
                        <p class="text-[12.5px] text-crimson mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-[13px] text-ink-muted pt-0.5">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-line-strong text-forest focus:ring-forest">
                        <span>Keep me signed in</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-lg bg-forest hover:bg-forest-dark text-white text-[14px] font-medium transition shadow-card mt-1">
                    Sign in to Studio
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
