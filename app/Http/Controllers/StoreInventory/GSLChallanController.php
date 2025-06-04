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

class GSLChallanController extends Controller
{
    public function index() {
        if(auth()->user()->can("GSL Challan"))
        {
            return view('store_inventory.gsl-challan.index');
        }
    }

    public function attributes()
    {
        $data['os_units'] = DB::table('mbm_os.os_units')->select('id','unit_name','address')->get()->keyBy('id');
        $data['buyers'] = DB::table('mr_buyer')->pluck('b_name','b_id')->toArray();
        $data['user_unit_id'] = auth()->user()->employee->as_unit_id;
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
        ->selectRaw("gc.id,gc.os_unit_id,gc.challan_no,DATE_FORMAT(gc.challan_date,'%Y-%m-%d') as challan_date,
        DATE_FORMAT(gc.challan_date,'%d-%b-%Y %h:%i %p') as challan_datetime,gc.licence_no,
        gc.transport_name,gc.driver_name,gc.contact,gc.vehicle_no,gc.order_code,gc.style_no,
        gc.total_rolls,gc.total_roll_qty,gc.remarks,gc.created_by as creator_id,ou.unit_name,gc.status,au.name as approved_by,gc.approved_date,
        ou.address,u.name as created_by,u.associate_id,unit.hr_unit_address,gc.clr_name")
        ->where('gc.user_unit_id',auth()->user()->unit_permissions())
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
            $orderCodes =  implode(',',collect($request->rolls)->pluck('order_code')->unique()->toArray());
            $styleNo =  implode(',',collect($request->rolls)->pluck('stl_no')->unique()->toArray());
            $clrName =  implode(',',collect($request->rolls)->pluck('clr_name')->unique()->toArray());
            $gsl_challan = GSLChallan::create(collect($request->all())->except(['rolls','challan_date'])->merge([
                'order_code' => $orderCodes,
                'style_no' => $styleNo,
                'clr_name' => $clrName,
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
                    $gsl_challan_rolls[] = collect($roll)->except(['order_code','stl_no','clr_name','clr_id','gstl_id','stl_id','package','buyer_id'])
                    ->merge(['gc_id'=>$gsl_challan_id,'created_at' => $date])->all();
                }
                if(count($gsl_challan_rolls) > 0)
                {
                    GSLChallanRoll::insert($gsl_challan_rolls);

                    FabricColorRoll::whereIn('id',$fcr_ids)->update(['unit_id' => 16]);
                    if(count($st_inv_ids))
                    {
                       StInventory::whereIn('id',$st_inv_ids)->update(['unit_id' => 16,'remaining_qty' => 0]);
                    }
                }

                $data['status'] = 'success';
                $data['message'] = 'Challan has been created successfully';
                $data['challan_no'] = $gsl_challan->challan_no;
            }else{
                $data['message'] = 'Failed to create challan!';
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function show(int $id)
    {
        $rolls = DB::table('mbm_store_inventory.gsl_challan_rolls as gcr')
        ->join('mbm_store_inventory.gate_in as g','gcr.gi_id','g.id')
        ->selectRaw('gcr.*,g.package')
        ->where('gcr.gc_id',$id)->orderBy('gcr.id')->get();
        return response()->json($rolls);
    }
    public function edit(int $id)
    {
        $rolls = DB::table('mbm_store_inventory.gsl_challan_rolls as gcr')
        ->leftJoin('mbm_store_inventory.gate_in as g','gcr.gi_id','g.id')
        ->leftJoin('mr_order_entry as o','gcr.final_order_id','o.order_id')
        ->leftJoin('mr_style as s','gcr.final_stl_id','s.stl_id')
        ->leftJoin('mr_material_color as c','gcr.final_clr_id','c.clr_id')
        ->selectRaw("gcr.*,g.package,g.mr_buyer_b_id as buyer_id,o.order_code,s.stl_no,CASE WHEN clr_addt_name THEN CONCAT(clr_name,' (',clr_addt_name,')') ELSE clr_name END as clr_name")
        ->where('gcr.gc_id',$id)->orderBy('gcr.id')->get();
        return response()->json($rolls);
    }

    public function update(Request $request,int $id)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {

            $orderCodes =  implode(',',collect($request->rolls)->pluck('order_code')->unique()->toArray());
            $styleNo =  implode(',',collect($request->rolls)->pluck('stl_no')->unique()->toArray());
            $clrName =  implode(',',collect($request->rolls)->pluck('clr_name')->unique()->toArray());
            $gsl_challan = GSLChallan::find($id);

            $gsl_challan->update(collect($request->all())->only(["os_unit_id","licence_no","transport_name","driver_name",
            "contact","vehicle_no","total_rolls","total_roll_qty"])->merge([
                'order_code' => $orderCodes,
                'style_no' => $styleNo,
                'clr_name' => $clrName,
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
                        $gsl_challan_rolls[] = collect($roll)->except(['id','order_code','stl_no','clr_name','clr_id','gstl_id','stl_id','package','buyer_id'])
                        ->merge(['gc_id'=>$gsl_challan_id,'created_at' => $date])->all();
                    }
                }
                if(count($gsl_challan_rolls) > 0)
                {
                    GSLChallanRoll::insert($gsl_challan_rolls);
                    FabricColorRoll::whereIn('id',$fcr_ids)->update(['unit_id' => 16]);
                    if(count($st_inv_ids))
                    {
                       StInventory::whereIn('id',$st_inv_ids)->update(['unit_id' => 16,'remaining_qty' => 0]);
                    }
                }

                if(count($removeRollIds) > 0)
                {
                    $removedRollsData = $oldRolls->whereIn('fcr_id',$removeRollIds);
                    foreach ($removedRollsData as $roll) {
                        FabricColorRoll::where('id',$roll->fcr_id)->update(['unit_id' => $roll->unit_id]);
                        StInventory::where('id',$roll->st_inv_id)->update(['unit_id' => $roll->unit_id,'remaining_qty' => $roll->st_inv_remaining_qty]);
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



    public function rollList(Request $request)
    {
        $rolls = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
        ->leftJoin('mbm_store_inventory.st_inventory as inv','fcr.roll_no','inv.roll')
        ->leftJoin('mr_order_entry as gio','fcr.gi_order_id','gio.order_id')
        ->leftJoin('mr_order_entry as o','fcr.order_id','o.order_id')
        ->leftJoin('mbm_store_inventory.gate_in as g','fcr.gi_id','g.id')
        ->selectRaw("fcr.id as fcr_id,fcr.gi_id,fcr.unit_id,fcr.roll_no,fcr.sup_roll_no,fcr.act_yds,fcr.inv_yds,
        COALESCE(inv.qty,fcr.act_yds,fcr.inv_yds) as transfer_qty,inv.qty as st_inv_qty,inv.remaining_qty as st_inv_remaining_qty,
        fcr.order_id,fcr.gi_order_id,fcr.aw_clr_id,fcr.gi_clr_id,COALESCE(fcr.aw_clr_id,fcr.gi_clr_id) as final_clr_id,
        COALESCE(gio.order_code,o.order_code) as order_code,gio.mr_style_stl_id as gstl_id,o.mr_style_stl_id as stl_id,
        fcr.wash_shrinkage_status,fcr.fp_status,fcr.bin_id,fcr.shade,fcr.shrinkage_group,fcr.art_id,inv.id as st_inv_id,g.package,g.mr_buyer_b_id as buyer_id")
        ->when(!empty($request->order_id),function($q) use ($request){
            $q->where(function($o) use ($request){
                $o->where('fcr.gi_order_id',$request->order_id)->orWhere('fcr.order_id',$request->order_id);
            });
        })
        ->when(!empty($request->stl_id),function($q) use ($request){
            $q->where(function($o) use ($request){
                $o->where('gio.mr_style_stl_id',$request->stl_id)->orWhere('o.mr_style_stl_id',$request->stl_id);
            });
        })
        ->when(!empty($request->roll_no),function($q) use ($request){
            $q->where('fcr.roll_no','LIKE',"%{$request->roll_no}%");
        })
        ->when(!empty($request->sup_roll_no),function($q) use ($request){
            $q->where('fcr.sup_roll_no','LIKE',"%{$request->sup_roll_no}%");
        })
        ->where('fcr.unit_id',$request->unit_id)
        ->get();

        $colorIds = $rolls->pluck('final_clr_id')->unique()->all();
        $stlIds = collect([
            ...collect($rolls)->pluck('gstl_id')->unique()->all(),
            ...collect($rolls)->pluck('stl_id')->unique()->all()
        ])->unique()->values()->all();

        $styles = DB::table('mr_style')->whereIn('stl_id',$stlIds)->pluck('stl_no','stl_id')->toArray();
        $colors = DB::table('mr_material_color')->whereIn('clr_id',$colorIds)->selectRaw("clr_id,CASE WHEN clr_addt_name THEN CONCAT(clr_name,' (',clr_addt_name,')') ELSE clr_name END as clr_name")->get()->keyBy('clr_id');

        $rolls = $rolls->map(function($q) use ($colors,$styles,$request){
            $q->final_order_id = !empty($request->order_id) ? $request->order_id : ($q->gi_order_id ?? $q->order_id);
            $q->final_stl_id = !empty($request->stl_id) ? $request->stl_id : ($q->gstl_id ?? $q->stl_id);
            $q->stl_no = !empty($request->stl_id) ? $styles[$request->stl_id] : ($styles[$q->gstl_id] ?? $styles[$q->stl_id]);
            $q->clr_name = $colors[$q->final_clr_id]->clr_name ?? null;
            $q->inv_mtr = number_format($q->transfer_qty * 0.9144,2,'.','');
            return $q;
        })->sortBy('clr_id')->values();
        return response()->json($rolls);
    }
}
