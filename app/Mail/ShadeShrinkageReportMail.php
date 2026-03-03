<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ShadeShrinkageReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $excelData;
    public $fileName;
    public $subject;
    public $data;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($excelData, $fileName, $subject, $data)
    {
        $this->excelData = $excelData;
        $this->fileName = $fileName;
        $this->subject = $subject;
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $styles = $this->data['inspection_data']->pluck('stl_no')->unique()->sort()->implode(', ');
        $seasons = $this->data['inspection_data']->pluck('se_name')->unique()->sort()->implode(', ');
        $rollCount = $this->data['inspection_data']->count();

        $data = $this->data;
        
        return $this->subject($this->subject)
                    ->markdown('emails.shade-shrinkage-report', compact('data', 'styles', 'seasons', 'rollCount'))
                    ->attachData($this->excelData, $this->fileName, [
                        'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheel',
                    ]);
    }
}
