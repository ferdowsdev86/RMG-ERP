<?php

namespace App\Http\Controllers\Merch\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class ReservationSummaryController extends Controller
{
     public function buyerReservation(Request $request)
    {

    	 // dd($request->all()) ;

  //   	$monthlyOrder=DB::table('mr_order_entry as a')
		// ->select('a.order_code','a.order_qty','a.order_delivery_date','b.se_name','c.stl_no', 'c.stl_smv',DB::raw('0 as styleCM '),
		// 	'a.pcd','a.order_year',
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
  //           END) AS order_mon'),'d.b_name','a.order_id','c.stl_id',
	 //    DB::raw('round((a.order_qty*c.stl_smv)/60) as sah'))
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

		
		

 		$toDate = date('Y-m-t', strtotime('+3 months'));
 		$fromDate = date('Y-m-01');

 		$mornthYear=DB::table('mr_order_entry as a')
 		->select(DB::raw('(CASE 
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
            END) AS order_mon'), 'a.order_year','e.hr_unit_short_name','a.order_qty','f.b_name')
 		->join('hr_unit as e','a.unit_id','=','e.hr_unit_id')
 		->join('mr_buyer as f','a.mr_buyer_b_id','=','f.b_id')
 		->whereBetween('a.order_delivery_date',[$fromDate,$toDate])
 		->get();

 		// dd($mornthYear);

 		$months = [];
		while(date('Y-m', strtotime($fromDate)) < date('Y-m', strtotime($toDate)))
		{
			if(count($months) == 0){
				$fromDate= date('M-Y', strtotime($fromDate));
			}else{
		    	$fromDate = date('M-Y', strtotime("+1 month", strtotime($fromDate)));
			}
		    $months[] = $fromDate;
		}

		// dd($months);

 		$mornthYear = collect($mornthYear)->map(function($q){
      // dd($q);
 			// $q->month_year=($q->order_mon."'".substr($q->order_year, -2));
 			$q->monthyear=($q->order_mon."-".$q->order_year);
 			unset($q->order_mon, $q->order_year);
 			return $q;
 		});

 		// dd($mornthYear);

 	    $mornthbyr = collect($mornthYear)->groupBy('hr_unit_short_name',true)
 		->map(function ($p) use ($months,$mornthYear){
 			// dd($p);
 			return collect($p)->groupBy('b_name',true)
 			->map(function($q, $b) use ($months){
 				// dd($p);
 				return collect($months)->map(function($x) use($q, $b) {
 					 // dd($p);

 					return (object)[
 						'o_qty' => collect($q)->where('monthyear', $x)->sum('order_qty')??0,
 						'month' => $x
 					];
 					
 				});
 				
 		    });
 	    });
      
      // dd($mornthbyr);

        $byr =collect($mornthYear)->groupBy('hr_unit_short_name',true)
 		->map(function ($p) use ($months){
 				// dd($p);
 				return collect($months)->map(function($x) use($p) {
 					 // dd($p);

 					return (object)[
 						'o_qty' => collect($p)->where('monthyear', $x)->sum('order_qty')??0,
 						'month' => $x
 					];

 					// return collect($p)
 					// // ->groupBy('month',true)
 					// ->map(function($t){
 					// 	dd($t);
 					// });
 				
 		    });
 	    });

 	    $byrmnthtot= collect($byr)
 					// ->groupBy('month',true)
 					->map(function($t){
 						// dd($t);
 						return collect($t)->groupBy('month',true)
 			            ->map(function($q,$r) {
 			            	// dd($r);
 			            	return (object)[
 						       'o_qty' => collect($q)->pluck('o_qty')->first()
 					];

 			            });
 					});

 	     // dd($byrmnthtot);

     //    $tt =collect($byrmnthtot)->groupBy('month',true)
 				// ->map(function ($p){
 				// // dd($p);
 				// return collect($p)->pluck('o_qty')->all();
 	   //  			});

 	    $byrTotal = collect($mornthYear)->groupBy('hr_unit_short_name',true)
 		->map(function ($p) use ($months){
 			// dd($p);
 			return collect($p)->groupBy('b_name',true)
 			->map(function($q, $b) use ($months){
 			// dd($months,$q);
 				// dd($q) ;
 				// return collect($months)->map(function($x) use ($q, $b){

 					return (object)[
 						'bTotal' => collect($q)->whereIn('monthyear', $months)->sum('order_qty')??0
 					];
 				// });
 		    });
 	    });

 	    // dd($byrTotal);

      $capacityReserv= DB::table('fac_caticity as a')
         ->select ('b.hr_unit_short_name','a.quantity')
         ->leftJoin('hr_unit as b','a.hr_unit_id','b.hr_unit_id')
         ->get();

         $capacityReserv1=collect($capacityReserv)->groupBy('hr_unit_short_name',true)
         					// ->map(function($p){
         					// 	return ['capacityQty' => collect($p)->pluck('quantity')->first()];
         					// });

                          ->map(function ($p){
                          	return (object)[
                             'capacityQty' => collect($p)->sum('quantity'),
                             'capacityQty1' => collect($p)->sum('quantity'),
                             'capacityQty2' => collect($p)->sum('quantity'),
                             'capacityQty3' => collect($p)->sum('quantity')
                          	];

                          });
                          // dd($capacityReserv1,$byrmnthtot);
        $mb = [];
        $capUtilize=collect($byrmnthtot)
                    ->map(function ($p, $b) use ($capacityReserv1){
                    	// dd($p,$b);
                    	$x = 0;
                    	return collect($p)->map(function($value, $key) use ($capacityReserv1, $x, $b){
                    		if($x > 0){
                    			$capacityColumn = 'capacityQty'.$x;
                    		}else{
                    			$capacityColumn = 'capacityQty';
                    		}

                    		$capacityResValue = $capacityReserv1[$b]??'';
                    		if($capacityResValue != ''){
                    			$capacityQ = $capacityResValue->{$capacityColumn};
                    			$mb=[
	                    				'capUtz' => round(($value->o_qty/$capacityQ)*100, 2)
	                    			];
                    		}

                    		$x = $x+1;
                    		return $mb;
                    	});
                    	// foreach ($p as $key => $value) {
                    	// 	if($x > 0){
                    	// 		$capacityColumn = 'capacityQty'.$x;
                    	// 	}else{
                    	// 		$capacityColumn = 'capacityQty';
                    	// 	}

                    	// 	$capacityResValue = $capacityReserv1[$b]??'';
                    	// 	if($capacityResValue != ''){
                    	// 		$capacityQ = $capacityResValue->{$capacityColumn};
                    	// 		$mb[$key]=[
                    	// 			'capUtz' => round(($capacityQ*$value->o_qty)/100, 2)
                    	// 		];
                    	// 	}

                    	// 	$x++;
                    	// }
                    	
                    	
                    });    
                         

       // dd( $byrmnthtot,$capacityReserv1,$capUtilize);

				   return view('merch.report.buyerwisereservation',compact('mornthbyr', 'months','byrTotal','byrmnthtot','capacityReserv1','capUtilize'));
    }
}
