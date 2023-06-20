<?php
namespace App\Http\Controllers\Commercial\Setup;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\BankLcCharge;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class BankLcChargeController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
    }
    public function index()
    {
        $data['banks'] = DB::table('bank')->where('status',1)->get();
        $data['super_admin'] = auth()->user()->hasRole('Super Admin');
        $data['date'] = date('Y-m-d');
        return view('commercial.setup.daily_bank_lc_charge',compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbmcomm.bank_lc_charge as blc')
        ->select('blc.*','b.bank_name as bank')
        ->leftJoin('bank as b','blc.bank_id','b.id')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('b.short_code', 'like', "%{$request->search}%")
                ->orWhere('b.bank_name', 'like', "%{$request->search}%")
                ->orWhere('blc.exc_date', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('blc.id');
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

        if(DB::table('mbmcomm.bank_lc_charge')->where([['bank_id',$request->bank_id],['exc_date',$request->exc_date]])->exists())
        {
            $data['message'] = "This bank today data already entered";
        }else{
            $result = DB::table('mbmcomm.bank_lc_charge')
            ->updateOrInsert( ['id' => $request->id],
            [
                'bank_id' => $request->bank_id,
                'exc_rate' => $request->exc_rate,
                'lc_charge' => $request->lc_charge,
                'exc_date' => $request->exc_date,
                'created_by'=> auth()->user()->id,
                'updated_by'=> auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            if($result)
            {
                $data['status']='success';
                $data['message'] = "Data has been saved";
            }else{
                $data['message'] = "Failed to save data";
            }
        }

        return response()->json($data);
    }

    public function destroy($id)
    {
        $data['status']='error';
        $result = BankLcCharge::findOrFail($id)->delete();
        if($result)
        {
            $data['status']='success';
            $data['message'] = "Data has been deleted";
        }else{
            $data['message'] = "Failed to delete data";
        }

        return response()->json($data);
    }

}
