<?php

namespace App\Mail;

use PDF;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendFundPositionreportMail extends Mailable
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
        $report_data = $this->data['report_data'];
        $pdf = PDF::loadView('commercial.reports.fund-position-details-pdf', compact('report_data'));
        return $this->subject('Fund Position Details Report')->markdown('emails.fund-position-report')
        ->attachData($pdf->output(),'fund-position-details.pdf');
    }
}
