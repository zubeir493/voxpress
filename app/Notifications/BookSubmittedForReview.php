<?php

namespace App\Notifications;

use App\Models\Book;
use App\Models\BookSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BookSubmittedForReview extends Notification
{
    use Queueable;

    public function __construct(
        public Book $book,
        public BookSubmission $submission
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'kind' => 'submission',
            'book_id' => $this->book->id,
            'book_title' => $this->book->title,
            'narrator_name' => $this->submission->narrator->name,
            'message' => "{$this->submission->narrator->name} submitted \"{$this->book->title}\" for verification.",
            'action_url' => route('admin.reviews.index'),
        ];
    }
}
