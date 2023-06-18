<?php
namespace App\Http\Controllers\Commercial\Import\InsuranceCharge;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\BTBMaster;
use App\Models\Commercial\InsuranceCompany;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Commercial\ICMaster;

class InsuranceChargeController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
    }
    public function index()
    {
        $data['super_admin'] = auth()->user()->hasRole('Super Admin');
        $data['date'] = date('Y-m-d');
        return view('commercial.import.insurance_charge.index',compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbmcomm.ic_master as icm')
        ->select('icm.*','btb.lc_number','f.file_no','b.short_code as btb_master_id','s.sup_name as supplier','ic.company_name',DB::raw("DATE_FORMAT(icm.payment_date,'%d-%b-%y') as paid_date"))
        ->leftJoin('mbmcomm.btb_master as btb','icm.btb_master_id','=','btb.id')
        ->leftJoin('cm_file as f','btb.file_id','=','f.id')
        ->leftJoin('bank as b','btb.bank_id','=','b.id')
        ->leftJoin('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
        ->leftJoin('mbmcomm.setup_insurance_company_name as ic','btb.insurance_company_id','=','ic.id')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('icm.code', 'like', "%{$request->search}%")
                ->orWhere('btb.lc_number', 'like', "%{$request->search}%")
                ->orWhere('f.file_no', 'like', "%{$request->search}%")
                ->orWhere('b.short_code', 'like', "%{$request->search}%")
                ->orWhere('b.bank_name', 'like', "%{$request->search}%")
                ->orWhere('s.sup_name', 'like', "%{$request->search}%")
                ->orWhere('ic.company_name', 'like', "%{$request->search}%")
                ->orWhere('ic.short_code', 'like', "%{$request->search}%")
                ->orWhere('icm.amount', 'like', "%{$request->search}%")
                ->orWhere('icm.payment_date', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('icm.id');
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

    public function store(Request $request)
    {
        $data['status']='error';

        DB::beginTransaction();
        try {
            $btb = BTBMaster::findOrFail($request->btb_master_id);
            $result = DB::table('mbmcomm.ic_master')
            ->updateOrInsert( ['id' => $request->id],
            [
                'code' => date('ymdHis'),
                'btb_master_id' => $request->btb_master_id,
                'payment_date' => $request->payment_date,
                'amount' => $request->amount,
                'particular' =>$request->file_no.' '.$btb->lc_number.' [INC '.$request->amount.']',
                'created_by'=>auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s')
            ]);
            if($result)
            {
                $btb->total_ic_paid += $request->amount;
                $btb->update();
                $data['status']='success';
                $data['message'] = "Data has been saved";
            }else{
                $data['message'] = "Failed to save data";
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    public function btb_lc_list($search_text)
    {
        $btb = DB::table('mbmcomm.btb_master as btb')
        ->leftJoin('cm_file as f','btb.file_id','=','f.id')
        ->leftJoin('bank as b','btb.bank_id','=','b.id')
        ->leftJoin('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
        ->leftJoin('mbmcomm.setup_insurance_company_name as ic','btb.insurance_company_id','=','ic.id')
        ->where('btb.lc_number','like', "%{$search_text}%")
        ->where('btb.btb_type','<>',2)
        ->select('btb.id','btb.lc_number','f.file_no','b.short_code as bank','s.sup_name as supplier','ic.company_name',
        DB::raw("REPLACE(FORMAT(btb.total_ic - btb.total_ic_paid,2),',','') as amount"))
        ->orderBy('btb.id','asc')
        ->get();

        return response()->json($btb);

    }

    public function destroy($id)
    {
        $data['status']='error';
        DB::beginTransaction();
        try {
            $data = ICMaster::findOrFail($id);
            $btb = BTBMaster::findOrFail($data->btb_master_id);
            $btb->total_ic_paid -= $data->amount;
            $btb->update();

            if($data->delete())
            {
                $data['status']='success';
                $data['message'] = "Data has been deleted";
            }else{
                $data['message'] = "Failed to delete data";
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

}
