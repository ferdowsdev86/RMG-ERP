<?php

namespace App\Http\Controllers\Production\Challan;

use App\User;
use Exception;
use Validator;
use Carbon\Carbon;
use App\Models\Hr\Line;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Commercial\ExportMaster;
use App\Services\Finance\FinanceService;
use App\Models\Production\DailyProduction;
use App\Models\Production\PrChallanMaster;
use App\Exceptions\UserDisplayableException;
use App\Models\BillTracking\TrackingBooking;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use Illuminate\Support\Collection;

class ChallanController extends Controller
{
    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1500);
        $this->financeService = $financeService;

    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View|\Illuminate\Contracts\View\Factory
     */
    public function index()
    {
        $data['po_list'] = DB::table('mr_purchase_order')->select('po_id','po_no','po_qty')->orderByDesc('po_id')->inRandomOrder()->take(500)->get();
        $data['order_list'] = DB::table('mr_order_entry')->select('order_id','order_code')->orderByDesc('order_id')->inRandomOrder()->take(500)->get();
        $data['style_list'] = DB::table('mr_style')->select('stl_id','stl_no')->orderByDesc('stl_id')->inRandomOrder()->take(300)->get();
        $data['clr_list'] = DB::table('mr_material_color')->select('clr_id','clr_name')->orderByDesc('clr_id')->inRandomOrder()->take(300)->get();

        $data['unit'] = Unit::where('hr_unit_id','<>',5)->get();
        $data['buyer'] = buyer_4_select();
        $data['country'] = country_4_select();
        $data['ship_mode'] = shipping_mode_4_select();
        $data['uom'] = uom_4_select();

        $data['ship_mode'] = shipping_mode_4_select();
        $data['uom'] = uom_4_select();

        if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Developer'))
        {
            $data['add'] = true;
            $data['edit'] = true;
            $data['view'] = true;
            $data['delete'] = true;
        }
        if(auth()->user()->canany(['Challan Add']))
        {
            $data['add'] = true;
        }
        if(auth()->user()->canany(['Challan Edit']))
        {
            $data['edit'] = true;
        }
        if(auth()->user()->canany(['Challan View']))
        {
            $data['view'] = true;
        }
        if(auth()->user()->canany(['Challan Delete']))
        {
            $data['delete'] = true;
        }
        $data['user_id'] = Auth::user()->id;
        $data['user_unit_id'] = Auth::user()->employee->as_unit_id;
        // dd('ok');
        return view('production.challan.list', compact('data'));
    }

    public function dataTable(Request $request)
    {
        $includeUsers = User::with('employee')->whereHas('employee',function($q){
            $q->where('reporting_to',auth()->user()->associate_id);
        })->pluck('id')->toArray();
        array_push($includeUsers,auth()->user()->id);
        $pr_challan_master = DB::table('mbm_production.pr_challan_master as pcm')
            ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'pcm.ship_mode_id', 'ssm.id')
            ->leftJoin('hr_unit as u','pcm.unit_id','u.hr_unit_id')
            ->leftJoin('mr_buyer as b','pcm.mr_buyer_b_id','b.b_id')
            ->leftJoin('users as user','pcm.dispatch_by','user.id')
            ->select('pcm.*','u.hr_unit_short_name as hr_unit_short_name','b.b_name as b_name','ssm.shipping_mode_name as shipping_mode_name','user.name as dispatch_by')
            ->where('pcm.challan_type',1)
            ->when(!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Commercial Admin') && !auth()->user()->canany(['Export Challan']),function($q) use ($includeUsers){
                $q->whereIn('pcm.created_by',$includeUsers);
            })
            ->when($request->filled('destination'), function ($q) use ($request) {
                $q->where('pcm.destination', 'like', "%{$request->destination}%");
            })
            ->when($request->filled('challan_no'), function ($q) use ($request) {
                $q->where('pcm.challan_no', 'like', "%{$request->challan_no}%");
            })
            ->when($request->filled('unit_name'), function ($q) use ($request) {
                $q->where('u.hr_unit_short_name', 'like', "%{$request->unit_name}%");
            })
            ->when($request->filled('buyer_name'), function ($q) use ($request) {
                $q->where('b.b_shortname', 'like', "%{$request->buyer_name}%");
            })
            ->when($request->filled('shipping_mode_name'), function ($q) use ($request) {
                $q->where('ssm.shipping_mode_name', 'like', "%{$request->shipping_mode_name}%");
            })
            // ->when($request->filled('challan_type_name'), function ($q) use ($request) {
            //     $q->where('pcm.challan_type', $request->challan_type_name);
            // })
            ->when($request->filled('from_date') && $request->filled('to_date'), function ($q) use ($request) {
                $q->whereBetween('pcm.challan_date', [$request->from_date,$request->to_date]);
            })
            ->when($request->filled('po_no'), function ($q) use ($request) {
                $matchingMasterId1 = DB::table('mbm_production.pr_challan_child as pcc')
                    ->leftJoin('cuttingedgedb.mr_purchase_order as po', 'pcc.po_id', 'po.po_id')
                    ->where('po.po_no', 'like', "%{$request->po_no}%")
                    ->pluck('pcc.pr_challan_master_id')
                    ->unique()
                    ->toArray();

                $matchingMasterId2 = DB::table('mbm_production.pr_challan_child_general as pcc')
                    ->where('po_no', 'like', "%{$request->po_no}%")
                    ->pluck('pr_challan_master_id')
                    ->unique()
                    ->toArray();

                $matchingMasterIds = array_unique(array_merge($matchingMasterId1, $matchingMasterId2));
                $q->whereIn('pcm.id', $matchingMasterIds);

            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($o) use ($request) {
                    $o->where('pcm.challan_no', 'like', "%{$request->search}%")
                    ->orWhere('u.hr_unit_short_name', 'like', "%{$request->search}%")
                    ->orWhere('b.b_shortname', 'like', "%{$request->search}%")
                    ->orWhere('ssm.shipping_mode_name', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
                $q->orderByDesc('id');
            })
            ->when(auth()->user()->id == 425, function ($q) {
                $q->where("pcm.unit_id", 2);
            })
            ->get();

            // dd($pr_challan_master);
        // $pr_challan_child = DB::table('mbm_production.pr_challan_child')
        //     ->groupBy('pr_challan_master_id')
        //     ->select([
        //         'pr_challan_master_id',
        //         'po_id',
        //         DB::raw("SUM(shift_qty) as total_shift_qty"),
        //         DB::raw("SUM(carton_qty) as total_carton_qty")
        //     ])
        //     ->get()
        //     ->keyBy('pr_challan_master_id');

        // 0=export, 1=General,2=Wash,3=Store Inventory Transfer,4=Rewash,5=Outside Sewing Wash

        $pr_challan_child = DB::table('mbm_production.pr_challan_child as pcc')
        ->leftJoin('cuttingedgedb.mr_purchase_order as po', 'pcc.po_id', 'po.po_id')
        ->groupBy('pcc.pr_challan_master_id')
        ->select([
            'pcc.pr_challan_master_id',
            DB::raw('GROUP_CONCAT(DISTINCT pcc.po_id) as po_ids'),
            DB::raw("GROUP_CONCAT(DISTINCT po.po_no SEPARATOR ', ') as reference_nos"),
            DB::raw('SUM(pcc.shift_qty) as total_shift_qty'),
            DB::raw('SUM(pcc.carton_qty) as total_carton_qty'),
        ])
        ->get()
        ->keyBy('pr_challan_master_id');
        $pr_challan_child = $pr_challan_child->map(function ($item) {
            $item->reference_nos = array_map('trim', explode(',', $item->reference_nos));
            return $item;
        });

        $pr_challan_child_general = DB::table('mbm_production.pr_challan_child_general')
        ->groupBy('pr_challan_master_id')
        ->select([
            'pr_challan_master_id',
            DB::raw("SUM(shift_qty) as total_shift_qty"),
            DB::raw("SUM(carton_qty) as total_carton_qty"),
            DB::raw("GROUP_CONCAT(DISTINCT po_no SEPARATOR ', ') as reference_nos"),
        ])
        ->get()
        ->keyBy('pr_challan_master_id');
        $pr_challan_child_general = $pr_challan_child_general->map(function ($item) {
            $item->reference_nos = array_map('trim', explode(',', $item->reference_nos));
            return $item;
        });



        $query = collect($pr_challan_master)->map(function ($q, $k) use ($pr_challan_child, $pr_challan_child_general, $request) {
            $q->challan_type_name = null;
            if ($q->challan_type == "0") {
                $q->total_shift_qty = $pr_challan_child[$q->id]->total_shift_qty ?? null;
                $q->total_carton_qty = $pr_challan_child[$q->id]->total_carton_qty ?? null;
                $q->challan_type_name = 'Export';
                $q->po_numbers = $pr_challan_child[$q->id]->reference_nos ?? [];
                $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
            } elseif ($q->challan_type == "1") {
                $q->total_shift_qty = $pr_challan_child_general[$q->id]->total_shift_qty ?? null;
                $q->total_carton_qty = $pr_challan_child_general[$q->id]->total_carton_qty ?? null;
                $q->challan_type_name = 'General';
                $q->po_numbers = $pr_challan_child_general[$q->id]->reference_nos ?? [];
                $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
            } elseif ($q->challan_type == "2") {
                $q->total_shift_qty = $pr_challan_child_general[$q->id]->total_shift_qty ?? null;
                $q->total_carton_qty = 0;
                $q->challan_type_name = 'Wash';
                $q->po_numbers = $pr_challan_child_general[$q->id]->reference_nos ?? [];
                $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
            } elseif ($q->challan_type == "4") {
                $q->total_shift_qty = $pr_challan_child_general[$q->id]->total_shift_qty ?? null;
                $q->total_carton_qty = 0;
                $q->challan_type_name = 'Rewash';
                $q->po_numbers = $pr_challan_child_general[$q->id]->reference_nos ?? [];
                $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
            } elseif ($q->challan_type == "5") {
                $q->total_shift_qty = $pr_challan_child_general[$q->id]->total_shift_qty ?? null;
                $q->total_carton_qty = 0;
                $q->challan_type_name = 'GSL production';
                $q->po_numbers = $pr_challan_child_general[$q->id]->reference_nos ?? [];
                $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
            }
            return $q;
        });

        if($request->excel == true || $request->csv == true){
            if($request->excel == 'true'){
                $filename = 'challan-report.xlsx';
            }else if($request->csv == 'true'){
                $filename = 'challan-report.csv';
            }
            $exportedFilePath = (new FastExcel($query))->export($filename, function($row) {
                return [
                    'Challan No.' => $row->challan_no,
                    'Unit' => $row->hr_unit_short_name,
                    'Buyer' => $row->b_name,
                    'Ship Mode' => $row->shipping_mode_name,
                    'Challan Type' => $row->challan_type_name,
                    'Destination' => $row->destination,
                    'Total Shipped Qty' => $row->total_shift_qty,
                    'Total Carton Qty' => $row->total_carton_qty,
                    'Challan Date' => $row->challan_date,
                    'Input Date' => $row->create_time,
                    'PO Numbers' => $row->po_numbers
                ];
            });
            $explodedPath = explode('/', $exportedFilePath);
            $fileName = $explodedPath[count($explodedPath) - 1];
            return response()->json(['download' => config('app.url').'/'.$fileName]);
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


    public function check_challan_no($new_chalan_no)
    {
        if(DB::table('mbm_production.pr_challan_master')->where('challan_no', 'like', "%{$new_chalan_no}%")->exists()){
            $new_chalan_no = $this->check_challan_no($new_chalan_no+1);
        }
        return $new_chalan_no;
    }

    public function getChallanNo(Request $request) {
        try {
            if (!$request->has('unit_id')) {
                throw new UserDisplayableException('Unit required to generate challan no.');
            }
            $year = substr(date("Y"), -2);
            $month = date("m");
            $day = date("d");
            $new_chalan_no = $year . $month . $day . '001';

            $previous_challan_no = DB::table('mbm_production.pr_challan_master')->where('unit_id', $request->unit_id)->orderBy('id')->first()->challan_no ?? null;
            if ($previous_challan_no) {
                $generate_chalan_no = substr($previous_challan_no, -9);
                if ((substr($generate_chalan_no, 0, 2) == $year) && (substr($generate_chalan_no, 2, 2) == $month) && (substr($generate_chalan_no, 4, 2) == $day)) {
                    $generate_chalan_no = substr($generate_chalan_no, 6, 3) + 1;
                    $new_chalan_no = $year . $month . $day . sprintf("%03d", $generate_chalan_no);
                }
            }

            $new_chalan_no = get_unit_shortname_by_id($request->unit_id) . $this->check_challan_no($new_chalan_no);

            return response()->json(['challan_no' => $new_chalan_no]);
        } catch (\Exception $e) {
            return response(['message' => $e->getMessage()], 400);
        }
    }

    // public function create()
    // {
    //     try {

    //         // $data['unit'] = unit_4_select();
    //         // $data['buyer'] = buyer_4_select();
    //         // $data['country'] = country_4_select();
    //         // $data['ship_mode'] = shipping_mode_4_select();
    //         // $data['uom'] = uom_4_select();
    //         // $data['challan_no'] = $new_chalan_no;

    //         return [
    //             'data' => ['value' => $data],
    //             'type' => 'success'
    //         ];
    //     } catch (\Exception $e) {
    //         $data['value'] = [];
    //         $data['type'] = 'error';
    //         return $data;
    //     }
    // }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //dd($request->all());
        DB::beginTransaction();
        try {
            $challan_no = $this->check_challan_no(substr($request->challan_no, -9));
            $pr_challan_master_id = DB::table('mbm_production.pr_challan_master')->insertGetId([
                'unit_id' => $request->unit,
                'mr_buyer_b_id' => $request->buyer,
                'tracking_booking_id' => $request->tracking_id,
                'challan_no' => substr($request->challan_no, 0, (strlen($request->challan_no)-9)).$challan_no,
                'challan_date' => $request->challan_date ? $request->challan_date : date('Y-m-d'),
                'ship_mode_id' => $request->ship_mode,
                'challan_type' => $request->challan_type,
                'licence_no' => $request->licence_no,
                'lock_no' => $request->lock_no,
                'transport_name' => $request->transport_name,
                'driver_name' => $request->driver_name,
                'contact' => $request->contact,
                'destination' => $request->destination,
                'to_address' => $request->to_address,
                'vehicle_no' => $request->vehicle_no,
                'created_by' => auth()->user()->id,
                'transport_in_date' => $request->transport_in_date ?? null,
                'to_unit_id' => $request->to_unit ?? null,
                'remarks' => $request->remarks ?? null,
                'is_hub' => isset($request->is_hub) ? ($request->is_hub == true  ? 1 : 0 ): 0,
            ]);
            if (isset($request->tracking_id)) {
                DB::table('tracking_booking')->where('id', $request->tracking_id)->update(['vehicle_no' => $request->vehicle_no, 'truck_load_date' => $request->challan_date]);
            }

            if ($request->challan_type == 0) {
                $totalPrice = 0;
                $totalQty = 0;
                $pr_challan_child = [];
                if(collect($request->order)->whereNull('shift_qty')->count() > 0)
                {
                    $data['type'] = 'error';
                    $data['message'] = 'Please enter ship qty';
                    return $data;
                }
                $exportInvoices = collect($request->order)->pluck('invoice')->unique()->all();
                $totalHubInvoice = ExportMaster::whereIn('invoice_no',$exportInvoices)->where('is_hub',1)->whereNull('hub_ex_factory_date')->count();
                if($totalHubInvoice > 0)
                {
                    ExportMaster::whereIn('invoice_no',$exportInvoices)->where('is_hub',1)->whereNull('hub_ex_factory_date')->update([
                        'hub_ex_factory_date' => $request->challan_date
                    ]);
                    DB::table('mbm_production.pr_challan_master')->where('id',$pr_challan_master_id)->update(['is_hub' => 1]);
                }
                foreach ($request->order as $order) {
                    if(isset($order['mr_order_entry_order_id'])){
                        $mr_order_entry_order_id = $order['mr_order_entry_order_id'];
                    } else {
                        $mr_order_entry_order_id = DB::table('mr_purchase_order')->where('po_id', $order['po_id'])->first();
                        $mr_order_entry_order_id = $mr_order_entry_order_id ? $mr_order_entry_order_id->mr_order_entry_order_id : '';
                    }

                    $childInsert = [
                        'pr_challan_master_id' => $pr_challan_master_id,
                        'po_id' => $order['po_id'] ?? null,
                        'shift_qty' => $order['shift_qty'] ?? null,
                        'shift_uom_id' => $order['shift_uom_id'] ?? null,
                        'carton_qty' => $order['carton_qty'] ?? null,
                        'uom_id' => $order['uom'] ?? null,
                        'invoice' => $order['invoice'] ?? null,
                        'export_master_id' => $order['export_master_id'] ?? null,
                        'export_child_id' => $order['export_child_id'] ?? null,
                        'remarks' => $order['rmks'] ?? null,
                        'po_delivery_country' => $order['po_delivery_country'] ?? null,
                    ];
                    $pr_challan_child[] = $childInsert;

                    /*$price = DB::table('mr_purchase_order as p')
                        ->leftJoin('mr_order_bom_other_costing as c', 'p.mr_order_entry_order_id', 'c.mr_order_entry_order_id')
                        ->where('p.po_id', $order['po_id'])
                        ->pluck('c.agent_fob')->first()??0;*/

                    $washPrice = DB::table('mr_order_operation_n_cost')
                        ->where('mr_order_entry_order_id', $mr_order_entry_order_id)
                        ->where('mr_operation_opr_id', 9)
                        ->pluck('unit_price')
                        ->first()??0;

                    $ordBomData = DB::table('mr_order_bom_costing_booking')
                        ->select('id', 'order_id', 'issue_price')
                        ->where('order_id', $mr_order_entry_order_id)
                        ->where('issue_flag', 1)
                        ->get();
                    $price = collect($ordBomData)->sum('issue_price')??0;
                    if($washPrice > 0){
                        $systemExchangeRates = $this->financeService->current_exchange_rate('USD');
                        $exchangeRateId = $systemExchangeRates->id;
                        $exchangeRate = $systemExchangeRates->rate;
                        $washPrice = number_format($washPrice * $exchangeRate, 3, '.', '');
                        $price += $washPrice;
                    }
                    $qty = $order['shift_qty']??0;
                    $price = $price*$qty;
                    $totalQty += $qty;
                    $totalPrice += $price;
                }
                $getPo = array_unique(array_column($request->order, 'po_no'));
                $poNo = implode(',', $getPo);
                // create challan journal
                $masterInsert['price'] = $totalPrice;
                $masterInsert['qty'] = $totalQty;
                $masterInsert['po_list'] = $poNo;
                $masterInsert['pr_challan_master_id'] = $pr_challan_master_id;
                $journal = $this->createChallanJournal($masterInsert, $request);
                if($journal['type'] == 'error'){
                    DB::rollback();
                    return $journal;
                }
                if (count($pr_challan_child) != 0) {
                    DB::table('mbm_production.pr_challan_child')->insert($pr_challan_child);
                }
            } elseif ($request->challan_type ==  2) {
                $pr_challan_child_general = [];

                $line_target = DB::table('pt_sewing_daily_line_targets')->where([
                    'hr_unit_id' => $request->unit,
                    'production_date' => $request->challan_date,
                    'opr_id' => 9 //9=Wash
                ])->first();
                if(!$line_target)
                {
                    $line_floor = unit_wise_wash_line_floor();
                    $line_target_id = DB::table('pt_sewing_daily_line_targets')->insertGetId([
                        'hr_unit_id' => $request->unit,
                        'hr_floor_id' => $line_floor[$request->unit]['hr_line_floor_id'],
                        'hr_line_id' => $line_floor[$request->unit]['hr_line_id'],
                        'production_date' => $request->challan_date,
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
                foreach ($request->order as $order) {
                    $pr_challan_child_general[] = [
                        'pr_challan_master_id' => $pr_challan_master_id,
                        'po_id' => $order['po_id'] ?? null,
                        'order_id' => $order['order_id'] ?? null,
                        'stl_id' => $order['stl_id'] ?? null,
                        'clr_id' => $order['clr_id'] ?? null,
                        'po_qty' => $order['po_qty'] ?? null,
                        'shift_qty' => $order['transfer_qty'] ?? null,
                        'reject_qty' => (isset($order['reject_qty']) && $order['reject_qty'] > 0 ? $order['reject_qty'] : 0),
                        'po_no' => $order['po_no'] ?? null,
                        'order_code' => $order['order_code'] ?? null,
                        'stl_no' => $order['stl_no'] ?? null,
                        'clr_name' => $order['clr_name'] ?? null,
                        'remarks' => $order['remarks'] ?? null,
                    ];
                    $total_challan_qty += $order['transfer_qty'] ?? 0;
                    $dproduction = DailyProduction::where([
                        'pt_daily_line_target_id' => $line_target_id,
                        'prod_unit_id' =>$request->unit,
                        'stl_id' => $order['stl_id'],
                        'order_id' => $order['order_id'],
                        'mr_operation_type_id' => 9,
                        'po_id' => $order['po_id'],
                        'clr_id' => $order['clr_id'],
                        'status' => in_array($request->unit,[8,17]) ? 'Out' : 'In',
                        'prod_date' => $request->challan_date
                    ])->first();

                    if($dproduction)
                    {
                        $newProdQty = $dproduction->prod_qty + ($order['transfer_qty'] ?? 0);
                        $newRejectQty = $dproduction->reject_qty + (isset($order['reject_qty']) && $order['reject_qty'] > 0 ? $order['reject_qty'] : 0);
                        $result = $dproduction->update(['prod_qty' => $newProdQty,'reject_qty' => $newRejectQty]);
                        if($result)
                        {
                            $total_production_qty += $order['transfer_qty'] ?? 0;
                        }
                    }else{
                        $daily_production = [
                            'pt_daily_line_target_id' => $line_target_id,
                            'hr_unit_id' => $order['hr_unit_id'],
                            'wash_send_unit_id' => $request->to_unit,
                            'stl_id' => $order['stl_id'],
                            'order_id' => $order['order_id'],
                            'mr_operation_type_id' => 9,
                            'po_id' => $order['po_id'],
                            'clr_id' => $order['clr_id'],
                            'clr_qty' => $order['po_qty'],
                            'prod_qty' => $order['transfer_qty'],
                            'defect_qty' => 0,
                            'reject_qty' => (isset($order['reject_qty']) && $order['reject_qty'] > 0 ? $order['reject_qty'] : 0),
                            'status' => in_array($request->unit,[8,17]) ? 'Out' : 'In',
                            'created_by' => auth()->user()->id,
                            'created_at' => date('Y-m-d H:i:s'),
                            'prod_date' => $request->challan_date,
                            'prod_unit_id' => $request->unit,
                            'total_plan_target' => 0,
                            'e_stl_no' => $order['stl_no'],
                            'e_order_code' => $order['order_code'],
                            'e_po_no' => $order['po_no'],
                            'e_clr_name' => $order['color']
                        ];
                        $result = DB::table('daily_productions')->insert($daily_production);
                        if($result)
                        {
                            $total_production_qty += $order['transfer_qty'] ?? 0;
                        }
                    }

                }
                if($total_challan_qty != $total_production_qty)
                {
                    DB::rollback();
                    $data['message'] = 'Challan qty and production qty mismatch!';
                    return $data;
                }
                if (count($pr_challan_child_general) != 0) {
                    DB::table('mbm_production.pr_challan_child_general')->insert($pr_challan_child_general);
                }
            } elseif ($request->challan_type ==  4) {
                $pr_challan_child_general = [];

                $line_target = DB::table('pt_sewing_daily_line_targets')->where([
                    'hr_unit_id' => $request->unit,
                    'production_date' => $request->challan_date,
                    'opr_id' => 9 //9=Wash
                ])->first();
                if(!$line_target)
                {
                    $line_floor = unit_wise_wash_line_floor();
                    $line_target_id = DB::table('pt_sewing_daily_line_targets')->insertGetId([
                        'hr_unit_id' => $request->unit,
                        'hr_floor_id' => $line_floor[$request->unit]['hr_line_floor_id'],
                        'hr_line_id' => $line_floor[$request->unit]['hr_line_id'],
                        'production_date' => $request->challan_date,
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
                foreach ($request->order as $order) {
                    $pr_challan_child_general[] = [
                        'pr_challan_master_id' => $pr_challan_master_id,
                        'po_id' => $order['po_id'] ?? null,
                        'order_id' => $order['order_id'] ?? null,
                        'stl_id' => $order['stl_id'] ?? null,
                        'clr_id' => $order['clr_id'] ?? null,
                        'po_qty' => $order['po_qty'] ?? null,
                        'shift_qty' => $order['transfer_qty'] ?? null,
                        'reject_qty' => (isset($order['reject_qty']) && $order['reject_qty'] > 0 ? $order['reject_qty'] : 0),
                        'po_no' => $order['po_no'] ?? null,
                        'order_code' => $order['order_code'] ?? null,
                        'stl_no' => $order['stl_no'] ?? null,
                        'clr_name' => $order['clr_name'] ?? null,
                        'remarks' => $order['remarks'] ?? null,
                    ];
                    $total_challan_qty += $order['transfer_qty'] ?? 0;
                    $dproduction = DailyProduction::where([
                        'pt_daily_line_target_id' => $line_target_id,
                        'prod_unit_id' =>$request->unit,
                        'stl_id' => $order['stl_id'],
                        'order_id' => $order['order_id'],
                        'mr_operation_type_id' => 9,
                        'po_id' => $order['po_id'],
                        'clr_id' => $order['clr_id'],
                        'status' => in_array($request->unit,[8,17]) ? 'Out' : 'In',
                        'prod_date' => $request->challan_date,
                        // 'rewash_status' => 1,
                    ])->first();

                    if($dproduction)
                    {
                        $newProdQty = $dproduction->prod_qty + ($order['transfer_qty'] ?? 0);
                        $newRewashQty = $dproduction->rewash_qty + ($order['transfer_qty'] ?? 0);
                        $newRejectQty = $dproduction->reject_qty + (isset($order['reject_qty']) && $order['reject_qty'] > 0 ? $order['reject_qty'] : 0);
                        $result = $dproduction->update(['prod_qty' => $newProdQty,'reject_qty' => $newRejectQty,'rewash_qty' => $newRewashQty]);
                        if($result)
                        {
                            $total_production_qty += $order['transfer_qty'] ?? 0;
                        }
                    }else{
                        $daily_production = [
                            'pt_daily_line_target_id' => $line_target_id,
                            'hr_unit_id' => $order['hr_unit_id'],
                            'wash_send_unit_id' => $request->to_unit,
                            'stl_id' => $order['stl_id'],
                            'order_id' => $order['order_id'],
                            'mr_operation_type_id' => 9,
                            'po_id' => $order['po_id'],
                            'clr_id' => $order['clr_id'],
                            'clr_qty' => $order['po_qty'],
                            'prod_qty' => $order['transfer_qty'],
                            'defect_qty' => 0,
                            'reject_qty' => (isset($order['reject_qty']) && $order['reject_qty'] > 0 ? $order['reject_qty'] : 0),
                            'status' => in_array($request->unit,[8,17]) ? 'Out' : 'In',
                            'created_by' => auth()->user()->id,
                            'created_at' => date('Y-m-d H:i:s'),
                            'prod_date' => $request->challan_date,
                            'prod_unit_id' => $request->unit,
                            'total_plan_target' => 0,
                            'rewash_status' => 1,
                            'rewash_qty' => $order['transfer_qty'],
                            'e_stl_no' => $order['stl_no'],
                            'e_order_code' => $order['order_code'],
                            'e_po_no' => $order['po_no'],
                            'e_clr_name' => $order['color']
                        ];
                        $result = DB::table('daily_productions')->insert($daily_production);
                        if($result)
                        {
                            $total_production_qty += $order['transfer_qty'] ?? 0;
                        }
                    }

                }
                if($total_challan_qty != $total_production_qty)
                {
                    DB::rollback();
                    $data['message'] = 'Challan qty and production qty mismatch!';
                    return $data;
                }
                if (count($pr_challan_child_general) != 0) {
                    DB::table('mbm_production.pr_challan_child_general')->insert($pr_challan_child_general);
                }
            }elseif ($request->challan_type ==  5) {
                $pr_challan_child_general = [];

                $line_target = DB::table('pt_sewing_daily_line_targets')->where([
                    'hr_unit_id' => $request->unit,
                    'production_date' => $request->challan_date,
                    'opr_id' => 9 //9=Wash
                ])->first();
                if(!$line_target)
                {
                    $line_floor = unit_wise_wash_line_floor();
                    $line_target_id = DB::table('pt_sewing_daily_line_targets')->insertGetId([
                        'hr_unit_id' => $request->unit,
                        'hr_floor_id' => $line_floor[$request->unit]['hr_line_floor_id'],
                        'hr_line_id' => $line_floor[$request->unit]['hr_line_id'],
                        'production_date' => $request->challan_date,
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
                foreach ($request->order as $order) {
                    $pr_challan_child_general[] = [
                        'pr_challan_master_id' => $pr_challan_master_id,
                        'po_id' => $order['po_id'] ?? null,
                        'order_id' => $order['order_id'] ?? null,
                        'stl_id' => $order['stl_id'] ?? null,
                        'clr_id' => $order['clr_id'] ?? null,
                        'po_qty' => $order['po_qty'] ?? null,
                        'shift_qty' => $order['transfer_qty'] ?? null,
                        'reject_qty' => (isset($order['reject_qty']) && $order['reject_qty'] > 0 ? $order['reject_qty'] : 0),
                        'po_no' => $order['po_no'] ?? null,
                        'order_code' => $order['order_code'] ?? null,
                        'stl_no' => $order['stl_no'] ?? null,
                        'clr_name' => $order['clr_name'] ?? null,
                        'remarks' => $order['remarks'] ?? null,
                    ];

                    $total_challan_qty += $order['transfer_qty'] ?? 0;
                    $dproduction = DailyProduction::where([
                        'pt_daily_line_target_id' => $line_target_id,
                        'prod_unit_id' =>$request->unit,
                        'stl_id' => $order['stl_id'],
                        'order_id' => $order['order_id'],
                        'mr_operation_type_id' => 9,
                        'po_id' => $order['po_id'],
                        'clr_id' => $order['clr_id'],
                        'status' => in_array($request->unit,[8,17]) ? 'Out' : 'In',
                        'prod_date' => $request->challan_date
                    ])->first();

                    if($dproduction)
                    {
                        $newProdQty = $dproduction->prod_qty + ($order['transfer_qty'] ?? 0);
                        $newRejectQty = $dproduction->reject_qty + (isset($order['reject_qty']) && $order['reject_qty'] > 0 ? $order['reject_qty'] : 0);
                        $result = $dproduction->update(['prod_qty' => $newProdQty,'reject_qty' => $newRejectQty]);
                        if($result)
                        {
                            $total_production_qty += $order['transfer_qty'] ?? 0;
                        }
                    }else{
                        $daily_production = [
                            'pt_daily_line_target_id' => $line_target_id,
                            'hr_unit_id' => $order['hr_unit_id'],
                            'wash_send_unit_id' => $request->to_unit,
                            'stl_id' => $order['stl_id'],
                            'order_id' => $order['order_id'],
                            'mr_operation_type_id' => 9,
                            'po_id' => $order['po_id'],
                            'clr_id' => $order['clr_id'],
                            'clr_qty' => $order['po_qty'],
                            'prod_qty' => $order['transfer_qty'],
                            'defect_qty' => 0,
                            'reject_qty' => (isset($order['reject_qty']) && $order['reject_qty'] > 0 ? $order['reject_qty'] : 0),
                            'status' => in_array($request->unit,[8,17]) ? 'Out' : 'In',
                            'created_by' => auth()->user()->id,
                            'created_at' => date('Y-m-d H:i:s'),
                            'prod_date' => $request->challan_date,
                            'prod_unit_id' => $request->unit,
                            'total_plan_target' => 0,
                            'e_stl_no' => $order['stl_no'],
                            'e_order_code' => $order['order_code'],
                            'e_po_no' => $order['po_no'],
                            'e_clr_name' => $order['color']
                        ];
                        $result = DB::table('daily_productions')->insert($daily_production);
                        if($result)
                        {
                            $total_production_qty += $order['transfer_qty'] ?? 0;
                        }
                    }

                }
                if($total_challan_qty != $total_production_qty)
                {
                    DB::rollback();
                    $data['message'] = 'Challan qty and production qty mismatch!';
                    return $data;
                }
                if (count($pr_challan_child_general) != 0) {
                    DB::table('mbm_production.pr_challan_child_general')->insert($pr_challan_child_general);
                }
            }else {
                $pr_challan_child_general = [];
                foreach ($request->order as $order) {
                    $childInsert = [
                        'pr_challan_master_id' => $pr_challan_master_id,
                        'mr_cat_item_id' => $order['item'] ?? null,
                        'po_no' => $order['po_no'] ?? null,
                        'order_code' => $order['order_code'] ?? null,
                        'stl_no' => $order['stl_no'] ?? null,
                        'stl_description' => $order['stl_description'] ?? null,
                        'clr_name' => $order['clr_name'] ?? null,
                        'po_qty' => $order['po_qty'] ?? null,
                        'shift_qty' => $order['shift_qty'] ?? null,
                        'shift_uom_id' => $order['shift_uom_id'] ?? null,
                        'carton_qty' => $order['carton_qty'] ?? null,
                        'uom_id' => $order['uom'] ?? null,
                        'invoice' => $order['invoice'] ?? null,
                        'remarks' => $order['rmks'] ?? null,
                    ];

                    $pr_challan_child_general[] = $childInsert;
                }
                if (count($pr_challan_child_general) != 0) {
                    DB::table('mbm_production.pr_challan_child_general')->insert($pr_challan_child_general);
                }
            }
            $data['challan_id'] = $pr_challan_master_id;
            $data['type'] = 'success';
            $data['message'] = 'Challan Has Been Inserted Successfully';

            DB::commit();
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function createChallanJournal($masterInsert, $request)
    {
        $data['type'] = 'success';
        try {
            // account journal
            $journalInfo = [];
            $default_coa = accountDefaultSettings();
            $unit = unit_by_id();
            $buyer = buyer_by_id();
            $journalInfo['price'] = $masterInsert['price'];
            $journalInfo['debit_account_id'] = $default_coa['gite_acc_id'];
            $journalInfo['credit_account_id'] = $default_coa['fg_acc_id'];
            $journalInfo['name'] = 'Challan Export';
            $journalInfo['des'] = 'FG to GITE';
            $costCenter = $this->financeService->cost_center_by_unit_dept($request->unit, 62); // 62 = store department
            if($costCenter == null){
                $data['type'] = 'error';
                $data['message'] = 'This Unit '.$unit[$request->unit]['hr_unit_name'].' and Department Production cost center not found, Please contract Finance/IT team';
                return $data;
            }
            $costCenterId = $costCenter->id;
            $companyId = $costCenter->company_id??0;
            $journalInfo['cost_centre_id'] = $costCenterId;
            $journalInfo['item_details'] = [
                [
                    'key' => 'Unit',
                    'value' => $unit[$request->unit]['hr_unit_name']??''
                ],[
                    'key' => 'Buyer',
                    'value' => $buyer[$request->buyer]->b_name??''
                ],[
                    'key' => 'Challan No',
                    'value' => $request->challan_no
                ],[
                    'key' => 'Challan Date',
                    'value' => date('d-M-y',strtotime($request->challan_date))
                ],[
                    'key' => 'Challan Type',
                    'value' => $request->challan_type == 0?'Export':'General'
                ],[
                    'key' => 'Total Qty',
                    'value' => $masterInsert['qty']
                ],[
                    'key' => 'Total Price',
                    'value' => $masterInsert['price']
                ],[
                    'key' => 'PO List',
                    'value' => $masterInsert['po_list']
                ]
            ];

            // $this->issueJournal($journalInfo);
            $systemExchangeRates = $this->financeService->current_exchange_rate('USD');
            $exchangeRateId = $systemExchangeRates->id;
            $exchangeRate = $systemExchangeRates->rate;
            // $total_amount = number_format($journalInfo['price'] * $exchangeRate, 2, '.', '');
            $total_amount = number_format($journalInfo['price'], 2, '.', '');
            $json_details = $journalInfo['item_details'];
            $item_data = [];
            $json_data = (object)[
                'source_point' => $journalInfo['des'],
                'show_json_data' => 1,
                'details' => $json_details,
                'subject_id' => $masterInsert['pr_challan_master_id'],
                'subject_type' => 'mbm_production.pr_challan_master',
            ];
            array_push($item_data, [
                'cost_centre_id' => $journalInfo['cost_centre_id'],
                'chart_of_account_id' => $journalInfo['debit_account_id'],
                'debit' => $total_amount,
                'credit' => 0,
                'narration' => '',
                'type' => $masterInsert['pr_challan_master_id'],
                'source' => 'mbm_production.pr_challan_master',
            ]);

            array_push($item_data, [
                'cost_centre_id' => $journalInfo['cost_centre_id'],
                'chart_of_account_id' => $journalInfo['credit_account_id'],
                'debit' => 0,
                'credit' => $total_amount,
                'narration' => '',
                'type' => $masterInsert['pr_challan_master_id'],
                'source' => 'mbm_production.pr_challan_master'
            ]);
            $result = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($request->challan_date)), 1, '', $journalInfo['name'], $item_data, $exchangeRateId, 0, 0, 0, $companyId, $json_data);
            $data['message'] = 'Successfully journal created';
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $data['challan_id'] = $id;
            $units = Unit::where([['hr_unit_status', 1],['hr_unit_id','<>',5]])->orderBy('hr_unit_name','DESC')->get()->keyBy('hr_unit_id')->toArray();
            $buyers = buyer_4_select();
            $countries = country_4_select();
            $ship_modes = shipping_mode_4_select();
            $uoms = uom_4_select();

            $data['master_data'] = DB::table('mbm_production.pr_challan_master as p')
            ->leftJoin('hr_unit as h','p.to_unit_id','h.hr_unit_id')
            ->leftJoin('users as u','p.created_by','u.id')
            ->leftJoin('hr_as_basic_info as b','u.associate_id','b.associate_id')
            ->where('p.id', $id)
            ->select('p.*','h.hr_unit_name as destination_unit','h.hr_unit_address as destination_address',
            'h.hr_unit_telephone as destination_telephone','b.as_name as send_by','u.associate_id')
            ->first();

            $data['master_data']->hr_unit_short_name = $units[$data['master_data']->unit_id]['label'] ?? null;
            $data['master_data']->factory_information =$units[$data['master_data']->unit_id] ?? null;
            $data['master_data']->b_name = $buyers[$data['master_data']->mr_buyer_b_id]->label ?? null;
            $data['master_data']->shipping_mode_name = $ship_modes[$data['master_data']->ship_mode_id]->label ?? null;
            // $po_orders = $this->_getPoOrder($data['master_data']->unit_id, $data['master_data']->mr_buyer_b_id)['value'] ?? null;
            $data['child_data'] = DB::table('mbm_production.pr_challan_child as c')
                ->select("c.*", "br.br_name as brand", 's.stl_no', 's.stl_description', 'd.clr_name', 'po.po_delivery_country', 'po.po_no', 'po.po_qty', 'o.order_code')
                ->leftJoin('mr_purchase_order as po', 'po.po_id','c.po_id')
                ->leftJoin('mr_order_entry as o', 'o.order_id','po.mr_order_entry_order_id')
                ->leftJoin('mr_brand as br', 'br.br_id', 'o.mr_brand_br_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mr_material_color as d', 'po.clr_id', 'd.clr_id')
                // ->leftJoin('mr_country as e', 'po.po_delivery_country', 'e.cnt_id')
                ->where('pr_challan_master_id', $id)->get();

            if ($data['child_data']->count() != 0) {
                collect($data['child_data'])->map(function ($q, $k) use ($data, $uoms, $countries) {
                    // $po_order = $po_orders->where('po_id', $q->po_id)->first();
                    if (!empty($q->po_no)) {
                        // $po_order->check = true;
                    }
                    $q->shift_uom_name = $uoms[$q->shift_uom_id]->label ?? null;
                    $q->carton_uom_name = $uoms[$q->uom_id]->label ?? null;

                    // $q->po_no = $po_order->po_no ?? null;
                    // $q->order_code = $po_order->order_code ?? null;
                    // $q->stl_no = $po_order->stl_no ?? null;
                    // $q->stl_description = $po_order->stl_description ?? null;
                    // $q->clr_name = $po_order->clr_name ?? null;
                    // $q->po_qty = $po_order->po_qty ?? null;
                    // $q->cnt_name = $po_order->cnt_name ?? null;
                    $q->cnt_name = $countries[$q->po_delivery_country]->label ?? null;

                    return $q;
                });
                // foreach ($data['child_data'] as $child) {
                //     $po_order = $data['po_order']->where('po_id', $child->po_id)->first();
                //     if ($po_order) {
                //         $po_order->check = true;
                //     }
                // }
            }

            $data['child_general_data'] = DB::table('mbm_production.pr_challan_child_general as a')
                ->leftJoin('mr_cat_item as b', 'a.mr_cat_item_id', 'b.id')
                ->leftJoin('mr_purchase_order as po', 'a.po_id', 'po.po_id')
                ->leftJoin('mr_country as c', 'po.po_delivery_country', 'c.cnt_id')
                ->leftJoin('mr_order_entry as o', 'a.order_id', 'o.order_id')
                ->leftJoin('mr_buyer as byr', 'o.mr_buyer_b_id', 'byr.b_id')
                ->where('a.pr_challan_master_id', $id)
                ->select('a.*', 'b.item_name','byr.b_name','c.cnt_name','o.unit_id')
                ->get();

            // $orderBomCostingBooking = DB::table('mr_order_bom_costing_booking as bm')
            // ->join('mr_article as a','bm.mr_article_id','a.id')
            // ->join('mr_cat_item as i','bm.mr_cat_item_id','i.id')
            // ->join('mr_material_sub_cat as c','i.mr_material_sub_cat_id','c.id')
            // ->whereIn('bm.order_id',collect($data['child_general_data'])->pluck('order_id')->all())
            // ->whereIn('c.id',[260,298])
            // ->
            // ->get();

            collect($data['child_general_data'])->map(function ($q, $k) use ($uoms) {
                $q->shift_uom_name = $uoms[$q->shift_uom_id]->label ?? null;
                $q->carton_uom_name = $uoms[$q->uom_id]->lavel ?? null;

                return $q;
            });

            $data['value'] = $data;
            $data['type'] = 'success';

            return response()->json($data);
        } catch (\Exception $e) {
            // dd($e->getMessage());
            $data['value'] = [];
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();

            return response()->json($data, 400);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        try {
            $data['challan_id'] = $id;
            // $data['country'] = country_4_select();
            // $data['ship_mode'] = shipping_mode_4_select();
            // $data['uom'] = uom_4_select();

            $data['master_data'] = DB::table('mbm_production.pr_challan_master as a')->leftJoin('tracking_booking as b', 'a.tracking_booking_id', 'b.id')->where('a.id', $id)->select('a.*', 'b.vehicle_sl')->first();
            //dd($id, $data['master_data']);
            $challanType = $data['master_data']->challan_type;
            $data['master_data']->hr_unit_short_name = unit_4_select()[$data['master_data']->unit_id]['label'] ?? null;
            $data['master_data']->b_name = buyer_4_select()[$data['master_data']->mr_buyer_b_id]->label ?? null;

            $po_orders = $this->_getPoOrder($data['master_data']->unit_id, $data['master_data']->mr_buyer_b_id)['value'] ?? null;
            $data['child_data'] = DB::table('mbm_production.pr_challan_child as a')
            ->leftJoin('mbmcomm.export_child_po_info as epo', 'a.export_child_id', 'epo.id')
            ->leftJoin('mbmcomm.export_master as em', 'a.export_master_id', 'em.id')
            ->where('pr_challan_master_id', $id)
            ->selectRaw("a.*,epo.inv_qty")
            ->get();
            if ($data['child_data']->count() != 0) {
                collect($data['child_data'])->map(function ($q, $k) use ($data, $po_orders) {
                    $po_order = $po_orders->where('po_id', $q->po_id)->first();
                    $q->po_no = $po_order->po_no ?? null;
                    $q->order_code = $po_order->order_code ?? null;
                    $q->stl_no = $po_order->stl_no ?? null;
                    $q->stl_description = $po_order->stl_description ?? null;
                    $q->clr_name = $po_order->clr_name ?? null;
                    $q->po_qty = $po_order->po_qty ?? null;
                    $q->cnt_name = $po_order->cnt_name ?? null;
                    return $q;
                });
                foreach ($data['child_data'] as $child) {
                    $po_order = $po_orders->where('po_id', $child->po_id)->first();
                    if ($po_order) {
                        $po_order->check = true;
                    }
                }
            }
            if ($challanType) {
                $data['child_general_data'] = DB::table('mbm_production.pr_challan_child_general')->where('pr_challan_master_id', $id)->get();
            }
            // $data['child_general_data'] = DB::table('mbm_production.pr_challan_child_general')->where('pr_challan_master_id', $id)->get();
            // dd($this->getCatItem()['value']);
            $data['cat_item'] = $this->getCatItem()['value']->map(function($item) {
                $x = new \stdClass();
                $x->item_name = $item->item_name;
                $x->id = $item->id;
                return $x;
            }) ?? null;

            // $data['value'] = $data;
            $data['type'] = 'success';

            return response()->json(['value' => $data, 'type' => 'success']);
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            dd($e->getMessage());

            return response()->json($data, 400);
        }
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
        DB::beginTransaction();
        try {
            $exportInvoices = collect($request->order)->pluck('invoice')->unique()->all();
            $totalHubInvoice = ExportMaster::whereIn('invoice_no',$exportInvoices)->where('is_hub',1)->whereNull('hub_ex_factory_date')->count();
            if($totalHubInvoice > 0)
            {
                ExportMaster::whereIn('invoice_no',$exportInvoices)->where('is_hub',1)->whereNull('hub_ex_factory_date')->update([
                    'hub_ex_factory_date' => $request->challan_date
                ]);
            }

            DB::table('mbm_production.pr_challan_master')->where('id', $id)->update([
                'ship_mode_id' => $request->ship_mode,
                // 'challan_type' => $request->challan_type,
                'licence_no' => $request->licence_no,
                'lock_no' => $request->lock_no,
                'transport_name' => $request->transport_name,
                'driver_name' => $request->driver_name,
                'contact' => $request->contact,
                'destination' => $request->destination,
                'vehicle_no' => $request->vehicle_no,
                'to_address' => $request->to_address,
                'created_by' => auth()->user()->id,
                'transport_in_date' => $request->transport_in_date ?? null,
                'is_hub' => $totalHubInvoice > 0 ? 1 : 0,
            ]);
            if (isset($request->tracking_booking_id)) {
                DB::table('tracking_booking')->where('id', $request->tracking_booking_id)->update(['vehicle_no' => $request->vehicle_no, 'truck_load_date' => $request->challan_date]);
            }

            if ($request->challan_type == 0) {

                // update challan child
                $previous_challan_info = DB::table('mbm_production.pr_challan_child')->where('pr_challan_master_id', $id)->get();
                $previous_challan_info_ids = $previous_challan_info->pluck('id')->toArray();
                $existing_ids = [];
                if(collect($request->order)->whereNull('shift_qty')->count() > 0)
                {
                    $data['type'] = 'error';
                    $data['message'] = 'Please enter ship qty';
                    return $data;
                }

                foreach ($request->order as $challan_info) {
                    $exist_id = $challan_info['id'] ?? null;
                    if ($exist_id) {
                        $existing_ids[] = $exist_id;
                    }
                    DB::table('mbm_production.pr_challan_child')
                        ->updateOrInsert(
                            ['id' => $challan_info['id'] ?? null],
                            [
                                'pr_challan_master_id' => $id,
                                'po_id' => $challan_info['po_id'],
                                'shift_qty' => $challan_info['shift_qty'] ?? null,
                                'shift_uom_id' => $challan_info['shift_uom_id'] ?? null,
                                'carton_qty' => $challan_info['carton_qty'] ?? null,
                                'uom_id' => $challan_info['uom_id'] ?? null,
                                'invoice' => $challan_info['invoice'] ?? null,
                                'remarks' => $challan_info['remarks'] ?? null,
                                'po_delivery_country' => $challan_info['po_delivery_country'] ?? null,
                            ]
                        );
                }
                $removed_ids = array_diff($previous_challan_info_ids, $existing_ids);
                DB::table('mbm_production.pr_challan_child')->whereIn('id', $removed_ids)->delete();
            } else {
                // update challan child general
                $previous_challan_general_info = DB::table('mbm_production.pr_challan_child_general')->where('pr_challan_master_id', $id)->get();
                $previous_challan_general_info_ids = $previous_challan_general_info->pluck('id')->toArray();
                $existing_ids = [];

                foreach ($request->order as $challan_info) {

                    if (isset($challan_info['id'])) {
                        $existing_ids[] = $challan_info['id'];
                    }
                    DB::table('mbm_production.pr_challan_child_general')
                        ->updateOrInsert(
                            ['pr_challan_master_id' => $id, 'id' => $challan_info['id']],
                            [
                                'mr_cat_item_id' => $challan_info['item'] ?? null,
                                'po_no' => $challan_info['po_no'] ?? null,
                                'order_code' => $challan_info['order_code'] ?? null,
                                'stl_no' => $challan_info['stl_no'] ?? null,
                                'stl_description' => $challan_info['stl_description'] ?? null,
                                'clr_name' => $challan_info['clr_name'] ?? null,
                                'po_qty' => $challan_info['po_qty'] ?? null,
                                'shift_qty' => $challan_info['shift_qty'] ?? null,
                                'shift_uom_id' => $challan_info['shift_uom_id'] ?? null,
                                'carton_qty' => $challan_info['carton_qty'] ?? null,
                                'uom_id' => $challan_info['uom'] ?? null,
                                'invoice' => $challan_info['invoice'] ?? null,
                                'remarks' => $challan_info['rmks'] ?? null,
                            ]
                        );
                }

                $removed_ids = array_diff($previous_challan_general_info_ids, $existing_ids);
                DB::table('mbm_production.pr_challan_child_general')->whereIn('id', $removed_ids)->delete();
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Challan Has Been Updated Successfully';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $tracking_booking_id = DB::table('mbm_production.pr_challan_master')->where('id', $id)->first()->tracking_booking_id ?? null;
            if (isset($tracking_booking_id)) {
                DB::table('tracking_booking')->where('id', $tracking_booking_id)->update(['vehicle_no' => null, 'truck_load_date' => null]);
            }
            DB::table('mbm_production.pr_challan_master')->where('id', $id)->delete();
            DB::table('mbm_production.pr_challan_child')->where('pr_challan_master_id', $id)->delete();
            DB::table('mbm_production.pr_challan_child_general')->where('pr_challan_master_id', $id)->delete();

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Challan Deleted Successfully';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function getPoOrder($unit_id, $buyer_id)
    {

        try {
            $query = DB::table('mr_purchase_order as a')
                ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', 'b.order_id')
                ->leftJoin('mr_style as c', 'b.mr_style_stl_id', 'c.stl_id')
                ->leftJoin('mr_material_color as d', 'a.clr_id', 'd.clr_id')
                ->leftJoin('mr_country as e', 'a.po_delivery_country', 'e.cnt_id')
                ->leftJoin('hr_unit as u', 'b.prod_unit', 'u.hr_unit_id')
                ->join('mbmcomm.export_child_po_info as epo', 'a.po_id', 'epo.mr_purchase_order_id')
                ->join('mbmcomm.export_master as em', 'epo.export_master_id', 'em.id')
                // ->where('a.sent_commercial', 1)
                // ->where('b.prod_unit', $unit_id)
                // ->where(function($c)use($unit_id){
                //     $c->where('b.prod_unit', $unit_id)
                //     ->orWhere('b.prod_unit', 16);
                // })
                ->where("b.mr_buyer_b_id",'<>',186);
                // ->where('b.mr_buyer_b_id', $buyer_id);

            if (request()->has('po_no')) {
                $query->where('a.po_no','LIKE', "%".request()->po_no."%");
            } else {
                $query->limit(15);
            }

            $data['value'] = $query->select(
                    'a.*',
                    'b.order_code',
                    'c.stl_no',
                    'c.stl_description',
                    'd.clr_name',
                    'b.prod_unit as unit_id',
                    'b.mr_buyer_b_id','em.invoice_no as invoice','epo.inv_qty','em.id as export_master_id','epo.id as export_child_id',
                    'e.cnt_name','u.hr_unit_short_name as prod_unit'
                )->get();

            // $exp_data = DB::table('mbmcomm.export_child_po_info as a')
            //     ->join('mbmcomm.export_master as b', 'a.export_master_id', 'b.id')
            //     ->leftJoin('mr_country as c', 'b.country_id', 'c.cnt_id')
            //     ->whereIn('a.mr_purchase_order_id', $data['value']->pluck('po_id')->unique())
            //     ->select('a.mr_purchase_order_id', 'c.cnt_name')
            //     ->get();

            // collect($data['value'])->map(function ($q) use ($exp_data) {
            //     $q->cnt_name = $exp_data->where('mr_purchase_order_id', $q->po_id)->last()->cnt_name ?? null;
            //     return $q;
            // });
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = $e->getMessage();
            $data['type'] = 'error';
            return $data;
        }
    }

    private function _getPoOrder($unit_id, $buyer_id)
    {
        try {
            $query = DB::table('mr_purchase_order as a')
                ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', 'b.order_id')
                ->leftJoin('mr_style as c', 'b.mr_style_stl_id', 'c.stl_id')
                ->leftJoin('mr_material_color as d', 'a.clr_id', 'd.clr_id')
                ->leftJoin('mr_country as e', 'a.po_delivery_country', 'e.cnt_id')
                // ->where('a.sent_commercial', 1)
                ->where('b.prod_unit', $unit_id)
                ->where('b.mr_buyer_b_id', $buyer_id);

            $data['value'] = $query->select(
                    'a.*',
                    'b.order_code',
                    'c.stl_no',
                    'c.stl_description',
                    'd.clr_name',
                    'b.prod_unit as unit_id',
                    'b.mr_buyer_b_id',
                    'e.cnt_name'
                )->get();

            $data['type'] = 'success';

            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    public function getCatItem()
    {
        try {
            $data['value'] = DB::table('mr_cat_item')->get();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    public function getTransport($unit_id, $date)
    {
        try {
            $data['value'] = DB::table('tracking_booking')->where('truck_load_date', null)->where('export_unit_id', $unit_id)->where('booking_date', $date)->groupBy('transport_name')->get();
            $data['type'] = 'success';

            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';

            return $data;
        }
    }

    public function getTransportSl($unit_id, $date, $transport_name)
    {
        try {
            $data['value'] = DB::table('tracking_booking')->where('truck_load_date', null)->where('export_unit_id', $unit_id)->where('booking_date', $date)->where('transport_name', $transport_name)->get();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    public function truckReceiveList()
    {
        //return "hi";

        $pr_challan_master = DB::table('mbm_production.pr_challan_master as a')
            ->leftJoin('tracking_booking as b', 'a.tracking_booking_id', 'b.id')
            ->select('a.*', 'b.*', 'a.id as aid')
            ->whereNotNull('a.tracking_booking_id')
            ->orderBy('a.id', 'DESC')
            ->get();

        $unit = unit_by_id();
        $buyer = buyer_by_id();
        $ship_mode = DB::table('mbmcomm.setup_shipping_mode')->get();

        collect($pr_challan_master)->map(function ($q, $k) use ($unit, $buyer, $ship_mode) {
            $q->hr_unit_short_name = $unit[$q->unit_id]['hr_unit_short_name'] ?? null;
            $q->b_name = $buyer[$q->mr_buyer_b_id]->b_name ?? null;
            $q->shipping_mode_name = $ship_mode->where('id', $q->ship_mode_id)->first()->shipping_mode_name ?? null;
            $q->challan_type_name = null;
            if ($q->challan_type == "0") {
                $q->challan_type_name = 'Export';
            } elseif ($q->challan_type == "1") {
                $q->challan_type_name = 'General';
            }
            return $q;
        });

        $data = $pr_challan_master;
        return view('production.challan.truck_recieve_list', compact('data'));
    }

    public function truckReceiveApporve(Request $request)
    {
        $input = $request->all();
        $data['status'] = false;

        DB::beginTransaction();
        try {
            $trackingBooking = TrackingBooking::findOrFail($request->id);
            $trackingBooking->truck_unload_date = date('Y-m-d');
            $trackingBooking->updated_by = auth()->user()->id;
            $trackingBooking->updated_at = date('Y-m-d H:i:s');
            $trackingBooking->save();

            $data['status'] = true;
            $data['message'] = 'Unloading data Successfully Updated!';
            $data["value"] = $trackingBooking;
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function report(Request $request)
    {
        $data['buyer'] = DB::table('mr_buyer')->select('b_id','b_name','b_shortname')->get()->keyBy('b_id')->toArray();
        $data['unit'] =Unit::orderBy('hr_unit_name','DESC')->get()->keyBy('hr_unit_id')->toArray();
        $data['user'] = auth()->user()->name;
        return view('production.challan.report', compact('data'));
    }

    public function get_challan_data(Request $request)
    {
        try {
            $input = json_decode($request->fields);
            // dd($input);
            $queryMaster = DB::table('mbm_production.pr_challan_master as a')
                ->leftJoin('mr_buyer as b', 'a.mr_buyer_b_id', 'b.b_id')
                ->leftJoin('mbmcomm.setup_shipping_mode as c', 'a.ship_mode_id', 'c.id')
                ->when($input->from_date != '' && $input->to_date != '', function ($q) use ($input) {
                    $q->whereBetween('a.challan_date', [$input->from_date, $input->to_date]);
                })
                ->when(trim($input->challan_no) != "", function ($q) use ($input) {
                    $q->where('a.challan_no', 'like', '%' . trim($input->challan_no) . '%');
                })
                ->when(trim($input->vehicle_no) != "", function ($q) use ($input) {
                    $q->where('a.vehicle_no', 'like', '%' . trim($input->vehicle_no) . '%');
                })
                ->when(trim($input->lock_no) != "", function ($q) use ($input) {
                    $q->where('a.lock_no', 'like', '%' . trim($input->lock_no) . '%');
                })
                ->when(!empty($input->buyer_id), function ($q) use ($input) {
                    $q->whereIn('a.mr_buyer_b_id',  $input->buyer_id);
                })
                ->when(!empty($input->unit_id), function ($q) use ($input) {
                    if(in_array($input->challan_type,[2,4,5]) && $input->send_receive == 2)
                    {
                        $q->whereIn('a.to_unit_id',  $input->unit_id)->where('receive_status',1);
                    }else{
                        $q->whereIn('a.unit_id',  $input->unit_id);
                    }
                })
                ->where('a.challan_type',  $input->challan_type);
            if($input->challan_type == 0 && !empty($input->order_id)) {
                $queryMaster->leftJoin('mbm_production.pr_challan_child as pcc', 'a.id', 'pcc.pr_challan_master_id')
                    ->leftJoin('mr_purchase_order as po', 'pcc.po_id', 'po.po_id')
                    ->where('po.mr_order_entry_order_id',  $input->order_id)
                    ->groupBy('a.id');
            }

            $challan_master = $queryMaster->select('a.*', 'b.b_shortname', 'c.shipping_mode_name')
                ->orderBy('a.challan_date','asc')
                ->get();
            // dd($challan_master);
            $challan_master_ids = $challan_master->pluck('id')->all();
            if(!in_array($input->challan_type,[1,2,4,5]))
            {
                $challan_child = DB::table('mbm_production.pr_challan_child as a')
                    ->leftJoin('mr_purchase_order as b', 'a.po_id', 'b.po_id')
                    ->leftJoin('mr_order_entry as c', 'b.mr_order_entry_order_id', 'c.order_id')
                    ->leftJoin('mr_style as d', 'c.mr_style_stl_id', 'd.stl_id')
                    ->leftJoin('mr_material_color as e', 'b.clr_id', 'e.clr_id')
                    ->leftJoin('mr_country as f', 'b.po_delivery_country', 'f.cnt_id')
                    ->whereIn('a.pr_challan_master_id', $challan_master_ids)
                    ->when(!empty($input->order_id), function ($q) use ($input) {
                        $q->where('c.order_id',  $input->order_id);
                    })
                    ->select(
                        'a.*',
                        'b.po_no',
                        'b.po_qty',
                        'b.country_fob',
                        'c.order_code',
                        'd.stl_no',
                        'd.stl_description',
                        'e.clr_name',
                        'f.cnt_name'
                    )
                    ->get()->groupBy('pr_challan_master_id');

            }else{
                $challan_child = DB::table('mbm_production.pr_challan_child_general as a')
                ->leftJoin('mr_order_entry as o','a.order_id','o.order_id')
                ->whereIn('a.pr_challan_master_id', $challan_master_ids)
                ->select('a.*','o.mr_buyer_b_id as b_id', DB::raw('@cnt_name := null AS cnt_name'), DB::raw('@country_fob := null AS country_fob'))
                ->get()->groupBy('pr_challan_master_id');
            }


            $unit = Unit::orderBy('hr_unit_name','DESC')->get()->keyBy('hr_unit_id')->toArray();
            collect($challan_master)->map(function ($q, $k) use ($challan_child, $unit) {
                $q->unit_name = $unit[$q->unit_id]['hr_unit_short_name'] ?? null;
                $q->challan_date = date("d-M-y", strtotime($q->challan_date)) ?? null;
                $q->transport_in_date = date("d-M-y", strtotime($q->transport_in_date)) ?? null;
                $q->child_data = collect($challan_child[$q->id] ?? [])->values();
                $q->no_of_data = $q->child_data->count();
                $q->total_shipped = collect($q->child_data)->sum('shift_qty');
                $q->total_received = collect($q->child_data)->sum('received_qty');
                $q->total_reject = collect($q->child_data)->sum('reject_qty');
                return $q;
            });

            $data['status'] = true;
            $data['message'] = 'success';
            $data["value"] = $challan_master;
        } catch (\Throwable $th) {
            $data['status'] = False;
            $data['message'] = $th->getMessage();
            $data["value"] = [];
        }
        return response()->json($data);
    }

    public function wash_trasnsfer_po_list(int $unit_id,Request $request)
    {
        $data = [];
        $po_wash = [];
        $purchase_orders = [];
        $po_no = isset($request->po_no) ? $request->po_no : null;
        $stl_no = isset($request->stl_no) ? $request->stl_no : null;
        $clr_name = isset($request->clr_name) ? $request->clr_name : null;
        $challan_type = isset($request->challan_type) ? $request->challan_type : null;
        $units = Unit::where('hr_unit_id','<>',5)->pluck('hr_unit_short_name','hr_unit_id');
        if(!empty($po_no) || !empty($stl_no) || !empty($clr_name)){
            // DB::enableQueryLog();
            $purchase_orders = DB::table('mr_purchase_order as po')
                                    ->leftJoin('mr_material_color as mmc', 'po.clr_id', '=', 'mmc.clr_id')
                                    ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
                                    ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                                    ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
                                    ->when($stl_no,function($q) use ($stl_no){
                                        $q->where('s.stl_no','like',"%{$stl_no}%");
                                    })
                                    ->when($clr_name,function($q) use ($clr_name){
                                        $q->where(function($c) use ($clr_name){
                                            $c->where('mmc.clr_name','like',"%{$clr_name}%")
                                            ->orWhere('mmc.clr_code','like',"%{$clr_name}%")
                                            ->orWhere('mmc.clr_addt_name','like',"%{$clr_name}%");
                                        });
                                    })
                                    ->when($po_no,function($q) use ($po_no){
                                        $q->where('po.po_no','like',"%{$po_no}%");
                                    });

            if ($challan_type == 3 || $challan_type == 4) { // 3 => Wash, 4 => Re Wash
                $purchase_orders = $purchase_orders->where("po.closing_date", NULL)->orWhere("po.closing_date", ">=", $request->challan_date);
            }

            $purchase_orders = $purchase_orders->select('po.po_id','po.po_no','po.po_qty','o.order_code','s.stl_no',
                                                        'po_delivery_country as country_id','b.b_id','b.b_name','po.po_ex_fty','o.order_id','s.stl_id',
                                                        'po.clr_id','po.po_delivery_country as cnt_id','o.unit_id')
                                                        ->get()->keyBy('po_id');

            // dd(DB::getQueryLog());
        }
        $po_rewash = [];
        if($challan_type == 2)
        {
            $po_gsl_challan = [];
            if(in_array($unit_id,[8,17]))
            {
                $query = DB::table('daily_productions as dp')
                            ->where([['dp.prod_unit_id',$unit_id],['dp.mr_operation_type_id', 9],['dp.status', 'In'],['dp.prod_qty','>',0]])
                            // ->where([['dp.mr_operation_type_id', 2],['dp.status', 'Out'],['dp.prod_qty','>',0]])
                            ->whereIn('dp.po_id',collect($purchase_orders)->pluck('po_id')->unique()->all())
                            ->selectRaw("dp.po_id,dp.pt_daily_line_target_id,dp.hr_unit_id,dp.prod_unit_id,(SUM(prod_qty) - IFNULL(SUM(rewash_qty),0)) as prod_qty,
                            dp.order_id,dp.stl_id,dp.clr_id")
                            ->groupBy('dp.po_id');
                $po_data = $query->get();

                if(!$po_data->isEmpty())
                {
                    $po_wash = DB::table('daily_productions')
                                    ->where([['prod_unit_id',$unit_id],['mr_operation_type_id', 9],['status', 'Out'],['prod_qty','>',0]])
                                    ->whereIn('po_id',collect($po_data)->pluck('po_id')->unique()->all())
                                    ->selectRaw("po_id,(SUM(prod_qty) - IFNULL(SUM(rewash_qty),0)) as prod_qty")
                                    ->groupBy('po_id')
                                    ->get()
                                    ->keyBy('po_id');

                    // $po_rewash = DB::table('daily_productions')
                    //                 ->where([['prod_unit_id',$unit_id],['mr_operation_type_id', 9],['status', 'Out'],['rewash_qty','>',0]])
                    //                 ->whereIn('po_id',collect($po_data)->pluck('po_id')->unique()->all())
                    //                 ->selectRaw("po_id,SUM(rewash_qty) as rewash_qty")
                    //                 ->groupBy('po_id')
                    //                 ->get()
                    //                 ->keyBy('po_id');

                }
            } else {

                $query = DB::table('daily_productions as dp')
                            ->where([['dp.prod_unit_id',$unit_id],['dp.mr_operation_type_id', ($unit_id == 1 ? 1 : 2)],['dp.status', 'Out'],['dp.prod_qty','>',0]])
                            // ->where([['dp.prod_unit_id',$unit_id],['dp.mr_operation_type_id', 1],['dp.status', 'Out'],['dp.prod_qty','>',0]])
                            ->whereIn('dp.po_id',collect($purchase_orders)->pluck('po_id')->unique()->all())
                            ->selectRaw("dp.po_id,dp.pt_daily_line_target_id,dp.hr_unit_id,dp.prod_unit_id,SUM(dp.prod_qty) as prod_qty,
                            dp.order_id,dp.stl_id,dp.clr_id,dp.mr_operation_type_id")
                            ->groupBy('dp.po_id');

                $po_data = $query->get();

                if(!$po_data->isEmpty())
                {
                    $po_wash = DB::table('daily_productions')
                                    ->where([['prod_unit_id',$unit_id],['mr_operation_type_id', 9],['status', 'In'],['prod_qty','>',0]])
                                    ->whereIn('po_id',collect($po_data)->pluck('po_id')->unique()->all())
                                    ->selectRaw("po_id,(SUM(prod_qty) - IFNULL(SUM(rewash_qty),0)) as prod_qty")
                                    ->groupBy('po_id')
                                    ->get()->keyBy('po_id');
                    $po_gsl_challan = DB::table('mbm_production.pr_challan_child_general as c')
                    ->join('mbm_production.pr_challan_master as m','c.pr_challan_master_id','m.id')
                     ->whereIn('c.po_id',collect($po_data)->pluck('po_id')->unique()->all())
                    ->where('m.challan_type',5)
                    ->where('m.unit_id',$unit_id)
                    ->selectRaw("c.po_id,SUM(shift_qty) as shift_qty")
                    ->groupBy('c.po_id')
                    ->get()
                    ->keyBy('po_id');

                    // $po_rewash = DB::table('daily_productions')
                    //                 ->where([['prod_unit_id',$unit_id],['mr_operation_type_id', 9],['status', 'In'],['rewash_qty','>',0]])
                    //                 ->whereIn('po_id',collect($po_data)->pluck('po_id')->unique()->all())
                    //                 ->selectRaw("po_id,SUM(rewash_qty) as rewash_qty")
                    //                 ->groupBy('po_id')
                    //                 ->get()->keyBy('po_id');
                }
            }

            $countries = DB::table('mr_country')->whereIn('cnt_id',collect($purchase_orders)->pluck('country_id')->unique()->all())->pluck('cnt_name','cnt_id');
            $colors = DB::table('mr_material_color')->whereIn('clr_id',collect($po_data)->pluck('clr_id')->unique()->all())
            ->select('clr_name','clr_id','clr_code','clr_addt_name')->get()
            ->keyBy('clr_id');

            $data = collect($po_data)->map(function($q) use ($po_wash,$countries,$colors,$purchase_orders,$units,$po_rewash,$po_gsl_challan){
                $cnt_id = isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->country_id : '';
                $clr = isset($colors[$q->clr_id]) ? $colors[$q->clr_id]->clr_name.($colors[$q->clr_id]->clr_code ? ' | '.$colors[$q->clr_id]->clr_code : '').($colors[$q->clr_id]->clr_addt_name ? ' | '.$colors[$q->clr_id]->clr_addt_name : '') : '';
                $washQty = isset($po_wash[$q->po_id]) ? $po_wash[$q->po_id]->prod_qty : 0;

                if(count($po_gsl_challan) > 0)
                {
                    $washQty -= $po_gsl_challan[$q->po_id]->shift_qty ?? 0;
                }

                return [
                    'po_id' => $q->po_id,
                    'order_id' => $q->order_id,
                    'stl_id' => $q->stl_id,
                    'clr_id' => $q->clr_id,
                    'cnt_id' => $cnt_id,
                    'hr_unit_id' => $q->hr_unit_id,
                    'prod_unit' => $units[$q->prod_unit_id] ?? null,
                    'pt_daily_line_target_id' => $q->pt_daily_line_target_id,
                    'b_id' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->b_id : '',
                    'po_no' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->po_no : '',
                    'order_code' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->order_code : '',
                    'stl_no' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->stl_no : '',
                    'b_name' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->b_name : '',
                    'po_ex_fty' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->po_ex_fty : '',
                    'cnt_name' => isset($countries[$cnt_id]) && $cnt_id ? $countries[$cnt_id] : '',
                    'clr_name' => $clr,
                    'color' => isset($colors[$q->clr_id]) ? $colors[$q->clr_id]->clr_name : '',
                    'po_qty' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->po_qty : 0,
                    'wash_qty' => $q->prod_qty - $washQty,
                    'transfer_qty' => $q->prod_qty - $washQty,
                    'sewing_out_qty' => $q->prod_qty,
                    // 'wash_in_qty' => isset($po_wash_in[$q->po_id]) ? $po_wash_in[$q->po_id]->prod_qty : 0,
                    'reject_qty' => '',
                    'remarks' => ''
                ];
            })->where('wash_qty','>',0)->values();
            // if(!in_array($unit_id,[8,17]))
            // {
            //     $data = $data->where('wash_qty','>',0)->values();
            // }
        }elseif ($challan_type == 4) {
            if(in_array($unit_id,[8,17]))
            {
                $query = DB::table('daily_productions as dp')
                ->where([['dp.prod_unit_id',$unit_id],['dp.mr_operation_type_id', 9],['dp.status', 'In'],['dp.rewash_qty','>',0]])
                ->whereIn('dp.po_id',collect($purchase_orders)->pluck('po_id')->unique()->all())
                ->selectRaw("dp.po_id,dp.pt_daily_line_target_id,dp.hr_unit_id,dp.prod_unit_id,SUM(dp.rewash_qty) as prod_qty,
                dp.order_id,dp.stl_id,dp.clr_id")
                ->groupBy('dp.po_id');
                $po_data = $query->get();
                if(!$po_data->isEmpty())
                {
                    $po_wash = DB::table('daily_productions')
                        ->where([['prod_unit_id',$unit_id],['mr_operation_type_id', 9],['status', 'Out'],['rewash_qty','>',0]])
                        ->whereIn('po_id',collect($po_data)->pluck('po_id')->unique()->all())
                        ->selectRaw("po_id,SUM(rewash_qty) as prod_qty")
                        ->groupBy('po_id')
                        ->get()
                        ->keyBy('po_id');

                }
            }else{
                $query = DB::table('daily_productions as dp')
                // ->where([['dp.prod_unit_id',$unit_id],['dp.mr_operation_type_id', 2],['dp.status', 'Out'],['dp.prod_qty','>',0]])
                ->where([['dp.prod_unit_id',$unit_id],['dp.mr_operation_type_id', 9],['dp.status', 'Out'],['dp.prod_qty','>',0]])
                ->whereIn('dp.po_id',collect($purchase_orders)->pluck('po_id')->unique()->all())
                ->selectRaw("dp.po_id,dp.pt_daily_line_target_id,dp.hr_unit_id,dp.prod_unit_id,(SUM(prod_qty) - IFNULL(SUM(rewash_qty),0)) as prod_qty,
                dp.order_id,dp.stl_id,dp.clr_id")
                ->groupBy('dp.po_id');
                $po_data = $query->get();
                if(!$po_data->isEmpty())
                {
                    $po_wash = DB::table('daily_productions')
                        ->where([['prod_unit_id',$unit_id],['mr_operation_type_id', 9],['status', 'In'],['prod_qty','>',0]])
                        ->whereIn('po_id',collect($po_data)->pluck('po_id')->unique()->all())
                        ->selectRaw("po_id,IFNULL(SUM(rewash_qty),0) as prod_qty")
                        ->groupBy('po_id')
                        ->get()->keyBy('po_id');

                    // $po_wash = [];

                }

            }
            $countries = DB::table('mr_country')->whereIn('cnt_id',collect($purchase_orders)->pluck('country_id')->unique()->all())->pluck('cnt_name','cnt_id');
            $colors = DB::table('mr_material_color')->whereIn('clr_id',collect($po_data)->pluck('clr_id')->unique()->all())
            ->select('clr_name','clr_id','clr_code','clr_addt_name')->get()
            ->keyBy('clr_id');

            $data = collect($po_data)->map(function($q) use ($countries,$colors,$purchase_orders,$units,$po_wash){
                $cnt_id = isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->country_id : '';
                $clr = isset($colors[$q->clr_id]) ? $colors[$q->clr_id]->clr_name.($colors[$q->clr_id]->clr_code ? ' | '.$colors[$q->clr_id]->clr_code : '').($colors[$q->clr_id]->clr_addt_name ? ' | '.$colors[$q->clr_id]->clr_addt_name : '') : '';
                // dd($q->prod_qty,$po_wash[$q->po_id]->prod_qty);
                return [
                    'po_id' => $q->po_id,
                    'order_id' => $q->order_id,
                    'stl_id' => $q->stl_id,
                    'clr_id' => $q->clr_id,
                    'cnt_id' => $cnt_id,
                    'hr_unit_id' => $q->hr_unit_id,
                    'prod_unit' => $units[$q->prod_unit_id] ?? null,
                    'pt_daily_line_target_id' => $q->pt_daily_line_target_id,
                    'b_id' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->b_id : '',
                    'po_no' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->po_no : '',
                    'order_code' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->order_code : '',
                    'stl_no' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->stl_no : '',
                    'b_name' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->b_name : '',
                    'po_ex_fty' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->po_ex_fty : '',
                    'cnt_name' => isset($countries[$cnt_id]) && $cnt_id ? $countries[$cnt_id] : '',
                    'clr_name' => $clr,
                    'color' => isset($colors[$q->clr_id]) ? $colors[$q->clr_id]->clr_name : '',
                    'po_qty' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->po_qty : 0,
                    'wash_qty' => $q->prod_qty - (isset($po_wash[$q->po_id]) ? $po_wash[$q->po_id]->prod_qty : 0),
                    'transfer_qty' => $q->prod_qty - (isset($po_wash[$q->po_id]) ? $po_wash[$q->po_id]->prod_qty : 0),
                    'qty' => $q->prod_qty,
                    // 'wash_in_qty' => isset($po_wash_in[$q->po_id]) ? $po_wash_in[$q->po_id]->prod_qty : 0,
                    'reject_qty' => '',
                    'remarks' => ''
                ];
            })->where('wash_qty','>',0)->values();
        }else{
            if(in_array($unit_id,[8,17]))
            {
                $query = DB::table('daily_productions as dp')
                ->where([['dp.prod_unit_id',$unit_id],['dp.mr_operation_type_id', 9],['dp.status', 'In'],['dp.prod_qty','>',0]])
                // ->where([['dp.mr_operation_type_id', 2],['dp.status', 'Out'],['dp.prod_qty','>',0]])
                ->whereIn('dp.po_id',collect($purchase_orders)->pluck('po_id')->unique()->all())
                ->selectRaw("dp.po_id,dp.pt_daily_line_target_id,dp.hr_unit_id,dp.prod_unit_id,SUM(dp.prod_qty) as prod_qty,SUM(dp.rewash_qty) as rewash_qty,
                dp.order_id,dp.stl_id,dp.clr_id")
                ->groupBy('dp.po_id');
                $po_data = $query->get();

                if(!$po_data->isEmpty())
                {
                    $po_wash = DB::table('daily_productions')
                                    ->where([['prod_unit_id',$unit_id],['mr_operation_type_id', 9],['status', 'Out'],['prod_qty','>',0]])
                                    ->whereIn('po_id',collect($po_data)->pluck('po_id')->unique()->all())
                                    ->selectRaw("po_id,SUM(prod_qty) as prod_qty")
                                    ->groupBy('po_id')
                                    ->get()
                                    ->keyBy('po_id');

                    $po_rewash = DB::table('daily_productions')
                                    ->where([['prod_unit_id',$unit_id],['mr_operation_type_id', 9],['status', 'Out'],['rewash_qty','>',0]])
                                    ->whereIn('po_id',collect($po_data)->pluck('po_id')->unique()->all())
                                    ->selectRaw("po_id,SUM(rewash_qty) as rewash_qty")
                                    ->groupBy('po_id')
                                    ->get()
                                    ->keyBy('po_id');

                }
                $countries = DB::table('mr_country')->whereIn('cnt_id',collect($purchase_orders)->pluck('country_id')->unique()->all())->pluck('cnt_name','cnt_id');
                $colors = DB::table('mr_material_color')->whereIn('clr_id',collect($po_data)->pluck('clr_id')->unique()->all())
                ->select('clr_name','clr_id','clr_code','clr_addt_name')->get()
                ->keyBy('clr_id');

                $data = collect($po_data)->map(function($q) use ($po_wash,$countries,$colors,$purchase_orders,$units,$po_rewash){
                    $cnt_id = isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->country_id : '';
                    $clr = isset($colors[$q->clr_id]) ? $colors[$q->clr_id]->clr_name.($colors[$q->clr_id]->clr_code ? ' | '.$colors[$q->clr_id]->clr_code : '').($colors[$q->clr_id]->clr_addt_name ? ' | '.$colors[$q->clr_id]->clr_addt_name : '') : '';
                    $washQty = (isset($po_wash[$q->po_id]) ? $po_wash[$q->po_id]->prod_qty : 0) - (isset($po_rewash[$q->po_id]) ? $po_rewash[$q->po_id]->rewash_qty : 0);

                    return [
                        'po_id' => $q->po_id,
                        'order_id' => $q->order_id,
                        'stl_id' => $q->stl_id,
                        'clr_id' => $q->clr_id,
                        'cnt_id' => $cnt_id,
                        'hr_unit_id' => $q->hr_unit_id,
                        'prod_unit' => $units[$q->prod_unit_id] ?? null,
                        'pt_daily_line_target_id' => $q->pt_daily_line_target_id,
                        'b_id' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->b_id : '',
                        'po_no' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->po_no : '',
                        'order_code' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->order_code : '',
                        'stl_no' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->stl_no : '',
                        'b_name' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->b_name : '',
                        'po_ex_fty' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->po_ex_fty : '',
                        'cnt_name' => isset($countries[$cnt_id]) && $cnt_id ? $countries[$cnt_id] : '',
                        'clr_name' => $clr,
                        'color' => isset($colors[$q->clr_id]) ? $colors[$q->clr_id]->clr_name : '',
                        'po_qty' => isset($purchase_orders[$q->po_id]) ? $purchase_orders[$q->po_id]->po_qty : 0,
                        'wash_qty' => ($q->prod_qty - (isset($q->rewash_qty) ? $q->rewash_qty : 0)) - $washQty,
                        'transfer_qty' => ($q->prod_qty - (isset($q->rewash_qty) ? $q->rewash_qty : 0)) - $washQty,
                        'sewing_out_qty' => $q->prod_qty,
                        // 'wash_in_qty' => isset($po_wash_in[$q->po_id]) ? $po_wash_in[$q->po_id]->prod_qty : 0,
                        'reject_qty' => '',
                        'remarks' => ''
                    ];
                })->where('wash_qty','>',0)->values();
            }else{
                $po_wash = DB::table('daily_productions')
                                ->where([['prod_unit_id',$unit_id],['mr_operation_type_id', 9],['status', 'In'],['prod_qty','>',0]])
                                ->whereIn('po_id',collect($purchase_orders)->pluck('po_id')->unique()->all())
                                ->selectRaw("po_id,SUM(prod_qty) as prod_qty")
                                ->groupBy('po_id')
                                ->get()->keyBy('po_id');
                $po_rewash = DB::table('daily_productions')
                                ->where([['prod_unit_id',$unit_id],['mr_operation_type_id', 9],['status', 'In'],['rewash_qty','>',0]])
                                ->whereIn('po_id',collect($purchase_orders)->pluck('po_id')->unique()->all())
                                ->selectRaw("po_id,SUM(rewash_qty) as rewash_qty")
                                ->groupBy('po_id')
                                ->get()->keyBy('po_id');
                $countries = DB::table('mr_country')->whereIn('cnt_id',collect($purchase_orders)->pluck('country_id')->unique()->all())->pluck('cnt_name','cnt_id');
                $colors = DB::table('mr_material_color')->whereIn('clr_id',collect($purchase_orders)->pluck('clr_id')->unique()->all())
                ->select('clr_name','clr_id','clr_code','clr_addt_name')->get()
                ->keyBy('clr_id');
                $data = collect($purchase_orders)->map(function($q) use ($countries,$colors,$units,$po_wash,$po_rewash){
                    $clr = isset($colors[$q->clr_id]) ? $colors[$q->clr_id]->clr_name.($colors[$q->clr_id]->clr_code ? ' | '.$colors[$q->clr_id]->clr_code : '').($colors[$q->clr_id]->clr_addt_name ? ' | '.$colors[$q->clr_id]->clr_addt_name : '') : '';
                    $maxPoQty = $q->po_qty + ($q->po_qty > 2000 ? round($q->po_qty * 0.05) : round($q->po_qty * 0.1));
                    $washQty = (isset($po_wash[$q->po_id]) ? $po_wash[$q->po_id]->prod_qty : 0) - (isset($po_rewash[$q->po_id]) ? $po_rewash[$q->po_id]->rewash_qty : 0);
                    return [
                        'po_id' => $q->po_id,
                        'order_id' => $q->order_id,
                        'stl_id' => $q->stl_id,
                        'clr_id' => $q->clr_id,
                        'cnt_id' => $q->cnt_id,
                        'hr_unit_id' => $q->unit_id,
                        'prod_unit' => $units[$q->unit_id] ?? null,
                        'pt_daily_line_target_id' => null,
                        'b_id' => $q->b_id,
                        'po_no' => $q->po_no,
                        'order_code' => $q->order_code,
                        'stl_no' => $q->stl_no,
                        'b_name' => $q->b_name,
                        'po_ex_fty' => $q->po_ex_fty,
                        'cnt_name' => isset($countries[$q->cnt_id]) ? $countries[$q->cnt_id] : '',
                        'clr_name' => $clr,
                        'color' => isset($colors[$q->clr_id]) ? $colors[$q->clr_id]->clr_name : '',
                        'po_qty' => $q->po_qty,
                        'wash_qty' => $maxPoQty - ($washQty ?? 0),
                        'transfer_qty' => $maxPoQty - ($washQty ?? 0),
                        'qty' => $maxPoQty - ($washQty ?? 0),
                        'reject_qty' => '',
                        'remarks' => ''
                    ];
                })->where('wash_qty','>',0)->values();
            }

        }

        return response()->json($data);

    }

    public function challanDispatch(int $id)
    {
        $data['status'] = 'error';
        try {
            $updated = DB::table('mbm_production.pr_challan_master')->where('id',$id)->update([
                'dispatch_status' => 1,
                'dispatch_by' => auth()->user()->id,
                'dispatch_datetime' => date('Y-m-d H:i:s'),
            ]);
            if($updated)
            {
                $data['status'] = 'success';
                $data['message'] = 'Challan dispatched successfully';
            }else{
                $data['message'] = 'Failed to dispatch challan!';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function washGateInOut()
    {
        $units = auth()->user()->unit_permissions??auth()->user()->employee->as_unit_id;
        if($units == null) {
            return back();
        }
        $data['unit_id'] = explode(',', $units)[0];
        $unitList = collect(DB::table('hr_unit')->select('hr_unit_id', 'hr_unit_short_name', 'hr_unit_name')->get());
        $data['unit_list'] = $unitList->pluck('hr_unit_short_name', 'hr_unit_id');
        $unitName = $unitList->where('hr_unit_id', $data['unit_id'])->first();
        $data['unit_name'] = $unitName->hr_unit_name;
        $data['unit_short_name'] = $unitName->hr_unit_short_name;

        return view('production.challan.gate_in_out', compact('data'));
    }

    public function gateInOutChallan(Request $request)
    {
        $response = ['type' => 'error', 'message' => 'Something went wrong.'];

        try {
            $challan = PrChallanMaster::findOrFail($request->id);

            // Validate unit
            if (!in_array($request->unit_id, [$challan->unit_id, $challan->to_unit_id])) {
                return response()->json([
                    'type' => 'error',
                    'message' => 'Invalid challan. This challan is being scanned at the wrong unit for gate in/out.'
                ]);
            }

            $now = now();
            $userId = auth()->id();
            $message = '';
            if ($request->unit_id == $challan->unit_id) {
                // Gate out (sending unit)
                if ($challan->gate_sent_at) {
                    return response()->json([
                        'type' => 'error',
                        'message' => "This challan ({$challan->challan_no}) has already been gate sent."
                    ]);
                }

                $challan->update([
                    'gate_sent_at' => $now,
                    'gate_sent_by' => $userId,
                ]);

                $message = "This challan ({$challan->challan_no}) has been successfully gate sent.";
            } elseif ($request->unit_id == $challan->to_unit_id) {
                // Gate in (receiving unit)
                if ($challan->gate_sent_at == null) {
                    return response()->json([
                        'type' => 'error',
                        'message' => "This challan ({$challan->challan_no}) no gate sent."
                    ]);
                }
                if ($challan->gate_receive_at) {
                    return response()->json([
                        'type' => 'error',
                        'message' => "This challan ({$challan->challan_no}) has already been gate received."
                    ]);
                }

                $challan->update([
                    'gate_receive_at' => $now,
                    'gate_receive_by' => $userId,
                ]);

                $message = "This challan ({$challan->challan_no}) has been successfully gate received.";
            }

            $response = [
                'type' => 'success',
                'message' => $message,
            ];
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            $response['message'] = 'Challan not found.';
        } catch (\Throwable $e) {
            $response['message'] = $e->getMessage();
        }

        return response()->json($response);
    }

    public function gateInOutList(Request $request)
    {
        $data['type'] = 'error';
        try {
            $unitId = $request->unit_id;
            $getChallan = DB::table('mbm_production.pr_challan_master')
                ->select(
                    'id',
                    'challan_no',
                    'challan_date',
                    'gate_sent_at',
                    'gate_receive_at',
                    'unit_id',
                    'to_unit_id',
                    'total_shift_qty as challan_qty',
                    DB::raw("CASE 
                                WHEN unit_id = $unitId THEN 'sent'
                                WHEN to_unit_id = $unitId THEN 'received'
                             END as category")
                )
                ->where(function ($query) {
                    $query->whereDate('challan_date', date('Y-m-d'))
                        ->orWhereDate('gate_sent_at','>=', date('Y-m-d',strtotime('-1 day')))
                        ->orWhereDate('gate_receive_at','>=', date('Y-m-d',strtotime('-1 day')));
                })
                ->where(function ($query) use ($unitId) {
                    $query->where('unit_id', $unitId)
                        ->orWhere('to_unit_id', $unitId);
                })
                // ->where('ship_mode_id', 12)
                ->where('challan_type', 2)
                ->whereIn('wash_type',[1,2,3])
                ->orderByRaw('CASE WHEN gate_sent_at IS NULL OR gate_receive_at IS NULL THEN 0 ELSE 1 END')
                ->orderByDesc('id')
                ->get();
            // dd(collect($getChallan)->groupBy('category'));
            // ceil, cew total sent and receive
            /*$getChallanSummary = DB::table('mbm_production.pr_challan_master')
                ->selectRaw("
                    -- Sent Qty
                    SUM(CASE WHEN unit_id = 2 THEN total_shift_qty ELSE 0 END) AS ceil_sent_qty,
                    SUM(CASE WHEN unit_id IN (8,17) THEN total_shift_qty ELSE 0 END) AS cew_sent_qty,

                    -- Receive Qty
                    SUM(CASE WHEN to_unit_id = 2 AND gate_receive_at IS NOT NULL THEN total_shift_qty ELSE 0 END) AS ceil_receive_qty,
                    SUM(CASE WHEN to_unit_id IN (8,17) AND gate_receive_at IS NOT NULL THEN total_shift_qty ELSE 0 END) AS cew_receive_qty
                ")
                ->where(function ($q) {
                    $today = date('Y-m-d');
                    $q->whereDate('challan_date', $today)
                      ->orWhereDate('gate_sent_at', $today)
                      ->orWhereDate('gate_receive_at', $today);
                })
                ->whereNotIn('unit_id', [1,3,10])
                ->whereNotIn('to_unit_id', [1,3,10])
                ->where(function ($q) {
                    $q->whereIn('unit_id', [2,8,17])
                      ->orWhereIn('to_unit_id', [2,8,17]);
                })
                ->where('challan_type', 2)
                ->first();*/
            
            $groupBy2Min = function (Collection $data, $timeField) {
                $data = $data->filter(fn($r) => !empty($r->$timeField))
                             ->sortBy($timeField)
                             ->values();

                $count = 0;
                $lastTime = null;

                foreach ($data as $row) {
                    $time = Carbon::parse($row->$timeField);

                    if (!$lastTime || $lastTime->diffInSeconds($time) > 120) {
                        $count++;
                        $lastTime = $time;
                    }
                }

                return $count;
            };

            // ---------------- GET RAW DATA ----------------
            $getChallanSRData = DB::table('mbm_production.pr_challan_master')
                ->select([
                    'unit_id',
                    'to_unit_id',
                    'challan_date',
                    'gate_sent_at',
                    'gate_receive_at',
                    'challan_no',
                    DB::raw('total_shift_qty as challan_qty')
                ])
                ->where(function ($q) {
                    $today = date('Y-m-d');
                    $q->whereDate('challan_date', $today)
                      ->orWhereDate('gate_sent_at', $today)
                      ->orWhereDate('gate_receive_at', $today);
                })
                ->whereNotIn('unit_id', [1,3,10])
                ->whereNotIn('to_unit_id', [1,3,10])
                ->where(function ($q) {
                    $q->whereIn('unit_id', [2,8,17])
                      ->orWhereIn('to_unit_id', [2,8,17]);
                })
                ->where('challan_type', 2)
                ->whereIn('wash_type',[1,2,3])
                ->get();

            // ---------------- COUNTS ----------------

            // CEIL sent (unit_id = 2)
            $ceilSentCount = $groupBy2Min(
                $getChallanSRData->where('unit_id', 2),
                'gate_sent_at'
            );

            // CEIL receive (to_unit_id = 2)
            $ceilReceiveCount = $groupBy2Min(
                $getChallanSRData->where('to_unit_id', 2),
                'gate_receive_at'
            );

            // CEW sent (unit 8 or 17)
            $cewSentCount = $groupBy2Min(
                $getChallanSRData->whereIn('unit_id', [8,17]),
                'gate_sent_at'
            );

            // CEW receive (to_unit 8 or 17)
            $cewReceiveCount = $groupBy2Min(
                $getChallanSRData->whereIn('to_unit_id', [8,17]),
                'gate_receive_at'
            );

            // dd($ceilSentCount, $ceilReceiveCount, $cewSentCount, $cewReceiveCount);
            $unitData = [];
            // $unitData['CEIL']['sent']     = $getChallanSummary->ceil_sent_qty ?? 0;
            $unitData['CEIL']['sent_count']     = $ceilSentCount ?? 0;
            // $unitData['CEIL']['receive']  = $getChallanSummary->ceil_receive_qty ?? 0;
            $unitData['CEIL']['receive_count']  = $ceilReceiveCount ?? 0;
            // $unitData['CEW']['sent']     = $getChallanSummary->cew_sent_qty ?? 0;
            $unitData['CEW']['sent_count']     = $cewSentCount ?? 0;
            // $unitData['CEW']['receive']  = $getChallanSummary->cew_receive_qty ?? 0;
            $unitData['CEW']['receive_count']  = $cewReceiveCount ?? 0;

            // dd($getChallanQty);
            $sentList = collect($getChallan)->where('category', 'sent');
            $receiveList = collect($getChallan)->where('category', 'received');
            // dd($data['summary']);
            $data['values'] = [
                'sent_list' => [
                    'data' => $sentList->toArray(),
                    'summary' => [
                        'total_sent' => $sentList->sum('challan_qty')??0,
                        'total_sent_qty' => $sentList->whereNotNull('gate_sent_at')->sum('challan_qty')??0,
                    ],
                ],
                'received_list' => [
                    'data' => $receiveList->toArray(),
                    'summary' => [
                        'total_received' => $receiveList->sum('challan_qty')??0,
                        'total_received_qty' => $receiveList->whereNotNull('gate_receive_at')->sum('challan_qty')??0,
                    ],
                ],
            ];
            $data['unit_data'] = $unitData;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function getFinishingLines(Request $request)
    {
        return DB::table("hr_line")
                    ->select("hr_line_id as value", "hr_line_name as label")
                    ->where("hr_line_unit_id", $request->unit_id)
                    ->where("opr_id", Line::OPR_FINISHING)
                    ->get();
    }

    public function getPoDetails(Request $request)
    {
        $data = DB::table("daily_productions as dp")
            ->leftJoin("mr_order_entry as o", "o.order_id", "dp.order_id")
            ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
            ->leftJoin("mr_purchase_order as po", "po.po_id", "dp.po_id")
            ->leftJoin("mr_material_color as c", "c.clr_id", "po.clr_id")
            ->select(
                DB::raw("false as checked"),
                "s.stl_id",
                "s.stl_no",
                "o.order_id",
                "o.order_code",
                "po.po_id",
                "po.po_no",
                "po.po_qty",
                "c.clr_id",
                "c.clr_name",
                "c.clr_addt_name",
                DB::raw("po.wash_delivery_qty - COALESCE(po.wash_receive_qty, 0) AS wash_receivable"),

                // Finish In
                DB::raw("COALESCE(SUM(CASE WHEN dp.mr_operation_type_id = 3 AND dp.status = 'In' THEN dp.prod_qty ELSE 0 END), 0) AS finish_in"),

                // Finish Out
                DB::raw("COALESCE(SUM(CASE WHEN dp.mr_operation_type_id = 3 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END), 0) AS finish_out"),

                // Available = finish_in - finish_out (calculated in SQL!)
                DB::raw("
                    COALESCE(SUM(CASE WHEN dp.mr_operation_type_id = 3 AND dp.status = 'In' THEN dp.prod_qty ELSE 0 END), 0) 
                    - 
                    COALESCE(SUM(CASE WHEN dp.mr_operation_type_id = 3 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END), 0) 
                    AS finish_wip
                ")
            )
            ->when(!empty($request->style), function ($q) use ($request) {
                $q->where('s.stl_no', 'LIKE', '%'.$request->style.'%');
            })
            ->when(!empty($request->order), function ($q) use ($request) {
                $q->where('o.order_code', 'LIKE', '%'.$request->order.'%');
            })
            ->when(!empty($request->po), function ($q) use ($request) {
                $q->where('po.po_no', 'LIKE', '%'.$request->po.'%');
            })
            ->when(!empty($request->color), function ($q) use ($request) {
                $q->where('c.clr_name', 'LIKE', '%'.$request->color.'%');
            })
            ->where("dp.prod_unit_id", $request->unit)
            ->where("o.mr_buyer_b_id", $request->buyer)
            // ->whereRaw("po.wash_delivery_qty - COALESCE(po.wash_receive_qty, 0) > 0")
            
            ->groupBy("po.po_id")
            ->orderBy("po.po_ex_fty", "DESC")
            ->get()->map(function ($item) {
                $item->checked = false;

                return $item;
            });

        $poIds = $data->pluck('po_id')->toArray();

        /*$data2 = DB::table("mr_purchase_order as po")
            ->leftJoin("mr_po_size_qty as psz", "psz.po_id", "po.po_id")
            ->leftJoin("mr_product_size as sz", "sz.id", "psz.mr_product_size_id")
            ->select(
                DB::raw("false as checked"),
                DB::raw("null as line_id"),
                DB::raw("null as prod_qty"),
                "sz.id as size_id",
                "po.po_id",
                "po.po_no",
                "po.po_qty",
                "psz.qty",
                "sz.mr_product_pallete_name",
            )
            ->whereIn("po.po_id", $poIds)
            ->orderBy("po.po_ex_fty", "DESC")
            ->get()->map(function ($item) {
                $item->checked = false;
                $item->line_id = null;
                $item->prod_qty = 0;

                return $item;
            })->groupBy("po_id");*/
        $sizes = DB::table('mr_purchase_order as po')
            ->leftJoin('mr_po_size_qty as psz', 'psz.po_id', '=', 'po.po_id')
            ->leftJoin('mr_product_size as sz', 'sz.id', '=', 'psz.mr_product_size_id')
            ->leftJoin('mbm_production.pr_challan_po_size as cps', function ($join) {
                $join->on('cps.po_id', '=', 'po.po_id')
                     ->on('cps.size_id', '=', 'sz.id')
                     ->where('cps.status', 0);
            })
            ->whereIn('po.po_id', $data->pluck('po_id'))
            ->select(
                'po.po_id',
                'sz.id as size_id',
                'sz.mr_product_pallete_name',
                "psz.qty",
                DB::raw('COALESCE(SUM(cps.qty),0) as prod_qty'),
                DB::raw('false as checked'),
                DB::raw('null as line_id'),
            )
            ->groupBy('po.po_id','sz.id')
            ->get()
            ->groupBy('po_id');
        // dd($sizes);
        $data->each(function ($item) use ($sizes) {
            $item->sizes = $sizes[$item->po_id] ?? collect();
        });

        return response()->json($data, 200);
    }

    public function buyerPoDetails(Request $request)
    {
        $dpSub = DB::table('daily_productions')
            ->select(
                'po_id',
                DB::raw("
                    SUM(
                        CASE 
                            WHEN mr_operation_type_id = 3 
                            AND status = 'In' 
                            THEN prod_qty 
                            ELSE 0 
                        END
                    ) AS finish_in
                ")
            )
            ->where('prod_unit_id', $request->unit)
            ->groupBy('po_id');
        $data = DB::table('mr_purchase_order as po')
            ->joinSub($dpSub, 'dp', function ($join) {
                $join->on('dp.po_id', '=', 'po.po_id');
            })
            ->join('mr_order_entry as o', 'o.order_id', '=', 'po.mr_order_entry_order_id')
            ->join('mr_style as s', 's.stl_id', '=', 'o.mr_style_stl_id')
            ->leftJoin('mr_material_color as c', 'c.clr_id', '=', 'po.clr_id')
            ->select(
                DB::raw('false as checked'),
                's.stl_id',
                's.stl_no',
                'o.order_id',
                'o.order_code',
                'po.po_id',
                'po.po_no',
                'po.po_qty',
                'po.po_type',
                'c.clr_id',
                'c.clr_name',
                'c.clr_addt_name',
                DB::raw('po.wash_delivery_qty - dp.finish_in AS wash_balance')
            )

            // FILTERS
            ->when($request->style, fn ($q) =>
                $q->where('s.stl_no', 'like', "%{$request->style}%")
            )
            ->when($request->order, fn ($q) =>
                $q->where('o.order_code', 'like', "%{$request->order}%")
            )
            ->when($request->po, fn ($q) =>
                $q->where('po.po_no', 'like', "%{$request->po}%")
            )
            ->when($request->color, fn ($q) =>
                $q->where('c.clr_name', 'like', "%{$request->color}%")
            )

            ->where('o.mr_buyer_b_id', $request->buyer)

            // CORRECT PLACE FOR AGGREGATE CONDITION
            ->whereRaw('po.wash_delivery_qty - dp.finish_in > 0')

            ->orderByDesc('po.po_ex_fty')
            ->limit(40)
            ->get()
            ->each(fn ($item) => $item->checked = false);
        // dd($data);
        if ($data->isEmpty()) {
            return response()->json([], 200);
        }
            
        $poIds = $data->pluck('po_id')->toArray();
        $sizes = DB::table('mr_purchase_order as po')
            ->leftJoin('mr_po_size_qty as psz', 'psz.po_id', '=', 'po.po_id')
            ->leftJoin('mr_product_size as sz', 'sz.id', '=', 'psz.mr_product_size_id')
            ->leftJoin('mbm_production.pr_challan_po_size as cps', function ($join) {
                $join->on('cps.po_id', '=', 'po.po_id')
                     ->on('cps.size_id', '=', 'sz.id')
                     ->where('cps.status', 0);
            })
            ->whereIn('po.po_id', $data->pluck('po_id'))
            ->select(
                'po.po_id',
                'sz.id as size_id',
                'sz.mr_product_pallete_name',
                "psz.qty",
                DB::raw('COALESCE(SUM(cps.qty),0) as prod_qty'),
                DB::raw('false as checked'),
                DB::raw('null as line_id'),
            )
            ->where('psz.qty', '>', 0)
            ->groupBy('po.po_id','sz.id')
            ->orderBy('sz.mr_product_pallete_name', 'asc')
            ->get()
            ->groupBy('po_id');
        // dd($sizes);
        $data->each(function ($item) use ($sizes) {
            $item->sizes = $sizes[$item->po_id] ?? collect();
        });

        return response()->json($data, 200);
    }

    public function createFinishingChallan(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->input_fields; // create challan with this

            // create production with the following
            $productionalbleData = collect($request->lines);

            $challan_no = $this->check_challan_no(substr($request->input_fields['challan_no'], -9));

            $transfer_qty = $productionalbleData->sum('prod_qty');

            $pr_challan_master_id = DB::table('mbm_production.pr_challan_master')->insertGetId([
                'unit_id' => $request->input_fields['unit'],
                'mr_buyer_b_id' => $request->input_fields['buyer'],
                'tracking_booking_id' => $request->input_fields['tracking_id'],
                'challan_no' => substr($request->input_fields['challan_no'], 0, (strlen($request->input_fields['challan_no'])-9)).$challan_no,
                'challan_date' => $request->input_fields['challan_date'] ? $request->input_fields['challan_date'] : date('Y-m-d'),
                'ship_mode_id' => $request->input_fields['ship_mode'],
                'challan_type' => $request->input_fields['challan_type'],
                'licence_no' => $request->input_fields['licence_no']??'',
                'lock_no' => $request->input_fields['lock_no']??'',
                'transport_name' => $request->input_fields['transport_name']??'',
                'driver_name' => $request->input_fields['driver_name']??'',
                'contact' => $request->input_fields['contact']??'',
                'destination' => $request->input_fields['destination']??'',
                'to_address' => $request->input_fields['to_address']??'',
                'vehicle_no' => $request->input_fields['vehicle_no']??'',
                'created_by' => auth()->user()->id,
                'transport_in_date' => $request->input_fields['transport_in_date'] ?? null,
                'to_unit_id' => $request->input_fields['to_unit'] ?? null,
                'remarks' => $request->input_fields['remarks'] ?? null,
                'is_hub' => 0,
                'wash_type' => $request->input_fields['wash_type'] ?? null,
                'rm_garment' => $request->input_fields['rm_garment'] ?? null,
                'material_type' => $request->input_fields['material_type'] ?? null,
                'os_unit_id' => $request->input_fields['os_unit_id'] ?? null,
                'total_rolls' => $request->input_fields['total_rolls'] ?? null,
                'total_roll_qty' => $request->input_fields['total_roll_qty'] ?? null,
                'total_shift_qty' => $transfer_qty,
                'gi_id' => $request->input_fields['gi_id'] ?? null,
                // 'order_code' => $orderCodes,
                // 'style_no' => $styleNo,
                // 'clr_name' => $clrName,
                // 'art_name' => $artName,
                'receive_challan' => 0,
                'draft_status' => 2,
            ]);

            // insert po_wise data into 
            // pr_challan_child_general
            $productionalbleData->groupBy('po_id')->map(function ($item) use ($pr_challan_master_id, $request) {
                $data = $item->first();
                // dd($item, $data);
                $transfer_qty = $item->sum('prod_qty');
                
                $generalId = DB::table('mbm_production.pr_challan_child_general')->insertGetId([
                    'pr_challan_master_id' => $pr_challan_master_id,
                    'po_id' => $data["po_id"] ?? null,
                    'order_id' => $data["order_id"] ?? null,
                    'stl_id' => $data["stl_id"] ?? null,
                    'clr_id' => $data["clr_id"] ?? null,
                    'buyer_id' => $request->input_fields['buyer'] ?? null,
                    'brand_id' => null,
                    'po_qty' => $data["po_qty"] ?? null,
                    'shift_qty' => $transfer_qty ?? null,
                    'po_no' => $data['po_no'] ?? null,
                    'order_code' => $data["order_code"] ?? null,
                    'stl_no' => $data["stl_no"] ?? null,
                    'clr_name' => $data["clr_name"] ?? null,
                    'remarks' => null,
                ]);

                // insert finishing data in to 
                // pr_challan_finish_child
                $item->map(function ($_item) use ($pr_challan_master_id, $generalId) {
                    $finishChild = DB::table('mbm_production.pr_challan_finish_child')->insert([
                        'po_id'                 => $_item['po_id'],
                        'po_no'                 => $_item['po_no'],
                        'size_id'               => $_item['size_id'],
                        'prod_qty'              => $_item['prod_qty'],
                        'line_id'               => $_item['line_id'],
                        'pr_challan_master_id'  => $pr_challan_master_id,
                        'pr_challan_child_general_id' => $generalId
                    ]);
                    // get size qty 
                    $sizeSeg = DB::table('mbm_production.pr_challan_po_size')
                        ->where('po_id', $_item['po_id'])
                        ->where('size_id', $_item['size_id'])
                        ->where('status', '!=', 1)
                        ->first();
                    if($sizeSeg) {
                        $remainingQty = max($sizeSeg->qty - $_item['prod_qty'], 0);
                        $newProdQty   = (int)($sizeSeg->prod_qty ?? 0) + $_item['prod_qty'];

                        $status = ($remainingQty > 0) ? 2 : 1;
                        $existingIds = $sizeSeg->challan_ids
                            ? explode(',', $sizeSeg->challan_ids)
                            : [];

                        $existingIds[] = $pr_challan_master_id;

                        $challanIds = implode(',', array_unique($existingIds));

                        DB::table('mbm_production.pr_challan_po_size')
                            ->where('id', $sizeSeg->id)
                            ->update([
                                'qty'         => $remainingQty,
                                'prod_qty'    => $newProdQty,
                                'status'      => $status,
                                'challan_ids' => $challanIds,
                                'updated_by'  => auth()->id(),
                                'updated_at'  => now(),
                            ]);
                    }
                    // dd($finishChild);
                });
                // dd($item);
            });
            
            // insert into daily production

            // find out the line and production date wise pt_sewing, if not found then create one


            // Step 1: Get line IDs from your data
            $lineIds = $productionalbleData->pluck('line_id')
                ->map(function ($id) { return (int)$id; })
                ->unique()
                ->filter()
                ->values()
                ->toArray();

            // Final result array
            $pt = []; // line_id => pt_id

            if (!empty($lineIds)) {

                // Step 2: Get existing PT records (today, shift 1, finishing)
                $existing = DB::table('pt_sewing_daily_line_targets')
                    ->whereIn('hr_line_id', $lineIds)
                    ->where('shift', 1)
                    ->where('opr_id', Line::OPR_FINISHING)
                    ->whereDate('production_date', Carbon::today())
                    ->pluck('id', 'hr_line_id'); // ← key = line_id, value = pt_id

                // Convert to array + force integer keys
                foreach ($existing as $lineId => $ptId) {
                    $pt[(int)$lineId] = (int)$ptId;
                }

                // Step 3: Find missing lines
                $missingLineIds = array_diff($lineIds, array_keys($pt));

                // Step 4: Insert missing ones
                foreach ($missingLineIds as $lineId) {
                    $floorId = DB::table('hr_line')
                        ->where('hr_line_id', $lineId)
                        ->value('hr_line_floor_id');

                    if (!$floorId) continue;

                    $newPtId = DB::table('pt_sewing_daily_line_targets')->insertGetId([
                        'hr_unit_id'        => $request->input_fields['unit'],
                        'hr_floor_id'       => $floorId,
                        'hr_line_id'        => $lineId,
                        'production_date'   => Carbon::today()->format('Y-m-d'),
                        'shift'             => 1,
                        'opr_id'            => Line::OPR_FINISHING,
                        'hour'              => 8,
                        'target_qty'        => 1000,
                        'number_worker'     => 0,
                        'created_by'        => auth()->id(),
                        'updated_by'        => auth()->id(),
                        'created_at'        => now(),
                        'updated_at'        => now(),
                        // add other default fields as needed
                    ]);

                    $pt[$lineId] = $newPtId; // Add to result
                }
            }

            // insert production
            $productionalbleData->groupBy('po_id')->map(function ($item) use ($pt, $request) {
                $lineGrp = $item->groupBy('line_id');

                $lineGrp->map(function ($_item) use ($pt, $request) {
                    // dd($_item);
                    $ptId = $pt[$_item->first()['line_id']];
                    
                    $dpId = DB::table("daily_productions")->insertGetId([
                        'pt_daily_line_target_id' => $ptId,
                        'hr_unit_id' => $request->input_fields['unit'],
                        'stl_id' => $_item->first()['stl_id'],
                        'order_id' => $_item->first()['order_id'],
                        'mr_operation_type_id' => Line::OPR_FINISHING,
                        'clr_id' => $_item->first()['clr_id'],
                        'po_id' => $_item->first()['po_id'],
                        'clr_qty' => $_item->first()['po_qty'],
                        'prod_qty' => $_item->sum('prod_qty'),
                        'defect_qty' => 0,
                        'reject_qty' => 0,
                        'status' => 'In',
                        'washing_status' => NULL,
                        'created_by' => auth()->user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => auth()->user()->id,
                        'updated_at' => Carbon::now(),
                        'po_status' => 0,
                        'prod_date' => Carbon::now()->format('Y-m-d'),
                        'prod_unit_id' => $request->input_fields['unit'],
                        'out_status' => 0,
                        'total_plan_target' => NULL,
                        'e_stl_no' => $_item->first()['stl_no'],
                        'e_order_code' => $_item->first()['order_code'],
                        'e_po_no' => $_item->first()['po_no'],
                        'e_clr_name' => $_item->first()['clr_name'],
                        'rewash_status' => NULL,
                        'rewash_qty' => NULL,
                        'wash_send_unit_id' => NULL,
                        'hr_line_id' => $_item->first()['line_id'],
                        'cutting_history' => NULL,
                        'os_order_id' => NULL,
                        'log' => NULL,
                    ]);

                    $_item->map(function ($__item) use ($dpId) {
                        DB::table("daily_production_size")->insert([
                            'production_id' => $dpId,
                            'po_id' => $__item['po_id'],
                            'size_id' => $__item['size_id'],
                            'po_qty' => $__item['po_qty'],
                            'qty' => $__item['prod_qty'],
                            'created_by' => auth()->user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => auth()->user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    });
                });
            });


            $data['challan_id'] = $pr_challan_master_id;
            $data['type'] = 'success';
            $data['message'] = 'Challan Has Been Inserted Successfully';

            DB::commit();

            return $data;
        } catch (Exception $ex) {
            DB::rollBack();

            return response()->json(["message" => $ex->getMessage(), "status" => 'error'], 400);
        }
    }

    public function sizeQtyUpdate(Request $request)
    {
        $request->validate([
            'po_id'   => 'required|integer',
            'size_id' => 'required|integer',
            'qty'     => 'required|integer|min:0',
        ]);

        DB::beginTransaction();

        try {
            // Lock row to prevent race condition
            $row = DB::table('mbm_production.pr_challan_po_size')
                ->where('po_id', $request->po_id)
                ->where('size_id', $request->size_id)
                ->where('status', 0) // only in process
                ->lockForUpdate()
                ->first();

            if ($row) {
                // UPDATE
                DB::table('mbm_production.pr_challan_po_size')
                    ->where('id', $row->id)
                    ->update([
                        'qty'        => $request->qty,
                        'updated_by' => auth()->id(),
                        'updated_at' => now(),
                    ]);
            } else {
                // INSERT
                DB::table('mbm_production.pr_challan_po_size')
                    ->insert([
                        'po_id'      => $request->po_id,
                        'size_id'    => $request->size_id,
                        'qty'        => $request->qty,
                        'status'     => 0,
                        'created_by' => auth()->id(),
                        'updated_by' => auth()->id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
            }

            DB::commit();

            return response()->json([
                'type'    => 'success',
                'message' => 'Quantity updated successfully',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'type'    => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function getBuyer(Request $request)
    {
        $data['type'] = 'error';
        try {
            if (empty($request->unit)) {
                return response()->json([
                    'type' => 'error',
                    'message' => 'No unit selected'
                ]);
            }

            $fromDate = now()->subMonths(2)->toDateString();
            $toDate   = now()->addMonths(2)->toDateString();

            $getBuyer = DB::table('mr_order_entry')
                ->where(function ($o) use ($request) {
                    $o->where('prod_unit', $request->unit)
                    ->orWhere('unit_id', $request->unit);
                })
                ->whereBetween('order_delivery_date', [$fromDate, $toDate])
                // ->where('order_type', [1])
                ->select('mr_buyer_b_id')
                // ->selectRaw('SUM(order_qty) as total_qty')
                ->groupBy('mr_buyer_b_id')
                // ->orderByDesc('total_qty')
                ->pluck('mr_buyer_b_id');
            if(!empty($getBuyer)) {
                $getBuyer = collect(buyer_by_id())->whereIn('b_id', $getBuyer)->pluck('b_name', 'b_id');
            }
            // dd($getBuyer);
            return response()->json([
                'type' => 'success',
                'data' => $getBuyer
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

}
