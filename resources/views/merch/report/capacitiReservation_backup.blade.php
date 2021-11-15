<?php

namespace App\Http\Controllers\Merch\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PDF;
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

	 	$unit=DB::table('hr_unit')->where('hr_unit_short_name','=',$request->unit)->first();	   
        


    	$buyers = collect($getResvation)->pluck('b_name')->unique();
     // dd($buyers); 

    	$getOrder=DB::table('mr_order_entry as a')
                 ->select('c.hr_unit_short_name','b.b_name','d.prd_type_name','a.order_month','a.order_year',
                   DB::raw('concat(a.order_year,a.order_month) as month_yr'),  'a.order_qty')
                 ->selectRaw('CAST(x.stl_smv AS int) AS stl_smv')
                   // ,  DB::raw('CAST(x.stl_smv AS int ) as stl_smv' ))
                   // DB::raw('concat(a.order_year,a.order_month) as month_yr'), 'a.order_qty')
                   ->join('mr_style as x','a.mr_style_stl_id','=','x.stl_id')
                   ->join('mr_buyer as b','a.mr_buyer_b_id','=','b.b_id')
                   ->join('hr_unit as c','a.unit_id','=','c.hr_unit_id')
                   ->join('mr_product_type as d','x.prd_type_id','=','d.prd_type_id')
                   // ->where('a.res_month','08')
                   ->where('a.order_year','=',$request->year)
                   ->where('c.hr_unit_short_name','=',$request->unit)
				   ->get(); 


        // dd($getOrder) ; 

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
								'res_sah' => round(collect($buyer)->sum('res_sah')/1000,2)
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
					$totalOrderSmv = $q->sum(function ($s) {
                        return ($s->order_qty * $s->stl_smv)/1000;
                    });
					return (object)[
						// 'month' => $q->month_yr,
						'totalOrderQty' => round(collect($q)->sum('order_qty')/1000,2),
						'totalOrderSah' => round($totalOrderSmv,2)
					];
				});			


				  // dd($request->all());
			// dd($totalOrder);
			
			if ($request->get('pdf') == true) { 
				$pdf = PDF::loadView('merch.report.loadvscapacity_pdf',compact('buyers','data','order','totalRes','totalOrder','unit'));
	            return $pdf->download('pdfview.pdf'); 
	        } 
           


    return view('merch.report.loadvscapacity',compact('buyers','data','order','totalRes','totalOrder','unit'));

	}

	public function orderDetailsReport(Request $request){
          // dd($request->all());
		$input= $request->all();

		$monthlyOrder=DB::table('mr_order_entry as a')
		->select('a.order_code','a.order_qty','a.order_delivery_date','b.se_name','c.stl_no', 'c.stl_smv',DB::raw('0 as styleCM '),
			'a.pcd','a.order_year',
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
            END) AS order_mon'),'d.b_name','a.order_id','c.stl_id',
	    DB::raw('round((a.order_qty*c.stl_smv)/60) as sah'))
		->join('mr_season as b','a.mr_season_se_id','=','b.se_id')
		->join('mr_style as c','a.mr_style_stl_id','=','c.stl_id')
		->join('mr_buyer as d','a.mr_buyer_b_id','=','d.b_id')
		->join('hr_unit as e','a.unit_id','=','e.hr_unit_id')
		->when($request->month != null, function($q) use($request){
                $q->where('a.order_month',$request->month);
            })
		->when($request->buyer_id != null, function($q) use($request){
                $q->where('a.mr_buyer_b_id',$request->buyer_id);
            })
		->when($request->style_id != null, function($q) use($request){
                $q->where('a.mr_style_stl_id',$request->style_id);
            })
		->where('a.order_year','=',$request->year)
		->where('e.hr_unit_short_name','=',$request->unit)
		->get();

		// ,'a.order_id','c.stl_id'

		  // dd($request->all(),$monthlyOrder);

		$MonthlyOracleOrders=DB::table('mbm_orders as a')
         ->select('a.company','a.mbm_order as order_code','a.qty as order_qty','a.gdd as order_delivery_date','a.ssn as se_name','a.br1 as stl_no','a.smv as stl_smv','a.pcd','a.yr as order_year','a.mon as order_mon','a.byr as b_name','a.cm as styleCM',
         DB::raw('null as order_id'),DB::raw('null as stl_id'),
         DB::raw('round((a.qty*a.smv)/60) as sah'))
         ->join('mr_buyer as b','a.mbm_byrID','=','b.b_id')
         ->when(substr(date("F", mktime(0, 0, 0, $request->month??date('m'), 10)),0,3) != null, function($q) use($request){
                $q->where('a.mon',substr(date("F", mktime(0, 0, 0, $request->month??date('m'), 10)),0,3));
            })
         ->when($request->buyer_id != null, function($q) use($request){
                $q->where('a.mbm_byrID',$request->buyer_id);
            })
		->where('a.yr','=',substr($request->year,2,2))
		->where('a.company','=',$request->unit)
		 ->get();

		 // dd($MonthlyOracleOrders);

		 // ,'a.gdes as description','a.fno','a.fob','a.erp_id'
    // dd($request->all(),$MonthlyOracleOrders);

	$monthlyOrder = array_merge($monthlyOrder->toArray(), $MonthlyOracleOrders->toArray());

	// dd($monthlyOrder);

		$orderStlId = collect($monthlyOrder)->pluck('stl_id','order_id')->toArray();

		// dd(array_column($orderStlId, column_key));

		$styleFob=DB::table('mr_stl_bom_other_costing')->select('mr_style_stl_id','cm as styleCM','agent_fob as styleFob')
		->whereIn('mr_style_stl_id',array_values($orderStlId))->get()->keyBy('mr_style_stl_id');

		// dd($styleFob);

		$orderFob=DB::table('mr_order_bom_other_costing')->select('mr_style_stl_id','cm as orderCM','agent_fob as orderFob')
		->whereIn('mr_order_entry_order_id',array_keys($orderStlId))->get()->keyBy('mr_style_stl_id');

		$washCost=DB::table('mr_style_operation_n_cost')
		->select('mr_style_stl_id','opr_type','mr_operation_opr_id','unit_price')
		->whereIn('mr_style_stl_id',array_values($orderStlId))
		->where('mr_operation_opr_id',9)
		->get()->keyBy('mr_style_stl_id');

  // dd($washCost);

		// select mr_style_stl_id,opr_type,mr_operation_opr_id,unit_price  from mr_style_operation_n_cost where mr_style_stl_id=35 and mr_operation_opr_id=9

		 // dd($monthlyOrder);

		$monthlyOrder = collect($monthlyOrder)->map(function($q) use ($styleFob, $orderFob,$washCost){
			$q->styleCM =  $q->styleCM != null?$q->styleCM:($styleFob[$q->stl_id]->styleCM??0);
			$q->styleFob = $styleFob[$q->stl_id]->styleFob??0;
			$q->orderCM = $orderFob[$q->stl_id]->orderCM??0;
			$q->orderFob = $orderFob[$q->stl_id]->orderFob??0;
			$q->stylewashcm = $washCost[$q->stl_id]->unit_price??0;
			return $q;
		});

		// $monthlyOrder = collect($monthlyOrder)->map(function($q) use ($styleFob, $orderFob,$washCost){
		// 	$q->CM = $styleFob[$q->stl_id]->styleCM??0;
		// 	return $q;
		// });

		 // dd($monthlyOrder);
		

    $Ordermap = collect($monthlyOrder)->groupBy('order_year', true)
				->map(function($q){
					return (object)[
						// 'month' => $q->month_yr,
						'totalOrderQty' => collect($q)->sum('order_qty')
					];
				});	

				
 

	$totalOrder=collect($Ordermap)->pluck('totalOrderQty')->first();

		$unit=DB::table('hr_unit')->where('hr_unit_short_name','=',$request->unit)->first();

		$buyer=DB::table('mr_buyer')->pluck('b_name','b_id');
		$style=DB::table('mr_style')->pluck('stl_no','stl_id');

		// dd($style);

		return view('merch.report.orderDetails',compact('monthlyOrder','unit','totalOrder','styleFob','orderFob','buyer','style', 'input'));
	}

	/// style 

	public function styleDetailsReport(Request $request){
		$monthlyOrder=DB::table('mr_style as a')
		->select('a.stl_no','a.stl_year','b.se_name','d.b_name','a.gender','f.prd_type_name','g.br_name','h.gmt_name','a.stl_smv')
		->join('mr_season as b','a.mr_season_se_id','=','b.se_id')
		->join('mr_buyer as d','a.mr_buyer_b_id','=','d.b_id')
		// ->join('hr_unit as e','a.unit_id','=','e.hr_unit_id')
		->join('mr_product_type as f','a.prd_type_id','=','f.prd_type_id')
		->join('mr_brand as g','a.mr_buyer_b_id','=','g.br_id')
		->join('mr_garment_type as h','a.gmt_id','=','h.gmt_id')
		// ->where('a.order_year','=',$request->year)
		// ->where('e.hr_unit_short_name','=',$request->unit)
		->where('stl_status','=',0)
		->get();


		$unit=DB::table('hr_unit')->where('hr_unit_short_name','=',$request->unit)->first();
		$buyer=DB::table('mr_buyer')->pluck('b_name','b_id');
		$style=DB::table('mr_style')->pluck('stl_no','stl_id');


		// if ($request->get('pdf') == true) { 
		// 		$pdf = PDF::loadView('merch.report.orderDetails_pdf',compact('monthlyOrder','unit'));
	 //            return $pdf->download('pdfview.pdf'); 
	 //        } 
		// dd($monthlyOrder);
		return view('merch/report/styleDetail',compact('monthlyOrder','unit','buyer','style'));
	}

	public function orderPoDetailsReport(Request $request)
	{
		// dd($request->all());

		$input= $request->all();

		$monthlyOrder=DB::table('mr_order_entry as a')
		->select('e.hr_unit_short_name as company','a.order_code','a.order_qty','a.order_delivery_date','b.se_name','c.stl_no', 'c.stl_smv',DB::raw('0 as styleCM '),
			'a.pcd','a.order_year',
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
            END) AS order_mon'),'d.b_name','a.order_id','c.stl_id',
	    DB::raw('round((a.order_qty*c.stl_smv)/60) as sah'))
		->join('mr_season as b','a.mr_season_se_id','=','b.se_id')
		->join('mr_style as c','a.mr_style_stl_id','=','c.stl_id')
		->join('mr_buyer as d','a.mr_buyer_b_id','=','d.b_id')
		->join('hr_unit as e','a.unit_id','=','e.hr_unit_id')
		->when($request->month != null, function($q) use($request){
                $q->where('a.order_month',$request->month);
            })
		->when($request->buyer_id != null, function($q) use($request){
                $q->where('a.mr_buyer_b_id',$request->buyer_id);
            })
		->when($request->style_id != null, function($q) use($request){
                $q->where('a.mr_style_stl_id',$request->style_id);
            })
		->where('a.order_year','=',$request->year)
		->where('e.hr_unit_short_name','=',$request->unit)
		->get();

		// ,'a.order_id','c.stl_id'

		  // dd($request->all(),$monthlyOrder);

		$MonthlyOracleOrders=DB::table('mbm_orders as a')
         ->select('a.company','a.mbm_order as order_code','a.qty as order_qty','a.gdd as order_delivery_date','a.ssn as se_name','a.br1 as stl_no','a.smv as stl_smv','a.pcd','a.yr as order_year','a.mon as order_mon','a.byr as b_name','a.cm as styleCM',
         DB::raw('null as order_id'),DB::raw('null as stl_id'),
         DB::raw('round((a.qty*a.smv)/60) as sah'))
         ->join('mr_buyer as b','a.mbm_byrID','=','b.b_id')
         ->when(substr(date("F", mktime(0, 0, 0, $request->month??date('m'), 10)),0,3) != null, function($q) use($request){
                $q->where('a.mon',substr(date("F", mktime(0, 0, 0, $request->month??date('m'), 10)),0,3));
            })
         ->when($request->buyer_id != null, function($q) use($request){
                $q->where('a.mbm_byrID',$request->buyer_id);
            })
		->where('a.yr','=',substr($request->year,2,2))
		->where('a.company','=',$request->unit)
		 ->get();

		  // dd( $monthlyOrder,$MonthlyOracleOrders);

	$monthlyOrder = array_merge($monthlyOrder->toArray(), $MonthlyOracleOrders->toArray());

     // dd($monthlyOrder);   

		// $monthlyOrder=DB::table('mr_order_entry as a')
		// ->select('a.order_code','a.order_qty','a.order_delivery_date','b.se_name','c.stl_no',
		// 	'a.pcd','a.order_year','a.order_id','c.stl_id',
		// \DB::raw('(CASE 
  //           WHEN a.order_month = "1" THEN "Jan" 
  //           WHEN a.order_month = "2" THEN "Feb" 
  //           WHEN a.order_month = "3" THEN "Mar" 
  //           WHEN a.order_month = "4" THEN "Apr" 
  //           WHEN a.order_month = "5" THEN "May" 
  //           WHEN a.order_month = "6" THEN "Jun" 
  //           WHEN a.order_month = "7" THEN "Jul" 
  //           WHEN a.order_month = "8" THEN "Aug" 
  //           WHEN a.order_month = "9" THEN "Sep" 
  //           WHEN a.order_month = "10" THEN "Oct" 
  //           WHEN a.order_month = "11" THEN "Nov" 
  //           WHEN a.order_month = "12" THEN "Dec" 
  //           ELSE 0 
  //           END) AS order_mon'),'d.b_name')
		// ->join('mr_season as b','a.mr_season_se_id','=','b.se_id')
		// ->join('mr_style as c','a.mr_style_stl_id','=','c.stl_id')
		// ->join('mr_buyer as d','a.mr_buyer_b_id','=','d.b_id')
		// ->join('hr_unit as e','a.unit_id','=','e.hr_unit_id')
		// ->when($request->month != null, function($q) use($request){
  //               $q->where('a.order_month',$request->month);
  //           })
		// ->when($request->buyer_id != null, function($q) use($request){
  //               $q->where('a.mr_buyer_b_id',$request->buyer_id);
  //           })
		// ->when($request->style_id != null, function($q) use($request){
  //               $q->where('a.mr_style_stl_id',$request->style_id);
  //           })
		// ->where('a.order_year','=',$request->year)
		// ->where('e.hr_unit_short_name','=',$request->unit)
		// ->get();


		// $MonthlyOracleOrders=DB::table('mbm_orders as a')
  //        ->select('a.company','a.mbm_order as order_code','a.qty as order_qty','a.gdd as order_delivery_date','a.ssn as se_name','a.br1 as stl_no','a.smv as stl_smv','a.pcd','a.yr as order_year','a.mon as order_mon','a.byr as b_name','a.cm as styleCM',
  //        DB::raw('null as order_id'),DB::raw('null as stl_id'),
  //        DB::raw('round((a.qty*a.smv)/60) as sah'))
  //        ->join('mr_buyer as b','a.mbm_byrID','=','b.b_id')
  //        ->when(substr(date("F", mktime(0, 0, 0, $request->month??date('m'), 10)),0,3) != null, function($q) use($request){
  //               $q->where('a.mon',substr(date("F", mktime(0, 0, 0, $request->month??date('m'), 10)),0,3));
  //           })
  //        ->when($request->buyer_id != null, function($q) use($request){
  //               $q->where('a.mbm_byrID',$request->buyer_id);
  //           })
		// ->where('a.yr','=',substr($request->year,2,2))
		// ->where('a.company','=',$request->unit)
		//  ->get();

		//  dd($MonthlyOracleOrders,$monthlyOrder);


		$orderId = collect($monthlyOrder)->pluck('order_id');

		$mbmorderId = collect($MonthlyOracleOrders)->pluck('order_code');

		$orderStlId = collect($monthlyOrder)->pluck('stl_id','order_id')->toArray();

		// dd($orderId);

		$styleFob=DB::table('mr_stl_bom_other_costing')->select('mr_style_stl_id','cm as styleCM','agent_fob as styleFob')
		->whereIn('mr_style_stl_id',array_values($orderStlId))->get()->keyBy('mr_style_stl_id');

		// dd($styleFob);

		$orderFob=DB::table('mr_order_bom_other_costing')->select('mr_style_stl_id','cm as orderCM','agent_fob as orderFob')
		->whereIn('mr_order_entry_order_id',array_keys($orderStlId))->get()->keyBy('mr_style_stl_id');
