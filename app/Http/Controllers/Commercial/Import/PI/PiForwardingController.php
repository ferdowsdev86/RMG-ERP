<?php

namespace App\Http\Controllers\Commercial\Import\PI;

use App\User;
use stdClass;
use ZipArchive;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Models\Commercial\CmPiMaster;
use DB, ACL, DataTables, Auth, Validator;
use App\Notifications\Commercial\PiReturn;
use App\Http\Resources\Commercial\PIForwardingResources;

class PiForwardingController extends Controller
{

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
        $data = [];
    //     $data = DB::table('cm_pi_master as a')
    //     ->leftJoin('mr_supplier as b', 'a.mr_supplier_sup_id', 'b.sup_id')
    //     ->leftJoin('mbmcomm.setup_shipping_mode as sm', 'a.ship_mode', '=', 'sm.id')
    //     ->select([
    //       'a.id',
    //       'a.pi_no',
    //       'a.mr_supplier_sup_id',
    //       'a.total_pi_qty',
    //       'a.total_pi_value',
    //       'a.pi_category',
    //       'sm.shipping_mode_name as ship_mode',
    //       'a.pi_date',
    //       'a.pi_status','a.btb_status',
    //       'a.status',
    //       'b.sup_name as supplier'
    //     ])
    //     ->whereIn('a.status', [1,6])
    //     ->orderBy('a.id', 'DESC')
    //     ->get();

    //   $piFile = DB::table('mr_file')->whereIn('subject_type', ['PI','PI-REVISED'])->groupBy('subject_id')->get();

    //   $order_ids = DB::table("cm_pi_details")
    //         ->select("order_id", "pi_id")
    //         ->get();
    // $order_ids = collect($order_ids)
    //     ->groupBy("pi_id", true)
    //     ->map(function ($q) {
    //         return collect($q)->first()->order_id;
    //     });

    // $sales_contact_amend = DB::table('cm_sales_contract_amend as a')
    // ->select('a.amend_no', 'a.cm_sales_contract_id', 'a.id')
    // ->orderBy('a.amend_no', 'desc')
    // ->get();
    // $sales_contact_amend = collect($sales_contact_amend)
    // ->groupBy('cm_sales_contract_id', true)
    // ->map(function($q){
    //     return $q->pluck('id')->first();
    // });

    // $file_info = DB::table('cm_file')->get()->pluck('file_no','id');

    // $sales_contact_info = DB::table('cm_sales_contract_order as a')
    // ->leftJoin('cm_sales_contract as c','a.cm_sales_contract_id','c.id')
    // ->select('a.mr_order_entry_order_id', 'c.lc_contract_no', 'c.file_no_id')
    // ->whereIn('a.cm_sales_contract_amend_id', $sales_contact_amend)
    // ->get();
    // $sales_contract = collect($sales_contact_info)
    // ->groupBy('mr_order_entry_order_id', true)
    // ->map(function($q) use($file_info){
    //     $p = $q->first();
    //     $p->file_no =isset($file_info[$p->file_no_id])? $file_info[$p->file_no_id] : '';
    //     return $p;
    // });

    //   $data = collect($data)->map(function ($q) use ($piFile,$order_ids,$sales_contract) {

    //     $q->file_exists = false;
    //     if ($piFile->where('subject_id', $q->id)->first()) {
    //       $q->file_exists = true;
    //     }
    //     $order_id = $order_ids[$q->id] ?? "";
    //     $q->sales_contract_no  = isset($sales_contract[$order_id]->lc_contract_no) ? $sales_contract[$order_id]->lc_contract_no : '';

    //     // $q->btb_status = DB::table('mbmcomm.btb_child_pi')->where('cm_pi_master_id', $q->id)->exists() ? true : false;

