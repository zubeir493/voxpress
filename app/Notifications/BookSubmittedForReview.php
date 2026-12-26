<?php

namespace App\Notifications;

use App\Models\Book;
use App\Models\BookSubmission;
use App\Notifications\Channels\WebPushChannel;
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
        return ['database', WebPushChannel::class];
    }

    public function toArray(object $notifiable): array
    {
        $narratorName = $this->submission->narrator?->name ?? 'A narrator';

        return [
            'kind' => 'submission',
            'book_id' => $this->book->id,
            'book_title' => $this->book->title,
            'narrator_name' => $narratorName,
            'message' => "{$narratorName} submitted \"{$this->book->title}\" for verification.",
            'action_url' => route('admin.reviews.index'),
        ];
    }

    public function toWebPush(object $notifiable): array
    {
        $narratorName = $this->submission->narrator?->name ?? 'A narrator';

        return [
            'title' => 'Book Ready for Review',
            'body' => "{$narratorName} finished and submitted \"{$this->book->title}\".",
            'url' => route('admin.reviews.index'),
            'tag' => "studio-review-{$this->book->id}",
            'icon' => '/icon-192.png',
        ];
    }
}
