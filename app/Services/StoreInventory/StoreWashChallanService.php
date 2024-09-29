<?php
namespace App\Services\StoreInventory;

use App\Models\Hr\Unit;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\StoreInventory\GateIn;
use App\Packages\Pagination\Paginator;
use App\Models\Commercial\ImportMaster;
use App\Models\StoreInventory\StInventory;
use App\Exceptions\UserDisplayableException;
use App\Models\StoreInventory\FabricSummary;
use App\Models\StoreInventory\GateInDetails;
use App\Models\StoreInventory\FabricColorRoll;
use App\Models\StoreInventory\TransferChallan;
use App\Models\StoreInventory\InspectionFabric;
use App\Models\StoreInventory\InspectionMaster;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\StoreInventory\StoreInventoryStocks;
use App\Exports\StoreInventory\TransferInventoryExport;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\StoreInventory\InspectionResult;
use App\Models\StoreInventory\TransferChallanRoll;
use Illuminate\Support\Facades\Auth;

class StoreWashChallanService
{
    public function index()
    {
        $data['uom'] = uom_4_select();
        $data['units'] = Unit::select('hr_unit_id','hr_unit_short_name','hr_unit_name','hr_unit_logo','hr_unit_address')->whereIn('hr_unit_id',[1,2,3])->get();
        $data['user_unit_id'] = auth()->user()->employee->as_unit_id;
        $data['current_date'] = date('Y-m-d');
        return $data;
    }

    public function dataTable($request)
    {

        $units = Unit::orderBy('hr_unit_name','DESC')->get()->keyBy('hr_unit_id')->toArray();

        $query = DB::table('mbm_store_inventory.transfer_challans as c')
        ->join('users as u','c.created_by','u.id')
                ->select("c.id", "c.challan_no as transfered_challan", DB::raw("DATE_FORMAT(c.challan_date,'%d-%b-%y %h:%i%p') AS challan_date"),
                "c.total_rolls", "c.total_roll_qty",'u.name as creator',
                "c.from_unit_id as source_unit_id", "c.to_unit_id as destination_unit_id",
                )
                ->where('c.challan_type',2);

        if ($request->has('search') && $request->search != '') {
            $query->where('c.challan_no', 'LIKE', '%'.$request->search.'%');
        }

        if ($request->has('search') && $request->search != '') {
            $query->orWhere('sg.challan_no', 'LIKE', '%'.$request->search.'%');
        }

        $query = $query->orderByDesc('c.id');

        if ($request->has('csv') || $request->has('excel')) {
            $serial = 1;
            $data = $query->get()->map(function ($item) use (&$serial, $units) {
                $item->serial = $serial;
                $item->source_unit = $units[$item->source_unit_id] ? $units[$item->source_unit_id]['hr_unit_short_name'] : '';
                $item->destination_unit = $units[$item->destination_unit_id] ? $units[$item->destination_unit_id]['hr_unit_short_name'] : '';

                $serial++;

                return $item;
            });

            if ($request->csv == "true") {
                return Excel::download(new TransferInventoryExport($data), 'transfer-inventory.csv');
            }

            if ($request->excel == "true") {
                return Excel::download(new TransferInventoryExport($data), 'transfer-inventory.xlsx');
            }
        }

        $paginator = new Paginator();
        $data = $paginator->paginateWithCallback($request, $query, url()->current(), function ($_data) use ($units) {
            return $_data->map(function ($item) use ($units)  {
                $item->source_unit = $units[$item->source_unit_id] ? $units[$item->source_unit_id]['hr_unit_short_name'] : '';
                $item->destination_unit = $units[$item->destination_unit_id] ? $units[$item->destination_unit_id]['hr_unit_short_name'] : '';

                return $item;
            });
        });

        $data = $paginator->extract_paginated_response($data->toArray());

        return JsonResource::collection($data);

    }

    public function show(int $id)
    {
        $challan = DB::table('mbm_store_inventory.transfer_challans as c')
        ->join('hr_unit as fu','c.from_unit_id','fu.hr_unit_id')
        ->join('hr_unit as tu','c.to_unit_id','tu.hr_unit_id')
        ->selectRaw("c.*,fu.hr_unit_name as from_unit_name,fu.hr_unit_address as from_unit_address,fu.hr_unit_logo as from_unit_logo,
        tu.hr_unit_name as to_unit_name,tu.hr_unit_address as to_unit_address")
        ->where('c.id',$id)
        ->first();
        // dd($challan);
        $challan->challan_date = date('d-M-y h:i A',strtotime($challan->challan_date));
        $challan->colors  = json_decode($challan->wash_colors);
        // dd($challan);
        return $challan;
    }

    public function store($request)
    {
        // dd($request->all());
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $rollIds = collect($request->colors)
            ->pluck('roll_ids')
            ->flatten()
            ->all();
            $units = [1 => 'MBM',2=>'CEIL',3=>'AQL'];
            $colors = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                        ->join('mr_material_color as c','fcr.aw_clr_id','c.clr_id')
                        ->whereIn('fcr.id',$rollIds)
                        ->selectRaw("fcr.aw_clr_id as clr_id,SUM(fcr.inv_yds) as total_roll_qty,COUNT(fcr.id) as total_roll,
                        CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')') ELSE c.clr_name END as clr_name")
                        ->groupBy('fcr.aw_clr_id')
                        ->get();

            $challan = TransferChallan::create(collect($request->all())->only([
                'to_unit_id','transport_name','driver_name',
                'contact','vehicle_no',
            ])->merge([
                'from_unit_id' => $request->unit_id,'type'=>2,'challan_type'=>2,
                'total_rolls'  => count($rollIds),'total_roll_qty' => collect($colors)->sum('total_roll_qty'),
                'challan_no'   => $units[$request->unit_id].'-'.date('ymd').rand(1,9999),'challan_date' => $request->challan_date.' '.date('H:i:s'),
                'wash_colors'  => json_encode($colors),
                'created_by'   =>  auth()->user()->id])->all());
            $clr_count = 0;
            foreach ($request->colors as $key => $color) {
                $rollUpdate = FabricColorRoll::whereIn('id',$color['roll_ids'])->update(['wash_challan_id' => $challan->id,'wash_challan_clr_id' => $color['clr_id']]);
                if($rollUpdate)
                {
                    $clr_count++;
                }
            }
            if($challan && count($request->colors) == $clr_count)
            {
                DB::commit();
                $data['status']     = 'success';
                $data['message']    = "Fabric Wash Challan No. $challan->challan_no has been created successfully.";
                $data['challan_id'] = $challan->id;
            }else{
                DB::rollBack();
                $data['message'] = 'Failed to create challan! Try again.';
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    // public function destroy($id)
    // {
    //     dd($id);
    // }
}
