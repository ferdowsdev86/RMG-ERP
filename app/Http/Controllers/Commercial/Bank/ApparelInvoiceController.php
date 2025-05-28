<?php
namespace App\Http\Controllers\Commercial\Bank;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Commercial\ApparelInvoiceTracking;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Commercial\ExportChildPOInfo;
use App\Models\Commercial\ExportMaster;

class ApparelInvoiceController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 5000);
    }

    public function index()
    {
        // $offset = 901;
        // $limit = 300;
        // $invoices =  DB::table('mbmcomm.export_master as e')
        // ->join('cm_sales_contract as s', 'e.cm_sales_contract_id', 's.id')
        //  ->where([['s.lsa_status',1],['e.total_invoice_qty','>',0],['e.buyer_id',68]])
        // ->whereNull('total_actual_invoice_value')
        // // ->offset($offset)
        // // ->limit($limit)
        // ->get();
        // // dd($invoices);
        // DB::beginTransaction();
        // try {
        //     foreach ($invoices as $key => $invoice) {
        //         $total_value = 0;
        //         $exportChild = ExportChildPOInfo::where('export_master_id',$invoice->id)->get();
        //         foreach ($exportChild as $child) {
        //             $actual_value = number_format($child->actual_unit_price * $child->inv_qty,2,'.','');
        //             ExportChildPOInfo::findOrFail($child->id)->update(['actual_value' => $actual_value]);
        //             $total_value += $actual_value;
        //         }
        //         ExportMaster::findOrFail($invoice->id)->update(['actual_invoice_value' => $total_value,'total_actual_invoice_value' => $total_value]);
        //     }
        //     DB::commit();
        // } catch (\Throwable $th) {
        //     DB::rollBack();
        //     dd($th->getMessage());
        // }
        // dd('ok');
        $data['permission'] = auth()->user()->canany(['Apparel Invoice']);
        $data['current_date'] = date('Y-m-d');
        return view('commercial.bank.apparel-invoice', compact('data'));
    }

    public function dataTable(Request $request)
    {
        // DB::enableQueryLog();
        $invoice_no = isset($request->invoice_no) ? $request->invoice_no : null;
        $query = DB::table('mbmcomm.apparel_invoice_tracking as m')
            ->selectRaw("m.*,(SELECT GROUP_CONCAT(e.invoice_no SEPARATOR ', ')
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
            // dd($request->all());
            $userId = auth()->user()->id;
            if(isset($request->id) && !empty($request->id))
            {
                $master = ApparelInvoiceTracking::find($request->id);
                $master->update(collect($request->all())->only([
                    "code","payment_due_date","total_value","tt_charge",
                    "claimed_value","buyer_approved_value","ifc_received_value",
                    "ifc_charge_value","apparel_value","apparel_paid_value"
                ])->merge(['updated_by' => $userId])->all());
            }else{
                $master = ApparelInvoiceTracking::create(collect($request->all())->only([
                    "code","payment_due_date","total_value","tt_charge",
                    "claimed_value","buyer_approved_value","ifc_received_value",
                    "ifc_charge_value","apparel_value","apparel_paid_value"
                ])->merge(['created_by' => $userId])->all());
            }
            if($master)
            {
                if(isset($request->id) && !empty($request->id))
                {
                    ExportMaster::where('ait_id',$master->id)->update([
                    'buyer_adjustment_value' => null,
                    'buyer_approved_value' => null,
                    'ifc_received_value' => null,
                    'ifc_charge_value' => null,
                    'apparel_adjustment_value' => null,
                    'apparel_paid_value' => null,
                    'buyer_adjustment_type' => null,
                    'apparel_adjustment_type' => null,
                    'ait_id'=>null,
                    'ait_serial' => 0,
                    'payment_due_date' => null]);
                }
                foreach ($request->invoices as $key => $inv) {
                    ExportMaster::findOrFail($inv['id'])->update(collect($inv)->only(['buyer_adjustment_value','buyer_approved_value','ifc_received_value','ifc_charge_value',
                    'apparel_adjustment_value','apparel_paid_value','buyer_adjustment_type','apparel_adjustment_type'])->merge([
                        'ait_id'=>$master->id,
                        'ait_serial' => $key+1,
                        'payment_due_date' => $request->payment_due_date
                    ])->all());
                }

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
        $countries = [80,230,55,110,384,44,99,167];
        $invoices = DB::table('mbmcomm.export_master as e')
        ->leftJoin('mr_buyer as b', 'e.buyer_id','b.b_id')
        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id','s.id')
        ->leftJoin('bank as bn', 's.lc_open_bank_id', 'bn.id')
        ->leftJoin('bank as rbn', 's.ref_lien_bank_id', 'rbn.id')
        ->leftJoin('cm_file as f', 'e.file_id','f.id')
        ->leftJoin('hr_unit as u', 'f.hr_unit','u.hr_unit_id')
        ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
        ->selectRaw("e.id,e.invoice_no,
        f.file_no,u.hr_unit_short_name as unit,des.cnt_name,bn.short_code as bank_name,
        rbn.short_code as apparel_bank_name,e.ait_id,e.lsa_status,b.b_shortname,
        e.total_actual_invoice_value,e.total_invoice_value,e.country_id,
        e.buyer_adjustment_value,e.buyer_approved_value,e.ifc_received_value,e.ifc_charge_value,
        e.apparel_adjustment_value,e.apparel_paid_value,e.ait_serial
        ")
        ->when(!empty($id),function($q) use ($id){
            // $q->where(function($q) use ($id) {
            //     $q->where('e.ait_id', $id)
            //       ->orWhereNull('e.ait_id');
            // })
            $q->where('e.ait_id', $id)
            ->where('e.lsa_status', 1)->orderBy('e.ait_serial','asc');
        })
        ->when(empty($id),function($q){
            $q->whereNull('e.ait_id')->where('e.lsa_status',1)->orderBy('e.id','asc');
        })
        ->get();
        if(!$invoices->isEmpty())
        {
            $invoices = collect($invoices)->map(function($q) use ($countries){
                $q->checked = $q->ait_id ? true : false;
                $q->buyer_adjustment_type =  $q->buyer_adjustment_type ?? '2';
                $q->buyer_adjustment_value = $q->buyer_adjustment_value;
                $q->buyer_approved_value = $q->buyer_approved_value ?? $q->total_actual_invoice_value;
                $q->ifc_received_value = $q->ifc_received_value ?? null;
                $q->ifc_charge_value = $q->ifc_charge_value ?? null;
                $q->apparel_adjustment_type = $q->apparel_adjustment_type ?? '2';
                $q->apparel_adjustment_value = $q->ait_id ? $q->apparel_adjustment_value : (in_array($q->country_id,$countries) ? number_format(($q->total_invoice_value*0.03),2,'.','') : null);
                $q->apparel_paid_value = $q->ait_id ? $q->apparel_paid_value : number_format($q->total_invoice_value - $q->apparel_adjustment_value,2,'.','');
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
        e.elc_date,e.invoice_date,des.cnt_name,e.total_actual_invoice_value,e.total_invoice_value,e.buyer_adjustment_value,
        e.buyer_approved_value,e.ifc_received_value,e.ifc_charge_value,
        e.apparel_adjustment_value,e.apparel_paid_value,e.ait_serial,buyer_adjustment_type,apparel_adjustment_type")
        ->where('e.ait_id',$id)
        ->get()->groupBy('unit')->map(function($u,$ukey){
            $unit = (Object)[];
            $unit->name = $ukey;
            $unit->banks = collect($u)->groupBy('bank')->map(function($b,$bkey){
                $bank = (Object)[];
                $bank->name = $bkey;
                $bank->invoices = collect($b)->sortBy('ait_serial')->values();
                $bank->total_actual_invoice_value = number_format(collect($b)->sum('total_actual_invoice_value'),2,'.','');
                $bank->total_invoice_value = number_format(collect($b)->sum('total_invoice_value'),2,'.','');
                $bank->buyer_adjustment_value = number_format(collect($b)->sum('buyer_adjustment_value'),2,'.','');
                $bank->buyer_approved_value = number_format(collect($b)->sum('buyer_approved_value'),2,'.','');
                $bank->ifc_received_value = number_format(collect($b)->sum('ifc_received_value'),2,'.','');
                $bank->ifc_charge_value = number_format(collect($b)->sum('ifc_charge_value'),2,'.','');
                $bank->apparel_adjustment_value = number_format(collect($b)->sum('apparel_adjustment_value'),2,'.','');
                $bank->apparel_paid_value = number_format(collect($b)->sum('apparel_paid_value'),2,'.','');
                return $bank;
            })->values();
            $unit->total_actual_invoice_value = number_format(collect($unit->banks)->sum('total_actual_invoice_value'),2,'.','');
            $unit->total_invoice_value = number_format(collect($unit->banks)->sum('total_invoice_value'),2,'.','');
            $unit->buyer_adjustment_value = number_format(collect($unit->banks)->sum('buyer_adjustment_value'),2,'.','');
            $unit->buyer_approved_value = number_format(collect($unit->banks)->sum('buyer_approved_value'),2,'.','');
            $unit->ifc_received_value = number_format(collect($unit->banks)->sum('ifc_received_value'),2,'.','');
            $unit->ifc_charge_value = number_format(collect($unit->banks)->sum('ifc_charge_value'),2,'.','');
            $unit->apparel_adjustment_value = number_format(collect($unit->banks)->sum('apparel_adjustment_value'),2,'.','');
            $unit->apparel_paid_value = number_format(collect($unit->banks)->sum('apparel_paid_value'),2,'.','');
            return $unit;
        })->values();
        return response()->json($data);
    }

    public function apparel_payment_received_details(int $id)
    {
         $data = DB::table('mbmcomm.export_master as e')
        ->join('mbmcomm.apparel_invoice_tracking as a', 'e.ait_id','a.id')
        ->join('cm_sales_contract as s', 'e.cm_sales_contract_id','s.id')
        ->join('bank as bn', 's.lc_open_bank_id', 'bn.id')
         ->leftJoin('bank as rbn', 's.ref_lien_bank_id', 'rbn.id')
        ->join('cm_file as f', 'e.file_id','f.id')
        ->join('hr_unit as u', 'f.hr_unit','u.hr_unit_id')
        ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
        ->selectRaw("a.id,a.code,a.total_value,a.payment_due_date,u.hr_unit_short_name as unit,bn.short_code as bank,e.invoice_no,e.elc_no,
        e.elc_date,e.invoice_date,des.cnt_name,e.total_actual_invoice_value,e.total_invoice_value,e.buyer_adjustment_value,
        e.buyer_approved_value,e.ifc_received_value,e.ifc_charge_value,rbn.bank_name as apparel_bank_name,
        e.apparel_adjustment_value,e.apparel_paid_value,e.ait_serial,buyer_adjustment_type,apparel_adjustment_type")
        ->where('e.ait_id',$id)
        ->get();
        return response()->json($data);
    }

    public function apparel_payment_received(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            // dd($request->all());
            $userId = auth()->user()->id;
            $master = ApparelInvoiceTracking::find($request->id);
            $master->update(collect($request->all())->only([
                "code","apparel_dad_date","total_value","tt_charge",
                "claimed_value","buyer_approved_value","ifc_received_value",
                "ifc_charge_value","apparel_value","apparel_paid_value"
            ])->merge(['updated_by' => $userId])->all());

            if($master)
            {
                foreach ($request->invoices as $key => $inv) {
                    ExportMaster::findOrFail($inv['id'])->update(collect($inv)->only(['buyer_adjustment_value','buyer_approved_value','ifc_received_value','ifc_charge_value',
                    'apparel_adjustment_value','apparel_paid_value','buyer_adjustment_type','apparel_adjustment_type'])->merge([
                        'apparel_dad_status' => 1
                    ])->all());
                }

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
}
