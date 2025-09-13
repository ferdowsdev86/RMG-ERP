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
            DB::raw('(SELECT SUM(cg.shift_qty) FROM mbm_production.pr_challan_child_general as cg WHERE cg.pr_challan_master_id=pcm.id) as shift_qty'))
            ->when($request->filled('challan_no'), function ($q) use ($request) {
                $q->where('pcm.challan_no', 'like', "%{$request->challan_no}%");
            })
            ->when($request->filled('from_unit'), function ($q) use ($request) {
                $q->where('pcm.unit_id',$request->from_unit);
            })
            ->when($request->filled('to_unit'), function ($q) use ($request) {
                $q->where('pcm.to_unit_id', $request->to_unit);
            })
            ->when($request->filled('challan_type_name'), function ($q) use ($request) {
                $q->where('pcm.challan_type', $request->challan_type_name);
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
            ->whereIn('pcm.challan_type',[2,4,5])
            ->whereIn('pcm.to_unit_id',collect(unit_by_id())->pluck('hr_unit_id')->all());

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
                    'From Unit' => $row->from_name,
                    'To Unit' => $row->to_unit,
                    'Total Qty' => $row->shift_qty,
                    'Challan Type' => $row->challan_type == 2 ? 'Wash' : ($row->challan_type == 4 ? 'Rewash' : 'GSL Production'),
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
            $challanMaster->update(['receive_status'=>1,'received_by' => auth()->user()->id,
            'received_time'=>date('Y-m-d H:i:s')]);
             $pr_challan_child_po = [];
            if(count($request->wash_colors) > 0)
            {
                if($challanMaster->wash_type != 3){
                    $orders = collect($request->wash_colors);

                    $stl_ids = $orders->pluck('stl_id')->unique()->filter()->toArray();
                    $order_ids = $orders->pluck('order_id')->unique()->filter()->toArray();
                    $clr_ids = $orders->pluck('clr_id')->unique()->filter()->toArray();
                    $po_list = DB::table('mr_purchase_order as po')
                        ->join('mr_material_color as mmc', 'po.clr_id', '=', 'mmc.clr_id')
                        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
                        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                        ->where('o.prod_unit', (in_array($challanMaster->unit_id,[8,17]) ? $challanMaster->to_unit_id : $challanMaster->unit_id))
                        ->whereIn('s.stl_id',$stl_ids)
                        ->whereIn('o.order_id',$order_ids)
                        ->whereIn('mmc.clr_id',$clr_ids)
                        ->selectRaw("po.po_id,po.po_qty,(po.po_qty-IFNULL(po.wash_receive_qty,0)) as clr_wash_received_qty,
                        (IFNULL(po.wash_receive_qty,0)-IFNULL(po.wash_delivery_qty,0)) as clr_wash_delivery_qty,
                        po.wash_reject_qty,po.po_no,o.order_id,
                        o.order_code,po.po_ex_fty,o.unit_id,
                        s.stl_id,s.stl_no,mmc.clr_id,mmc.clr_name,CONCAT_WS('_',s.stl_id,o.order_id,mmc.clr_id) as group_key")
                        ->orderBy('po.po_ex_fty','asc')
                        ->orderBy('po.po_id','asc')
                        ->get()
                        ->groupBy('group_key');
                    // dd($po_list);
                    $total_challan_qty = 0;
                    foreach ($request->wash_colors as $value) {
                        if($value['received_qty'] > 0)
                        {
                            $key = $value['stl_id'].'_'.$value['order_id'].'_'.$value['clr_id'];
                            $wc = PrChallanWashColor::findOrFail($value['id']);
                            $wc->received_qty = $value['received_qty'];
                            $wc->save();
                            $total_challan_qty += $value['received_qty'];
                            if($challanMaster->wash_type == 1)
                            {
                                $order = OrderEntry::where('order_id',$wc->order_id)->first();
                                if(!in_array($challanMaster->unit_id,[8,17]))
                                {
                                    $order->wash_receive_qty = ($order->wash_receive_qty ?? 0) + $value['received_qty'];
                                }else{
                                    $order->wash_delivery_qty = ($order->wash_delivery_qty ?? 0) + $value['received_qty'];
                                    $order->wash_reject_qty = ($order->wash_reject_qty ?? 0) + $value['reject_qty'];
                                }
                                $order->save();
                            }

                            if($challanMaster->wash_type != 3)
                            {
                                if (isset($po_list[$key]) && !empty($po_list[$key])) {
                                    $groupPoList = $po_list[$key];

                                    $qty        = $value['received_qty'];
                                    $reject_qty = $value['reject_qty'];
                                    // ----------------------
                                    // 1st Pass: Sequential allocation (wash + reject)
                                    // ----------------------
                                    foreach ($groupPoList as &$po) {
                                        $po->wash_receive_qty =  $po->wash_receive_qty ?? 0;
                                        $po->wash_delivery_qty = $po->wash_delivery_qty ?? 0;
                                        $po->wash_reject_qty  =  $po->wash_reject_qty ?? 0;

                                        // Wash allocation
                                        if(!in_array($challanMaster->unit_id,[8,17]))
                                        {
                                            if ($qty > 0) {
                                                if ($qty >= $po->clr_wash_received_qty) {
                                                    $po->wash_receive_qty = $po->clr_wash_received_qty;
                                                    $qty -= $po->clr_wash_received_qty;
                                                } else {
                                                    $po->wash_receive_qty = $qty;
                                                    $qty = 0;
                                                }
                                            }
                                        }else{

                                            if ($qty > 0) {
                                                if ($qty >= $po->clr_wash_delivery_qty) {
                                                    $po->wash_delivery_qty = $po->clr_wash_delivery_qty;
                                                    $qty -= $po->clr_wash_delivery_qty;
                                                } else {
                                                    $po->wash_delivery_qty = $qty;
                                                    $qty = 0;
                                                }
                                            }
                                            // Reject allocation
                                            if ($reject_qty > 0) {
                                                if ($reject_qty >= $po->clr_wash_received_qty) {
                                                    $po->wash_reject_qty = $po->clr_wash_received_qty;
                                                    $reject_qty -= $po->clr_wash_received_qty;
                                                } else {
                                                    $po->wash_reject_qty = $reject_qty;
                                                    $reject_qty = 0;
                                                }
                                            }

                                            
                                        }
                                    }

                                    if(!in_array($challanMaster->unit_id,[8,17]))
                                    {
                                        // ----------------------
                                        // 2nd Pass: Proportional allocation (wash)
                                        // ----------------------
                                        if ($qty > 0) {
                                            $totalRemaining = $groupPoList->sum(function ($po) {
                                                return max($po->clr_wash_received_qty - ($po->wash_receive_qty ?? 0), 0);
                                            });

                                            if ($totalRemaining > 0) {
                                                foreach ($groupPoList as &$po) {
                                                    $alreadyAssigned   = $po->wash_receive_qty ?? 0;
                                                    $remainingCapacity = max($po->clr_wash_received_qty - $alreadyAssigned, 0);

                                                    if ($remainingCapacity > 0 && $qty > 0) {
                                                        $proportion = ($remainingCapacity / $totalRemaining) * $qty;
                                                        $assignQty  = (int) floor($proportion);

                                                        if ($assignQty > 0) {
                                                            $po->wash_receive_qty = $alreadyAssigned + $assignQty;
                                                            $qty -= $assignQty;
                                                        }
                                                    }
                                                }
                                            }
                                        }

                                        // ----------------------
                                        // 3rd Pass: Rounding fix (wash)
                                        // ----------------------
                                        if ($qty > 0) {
                                            $targetPo = $groupPoList->sortByDesc('clr_wash_received_qty')->first();
                                            if ($targetPo) {
                                                $targetPo->wash_receive_qty += $qty;
                                                $qty = 0;
                                            }
                                        }
                                    }else{
                                        // ----------------------
                                        // 2nd Pass: Proportional allocation (wash)
                                        // ----------------------
                                        if ($qty > 0) {
                                            $totalRemaining = $groupPoList->sum(function ($po) {
                                                return max($po->clr_wash_delivery_qty - ($po->wash_delivery_qty ?? 0), 0);
                                            });

                                            if ($totalRemaining > 0) {
                                                foreach ($groupPoList as &$po) {
                                                    $alreadyAssigned   = $po->wash_delivery_qty ?? 0;
                                                    $remainingCapacity = max($po->clr_wash_delivery_qty - $alreadyAssigned, 0);

                                                    if ($remainingCapacity > 0 && $qty > 0) {
                                                        $proportion = ($remainingCapacity / $totalRemaining) * $qty;
                                                        $assignQty  = (int) floor($proportion);

                                                        if ($assignQty > 0) {
                                                            $po->wash_delivery_qty = $alreadyAssigned + $assignQty;
                                                            $qty -= $assignQty;
                                                        }
                                                    }
                                                }
                                            }
                                        }

                                        // ----------------------
                                        // 3rd Pass: Rounding fix (wash)
                                        // ----------------------
                                        if ($qty > 0) {
                                            $targetPo = $groupPoList->sortByDesc('clr_wash_delivery_qty')->first();
                                            if ($targetPo) {
                                                $targetPo->wash_delivery_qty += $qty;
                                                $qty = 0;
                                            }
                                        }


                                        // ----------------------
                                        // 2nd Pass: Proportional allocation (reject)
                                        // ----------------------
                                        if ($reject_qty > 0) {
                                            $totalRemaining = $groupPoList->sum(function ($po) {
                                                return max($po->clr_qty - ($po->wash_reject_qty ?? 0), 0);
                                            });

                                            if ($totalRemaining > 0) {
                                                foreach ($groupPoList as &$po) {
                                                    $alreadyAssigned   = $po->wash_reject_qty ?? 0;
                                                    $remainingCapacity = max($po->clr_qty - $alreadyAssigned, 0);

                                                    if ($remainingCapacity > 0 && $reject_qty > 0) {
                                                        $proportion  = ($remainingCapacity / $totalRemaining) * $reject_qty;
                                                        $assignQty   = (int) floor($proportion);

                                                        if ($assignQty > 0) {
                                                            $po->wash_reject_qty = $alreadyAssigned + $assignQty;
                                                            $reject_qty -= $assignQty;
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                        // ----------------------
                                        // 3rd Pass: Rounding fix (reject)
                                        // ----------------------
                                        if ($reject_qty > 0) {
                                            $targetPo = $groupPoList->sortByDesc('clr_wash_received_qty')->first();
                                            if ($targetPo) {
                                                $targetPo->reject_qty += $reject_qty;
                                                $reject_qty = 0;
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    
                    }
            
        
                    if($challanMaster->wash_type != 3)
                    {
                        // dd($po_list->values()->flatMap(fn($item) => $item)->filter(fn($item) => isset($item->wash_delivery_qty)));
                        // $production_po_list = $po_list->values()->flatMap(fn($item) => $item)->filter(fn($item) => (in_array($challanMaster->unit_id,[8,17]) ? $item->wash_delivery_qty : $item->wash_receive_qty) > 0)->values()->toArray();
                        if (in_array($challanMaster->unit_id, [8, 17])) {
                           $production_po_list = $po_list->values()->flatMap(fn($item) => $item)->filter(fn($item) => isset($item->wash_delivery_qty))->values()->toArray();
                        }else{
                            $production_po_list = $po_list->values()->flatMap(fn($item) => $item)->filter(fn($item) => isset($item->wash_receive_qty))->values()->toArray();
                        }

                        $line_floor = unit_wise_wash_line_floor();
                        $from_unit_line_target = DB::table('pt_sewing_daily_line_targets')->where([
                            'hr_unit_id' => $challanMaster->unit_id,
                            'production_date' => $challanMaster->challan_date,
                            'opr_id' => 9 //9=Wash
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
                                'opr_id' => 9,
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
                            'opr_id' => 9 //9=Wash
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
                                'opr_id' => 9,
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

                    
                        $total_production_qty = 0;

                        foreach ($production_po_list as $key => $po) {
                            //From Unit
                            $from_unit_daily_production = DailyProduction::where([
                                'pt_daily_line_target_id' => $from_unit_line_target_id,
                                'prod_unit_id' =>$challanMaster->unit_id,
                                'stl_id' => $po->stl_id,
                                'order_id' => $po->order_id,
                                'mr_operation_type_id' => 9,
                                'po_id' => $po->po_id,
                                'clr_id' => $po->clr_id,
                                'status' => in_array($challanMaster->unit_id,[8,17]) ? 'Out' : 'In',
                                'prod_date' => $challanMaster->challan_date
                            ])->first();

                            if($from_unit_daily_production)
                            {
                            
                                if(in_array($challanMaster->unit_id,[8,17]))
                                {
                                    $from_unit_daily_production->prod_qty = $from_unit_daily_production->prod_qty + ($po->wash_delivery_qty ?? 0);
                                    $from_unit_daily_production->reject_qty = $from_unit_daily_production->reject_qty + (isset($po->wash_reject_qty) && $po->wash_reject_qty > 0 ? $po->wash_reject_qty : 0);
                                }else{
                                    $from_unit_daily_production->prod_qty = $from_unit_daily_production->prod_qty + ($po->wash_receive_qty ?? 0);
                                    $from_unit_daily_production->rewash_qty = ($from_unit_daily_production->rewash_qty ?? 0) + ($challanMaster->wash_type ==  2 ? ($po->wash_receive_qty ?? 0) : 0);
                                }
                            }else{
                                $from_unit_daily_production = [
                                    'pt_daily_line_target_id' => $from_unit_line_target_id,
                                    'hr_unit_id' => $po->unit_id,
                                    'wash_send_unit_id' => $challanMaster->to_unit_id,
                                    'stl_id' => $po->stl_id,
                                    'order_id' => $po->order_id,
                                    'mr_operation_type_id' => 9,
                                    'po_id' => $po->po_id,
                                    'clr_id' => $po->clr_id,
                                    'clr_qty' => $po->po_qty,
                                    'prod_qty' => !in_array($challanMaster->unit_id,[8,17]) ? $po->wash_receive_qty : $po->wash_delivery_qty,
                                    'rewash_qty' => $challanMaster->wash_type ==  2 ? (!in_array($challanMaster->unit_id,[8,17]) ? $po->wash_receive_qty : 0) : 0,
                                    'defect_qty' => 0,
                                    'reject_qty' => in_array($challanMaster->unit_id,[8,17]) ? (isset($po->wash_reject_qty) && $po->wash_reject_qty > 0 ? $po->wash_reject_qty : 0) : 0,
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
                                    $total_production_qty += $po->wash_receive_qty ?? 0;
                                }
                            }

                            //To Unit
                            $to_unit_daily_production = DailyProduction::where([
                                'pt_daily_line_target_id' => $to_unit_line_target_id,
                                'prod_unit_id' =>$challanMaster->to_unit_id,
                                'stl_id' => $po->stl_id,
                                'order_id' => $po->order_id,
                                'mr_operation_type_id' => 9,
                                'po_id' => $po->po_id,
                                'clr_id' => $po->clr_id,
                                'status' => !in_array($challanMaster->to_unit_id,[8,17]) ? 'Out' : 'In',
                                'prod_date' => $challanMaster->challan_date
                            ])->first();

                            if($to_unit_daily_production)
                            {
                                if(!in_array($challanMaster->unit_id,[8,17]))
                                {
                                    $to_unit_daily_production->prod_qty = $to_unit_daily_production->prod_qty + ($po->wash_receive_qty ?? 0);
                                    $to_unit_daily_production->rewash_qty = ($to_unit_daily_production->rewash_qty ?? 0) + ($challanMaster->wash_type ==  2 ? ($po->wash_receive_qty ?? 0) : 0);
                                }else{
                                    $to_unit_daily_production->prod_qty = $to_unit_daily_production->prod_qty + ($po->wash_delivery_qty ?? 0);
                                    $to_unit_daily_production->reject_qty = $to_unit_daily_production->reject_qty + ($po->wash_reject_qty ?? 0);
                                }
                            }else{
                                $to_unit_daily_production = [
                                    'pt_daily_line_target_id' => $to_unit_line_target_id,
                                    'hr_unit_id' => $po->unit_id,
                                    'wash_send_unit_id' => null,
                                    'stl_id' => $po->stl_id,
                                    'order_id' => $po->order_id,
                                    'mr_operation_type_id' => 9,
                                    'po_id' => $po->po_id,
                                    'clr_id' => $po->clr_id,
                                    'clr_qty' => $po->po_qty,
                                    'prod_qty' => !in_array($challanMaster->unit_id,[8,17]) ? $po->wash_receive_qty : $po->wash_delivery_qty,
                                    'rewash_qty' => $challanMaster->wash_type ==  2 ? (!in_array($challanMaster->unit_id,[8,17]) ? $po->wash_receive_qty : 0) : 0,
                                    'defect_qty' => 0,
                                    'reject_qty' => in_array($challanMaster->unit_id,[8,17]) ? (isset($po->wash_reject_qty) && $po->wash_reject_qty > 0 ? $po->wash_reject_qty : 0) : 0,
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
                            }

                            $pr_challan_child_po[] = [
                                'pr_challan_master_id' => $challanMaster->id,
                                'order_id' => $po->order_id ?? null,
                                'stl_id' => $po->stl_id ?? null,
                                'clr_id' => $po->clr_id ?? null,
                                'shift_qty' => !in_array($challanMaster->unit_id,[8,17]) ? ($po->wash_receive_qty ?? null) : ($po->wash_delivery_qty ?? null),
                                'received_qty' => !in_array($challanMaster->unit_id,[8,17]) ? ($po->wash_receive_qty ?? null) : ($po->wash_delivery_qty ?? null),
                                'reject_qty' => (isset($po->wash_reject_qty) && $po->wash_reject_qty > 0 ? $po->wash_reject_qty : 0),
                                'order_code' => $po->order_code ?? null,
                                'stl_no' => $po->stl_no ?? null,
                                'clr_name' => $po->clr_name ?? null,
                                'po_id' => $po->po_id,
                                'po_no' => $po->po_no,
                                'po_qty' => $po->po_qty
                            ];
                            if($challanMaster->wash_type == 1)
                            {
                                $poData = MrPurchaseOrder::findOrFail($po->po_id);
                                if(!in_array($challanMaster->unit_id,[8,17]))
                                {
                                    $poData->wash_receive_qty = ($poData->wash_receive_qty ?? 0) + $po->wash_receive_qty;
                                }else{
                                    $poData->wash_delivery_qty = ($poData->wash_delivery_qty ?? 0) + $po->wash_delivery_qty;
                                    $poData->wash_reject_qty = (isset($po->wash_reject_qty) && $po->wash_reject_qty > 0 ? $po->wash_reject_qty : 0);
                                }
                                $poData->save();
                            }
                        }
                    }
                }
            }else{
                 $line_target = DB::table('pt_sewing_daily_line_targets')->where([
                    'hr_unit_id' => $request->master_data['to_unit_id'],
                    'production_date' => $challanMaster->challan_date,
                    'opr_id' => 9 //9=Wash
                ])->first();

                if(!$line_target)
                {
                    $line_floor = unit_wise_wash_line_floor();
                    $line_target_id = DB::table('pt_sewing_daily_line_targets')->insertGetId([
                        'hr_unit_id' => $request->master_data['to_unit_id'],
                        'hr_floor_id' => $line_floor[$request->master_data['to_unit_id']]['hr_line_floor_id'],
                        'hr_line_id' => $line_floor[$request->master_data['to_unit_id']]['hr_line_id'],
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
                        'opr_id' => 9,
                        'act_hour' => 0,
                        'act_worker' => 0,
                        'line_Style_smv' => 0,
                        'allocated_qty' => 0,
                        'temp_target_qty' => 0,
                        'total_man_hrs' => 0,
                    ]);
                }else{
                    $line_target_id = $line_target->id;
                }
                $total_challan_qty = 0;
                $total_production_qty = 0;

                foreach ($request->child_general_data as $item) {
                    $total_challan_qty += $item['received_qty'] ?? 0;
                    // if($challanMaster->challan_type == 4)
                    // {
                    //     $dproduction = DailyProduction::where([
                    //         'pt_daily_line_target_id' => $line_target_id,
                    //         'prod_unit_id' => $request->master_data['to_unit_id'],
                    //         'stl_id' => $item['stl_id'],
                    //         'order_id' => $item['order_id'],
                    //         'mr_operation_type_id' => 9,
                    //         'po_id' => $item['po_id'],
                    //         'clr_id' => $item['clr_id'],
                    //         'status' => in_array($request->master_data['to_unit_id'],[8,17]) ? 'In' : 'Out',
                    //         'prod_date' => $challanMaster->challan_date,
                    //         'rewash_status' => 1,
                    //     ])->first();
                    // }else{
                        $dproduction = DailyProduction::where([
                            'pt_daily_line_target_id' => $line_target_id,
                            'prod_unit_id' => $request->master_data['to_unit_id'],
                            'stl_id' => $item['stl_id'],
                            'order_id' => $item['order_id'],
                            'mr_operation_type_id' => 9,
                            'po_id' => $item['po_id'],
                            'clr_id' => $item['clr_id'],
                            'status' => in_array($request->master_data['to_unit_id'],[8,17]) ? 'In' : 'Out',
                            'prod_date' => $challanMaster->challan_date
                        ])->first();
                    // }


                    if($dproduction)
                    {
                        $newProdQty = $dproduction->prod_qty + ($item['received_qty'] ?? 0);
                        $newRewashQty = $challanMaster->challan_type == 4 ? (($dproduction->rewash_qty ?? 0) + ($item['received_qty'] ?? 0)) : ($dproduction->rewash_qty ?? 0);
                        $result = $dproduction->update(['prod_qty' => $newProdQty,'rewash_qty' => $newRewashQty]);
                        if($result)
                        {
                            $total_production_qty += $item['received_qty'] ?? 0;
                        }
                    }else{
                        $clr = explode(' | ',$item['clr_name']);
                        $clr_name = count($clr) > 0 ? $clr[0] : null;
                        $daily_production = [
                            'pt_daily_line_target_id' => $line_target_id,
                            'hr_unit_id' => $item['unit_id'],
                            'wash_send_unit_id' => $request->master_data['unit_id'],
                            'stl_id' => $item['stl_id'],
                            'order_id' => $item['order_id'],
                            'mr_operation_type_id' => 9,
                            'po_id' => $item['po_id'],
                            'clr_id' => $item['clr_id'],
                            'clr_qty' => $item['po_qty'],
                            'prod_qty' => $item['received_qty'],
                            'defect_qty' => 0,
                            'reject_qty' => 0,
                            'status' => in_array($request->master_data['to_unit_id'],[8,17]) ? 'In' : 'Out',
                            'created_by' => auth()->user()->id,
                            'created_at' => date('Y-m-d H:i:s'),
                            'prod_date' => $challanMaster->challan_date,
                            'prod_unit_id' => $request->master_data['to_unit_id'],
                            'total_plan_target' => 0,
                            'rewash_status' => $challanMaster->challan_type == 4 ? 1 : 0,
                            'rewash_qty' => $challanMaster->challan_type == 4 ? $item['received_qty'] : 0,
                            'e_stl_no' => $item['stl_no'],
                            'e_order_code' => $item['order_code'],
                            'e_po_no' => $item['po_no'],
                            'e_clr_name' => $clr_name
                        ];

                        $result = DB::table('daily_productions')->insert($daily_production);
                        if($result)
                        {
                            $total_production_qty += $item['received_qty'] ?? 0;
                        }
                    }
                    DB::table('mbm_production.pr_challan_child_general')->where('id',$item['id'])->update(['received_qty'=>$item['received_qty']]);
                }
            }
            if ($challanMaster->receive_status == 1) {

                if(count($pr_challan_child_po) > 0)
                {
                    PrChallanChildGeneral::insert($pr_challan_child_po);
                }
                $data['status'] = 'success';
                $data['message'] = 'Received successfully';
            }else{
                $data['message'] = "Failed to receive";
            }
 
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

}
