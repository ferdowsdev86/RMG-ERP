<?php
namespace App\Http\Controllers\Merch\Salescontract;

use App\Http\Controllers\Controller;
use App\Models\Commercial\Bank;
use App\Models\Commercial\SalesContract;
use App\Models\Commercial\SalesContractAmend;
use App\Models\Commercial\SalesContractOrder;
use App\Models\Hr\Unit;
use App\Models\Merch\Buyer;
use App\Models\Merch\Country;
use Auth;
use DataTables;
use DB;
use Illuminate\Http\Request;
use Validator;
use App\Models\Merch\MrTnaAction;

class SalesContractController extends Controller
{
    # show form
    public function entryForm()
    {

        $buyer = Buyer::pluck('b_name', 'b_id');
        $bank = Bank::pluck('bank_name', 'id');
        //$bank=null;
        $country = Country::pluck('cnt_name', 'cnt_id');
        $unit = Unit::pluck('hr_unit_name', 'hr_unit_id');

        return view('merch.salescontract.salescontract_entry', compact('buyer', 'bank', 'unit'));
    }

    # Contract list
    public function getContractList(Request $request)
    {

        $list = 1;
        $orderList = SalesContract::where('hr_unit_id', $request->unit_id)
            ->where('mr_buyer_b_id', $request->b_id)
            ->get();
        $order = $orderList->count();
        $list = $order + $list;
        return $list;
    }

    # Order list
    public function getOrderList(Request $request)
    {

        $list = "";
        
        
            $orderList = DB::table('mr_order_entry AS m')
                ->select(
                    'm.order_code',
                    "m.order_id",
                    "m.order_qty",
                    "m.mr_style_stl_id",
                    "m.order_delivery_date",
                    "st.stl_no as style_no",
                    "b.agent_fob"
                )
                ->leftJoin('mr_order_bom_other_costing AS b', 'b.mr_order_entry_order_id', '=', 'm.order_id')
                ->leftJoin('mr_style AS st', 'st.stl_id', '=', 'm.mr_style_stl_id')
                ->where('m.mr_buyer_b_id', $request->buyer_id)
                ->where('m.unit_id', $request->unit_id)
                ->whereNotIn('m.order_id', DB::table('cm_sales_contract_order')->pluck('mr_order_entry_order_id'))
                ->where('m.order_qty', '>', 0)
                ->get();

       
        
        $list = view('merch.salescontract.sales_contract_order_list', compact('orderList'))->render();
        return $list;
    }

    # Order list
    public function getOrderListForAmendment(Request $request)
    {

        $pre_amended_order = DB::table('cm_sales_contract AS sc')
            ->leftJoin('cm_sales_contract_order AS sco', 'sco.cm_sales_contract_id', 'sc.id')
            ->where('sco.cm_sales_contract_id', '=', $request->sales_contract_id)
            ->pluck('sco.mr_order_entry_order_id')
            ->toArray();
        // dd($pre_amended_order);

        $list = "";

        $orderList = DB::table('mr_order_entry AS m')
            ->select(
                "m.order_code",
                "m.order_id",
                "m.order_qty",
                "m.mr_style_stl_id",
                "m.order_delivery_date",
                "st.stl_no as style_no",
                "b.agent_fob"
            )
            ->leftJoin('mr_order_bom_other_costing AS b', 'b.mr_order_entry_order_id', '=', 'm.order_id')
            ->leftJoin('mr_style AS st', 'st.stl_id', '=', 'm.mr_style_stl_id')
            ->where('m.mr_buyer_b_id', $request->buyer_id)
            ->where('m.unit_id', $request->unit_id)
            ->whereNotIn('m.order_id', $pre_amended_order)
            ->get();

        // dd($orderList);

        $list = '<table class="table table-responsive table-bordered table-striped">
                      <thead>
                        <th class="">
                         Order No
                        </th>
                        <th class="">
                          Style
                        </th>
                        <th class="">
                          Order Qty
                        </th>
                        <th class="">
                        Order Delivary Date
                        </th>
                      </thead>
                      <tbody>
            ';
        foreach ($orderList as $value) {
            $po_last_date = DB::table("mr_purchase_order")
                ->where('mr_order_entry_order_id', $value->order_id)
                ->orderBy('po_ex_fty', "DESC")
                ->pluck('po_ex_fty')
                ->first();

            $list .= '<tr>
                          <td>
                            <input name="selected_item[]" type="checkbox" value="' . $value->order_id . '" class="ace col-sm-2 checkbox-input">
                            <span class="lbl">&nbsp;&nbsp;' . $value->order_code . '</span>
                            <input type="hidden" class="qty" value="' . $value->order_qty . '">
                            <input type="hidden" class="fob" value="' . $value->agent_fob . '">
                            <input type="hidden" class="ord_del_date" value="' . $value->order_delivery_date . '">
                            <input type="hidden" class="po_del_date" value="' . $po_last_date . '">
                          </td>
                          <td>
                            <span class="lbl">' . $value->style_no . '</span>
                          </td>
                          <td>
                            <span class="lbl">' . $value->order_qty . '</span>
                          </td>
                          <td>
                             <span class="lbl">' . $value->order_delivery_date . '</span>
                          </td>

                        </tr>';

        }
        $list .= '</tbody>
                     </table>';

        // dd($list);
        return $list;


        $list = "";
        
        
            $orderList = DB::table('mr_order_entry AS m')
                ->select(
                    'm.order_code',
                    "m.order_id",
                    "m.order_qty",
                    "m.mr_style_stl_id",
                    "m.order_delivery_date",
                    "st.stl_no as style_no",
                    "b.agent_fob"
                )
                ->leftJoin('mr_order_bom_other_costing AS b', 'b.mr_order_entry_order_id', '=', 'm.order_id')
                ->leftJoin('mr_style AS st', 'st.stl_id', '=', 'm.mr_style_stl_id')
                ->where('m.mr_buyer_b_id', $request->buyer_id)
                ->where('m.unit_id', $request->unit_id)
                ->whereNotIn('m.order_id', DB::table('cm_sales_contract_order')->pluck('mr_order_entry_order_id'))
                ->where('m.order_qty', '>', 0)
                ->get();


    }

