@extends('layouts.app')

@section('title', 'Edit Narrator')

@section('content')
<div class="max-w-xl mx-auto">
    <a href="{{ route('admin.narrators.index') }}" class="text-[13px] font-medium text-ink-muted hover:text-forest transition">&larr; Back to narrators</a>
    <h1 class="text-[28px] leading-tight tracking-[-0.025em] text-ink mt-2 mb-6 font-semibold">Edit Narrator</h1>

    <div class="bg-surface rounded-xl border border-line p-6 sm:p-8 shadow-card">
        <form method="POST" action="{{ route('admin.narrators.update', $narrator) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle mb-1.5">Full Name</label>
                <input id="name" name="name" type="text" value="{{ old('name', $narrator->name) }}" required
                       class="w-full px-3.5 py-2.5 rounded-lg border border-line-strong/90 bg-surface text-[14px] text-ink focus:outline-none focus:border-forest focus:ring-2 focus:ring-forest/15 transition">
                @error('name') <p class="text-[12.5px] text-crimson mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle mb-1.5">Email Address</label>
                <input id="email" name="email" type="email" value="{{ old('email', $narrator->email) }}" required
                       class="w-full px-3.5 py-2.5 rounded-lg border border-line-strong/90 bg-surface text-[14px] text-ink focus:outline-none focus:border-forest focus:ring-2 focus:ring-forest/15 transition">
                @error('email') <p class="text-[12.5px] text-crimson mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="bio" class="block text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle mb-1.5">Voice Style / Bio <span class="normal-case font-normal tracking-normal text-ink-subtle/80">(optional)</span></label>
                <input id="bio" name="bio" type="text" value="{{ old('bio', $narrator->bio) }}"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-line-strong/90 bg-surface text-[14px] text-ink focus:outline-none focus:border-forest focus:ring-2 focus:ring-forest/15 transition">
                @error('bio') <p class="text-[12.5px] text-crimson mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 border-t border-line-soft">
                <p class="text-[12.5px] font-medium text-ink mb-3">Reset Password <span class="font-normal text-ink-subtle">(leave blank to keep current password)</span></p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle mb-1.5">New Password</label>
                        <input id="password" name="password" type="password" autocomplete="new-password"
                               class="w-full px-3.5 py-2.5 rounded-lg border border-line-strong/90 bg-surface text-[14px] text-ink focus:outline-none focus:border-forest focus:ring-2 focus:ring-forest/15 transition">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle mb-1.5">Confirm Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                               class="w-full px-3.5 py-2.5 rounded-lg border border-line-strong/90 bg-surface text-[14px] text-ink focus:outline-none focus:border-forest focus:ring-2 focus:ring-forest/15 transition">
                    </div>
                </div>
                @error('password') <p class="text-[12.5px] text-crimson mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div class="pt-3 flex items-center justify-end gap-3 border-t border-line-soft">
                <a href="{{ route('admin.narrators.index') }}" class="px-4 py-2 rounded-lg text-[13.5px] font-medium text-ink-muted hover:text-ink transition">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-forest hover:bg-forest-dark text-white text-[13.5px] font-medium transition shadow-card">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
