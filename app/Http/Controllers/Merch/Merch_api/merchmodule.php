<?php

namespace App\Http\Controllers\Merch\Merch_api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB,File;

class merchmodule extends Controller
{
    public function styleInfo(){

         $style=DB::table('mr_style as a')
            ->select('a.stl_no','a.stl_product_name','a.mr_buyer_b_id' ,'a.stl_description' ,'a.stl_smv','a.gender' ,'a.mr_brand_br_id','d.se_name','c.hr_unit_short_name')
            ->join('mr_buyer as b','a.mr_buyer_b_id','=','b.b_id')
            ->join('hr_unit as c','a.unit_id', '=','c.hr_unit_id')
            ->join('mr_season as d','a.mr_season_se_id','=','d.se_id')
            ->get();

            // dd($style);
            return Response()->json([
            	'success'=> true,
            	'data'=>$style
            ]);
    }

    public function order(){
          

             $order=DB::table('mr_style as a')
            ->select('a.stl_no','a.stl_product_name','a.mr_buyer_b_id' ,'a.stl_description' ,'a.stl_smv','a.gender' ,'e.br_name','d.se_name','c.hr_unit_short_name','f.order_code','f.order_qty',
            	'f.order_month','f.order_year','f.order_delivery_date')
            ->join('mr_buyer as b','a.mr_buyer_b_id','=','b.b_id')
            ->join('hr_unit as c','a.unit_id', '=','c.hr_unit_id')
            ->join('mr_season as d','a.mr_season_se_id','=','d.se_id')
            ->join('mr_brand as e','a.mr_brand_br_id','=','e.br_id')
            ->join('mr_order_entry as f','a.stl_id','=','f.mr_style_stl_id')
            ->get();

            // dd($order);

            // dd($style);
            return Response()->json([
            	'success'=> true,
            	'data'=>$order
            ]);

    }

       public function po(){
              $po=DB::table('mr_style as a')
            ->select('a.stl_no','a.stl_product_name','a.mr_buyer_b_id' ,'a.stl_description' ,'a.stl_smv','a.gender' ,'e.br_name','d.se_name','c.hr_unit_short_name','f.order_code','f.order_qty',
            	'f.order_month','f.order_year','f.order_delivery_date','g.po_no','g.po_qty','g.po_ex_fty','g.clr_id')
            ->join('mr_buyer as b','a.mr_buyer_b_id','=','b.b_id')
            ->join('hr_unit as c','a.unit_id', '=','c.hr_unit_id')
            ->join('mr_season as d','a.mr_season_se_id','=','d.se_id')
            ->join('mr_brand as e','a.mr_brand_br_id','=','e.br_id')
            ->join('mr_order_entry as f','a.stl_id','=','f.mr_style_stl_id')
            ->join('mr_purchase_order as g','f.order_id','=','g.mr_order_entry_order_id')
            ->get();

            // dd($style);
            return Response()->json([
            	'success'=> true,
            	'data'=>$po
            ]);

    }

  
}
