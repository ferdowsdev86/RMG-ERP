<?php

namespace App\Http\Controllers\Commercial\Import\CFImportBill;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Models\Commercial\CFImportBillMaster;
use App\Models\Commercial\ImportBillCategory;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class CFImportBillController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }

    public function index()
    {
        $data['categories'] = collect(ImportBillCategory::with('import_types')->where('status','1')->where('imp_exp','LIKE','%1%')->orderBy('sorting','asc')->orderBy('type','asc')->get())->map(function($q){
            return (object)[
                'imp_bill_cat_id' => $q->id,
                'cat_name' => $q->cat_name,
                'type' => $q->type,
                'type_list' => collect($q->import_types)->map(function($t){
                    return (object)[
                        'type_id'     => $t->id,
                        'type_name'   => $t->type_name,
                        'calculation' => $t->calculation,
                        'amount'      => ''
                    ];
                })
            ];
        })->groupBy('type');
        return view('commercial.import.cf-import-bill.index', compact('data'));
    }

    public function list(Request $request) {
        $query =  DB::table('mbmcomm.cf_import_bill_master AS a')
        ->leftJoin('mbmcomm.import_master as im','a.import_master_id','=','im.id')
        ->leftJoin('mbmcomm.import_foc as foc','a.import_foc_id','=','foc.id')
        ->join('cm_file as f','a.file_id','=','f.id')
        ->select('a.*','f.file_no',
        DB::raw("COALESCE(im.transp_doc_no1,foc.bl_no) as bl_no"),
        DB::raw("COALESCE(im.transp_doc_date,foc.bl_date) as bl_date"),
        DB::raw("COALESCE(im.package,foc.package) as package"),
        DB::raw("COALESCE(im.pkg_value,foc.value) as pkg_value"),
        DB::raw("DATE_FORMAT(a.created_at,'%d-%b-%y') date"))
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('f.file_no', 'like', "%{$request->search}%")
                ->orWhere('a.bill_no', 'like', "%{$request->search}%")
                ->orWhere('im.transp_doc_no1', 'like', "%{$request->search}%")
                ->orWhere('foc.bl_no', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('a.id');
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
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $bill_no_exist_check = DB::table('mbmcomm.cf_import_bill_master')->where('bill_no',$request->bill_no)->when(!empty($request->id),function($q) use ($request){
                $q->where('id','<>',$request->id);
            })->exists();
            if($bill_no_exist_check)
            {
                $data['message'] = "This B/E Number already exist!";
                return response()->json($data);
            }

            $collection = collect($request->all())->only(['bill_no', 'file_id', 'total_micellaneous_cost', 'total_charge', 'grand_total','bill_type']);
            $collection = $collection->merge([
                'import_master_id'=>  $request->bill_type == 1 ? $request->import_master_id : '',
                'import_foc_id' => $request->bill_type == 2 ? $request->import_master_id : '']);
            $collection = empty($request->id) ? $collection->merge(['created_by' => auth()->user()->id]) : $collection->merge(['updated_by' => auth()->user()->id]);

            if(!empty($request->id))
            {
                $bill_master = CFImportBillMaster::with('bill_child')->findOrFail($request->id);
                $bill_master->update($collection->all());
            }else{
                $bill_master = CFImportBillMaster::create($collection->all());
                $bill_master = CFImportBillMaster::with('bill_child')->find($bill_master->id);
            }
            if($bill_master)
            {
                if(empty($request->id))
                {
                    if($request->bill_type == 1)
                    {
                        DB::table('mbmcomm.import_master')->where('id',$request->import_master_id)->update(['cf_bill_status'=>'1']);
                    }else{
                        DB::table('mbmcomm.import_foc')->where('id',$request->import_master_id)->update(['cf_bill_status'=>'1']);
                    }
                }

                $types = [];
                foreach ($request->category_groups as $group) {
                    foreach ($group as $category) {
                        // dd($category);
                        foreach ($category['type_list'] as $type) {
                            if(!empty($type['amount']) && ($type['amount'] > 0))
                            {
                                $types[] = [
                                    'bill_master_id' => $bill_master->id,
                                    'imp_bill_cat_id' => $category['imp_bill_cat_id'],
                                    'imp_bill_type_id' => $type['type_id'],
                                    'calculation' => $type['calculation'],
                                    'amount' => $type['amount'],
                                    'created_by' => auth()->user()->id
                                ];
                            }

                        }
                    }
                }
                if(count($types) > 0)
                {
                    $bill_child = [];
                    foreach ($types as $key => $value) {
                        $bill_child[$value['imp_bill_type_id']] = collect($value)->except(['imp_bill_type_id'])->all();
                    }
                    $bill_master->bill_child()->sync($bill_child);
                }
                $data['type'] = 'success';
                $data['message'] = 'Data saved successfully';
            }else{
                $data['message'] = 'Failed to save data';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
    public function show($id)
    {
        $data['type'] = 'error';
        try {
            $bill_master = CFImportBillMaster::with(['import_master','import_foc','cm_file','has_bill_child','cnf_agent','epz'])->findOrFail($id);

            if($bill_master)
            {
                $bill = (object)[];
                $bill->id = $bill_master->id;
                $bill->import_master_id = $bill_master->bill_type == 1 ? $bill_master->import_master_id : $bill_master->import_foc_id;
                $bill->bill_no = $bill_master->bill_no;
                $bill->bill_type = $bill_master->bill_type;
                $bill->type = $bill_master->type;
                $bill->cnf_agent_id = (int) $bill_master->cnf_agent_id;
                $bill->epz_id = (int) $bill_master->epz_id;
                $bill->bill_date = date('d-M-Y',strtotime($bill_master->created_at));
                $bill->total_micellaneous_cost = $bill_master->total_micellaneous_cost;
                $bill->total_charge = $bill_master->total_charge;
                $bill->sub_total = $bill_master->sub_total;
                $bill->discount_amount = $bill_master->discount_amount;
                $bill->grand_total = $bill_master->grand_total;
                $bill->file_id = $bill_master->file_id;
                $bill->file_no = $bill_master->cm_file->file_no;
                $bill->cnf_agent_name = $bill_master->type == 'External' ? $bill_master->cnf_agent['agent_name'] : '';
                $bill->epz_name = $bill_master->type == 'External' ? $bill_master->epz['name'] : '';
                $bill->bl_no = $bill_master->bill_type == 1 ? $bill_master->import_master->transp_doc_no1 : $bill_master->import_foc->bl_no;
                $bill->bl_date = $bill_master->bill_type == 1 ? $bill_master->import_master->transp_doc_date : $bill_master->import_foc->bl_date;
                $bill->package = $bill_master->bill_type == 1 ? $bill_master->import_master->package : $bill_master->import_foc->package;
                $bill->pkg_value = $bill_master->bill_type == 1 ? $bill_master->import_master->pkg_value : $bill_master->import_foc->value;

                $bill->childs = collect($bill_master->has_bill_child)->groupBy('imp_bill_type_id')->map(function($q){

                    return (object)[
                        'type_id' => $q->first()->imp_bill_type_id,
                        'calculation' => $q->first()->calculation,
                        'amount' => $q->first()->amount,
                    ];
                })->all();

                $data['bill'] = $bill;
                $data['type'] = 'success';
            }else{
                $data['message'] = 'No Data Found';
            }

        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function file_list(string $search_text)
    {
        $imports = DB::table('mbmcomm.import_master as im')
        ->join('mbmcomm.btb_master as b','im.btb_master_id','=','b.id')
        ->join('cm_file as f','b.file_id','=','f.id')
        ->leftJoin('mbmcomm.setup_cnf_agent_child as cf','im.cnf_agent_child_id','=','cf.id')
        ->select('im.id as import_master_id','b.file_id','f.file_no','im.transp_doc_no1 as bl_no','im.epz_id','cf.agent_master_id as cnf_agent_master_id',
        'im.transp_doc_date as bl_date','im.package','im.pkg_value',DB::raw("1 as bill_type"))
        ->where('f.file_no',"LIKE","%{$search_text}%")
        ->where('im.cf_bill_status','0')
        ->whereNotNull('im.transp_doc_no1')
        ->orderBy('f.file_no','asc')
        ->orderBy('im.id')
        ->get();
        $foc_list = DB::table('mbmcomm.import_foc as im')
        ->leftJoin('cm_file as f','im.file_id','=','f.id')
        ->select('im.id as import_master_id','im.file_id','f.file_no','im.bl_no','im.epz_id','im.cnf_agent_master_id',
        'im.bl_date','im.package','im.value as pkg_value',DB::raw("2 as bill_type"))
        ->where('f.file_no',"LIKE","%{$search_text}%")
        ->whereNotNull('im.bl_no')
        ->where('im.cf_bill_status','0')
        ->orderBy('f.file_no','asc')
        ->orderBy('im.id')
        ->get();

        $imports = collect($imports)->merge($foc_list);

        $data = collect([]);
        if(!$imports->isEmpty())
        {
            $data = collect($imports)->groupBy('file_no')->map(function($q){
                return (object)[
                    'file_id'=> collect($q)->first()->file_id,
                    'file_no'=> collect($q)->first()->file_no,
                    'consignments' => $q
                ];
            })->values()->all();
        }
        return response()->json($data);
    }

    public function bl_list(Request $request)
    {
        $search_text = $request->search_text;
        $imports = DB::table('mbmcomm.import_master as im')
        ->join('mbmcomm.btb_master as b','im.btb_master_id','=','b.id')
        ->join('cm_file as f','b.file_id','=','f.id')
        ->leftJoin('mbmcomm.setup_cnf_agent_child as cf','im.cnf_agent_child_id','=','cf.id')
        ->select('im.id as import_master_id','b.file_id','f.file_no','im.transp_doc_no1 as bl_no','im.epz_id','cf.agent_master_id as cnf_agent_master_id',
        'im.transp_doc_date as bl_date','im.package','im.pkg_value',DB::raw("1 as bill_type"))
        ->where('im.transp_doc_no1',"LIKE","%{$search_text}%")
        ->where('im.cf_bill_status','0')
        ->whereNotNull('im.transp_doc_no1')
        ->orderBy('im.transp_doc_no1','asc')
        ->orderBy('im.id')
        ->get();
        $foc_list = DB::table('mbmcomm.import_foc as im')
        ->leftJoin('cm_file as f','im.file_id','=','f.id')
        ->select('im.id as import_master_id','im.file_id','f.file_no','im.bl_no','im.epz_id','im.cnf_agent_master_id',
        'im.bl_date','im.package','im.value as pkg_value',DB::raw("2 as bill_type"))
        ->where('im.bl_no',"LIKE","%{$search_text}%")
        ->whereNotNull('im.bl_no')
        ->where('im.cf_bill_status','0')
        ->orderBy('im.bl_no','asc')
        ->orderBy('im.id')
        ->get();
        $imports = collect($imports)->merge($foc_list);
        return response()->json($imports);
    }
}
