<?php

namespace App\Http\Controllers\Commercial\Import\BillOfEntrySubmission;

use App\Http\Controllers\Controller;
use App\Models\Commercial\Setup\CMFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BillOfEntrySubmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $data = [];
            return view('commercial.import.bill_of_entry_submission.index', compact('data'));
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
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
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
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
                'file_id' => $request->file_id ?? null,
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
            DB::table('mbmcomm.bill_of_entries')->whereIn('id', $bill_of_entry_ids)->update(['bank_submission_status'=> 1]);
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Sucessfully Submission data insert';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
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
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        //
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
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }

    }

    public function get_import_data($unit_id, Request $request)
    {
        try {
            $import_master = DB::table('mbmcomm.btb_master as a')
                ->join('mbmcomm.import_master as b', 'a.id', 'b.btb_master_id')
                ->join('mbmcomm.bill_of_entries as c', 'b.id', 'c.import_master_id')
                ->leftJoin('currencies as d', 'b.pkg_currency_id', 'd.id')
                ->where('a.file_id', $request->file_ids)
                ->where('c.entry_no', '!=', null)
                ->where('c.bank_submission_status', 0)
                ->select('a.*', 'b.imp_code', 'b.pkg_value', 'b.pkg_currency_id','c.id as bill_of_entry_id', 'c.entry_no', 'c.entry_date', 'd.currency_name', 'd.currency_symbol')
                ->get();

            $data['import_master'] = $import_master;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {$data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }

    }


}
