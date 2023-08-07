<?php
namespace App\Http\Controllers;

use DB;
use Illuminate\Http\Request;
use App\Models\GlobalSetting\Bank;
use App\Http\Controllers\Controller;
use App\Models\GlobalSetting\BankPSF;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class PSFController extends Controller
{
    public function index()
    {
        $data['sales_contracts'] =  DB::table('cm_sales_contract as s')
        ->join('cm_file as f','s.file_no_id','f.id')
        ->join('bank as b','s.lc_open_bank_id','b.id')
        ->select('s.id','s.lc_contract_no','s.mr_buyer_b_id as buyer_id','s.file_no_id as file_id',"f.file_no","f.hr_unit as unit_id",
        'b.bank_name','s.lc_open_bank_id as bank_id',
        DB::raw("(SELECT IFNULL(sa.contract_value,0) FROM cm_sales_contract_amend as sa WHERE
         sa.cm_sales_contract_id = s.id AND sa.lock_status = 1 ORDER BY sa.id DESC LIMIT 1) as sc_value"))
         ->whereNotNull('s.file_no_id')
        ->get();
        $data['current_date'] = date('Y-m-d');
        return view('general_setting.psf', compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbmcomm.bank_psf as p')
        ->select('p.*','b.bank_name','br.b_shortname','u.hr_unit_short_name','f.file_no','s.lc_contract_no',
        DB::raw("DATE_FORMAT(p.settlement_date,'%d-%b-%y') as stl_date"),
        DB::raw("CASE WHEN p.status = 1 THEN 'COMPLETE' ELSE 'INCOMPLETE' END as psf_status"))
        ->leftJoin('cm_file as f','p.file_id','=','f.id')
        ->leftJoin('cm_sales_contract as s','p.sales_contract_id','=','s.id')
        ->leftJoin('bank as b','p.bank_id','=','b.id')
        ->leftJoin('mr_buyer as br','p.buyer_id','=','br.b_id')
        ->leftJoin('hr_unit as u','p.unit_id','=','u.hr_unit_id')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('b.bank_name', 'like', "%{$request->search}%")
                ->orWhere('b.short_code', 'like', "%{$request->search}%")
                ->orWhere('f.file_no', 'like', "%{$request->search}%")
                ->orWhere('u.hr_unit_short_name', 'like', "%{$request->search}%")
                ->orWhere('s.lc_contract_no', 'like', "%{$request->search}%")
                ->orWhere('br.b_shortname', 'like', "%{$request->search}%")
                ->orWhere('br.b_name', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('p.id');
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
        try {
            $result = BankPSF::updateOrCreate([
                'id' => $request->id,
            ],
            collect($request->all())->except(['id','bank','file_no'])->merge([
                'created_by'=>auth()->user()->id,
                'updated_by'=> $request->id ? auth()->user()->id : null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => $request->id ? date('Y-m-d H:i:s') : null
            ])->all());
            if($result)
            {
                $data['status']='success';
                $data['message'] = "Data has been saved";
            }else{
                $data['message'] = "Failed to save data";
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }



}
