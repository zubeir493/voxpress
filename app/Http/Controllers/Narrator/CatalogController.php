<?php

namespace App\Http\Controllers\Narrator;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $availableBooks = Book::available()
            ->latest()
            ->paginate(12);

        $activeBooks = $user->activeBooks()->with('latestSubmission')->get();
        $canClaim = $user->canClaimAnotherBook();

        return view('narrator.catalog.index', compact('availableBooks', 'activeBooks', 'canClaim'));
    }

    public function claim(Request $request, Book $book): RedirectResponse
    {
        $user = $request->user();

        $result = DB::transaction(function () use ($book, $user) {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->first();

            if (! $lockedUser || ! $lockedUser->canClaimAnotherBook()) {
                return 'limit';
            }

            $locked = Book::whereKey($book->id)->lockForUpdate()->first();

            if (! $locked || $locked->status !== Book::STATUS_AVAILABLE) {
                return 'unavailable';
            }

            $locked->update([
                'status' => Book::STATUS_IN_PROGRESS,
                'narrator_id' => $lockedUser->id,
                'claimed_at' => now(),
            ]);

            return 'claimed';
        });

        if ($result === 'limit') {
            return back()->with('error', 'Finish and get your current book approved before claiming another title.');
        }

        if ($result === 'unavailable') {
            return back()->with('error', 'This book was just claimed by another narrator.');
        }

        return redirect()->route('narrator.workspace.index')
            ->with('success', "You claimed \"{$book->title}\". When your recording is ready, submit it below for verification.");
    }
}
