<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

if(!function_exists('ship_mode')){
    function ship_mode()
    {
       return ['Road','Sea','Air'];

    }
}

