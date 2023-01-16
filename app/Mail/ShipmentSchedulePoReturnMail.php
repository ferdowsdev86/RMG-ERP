<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ShipmentSchedulePoReturnMail extends Mailable
{
    use Queueable, SerializesModels;
    protected $data;
    protected $comment;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data['po_list'];
        $this->comment = $data['comment'];
       
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Commercial Return PO List')
        ->markdown('mail.po.returnToMerch', ['data'=>$this->data,'comment'=>$this->comment]);
    }
}