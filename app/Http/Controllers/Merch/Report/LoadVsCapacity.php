<?php

namespace App\Http\Controllers\Merch\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class LoadVsCapacity extends Controller
{

	public function capacityLoad(Request $request){

    $getResvation=DB::table('mr_capacity_reservation as a')
                   ->select('c.hr_unit_short_name','b.b_name','d.prd_type_name','a.res_month','a.res_year',
                   DB::raw('concat(a.res_year,a.res_month) as month_yr'), 'a.res_quantity','a.res_sah','a.res_sewing_smv')
                   ->join('mr_buyer as b','a.b_id','=','b.b_id')
                   ->join('hr_unit as c','a.hr_unit_id','=','c.hr_unit_id')
                   ->join('mr_product_type as d','a.prd_type_id','=','d.prd_type_id')
                   // ->where('a.res_month','08')
                   ->where('a.res_year','=',$request->year)
                   ->where('c.hr_unit_short_name','=',$request->unit)
				   ->get(); 



    $buyers = collect($getResvation)->pluck('b_name')->unique();
     // dd($buyers); 

    $getOrder=DB::table('mr_order_entry as a')
                 ->select('c.hr_unit_short_name','b.b_name','d.prd_type_name','a.order_month','a.order_year',
                   DB::raw('concat(a.order_year,a.order_month) as month_yr'),  'a.order_qty')
                   // DB::raw('concat(a.order_year,a.order_month) as month_yr'), 'a.order_qty')
                   ->join('mr_style as x','a.mr_style_stl_id','=','x.stl_id')
                   ->join('mr_buyer as b','a.mr_buyer_b_id','=','b.b_id')
                   ->join('hr_unit as c','a.unit_id','=','c.hr_unit_id')
                   ->join('mr_product_type as d','x.prd_type_id','=','d.prd_type_id')
                   // ->where('a.res_month','08')
                   ->where('a.order_year','=',$request->year)
                   ->where('c.hr_unit_short_name','=',$request->unit)
				   ->get(); 


	$order = collect($getOrder)->groupBy('month_yr', true)
	         ->map(function($q){
					return $q->groupBy('b_name', true)
			->map(function($x){
					return $x->groupBy('prd_type_name', true)	
						->map(function($buyer){
							return (object)[
								'order_qty' => round(collect($buyer)->sum('order_qty')/1000,2)
							];
						});
					});
				});		   

				   // dd($order);   

	//rganise data
	$data = collect($getResvation)->groupBy('month_yr', true)
				->map(function($q){
					return $q->groupBy('b_name', true)
						->map(function($buyer){
							return (object)[
								'total_res_qty' => round(collect($buyer)->sum('res_quantity')/1000,2),
								'res_sah' => collect($buyer)->sum('res_sah')
							];
						});
				});
	// dd($data);
	$totalRes = collect($getResvation)->groupBy('month_yr', true)
				->map(function($q){
					return (object)[
						// 'month' => $q->month_yr,
						'totalQty' => round(collect($q)->sum('res_quantity')/1000,2)
					];
				});
	$totalOrder = collect($getOrder)->groupBy('month_yr', true)
				->map(function($q){
					return (object)[
						// 'month' => $q->month_yr,
						'totalOrderQty' => round(collect($q)->sum('order_qty')/1000,2)
					];
				});			


				  // dd($request->all());


			// if ($request->get('pdf') == true) {     
   //          $pdf = PDF::loadView('merch.report.loadvscapacity_pdf', [
   //              'buyers'=> $buyers,
   //              'data'  => $data,
   //              'order' => $order,
   //              'order' => $totalRes,
   //              'order' => $totalOrder
   //          ]);
   //            return $pdf->download('loadvscapacity_Report_'.date('d_F_Y').'.pdf'); 
   //      } 
           


    return view('merch.report.loadvscapacity',compact('buyers','data','order','totalRes','totalOrder'));

	}
	
}
