<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use PDF;

class MarinePolicyMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;
    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        $pdf = PDF::loadView('emails.marine-policy-mail-pdf', ['data'=>$this->data]);
        return $this->subject('Policy Information Sheet')->markdown('emails.marine-policy-mail-body')
        ->attachData($pdf->output(),'Policy-informataion-Sheet.pdf');
    }
}
