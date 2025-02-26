<?php
namespace App\Http\Controllers\Commercial\Setup;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Commercial\ImportBillCategoryType;

class ProvisionChargesCOAController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
    }
    public function index()
    {
        $data['categories'] = DB::table('mbmcomm.import_bill_categories')->select('id','cat_name')->where('status','1')->get();
        $getAllGroupAndLedgers = getAllGroupAndLedgers();
        $data['chart_of_accounts'] = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);
        $data['super_admin'] = auth()->user()->hasRole('Super Admin');
        $data['date'] = date('Y-m-d');
        return view('commercial.setup.provision_charges_coa',compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbmcomm.import_bill_category_types as bct')
        ->selectRaw("bct.*,ibc.cat_name,CONCAT(coa.name,' - ',coa.code) as coa,CONCAT(pcoa.name,' - ',pcoa.code) as pcoa")
        ->leftJoin('mbmcomm.import_bill_categories as ibc','bct.imp_bill_cat_id','ibc.id')
        ->leftJoin('pms.chart_of_accounts as coa','bct.coa_id','coa.id')
        ->leftJoin('pms.chart_of_accounts as pcoa','bct.payable_coa_id','pcoa.id')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('bct.type_name', 'like', "%{$request->search}%")
                ->orWhere('ibc.cat_name', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('bct.id');
        })
        ->when($request->imp_exp, function ($q) use ($request) {
            $q->where('bct.imp_exp', $request->imp_exp);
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
                if(!ImportBillCategoryType::where([
                    'type_name' =>$request->type_name,
                    'imp_bill_cat_id' => $request->imp_bill_cat_id,
                    'imp_exp' => $request->imp_exp
                ])
                ->where('id','<>',$request->id)->exists())
                {
                    $result = ImportBillCategoryType::find($request->id)->update(
                        collect($request->all())->merge([
                            'created_by'=> auth()->user()->id,
                            'updated_by'=> $request->id ? auth()->user()->id : null,
                            'created_at' => date('Y-m-d H:i:s'),
                            'updated_at' => $request->id ? date('Y-m-d H:i:s') : null,
                        ])->all()
                    );
                }else{
                    $data['message'] = "This type is already exist";
                }
            }else{
                if(!ImportBillCategoryType::where([
                    'type_name' => $request->type_name,
                    'imp_bill_cat_id' => $request->imp_bill_cat_id,
                    'imp_exp' => $request->imp_exp
                ])->exists())
                {
                    $result = ImportBillCategoryType::create(
                        collect($request->all())->merge([
                            'created_by'=> auth()->user()->id,
                            'updated_by'=> $request->id ? auth()->user()->id : null,
                            'created_at' => date('Y-m-d H:i:s'),
                            'updated_at' => $request->id ? date('Y-m-d H:i:s') : null,
                        ])->all()
                    );
                }else{
                    $data['message'] = "This type is already exist";
                }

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

}
