<?php

namespace App\Http\Controllers\Production;

use Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\CmUploadFile;
use Illuminate\Support\Facades\Storage;

class ExportInvoiceController extends Controller
{
    public function index()
    {
        $data['export'] = DB::table('mbmcomm.export_master as e')
        ->join('cm_sales_contract as s','e.cm_sales_contract_id','=','s.id')
        ->join('cm_file as f','s.file_no_id','=','f.id')
        ->join('mr_buyer as byr','s.mr_buyer_b_id','=','byr.b_id')
        ->leftJoin('bank as b','s.lc_open_bank_id','=','b.id')
        ->leftJoin('mbmcomm.cm_upload_files as uf', function ($join) {
            $join->on('e.id', '=', 'uf.subject_id')
                ->where('uf.subject_type', 'export_master')
                ->where('uf.name', 'Challan');
        })
        ->select('e.*','s.lc_contract_no as elc_no','s.contract_issue_date as elc_date','f.file_no','f.id as file_id','b.id as bank_id','b.bank_name'
        ,'byr.b_id','byr.b_name','uf.file')
        ->orderByDesc('e.id')
        ->get();
// dd($data['export']);
        return view('production.export_invoice.index', compact('data'));
    }

    public function challan_upload(Request $request)
    {
        $data['type'] = "error";
        $validator = Validator::make($request->all(), [
            'exp_file'=>"mimes:docx,doc,pdf,xlsx,csv,jpeg,jpg,png|max:5000",
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        DB::beginTransaction();
        try {
            // dd($request->all());
            $export_data = json_decode($request->export_data);
            if ($request->hasFile("exp_file")) {

                $folder = 'export/'.$export_data->invoice_no;
                $filename = pathinfo(
                    $request->exp_file->getClientOriginalName(),
                    PATHINFO_FILENAME
                );

                $extension = $request->exp_file->getClientOriginalExtension();
                $fileNameToStore = $filename . "." .$extension;
                $request->exp_file->storeAs($folder,$fileNameToStore,'public');

                $file_upload = CmUploadFile::where([
                    'subject_id' => $export_data->export_master_id,
                    'subject_type' => 'export_master',
                    'name' => $export_data->file_type,
                ])->first();
                $old_file = "";
                if($file_upload)
                {
                    $old_file = $file_upload->file;
                    $file_upload->update([
                        'subject_id' => $export_data->export_master_id,
                        'subject_type' => 'export_master',
                        'file' => $folder.'/'.$fileNameToStore,
                        'name' => $export_data->file_type,
                        'created_by' => auth()->user()->id
                    ]);
                }else{
                    $file_upload = CmUploadFile::create([
                        'subject_id' => $export_data->export_master_id,
                        'subject_type' => 'export_master',
                        'file' => $folder.'/'.$fileNameToStore,
                        'name' => $export_data->file_type,
                        'created_by' => auth()->user()->id
                    ]);
                }

                if($file_upload)
                {
                    if($old_file)
                    {
                        if(Storage::exists('public/'.$old_file))
                        {
                            Storage::disk('public')->delete($old_file);
                        }
                    }
                    $data['value'] = DB::table('mbmcomm.export_master as e')
                    ->join('cm_sales_contract as s','e.cm_sales_contract_id','=','s.id')
                    ->join('cm_file as f','s.file_no_id','=','f.id')
                    ->join('mr_buyer as byr','s.mr_buyer_b_id','=','byr.b_id')
                    ->leftJoin('bank as b','s.lc_open_bank_id','=','b.id')
                    ->leftJoin('mbmcomm.cm_upload_files as uf', function ($join) {
                        $join->on('e.id', '=', 'uf.subject_id')
                            ->where('uf.subject_type', 'export_master')
                            ->where('uf.name', 'Challan');
                    })
                    ->select('e.*','s.lc_contract_no as elc_no','s.contract_issue_date as elc_date','f.file_no','f.id as file_id','b.id as bank_id','b.bank_name'
                    ,'byr.b_id','byr.b_name','uf.file')
                    ->where('e.id',$export_data->export_master_id)
                    ->first();
                    $data['type'] = "success";
                    $data['message'] = "File Uploaded Successfully";
                }else{
                    if($fileNameToStore)
                    {
                        if(Storage::exists('public/'.$folder.$fileNameToStore))
                        {
                            Storage::disk('public')->delete($folder.$fileNameToStore);
                        }
                    }
                    $data['message'] = "Failed To Upload File. Try Again!";
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