    # Sales Store
    public function salesStore(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'buyer' => 'required|max:11',
            'unit' => 'required|max:11',
            'contract_no' => 'required|max:45',
            'exlc_contract_no' => 'required|max:45',
            'contract_value' => 'required|max:45',
        ]);

        if ($validator->fails()) {
            return back()
                ->withInput()
                ->with('error', "Incorrect Input!");
        } else {
            $checkExisting = SalesContract::where('mr_buyer_b_id', $request->buyer)
                ->where('hr_unit_id', $request->unit)
                ->where('contract_no_by', $request->contract_no)
                ->where('lc_contract_no', $request->exlc_contract_no)
                ->where('lc_contract_type', $request->lctype)
                ->where('initial_value', $request->initial_value)
                ->where('currency_type', $request->currency)
                ->where('btb_bank_id', $request->btb_bank_id)
                ->where('remarks', $request->remarks)
                ->where('lc_open_bank_id', $request->lc_open_bank_id)
                ->exists();
                
            if ($checkExisting == false) {
                DB::beginTransaction();
                try {
                    $newsales = new SalesContract();
                    $newsales->mr_buyer_b_id = $request->buyer;
                    $newsales->hr_unit_id = $request->unit;
                    $newsales->contract_no_by = $request->contract_no;
                    $newsales->lc_contract_no = $request->exlc_contract_no;
                    $newsales->lc_contract_type = $request->lctype;
                    $newsales->initial_value = $request->initial_value;
                    $newsales->currency_type = $request->currency;
                    $newsales->btb_bank_id = $request->btb_bank;
                    $newsales->remarks = $request->remark;
                    $newsales->lc_open_bank_id = $request->lc_bank;

                    $newsales->save();
                    
                    $last_id = $newsales->id;
                    $last_sales_id = $last_id;
                    $last_id = SalesContractAmend::insertGetId([
                        'amend_no' => 0,
                        'elc_amend_date' => $request->elc_date,
                        'contract_qty' => $request->contract_qty,
                        'contract_value' => $request->contract_value,
                        'expire_date' => $request->exp_date,
                        'cm_sales_contract_id' => $last_id,
                    ]);
					// dd(sizeof($request->order_id));
                    if (!empty($request->order_id)) {
                        
                        if ($request->new_fob) {
                            
                            for ($i = 0; $i < sizeof($request->order_id); $i++) {
                                SalesContractOrder::insert([
                                    'cm_sales_contract_id' => $last_sales_id,
                                    'mr_order_entry_order_id' => $request->order_id[$i],
                                    'contract_fob' => ($request->new_fob[$i] != null) ? $request->new_fob[$i] : 0,
                                    'contract_value' => ($request->new_order_value[$i] != null) ? $request->new_order_value[$i] : 0,
                                    'cm_sales_contract_amend_id' => $last_id,
                                ]);
								MrTnaAction::where([
									'tna_action_id'=>$request->order_id[$i],'tna_action_type'=>2,'mr_tna_library_id'=>11
								])->update([
									'tna_action_date' => date('Y-m-d'),
									// 'data' => json_encode($data),
									'status' => 1,
									'updated_by' => auth()->user()->id,
									'updated_at' => date('Y-m-d H:i:s')
								]);
                            }
							
                        } else {
                            // dd($request->all(),$request->new_fob,sizeof($request->order_id));
                            for ($i = 0; $i < sizeof($request->order_id); $i++) {
                                SalesContractOrder::insert([
                                    'cm_sales_contract_id' => $last_sales_id,
                                    'mr_order_entry_order_id' => $request->order_id[$i],
                                    'contract_fob' => ($request->fob[$i] != null) ? $request->fob[$i] : 0,
                                    'contract_value' => ($request->order_value[$i] != null) ? $request->order_value[$i] : 0,
                                    'cm_sales_contract_amend_id' => $last_id,
                                ]);
								MrTnaAction::where([
									'tna_action_id'=>$request->order_id[$i],'tna_action_type'=>2,'mr_tna_library_id'=>11
								])->update([
									'tna_action_date' => date('Y-m-d'),
									// 'data' => json_encode($data),
									'status' => 1,
									'updated_by' => auth()->user()->id,
									'updated_at' => date('Y-m-d H:i:s')
								]);
                            }

                        }

                    }

                    DB::commit();
                    $this->logFileWrite("Commercial Sales Contract Saved", $last_sales_id); //log entry
                    toastr()->success('Contract Sales Saved Successfully!!');
                    return redirect('merch/sales_contract/sales_contract_view/' . $last_sales_id);

                } catch (\Exception $e) {
                    DB::rollback();
                    $msg = $e->getMessage();
                    return back()
                        ->with('error', $msg);

                }
            } else {
                return back()
                    ->with('error', "Same Sales Contract already exists!!");
            }
        }
    }

    # Contract Sales list
    public function salesContractList()
    {

        $buyer = Buyer::pluck('b_name', 'b_id');
        $bank = Bank::pluck('bank_name', 'id');
        $country = Country::pluck('cnt_name', 'cnt_id');
        $unit = Unit::pluck('hr_unit_name', 'hr_unit_id');

        return view('merch.salescontract.salescontract_list', compact('buyer', 'bank', 'unit'));
    }

    # Contract Sales Data
    public function getData()
    {
        if (auth()->user()->hasRole('merchandiser')) {
            $lead_associateId[] = auth()->user()->associate_id;
            $team_members = DB::table('hr_as_basic_info as b')
                ->where('associate_id', auth()->user()->associate_id)
                ->leftJoin('mr_excecutive_team', 'b.as_id', 'mr_excecutive_team.team_lead_id')
                ->leftJoin('mr_excecutive_team_members', 'mr_excecutive_team.id', 'mr_excecutive_team_members.mr_excecutive_team_id')
                ->pluck('member_id');
            $team_members_associateId = DB::table('hr_as_basic_info as b')
                ->whereIn('as_id', $team_members)
                ->pluck('associate_id');
            $team = array_merge($team_members_associateId->toArray(), $lead_associateId);
            //dd($team);exit;
        } elseif (auth()->user()->hasRole('merchandising_executive')) {
            $executive_associateId[] = auth()->user()->associate_id;

            $teamid = DB::table('hr_as_basic_info as b')
                ->where('associate_id', auth()->user()->associate_id)
                ->leftJoin('mr_excecutive_team_members', 'b.as_id', 'mr_excecutive_team_members.member_id')
                ->pluck('mr_excecutive_team_id');
            $team_lead = DB::table('mr_excecutive_team')
                ->whereIn('id', $teamid)
                ->leftJoin('hr_as_basic_info as b', 'mr_excecutive_team.team_lead_id', 'b.as_id')
                ->pluck('associate_id');
            $team_members_associateId = DB::table('mr_excecutive_team_members')
                ->whereIn('mr_excecutive_team_id', $teamid)
                ->leftJoin('hr_as_basic_info as b', 'mr_excecutive_team_members.member_id', 'b.as_id')
                ->pluck('associate_id');
            //dd($team_members_associateId);exit;
            $team = array_merge($team_members_associateId->toArray(), $team_lead->toArray());
            //dd($team);exit;

        } else {
            $team = [];
        }

        if (!empty($team)) {
            DB::statement(DB::raw('set @serial_no=0'));
            $data = DB::table('cm_sales_contract AS co')
                ->select(
                    DB::raw('@serial_no := @serial_no + 1 AS serial_no'),
                    "co.*",
                    "b.b_name",
                    "u.hr_unit_name"
                )
                ->leftJoin('mr_buyer AS b', 'b.b_id', '=', 'co.mr_buyer_b_id')
                ->leftJoin('hr_unit AS u', 'u.hr_unit_id', '=', 'co.hr_unit_id')
                ->leftJoin('cm_sales_contract_order AS sordr', 'co.id', '=', 'sordr.cm_sales_contract_id')
                ->leftJoin('mr_order_entry', 'sordr.mr_order_entry_order_id', 'mr_order_entry.order_id')
                ->whereIn('mr_order_entry.created_by', $team)
                ->orderBy('co.id', 'desc')
                ->groupBy('co.id')
                ->get();

        } else {
            DB::statement(DB::raw('set @serial_no=0'));
            $data = DB::table('cm_sales_contract AS co')
                ->select(
                    DB::raw('@serial_no := @serial_no + 1 AS serial_no'),
                    "co.*",
                    "b.b_name",
                    "u.hr_unit_name"
                )
                ->leftJoin('mr_buyer AS b', 'b.b_id', '=', 'co.mr_buyer_b_id')
                ->leftJoin('hr_unit AS u', 'u.hr_unit_id', '=', 'co.hr_unit_id')
                ->leftJoin('cm_sales_contract_order AS sordr', 'co.id', '=', 'sordr.cm_sales_contract_id')
                ->leftJoin('mr_order_entry', 'sordr.mr_order_entry_order_id', 'mr_order_entry.order_id')

                ->orderBy('co.id', 'desc')
                ->groupBy('co.id')
                ->get();

        }

        return DataTables::of($data)

            ->addColumn('contract_qty', function ($data) {

                return SalesContractAmend::where('cm_sales_contract_id', $data->id)
                    ->value(DB::raw("SUM(contract_qty)"));

            })
            ->addColumn('elc_date', function ($data) {
                return SalesContractAmend::where('cm_sales_contract_id', $data->id)
                    ->value(DB::raw("max(elc_amend_date)"));
            })
            ->addColumn('action', function ($data) {
                $return = " <center><div class=\"btn-group \">

											<a type=\"button\"  data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"true\" title=\"Action\">
											<i class=\"las la-cog icon-action action-icon-group\"></i>
											</a>


										<div class=\"dropdown-menu \">


											<a href=" . url('merch/sales_contract/sales_contract_view/' . $data->id) . " class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"View\">
											<center><i class=\"ace-icon fa fa-eye icon-color-bom\"></i></center>

											</a>
											
											<a href=" . url('merch/sales_contract/sales_contract_report/' . $data->id) . " class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Report\">
											<center><i class=\"ace-icon fa fa-file icon-color-bom\"></i></center>

											</a>
											<a href=" . url('merch/sales_contract/amendment/' . $data->id) . " class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Amend\">
											<center><i class=\"ace-icon fa fa-pencil icon-color-costing\"></i></center>

											</a>
											<a href=" . url('merch/sales_contract/sales_contract_delete/' . $data->id) . " class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Delete\">
											<center><i class=\"ace-icon fa fa-trash icon-color-delete\"></i></center>

											</a>

										</div>

									</div></center>";

                // <a href=".url('merch/sample/sample_requisition_edit/'.$data->mr_booking_id)." class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Edit\">
                // <center><i class=\"ace-icon fa fa-pencil icon-color-edit\"></i></center>

                // </a>
                return $return;
            })
            ->rawColumns([
                'serial_no',
                'action',
                'contract_qty',
                'elc_date',
            ])
            ->toJson();
    }

    # Edit form
    public function edit($id)
    {

        $buyer = Buyer::pluck('b_name', 'b_id');
        $bank = Bank::pluck('bank_name', 'id');
        $country = Country::pluck('cnt_name', 'cnt_id');
        $unit = Unit::pluck('hr_unit_name', 'hr_unit_id');
        $sales = SalesContract::where('id', $id)->first();
        // dd($sales);

        $amend = SalesContractAmend::where('cm_sales_contract_id', $id)
            ->where('amend_no', 0)
            ->first();
        // dd($amend);
        $sales_order = DB::table('cm_sales_contract_order AS co')
            ->select([
                "co.*",
                "m.order_code",
                "m.order_id",
                "m.order_qty",
                "m.order_delivery_date",
                "b.agent_fob",
            ])
            ->leftJoin('mr_order_entry AS m', 'm.order_id', '=', 'co.mr_order_entry_order_id')
            ->leftJoin('mr_order_bom_other_costing AS b', 'b.mr_order_entry_order_id', '=', 'm.order_id')
            ->where('co.cm_sales_contract_amend_id', $amend->id)
            ->get();
        foreach ($sales_order as $sales_con) {
            $sales_con->po_delivery_date = DB::table("mr_purchase_order")
                ->where('mr_order_entry_order_id', $sales_con->mr_order_entry_order_id)
                ->orderBy('po_ex_fty', "DESC")
                ->pluck('po_ex_fty')
                ->first();

        }

        $orderLists = DB::table('cm_sales_contract_order AS sco')
            ->select(
                "sco.*",
                "o.order_code",
                "o.order_id",
                "o.order_qty",
                "b.agent_fob",
                "st.stl_no as style_no",
                "o.order_delivery_date"
            )
            ->leftJoin('mr_order_entry AS o', 'o.order_id', 'sco.mr_order_entry_order_id')
            ->leftJoin('mr_order_bom_other_costing AS b', 'b.mr_order_entry_order_id', '=', 'sco.mr_order_entry_order_id')
            ->leftJoin('mr_style AS st', 'st.stl_id', '=', 'o.mr_style_stl_id')
            ->where('sco.cm_sales_contract_amend_id', $amend->id)
            ->get();
        foreach ($orderLists as $eachOrder) {
            $eachOrder->po_delivery_date = DB::table("mr_purchase_order")
                ->where('mr_order_entry_order_id', $eachOrder->order_id)
                ->orderBy('po_ex_fty', "DESC")
                ->pluck('po_ex_fty')
                ->first();

        }

        // dd($orderLists);

        return view('merch.salescontract.salescontract_edit', compact('buyer', 'bank', 'unit', 'sales', 'amend', 'sales_order', 'orderLists'));
    }

    public function view1($id)
    {
        $buyer = Buyer::pluck('b_name', 'b_id');
        $country = Country::pluck('cnt_name', 'cnt_id');
        $unit = Unit::pluck('hr_unit_name', 'hr_unit_id');
        $sales = SalesContract::where('id', $id)->first();
        // dd($sales);

        $amend = SalesContractAmend::where('cm_sales_contract_id', $id)
            ->where('amend_no', 0)
            ->first();
        // dd($amend);
        $sales_order = DB::table('cm_sales_contract_order AS co')
            ->select([
                "co.*",
                "m.order_code",
                "m.order_id",
                "m.order_qty",
                "m.order_delivery_date",
                "b.agent_fob",
            ])
            ->leftJoin('mr_order_entry AS m', 'm.order_id', '=', 'co.mr_order_entry_order_id')
            ->leftJoin('mr_order_bom_other_costing AS b', 'b.mr_order_entry_order_id', '=', 'm.order_id')
            ->where('co.cm_sales_contract_amend_id', $amend->id)
            ->get();
        

        // dd($orderLists);

        return view('merch.salescontract.salesContractView', compact('buyer', 'unit', 'sales', 'amend', 'sales_order'));
    }

    public function view($id)
    {
        $buyer = Buyer::pluck('b_name', 'b_id');
        $country = Country::pluck('cnt_name', 'cnt_id');
        $unit = Unit::pluck('hr_unit_name', 'hr_unit_id');
        $sales = SalesContract::where('id', $id)->first();
        //  dd($sales);

        $amend = SalesContractAmend::where('cm_sales_contract_id', $id)
            ->get()->keyBy('id');
        $total_qty = collect($amend)->sum('contract_qty');
        $total_value = collect($amend)->sum('contract_value');

        $sales_order = DB::table('cm_sales_contract_order AS co')
            ->select([
                "co.*",
                "m.order_code",
                "m.order_id",
                "m.order_qty",
                "m.order_delivery_date",
                "b.agent_fob",
            ])
            ->leftJoin('mr_order_entry AS m', 'm.order_id', '=', 'co.mr_order_entry_order_id')
            ->leftJoin('mr_order_bom_other_costing AS b', 'b.mr_order_entry_order_id', '=', 'm.order_id')

            ->orderBy('co.cm_sales_contract_amend_id', 'ASC')
            ->get()
            ->groupBy('cm_sales_contract_amend_id');
            
        $amendData = collect($amend)->map(function($q, $k)use($sales_order){
            $q->details = $sales_order[$q->id]??[];
            return $q;
        });


        // dd($amendData);

        return view('merch.salescontract.salesContractView', compact('buyer', 'unit', 'sales', 'amend', 'sales_order','amendData','total_qty','total_value'));
    }

    # Sales Update action
    public function salesUpdate(Request $request)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'exlc_contract_no' => 'required|max:45',
            'contract_qty' => 'required|max:45',
            'contract_value' => 'required|max:45',
        ]);

        if ($validator->fails()) {
            return back()
                ->withInput()
                ->with('error', "Incorrect Input!");
        } else {
            DB::beginTransaction();
            try {

                $last_id = $request->con_id;
                $last_sales_id = $request->con_id;
                SalesContract::where('id', $request->con_id)->update([
                    'lc_contract_type' => $request->lctype,
                    'initial_value' => $request->initial_value,
                    'currency_type' => $request->currency,
                    'btb_bank_id' => $request->btb_bank,
                    'remarks' => $request->remark,
                    'lc_open_bank_id' => $request->lc_bank,
                ]);

                SalesContractAmend::where('cm_sales_contract_id', $last_id)
                    ->where('amend_no', 0)
                    ->update([
                        'elc_amend_date' => $request->elc_date,
                        'contract_qty' => $request->contract_qty,
                        'contract_value' => $request->contract_value,
                        'expire_date' => $request->exp_date,
                    ]);
                $last_id = SalesContractAmend::where('cm_sales_contract_id', $last_id)
                    ->where('amend_no', 0)
                    ->pluck('id')
                    ->first();

                SalesContractOrder::where('cm_sales_contract_amend_id', $last_id)->delete();

                if (!empty($request->order_id)) {

                    if ($request->new_fob) {
                        for ($i = 0; $i < sizeof($request->order_id); $i++) {
                            SalesContractOrder::insert([
                                'cm_sales_contract_id' => $last_sales_id,
                                'mr_order_entry_order_id' => $request->order_id[$i],
                                'contract_fob' => ($request->new_fob[$i] != null) ? $request->new_fob[$i] : 0,
                                'contract_value' => ($request->new_order_value[$i] != null) ? $request->new_order_value[$i] : 0,
                                'cm_sales_contract_amend_id' => $last_id,
                            ]);
                        }
                    } else {
                        for ($i = 0; $i < sizeof($request->order_id); $i++) {
                            SalesContractOrder::insert([
                                'cm_sales_contract_id' => $last_sales_id,
                                'mr_order_entry_order_id' => $request->order_id[$i],
                                'contract_fob' => ($request->fob[$i] != null) ? $request->fob[$i] : 0,
                                'contract_value' => ($request->order_value[$i] != null) ? $request->order_value[$i] : 0,
                                'cm_sales_contract_amend_id' => $last_id,
                            ]);
                        }
                    }

                }

                DB::commit();

                $this->logFileWrite("Commercial-> Sales Contract Updated", $request->con_id);
                return back()
                    ->with('success', "Contract Sales Updated Successfully !!!");

            } catch (\Exception $e) {
                DB::rollback();
                $msg = $e->getMessage();
                return back()
                    ->withInput()
                    ->with('error', $msg);
            }
        }
    }

    public function salesDelete($id)
    {

        SalesContract::where('id', $id)->delete();
        SalesContractAmend::where('cm_sales_contract_id', $id)->delete();
        SalesContractOrder::where('cm_sales_contract_id', $id)->delete();

        $this->logFileWrite("Commercial-> Sales Contract Deleted", $id);
        toastr()->error('Successfully delete record');
        return back();
    }

    //Amendment Form
    public function amendmentForm($id)
    {
        $buyer = Buyer::pluck('b_name', 'b_id');
        $country = Country::pluck('cnt_name', 'cnt_id');
        $bank = Bank::pluck('bank_name', 'id');
        $unit = Unit::pluck('hr_unit_name', 'hr_unit_id');
        $sales = SalesContract::where('id', $id)->first();
        //  dd($sales);

        $amend = SalesContractAmend::where('cm_sales_contract_id', $id)
            ->get()->keyBy('id');
        $total_qty = collect($amend)->sum('contract_qty');
        $total_value = collect($amend)->sum('contract_value');

        $sales_order = DB::table('cm_sales_contract_order AS co')
            ->select([
                "co.*",
                "m.order_code",
                "m.order_id",
                "m.order_qty",
                "m.order_delivery_date",
                "b.agent_fob",
            ])
            ->leftJoin('mr_order_entry AS m', 'm.order_id', '=', 'co.mr_order_entry_order_id')
            ->leftJoin('mr_order_bom_other_costing AS b', 'b.mr_order_entry_order_id', '=', 'm.order_id')

            ->orderBy('co.cm_sales_contract_amend_id', 'ASC')
            ->get()
            ->groupBy('cm_sales_contract_amend_id');
            
        $amendData = collect($amend)->map(function($q, $k)use($sales_order){
            $q->details = $sales_order[$q->id]??[];
            return $q;
        });

        return view('merch.salescontract.salescontract_amend_old', compact('buyer', 'bank', 'unit', 'sales', 'amend', 'amendData','total_qty','total_value'));
    }

    public function amendmentForm2($id)
    {
        $buyer = Buyer::pluck('b_name', 'b_id');
        $bank = Bank::pluck('bank_name', 'id');
        $country = Country::pluck('cnt_name', 'cnt_id');
        $unit = Unit::pluck('hr_unit_name', 'hr_unit_id');
        $sales = SalesContract::where('id', $id)->first();
        // dd($sales);

        $amend = SalesContractAmend::where('cm_sales_contract_id', $id)
            ->where('amend_no', 0)
            ->first();
        // dd($amend);
        $sales_order = DB::table('cm_sales_contract_order AS co')
            ->select([
                "co.*",
                "m.order_code",
                "m.order_id",
                "m.order_qty",
                "m.order_delivery_date",
                "b.agent_fob",
            ])
            ->leftJoin('mr_order_entry AS m', 'm.order_id', '=', 'co.mr_order_entry_order_id')
            ->leftJoin('mr_order_bom_other_costing AS b', 'b.mr_order_entry_order_id', '=', 'm.order_id')
            ->where('co.cm_sales_contract_amend_id', $amend->id)
            ->get();
        foreach ($sales_order as $sales_con) {
            $sales_con->po_delivery_date = DB::table("mr_purchase_order")
                ->where('mr_order_entry_order_id', $sales_con->mr_order_entry_order_id)
                ->orderBy('po_ex_fty', "DESC")
                ->pluck('po_ex_fty')
                ->first();

        }

        $orderLists = DB::table('cm_sales_contract_order AS sco')
            ->select(
                "sco.*",
                "o.order_code",
                "o.order_id",
                "o.order_qty",
                "b.agent_fob",
                "st.stl_no as style_no",
                "o.order_delivery_date"
            )
            ->leftJoin('mr_order_entry AS o', 'o.order_id', 'sco.mr_order_entry_order_id')
            ->leftJoin('mr_order_bom_other_costing AS b', 'b.mr_order_entry_order_id', '=', 'sco.mr_order_entry_order_id')
            ->leftJoin('mr_style AS st', 'st.stl_id', '=', 'o.mr_style_stl_id')
            ->where('sco.cm_sales_contract_amend_id', $amend->id)
            ->get();
        foreach ($orderLists as $eachOrder) {
            $eachOrder->po_delivery_date = DB::table("mr_purchase_order")
                ->where('mr_order_entry_order_id', $eachOrder->order_id)
                ->orderBy('po_ex_fty', "DESC")
                ->pluck('po_ex_fty')
                ->first();

        }

        return view('merch.salescontract.salescontract_amend', compact('buyer', 'bank', 'unit', 'sales', 'amend', 'sales_order', 'orderLists'));
    }

    //amendment store
    public function amendmentStore(Request $request)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'total_amend_qty' => 'required|max:45',
            'total_amend_value' => 'required|max:45',
            // 'con_id' => 'required|max:11',
        ]);

        if ($validator->fails()) {
            return back()
                ->withInput()
                ->with('error', "Incorrect Input!");
        } else {
            //  dd($request->all());
            DB::beginTransaction();
            try {

                if(isset($request->is_amend) && $request->is_amend == 1){
                    $previous_amend_no = SalesContractAmend::where('cm_sales_contract_id', $request->con_id)
                        ->value(DB::raw('max(amend_no)'));
                    $amend = new SalesContractAmend();

                    $amend->amend_no = $previous_amend_no + 1;
                    $amend->elc_amend_date = date('Y-m-d');
                    $amend->contract_qty = $request->total_amend_qty;
                    $amend->contract_value = $request->total_amend_value;
                    $amend->cm_sales_contract_id = $request->con_id;
                    $amend->expire_date = $request->exp_date;
                    $amend->created_by = auth()->user()->id;

                    $amend->save();
                    $last_id = $amend->id;
                    if (!empty($request->order_id)) {

                        for ($i = 0; $i < sizeof($request->order_id); $i++) {
                            SalesContractOrder::insert([
                                'cm_sales_contract_id' => $request->con_id,
                                'mr_order_entry_order_id' => $request->order_id[$i],
                                'contract_fob' => ($request->fob[$i] != null) ? $request->fob[$i] : 0,
                                'contract_value' => ($request->order_value[$i] != null) ? $request->order_value[$i] : 0,
                                'cm_sales_contract_amend_id' => $last_id,
                            ]);
                            
                        }
                    }

                    
                    $this->logFileWrite("Sales Contract Amendment Saved", $request->con_id); //log entry
                    toastr()->success('Amendment Add Successfully');

                }else{

                    $prev_amend = SalesContractAmend::where('id', $request->amendment_id)->first();
                    $prev_amend_qty = $prev_amend->contract_qty; 
                    $prev_amend_value =$prev_amend->contract_value;
                    $amend_qty =  $prev_amend->contract_qty + $request->total_amend_qty;
                    $amend_value =  $prev_amend->contract_value + $request->total_amend_value;


                    $amend = SalesContractAmend::findOrFail($request->amendment_id);
                    $amend->contract_qty = $amend_qty;
                    $amend->contract_value = $amend_value;
                    $amend->updated_by = auth()->user()->id;

                    $amend->save();
                    
                    if (!empty($request->order_id)) {

                        for ($i = 0; $i < sizeof($request->order_id); $i++) {
                            SalesContractOrder::insert([
                                'cm_sales_contract_id' => $request->con_id,
                                'mr_order_entry_order_id' => $request->order_id[$i],
                                'contract_fob' => ($request->fob[$i] != null) ? $request->fob[$i] : 0,
                                'contract_value' => ($request->order_value[$i] != null) ? $request->order_value[$i] : 0,
                                'cm_sales_contract_amend_id' => $request->amendment_id,
                            ]);
                            
                        }
                    }

                    
                    $this->logFileWrite("Sales Contract Amendment Saved", $request->con_id); //log entry
                    toastr()->success('Amendment Updated');
                    
                }

                DB::commit();
                return redirect("merch/sales_contract/sales_contract_list");

            } catch (\Exception $e) {
                DB::rollback();
                $msg = $e->getMessage();
                return back()
                    ->with('error', $msg);
            }

        }
    }

    public function salesContractReport(int $id)
    {

        $sales = SalesContract::with('mr_buyer','mr_unit')->where('id', $id)->first();

        $amend = SalesContractAmend::where('cm_sales_contract_id', $id)
            ->get()->keyBy('id');
        $sales->total_qty = collect($amend)->sum('contract_qty');
        $sales->total_value = collect($amend)->sum('contract_value');

        $sales_order = DB::table('cm_sales_contract_order AS co')
            ->select([
                "co.*",
                "m.order_code",
                "m.order_id",
                "m.order_qty",
                "m.order_delivery_date",
                "b.agent_fob",'s.stl_no','s.stl_description'
            ])
            ->leftJoin('mr_order_entry AS m', 'm.order_id', '=', 'co.mr_order_entry_order_id')
            ->leftJoin('mr_order_bom_other_costing AS b', 'b.mr_order_entry_order_id', '=', 'm.order_id')
            ->leftJoin('mr_style AS s', 'm.mr_style_stl_id', '=', 's.stl_id')
            ->orderBy('co.cm_sales_contract_amend_id', 'ASC')
            ->where('cm_sales_contract_id',$id)
            ->get();

        $sales->last_order_delivery_date = collect($sales_order)->last()->order_delivery_date;
        return view('merch/salescontract/report',compact('sales','sales_order'));
    }
}