    //     return $q;
    //   });
      // dd($data);
      return view('commercial/import/pi/pi_forwarding_list', compact('data'));
    } catch (\Exception $e) {
      toastr()->error($e->getMessage());
      return back();
    }
  }


  public function pifowdinglistdata(Request $request)
  {

    $query = DB::table('cm_pi_master as a')
        ->leftJoin('mr_supplier as b', 'a.mr_supplier_sup_id', 'b.sup_id')
        // ->leftJoin('hr_unit as u', 'a.unit_id', 'u.hr_unit_id')
        ->leftJoin('mr_buyer as byr', 'a.mr_buyer_b_id', 'byr.b_id')
        ->leftJoin('mbmcomm.setup_shipping_mode as sm', 'a.ship_mode', 'sm.id')
        // ->leftJoin('mbmcomm.btb_child_pi as bpi', 'a.id', 'bpi.cm_pi_master_id')
        // ->leftJoin('mbmcomm.btb_child as btba', 'bpi.btb_child_id', 'btba.id')
        // ->leftJoin('mbmcomm.btb_master as btb', 'bpi.btb_master_id', 'btb.id')
        ->leftJoin('cm_sales_contract as sc', 'a.contract_id', 'sc.id')
        ->leftJoin('cm_file as f', 'sc.file_no_id', 'f.id')
        ->select(
        'a.id',
        'a.pi_no',
        'a.total_pi_qty',
        'a.status',
        'a.pi_category',
        'sm.shipping_mode_name as ship_mode',
        'a.pi_date',
        'a.pi_status',
        'a.btb_status',
        DB::raw("(CASE WHEN a.btb_status = '1' THEN 'DONE' ELSE 'NOT DONE' END) as btb_status_text"),
        DB::raw("(CASE WHEN a.revision_status = '1' THEN a.pi_revision_value ELSE a.total_pi_value END) as total_pi_value"),
        'b.sup_name',
        // 'u.hr_unit_short_name',
        'byr.b_shortname',
        // 'btb.lc_number',
        // 'btba.amend_no',
        DB::raw("DATE_FORMAT(a.last_shipment_date,'%d-%b-%y') as last_shipment_date"),
        'sc.lc_contract_no',
        'f.file_no',DB::raw("(SELECT COUNT(id) FROM mr_file WHERE subject_type IN ('PI','PI-REVISED') AND subject_id = a.id)  as total_file")
        )
        ->whereIn('a.status', [1,6])
        ->where('a.c_n_b_approval', 1)
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('a.pi_no', 'like', "%{$request->search}%")
                ->orWhere('byr.b_shortname', 'like', "%{$request->search}%")
                ->orWhere('byr.b_name', 'like', "%{$request->search}%")
                ->orWhere('b.sup_name', 'like', "%{$request->search}%")
                ->orWhere('f.file_no', 'like', "%{$request->search}%")
                ->orWhere('sc.lc_contract_no', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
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

        // $piFile = DB::table('mr_file')->whereIn('subject_type', ['PI','PI-REVISED'])->groupBy('subject_id')->get();

        // $order_ids = DB::table("cm_pi_details")
        //     ->select("order_id", "pi_id")
        //     ->get();
        // $order_ids = collect($order_ids)
        //     ->groupBy("pi_id", true)
        //     ->map(function ($q) {
        //         return collect($q)->first()->order_id;
        //     });


        // $sales_contact_amend = DB::table('cm_sales_contract_amend as a')
        // ->select('a.amend_no', 'a.cm_sales_contract_id', 'a.id')
        // ->orderBy('a.amend_no', 'desc')
        // ->get();
        // $sales_contact_amend = collect($sales_contact_amend)
        // ->groupBy('cm_sales_contract_id', true)
        // ->map(function($q){
        //     return $q->pluck('id')->first();
        // });

        // $file_info = DB::table('cm_file')->get()->pluck('file_no','id');

        // $sales_contact_info = DB::table('cm_sales_contract_order as a')
        // ->leftJoin('cm_sales_contract as c','a.cm_sales_contract_id','c.id')
        // ->select('a.mr_order_entry_order_id', 'c.lc_contract_no', 'c.file_no_id')
        // ->whereIn('a.cm_sales_contract_amend_id', $sales_contact_amend)
        // ->get();
        // $sales_contract = collect($sales_contact_info)
        // ->groupBy('mr_order_entry_order_id', true)
        // ->map(function($q) use($file_info){
        //     $p = $q->first();
        //     $p->file_no =isset($file_info[$p->file_no_id])? $file_info[$p->file_no_id] : '';
        //     return $p;
        // });

        // $data = tap($query, function ($q) use ($piFile){
        //     $q->getCollection()->transform(function ($value) use ($piFile){
        //         $value->file_exists = false;
        //         if (collect($piFile)->where('subject_id', $value->id)->first()) {
        //             $value->file_exists = true;
        //         }
        //         // $order_id = $order_ids[$value->id] ?? "";
        //         // $value->sales_contract_no  = isset($sales_contract[$order_id]->lc_contract_no) ? $sales_contract[$order_id]->lc_contract_no : '';
        //         // $value->file_no  = isset($sales_contract[$order_id]->file_no) ? $sales_contract[$order_id]->file_no : '';
        //         return $value;
        //     });
        //     return $q;
        // });
            // dd($query);
        return new PIForwardingResources($query, []);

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
        $filepath = public_path($piFile->file);
        if (File::exists($filepath)) {
          $zip->addFile($filepath, ($key + 1) . '-' . last(explode("/", $filepath)));
        }
      }
      $zip->close();
    }
    if (File::exists(public_path($fileName))) {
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
      DB::table('cm_pi_master')->where('id', $request->selected_pi_id)->update(['status' => $status]);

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
}
