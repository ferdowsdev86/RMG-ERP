<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use PDF;

class PoShortCuttingMonitoring extends Mailable
{
    use Queueable, SerializesModels;

    public $excelData;
    public $fileName;
    public $subject;
    public function __construct($excelData,$fileName,$subject)
    {
        $this->excelData = $excelData;
        $this->fileName = $fileName;
        $this->subject = $subject;
    }

    public function build()
    {
        return $this->subject($this->subject)
        ->markdown('emails.po-short-cutting-monitoring')
        ->attachData($this->excelData, $this->fileName, [
            'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
