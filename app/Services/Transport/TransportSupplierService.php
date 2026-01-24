<?php
namespace App\Services\Transport;

use Illuminate\Support\Facades\DB;
use App\Models\Transport\TrSupplier;
use App\Models\Merch\Supplier;

class TransportSupplierService
{
    public function dataTable($request)
    {
        $query = DB::table('mr_supplier as s')
        ->leftJoin('pms.chart_of_accounts as coa','s.payable_account_id','coa.id')
        ->selectRaw("s.sup_id as id, s.sup_name as name, s.sup_code as code, s.mobile, s.phone, s.email, s.sup_address as address, s.tin as tin_no, s.trade as trade_no, s.owner_name,
        s.owner_contact as owner_mobile, s.owner_nid, s.status, s.payable_account_id, CONCAT(CONCAT(coa.name,' [ ',coa.code),' ]') payable_account")
        ->whereJsonContains('s.suptypes', [3])
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('s.sup_code', 'like', "%{$request->search}%")
                ->orWhere('s.sup_name', 'like', "%{$request->search}%")
                ->orWhere('s.mobile', 'like', "%{$request->search}%")
                ->orWhere('s.phone', 'like', "%{$request->search}%")
                ->orWhere('s.email', 'like', "%{$request->search}%")
                ->orWhere('s.sup_address', 'like', "%{$request->search}%")
                ->orWhere('s.owner_name', 'like', "%{$request->search}%")
                ->orWhere('s.owner_contact', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('s.sup_id');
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
            $check = Supplier::where("sup_id", $request->id);
            $suptype = 3;
            $req_id = "";
            if($check->exists()){
                $exdt = $check->first();
                $req_id = $exdt->subject_id;
                $suptypes = $exdt ? json_decode($exdt->suptypes) : [];
                if(!in_array($suptype, $suptypes)){
                    $suptypes = [3];
                }
            } else {
                $suptypes = [3];
            }

            $supplier = TrSupplier::updateOrCreate(['id'=>$req_id ?? NULL],collect($request->validated())->only([
                'name','mobile','phone','email','address','tin_no','trade_no','owner_name','owner_mobile','owner_nid','payable_account_id'
            ])->all());

            if($supplier){
                $i_qry = Supplier::updateOrCreate(
                    ['sup_id' => $request->id],
                    [
                        'sup_name' => trim($request->name),
                        'mobile' => $request->mobile,
                        'phone' => $request->phone,
                        'email' => $request->email,
                        'sup_address' => $request->address,
                        'tin' => $request->tin_no,
                        'trade' => $request->trade_no,
                        'owner_name' => $request->owner_name,
                        'owner_contact' => $request->owner_mobile,
                        'payable_account_id' => $request->payable_account_id,
                        'suptypes' => json_encode($suptypes),
                        'subject_id' => $supplier->id,
                        'subject_type' => 'App\Models\Transport\TrSupplier',
                        'supplier_type' => 3,
                        'status' => 1
                    ]
                );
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
        if($id){
            $qry = Supplier::where('sup_id', $id)->select('sup_name as name', 'sup_id as id')->where('status', 1)->orderBy('sup_name', 'asc')->get();
        } else {
            $qry = Supplier::select(
                '*',
                'sup_name as name',
                'sup_id as id'
            )
            ->orderBy('sup_name', 'asc')
            ->where('status', 1)
            ->get();
        }
        return $qry;
    }
}
