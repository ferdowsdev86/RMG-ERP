<?php
namespace App\Services\Transport;

use Illuminate\Support\Facades\DB;
use App\Models\Transport\TrSupplier;
use App\Models\Transport\TrVehicle;

class TransportVehicleService
{
    public function dataTable($request)
    {
        $query = DB::table('mbm_transport.tr_vehicles as v')
        ->leftJoin('pms.chart_of_accounts as coa','v.payable_account_id','coa.id')
        ->leftJoin('mbm_transport.tr_suppliers as s','v.supplier_id','s.id')
        ->leftJoin('hr_as_basic_info as e', 'e.as_id', 'v.used_by')
        ->leftJoin('hr_location as l', 'l.hr_location_id', 'v.location_id')
        ->leftJoin('hr_unit as u', 'u.hr_unit_id', 'v.unit_id')
        ->selectRaw("CONCAT_WS('-',associate_id, as_name) as usedBy, u.hr_unit_short_name as unit, l.hr_location_short_name as location, CASE WHEN vehicle_type = 1 THEN 'Private Car' WHEN vehicle_type = 2 THEN 'Pick-up' WHEN vehicle_type = 3 THEN 'Covered-van' END as vehicleType, CASE WHEN fuel_type = 1 THEN 'Octane' WHEN fuel_type = 2 THEN 'Diesel' WHEN fuel_type = 3 TheN 'LPG' WHEN fuel_type = 4 THEN 'CNG' END as fuelType, v.id, v.vehicle_no,v.driver_name,v.driver_mobile_no, v.type,v.supplier_id, s.name, s.phone, v.payable_account_id, CONCAT(CONCAT(coa.name,' [ ',coa.code),' ]') payable_account, v.vehicle_type, v.fuel_type, v.used_by, v.unit_id, v.location_id, v.rent_amount")
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('v.vehicle_no', 'like', "%{$request->search}%")
                ->orWhere('v.driver_name', 'like', "%{$request->search}%")
                ->orWhere('v.driver_mobile_no', 'like', "%{$request->search}%")
                ->orWhere('s.name', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('v.id');
        });

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        // dd($query->get());
        return $query->paginate($per_page);
    }

    public function store($request)
    {
        $data['status'] = 'error';
        try {
            $supplier = TrVehicle::updateOrCreate(['id'=>$request->id ?? NULL],collect($request->validated())->only([
                'vehicle_no','driver_name','driver_mobile_no','type','payable_account_id','supplier_id','vehicle_type', 'fuel_type', 'used_by', 'unit_id', 'location_id','rent_amount'
            ])->merge([
                'created_by' => auth()->user()->id])->all());
            if($supplier){
                $data['status'] = 'success';
                $data['message'] = 'Data has been saved';
            }else{
                $data['message'] = 'Failed to save data';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    public function vehicle_list(int $id = null)
    {
       return TrVehicle::when($id,function($q) use ($id){ $q->where('id',$id);})->get();
    }
}
