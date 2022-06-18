<?php

namespace App\Notifications\Merch;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderUnitApprovalNotification extends Notification implements ShouldQueue
{
    use Queueable;
    private $details;
    public $tries = 3;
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
        return ['mail'];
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
                    ->subject('Buyer '.$this->details['buyer'].' Order Unit Change Approval Notification - '.$this->details['order_code'])
                    ->greeting('Dear Sir')
                    ->line('This is to inform you that Order No. <b>"'.$this->details['order_code'].'"</b> of the buyer <b>'.$this->details['buyer'].'</b> requested to change the unit from <b>'.$this->details['from_unit'].'</b> to <b>'.$this->details['to_unit'].'</b>. Please kindly click the below button to complete the approval process.')
                    ->action('Click Here', $this->details['btn_link'])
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
            //
        ];
    }
}
