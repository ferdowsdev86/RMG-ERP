<?php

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

if(!function_exists('store__sub_category_by_id')){
    function store__sub_category_by_id()
    {
       return  Cache::remember('store__sub_category_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mbm_store.setup_sub_categories')->get()->keyBy('id')->toArray();
        });      
    }
}

if(!function_exists('store__item_by_id')){
    function store__item_by_id()
    {
       return  Cache::remember('store__item_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mbm_store.setup_items')->get()->keyBy('id')->toArray();
        });      
    }
}
