<?php

namespace App\Http\Controllers\Merch\Merch_api;

use App\Http\Controllers\Controller;
use DB;
use Illuminate\Http\Request;

class merchmodule extends Controller
{
    public function operation(Request $request)
    {

        $operation = Db::table('mr_style_operation_n_cost AS s')
            ->select([
                's.style_op_id',
                'o.opr_id',
                'o.opr_name',
                'o.opr_type',
            ])
            ->leftJoin('mr_operation AS o', 'o.opr_id', 's.mr_operation_opr_id')
            ->get();

        // dd($style);
        return Response()->json([
            'success' => true,
            'data' => $operation,
        ]);
    }

    public function buyer()
    {

        $buyer = DB::table('mr_buyer as a')
            ->get();

        // dd($style);
        return Response()->json([
            'success' => true,
            'data' => $buyer,
        ]);
    }

    public function styleInfo()
    {
        

        $style = DB::table('mr_style as a')
            ->select('a.stl_id', 'a.stl_no', 'stl_description', 'a.prd_type_id', 'a.mr_buyer_b_id', 'a.stl_description', 'a.stl_smv as total_smv', 'a.gender', 'a.mr_brand_br_id', 'd.se_name', 'b.b_shortname', 'a.created_at', 'a.updated_at','a.local_agent','u.cm','u.wash_cm')
            ->join('mr_buyer as b', 'a.mr_buyer_b_id', '=', 'b.b_id')
        // ->join('hr_unit as c','a.unit_id', '=','c.hr_unit_id')
            ->join('mr_season as d', 'a.mr_season_se_id', '=', 'd.se_id')
            ->leftjoin('v_style_other_cost as u','u.mr_style_stl_id', '=','a.stl_id')
        // ->join('mr_style_operation_n_cost as e','a.stl_id','=','e.mr_style_stl_id')
            ->get();

        // dd($style);
        $operations = collect(operation_by_id())->pluck('opr_name', 'opr_id');
        $operationSmv = DB::table('mr_style_operation_smv')
            ->select('mr_style_stl_id as style_id', 'mr_operation_opr_id as opr_id', 'operation_smv as opr_smv')
            ->get();
        $operationSmv = collect($operationSmv)->groupBy('style_id', true)
            ->map(function ($q) {
                return collect($q)->pluck('opr_smv', 'opr_id');
            });

        $style = collect($style)->map(function ($q) use ($operations, $operationSmv) {
            $oprSmv = $operationSmv[$q->stl_id] ?? '';
            if ($oprSmv != '') {
                foreach ($oprSmv as $k => $value) {
                    $oprName = $operations[$k] . '_smv' ?? 'n/a';
                    $q->$oprName = $value;
                }
            }

            $q->prd_type_id = str_pad(($q->prd_type_id), 3, "80", STR_PAD_LEFT);
            return $q;
        });
        return Response()->json([
            'success' => true,
            'data' => $style,
        ]);
    }

    public function order()
    {
          $order=DB::table('mr_style as a')
            ->select('a.stl_id','a.stl_no','a.stl_product_name','a.mr_buyer_b_id' ,'a.stl_description' ,'a.stl_smv','a.gender' ,'e.br_name','d.se_name','c.hr_unit_short_name','f.order_code','f.order_qty',
                'f.order_month','f.order_year','f.order_delivery_date','f.order_id','f.pcd','f.created_at','f.updated_at','f.res_id')
            ->leftjoin('mr_buyer as b','a.mr_buyer_b_id','=','b.b_id')
            ->leftjoin('mr_season as d','a.mr_season_se_id','=','d.se_id')
            ->leftjoin('mr_brand as e','a.mr_brand_br_id','=','e.br_id')
            ->leftjoin('mr_order_entry as f','a.stl_id','=','f.mr_style_stl_id')
            ->leftjoin('hr_unit as c','f.unit_id', '=','c.hr_unit_id')
            ->where('f.order_qty', '>', 0)
            ->get();
        // dd($order);

        
        // $order1 = DB::table('mr_order_entry as a')
        //     ->select('b.stl_id', 'b.stl_no', 'b.stl_product_name', 'b.mr_buyer_b_id', 'b.stl_description', 'b.stl_smv', 'b.gender','e.br_name','d.se_name', 'f.hr_unit_short_name','a.order_code', 'a.order_qty',
        //         'a.order_month', 'a.order_year', 'a.order_delivery_date', 'a.order_id', 'a.pcd', 'a.created_at', 'a.updated_at', 'a.res_id')

        //     ->leftjoin('mr_style as b', 'a.mr_style_stl_id', '=', 'b.stl_id')
        //     ->leftjoin('mr_buyer as c', 'b.mr_buyer_b_id', '=', 'c.b_id')
        //     ->leftjoin('mr_season as d', 'b.mr_season_se_id', '=', 'd.se_id')
        //     ->leftjoin('mr_brand as e', 'b.mr_brand_br_id', '=', 'e.br_id')
        //     ->leftjoin('hr_unit as f', 'a.unit_id', '=', 'f.hr_unit_id')
        //     ->where('a.order_qty', '>', 0)
        //     ->get();

        

        return Response()->json([
            'success' => true,
            'data' => $order,
        ]);

    }

