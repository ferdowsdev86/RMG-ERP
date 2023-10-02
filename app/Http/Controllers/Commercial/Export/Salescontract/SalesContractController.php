<?php
namespace App\Http\Controllers\Commercial\Export\Salescontract;

use App\Http\Controllers\Controller;
use App\Models\Commercial\SalesContract;
use App\Models\Commercial\SalesContractAmend;
use App\Models\Commercial\SalesContractOrder;
use App\Models\Currency;
use App\Models\GlobalSetting\Bank;
use App\Models\GlobalSetting\Branch;
use App\Models\Hr\Unit;
use App\Models\Merch\Buyer;
use App\Models\Merch\Country;
use App\Notifications\Commercial\SalesContactReturn;
use App\User;
use Auth;
use DataTables;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Validator;
use ZipArchive;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Commercial\SalesContractExport;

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
        // if (auth()->user()->hasRole('merchandiser')) {
        //     $lead_associateId[] = auth()->user()->associate_id;
        //     $team_members = DB::table('hr_as_basic_info as b')
        //         ->where('associate_id', auth()->user()->associate_id)
        //         ->leftJoin('mr_excecutive_team', 'b.as_id', 'mr_excecutive_team.team_lead_id')
        //         ->leftJoin('mr_excecutive_team_members', 'mr_excecutive_team.id', 'mr_excecutive_team_members.mr_excecutive_team_id')
        //         ->pluck('member_id');
        //     $team_members_associateId = DB::table('hr_as_basic_info as b')
        //         ->whereIn('as_id', $team_members)
        //         ->pluck('associate_id');
        //     $team = array_merge($team_members_associateId->toArray(), $lead_associateId);
        //     //dd($team);exit;
        // } elseif (auth()->user()->hasRole('merchandising_executive')) {
        //     $executive_associateId[] = auth()->user()->associate_id;

        //     $teamid = DB::table('hr_as_basic_info as b')
        //         ->where('associate_id', auth()->user()->associate_id)
        //         ->leftJoin('mr_excecutive_team_members', 'b.as_id', 'mr_excecutive_team_members.member_id')
        //         ->pluck('mr_excecutive_team_id');
        //     $team_lead = DB::table('mr_excecutive_team')
        //         ->whereIn('id', $teamid)
        //         ->leftJoin('hr_as_basic_info as b', 'mr_excecutive_team.team_lead_id', 'b.as_id')
        //         ->pluck('associate_id');
        //     $team_members_associateId = DB::table('mr_excecutive_team_members')
        //         ->whereIn('mr_excecutive_team_id', $teamid)
        //         ->leftJoin('hr_as_basic_info as b', 'mr_excecutive_team_members.member_id', 'b.as_id')
        //         ->pluck('associate_id');
        //     //dd($team_members_associateId);exit;
        //     $team = array_merge($team_members_associateId->toArray(), $team_lead->toArray());
        //     //dd($team);exit;

        // } else {
        //     $team = [];
        // }

        // if (!empty($team)) {
        //     DB::statement(DB::raw('set @serial_no=0'));
        //     $data = DB::table('cm_sales_contract AS co')
        //         ->select(
        //             DB::raw('@serial_no := @serial_no + 1 AS serial_no'),
        //             "co.*",
        //             "b.b_name",
        //             "u.hr_unit_short_name as hr_unit_name",
        //             "cm_file.file_no"
        //         )
        //         ->leftJoin('mr_buyer AS b', 'b.b_id', '=', 'co.mr_buyer_b_id')
        //         ->leftJoin('hr_unit AS u', 'u.hr_unit_id', '=', 'co.hr_unit_id')
        //         ->leftJoin('cm_sales_contract_order AS sordr', 'co.id', '=', 'sordr.cm_sales_contract_id')
        //         ->leftJoin('mr_order_entry', 'sordr.mr_order_entry_order_id', 'mr_order_entry.order_id')
        //         ->leftJoin('cm_file', 'co.file_no_id', 'cm_file.id')
        //         ->whereIn('co.buyer_status', [1, 2])
        //         ->whereIn('mr_order_entry.created_by', $team)
        //         ->orderBy('co.id', 'desc')
        //         ->groupBy('co.id')
        //         ->get();

        // } else {
        //     dd('ok');
        //     DB::statement(DB::raw('set @serial_no=0'));
        //     $data = DB::table('cm_sales_contract AS co')
        //         ->select(
        //             DB::raw('@serial_no := @serial_no + 1 AS serial_no'),
        //             "co.*",
        //             "b.b_name",
        //             "u.hr_unit_short_name as hr_unit_name",
        //             "cm_file.file_no"
        //         )
        //         ->leftJoin('mr_buyer AS b', 'b.b_id', '=', 'co.mr_buyer_b_id')
        //         ->leftJoin('hr_unit AS u', 'u.hr_unit_id', '=', 'co.hr_unit_id')
        //         ->leftJoin('cm_sales_contract_order AS sordr', 'co.id', '=', 'sordr.cm_sales_contract_id')
        //         ->leftJoin('mr_order_entry', 'sordr.mr_order_entry_order_id', 'mr_order_entry.order_id')
        //         ->leftJoin('cm_file', 'co.file_no_id', 'cm_file.id')
        //         ->whereIn('co.buyer_status', [1, 2])
        //         ->orderBy('co.id', 'desc')
        //         ->groupBy('co.id')
        //         ->get();
        // }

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

            $cm_pi_all = DB::table("cm_pi_master")->where('btb_status',1)->get();

            $salesContractAmend = SalesContractAmend::get();
            // $salesContractAmend = $amendInfo->where('lock_status',1);
            $salesContractFile = DB::table('mr_file')->where('subject_type', 'sales_contract')->groupBy('subject_id')->get();
    
            $data = collect($data)->map(function ($q) use ($salesContractAmend, $salesContractFile, $cm_pi_all) {
              
                $q->last_amend_id = $salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->id;
                $q->last_amend_no = $salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->amend_no;
                $q->last_amend_lock_status = $salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->lock_status;
                $last_locked_amend_no = $salesContractAmend->where('cm_sales_contract_id', $q->id)->where('lock_status',1)->last()->amend_no??null;
                $last_amend_date = date('d-m-Y', strtotime($salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->elc_amend_date??null));

                if($q->last_amend_no == 0 && ($q->last_amend_lock_status == 2 || $q->last_amend_lock_status ==0)){
                    $contract_value = $salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->contract_value??0;
                    $q->contract_qty = $salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->contract_qty??0;
                    $q->contract_value = number_format($contract_value,2,'.','');
                    $q->amend_info = $q->last_amend_no .' ( '. $last_amend_date .' )';
                    $q->btb_status = $salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->btb_status??null;
                    $q->lock_status = $q->last_amend_lock_status;
                    $q->sent_by = $salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->sent_by??null;
                    $q->created_by = $salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->created_by??null;
                    $q->last_locked_amend_id = $salesContractAmend->where('cm_sales_contract_id', $q->id)->last()->id??null;
                }else{
                    $contract_value = $salesContractAmend->where('cm_sales_contract_id', $q->id)->where('lock_status',1)->last()->contract_value??0;
                    $q->contract_qty = $salesContractAmend->where('cm_sales_contract_id', $q->id)->where('lock_status',1)->last()->contract_qty??0;
                    $q->contract_value = number_format($contract_value,2,'.','');
                    $q->amend_info = $last_locked_amend_no .' ( '. $last_amend_date .' )';
                    $q->btb_status = $salesContractAmend->where('cm_sales_contract_id', $q->id)->where('lock_status',1)->last()->btb_status??null;
                    $q->lock_status = $salesContractAmend->where('cm_sales_contract_id', $q->id)->where('lock_status',1)->last()->lock_status??null;
                    $q->sent_by = $salesContractAmend->where('cm_sales_contract_id', $q->id)->where('lock_status',1)->last()->sent_by??null;
                    $q->created_by = $salesContractAmend->where('cm_sales_contract_id', $q->id)->where('lock_status',1)->last()->created_by??null;
                    $q->last_locked_amend_id = $salesContractAmend->where('cm_sales_contract_id', $q->id)->where('lock_status',1)->last()->id??null;
                }

                $q->amend_date = $last_amend_date;

                $q->march_sales_contract_pdf = '/merch/sales_contract/report_pdf_download/'.$q->id;
                if($q->mr_buyer_b_id==47 && $q->last_amend_no != 0)
                {
                    $q->march_amendment_pdf = '/merch/sales_contract/report_amend_pdf_download/'.$q->id;
                }
                else
                {
                    $q->march_amendment_pdf = '';
                }
                if($q->mr_buyer_b_id==44)
                {
                    $q->comm_sales_contract_pdf = '/merch/sales_contract/report_pdf_download/'.$q->id.'?type=comm_sales_contract';
                }
                else
                {
                    $q->comm_sales_contract_pdf = '';
                }
                
                
    
                if( $q->last_amend_id == $q->last_locked_amend_id && $q->btb_status==0 && $q->lock_status == 1){
                    $q->last_amend_status = 0; // last amendment and btb not done and not returned
                    $q->status_color = 'bg-danger'; 
                }else if($q->last_amend_id== $q->last_locked_amend_id && $q->btb_status==0 && ($q->lock_status == 2 || $q->lock_status == 0)){
                    $q->last_amend_status = 2; // last amendment and btb not done and already returned
                    $q->status_color = 'bg-warning'; 
                }else if ($q->last_amend_id== $q->last_locked_amend_id && $q->btb_status==1 && $q->lock_status == 1){
                    $q->last_amend_status = 1; // last amendment and btb done and not returned
                    $q->status_color = 'bg-success'; 
                }else if ($q->last_amend_id!= $q->last_locked_amend_id && $q->btb_status==0 && $q->lock_status == 1){
                    $q->last_amend_status = 3; // not last amendment and btb done and not returned
                    $q->status_color = 'bg-warning'; 
                }
    
    
                $q->file_exists = false;
                if ($salesContractFile->where('subject_id', $q->id)->first()) {
                    $q->file_exists = true;
                }
                $q->file_exists = true;


                $cm_pi = collect($cm_pi_all)->where('contract_id',$q->id)->all();
                if(!empty( $cm_pi))
                {
                $ref_pi_id = collect($cm_pi)->whereNotNull('ref_pi_id')->pluck('ref_pi_id')->all();
                $btb_pi = collect($cm_pi)->map(function($q){
                    $q->pi_value = $q->revision_status == 1 ?  $q->pi_revision_value :  $q->total_pi_value;//pi value only for showing
                    $q->total_pi_value = $q->ref_pi_id ? number_format($q->pi_value - $q->ref_pi_value,2,'.','') : $q->pi_value;
                    return $q;
                });
                if(count($ref_pi_id) > 0)
                {
                    $contract_btb_value = collect($btb_pi)->whereNotIn('ref_pi_id',$ref_pi_id)->groupBy('contract_id')->map(function($q){
                        return number_format(collect($q)->sum('total_pi_value'),2,'.','');
                    });
                }
                else
                {
                    $contract_btb_value = collect($btb_pi)->groupBy('contract_id')->map(function($q){
                        return number_format(collect($q)->sum('total_pi_value'),2,'.','');
                    });
                }
             
                $q->btb_value = $contract_btb_value[$q->id];
                $q->percentage = $q->contract_value > 0 ? number_format(($q->btb_value/$q->contract_value) * 100,2,'.','') : 0;
              
            }
            else
            {
                $q->btb_value = '';
                $q->percentage = '';
            }

                return $q;
            });
            // dd($data);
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
                // <a href=" . url('merch/sales_contract/sales_contract_delete/' . $data->id) . " class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Delete\">
                // <center><i class=\"ace-icon fa fa-trash icon-color-delete\"></i></center>

                // </a>
                // <a href=".url('merch/sample/sample_requisition_edit/'.$data->mr_booking_id)." class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Edit\">
                // <center><i class=\"ace-icon fa fa-pencil icon-color-edit\"></i></center>

                // </a>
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
            ->get()->keyBy('id');
        $data['total_qty'] = collect($amend)->sum('contract_qty');
        $data['total_value'] = collect($amend)->sum('contract_value');

        // $data['bank']=DB::table('bank')->whereNull('deleted_at')->select('bank_name','id')->get();

        $data['bank'] = Bank::with('branch')->where('status', 1)->orderByDesc('id')->get();
        $data['branch'] = Branch::where('status', 1)->get();

        $data['file'] = DB::table('cm_file')->select('id', 'file_no')->get();
        // $data['currency_mode']=collect(currency_mode())->map(function ($value,$key) {
        //     $q=[];
        //     $q['label']=$value;
        //     $q['key']=$key;
        //     return $q;
        // });
        $data['currency_mode'] = Currency::get();

        return view('commercial.export.salescontract.salescontract_edit', compact('data'));

        // $buyer=Buyer::pluck('b_name','b_id');
        // $bank=Bank::pluck('bank_name','id');
        // $country=Country::pluck('cnt_name','cnt_id');
        // $unit=Unit::pluck('hr_unit_name','hr_unit_id');
        // $sales=SalesContract::where('id',$id)->first();
        // // dd($sales);

        // $amend= SalesContractAmend::where('cm_sales_contract_id', $id)
        //                                         ->where('amend_no', 0)
        //                                         ->first();
        // // dd($amend);
        // $sales_order = DB::table('cm_sales_contract_order AS co')
        //                 ->select([
        //                     "co.*",
        //                     "m.order_code",
        //                     "m.order_id",
        //                     "m.order_qty",
        //                     "m.order_delivery_date",
        //                     "b.agent_fob"
        //                 ])
        //                 ->leftJoin('mr_order_entry AS m', 'm.order_id', '=', 'co.mr_order_entry_order_id')
        //                 ->leftJoin('mr_order_bom_other_costing AS b', 'b.mr_order_entry_order_id', '=', 'm.order_id')
        //                 ->where('co.cm_sales_contract_amend_id', $amend->id)
        //                 ->get();
        //     foreach ($sales_order as $sales_con) {
        //         $sales_con->po_delivery_date= DB::table("mr_purchase_order")
        //                                         ->where('mr_order_entry_order_id', $sales_con->mr_order_entry_order_id)
        //                                         ->orderBy('po_ex_fty', "DESC")
        //                                         ->pluck('po_ex_fty')
        //                                         ->first();

        //     }

        // $orderLists = DB::table('cm_sales_contract_order AS sco')
        //                 ->select(
        //                     "sco.*",
        //                     "o.order_code",
        //                     "o.order_id",
        //                     "o.order_qty",
        //                     "b.agent_fob",
        //               "st.stl_no as style_no",
        //                     "o.order_delivery_date"
        //                 )
        //                 ->leftJoin('mr_order_entry AS o', 'o.order_id', 'sco.mr_order_entry_order_id')
        //                 ->leftJoin('mr_order_bom_other_costing AS b', 'b.mr_order_entry_order_id', '=', 'sco.mr_order_entry_order_id')
        //           ->leftJoin('mr_style AS st', 'st.stl_id', '=', 'o.mr_style_stl_id')
        //                 ->where('sco.cm_sales_contract_amend_id', $amend->id)
        //                 ->get();
        // foreach ($orderLists as $eachOrder) {
        //         $eachOrder->po_delivery_date= DB::table("mr_purchase_order")
        //                                         ->where('mr_order_entry_order_id', $eachOrder->order_id)
        //                                         ->orderBy('po_ex_fty', "DESC")
        //                                         ->pluck('po_ex_fty')
        //                                         ->first();

        //     }

        // return view('commercial/export/salescontract/salescontract_edit_copy', compact('buyer','bank','unit','sales', 'amend', 'sales_order','orderLists'));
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

    public function viewSalesContract($id)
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

        $data['sales_order'] = DB::table('cm_sales_contract_order AS co')
            ->select([
                "co.*",
                "m.order_code",
                "m.order_id",
                "m.order_qty",
                "m.order_delivery_date",
                "b.agent_fob",
                "s.stl_no",
            ])
            ->leftJoin('mr_order_entry AS m', 'm.order_id', '=', 'co.mr_order_entry_order_id')
            ->leftJoin('mr_order_bom_other_costing AS b', 'b.mr_order_entry_order_id', '=', 'm.order_id')
            ->leftJoin('mr_style AS s', 's.stl_id', '=', 'm.mr_style_stl_id')
            ->orderBy('co.cm_sales_contract_amend_id', 'ASC')
            ->get()
            ->groupBy('cm_sales_contract_amend_id');

        $data['amendData'] = collect($data['amend'])->map(function ($q, $k) use ($data) {
            $q->details = $data['sales_order'][$q->id] ?? [];
            return $q;
        });
        // dd($data);

        $data['bank'] = Bank::pluck('bank_name','id');
        $data['branch'] = Branch::pluck('branch_name','id');
        $data['file'] = DB::table('cm_file')->pluck('file_no','id');
        $data['currency_mode'] = Currency::pluck('currency_name','id');

        return view('commercial.export.salescontract.salescontract_view', compact('data'));
    }
    public function insert_bank_and_file_data(Request $request)
    {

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
                ]);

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
    // public function returnToMerch(Request $request)
    // {
    //     DB::beginTransaction();
    //     try {
    //         $user = Auth::user();
    //         DB::table('mbmcomm.return_history')->insert([
    //             'master_id' => $request->selected_sales_contact_id,
    //             'type' => 'sales_contract',
    //             'comment' => $request->comment,
    //             'returned_by' => $user->id,
    //         ]);
    //         DB::table('cm_sales_contract')->where('id', $request->selected_sales_contact_id)->update(['buyer_status' => 2]);

    //         $userName = $user->name;
    //         // Notification
    //         $mr_buyer_b_id = DB::table('cm_sales_contract')->where('id', $request->selected_sales_contact_id)->first()->mr_buyer_b_id ?? null;

    //         if ($mr_buyer_b_id) {
    //             $users = User::permission('Receiver for Return Salse Contact')->get();
    //             $users = collect($users)->map(function ($q) use ($mr_buyer_b_id) {
    //                 $buyerData = explode(',', $q->buyer_permissions);
    //                 if (in_array($mr_buyer_b_id, $buyerData)) {
    //                     return $q;
    //                 }
    //                 return null;
    //             })->filter();

    //             if (count($users) != 0) {
    //                 foreach ($users as $user) {
    //                     $notification_data = [];
    //                     $notification_data['url'] = url('/merch/sales_contract/sales_contract_report/' . $request->selected_sales_contact_id);
    //                     $notification_data['title'] = 'Sales Contact return from Commercial ' . $userName . ' for this reason- ' . $request->comment;

    //                     $user->notify((new SalesContactReturn($notification_data))->delay(now()->addSeconds(2)));
    //                 }
    //             }
    //         }

    //         DB::commit();
    //         $data['type'] = 'success';
    //         $data['message'] = 'Successfully Return to Merchandiser';

    //         return response($data);
    //     } catch (\Exception $e) {
    //         DB::rollback();
    //         $data['message'] = $e->getMessage();
    //         return response($data);
    //     }

    // }
    public function returnAmendToMerch(Request $request)
    {

        DB::beginTransaction();
        try {

            if(!empty($request["contractInfo"]["sent_by"])){
                $user = User::where('id',$request["contractInfo"]["sent_by"])->first();
            }else{
                $user = User::where('id',$request["contractInfo"]["created_by"])->first();
            }
            

            $sales_contract_id = $request["contractInfo"]["id"];
            DB::table('mbmcomm.return_history')->insert([
                'master_id' => $sales_contract_id,
                'type' => 'sales_contract_amendment',
                'comment' => $request->commentAmendment,
                'returned_by' => $user["id"],
            ]);
            if($request["contractInfo"]["last_amend_no"] ==0){
                DB::table('cm_sales_contract')->where('id', $sales_contract_id)->update(['buyer_status' => 2]);
                DB::table('cm_sales_contract_amend')->where('id', $request["contractInfo"]["last_amend_id"])->update(['lock_status' => 2]);
            }else{
                DB::table('cm_sales_contract_amend')->where('id', $request["contractInfo"]["last_amend_id"])->update(['lock_status' => 2]);
            }
            

            $userName = $user["name"];

            if (!empty($user)) {
                $notification_data = [];
                    $notification_data['url'] = url('/merch/sales_contract/sales_contract_report/' . $sales_contract_id);
                    $notification_data['title'] = 'Sales Contact return from Commercial ' . $userName . ' for this reason- ' . $request->commentAmendment;

                    $user->notify((new SalesContactReturn($notification_data))->delay(now()->addSeconds(2)));
            }

            DB::commit();
            $data['amend_no'] = $request["contractInfo"]["amend_no"];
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
        $sales_contract->current_date = date('F d, Y');
        // $sales_contract->value = collect($sales_contract_amend)->groupBy('amend_no')->first()->sum('contract_value');
        $sales_contract->value = $sales_contract_amend->last()->contract_value??0;
        $sales_contract->buyer_address = $buyer_address;

        // dd($id,$sales_contract,$sales_contract_amend);
        return response()->json($sales_contract);
    }

    public function amend_list(int $id)
    {
        $sales_contract_amend = DB::table('cm_sales_contract_amend')
        ->select('amend_no')
        ->where([['cm_sales_contract_id',$id],['amend_no','<>',0]])
        ->distinct()
        ->orderBy('amend_no','asc')
        ->get();
        return response()->json($sales_contract_amend);
    }

    public function lc_amendment_forwarding(Request $request)
    {
        // dd(sort($request->amend_list));
        $amend_list = $request->amend_list;
        $sales_contract = DB::table('cm_sales_contract as sc')
        ->leftJoin('mr_buyer as b','sc.mr_buyer_b_id','b.b_id')
        ->leftJoin('bank_branch AS bb','sc.lc_bank_branch_id','bb.id')
        ->leftJoin('bank AS bn','sc.lc_open_bank_id','bn.id')
        ->leftJoin('cm_file AS f','sc.file_no_id','f.id')
        ->leftJoin('hr_unit AS u','sc.hr_unit_id','u.hr_unit_id')
        ->leftJoin('currencies AS c','sc.currency_id','c.id')
        ->select('sc.lc_contract_no',DB::raw('DATE_FORMAT(sc.contract_issue_date,"%d-%m-%Y") as contract_date'),
        'f.file_no','bn.bank_name','bb.branch_name','bb.address as bank_address','b.b_name','b.b_country','u.hr_unit_name',
        'u.hr_unit_short_name','sc.mr_buyer_b_id','u.hr_unit_address','u.hr_unit_telephone','u.hr_unit_logo','c.currency_symbol')
        ->where('sc.id',$request->sc_id)
        ->first();

        $sales_contract_amend = DB::table('cm_sales_contract_amend')
        ->select('amend_no','contract_value',DB::raw('DATE_FORMAT(elc_amend_date,"%d-%m-%Y") as amend_date'))
        ->where('cm_sales_contract_id',$request->sc_id)
        ->orderBy('amend_no','asc')
        ->get();

        $buyer_address = DB::table('buyer_addresses')->where('mr_buyer_id',$sales_contract->mr_buyer_b_id)->value('address');

        $sales_contract->code = $sales_contract->file_no.'/'.date('Y');
        $sales_contract->current_date = date('F d, Y');
        $sales_contract->amends = [];
        foreach($amend_list as $key => $amend)
        {
            $preAmendData =  collect($sales_contract_amend)->where('amend_no',$amend-1);
            $amendData =  collect($sales_contract_amend)->where('amend_no',$amend);
            $amend_value = abs(($preAmendData->first()->contract_value??0) - ($amendData->first()->contract_value??0));
            $sales_contract->amends[$key]['amend_no'] = sprintf("%02d", $amend);;
            $sales_contract->amends[$key]['amend_date'] = $amendData->count() > 0 ? $amendData->first()->amend_date : '';
            // $sales_contract->amends[$key]['amend_value'] = $amendData->count() > 0 ? number_format($amendData->sum('contract_value'),2,'.',',') : 0;
            $sales_contract->amends[$key]['amend_value'] = $amendData->count() > 0 ? number_format($amend_value,2,'.',',') : 0;
            // $sales_contract->amends[$key]['after_amend_currenct_value'] = $amendData->count() > 0 ?  number_format(collect($sales_contract_amend)->where('amend_no','<=',$amend)->sum('contract_value'),2,'.',',') : 0;
            $sales_contract->amends[$key]['after_amend_currenct_value'] = $amendData->count() > 0 ? number_format($amendData->sum('contract_value'),2,'.',',') : 0;
        }
        $sales_contract->amend_list = rtrim(implode(', ',collect($sales_contract->amends)->pluck('amend_no')->all()),',')  ;
        $sales_contract->buyer_address = $buyer_address;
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
}
