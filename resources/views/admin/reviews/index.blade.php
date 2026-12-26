@extends('layouts.app')

@section('title', 'Review Queue')

@section('content')
@php $currency = config('audiobooks.currency', 'ETB'); @endphp

<div class="mb-8">
    <p class="text-[11px] uppercase tracking-[0.08em] text-forest font-semibold">Verification</p>
    <h1 class="text-[28px] leading-tight tracking-[-0.025em] text-ink mt-1 font-semibold">Review Queue</h1>
    <p class="text-[14px] text-ink-muted mt-1">Verify completed narrations, approve payouts, or request revisions with specific notes.</p>
</div>

<div class="space-y-6">
    @forelse($pendingBooks as $book)
        @php
            $latest = $book->submissions->first();
            $failedThisBook = (string) old('review_book_id') === (string) $book->id;
            $initialMode = ($failedThisBook && old('review_mode') === 'reject') ? 'reject' : 'approve';
        @endphp
        <div class="bg-surface rounded-xl border border-line p-6 sm:p-7 shadow-card" x-data="{ mode: '{{ $initialMode }}' }">
            <div class="flex flex-col sm:flex-row gap-6">
                {{-- Cover --}}
                <div class="w-24 h-36 rounded-lg overflow-hidden border border-line shrink-0 flex items-center justify-center relative {{ $book->cover_url ? 'bg-mist' : $book->coverToneClasses() }}">
                    @if($book->cover_url)
                        <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                    @else
                        <span class="absolute left-2 inset-y-0 w-px bg-current opacity-15" aria-hidden="true"></span>
                        <span class="text-[30px] font-semibold opacity-85">{{ Str::upper(Str::substr($book->title, 0, 1)) }}</span>
                    @endif
                </div>

                {{-- Details --}}
                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <h2 class="text-[20px] font-semibold tracking-[-0.015em] text-ink leading-tight">{{ $book->title }}</h2>
                            <p class="text-[13px] text-ink-muted mt-1">
                                Submitted by <strong class="font-medium text-ink">{{ $book->narrator?->name }}</strong>
                                <span class="mx-1 text-line-strong">&middot;</span>
                                <span>{{ $book->submitted_at?->diffForHumans() }}</span>
                                @if($book->revision_count > 0)
                                    <span class="mx-1 text-line-strong">&middot;</span>
                                    <span class="text-crimson font-medium">Revision #{{ $book->revision_count }}</span>
                                @endif
                            </p>
                        </div>

                        <div class="text-left sm:text-right bg-canvas px-4 py-2.5 rounded-lg border border-line-soft">
                            <p class="text-[11px] font-medium text-ink-subtle">Payout upon approval</p>
                            <p class="text-[20px] leading-tight font-semibold text-forest tabular-nums mt-0.5">{{ $currency }} {{ number_format($book->total_payout, 2) }}</p>
                            <p class="text-[11.5px] text-ink-muted tabular-nums">{{ number_format($book->page_count) }} pgs &times; {{ $currency }} {{ number_format($book->rate_per_page, 2) }}</p>
                        </div>
                    </div>

                    {{-- Delivery Notes --}}
                    @if($latest)
                        <div class="mt-4 p-4 rounded-xl bg-canvas border border-line space-y-2">
                            <p class="text-[11px] uppercase tracking-[0.06em] text-ink-subtle font-semibold">Delivery Notes</p>
                            @if($latest->narrator_notes)
                                <p class="text-[13.5px] text-ink whitespace-pre-line leading-relaxed">{{ $latest->narrator_notes }}</p>
                            @else
                                <p class="text-[13px] text-ink-subtle">No delivery notes provided.</p>
                            @endif
                            <p class="text-[12px] text-ink-subtle pt-2 border-t border-line-soft">
                                Review the audio files sent via Telegram before approving or requesting revisions.
                            </p>
                        </div>
                    @endif

                    {{-- Decision Toggle --}}
                    <div class="mt-5 pt-5 border-t border-line-soft">
                        <div class="flex items-center gap-2 mb-4">
                            <button type="button" @click="mode = 'approve'"
                                    :class="mode === 'approve' ? 'bg-forest text-white shadow-card' : 'bg-mist text-ink-muted hover:text-ink'"
                                    class="px-3.5 py-1.5 rounded-lg text-[12.5px] font-medium transition">
                                Approve &amp; Mark Done
                            </button>
                            <button type="button" @click="mode = 'reject'"
                                    :class="mode === 'reject' ? 'bg-crimson text-white shadow-card' : 'bg-mist text-ink-muted hover:text-ink'"
                                    class="px-3.5 py-1.5 rounded-lg text-[12.5px] font-medium transition">
                                Request Revision
                            </button>
                        </div>

                        <form x-show="mode === 'approve'" method="POST" action="{{ route('admin.reviews.approve', $book) }}" class="space-y-3">
                            @csrf
                            <input type="hidden" name="review_book_id" value="{{ $book->id }}">
                            <input type="hidden" name="review_mode" value="approve">
                            <input type="text" name="review_notes"
                                   value="{{ ($failedThisBook && old('review_mode') === 'approve') ? old('review_notes') : '' }}"
                                   placeholder="Optional approval note for the narrator..."
                                   class="w-full px-3.5 py-2.5 rounded-lg border border-line-strong/90 bg-surface text-[13.5px] text-ink placeholder:text-ink-subtle/60 focus:outline-none focus:border-forest focus:ring-2 focus:ring-forest/15 transition">
                            @if($failedThisBook && old('review_mode') === 'approve')
                                @error('review_notes') <p class="text-[12.5px] text-crimson">{{ $message }}</p> @enderror
                            @endif
                            <button type="submit" class="px-5 py-2 rounded-lg bg-forest hover:bg-forest-dark text-white text-[13.5px] font-medium transition shadow-card">
                                Confirm Approval ({{ $currency }} {{ number_format($book->total_payout, 2) }})
                            </button>
                        </form>

                        <form x-show="mode === 'reject'" x-cloak method="POST" action="{{ route('admin.reviews.reject', $book) }}" class="space-y-3">
                            @csrf
                            <input type="hidden" name="review_book_id" value="{{ $book->id }}">
                            <input type="hidden" name="review_mode" value="reject">
                            <textarea name="review_notes" rows="3" required placeholder="Describe specific chapters, timestamps, or audio issues to fix..."
                                      class="w-full px-3.5 py-2.5 rounded-lg border border-line-strong/90 bg-surface text-[13.5px] text-ink placeholder:text-ink-subtle/60 focus:outline-none focus:border-crimson focus:ring-2 focus:ring-crimson/15 transition">{{ ($failedThisBook && old('review_mode') === 'reject') ? old('review_notes') : '' }}</textarea>
                            @if($failedThisBook && old('review_mode') === 'reject')
                                @error('review_notes') <p class="text-[12.5px] text-crimson">{{ $message }}</p> @enderror
                            @endif
                            <button type="submit" class="px-5 py-2 rounded-lg bg-crimson hover:bg-crimson-dark text-white text-[13.5px] font-medium transition shadow-card">
                                Send Back for Revision
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-surface rounded-xl border border-line px-6 py-16 text-center shadow-card">
            <p class="text-[17px] font-semibold text-ink-muted">All caught up</p>
            <p class="text-[13.5px] text-ink-subtle mt-1">There are no completed narrations waiting for verification right now.</p>
        </div>
    @endforelse
