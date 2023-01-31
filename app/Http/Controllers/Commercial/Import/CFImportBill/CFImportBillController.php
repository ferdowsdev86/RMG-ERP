<?php

namespace App\Http\Controllers\Commercial\Import\CFImportBill;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\CFImportBillMaster;
use App\Services\Common\CommonService;
use App\Models\Commercial\ImportBillCategory;

class CFImportBillController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }

    public function index()
    {
        $data['categories'] = collect(ImportBillCategory::with('types')->where('status','1')->orderBy('id','asc')->orderBy('type','asc')->get())->map(function($q){
            return (object)[
                'imp_bill_cat_id' => $q->id,
                'cat_name' => $q->cat_name,
                'type' => $q->type,
                'type_list' => collect($q->types)->map(function($t){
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

        $query = DB::table('mbmcomm.cf_import_bill_master AS a')
        ->join('mbmcomm.import_master as im','a.import_master_id','=','im.id')
        ->join('cm_file as f','a.file_id','=','f.id')
        ->orderBy('a.id', 'DESC')
        ->select('a.*','f.file_no','im.transp_doc_no1 as bl_no','im.transp_doc_date as bl_date','im.package','im.pkg_value');
        return $this->commService->sortPaginate($query, $request);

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

            $collection = collect($request->all())->only(['bill_no', 'file_id', 'import_master_id', 'total_micellaneous_cost', 'total_charge', 'grand_total']);
            $collection = $request->id ? $collection->merge(['created_by' => auth()->user()->id]) : $collection->merge(['updated_by' => auth()->user()->id]);
            if($request->id)
            {
                $bill_master = CFImportBillMaster::with('bill_child')->findOrFail($request->id);
                $bill_master->update($collection->all());
            }else{
                $bill_master = CFImportBillMaster::create($collection->all());
                
                $bill_master = CFImportBillMaster::with('bill_child')->find($bill_master->id);
            }
            if($bill_master)
            {
                if(!empty($request->id))
                {
                    DB::table('mbmcomm.import_master')->where('id',$request->import_master_id)->update(['cf_bill_status'=>'1']);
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
          
                $data['value'] =  DB::table('mbmcomm.cf_import_bill_master AS a')
                ->join('mbmcomm.import_master as im','a.import_master_id','=','im.id')
                ->join('cm_file as f','a.file_id','=','f.id')
                ->where('a.id',$bill_master->id)
                ->orderBy('a.id', 'DESC')
                ->select('a.*','f.file_no','im.transp_doc_no1 as bl_no','im.transp_doc_date as bl_date','im.package','im.pkg_value')
                ->first();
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
            $bill_master = CFImportBillMaster::with('import_master','cm_file','has_bill_child')->findOrFail($id);
            if($bill_master)
            {
                $bill = (object)[];
                $bill->id = $bill_master->id;
                $bill->import_master_id = $bill_master->import_master_id;
                $bill->bill_no = $bill_master->bill_no;
                $bill->bill_date = date('d-M-Y',strtotime($bill_master->created_at));
                $bill->total_micellaneous_cost = $bill_master->total_micellaneous_cost;
                $bill->total_charge = $bill_master->total_charge;
                $bill->grand_total = $bill_master->grand_total;
                $bill->file_id = $bill_master->file_id;
                $bill->file_no = $bill_master->cm_file->file_no;
                $bill->bl_no = $bill_master->import_master->transp_doc_no1;
                $bill->bl_date = $bill_master->import_master->transp_doc_date;
                $bill->package = $bill_master->import_master->package;
                $bill->pkg_value = $bill_master->import_master->pkg_value;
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
        ->select('im.id as import_master_id','b.file_id','f.file_no','im.transp_doc_no1 as bl_no','im.transp_doc_date as bl_date','im.package','im.pkg_value')
        ->where('f.file_no',"LIKE","%{$search_text}%")
        ->where('im.cf_bill_status','0')
        ->whereNotNull('im.transp_doc_no1')
        ->orderBy('im.id')
        ->get();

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
}
