<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class Day4Card extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    private $user_id;
    private $card_id;
    private $end_date;
    public function __construct($user_id,$card_id,$end_date)
    {
        $this->user_id=$user_id;
        $this->card_id=$card_id;
        $this->end_date=$end_date;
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
                    ->line('Remmber Your card have one day left to be UnActive....')
                    ->lineIf($this->card_id!=null,"Card id: {$this->card_id}")
                    ->lineIf($this->end_date!=null,"end date: {$this->end_date}")
                    ->lineIf($this->user_id!=null,"user id: {$this->user_id}")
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
            'message'=>'Remmber Your card have one day left to be UnActive....',
            'user id'=>$this->user_id,
            'card id'=>$this->card_id,
            'end date'=>$this->end_date
        ];
    }
}
