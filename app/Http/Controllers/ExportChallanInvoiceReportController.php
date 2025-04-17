<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ExportChallanInvoiceReportController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1500);
    }

    public function index()
    {
        $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
        array_unshift($units, (object) ["hr_unit_id" => -1, "hr_unit_name" => "All", "hr_unit_short_name" => "All"]);
        $default_unit_id = -1;
        $buyers = DB::table('mr_buyer')->pluck('b_shortname','b_id')->toArray();
        return view('general_setting.export-challan-invoice-tracking-report', compact('units','default_unit_id','buyers'));
    }

    public function dashboardData(Request $request)
    {
        $unit_id = $request->unit_id ?? null;
        $start_date = $request->from_date ?? null;
        $end_date = $request->to_date ?? null;

        $challan_po_list = DB::table('mbm_production.pr_challan_child as pcc')
        ->join('mbm_production.pr_challan_master as pcm','pcc.pr_challan_master_id','pcm.id')
        ->join('mr_purchase_order as po', 'pcc.po_id', '=', 'po.po_id')
        ->join('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
        ->join('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
        ->join('mr_material_color as cl', 'po.clr_id', '=', 'cl.clr_id')
        ->join('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
        ->selectRaw("GROUP_CONCAT(DISTINCT pcm.challan_no SEPARATOR ', ') as challan_no,GROUP_CONCAT(DISTINCT pcm.challan_date SEPARATOR ', ') as challan_date,o.unit_id as order_unit_id,
        CASE WHEN o.prod_unit = 16 THEN 2 ELSE o.prod_unit END  as prod_unit_id,
        po.po_id,o.order_code, s.stl_no, po.po_no, c.cnt_name, CONCAT_WS(' | ',cl.clr_name,cl.clr_addt_name) as clr_name,o.mr_buyer_b_id,
        po.po_qty,po.po_ex_fty,SUM(pcc.shift_qty) as shipped_qty,CASE WHEN pcm.is_hub = 1 THEN 1 ELSE 2 END as is_hub,pcc.invoice")
        ->whereBetween('pcm.challan_date',[$start_date,$end_date])
        ->when($unit_id != -1,function($q) use ($unit_id){
            $q->where('o.prod_unit',$unit_id);
        })
        ->groupBy('pcc.po_id')
        ->orderBy('pcm.challan_date','ASC')
        ->get()->keyBy('po_id');


        $challan_po_ids = $challan_po_list->pluck('po_id')->all();

        $export_po_list = DB::table('mbmcomm.export_child_po_info as a')
        ->join('mbmcomm.export_master as m', 'a.export_master_id', '=', 'm.id')
        ->leftJoin('mbmcomm.export_master as em', 'a.hub_export_master_id', '=', 'em.id')
        ->join('mr_order_entry as o', 'a.mr_order_entry_order_id', '=', 'o.order_id')
        ->join('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
        ->join('mr_purchase_order as po', 'a.mr_purchase_order_id', '=', 'po.po_id')
        ->join('mr_material_color as cl', 'po.clr_id', '=', 'cl.clr_id')
        ->join('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
        // ->join('cm_file as f', 'm.file_id', '=', 'f.id')
        ->selectRaw("GROUP_CONCAT(DISTINCT m.invoice_no SEPARATOR ', ') as invoice_no,
        GROUP_CONCAT(DISTINCT em.invoice_no SEPARATOR ', ') as hub_invoice_no,
        GROUP_CONCAT(DISTINCT m.ex_factory_date SEPARATOR ', ') as ex_factory_date,o.unit_id as order_unit_id,
        CASE WHEN o.prod_unit = 16 THEN 2 ELSE o.prod_unit END  as prod_unit_id,
         po.po_id,o.order_code, s.stl_no, po.po_no, c.cnt_name, CONCAT_WS(' | ',cl.clr_name,cl.clr_addt_name) as clr_name,po.po_qty,
         po.po_ex_fty,SUM(a.inv_qty) as inv_qty,o.mr_buyer_b_id,m.is_hub")
        ->where('m.is_hub', '<>',1)
        ->whereBetween('m.ex_factory_date',[$start_date,$end_date])
        ->when($unit_id != -1,function($q) use ($unit_id){
            $q->where('o.prod_unit',$unit_id);
        })
        ->groupBy('a.mr_purchase_order_id')
        ->orderBy('m.ex_factory_date','ASC')
        ->get()->keyBy('po_id');

        $export_po_ids = $export_po_list->pluck('po_id')->all();

        $export_po_challan_list = DB::table('mbm_production.pr_challan_child as pcc')
        ->join('mbm_production.pr_challan_master as pcm','pcc.pr_challan_master_id','pcm.id')
        ->join('mr_purchase_order as po', 'pcc.po_id', '=', 'po.po_id')
        ->join('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
        ->join('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
        ->join('mr_material_color as cl', 'po.clr_id', '=', 'cl.clr_id')
        ->join('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
        ->selectRaw("GROUP_CONCAT(DISTINCT pcm.challan_no SEPARATOR ', ') as challan_no,GROUP_CONCAT(DISTINCT pcm.challan_date SEPARATOR ', ') as challan_date,
        po.po_id,SUM(pcc.shift_qty) as shipped_qty")
        ->whereIn('pcc.po_id', $export_po_ids)
        ->groupBy('pcc.po_id')
        ->orderBy('pcm.challan_date','ASC')
        ->get()->keyBy('po_id');

        $nomensland_po_list = DB::table('mbmcomm.export_child_po_info as a')
        ->join('mbmcomm.export_master as m', 'a.export_master_id', '=', 'm.id')
        ->leftJoin('mbmcomm.export_master as em', 'a.hub_export_master_id', '=', 'em.id')
        ->join('mr_order_entry as o', 'a.mr_order_entry_order_id', '=', 'o.order_id')
        ->join('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
        ->join('mr_purchase_order as po', 'a.mr_purchase_order_id', '=', 'po.po_id')
        ->join('mr_material_color as cl', 'po.clr_id', '=', 'cl.clr_id')
        ->join('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
        ->selectRaw("GROUP_CONCAT(DISTINCT m.invoice_no SEPARATOR ', ') as invoice_no,
        GROUP_CONCAT(DISTINCT em.invoice_no SEPARATOR ', ') as hub_invoice_no,
        GROUP_CONCAT(DISTINCT m.ex_factory_date SEPARATOR ', ') as ex_factory_date,o.unit_id,CASE WHEN o.prod_unit = 16 THEN 2 ELSE o.prod_unit END  as prod_unit_id,
         po.po_id,o.order_code, s.stl_no, po.po_no, c.cnt_name, CONCAT_WS(' | ',cl.clr_name,cl.clr_addt_name) as clr_name,po.po_qty,
         po.po_ex_fty,SUM(a.inv_qty) as inv_qty,o.mr_buyer_b_id,m.is_hub")
        ->whereIn('a.mr_purchase_order_id', $challan_po_ids)
        ->where('m.is_hub', '<>',1)
        ->groupBy('a.mr_purchase_order_id')
        ->orderBy('m.ex_factory_date','ASC')
        ->get()
        ->keyBy('po_id');

        $remainig_for_shipment = collect($challan_po_list)->map(function($challan_po) use ($nomensland_po_list){
            $po_id = $challan_po->po_id;
            $challan_po->remaining_qty = $challan_po->shipped_qty;
            $challan_po->invoice_no = null;
            $challan_po->hub_invoice_no = null;
            $challan_po->ex_factory_date = null;
            $challan_po->export_qty = 0;
            if(isset($nomensland_po_list[$po_id]))
            {
                $challan_po->remaining_qty = $challan_po->shipped_qty - ($nomensland_po_list[$po_id]->inv_qty ?? 0);
                $challan_po->invoice_no = $nomensland_po_list[$po_id]->invoice_no ?? null;
                $challan_po->hub_invoice_no = $nomensland_po_list[$po_id]->hub_invoice_no ?? null;
                $challan_po->ex_factory_date = $nomensland_po_list[$po_id]->ex_factory_date ?? null;
                $challan_po->export_qty = $nomensland_po_list[$po_id]->inv_qty ?? 0;
            }
            return $challan_po->remaining_qty > 0 ? $challan_po : null;
        })->filter()->values();

        $data['export_invoice_po_list'] = collect($export_po_list)->map(function($q) use ($export_po_challan_list){
            $q->challan_no = null;
            $q->challan_date = null;
            $q->shipped_qty = 0;
            if(isset($export_po_challan_list[$q->po_id]))
            {
                $q->challan_no = $export_po_challan_list[$q->po_id]->challan_no ?? null;
                $q->challan_date = $export_po_challan_list[$q->po_id]->challan_date ?? null;
                $q->shipped_qty = $export_po_challan_list[$q->po_id]->shipped_qty ?? 0;
            }
            return $q;
        });
        $data['challan_po_list'] = $challan_po_list;
        $data['remainig_for_shipment'] = $remainig_for_shipment;

        $data['unit_id'] = $unit_id;
        $data['from_date'] = $start_date;
        $data['to_date'] = $end_date;
        return response()->json($data);
    }
    // public function dashboardData(Request $request)
    // {
    //     $unit_id = $request->unit_id ?? null;
    //     $start_date = $request->from_date ?? null;
    //     $end_date = $request->to_date ?? null;

    //     $challan_po_list = DB::table('mbm_production.pr_challan_child as pcc')
    //     ->join('mbm_production.pr_challan_master as pcm','pcc.pr_challan_master_id','pcm.id')
    //     ->join('mr_purchase_order as po', 'pcc.po_id', '=', 'po.po_id')
    //     ->join('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
    //     ->join('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
    //     ->join('mr_material_color as cl', 'po.clr_id', '=', 'cl.clr_id')
    //     ->join('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
    //     ->selectRaw("GROUP_CONCAT(DISTINCT pcm.challan_no SEPARATOR ', ') as challan_no,GROUP_CONCAT(DISTINCT pcm.challan_date SEPARATOR ', ') as challan_date,o.unit_id,o.prod_unit,
    //     po.po_id,o.order_code, s.stl_no, po.po_no, c.cnt_name, CONCAT_WS(' | ',cl.clr_name,cl.clr_addt_name) as clr_name,o.mr_buyer_b_id,
    //     po.po_qty,po.po_ex_fty,SUM(pcc.shift_qty) as shipped_qty,pcm.is_hub")
    //     ->whereBetween('pcm.challan_date',[$start_date,$end_date])
    //     ->when($unit_id != -1,function($q) use ($unit_id){
    //         $q->where('o.prod_unit',$unit_id);
    //     })
    //     ->groupBy('pcc.po_id')
    //     ->orderBy('pcm.challan_date','ASC')
    //     ->get()->keyBy('po_id');


    //     $challan_po_ids = $challan_po_list->pluck('po_id')->all();

    //     $export_po_list = DB::table('mbmcomm.export_child_po_info as a')
    //     ->join('mbmcomm.export_master as m', 'a.export_master_id', '=', 'm.id')
    //     ->leftJoin('mbmcomm.export_master as em', 'a.hub_export_master_id', '=', 'em.id')
    //     ->join('mr_order_entry as o', 'a.mr_order_entry_order_id', '=', 'o.order_id')
    //     ->join('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
    //     ->join('mr_purchase_order as po', 'a.mr_purchase_order_id', '=', 'po.po_id')
    //     ->join('mr_material_color as cl', 'po.clr_id', '=', 'cl.clr_id')
    //     ->join('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
    //     // ->join('cm_file as f', 'm.file_id', '=', 'f.id')
    //     ->selectRaw("GROUP_CONCAT(DISTINCT m.invoice_no SEPARATOR ', ') as invoice_no,
    //     GROUP_CONCAT(DISTINCT em.invoice_no SEPARATOR ', ') as hub_invoice_no,
    //     GROUP_CONCAT(DISTINCT m.ex_factory_date SEPARATOR ', ') as ex_factory_date,o.unit_id,o.prod_unit,
    //      po.po_id,o.order_code, s.stl_no, po.po_no, c.cnt_name, CONCAT_WS(' | ',cl.clr_name,cl.clr_addt_name) as clr_name,po.po_qty,
    //      po.po_ex_fty,SUM(a.inv_qty) as inv_qty,o.mr_buyer_b_id,m.is_hub as invoice_hub,m.generated_from_hub")
    //     // ->where('m.is_hub', '<>',1)
    //     // ->whereBetween('m.ex_factory_date',[$start_date,$end_date])
    //     ->where(function($q) use ($challan_po_ids,$start_date,$end_date){
    //         $q->whereIn('a.mr_purchase_order_id', $challan_po_ids)
    //         ->orWhereBetween('m.ex_factory_date',[$start_date,$end_date]);
    //     })
    //     ->when($unit_id != -1,function($q) use ($unit_id){
    //         $q->where('o.prod_unit',$unit_id);
    //     })
    //     ->groupBy('a.mr_purchase_order_id')
    //     ->orderBy('m.ex_factory_date','ASC')
    //     ->get()->keyBy('po_id');



    //     $export_po_ids = $export_po_list->pluck('po_id')->all();

    //     $outside_challan_po_ids = array_diff($export_po_ids,$challan_po_ids);

    //     $outside_challan_po_list = DB::table('mbm_production.pr_challan_child as pcc')
    //     ->join('mbm_production.pr_challan_master as pcm','pcc.pr_challan_master_id','pcm.id')
    //     ->join('mr_purchase_order as po', 'pcc.po_id', '=', 'po.po_id')
    //     ->join('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
    //     ->join('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
    //     ->join('mr_material_color as cl', 'po.clr_id', '=', 'cl.clr_id')
    //     ->join('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
    //     ->selectRaw("GROUP_CONCAT(DISTINCT pcm.challan_no SEPARATOR ', ') as challan_no,GROUP_CONCAT(DISTINCT pcm.challan_date SEPARATOR ', ') as challan_date,o.unit_id,o.prod_unit,
    //     po.po_id,o.order_code, s.stl_no, po.po_no, c.cnt_name, CONCAT_WS(' | ',cl.clr_name,cl.clr_addt_name) as clr_name,o.mr_buyer_b_id,
    //     po.po_qty,po.po_ex_fty,SUM(pcc.shift_qty) as shipped_qty,pcm.is_hub")
    //     ->whereIn('pcc.po_id',$outside_challan_po_ids)
    //     ->when($unit_id != -1,function($q) use ($unit_id){
    //         $q->where('o.prod_unit',$unit_id);
    //     })
    //     ->groupBy('pcc.po_id')
    //     ->orderBy('pcm.challan_date','ASC')
    //     ->get()->keyBy('po_id');

    //     $challan_po_list  = collect($challan_po_list)->merge($outside_challan_po_list)->keyBy('po_id');
    //     $challan_po_ids = $challan_po_list->pluck('po_id')->all();

    //     $po_list = array_values(array_unique(array_merge($challan_po_ids,$export_po_ids)));

    //     $data['discripancy_po'] = [
    //         'qty_mismatched' => [],
    //         'challan_invoice_missing' => [],
    //         'month_mismatched' => [],
    //         'others' => [],
    //     ];
    //     $discripancy_keys = [
    //         'qty_mismatched' => 'Quantity mismatch  Challan vs Export invoice',
    //         'challan_invoice_missing' => 'Export completed without Challan data',
    //         'month_mismatched' => 'Export completed previous month Challan data',
    //         'others' => 'Others',
    //     ];
    //     $all_po_data = [];
    //     foreach ($po_list as $i => $po_id) {
    //         $po_data = array_merge(collect($challan_po_list[$po_id] ?? [])->all(),collect($export_po_list[$po_id] ?? [])->all());
    //         $flag = false;
    //         $comment = $bg = $key = '';
    //         $required_keys = ['shipped_qty', 'inv_qty', 'challan_no', 'invoice_no', 'challan_date', 'ex_factory_date'];
    //         $all_keys_exist = !array_diff_key(array_flip($required_keys), $po_data);

    //         if($all_keys_exist)
    //         {
    //             if($po_data['shipped_qty'] > 0 && $po_data['inv_qty'] > 0)
    //             {
    //                 if (($po_data['shipped_qty'] - $po_data['inv_qty']) !== 0)
    //                 {
    //                     $flag = true;
    //                     $comment = 'Quantity Mismatched';
    //                     $bg = '#FFCC80';
    //                     $key = 'qty_mismatched';
    //                 }
    //             }else{
    //                 $flag = true;
    //                 $comment = 'Quantity Mismatched';
    //                 $bg = '#FFCC80';
    //                 $key = 'qty_mismatched';
    //             }


    //             if(!empty($po_data['challan_date']) && !empty($po_data['ex_factory_date']))
    //             {
    //                 $challan_date = $po_data['challan_date'];
    //                 $ex_factory_date = $po_data['ex_factory_date'];
    //                 $challan_dates = explode(", ", $challan_date);
    //                 $ex_factory_dates = explode(", ", $ex_factory_date);

    //                 // Step 2: Extract the month from each date
    //                 $challan_months = array_map(function($date) {
    //                     return date('m', strtotime($date));
    //                 }, $challan_dates);

    //                 $ex_factory_months = array_map(function($date) {
    //                     return date('m', strtotime($date));
    //                 }, $ex_factory_dates);

    //                 // Step 3: Combine all months into a single array
    //                 $all_months = array_merge($challan_months, $ex_factory_months);

    //                 // Step 4: Check if all months are the same
    //                 $unique_months = array_unique($all_months);

    //                 if(count($unique_months) > 1)
    //                 {
    //                     $flag = true;
    //                     $comment = 'Not Same Month';
    //                     $bg = '#DCE775';
    //                     $key = 'month_mismatched';
    //                 }
    //             }

    //             if(empty($po_data['challan_no']) || empty($po_data['invoice_no']))
    //             {
    //                 $flag = true;
    //                 if(empty($po_data['challan_no']))
    //                 {
    //                     $comment = 'Challan Missing';
    //                     $bg = '#CFD8DC';
    //                     $key = 'challan_invoice_missing';
    //                 }elseif (empty($po_data['invoice_no'])) {
    //                     $comment = 'Invoice Missing';
    //                     $bg = '#CFD8DC';
    //                     $key = 'challan_invoice_missing';
    //                 }

    //             }
    //         }else{
    //             if(empty($po_data['challan_no']) || empty($po_data['invoice_no']))
    //             {
    //                 $flag = true;
    //                 if(empty($po_data['challan_no']))
    //                 {
    //                     $comment = 'Challan Missing';
    //                     $bg = '#CFD8DC';
    //                     $key = 'challan_invoice_missing';
    //                 }elseif (empty($po_data['invoice_no'])) {
    //                     $comment = 'Invoice Missing';
    //                     $bg = '#CFD8DC';
    //                     $key = 'challan_invoice_missing';
    //                 }
    //             }else{
    //                 $flag = true;
    //                 $bg = '#D1C4E9';
    //                 $key = 'others';
    //             }
    //         }
    //         $po = [
    //             'po_id' => $po_data['po_id'],
    //             'order_unit_id' => $po_data['unit_id'] ?? null,
    //             'prod_unit_id' => $po_data['prod_unit'] ?? null,
    //             // 'challan_unit_id' => $po_data['unit_id'] ?? null,
    //             // 'invoice_unit_id' => $po_data['unit_id'] ?? null,
    //             'mr_buyer_b_id' => $po_data['mr_buyer_b_id'] ?? null,
    //             'stl_no' => $po_data['stl_no'] ?? null,
    //             'order_code' => $po_data['order_code'] ?? null,
    //             'po_no' => $po_data['po_no'] ?? null,
    //             'cnt_name' => $po_data['cnt_name'] ?? null,
    //             'clr_name' => $po_data['clr_name'] ?? null,
    //             'po_ex_fty' => $po_data['po_ex_fty'] ?? null,
    //             'po_qty' => $po_data['po_qty'] ?? null,
    //             'challan_no' => $po_data['challan_no'] ?? null,
    //             'challan_date' => $po_data['challan_date'] ?? null,
    //             'shipped_qty' => $po_data['shipped_qty'] ?? null,
    //             'invoice_no' => $po_data['invoice_no'] ?? null,
    //             'hub_invoice_no' => $po_data['hub_invoice_no'] ?? null,
    //             'ex_factory_date' => $po_data['ex_factory_date'] ?? null,
    //             'inv_qty' => $po_data['inv_qty'] ?? null,
    //             'is_hub' => isset($po_data['is_hub']) ? ($po_data['is_hub'] != 1 ? 2 : 1) : 2,
    //             'invoice_hub' => isset($po_data['invoice_hub']) ? ($po_data['invoice_hub'] != 1 ? 2 : 1) : 2,
    //             'generated_from_hub' => $po_data['generated_from_hub'] ?? 0,
    //         ];
    //         $all_po_data[] = $po;
    //         if ($flag) {
    //             $data['discripancy_po'][$key][] = array_merge($po,['comment' => $comment,'bg' => $bg]);
    //         }

    //     }
    //     $data['export_invoice_po_list'] = collect($all_po_data)->whereBetween('ex_factory_date',[$start_date,$end_date])->where('invoice_hub','<>',1);
    //     $data['challan_po_list'] = collect($all_po_data)->whereBetween('challan_date',[$start_date,$end_date]);
    //     $data['discripancy_keys'] = $discripancy_keys;
    //     $data['unit_id'] = $unit_id;
    //     $data['from_date'] = $start_date;
    //     $data['to_date'] = $end_date;
    //     return response()->json($data);
    // }
}
