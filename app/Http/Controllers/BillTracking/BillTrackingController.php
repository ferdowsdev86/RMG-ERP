<?php

namespace App\Http\Controllers\BillTracking;

use App\Models\BillTracking\BillReceive;
use App\Models\BillTracking\BillReceiveFile;
use App\Models\BillTracking\BillReceiveHistory;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\User;
use App\Models\Hr\Unit;
use DB,Validator;

class BillTrackingController extends Controller{    
    public function index(){
        return view('bill-tracking.dashboard');
    }
    
    public function billSubmittedButNotAudited(){
        return view('bill-tracking.reports.bill-submitted-but-not-audited');
    }

    public function sc_bill_audited(){
        $bill_created_by_ids = DB::table('mbm_bt.bill_receive')->groupBy('author_id')->pluck('author_id')->unique();
        $user_ids = [];

        $qry = BillReceive::with(['submitted_by'])
        ->where('department_id', (int) auth()->user()->employee->as_department_id)
        ->groupBy('created_by')->get();
        foreach($qry as $ftc){
            $user_ids[] = [
                'id' => $ftc->created_by,
                'name' => $ftc->submitted_by->name.' | '.$ftc->submitted_by->associate_id,
            ];
        }

        $data = [
            'title' => 'Service Bill Audit',
            'units' => Unit::select('hr_unit_short_name as name','hr_unit_id as id')->where('hr_unit_id', '<>', 5)->get(),
            'bill_created_by_ids' => $user_ids
        ];
        return view('accounting.backend.pages.service-bill.audited-bills', compact('data'));
    }
    
    public function sc_bill_audit(){
        $bill_created_by_ids = DB::table('mbm_bt.bill_receive')->groupBy('author_id')->pluck('author_id')->unique();
        $user_ids = [];

        $qry = BillReceive::with(['submitted_by'])
        ->where('department_id', (int) auth()->user()->employee->as_department_id)
        ->groupBy('created_by')->get();
        foreach($qry as $ftc){
            $user_ids[] = [
                'id' => $ftc->created_by,
                'name' => $ftc->submitted_by->name.' | '.$ftc->submitted_by->associate_id,
            ];
        }

        $data = [
            'title' => 'Service Bill Audit',
            'units' => Unit::select('hr_unit_short_name as name','hr_unit_id as id')->where('hr_unit_id', '<>', 5)->get(),
            'bill_created_by_ids' => $user_ids
        ];
        return view('accounting.backend.pages.service-bill.audit', compact('data'));
    }
    
    public function sc_bill_audit_data(Request $e){
        $qry = DB::table('mbm_bt.bill_receive as br')
        ->join('users as u', 'u.id', 'br.author_id')
        ->join('hr_unit as un', 'un.hr_unit_id', 'br.unit_id')
        ->where('br.verify_status', $e->audited)
        ->when($e->audited === 0, function($q){
            $q->whereNotIn('br.status', [9, 16]);
        })
        ->when($e->unit_id, function($q) use ($e){
            $q->whereIn('br.unit_id', $e->unit_id);
        })
        ->when($e->from_date, function($q) use ($e){
            $q->whereDate('br.created_at', '>', $e->from_date);
        })
        ->when($e->from_date && $e->to_date, function($q) use ($e){
            $q->whereBetween('br.created_at', [$e->from_date.' 00:00:01', $e->to_date.' 23:59:59']);
        })
        ->when($e->bill_created_by, function($q) use ($e){
            $q->where('br.author_id', $e->bill_created_by);
        })
        ->when($e->invoice_no, function ($q) use ($e) {
            $q->where('br.invoice_no', 'like', '%' . $e->invoice_no . '%');
        })
        ->select(
            'br.id', 
            'br.amount', 
            'br.invoice_no', 
            'br.amount', 
            'br.vat_amount', 
            'br.tax_amount', 
            'br.vat_percentage', 
            'br.tax_pct',
            'br.status',
            'br.created_at',
            'u.name as bill_author',
            'un.hr_unit_short_name as bill_unit',
            'br.compliance_status',
            'br.vat_compliance',
            'br.bill_receive_type',
            'br.subject_id'
        )
        ->orderBy('id', 'desc');
        if ($e->per_page == 'All' && $qry->count() > 0) {
            $per_page = $qry->count();
        } else if ($e->per_page == 'All' && $qry->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $e->per_page;
        }

        $qry = $qry->paginate($per_page);
        $qry->getCollection()->transform(function ($item) {
            $item->files = DB::table('mbm_bt.bill_receive_file')
                ->where('bill_receive_id', $item->id)
                ->pluck('file_path')
                ->toArray();
            return $item;
        });
        return new QueryBuilderBaseDataTableCollection($qry);
    }
    
    public function sc_bill_audit_save(Request $req){
        $data = $req->all();
        foreach($data as $ftc){
            $compliance_status = 0;
            $vat_compliance = 1;
            if(isset($ftc['compliance_status_selected']) && $ftc['compliance_status_selected']){
                $compliance_status = 1;
            } else if(isset($ftc['compliance_status'])){
                $compliance_status = $ftc['compliance_status'];
            }

            if(isset($ftc['vat_compliance'])){
                $vat_compliance = $ftc['vat_compliance'];
            }

            DB::table('mbm_bt.bill_receive')
            ->where('id', $ftc['id'])
            ->update([
                "vat_amount" => $ftc['vat_amount'],
                "vat_percentage" => $ftc['vat_percentage'],
                "tax_amount" => $ftc['tax_amount'],
                "tax_pct" => $ftc['tax_pct'],
                "verify_status" => 1,
                "compliance_status" => $compliance_status,
                "vat_compliance" => $vat_compliance,
                "verify_by" => auth()->user()->id,
                "verify_at" => now(),
            ]);
        }

        return response()->json(['status' => 'success']);
    }
    
    public function update(Request $request, $id){
        
    }
    
    public function destroy($id){
        
    }
}
