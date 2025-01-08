<?php

namespace App\Notifications\Merch;

use App\Exports\Common\DataExport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Maatwebsite\Excel\Facades\Excel;

class NotifyWithEmail extends Notification implements ShouldQueue
{
    use Queueable;
    protected $data;
    public $tries = 3;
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
        if(!empty($this->data['attach_file_path'])){
            $excelData = Excel::raw(new DataExport($this->data['data']), \Maatwebsite\Excel\Excel::XLSX);
        }
        $mail = (new MailMessage)
            ->subject($this->data['subject'])
            ->greeting('Dear Sir or Madam')
            ->line($this->data['body']);
        if(isset($this->data['btn_link']) && $this->data['btn_link'] != null){
            $mail->action('Click Here', $this->data['btn_link']);
        }
        if(!empty($this->data['attach_file_path'])) {
            $mail->attachData($excelData, $this->data['attach_file_path'], [
            'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]);
        }
        $mail->line('NB: This is an automated email from MBM ERP.');
        return $mail;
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
            'title' => $this->data['subject'],
            'url' => $this->data['btn_link']??'https://erp.mbm.group/',
        ];
    }
}
