<?php

namespace App\Http\Controllers\Commercial\Import\BillOfEntrySubmission;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\GlobalSetting\Bank;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\GlobalSetting\Branch;
use Illuminate\Support\Facades\File;
use App\Models\Commercial\Setup\CMFile;

class BillOfEntrySubmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $data = DB::table("mbmcomm.bill_of_entries_submission_master as a")
            ->leftJoin('hr_unit as h', 'a.unit_id', 'h.hr_unit_id')
            ->leftJoin('bank as b', 'a.bank_id', 'b.id')
            ->select('a.*', 'b.short_code as bank_name', 'b.type as bank_type', 'h.hr_unit_short_name as unit_name')
            ->orderBy('a.id', 'desc')
            ->get();

        $data = $data->map(function($item) {
            $type = $item->bank_type == 2 ? 'F' : 'L';
            $item->bank_name = $item->bank_name . " (" . $type . ")";
            return $item;
        });    
    
        return view('commercial.import.bill_of_entry_submission.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try {
            $data['unit'] = unit_by_id();
            $data['banks'] = DB::table('bank')->where('status', 1)->select('id', 'short_code as bank_name', 'type as bank_type')->get();
            $data['type'] = 'success';

            return response()->json($data);
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            
            $data['message'] = "Something went wrong. Ref: " . error_logger($e);

            return response()->json($data, 400);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $data['unit'] = unit_by_id();
            $bill_submission_code = $data['unit'][$request->unit_id]['hr_unit_short_name'] . substr(date('Y'), -2) . date("md") . str_pad(rand(0, pow(10, 3) - 1), 3, '0', STR_PAD_LEFT);
            $bill_of_entries_submission_master_id = DB::table('mbmcomm.bill_of_entries_submission_master')->insertGetId([
                'bill_submission_code' => $bill_submission_code,
                'unit_id' => $request->unit_id ?? null,
                'bank_id' => $request->bank_id ?? null,
                'submission_date' => $request->submission_date ?? null,
                'created_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            if ($bill_of_entries_submission_master_id) {
                $bill_of_entries_submission_child = [];
                foreach ($request->import_master as $import) {
                    if (!isset($import['check'])) {
                        continue;
                    }
                    if ($import['check'] == false) {
                        continue;
                    }

                    $bill_of_entries_submission_child[] = [
                        'bill_of_entries_submission_master_id' => $bill_of_entries_submission_master_id,
                        'bill_of_entry_id' => $import['bill_of_entry_id'],
                    ];
                }
                DB::table('mbmcomm.bill_of_entries_submission_child')->insert($bill_of_entries_submission_child);
            }
            
            $bill_of_entry_ids = collect($bill_of_entries_submission_child)->pluck('bill_of_entry_id');
            DB::table('mbmcomm.bill_of_entries')->whereIn('id', $bill_of_entry_ids)->update(['bank_submission_status' => 1]);
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Sucessfully Submission data insert';

            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            
            $data['message'] = "Something went wrong. Ref: " . error_logger($e);

            return response()->json($data, 400);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $data['master_data'] = DB::table("mbmcomm.bill_of_entries_submission_master as a")
                ->leftJoin('hr_unit as h', 'a.unit_id', 'h.hr_unit_id')
                ->leftJoin('bank as b', 'a.bank_id', 'b.id')
                ->select('a.*', 'h.hr_unit_short_name', 'b.short_code as bank_name')
                ->where('a.id', $id)
                ->first();
            $data['master_data']->submission_date = date_format(date_create($data['master_data']->submission_date), "F d, Y") ?? null;

            $data['child_data'] = DB::table('mbmcomm.bill_of_entries_submission_child as a')

                ->join('mbmcomm.bill_of_entries as b', 'a.bill_of_entry_id', 'b.id')
                ->join('mbmcomm.import_master as c', 'b.import_master_id', 'c.id')
                ->join('mbmcomm.btb_master as d', 'c.btb_master_id', 'd.id')
                ->join('cm_file as f', 'd.file_id', 'f.id')
                ->leftJoin('currencies as e', 'c.pkg_currency_id', 'e.id')
                ->where('a.bill_of_entries_submission_master_id', $id)
                ->select(
                    'a.*',
                    'b.id as bill_of_entry_id',
                    'b.entry_no',
                    'b.entry_date',
                    'c.imp_code',
                    'c.pkg_value',
                    'c.pkg_currency_id',
                    'd.lc_number',
                    'd.bank_id',
                    'd.bank_branch_id',
                    'e.currency_name',
                    'e.currency_symbol',
                    'f.file_no'
                )
                ->get();

            $child_first = $data['child_data']->first();
            $data['bank'] = Bank::where('id', $child_first->bank_id ?? null)->first();
            $data['branch'] = Branch::where('id', $child_first->bank_branch_id ?? null)->first();
            $data['user'] = auth()->user();
            $data['total_bill'] = $data['child_data']->count();
            $data['total_bill_in_word'] = convert_number_to_words($data['total_bill'], "USD");

            $data['unit'] = unit_by_id()[$data['master_data']->unit_id] ?? null;
            $data['type'] = 'success';

            return response()->json($data);
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            
            $data['message'] = "Something went wrong. Ref: " . error_logger($e);

            return response()->json($data, 400);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        try {
            $supplier = supplier_by_id();
            $data['master_data'] = DB::table("mbmcomm.bill_of_entries_submission_master as a")
                ->leftJoin('hr_unit as h', 'a.unit_id', 'h.hr_unit_id')
                ->leftJoin('bank as b', 'a.bank_id', 'b.id')
                ->where('a.id', $id)
                ->select('a.*', 'h.hr_unit_short_name as unit_name', 'b.short_code as bank_name', 'b.type as bank_type')
                ->first();
            $child_data = DB::table('mbmcomm.bill_of_entries_submission_child')
                ->where('bill_of_entries_submission_master_id', $id)
                ->get();
            $childId = array_column($child_data->toArray(), 'bill_of_entry_id');

            $import_query = DB::table('mbmcomm.btb_master as a')
                ->select(
                    'a.*',
                    'b.imp_code',
                    'b.inv_no',
                    'b.pkg_value',
                    'b.pkg_currency_id',
                    'c.id as bill_of_entry_id',
                    'c.entry_no',
                    'c.entry_date',
                    'd.currency_name',
                    'd.currency_symbol',
                    'f.file_no',
                    'bn.short_code',
                    'bb.branch_name'
                )
                ->join('cm_file as f', 'a.file_id', 'f.id')
                ->join('hr_unit as h', 'f.hr_unit', 'h.hr_unit_id')
                ->leftJoin('bank as bn', 'a.bank_id', 'bn.id')
                ->leftJoin('bank_branch as bb', 'a.bank_branch_id', 'bb.id')
                ->join('mbmcomm.import_master as b', 'a.id', 'b.btb_master_id')
                ->join('mbmcomm.bill_of_entries as c', 'b.id', 'c.import_master_id')
                ->leftJoin('currencies as d', 'b.pkg_currency_id', 'd.id')
                // ->leftJoin('mr_supplier as sup')
                ->where([['f.hr_unit', $data['master_data']->unit_id], ['a.bank_id', $data['master_data']->bank_id]])
                ->where('c.entry_no', '!=', null)
                ->where('c.bank_submission_status', 0);
            if(count($childId) > 0){
                $import_query->orWhereIn('c.id', $childId);
            }
            $import_master = $import_query->get();
            
            collect($import_master)->map(function ($q) use ($child_data, $supplier) {
                $q->check = false;
                $q->supplier_name = $supplier[$q->mr_supplier_id]->sup_name ?? null;
                $q->child_data_id = $child_data->where('bill_of_entry_id', $q->bill_of_entry_id)->first()->id ?? null;
                if ($child_data->contains('bill_of_entry_id', $q->bill_of_entry_id)) {
                    $q->check = true;
                }
                return $q;
            });
            $data['master_data']->unit = unit_by_id()[$data['master_data']->unit_id]['hr_unit_short_name'] ?? null;
            $data['child_data'] = $import_master->sortBy('supplier_name')->values();
            $data['check_all'] = $import_master->contains('check', false) ? false : true;
            $data['type'] = 'success';

            return response()->json($data);
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            
            $data['message'] = "Something went wrong. Ref: " . error_logger($e);

            return response()->json($data, 400);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            DB::table('mbmcomm.bill_of_entries_submission_master')->where('id', $id)->update([
                'submission_date' => $request->submission_date ?? null,
                'bank_submission_date' => $request->bank_submission_date ?? null,
            ]);
            $previous_child = DB::table('mbmcomm.bill_of_entries_submission_child')->where('bill_of_entries_submission_master_id', $id)->get();
            $previous_child_ids = $previous_child->pluck('id')->toArray();
            $existing_ids = [];
            $bill_of_entry_ids = [];

            foreach ($request->import_master as $import) {
                if (!isset($import['check'])) {
                    continue;
                }
                if ($import['check'] == false) {
                    continue;
                }
                if (isset($import['child_data_id'])) {
                    $existing_ids[] = $import['child_data_id'];
                }
                $bill_of_entry_ids[] = $import['bill_of_entry_id'];

                DB::table('mbmcomm.bill_of_entries_submission_child')->updateOrInsert(
                    ['id' => $import['child_data_id']],
                    [
                        'bill_of_entries_submission_master_id' => $id,
                        'bill_of_entry_id' => $import['bill_of_entry_id'],
                    ]
                );
            }

            $removed_ids = array_diff($previous_child_ids, $existing_ids);
            $remove_bill_of_entry_ids = [];
            foreach ($removed_ids as $remove_id) {
                $remove_bill_of_entry_ids[] = $previous_child->where('id', $remove_id)->first()->bill_of_entry_id;
            }
            DB::table('mbmcomm.bill_of_entries_submission_child')->whereIn('id', $removed_ids)->delete();
            DB::table('mbmcomm.bill_of_entries')->whereIn('id', $bill_of_entry_ids)->update(['bank_submission_status' => 1, 'control_bank_sub_date' => $request->bank_submission_date ?? null]);
            DB::table('mbmcomm.bill_of_entries')->whereIn('id', $remove_bill_of_entry_ids)->update(['bank_submission_status' => 0]);

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully submission data update';

            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            
            $data['message'] = "Something went wrong. Ref: " . error_logger($e);

            return response()->json($data, 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function get_file_data($unit_id)
    {
        try {
            $data['file'] = CMFile::where('hr_unit', $unit_id)->get();
            $data['type'] = 'success';

            return response()->json($data);
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            $data['message'] = "Something went wrong. Ref: " . error_logger($e);

            return response()->json($data, 400);
        }
    }

    public function get_import_data(int $unit_id, int $bank_id)
    {
        try {
            $supplier = supplier_by_id();
            
            $import_master = DB::table('mbmcomm.btb_master as a')
                ->join('cm_file as f', 'a.file_id', 'f.id')
                ->join('hr_unit as h', 'f.hr_unit', 'h.hr_unit_id')
                ->leftJoin('bank as bn', 'a.bank_id', 'bn.id')
                ->leftJoin('bank_branch as bb', 'a.bank_branch_id', 'bb.id')
                ->join('mbmcomm.import_master as b', 'a.id', 'b.btb_master_id')
                ->join('mbmcomm.bill_of_entries as c', 'b.id', 'c.import_master_id')
                ->leftJoin('currencies as d', 'b.pkg_currency_id', 'd.id')
                ->where([['f.hr_unit', $unit_id], ['a.bank_id', $bank_id]])
                ->where('c.entry_no', '!=', null)
                ->where('c.bank_submission_status', 0)
                ->select(
                    'a.*',
                    'b.imp_code',
                    'b.inv_no',
                    'b.pkg_value',
                    'b.pkg_currency_id',
                    'c.id as bill_of_entry_id',
                    'c.entry_no',
                    'c.entry_date',
                    'd.currency_name',
                    'd.currency_symbol',
                    'f.file_no',
                    'bn.short_code',
                    'bb.branch_name'
                )
                ->get();
                
            collect($import_master)->map(function ($q) use ($supplier) {
                $q->supplier_name = $supplier[$q->mr_supplier_id]->sup_name ?? null;
            });
            $data['import_master'] = $import_master->sortBy('supplier_name')->values();
            $data['type'] = 'success';

            return response()->json($data);
        } catch (\Exception $e) {
            $data['import_master'] = [];
            $data['type'] = 'error';
            $data['message'] = "Something went wrong. Ref: " . error_logger($e);

            return response()->json($data, 400);
        }
    }

    public function file_upload_data(Request $request)
    {
        $input = json_decode($request->fields);

        $data['status'] = false;

        DB::beginTransaction();
        try {

            if ($request->hasFile("file1")) {
                $filename = pathinfo(
                    $request->file1->getClientOriginalName(),
                    PATHINFO_FILENAME
                );

                $extension = $request->file1->getClientOriginalExtension();
                $fileNameToStore = str_replace(' ', '-', $filename) . '-' . date('ymdHis') . "." . $extension;

                $request->file1->storeAs(
                    "Commercial/Submission",
                    $fileNameToStore,
                    "public"
                );
                $file_path = $fileNameToStore;

                // if (File::exists(public_path($pr_po_file->path))) {
                //     File::delete(public_path($pr_po_file->path));
                // }
            }

            $upload = DB::table('mbmcomm.bill_of_entries_submission_master')->where('bill_submission_code', $input)->update(['path' => $file_path]);
            $data['value'] = DB::table('mbmcomm.bill_of_entries_submission_master')->where('bill_submission_code', $input)->first();

            if ($upload == 1) {
                $data['status'] = true;
                $data['message'] = 'File Saved Successfully';
            } else {
                $data['status'] = false;
                $data['message'] = 'File Upload Fail....!!!!!!!';
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();

            $data['message'] = "Something went wrong. Ref: " . error_logger($th);
        }
        
        return response()->json($data, !$data['status'] ? 400 : 200);
    }
}