    public function po()
    {

        $po = DB::table('mr_order_entry as a')
            ->select('a.order_code as mbm_order',
                DB::raw("CONCAT(b.po_no,'-',DATE_FORMAT(b.po_ex_fty, '%Y%m%d')) as po_code"), 'b.po_no',
                DB::raw('DATE_FORMAT(b.po_ex_fty, "%Y/%m/%d") as po_ex_fty'),
                DB::raw('sum(b.po_qty) as po_qty'))
            ->Join('mr_purchase_order as b', 'a.order_id', '=', 'b.mr_order_entry_order_id')
        // ->where('po_no','=','224745-1244')
            ->groupBy(['mbm_order', 'po_code', 'po_no', 'po_ex_fty'])
            ->get();

        // dd($po);
        return Response()->json([
            'success' => true,
            'data' => $po,
        ]);

    }

    public function color()
    {
        $color = DB::table('mr_order_entry as a')
            ->select('a.order_code as mbm_order',
                // DB::raw("CONCAT(a.order_code,'-',b.po_no) as po_code"),
                DB::raw("CONCAT(b.po_no,'-',DATE_FORMAT(b.po_ex_fty, '%Y%m%d')) as po_code"),
                DB::raw("CONCAT(b.po_id,'-',b.clr_id) as color_id"),
                'b.po_no', 'c.clr_name',
                DB::raw('sum(b.po_qty) as color_qty'))
            ->Join('mr_purchase_order as b', 'a.order_id', '=', 'b.mr_order_entry_order_id')
            ->Join('mr_material_color as c', 'b.clr_id', '=', 'c.clr_id')
            ->groupBy(['mbm_order', 'po_code', 'color_id', 'po_no', 'clr_name'])
            ->get();

        // dd($color);

        return Response()->json([
            'success' => true,
            'data' => $color,
        ]);

    }

    // SELECT a.b_id ,hu.hr_unit_short_name ,b.b_name ,c.prd_type_name ,a.res_month ,a.res_year ,a.res_sewing_smv ,a.res_sah ,a.res_quantity
    // from  mr_capacity_reservation a,mr_buyer b,mr_product_type c,hr_unit hu ,v_monthly_jorder d
    // where  a.prd_type_id=c.prd_type_id
    // and a.b_id=b.b_id
    // and a.res_month=08
    // and a.res_year =2021
    // and a.hr_unit_id=1
    // and a.hr_unit_id =hu.hr_unit_id
    // and a.b_id=d.mr_buyer_b_id
    // and a.prd_type_id =d.prd_type_id
    // and a.hr_unit_id =d.unit_id
    // and a.res_month=d.order_month
    // and a.res_year =order_year

    public function reservation()
    {
        $reservation = DB::table('mr_capacity_reservation  as a')
            ->select('a.id as res_id', 'd.hr_unit_short_name', 'a.b_id', 'b.b_name', 'c.prd_type_name', 'a.res_month', 'a.res_year', 'a.res_sewing_smv', 'a.res_sah',
                'a.res_quantity',
                DB::raw('case
                    when e.order_qty is null then 0
                    else e.order_qty
                    end as order_qty'),
                DB::raw('a.res_quantity-(
                    case
                    when e.order_qty is null then 0
                    else e.order_qty
                    end) as reservation')
            )
            ->leftJoin('mr_buyer as b', 'a.b_id', '=', 'b.b_id')
            ->leftJoin('mr_product_type as c', 'a.prd_type_id', '=', 'c.prd_type_id')
            ->leftJoin('hr_unit as d', 'a.hr_unit_id', '=', 'd.hr_unit_id')
            ->leftJoin('v_monthly_jorder as e', function ($join) {
                $join->on('a.b_id', '=', 'e.mr_buyer_b_id')
                    ->on('a.prd_type_id', '=', 'e.prd_type_id')
                    ->on('a.id', '=', 'e.res_id')
                    ->on('a.hr_unit_id', '=', 'e.unit_id')
                    ->on('a.res_month', '=', 'e.order_month')
                    ->on('a.res_year', '=', 'e.order_year');
            })
            ->where('a.res_year', '>=', 2022)
            ->get();

        // $top =DB::table('v_monthly_jorder')
        //       ->where('order_month',8)->get();

        // dd($reservation);
        return Response()->json([
            'success' => true,
            'data' => $reservation,
        ]);

    }

    public function styleOperationInfo()
    {

        $style = DB::table('mr_style as a')
            ->select('a.stl_id', 'a.stl_no')
            ->get();

        // dd($style);
        $operations = collect(operation_by_id())->pluck('opr_name', 'opr_id');

        $operationStyleWise = DB::table('mr_style_operation_n_cost')
            ->select('mr_style_stl_id as style_id', 'mr_operation_opr_id as opr_id')
            ->get();
        $operationStyleWise = collect($operationStyleWise)->groupBy('style_id', true)
            ->map(function ($q) {
                return collect($q)->pluck('opr_id', 'opr_id');
            });

        $style = collect($style)->map(function ($q) use ($operations, $operationStyleWise) {
            $oprationStatus = $operationStyleWise[$q->stl_id] ?? '';
            foreach ($operations as $n => $value) {
                $q->$value = 0;
                if (in_array($n, $oprationStatus->toArray())) {
                    $q->$value = 1;
                }
            }
            return $q;
        });
        return Response()->json([
            'success' => true,
            'data' => $style,
        ]);
    }

}
