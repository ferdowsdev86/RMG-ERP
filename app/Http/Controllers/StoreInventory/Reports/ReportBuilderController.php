<?php

namespace App\Http\Controllers\StoreInventory\Reports;

use App\User;
use Excel, PDF;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\StoreInventory\GateIn;
use App\Models\BillTracking\Setup\BillType;
use App\Exceptions\UserDisplayableException;
use App\Models\Merch\OrderBomCostingBooking;
use App\Notifications\Merch\NotifyWithEmail;
use App\Exports\BillReceive\ReportBuilderExport;

class ReportBuilderController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 3000);
    }


    public function index(Request $request)
    {
        $data['lastSegment']    = request()->segment(count(request()->segments()));
        $data['input']          = $request->all();
        $data['unitList']  = collect(unit_authorization_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $data['buyers'] = collect(buyer_by_id())->map(function ($buyer) {
            return collect($buyer)->only(['b_id', 'b_name']);
        })->values();
        $data['styles'] = DB::table('mr_style')->select('stl_id', 'stl_no')->get();
        $data['orders'] = DB::table('mr_order_entry')
            ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
            ->select('order_id', 'order_code')
            ->get();
        $data['items'] = DB::table('mr_cat_item')
            ->select('id', 'item_name')
            ->get();
        $data['colors'] = material_color_by_id();
        // $data['articles'] = article_by_id();
        // $data['uoms'] = uom_by_id();
        // $data['shades'] = thread_shade_by_id();
        $data['texs'] = thread_tex_by_id();
        // $data['tapes'] = tape_color_by_id();
        $data['sizes'] = size_by_id();
        $data['locationList']  = collect(location_by_id())->whereIn('hr_location_id', auth()->user()->location_permissions())->pluck('hr_location_short_name', 'hr_location_id');
        return view('store_inventory.reports.index', compact('data'));
    }

    public function getColorByChallan(Request $request)
    {
        try {
            if (!$request->has('gate_in_id')) {
                throw new UserDisplayableException('Challan no required!');
            }
            
            $clrs = DB::table("mr_material_color as clr")
                ->select(DB::raw("CONCAT_WS('-', clr.clr_addt_name,clr.clr_name) as label"), "clr.clr_id as value")
                ->leftJoin('mbm_store_inventory.st_inspection_fabric as sif', 'sif.reference_clr_id', 'clr.clr_id')
                ->leftJoin('mbm_store_inventory.st_inspection_master as sim', 'sim.id', 'sif.inspection_id')
                ->where('sim.gi_id', $request->gate_in_id)
                ->distinct()
                ->get();

            if ($clrs->count() == 0) {
                throw new UserDisplayableException('No color found!');
            }

            return response()->json($clrs);
        } catch (UserDisplayableException $ex) {
            return response()->json(['message' => $ex->getMessage()], 400);
        }

    }

    public function getArtByClrChallan(Request $request)
    {
        try {
            if (!$request->has('gate_in_id')) {
                throw new UserDisplayableException('Challan no required!');
            }elseif (!$request->has('clr_id')) {
                throw new UserDisplayableException('Color no required!');
            }
            DB::enableQueryLog();
            $arts = DB::table("mbm_store_inventory.gate_in_details as gid")
                ->select('art.art_name as label', 'art.id as value')
                ->leftJoin('mbm_store_inventory.st_inspection_fabric as sif', 'sif.gi_child_id', 'gid.id')
                ->leftJoin('cm_pi_details as cpd', 'cpd.id', 'gid.cm_pi_details_id')
                ->leftJoin('mr_article as art', 'art.id', 'cpd.art_id')
                ->where('gid.gate_in_id', $request->gate_in_id)
                ->where('sif.reference_clr_id', $request->clr_id)
                ->distinct()
                ->get();
            // dd(DB::getQueryLog());

            return response()->json($arts);
        } catch (UserDisplayableException $ex) {
            return response()->json(['message' => $ex->getMessage()], 400);
        }

    }

    public function report_data(Request $request)
    {
        $result['type'] = 'success';
        $input = $request->all();
        try {
            if ($input['report_type'] == 'four_point_inspection') {
                $bills = $this->four_point_inspection_report($input);
                $result['data']     = $bills['report'];
                $result['summary']  = $bills['summary'];
                $result['date']     = Carbon::parse($bills['date'])->format('Y-m-d');
                $result['results']  = $bills['results'];
                $result['first_inspection_date']  = $bills['first_inspection_date'];
                $result['styles']  = $bills['styles'];
                $result['composition'] = $bills['composition'];
                $result['construction'] = $bills['construction'];
                $result['color_wise_roll_count'] = $bills['color_wise_roll_count']??null;
                $result['color_wise_yds'] = $bills['color_wise_yds']??null;
                // $result['report_type'] = $request->clr_id ? 'color-wise' : 'challan-wise';
                $urldata = http_build_query($input) . "\n";

                $result['input']    = $input;
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'fabric_inspection') {
                $data = $this->fabric_inspection($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            } elseif ($input['report_type'] == 'order_status') {
                $data = $this->order_status($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            } elseif ($input['report_type'] == 'accessories_status') {
                $data = $this->accessories_status_report($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            } elseif ($input['report_type'] == 'erp_issue') {
                $data = $this->erp_issue_report($input);
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);

            } elseif ($input['report_type'] == 'updated_roll_details') {
                $data = $this->updated_roll_details_report($input);
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            
            } elseif ($input['report_type'] == 'erp_stock') {
                $data = $this->erpStock($input);
                $result['input'] = $input;
                $result['data'] = $data;
                return response()->json($result);    

            } elseif ($input['report_type'] == 'erp_received') {
                $data = $this->erp_received_report($input);
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'direct_issue') {
                $data = $this->direct_issue_report($input);
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'direct_received') {
                $data = $this->direct_received_report($input);
                $result['data']     = $data;
                $result['input']    = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'initial_inventory') {
                $data = $this->initial_inventroy_report($input);
                // dd($data['IE00356433']);
                $result['data']  = $data;
                $result['total_count']  = $data->count()??0;
                $result['input'] = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                // if (isset($input['export']) && $input['export'] == 'excel') {
                //     $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                //     $filename .= '.xlsx';
                //     return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                // }

                return response()->json($result);
            }   elseif ($input['report_type'] == 'challan_received') {
                $data = $this->challan_received_report($input, 1);
                $dataAcc = $this->challan_received_report($input, 2);
                $result['data']['fab']  = collect($data['all'])->groupBy('challan_no')->map(function($q,$key){
                    return [
                        'challan_no' => $key,
                        'items' => $q,
                        'visible' => false,
                    ];
                })->values()->all();
                $result['data']['fabCount']  = $data['count'];
                $result['data']['acc']  = collect($dataAcc['all'])->groupBy('challan_no')->map(function($q,$key){
                    return [
                        'challan_no' => $key,
                        'items' => $q,
                        'visible' => false,
                    ];
                })->values()->all();
                $result['data']['accCount']  = $dataAcc['count'];
                $result['total_count']  = [$data['count'], $dataAcc['count']];
                $result['input'] = $input;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
                // if (isset($input['export']) && $input['export'] == 'excel') {
                //     $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                //     $filename .= '.xlsx';
                //     return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                // }

                return response()->json($result);
            }

            $urldata = http_build_query($input) . "\n";
            $input['columns']  = collect($input['columns'])->sortBy('sl');

            $result['input']    = $input;

            $result['url_data'] = url("/store_inventory/reports/builder?$urldata&export=excel");
            if (isset($input['export']) && $input['export'] == 'excel') {
                $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                $filename .= '.xlsx';

                return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
            }
        } catch (\Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
        }

        return response()->json($result);
    }

    public function erpStock($input)
    {   
        $styles = style_by_id();  
        $query = DB::table("mbm_store_inventory.st_stocks as s")
                        ->select(
                            "hu.hr_unit_short_name as unit","o.mr_style_stl_id",
                            "s.item_id", "i.item_name", "i.item_code", "i.mcat_id", "o.order_code as order", "c.clr_name as color", 
                            "a.art_name as article", "by.b_shortname as buyer", "s.garment_qty", "s.thread_brand", 
                            "u.measurement_short_name as uom", "s.item_type", "s.acc_type", "s.issued_stock",
                            's.order_id', 's.item_id', DB::raw('SUM(receive_qty) as receive_qty'), DB::raw('SUM(receive_stock) as receive_stock'), 
                            DB::raw('SUM(qty) as inventory_qty'), DB::raw('SUM(stock) as stock_qty'), 
                            DB::raw('SUM(leftover_qty) as leftover_stock'),
                            DB::raw('SUM(issued_qty) as issue_qty'),
                            DB::raw('MAX(approved_consumption) as issue_consumption'),)
                        ->leftJoin("mr_cat_item as i", "i.id", "s.item_id")
                        ->leftJoin("mr_order_entry as o", "o.order_id", "s.order_id")
                        ->leftJoin("mr_material_color as c", "c.clr_id", "s.clr_id")
                        ->leftJoin("mr_article as a", "a.id", "s.art_id")
                        ->leftJoin("mr_buyer as by", "by.b_id", "o.mr_buyer_b_id")
                        ->leftJoin("uom as u", "u.id", "s.uom_id")
                        ->join("hr_unit as hu", "hu.hr_unit_id", "s.unit_id")
                        ->when(isset($input['unit']) && count($input['unit']) > 0, function ($q) use ($input) {
                            $q->whereIn('hu.hr_unit_short_name', $input['unit']);
                        })
                        ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                            $q->whereIn('o.mr_buyer_b_id', $input['buyer']);
                        })
                        ->when(isset($input['order']),function($q) use ($input){
                            $q->where('s.order_id', "=", $input['order']);
                        })
                        ->when(isset($input['category']),function($q) use ($input){
                            if($input['category'] == 1){
                                $q->where('i.mcat_id', "=", 1);
                            } elseif ($input['category'] == 2){
                                $q->where('i.mcat_id', ">", 1);
                            }
                        })
                        ->groupBy('s.order_id','s.item_id')
                        ->get();
        $query->transform(function ($item) use ($styles) {
            $styleId = $item->mr_style_stl_id;
            $item->style = isset($styles[$styleId]) ? $styles[$styleId]['stl_no'] : null;
            return $item;
        });                
        return $query;
    }

    public function challan_received_report($input, $itemType)
    {
        $query = DB::table('mbm_store_inventory.gate_in AS gi')
            ->select(
                'gi.id',
                'gi.mr_cat_id',
                'u.hr_unit_short_name',
                'gi.receive_date',
                'gi.receiver_unit_id',
                'gi.gate_in_code',
                'msu.sup_name',
                'mb.b_shortname',
                'gi.challan_no',
                DB::raw('CASE WHEN gi.direct_status = 0 THEN "Commercial" ELSE "Direct" END AS direct_status'),
                'ms.stl_no',
                'pi.pi_no',
                'bm.lc_number',
                'moe.order_code',
                'moe.order_delivery_date',
                'cf.file_no',
                'mc.clr_name',
                'ma.art_name',
                DB::raw("COALESCE(mci.item_name, 'Fabric') as item_name"),
                'mci.description',
                'gi.package',
                'uom.measurement_short_name as pkg_uom',
                'gid.receive_qty',
                'gid.gate_in_id',
                'gid.clr_id',
                DB::raw('(SELECT ROUND(SUM(sif.inv_yds), 2) FROM mbm_store_inventory.st_inspection_fabric as sif LEFT JOIN mbm_store_inventory.st_inspection_master as sim ON sim.id = sif.inspection_id WHERE sim.gi_id = gi.id AND sif.clr_id = gid.clr_id AND sif.order_id = gid.order_id) as challan_qty'),
                DB::raw('(SELECT COUNT(sif.id) FROM mbm_store_inventory.st_inspection_fabric as sif LEFT JOIN mbm_store_inventory.st_inspection_master as sim ON sim.id = sif.inspection_id WHERE sim.gi_id = gi.id) as roll_count'),
                DB::raw('(SELECT SUM(sad.receive_qty) FROM mbm_store_inventory.st_accessories_details AS sad WHERE sad.gate_in_id = gi.id AND sad.clr_id = gid.clr_id) AS acc_received')
            )
            ->leftJoin('mbm_store_inventory.gate_in_details AS gid', 'gid.gate_in_id', '=', 'gi.id')
            ->leftJoin('mbmcomm.import_master AS im', 'im.id', '=', 'gi.import_master_id')
            ->leftJoin('mbm_store_inventory.st_inspection_master AS sim', 'sim.gi_id', '=', 'gi.id')
            ->leftJoin('mbmcomm.btb_master AS bm', 'bm.id', '=', 'im.btb_master_id')
            ->leftJoin('mr_order_entry AS moe', 'moe.order_id', '=', 'gid.order_id')
            ->leftJoin('uom', 'uom.id', '=', 'gi.pkg_uom_id')
            ->leftJoin('mr_material_color AS mc', 'mc.clr_id', '=', 'gid.clr_id')
            ->leftJoin('mr_article AS ma', 'ma.id', '=', 'gid.art_id')
            ->leftJoin('cm_file AS cf', 'cf.id', '=', 'bm.file_id')
            ->leftJoin('mr_cat_item AS mci', 'mci.id', '=', 'gid.mr_cat_item_id')
            ->leftJoin('mr_style AS ms', 'ms.stl_id', '=', 'gid.stl_id')
            ->leftJoin('mr_supplier AS msu', 'msu.sup_id', '=', 'gi.mr_supplier_id')
            ->leftJoin('mr_buyer AS mb', 'mb.b_id', '=', 'gi.mr_buyer_b_id')
            ->leftJoin('cm_pi_master AS pi', 'pi.id', '=', 'gid.pi_id')
            ->leftJoin('hr_unit AS u', 'u.hr_unit_id', '=', 'gi.unit_id')
            ->where('gi.mr_cat_id', $itemType)
            ->when(isset($input['challans']), function ($query) use ($input) {
                return $query->where('gi.id', $input['challans']);
            })
            ->when(isset($input['unit']), function ($query) use ($input) {
                return $query->whereIn('gi.receiver_unit_id', $input['unit']);
            });

            if (isset($input['from_date']) && isset($input['to_date'])) {
                $fromDate = $input['from_date'].' 00:00:01';
                $toDate = $input['to_date'].' 23:59:59';
                $query->whereBetween('gi.created_at',[ $fromDate, $toDate]);
            }
            $result['all'] = $query->get();
            $result['count'] = collect($result['all'])->groupBy('id')->count();
        return $result;
    }

    public function accessories_status_report($input)
    {
        $inspection_master = DB::table('mbm_store_inventory.st_inspection_master as m')
        ->leftJoin('mbm_store_inventory.gate_in AS g', 'm.gi_id', 'g.id')
            ->leftJoin('mr_style AS s', 'g.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mr_supplier AS sp', 'g.mr_supplier_id', 'sp.sup_id')
            ->leftJoin('uom AS um', 'm.uom', 'um.id')
            ->leftJoin('hr_unit AS h', 'g.unit_id', 'h.hr_unit_id')
            ->select(
                'm.id',
                'g.challan_no',
                'g.stl_description',
                'g.construction',
                'g.direct_status',
                'g.d_gate_in_master_id',
                'm.width',
                'm.weight',
                'h.hr_unit_short_name',
                'g.inv_no',
                'g.gate_in_code',
                'g.created_at',
                's.stl_no',
                'b.b_shortname',
                'sp.sup_name',
                'm.act_qty as total_yds',
                'um.measurement_short_name as uom',
                'm.package_qty as total_rolls',
                'm.comment',
                'm.inspection_result'
            )
            ->where([['g.id', $input['challans']], ['m.type', 2]])
            ->get();
        $st_accessories_info = DB::table(
            "mbm_store_inventory.st_accessories_inspection as a"
        )
            ->leftJoin(
                "mbm_store_inventory.gate_in_details as gd",
                "a.gi_child_id",
                "gd.id"
            )
            ->leftJoin("mbm_store_inventory.gate_in as g", "g.id", "gd.gate_in_id")
            ->leftJoin(
                "mr_order_entry as ord",
                "ord.order_id",
                "gd.order_id"
            )
            ->leftJoin(
                "mr_style as stl",
                "stl.stl_id",
                "ord.mr_style_stl_id"
            )
            ->whereIn('a.inspection_id', $inspection_master->pluck('id'))
            ->select(
                "a.id",
                "a.inspection_id",
                "a.nc_inspection_result as nc_inspection_result_status",
                "a.inspection_result as inspection_result_status",
                "a.acc_code",
                "a.id as st_inspection_id",
                "gd.clr_id",
                "gd.id as gate_in_details_id",
                "g.id as gate_in_id",
                "a.acc_code",
                "a.nc_status",
                "a.inspection_result",
                "a.nc_inspection_result",
                "a.checked_qty",
                "a.one_pt_five_status",
                "gd.receive_qty",
                "gd.order_id",
                "gd.mr_cat_item_id",
                "gd.import_child_pi_qty as pi_qty",
                "g.mr_supplier_id",
                "stl.stl_no",
                "g.mr_buyer_b_id",
                "g.challan_no",
                "ord.mr_style_stl_id",
            )
            ->orderByDesc("st_inspection_id")
            ->get();
        foreach ($inspection_master as $ins_master) {
            $st_acc_info = $st_accessories_info->where('inspection_id', $ins_master->id);
            $ins_master->total_pi_qty = $st_acc_info->sum('pi_qty');
            $ins_master->total_receive_qty = $st_acc_info->sum('receive_qty');
            $ins_master->total_final_qty = $st_acc_info->where('inspection_result', 1)->where('nc_inspection_result', '!=', 1)->sum('receive_qty') +
            $st_acc_info->where('nc_inspection_result', 1)->where('inspection_result', '!=', 1)->sum('receive_qty') +
            $st_acc_info->where('nc_inspection_result', 1)->where('inspection_result', 1)->sum('receive_qty');
        }
        return $inspection_master;
    }

    public function erp_issue_report($input)
    {
        $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : '';
        $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : '';
        // dd($from_date, $to_date);
        $query = DB::table('mbm_store_inventory.st_issue_details as sid')
            ->leftJoin('mbm_store_inventory.st_issue as si','sid.issue_id', 'si.id')
            ->leftJoin('mr_order_entry as o', 'sid.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
             ->selectRaw("s.stl_no,o.order_code,sid.qty, sid.stock,DATE_FORMAT(si.issue_date,'%d-%b-%y') as issue_date,
             CASE WHEN si.type = 1 THEN 'FABRIC' ELSE 'ACCESSORIES' END as category,
             CONCAT(sid.order_id,'_',CONCAT(sid.item_id,'_',REPLACE(DATE_FORMAT(si.issue_date,'%d-%b-%y'),'-','_'))) as item_date, si.issue_no, sid.approved_consumption, sid.clr_id, si.created_by, sid.uom_id, sid.item_id, si.buyer_id, si.unit_id, si.id")
            ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                $q->whereIn('si.unit_id', $input['unit']);
            })
            ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
                $q->whereIn('si.buyer_id', $input['buyers']);
            })
            ->when(isset($input['styles']) && count($input['styles']), function ($q) use ($input) {
                $q->whereIn('o.mr_style_stl_id', $input['styles']);
            })
            ->when(isset($input['orders']) && count($input['orders']), function ($q) use ($input) {
                $q->whereIn('sid.order_id', $input['orders']);
            })
            ->when(isset($input['items']) && count($input['items']), function ($q) use ($input) {
                $q->whereIn('sid.item_id', $input['items']);
            })
            ->when($from_date && $to_date, function ($q) use ($from_date,$to_date) {
                $q->whereBetween('si.issue_date', [$from_date,$to_date]);
            })
            ->orderBy('sid.id','asc')
            ->get();
        $getUserId = collect($query)->pluck('created_by')->unique();
        $users = DB::table('users')->select('id', 'name', 'associate_id')->whereIn('id', $getUserId)->get()->keyBy('id');
        $getColor = material_color_by_id();
        $getUnit = unit_by_id();
        $getUom = uom_by_id();
        $getItem = item_by_id();
        $getBuyer = buyer_by_id();
        $data = collect($query)->map(function($q)use($users, $getColor, $getUom, $getUnit, $getItem, $getBuyer){
            $q->issue_by = $users[$q->created_by]->name??'';
            $q->associate_id = $users[$q->created_by]->associate_id??'';
            $q->unit_name = $getUnit[$q->unit_id]['hr_unit_short_name']??'';
            $q->b_name = $getBuyer[$q->buyer_id]->b_name??'';
            $q->uom = $getUom[$q->uom_id]->measurement_short_name??'';
            $q->item_name = $getItem[$q->item_id]->item_name??'';
            $q->clr_name = $getColor[$q->clr_id]->clr_name??'';
            $q->qty = ($q->qty+$q->stock);
            unset($q->clr_id, $q->created_by, $q->uom_id, $q->item_id, $q->buyer_id, $q->unit_id);
            return $q;
        });
        // dd($data);
        /*if(!$query->isEmpty())
        {
            $data = collect($query)->groupBy('item_date')->map(function($q){
                $item_data = collect($q)->first();
                return (Object)[
                    "unit_name" =>  $item_data->unit_name,
                    "b_name" =>  $item_data->b_name,
                    "stl_no" =>  $item_data->stl_no,
                    "order_code" =>  $item_data->order_code,
                    "item_name" =>  $item_data->item_name,
                    "qty" => collect($q)->sum('qty'),
                    "uom" =>  $item_data->uom,
                    "issue_date" =>  $item_data->issue_date,
                    "category" => $item_data->category
                ];
            })->values();
        }*/
        return [
            'values' => $data,
            'total_qty' => collect($data)->sum('qty')??0,
        ];
    }

    public function erp_received_report($input)
    {
        $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : '';
        $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : '';
        $query = DB::table('mbm_store_inventory.st_inventory as si')
             ->leftJoin('mr_order_entry as o', 'si.order_id', 'o.order_id')
             ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
             ->leftJoin('mr_buyer as b', 'o.mr_buyer_b_id','b.b_id')
             ->leftJoin('mbm_store_inventory.st_warehouse as w', 'si.ware_house_id','w.id')
             ->leftJoin('hr_unit as u', 'w.unit_id','u.hr_unit_id')
             ->leftJoin('mr_cat_item as mci','si.item_id','mci.id')
             ->leftJoin('uom','si.uom_id','uom.id')
             ->selectRaw("u.hr_unit_short_name as unit_name,b.b_name,s.stl_no,o.order_code,mci.item_name,si.qty,
             uom.measurement_short_name as uom,DATE_FORMAT(si.created_at,'%d-%b-%y') as receive_date,si.inspection_type as category,
             CONCAT(si.order_id,'_',CONCAT(si.item_id,'_',REPLACE(DATE_FORMAT(si.created_at,'%d-%b-%y'),'-','_'))) as item_date")
             ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                $q->whereIn('w.unit_id', $input['unit']);
            })
             ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
                $q->whereIn('o.mr_buyer_b_id', $input['buyers']);
            })
             ->when(isset($input['styles']) && count($input['styles']), function ($q) use ($input) {
                $q->whereIn('o.mr_style_stl_id', $input['styles']);
            })
             ->when(isset($input['orders']) && count($input['orders']), function ($q) use ($input) {
                $q->whereIn('si.order_id', $input['orders']);
            })
             ->when(isset($input['items']) && count($input['items']), function ($q) use ($input) {
                $q->whereIn('si.item_id', $input['items']);
            })
             ->when($from_date && $to_date, function ($q) use ($from_date,$to_date) {
                $q->whereBetween('si.created_at', [$from_date.' 00:00:01',$to_date.' 23:59:59']);
            })
            ->orderBy('si.id','asc')
            ->get();
        
        $data = collect([]);
        if(!$query->isEmpty())
        {
            $data = collect($query)->groupBy('item_date')->map(function($q){
                $item_data = collect($q)->first();
                return (Object)[
                    "unit_name" =>  $item_data->unit_name,
                    "b_name" =>  $item_data->b_name,
                    "stl_no" =>  $item_data->stl_no,
                    "order_code" =>  $item_data->order_code,
                    "item_name" =>  $item_data->item_name,
                    "qty" => collect($q)->sum('qty'),
                    "uom" =>  $item_data->uom,
                    "receive_date" =>  $item_data->receive_date,
                    "category" => $item_data->category
                ];
            })->values();
        }
        return $data;
    }

    public function direct_issue_report($input)
    {

        $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : '';
        $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : '';
        $query = DB::table('st_dir_issue_details as sid')
             ->leftJoin('st_dir_issue as si','sid.issue_id', 'si.id')
             ->leftJoin('mr_order_entry as o', 'si.order_id', 'o.order_id')
             ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
             ->leftJoin('mr_buyer as b', 'si.buyer_id','b.b_id')
             ->leftJoin('hr_unit as u', 'si.unit_id','u.hr_unit_id')
             ->selectRaw("u.hr_unit_short_name as unit_name,b.b_name,s.stl_no,o.order_code,sid.item_name,sid.issue_qty as qty,
             sid.uom,DATE_FORMAT(si.issue_date,'%d-%b-%y') as issue_date,
             CONCAT(si.order_id,'_',CONCAT(REPLACE(sid.item_name,'','_'),'_',REPLACE(DATE_FORMAT(si.issue_date,'%d-%b-%y'),'-','_'))) as item_date")
             ->whereIn('si.type',[1,2])
             ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                $q->whereIn('si.unit_id', $input['unit']);
            })
             ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
                $q->whereIn('si.buyer_id', $input['buyers']);
            })
             ->when(isset($input['styles']) && count($input['styles']), function ($q) use ($input) {
                $q->whereIn('o.mr_style_stl_id', $input['styles']);
            })
             ->when(isset($input['orders']) && count($input['orders']), function ($q) use ($input) {
                $q->whereIn('si.order_id', $input['orders']);
            })
            //  ->when(isset($input['items']) && count($input['items']), function ($q) use ($input) {
            //     $q->whereIn('sid.item_id', $input['items']);
            // })
             ->when($from_date && $to_date, function ($q) use ($from_date,$to_date) {
                $q->whereBetween('si.issue_date', [$from_date,$to_date]);
            })
            ->orderBy('sid.id','asc')
            ->get();
        $data = collect([]);
        if(!$query->isEmpty())
        {
            $data = collect($query)->groupBy('item_date')->map(function($q){
                $item_data = collect($q)->first();
                return (Object)[
                    "unit_name" =>  $item_data->unit_name,
                    "b_name" =>  $item_data->b_name,
                    "stl_no" =>  $item_data->stl_no,
                    "order_code" =>  $item_data->order_code,
                    "item_name" =>  $item_data->item_name,
                    "qty" => collect($q)->sum('qty'),
                    "uom" =>  $item_data->uom,
                    "issue_date" =>  $item_data->issue_date
                ];
            })->values();
        }
        return $data;
    }

    public function direct_received_report($input)
    {

        $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : '';
        $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : '';
        $query = DB::table('st_dir_material_rcv as si')
             ->leftJoin('mr_buyer as b', 'si.mr_buyer_id','b.b_id')
             ->leftJoin('hr_unit as u', 'si.hr_unit_id','u.hr_unit_id')
             ->selectRaw("u.hr_unit_short_name as unit_name,b.b_name,si.mr_style_no as stl_no,si.mr_order_no as order_code,si.item_name,si.quantity as qty,
             si.uom,DATE_FORMAT(si.created_at,'%d-%b-%y') as receive_date,
             CASE WHEN si.category = 1 THEN 'FABRIC' ELSE 'ACCESSORIES' END as category,
             CONCAT(si.mr_order_no,'_',CONCAT(REPLACE(si.item_name,'','_'),'_',REPLACE(DATE_FORMAT(si.created_at,'%d-%b-%y'),'-','_'))) as item_date")
             ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                $q->whereIn('si.hr_unit_id', $input['unit']);
            })
             ->when(isset($input['buyers']) && count($input['buyers']), function ($q) use ($input) {
                $q->whereIn('si.mr_buyer_id', $input['buyers']);
            })
            //  ->when(isset($input['styles']) && count($input['styles']), function ($q) use ($input) {
            //     $q->whereIn('o.mr_style_stl_id', $input['styles']);
            // })
            //  ->when(isset($input['orders']) && count($input['orders']), function ($q) use ($input) {
            //     $q->whereIn('si.order_id', $input['orders']);
            // })
            //  ->when(isset($input['items']) && count($input['items']), function ($q) use ($input) {
            //     $q->whereIn('sid.item_id', $input['items']);
            // })
             ->when($from_date && $to_date, function ($q) use ($from_date,$to_date) {
                $q->whereBetween('si.created_at', [$from_date.' 00:00:01',$to_date.' 23:59:59']);
            })
            ->orderBy('si.id','asc')
            ->get();
        $data = collect([]);
        if(!$query->isEmpty())
        {
            $data = collect($query)->groupBy('item_date')->map(function($q){
                $item_data = collect($q)->first();
                return (Object)[
                    "unit_name" =>  $item_data->unit_name,
                    "b_name" =>  $item_data->b_name,
                    "stl_no" =>  $item_data->stl_no,
                    "order_code" =>  $item_data->order_code,
                    "item_name" =>  $item_data->item_name,
                    "qty" => collect($q)->sum('qty'),
                    "uom" =>  $item_data->uom,
                    "receive_date" =>  $item_data->receive_date,
                    "category" => $item_data->category
                ];
            })->values();
        }
        return $data;
    }

    public function four_point_inspection_report($input)
    {
        $from_date = $to_date = '';
        if(isset($input['from_date']) && !empty($input['from_date']))
        {
            $from_date = $input['from_date'];
        }

        if(isset($input['to_date']) && !empty($input['to_date']))
        {
            $to_date = $input['to_date'];
        }

        $inspection_master = DB::table('mbm_store_inventory.st_inspection_master as m')
                                ->leftJoin('mbm_store_inventory.gate_in AS g', 'm.gi_id', 'g.id')
                                // ->leftJoin('mbmcomm.import_master AS im', 'g.import_master_id', 'im.id')
                                ->leftJoin('mr_style AS s', 'g.mr_style_stl_id', 's.stl_id')
                                ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
                                ->leftJoin('mr_supplier AS sp', 'g.mr_supplier_id', 'sp.sup_id')
                                ->leftJoin('uom AS um', 'm.uom', 'um.id')
                                ->leftJoin('hr_unit AS h', 'g.unit_id', 'h.hr_unit_id')
                                ->select('m.id','g.challan_no','g.stl_description','g.construction', 'g.direct_status', 'g.d_gate_in_master_id', 'g.unit_id','m.width','m.weight','h.hr_unit_name',
                                'g.inv_no','s.stl_no','b.b_shortname','sp.sup_name',
                                'm.act_qty as total_yds','um.measurement_short_name as uom','m.package_qty as total_rolls','m.comment','m.inspection_result')
                                ->where([['g.id',$input['challans']],['m.type',1]]);

        $inspection_master = $inspection_master->first();

        // if (isset($input['clr_id'])) {
        //     $input['clr_id'] = explode('-', $input['clr_id']);
        // }

        $fabric_inspection = DB::table('mbm_store_inventory.st_inspection_fabric as f')
                                ->leftJoin('mr_material_color as c','f.reference_clr_id','c.clr_id')
                                ->leftJoin('users as u','f.inspected_by','u.id')
                                ->leftJoin('mr_style as st','f.stl_id','st.stl_id')
                                ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'gid.id', 'f.gi_child_id')
                                ->leftJoin('cm_pi_details as cpd', 'cpd.id', 'gid.cm_pi_details_id')
                                ->leftJoin('mr_article as art', 'art.id', 'cpd.art_id')
                                // ->leftJoin('users', 'users.id', 'f.inspected_by')
                                ->select('st.stl_no', 'art.art_name', 'art.composition', 'art.construction', 'f.id','f.roll_no', 'f.sup_roll_no', 'f.inv_width','f.remarks',
                                DB::raw("( f.fabric_width_first + f.fabric_width_middle + fabric_width_last ) / 3 as fabric_width_avg"),
                                // 'f.fabric_width as act_width',
                                DB::raw("CASE WHEN f.act_width = '' THEN f.inv_width ELSE f.act_width END as act_width"),
                                // 'f.act_width',
                                'f.lot_no','f.inv_yds',
                                DB::raw("CASE WHEN f.act_yds = '' THEN f.fabric_length ELSE f.act_yds END as act_yds"),
                                // 'f.act_yds',
                                'c.clr_id', 'c.clr_name', 'c.clr_code', 'c.clr_addt_name', 'u.name as inspected_by','st.stl_no','f.fabric_width_first','f.fabric_width_middle','f.fabric_width_last',
                                DB::raw("CASE WHEN f.inspection_status = '2' THEN 'Complete'
                                WHEN f.inspection_status = '1' THEN 'Processing' ELSE '' END AS inspection_status_text"),'f.inspection_status',
                                'f.total_point','f.avg_point',
                                'f.inspection_id','f.inspection_date','f.fabric_length','f.total_first_pt','f.total_second_pt','f.total_third_pt','f.total_fourth_pt', 'st_inspection_result_id', 'f.comment_four_point')
                                ->where('f.inspection_id', $inspection_master->id)
                                // ->where('f.inspection_status', 1)
                                // ->where([['f.inspection_id',$inspection_master->id],['f.inspection_status',1]])
                                ->when($from_date && $to_date,function($q) use ($from_date,$to_date){
                                    $q->whereBetween('f.inspection_date',[$from_date,$to_date]);
                                })
                                ->when(isset($input['clr_id']), function ($q) use ($input) {
                                    $q->where('f.reference_clr_id', $input['clr_id']);
                                })
                                ->when(isset($input['art_id']) && $input['art_id'] != '', function ($q) use ($input) {
                                    $q->where('cpd.art_id', $input['art_id']);
                                });
        if (isset($input['clr_id'])) {
            $colorWiseRollCount = $fabric_inspection->get()->count();
            $colorWiseYds = collect($fabric_inspection->get())->sum('inv_yds');
        }

        $fabric_inspection = $fabric_inspection->where('f.inspection_status', 1)->orderBy('inspection_date', 'ASC')->get();
        // dd($fabric_inspection);
        // if (is_null($fabric_inspection))
        if ($fabric_inspection->count() == 0) {
            throw new UserDisplayableException("This color not yet inspected!");
        }

        $firstInspectionDate = $fabric_inspection->first()->inspection_date;
        $styles = implode(', ', array_unique($fabric_inspection->filter(function($item) { return !is_null($item); })->pluck('stl_no')->toArray()));
        $composition = implode(', ', array_unique($fabric_inspection->pluck('composition')->filter(function($item) { return !is_null($item); })->toArray()));
        $construction = implode(', ', array_unique($fabric_inspection->pluck('construction')->filter(function($item) { return !is_null($item); })->toArray()));

        $inspectedColors = array_unique($fabric_inspection->pluck('clr_id')->toArray());
        $inspectedClrs = [];
        collect($inspectedColors)->map(function($clrs) use (&$inspectedClrs) {
            $inspectedClrs[] = $clrs;
        })->toArray();
        unset($inspectedColors);

        $resultIds = array_unique($fabric_inspection->pluck('st_inspection_result_id')->toArray());

        $results = DB::table('mbm_store_inventory.st_inspection_results as r')
                        ->select("r.id", "r.clr_id",
                        "c.clr_name", "c.clr_code", "c.clr_addt_name",
                        "r.notes", "r.is_passed", "r.binable", DB::raw("CASE WHEN r.binable = 1 THEN 'binable' ELSE 'non binable' END as binable_status"), DB::raw("CASE WHEN `is_passed` = 1 THEN 'Pass' ELSE 'Fail' END result"))
                        ->join("mr_material_color as c", "c.clr_id", "r.clr_id")
                        ->whereIn("r.id", $resultIds)
                        ->get()->keyBy("clr_id")->map(function($result) {
                            return collect($result)->toArray();
                        })->toArray();

        $inspectedResultClrs = collect($results)->pluck('clr_id')->toArray();

        $resultsNeeds2BGeneratedByClrs = array_merge(array_diff($inspectedClrs, $inspectedResultClrs), array_diff($inspectedResultClrs, $inspectedClrs));

        unset($inspectedClrs);
        unset($inspectedResultClrs);

        $_tmp_results = [];

        collect($resultsNeeds2BGeneratedByClrs)->map(function($clr) use ($fabric_inspection, $inspection_master, &$_tmp_results) {
            $clrWiseInspections = $fabric_inspection->where('clr_id', $clr);

            if(!$clrWiseInspections->isEmpty()) {
                $total_defect_points = collect($clrWiseInspections)->sum('total_point');
                $total_inspected_yds = collect($clrWiseInspections)->sum('inv_yds');
                $total_inspected_rolls = collect($clrWiseInspections)->count();

                $tActWidth = collect($clrWiseInspections)->where('act_width', '!=', '')->sum('act_width') ?? 0;
                if($tActWidth > 0) {
                    $total_avg_width = number_format((collect($clrWiseInspections)->where('act_width', '!=', '')->sum('act_width')/$total_inspected_rolls),2,'.','');
                } else {
                    $total_avg_width = number_format((collect($clrWiseInspections)->where('inv_width', '!=', '')->sum('inv_width')/$total_inspected_rolls),2,'.','');
                }

                if ((float)$tActWidth == 0 && (float)$total_avg_width == 0) {
                    throw new UserDisplayableException('Either actual width or supplier width is missing on initial inventory headcut option. Please mention atleast one for further proceed.');
                }

                $total_point = number_format(($total_defect_points * 3600) / ($total_inspected_yds * $total_avg_width),2,'.','');

                $defect_points = DB::table('mbm_store_inventory.st_defect_point')
                ->select('id','name')->where('status',1)->orderBy('id','asc')->get();

                $fabric_defects = collect(DB::table('mbm_store_inventory.st_inspection_fabric_defect')
                                        ->selectRaw('id, inspection_id, ins_fab_id, defect_point_id, first_point,
                                                    second_point, third_point, fourth_point')
                                        ->whereIn('ins_fab_id',collect($clrWiseInspections)->pluck('id')->all())
                                        ->orderBy('id','asc')
                                        ->get())->groupBy('ins_fab_id');

                $clrWiseInspections = collect($clrWiseInspections)->map(function($q) use ($defect_points,$fabric_defects) {
                                            $fabric_defect_points = isset($fabric_defects[$q->id]) ? collect($fabric_defects[$q->id])->groupBy('defect_point_id') : [];
                                            $q->defect_points = collect($defect_points)->map(function($d) use ($fabric_defect_points){
                                                $dp = (object)[];
                                                $fdp = isset($fabric_defect_points[$d->id]) ? collect($fabric_defect_points[$d->id][0])->all() : [];
                                                $dp->id = $d->id;
                                                $dp->name = $d->name;
                                                $dp->first_point = isset($fdp['first_point']) ? $fdp['first_point'] : '';
                                                $dp->second_point = isset($fdp['second_point']) ? $fdp['second_point'] : '';
                                                $dp->third_point = isset($fdp['third_point']) ? $fdp['third_point'] : '';
                                                $dp->fourth_point = isset($fdp['fourth_point']) ? $fdp['fourth_point'] : '';
                                                return $dp;
                                            })->values()->all();

                                            return $q;
                                        })->values()->all();

                $comment = '';
                $roll_comment = '';
                $defect_fabric_roll = collect($clrWiseInspections)->where('avg_point', '>', 24)->sortByDesc('avg_point');

                if(count($defect_fabric_roll) > 0) {
                    $highest_defect_fabric_roll = $defect_fabric_roll->first();

                    if(!empty($highest_defect_fabric_roll)) {
                        $four_points = [
                            'first_point' => $highest_defect_fabric_roll->total_first_pt,
                            'second_point' => $highest_defect_fabric_roll->total_second_pt,
                            'third_point' => $highest_defect_fabric_roll->total_third_pt,
                            'fourth_point' =>  $highest_defect_fabric_roll->total_fourth_pt,
                        ];

                        $highest_point =  array_keys($four_points, max($four_points));
                        $defect_names  = rtrim(implode(', ',collect($highest_defect_fabric_roll->defect_points)->where($highest_point[0],'<>',0)->pluck('name')->all()),',');
                        $roll_comment = "Because Roll No. ".$highest_defect_fabric_roll->roll_no." fail for $defect_names defect problem.";
                    }
                }

                $resultQuery = DB::table('mbm_store_inventory.st_inspection_results')
                                    ->where('st_inspection_id', $inspection_master->id)
                                    ->where('clr_id', $clr);
                $clrs = material_color_by_id();

                $clrName = isset($clrs[$clr]) ? $clrs[$clr]->clr_name : '';
                $clrAddtName = isset($clrs[$clr]) ? $clrs[$clr]->clr_addt_name : '';
                $clrCode = isset($clrs[$clr]) ? $clrs[$clr]->clr_code : '';

                $_tmp_results[$clr] = ['clr_id' => $clr, 'clr_name' => $clrName, 'clr_addt_name' => $clrAddtName, 'clr_code' => $clrCode];

                if (!$resultQuery->exists()) {
                    if($total_point > 18) { // fail
                        $comment = "As per four point inspection system fail. ".$roll_comment;

                        $_tmp_results[$clr]['notes'] = $comment;
                        $_tmp_results[$clr]['is_passed'] = 0;
                        $_tmp_results[$clr]['st_inspection_id'] = $inspection_master->id;
                        $_tmp_results[$clr]['binable'] = false;
                    } else { // pass
                        $comment = "As per four point inspection system pass. ".$roll_comment;

                        $_tmp_results[$clr]['notes'] = $comment;
                        $_tmp_results[$clr]['is_passed'] = 1;
                        $_tmp_results[$clr]['st_inspection_id'] = $inspection_master->id;
                        $_tmp_results[$clr]['binable'] = false;
                    }
                }
            }
        });

        $results = array_merge($results, $_tmp_results);

        // if (count($results) > 0) {
        //     $data['results'] = $results;
        //     $clrIds = array_unique($fabric_inspection->pluck('clr_id')->toArray());
        //     foreach($clrIds as $clrId) {
        //         $data['results'][$clrId] = !isset($results[$clrId]) ? [] : $results[$clrId];
        //     }
        // } else {
        //     if (isset($input['clr_id'])) {
        //         $data['results'][$input['clr_id']] = [];
        //     } else {
        //         $clrIds = array_unique($fabric_inspection->pluck('clr_id')->toArray());
        //         foreach($clrIds as $clrId) {
        //             $data['results'][$clrId] = [];
        //         }
        //     }
        // }

        // $_results = [];
        // collect($data['results'])->map(function($result, $k) use ($fabric_inspection, &$_results) {
        //     if (count($result) == 0) {
        //         $fabricInspection = $fabric_inspection->where('clr_id', $k)->first();
        //         $result['id'] = null;
        //         $result['notes'] = null;
        //         $result['is_passed'] = null;
        //         $result['clr_id'] = $fabricInspection->clr_id;
        //         $result['clr_name'] = $fabricInspection->clr_name;
        //         $result['clr_addt_name'] = $fabricInspection->clr_addt_name;
        //         $result['result'] = "Not Generated";
        //         $result['binable'] = "N/a";
        //         $result['binable_status'] = "N/a";
        //     }
        //     $_results[] = $result;
        // });

        // $inspectableColor = [];
        // collect($_results)->map(function ($result) use (&$inspectableColor) {
        //     if (is_null($result['id'])) {
        //         $inspectableColor[] = $result['clr_id'];
        //     }
        // });

        // $data['results'] = $_results;

        $data['results'] = $results;

        $data['summary'] = [];

        $total_inspected_yds = $total_inspected_rolls = $total_point = $total_defect_points = $total_avg_width =  0;
        if(!$fabric_inspection->isEmpty())
        {
            // dd($fabric_inspection->count(), collect($fabric_inspection)->sum('inv_yds'));
            $total_defect_points = collect($fabric_inspection)->sum('total_point');
            $total_inspected_yds = collect($fabric_inspection)->sum('inv_yds');
            $total_inspected_rolls = collect($fabric_inspection)->count();

            $total_avg_width = number_format((collect($fabric_inspection)
                                // ->map(function($x) {
                                //     if ($x->act_width == '') {
                                //         $x->act_width = 0;
                                //     }
                                //     return $x;
                                // })
                                ->sum('fabric_width_avg') / $total_inspected_rolls), 2, '.', '');

            if(($total_inspected_yds * $total_avg_width) > 0 && ($total_defect_points * 3600) > 0){
                $total_point = number_format(($total_defect_points * 3600) / ($total_inspected_yds * $total_avg_width),2,'.','');
            }else{
                $total_point = 0;
            }

            $defect_points = DB::table('mbm_store_inventory.st_defect_point')
                            ->select('id','name')->where('status',1)->orderBy('id','asc')->get();

            $fabric_defects = collect(DB::table('mbm_store_inventory.st_inspection_fabric_defect')
                            ->selectRaw('id, inspection_id, ins_fab_id, defect_point_id, first_point,
                            second_point, third_point, fourth_point')
                            ->whereIn('ins_fab_id',collect($fabric_inspection)->pluck('id')->all())
                            ->orderBy('id','asc')
                            ->get())->groupBy('ins_fab_id');

            $fabric_inspection = collect($fabric_inspection)->map(function($q) use ($defect_points,$fabric_defects){
                $fabric_defect_points = isset($fabric_defects[$q->id]) ? collect($fabric_defects[$q->id])->groupBy('defect_point_id') : [];
                $q->defect_points = collect($defect_points)->map(function($d) use ($fabric_defect_points){
                    $dp = (object)[];
                    $fdp = isset($fabric_defect_points[$d->id]) ? collect($fabric_defect_points[$d->id][0])->all() : [];
                    $dp->id = $d->id;
                    $dp->name = $d->name;
                    $dp->first_point = isset($fdp['first_point']) ? $fdp['first_point'] : '';
                    $dp->second_point = isset($fdp['second_point']) ? $fdp['second_point'] : '';
                    $dp->third_point = isset($fdp['third_point']) ? $fdp['third_point'] : '';
                    $dp->fourth_point = isset($fdp['fourth_point']) ? $fdp['fourth_point'] : '';
                    return $dp;
                })->values()->all();
                return $q;
            })->values()->all();

            $comment = '';
            $roll_comment = '';
            $defect_fabric_roll = collect($fabric_inspection)->where('avg_point','>',24)->sortByDesc('avg_point');

            if(count($defect_fabric_roll) > 0)
            {
                $highest_defect_fabric_roll = $defect_fabric_roll->first();

                if(!empty($highest_defect_fabric_roll))
                {
                    $four_points = [
                        'first_point' => $highest_defect_fabric_roll->total_first_pt,
                        'second_point' => $highest_defect_fabric_roll->total_second_pt,
                        'third_point' => $highest_defect_fabric_roll->total_third_pt,
                        'fourth_point' =>  $highest_defect_fabric_roll->total_fourth_pt,
                    ];

                    $highest_point =  array_keys($four_points, max($four_points));
                    $defect_names  = rtrim(implode(', ',collect($highest_defect_fabric_roll->defect_points)->where($highest_point[0],'<>',0)->pluck('name')->all()),',');
                    $roll_comment = "Because Roll No. ".$highest_defect_fabric_roll->roll_no." fail for $defect_names defect problem.";
                }
            }

            /*if($total_point > 18)
            {
                $inspection_result = 2;
                $comment = "As per four point inspection system fail. ".$roll_comment;
                DB::table('mbm_store_inventory.st_inspection_fabric')
                ->where([['inspection_id',$inspection_master->id],['inspection_status',0]])
                ->update(['result'=>0,'status'=>2]);
            }else{
                $inspection_result = 1;
                $comment = "As per four point inspection system pass. ".$roll_comment;
                DB::table('mbm_store_inventory.st_inspection_fabric')
                ->where([['inspection_id',$inspection_master->id],['inspection_status',0]])
                ->update(['result'=>1,'status'=>1]);
            }

            $comment_update = DB::table('mbm_store_inventory.st_inspection_master')->where('id',$inspection_master->id)
                ->update(['inspection_result'=>$inspection_result,'comment' => $comment]);
            if($comment_update)
            {
                $inspection_master->comment = $comment;
            }
            $inspection_master->inspection_result = $inspection_result;*/

            // ;
            $data['summary']['total_col_grp'] = count($fabric_inspection);
            $data['summary']['total_yds'] = array_sum(array_column($fabric_inspection, 'inv_yds'));
            $data['summary']['defect_point'] = array_sum(array_column($fabric_inspection, 'total_point'));
            $data['summary']['shipment_point'] = array_sum(array_column($fabric_inspection, 'avg_point')) / count($fabric_inspection);
            $data['summary']['avg_cut_width'] = (array_sum(array_column($fabric_inspection, 'fabric_width_first')) + array_sum(array_column($fabric_inspection, 'fabric_width_middle')) + array_sum(array_column($fabric_inspection, 'fabric_width_last'))) / (3 * count($fabric_inspection));

            $fabric_inspection = array_chunk($fabric_inspection,5);

            // collect($fabric_inspection)->each(function ($chunk) {
            //     $total_yds = array_sum(array_column($chunk, 'inv_yds'));
            //     $defect_point = array_sum(array_column($chunk, 'total_point'));
            //     $shipment_point = array_sum(array_column($chunk, 'avg_point')) / count($chunk);
            //     $avg_cut_width = (array_sum(array_column($chunk, 'fabric_width_first')) + array_sum(array_column($chunk, 'fabric_width_middle')) + array_sum(array_column($chunk, 'fabric_width_last'))) / (3 * count($chunk));
            //     collect($chunk)->each(function ($row) use ($total_yds, $defect_point, $avg_cut_width, $shipment_point) {
            //         $row->total_yds = $total_yds??0;
            //         $row->defect_point = $defect_point??0;
            //         $row->avg_cut_width = $avg_cut_width??0;
            //         $row->shipment_point = $shipment_point??0;
            //     });
            // });

        } else {
            $fabric_inspection = [];
        }
        $inspection_master->fabric_inspection = $fabric_inspection;
        $inspection_master->total_inspected_yds = $total_inspected_yds;
        $inspection_master->total_inspected_rolls = $total_inspected_rolls;
        $inspection_master->total_avg_width = $total_avg_width;
        $inspection_master->total_point = $total_point;
        $inspection_master->total_defect_points = $total_defect_points;
        $data['report'] = $inspection_master;
        $data['first_inspection_date'] = $firstInspectionDate;
        $data['styles'] = $styles;
        $data['composition'] = $composition;
        $data['construction'] = $construction;

        if (isset($input['clr_id'])) {
            $data['color_wise_roll_count'] = $colorWiseRollCount;
            $data['color_wise_yds'] = $colorWiseYds;
        }

        if($from_date && $to_date) {
            $data['date'] = date('d-M-Y',strtotime($from_date)).' To '.date('d-M-Y',strtotime($to_date));
        } else {
            $data['date'] = date('d-M-Y');
        }

        return $data;
    }

    public function markAsBinable(Request $request)
    {
        DB::beginTransaction();

        try {
            $result = DB::table('mbm_store_inventory.st_inspection_results')->select("*")->where('id', $request->result_id)->first();

            if (!$result) {
                throw new UserDisplayableException('The color you are trying to mark as binable has not been process through Result Generation.');
            }

            DB::table('mbm_store_inventory.st_inspection_results')
                ->where('id', $request->result_id)
                ->update(['binable' => 1]);

            $check = DB::table('mbm_store_inventory.st_inspection_fabric')
                ->where('inspection_id', $result->st_inspection_id)
                ->where('st_inspection_result_id', $result->id)
                ->where('reference_clr_id', $result->clr_id)
                ->update(['binable' => 1]);

            // DB::rollback();
            if($check){
                $data = [];
                $data['id'] = $result->id;
                $data['notes'] = null;
                $data['is_passed'] = 1;
                $data['clr_id'] = $result->clr_id;
                $data['result'] = "Pass";
                $data['binable'] = "1";
                $data['binable_status'] = "binable";

                DB::commit();

                return response()->json(['type' => 'success', 'message' => "Mark as binable operation successful!", 'data' => $data], 200);
            }else{
                DB::rollBack();
                return response()->json(['type' => 'error', 'message' => 'failed to binable!'], 400);
            }

        } catch (\Exception $exception) {
            DB::rollBack();
            return response()->json(['type' => 'error', 'message' => $exception->getMessage()], 400);
        }
    }

    public function passThisChallan(Request $request)
    {
        // dd($request->all());
        DB::beginTransaction();
        try {
            $input = $request->all();

            if (!$request->has('result')) {
                throw new UserDisplayableException("Please request through correct button.");
            }

            if (count($request->result) == 0) {
                throw new UserDisplayableException("Invalid request, please request through correct button.");
            }

            $from_date = $to_date = '';
            if(isset($input['from_date']) && !empty($input['from_date']))
            {
                $from_date = $input['from_date'];
            }
            if(isset($input['to_date']) && !empty($input['to_date']))
            {
                $to_date = $input['to_date'];
            }

            $inspection_master = DB::table('mbm_store_inventory.st_inspection_master as m')
                                    ->leftJoin('mbm_store_inventory.gate_in AS g', 'm.gi_id', 'g.id')
                                    // ->leftJoin('mbmcomm.import_master AS im', 'g.import_master_id', 'im.id')
                                    ->leftJoin('mr_style AS s', 'g.mr_style_stl_id', 's.stl_id')
                                    ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
                                    ->leftJoin('mr_supplier AS sp', 'g.mr_supplier_id', 'sp.sup_id')
                                    ->leftJoin('uom AS um', 'm.uom', 'um.id')
                                    ->leftJoin('hr_unit AS h', 'g.unit_id', 'h.hr_unit_id')
                                    ->select('m.id','g.challan_no','g.stl_description','g.construction','m.width','m.weight','h.hr_unit_name',
                                        'g.inv_no','s.stl_no','b.b_shortname','sp.sup_name',
                                        'm.act_qty as total_yds','um.measurement_short_name as uom','m.package_qty as total_rolls','m.comment','m.inspection_result')
                                    ->where([['g.id',$input['challans']],['m.type',1]])
                                    ->first();

            $fabric_inspection_query = DB::table('mbm_store_inventory.st_inspection_fabric as f')
                                    ->leftJoin('mr_material_color as c','f.reference_clr_id','c.clr_id')
                                    ->leftJoin('users as u','f.inspected_by','u.id')
                                    ->leftJoin('mr_style as st','f.stl_id','st.stl_id')
                                    ->select('f.id','f.roll_no','f.inv_width','f.act_width','f.lot_no','f.inv_yds','f.act_yds','c.clr_id','c.clr_name','u.name','st.stl_no',
                                        DB::raw("CASE WHEN f.inspection_status = '2' THEN 'Complete'
                                WHEN f.inspection_status = '1' THEN 'Processing' ELSE '' END AS inspection_status_text"),'f.inspection_status',
                                        'f.total_point','f.avg_point',
                                        'f.inspection_id','f.inspection_date','f.fabric_length','f.total_first_pt','f.total_second_pt','f.total_third_pt','f.total_fourth_pt')
                                    // ->where([['f.inspection_id',$inspection_master->id],['f.inspection_status',1]])
                                    ->where('f.inspection_id', $inspection_master->id)
                                    ->where('f.inspection_status', 1)
                                    ->when($from_date && $to_date,function($q) use ($from_date,$to_date){
                                        $q->whereBetween('f.inspection_date',[$from_date,$to_date]);
                                    });

            if ($request->has('clr_id') && !is_null($request->clr_id)) {
                $fabric_inspection_query->where('c.clr_id', $request->clr_id);
            }

            $fabric_inspection = $fabric_inspection_query->get();

            // dd($fabric_inspection);

            $total_inspected_yds = $total_inspected_rolls = $total_point = $total_defect_points = $total_avg_width =  0;

            $result = [];

            // if (!$request->has('clr_id') || is_null($request->clr_id)) { // CHALLAN WISE
            //     $fabric_inspection_color_wise = $fabric_inspection->groupBy('clr_id');
            //     $fabric_inspection_color_wise->map(function($fabric_inspection, $key) use ($inspection_master) {
            //         // dd($key);
            //         if(!$fabric_inspection->isEmpty()) {
            //             $clr = $key;
            //             // $clr = $fabric_inspection->first()->clr_id;
            //             // dd($clr);

            //             $total_defect_points = collect($fabric_inspection)->sum('total_point');
            //             $total_inspected_yds = collect($fabric_inspection)->sum('inv_yds');
            //             $total_inspected_rolls = collect($fabric_inspection)->count();

            //             $tActWidth = collect($fabric_inspection)->where('act_width', '!=', '')->sum('act_width') ?? 0;
            //             if($tActWidth > 0) {
            //                 $total_avg_width = number_format((collect($fabric_inspection)->where('act_width', '!=', '')->sum('act_width')/$total_inspected_rolls),2,'.','');
            //             } else {
            //                 $total_avg_width = number_format((collect($fabric_inspection)->where('inv_width', '!=', '')->sum('inv_width')/$total_inspected_rolls),2,'.','');
            //             }

            //             $total_point = number_format(($total_defect_points * 3600) / ($total_inspected_yds * $total_avg_width),2,'.','');

            //             $defect_points = DB::table('mbm_store_inventory.st_defect_point')
            //                                 ->select('id','name')->where('status',1)->orderBy('id','asc')->get();

            //             $fabric_defects = collect(DB::table('mbm_store_inventory.st_inspection_fabric_defect')
            //                                         ->selectRaw('id, inspection_id, ins_fab_id, defect_point_id, first_point,
            //                                                     second_point, third_point, fourth_point')
            //                                         ->whereIn('ins_fab_id',collect($fabric_inspection)->pluck('id')->all())
            //                                         ->orderBy('id','asc')
            //                                         ->get())
            //                                 ->groupBy('ins_fab_id');

            //             $fabric_inspection = collect($fabric_inspection)->map(function($q) use ($defect_points,$fabric_defects) {
            //                 $fabric_defect_points = isset($fabric_defects[$q->id]) ? collect($fabric_defects[$q->id])->groupBy('defect_point_id') : [];
            //                 $q->defect_points = collect($defect_points)->map(function($d) use ($fabric_defect_points){
            //                     $dp = (object)[];
            //                     $fdp = isset($fabric_defect_points[$d->id]) ? collect($fabric_defect_points[$d->id][0])->all() : [];
            //                     $dp->id = $d->id;
            //                     $dp->name = $d->name;
            //                     $dp->first_point = isset($fdp['first_point']) ? $fdp['first_point'] : '';
            //                     $dp->second_point = isset($fdp['second_point']) ? $fdp['second_point'] : '';
            //                     $dp->third_point = isset($fdp['third_point']) ? $fdp['third_point'] : '';
            //                     $dp->fourth_point = isset($fdp['fourth_point']) ? $fdp['fourth_point'] : '';
            //                     return $dp;
            //                 })->values()->all();

            //                 return $q;
            //             })->values()->all();

            //             $comment = '';
            //             $roll_comment = '';
            //             $defect_fabric_roll = collect($fabric_inspection)->where('avg_point','>',24)->sortByDesc('avg_point');

            //             if(count($defect_fabric_roll) > 0) {
            //                 $highest_defect_fabric_roll = $defect_fabric_roll->first();

            //                 if(!empty($highest_defect_fabric_roll)) {
            //                     $four_points = [
            //                         'first_point' => $highest_defect_fabric_roll->total_first_pt,
            //                         'second_point' => $highest_defect_fabric_roll->total_second_pt,
            //                         'third_point' => $highest_defect_fabric_roll->total_third_pt,
            //                         'fourth_point' =>  $highest_defect_fabric_roll->total_fourth_pt,
            //                     ];

            //                     $highest_point =  array_keys($four_points, max($four_points));
            //                     $defect_names  = rtrim(implode(', ',collect($highest_defect_fabric_roll->defect_points)->where($highest_point[0],'<>',0)->pluck('name')->all()),',');
            //                     $roll_comment = "Because Roll No. ".$highest_defect_fabric_roll->roll_no." fail for $defect_names defect problem.";
            //                 }
            //             }

            //             $resultQuery = DB::table('mbm_store_inventory.st_inspection_results')
            //                                 ->where('st_inspection_id', $inspection_master->id)
            //                                 ->where('clr_id', $clr);

            //             if (!$resultQuery->exists()) {
            //                 if($total_point > 18) {
            //                     $inspection_result = 2; // fail
            //                     $comment = "As per four point inspection system fail. ".$roll_comment;

            //                     $result_id = DB::table('mbm_store_inventory.st_inspection_results')->insertGetId(
            //                         ['clr_id' => $fabric_inspection[0]->clr_id, 'notes' => $comment, 'is_passed' => false, 'st_inspection_id' => $inspection_master->id, 'binable' => false]
            //                     );

            //                     DB::table('mbm_store_inventory.st_inspection_fabric as f')
            //                         ->where('f.inspection_id', $inspection_master->id)
            //                         // ->where('f.inspection_status', 1)
            //                         ->where('f.clr_id', $clr)
            //                         // ->where([['inspection_id',$inspection_master->id],['inspection_status',0]])
            //                         ->update(['result'=>0,'status'=>2, 'binable' => false, 'st_inspection_result_id' => $result_id]);
            //                 } else {
            //                     $inspection_result = 1; // pass
            //                     $comment = "As per four point inspection system pass. ".$roll_comment;

            //                     $result_id = DB::table('mbm_store_inventory.st_inspection_results')->insertGetId(
            //                         ['clr_id' => $fabric_inspection[0]->clr_id, 'notes' => $comment, 'is_passed' => true, 'st_inspection_id' => $inspection_master->id, 'binable' => true]
            //                     );

            //                     DB::table('mbm_store_inventory.st_inspection_fabric as f')
            //                         ->where('f.inspection_id', $inspection_master->id)
            //                         // ->where('f.inspection_status', 1)
            //                         ->where('f.clr_id', $clr)
            //                         // ->where([['inspection_id',$inspection_master->id],['inspection_status',0]])
            //                         ->update(['result'=>1,'status'=>1, 'binable' => true, 'st_inspection_result_id' => $result_id ]);
            //                 }

            //                 $comment_update = DB::table('mbm_store_inventory.st_inspection_master')->where('id',$inspection_master->id)
            //                                     ->update(['inspection_result'=>$inspection_result,'comment' => $comment]);

            //                 if($comment_update) {
            //                     $inspection_master->comment = $comment;
            //                 }

            //                 $inspection_master->inspection_result = $inspection_result;
            //             }
            //         }
            //     });

            //     // $result = DB::table('mbm_store_inventory.st_inspection_results')->where('clr_id', $fabric_inspection[0]->clr_id)->where('st_inspection_id', $inspection_master->id)->first()->toArray();
            //     DB::commit();
            //     $results = DB::table('mbm_store_inventory.st_inspection_results as r')
            //             ->select("r.id", "r.clr_id",
            //             "c.clr_name", "c.clr_code", "c.clr_addt_name",
            //             "r.notes", "r.is_passed", "r.binable", DB::raw("CASE WHEN r.binable = 1 THEN 'binable' ELSE 'non binable' END as binable_status"), DB::raw("CASE WHEN `is_passed` = 1 THEN 'Pass' ELSE 'Fail' END result"))
            //             ->join("mr_material_color as c", "c.clr_id", "r.clr_id")
            //             ->where('r.st_inspection_id', $inspection_master->id)->get()->toArray();

            // } else { // COLOR WISE

                if(!$fabric_inspection->isEmpty()) {
                    $clr = $request->result['clr_id'];

                //    dd($fabric_inspection);
                    $total_defect_points = collect($fabric_inspection)->sum('total_point');
                    $total_inspected_yds = collect($fabric_inspection)->sum('inv_yds');
                    $total_inspected_rolls = collect($fabric_inspection)->count();
                    // dd($total_inspected_rolls);

                    $tActWidth = collect($fabric_inspection)->where('act_width', '!=', '')->sum('act_width') ?? 0;
                    if($tActWidth > 0) {
                        $total_avg_width = number_format((collect($fabric_inspection)->where('act_width', '!=', '')->sum('act_width')/$total_inspected_rolls),2,'.','');
                    } else {
                        $total_avg_width = number_format((collect($fabric_inspection)->where('inv_width', '!=', '')->sum('inv_width')/$total_inspected_rolls),2,'.','');
                    }
                    // dd($total_avg_width);
                    // dd(($total_defect_points * 3600),$total_inspected_yds,(collect($fabric_inspection)->sum('act_width')/$total_inspected_rolls));
                    // dd($total_defect_points, $total_inspected_yds, $total_avg_width);
                    $total_point = number_format(($total_defect_points * 3600) / ($total_inspected_yds * $total_avg_width),2,'.','');
                    // dd("hi");
                    $defect_points = DB::table('mbm_store_inventory.st_defect_point')
                        ->select('id','name')->where('status',1)->orderBy('id','asc')->get();

                    $fabric_defects = collect(DB::table('mbm_store_inventory.st_inspection_fabric_defect')
                                        ->selectRaw('id, inspection_id, ins_fab_id, defect_point_id, first_point,
                                                    second_point, third_point, fourth_point')
                                        ->whereIn('ins_fab_id',collect($fabric_inspection)->pluck('id')->all())
                                        ->orderBy('id','asc')
                                        ->get())->groupBy('ins_fab_id');
                    // dd($data);
                    $fabric_inspection = collect($fabric_inspection)->map(function($q) use ($defect_points,$fabric_defects) {
                        $fabric_defect_points = isset($fabric_defects[$q->id]) ? collect($fabric_defects[$q->id])->groupBy('defect_point_id') : [];
                        $q->defect_points = collect($defect_points)->map(function($d) use ($fabric_defect_points){
                            $dp = (object)[];
                            $fdp = isset($fabric_defect_points[$d->id]) ? collect($fabric_defect_points[$d->id][0])->all() : [];
                            $dp->id = $d->id;
                            $dp->name = $d->name;
                            $dp->first_point = isset($fdp['first_point']) ? $fdp['first_point'] : '';
                            $dp->second_point = isset($fdp['second_point']) ? $fdp['second_point'] : '';
                            $dp->third_point = isset($fdp['third_point']) ? $fdp['third_point'] : '';
                            $dp->fourth_point = isset($fdp['fourth_point']) ? $fdp['fourth_point'] : '';
                            return $dp;
                        })->values()->all();

                        return $q;
                    })->values()->all();

                    $comment = '';
                    $roll_comment = '';
                    $defect_fabric_roll = collect($fabric_inspection)->where('avg_point','>',24)->sortByDesc('avg_point');

                    if(count($defect_fabric_roll) > 0) {
                        $highest_defect_fabric_roll = $defect_fabric_roll->first();

                        if(!empty($highest_defect_fabric_roll)) {
                            $four_points = [
                                'first_point' => $highest_defect_fabric_roll->total_first_pt,
                                'second_point' => $highest_defect_fabric_roll->total_second_pt,
                                'third_point' => $highest_defect_fabric_roll->total_third_pt,
                                'fourth_point' =>  $highest_defect_fabric_roll->total_fourth_pt,
                            ];

                            $highest_point =  array_keys($four_points, max($four_points));
                            $defect_names  = rtrim(implode(', ',collect($highest_defect_fabric_roll->defect_points)->where($highest_point[0],'<>',0)->pluck('name')->all()),',');
                            $roll_comment = "Because Roll No. ".$highest_defect_fabric_roll->roll_no." fail for $defect_names defect problem.";
                        }
                    }

                    $resultQuery = DB::table('mbm_store_inventory.st_inspection_results')
                        ->where('st_inspection_id', $inspection_master->id)
                        ->where('clr_id', $clr);

                    if ($request->result['is_passed'] == 1) {
                        $inspection_result = 1; // pass
                        $comment = "As per four point inspection system pass. ".$roll_comment;

                        $result_id = DB::table('mbm_store_inventory.st_inspection_results')->insertGetId(
                            ['clr_id' => $request->result['clr_id'], 'notes' => $comment, 'is_passed' => true, 'st_inspection_id' => $inspection_master->id, 'binable' => false]
                        );

                        DB::table('mbm_store_inventory.st_inspection_fabric as f')
                            ->where('f.inspection_id', $inspection_master->id)
                            ->where('f.reference_clr_id', $clr)
                            ->update(['result'=>1,'status'=>1, 'binable' => false, 'st_inspection_result_id' => $result_id ]);
                    } else {
                        $inspection_result = 2; // fail
                        $comment = "As per four point inspection system fail. ".$roll_comment;

                        $result_id = DB::table('mbm_store_inventory.st_inspection_results')->insertGetId(
                            ['clr_id' => $request->result['clr_id'], 'notes' => $comment, 'is_passed' => false, 'st_inspection_id' => $inspection_master->id, 'binable' => false]
                        );

                        DB::table('mbm_store_inventory.st_inspection_fabric as f')
                                ->where('f.inspection_id', $inspection_master->id)
                                ->where('f.reference_clr_id', $clr)
                                ->update(['result'=>0,'status'=>2, 'binable' => false, 'st_inspection_result_id' => $result_id]);
                    }

                    $comment_update = DB::table('mbm_store_inventory.st_inspection_master')->where('id',$inspection_master->id)
                                            ->update(['inspection_result'=>$inspection_result,'comment' => $comment]);

                    if($comment_update) {
                        $inspection_master->comment = $comment;
                    }

                    $inspection_master->inspection_result = $inspection_result;

                    $fabric_inspection = array_chunk($fabric_inspection, 5);
                } else {
                    $fabric_inspection = [];
                }
                $results = DB::table('mbm_store_inventory.st_inspection_results as r')
                                ->select("r.id", "r.clr_id",
                                "c.clr_name", "c.clr_code", "c.clr_addt_name",
                                "r.notes", "r.is_passed", "r.binable", DB::raw("CASE WHEN r.binable = 1 THEN 'binable' ELSE 'non binable' END as binable_status"), DB::raw("CASE WHEN `is_passed` = 1 THEN 'Pass' ELSE 'Fail' END result"))
                                ->join("mr_material_color as c", "c.clr_id", "r.clr_id")
                                ->where('r.clr_id', $request->result['clr_id'])->where('r.st_inspection_id', $inspection_master->id)->get()->toArray();

                // dd($results);
            // }

            // DB::rollBack();
            $inspection_master->fabric_inspection = $fabric_inspection;
            $inspection_master->total_inspected_yds = $total_inspected_yds;
            $inspection_master->total_inspected_rolls = $total_inspected_rolls;
            $inspection_master->total_avg_width = $total_avg_width;
            $inspection_master->total_point = $total_point;
            $inspection_master->total_defect_points = $total_defect_points;
            $data['report'] = $inspection_master;

            if($from_date && $to_date) {
                $data['date'] = date('d-M-Y',strtotime($from_date)).' To '.date('d-M-Y',strtotime($to_date));
            } else {
                $data['date'] = date('d-M-Y');
            }
            $data['results'] = $results;
            // DB::rollBack();
            // DB::commit();

            DB::commit();

            return response()->json(['type' => 'success', 'message' => 'Result generation successful', 'data' => $data], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['type' => 'error', 'message' => $e->getMessage()], 400);
        }
    }

    public function store_receive_pi_goods(Request $request)
    {
        DB::beginTransaction();
        try {
            $input = $request->all();
            $gate_in = DB::table('mbm_store_inventory.gate_in')
            ->where('id', $input['challans'])
            ->first();

            $direct_gate_in_child = DB::table('mbm_store_inventory.direct_gate_in_child as a')
            ->leftJoin('cm_pi_master as b', 'a.pi_id', 'b.id')
            ->where('a.d_gate_in_master_id', $gate_in->d_gate_in_master_id)
            ->where('b.status', 3)
            ->select('a.*', 'b.pi_no')
            ->get();
            if ($direct_gate_in_child->count() == 0) {
                $data['type'] = 'error';
                $data['message'] = 'Already Received';
                return $data;
            }

            DB::table('cm_pi_master')->whereIn('id', $direct_gate_in_child->pluck('pi_id'))->update([
                "status" => '5',
                "sent_by" => auth()->user()->id,
                "sent_date" => date("Y-m-d"),
            ]);

            if (!auth()->user()->hasRole('Data Entry')) {
                $data["btn_link"] = url("merch/proforma_invoice");

                // if ($send == "3") {
                //     $data["btn_link"] = url("store_inventory/pi/view/" . $id . "?view_type=store_view");
                // }
                $numItems = $direct_gate_in_child->pluck('pi_no')->unique()->count();
                $i = 0;
                $pi_nos = '';
                foreach ($direct_gate_in_child->pluck('pi_no')->unique() as $pi_no) {
                    $pi_nos .= $pi_no;
                    if (++$i != $numItems) {
                        $pi_nos .= ", ";
                    }
                }
                $data["subject"] = "Received Proforma Invoice No. $pi_nos";
                $data['body'] = 'This is to inform you that Proforma Invoice No. <b>"' . $pi_nos . '"</b> has been Received by <b>' . auth()->user()->name . '</b> (Store).';
                $users = User::permission("PI Store Receive Notification")->get();
                if (!$users->isEmpty()) {
                    foreach ($users as $user) {
                        $user->notify(
                            (new NotifyWithEmail($data))->delay(
                                now()->addSeconds(2)
                            )
                        );
                    }
                }

            }

            DB::commit();
            $data["type"] = "success";
            $data["message"] = "PI No. $pi_nos Successfully Store Received";
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function fabric_inspection($input)
    {

        $from_date = $to_date = '';
        if(isset($input['from_date']) && !empty($input['from_date']))
        {
            $from_date = $input['from_date'];
        }
        if(isset($input['to_date']) && !empty($input['to_date']))
        {
            $to_date = $input['to_date'];
        }
        $inspection_master = DB::table('mbm_store_inventory.st_inspection_master as m')
        ->leftJoin('mbm_store_inventory.gate_in AS g', 'm.gi_id', 'g.id')
        ->leftJoin('mbmcomm.import_master AS im', 'g.import_master_id', 'im.id')
        ->leftJoin('mbmcomm.btb_master AS btb', 'im.btb_master_id', 'btb.id')
        ->join('cm_file as file', 'btb.file_id', '=', 'file.id')
        ->leftJoin('mr_style AS s', 'g.mr_style_stl_id', 's.stl_id')
        ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
        ->leftJoin('mr_supplier AS sp', 'g.mr_supplier_id', 'sp.sup_id')
        ->leftJoin('uom AS um', 'm.uom', 'um.id')
        ->leftJoin('hr_unit AS h', 'g.unit_id', 'h.hr_unit_id')
        ->select('m.id','m.package_qty', 'm.type','g.construction','g.stl_description','g.construction','g.receive_date','file.file_no','m.width','m.weight','h.hr_unit_name',
        'g.inv_no','s.stl_no','b.b_shortname','sp.sup_name',
        'm.qty','um.measurement_short_name as uom','g.total_receive_qty')
        ->where('g.id',$input['challans'])
        ->when($from_date && $to_date,function($q) use ($from_date,$to_date){
            $q->whereBetween('g.receive_date',[$from_date,$to_date]);
        })
        ->when(isset($input['unit']) && !empty($input['unit']),function($q) use ($input){
            $q->whereIn('g.unit_id',$input['unit']);
        })
        ->first();
        if($inspection_master){

            $inspection_master->item='';

            $mr_cat_ids = explode(',', $inspection_master->type??null);


            $numItems = count($mr_cat_ids);
            $i = 0;
            foreach ($mr_cat_ids as $key => $cat_id) {
                if ($cat_id == '1') {
                    $inspection_master->item .= 'Fabric';
                } else {
                    $inspection_master->item .= 'Accessories';
                }
                if (++$i != $numItems) {
                    $inspection_master->item .= ', ';
                }

            }
        }
        $data['master_data']=$inspection_master;


        $fabric_inspection = DB::table('mbm_store_inventory.st_inspection_fabric as f')
        ->leftJoin('mr_material_color as c','f.clr_id','c.clr_id')
        ->leftJoin('users as u','f.inspected_by','u.id')
        ->leftJoin('mr_style as st','f.stl_id','st.stl_id')
        ->select('f.id','f.roll_no','f.sup_roll_no','f.inv_width','f.act_width','f.lot_no','f.inv_yds','f.act_yds','f.before_wash_length','f.before_wash_width','f.length_1','f.length_2','f.length_3','f.avg_length','f.width_1','f.width_2','f.width_3','f.avg_width','f.shrinkage_length','f.shrinkage_width','f.shrinkage_group','f.shade','f.remarks','c.clr_name','u.name',
        DB::raw("CASE WHEN f.inspection_status = '2' THEN 'Complete'
        WHEN f.inspection_status = '1' THEN 'Processing' ELSE '' END AS inspection_status_text"),'f.inspection_status',
        'f.total_point','f.avg_point',
        'f.inspection_id','f.inspection_date','f.fabric_length','f.total_first_pt','f.total_second_pt','f.total_third_pt','f.total_fourth_pt', 'st.stl_no')
        ->where([['f.inspection_id',$inspection_master->id??null]])
        ->get();
        $data['child_data']=$fabric_inspection;

        if($from_date && $to_date)
        {
            $data['date'] = date('d-M-Y',strtotime($from_date)).' To '.date('d-M-Y',strtotime($to_date));
        }else{
            $data['date'] = date('d-M-Y');
        }
        return $data;
    }

    public function order_status($input)
    {
        $getSupplier = supplier_by_id();
        $getArticle = article_by_id();
        $getUom = uom_by_id();
        $getColor = material_color_by_id();
        $items = item_by_id();

        $order_id = (int)$input['order_id'];

        $getOrderCosting = OrderBomCostingBooking::getOrderIdWiseOrderBOM($order_id);
        $getOrderCosting = collect($getOrderCosting)->map(function($q)use($items, $getSupplier, $getUom, $getArticle, $getColor,$order_id){

            $supplier = [];
            if($q->mr_supplier_sup_id != null){
                $supplier = (object)[];
                $supplier->id = $q->mr_supplier_sup_id;
                $supplier->text = $getSupplier[$q->mr_supplier_sup_id]->sup_name??'';
            }
            $article = [];
            if($q->mr_article_id != null){
                $article = (object)[];
                $article->id = $q->mr_article_id;
                $article->text = $getArticle[$q->mr_article_id]->art_name??'';
            }
            $unitOfMeasuremant = [];
            if($q->uom != null){
                $unitOfMeasuremant = (object)[];
                $unitOfMeasuremant->id = collect($getUom)->where('measurement_name', $q->uom)->pluck('id')->first();
                $unitOfMeasuremant->measurement_name = $q->uom;
            }
            $color = [];
            if($q->clr_id != null){
                $color = (object)[];
                $color->id = $q->clr_id;
                $color->text = $getColor[$q->clr_id]->clr_name??'';
            }

             $q->qty = DB::table('mbm_store_inventory.st_inventory')
             ->where('order_id',$order_id)
             ->where('item_id',$q->mr_cat_item_id)
             ->sum('qty');
             $q->stock_qty = DB::table('mbm_store_inventory.st_inventory')
             ->where('order_id',$order_id)
             ->where('item_id',$q->mr_cat_item_id)
             ->sum('stock_qty');
             $q->remaining_qty = DB::table('mbm_store_inventory.st_inventory')
             ->where('order_id',$order_id)
             ->where('item_id',$q->mr_cat_item_id)
             ->sum('remaining_qty');


            $q->item_name = $items[$q->mr_cat_item_id]->item_name??'';
            $q->supplier = $supplier;
            $q->article = $article;
            $q->color = $color;
            $q->unit_of_measurement = $unitOfMeasuremant;
            $extraQty = ($q->consumption * $q->extra_percent)/100;
            $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
            $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
            $q->required_qty = number_format((float)$q->unit_consumption * $q->garments_qty, 4, '.', '');
            $q->total = number_format((float)($q->unit_consumption * $q->precost_unit_price), 4, '.', '');
            $q->total_value = number_format((float)$q->precost_unit_price * $q->required_qty, 4, '.', '');

            return $q;
        });

        $data['fabrics'] = collect($getOrderCosting)->where('mcat_id', 1)->values();
        $data['trims'] = collect($getOrderCosting)->whereNotIn('mcat_id', [1])->values();

        $data['getBooking'] = DB::table('mr_booking as b')
            ->select('b.mr_booking_id', 'b.mr_cat_item_id', 'b.order_id', 'b.mr_cat_item_id', 'b.created_at', 'b.qty', 'b.booking_qty', 'b.req_qty')
            ->where('b.order_id', (int)$input['order_id'])
            ->orderBy('b.id', 'desc')
            ->get()
            ->keyBy('mr_cat_item_id');

            return $data;
    }

    public function invoice_list(Request $request)
    {
        $data =  GateIn::whereHas('inspection_master')
            ->whereIn('receiver_unit_id', auth()->user()->unit_permissions())
            // ->whereNotNull('receive_status')
            ->where(function($q)use($request){
                $q->where('challan_no','LIKE',"%{$request->search_text}%")
                ->orWhere('inv_no', 'LIKE', "%{$request->search_text}%");
            })
        ->select('id as value', DB::raw("CONCAT_WS('-', challan_no, inv_no) as label"), 'receiver_unit_id')->get();
        $unit = unit_by_id();
        $data = collect($data)->map(function($q)use($unit){
            $unitName = '-'.$unit[$q->receiver_unit_id]['hr_unit_short_name']??'';
            $q->label = $q->label.$unitName;
            unset($q->receiver_unit_id);
            return $q;
        });
        return response()->json($data);
    }

    public function po_search(Request $request)
    {
        $data =DB::table('mr_purchase_order')->where('po_no','LIKE',"%{$request->search_text}%")
        ->select('po_id','po_no')->get();

        return response()->json($data);
    }

    public function order_search(Request $request)
    {
        $data =DB::table('mr_order_entry')->where('order_code','LIKE',"%{$request->search_text}%")
        ->select('order_id','order_code')->get();

        return response()->json($data);
    }

    public function inspection_comment(int $gate_in_id)
    {
        $data =  DB::table('mbm_store_inventory.gate_in as gi')
                ->leftJoin('mbm_store_inventory.st_inspection_master as m','gi.id','m.gi_id')
                ->where('gi.id',$gate_in_id)
                ->where('m.type',1)
                ->value('m.comment');

        return $data;
    }

    public function initial_inventroy_report($input)
    {
        // dd($input);
        $getItem = item_by_id();
        $getUnit = unit_by_id();
        $getBuyer = buyer_by_id();
        $getSupplier = supplier_by_id();
        $getUom = uom_by_id();
        $getUser = DB::table('users')->pluck('name', 'id');
        $from_date = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : '';
        $to_date = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : '';
        $query = DB::table('mbm_store_inventory.gate_in as gi')
            ->select('gi.id', 'gid.id as gid_id', 'gi.challan_no', 'gi.inv_no', 'gi.mr_cat_id', 'gi.mr_supplier_id', 'gi.mr_buyer_b_id', 'gi.receive_date', 'gi.received_by', 'gid.cm_pi_details_id', 'gid.receive_qty', 'gid.depends_on', 'gid.order_id', 'gid.mr_cat_item_id', 'gid.stl_id', 'gid.mr_order_bom_costing_booking_id', 'o.order_code', 's.stl_no', 's.stl_id', 'gid.pi_uom_id','gi.unit_id')
            ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'gi.id', 'gid.gate_in_id')
            ->leftJoin('mr_order_entry as o', 'gid.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->whereBetween('gi.receive_date', [$from_date, $to_date])
            ->when(isset($input['unit']) && count($input['unit']), function ($q) use ($input) {
                $q->whereIn('gi.unit_id', $input['unit']);
            })
            ->when(isset($input['category']) && $input['category'] != '', function ($q) use ($input) {
                $q->where('gi.mr_cat_id', $input['category']);
            })
            ->whereNotNull('gid.id')
            ->get();
        $giId = collect($query)->pluck('id')->unique();
        $accGiId = collect($query)->whereNotIn('mr_cat_id', [1])->pluck('id')->unique();
        $fabricGateId = collect($query)->where('mr_cat_id', 1)->pluck('gid_id')->unique();
        $accGateId = collect($query)->whereNotIn('mr_cat_id', [1])->pluck('gid_id')->unique();
        // st inventory
        if(count($giId) > 0){
            $stInventory = DB::table('mbm_store_inventory.st_inventory')
                ->select('ware_house_id', 'bin_id', 'roll', 'inspection_type', 'item_id', 'gate_in_details_id', DB::raw("CONCAT_WS('-', gate_in_details_id, item_id) as uniq_item"))
                ->whereIn('gate_in_id', $giId)
                ->get()
                ->keyBy('uniq_item');
        }else{
            $stInventory = [];
        }
        // dd($fabricGateId, $accGateId);
        if(count($fabricGateId) > 0){
            $fabricInfo = DB::table('mbm_store_inventory.st_inspection_fabric')
                ->select('gi_child_id', 'sup_roll_no', 'shrinkage_group', 'shade', 'roll_no', 'act_yds', 'inv_yds')
                ->whereIn('gi_child_id', $fabricGateId)
                ->get()
                ->groupBy('gi_child_id', true);

        }else{
            $fabricInfo = [];
        }

        if(count($accGateId) > 0){
            $accInfo = DB::table('mbm_store_inventory.st_accessories_details')
                ->select('gate_in_details_id', 'mr_cat_item_id', 'pi_uom_id', 'clr_id', 'tex_id', 'brand', 'size_length', 'size_id', 'size', 'receive_qty', 'qty')
                ->whereIn('gate_in_details_id', $accGateId)
                ->get()
                ->groupBy('gate_in_details_id', true);
            $accInspection = DB::table('mbm_store_inventory.st_accessories_inspection_summary')
                ->select('gate_in_id', DB::raw("CONCAT_WS('-', gi_child_id, mr_cat_item_id) as uniq_item"), 'inspection_result', 'one_pt_five_status')
                ->whereIn('gate_in_id', $accGiId)
                ->get()->keyBy('uniq_item');
        }else{
            $accInfo = [];
            $accInspection = [];
        }

        // dd($fabricInfo[453], $accInfo);
        $query = collect($query)->map(function($q)use($getBuyer, $getSupplier, $getItem, $getUser, $getUom, $fabricInfo, $accInfo, $getUnit, $stInventory, $accInspection){
            $q->unit = $getUnit[$q->unit_id]['hr_unit_short_name']??'';
            $q->uom = $getUom[$q->pi_uom_id]->measurement_name??'Piece';
            $q->buyer_name = $getBuyer[$q->mr_buyer_b_id]->b_shortname;
            $q->supplier_name = $getSupplier[$q->mr_supplier_id]->sup_name;
            $q->user = $getUser[$q->received_by]??'';
            $q->item_name = $getItem[$q->mr_cat_item_id]->item_name;
            $q->challan_no = $q->challan_no != ''?$q->challan_no:$q->inv_no;
            if($q->mr_cat_id == 1){
                $q->details = $fabricInfo[$q->gid_id]??[];
                $q->total_qty = collect($q->details)->sum('inv_yds')??0;
                $q->fib_bin = $stInventory[$q->gid_id.'-'.$q->mr_cat_item_id]??[];
                if(count($q->details) > 0){
                    $q->mr_cat_id == 2;
                }
            }else{
                $q->details = $accInfo[$q->gid_id]??[];
                $q->total_qty = collect($q->details)->sum('qty')??0;
                $acc_inspection = $accInspection[$q->gid_id.'-'.$q->mr_cat_item_id]??'';
                $q->acc_inspection = 'Padding';
                if($acc_inspection !=''){
                    if($acc_inspection->inspection_result == 1){
                        $q->acc_inspection = 'Pass';
                    }elseif($acc_inspection->inspection_result == 2){
                        $q->acc_inspection = 'Fail';
                    }
                }
                $acc_bin = $stInventory[$q->gid_id.'-'.$q->mr_cat_item_id]??'';
                $q->acc_bin = 'Pending';
                if($acc_bin !=''){
                    $q->acc_bin = 'Done';
                }
            }
            $q->details_count = count($q->details);
            return $q;
        });
        $challanData = collect($query)->groupBy('challan_no', true)
            ->map(function($q, $k){
                $pd = $q->first();
                $p = (object)[];
                $p->challan_no = $pd->challan_no;
                $p->unit = $pd->unit;
                $p->receive_date = $pd->receive_date;
                $p->supplier_name = $pd->supplier_name;
                $p->buyer_name = $pd->buyer_name;
                $p->user = $pd->user;
                $p->value = $q;
                return $p;
            });
        return $challanData;
    }

    public function challanItem(Request $request)
    {
        $data['type'] = 'error';
        try {
            if($request->challan_id == null || $request->challan_id == ''){
                $data['message'] = "Challan Not found!";
            }else{
                $data['value'] = DB::table('mbm_store_inventory.gate_in as gi')
                    ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'gi.id', 'gid.gate_in_id')
                    ->leftJoin('mr_cat_item as i', 'gid.mr_cat_item_id', 'i.id')
                    ->where('gi.id', $request->challan_id)
                    ->select('gid.mr_cat_item_id as value', 'i.item_name as label', 'gi.mr_cat_id')
                    ->where('gid.mr_cat_item_id', '!=', NULL)
                    ->get()
                    ->unique('value')
                    ->values()
                    ->toArray();
                $data['type'] = 'success';
            }
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function challanInv(Request $request)
    {
        $data['type'] = 'error';
        try {
            if($request->challan_id == null || $request->challan_id == ''){
                $data['message'] = "Challan Not found!";
                return response()->json($data);
            }
            $items = json_decode($request->item);
            if(!isset($items->value) || $items->value == ''){
                $data['message'] = "Item Not found!";
                return response()->json($data);
            }
            $cat = $items->mr_cat_id;
            $getInv = DB::table('mbm_store_inventory.st_inventory as si')
                ->select('id', 'roll', 'acc_code', 'bin_id', 'ware_house_id')
                ->where('si.gate_in_id', $request->challan_id)
                ->whereNotNull('si.bin_id')
                ->whereNotNull('si.ware_house_id')
                ->get();

            if($items->mr_cat_id == '1'){
                $getInvRoll = collect($getInv)->keyBy('roll');
                $invQuery = DB::table('mbm_store_inventory.st_inspection_fabric as sif')
                    ->select('sif.id', 'sif.sup_roll_no', 'sif.roll_no', 'sif.inspection_id', 'sif.inv_yds', 'sif.inv_yds as qty', 'sif.act_yds', 'sif.shrinkage_group', 'sif.shade', 'mr_style.stl_no', 'o.order_code', 'c.clr_name', DB::raw("'0' as checked"), DB::raw("CONCAT_WS('-', c.clr_name, c.clr_addt_name) as clr_add_name"), 'o.order_qty as garments_qty', 'gid.cm_pi_details_id', 'gid.pi_unit_price', 'gid.pi_id', 'c.clr_id', 'sif.order_id', 'gid.mr_cat_item_id as item_id', 'sif.gi_child_id as gid_id', 'gid.gate_in_id as gi_id', 'sif.stl_id', 'gi.mr_supplier_id as sup_id', 'gi.mr_buyer_b_id as b_id', 'gid.pi_uom_id as uom_id', 'gi.challan_no', 'sif.art_id', 'gid.mr_order_bom_costing_booking_id as bom_id', DB::raw('CASE WHEN gid.garment_qty > 0 THEN gid.garment_qty ELSE o.order_qty END as item_order_qty'), 'a.art_name', 'gi.send_status', 'sif.binable')
                    ->leftJoin('mbm_store_inventory.gate_in_details as gid','gid.id','sif.gi_child_id')
                    ->leftJoin('mr_article as a', 'a.id', 'sif.art_id')
                    ->leftJoin('mbm_store_inventory.gate_in as gi','gi.id','gid.gate_in_id')
                    ->leftJoin('mr_style','mr_style.stl_id','sif.stl_id')
                    ->leftJoin('mr_order_entry as o','o.order_id','sif.order_id')
                    ->leftJoin('mr_material_color as c','sif.after_clr_group_id','c.clr_id')
                    ->whereIn('gi.receiver_unit_id', auth()->user()->unit_permissions())
                    // ->when(function ($q) {
                    //     // if ($q->send_sataus == 1) {
                    //     //     return $q->where('sif.binable', 1);
                    //     // }
                    //     return $q->send_sataus == 1;
                    //     // 'gi.send_status' == 1
                    // }, function($q) {
                    //     return $q->where('sif.binable',1);
                    // })
                    // // ->where('sif.binable',1)
                    ->where('gi.id', $request->challan_id)
                    ->where('gid.mr_cat_item_id', $items->value);
                $invData = $invQuery->get()->filter(function ($roll) {
                    // dd($roll);
                    if ($roll->send_status == 1 || $roll->binable) {
                        return true;
                    } else if ($roll->send_status == 2) {
                        return true;
                    } else {
                        return false;
                    }
                    
                });
                // dd($invData);
                $getBin = DB::table('mbm_store_inventory.st_bin')
                    ->pluck('name', 'id');
                // if(count($getInvRoll) > 0){
                    $invData = $invData->map(function ($data) use ($getInvRoll, $getBin) {
                        $invRoll = $getInvRoll[$data->roll_no]??'';
                        $data->already_bin = isset($getInvRoll[$data->roll_no])?true:false;
                        $data->bin_name = '';
                        if($invRoll != ''){
                            $data->bin_name = $getBin[$invRoll->bin_id]??'';
                        }
                        return $data;
                    });
                // }

            }else{
                $getInvAcc = collect($getInv)->pluck('acc_code');
                $invQuery = DB::table("mbm_store_inventory.st_accessories_inspection_summary as a")
                    ->select('a.id', "a.acc_code", "a.inspection_id", "a.received_qty as qty", "stl.stl_no", 'ord.order_code', 'c.clr_name', DB::raw("'0' as checked"), DB::raw("CONCAT_WS('-', c.clr_name, c.clr_addt_name) as clr_add_name"), 'ord.order_qty as garments_qty', 'gd.cm_pi_details_id', 'gd.pi_unit_price', 'gd.pi_id', 'gd.clr_id', 'gd.order_id', 'gd.mr_cat_item_id as item_id', 'a.gi_child_id as gid_id', 'gd.gate_in_id as gi_id', 'a.stl_id', 'g.mr_supplier_id as sup_id', 'g.mr_buyer_b_id as b_id', 'gd.pi_uom_id as uom_id', 'g.challan_no', 'gd.mr_order_bom_costing_booking_id as bom_id', DB::raw('CASE WHEN gd.garment_qty > 0 THEN gd.garment_qty ELSE ord.order_qty END as item_order_qty'))
                    ->leftJoin("mbm_store_inventory.gate_in_details as gd", "a.gi_child_id", "gd.id")
                    ->leftJoin("mbm_store_inventory.gate_in as g", "g.id", "gd.gate_in_id")
                    ->leftJoin("mr_order_entry as ord", "ord.order_id", "gd.order_id")
                    ->leftJoin("mr_style as stl", "stl.stl_id", "a.stl_id")
                    ->leftJoin('mr_material_color as c','gd.clr_id','c.clr_id')
                    ->where(function ($q) {
                        $q->where("a.inspection_result", 1)
                        ->orWhere("a.nc_inspection_result", 1);
                    })
                    ->where('g.id', $request->challan_id)
                    ->where('gd.mr_cat_item_id', $items->value);
                    // if(count($getInvAcc) > 0){
                    //     $invQuery->whereNotIn('acc_code', $getInvAcc);
                    // }
                $invData = $invQuery->get();

                // if(count($getInvAcc) > 0) {
                    $invData = $invData->map(function ($data) use ($getInvAcc) {
                        $data->already_bin = in_array($data->roll_no, $getInvAcc->toArray());

                        return $data;
                    });
                // }
            }
            $data['value'] = $invData;
            // $data['input'] = $request->all();
            $data['type'] = 'success';

            return response()->json($data);

        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();

            return response()->json($data, 400);
        }
    }

    public function updated_roll_details_report($input)
    {
        $styles             = isset($input['styles']) ? $input['styles'] : [];
        $orders             = isset($input['orders']) ? $input['orders'] : [];
        $from_date          = isset($input['from_date']) ? $input['from_date'] : '';
        $to_date            = isset($input['to_date']) ? $input['to_date'] : '';

        $art_name             = isset($input['art_name']) ? $input['art_name'] : '';
        $clr_name             = isset($input['clr_name']) ? $input['clr_name'] : '';
        $shade              = isset($input['shade'])  ? $input['shade'] : '';
        $shrinkage_group    = isset($input['shrinkage_group']) ? $input['shrinkage_group'] : '';

        $orders = DB::table('mr_order_entry as o')
        ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
        ->join('mr_buyer as b', 'o.mr_buyer_b_id', 'b.b_id')
        ->selectRaw("o.order_id,o.order_code,s.stl_no,b.b_shortname")
        ->when(count($styles) > 0,function($q) use ($styles){
            $q->whereIn('o.mr_style_stl_id',$styles);
        })
        ->when(count($orders) > 0,function($q) use ($orders){
            $q->whereIn('o.order_id',$orders);
        })
        ->when($from_date && $to_date,function($q) use ($from_date,$to_date){
            $q->whereBetween('o.order_delivery_date',[$from_date,$to_date]);
        })
        ->get()
        ->keyBy('order_id');

        $rolls = DB::table('mbm_store_inventory.st_inventory as inv')
        ->join('mbm_store_inventory.st_inspection_fabric as f', 'inv.item_inspection_id', 'f.id')
        ->join('mr_material_color as c', 'inv.clr_id', 'c.clr_id')
        ->join('mbm_store_inventory.gate_in_details as gid', 'f.gi_child_id', 'gid.id')
        ->join('mbm_store_inventory.st_inspection_fabric_child as ic', 'ic.inspection_fabric_id', 'f.id')
        ->join('mr_article as a', 'gid.art_id', 'a.id')
        ->selectRaw("inv.roll,c.clr_name,c.clr_code,c.clr_addt_name,a.art_name,inv.order_id,f.shade,f.shrinkage_group,f.fabric_length,f.fabric_width,f.inv_yds,inv.remaining_qty,
            AVG(ic.shrinkage_length) as shrinkage_length,
            AVG(ic.shrinkage_width) as shrinkage_width")
        ->whereNotNull('ic.shrinkage_length')
        ->whereIn('inv.order_id',collect($orders)->pluck('order_id')->all())
        ->when($clr_name,function($q) use ($clr_name){
            $q->where('c.clr_name','LIKE',"%{$clr_name}%");
        })
        ->when($art_name,function($q) use ($art_name){
            $q->where('a.art_name','LIKE',"%{$art_name}%");
        })
        ->when($shade,function($q) use ($shade){
            $q->where('f.shade',$shade);
        })
        ->when($shrinkage_group,function($q) use ($shrinkage_group){
            $q->where('f.shrinkage_group',$shrinkage_group);
        })
        ->groupBy('inv.item_inspection_id')
        ->orderBy('inv.id', 'asc')
        ->get();


        return compact('orders','rolls');
    }

    public function articleList(Request $request)
    {
        $searchText = $request->search_text;
        $articles = DB::table('mr_article')->where('art_name','LIKE',"%{$searchText}%")->select('art_name')->distinct()->get();
        return response()->json($articles);
    }

    public function colorList(Request $request)
    {
        $searchText = $request->search_text;
        $colors = DB::table('mr_material_color')
        // ->where(function($c) use ( $searchText){
            // $c
            ->where('clr_name','like',"%{$searchText}%")
            // ->orWhere('clr_code','like',"%{$searchText}%")
            // ->orWhere('clr_addt_name','like',"%{$searchText}%");
        // })
        ->select("clr_name")
        // CONCAT_WS(' | ', NULLIF(clr_name, ''), NULLIF(clr_code, ''), NULLIF(clr_addt_name, '')) as clr_name
        ->distinct()
        ->get();
        return response()->json($colors);
    }
}
