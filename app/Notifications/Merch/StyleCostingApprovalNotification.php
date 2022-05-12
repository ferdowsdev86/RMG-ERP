<?php

namespace App\Notifications\Merch;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StyleCostingApprovalNotification extends Notification implements ShouldQueue
{
    use Queueable;
    private $details;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($details)
    {
        $this->details = $details;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail','database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->line('The introduction to the notification.')
                    ->action('Click Here', $this->details['btn_link'])
                    ->line('Thank you for using our application!');
    }

    // public function toDatabase($notifiable)
    // {
    //     return [
    //         'data' => 'This employee has '.$this->details['description'],
    //         'notify_name' => $this->details['notifiable_type'],
    //         'permission' =>$this->details['permission'],
    //         'stl_id' =>$this->details['subject_id'],
    //     ];
    // }
    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'data' => 'This employee has '.$this->details['description'],
            'notify_name' => $this->details['notifiable_type'],
            'permission' =>$this->details['permission'],
            'stl_id' =>$this->details['subject_id'],
        ];
    }
}
