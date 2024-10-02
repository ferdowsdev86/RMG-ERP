<?php

namespace App\Http\Controllers\StoreInventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Notifications\Commercial\PiReturn;
use App\Models\Commercial\CmPiMaster;
use App\Notifications\Merch\NotifyWithEmail;
use App\User;
use DB, Auth;

class PiForwardingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $supplier = supplier_by_id();
            //sent merchandise to store
            $data1 = DB::table('cm_pi_master as a')
                ->leftJoin('mbmcomm.setup_shipping_mode as sm', 'a.ship_mode', '=', 'sm.id')
                ->select([
                    'a.id',
                    'a.pi_no',
                    'a.mr_supplier_sup_id',
                    'a.total_pi_qty',
                    'a.total_pi_value',
                    'a.pi_category',
                    'sm.shipping_mode_name as ship_mode',
                    'a.pi_date',
                    'a.pi_status',
                    'a.status',
                ])
                ->where('a.status', 3)
                ->where('a.c_n_b_approval', 1)
                ->orderBy('a.id', 'DESC')
                ->get()->toArraY();
            //local pi which consignment delivery date in not given
            $data2 = DB::table('cm_pi_master as a')
                ->leftJoin('mbmcomm.setup_shipping_mode as sm', 'a.ship_mode', '=', 'sm.id')
                ->leftJoin('mbmcomm.import_child as ic', 'a.id', 'ic.cm_pi_master_id')
                ->leftJoin('mbmcomm.import_master as im', 'ic.import_id', 'im.id')
                ->select([
                    'a.id',
                    'a.pi_no',
                    'a.mr_supplier_sup_id',
                    'a.total_pi_qty',
                    'a.total_pi_value',
                    'a.pi_category',
                    'sm.shipping_mode_name as ship_mode',
                    'a.pi_date',
                    'a.pi_status',
                    'a.status',
                ])
                ->where('a.status', 1)
                ->where('a.c_n_b_approval', 1)
                ->where('a.pi_category', 'Local')
                // ->where(function ($query) {
                //     $query->whereNull('ic.id')
                //         ->orWhereNull('im.delivery');
                // })
                ->orderBy('a.id', 'DESC')
                ->get()->toArraY();
            //already exist on direct gate in local pi
            $data3 = DB::table('cm_pi_master as a')
                ->join('mbm_store_inventory.direct_gate_in_child as dgi', 'a.id', 'dgi.pi_id')
                ->leftJoin('mbmcomm.setup_shipping_mode as sm', 'a.ship_mode', '=', 'sm.id')
                ->select([
                    'a.id',
                    'a.pi_no',
                    'a.mr_supplier_sup_id',
                    'a.total_pi_qty',
                    'a.total_pi_value',
                    'a.pi_category',
                    'sm.shipping_mode_name as ship_mode',
                    'a.pi_date',
                    'a.pi_status',
                    'a.status',
                ])
                ->where('a.status', 1)
                ->where('a.c_n_b_approval', 1)
                ->where('a.pi_category', 'Local')
                ->whereNotIn('a.id', collect($data2)->pluck('id'))
                ->groupBy('a.id')
                ->orderBy('a.id', 'DESC')
                ->get()->toArraY();
            $data = collect(array_merge($data1, $data2, $data3))->values();
            $piFile = DB::table('mr_file')->whereIn('subject_type', ['PI', 'PI-REVISED'])->whereIn('subject_id', $data->pluck('id'))->groupBy('subject_id')->get()->keyBy('subject_id');

            $order_ids = DB::table("cm_pi_details")
                ->select("order_id", "pi_id")
                ->whereIn('pi_id', $data->pluck('id'))
                ->get();

            $order_ids = collect($order_ids)
                ->groupBy("pi_id", true)
                ->map(function ($q) {
                    return collect($q)->first()->order_id;
                });

            $sales_contact_amend = DB::table('cm_sales_contract_amend as a')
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
                });

            $btb_child_pi = DB::table('mbmcomm.btb_child_pi')->whereIn('cm_pi_master_id', $data->pluck('id'))->get()->keyBy('cm_pi_master_id');

            $data = collect($data)->map(function ($q) use ($piFile, $order_ids, $sales_contract, $btb_child_pi, $supplier) {
                $q->supplier = $supplier[$q->mr_supplier_sup_id]->sup_name ?? null;
                $q->file_exists = false;
                if (isset($piFile[$q->id])) {
                    $q->file_exists = true;
                }
                $order_id = $order_ids[$q->id] ?? "";
                $q->sales_contract_no  = isset($sales_contract[$order_id]->lc_contract_no) ? $sales_contract[$order_id]->lc_contract_no : '';

                $q->btb_status = false;
                if (isset($btb_child_pi[$q->id])) {
                    $q->btb_status = true;
                }
                return $q;
            });
            return view('store_inventory.pi.pi_forwarding_list', compact('data'));
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return back();
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
            DB::table('cm_pi_master')->where('id', $request->selected_pi_id)->update(['status' => 4]);

            $userName = $user->name;
            // Notification
            $pi_information = DB::table('cm_pi_master')->where('id', $request->selected_pi_id)->first();
            $sent_by = $pi_information->sent_by ?? null;

            if ($sent_by) {
                $return_to = User::where('id', $sent_by)->first();
                if ($return_to) {
                    $notification_data = [];
                    $notification_data['url'] = url('/merch/proforma_invoice/pi_report/' . $request->selected_pi_id);
                    $notification_data['title'] = 'PI#' . $pi_information->pi_no . ' return from Store ' . $userName . ' for this reason- ' . $request->comment;

                    $return_to->notify((new PiReturn($notification_data))->delay(now()->addSeconds(2)));
                }
            }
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

    public function sentToCommercial(Request $request)
    {
        DB::beginTransaction();
        try {
            $id = $request->id;
            $pi_master = CmPiMaster::findOrFail($id);
            $pi_master->update([
                "status" => 1,
                "sent_by" => auth()->user()->id,
                "sent_date" => date("Y-m-d"),
            ]);
            DB::commit();
            $data["type"] = "error";
            if ($pi_master->status == 1 && !auth()->user()->hasRole('Data Entry')) {
                $data["btn_link"] = url("commercial/import/pi/view/" . $id . "?view_type=commercial_view");

                $data["subject"] = "New Proforma Invoice No. $pi_master->pi_no";
                $data['body'] = 'This is to inform you that a new Proforma Invoice No. <b>"' . $pi_master->pi_no . '"</b> has been sent by <b>' . auth()->user()->name . '</b>.';
                $users = User::permission("PI Created Notification")->get();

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
            } else {
                $data["message"] = "Failed To Transfer PI. Try Again!";
            }

            DB::commit();

            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    public function showList()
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
        $buyer_list = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
        $suppliers = collect(supplier_by_id())->where('status', 1)->pluck('sup_name', 'sup_id');
        $users = DB::table('users')->pluck('name','id');
        $super_admin = auth()->user()->hasRole("Super Admin");
        $user_id = auth()->user()->id;
        $tt_approval = DB::table('mr_common_approval as mca')
            ->join('cm_pi_master as cpm', 'mca.subject_id', '=', 'cpm.id')
            ->leftJoin('users as u', function ($join) {
                $join->on(DB::raw('FIND_IN_SET(u.id, mca.notified_id)'), '>', DB::raw('0'))->where('mca.approval_name', '!=', 'bill_approval');
            })
            ->whereIn('cpm.tt_foc_type', [1, 2, 3])
            ->whereNotNull('u.name')
            ->select('cpm.id', 'mca.approval_name', DB::raw('GROUP_CONCAT(u.name SEPARATOR ", ") as user_names'))
            ->groupBy('mca.id')
            ->pluck('user_names', 'cpm.id');
        return view("store_inventory.pi.pi_list_new", compact('shipmode','suppliers','buyer_list','import_child_info','send_to_commercial_or_store', 'new_pi','edit_pi','view_sales_contract','view_booking','order_list','delete_pi','edit_block_pi','users','super_admin','user_id','tt_approval'));
    }
}
