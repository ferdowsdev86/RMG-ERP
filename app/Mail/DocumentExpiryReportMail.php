<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use PDF;
class DocumentExpiryReportMail extends Mailable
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
        $pdf = PDF::loadView('compliance.report.document-expiry-report-pdf', compact('report_data'));
        return $this->subject('Document Expiry Report')->markdown('emails.document-expiry-report')
        ->attachData($pdf->output(),'document-expiry-report.pdf');
    }
}
