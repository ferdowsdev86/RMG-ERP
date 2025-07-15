<?php

use App\Models\Store\Setup\Rack;
use App\Models\Store\Setup\Machine;
use App\Models\Store\Setup\ItemAlternative;
use App\Models\Store\Setup\Supplier;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

if(!function_exists('store_category_by_id')){
    function store_category_by_id()
    {
       return  Cache::remember('store_category_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mbm_store.setup_categories')->get()->keyBy('id')->toArray();
        });      
    }
}

if(!function_exists('store_sub_category_by_id')){
    function store_sub_category_by_id()
    {
       return  Cache::remember('store_sub_category_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mbm_store.setup_sub_categories')->get()->keyBy('id')->toArray();
        });      
    }
}

if(!function_exists('store_item_by_id')){
    function store_item_by_id()
    {
       return  Cache::remember('store_item_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mbm_store.setup_items')->get()->keyBy('id')->toArray();
        });      
    }
}

if(!function_exists('store_supplier_by_id')){
    function store_supplier_by_id()
    {
       return  Cache::remember('store_supplier_by_id', Carbon::now()->addHour(12), function () {
            return Supplier::get()->keyBy('id')->toArray();
        });      
    }
}

if(!function_exists('store_rack_by_id')){
    function store_rack_by_id()
    {
       return  Cache::remember('store_rack_by_id', Carbon::now()->addHour(12), function () {
            return Rack::get()->keyBy('id')->toArray();
        });      
    }
}

if(!function_exists('store_machine_by_id')){
    function store_machine_by_id()
    {
       return  Cache::remember('store_machine_by_id', Carbon::now()->addHour(12), function () {
            return Machine::get()->keyBy('id')->toArray();
        });      
    }
}

if(!function_exists('store_item_alternative_by_id')){
    function store_item_alternative_by_id()
    {
       return  Cache::remember('store_item_alternative_by_id', Carbon::now()->addHour(12), function () {
            return ItemAlternative::get()->keyBy('id')->toArray();
        });      
    }
}

if(!function_exists('store_company_by_id')){
    function store_company_by_id()
    {
       return  Cache::remember('store_company_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mbm_store.company')->get()->keyBy('id')->toArray();
        });      
    }
}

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

if(!function_exists('requisition_category_by_type')){
    function requisition_category_by_type($type) {
        if ($type == 5) {
            $requisition_category = 'Sample';
        }
        else if($type == 4){
            $requisition_category = 'FTL';
        }else if($type == 3){
            $requisition_category = 'Size Side';
        }else if($type == 1){
            $requisition_category = 'Initial';
        }else{
            $requisition_category = 'Bulk';
        } 
        return $requisition_category;
    }
}