<?php

namespace App\Http\Controllers\Merch\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PDF;
use DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Merch\OrderPoDetailsExport;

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
                   ->orderBy('a.res_month','asc')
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
                   ->leftJoin('mr_style as x','a.mr_style_stl_id','=','x.stl_id')
                   ->leftJoin('mr_buyer as b','a.mr_buyer_b_id','=','b.b_id')
                   ->leftJoin('hr_unit as c','a.unit_id','=','c.hr_unit_id')
                   ->leftJoin('mr_product_type as d','x.prd_type_id','=','d.prd_type_id')
                   // ->where('a.res_month','08')
                   ->where('a.order_year','=',$request->year)
                   ->where('c.hr_unit_short_name','=',$request->unit)
                   ->orderBy('a.order_month','asc')
				   ->get();




		$order = collect($getOrder)->groupBy('month_yr', true)
	         ->map(function($q){
					return $q->groupBy('b_name', true)
			// ->map(function($x){
			// 		return $x->groupBy('prd_type_name', true)
						->map(function($buyer){
							return (object)[
								'order_qty' => round(collect($buyer)->sum('order_qty'))
								// 'order_qty' => round(collect($buyer)->sum('order_qty')/1000,2)
							];
						});
					// });
				});

				   // dd($order);

		//rganise data
		$data = collect($getResvation)->groupBy('month_yr', true)
				->map(function($q){
					return $q->groupBy('b_name', true)
						->map(function($buyer){
							return (object)[
								'total_res_qty' => round(collect($buyer)->sum('res_quantity')),
								// 'total_res_qty' => round(collect($buyer)->sum('res_quantity')/1000,2),
								'res_sah' => round(collect($buyer)->sum('res_sah'))
								// 'res_sah' => round(collect($buyer)->sum('res_sah')/1000,2)
							];
						});
				});
	// dd($data);
	$totalRes = collect($getResvation)->groupBy('month_yr')
				->map(function($q){
					return (object)[
						// 'month' => $q->month_yr,
						// 'totalQty' => round(collect($q)->sum('res_quantity')/1000,2),
						'totalQty' => collect($q)->sum('res_quantity'),
						// 'totalsah' => round(collect($q)->sum('res_sah')/1000,2)
						'totalsah' => collect($q)->sum('res_sah')
					];
				});

				// dd($getResvation,$totalRes);

	$totalOrder = collect($getOrder)->groupBy('month_yr')
				->map(function($q){
					$totalOrderSah = $q->sum(function ($s) {
                        return (($s->order_qty * $s->stl_smv)/60);
                        // return (($s->order_qty * $s->stl_smv)/60)/1000;
                    });

					return (object)[
						// 'month' => $q->month_yr,
						// 'totalOrderQty' => round(collect($q)->sum('order_qty')/1000,2),
						'totalOrderQty' => collect($q)->sum('order_qty'),
						'totalOrderSah' => round($totalOrderSah,2)
					];
				});

                // dd($totalOrder['20221']) ;
				// 	$capacity2= DB::table('factory_caticity as a')
				//            ->select('c.hr_unit_short_name',DB::raw('concat(a.year,a.month) as month_yr'),//'month','year',
                //             DB::raw('(((a.working_hour*a.working_day*a.manpower*60)*a.effecienty)/100)/a.avg_smv as capacity1'))
				//             ->leftJoin('hr_unit as c','a.hr_unit_id','=','c.hr_unit_id')
				//            ->where('c.hr_unit_short_name','=',$request->unit)
                //            ->get();

                // $capacity=collect($capacity2)->groupBy('month_yr', true)
                //           ->map(function($q){
                //           	// echo  $q[0]->capacity;

                //           	return (object)[
				// 		'total_capacity' =>collect($q)->sum('capacity1')
				// 	             ];
                //           });
                $total_capacity = DB::table('fac_caticity as a')
         ->select ('b.hr_unit_short_name','a.quantity')
         ->leftJoin('hr_unit as b','a.hr_unit_id','b.hr_unit_id')
         ->where('b.hr_unit_short_name','=',$request->unit)
         ->first();
                // dd($total_capacity);

				  // dd($request->all());
			// dd($totalOrder);

			if ($request->get('pdf') == true) {
				$pdf = PDF::loadView('merch.report.loadvscapacity_pdf',compact('buyers','data','order','totalRes','totalOrder','unit'));
	            return $pdf->download('pdfview.pdf');
	        }



    return view('merch.report.loadvscapacity',compact('buyers','data','order','totalRes','totalOrder','unit','total_capacity'));

	}

	public function orderDetailsReport(Request $request){
            // dd($request->all());
		$input= $request->all();

        $monthlyOrder = DB::table('mr_order_entry as a')
        ->select(
            'a.order_code',
            'a.order_qty',
            'a.order_delivery_date',
            'b.se_name',
            'c.stl_no',
            'f.br_name',
            'c.stl_smv',
            DB::raw('0 as styleCM '),
            'a.pcd',
            DB::raw('substring(a.order_year,3,2) as order_year'),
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
            'd.b_name',
            'a.order_id',
            'c.stl_id',
            DB::raw('round((a.order_qty*c.stl_smv)/60) as sah'),
            DB::raw('null as file_no')
        )
            ->join('mr_season as b', 'a.mr_season_se_id', '=', 'b.se_id')
            ->join('mr_style as c', 'a.mr_style_stl_id', '=', 'c.stl_id')
            ->join('mr_buyer as d', 'a.mr_buyer_b_id', '=', 'd.b_id')
            ->join('hr_unit as e', 'a.unit_id', '=', 'e.hr_unit_id')
            ->join('mr_brand as f', 'a.mr_brand_br_id', '=', 'f.br_id')
            ->when($request->month != null, function ($q) use ($request) {
                $q->where('a.order_month', $request->month);
            })
            ->when($request->buyer_id != null, function ($q) use ($request) {
                $q->where('a.mr_buyer_b_id', $request->buyer_id);
            })
            ->when($request->br_id != null, function ($q) use ($request) {
                $q->where('a.mr_brand_br_id', $request->br_id);
            })
            ->when($request->style_id != null, function ($q) use ($request) {
                $q->where('a.mr_style_stl_id', $request->style_id);
            })
            ->when($request->exFactory != null, function ($q) use ($request) {
                $q->where('a.order_delivery_date', $request->exFactory);
            })
            ->when($request->year != null, function ($q) use ($request) {
                $q->where('a.order_year', $request->year);
            })
            ->when($request->unit != null, function ($q) use ($request) {
                $q->where('e.hr_unit_short_name', $request->unit);
            })
            ->get();

		$getPoList = DB::table('mr_purchase_order')
			->select('mr_order_entry_order_id as order_id', DB::raw('SUM(po_qty) as po_qty'))
			->groupBy('mr_order_entry_order_id')
			->pluck('po_qty', 'order_id');


		$monthlyOrder = collect($monthlyOrder)->map(function($q) use ($getPoList){
			$q->po_qty = $getPoList[$q->order_id]??0;
			$q->status = 0;
			if(!isset($getPoList[$q->order_id])){
				$q->status = 0; // 0 for Danger
			}elseif($q->order_qty != $q->po_qty){
				$q->status = 1; // 1 for warning
			}elseif($q->po_qty == $q->order_qty){
				$q->status = 2; // 2 for sucess
			}

			return $q;
		})->all();

        $MonthlyOracleOrders = DB::table('mbm_orders as a')
        ->select(
            'a.company',
            'a.mbm_order as order_code',
            'a.qty as order_qty',
            'a.gdd as order_delivery_date',
            'a.ssn as se_name',
            'a.br1 as stl_no',
            'a.smv as stl_smv',
            'a.pcd',
            'a.yr as order_year',
            'a.mon as order_mon',
            'a.byr as b_name',
            'a.cm as styleCM',
            'a.fno as file_no',
            DB::raw('null as order_id'),
            DB::raw('null as br_name'),
            DB::raw('null as stl_id'),
            DB::raw('round((a.qty*a.smv)/60) as sah')
        )
        ->join('mr_buyer as b', 'a.mbm_byrID', '=', 'b.b_id')
        ->when(!empty($request->month) && substr(date("F", mktime(0, 0, 0, $request->month ?? date('m'), 10)), 0, 3) != null, function ($q) use ($request) {
            $q->where('a.mon', substr(date("F", mktime(0, 0, 0, $request->month ?? date('m'), 10)), 0, 3));
        })
            ->when($request->buyer_id != null, function ($q) use ($request) {
                $q->where('a.mbm_byrID', $request->buyer_id);
            })
            ->when($request->year != null, function ($q) use ($request) {
                $q->where('a.yr', $request->year);
            })
            ->when($request->unit != null, function ($q) use ($request) {
                $q->where('a.company', $request->unit);
            })
            // ->where('a.mbm_order', 'Y0269C')
            ->get();

		$mbmPoList= DB::table('order_po_infos')
			->select('mbm_order',DB::raw('SUM(qty) as po_qty'))
			->groupBy('mbm_order')
			->pluck('po_qty', 'mbm_order');
		// dd($mbmPoList);

		$MonthlyOracleOrders = collect($MonthlyOracleOrders)->map(function($q) use ($mbmPoList){
			$q->po_qty = $mbmPoList[$q->order_code]??0;
			$q->status = 0;
			if(!isset($mbmPoList[$q->order_code])){
				$q->status = 0; // 0 for Danger
			}elseif($q->order_qty != $q->po_qty){
				$q->status = 1; // 1 for warning
			}elseif($q->po_qty == $q->order_qty){
				$q->status = 2; // 2 for sucess
			}
			return $q;
		})->all();


		$monthlyOrder = array_merge($monthlyOrder, $MonthlyOracleOrders);
		// dd($monthlyOrder);


		$orderStlId = collect($monthlyOrder)->pluck('stl_id','order_id')->toArray();



		$styleFob=DB::table('mr_stl_bom_other_costing')->select('mr_style_stl_id','cm as styleCM','agent_fob as styleFob')
		->whereIn('mr_style_stl_id',array_values($orderStlId))->get()->keyBy('mr_style_stl_id');

		$orderFob=DB::table('mr_order_bom_other_costing')->select('mr_style_stl_id','cm as orderCM','agent_fob as orderFob')
		->whereIn('mr_order_entry_order_id',array_keys($orderStlId))->get()->keyBy('mr_style_stl_id');

		$washCost=DB::table('mr_style_operation_n_cost')
		->select('mr_style_stl_id','opr_type','mr_operation_opr_id','unit_price')
		->whereIn('mr_style_stl_id',array_values($orderStlId))
		->where('mr_operation_opr_id',9)
		->get()->keyBy('mr_style_stl_id');



		$monthlyOrder = collect($monthlyOrder)->map(function($q) use ($styleFob, $orderFob,$washCost){
			$q->styleCM =  $q->styleCM != null?$q->styleCM:($styleFob[$q->stl_id]->styleCM??0);
			$q->styleFob = $styleFob[$q->stl_id]->styleFob??0;
			$q->orderCM = $orderFob[$q->stl_id]->orderCM??0;
			$q->orderFob = $orderFob[$q->stl_id]->orderFob??0;
			$q->stylewashcm = $washCost[$q->stl_id]->unit_price??0;
			return $q;
		});


		$totalOrder = collect($monthlyOrder)->sum('order_qty');


		$unit=DB::table('hr_unit')->where('hr_unit_short_name','=',$request->unit)->first();

		$buyer=DB::table('mr_buyer')->pluck('b_name','b_id');
		$style=DB::table('mr_style')->pluck('stl_no','stl_id');
		$brand=DB::table('mr_brand')->pluck('br_name','br_id');

		//  dd($monthlyOrder);

		return view('merch.report.orderDetails',compact('monthlyOrder','unit','totalOrder','styleFob','orderFob','buyer','style', 'input','brand'));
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


        $input = $request->all();

        $monthlyOrder = DB::table('mr_order_entry as a')
        ->select(
            'e.hr_unit_short_name as company',
            'a.order_code',
            'a.order_qty',
            'a.order_delivery_date',
            'b.se_name',
            'c.stl_no',
            'c.stl_product_name as style_ref_2',
            'f.br_name',
            'c.stl_smv',
            'g.cm as styleCM',
            'a.pcd',
            'a.order_year',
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
            'd.b_name',
            'a.order_id',
            'c.stl_id',
            DB::raw('round((a.order_qty*c.stl_smv)/60) as sah'),
            DB::raw('null as file_no')
        )
            ->join('mr_season as b', 'a.mr_season_se_id', '=', 'b.se_id')
            ->join('mr_style as c', 'a.mr_style_stl_id', '=', 'c.stl_id')
            ->join('mr_stl_bom_other_costing as g', 'c.stl_id', '=', 'g.mr_style_stl_id')
            ->join('mr_buyer as d', 'a.mr_buyer_b_id', '=', 'd.b_id')
            ->join('mr_brand as f', 'a.mr_brand_br_id', '=', 'f.br_id')
            ->join('hr_unit as e', 'a.unit_id', '=', 'e.hr_unit_id')
            ->when($request->month != null, function ($q) use ($request) {
                $q->where('a.order_month', $request->month);
            })
            ->when($request->buyer_id != null, function ($q) use ($request) {
                $q->where('a.mr_buyer_b_id', $request->buyer_id);
            })
            ->when($request->style_id != null, function ($q) use ($request) {
                $q->where('a.mr_style_stl_id', $request->style_id);
            })->when($request->br_id != null, function ($q) use ($request) {
                $q->where('a.mr_brand_br_id', $request->br_id);
            })->when($request->exFactory != null, function ($q) use ($request) {
                $q->where('a.order_delivery_date', $request->exFactory);
            })
            ->when($request->year != null, function ($q) use ($request) {
                $q->where('a.order_year', $request->year);
            })->when($request->unit != null, function ($q) use ($request) {
                $q->where('e.hr_unit_short_name', $request->unit);
            })
            // ->where('a.order_year', '=', $request->year)
            // ->where('e.hr_unit_short_name', '=', $request->unit)
            ->get();

        // ,'a.order_id','c.stl_id'


        $MonthlyOracleOrders = collect([]);

        if (!$request->br_id) {
            $MonthlyOracleOrders = DB::table('mbm_orders as a')
            ->select(
                'a.company',
                'a.mbm_order as order_code',
                'a.qty as order_qty',
                'a.gdd as order_delivery_date',
                'a.ssn as se_name',
                'a.br1 as stl_no',
                'a.br2 as style_ref_2',
                'a.smv as stl_smv',
                'a.pcd',
                'a.yr as order_year',
                'a.mon as order_mon',
                'a.byr as b_name',
                'a.cm as styleCM',
                'a.fno as file_no',
                DB::raw('null as order_id'),
                DB::raw('null as stl_id'),
                DB::raw('null as br_name'),
                DB::raw('round((a.qty*a.smv)/60) as sah')
            )
            ->join('mr_buyer as b', 'a.mbm_byrID', '=', 'b.b_id')
            ->when(substr(date("F", mktime(0, 0, 0, $request->month ?? date('m'), 10)), 0, 3) != null, function ($q) use ($request) {
                $q->where('a.mon', substr(date("F", mktime(0, 0, 0, $request->month ?? date('m'), 10)), 0, 3));
            })
                ->when($request->buyer_id != null, function ($q) use ($request) {
                    $q->where('a.mbm_byrID', $request->buyer_id);
                })->when($request->exFactory != null, function ($q) use ($request) {
                    $q->where('a.gdd', $request->exFactory);
                })
                ->when($request->year != null, function ($q) use ($request) {
                    $q->where('a.yr', $request->year);
                })->when($request->unit != null, function ($q) use ($request) {
                    $q->where('a.company', $request->unit);
                })
                ->get();
        }
        $monthlyOrder = array_merge($monthlyOrder->toArray(), $MonthlyOracleOrders->toArray());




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

        $orderStlId = collect($monthlyOrder)->pluck('stl_id', 'order_id')->toArray();

        // dd($orderId);

        $styleFob = DB::table('mr_stl_bom_other_costing')->select('mr_style_stl_id', 'cm as styleCM', 'agent_fob as styleFob')
            ->whereIn('mr_style_stl_id', array_values($orderStlId))->get()->keyBy('mr_style_stl_id');

        // dd($styleFob);

        $orderFob = DB::table('mr_order_bom_other_costing')->select('mr_style_stl_id', 'cm as orderCM', 'agent_fob as orderFob')
            ->whereIn('mr_order_entry_order_id', array_keys($orderStlId))->get()->keyBy('mr_style_stl_id');
        // dd($styleFob);
        $washCost = DB::table('mr_style_operation_n_cost')
            ->select('mr_style_stl_id', 'opr_type', 'mr_operation_opr_id', 'unit_price')
            ->whereIn('mr_style_stl_id', array_values($orderStlId))
            ->where('mr_operation_opr_id', 9)
            ->get()->keyBy('mr_style_stl_id');
        // dd($washCost);

        $erppoList = DB::table('mr_purchase_order as a')
            ->select('b.order_code as mbm_order', 'a.po_no', 'a.po_qty', 'a.po_ex_fty', 'c.clr_name')
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
            ->join('mr_material_color as c', 'c.clr_id', '=', 'a.clr_id')
            ->whereIn('mr_order_entry_order_id', $orderId)
            ->when($request->po_number != null, function ($q) use ($request) {
                $q->where('a.po_no', $request->po_number);
            })
            ->get()
            ->groupBy('mbm_order', true);

        $mbmPoList = DB::table('order_po_infos')
            ->select('mbm_order as mbm_order', 'po_nbr as po_no', 'qty as po_qty', 'po_gdd as po_ex_fty', DB::raw('null as clr_name'))
            ->whereIn('mbm_order', $mbmorderId)
            ->when($request->po_number != null, function ($q) use ($request) {
                $q->where('po_nbr', $request->po_number);
            })
            // ->where('po_nbr','=','159589-177')
            ->get()
            ->groupBy('mbm_order', true);
        // dd($erppoList, $mbmPoList);
        $poList = array_merge($erppoList->toArray(), $mbmPoList->toArray());


        $poNumber = [];
        foreach ($poList as $po) {
            foreach ($po as $item) {
                if (!$item->po_no) {
                    continue;
                }
                $poNumber[$item->po_no] = $item->po_no;
            }
        }





        $monthlyOrder = collect($monthlyOrder)->map(function ($q) use ($styleFob, $orderFob, $washCost, $poList, $mbmPoList) {
            // $q->styleCM != null?$q->styleCM:($styleFob[$q->stl_id]->styleCM??0);
            // return($q->order_code);
            $q->styleCM = $q->styleCM != null ? $q->styleCM : $styleFob[$q->stl_id]->styleCM ?? 0;
            $q->styleFob = $styleFob[$q->stl_id]->styleFob ?? 0;
            $q->orderCM = $orderFob[$q->stl_id]->orderCM ?? 0;
            $q->orderFob = $orderFob[$q->stl_id]->orderFob ?? 0;
            $q->stylewashcm = $washCost[$q->stl_id]->unit_price ?? 0;

            $q->poList = $poList[$q->order_code] ?? [];
            // $q->poList = $q->order_code = null? ($mbmPoList[$q->order_code]??[]):($poList[$q->order_id]??[]);
            // $q->poList1 = $q->order_id = null? $mbmPoList[$q->order_code]??[];

            // $q->styleCM = $styleFob[$q->stl_id]->styleCM??0;
            // $q->styleFob = $styleFob[$q->stl_id]->styleFob??0;
            // $q->orderCM = $orderFob[$q->stl_id]->orderCM??0;
            // $q->orderFob = $orderFob[$q->stl_id]->orderFob??0;
            // $q->stylewashcm = $washCost[$q->stl_id]->unit_price??0;
            // $q->poList = $poList[$q->order_id]??[];

            // return($q->poList);

            if (count($q->poList) > 0) {
                $q->totalPo = collect($q->poList)->sum('po_qty');
            } else {
                $q->totalPo = 0;
            }

            return $q;
        });



        $Ordermap = collect($monthlyOrder)->groupBy('order_year', true)
            ->map(function ($q) {
                return (object)[
                    // 'month' => $q->month_yr,
                    'totalOrderQty' => collect($q)->sum('order_qty')
                ];
            });




        $totalOrder = collect($Ordermap)->pluck('totalOrderQty')->first();

        $unit = DB::table('hr_unit')->where('hr_unit_short_name', '=', $request->unit)->first();

        $buyer = DB::table('mr_buyer')->pluck('b_name', 'b_id');
        $style = DB::table('mr_style')->pluck('stl_no', 'stl_id');
        $brand = DB::table('mr_brand')->pluck('br_name', 'br_id');

        if ($request->export) {
            set_time_limit(0);
            $filename = 'Order-Po-Details';
            $filename .= '.xlsx';
            $data['monthlyOrder'] = $monthlyOrder;
            $data['unit'] = $unit;
            $data['totalOrder'] = $totalOrder; //uses
            $data['styleFob'] = $styleFob;
            $data['orderFob'] = $orderFob;
            $data['buyer'] = $buyer;
            $data['style'] = $style;
            return Excel::download(new OrderPoDetailsExport($data), $filename);
        }
        // dd($poList, $brand);
        // dd($poNumber, $brand);

        return view('merch.report.orderPoDetails', compact('monthlyOrder', 'unit', 'totalOrder', 'styleFob', 'orderFob', 'buyer', 'style', 'brand', 'poNumber'));
    }

}
