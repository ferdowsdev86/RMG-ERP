<?php

namespace App\Http\Controllers\Commercial\Export\BankSubmission;

use DB,Validator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Commercial\ExportMaster;

class BankSubmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       return view('commercial.export.export_bank_submission.export_bank_submission');
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbmcomm.export_master as e')
        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
        ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
        ->leftJoin('mr_buyer as byr', 'e.buyer_id', '=', 'byr.b_id')
        ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
        ->select('e.id','e.invoice_no','e.total_invoice_value',
        'e.bank_sub_date','e.bank_bill_no','e.negotiation_date','e.courier_no','e.statement_date',
        'e.description_date','e.payment_due_date','e.type','f.file_no', 'f.id as file_id',
         DB::raw("COALESCE(b.id,leanb.id) as bank_id"),
        DB::raw("COALESCE(b.bank_name,leanb.bank_name) as bank_name"),'byr.b_name')
        ->whereNotNull('e.payment_inv_sd_date')
        ->whereNotNull('e.type')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('e.invoice_no', 'like', "%{$request->search}%")
                ->orWhere('e.bank_bill_no', 'like', "%{$request->search}%")
                ->orWhere('f.file_no', 'like', "%{$request->search}%")
                ->orWhere('byr.b_name', 'like', "%{$request->search}%")
                ->orWhere('byr.b_shortname', 'like', "%{$request->search}%")
                ->orWhereRaw("COALESCE(b.bank_name,leanb.bank_name) LIKE ?","%$request->search%");
            });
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

    public function update(Request $request, $id)
    {
       $data['status'] = 'error';
       try {
           $bankSubmission = ExportMaster::find($id)->update(collect($request->all())->only([
                "bank_sub_date","bank_bill_no","negotiation_date","courier_no",
                "statement_date","description_date","payment_due_date","type"
           ])->merge([
               'updated_by'=>auth()->user()->id,
           ])->all());
           if($bankSubmission)
           {
                $data['status'] = 'success';
                $data['message'] = 'Data Update Successfully';
           }else{
                $data['message'] = 'Failed To Update!';
           }
       } catch (\Throwable $th) {
           $data['message'] = $th->getMessage();
       }
       return response()->json($data);
    }


}
