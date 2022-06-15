<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\PDF;

class BookingReport extends Mailable
{
    use Queueable, SerializesModels;

    protected $data;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject($this->data['subject'])->markdown('merch.order_booking.order_booking_mail',['data'=>$this->data])
        ->attach(public_path('/assets/files/order-booking/'.$this->data['folder_name'].'/'.$this->data['filename']), [
            // 'as' => 'sample.pdf',
            'mime' => 'application/pdf',
       ]);
        // ->attachData($pdf->output(),'order_booking.pdf');
    }
}
