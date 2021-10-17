<?php

namespace App\Http\Controllers\Merch\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PDF;
use DB;

class productionUpdateControllar extends Controller
{
    public function productionUpdate(Request $request ){

    	// dd($request->all());


    	// $prodUpdate=DB::table('production_infos')->first();

    	$prodUpdate=DB::table('production_infos as a')
                ->select('a.mbm_order','a.unit','a.buyer', 'a.style','a.item','a.po','a.del_date' ,'a.po_qty', 
                	DB::raw('SUM(a.day_cut) as total_cut'),
                	DB::raw('SUM(a.sew_output) as total_sew'),
                	DB::raw('SUM(a.wash_send) as wash_send'),
                	DB::raw('SUM(a.wash_received) as wash_received'),
                    DB::raw('SUM(a.fns_output) as fns_output'),
                    DB::raw('SUM(a.pack_qty) as pack_qty'),
                    DB::raw('SUM(a.ship_qty) as ship_qty'))
                ->groupBy(['a.mbm_order','a.unit','a.buyer', 'a.style','a.item','a.po','a.del_date' ,'a.po_qty'])
                // ->where(DB::raw("(DATE_FORMAT(a.del_date,'%F'))"), "=",8)
                ->where(DB::raw("(DATE_FORMAT(a.del_date,'%Y'))"),'=',$request->year)
                ->when($request->month != null, function($q) use($request){
                    $q->where(DB::raw("(DATE_FORMAT(a.del_date,'%m'))"),$request->month);
                    })
                ->when($request->buyer_id != null, function($q) use($request){
                      $q->where('a.buyer',$request->buyer_id);
                      })
                ->when($request->style_id != null, function($q) use($request){
                      $q->where('a.style',$request->style_id);
                      })
                ->where('a.unit',$request->unit)
                ->get();

        $buyer= DB::table('production_infos')->select('buyer')->distinct()->pluck('buyer','buyer');

        $style= DB::table('production_infos')->select('style')->distinct()->pluck('style','style');
        // $style= DB::table('production_infos')->select('style')->distinct()->where('style','OSAKA OPEN COLL')->get();

        // return ($buyer);
        // dd($style);
           // dd($request->all(),$style,$prodUpdate);





    // 	$prodUpdate=collect($prodUpdate)->groupBy('po', true)
				// ->map(function($q){
				// 	return (object)[
				// 		// 'month' => $q->month_yr,
				// 		'totalOrderQty' => collect($q)->sum('order_qty')
				// 	];
				// });	

    	// dd($request->all(),$prodUpdate);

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

		// dd($orderFob);

		$monthlyOrder = collect($monthlyOrder)->map(function($q) use ($styleFob, $orderFob,$washCost){
			$q->styleCM = $styleFob[$q->stl_id]->styleCM??0;
			$q->styleFob = $styleFob[$q->stl_id]->styleFob??0;
			$q->orderCM = $orderFob[$q->stl_id]->orderCM??0;
			$q->orderFob = $orderFob[$q->stl_id]->orderFob??0;
			$q->stylewashcm = $washCost[$q->stl_id]->unit_price??0;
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
		$input = $request->all();

		// $buyer=DB::table('mr_buyer')->pluck('b_name','b_id');
		// $style=DB::table('mr_style')->pluck('stl_no','stl_id');

		// dd($input);

		return view('merch.report.productionStatus',compact('monthlyOrder','unit','totalOrder','styleFob','orderFob','prodUpdate','input','buyer','style'));

    }
}
