<?php
namespace App\Notifications\StoreInventory;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InvRequisitionApprovalNotification extends Notification implements ShouldQueue
{
    use Queueable;
    private $data;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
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
                    ->subject($this->data['subject'])
                    ->greeting('Dear Sir')
                    ->line($this->data['email_body'])
                    ->action('Click Here', $this->data['btn_link'])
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
            'requisition_no' => $this->data['requisition_no'],
            'notifiable_type' => $this->data['notifiable_type'],
            'title' => $this->data['subject'],
            'url' => $this->data['btn_link'],
        ];
    }
}