// dd($styleFob);
		$washCost=DB::table('mr_style_operation_n_cost')
		->select('mr_style_stl_id','opr_type','mr_operation_opr_id','unit_price')
		->whereIn('mr_style_stl_id',array_values($orderStlId))
		->where('mr_operation_opr_id',9)
		->get()->keyBy('mr_style_stl_id');
  // dd($washCost);

			$erppoList = DB::table('mr_purchase_order as a')
			->select('b.order_code as mbm_order','a.po_no','a.po_qty','a.po_ex_fty')
			->join('mr_order_entry as b','a.mr_order_entry_order_id','=','b.order_id')
			->whereIn('mr_order_entry_order_id', $orderId)
			->get()
			->groupBy('mbm_order', true);

			$mbmPoList= DB::table('order_po_infos')
			->select('mbm_order as mbm_order','po_nbr as po_no','qty as po_qty','po_gdd as po_ex_fty')
			->whereIn('mbm_order', $mbmorderId)
			// ->where('po_nbr','=','159589-177') 
			->get()
            ->groupBy('mbm_order', true);

            $poList = array_merge($erppoList->toArray(), $mbmPoList->toArray());

			
			    // dd($poList,$monthlyOrder);

			
			
		
		$monthlyOrder = collect($monthlyOrder)->map(function($q) use ($styleFob, $orderFob,$washCost, $poList,$mbmPoList){
			// $q->styleCM != null?$q->styleCM:($styleFob[$q->stl_id]->styleCM??0);
			 // return($q->order_code);
			$q->styleCM = $q->styleCM != null? $q->styleCM:$styleFob[$q->stl_id]->styleCM??0;
			$q->styleFob =$styleFob[$q->stl_id]->styleFob??0;
			$q->orderCM =$orderFob[$q->stl_id]->orderCM??0;
			$q->orderFob = $orderFob[$q->stl_id]->orderFob??0;
			$q->stylewashcm = $washCost[$q->stl_id]->unit_price??0;
			
			$q->poList = $poList[$q->order_code]??[]; 
			// $q->poList = $q->order_code = null? ($mbmPoList[$q->order_code]??[]):($poList[$q->order_id]??[]);
			// $q->poList1 = $q->order_id = null? $mbmPoList[$q->order_code]??[];

			// $q->styleCM = $styleFob[$q->stl_id]->styleCM??0;
			// $q->styleFob = $styleFob[$q->stl_id]->styleFob??0;
			// $q->orderCM = $orderFob[$q->stl_id]->orderCM??0;
			// $q->orderFob = $orderFob[$q->stl_id]->orderFob??0;
			// $q->stylewashcm = $washCost[$q->stl_id]->unit_price??0;
			// $q->poList = $poList[$q->order_id]??[];

			 // return($q->poList);

			if(count($q->poList) > 0){
				$q->totalPo = collect($q->poList)->sum('po_qty');
			} 
			else{
				$q->totalPo = 0;
			}
			
			return $q;
		});

		 // dd($monthlyOrder);
		

    $Ordermap = collect($monthlyOrder)->groupBy('order_year', true)
				->map(function($q){
					return (object)[
						// 'month' => $q->month_yr,
						'totalOrderQty' => collect($q)->sum('order_qty')
					];
				});	

				


	$totalOrder=collect($Ordermap)->pluck('totalOrderQty')->first();

		$unit=DB::table('hr_unit')->where('hr_unit_short_name','=',$request->unit)->first();

		$buyer=DB::table('mr_buyer')->pluck('b_name','b_id');
		$style=DB::table('mr_style')->pluck('stl_no','stl_id');

		return view('merch.report.orderPoDetails',compact('monthlyOrder','unit','totalOrder','styleFob','orderFob','buyer','style'));
	}
	
}


