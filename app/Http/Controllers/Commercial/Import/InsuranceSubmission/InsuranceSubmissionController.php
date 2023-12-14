<?php

namespace App\Http\Controllers\Commercial\Import\InsuranceSubmission;

use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Commercial\BTBChildInsurance;
use App\Models\Commercial\Import\InsuranceSubmission;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class InsuranceSubmissionController extends Controller
{
    //
    public function index()
    {  
        $data['insurance_submission'] = [];

        $data['insurance_company_name'] = DB::table('mbmcomm.setup_insurance_company_name')
            ->orderByDesc('id')
            ->get();


        $data['date'] = date('Y-m-d');
        return view('commercial.import.insurance_submission.index', compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query =  DB::table('mbmcomm.import_insurance_submission as iis')
        ->select(
            'iis.id',
            'iis.code',
            'iis.date',
            'iis.total_invoice_value',
            'iis.total_premium_amount',
            DB::raw("GROUP_CONCAT(bci.mc_prefix_code SEPARATOR ', ') AS marine_cover_no"),
            'bci.sent_finance'
        )
        ->leftJoin('mbmcomm.btb_child_insurance as bci', 'iis.id', '=', 'bci.imis_id')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('iis.code', 'like', "%{$request->search}%")
                    ->orWhere('iis.date', 'like', "%{$request->search}%")
                    ->orWhere('iis.total_invoice_value', 'like', "%{$request->search}%")
                    ->orWhere('iis.total_premium_amount', 'like', "%{$request->search}%")
                    ->orWhereRaw("GROUP_CONCAT(bci.mc_prefix_code SEPARATOR ', ') LIKE ?", ["%$request->search%"]);
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('iis.id');
        })
        ->groupBy('bci.imis_id')
        ->get();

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

    public function store(Request $request)
    {

        $data['status'] = false;
        DB::beginTransaction();
        try {
            $insuranceSubmission = InsuranceSubmission::create([
                'code' => date('ymdHis').rand(11,99),
                'total_invoice_value' => collect($request->invoices)->sum('total_amend_amount'),
                'total_premium_amount' => collect($request->invoices)->sum('insurance_value'),
                'date' => $request->date,
                'created_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            BTBChildInsurance::whereIn('id',collect($request->invoices)->pluck('id')->all())->update(['imis_id'=>$insuranceSubmission->id]);
            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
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
            $insuranceSubmission = InsuranceSubmission::find($request->id);
            $insuranceSubmission->update([
                'total_invoice_value' => collect($request->invoices)->sum('total_amend_amount'),
                'total_premium_amount' => collect($request->invoices)->sum('insurance_value'),
                'created_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            BTBChildInsurance::where('imis_id',$request->id)->update(['imis_id'=>NULL]);
            BTBChildInsurance::whereIn('id',collect($request->invoices)->pluck('id')->all())->update(['imis_id'=>$insuranceSubmission->id]);
            
            $data['status'] = true;
            $data['message'] = 'Data Updated Successfully';
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function edit(int $id)
    {
        $btb['edit'] = DB::table('mbmcomm.btb_child_insurance as bci')
        ->join('mbmcomm.btb_child as bc','bci.btb_child_id','bc.id')
        ->join('mbmcomm.btb_master as b','bci.btb_master_id','b.id')
        ->select(
            'bci.id',
            'bci.insurance_charge as insurance_value',
            'bci.mc_prefix_code as marine_cover_no',
            'bci.receipt_no',
            'b.insurance_company_id',
            'b.lc_number',
            'bc.amend_value as total_amend_amount',
            DB::raw("DATE_FORMAT(bci.marine_cover_date,'%d-%b-%Y') as marine_cover_date")
        )
        ->where('bci.imis_id', $id)
        ->orderBy('bci.id', 'asc')
        ->get();

        $btb['available'] = DB::table('mbmcomm.btb_child_insurance as bci')
        ->join('mbmcomm.btb_child as bc','bci.btb_child_id','bc.id')
        ->join('mbmcomm.btb_master as b','bci.btb_master_id','b.id')
        ->select(
            'bci.id',
            'bci.insurance_charge as insurance_value',
            'bci.mc_prefix_code as marine_cover_no',
            'bci.receipt_no',
            'b.insurance_company_id',
            'b.lc_number',
            'bc.amend_value as total_amend_amount',
            DB::raw("DATE_FORMAT(bci.marine_cover_date,'%d-%b-%Y') as marine_cover_date")
        )
        ->where('b.insurance_company_id', $btb['edit'][0]->insurance_company_id)
        ->whereNull('bci.imis_id')
        ->orderBy('bci.id', 'asc')
        ->get();

        return response()->json($btb);
    }

    public function view(int $id)
    {
        $btb = DB::table('mbmcomm.btb_child_insurance as bci')
        ->join('mbmcomm.btb_child as bc','bci.btb_child_id','bc.id')
        ->join('mbmcomm.btb_master as b','bci.btb_master_id','b.id')
        ->select(
            'bci.id',
            'bci.insurance_charge as insurance_value',
            'bci.mc_prefix_code as marine_cover_no',
            'bci.receipt_no',
            'b.insurance_company_id',
            'b.lc_number',
            'bc.amend_value as total_amend_amount',
            DB::raw("DATE_FORMAT(bci.marine_cover_date,'%d-%b-%Y') as marine_cover_date"),
            'iis.total_invoice_value',
            'iis.total_premium_amount',
            'iis.date as submission_date'   
        )
        ->leftJoin('mbmcomm.import_insurance_submission as iis','bci.imis_id', '=','iis.id')
        ->where('bci.imis_id', $id)
        ->orderBy('bci.id', 'asc')
        ->get();
        
        return response()->json($btb);
    }

    public function invoice_list(Request $request)
    {
        $insurance_company_id = $request->insurance_company_id;
        $btb = DB::table('mbmcomm.btb_child_insurance as bci')
            ->join('mbmcomm.btb_child as bc','bci.btb_child_id','bc.id')
            ->join('mbmcomm.btb_master as b','bci.btb_master_id','b.id')
            ->select(
                'bci.id',
                'bci.insurance_charge as insurance_value',
                'bci.mc_prefix_code as marine_cover_no',
                'bci.receipt_no',
                'b.insurance_company_id',
                'b.lc_number',
                'bc.amend_value as total_amend_amount',
                DB::raw("DATE_FORMAT(bci.marine_cover_date,'%d-%b-%Y') as marine_cover_date")
            )
            ->where('b.insurance_company_id', $insurance_company_id)
            ->whereNull('bci.imis_id')
            ->orderBy('bci.id', 'asc')
            ->get();
        return response()->json($btb);
    }

    public function sendToFinance(Request $request)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {
            BTBChildInsurance::where('imis_id',$request->id)->update(['sent_finance'=>1]);
            $data['status'] = true;
            $data['message'] = 'Send To Finance Successfully';
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
