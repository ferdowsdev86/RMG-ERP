<?php

namespace App\Http\Controllers\Commercial\Import\BillOfEntry;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\BillOfEntry;
use App\Http\Requests\Commercial\BillOfEntryRequest;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class BillOfEntryController extends Controller
{
    public function index()
    {
        try {
            // $data['bill_entry'] = DB::table('mbmcomm.import_master AS a')
            // ->select(
            //     'a.*',
            //     DB::raw('(IFNULL(a.fab_value,0) + IFNULL(a.acc_value,0)) AS value'),
            //     'b.lc_number',
            //     'c.cnt_name',
            //     'd.port_name',
            //     'e.shipping_mode_name',
            //     'f.short_name AS shipping_company_name',
            //     'g.file_no',
            //     's.sup_name',
            //     's.sup_code',
            //     'bill.id as bill_id',
            //     'bill.control_bank_sub_date'
            // )
            // ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            // ->join('mr_supplier AS s', 'b.mr_supplier_id', '=', 's.sup_id')
            // ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            // ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            // ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            // ->leftJoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            // ->leftJoin('cm_file AS g', 'b.file_id', 'g.id')
            // ->leftJoin('mbmcomm.bill_of_entries AS bill', 'a.id', '=', 'bill.import_master_id')
            // ->orderByDesc('a.id')
            // ->get();

            $data['bill_entry'] = [];
            $data['entry_date'] = date('Y-m-d');
            $data['suppliers'] = DB::table('mr_supplier')->select('sup_id as id','sup_name as name')->get();
            $data['shipmodes'] = DB::table('mbmcomm.setup_shipping_mode')->select('id','shipping_mode_name as name')->get();
            return view('commercial/import/Bill_Of_Entry/index', compact('data'));
        } catch (\Exception $e) {
            $msg = $e->getMessage();
            return redirect()->back()->with('error', $msg);
        }
    }

    public function import_bill_entry_data($import_id)
    {
        $data['status'] = false;
        try {
            $bill_entry = BillOfEntry::where('import_master_id',$import_id)->first();
            if($bill_entry)
            {
                $data['value'] = $bill_entry;
                $data['status'] = true;
            }else{
                $data['value'] = "";
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function store(BillOfEntryRequest $request)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $import_data = DB::table('mbmcomm.import_master AS a')
            ->select(DB::raw('(IFNULL(a.fab_value,0) + IFNULL(a.acc_value,0)) AS value' ))
            ->where('id',$request->import_master_id)
            ->first();
            if($request->id)
            {
                $bill_entry = BillOfEntry::findOrFail($request->id);
                $bill_entry->update(
                    collect($request->all())->except(['id'])->merge([
                        'updated_by' => auth()->user()->id,
                        'updated_at' => date('Y-m-d H:i:s'),
                        'due_amount' => (($import_data->value ?? 0) - ($bill_entry->paid_amount ?? 0))
                    ])->all()
                );

            }else{
                $bill_entry = BillOfEntry::create(collect($request->all())->except(['id'])->merge([
                    'created_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'due_amount' => $import_data->value ?? 0
                ])->all());
            }
            if($bill_entry)
            {
                $data['value'] = $bill_entry;
                $data['status'] = true;
                $data['message'] = 'Data Has Been Saved';
            }else{
                $data['message'] = 'Failed To Save Data';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbmcomm.import_master AS a')
        ->select(
            'a.pkg_value',
            'a.package',
            'a.id',
            DB::raw('(IFNULL(a.fab_value,0) + IFNULL(a.acc_value,0)) AS value'),
            'b.lc_number','b.mr_supplier_id','a.ship_mode_id','a.transp_doc_no1 as bl_no',
            // 'c.cnt_name',
            // 'd.port_name',
            // 'e.shipping_mode_name',
            // 'f.short_name AS shipping_company_name',
            'g.file_no',
            // 's.sup_name',
            // 's.sup_code',
            'bill.id as bill_id',
            'bill.control_bank_sub_date','bill.entry_no','bill.entry_date','bill.hs_code'
        )
        ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
        // ->join('mr_supplier AS s', 'b.mr_supplier_id', '=', 's.sup_id')
        // ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
        // ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
        // ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
        // ->leftJoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
        ->join('cm_file AS g', 'b.file_id', 'g.id')
        ->leftJoin('mbmcomm.bill_of_entries AS bill', 'a.id', '=', 'bill.import_master_id')
        ->when(isset($request->file_no) && !empty($request->file_no),function($q) use ($request){
            $q->where('g.file_no','like', "%{$request->file_no}%");
        })
        ->when(isset($request->lc_number) && !empty($request->lc_number),function($q) use ($request){
            $q->where('b.lc_number','like', "%{$request->lc_number}%");
        })
        ->when(isset($request->bl_no) && !empty($request->bl_no),function($q) use ($request){
            $q->where('a.transp_doc_no1','like', "%{$request->bl_no}%");
        })
        ->when(isset($request->pkg_value) && !empty($request->pkg_value),function($q) use ($request){
            $q->where('a.pkg_value','like', "%{$request->pkg_value}%");
        })
        ->when(isset($request->entry_no) && !empty($request->entry_no),function($q) use ($request){
            $q->where('bill.entry_no','like', "%{$request->entry_no}%");
        })
        ->when(isset($request->supplier_id) && !empty($request->supplier_id),function($q) use ($request){
            $q->where('b.mr_supplier_id',$request->supplier_id);
        })
        ->when(isset($request->shipping_mode_id) && !empty($request->shipping_mode_id),function($q) use ($request){
            $q->where('a.ship_mode_id',$request->shipping_mode_id);
        })
         ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('g.file_no', 'like', "%{$request->search}%")
                ->orWhere('b.lc_number', 'like', "%{$request->search}%")
                ->orWhere('a.pkg_value', 'like', "%{$request->search}%")
                ->orWhere('a.package', 'like', "%{$request->search}%")
                // ->orWhere('s.sup_name', 'like', "%{$request->search}%")
                // ->orWhere('e.shipping_mode_name', 'like', "%{$request->search}%")
                ->orWhere('bill.control_bank_sub_date', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('a.id');
        })->get();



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


}
