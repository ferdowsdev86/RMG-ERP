<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ImportPaymentDueDateAlert extends Mailable{
    use Queueable, SerializesModels;

    public $details;
    public $filename;
    public $subject;
    public function __construct($details, $filename, $subject){
        $this->details = $details;
        $this->filename = $filename;
        $this->subject = $subject;
    }    
    
    public function build(){
        return $this->subject($this->subject)
        ->markdown('emails.import-payment-due-date-alert')
        ->attachData($this->details, $this->filename, [
            'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
