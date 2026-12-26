@extends('layouts.app')

@section('title', 'Catalog')

@section('content')
@php $currency = config('audiobooks.currency', 'ETB'); @endphp

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
    <div>
        <p class="text-[11px] uppercase tracking-[0.08em] text-forest font-semibold">Admin Studio</p>
        <h1 class="text-[28px] leading-tight tracking-[-0.025em] text-ink mt-1 font-semibold">Audiobook Catalog</h1>
    </div>

    <div class="flex items-center gap-2.5">
        @if($counts['pending_review'] > 0)
            <a href="{{ route('admin.reviews.index') }}"
               class="px-4 py-2 rounded-lg border border-forest-ring bg-forest-wash hover:bg-forest-hover text-forest text-[13.5px] font-medium transition shadow-card">
                Review {{ $counts['pending_review'] }} {{ Str::plural('submission', $counts['pending_review']) }}
            </a>
        @endif
        <a href="{{ route('admin.books.create') }}"
           class="px-4 py-2 rounded-lg bg-forest hover:bg-forest-dark text-white text-[13.5px] font-medium transition shadow-card inline-flex items-center gap-1.5">
            <span aria-hidden="true">+</span>
            <span>Add Book</span>
        </a>
    </div>
</div>

{{-- Clean Metrics Strip --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 mb-7">
    <div class="bg-surface rounded-xl border border-line px-5 py-4 shadow-card flex flex-col justify-between">
        <p class="text-[12px] font-medium text-ink-subtle">Open Catalog</p>
        <p class="text-[26px] leading-tight font-semibold tracking-[-0.02em] text-ink mt-2 tabular-nums">{{ $counts['available'] }}</p>
    </div>
    <div class="bg-surface rounded-xl border border-line px-5 py-4 shadow-card flex flex-col justify-between">
        <p class="text-[12px] font-medium text-ink-subtle">In Narration</p>
        <p class="text-[26px] leading-tight font-semibold tracking-[-0.02em] text-ink mt-2 tabular-nums">{{ $counts['in_progress'] + $counts['revision_requested'] }}</p>
    </div>
    <div class="bg-surface rounded-xl border border-line px-5 py-4 shadow-card flex flex-col justify-between">
        <p class="text-[12px] font-medium text-ink-subtle">Awaiting Verification</p>
        <p class="text-[26px] leading-tight font-semibold tracking-[-0.02em] {{ $counts['pending_review'] > 0 ? 'text-forest' : 'text-ink' }} mt-2 tabular-nums">{{ $counts['pending_review'] }}</p>
    </div>
    <div class="bg-surface rounded-xl border border-line px-5 py-4 shadow-card flex flex-col justify-between">
        <p class="text-[12px] font-medium text-ink-subtle">Approved Payouts</p>
        <p class="text-[26px] leading-tight font-semibold tracking-[-0.02em] text-forest mt-2 tabular-nums">{{ $currency }} {{ number_format($totalCompletedPayout, 2) }}</p>
    </div>
</div>

{{-- Status Filter Tabs --}}
<div class="flex flex-wrap items-center gap-1.5 pb-3 mb-6 border-b border-line">
    @php
        $tabs = [
            'all' => 'All',
            'available' => 'Available',
            'in_progress' => 'In Progress',
            'pending_review' => 'Pending Review',
            'revision_requested' => 'Revision',
            'completed' => 'Completed',
        ];
    @endphp
    @foreach($tabs as $key => $label)
        <a href="{{ route('admin.books.index', ['status' => $key]) }}"
           class="px-3 py-1.5 rounded-lg text-[13px] whitespace-nowrap transition {{ $status === $key ? 'bg-forest text-white font-medium shadow-card' : 'text-ink-muted hover:text-ink hover:bg-mist' }}">
            {{ $label }}
            <span class="ml-1 text-[11.5px] {{ $status === $key ? 'text-white/80' : 'text-ink-subtle' }} tabular-nums">{{ $counts[$key] }}</span>
        </a>
    @endforeach
</div>

{{-- Book List --}}
<div class="bg-surface rounded-xl border border-line overflow-hidden shadow-card">
    @forelse($books as $book)
        <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-4 {{ !$loop->last ? 'border-b border-line-soft' : '' }} hover:bg-canvas/55 transition">
            {{-- Cover Thumbnail --}}
            <div class="w-12 h-16 rounded-md overflow-hidden border border-line shrink-0 flex items-center justify-center relative {{ $book->cover_url ? 'bg-mist' : $book->coverToneClasses() }}">
                @if($book->cover_url)
                    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                @else
                    <span class="absolute left-1 inset-y-0 w-px bg-current opacity-15" aria-hidden="true"></span>
                    <span class="text-[17px] font-semibold opacity-85">{{ Str::upper(Str::substr($book->title, 0, 1)) }}</span>
                @endif
            </div>

            {{-- Title & Metadata --}}
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-[15.5px] font-semibold text-ink leading-snug truncate">{{ $book->title }}</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11.5px] font-medium ring-1 ring-inset {{ $book->statusBadgeClasses() }}">
                        {{ $book->statusLabel() }}
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-[12.5px] text-ink-muted mt-1">
                    @if($book->author)
                        <span>{{ $book->author }}</span>
                    @endif
                    <span class="tabular-nums">{{ number_format($book->page_count) }} pages</span>
                    <span class="tabular-nums">{{ $currency }} {{ number_format($book->rate_per_page, 2) }} / page</span>
                    <span class="font-medium text-ink tabular-nums">Total: {{ $currency }} {{ number_format($book->total_payout, 2) }}</span>
                    @if($book->narrator)
                        <span>Narrator: <strong class="font-medium text-ink">{{ $book->narrator->name }}</strong></span>
                    @endif
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-2 shrink-0">
                @if($book->status === \App\Models\Book::STATUS_PENDING_REVIEW)
                    <a href="{{ route('admin.reviews.index') }}"
                       class="px-3 py-1.5 rounded-lg bg-forest hover:bg-forest-dark text-white text-[12.5px] font-medium transition shadow-card">
                        Verify
                    </a>
                @endif

                @if(in_array($book->status, [\App\Models\Book::STATUS_IN_PROGRESS, \App\Models\Book::STATUS_REVISION_REQUESTED]))
                    <form method="POST" action="{{ route('admin.books.release', $book) }}"
                          onsubmit="return confirm('Unassign this narrator and return the book to the open catalog?')">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-line-strong/80 hover:border-line-strong bg-surface hover:bg-mist/70 text-[12.5px] font-medium text-ink-muted hover:text-ink transition">
                            Unassign
                        </button>
                    </form>
                @endif

                <a href="{{ route('admin.books.edit', $book) }}"
                   class="px-3 py-1.5 rounded-lg border border-line-strong/80 hover:border-line-strong bg-surface hover:bg-mist/70 text-[12.5px] font-medium text-ink-muted hover:text-ink transition">
                    Edit
                </a>

                <form method="POST" action="{{ route('admin.books.destroy', $book) }}"
                      onsubmit="return confirm('Delete this book permanently?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-2.5 py-1.5 rounded-lg text-[12.5px] font-medium text-ink-subtle hover:text-crimson hover:bg-crimson-wash transition">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="px-6 py-16 text-center">
            <p class="text-[17px] font-semibold text-ink-muted">No books in this view</p>
            <p class="text-[13.5px] text-ink-subtle mt-1">Add a new title to publish it to your narrators.</p>
            <a href="{{ route('admin.books.create') }}" class="inline-block mt-5 px-5 py-2.5 rounded-lg bg-forest hover:bg-forest-dark text-white text-[13.5px] font-medium transition shadow-card">
                Add your first book
            </a>
        </div>
    @endforelse
</div>

@if($books->hasPages())
    <div class="mt-6">{{ $books->links() }}</div>
@endif
@endsection
