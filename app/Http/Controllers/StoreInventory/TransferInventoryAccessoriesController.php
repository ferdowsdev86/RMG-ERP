<?php
namespace App\Http\Controllers\StoreInventory;

use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Production\PrChallanAccessories;
use App\Models\Production\PrChallanMaster;
use App\Models\StoreInventory\StAccessoriesDetail;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\StStocks;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Rap2hpoutre\FastExcel\FastExcel;

class TransferInventoryAccessoriesController extends Controller
{
    private const COLUMNS = [
        ['key' => 'art_name', 'value' => 'Article','visible' => false],
        ['key' => 'po_no', 'value' => 'PO No.','visible' => false],
        ['key' => 'cnt_name', 'value' => 'Country','visible' => false],
        ['key' => 'clr_name', 'value' => 'Color','visible' => false],
        ['key' => 'size_no', 'value' => 'Size','visible' => false],
        ['key' => 'tape_color', 'value' => 'Tape Color','visible' => false],
        ['key' => 'size_length', 'value' => 'Measurement','visible' => false],
        ['key' => 'shade_name', 'value' => 'Shade','visible' => false],
        ['key' => 'tex_name', 'value' => 'Tex','visible' => false],
        ['key' => 'brand_name', 'value' => 'Brand','visible' => false],
    ];


    public function index()
    {
        return view('store_inventory.index');
    }

    public function userUnitPermission()
    {
        $unitPermission = explode(',', auth()->user()->unit_permissions);
        return response()->json($unitPermission);
    }


    public function dataTable(Request $request)
    {
        $query = DB::table('mbm_production.pr_challan_master as pcm')
            ->leftJoin('hr_unit as u','pcm.unit_id','u.hr_unit_id')
            ->leftJoin('hr_unit as h','pcm.to_unit_id','h.hr_unit_id')
            ->leftJoin('users as us','pcm.created_by','us.id')
            ->leftJoin('users as us2','pcm.received_by','us2.id')
            ->select('pcm.*','u.hr_unit_short_name as from_unit','h.hr_unit_short_name as to_unit','us.name as sender','us2.name as receiver',
            DB::raw('(SELECT SUM(cg.receive_qty) FROM mbm_production.pr_challan_accessories as cg WHERE cg.pr_challan_master_id=pcm.id) as received_qty'))
            ->when($request->filled('challan_no'), function ($q) use ($request) {
                $q->where('pcm.challan_no', 'like', "%{$request->challan_no}%");
            })
            ->when($request->filled('from_unit'), function ($q) use ($request) {
                $q->where('pcm.unit_id',$request->from_unit);
            })
            ->when($request->filled('to_unit'), function ($q) use ($request) {
                $q->where('pcm.to_unit_id', $request->to_unit);
            })
            ->when(isset($request->receive_status) && !empty($request->receive_status), function ($q) use ($request) {
                if($request->receive_status == 1)
                {
                    $q->where('pcm.receive_status',1);
                }elseif ($request->receive_status == 2) {
                    $q->where('pcm.receive_status', '<>',1);
                }
            })
            ->when($request->filled('from_date') && $request->filled('to_date'), function ($q) use ($request) {
                $q->whereBetween('pcm.challan_date', [$request->from_date,$request->to_date]);
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($o) use ($request) {
                    $o->where('pcm.challan_no', 'like', "%{$request->search}%")
                    ->orWhere('u.hr_unit_short_name', 'like', "%{$request->search}%")
                    ->orWhere('h.hr_unit_short_name', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
                $q->orderByDesc('id');
            })
            ->where('pcm.challan_type',3)
            ->where('pcm.rm_garment',1)
            ->where('pcm.material_type',2)
            ->where('pcm.draft_status',2)
            ->whereNull('pcm.os_unit_id');
            // ->when(!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Developer'), function ($q) {
            //     $q->whereIn('pcm.to_unit_id',collect(unit_by_id())->pluck('hr_unit_id')->all());
            // });
           

        if($request->excel == true || $request->csv == true){
            if($request->excel == 'true'){
                $filename = 'challan-receive-report.xlsx';
            }else if($request->csv == 'true'){
                $filename = 'challan-receive-report.csv';
            }
            $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) {
                return [
                    'Challan No.' => $row->challan_no,
                    'Challan Date' => $row->challan_date,
                    'From Unit' => $row->from_unit,
                    'To Unit' => $row->to_unit,
                    'Total Qty' => (int) $row->shift_qty,
                    'Status' => $row->receive_status == 1 ? 'Received' : 'Pending',
                    'Send By' => $row->sender,
                    'Receive By' => $row->receiver,
                    'Receive At' => $row->received_time ? date('d-m-Y h:i:s A', strtotime($row->received_time)) : null,

                ];
            });
            $explodedPath = explode('/', $exportedFilePath);
            $fileName = $explodedPath[count($explodedPath) - 1];
            return response()->json(['download' => config('app.url').$fileName]);
        }

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $query = $query->paginate($per_page);

        return new QueryBuilderBaseDataTableCollection($query);
    }

