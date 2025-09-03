<?php

namespace App\Notifications\Commercial;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PiReturn extends Notification implements ShouldQueue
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
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $subject = 'Commercial Return this below PI';
        if(isset($this->details['subject']) && $this->details['subject'] != '') {
            $subject = $this->details['subject'];
        }
        
        return (new MailMessage)
                    ->subject($subject)
                    ->greeting('Dear Sir')
                    ->line($this->details['title'].'. Please kindly click the below button to complete the process.')
                    ->action('Click Here', $this->details['url'])
                    ->line('NB: This is an automated email from MBM ERP.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'url' => $this->details['url'],
            'title' => $this->details['title'],
        ];
    }
}
