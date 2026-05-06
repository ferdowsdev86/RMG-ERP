<?php

namespace App\Http\Controllers\Merch\ProformaInvoice;

use PDF;
use App\User;
use App\Models\Hr\Unit;
use App\Models\Merch\MrFile;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use App\Models\Merch\PoBooking;
use App\Models\Merch\PoBookingPi;
use App\Models\Commercial\CmPiBom;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Commercial\CmPiMaster;
use ACL, DataTables, Form, stdClass, Str;
use Illuminate\Support\Facades\Validator;
use App\Notifications\Commercial\PiReturn;
use App\Models\Commercial\PiForwardDetails;
use App\Models\Merch\OrderBomCostingBooking;
use App\Notifications\Merch\NotifyWithEmail;
use App\Models\PmsModels\Suppliers as PmsSupplier;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Merch\CmPiDetail;

class ProformaInvoiceController extends Controller
{
    private $replace_key = [
        "{BOOKING_DATE}",
        "{DELIVERY_DATE}",
        "{BANK_NAME}",
        "{BANK_ADDRESS}",
        "{BANK_BRANCH}",
        "{SWIFT_CODE}",
    ];

    public function showList()
    {
        try {
            return view("merch.proforma_invoice.pi_list");
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function showListNew()
    {
        return view("merch.proforma_invoice.pi_list_new");
    }

    public function attributes()
    {
        $result['type'] = 'error';
        try {
            $data['new_pi'] = auth()->user()->can("New PI");
            $data['edit_pi'] = auth()->user()->can("Edit PI");
            $data['view_sales_contract'] = auth()->user()->can("View Sales Contract");
            $data['send_to_commercial_or_store'] = auth()->user()->canany(["Send to Commercial", "Send to Commercial Or Store"]);
            $data['view_booking'] = auth()->user()->can("View Booking");
            $data['order_list'] = auth()->user()->can("Order List");
            $data['delete_pi'] = auth()->user()->can("Delete PI");
            $data['edit_block_pi'] = auth()->user()->can("Edit Block PI");
            $data['shipmode'] = collect(ship_mode_by_id())->pluck('shipping_mode_name', 'id');
            $data['buyer_list'] = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
            $data['suppliers'] = collect(supplier_by_id())->where('status', 1)->pluck('sup_name', 'sup_id');
            $data['users'] = DB::table('users')->pluck('name','id');
            $data['super_admin'] = auth()->user()->hasRole("Super Admin");
            $data['user_id'] = auth()->user()->id;
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function managementPiApproval(){
        $suppliers = DB::table('cm_pi_master as cpm')
            ->join('mr_supplier as sp', 'sp.sup_id', 'cpm.mr_supplier_sup_id')
            ->where('cpm.management_approval_status', 0)
            ->select('sp.sup_name as name', 'sp.sup_id as id')
            ->groupBy('cpm.mr_supplier_sup_id')
            ->orderBy('sp.sup_name', 'asc')
            ->get();

        $data = [
            'units' => Unit::orderBy('hr_unit_short_name', 'asc')->get(),
            'suppliers' => $suppliers
        ];
        return view("merch.proforma_invoice.management_approval", compact('data'));
    }

    public function managementPiApprovalData(Request $e){
        $unit_id = $e->unit_id ?? "";
        $supplier_id = $e->supplier_id ?? "";
        $pi_no = $e->pi_no ?? "";

        $qry = CmPiMaster::with([
            'pi_details.order.style',
            'pi_details.order.season',
            'pi_details.item',
            'supplier',
            'created_by',
            'audited_by',
            'hr_unit'
        ])
        ->when($unit_id, function($q) use($unit_id){
            $q->whereIn('unit_id', $unit_id);
        })
        ->when($supplier_id, function($q) use($supplier_id){
            $q->where('mr_supplier_sup_id', $supplier_id);
        })
        ->when($pi_no, function($q) use($pi_no){
            $q->where('pi_no', 'like', '%'.$pi_no.'%');
        })
        ->where('management_approval_status', 0)
        ->orderBy('created_at', 'desc')
        ->get();
        $perPage = $e->input('per_page', 20);
        $rslt = $perPage === 'All' ? $qry->get() : $qry->paginate($perPage);
        return new QueryBuilderBaseDataTableCollection($rslt);
    }

    public function managementPiApprovalStatus(Request $e, $id){
        DB::beginTransaction();
        try {
            // dd($e);
            $qry = CmPiMaster::find($id);
            if($e->pi_approve == true){
                $qry->management_approval_status = 1;
            } else if($e->pi_reject == true){
                $qry->management_approval_status = 2;
            }
            $qry->management_reject_reason = $e->comment;
            if($qry->save()){
                $pi_data = $e->pi_data;
                if(count($pi_data) > 0){
                    foreach($pi_data as $pi_data_ftc){
                        $cdt = CmPiDetail::find($pi_data_ftc['id']);
                        $cdt->management_approval_status = $e->pi_approve == true ? 1 : ($e->pi_reject == true ? 2 : $qry->management_approval_status);
                        $cdt->save();
                    }    
                }

                DB::commit();
                return response()->json([
                    'message' => 'Action Successful',
                    'type' => 'success'
                ]);
            }

            DB::rollBack();
            return response()->json([
                'message' => 'Something wrong',
                'type' => 'error'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'type' => 'error'
            ]);
        }
        
    }

    public function getPIListDataNew(Request $request)
    {

        $users = DB::table('users')->pluck('name','id');
        // $details = DB::table('cm_pi_details as cpd')
        // ->leftJoin('mr_order_entry as o', 'cpd.order_id', '=', 'o.order_id')
        // ->leftJoin('mr_cat_item as i', 'cpd.mr_cat_item_id', '=', 'i.id')
        // ->select(
        //     'cpd.pi_id',
        //     DB::raw("GROUP_CONCAT(DISTINCT o.order_code ORDER BY o.order_code SEPARATOR ', ') as order_code"),
        //     DB::raw("GROUP_CONCAT(DISTINCT i.item_name ORDER BY i.item_name SEPARATOR ', ') as item_name")
        // )
        // ->groupBy('cpd.pi_id');
        $query = DB::table("cm_pi_master as a")
            ->select(
                "a.id",
                "a.pi_type",
                "a.pi_no",
                "a.mr_supplier_sup_id",
                "a.mr_buyer_b_id",
                "a.total_pi_qty",
                "a.total_pi_value",
                "a.pi_category",
                "a.pi_date",
                "a.status",
                "a.create_status",
                "a.sent_date",
                "a.btb_status",
                "a.block_status",
                "a.approval",
                "a.block_remaining_value",
                "csc.lc_contract_no",
                "a.c_n_b_approval",
                "a.c_n_b_comment",
                "a.ship_mode",
                "a.lc_amend_path",
                "a.audit_status",
                DB::raw("COALESCE(mbm.mr_booking_id, a.booking_no) as booking_no"),
                "a.tt_foc_type",
                "a.tt_approval_status",
                "a.tt_payment_type",
                "a.booking_master_id",
                "a.audit_remarks",
                "a.remarks",
                "a.created_by",
                "a.audited_by",
                DB::raw("DATE_FORMAT(a.created_at, '%d %b, %Y %h:%i %p') as created_at"),
                DB::raw("DATE_FORMAT(a.created_at, '%Y-%m-%d') as created_date"),
                "a.new_pi",
                "a.management_approval_status",
                "a.management_reject_reason"
                //  DB::raw("d.order_code"),
                // DB::raw("d.item_name")
                  
            )
            // ->leftJoinSub($details, 'd', function ($join) {
            //     $join->on('d.pi_id', '=', 'a.id');
            // })
            ->leftJoin("mr_booking_masters as mbm", "a.booking_master_id", "mbm.id")
            ->leftJoin("cm_sales_contract as csc", "a.contract_id", "csc.id")
            ->orderBy("a.id", "DESC")
            ->whereNotIn('pi_type', [5,6])
            ->whereIn('wash_pi', [0])
            ->when($request->filled('search'), function ($q) use ($request, $users) {
                $value = $request->search;
                $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
                $filteredBuyerIds = $buyerList->filter(function ($shortname) use ($value) {
                    return stripos($shortname, $value) !== false;
                })->keys()->toArray();
                $filteredUserIds = $users->filter(function ($shortname) use ($value) {
                    return stripos($shortname, $value) !== false;
                })->keys()->toArray();

                $q->where('a.pi_no', 'like', "%{$value}%")
                ->orWhere('csc.lc_contract_no', 'like', "%{$value}%")
                ->orWhereRaw("COALESCE(mbm.mr_booking_id, a.booking_no) like ?", ["%{$value}%"])
                ->orWhereIn('a.mr_buyer_b_id', $filteredBuyerIds)
                ->orWhereIn('a.created_by', $filteredUserIds);
            })
            ->when(isset($request->pi_type) && !empty($request->pi_type), function ($q) use ($request) {
                $q->where('a.pi_type', $request->pi_type);
            })
            ->when($request->filled('filter'), function ($q) use ($request,$users) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'pi_no':
                                    $q->where('a.pi_no', 'like', "%{$value}%");
                                    break;
                                case 'booking_no':
                                    $q->whereRaw("COALESCE(mbm.mr_booking_id, a.booking_no) like ?", ["%{$value}%"]);
                                    break;
                                case 'creator':
                                    $filteredUserIds = $users->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('a.created_by', $filteredUserIds);
                                    break;
                                case 'mr_buyer_b_id':
                                    $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
                                    $filteredBuyerIds = $buyerList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('a.mr_buyer_b_id', $filteredBuyerIds);
                                    break;
                                case 'mr_supplier_sup_id':
                                    $supplierList = collect(supplier_by_id())->pluck('sup_name', 'sup_id');
                                    $filteredSupplierIds = $supplierList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('a.mr_supplier_sup_id', $filteredSupplierIds);
                                    break;
                                case 'block_status':
                                    if($value == 'Block PI'){
                                        $q->where('a.block_status', "1");
                                    }else if($value == 'RTGS PI'){
                                        $q->where('a.tt_foc_type', "3");
                                    }else if($value == 'TT PI'){
                                        $q->where('a.tt_foc_type', "1");
                                    }else if($value == 'TT FOC PI'){
                                        $q->where('a.tt_foc_type', "2");
                                    }else if($value == 'Chemical PI'){
                                        $q->where('a.pi_type', "2");
                                    }else if($value == 'Machinery PI'){
                                        $q->where('a.pi_type', "3");
                                    }else if($value == 'Direct PI'){
                                        $q->where('a.pi_type', "1");
                                    } else if ($value == 'Regular PI') {
                                        $q->whereNotIn('a.pi_type', ["1", "2", "3"])
                                          ->whereNotIn('a.tt_foc_type', ["1", "2", "3"])
                                          ->where('a.block_status', "!=", "1");
                                    }
                                    break;
                                // case 'order_code':
                                //     $q->whereExists(function ($sub) use ($value) {
                                //         $sub->select(DB::raw(1))
                                //             ->from('cm_pi_details as cpd_search')
                                //             ->join('mr_order_entry as o_search', 'cpd_search.order_id', '=', 'o_search.order_id')
                                //             ->whereColumn('cpd_search.pi_id', 'a.id')
                                //             ->where('o_search.order_code', 'LIKE', "%{$value}%");
                                //     });
                                //     break;
                                // case 'item_name':
                                //     $q->whereExists(function ($sub) use ($value) {
                                //         $sub->select(DB::raw(1))
                                //             ->from('cm_pi_details as cpd_search')
                                //             ->join('mr_cat_item as i_search', 'cpd_search.mr_cat_item_id', '=', 'i_search.id')
                                //             ->whereColumn('cpd_search.pi_id', 'a.id')
                                //             ->where('i_search.item_name', 'LIKE', "%{$value}%");
                                //     });
                                //     break;
                                case 'status':
                                    if ($value == 'Pending') {
                                        $q->where('a.status', '0');
                                    }else if($value == 'Pending for Approval'){
                                        $q->where('a.block_status', "1")->where('a.approval', "0");
                                    }else if($value == 'Rejected'){
                                        $q->where('a.block_status', "1")->where('a.approval', "2");
                                    }else if($value == 'Audit Pending'){
                                        $q->where('a.audit_status', "0")->whereIn('a.status', [1,8]);
                                    }else if($value == 'Audit Rejected'){
                                        $q->where('a.audit_status', "2");
                                    }else if($value == 'Approval Pending'){
                                        $q->where(function($query) {
                                            $query->where('a.status', "1")
                                                  ->whereIn('a.tt_foc_type', ['1','3'])
                                                  ->where('a.tt_approval_status','0');
                                        })->orWhere(function($query) {
                                            $query->where('a.status', "6")
                                                  ->whereIn('a.tt_foc_type', [1,3])
                                                  ->where('tt_approval_status', '0');
                                        });
                                    }else if($value == 'Approval Rejected'){
                                        $q->where('a.status', "1")->whereIn('a.tt_foc_type', ['1','3'])->where('a.tt_approval_status','2');
                                    }else if($value == 'C&B Pending'){
                                        $q->where('a.status', "0")->where('a.c_n_b_approval','0');
                                    }else if($value == 'Sent Commercial'){
                                        $q->where(function($query) {
                                            $query->where('a.status', "1")
                                                  ->whereNotIn('a.tt_foc_type', ['1','3'])
                                                  ->where('c_n_b_approval', '!=', '0');
                                        })->orWhere(function($query) {
                                            $query->where('a.status', "6")
                                                  ->whereNotIn('a.tt_foc_type', ['1','3'])
                                                  ->where('c_n_b_approval', '!=', '0');
                                        });
                                    }else if($value == 'Back C&B'){
                                        $q->where('a.status', "2")->where('c_n_b_approval','2');
                                    }else if($value == 'Back Commercial'){
                                        $q->where('a.status', "2")->where('c_n_b_approval','!=','2');
                                    }else if($value == 'Sent Store'){
                                        $q->where('a.status', "3")->where('c_n_b_approval','!=','0');
                                    }else if($value == 'C&B Pending'){
                                        $q->where('a.status', "3")->where('c_n_b_approval','0');
                                    }else if($value == 'Back Store'){
                                        $q->where('a.status', "4");
                                    }else if($value == 'Store Received Goods'){
                                        $q->where('a.status', "5");
                                    }else if($value == 'Approval Rejected'){
                                        $q->where('a.status', "6")->whereIn('a.tt_foc_type', [1,3])->where('tt_approval_status', '2');
                                    }else if($value == 'Back Commercial'){
                                        $q->where('a.status', "7");
                                    }
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            })
            ->groupBy('a.id');

            $shipmode = collect(ship_mode_by_id())->pluck('shipping_mode_name', 'id');
            $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
            $suppliers = collect(supplier_by_id())->where('status', 1)->pluck('sup_name', 'sup_id');

            $users = DB::table('users')->pluck('name','id');
            if($request->export == 'excel'){
                $import_child_info = DB::table("mbmcomm.import_child as i")->select('cm_pi_master_id')->get()->keyBy('cm_pi_master_id');
                $filename = 'PI-List.xlsx';
                $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($suppliers, $buyerList, $shipmode, $import_child_info, $users) {
                    $status = 'Approval Pending';
                    if($row->block_status=="1"){
                        if($row->approval == "0"){
                            $status = 'Pending for Approval';
                        }elseif($row->approval == "2"){
                            $status = 'Rejected';
                        }
                    }
                    if ($row->status == '1') {
                        $status = 'Sent Commercial';
                        if(in_array($row->tt_foc_type, [1,3])){
                            if($row->tt_approval_status == "0"){
                                $status = 'Approval Pending';
                            }elseif ($row->tt_approval_status == "2") {
                                $status = 'Approval Rejected';
                            }
                        }
                        if($row->c_n_b_approval == '0'){
                            $status = 'C&B Pending';
                        }
                    } elseif ($row->status == '2') {
                        if($row->c_n_b_approval == '2'){
                            $status = 'Back C&B';
                        }else{
                            $status = 'Back Commercial';
                        }
                    } elseif ($row->status == '3') {
                        $status = 'Sent Store';
                        if($row->c_n_b_approval == '0'){
                            $status = 'C&B Pending';
                        }
                    } elseif ($row->status == '4') {
                        $status = 'Back Store';
                    } else if ($row->status == '5') {
                        $status = 'Store Received Goods';
                    } elseif ($row->status == '6') {
                        $status = 'Sent Commercial';
                        if(in_array($row->tt_foc_type, [1,3])){
                            if($row->tt_approval_status == "0"){
                                $status = 'Approval Pending';
                            }elseif ($row->tt_approval_status == "2") {
                                $status = 'Approval Rejected';
                            }
                        }
                        if($row->c_n_b_approval == '0'){
                            $status = 'C&B Pending';
                        }
                    } elseif ($row->status == '7') {
                        $status = 'Back Commercial';
                    } else {
                        $status = 'Pending';
                    }

                    $consignment_status = 'Consignment Pending';
                    if ($row->btb_status == "1") {
                        $consignment = $import_child_info[$row->id] ?? false;
                        $consignment_status = $consignment ? 'Consignment Done' : 'Consignment Pending';
                    }

                    $pi_type = 'Regular PI';
                    if($row->tt_foc_type == "1"){
                        $pi_type = 'TT PI';
                    } elseif($row->tt_foc_type == "2"){
                        $pi_type = 'TT FOC PI';
                    } elseif($row->tt_foc_type == "3"){
                        $pi_type = 'RTGS PI';
                    } elseif ($row->block_status == "1") {
                        $pi_type = 'Block PI';
                    } else {
                        if($row->pi_type == "2"){
                            $pi_type = 'Chemical PI';
                        }elseif($row->pi_type == "3"){
                            $pi_type = 'Machinery PI';
                        }elseif($row->pi_type == "4"){
                            $pi_type = 'Machinery PI';
                        }elseif($row->pi_type == "1"){
                            $pi_type = 'Direct PI';
                        }
                        $pi_type = 'Regular PI';
                    }

                    return [
                        'Buyer' => $buyerList[$row->mr_buyer_b_id] ?? "",
                        'PI No' => $row->pi_no,
                        'Booking No' => $row->booking_no,
                        'Sales Contract No' => $row->lc_contract_no,
                        'Supplier' => $suppliers[$row->mr_supplier_sup_id] ?? "",
                        // 'Order No' => $row->order_code,
                        // 'Item' => $row->item_name,
                        'PI Qty' => $row->total_pi_qty,
                        'PI Value' => $row->total_pi_value,
                        'Category' => $row->pi_category,
                        'Ship Mode' => $shipmode[$row->ship_mode] ?? "",
                        'PI Date' => $row->pi_date,
                        'PI Sent Date' => $row->sent_date,
                        'BTB' => $row->btb_status == 1 ? 'BTB Done' : 'BTB Pending',
                        'Cons.' => $consignment_status,
                        'Status' => $status,
                        'PI Type' => $pi_type,
                        'Creator' => $users[$row->created_by] ?? "",
                        'Audited By' => $users[$row->audited_by] ?? ""
                    ];
                });
                // return response()->json(['download' => $filename]);
                $explodedPath = explode('/', $exportedFilePath);
                $fileName = $explodedPath[count($explodedPath) - 1];
                return response()->json(['download' => config('app.url').'/'.$fileName]);
            }
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);

        $cm_pi_master_ids = collect($results->items())->pluck('id')->toArray();
        $import_child_info = DB::table("mbmcomm.import_child")
            ->whereIn('cm_pi_master_id', $cm_pi_master_ids)
            ->get();

        $cm_pi_details = DB::table('cm_pi_details')->select('mr_cat_item_mcat_id','pi_id')->whereIn('pi_id', $cm_pi_master_ids)->get()->keyBy('pi_id')->all();

        $tt_approval = DB::table('mr_common_approval as mca')
            ->select('cpm.id', 'mca.approval_name', DB::raw('GROUP_CONCAT(u.name SEPARATOR ", ") as user_names'))
            ->join('cm_pi_master as cpm', 'mca.subject_id', '=', 'cpm.id')
            ->leftJoin('users as u', function ($join) {
                $join->whereJsonContains('mca.notified_id', DB::raw('u.id'));
            })
            ->whereIn('cpm.id', $cm_pi_master_ids)
            ->whereIn('cpm.tt_foc_type', [1, 2, 3])
            ->where('mca.approval_name', 'pi_tt_payment')
            ->groupBy('cpm.id')
            ->pluck('user_names', 'cpm.id');

        $results->getCollection()->transform(function ($q) use ($import_child_info, $tt_approval, $cm_pi_details) {
            $q->consignment = $import_child_info[$q->id] ?? [];
            $q->tt_approval = $tt_approval[$q->id] ?? '';
            $q->mr_cat_item_mcat_id = $cm_pi_details[$q->id]->mr_cat_item_mcat_id ?? '';
            return $q;
        });
        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function getPIListData()
    {
        try {
            $edit_pi = auth()->user()->can("Edit PI");
        $edit_block_pi = auth()->user()->can("Edit Block PI");
        $view_pi = auth()->user()->can("View PI");
        $send_to_commercial_or_store = auth()->user()->canany(["Send to Commercial", "Send to Commercial Or Store"]);
        $new_pi = auth()->user()->can("New PI");
        $view_sales_contract = auth()->user()->can("View Sales Contract");
        $view_booking = auth()->user()->can("View Booking");
        $order_list = auth()->user()->can("Order List");
        $delete_pi = auth()->user()->can("Delete PI");
        $cNbApproval = auth()->user()->can("PI C&B Notification");
        $userId = auth()->user()->id;
        $superAdmin = auth()->user()->hasRole("Super Admin");
        $developer = auth()->user()->hasRole("Developer");
        $data = DB::table("cm_pi_master as a")
            // ->leftJoin("mbmcomm.setup_shipping_mode as sm", "a.ship_mode", "=", "sm.id")
            ->select(["a.id", 'a.create_status', 'a.pi_type', 'a.booking_master_id', "a.pi_no", "a.mr_supplier_sup_id", 'a.mr_buyer_b_id', "a.total_pi_qty", "a.total_pi_value", "a.pi_category", "a.pi_date", "a.status", 'a.sent_date', "a.btb_status", 'a.created_by', 'a.block_status', 'a.approval', 'a.block_remaining_value', 'a.contract_id', 'a.c_n_b_approval', 'a.created_by', 'a.c_n_b_comment',"a.ship_mode", 'a.lc_amend_path',
                DB::raw("(SELECT mr_booking_masters.mr_booking_id FROM mr_booking_masters WHERE mr_booking_masters.id = a.booking_master_id LIMIT 1) AS booking_no"),"a.tt_foc_type","a.tt_approval_status","a.tt_payment_type"
                /*DB::raw("(SELECT b.mr_booking_id FROM cm_pi_details AS pid LEFT JOIN mr_booking AS b ON pid.booking_id=b.id
                     WHERE pid.pi_id = a.id ORDER BY pid.id ASC LIMIT 1) AS booking_no"),*/
                /*DB::raw("(SELECT mbmcomm.btb_child_pi.id FROM mbmcomm.btb_child_pi
                     WHERE mbmcomm.btb_child_pi.cm_pi_master_id = a.id ORDER BY mbmcomm.btb_child_pi.id ASC LIMIT 1) AS btb_child_pi"),*/
            ]);

        if (!auth()->user()->hasRole("Super Admin")) {
            $data->whereIn("mr_buyer_b_id", auth()->user()->buyer_permissions())->orWhere('mr_buyer_b_id', 0);
        }
        $data = $data->orderBy("a.id", "DESC")->get();
        $userIds = array_column($data->toArray(), 'created_by');
        $users = DB::table('users')->whereIn('id', $userIds)->pluck('name','id');

        /*$order_ids = DB::table("cm_pi_details")
            ->select("order_id", "pi_id")
            ->get();
        $order_ids = collect($order_ids)
            ->groupBy("pi_id", true)
            ->map(function ($q) {
                return collect($q)->first()->order_id;
            });*/

        /*$sales_contact_amend = DB::table('cm_sales_contract_amend as a')
            ->select('a.amend_no', 'a.cm_sales_contract_id', 'a.id')
            ->orderBy('a.amend_no', 'desc')
            ->get();
        $sales_contact_amend = collect($sales_contact_amend)
            ->groupBy('cm_sales_contract_id', true)
            ->map(function ($q) {
                return $q->pluck('id')->first();
            });

        $file_info = DB::table('cm_file')->get()->pluck('file_no', 'id');

        $sales_contact_info = DB::table('cm_sales_contract_order as a')
            ->leftJoin('cm_sales_contract as c', 'a.cm_sales_contract_id', 'c.id')
            ->select('a.mr_order_entry_order_id', 'c.lc_contract_no', 'c.file_no_id')
            ->whereIn('a.cm_sales_contract_amend_id', $sales_contact_amend)
            ->get();
        $sales_contract = collect($sales_contact_info)
            ->groupBy('mr_order_entry_order_id', true)
            ->map(function ($q) use ($file_info) {
                $p = $q->first();
                $p->file_no = isset($file_info[$p->file_no_id]) ? $file_info[$p->file_no_id] : '';
                return $p;
            });*/
        $salesContract = DB::table('cm_sales_contract')
            ->select('id', 'lc_contract_no')
            ->pluck('lc_contract_no', 'id');

        /*$import_child_info = DB::table("mbmcomm.import_child_pi as i")
            ->leftJoin(
                "cm_pi_details as pid",
                "i.cm_pi_details_id",
                "pid.id"
            )
            ->leftJoin("cm_pi_master as pi", "pid.pi_id", "pi.id")
            ->get()->groupBy('id', true);*/
        $import_child_info = DB::table("mbmcomm.import_child as i")
            ->select('cm_pi_master_id')->get()->keyBy('cm_pi_master_id');
        $supplier = supplier_by_id();
        $buyer = buyer_by_id();
        $shipmode = ship_mode_by_id();
        // return $data;
        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn("buyer_name", function ($data) use($buyer) {
                return $buyer[$data->mr_buyer_b_id]->b_shortname??'';
            })
            ->editColumn("pi_no", function ($data) {
                $piNo = Str::of($data->pi_no)->limit(20);
                return "<a data-toggle='tooltip' data-placement='top' title='' data-original-title='".$data->pi_no."' href=" .url("merch/proforma_invoice/pi_report/" . $data->id) .">" .$piNo ."</a>";
            })
            ->editColumn("booking_no", function ($data) {
                return "<a href=" .
                    url(
                        "merch/order_po_booking/booking_report/" .
                            $data->booking_no
                    ) .
                    ">" .
                    $data->booking_no .
                    "</a>";
            })
            ->addColumn("ship_mode", function ($data) use ($shipmode) {
                return $shipmode[$data->ship_mode]->shipping_mode_name ?? "";
            })
            ->addColumn("supplier", function ($data) use ($supplier) {
                $sup = $supplier[$data->mr_supplier_sup_id]->sup_name ?? "";
                return Str::of($sup)->limit(20);
            })
            ->addColumn("pi_sent_date", function ($data) {
                if ($data->status == '1') {
                    return $data->sent_date;
                }
                return '';
            })
            ->editColumn("total_pi_value", function ($data) {
                $pi_val = number_format((float)$data->total_pi_value, 2, ".", "");
                if ($data->block_status==1) {
                    $pi_val .='('.number_format((float)$data->block_remaining_value, 2, ".", "").')';
                }
                return $pi_val;
            })
            ->addColumn("sales_contract_no", function ($data) use ($salesContract) {
                /*$order_id = $order_ids[$data->id] ?? "";
                $sales_contract_no = isset($sales_contract[$order_id]->lc_contract_no) ? $sales_contract[$order_id]->lc_contract_no : '';*/
                $sales_contract_no = $salesContract[$data->contract_id]??'';
                return $sales_contract_no;
            })
            ->addColumn("btb_status", function ($data) {
                /*$status = "";
                if ($data->btb_status == 1) {
                    $status = $data->btb_child_pi
                        ? '<span class="label bg-primary">Done</span>'
                        : '<span class="label bg-danger">Pending</span>';
                }
                return $status;*/
                // return $data->btb_status == 1 ? '<span class="label bg-primary">Done</span>': '<span class="label bg-danger">Pending</span>';
                if ($data->btb_status == 1) {
                    return '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="BTB Done"><i class="las la-check-circle text-green f-25"></i></a>';
                } else {
                    return '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="BTB Pending"><i class="las la-exclamation-triangle text-yellow f-25"></i></a>';
                }
            })
            ->addColumn("consignment_status", function ($data) use ($import_child_info) {
                /*$status = '<span class="label bg-danger">Pending</span>';
                if ($data->btb_status == 1) {
                    $consignment = $import_child_info[$data->id] ?? false;
                    $status = $consignment ? '<span class="label bg-primary">Done</span>' : '<span class="label bg-danger">Pending</span>';
                }
                return $status;*/
                $msg = 'Consignment Pending';
                $icon = 'la-exclamation-triangle text-yellow';
                if ($data->btb_status == 1) {
                    $consignment = $import_child_info[$data->id] ?? false;
                    $msg = $consignment ? 'Consignment Done' : 'Consignment Pending';
                    $icon = $consignment ? 'la-check-circle text-green' : 'la-exclamation-triangle text-yellow';
                }
                return '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="' . $msg . '"><i class="las ' . $icon . ' f-25"></i></a>';
            })
            ->addColumn('creator', function($data)use($users){
                return $users[$data->created_by]??'';
            })
            ->addColumn("status", function ($data) {
                if($data->block_status==1){
                    if($data->approval == 0){
                        return '<span class="label bg-info">Pending for Approval</span>';
                    }elseif($data->approval == 2){
                        return '<span class="label bg-danger">Rejected</span>';
                    }
                }
                if ($data->status == '1') {
                    if(in_array($data->tt_foc_type, [1,3])){
                        if($data->tt_approval_status == 0){
                            return '<span class="label bg-warning text-black">Approval Pending</span>';
                        }elseif ($data->tt_approval_status == 2) {
                            return '<span class="label bg-danger">Approval Rejected</span>';
                        }
                    }
                    $btn = '<span class="label bg-success">Sent Commercial</span>';
                    if($data->c_n_b_approval == '0'){
                        $btn .= '<br><span class="label bg-warning text-black">C&B Pending</span>';
                    }
                    return $btn;
                } elseif ($data->status == '2') {
                    if($data->c_n_b_approval == '2'){
                        return '<span class="label bg-danger" data-toggle="tooltip" title="'.$data->c_n_b_comment.'">Back C&B</span>';
                    }else{
                        return '<span class="label bg-danger">Back Commercial</span>';
                    }
                } elseif ($data->status == '3') {
                    $btn = '<span class="label bg-success">Sent Store</span>';
                    if($data->c_n_b_approval == '0'){
                        $btn .= '<br><span class="label bg-warning text-black">C&B Pending</span>';
                    }
                    return $btn;
                } elseif ($data->status == '4') {
                    return '<span class="label bg-danger">Back Store</span>';
                } elseif ($data->status == '5') {
                    return '<span class="label bg-success">Store Received Goods</span>';
                } elseif ($data->status == '6') {
                    if(in_array($data->tt_foc_type, [1,3])){
                        if($data->tt_approval_status == 0){
                            return '<span class="label bg-success">Approval Pending</span>';
                        }elseif ($data->tt_approval_status == 2) {
                            return '<span class="label bg-success">Approval Rejected</span>';
                        }
                    }
                    return '<span class="label bg-success">Sent Commercial</span>';
                } elseif ($data->status == '7') {
                    return '<span class="label bg-danger">Back Commercial</span>';
                } else {
                    return '<span class="label bg-danger">Pending</span>';
                }
            })
            ->addColumn("block_status", function ($data) {
                if($data->tt_foc_type == 1){
                    $data->block_status_name = 'TT PI';
                    return 'TT PI';
                }
                if($data->tt_foc_type == 2){
                    $data->block_status_name = 'TT FOC PI';
                    return 'TT FOC PI';
                }
                if($data->tt_foc_type == 3){
                    $data->block_status_name = 'RTGS PI';
                    return 'RTGS PI';
                }
                if ($data->block_status == 1) {
                    $data->block_status_name = 'Block PI';
                    return 'Block PI';
                } else {
                    if($data->pi_type == 2){
                        $data->block_status_name = 'Chemical PI';
                        return 'Chemical PI';
                    }elseif($data->pi_type == 3){
                        $data->block_status_name = 'Machinery PI';
                        return 'Machinery PI';
                    }elseif($data->pi_type == 4){
                        $data->block_status_name = 'Others PI';
                        return 'Machinery PI';
                    }elseif($data->pi_type == 1){
                        $data->block_status_name = 'Direct PI';
                        return 'Direct PI';
                    }
                    $data->block_status_name = 'Regular PI';
                    return 'Regular PI';
                }
            })
            ->addColumn("action", function ($data) use (
                // $order_ids,
                $salesContract,
                $edit_pi,
                $edit_block_pi,
                $view_pi,
                $send_to_commercial_or_store,
                $new_pi,
                $view_sales_contract,
                $view_booking,
                $order_list,
                $delete_pi,
                $cNbApproval, $superAdmin, $developer

            ) {
                $action_buttons = "<center><div class=\"btn-group \">
						<a type=\"button\"  data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"true\" title=\"Action\">
						<i class=\"las la-cog icon-action action-icon-group\"></i>
						</a>
						<div class=\"dropdown-menu \">";
                if ($edit_pi) {
                    $action_buttons .=
                        "<a class=\"dropdown-item btn btn-xs btn-secondary edit-files\" data-toggle=\"tooltip\" title=\"Edit Files\" data-id=" .
                        $data->id .
                        " data-pi-no=" .
                        $data->pi_no .
                        ">
							<center><i class=\"ace-icon fa fa-upload icon-color-edit\"></i></center>

							</a>";
                }
                if ($edit_block_pi && $data->block_status == 1 && ($data->approval == 2 || $data->status == 2)) {
                    $action_buttons .=
                        "<a href=\"/merch/block_pi/" . $data->id . "/edit\" class=\"dropdown-item btn btn-xs btn-secondary\" data-toggle=\"tooltip\" title=\"Edit Block PI\" data-id=" .
                        $data->id .
                        " data-pi-no=" .
                        $data->pi_no .
                        ">
                            <center><i class=\"ace-icon fa fa-edit icon-color-edit\"></i></center>

                            </a>";

                }
                if ($view_pi) {
                    $action_buttons .= "<a href=" .
                        url("merch/proforma_invoice/pi_report/" . $data->id) .
                        "?view_type=merchandising" .
                        " class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"View\">
							<center><i class=\"ace-icon fa fa-eye icon-color-bom\"></i></center>

							</a>";
                }
                if (isset($data->lc_amend_path)) {
                    $action_buttons .= "<a href=" .
                        url("merch/proforma_invoice/lc_amend_file/" . $data->id) . " class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Lc Amend File\">
                            <center><i class=\"ace-icon fa fa-download icon-color-edit\"></i></center>

                            </a>";
                }
                // $order_id = $order_ids[$data->id] ?? [];
                $sc_id = $salesContract[$data->contract_id]??'';
                /*if ($order_id) {
                    $sc_id = isset($sales_contract[$order_id]->lc_contract_no) ? $sales_contract[$order_id]->lc_contract_no : '';
                }*/
                $sentFlag = 0;
                if (($sc_id != "" || $data->pi_type != 0) && $send_to_commercial_or_store) {
                    // if ($data->status != '1' && $data->status != '3' && $data->status != '6') {
                    if ($data->status != '1' && $data->status != '6') {
                        if($data->block_status == 1){
                            if($data->approval != 1){
                                $sentFlag = 1;
                            }
                        }
                        if($sentFlag == 0){
                            $action_buttons .= "<a onClick='sendToCommercialOrStore($data->id, $data->status, $data->block_status)' class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Send to Commercial or Store\">
                                <center><i class=\"ace-icon fa fa-share-square-o text-success\"></i></center>
                            </a></div></div></center>";
                        }
                    }
                }
                if(in_array($data->status, [1,3]) && $data->c_n_b_approval == '0' && $cNbApproval){
                    $action_buttons .= "<a onClick='cNnStage($data->id, $data->status, $data->block_status)' class=\"dropdown-item btn btn-xs btn-secondary\" data-toggle=\"tooltip\" title=\"C&B Approval Pending\">
                                <center><i class=\"ace-icon fa fa-share-square-o text-success\"></i></center>
                            </a></div></div></center>";
                }

                return $action_buttons;
            })
            ->addColumn("hidden_action", function ($data) use (
                // $order_ids,
                $salesContract,
                $edit_pi,
                $view_pi,
                $send_to_commercial_or_store,
                $new_pi,
                $view_sales_contract,
                $view_booking,
                $order_list,
                $delete_pi,
                $userId,
                $superAdmin,
                $cNbApproval
            ) {
                $return = '';
                // $order_id = $order_ids[$data->id] ?? [];
                $sc_id = $salesContract[$data->contract_id]??'';
                /*if ($order_id) {
                    $sc_id = isset($sales_contract[$order_id]->lc_contract_no) ? $sales_contract[$order_id]->lc_contract_no : '';
                }*/
                if ($new_pi) {
                    $return =
                        '<a href="' .
                        url("merch/pi/create") .
                        '" class="dropdown-item btn btn-md iq-header popover-text" ><i class="fa fa-plus icon-action"></i> New PI</a>';
                }
                if ($view_pi) {
                    $return .=
                        '<a href="' .
                        url("merch/proforma_invoice/pi_report/$data->id") .
                        '" class="dropdown-item btn btn-md iq-header popover-text" ><i class="fa fa-eye icon-action"></i> View PI</a>';
                }
                $piEClass = "disabled-color";
                $piEDisble = "disabled";
                if (!in_array($data->status, [1,3]) || ($data->status == 3 && $data->create_status == 2)) {
                    $piEditFlag = 0;
                    if($data->block_status == 1){
                        if($data->approval != 2 || $data->status == 2){
                            $piEditFlag = 1;
                        }
                    }
                    /*if($data->tt_foc_type == 1 && $data->tt_approval_status != 2)
                    {
                        $piEditFlag = 1;
                    }*/
                    if($piEditFlag == 0){
                        $piEClass = "";
                        $piEDisble = "";
                    }

                }
                if ($edit_pi && $data->booking_master_id != 0) {
                    $urlPi = url("merch/pi-edit/$data->id");
                    if($data->block_status == 1){
                        $urlPi = url("merch/block_pi/$data->id/edit");
                    }
                    $return .=
                        '<a href="' . $urlPi .
                        '" class="dropdown-item btn btn-md iq-header popover-text ' .
                        $piEClass .
                        '"' .
                        $piEDisble .
                        '><i class="fa fa-edit icon-action"></i> PI Edit</a>';
                }
                if ($data->status == 1) {
                    $urlPi = url("merch/pi-revise/$data->id");

                    $return .= '<a href="' . $urlPi .'" class="dropdown-item btn btn-md iq-header popover-text"><i class="fa fa-copy icon-action"></i> PI REVISE</a>';
                }
                if (
                    !empty($sc_id) && $view_sales_contract
                ) {
                    $return .=
                        '<a href="' .
                        url("merch/sales_contract/sales_contract_view/$sc_id") .
                        '" class="dropdown-item btn btn-md iq-header popover-text" ><i class="fa fa-eye icon-action"></i> View Sales Contract</a>';
                }
                if ($view_booking && $data->booking_master_id != 0) {
                    $return .=
                        '<a href="' .
                        url(
                            "merch/order_po_booking/booking_report/$data->booking_no"
                        ) .
                        '" class="dropdown-item btn btn-md iq-header popover-text"><i class="ace-icon fa fa-eye icon-color-edit bigger-120"></i>  View Booking</a>';
                }
                if ($order_list && $data->booking_master_id != 0) {
                    $return .=
                        '<a onClick="showOrderList(' .
                        $data->id .
                        ')" class="dropdown-item btn btn-md popover-text"><i class="ace-icon fa fa-list icon-color-edit bigger-120"></i>  Order List</a>';
                }
                if (($delete_pi || $superAdmin || ($userId == $data->created_by)) && $data->tt_foc_type != 1 && ($data->status != 1 && $data->btb_status != 1 && $data->status != 3)) {
                    $return .= '<a class="dropdown-item btn btn-md popover-text" data-toggle="tooltip" id="delete_pi_' . $data->id . '" title="Delete PI" data-pi="' . $data->pi_no . '" onClick="rollBackPI(' . $data->id . ')" style="border-top:1px solid #ccc"><i class="fa fa-trash-o icon-action"></i> PI Delete</a>';
                } else {
                    $return .= '<a class="dropdown-item btn btn-md popover-text disabled-color" data-toggle="tooltip" id="delete_pi_' . $data->id . '" title="Delete PI" data-pi="' . $data->pi_no . '" disabled style="border-top:1px solid #ccc"><i class="fa fa-trash-o icon-action"></i> PI Delete</a>';
                }

                if(in_array($data->status, [1,3]) && $data->c_n_b_approval == '0' && $cNbApproval){
                    $return .= '<a class="dropdown-item btn btn-md popover-text" data-toggle="tooltip" id="delete_pi_' . $data->id . '" title="C&B Approval Pending" data-pi="' . $data->pi_no . '" onClick="cNnStage(' . $data->id . ','.$data->status . ','.$data->block_status.')" style="border-top:1px solid #ccc"><i class="fa fa-share-square-o icon-action"></i> C&B Process</a>';
                }
                $sentFlag = 0;
                if (($sc_id != "" || $data->pi_type != 0) && $send_to_commercial_or_store) {
                    if ($data->status != '1' && $data->status != '6') {
                        if($data->block_status == 1){
                            if($data->approval != 1){
                                $sentFlag = 1;
                            }
                        }
                        if($sentFlag == 0){
                            $return .= '<a class="dropdown-item btn btn-md popover-text add-new" data-toggle="tooltip" title="Send to Commercial or Store" data-pi="' . $data->pi_no . '" onClick="sendToCommercialOrStore(' . $data->id . ','.$data->status . ','.$data->block_status.')" style="border-top:1px solid #ccc"><i class="fa fa-share-square-o icon-action"></i> Commercial or Store</a>';
                        }
                    }
                }

                return $return;
            })
            ->rawColumns(['buyer_name', 'pi_no', 'booking_no', 'action', 'supplier', 'btb_status', 'consignment_status', 'status', 'hidden_action', 'block_status', 'creator'])
            ->make(true);
        } catch (\Exception $e) {
            return $e;
        }
    }

    public function transfer_to_commercial_or_store($id, $send)
    {
        $data["type"] = "error";
        DB::beginTransaction();
        try {
            $pi_master = CmPiMaster::findOrFail($id);

            if($send == '1'){
                if($pi_master->status=='5'||$pi_master->status=='7'){
                    $send = '6';
                }
            }
            if($pi_master->status == 2) {
                $getPiDetails = DB::table('cm_pi_details')
                    ->where('pi_id', $pi_master->id)
                    ->pluck('mr_order_bom_costing_booking_id')
                    ->unique()
                    ->toArray();

                if (!empty($getPiDetails)) {
                    // Get BOM with garments_qty
                    $boms = DB::table('mr_order_bom_costing_booking')
                        ->whereIn('id', $getPiDetails)
                        ->pluck('garments_qty', 'id');

                    // Get total garments_qty from cm_pi_details grouped by booking_id
                    $piGarments = DB::table('cm_pi_details')
                        ->select('mr_order_bom_costing_booking_id', DB::raw('SUM(garments_qty) as total_garments_qty'))
                        ->whereIn('mr_order_bom_costing_booking_id', $getPiDetails)
                        ->groupBy('mr_order_bom_costing_booking_id')
                        ->pluck('total_garments_qty', 'mr_order_bom_costing_booking_id');

                    $updateData = [];

                    foreach ($boms as $id => $garments_qty) {
                        $totalQty = $piGarments[$id] ?? 0;
                        $status = ($garments_qty > $totalQty) ? 2 : 1;
                        $updateData[] = ['id' => $id, 'booking_status' => $status];
                    }

                    // Batch update (not native in Laravel Query Builder, use case/when workaround)
                    if (!empty($updateData)) {
                        $ids = array_column($updateData, 'id');
                        $cases = '';
                        foreach ($updateData as $row) {
                            $cases .= "WHEN {$row['id']} THEN {$row['booking_status']} ";
                        }

                        $idsStr = implode(',', $ids);
                        $query = "UPDATE mr_order_bom_costing_booking 
                                  SET booking_status = CASE id 
                                      {$cases}
                                  END 
                                  WHERE id IN ({$idsStr})";

                        DB::statement($query);
                    }
                }
            }
            $audit_status = $pi_master->audit_status == 2 ? 0 : $pi_master->audit_status;
            $history = $pi_master->audit_history ? json_decode($pi_master->audit_history) : [];
            if($pi_master->status == 2 && in_array($send, [1,6]) && $audit_status != 0)
            {
                $pi_activity_log = DB::table('activity_log')->where('subject_id',$id)->where('subject_type',CmPiMaster::class)->where('properties','LIKE',"%total_pi_value%")->orderByDesc('id')->first();
                if($pi_activity_log)
                {
                    $pi_data = json_decode($pi_activity_log->properties,true);
                    $new_value = isset($pi_data['attributes']['total_pi_value']) ? number_format($pi_data['attributes']['total_pi_value'],2,'.','') : 0;
                    $old_value = isset($pi_data['old']['total_pi_value']) ? number_format($pi_data['old']['total_pi_value'],2,'.','') : 0;
                    if($new_value > 0 && $old_value > 0  && ($new_value != $old_value))
                    {
                        $history[] = [
                            'name' => auth()->user()->name,
                            'status' => 0,
                            'remarks' =>  'Send to audit to re-check because the PI value modified.',
                            'date' => date('d-M-Y h:i:s A')
                        ];
                        $audit_status = 0;
                    }
                }
            }

            $check_100_days = DB::table('cm_pi_details as cpd')
                ->join('cm_pi_master as cpm', 'cpm.id', 'cpd.pi_id')
                ->join('mr_order_entry as moe', 'moe.order_id', 'cpd.order_id')
                ->select(
                    'moe.order_id',
                    'moe.order_delivery_date',
                    'cpm.pi_date',
                    'cpm.sent_date',
                    DB::raw('DATEDIFF(moe.order_delivery_date, cpm.sent_date) as days_diff')
                )
                ->where('cpd.pi_id', $pi_master->id)
                ->whereRaw('DATEDIFF(moe.order_delivery_date, cpm.sent_date) >= 100')
                ->get();
            // dd(count($check_100_days));

            $pi_master->update([
                "status" => $send,
                "management_approval_status" => count($check_100_days) > 0 ? 0 : NULL,
                "audit_status" => 0,
                "c_n_b_approval" => 1,
                "sent_by" => auth()->user()->id,
                "sent_date" => date("Y-m-d"),
                'audit_history' => count($history) > 0 ? json_encode($history) : null
            ]);
            DB::commit();
            // dd($send);
            if ($pi_master->status == $send && !auth()->user()->hasRole('Data Entry')) {
                $data["btn_link"] = url("commercial/import/pi/view/" . $id . "?view_type=commercial_view");
                if ($send == "3") {
                    $data["btn_link"] = url("store_inventory/pi/view/" . $id . "?view_type=store_view");
                }
                $data["subject"] = "New Proforma Invoice No. $pi_master->pi_no";
                $data['body'] = 'This is to inform you that a new Proforma Invoice No. <b>"' . $pi_master->pi_no . '"</b> has been sent by <b>' . auth()->user()->name . '</b>.';
                $users = User::permission("PI Created Notification")->get();
                if ($send == "3") {
                    $users = User::permission("PI Receive Notification")->get();
                }
                // $users = User::permission("PI C&B Notification")->get();
                if (!$users->isEmpty()) {
                    foreach ($users as $user) {
                        $user->notify(
                            (new NotifyWithEmail($data))->delay(
                                now()->addSeconds(2)
                            )
                        );
                    }
                }
                $data["type"] = "success";
                $data["message"] = "PI No. $pi_master->pi_no Successfully sent to commercial";
                if ($send == "3") {
                    $data["message"] = "PI No. $pi_master->pi_no Successfully sent to Store";
                }
            } else {
                $data["message"] = "Failed To Transfer PI. Try Again!";
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $data["message"] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function show_order_list($id)
    {
        $data["type"] = "error";
        try {
            $getBuyer = buyer_by_id();
            $getUnit = unit_by_id();
            $getSeason = season_by_id();
            $getBrand = brand_by_id();
            // return $getUnit;

            $orders = collect(
                DB::table("cm_pi_details as pid")
                    ->leftJoin(
                        "mr_order_entry AS o",
                        "pid.order_id",
                        "o.order_id"
                    )
                    ->leftJoin(
                        "mr_style AS stl",
                        "o.mr_style_stl_id",
                        "stl.stl_id"
                    )
                    ->leftJoin(
                        "mr_order_bom_other_costing AS ob",
                        "o.order_id",
                        "ob.mr_order_entry_order_id"
                    )
                    ->select(
                        "o.order_id",
                        "pid.pi_id",
                        "o.order_code",
                        "o.order_qty",
                        "o.mr_buyer_b_id",
                        "o.unit_id",
                        "stl.stl_year",
                        "stl.mr_season_se_id",
                        "stl.mr_brand_br_id",
                        "stl.stl_no",
                        "o.order_ref_no",
                        "o.order_qty",
                        "o.order_delivery_date",
                        "ob.agent_fob"
                    )
                    ->where("pid.pi_id", $id)
                    ->orderBy("pid.id", "asc")
                    ->get()
            )->map(function ($q) use (
                $getBuyer,
                $getUnit,
                $getSeason,
                $getBrand
            ) {
                $q->buyer_name = $getBuyer[$q->mr_buyer_b_id]->b_name ?? "";
                $q->brand = $getBrand[$q->mr_brand_br_id]->br_name ?? "";
                $q->unit_name = $getUnit[$q->unit_id]["hr_unit_name"] ?? "";
                $q->season_name =
                    $getSeason[$q->mr_season_se_id]->se_name ??
                    "" . "-" . $q->stl_year;
                $q->delivery_date = custom_date_format($q->order_delivery_date);
                return $q;
            });
            $data["orders"] = $orders;
            $data["pi_no"] = DB::table("cm_pi_master")
                ->where("id", $id)
                ->value("pi_no");
            $data["type"] = "success";
        } catch (\Throwable $th) {
            $data["message"] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function show_order_po_list($id)
    {
        $data["type"] = "error";
        try {
            $order_ids = DB::table("cm_pi_details")
                ->where("pi_id", $id)
                ->pluck("order_id");
            // $orderPoQty = PurchaseOrder::orderWisePoQty();
            $purchase_orders = DB::table("mr_purchase_order as a")
                ->select(
                    "e.hr_unit_short_name as unit",
                    "b.order_code as order_no",
                    "d.b_name as buyer",
                    "b.mr_buyer_b_id as b_id",
                    "c.stl_no as buyer_style",
                    "a.po_no",
                    "cnt.cnt_name as country",
                    "a.po_qty",
                    "mc.clr_name as color_name",
                    "f.br_name as brand",
                    "a.po_qty as color_qty",
                    "a.po_ex_fty as final_inspection_date",
                    DB::raw("DATE_ADD(a.po_ex_fty, INTERVAL 1 DAY) as tod"),
                    // 'b.order_delivery_date as final_inspection_date',
                    // DB::raw('DATE_ADD(b.order_delivery_date, INTERVAL 1 DAY) as tod'),
                    "a.po_ex_fty",
                    "g.cm",
                    "g.buyer_fob as fob",
                    "c.stl_smv as smv",
                    "wsh.unit_price as wsh",
                    "c.stl_id",
                    DB::raw("IFNULL(wsh.unit_price,'N/A') as wash"),
                    // DB::raw('null as wsh'),
                    \DB::raw('(CASE
                WHEN b.order_month = "1" THEN "Jan"
                WHEN b.order_month = "2" THEN "Feb"
                WHEN b.order_month = "3" THEN "Mar"
                WHEN b.order_month = "4" THEN "Apr"
                WHEN b.order_month = "5" THEN "May"
                WHEN b.order_month = "6" THEN "Jun"
                WHEN b.order_month = "7" THEN "Jul"
                WHEN b.order_month = "8" THEN "Aug"
                WHEN b.order_month = "9" THEN "Sep"
                WHEN b.order_month = "10" THEN "Oct"
                WHEN b.order_month = "11" THEN "Nov"
                WHEN b.order_month = "12" THEN "Dec"
                ELSE 0
                END) AS month'),
                    DB::raw("substring(b.order_year,3,2) as year")
                )
                ->join(
                    "mr_order_entry as b",
                    "a.mr_order_entry_order_id",
                    "=",
                    "b.order_id"
                )
                ->leftJoin(
                    "mr_country as cnt",
                    "a.po_delivery_country",
                    "=",
                    "cnt.cnt_id"
                )
                ->leftJoin(
                    "mr_material_color as mc",
                    "a.clr_id",
                    "=",
                    "mc.clr_id"
                )
                ->leftJoin(
                    "mr_style as c",
                    "b.mr_style_stl_id",
                    "=",
                    "c.stl_id"
                )
                ->leftJoin(
                    "mr_stl_bom_other_costing as g",
                    "c.stl_id",
                    "=",
                    "g.mr_style_stl_id"
                )
                ->leftJoin("mr_buyer as d", "b.mr_buyer_b_id", "=", "d.b_id")
                ->leftJoin("mr_brand as f", "b.mr_brand_br_id", "=", "f.br_id")
                ->leftJoin("hr_unit as e", "b.unit_id", "=", "e.hr_unit_id")
                ->leftJoin("mr_order_operation_n_cost as wsh", function (
                    $join
                ) {
                    $join
                        ->on("b.order_id", "=", "wsh.mr_order_entry_order_id")
                        ->where("wsh.mr_operation_opr_id", 9)
                        ->where("wsh.opr_type", 2);
                })
                ->whereIn("a.mr_order_entry_order_id", $order_ids)
                ->get();
            $data["purchase_orders"] = $purchase_orders;
            $data["type"] = "success";
        } catch (\Throwable $th) {
            $data["message"] = $th->getMessage();
        }

        return response()->json($data);
    }

    public function showForm()
    {
        try {
            $buyer_permissions = auth()->user()->buyer_permissions;

            $buyerOrderList = DB::table("mr_order_entry as a")
                ->select(["bu.b_name", "bu.b_id"])
                ->whereIn("a.mr_buyer_b_id", explode(",", $buyer_permissions))
                ->leftJoin("mr_buyer as bu", "bu.b_id", "a.mr_buyer_b_id")
                ->groupBy("bu.b_id")
                ->pluck("bu.b_name", "bu.b_id")
                ->toArray();

            //$poBookingList = PoBooking::pluck('booking_ref_no','id')->toArray();
            $orderBomCostingBookingList = OrderBomCostingBooking::select([
                "mr_supplier_sup_id",
            ])
                ->get()
                ->unique("mr_supplier_sup_id");
            //dd($orderBomCostingBookingList);

            $supplierList = [];
            // foreach($orderBomCostingBookingList as $single) {
            // 	if($single->supplier != null) {
            // 		$supplierList[$single->mr_supplier_sup_id] = $single->supplier->sup_name;
            // 	}
            // }
            $unitList = Unit::whereIn(
                "hr_unit_id",
                auth()
                    ->user()
                    ->unit_permissions()
            )->pluck("hr_unit_name", "hr_unit_id");
            $suppliers = supplier_by_id();
            return view(
                "merch.proforma_invoice.pi_booking",
                compact(
                    "supplierList",
                    "unitList",
                    "buyerOrderList",
                    "suppliers"
                )
            );
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function getBookingList(Request $request)
    {
        try {
            return $this->getBookingListGlobal(
                $request->unit_id,
                $request->buyer_id,
                $request->sup_id,
                [],
                ""
            );
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function getBookingListGlobal(
        $unitId,
        $buyerId,
        $supId,
        $checkedBooking,
        $pi_id
    ) {
        //dd($checkedBooking);
        if (
            auth()
            ->user()
            ->hasRole("merchandiser")
        ) {
            $lead_associateId[] = auth()->user()->associate_id;
            $team_members = DB::table("hr_as_basic_info as b")
                ->where("associate_id", auth()->user()->associate_id)
                ->leftJoin(
                    "mr_excecutive_team",
                    "b.as_id",
                    "mr_excecutive_team.team_lead_id"
                )
                ->leftJoin(
                    "mr_excecutive_team_members",
                    "mr_excecutive_team.id",
                    "mr_excecutive_team_members.mr_excecutive_team_id"
                )
                ->pluck("member_id");
            $team_members_associateId = DB::table("hr_as_basic_info as b")
                ->whereIn("as_id", $team_members)
                ->pluck("associate_id");
            $team = array_merge(
                $team_members_associateId->toArray(),
                $lead_associateId
            );
            //dd($team);exit;
        } elseif (
            auth()
            ->user()
            ->hasRole("merchandising_executive")
        ) {
            $executive_associateId[] = auth()->user()->associate_id;
            $team = $executive_associateId;
        } else {
            $team = [];
        }

        $bookingList = DB::table("mr_po_booking as pob")
            ->select([
                "pob.*",
                "u.hr_unit_name",
                "bu.b_name",
                "su.sup_name",
                DB::raw("SUM(ob.booking_qty) as booking"),
            ])
            ->where(function ($query) use ($supId) {
                if ($supId != null) {
                    $query->where("pob.mr_supplier_sup_id", $supId);
                }
            })
            ->where(function ($query) use ($team) {
                if (!empty($team)) {
                    $query->whereIn("pob.created_by", $team);
                }
            })
            ->where("pob.unit_id", $unitId)
            ->where("pob.mr_buyer_b_id", $buyerId)
            ->leftJoin(
                "mr_supplier as su",
                "su.sup_id",
                "pob.mr_supplier_sup_id"
            )
            ->leftJoin("hr_unit as u", "u.hr_unit_id", "pob.unit_id")
            ->leftJoin("mr_buyer as bu", "bu.b_id", "pob.mr_buyer_b_id")
            ->leftJoin(
                "mr_po_booking_detail as ob",
                "ob.mr_po_booking_id",
                "pob.id"
            )
            ->groupBy("pob.id")
            ->get();
        return view(
            "merch.proforma_invoice.ajax_get_booking",
            compact("bookingList", "supId", "checkedBooking", "pi_id")
        )->render();
    }

    public function getBomBookingItemForEdit($booking_id, $masterId, $view)
    {
        try {
            $checkForwarding = PiForwardDetails::where(
                "cm_pi_master_id",
                $masterId
            )->first();
            $readOnly = "";
            if ($checkForwarding) {
                $readOnly = 'readonly="readonly"';
            }
            //$booking_id= $request->booking_id;
            $BookingInfo = PoBooking::where("id", $booking_id)->first();
            // dd($BookingInfo);
            $booking = DB::table("mr_order_booking As mob")
                ->select(
                    "mc.clr_name",
                    "mob.booking_qty",
                    "mob.size",
                    "sz.mr_product_pallete_name",
                    "mob.id",
                    "c.mcat_name",
                    "c.mcat_id",
                    "i.item_name",
                    "i.item_code",
                    "i.id as item_id",
                    "i.dependent_on",
                    "s.sup_name",
                    "a.art_name",
                    "com.comp_name",
                    "con.construction_name",
                    "b.item_description",
                    "b.uom",
                    "b.consumption",
                    "b.extra_percent",
                    "b.precost_unit_price",
                    "cpb.currency",
                    "cpb.pi_qty",
                    "cpb.shipped_date",
                    "cpb.mr_po_booking_id",
                    "mob.mr_order_bom_costing_booking_id",
                    "mob.mr_cat_item_id",
                    "b.order_id",
                    "o.order_code",
                    "up.id as up_id",
                    "up.unit_price"
                )
                ->leftJoin(
                    "mr_order_bom_costing_booking AS b",
                    "b.id",
                    "mob.mr_order_bom_costing_booking_id"
                )
                ->leftJoin("mr_material_category AS c", function ($join) {
                    $join->on(
                        "c.mcat_id",
                        "=",
                        "b.mr_material_category_mcat_id"
                    );
                })
                ->leftJoin("mr_cat_item AS i", function ($join) {
                    $join->on(
                        "i.mcat_id",
                        "=",
                        "b.mr_material_category_mcat_id"
                    );
                    $join->on("i.id", "=", "b.mr_cat_item_id");
                })
                ->leftJoin(
                    "mr_material_color AS mc",
                    "mc.clr_id",
                    "mob.mr_material_color_id"
                )
                ->leftJoin(
                    "mr_supplier AS s",
                    "s.sup_id",
                    "b.mr_supplier_sup_id"
                )
                ->leftJoin("mr_article AS a", "a.id", "b.mr_article_id")
                ->leftJoin(
                    "mr_composition AS com",
                    "com.id",
                    "b.mr_composition_id"
                )
                ->leftJoin(
                    "mr_construction AS con",
                    "con.id",
                    "b.mr_construction_id"
                )
                ->leftJoin("mr_product_size AS sz", "sz.id", "mob.size")
                ->Join("cm_pi_bom as cpb", "mob.id", "cpb.mr_order_booking_id")
                ->leftJoin("mr_order_entry AS o", "o.order_id", "b.order_id")
                ->leftJoin("mr_pi_item_unit_price AS up", function ($join) {
                    $join->on(
                        "up.mr_po_booking_id",
                        "=",
                        "cpb.mr_po_booking_id"
                    );
                    $join->on("up.mr_cat_item_id", "=", "b.mr_cat_item_id");
                    $join->on("up.cm_pi_master_id", "=", "cpb.cm_pi_master_id");
                })
                ->where("cpb.mr_po_booking_id", $booking_id)
                ->where("cpb.cm_pi_master_id", $masterId)
                ->orderBy("mob.id")
                ->get();
            $bookColl = collect($booking)->groupBy(
                "mr_order_bom_costing_booking_id",
                true
            );
            $bookCo = collect($bookColl)->groupBy("mr_cat_item_id", true);

            //$item_price = MrPiItemUnitPrice::where('cm_pi_master_id',$masterId)
            /*->where('mr_po_booking_id', $booking_id)
             ->pluck('')*/

            //dd($bookCo);
            if ($view == "edit") {
                return view(
                    "merch.proforma_invoice.get_items_edit",
                    compact("bookCo", "BookingInfo", "readOnly")
                )->render();
            } elseif ($view == "view") {
                return view(
                    "merch.proforma_invoice.get_items_view",
                    compact("bookCo", "BookingInfo")
                )->render();
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function store(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            "pi_no" => "required",
            "pi_date" => "required",
            "pi_category" => "required",
            "ship_mode" => "required",
            "pi_status" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                toastr()->error($message);
            }
            return back()->withInput();
        } else {
            try {
                $piMaster = new CmPiMaster();
                $piMaster->mr_supplier_sup_id = $request->mr_supplier_sup_id;
                $piMaster->mr_buyer_b_id = $request->mr_buyer_b_id;
                $piMaster->unit_id = $request->unit_id;
                $piMaster->pi_no = $request->pi_no;
                $piMaster->pi_date = $request->pi_date;
                $piMaster->pi_category = $request->pi_category;
                $piMaster->pi_last_date = $request->pi_last_date;
                $piMaster->ship_mode = $request->ship_mode;
                $piMaster->pi_status = $request->pi_status;
                $piMaster->total_pi_qty = $request->total_pi_qty;
                $piMaster->total_pi_value = $request->total_pi_value;
                $piMaster->created_by = auth()->user()->id;
                $piMaster->save();

                if ($piMaster->save()) {
                    if (isset($request->upload_pi)) {
                        if ($request->hasfile("upload_pi")) {
                            foreach ($request->file("upload_pi") as $file) {
                                $fileFullName =
                                    uniqid() .
                                    "-" .
                                    $piMaster->pi_no;
                                $directory =
                                    "assets/files/pi/" .
                                    date("Y") .
                                    "/" .
                                    date("m") .
                                    "/" .
                                    date("d") .
                                    "/";
                                if (!is_dir($directory)) {
                                    //Create our directory.
                                    mkdir($directory, 755, true);
                                }
                                $file->move(
                                    public_path($directory),
                                    $fileFullName
                                );
                                $dataName[] = $directory . $fileFullName;
                            }
                        }

                        for ($i = 0; $i < count($dataName); $i++) {
                            DB::table("mr_file")->insert([
                                "subject_id" => $piMaster->id,
                                "subject_type" => "PI",
                                "file" => $dataName[$i],
                            ]);
                        }
                    }
                }

                if ($piMaster->id) {
                    if (!empty($request->data) && is_array($request->data)) {
                        for ($i = 0; $i < sizeof($request->data); $i++) {
                            // foreach ($input['data'] as  $value) {
                            $pidata = json_decode($request->data[$i]);

                            //  dd($pidata);
                            DB::table("cm_pi_details")->insert([
                                "pi_id" => $piMaster->id,
                                "booking_id" => $pidata->mr_booking_id,
                                // 'unit_id'=>$pidata->unit_id,
                                // 'mr_buyer_b_id'=>$pidata->mr_buyer_b_id,
                                "order_id" => $pidata->order_id,
                                "mr_supplier_sup_id" =>
                                $pidata->mr_supplier_sup_id,
                                "mr_order_bom_costing_booking_id" =>
                                $pidata->mr_order_bom_costing_booking_id,
                                "mr_cat_item_mcat_id" =>
                                $pidata->mr_cat_item_mcat_id,
                                "mr_cat_item_id" => $pidata->mr_cat_item_id,
                                "clr_id" => $pidata->clr_id,
                                "art_id" => $pidata->art_id,
                                "size" => $pidata->size,
                                "consumption" => $pidata->consumption,
                                "uom" => $pidata->uom,
                                "req_qty" => $pidata->req_qty,
                                "booking_qty" => $pidata->booking_qty,
                                // 'booking_unit_price'=>$pidata->booking_unit_price,
                                // 'booking_value'=>$pidata->booking_value,
                                "currency" => $pidata->currency,
                                "delivery_date" => $pidata->delivery_date,
                                "pi_qty" => $request->piQty[$i],
                                "pi_unit_price" => $request->piUnitPrice[$i],
                                "pi_value" => $request->pi_value[$i],
                            ]);
                            // }

                            // if ($request->piUnitPrice[$i] != null) {
                            // 	$bookingTerms->term_title =$request->terms_title[$i];
                            // }
                            // if($request->pi_value[$i] != null){
                            // 	$bookingTerms->term_details =$request->terms_details[$i];
                            // }
                        }
                    }
                }

                toastr()->success("Successfully Saved");

                return redirect("merch/proforma_invoice/");
            } catch (\Exception $e) {
                return back()
                    ->withInput()
                    ->with("error", $e->getMessage());

                // return  $e->getMessage();
            }
        }
    }

    public function edit($pi_id)
    {
        try {
            $piMaster = CmPiMaster::find($pi_id);

            if ($piMaster != null) {
                $piDetails = DB::table("cm_pi_details as a")
                    ->select([
                        "a.*",
                        "b.mcat_name",
                        "c.item_name",
                        "d.art_name",
                        "e.sup_name",
                        "f.clr_name",
                    ])
                    ->leftJoin(
                        "mr_material_category as b",
                        "a.mr_cat_item_mcat_id",
                        "b.mcat_id"
                    )
                    ->leftJoin("mr_cat_item as c", "a.mr_cat_item_id", "c.id")
                    ->leftJoin("mr_article as d", "a.art_id", "d.id")
                    ->leftJoin(
                        "mr_supplier as e",
                        "a.mr_supplier_sup_id",
                        "e.sup_id"
                    )
                    ->leftJoin("mr_material_color as f", "a.clr_id", "f.clr_id")
                    ->where("pi_id", $pi_id)
                    ->get();
                //  dd($piDetails);
                $unitList = unit_by_id()->pluck("hr_unit_name", "hr_unit_id");
                $buyerList = buyer_by_id()->pluck("b_name", "b_id");
                $supplierList = Supplier::where(
                    "sup_id",
                    $piMaster->mr_supplier_sup_id
                )->where('status', 1)->pluck("sup_name", "sup_id");

                $valeus["subject_id"] = $pi_id;
                $valeus["subject_type"] = "PI";
                $fileName = MrFile::files($valeus);

                return view(
                    "merch.proforma_invoice.pi_booking_edit",
                    compact(
                        "pi_id",
                        "supplierList",
                        "unitList",
                        "buyerList",
                        "piMaster",
                        "piDetails",
                        "fileName"
                    )
                );
            } else {
                return back()->with("error", "PI Not Found");
            }
        } catch (\Exception $e) {
            return back();
        }
    }

    public function delete($pi_id)
    {
        try {
            CmPiMaster::where("id", $pi_id)->delete();
            PoBookingPi::where("cm_pi_master_id", $pi_id)->delete();
            CmPiBom::where("cm_pi_master_id", $pi_id)->delete();
            return redirect("merch/proforma_invoice/")->with(
                "success",
                "Proforma Invoice Deleted successfully!!"
            );
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            return back()->with("error", $bug);
        }
    }

    public function view($pi_id)
    {
        // dd($pi_id);
        try {
            // $unitList = unit_by_id()->pluck('hr_unit_name','hr_unit_id');
            $buyerList = buyer_by_id()->pluck("b_name", "b_id");
            //  dd($buyerList);
            $piMaster = CmPiMaster::with("hr_unit")->find($pi_id);
            if ($piMaster->ship_mode) {
                $piMaster->ship_mode = DB::table("mbmcomm.setup_shipping_mode")
                    ->where("id", $piMaster->ship_mode)
                    ->value("shipping_mode_name");
            } else {
                $piMaster->ship_mode = "";
            }

            $extensions = [
                ".pdf",
                ".docx",
                ".csv",
                ".xls",
                ".xlsx",
                ".jpg",
                ".jpeg",
                ".png",
                ".svg",
                ".webp",
            ];
            $pi_files = collect(
                DB::table("mr_file")
                    ->where([
                        "subject_id" => $pi_id,
                        "subject_type" => "PI",
                    ])
                    ->get()
            )->map(function ($q) use ($extensions) {
                foreach ($extensions as $extension) {
                    if (strpos($q->file, $extension) !== false) {
                        $q->extension = $extension;
                        if ($extension == ".pdf") {
                            $q->icon =
                                '<i class="fa fa-file-pdf-o text-danger fa-3x"></i>';
                        } elseif ($extension == ".docx") {
                            $q->icon =
                                '<i class="fa fa-file-word-o text-primary fa-3x"></i>';
                        } elseif (
                            $extension == ".csv" ||
                            $extension == ".xls" ||
                            $extension == ".xlsx"
                        ) {
                            $q->icon =
                                '<i class="fa fa-file-excel-o text-success fa-3x"></i>';
                        } else {
                            $q->icon =
                                '<i class="fa fa-file-image-o fa-3x"></i>';
                        }
                    }
                    $q->file_name = collect(explode("-", $q->file))->last();
                    $q->file_path = url("/") . "/" . $q->file;
                }
                return $q;
            });

            //  dd($pi_files);
            if ($piMaster != null) {
                $piDetails = collect(
                    DB::table("cm_pi_details as a")
                        ->select([
                            "a.*",
                            "b.mcat_name",
                            "c.item_name",
                            "d.art_name",
                            "d.construction",
                            "e.sup_name",
                            "f.clr_name",
                            "h.stl_no",
                            "mrb.booking_type",
                            "uom.measurement_short_name",
                            //'bcb.item_description', 'bcb.mr_article_id', 'bcb.uom', 'bcb.tex_count','uom.measurement_short_name','bcb.garments_qty'
                        ])
                        ->leftJoin(
                            "mr_material_category as b",
                            "a.mr_cat_item_mcat_id",
                            "b.mcat_id"
                        )
                        ->leftJoin(
                            "mr_cat_item as c",
                            "a.mr_cat_item_id",
                            "c.id"
                        )
                        ->leftJoin("mr_article as d", "a.art_id", "d.id")
                        ->leftJoin(
                            "mr_supplier as e",
                            "a.mr_supplier_sup_id",
                            "e.sup_id"
                        )
                        ->leftJoin(
                            "mr_material_color as f",
                            "a.clr_id",
                            "f.clr_id"
                        )
                        ->leftJoin(
                            "mr_order_entry as g",
                            "a.order_id",
                            "g.order_id"
                        )
                        ->leftJoin(
                            "mr_style as h",
                            "g.mr_style_stl_id",
                            "h.stl_id"
                        )
                        ->leftJoin(
                            "mr_booking as mrb",
                            "a.booking_id",
                            "mrb.id"
                        )
                        // ->leftJoin('mr_order_bom_costing_booking as bcb', 'a.mr_order_bom_costing_booking_id','bcb.id')
                        ->leftJoin("uom", "a.uom", "uom.id")
                        ->where("pi_id", $pi_id)
                        ->get()
                )->map(function ($q) {
                    if ($q->booking_type == "order_costing") {
                        $costing = DB::table("mr_order_bom_costing_booking")
                            ->where("id", $q->mr_order_bom_costing_booking_id)
                            ->first();
                    } else {
                        $costing = DB::table("mr_po_bom_costing_booking")
                            ->where("id", $q->mr_order_bom_costing_booking_id)
                            ->first();
                    }
                    $q->item_description = $costing
                        ? $costing->item_description
                        : "";
                    $q->mr_article_id = $costing ? $costing->mr_article_id : "";
                    $q->uom = $costing ? $costing->uom : "";
                    $q->tex_count = $costing ? $costing->tex_count : "";
                    $q->garments_qty = $costing ? $costing->garments_qty : "";
                    return $q;
                });

                $pi_data = new stdClass();
                $pi_data->pi_master = $piMaster;
                $pi_data->pi_files = $pi_files;
                $pi_data->unit_logo =
                    url("/") . $piMaster->hr_unit->hr_unit_logo;
                $pi_data->buyer = $buyerList[$piMaster->mr_buyer_b_id] ?? "";
                $pi_data->supplier = collect($piDetails)->first()->sup_name;
                $pi_data->pi_details = $piDetails;

                $pi_data->fab_total_garments_qty = collect($piDetails)
                    ->where("mcat_name", "Fabric")
                    ->sum("garments_qty");
                $pi_data->sw_total_garments_qty = collect($piDetails)
                    ->where("mcat_name", "Sewing Accessories")
                    ->sum("garments_qty");
                $pi_data->fin_total_garments_qty = collect($piDetails)
                    ->where("mcat_name", "Finishing Accessories")
                    ->sum("garments_qty");

                $pi_data->fab_total_booking_qty = collect($piDetails)
                    ->where("mcat_name", "Fabric")
                    ->sum("booking_qty");
                $pi_data->sw_total_booking_qty = collect($piDetails)
                    ->where("mcat_name", "Sewing Accessories")
                    ->sum("booking_qty");
                $pi_data->fin_total_booking_qty = collect($piDetails)
                    ->where("mcat_name", "Finishing Accessories")
                    ->sum("booking_qty");

                $pi_data->fab_total_pi_qty = collect($piDetails)
                    ->where("mcat_name", "Fabric")
                    ->sum("pi_qty");
                $pi_data->sw_total_pi_qty = collect($piDetails)
                    ->where("mcat_name", "Sewing Accessories")
                    ->sum("pi_qty");
                $pi_data->fin_total_pi_qty = collect($piDetails)
                    ->where("mcat_name", "Finishing Accessories")
                    ->sum("pi_qty");

                $pi_data->fab_total_pi_value = collect($piDetails)
                    ->where("mcat_name", "Fabric")
                    ->sum("pi_value");
                $pi_data->sw_total_pi_value = collect($piDetails)
                    ->where("mcat_name", "Sewing Accessories")
                    ->sum("pi_value");
                $pi_data->fin_total_pi_value = collect($piDetails)
                    ->where("mcat_name", "Finishing Accessories")
                    ->sum("pi_value");

                $pi_data->grand_total_garments_qty =
                    $pi_data->fab_total_garments_qty +
                    $pi_data->sw_total_garments_qty +
                    $pi_data->fin_total_garments_qty;
                $pi_data->grand_total_booking_qty =
                    $pi_data->fab_total_booking_qty +
                    $pi_data->sw_total_booking_qty +
                    $pi_data->fin_total_booking_qty;
                $pi_data->grand_total_pi_qty =
                    $pi_data->fab_total_pi_qty +
                    $pi_data->sw_total_pi_qty +
                    $pi_data->fin_total_pi_qty;
                $pi_data->grand_total_pi_value =
                    $pi_data->fab_total_pi_value +
                    $pi_data->sw_total_pi_value +
                    $pi_data->fin_total_pi_value;

                $pi_data->total_pi_qty = $pi_data->grand_total_pi_qty;
                $pi_data->total_pi_value = $pi_data->grand_total_pi_value;
                $pi_data->get_article = article_by_id();
                // dd($pi_data);
                return view("common.pi_booking_view", compact("pi_data"));
            } else {
                return back()->with("error", "PI Not Found");
            }
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            return back()->with("error", $bug);
        }
    }

    public function update(Request $request)
    {
        //    dd($request->all());
        $validator = Validator::make($request->all(), [
            "pi_id" => "required",
            "pi_no" => "required",
            "pi_date" => "required",
            "pi_category" => "required",
            "ship_mode" => "required",
            "pi_status" => "required",
        ]);
        //If Validation fails back to previous psage
        if ($validator->fails()) {
            return back()
                ->withInput()
                ->with("error", "Please fill the required fields!!");
        }
        try {
            $piMaster = CmPiMaster::find($request->pi_id);
            $piMaster->pi_no = $request->pi_no;
            $piMaster->pi_date = $request->pi_date;
            $piMaster->pi_category = $request->pi_category;
            $piMaster->ship_mode = $request->ship_mode;
            $piMaster->pi_status = $request->pi_status;
            $piMaster->total_pi_qty = $request->total_pi_qty;
            $piMaster->total_pi_value = $request->total_pi_value;
            $piMaster->save();
            //dd( $piMaster->id);
            if ($piMaster->save()) {
                if (isset($request->upload_pi)) {
                    if ($request->hasfile("upload_pi")) {
                        foreach ($request->file("upload_pi") as $file) {
                            $fileFullName =
                                uniqid() . "-" . $piMaster->pi_no;
                            $directory =
                                "assets/files/pi/" .
                                date("Y") .
                                "/" .
                                date("m") .
                                "/" .
                                date("d") .
                                "/";
                            if (!is_dir($directory)) {
                                //Create our directory.
                                mkdir($directory, 755, true);
                            }
                            $file->move(public_path($directory), $fileFullName);
                            $dataName[] = $directory . $fileFullName;
                        }
                    }

                    for ($i = 0; $i < count($dataName); $i++) {
                        DB::table("mr_file")->insert([
                            "subject_id" => $request->pi_id,
                            "subject_type" => "PI",
                            "file" => $dataName[$i],
                        ]);
                    }
                }
            }

            if (!empty($request->id) && is_array($request->id)) {
                for ($i = 0; $i < sizeof($request->id); $i++) {
                    DB::table("cm_pi_details")
                        ->where("id", $request->id[$i])
                        ->update([
                            "pi_qty" => $request->piQty[$i],
                            "pi_unit_price" => $request->piUnitPrice[$i],
                            "pi_value" => $request->pi_value[$i],
                        ]);
                }
            }

            toastr()->success("Proforma Invoice Updated Successfully");
            return redirect()->back();
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with("error", $e->getMessage());
        }
    }

    public function checkPi(Request $request)
    {
        $status = "no";
        try {
            $getPi = CmPiMaster::where("pi_no", $request->pi_no)->first();
            if ($getPi) {
                $status = "yes";
            }
            return $status;
        } catch (\Exception $e) {
            return $status;
        }
    }

    public function logFileWrite($message, $event_id)
    {
        $log_message =
            date("Y-m-d H:i:s") .
            " " .
            Auth()->user()->associate_id .
            " \"" .
            $message .
            "\" " .
            $event_id .
            PHP_EOL;
        $log_message .= file_get_contents("assets/log.txt");
        file_put_contents("assets/log.txt", $log_message);
    }

    public function getBookingItemwise(Request $request)
    {
        // dd($request->all());

        $team = [];

        $unitId = $request->unit_id;
        // $orderId = $request->order_id;
        $buyerId = $request->buyer_id;
        $supId = $request->sup_id;
        $booking_no = $request->booking_no;

        $booked = DB::table("mr_booking as a")
            ->select(
                "a.mr_booking_id",
                "b.unit_id",
                "b.mr_buyer_b_id",
                "a.mr_supplier_sup_id",
                "a.order_id",
                "a.mr_order_bom_costing_booking_id",
                "a.mr_cat_item_mcat_id",
                "a.mr_cat_item_id",
                "c.sup_name",
                "d.item_name",
                "a.req_qty",
                "a.delivery_date",
                "a.id",
                DB::raw("round(sum(a.booking_qty),2) as total_booked")
            )
            ->leftjoin("mr_order_entry as b", "a.order_id", "b.order_id")
            ->leftJoin("mr_supplier as c", "a.mr_supplier_sup_id", "c.sup_id")
            ->leftJoin("mr_cat_item as d", "a.mr_cat_item_id", "d.id")
            ->when($unitId, function ($query, $unitId) {
                return $query->where("b.unit_id", $unitId);
            })
            ->when($buyerId, function ($query, $buyerId) {
                return $query->where("b.mr_buyer_b_id", $buyerId);
            })
            ->when($supId != null, function ($x) use ($supId) {
                return $x->where("a.mr_supplier_sup_id", $supId);
            })
            ->when($booking_no != null, function ($x) use ($booking_no) {
                return $x->where("a.mr_booking_id", $booking_no);
            })
            ->groupBy([
                "a.mr_booking_id",
                "b.unit_id",
                "a.id",
                "b.mr_buyer_b_id",
                "a.mr_supplier_sup_id",
                "a.order_id",
                "a.mr_order_bom_costing_booking_id",
                "a.mr_cat_item_mcat_id",
                "a.mr_cat_item_id",
                "c.sup_name",
                "d.item_name",
                "a.req_qty",
                "a.delivery_date",
            ])
            ->get()
            ->toArray();
        // dd($booked);
        foreach ($booked as $key1 => $bs) {
            $bs->balanceqty = $bs->req_qty - $bs->total_booked;
        }

        // $orderListData = DB::table('mr_order_entry')->select([
        // 	'order_id',
        // 	'order_code'
        // ])
        // ->when($unitId, function($query, $unitId) {
        // 	return $query->where('unit_id',$unitId);
        // })
        // ->when($buyerId, function($query, $buyerId) {
        // 	return $query->where('mr_buyer_b_id',$buyerId);
        // })
        // ->pluck('order_code','order_id')
        // ->toArray();
        // $orderList = '<option value="">Select Order</option>';

        // foreach($orderListData as $oId=>$oOrder) {
        // 	$orderList .= '<option value="'.$oId.'">';
        // 	$orderList .= $oOrder;
        // 	$orderList .= '</option>';
        // }

        return view(
            "merch.proforma_invoice.avalible_booking_list_render",
            compact("booked")
        )->render();
    }

    public function get_pi_booking_list($search_booking_no)
    {
        $booking_ids = DB::table("mr_booking_masters")
            ->where("mr_booking_id", "LIKE", "%{$search_booking_no}%")
            ->pluck("mr_booking_id");
        return response()->json($booking_ids);
    }

    public function getBookingOrderList($booking_no)
    {
        $booking_master = DB::table("mr_booking_masters")
            ->where("mr_booking_id", $booking_no)
            ->first();
        if ($booking_master) {
            $booked = DB::table("mr_booking as a")
                ->select(
                    "a.mr_booking_id",
                    "b.unit_id",
                    "b.mr_buyer_b_id",
                    "a.mr_supplier_sup_id",
                    "a.order_id",
                    "a.mr_order_bom_costing_booking_id",
                    "a.mr_cat_item_mcat_id",
                    "a.mr_cat_item_id",
                    "c.sup_name",
                    "d.item_name",
                    "a.req_qty",
                    "a.delivery_date",
                    "a.id",
                    DB::raw("round(sum(a.booking_qty),2) as total_booked")
                )
                ->leftjoin("mr_order_entry as b", "a.order_id", "b.order_id")
                ->leftJoin(
                    "mr_supplier as c",
                    "a.mr_supplier_sup_id",
                    "c.sup_id"
                )
                ->leftJoin("mr_cat_item as d", "a.mr_cat_item_id", "d.id")
                ->where("a.mr_booking_id", $booking_no)
                ->groupBy([
                    "a.mr_booking_id",
                    "b.unit_id",
                    "a.id",
                    "b.mr_buyer_b_id",
                    "a.mr_supplier_sup_id",
                    "a.order_id",
                    "a.mr_order_bom_costing_booking_id",
                    "a.mr_cat_item_mcat_id",
                    "a.mr_cat_item_id",
                    "c.sup_name",
                    "d.item_name",
                    "a.req_qty",
                    "a.delivery_date",
                ])
                ->get()
                ->toArray();
            // dd($booked);
            foreach ($booked as $key1 => $bs) {
                $bs->balanceqty = $bs->req_qty - $bs->total_booked;
            }
            $booking_master->unit_id = collect($booked)->first()->unit_id;
            $booking_master->booked = view(
                "merch.proforma_invoice.avalible_booking_list_render",
                compact("booked")
            )->render();
            return collect($booking_master)->all();
        }
    }

    public function getBookingItemPi(Request $request)
    {
        //   dd($request->all());
        try {
            $team = [];

            // $unitId  = $request->unit_id;
            // // $orderId = $request->order_id;
            // $buyerId = $request->buyer_id;
            $supId = $request->supplier_id;
            $bookingId = $request->booking_id;
            $maincatId = $request->maincat_id;
            $itemId = $request->item_id;
            $id = $request->id;

            $pi = DB::table("mr_booking as a")
                ->select(
                    "a.mr_booking_id",
                    "b.unit_id",
                    "a.id",
                    "b.mr_buyer_b_id",
                    "a.mr_supplier_sup_id",
                    "a.order_id",
                    "a.mr_order_bom_costing_booking_id",
                    "a.mr_cat_item_mcat_id",
                    "a.mr_cat_item_id",
                    "c.sup_name",
                    "e.mcat_name",
                    "d.item_name",
                    "g.clr_name",
                    "g.clr_id",
                    "h.art_name",
                    "a.art_id",
                    "a.size",
                    "f.consumption",
                    "f.extra_percent",
                    "f.uom",
                    "a.req_qty",
                    "a.booking_qty",
                    "a.booking_unit_price",
                    "a.booking_value",
                    "a.currency",
                    "a.delivery_date",
                    DB::raw("round(sum(a.booking_qty),2) as total_booked")
                )
                ->leftjoin("mr_order_entry as b", "a.order_id", "b.order_id")
                ->leftJoin(
                    "mr_supplier as c",
                    "a.mr_supplier_sup_id",
                    "c.sup_id"
                )
                ->leftJoin("mr_cat_item as d", "a.mr_cat_item_id", "d.id")
                ->leftJoin(
                    "mr_material_category as e",
                    "a.mr_cat_item_mcat_id",
                    "e.mcat_id"
                )
                ->leftJoin(
                    "mr_order_bom_costing_booking as f",
                    "a.mr_order_bom_costing_booking_id",
                    "f.id"
                )
                ->leftJoin(
                    "mr_material_color as g",
                    "a.mr_material_color_id",
                    "g.clr_id"
                )
                ->leftJoin("mr_article as h", "a.art_id", "h.id")
                ->when($supId != null, function ($x) use ($supId) {
                    return $x->where("a.mr_supplier_sup_id", $supId);
                })
                ->when($id, function ($query, $id) {
                    return $query->where("a.id", $id);
                })
                ->when($maincatId, function ($query, $maincatId) {
                    return $query->where("a.mr_cat_item_mcat_id", $maincatId);
                })
                ->when($itemId, function ($query, $itemId) {
                    return $query->where("a.mr_cat_item_id", $itemId);
                })
                ->groupBy([
                    "a.mr_booking_id",
                    "b.unit_id",
                    "a.id",
                    "b.mr_buyer_b_id",
                    "a.mr_supplier_sup_id",
                    "a.order_id",
                    "a.mr_order_bom_costing_booking_id",
                    "a.mr_cat_item_mcat_id",
                    "a.mr_cat_item_id",
                    "c.sup_name",
                    "e.mcat_name",
                    "d.item_name",
                    "g.clr_name",
                    "g.clr_id",
                    "h.art_name",
                    "a.art_id",
                    "a.size",
                    "f.consumption",
                    "f.extra_percent",
                    "f.uom",
                    "a.req_qty",
                    "a.booking_qty",
                    "a.booking_unit_price",
                    "a.booking_value",
                    "a.currency",
                    "a.delivery_date",
                ])
                ->get()
                ->toArray();
            //  dd($booked);
            foreach ($pi as $key1 => $bs) {
                $bs->balanceqty = $bs->req_qty - $bs->total_booked;
            }

            //   kdd($pi);

            // dd($pi);

            return view(
                "merch.proforma_invoice.get_items",
                compact("pi")
            )->render();
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function deleteFile($id)
    {
        $data["type"] = "error";
        try {
            $mrFile = MrFile::findOrFail($id);
            $mrFile->delete();
            $data["type"] = "success";
            $data["message"] = "File Deleted Successfully!";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }

    public function pIReport(Request $request, $pi_id)
    {
        // return $pi_id;
        $data = $this->pIReportData($pi_id);
        // dd($data);
        $piOrders = $data['pi_order'];
        $view_type = $request["view_type"];
        $pi_details_info = $data["pi_details_info"];
        $pIMaster = $data["piMaster"];
        $pi_no = $pIMaster->first()->pi_no;
        $piDetails = $data["piDetails"];
        $buyer_id = $pIMaster->first()->mr_buyer_b_id;
        // $greige_order_qty = collect($piDetails)
        //     ->unique("order_code")
        //     ->sum("greige_order_qty");

        $greige_order_qty = collect($piDetails)
            ->unique("order_code")
            ->sum("garments_qty");

        $reportType = $data["reportType"];
        // dd($reportType);
        $getTex = thread_tex_by_id();
        $getShade = thread_shade_by_id();
        $color = material_color_by_id();
        $size = size_by_id();
        $brandList = brand_by_id();
        $getSeason = season_by_id();
        $tape_color = tape_color_by_id();
        $article = article_by_id();
        $uom = uom_by_id();
        $carton_type = carton_by_id();
        $getCountry = country_by_id();
        $depends_on = $data["depends_on"];
        $thread_brand = DB::table("mr_thread_brand")
            ->get()
            ->keyBy("id");
        // dd($thread_brand);
        $total_pi_qty_master = $pIMaster->first()->total_pi_qty;

        $mr_pi_ids = collect($piDetails)
            ->pluck("id")
            ->unique();
        $items = collect($piDetails)
            ->pluck("item_name", "mr_cat_item_id")
            ->unique();
        if (sizeof($items) > 1) {
            $item_name = implode(", ", $items->all());
        } else {
            $item_name = $items->first();
        }
        $pi_items_id = $items->keys();

        $order_codes = collect($piDetails)
            ->pluck("order_code", "order_id")
            ->unique();

        $pi_ref_no = implode(", ", $order_codes->all());

        $order_ids = $order_codes->keys();


        $booking_id = collect($piDetails)
            ->pluck("booking_id")
            ->first();

        $mr_booking_info = DB::table("mr_booking")
            ->where("id", $booking_id)
            ->select(
                "mr_booking_id",
                "mr_order_bom_costing_booking_id",
                "booking_type"
            )
            ->first();

        // $booking_no = $mr_booking_info->mr_booking_id;

        $booking_no = isset($mr_booking_info->mr_booking_id)
            ? $mr_booking_info->mr_booking_id
            : '';


        $booking_master_info = DB::table("mr_booking_masters")
            ->where("mr_booking_id", $booking_no)
            ->get();

        $booking_master_zipper_uom = isset(
            $booking_master_info->first()->zipper_uom
        )
            ? $booking_master_info->first()->zipper_uom
            : 0;
        $zipper_uom = "";

        if ($booking_master_zipper_uom != 0) {
            $zipper_uom = $uom[$booking_master_zipper_uom]->measurement_name;
        }
        $pi_uom_id = collect($piDetails)
            ->pluck("pi_uom")
            ->first();

        // $booking_info_all = DB::table('mr_booking')->where('mr_booking_id',$booking_no)->select('*')->get();
        // dd($booking_info_all);

        $po_info = DB::table("mr_purchase_order")
            ->whereIn("mr_order_entry_order_id", $order_ids)
            ->select("po_no")
            ->get()
            ->unique()
            ->values();

        // $po_info = new stdClass();
        $po_no = implode(",", array_column($po_info->all(), "po_no"));

        $order_style = collect($piDetails)
            ->pluck("stl_id")
            ->unique();
        $style_info = DB::table("mr_style")
            ->whereIn("stl_id", $order_style)
            ->select("stl_no", "mr_season_se_id", "stl_year")
            ->get();

        $stl_no = implode(",", array_column($style_info->all(), "stl_no"));

        // dd($style_info);

        // if (sizeof($style_info) > 1) {
        //     $season_info = [];
        //     for ($i = 0; $i < sizeof($style_info); $i++) {
        //         $season_info[] = isset($style_info[$i]->mr_season_se_id) ?
        //             $getSeason[$style_info[$i]->mr_season_se_id]->se_name .
        //             "-" .
        //             $style_info[$i]->stl_year : null;
        //     }
        //     $season = array_unique($season_info);
        //     $season = implode(",", $season);
        // } else {
        //     if(sizeof($style_info) > 0){
        //         $season = isset($getSeason[$style_info->first()->mr_season_se_id]) && isset($style_info->first()->mr_season_se_id) && $style_info->first()->mr_season_se_id != '0' ?
        //         $getSeason[$style_info->first()->mr_season_se_id]->se_name .
        //         "-" .
        //         $style_info->first()->stl_year : null;
        //     }else{
        //         $season = null;
        //     }


        // }

        $season = null;

        if (!empty($style_info)) {
            // If $style_info is a Collection or array
            $style_info_array = is_array($style_info) ? $style_info : $style_info->all();

            if (count($style_info_array) > 1) {
                $season_info = [];
                foreach ($style_info_array as $item) {
                    if (isset($item->mr_season_se_id) && isset($getSeason[$item->mr_season_se_id])) {
                        $season_info[] = $getSeason[$item->mr_season_se_id]->se_name . "-" . $item->stl_year;
                    }
                }
                $season_info = array_unique($season_info);
                $season = implode(",", $season_info);
            } else {
                $first_item = is_array($style_info) ? $style_info[0] ?? null : $style_info->first();

                if ($first_item && isset($first_item->mr_season_se_id) && $first_item->mr_season_se_id != '0' && isset($getSeason[$first_item->mr_season_se_id])) {
                    $season = $getSeason[$first_item->mr_season_se_id]->se_name . "-" . $first_item->stl_year;
                }
            }
        }


        // if($reportType == 'Fabric'){

        //     $pi_date = date('d-M-y',strtotime($pIMaster->first()->created_at));
        //     if($booking_category == 'Assort'){
        //         $greige_date =  !empty($pIMaster->first()->ref_date) ? $pIMaster->first()->ref_date : '';
        //     }else{
        //         $greige_date = $booking_date;
        //         $assort_date =  !empty($pIMaster->first()->ref_date) ? $pIMaster->first()->ref_date : '';
        //     }

        // }

        // dd($booking_date,$greige_date);
        // dd($booking_ref);

        if ($reportType == "Thread") {
            $getDetails = [];
            foreach ($pi_details_info->toArray() as $key => $single_pi_details_info) {
                $query = DB::table("cm_pi_size_details as mbd")
                    ->where("cm_pi_details_id", $single_pi_details_info->id)
                    ->select(
                        "mbd.clr_id",
                        "mbd.size_id",
                        "mbd.shade_id",
                        "mbd.pi_qty",
                        "mbd.garment_qty",
                        "mbd.pi_unit_consumption",
                        "mbd.pi_price",
                        "mbd.brand",
                        "mbd.po_id",
                        "mbd.tex_id",
                        "mbd.remarks",
                        "mbd.pi_value"
                    );
                $query
                    ->leftJoin(
                        "mr_purchase_order as mpo",
                        "mbd.po_id",
                        "=",
                        "mpo.po_id"
                    )
                    ->addSelect(
                        "mpo.remarks as pc_nine",
                        "mpo.clr_id as pcnine_color_id",
                        "mpo.po_qty as po_garment_qty"
                    );
                $query = $query->get();


                $getDetails[$single_pi_details_info->id] = $query
                    ->groupBy("clr_id")
                    ->map(function ($q, $key) {
                        $colorGroup = new stdClass();
                        $colorGroup->colors = collect($q)
                            ->groupBy("shade_id")
                            ->map(function ($i) {
                                $shadeGroup = new stdClass();
                                $shadeGroup->shades = collect($i);
                                $shadeGroup->shadeRowSpan = collect($i)->count();
                                return $shadeGroup;
                            })
                            ->values()
                            ->all();
                        $colorGroup->colorRowSpan = collect($q)->count();
                        return $colorGroup;
                    })
                    ->values();
            }
        } elseif ($reportType == "Others" || $reportType == "Fabric") {
            $getDetails = $piDetails;
            // dd($getDetails);
        } else {
            if ($reportType == "Zipper" || $reportType == "Hidden Zipper") {
                $getDetails = [];
                foreach ($pi_details_info->toArray() as $key => $single_pi_details_info) {
                    $getItems = DB::table("cm_pi_zipper_details as mbd")
                        ->select("mbd.*", "mpo.remarks as pc_nine")
                        ->leftJoin(
                            "mr_purchase_order as mpo",
                            "mbd.po_id",
                            "=",
                            "mpo.po_id"
                        )
                        ->where("mbd.cm_pi_details_id", $single_pi_details_info->id)
                        ->orderBy("mbd.id", "asc")
                        ->get();
                    $getDetails[$single_pi_details_info->id]['items'] = collect($getItems)
                        ->groupBy("clr_id")
                        ->map(function ($q) use ($single_pi_details_info){
                            $color = (object)[];
                            $color->clr_id = collect($q)->first()->clr_id;
                            $color->pc_nine = collect($q)->first()->pc_nine;
                            $color->teeth_color = collect($q)->first()->teeth_color;
                            $color_po = json_decode($single_pi_details_info->po_details,true) ?? [];
                            $po = $color_po[$color->clr_id] ?? [];
                            
                            $color->po_no = count($po) > 0 ? implode(', ',collect($po)->pluck('po_no')->toArray()) : '';
                            $color->puller_color = collect(
                                $q
                            )->first()->puller_color;

                            $color->tape = collect($q)
                                ->groupBy("tape_id")
                                ->map(function ($t) {
                                    $tape = (object)[];
                                    $tape->tape_id = collect($t)->first()->tape_id;
                                    $tape->sizes = collect($t)->map(function ($s) {
                                        $product_size = explode(
                                            ",",
                                            $s->mr_product_size_name
                                        );
                                        $sizes = [];
                                        if (count($product_size) > 0) {
                                            foreach ($product_size
                                                as $key => $value) {
                                                $size_name = preg_split(
                                                    "/(\/| \?|=|X|x|-)/",
                                                    $value
                                                )[0];
                                                $check_size = preg_split(
                                                    "/(\/| \?|=|X|x|-)/",
                                                    $value
                                                );
                                                $check_size_integer = end(
                                                    $check_size
                                                );
                                                $sizes[] = !(int)$check_size_integer
                                                    ? $value
                                                    : $check_size_integer;
                                            }
                                        }

                                        $s->mr_product_size_name =
                                            count($sizes) > 0
                                            ? rtrim(implode(", ", $sizes), ",")
                                            : "";

                                        return $s;
                                    });
                                    $tape->rowSpan = count($t);
                                    return $tape;
                                })
                                ->values();
                            $color->rowSpan = count($q);
                            return $color;
                        })
                        ->values();

                    $getDetails[$single_pi_details_info->id]['rowSpan'] = collect($getDetails[$single_pi_details_info->id]['items'])->sum(
                        "rowSpan"
                    );
                }
                $getDetails = collect($getDetails);
            } else {
                $query = DB::table("mr_booking_details as mbd")
                    ->where("mbd.booking_id", $pi_details_info->id)
                    ->select(
                        "mbd.crl_id",
                        "mbd.remarks",
                        "mbd.tape_id",
                        "mbd.size_id",
                        "mbd.size_length",
                        "mbd.shade_id",
                        "mbd.tex_id",
                        "mbd.qty",
                        "mbd.garment_qty",
                        "mbd.unit_consumption",
                        "mbd.price",
                        "mbd.description",
                        "mbd.brand",
                        "mbd.po_id",
                        "mbd.teeth_color",
                        "mbd.puller_color"
                    );
                //                if ($booking_category == "Assort") {
                //                    $query
                //                        ->leftJoin(
                //                            "mr_purchase_order as mpo",
                //                            "mbd.po_id",
                //                            "=",
                //                            "mpo.po_id"
                //                        )
                //                        ->addSelect(
                //                            "mpo.remarks as pc_nine",
                //                            "mpo.clr_id as pcnine_color_id",
                //                            "mpo.po_qty as po_garment_qty"
                //                        );
                //                }
                $getDetails = $query->get();
            }
            if (
                $request->export != "mesaurementPdf" &&
                $request->export != "mesaurementExcel" &&
                $request->export != "pdf" &&
                $reportType != "Zipper" &&
                $reportType != "Hidden Zipper"
            ) {
                $getDetails = collect($getDetails)->chunk(10);
            }
        }
        $styleWash = $data["styleWash"];
        $poNo = $data["poNo"];
        $garment_exfactory_date = $data["garment_exfactory_date"];
        $supplierTerms = $data["supplierTerms"];
        $userName = $data["userName"];
        // $totalBooking = $data['totalBooking'];
        // $totalPrice = $data['totalPrice'];
        $uniqueBooking = $data["uniqueBooking"];
        $orderQty = $data["orderQty"];
        $export = $request->export;

        // dd($reportType,$getDetails,$piDetails);
        $itemArtWise = collect($piDetails)->map(function($q){
            $art_id = $q->art_id == ''?'0':$q->art_id;
            if(isset($q->clr_id)){
                $clr_id = $q->clr_id == ''?'0':$q->clr_id;
            }elseif(isset($q->material_clr_id)){
                $clr_id = $q->material_clr_id == ''?'0':$q->material_clr_id;
            }else{
                $clr_id = '0';
            }
            $q->item_art = $q->mr_cat_item_id.'-'.$art_id.'-'.$clr_id;
            return $q;
        });

        $itemArtWise = collect($piDetails)->groupBy('item_art', true)
            ->map(function($p){
                $r = (object)[];
                $r = clone array_values($p->toArray())[0];
                if(isset($r->price) && $r->price != ''){
                    $r->price = collect($p)->avg('price')??0;
                }else{
                    $r->price = collect($p)->avg('greige_unit_price')??0;
                }
                $r->price = number_format((float)$r->price, 3, '.', '');
                if(isset($r->qty) && $r->qty != ''){
                    $r->qty = collect($p)->sum('qty')??0;
                }else{
                    // if($p->lc_tt_portion == 1){
                    //     $r->qty = collect($p)->sum("pi_qty")??0;
                    // } else {
                        $r->qty = collect($p)->sum("pi_qty")??0;
                    // }
                }
                if(isset($r->pi_value) && $r->pi_value != ''){
                    $r->pi_value = collect($p)->sum('pi_value')??0;
                }else{
                    $r->pi_value = collect($p)->sum('greige_pi_value')??0;
                }
                $r->pi_value = number_format((float)$r->pi_value, 2, '.', '');
                return $r;
            });
        $block_pi_info = null;
        if (isset($pIMaster->first()->block_pi_id)) {
            $block_pi_info = DB::table('cm_pi_master')->where('id', $pIMaster->first()->block_pi_id)->first() ?? null;
        }

        $block_child_pi = null;
        if (isset($pIMaster->first()->block_status) && $pIMaster->first()->block_status == 1) {
            $block_child_pi = DB::table('cm_pi_master')->where('block_pi_id', $pIMaster->first()->id)->get() ?? null;
        }

        // dd($piOrders);
        // dd(3);
        $pIMasterInformation = view(
            "merch.pi.get_other_pi_master_information",
            compact(
                'reportType',
                "piOrders",
                "pIMaster",
                "styleWash",
                "userName",
                "item_name",
                "buyer_id",
                "pi_id",
                "poNo",
                "pi_ref_no",
                "garment_exfactory_date",
                "season",
                "stl_no",
                "booking_no",
                "greige_order_qty",
                'block_pi_info'
            )
        )->render();
        // dd($reportType);
        switch ($reportType) {
            case "Fabric":
                $reportDetails = view(
                    "merch.pi.get_fabric_pi_report",
                    compact(
                        "piDetails",
                        "uniqueBooking",
                        "orderQty",
                        "getDetails",
                        "size",
                        "brandList",
                        "getSeason",
                        "color",
                        "buyer_id",
                        "article",
                        "greige_order_qty",
                        "pi_uom_id",
                        "uom",
                        "pIMaster"
                    )
                )->render();
                break;
            case "Zipper":
                $reportDetails = view(
                    "merch.pi.get_pi_zipper_report",
                    compact(
                        "piOrders",
                        "piDetails",
                        "uniqueBooking",
                        "orderQty",
                        "getDetails",
                        "size",
                        "tape_color",
                        "brandList",
                        "getSeason",
                        "color",
                        "buyer_id",
                        "article",
                        "depends_on",
                        "export",
                        "uom",
                        "pi_uom_id",
                        "greige_order_qty",
                        "zipper_uom",
                        "pIMaster",
                        "carton_type",
                        "itemArtWise"
                    )
                )->render();
                break;
            case "Thread":
                $reportDetails = view(
                    "merch.pi.get_pi_thread_report",
                    compact(
                        "piOrders",
                        "piDetails",
                        "uniqueBooking",
                        "orderQty",
                        "getDetails",
                        "size",
                        "getTex",
                        "getShade",
                        "brandList",
                        "getSeason",
                        "color",
                        "buyer_id",
                        "article",
                        "uom",
                        "pi_uom_id",
                        "depends_on",
                        "greige_order_qty",
                        "thread_brand",
                        "pIMaster",
                        "carton_type",
                        "itemArtWise"
                    )
                )->render();
                break;
            default:
                //Others
                // dd($piDetails);
                $reportDetails = view(
                    "merch.pi.get_pi_others_report",
                    compact(
                        "piDetails",
                        "uniqueBooking",
                        "orderQty",
                        "getDetails",
                        "size",
                        "brandList",
                        "getSeason",
                        "color",
                        "buyer_id",
                        "article",
                        "depends_on",
                        "greige_order_qty",
                        "pi_uom_id",
                        "uom",
                        "pIMaster",
                        'carton_type',
                        'itemArtWise'
                    )
                )->render();
        }

        if ($request->export == "pdf") {
            $pdf = PDF::loadView(
                "merch.pi.pi_report_pdf",
                compact(
                    "pIMaster",
                    "pIMasterInformation",
                    "reportDetails",
                    "styleWash",
                    "userName",
                    "reportType",
                    "pi_id",
                    "supplierTerms",
                    'carton_type'
                )
            );
            return $pdf->download("pi-report-" . $pi_no . ".pdf");
        }
        // dd(     $pIMaster,
        //         $pIMasterInformation,
        //         $reportDetails,
        //         $styleWash,
        //         $userName,
        //         $reportType,
        //         $pi_id,
        //         $view_type,
        //         $supplierTerms,
        //         $carton_type,
        //         $block_child_pi);

        return view(
            "merch.pi.pi_report",
            compact(
                "pIMaster",
                "pIMasterInformation",
                "reportDetails",
                "styleWash",
                "userName",
                "reportType",
                "pi_id",
                "view_type",
                "supplierTerms",
                'carton_type',
                'block_child_pi'
            )
        );
    }

    public function pIReportNew(Request $request, $pi_id)
    {
        $piMaster = DB::table("cm_pi_master as a")
                        ->select([
                            "a.*","nu.hr_unit_name as notify_unit",
                            DB::raw("DATE_FORMAT(a.last_shipment_date,'%d-%b-%y') as last_shipment_date"),
                            DB::raw("CASE WHEN a.pi_type ='5' THEN pmss.name ELSE b.sup_name END as sup_name"),
                            DB::raw("CASE WHEN a.pi_type ='5' THEN pmss.id ELSE b.sup_id END as sup_id"),
                            // "b.sup_id",
                            // "b.sup_name",
                            "mscpi.scp_details",
                            "c.b_name",
                            "d.hr_unit_name",
                            "d.hr_unit_address",
                            "d.hr_unit_telephone",
                            "d.hr_unit_logo",
                            DB::raw("COALESCE(f.ref_contract_no,f.lc_contract_no,elc.elc_no) as lc_contract_no"),
                            DB::raw("COALESCE(g.file_no,efile.file_no) as file_no"),
                        ])
                        ->leftJoin("mr_supplier as b", "a.mr_supplier_sup_id", "b.sup_id")
                        ->leftJoin("pms.suppliers as pmss", "a.mr_supplier_sup_id", "pmss.id")
                        ->leftJoin(
                            "mr_sup_contact_person_info as mscpi",
                            "b.sup_id",
                            "mscpi.sup_id"
                        )
                        ->leftJoin("mr_buyer as c", "a.mr_buyer_b_id", "c.b_id")
                        ->leftJoin("hr_unit as d", "a.unit_id", "d.hr_unit_id")
                        ->leftJoin("cm_sales_contract as f", "a.contract_id", "f.id")
                        ->leftJoin("cm_file as g", "f.file_no_id", "g.id")
                        ->leftJoin("mbmcomm.elc", "a.elc_id", "elc.id")
                        ->leftJoin("cm_file as efile", "elc.file_id", "efile.id")
                        ->leftJoin("hr_unit as nu", "a.notify_unit_id", "nu.hr_unit_id")
                        ->where("a.id", $pi_id)
                        ->get()->first();

        $piDetailsMeta = DB::table("cm_pi_details as a")
                        ->select("b.order_code", "b.order_delivery_date", "b.order_qty", "c.stl_no", 'd.se_name', 'a.delivery_date', 'i.item_name as item', 'ar.art_name as article', 'a.description', 'u.measurement_name as uom', 'a.pi_qty as qty', 'a.pi_unit_price as price', 'a.pi_value as value')
                        ->leftJoin("mr_order_entry as b", "a.order_id", "b.order_id")
                        ->leftJoin("mr_style as c", "b.mr_style_stl_id", "c.stl_id")
                        ->leftJoin("mr_season as d", "c.mr_season_se_id", "d.se_id")
                        ->leftJoin('mr_cat_item as i', 'i.id', 'a.mr_cat_item_id')
                        ->leftJoin('mr_article as ar', 'a.art_id', 'ar.id')
                        ->leftJoin('uom as u','a.uom','u.id')
                        ->where("a.pi_id", $piMaster->id)
                        ->get();

        $piDetailsMetaFirst = $piDetailsMeta->first();

        $_data[] = [];
        $_data['zipper_data'] = [];

        /** ZIPPER END  */
        $zipperQuery = DB::table('cm_pi_master as pi')
                            // ->join('cm_pi_details as cpd','cpd.pi_id','pi.id')
                            ->leftJoin('cm_pi_details as cpd', function ($join) {
                                $join->on('cpd.pi_id', '=', 'pi.id')->whereIn('cpd.mr_cat_item_id', [26, 189, 586, 636]);
                            })
                            ->leftJoin('cm_pi_size_details as cpsd','cpsd.cm_pi_details_id','cpd.id')
                            ->join('mr_cat_item as i', 'cpd.mr_cat_item_id', 'i.id')
                            ->leftJoin('mr_article as a', 'cpd.art_id', 'a.id')
                            ->leftJoin('mr_purchase_order as po','cpsd.po_id','po.po_id')
                            ->leftJoin('mr_material_color as clr','cpsd.clr_id','clr.clr_id')
                            ->leftJoin('mr_country as cnt','cpsd.country_id','cnt.cnt_id')
                            ->leftJoin('mr_tape_color as tc','cpsd.tape_id','tc.id')
                            ->leftJoin('mr_supplier_shades as s','cpsd.shade_id','s.id')
                            ->leftJoin('mr_thread_brand as b','cpsd.brand','b.id')
                            ->leftJoin('mr_tex_count as t','cpsd.tex_id','t.id')
                            ->leftJoin('uom as u','cpd.uom','u.id')
                            ->leftJoin("mr_order_entry as o", "cpd.order_id", "o.order_id")
                            ->leftJoin("mr_style as st", "st.stl_id", "o.mr_style_stl_id")
                            ->leftJoin("mr_season as se", "se.se_id", "o.mr_season_se_id")
                            ->where('pi.id', $piMaster->id)
                            ->where('pi.new_pi', true)
                            // ->whereIn('cpd.mr_cat_item_id', [26, 189, 586, 636])
                            ->selectRaw("
                                cpd.id as pi_details_id,
                                SUM(cpsd.garment_qty) as garments_qty,
                                CASE WHEN cpd.id IS NOT NULL THEN TRUE ELSE FALSE END as item_identifier,
                                cpd.hs_code,
                                cpd.description,
                                pi.zipper_library_type,
                                i.item_name as item,
                                o.order_code,
                                st.stl_no as style,
                                se.se_name as season,
                                CASE 
                                    WHEN pi.zipper_library_type = 1 
                                    THEN GROUP_CONCAT(DISTINCT po.po_no ORDER BY po.po_no SEPARATOR ', ')
                                    WHEN pi.zipper_library_type = 2 
                                    THEN GROUP_CONCAT(DISTINCT cpsd.po_no ORDER BY cpsd.po_no SEPARATOR ', ')
                                    ELSE NULL 
                                END AS po,
                                a.art_name as article,
                                cpd.consumption as consumption,
                                clr.clr_name as color1,
                                clr.clr_addt_name as color2,
                                tc.tape_color,
                                CASE WHEN pi.mr_buyer_b_id = 49 THEN cpsd.teeth_color_reference ELSE cpsd.teeth_color END as teeth_color,
                                CASE WHEN pi.mr_buyer_b_id = 49 THEN cpsd.puller_color_reference ELSE cpsd.puller_color END as puller_color,
                                CASE WHEN pi.mr_buyer_b_id = 49 THEN 'Reference' ELSE '' END as color_suffix,
                                SUM(cpsd.pi_qty) as qty,
                                cpsd.pi_price as price,
                                SUM(cpsd.pi_value) as value,
                                u.measurement_name as uom,
                                cpsd.size_name,
                                cpsd.mr_product_size_name,
                                cpsd.size_length,
                                
                                CONCAT_WS('-',cpsd.clr_id, cpsd.tape_id, cpsd.size_length) as ct_key,
                                CONCAT_WS('-', cpsd.po_id, cpsd.clr_id, cpsd.tape_id, cpsd.size_length) as pct_key"
                            )
                            ->when($piMaster->zipper_library_type == 1, function ($q) {
                                return $q->groupBy(DB::raw("CONCAT_WS('-', cpsd.po_id, cpsd.clr_id, cpsd.tape_id, cpsd.size_length)"));
                            })
                            ->when($piMaster->zipper_library_type == 2, function ($q) {
                                return $q->groupBy(DB::raw("CONCAT_WS('-', cpsd.clr_id, cpsd.tape_id, cpsd.size_length)"));
                            })
                            ->orderBy('cpd.mr_cat_item_id','asc');

        $rawZipperData = $zipperQuery->get()->where('item_identifier', 1)->map(function ($item) {
            $item->order = $item->order_code;
            $sizeItm = explode(',', $item->mr_product_size_name);
            // dd($sizeItm);

            // Group by the part before 'x'
            $grouped = [];
            foreach ($sizeItm as $size) {
                if (preg_match('/^(\d+)x(\d+)$/', $size, $matches)) {
                    $base = $matches[1];  // e.g., "28"
                    $length = $matches[2]; // e.g., "30"

                    if (!isset($grouped[$base])) {
                        $grouped[$base] = [];
                    }
                    $grouped[$base][] = (int)$length;
                }
            }

            // Build the formatted strings
            $result = [];
            foreach ($grouped as $base => $lengths) {
                // Remove duplicates, sort numerically
                $uniqueLengths = array_unique($lengths);
                sort($uniqueLengths, SORT_NUMERIC);

                $result[] = $base . 'x(' . implode(',', $uniqueLengths) . ')';
            }

            // Sort by base size (optional, but looks nice)
            sort($result, SORT_NATURAL);

            $item->size = implode(', ', $result);

            return $item;
        });

        $groupedData = collect();

        $groupedData = $rawZipperData;

        // Re-add serial numbers after grouping
        $_data['zipper_data'] = $groupedData->map(function ($item, $index) {
            $item->serial = $index + 1;
            return $item;
        });
        
        /** ZIPPER END  */

        $_data['thread_data'] = [];
        $_data['thread_data'] = DB::table('cm_pi_master as pi')
                                    // ->join('cm_pi_details as cpd','cpd.pi_id','pi.id')
                                    ->leftJoin('cm_pi_details as cpd', function ($join) {
                                        $join->on('cpd.pi_id', '=', 'pi.id')->whereIn('cpd.mr_cat_item_id', [38,167,632]);
                                    })
                                    ->leftJoin('cm_pi_size_details as cpsd','cpsd.cm_pi_details_id','cpd.id')
                                    ->join('mr_cat_item as i', 'cpd.mr_cat_item_id', 'i.id')
                                    ->leftJoin('mr_article as a', 'cpd.art_id', 'a.id')
                                    ->leftJoin('mr_purchase_order as po','cpsd.po_id','po.po_id')
                                    ->leftJoin('mr_material_color as clr','cpsd.clr_id','clr.clr_id')
                                    ->leftJoin('mr_country as cnt','cpsd.country_id','cnt.cnt_id')
                                    ->leftJoin('mr_tape_color as tc','cpsd.tape_id','tc.id')
                                    ->leftJoin('mr_supplier_shades as s','cpsd.shade_id','s.id')
                                    ->leftJoin('mr_thread_brand as b','cpsd.brand','b.id')
                                    ->leftJoin('mr_tex_count as t','cpsd.tex_id','t.id')
                                    ->leftJoin('uom as u','cpd.uom','u.id')
                                    ->leftJoin("mr_product_size as sz", "cpsd.size_id", "sz.id")
                                    ->leftJoin("mr_order_entry as o", "cpd.order_id", "o.order_id")
                                    ->leftJoin("mr_style as st", "st.stl_id", "o.mr_style_stl_id")
                                    ->leftJoin("mr_season as se", "se.se_id", "o.mr_season_se_id")
                                    ->where('pi.id', $piMaster->id)
                                    ->where('pi.new_pi', true)
                                    // ->whereIn('cpd.mr_cat_item_id', [38,167,632])
                                    ->selectRaw("
                                        cpd.id as pi_details_id,
                                        CASE WHEN cpd.id IS NOT NULL THEN TRUE ELSE FALSE END as item_identifier,
                                        cpd.description,
                                        i.item_name as item,
                                        cpsd.pi_qty as qty,
                                        cpsd.pi_price as price,
                                        cpsd.pi_value as value,
                                        cpsd.remarks,
                                        sz.mr_product_pallete_name as size,
                                        cpsd.size_length,
                                        po.po_no as po,
                                        cnt.cnt_name as country,
                                        clr.clr_name as color1, 
                                        clr.clr_addt_name as color2, 
                                        o.order_code,
                                        st.stl_no as style,
                                        se.se_name as season,
                                        a.art_name as article,
                                        a.construction,
                                        a.composition,
                                        u.measurement_name as uom,
                                        s.shade_name,
                                        t.tex_name,
                                        b.name as brand_name
                                    ")
                                    ->orderBy('cpd.mr_cat_item_id','asc')
                                    ->get()->where('item_identifier', 1)->map(function ($item) {
                                        $item->order = $item->order_code;

                                        return $item;
                                    });
        

        $_data['custom_data'] = [];

        $_data['other_data'] = [];
        $_data['other_data'] = DB::table("cm_pi_details as a")
                                    ->select(
                                        'a.id as pi_details_id',
                                        DB::raw("CASE WHEN a.id IS NOT NULL THEN TRUE ELSE FALSE END as item_identifier"),
                                        DB::raw('ROW_NUMBER() OVER (ORDER BY c.id) as serial'),
                                        'd.description',
                                        'd.item_name as item',
                                        'c.pi_qty as qty',
                                        'c.pi_price as price',
                                        'c.pi_value as value',
                                        'a.garments_qty as garments_qty',
                                        'e.mr_product_pallete_name as size',
                                        DB::raw("CASE 
                                            WHEN c.size_length REGEXP '^[0-9]+(\\.[0-9]+)?$' 
                                            THEN CAST(c.size_length AS DECIMAL(10,2))
                                            ELSE NULL 
                                        END as size_length"),
                                        'f.po_no as po',
                                        'g.cnt_name as country',
                                        'h.clr_name as color1',
                                        'h.clr_addt_name as color2',
                                        'i.order_code as order',
                                        's.stl_no as style',
                                        'se.se_name as season',
                                        'ar.art_name as article',
                                        'ar.construction',
                                        'ar.composition',
                                        'a.consumption',
                                        'u.measurement_name as uom',
                                        DB::raw('COALESCE(c.stock_booking_qty, 0) AS stock_booking_qty')
                                    )
                                    ->leftJoin("cm_pi_master as b", "a.pi_id", "b.id")
                                    ->leftJoin("cm_pi_size_details as c", "a.id", "c.cm_pi_details_id")
                                    ->leftJoin("mr_cat_item as d", "a.mr_cat_item_id", "d.id")
                                    ->leftJoin("mr_product_size as e", "c.size_id", "e.id")
                                    ->leftJoin("mr_purchase_order as f", "c.po_id", "f.po_id")
                                    ->leftJoin("mr_country as g", "c.country_id", "g.cnt_id")
                                    ->leftJoin("mr_material_color as h", "c.clr_id", "h.clr_id")
                                    ->leftJoin("mr_order_entry as i", "a.order_id", "i.order_id")
                                    ->leftJoin("mr_style as s", "s.stl_id", "i.mr_style_stl_id")
                                    ->leftJoin("mr_season as se", "se.se_id", "i.mr_season_se_id")
                                    ->leftJoin("mr_article as ar", "a.art_id", "ar.id")
                                    ->leftJoin("uom as u", "a.uom", "u.id")
                                    ->where("a.pi_id", $piMaster->id)
                                    ->where("b.new_pi", true)
                                    ->whereNotIn('a.mr_cat_item_id', [38,167,632, 26,189,586,636]) // other item ids
                                    ->get()->where('item_identifier', 1);

        $supplier_id = $piMaster->mr_supplier_sup_id;

        if($piMaster->pi_type == 5){
            $supplier_data = PmsSupplier::findOrFail($supplier_id);
        } else {
            $supplier_data = Supplier::findOrFail($supplier_id);
        }

        $supplier_bank = DB::table("supplier_bank_accounts as sb")
                            ->select(
                                "sb.*",
                                "b.bank_name",
                                "br.branch_name",
                                "br.address",
                                "br.swift_code"
                            )
                            ->join("bank as b", "sb.bank_id", "=", "b.id")
                            ->join("bank_branch as br", "sb.bank_branch_id", "=", "br.id")
                            ->where("sb.mr_supplier_id", $supplier_id)
                            ->first();

        $bank_name = $bank_address = $bank_branch = $swift_code = "";
        $bank_name = $supplier_bank ? $supplier_bank->bank_name : "";
        $bank_address = $supplier_bank ? $supplier_bank->address : "";
        $bank_branch = $supplier_bank ? $supplier_bank->branch_name : "";
        $swift_code = $supplier_bank ? $supplier_bank->swift_code : "";
        $booking_date = $piMaster->created_at
            ? date("d-M-y", strtotime($piMaster->created_at))
            : "";

        $delivery_date = isset($piDetailsMetaFirst->delivery_date) ? date("d-M-y", strtotime($piDetailsMetaFirst->delivery_date)) : "";

        $replace_key_value = [
            $booking_date,
            $delivery_date,
            $bank_name,
            $bank_address,
            $bank_branch,
            $swift_code,
        ];

        $supplierTerms = $supplier_data
        ? ($supplier_data->terms_conditions
            ? str_replace(
                $this->replace_key,
                $replace_key_value,
                $supplier_data->terms_conditions
            )
            : "")
        : "";

        unset($_data[0]);
        // dd($_data);

        if (request()->has("export") && request()->export == 'pdf') {

        // return view(
        //    "merch.pi.pi_report_new_pdf",
        //         compact(
        //             "piMaster",
        //             "piDetailsMetaFirst",
        //             "_data",
        //             "supplierTerms"
        //         )
        // );
            $pdf = PDF::loadView(
                "merch.pi.pi_report_new_pdf",
                compact(
                    "piMaster",
                    "piDetailsMetaFirst",
                    "_data",
                    "supplierTerms"
                )
            );

            return $pdf->download("pi-report-" . $piMaster->pi_no . ".pdf");
        }

        return view(
            "merch.pi.pi_report_new",
            compact(
                "piMaster",
                "piDetailsMetaFirst",
                "_data",
                "supplierTerms",
            )
        );
    }

    protected function pIReportData($pi_id)
    {
        $data = [];
        $pIMaster = DB::table("cm_pi_master as a")
            ->select([
                "a.*","nu.hr_unit_name as notify_unit",
                DB::raw("DATE_FORMAT(a.last_shipment_date,'%d-%b-%y') as last_shipment_date"),
                "b.sup_id",
                "b.sup_name",
                "mscpi.scp_details",
                "c.b_name",
                "d.hr_unit_name",
                "d.hr_unit_address",
                "d.hr_unit_telephone",
                "d.hr_unit_logo",
                DB::raw("COALESCE(f.ref_contract_no,f.lc_contract_no,elc.elc_no) as lc_contract_no"),
                DB::raw("COALESCE(g.file_no,efile.file_no) as file_no"),
            ])
            ->leftJoin("mr_supplier as b", "a.mr_supplier_sup_id", "b.sup_id")
            ->leftJoin(
                "mr_sup_contact_person_info as mscpi",
                "b.sup_id",
                "mscpi.sup_id"
            )
            ->leftJoin("mr_buyer as c", "a.mr_buyer_b_id", "c.b_id")
            ->leftJoin("hr_unit as d", "a.unit_id", "d.hr_unit_id")
            ->leftJoin("cm_sales_contract as f", "a.contract_id", "f.id")
            ->leftJoin("cm_file as g", "f.file_no_id", "g.id")
            ->leftJoin("mbmcomm.elc", "a.elc_id", "elc.id")
            ->leftJoin("cm_file as efile", "elc.file_id", "efile.id")
            ->leftJoin("hr_unit as nu", "a.notify_unit_id", "nu.hr_unit_id")
            ->where("a.id", $pi_id)
            ->get();
        // dd($pIMaster);
        // $booking_category = $bookingMaster->first()->category;
        $pi_details_info = DB::table("cm_pi_details as a")
            ->where("a.pi_id", $pi_id)
            ->get();

        // $booking_type = $pi_details_info->booking_type;
        $pi_cat_id = $pi_details_info->first()->mr_cat_item_mcat_id ?? null;
        $pi_item_id = $pi_details_info->first()->mr_cat_item_id ?? null;
        $reportType = "Others";

        switch (true) {
            case $pi_cat_id == 1:
                $reportType = "Fabric";
                break;
            case $pi_cat_id == 2 && ($pi_item_id == 26 || $pi_item_id == 586 || $pi_item_id == 189):
                //zipper
                $reportType = "Zipper";
                break;
            case $pi_cat_id == 2 && ($pi_item_id == 167 || $pi_item_id == 632):
                //Thread
                $reportType = "Thread";
                break;
            default:
                //Others
                $reportType = "Others";
        }
        // dd($reportType);

        $query = DB::table("cm_pi_details as a")
            ->join('cm_pi_master as cmpm', 'cmpm.id', 'a.pi_id')
            ->leftJoin("mr_order_entry as b", "a.order_id", "b.order_id")
            ->leftJoin("mr_style as c", "b.mr_style_stl_id", "c.stl_id")
            ->leftJoin("mr_cat_item as f", "a.mr_cat_item_id", "f.id")
            ->leftJoin('mr_order_bom_costing_booking as bcb', 'a.mr_order_bom_costing_booking_id','bcb.id')
            ->leftJoin("pms.products as pmsp", "a.mr_cat_item_id", "pmsp.id")
            ->where("a.pi_id", $pi_id);


        $query->select([
            "a.id",
            "a.pi_id",
            "a.pi_qty",
            "a.freight_charge",
            "a.pi_value as greige_pi_value",
            "a.size as greige_size",
            "a.pi_unit_price as greige_unit_price",
            "a.mr_cat_item_id",
            "a.order_id",
            "o.order_code",
            "o.order_qty",
            "a.delivery_date",
            "a.art_id",
            "a.hs_code",
            "a.booking_id",
            "a.clr_id as material_clr_id",
            "a.uom as pi_uom",
            "a.description as desc",
            "a.additional_item as desc2",
            "a.garments_qty",
            "b.order_code",
            "b.order_qty as greige_order_qty",
            "b.mr_season_se_id",
            "b.order_delivery_date",
            "b.product_no",
            "c.stl_id",
            "c.stl_no",
            "c.stl_year",
            "c.mr_brand_br_id",
            "a.lc_tt_portion",
            // "f.item_name",
            "cmpm.management_approval_status",
            "cmpm.management_reject_reason",
            "cmpm.pi_type",
            DB::raw("CASE WHEN cmpm.pi_type ='5' THEN pmsp.name ELSE f.item_name END as item_name"),
            "a.garments_qty",
            "bcb.garments_qty as bcb_garments_qty",
            "bcb.precost_unit_price",
            "bcb.precost_value",
            "bcb.uom as pre_uom",
            DB::raw('
                COALESCE(bcb.consumption, 0) + 
                ((COALESCE(bcb.consumption, 0) / 100) * COALESCE(bcb.extra_percent, 0)) 
                AS unit_consumption
            '),
            DB::raw('
                COALESCE(bcb.precost_unit_price, 0) *
                COALESCE(bcb.consumption, 0) *
                (1 + COALESCE(bcb.extra_percent, 0) / 100)
                AS unit_costing_price
            ')
        ]);

        $query->leftJoin('mr_order_entry as o', 'o.order_id', 'a.order_id');

        if ($reportType == "Others" || $reportType == "Fabric") {
            $query
                ->leftJoin(
                    "cm_pi_size_details as mbd",
                    "a.id",
                    "mbd.cm_pi_details_id"
                )
                ->addSelect(
                    "mbd.clr_id",
                    "mbd.size_id",
                    "mbd.shade_id",
                    "mbd.tex_id",
                    "mbd.pi_qty as qty",
                    "mbd.pi_price as price",
                    "mbd.pi_value",
                    "mbd.brand",
                    "mbd.po_id",
                    "mbd.carton_type_id",
                    "mbd.remarks"
                );
        } else if ($reportType == "Zipper") {
            $query->leftJoin(
                "cm_pi_zipper_details as mbd",
                "a.id",
                "mbd.cm_pi_details_id"
            )->addSelect(
                "mbd.clr_id",
                "mbd.mr_product_size_id",
                "mbd.pi_qty as qty",
                "mbd.pi_price as price",
                "mbd.pi_value",
                "mbd.po_id"
            );
        } else if ($reportType == "Thread") {
            $query->leftJoin(
                "cm_pi_zipper_details as mbd",
                "a.id",
                "mbd.cm_pi_details_id"
            )->addSelect(
                "mbd.clr_id",
                "mbd.mr_product_size_id",
                "mbd.pi_qty as qty",
                "mbd.pi_price as price",
                "mbd.pi_value",
                "mbd.po_id"
            );
        }

        // if ($booking_category == 'Assort') {
        //     $query->leftJoin('mr_booking_details as j', 'a.id', 'j.booking_id')
        //     ->addSelect('j.crl_id','j.size_id','j.size_length','j.shade_id','j.tex_id','j.qty','j.unit_consumption','j.price','j.description','j.brand','j.po_id');
        // }

        $piDetails = $query->get();
        // dd($piDetails);
        $data['pi_order'] = $piDetails->map(function ($d) {
            return [
                'id' => $d->id,
                'order' => $d->order_code,
            ];
        });
        //    dd($piDetails);

        //  $garment_exfactory_date = $bookingDetails->first()->order_delivery_date;

        $garment_exfactory_date = $piDetails->first()->order_delivery_date ?? null;

        $styleId = $piDetails->first()->stl_id ?? null;
        $orderId = $piDetails->first()->order_id ?? null;

        $poNo = DB::table("mr_purchase_order as a")
            ->select(["a.po_no"])
            ->where("a.mr_order_entry_order_id", $orderId)
            ->get()
            ->pluck("po_no")
            ->unique()
            ->toArray();

        $poNo = implode(",", $poNo);

        $styleWash = DB::table("mr_stl_wash_type as a")
            ->select(["b.wash_name"])
            ->leftJoin("mr_wash_type as b", "b.id", "a.mr_wash_type_id")
            ->where("a.mr_style_stl_id", $styleId)
            ->get()
            ->pluck("wash_name")
            ->toArray();
        $styleWash = implode(",", $styleWash);
        $supplier_id = $pIMaster->first()->mr_supplier_sup_id;
        if (!empty($pIMaster->first()->mr_supplier_sup_id)) {
            $supplier_id = $pIMaster->first()->mr_supplier_sup_id;
        } else {
            $supplier_id = $pIMaster->first()->mr_supplier_sup_id;
        }
        $delivery_date = isset($piDetails->first()->delivery_date) ?
            date("d-M-y", strtotime($piDetails->first()->delivery_date)) : "";

        // if($pIMaster->first()->pi_type == 5){
        //     $supplier_data = PmsSupplier::findOrFail($supplier_id);
        // } else {
            $supplier_data = Supplier::findOrFail($supplier_id);
        //}

        $supplier_bank = DB::table("supplier_bank_accounts as sb")
            ->select(
                "sb.*",
                "b.bank_name",
                "br.branch_name",
                "br.address",
                "br.swift_code"
            )
            ->join("bank as b", "sb.bank_id", "=", "b.id")
            ->join("bank_branch as br", "sb.bank_branch_id", "=", "br.id")
            ->where("sb.mr_supplier_id", $supplier_id)
            ->first();

        $bank_name = $bank_address = $bank_branch = $swift_code = "";
        $bank_name = $supplier_bank ? $supplier_bank->bank_name : "";
        $bank_address = $supplier_bank ? $supplier_bank->address : "";
        $bank_branch = $supplier_bank ? $supplier_bank->branch_name : "";
        $swift_code = $supplier_bank ? $supplier_bank->swift_code : "";
        $booking_date = $pIMaster->first()->created_at
            ? date("d-M-y", strtotime($pIMaster->first()->created_at))
            : "";
        $replace_key_value = [
            $booking_date,
            $delivery_date,
            $bank_name,
            $bank_address,
            $bank_branch,
            $swift_code,
        ];

        $supplierTerms = $supplier_data
            ? ($supplier_data->terms_conditions
                ? str_replace(
                    $this->replace_key,
                    $replace_key_value,
                    $supplier_data->terms_conditions
                )
                : "")
            : "";
        // dd($supplierTerms);

        $findUser = DB::table("users as a")
            ->select(["a.name"])
            ->where("a.id", $pIMaster->first()->created_by)
            ->get();
        $userName = $findUser->first()->name??null;

        $uniquePi = array_unique(
            collect($piDetails)
                ->sortBy("order_code")
                ->pluck("order_code")
                ->toArray()
        );
        // dd($piDetails);
        $orderQty = collect($piDetails)
            ->sortBy("order_code")
            ->pluck("greige_order_qty")
            ->toArray();

        $data["piMaster"] = $pIMaster;
        $data["piDetails"] = $piDetails;
        $data["reportType"] = $reportType;
        $data["styleWash"] = $styleWash;
        $data["poNo"] = $poNo;
        $data["supplierTerms"] = $supplierTerms;


        $data["userName"] = $userName;
        $data["garment_exfactory_date"] = $garment_exfactory_date;
        // $data['totalBooking'] = $totalBooking;
        // $data['totalPrice'] = $totalPrice;
        $data["depends_on"] = $pi_details_info->first()->depends_on ?? null;
        $data["pi_details_info"] = in_array($reportType, ["Zipper", "Hidden Zipper", 'Thread', 'D-CORE']) ? $pi_details_info : $pi_details_info->first();

        $data["uniqueBooking"] = $uniquePi;
        $data["orderQty"] = $orderQty;
        return $data;
    }

    public function cNbApproval(Request $request)
    {
        $data['type'] = 'success';
        DB::beginTransaction();
        try {
            $input = $request->only(['c_n_b_approval', 'c_n_b_comment']);
            $pi = CmPiMaster::findOrFail($request->pi_id);
            if($request->c_n_b_approval == '2'){
                $input['status'] = 2;
                DB::table('mbmcomm.return_history')->insert([
                    'master_id' => $request->pi_id,
                    'type' => 'pi',
                    'comment' => 'C&B Return - '.$request->c_n_b_comment,
                    'returned_by' => auth()->user()->id
                ]);
                // sent mail
                $sent_by = $pi->sent_by ?? null;
                if ($sent_by) {
                    $return_to = User::where('id', $sent_by)->first();
                    if ($return_to) {
                      $notification_data = [];
                      $notification_data['url'] = url('/merch/proforma_invoice/pi_report/' . $request->pi_id);
                      $notification_data['title'] = 'PI#' . $pi->pi_no . ' return from C&B ' . auth()->user()->name . ' for this reason- ' . $request->c_n_b_comment;
                      $return_to->notify((new PiReturn($notification_data))->delay(now()->addSeconds(2)));
                    }
                }
            }else{
                $respon["btn_link"] = url("commercial/import/pi/view/" . $pi->id . "?view_type=commercial_view");
                if ($pi->status == "3") {
                    $respon["btn_link"] = url("store_inventory/pi/view/" . $pi->id . "?view_type=store_view");
                }
                $respon["subject"] = "New Proforma Invoice No. $pi->pi_no";
                $respon['body'] = 'This is to inform you that a new Proforma Invoice No. <b>"' . $pi->pi_no . '"</b> has been sent by <b>' . auth()->user()->name . '</b>.';
                $users = User::permission("PI Created Notification")->get();
                if ($pi->status == "3") {
                    $users = User::permission("PI Receive Notification")->get();
                }
                if (!$users->isEmpty()) {
                    foreach ($users as $user) {
                        $user->notify(
                            (new NotifyWithEmail($respon))->delay(
                                now()->addSeconds(2)
                            )
                        );
                    }
                }
            }
            $pi->update($input);
            DB::commit();
            $data['message'] = 'Successfully Receive your comment';
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }
        return $data;
    }
    public function downloadAmendLcFiles($id)
    {

        $fileName =  DB::table('cm_pi_master')->where('id', $id)->first()->lc_amend_path ?? '';
        if (File::exists(public_path($fileName))) {
            return response()->download(public_path($fileName));
        }
        toastr()->error('File not Found');
        return back();
    }

    public function piReview()
    {
        $new_pi = auth()->user()->can("New PI");
        $edit_pi = auth()->user()->can("Edit PI");
        $view_sales_contract = auth()->user()->can("View Sales Contract");
        $send_to_commercial_or_store = auth()->user()->canany(["Send to Commercial", "Send to Commercial Or Store"]);
        $view_booking = auth()->user()->can("View Booking");
        $order_list = auth()->user()->can("Order List");
        $delete_pi = auth()->user()->can("Delete PI");
        $edit_block_pi = auth()->user()->can("Edit Block PI");
        $import_child_info = DB::table("mbmcomm.import_child as i")->select('cm_pi_master_id')->get()->keyBy('cm_pi_master_id');
        $shipmode = collect(ship_mode_by_id())->pluck('shipping_mode_name', 'id');
        $unit_list = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $buyer_list = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
        $suppliers = collect(supplier_by_id())->where('status', 1)->pluck('sup_name', 'sup_id');
        $users = DB::table('users')->pluck('name','id');
        $super_admin = auth()->user()->hasRole("Super Admin");
        $user_id = auth()->user()->id;
        return view("merch.proforma_invoice.pi_list_review", compact('shipmode','suppliers','buyer_list', 'unit_list','import_child_info','send_to_commercial_or_store', 'new_pi','edit_pi','view_sales_contract','view_booking','order_list','delete_pi','edit_block_pi','users','super_admin','user_id'));
    }

    public function getPIListReveiwData(Request $request)
    {
        $users = DB::table('users')->pluck('name','id');
        $query = DB::table("cm_pi_master as a")
            ->select(
                "a.id",
                "a.pi_type",
                "a.pi_no",
                "a.mr_supplier_sup_id",
                "a.mr_buyer_b_id",
                "a.total_pi_qty",
                "a.total_pi_value",
                "a.pi_category",
                "a.pi_date",
                "a.status",
                "a.create_status",
                "a.sent_date",
                "a.btb_status",
                "a.block_status",
                "a.approval",
                "a.block_remaining_value",
                // "csc.lc_contract_no",
                "a.c_n_b_approval",
                "a.c_n_b_comment",
                "a.ship_mode",
                "a.lc_amend_path",
                "mbm.mr_booking_id as booking_no",
                "a.tt_foc_type",
                "a.tt_approval_status",
                "a.tt_payment_type",
                "a.booking_master_id",
                "a.created_by",
                'a.review_status',
                'a.unit_id',
                DB::raw('group_concat(pd.comment SEPARATOR ", ") as comments'),
                DB::raw("DATE_FORMAT(a.created_at, '%Y-%m-%d') as created_date")
            )
            ->leftJoin("mr_booking_masters as mbm", "a.booking_master_id", "mbm.id")
            ->leftJoin("cm_pi_details as pd", "a.id", "pd.pi_id")
            // ->leftJoin("cm_sales_contract as csc", "a.contract_id", "csc.id")
            ->orderBy("a.id", "DESC")
            ->whereIn('a.unit_id', auth()->user()->unit_permissions())
            ->where('pd.mr_cat_item_mcat_id', 1)
            ->where('a.tt_foc_type', 0)
            ->whereIn('a.status', [1,3])
            ->when($request->filled('search'), function ($q) use ($request, $users) {
                $value = $request->search;
                $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
                $filteredBuyerIds = $buyerList->filter(function ($shortname) use ($value) {
                    return stripos($shortname, $value) !== false;
                })->keys()->toArray();
                $unitList = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
                $filteredUnitIds = $unitList->filter(function ($shortname) use ($value) {
                    return stripos($shortname, $value) !== false;
                })->keys()->toArray();
                $filteredUserIds = $users->filter(function ($shortname) use ($value) {
                    return stripos($shortname, $value) !== false;
                })->keys()->toArray();

                $q->where('a.pi_no', 'like', "%{$value}%")
                // ->orWhere('csc.lc_contract_no', 'like', "%{$value}%")
                ->orWhere('mbm.mr_booking_id', 'like', "%{$value}%")
                ->orWhereIn('a.mr_buyer_b_id', $filteredBuyerIds)
                ->orWhereIn('a.unit_id', $filteredUnitIds)
                ->orWhereIn('a.created_by', $filteredUserIds);
            })
            ->when($request->filled('filter'), function ($q) use ($request,$users) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'pi_no':
                                    $q->where('a.pi_no', 'like', "%{$value}%");
                                    break;
                                case 'booking_no':
                                    $q->where('mbm.mr_booking_id', 'like', "%{$value}%");
                                    break;
                                case 'creator':
                                    $filteredUserIds = $users->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('a.created_by', $filteredUserIds);
                                    break;
                                case 'unit_id':
                                    $unitList = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
                                    $filteredUnitIds = $unitList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('a.unit_id', $filteredUnitIds);
                                    break;
                                case 'mr_buyer_b_id':
                                    $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
                                    $filteredBuyerIds = $buyerList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('a.mr_buyer_b_id', $filteredBuyerIds);
                                    break;
                                case 'mr_supplier_sup_id':
                                    $supplierList = collect(supplier_by_id())->pluck('sup_name', 'sup_id');
                                    $filteredSupplierIds = $supplierList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('a.mr_supplier_sup_id', $filteredSupplierIds);
                                    break;
                                case 'block_status':
                                    if($value == 'Block PI'){
                                        $q->where('a.block_status', "1");
                                    }else if($value == 'RTGS PI'){
                                        $q->where('a.tt_foc_type', "3");
                                    }else if($value == 'TT PI'){
                                        $q->where('a.tt_foc_type', "1");
                                    }else if($value == 'TT FOC PI'){
                                        $q->where('a.tt_foc_type', "2");
                                    }else if($value == 'Chemical PI'){
                                        $q->where('a.pi_type', "2");
                                    }else if($value == 'Machinery PI'){
                                        $q->where('a.pi_type', "3");
                                    }else if($value == 'Direct PI'){
                                        $q->where('a.pi_type', "1");
                                    } else if ($value == 'Regular PI') {
                                        $q->whereNotIn('a.pi_type', ["1", "2", "3"])
                                          ->whereNotIn('a.tt_foc_type', ["1", "2", "3"])
                                          ->where('a.block_status', "!=", "1");
                                    }
                                    break;
                                case 'status':
                                    if ($value == 'Pending') {
                                        $q->where('a.status', '0');
                                    }else if($value == 'Pending for Approval'){
                                        $q->where('a.block_status', "1")->where('a.approval', "0");
                                    }else if($value == 'Rejected'){
                                        $q->where('a.block_status', "1")->where('a.approval', "2");
                                    }else if($value == 'Approval Pending'){
                                        $q->where(function($query) {
                                            $query->where('a.status', "1")
                                                  ->whereIn('a.tt_foc_type', ['1','3'])
                                                  ->where('a.tt_approval_status','0');
                                        })->orWhere(function($query) {
                                            $query->where('a.status', "6")
                                                  ->whereIn('a.tt_foc_type', [1,3])
                                                  ->where('tt_approval_status', '0');
                                        });
                                    }else if($value == 'Approval Rejected'){
                                        $q->where('a.status', "1")->whereIn('a.tt_foc_type', ['1','3'])->where('a.tt_approval_status','2');
                                    }else if($value == 'C&B Pending'){
                                        $q->where('a.status', "0")->where('a.c_n_b_approval','0');
                                    }else if($value == 'Sent Commercial'){
                                        $q->where(function($query) {
                                            $query->where('a.status', "1")
                                                  ->whereNotIn('a.tt_foc_type', ['1','3'])
                                                  ->where('c_n_b_approval', '!=', '0');
                                        })->orWhere(function($query) {
                                            $query->where('a.status', "6")
                                                  ->whereNotIn('a.tt_foc_type', ['1','3'])
                                                  ->where('c_n_b_approval', '!=', '0');
                                        });
                                    }else if($value == 'Back C&B'){
                                        $q->where('a.status', "2")->where('c_n_b_approval','2');
                                    }else if($value == 'Back Commercial'){
                                        $q->where('a.status', "2")->where('c_n_b_approval','!=','2');
                                    }else if($value == 'Sent Store'){
                                        $q->where('a.status', "3")->where('c_n_b_approval','!=','0');
                                    }else if($value == 'C&B Pending'){
                                        $q->where('a.status', "3")->where('c_n_b_approval','0');
                                    }else if($value == 'Back Store'){
                                        $q->where('a.status', "4");
                                    }else if($value == 'Store Received Goods'){
                                        $q->where('a.status', "5");
                                    }else if($value == 'Approval Rejected'){
                                        $q->where('a.status', "6")->whereIn('a.tt_foc_type', [1,3])->where('tt_approval_status', '2');
                                    }else if($value == 'Back Commercial'){
                                        $q->where('a.status', "7");
                                    }
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            })
            ->groupBy('a.id');

            $shipmode = collect(ship_mode_by_id())->pluck('shipping_mode_name', 'id');
            $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
            $suppliers = collect(supplier_by_id())->where('status', 1)->pluck('sup_name', 'sup_id');
            $import_child_info = DB::table("mbmcomm.import_child as i")->select('cm_pi_master_id')->get()->keyBy('cm_pi_master_id');
            $users = DB::table('users')->pluck('name','id');
            if($request->export == 'excel'){
                $filename = 'PI-List.xlsx';
                $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($suppliers, $buyerList, $shipmode, $import_child_info, $users) {
                    $status = 'Approval Pending';
                    if($row->block_status=="1"){
                        if($row->approval == "0"){
                            $status = 'Pending for Approval';
                        }elseif($row->approval == "2"){
                            $status = 'Rejected';
                        }
                    }
                    if ($row->status == '1') {
                        $status = 'Sent Commercial';
                        if(in_array($row->tt_foc_type, [1,3])){
                            if($row->tt_approval_status == "0"){
                                $status = 'Approval Pending';
                            }elseif ($row->tt_approval_status == "2") {
                                $status = 'Approval Rejected';
                            }
                        }
                        if($row->c_n_b_approval == '0'){
                            $status = 'C&B Pending';
                        }
                    } elseif ($row->status == '2') {
                        if($row->c_n_b_approval == '2'){
                            $status = 'Back C&B';
                        }else{
                            $status = 'Back Commercial';
                        }
                    } elseif ($row->status == '3') {
                        $status = 'Sent Store';
                        if($row->c_n_b_approval == '0'){
                            $status = 'C&B Pending';
                        }
                    } elseif ($row->status == '4') {
                        $status = 'Back Store';
                    } else if ($row->status == '5') {
                        $status = 'Store Received Goods';
                    } elseif ($row->status == '6') {
                        $status = 'Sent Commercial';
                        if(in_array($row->tt_foc_type, [1,3])){
                            if($row->tt_approval_status == "0"){
                                $status = 'Approval Pending';
                            }elseif ($row->tt_approval_status == "2") {
                                $status = 'Approval Rejected';
                            }
                        }
                        if($row->c_n_b_approval == '0'){
                            $status = 'C&B Pending';
                        }
                    } elseif ($row->status == '7') {
                        $status = 'Back Commercial';
                    } else {
                        $status = 'Pending';
                    }

                    $consignment_status = 'Consignment Pending';
                    if ($row->btb_status == "1") {
                        $consignment = $import_child_info[$row->id] ?? false;
                        $consignment_status = $consignment ? 'Consignment Done' : 'Consignment Pending';
                    }

                    $pi_type = 'Regular PI';
                    if($row->tt_foc_type == "1"){
                        $pi_type = 'TT PI';
                    } elseif($row->tt_foc_type == "2"){
                        $pi_type = 'TT FOC PI';
                    } elseif($row->tt_foc_type == "3"){
                        $pi_type = 'RTGS PI';
                    } elseif ($row->block_status == "1") {
                        $pi_type = 'Block PI';
                    } else {
                        if($row->pi_type == "2"){
                            $pi_type = 'Chemical PI';
                        }elseif($row->pi_type == "3"){
                            $pi_type = 'Machinery PI';
                        }elseif($row->pi_type == "4"){
                            $pi_type = 'Machinery PI';
                        }elseif($row->pi_type == "1"){
                            $pi_type = 'Direct PI';
                        }
                        $pi_type = 'Regular PI';
                    }

                    return [
                        'Buyer' => $buyerList[$row->mr_buyer_b_id] ?? "",
                        'PI No' => $row->pi_no,
                        'Booking No' => $row->booking_no,
                        'Sales Contract No' => $row->lc_contract_no,
                        'Supplier' => $suppliers[$row->mr_supplier_sup_id] ?? "",
                        'PI Qty' => $row->total_pi_qty,
                        'PI Value' => $row->total_pi_value,
                        'Category' => $row->pi_category,
                        'Ship Mode' => $shipmode[$row->ship_mode] ?? "",
                        'PI Date' => $row->pi_date,
                        'PI Sent Date' => $row->sent_date,
                        'BTB' => $row->btb_status == 1 ? 'BTB Done' : 'BTB Pending',
                        'Cons.' => $consignment_status,
                        'Status' => $status,
                        'PI Type' => $pi_type,
                        'Creator' => $users[$row->created_by] ?? ""
                    ];
                });
                // return response()->json(['download' => $filename]);
                $explodedPath = explode('/', $exportedFilePath);
                $fileName = $explodedPath[count($explodedPath) - 1];
                return response()->json(['download' => config('app.url').'/'.$fileName]);
            }
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        return new QueryBuilderBaseDataTableCollection($results);
    }
}
