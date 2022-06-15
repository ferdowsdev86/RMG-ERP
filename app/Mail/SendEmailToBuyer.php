<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\PDF;

class SendEmailToBuyer extends Mailable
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

        return $this->subject($this->data['subject'])->markdown('emails.buyer-mail',['data'=>$this->data])
        ->attach(public_path('/assets/files/sales-contract-report/'.$this->data['folder_name'].'/'.$this->data['filename']), [

            // 'as' => 'sample.pdf',

            'mime' => 'application/pdf',

       ]);
    }
}
