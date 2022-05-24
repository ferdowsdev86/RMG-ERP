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
       $currentDay = date("24");
       $erp_month = date("m");
       $oracle_month = date("M");
       if($currentDay<=10){
        $starDate = date('Y-m-10', strtotime('-30 days'));
        $endDate = date("Y-m-10");
       }else{
        $starDate = date("Y-m-11");
        $endDate = date('Y-m-9', strtotime('+30 days'));
       }
       
       $monthly_order =DB::table("mr_order_entry as a")
      ->select('b.b_name as buyer', DB::raw("round(SUM(a.order_qty)/1000,2) as order_qty"))
      ->join('mr_buyer as b', 'a.mr_buyer_b_id', '=', 'b.b_id')
      ->whereBetween('a.order_delivery_date',[$starDate, $endDate])
      ->groupBy(DB::raw("a.mr_buyer_b_id"))
      ->get();

      // $monthly_order_oracle =DB::table("mbm_order_fileupload")
      // ->select('BYR as buyer',
      //     DB::raw("round(SUM(ORDER_QTY)/1000,2) as order_qty "))
      //     ->whereBetween('GDD',[$starDate, $endDate])
      // ->groupBy('BYR')
      // ->get();
      
      // return Responce::jasn($arr['monthly_order']);

      // dd($monthly_order);

      // \DB::raw('(CASE 
      //     WHEN a.order_month = "1" THEN "Jan" 
      //     WHEN a.order_month = "2" THEN "Feb" 
      //     WHEN a.order_month = "3" THEN "Mar" 
      //     WHEN a.order_month = "4" THEN "Apr" 
      //     WHEN a.order_month = "5" THEN "May" 
      //     WHEN a.order_month = "6" THEN "Jun" 
      //     WHEN a.order_month = "7" THEN "Jul" 
      //     WHEN a.order_month = "8" THEN "Aug" 
      //     WHEN a.order_month = "9" THEN "Sep" 
      //     WHEN a.order_month = "10" THEN "Oct" 
      //     WHEN a.order_month = "11" THEN "Nov" 
      //     WHEN a.order_month = "12" THEN "Dec" 
      //     ELSE 0 
      //     END) AS order_mon'), 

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


      $arr['monthly_orders'] =DB::table("mr_order_entry as a")
      // ->select('b.b_name as buyer',DB::raw("SUM(a.order_qty) as order_qty ") )
      ->select("a.order_month",
        \DB::raw('(CASE 
            WHEN a.order_month = "1" THEN "Jan" 
            WHEN a.order_month = "2" THEN "Feb" 
            WHEN a.order_month = "3" THEN "Mar" 
            WHEN a.order_month = "4" THEN "Apr" 
            WHEN a.order_month = "5" THEN "May" 
            WHEN a.order_month = "6" THEN "Jun" 
            WHEN a.order_month = "7" THEN "Jul" 
            WHEN a.order_month = "8" THEN "Aug" 
            WHEN a.order_month = "9" THEN "Sep" 
            WHEN a.order_month = "10" THEN "Oct" 
            WHEN a.order_month = "11" THEN "Nov" 
            WHEN a.order_month = "12" THEN "Dec" 
            ELSE 0 
            END) AS order_mon'),
        'order_year','a.unit_id as unit',DB::raw("round(SUM(a.order_qty)/1000,2) as order_qty ") )
      ->where('a.order_year','>=',date('Y'))
      ->where('a.order_month', '>=', date('m'))
      ->groupBy(["a.order_month","a.unit_id"])
      ->get();

      $arr['unitWiseOrder'] = collect($arr['monthly_orders'])->groupBy('unit', true)
      ->map(function($q){
        return collect($q)->pluck('order_qty', 'order_month');
      })
      ->toArray();

      // dd($arr['monthly_orders']); 

      $capicity =DB::table("unit_capicity as a") 
       ->whereIn('unit_id',[1,2,3])
       ->pluck('prod_capacity','unit_id');

       $reservation =DB::table("mr_capacity_reservation as a")
       ->select('hr_unit_id',
        DB::raw("round(res_quantity/1000,2) as res_quantity"),
        DB::raw('CAST(res_month AS INT) AS res_month'))
       ->where('res_year','=',date('Y')) 
       ->where('res_month', '>=', date('m'))
       ->whereIn('hr_unit_id',[1,2,3])
       ->orderBy('res_month', 'asc')
       ->get();


       // ->groupBy('res_month', true);
        // dd($reservation);

       $res = collect($reservation)
          ->groupBy('hr_unit_id', true)->map(function($u){
            return collect($u)->groupBy('res_month', true)
            ->map(function($q){
              return collect($q)->sum('res_quantity');
            });
          })->toArray();

        // $arr['reservation'] = collect($reservation)
        //   ->groupBy('hr_unit_id', true)->map(function($u){
        //     return collect($u)->groupBy('res_month', true)
        //     ->map(function($q){
        //       return collect($q)->sum('res_quantity');
        //     });
        //   })->toArray();

      // dd($res);


      $monthlyOrder = collect($arr['monthly_orders'])
      ->groupBy('unit', true)
      ->map(function($q) use ($capicity, $res){
        return collect($q)->map(function($p) use ($capicity, $res){
          if(isset($capicity[$p->unit])){
            $p->capicity = $capicity[$p->unit];
          }
          $resQty = 0;
          if(isset($res[$p->unit]) && isset($res[$p->unit][$p->order_month])){
            $resQty = $res[$p->unit][$p->order_month]??0;
          }
          $p->reservation = (string)$resQty;
          return $p;
        });
      })
      ->toArray();

      $arr['unitWiseMonth'] = collect($monthlyOrder)->map(function($q){
        return collect($q)->pluck('order_mon');
      })->toArray();

      $arr['unitWiseOrder'] = collect($monthlyOrder)->map(function($q){
        return collect($q)->pluck('order_qty');
      })->toArray();

      $arr['unitWiseCapacity'] = collect($monthlyOrder)->map(function($q){
        return collect($q)->pluck('capicity');
      })->toArray();

      $arr['unitWiseReservation'] = collect($monthlyOrder)->map(function($q){
        return collect($q)->pluck('reservation');
      })->toArray();

       // dd( $arr['unitWiseMonth'],$arr['unitWiseCapacity'],$arr['unitWiseOrder'],$arr['unitWiseReservation']);   

      return view('merch.dashboard.index',$arr);

      /*in dashboard view
      @extends('merch.index', ['tna_notif' => $diff])*/
    }

    // public function barChart()
    // {
       
    //    $monthly_orders =DB::table("mr_order_entry as a")
    //   // ->select('b.b_name as buyer',DB::raw("SUM(a.order_qty) as order_qty ") )
    //   ->select("a.order_month",'order_year','a.unit_id as unit',DB::raw("SUM(a.order_qty) as order_qty ") )
    //   // ->join('mr_buyer as b', 'a.mr_buyer_b_id', '=', 'b.b_id')
    //   // ->orderBy("created_at")
    //   ->where('a.order_year','=',date('Y'))
    //   ->groupBy(DB::raw("a.order_month","order_year","a.unit_id"))
    //   ->get();

    //    $monthly_capicity =DB::table("unit_capicity as a") 
    //    ->whereIn('unit_id',[1,2,3])
    //    ->get();

    //   // return Responce::jasn($arr['monthly_order']);

    //   // dd($monthly_order);

    //   // $chartData="";
    //   // foreach ($monthly_order as $list ){
    //   //     $chartData.="['".$list->buyer."', ".$list->order_qty."],";
    //   // }
     
    //   // $arr['chartData']=rtrim($chartData,",");
      
    //   return view('merch.dashboard.index',compact('monthly_orders','monthly_capicity'));

      
    // }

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