    public function show($id)
    {
        $masterData = DB::table('mbm_production.pr_challan_master as pcm')
            ->leftJoin('hr_unit as u','pcm.unit_id','u.hr_unit_id')
            ->leftJoin('hr_unit as h','pcm.to_unit_id','h.hr_unit_id')
            ->leftJoin('users as us','pcm.created_by','us.id')
            ->leftJoin('users as us2','pcm.received_by','us2.id')
            ->select('pcm.*','u.hr_unit_short_name as from_unit','h.hr_unit_short_name as to_unit','us.name as sender','us2.name as receiver')
            ->where('pcm.id',$id)
            ->first();
        $accessories = DB::table('mbm_production.pr_challan_accessories as a')
        ->leftJoin('mbm_store_inventory.st_inventory as si','a.st_inv_id','si.id')
        ->leftJoin('uom as u','a.uom_id','u.id')
        ->where('pr_challan_master_id',$id)
        ->selectRaw('a.*, si.acc_code, u.measurement_name as uom_name')
        ->orderBy('id','asc')
        ->get();
        $visibilityConditions = [
            'art_name'       => $accessories->whereNotNull('art_name')->count() > 0,
            'po_no'      => $accessories->whereNotNull('po_no')->count() > 0,
            'cnt_name'      => $accessories->whereNotNull('cnt_name')->count() > 0,
            'clr_name'      => $accessories->whereNotNull('clr_name')->count() > 0,
            'size_no'     => $accessories->whereNotNull('size_no')->count() > 0,
            'tape_color'     => $accessories->whereNotNull('tape_color')->count() > 0,
            'size_length'   => $accessories->whereNotNull('size_length')->count() > 0,
            'shade_name' => $accessories->whereNotNull('shade_name')->count() > 0,
            'tex_name'    => $accessories->whereNotNull('tex_name')->count() > 0,
            'brand_name'       => $accessories->whereNotNull('brand_name')->count() > 0
        ];

        $columns = array_map(function ($column) use ($visibilityConditions) {
            return [
                'key' => $column['key'],
                'value' => $column['value'],
                'visible' => $visibilityConditions[$column['key']] ?? false,
                'filter' => null
            ];
        }, self::COLUMNS);
        $masterData->accessories = $accessories;
        $masterData->columns = $columns;
        return response()->json($masterData);
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        $id = $request->id;
        $challanMaster = PrChallanMaster::where('id', $id)->lockForUpdate()->first();
        if (!$challanMaster) {
            return response()->json(['status' => 'error', 'message' => 'Challan not found.']);
        }
        if ($challanMaster->receive_status == 1) {
            return response()->json(['status' => 'error', 'message' => 'Challan already received.']);
        }
        $accessories = collect($request->accessories)->filter(function ($item) {
            return isset($item['receive_qty']) && $item['receive_qty'] > 0;
        })->map(function($item){
            $item['group_key'] = implode('-', [
                $item['order_id'] ?? '',
                $item['unit_id'] ?? '',
                $item['item_id'] ?? 0,
                $item['po_id'] ?? 0,
                $item['cnt_id'] ?? 0,
                $item['clr_id'] ?? 0,
                $item['size_id'] ?? 0,
                $item['tape_id'] ?? 0,
                $item['size_length'] ?? 0,
                $item['shade_id'] ?? 0,
                $item['tex_id'] ?? 0,
                $item['thread_brand_id'] ?? 0,
                $item['bom_id'] ?? 0,
                $item['art_id'] ?? 0,
            ]);
            return $item;
        });
        DB::beginTransaction();
        try {
            foreach ($accessories as $acc) {
                $acc_data = StAccessoriesDetail::where('id', $acc['st_acc_details_id'])->lockForUpdate()->first();
                $new_acc_details_id = $new_st_inv_id = null;
                if($acc_data)
                {
                    if((float) $acc_data->receive_qty >= (float) $acc['receive_qty'])
                    {
                        if((float) $acc_data->receive_qty == (float) $acc['receive_qty'])
                        {
                            $acc_data->unit_id = $challanMaster->to_unit_id;
                        }else{
                            $new_acc_data = $acc_data->replicate();
                            $new_acc_data->receive_qty = $acc['receive_qty'];
                            $new_acc_data->barcode = $new_acc_data->barcode.'01';
                            $new_acc_data->unit_id = $challanMaster->to_unit_id;
                            $new_acc_data->save();
                            $new_acc_details_id = $new_acc_data->id;
                            $acc_data->receive_qty = $acc_data->receive_qty - $acc['receive_qty'];
                        }
                        $acc_data->save();
                        
                    }else{
                        DB::rollBack();
                        $data['message'] = $acc['item_name'].' Barcode '.$acc['barcode'].' Challan No. '.$acc['challan_no'].' available qty is shorter than transfer qty';
                        return $data;
                    }
                }

                $acc_data = StInventory::where('id', $acc['st_inv_id'])->lockForUpdate()->first();
                if($acc_data)
                {
                    if((float) $acc_data->remaining_qty >= (float) $acc['receive_qty'])
                    {
                        if((float) $acc_data->remaining_qty == (float) $acc['receive_qty'])
                        {
                            $acc_data->unit_id = $challanMaster->to_unit_id;
                        }else{
                            $new_acc_inv_data = $acc_data->replicate();
                            $new_acc_inv_data->remaining_qty = $acc['receive_qty'];
                            $new_acc_inv_data->acc_code = $new_acc_inv_data->acc_code.'01';
                            $new_acc_inv_data->unit_id = $challanMaster->to_unit_id;
                            $new_acc_inv_data->save();
                            $new_st_inv_id = $new_acc_inv_data->id;
                            $acc_data->remaining_qty = $acc_data->remaining_qty - $acc['receive_qty'];
                        }
                        $acc_data->save();
                    }else{
                        DB::rollBack();
                        $data['message'] = $acc['item_name'].' Barcode '.$acc['barcode'].' Challan No. '.$acc['challan_no'].' available qty is shorter than transfer qty';
                        return $data;
                    }


                }
                $challan_acc = PrChallanAccessories::where('id', $acc['id'])->lockForUpdate()->first();
                if($challan_acc)                {
                    $challan_acc->receive_qty = $acc['receive_qty'];
                    $challan_acc->new_st_inv_id = $new_st_inv_id;
                    $challan_acc->new_acc_details_id = $new_acc_details_id;
                    $challan_acc->save();
                }
                
               
            }
             $stockData = $accessories->groupBy('group_key')->map(function($q){
                return $q->sum('receive_qty');
            });
            $groupKeys = $stockData->keys()->toArray();

            $existingStocks = StStocks::select('*', DB::raw("
                CONCAT(
                    order_id,'-',
                    unit_id,'-',
                    IFNULL(item_id,0),'-',
                    IFNULL(po_id,0),'-',
                    IFNULL(cnt_id,0),'-',
                    IFNULL(clr_id,0),'-',
                    IFNULL(size_id,0),'-',
                    IFNULL(tape_id,0),'-',
                    IFNULL(size_length,0),'-',
                    IFNULL(shade_id,0),'-',
                    IFNULL(tex_id,0),'-',
                    IFNULL(thread_brand,0),'-',
                    IFNULL(bom_id,0),'-',
                    IFNULL(art_id,0)
                ) as group_key
            "))
            ->whereIn(DB::raw("
                CONCAT(
                    order_id,'-',
                    unit_id,'-',
                    IFNULL(item_id,0),'-',
                    IFNULL(po_id,0),'-',
                    IFNULL(cnt_id,0),'-',
                    IFNULL(clr_id,0),'-',
                    IFNULL(size_id,0),'-',
                    IFNULL(tape_id,0),'-',
                    IFNULL(size_length,0),'-',
                    IFNULL(shade_id,0),'-',
                    IFNULL(tex_id,0),'-',
                    IFNULL(thread_brand,0),'-',
                    IFNULL(bom_id,0),'-',
                    IFNULL(art_id,0)
                )
            "), $groupKeys)
            ->lockForUpdate()
            ->get()
            ->keyBy('group_key');

            foreach ($stockData as $key => $value) {
                if (isset($existingStocks[$key])) {
                    $stock = $existingStocks[$key];
                    if((float) $stock->qty == (float) $value)
                    {
                        $stock->qty = 0;
                        $stock->receive_qty = 0;
                        $stock->updated_by  = auth()->id();
                        $stock->save();
                    }else{
                        $new_stock = $stock->replicate();
                        $new_stock->qty = $value;
                        $new_stock->receive_qty = $value;
                        $new_stock->unit_id = $challanMaster->to_unit_id;
                        $new_stock->save();

                        $stock->qty = max(0,$stock->qty - $value);
                        $stock->receive_qty = max(0,$stock->receive_qty - $value);
                        $stock->updated_by  = auth()->id();
                        $stock->save();
                    }
                    
                }
            }
            $updated = $challanMaster->update([
                'receive_status' => 1,
                'received_by' => auth()->id(),
                'received_time' => now()
            ]);
            if(!$updated)
            {
                DB::rollBack();
                $data['message'] = 'Failed to update challan master.';
                return $data;
            }
            DB::commit();
            $data = ['status' => 'success', 'message' => 'Challan received successfully.'];
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}