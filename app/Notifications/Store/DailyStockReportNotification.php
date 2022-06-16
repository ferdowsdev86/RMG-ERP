<?php

namespace App\Notifications\Store;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DailyStockReportNotification extends Notification implements ShouldQueue
{
    use Queueable;
    protected $data;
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
        ->subject('Stock Report - '.date('d-m-Y'))
        ->greeting('Dear Sir')
        ->line('This is to inform you that today\'s stock report file is attached.')
        ->line('NB: This is an automated email from MBM ERP.')
        ->attach(public_path('/assets/files/stock-report/'.$this->data['folder_name'].'/'.$this->data['filename']), [
            'as' => $this->data['filename'],
            'mime' => 'text/pdf',
        ]);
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
