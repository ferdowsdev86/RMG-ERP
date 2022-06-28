<?php

use App\Models\Store\Setup\Rack;
use App\Models\Store\Setup\Machine;
use App\Models\Store\Setup\ItemAlternative;
use App\Models\Store\Setup\Supplier;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


if(!function_exists('compliance_category_by_id')){
    function compliance_category_by_id()
    {
 return DB::table('compliance_category_models')->get()->keyBy('id')->toArray();
          
     }
}


if(!function_exists('compliance_sub_category_by_id')){
    function compliance_sub_category_by_id()
    {
 return DB::table('compliance_sub_category_models')->get()->keyBy('id')->toArray();       
     }
}
