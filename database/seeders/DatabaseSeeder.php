<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookSubmission;
use App\Models\User;
use App\Notifications\BookSubmittedForReview;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Studio Director',
            'email' => 'admin@voxpress.test',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
        ]);

        $narratorIdle = User::create([
            'name' => 'Tariq Mansour',
            'email' => 'narrator@voxpress.test',
            'password' => 'password',
            'role' => User::ROLE_NARRATOR,
            'bio' => 'Classical literature & non-fiction voice artist.',
        ]);

        $narratorActive = User::create([
            'name' => 'Sara Al-Haddad',
            'email' => 'sara@voxpress.test',
            'password' => 'password',
            'role' => User::ROLE_NARRATOR,
            'bio' => 'Warm editorial storytelling & biography narrator.',
        ]);

        // 3 Available Books in the open catalog
        Book::create([
            'title' => 'Letters from the Spice Coast',
            'author' => 'Nadia Farouk',
            'page_count' => 240,
            'rate_per_page' => 2.50,
            'status' => Book::STATUS_AVAILABLE,
            'created_by' => $admin->id,
            'production_notes' => 'Measured, contemplative pacing. Keep chapter headings followed by a 2-second pause.',
        ]);

        Book::create([
            'title' => 'The Architecture of Quiet Cities',
            'author' => 'Henrik Lindqvist',
            'page_count' => 185,
            'rate_per_page' => 3.00,
            'status' => Book::STATUS_AVAILABLE,
            'created_by' => $admin->id,
            'production_notes' => 'Crisp non-fiction tone. Footnotes should be omitted from narration.',
        ]);

        Book::create([
            'title' => 'A Brief History of Coffee Houses',
            'author' => 'Yusuf Bekele',
            'page_count' => 140,
            'rate_per_page' => 2.25,
            'status' => Book::STATUS_AVAILABLE,
            'created_by' => $admin->id,
            'production_notes' => 'Warm, conversational delivery.',
        ]);

        // 1 Book Pending Admin Review (so Admin sees a live notification & review item immediately)
        $pendingBook = Book::create([
            'title' => 'Gardens of Andalusia',
            'author' => 'Layla Qureshi',
            'page_count' => 210,
            'rate_per_page' => 2.75,
            'status' => Book::STATUS_PENDING_REVIEW,
            'narrator_id' => $narratorActive->id,
            'created_by' => $admin->id,
            'claimed_at' => now()->subDays(5),
            'submitted_at' => now()->subHours(2),
            'production_notes' => 'Soft, evocative tone; pronounce Arabic place names naturally.',
        ]);

        $submission = BookSubmission::create([
            'book_id' => $pendingBook->id,
            'narrator_id' => $narratorActive->id,
            'narrator_notes' => 'All chapters sent on Telegram. Mastered at -18 LUFS, 44.1kHz WAV + MP3 files.',
            'decision' => BookSubmission::DECISION_PENDING,
        ]);

        $admin->notify(new BookSubmittedForReview($pendingBook, $submission));

        // 1 Completed Book (shows in Admin completed tab & Tariq's earnings history)
        $completedBook = Book::create([
            'title' => 'Essays on Craft & Solitude',
            'author' => 'Martin Keller',
            'page_count' => 160,
            'rate_per_page' => 2.50,
            'status' => Book::STATUS_COMPLETED,
            'narrator_id' => $narratorIdle->id,
            'created_by' => $admin->id,
            'claimed_at' => now()->subDays(14),
            'submitted_at' => now()->subDays(8),
            'approved_at' => now()->subDays(7),
        ]);

        BookSubmission::create([
            'book_id' => $completedBook->id,
            'narrator_id' => $narratorIdle->id,
            'narrator_notes' => 'All 12 chapters sent on Telegram and checked for room tone and consistent pacing.',
            'decision' => BookSubmission::DECISION_APPROVED,
            'reviewed_by' => $admin->id,
            'review_notes' => 'Clean master and great pacing throughout. Approved.',
            'reviewed_at' => now()->subDays(7),
        ]);
    }
}
