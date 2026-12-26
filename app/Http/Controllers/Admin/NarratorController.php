<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NarratorController extends Controller
{
    public function index(): View
    {
        $narrators = User::where('role', User::ROLE_NARRATOR)
            ->withCount([
                'activeBooks',
                'completedBooks',
                'claimedBooks',
            ])
            ->with(['completedBooks' => fn ($q) => $q->select('id', 'narrator_id', 'page_count', 'rate_per_page')])
            ->latest()
            ->paginate(15);

        $totalNarrators = User::where('role', User::ROLE_NARRATOR)->count();
        $activeAssigned = User::where('role', User::ROLE_NARRATOR)
            ->whereHas('activeBooks')
            ->count();
        $totalApprovedPayouts = Book::where('status', Book::STATUS_COMPLETED)
            ->get()
            ->sum(fn (Book $b) => $b->total_payout);

        return view('admin.narrators.index', compact(
            'narrators',
            'totalNarrators',
            'activeAssigned',
            'totalApprovedPayouts'
        ));
    }

    public function create(): View
    {
        return view('admin.narrators.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'bio' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $narrator = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'bio' => $validated['bio'] ?? null,
            'password' => $validated['password'],
            'role' => User::ROLE_NARRATOR,
        ]);

        return redirect()->route('admin.narrators.index')
            ->with('success', "Narrator account created for {$narrator->name} ({$narrator->email}). They can now sign in.");
    }

    public function edit(User $narrator): View
    {
        $this->ensureNarrator($narrator);

        return view('admin.narrators.edit', compact('narrator'));
    }

    public function update(Request $request, User $narrator): RedirectResponse
    {
        $this->ensureNarrator($narrator);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($narrator->id)],
            'bio' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $attributes = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'bio' => $validated['bio'] ?? null,
        ];

        if (! empty($validated['password'])) {
            $attributes['password'] = $validated['password'];
        }

        $narrator->update($attributes);

        return redirect()->route('admin.narrators.index')
            ->with('success', "Updated narrator account for {$narrator->name}.");
    }

    public function destroy(User $narrator): RedirectResponse
    {
        $this->ensureNarrator($narrator);

        if ($narrator->claimedBooks()->exists()) {
            return back()->with('error', "Cannot remove {$narrator->name} because they have active or completed books in the catalog history.");
        }

        $name = $narrator->name;
        $narrator->delete();

        return redirect()->route('admin.narrators.index')
            ->with('success', "Removed narrator account for {$name}.");
    }

    private function ensureNarrator(User $user): void
    {
        if (! $user->isNarrator()) {
            abort(404);
        }
    }
}
