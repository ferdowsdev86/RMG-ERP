<?php

namespace App\Http\Controllers\Production\Challan;

use Validator;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use App\Models\Merch\OrderEntry;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Services\Finance\FinanceService;
use App\Models\Production\DailyProduction;
use App\Models\Production\PrChallanMaster;
use App\Exceptions\UserDisplayableException;
use App\Models\BillTracking\TrackingBooking;
use App\Models\Production\PrChallanWashColor;
use App\Models\Production\PrChallanChildGeneral;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Merch\MrPurchaseOrder;
use App\Models\Merch\PurchaseOrder;

class ChallanReceiveController extends Controller
{

    public function index()
    {
        if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Developer') || auth()->user()->canany(['Challan Receive Edit']))
        {
            $data['edit'] = true;
        }
        if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Developer') || auth()->user()->canany(['Challan Receive View']))
        {
            $data['view'] = true;
        }
        $data['units'] = Unit::where('hr_unit_id','<>',5)->select('hr_unit_short_name','hr_unit_id')->get();
        return view('production.challan.receive-list', compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbm_production.pr_challan_master as pcm')
            ->leftJoin('hr_unit as u','pcm.unit_id','u.hr_unit_id')
            ->leftJoin('hr_unit as h','pcm.to_unit_id','h.hr_unit_id')
            ->leftJoin('users as us','pcm.created_by','us.id')
            ->select('pcm.*','u.hr_unit_short_name as from_name','h.hr_unit_short_name as to_unit','us.name as sender',
            DB::raw('(SELECT SUM(cg.shift_qty) FROM mbm_production.pr_challan_wash_colors as cg WHERE cg.pr_challan_master_id=pcm.id) as shift_qty'),
            DB::raw('(SELECT SUM(cg.received_qty) FROM mbm_production.pr_challan_child_general as cg WHERE cg.pr_challan_master_id=pcm.id) as received_qty'))
            ->when($request->filled('challan_no'), function ($q) use ($request) {
                $q->where('pcm.challan_no', 'like', "%{$request->challan_no}%");
            })
            ->when($request->filled('from_unit'), function ($q) use ($request) {
                $q->where('pcm.unit_id',$request->from_unit);
            })
            ->when($request->filled('to_unit'), function ($q) use ($request) {
                $q->where('pcm.to_unit_id', $request->to_unit);
            })
            ->when(isset($request->wash_type) && !empty($request->wash_type), function ($q) use ($request) {
                $q->where('pcm.wash_type', $request->wash_type);
            })
            ->when(isset($request->po_no) && !empty($request->po_no), function ($q) use ($request) {
                $q->whereExists(function ($sub) use ($request) {
                    $sub->select(DB::raw(1))
                        ->from('mbm_production.pr_challan_child_general as pcg')
                        ->whereColumn('pcg.pr_challan_master_id', 'pcm.id')
                        ->where('pcg.po_no', 'like', '%' . $request->po_no . '%');
                });
            })
            ->when(isset($request->stl_no) && !empty($request->stl_no), function ($q) use ($request) {
                $q->whereExists(function ($sub) use ($request) {
                    $sub->select(DB::raw(1))
                        ->from('mbm_production.pr_challan_child_general as pcg')
                        ->whereColumn('pcg.pr_challan_master_id', 'pcm.id')
                        ->where('pcg.stl_no', 'like', '%' . $request->stl_no . '%');
                });
            })
            ->when(isset($request->clr_name) && !empty($request->clr_name), function ($q) use ($request) {
                $q->whereExists(function ($sub) use ($request) {
                    $sub->select(DB::raw(1))
                        ->from('mbm_production.pr_challan_child_general as pcg')
                        ->whereColumn('pcg.pr_challan_master_id', 'pcm.id')
                        ->where('pcg.clr_name', 'like', '%' . $request->clr_name . '%');
                });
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
                    ->orWhere('h.hr_unit_short_name', 'like', "%{$request->search}%")
                    ->orWhere('pcm.id', "{$request->search}");
                });
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
                $q->orderByDesc('id');
            })
            ->where('pcm.challan_type',2)
            ->where('pcm.draft_status',2)
            ->whereIn('pcm.wash_type',[1,2,3,4,5])
            ->when(!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Developer'), function ($q) {
                $q->whereIn('pcm.to_unit_id',collect(unit_by_id())->pluck('hr_unit_id')->all());
            });
           

        if($request->excel == true || $request->csv == true){
            if($request->excel == 'true'){
                $filename = 'challan-receive-report.xlsx';
            }else if($request->csv == 'true'){
                $filename = 'challan-receive-report.csv';
            }
             $wash_type = [1=>'Wash',2=>'Rewash',3=>'Reinstone',4=>'Return Production',5=>'Return Sewing'];
            $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use($wash_type) {
                return [
                    'Challan No.' => $row->challan_no,
                    'Challan Date' => $row->challan_date,
                    'From Unit' => $row->from_name,
                    'To Unit' => $row->to_unit,
                    'Total Qty' => (int) $row->shift_qty,
                    'Challan Type' => isset($wash_type[$row->wash_type]) ? $wash_type[$row->wash_type] : null,
                    'Status' => $row->receive_status == 1 ? 'Received' : 'Pending',
                    'Send By' => $row->sender,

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

    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            // dd($request->all());
            $challanMaster = PrChallanMaster::findOrFail($request->master_data['id']);
            $challanMaster->update(['receive_status'=>1,'received_by' => auth()->user()->id,'received_time'=>date('Y-m-d H:i:s')]);
            // if($challanMaster->to_unit_id == 1 || $challanMaster->unit_id == 1)
            // {
            //      if(count($request->wash_colors) > 0)
            //     {
            //         foreach ($request->wash_colors as $value) {
            //             if($value['received_qty'] > 0)
            //             {
            //                 $wc = PrChallanWashColor::findOrFail($value['id']);
            //                 $wc->received_qty = $value['received_qty'];
            //                 $wc->update();
            //             }
            //         }
            //     }
            //     $pr_challan_child_po = [];
            //     $colors = collect($request->wash_colors)->filter(function($q){
            //         return $q['received_qty'] > 0;
            //     })->values();
            //     if(count($colors) > 0 && $challanMaster->wash_type == 1)
            //     {
            //         foreach ($colors as $order) {
            //             $groupPos = DB::table('mr_purchase_order as po')
            //                 ->leftJoin("daily_productions as dp",function($join){
            //                         $join->on('dp.po_id','po.po_id')
            //                         ->where('dp.mr_operation_type_id',1);
            //                     })
            //                 ->leftJoin("mbm_os.os_daily_productions as gdp",'gdp.po_id','po.po_id')
            //                 ->where('po.mr_order_entry_order_id', $order['order_id'])
            //                 ->where('po.clr_id', $order['clr_id'])
            //                 ->where('po.po_qty','>',0)
            //                 ->selectRaw("po.po_id,po.po_no,po.po_qty,
            //                 (SUM(COALESCE(dp.prod_qty,0) + COALESCE(gdp.cutting_qty,0))-COALESCE(po.wash_receive_qty,0)) as available_receive_qty,
            //                 COALESCE(po.wash_receive_qty,0)-COALESCE(po.wash_delivery_qty,0) as available_delivery_qty,po.wash_reject_qty")
            //                 ->groupBy('po.po_id')
            //                 ->orderBy('po.po_ex_fty', 'asc')
            //                 ->orderBy('po.po_id','asc')
            //                 ->get();
            //             $orderData = OrderEntry::where('order_id', $order['order_id'])->lockForUpdate()->firstOrFail();
            //             $transferQty = (float) ($order['received_qty'] ?? 0);
            //             if(in_array($challanMaster->to_unit_id,[8,17])){
            //                 $orderData->wash_receive_qty = ($orderData->wash_receive_qty ?? 0) +  $transferQty;
            //                 $po_data = $groupPos->where('available_receive_qty','>',0)->values();
            //             }else{
            //                 $orderData->wash_delivery_qty = ($orderData->wash_delivery_qty ?? 0) +  $transferQty;
            //                 $orderData->wash_reject_qty = ($orderData->wash_reject_qty ?? 0) + $order['reject_qty'];
            //                  $po_data = $groupPos->where('available_delivery_qty','>',0)->values();
            //             }
            //             $orderData->update();

            //             foreach ($po_data as $po) {
            //                 if($transferQty <= 0) break;
            //                 $availableQty = in_array($challanMaster->to_unit_id,[8,17]) ? (float) $po->available_receive_qty : (float) $po->available_delivery_qty;
            //                 if($availableQty <= 0) continue;
            //                 $deductQty = $availableQty >= $transferQty ? $transferQty : $availableQty;
                            
            //                 $po = PurchaseOrder::where('po_id', $po->po_id)->lockForUpdate()->firstOrFail();
            //                 if(in_array($challanMaster->to_unit_id,[8,17])){
            //                     $po->wash_receive_qty = ($po->wash_receive_qty ?? 0) +  $deductQty;
            //                 }else{
            //                     $po->wash_delivery_qty = ($po->wash_delivery_qty ?? 0) +  $deductQty;
            //                     // $po->wash_reject_qty = ($po->wash_reject_qty ?? 0) +  $order['reject_qty'];
            //                 }
            //                 $po->update();
            //                 $pr_challan_child_po[] = [
            //                     'pr_challan_master_id' => $challanMaster->id,
            //                     'order_id'             => $order['order_id'],
            //                     'stl_id'               => $order['stl_id'],
            //                     'clr_id'               => $order['clr_id'],
            //                     'shift_qty'            => $deductQty,
            //                     'received_qty'         => $deductQty,
            //                     'order_code'           => $order['order_code'] ?? null,
            //                     'stl_no'               => $order['stl_no'] ?? null,
            //                     'clr_name'             => $order['clr_name'] ?? null,
            //                     'po_id'                => $po->po_id,
            //                     'po_no'                => $po->po_no,
            //                     'po_qty'               => $po->po_qty
            //                 ];
                            
            //                 $transferQty -= $deductQty;
            //             }
                        
            //         }
  
            //         if (!empty($pr_challan_child_po)) {
            //             PrChallanChildGeneral::insert($pr_challan_child_po);
            //         }
            //         $status = $this->washProduction($challanMaster,9);
            //         if($status == false)
            //         {
            //             DB::rollBack();
            //             $data['message'] = "Failed to insert production data";
            //             return response()->json($data);
            //         }
            //     }
            //     if(count($request->wash_colors) > 0 && $challanMaster->wash_type == 2)
            //     {
            //         foreach ($colors as $order) {
            //             $groupPos = DB::table('mr_purchase_order as po')
            //                ->leftJoin("daily_productions as dp", function($join) {
            //                     $join->on('dp.po_id', 'po.po_id')
            //                         ->where('dp.mr_operation_type_id', 1);
            //                 })
            //                 ->leftJoin("mbm_os.os_daily_productions as gdp",'gdp.po_id','po.po_id')
            //                 ->where('po.mr_order_entry_order_id', $order['order_id'])
            //                 ->where('po.clr_id', $order['clr_id'])
            //                 ->where('po.po_qty','>',0)
            //                 ->selectRaw("po.po_id,po.po_no,po.po_qty,
            //                 COALESCE(po.wash_delivery_qty, SUM(COALESCE(dp.prod_qty, 0) + COALESCE(gdp.cutting_qty, 0))) AS available_receive_qty,
            //                 COALESCE(po.wash_receive_qty, SUM(COALESCE(dp.prod_qty, 0) + COALESCE(gdp.cutting_qty, 0))) AS available_delivery_qty,
            //                 po.wash_reject_qty")
            //                 ->groupBy('po.po_id')
            //                 ->orderBy('po.po_ex_fty', 'asc')
            //                 ->orderBy('po.po_id','asc')
            //                 ->get();
            //             $orderData = OrderEntry::where('order_id', $order['order_id'])->lockForUpdate()->firstOrFail();
            //             $transferQty = (float) ($order['received_qty'] ?? 0);
            //             if(in_array($challanMaster->to_unit_id,[8,17])){
            //                 $orderData->rewash_receive_qty = ($orderData->rewash_receive_qty ?? 0) +  $transferQty;
            //                 $po_data = $groupPos->where('available_receive_qty','>',0)->values();
            //             }else{
            //                 $orderData->rewash_delivery_qty = ($orderData->rewash_delivery_qty ?? 0) +  $transferQty;
            //                 $orderData->rewash_reject_qty = ($orderData->rewash_reject_qty ?? 0) + $order['reject_qty'];
            //                  $po_data = $groupPos->where('available_delivery_qty','>',0)->values();
            //             }
            //             $orderData->update();

            //             foreach ($po_data as $po) {
            //                 if($transferQty <= 0) break;
            //                 $availableQty = in_array($challanMaster->to_unit_id,[8,17]) ? (float) $po->available_receive_qty : (float) $po->available_delivery_qty;
            //                 if($availableQty <= 0) continue;
            //                 $deductQty = $availableQty >= $transferQty ? $transferQty : $availableQty;
                            
            //                 $po = PurchaseOrder::where('po_id', $po->po_id)->lockForUpdate()->firstOrFail();
            //                 if(in_array($challanMaster->to_unit_id,[8,17])){
            //                     $po->rewash_receive_qty = ($po->rewash_receive_qty ?? 0) +  $deductQty;
            //                 }else{
            //                     $po->rewash_delivery_qty = ($po->rewash_delivery_qty ?? 0) +  $deductQty;
            //                     // $po->wash_reject_qty = ($po->wash_reject_qty ?? 0) +  $order['reject_qty'];
            //                 }
            //                 $po->update();
            //                 $pr_challan_child_po[] = [
            //                     'pr_challan_master_id' => $challanMaster->id,
            //                     'order_id'             => $order['order_id'],
            //                     'stl_id'               => $order['stl_id'],
            //                     'clr_id'               => $order['clr_id'],
            //                     'shift_qty'            => $deductQty,
            //                     'received_qty'         => $deductQty,
            //                     'order_code'           => $order['order_code'] ?? null,
            //                     'stl_no'               => $order['stl_no'] ?? null,
            //                     'clr_name'             => $order['clr_name'] ?? null,
            //                     'po_id'                => $po->po_id,
            //                     'po_no'                => $po->po_no,
            //                     'po_qty'               => $po->po_qty
            //                 ];
                            
            //                 $transferQty -= $deductQty;
            //             }
                        
            //         }
  
            //         if (!empty($pr_challan_child_po)) {
            //             PrChallanChildGeneral::insert($pr_challan_child_po);
            //         }
            //     }
            //     if(count($request->wash_colors) > 0 && $challanMaster->wash_type == 3)
            //     {
            //         foreach ($colors as $order) {
            //             $groupPos = DB::table('mr_purchase_order as po')
            //                 ->leftJoin("daily_productions as dp",function($join){
            //                     $join->on('dp.po_id','po.po_id')
            //                     ->where('dp.mr_operation_type_id',1);
            //                 })
            //                 ->leftJoin("mbm_os.os_daily_productions as gdp",'gdp.po_id','po.po_id')
            //                 ->where('po.mr_order_entry_order_id', $order['order_id'])
            //                 ->where('po.clr_id', $order['clr_id'])
            //                 ->where('po.po_qty','>',0)
            //                 ->selectRaw("po.po_id,po.po_no,po.po_qty,
            //                 (SUM(COALESCE(dp.prod_qty,0) + COALESCE(gdp.cutting_qty,0))-COALESCE(po.reinstone_receive_qty,0)) as available_receive_qty,
            //                 COALESCE(po.reinstone_receive_qty,0)-COALESCE(po.reinstone_delivery_qty,0) as available_delivery_qty,po.reinstone_reject_qty")
            //                 ->groupBy('po.po_id')
            //                 ->orderBy('po.po_ex_fty', 'asc')
            //                 ->orderBy('po.po_id','asc')
            //                 ->get();
            //             $orderData = OrderEntry::where('order_id', $order['order_id'])->lockForUpdate()->firstOrFail();
            //             $transferQty = (float) ($order['received_qty'] ?? 0);
            //             if(in_array($challanMaster->to_unit_id,[8,17])){
            //                 $orderData->reinstone_receive_qty = ($orderData->reinstone_receive_qty ?? 0) +  $transferQty;
            //                 $po_data = $groupPos->where('available_receive_qty','>',0)->values();
            //             }else{
            //                 $orderData->reinstone_delivery_qty = ($orderData->reinstone_delivery_qty ?? 0) +  $transferQty;
            //                 $orderData->reinstone_reject_qty = ($orderData->reinstone_reject_qty ?? 0) + $order['reject_qty'];
            //                  $po_data = $groupPos->where('available_delivery_qty','>',0)->values();
            //             }
            //             $orderData->update();

            //             foreach ($po_data as $po) {
            //                 if($transferQty <= 0) break;
            //                 $availableQty = in_array($challanMaster->to_unit_id,[8,17]) ? (float) $po->available_receive_qty : (float) $po->available_delivery_qty;
            //                 if($availableQty <= 0) continue;
            //                 $deductQty = $availableQty >= $transferQty ? $transferQty : $availableQty;
                            
            //                 $po = PurchaseOrder::where('po_id', $po->po_id)->lockForUpdate()->firstOrFail();
            //                 if(in_array($challanMaster->to_unit_id,[8,17])){
            //                     $po->reinstone_receive_qty = ($po->reinstone_receive_qty ?? 0) +  $deductQty;
            //                 }else{
            //                     $po->reinstone_delivery_qty = ($po->reinstone_delivery_qty ?? 0) +  $deductQty;
            //                     // $po->reinstone_reject_qty = ($po->reinstone_reject_qty ?? 0) +  $order['reject_qty'];
            //                 }
            //                 $po->update();
            //                 $pr_challan_child_po[] = [
            //                     'pr_challan_master_id' => $challanMaster->id,
            //                     'order_id'             => $order['order_id'],
            //                     'stl_id'               => $order['stl_id'],
            //                     'clr_id'               => $order['clr_id'],
            //                     'shift_qty'            => $deductQty,
            //                     'received_qty'         => $deductQty,
            //                     'order_code'           => $order['order_code'] ?? null,
            //                     'stl_no'               => $order['stl_no'] ?? null,
            //                     'clr_name'             => $order['clr_name'] ?? null,
            //                     'po_id'                => $po->po_id,
            //                     'po_no'                => $po->po_no,
            //                     'po_qty'               => $po->po_qty
            //                 ];
                            
            //                 $transferQty -= $deductQty;
            //             }
                        
            //         }
  
            //         if (!empty($pr_challan_child_po)) {
            //             PrChallanChildGeneral::insert($pr_challan_child_po);
            //         }
            //         $status = $this->washProduction($challanMaster,17);
            //         if($status == false)
            //         {
            //             DB::rollBack();
            //             $data['message'] = "Failed to insert production data";
            //             return response()->json($data);
            //         }
            //     }
            //     if(count($request->child_general_data) > 0 && $challanMaster->wash_type == 4 && in_array($challanMaster->to_unit_id,[8,17]))
            //     {
            //         foreach ($colors as $order) {
            //            $groupPos = DB::table('mr_purchase_order')
            //             ->where('mr_order_entry_order_id', $order['order_id'])
            //             ->where('clr_id', $order['clr_id'])
            //             ->select('po_id', 'po_no', 'clr_id', 'po_qty', 'wash_delivery_qty')
            //             ->where('wash_delivery_qty','>',0)
            //             ->orderBy('po_ex_fty', 'desc')
            //             ->orderBy('po_id', 'desc')
            //             ->get();
            //             $orderData = OrderEntry::where('order_id', $order['order_id'])->lockForUpdate()->firstOrFail();
            //             $transferQty = (float) ($order['received_qty'] ?? 0);
            //             if($challanMaster->wash_return_type == 1)
            //             {
            //                 $orderData->wash_delivery_qty = ($orderData->wash_delivery_qty ?? 0) -  $transferQty;
            //             }else{
            //                 $orderData->reinstone_delivery_qty = ($orderData->reinstone_delivery_qty ?? 0) -  $transferQty;
            //             }
            //             $orderData->update();

            //             foreach ($po_data as $po) {
            //                 if($transferQty <= 0) break;
            //                 $availableQty =  (float) $po->wash_delivery_qty;
            //                 if($availableQty <= 0) continue;
            //                 $deductQty = $availableQty >= $transferQty ? $transferQty : $availableQty;
                            
            //                 $po = PurchaseOrder::where('po_id', $po->po_id)->lockForUpdate()->firstOrFail();
            //                 if($challanMaster->wash_return_type == 1)
            //                 {
            //                     $po->wash_delivery_qty = ($po->wash_delivery_qty ?? 0) -  $deductQty;
            //                 }else{
            //                     $po->reinstone_delivery_qty = ($po->reinstone_delivery_qty ?? 0) -  $deductQty;
            //                 }
            //                 $po->update();
            //                 $pr_challan_child_po[] = [
            //                     'pr_challan_master_id' => $challanMaster->id,
            //                     'order_id'             => $order['order_id'],
            //                     'stl_id'               => $order['stl_id'],
            //                     'clr_id'               => $order['clr_id'],
            //                     'shift_qty'            => $deductQty,
            //                     'received_qty'         => $deductQty,
            //                     'order_code'           => $order['order_code'] ?? null,
            //                     'stl_no'               => $order['stl_no'] ?? null,
            //                     'clr_name'             => $order['clr_name'] ?? null,
            //                     'po_id'                => $po->po_id,
            //                     'po_no'                => $po->po_no,
            //                     'po_qty'               => $po->po_qty
            //                 ];
                            
            //                 $transferQty -= $deductQty;

            //                 $this->adjustProduction($challanMaster->unit_id, $po->po_id, $deductQty, 'Out',$challanMaster->wash_return_type == 2 ? 17 : 9);
            //                 $this->adjustProduction($challanMaster->to_unit_id, $po->po_id, $deductQty, 'Out',$challanMaster->wash_return_type == 2 ? 17 : 9);
            //             }
                        
            //         }
  
            //         if (!empty($pr_challan_child_po)) {
            //             PrChallanChildGeneral::insert($pr_challan_child_po);
            //         }

            //     }
            //     if(count($request->child_general_data) > 0 && $challanMaster->wash_type == 5 && in_array($challanMaster->unit_id,[8,17]))
            //     {
            //          foreach ($colors as $order) {
            //            $groupPos = DB::table('mr_purchase_order')
            //             ->where('mr_order_entry_order_id', $order['order_id'])
            //             ->where('clr_id', $order['clr_id'])
            //             ->select('po_id', 'po_no', 'clr_id', 'po_qty', 'wash_receive_qty')
            //             ->where('wash_receive_qty','>',0)
            //             ->orderBy('po_ex_fty', 'desc')
            //             ->orderBy('po_id', 'desc')
            //             ->get();
            //             $orderData = OrderEntry::where('order_id', $order['order_id'])->lockForUpdate()->firstOrFail();
            //             $transferQty = (float) ($order['received_qty'] ?? 0);
            //             if($challanMaster->wash_return_type == 1)
            //             {
            //                 $orderData->wash_receive_qty = ($orderData->wash_receive_qty ?? 0) -  $transferQty;
            //             }else{
            //                 $orderData->reinstone_receive_qty = ($orderData->reinstone_receive_qty ?? 0) -  $transferQty;
            //             }
            //             $orderData->update();

            //             foreach ($po_data as $po) {
            //                 if($transferQty <= 0) break;
            //                 $availableQty =  (float) $po->wash_receive_qty;
            //                 if($availableQty <= 0) continue;
            //                 $deductQty = $availableQty >= $transferQty ? $transferQty : $availableQty;
                            
            //                 $po = PurchaseOrder::where('po_id', $po->po_id)->lockForUpdate()->firstOrFail();
            //                 if($challanMaster->wash_return_type == 1)
            //                 {
            //                     $po->wash_receive_qty = ($po->wash_receive_qty ?? 0) -  $deductQty;
            //                 }else{
            //                     $po->reinstone_receive_qty = ($po->reinstone_receive_qty ?? 0) -  $deductQty;
            //                 }
            //                 $po->update();
            //                 $pr_challan_child_po[] = [
            //                     'pr_challan_master_id' => $challanMaster->id,
            //                     'order_id'             => $order['order_id'],
            //                     'stl_id'               => $order['stl_id'],
            //                     'clr_id'               => $order['clr_id'],
            //                     'shift_qty'            => $deductQty,
            //                     'received_qty'         => $deductQty,
            //                     'order_code'           => $order['order_code'] ?? null,
            //                     'stl_no'               => $order['stl_no'] ?? null,
            //                     'clr_name'             => $order['clr_name'] ?? null,
            //                     'po_id'                => $po->po_id,
            //                     'po_no'                => $po->po_no,
            //                     'po_qty'               => $po->po_qty
            //                 ];
                            
            //                 $transferQty -= $deductQty;

            //                 $this->adjustProduction($challanMaster->unit_id, $po->po_id, $deductQty, 'In',$challanMaster->wash_return_type == 2 ? 17 : 9);
            //                 $this->adjustProduction($challanMaster->to_unit_id, $po->po_id, $deductQty, 'In',$challanMaster->wash_return_type == 2 ? 17 : 9);
            //             }
                        
            //         }
  
            //         if (!empty($pr_challan_child_po)) {
            //             PrChallanChildGeneral::insert($pr_challan_child_po);
            //         }
            //     }
            // }else{
                if(count($request->child_general_data) > 0 && $challanMaster->wash_type == 1)
                {
                    $wash_colors = [];
                    foreach ($request->child_general_data as $value) {
                        if($value['received_qty'] >= 0)
                        {
                            $groupKey = $value['order_id'].'-'.$value['clr_id'];
                            $prChallanChild = PrChallanChildGeneral::where('id',$value['id'])->lockForUpdate()->firstOrFail();
                            $prChallanChild->received_qty = $value['received_qty'];
                            if(!$prChallanChild->save())
                            {
                                DB::rollBack();
                                $data['message'] = "Failed to update Challan Child data";
                                return response()->json($data);
                            }

                            $po = PurchaseOrder::where('po_id', $value['po_id'])->lockForUpdate()->firstOrFail();
                            if(in_array($challanMaster->unit_id,[8,17]))
                            {
                                $po->wash_delivery_qty = (($po->wash_delivery_qty ?? 0) - $value['shift_qty']) + $value['received_qty'];
                                $po->wash_reject_qty = ($po->wash_reject_qty ?? 0) + $value['reject_qty'];
                            }else{
                                $po->wash_receive_qty = (($po->wash_receive_qty ?? 0) - $value['shift_qty']) + $value['received_qty'];
                            }
                            
                            if(!$po->save())
                            {
                                DB::rollBack();
                                $data['message'] = "Failed to update PO data";
                                return response()->json($data);
                            }

                            $orderData = OrderEntry::where('order_id', $value['order_id'])->lockForUpdate()->firstOrFail();
                            if(in_array($challanMaster->unit_id,[8,17]))
                            {
                                $orderData->wash_delivery_qty = ($orderData->wash_delivery_qty ?? 0) + $value['received_qty'];
                                $orderData->wash_reject_qty   = ($orderData->wash_reject_qty ?? 0) + $value['reject_qty'];
                            }else{
                                $orderData->wash_receive_qty = ($orderData->wash_receive_qty ?? 0) + $value['received_qty'];
                            }
                            $orderData->update();

                            if(!isset($wash_colors[$groupKey]))
                            {
                                $wash_colors[$groupKey] = $value['received_qty'];
                            }else{
                                $wash_colors[$groupKey] += $value['received_qty'];
                            }
                        }
                    }
                    PrChallanWashColor::where('pr_challan_master_id', $challanMaster->id)->get()->each(function($item) use($wash_colors){
                        $groupKey = $item->order_id.'-'.$item->clr_id;
                        if(isset($wash_colors[$groupKey])){
                            $item->received_qty = $wash_colors[$groupKey];
                            $item->update();
                        }
                    });
                    $status = $this->washProduction($challanMaster,9);
                    if($status == false)
                    {
                        DB::rollBack();
                        $data['message'] = "Failed to insert production data";
                        return response()->json($data);
                    }
                    
                }
                if(count($request->child_general_data) > 0 && $challanMaster->wash_type == 2)
                {
                    $wash_colors = [];
                    foreach ($request->child_general_data as $value) {
                        if($value['received_qty'] > 0)
                        {
                            $groupKey = $value['order_id'].'-'.$value['clr_id'];
                            $prChallanChild = PrChallanChildGeneral::where('id',$value['id'])->lockForUpdate()->firstOrFail();
                            $prChallanChild->received_qty = $value['received_qty'];
                            if(!$prChallanChild->save())
                            {
                                DB::rollBack();
                                $data['message'] = "Failed to update Challan Child data";
                                return response()->json($data);
                            }

                            $po = PurchaseOrder::where('po_id', $value['po_id'])->lockForUpdate()->firstOrFail();
                            if(in_array($challanMaster->unit_id,[8,17]))
                            {
                                $po->rewash_delivery_qty = ($po->rewash_delivery_qty ?? 0) + $value['received_qty'];
                                $po->rewash_reject_qty = ($po->rewash_reject_qty ?? 0) + $value['reject_qty'];
                            }else{
                                $po->rewash_receive_qty = ($po->rewash_receive_qty ?? 0) + $value['received_qty'];
                            }
                            
                            if(!$po->save())
                            {
                                DB::rollBack();
                                $data['message'] = "Failed to update PO data";
                                return response()->json($data);
                            }

                            $orderData = OrderEntry::where('order_id', $value['order_id'])->lockForUpdate()->firstOrFail();
                            if(in_array($challanMaster->unit_id,[8,17]))
                            {
                                $orderData->rewash_delivery_qty = ($orderData->rewash_delivery_qty ?? 0) + $value['received_qty'];
                                $orderData->rewash_reject_qty   = ($orderData->rewash_reject_qty ?? 0) + $value['reject_qty'];
                            }else{
                                $orderData->rewash_receive_qty = ($orderData->rewash_receive_qty ?? 0) + $value['received_qty'];
                            }
                            $orderData->update();

                            if(!isset($wash_colors[$groupKey]))
                            {
                                $wash_colors[$groupKey] = $value['received_qty'];
                            }else{
                                $wash_colors[$groupKey] += $value['received_qty'];
                            }
                        }
                    }
                    PrChallanWashColor::where('pr_challan_master_id', $challanMaster->id)->get()->each(function($item) use($wash_colors){
                        $groupKey = $item->order_id.'-'.$item->clr_id;
                        if(isset($wash_colors[$groupKey])){
                            $item->received_qty = $wash_colors[$groupKey];
                            $item->update();
                        }
                    });
                    
                }
                if(count($request->child_general_data) > 0 && $challanMaster->wash_type == 3)
                {
                    $wash_colors = [];
                    foreach ($request->child_general_data as $value) {
                        if($value['received_qty'] > 0)
                        {
                            $groupKey = $value['order_id'].'-'.$value['clr_id'];
                            $prChallanChild = PrChallanChildGeneral::where('id',$value['id'])->lockForUpdate()->firstOrFail();
                            $prChallanChild->received_qty = $value['received_qty'];
                            if(!$prChallanChild->save())
                            {
                                DB::rollBack();
                                $data['message'] = "Failed to update Challan Child data";
                                return response()->json($data);
                            }

                            $po = PurchaseOrder::where('po_id', $value['po_id'])->lockForUpdate()->firstOrFail();
                            if(in_array($challanMaster->unit_id,[8,17]))
                            {
                                $po->reinstone_delivery_qty = (($po->reinstone_delivery_qty ?? 0) - $value['shift_qty']) + $value['received_qty'];
                                $po->reinstone_reject_qty = ($po->reinstone_reject_qty ?? 0) + $value['reject_qty'];
                            }else{
                                $po->reinstone_receive_qty = (($po->reinstone_receive_qty ?? 0) - $value['shift_qty']) + $value['received_qty'];
                            }
                            
                            if(!$po->save())
                            {
                                DB::rollBack();
                                $data['message'] = "Failed to update PO data";
                                return response()->json($data);
                            }

                            $orderData = OrderEntry::where('order_id', $value['order_id'])->lockForUpdate()->firstOrFail();
                            if(in_array($challanMaster->unit_id,[8,17]))
                            {
                                $orderData->reinstone_delivery_qty = ($orderData->reinstone_delivery_qty ?? 0) + $value['received_qty'];
                                $orderData->reinstone_reject_qty   = ($orderData->reinstone_reject_qty ?? 0) + $value['reject_qty'];
                            }else{
                                $orderData->reinstone_receive_qty = ($orderData->reinstone_receive_qty ?? 0) + $value['received_qty'];
                            }
                            $orderData->update();

                            if(!isset($wash_colors[$groupKey]))
                            {
                                $wash_colors[$groupKey] = $value['received_qty'];
                            }else{
                                $wash_colors[$groupKey] += $value['received_qty'];
                            }
                        }
                    }
                    PrChallanWashColor::where('pr_challan_master_id', $challanMaster->id)->get()->each(function($item) use($wash_colors){
                        $groupKey = $item->order_id.'-'.$item->clr_id;
                        if(isset($wash_colors[$groupKey])){
                            $item->received_qty = $wash_colors[$groupKey];
                            $item->update();
                        }
                    });
                    $status = $this->washProduction($challanMaster,17);
                    if($status == false)
                    {
                        DB::rollBack();
                        $data['message'] = "Failed to insert production data";
                        return response()->json($data);
                    }
                    
                }
                if(count($request->child_general_data) > 0 && $challanMaster->wash_type == 4 && in_array($challanMaster->to_unit_id,[8,17]))
                {
                    $wash_colors = [];
                    foreach ($request->child_general_data as $value) {
                        if($value['received_qty'] > 0)
                        {
                            $groupKey = $value['order_id'].'-'.$value['clr_id'];
                            $prChallanChild = PrChallanChildGeneral::where('id',$value['id'])->lockForUpdate()->firstOrFail();
                            $prChallanChild->received_qty = $value['received_qty'];
                            if(!$prChallanChild->save())
                            {
                                DB::rollBack();
                                $data['message'] = "Failed to update Challan Child data";
                                return response()->json($data);
                            }

                            $po = PurchaseOrder::where('po_id', $value['po_id'])->lockForUpdate()->firstOrFail();
                            $orderData = OrderEntry::where('order_id', $value['order_id'])->lockForUpdate()->firstOrFail();
                            if($challanMaster->wash_return_type == 1)
                            {
                                $po->wash_delivery_qty = ($po->wash_delivery_qty ?? 0) - $value['received_qty'];
                                $orderData->wash_delivery_qty = ($orderData->wash_delivery_qty ?? 0) - $value['received_qty'];
                            }else{
                                $po->reinstone_delivery_qty = ($po->reinstone_delivery_qty ?? 0) - $value['received_qty'];
                                $orderData->reinstone_delivery_qty = ($orderData->reinstone_delivery_qty ?? 0) - $value['received_qty'];
                            }
                           
                            if(!$po->save())
                            {
                                DB::rollBack();
                                $data['message'] = "Failed to update PO data";
                                return response()->json($data);
                            }
                            $orderData->update();

                            $this->adjustProduction($challanMaster->unit_id, $po->po_id, $value['received_qty'], 'Out',$challanMaster->wash_return_type == 2 ? 17 : 9);
                            $this->adjustProduction($challanMaster->to_unit_id, $po->po_id, $value['received_qty'], 'Out',$challanMaster->wash_return_type == 2 ? 17 : 9);

                            if(!isset($wash_colors[$groupKey]))
                            {
                                $wash_colors[$groupKey] = $value['received_qty'];
                            }else{
                                $wash_colors[$groupKey] += $value['received_qty'];
                            }
                        }
                    }
                    PrChallanWashColor::where('pr_challan_master_id', $challanMaster->id)->get()->each(function($item) use($wash_colors){
                        $groupKey = $item->order_id.'-'.$item->clr_id;
                        if(isset($wash_colors[$groupKey])){
                            $item->received_qty = $wash_colors[$groupKey];
                            $item->update();
                        }
                    });
                    
                    
                }
                if(count($request->child_general_data) > 0 && $challanMaster->wash_type == 5 && in_array($challanMaster->unit_id,[8,17]))
                {
                    $wash_colors = [];
                    foreach ($request->child_general_data as $value) {
                        if($value['received_qty'] > 0)
                        {
                            $groupKey = $value['order_id'].'-'.$value['clr_id'];
                            $prChallanChild = PrChallanChildGeneral::where('id',$value['id'])->lockForUpdate()->firstOrFail();
                            $prChallanChild->received_qty = $value['received_qty'];
                            if(!$prChallanChild->save())
                            {
                                DB::rollBack();
                                $data['message'] = "Failed to update Challan Child data";
                                return response()->json($data);
                            }

                            $po        = PurchaseOrder::where('po_id', $value['po_id'])->lockForUpdate()->firstOrFail();
                            $orderData = OrderEntry::where('order_id', $value['order_id'])->lockForUpdate()->firstOrFail();
                            if($challanMaster->wash_return_type == 1)
                            {
                                $po->wash_receive_qty = ($po->wash_receive_qty ?? 0) - $value['received_qty'];
                                $orderData->wash_receive_qty = ($orderData->wash_receive_qty ?? 0) - $value['received_qty'];
                            }else{
                                $po->reinstone_receive_qty = ($po->reinstone_receive_qty ?? 0) - $value['received_qty'];
                                $orderData->reinstone_receive_qty = ($orderData->reinstone_receive_qty ?? 0) - $value['received_qty'];
                            }
                            if(!$po->save())
                            {
                                DB::rollBack();
                                $data['message'] = "Failed to update PO data";
                                return response()->json($data);
                            }
                            $orderData->update();

                            $this->adjustProduction($challanMaster->unit_id, $po->po_id, $value['received_qty'], 'In',$challanMaster->wash_return_type == 2 ? 17 : 9);
                            $this->adjustProduction($challanMaster->to_unit_id, $po->po_id, $value['received_qty'], 'In',$challanMaster->wash_return_type == 2 ? 17 : 9);

                            if(!isset($wash_colors[$groupKey]))
                            {
                                $wash_colors[$groupKey] = $value['received_qty'];
                            }else{
                                $wash_colors[$groupKey] += $value['received_qty'];
                            }
                        }
                    }
                    PrChallanWashColor::where('pr_challan_master_id', $challanMaster->id)->get()->each(function($item) use($wash_colors){
                        $groupKey = $item->order_id.'-'.$item->clr_id;
                        if(isset($wash_colors[$groupKey])){
                            $item->received_qty = $wash_colors[$groupKey];
                            $item->update();
                        }
                    });
                    
                    
                }
            // }
            if($challanMaster)
            {
                $data['status'] = 'success';
                $data['message'] = 'Received successfully';
            }
            DB::commit();
        } catch (\Exception $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    private function adjustProduction($unitId, $poId, $qty, $type,$operation_type)
    {

        $productions = DailyProduction::where([
            'prod_unit_id' => $unitId,
            'po_id' => $poId,
            'mr_operation_type_id' => $operation_type,
            'status' => $type,
        ])->where('prod_qty', '>', 0)->orderByDesc('id')->lockForUpdate()->get();

        foreach ($productions as $prod) {
            if ($qty <= 0) break;
            $deduct = min($prod->prod_qty, $qty);
            $prod->prod_qty -= $deduct;
            $prod->save();
            $qty -= $deduct;
        }
    }

    private function washProduction($challanMaster,$oprerationTypeId)
    {
        $counter = 0;
        $production_po_list = DB::table('mbm_production.pr_challan_child_general as pg')
        ->join('mr_order_entry as o','pg.order_id','o.order_id')
        ->where('pg.pr_challan_master_id',$challanMaster->id)
        ->where('pg.received_qty','>',0)
        ->selectRaw("o.unit_id,pg.po_no, pg.order_code, pg.stl_no, pg.clr_name, pg.po_qty, pg.shift_qty, 
          pg.po_id, pg.order_id, pg.stl_id, pg.clr_id, pg.received_qty, pg.reject_qty")
        ->orderBy('pg.id','asc')
        ->get();

        $line_floor = unit_wise_wash_line_floor();
        $from_unit_line_target = DB::table('pt_sewing_daily_line_targets')->where([
            'hr_unit_id' => $challanMaster->unit_id,
            'production_date' => $challanMaster->challan_date,
            'opr_id' => $oprerationTypeId //9=Wash
        ])->first();
        if(!$from_unit_line_target)
        {
            $from_unit_line_target_id = DB::table('pt_sewing_daily_line_targets')->insertGetId([
                'hr_unit_id' => $challanMaster->unit_id,
                'hr_floor_id' => $line_floor[$challanMaster->unit_id]['hr_line_floor_id'],
                'hr_line_id' => $line_floor[$challanMaster->unit_id]['hr_line_id'],
                'production_date' => $challanMaster->challan_date,
                'hour' => 0,
                'target_qty' => 0,
                'number_worker' => 0,
                'plan_target' => 0,
                'monthly_target' => 0,
                'created_by' => auth()->user()->id,
                'updated_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
                'opr_id' => $oprerationTypeId,
                'act_hour' => 0,
                'act_worker' => 0,
                'line_Style_smv' => 0,
                'allocated_qty' => 0,
                'temp_target_qty' => 0,
                'total_man_hrs' => 0,
            ]);
        }else{
            $from_unit_line_target_id = $from_unit_line_target->id;
        }
        $to_unit_line_target = DB::table('pt_sewing_daily_line_targets')->where([
            'hr_unit_id' => $challanMaster->to_unit_id,
            'production_date' => $challanMaster->challan_date,
            'opr_id' => $oprerationTypeId //9=Wash
        ])->first();
        if(!$to_unit_line_target)
        {
            $to_unit_line_target_id = DB::table('pt_sewing_daily_line_targets')->insertGetId([
                'hr_unit_id' => $challanMaster->to_unit_id,
                'hr_floor_id' => $line_floor[$challanMaster->to_unit_id]['hr_line_floor_id'],
                'hr_line_id' => $line_floor[$challanMaster->to_unit_id]['hr_line_id'],
                'production_date' => $challanMaster->challan_date,
                'hour' => 0,
                'target_qty' => 0,
                'number_worker' => 0,
                'plan_target' => 0,
                'monthly_target' => 0,
                'created_by' => auth()->user()->id,
                'updated_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
                'opr_id' => $oprerationTypeId,
                'act_hour' => 0,
                'act_worker' => 0,
                'line_Style_smv' => 0,
                'allocated_qty' => 0,
                'temp_target_qty' => 0,
                'total_man_hrs' => 0,
            ]);
        }else{
            $to_unit_line_target_id = $to_unit_line_target->id;
        }

        foreach ($production_po_list as $key => $po) {
                    //From Unit
            $from_unit_daily_production = DailyProduction::where([
                'pt_daily_line_target_id' => $from_unit_line_target_id,
                'prod_unit_id' =>$challanMaster->unit_id,
                'stl_id' => $po->stl_id,
                'order_id' => $po->order_id,
                'mr_operation_type_id' => $oprerationTypeId,
                'po_id' => $po->po_id,
                'clr_id' => $po->clr_id,
                'status' => in_array($challanMaster->unit_id,[8,17]) ? 'Out' : 'In',
                'prod_date' => $challanMaster->challan_date
            ])->lockForUpdate()->first();

            if($from_unit_daily_production)
            {
            
                if(in_array($challanMaster->unit_id,[8,17]))
                {
                    $from_unit_daily_production->prod_qty = ($from_unit_daily_production->prod_qty ?? 0) + ($po->received_qty ?? 0);
                    $from_unit_daily_production->reject_qty = ($from_unit_daily_production->reject_qty ?? 0) +  ($po->reject_qty ?? 0);
                }else{
                    $from_unit_daily_production->prod_qty = $from_unit_daily_production->prod_qty + ($po->received_qty ?? 0);
                }
                if($from_unit_daily_production->update())
                {
                    $counter++;
                }
            }else{
                $from_unit_daily_production = [
                    'pt_daily_line_target_id' => $from_unit_line_target_id,
                    'hr_unit_id' => $po->unit_id,
                    'wash_send_unit_id' => $challanMaster->to_unit_id,
                    'stl_id' => $po->stl_id,
                    'order_id' => $po->order_id,
                    'mr_operation_type_id' => $oprerationTypeId,
                    'po_id' => $po->po_id,
                    'clr_id' => $po->clr_id,
                    'clr_qty' => $po->po_qty,
                    'prod_qty' => !in_array($challanMaster->unit_id,[8,17]) ? ($po->received_qty ?? 0) : ($po->received_qty ?? 0),
                    'rewash_qty' => 0,
                    'defect_qty' => 0,
                    'reject_qty' => in_array($challanMaster->unit_id,[8,17]) ? ($po->reject_qty ?? 0) : 0,
                    'status' => in_array($challanMaster->unit_id,[8,17]) ? 'Out' : 'In',
                    'created_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'prod_date' => $challanMaster->challan_date,
                    'prod_unit_id' => $challanMaster->unit_id,
                    'total_plan_target' => 0,
                    'e_stl_no' => $po->stl_no,
                    'e_order_code' => $po->order_code,
                    'e_po_no' => $po->po_no,
                    'e_clr_name' => $po->clr_name
                ];

                $result = DB::table('daily_productions')->insert($from_unit_daily_production);
                if($result)
                {
                    $counter++;
                }
            }

            //To Unit
            $to_unit_daily_production = DailyProduction::where([
                'pt_daily_line_target_id' => $to_unit_line_target_id,
                'prod_unit_id' =>$challanMaster->to_unit_id,
                'stl_id' => $po->stl_id,
                'order_id' => $po->order_id,
                'mr_operation_type_id' => $oprerationTypeId,
                'po_id' => $po->po_id,
                'clr_id' => $po->clr_id,
                'status' => !in_array($challanMaster->to_unit_id,[8,17]) ? 'Out' : 'In',
                'prod_date' => $challanMaster->challan_date
            ])->lockForUpdate()->first();

            if($to_unit_daily_production)
            {
                if(!in_array($challanMaster->unit_id,[8,17]))
                {
                    $to_unit_daily_production->prod_qty = ($to_unit_daily_production->prod_qty ?? 0) + ($po->received_qty ?? 0);
                }else{
                    $to_unit_daily_production->prod_qty = ($to_unit_daily_production->prod_qty ?? 0) + ($po->received_qty ?? 0);
                    $to_unit_daily_production->reject_qty = ($to_unit_daily_production->reject_qty) ?? 0 + ($po->reject_qty ?? 0);
                }
                if($to_unit_daily_production->update())
                {
                    $counter++;
                }
            }else{
                $to_unit_daily_production = [
                    'pt_daily_line_target_id' => $to_unit_line_target_id,
                    'hr_unit_id' => $po->unit_id,
                    'wash_send_unit_id' => null,
                    'stl_id' => $po->stl_id,
                    'order_id' => $po->order_id,
                    'mr_operation_type_id' => $oprerationTypeId,
                    'po_id' => $po->po_id,
                    'clr_id' => $po->clr_id,
                    'clr_qty' => $po->po_qty,
                    'prod_qty' => !in_array($challanMaster->unit_id,[8,17]) ? $po->received_qty : $po->received_qty,
                    'rewash_qty' => 0,
                    'defect_qty' => 0,
                    'reject_qty' => in_array($challanMaster->unit_id,[8,17]) ? ($po->reject_qty ?? 0) : 0,
                    'status' => !in_array($challanMaster->to_unit_id,[8,17]) ? 'Out' : 'In',
                    'created_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'prod_date' => $challanMaster->challan_date,
                    'prod_unit_id' => $challanMaster->to_unit_id,
                    'total_plan_target' => 0,
                    'e_stl_no' => $po->stl_no,
                    'e_order_code' => $po->order_code,
                    'e_po_no' => $po->po_no,
                    'e_clr_name' => $po->clr_name
                ];
                $result = DB::table('daily_productions')->insert($to_unit_daily_production);
                if($result)
                {
                    $counter++;
                }
            }
        }
        return $counter > 0 ? true : false;
    }

   

}