========================================================================================================

@extends('merch.layout')
@section('title', 'LoadvsCapacity')
@section('main-content')
@push('css')
<style type="text/css">
     .single-employee-search {
      margin-top: 82px !important;
    }
    .view:hover, .view:hover{
      color: #ccc !important;
      
    }
    .grid_view{

    }
    .view i{
      font-size: 25px;
      border: 1px solid #000;
      border-radius: 3px;
      padding: 0px 3px;
    }
    .view.active i{
      background: linear-gradient(to right,#0db5c8 0,#089bab 100%);
      color: #fff;
      border-color: #089bab;
    }
    .iq-card .iq-card-header {
      margin-bottom: 10px;
      padding: 15px 15px;
      padding-bottom: 8px;
    }
    #right_modal_lg .table-responsive{
        display: initial !important;
    }
    #right_modal_lg .table-title{
        display: none;
    }
    .generate-drawer{
        color:#089bab !important;
        font-weight: bold;
    }
    .cursor-pointer{
        cursor: pointer;
    }
    .lib-roster-holiday {
        background-color: #09b0ff !important;
    }
    .report-header-items {
        width: 32%;
        padding: 0 0.5%;

    }
    .report-header{display: flex; flex-wrap: wrap;}
    .report-header-items span {
        display: inline-block;
        width: 60%;
    }
    .report-header-items b {width: 38%;display: inline-block;position: relative;}
    .report-header {
        display: flex;
        flex-wrap: wrap;
        border: 1px solid #a5a5a5;
        padding: 5px;
        margin-top: 20px;
        margin-bottom: 20px;
    }
    .report-header-items b::after {
        content: ':';
        position: absolute;
        top: 0;
        right: 0;
    }

