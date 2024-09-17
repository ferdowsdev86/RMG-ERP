<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use PDF;

class PoShipmentMonitoring extends Mailable
{
    use Queueable, SerializesModels;

    public $pos;
    public function __construct($pos)
    {
        $this->pos = $pos;
    }

    public function build()
    {
        $pdf = PDF::loadView('emails.po-shipment-monitoring-pdf', ['pos'=>$this->pos]);
        return $this->subject('Shipment Date Failed PO List')->markdown('emails.po-shipment-monitoring',['pos'=>$this->pos])
        ->attachData($pdf->output(),'shipment-date-failed-po-list-report-'.(date('d-M-y')).'.pdf');
    }
}
