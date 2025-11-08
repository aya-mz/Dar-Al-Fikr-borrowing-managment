<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BorBook extends Notification
{
    use Queueable;
    private $book;
    private $date;

    /**
     * Create a new notification instance.
     */
    public function __construct($book,$date)
    {
        $this->book=$book;
        $this->date=$date;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database','mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->line('You Borrowing New Book:')
                    ->lineIf($this->book!=null,"Book Name: {$this->book}")
                    ->lineIf($this->date!=null,"date Borrowing: {$this->date}")
                    ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message'=>'You Borrowing New Book:',
            'book Name: '=>$this->book,
            'date Borrowing: '=>$this->date
        ];
    }
}
