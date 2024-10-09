<?php
namespace App\Http\Controllers\Commercial\Bank;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Commercial\ApparelInvoiceTracking;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Commercial\ExportMaster;

class ApparelInvoiceController extends Controller
{
    public function index()
    {
        $data['permission'] = auth()->user()->canany(['Apparel Invoice']);
        $data['current_date'] = date('Y-m-d');
        return view('commercial.bank.apparel-invoice', compact('data'));
    }

    public function dataTable(Request $request)
    {
        // DB::enableQueryLog();
        $invoice_no = isset($request->invoice_no) ? $request->invoice_no : null;
        $query = DB::table('mbmcomm.apparel_invoice_tracking as m')
            ->selectRaw("m.id,m.code,m.payment_due_date,m.total_value,(SELECT GROUP_CONCAT(e.invoice_no SEPARATOR ', ')
                    FROM mbmcomm.export_master as e WHERE e.ait_id = m.id) as invoices")
            ->when(isset($request->search) && !empty($request->search), function ($q) use ($request) {
                $q->where(function ($o) use ($request) {
                    $o->where('m.code', 'like', "%{$request->search}%");
                });
            })
            ->when(isset($request->code) && !empty($request->code), function ($q) use ($request) {
                $q->where('m.code', 'like', "%{$request->code}%");
            })
            ->when(!empty($invoice_no), function ($q) use ($invoice_no) {
                $q->where(function ($subQuery) use ($invoice_no) {
                    $subQuery->whereRaw("
                       (SELECT GROUP_CONCAT(e.invoice_no SEPARATOR ', ')
                    FROM mbmcomm.export_master as e WHERE e.ait_id = m.id) LIKE ?
                    ", ["%{$invoice_no}%"]);
                });
            })
            ->when(isset($request->orderBy) && !empty($request->orderBy), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!isset($request->orderBy) && empty($request->orderBy), function ($q) use ($request) {
                $q->orderByDesc('m.id');
            });

            if (isset($request->excel) && $request->excel == true) {
                return $this->exportToExcel($query);
            }
            if ($request->per_page == 'All' && $query->count() > 0) {
                $per_page = $query->count();
            } else if ($request->per_page == 'All' && $query->count() == 0) {
                $per_page = 1;
            } else {
                $per_page = $request->per_page;
            }
            $query = $query->paginate($per_page);
            // dd(DB::getQueryLog());

            return new QueryBuilderBaseDataTableCollection($query);
    }

    private function exportToExcel($query)
    {
        $filename = 'apparel-invoice-tracking-list.xlsx';

        $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row){
            return [
                'ERP Code' => $row->code,
                'TTL Value ($)' => $row->total_value,
                'Date' => $row->payment_due_date,
                'Invoices' => $row->invoices,
            ];
        });
        return response()->json(['download' => url('/').'/'.$filename]);
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $userId = auth()->user()->id;
            if(isset($request->id) && !empty($request->id))
            {
                $master = ApparelInvoiceTracking::find($request->id);
                $master->update(collect($request->all())->only(['code','payment_due_date','total_value'])->merge(['updated_by' => $userId])->all());
            }else{
                $master = ApparelInvoiceTracking::create(collect($request->all())->only(['code','payment_due_date','total_value'])->merge(['created_by' => $userId])->all());
            }
            if($master)
            {
                ExportMaster::where('ait_id',$master->id)->update(['ait_id'=>null,'payment_due_date' => null]);
                ExportMaster::whereIn('id',$request->invoices)->update(['ait_id'=>$master->id,'payment_due_date' => $request->payment_due_date]);
                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'Data hsa been saved';
            }else{
                DB::rollBack();
                $data['message'] = 'Failed to save data';
            }
        } catch (\Exception $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function invoice_list(Request $request)
    {
        $id = isset($request->id) ? $request->id : null;
        $invoices = DB::table('mbmcomm.export_master as e')
        ->leftJoin('mr_buyer as b', 'e.buyer_id','b.b_id')
        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id','s.id')
        ->leftJoin('bank as bn', 's.lc_open_bank_id', 'bn.id')
        ->leftJoin('cm_file as f', 'e.file_id','f.id')
        ->leftJoin('hr_unit as u', 'f.hr_unit','u.hr_unit_id')
        ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
        ->selectRaw("e.id,e.invoice_no,e.invoice_date,e.ex_factory_date,b.b_shortname,e.elc_no,e.elc_date,
        f.file_no,u.hr_unit_short_name as unit,e.total_invoice_value,des.cnt_name,bn.short_code as bank_name,e.ait_id,e.lsa_status")
        ->when(!empty($id),function($q) use ($id){
            $q->where(function($q) use ($id) {
                $q->where('e.ait_id', $id)
                  ->orWhereNull('e.ait_id');
            })->where('e.lsa_status', 1)->orderByDesc('e.ait_id');
        })
        ->when(empty($id),function($q){
            $q->whereNull('e.ait_id')->where('e.lsa_status',1)->orderBy('e.id','asc');
        })

        ->get();
        if(!$invoices->isEmpty())
        {
            $invoices = collect($invoices)->map(function($q){
                $q->checked = $q->ait_id ? true : false;
                return $q;
            });
        }
        return response()->json($invoices);

    }

    public function show(int $id)
    {
        $data = DB::table('mbmcomm.export_master as e')
        ->join('mbmcomm.apparel_invoice_tracking as a', 'e.ait_id','a.id')
        ->join('cm_sales_contract as s', 'e.cm_sales_contract_id','s.id')
        ->join('bank as bn', 's.lc_open_bank_id', 'bn.id')
        ->join('cm_file as f', 'e.file_id','f.id')
        ->join('hr_unit as u', 'f.hr_unit','u.hr_unit_id')
        ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
        ->selectRaw("a.id,a.code,a.total_value,a.payment_due_date,u.hr_unit_short_name as unit,bn.short_code as bank,e.invoice_no,e.elc_no,
        e.elc_date,e.invoice_date,e.total_invoice_value,des.cnt_name")
        ->where('e.ait_id',$id)
        ->get()->groupBy('unit')->map(function($u,$ukey){
            $unit = (Object)[];
            $unit->name = $ukey;
            $unit->banks = collect($u)->groupBy('bank')->map(function($b,$bkey){
                $bank = (Object)[];
                $bank->name = $bkey;
                $bank->invoices = collect($b)->values();
                $bank->total_value = collect($b)->sum('total_invoice_value');
                return $bank;
            })->values();
            $unit->total_value = collect($unit->banks)->sum('total_value');
            return $unit;
        })->values();
        return response()->json($data);
    }
}