</style>
@endpush

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Merchandising </a>
                </li>
                <li>
                    <a href="#"> Reports </a>
                </li>
                <li class="active"> Load Vs Capacity </li>
            </ul><!-- /.breadcrumb -->
 
        </div>
        
        <div class="page-content"> 
            <div class="row">
                <div class="col-12">
                    <form role="form" method="get" action="{{ url('merch/report/loadvscapacity') }}" id="searchform" >
                    <div class="panel">
                        
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-4">
                                    <div class="form-group has-float-label select-search-group has-required">
                                    <select  name="unit" id="product_category" class="form-control"  >  
                                    <option  disabled="" selected=""  value=""> Select Unit </option>
                                    <option value="MBM" @if(Request::get('unit') == 'MBM')selected @endif>MBM</option>
                                    <option value="CEIL" @if(Request::get('unit') == 'CEIL')selected @endif>CEIL</option>
                                    <option value="AQL" @if(Request::get('unit') == 'AQL')selected @endif>AQL</option>
                                    </select>
                                    <label for="unit" > Unit </label>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <input type="year" class="report_date form-control" id="year" name="year" placeholder="Y" required="required" value="{{ date('Y') }}" autocomplete="off" />
                                        
                                        <label  for="year"> Reservation Year </label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <button type="submit" class="btn btn-primary btn-sm activityReportBtn"><i class="fa fa-save"></i> Generate</button>
                                    <div id="print_pdf" class="custom-control-inline">
                                         
                                        <button type="button" onClick="printDiv('PrintArea')" class="inline btn btn-warning btn-sm" title="Print">
                                            <i class="fa fa-print"></i> 
                                        </button> 
                                        
                                        <button type="button" onclick="window.location.href='{{request()->fullUrl()}}&pdf=true'" target="_blank" class="inline btn btn-danger btn-sm" title="PDF">
                                          <i class="fa fa-file-pdf-o"></i> 
                                      </button>
                                        <button type="button"  id="excel"  class="showprint inline btn btn-success btn-sm" title="Excel"><i class="fa fa-file-excel-o" style="font-size:14px"></i>
                                       </button>
                                       
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                </div>
            </div>  
        </div> 

        

        <div class="row">
        	<div class="col-12">
                <div class="panel">
                    <div class="panel-body" id="PrintArea">
                 <div class="col-sm-12 text-center page-header" style="margin-bottom: 15px;">
                                        <h3 style="margin:4px 10px;text-align:center;font-weight:600">{{ $unit->hr_unit_name??'' }}</h3>
                                        <h5 style="margin:4px 10px;text-align:center;font-weight:600"> Load Vs Capacity </h5>
                                        <!-- <h5 style="margin:4px 10px;text-align:center;font-weight:600">For The Year : {{ request()->year }}</h5> -->
                </div>

        		<table class="table table-bordered" border="1">
        			<tr>
        					<th width="100" style="font-weight: bold;background: #c4c7c6">Month-Year</th>
        					<th width="120" style="background: #c4c7c6">Reserv-Planed</th>
        					<!-- dynamic buyers -->
        					@foreach($buyers as $k => $buyer)
        						<th style="font-weight: bold; background: #c4c7c6; width: 64px;text-align:center;" >{{$buyer}}</th>
        					@endforeach

        				<th  style="background: #c4c7c6; width: 75px">Total Quantity</th>
        				<th  style="background: #c4c7c6; width: 75px;">G.Toal Quantity</th>
                        <th  style="background: #c4c7c6; width: 75px; text-align: center;">Total SAH</th>
        				<!-- <th  style="background: #c4c7c6; width: 75px;">SAH</th> -->
        			</tr>

                           
	                <!-- now show monthly amount  -->
    				@foreach($data as $yearmonth => $reservation)
                        @php
                            $yearSp = substr($yearmonth, 0,4);
                            $monthSp   = substr($yearmonth, 4); 
                            $monthSingle = (int)$monthSp; 
                            $yermon = $yearSp.$monthSingle;    
                        @endphp

    					<tr>
    						<td rowspan="3" style="font-weight: bold; ">{{$yearmonth}}</td>
    						<td style="font-weight: bold;"> Reserve :</td>
    						@foreach($buyers as $byr => $buyer)
        						<td style="text-align:center;" >
        							@if(isset($reservation[$buyer]))
        								{{$reservation[$buyer]->total_res_qty}}
        							@endif
        						</td>
        					@endforeach
                            
    						<td style="font-weight: bold;color: red; text-align:center;"> 
                            @if(isset($totalRes[$yearmonth]))
                            {{$totalRes[$yearmonth]->totalQty??0}}
                            @endif
                            </td>
                            <td style="font-weight: bold;color: red; text-align:center;">
                            @if(isset($totalRes[$yearmonth]))
                            {{$totalRes[$yearmonth]->totalQty??0}}
                            @endif
                            </td>
                            <td style="font-weight: bold;color: red; text-align:center;"> 
                               @if(isset($reservation[$buyer]))
                                        {{$reservation[$buyer]->res_sah}}
                                @endif
                            </td>
    						
    					</tr>
    					<tr>
    						<td style="font-weight: bold;">Place Top :</td>
                            @php
                                $totalTop = 0;
                            @endphp
                            @foreach($buyers as $k => $buyerTop)
	        					<td style="text-align:center;">
        						@foreach($reservation as $byrkey => $byrvalue)
	        						@if(isset($order[$yermon][$byrkey]['Top']) && $buyerTop == $byrkey) 
                                        @php
                                            $topQty = $order[$yermon][$byrkey]['Top']->order_qty??0;
                                            $totalTop += $topQty;
                                        @endphp
                                        {{ $topQty }} 

                                    @endif
	        					@endforeach
	        					</td>
                            @endforeach
    						<td style="font-weight: bold;color: blue; text-align:center;"> {{ $totalTop }} </td>
                            <td rowspan="2" style="font-weight: bold;color: #002bff;text-align:center;" > 
                            @if(isset($totalOrder[$yermon]))
                            {{$totalOrder[$yermon]->totalOrderQty??0}}
                            @endif
                            </td>
                              <td rowspan="2" style="font-weight: bold;color: #002bff;text-align:center;" > 
                            @if(isset($totalOrder[$yermon]))
                            {{$totalOrder[$yermon]->totalOrderSah??0}}
                            @endif
                            </td>
                            <!-- <td> </td> -->
    					</tr>
    					<tr>
    						<td style="font-weight: bold;">Place Bottom :</td>
                            @php
                                $totalBottom = 0;
                            @endphp
                            @foreach($buyers as $k => $buyerBottom)
        						<td style="text-align:center;">
                                
    						    @foreach($reservation as $byrkeya => $byrvalue)
        							@if(isset($order[$yermon][$byrkeya]['Bottom']) && $buyerBottom == $byrkeya)
                                        @php
                                            $bottomQty = $order[$yermon][$byrkeya]['Bottom']->order_qty??0;
                                            $totalBottom += $bottomQty;
                                        @endphp
                                        {{ $bottomQty }}

                                    @endif
        					    @endforeach
        						</td>
                            @endforeach
    						<td style="font-weight: bold;color: blue;text-align:center;"> {{ $totalBottom }} </td>
                            <!-- <td rowspan="2" style="font-weight: bold;color: #002bff;text-align:center;" > 
                                @if(isset($totalOrder[$yermon]))
                            {{$totalOrder[$yermon]->totalOrderSah??0}}
                            @endif
                            </td> -->
                            <!-- <td></td> -->
                            
    					</tr>
                        
    				@endforeach
        			
        		</table>
            </div>
        </div>
        		
        	</div>
        </div>

                      	

    </div> 
</div>       

@push('js')
    <script>
        $('#excel').click(function(){
          var url='data:application/vnd.ms-excel,' + encodeURIComponent($('#PrintArea').html())
          location.href=url;
          return false;
 
        });
    </script>
@endpush
@endsection