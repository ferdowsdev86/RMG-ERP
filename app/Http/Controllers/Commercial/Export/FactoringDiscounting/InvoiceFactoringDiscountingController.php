<?php
namespace App\Http\Controllers\Commercial\Export\FactoringDiscounting;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\ExportMaster;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class InvoiceFactoringDiscountingController extends Controller
{
    public function index()
    {
        if(!auth()->user()->canany(['Factoring & Discounting']))
        {
            return $this->backWithError('You don\'t have permission to access this page');
        }

        $data = [
            'units' => DB::table('hr_unit')->select('hr_unit_id','hr_unit_short_name')->get()->keyBy('hr_unit_id'),
            'buyers' => DB::table('mr_buyer')->select('b_id','b_name')->get()->keyBy('b_id'),
            'banks' => DB::table('bank')->select('id','short_code')->whereNotIn('id',[1,2])->get()->keyBy('id'),
            'countries' => DB::table('mr_country')->select('cnt_id','cnt_name')->get(),
            'permission' => auth()->user()->can('Factoring & Discounting')
        ];
        return view('commercial.export.discounting-factoring.index',compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbmcomm.export_master as e')
        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
        ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
        ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
        ->select('e.id','e.buyer_id','f.hr_unit as unit_id','e.invoice_no','e.bl_no','e.bl_date','e.vessel_sail',
        DB::raw(" DATEDIFF(CURDATE(), e.vessel_sail) AS total_days"),
        'e.ex_factory_date','e.payment_inv_sd_date','bank_bill_no',
        DB::raw("REPLACE(FORMAT(IFNULL(e.total_invoice_value,0),2),',','') as total_invoice_value"),
        'f.file_no', DB::raw("COALESCE(s.lc_open_bank_id,elc.lean_bank_id) as bank_id"),'c.cnt_name',
        'e.total_invoice_qty')
        ->whereNull('e.type')
        ->whereNotNull('e.bank_sub_date')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('e.invoice_no', 'like', "%{$request->search}%")
                ->orWhere('f.file_no', 'like', "%{$request->search}%")
                ->orWhere('e.bank_bill_no', 'like', "%{$request->search}%")
                ->orWhere('c.cnt_name', 'like', "%{$request->search}%");
            });
        })
        ->when(!empty($request->unit_id),function($q) use ($request){
            $q->where('f.hr_unit',$request->unit_id);
        })
        ->when(!empty($request->buyer_id),function($q) use ($request){
            $q->where('e.buyer_id',$request->buyer_id);
        })
        ->when(!empty($request->cnt_id),function($q) use ($request){
            $q->where('e.country_id',$request->cnt_id);
        })
        ->when(!empty($request->bank_id),function($q) use ($request){
            $q->whereRaw("COALESCE(s.lc_open_bank_id,elc.lean_bank_id) = ?",[$request->bank_id]);
        })
        ->when(!empty($request->file_no),function($q) use ($request){
            $q->where('f.file_no','LIKE',"%".$request->file_no."%");
        })
        ->when(!empty($request->invoice_no),function($q) use ($request){
            $q->where('e.invoice_no','LIKE',"%".$request->invoice_no."%");
        })
        ->when(!empty($request->bl_no),function($q) use ($request){
            $q->where('e.bl_no','LIKE',"%".$request->bl_no."%");
        })
        ->when(!empty($request->bank_bill_no),function($q) use ($request){
            $q->where('e.bank_bill_no','LIKE',"%".$request->bank_bill_no."%");
        })
        ->when(!empty($request->from_exfty_date) && !empty($request->to_exfty_date),function($s) use ($request){
            $s->whereBetween('e.ex_factory_date',[$request->from_exfty_date,$request->to_exfty_date]);
        })
        ->when(!empty($request->from_bl_date) && !empty($request->to_bl_date),function($s) use ($request){
            $s->whereBetween('e.bl_date',[$request->from_bl_date,$request->to_bl_date]);
        })
        ->when(!empty($request->from_vessel_sail_date) && !empty($request->to_vessel_sail_date),function($s) use ($request){
            $s->whereBetween('e.vessel_sail',[$request->from_vessel_sail_date,$request->to_vessel_sail_date]);
        })
        ->when(!empty($request->from_ps_date) && !empty($request->to_ps_date),function($s) use ($request){
            $s->whereBetween('e.payment_inv_sd_date',[$request->from_ps_date,$request->to_ps_date]);
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('e.id');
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

    public function update(Request $request)
    {
        $data['status'] = 'error';
        try {
            $updated = ExportMaster::whereIn('id',$request->invoice_ids)->update(['type' => $request->type]);
            if($updated)
            {
                $data['status'] = 'success';
                $data['message'] = 'Type updated successfully';
            }else{
                $data['message'] = 'Failed to update';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

}

