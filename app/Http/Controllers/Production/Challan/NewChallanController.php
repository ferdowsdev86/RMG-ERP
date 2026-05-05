<?php

namespace App\Http\Controllers\Production\Challan;

use App\Exceptions\UserDisplayableException;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\BillTracking\TrackingBooking;
use App\Models\Commercial\ExportMaster;
use App\Models\Hr\Unit;
use App\Models\Merch\MrPurchaseOrder;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\PurchaseOrder;
use App\Models\Production\DailyProduction;
use App\Models\Production\PrChallanAccessories;
use App\Models\Production\PrChallanChildGeneral;
use App\Models\Production\PrChallanMaster;
use App\Models\Production\PrChallanWashColor;
use App\Models\StoreInventory\FabricColorRoll;
use App\Models\StoreInventory\GateInDetails;
use App\Models\StoreInventory\InspectionResult;
use App\Models\StoreInventory\StAccessoriesDetail;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\StoreInventoryStocks;
use App\Models\StoreInventory\StStocks;
use App\Models\StoreInventory\TransferChallanRoll;
use App\Services\Finance\FinanceService;
use App\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Rap2hpoutre\FastExcel\FastExcel;
use Validator;
use setasign\Fpdi\Tcpdf\Fpdi;
use iio\libmergepdf\Merger;
use Illuminate\Support\Facades\File;


