<?php

namespace App\Http\Controllers\Commercial\Import\PI;

use App\User;
use stdClass;
use Exception;
use ZipArchive;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use ACL, DataTables, Auth, Validator;
use App\Models\Commercial\CmPiMaster;
use App\Models\Merch\MrCommonApproval;
use App\Models\Commercial\Setup\CMFile;
use App\Notifications\Commercial\PiReturn;
use App\Exceptions\UserDisplayableException;
use App\Http\Resources\Commercial\PIForwardingResources;

class PiForwardingController extends Controller
{

    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
    }
  public function createlist()
  {
    return view('commercial/import/pi/pi_forwarding');
  }



  public function pilist_data()
  {

    $data = DB::table('mbm_hr_merch.mr_pi_details_view AS a')
      ->select([
        'a.id',
        'a.hr_unit_short_name',
        'a.sup_name',
        'a.pi_no',
        'a.pi_date',
        'a.buyer_name',
        'a.ship_mode',
        'a.file_number',
        'a.lc_contract_no',
        'a.lc_open_bank_short_name',
        DB::raw('sum(a.pi_qty) as pi_qty'),
        DB::raw('sum(nvl(a.pi_value,0)) as pi_value ')
      ])
      ->groupBy('a.id', 'a.hr_unit_short_name', 'a.sup_name', 'a.pi_no', 'a.pi_date', 'a.buyer_name', 'a.ship_mode', 'a.file_number', 'a.lc_contract_no', 'a.lc_open_bank_short_name')
      ->orderBy('a.hr_unit_short_name', 'asc', 'a.sup_name', 'asc', 'a.pi_no', 'asc', 'a.pi_date', 'asc')
      ->get();


    if (count($data) > 0) {
      $GetPiNo = DB::table('mbmcomm.pi_forwarding_details_view')
        ->select([
          'pi_master_id', DB::raw(" 'YES' as pi_no")
        ])
        // ->where('hr_unit_short_name',$data[0]->hr_unit_short_name)
        // ->where('sup_name',$data[0]->sup_name)
        ->pluck('pi_no', 'pi_master_id');

      $data = collect($data)->map(function ($q) use ($GetPiNo) {
        $q->forwarding_status = $GetPiNo[$q->id] ?? 'NO';
        return $q;
      });
    }



    return DataTables::of($data)
      ->addIndexColumn()
      ->editColumn('sup_name', function ($data) {
        return '<a href=' . url("commercial/import/pi/show-form/$data->id") . ' data-toggle="tooltip" title="Create PI Forwarding">' . $data->sup_name . '</a>';
      })
      // <th style="text-align:center;cursor: pointer;color:blue;" data-id="{{ $absentreason1->associate_id}}"   id="viewletter" data-toggle="modal3" data-target="#right_modal_lg_drawer3">{{$absentreason1->associate_id}}</th>
      // ->addColumn('action', function($data){
      //      $action_buttons= "<div class=\"btn-group\">
      //             <a href=".url('commercial/import/ilc/btb/'.$data->id.'/edit')." class=\"btn btn-xs btn-success\" data-toggle=\"tooltip\" title=\"Edit\" style=\"height:25px; width:26px;\">
      //                 <i class=\"ace-icon fa fa-pencil bigger-120\"></i>
      //             </a>
      //             <a href=".url('commercial/import/ilc/btb/'.$data->id.'/delete')." class=\"btn btn-xs btn-danger\" data-toggle=\"tooltip\" title=\"Delete\" style=\"height:25px; width:26px;\"  onclick=\"return confirm('Are you sure?')\" >
      //                 <i class=\"ace-icon fa fa-trash bigger-120\"></i>
      //             </a> ";
      //         $action_buttons.= "</div>";

      // return $action_buttons;
      // })
      // ->rawColumns(['sup_name', 'action'])
      ->rawColumns(['sup_name'])
      ->make(true);
  }


  public function showForm(Request $request, $id)
  {


    $paymentTypeList = DB::table('mbmcomm.setup_lc_payment_type')->orderBy('type_name', 'asc')->pluck('type_name', 'id');
    $incoterm_List = DB::table('mbmcomm.setup_inco_term')->orderBy('name', 'asc')->pluck('name', 'id');
    $period_List = DB::table('mbmcomm.setup_period')->orderBy('period_days', 'asc')->pluck('period_days', 'id');
    $from_the_date_of = DB::table('mbmcomm.setup_btb_from_date')->orderBy('name', 'asc')->pluck('name', 'id');
    $lc_type_list = DB::table('mbmcomm.setup_lc_type')->orderBy('lc_type_name', 'asc')->pluck('lc_type_name', 'id');
    $CurrencyId = DB::table('mbmcomm.setup_currency')->orderBy('currency_name', 'asc')->pluck('currency_name', 'id');

    $PiMasterData = DB::table('mbm_hr_merch.mr_pi_details_view AS a')
      ->select([
        'a.id',
        'a.mr_supplier_sup_id',
        'a.sup_name',
        'a.unit_id',
        'a.hr_unit_short_name as hr_unit_name',
        'a.file_no_id',
        'a.file_number',
        'a.ship_mode',
        'a.currency_id',
        'a.buyer_name',
        'a.pi_category'
      ])
      ->where('a.id', $id)
      ->groupBy('a.id', 'a.mr_supplier_sup_id', 'a.sup_name', 'a.unit_id', 'a.hr_unit_name', 'a.file_no_id', 'a.ship_mode', 'a.file_number', 'a.currency_id', 'a.buyer_name', 'a.pi_category')
      ->first();

    // $piId = DB::table('mbmcomm.pi_forwarding_child')->pluck('pi_master_id')->toArray();

    $PiQuantity = DB::table('mbm_hr_merch.mr_pi_details_view AS a')
      ->select([
        'a.id',
        'a.pi_no',
        'a.pi_date',
        'a.pi_category',
        'a.ship_mode',
        'a.currency', DB::raw('sum(a.order_qty) as order_qty'), DB::raw('sum(a.req_qty) as req_qty'), DB::raw('sum(a.pi_qty) as pi_qty'), DB::raw('sum(nvl(a.pi_value,0)) as pi_value')
      ])
      ->where('a.mr_supplier_sup_id', $PiMasterData->mr_supplier_sup_id)
      ->where('a.unit_id', $PiMasterData->unit_id)
      ->where('a.file_no_id', $PiMasterData->file_no_id)
      ->whereNotIn('id', DB::table('mbmcomm.pi_forwarding_child')->pluck('pi_master_id')->toArray())
      ->groupBy('a.pi_no', 'a.pi_date', 'a.pi_category', 'a.ship_mode', 'a.currency', 'a.id')
      ->orderBy('a.pi_no', 'asc')
      ->get();
    // dd($PiQuantity);
    return view('commercial/import/pi/pi_forwarding_create_form', compact(
      'paymentTypeList',
      'incoterm_List',
      'period_List',
      'from_the_date_of',
      'lc_type_list',
      'PiMasterData',
      'CurrencyId',
      'PiQuantity'
    ));
  }


  public function getpidtldata(Request $request)
  {

    if ($request->id !== 'null') {
      $PiDetails = DB::table('mbm_hr_merch.mr_pi_details_view AS a')
        ->whereIn('a.id', $request->id)
        ->get();
    }
    // dd($PiDetails);
    return view('commercial/import/pi/pi_forwarding_create_form_view1', compact('PiDetails'))->render();
  }



  public function saveForm(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'currency_id' => 'required',
      'expiry_date' => 'required',
      'file_id' => 'required',
      'from_date_id' => 'required',
      'inco_term_id' => 'required',
      'insurance_no' => 'required',
      'cover_date' => 'required',
      'interest_flag' => 'required',
      'lc_status' => 'required',
      'lc_type_id' => 'required',
      'lca_no' => 'required',
      'payment_type_id' => 'required',
      'period_id' => 'required',
      'shipment_date' => 'required',
      'supplier_sup_id' => 'required',
    ]);


    if ($validator->fails()) {
      return [
        'type' => 'error',
        'msg' => $validator->errors()->first()
      ];
    };

    if ($request->file_id == 'null' || $request->file_id == '') {
      return [
        'type' => 'error',
        'msg' => 'Export file not assign in sales contract...'
      ];
    }


    DB::beginTransaction();
    try {

      $max_id = DB::table('mbmcomm.pi_forwarding_master')->max('id');

      $PiForChildDataCheque = DB::table('mbmcomm.pi_forwarding_child')
        ->whereIn('pi_master_id', $request->keep)
        ->count('id');

      if ($PiForChildDataCheque > 0) {
        return [
          'type' => 'error',
          'msg' => 'This Pi Number Already add to pi forwarding.Please Update'
        ];
      }

      $PiMasterData = DB::table('mbm_hr_merch.cm_pi_master')
        ->whereIn('id', $request->keep)
        ->get();

      DB::table('mbmcomm.pi_forwarding_master')->insert([
        [
          'ref_no' => $request->hr_unit_name . '-' . ($max_id + 1),
          'file_id' => $request->file_id,
          // 'file_id'=> 1,
          'supplier_sup_id' => $request->supplier_sup_id,
          'payment_type_id' => $request->payment_type_id,
          'lc_status' => $request->lc_status,
          'inco_term_id' => $request->inco_term_id,
          'lc_amount' => $request->pi_total_value,
          'currency_id' => $request->currency_id,
          'remarks' => $request->remarks,
          'insurance_no' => $request->insurance_no,
          'cover_date' => $request->cover_date,
          'lca_no' => $request->lca_no,
          'shipment_date' => $request->shipment_date,
          'expiry_date' => $request->expiry_date,
          'period_id' => $request->period_id,
          'from_date_id' => $request->from_date_id,
          'lc_type_id' => $request->lc_type_id,
          'interest_flag' => $request->interest_flag,
          'created_by' => auth()->user()->id,
          'created_at' => Carbon::now()->toDateString()
          // 'updated_at'=> $value,
        ]
      ]);


      $last_id = DB::getPdo()->lastInsertId();


      foreach ($PiMasterData as $key => $value) {

        DB::table('mbmcomm.pi_forwarding_child')->insert([
          'pi_master_id' => $value->id,
          'pi_forwarding_master_id' => $last_id,
          'created_by' => auth()->user()->id,
          'created_at' => Carbon::now()->toDateString()
        ]);
      }


      DB::commit();
      return [
        'type' => 'success',
        'msg' => 'Save Successful',
        'last_id' => $last_id
      ];
    } catch (\Exception $e) {
      DB::rollback();
      return [
        'type' => 'error',
        'msg' => $e->getMessage()
      ];
    }
  }


  public function pifowdinglist()
  {
    try {
        $data = [
            'btb_authorization' => auth()->user()->hasRole('Super Admin') || auth()->user()->canany(['BTB authorization without audit']) ? true : false
        ];
        return view('commercial/import/pi/pi_forwarding_list', compact('data'));
    } catch (\Exception $e) {
      toastr()->error($e->getMessage());
      return back();
    }
  }

  public function pifowdinglistdata(Request $request)
  {

    $lc_no = $request->lc_no ?? null;
    $pi_no = $request->pi_no ?? null;
    $file_no = $request->file_no ?? null;
    $sup_name = $request->sup_name ?? null;
    $consignment_no = $request->consignment_no ?? null;
    $query = DB::table('cm_pi_master as a')
        ->leftJoin('mr_supplier as b', 'a.mr_supplier_sup_id', 'b.sup_id')
        ->leftJoin('mr_buyer as byr', 'a.mr_buyer_b_id', 'byr.b_id')
        ->leftJoin('mbmcomm.setup_shipping_mode as sm', 'a.ship_mode', 'sm.id')
        ->leftJoin('cm_sales_contract as sc', 'a.contract_id', 'sc.id')
        ->leftJoin('mr_buyer as sbyr', 'sc.mr_buyer_b_id', 'sbyr.b_id')
        ->leftJoin('cm_file as f', 'sc.file_no_id', 'f.id')
        ->leftJoin('mbmcomm.elc', 'a.elc_id', 'elc.id')
        ->leftJoin('mr_buyer as ebyr', 'elc.buyer_id', 'ebyr.b_id')
        ->leftJoin('cm_file as efile', 'elc.file_id', 'efile.id')
        ->leftJoin('cm_file as fi', 'a.file_id', 'fi.id')
        ->leftJoin('users as u', 'a.created_by', 'u.id')
        ->select(
        'a.pi_lc_portion',
        // 'a.freight_charge',
        'a.pi_lc_portion_no','u.name as created_by','a.created_at','a.sent_date',
        'a.id','a.post_tt_no','a.btb_authorization','a.btb_authorized_history',
        'a.pi_no',
        // DB::raw("(CASE WHEN a.pi_lc_portion_no is not null THEN a.pi_lc_portion_no ELSE a.pi_no END) as pi_no"),
        'a.total_pi_qty',
        'a.status',
        'a.pi_category',
        'sm.shipping_mode_name as ship_mode',
        'a.pi_date',
        'a.pi_status','a.block_status','a.pi_type',
        'a.btb_status','a.tt_approval_status','a.tt_foc_type', 'a.file_id', 'a.branch_id',
        'a.cm_download_status',
        'a.management_approval_status',
        'a.management_reject_reason',
        'b.sup_name',
        DB::raw("(SELECT CASE WHEN pd.mr_cat_item_mcat_id = 1 THEN 'Fabric' ELSE 'Accessories' END FROM cm_pi_details as pd WHERE pd.pi_id = a.id LIMIT 1) as pi_item"),
        DB::raw("(CASE WHEN a.btb_status = '1' THEN 'DONE' ELSE 'NOT DONE' END) as btb_status_text"),
        DB::raw("
            ROUND(
                CASE 
                    WHEN a.revision_status = '1' 
                    THEN a.pi_revision_value 
                    ELSE (a.total_pi_value + a.freight_charge) 
                END, 
                2
            ) AS total_pi_value
        "),
        DB::raw("(CASE WHEN a.tt_foc_type = '1' THEN 'TT' WHEN a.tt_foc_type = '2' THEN 'TT' WHEN a.tt_foc_type = '3' THEN 'RTGS' ELSE 'Regular PI' END) as tt_payment"),
        // 'b.sup_name',
        // 'u.hr_unit_short_name',
        DB::raw("CASE WHEN a.contract_id IS NOT NULL THEN sbyr.b_shortname WHEN a.elc_id IS NOT NULL THEN ebyr.b_shortname ELSE byr.b_shortname END as b_shortname"),
        // 'byr.b_shortname',
        // 'btb.lc_number',
        // 'btba.amend_no',
        DB::raw("DATE_FORMAT(a.last_shipment_date,'%d-%b-%y') as last_shipment_date"),
        // 'sc.lc_contract_no',
        DB::raw("CASE WHEN a.file_id THEN '' ELSE COALESCE(sc.ref_contract_no,sc.lc_contract_no,elc.elc_no) END as lc_contract_no"),
        DB::raw("COALESCE(fi.file_no,f.file_no,efile.file_no) as file_no"),
        DB::raw("(SELECT COUNT(id) FROM mr_file WHERE subject_type IN ('PI','PI-REVISED') AND subject_id = a.id)  as total_file"),
        DB::raw("(SELECT GROUP_CONCAT(m.transp_doc_no1 SEPARATOR ', ')
                    FROM mbmcomm.import_child as dgc
                    INNER JOIN mbmcomm.import_master as m ON dgc.import_id = m.id
                    WHERE dgc.cm_pi_master_id = a.id
                 ) as consignment_no"),
        DB::raw("(SELECT GROUP_CONCAT(btb.lc_number SEPARATOR ', ')
                    FROM mbmcomm.btb_master as btb
                    INNER JOIN mbmcomm.btb_child_pi as bcp ON bcp.btb_master_id = btb.id
                    WHERE bcp.cm_pi_master_id = a.id
                 ) as lc_no"),         
                 
                 "a.audit_remarks", "a.audit_status", DB::raw("CASE WHEN audit_status = 0 THEN 'pending' WHEN audit_status = 1 THEN 'approved' WHEN audit_status = 2 THEN 'rejected' END as audit"),
          'a.new_pi'
        )
        ->when(!empty($consignment_no), function ($q) use ($consignment_no) {
            $q->where(function ($subQuery) use ($consignment_no) {
                $subQuery->whereRaw("
                    (SELECT GROUP_CONCAT(m.transp_doc_no1 SEPARATOR ', ')
                    FROM mbmcomm.import_child as dgc
                    INNER JOIN mbmcomm.import_master as m ON dgc.import_id = m.id
                    WHERE dgc.cm_pi_master_id = a.id
                 ) LIKE ?
                ", ["%{$consignment_no}%"]);
            });
        })
        ->when(!empty($lc_no), function ($q) use ($lc_no) {
            $q->where(function ($subQuery) use ($lc_no) {
                $subQuery->whereRaw("
                    (SELECT GROUP_CONCAT(btb.lc_number SEPARATOR ', ')
                    FROM mbmcomm.btb_master as btb
                    INNER JOIN mbmcomm.btb_child_pi as bcp ON bcp.btb_master_id = btb.id
                    WHERE bcp.cm_pi_master_id = a.id
                 ) LIKE ?
                ", ["%{$lc_no}%"]);
            });
        })
        ->whereIn('a.status', [1,6,8])
        // ->where([['a.c_n_b_approval', 1],['a.tt_foc_type', '<>',4],['a.pi_status','Active']])
        ->where('a.pi_status', 'Active')
        ->where(function ($query) {
            $query->where('a.tt_foc_type', '<>', 4)
                  ->orWhereNull('a.tt_foc_type');
        })
        // ->when(!auth()->user()->canany(['PI Audit']),function($q){
        //     $q->where('a.audit_status',1);
        // })
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('a.pi_no', 'like', "%{$request->search}%")
                ->orWhere('a.pi_lc_portion_no', 'like', "%{$request->search}%")
                ->orWhereRaw("CASE WHEN a.contract_id IS NOT NULL THEN sbyr.b_shortname WHEN a.elc_id IS NOT NULL THEN ebyr.b_shortname ELSE byr.b_shortname END like ?", "%{$request->search}%")
                ->orWhere('b.sup_name', 'like', "%{$request->search}%")
                ->orWhere('f.file_no', 'like', "%{$request->search}%")
                ->orWhere('fi.file_no', 'like', "%{$request->search}%")
                ->orWhere('efile.file_no', 'like', "%{$request->search}%")
                ->orWhere('sc.lc_contract_no', 'like', "%{$request->search}%")
                ->orWhere('elc.elc_no', 'like', "%{$request->search}%");
            });
        })
        ->when($request->has('fabric') && $request->fabric === "true", function ($q) {
            $q->whereRaw("(SELECT pd.mr_cat_item_mcat_id FROM cm_pi_details as pd WHERE pd.pi_id = a.id LIMIT 1) = 1");
        })
        ->when($request->has('accessories') && $request->accessories === "true", function ($q) {
            $q->whereRaw("(SELECT pd.mr_cat_item_mcat_id FROM cm_pi_details as pd WHERE pd.pi_id = a.id LIMIT 1) = 2");
        })
        ->when($request->has('chemical') && $request->chemical === "true", function ($q) {
            $q->where('a.pi_type',2);
        })
        ->when($request->has('machinaries') && $request->machinaries === "true", function ($q) {
            $q->where('a.pi_type',3);
        })
        ->when($pi_no,fn($q) => $q->where('a.pi_no','LIKE',"%{$pi_no}%"))
        ->when($sup_name,fn($q) => $q->where('b.sup_name','LIKE',"%{$sup_name}%"))
        ->when($file_no,fn($q) => $q->where('f.file_no','LIKE',"%{$file_no}%"));

        if ($request->has('pending_audit') && $request->pending_audit === "true") {
          $query = $query->where('a.audit_status', 0);
        }
        if ($request->has('pending_btb') && $request->pending_btb === "true") {
          $query = $query->where('a.btb_status', 0);
        }
        if(!auth()->user()->hasRole('Super Admin') && auth()->user()->canany(['PI Audit']))
        {
            $query->orderBy('a.audit_status','asc');
        }else{
            $query->orderBy('a.btb_status','asc');
        }
        $query = $query->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('a.id');
        });

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }
        
        $query = $query->paginate($per_page);
        $query->getCollection()->transform(function ($item) {
            $item->pi_details = DB::table('cm_pi_details as cpd')
                ->join('cm_pi_master as cpm', 'cpm.id', 'cpd.pi_id')
                ->join('mr_order_entry as moe', 'moe.order_id', 'cpd.order_id')
                ->join('mr_cat_item as item', 'item.id', 'cpd.mr_cat_item_id')
                ->join('mr_style as stl', 'stl.stl_id', 'moe.mr_style_stl_id')
                ->join('mr_season as se', 'se.se_id', 'moe.mr_season_se_id')
                ->select(
                    'moe.order_code',
                    'moe.order_id',
                    'moe.order_delivery_date',
                    'cpm.pi_date',
                    'cpm.sent_date',
                    'cpd.consumption',
                    'cpd.garments_qty',
                    'item.item_name',
                    'stl.stl_no',
                    'se.se_name',
                    DB::raw('DATEDIFF(cpm.sent_date, moe.order_delivery_date) as days_diff')
                )
                ->where('cpd.pi_id', $item->id)
                ->get();
            return $item;
        });

        return new PIForwardingResources($query, []);

  }

  public function btbAuthorization(CmPiMaster $pi)
  {
    try {
      $pi->btb_authorization = 2;
      $pi->btb_authorized_history = json_encode([
        'name' => auth()->user()->name,
        'datetime' => date('d-M-Y hh:ii:ss A')
      ]);

      $pi->save();

      return response()->json(['message' => 'LC open authorization given successfully', 'status' => 'success'], 200);
    } catch (Exception $exception) {
      return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
    }
  }

  public function piAudit(Request $e, $id){
    $params = $e->params;
    $status = $params['pi_approve'] == true ? 1 : ($params['pi_reject'] == true ? 2 : '');
    if($status == ''){
      throw new UserDisplayableException("Please select status either approve or reject!");
    }

    DB::beginTransaction();
    try {
      $pi = CmPiMaster::find($id);
      if ($pi->audit_status == 1) {
        throw new UserDisplayableException("This pi is already been approved!");
      }
      if($status == 1){
        $history = $pi->audit_history ? json_decode($pi->audit_history) : [];
        $history[] = [
          'name' => auth()->user()->name,
          'status' => 1,
          'remarks' => 'Audit approved',
          'date' => date('d-M-Y h:i:s A')
        ];
        if ($params['rejectionNote']) {
          $pi->audit_remarks = $params['rejectionNote'];
        }
        $pi->audit_status = 1;
        $pi->audited_by = auth()->user()->id;
        $pi->audited_at = date('Y-m-d H:i:s');
        $pi->audit_history = json_encode($history);
        $pi->save();

        $approval = null;
        if(in_array($pi->pi_type,[2,3,4,6])){
          $approval = $this->ttApprovalProcess($pi);
          if(!$approval){
            return response()->json([
              'message' => 'Failed to send for approval to DMD Sir', 
              'status' => 'error'
            ], 400);
          }
        }
      } else if($status == 2){
        $getPiDetails = DB::table('cm_pi_details')
          ->select('mr_order_bom_costing_booking_id')
          ->where('pi_id', $pi->id)
          ->pluck('mr_order_bom_costing_booking_id')->unique();
        if(count($getPiDetails) > 0) {
          DB::table('mr_order_bom_costing_booking')
            ->whereIn('id', $getPiDetails)
            ->update(['booking_status' => 0]);
        }
        $history = $pi->audit_history ? json_decode($pi->audit_history) : [];
        $history[] = [
          'name' => auth()->user()->name,
          'status' => 1,
          'remarks' => $params['rejectionNote'] ?? '',
          'date' => date('d-M-Y h:i:s A')
        ];
        if ($params['rejectionNote']) {
          $pi->audit_remarks = $params['rejectionNote'];
        }
        $pi->audit_status = 2;
        $pi->status = 8; // When audit rejected
        $pi->audited_by = auth()->user()->id;
        $pi->audited_at = date('Y-m-d H:i:s');
        $pi->audit_history = json_encode($history);
        $pi->save();

        DB::table('mbmcomm.return_history')->insert([
          'master_id' => $pi->id,
          'type' => 'pi',
          'comment' => $params['rejectionNote'],
          'returned_by' => auth()->user()->id,
        ]);
        // sent mail
        $user = Auth::user();
        $userName = $user->name;
        // Notification
        $sent_by = $pi->sent_by ?? null;

        if ($sent_by) {
          $return_to = User::where('id', $sent_by)->first();
          if ($return_to) {
            $notification_data = [];
            $notification_data['subject'] = 'Audit Return this below PI';
            $notification_data['url'] = url('/merch/proforma_invoice/pi_report/' . $pi->id);
            $notification_data['title'] = 'PI#' . $pi->pi_no . ' Rejected from Audit ' . $userName . ' for this reason- ' . $params['rejectionNote'];

            $return_to->notify((new PiReturn($notification_data))->delay(now()->addSeconds(2)));
          }
        }
      }

      DB::commit();
      return response()->json([
        'message' => 'This pi has been '. ($status == 1 ? 'approved' : 'rejected') .' by Audit.', 
        'status' => 'success',
        'pi_status' => $status,
        'pi_note' => $status == 1 ? 'approved' : 'reject'
      ], 200);
    } catch (Exception $exception) {
      DB::rollBack();
      return response()->json([
        'message' => $exception->getMessage(), 
        'status' => 'error'
      ], 400);
    }
  }

  public function approve(CmPiMaster $pi)
  {
    DB::beginTransaction();
    try {
      if ($pi->audit_status == 1) {
        throw new UserDisplayableException("This pi is already been approved!");
      }
      $history = $pi->audit_history ? json_decode($pi->audit_history) : [];
      $history[] = [
        'name' => auth()->user()->name,
        'status' => 1,
        'remarks' => 'Audit approved',
        'date' => date('d-M-Y h:i:s A')
      ];
      $pi->audit_status = 1;
      $pi->audited_by = auth()->user()->id;
      $pi->audited_at = date('Y-m-d H:i:s');
      $pi->audit_history = json_encode($history);
      $pi->save();
      $approval = null;
      if(in_array($pi->pi_type,[2,3,4,6]))
      {
        $approval = $this->ttApprovalProcess($pi);
        if(!$approval)
        {
          return response()->json(['message' => 'Failed to send for approval to DMD Sir', 'status' => 'error'], 400);
        }
      }
      DB::commit();
      return response()->json(['message' => 'This pi has been approved by Audit.', 'status' => 'success'], 200);
    } catch (Exception $exception) {
      DB::rollBack();
      return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
    }
  }

  public function reject(Request $request, CmPiMaster $pi)
  {
    DB::beginTransaction();
    try {
      $getPiDetails = DB::table('cm_pi_details')
        ->select('mr_order_bom_costing_booking_id')
        ->where('pi_id', $pi->id)
        ->pluck('mr_order_bom_costing_booking_id')->unique();
      if(count($getPiDetails) > 0) {
        DB::table('mr_order_bom_costing_booking')
          ->whereIn('id', $getPiDetails)
          ->update(['booking_status' => 0]);
      }
      $history = $pi->audit_history ? json_decode($pi->audit_history) : [];
      $history[] = [
        'name' => auth()->user()->name,
        'status' => 1,
        'remarks' => $request->notes ?? '',
        'date' => date('d-M-Y h:i:s A')
      ];
      if ($request->has('notes')) {
        $pi->audit_remarks = $request->notes;
      }
      $pi->audit_status = 2;
      $pi->status = 8; // When audit rejected
      $pi->audited_by = auth()->user()->id;
      $pi->audited_at = date('Y-m-d H:i:s');
      $pi->audit_history = json_encode($history);
      $pi->save();

      DB::table('mbmcomm.return_history')->insert([
        'master_id' => $pi->id,
        'type' => 'pi',
        'comment' => $request->notes,
        'returned_by' => auth()->user()->id,
      ]);
      // sent mail
      $user = Auth::user();
      $userName = $user->name;
      // Notification
      $sent_by = $pi->sent_by ?? null;

      if ($sent_by) {
        $return_to = User::where('id', $sent_by)->first();
        if ($return_to) {
          $notification_data = [];
          $notification_data['subject'] = 'Audit Return this below PI';
          $notification_data['url'] = url('/merch/proforma_invoice/pi_report/' . $pi->id);
          $notification_data['title'] = 'PI#' . $pi->pi_no . ' Rejected from Audit ' . $userName . ' for this reason- ' . $request->notes;

          $return_to->notify((new PiReturn($notification_data))->delay(now()->addSeconds(2)));
        }
      }

      DB::commit();

      return response()->json(['message' => 'This pi has been rejected by audit', 'status' => 'success'], 200);
    } catch (Exception $exception) {

      DB::rollBack();

      return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
    }
  }
  
  private function ttApprovalProcess($pi)
    {
        $getProcess = CmPiMaster::getTTProcess();
        $flag = 1;
        $approval_id = false;
        if($getProcess != null && count($getProcess->active_process) > 0){
            $firstStage = collect($getProcess->active_process)->where('id',32)->first();
            $users = User::permission($firstStage->permission)->get();
            $notified_users = [];
             if(!$users->isEmpty())
            {
                foreach ($users as $user) {
                    array_push($notified_users,$user->id);
                }
            }
            if(count($notified_users) > 0)
            {
              $approval = [
                  'process_id' => $firstStage->id,
                  'approval_name' => 'pi_tt_payment',
                  'description' => 'PI TT Payment Approval',
                  'subject_type' => 'App\Models\Commercial\CmPiMaster',
                  'subject_id' => $pi->id,
                  'causer_type' => 'App\User',
                  'position' => 1,
                  'stage_status' => $firstStage->serial,
                  'permission' => $firstStage->permission,
                  'notified_id' => implode(",",$notified_users),
                  'created_by' => auth()->user()->id,
                  'created_at' => date('Y-m-d H:i:s')
              ];
              if(!MrCommonApproval::where([['subject_id', $pi->id],['approval_name', 'pi_tt_payment'],['status','0']])->exists())
              {
                 $approval_data = MrCommonApproval::create($approval);
                 $approval_id = $approval_data  ? true : false;
              }else{
                $approval_id = true;
              }
            }
        }
        return $approval_id;
    }

  public function update(Request $request, $id)
  {

    try {
      $paymentTypeList = DB::table('mbmcomm.setup_lc_payment_type')->orderBy('type_name', 'asc')->pluck('type_name', 'id');
      $incoterm_List = DB::table('mbmcomm.setup_inco_term')->orderBy('name', 'asc')->pluck('name', 'id');
      $period_List = DB::table('mbmcomm.setup_period')->orderBy('period_days', 'asc')->pluck('period_days', 'id');
      $from_the_date_of = DB::table('mbmcomm.setup_btb_from_date')->orderBy('name', 'asc')->pluck('name', 'id');
      $lc_type_list = DB::table('mbmcomm.setup_lc_type')->orderBy('lc_type_name', 'asc')->pluck('lc_type_name', 'id');
      $CurrencyId = DB::table('mbmcomm.setup_currency')->orderBy('currency_name', 'asc')->pluck('currency_name', 'id');

      $PiMasterData = DB::table('mbmcomm.pi_forwarding_details_view AS a')
        ->select([
          'a.id',
          'a.supplier_sup_id',
          'a.sup_name',
          'a.unit_id',
          'a.hr_unit_short_name as hr_unit_name',
          'a.file_no_id',
          'a.file_number',
          'a.ship_mode',
          'a.currency_id',
          'a.buyer_name',
          'a.pi_category',
          'a.ref_no',
          'a.payment_type_id',
          'a.inco_term_id'
        ])
        ->where('a.id', $id)
        ->groupBy('a.inco_term_id', 'payment_type_id', 'ref_no', 'a.id', 'a.supplier_sup_id', 'a.sup_name', 'a.unit_id', 'a.hr_unit_name', 'a.file_no_id', 'a.ship_mode', 'a.file_number', 'a.currency_id', 'a.buyer_name', 'a.pi_category')
        ->first();


      $PiFowardingMasterData = DB::table('mbmcomm.pi_forwarding_master')
        ->select([
          'id',
          'ref_no',
          'file_id',
          'supplier_sup_id',
          'payment_type_id',
          'lc_status',
          'inco_term_id',
          'lc_amount',
          'currency_id',
          'remarks',
          'insurance_no',
          'cover_date',
          'lca_no',
          'shipment_date',
          'expiry_date',
          'period_id',
          'from_date_id',
          'lc_type_id',
          'interest_flag'
        ])
        ->where('id', $id)
        ->first();

      $PiFowardingChild = DB::table('mbmcomm.pi_forwarding_child AS a')
        ->select(
          'a.id',
          'a.pi_forwarding_master_id',
          'a.pi_master_id'
        )
        ->where('a.pi_forwarding_master_id', $PiFowardingMasterData->id)
        ->get();


      $PiFowardingId = array_column($PiFowardingChild->toArray(), 'pi_master_id');


      $PiQuantity = DB::table('mbm_hr_merch.mr_pi_details_view AS a')
        ->select([
          'a.id',
          'a.pi_no',
          'a.pi_date',
          'a.pi_category',
          'a.ship_mode',
          'a.currency', DB::raw('sum(a.order_qty) as order_qty'), DB::raw('sum(a.req_qty) as req_qty'), DB::raw('sum(a.pi_qty) as pi_qty'), DB::raw('sum(nvl(a.pi_value,0)) as pi_value')
        ])
        ->where('a.mr_supplier_sup_id', $PiFowardingMasterData->supplier_sup_id)
        ->where('a.unit_id', $PiMasterData->unit_id)
        ->where('a.file_no_id', $PiFowardingMasterData->file_id)
        // ->whereNotIn('', DB::table('mbmcomm.btb_child_details')->pluck('pi_forwarding_master_id')->toArray())
        ->groupBy('a.pi_no', 'a.pi_date', 'a.pi_category', 'a.ship_mode', 'a.currency', 'a.id')
        ->orderBy('a.pi_no', 'asc')
        ->get();

      return view('commercial/import/pi/pi_forwarding_edit', compact(
        'paymentTypeList',
        'incoterm_List',
        'period_List',
        'from_the_date_of',
        'lc_type_list',
        'PiMasterData',
        'CurrencyId',
        'PiQuantity',
        'PiFowardingMasterData',
        'PiFowardingId'
      ));
    } catch (\Exception $e) {
      toastr()->error($e->getMessage());
      return back();
    }
  }

  public function updateForm(Request $request)
  {


    $validator = Validator::make($request->all(), [
      'currency_id' => 'required',
      'expiry_date' => 'required',
      'file_id' => 'required',
      'from_date_id' => 'required',
      'inco_term_id' => 'required',
      'insurance_no' => 'required',
      'cover_date' => 'required',
      'interest_flag' => 'required',
      'lc_status' => 'required',
      'lc_type_id' => 'required',
      'lca_no' => 'required',
      'payment_type_id' => 'required',
      'period_id' => 'required',
      'shipment_date' => 'required',
      'supplier_sup_id' => 'required',
    ]);


    if ($validator->fails()) {
      return [
        'type' => 'error',
        'msg' => $validator->errors()->first()
      ];
    };

    if ($request->file_id == 'NO') {
      return [
        'type' => 'error',
        'msg' => 'Export file not assign in sales contract...'
      ];
    }


    DB::beginTransaction();
    try {

      // $max_id= DB::table('mbmcomm.pi_forwarding_master')->max('id');

      // $PiForChildDataCheque= DB::table('mbmcomm.pi_forwarding_child')
      //                       ->whereIn('pi_master_id', $request->keep)
      //                       ->count('id');

      //                     if ($PiForChildDataCheque>0){
      //                       return [
      //                         'type' => 'error',
      //                         'msg' => 'This Pi Number Already add to pi forwarding.Please Update'
      //                       ];
      //                     }
      // dd($request->keep);
      if ($request->keep == 'null' or $request->keep == '') {
        return [
          'type' => 'error',
          'msg' => 'Please Select Atleast One Pi...'
        ];
      }


      $PiMasterData = DB::table('mbm_hr_merch.cm_pi_master')
        ->whereIn('id', $request->keep)
        ->get();


      DB::table('mbmcomm.pi_forwarding_master')
        ->where('id', $request->master_id)
        ->update([
          'payment_type_id' => $request->payment_type_id,
          'inco_term_id' => $request->inco_term_id,
          'lc_amount' => $request->pi_total_value,
          'remarks' => $request->remarks,
          'insurance_no' => $request->insurance_no,
          'cover_date' => $request->cover_date,
          'lca_no' => $request->lca_no,
          'shipment_date' => $request->shipment_date,
          'expiry_date' => $request->expiry_date,
          'period_id' => $request->period_id,
          'from_date_id' => $request->from_date_id,
          'lc_type_id' => $request->lc_type_id,
          'interest_flag' => $request->interest_flag,
          'updated_at' => Carbon::now()->toDateString(),
          'updated_by' => auth()->user()->id
        ]);

      $last_id = $request->master_id;

      $delete = DB::table('mbmcomm.pi_forwarding_child')
        ->whereNotIn('pi_master_id', $request->keep)
        ->where('pi_forwarding_master_id', $request->master_id)
        ->delete();


      foreach ($PiMasterData as $key => $value) {
        DB::table('mbmcomm.pi_forwarding_child')
          ->updateOrInsert(
            [
              'pi_master_id' => $value->id,
              'pi_forwarding_master_id' => $last_id
            ],
            [
              'updated_at' => Carbon::now()->toDateString(),
              'updated_by' => auth()->user()->id
            ]
          );
      }


      DB::commit();
      return [
        'type' => 'success',
        'msg' => 'Save Successful',
        'last_id' => $last_id
      ];
    } catch (\Exception $e) {
      DB::rollback();
      return [
        'type' => 'error',
        'msg' => $e->getMessage()
      ];
    }
  }


  public function delete($id)
  {


    DB::beginTransaction();
    try {

      $delete = DB::table('mbmcomm.pi_forwarding_child')
        ->where('pi_forwarding_master_id', $id)
        ->delete();



      $delete = DB::table('mbmcomm.pi_forwarding_master')
        ->where('id', $id)
        ->delete();


      DB::commit();
      return [
        'type' => 'success',
        'msg' => 'Delete Successful'
      ];
    } catch (\Exception $e) {
      DB::rollback();
      return [
        'type' => 'error',
        'msg' => $e->getMessage()
      ];
    }
  }
  public function download($id)
  {
    $pi_file_data = DB::table('mr_file')->whereIn('subject_type', ['PI', 'PI-REVISED'])->where('subject_id', $id)->get();

    $piFiles = $pi_file_data->where('subject_type', 'PI');
    if ($pi_file_data->contains('subject_type', 'PI-REVISED')) {
      $piFiles = $pi_file_data->where('subject_type', 'PI-REVISED');
    }

    $fileName = 'assets/files/pi/pi.zip';
    File::delete(public_path($fileName));
    $zip      = new ZipArchive;
    if ($zip->open(public_path($fileName), ZipArchive::CREATE) === TRUE) {
      foreach ($piFiles as $key => $piFile) {
        $filepath = public_path($piFile->path ? $piFile->path . '/' . $piFile->file : $piFile->file);
        if (File::exists($filepath)) {
          $zip->addFile($filepath, ($key + 1) . '-' . last(explode("/", $filepath)));
        }
      }
      $zip->close();
    }
    if (File::exists(public_path($fileName))) {
      DB::table('cm_pi_master')->where('id', $id)->update(['cm_download_status'=>1]);
      return response()->download(public_path($fileName));
    }
    toastr()->error('File not Found');
    return back();
  }

  public function view($pi_id)
  {
    // dd($pi_id);
    try {

      // $unitList = unit_by_id()->pluck('hr_unit_name','hr_unit_id');
      $buyerList = buyer_by_id()->pluck('b_name', 'b_id');
      //  dd($buyerList);
      $piMaster = CmPiMaster::with('hr_unit')->find($pi_id);
      if ($piMaster->ship_mode) {
        $piMaster->ship_mode = DB::table('mbmcomm.setup_shipping_mode')->where('id', $piMaster->ship_mode)->value('shipping_mode_name');
      } else {
        $piMaster->ship_mode = '';
      }
      $extensions = ['.pdf', '.docx', '.csv', '.xls', '.xlsx', '.jpg', '.jpeg', '.png', '.svg', '.webp'];
      $pi_files = collect(DB::table('mr_file')->where([
        'subject_id' => $pi_id,
        'subject_type' => 'PI',
      ])->get())->map(function ($q) use ($extensions) {
        foreach ($extensions as $extension) {
          if (strpos($q->file, $extension) !== FALSE) {
            $q->extension = $extension;
            if ($extension == '.pdf') {
              $q->icon = '<i class="fa fa-file-pdf-o text-danger fa-3x"></i>';
            } elseif ($extension == '.docx') {
              $q->icon = '<i class="fa fa-file-word-o text-primary fa-3x"></i>';
            } elseif ($extension == '.csv' || $extension == '.xls' || $extension == '.xlsx') {
              $q->icon = '<i class="fa fa-file-excel-o text-success fa-3x"></i>';
            } else {
              $q->icon = '<i class="fa fa-file-image-o fa-3x"></i>';
            }
          }
          $q->file_name = collect(explode('-', $q->file))->last();
          $q->file_path = url('/') . '/' . $q->file;
        }
        return $q;
      });


      //  dd($pi_files);
      if ($piMaster != null) {

        $piDetails = DB::table('cm_pi_details as a')
          ->select([
            'a.*',
            'b.mcat_name',
            'c.item_name',
            'd.art_name', 'd.construction',
            'e.sup_name',
            'f.clr_name',
            'h.stl_no', 'bcb.item_description', 'bcb.mr_article_id', 'bcb.uom', 'bcb.tex_count', 'uom.measurement_short_name', 'bcb.garments_qty'
          ])
          ->leftJoin('mr_material_category as b', 'a.mr_cat_item_mcat_id', 'b.mcat_id')
          ->leftJoin('mr_cat_item as c', 'a.mr_cat_item_id', 'c.id')
          ->leftJoin('mr_article as d', 'a.art_id', 'd.id')
          ->leftJoin('mr_supplier as e', 'a.mr_supplier_sup_id', 'e.sup_id')
          ->leftJoin('mr_material_color as f', 'a.clr_id', 'f.clr_id')
          ->leftJoin('mr_order_entry as g', 'a.order_id', 'g.order_id')
          ->leftJoin('mr_style as h', 'g.mr_style_stl_id', 'h.stl_id')
          ->leftJoin('mr_order_bom_costing_booking as bcb', 'a.mr_order_bom_costing_booking_id', 'bcb.id')
          ->leftJoin('uom', 'a.uom', 'uom.id')
          ->where('pi_id', $pi_id)
          ->get();

        $pi_data = new stdClass;
        $pi_data->pi_master = $piMaster;
        $pi_data->pi_files = $pi_files;
        $pi_data->unit_logo = url('/') . $piMaster->hr_unit->hr_unit_logo;
        $pi_data->buyer = $buyerList[$piMaster->mr_buyer_b_id] ?? '';
        $pi_data->supplier = collect($piDetails)->first()->sup_name;
        $pi_data->pi_details = $piDetails;
        $pi_data->fab_total_garments_qty = collect($piDetails)->where('mcat_name', 'Fabric')->sum('garments_qty');
        $pi_data->sw_total_garments_qty = collect($piDetails)->where('mcat_name', 'Sewing Accessories')->sum('garments_qty');
        $pi_data->fin_total_garments_qty = collect($piDetails)->where('mcat_name', 'Finishing Accessories')->sum('garments_qty');



        $pi_data->fab_total_booking_qty = collect($piDetails)->where('mcat_name', 'Fabric')->sum('booking_qty');
        $pi_data->sw_total_booking_qty = collect($piDetails)->where('mcat_name', 'Sewing Accessories')->sum('booking_qty');
        $pi_data->fin_total_booking_qty = collect($piDetails)->where('mcat_name', 'Finishing Accessories')->sum('booking_qty');

        $pi_data->fab_total_pi_qty = collect($piDetails)->where('mcat_name', 'Fabric')->sum('pi_qty');
        $pi_data->sw_total_pi_qty = collect($piDetails)->where('mcat_name', 'Sewing Accessories')->sum('pi_qty');
        $pi_data->fin_total_pi_qty = collect($piDetails)->where('mcat_name', 'Finishing Accessories')->sum('pi_qty');

        $pi_data->fab_total_pi_value = collect($piDetails)->where('mcat_name', 'Fabric')->sum('pi_value');
        $pi_data->sw_total_pi_value = collect($piDetails)->where('mcat_name', 'Sewing Accessories')->sum('pi_value');
        $pi_data->fin_total_pi_value = collect($piDetails)->where('mcat_name', 'Finishing Accessories')->sum('pi_value');

        $pi_data->grand_total_garments_qty = $pi_data->fab_total_garments_qty + $pi_data->sw_total_garments_qty + $pi_data->fin_total_garments_qty;
        $pi_data->grand_total_booking_qty = $pi_data->fab_total_booking_qty + $pi_data->sw_total_booking_qty + $pi_data->fin_total_booking_qty;
        $pi_data->grand_total_pi_qty = $pi_data->fab_total_pi_qty + $pi_data->sw_total_pi_qty + $pi_data->fin_total_pi_qty;
        $pi_data->grand_total_pi_value = $pi_data->fab_total_pi_value + $pi_data->sw_total_pi_value + $pi_data->fin_total_pi_value;
        // dd($pi_data->grand_total_garments_qty);
        $pi_data->total_pi_qty = $pi_data->grand_total_pi_qty;
        $pi_data->total_pi_value = $pi_data->grand_total_pi_value;
        $pi_data->get_article = article_by_id();
        // dd($pi_data);
        return view("common.pi_booking_view", compact('pi_data'));
      } else {
        return back()->with('error', 'PI Not Found');
      }
    } catch (\Exception $e) {
      $bug = $e->getMessage();
      return back()->with('error', $bug);
    }
  }
  public function returnToMerch(Request $request)
  {
    DB::beginTransaction();
    try {
      $user = Auth::user();
      DB::table('mbmcomm.return_history')->insert([
        'master_id' => $request->selected_pi_id,
        'type' => 'pi',
        'comment' => $request->comment,
        'returned_by' => $user->id,
      ]);
      $status = 2;
      if ($request->status == '6') {
        $status = 7;
      }
      DB::table('cm_pi_master')->where('id', $request->selected_pi_id)->update(['status' => $status, 'remarks'=>$request->comment]);

      $userName = $user->name;
      // Notification
      $pi_information = DB::table('cm_pi_master')->where('id', $request->selected_pi_id)->first();
      $sent_by = $pi_information->sent_by ?? null;

      if ($sent_by) {
        $return_to = User::where('id', $sent_by)->first();
        if ($return_to) {
          $notification_data = [];
          $notification_data['url'] = url('/merch/proforma_invoice/pi_report/' . $request->selected_pi_id);
          $notification_data['title'] = 'PI#' . $pi_information->pi_no . ' return from Commercial ' . $userName . ' for this reason- ' . $request->comment;

          $return_to->notify((new PiReturn($notification_data))->delay(now()->addSeconds(2)));
        }
      }

      // if ($mr_buyer_b_id) {
      //   $users = User::permission('Receiver for Return PI')->get();
      //   $users = collect($users)->map(function ($q) use ($mr_buyer_b_id) {
      //     $buyerData = explode(',', $q->buyer_permissions);
      //     if (in_array($mr_buyer_b_id, $buyerData)) {
      //       return $q;
      //     }
      //     return null;
      //   })->filter();
      //   if (count($users) != 0) {
      //     foreach ($users as $user) {
      //       $notification_data = [];
      //       $notification_data['url'] = url('/merch/proforma_invoice/view/' . $request->selected_pi_id);
      //       $notification_data['title'] = 'PI return from Commercial ' . $userName . ' for this reason- ' . $request->comment;

      //       $user->notify((new PiReturn($notification_data))->delay(now()->addSeconds(2)));
      //     }
      //   }
      // }

      DB::commit();
      $data['type'] = 'success';
      $data['message'] = 'Successfully Return to Merchandiser';

      return response($data);
    } catch (\Exception $e) {
      DB::rollback();
      $data['message'] = $e->getMessage();
      return response($data);
    }
  }
  public function searchFile(Request $request)
  {
    $data  = CMFile::with('bank')->where('file_no', "LIKE", "%{$request->search}%")->get();
    return $data;
  }
  public function getBranch(Request $request)
  {
    $data  = DB::table('bank_branch')->where('bank_id', $request->bank_id)->get();
    return $data;
  }
  public function saveFileAndBranch(Request $request)
  {
    DB::beginTransaction();
    try {
      DB::table('cm_pi_master')->where('id', $request->pi_master_id)->update([
        'file_id' => $request->file_id,
        'branch_id' => $request->branch_id ?? null,
      ]);
      DB::commit();
      $data['type'] = 'success';
      $data['message'] = 'Successfully file include';

      return response($data);
    } catch (\Exception $e) {
      DB::rollback();
      $data['message'] = $e->getMessage();
      return response($data);
    }
  }

  public function piPostTTNoUpdate(Request $request)
    {
        $data['status'] = 'error';
        try {
            $updated = CmPiMaster::findOrFail($request->id)->update(['post_tt_no' => $request->post_tt_no,'updated_by' => auth()->user()->id]);
            if($updated)
            {
                $data['status'] = 'success';
                $data['message'] = 'Data saved successfully';
            }else{
                $data['message'] = 'Failed to update';
            }
        } catch (\Throwable $th) {
            $data['message']  = $th->getMessage();
        }
        return response()->json($data);
    }
}
