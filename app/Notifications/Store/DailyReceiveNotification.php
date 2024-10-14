<?php

namespace App\Notifications\Store;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StoreInventory\ReceiveDataExport;
use App\Services\StoreInventory\StoreService;

class DailyReceiveNotification extends Notification implements ShouldQueue
{
    use Queueable;
    public $data;
    public $input;
    protected $storeService;

    public function __construct($data, $input, StoreService $storeService)
    {
        $this->data = $data;
        $this->input = $input;  // Store Excel data for attachment
        $this->storeService = $storeService;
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
        $excelData = Excel::raw(new ReceiveDataExport($this->input, $this->storeService), \Maatwebsite\Excel\Excel::XLSX);
        $mail = (new MailMessage)
            ->subject($this->data['subject'])
            ->greeting('Dear Sir or Madam')
            ->line($this->data['body']);
        // Attach the Excel file
        $mail->attachData($excelData, 'store-receive.xlsx', [
            'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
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
