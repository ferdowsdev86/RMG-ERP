<?php

namespace App\Http\Controllers\Commercial\Reports;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class GSPReportController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1500);
    }

    public function index(Request $request, $export)
    {
        $input = $request->all();
        $data = $this->_getGspReport($export);

        // return view('commercial.reports.gsp-report-pdf', compact('data'));

        $pdf = PDF::loadView('commercial.reports.gsp-report-pdf', compact('data'));

        return $pdf->stream('gsp-report.pdf');

        // return view('commercial.reports.index', compact('data'));
    }

    private function _getGspReport($export)
    {
        $unit = unit_by_id();
        $country = country_by_id();
        $data = DB::table('mbmcomm.export_master as a')
            ->leftJoin('cm_file as b','a.file_id','=','b.id')
            ->leftJoin('mr_buyer_notify_parties as n','a.notify_party_id','=','n.id')
            ->leftJoin('country_dc_code as dc', 'a.country_dccode_id', '=', 'dc.id')
            ->select(
                // 'a.cm_sales_contract_id',
                'a.invoice_no',
                'a.invoice_date',
                'a.exp_no',
                'a.exp_date',
                'a.garment_description',
                'a.fcr_no',
                'a.voyage',
                'a.bl_no',
                'a.bl_date',
                'a.ship_mode_id',
                'a.mother_vessel as vessel_name',
                'a.port_of_loading',
                'a.vessel_sail',
                'a.country_id',
                'a.shipping_bill_no',
                'a.shipping_bill_date',
                'a.warehouse_address_id',
                'a.size_group_status',
                'a.elc_no as lc_contract_no',
                'a.elc_date as contract_issue_date',
                'b.hr_unit as hr_unit_id',
                'a.buyer_id as mr_buyer_b_id',
                'n.address',
                'dc.dc_code'
            )
            ->where('a.id', $export)
            ->first();
        // $data->country_id = 384;//384;//99;
        $warehouseName = DB::table('mbmcomm.cm_warehouse_address')->where('id', $data->warehouse_address_id)->pluck('warehouse_address')->first()??'';

        $data->ship_name = DB::table('mbmcomm.setup_shipping_mode')->where('id', $data->ship_mode_id)->pluck('shipping_mode_name')->first()??'';
        $data->unit_name = $unit[$data->hr_unit_id]['hr_unit_name']??'';
        $data->unit_address = $unit[$data->hr_unit_id]['hr_unit_address']??'';
        $data->country_name = strtolower($country[$data->country_id]->cnt_name)??'';
        $data->current_date = date('d-m-Y');
        $data->warehouse_name = $warehouseName != null?$warehouseName:$data->country_name;
        // dd($data);
        $data->setup = DB::table('mbmcomm.cm_unit_setup')->where('unit_id', $data->hr_unit_id)->first();
        $buyerId = $data->mr_buyer_b_id;
        $size_group = [];
        if($data->size_group_status == 1 && $data->mr_buyer_b_id == 47)
        {
            $export_child_po_size_groups = DB::table('mbmcomm.export_child_po_size_group')->where('export_master_id', $export)->orderBy('id','asc')->get();
            if(!$export_child_po_size_groups->isEmpty())
            {
                $size_group =  collect($export_child_po_size_groups)->groupBy('export_child_po_id')->map(function($q,$key){
                    $size_group = (object)[];
                    $size_group = collect($q)->groupBy('group_name')->map(function($s){
                        $po_id = collect($s)->first()->po_id;
                        $exp_child_po_id = collect($s)->first()->export_child_po_id;
                        $sizes = collect($s)->pluck('mr_product_size_id')->all();

                        $qty = DB::table('mbm_production.pr_po_packing')->where(['po_id'=>$po_id,'export_child_po_info_id'=>$exp_child_po_id])->whereIn('mr_product_size_id',$sizes)->sum('packing_qty');

                        if($qty <= 0)
                        {
                            $qty = DB::table('mr_po_size_qty')->where(['po_id'=>$po_id])->whereIn('mr_product_size_id',$sizes)->sum('qty');
                        }
                        return $qty;
                    })->all();
                    return $size_group;
                })->all();
            }

        }

        $export_po = DB::table('mbmcomm.export_child_po_info as a')
            ->leftJoin('mr_order_entry as b','a.mr_order_entry_order_id','=','b.order_id')
            ->leftJoin('mr_style as c','b.mr_style_stl_id','=','c.stl_id')
            ->leftJoin('mr_purchase_order as d','a.mr_purchase_order_id','=','d.po_id')
            ->leftJoin('mr_material_color as m', 'd.clr_id', '=', 'm.clr_id')
            ->select(
                'a.id',
                'a.mr_purchase_order_id as po_id',
                'a.gross_weight',
                'a.carton_qty',
                'a.inv_qty',
                'a.hs_code_id',
                'a.cat_no',
                'a.net_net_weight',
                'a.cbm',
                'a.garment_description',
                'a.value as po_value',
                'a.net_weight',
                'c.stl_no as material',
                'd.po_no',DB::raw("(CASE WHEN d.po_type= 'regular' THEN m.clr_name ELSE d.remarks END) as pc9")
                )
            ->where('a.export_master_id',$export)
            ->get();

        $exportContainer = DB::table('mbmcomm.export_child_container')
            ->where('export_master_id', $export)
            ->pluck('container_no')
            ->toArray();
        $data->container_no = implode(', ', $exportContainer);

        $getHsCode = DB::table('mbmcomm.garment_hs_code')
            ->select('id', 'hs_code')
            ->orderBy('id', 'asc')
            ->get();

        $export_po = collect($export_po)->map(function($q, $k)use($buyerId, $size_group, $data){
            $q->hs_code = "";
            if ($q->hs_code_id) {
                $hs_codes = collect(DB::table('mbmcomm.garment_hs_code')->whereIn('id', explode(',', $q->hs_code_id))->get())->pluck('hs_code')->all();
                $q->hs_code = rtrim(implode(', ', $hs_codes), ',');
            }
            if($buyerId == 47){
                $q->po_no = str_replace('-', '/', $q->po_no);
                if($data->size_group_status == 1)
                {
                    $q->size_group = isset($size_group[$q->id]) ? $size_group[$q->id] : [];
                    $q->size_total_qty = count($q->size_group) > 0 ? collect($q->size_group)->values()->sum() : 0;
                    $q->size_total_word = convert_number_to_words($q->size_total_qty,'USD');
                    if(count($q->size_group) > 0)
                    {
                        $catNo = array_values(explode(',', $q->cat_no));
                        $hsCod = array_values(explode(',', $q->hs_code));
                        $groupKey = array_keys($q->size_group);
                        $q->size_group = collect($groupKey)->map(function($c,$k)use($catNo, $q, $hsCod){
                            $size = (object)[];
                            $size->group_name = $c;
                            $size->size = $q->size_group[$c]??0;
                            $size->cat_no = $catNo[$k]??$catNo[0];
                            $size->hs_code = $hsCod[$k]??$hsCod[0];
                            return $size;
                        })->values()->all();
                    }

                }
            }
            $styleDeshEx = explode('-', $q->material);
            $q->style_short = $styleDeshEx[0];
            $sl = (int)$k+1;
            $q->sl_word = convert_number_to_words($sl,'USD');
            $q->qty_word = convert_number_to_words($q->inv_qty,'USD');
            $q->value_word = convert_number_to_words($q->po_value,'USD');
            return $q;
        });
        $data->po_no = implode(',', array_column($export_po->toArray(), 'po_no'));
        $data->stl_short_no = implode(',', array_unique(array_column($export_po->toArray(), 'style_short')));
        $data->pc9 = implode(',', array_unique(array_column($export_po->toArray(), 'pc9')));
        $data->mul_hs_code = implode('<br>', array_unique(array_column($export_po->toArray(), 'hs_code')));
        $data->mul_cat_code = implode(',', array_unique(array_column($export_po->toArray(), 'cat_no')));
        $data->mul_des = implode('<br>', array_unique(array_column($export_po->toArray(), 'garment_description')));
        $data->t_cat_qty = $export_po->sum('carton_qty')??0;
        $data->t_qty = $export_po->sum('inv_qty')??0;
        $data->t_qty_word = convert_number_to_words($data->t_qty,'USD');
        $data->t_value = $export_po->sum('po_value')??0;
        $data->t_value_word = convert_number_to_words($data->t_value,'USD');
        $data->net_weight = $export_po->sum('net_weight')??0;
        $data->po_info = $export_po;

        return $data;
    }
}
