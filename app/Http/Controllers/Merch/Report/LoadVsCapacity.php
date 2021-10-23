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

         // DB::raw('0 as stl_smv')
		// ->when($request->style_id != null, function($q) use($request){
  //               $q->where('a.mr_style_stl_id',$request->style_id);
  //           })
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

 // dd($monthlyOrder);
   

    // dd($MonthlyOracleOrders);


     // dd($monthlyOrder);

		// $totalOrder=DB::table('mr_order_entry as a')
		// ->select(DB::raw('sum(a.order_qty) as total'))
		// // ->select('a.order_qty')
		// ->join('mr_season as b','a.mr_season_se_id','=','b.se_id')
		// ->join('mr_style as c','a.mr_style_stl_id','=','c.stl_id')
		// ->join('mr_buyer as d','a.mr_buyer_b_id','=','d.b_id')
		// ->join('hr_unit as e','a.unit_id','=','e.hr_unit_id')
		// ->when($request->month != null, function($q) use($request){
  //               $q->where('a.order_month',$request->month);
  //           })
		// ->where('a.order_year','=',$request->year)
		// ->where('e.hr_unit_short_name','=',$request->unit)
		// ->get();

		  // dd($totalOrder);

 //    $Ordermap = collect($monthlyOrder)->groupBy('stl_year', true)
	// 			->map(function($q){
	// 				return (object)[
	// 					// 'month' => $q->month_yr,
	// 					'totalOrderQty' => collect($q)->sum('order_qty')
	// 				];
	// 			});	

				


	// $totalOrder=collect($Ordermap)->pluck('totalOrderQty')->first();
	// dd($totalOrder);
		// $xyz = array_column($Ordermap->toArray(), 'totalOrderQty');
		// 		dd($totalOrder);

// ->when($request->as_id != null, function($q) use($request){
//                 $q->where('associate_id',$request->as_id);
//             })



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
		$monthlyOrder=DB::table('mr_order_entry as a')
		->select('a.order_code','a.order_qty','a.order_delivery_date','b.se_name','c.stl_no',
			'a.pcd','a.order_year','a.order_id','c.stl_id',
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
            END) AS order_mon'),'d.b_name')
		->join('mr_season as b','a.mr_season_se_id','=','b.se_id')
		->join('mr_style as c','a.mr_style_stl_id','=','c.stl_id')
		->join('mr_buyer as d','a.mr_buyer_b_id','=','d.b_id')
		->join('hr_unit as e','a.unit_id','=','e.hr_unit_id')
		->when($request->month != null, function($q) use($request){
                $q->where('a.order_month',$request->month);
            })
		->where('a.order_year','=',$request->year)
		->where('e.hr_unit_short_name','=',$request->unit)
		->get();

		$orderId = collect($monthlyOrder)->pluck('order_id');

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
			$poList = DB::table('mr_purchase_order')
			->select('mr_order_entry_order_id','po_no','po_qty','po_ex_fty')
			->whereIn('mr_order_entry_order_id', $orderId)
			->get()
			->groupBy('mr_order_entry_order_id', true);
			// $totalPo = DB::table('mr_purchase_order as a')
			// ->select(DB::raw('sum(a.po_qty) as totalpo'))
			// ->leftJoin('mr_order_entry as b',' b.order_id','a.mr_order_entry_order_id')
			// ->groupBy('a.mr_order_entry_order_id')
			// ;

			// $totalPo = DB::raw("SELECT  a.mr_order_entry_order_id, a.po_no, a.po_qty, b.order_id ,sum(a.po_qty) as totalpo 
			// FROM office_master.mr_purchase_order as a
			// left join office_master.mr_order_entry as b on b.order_id = a.mr_order_entry_order_id 
			// group by a.mr_order_entry_order_id");

			
			


			
			 //$collectionPo = collect($totalPo)->where('mr_order_entry_order_id','=','order_id')->sum('po_qty');
			

		// select mr_style_stl_id,opr_type,mr_operation_opr_id,unit_price  from mr_style_operation_n_cost where mr_style_stl_id=35 and mr_operation_opr_id=9
//   dd($totalPo);
		
		
		$monthlyOrder = collect($monthlyOrder)->map(function($q) use ($styleFob, $orderFob,$washCost, $poList){
			$q->styleCM = $styleFob[$q->stl_id]->styleCM??0;
			$q->styleFob = $styleFob[$q->stl_id]->styleFob??0;
			$q->orderCM = $orderFob[$q->stl_id]->orderCM??0;
			$q->orderFob = $orderFob[$q->stl_id]->orderFob??0;
			$q->stylewashcm = $washCost[$q->stl_id]->unit_price??0;
			$q->poList = $poList[$q->order_id]??[];
			if(isset($poList[$q->order_id])){
				$q->totalPo = collect($poList[$q->order_id])->sum('po_qty')??0;
			}else{
				$q->totalPo = 0;
			}
			
			return $q;
		});

		//  dd($monthlyOrder);
		

    $Ordermap = collect($monthlyOrder)->groupBy('order_year', true)
				->map(function($q){
					return (object)[
						// 'month' => $q->month_yr,
						'totalOrderQty' => collect($q)->sum('order_qty')
					];
				});	

				


	$totalOrder=collect($Ordermap)->pluck('totalOrderQty')->first();

		$unit=DB::table('hr_unit')->where('hr_unit_short_name','=',$request->unit)->first();

		return view('merch.report.orderPoDetails',compact('monthlyOrder','unit','totalOrder','styleFob','orderFob'));
	}
	
}
