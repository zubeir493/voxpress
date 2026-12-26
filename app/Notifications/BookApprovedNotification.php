<?php

namespace App\Notifications;

use App\Models\Book;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BookApprovedNotification extends Notification
{
    use Queueable;

    public function __construct(public Book $book) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $currency = config('audiobooks.currency', 'ETB');
        $payout = number_format($this->book->total_payout, 2);

        return [
            'kind' => 'approved',
            'book_id' => $this->book->id,
            'book_title' => $this->book->title,
            'message' => "\"{$this->book->title}\" was approved! {$currency} {$payout} has been credited and you can claim your next book.",
            'action_url' => route('narrator.catalog.index'),
        ];
    }
}
