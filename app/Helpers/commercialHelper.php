<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

if(!function_exists('ship_mode')){
    function ship_mode()
    {
       return ['Road','Sea','Air'];

    }
}

if(!function_exists('currency_mode')){
    function currency_mode()
    {
       return ['USD'=>'$ USD', 'EUR'=>'€ EUR','GBP'=>'£ GBP','Tk'=>'৳ Tk'];

    }
}

if(!function_exists('document_type')){
    function document_type()
    {
       return ['Email', 'Original', 'Phone', 'Others', 'Shipment Advice', 'Non-negotiable Partial'];

    }
}
