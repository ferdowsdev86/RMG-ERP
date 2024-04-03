<?php
namespace App\Services\StoreInventory;

use App\Models\Hr\Unit;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use GuzzleHttp\Psr7\Request;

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
        $query = DB::table('mbm_production.pr_challan_master')
            ->where([['challan_type',2],['unit_id',auth()->user()->employee->as_unit_id]])
            ->when($request->filled('challan_no'), function ($q) use ($request) {
                $q->where('challan_no', 'like', "%{$request->challan_no}%");
            })
            ->when($request->filled('unit_id'), function ($q) use ($request) {
                $q->where('unit_id', 'like', "%{$request->unit_id}%");
            })
            ->when($request->filled('unit_name'), function ($q) use ($request) {
                $q->where('destination', 'like', "%{$request->unit_name}%");
            })
            ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('challan_no', 'like', "%{$request->search}%")
                ->orWhere('destination', 'like', "%{$request->search}%");
            });
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
                $q->orderByDesc('id');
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

    public function check_challan_no($new_chalan_no){
        if(DB::table('mbm_production.pr_challan_master')->where('challan_no', 'like', "%{$new_chalan_no}%")->exists()){
            $new_chalan_no = $this->check_challan_no($new_chalan_no+1);
        }
        return $new_chalan_no;
    }

    public function store($request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $challan_no = $this->check_challan_no(substr($request->challan_no, -9));
            $collection = collect($request->all())->merge([])->all();
            $pr_challan_master_id = DB::table('mbm_production.pr_challan_master')->insertGetId([
                'unit_id' => $request->unit,
                'challan_no' => substr($request->challan_no, 0, (strlen($request->challan_no)-9)).$challan_no,
                'challan_date' => $request->challan_date,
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
            ]);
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
        return DB::table('mbm_store_inventory.st_inspection_fabric as f')
        ->join('mbm_store_inventory.st_inspection_master as im','f.inspection_id','im.id')
        ->join('mbm_store_inventory.gate_in as g','im.gi_id','g.id')
        ->leftJoin('mr_order_entry as o','f.order_id','o.order_id')
        ->leftJoin('mr_style as s','f.stl_id','s.stl_id')
        ->leftJoin('mr_purchase_order as po','f.po_id','po.po_id')
        ->leftJoin('mbm_store_inventory.st_inventory as inv','f.roll_no','inv.roll')
        ->where('im.gi_id',$gi_id)
        ->selectRaw("f.id,f.roll_no,f.sup_roll_no,o.order_code,s.stl_no,po.po_no,f.inspection_entry_status,
        f.inspection_status,f.inv_yds,f.clr_group_name,inv.bin_id,f.clr_group_name as clr_name")
        ->orderBy('f.id','asc')
        ->get();
    }
}
