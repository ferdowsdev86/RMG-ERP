<?php
namespace App\Services\StoreInventory;

use App\Models\Hr\Unit;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\StoreInventory\GateIn;
use App\Packages\Pagination\Paginator;
use App\Models\Commercial\ImportMaster;
use App\Models\StoreInventory\StInventory;
use App\Exceptions\UserDisplayableException;
use App\Models\StoreInventory\FabricSummary;
use App\Models\StoreInventory\GateInDetails;
use App\Models\StoreInventory\InspectionFabric;
use App\Models\StoreInventory\InspectionMaster;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\StoreInventory\StoreInventoryStocks;
use App\Exports\StoreInventory\TransferInventoryExport;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class TransferInventoryService
{
    public function index()
    {
        $data['uom'] = uom_4_select();
        $data['units'] = Unit::select('hr_unit_id','hr_unit_short_name')->whereIn('hr_unit_id',[1,2,3])->get();
        $data['user_unit_id'] = auth()->user()->employee->as_unit_id;
        $data['current_date'] = date('Y-m-d');
        return $data;
    }

    public function dataTable($request)
    {
        $myUnitPermissions = explode(',', auth()->user()->unit_permissions);

        $units = unit_by_id()->toArray();

        $query = DB::table('mbm_production.pr_challan_master as c')
                ->select("c.id", "c.challan_no as transfered_challan", "sg.challan_no", "c.challan_date", "c.total_rolls", "c.total_roll_qty", 
                "sg.gate_in_code as source_gate_in", "dg.gate_in_code as destination_gate_in", 
                "sg.receiver_unit_id as source_unit_id", "dg.receiver_unit_id as destination_unit_id",
                )
                ->join('mbm_store_inventory.gate_in as sg', 'sg.id', 'c.gi_id')
                ->join('mbm_store_inventory.gate_in as dg', 'dg.id', 'c.new_gi_id')
                ->where(function ($q) use ($myUnitPermissions) {
                    return $q->whereIn('sg.receiver_unit_id', $myUnitPermissions)->orWhereIn('dg.receiver_unit_id', $myUnitPermissions);
                });

        if ($request->has('search') && $request->search != '') {
            $query->where('c.challan_no', 'LIKE', '%'.$request->search.'%');
        }

        if ($request->has('search') && $request->search != '') {
            $query->orWhere('sg.challan_no', 'LIKE', '%'.$request->search.'%');
        }

        $query = $query->where('challan_type', 3);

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
        
        // $query = DB::table('mbm_production.pr_challan_master as c')
        //     ->join('mbm_store_inventory.gate_in as g','c.gi_id','g.id')
        //     ->select('c.*','g.challan_no as gate_in_challan')
        //     // ->where([['c.challan_type',3],['c.unit_id',auth()->user()->employee->as_unit_id]])
        //     ->where('c.challan_type',3)
        //     ->where('c.unit_id', auth()->user()->employee->as_unit_id)
        //     // ->where('c.to_unit_id', auth()->user()->employee->as_unit_id)
        //     ->when($request->filled('challan_no'), function ($q) use ($request) {
        //         $q->where('c.challan_no', 'like', "%{$request->challan_no}%");
        //     })
        //     ->when($request->filled('gate_in_challan'), function ($q) use ($request) {
        //         $q->where('g.challan_no', 'like', "%{$request->challan_no}%");
        //     })
        //     ->when($request->filled('unit_id'), function ($q) use ($request) {
        //         $q->where('c.unit_id', 'like', "%{$request->unit_id}%");
        //     })
        //     ->when($request->filled('unit_name'), function ($q) use ($request) {
        //         $q->where('c.destination', 'like', "%{$request->unit_name}%");
        //     })
        //     ->when($request->filled('search'), function ($q) use ($request) {
        //     $q->where(function ($o) use ($request) {
        //         $o->where('c.challan_no', 'like', "%{$request->search}%")
        //         ->orWhere('g.challan_no', 'like', "%{$request->search}%")
        //         ->orWhere('c.destination', 'like', "%{$request->search}%");
        //     });
        //     })
        //     ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
        //         $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        //     })
        //     ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
        //         $q->orderByDesc('c.id');
        //     });

        // if ($request->per_page == 'All' && $query->count() > 0) {
        //     $per_page = $query->count();
        // } else if ($request->per_page == 'All' && $query->count() == 0) {
        //     $per_page = 1;
        // } else {
        //     $per_page = $request->per_page;
        // }
        // $query = $query->paginate($per_page);
        // // dd(DB::getQueryLog());
        // return new QueryBuilderBaseDataTableCollection($query);
    }

    public function show(int $id)
    {
        $challan  = DB::table('mbm_production.pr_challan_master as c')
                        ->join('mbm_store_inventory.gate_in as g','c.new_gi_id','g.id')
                        ->join('hr_unit as from_unit','c.unit_id','from_unit.hr_unit_id')
                        ->join('hr_unit as to_unit','g.receiver_unit_id','to_unit.hr_unit_id')
                        ->join('mr_supplier as s','g.mr_supplier_id','s.sup_id')
                        ->selectRaw("c.*,g.challan_no as gate_in_challan,g.mr_buyer_b_id as buyer_id,from_unit.hr_unit_name,
                        from_unit.hr_unit_short_name,  from_unit.hr_unit_address,from_unit.hr_unit_telephone,
                        from_unit.hr_unit_logo,to_unit.hr_unit_name as to_hr_unit_name,to_unit.hr_unit_address as to_hr_unit_address,s.sup_name")
                        ->where('c.id',$id)
                        ->first();

        $challan->rolls = collect(DB::table('mbm_store_inventory.st_inspection_fabric as f')
            ->join('mbm_store_inventory.st_inspection_master as im','f.inspection_id','im.id')
            ->join('mbm_store_inventory.gate_in as g','im.gi_id','g.id')
            ->leftJoin('mr_order_entry as o','f.order_id','o.order_id')
            ->leftJoin('mr_style as s','f.stl_id','s.stl_id')
            ->leftJoin('mr_purchase_order as po','f.po_id','po.po_id')
            ->leftJoin('mbm_store_inventory.st_inventory as inv','f.roll_no','inv.roll')
            ->where('im.gi_id',$challan->new_gi_id)
            ->selectRaw("f.id,f.roll_no,f.sup_roll_no,o.order_code,s.stl_no,po.po_no,f.inspection_entry_status,
            f.inspection_status,f.inv_yds,f.clr_group_name,inv.bin_id,f.clr_name")
            ->orderBy('f.id','asc')
            ->get()
        )->chunk(50);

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
            $rolls = DB::table('mbm_store_inventory.st_inspection_fabric as f')
                        ->join('mbm_store_inventory.st_inspection_master as im','f.inspection_id','im.id')
                        ->join('mbm_store_inventory.gate_in as g','im.gi_id','g.id')
                        ->leftJoin('mr_order_entry as o','f.order_id','o.order_id')
                        ->leftJoin('mr_style as s','f.stl_id','s.stl_id')
                        ->leftJoin('mr_purchase_order as po','f.po_id','po.po_id')
                        ->leftJoin('mbm_store_inventory.st_inventory as inv','f.roll_no','inv.roll')
                        ->leftJoin('mbm_store_inventory.gate_in_details as gid','f.gi_child_id','gid.id')
                        ->where('im.gi_id',$request->gi_id)
                        ->whereIn('f.id',$request->rolls)
                        ->selectRaw("f.id,f.roll_no,f.sup_roll_no,f.order_id,f.stl_id,f.inspection_entry_status,f.inspection_id,f.gi_child_id,
                        f.inspection_status,f.inv_yds,f.clr_group_name,inv.bin_id,f.clr_group_id,f.clr_group_code,f.after_clr_group_id,gid.art_id,
                        gid.mr_cat_item_id,g.receiver_unit_id,f.reference_clr_id,f.clr_name,f.reference_clr_code,
                        CONCAT(CONCAT(CONCAT(CONCAT(f.order_id,'_',f.after_clr_group_id),'_',gid.mr_cat_item_id),'_',gid.art_id),'_',g.receiver_unit_id) AS stock_key")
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
                        'clr_id' => $roll->after_clr_group_id,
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
                        if($order_stock->qty < $stock_order->qty) {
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

            if ($request->saveOrTransfer == 1) {
                DB::table('mbm_store_inventory.st_inspection_fabric_child')->whereIn('inspection_fabric_id',collect($rolls)->pluck('id')->all())->delete();
                DB::table('mbm_store_inventory.st_inspection_fabric_defect')->whereIn('ins_fab_id',collect($rolls)->pluck('id')->all())->delete();
            }

            $old_gate_in = GateIn::findOrFail($request->gi_id);
            $new_gate_in = $old_gate_in->replicate()->fill([
                'gate_in_code' => date('ymdHis') . substr(number_format(time() * rand(), 0, '', ''), 0, 3),
                'receiver_unit_id' => $request->to_unit_id,
                // 'package' => $request->total_rolls,
                'package' => $old_gate_in->package,
                'ref_gi_id' => $request->gi_id,
                'status' => 0,
                'gi_type' => '0',
                'grn_status' => 2,
                'package_status' => 1,
                'send_status' => null,
                'receive_status' => null,
                'shrinkage_sheet' => null,
            ]);
            $new_gate_in->save();
            // $old_gate_in->package = $old_gate_in->package - $request->total_rolls;

            // $old_gate_in->update();

            $challan_no = $request->challan_no;
            $collection = collect($request->all())->except(['rolls','to_unit_id','saveOrTransfer'])->merge([
                'new_gi_id' => $new_gate_in->id,
                'challan_no' => $challan_no,
                'created_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s')
            ])->all();

            $challan = DB::table('mbm_production.pr_challan_master')->insertGetId($collection);

            $old_inspection_master = InspectionMaster::findOrFail(collect($rolls)->first()->inspection_id);
            $new_inspection_master = $old_inspection_master->replicate()->fill([
                'gi_id' => $new_gate_in->id,
                'inspection_date' => null,
                'total_avg_point' => null,
                'width' => null,
                'weight' => null,
                'ship_description' => null,
                'shrinkage_group' => null,
                'shade' => null,
                'qty' => $request->total_roll_qty,
                'inspection_result' => '0',
                'package_qty' => $request->total_roll_qty,
                'comment' => null,
                'gi_type' => 2,
                'receiver_unit_id' => $request->to_unit_id,
            ]);
            $new_inspection_master->save();

            $old_inspection_master->qty = $old_inspection_master->qty - $request->total_roll_qty;
            // $old_inspection_master->package_qty = $old_inspection_master->package_qty - $request->total_rolls;

            $old_inspection_master->update();

            if($old_gate_in->import_master_id) {
                ImportMaster::findOrFail($old_gate_in->import_master_id)->update(['store_receive_status' => 3]);
            }

            //Gate in details data
            $gate_in_details = collect($rolls)->whereNotNull('gi_child_id')->groupBy('gi_child_id')->map(function($q,$key) {
                return (Object)[
                    'id' => $key,
                    'receive_qty' => collect($q)->sum('inv_yds'),
                    'roll_qty' => collect($q)->count(),
                ];
            })->values();

            if(count($gate_in_details) > 0) {
                foreach ($gate_in_details as $item) {
                    $gi_child = GateInDetails::findOrFail($item->id);
                    if($gi_child) {
                        $gi_child->receive_qty = $gi_child->receive_qty - $item->receive_qty;
                        $gi_child->roll_qty = $gi_child->roll_qty - $item->roll_qty;
                        if($gi_child->receive_qty > 0) {
                            $gi_child->update();//If qty is greater than zero then update
                        } else {
                            $gi_child->delete();//If qty is zero then delete the record
                        }
                    }
                }
            }

            $rollIds = collect($rolls)->pluck('id')->toArray();//plucked all roll ids
            [$clrNames, $referenceClrIds, $referenceClrCodes, $orderQty, $styleQty, $fabricColor] = [[], [], [], [], [], []]; //Initialized all empty array

            foreach ($rolls as $roll) {
                $clrNames[$roll->id] = $roll->clr_group_name;
                $referenceClrIds[$roll->id] = $roll->clr_group_id;
                $referenceClrCodes[$roll->id] = $roll->clr_group_code;
                if($roll->order_id) {
                    if(isset($orderQty[$roll->order_id])) {
                        $orderQty[$roll->order_id]['receive_qty'] += $roll->inv_yds;
                        $orderQty[$roll->order_id]['total_roll']  += 1;
                    } else {
                        $orderQty[$roll->order_id] = ['receive_qty' => $roll->inv_yds,'total_roll' => 1];
                    }
                }
                if($roll->stl_id) {
                    if(isset($styleQty[$roll->stl_id])) {
                        $styleQty[$roll->stl_id]['receive_qty'] += $roll->inv_yds;
                        $styleQty[$roll->stl_id]['total_roll'] += 1;
                    } else {
                        $styleQty[$roll->stl_id] = ['receive_qty' => $roll->inv_yds,'total_roll' => 1];
                    }
                }
                if($roll->reference_clr_id && $roll->clr_name && $roll->reference_clr_code) {
                    $color_key = $request->gi_id.'_'.$roll->reference_clr_id.'_'.$roll->clr_name.'_'.$roll->reference_clr_code;
                    if(isset($fabricColor[$color_key])) {
                        $fabricColor[$color_key]['receive_qty'] += $roll->inv_yds;
                        $fabricColor[$color_key]['total_roll']  += 1;
                    } else {
                        $fabricColor[$color_key] = ['receive_qty' => $roll->inv_yds,'total_roll' => 1];
                    }
                }
            }
            //Update fabric summary
            $fabricSummaries = FabricSummary::where('gate_in_id',$request->gi_id)->get();
            if(!$fabricSummaries->isEmpty()) {
                foreach ($fabricSummaries as $fabricSummary) {
                    $color_key = $fabricSummary->gate_in_id.'_'.$fabricSummary->reference_clr_id.'_'.$fabricSummary->reference_clr_name.'_'.$fabricSummary->reference_clr_code;
                    if(isset($fabricColor[$color_key])) {
                        $fabricSummary->qty = $fabricSummary->qty - $fabricColor[$color_key]['receive_qty'];
                        $fabricSummary->act_qty = $fabricSummary->act_qty - $fabricColor[$color_key]['receive_qty'];
                        $fabricSummary->roll_qty =  $fabricSummary->roll_qty - $fabricColor[$color_key]['total_roll'];
                        $color_styles = json_decode($fabricSummary->style_summary);
                        if(collect($color_styles)->count() > 0) {
                            $color_styles =  collect($color_styles)->map(function($s) use ($styleQty) {
                                $s->receive_qty = isset($styleQty[$s->stl_id]) ? ($s->receive_qty - $styleQty[$s->stl_id]['receive_qty']) : $s->receive_qty;
                                $s->total_roll = isset($styleQty[$s->stl_id]) ? ($s->total_roll - $styleQty[$s->stl_id]['total_roll']) : $s->total_roll;
                                return $s;
                            })->values()->all();
                            $fabricSummary->style_summary = json_encode($color_styles);
                        }
                        $color_orders = json_decode($fabricSummary->order_summary);
                        if(collect($color_orders)->count() > 0) {
                            $color_orders =  collect($color_orders)->map(function($o) use ($orderQty){
                                $o->receive_qty = isset($orderQty[$o->order_id]) ? ($o->receive_qty - $orderQty[$o->order_id]['receive_qty']) : $o->receive_qty;
                                $o->total_roll = isset($orderQty[$o->order_id]) ? ($o->total_roll - $orderQty[$o->order_id]['total_roll']) : $o->total_roll;
                                if (!isset($o->disable)) {
                                    $o->disable = 0;
                                }
                                $o->disable = isset($orderQty[$o->order_id]) ? ($o->disable - (isset($orderQty[$o->order_id]['disable']) ? $orderQty[$o->order_id]['disable'] : 0)) : $o->disable;
                                return $o;
                            })->values()->all();
                            $fabricSummary->order_summary = json_encode($color_orders);
                        }
                        $fabricSummary->save();
                    }
                }
            }
            //Update all transfered fabric rolls
            $inspectionUpdateData = [
                'clr_name' => DB::raw("CASE id " . implode(" ", array_map(function ($id) use ($clrNames) {
                    return "WHEN {$id} THEN '{$clrNames[$id]}' ";
                }, $rollIds)) . "END"),
                'reference_clr_id' => DB::raw("CASE id " . implode(" ", array_map(function ($id) use ($referenceClrIds) {
                    return "WHEN {$id} THEN '{$referenceClrIds[$id]}' ";
                }, $rollIds)) . "END"),
                'reference_clr_code' => DB::raw("CASE id " . implode(" ", array_map(function ($id) use ($referenceClrCodes) {
                    return "WHEN {$id} THEN '{$referenceClrCodes[$id]}' ";
                }, $rollIds)) . "END"),
                'inspection_id' => $new_inspection_master->id,
                'receiver_unit_id' => $request->to_unit_id
            ];

            if ($request->saveOrTransfer == 1) {
                $inspectionUpdateData = array_merge($inspectionUpdateData, [
                    'gi_child_id' => null,
                    'shrinkage_group' => null,
                    'shade' => null,
                    'act_width' => null,
                    'shrinkage_length' => null,
                    'shrinkage_width' => null,
                    'inspection_status' => null,
                    'inspected_by' => null,
                    'total_points' => null,
                    'avg_point_per_100sq' => null,
                    'remarks' => null,
                    'avg_point' => null,
                    'fabric_length' => null,
                    'inspection_date' => null,
                    'total_first_pt' => null,
                    'total_second_pt' => null,
                    'total_third_pt' => null,
                    'total_fourth_pt' => null,
                    'inv_point' => null,
                    'inv_weight' => null,
                    'inv_net_weight' => null,
                    'result' => null,
                    'comment' => null,
                    'fabric_width' => null,
                    'fabric_width_first' => null,
                    'fabric_width_middle' => null,
                    'fabric_width_last' => null,
                    'after_clr_id' => null,
                    'weight_record_prepared_by' => null,
                    'cutable_witdh' => null,
                    'inspection_entry_status' => null,
                    'barcode_status' => null,
                    'avg_shrinkage_length' => null,
                    'avg_shrinkage_width' => null,
                    'clr_group_id' => null,
                    'clr_group_name' => null,
                    'clr_group_code' => null,
                    'binable' => null,
                    'st_inspection_result_id' => null,
                    'after_clr_group_id' => null,
                    'after_clr_group_name' => null,
                    'after_clr_group_code' => null,
                ]);
            }
            // dd($inspectionUpdateData);
            $inspection_update = InspectionFabric::whereIn('id', $rollIds)->update($inspectionUpdateData);

            if($inspection_update)
            {
                $data['status'] = 'success';
                $data['message'] = "Challan No. $challan_no has been created successfully.";
            }else{
                $data['message'] = 'Failed to create challan! Try again.';
            }
            

            DB::commit();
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

    public function roll_list(int $gi_id)
    {
        if (request()->has('unit_id'))
        $query = DB::table('mbm_store_inventory.st_inspection_fabric as f')
                    ->join('mbm_store_inventory.st_inspection_master as im','f.inspection_id','im.id')
                    ->join('mbm_store_inventory.gate_in as g','im.gi_id','g.id')
                    ->leftJoin('mr_order_entry as o','f.order_id','o.order_id')
                    ->leftJoin('mr_style as s','f.stl_id','s.stl_id')
                    ->leftJoin('mr_purchase_order as po','f.po_id','po.po_id')
                    ->leftJoin('mbm_store_inventory.st_inventory as inv','f.roll_no','inv.roll')
                    ->where('im.gi_id',$gi_id);

        if (request()->has('unit_id') && request()->unit_id != '') {
            $query = $query->where('g.receiver_unit_id', request()->unit_id);
        }

        $serial = 1;
        return $query->selectRaw("f.id,f.roll_no,f.sup_roll_no,o.order_code, o.order_id, s.stl_no, s.stl_id, po.po_no,f.inspection_entry_status,
                    f.inspection_status,f.inv_yds,f.clr_group_name,inv.bin_id,f.clr_group_name as clr_name, f.clr_group_id as clr_id,f.after_clr_group_name")
                    ->orderBy('f.id','asc')
                    ->get()->map(function($row) use (&$serial) {
                        $row->serial = $serial;
                        $row->checked = false;

                        $serial++;

                        return $row;
                    });
    }
}
