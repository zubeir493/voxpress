<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookSubmission;
use App\Notifications\BookApprovedNotification;
use App\Notifications\BookRevisionRequestedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        $pendingBooks = Book::with(['narrator', 'submissions.reviewer'])
            ->pendingReview()
            ->orderBy('submitted_at')
            ->get();

        $recentDecisions = BookSubmission::with(['book', 'narrator', 'reviewer'])
            ->whereIn('decision', [BookSubmission::DECISION_APPROVED, BookSubmission::DECISION_REJECTED])
            ->latest('reviewed_at')
            ->limit(15)
            ->get();

        return view('admin.reviews.index', compact('pendingBooks', 'recentDecisions'));
    }

    public function approve(Request $request, Book $book): RedirectResponse
    {
        $request->validate([
            'review_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $approvedBook = DB::transaction(function () use ($request, $book) {
            $locked = Book::whereKey($book->id)->lockForUpdate()->with('narrator')->first();

            if (! $locked || $locked->status !== Book::STATUS_PENDING_REVIEW) {
                return null;
            }

            $submission = $locked->latestSubmission;

            if ($submission) {
                $submission->update([
                    'decision' => BookSubmission::DECISION_APPROVED,
                    'reviewed_by' => $request->user()->id,
                    'review_notes' => $request->input('review_notes'),
                    'reviewed_at' => now(),
                ]);
            }

            $locked->update([
                'status' => Book::STATUS_COMPLETED,
                'approved_at' => now(),
            ]);

            return $locked;
        });

        if (! $approvedBook) {
            return back()->with('error', 'This book is not currently awaiting review.');
        }

        if ($approvedBook->narrator) {
            $approvedBook->narrator->notify(new BookApprovedNotification($approvedBook));
        }

        return redirect()->route('admin.reviews.index')
            ->with('success', "\"{$approvedBook->title}\" approved and marked as completed. The narrator has been notified.");
    }

    public function reject(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'review_notes' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'review_notes.required' => 'Please describe what needs to be revised so the narrator can fix it.',
        ]);

        $rejectedBook = DB::transaction(function () use ($request, $book, $validated) {
            $locked = Book::whereKey($book->id)->lockForUpdate()->with('narrator')->first();

            if (! $locked || $locked->status !== Book::STATUS_PENDING_REVIEW) {
                return null;
            }

            $submission = $locked->latestSubmission;

            if ($submission) {
                $submission->update([
                    'decision' => BookSubmission::DECISION_REJECTED,
                    'reviewed_by' => $request->user()->id,
                    'review_notes' => $validated['review_notes'],
                    'reviewed_at' => now(),
                ]);
            }

            $locked->update([
                'status' => Book::STATUS_REVISION_REQUESTED,
                'revision_count' => $locked->revision_count + 1,
            ]);

            return $locked;
        });

        if (! $rejectedBook) {
            return back()->with('error', 'This book is not currently awaiting review.');
        }

        if ($rejectedBook->narrator) {
            $rejectedBook->narrator->notify(new BookRevisionRequestedNotification($rejectedBook, $validated['review_notes']));
        }

        return redirect()->route('admin.reviews.index')
            ->with('success', "Revision requested for \"{$rejectedBook->title}\". Feedback sent to the narrator.");
    }
}
