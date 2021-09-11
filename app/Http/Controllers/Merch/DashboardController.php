<?php

namespace App\Http\Controllers\Merch;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\OrderTNA;
use App\Models\Merch\OrderTNAction;
use App\Http\Controllers\Merch\Carbon;
use DB, ACL;


class DashboardController extends Controller
{


    
    /* public function __construct() {

       $variable2 = "I am Data 2";


       View::share ( 'variable1', $this->variable1 );
       View::share ( 'variable2', $variable2 );
       View::share ( 'variable3', 'I am Data 3' );
       View::share ( 'variable4', ['name'=>'Franky','address'=>'Mars'] );
    }*/  

    public function index()
    {
       // $permitted_associate = auth()->user()->permitted_associate()->toArray();
       // $permitted_asid      = auth()->user()->permitted_asid()->toArray();
       $monthly_order =DB::table("mr_order_entry as a")
      ->select('b.b_name as buyer',DB::raw("SUM(a.order_qty) as order_qty ") )
      ->join('mr_buyer as b', 'a.mr_buyer_b_id', '=', 'b.b_id')
      // ->orderBy("created_at")
      ->groupBy(DB::raw("a.mr_buyer_b_id"))
      ->get();

      // return Responce::jasn($arr['monthly_order']);

      // dd($monthly_order);

      $chartData="";
      foreach ($monthly_order as $list ){
          $chartData.="['".$list->buyer."', ".$list->order_qty."],";
      }
     
      $arr['chartData']=rtrim($chartData,",");
      // $chartData=rtrim($chartData,",");
      //  dd($chartData);
        // echo $arr['chartData'];

       // DB::select(DB::row ("select sum(a.order_qty) order_quantity, b.b_name from mr_order_entry  a,mr_buyer b 
       //                                      where a.mr_buyer_b_id =b.b_id
       //                                      group by a.mr_buyer_b_id"));
       // dd($monthly_order);
       // DB::table('mr_capacity_reservation')->count(DB::raw('DISTINCT id'));
       // $this->salary_data($permitted_associate);
      //return view('merch.dashboard',compact('diff'));
      // return view('merch.dashboard.index')->with('',jason_code($arr));
      return view('merch.dashboard.index',$arr);

      /*in dashboard view
      @extends('merch.index', ['tna_notif' => $diff])*/
    }

    // public function salary_data($per_id)
    // {
    //     $data = cache_monthly_salary();
    //     $salary_data = [];

        // $now = Carbon::now();
        // retrive last 5 month salary from cache
        // for ($i=0; $i < 5 ; $i++) {
        //     $key = $now->format('Y-m');
        //     if(isset($data[$key])){
        //         $emp = $data[$key];
        //         $salary = collect($emp)->keyBy('as_id')->toArray();
        //         $salary = array_intersect_key($salary,array_flip($per_id));
        //         $collection = collect($salary);
        //         $salary_data['salary'][$key] = round($collection->sum('salary_payable')/100000);
        //         $salary_data['ot'][$key] = round($collection->sum('ot')/100000);
        //         $salary_data['category'][$key] = date('M',strtotime($key));
        //     }
        
        //     $now = $now->subMonth();
        // }

        // // $salary_data['salary'] = array_reverse($salary_data['salary']);
        // $salary_data['ot'] = array_reverse($salary_data['ot']);
        // $salary_data['category'] = array_reverse($salary_data['category']);

        // return $salary_data;
    // }
}
