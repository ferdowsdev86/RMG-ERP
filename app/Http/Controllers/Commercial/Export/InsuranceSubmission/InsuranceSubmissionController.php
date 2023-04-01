<?php

namespace App\Http\Controllers\Commercial\Export\InsuranceSubmission;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Commercial\ExportMaster;
use App\Models\Commercial\Export\InsuranceSubmission;
use DB;

class InsuranceSubmissionController extends Controller
{
    //
    public function index()
    {
        $exports = DB::table('mbmcomm.export_master')
            ->select('invoice_no', 'insurance_submit_id')
            ->whereNotNull('insurance_submit_id')
            ->orderBy('insurance_serial_no','asc')
            ->get()
            ->groupBy('insurance_submit_id');

        $data['insurance_submission'] = collect(DB::table('mbmcomm.export_insurance_submission')
                ->orderByDesc('id')
                ->get())->map(function ($q) use ($exports) {
            $export = isset($exports[$q->id]) ? $exports[$q->id] : "";
            $q->invoice_no = collect($export)->count() > 0 ? implode(', ', collect($export)->pluck('invoice_no')->all()) : "";
            return $q;
        });

        $data['date'] = date('Y-m-d');
        return view('commercial.export.insurance_submission.index', compact('data'));
    }

    public function store(Request $request)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {

            $invoice = collect($request->invoices)->first();
            $insuranceSubmission = InsuranceSubmission::create([
                'code' => date('ymdHis'),
                'total_invoice_value' => $request->total_invoice_value,
                'total_premium_amount' => $request->total_freight_taka,
                'date' => $request->date,
                'created_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            if ($insuranceSubmission) {
                if(count($request->invoices) > 0)
                {
                    foreach ($request->invoices as $key => $invoice) {
                        ExportMaster::find($invoice['id'])->update(['insurance_submit_id' => $insuranceSubmission->id,'insurance_serial_no' => $key+1]);
                    }
                }
                
            }

            $exports = DB::table('mbmcomm.export_master')
                ->select('invoice_no', 'insurance_submit_id')
                ->where('insurance_submit_id', $insuranceSubmission->id)
                ->orderBy('insurance_serial_no','asc')
                ->get();

            $collection = DB::table('mbmcomm.export_insurance_submission')
                ->where('id', $insuranceSubmission->id)
                ->first();

            $collection->invoice_no = collect($exports)->count() > 0 ? implode(', ', collect($exports)->pluck('invoice_no')->all()) : "";

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = $collection;
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
    public function update(Request $request)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {
           
            $exportMasterArray = DB::table('mbmcomm.export_master')
                ->where('insurance_submit_id', $request->id)
                ->pluck('id')
                ->unique()
                ->filter()
                ->all();

            $selectInvoiceArray = collect($request->invoices)->pluck('id')->all();
            $selectDiffArray = array_diff($exportMasterArray, $selectInvoiceArray);

            $invoice = collect($request->invoices)->first();
            $insuranceSubmission = InsuranceSubmission::find($request->id)->update([
                'total_invoice_value' => $request->total_invoice_value,
                'total_premium_amount' => $request->total_freight_taka,
                'date' => $request->date,
                'updated_by' => auth()->user()->id,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            if ($insuranceSubmission) {
                if(count($request->invoices) > 0)
                {
                    foreach ($request->invoices as $key => $invoice) {
                        ExportMaster::find($invoice['id'])->update(['insurance_submit_id' => $request->id,'insurance_serial_no' => $key+1]);
                    }
                }
                
                if (count($selectDiffArray) > 0) {
                    ExportMaster::whereIn('id', $selectDiffArray)->update(['insurance_submit_id' => null,'insurance_serial_no'=>null]);
                }
            }
            
            $exports = DB::table('mbmcomm.export_master')
                ->select('invoice_no', 'insurance_submit_id')
                ->where('insurance_submit_id', $request->id)
                ->orderBy('insurance_serial_no','asc')
                ->get();

            $collection = DB::table('mbmcomm.export_insurance_submission')
                ->where('id', $request->id)
                ->first();

            $collection->invoice_no = collect($exports)->count() > 0 ? implode(', ', collect($exports)->pluck('invoice_no')->all()) : "";

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = $collection;
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function edit(int $id)
    {
        $invoices = DB::table('mbmcomm.export_master as a')
            ->select(
                'a.id',
                'a.insurance_no',
                'a.ex_factory_date',
                'a.staffing_date',
                'a.invoice_no',
                'a.total_invoice_value',
                'a.insurance_charge',
            )
            ->where('a.insurance_submit_id', $id)
            ->orderBy('insurance_serial_no','asc')
            ->get();
        return response()->json($invoices);
    }

    public function view(int $id)
    {
        $data = DB::table('mbmcomm.export_master as a') 
            ->leftJoin('mbmcomm.export_insurance_submission as is', 'a.insurance_submit_id', '=', 'is.id')
            ->select(
                'a.id',
                'a.insurance_no',
                'a.ex_factory_date',
                'a.staffing_date',
                'a.invoice_no',
                'a.total_invoice_value',
                'a.insurance_charge',
                'is.date as submission_date'
            )
            ->where('a.insurance_submit_id', $id)
<<<<<<< HEAD
            ->orderBy('insurance_serial_no','asc')
=======
            ->orderBy('a.id','asc')
>>>>>>> c687e6d14efc924084b174dd2d41f375272aaa04
            ->get();
      
        return response()->json($data);
    }

    public function invoice_list(string $search_text)
    {
        $invoices = DB::table('mbmcomm.export_master as a')
            ->select(
                'a.id',
                'a.insurance_no',
                'a.ex_factory_date',
                'a.staffing_date',
                'a.invoice_no',
                'a.total_invoice_value',
                'a.insurance_charge',
            )
            ->where('a.invoice_no', "LIKE", "%{$search_text}%")
            ->whereNull('a.insurance_submit_id')
            ->orderBy('a.invoice_no', 'asc')
            ->get();

        return response()->json($invoices);
    }
}
