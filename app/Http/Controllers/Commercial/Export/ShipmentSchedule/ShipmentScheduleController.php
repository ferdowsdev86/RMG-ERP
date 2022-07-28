<?php

namespace App\Http\Controllers\Commercial\Export\ShipmentSchedule;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ShipmentScheduleController extends Controller
{
    public function index(){

        $data['shipping_schedule'] = DB::table('mr_purchase_order as a')
        ->select(
            'e.hr_unit_short_name as unit',
            'b.order_code as order_no',
            'd.b_name as buyer','b.mr_buyer_b_id as b_id',
            'c.stl_no as buyer_style',
            'a.po_no',
            'cnt.cnt_name as country',
            'a.po_qty',
            'mc.clr_name as color_name',
            'f.br_name as brand',
            'a.po_qty as color_qty',
            'a.po_ex_fty as final_inspection_date',
            DB::raw('DATE_ADD(a.po_ex_fty, INTERVAL 1 DAY) as tod'),
            // 'b.order_delivery_date as final_inspection_date',
            // DB::raw('DATE_ADD(b.order_delivery_date, INTERVAL 1 DAY) as tod'),
            'a.po_ex_fty',
            'g.cm',
            'g.buyer_fob as fob',
            'c.stl_smv as smv',
            'wsh.unit_price as wsh',
            // DB::raw('null as wsh'),
            \DB::raw('(CASE
        WHEN b.order_month = "1" THEN "Jan"
        WHEN b.order_month = "2" THEN "Feb"
        WHEN b.order_month = "3" THEN "Mar"
        WHEN b.order_month = "4" THEN "Apr"
        WHEN b.order_month = "5" THEN "May"
        WHEN b.order_month = "6" THEN "Jun"
        WHEN b.order_month = "7" THEN "Jul"
        WHEN b.order_month = "8" THEN "Aug"
        WHEN b.order_month = "9" THEN "Sep"
        WHEN b.order_month = "10" THEN "Oct"
        WHEN b.order_month = "11" THEN "Nov"
        WHEN b.order_month = "12" THEN "Dec"
        ELSE 0
        END) AS month'),
            DB::raw('substring(b.order_year,3,2) as year')
        )
        ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
        ->leftJoin('mr_country as cnt', 'a.po_delivery_country', '=', 'cnt.cnt_id')
        ->leftJoin('mr_material_color as mc', 'a.clr_id','=','mc.clr_id')
        ->leftJoin('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
        ->leftJoin('mr_stl_bom_other_costing as g', 'c.stl_id', '=', 'g.mr_style_stl_id')
        ->leftJoin('mr_buyer as d', 'b.mr_buyer_b_id', '=', 'd.b_id')
        ->leftJoin('mr_brand as f', 'b.mr_brand_br_id', '=', 'f.br_id')
        ->leftJoin('hr_unit as e', 'b.unit_id', '=', 'e.hr_unit_id')
        ->leftJoin('mr_order_operation_n_cost as wsh', function ($join) {
            $join->on('b.order_id', '=', 'wsh.mr_order_entry_order_id')
                ->where('wsh.mr_operation_opr_id', 9)
                ->where('wsh.opr_type', 2);
        })
        ->where('a.sent_commercial',1)
        ->orderByDesc('a.po_ex_fty')
        ->get();
        // dd($data['shipping_schedule']);
  
        return view('commercial.export.shipment_schedule.index', compact('data'));
    }
}
