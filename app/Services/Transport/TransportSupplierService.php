<?php
namespace App\Services\Transport;

use Illuminate\Support\Facades\DB;
use App\Models\Transport\TrSupplier;

class TransportSupplierService
{
    public function dataTable($request)
    {
        $query = DB::table('mbm_transport.tr_suppliers as s')
        ->leftJoin('pms.chart_of_accounts as coa','s.payable_account_id','coa.id')
        ->selectRaw("s.id, s.name, s.code, s.mobile, s.phone, s.email, s.address, s.tin_no, s.trade_no, s.owner_name,
        s.owner_mobile, s.owner_nid, s.status, s.payable_account_id, CONCAT(CONCAT(coa.name,' [ ',coa.code),' ]') payable_account")
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('s.code', 'like', "%{$request->search}%")
                ->orWhere('s.name', 'like', "%{$request->search}%")
                ->orWhere('s.mobile', 'like', "%{$request->search}%")
                ->orWhere('s.phone', 'like', "%{$request->search}%")
                ->orWhere('s.email', 'like', "%{$request->search}%")
                ->orWhere('s.address', 'like', "%{$request->search}%")
                ->orWhere('s.owner_name', 'like', "%{$request->search}%")
                ->orWhere('s.owner_mobile', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('s.id');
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
            $supplier = TrSupplier::updateOrCreate(['id'=>$request->id ?? NULL],collect($request->validated())->only([
                'name','mobile','phone','email','address','tin_no','trade_no','owner_name','owner_mobile','owner_nid','payable_account_id'
            ])->all());
            if($supplier){
                TrSupplier::find($supplier->id)->update(['code'=>'TSUP'.$supplier->id]);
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

    public function supplier_list(int $id = null)
    {
       return TrSupplier::when($id,function($q) use ($id){ $q->where('id',$id);})->get();
    }
}
