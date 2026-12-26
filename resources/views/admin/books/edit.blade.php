@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
@php
    $currency = config('audiobooks.currency', 'ETB');
    $maxCoverMb = rtrim(rtrim(number_format(config('audiobooks.max_cover_upload_kb', 4096) / 1024, 1), '0'), '.');
    $initialPages = is_numeric(old('page_count')) ? (int) old('page_count') : (int) $book->page_count;
    $initialRate = is_numeric(old('rate_per_page')) ? (float) old('rate_per_page') : (float) $book->rate_per_page;
@endphp

<div class="max-w-2xl mx-auto">
    <a href="{{ route('admin.books.index') }}" class="text-[13px] font-medium text-ink-muted hover:text-forest transition">&larr; Back to catalog</a>
    <div class="flex flex-wrap items-center gap-3 mt-2 mb-6">
        <h1 class="text-[28px] leading-tight tracking-[-0.025em] text-ink font-semibold">Edit Book</h1>
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11.5px] font-medium ring-1 ring-inset {{ $book->statusBadgeClasses() }}">
            {{ $book->statusLabel() }}
        </span>
    </div>

    @if($book->narrator)
        <div class="mb-5 px-4 py-3 rounded-xl bg-surface border border-line text-[13px] text-ink-muted shadow-card">
            Currently assigned to <strong class="font-semibold text-ink">{{ $book->narrator->name }}</strong>.
        </div>
    @endif

    <div class="bg-surface rounded-xl border border-line p-6 sm:p-8 shadow-card"
         x-data="{ pages: {{ $initialPages }}, rate: {{ $initialRate }} }">
        <form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle mb-1.5">Book Title</label>
                <input id="title" name="title" type="text" value="{{ old('title', $book->title) }}" required
                       class="w-full px-3.5 py-2.5 rounded-lg border border-line-strong/90 bg-surface text-[14px] text-ink focus:outline-none focus:border-forest focus:ring-2 focus:ring-forest/15 transition">
                @error('title') <p class="text-[12.5px] text-crimson mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="author" class="block text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle mb-1.5">Author <span class="normal-case font-normal tracking-normal text-ink-subtle/80">(optional)</span></label>
                <input id="author" name="author" type="text" value="{{ old('author', $book->author) }}"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-line-strong/90 bg-surface text-[14px] text-ink focus:outline-none focus:border-forest focus:ring-2 focus:ring-forest/15 transition">
                @error('author') <p class="text-[12.5px] text-crimson mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="page_count" class="block text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle mb-1.5">Page Count</label>
                    <input id="page_count" name="page_count" type="number" min="1" max="10000" x-model.number="pages" required
                           class="w-full px-3.5 py-2.5 rounded-lg border border-line-strong/90 bg-surface text-[14px] text-ink tabular-nums focus:outline-none focus:border-forest focus:ring-2 focus:ring-forest/15 transition">
                    @error('page_count') <p class="text-[12.5px] text-crimson mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="rate_per_page" class="block text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle mb-1.5">Rate per Page ({{ $currency }})</label>
                    <input id="rate_per_page" name="rate_per_page" type="number" step="0.01" min="0.01" max="10000" x-model.number="rate" required
                           class="w-full px-3.5 py-2.5 rounded-lg border border-line-strong/90 bg-surface text-[14px] text-ink tabular-nums focus:outline-none focus:border-forest focus:ring-2 focus:ring-forest/15 transition">
                    @error('rate_per_page') <p class="text-[12.5px] text-crimson mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="px-4 py-3.5 rounded-xl bg-forest-wash/60 border border-forest-ring flex items-center justify-between">
                <span class="text-[11px] uppercase tracking-[0.06em] text-forest font-semibold">Total Payout</span>
                <span class="text-[20px] leading-none font-semibold text-forest tabular-nums"
                      x-text="'{{ $currency }} ' + ((Number(pages) || 0) * (Number(rate) || 0)).toFixed(2)"></span>
            </div>

            <div>
                <label for="cover_image" class="block text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle mb-1.5">Replace Cover Image <span class="normal-case font-normal tracking-normal text-ink-subtle/80">(max {{ $maxCoverMb }}MB)</span></label>
                @if($book->cover_url)
                    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="w-16 h-24 object-cover rounded-md border border-line mb-3">
                @endif
                <input id="cover_image" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp,image/gif"
                       class="w-full text-[13px] text-ink-muted file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border file:border-line-strong/90 file:text-[12.5px] file:font-medium file:bg-canvas file:text-ink hover:file:bg-mist transition">
                @error('cover_image') <p class="text-[12.5px] text-crimson mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="production_notes" class="block text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle mb-1.5">Production Notes</label>
                <textarea id="production_notes" name="production_notes" rows="3"
                          class="w-full px-3.5 py-2.5 rounded-lg border border-line-strong/90 bg-surface text-[14px] text-ink focus:outline-none focus:border-forest focus:ring-2 focus:ring-forest/15 transition">{{ old('production_notes', $book->production_notes) }}</textarea>
                @error('production_notes') <p class="text-[12.5px] text-crimson mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-3 flex items-center justify-end gap-3 border-t border-line-soft">
                <a href="{{ route('admin.books.index') }}" class="px-4 py-2 rounded-lg text-[13.5px] font-medium text-ink-muted hover:text-ink transition">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-forest hover:bg-forest-dark text-white text-[13.5px] font-medium transition shadow-card">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
