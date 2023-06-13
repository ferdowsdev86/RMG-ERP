<?php
namespace App\Http\Controllers\Commercial\Import\TT;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\BTBMaster;
use App\Models\Commercial\BTBChildPI;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class TTPaymentController extends Controller
{

    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
    }
    public function index()
    {
        $data = [];
        return view('commercial.import.TT.index',compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbmcomm.cm_erq as erq')
        ->select('erq.*','f.file_no','b.short_code','s.sup_name','btb.lc_number','btb.btb_type',DB::raw("DATE_FORMAT(erq.transaction_date,'%d-%b-%y') as dad_date"))
        ->leftJoin('cm_file as f','erq.file_id','=','f.id')
        ->leftJoin('bank as b','erq.bank_id','=','b.id')
        ->leftJoin('mbmcomm.btb_master as btb','erq.btb_master_id','=','btb.id')
        ->leftJoin('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('btb.lc_number', 'like', "%{$request->search}%")
                ->orWhere('f.file_no', 'like', "%{$request->search}%")
                ->orWhere('b.short_code', 'like', "%{$request->search}%")
                ->orWhere('s.sup_name', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('erq.id');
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
            $result = DB::table('mbmcomm.cm_erq')
            ->updateOrInsert( ['btb_master_id' => $request->btb_master_id],
            [
                'bacpt_no' => $request->bacpt_no,
                'transaction_date' => $request->transaction_date,
                'amount' => $request->amount,
                'particular' =>$request->file_no.' '.$btb->lc_number.' [TT '.$request->amount.']',
                'file_id' => $request->file_id,
                'bank_id' => $request->bank_id,
                'btb_master_id' => $request->btb_master_id,
                'created_by'=>auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s')
            ]);
            if($result)
            {
                $btb->update(['erq_status'=>1]);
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

    public function edit(int $id)
    {
        $data = DB::table('mbmcomm.cm_erq as erq')
        ->select('erq.*','f.file_no','b.short_code as bank','s.sup_name as supplier','btb.lc_number','btb.btb_type')
        ->leftJoin('cm_file as f','erq.file_id','=','f.id')
        ->leftJoin('bank as b','erq.bank_id','=','b.id')
        ->leftJoin('mbmcomm.btb_master as btb','erq.btb_master_id','=','btb.id')
        ->leftJoin('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
        ->where('erq.id',$id)
        ->first();
        $data->pi_list = DB::table('mbmcomm.btb_child_pi as bcp')
        ->leftJoin('cm_pi_master as cpm','bcp.cm_pi_master_id','cpm.id')
        ->select('bcp.*','cpm.pi_no')
        ->where('bcp.btb_master_id',$data->btb_master_id)
        ->get();
        return response()->json($data);
    }

    public function btb_lc_list(string $search_text)
    {
        $btb = DB::table('mbmcomm.btb_master as btb')
        ->leftJoin('cm_file as f','btb.file_id','=','f.id')
        ->leftJoin('bank as b','btb.bank_id','=','b.id')
        ->leftJoin('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
        ->where('btb.erq_status',0)
        ->where('btb.lc_number','like', "%{$search_text}%")
        ->whereIn('btb.btb_type',[1,2])
        ->select('btb.id','btb.lc_number','btb.file_id','btb.bank_id','f.file_no','b.short_code as bank','s.sup_name as supplier','btb.total_amend_amount')
        ->orderBy('btb.id','asc')
        ->get();
        if(!$btb->isEmpty())
        {
            $btb_pi = DB::table('mbmcomm.btb_child_pi as bcp')
            ->leftJoin('cm_pi_master as cpm','bcp.cm_pi_master_id','cpm.id')
            ->select('bcp.*','cpm.pi_no')
            ->whereIn('bcp.btb_master_id',collect($btb)->pluck('id')->all())
            ->get()
            ->groupBy('btb_master_id');

            $btb = collect($btb)->map(function($q) use ($btb_pi){
                $q->pi_list = isset($btb_pi[$q->id]) ? $btb_pi[$q->id] : [];
                return $q;
            });
        }

        return response()->json($btb);

    }
}
