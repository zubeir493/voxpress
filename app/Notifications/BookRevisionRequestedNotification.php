<?php

namespace App\Notifications;

use App\Models\Book;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BookRevisionRequestedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Book $book,
        public string $reviewNotes
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'kind' => 'revision',
            'book_id' => $this->book->id,
            'book_title' => $this->book->title,
            'review_notes' => $this->reviewNotes,
            'message' => "Revision requested for \"{$this->book->title}\": {$this->reviewNotes}",
            'action_url' => route('narrator.workspace.index'),
        ];
    }
}
