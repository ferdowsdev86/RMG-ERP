<?php
namespace App\Http\Controllers\Commercial\Export\CFExportBill;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Models\Commercial\CFExportBillMaster;
use App\Models\Commercial\CFImportBillMaster;
use App\Models\Commercial\ImportBillCategory;

class CFExportBillController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }

    public function index()
    {
        $data['categories'] = collect(ImportBillCategory::with('export_types')->where('status','1')->where('imp_exp','LIKE','%2%')->orderBy('sorting','asc')->orderBy('type','asc')->get())->map(function($q){
            return (object)[
                'imp_bill_cat_id' => $q->id,
                'cat_name' => $q->cat_name,
                'type' => $q->type,
                'type_list' => collect($q->export_types)->map(function($t){
                    return (object)[
                        'type_id'     => $t->id,
                        'type_name'   => $t->type_name,
                        'calculation' => $t->calculation,
                        'amount'      => ''
                    ];
                })
            ];
        })->groupBy('type');
        return view('commercial.export.cf-export-bill.index', compact('data'));
    }

    public function list(Request $request) {

        $query = DB::table('mbmcomm.cf_export_bill_master AS a')
        ->join('mbmcomm.export_master as e','a.export_master_id','=','e.id')
        ->orderBy('a.id', 'DESC')
        ->select('a.*','e.invoice_no',DB::raw("DATE_FORMAT(a.created_at,'%d-%b-%Y') as created_at"),'e.bl_no',DB::raw("DATE_FORMAT(e.bl_date,'%d-%b-%Y') as bl_date"));
        return $this->commService->sortPaginate($query, $request);

    }

    public function store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            $bill_no_exist_check = DB::table('mbmcomm.cf_export_bill_master')->where('export_master_id',$request->export_master_id)->when(!empty($request->id),function($q) use ($request){
                $q->where('id','<>',$request->id);
            })->exists();
            if($bill_no_exist_check)
            {
                $data['message'] = "This Invoice already exist!";
                return response()->json($data);
            }

            $collection = collect($request->all())->only(['export_master_id','total_micellaneous_cost', 'total_charge', 'grand_total']);
            $collection = empty($request->id) ? $collection->merge(['created_by' => auth()->user()->id]) : $collection->merge(['updated_by' => auth()->user()->id]);
            if(!empty($request->id))
            {
                $bill_master = CFExportBillMaster::with('bill_child')->findOrFail($request->id);
                $bill_master->update($collection->all());
            }else{
                $bill_master = CFExportBillMaster::create($collection->all());
                $bill_master = CFExportBillMaster::with('bill_child')->find($bill_master->id);
            }
            if($bill_master)
            {
                if(empty($request->id))
                {
                    DB::table('mbmcomm.export_master')->where('id',$request->export_master_id)->update(['cf_bill_status'=>'1']);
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
                $data['value'] =  DB::table('mbmcomm.cf_export_bill_master AS a')
                ->join('mbmcomm.export_master as e','a.export_master_id','=','e.id')
                ->where('a.id',$bill_master->id)
                ->orderBy('a.id', 'DESC')
                ->select('a.*','e.invoice_no',DB::raw("DATE_FORMAT(a.created_at,'%d-%b-%Y') as created_at"))
                ->first();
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
            $bill_master = CFExportBillMaster::with('export_master','has_bill_child')->findOrFail($id);
            if($bill_master)
            {
                $bill = (object)[];
                $bill->id = $bill_master->id;
                $bill->export_master_id = $bill_master->export_master_id;
                $bill->invoice_no = $bill_master->export_master->invoice_no;
                $bill->total_invoice_value = $bill_master->export_master->total_invoice_value;
                $bill->bl_no = $bill_master->export_master->bl_no;
                $bill->bl_date = $bill_master->export_master->bl_date;
                $bill->total_micellaneous_cost = $bill_master->total_micellaneous_cost;
                $bill->total_charge = $bill_master->total_charge;
                $bill->grand_total = $bill_master->grand_total;
                $bill->total_invoice_qty = $bill_master->export_master->total_invoice_qty;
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
    public function invoice_list(string $search_text)
    {
        $data = DB::table('mbmcomm.export_master')
        ->selectRaw('id,invoice_no,total_invoice_qty,total_invoice_value,bl_no,bl_date')
        ->where('invoice_no',"LIKE","%{$search_text}%")
        ->where('cf_bill_status','0')
        ->whereIn('lc_type',[1,2])//1=Sales Contract,2=ELC
        ->orderBy('invoice_no')
        ->get();
        return response()->json($data);
    }
}
