<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $requestedStatus = (string) $request->query('status', 'all');
        $status = in_array($requestedStatus, Book::STATUSES, true) ? $requestedStatus : 'all';

        $booksQuery = Book::with(['narrator', 'latestSubmission'])->latest();

        if ($status !== 'all') {
            $booksQuery->where('status', $status);
        }

        $books = $booksQuery->paginate(12)->withQueryString();

        $counts = [
            'all' => Book::count(),
            'available' => Book::where('status', Book::STATUS_AVAILABLE)->count(),
            'in_progress' => Book::where('status', Book::STATUS_IN_PROGRESS)->count(),
            'pending_review' => Book::where('status', Book::STATUS_PENDING_REVIEW)->count(),
            'revision_requested' => Book::where('status', Book::STATUS_REVISION_REQUESTED)->count(),
            'completed' => Book::where('status', Book::STATUS_COMPLETED)->count(),
        ];

        $totalCompletedPayout = Book::where('status', Book::STATUS_COMPLETED)
            ->get()
            ->sum(fn (Book $b) => $b->total_payout);

        return view('admin.books.index', compact('books', 'status', 'counts', 'totalCompletedPayout'));
    }

    public function create(): View
    {
        return view('admin.books.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $maxCoverKb = config('audiobooks.max_cover_upload_kb', 4096);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'author' => ['nullable', 'string', 'max:150'],
            'page_count' => ['required', 'integer', 'min:1', 'max:10000'],
            'rate_per_page' => ['required', 'numeric', 'min:0.01', 'max:10000'],
            'production_notes' => ['nullable', 'string', 'max:2000'],
            'cover_image' => ['nullable', 'image', "max:{$maxCoverKb}"],
        ]);

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('covers', 'public');
        }

        Book::create([
            'title' => $validated['title'],
            'author' => $validated['author'] ?? null,
            'cover_image' => $coverPath,
            'page_count' => $validated['page_count'],
            'rate_per_page' => $validated['rate_per_page'],
            'production_notes' => $validated['production_notes'] ?? null,
            'status' => Book::STATUS_AVAILABLE,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.books.index')
            ->with('success', "\"{$validated['title']}\" added to the catalog and is now open for narrators.");
    }

    public function edit(Book $book): View
    {
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $maxCoverKb = config('audiobooks.max_cover_upload_kb', 4096);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'author' => ['nullable', 'string', 'max:150'],
            'page_count' => ['required', 'integer', 'min:1', 'max:10000'],
            'rate_per_page' => ['required', 'numeric', 'min:0.01', 'max:10000'],
            'production_notes' => ['nullable', 'string', 'max:2000'],
            'cover_image' => ['nullable', 'image', "max:{$maxCoverKb}"],
        ]);

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image && ! $this->isExternalUrl($book->cover_image)) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $book->cover_image = $request->file('cover_image')->store('covers', 'public');
        }

        $book->fill([
            'title' => $validated['title'],
            'author' => $validated['author'] ?? null,
            'page_count' => $validated['page_count'],
            'rate_per_page' => $validated['rate_per_page'],
            'production_notes' => $validated['production_notes'] ?? null,
        ])->save();

        return redirect()->route('admin.books.index')
            ->with('success', "\"{$book->title}\" has been updated.");
    }

    public function release(Book $book): RedirectResponse
    {
        $result = DB::transaction(function () use ($book) {
            $locked = Book::whereKey($book->id)->lockForUpdate()->first();

            if (! $locked) {
                return 'missing';
            }

            if ($locked->status === Book::STATUS_COMPLETED) {
                return 'completed';
            }

            if ($locked->status === Book::STATUS_PENDING_REVIEW) {
                return 'pending_review';
            }

            if ($locked->status === Book::STATUS_AVAILABLE) {
                return 'available';
            }

            $locked->update([
                'status' => Book::STATUS_AVAILABLE,
                'narrator_id' => null,
                'claimed_at' => null,
                'submitted_at' => null,
                'revision_count' => 0,
            ]);

            return 'released';
        });

        return match ($result) {
            'completed' => back()->with('error', 'Completed books cannot be returned to the open catalog.'),
            'pending_review' => back()->with('error', 'Please approve or request revisions before unassigning a book awaiting review.'),
            'available' => back()->with('error', "\"{$book->title}\" is already unassigned."),
            'missing' => back()->with('error', 'This book could not be found.'),
            default => back()->with('success', "\"{$book->title}\" has been unassigned and returned to the available catalog."),
        };
    }

    public function destroy(Book $book): RedirectResponse
    {
        if ($book->cover_image && ! $this->isExternalUrl($book->cover_image)) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $title = $book->title;
        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', "\"{$title}\" has been deleted.");
    }

    private function isExternalUrl(string $value): bool
    {
        return str_starts_with($value, 'http://') || str_starts_with($value, 'https://');
    }
}
