<?php
namespace App\Services\StoreInventory;

use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\StoreInventory\GateIn;
use App\Packages\Pagination\Paginator;
use App\Models\Commercial\ImportMaster;
use App\Models\StoreInventory\StInventory;
use App\Exceptions\UserDisplayableException;
use App\Models\StoreInventory\FabricSummary;
use App\Models\StoreInventory\GateInDetails;
use App\Models\StoreInventory\FabricColorRoll;
use App\Models\StoreInventory\TransferChallan;
use App\Models\StoreInventory\InspectionFabric;
use App\Models\StoreInventory\InspectionMaster;
use App\Models\StoreInventory\InspectionResult;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\StoreInventory\TransferChallanRoll;
use App\Models\StoreInventory\StoreInventoryStocks;
use App\Exports\StoreInventory\TransferInventoryExport;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class TransferInventoryService
{
    public function index()
    {
        $data['uom'] = uom_4_select();
        $data['units'] = Unit::select('hr_unit_id','hr_unit_short_name','hr_unit_name','hr_unit_logo','hr_unit_address')->whereIn('hr_unit_id',[1,2,3])->get();
        $data['user_unit_id'] = auth()->user()->employee->as_unit_id;
        $data['current_date'] = date('Y-m-d');
        return $data;
    }

    public function dataTable($request)
    {
        $units = Unit::get()->keyBy('hr_unit_id')->toArray();

        $query = DB::table('mbm_store_inventory.transfer_challans as c')
                ->select("c.id", "c.challan_no as transfered_challan", "sg.challan_no", DB::raw("DATE_FORMAT(c.challan_date,'%d-%b-%y %h:%i%p') AS challan_date"), "c.total_rolls", "c.total_roll_qty",
                "sg.gate_in_code as source_gate_in", "sg.gate_in_code as destination_gate_in",
                "c.from_unit_id as source_unit_id", "c.to_unit_id as destination_unit_id",
                )
                ->join('mbm_store_inventory.gate_in as sg', 'c.gi_id', 'sg.id')
                ->where('c.challan_type',1);
                // ->join('mbm_store_inventory.gate_in as dg', 'dg.id', 'c.new_gi_id')
                // ->where(function ($q) use ($myUnitPermissions) {
                //     return $q->whereIn('c.from_unit_id', $myUnitPermissions);
                // });

        if ($request->has('search') && $request->search != '') {
            $query->where('c.challan_no', 'LIKE', '%'.$request->search.'%');
        }

        if ($request->has('search') && $request->search != '') {
            $query->orWhere('sg.challan_no', 'LIKE', '%'.$request->search.'%');
        }

        $query = $query->orderByDesc('c.id');

        if ($request->has('csv') || $request->has('excel')) {
            $serial = 1;
            $data = $query->get()->map(function ($item) use (&$serial, $units) {
                $item->serial = $serial;
                $item->source_unit = $units[$item->source_unit_id] ? $units[$item->source_unit_id]['hr_unit_short_name'] : '';
                $item->destination_unit = $units[$item->destination_unit_id] ? $units[$item->destination_unit_id]['hr_unit_short_name'] : '';

                $serial++;

                return $item;
            });

            if ($request->csv == "true") {
                return Excel::download(new TransferInventoryExport($data), 'transfer-inventory.csv');
            }

            if ($request->excel == "true") {
                return Excel::download(new TransferInventoryExport($data), 'transfer-inventory.xlsx');
            }
        }

        $paginator = new Paginator();
        $data = $paginator->paginateWithCallback($request, $query, url()->current(), function ($_data) use ($units) {
            return $_data->map(function ($item) use ($units)  {
                $item->source_unit = $units[$item->source_unit_id] ? $units[$item->source_unit_id]['hr_unit_short_name'] : '';
                $item->destination_unit = $units[$item->destination_unit_id] ? $units[$item->destination_unit_id]['hr_unit_short_name'] : '';

                return $item;
            });
        });

        $data = $paginator->extract_paginated_response($data->toArray());

        return JsonResource::collection($data);

    }

    public function show(int $id)
    {
        $challan = DB::table('mbm_store_inventory.transfer_challans as c')
        ->join('mbm_store_inventory.gate_in as g','c.gi_id','g.id')
        ->selectRaw("c.*,g.challan_no as store_challan_no,g.direct_status,g.import_master_id")
        ->where('c.id',$id)->first();
        $challan->challan_date = date('d-M-y h:iA',strtotime($challan->challan_date));
        $challan->rolls  = collect(DB::table('mbm_store_inventory.transfer_challan_rolls as tcr')
                        ->join('mbm_store_inventory.fabric_color_rolls as fcr','tcr.fcr_id','fcr.id')
                        ->leftJoin('mr_order_entry as o','fcr.order_id','o.order_id')
                        ->leftJoin('mr_style as s','fcr.stl_id','s.stl_id')
                        ->leftJoin('mr_purchase_order as po','fcr.po_id','po.po_id')
                        ->selectRaw("fcr.roll_no,tcr.sup_roll_no,CASE WHEN tcr.pm_clr_addt_name IS NOT NULL THEN CONCAT(tcr.pm_clr_name, ' (', tcr.pm_clr_addt_name, ')') ELSE tcr.pm_clr_name END as clr_name,
                        o.order_code,s.stl_no,po.po_no,tcr.inv_yds")
                        ->where('tcr.tc_id',$id)
                        ->get())->chunk(50);

            if($challan->direct_status == 1)
            {
                $pi_data = DB::table('mbm_store_inventory.direct_gate_in_child as dgc')
                ->join('cm_pi_master as pi','dgc.pi_id','pi.id')
                ->join('cm_pi_details as pid','pi.id','pid.pi_id')
                ->join('mr_order_entry as o','pid.order_id','o.order_id')
                ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                ->where('dgc.gate_in_id',$challan->gi_id)
                ->select('s.stl_no','o.order_code','pi.pi_no')
                ->get();

            }else{
                $pi_data = DB::table('mbmcomm.import_child as ic')
                ->join('cm_pi_master as pi','ic.cm_pi_master_id','pi.id')
                ->join('cm_pi_details as pid','pi.id','pid.pi_id')
                ->join('mr_order_entry as o','pid.order_id','o.order_id')
                ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                ->where('ic.import_id',$challan->import_master_id)
                ->select('s.stl_no','o.order_code','pi.pi_no')
                ->get();
            }
        $roll_style = collect($challan->rolls)->pluck('stl_no')->unique()->filter();
        if($roll_style->count() == 0)
        {
            $challan->stl_no = count($pi_data) > 0 ? implode(', ',collect($pi_data)->pluck('stl_no')->unique()->filter()->all()) : '';
        }else{
            $challan->stl_no = implode(', ',$roll_style->all());
        }
        $challan->pi_no  = count($pi_data) > 0 ? implode(', ',collect($pi_data)->pluck('pi_no')->unique()->filter()->all()) : '';
        return $challan;
    }

    // public function check_challan_no($new_chalan_no){
    //     if(DB::table('mbm_production.pr_challan_master')->where('challan_no', 'like', "%{$new_chalan_no}%")->exists()){
    //         $new_chalan_no = $this->check_challan_no($new_chalan_no+1);
    //     }
    //     return $new_chalan_no;
    // }

    public function store($request)
    {
        // dd($request->all());
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $rolls = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                        ->join('mbm_store_inventory.fabric_colors as c','f.fc_id','c.id')
                        ->join('mbm_store_inventory.gate_in as g','f.gi_id','g.id')
                        ->leftJoin('mr_order_entry as o','f.order_id','o.order_id')
                        ->leftJoin('mr_style as s','f.stl_id','s.stl_id')
                        ->leftJoin('mr_purchase_order as po','f.po_id','po.po_id')
                        ->leftJoin('mbm_store_inventory.st_inventory as inv','f.roll_no','inv.roll')
                        ->leftJoin('mbm_store_inventory.gate_in_details as gid','f.gi_details_id','gid.id')
                        ->where('f.gi_id',$request->gi_id)
                        ->whereIn('f.id',$request->rolls)
                        ->selectRaw("f.*,c.pm_clr_name,c.pm_clr_addt_name,c.pm_clr_id,c.pm_clr_code, f.aw_clr_id,f.aw_clr_name,
                        f.aw_clr_addt_name, f.aw_clr_code,gid.mr_cat_item_id,g.receiver_unit_id,inv.bin_id,c.art_id as article_id,CONCAT_WS('_',c.pm_clr_id,c.art_id) as color_article,
                        CONCAT(CONCAT(CONCAT(CONCAT(f.order_id,'_',f.aw_clr_id),'_',gid.mr_cat_item_id),'_',f.art_id),'_',g.receiver_unit_id) AS stock_key")
                        ->orderBy('f.id','asc')
                        ->get();

            if ($rolls->isEmpty()) {
                throw new UserDisplayableException("Please select some roll to transfer.");
            }

            $bin_rolls = collect($rolls)->whereNotNull('bin_id');

            if($bin_rolls->count() > 0) { // binned roll selected
                $order_stock_groups = collect($bin_rolls)->groupBy('stock_key')->map(function($q){
                    $roll = collect($q)->first();
                    return (Object)[
                        'order_id' => $roll->order_id,
                        'clr_id' => $roll->aw_clr_id,
                        'item_id' => $roll->mr_cat_item_id,
                        'art_id' => $roll->art_id,
                        'unit_id' => $roll->receiver_unit_id,
                        'qty'     => collect($q)->sum('inv_yds')
                    ];
                })->values();

                foreach ($order_stock_groups as $stock_order) {
                    // $group =  $stock_order->order_id.'_'.$stock_order->clr_id.'_'.$stock_order->item_id.'_'.$stock_order->art_id.'_'.$stock_order->unit_id;
                    $order_stock = DB::table('mbm_store_inventory.st_stocks as ss')
                                    ->join('mr_order_entry as o','ss.order_id','o.order_id')
                                    ->where([
                                        'ss.order_id' => $stock_order->order_id,
                                        'ss.clr_id'   => $stock_order->clr_id,
                                        'ss.item_id'  => $stock_order->item_id,
                                        'ss.art_id'   => $stock_order->art_id,
                                        'ss.unit_id'   => $stock_order->unit_id,
                                    ])
                                    ->select('ss.id','ss.order_id','ss.qty','o.order_code','ss.clr_id','ss.art_id')
                                    ->first();

                    if($order_stock) {
                        if(number_format($order_stock->qty,2,'.','') < number_format($stock_order->qty,2,'.','')) {
                            $data['message'] = "Order $order_stock->order_code transfer qty ($stock_order->qty Yds) can't be greter than stock qty ($order_stock->qty Yds)";
                            DB::rollBack();
                            return $data;
                        }
                        $stock  = StoreInventoryStocks::find($order_stock->id);
                        $stock->qty = $stock->qty - $stock_order->qty;
                        $stock->receive_qty = $stock->receive_qty - $stock_order->qty;
                        $stock->update();
                    }
                }

                StInventory::whereIn('roll', collect($bin_rolls)->pluck('roll_no')->all())->delete();
            }

            $rollIds = collect($rolls)->pluck('id')->all();//plucked all roll ids
            if ($request->saveOrTransfer == 1) {
                DB::table('mbm_store_inventory.fabric_wash_shrinkages')->whereIn('fcr_id',$rollIds)->delete();
                DB::table('mbm_store_inventory.fabric_four_point_defects')->whereIn('fcr_id',$rollIds)->delete();
            }
            $createdBy = auth()->user()->id;
            $challan_no = $request->challan_no;
            $challan = TransferChallan::create(collect($request->all())->only([
                'to_unit_id', 'challan_no', 'licence_no','transport_name','driver_name',
                'contact','vehicle_no','total_rolls','total_roll_qty','gi_id','remarks'
            ])->merge(['from_unit_id' => $request->unit_id,'type'=>$request->saveOrTransfer,
            'challan_date' => $request->challan_date.' '.date('H:i:s'),
            'created_by' =>  $createdBy])->all());
            $challnRolls = [];

            foreach ($rolls as $key => $roll) {
                $challnRolls[] = collect($roll)->only([
                    'bin_id', 'art_id', 'pm_clr_id', 'pm_clr_name', 'pm_clr_addt_name', 'pm_clr_code', 'aw_clr_id', 'aw_clr_name',
                    'aw_clr_addt_name', 'aw_clr_code', 'sup_roll_no', 'cutable_width', 'inv_width', 'act_width', 'inv_yds',
                    'act_yds', 'inv_mtr', 'lot_no', 'shrinkage_group', 'shade', 'fp_status', 'wash_shrinkage_status','unit_id','inspection_result_id'
                ])->merge(['tc_id' => $challan->id, 'fcr_id' => $roll->id,'created_at' => date('Y-m-d H:i:s')])->all();
            }
            if(count($challnRolls))
            {
                TransferChallanRoll::insert($challnRolls);
            }
            $color_articles = collect($rolls)->groupBy('color_article')->map(function($q) use ($request){
                $data = $q->first();
                return (Object)[
                    'clr_id' => $data->pm_clr_id,
                    'art_id' => $data->article_id,
                    'unit_id' => $request->to_unit_id
                ];
            })->values();

            $inspection_result_list = [];
            foreach ($color_articles as $value) {
                $inspection_results = InspectionResult::where(['gi_id'=>$request->gi_id,'clr_id' => $value->clr_id,
                    'art_id' => $value->art_id,
                    'unit_id' => $value->unit_id])->first();
                if(!$inspection_results)
                {
                    $inspection_results = InspectionResult::create([
                        'gi_id'=>$request->gi_id,
                        'clr_id' => $value->clr_id,
                        'art_id' => $value->art_id,
                        'unit_id' => $value->unit_id,
                        'created_by' => $createdBy,
                        'updated_by' => $createdBy,
                    ]);
                }
                if(!isset($inspection_result_list[$value->unit_id][$value->clr_id][$value->art_id]))
                {
                    $inspection_result_list[$value->unit_id][$value->clr_id.'_'.$value->art_id] = $inspection_results->id;
                }
            }

            $roll_counter = 0;
            if($request->saveOrTransfer == 1)
            {
                foreach ($rolls as $key => $roll) {
                    $rollUpdate = FabricColorRoll::where('id',$roll->id)->update([
                        'unit_id' =>  $request->to_unit_id, 'stl_id' => null,'order_id' => null,'po_id' => null,'act_width' => null,'act_yds' => null,
                        'shrinkage_group' => null,'shade' => null,'total_point' => null,'avg_point' => null,
                        'fabric_length' => null,'fp_status' => 0, 'fp_comment' => null,'fp_by' => null,
                        'fp_date' => null,'total_first_pt' => null,'total_second_pt' => null,'total_third_pt' => null,
                        'total_fourth_pt' => null,'inv_point' => null,'inv_weight' => null,'inv_net_weight' => null,
                        'fabric_width' => null,'fabric_width_first' => null,'fabric_width_middle' => null,'fabric_width_last' => null,
                        'declaration_weight' => null,'physical_weight' => null,'weight' => null,'weight_remarks' => null,
                        'fab_weight' => null,'weight_record_date' => null,'avg_shrinkage_length' => null,
                        'avg_shrinkage_width' => null,'binable' => 0,'remarks' => null,'wash_shrinkage_status' => 0,'gi_details_id' => null,
                        'inspection_result_id' => $inspection_result_list[$request->to_unit_id][$roll->pm_clr_id.'_'.$roll->article_id]
                    ]);
                    if($rollUpdate)
                    {
                        $roll_counter++;
                    }
                }
            }else{

                $rollUpdate = FabricColorRoll::whereIn('id',$request->rolls)->update([
                    'unit_id' => $request->to_unit_id,'inspection_result_id' => $inspection_result_list[$request->to_unit_id][$roll->pm_clr_id.'_'.$roll->art_id]]);
                if($rollUpdate)
                {
                    $roll_counter = count($request->rolls);
                }
            }
            if($challan && ($roll_counter == count($request->rolls)))
            {
                InspectionResult::whereDoesntHave('rolls')->delete();
                DB::commit();
                $data['status'] = 'success';
                $data['message'] = "Challan No. $challan_no has been created successfully.";
            }else{
                DB::rollBack();
                $data['message'] = 'Failed to create challan! Try again.';
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    public function challan_list($request)
    {
        return DB::table("mbm_store_inventory.gate_in")->select('id','challan_no')->where('challan_no','LIKE',"%".($request->challan_no)."%")->get();
    }

    public function roll_list($request, int $gi_id)
    {
        $unit_id = isset($request->unit_id) ? $request->unit_id : null;

        $query = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                    ->join('mbm_store_inventory.fabric_colors as c','f.fc_id','c.id')
                    ->join('mbm_store_inventory.gate_in as g','f.gi_id','g.id')
                    ->leftJoin('mr_order_entry as o','f.order_id','o.order_id')
                    ->leftJoin('mr_order_entry as o2','f.gi_order_id','o2.order_id')
                    ->leftJoin('mr_style as s','o.mr_style_stl_id','s.stl_id')
                    ->leftJoin('mr_purchase_order as po','f.po_id','po.po_id')
                    ->leftJoin('mbm_store_inventory.st_inventory as inv','f.roll_no','inv.roll')
                    ->where('f.gi_id',$gi_id);

        if (!empty($unit_id) && $unit_id != 0) {
            $query = $query->where('f.unit_id', $unit_id);
        }
        $serial = 1;
        return $query->selectRaw("f.id,f.roll_no,f.sup_roll_no,o.order_code, o.order_id, o2.order_code as gi_order_code, o2.order_id as gi_order_id, s.stl_no, s.stl_id, po.po_no,f.wash_shrinkage_status,f.fp_status,f.inv_yds,
                    ROUND(CASE WHEN inv.roll IS NOT NULL THEN inv.remaining_qty ELSE f.inv_yds END, 2) as transferable_qty,
                    ROUND(CASE WHEN inv.roll IS NOT NULL THEN inv.remaining_qty ELSE f.inv_yds END, 2) as transfering_qty,
                    CASE WHEN c.pm_clr_addt_name IS NOT NULL THEN CONCAT(c.pm_clr_name, ' (', c.pm_clr_addt_name, ')') ELSE c.pm_clr_name END as clr_name,
                    CASE WHEN f.aw_clr_addt_name IS NOT NULL THEN CONCAT(f.aw_clr_name, ' (', f.aw_clr_addt_name, ')') ELSE f.aw_clr_name END as after_clr_group_name,
                     c.pm_clr_id as clr_id,inv.bin_id")
                    ->orderBy('f.id','asc')
                    ->get()->map(function($row) use (&$serial) {
                        $row->serial = $serial;
                        $row->checked = false;
                        $serial++;
                        return $row;
                    });
    }

    public function getRolls(Request $request)
    {
        $unit_id = isset($request->unit_id) ? $request->unit_id : null;

        $query = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                    ->join('mbm_store_inventory.fabric_colors as c','f.fc_id','c.id')
                    ->join('mbm_store_inventory.gate_in as g','f.gi_id','g.id')
                    ->leftJoin('mr_order_entry as o','f.order_id','o.order_id')
                    ->leftJoin('mr_order_entry as o2','f.gi_order_id','o2.order_id')
                    ->leftJoin('mr_style as s',DB::raw("COALESCE(NULLIF(o.mr_style_stl_id, 0), o2.mr_style_stl_id)"),'s.stl_id')
                    ->leftJoin('mr_purchase_order as po','f.po_id','po.po_id')
                    ->leftJoin('mbm_store_inventory.st_inventory as inv','f.roll_no','inv.roll')
                    ->whereIn('f.gi_id', $request->gi_ids)
                    ->where('g.packing_status', 2)
                    ->whereNotNull('f.art_id')
                    ->where(function ($q) {
                        $q->where(function ($qq) {
                            $qq->whereNotNull('f.order_id')->where('f.order_id', '!=', 0);
                        })->orWhere(function ($qq) {
                            $qq->whereNotNull('f.gi_order_id')->where('f.gi_order_id', '!=', 0);
                        });
                    });

        if (!empty($unit_id) && $unit_id != 0) {
            $query = $query->where('f.unit_id', $unit_id);
        }
        $serial = 1;
        return $query->selectRaw("f.id,f.roll_no,f.sup_roll_no,o.order_code, o.order_id, o2.order_code as gi_order_code, o2.order_id as gi_order_id, s.stl_no, s.stl_id, po.po_no,f.wash_shrinkage_status,f.fp_status,f.inv_yds,
                    ROUND(CASE WHEN inv.roll IS NOT NULL THEN inv.remaining_qty ELSE f.inv_yds END, 2) as transferable_qty,
                    ROUND(CASE WHEN inv.roll IS NOT NULL THEN inv.remaining_qty ELSE f.inv_yds END, 2) as transfering_qty,
                    CASE WHEN c.pm_clr_addt_name IS NOT NULL THEN CONCAT(c.pm_clr_name, ' (', c.pm_clr_addt_name, ')') ELSE c.pm_clr_name END as clr_name,
                    CASE WHEN f.aw_clr_addt_name IS NOT NULL THEN CONCAT(f.aw_clr_name, ' (', f.aw_clr_addt_name, ')') ELSE f.aw_clr_name END as after_clr_group_name,
                     c.pm_clr_id as clr_id,inv.bin_id, g.id as gi_id")
                    ->orderBy('f.id','asc')
                    ->get()->map(function($row) use (&$serial) {
                        $row->serial = $serial;
                        $row->checked = false;
                        $serial++;
                        return $row;
                    });
    }
}
