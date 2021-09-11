<?php

namespace App\Http\Controllers\Merch\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class LoadVsCapacity extends Controller
{

	public function capacityLoad(){

    $data=DB::table('mr_capacity_reservation as a')
                   ->select('c.hr_unit_short_name','b.b_name','d.prd_type_name','a.res_month','a.res_year',
                   DB::raw('concat(a.res_year,a.res_month) as month_yr'), 'a.res_quantity','a.res_sah','a.res_sewing_smv')
                   ->join('mr_buyer as b','a.b_id','=','b.b_id')
                   ->join('hr_unit as c','a.hr_unit_id','=','c.hr_unit_id')
                   ->join('mr_product_type as d','a.prd_type_id','=','d.prd_type_id')
                   /*->where('a.res_month','08')
                   ->where('a.res_year','2021')*/
                   ->where('c.hr_unit_short_name','MBM')
				   ->get(); 

    $buyers = collect($data)->pluck('b_name')->unique();
   

	//rganise data
	$data = collect($data)->groupBy('month_yr', true)
				->map(function($q){
					return $q->groupBy('b_name', true)
						->map(function($buyer){
							return (object)[
								'total_res_qty' => round(collect($buyer)->sum('res_quantity')/1000,2),
								'res_sah' => collect($buyer)->sum('res_sah')
							];
						});
				});

				//dd($data);


    return view('merch.report.loadvscapacity',compact('buyers','data'));

	}
	
}
