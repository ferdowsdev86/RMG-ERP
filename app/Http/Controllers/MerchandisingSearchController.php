<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\Artisan;
use DB;

class MerchandisingSearchController extends Controller
{
    public function search(Request $request)
    {
        $input = $request->all();
        $inputExp = explode('-', $input['search']);
        $input['search'] = $inputExp[0];
        $getEmployee = Employee::getSearchKeyWise($input['search']);
        return view('common.search_result', compact('getEmployee'));
    }
    
    public function suggestion(Request $request)
    {
        
        $keyword = $request->keyword;

        // $employees = DB::table('hr_as_basic_info')
        // ->select('as_name', 'associate_id', 'as_pic', 'as_gender','as_status')
        // ->where(function ($q) use ($keyword) {
        //     $q->where('associate_id', 'LIKE', '%'. $keyword .'%');
        //     $q->orWhere('as_name', 'LIKE', '%'. $keyword . '%');
        //     $q->orWhere('as_oracle_code', 'LIKE', '%'. $keyword . '%');
        // })
        // ->whereIn('as_unit_id', auth()->user()->unit_permissions())
        // ->where('as_status', 1)
        // ->limit(5)
        // ->get();

        $styles = DB::table('mr_style')
        ->select('stl_no','stl_id', 'mr_buyer_b_id','stl_img_link')
        ->where(function ($q) use ($keyword) {
            $q->where('stl_no', 'LIKE', '%'. $keyword .'%');
            
        })
        ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
        ->limit(2)
        ->get();
        $buyerList = buyer_by_id();
        $buyerList = collect($buyerList)->pluck('b_shortname', 'b_id');

        $orders = DB::table('mr_order_entry as a')
        ->select('a.order_id', 'a.order_code','a.mr_buyer_b_id','b.stl_no')
        ->join('mr_style as b','a.mr_style_stl_id','b.stl_id')
        ->where(function ($q) use ($keyword) {
            $q->where('order_code', 'LIKE', '%'. $keyword .'%');
            
        })
        ->whereIn('a.mr_buyer_b_id', auth()->user()->buyer_permissions())
        ->limit(2)
        ->get();

        
        $purchaseOrders = DB::table('mr_purchase_order as po')
        ->select('po.po_id', 'po.po_no','f.order_code','f.mr_buyer_b_id')
        ->join('mr_order_entry as f','po.mr_order_entry_order_id','f.order_id')
        ->where(function ($q) use ($keyword) {
            $q->where('po_no', 'LIKE', '%'. $keyword .'%');
            
        })
        ->whereIn('f.mr_buyer_b_id', auth()->user()->buyer_permissions())
        ->limit(2)
        ->get();


        return view('common.merch_search_suggestion', compact('styles','orders','purchaseOrders','keyword','buyerList'))->render();
       
    }

    public function reset(Request $request)
    {
        
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('view:clear');
        cache_daily_operation();
        
        return redirect()->back();
    }
}
