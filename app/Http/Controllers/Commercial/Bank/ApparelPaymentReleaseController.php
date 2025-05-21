<?php
namespace App\Http\Controllers\Commercial\Bank;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\ExportMaster;
use App\Models\Commercial\ApparelPaymentRelease;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use Rap2hpoutre\FastExcel\FastExcel;

class ApparelPaymentReleaseController extends Controller
{
    public function index()
    {
        if(!auth()->user()->canany(['Apparel Payment Release'])) return;
        return view('commercial.bank.apparel-payment-release');
    }

    public function dataTable(Request $request)
    {
        // DB::enableQueryLog();
        $invoice_no = isset($request->invoice_no) ? $request->invoice_no : null;
        $ait_code = isset($request->tt_code) ? $request->tt_code : null;
        $query = DB::table('mbmcomm.apparel_payment_release as apr')
        ->join('mbmcomm.export_master as e','apr.id','e.apr_id')
        ->join('mbmcomm.apparel_invoice_tracking as ait','ait.id','e.ait_id')
        ->selectRaw("apr.*,GROUP_CONCAT(DISTINCT ait.code SEPARATOR ', ') as tt_code,GROUP_CONCAT(e.invoice_no SEPARATOR ', ') as invoices")
        ->when(isset($request->search) && !empty($request->search), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('apr.code', 'like', "%{$request->search}%");
            });
        })
        ->when(isset($request->code) && !empty($request->code), function ($q) use ($request) {
            $q->where('apr.code', 'like', "%{$request->code}%");
        })
        ->when(isset($request->from_date) && !empty($request->from_date) && isset($request->to_date) && !empty($request->to_date), function ($q) use ($request) {
            $q->whereBetween('apr.paid_date', [$request->from_date,$request->to_date]);
        })
        ->when(!empty($invoice_no), function ($q) use ($invoice_no) {
            $q->whereExists(function ($subQuery) use ($invoice_no) {
                $subQuery->select(DB::raw(1))
                    ->from('mbmcomm.export_master as sub_e')
                    ->whereColumn('sub_e.apr_id', 'apr.id')
                    ->where('sub_e.invoice_no', 'like', "%{$invoice_no}%");
            });
        })
        ->when(!empty($ait_code), function ($q) use ($ait_code) {
            $q->whereExists(function ($subQuery) use ($ait_code) {
                $subQuery->select(DB::raw(1))
                    ->from('mbmcomm.export_master as sub_e')
                    ->join('mbmcomm.apparel_invoice_tracking as sub_ait', 'sub_ait.id', '=', 'sub_e.ait_id')
                    ->whereColumn('sub_e.apr_id', 'apr.id')
                    ->where('sub_ait.code', 'like', "%{$ait_code}%");
            });
        })
        ->when(!isset($request->orderBy) && empty($request->orderBy), function ($q) use ($request) {
            $q->orderByDesc('apr.id');
        })
        ->groupBy('apr.id');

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
        $filename = 'apparel-payment-release-list.xlsx';

        $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row){
            return [
                'Ref. Code' => $row->code,
                'Custom Value ($)' => (float) $row->apparel_value,
                'Paid Value ($)' => (float) $row->paid_value,
                'Paid Date' => $row->paid_date,
                'TT Code' => $row->tt_code,
                'Invoices' => $row->invoices,
            ];
        });
        return response()->json(['download' => url('/').'/'.$filename]);
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        $data['message'] = "Failed";
        DB::beginTransaction();
        try {
            $apr_data = ApparelPaymentRelease::create([
                'code' => $request->code,
                'paid_date' => $request->paid_date,
                'apparel_value' => number_format(collect($request->invoices)->sum('total_invoice_value'),2,'.',''),
                'paid_value' => number_format(collect($request->invoices)->sum('apparel_paid_value'),2,'.',''),
                'created_by' => auth()->user()->id
            ]);
            if($apr_data)
            {
                $counter = 0;
                foreach ($request->invoices as $inv) {
                    $expInv = ExportMaster::findOrFail($inv['id']);
                    $expInv->apparel_adjustment_value = $inv['apparel_adjustment_value'];
                    $expInv->apparel_adjustment_type = $inv['apparel_adjustment_type'];
                    $expInv->apparel_paid_value = $inv['apparel_paid_value'];
                    $expInv->apr_id = $apr_data->id;
                    $expInv->apparel_pmnt_rls_status = 1;
                    if($expInv->save())
                    {
                        $counter++;
                    }
                }
                if(count($request->invoices) == $counter)
                {
                    DB::commit();
                    $data['status'] = 'success';
                    $data['message'] = 'Payment data save successfully';
                }else{
                    DB::rollBack();
                }
            }
            
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }


    public function invoice_list()
    {
        $invoices = DB::table("mbmcomm.apparel_invoice_tracking as ait")
        ->join('mbmcomm.export_master as e','ait.id','e.ait_id')
        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id','s.id')
        ->leftJoin('bank as bn', 's.lc_open_bank_id', 'bn.id')
        ->leftJoin('cm_file as f', 'e.file_id','f.id')
        ->leftJoin('hr_unit as u', 'f.hr_unit','u.hr_unit_id')
        ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
        ->whereNotNull('ait.apparel_dad_date')
        ->where([['e.apparel_dad_status',1],['e.apparel_pmnt_rls_status',2]])
        ->selectRaw("e.id,e.invoice_no,e.total_actual_invoice_value,e.total_invoice_value,
        e.buyer_adjustment_value,e.buyer_approved_value,e.ifc_received_value,e.ifc_charge_value,
        e.apparel_adjustment_value,e.apparel_paid_value,e.ait_serial,e.buyer_adjustment_type,e.apparel_adjustment_type,
        f.file_no,u.hr_unit_short_name as unit,des.cnt_name,bn.short_code as bank_name,e.ait_id,ait.code,e.eta_destination_date,
        s.lc_open_bank_id as bank_id,f.hr_unit as unit_id,e.file_id")
        ->orderBy('ait.id','asc')
        ->orderBy('f.hr_unit','asc')
        ->orderBy('s.lc_open_bank_id','asc')
        ->orderBy('e.ait_serial','asc')
        ->get();

        $ait_ids = $invoices->pluck('ait_id')->unique()->all();
        $unit_ids = $invoices->pluck('unit_id')->unique()->all();
        $file_ids = $invoices->pluck('file_id')->unique()->all();
        $bank_ids = $invoices->pluck('bank_id')->unique()->all();

        $data['ait_list'] = DB::table('mbmcomm.apparel_invoice_tracking')->whereIn('id',$ait_ids)->select('id','code as name')->get();
        $data['unit_list'] = DB::table('hr_unit')->whereIn('hr_unit_id',$unit_ids)->select('hr_unit_id as id','hr_unit_short_name as name')->get();
        $data['file_list'] = DB::table('cm_file')->whereIn('id',$file_ids)->select('id','file_no as name')->get();
        $data['bank_list'] = DB::table('bank')->whereIn('id',$bank_ids)->select('id','short_code as name')->get();
        $data['invoices'] = $invoices->map(function($q){
            $q->checked = false;
            return $q;
        })->values();

        return response()->json($data);
    }

    public function show(int $id)
    {
        $invoices = DB::table("mbmcomm.apparel_invoice_tracking as ait")
        ->join('mbmcomm.export_master as e','ait.id','e.ait_id')
        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id','s.id')
        ->leftJoin('bank as bn', 's.lc_open_bank_id', 'bn.id')
        ->leftJoin('cm_file as f', 'e.file_id','f.id')
        ->leftJoin('hr_unit as u', 'f.hr_unit','u.hr_unit_id')
        ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
        ->selectRaw("e.id,e.invoice_no,e.total_actual_invoice_value,e.total_invoice_value,
        e.buyer_adjustment_value,e.buyer_approved_value,e.ifc_received_value,e.ifc_charge_value,
        e.apparel_adjustment_value,e.apparel_paid_value,e.ait_serial,e.buyer_adjustment_type,e.apparel_adjustment_type,
        f.file_no,u.hr_unit_short_name as unit,des.cnt_name,bn.short_code as bank_name,e.ait_id,ait.code,e.eta_destination_date,
        s.lc_open_bank_id as bank_id,f.hr_unit as unit_id,e.file_id")
        ->where('e.apr_id',$id)
        ->orderBy('ait.id','asc')
        ->orderBy('f.hr_unit','asc')
        ->orderBy('s.lc_open_bank_id','asc')
        ->orderBy('e.ait_serial','asc')
        ->get()->sortBy('unit_id')->groupBy('unit_id')->map(function($u){
            $unit = (Object)[];
            $unit->name = $u->first()->unit;
            $unit->banks = $u->groupBy('bank_id')->map(function($b){
                $bank = (Object)[];
                $bank->name = $b->first()->bank_name;
                $bank->invoices = $b->sortBy('ait_id')->values();
                $bank->custom_value = number_format($b->sum('total_invoice_value'),2,'.','');
                $bank->total_paid = number_format($b->sum('apparel_paid_value'),2,'.','');
                $bank->total_invoice = $b->count();
                return $bank;
            })->values();
            $unit->custom_value = number_format($u->sum('total_invoice_value'),2,'.','');
            $unit->total_paid = number_format($u->sum('apparel_paid_value'),2,'.','');
            $unit->total_invoice = collect($unit->banks)->sum('total_invoice');
            return $unit;
        })->values();
        return response()->json($invoices);
    }
    
}
