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
                    ->subject('Buyer '.$this->details['buyer'].' Style Costing Approval Notification - '.$this->details['style_no'])
                    ->greeting('Dear Sir')
                    ->line('This is to inform you that buyer <b>'.$this->details['buyer'].'</b> new style costing <b>"'.$this->details['style_no'].'"</b> is pending for approval process. Please kindly click the below button to complete the approval process.')
                    ->action('Click Here', $this->details['btn_link'])
                    ->line('NB: This is an automated email from MBM erp.');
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
