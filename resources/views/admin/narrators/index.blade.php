@extends('layouts.app')

@section('title', 'Narrators')

@section('content')
@php $currency = config('audiobooks.currency', 'ETB'); @endphp

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
    <div>
        <p class="text-[11px] uppercase tracking-[0.08em] text-forest font-semibold">Team Accounts</p>
        <h1 class="text-[28px] leading-tight tracking-[-0.025em] text-ink mt-1 font-semibold">Narrators</h1>
        <p class="text-[14px] text-ink-muted mt-1">Create and manage narrator accounts. Narrators sign in directly with the credentials you issue.</p>
    </div>

    <a href="{{ route('admin.narrators.create') }}"
       class="px-4 py-2 rounded-lg bg-forest hover:bg-forest-dark text-white text-[13.5px] font-medium transition shadow-card inline-flex items-center gap-1.5 self-start sm:self-auto">
        <span aria-hidden="true">+</span>
        <span>Create Narrator</span>
    </a>
</div>

{{-- Summary Strip --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 mb-7">
    <div class="bg-surface rounded-xl border border-line px-5 py-4 shadow-card flex flex-col justify-between">
        <p class="text-[12px] font-medium text-ink-subtle">Total Narrators</p>
        <p class="text-[26px] leading-tight font-semibold tracking-[-0.02em] text-ink mt-2 tabular-nums">{{ $totalNarrators }}</p>
    </div>
    <div class="bg-surface rounded-xl border border-line px-5 py-4 shadow-card flex flex-col justify-between">
        <p class="text-[12px] font-medium text-ink-subtle">Currently Assigned</p>
        <p class="text-[26px] leading-tight font-semibold tracking-[-0.02em] text-forest mt-2 tabular-nums">{{ $activeAssigned }}</p>
    </div>
    <div class="bg-surface rounded-xl border border-line px-5 py-4 shadow-card flex flex-col justify-between">
        <p class="text-[12px] font-medium text-ink-subtle">Total Approved Payouts</p>
        <p class="text-[26px] leading-tight font-semibold tracking-[-0.02em] text-forest mt-2 tabular-nums">{{ $currency }} {{ number_format($totalApprovedPayouts, 2) }}</p>
    </div>
</div>

{{-- Narrator Directory --}}
<div class="bg-surface rounded-xl border border-line overflow-hidden shadow-card">
    @forelse($narrators as $narrator)
        @php
            $initial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($narrator->name, 0, 1));
            $earned = $narrator->completedBooks->sum(fn ($b) => $b->total_payout);
        @endphp
        <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-4 {{ !$loop->last ? 'border-b border-line-soft' : '' }} hover:bg-canvas/55 transition">
            <div class="w-10 h-10 rounded-full bg-forest-wash text-forest ring-1 ring-inset ring-forest-ring flex items-center justify-center text-[14px] font-semibold shrink-0">
                {{ $initial }}
            </div>

            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-[15px] font-semibold text-ink truncate">{{ $narrator->name }}</h2>
                    @if($narrator->active_books_count > 0)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium ring-1 ring-inset bg-forest-wash text-forest ring-forest-ring">
                            {{ $narrator->active_books_count }} active
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium ring-1 ring-inset bg-mist text-ink-muted ring-line">
                            Available
                        </span>
                    @endif
                </div>
                <p class="text-[13px] text-ink-muted mt-0.5 truncate">{{ $narrator->email }}</p>
                @if($narrator->bio)
                    <p class="text-[12.5px] text-ink-subtle mt-1">{{ $narrator->bio }}</p>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-4 sm:gap-6 shrink-0">
                <div class="text-left sm:text-right">
                    <p class="text-[11px] font-medium text-ink-subtle">Completed</p>
                    <p class="text-[13.5px] font-semibold text-ink tabular-nums">{{ $narrator->completed_books_count }}</p>
                </div>
                <div class="text-left sm:text-right">
                    <p class="text-[11px] font-medium text-ink-subtle">Earned</p>
                    <p class="text-[13.5px] font-semibold text-forest tabular-nums">{{ $currency }} {{ number_format($earned, 2) }}</p>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.narrators.edit', $narrator) }}"
                       class="px-3 py-1.5 rounded-lg border border-line-strong/80 hover:border-line-strong bg-surface hover:bg-mist/70 text-[12.5px] font-medium text-ink-muted hover:text-ink transition">
                        Edit
                    </a>

                    @if($narrator->claimed_books_count === 0)
                        <form method="POST" action="{{ route('admin.narrators.destroy', $narrator) }}"
                              onsubmit="return confirm('Remove this narrator account permanently?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-2.5 py-1.5 rounded-lg text-[12.5px] font-medium text-ink-subtle hover:text-crimson hover:bg-crimson-wash transition">
                                Delete
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="px-6 py-16 text-center">
            <p class="text-[17px] font-semibold text-ink-muted">No narrator accounts yet</p>
            <p class="text-[13.5px] text-ink-subtle mt-1">Create a narrator account so they can sign in and claim books.</p>
            <a href="{{ route('admin.narrators.create') }}" class="inline-block mt-5 px-5 py-2.5 rounded-lg bg-forest hover:bg-forest-dark text-white text-[13.5px] font-medium transition shadow-card">
                Create first narrator
            </a>
        </div>
    @endforelse
</div>

@if($narrators->hasPages())
    <div class="mt-6">{{ $narrators->links() }}</div>
@endif
@endsection
