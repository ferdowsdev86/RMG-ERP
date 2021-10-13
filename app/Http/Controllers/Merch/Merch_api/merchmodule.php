<?php

namespace App\Http\Controllers\Merch\Merch_api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB,File;

class merchmodule extends Controller
{
    


    public function operation(Request $request){

         $operation= Db::table('mr_style_operation_n_cost AS s')
        // ->where('mr_style_stl_id', $id)
        ->select([
          's.style_op_id',
          'o.opr_id',
          'o.opr_name',
          'o.opr_type'
        ])
        ->leftJoin('mr_operation AS o', 'o.opr_id', 's.mr_operation_opr_id')
        ->get();

            // dd($style);
            return Response()->json([
            	'success'=> true,
            	'data'=>$operation
            ]);
        }

	public function buyer(){

         $buyer=DB::table('mr_buyer as a')
            ->get();

            // dd($style);
            return Response()->json([
            	'success'=> true,
            	'data'=>$buyer
            ]);
        }

    public function styleInfo(){

         $style=DB::table('mr_style as a')
            ->select('a.stl_id','a.stl_no','stl_description','a.stl_product_name','a.mr_buyer_b_id' ,'a.stl_description' ,'a.stl_smv','a.gender' ,'a.mr_brand_br_id','d.se_name','b.b_shortname','a.created_at','a.updated_at')
            ->join('mr_buyer as b','a.mr_buyer_b_id','=','b.b_id')
            // ->join('hr_unit as c','a.unit_id', '=','c.hr_unit_id')
            ->join('mr_season as d','a.mr_season_se_id','=','d.se_id')
            // ->join('mr_style_operation_n_cost as e','a.stl_id','=','e.mr_style_stl_id')
            ->get();

            // dd($style);
            return Response()->json([
            	'success'=> true,
            	'data'=>$style
            ]);
    }

    public function order(){
          $order=DB::table('mr_style as a')
            ->select('a.stl_id','a.stl_no','a.stl_product_name','a.mr_buyer_b_id' ,'a.stl_description' ,'a.stl_smv','a.gender' ,'e.br_name','d.se_name','c.hr_unit_short_name','f.order_code','f.order_qty',
            	'f.order_month','f.order_year','f.order_delivery_date','f.order_id','f.pcd','f.created_at','f.updated_at')
            ->join('mr_buyer as b','a.mr_buyer_b_id','=','b.b_id')
            ->join('mr_season as d','a.mr_season_se_id','=','d.se_id')
            ->join('mr_brand as e','a.mr_brand_br_id','=','e.br_id')
            ->join('mr_order_entry as f','a.stl_id','=','f.mr_style_stl_id')
            ->join('hr_unit as c','f.unit_id', '=','c.hr_unit_id')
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
            ->select('a.stl_no',
                'a.stl_product_name',
                'a.mr_buyer_b_id',
                'a.stl_description',
                'c.hr_unit_short_name',
                'a.stl_smv','a.gender',
                'e.br_name',
                'd.se_name',
                'f.order_code',
                'f.order_qty',
                'f.order_month',
                'f.order_year',
                'f.order_delivery_date',
                'g.po_no',
                'g.po_qty',
                'g.po_ex_fty',
                'g.clr_id'
            )
            ->leftJoin('mr_buyer as b','a.mr_buyer_b_id','=','b.b_id')
            ->leftJoin('mr_season as d','a.mr_season_se_id','=','d.se_id')
            ->leftJoin('mr_brand as e','a.mr_brand_br_id','=','e.br_id')
            ->leftJoin('mr_order_entry as f','a.stl_id','=','f.mr_style_stl_id')
            ->leftJoin('mr_purchase_order as g','f.order_id','=','g.mr_order_entry_order_id')
            ->leftJoin('hr_unit as c','f.unit_id', '=','c.hr_unit_id')
            ->where('g.po_qty','>',0)
            ->get();

            // dd($po);
            return Response()->json([
            	'success'=> true,
            	'data'=>$po
            ]);

    }



     public function reservation(){
            $reservation=DB::table('mr_capacity_reservation  as a')
            ->select('d.hr_unit_short_name','a.b_id','b.b_name' ,'c.prd_type_name' ,'a.res_month' ,'a.res_year' ,'a.res_sewing_smv' ,'a.res_sah' ,'a.res_quantity'
            )
            ->leftJoin('mr_buyer as b','a.b_id','=','b.b_id')
            ->leftJoin('mr_product_type as c','a.prd_type_id','=','c.prd_type_id')
            ->leftJoin('hr_unit as d','a.hr_unit_id','=','d.hr_unit_id')
            ->get();

            // dd($reservation);
            return Response()->json([
                'success'=> true,
                'data'=>$reservation
            ]);

    }

    

  
}
