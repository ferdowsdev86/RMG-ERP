<?php
namespace App\Http\Controllers\StoreInventory;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\StoreInventory\FabricColorRoll;
use App\Models\StoreInventory\GSLChallan;
use App\Models\StoreInventory\GSLChallanRoll;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\StStocks;

class GSLChallanController extends Controller
{
    public function index() {
        return redirect('/production/newchallan/list');
        if(auth()->user()->can("GSL Challan"))
        {
            return view('store_inventory.gsl-challan.index');
        }
    }

    public function attributes()
    {
        $data['os_units'] = DB::table('mbm_os.os_units')->select('id','shortcode as unit_name','address')->get()->keyBy('id');
        $data['buyers'] = DB::table('mr_buyer')->pluck('b_name','b_id')->toArray();
        $data['user_unit_id'] = auth()->user()->employee->as_unit_id;
        $data['units'] = DB::table("hr_unit")->whereIn('hr_unit_id',[1,2,3])->select("hr_unit_id","hr_unit_short_name")->get();
        $data['approve_permission'] = auth()->user()->can('GSL Challan Approve') || auth()->user()->hasRole('Super Admin') ? true : false;
        $data['user_id'] = auth()->user()->id;
        return response()->json($data);
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbm_store_inventory.gsl_challans as gc')
        ->leftJoin('mbm_os.os_units as ou','gc.os_unit_id','ou.id')
        ->leftJoin('hr_unit as unit','gc.user_unit_id','unit.hr_unit_id')
        ->leftJoin('users as u','gc.created_by','u.id')
        ->leftJoin('users as au','gc.approved_by','au.id')
        ->selectRaw("gc.id,gc.os_unit_id,gc.user_unit_id,gc.challan_no,DATE_FORMAT(gc.challan_date,'%Y-%m-%d') as challan_date,
        DATE_FORMAT(gc.challan_date,'%d-%b-%Y %h:%i %p') as challan_datetime,gc.licence_no,
        gc.transport_name,gc.driver_name,gc.contact,gc.vehicle_no,gc.order_code,gc.style_no,
        gc.total_rolls,gc.total_roll_qty,gc.remarks,gc.created_by as creator_id,ou.shortcode as unit_name,gc.status,au.name as approved_by,gc.approved_date,
        ou.address,u.name as created_by,u.associate_id,unit.hr_unit_address,gc.clr_name,gc.art_name")
        ->when(!auth()->user()->hasRole("Super Admin") && !auth()->user()->hasRole("Top Management"),function($q){
            $q->whereIn('gc.user_unit_id',auth()->user()->unit_permissions());
        })
        ->when($request->filled('search'), function ($q) use ($request) {
            $searchValue = "%{$request->search}%";
            $q->where(function ($q) use ($searchValue) {
                $q->where('gc.challan_no', 'like', $searchValue)
                ->orWhere('gc.total_rolls', 'like', $searchValue)
                ->orWhere('gc.total_roll_qty', 'like', $searchValue)
                ->orWhere('gc.vehicle_no', 'like', $searchValue);
            });
        })
        ->when(isset($request->os_unit_id) && !empty($request->os_unit_id), function ($q) use ($request) {
            $q->where('gc.os_unit_id',$request->os_unit_id);
        })
        ->when(isset($request->challan_no) && !empty($request->challan_no), function ($q) use ($request) {
            $q->where('gc.challan_no',$request->challan_no);
        })
        ->when(isset($request->status) && !empty($request->status), function ($q) use ($request) {
            $q->where('gc.status',$request->status);
        })
        ->when(isset($request->total_roll) && !empty($request->total_roll), function ($q) use ($request) {
            $q->where('gc.total_rolls', 'like', "%".$request->total_roll."%");
        })
        ->when(isset($request->total_roll_qty) && !empty($request->total_roll_qty), function ($q) use ($request) {
            $q->where('gc.total_roll_qty', 'like', "%".$request->total_roll_qty."%");
        })
        ->when(isset($request->vehicle_no) && !empty($request->vehicle_no), function ($q) use ($request) {
            $q->where('gc.vehicle_no', 'like', "%".$request->vehicle_no."%");
        })
        ->when(isset($request->from_date) && !empty($request->from_date) && isset($request->to_date) && !empty($request->to_date), function ($q) use ($request) {
            $q->whereBetween('gc.challan_date',[$request->from_date,$request->to_date]);
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) {
            $q->orderByDesc('gc.id');
        });

        $per_page = ($request->per_page === 'All')
            ? max($query->count(), 1)
            : $request->per_page;

        $results = $query->paginate($per_page);

        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {

            $orderCodes =  implode(',',collect($request->rolls)->pluck('os_order_code')->unique()->toArray());
            $styleNo =  implode(',',collect($request->rolls)->pluck('style')->unique()->toArray());
            $clrName =  implode(',',collect($request->rolls)->pluck('clr_name')->unique()->toArray());
            $artName =  implode(',',collect($request->rolls)->pluck('art_name')->unique()->toArray());

            $gsl_challan = GSLChallan::create(collect($request->all())->except(['rolls','challan_date'])->merge([
                'order_code' => $orderCodes,
                'style_no' => $styleNo,
                'clr_name' => $clrName,
                'art_name' => $artName,
                'challan_date' => $request->challan_date.' '.date('H:i:s'),
                'created_by' => auth()->user()->id
            ])->all());
            if($gsl_challan)
            {
                $gsl_challan_rolls = [];
                $fcr_ids = [];
                $st_inv_ids = [];
                $gsl_challan_id = $gsl_challan->id;
                $date = date('Y-m-d H:i:s');
                foreach ($request->rolls as $roll) {
                    $fcr_ids[] = $roll['fcr_id'];
                    $st_inv_ids[] = $roll['st_inv_id'];
                    $gsl_challan_rolls[] = collect($roll)->except(['clr_name','clr_id'])
                    ->merge(['gc_id'=>$gsl_challan_id,'created_at' => $date])->all();
                }
                if(count($gsl_challan_rolls) > 0)
                {
                    GSLChallanRoll::insert($gsl_challan_rolls);

                    FabricColorRoll::whereIn('id',$fcr_ids)->update(['unit_id' => 16]);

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
                        StInventory::whereIn('id',$st_inv_ids)->update(['unit_id' => 16,'remaining_qty' => 0]);


                    }
                }

                $data['status'] = 'success';
                $data['message'] = 'Challan has been created successfully';
                $data['challan_no'] = $gsl_challan->challan_no;
            }else{
                $data['message'] = 'Failed to create challan!';
            }
            // dd('ok');
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function show(int $id)
    {
        $rolls = DB::table('mbm_store_inventory.gsl_challan_rolls')
        ->where('gc_id',$id)->orderBy('id')->get();
        $shrinkage_group = $rolls->groupBy('shrinkage_group')->map(function($q,$sg){
            return [
                'sg' => $sg ? $sg : '-',
                'roll' => count($q),
                'qty' => number_format($q->sum('inv_yds'),2,'.','')
            ];
        })->values()->toArray();

        return response()->json(compact('rolls','shrinkage_group'));
    }
    public function edit(int $id)
    {
        $rolls = DB::table('mbm_store_inventory.gsl_challan_rolls as gcr')
        ->leftJoin('mr_material_color as c','gcr.final_clr_id','c.clr_id')
        ->leftJoin('mr_article as a','gcr.art_id','a.id')
        ->leftJoin('mbm_store_inventory.gate_in as g','gcr.gi_id','g.id')
        ->selectRaw("gcr.*,a.art_name,g.challan_no,CASE WHEN clr_addt_name THEN CONCAT(clr_name,' (',clr_addt_name,')') ELSE clr_name END as clr_name")
        ->where('gcr.gc_id',$id)->orderBy('gcr.id')->get();
        return response()->json($rolls);
    }

    public function update(Request $request,int $id)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {

            $orderCodes =  implode(',',collect($request->rolls)->pluck('os_order_code')->unique()->toArray());
            $styleNo =  implode(',',collect($request->rolls)->pluck('style')->unique()->toArray());
            $clrName =  implode(',',collect($request->rolls)->pluck('clr_name')->unique()->toArray());
            $artName =  implode(',',collect($request->rolls)->pluck('art_name')->unique()->toArray());
            $gsl_challan = GSLChallan::find($id);

            $gsl_challan->update(collect($request->all())->only(["licence_no","transport_name","driver_name",
            "contact","vehicle_no","total_rolls","total_roll_qty"])->merge([
                'order_code' => $orderCodes,
                'style_no' => $styleNo,
                'clr_name' => $clrName,
                'art_name' => $artName,
                'updated_by' => auth()->user()->id,
            ])->all());
            if($gsl_challan)
            {
                $oldRolls = GSLChallanRoll::where('gc_id',$id)->get();
                $oldRollIds = $oldRolls->pluck('fcr_id')->all();
                $newRollIds = collect($request->rolls)->pluck('fcr_id')->all();
                $removeRollIds = array_diff($oldRollIds,$newRollIds);

                $gsl_challan_rolls = [];
                $fcr_ids = [];
                $st_inv_ids = [];
                $gsl_challan_id = $gsl_challan->id;
                $date = date('Y-m-d H:i:s');
                foreach ($request->rolls as $roll) {
                    if(!isset($roll['id']))
                    {
                        $fcr_ids[] = $roll['fcr_id'];
                        $st_inv_ids[] = $roll['st_inv_id'];
                        $gsl_challan_rolls[] = collect($roll)->except(['id','clr_name','clr_id','created_at','updated_at'])
                        ->merge(['gc_id'=>$gsl_challan_id,'created_at' => $date])->all();
                    }
                }

                if(count($gsl_challan_rolls) > 0)
                {
                    GSLChallanRoll::insert($gsl_challan_rolls);
                    FabricColorRoll::whereIn('id',$fcr_ids)->update(['unit_id' => 16]);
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
                       StInventory::whereIn('id',$st_inv_ids)->update(['unit_id' => 16,'remaining_qty' => 0]);
                    }
                }
                if(count($removeRollIds) > 0)
                {
                    $removedRollsData = $oldRolls->whereIn('fcr_id',$removeRollIds);
                    foreach ($removedRollsData as $roll) {
                        FabricColorRoll::where('id',$roll->fcr_id)->update(['unit_id' => $roll->unit_id]);
                        StInventory::where('id',$roll->st_inv_id)->update(['unit_id' => $roll->unit_id,'remaining_qty' => $roll->st_inv_remaining_qty]);
                        $stock = StInventory::where('id',$roll->st_inv_id)
                        ->selectRaw("order_id,clr_id,art_id,item_id,remaining_qty as qty,roll_stage")
                        ->first();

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
                                $stStock->qty = $stStock->qty + $stock->qty;
                            }elseif ($stock->roll_stage == 2) {
                                $stStock->stock = $stStock->stock + $stock->qty;
                            }elseif ($stock->roll_stage == 3) {
                                $stStock->leftover_qty = $stStock->leftover_qty + $stock->qty;
                            }
                            $stStock->save();
                        }


                    }
                    GSLChallanRoll::whereIn('id',$oldRolls->whereIn('fcr_id',$removeRollIds)->pluck('id')->all())->delete();
                }

                $data['status'] = 'success';
                $data['message'] = 'Challan has been udpated successfully';
            }else{
                $data['message'] = 'Failed to update challan!';
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
    public function approveStatusUpdate(Request $request)
    {
        $updated = GSLChallan::whereIn('id',$request->ids)->update([
            'status' => 2,
            'approved_by' => auth()->user()->id,
            'approved_date' => date('Y-m-d H:i:s')
        ]);
        if($updated)
        {
            $data['status'] = 'success';
            $data['message'] = 'Approved successfully';
        }else{
            $data['status'] = 'error';
            $data['message'] = 'Failed to Approve!';
        }
        return response()->json($data);
    }

    public function orderList(Request $request)
    {
        $orders = DB::table('mbm_os.os_orders')
        ->where(function($q) use ($request){
            $q->where('os_order_code','LIKE',"%{$request->order_code}%")
            ->orWhere('mr_order_code','LIKE',"%{$request->order_code}%");
        })
        // ->where('type','LIKE',"C%")
        ->where("os_unit_id",$request->os_unit_id)
        ->selectRaw("id,CONCAT(mr_order_code,' (',os_order_code,')') as order_code,os_order_code,style,season")
        ->get();
        return response()->json($orders);
    }

    public function rollList(Request $request)
    {

        $rolls = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
        ->leftJoin('mbm_store_inventory.st_inventory as inv','fcr.roll_no','inv.roll')
        ->leftJoin('mr_order_entry as o','fcr.order_id','o.order_id')
        ->leftJoin('mr_order_entry as gio','fcr.gi_order_id','gio.order_id')
        ->leftJoin('mbm_store_inventory.gate_in as g','fcr.gi_id','g.id')
        ->selectRaw("fcr.id as fcr_id,fcr.gi_id,fcr.unit_id,fcr.roll_no,fcr.sup_roll_no,fcr.act_yds,fcr.inv_yds,g.challan_no,COALESCE(inv.art_id,fcr.art_id) as art_id,
        COALESCE(inv.remaining_qty,fcr.act_yds,fcr.inv_yds) as transfer_qty,inv.qty as st_inv_qty,inv.remaining_qty as st_inv_remaining_qty,
        fcr.order_id,fcr.gi_order_id,fcr.aw_clr_id,fcr.gi_clr_id,COALESCE(fcr.aw_clr_id,fcr.gi_clr_id) as final_clr_id,
        COALESCE(fcr.order_id,fcr.gi_order_id) as final_order_id,null as style,COALESCE(o.mr_style_stl_id,gio.mr_style_stl_id) as stl_id,
        null as os_order_id,null as os_order_code,
        null as season,
        COALESCE(o.order_code,gio.order_code) as order_code,
        fcr.wash_shrinkage_status,fcr.fp_status,fcr.bin_id,fcr.shade,fcr.shrinkage_group,
        inv.id as st_inv_id,g.package,g.mr_buyer_b_id as buyer_id,(SELECT rfcr.roll_no FROM mbm_store_inventory.fabric_color_rolls as rfcr WHERE rfcr.id = fcr.ref_fcr_id) as ref_roll_no")
        // ->when(!empty($request->order_code), function($q) use ($request){
        //     $q->where(function($sub) use ($request){
        //         $sub->whereRaw("COALESCE(o.order_code,gio.order_code) LIKE ?", ["%".$request->order_code."%"]);
        //     });
        // })
        ->when(!empty($request->order_code), function ($q) use ($request) {
            $q->where(function ($sub) use ($request) {

                // Case 1: Match in o.order_code (PRIORITY)
                $sub->where(function ($q1) use ($request) {
                    $q1->whereNotNull('o.order_code')
                    ->where('o.order_code', 'LIKE', '%' . $request->order_code . '%');
                })

                // Case 2: Only if o.order_code not matched then search in gio.order_code if found then also check fcr.order_id = fcr.gi_order_id
                ->orWhere(function ($q2) use ($request) {
                    $q2->where(function ($checkO) {
                            $checkO->whereNull('o.order_code')
                                ->orWhereRaw('o.order_code NOT LIKE ?', ['%' . request()->order_code . '%']);
                        })
                    ->where('gio.order_code', 'LIKE', '%' . $request->order_code . '%')
                    ->whereColumn('fcr.order_id', 'fcr.gi_order_id'); 
                });

            });
        })
        ->when(!empty($request->challan_no),function($q) use ($request){
            $q->where('g.challan_no','LIKE',"%".$request->challan_no."%");
        })
        ->when(!empty($request->package),function($q) use ($request){
            $q->where('g.package','LIKE',"%".$request->package."%");
        })
        ->when(!empty($request->roll_no),function($q) use ($request){
            $q->where('fcr.roll_no','LIKE',"%".$request->roll_no."%");
        })
        ->when(!empty($request->sup_roll_no),function($q) use ($request){
            $q->where('fcr.sup_roll_no','LIKE',"%".$request->sup_roll_no."%");
        })
        ->when(!empty($request->unit_id),function($q) use ($request){
            $q->where('fcr.unit_id',$request->unit_id);
        })
        ->where('fcr.roll_type','<>',4)
        ->where('g.packing_status',2)
        ->whereNotNull('fcr.art_id')
        ->orderBy('roll_no','asc')
        ->get();
        $clr_name = $request->input('clr_name', null);
        $articleIds = $rolls->pluck('art_id')->unique()->all();
        $colorIds = $rolls->pluck('final_clr_id')->unique()->all();
        $stl_ids = $rolls->pluck('stl_id')->unique()->all();
        $styles = DB::table('mr_style')->whereIn('stl_id',$stl_ids)->pluck("stl_no","stl_id")->toArray();
        $articles = DB::table('mr_article')->whereIn('id',$articleIds)->pluck("art_name","id")->toArray();
        $colors = DB::table('mr_material_color')->whereIn('clr_id',$colorIds)->selectRaw("clr_id,CASE WHEN clr_addt_name THEN CONCAT(clr_name,' (',clr_addt_name,')') ELSE clr_name END as clr_name")->get()->keyBy('clr_id');
        $rolls = $rolls->unique('roll_no')->where('transfer_qty','>',0)->map(function($q) use ($colors, $articles,$styles){
            $q->clr_name = $colors[$q->final_clr_id]->clr_name ?? null;
            $q->inv_mtr = number_format($q->transfer_qty * 0.9144,2,'.','');
            $q->art_name =  $articles[$q->art_id] ?? null;
            $q->stl_no =  $styles[$q->stl_id] ?? null;
            $q->transfer_qty = round($q->transfer_qty,2);
            $q->actual_qty = $q->transfer_qty;
            return $q;
        });
        if (!empty($clr_name)) {
            $rolls = $rolls->filter(function ($q) use ($clr_name) {
                return stripos($q->clr_name, $clr_name) !== false;
            });
        }
        $rolls = $rolls->sortBy('clr_id')->values();
        return response()->json($rolls);
    }
}
