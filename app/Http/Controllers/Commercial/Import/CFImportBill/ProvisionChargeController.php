<?php

namespace App\Http\Controllers\Commercial\Import\CFImportBill;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\ImportMaster;
use App\Services\Finance\FinanceService;
use App\Models\Commercial\ImportCfCharge;
use App\Models\Commercial\ImportBillCategoryType;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class ProvisionChargeController extends Controller
{
    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
    }

    public function index()
    {
        $data['types'] = DB::table('mbmcomm.import_bill_category_types')
        ->selectRaw("id,type_name,imp_bill_cat_id")
        ->where([['provision_status',1],['imp_exp',1]])
        ->get();
        $data['shipping_modes'] = DB::table('mbmcomm.setup_shipping_mode')
        ->selectRaw("id,(CASE WHEN id = 1 THEN 'Airport' WHEN id = 2 THEN 'CTG' WHEN id = 4 THEN 'Benapole' WHEN id = 5 THEN 'EPZ' END) as shipmode")
        ->whereIn('id',[1,2,4,5])
        ->orderBy('id','asc')
        ->get();
        $data['currencies'] = DB::table('currencies')->select('id','currency_name')->get();
        $data['uoms'] = DB::table('uom')->select('id','measurement_name')->get();
        return view('commercial.import.provision-charge.index', compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = ImportCfCharge::with('bill_type','shipping_mode')

        // ->when($request->filled('search'), function ($q) use ($request) {
        //     $q->where(function ($o) use ($request) {
        //         $o->where('f.file_no', 'like', "%{$request->search}%")
        //         ->orWhere('im.transp_doc_no1', 'like', "%{$request->search}%");
        //     });
        // })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('id');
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
            if($request->id)
            {
                $result = ImportCfCharge::find($request->id);
                $result->update(collect($request->all())->except(['id'])->merge(['updated_by'=> auth()->user()->id])->all());
            }else{
                $result = ImportCfCharge::create(collect($request->all())->except(['id'])->merge(['created_by'=> auth()->user()->id])->all());
            }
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

    /*
    3010305	Provision for LC Related charges
    102010104	Clearing commission
    102010105	Custom duties
    102010106	Port charges
    102010107	Demurrage charges
    102010108	Miscellaneous charges
    102010109	Freight charges
    102010111	Inward transport charges
    102010110	Terminal handling charges
    */
}
