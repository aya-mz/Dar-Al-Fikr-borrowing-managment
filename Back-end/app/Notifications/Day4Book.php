<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class Day4Book extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    private $book;
    private $date;
    private $user;

    public function __construct($book,$date,$user)
    {
        $this->book=$book;
        $this->date=$date;
        $this->user=$user;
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

    // /**
    //  * Get the mail representation of the notification.
    //  */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->line('Remmber This Book have one day left for returning..')
                    ->lineIf($this->book!=null,"Book Name: {$this->book}")
                    ->lineIf($this->date!=null,"date Borrowing: {$this->date}")
                    ->lineIf($this->user!=null,"user_id:{$this->user}")
                    ->line('Thank you for using our application!');
    }

    // /**
    //  * Get the array representation of the notification.
    //  *
    //  * @return array<string, mixed>
    //  */
    public function toArray(object $notifiable): array
    {
        return [
            'message'=>'Remmber This Book have one day left for returning..',
            'bookName'=>$this->book,
            'borrowing_date'=>$this->date,
            'user_id' => $this->user,
        ];
    }
}
