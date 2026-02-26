<?php
namespace App\Http\Controllers\Commercial\Export\Salescontract;

use DB;
use Auth;
use App\User;
use Validator;
use DataTables;
use ZipArchive;
use Carbon\Carbon;
use App\Models\Hr\Unit;
use App\Models\Currency;
use App\Models\Merch\Buyer;
use Illuminate\Http\Request;
use App\Models\Merch\Country;
use App\Models\GlobalSetting\Bank;
use App\Http\Controllers\Controller;
use App\Models\GlobalSetting\Branch;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Commercial\SalesContract;
use App\Models\Commercial\SalesContractAmend;
use App\Models\Commercial\SalesContractOrder;
use App\Exports\Commercial\SalesContractExport;
use App\Exports\Commercial\SalesContractViewExport;
use App\Notifications\Commercial\SalesContactReturn;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class SalesContractController extends Controller
{
    # show form
    public function entryForm()
    {

        $buyer = Buyer::pluck('b_name', 'b_id');
        $bank = Bank::pluck('bank_name', 'id');
        $country = Country::pluck('cnt_name', 'cnt_id');
        $unit = Unit::pluck('hr_unit_name', 'hr_unit_id');

        return view('commercial.export.salescontract.salescontract_entry', compact('buyer', 'bank', 'unit'));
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
            ->get();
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
                     </table>
					 ';
        $list = view('commercial.export.salescontract.salescontract_entry', compact('buyer', 'bank', 'unit'));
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
    }

    # Sales Store
    public function salesStore(Request $request)
    {
        // dd($request->all());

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
                    if (!empty($request->order_id)) {

                        for ($i = 0; $i < sizeof($request->order_id); $i++) {
                            SalesContractOrder::insert([
                                'cm_sales_contract_id' => $last_sales_id,
                                'mr_order_entry_order_id' => $request->order_id[$i],
                                'contract_fob' => ($request->new_fob[$i] != null) ? $request->new_fob[$i] : 0,
                                'contract_value' => ($request->new_order_value[$i] != null) ? $request->new_order_value[$i] : 0,
                                'cm_sales_contract_amend_id' => $last_id,
                            ]);
                        }
                    }

                    DB::commit();
                    $this->logFileWrite("Commercial-> Sales Contract Saved", $last_sales_id); //log entry

                    return back()
                        ->with('success', "Contract Sales Saved Successfully!!");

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
        if(request()->has('search_text')){
            $terms = request()->search_text;
            $qry = DB::table('cm_sales_contract')
            ->where('lc_contract_no', 'like', '%'.$terms.'%')
            ->select(
                'id',
                'file_no_id as file_id',
                'lc_contract_no as contract_no'
            )
            ->get();
            return $qry;
        }
     // $data['salesContractFile'] = DB::table('mr_file')->where('subject_type', 'sales_contract')->get()->keyBy('subject_id');
        $data['files']= DB::table('cm_file')->where('status',1)->get();
        $data['buyers']= DB::table('mr_buyer')->get();
        $data['units']= DB::table('hr_unit')->get();
        $data['banks']= DB::table('bank')->whereIn('type',[1,2])->get();


        return view('commercial.export.salescontract.salescontract_list', compact('data'));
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
                ->where('co.buyer_status', 1)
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
                ->where('co.buyer_status', 1)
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
            ->addColumn('buyer_status', function ($data) {
                return $data->buyer_status == 1 ? '<span class="label custom-label-success">Approved</span>' : '<span class="label custom-label-warning">Pending</span>';
            })
            ->addColumn('action', function ($data) {
                $return = " <center><div class=\"btn-group \">

											<a type=\"button\"  data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"true\" title=\"Action\">
											<i class=\"las la-cog icon-action action-icon-group\"></i>
											</a>


										<div class=\"dropdown-menu \">";

                if ($data->buyer_status != 1) {
                    $return .= "<a onClick='sendToCommercial($data->id)' class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Approve and Send to Commercial\">
											<center><i class=\"ace-icon fa fa-check-circle text-success\"></i></center>
											</a>";
                }
                $return .= "<a href=" . url('merch/sales_contract/sales_contract_view/' . $data->id) . " class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"View\">
											<center><i class=\"ace-icon fa fa-eye icon-color-bom\"></i></center>

											</a>

											<a href=" . url('merch/sales_contract/sales_contract_report/' . $data->id) . " class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Report\">
											<center><i class=\"ace-icon fa fa-file text-primary\"></i></center>

											</a>
											<a href=" . url('merch/sales_contract/amendment/' . $data->id) . " class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Amend\">
											<center><i class=\"ace-icon fa fa-pencil icon-color-costing\"></i></center>

											</a>


										</div>

									</div></center>";

                return $return;
            })
            ->rawColumns([
                'serial_no',
                'action',
                'contract_qty',
                'elc_date', 'buyer_status',
            ])
            ->toJson();

        // dd('hi');
        // DB::statement(DB::raw('set @serial_no=0'));
        // $data = DB::table('cm_sales_contract AS co')
        //             ->select(
        //                 DB::raw('@serial_no := @serial_no + 1 AS serial_no'),
        //                 "co.*",
        //                 "b.b_name",
        //                 "u.hr_unit_name"
        //             )
        //             ->leftJoin('mr_buyer AS b', 'b.b_id', '=', 'co.mr_buyer_b_id')
        //             ->leftJoin('hr_unit AS u', 'u.hr_unit_id', '=', 'co.hr_unit_id')
        //             ->orderBy('co.id', 'desc')
        //             ->get();

        // return DataTables::of($data)
        //             ->editColumn('action', function ($data) {
        //                 $return = "<div class=\"btn-group\">";

        //                     $return .= "<a href=".url('commercial/export/sales_contract/amendment/'.$data->id)." class=\"btn btn-xs btn-success\" data-toggle=\"tooltip\" title=\"Add Amendment\">
        //                         <i class=\"ace-icon fa fa-plus bigger-120\"></i>
        //                     </a>";

        //                     $return .= "<a href=".url('commercial/export/sales_contract/sales_contract_edit/'.$data->id)." class=\"btn btn-xs btn-primary\" data-toggle=\"tooltip\" title=\"Edit Sales Contract\">
        //                         <i class=\"ace-icon fa fa-pencil bigger-120\"></i>
        //                     </a>";

        //                     $return .= "<a href=".url('commercial/export/sales_contract/sales_contract_delete/'.$data->id)." class=\"btn btn-xs btn-danger\" data-toggle=\"tooltip\" title=\"Delete Sales Contract\" onclick=\"return confirm('Are you sure?')\">
        //                         <i class=\"ace-icon fa fa-trash bigger-120\"></i>
        //                     </a>";

        //                 $return .= "<a href=".url('commercial/export/sales_contract/sales_contract_view/'.$data->id)." class=\"btn btn-xs btn-success\" data-toggle=\"tooltip\" title=\"View Sales Contract\" style=\"padding-right:3px;\">
        //                     <i class=\"ace-icon fa fa-eye bigger-120\"></i>
        //                 </a>";

        //                 $return .= "</div>";

        //               return $return;
        //             })
        //             ->addColumn('contract_qty', function ($data){

        //                 return SalesContractAmend::where('cm_sales_contract_id', $data->id)
        //                         ->value(DB::raw("SUM(contract_qty)"));

        //             })
        //             ->addColumn('elc_date', function ($data){
        //                 return SalesContractAmend::where('cm_sales_contract_id', $data->id)
        //                         ->value(DB::raw("max(elc_amend_date)"));
        //             })
        //             ->rawColumns([
        //                 'serial_no',
        //                 'action',
        //                 'contract_qty',
        //                 'elc_date'
        //             ])
        //             ->toJson();
    }

    # Edit form
    public function edit($id)
    {
        $data = [];
        $buyer = buyer_by_id()->pluck('b_name', 'b_id');
        $unit = unit_authorization_by_id()->pluck('hr_unit_name', 'hr_unit_id');

        $data['sales'] = SalesContract::where('id', $id)->first();
        if ($data['sales']) {
            $data['sales']['b_name'] = $buyer[$data['sales']->mr_buyer_b_id] ?? null;
            $data['sales']['hr_unit_name'] = $unit[$data['sales']->hr_unit_id] ?? null;
        }

        $amend = SalesContractAmend::where('cm_sales_contract_id', $id)
        ->where('lock_status',1)
        ->orderBy('id','asc')
        ->get()
        ->keyBy('id');
        $data['total_qty'] = collect($amend)->sum('contract_qty');
        $data['total_value'] = collect($amend)->sum('contract_value');

        // $data['bank']=DB::table('bank')->whereNull('deleted_at')->select('bank_name','id')->get();

        $data['bank'] = Bank::with('branch')->where('status', 1)->orderByDesc('id')->get();
        $data['branch'] = Branch::where('status', 1)->get();

        $data['file'] = DB::table('cm_file')->select('id', 'file_no')->get();
        $data['amend'] = $amend;
        $data['hs_codes'] = DB::table('mbmcomm.garment_hs_code')->select('id','hs_code')->get();

        // dd($data['sales'],$data['amend']);
        // $data['currency_mode']=collect(currency_mode())->map(function ($value,$key) {
        //     $q=[];
        //     $q['label']=$value;
        //     $q['key']=$key;
        //     return $q;
        // });
        $data['currency_mode'] = Currency::get();

        return view('commercial.export.salescontract.salescontract_edit', compact('data'));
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

                    for ($i = 0; $i < sizeof($request->order_id); $i++) {
                        SalesContractOrder::insert([
                            'cm_sales_contract_id' => $last_sales_id,
                            'mr_order_entry_order_id' => $request->order_id[$i],
                            'contract_fob' => ($request->new_fob[$i] != null) ? $request->new_fob[$i] : 0,
                            'contract_value' => ($request->new_order_value[$i] != null) ? $request->new_order_value[$i] : 0,
                            'cm_sales_contract_amend_id' => $last_id,
                        ]);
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

        return back()->with('success', 'Deleted Successfully');
    }

    //Amendment Form
    public function amendmentForm($id)
    {
        $list = "";
        $buyer = Buyer::pluck('b_name', 'b_id');
        $bank = Bank::pluck('bank_name', 'id');
        $country = Country::pluck('cnt_name', 'cnt_id');
        $unit = Unit::pluck('hr_unit_name', 'hr_unit_id');
        $sales = SalesContract::where('id', $id)->first();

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
        $existingOrders = SalesContractOrder::where('cm_sales_contract_id', $id)
            ->pluck('mr_order_entry_order_id')
            ->toArray();

        $orderList = DB::table('mr_order_entry AS m')
            ->select(
                "m.order_code",
                "m.order_id",
                "m.order_qty",
                "m.order_delivery_date",
                "b.agent_fob"
            )
            ->leftJoin('mr_order_bom_other_costing AS b', 'b.mr_order_entry_order_id', '=', 'm.order_id')
            ->where('m.mr_buyer_b_id', $sales->mr_buyer_b_id)
            ->where('m.unit_id', $sales->hr_unit_id)
            ->whereNotIn('order_id', $existingOrders)
            ->get();

        foreach ($orderList as $value) {
            $po_last_date = DB::table("mr_purchase_order")
                ->where('mr_order_entry_order_id', $value->order_id)
                ->orderBy('po_ex_fty', "DESC")
                ->pluck('po_ex_fty')
                ->first();

            $list .= '<label>
                          <input name="selected_item[]" type="checkbox" value="' . $value->order_id . '" class="ace checkbox-input">
                          <span class="lbl">' . $value->order_code . '</span>
                           <input type="hidden" class="qty" value="' . $value->order_qty . '">
                           <input type="hidden" class="fob" value="' . $value->agent_fob . '">
                           <input type="hidden" class="ord_del_date" value="' . $value->order_delivery_date . '">
                           <input type="hidden" class="po_del_date" value="' . $po_last_date . '">
                        </label>';
        }

        return view('commercial/export/salescontract/salescontract_amend', compact('buyer', 'bank', 'unit', 'sales', 'amend', 'sales_order', 'list'));
    }

    //amendment store
    public function amendmentStore(Request $request)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'contract_qty' => 'required|max:45',
            'contract_value' => 'required|max:45',
            'elc_date' => 'required|max:45',
            'exp_date' => 'required|max:45',
            'con_id' => 'required|max:11',
        ]);

        if ($validator->fails()) {
            //dd("oh no");
            return back()
                ->withInput()
                ->with('error', "Incorrect Input!");
        } else {
            // dd($request->all());
            DB::beginTransaction();
            try {

                $previous_amend_no = SalesContractAmend::where('cm_sales_contract_id', $request->con_id)
                    ->value(DB::raw('max(amend_no)'));

                $amend = new SalesContractAmend();

                $amend->amend_no = $previous_amend_no + 1;
                $amend->elc_amend_date = $request->elc_date;
                $amend->contract_qty = $request->contract_qty;
                $amend->contract_value = $request->contract_value;
                $amend->cm_sales_contract_id = $request->con_id;
                $amend->expire_date = $request->exp_date;

                $amend->save();
                $last_id = $amend->id;
                if (!empty($request->order_id)) {

                    for ($i = 0; $i < sizeof($request->order_id); $i++) {
                        SalesContractOrder::insert([
                            'cm_sales_contract_id' => $request->con_id,
                            'mr_order_entry_order_id' => $request->order_id[$i],
                            'contract_fob' => ($request->new_fob[$i] != null) ? $request->new_fob[$i] : 0,
                            'contract_value' => ($request->new_order_value[$i] != null) ? $request->new_order_value[$i] : 0,
                            'cm_sales_contract_amend_id' => $last_id,
                        ]);
                    }
                }

                DB::commit();
                $this->logFileWrite("Sales Contract Amendment Saved", $request->con_id); //log entry

                return redirect("commercial/export/sales_contract/sales_contract_list")
                    ->with('success', "Contract Sales Amendment Saved Successfully!!");

            } catch (\Exception $e) {
                DB::rollback();
                $msg = $e->getMessage();
                return back()
                    ->with('error', $msg);
            }

        }
    }

    #Sales Contract View

    public function viewSalesContract($id,Request $request)
    {

        $data['buyer'] = Buyer::pluck('b_name', 'b_id');
        $data['country'] = Country::pluck('cnt_name', 'cnt_id');
        $data['unit'] = Unit::pluck('hr_unit_name', 'hr_unit_id');
        $data['sales'] = SalesContract::where('id', $id)->first();
        //  dd($sales);

        $data['amend'] = SalesContractAmend::where('cm_sales_contract_id', $id)
            ->get()->keyBy('id');
        // $data['total_qty'] = collect($data['amend'])->sum('contract_qty');
        // $data['total_value'] = collect($data['amend'])->sum('contract_value');
        $data['total_qty'] = collect($data['amend'])->last()->contract_qty;
        $data['total_value'] = collect($data['amend'])->last()->contract_value;

        // $data['sales_order'] = DB::table('cm_sales_contract_order AS co')
        //     ->select([
        //         "co.*",
        //         "m.order_code",
        //         "m.order_id",
        //         "m.order_qty",
        //         "m.order_delivery_date",
        //         "b.agent_fob",
        //         "s.stl_no",
        //     ])
        //     ->leftJoin('mr_order_entry AS m', 'm.order_id', '=', 'co.mr_order_entry_order_id')
        //     ->leftJoin('mr_order_bom_other_costing AS b', 'b.mr_order_entry_order_id', '=', 'm.order_id')
        //     ->leftJoin('mr_style AS s', 's.stl_id', '=', 'm.mr_style_stl_id')
        //     ->orderBy('co.cm_sales_contract_amend_id', 'ASC')
        //     ->get()
        //     ->groupBy('cm_sales_contract_amend_id');
        $data['sales_order'] = DB::table("cm_sales_contract_order AS co")
        ->select([
            "co.*"
        ])
        ->orderBy("co.cm_sales_contract_amend_id", "ASC")
        ->where("cm_sales_contract_id", $id)
        ->get()
        ->groupBy("cm_sales_contract_amend_id");

        $data['amendData'] = collect($data['amend'])->map(function ($q, $k) use ($data) {
            $q->details = $data['sales_order'][$q->id] ?? [];
            return $q;
        });
        // dd($data);

        $data['bank'] = Bank::pluck('bank_name','id');
        $data['branch'] = Branch::pluck('branch_name','id');
        $data['file'] = DB::table('cm_file')->pluck('file_no','id');
        $data['currency_mode'] = Currency::pluck('currency_name','id');
        if(isset($request->excel) && $request->excel == 'download')
        {
            $filename = str_replace(' ', '-', ucwords(str_replace('/', ' ', $data['sales']->lc_contract_no)));
            $filename .= '.xlsx';
            return Excel::download(new SalesContractViewExport($data), $filename);
        }
        return view('commercial.export.salescontract.salescontract_view', compact('data'));
    }
    public function insert_bank_and_file_data(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';

        $validator = Validator::make($request->all(), [
            'id' => "required",
            'file' => "required",
            'supplier_bank' => "required",
            'buyer_bank' => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['message'][] = $message;
            }
            return $data;

        }
        DB::beginTransaction();
        try {
            DB::table('cm_sales_contract')->where('id', $request->id)
                ->update(['lc_bank_branch_id' => $request->lc_bank_branch_id,
                'buyer_bank_branch_id' => $request->buyer_bank_branch_id,
                'file_no_id' => $request->file,
                'btb_bank_id' => $request->buyer_bank,
                'lc_open_bank_id' => $request->supplier_bank,
                'initial_value' => $request->value,
                'currency_id' => $request->currency,
                'ud_no' => $request->ud_no,
                'ud_date' => $request->ud_date,
                'buyer_apparel_bank_id' => $request->buyer_apparel_bank_id,
                'buyer_apparel_bank_branch_id' => $request->buyer_apparel_bank_branch_id,
                'ref_lien_bank_id' => $request->ref_lien_bank_id,
                'ref_lien_bank_branch_id' => $request->ref_lien_bank_branch_id,
                'apparel_issue_date' => $request->apparel_issue_date,
                'hs_code' => json_encode($request->hs_codes),
            ]);
            foreach($request->amends as $amend)
            {
                if(!empty($amend['amend_apparel_date']) && !empty($amend['id']))
                {
                    DB::table('cm_sales_contract_amend')
                    ->where('id', $amend['id'])
                    ->update([
                        'amend_apparel_date' => $amend['amend_apparel_date'],
                        'sending_bank'       => $amend['sending_bank'],
                        'sending_date'       => $amend['sending_date'],
                    ]);

                }
            }
            $this->logFileWrite("Data has been updated successfully", $request->id);

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Updated';

            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return response($data);
        }

    }

    public function branch($id)
    {
        return $data['value'] = Branch::where('bank_id', $id)->get();
    }
    public function download($id)
    {
        $salesContractFiles = DB::table('mr_file')->where('subject_type', 'sales_contract')->where('subject_id', $id)->get();

        $fileName = 'assets/files/salesContract/SalesContact.zip';
        File::delete(public_path($fileName));
        $zip = new ZipArchive;
        if ($zip->open(public_path($fileName), ZipArchive::CREATE) === true) {
            foreach ($salesContractFiles as $key => $salesContractFile) {
                $filepath = public_path($salesContractFile->file);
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

    public function returnAmendToMerch(Request $request)
    {
        DB::beginTransaction();
        try {
            if(!empty($request["contractInfo"]["last_locked_amend"]["sent_by"])){

                $user = User::where('id',$request["contractInfo"]["last_locked_amend"]["sent_by"])->first();
            }else{

                $user = User::where('id',$request["contractInfo"]["last_locked_amend"]["created_by"])->first();
            }

            $sales_contract_id = $request["contractInfo"]["id"];
            DB::table('mbmcomm.return_history')->insert([
                'master_id' => $sales_contract_id,
                'type' => 'sales_contract_amendment',
                'comment' => $request->commentAmendment,
                'returned_by' => $user["id"],
            ]);
            if($request["contractInfo"]["last_locked_amend"]["amend_no"] ==0){
                DB::table('cm_sales_contract')->where('id', $sales_contract_id)->update(['buyer_status' => 2]);
                DB::table('cm_sales_contract_amend')->where('sending_bank',0)->where('id', $request["contractInfo"]["last_locked_amend"]["id"])->update(['lock_status' => 2]);
            }else{
                DB::table('cm_sales_contract_amend')->where('sending_bank',0)->where('id', $request["contractInfo"]["last_locked_amend"]["id"])->update(['lock_status' => 2]);
            }


            $userName = $user["name"];

            if (!empty($user)) {
                    $notification_data = [];
                    $notification_data['url'] = url('/merch/sales_contract/sales_contract_report/' . $sales_contract_id);
                    $notification_data['title'] = 'Sales Contact return from Commercial ' . $userName . ' for this reason- ' . $request->commentAmendment;
                    $user->notify((new SalesContactReturn($notification_data))->delay(now()->addSeconds(2)));
            }

            DB::commit();
            $data['amend_no'] = $request["contractInfo"]["last_locked_amend"]["amend_no"];
            $data['type'] = 'success';
            $data['message'] = 'Successfully Return to Merchandiser';

            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return response($data);
        }

    }

    public function lc_forwarding(int $id)
    {
        $sales_contract = DB::table('cm_sales_contract as sc')
        ->leftJoin('mr_buyer as b','sc.mr_buyer_b_id','b.b_id')
        ->leftJoin('bank_branch AS bb','sc.lc_bank_branch_id','bb.id')
        ->leftJoin('bank AS bn','sc.lc_open_bank_id','bn.id')
        ->leftJoin('cm_file AS f','sc.file_no_id','f.id')
        ->leftJoin('hr_unit AS u','sc.hr_unit_id','u.hr_unit_id')
        ->leftJoin('currencies AS c','sc.currency_id','c.id')
        ->select('sc.lc_contract_no',DB::raw('DATE_FORMAT(sc.contract_issue_date,"%d-%m-%Y") as contract_date'),
        'f.file_no','bn.bank_name','bb.branch_name','bb.address as bank_address','b.b_name','b.b_country','u.hr_unit_name',
        'u.hr_unit_short_name','u.hr_unit_address','u.hr_unit_telephone','u.hr_unit_logo','c.currency_symbol','sc.mr_buyer_b_id')
        ->where('sc.id',$id)
        ->first();

        $buyer_address = DB::table('buyer_addresses')->where('mr_buyer_id',$sales_contract->mr_buyer_b_id)->value('address');

        $sales_contract_amend = DB::table('cm_sales_contract_amend')
        ->select('amend_no','contract_value')
        ->where('cm_sales_contract_id',$id)
        ->get();

        $sales_contract->code = $sales_contract->file_no.'/'.date('Y');
       // $sales_contract->code = '';
        $sales_contract->current_date = date('F d, Y');
        // $sales_contract->value = collect($sales_contract_amend)->groupBy('amend_no')->first()->sum('contract_value');
        $sales_contract->value =$sales_contract_amend->last()->contract_value??0;
        $sales_contract->buyer_address = $buyer_address;

        // dd($sales_contract);
        // dd($id,$sales_contract,$sales_contract_amend);
        return response()->json($sales_contract);
    }

    public function amend_list(int $id)
    {
        $sales_contract_amend = DB::table('cm_sales_contract_amend')
        ->select('amend_no')
        ->where([['cm_sales_contract_id',$id],['lock_status',1]])
        ->orderBy('amend_no','asc')
        ->get();
        return response()->json($sales_contract_amend);
    }

    public function lc_amendment_forwarding(Request $request)
    {
        $amend_list  = $request->amend_list;
        if(count($amend_list) == 1)
        {
            $amend_no = $amend_list[0];
            $sales_contract = DB::table('cm_sales_contract as sc')
            ->leftJoin('mr_buyer as b', 'sc.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('bank_branch AS bb', 'sc.lc_bank_branch_id', 'bb.id')
            ->leftJoin('bank AS bn', 'sc.lc_open_bank_id', 'bn.id')
            ->leftJoin('cm_file AS f', 'sc.file_no_id', 'f.id')
            ->leftJoin('hr_unit AS u', 'f.hr_unit', 'u.hr_unit_id')
            ->leftJoin('cm_sales_contract_amend as sca', function ($join) use ($request,$amend_no) {
                $join->on('sc.id', '=', 'sca.cm_sales_contract_id')
                    ->where('sca.lock_status', 1)
                    ->where([['sca.cm_sales_contract_id', $request->sc_id],['amend_no',$amend_no]]);
            })
            ->select(
                DB::raw("COALESCE(sc.ref_contract_no,sc.lc_contract_no) lc_contract_no"),
                'sc.file_no_id',
                DB::raw('DATE_FORMAT(COALESCE(sc.apparel_issue_date,sc.contract_issue_date),"%d-%b-%Y") as contract_date'),
                DB::raw('DATE_FORMAT(sc.lsd,"%d-%b-%Y") as lsd'),
                DB::raw('DATE_FORMAT(sc.close_date,"%d-%b-%Y") as expiry_date'),
                'f.file_no',
                'bn.bank_name',
                DB::raw("
                    CASE
                        WHEN bb.address IS NOT NULL THEN STRIP_TAGS(bb.address)
                        ELSE NULL
                    END as bank_address
                "),
                'b.b_name',
                'b.b_shortname',
                'u.hr_unit_name',
                'u.hr_unit_short_name',
                'sc.mr_buyer_b_id',
                'sc.lsa_status',
                'sc.id as sc_id',
                'u.hr_unit_address',
                'u.hr_unit_telephone',
                'u.hr_unit_logo',
                'sc.lc_contract_type',
                'sca.amend_no',
                'sca.id as sca_id',
                'sca.sending_date',
                DB::raw("
                    CASE
                        WHEN sca.lsa_value IS NOT NULL AND sca.lsa_value != 0 THEN sca.lsa_value
                        ELSE sca.contract_value
                    END as contract_value
                ")
            )
            ->where('sc.id', $request->sc_id)
            ->orderBy('sca.amend_no', 'desc')
            ->first();

            if($sales_contract->mr_buyer_b_id == 44)
            {
                $sales_contract->contract_value = number_format(($sales_contract->contract_value - ($sales_contract->contract_value * 0.06)),2,'.','');
            }else{
                $sales_contract->contract_value = number_format($sales_contract->contract_value,2,'.','');
            }
            // dd($sales_contract->contract_value);

            //added by Md. Niamat Ullah Khan 28/07/2025
            if ($sales_contract->mr_buyer_b_id == 68) {
                $sales_order = DB::table("cm_sales_contract_order AS co")
                ->select(["co.*","moe.lsa_status", 's.prd_type_id', 'moe.mr_season_se_id'])
                ->leftJoin('mr_order_entry as moe','moe.order_id','co.mr_order_entry_order_id')
                ->leftJoin('mr_style as s','co.stl_id','s.stl_id')
                ->orderBy("co.order_exfactory_date", "ASC")
                ->where("co.cm_sales_contract_id", $sales_contract->sc_id)
                ->where("co.cm_sales_contract_amend_id", $sales_contract->sca_id)
                ->whereIn("co.order_type", [1,3,5])
                ->get();
                
                $new_total_value = 0;
                foreach ($sales_order as $new_item){
                    if(isset($new_item->lsa_status) && $new_item->lsa_status == 'LSA'){
                        $percentage = 3;
                        $calLess = ($percentage / 100) * $new_item->contract_fob;
                        $new_contractFob = number_format(($new_item->contract_fob - $calLess),2,'.',',');
                    }else{
                        $new_contractFob = number_format(($new_item->contract_fob),2,'.',',');
                    }
                    
                    $new_total_value += (float)($new_contractFob * $new_item->order_qty);
                }
                $sales_contract->contract_value = $new_total_value;
                // dd($sales_contract->contract_value);
            }
            // $sales_contract->amend_no      = $sales_contract_amend->amend_no;

            if($amend_no != '0')
            {
                $previousAmendNo = $amend_no - 1;
                $sales_contract_prev_amend = DB::table('cm_sales_contract_amend')
                    ->selectRaw("id, amend_no, sending_date, CASE WHEN lsa_value IS NOT NULL AND lsa_value != 0 THEN lsa_value ELSE contract_value END as contract_value")
                    ->where([['cm_sales_contract_id',$request->sc_id],['amend_no',$previousAmendNo]])
                    ->orderBy('amend_no','asc')
                    ->first();

                if($sales_contract->mr_buyer_b_id == 44){
                    $contract_current_value = $sales_contract->contract_value - ($sales_contract->contract_value * 0.06);
                    $contract_prev_value    = $sales_contract_prev_amend->contract_value - ($sales_contract_prev_amend->contract_value * 0.06);
                    $sales_contract->amend_value = number_format(abs($contract_current_value - $contract_prev_value),2,'.','');
                    $diff_value = ($contract_current_value - $contract_prev_value);
                    $sales_contract->inc_dec =  $diff_value == 0 ? 'Description' : ($diff_value > 0 ? 'Increase Value' : 'Decrease Value');
                }else{
                    //for levis
                    if ($sales_contract->mr_buyer_b_id == 68) {
                        $previous_amend_value = DB::table("cm_sales_contract_order AS co")
                        ->select(["co.*","moe.lsa_status", 's.prd_type_id', 'moe.mr_season_se_id'])
                        ->leftJoin('mr_order_entry as moe','moe.order_id','co.mr_order_entry_order_id')
                        ->leftJoin('mr_style as s','co.stl_id','s.stl_id')
                        ->orderBy("co.order_exfactory_date", "ASC")
                        ->where("co.cm_sales_contract_id", $request->sc_id)
                        ->where("co.cm_sales_contract_amend_id", $sales_contract_prev_amend->id)
                        ->whereIn("co.order_type", [1,3,5])
                        ->get();
                        $new_amend_value = 0;
                        foreach ($previous_amend_value as $amend_value){
                            if(isset($amend_value->lsa_status) && $amend_value->lsa_status == 'LSA'){
                                $percentage = 3;
                                $calLess = ($percentage / 100) * $amend_value->contract_fob;
                                $new_contractFob = number_format(($amend_value->contract_fob - $calLess),2,'.',',');
                            }else{
                                $new_contractFob = number_format(($amend_value->contract_fob),2,'.',',');
                            }
                            
                            $new_amend_value += (float)($new_contractFob * $amend_value->order_qty);
                        }
                        $sales_contract->amend_value = number_format(abs($sales_contract->contract_value - $new_amend_value),2,'.','');
                        $diff_value = ($sales_contract->contract_value - $new_amend_value);
                        $sales_contract->inc_dec =  $diff_value == 0 ? 'Description' : ($diff_value > 0 ? 'Increase Value' : 'Decrease Value');
                    } else {
                        $sales_contract->amend_value = number_format(abs($sales_contract->contract_value - $sales_contract_prev_amend->contract_value),2,'.','');
                        $diff_value = ($sales_contract->contract_value - $sales_contract_prev_amend->contract_value);
                        $sales_contract->inc_dec =  $diff_value == 0 ? 'Description' : ($diff_value > 0 ? 'Increase Value' : 'Decrease Value');
                    }
                    //levi's end
                }
                $sales_contract->main_amend = false;
            } else {
                if($sales_contract->mr_buyer_b_id == 44){
                    $contract_value = $sales_contract->contract_value - ($sales_contract->contract_value * 0.06);
                    $sales_contract->amend_value = number_format($contract_value,2,'.','');
                    $sales_contract->inc_dec = '';
                }else{
                    $sales_contract->amend_value = number_format($sales_contract->contract_value,2,'.','');
                    $sales_contract->inc_dec = '';
                }
                $sales_contract->main_amend = true;
            }

        }
        // else{
        //     $sales_contract = DB::table('cm_sales_contract as sc')
        //     ->leftJoin('mr_buyer as b', 'sc.mr_buyer_b_id', 'b.b_id')
        //     ->leftJoin('bank_branch AS bb', 'sc.lc_bank_branch_id', 'bb.id')
        //     ->leftJoin('bank AS bn', 'sc.lc_open_bank_id', 'bn.id')
        //     ->leftJoin('cm_file AS f', 'sc.file_no_id', 'f.id')
        //     ->leftJoin('hr_unit AS u', 'f.hr_unit', 'u.hr_unit_id')
        //     ->select(
        //         'sc.id',
        //         DB::raw("COALESCE(sc.ref_contract_no,sc.lc_contract_no) lc_contract_no"),
        //         'sc.file_no_id',
        //         DB::raw('DATE_FORMAT(COALESCE(sc.apparel_issue_date,sc.contract_issue_date),"%d-%b-%Y") as contract_date'),
        //         DB::raw('DATE_FORMAT(sc.lsd,"%d-%b-%Y") as lsd'),
        //         DB::raw('DATE_FORMAT(sc.close_date,"%d-%b-%Y") as expiry_date'),
        //         'f.file_no',
        //         'bn.bank_name',
        //         DB::raw("
        //             CASE
        //                 WHEN bb.address IS NOT NULL THEN STRIP_TAGS(bb.address)
        //                 ELSE NULL
        //             END as bank_address
        //         "),
        //         'b.b_name',
        //         'b.b_shortname',
        //         'u.hr_unit_name',
        //         'u.hr_unit_short_name',
        //         'sc.mr_buyer_b_id',
        //         'sc.lsa_status',
        //         'u.hr_unit_address',
        //         'u.hr_unit_telephone',
        //         'u.hr_unit_logo',
        //         'sc.lc_contract_type'
        //     )
        //     ->where('sc.id', $request->sc_id)
        //     ->first();

        //     $sales_contract->sales_contract_amend = DB::table('cm_sales_contract_amend')
        //     ->where('cm_sales_contract_id', $request->sc_id)
        //     ->whereIn('amend_no',$amend_list)
        //     ->select('amend_no',
        //         DB::raw("
        //             CASE
        //                 WHEN lsa_value IS NOT NULL AND lsa_value != 0 THEN lsa_value
        //                 ELSE contract_value
        //             END as contract_value
        //         "))
        //     ->orderBy('amend_no', 'asc')
        //     ->get()->map(function($q) use ($sales_contract){
        //         if($q->amend_no != '0')
        //         {
        //             $previousAmendNo = $q->amend_no - 1;
        //             $sales_contract_prev_amend = DB::table('cm_sales_contract_amend')
        //                 ->selectRaw("amend_no,CASE WHEN lsa_value IS NOT NULL AND lsa_value != 0 THEN lsa_value ELSE contract_value END as contract_value")
        //                 ->where([['cm_sales_contract_id',$sales_contract->id],['amend_no',$previousAmendNo]])
        //                 ->orderBy('amend_no','asc')
        //                 ->first();

        //             if($sales_contract->mr_buyer_b_id == 44)
        //             {
        //                 $contract_current_value = $q->contract_value - ($q->contract_value * 0.06);
        //                 $contract_prev_value    = ($sales_contract_prev_amend->contract_value??0) - (($sales_contract_prev_amend->contract_value??0) * 0.06);
        //                 $q->amend_value = number_format(abs($contract_current_value - $contract_prev_value),2,'.','');
        //                 $diff_value = ($contract_current_value - $contract_prev_value);
        //                 $q->inc_dec =  $diff_value == 0 ? 'Description' : ($diff_value > 0 ? 'Increase Value' : 'Decrease Value');
        //                 $q->contract_value = $contract_current_value;
        //             }else{
        //                 $q->amend_value = number_format(abs($q->contract_value - ($sales_contract_prev_amend->contract_value??0)),2,'.','');
        //                 $diff_value = ($q->contract_value - ($sales_contract_prev_amend->contract_value??0));
        //                 $q->inc_dec =  $diff_value == 0 ? 'Description' : ($diff_value > 0 ? 'Increase Value' : 'Decrease Value');
        //             }
        //             $q->main_amend = false;
        //         }else
        //         {
        //             if($sales_contract->mr_buyer_b_id == 44)
        //             {
        //                 $q->contract_value = $q->contract_value - ($q->contract_value * 0.06);
        //                 $q->amend_value = number_format($q->contract_value,2,'.','');
        //                 $q->inc_dec = '';
        //             }else{
        //                 $q->amend_value = number_format($q->contract_value,2,'.','');
        //                 $q->inc_dec = '';
        //             }
        //             $q->main_amend = true;
        //         }
        //         return $q;
        //     });
        // }
        else{
            $sales_contract = DB::table('cm_sales_contract as sc')
            ->leftJoin('mr_buyer as b', 'sc.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('bank_branch AS bb', 'sc.lc_bank_branch_id', 'bb.id')
            ->leftJoin('bank AS bn', 'sc.lc_open_bank_id', 'bn.id')
            ->leftJoin('cm_file AS f', 'sc.file_no_id', 'f.id')
            ->leftJoin('hr_unit AS u', 'f.hr_unit', 'u.hr_unit_id')
            ->select(
                'sc.id',
                DB::raw("COALESCE(sc.ref_contract_no, sc.lc_contract_no) as lc_contract_no"),
                'sc.file_no_id',
                DB::raw('DATE_FORMAT(COALESCE(sc.apparel_issue_date, sc.contract_issue_date), "%d-%b-%Y") as contract_date'),
                DB::raw('DATE_FORMAT(sc.lsd, "%d-%b-%Y") as lsd'),
                DB::raw('DATE_FORMAT(sc.close_date, "%d-%b-%Y") as expiry_date'),
                'f.file_no',
                'bn.bank_name',
                'bb.address as bank_address', // Removed STRIP_TAGS (it's a PHP function)
                'b.b_name',
                'b.b_shortname',
                'u.hr_unit_name',
                'u.hr_unit_short_name',
                'sc.mr_buyer_b_id',
                'sc.lsa_status',
                'u.hr_unit_address',
                'u.hr_unit_telephone',
                'u.hr_unit_logo',
                'sc.lc_contract_type'
            )
            ->where('sc.id', $request->sc_id)
            ->first();

            if ($sales_contract) {
                // Clean bank address from HTML tags
                $sales_contract->bank_address = strip_tags($sales_contract->bank_address ?? '');

                // Get amendment list IDs and key by amend_no
                $scamend_ids = DB::table('cm_sales_contract_amend')
                    ->where('cm_sales_contract_id', $sales_contract->id)
                    ->whereIn('amend_no', $amend_list)
                    ->pluck('id', 'amend_no'); // returns [amend_no => id]

                // Get sales contract amendments with computed value
                $sales_contract->sales_contract_amend = DB::table('cm_sales_contract_amend')
                ->where('cm_sales_contract_id', $sales_contract->id)
                ->whereIn('amend_no', $amend_list)
                ->select('amend_no', 'sending_date', DB::raw("
                    CASE
                        WHEN lsa_value IS NOT NULL AND lsa_value != 0 THEN lsa_value
                        ELSE contract_value
                    END as contract_value
                "))
                ->orderBy('amend_no', 'asc')
                ->get()
                ->map(function ($q) use ($sales_contract, $scamend_ids) {
                    $prev_amend_no = $q->amend_no - 1;

                    $prev = DB::table('cm_sales_contract_amend')
                        ->selectRaw("amend_no, sending_date, CASE WHEN lsa_value IS NOT NULL AND lsa_value != 0 THEN lsa_value ELSE contract_value END as contract_value")
                        ->where([
                            ['cm_sales_contract_id', $sales_contract->id],
                            ['amend_no', $prev_amend_no]
                        ])
                        ->orderBy('amend_no', 'asc')
                        ->first();

                    $buyer_id = $sales_contract->mr_buyer_b_id;
                    $current_val = $q->contract_value;
                    $prev_val = $prev->contract_value ?? 0;

                    if ($q->amend_no != '0') {
                        if ($buyer_id == 44) {
                            $current_val_adj = $current_val - ($current_val * 0.06);
                            $prev_val_adj = $prev_val - ($prev_val * 0.06);
                            $diff = $current_val_adj - $prev_val_adj;

                            $q->contract_value = $current_val_adj;
                        } else {
                            $diff = $current_val - $prev_val;
                        }

                        $q->amend_value = number_format(abs($diff), 2, '.', '');
                        $q->inc_dec = $diff == 0 ? 'Description' : ($diff > 0 ? 'Increase Value' : 'Decrease Value');
                        $q->main_amend = false;
                    } else {
                        if ($buyer_id == 44) {
                            $current_val -= ($current_val * 0.06);
                        }
                        $q->amend_value = number_format($current_val, 2, '.', '');
                        $q->inc_dec = '';
                        $q->main_amend = true;
                        $q->contract_value = $current_val;
                    }

                    // Buyer 68 specific calculation
                    if ($buyer_id == 68) {
                        $amend_id = $scamend_ids[$q->amend_no] ?? null;

                        if ($amend_id) {
                            $sales_orders = DB::table("cm_sales_contract_order AS co")
                                ->select(["co.*", "moe.lsa_status", 's.prd_type_id', 'moe.mr_season_se_id'])
                                ->leftJoin('mr_order_entry as moe', 'moe.order_id', 'co.mr_order_entry_order_id')
                                ->leftJoin('mr_style as s', 'co.stl_id', 's.stl_id')
                                ->where("co.cm_sales_contract_id", $sales_contract->id)
                                ->where("co.cm_sales_contract_amend_id", $amend_id)
                                ->whereIn("co.order_type", [1, 3, 5])
                                ->orderBy("co.order_exfactory_date", "ASC")
                                ->get();

                            $total = 0;
                            foreach ($sales_orders as $new_item){
                                if(isset($new_item->lsa_status) && $new_item->lsa_status == 'LSA'){
                                    $percentage = 3;
                                    $calLess = ($percentage / 100) * $new_item->contract_fob;
                                    $new_contractFob = number_format(($new_item->contract_fob - $calLess),2,'.',',');
                                }else{
                                    $new_contractFob = number_format(($new_item->contract_fob),2,'.',',');
                                }
                                
                                $total += (float)($new_contractFob * $new_item->order_qty);
                            }

                            $q->contract_value = $total;
                        }
                    }

                    return $q;
                });
            }
        }
        $sales_contract->amend_list = $amend_list;
        $sales_contract->code = $sales_contract->file_no.'/'. $sales_contract->b_shortname.'/'.date('Y');
        $sales_contract->current_date = date('M d, Y');
        $file_previous_all_sales_contracts = collect(DB::table('cm_sales_contract as sc')
        ->leftJoin('mr_buyer as b', 'sc.mr_buyer_b_id', 'b.b_id')
        ->leftJoin('cm_sales_contract_amend as sca', function ($join) {
            $join->on('sc.id', '=', 'sca.cm_sales_contract_id')
                ->where('sca.lock_status', 1);
        })
        ->select(
            'sc.id',
            DB::raw("COALESCE(sc.ref_contract_no,sc.lc_contract_no) lc_contract_no"),
            DB::raw('DATE_FORMAT(COALESCE(sc.apparel_issue_date,sc.contract_issue_date),"%d-%b-%Y") as contract_date'),
            DB::raw('DATE_FORMAT(sc.lsd,"%d-%b-%Y") as lsd'),
            DB::raw('DATE_FORMAT(sc.close_date,"%d-%b-%Y") as expiry_date'),
            'b.b_name',
            'b.b_shortname',
            'sc.mr_buyer_b_id',
            'sc.lsa_status',
            'sc.lc_contract_type',
            'sca.amend_no',
            'sca.sending_date',
            DB::raw("
                CASE
                    WHEN sca.lsa_value IS NOT NULL AND sca.lsa_value != 0 THEN sca.lsa_value
                    ELSE sca.contract_value
                END as contract_value
            ")
        )
        ->where([['sc.file_no_id', $sales_contract->file_no_id],['sc.mr_buyer_b_id',$sales_contract->mr_buyer_b_id]])
        ->where('sc.id','<>',$request->sc_id)
        ->whereIn('sca.amend_no', function($query) {
            $query->select(DB::raw('MAX(amend_no)'))
                ->from('cm_sales_contract_amend')
                ->whereColumn('cm_sales_contract_id', 'sc.id')
                ->where('lock_status', 1)
                ->groupBy('cm_sales_contract_id');
        })
        ->orderBy('sca.amend_no', 'desc')
        ->orderBy('sc.contract_issue_date','asc')
        ->get())->sortBy('amend_no')->map(function($q){

            if($q->mr_buyer_b_id == 44)
            {
                $q->contract_value = number_format(($q->contract_value - ($q->contract_value * 0.06)),2,'.','');
            }else{
                $q->contract_value = number_format($q->contract_value,2,'.','');
            }

            if($q->amend_no != '0')
            {

                $previousAmendNo = $q->amend_no - 1;
                $sales_contract_prev_amend = DB::table('cm_sales_contract_amend')
                    ->selectRaw("amend_no,sending_date,CASE WHEN lsa_value IS NOT NULL AND lsa_value != 0 THEN lsa_value ELSE contract_value END as contract_value")
                    ->where([['cm_sales_contract_id',$q->id],['amend_no',$previousAmendNo]])
                    ->orderBy('amend_no','asc')
                    ->first();

                if($q->mr_buyer_b_id == 44)
                {
                    $contract_current_value = $q->contract_value - ($q->contract_value * 0.06);
                    $contract_prev_value    = ($sales_contract_prev_amend->contract_value??0) - (($sales_contract_prev_amend->contract_value??0) * 0.06);
                    $q->amend_value = number_format(abs($contract_current_value - $contract_prev_value),2,'.','');
                    $diff_value = ($contract_current_value - $contract_prev_value);
                    $q->inc_dec =  $diff_value == 0 ? 'Description' : ($diff_value > 0 ? 'Increase Value' : 'Decrease Value');
                }else{
                    $q->amend_value = number_format(abs($q->contract_value - ($sales_contract_prev_amend->contract_value??0)),2,'.','');
                    $diff_value = ($q->contract_value - ($sales_contract_prev_amend->contract_value??0));
                    $q->inc_dec =  $diff_value == 0 ? 'Description' : ($diff_value > 0 ? 'Increase Value' : 'Decrease Value');
                }
                $q->amend_no =  sprintf("%02d", $q->amend_no);
            }else
            {
                if($q->mr_buyer_b_id == 44)
                {
                    $contract_value = $q->contract_value - ($q->contract_value * 0.06);
                    $q->amend_value = number_format($contract_value,2,'.','');
                    $q->inc_dec = '';
                }else{
                    $q->amend_value = number_format($q->contract_value,2,'.','');
                    $q->inc_dec = '';
                }
                $q->amend_no = 'MAIN';
            }
            return $q;
        })->values()->all();
        $sales_contract->file_previous_all_sales_contracts = $file_previous_all_sales_contracts ?? [];
        return response()->json($sales_contract);
    }
    public function scbg_letter($id)
    {
        try {
            $data['sales_contract'] = DB::table('cm_sales_contract as a')
            ->leftJoin('mr_buyer as b', 'a.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('cm_sales_contract_amend as c', 'a.id', 'c.cm_sales_contract_id')
            ->leftJoin('currencies as d', 'a.currency_id', 'd.id')
            ->leftJoin('mbmcomm.export_master as e', 'a.id', 'e.cm_sales_contract_id')
            ->where('a.id',$id)
            ->select('a.*', 'b.b_name', 'b.b_country', DB::raw('SUM(c.contract_value) as contract_value'), 'd.currency_name as contract_currency_name','e.bank_sub_date')
            ->first();

            $data['sales_contract']->bank_sub_date_m_d = '';
            $data['sales_contract']->bank_sub_date_y = '';
            $bank_sub_date=$data['sales_contract']->bank_sub_date;
            if(!empty($bank_sub_date)){
                $data['sales_contract']->bank_sub_date_m_d = date ('F d', strtotime($data['sales_contract']->bank_sub_date));
                $data['sales_contract']->bank_sub_date_y = date ('Y', strtotime($data['sales_contract']->bank_sub_date));
            }

            $data['unit'] = unit_by_id()[$data['sales_contract']->hr_unit_id] ?? null;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }

    }
    public function excel_download($search = null)
    {
        try {
            $data = DB::table('cm_sales_contract AS co')
            ->select(
                "co.*",
                "b.b_name",
                "u.hr_unit_short_name as hr_unit_name",
                "cm_file.file_no"
            )
                ->leftJoin('mr_buyer AS b', 'b.b_id', '=', 'co.mr_buyer_b_id')
                ->leftJoin('hr_unit AS u', 'u.hr_unit_id', '=', 'co.hr_unit_id')
                ->leftJoin('cm_sales_contract_order AS sordr', 'co.id', '=', 'sordr.cm_sales_contract_id')
                ->leftJoin('mr_order_entry', 'sordr.mr_order_entry_order_id', 'mr_order_entry.order_id')
                ->leftJoin('cm_file', 'co.file_no_id', 'cm_file.id')
                ->whereIn('co.buyer_status', [1, 2])
                ->orderBy('co.id', 'desc')
                ->groupBy('co.id')
                ->get();

            $cm_pi_all = DB::table("cm_pi_master")->where('btb_status', 1)->get();

            $salesContractAmend = SalesContractAmend::get();
            // $salesContractAmend = $amendInfo->where('lock_status',1);
            $salesContractFile = DB::table('mr_file')->where('subject_type', 'sales_contract')->groupBy('subject_id')->get();

            $data = collect($data)->map(function ($q) use ($salesContractAmend, $salesContractFile, $cm_pi_all) {

                $q->last_amend_id = $salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->id;
                $q->last_amend_no = $salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->amend_no;
                $q->last_amend_lock_status = $salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->lock_status;
                $last_locked_amend_no = $salesContractAmend->where('cm_sales_contract_id', $q->id)->where('lock_status', 1)->last()->amend_no ?? null;
                $last_amend_date = date('d-m-Y', strtotime($salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->elc_amend_date ?? null));

                if ($q->last_amend_no == 0 && ($q->last_amend_lock_status == 2 || $q->last_amend_lock_status == 0)) {

                    $q->contract_qty = $salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->contract_qty ?? 0;
                    $q->contract_value = $salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->contract_value ?? 0;
                    $q->amend_info = $q->last_amend_no . ' ( ' . $last_amend_date . ' )';
                    $q->btb_status = $salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->btb_status ?? null;
                    $q->lock_status = $q->last_amend_lock_status;
                    $q->sent_by = $salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->sent_by ?? null;
                    $q->created_by = $salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->created_by ?? null;
                    $q->last_locked_amend_id = $salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->id ?? null;
                } else {
                    $q->contract_qty = $salesContractAmend->where('cm_sales_contract_id', $q->id)->where('lock_status', 1)->last()->contract_qty ?? 0;
                    $q->contract_value = $salesContractAmend->where('cm_sales_contract_id', $q->id)->where('lock_status', 1)->last()->contract_value ?? 0;
                    $q->amend_info = $last_locked_amend_no . ' ( ' . $last_amend_date . ' )';
                    $q->btb_status = $salesContractAmend->where('cm_sales_contract_id', $q->id)->where('lock_status', 1)->last()->btb_status ?? null;
                    $q->lock_status = $salesContractAmend->where('cm_sales_contract_id', $q->id)->where('lock_status', 1)->last()->lock_status ?? null;
                    $q->sent_by = $salesContractAmend->where('cm_sales_contract_id', $q->id)->where('lock_status', 1)->last()->sent_by ?? null;
                    $q->created_by = $salesContractAmend->where('cm_sales_contract_id', $q->id)->where('lock_status', 1)->last()->created_by ?? null;
                    $q->last_locked_amend_id = $salesContractAmend->where('cm_sales_contract_id', $q->id)->where('lock_status', 1)->last()->id ?? null;
                }

                $q->amend_date = $last_amend_date;

                $q->march_sales_contract_pdf = '/merch/sales_contract/report_pdf_download/' . $q->id;
                if ($q->mr_buyer_b_id == 47 && $q->last_amend_no != 0) {
                    $q->march_amendment_pdf = '/merch/sales_contract/report_amend_pdf_download/' . $q->id;
                } else {
                    $q->march_amendment_pdf = '';
                }
                if ($q->mr_buyer_b_id == 44) {
                    $q->comm_sales_contract_pdf = '/merch/sales_contract/report_pdf_download/' . $q->id . '?type=comm_sales_contract';
                } else {
                    $q->comm_sales_contract_pdf = '';
                }



                if ($q->last_amend_id == $q->last_locked_amend_id && $q->btb_status == 0 && $q->lock_status == 1) {
                    $q->last_amend_status = 0; // last amendment and btb not done and not returned
                    $q->status_color = 'bg-danger';
                } else if ($q->last_amend_id == $q->last_locked_amend_id && $q->btb_status == 0 && ($q->lock_status == 2 || $q->lock_status == 0)) {
                    $q->last_amend_status = 2; // last amendment and btb not done and already returned
                    $q->status_color = 'bg-warning';
                } else if ($q->last_amend_id == $q->last_locked_amend_id && $q->btb_status == 1 && $q->lock_status == 1) {
                    $q->last_amend_status = 1; // last amendment and btb done and not returned
                    $q->status_color = 'bg-success';
                } else if ($q->last_amend_id != $q->last_locked_amend_id && $q->btb_status == 0 && $q->lock_status == 1) {
                    $q->last_amend_status = 3; // not last amendment and btb done and not returned
                    $q->status_color = 'bg-warning';
                }


                $q->file_exists = false;
                if ($salesContractFile->where('subject_id', $q->id)->first()) {
                    $q->file_exists = true;
                }
                $q->file_exists = true;


                $cm_pi = collect($cm_pi_all)->where('contract_id', $q->id)->all();
                if (!empty($cm_pi)) {
                    $ref_pi_id = collect($cm_pi)->whereNotNull('ref_pi_id')->pluck('ref_pi_id')->all();
                    $btb_pi = collect($cm_pi)->map(function ($q) {
                        $q->pi_value = $q->revision_status == 1 ?  $q->pi_revision_value :  $q->total_pi_value; //pi value only for showing
                        $q->total_pi_value = $q->ref_pi_id ? number_format($q->pi_value - $q->ref_pi_value, 2, '.', '') : $q->pi_value;
                        return $q;
                    });
                    if (count($ref_pi_id) > 0) {
                        $contract_btb_value = collect($btb_pi)->whereNotIn('ref_pi_id', $ref_pi_id)->groupBy('contract_id')->map(function ($q) {
                            return number_format(collect($q)->sum('total_pi_value'), 2, '.', '');
                        });
                    } else {
                        $contract_btb_value = collect($btb_pi)->groupBy('contract_id')->map(function ($q) {
                            return number_format(collect($q)->sum('total_pi_value'), 2, '.', '');
                        });
                    }

                    $q->btb_value = $contract_btb_value[$q->id];
                    $q->percentage = $q->contract_value > 0 ? number_format(($q->btb_value / $q->contract_value) * 100, 2, '.', '') : 0;
                } else {
                    $q->btb_value = '';
                    $q->percentage = '';
                }

                return $q;
            });

            if(isset($search)){
                $data = collect($data)->filter(function ($item) use ($search) {
                    if(false !== stripos($item->lc_contract_no, $search)){
                        return true;
                    }
                    if(false !== stripos($item->file_no, $search)){
                        return true;
                    }
                    if(false !== stripos($item->hr_unit_name, $search)){
                        return true;
                    }
                    if(false !== stripos($item->b_name, $search)){
                        return true;
                    }
                    if(false !== stripos($item->contract_qty, $search)){
                        return true;
                    }
                    if(false !== stripos($item->contract_value, $search)){
                        return true;
                    }
                    if(false !== stripos($item->contract_issue_date, $search)){
                        return true;
                    }
                    if(false !== stripos($item->btb_value, $search)){
                        return true;
                    }
                    if(false !== stripos($item->percentage, $search)){
                        return true;
                    }
                    if(false !== stripos($item->lc_contract_type, $search)){
                        return true;
                    }
                    if(false !== stripos($item->amend_info, $search)){
                        return true;
                    }
                })->values();
            }
            $filename = 'Bill_of_lading';
            $filename .= '.xlsx';
            return Excel::download(new SalesContractExport($data), $filename);
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;

        }
    }

    public function dataTable(Request $request)
    {

    $query = SalesContract::with(['last_locked_amend', 'sc_files'])
                            ->leftJoin('cm_file as f', 'cm_sales_contract.file_no_id', '=', 'f.id')
                            ->leftJoin('bank as lb', 'cm_sales_contract.lc_open_bank_id', '=', 'lb.id')
                            ->leftJoin('bank as bb', 'cm_sales_contract.btb_bank_id', '=', 'bb.id')
                            ->leftJoin('mr_buyer as b', 'cm_sales_contract.mr_buyer_b_id', '=', 'b.b_id')
                            ->leftJoin('hr_unit as u', 'f.hr_unit', '=', 'u.hr_unit_id')
                            ->leftJoin('mbmcomm.export_master as e', function ($join) {
                                $join->on('cm_sales_contract.id', '=', 'e.cm_sales_contract_id')
                                     ->whereNotNull('e.ex_factory_date')->where('is_hub','<>',1);
                            })
                            ->leftJoin('users', 'cm_sales_contract.created_by', '=', 'users.id')
                            ->selectRaw("
                                cm_sales_contract.id,
                                cm_sales_contract.file_no_id,
                                cm_sales_contract.mr_buyer_b_id,
                                cm_sales_contract.hr_unit_id,
                                cm_sales_contract.lc_contract_type,
                                COALESCE(cm_sales_contract.ref_contract_no,cm_sales_contract.lc_contract_no) as lc_contract_no,
                                cm_sales_contract.currency_id,
                                cm_sales_contract.buyer_status,
                                cm_sales_contract.contract_issue_date,
                                cm_sales_contract.apparel_issue_date,
                                cm_sales_contract.btb_bank_id,
                                cm_sales_contract.lc_open_bank_id,
                                cm_sales_contract.buyer_bank_branch_id,
                                cm_sales_contract.lc_bank_branch_id,
                                cm_sales_contract.close_date,
                                cm_sales_contract.lsd,
                                cm_sales_contract.lsa_status,
                                f.file_no,
                                b.b_name,users.name as creator,
                                lb.bank_name as lien_bank,
                                bb.bank_name as buyer_name,
                                u.hr_unit_short_name as unit_name,
                                DATEDIFF(cm_sales_contract.lsd, CURRENT_DATE) as lsd_count,
                                IFNULL(SUM(e.total_invoice_qty), 0) as total_invoice_qty,
                                IFNULL(SUM(e.total_invoice_value), 0) as total_invoice_value,
                                CASE
                                    WHEN DATE_ADD(cm_sales_contract.lsd, INTERVAL 2 MONTH) < CURDATE() THEN 'Initial File Closed'
                                    ELSE 'Open'
                                END AS file_closing_status
                            ")
                            ->whereHas('last_locked_amend')
                            ->whereIn('cm_sales_contract.buyer_status', [1, 2])
                            ->when($request->filled('file_id'), function ($q) use ($request) {
                                $q->whereIn('f.id', $request->file_id);
                            })
                            ->when($request->filled('buyer_id'), function ($q) use ($request) {
                                $q->whereIn('cm_sales_contract.mr_buyer_b_id', $request->buyer_id);
                            })
                            ->when($request->filled('unit_id'), function ($q) use ($request) {
                                $q->whereIn('u.hr_unit_id', $request->unit_id);
                            })
                            ->when($request->filled('bank_id'), function ($q) use ($request) {
                                $q->where('cm_sales_contract.lc_open_bank_id', $request->bank_id);
                            })
                            ->when($request->filled('issue_date_from') && $request->filled('issue_date_to'), function ($q) use ($request) {
                                $q->whereBetween('cm_sales_contract.contract_issue_date', [$request->issue_date_from, $request->issue_date_to]);
                            })
                            ->when($request->filled('expiry_date_from') && $request->filled('expiry_date_to'), function ($q) use ($request) {
                                $q->whereBetween('cm_sales_contract.close_date', [$request->expiry_date_from, $request->expiry_date_to]);
                            })
                            ->when($request->filled('last_shipment_date_from') && $request->filled('last_shipment_date_to'), function ($q) use ($request) {
                                $q->whereBetween('cm_sales_contract.lsd', [$request->last_shipment_date_from, $request->last_shipment_date_to]);
                            })
                            ->when($request->filled('file_closing_status'), function ($q) use ($request) {
                                $q->having('file_closing_status', '=', $request->file_closing_status);
                            })
                            ->when($request->filled('search'), function ($q) use ($request) {
                                $q->where(function ($o) use ($request) {
                                    $o->where('f.file_no', 'like', "%{$request->search}%")
                                    ->orWhere('b.b_name', 'like', "%{$request->search}%")
                                    ->orWhere('lb.bank_name', 'like', "%{$request->search}%")
                                    ->orWhere('bb.bank_name', 'like', "%{$request->search}%")
                                    ->orWhere('u.hr_unit_short_name', 'like', "%{$request->search}%")
                                    ->orWhere('cm_sales_contract.lc_contract_no', 'like', "%{$request->search}%")
                                    ->orWhere('cm_sales_contract.ref_contract_no', 'like', "%{$request->search}%");
                                });
                            })
                            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
                            })
                            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) {
                                $q->orderByDesc('cm_sales_contract.id');
                            })
                            ->groupBy([
                                'cm_sales_contract.id',
                                'f.file_no',
                                'b.b_name',
                                'lb.bank_name',
                                'bb.bank_name',
                                'u.hr_unit_short_name'
                            ]);

        if($request->document=='excel')
        {
            $query = $query->get();
            $filename = 'Sales-Contract';
            $filename .= '.xlsx';
            return Excel::download(new SalesContractExport($query), $filename);
        }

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
