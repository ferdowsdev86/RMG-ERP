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
        ->selectRaw("v.id, v.vehicle_no,v.driver_name,v.driver_mobile_no, v.type,v.supplier_id, s.name, s.phone, v.payable_account_id, CONCAT(CONCAT(coa.name,' [ ',coa.code),' ]') payable_account")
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

        return $query->paginate($per_page);
    }

    public function store($request)
    {
        $data['status'] = 'error';
        try {
            $supplier = TrVehicle::updateOrCreate(['id'=>$request->id ?? NULL],collect($request->validated())->only([
                'vehicle_no','driver_name','driver_mobile_no','type','payable_account_id','supplier_id'
            ])->merge([
                'created_by' => empty($request->id) ? auth()->user()->name :'',
                'updated_by'=> $request->id ? auth()->user()->name :''
            ])->all());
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
