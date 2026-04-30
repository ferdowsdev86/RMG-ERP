<?php
namespace App\Http\Controllers\ProductionTracking;

use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Production\DailyProduction;
use App\Models\ProductionTracking\BundleCutMaster;
use App\Models\ProductionTracking\BundlePart;
use App\Models\ProductionTracking\CutPlanMarker;
use App\Models\ProductionTracking\CutPlanMarkerStatement;
use App\Models\ProductionTracking\CutPlanMarkerStatementSize;
use App\Models\ProductionTracking\CutPlanMaster;
use App\Models\ProductionTracking\CutPlanPoSize;
use App\Models\ProductionTracking\CutPlanSize;
use App\Models\ProductionTracking\Laysheet;
use App\Models\ProductionTracking\LaysheetRoll;
use App\Models\ProductionTracking\Sewing\DailyProductionSize;
use App\Models\ProductionTracking\TempLaysheetRolls;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\StIssueRoll;
use App\User;
use Error;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaysheetController extends Controller
{
    protected $code = null;
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 5000);
    }

    public function index()
    {
        $data['can_approve']= auth()->user()->can('Laysheet Approve') || auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Developer') || auth()->user()->hasRole('Data Entry');
        $data['buyers'] = DB::table('mr_buyer')->select('b_id','b_shortname')->get()->keyBy('b_id');
        $data['cutting_tables'] = DB::table('mbm_production.cut_plan_tables')->select('id','unit_id','type','width')->get()->keyBy('id');
        $data["unitList"] = DB::table("hr_unit")
            ->select("hr_unit_id", "hr_unit_short_name")
            ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
            ->whereIn('hr_unit_id', [1, 2, 3,16])
            ->get();
        $unitIds = array_column($data["unitList"]->toArray(), 'hr_unit_id');

        $data['unit_id'] = '';
        if (in_array(1, $unitIds)) {
            $data['unit_id'] = '1';
        } elseif (in_array(2, $unitIds)) {
            $data['unit_id'] = '2';
        } elseif (in_array(3, $unitIds)) {
            $data['unit_id'] = '3';
        } elseif (in_array(8, $unitIds)) {
            $data['unit_id'] = '8';
        }
        $data['current_date'] = date('Y-m-d');
        return view('production.laysheet.index',compact('data'));
    }

    public function laysheet_rollback(int $id,int $type)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            
            $laysheet = Laysheet::where('id', $id)
                        ->lockForUpdate()
                        ->first();
            $is_approved = $laysheet->status == 2 ? true : false;
            $laysheet->status = $type == 1 ? 1 : 0;
            $history = $laysheet->history ?? [];
            $history[] = (Object)[
                'status' => $type == 1 ? '1' : '0',
                'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
                'message' => $type == 1 ? 'Back to pending stage':'Back to draft stage',
                'remarks' => '',
                'notified' => '',
                'date' => date('d-M-Y h:i:s A')
            ];
            $laysheet->history = $history;
            $laysheet->laysheet_back_status = 1;

            if($laysheet->save())
            {
                if($type != 1)
                {
                    $rolls = LaysheetRoll::where('ls_id',$id)->selectRaw("roll_no,qty,remaining_qty")->lockForUpdate()->get();
                    $uniqueRolls = $rolls->pluck('roll_no')->unique()->filter()->values()->toArray();
                     $laysheetRoll = collect(LaysheetRoll::whereIn('roll_no',$uniqueRolls)->orderBy('id','asc')->get())->groupBy('roll_no')->map(function($q){
                        return $q->last()->remaining_qty;
                    })->toArray();

                    $st_inv_roll = StInventory::whereIn('roll',$uniqueRolls)->selectRaw('id,roll,qty,laysheet_status,laysheet_remaining_qty')->lockForUpdate()->get();
                    foreach ($st_inv_roll as $inv) {
                        $remaining = $laysheetRoll[$inv->roll] ?? 0;
                        $inv->update([
                            'laysheet_status'        => 1,
                            'laysheet_remaining_qty' => $remaining > 0 ? $remaining : 0,
                        ]);
                    }
                }
                $bundle_cut_size_shade = [];
                $bundle_cut_size = [];
                if($is_approved)
                {
                    if(DB::table('mbm_production.bundle_statement')->where("cpms_id",$laysheet->cpms_id)->count() > 0)
                    {
                        DB::rollBack();
                        $data['message'] = 'Sewing production হয়ে গেছে, তাই এই লেইশিট রোলব্যাক করা যাবে না';
                        return response()->json($data);
                    }
                    $bundle_cut_size = DB::table('mbm_production.bundle_cut_size as bcs')
                    ->join('mbm_production.bundle_cut_master as bcm','bcs.bcm_id','bcm.id')
                    ->where('bcm.st_marker_id',$laysheet->cpms_id)
                    ->selectRaw("SUM(bcs.bundle_qty) as cut_qty,bcs.po_id")
                    ->whereNotNull('bcs.po_id')
                    ->groupBy('bcs.po_id')
                    ->get();

                    if(!$bundle_cut_size->isEmpty())
                    {
                        $po_ids = $bundle_cut_size->pluck('po_id')->unique()->filter()->toArray();
                        // if(DailyProduction::where([
                        //             'prod_unit_id' => $laysheet->unit_id, 
                        //             'mr_operation_type_id' => 2 ,
                        //             'prod_date' => $laysheet->laysheet_date,
                        //             'status' => 'In'])
                        //             ->whereIn('po_id',$po_ids)
                        //             ->count() > 0)
                        //     {
                        //         DB::rollBack();
                        //         $data['message'] = 'Sewing production হয়ে গেছে, তাই এই লেইশিট রোলব্যাক করা যাবে না';
                        //         return response()->json($data);
                        //     }
                        foreach ($bundle_cut_size as $key => $value) {
                            $production = DailyProduction::where([
                                'po_id'=>$value->po_id,
                                'prod_unit_id' => $laysheet->unit_id,
                                 'mr_operation_type_id' => 1 ,
                                 'prod_date' => $laysheet->laysheet_date])
                                 ->lockForUpdate()
                                 ->first();
                            if($production)
                            {
                                if($production->prod_qty >= $value->cut_qty)
                                {
                                    $cutting_history = $production->cutting_history ? json_decode($production->cutting_history) : [];
                                    $cutting_history[] = [
                                        'laysheet_code' => 'LS-'.$id,
                                        'po_id' => $value->po_id,
                                        'cut_qty' => $value->cut_qty,
                                        'prev_qty' => $production->prod_qty,
                                        'new_qty' => max(0,$production->prod_qty -  $value->cut_qty),
                                        'laysheet_date' => date('d-M-Y',strtotime($laysheet->laysheet_date)),
                                        'status' => 'Deleted',
                                        'author' => auth()->user()->name,
                                        'datetime' => date('d-M-Y h:i:s A')
                                    ];
                                    $production->prod_qty = max(0,$production->prod_qty -  $value->cut_qty);
                                    $production->cutting_history = json_encode($cutting_history);
                                    $production->update();
                                }
                            }
                        }
                    }else{
                        $bundleCutMaster = BundleCutMaster::where('st_marker_id',$laysheet->cpms_id)->lockForUpdate()->first();
                        if($bundleCutMaster)
                        {
                            $bundle_cut_size_shade = DB::table("mbm_production.bundle_cut_size_shade")
                            ->where('bcm_id',$bundleCutMaster->id)
                            ->selectRaw("po_info")
                            ->orderBy('id', 'asc')
                            ->pluck('po_info') 
                            ->map(fn($info) => json_decode($info, true)) 
                            ->flatMap(fn($items) => $items)
                            ->groupBy('po_id')
                            ->flatMap(fn($group) => $group)
                            ->values();  
                            $bundle_po = $bundle_cut_size_shade->groupBy('po_id')->map(function($p){
                                return $p->sum('qty');
                            })->toArray();
                            $po_ids = array_keys($bundle_po);
                            // if(DailyProduction::where([
                            //         'prod_unit_id' => $laysheet->unit_id, 
                            //         'mr_operation_type_id' => 2 ,
                            //         'prod_date' => $laysheet->laysheet_date,
                            //         'status' => 'In'])
                            //         ->whereIn('po_id',$po_ids)
                            //         ->count() > 0)
                            // {
                            //     DB::rollBack();
                            //      $data['message'] = 'Sewing production হয়ে গেছে, তাই এই লেইশিট রোলব্যাক করা যাবে না';
                            //      return response()->json($data);
                            // }
                            foreach ($bundle_po as $po_id => $qty) {
                                $production = DailyProduction::where([
                                    'po_id'=>$po_id,
                                    'prod_unit_id' => $laysheet->unit_id, 
                                    'mr_operation_type_id' => 1 ,
                                    'prod_date' => $laysheet->laysheet_date])
                                    ->lockForUpdate()
                                    ->first();
                                if($production)
                                {
                                    if($production->prod_qty >= $qty)
                                    {
                                        $cutting_history = $production->cutting_history ? json_decode($production->cutting_history) : [];
                                        $cutting_history[] = [
                                            'laysheet_code' => 'LS-'.$id,
                                            'po_id' => $po_id,
                                            'cut_qty' => $qty,
                                            'prev_qty' => $production->prod_qty,
                                            'new_qty' => max(0,$production->prod_qty -  $qty),
                                            'laysheet_date' => date('d-M-Y',strtotime($laysheet->laysheet_date)),
                                            'status' => 'Deleted',
                                            'author' => auth()->user()->name,
                                            'datetime' => date('d-M-Y h:i:s A')
                                        ];
                                        $production->prod_qty = max(0,$production->prod_qty -  $qty);
                                        $production->cutting_history = json_encode($cutting_history);
                                        $production->update();
                                    }
                                }
                            }
                        }
                    }
                }
                $po_ids = collect($bundle_cut_size)->pluck('po_id')->unique()->values();
                $cutSizePo = collect($bundle_cut_size_shade)->pluck('po_id')->unique()->values();
                $allPoIds = collect($po_ids)->merge($cutSizePo);
                
                if(count($allPoIds) > 0) {
                    DB::table('mr_purchase_order')
                        ->whereIn('po_id', $allPoIds)
                        ->update(['cutting_status' => 1]);
                }
                $data['status'] = 'success';
                $data['message'] = $type == 1 ? 'সফলভাবে পেন্ডিং স্টেজে ফিরে গেছে':'সফলভাবে অনুমোদন স্টেজে ফিরে গেছে';
            }else{
                $data['message'] = 'পূর্বাবস্থায় ফিরিয়ে নেওয়া সম্ভব হয়নি';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);

    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbm_production.laysheet as l')
        ->join('mbm_production.cut_plan_master as cpm','l.cpm_id','cpm.id')
        ->join('mbm_production.cut_plan_marker_statement as cpms','l.cpms_id','cpms.id')
        ->join('mbm_production.cut_plan_marker as cpmr','cpms.cp_marker_id','cpmr.id')
        ->join('mr_style as ms','cpm.stl_id','ms.stl_id')
        ->join('mr_season as mse','ms.mr_season_se_id','mse.se_id')
        ->leftJoin('hr_unit as u','l.unit_id','u.hr_unit_id')
        ->leftJoin('users as c','l.created_by','c.id')
        ->leftJoin('users as cc','l.causer_id','cc.id')
        ->selectRaw("cpm.order_data,cpm.clr_data,cpm.stl_id,ms.stl_no,mse.se_name,cpm.clr_qty,cpmr.marker_no,
        CONCAT_WS('',cpmr.cut_no,cpms.st_marker_no) as cut_no, CONCAT('CL#', cpms.st_ls) as st_ls,u.hr_unit_short_name,u.hr_unit_name,u.hr_unit_logo,
        ms.mr_buyer_b_id,cpm.stl_description,cpm.cp_table_id,l.marker_type,
        l.id, l.unit_id, l.cpm_id,l.cp_marker_id, l.cpms_id, l.laysheet_date, l.start_time, l.end_time,
        l.marker_width, l.marker_efficiency, l.marker_length_yds, l.marker_length_inch,
        l.marker_length, l.lay_length_yds, l.lay_length_inch, l.lay_length, l.consumption,
        l.total_fabric_qty, l.total_lay, l.total_fabric_used_qty, l.total_fabric_remaining_qty,
        l.total_fabric_short_qty, l.pattern_group, l.sg_group, l.status, l.created_by,l.causer_id,c.name as creator,
        cc.name as approver,l.parimeter,l.total_cut_qty,l.total_fabric_cutting_qty,cpms.st_total_plies,
        l.parimeter,cpms.lock_status,l.shade_type,l.remarks,cpm.gsl_style,l.laysheet_back_status")
        ->when(auth()->user()->can('Laysheet Approve') && !auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Developer'),function($q){
            $q->where('l.notified_ids','LIKE',"%".auth()->user()->id."%");
        })
        ->when(!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Developer'),function($q){
            $q->whereIn('cpm.unit_id', auth()->user()->unit_permissions());
        })
        
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('ms.stl_no', 'like', "%{$request->search}%")
                ->orWhere('cpm.gsl_style', 'like', "%{$request->search}%")
                // ->orWhere('mb.b_name', 'like', "%{$request->search}%")
                ->orWhere('l.id', 'like', "%".str_replace(['ls-', 'LS-'], '', $request->search)."%")
                ->orWhere('mse.se_name', 'like', "%{$request->search}%")
                ->orWhere('cpm.order_data', 'like', "%{$request->search}%")
                ->orWhere('cpm.clr_data', 'like', "%{$request->search}%");
            });
        })
        ->when(isset($request->ls_code) && !empty($request->ls_code), function ($q) use ($request) {
            $q->where('l.id', 'like', "%".str_replace(['ls-', 'LS-'], '', $request->ls_code)."%");
        })

        ->when(isset($request->hr_unit_short_name) && !empty($request->hr_unit_short_name), function ($q) use ($request) {
            $q->where('u.hr_unit_short_name', 'like', "%{$request->hr_unit_short_name}%");
        })
        ->when(isset($request->mr_buyer_b_id) && !empty($request->mr_buyer_b_id), function ($q) use ($request) {
            $q->where('ms.mr_buyer_b_id',$request->mr_buyer_b_id);
        })
        ->when(isset($request->stl_no) && !empty($request->stl_no), function ($q) use ($request) {
            $q->where('ms.stl_no', 'like', "%{$request->stl_no}%")->orWhere('cpm.gsl_style', 'like', "%{$request->stl_no}%");
        })
        ->when(isset($request->order_code) && !empty($request->order_code), function ($q) use ($request) {
            $q->where('cpm.order_data', 'like', "%{$request->order_code}%");
        })

        ->when(isset($request->order_qty) && !empty($request->order_qty), function ($q) use ($request) {
            $q->where('cpm.order_data', 'like', "%{$request->order_qty}%");
        })
        ->when(isset($request->clr_name) && !empty($request->clr_name), function ($q) use ($request) {
            $q->where('cpm.clr_data', 'like', "%{$request->clr_name}%");
        })
        ->when(isset($request->clr_qty) && !empty($request->clr_qty), function ($q) use ($request) {
            $q->where('cpm.clr_qty', 'like', "%{$request->clr_qty}%");
        })
        ->when(isset($request->marker_no) && !empty($request->marker_no), function ($q) use ($request) {
            $q->where('cpmr.marker_no', 'like', "%{$request->marker_no}%");
        })
        ->when(isset($request->cut_no) && !empty($request->cut_no), function ($q) use ($request) {
            $q->whereRaw("CONCAT_WS('', cpmr.cut_no, cpms.st_marker_no) LIKE ?", ["%{$request->cut_no}%"]);
        })
        ->when(isset($request->status) && !empty($request->status), function ($q) use ($request) {
            $q->where('l.status', ($request->status == 4 ? 0 : $request->status));
        })
        ->when(isset($request->from_date) && !empty($request->from_date) && isset($request->to_date) && !empty($request->to_date), function ($q) use ($request) {
            $q->whereBetween('l.laysheet_date', [$request->from_date,$request->to_date]);
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('l.id');
        });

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

    public function orderList(Request $request)
    {
        $order_code = $request->search_text;
        $results = DB::table('mbm_production.cut_plan_master')
        ->where('order_data', 'LIKE', '%'.$order_code.'%')
        ->selectRaw("id,b_id,stl_id,clr_qty,order_consumption as consumption,cp_table_width,order_data,clr_data,cp_table_id,gsl_style")
        ->get();

        $buyers = DB::table('mr_buyer')->pluck('b_shortname','b_id')->toArray();
        $styles = DB::table('mr_style as s')
        ->leftJoin('mr_season as se','s.mr_season_se_id','se.se_id')
        ->whereIn('s.stl_id',collect($results)->pluck('stl_id')->unique()->all())->selectRaw("CONCAT(s.stl_no,' ',se.se_name) as stl_no,s.stl_id")
        ->get()->keyBy('stl_id');

        $data = collect($results)->map(function($q) use ($buyers,$styles){
            $order = $q->order_data ? json_decode($q->order_data) : [];
            $color = $q->clr_data ? collect(json_decode($q->clr_data))->map(function($q){
                $q->clr_text = $q->clr_name.($q->clr_addt_name?' ('.$q->clr_addt_name.')':null);
                return $q;
            }) : [];
            $order_data = (Object)[];
            $order_data->cpm_id = $q->id;
            $order_data->order_info = implode(', ',collect($order)->pluck('order_code')->unique()->values()->toArray()).' | Buyer: '.$buyers[$q->b_id].' | Style: '.($q->gsl_style ? $q->gsl_style : $styles[$q->stl_id]->stl_no).' | Color: '.implode(', ',collect($color)->pluck('clr_text')->unique()->values()->toArray()).' | Qty: '.$q->clr_qty;
            $order_data->clr_name = implode(', ',collect($color)->pluck('clr_name')->unique()->values()->toArray());
            $order_data->order_ids = collect($order)->pluck('order_id')->unique()->values()->toArray();
            $order_data->os_order_ids = collect($order)->pluck('os_order_id')->unique()->values()->toArray();
            $order_data->clr_id = collect($color)->pluck('clr_id')->unique()->values()->toArray();
            $order_data->clr_qty = $q->clr_qty;
            $order_data->consumption = $q->consumption;
            $order_data->cp_table_width = $q->cp_table_width;
            $order_data->cp_table_id = $q->cp_table_id;
            return $order_data;
        })->values();
        return response()->json($data);
    }

    public function cutPlanMarkerList($cpm_id)
    {
        $data['status'] = 'error';
        // $laysheetNotApproved = Laysheet::where('cpm_id',$cpm_id)->whereNotIn('status',[1,2,3])->selectRaw("CONCAT('LS-',id) as laysheet_no")->get();
        // if(count($laysheetNotApproved) > 0)
        // {
        //     $data['message'] = "এই অর্ডার এর পূর্ববর্তী লেশীটগুলো (".implode(', ',$laysheetNotApproved->pluck("laysheet_no")->toArray()).") অনুমোদনের জন্য পাঠান তারপর নতুন লেশীট করতে পারবেন";
        // }else{
            $data['status'] = 'success';
            $data['markers'] = DB::table('mbm_production.cut_plan_marker_statement as cpms')
            ->leftJoin('mbm_production.cut_plan_marker as cpm','cpms.cp_marker_id','cpm.id')
            ->selectRaw("cpms.id,cpms.cp_marker_id, CONCAT('CL#', cpms.st_ls) as st_ls,CONCAT_WS('',cpm.cut_no,cpms.st_marker_no) as cut_no,cpm.total_cut_qty,
            (cpm.total_plies - IFNULL(cpm.used_plies,0)) as total_plies,cpms.st_marker_cw,cpms.st_yds,cpms.st_inches,cpms.st_net_yds,
                                cpms.st_net_yds_extra,cpms.st_m_eff,cpms.st_pattern,cpms.parimeter")
            // ->where([['cpms.cad_status',2],['cpms.laysheet_status','<>',1]])
            ->where([['cpms.laysheet_status','<>',1],['cpms.cpm_id',$cpm_id]])
            ->orderBy('cpms.id','asc')
            ->get();
        // }
        
        return response()->json($data);
    }

    public function cutPlanMarkerSizeRatio($cpm_id,$cp_marker_id)
    {
        $sizes = collect(DB::table('mbm_production.cut_plan_size')->where('cpm_id',$cpm_id)->select(
            "id","cpm_id", "inseam","size_index","size_no","size_order_qty","size_exc_cut_qty",
            "size_plan_cut_qty","size_balance_qty","size_actual_cut_qty","size_cut_prctg", 'ins_group', 'size_category'
        )->orderBy('id','asc')->get())->values()->all();
        $cut_sizes = collect($sizes)->map(function($q){
            $p = (object)[];
            $p->id = $q->id;
            $p->size_index = $q->size_index;
            $p->size_no = $q->size_no.' '.$q->inseam;
            return $p;
        });

        $sizeCategory = array_values(array_unique(array_column($sizes, 'size_category')));
        $inseam = collect($sizes)->whereNotNull('ins_group')->groupBy('ins_group')->map(function($q,$inseam){
            $sizes = collect($q)->pluck('size_no')->unique()->all();
            $group_no = preg_replace("/[^0-9]/", '', $inseam);
            return (Object)[
                'ins_group' => $inseam,
                'group_no' => $group_no,
                'size_category' => str_replace([$group_no, '-'], '', $inseam),
                'sizes' => $sizes,
                'colspan'  => count($sizes)
            ];
        })->sortBy('ins_group');
        $po_sizes = DB::table('mbm_production.cut_plan_po_size as cps')
        ->join('mr_purchase_order as po','cps.po_id','po.po_id')
        ->join('mr_country as c','po.po_delivery_country','c.cnt_id')
        ->select('cps.*', DB::raw("(CASE WHEN po.po_type = 'regular' THEN po.po_no ELSE CONCAT(po.po_no,' ','(PPK)') END) as po_no"),
         DB::raw('CASE WHEN po.ref_po_no != "" THEN CASE WHEN po.po_type = "ppk" THEN CONCAT(po.ref_po_no, " (PPK)") ELSE po.ref_po_no END ELSE po.ref_po_no
         END AS ref_po_no'),'po.ref_po_qty',
        'po.po_qty as total_qty',DB::raw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) as delivery_dt"),'c.cnt_name as country')
        ->where('cps.cpm_id',$cpm_id)
        ->orderBy('cps.id','asc')
        ->get();
        $po = collect($po_sizes)->groupBy('po_id')->map(function($q) use ($po_sizes){
            $po_data = collect($q)->first();
            $po = (Object)[];
            $po->po_id = $po_data->po_id;
            $po->po_no = $po_data->po_no;
            $po->ref_po_no = $po_data->ref_po_no;
            $po->ref_po_qty = $po_data->ref_po_qty;
            $po->total_qty = $po_data->total_qty;
            $po->delivery_dt = $po_data->delivery_dt;
            $po->country = $po_data->country;
            $po->total_extra_qty = collect($q)->sum('size_extra_qty');

            $po->sizes = collect($q)->map(function($s){
                return (Object)[
                    'id' => $s->id,
                    'size_index'=>$s->size_index,
                    'size_id'=>$s->size_id,
                    'size_no'=>$s->size_no,
                    'size_qty'=> $s->size_qty,
                    'size_extra_qty'=> $s->size_extra_qty,
                    'actual_size'=> $s->actual_size,
                    'inseam'=> $s->inseam,
                    'remaining_qty'=> $s->remaining_qty,
                ];
            })->values()->all();
            return $po;
        })->values()->all();
        // $markerStatement = CutPlanMarkerStatement::find($cpms_id);
        $marker = CutPlanMarker::with(['sizes'])->find($cp_marker_id);

        $marker_sizes =  collect($marker->sizes)->map(function($s){
            return (Object)[
                "id" => $s->id,
                "cpm_id" => $s->cpm_id,
                "size_index" => $s->size_index,
                "cp_marker_id" => $s->cp_marker_id,
                "size_id" => $s->size_id,
                "size_no" => $s->size_no,
                "cut_qty" => $s->cut_qty,
            ];
        })->all();
        // $statements = collect($marker->statements)->where('id',$cpms_id);
        // $markerData->statements = collect($statements)->map(function($s) use ($marker){
        //     $st = (Object)[];
        //     $st->id = $s->id;
        //     $st->cpm_id = $s->cpm_id;
        //     $st->cp_marker_id = $s->cp_marker_id;
        //     $st->st_marker_no = $marker->cut_no.$s->st_marker_no;
        //     $st->lock_status = $s->lock_status;
        //     $st->st_total_plies = $s->st_total_plies;
        //     $st->st_total_item_qty = $s->st_total_item_qty ? $s->st_total_item_qty : ($marker->total_cut_qty * $s->st_total_plies);
        //     $st->st_marker_cw = $s->st_marker_cw ?? $marker->marker_cw;
        //     $st->st_yds = $s->st_yds ?? $marker->yds;
        //     $st->st_inches = $s->st_inches ?? $marker->inches;
        //     $st->st_net_yds = $s->st_net_yds ? $s->st_net_yds : ($st->st_yds > 0 && $st->st_inches > 0 ? round(($st->st_yds + ($st->st_inches/36)) * $st->st_total_plies) : 0);
        //     $st->st_net_yds_extra = $s->st_net_yds_extra ? $s->st_net_yds_extra : ($st->st_net_yds > 0 ? ($st->st_net_yds + round($st->st_net_yds * 0.02))  : 0);
        //     $st->st_m_eff = $s->st_m_eff ?? $marker->m_eff;
        //     $st->st_pattern = $s->st_pattern ?? $marker->pattern;
        //     $st->st_sg = $s->st_sg ?? $marker->sg;
        //     $st->st_cut_date = $s->st_cut_date ?? $marker->cut_date;
        //     $st->st_shade = $s->st_shade ?? $marker->shade;
        //     $st->st_remarks = $s->st_remarks ?? $marker->remarks;
        //     $st->shades = $s->shades;
        //     $st->consumption = $s->consumption ? $s->consumption : ($st->st_total_item_qty > 0 && $st->st_net_yds > 0 ? number_format($st->st_total_item_qty/$st->st_net_yds,4,'.','') : 0);
        //     $st->sizes = $s->sizes ?? [];
        //     $st->cp_table_id = $s->cp_table_id;
        //     $st->cp_table_width = $s->cp_table_width;
        //     $st->st_total_cut_qty = $s->st_total_cut_qty;
        //     $st->st_max_cut_qty = $s->st_max_cut_qty;
        //     return $st;
        // })->all();

        $sizeColspan = [];
        if(count($sizeCategory) > 1){
            $sizeColspan = collect($inseam)->groupBy('size_category', true)->map(function($q){
                return $q->sum('colspan')??1;
            });
        }

        $data['inseams'] = $inseam;
        $data['sizes'] = $sizes;
        $data['po_sizes'] = $po;
        $data['cut_sizes'] = $cut_sizes;
        $data['marker'] = $marker;
        $data['marker_sizes'] = $marker_sizes;
        $data['size_category'] = $sizeCategory;
        $data['size_colspan'] = $sizeColspan;

        return response()->json($data);

    }

    public function rolls(Request $request)
    {
        $rolls = preg_split("/,|:| |;/", $request->rolls);
        $inventor_rolls = [];
        if(count($rolls) > 0)
        {
            $inventory_rolls = DB::table('mbm_store_inventory.st_inventory as si')
            ->join('mbm_store_inventory.fabric_color_rolls as f','si.roll','f.roll_no')
            ->join('mr_order_entry as o','si.order_id','o.order_id')
            ->selectRaw("si.roll as roll_no,f.shade,f.shrinkage_group,COALESCE(si.laysheet_remaining_qty,si.qty) as qty,null as lay,
            null as used_qty,null as remaining_qty,null as short_qty,null as remarks,o.order_code,o.order_id")
            ->whereIn('si.roll',$rolls)
            ->whereRaw("COALESCE(si.laysheet_remaining_qty,si.qty) > 0")
            ->get();
        }
        return response()->json($inventory_rolls);
    }

    public function order_color_issued_rolls(Request $request){
        $order_ids = $request->order_ids;
        $color_ids = $request->clr_id;
        $os_order_ids = array_filter($request->os_order_ids);

        // dd($order_ids,$color_ids,$os_order_ids);
        $inventory_rolls = collect(DB::table('mbm_store_inventory.st_issue as s')
        ->leftJoin('mbm_store_inventory.st_issue_details as sid', 's.id', '=', 'sid.issue_id')
        ->leftJoin('mbm_store_inventory.st_issue_roll as sr','sid.id', '=', 'sr.issue_details_id')
        ->leftJoin('mbm_store_inventory.st_inventory as si', 'sr.roll_no', '=', 'si.roll')
        ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'si.roll', '=', 'f.roll_no')
        ->leftJoin('mr_material_color as c', 'sid.clr_id', '=', 'c.clr_id')
        ->leftJoin('mr_order_entry as o', 'si.order_id', '=', 'o.order_id')
        ->leftJoin('mbm_os.os_orders as os', 'si.os_order_id', '=', 'os.id')
        ->selectRaw("
            si.roll as roll_no,f.sup_roll_no,
            f.shade,
            f.shrinkage_group,
            COALESCE(si.laysheet_remaining_qty, si.issued_qty) as qty,
            null as lay,
            null as used_qty,
            null as remaining_qty,
            null as short_qty,
            null as remarks,
            o.order_id,o.order_code,os.id as os_order_id,os.os_order_code,sid.clr_id,
            AVG(approved_consumption) as avg_consumption
        ")
        ->when(count($os_order_ids) > 0,function($q) use ($os_order_ids){
            $q->whereIn('s.os_order_id', $os_order_ids);
        })
        ->when(count($os_order_ids) == 0,function($q) use ($order_ids){
            $q->whereIn('s.ref_order_id', $order_ids);
        })
        ->whereIn('sid.clr_id',$color_ids)
        ->whereRaw("COALESCE(si.laysheet_remaining_qty, si.qty) > 0")
        ->where("si.roll_stage",99)
        ->groupBy('si.roll')
        ->get())->unique('roll_no')->values();

        $rollNo = $inventory_rolls->pluck('roll_no')->unique()->filter()->toArray();

        $tempRoll = DB::table('mbm_production.temp_laysheet_rolls as t')
        ->join('users as u','t.created_by','u.id')
        ->whereIn('roll_no',$rollNo)
        ->pluck('u.name','t.roll_no')
        ->toArray();

        // $laysheetRoll = collect(LaysheetRoll::whereIn('roll_no',$rollNo)->orderBy('id','asc')->get())->groupBy('roll_no')->map(function($q){
        //     return $q->last()->remaining_qty;
        // })->toArray();

        $inventory_rolls =  $inventory_rolls->map(function($q) use ($tempRoll){
            // $q->qty = $laysheetRoll[$q->roll_no] ?? $q->qty;
            $q->temp_stage = isset($tempRoll[$q->roll_no]) ? 'yes' : 'no';
            $q->roll_using_by = isset($tempRoll[$q->roll_no]) ? $tempRoll[$q->roll_no] : null;
            return $q;
        });

        return response()->json($inventory_rolls);
    }

    public function laysheet_data_capture(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            if(collect($request->rolls)->where('used_qty','<=',0)->count() > 0)
            {
                $data['message'] = 'রোল ব্যবহৃত পরিমাণ শূন্য হতে পারবে না।';
                return response()->json($data);
            }
            $cut_plan   = CutPlanMaster::find($request->cpm_id);
            $unit_id    = $cut_plan->unit_id;
            $start_time = date('H:i:s',strtotime($request->start_time));
            $end_time   = date('H:i:s',strtotime($request->end_time));
            $cutPlanMarker = CutPlanMarker::where('id', $request->cp_marker_id)->first();
            
            $cutPlanMarkerStatement = CutPlanMarkerStatement::where('id', $request->cpms_id)
                ->lockForUpdate()
                ->first();
            
            $laysheet = Laysheet::create(collect($request->all())->except([
                "table_no","marker_no","cp_table_id","cp_table_width", "st_ls", "po_no","start_time","end_time","rolls",
                "marker_sizes","marker_total_plies","marker_total_cut_qty","cpms_id2"
            ])->merge(["unit_id"=>$unit_id,'start_time' => $start_time,
            'end_time'=> $end_time,'total_cut_qty' => $cutPlanMarker->total_cut_qty,
            'total_fabric_cutting_qty' => $cutPlanMarkerStatement->st_total_item_qty,'created_by'=>auth()->user()->id])->all());
            if($laysheet)
            {
                $cutPlanMarkerStatement->update(['laysheet_status' => 1]);
                $rolls    = [];
                $datetime = date('Y-m-d H:i:s');
                foreach ($request->rolls as $value) {
                    $rolls[] = collect($value)->except(['total_lay', 'avg_consumption','roll_using_by','temp_stage'])->merge(['ls_id' => $laysheet->id,'created_at' => $datetime,'updated_at' => $datetime])->all();
                }
                if(count($rolls) > 0)
                {
                    LaysheetRoll::insert($rolls);

                    $rollNo = collect($rolls)->pluck('roll_no')->unique()->filter()->toArray();
                    $laysheetRoll = collect(LaysheetRoll::whereIn('roll_no',$rollNo)->orderBy('id','asc')->get())->groupBy('roll_no')->map(function($q){
                        return $q->last()->remaining_qty;
                    })->toArray();

                    $st_inv_roll = StInventory::whereIn('roll',$rollNo)->selectRaw('id,roll,qty,laysheet_status,laysheet_remaining_qty')->lockForUpdate()->get();
                    foreach ($st_inv_roll as $inv) {
                        $remaining = $laysheetRoll[$inv->roll] ?? 0;
                        $inv->update([
                            'laysheet_status'        => 1,
                            'laysheet_remaining_qty' => $remaining > 0 ? $remaining : 0,
                        ]);
                    }
                    StIssueRoll::whereIn('roll_no',$rollNo)->lockForUpdate()->update(['laysheet_status' => 1]);
                    TempLaysheetRolls::whereIn('roll_no',$rollNo)->delete();
                }
                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'লেইশিটের ডাটা সফলভাবে সংরক্ষণ করা হয়েছে';
                $data['id'] = $laysheet->id;
                $data['roll_ids'] = LaysheetRoll::where('ls_id',$laysheet->id)->pluck('id','roll_no')->toArray();
            }else{
                $data['message'] = 'তথ্য সংরক্ষণ করা সম্ভব হয়নি';
            }
            DB::commit();
        }catch(\Exception $e){
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function storeLaysheetRollData(int $id,Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $laysheet = Laysheet::findOrFail($id);
            $laysheet->total_fabric_qty = $request->total_fabric_qty;
            $laysheet->total_lay = $request->total_lay;
            $laysheet->total_fabric_used_qty = $request->total_fabric_used_qty;
            $laysheet->total_fabric_remaining_qty = $request->total_fabric_remaining_qty;
            $datetime = date('Y-m-d H:i:s');
            if($laysheet->save())
            {
                $layRoll = LaysheetRoll::create(collect($request->roll_info)->except(['total_lay', 'avg_consumption','roll_using_by','temp_stage'])->merge(['ls_id' => $laysheet->id,'created_at' => $datetime,'updated_at' => $datetime])->all());
                $rollNo = $request->roll_info['roll_no'];
                $laysheetRoll = collect(LaysheetRoll::where('roll_no',$rollNo)->orderBy('id','asc')->get())->groupBy('roll_no')->map(function($q){
                    return $q->last()->remaining_qty;
                })->toArray();

                $st_inv_roll = StInventory::where('roll',$rollNo)->selectRaw('id,roll,qty,laysheet_status,laysheet_remaining_qty')->lockForUpdate()->get();
                foreach ($st_inv_roll as $inv) {
                    $remaining = $laysheetRoll[$inv->roll] ?? 0;
                    $inv->update([
                        'laysheet_status'        => 1,
                        'laysheet_remaining_qty' => $remaining > 0 ? $remaining : 0,
                    ]);
                }
                StIssueRoll::where('roll_no',$rollNo)->update(['laysheet_status' => 1]);
                TempLaysheetRolls::where('roll_no',$rollNo)->delete();
                $data['status'] = 'success';
                $data['message'] = 'লেইশিটের ডাটা সফলভাবে সংরক্ষণ করা হয়েছে';
                $data['id'] = $layRoll->id;
            }else{
                $data['message'] = 'তথ্য সংরক্ষণ করা সম্ভব হয়নি';
            }
           
            DB::commit();
        }catch(\Exception $e){
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
    public function removeLaysheetRollData(int $id,Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $laysheet = Laysheet::findOrFail($id);
            $laysheet->total_fabric_qty = $request->total_fabric_qty;
            $laysheet->total_lay = $request->total_lay;
            $laysheet->total_fabric_used_qty = $request->total_fabric_used_qty;
            $laysheet->total_fabric_remaining_qty = $request->total_fabric_remaining_qty;
            $datetime = date('Y-m-d H:i:s');
            if($laysheet->save())
            {
                LaysheetRoll::findOrFail($request->roll_info['id'])->delete();
                $rollNo = $request->roll_info['roll_no'];
                $laysheetRoll = collect(LaysheetRoll::where('roll_no',$rollNo)->orderBy('id','asc')->get())->groupBy('roll_no')->map(function($q){
                    return $q->last()->remaining_qty;
                })->toArray();

                $st_inv_roll = StInventory::where('roll',$rollNo)->selectRaw('id,roll,qty,laysheet_status,laysheet_remaining_qty')->lockForUpdate()->get();
                foreach ($st_inv_roll as $inv) {
                    $remaining = $laysheetRoll[$inv->roll] ?? 0;
                    $inv->update([
                        'laysheet_status'        => 0,
                        'laysheet_remaining_qty' => $remaining > 0 ? $remaining : null,
                    ]);
                }
                StIssueRoll::where('roll_no',$rollNo)->update(['laysheet_status' => 0]);
                TempLaysheetRolls::where('roll_no',$rollNo)->delete();
                $data['status'] = 'success';
                $data['message'] = 'লেইশিটের ডাটা সফলভাবে সংরক্ষণ করা হয়েছে';
            }else{
                $data['message'] = 'তথ্য সংরক্ষণ করা সম্ভব হয়নি';
            }
           
            DB::commit();
        }catch(\Exception $e){
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function tempRollList()
    {
        $unit_id = auth()->user()->employee->as_unit_id;
        $rolls = DB::table('mbm_production.temp_laysheet_rolls as r')
        ->join('users as u','r.created_by','u.id')
        ->join('hr_as_basic_info as b','u.associate_id','b.associate_id')
        ->selectRaw("r.id,r.roll_no,u.name as username,DATE_FORMAT(r.created_at, '%d-%b-%Y %h:%i %p') as datetime")
        ->when(!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Developer'),function($q) use ($unit_id){
            $q->where('b.as_unit_id',$unit_id);
        })
        ->get();
        return response()->json($rolls);
    }

    public function rollTempStage($roll_no,$type)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $userId = auth()->user()->id;
            if($type == 'add')
            {
                $result = TempLaysheetRolls::updateOrCreate(['roll_no' => $roll_no],['roll_no' => $roll_no,'created_by' => $userId]);
            }else{
                $result = TempLaysheetRolls::where('roll_no', $roll_no)->count() > 0 ? TempLaysheetRolls::where('roll_no', $roll_no)->delete() : true;
            }
            if($result)
            {
                $data['status'] = 'success';
                $data['message'] = $type == 'add' ? 'Added' : 'Deleted';
            }else{
                $data['message'] = $type == 'add' ? 'Failed to add' : 'Failed to delete';
            }
            DB::commit();
        }catch(\Exception $e){
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function bulkRemoveRollFromTempStage(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            if(count($request->rolls) > 0)
            {
                $deleted = TempLaysheetRolls::whereIn('roll_no',$request->rolls)->delete();
                if($deleted)
                {
                     $data['status'] = 'success';
                     $data['message'] = 'Deleted';
                }
            }else{
                $data['message'] = 'No rolls send to delete';
            }
            DB::commit();
        }catch(\Exception $e){
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            if(collect($request->rolls)->where('used_qty','<=',0)->count() > 0)
            {
                $data['message'] = 'রোল ব্যবহৃত পরিমাণ শূন্য হতে পারবে না।';
                return response()->json($data);
            }
            $cut_plan   = CutPlanMaster::find($request->cpm_id);
            $unit_id    = $cut_plan->unit_id;
            $start_time = date('H:i:s',strtotime($request->start_time));
            $end_time   = date('H:i:s',strtotime($request->end_time));

            $shrinkage_group = array_unique(array_column($request->rolls, 'shrinkage_group'));

            $currentShade = '';
            $totalLay = 0;
            $shades = [];
            $rolls = $request->rolls;

            if($request->shade_type == 1)
            {
                $rolls = array_reverse($request->rolls);
            }

            foreach ($rolls as $item) {
                if ($item['shade'] !== $currentShade) {
                    if ($currentShade !== '') {
                        $shades[] = [
                            'shade_no' => $currentShade,
                            'shade_qty' => $totalLay,
                            "shade_remarks"=> null,
                            "initial_status"=> 0,
                            "initial_sizes"=> []
                        ];
                    }
                    $currentShade = $item['shade'];
                    $totalLay = 0;
                }
                $totalLay += $item['lay'];
            }
            if ($currentShade !== '') {
                $shades[] = [
                    'shade_no' => $currentShade,
                    'shade_qty' => $totalLay,
                    "shade_remarks"=> null,
                    "initial_status"=> 0,
                    "initial_sizes"=> []
                ];
            }
            $cutPlanMarker = CutPlanMarker::where('id', $request->cp_marker_id)
                ->lockForUpdate()
                ->first();

            $cutPlanMarkerStatement = CutPlanMarkerStatement::where('id', $request->cpms_id)
                ->lockForUpdate()
                ->first();
            if($cutPlanMarkerStatement->lock_status == 1)
            {
                $markerStatemtnData = [
                    'shrinkage' => implode('+',$shrinkage_group),
                    'st_shade' => implode(',',collect($rolls)->pluck('shade')->unique()->all()),
                    'st_date' => $request->laysheet_date,
                    'st_cut_date' => $request->laysheet_date,
                    'st_marker_cw' => $request->marker_width,
                    'st_yds' => $request->lay_length_yds,
                    'st_inches' => $request->lay_length_inch,
                    'st_net_yds' => $request->total_fabric_used_qty,
                    'st_net_yds_extra' => ceil($request->total_fabric_used_qty + ($request->total_fabric_used_qty * 0.02)),
                    'st_m_eff' => $request->marker_efficiency,
                    'st_pattern' => $request->pattern_group,
                    'st_sg' => implode('+',collect($request->sg_group)->sort()->all()),
                    'laysheet_status' => 1,
                    // 'source' => 1,
                    'st_remarks' => $request->remarks
                ];
            }else{
                $markerStatemtnData = [
                    'shrinkage' => implode('+',$shrinkage_group),
                    'shades' => json_encode($shades),
                    'st_shade' => implode(',',collect($rolls)->pluck('shade')->unique()->all()),
                    'st_total_plies' => $request->total_lay,
                    'st_date' => $request->laysheet_date,
                    'st_cut_date' => $request->laysheet_date,
                    'st_total_item_qty' => $cutPlanMarker->total_cut_qty * $request->total_lay,
                    'st_marker_cw' => $request->marker_width,
                    'st_yds' => $request->lay_length_yds,
                    'st_inches' => $request->lay_length_inch,
                    'st_net_yds' => $request->total_fabric_used_qty,
                    'st_net_yds_extra' => ceil($request->total_fabric_used_qty + ($request->total_fabric_used_qty * 0.02)),
                    'st_m_eff' => $request->marker_efficiency,
                    'st_pattern' => $request->pattern_group,
                    'st_sg' => implode('+',collect($request->sg_group)->sort()->all()),
                    'laysheet_status' => 1,
                    // 'source' => 1,
                    'st_remarks' => $request->remarks
                ];
            }

            $cutPlanMarkerStatement->update($markerStatemtnData);

            $markerTotalUsedPlies = CutPlanMarkerStatement::where('cp_marker_id',$request->cp_marker_id)->sum('st_total_plies');
            $cutPlanMarker->update(['used_plies'=>$markerTotalUsedPlies]);

            if(isset($request->id) && !empty($request->id))
            {
                $laysheet = Laysheet::findOrFail($request->id);
                $laysheet->update(collect($request->all())->except([
                    "table_no","marker_no","cp_table_id","cp_table_width", "st_ls", "po_no","start_time","end_time","rolls",
                    "marker_sizes","marker_total_plies","marker_total_cut_qty","cpms_id2"
                ])->merge(["unit_id"=>$unit_id,'start_time' => $start_time,
                'end_time'=> $end_time,'total_cut_qty' => $cutPlanMarker->total_cut_qty,
                'total_fabric_cutting_qty' => $cutPlanMarkerStatement->st_total_item_qty,'created_by'=>auth()->user()->id])->all());
            }else{
                $laysheet = Laysheet::create(collect($request->all())->except([
                    "table_no","marker_no","cp_table_id","cp_table_width", "st_ls", "po_no","start_time","end_time","rolls",
                    "marker_sizes","marker_total_plies","marker_total_cut_qty","cpms_id2"
                ])->merge(["unit_id"=>$unit_id,'start_time' => $start_time,
                'end_time'=> $end_time,'total_cut_qty' => $cutPlanMarker->total_cut_qty,
                'total_fabric_cutting_qty' => $cutPlanMarkerStatement->st_total_item_qty,'created_by'=>auth()->user()->id])->all());
            }
            


            if($laysheet)
            {
                // $rolls    = [];
                // $datetime = date('Y-m-d H:i:s');
                // foreach ($request->rolls as $value) {
                //     $rolls[] = collect($value)->except(['total_lay', 'avg_consumption','roll_using_by','temp_stage'])->merge(['ls_id' => $laysheet->id,'created_at' => $datetime,'updated_at' => $datetime])->all();
                // }
                // if(count($rolls) > 0)
                // {
                //     LaysheetRoll::insert($rolls);

                //     $rollNo = collect($rolls)->pluck('roll_no')->unique()->filter()->toArray();
                //     $laysheetRoll = collect(LaysheetRoll::whereIn('roll_no',$rollNo)->orderBy('id','asc')->get())->groupBy('roll_no')->map(function($q){
                //         return $q->last()->remaining_qty;
                //     })->toArray();

                //     $st_inv_roll = StInventory::whereIn('roll',$rollNo)->selectRaw('id,roll,qty,laysheet_status,laysheet_remaining_qty')->lockForUpdate()->get();
                //     foreach ($st_inv_roll as $inv) {
                //         $remaining = $laysheetRoll[$inv->roll] ?? 0;
                //         $inv->update([
                //             'laysheet_status'        => 1,
                //             'laysheet_remaining_qty' => $remaining > 0 ? $remaining : 0,
                //         ]);
                //     }
                //     StIssueRoll::whereIn('roll_no',$rollNo)->update(['laysheet_status' => 1]);
                // }
                $laysheetRolls = LaysheetRoll::where('ls_id',$laysheet->id)->get();
                $previousRolls = collect($laysheetRolls)->pluck('id')->unique()->toArray();
                $newRolls = collect($request->rolls)->pluck('id')->unique()->toArray();
                $removedRolls = array_diff($previousRolls,$newRolls);
                $prevRolls = collect($laysheet->rolls)->pluck('roll_no')->unique()->toArray();
                StIssueRoll::whereIn('roll_no',$prevRolls)->update(['laysheet_status' => 0]);
                // dd($removedRolls,$request->rolls);
                //Update remove rolls information
                if(count($removedRolls) > 0)
                {
                    $removeRollNo = LaysheetRoll::whereIn('id',$removedRolls)->where('ls_id',$request->id)->distinct()->pluck('roll_no')->toArray();
                    LaysheetRoll::whereIn('id',$removedRolls)->where('ls_id',$request->id)->delete();
                    $laysheetRemoveRoll = collect(LaysheetRoll::whereIn('roll_no',$removeRollNo)->orderBy('id','asc')->get())->groupBy('roll_no')->map(function($q){
                        return $q->last()->remaining_qty;
                    })->toArray();

                    $st_inv_roll = StInventory::whereIn('roll',$removeRollNo)->selectRaw('id,roll,qty,laysheet_status,laysheet_remaining_qty')->lockForUpdate()->get();
                    foreach ($st_inv_roll as $inv) {
                        $remaining = $laysheetRemoveRoll[$inv->roll] ?? 0;
                        $inv->update([
                            'laysheet_status'        => isset($laysheetRemoveRoll[$inv->roll]) ? 1 : 0,
                            'laysheet_remaining_qty' => isset($laysheetRemoveRoll[$inv->roll] ) ? $laysheetRemoveRoll[$inv->roll] : null,
                        ]);
                    }
                    StIssueRoll::whereIn('roll_no',$removeRollNo)->update(['laysheet_status' => 0]);
                }
                // dd($request->rolls);
                $datetime = date('Y-m-d H:i:s');
                foreach ($request->rolls as $value) {
                    // dd($value);
                    if(isset($value['id']) && !empty($value['id']))
                    {
                        LaysheetRoll::findOrFail($value['id'])->update(collect($value)->except(['id','ls_id','total_lay','created_at','updated_at', 'avg_consumption','roll_using_by','temp_stage'])->merge(['created_at' => $datetime,'updated_at' => $datetime])->all());
                    }else{
                        LaysheetRoll::create(collect($value)->except(['total_lay', 'avg_consumption','roll_using_by','temp_stage'])->merge(['ls_id' => $laysheet->id,'created_at' => $datetime,'updated_at' => $datetime])->all());
                    }
                    
                }

                //All Current Roll Information Update
                $rollNo = collect($request->rolls)->pluck('roll_no')->unique()->filter()->toArray();
                $laysheetRoll = collect(LaysheetRoll::whereIn('roll_no',$rollNo)->orderBy('id','asc')->get())->groupBy('roll_no')->map(function($q){
                    return $q->last()->remaining_qty;
                })->toArray();

                $st_inv_roll = StInventory::whereIn('roll',$rollNo)->selectRaw('id,roll,qty,laysheet_status,laysheet_remaining_qty')->lockForUpdate()->get();
                foreach ($st_inv_roll as $inv) {
                    $remaining = $laysheetRoll[$inv->roll] ?? 0;
                    $inv->update([
                        'laysheet_status'        => 1,
                        'laysheet_remaining_qty' => $remaining > 0 ? $remaining : 0,
                    ]);
                }
                StIssueRoll::whereIn('roll_no',$rollNo)->lockForUpdate()->update(['laysheet_status' => 1]);
                TempLaysheetRolls::whereIn('roll_no',$rollNo)->delete();
                // dd('ok');
                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'লেইশিটের ডাটা সফলভাবে সংরক্ষণ করা হয়েছে';
            }else{
                $data['message'] = 'তথ্য সংরক্ষণ করা সম্ভব হয়নি';
            }

        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function sendForApproval(int $id)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $permission = 'Laysheet Approve';
            $laysheet = Laysheet::findOrFail($id);
            $users = User::with('employee')->permission($permission)->whereHas('employee',function($q) use ($laysheet){
                $q->where('as_unit_id',$laysheet->unit_id);
            })->get();

            if(!$users->isEmpty() && $laysheet->status == 0)
            {
                $history = [];
                $history[] = (Object)[
                    'status' => '1',
                    'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
                    'message' => 'Sent to approve',
                    'remarks' => '',
                    'notified' => implode(', ',collect($users)->pluck('name')->all()),
                    'date' => date('d-M-Y h:i:s A')
                ];
                $laysheet->status = 1;
                $laysheet->notified_ids = implode(',',collect($users)->pluck('id')->all());
                $laysheet->history = $history;
                if($laysheet->update())
                {
                    $counter = 0;
                    $rolls =  LaysheetRoll::where('ls_id',$id)
                    ->distinct()
                    ->pluck('roll_no')
                    ->toArray();

                    $laysheetRoll = collect(LaysheetRoll::whereIn('roll_no',$rolls)->orderBy('id','asc')->get())->groupBy('roll_no')->map(function($q){
                        return $q->last()->remaining_qty;
                    })->toArray();
                   
                    $st_inv_roll = StInventory::whereIn('roll',$rolls)->selectRaw('id,roll,qty,laysheet_status,laysheet_remaining_qty')->lockForUpdate()->get();
                    foreach ($st_inv_roll as $inv) {
                        $remaining = $laysheetRoll[$inv->roll] ?? 0;
                        $result = $inv->update([
                            'laysheet_status'        => 1,
                            'laysheet_remaining_qty' => $remaining > 0 ? $remaining : 0,
                        ]);
                        if($result)
                        {
                            $counter++;
                        }
                    }
                    StIssueRoll::whereIn('roll_no',$rolls)->update(['laysheet_status' => 1]);
                    if($counter != count($rolls))
                    {
                        DB::rollBack();
                        $data['message'] = 'Something is wrong!';
                    }else{
                        DB::commit();
                        $data['status'] = 'success';
                        $data['message'] = 'Sent for approval';
                    }

                }else{
                    $data['message'] = 'Failed to send';
                }
            }else{
                $data['message'] = 'No approver found for this unit';
            }

        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function laysheetRollData(int $id)
    {
        $data['status'] = 'error';
        try{
            $laysheetRolls = LaysheetRoll::where('ls_id',$id)->get();
            $rollNo = collect($laysheetRolls)->pluck('roll_no')->unique()->filter()->toArray();
            $laysheetRoll = collect(LaysheetRoll::whereIn('roll_no',$rollNo)->selectRaw("id,CONCAT_WS('-','LS',ls_id) as ls_id,ls_id as laysheet_id,roll_no,qty,lay,used_qty,
            remaining_qty,short_qty,'0' as last_status,'0' as first_status")->orderBy('id','asc')->get())->groupBy('roll_no');
            $roll_data = [];
            foreach ($laysheetRoll as $rollNo => &$rows) {
                $rows = $rows->values();
                $hasMismatch = false;
                for ($i = 0; $i < $rows->count() - 1; $i++) {
                    $currentRemaining = round((float) $rows[$i]->remaining_qty, 2);
                    $nextQty         = round((float) $rows[$i + 1]->qty, 2);
                    if ($currentRemaining != $nextQty) {
                        $rows[$i]->last_status = 1;
                        $rows[$i+1]->first_status = 1;
                        $hasMismatch = true;
                        break;
                    }
                }
                if ($hasMismatch) {
                    $roll_data[$rollNo] = $rows->toArray();
                }
            }
            $data['status'] = 'success';
            $data['rolls'] = $roll_data;
        }catch(\Exception $e)
        {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
    public function laysheetRollMismatchDataUpdate(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try{
            $roll_data = collect($request->roll_data)->flatten(1);
            if(collect($roll_data)->where('used_qty','<=',0)->count() > 0)
            {
                $data['message'] = 'রোল ব্যবহৃত পরিমাণ শূন্য হতে পারবে না।';
                return response()->json($data);
            }
            $counter = 0;
            foreach($roll_data as $roll)
            {
                $laysheetRoll = LaysheetRoll::where('id',$roll['id'])
                ->lockForUpdate()
                ->update(collect($roll)->only(['qty','used_qty','remaining_qty','short_qty'])->toArray());
                if(!$laysheetRoll)
                {
                    DB::rollBack();
                    $data['message'] = 'তথ্য সংরক্ষণ করা সম্ভব হয়নি';
                    return response()->json($data);
                }
                $counter++;
            }
            if($counter == count($roll_data))
            {
                $rollNo = collect($roll_data)->pluck('roll_no')->unique()->filter()->toArray();
                $laysheetRoll = collect(LaysheetRoll::whereIn('roll_no',$rollNo)->orderBy('id','asc')->get())->groupBy('roll_no')->map(function($q){
                    return $q->last()->remaining_qty;
                })->toArray();

                $st_inv_roll = StInventory::whereIn('roll',$rollNo)->selectRaw('id,roll,qty,laysheet_status,laysheet_remaining_qty')->lockForUpdate()->get();
                foreach ($st_inv_roll as $inv) {
                    $remaining = $laysheetRoll[$inv->roll] ?? 0;
                    $inv->update([
                        'laysheet_status'        => 1,
                        'laysheet_remaining_qty' => $remaining > 0 ? $remaining : 0,
                    ]);
                }
                StIssueRoll::whereIn('roll_no',$rollNo)->lockForUpdate()->update(['laysheet_status' => 1]);
                $laysheet_ids = $rollNo = collect($roll_data)->pluck('laysheet_id')->unique()->filter()->toArray();
                $laysheet_data = DB::table('mbm_production.laysheet_rolls')
                ->selectRaw("ls_id,ROUND(SUM(used_qty),2) as total_fabric_used_qty,ROUND(SUM(remaining_qty),2) total_fabric_remaining_qty,ROUND(SUM(short_qty),2) total_fabric_short_qty")
                ->whereIn('ls_id',$laysheet_ids)
                ->groupBy('ls_id')
                ->get();
                foreach($laysheet_data as $lay)
                {
                    $laysheet = Laysheet::where('id',$lay->ls_id)->lockForUpdate()->first();
                    $laysheet->update([
                        'total_fabric_used_qty' => $lay->total_fabric_used_qty,
                        'total_fabric_remaining_qty' => $lay->total_fabric_remaining_qty,
                        'total_fabric_short_qty' => $lay->total_fabric_short_qty,
                        'updated_by' => auth()->user()->id
                    ]);
                    CutPlanMarkerStatement::where('id', $request->cpms_id)->lockForUpdate()->update([
                        'st_net_yds' => $lay->total_fabric_used_qty,
                        'st_net_yds_extra' => ceil($lay->total_fabric_used_qty + ($lay->total_fabric_used_qty * 0.02)),
                    ]);
                }
                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'ডাটা সফলভাবে সংরক্ষণ করা হয়েছে';
            }
            
        }catch(\Exception $e)
        {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
    public function changeStatus(int $id,int $status)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $laysheet = Laysheet::where('id', $id)
                        ->lockForUpdate()
                        ->first();

            $cutPlanMaster = CutPlanMaster::find($laysheet->cpm_id);
            $os_order_ids = collect($cutPlanMaster->order_data)->pluck('os_order_id')->unique()->filter()->values()->all();

            if($laysheet->status != 2)
            {
                $bundleMaster = BundleCutMaster::where('st_marker_id',$laysheet->cpms_id)->first();
                if(!$bundleMaster)
                {
                    return response()->json(['status' => 'error', 'message' => 'Generate bundle record first!']);
                }
                if($bundleMaster->bundle_category == 1)
                {
                    $bundle_data = DB::table('mbm_production.bundle_cut_size')
                    ->where('bcm_id',$bundleMaster->id)
                    ->selectRaw("SUM(bundle_qty) as qty,size_no,po_id,CONCAT_WS('_',po_id,size_no) as gkey")
                    ->groupBy('size_no','po_id')
                    ->get()
                    ->groupBy('po_id');
                }else{
                    $bundle_data = collect(DB::table("mbm_production.bundle_cut_size_shade")
                    ->where('bcm_id',$bundleMaster->id)
                    ->selectRaw("po_info")
                    ->orderBy('id','asc')
                    ->get())->map(function($q){
                        return json_decode($q->po_info,true);
                    })->flatMap(function ($item) {
                        return $item;
                    })->groupBy('po_id');
                }

                $po_ids = $bundle_data->keys()->all();

                $history = $laysheet->history;
                $history[] = (Object)[
                    'status' => (String) $status,
                    'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
                    'message' => $status == 2 ? 'Approved' : 'Rejected',
                    'remarks' => '',
                    'notified' => null,
                    'date' => date('d-M-Y h:i:s A')
                ];
                $laysheet->status = $status;
                $laysheet->causer_id = auth()->user()->id;
                $laysheet->history = $history;
                $laysheet->save();

                if($laysheet->status == 2)
                {
                    //Fetch PO Order,Style,Color Information
                    if(count($os_order_ids) > 0)
                    {
                        $purchaseOrders = DB::table('mbm_os.os_order_color as osc')
                            ->join('mr_purchase_order as po','osc.po_id','po.po_id')
                            ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
                            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                            ->join('mr_material_color as mmc','osc.clr_id','mmc.clr_id')
                            ->whereIn('osc.os_order_id',$os_order_ids)
                            ->whereIn('osc.po_id',$po_ids)
                             ->selectRaw("osc.po_id,osc.po_no,o.order_id,osc.os_order_code as order_code,s.stl_id,osc.style as stl_no,mmc.clr_id,osc.clr_qty as po_qty,o.unit_id,
                        CASE WHEN o.mr_buyer_b_id = 68 THEN CONCAT_WS(' | ',mmc.clr_name,mmc.clr_addt_name) ELSE mmc.clr_name END as clr_name,osc.os_order_id")
                            ->get()
                            ->keyBy('po_id');
                    }else{
                        $purchaseOrders = DB::table('mr_purchase_order as p')
                        ->join('mr_order_entry as o','p.mr_order_entry_order_id','o.order_id')
                        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                        ->join('mr_material_color as c','p.clr_id','c.clr_id')
                        ->selectRaw("p.po_id,p.po_no,o.order_id,o.order_code,s.stl_id,s.stl_no,c.clr_id,p.po_qty,o.unit_id,
                        CASE WHEN o.mr_buyer_b_id = 68 THEN CONCAT_WS(' | ',c.clr_name,c.clr_addt_name) ELSE c.clr_name END as clr_name,null as os_order_id")
                        ->whereIn('p.po_id',$po_ids)
                        ->get()
                        ->keyBy('po_id');
                    }

                    $prod_unit_id = $laysheet->unit_id;
                    $prod_date    = $laysheet->laysheet_date;

                    $hr_line = DB::table('hr_line')->where([['hr_line_unit_id',$prod_unit_id],['opr_id',1]])->first();
                    $line_target = DB::table('pt_sewing_daily_line_targets')->where([
                        'hr_unit_id' => $prod_unit_id,
                        'production_date' => $prod_date,
                        'opr_id' => 1 //1=Cutting
                    ])
                    ->lockForUpdate()
                    ->first();

                    if(!$line_target)
                    {
                        $line_target_id = DB::table('pt_sewing_daily_line_targets')->insertGetId([
                            'hr_unit_id' => $prod_unit_id,
                            'hr_floor_id' => $hr_line->hr_line_floor_id,
                            'hr_line_id' => $hr_line->hr_line_id,
                            'production_date' => $prod_date,
                            'hour' => 0,
                            'target_qty' => 0,
                            'number_worker' => 0,
                            'plan_target' => 0,
                            'monthly_target' => 0,
                            'created_by' => auth()->user()->id,
                            'updated_by' => auth()->user()->id,
                            'created_at' => date('Y-m-d H:i:s'),
                            'updated_at' => date('Y-m-d H:i:s'),
                            'opr_id' => 1,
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


                    $total_production_qty = 0;
                    // dd($bundle_data);
                    foreach ($bundle_data as $po_id => $po) {
                        $cut_qty = 0;
                        //Daily Production Data Insert/Update
                        $order_id   = $purchaseOrders[$po_id]->order_id;
                        $os_order_id   = $purchaseOrders[$po_id]->os_order_id;
                        $order_code = $purchaseOrders[$po_id]->order_code;
                        $stl_id     = $purchaseOrders[$po_id]->stl_id;
                        $stl_no     = $purchaseOrders[$po_id]->stl_no;
                        $clr_id     = $purchaseOrders[$po_id]->clr_id;
                        $clr_name   = $purchaseOrders[$po_id]->clr_name;
                        $po_qty     = $purchaseOrders[$po_id]->po_qty;
                        $dproduction = DailyProduction::where([
                            'pt_daily_line_target_id' => $line_target_id,
                            'prod_unit_id' => $prod_unit_id,
                            'stl_id' => $stl_id,
                            'order_id' => $order_id,
                            'os_order_id' => $os_order_id,
                            'mr_operation_type_id' => 1,
                            'po_id' => $po_id,
                            'clr_id' => $clr_id,
                            'status' =>  'Out',
                            'prod_date' => $prod_date
                        ])->lockForUpdate()->first();
                        $cut_qty = $po->sum('qty');

                        if($dproduction)
                        {
                            $newProdQty = $dproduction->prod_qty + $cut_qty;
                            $cutting_history = $dproduction->cutting_history ? json_decode($dproduction->cutting_history) : [];

                            $cutting_history[] = [
                                'laysheet_code' => 'LS-'.$id,
                                'po_id' => $po_id,
                                'cut_qty' => $cut_qty,
                                'prev_qty' => $dproduction->prod_qty,
                                'new_qty' => $newProdQty,
                                'laysheet_date' => date('d-M-Y',strtotime($laysheet->laysheet_date)),
                                'status' => 'Updated',
                                'author' => auth()->user()->name,
                                'datetime' => date('d-M-Y h:i:s A')
                            ];

                            $dproduction->prod_qty = $newProdQty;
                            $dproduction->updated_by = auth()->user()->id;
                            $dproduction->updated_at = date('Y-m-d H:i:s');
                            $dproduction->cutting_history = json_encode($cutting_history);
                            $result = $dproduction->save();
                            if($result)
                            {
                                $total_production_qty += $cut_qty;
                            }
                        }else{
                            $cutting_history = [];
                            $cutting_history[] = [
                                'laysheet_code' => 'LS-'.$id,
                                'po_id' => $po_id,
                                'cut_qty' => $cut_qty,
                                'prev_qty' => 0,
                                'new_qty' => $cut_qty,
                                'laysheet_date' => date('d-M-Y',strtotime($laysheet->laysheet_date)),
                                'status' => 'Created',
                                'author' => auth()->user()->name,
                                'datetime' => date('d-M-Y h:i:s A')
                            ];

                            $daily_production = [
                                'pt_daily_line_target_id' => $line_target_id,
                                'hr_unit_id' => $purchaseOrders[$po_id]->unit_id,
                                'stl_id' => $stl_id,
                                'order_id' => $order_id,
                                'os_order_id' => $os_order_id,
                                'mr_operation_type_id' => 1,
                                'po_id' => $po_id,
                                'clr_id' => $clr_id,
                                'clr_qty' => $po_qty,
                                'prod_qty' => $cut_qty ?? 0,
                                'defect_qty' => 0,
                                'reject_qty' => 0,
                                'status' => 'Out',
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s'),
                                'prod_date' => $prod_date,
                                'prod_unit_id' => $prod_unit_id,
                                'total_plan_target' => 0,
                                'e_stl_no' => $stl_no,
                                'e_order_code' => $order_code,
                                'e_po_no' => $purchaseOrders[$po_id]->po_no,
                                'e_clr_name' => $clr_name,
                                'cutting_history' => json_encode($cutting_history)
                            ];

                            $dproduction = DailyProduction::create($daily_production);
                            if($dproduction)
                            {
                                $total_production_qty += $cut_qty ?? 0;
                            }
                        }

                    }

                    if((int) $total_production_qty == (int) $laysheet->total_fabric_cutting_qty)
                    {
                        // get po wise production and cut plan qty
                        // Fetch plan quantity (sum by PO)
                        $planPoQty = DB::table('mbm_production.cut_plan_po_size')
                            ->select('po_id', DB::raw('SUM(size_extra_qty) as po_plan_qty'))
                            ->whereIn('po_id', $po_ids)
                            ->groupBy('po_id');
                        $achievePoQty = DB::table('daily_productions')
                            ->select('po_id', DB::raw('SUM(prod_qty) as po_achieve_qty'))
                            ->whereIn('po_id', $po_ids)
                            ->where([
                                ['mr_operation_type_id', 1],
                                ['status', 'Out']
                            ])
                            ->groupBy('po_id');

                        // Join and compare directly
                        $closedPos = DB::query()
                            ->fromSub($planPoQty, 'plan')
                            ->leftJoinSub($achievePoQty, 'achieve', fn($join) => $join->on('plan.po_id', '=', 'achieve.po_id'))
                            ->whereRaw('COALESCE(achieve.po_achieve_qty, 0) >= COALESCE(plan.po_plan_qty, 0)')
                            ->pluck('plan.po_id')
                            ->toArray();
                        if ($closedPos) {
                            DB::table('mr_purchase_order')
                                ->whereIn('po_id', $closedPos)
                                ->update(['cutting_status' => 2]);
                        }
                        //
                        DB::commit();
                        $data['status'] = 'success';
                        $data['message'] = 'Status updated successfully';
                    }else{
                        DB::rollBack();
                        $data['message'] = "Bundle record is {$total_production_qty} and laysheet cut qty is {$laysheet->total_fabric_cutting_qty} which is mismatched";
                    }
                }else{
                    DB::rollBack();
                    $data['message'] = 'Failed to update status';
                }
            }else{
                $data['message'] = 'Laysheet already approved';
            }

        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function show(int $id)
    {
        $laysheet = Laysheet::with(['cut_plan','cut_plan_marker','cut_plan_marker_statement','rolls'])->findOrFail($id);
        $laysheet->total_fabric_qty = collect($laysheet->rolls)->groupBy('roll_no')->map(function($q){
            return $q->first()->qty;
        })->sum();
        return response()->json($laysheet);
    }

    public function update(int $id,Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            if(collect($request->rolls)->where('used_qty','<=',0)->count() > 0)
            {
                $data['message'] = 'রোল ব্যবহৃত পরিমাণ শূন্য হতে পারবে না।';
                return response()->json($data);
            }
            $end_time   = date('H:i:s',strtotime($request->end_time));
            $shrinkage_group = array_unique(array_column($request->rolls, 'shrinkage_group'));
            $currentShade = '';
            $totalLay = 0;
            $shades = [];
            $rolls = $request->rolls;

            if($request->shade_type == 1)
            {
                $rolls = array_reverse($request->rolls);
            }

            foreach ($rolls as $item) {
                if ($item['shade'] !== $currentShade) {
                    if ($currentShade !== '') {
                        $shades[] = [
                            'shade_no' => $currentShade,
                            'shade_qty' => $totalLay,
                            "shade_remarks"=> null,
                            "initial_status"=> 0,
                            "initial_sizes"=> []
                        ];
                    }
                    $currentShade = $item['shade'];
                    $totalLay = 0;
                }
                $totalLay += $item['lay'];
            }
            if ($currentShade !== '') {
                $shades[] = [
                    'shade_no' => $currentShade,
                    'shade_qty' => $totalLay,
                    "shade_remarks"=> null,
                    "initial_status"=> 0,
                    "initial_sizes"=> []
                ];
            }

            // $cutPlanMarker = CutPlanMarker::find($request->cp_marker_id);
            // $cutPlanMarkerStatement = CutPlanMarkerStatement::find($request->cpms_id);
            $cutPlanMarker = CutPlanMarker::where('id', $request->cp_marker_id)
                ->lockForUpdate()
                ->first();

            $cutPlanMarkerStatement = CutPlanMarkerStatement::where('id', $request->cpms_id)
                ->lockForUpdate()
                ->first();
            if($cutPlanMarkerStatement->lock_status == 1)
            {
                $markerStatemtnData = [
                    'shrinkage' => implode('+',$shrinkage_group),
                    'st_shade' => implode(',',collect($rolls)->pluck('shade')->unique()->all()),
                    'st_date' => $request->laysheet_date,
                    'st_cut_date' => $request->laysheet_date,
                    'st_marker_cw' => $request->marker_width,
                    'st_yds' => $request->lay_length_yds,
                    'st_inches' => $request->lay_length_inch,
                    'st_net_yds' => $request->total_fabric_used_qty,
                    'st_net_yds_extra' => ceil($request->total_fabric_used_qty + ($request->total_fabric_used_qty * 0.02)),
                    'st_m_eff' => $request->marker_efficiency,
                    'st_pattern' => $request->pattern_group,
                    'st_sg' => implode('+',collect($request->sg_group)->sort()->all()),
                    'laysheet_status' => 1,
                    'st_remarks' => $request->remarks
                ];
            }else{
                $markerStatemtnData = [
                    'shrinkage' => implode('+',$shrinkage_group),
                    'shades' => json_encode($shades),
                    'st_shade' => implode(',',collect($rolls)->pluck('shade')->unique()->all()),
                    'st_total_plies' => $request->total_lay,
                    'st_date' => $request->laysheet_date,
                    'st_cut_date' => $request->laysheet_date,
                    'st_total_item_qty' => $cutPlanMarker->total_cut_qty * $request->total_lay,
                    'st_marker_cw' => $request->marker_width,
                    'st_yds' => $request->lay_length_yds,
                    'st_inches' => $request->lay_length_inch,
                    'st_net_yds' => $request->total_fabric_used_qty,
                    'st_net_yds_extra' => ceil($request->total_fabric_used_qty + ($request->total_fabric_used_qty * 0.02)),
                    'st_m_eff' => $request->marker_efficiency,
                    'st_pattern' => $request->pattern_group,
                    'st_sg' => implode('+',collect($request->sg_group)->sort()->all()),
                    'laysheet_status' => 1,
                    'st_remarks' => $request->remarks
                ];
            }


            $cutPlanMarkerStatement->update($markerStatemtnData);

            $markerTotalUsedPlies = CutPlanMarkerStatement::where('cp_marker_id',$request->cp_marker_id)->sum('st_total_plies');
            $cutPlanMarker->update(['used_plies'=>$markerTotalUsedPlies]);


            $laysheet = Laysheet::with('rolls')->findOrFail($request->id);
            $previousRolls = collect($laysheet->rolls)->pluck('id')->unique()->toArray();
            $newRolls = collect($request->rolls)->pluck('id')->unique()->toArray();
            $removedRolls = array_diff($previousRolls,$newRolls);

            $laysheet->update(collect($request->all())->except([
                "table_no","marker_no","cut_no","cp_table_id","cp_table_width", "st_ls", "po_no","start_time","end_time","rolls",
                "marker_sizes","marker_total_plies","marker_total_cut_qty","st_total_plies","cpms_id2"
            ])->merge([
            'end_time'=> $end_time,'total_cut_qty' => $cutPlanMarker->total_cut_qty,
            'total_fabric_cutting_qty' => $cutPlanMarkerStatement->st_total_item_qty,'updated_by'=>auth()->user()->id])->all());
            if($laysheet)
            {
                $prevRolls = collect($laysheet->rolls)->pluck('roll_no')->unique()->toArray();
                StIssueRoll::whereIn('roll_no',$prevRolls)->update(['laysheet_status' => 0]);
                //Update remove rolls information
                if(count($removedRolls) > 0)
                {
                    $removeRollNo = LaysheetRoll::whereIn('id',$removedRolls)->where('ls_id',$request->id)->distinct()->pluck('roll_no')->toArray();
                    LaysheetRoll::whereIn('id',$removedRolls)->where('ls_id',$request->id)->delete();
                    $laysheetRemoveRoll = collect(LaysheetRoll::whereIn('roll_no',$removeRollNo)->orderBy('id','asc')->get())->groupBy('roll_no')->map(function($q){
                        return $q->last()->remaining_qty;
                    })->toArray();

                    $st_inv_roll = StInventory::whereIn('roll',$removeRollNo)->selectRaw('id,roll,qty,laysheet_status,laysheet_remaining_qty')->lockForUpdate()->get();
                    foreach ($st_inv_roll as $inv) {
                        $remaining = $laysheetRemoveRoll[$inv->roll] ?? 0;
                        $inv->update([
                            'laysheet_status'        => isset($laysheetRemoveRoll[$inv->roll]) ? 1 : 0,
                            'laysheet_remaining_qty' => isset($laysheetRemoveRoll[$inv->roll] ) ? $laysheetRemoveRoll[$inv->roll] : null,
                        ]);
                    }
                    StIssueRoll::whereIn('roll_no',$removeRollNo)->update(['laysheet_status' => 0]);
                }
                // dd($request->rolls);
                $datetime = date('Y-m-d H:i:s');
                foreach ($request->rolls as $value) {
                    // dd($value);
                    if(isset($value['id']) && !empty($value['id']))
                    {
                        LaysheetRoll::findOrFail($value['id'])->update(collect($value)->except(['id','ls_id','total_lay','created_at','updated_at', 'avg_consumption','roll_using_by','temp_stage'])->merge(['created_at' => $datetime,'updated_at' => $datetime])->all());
                    }else{
                        LaysheetRoll::create(collect($value)->except(['total_lay', 'avg_consumption','roll_using_by','temp_stage'])->merge(['ls_id' => $laysheet->id,'created_at' => $datetime,'updated_at' => $datetime])->all());
                    }
                    
                }

                //All Current Roll Information Update
                $rollNo = collect($request->rolls)->pluck('roll_no')->unique()->filter()->toArray();
                $laysheetRoll = collect(LaysheetRoll::whereIn('roll_no',$rollNo)->orderBy('id','asc')->get())->groupBy('roll_no')->map(function($q){
                    return $q->last()->remaining_qty;
                })->toArray();

                $st_inv_roll = StInventory::whereIn('roll',$rollNo)->selectRaw('id,roll,qty,laysheet_status,laysheet_remaining_qty')->lockForUpdate()->get();
                foreach ($st_inv_roll as $inv) {
                    $remaining = $laysheetRoll[$inv->roll] ?? 0;
                    $inv->update([
                        'laysheet_status'        => 1,
                        'laysheet_remaining_qty' => $remaining > 0 ? $remaining : 0,
                    ]);
                }
                StIssueRoll::whereIn('roll_no',$rollNo)->update(['laysheet_status' => 1]);
               TempLaysheetRolls::whereIn('roll_no',$rollNo)->delete();
                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'Laysheet data updated successfully';
            }else{
                $data['message'] = 'Failed to update data';
            }

        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function panelReplacementSheet(int $id)
    {
        $laysheet = Laysheet::findOrFail($id);
        $bundleCut = BundleCutMaster::where('st_marker_id',$laysheet->cpms_id)->first();
        if($bundleCut)
        {
            $direction = $laysheet->shade_type == 1 ? 'desc' : 'asc';
            $lay = 0;
            $rolls = DB::table('mbm_production.laysheet_rolls as r')
            ->leftJoin('mbm_store_inventory.st_inventory as si','r.roll_no','si.roll')
            ->selectRaw("r.id,r.roll_no,r.shade,lay,r.shrinkage_group,r.used_qty,r.remaining_qty,
            COALESCE(si.laysheet_remaining_qty,si.qty) as stock_qty,r.extra_roll_no,r.extra_roll_qty,r.part,
            r.extra_roll_remaining_qty,r.replaced_qty as total_replaced_qty,r.size_data,r.defect_panel as total_defect_panel")
            ->where('ls_id',$id)
            ->orderBy('id',$direction)
            ->get()->map(function($q) use (&$lay){
                $lay = $q->lay + $lay;
                $q->pcs = $lay;
                return $q;
            });

            $jsonResponse   = $this->cutPlanMarkerSizeRatio($laysheet->cpm_id,$laysheet->cp_marker_id);
            $cut_plan_data  = $jsonResponse->getData(true);
            $marker_sizes   = collect($cut_plan_data['marker_sizes'])->where('cut_qty','>',0)->values()->sortBy('size_index')->all();

            $sizes = [];
            foreach($marker_sizes as $size)
            {
                for ($i=0; $i < $size['cut_qty']; $i++) {
                    $sizes[] = $size['size_no'];
                }
            }
            $start_point = $bundleCut->start_no;
            $roll_size_data = [];
            $start = $start_point;
            foreach ($sizes as $sk => $size) {
                foreach ($rolls as $roll) {
                    $end = $start+($roll->lay-1);
                    if(!isset($roll_size_data[$roll->roll_no]))
                    {
                        $roll_size_data[$roll->roll_no]['id']  = $roll->id;
                        $roll_size_data[$roll->roll_no]['roll_no']  = $roll->roll_no;
                        $roll_size_data[$roll->roll_no]['shade'] = $roll->shade;
                        $roll_size_data[$roll->roll_no]['shrinkage'] = $roll->shrinkage_group;
                        $roll_size_data[$roll->roll_no]['lay']   = $roll->lay;
                        $roll_size_data[$roll->roll_no]['pcs']   = $roll->pcs;
                        $roll_size_data[$roll->roll_no]['used_qty']   = $roll->used_qty;
                        $roll_size_data[$roll->roll_no]['remaining_qty']   = $roll->remaining_qty;

                        $roll_size_data[$roll->roll_no]['stock_qty']   = $roll->stock_qty;

                        $roll_size_data[$roll->roll_no]['total_replaced_qty']   = $roll->total_replaced_qty ?? null;
                        $roll_size_data[$roll->roll_no]['extra_roll_no']   = $roll->extra_roll_no ?? null;
                        $roll_size_data[$roll->roll_no]['extra_roll_qty']   = $roll->extra_roll_qty ?? 0;
                        $roll_size_data[$roll->roll_no]['replaced_qty']   = null;
                        $roll_size_data[$roll->roll_no]['part_name']   = $roll->part ?? null;
                        $roll_size_data[$roll->roll_no]['total_defect_panel']   = $roll->total_defect_panel ?? null;
                        $roll_size_data[$roll->roll_no]['inch_qty']   = null;
                        $roll_size_data[$roll->roll_no]['defect_panel']   = $roll->defect_panel ?? null;
                    }
                    $roll_size = $roll->size_data ? json_decode($roll->size_data) : [];
                    $roll_size_data[$roll->roll_no]['sizes'][$sk]['start'] = $start;
                    $roll_size_data[$roll->roll_no]['sizes'][$sk]['end']   = $end;
                    $roll_size_data[$roll->roll_no]['sizes'][$sk]['size']   = $size;
                    $roll_size_data[$roll->roll_no]['sizes'][$sk]['size_index']   = $sk;
                    $roll_size_data[$roll->roll_no]['sizes'][$sk]['flag']   = isset($roll_size[0]) ? ($start >= $roll_size[0]->start && $end <= $roll_size[0]->end ? true : false) : false;
                    $start = $end+1;
                }
            }

            $data = [
                'sizes' => $sizes,
                'roll_size' => array_values($roll_size_data)
            ];
        }else{
            $data = [
                'sizes' => [],
                'roll_size' => []
            ];
        }

        return response()->json($data);
    }

    public function partReplacement(int $id)
    {
        $laysheet = Laysheet::with('cut_plan')->findOrFail($id);
        $bundleParts = BundlePart::where('stl_id',$laysheet->cut_plan->stl_id)->get();
        $parts = [];
        $total_parts = 0;
        if(!$bundleParts->isEmpty())
        {
            $parts = $bundleParts->where('panel_replacement',1)->count() > 0 ?  $bundleParts->pluck('name')->toArray() :  $bundleParts->pluck('name')->toArray();
            $total_parts = $bundleParts->where('panel_replacement',1)->count();
        }
        $total_panel = $laysheet->total_fabric_cutting_qty * $total_parts;
        $jsonResponse   = $this->panelReplacementSheet($id);
        $panelSheet  = $jsonResponse->getData(true);
        $shades = collect($panelSheet['roll_size'])->pluck('shade')->unique()->values()->all();
        return response()->json(compact('parts','panelSheet','shades','total_panel'));
    }

    public function updatePartReplacementData(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            // dd($request->all());
            if($this->code == null)
            {
                $this->code = $request->code;
            }elseif($this->code == $request->code){
                $data['message'] = 'Double form submission not allowed';
                return response()->json($data);
            }
            $layRoll = LaysheetRoll::findOrFail($request->id);
            if(!$layRoll)
            {
                $data['message'] = 'No laysheet roll information found for this roll';
                return response()->json($data);
            }
            $part_replace_history = $layRoll->part_replace_history ?? [];
            $part_replace_history[] = [
                'operation_type' => $request->type,
                'roll_no' => $request->extra_roll_no,
                'roll_qty' => $request->extra_roll_qty,
                'inch_qty' => $request->inch_qty,
                'replaced_qty' => $request->replaced_qty,
                'defect_panel' => $request->defect_panel,
                'part' => $request->part,
                'author' => auth()->user()->name,
                'date_time' => date('d-M-Y h:i A')
            ];
            if($request->type == 'plus')
            {
                $layRoll->replaced_qty = ($layRoll->replaced_qty ?? 0) + $request->replaced_qty;
                $layRoll->defect_panel = ($layRoll->defect_panel ?? 0) + $request->defect_panel;
            }else{
                $layRoll->replaced_qty = ($layRoll->replaced_qty ?? 0) - $request->replaced_qty;
                $layRoll->defect_panel = ($layRoll->defect_panel ?? 0) - $request->defect_panel;
            }
            $part_name = $layRoll->part ? explode(',',$layRoll->part) : [];
            $part_name = array_unique(array_merge($part_name,$request->part));
            $layRoll->total_panel = $layRoll->total_fabric_cutting_qty * count($part_name);
            $layRoll->part = implode(',',$part_name);
            
            $layRoll->part_replace_history = $part_replace_history;
            if($layRoll->save())
            {
                $roll_info = StInventory::where('roll',$request->extra_roll_no)->first();
                if(!$roll_info)
                {
                     DB::rollBack();
                    $data['message'] = 'No roll information found for this roll in store module';
                    return response()->json($data);
                }
                if(($roll_info->laysheet_remaining_qty < $request->replaced_qty) && $request->type == 'plus')
                {
                    DB::rollBack();
                    $data['message'] = 'This roll end bit qty '.$roll_info->laysheet_remaining_qty.' is less then part replaced qty '.$request->replaced_qty;
                    return response()->json($data);
                }
                if($request->type == 'plus')
                {
                    $roll_info->laysheet_remaining_qty = $roll_info->laysheet_remaining_qty - $request->replaced_qty;
                }else{
                    $roll_info->laysheet_remaining_qty = $roll_info->laysheet_remaining_qty + $request->replaced_qty;
                }

                $laysheet = Laysheet::findOrFail($request->laysheet_id);
                $part_name = $laysheet->part ? explode(',',$laysheet->part) : [];
                $part_name = array_unique(array_merge($part_name,$request->part));
                $laysheet->total_panel = $laysheet->total_fabric_cutting_qty * count($part_name);
                $laysheet->part = implode(',',$part_name);
                if($request->type == 'plus')
                {
                    $laysheet->replaced_qty = ($laysheet->replaced_qty ?? 0) + $request->replaced_qty;
                    $laysheet->defect_panel = ($laysheet->defect_panel ?? 0) + $request->defect_panel;
                }else{
                    $laysheet->replaced_qty = ($laysheet->replaced_qty ?? 0) - $request->replaced_qty;
                    $laysheet->defect_panel = ($laysheet->defect_panel ?? 0) - $request->defect_panel;
                }
        
                if($roll_info->save() && $laysheet->save())
                {
                    DB::commit();
                    $this->code = null;
                    $data['roll_qty'] = $roll_info->laysheet_remaining_qty;
                    $data['total_panel'] = $laysheet->total_panel;
                    $data['defect_panel'] = $laysheet->defect_panel;
                    $data['defect_pct'] = $laysheet->total_panel > 0 ? number_format(($laysheet->defect_panel/$laysheet->total_panel)*100,2,'.','') : 0;
                    $data['status'] = 'success';
                    $data['message'] = 'Part replacement data has been saved';
                }else{
                    DB::rollBack();
                    $data['message'] = 'Failed to save part replacement data';
                }
            }
            // $input = [];
            // $input['date'] = date('Y-m-d');
            // $input['time'] = date('H:i:s');
            // $input['replaced_by'] = auth()->user()->id;
            // $input['part'] = $request->part;
            // $rolls = collect($request->rolls)->where('replaced_qty' ,'>',0);
            // $input['rolls'] = $rolls;
            // $input['replaced_qty'] = $rolls->sum('replaced_qty');
            // $laysheet = Laysheet::findOrFail($request->id);
            // $laysheet->defect_panel = ($laysheet->defect_panel ?? 0) + $request->defect_panel;
            // $part_replace_history = $laysheet->part_replace_history ? json_decode($laysheet->part_replace_history) : [];
            // $part_replace_history[] = $input;
            // $laysheet->part_replace_history = json_encode($part_replace_history);
            // $laysheet->save();
            // $roll_update = 0;
            // if(count($rolls) > 0)
            // {
            //     foreach ($rolls as $key => $value) {
            //         $roll = LaysheetRoll::findOrFail($value['id']);
            //         if($roll)
            //         {
            //             $result = $roll->update([
            //                 'extra_roll_no' => $value['extra_roll_no'],
            //                 'extra_roll_qty' => $value['extra_roll_qty'],
            //                 'extra_roll_remaining_qty' => !empty($value['extra_roll_no']) ? ($value['extra_roll_qty'] - $value['replaced_qty']) : null,
            //                 'replaced_qty' => ($roll->replaced_qty??0) + $value['replaced_qty'],
            //                 'stock_qty' => $value['stock_qty'],
            //                 'stock_remaining_qty' => !$value['extra_roll_no'] ? ($value['stock_qty'] - $value['replaced_qty']) : null,
            //                 'replaced_by' => auth()->user()->id,
            //                 'replace_date' => date('Y-m-d H:i:s'),
            //                 'size_data' => json_encode($value['sizes'])
            //             ]);
            //             if($result)
            //             {
            //                 if(!empty($value['extra_roll_no']))
            //                 {
            //                     $updateRoll = StInventory::where('roll',$value['extra_roll_no'])->first();
            //                     if($updateRoll)
            //                     {
            //                         $updateRoll->laysheet_remaining_qty =  $value['extra_roll_qty'] - $value['replaced_qty'];
            //                         $updateRoll->save();
            //                         $roll_update++;
            //                     }
            //                 }else{
            //                     $updateRoll = StInventory::where('roll',$value['roll_no'])->first();
            //                     if($updateRoll)
            //                     {
            //                         $updateRoll->laysheet_remaining_qty =  $value['stock_qty'] - $value['replaced_qty'];
            //                         $updateRoll->laysheet_status = 1;
            //                         $updateRoll->save();
            //                         $roll_update++;
            //                     }
            //                 }
            //             }
            //         }
            //     }
            // }else{
            //     DB::rollBack();
            //     $data['message'] = 'Rolls reqpalced qty is required';
            // }

            // if(count($rolls) == $roll_update)
            // {
            //     DB::commit();
            //     $data['status'] = 'success';
            //     $data['message'] = 'Part replaced succussfully';
            // }else{
            //     DB::rollBack();
            //     $data['message'] = 'Failed to replace part';
            // }


        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
         
        return response()->json($data);
    }

    public function laysheetDateChange(Request $request)
    {
        $data['status'] = 'error';
        try {
            $laysheet       = Laysheet::findOrFail($request->id);
            if($laysheet)
            {
                if($laysheet->laysheet_date != $request->laysheet_date)
                {
                    $laysheet->laysheet_date = $request->laysheet_date;
                    $laysheet->updated_by = auth()->user()->id;
                    if($laysheet->update())
                    {
                        $data['status'] = 'success';
                        $data['message'] = 'Laysheet date changed';
                    }else{
                        $data['message'] = 'Failed to change date';
                    }
                }else{
                    $data['message'] = 'Laysheet date is same';
                }
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);

    }

    public function po_size_wise_cutting($cpm_id,$cpms_id)
    {

        $po_id = DB::table('mbm_production.cut_plan_po_size')
        ->where([['cpm_id',$cpm_id]])
        ->distinct()
        ->pluck('po_id')
        ->toArray();

        $po_data = DB::table('mr_purchase_order as po')
        ->join('mr_material_color as c','po.clr_id','c.clr_id')
        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->join('mr_country as mc','po.po_delivery_country','mc.cnt_id')
        ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
        ->selectRaw("po.po_id,po.po_no,o.prod_unit,o.mr_buyer_b_id,CONCAT(c.clr_name,' (',c.clr_addt_name,')') as clr_name,o.order_code,s.stl_no,mc.cnt_name,b.b_name,po.po_ex_fty")
        ->whereIn('po.po_id',$po_id)
        ->get()->keyBy('po_id');


        $size_sorting = ['XXXS' => '0','XXS' => '1','XS' => '2','S' => '3','M' => '4','L' => '5','XL' => '6',
        'XXL' => '7','2XL' => '7','XXXL' => '8','3XL' => '8','CH' => '3','M' => '4','G' => '5','EG' => '6','ECH' => '7'];

        $pr_cutting_size =  DB::table('mbm_production.pr_cutting_size as pcs')
        ->join('mr_country as c','pcs.country_id','c.cnt_id')
        ->selectRaw("c.cnt_name,pcs.ref_size,pcs.digit_size,pcs.text_size")
        ->whereIn('c.cnt_name',collect($po_data)->pluck('cnt_name')->unique()->filter()->all())
        ->get();

        $po_size_list = DB::table('mr_po_size_qty as psq')
        ->join('mr_product_size as ps','psq.mr_product_size_id','ps.id')
        ->whereIn('psq.po_id',$po_id)
        ->where('psq.qty', '>', 0)
        ->selectRaw("psq.po_id,SUM(psq.qty) as qty,ps.id as size_id,REPLACE(ps.mr_product_pallete_name,'/P','') as size_no,null as inseam")
        ->groupBy('psq.po_id','ps.mr_product_pallete_name')
        ->get();

        $size_alphabet_count = collect($po_size_list)->whereIn('size_no',array_keys($size_sorting))->count();
        $size_numeric_count = collect($po_size_list)->whereNotIn('size_no',array_keys($size_sorting))->count();
        // $po_id_wise = collect($po)->keyBy('po_id');
        $pr_cutting_size = !$pr_cutting_size->isEmpty() ? collect($pr_cutting_size)->groupBy(['cnt_name','ref_size']) : [];

        if(!isset($request->size_category_flag) || $request->size_category_flag === null || $request->size_category_flag === true){
            $sizeCategory = DB::table('mbm_production.size_category')->pluck('category_name', 'size_name');
        }else{
            $sizeCategory = [];
        }

        if($size_alphabet_count >= $size_numeric_count)
        {
            $po_size_list = collect($po_size_list)->map(function($q) use ($po_data,$pr_cutting_size,$size_sorting, $sizeCategory){
                $country = $po_data[$q->po_id]->cnt_name;

                $q->size_category = $sizeCategory[$q->size_no]??'REG';
                $q->actual_size = $q->size_no;
                if(isset($pr_cutting_size[$country][$q->size_no]))
                {
                    $cnt_size = collect($pr_cutting_size[$country][$q->size_no])->whereNotNull('text_size')->values();
                    $q->size_no = isset($cnt_size[0]) ?$cnt_size[0]->text_size : $q->size_no;
                }else{
                    $q->size_no = $q->size_no;
                }

                $q->sorting_no = isset($size_sorting[$q->size_no]) ? $size_sorting[$q->size_no] : 9;
                return $q;
            })->sortBy('sorting_no');
        }else{
            $po_size_list = collect($po_size_list)->map(function($q) use ($po_data,$pr_cutting_size,$size_sorting, $sizeCategory){

                $country = $po_data[$q->po_id]->cnt_name;
                $q->size_category = $sizeCategory[$q->size_no]??'REG';
                $q->actual_size = $q->size_no;
                if(isset($pr_cutting_size[$country][$q->size_no]))
                {
                    $cnt_size = collect($pr_cutting_size[$country][$q->size_no])->whereNotNull('digit_size')->values();
                    $q->size_no = isset($cnt_size[0]) ?$cnt_size[0]->digit_size : $q->size_no;
                }else{
                    $q->size_no = $q->size_no;
                }

                if($po_data[$q->po_id]->mr_buyer_b_id == 51 && strpos($q->size_no, '/') !== false)
                {
                    $size = $q->size_no;
                    $q->ins_group = null;
                    return $q;
                }else{
                    $size = preg_split("/(\/| \?|=|X|x|-)/", $q->size_no)[0];
                }

                if(preg_match('/^\d+\s\d+$/', $q->size_no))
                {
                    $check_size = explode(" ",$q->size_no);
                    $size = $check_size[0];
                }else{
                    $check_size = preg_split("/(\/| \?|=|X|x|-)/", $q->size_no);
                }
                $check_size_integer = end($check_size);
                if (count($check_size) > 1 && is_numeric($check_size_integer)) {
                    $actual_size = preg_split("/(\/| \?|=|X|x|-)/", $q->actual_size, -1, PREG_SPLIT_DELIM_CAPTURE);
                    $q->size_no = $size;
                    $q->inseam =  $check_size_integer;
                    $q->ins_group = $q->size_category.'-'.$check_size_integer;
                    $actual_size[0] = $q->size_no;
                    $actual_size[count($actual_size) - 1] = $q->inseam;
                    $q->actual_size = implode('',$actual_size);
                }
                return $q;
            })->sortBy('size_no');
        }

        $actualSizes = collect($po_size_list)->pluck('actual_size')->unique()->filter()->values()->all();

        $bundleMaster = BundleCutMaster::where('st_marker_id',$cpms_id)->first();

        if($bundleMaster->bundle_category == 1)
        {
            $bundle_cut_size = DB::table('mbm_production.bundle_cut_size')
            ->where('bcm_id',$bundleMaster->id)
            ->selectRaw("SUM(bundle_qty) as cut_qty,size_no,po_id,CONCAT_WS('_',po_id,size_no) as gkey")
            ->groupBy('size_no','po_id')
            ->get()
            ->groupBy('gkey')->map(function($q){
                return $q->first();
            });

        }else{
            $bundle_cut_size = collect(DB::table('mbm_production.bundle_cut_size as bcs')
            ->join('mbm_production.bundle_cut_size_shade as bcss','bcss.bc_size_id','bcs.id')
            ->where('bcs.bcm_id',$bundleMaster->id)
            ->selectRaw("bcs.size_no,po_info")
            ->orderBy('bcs.id','asc')
            ->get())
            ->map(function($q){
                $po_info = json_decode($q->po_info,true);
                foreach ($po_info as &$po) {
                    $po['size_no'] = $q->size_no;
                    $po['gkey'] = $po['po_id'].'_'.$q->size_no;
                }
                return $po_info;
            })->flatMap(function ($item) {
                return $item;
            })->groupBy('gkey')->map(function($q,$gkey){
                $firstRecord = $q->first();
                return (Object)[
                    'cut_qty' => $q->sum('qty'),
                    'po_id' => $firstRecord['po_id'],
                    'size_no' => $firstRecord['size_no'],
                    'gkey' => $gkey
                ];
            });
        }
        // dd($bundle_cut_size);

        $inseams = collect($po_size_list)->pluck('inseam')->unique()->filter()->values()->all();
        $sizes = collect($po_size_list)->sortBy('size_no')->pluck('size_no')->unique()->filter()->values()->all();
        $po_size_data = [];
        $inseam_data = [];

        foreach ($po_data as $po_id => $po) {
            foreach ($sizes as $key => $size) {
                if(!isset($po_size_data[$po_id][$size]))
                {
                    $po_size_data[$po_id][$size] = [
                        'size_no' => $size,
                        'total_size_qty'   => 0,
                        'total_cut_qty'   => 0
                    ];
                    if(count($inseams) > 0)
                    {
                        $po_size_data[$po_id][$size]['inseams'] = [];
                    }
                }

                if(count($inseams) > 0)
                {
                    foreach ($inseams as $inseam) {
                        $sizeData = collect($po_size_list)->where('po_id',$po_id)->where('inseam',$inseam)->where('size_no',$size) ?? collect([]);
                        $actual_size = $sizeData->count() > 0 ?  $sizeData->pluck('actual_size')->unique()->filter()->all() : [];
                        $cuttingData = count($bundle_cut_size) > 0 ? $bundle_cut_size->where('po_id',$po_id)->whereIn('size_no',$actual_size) : collect([]);
                        if(!isset($po_size_data[$po_id][$size]['inseams'][$inseam]))
                        {
                            $po_size_data[$po_id][$size]['inseams'][$inseam] = [
                                'size_qty' => $sizeData->sum('qty'),
                                'cut_qty' => $cuttingData->sum('cut_qty'),
                            ];
                        }else{
                            $po_size_data[$po_id][$size]['inseams'][$inseam]['size_qty'] += $sizeData->sum('qty');
                            $po_size_data[$po_id][$size]['inseams'][$inseam]['cut_qty'] += $cuttingData->sum('cut_qty');
                        }
                        if(!isset($inseam_data[$po_id][$inseam]))
                        {
                            $inseam_data[$po_id][$inseam] = [
                                'size_qty' => $po_size_data[$po_id][$size]['inseams'][$inseam]['size_qty'],
                                'cut_qty' => $po_size_data[$po_id][$size]['inseams'][$inseam]['cut_qty']
                            ];
                        }else{
                            $inseam_data[$po_id][$inseam]['size_qty'] += $po_size_data[$po_id][$size]['inseams'][$inseam]['size_qty'];
                            $inseam_data[$po_id][$inseam]['cut_qty'] += $po_size_data[$po_id][$size]['inseams'][$inseam]['cut_qty'];
                        }
                    }

                }

                $poSize = collect($po_size_list)->where('po_id',$po_id)->where('size_no',$size) ?? collect([]);
                $po_actual_size = $poSize->count() > 0 ?  $poSize->pluck('actual_size')->unique()->filter()->all() : [];
                $po_size_data[$po_id][$size]['total_size_qty'] = collect($po_size_list)->where('po_id',$po_id)->where('size_no',$size)->sum('qty');
                $po_size_data[$po_id][$size]['total_cut_qty'] = count($bundle_cut_size) > 0 ?  $bundle_cut_size->where('po_id',$po_id)->whereIn('size_no',$po_actual_size)->sum('cut_qty') : 0;
            }
        }

        return response()->json(compact('po_data','inseams','sizes','po_size_data','inseam_data'));
    }

    public function marker_statement(int $id)
    {
        $marker_statements = DB::table('mbm_production.cut_plan_marker_statement as ms')
        ->join('mbm_production.cut_plan_marker as m','ms.cp_marker_id','m.id')
        ->join('mbm_production.cut_plan_master as cpm','ms.cpm_id','cpm.id')
        ->leftJoin('mbm_production.bundle_cut_master as bcm','ms.id','bcm.st_marker_id')
        ->selectRaw("ms.*,m.total_plies,m.bg_lock_status,cpm.max_bundle_size, m.cut_no, bcm.id as bundle_id, bcm.code")
        ->where('ms.id',$id)
        ->first();

        $max_bundle = DB::table('mbm_production.bundle_cut_master')->where('cpm_id',$marker_statements->cpm_id)->orderByDesc('id')->first();
        $data = (Object)[];
        if($marker_statements){
            $data = (Object)[
                'id'=>$marker_statements->id,
                'max_bundle_id'=>$max_bundle->id ?? null,
                'max_bundle_size' => $marker_statements->max_bundle_size,
                'st_marker_no' => $marker_statements->st_marker_no,
                'st_total_plies' => (int) $marker_statements->st_total_plies,
                'lock_status' => (int) $marker_statements->lock_status,
                'st_pattern' => $marker_statements->st_pattern,
                'shrinkage' => $marker_statements->shrinkage,
                'cut_no' => $marker_statements->cut_no,
                'cp_marker_id' => $marker_statements->cp_marker_id,
                'bundle_id' => $marker_statements->bundle_id,
                'code' => $marker_statements->code,
                'shades' => json_decode($marker_statements->shades) ?? [
                    [
                        "shade_no" => '',
                        "shade_qty" => '',
                        "shade_remarks" => '',
                        "initial_status" => 0,
                        "initial_sizes" => []
                    ]
                ]
            ];
        }
        return response()->json($data);
    }

    public function marker_statement_update(Request $request)
    {
        $data['status'] = 'error';
        try {
            $statement = CutPlanMarkerStatement::findOrFail($request->id);
            if($statement)
            {
                $statement->shrinkage = $request->shrinkage;
                $statement->shades = json_encode($request->shades);
                $statement->st_date = date('Y-m-d');
                if($statement->update())
                {
                    $data['status'] = 'success';
                    $data['message'] = 'Statement data saved successfully';
                }else{
                    $data['message'] = 'Failed to save!';
                }
            }else{
                $data['message'] = 'No data found!';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function barcodeScan(Request $request)
    {
        $barcode = $request->barcode;
        if (strpos($barcode, 'LS') !== false)
        {
            $barcode = str_replace("LS-", "", $barcode);
            $query = DB::table('mbm_production.laysheet as l')
            ->join('mbm_production.cut_plan_master as cpm','l.cpm_id','cpm.id')
            ->join('mbm_production.cut_plan_marker_statement as cpms','l.cpms_id','cpms.id')
            ->join('mbm_production.cut_plan_marker as cpmr','cpms.cp_marker_id','cpmr.id')
            ->join('mr_style as ms','cpm.stl_id','ms.stl_id')
            ->join('mr_season as mse','ms.mr_season_se_id','mse.se_id')
            ->leftJoin('hr_unit as u','l.unit_id','u.hr_unit_id')
            ->leftJoin('users as c','l.created_by','c.id')
            ->leftJoin('users as cc','l.causer_id','cc.id')
            ->selectRaw("cpm.order_data,cpm.clr_data,cpm.stl_id,ms.stl_no,mse.se_name,cpm.clr_qty,cpmr.marker_no,
            CONCAT_WS('',cpmr.cut_no,cpms.st_marker_no) as cut_no,u.hr_unit_short_name,u.hr_unit_name,u.hr_unit_logo,
            ms.mr_buyer_b_id,cpm.stl_description,cpm.cp_table_id,l.marker_type,
            l.id, l.unit_id, l.cpm_id,l.cp_marker_id, l.cpms_id, l.laysheet_date, l.start_time, l.end_time,
            l.marker_width, l.marker_efficiency, l.marker_length_yds, l.marker_length_inch,
            l.marker_length, l.lay_length_yds, l.lay_length_inch, l.lay_length, l.consumption,
            l.total_fabric_qty, l.total_lay, l.total_fabric_used_qty, l.total_fabric_remaining_qty,
            l.total_fabric_short_qty, l.pattern_group, l.sg_group, l.status, l.created_by,l.causer_id,c.name as creator,
            cc.name as approver,l.parimeter,l.total_cut_qty,l.total_fabric_cutting_qty,cpms.st_total_plies,l.parimeter,cpms.lock_status,l.shade_type,l.remarks")
            ->where('l.id',$barcode)
            ->first();
        }else{
            $query = DB::table('mbm_production.bundle_cut_slips as bcs')
            ->join('mbm_production.bundle_cut_master as bcm','bcs.bcm_id','bcm.id')
            ->join('mbm_production.laysheet as l',function($join){
                $join->on('l.cpm_id','=','bcm.cpm_id')->on('l.cpms_id','=','bcm.st_marker_id');
            })
            ->join('mbm_production.cut_plan_master as cpm','l.cpm_id','cpm.id')
            ->join('mbm_production.cut_plan_marker_statement as cpms','l.cpms_id','cpms.id')
            ->join('mbm_production.cut_plan_marker as cpmr','cpms.cp_marker_id','cpmr.id')
            ->join('mr_style as ms','cpm.stl_id','ms.stl_id')
            ->join('mr_season as mse','ms.mr_season_se_id','mse.se_id')
            ->leftJoin('hr_unit as u','l.unit_id','u.hr_unit_id')
            ->leftJoin('users as c','l.created_by','c.id')
            ->leftJoin('users as cc','l.causer_id','cc.id')
            ->selectRaw("cpm.order_data,cpm.clr_data,cpm.stl_id,ms.stl_no,mse.se_name,cpm.clr_qty,cpmr.marker_no,
            CONCAT_WS('',cpmr.cut_no,cpms.st_marker_no) as cut_no,u.hr_unit_short_name,u.hr_unit_name,u.hr_unit_logo,
            ms.mr_buyer_b_id,cpm.stl_description,cpm.cp_table_id,l.marker_type,
            l.id, l.unit_id, l.cpm_id,l.cp_marker_id, l.cpms_id, l.laysheet_date, l.start_time, l.end_time,
            l.marker_width, l.marker_efficiency, l.marker_length_yds, l.marker_length_inch,
            l.marker_length, l.lay_length_yds, l.lay_length_inch, l.lay_length, l.consumption,
            l.total_fabric_qty, l.total_lay, l.total_fabric_used_qty, l.total_fabric_remaining_qty,
            l.total_fabric_short_qty, l.pattern_group, l.sg_group, l.status, l.created_by,l.causer_id,c.name as creator,
            cc.name as approver,l.parimeter,l.total_cut_qty,l.total_fabric_cutting_qty,cpms.st_total_plies,l.parimeter,cpms.lock_status,l.shade_type,l.remarks")
            ->where('bcs.barcode',$barcode)
            ->first();
        }
        if($query)
        {
            $data['status'] = 'success';
            $data['value'] = $query;
        }else{
            $data['status'] = 'error';
            $data['message'] = 'No Data Found';
            $data['value'] = [];
        }
        return response()->json($data);
    }

}
