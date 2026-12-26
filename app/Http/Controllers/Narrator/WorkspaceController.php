<?php

namespace App\Http\Controllers\Narrator;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookSubmission;
use App\Models\User;
use App\Notifications\BookSubmittedForReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class WorkspaceController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $activeBooks = $user->activeBooks()
            ->with(['submissions.reviewer'])
            ->latest('claimed_at')
            ->get();

        $completedBooks = $user->completedBooks()
            ->latest('approved_at')
            ->get();

        $totalEarned = $completedBooks->sum(fn (Book $b) => $b->total_payout);

        return view('narrator.workspace.index', compact('activeBooks', 'completedBooks', 'totalEarned'));
    }

    public function submit(Request $request, Book $book): RedirectResponse
    {
        $user = $request->user();

        if ($book->narrator_id !== $user->id || ! $book->canBeSubmitted()) {
            abort(403, 'You cannot submit this book right now.');
        }

        $validated = $request->validate([
            'narrator_notes' => ['required', 'string', 'min:3', 'max:2000'],
        ], [
            'narrator_notes.required' => 'Please enter delivery notes before submitting (for example, chapters sent on Telegram or revision details).',
            'narrator_notes.min' => 'Please provide a brief note describing what you delivered on Telegram.',
        ]);

        $submission = DB::transaction(function () use ($book, $user, $validated) {
            $locked = Book::whereKey($book->id)->lockForUpdate()->first();

            if (! $locked || $locked->narrator_id !== $user->id || ! $locked->canBeSubmitted()) {
                return null;
            }

            $submission = BookSubmission::create([
                'book_id' => $locked->id,
                'narrator_id' => $user->id,
                'narrator_notes' => $validated['narrator_notes'],
                'decision' => BookSubmission::DECISION_PENDING,
            ]);

            $locked->update([
                'status' => Book::STATUS_PENDING_REVIEW,
                'submitted_at' => now(),
            ]);

            return $submission;
        });

        if (! $submission) {
            abort(403, 'You cannot submit this book right now.');
        }

        $admins = User::where('role', User::ROLE_ADMIN)->get();
        Notification::send($admins, new BookSubmittedForReview($book->fresh(), $submission));

        return redirect()->route('narrator.workspace.index')
            ->with('success', "\"{$book->title}\" submitted for verification. The admin has been notified.");
    }

    public function release(Request $request, Book $book): RedirectResponse
    {
        $user = $request->user();

        $released = DB::transaction(function () use ($book, $user) {
            $locked = Book::whereKey($book->id)->lockForUpdate()->first();

            if (! $locked || $locked->narrator_id !== $user->id || $locked->status !== Book::STATUS_IN_PROGRESS) {
                return false;
            }

            $locked->update([
                'status' => Book::STATUS_AVAILABLE,
                'narrator_id' => null,
                'claimed_at' => null,
                'revision_count' => 0,
            ]);

            return true;
        });

        if (! $released) {
            return back()->with('error', 'Only in-progress books that have not been submitted can be released.');
        }

        return redirect()->route('narrator.catalog.index')
            ->with('success', "Released \"{$book->title}\" back to the available catalog.");
    }
}
