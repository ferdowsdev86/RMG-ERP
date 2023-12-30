<?php
namespace App\Services\Transport;

use App\Models\Transport\TrBillType;
use Illuminate\Support\Facades\DB;
use App\Models\Transport\TrSupplier;

class TransportBillTypeService
{
    public function dataTable($request)
    {
        $query = DB::table('mbm_transport.tr_bill_types as s')
        ->leftJoin('pms.chart_of_accounts as coa','s.coa_id','coa.id')
        ->selectRaw("s.id, s.name,s.ledger_type, s.status, s.coa_id, CONCAT(CONCAT(coa.name,' [ ',coa.code),' ]') account_head")
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('s.name', 'like', "%{$request->search}%");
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
            $result = TrBillType::updateOrCreate(['id'=>$request->id ?? NULL],collect($request->validated())->only([
                'name','coa_id','ledger_type'
            ])->merge([
                'created_by' => empty($request->id) ? auth()->user()->name :'',
                'updated_by'=> $request->id ? auth()->user()->name :''
            ])->all());
            if($result){
                $data['status']  = 'success';
                $data['message'] = 'Data has been saved';
            }else{
                $data['message'] = 'Failed to save data';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    public function bill_name_list(int $id = null)
    {
       return TrBillType::when($id,function($q) use ($id){ $q->where('id',$id);})->select('id','name','coa_id')->get();
    }
}