</div>

@if($recentDecisions->isNotEmpty())
    <div class="mt-12">
        <h2 class="text-[11px] uppercase tracking-[0.08em] text-ink-subtle font-semibold mb-3.5">Recent Review History</h2>
        <div class="bg-surface rounded-xl border border-line divide-y divide-line-soft shadow-card overflow-hidden">
            @foreach($recentDecisions as $item)
                <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-[13.5px]">
                    <div class="min-w-0">
                        <span class="font-semibold text-ink">{{ $item->book?->title ?? 'Deleted book' }}</span>
                        <span class="text-line-strong mx-1.5">&middot;</span>
                        <span class="text-ink-muted">{{ $item->narrator?->name ?? 'Unknown narrator' }}</span>
                        @if($item->review_notes)
                            <p class="text-[12.5px] text-ink-subtle mt-0.5 truncate">{{ $item->review_notes }}</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="px-2.5 py-0.5 rounded-full text-[11.5px] font-medium ring-1 ring-inset {{ $item->decision === 'approved' ? 'bg-forest-wash text-forest ring-forest-ring' : 'bg-crimson-wash text-crimson ring-crimson-ring' }}">
                            {{ ucfirst($item->decision) }}
                        </span>
                        <span class="text-[12px] text-ink-subtle">{{ $item->reviewed_at?->diffForHumans() }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
