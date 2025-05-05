<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use PDF;

class NptProcessElectricianHeadMail extends Mailable
{
    use Queueable, SerializesModels;

    public $unitID;
    public $processData;
    public $subject;
    public function __construct($unitID,$processData,$subject)
    {
        $this->unitID = $unitID;
        $this->processData = $processData;
        $this->subject = $subject;
    }

    public function build()
    {
        $pdf = PDF::loadView('emails.npt-process-electrician-haed-mail-pdf', ['process_data'=>$this->processData,'unit_id' => $this->unitID]);
        return $this->subject($this->subject)->markdown('emails.npt-process-electrician-head-mail-body')
        ->attachData($pdf->output(),'npt-process-electrician-not-arrived-'.(date('d-M-y')).'.pdf');
    }
}
