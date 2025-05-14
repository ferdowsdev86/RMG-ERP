<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class PaymentDueDateAlert implements FromView
{
    public $details;
    public function __construct($details){
        $this->details = $details;
    }

    public function view(): View
    {
        return view('commercial.import.payment-due-date-alert',  [
            'details' => $this->details
        ]);
    }
}