class NewChallanController extends Controller
{
    protected $financeService;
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
    public function __construct(FinanceService $financeService)
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1500);
        $this->financeService = $financeService;

    }

    public function wash_production()
    {

        $po_data = DB::table('mr_purchase_order as po')
        ->join('mr_material_color as clr','po.clr_id','clr.clr_id')
        ->join('mr_country as cnt','po.po_delivery_country','cnt.cnt_id')
        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
        ->selectRaw("po.po_id,po.po_no,clr.clr_name,clr.clr_id,o.order_id,o.order_code,po.po_ex_fty,s.stl_no,cnt.cnt_name,b.b_name,
        po.po_qty,po.wash_receive_qty,po.wash_delivery_qty,po.reinstone_receive_qty,po.reinstone_delivery_qty,
        CASE WHEN o.prod_unit = 1 THEN 'MBM' WHEN o.prod_unit = 2 THEN 'CEIL' WHEN o.prod_unit = 3 THEN 'AQL' ELSE 'GSL' END as prod_unit")
        ->where('po.po_ex_fty','>','2026-01-01')
        ->where(function($q){
            $q->where('po.wash_receive_qty','>=',0)
            ->orWhere('po.wash_delivery_qty','>=',0)
            ->orWhere('po.reinstone_receive_qty','>=',0)
            ->orWhere('po.reinstone_delivery_qty','>=',0);
        })
        ->when(!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Developer'),function($q){
            $q->whereIn('o.prod_unit', auth()->user()->unit_permissions());
        })
        // ->where('o.prod_unit',2)
        // ->where('po.export_status','<>',1)
        ->orderBy('b.b_id','asc')
        ->orderBy('s.stl_id','asc')
        ->orderBy('o.order_id','asc')
        ->orderBy('clr.clr_id','asc')
        ->get();
        $po_ids = $po_data->pluck('po_id')->toArray();
        $cutting = DB::table('daily_productions')
        ->whereIn('po_id',$po_ids)
        ->where('mr_operation_type_id',2)
        ->where('status','Out')
        ->selectRaw("po_id,SUM(prod_qty) as cut_qty")
        ->groupBy('po_id')
        ->pluck('cut_qty','po_id')
        ->toArray();
        $gsl_cutting = DB::table('mbm_os.os_daily_productions')
        ->whereIn('po_id',$po_ids)
        ->selectRaw("po_id,SUM(sewing_qty) as cut_qty")
        ->groupBy('po_id')
        ->pluck('cut_qty','po_id')
        ->toArray();

        foreach ($po_data as $key => &$value) {
            $value->cut_qty = ($cutting[$value->po_id] ?? 0) + ($gsl_cutting[$value->po_id] ?? 0);
            $value->wash_wip = $value->wash_receive_qty - $value->wash_delivery_qty;
            $value->stone_wip = $value->reinstone_receive_qty - $value->reinstone_delivery_qty;
        }

        return response()->json($po_data);
    }

    public function wash_production_update(Request $request)
    {
        $data['status'] = 'error';
        try {
            $po = PurchaseOrder::where('po_id',$request->po_id)->lockForUpdate()->first();
            $po->wash_receive_qty = $request->wash_receive_qty;
            $po->wash_delivery_qty = $request->wash_delivery_qty;
            $po->reinstone_receive_qty = $request->reinstone_receive_qty;
            $po->reinstone_delivery_qty = $request->reinstone_delivery_qty;
            if($po->save())
            {
                $data['status'] = 'success';
                $data['message'] = 'success';
            }else{
                $data['message'] = 'failed';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function challan_tracking($unit,$date)
    {
        $units = [
            'MBM' => [1],
            'CEIL' => [2],
            'AQL' => [3],
            'CEW' => [8,17],
        ];
        $challan_data = DB::table('mbm_production.pr_challan_master as m')
        ->join('mbm_production.pr_challan_child_general as c','m.id','c.pr_challan_master_id')
        ->join('mr_purchase_order as po','c.po_id','po.po_id')
        ->join('mr_order_entry as o','c.order_id','o.order_id')
        ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
        ->join('mr_country as cnt','po.po_delivery_country','cnt.cnt_id')
        ->whereIn('m.unit_id',$units[$unit])
        ->where('m.challan_date',$date)
        ->where('m.challan_type',2)
        ->where('m.wash_type','<>',2)
        ->where('m.draft_status',2)
        ->selectRaw("m.challan_no,m.challan_date,m.wash_type,m.wash_return_type,m.unit_id,m.to_unit_id,
        c.shift_qty,c.received_qty,c.reject_qty,c.stl_no,c.order_code,c.po_no,c.clr_name,cnt.cnt_name,
        b.b_name,po.po_ex_fty,po.po_qty,CASE 
        WHEN m.to_unit_id = 1 THEN 'MBM' 
        WHEN m.to_unit_id=2 THEN 'CEIL' 
        WHEN m.to_unit_id=3 THEN 'AQL' 
        WHEN m.to_unit_id=8 THEN 'CEW-1' 
        WHEN m.to_unit_id=17 THEN 'CEW-2' 
        END to_unit ")
        ->orderBy('m.id')
        ->get();
        return response()->json($challan_data);
    }

    public function index()
    {
        $data['unit']       = !auth()->user()->hasRole('Super Admin') && !auth()->user()->can("GSL Challan") ? Unit::whereNotIn('hr_unit_id',[5,16])->get() : Unit::where('hr_unit_id','<>',5)->get();
        $data['buyer']      = buyer_4_select();
        $data['items']      = collect(item_by_id())
                    ->filter(fn($item) => in_array($item->mcat_id, [2, 3]))
                    ->map(function ($item) {
                        // Transform each item as needed
                        return [
                            'id'   => $item->id,
                            'name' => $item->item_name,
                        ];
                    })
                    ->values()   // reset keys
                    ->toArray();
        $data['prod_unit']  = collect($data['unit'])->whereIn('hr_unit_id', [1,2,3]);
        $data['country']    = country_4_select();
        $data['ship_mode']  = shipping_mode_4_select();
        $data['uom']        = uom_4_select();
        $data['ship_mode']  = shipping_mode_4_select();
        $data['req_type']   = request()->has('type') ? request()->type : '';
        $data['os_units']   = DB::table('mbm_os.os_units')->select('id', 'shortcode as name','address','replaced_by')->get()->keyBy('id');
        $data['brand'] = DB::table('mr_brand')->select('br_id', 'br_name', 'b_id')->get()->keyBy('br_id');
        $data['wash_challan'] = false;
        $data['wash_production'] = false;
        $data['wash_challan_tracking'] = true;
        if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Developer'))
        {
            $data['add']    = true;
            $data['edit']   = true;
            $data['view']   = true;
            $data['delete'] = true;
            $data['wash_production'] = true;
            
        } else { 
            $data['wash_challan'] = auth()->user()->canany(['Wash Challan']);
            if(auth()->user()->canany(['Wash Production Monitoring']))
            {
                    $data['wash_production'] = true;
            }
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
        $data['user_id']      = Auth::user()->id;
        $data['user_unit_id'] = Auth::user()->employee->as_unit_id;
        $data['wash_sender_list'] = ['Mr Hassan','Mr Aminul','Mr Maqbool','Mr Ranjan','Mr Jakir','Mr Gouranga'];
        return view('production.challan.newlist', compact('data'));
    }

    public function dataTable(Request $request)
    {
        ini_set('memory_limit', '1024M');
        
        $includeUsers = User::with('employee')->whereHas('employee',function($q){
            $q->where('reporting_to',auth()->user()->associate_id);
        })->pluck('id')->toArray();
        array_push($includeUsers,auth()->user()->id);
        $query = DB::table('mbm_production.pr_challan_master as pcm')
            ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'pcm.ship_mode_id', 'ssm.id')
            ->leftJoin('hr_unit as u','pcm.unit_id','u.hr_unit_id')
            ->leftJoin('hr_unit as u2','pcm.to_unit_id','u2.hr_unit_id')
            ->leftJoin('mr_buyer as b','pcm.mr_buyer_b_id','b.b_id')
            ->leftJoin('users as user','pcm.dispatch_by','user.id')
            ->leftJoin('users as c','pcm.created_by','c.id')
            ->leftJoin('mbm_os.os_units as ou','pcm.os_unit_id','ou.id')
            ->select(
                'pcm.*',
                // 'u.hr_unit_short_name as hr_unit_short_name',
                'u2.hr_unit_short_name as to_unit_name',
                'b.b_name as b_name',
                'ssm.shipping_mode_name as shipping_mode_name',
                'user.name as dispatch_by',
                'ou.shortcode as os_unit_shortcode',
                'ou.replaced_by',
                'ou.address as os_unit_address',
                'c.name as created_by',
                DB::raw("case when pcm.os_unit_id then ou.shortcode else u.hr_unit_short_name end as hr_unit_short_name")
            )
            ->whereNotIn('pcm.challan_type', [6])
            ->when(!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Developer') && !auth()->user()->hasRole('Store Pro User') && !auth()->user()->hasRole('Challan User') && !auth()->user()->hasRole('Commercial Admin') && !auth()->user()->canany(['Export Challan']),function($q) use ($includeUsers){
                $q->whereIn('pcm.created_by',$includeUsers);
            })
            ->when($request->req_type && $request->req_type == 'os', function($q){
                $q->where(function($sub) {
                    $sub->where('pcm.os_unit_id', '>', 0)
                        ->orWhereNotNull('pcm.os_unit_id')
                        ->orWhere('pcm.os_unit_id', '!=', '');
                });
            })
            ->when($request->filled('destination'), function ($q) use ($request) {
                $q->where(function($s)  use ($request){
                    $s->where('u2.hr_unit_short_name', 'like', "%{$request->destination}%")
                     ->orWhere(function($x) use ($request) {
                            $x->whereIn('pcm.unit_id', [1,2,3])
                                ->whereNotNull('pcm.os_unit_id')
                                ->where('ou.shortcode', 'like', "%{$request->destination}%");
                        })
                    ->orWhere('pcm.destination', 'like', "%{$request->destination}%");
                    // ->orWhere('ou.replaced_by', 'like', "%{$request->destination}%");
                });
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
            ->when($request->filled('created_by'), function ($q) use ($request) {
                $q->where('c.name', 'like', "%{$request->created_by}%");
            })
            ->when($request->filled('challan_type_name'), function ($q) use ($request) {
                $q->where('pcm.challan_type', $request->challan_type_name);
            })
            ->when($request->filled('wash_type'), function ($q) use ($request) {
                $q->where('pcm.wash_type', $request->wash_type);
            })
            ->when($request->filled('from_date') && $request->filled('to_date'), function ($q) use ($request) {
                $q->whereBetween('pcm.challan_date', [$request->from_date,$request->to_date]);
            })
            ->when($request->filled('po_no'), function ($q) use ($request) {
                $matchingMasterId1 = DB::table('mbm_production.pr_challan_child as pcc')
                    ->leftJoin('mr_purchase_order as po', 'pcc.po_id', 'po.po_id')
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
            ->when($request->filled('order_code'), function ($q) use ($request) {
                $matchingMasterId1 = DB::table('mbm_production.pr_challan_wash_colors as pcwc')
                    ->where('pcwc.order_code', 'like', "%{$request->order_code}%")
                    ->pluck('pcwc.pr_challan_master_id')
                    ->unique()
                    ->toArray();

                $matchingMasterId2 = DB::table('mbm_production.pr_challan_child_general as pcc')
                    ->where('order_code', 'like', "%{$request->order_code}%")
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
            ->when(!auth()->user()->hasRole('Super Admin') && !auth()->user()->can("GSL Challan"),function($q){
                $q->whereNull('pcm.os_unit_id')
                ->where(function($p){
                    $p->where("unit_id",'<>',16)->orWhere('to_unit_id','<>',16);
                });
            });


        if($request->excel == true || $request->csv == true){
            if($request->excel == 'true'){
                $filename = 'challan-report.xlsx';
            }else if($request->csv == 'true'){
                $filename = 'challan-report.csv';
            }
            // 0=export, 1=General,2=Wash,3=Store Inventory Transfer,4=Rewash,5=Outside Sewing Wash
            $pageIds = $query->pluck('id')->toArray();
            $pr_challan_child = DB::table('mbm_production.pr_challan_child as pcc')
            ->leftJoin('mr_purchase_order as po', 'pcc.po_id', 'po.po_id')
            ->groupBy('pcc.pr_challan_master_id')
            ->whereIn('pcc.pr_challan_master_id',$pageIds)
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
            ->whereIn('pr_challan_master_id',$pageIds)
            ->select([
                'pr_challan_master_id',
                DB::raw("SUM(shift_qty) as total_shift_qty"),
                DB::raw("SUM(carton_qty) as total_carton_qty"),
                DB::raw("GROUP_CONCAT(DISTINCT po_no SEPARATOR ', ') as reference_nos"),
                DB::raw("GROUP_CONCAT(DISTINCT order_code SEPARATOR ', ') as order_codes"),
            ])
            ->get()
            ->keyBy('pr_challan_master_id');
            $pr_challan_child_general = $pr_challan_child_general->map(function ($item) {
                $item->reference_nos = array_map('trim', explode(',', $item->reference_nos));
                return $item;
            });
            $wash_type = [1=>'Wash',2=>'Rewash',3=>'Reinstone',4=>'Return Production'];
            $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($wash_type, $pr_challan_child, $pr_challan_child_general) {
                $row->challan_type_name = null;
                $row->total_carton_qty = 0;
                $row->create_time = null;
                $row->po_numbers = [];
                if ($row->challan_type == "0") {
                    $row->total_shift_qty = $pr_challan_child[$row->id]->total_shift_qty ?? null;
                    $row->total_carton_qty = $pr_challan_child[$row->id]->total_carton_qty ?? null;
                    $row->challan_type_name = 'Export';
                    $row->po_numbers = $pr_challan_child[$row->id]->reference_nos ?? [];
                    $row->create_time = date('Y-m-d H:i', strtotime($row->created_at));
                } elseif ($row->challan_type == "1") {
                    $row->total_shift_qty = $pr_challan_child_general[$row->id]->total_shift_qty ?? null;
                    $row->total_carton_qty = $pr_challan_child_general[$row->id]->total_carton_qty ?? null;
                    $row->challan_type_name = 'General/Get Pass';
                    $row->po_numbers =  [];
                    $row->create_time = date('Y-m-d H:i', strtotime($row->created_at));
                } elseif ($row->challan_type == "2") {
                    $row->total_carton_qty = 0;
                    $row->challan_type_name = 'Wash';
                    $row->po_numbers =  [];
                    $row->create_time = date('Y-m-d H:i', strtotime($row->created_at));
                } elseif ($row->challan_type == "3" && $row->rm_garment == 1 && $row->material_type == 1 && $row->to_unit_id == 16) {
                    $row->total_shift_qty = $row->total_roll_qty ?? null;
                    $row->total_carton_qty = 0;
                    $row->challan_type_name = 'RM/Garments';
                    $row->po_numbers = [];
                    $row->create_time = date('Y-m-d H:i', strtotime($row->created_at));
                } elseif ($row->challan_type == "3" && $row->rm_garment == 1 && $row->material_type == 1 && $row->to_unit_id != 16) {
                    $row->total_shift_qty = $row->total_roll_qty ?? null;
                    $row->total_carton_qty = 0;
                    $row->challan_type_name = 'RM/Garments';
                    $row->po_numbers =  [];
                    $row->create_time = date('Y-m-d H:i', strtotime($row->created_at));
                } elseif ($row->challan_type == "3" && $row->rm_garment == 1 && $row->material_type == 2) {
                    $row->total_carton_qty = 0;
                    $row->challan_type_name = 'RM/Garments (Acc)';
                    $row->po_numbers = [];
                    $row->create_time = date('Y-m-d H:i', strtotime($row->created_at));
                }elseif ($row->challan_type == "3" && $row->rm_garment == 2) {
                    $row->total_shift_qty = $pr_challan_child_general[$row->id]->total_shift_qty ?? null;
                    $row->total_carton_qty = 0;
                    $row->challan_type_name = 'RM/Garments';
                    $row->po_numbers =  [];
                    $row->create_time = date('Y-m-d H:i', strtotime($row->created_at));
                }

                if($row->to_unit_id == 16){
                    $row->po_numbers = [];
                    $row->hr_unit_short_name = 'GSL';
                    $row->destination = $row->replaced_by ?? $row->os_unit_shortcode;
                } else if(($row->unit_id == '' || $row->unit_id == null) && $row->os_unit_id){
                    $row->hr_unit_short_name = $row->replaced_by ?? $row->os_unit_shortcode;
                    if($row->os_unit_id){
                        $row->destination = $row->to_unit_name;
                    }
                } else {
                    $row->destination = $row->to_unit_name;
                }
                return [
                    'Challan No.' => $row->challan_no,
                    'Unit' => $row->hr_unit_short_name,
                    'Buyer' => $row->b_name,
                    'Ship Mode' => $row->shipping_mode_name,
                    'Challan Type' => $row->challan_type_name,
                    'Wash Type' => isset($wash_type[$row->wash_type]) ? $wash_type[$row->wash_type].' ('.($row->receive_status == 1 ? 'Received' : 'Pending').')' : null,
                    'Destination' => $row->destination,
                    'Total Shipped Qty' => (int) $row->total_shift_qty,
                    'Total Carton Qty' => (int) $row->total_carton_qty,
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

        $masterIds = collect($query->items())->pluck('id')->toArray();
        $pr_challan_child = DB::table('mbm_production.pr_challan_child as pcc')
            ->leftJoin('mr_purchase_order as po', 'pcc.po_id', 'po.po_id')
            ->groupBy('pcc.pr_challan_master_id')
            ->whereIn('pcc.pr_challan_master_id',$masterIds)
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
            ->whereIn('pr_challan_master_id',$masterIds)
            ->select([
                'pr_challan_master_id',
                DB::raw("SUM(shift_qty) as total_shift_qty"),
                DB::raw("SUM(carton_qty) as total_carton_qty"),
                DB::raw("GROUP_CONCAT(DISTINCT po_no SEPARATOR ', ') as reference_nos"),
                DB::raw("GROUP_CONCAT(DISTINCT order_code SEPARATOR ', ') as order_codes"),
            ])
            ->get()
            ->keyBy('pr_challan_master_id');
        $pr_challan_child_general = $pr_challan_child_general->map(function ($item) {
            $item->reference_nos = array_map('trim', explode(',', $item->reference_nos));
            return $item;
        });
        $query->getCollection()->transform(function ($q, $k) use ($pr_challan_child, $pr_challan_child_general, $request) {
            $q->challan_type_name = null;
            // $q->total_shift_qty = 0;
            $q->total_carton_qty = 0;
            $q->create_time = null;
            $q->po_numbers = [];
            if ($q->challan_type == "0") {
                $q->total_shift_qty = $pr_challan_child[$q->id]->total_shift_qty ?? null;
                $q->total_carton_qty = $pr_challan_child[$q->id]->total_carton_qty ?? null;
                $q->challan_type_name = 'Export';
                $q->po_numbers = $pr_challan_child[$q->id]->reference_nos ?? [];
                $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
                $q->order_codes = '';
            } elseif ($q->challan_type == "1") {
                $q->total_shift_qty = $pr_challan_child_general[$q->id]->total_shift_qty ?? null;
                $q->total_carton_qty = $pr_challan_child_general[$q->id]->total_carton_qty ?? null;
                $q->challan_type_name = 'General/Get Pass';
                $q->po_numbers =  [];
                $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
                $q->order_codes = '';
            } elseif ($q->challan_type == "2") {
                $q->total_carton_qty = 0;
                $q->challan_type_name = 'Wash';
                $q->po_numbers =  [];
                $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
                $q->order_codes = !empty($pr_challan_child_general[$q->id])
                    ? (strlen($pr_challan_child_general[$q->id]->order_codes) > 50
                        ? substr($pr_challan_child_general[$q->id]->order_codes, 0, 50) . '...'
                        : $pr_challan_child_general[$q->id]->order_codes)
                    : '';
            } elseif ($q->challan_type == "3" && $q->rm_garment == 1 && $q->material_type == 1 && $q->to_unit_id == 16) {
                $q->total_shift_qty = $q->total_roll_qty ?? null;
                $q->total_carton_qty = 0;
                $q->challan_type_name = 'RM/Garments';
                $q->po_numbers = [];
                $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
                $q->order_codes = '';
            } elseif ($q->challan_type == "3" && $q->rm_garment == 1 && $q->material_type == 1 && $q->to_unit_id != 16) {
                $q->total_shift_qty = $q->total_roll_qty ?? null;
                $q->total_carton_qty = 0;
                $q->challan_type_name = 'RM/Garments';
                $q->po_numbers =  [];
                $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
                $q->order_codes = '';
            } elseif ($q->challan_type == "3" && $q->rm_garment == 1 && $q->material_type == 2) {
                $q->total_carton_qty = 0;
                $q->challan_type_name = 'RM/Garments (Acc)';
                $q->po_numbers = [];
                $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
                $q->order_codes = '';
            }elseif ($q->challan_type == "3" && $q->rm_garment == 2) {
                $q->total_shift_qty = $pr_challan_child_general[$q->id]->total_shift_qty ?? null;
                $q->total_carton_qty = 0;
                $q->challan_type_name = 'RM/Garments';
                $q->po_numbers =  [];
                $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
                $q->order_codes = '';
            }

            if($q->to_unit_id == 16){
                $q->po_numbers = [];
                $q->hr_unit_short_name = 'GSL';
                $q->destination = $q->replaced_by ?? $q->os_unit_shortcode;
            } else if(($q->unit_id == '' || $q->unit_id == null) && $q->os_unit_id){
                $q->hr_unit_short_name = $q->replaced_by ?? $q->os_unit_shortcode;
                if($q->os_unit_id){
                    $q->destination = $q->to_unit_name;
                }
            } else {
                $q->destination = $q->to_unit_name;
            }
            return $q;
        });
        
        return new QueryBuilderBaseDataTableCollection($query);
    }

    public function dataTableOld(Request $request)
    {
        ini_set('memory_limit', '1024M');
        
        $includeUsers = User::with('employee')->whereHas('employee',function($q){
            $q->where('reporting_to',auth()->user()->associate_id);
        })->pluck('id')->toArray();
        array_push($includeUsers,auth()->user()->id);
        $pr_challan_master = DB::table('mbm_production.pr_challan_master as pcm')
            ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'pcm.ship_mode_id', 'ssm.id')
            ->leftJoin('hr_unit as u','pcm.unit_id','u.hr_unit_id')
            ->leftJoin('hr_unit as u2','pcm.to_unit_id','u2.hr_unit_id')
            ->leftJoin('mr_buyer as b','pcm.mr_buyer_b_id','b.b_id')
            ->leftJoin('users as user','pcm.dispatch_by','user.id')
            ->leftJoin('users as c','pcm.created_by','c.id')
            ->leftJoin('mbm_os.os_units as ou','pcm.os_unit_id','ou.id')
            ->select(
                'pcm.*',
                // 'u.hr_unit_short_name as hr_unit_short_name',
                'u2.hr_unit_short_name as to_unit_name',
                'b.b_name as b_name',
                'ssm.shipping_mode_name as shipping_mode_name',
                'user.name as dispatch_by',
                'ou.shortcode as os_unit_shortcode',
                'ou.replaced_by',
                'ou.address as os_unit_address',
                'c.name as created_by',
                DB::raw("case when pcm.os_unit_id then ou.shortcode else u.hr_unit_short_name end as hr_unit_short_name")
            )
            ->whereNotIn('pcm.challan_type', [6])
            ->when(!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Developer') && !auth()->user()->hasRole('Store Pro User') && !auth()->user()->hasRole('Challan User') && !auth()->user()->hasRole('Commercial Admin') && !auth()->user()->canany(['Export Challan']),function($q) use ($includeUsers){
                $q->whereIn('pcm.created_by',$includeUsers);
            })
            ->when($request->req_type && $request->req_type == 'os', function($q){
                $q->where(function($sub) {
                    $sub->where('pcm.os_unit_id', '>', 0)
                        ->orWhereNotNull('pcm.os_unit_id')
                        ->orWhere('pcm.os_unit_id', '!=', '');
                });
            })
            ->when($request->filled('destination'), function ($q) use ($request) {
                $q->where(function($s)  use ($request){
                    $s->where('u2.hr_unit_short_name', 'like', "%{$request->destination}%")
                     ->orWhere(function($x) use ($request) {
                            $x->whereIn('pcm.unit_id', [1,2,3])
                                ->whereNotNull('pcm.os_unit_id')
                                ->where('ou.shortcode', 'like', "%{$request->destination}%");
                        })
                    ->orWhere('pcm.destination', 'like', "%{$request->destination}%");
                    // ->orWhere('ou.replaced_by', 'like', "%{$request->destination}%");
                });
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
            ->when($request->filled('created_by'), function ($q) use ($request) {
                $q->where('c.name', 'like', "%{$request->created_by}%");
            })
            ->when($request->filled('challan_type_name'), function ($q) use ($request) {
                $q->where('pcm.challan_type', $request->challan_type_name);
            })
            ->when($request->filled('wash_type'), function ($q) use ($request) {
                $q->where('pcm.wash_type', $request->wash_type);
            })
            ->when($request->filled('from_date') && $request->filled('to_date'), function ($q) use ($request) {
                $q->whereBetween('pcm.challan_date', [$request->from_date,$request->to_date]);
            })
            ->when($request->filled('po_no'), function ($q) use ($request) {
                $matchingMasterId1 = DB::table('mbm_production.pr_challan_child as pcc')
                    ->leftJoin('mr_purchase_order as po', 'pcc.po_id', 'po.po_id')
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
            ->when($request->filled('order_code'), function ($q) use ($request) {
                $matchingMasterId1 = DB::table('mbm_production.pr_challan_wash_colors as pcwc')
                    ->where('pcwc.order_code', 'like', "%{$request->order_code}%")
                    ->pluck('pcwc.pr_challan_master_id')
                    ->unique()
                    ->toArray();

                $matchingMasterId2 = DB::table('mbm_production.pr_challan_child_general as pcc')
                    ->where('order_code', 'like', "%{$request->order_code}%")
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
            ->when(!auth()->user()->hasRole('Super Admin') && !auth()->user()->can("GSL Challan"),function($q){
                $q->whereNull('pcm.os_unit_id')
                ->where(function($p){
                    $p->where("unit_id",'<>',16)->orWhere('to_unit_id','<>',16);
                });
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
        ->leftJoin('mr_purchase_order as po', 'pcc.po_id', 'po.po_id')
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
            DB::raw("GROUP_CONCAT(DISTINCT order_code SEPARATOR ', ') as order_codes"),
        ])
        ->get()
        ->keyBy('pr_challan_master_id');
        $pr_challan_child_general = $pr_challan_child_general->map(function ($item) {
            $item->reference_nos = array_map('trim', explode(',', $item->reference_nos));
            return $item;
        });

        // dd($pr_challan_master);

        $query = collect($pr_challan_master)->map(function ($q, $k) use ($pr_challan_child, $pr_challan_child_general, $request) {
            $q->challan_type_name = null;
            // $q->total_shift_qty = 0;
            $q->total_carton_qty = 0;
            $q->create_time = null;
            $q->po_numbers = [];
            if ($q->challan_type == "0") {
                $q->total_shift_qty = $pr_challan_child[$q->id]->total_shift_qty ?? null;
                $q->total_carton_qty = $pr_challan_child[$q->id]->total_carton_qty ?? null;
                $q->challan_type_name = 'Export';
                $q->po_numbers = $pr_challan_child[$q->id]->reference_nos ?? [];
                $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
                $q->order_codes = '';
            } elseif ($q->challan_type == "1") {
                $q->total_shift_qty = $pr_challan_child_general[$q->id]->total_shift_qty ?? null;
                $q->total_carton_qty = $pr_challan_child_general[$q->id]->total_carton_qty ?? null;
                $q->challan_type_name = 'General/Get Pass';
                $q->po_numbers =  [];
                $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
                $q->order_codes = '';
            } elseif ($q->challan_type == "2") {
                $q->total_carton_qty = 0;
                $q->challan_type_name = 'Wash';
                $q->po_numbers =  [];
                $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
                $q->order_codes = !empty($pr_challan_child_general[$q->id])
                    ? (strlen($pr_challan_child_general[$q->id]->order_codes) > 50
                        ? substr($pr_challan_child_general[$q->id]->order_codes, 0, 50) . '...'
                        : $pr_challan_child_general[$q->id]->order_codes)
                    : '';
            } elseif ($q->challan_type == "3" && $q->rm_garment == 1 && $q->material_type == 1 && $q->to_unit_id == 16) {
                $q->total_shift_qty = $q->total_roll_qty ?? null;
                $q->total_carton_qty = 0;
                $q->challan_type_name = 'RM/Garments';
                $q->po_numbers = [];
                $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
                $q->order_codes = '';
            } elseif ($q->challan_type == "3" && $q->rm_garment == 1 && $q->material_type == 1 && $q->to_unit_id != 16) {
                $q->total_shift_qty = $q->total_roll_qty ?? null;
                $q->total_carton_qty = 0;
                $q->challan_type_name = 'RM/Garments';
                $q->po_numbers =  [];
                $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
                $q->order_codes = '';
            } elseif ($q->challan_type == "3" && $q->rm_garment == 1 && $q->material_type == 2) {
                $q->total_carton_qty = 0;
                $q->challan_type_name = 'RM/Garments (Acc)';
                $q->po_numbers = [];
                $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
                $q->order_codes = '';
            }elseif ($q->challan_type == "3" && $q->rm_garment == 2) {
                $q->total_shift_qty = $pr_challan_child_general[$q->id]->total_shift_qty ?? null;
                $q->total_carton_qty = 0;
                $q->challan_type_name = 'RM/Garments';
                $q->po_numbers =  [];
                $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
                $q->order_codes = '';
            }

            if($q->to_unit_id == 16){
                $q->po_numbers = [];
                $q->hr_unit_short_name = 'GSL';
                $q->destination = $q->replaced_by ?? $q->os_unit_shortcode;
            } else if(($q->unit_id == '' || $q->unit_id == null) && $q->os_unit_id){
                $q->hr_unit_short_name = $q->replaced_by ?? $q->os_unit_shortcode;
                if($q->os_unit_id){
                    $q->destination = $q->to_unit_name;
                }
            } else {
                $q->destination = $q->to_unit_name;
            }
            // elseif ($q->challan_type == "4") {
            //     $q->total_shift_qty = $pr_challan_child_general[$q->id]->total_shift_qty ?? null;
            //     $q->total_carton_qty = 0;
            //     $q->challan_type_name = 'Rewash';
            //     $q->po_numbers = $pr_challan_child_general[$q->id]->reference_nos ?? [];
            //     $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
            // } elseif ($q->challan_type == "5") {
            //     $q->total_shift_qty = $pr_challan_child_general[$q->id]->total_shift_qty ?? null;
            //     $q->total_carton_qty = 0;
            //     $q->challan_type_name = 'GSL production';
            //     $q->po_numbers = $pr_challan_child_general[$q->id]->reference_nos ?? [];
            //     $q->create_time = date('Y-m-d H:i', strtotime($q->created_at));
            // }
            return $q;
        });

        if($request->excel == true || $request->csv == true){
            if($request->excel == 'true'){
                $filename = 'challan-report.xlsx';
            }else if($request->csv == 'true'){
                $filename = 'challan-report.csv';
            }
            $wash_type = [1=>'Wash',2=>'Rewash',3=>'Reinstone',4=>'Return Production'];
            $exportedFilePath = (new FastExcel($query))->export($filename, function($row) use ($wash_type) {
                return [
                    'Challan No.' => $row->challan_no,
                    'Unit' => $row->hr_unit_short_name,
                    'Buyer' => $row->b_name,
                    'Ship Mode' => $row->shipping_mode_name,
                    'Challan Type' => $row->challan_type_name,
                    'Wash Type' => isset($wash_type[$row->wash_type]) ? $wash_type[$row->wash_type].' ('.($row->receive_status == 1 ? 'Received' : 'Pending').')' : null,
                    'Destination' => $row->destination,
                    'Total Shipped Qty' => (int) $row->total_shift_qty,
                    'Total Carton Qty' => (int) $row->total_carton_qty,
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


    public function check_challan_no($new_chalan_no){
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

    public function store(Request $request)
    {
        // dd($request->all());
        DB::beginTransaction();
        try {
            $exportInvoices = collect($request->order)->pluck('invoice')->unique()->all();
            $totalHubInvoice = count($exportInvoices) > 0 ? ExportMaster::whereIn('invoice_no',$exportInvoices)->where('is_hub',1)->whereNull('hub_ex_factory_date')->count() : 0;
            if($totalHubInvoice > 0)
            {
                ExportMaster::whereIn('invoice_no',$exportInvoices)->where('is_hub',1)->whereNull('hub_ex_factory_date')->update([
                    'hub_ex_factory_date' => $request->challan_date
                ]);
            }

            $challan_no = $this->check_challan_no(substr($request->challan_no, -9));
            $orderCodes =  implode(',',collect($request->rolls)->pluck('os_order_code')->unique()->toArray());
            $styleNo =  implode(',',collect($request->rolls)->pluck('style')->unique()->toArray());
            $clrName =  implode(',',collect($request->rolls)->pluck('clr_name')->unique()->toArray());
            $artName =  implode(',',collect($request->rolls)->pluck('art_name')->unique()->toArray());

            if($request->material_type == 2 && $request->challan_source == 1) {
                $orderCodes =  implode(', ',collect($request->accessories)->pluck('os_order_code')->unique()->toArray());
                $styleNo =  implode(', ',collect($request->accessories)->pluck('style')->unique()->toArray());
                $clrName =  implode(', ',collect($request->accessories)->pluck('clr_name')->filter()->unique()->toArray());
                $artName =  implode(', ',collect($request->accessories)->pluck('art_name')->filter()->unique()->toArray());
            }

            if ($request->challan_type == 3 && $request->rm_garment == 1 && $request->material_type == 2 && $request->challan_source == 2) {
                $orderCodes =  implode(', ',collect($request->purchaseGoods)->pluck('os_order_code')->unique()->toArray());
                $styleNo =  implode(', ',collect($request->purchaseGoods)->pluck('style')->unique()->toArray());
                $clrName =  implode(', ',collect($request->purchaseGoods)->pluck('clr_name')->filter()->unique()->toArray());
                $artName =  implode(', ',collect($request->purchaseGoods)->pluck('art_name')->filter()->unique()->toArray());
            }

            $transfer_qty = 0;

            if ($request->challan_type == 3 && $request->rm_garment == 1 && $request->material_type == 1) {
                // Sum transferable_qty from rolls
                // dd($request->rolls);
                // $transfer_qty = collect($request->rolls)->sum('transfer_qty');
                // $transfer_qty = collect($request->rolls)->sum('transferable_qty');
                $transfer_qty = collect($request->rolls)->sum('transfering_qty');
            } elseif ($request->challan_type == 3 && $request->rm_garment == 1 && $request->material_type == 2 && $request->challan_source == 1) {
                // Sum transfer_qty from accessories
                $transfer_qty = collect($request->accessories)->sum('transfer_qty');
            } elseif ($request->challan_type == 3 && $request->rm_garment == 1 && $request->material_type == 2 && $request->challan_source == 2) {
                // Sum transfer_qty from purchase goods
                $transfer_qty = collect($request->purchaseGoods)->sum('transfer_qty');
            } elseif($request->challan_type == 2){
                //Wash Challan
                $transfer_qty = collect($request->order)->sum('transfer_qty');
            }else {
                // Sum shift_qty from order (default for challan_type 1, 2, or other cases)
                $transfer_qty = collect($request->order)->sum('shift_qty');
            }
            $transfer_qty = is_numeric($transfer_qty) ? max(0, (float) $transfer_qty) : 0;
            $totalRollQty = $request->total_roll_qty;
            if ($request->challan_type == 3 && $request->rm_garment == 1 && $request->material_type == 1 && $request->to_unit != 16 && empty($request->os_unit_id)) {
                // $totalRollQty = collect($request->rolls)->sum('transferable_qty');
                $transfer_qty = collect($request->rolls)->sum('transfering_qty');
            }

            $pr_challan_master_id = DB::table('mbm_production.pr_challan_master')->insertGetId([
                'unit_id' => $request->req_type == 'os' ? NULL : $request->unit,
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
                'is_hub' => $totalHubInvoice > 0 ? 1 : 0,
                'wash_type' => $request->wash_type ?? null,
                'wash_return_type' => $request->wash_return_type ?? null,
                'rm_garment' => $request->rm_garment ?? null,
                'material_type' => $request->material_type ?? null,
                'os_unit_id' => $request->os_unit_id ?? null,
                'total_rolls' => $request->total_rolls ?? null,
                'total_roll_qty' => $totalRollQty ?? null,
                'total_shift_qty' => $transfer_qty,
                'gi_id' => $request->gi_id ?? null,
                'send_by' => $request->send_by ?? null,
                'order_code' => $orderCodes,
                'style_no' => $styleNo,
                'clr_name' => $clrName,
                'art_name' => $artName,
                'receive_challan' => $request->req_type == 'os' ? 1 : 0,
                'draft_status' => $request->draft_status ?? 1,
            ]);

            if ($request->challan_type == 3 && $request->rm_garment == 1 && $request->material_type == 2 && $request->to_unit == 16) {
                DB::table('mbm_production.pr_challan_master')->where('id', $pr_challan_master_id)->update([
                    'gsl_challan_source' => $request->challan_source,
                ]);
            }

            if (isset($request->tracking_id)) {
                DB::table('tracking_booking')->where('id', $request->tracking_id)->update(['vehicle_no' => $request->vehicle_no, 'truck_load_date' => $request->challan_date]);
            }
           
            if($request->challan_type == 3 && $request->rm_garment == 1 && $request->material_type == 1 && $request->to_unit == -1) {
                $pr_challan_child_general = [];
                foreach ($request->order as $order) {
                     $pr_challan_child_general[] = [
                        'pr_challan_master_id' => $pr_challan_master_id,
                        'po_id' => $order['po_id'] ?? null,
                        'order_id' => $order['order_id'] ?? null,
                        'stl_id' => $order['stl_id'] ?? null,
                        'clr_id' => $order['clr_id'] ?? null,
                        'buyer_id' => $order['buyer_id'] ?? null,
                        'brand_id' => $order['brand_id'] ?? null,
                        'po_qty' => $order['po_qty'] ?? null,
                        'shift_qty' => $order['transfer_qty'] ?? null,
                        'po_no' => $order['po_no'] ?? null,
                        'order_code' => $order['order_code'] ?? null,
                        'stl_no' => $order['stl_no'] ?? null,
                        'clr_name' => $order['clr_name'] ?? null,
                        'remarks' => $order['remarks'] ?? null,
                    ];
                }
                if (count($pr_challan_child_general) != 0) {
                    DB::table('mbm_production.pr_challan_child_general')->insert($pr_challan_child_general);
                }

                if ($pr_challan_master_id) {
                    $challanMaster = PrChallanMaster::find($pr_challan_master_id);
                    
                    $challanMaster->update([
                        'is_transfer_to_other_unit' => PrChallanMaster::TRANS_OTHER_UNIT
                    ]);
                }
                
                $challan_rolls = [];
                $date = date('Y-m-d H:i:s');
                // dd($request->rolls);
                foreach ($request->rolls as $roll) {
                    if (is_null($roll['order_id']) && !is_null($roll['gi_order_id'])) {
                        $roll['order_id'] = $roll['gi_order_id'];
                    }
                    if (is_null($roll['order_code']) && !is_null($roll['gi_order_code'])) {
                        $roll['order_code'] = $roll['gi_order_code'];
                    }
                    $challan_rolls[] = collect($roll)
                                        ->except(['serial','checked','id'])
                                        ->merge(['fcr_id' => $roll['id'],'pr_challan_master_id'=>$pr_challan_master_id,'created_at' => $date])
                                        ->all();
                }

                DB::table('mbm_production.pr_challan_child_general')->insert( // INSERTING ROLLS TO CHILD GENERAL TABLE
                    collect($challan_rolls)
                        ->map(function ($item) { // ASSIGN NEW ELEMENT AND REMOVE SOME ELEMENT FORM $item
                            // ASSIGNING
                            $item['transfer_qty'] = $item["transferable_qty"];
                            
                            // REMOVING
                            unset($item["transferable_qty"]);
                            unset($item["gi_order_id"]);
                            unset($item["gi_order_code"]);
                            
                            return $item;
                        })
                        ->toArray()
                );

                $rolls = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                        ->join('mbm_store_inventory.fabric_colors as c','f.fc_id','c.id')
                        ->join('mbm_store_inventory.gate_in as g','f.gi_id','g.id')
                        ->leftJoin('mr_order_entry as o','f.order_id','o.order_id')
                        ->leftJoin('mr_style as s','f.stl_id','s.stl_id')
                        ->leftJoin('mr_purchase_order as po','f.po_id','po.po_id')
                        ->leftJoin('mbm_store_inventory.st_inventory as inv','f.roll_no','inv.roll')
                        ->leftJoin('mbm_store_inventory.gate_in_details as gid','f.gi_details_id','gid.id')
                        ->where('f.gi_id',$request->gi_id)
                        ->whereIn('f.id',collect($request->rolls)->pluck('id')->toArray())
                        ->selectRaw("f.*,c.pm_clr_name,c.pm_clr_addt_name,c.pm_clr_id,c.pm_clr_code, f.aw_clr_id,f.aw_clr_name,
                        f.aw_clr_addt_name, f.aw_clr_code,gid.mr_cat_item_id,g.receiver_unit_id,inv.bin_id,c.art_id as article_id,CONCAT_WS('_',c.pm_clr_id,c.art_id) as color_article,
                        CONCAT(CONCAT(CONCAT(CONCAT(f.order_id,'_',f.aw_clr_id),'_',gid.mr_cat_item_id),'_',f.art_id),'_',g.receiver_unit_id) AS stock_key, 
                        CASE WHEN inv.roll IS NOT NULL THEN inv.remaining_qty ELSE f.inv_yds END as transferable_qty")
                        ->orderBy('f.id','asc')
                        ->get();

                $rollNos = collect($rolls)->pluck('roll_no')->all();
                $placeholders = implode(',', array_fill(0, count($rollNos), '?'));

                DB::update("
                    UPDATE mbm_store_inventory.st_stocks s
                    JOIN (
                        SELECT 
                            inv.order_id,
                            inv.clr_id,
                            inv.art_id,
                            inv.item_id,
                            inv.unit_id,
                            SUM(CASE WHEN inv.roll_stage = 1 THEN inv.remaining_qty ELSE 0 END) as inv_qty,
                            SUM(CASE WHEN inv.roll_stage = 2 THEN inv.remaining_qty ELSE 0 END) as stock_qty,
                            SUM(CASE WHEN inv.roll_stage = 3 THEN inv.remaining_qty ELSE 0 END) as leftover_qty
                        FROM mbm_store_inventory.st_inventory inv
                        WHERE inv.roll IN ($placeholders)
                        GROUP BY inv.order_id, inv.clr_id, inv.art_id, inv.item_id, inv.unit_id
                    ) x
                    ON s.order_id = x.order_id
                    AND s.clr_id = x.clr_id
                    AND s.art_id = x.art_id
                    AND s.item_id = x.item_id
                    AND s.unit_id = x.unit_id
                    SET 
                        s.qty = CASE 
                                    WHEN s.qty - x.inv_qty >= 0 THEN s.qty - x.inv_qty 
                                    ELSE s.qty 
                                END,
                        s.stock = CASE 
                                    WHEN s.stock - x.stock_qty >= 0 THEN s.stock - x.stock_qty 
                                    ELSE s.stock 
                                END,
                        s.leftover_qty = CASE 
                                    WHEN s.leftover_qty - x.leftover_qty >= 0 THEN s.leftover_qty - x.leftover_qty 
                                    ELSE s.leftover_qty 
                                END
                    ", $rollNos);
                // $calculatedStocks = DB::table('mbm_store_inventory.st_inventory as inv')->select(
                //     'inv.order_id',
                //     'inv.clr_id',
                //     'inv.art_id',
                //     'inv.item_id',
                //     'inv.unit_id',
                //     DB::raw("SUM(CASE WHEN inv.roll_stage = 1 THEN inv.remaining_qty ELSE 0 END) as inv_qty"),
                //     DB::raw("SUM(CASE WHEN inv.roll_stage = 2 THEN inv.remaining_qty ELSE 0 END) as stock_qty"),
                //     DB::raw("SUM(CASE WHEN inv.roll_stage = 3 THEN inv.remaining_qty ELSE 0 END) as leftover_qty")
                // )
                // ->whereIn('roll', $rollNos)
                // ->groupBy('order_id', 'clr_id', 'art_id', 'item_id', 'unit_id')
                // ->get();

                // if ($calculatedStocks->count() > 0) {

                //     $calculatedStocks->each(function($item) {

                //         $query = DB::table("mbm_store_inventory.st_stocks")
                //             ->where('order_id', $item->order_id)
                //             ->where('clr_id', $item->clr_id)
                //             ->where('art_id', $item->art_id)
                //             ->where('item_id', $item->item_id)
                //             ->where('unit_id', $item->unit_id);

                //         if ($query->exists()) {
                //             $query->update([
                //                 'qty' => DB::raw("qty - {$item->inv_qty}"),
                //                 'stock' => DB::raw("stock - {$item->stock_qty}"),
                //                 'leftover_qty' => DB::raw("leftover_qty - {$item->leftover_qty}")
                //             ]);
                //         }

                //     });
                // }

                $bin_rolls = collect($rolls)->whereNotNull('bin_id');
                // dd($bin_rolls);

                $rollIds = collect($rolls)->pluck('id')->all();//plucked all roll ids
                $rollNos = collect($rolls)->pluck('roll_no')->all();
                if($bin_rolls->count() > 0) { // binned roll selected, MAKE FABRIC FLOTABLE
                    DB::table("mbm_store_inventory.st_inventory as i")
                        ->whereIn('roll', (array) $rollNos) // ensures array
                        ->update([
                            'unit_id'          => (int) PrChallanMaster::SELLING_MARK_UNIT,
                            'inp_from_unit_id' => (int) $request->unit,
                            'inp_to_unit_id'   => (int) PrChallanMaster::SELLING_MARK_UNIT,
                        ]);
                }

                DB::table("mbm_store_inventory.fabric_color_rolls as f") // MAKE FABRIC FLOATABLE
                    ->whereIn('f.roll_no', (array) $rollNos) // ensures array
                    ->update([
                        'unit_id'          => (int) PrChallanMaster::SELLING_MARK_UNIT,
                        'inp_from_unit_id' => (int) $request->unit,
                        'inp_to_unit_id'   => (int) PrChallanMaster::SELLING_MARK_UNIT,
                    ]);
                // if ($request->saveOrTransfer == 1) {
                //     DB::table('mbm_store_inventory.fabric_wash_shrinkages')->whereIn('fcr_id',$rollIds)->delete();
                //     DB::table('mbm_store_inventory.fabric_four_point_defects')->whereIn('fcr_id',$rollIds)->delete();
                // }
                $createdBy = auth()->user()->id;
                $challan_no = $request->challan_no;

                $challnRolls = [];

                foreach ($rolls as $key => $roll) {
                    $challnRolls[] = collect($roll)->only([
                        'bin_id', 'art_id', 'pm_clr_id', 'pm_clr_name', 'pm_clr_addt_name', 'pm_clr_code', 'aw_clr_id', 'aw_clr_name',
                        'aw_clr_addt_name', 'aw_clr_code', 'sup_roll_no', 'cutable_width', 'inv_width', 'act_width', 'inv_yds',
                        'act_yds', 'inv_mtr', 'lot_no', 'shrinkage_group', 'shade', 'fp_status', 'wash_shrinkage_status','unit_id','inspection_result_id'
                    ])->merge(['tc_id' => $pr_challan_master_id, 'fcr_id' => $roll->id,'challan_type'=>2,'created_at' => date('Y-m-d H:i:s')])->all();
                }
                if(count($challnRolls))
                {
                    TransferChallanRoll::insert($challnRolls);
                }
            } else {
                if ($request->challan_type == 0) {//Export Challan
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
                } elseif ($request->challan_type == 2) {//Wash Challan
                    
                    // if($request->unit == 1 || $request->to_unit == 1)
                    // {
                    //     $pr_challan_wash_colors = [];
                    //     foreach ($request->order as $order) {
                    //         $pr_challan_wash_colors[] = [
                    //             'pr_challan_master_id' => $pr_challan_master_id,
                    //             'order_id' => $order['order_id'] ?? null,
                    //             'stl_id' => $order['stl_id'] ?? null,
                    //             'clr_id' => $order['clr_id'] ?? null,
                    //             'clr_qty' => $order['clr_qty'] ?? null,
                    //             'shift_qty' => $order['transfer_qty'] ?? null,
                    //             'reject_qty' => (isset($order['reject_qty']) && $order['reject_qty'] > 0 ? $order['reject_qty'] : 0),
                    //             'order_code' => $order['order_code'] ?? null,
                    //             'stl_no' => $order['stl_no'] ?? null,
                    //             'clr_name' => $order['clr_name'] ?? null,
                    //             'remarks' => $order['remarks'] ?? null,
                    //         ];
                    //         // // --- Only apply wash logic for specific unit/type
                    //         if (in_array($request->unit, [8, 17]) && $request->wash_type == 5 && $request->wash_return_type == 1) {
                    //             if($order['wash_delivery_qty'] > ($order['wash_receive_qty']-$order['transfer_qty']))
                    //             {
                    //                 DB::rollBack();
                    //                 $data['message'] = "Order ".$order['order_code'].": wash delivery quantity must be less than received qty";
                    //                 return $data;
                    //             }
                    //         }
                    //         if (in_array($request->unit, [8, 17]) && $request->wash_type == 5 && $request->wash_return_type == 2) {
                    //             if($order['reinstone_delivery_qty'] > ($order['reinstone_receive_qty'] -  $order['transfer_qty']))
                    //             {
                    //                 DB::rollBack();
                    //                 $data['message'] = "Order ".$order['order_code'].": rhinestone delivery quantity must be less than received qty";
                    //                 return $data;
                    //             }
                    //         }

                    //     }
                    //     if (count($pr_challan_wash_colors) > 0) {
                    //         PrChallanWashColor::insert($pr_challan_wash_colors);
                    //     }
                    // }else{
                        $pr_challan_wash_colors = [];
                        $pr_challan_child_po = [];
                        if(collect($request->order)->whereNull('transfer_qty')->count() > 0)
                        {
                            $data['type'] = 'error';
                            $data['message'] = 'Please enter transfer qty';
                            return $data;
                        }
                        foreach ($request->order as $order) {
                            // dd($order);
        
                            $po = PurchaseOrder::where('po_id', $order['po_id'])->lockForUpdate()->firstOrFail();
                            if(in_array($request->unit,[8,17])){
                                $dirty = false;
                                if($request->to_unit != 1 && $request->wash_type == 1 && ((($po->wash_delivery_qty ?? 0) + $order['transfer_qty']) > ($po->wash_receive_qty ?? 0)))
                                {
                                    DB::rollBack();
                                    $data['message'] = "PO No ".$order['po_no'].": Total wash delivery quantity can not exceed the received quantity.";
                                    return $data;
                                }
                                if($request->wash_type == 1 && ((($po->wash_delivery_qty ?? 0) + $order['transfer_qty']) <= ($po->wash_receive_qty ?? 0))) {
                                    $po->wash_delivery_qty = (($po->wash_delivery_qty ?? 0) + $order['transfer_qty']);
                                    $dirty = true;
                                }
                                if(($request->to_unit != 1 && $request->wash_type == 3 && (($po->reinstone_delivery_qty ?? 0) + $order['transfer_qty']) > ($po->reinstone_receive_qty ?? 0)))
                                {
                                    DB::rollBack();
                                    $data['message'] = "PO No ".$order['po_no'].": Total reinstone delivery quantity can not exceed the received quantity.";
                                    return $data;
                                }
                                
                                if(($request->wash_type == 3 && (($po->reinstone_delivery_qty ?? 0) + $order['transfer_qty']) <= ($po->reinstone_receive_qty ?? 0)))
                                {
                                    $po->reinstone_delivery_qty = (($po->reinstone_delivery_qty ?? 0) + $order['transfer_qty']);
                                    $dirty = true;
                                }
                                
                                if($request->to_unit != 1 && $request->wash_type == 5 && $request->wash_return_type == 1 && (($po->wash_delivery_qty ?? 0) > (($po->wash_receive_qty ?? 0) - $order['transfer_qty'])))
                                {
                                    DB::rollBack();
                                    $data['message'] = "PO No ".$order['po_no'].": wash delivery quantity must be less than received qty.";
                                    return $data;
                                }
                                if($request->to_unit != 1 && $request->wash_type == 5 && $request->wash_return_type == 2 && (($po->reinstone_delivery_qty ?? 0) > (($po->reinstone_receive_qty ?? 0) - $order['transfer_qty'])))
                                {
                                    DB::rollBack();
                                    $data['message'] = "PO No ".$order['po_no'].": rhinestone delivery quantity must be less than received qty.";
                                    return $data;
                                }
                                if ($dirty) {
                                    if(!$po->save()) {
                                        DB::rollBack();
                                        $data['message'] = "Failed to save PO data.";
                                        return $data;
                                    }
                                }
                            }else{
                                $dirty = false;
                                if($request->unit != 1 && $request->wash_type ==  1 &&  $order['transfer_qty'] > $order['balance_qty'])
                                {
                                    DB::rollBack();
                                    $data['message'] = "PO No ".$order['po_no'].": wash send quantity must be less than balance qty.";
                                    return $data;
                                }
                                if($request->wash_type == 1)
                                {
                                    $po->wash_receive_qty = (($po->wash_receive_qty ?? 0) + $order['transfer_qty']);
                                    $dirty = true;
                                }
                                if($request->wash_type == 3)
                                {
                                    $po->reinstone_receive_qty = (($po->reinstone_receive_qty ?? 0) + $order['transfer_qty']);
                                    $dirty = true;
                                }

                            
                                if($request->unit != 1 && $request->wash_type == 4 && $request->wash_return_type == 1 && (($po->wash_delivery_qty ?? 0) < $order['transfer_qty']))
                                {
                                    DB::rollBack();
                                    $data['message'] = "PO No ".$order['po_no'].": wash delivery quantity ".$order['transfer_qty']." must be less than received qty ".($po->wash_delivery_qty ?? 0);
                                    return $data;
                                }
                                
                                if($request->unit != 1 && $request->wash_type == 4 && $request->wash_return_type == 2 && (($po->reinstone_delivery_qty ?? 0) < $order['transfer_qty']))
                                {
                                    DB::rollBack();
                                    $data['message'] = "PO No ".$order['po_no'].": rhinestone delivery quantity ".$order['transfer_qty']." must be less than received qty ".($po->reinstone_delivery_qty ?? 0);
                                    return $data;
                                }
                                if ($dirty) {
                                    $po->save();
                                }
                            }
                            
                            $groupKey = $order['order_id'].'-'.$order['clr_id'];
                            $pr_challan_child_po[] = [
                                'pr_challan_master_id' => $pr_challan_master_id,
                                'order_id'             => $order['order_id'],
                                'stl_id'               => $order['stl_id'],
                                'clr_id'               => $order['clr_id'],
                                'shift_qty'            => $order['transfer_qty'],
                                'reject_qty'           => (isset($order['reject_qty']) && $order['reject_qty'] > 0 ? $order['reject_qty'] : 0),
                                'stl_no'               => $order['stl_no'] ?? null,
                                'order_code'           => $order['order_code'] ?? null,
                                'clr_name'             => $order['clr_name'] ?? null,
                                'po_id'                => $order['po_id'] ?? null,
                                'po_no'                => $order['po_no'] ?? null,
                                'po_qty'               => $order['po_qty'] ?? null,
                                'remarks'              => $order['remarks'] ?? null,
                            ];
                            if(!isset($pr_challan_wash_colors[$groupKey]))
                            {
                                $pr_challan_wash_colors[$groupKey] = [
                                    'pr_challan_master_id' => $pr_challan_master_id,
                                    'order_id'             => $order['order_id'],
                                    'stl_id'               => $order['stl_id'],
                                    'clr_id'               => $order['clr_id'],
                                    'clr_qty'              => $order['po_qty'],
                                    'shift_qty'            => $order['transfer_qty'],
                                    'reject_qty'           => (isset($order['reject_qty']) && $order['reject_qty'] > 0 ? $order['reject_qty'] : 0),
                                    'order_code'           => $order['order_code'] ?? null,
                                    'stl_no'               => $order['stl_no'] ?? null,
                                    'clr_name'             => $order['clr_name'] ?? null,
                                    'remarks'              => $order['remarks'] ?? null,
                                ];
                            } else {
                                $pr_challan_wash_colors[$groupKey]['clr_qty'] += $order['po_qty'];
                                $pr_challan_wash_colors[$groupKey]['shift_qty'] += $order['transfer_qty'];
                                $pr_challan_wash_colors[$groupKey]['reject_qty'] += (isset($order['reject_qty']) && $order['reject_qty'] > 0 ? $order['reject_qty'] : 0);
                            }
                        }
                        if (count($pr_challan_wash_colors) > 0) {
                            $washOrderColor = PrChallanWashColor::insert(array_values($pr_challan_wash_colors));
                            if(!$washOrderColor) {
                                DB::rollBack();
                                $data['message'] = "Failed to save wash color details.";
                                return $data;
                            }
                        }
                        if (!empty($pr_challan_child_po)) {
                            $washPo = PrChallanChildGeneral::insert($pr_challan_child_po);
                            if(!$washPo) {
                                DB::rollBack();
                                $data['message'] = "Failed to save wash PO details.";
                                return $data;
                            }
                        }
                    // }

                } elseif($request->challan_type == 1) {//General/Get Pass Challan
                    $pr_challan_child_general = [];
                    foreach ($request->order as $order) {
                        $childInsert = [
                            'pr_challan_master_id' => $pr_challan_master_id,
                            'item' => $order['item'] ?? null,
                            'po_no' => $order['po_no'] ?? null,
                            'buyer_id' => $order['buyer_id'] ?? null,
                            'brand_id' => $order['brand'] ?? null,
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
                } elseif ($request->challan_type == 3 && $request->rm_garment == 2) {
                    $pr_challan_child_general = [];
                    foreach ($request->order as $order) {
                        $pr_challan_child_general[] = [
                            'pr_challan_master_id' => $pr_challan_master_id,
                            'po_id' => $order['po_id'] ?? null,
                            'order_id' => $order['order_id'] ?? null,
                            'stl_id' => $order['stl_id'] ?? null,
                            'clr_id' => $order['clr_id'] ?? null,
                            'buyer_id' => $order['buyer_id'] ?? null,
                            'brand_id' => $order['brand_id'] ?? null,
                            'po_qty' => $order['po_qty'] ?? null,
                            'shift_qty' => $order['transfer_qty'] ?? null,
                            'po_no' => $order['po_no'] ?? null,
                            'order_code' => $order['order_code'] ?? null,
                            'stl_no' => $order['stl_no'] ?? null,
                            'clr_name' => $order['clr_name'] ?? null,
                            'remarks' => $order['remarks'] ?? null,
                        ];
                    }
                    if (count($pr_challan_child_general) != 0) {
                        DB::table('mbm_production.pr_challan_child_general')->insert($pr_challan_child_general);
                    }
                } elseif ($request->challan_type == 3 && $request->rm_garment == 1 && $request->material_type == 1 && $request->to_unit == 16) { // FABRIC TRANSFER TO GSL
                    $gsl_challan_rolls = [];
                    $fcr_ids = [];
                    $st_inv_ids = [];
                    $date = date('Y-m-d H:i:s');
                    $newFCR = [];
                    $newStInv = [];
                    $fcrQty = [];
                    $StInvQty = [];

                    $rollsByRollNo = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                            ->whereIn('f.id',collect($request->rolls)->pluck('fcr_id')->toArray())
                            ->selectRaw("f.warehouse_id, f.bin_id as f_bin_id, f.roll_no")
                            ->orderBy('f.id','asc')
                            ->get()->keyBy('roll_no');
                            // dd($rollsByRollNo);

                    foreach ($request->rolls as $roll) {
                        if($roll['transfer_qty'] > 0 && (($roll['actual_qty'] - $roll['transfer_qty']) > 0))
                        {
                            $newFCR[] = $roll['fcr_id'];
                            $newStInv[] = $roll['st_inv_id'];
                        }
                        $fcr_ids[] = $roll['fcr_id'];
                        $st_inv_ids[] = $roll['st_inv_id'];
                        $fcrQty[$roll['fcr_id']] = $roll['transfer_qty'];
                        $StInvQty[$roll['st_inv_id']] = $roll['transfer_qty'];
                        $roll['warehouse_id'] = $rollsByRollNo[$roll['roll_no']]->warehouse_id;
                        $roll['bin_id'] = $rollsByRollNo[$roll['roll_no']]->f_bin_id;
                        $gsl_challan_rolls[] = collect($roll)->merge(['pr_challan_master_id'=>$pr_challan_master_id,'created_at' => $date])->all();
                    }
                    
                    if(count($gsl_challan_rolls) > 0)
                    {
                        DB::table('mbm_production.pr_challan_child_general')->insert($gsl_challan_rolls);
                        if($request->draft_status == 2)
                        {
                            $cloneRolls = FabricColorRoll::whereIn('id',$newFCR)->get();
                            $newRoll = [];
                            $cloneDate = date('Y-m-d H:i:s');
                            if(!$cloneRolls->isEmpty())
                            {
                                
                                $clonedFCRIds = [];
                                foreach ($cloneRolls as $roll) {
                                    $rollData = collect($request->rolls)->where('fcr_id',$roll->id)->first();
                                    $newRollNo = $roll->roll_no.'01';
                                    $newRoll[$roll->roll_no] = $newRollNo;
                                    $clonedRoll = $roll->replicate();
                                    $clonedRoll->roll_no = $newRollNo;
                                    $clonedRoll->inv_yds = $rollData['actual_qty'] - ($rollData['transfer_qty'] ?? 0);
                                    $clonedRoll->inv_mtr =  round($clonedRoll->inv_yds * 0.9144,2);
                                    $clonedRoll->act_yds = null;
                                    $clonedRoll->created_at = $cloneDate;
                                    $clonedRoll->updated_at = $cloneDate;
                                    $clonedRoll->ref_fcr_id = $roll->id;
                                    $clonedRoll->save();
                                    $clonedFCRIds[] = $clonedRoll->id;
                                }
                            
                            }
                            //Clone St Inventory
                            $cloneStInvs = StInventory::whereIn('id',$newStInv)->get();
                            if(!$cloneStInvs->isEmpty())
                            {
                            foreach ($cloneStInvs as $stInv) {
                                    $rollData = collect($request->rolls)->where('st_inv_id',$stInv->id)->first();
                                    $clonedStInv = $stInv->replicate();
                                    $clonedStInv->roll = $newRoll[$stInv->roll] ?? $stInv->roll.'01';
                                    $clonedStInv->qty =  $rollData['actual_qty'] - ($rollData['transfer_qty'] ?? 0);
                                    $clonedStInv->remaining_qty =  $rollData['actual_qty'] - ($rollData['transfer_qty'] ?? 0);
                                    $clonedStInv->issued_qty = 0;
                                    $clonedStInv->laysheet_remaining_qty = null;
                                    $clonedStInv->laysheet_status = 0;
                                    $clonedStInv->created_at = $cloneDate;
                                    $clonedStInv->updated_at = $cloneDate;
                                    $clonedStInv->save();
                                }
                            }
                            $fabricRolls = FabricColorRoll::whereIn('id',$fcr_ids)->lockForUpdate()->get();
                            foreach ($fabricRolls as $key => $fabric_roll) {
                                $fabric_roll->unit_id = 16;
                                $fabric_roll->inv_yds = $fcrQty[$fabric_roll->id] ?? $fabric_roll->inv_yds;
                                $fabric_roll->inv_mtr =  round($fabric_roll->inv_yds * 0.9144,2);
                                $fabric_roll->act_yds = $fcrQty[$fabric_roll->id] ?? ($fabric_roll->act_yds > 0 ? $fabric_roll->act_yds : null);
                                $fabric_roll->save();
                            }
                            if(count($st_inv_ids))
                            {
                                $stockGroups = StInventory::whereIn('id',$st_inv_ids)
                                ->selectRaw("order_id,clr_id,art_id,item_id,SUM(remaining_qty) as qty,roll_stage")
                                ->groupBy('order_id','clr_id','art_id','item_id','unit_id','roll_stage')
                                ->get();

                                if(!$stockGroups->isEmpty())
                                {
                                    foreach ($stockGroups as $stock) {
                                        $stStock = StStocks::where([
                                            'order_id' => $stock->order_id,
                                            'clr_id' => $stock->clr_id,
                                            'art_id' => $stock->art_id,
                                            'item_id' => $stock->item_id,
                                            'unit_id' => $request->to_unit,
                                        ])->lockForUpdate()->first();
                                        if($stStock)
                                        {
                                            if($stock->roll_stage == 1)
                                            {
                                                $stStock->qty = $stStock->qty - $stock->qty;
                                            }elseif ($stock->roll_stage == 2) {
                                                $stStock->stock = $stStock->stock - $stock->qty;
                                            }elseif ($stock->roll_stage == 3) {
                                                $stStock->leftover_qty = $stStock->leftover_qty - $stock->qty;
                                            }
                                            $stStock->save();
                                        }
                                    }
                                }
                                $stInvRolls = StInventory::whereIn('id',$st_inv_ids)->lockForUpdate()->get();
                                foreach ($stInvRolls as $st_inv_roll) {
                                    $st_inv_roll->unit_id = 16;
                                    $st_inv_roll->qty = $StInvQty[$st_inv_roll->id] ?? $st_inv_roll->qty;
                                    $st_inv_roll->remaining_qty = 0;
                                    $st_inv_roll->issued_qty = $StInvQty[$st_inv_roll->id]; 
                                    $st_inv_roll->save();

                                }
                            }
                        }
                    }
                } elseif ($request->challan_type == 3 && $request->rm_garment == 1 && $request->material_type == 1 && $request->to_unit != 16 && empty($request->os_unit_id)) { // FABRIC TRANSFER TO REGULAR UNIT
                    
                    if ($pr_challan_master_id) {
                        $challanMaster = PrChallanMaster::find($pr_challan_master_id);
                        
                        $challanMaster->update([
                            'store_rcv_status' => PrChallanMaster::STORE_RCV_STATUS_FLOATING,
                            'inspection_data_clearable' => $request->clear_inspection_data,
                        ]);
                    }
                    
                    $challan_rolls = [];
                    $date = date('Y-m-d H:i:s');
                    // dd($request->rolls);
                    foreach ($request->rolls as $roll) {
                        if (is_null($roll['order_id']) && !is_null($roll['gi_order_id'])) {
                            $roll['order_id'] = $roll['gi_order_id'];
                        }
                        if (is_null($roll['order_code']) && !is_null($roll['gi_order_code'])) {
                            $roll['order_code'] = $roll['gi_order_code'];
                        }
                        $challan_rolls[] = collect($roll)
                                            ->except(['serial','checked','id'])
                                            ->merge(['fcr_id' => $roll['id'],'pr_challan_master_id'=>$pr_challan_master_id,'created_at' => $date])
                                            ->all();
                    }

                    $newFCR = [];
                    $newStInv = [];

                    $rollsByRollNo = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                            ->whereIn('f.roll_no', collect($request->rolls)->pluck('roll_no')->toArray())
                            ->selectRaw("f.id, f.warehouse_id, f.bin_id as f_bin_id, f.roll_no")
                            ->orderBy('f.id','asc')
                            ->get()->keyBy('roll_no');

                    foreach ($request->rolls as $roll) {
                        // dd($request->rolls);
                        if($roll['transferable_qty'] > 0 && (($roll['transferable_qty'] - $roll['transfering_qty']) > 0))
                        {
                            $newFCR[] = $roll['roll_no'];
                            $newStInv[] = $roll['roll_no'];
                        }
                    }

                    // Clone Fabric Color Rolls
                    $cloneRolls = FabricColorRoll::whereIn('roll_no',$newFCR)->get();
                    $newRoll = [];
                    $cloneDate = date('Y-m-d H:i:s');
                    if(!$cloneRolls->isEmpty()) {
                        $clonedFCRIds = [];
                        foreach ($cloneRolls as $roll) {
                            $rollData = collect($request->rolls)->where('roll_no',$roll->roll_no)->first();
                            $newRollNo = $roll->roll_no . '02';
                            $newRoll[$roll->roll_no] = $newRollNo;
                            $clonedRoll = $roll->replicate();
                            $clonedRoll->roll_no = $newRollNo;
                            $clonedRoll->inv_yds = $rollData['transferable_qty'] - ($rollData['transfering_qty'] ?? 0);
                            $clonedRoll->inv_mtr =  round($clonedRoll->inv_yds * 0.9144, 2);
                            $clonedRoll->act_yds = null;
                            $clonedRoll->created_at = $cloneDate;
                            $clonedRoll->updated_at = $cloneDate;
                            $clonedRoll->ref_fcr_id = $rollsByRollNo[$roll->roll_no]->id;
                            $clonedRoll->unit_id = null;
                            $clonedRoll->inp_from_unit_id = (int) $request->unit;
                            $clonedRoll->inp_to_unit_id = (int) $request->to_unit;
                            $clonedRoll->save();
                            $clonedFCRIds[] = $clonedRoll->id;
                        }
                    }

                    //Clone St Inventory
                    $cloneStInvs = StInventory::whereIn('roll', $newStInv)->get();
                    // dd($cloneStInvs);
                    if(!$cloneStInvs->isEmpty()) {
                    foreach ($cloneStInvs as $stInv) {
                            $rollData = collect($request->rolls)->where('roll', $stInv->roll_no)->first();
                            $clonedStInv = $stInv->replicate();
                            $clonedStInv->roll = $newRoll[$stInv->roll] ?? $stInv->roll . '02';
                            $clonedStInv->qty =  $rollData['transferable_qty'] - ($rollData['transfering_qty'] ?? 0);
                            $clonedStInv->remaining_qty =  $rollData['transferable_qty'] - ($rollData['transfering_qty'] ?? 0);
                            $clonedStInv->issued_qty = 0;
                            $clonedStInv->laysheet_remaining_qty = null;
                            $clonedStInv->laysheet_status = 0;
                            $clonedStInv->created_at = $cloneDate;
                            $clonedStInv->updated_at = $cloneDate;
                            $clonedStInv->unit_id = null;
                            $clonedStInv->inp_from_unit_id = (int) $request->unit;
                            $clonedStInv->inp_to_unit_id = (int) $request->to_unit;
                            $clonedStInv->save();
                        }
                    }

                    $rolls = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                            ->join('mbm_store_inventory.fabric_colors as c','f.fc_id','c.id')
                            ->join('mbm_store_inventory.gate_in as g','f.gi_id','g.id')
                            ->leftJoin('mr_order_entry as o','f.order_id','o.order_id')
                            ->leftJoin('mr_style as s','f.stl_id','s.stl_id')
                            ->leftJoin('mr_purchase_order as po','f.po_id','po.po_id')
                            ->leftJoin('mbm_store_inventory.st_inventory as inv','f.roll_no','inv.roll')
                            ->leftJoin('mbm_store_inventory.gate_in_details as gid','f.gi_details_id','gid.id')
                            // ->where('f.gi_id',$request->gi_id)
                            ->whereIn('f.id',collect($request->rolls)->pluck('id')->toArray())
                            ->selectRaw("f.*, f.bin_id as f_bin_id,c.pm_clr_name,c.pm_clr_addt_name,c.pm_clr_id,c.pm_clr_code, f.aw_clr_id,f.aw_clr_name,
                            f.aw_clr_addt_name, f.aw_clr_code,gid.mr_cat_item_id,g.receiver_unit_id,inv.bin_id,c.art_id as article_id,CONCAT_WS('_',c.pm_clr_id,c.art_id) as color_article,
                            CONCAT(CONCAT(CONCAT(CONCAT(f.order_id,'_',f.aw_clr_id),'_',gid.mr_cat_item_id),'_',f.art_id),'_',g.receiver_unit_id) AS stock_key, 
                            CASE WHEN inv.roll IS NOT NULL THEN inv.remaining_qty ELSE f.inv_yds END as transferable_qty")
                            ->orderBy('f.id','asc')
                            ->get();

                    $rollsByRollNo = $rolls->keyBy('roll_no');

                    $partialTransferedMainRolls = [];
                    collect($challan_rolls)->map(function ($item) use (&$partialTransferedMainRolls) {
                        if (round($item['transferable_qty'], 2) != round($item['transfering_qty'], 2)) {
                            $partialTransferedMainRolls[] = $item['roll_no'];
                        }
                    });

                    if (!empty($partialTransferedMainRolls)) {
                        foreach ($partialTransferedMainRolls as $roll) {
                            $clnRoll = collect($challan_rolls)
                                ->where('roll_no', $roll)
                                ->first();

                            if (!$clnRoll) {
                                continue;
                            }

                            $deductQty = round(
                                (float) $clnRoll['transferable_qty'] - (float) $clnRoll['transfering_qty'],
                                2
                            );

                            if ($deductQty <= 0) {
                                continue;
                            }

                            DB::table('mbm_store_inventory.st_inventory')
                                ->where('roll', $roll)
                                ->decrement('remaining_qty', $deductQty);
                        }
                    }

                    DB::table('mbm_production.pr_challan_child_general')->insert( // INSERTING ROLLS TO CHILD GENERAL TABLE
                        collect($challan_rolls)
                            ->map(function ($item) use ($rollsByRollNo) { // ASSIGN NEW ELEMENT AND REMOVE SOME ELEMENT FORM $item
                                // ASSIGNING
                                if (round($item['transferable_qty'], 2) != round($item["transfering_qty"], 2)) {
                                    $item['roll_no'] = $item['roll_no'] . '02';
                                    $item['is_partial'] = true;
                                }
                                $item['transfer_qty'] = $item["transfering_qty"];
                                $item['warehouse_id'] = $rollsByRollNo[$item['roll_no']]->warehouse_id ?? null;
                                $item['bin_id'] = $rollsByRollNo[$item['roll_no']]->f_bin_id ?? null;
                                
                                // REMOVING
                                unset($item["transfering_qty"]);
                                unset($item["transferable_qty"]);
                                unset($item["gi_order_id"]);
                                unset($item["gi_order_code"]);
                                
                                return $item;
                            })
                            ->toArray()
                    );

                    $bin_rolls = collect($rolls)->whereNotNull('bin_id');
                    // dd($bin_rolls);

                    $rollIds = collect($rolls)->pluck('id')->all();//plucked all roll ids
                    $rollNos = collect($rolls)->pluck('roll_no')->filter(function ($item) use ($partialTransferedMainRolls) {
                        return !in_array($item, $partialTransferedMainRolls);
                    })->all();
                    
                    if($bin_rolls->count() > 0) { // binned roll selected, MAKE FABRIC FLOTABLE
                        DB::table("mbm_store_inventory.st_inventory as i")
                            ->whereIn('roll', (array) $rollNos) // ensures array
                            ->update([
                                'unit_id'          => null,
                                'inp_from_unit_id' => (int) $request->unit,
                                'inp_to_unit_id'   => (int) $request->to_unit,
                            ]);
                    }

                    DB::table("mbm_store_inventory.fabric_color_rolls as f") // MAKE FABRIC FLOATABLE
                        ->whereIn('f.roll_no', (array) $rollNos) // ensures array
                        ->update([
                            'unit_id'          => null,
                            'inp_from_unit_id' => (int) $request->unit,
                            'inp_to_unit_id'   => (int) $request->to_unit,
                        ]);
                    // if ($request->saveOrTransfer == 1) {
                    //     DB::table('mbm_store_inventory.fabric_wash_shrinkages')->whereIn('fcr_id',$rollIds)->delete();
                    //     DB::table('mbm_store_inventory.fabric_four_point_defects')->whereIn('fcr_id',$rollIds)->delete();
                    // }
                    $createdBy = auth()->user()->id;
                    $challan_no = $request->challan_no;

                    $challnRolls = [];

                    foreach ($rolls as $key => $roll) {
                        $fcrId = $roll->id;
                        if (in_array($roll->roll_no, $partialTransferedMainRolls)) {
                            $newRoll = DB::table("mbm_store_inventory.fabric_color_rolls")->select('id')->where("roll_no", $roll->roll_no . '02')->get()->first();
                            $fcrId = $newRoll->id;
                        }
                        $challnRolls[] = collect($roll)->only([
                            'bin_id', 'art_id', 'pm_clr_id', 'pm_clr_name', 'pm_clr_addt_name', 'pm_clr_code', 'aw_clr_id', 'aw_clr_name',
                            'aw_clr_addt_name', 'aw_clr_code', 'sup_roll_no', 'cutable_width', 'inv_width', 'act_width', 'inv_yds',
                            'act_yds', 'inv_mtr', 'lot_no', 'shrinkage_group', 'shade', 'fp_status', 'wash_shrinkage_status','unit_id','inspection_result_id'
                        ])->merge(['tc_id' => $pr_challan_master_id, 'fcr_id' => $fcrId,'challan_type'=>2,'created_at' => date('Y-m-d H:i:s')])->all();
                    }
                    if(count($challnRolls)) {
                        TransferChallanRoll::insert($challnRolls);
                    }

                } elseif($request->challan_type == 3 && $request->rm_garment == 1 && $request->material_type == 2 && $request->challan_source == 1) { // ACCESSORIES TRANSFER [Store Goods]

                    $rcv_accessories = collect($request->accessories)->where('transfer_qty','>',0)->values()->toArray();
                    $accessories = array_map(function($item) use ($pr_challan_master_id){
                        unset($item['id']);
                        unset($item['sent_qty']);
                        unset($item['group_key']);
                        $item['pr_challan_master_id'] = $pr_challan_master_id;
                        return $item;
                    },$rcv_accessories);
                
                    if(!empty($accessories))
                    {
                        PrChallanAccessories::insert($accessories);
                    }


                    if($request->req_type == 'os')
                    {
                        if($request->outside_receive_type == 1)
                        {
                            $with_bin = collect($rcv_accessories)->where('bin_id','>',0)->toArray();
                            $without_bin =  collect($rcv_accessories)->whereNull('bin_id')->toArray();

                            if(count($without_bin) > 0)
                            {
                                foreach ($without_bin as $acc) {
                                    $acc_data = StAccessoriesDetail::where('id', $acc['st_acc_details_id'])->lockForUpdate()->firstOrFail();
                                    if($acc_data)
                                    {
                                            $acc_data->receive_qty = $acc_data->receive_qty + $acc['transfer_qty'];
                                            $acc_data->save();

                                    }
                                }
                                $gi_child_data = collect($without_bin)->groupBy('gate_in_details_id')->map(function($q){
                                    return $q->sum('transfer_qty');
                                })->toArray();
                                if(count($gi_child_data) > 0)
                                {
                                    foreach ($gi_child_data as $id => $value) {
                                        $gi_child = GateInDetails::where('id', $id)->lockForUpdate()->firstOrFail();
                                        if($gi_child)
                                        {
                                                $gi_child->receive_qty = $gi_child->receive_qty + $value;
                                                $gi_child->save();
                                        }
                                    }
                                }

                            }
                            if(count($with_bin) > 0)
                            {
                                foreach ($with_bin as $acc) {
                                    $acc_data = StInventory::where([['acc_code', $acc['barcode']],['gate_in_id',$acc['gate_in_id']]])->lockForUpdate()->firstOrFail();
                                    if($acc_data)
                                    {
                                            $acc_data->remaining_qty = $acc_data->remaining_qty + ($acc['transfer_qty'] ?? 0);
                                            $acc_data->save();
                                    }
                                }
                    
                                $stockData = collect($with_bin)
                                ->groupBy('group_key')
                                ->map(function ($q) {
                                    $data = (object) $q->first();
                                    $qty  = $q->sum('transfer_qty');
                                    $groupKey = implode('-', [
                                        $data->order_id ?? 0,
                                        $data->garments_qty ?? 0,
                                        $data->consumption ?? 0,
                                        $data->art_id ?? 0,
                                        $data->po_id ?? 0,
                                        $data->cnt_id ?? 0,
                                        $data->clr_id ?? 0,
                                        $data->size_id ?? 0,
                                        $data->tape_id ?? 0,
                                        $data->size ?? 0,
                                        $data->size_length ?? 0,
                                        $data->shade_id ?? 0,
                                        $data->thread_brand_id ?? 0,
                                        $data->tex_id ?? 0,
                                        $data->bom_id ?? 0,
                                        $data->bin_id ?? 0,
                                        $data->uom_id ?? 0,
                                    ]);

                                    return [
                                        'group_key'     => $groupKey,
                                        'order_id'      => $data->order_id,
                                        'item_id'       => $data->mr_cat_item_id,
                                        'qty'           => $qty,
                                        'clr_id'        => $data->clr_id,
                                        'art_id'        => $data->art_id,
                                        'garment_qty'   => $data->garments_qty,
                                        'pi_consumption'=> $data->consumption,
                                        'uom_id'        => $data->uom_id,
                                        'item_type'     => 2,
                                        'size_length'   => $data->size_length,
                                        'shade_id'      => $data->shade_id,
                                        'thread_brand'  => $data->thread_brand_id,
                                        'tex_id'        => $data->tex_id,
                                        'depends_on'    => $data->depends_on,
                                        'tape_id'       => $data->tape_id,
                                        'size_id'       => $data->size_id,
                                        'bin_id'        => $data->bin_id,
                                        'unit_id'       => $data->unit_id,
                                        'transfer_qty'  => $qty,
                                        'bom_id'        => $data->bom_id,
                                        'po_id'         => $data->po_id,
                                        'cnt_id'        => $data->cnt_id,
                                        'size_name'     => $data->size,
                                    ];
                                })
                                ->values();

                                $groupKeys = $stockData->pluck('group_key')->toArray();

                                $existingStocks = StStocks::select('*', DB::raw("
                                    CONCAT(
                                        order_id,'-',
                                        IFNULL(garment_qty,0),'-',
                                        IFNULL(pi_consumption,0),'-',
                                        IFNULL(art_id,0),'-',
                                        IFNULL(po_id,0),'-',
                                        IFNULL(cnt_id,0),'-',
                                        IFNULL(clr_id,0),'-',
                                        IFNULL(size_id,0),'-',
                                        IFNULL(tape_id,0),'-',
                                        IFNULL(size_name,0),'-',
                                        IFNULL(size_length,0),'-',
                                        IFNULL(shade_id,0),'-',
                                        IFNULL(thread_brand,0),'-',
                                        IFNULL(tex_id,0),'-',
                                        IFNULL(bom_id,0),'-',
                                        IFNULL(bin_id,0),'-',
                                        IFNULL(uom_id,0)
                                    ) as group_key
                                "))
                                ->whereIn(DB::raw("
                                    CONCAT(
                                        order_id,'-',
                                        IFNULL(garment_qty,0),'-',
                                        IFNULL(pi_consumption,0),'-',
                                        IFNULL(art_id,0),'-',
                                        IFNULL(po_id,0),'-',
                                        IFNULL(cnt_id,0),'-',
                                        IFNULL(clr_id,0),'-',
                                        IFNULL(size_id,0),'-',
                                        IFNULL(tape_id,0),'-',
                                        IFNULL(size_name,0),'-',
                                        IFNULL(size_length,0),'-',
                                        IFNULL(shade_id,0),'-',
                                        IFNULL(thread_brand,0),'-',
                                        IFNULL(tex_id,0),'-',
                                        IFNULL(bom_id,0),'-',
                                        IFNULL(bin_id,0),'-',
                                        IFNULL(uom_id,0)
                                    )
                                "), $groupKeys)
                                ->get()
                                ->keyBy('group_key');

                                foreach ($stockData as $value) {
                                    $key = $value['group_key'];
                                    if (isset($existingStocks[$key])) {
                                        $stock = $existingStocks[$key];
                                        $stock->receive_qty += ($value['transfer_qty'] ?? 0);
                                        $stock->updated_by  = auth()->id();
                                        $stock->save();
                                    }
                                }
                            }
                        }else{

                        }
                    }else{
                       
                        if($request->draft_status == 1)
                        {
                            $st_acc_details_id = collect($rcv_accessories)->pluck('st_acc_details_id')->unique()->filter()->toArray();
                            $st_inv_id = collect($rcv_accessories)->pluck('st_inv_id')->unique()->filter()->toArray();
                            StAccessoriesDetail::whereIn('id',$st_acc_details_id)->update(['lock_status' => 1]);
                            StInventory::whereIn('id',$st_inv_id)->update(['lock_status' => 1]);
                        }else{
                            if($request->custom_data == 2 && !in_array($request->to_unit, [1,2,3]) && $request->draft_status == 2)
                            {

                                    foreach ($rcv_accessories as $acc) {
                                        $acc_data = StAccessoriesDetail::where('id', $acc['st_acc_details_id'])->lockForUpdate()->firstOrFail();
                                        if($acc_data)
                                        {
                                            if($acc_data->receive_qty >= $acc['transfer_qty'])
                                            {
                                                $acc_data->receive_qty = $acc_data->receive_qty - $acc['transfer_qty'];
                                                $acc_data->lock_status = 1;
                                                $acc_data->save();
                                            }else{
                                                DB::rollBack();
                                                $data['message'] = $acc['item_name'].' Barcode '.$acc['barcode'].' Challan No. '.$acc['challan_no'].' available qty is shorter than transfer qty';
                                                return $data;
                                            }
                                        }

                                        $acc_data = StInventory::where([['id', $acc['st_inv_id']],['gate_in_id',$acc['gate_in_id']]])->lockForUpdate()->firstOrFail();
                                        if($acc_data)
                                        {
                                            if($acc_data->remaining_qty >= ($acc['transfer_qty'] ?? 0))
                                            {
                                                $acc_data->remaining_qty = $acc_data->remaining_qty - ($acc['transfer_qty'] ?? 0);
                                                $acc_data->lock_status = 1;
                                                $acc_data->save();
                                            }else{
                                                DB::rollBack();
                                                $data['message'] = $acc['item_name'].' Barcode '.$acc['barcode'].' Challan No. '.$acc['challan_no'].' available qty is shorter than transfer qty';
                                                return $data;
                                            }
                                        }
                                    }
                                    // $gi_child_data = collect($rcv_accessories)->groupBy('gate_in_details_id')->map(function($q){
                                    //     return $q->sum('transfer_qty');
                                    // })->toArray();
                                    // if(count($gi_child_data) > 0)
                                    // {
                                    //     foreach ($gi_child_data as $id => $value) {
                                    //         $gi_child = GateInDetails::where('id', $id)->lockForUpdate()->firstOrFail();
                                    //         if($gi_child)
                                    //         {
                                    //             if($gi_child->receive_qty >= $value)
                                    //             {
                                    //                 $gi_child->receive_qty = $gi_child->receive_qty - $value;
                                    //                 $gi_child->save();
                                    //             }
                                    //         }
                                    //     }
                                    // }

                                
                        
                                
                            }
                        }
                    }
                } elseif($request->challan_type == 3 && $request->rm_garment == 1 && $request->material_type == 2) { // ACCESSORIES TRANSFER
                    $rcv_accessories = collect($request->purchaseGoods)->where('transfer_qty','>',0)->values()->toArray();
                    $accessories = array_map(function($item) use ($pr_challan_master_id) {
                        unset($item['id']);
                        unset($item['sent_qty']);
                        unset($item['group_key']);
                        unset($item['challan']);
                        unset($item['description']);
                        unset($item['remaining_qty']);
                        unset($item['ref_item']);
                        unset($item['stock_id']);
                        unset($item['tex_length']);
                        unset($item['uom']);
                        $item['pr_challan_master_id'] = $pr_challan_master_id;

                        return $item;
                    }, $rcv_accessories);
                
                    if(!empty($accessories)) {
                        PrChallanAccessories::insert($accessories);
                    }

                    foreach ($accessories as $item) {
                        $row = DB::table("pms.goods_received_items_stock_in")
                            ->where("id", $item['purchase_stock_id'])
                            ->lockForUpdate()
                            ->first();

                        if (!$row) {
                            throw new Exception("Stock not found for " . $item['item_name']);
                        }

                        if ((float)$row->remaining_qty < (float)$item["transfer_qty"]) {
                            throw new Exception("Insufficient stock for " . $item['item_name']);
                        }

                        DB::table("pms.goods_received_items_stock_in")
                            ->where("id", $item['purchase_stock_id']) 
                            ->update([
                                'remaining_qty' => DB::raw("remaining_qty - {$item['transfer_qty']}")
                            ]);
                    }
                } elseif($request->challan_type == 3 && $request->rm_garment == 1 && $request->material_type == 1 && !empty($request->os_unit_id) && $request->req_type == 'os') {
                    $gsl_challan_rolls = [];
                    $fcr_ids = [];
                    $st_inv_ids = [];
                    $date = date('Y-m-d H:i:s');
                    if(collect($request->rolls)->whereNull('transfer_qty')->count() > 0)
                    {
                        DB::rollBack();
                        $data['type'] = 'error';
                        $data['message'] = 'Roll transfer qty is required';
                        return $data;
                    }
                    foreach ($request->rolls as $roll) {
                        $roll['ref_pccg_id'] = $roll['id'];
                        
                        unset($roll['id'], $roll['pr_challan_master_id'], $roll['title'], $roll['sent_qty'], $roll['created_at'], $roll['updated_at']);
                        $roll['pr_challan_master_id'] = $pr_challan_master_id;
                        $roll['created_at'] = $date;
                        // $fcr_ids[] = $roll['fcr_id'];
                        // $st_inv_ids[] = $roll['st_inv_id'];
                        $gsl_challan_rolls[] = $roll;
                        // if(!empty($roll['st_inv_id']))
                        // {
                        //     StInventory::where('id',$roll['st_inv_id'])->update(['unit_id' => $request->to_unit,'remaining_qty' => $roll['transfer_qty']]);
                        // }
                    }
                    // dd($gsl_challan_rolls);
                    if(count($gsl_challan_rolls) > 0)
                    {
                        DB::table('mbm_production.pr_challan_child_general')->insert($gsl_challan_rolls);
                        // FabricColorRoll::whereIn('id',$fcr_ids)->update(['unit_id' => $request->to_unit]);
                        // if(count($st_inv_ids))
                        // {
                        //     $stockGroups = StInventory::whereIn('id',$st_inv_ids)
                        //     ->selectRaw("order_id,clr_id,art_id,item_id,SUM(remaining_qty) as qty,roll_stage")
                        //     ->groupBy('order_id','clr_id','art_id','item_id','roll_stage')
                        //     ->get();

                        //     if(!$stockGroups->isEmpty())
                        //     {
                        //         foreach ($stockGroups as $stock) {
                        //             $stStock = StStocks::where([
                        //                 'order_id' => $stock->order_id,
                        //                 'clr_id' => $stock->clr_id,
                        //                 'art_id' => $stock->art_id,
                        //                 'item_id' => $stock->item_id
                        //             ])->first();
                        //             if($stStock)
                        //             {
                        //                 if($stock->roll_stage == 1)
                        //                 {
                        //                     $stStock->qty = $stStock->qty + $stock->qty;
                        //                 }elseif ($stock->roll_stage == 2) {
                        //                     $stStock->stock = $stStock->stock + $stock->qty;
                        //                 }elseif ($stock->roll_stage == 3) {
                        //                     $stStock->leftover_qty = $stStock->leftover_qty + $stock->qty;
                        //                 }
                        //                 $stStock->save();
                        //             }
                        //         }
                        //     }
                            
                        // }
                    }
                    if ($pr_challan_master_id) {
                        $challanMaster = PrChallanMaster::find($pr_challan_master_id);
                        
                        $challanMaster->update([
                            'store_rcv_status' => PrChallanMaster::STORE_RCV_STATUS_FLOATING,
                        ]);
                    }
                }
            }
            
            // dd($request->challan_type == 3 && $request->rm_garment == 1 && $request->material_type == 1 && $request->to_unit == -1);
            $data['challan_id'] = $pr_challan_master_id;
            $data['type'] = 'success';
            $data['message'] = 'Challan Has Been Inserted Successfully';
            // DB::rollback();
            // dd('ok');
            DB::commit();

            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    /**
     * Distribute delivery and reject quantities across multiple POs recursively.
     */
    private function distributeWashQty($groupPos, $deliveryQty, $rejectQty, &$updates)
    {
        // --- Delivery qty distribution ---
        if ($deliveryQty > 0) {
            $deliveryUpdates = $this->distributeQty($groupPos, $deliveryQty);
            foreach ($deliveryUpdates as $poId => $data) {
                $updates[$poId]['wash_delivery_qty'] =
                    ($updates[$poId]['wash_delivery_qty'] ?? 0) + $data['allocated'];
            }
        }

        // --- Reject qty distribution ---
        if ($rejectQty > 0) {
            $rejectUpdates = $this->distributeQty($groupPos, $rejectQty);
            foreach ($rejectUpdates as $poId => $data) {
                $updates[$poId]['wash_reject_qty'] =
                    ($updates[$poId]['wash_reject_qty'] ?? 0) + $data['allocated'];
            }
        }
    }

    /**
     * Distribute total quantity across all POs recursively.
     * Ensures no qty loss (e.g., 5000 -> 5000 exactly).
     */
    private function distributeQty($groupPos, $totalQty)
    {
        $updates = [];
        $remaining = $totalQty;

        // Initial allocation (base pass)
        foreach ($groupPos as $po) {
            if ($remaining <= 0) break;

            $allocate = min($remaining, $po->po_qty);
            $updates[$po->po_id]['allocated'] = $allocate;
            $remaining -= $allocate;
        }

        // If leftover exists, call recursive distribution
        if ($remaining > 0) {
            $this->recursiveDistribute($groupPos, $remaining, $updates);
        }

        return $updates;
    }

    /**
     * Recursively distributes remaining qty until fully allocated.
     */
    private function recursiveDistribute($groupPos, &$remaining, &$updates)
    {
        // Base case: done
        if ($remaining <= 0) {
            return;
        }

        foreach ($groupPos as $po) {
            if ($remaining <= 0) break;

            $add = min($remaining, $po->po_qty);
            $updates[$po->po_id]['allocated'] =
                ($updates[$po->po_id]['allocated'] ?? 0) + $add;

            $remaining -= $add;
        }

        // If still remaining, recurse again
        if ($remaining > 0) {
            $this->recursiveDistribute($groupPos, $remaining, $updates);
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

    public function show($id)
    {
        try {
            $data['challan_id'] = $id;
            $units = Unit::where([['hr_unit_status', 1],['hr_unit_id','<>',5]])->orderBy('hr_unit_name','DESC')->get()->keyBy('hr_unit_id')->toArray();
            $os_units = DB::table('mbm_os.os_units')->orderBy('unit_name', 'asc')->get()->keyBy('id')->toArray();
            $buyers = buyer_4_select();
            $countries = country_4_select();
            $ship_modes = shipping_mode_4_select();
            $uoms = uom_4_select();

            $data['master_data'] = DB::table('mbm_production.pr_challan_master as p')
            ->leftJoin('hr_unit as h','p.to_unit_id','h.hr_unit_id')
            ->leftJoin('users as u','p.created_by','u.id')
            ->leftJoin('hr_as_basic_info as b','u.associate_id','b.associate_id')
            ->where('p.id', $id)
            ->select(
                'p.*',
                'h.hr_unit_name as destination_unit',
                'h.hr_unit_address as destination_address',
                'h.hr_unit_telephone as destination_telephone',
                'b.as_name as send_by','p.send_by as wash_sender',
                'u.associate_id'
            )
            ->first();
            // dd($data['master_data']->challan_type);

            $data['finish_sizes'] = [];

            if ($data['master_data']->challan_type == 4) {
                DB::enableQueryLog();
                $data['finish_sizes'] = DB::table('mbm_production.pr_challan_finish_child as fc')
                    ->select("psz.mr_product_pallete_name as size", "fc.po_no", "fc.prod_qty", "fc.line_id", "cg.id as gc_id", "cg.order_code", "cg.stl_no", "cg.clr_name", "cg.po_qty", "cg.shift_qty", "l.hr_line_name")
                    ->leftJoin('mbm_production.pr_challan_child_general as cg', 'cg.id', 'fc.pr_challan_child_general_id')
                    ->leftJoin('hr_line as l', 'l.hr_line_id', 'fc.line_id')
                    ->leftJoin('mr_product_size as psz', 'psz.id', 'fc.size_id')
                    ->where('fc.pr_challan_master_id', $data['master_data']->id)
                    ->get()->groupBy('gc_id')->values();
                // dd(DB::getQueryLog());
            }

            $data['master_data']->hr_unit_short_name = $units[$data['master_data']->unit_id]['label'] ?? null;
            $data['master_data']->to_unit_short_name = $units[$data['master_data']->to_unit_id]['hr_unit_short_name'] ?? null;
            $data['master_data']->factory_information = $units[$data['master_data']->unit_id] ?? null;
            $data['master_data']->os_unit_info = $os_units[$data['master_data']->os_unit_id] ?? null;
            // dd($data['master_data']->factory_information);
            $data['master_data']->b_name = $buyers[$data['master_data']->mr_buyer_b_id]->label ?? null;
            $data['master_data']->shipping_mode_name = $ship_modes[$data['master_data']->ship_mode_id]->label ?? null;
            // $po_orders = $this->_getPoOrder($data['master_data']->unit_id, $data['master_data']->mr_buyer_b_id)['value'] ?? null;
            $data['child_data'] = DB::table('mbm_production.pr_challan_child as c')
                ->select("c.*", "br.br_name as brand", 's.stl_no', 's.stl_description', 'd.clr_name',
                 DB::raw("CASE WHEN po.po_delivery_country = 105 THEN 195 ELSE po.po_delivery_country END as po_delivery_country"),
                  'po.po_no', 'po.po_qty', 'o.order_code')
                ->leftJoin('mr_purchase_order as po', 'po.po_id','c.po_id')
                ->leftJoin('mr_order_entry as o', 'o.order_id','po.mr_order_entry_order_id')
                ->leftJoin('mr_brand as br', 'br.br_id', 'o.mr_brand_br_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mr_material_color as d', 'po.clr_id', 'd.clr_id')
                // ->leftJoin('mr_country as e', 'po.po_delivery_country', 'e.cnt_id')
                ->where('pr_challan_master_id', $id)->get();

            if ($data['child_data']->count() != 0) {
                collect($data['child_data'])->map(function ($q, $k) use ($data, $uoms, $countries) {
                    $q->shift_uom_name = $uoms[$q->shift_uom_id]->label ?? null;
                    $q->carton_uom_name = $uoms[$q->uom_id]->label ?? null;
                    $q->cnt_name = $countries[$q->po_delivery_country]->label ?? null;
                    return $q;
                });
            }

            $data['child_general_data'] = DB::table('mbm_production.pr_challan_child_general as a')
                ->leftJoin('mr_cat_item as b', 'a.mr_cat_item_id', 'b.id')
                ->leftJoin('mr_purchase_order as po', 'a.po_id', 'po.po_id')
                ->leftJoin('mr_country as c', 'po.po_delivery_country', 'c.cnt_id')
                ->leftJoin('mr_order_entry as o', 'a.order_id', 'o.order_id')
                ->leftJoin('mr_buyer as byr', 'o.mr_buyer_b_id', 'byr.b_id')
                ->leftJoin('mr_buyer as br', 'a.buyer_id', 'br.b_id')
                ->leftJoin('mr_brand as bd', 'a.brand_id', 'bd.br_id')
                ->where('a.pr_challan_master_id', $id)
                ->select('a.*', DB::raw("COALESCE(a.item, b.item_name) as item_name"), 'byr.b_name','byr.b_shortname',
                'c.cnt_name','o.unit_id','br.b_name as buyer','br.b_shortname as buyer_shortname', 'bd.br_name','po.po_ex_fty')
                ->get();

            $data['shrinkage_group'] = $data['master_data']->challan_type == 3 && $data['master_data']->rm_garment == 1 && $data['master_data']->material_type == 1 && $data['master_data']->to_unit_id == 16 ? collect($data['child_general_data'])->groupBy('shrinkage_group')->map(function($q,$sg){
                if($sg)
                {
                    return [
                        'sg' => $sg,
                        'roll' => count($q),
                        'qty' => number_format($q->sum('inv_yds'),2,'.','')
                    ];
                }
                return null;
            })->filter()->values()->toArray() : [];



            $data['stl_no'] = '';
            $data['pi_no']  = '';
            if($data['master_data']->challan_type == 3 && $data['master_data']->rm_garment == 1 && $data['master_data']->material_type == 1 && $data['master_data']->to_unit_id != 16 && empty($data['master_data']->os_unit_id))
            {
                $pi_data = [];
                $gateIn = DB::table('mbm_store_inventory.gate_in as gi')->where('gi.id',$data['master_data']->gi_id)->first();
                if($gateIn)
                {
                    if($gateIn->direct_status == 1)
                    {
                        $pi_data = DB::table('mbm_store_inventory.direct_gate_in_child as dgc')
                        ->join('cm_pi_master as pi','dgc.pi_id','pi.id')
                        ->join('cm_pi_details as pid','pi.id','pid.pi_id')
                        ->join('mr_order_entry as o','pid.order_id','o.order_id')
                        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                        ->where('dgc.gate_in_id',$gateIn->id)
                        ->select('s.stl_no','o.order_code','pi.pi_no')
                        ->get();

                    }else{
                        $pi_data = DB::table('mbmcomm.import_child as ic')
                        ->join('cm_pi_master as pi','ic.cm_pi_master_id','pi.id')
                        ->join('cm_pi_details as pid','pi.id','pid.pi_id')
                        ->join('mr_order_entry as o','pid.order_id','o.order_id')
                        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                        ->where('ic.import_id',$gateIn->import_master_id)
                        ->select('s.stl_no','o.order_code','pi.pi_no')
                        ->get();
                    }
                }

                $roll_style = collect($data['child_general_data'])->pluck('stl_no')->unique()->filter();
                if($roll_style->count() == 0)
                {
                    $data['stl_no'] = count($pi_data) > 0 ? implode(', ',collect($pi_data)->pluck('stl_no')->unique()->filter()->all()) : '';
                }else{
                    $data['stl_no'] = implode(', ',$roll_style->all());
                }
                $data['pi_no']  = count($pi_data) > 0 ? implode(', ',collect($pi_data)->pluck('pi_no')->unique()->filter()->all()) : '';

            }

            collect($data['child_general_data'])->map(function ($q, $k) use ($uoms) {
                $q->shift_uom_name = $uoms[$q->shift_uom_id]->label ?? null;
                $q->carton_uom_name = $uoms[$q->uom_id]->lavel ?? null;

                return $q;
            });
            $data['accessories'] = [];
            $data['acc_challan_type'] = '';
            if($data['master_data']->challan_type == 3 && $data['master_data']->rm_garment == 1 && $data['master_data']->material_type == 2)
            {

                $data['accessories'] = PrChallanAccessories::where('pr_challan_master_id',$id)->get()->toArray();
                $data['acc_challan_type'] = collect($data['accessories'])->where('st_inv_id','>',0)->count() > 0 ? 'System' : 'Custom';
            }
            $data['wash_colors'] = [];
            if($data['master_data']->challan_type == 2)
            {
                $data['wash_colors'] = DB::table('mbm_production.pr_challan_wash_colors as wc')
                ->join('mr_order_entry as o','wc.order_id','o.order_id')
                ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
                ->join('mr_brand as mbr', 'o.mr_brand_br_id', 'mbr.br_id')
                ->leftJoin('mr_material_color as c', 'wc.clr_id', 'c.clr_id')
                ->where('wc.pr_challan_master_id',$id)
                ->selectRaw("wc.*,b.b_name, mbr.br_id, mbr.br_name, c.clr_name as color")
                ->get()
                ->toArray();
            }
            $data['value'] = $data;
            $data['type'] = 'success';
            // dd($data);
            return response()->json($data);
        } catch (\Exception $e) {
            // dd($e->getMessage());
            $data['value'] = [];
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();

            return response()->json($data, 400);
        }
    }


    public function edit($id)
    {
        try {
            $data['challan_id'] = $id;
            // $data['country'] = country_4_select();
            // $data['ship_mode'] = shipping_mode_4_select();
            // $data['uom'] = uom_4_select();

            $data['master_data'] = DB::table('mbm_production.pr_challan_master as a')->leftJoin('tracking_booking as b', 'a.tracking_booking_id', 'b.id')->where('a.id', $id)->select('a.*', 'b.vehicle_sl')->first();
            $from_unit = $data['master_data']->unit_id;
            $wash_type = $data['master_data']->wash_type;
            $wash_return_type = $data['master_data']->wash_return_type;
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

            if($data['master_data']->challan_type == 2)
            {
          
                // if($data['master_data']->unit_id == 1 || $data['master_data']->to_unit_id == 1)
                // {
                //     $wash_colors = DB::table('mbm_production.pr_challan_wash_colors as wc')
                //     ->join('mr_order_entry as o','wc.order_id','o.order_id')
                //     ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
                //     ->join('mr_brand as mbr', 'o.mr_brand_br_id', 'mbr.br_id')
                //     ->where('wc.pr_challan_master_id',$id)
                //     ->leftJoin("daily_productions as dp",function($join){
                //         $join->on('dp.order_id','wc.order_id')
                //         ->on('dp.clr_id','wc.clr_id')->where('dp.mr_operation_type_id',1);
                //     })
                //     ->join("mr_purchase_order as po",function($join){
                //         $join->on('po.mr_order_entry_order_id','wc.order_id')
                //         ->on('po.clr_id','wc.clr_id');
                //     })
                //     ->selectRaw("wc.*,b.b_name, mbr.br_id, mbr.br_name, wc.shift_qty as transfer_qty,
                //     SUM(po.wash_receive_qty) as wash_receive_qty,(po.wash_delivery_qty) as wash_delivery_qty,
                //     SUM(po.rewash_receive_qty) as rewash_receive_qty,(po.rewash_delivery_qty) as rewash_delivery_qty,
                //     SUM(po.reinstone_receive_qty) as reinstone_receive_qty,(po.reinstone_delivery_qty) as reinstone_delivery_qty,
                //     CONCAT_WS('_',wc.order_id,wc.clr_id) as order_clr,SUM(COALESCE(dp.prod_qty,0)) as cutting_qty")
                    
                //     ->groupBy('wc.id','wc.order_id','wc.clr_id')
                //     ->get();
                //     $order_ids = count($wash_colors) > 0 ?  $wash_colors->pluck('order_id')->unique()->filter()->values()->toArray() : [];
                //     $clr_ids = count($wash_colors) > 0 ?  $wash_colors->pluck('clr_id')->unique()->filter()->values()->toArray() : [];

                //     $purchase_orders = DB::table('mr_purchase_order')
                //     ->whereIn('mr_order_entry_order_id',$order_ids)
                //     ->whereIn('clr_id',$clr_ids)
                //     ->groupBy(['mr_order_entry_order_id','clr_id'])
                //     ->selectRaw("CONCAT_WS('_',mr_order_entry_order_id,clr_id) as order_clr,
                //     GROUP_CONCAT(CONCAT(po_no, ':', po_ex_fty) SEPARATOR ', ') as po_date,
                //     GROUP_CONCAT(DISTINCT po_ex_fty SEPARATOR ', ') as order_delivery_date")
                //     ->get()
                //     ->keyBy('order_clr');

                //     $data['wash_colors'] =  $wash_colors->map(function($q) use ($purchase_orders){
                //         $q->order_delivery_date = $purchase_orders[$q->order_clr]->order_delivery_date ?? null;
                //         $q->po_id = $q->stl_id.'_'.$q->order_id.'_'.$q->clr_id;
                //         return $q;
                //     })->values();
                // }else

                if(in_array($data['master_data']->unit_id,[1,2]) || in_array($data['master_data']->to_unit_id,[1,2]))
                {
                    
                    $purchase_orders = DB::table('mbm_production.pr_challan_child_general as a')
                    ->leftJoin('mr_purchase_order as po', 'a.po_id', 'po.po_id')
                    ->join('mr_material_color as mmc', 'po.clr_id', '=', 'mmc.clr_id')
                    ->leftJoin('mr_country as c', 'po.po_delivery_country', 'c.cnt_id')
                    ->leftJoin('mr_order_entry as o', 'a.order_id', 'o.order_id')
                    ->leftJoin('mr_buyer as byr', 'o.mr_buyer_b_id', 'byr.b_id')
                     ->leftJoin("daily_productions as dp",function($join){
                        $join->on('dp.po_id','po.po_id')
                        ->where('dp.mr_operation_type_id',2)
                         ->where('dp.status','Out');
                    })
                    ->where('a.pr_challan_master_id', $id)
                    ->selectRaw("a.*, byr.b_name,a.shift_qty as transfer_qty,
                    c.cnt_name,o.prod_unit as hr_unit_id,po.po_ex_fty,
                    po.wash_receive_qty,po.wash_delivery_qty,o.order_code,
                    po.rewash_receive_qty,po.rewash_delivery_qty,
                    po.reinstone_receive_qty,po.reinstone_delivery_qty,
                    SUM(COALESCE(dp.prod_qty,0)) as sewing_qty")
                    ->groupBy('po.po_id')
                    ->orderBy('a.id','ASC')
                    ->get();
                    $os_daily_productions = DB::table('mbm_os.os_daily_productions')
                    ->whereIn('po_id',collect($purchase_orders)->pluck('po_id')->toArray())
                    ->selectRaw("po_id,SUM(sewing_qty) as sewing_qty")
                    ->where('sewing_qty','>',0)
                    ->groupBy('po_id')
                    ->pluck('sewing_qty','po_id')
                    ->toArray();
                    $purchase_orders = $purchase_orders->map(function($q) use ($os_daily_productions,$from_unit,$wash_type,$wash_return_type){
                        $q->sewing_qty = $q->sewing_qty + ($os_daily_productions[$q->po_id] ?? 0);
                        if(in_array($from_unit,[8,17]))
                        {
                            if($wash_type == 2){
                                $balance =($q->rewash_receive_qty - $q->rewash_delivery_qty);
                                // dd($q->rewash_receive_qty,$q->rewash_delivery_qty,$balance);
                            }elseif($wash_type == 3){
                                $balance =($q->reinstone_receive_qty - ($q->reinstone_delivery_qty-$q->transfer_qty));
                                $q->wash_receive_qty = $q->reinstone_receive_qty;
                                $q->wash_delivery_qty = $q->reinstone_delivery_qty-$q->transfer_qty;
                            }elseif($wash_type == 1){
                                $balance =($q->wash_receive_qty - ($q->wash_delivery_qty-$q->transfer_qty));
                                $q->wash_receive_qty = $q->wash_receive_qty;
                                $q->wash_delivery_qty = $q->wash_delivery_qty-$q->transfer_qty;
                            }else{
                                if($wash_return_type == 1)
                                {
                                    $balance =($q->wash_receive_qty - $q->wash_delivery_qty);
                                }elseif($wash_return_type == 2)
                                {
                                    $balance =($q->reinstone_receive_qty- $q->reinstone_delivery_qty);
                                }
                            }
                            
                        }else{
                            if($wash_type == 2){
                                $balance =(($q->wash_delivery_qty-$q->transfer_qty) - $q->rewash_receive_qty);
                            }elseif($wash_type == 3){
                                $balance =($q->wash_delivery_qty - ($q->reinstone_receive_qty-$q->transfer_qty));
                                $q->wash_receive_qty = $q->reinstone_receive_qty-$q->transfer_qty;
                                $q->wash_delivery_qty = $q->reinstone_delivery_qty;
                            }elseif($wash_type == 1){
                                $balance =($q->sewing_qty - ($q->wash_receive_qty-$q->transfer_qty));
                                 $q->wash_receive_qty = $q->wash_receive_qty-$q->transfer_qty;
                                $q->wash_delivery_qty = $q->wash_delivery_qty;
                            }else{
                                if($wash_return_type == 1)
                                {
                                    $balance =($q->wash_receive_qty - ($q->wash_delivery_qty-$q->transfer_qty));
                                }elseif($wash_return_type == 2)
                                {
                                    $balance =($q->reinstone_receive_qty - ($q->reinstone_delivery_qty-$q->transfer_qty));
                                }
                            }
                        }
                        $q->balance_qty =$balance;
                        // if($wash_type == 3){
                        //     $q->wash_receive_qty = $q->reinstone_receive_qty;
                        //     $q->wash_delivery_qty = $q->reinstone_delivery_qty;
                        // }
                        if($wash_type == 2){
                            $q->wash_receive_qty = $q->rewash_receive_qty;
                            $q->wash_delivery_qty = $q->rewash_delivery_qty;
                        }
                        if($wash_return_type == 2)
                        {
                            $q->wash_receive_qty = $q->reinstone_receive_qty;
                            $q->wash_delivery_qty = $q->reinstone_delivery_qty;
                        }
                        return $q;
                    });
                    $data['wash_colors'] = $purchase_orders;
                }elseif($data['master_data']->unit_id == 3 || $data['master_data']->to_unit_id == 3)
                {
                    $purchase_orders = DB::table('mbm_production.pr_challan_child_general as a')
                    ->leftJoin('mr_purchase_order as po', 'a.po_id', 'po.po_id')
                    ->join('mr_material_color as mmc', 'po.clr_id', '=', 'mmc.clr_id')
                    ->leftJoin('mr_country as c', 'po.po_delivery_country', 'c.cnt_id')
                    ->leftJoin('mr_order_entry as o', 'a.order_id', 'o.order_id')
                    ->leftJoin('mr_buyer as byr', 'o.mr_buyer_b_id', 'byr.b_id')
                     ->leftJoin("daily_productions as dp",function($join){
                        $join->on('dp.po_id','po.po_id')
                        ->where('dp.mr_operation_type_id',1);
                    })
                    ->where('a.pr_challan_master_id', $id)
                    ->selectRaw("a.*, byr.b_name,a.shift_qty as transfer_qty,
                    c.cnt_name,o.prod_unit as hr_unit_id,po.po_ex_fty,
                    po.wash_receive_qty,po.wash_delivery_qty,o.order_code,
                    po.rewash_receive_qty,po.rewash_delivery_qty,
                    po.reinstone_receive_qty,po.reinstone_delivery_qty,
                    SUM(COALESCE(dp.prod_qty,0)) as cutting_qty")
                    ->groupBy('po.po_id')
                    ->orderBy('a.id','ASC')
                    ->get();
                    $os_daily_productions = DB::table('mbm_os.os_daily_productions')
                    ->whereIn('po_id',collect($purchase_orders)->pluck('po_id')->toArray())
                    ->selectRaw("po_id,SUM(cutting_qty) as cutting_qty")
                    ->where('cutting_qty','>',0)
                    ->groupBy('po_id')
                    ->pluck('cutting_qty','po_id')
                    ->toArray();
                    $purchase_orders = $purchase_orders->map(function($q) use ($os_daily_productions,$from_unit,$wash_type,$wash_return_type){
                        $q->cutting_qty = $q->cutting_qty + ($os_daily_productions[$q->po_id] ?? 0);
                        if(in_array($from_unit,[8,17]))
                        {
                            if($wash_type == 2){
                                $balance =($q->rewash_receive_qty - $q->rewash_delivery_qty);
                                // dd($q->rewash_receive_qty,$q->rewash_delivery_qty,$balance);
                            }elseif($wash_type == 3){
                                $balance =($q->reinstone_receive_qty - ($q->reinstone_delivery_qty-$q->transfer_qty));
                                $q->wash_receive_qty = $q->reinstone_receive_qty;
                                $q->wash_delivery_qty = $q->reinstone_delivery_qty-$q->transfer_qty;
                            }elseif($wash_type == 1){
                                $balance =($q->wash_receive_qty - ($q->wash_delivery_qty-$q->transfer_qty));
                                $q->wash_receive_qty = $q->wash_receive_qty;
                                $q->wash_delivery_qty = $q->wash_delivery_qty-$q->transfer_qty;
                            }else{
                                if($wash_return_type == 1)
                                {
                                    $balance =($q->wash_receive_qty - $q->wash_delivery_qty);
                                }elseif($wash_return_type == 2)
                                {
                                    $balance =($q->reinstone_receive_qty- $q->reinstone_delivery_qty);
                                }
                            }
                            
                        }else{
                            if($wash_type == 2){
                                $balance =(($q->wash_delivery_qty-$q->transfer_qty) - $q->rewash_receive_qty);
                            }elseif($wash_type == 3){
                                $balance =($q->wash_delivery_qty - ($q->reinstone_receive_qty-$q->transfer_qty));
                                $q->wash_receive_qty = $q->reinstone_receive_qty-$q->transfer_qty;
                                $q->wash_delivery_qty = $q->reinstone_delivery_qty;
                            }elseif($wash_type == 1){
                                $balance =($q->cutting_qty - ($q->wash_receive_qty-$q->transfer_qty));
                                 $q->wash_receive_qty = $q->wash_receive_qty-$q->transfer_qty;
                                $q->wash_delivery_qty = $q->wash_delivery_qty;
                            }else{
                                if($wash_return_type == 1)
                                {
                                    $balance =($q->wash_receive_qty - ($q->wash_delivery_qty-$q->transfer_qty));
                                }elseif($wash_return_type == 2)
                                {
                                    $balance =($q->reinstone_receive_qty - ($q->reinstone_delivery_qty-$q->transfer_qty));
                                }
                            }
                        }
                        $q->balance_qty =$balance;
                        // if($wash_type == 3){
                        //     $q->wash_receive_qty = $q->reinstone_receive_qty;
                        //     $q->wash_delivery_qty = $q->reinstone_delivery_qty;
                        // }
                        if($wash_type == 2){
                            $q->wash_receive_qty = $q->rewash_receive_qty;
                            $q->wash_delivery_qty = $q->rewash_delivery_qty;
                        }
                        if($wash_return_type == 2)
                        {
                            $q->wash_receive_qty = $q->reinstone_receive_qty;
                            $q->wash_delivery_qty = $q->reinstone_delivery_qty;
                        }
                        return $q;
                    });
                    $data['wash_colors'] = $purchase_orders;
                }
                
            }

            if($data['master_data']->challan_type == 3 && $data['master_data']->rm_garment == 1 && $data['master_data']->material_type == 1 && !empty($data['master_data']->os_unit_id))
            {
                 $data['rolls'] = DB::table('mbm_production.pr_challan_child_general')
                    ->where('pr_challan_master_id', $id)
                    ->orderBy('id','ASC')
                    ->get();
            }
            if($data['master_data']->challan_type == 3 && $data['master_data']->rm_garment == 1 && $data['master_data']->material_type == 2 && !empty($data['master_data']->os_unit_id))
            {
                $accessories  = DB::table('mbm_production.pr_challan_accessories')
                    ->where('pr_challan_master_id', $id)
                    ->orderBy('id','ASC')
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

                $data['columns'] = array_map(function ($column) use ($visibilityConditions) {
                    return [
                        'key' => $column['key'],
                        'value' => $column['value'],
                        'visible' => $visibilityConditions[$column['key']] ?? false,
                        'filter' => null
                    ];
                }, self::COLUMNS);
                $data['accessories'] = $accessories;
            }

            // dd($data);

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


    public function update(Request $request, $id)
    {
        // dd($request->all());
        DB::beginTransaction();
        try {
            $exportInvoices = collect($request->order)->pluck('invoice')->unique()->all();
            $totalHubInvoice = count($exportInvoices) > 0 ? ExportMaster::whereIn('invoice_no',$exportInvoices)->where('is_hub',1)->whereNull('hub_ex_factory_date')->count() : 0;
            if($totalHubInvoice > 0)
            {
                ExportMaster::whereIn('invoice_no',$exportInvoices)->where('is_hub',1)->whereNull('hub_ex_factory_date')->update([
                    'hub_ex_factory_date' => $request->challan_date
                ]);
            }
            $transfer_qty = 0;
            if($request->challan_type == 2){
                //Wash Challan
                $transfer_qty = collect($request->order)->sum('transfer_qty');
            }else {
                // Sum shift_qty from order (default for challan_type 1, 2, or other cases)
                $transfer_qty = collect($request->order)->sum('shift_qty');
            }

            $challanMaster = PrChallanMaster::where('id', $id)->lockForUpdate()->firstOrFail();
            if($challanMaster->receive_status == 1)
            {
                $data['type'] = 'error';
                $data['message'] = 'Challan already received, you can not update now!';
                return $data;
            }
            $challanMaster->update([
                'mr_buyer_b_id' => $request->buyer,
                'ship_mode_id' => $request->ship_mode,
                'challan_date' => $request->challan_date ? $request->challan_date : date('Y-m-d'),
                'to_unit_id' => $request->to_unit ?? null,
                'licence_no' => $request->licence_no,
                'lock_no' => $request->lock_no,
                'transport_name' => $request->transport_name,
                'driver_name' => $request->driver_name,
                'contact' => $request->contact,
                'destination' => $request->destination,
                'vehicle_no' => $request->vehicle_no,
                'to_address' => $request->to_address,
                'remarks' => $request->remarks,
                'updated_by' => auth()->user()->id,
                'updated_at' => date('Y-m-d H:i:s'),
                'transport_in_date' => $request->transport_in_date ?? null,
                'is_hub' => $totalHubInvoice > 0 ? 1 : 0,
                'wash_type' => isset($request->wash_type) ? $request->wash_type : null,
                'send_by' => isset($request->send_by) ? $request->send_by : null,
                'total_shift_qty' => $transfer_qty,
                'draft_status' => $request->draft_status ?? 2,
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
            } elseif ($request->challan_type == 2) {
                if(collect($request->order)->whereNull('transfer_qty')->count() > 0)
                {
                    $data['type'] = 'error';
                    $data['message'] = 'Please enter transfer qty';
                    return $data;
                }

                // if($request->unit == 1 || $request->to_unit == 1)
                // {
                //     $pr_challan_wash_colors = [];
                //     foreach ($request->order as $order) {
                //         $pr_challan_wash_colors[] = [
                //             'pr_challan_master_id' => $id,
                //             'order_id' => $order['order_id'] ?? null,
                //             'stl_id' => $order['stl_id'] ?? null,
                //             'clr_id' => $order['clr_id'] ?? null,
                //             'clr_qty' => $order['clr_qty'] ?? null,
                //             'shift_qty' => $order['transfer_qty'] ?? null,
                //             'reject_qty' => (isset($order['reject_qty']) && $order['reject_qty'] > 0 ? $order['reject_qty'] : 0),
                //             'order_code' => $order['order_code'] ?? null,
                //             'stl_no' => $order['stl_no'] ?? null,
                //             'clr_name' => $order['clr_name'] ?? null,
                //             'remarks' => $order['remarks'] ?? null,
                //         ];
                //         if (!in_array($request->unit, [8, 17]) && $request->wash_type == 4) {
                //             if($order['wash_delivery_qty'] < $order['transfer_qty'])
                //             {
                //                 DB::rollBack();
                //                 $data['message'] = "Order ".$order['order_code'].": Total received quantity (".$order['wash_delivery_qty'].") is less than the return quantity (".$order['transfer_qty']."). Please ensure all pending challans are received before proceeding.";
                //                 return $data;
                //             }
                //         }
                //     }
                //     if (count($pr_challan_wash_colors) > 0) {
                //         PrChallanWashColor::where( 'pr_challan_master_id', $id)->delete();
                //         PrChallanWashColor::insert($pr_challan_wash_colors);
                //     }
                // }else{
                    $challan_po = PrChallanChildGeneral::where( 'pr_challan_master_id', $id)->get();
                    // if($challanMaster->unit_id == 2 || $challanMaster->to_unit_id == 2)
                    // {
                        if($challanMaster->wash_type == 1 || $challanMaster->wash_type == 3)
                        {
                            foreach ($challan_po as $po) {
                                $poData = PurchaseOrder::where('po_id', $po->po_id)->lockForUpdate()->firstOrFail();
                                if(in_array($challanMaster->unit_id,[8,17])){
                                    if($challanMaster->wash_type == 1)
                                    {
                                        $poData->wash_delivery_qty = max(0,$poData->wash_delivery_qty - $po->shift_qty);
                                    }elseif($challanMaster->wash_type == 3)
                                    {
                                        $poData->reinstone_delivery_qty = max(0,$poData->reinstone_delivery_qty - $po->shift_qty);
                                    }
                                    if (!$poData->save()) {
                                        DB::rollBack();
                                        $data['message'] = "Failed to update PO data for PO ID: " . $po->po_id;
                                        return $data;
                                    }
                                }else{
                                    if($challanMaster->wash_type == 1)
                                    {
                                        $poData->wash_receive_qty = max(0,$poData->wash_receive_qty - $po->shift_qty);
                                    }elseif($challanMaster->wash_type == 3)
                                    {
                                        $poData->reinstone_receive_qty = max(0,$poData->reinstone_receive_qty - $po->shift_qty);
                                    }
                                    if (!$poData->save()) {
                                        DB::rollBack();
                                        $data['message'] = "Failed to update PO data for PO ID: " . $po->po_id;
                                        return $data;
                                    }
                                }
                            }
                        }
                    // }
                    $pr_challan_wash_colors = [];
                    $pr_challan_child_po = [];
                    foreach ($request->order as $order) {
                        $po = PurchaseOrder::where('po_id', $order['po_id'])->lockForUpdate()->firstOrFail();
                        if(in_array($challanMaster->unit_id,[8,17])){
                            $dirty = false;
                            if($challanMaster->to_unit_id != 1 && $challanMaster->wash_type == 1 && ((($po->wash_delivery_qty ?? 0) + $order['transfer_qty']) > ($po->wash_receive_qty ?? 0)))
                            {
                                DB::rollBack();
                                $data['message'] = "PO No ".$order['po_no'].": Total wash delivery quantity can not exceed the received quantity.";
                                return $data;
                            }
                            if($challanMaster->wash_type == 1 && ((($po->wash_delivery_qty ?? 0) + $order['transfer_qty']) <= ($po->wash_receive_qty ?? 0))) {
                                $po->wash_delivery_qty = (($po->wash_delivery_qty ?? 0) + $order['transfer_qty']);
                                $dirty = true;
                            }
                            if(($challanMaster->to_unit_id != 1 && $challanMaster->wash_type == 3 && (($po->reinstone_delivery_qty ?? 0) + $order['transfer_qty']) > ($po->reinstone_receive_qty ?? 0)))
                            {
                                DB::rollBack();
                                $data['message'] = "PO No ".$order['po_no'].": Total reinstone delivery quantity can not exceed the received quantity.";
                                return $data;
                            }
                            
                            if(($challanMaster->wash_type == 3 && (($po->reinstone_delivery_qty ?? 0) + $order['transfer_qty']) <= ($po->reinstone_receive_qty ?? 0)))
                            {
                                $po->reinstone_delivery_qty = (($po->reinstone_delivery_qty ?? 0) + $order['transfer_qty']);
                                $dirty = true;
                            }
                             if ($dirty) {
                                if (!$po->save()) {
                                    DB::rollBack();
                                    $data['message'] = "Failed to update PO data for PO ID: " . $po->po_id;
                                    return $data;
                                }
                            }
                            if($challanMaster->to_unit_id != 1 && $challanMaster->wash_type == 5 && $challanMaster->wash_return_type == 1 && (($po->wash_delivery_qty ?? 0) > (($po->wash_receive_qty ?? 0) - $order['transfer_qty'])))
                            {
                                DB::rollBack();
                                $data['message'] = "PO No ".$order['po_no'].": wash delivery quantity must be less than received qty.";
                                return $data;
                            }
                            if($challanMaster->to_unit_id != 1 && $challanMaster->wash_type == 5 && $challanMaster->wash_return_type == 2 && (($po->reinstone_delivery_qty ?? 0) > (($po->reinstone_receive_qty ?? 0) - $order['transfer_qty'])))
                            {
                                DB::rollBack();
                                $data['message'] = "PO No ".$order['po_no'].": rhinestone delivery quantity must be less than received qty.";
                                return $data;
                            }
                        }else{
                            $dirty = false;
                            if($challanMaster->unit_id != 1 && $request->wash_type ==  1 &&  $order['transfer_qty'] > $order['balance_qty'])
                            {
                                DB::rollBack();
                                $data['message'] = "PO No ".$order['po_no'].": wash send quantity must be less than balance qty.";
                                return $data;
                            }
                            if($challanMaster->wash_type == 1)
                            {
                                $po->wash_receive_qty = (($po->wash_receive_qty ?? 0) + $order['transfer_qty']);
                                $dirty = true;
                            }
                            if($challanMaster->wash_type == 3)
                            {
                                $po->reinstone_receive_qty = (($po->reinstone_receive_qty ?? 0) + $order['transfer_qty']);
                                $dirty = true;
                            }

                            if($challanMaster->unit_id != 1 && $challanMaster->wash_type == 4 && $challanMaster->wash_return_type == 1 && (($po->wash_delivery_qty ?? 0) < $order['transfer_qty']))
                            {
                                DB::rollBack();
                                $data['message'] = "PO No ".$order['po_no'].": wash delivery quantity ".$order['transfer_qty']." must be less than received qty ".($po->wash_delivery_qty ?? 0);
                                return $data;
                            }
                            
                            if($challanMaster->unit_id != 1 && $challanMaster->wash_type == 4 && $challanMaster->wash_return_type == 2 && (($po->reinstone_delivery_qty ?? 0) < $order['transfer_qty']))
                            {
                                DB::rollBack();
                                $data['message'] = "PO No ".$order['po_no'].": rhinestone delivery quantity ".$order['transfer_qty']." must be less than received qty ".($po->reinstone_delivery_qty ?? 0);
                                return $data;
                            }

                            if ($dirty) {
                                if (!$po->save()) {
                                    DB::rollBack();
                                    $data['message'] = "Failed to update PO data for PO ID: " . $po->po_id;
                                    return $data;
                                }
                            }
                            
                        }
                        $groupKey = $order['order_id'].'-'.$order['clr_id'];
                        $pr_challan_child_po[] = [
                            'pr_challan_master_id' => $id,
                            'order_id'             => $order['order_id'],
                            'stl_id'               => $order['stl_id'],
                            'clr_id'               => $order['clr_id'],
                            'shift_qty'            => $order['transfer_qty'],
                            'reject_qty'           => (isset($order['reject_qty']) && $order['reject_qty'] > 0 ? $order['reject_qty'] : 0),
                            'stl_no'               => $order['stl_no'] ?? null,
                            'order_code'           => $order['order_code'] ?? null,
                            'clr_name'             => $order['clr_name'] ?? null,
                            'po_id'                => $order['po_id'] ?? null,
                            'po_no'                => $order['po_no'] ?? null,
                            'po_qty'               => $order['po_qty'] ?? null,
                            'remarks'              => $order['remarks'] ?? null,
                        ];
                        if(!isset($pr_challan_wash_colors[$groupKey]))
                        {
                            $pr_challan_wash_colors[$groupKey] = [
                                'pr_challan_master_id' => $id,
                                'order_id'             => $order['order_id'],
                                'stl_id'               => $order['stl_id'],
                                'clr_id'               => $order['clr_id'],
                                'clr_qty'              => $order['po_qty'],
                                'shift_qty'            => $order['transfer_qty'],
                                'reject_qty'           => (isset($order['reject_qty']) && $order['reject_qty'] > 0 ? $order['reject_qty'] : 0),
                                'order_code'           => $order['order_code'] ?? null,
                                'stl_no'               => $order['stl_no'] ?? null,
                                'clr_name'             => $order['clr_name'] ?? null,
                            ];
                        } else {
                            $pr_challan_wash_colors[$groupKey]['clr_qty'] += $order['po_qty'];
                            $pr_challan_wash_colors[$groupKey]['shift_qty'] += $order['transfer_qty'];
                            $pr_challan_wash_colors[$groupKey]['reject_qty'] += (isset($order['reject_qty']) && $order['reject_qty'] > 0 ? $order['reject_qty'] : 0);
                        }
                    }

                    if (!empty($pr_challan_child_po)) {
                        PrChallanChildGeneral::where( 'pr_challan_master_id', $id)->delete();
                        PrChallanChildGeneral::insert($pr_challan_child_po);
                    }
                    if (count($pr_challan_wash_colors) > 0) {
                        PrChallanWashColor::where( 'pr_challan_master_id', $id)->delete();
                        PrChallanWashColor::insert($pr_challan_wash_colors);
                    }
                // }
            } elseif ($request->challan_type == 3 && $request->rm_garment == 1 && $request->material_type == 1 && $request->to_unit == 16) {
                $gsl_challan_rolls = [];
                $fcr_ids = [];
                $st_inv_ids = [];
                $date = date('Y-m-d H:i:s');
                $newFCR = [];
                $newStInv = [];
                $fcrQty = [];
                $StInvQty = [];
                foreach ($request->rolls as $roll) {
                    if($roll['transfer_qty'] > 0 && (($roll['actual_qty'] - $roll['transfer_qty']) > 0))
                    {
                        $newFCR[] = $roll['fcr_id'];
                        $newStInv[] = $roll['st_inv_id'];
                    }
                    $fcr_ids[] = $roll['fcr_id'];
                    $st_inv_ids[] = $roll['st_inv_id'];
                    $fcrQty[$roll['fcr_id']] = $roll['transfer_qty'];
                    $StInvQty[$roll['st_inv_id']] = $roll['transfer_qty'];
                    $gsl_challan_rolls[] = collect($roll)->only([
                        "fcr_id",
                        "gi_id",
                        "unit_id",
                        "roll_no",
                        "sup_roll_no",
                        "inv_yds",
                        "challan_no",
                        "art_id",
                        "transfer_qty",
                        "gi_order_id",
                        "aw_clr_id",
                        "gi_clr_id",
                        "final_clr_id",
                        "final_order_id",
                        "style",
                        "stl_id",
                        "os_order_id",
                        "os_order_code",
                        "season",
                        "order_code",
                        "wash_shrinkage_status",
                        "fp_status",
                        "bin_id",
                        "package",
                        "buyer_id",
                        "clr_name",
                        "inv_mtr",
                        "art_name",
                        "stl_no",
                        "actual_qty"
                        ])->merge(['pr_challan_master_id'=>$id,'created_at' => $date])->all();
                }
                if(count($gsl_challan_rolls) > 0)
                {
                    DB::table('mbm_production.pr_challan_child_general')->where('pr_challan_master_id', $id)->delete();
                    DB::table('mbm_production.pr_challan_child_general')->insert($gsl_challan_rolls);
                   if($request->draft_status == 2)
                    {
                        $cloneRolls = FabricColorRoll::whereIn('id',$newFCR)->get();
                        $newRoll = [];
                        $cloneDate = date('Y-m-d H:i:s');
                        if(!$cloneRolls->isEmpty())
                        {
                            
                            $clonedFCRIds = [];
                            foreach ($cloneRolls as $roll) {
                                $rollData = collect($request->rolls)->where('fcr_id',$roll->id)->first();
                                $newRollNo = $roll->roll_no.'01';
                                $newRoll[$roll->roll_no] = $newRollNo;
                                $clonedRoll = $roll->replicate();
                                $clonedRoll->roll_no = $newRollNo;
                                $clonedRoll->inv_yds = $rollData['actual_qty'] - ($rollData['transfer_qty'] ?? 0);
                                 $clonedRoll->inv_mtr =  round($clonedRoll->inv_yds * 0.9144,2);
                                $clonedRoll->act_yds = null;
                                $clonedRoll->created_at = $cloneDate;
                                $clonedRoll->updated_at = $cloneDate;
                                $clonedRoll->ref_fcr_id = $roll->id;
                                $clonedRoll->save();
                                $clonedFCRIds[] = $clonedRoll->id;
                            }
                        
                        }
                        //Clone St Inventory
                        $cloneStInvs = StInventory::whereIn('id',$newStInv)->get();
                        if(!$cloneStInvs->isEmpty())
                        {
                            foreach ($cloneStInvs as $stInv) {
                                $rollData = collect($request->rolls)->where('st_inv_id',$stInv->id)->first();
                                $clonedStInv = $stInv->replicate();
                                $clonedStInv->roll = $newRoll[$stInv->roll] ?? $stInv->roll.'01';
                                $clonedStInv->qty =  $rollData['actual_qty'] - ($rollData['transfer_qty'] ?? 0);
                                $clonedStInv->remaining_qty =  $rollData['actual_qty'] - ($rollData['transfer_qty'] ?? 0);
                                $clonedStInv->issued_qty = 0;
                                $clonedStInv->laysheet_remaining_qty = null;
                                $clonedStInv->laysheet_status = 0;
                                $clonedStInv->created_at = $cloneDate;
                                $clonedStInv->updated_at = $cloneDate;
                                $clonedStInv->save();
                            }
                        }
                        $fabricRolls = FabricColorRoll::whereIn('id',$fcr_ids)->get();
                        foreach ($fabricRolls as $key => $fabric_roll) {
                            $fabric_roll->unit_id = 16;
                            $fabric_roll->inv_yds = $fcrQty[$fabric_roll->id] ?? $fabric_roll->inv_yds;
                            $fabric_roll->inv_mtr =  round($fabric_roll->inv_yds * 0.9144,2);
                            $fabric_roll->act_yds = $fcrQty[$fabric_roll->id] ?? ($fabric_roll->act_yds > 0 ? $fabric_roll->act_yds : null);
                            $fabric_roll->save();
                        }
                        if(count($st_inv_ids))
                        {
                            $stockGroups = StInventory::whereIn('id',$st_inv_ids)
                            ->selectRaw("order_id,clr_id,art_id,item_id,SUM(remaining_qty) as qty,roll_stage")
                            ->groupBy('order_id','clr_id','art_id','item_id','roll_stage')
                            ->get();

                            if(!$stockGroups->isEmpty())
                            {
                                foreach ($stockGroups as $stock) {
                                    $stStock = StStocks::where([
                                        'order_id' => $stock->order_id,
                                        'clr_id' => $stock->clr_id,
                                        'art_id' => $stock->art_id,
                                        'item_id' => $stock->item_id
                                    ])->first();
                                    if($stStock)
                                    {
                                        if($stock->roll_stage == 1)
                                        {
                                            $stStock->qty = $stStock->qty - $stock->qty;
                                        }elseif ($stock->roll_stage == 2) {
                                            $stStock->stock = $stStock->stock - $stock->qty;
                                        }elseif ($stock->roll_stage == 3) {
                                            $stStock->leftover_qty = $stStock->leftover_qty - $stock->qty;
                                        }
                                        $stStock->save();
                                    }
                                }
                            }
                            $stInvRolls = StInventory::whereIn('id',$st_inv_ids)->get();
                            foreach ($stInvRolls as $st_inv_roll) {
                                $st_inv_roll->unit_id = 16;
                                $st_inv_roll->qty = $StInvQty[$st_inv_roll->id] ?? $st_inv_roll->qty;
                                $st_inv_roll->remaining_qty = 0;
                                $st_inv_roll->issued_qty = $StInvQty[$st_inv_roll->id]; 
                                $st_inv_roll->save();

                            }
                        }
                    }
                }
            }elseif($request->challan_type == 3 && $request->rm_garment == 1 && $request->material_type == 2 && $request->to_unit == 16){

                $rcv_accessories = collect($request->accessories)->where('transfer_qty','>',0)->values()->toArray();
                $accessories = array_map(function($item) use ($id){
                    unset($item['id']);
                    unset($item['sent_qty']);
                    unset($item['group_key']);
                    $item['pr_challan_master_id'] = $id;
                    return $item;
                },$rcv_accessories);
            
                if(!empty($accessories))
                {
                    $old_acc_Data = PrChallanAccessories::where('pr_challan_master_id',$id)->get();
                    $st_acc_details_id = collect($old_acc_Data)->pluck('st_acc_details_id')->unique()->filter()->toArray();
                    $st_inv_id = collect($old_acc_Data)->pluck('st_inv_id')->unique()->filter()->toArray();
                    StAccessoriesDetail::whereIn('id',$st_acc_details_id)->update(['lock_status' => 0]);
                    StInventory::whereIn('id',$st_inv_id)->update(['lock_status' => 0]);
                    PrChallanAccessories::where('pr_challan_master_id',$id)->delete();
                    PrChallanAccessories::insert($accessories);

                    if($request->draft_status == 1)
                    {
                        $st_acc_details_id = collect($rcv_accessories)->pluck('st_acc_details_id')->unique()->filter()->toArray();
                        $st_inv_id = collect($rcv_accessories)->pluck('st_inv_id')->unique()->filter()->toArray();
                        StAccessoriesDetail::whereIn('id',$st_acc_details_id)->update(['lock_status' => 1]);
                        StInventory::whereIn('id',$st_inv_id)->update(['lock_status' => 1]);

                    }else{
                        if($request->custom_data == 2 && !in_array($request->to_unit, [1,2,3]) && $request->draft_status == 2)
                        {
                            foreach ($rcv_accessories as $acc) {
                                $acc_data = StAccessoriesDetail::where('id', $acc['st_acc_details_id'])->lockForUpdate()->firstOrFail();
                                if($acc_data)
                                {
                                    if($acc_data->receive_qty >= $acc['transfer_qty'])
                                    {
                                        $acc_data->receive_qty = $acc_data->receive_qty - $acc['transfer_qty'];
                                        $acc_data->lock_status = 1;
                                        $acc_data->save();
                                    }else{
                                        DB::rollBack();
                                        $data['message'] = $acc['item_name'].' Barcode '.$acc['barcode'].' Challan No. '.$acc['challan_no'].' available qty is shorter than transfer qty';
                                        return $data;
                                    }
                                }

                                $acc_data = StInventory::where([['id', $acc['st_inv_id']],['gate_in_id',$acc['gate_in_id']]])->lockForUpdate()->firstOrFail();
                                if($acc_data)
                                {
                                    if($acc_data->remaining_qty >= ($acc['transfer_qty'] ?? 0))
                                    {
                                        $acc_data->remaining_qty = $acc_data->remaining_qty - ($acc['transfer_qty'] ?? 0);
                                        $acc_data->lock_status = 1;
                                        $acc_data->save();
                                    }else{
                                        DB::rollBack();
                                        $data['message'] = $acc['item_name'].' Barcode '.$acc['barcode'].' Challan No. '.$acc['challan_no'].' available qty is shorter than transfer qty';
                                        return $data;
                                    }
                                }
                            }
                            // $gi_child_data = collect($rcv_accessories)->groupBy('gate_in_details_id')->map(function($q){
                            //     return $q->sum('transfer_qty');
                            // })->toArray();
                            // if(count($gi_child_data) > 0)
                            // {
                            //     foreach ($gi_child_data as $id => $value) {
                            //         $gi_child = GateInDetails::where('id', $id)->lockForUpdate()->firstOrFail();
                            //         if($gi_child)
                            //         {
                            //             if($gi_child->receive_qty >= $value)
                            //             {
                            //                 $gi_child->receive_qty = $gi_child->receive_qty - $value;
                            //                 $gi_child->save();
                            //             }
                            //         }
                            //     }
                            // }
                        }
                    }
                }
            }else {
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
                                'item' => $challan_info['item'] ?? null,
                                'buyer_id' => $challan_info['buyer_id'] ?? null,
                                'brand_id' => $challan_info['brand_id'] ?? null,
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
                if(count($removed_ids) > 0)
                {
                    DB::table('mbm_production.pr_challan_child_general')->whereIn('id', $removed_ids)->delete();
                }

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
                ->where(function($c)use($unit_id){
                    $c->where('b.prod_unit', $unit_id)
                    ->orWhere('b.prod_unit', 16);
                })
                ->where('b.mr_buyer_b_id', $buyer_id);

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
                    'e.cnt_name','u.hr_unit_short_name as prod_unit','b.mr_brand_br_id'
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
            if($input->challan_type == 2)
            {
                $challan_data = DB::table('mbm_production.pr_challan_child_general as c')
                ->join('mbm_production.pr_challan_master as m','c.pr_challan_master_id','m.id')
                ->join('mr_purchase_order as po','c.po_id','po.po_id')
                ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
                ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
                ->join('mr_country as cnt','po.po_delivery_country','cnt.cnt_id')
                ->join('mr_material_color as cl','po.clr_id','cl.clr_id')
                ->join('hr_unit as fu','m.unit_id','fu.hr_unit_id')
                ->join('hr_unit as tu','m.to_unit_id','tu.hr_unit_id')
                ->where('m.challan_type',2)
                ->when(!empty($input->unit_id), function ($q) use ($input) {
                    if($input->send_receive == 2)
                    {
                        $q->whereIn('m.to_unit_id',  $input->unit_id)->where("m.receive_status",1);
                    }else{
                        $q->whereIn('m.unit_id',  $input->unit_id);
                    }
                })
                ->when($input->from_date && $input->to_date, function ($q) use ($input) {
                    $q->whereBetween('m.challan_date', [$input->from_date, $input->to_date]);
                })
                 ->when(trim($input->vehicle_no) != "", function ($q) use ($input) {
                    $q->where('m.vehicle_no', 'like', '%' . trim($input->vehicle_no) . '%');
                })
                ->when(trim($input->lock_no) != "", function ($q) use ($input) {
                    $q->where('m.lock_no', 'like', '%' . trim($input->lock_no) . '%');
                })
                ->when(!empty($input->buyer_id), function ($q) use ($input) {
                    $q->whereIn('o.mr_buyer_b_id',  $input->buyer_id);
                })
                ->when(isset($input->order) && !empty($input->order), function ($q) use ($input) {
                    $q->whereIn('o.order_id',  $input->order);
                })
                ->when(isset($input->style) && !empty($input->style), function ($q) use ($input) {
                    $q->whereIn('s.stl_id',  $input->style);
                })
                ->when(isset($input->po_id) && !empty($input->po_id), function ($q) use ($input) {
                    $q->whereIn('po.po_id',  $input->po_id);
                })
                ->when(!empty($input->wash_type), function ($q) use ($input) {
                    $q->where('m.wash_type',  $input->wash_type);
                })
                ->selectRaw("m.id,m.challan_no,m.challan_date,fu.hr_unit_short_name as from_unit,tu.hr_unit_short_name as to_unit,b.b_name,s.stl_no,o.order_code,po.po_no,cnt.cnt_name,
                (CASE WHEN cl.clr_addt_name IS NOT NULL THEN CONCAT(cl.clr_name,' (',cl.clr_addt_name,')') ELSE cl.clr_name END) as clr_name,po.po_qty,po.po_ex_fty,c.shift_qty,c.received_qty")
                ->orderBy('m.challan_date','asc')
                ->orderBy('m.id','asc')
                ->get()
                ->groupBy('id')->map(function($q){
                    $challan_info = $q->first();
                    return [
                        'from_unit' => $challan_info->from_unit,
                        'to_unit' => $challan_info->to_unit,
                        'challan_no' => $challan_info->challan_no,
                        'challan_date' => $challan_info->challan_date,
                        'total_send' => $q->sum('shift_qty'),
                        'total_receive' => $q->sum('received_qty'),
                        'po_data' => $q->values()->toArray(),
                    ];
                })->values();
                if ($input->download == 'pdf') {
                    ini_set('memory_limit', '1024M');
                    ini_set('max_execution_time', 600);
                    $flatRows = [];

                    foreach ($challan_data as $i => $record) {
                        foreach (($record['po_data'] ?? []) as $j => $inv) {
                            $flatRows[] = [
                                'sl' => $i + 1,
                                'from_unit' => $record['from_unit'] ?? '',
                                'to_unit' => $record['to_unit'] ?? '',
                                'challan_no' => $record['challan_no'] ?? '',
                                'challan_date' => $record['challan_date'] ?? '',
                                'row_no' => $j + 1,
                                'b_name' => $inv->b_name ?? '',
                                'stl_no' => $inv->stl_no ?? '',
                                'order_code' => $inv->order_code ?? '',
                                'po_no' => $inv->po_no ?? '',
                                'cnt_name' => $inv->cnt_name ?? '',
                                'clr_name' => $inv->clr_name ?? '',
                                'po_ex_fty' => $inv->po_ex_fty ?? '',
                                'po_qty' => $inv->po_qty ?? 0,
                                'shift_qty' => $inv->shift_qty ?? 0,
                                'received_qty' => $inv->received_qty ?? 0,
                            ];
                        }

                        $flatRows[] = [
                            'is_total' => true,
                            'challan_no' => $record['challan_no'] ?? '',
                            'shift_qty' => $record['total_send'] ?? 0,
                            'received_qty' => $record['total_receive'] ?? 0,
                        ];
                    }

                    $totalSendQty = collect($challan_data)->sum('total_send');
                    $totalReceiveQty = collect($challan_data)->sum('total_receive');

                    $chunks = array_chunk($flatRows, 500);

                    $tempPath = storage_path('app/temp_pdf');

                    if (!File::exists($tempPath)) {
                        File::makeDirectory($tempPath, 0777, true);
                    }

                    $merger = new Merger();

                    foreach ($chunks as $index => $chunk) {
                        $pdf = Pdf::setOptions([
                            'isPhpEnabled' => true,
                        ])->loadView('production.report.wash-chllan-report-pdf', [
                            'rows' => $chunk,
                            'fields' => $input,
                            'totalSendQty' => $totalSendQty,
                            'totalReceiveQty' => $totalReceiveQty,
                            'showGrandTotal' => $index == 0,
                        ])
                        ->setPaper('a4', 'landscape');

                        $filePath = $tempPath . '/wash_challan_part_' . $index . '.pdf';

                        file_put_contents($filePath, $pdf->output());

                        $merger->addFile($filePath);
                    }

                    $mergedPdf = $merger->merge();

                    $mergedPath = storage_path('app/temp_pdf/wash_challan_merged.pdf');
                    file_put_contents($mergedPath, $mergedPdf);

                    $finalPdf = new Fpdi();

                    $finalPdf->setPrintHeader(false);
                    $finalPdf->setPrintFooter(false);
                    $finalPdf->SetAutoPageBreak(false, 0);

                    $pageCount = $finalPdf->setSourceFile($mergedPath);

                    for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                        $templateId = $finalPdf->importPage($pageNo);
                        $size = $finalPdf->getTemplateSize($templateId);

                        $orientation = $size['width'] > $size['height'] ? 'L' : 'P';

                        $finalPdf->AddPage($orientation, [$size['width'], $size['height']]);
                        $finalPdf->useTemplate($templateId, 0, 0, $size['width'], $size['height']);

                        $finalPdf->SetFont('helvetica', '', 6);
                        $finalPdf->SetTextColor(0, 0, 0);

                        $text = 'Page ' . $pageNo . ' of ' . $pageCount;

                        $finalPdf->SetY($size['height'] - 10);
                        $finalPdf->Cell(0, 5, $text, 0, 0, 'C');
                    }

                    $finalOutput = $finalPdf->Output('wash_challan_report.pdf', 'S');

                    File::deleteDirectory($tempPath);

                    return response($finalOutput)
                        ->header('Content-Type', 'application/pdf')
                        ->header('Content-Disposition', 'attachment; filename="wash_challan_report.pdf"');
                                    }
                $data['status'] = true;
                $data['message'] = 'success';
                $data["value"] = $challan_data;
                $data["fields"] = $input;
            }else{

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
                    ->when(!empty($input->wash_type), function ($q) use ($input) {
                        $q->where('a.wash_type',  $input->wash_type);
                    })
                    ->when(!empty($input->unit_id), function ($q) use ($input) {
                        if($input->challan_type == 2 && $input->send_receive == 2)
                        {
                            $q->whereIn('a.to_unit_id',  $input->unit_id)->where("a.receive_status",1);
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
                }elseif($input->challan_type == 2 && !empty($input->order_id)) {
                    $queryMaster->leftJoin('mbm_production.pr_challan_child_general as pcc', 'a.id', 'pcc.pr_challan_master_id')
                        // ->leftJoin('mr_purchase_order as po', 'pcc.po_id', 'po.po_id')
                        ->where('pcc.order_id',  $input->order_id)
                        ->groupBy('a.id');
                }

                $challan_master = $queryMaster->select('a.*', 'b.b_shortname', 'b.b_address', 'c.shipping_mode_name')
                    ->orderBy('a.challan_date','asc')
                    ->get();
                // dd($challan_master);
                $challan_master_ids = $challan_master->pluck('id')->all();
                if(!in_array($input->challan_type,[1,2,3]))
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

                }elseif ($input->challan_type == 2) {
                    $challan_child = DB::table('mbm_production.pr_challan_wash_colors as wc')
                    ->leftJoin('mr_order_entry as o','wc.order_id','o.order_id')
                ->leftJoin('mbm_production.pr_challan_child_general as c', function ($join) {
                        $join->on('wc.pr_challan_master_id', '=', 'c.pr_challan_master_id')
                            ->on('wc.order_id', '=', 'c.order_id')
                            ->on('wc.clr_id', '=', 'c.clr_id')
                            ->where('c.shift_qty', '>', 0); // this becomes part of the ON clause
                    })
                    ->whereIn('wc.pr_challan_master_id', $challan_master_ids)
                    ->when(!empty($input->order_id),function($q) use ($input){
                        $q->where('wc.order_id',$input->order_id);
                    })
                    ->when(!empty($input->buyer_id),function($q) use ($input){
                        $q->where('o.mr_buyer_b_id',$input->buyer_id);
                    })
                    ->selectRaw("wc.pr_challan_master_id,wc.order_id,wc.clr_id,wc.order_code,wc.clr_name,wc.shift_qty,wc.received_qty,wc.reject_qty,wc.clr_qty,wc.stl_no,c.po_no,c.po_qty,c.po_id,
                    c.received_qty as po_received_qty,c.reject_qty as po_reject_qty,CONCAT_WS('_',wc.order_id,wc.clr_id) as order_clr,o.mr_buyer_b_id as b_id,wc.remarks")
                    ->orderBy('wc.pr_challan_master_id','asc')
                    ->get()->groupBy('pr_challan_master_id')->map(function($q){
                        $i = 1;
                        $data = $q->groupBy('order_clr')->map(function($q) use (&$i){
                            $order_color = $q->first();
                            return (Object)[
                                'stl_no' => $order_color->stl_no,
                                'order_code' => $order_color->order_code,
                                'clr_name' => $order_color->clr_name,
                                'clr_qty' => $order_color->clr_qty,
                                'b_id' => $order_color->b_id,
                                'shift_qty' => $order_color->shift_qty,
                                'received_qty' => $order_color->received_qty,
                                'reject_qty' => $order_color->reject_qty,
                                'po_data' => $q->where('po_id','>',0)->values()->map(function($p) use (&$i){
                                    $p->serial = $i;
                                    $i++;
                                    return $p;
                                }),
                                'rowspan' => $q->where('po_id','>',0)->count() > 0 ? $q->where('po_id','>',0)->count() : 1
                            ];
                        })->values();
                        return $data;
                    });

                }else{
                    $challan_childQuery = DB::table('mbm_production.pr_challan_child_general as a')
                    ->leftJoin('mr_order_entry as o','a.order_id','o.order_id')
                    ->leftJoin('mr_buyer as mb','a.buyer_id','mb.b_id')
                    ->whereIn('a.pr_challan_master_id', $challan_master_ids)
                    ->select('a.*', 'mb.b_shortname as b_name', 'mb.b_address','o.mr_buyer_b_id as b_id', DB::raw('@cnt_name := null AS cnt_name'), DB::raw('@country_fob := null AS country_fob'));
                    if($input->challan_type == 2) {
                        if(!empty($input->order_id)) {
                            $challan_childQuery->where('o.order_id',  $input->order_id);
                        }
                        if(!empty($input->buyer_id)) {
                            $challan_childQuery->where('o.mr_buyer_b_id',  $input->buyer_id);
                        }
                    }
                    
                    $challan_child = $challan_childQuery->get()->groupBy('pr_challan_master_id');
                }

                // dd($challan_master_ids, $challan_child);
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
                $data["fields"] = $input;
            }
        } catch (\Throwable $th) {
            $data['status'] = False;
            $data['message'] = $th->getMessage();
            $data["value"] = [];
        }
        return response()->json($data);
    }


    public function wash_trasnsfer_po_list(int $unit_id,Request $request)
    {
       
        $data               = [];
        $purchase_orders    = [];
        $from_unit          = $request->from_unit;
        $po_no              = isset($request->po_no) ? $request->po_no : null;
        $stl_no             = isset($request->stl_no) ? $request->stl_no : null;
        $order_code         = isset($request->order_code) ? $request->order_code : null;
        $clr_name           = isset($request->clr_name) ? $request->clr_name : null;
        $wash_type          = isset($request->wash_type) ? $request->wash_type : null;
        $wash_return_type   = isset($request->wash_return_type) ? $request->wash_return_type : null;
        if(!empty($stl_no) || !empty($order_code) || !empty($clr_name) || !empty($po_no)){
            // if($unit_id == 1)
            // {
            //     $dpAgg = DB::table('daily_productions')
            //     ->select('order_id', 'clr_id', DB::raw('SUM(prod_qty) as cutting_qty'))
            //     ->where('mr_operation_type_id', 1)
            //     ->groupBy('order_id', 'clr_id');

            //     $purchase_orders = DB::table('mr_purchase_order as po')
            //     ->join('mr_material_color as mmc', 'po.clr_id', '=', 'mmc.clr_id')
            //     ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
            //     ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            //     ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
            //     ->join('mr_brand as mbr', 'o.mr_brand_br_id', 'mbr.br_id')
            //     //  ->leftJoin("daily_productions as dp",function($join){
            //     //         $join->on('dp.order_id','o.order_id')
            //     //         ->on('dp.clr_id','po.clr_id')
            //     //         ->where('dp.mr_operation_type_id',1);
            //     //     })
            //      ->leftJoinSub($dpAgg, 'dp', function($join){
            //         $join->on('dp.order_id', '=', 'o.order_id')
            //             ->on('dp.clr_id', '=', 'po.clr_id');
            //     })
            //     ->when(!in_array($unit_id,[8,17]),function($q) use ($unit_id){
            //         $q->where('o.prod_unit',$unit_id);
            //     })

            //     ->when($order_code,function($q) use ($order_code){
            //         $q->where('o.order_code','like',"%{$order_code}%");
            //     })
            //     ->when($stl_no,function($q) use ($stl_no){
            //         $q->where('s.stl_no','like',"%{$stl_no}%");
            //     })
            //     ->when($clr_name,function($q) use ($clr_name){
            //         $q->where(function($c) use ($clr_name){
            //             $c->where('mmc.clr_name','like',"%{$clr_name}%")
            //             ->orWhere('mmc.clr_code','like',"%{$clr_name}%")
            //             ->orWhere('mmc.clr_addt_name','like',"%{$clr_name}%");
            //         });
            //     })
            //      ->where('o.is_closed','<>',1)
            //     ->groupBy(['po.mr_order_entry_order_id','po.clr_id'])
            //     ->select(DB::raw("SUM(po.po_qty) as clr_qty"),'o.order_code','s.stl_no','b.b_id','b.b_name',
            //     'o.order_id','s.stl_id','po.clr_id',
            //     DB::raw("GROUP_CONCAT(DISTINCT po.po_ex_fty SEPARATOR ', ') as po_ex_fty"),
            //     DB::raw("CONCAT_WS('_',po.mr_order_entry_order_id,po.clr_id) as order_clr"),
            //     'o.prod_unit as hr_unit_id','mmc.clr_name','mmc.clr_code','mmc.clr_addt_name', 'mbr.br_id', 'mbr.br_name',
            //     DB::raw("SUM(po.wash_receive_qty) as wash_receive_qty"),
            //     DB::raw("SUM(po.wash_delivery_qty) as wash_delivery_qty"),
            //     DB::raw("SUM(po.rewash_receive_qty) as rewash_receive_qty"),
            //     DB::raw("SUM(po.rewash_delivery_qty) as rewash_delivery_qty"),
            //     DB::raw("SUM(po.reinstone_receive_qty) as reinstone_receive_qty"),
            //     DB::raw("SUM(po.reinstone_delivery_qty) as reinstone_delivery_qty"),
            //    DB::raw("COALESCE(dp.cutting_qty, 0) as cutting_qty")
            //     )
            //     ->orderBy('po.po_ex_fty','asc')
            //     ->orderBy('po.po_id','asc')
            //     ->get();
            // }else
            if(in_array($unit_id,[1,2])){
                $purchase_orders = DB::table('mr_purchase_order as po')
                ->leftJoin('mr_material_color as mmc', 'po.clr_id', '=', 'mmc.clr_id')
                ->leftJoin('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
                ->leftJoin('mr_style as s','o.mr_style_stl_id','s.stl_id')
                ->leftJoin('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
                ->leftJoin('mr_country as c', 'po.po_delivery_country', 'c.cnt_id')
                ->leftJoin("daily_productions as dp",function($join){
                     $join->on('dp.po_id','po.po_id')
                    ->where('dp.mr_operation_type_id',2)
                    ->where('dp.status','Out');
                })
                // ->leftJoin("mbm_os.os_daily_productions as gdp",'gdp.po_id','po.po_id')
                ->when(!in_array($unit_id,[8,17]),function($q) use ($unit_id){
                    $q->where('o.prod_unit',$unit_id);
                })
                ->when($order_code,function($q) use ($order_code){
                    $q->where('o.order_code','like',"%{$order_code}%");
                })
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
                })
                ->where('o.wash_close',1)
                ->where('po.po_qty','>',0)
                ->where('po.po_ex_fty','>',date('Y-m-01', strtotime('-6 months')))
                ->selectRaw("po.po_id,po.po_no,po.po_ex_fty,po.po_qty,o.order_code,s.stl_no,b.b_id,b.b_name,
                    po.po_ex_fty,o.order_id,s.stl_id,po.clr_id,c.cnt_name,c.cnt_id,
                    o.prod_unit as hr_unit_id,(CASE WHEN mmc.clr_addt_name IS NOT NULL THEN CONCAT(mmc.clr_name,' (',mmc.clr_addt_name,')') ELSE mmc.clr_name END) as color,mmc.clr_name,
                    po.wash_receive_qty,po.wash_delivery_qty,po.rewash_receive_qty,po.rewash_delivery_qty,po.reinstone_receive_qty,po.reinstone_delivery_qty,
                    
                    SUM(COALESCE(dp.prod_qty,0)) as sewing_qty
                    ")
                ->groupBy('po.po_id')
                ->orderBy('po.po_ex_fty','asc')
                ->orderBy('po.po_id','asc')
                ->get();
                $os_daily_productions = DB::table('mbm_os.os_daily_productions')
                ->whereIn('po_id',collect($purchase_orders)->pluck('po_id')->toArray())
                ->selectRaw("po_id,SUM(sewing_qty) as sewing_qty")
                ->where('sewing_qty','>',0)
                ->groupBy('po_id')
                ->pluck('sewing_qty','po_id')
                ->toArray();
                $purchase_orders = $purchase_orders->map(function($q) use ($os_daily_productions){
                    $q->sewing_qty = $q->sewing_qty + ($os_daily_productions[$q->po_id] ?? 0);
                    return $q;
                });
            }elseif($unit_id == 3){
                $purchase_orders = DB::table('mr_purchase_order as po')
                ->leftJoin('mr_material_color as mmc', 'po.clr_id', '=', 'mmc.clr_id')
                ->leftJoin('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
                ->leftJoin('mr_style as s','o.mr_style_stl_id','s.stl_id')
                ->leftJoin('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
                ->leftJoin('mr_country as c', 'po.po_delivery_country', 'c.cnt_id')
                ->leftJoin("daily_productions as dp",function($join){
                     $join->on('dp.po_id','po.po_id')
                    ->where('dp.mr_operation_type_id',1);
                })
                // ->leftJoin("mbm_os.os_daily_productions as gdp",'gdp.po_id','po.po_id')
                ->when(!in_array($unit_id,[8,17]),function($q) use ($unit_id){
                    $q->where('o.prod_unit',$unit_id);
                })
                ->when($order_code,function($q) use ($order_code){
                    $q->where('o.order_code','like',"%{$order_code}%");
                })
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
                })
                ->where('o.is_closed','<>',1)
                ->where('po.po_qty','>',0)
                ->where('po.po_ex_fty','>',date('Y-m-01', strtotime('-6 months')))
                ->selectRaw("po.po_id,po.po_no,po.po_ex_fty,po.po_qty,o.order_code,s.stl_no,b.b_id,b.b_name,
                    po.po_ex_fty,o.order_id,s.stl_id,po.clr_id,c.cnt_name,c.cnt_id,
                    o.prod_unit as hr_unit_id,(CASE WHEN mmc.clr_addt_name IS NOT NULL THEN CONCAT(mmc.clr_name,' (',mmc.clr_addt_name,')') ELSE mmc.clr_name END) as color,mmc.clr_name,
                    po.wash_receive_qty,po.wash_delivery_qty,po.rewash_receive_qty,po.rewash_delivery_qty,po.reinstone_receive_qty,po.reinstone_delivery_qty,
                    
                    SUM(COALESCE(dp.prod_qty,0)) as cutting_qty
                    ")
                ->groupBy('po.po_id')
                ->orderBy('po.po_ex_fty','asc')
                ->orderBy('po.po_id','asc')
                ->get();
                $os_daily_productions = DB::table('mbm_os.os_daily_productions')
                ->whereIn('po_id',collect($purchase_orders)->pluck('po_id')->toArray())
                ->selectRaw("po_id,SUM(cutting_qty) as cutting_qty")
                ->where('cutting_qty','>',0)
                ->groupBy('po_id')
                ->pluck('cutting_qty','po_id')
                ->toArray();
                $purchase_orders = $purchase_orders->map(function($q) use ($os_daily_productions){
                    $q->cutting_qty = $q->cutting_qty + ($os_daily_productions[$q->po_id] ?? 0);
                    return $q;
                });
            }
            
        }

        // if($unit_id == 1)
        // {
        //      $data = collect($purchase_orders)->where('cutting_qty','>',0)->map(function($q) use ($from_unit,$wash_type,$wash_return_type){
        //         $flag = true;
        //         if(in_array($from_unit,[8,17]))
        //         {
        //             if($wash_type == 2){
        //                 $balance =($q->rewash_receive_qty - $q->rewash_delivery_qty);
        //             }elseif($wash_type == 3){
        //                 $balance =($q->reinstone_receive_qty - $q->reinstone_delivery_qty);
        //             }else{
        //                 $balance =($q->wash_receive_qty - $q->wash_delivery_qty);
        //                 // $flag = $balance == 0 ? false : true;
        //             }
                    
        //         }
        //         if($wash_type == 3){
        //             $q->wash_receive_qty = $q->reinstone_receive_qty;
        //             $q->wash_delivery_qty = $q->reinstone_delivery_qty;
        //         }
        //         if($wash_return_type == 2)
        //         {
        //             $q->wash_receive_qty = $q->reinstone_receive_qty;
        //             $q->wash_delivery_qty = $q->reinstone_delivery_qty;
        //         }
        //         $q->transfer_qty = null;
        //         $q->reject_qty = null;
        //         $q->remarks = null;
        //         $q->po_id = $q->stl_id.'_'.$q->order_id.'_'.$q->clr_id;
        //         return $flag == true ? $q : null;
        //     })->filter()->values()->toArray();
        // }else
        if(in_array($unit_id,[1,2])){
             $data = collect($purchase_orders)->map(function($q) use ($from_unit,$wash_type,$wash_return_type){
               
                $flag = true;
                if(in_array($from_unit,[8,17]))
                {
                    if($wash_type == 2){
                        $balance =($q->rewash_receive_qty - $q->rewash_delivery_qty);
                        // dd($q->rewash_receive_qty,$q->rewash_delivery_qty,$balance);
                    }elseif($wash_type == 3){
                        $balance =($q->reinstone_receive_qty - $q->reinstone_delivery_qty);
                    }elseif($wash_type == 1){
                        $balance =($q->wash_receive_qty - $q->wash_delivery_qty);
                    }else{
                        if($wash_return_type == 1)
                        {
                            $balance =($q->wash_receive_qty - $q->wash_delivery_qty);
                        }elseif($wash_return_type == 2)
                        {
                            $balance =($q->reinstone_receive_qty - $q->reinstone_delivery_qty);
                        }
                    }
                    
                }else{
                    
                    if($wash_type == 2){
                        $balance =($q->wash_delivery_qty - $q->rewash_receive_qty);
                    }elseif($wash_type == 3){
                        $balance =($q->wash_delivery_qty - $q->reinstone_receive_qty);
                    }elseif($wash_type == 1){
                        $balance =($q->sewing_qty - $q->wash_receive_qty);
                    }else{
                        if($wash_return_type == 1)
                        {
                            $balance =($q->wash_receive_qty - $q->wash_delivery_qty);
                        }elseif($wash_return_type == 2)
                        {
                            $balance =($q->reinstone_receive_qty - $q->reinstone_delivery_qty);
                        }
                    }
                }
                $q->balance_qty =$balance;
                if($wash_type == 3){
                    $q->wash_receive_qty = $q->reinstone_receive_qty;
                    $q->wash_delivery_qty = $q->reinstone_delivery_qty;
                }
                if($wash_type == 2){
                    $q->wash_receive_qty = $q->rewash_receive_qty;
                    $q->wash_delivery_qty = $q->rewash_delivery_qty;
                }

                if($wash_return_type == 2)
                {
                    $q->wash_receive_qty = $q->reinstone_receive_qty;
                    $q->wash_delivery_qty = $q->reinstone_delivery_qty;
                }
                $q->transfer_qty = null;
                $q->reject_qty = null;
                $q->remarks = null;
                return $flag == true ? $q : null;
            })->filter()->values()->toArray();
        }elseif($unit_id == 3){
             $data = collect($purchase_orders)->map(function($q) use ($from_unit,$wash_type,$wash_return_type){
               
                $flag = true;
                if(in_array($from_unit,[8,17]))
                {
                    if($wash_type == 2){
                        $balance =($q->rewash_receive_qty - $q->rewash_delivery_qty);
                        // dd($q->rewash_receive_qty,$q->rewash_delivery_qty,$balance);
                    }elseif($wash_type == 3){
                        $balance =($q->reinstone_receive_qty - $q->reinstone_delivery_qty);
                    }elseif($wash_type == 1){
                        $balance =($q->wash_receive_qty - $q->wash_delivery_qty);
                    }else{
                        if($wash_return_type == 1)
                        {
                            $balance =($q->wash_receive_qty - $q->wash_delivery_qty);
                        }elseif($wash_return_type == 2)
                        {
                            $balance =($q->reinstone_receive_qty - $q->reinstone_delivery_qty);
                        }
                    }
                    
                }else{
                    
                    if($wash_type == 2){
                        $balance =($q->wash_delivery_qty - $q->rewash_receive_qty);
                    }elseif($wash_type == 3){
                        $balance =($q->wash_delivery_qty - $q->reinstone_receive_qty);
                    }elseif($wash_type == 1){
                        $balance =($q->cutting_qty - $q->wash_receive_qty);
                    }else{
                        if($wash_return_type == 1)
                        {
                            $balance =($q->wash_receive_qty - $q->wash_delivery_qty);
                        }elseif($wash_return_type == 2)
                        {
                            $balance =($q->reinstone_receive_qty - $q->reinstone_delivery_qty);
                        }
                    }
                }
                $q->balance_qty =$balance;
                if($wash_type == 3){
                    $q->wash_receive_qty = $q->reinstone_receive_qty;
                    $q->wash_delivery_qty = $q->reinstone_delivery_qty;
                }
                if($wash_type == 2){
                    $q->wash_receive_qty = $q->rewash_receive_qty;
                    $q->wash_delivery_qty = $q->rewash_delivery_qty;
                }

                if($wash_return_type == 2)
                {
                    
                    $q->wash_receive_qty = $q->reinstone_receive_qty;
                    $q->wash_delivery_qty = $q->reinstone_delivery_qty;
                }
                $q->transfer_qty = null;
                $q->reject_qty = null;
                $q->remarks = null;
                return $flag == true ? $q : null;
            })->filter()->values()->toArray();
        }
        // dd($data);
        return response()->json($data);
    }

    public function garments_po_list(Request $request)
    {
        // dd($request->all());
        $purchase_orders = [];
        $po_no        = isset($request->po_no) ? $request->po_no : null;
        $stl_no       = isset($request->stl_no) ? $request->stl_no : null;
        $order_code   = isset($request->order_code) ? $request->order_code : null;
        $clr_name     = isset($request->clr_name) ? $request->clr_name : null;
        $unit_id   = isset($request->unit_id) ? $request->unit_id : null;
        $type   = isset($request->type) ? $request->type : null;
        $os_unit_id   = isset($request->os_unit_id) ? $request->os_unit_id : null;
        $hasSearch = $po_no || $stl_no || $order_code || $clr_name || $os_unit_id;
        if($hasSearch){
            if($os_unit_id){
                $purchase_orders = DB::table('mbm_os.os_order_color as oc')
                ->join('mbm_os.os_orders as o', 'o.id', '=', 'oc.os_order_id')
                ->join('mr_material_color as mmc', 'mmc.clr_id', '=', 'oc.clr_id')
                ->join('mr_buyer as b','b.b_id','o.buyer_id')
                ->where('o.os_unit_id',$os_unit_id)
                ->where('o.category', '1')
                ->whereNotNull('oc.po_no')
                ->when($order_code,function($q) use ($order_code){
                    $q->where('o.os_order_code','like',"%{$order_code}%");
                })
                ->when($stl_no,function($q) use ($stl_no){
                    $q->where('o.style','like',"%{$stl_no}%");
                })
                ->when($clr_name,function($q) use ($clr_name){
                    $q->where(function($c) use ($clr_name){
                        $c->where('mmc.clr_name','like',"%{$clr_name}%")
                        ->orWhere('mmc.clr_code','like',"%{$clr_name}%")
                        ->orWhere('mmc.clr_addt_name','like',"%{$clr_name}%");
                    });
                })
                ->when($po_no,function($q) use ($po_no){
                    $q->where('oc.po_no','like',"%{$po_no}%");
                })
                ->select(
                    'o.type as os_type',
                    'oc.os_order_id',
                    'oc.po_id',
                    'oc.po_no',
                    'oc.clr_qty as po_qty',
                    'o.os_order_code as order_code',
                    'o.style as stl_no',
                    'o.buyer_id',
                    'b.b_shortname as b_name',
                    'o.odd as po_ex_fty',
                    'o.id as order_id',
                    'oc.sewing_qty',                    
                    'oc.clr_id',
                    'mmc.clr_code',
                    'mmc.clr_addt_name',
                    DB::raw('null as stl_id'),
                    DB::raw("'16' as hr_unit_id"),
                    DB::raw("(CASE WHEN mmc.clr_addt_name IS NOT NULL THEN CONCAT(mmc.clr_name,' (',mmc.clr_addt_name,')') ELSE mmc.clr_name END) as clr_name"),                    
                    DB::raw('NULL as transfer_qty'),
                    DB::raw('NULL as remarks'),
                    DB::raw("CONCAT_WS('_',oc.os_order_id,oc.clr_id,oc.po_id) as grp_key")
                )
                ->get();

                $group_keys = $purchase_orders->pluck('grp_key')->unique()->filter()->toArray();
                if($unit_id && $type != 'os')
                {
                    //gsl to ceil
                    $challanRcvData = DB::table('mbm_production.pr_challan_child_general as g')
                    ->join('mbm_production.pr_challan_master as m','g.pr_challan_master_id','m.id')
                    ->select(
                        'g.order_id',
                        'g.clr_id',
                        'g.po_id',
                        DB::raw('SUM(g.shift_qty) as shift_qty'),
                        DB::raw("CONCAT_WS('_',g.order_id,g.clr_id,g.po_id) as grp_key")                        
                    )
                    ->where([['m.rm_garment',2],['g.shift_qty','>',0],['m.challan_type',3]])
                    ->whereNull('m.unit_id')
                    ->where('m.os_unit_id',$os_unit_id)
                    ->whereIn(DB::raw("CONCAT_WS('_',g.order_id,g.clr_id,g.po_id)"), $group_keys)
                    ->groupBy('g.order_id', 'g.clr_id', 'g.po_id')
                    ->get()
                    ->keyBy('grp_key');

                    //ceil to gsl
                    $challanSendData = DB::table('mbm_production.pr_challan_child_general as g')
                    ->join('mbm_production.pr_challan_master as m','g.pr_challan_master_id','m.id')
                    ->select(
                        'g.order_id',
                        'g.clr_id',
                        'g.po_id',
                        DB::raw('SUM(g.shift_qty) as shift_qty'),
                        DB::raw("CONCAT_WS('_',g.order_id,g.clr_id,g.po_id) as grp_key")                        
                    )
                    ->where([['m.rm_garment',2],['g.shift_qty','>',0],['m.challan_type',3]])
                    ->where('m.unit_id',$unit_id)
                    ->where('m.os_unit_id',$os_unit_id)
                    ->whereIn(DB::raw("CONCAT_WS('_',g.order_id,g.clr_id,g.po_id)"), $group_keys)
                    ->groupBy('g.order_id', 'g.clr_id', 'g.po_id')
                    ->get()
                    ->keyBy('grp_key');

                $purchase_orders = $purchase_orders->map(function ($item) use ($challanRcvData, $challanSendData) {
                    $item->sewing_qty = isset($challanRcvData[$item->grp_key]) ? $challanRcvData[$item->grp_key]->shift_qty : 0;
                    $item->challan_qty = isset($challanSendData[$item->grp_key]) ? $challanSendData[$item->grp_key]->shift_qty : 0;
                    $item->balance = $item->challan_qty > $item->sewing_qty ? 0 : $item->sewing_qty - $item->challan_qty;
                    return $item;
                });
                }else{
                    $challanData = DB::table('mbm_production.pr_challan_child_general as g')
                    ->join('mbm_production.pr_challan_master as m','g.pr_challan_master_id','m.id')
                    ->select(
                        'g.order_id',
                        'g.clr_id',
                        'g.po_id',
                        DB::raw('SUM(g.shift_qty) as shift_qty'),
                        DB::raw("CONCAT_WS('_',g.order_id,g.clr_id,g.po_id) as grp_key")                        
                    )
                    ->where([['m.rm_garment',2],['g.shift_qty','>',0],['m.challan_type',3]])
                    ->when($type == 'os',fn($q) => $q->whereNull('m.unit_id'))
                    ->when($os_unit_id,fn($q) => $q->where('m.os_unit_id',$os_unit_id))
                    ->whereIn(DB::raw("CONCAT_WS('_',g.order_id,g.clr_id,g.po_id)"), $group_keys)
                    ->groupBy('g.order_id', 'g.clr_id', 'g.po_id')
                    ->get()
                    ->keyBy('grp_key');
                
                    $purchase_orders = $purchase_orders->map(function ($item) use ($challanData, $unit_id) {
                        $item->challan_qty = isset($challanData[$item->grp_key]) ? min($challanData[$item->grp_key]->shift_qty, $item->sewing_qty) : 0;
                        $item->balance = $item->challan_qty > $item->sewing_qty ? $item->sewing_qty : $item->sewing_qty - $item->challan_qty;
                        return $item;
                    });
                }                
            }else{
                $purchase_orders = DB::table('mr_purchase_order as po')
                ->join('mr_material_color as mmc', 'po.clr_id', '=', 'mmc.clr_id')
                ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
                ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
                ->join('mr_country as c','po.po_delivery_country','c.cnt_id')
                ->where('o.unit_id',$unit_id)
                ->when($order_code,function($q) use ($order_code){
                    $q->where('o.order_code','like',"%{$order_code}%");
                })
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
                })
                ->select('po.po_id','po.po_no','po.po_qty','o.order_code','s.stl_no','b.b_id as buyer_id','b.b_name','po.po_ex_fty','o.order_id','s.stl_id','po.clr_id','po.po_delivery_country as cnt_id','c.cnt_name','o.unit_id as hr_unit_id',DB::raw("(CASE WHEN mmc.clr_addt_name IS NOT NULL THEN CONCAT(mmc.clr_name,' (',mmc.clr_addt_name,')') ELSE mmc.clr_name END) as clr_name"),'mmc.clr_code','mmc.clr_addt_name',DB::raw('NULL as transfer_qty'),DB::raw('NULL as remarks'))
                ->get();
            }
        }

        return response()->json($purchase_orders);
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

    public function accessories_data(Request $request)
    {
        $challan_no   = $request->challan_no ?? null;
        $package   = $request->package ?? null;
        // $gate_in_code = $request->gate_in_code ?? null;
        // $sup_name     = $request->sup_name ?? null;
        $buyer     = $request->buyer ?? null;
        $item     = $request->item ?? null;
        $clr_name     = $request->clr_name ?? null;
        // $size         = $request->size ?? null;
        // $cnt_name     = $request->cnt_name ?? null;
        // $size_length  = $request->size_length ?? null;
        // $tape_color   = $request->tape_color ?? null;
        // $shade        = $request->shade ?? null;
        // $tex          = $request->tex ?? null;
        // $brand        = $request->brand ?? null;
        $stl_no      = $request->stl_no ?? null;
        $order_code     = $request->order_code ?? null;
        // $po_no        = $request->po_no ?? null;
        try {
            $accessories = DB::table("mbm_store_inventory.st_accessories_details as a")
            ->join('mbm_store_inventory.gate_in as g','a.gate_in_id','g.id')
            ->join('mbm_store_inventory.gate_in_details as gid','a.gate_in_details_id','gid.id')
            ->leftJoin('mr_buyer as byr','g.mr_buyer_b_id','byr.b_id')
            ->leftJoin('mr_supplier as sup','g.mr_supplier_id','sup.sup_id')
            ->leftJoin('mr_order_entry as o','a.order_id','o.order_id')
            ->leftJoin('mr_style as st','o.mr_style_stl_id','st.stl_id')
            ->leftJoin('mr_purchase_order as po','a.po_id','po.po_id')
            ->leftJoin('mr_country as c','a.cnt_id','c.cnt_id')
            ->leftJoin('mr_material_color as cl','a.clr_id','cl.clr_id')
            ->leftJoin('mr_article as art','a.art_id','art.id')
            ->leftJoin('mr_product_size as sz','a.size_id','sz.id')
            ->leftJoin('mr_tape_color as tp','a.tape_id','tp.id')
            ->leftJoin('mr_supplier_shades as sd','a.shade_id','sd.id')
            ->leftJoin('mr_tex_count as tx','a.tex_id','tx.id')
            ->leftJoin('mr_thread_brand as br','a.brand','br.id')
            ->leftJoin('mr_cat_item as item','a.mr_cat_item_id','item.id')
            ->join('mbm_store_inventory.st_inventory as si',function($join){
                $join->on('a.barcode','=','si.acc_code')->on('a.gate_in_id','=','si.gate_in_id');
            })
            ->selectRaw("a.id as st_acc_details_id,a.gate_in_id, a.gate_in_details_id,  a.cm_pi_details_id, a.type, a.clr_id, si.uom_id, a.qty, a.size, 
                si.remaining_qty as stock_qty, a.mr_cat_item_id, a.art_id, a.order_id, a.tape_id, a.shade_id, a.tex_id, a.barcode, a.cm_pi_size_details_id, 
                a.cm_pi_zipper_details_id, a.st_acc_inspection_id, a.st_acc_inspection_sum_id, a.size_length, a.brand as thread_brand_id, a.depends_on, a.garments_qty,
                a.import_child_pi_id, a.import_child_details_id, a.consumption, a.stl_id, a.po_id, a.size_id, a.unit_id, a.receiver_unit_id, a.gi_order_id,
                a.bin_id, a.cnt_id,

                CONCAT_WS('_',si.order_id,si.unit_id,IFNULL(si.item_id,0),IFNULL(si.po_id,0),IFNULL(si.cnt_id,0),IFNULL(si.clr_id,0),
                    IFNULL(si.size_id,0),IFNULL(si.tape_id,0),IFNULL(si.size_length,0),IFNULL(si.shade_id,0),IFNULL(si.tex_id,0),
                    IFNULL(si.thread_brand,0), IFNULL(si.bom_id,0),IFNULL(si.art_id,0)) as group_key,
                
                byr.b_id,sup.sup_id,byr.b_name,sup.sup_name,
                si.id as st_inv_id,g.challan_no,g.gate_in_code,gid.mr_order_bom_costing_booking_id as bom_id,st.stl_no,o.order_code,po.po_no,c.cnt_name,
                (CASE WHEN cl.clr_addt_name IS NOT NULL THEN CONCAT(cl.clr_name,' (',cl.clr_addt_name,')') ELSE cl.clr_name END) as clr_name,art.art_name,
                sz.mr_product_pallete_name as size_no,tp.tape_color,sd.shade_name,CONCAT(tx.tex_name,' (',tx.length,'M) ', tx.tex_type) as tex_name,
                br.name as brand_name,item.item_name,null as transfer_qty,null as os_order_id,null as os_order_code,null as style,null as remarks,null as ctn_qty")
            ->whereNotNull('a.barcode')
            ->where('si.unit_id',$request->unit_id)
            ->when($challan_no,fn($q) => $q->where('g.challan_no','LIKE',"%{$challan_no}%"))
            ->when($package,fn($q) => $q->where('g.package','LIKE',"%{$package}%"))
            ->when($item,fn($q) => $q->where('a.mr_cat_item_id',$item))
            ->when($buyer,fn($q) => $q->where('g.mr_buyer_b_id',$buyer))
            ->when($order_code,fn($q) => $q->where('o.order_code','LIKE',"%{$order_code}%"))
            ->when($stl_no,fn($q) => $q->where('st.stl_no','LIKE',"%{$stl_no}%"))
            ->when($clr_name,fn($q) => $q->where('cl.clr_name','LIKE',"%{$clr_name}%")->orWhere('cl.clr_addt_name','LIKE',"%{$clr_name}%"))
            ->where("si.remaining_qty",">",0)
            ->where("si.lock_status",'<>',1)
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
            return response()->json(compact('accessories','columns'));
        } catch (\Exception $th) {
            return response()->json($th->getMessage());
        }
        

    }

    public function purchaseGoods(Request $request)
    {
        $challan_no   = $request->challan_no ?? null;
        try {
            if (!$request->has('challan_no') || empty($request->challan_no)) {
                throw new UserDisplayableException("Challan no required");
            }

            $uoms = collect(uom_by_id())->values();
           
            $data = DB::table("pms.goods_received_notes as g")
                        ->select(
                            "s.id as stock_id",
                            "g.challan",
                            "p.item_name as item_name",
                            "p.id as mr_cat_item_id",
                            "p.ref_item",
                            "s.remaining_qty",
                            "o.order_code",
                            "o.order_id",
                            "o.order_qty as garments_qty",
                            "o.mr_buyer_b_id as b_id",
                            "b.b_name",
                            "st.stl_no",
                            "st.stl_id",
                            "ss.shade_name",
                            "ss.id as shade_id",
                            "tb.name as brand_name",
                            "tb.id as thread_brand_id",
                            "t.tex_name", 
                            "t.id as tex_id",
                            "t.length as tex_length",
                            "tp.tape_color",
                            "tp.id as tape_id",
                            "ri.size",
                            "ri.uom",
                            "bm.consumption"
                        )
                        ->join("pms.goods_received_items as i", "i.goods_received_note_id", "g.id")
                        ->join("pms.goods_received_items_stock_in as s", "s.goods_received_item_id", "i.id")
                        ->join("mr_cat_item as p", "p.id", "i.product_id")
                        ->join("pms.purchase_orders as po", "po.id", "g.purchase_order_id")
                        ->join("pms.quotations as q", "q.id", "po.quotation_id")
                        ->join("pms.request_proposal_requisitions as rpr", "rpr.request_proposal_id", "q.request_proposal_id")
                        ->join("pms.requisitions as r", "r.id", "rpr.requisition_id")
                        ->join("pms.requisition_items as ri", function($q) {
                            $q->on("ri.requisition_id", "=", "r.id")
                            ->on("ri.product_id", "=", "i.product_id");
                        })
                        ->join("mr_order_bom_costing_booking as bm", "bm.id", "ri.bom_id")
                        ->join("mr_order_entry as o", "o.order_id", "ri.order_id")
                        ->join("mr_buyer as b", "b.b_id", "o.mr_buyer_b_id")
                        ->join("mr_style as st", "st.stl_id", "o.mr_style_stl_id")
                        ->leftJoin("mr_supplier_shades as ss", "ss.id", "ri.shade_id")
                        ->leftJoin("mr_thread_brand as tb", "tb.id", "ri.brand_id")
                        ->leftJoin("mr_tex_count as t", "t.id", "ri.tex_id")
                        ->leftJoin("mr_tape_color as tp", "tp.id", "ri.tape_color_id")
                        ->where('g.challan', $request->challan_no)
                        ->where('i.is_material', true)
                        ->where('i.quality_ensure', 'approved')
                        ->get()->map(function($item) use ($uoms) {
                            $item->transfer_qty = 0;
                            $item->ctn_qty = 0;
                            $item->remarks = '';
                            $item->stock_qty = $item->remaining_qty;
                            $item->purchase_stock_id = $item->stock_id;

                            $uom = collect($uoms)->filter(function ($uom) use ($item) {
                                return Str::lower($uom->measurement_name) == Str::lower($item->uom);
                            })->first();

                            $item->uom_id = !empty($uom) ? $uom->id : null;

                            // dd($uom);

                            $desc = [];

                            if (!empty($item->shade_name)) {
                                $desc[] = "<b>Shade:</b> {$item->shade_name}";
                            }

                            if (!empty($item->brand_name)) {
                                $desc[] = "<b>Brand:</b> {$item->brand_name}";
                            }

                            if (!empty($item->tex_name)) {
                                $desc[] = "<b>Tex:</b> {$item->tex_name}";
                            }

                            if (!empty($item->tex_length)) {
                                $desc[] = "<b>Tex Len:</b> {$item->tex_length}";
                            }

                            if (!empty($item->tape_color)) {
                                $desc[] = "<b>Tape:</b> {$item->tape_color}";
                            }

                            if (!empty($item->size)) {
                                $desc[] = "<b>Size:</b> {$item->size}";
                            }

                            $item->description = implode('<br />', $desc);

                            return $item;
                        });
            
            return response()->json(compact('data'));
        } catch (\Exception $th) {
            return response()->json($th->getMessage());
        }
        

    }

    public function order_information(int $order_id)
    {
        
        try {
            $order = DB::table('mr_order_entry as o')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
            ->where("o.order_id",$order_id)
            ->selectRaw("o.order_id,o.order_code,s.stl_id,s.stl_no,b.b_id,b.b_name")
            ->first();

            $order_item_suppliers = DB::table('mbm_store_inventory.st_inventory')
            ->where([["order_id",$order_id],['inspection_type','Accessories']])
            ->groupBy(['sup_id','item_id'])
            ->get();

            $data['item_ids']     = $order_item_suppliers->pluck('item_id')->unique()->filter()->toArray();
            $supplier_ids = $order_item_suppliers->pluck('sup_id')->unique()->filter()->toArray();

            $data['articles'] = DB::table('mr_article')->whereIn('mr_supplier_sup_id',$supplier_ids)->select('id','art_name as name')->get();
            $data['bins']     = DB::table('mbm_store_inventory.st_bin as b')
            ->join('mbm_store_inventory.st_warehouse as w','b.warehouse_id','w.id')
            ->selectRaw("b.id,CONCAT(b.name,' (',w.name,')') as name")
            ->get();

            $data['shades']      = DB::table('mr_supplier_shades')->whereIn('supplier_id',$supplier_ids)->selectRaw('id,shade_name as name')->get();
            $data['texes']       = DB::table('mr_tex_count')->whereIn('supplier_id',$supplier_ids)->selectRaw("id,CONCAT(tex_name,' (',length,'M)', tex_type) as name")->get();
            $data['brands']      = DB::table('mr_thread_brand')->select('id','name')->get();
            $data['tape_colors'] = DB::table("mr_tape_color")->whereIn('supplier_id',$supplier_ids)->selectRaw('id,tape_color as name')->get();

            $po             = DB::table('mr_purchase_order')->where('mr_order_entry_order_id',$order_id)->selectRaw('po_id,po_no,clr_id,mr_order_entry_order_id as order_id')->get();
            $poColors       = $po->pluck('clr_id')->toArray();
            $styleColors    = DB::table('mr_style_color')->where('stl_id',$order->stl_id)->pluck('clr_id')->toArray();
            $color_ids      = array_unique(array_merge($poColors,$styleColors));
            $data['colors']         = DB::table('mr_material_color')->whereIn('clr_id',$color_ids)->selectRaw("clr_id as id,(CASE WHEN clr_addt_name IS NOT NULL THEN CONCAT(clr_name,' (',clr_addt_name,')') ELSE clr_name END) as name")->get()->toArray();
            $data['order_po']       = $po->toArray();
            $poSizeIds      = DB::table("mr_po_size_qty")->whereIn('po_id',$po->pluck('po_id')->toArray())->pluck('mr_product_size_id')->toArray();
            $styleSizeids   = DB::table('mr_stl_size_group as ssg')
            ->join('mr_product_size as ps','ssg.mr_product_size_group_id','ps.mr_product_size_group_id')
            ->where('ssg.mr_style_stl_id',$order->stl_id)
            ->pluck('ps.id')->toArray();
            $size_ids       = array_unique(array_merge($poSizeIds,$styleSizeids));
            $data['sizes']          = DB::table('mr_product_size')->whereIn('id',$size_ids)->selectRaw("id,mr_product_pallete_name as name")->get();
            $data['countries'] = DB::table('mr_country')->select('cnt_id as id','cnt_name as name')->get();
            $data['all_colors'] = collect(unique_material_color_by_id())->filter(function ($q) {
                return !empty($q->clr_name);
            })->unique('clr_name')->map(function($q){
                return ['id'=>$q->clr_id,'name'=>$q->clr_combine_name];
            })->values()->toArray();
            $data['status'] = 'success';
        } catch (Exception $th) {
            $data['status'] = 'error';
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function buyer_order_list(int $b_id,Request $request)
    {
        if($request->order_type == 'stock')
        {
             $orders = DB::table('mbm_store_inventory.st_stocks as ss')
            ->join('mr_order_entry as o','ss.order_id','o.order_id')
             ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->where('ss.unit_id',$request->unit_id)
            ->where('o.mr_buyer_b_id',$b_id)
            ->where('o.order_code','LIKE',"%".$request->order_no."%")
            ->selectRaw("o.order_id,o.order_codem,s.stl_id,s.stl_no")
            ->groupBy('o.order_id')
            ->get()
            ->keyBy('order_id')
            ->toArray();
        }else{
            $orders = DB::table('mr_order_entry as o')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->where('o.mr_buyer_b_id',$b_id)
            ->where('o.order_code','LIKE',"%".$request->order_no."%")
            ->selectRaw("o.order_id,o.order_code,s.stl_id,s.stl_no")
            ->get()
            ->keyBy('order_id')
            ->toArray();
        }
       

        return response()->json($orders);
    }

    public function buyer_po_list(Request $request)
    {
        $po_list = DB::table('mr_purchase_order as po')
        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        ->join('mr_material_color as clr','po.clr_id','clr.clr_id')
        ->join('mr_country as cnt','po.po_delivery_country','cnt.cnt_id')
        ->when(isset($request->b_id) && !empty($request->b_id),fn($q) => $q->where('o.mr_buyer_b_id',$request->b_id))
        ->where('po.po_no','LIKE',"%".$request->po_no."%")
        ->where('po.po_ex_fty','>=',date('Y-m-d', strtotime('-3 month')))
        ->selectRaw("po.po_id,po.po_no,CASE WHEN o.mr_buyer_b_id = 68 THEN po.po_no ELSE CONCAT(po.po_no,' | ',cnt.cnt_name,' | ',clr.clr_name) END as po_text,o.order_id as order_id,o.order_code,o.mr_buyer_b_id as buyer_id")
        ->get();
        return response()->json($po_list);
    }

    public function challan_list(Request $request)
    {
        $challan = DB::table("mbm_production.pr_challan_master")
        ->where('unit_id',$request->unit_id)
        ->where('os_unit_id',$request->os_unit_id)
        ->where('material_type',$request->material_type)
        ->where('challan_no','LIKE',"%".$request->challan_no."%")
        ->select('id','challan_no')
        ->get();
        return response()->json($challan);
    }

    public function challan_information(int $id,Request $request)
    {
        if($request->material_type == 2)
        {
            $accessories = PrChallanAccessories::where('pr_challan_master_id',$id)->get();
            $visibilityConditions = [
                'art_name'       => $accessories->whereNotNull('art_name')->count() > 0,
                'po_no'         => $accessories->whereNotNull('po_no')->count() > 0,
                'cnt_name'      => $accessories->whereNotNull('cnt_name')->count() > 0,
                'clr_name'      => $accessories->whereNotNull('clr_name')->count() > 0,
                'size_no'       => $accessories->whereNotNull('size_no')->count() > 0,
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

            $accessories = $accessories->map(function($q){
                $q->sent_qty = $q->transfer_qty;
                $q->transfer_qty = '';
                return $q;
            })->toArray();

            return response()->json(compact('accessories','columns'));
        }else{
            $rolls = DB::table('mbm_production.pr_challan_child_general')
            ->where('pr_challan_master_id',$id)->get()->map(function($q){
                $q->title = "Challan No.: ".$q->challan_no." | Roll No.: ".$q->roll_no." | Order No.: ".$q->order_code." | Style: ".$q->stl_no." | Article: ".$q->art_name;
                $q->sent_qty = $q->transfer_qty;
                $q->transfer_qty = '';
                return $q;
            });
            return response()->json(compact('rolls'));

        }
    }

    public function challan_pdf_download($id){
       // dd($id);
       try {
           $data['challan_id'] = $id;
           $units = Unit::where([['hr_unit_status', 1],['hr_unit_id','<>',5]])->orderBy('hr_unit_name','DESC')->get()->keyBy('hr_unit_id')->toArray();
           $os_units = DB::table('mbm_os.os_units')->orderBy('unit_name', 'asc')->get()->keyBy('id')->toArray();
           $buyers = buyer_4_select();
           $countries = country_4_select();
           $ship_modes = shipping_mode_4_select();
           $uoms = uom_4_select();


           $data['master_data'] = DB::table('mbm_production.pr_challan_master as p')
           ->leftJoin('hr_unit as h','p.to_unit_id','h.hr_unit_id')
           ->leftJoin('users as u','p.created_by','u.id')
           ->leftJoin('hr_as_basic_info as b','u.associate_id','b.associate_id')
           ->where('p.id', $id)
           ->select(
               'p.*',
               'h.hr_unit_name as destination_unit',
               'h.hr_unit_address as destination_address',
               'h.hr_unit_telephone as destination_telephone',
               'b.as_name as send_by',
               'u.associate_id'
           )
           ->first();
           // dd($data['master_data']);
           $data['master_data']->hr_unit_short_name = $units[$data['master_data']->unit_id]['label'] ?? null;
           $data['master_data']->factory_information = $units[$data['master_data']->unit_id] ?? null;
           $data['master_data']->os_unit_info = $os_units[$data['master_data']->os_unit_id] ?? null;
           // dd($data['master_data']->factory_information);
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
                   $q->shift_uom_name = $uoms[$q->shift_uom_id]->label ?? null;
                   $q->carton_uom_name = $uoms[$q->uom_id]->label ?? null;
                   $q->cnt_name = $countries[$q->po_delivery_country]->label ?? null;
                   return $q;
               });
           }

           $data['child_general_data'] = DB::table('mbm_production.pr_challan_child_general as a')
               ->leftJoin('mr_cat_item as b', 'a.mr_cat_item_id', 'b.id')
               ->leftJoin('mr_purchase_order as po', 'a.po_id', 'po.po_id')
               ->leftJoin('mr_country as c', 'po.po_delivery_country', 'c.cnt_id')
               ->leftJoin('mr_order_entry as o', 'a.order_id', 'o.order_id')
               ->leftJoin('mr_buyer as byr', 'o.mr_buyer_b_id', 'byr.b_id')
               ->leftJoin('mr_buyer as br', 'a.buyer_id', 'br.b_id')
               ->leftJoin('mr_brand as bd', 'a.brand_id', 'bd.br_id')
               ->where('a.pr_challan_master_id', $id)
               ->select('a.*', DB::raw("COALESCE(a.item, b.item_name) as item_name"), 'byr.b_name','byr.b_shortname','c.cnt_name','o.unit_id','br.b_name as buyer','br.b_shortname as buyer_shortname', 'bd.br_name')
               ->get();

           $data['shrinkage_group'] = $data['master_data']->challan_type == 3 && $data['master_data']->rm_garment == 1 && $data['master_data']->material_type == 1 && $data['master_data']->to_unit_id == 16 ? collect($data['child_general_data'])->groupBy('shrinkage_group')->map(function($q,$sg){
               if($sg)
               {
                   return [
                       'sg' => $sg,
                       'roll' => count($q),
                       'qty' => number_format($q->sum('inv_yds'),2,'.','')
                   ];
               }
               return null;
           })->filter()->values()->toArray() : [];

           $data['stl_no'] = '';

            $data['pi_no']  = '';
           if($data['master_data']->challan_type == 3 && $data['master_data']->rm_garment == 1 && $data['master_data']->material_type == 1 && $data['master_data']->to_unit_id != 16 && empty($data['master_data']->os_unit_id))
           {
               $gateIn = DB::table('mbm_store_inventory.gate_in as gi')->where('gi.id',$data['master_data']->gi_id)->first();
               if($gateIn)
               {
                   if($gateIn->direct_status == 1)
                   {
                       $pi_data = DB::table('mbm_store_inventory.direct_gate_in_child as dgc')
                       ->join('cm_pi_master as pi','dgc.pi_id','pi.id')
                       ->join('cm_pi_details as pid','pi.id','pid.pi_id')
                       ->join('mr_order_entry as o','pid.order_id','o.order_id')
                       ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                       ->where('dgc.gate_in_id',$gateIn->id)
                       ->select('s.stl_no','o.order_code','pi.pi_no')
                       ->get();


                   }else{
                       $pi_data = DB::table('mbmcomm.import_child as ic')
                       ->join('cm_pi_master as pi','ic.cm_pi_master_id','pi.id')
                       ->join('cm_pi_details as pid','pi.id','pid.pi_id')
                       ->join('mr_order_entry as o','pid.order_id','o.order_id')
                       ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                       ->where('ic.import_id',$gateIn->import_master_id)
                       ->select('s.stl_no','o.order_code','pi.pi_no')
                       ->get();
                   }
               }

               $roll_style = collect($data['child_general_data'])->pluck('stl_no')->unique()->filter();
               if($roll_style->count() == 0)
               {
                   $data['stl_no'] = count($pi_data) > 0 ? implode(', ',collect($pi_data)->pluck('stl_no')->unique()->filter()->all()) : '';
               }else{
                   $data['stl_no'] = implode(', ',$roll_style->all());
               }
               $data['pi_no']  = count($pi_data) > 0 ? implode(', ',collect($pi_data)->pluck('pi_no')->unique()->filter()->all()) : '';
           }
           collect($data['child_general_data'])->map(function ($q, $k) use ($uoms) {
               $q->shift_uom_name = $uoms[$q->shift_uom_id]->label ?? null;
               $q->carton_uom_name = $uoms[$q->uom_id]->lavel ?? null;


               return $q;
           });
           $data['accessories'] = [];
           if($data['master_data']->challan_type == 3 && $data['master_data']->rm_garment == 1 && $data['master_data']->material_type == 2)
           {
 
               $data['accessories'] = PrChallanAccessories::where('pr_challan_master_id',$id)
               ->leftJoin('uom as u', 'pr_challan_accessories.uom_id', 'u.id')
               ->get()->toArray();
           }
            $data['wash_colors'] = [];
           if($data['master_data']->challan_type == 2)
           {
               $data['wash_colors'] = DB::table('mbm_production.pr_challan_wash_colors as wc')
               ->join('mr_order_entry as o','wc.order_id','o.order_id')
               ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
               ->join('mr_brand as mbr', 'o.mr_brand_br_id', 'mbr.br_id')
               ->where('wc.pr_challan_master_id',$id)
               ->selectRaw("wc.*,b.b_name, mbr.br_id, mbr.br_name")
               ->get()
               ->toArray();
           }
           $data['value'] = $data;
           $data['type'] = 'success';

            // dd($data);

           $pdf = Pdf::loadView('production.challan.download-pdf', compact('data'))
               ->setPaper('A4', 'portrait');

           return $pdf->download('challan-'.$data['master_data']->challan_no.'.pdf');
           // return response()->json($data);
       } catch (\Exception $e) {
           // dd($e->getMessage());
           $data['value'] = [];
           $data['type'] = 'error';
           $data['message'] = $e->getMessage();


           return response()->json($data, 400);
       }
   }
}
