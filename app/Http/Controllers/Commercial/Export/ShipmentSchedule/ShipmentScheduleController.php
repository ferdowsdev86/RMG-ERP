<?php

namespace App\Http\Controllers\Commercial\Export\ShipmentSchedule;

use Illuminate\Http\Request;
use DB, Excel;
use App\Http\Controllers\Controller;
use App\Exports\Commercial\CommercialShipmentScheduleExport;

class ShipmentScheduleController extends Controller
{
    public function index(){

        $data['shipping_schedule'] = DB::table('mr_purchase_order as a')
        ->join('users as u','a.sent_by','=','u.id')
        ->select('a.sent_date','a.sent_by','u.name','u.email')
        ->where('a.sent_commercial','1')
        ->groupBy('a.sent_date','u.name')
        ->orderByDesc('a.sent_date')
        ->get();
        return view('commercial.export.shipment_schedule.index', compact('data'));
    }

    public function report_data(Request $request)
    {
        $data['type'] = 'error';
        try {
            // dd($request->all());

            $input = $request->all();
            $po_data = DB::table('mr_purchase_order as a')
            ->select('a.po_id',
                'e.hr_unit_short_name as unit',
                'b.order_code as order_no',
                'd.b_name as buyer','b.mr_buyer_b_id as b_id',
                'c.stl_no as style',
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
                'a.po_ex_fty','a.carton_qty','a.carton_size',
                'g.cm',
                'g.buyer_fob as fob',
                'c.stl_smv as smv',
                'wsh.unit_price as wash','u.name as sent_by','a.sent_date')
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
            ->leftJoin('mr_country as cnt', 'a.po_delivery_country', '=', 'cnt.cnt_id')
            ->leftJoin('mr_material_color as mc', 'a.clr_id','=','mc.clr_id')
            ->leftJoin('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
            ->leftJoin('mr_stl_bom_other_costing as g', 'c.stl_id', '=', 'g.mr_style_stl_id')
            ->leftJoin('mr_buyer as d', 'b.mr_buyer_b_id', '=', 'd.b_id')
            ->leftJoin('mr_brand as f', 'b.mr_brand_br_id', '=', 'f.br_id')
            ->leftJoin('hr_unit as e', 'b.unit_id', '=', 'e.hr_unit_id')
            ->leftJoin('users as u', 'a.sent_by', '=', 'u.id')
            ->leftJoin('mr_order_operation_n_cost as wsh', function ($join) {
                $join->on('b.order_id', '=', 'wsh.mr_order_entry_order_id')
                    ->where('wsh.mr_operation_opr_id', 9)
                    ->where('wsh.opr_type', 2);
            })
            ->where('a.sent_commercial',1)
            ->where('a.sent_date',$input['sent_date'])
            ->where('a.sent_by',$input['sent_by'])
            ->orderByDesc('a.po_ex_fty')
            ->get();
            if(isset($input['global_search']))
            {
                $po_data = collect($po_data)->filter(function($item) use ($input){
                        return strtolower($item->unit) == strtolower($input['global_search']) ||
                        strtolower($item->order_no) == strtolower($input['global_search']) ||
                        strtolower($item->buyer) == strtolower($input['global_search']) ||
                        strtolower($item->brand) == strtolower($input['global_search']) ||
                        strtolower($item->style) == strtolower($input['global_search']) ||
                        strtolower($item->po_no) == strtolower($input['global_search']) ||
                        $item->po_qty == $input['global_search'] ||
                        strtolower($item->country) == strtolower($input['global_search']) ||
                        strtolower($item->color_name) == strtolower($input['global_search']) ||
                        strtolower($item->color_qty) == strtolower($input['global_search']) ||
                        strtolower($item->final_inspection_date) == strtolower($input['global_search']) ||
                        strtolower($item->tod) == strtolower($input['global_search']) ||
                        $item->cm == $input['global_search'] ||
                        $item->wash == $input['global_search'] ||
                        $item->fob == $input['global_search'] ||
                        $item->smv == $input['global_search'];
                    });
                
            }
            $data['total_po_qty'] = collect($po_data)->sum('po_qty');
            $data['total_cm'] = collect($po_data)->sum('cm');
            $data['total_wash'] = collect($po_data)->sum('wash');
            $data['total_fob'] = collect($po_data)->sum('fob');
            $data['sent_by'] = count($po_data) > 0 ? collect($po_data)->first()->sent_by : '';
            $data['sent_date'] = count($po_data) > 0 ? collect($po_data)->first()->sent_date : '';
            $data['total_fob'] = collect($po_data)->sum('fob');
            $data['unit'] = count($po_data) > 0 ? rtrim(implode(', ',collect($po_data)->pluck('unit')->unique()->all()),',') : '';
            $data['report'] = $po_data;
            $data['type'] = 'success';
            // dd($data);
            if ($input['excel'] == 'download') {
                // dd($data);
                $filename = $input['sent_date'].'_Shipment_Schedule_Report.xlsx';
                return Excel::download(new CommercialShipmentScheduleExport($data), $filename);
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
