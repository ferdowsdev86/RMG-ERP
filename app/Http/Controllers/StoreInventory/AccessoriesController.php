<?php

namespace App\Http\Controllers\StoreInventory;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Models\StoreInventory\StStocks;
use Illuminate\Support\Facades\Validator;
use App\Models\StoreInventory\StInventory;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Merch\CmPiDetail;
use Rap2hpoutre\FastExcel\FastExcel;
class AccessoriesController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;

        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 800);
    }


    public function index()
    {
        return view("store_inventory.accessories_inventory");
    }

    public function libraryList()
    {
        $data['ware_houses'] = DB::table('mbm_store_inventory.st_warehouse')->select('id', 'name')->get()->keyBy('id');
        $data['bins'] = DB::table('mbm_store_inventory.st_bin')->select('name', 'id','warehouse_id')->get()->keyBy('id');
        $data['buyers'] = DB::table('mr_buyer')->get()->pluck('b_name', 'b_id');
        $data['units'] = unit_by_id();
        $data['suppliers'] = supplier_by_id();
        $data['items'] = item_by_id();
        return response()->json($data);
    }

    protected function sanitizeArrayInput($input)
    {
        if (isset($input) && is_array($input)) {
            return $input;
        }
        if (!empty($input)) {
            return $input;
        }
        return [];
    }

    public function dataTable(Request $request)
    {
        try {
        $filter = isset($request->filter) ? json_decode($request->filter) : [];

        $unit_id        = isset($filter->unit_name) ? $this->sanitizeArrayInput($filter->unit_name) : null;
        $buyer_id       = isset($filter->b_name) ? $this->sanitizeArrayInput($filter->b_name) : null;
        $warehouse_id   = isset($filter->warehouse) ? $this->sanitizeArrayInput($filter->warehouse) : null;
        $bin_id         = isset($filter->bin) ? $this->sanitizeArrayInput($filter->bin) : null;
        $item_id        = isset($filter->item_name) ? $this->sanitizeArrayInput($filter->item_name) : null;
        $sup_id         = isset($filter->sup_name) ? $this->sanitizeArrayInput($filter->sup_name) : null;
        $challan_no     = isset($filter->challan_no) ? $this->sanitizeArrayInput($filter->challan_no) : null;
        $acc_code       = isset($filter->acc_code) ? $this->sanitizeArrayInput($filter->acc_code) : null;
        $stl_no         = isset($filter->stl_no) ? $this->sanitizeArrayInput($filter->stl_no) : null;
        $order_code     = isset($filter->order_code) ? $this->sanitizeArrayInput($filter->order_code) : null;
        $received_qty   = isset($filter->received_qty) ? $this->sanitizeArrayInput($filter->received_qty) : null;

        $filters = count((array)$filter) > 0 ? [
            'unit_id' => ['column' => 'g.unit_id', 'value' => $unit_id,'type' => 'general'],
            'buyer_id' => ['column' => 'g.mr_buyer_b_id', 'value' => $buyer_id, 'type' => 'general'],
            'warehouse_id' => ['column' => 'inv.ware_house_id', 'value' => $warehouse_id, 'type' => 'general'],
            'bin_id' => ['column' => 'inv.bin_id', 'value' => $bin_id, 'type' => 'general'],
            'item_id' => ['column' => 'a.mr_cat_item_id', 'value' => $item_id, 'type' => 'general'],
            'sup_id' => ['column' => 'g.mr_supplier_id', 'value' => $sup_id, 'type' => 'general'],
            'challan_no' => ['column' => 'g.challan_no', 'value' => $challan_no, 'type' => 'like'],
            'acc_code' => ['column' => 'a.acc_code', 'value' => $acc_code, 'type' => 'like'],
            'stl_no' => ['column' => 'stl.stl_no', 'value' => $stl_no, 'type' => 'like'],
            'order_code' => ['column' => 'ord.order_code', 'value' => $order_code, 'type' => 'like'],
            'received_qty' => ['column' => 'a.received_qty', 'value' => $received_qty, 'type' => 'like'],
        ] : [];

        $query = DB::table("mbm_store_inventory.st_accessories_inspection_summary as a")
        ->join("mbm_store_inventory.gate_in_details as gd", "a.gi_child_id", "gd.id")
        ->join("mbm_store_inventory.gate_in as g", "g.id", "gd.gate_in_id")
        ->join("mr_order_entry as ord", "ord.order_id", "a.order_id")
        ->join("mr_style as stl", "stl.stl_id", "a.stl_id")
        ->leftJoin("mbm_store_inventory.st_inventory as inv", function ($join) {
            $join->on("a.id", "=", "inv.item_inspection_id")
                 ->where("inv.inspection_type", "=", "Accessories");
        })
        ->select(
            "a.nc_inspection_result",
            "a.inspection_result",
            "a.acc_code",
            "a.id",
            "gd.clr_id",
            "a.gi_child_id as gate_in_details_id",
            "a.gate_in_id",
            "a.nc_status",
            "a.checked_qty",
            "a.one_pt_five_status",
            "a.received_qty",
            "a.order_id",
            "a.mr_cat_item_id",
            "g.mr_supplier_id",
            "stl.stl_no",
            "ord.order_code",
            "g.mr_buyer_b_id",
            "g.challan_no",
            "a.stl_id as mr_style_stl_id",
            DB::raw("MAX(inv.bin_id) as bin_id"),
            DB::raw("MAX(inv.ware_house_id) as warehouse_id"),
            "g.unit_id","a.st_acc_inspection_id"
        )
        ->where(function ($q) {
            $q->where("a.inspection_result", 1)->orWhere("a.nc_inspection_result", 1);
        })

        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('a.acc_code', 'like', "%{$request->search}%")
                ->orWhere('a.received_qty','like', "%{$request->search}%")
                ->orWhere('g.challan_no','like', "%{$request->search}%")
                ->orWhere('stl.stl_no','like', "%{$request->search}%")
                ->orWhere('ord.order_code','like', "%{$request->search}%");
            });
        })
        ->groupBy("a.id");
        if(count($filters) > 0)
        {
            foreach ($filters as $filter) {
                if($filter['type'] == 'general' && !empty($filter['value']))
                {
                    $query->where($filter['column'], $filter['value']);
                }elseif ($filter['type'] == 'like' && !empty($filter['value'])) {
                    $query->where($filter['column'],'LIKE', "%".$filter['value']."%");
                }elseif ($filter['type'] == 'in' && count($filter['value']) > 0) {
                    $query->whereIn($filter['column'], $filter['value']);
                }
            }
        }

        $query = $query->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('a.id');
        });
        if(isset($request->excel) && $request->excel == 'download')
        {
            $data = $query->get();
            return $this->excelDownload($data);
        }
        $totalRecords = $query->count();
        $per_page = ($request->per_page === 'All') ? max($totalRecords, 1) : $request->per_page;
        $query = $query->paginate($per_page);
        } catch (\Throwable $th) {
            dd($th->getMessage());
        }
        return new QueryBuilderBaseDataTableCollection($query);
    }

    private function excelDownload($data)
    {
        $filename = storage_path('cheque-register.xlsx');
       (new FastExcel($data))->export($filename, function($q){
            return [
                'Unit' => $q->bankAccount->unit->hr_unit_short_name,
                'Bank Name' => $q->bankAccount->bank_name.' (A/C No.: '.$q->bankAccount->number.')',
                'Cheque No' => (int) $q->cheque_book_page->page_number,
                'Issue Date' => $q->cheque_date,
                'Beneficiary' => empty($q->beneficiary) && empty($q->subject_id) ? 'Cash' : ($q->beneficiary ? $q->beneficiary : $this->subject_data($q)),
                'Narration' => $q->narration,
                'Cheque Type' => $q->type == 'cash' ? 'Cash' : 'A/C Payee',
                'TDS Amount' => (float) $q->tax,
                'Vat' => (float) $q->vat,
                'Amount' => (float) $q->amount,
                'Prepared By' => $q->creator->name,
                'Print Status' => $q->cheque_book_page->print_status == 1 ? 'Printed' : 'Pending',
            ];
        });
        return response()->download($filename)->deleteFileAfterSend(true);
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $data["status"] = "error";
        DB::beginTransaction();
        try {
            $stockFlag = true;
            if($request->warehouse_id == $request->update_warehouse_id && $request->bin_id == $request->update_bin_id)
            {
                $data['status'] = 'warning';
                $data["message"] = "Updated Warehouse and Bin is same as previous!";
                return response()->json($data);
            }
            if($request->bin_id && ($request->bin_id != $request->update_bin_id))
            {
                $stockFlag = false;
            }

            // get gate in details
            $getGid = DB::table('mbm_store_inventory.gate_in_details as gd')
                ->select('gd.id', 'gd.cm_pi_details_id', 'gd.pi_id')
                ->where('gd.id', $request->gate_in_details_id)
                ->first();
            
            if ($getGid == null || $getGid->pi_id == null) {
                $data["message"] = "PI Info not found!, Please contact IT Team";
                return $data;
            }
            if ($getGid->cm_pi_details_id == null) {
                $getPi = DB::table('cm_pi_details')
                    ->select('id as pi_details_id', 'pi_qty', 'pi_value', 'depends_on', 'mr_order_bom_costing_booking_id as bom_id', 'pi_unit_price', 'garments_qty', 'consumption')
                    ->where('pi_id', $getGid->pi_id)
                    ->first();
                DB::table('mbm_store_inventory.gate_in_details')
                    ->where('id', $getGid->id)
                    ->update(['cm_pi_details_id' => $getPi->pi_details_id]);
            } else {
                $getPi = DB::table('cm_pi_details')
                    ->select('id as pi_details_id', 'pi_qty', 'pi_value', 'depends_on', 'mr_order_bom_costing_booking_id as bom_id', 'pi_unit_price', 'garments_qty', 'consumption')
                    ->where('id', $getGid->cm_pi_details_id)
                    ->first();
            }
            $item_id = $request->mr_cat_item_id;
            $pi_qty = $getPi->pi_qty ?? 0;
            $pi_value = $getPi->pi_value ?? 0;
            $pi_details_id = $getPi->pi_details_id;
            $unit_price = 0;
            if ($pi_qty > 0 && $pi_value > 0) {
                $unit_price = number_format((float)$pi_value / $pi_qty, 2, '.', '');
            }

            $accesories_detail_info = DB::table('mbm_store_inventory.st_accessories_details as sad')
                ->leftJoin('cm_pi_size_details as psd', 'sad.cm_pi_size_details_id', 'psd.id')
                ->leftJoin('cm_pi_zipper_details as pzd', 'sad.cm_pi_zipper_details_id', 'pzd.id')
                ->leftJoin('mbmcomm.import_child_pi as icp', 'sad.import_child_pi_id', 'icp.id')
                ->leftJoin('mbmcomm.import_child_item_details as icid', 'sad.import_child_details_id', 'icid.id')
                ->leftJoin('cm_pi_details as cpd', 'icid.cm_pi_details_id', 'cpd.id')
                ->selectRaw("sad.*,COALESCE(
                    CASE WHEN icp.qty > 0 THEN icp.imp_value/icp.qty END,
                    cpd.pi_unit_price,
                    psd.pi_price,
                    pzd.pi_price
                ) as unit_price,COALESCE(pzd.qty,psd.garment_qty,icp.garment_qty,cpd.garments_qty) as garment_qty,
                 COALESCE(psd.pi_unit_consumption,pzd.pi_unit_consumption,icp.consumption,cpd.consumption) as pi_consumption,
                COALESCE(icid.cm_pi_details_id,icp.cm_pi_details_id,psd.cm_pi_details_id,pzd.cm_pi_details_id) as cm_pi_details_id")
                ->where('st_acc_inspection_sum_id', $request->id)
                ->get();

            $bom_ids = DB::table('cm_pi_details')->where('id', $accesories_detail_info->pluck('cm_pi_details_id')->unique()->all())->pluck('mr_order_bom_costing_booking_id','id')->toArray();
            $st_inventory = [];
            $st_stock     = [];

            foreach ($accesories_detail_info as $value) {
                if($value->cm_pi_details_id == null){
                    $value->cm_pi_details_id = $getPi->pi_details_id;
                }
                if($value->pi_consumption == null){
                    $value->pi_consumption = $getPi->consumption;
                }
                if($value->garment_qty == null){
                    $value->garment_qty = $getPi->garments_qty;
                }
                $size_length    = $value->size_length;
                $size_id        = $value->size_id;
                $po_id          = $value->po_id;
                $uom_id         = $value->pi_uom_id;
                $depends_on     = $value->depends_on;
                $shade_id       = $value->shade_id;
                $tex_id         = $value->tex_id;
                $tape_id        = $value->tape_id;
                $art_id         = $value->art_id;
                $thread_brand   = $value->brand;
                $qty            = $value->receive_qty;
                $unit_price     = $value->unit_price??($getPi->pi_unit_price??null);
                $bom_id         = $bom_ids[$value->cm_pi_details_id] ?? ($getPi->bom_id??null);
                $order_id       = $request->order_id;
                $item_id        = $request->mr_cat_item_id;
                $clr_id         = $request->clr_id;
                $unit_id        = $request->unit_id;

                // Constructing the groupKey efficiently
                $groupKey = implode('_', [
                    $order_id, $clr_id, $item_id, $uom_id, $size_id, $tape_id,
                    $size_length, $shade_id, $thread_brand, $tex_id, $unit_id, $po_id, $bom_id
                ]);

                // Update stock quantity
                if($stockFlag)
                {
                    if (isset($st_stock[$groupKey])) {
                        $st_stock[$groupKey]['qty'] += $qty;
                        $st_stock[$groupKey]['receive_qty'] += $qty;
                        $st_stock[$groupKey]['garment_qty'] = $st_stock[$groupKey]['pi_consumption'] > 0 ? round($st_stock[$groupKey]['receive_qty']/$st_stock[$groupKey]['pi_consumption']) : 0;
                        // $st_stock[$groupKey]['garment_qty'] += $value->garment_qty;
                    } else {
                        $st_stock[$groupKey] = compact(
                            'order_id', 'item_id', 'clr_id', 'tape_id', 'size_length', 'shade_id',
                            'tex_id', 'size_id', 'unit_id', 'art_id', 'po_id', 'thread_brand', 'depends_on',
                            'bom_id', 'uom_id'
                        ) + [
                            'qty' => $qty,
                            'receive_qty' => $qty,
                            'order_qty' => $value->garment_qty,
                            'item_type' => 2,
                            'acc_type' => $tape_id ? 1 : ($shade_id ? 2 : 3),
                            'bin_id' => $request->update_bin_id,
                            'pi_consumption' => $value->pi_consumption,
                            'garment_qty' => $value->pi_consumption > 0 ? round($qty/$value->pi_consumption) : 0,
                            'created_by' => auth()->user()->id
                        ];
                    }
                }

                // Inventory data preparation
                $st_inventory = compact(
                    'order_id', 'item_id', 'clr_id', 'tape_id', 'size_length', 'shade_id',
                    'tex_id', 'size_id', 'unit_id', 'art_id', 'po_id', 'thread_brand', 'depends_on',
                    'uom_id', 'unit_price'
                ) + [
                    'item_inspection_id' => $request->id,
                    'ware_house_id' => $request->update_warehouse_id,
                    'bin_id' => $request->update_bin_id,
                    'inspection_id' => $request->st_acc_inspection_id,
                    'gate_in_id' => $request->gate_in_id,
                    'challan_no' => $request->challan_no,
                    'qty' => $qty,
                    'stock_qty' => $qty,
                    'remaining_qty' => $qty,
                    'gate_in_details_id' => $request->gate_in_details_id,
                    'pi_details_id' => $value->cm_pi_details_id,
                    'acc_code' => $request->acc_code,
                    'style_id' => $request->mr_style_stl_id,
                    'buyer_id' => $request->mr_buyer_b_id,
                    'inspection_type' => 'Accessories',
                    'created_by' => auth()->user()->id
                ];
                
                // Save inventory record
                $stInventoryData = StInventory::where([
                    'item_inspection_id' => $request->id,
                    'inspection_id' => $request->st_acc_inspection_id,
                    'gate_in_id' => $request->gate_in_id,
                    'clr_id' => $clr_id,
                    'sup_id' => $request->mr_supplier_id,
                    'style_id' => $request->mr_style_stl_id,
                    'buyer_id' => $request->mr_buyer_b_id,
                    'challan_no' => $request->challan_no,
                    'order_id' => $order_id,
                    'item_id' => $item_id,
                    'uom_id' => $uom_id,
                    'tape_id' => $tape_id,
                    'size_length' => $size_length,
                    'acc_code' => $request->acc_code,
                    'shade_id' => $shade_id,
                    'tex_id' => $tex_id,
                    'size_id' => $size_id,
                    'gate_in_details_id' => $request->gate_in_details_id,
                    'unit_id' => $unit_id,
                    'po_id' => $po_id,
                    'thread_brand' => $thread_brand,
                    'inspection_type' => 'Accessories',
                    'roll_stage' => 1//Inventory Stage
                ])->first();
                if($stInventoryData)
                {
                    if($stockFlag)
                    {
                        $stInventoryData->qty += $qty;
                        $stInventoryData->stock_qty += $qty;
                        $stInventoryData->remaining_qty += $qty;
                    }
                    $stInventoryData->ware_house_id = $request->update_warehouse_id;
                    $stInventoryData->bin_id = $request->update_bin_id;
                    $stInventoryData->updated_by = auth()->user()->id;
                    $stInventoryData->save();
                }else{
                    $stInventoryData = StInventory::create($st_inventory);
                }
                if (!$stInventoryData) {
                    DB::rollBack();
                    return response()->json(["status" => "error", "message" => "Failed to entry in inventory!"]);
                }
            }
            if($stockFlag)
            {
                foreach ($st_stock as $stock) {
                    $stockData = StStocks::where([
                            'order_id' => $order_id,
                            'item_id' => $item_id,
                            'clr_id' => $clr_id,
                            'tape_id' => $tape_id,
                            'size_length' => $size_length,
                            'shade_id' => $shade_id,
                            'tex_id' => $tex_id,
                            'size_id' => $size_id,
                            'unit_id' => $unit_id,
                            'po_id' => $po_id,
                            'thread_brand' => $thread_brand,
                            'bom_id' => $bom_id,
                            'uom_id' => $uom_id,
                            'item_type' => 2
                        ])->first();
                    if ($stockData) {
                        $stockData->qty += $stock['qty'];
                        $stockData->receive_qty += $stock['qty'];
                        $stockData->order_qty = $stock['garment_qty'];
                        $stockData->pi_consumption = collect([$stockData->pi_consumption,$stock['pi_consumption']])->avg();
                        $stockData->garment_qty = $stockData->pi_consumption > 0 ? round($stockData->receive_qty/$stockData->pi_consumption) : 0;
                        $stockData->updated_by = auth()->user()->id;
                        $stockData->save();
                    } else {
                        $stockData = StStocks::create($stock);
                    }
                    if (!$stockData) {
                        DB::rollBack();
                        return response()->json(["status" => "error", "message" => "Failed to entry in stock!"]);
                    }
                }
            }
            
            $data["status"] = "success";
            $data["message"] = "Data Saved Successfully";
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $data["message"] = $e->getMessage();

        }
        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function acc_po_search(Request $request)
    {
        $buyerId = DB::table('mbm_store_inventory.gate_in as g')
                        ->where('g.id', $request->gate_in)
                        ->value('g.mr_buyer_b_id');  // Returns single b_id or null if not found

        $data = DB::table('mr_purchase_order as p')
                    ->leftJoin('mr_order_entry as o', 'o.order_id', 'p.mr_order_entry_order_id')
                    ->leftJoin('mr_buyer as b', 'b.b_id', 'o.mr_buyer_b_id')
                    ->where('p.po_no', 'LIKE', "%{$request->search_text}%")
                    ->where('b.b_id', $buyerId)
                    ->where('p.export_qty', 0)
                    ->select('p.po_id as value', 'p.po_no as label')->get();

        return response()->json($data);
    }
}
