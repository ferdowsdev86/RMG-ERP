<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use PDF;

class RollLaysheetMonitoring extends Mailable
{
    use Queueable, SerializesModels;

    public $rolls;
    public function __construct($rolls)
    {
        $this->rolls = $rolls;
    }

    public function build()
    {
        ini_set('pcre.backtrack_limit', '2000000');
        // $html = view('emails.roll-laysheet-monitoring-pdf', ['rolls' => $this->rolls])->render();
        // $htmlChunks = str_split($html, 100000); // Split HTML into 100k character chunks
        // $pdf = PDF::loadHTML('');
        // foreach ($htmlChunks as $chunk) {
        //     $pdf->WriteHTML($chunk);
        // }
        // return $this->subject('Roll Laysheet Not Complete')
        //     ->markdown('emails.roll-laysheet-monitoring', ['rolls' => $this->rolls])
        //     ->attachData($pdf->output(), 'roll-laysheet-not-complete-report-' . date('d-M-y') . '.pdf');

        $pdf = PDF::loadView('emails.roll-laysheet-monitoring-pdf', ['rolls'=>$this->rolls]);
        return $this->subject('Roll Laysheet Not Complete')->markdown('emails.roll-laysheet-monitoring',['rolls'=>$this->rolls])
        ->attachData($pdf->output(),'roll-laysheet-not-complete-report-'.(date('d-M-y')).'.pdf');
    }
}
