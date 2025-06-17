<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class PaymentStatementDueDateAlert implements FromView
{
    public $details;
    public function __construct($details){
        $this->details = $details;
    }

    public function view(): View
    {
        return view('commercial.export.payment-statement-due-date-alert',  [
            'details' => $this->details
        ]);
    }
}
