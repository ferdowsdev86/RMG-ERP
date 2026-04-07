<?php
namespace App\Http\Controllers\Merch\Salescontract;

use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Jobs\SendEmailToBuyerWithAttachment;
use App\Models\Commercial\Bank;
use App\Models\Commercial\SalesContract;
use App\Models\Commercial\SalesContractAmend;
use App\Models\Commercial\SalesContractHistory;
use App\Models\Commercial\SalesContractOrder;
use App\Models\Hr\Unit;
use App\Models\Inventory\MrOrderEntry;
use App\Models\Merch\Buyer;
use App\Models\Merch\Country;
use App\Models\Merch\MrCommonApproval;
use App\Models\Merch\MrFile;
use App\Models\Merch\MrTnaAction;
use App\Notifications\Merch\NotifyEmailWithAttachment;
use App\Notifications\Merch\SalesContractApprovalNotification;
use App\Notifications\SendEmailWithAttachment;
use App\Packages\QueryExtra\QueryExtra;
use App\User;
use Auth;
use Barryvdh\DomPDF\Facade as PDF;
use DataTables;
use File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Rap2hpoutre\FastExcel\FastExcel;
use Validator;


class SalesContractController extends Controller
{
    # show form
    public function entryForm()
    {
        $buyer = Buyer::pluck("b_name", "b_id");
        $bank = Bank::pluck("bank_name", "id");
        //$bank=null;
        $country = Country::pluck("cnt_name", "cnt_id");
        $unit = Unit::pluck("hr_unit_name", "hr_unit_id");
        $brand = collect(brand_by_id())->pluck("br_name", "br_id");
        return view("merch.salescontract.salescontract_entry",compact("buyer", "bank", "unit", "brand"));
    }

    # Contract list
    public function getContractList(Request $request)
    {
        if($request->unit_id == null){
            return '';
        }
        if($request->b_id == null){
            return '';
        }

        $list = 1;

        if($request->b_id == 68){
            $request->lsa_status = 1;
            $queryList = SalesContract::where("hr_unit_id", $request->unit_id)
            ->where("mr_buyer_b_id", $request->b_id)
            ->where('contract_no_by', 'In House');
            if(isset($request->lsa_status) && $request->lsa_status == 1){
                $queryList->where('lsa_status', 1);
            }else{
                $queryList->where('lsa_status', 0);
            }
            $maxLcNo = $queryList->orderBy('id','desc')->pluck('lc_contract_no')->first();
            $unitName = strtoupper(unit_by_id()[$request->unit_id]['hr_unit_name'])??"MBM";
            $lsa = '';
            $unitName = substr($unitName,0,3);
            /*if(isset($request->lsa_status) && $request->lsa_status == 1){
                $lsa = 'ARAL';
                $replaces = ['LEV',$unitName, date('Y'), date('Y', strtotime('-1 year')), $lsa, '/'];
            }else{
                $replaces = ['LEV',$unitName, date('Y'), date('Y', strtotime('-1 year')), '/'];
            }*/
            $lsa = 'ARAL';
            $replaces = ['LEV',$unitName, date('Y'), date('Y', strtotime('-1 year')), $lsa, '/'];
            $repNo = str_replace($replaces, '', $maxLcNo);
            
            if(is_numeric($repNo)){
                $order = (int)$repNo;
            }else{
                $order = $queryList->count();
            }
        }else{
            $orderList = SalesContract::where("hr_unit_id", $request->unit_id)
            ->where("mr_buyer_b_id", $request->b_id)
            ->get();
            $order = $orderList->count();
        }
        
        $list = $order + $list;
        if (strlen($list) == 1) {
            $list = "0" . $list;
        }
        return $list;
    }

    # Order list
    public function getOrderList(Request $request)
    {
        $list = "";

        $amendOderList = [];

        $query = DB::table("mr_order_entry AS m")
            ->select(
                "m.order_code",
                "m.order_id",
                "m.order_qty",
                "m.mr_style_stl_id",
                "m.order_delivery_date",
                "st.stl_no as style_no",
                "st.stl_garment_description",
                "ms.se_name",
                "st.stl_year",
                "mb.br_name",
                "b.agent_fob",
                "m.created_by",
                "m.order_type",
                "m.lsa_status",
                "m.mr_buyer_b_id",
            )
            ->leftJoin(
                "mr_order_bom_other_costing AS b",
                "b.mr_order_entry_order_id",
                "=",
                "m.order_id"
            )
            ->leftJoin("mr_style AS st", "st.stl_id", "=", "m.mr_style_stl_id")
            ->leftJoin("mr_brand AS mb", "mb.br_id", "=", "m.mr_brand_br_id")
            ->leftJoin("mr_season AS ms", "ms.se_id", "=", "m.mr_season_se_id")
            ->where("m.mr_buyer_b_id", $request->buyer_id)
            ->where('m.unit_id', $request->unit_id)
            ->when(isset($request->lsa_status) && in_array($request->lsa_status,[1,2]),function($q) use ($request){
                if($request->lsa_status == 1)
                {
                    $lsa_status = 'LSA';
                }elseif ($request->lsa_status == 2) {
                    $lsa_status = 'NON LSA';
                }
                $q->where('m.lsa_status',$lsa_status);
            })
            ->where("m.sales_contract_status", "!=", 1)
            ->where("m.order_qty", ">", 0)
            ->orderBy("m.order_delivery_date", "ASC");
        // if ($request->buyer_id != 68 && $request->buyer_id != 44) {
        //     $query->where("m.unit_id", $request->unit_id);
        // }
        $orderList = $query->get();

        $order_ids = collect($orderList)
            ->pluck("order_id")
            ->unique();
        // dd($orderList);
        $fabric_info = DB::table("mr_order_bom_costing_booking as a")
            ->leftJoin(
                "mr_supplier AS b",
                "b.sup_id",
                "=",
                "a.mr_supplier_sup_id"
            )
            ->leftJoin("mr_article AS c", "c.id", "=", "a.mr_article_id")
            ->whereIn("order_id", $order_ids)
            ->whereIn("mr_cat_item_id", [23, 227])
            ->select(
                "a.order_id",
                "a.mr_supplier_sup_id",
                "a.mr_article_id",
                "b.sup_name",
                "c.art_name"
            )
            ->get()
            ->keyBy("order_id");
        $users = DB::table("users")->pluck('name','id');


        $orderList = collect($orderList)->map(function ($q) use ($fabric_info,$users) {
            $q->fabric_sup_id = isset(
                $fabric_info[$q->order_id]->mr_supplier_sup_id
            )
                ? $fabric_info[$q->order_id]->mr_supplier_sup_id
                : "";
            $q->fabric_sup_name = isset($fabric_info[$q->order_id]->sup_name)
                ? $fabric_info[$q->order_id]->sup_name
                : "";
            $q->fabric_art_id = isset($fabric_info[$q->order_id]->mr_article_id)
                ? $fabric_info[$q->order_id]->mr_article_id
                : "";
            $q->fabric_art_name = isset($fabric_info[$q->order_id]->art_name)
                ? $fabric_info[$q->order_id]->art_name
                : "";
            $q->creator_name = isset($users[$q->created_by])
            ? $users[$q->created_by]
            : "";

            if($q->order_type == 1){
                $order_type = 'Bulk';
            }else if($q->order_type == 2){
                $order_type = 'FOC';
            }else if ($q->order_type ==3){
                $order_type = 'Combine';
            }else if ($q->order_type ==4){
                $order_type = 'Chemical';

            }else if ($q->order_type ==5){
                $order_type = 'SMS';
            }else{
                $order_type = 'Not Defined';
            }
            $q->order_type_text = $order_type;

            return $q;
        })->unique('order_code');

        // dd($orderList);
        $list = view("merch.salescontract.sales_contract_order_list",compact("orderList", "amendOderList"))->render();
        return $list;
    }

    # Order list
    public function getOrderListForAmendment(Request $request)
    {
        // dd($request->all());
        $list = "";
        $amendmentId = $request->amendment_id;
        $contract_id = $request->contract_id;
        $amendOderInfo = DB::table("cm_sales_contract_order")
            ->where("cm_sales_contract_amend_id", $amendmentId)
            ->get()
            ->keyBy("mr_order_entry_order_id");

        $common_destination = "LSE";
        if (!empty(array_values($amendOderInfo->toArray())[0]->destination)) {
            $common_destination = array_values($amendOderInfo->toArray())[0]
                ->destination;
        } else {
            $common_destination = array_values($amendOderInfo->toArray())[
                count($amendOderInfo) - 1
            ]->destination;
        }

        $amendOderList = collect($amendOderInfo)
            ->pluck("mr_order_entry_order_id")->unique()
            ->toArray();


        $contractOderInfo = DB::table("cm_sales_contract_order")
            ->where("cm_sales_contract_id", $contract_id)
            ->get()
            ->keyBy("mr_order_entry_order_id");

        $contractOrderIds = collect($contractOderInfo)
            ->pluck("mr_order_entry_order_id")
            ->toArray();

        $users = DB::table("users")->pluck('name','id');

        if ($request->is_amend != 1) {
            $query = DB::table("mr_order_entry AS m")
                ->select(
                    "m.order_code",
                    "m.order_id",
                    "m.order_qty",
                    "m.mr_style_stl_id",
                    "m.order_delivery_date",
                    "st.stl_no as style_no",
                    "st.stl_garment_description",
                    "ms.se_name",
                    "st.stl_year",
                    "mb.br_name",
                    "b.agent_fob",
                    "m.created_by",
                    "m.order_type",
                    "m.mr_buyer_b_id",
                    "m.lsa_status",
                )
                ->leftJoin(
                    "mr_order_bom_other_costing AS b",
                    "b.mr_order_entry_order_id",
                    "=",
                    "m.order_id"
                )
                ->leftJoin(
                    "mr_style AS st",
                    "st.stl_id",
                    "=",
                    "m.mr_style_stl_id"
                )
                ->leftJoin(
                    "mr_brand AS mb",
                    "mb.br_id",
                    "=",
                    "m.mr_brand_br_id"
                )
                ->leftJoin(
                    "mr_season AS ms",
                    "ms.se_id",
                    "=",
                    "m.mr_season_se_id"
                )
                ->where("m.mr_buyer_b_id", $request->buyer_id)
                ->where("m.unit_id", $request->unit_id)
                // ->whereNotIn('m.order_id', DB::table('cm_sales_contract_order')
                // ->whereNotIn('cm_sales_contract_amend_id',[$amendmentId ])->pluck('mr_order_entry_order_id'))
                ->where("m.sales_contract_status", "!=", 1)
                ->where("m.order_qty", ">", 0)
                ->when(isset($request->lsa_status) && in_array($request->lsa_status,[1,2]),function($q) use ($request){
                    if($request->lsa_status == 1)
                    {
                        $lsa_status = 'LSA';
                    }elseif ($request->lsa_status == 2) {
                        $lsa_status= 'NON LSA';
                    }
                    $q->where('m.lsa_status',$lsa_status);
                })
                ->orderBy("m.order_delivery_date", "ASC");
            // if ($request->buyer_id != 68 && $request->buyer_id != 44) {
            //     $query->where("m.unit_id", $request->unit_id);
            // }

            $orderQuery = $query->get()->keyBy("order_id");

            $amendmentOrderQuery = DB::table("mr_order_entry AS m")
                ->select(
                    "m.order_code",
                    "m.order_id",
                    "m.order_qty",
                    "m.mr_style_stl_id",
                    "m.order_delivery_date",
                    "st.stl_no as style_no",
                    "st.stl_garment_description",
                    "ms.se_name",
                    "st.stl_year",
                    "mb.br_name",
                    "b.agent_fob",
                    "m.created_by",
                    "m.order_type",
                    "m.mr_buyer_b_id",
                    "m.lsa_status",
                )
                ->leftJoin(
                    "mr_order_bom_other_costing AS b",
                    "b.mr_order_entry_order_id",
                    "=",
                    "m.order_id"
                )
                ->leftJoin(
                    "mr_style AS st",
                    "st.stl_id",
                    "=",
                    "m.mr_style_stl_id"
                )
                ->leftJoin(
                    "mr_brand AS mb",
                    "mb.br_id",
                    "=",
                    "m.mr_brand_br_id"
                )
                ->leftJoin(
                    "mr_season AS ms",
                    "ms.se_id",
                    "=",
                    "m.mr_season_se_id"
                )
                ->where("m.mr_buyer_b_id", $request->buyer_id)
                ->where("m.unit_id", $request->unit_id)
                ->where("m.order_qty", ">", 0)
                ->whereIn("m.order_id", $amendOderList)

                ->orderBy("m.order_delivery_date", "ASC");
            if(!empty($amendOderList)) {
                $amendmentOrderQuery->orWhereIn('m.order_id', $amendOderList);
            }
            // if ($request->buyer_id != 68 && $request->buyer_id != 44) {
            //     $amendmentOrderQuery->where("m.unit_id", $request->unit_id);
            // }

            $amendmentOrder = $amendmentOrderQuery->get()->keyBy("order_id");
            $orderInfo = array_merge(
                $amendmentOrder->toArray(),
                $orderQuery->toArray()
            );

            $order_ids = collect($orderInfo)
                ->pluck("order_id")
                ->unique();
            // dd($orderList);
            $fabric_info = DB::table("mr_order_bom_costing_booking as a")
                ->leftJoin(
                    "mr_supplier AS b",
                    "b.sup_id",
                    "=",
                    "a.mr_supplier_sup_id"
                )
                ->leftJoin("mr_article AS c", "c.id", "=", "a.mr_article_id")
                ->whereIn("order_id", $order_ids)
                ->whereIn("mr_cat_item_id", [23, 227])
                ->select(
                    "a.order_id",
                    "a.mr_supplier_sup_id",
                    "a.mr_article_id",
                    "b.sup_name",
                    "c.art_name"
                )
                ->get()
                ->keyBy("order_id");


            $orderList = collect($orderInfo)->map(function ($q) use (
                $amendOderInfo,
                $fabric_info,$users
            ) {
                $q->destination =
                    $amendOderInfo[$q->order_id]->destination ?? "";
                $q->additional_cost =
                    $amendOderInfo[$q->order_id]->additional_cost ?? 0;
                $q->sales_order_id = isset($amendOderInfo[$q->order_id]->id)
                    ? $amendOderInfo[$q->order_id]->id
                    : null;

                $q->fabric_sup_id = isset(
                    $fabric_info[$q->order_id]->mr_supplier_sup_id
                )
                    ? $fabric_info[$q->order_id]->mr_supplier_sup_id
                    : "";
                $q->fabric_sup_name = isset(
                    $fabric_info[$q->order_id]->sup_name
                )
                    ? $fabric_info[$q->order_id]->sup_name
                    : "";
                $q->fabric_art_id = isset(
                    $fabric_info[$q->order_id]->mr_article_id
                )
                    ? $fabric_info[$q->order_id]->mr_article_id
                    : "";
                $q->fabric_art_name = isset(
                    $fabric_info[$q->order_id]->art_name
                )
                    ? $fabric_info[$q->order_id]->art_name
                    : "";
                $q->creator_name = isset($users[$q->created_by])
                ? $users[$q->created_by]
                : "";

                if($q->order_type == 1){
                    $order_type = 'Bulk';
                }else if($q->order_type == 2){
                    $order_type = 'FOC';
                }else if ($q->order_type ==3){
                    $order_type = 'Combine';
                }else if ($q->order_type ==4){
                    $order_type = 'Chemical';

                }else if ($q->order_type ==5){
                    $order_type = 'SMS';
                }else{
                    $order_type = 'Not Defined';
                }
                $q->order_type_text = $order_type;

                return $q;
            })->unique('order_code');
            // dd($orderList);
            $list = view(
                "merch.salescontract.order_list_amend",
                compact("orderList", "amendOderList", "common_destination")
            )->render();
        } else {
            $query = DB::table("mr_order_entry AS m")
                ->select(
                    "m.order_code",
                    "m.order_id",
                    "m.order_qty",
                    "m.mr_style_stl_id",
                    "m.order_delivery_date",
                    "st.stl_no as style_no",
                    "st.stl_garment_description",
                    "ms.se_name",
                    "st.stl_year",
                    "mb.br_name",
                    "b.agent_fob",
                    "m.created_by",
                    "m.order_type",
                    "m.mr_buyer_b_id",
                    "m.lsa_status",
                )
                ->leftJoin(
                    "mr_order_bom_other_costing AS b",
                    "b.mr_order_entry_order_id",
                    "=",
                    "m.order_id"
                )
                ->leftJoin(
                    "mr_style AS st",
                    "st.stl_id",
                    "=",
                    "m.mr_style_stl_id"
                )
                ->leftJoin(
                    "mr_brand AS mb",
                    "mb.br_id",
                    "=",
                    "m.mr_brand_br_id"
                )
                ->leftJoin(
                    "mr_season AS ms",
                    "ms.se_id",
                    "=",
                    "m.mr_season_se_id"
                )
                ->where("m.mr_buyer_b_id", $request->buyer_id)
                ->where('m.unit_id', $request->unit_id)
                ->where("m.sales_contract_status", "!=", 1)
                ->where("m.order_qty", ">", 0)
                ->when(isset($request->lsa_status) && in_array($request->lsa_status,[1,2]),function($q) use ($request){
                    if($request->lsa_status == 1)
                    {
                        $lsa_status = 'LSA';
                    }elseif ($request->lsa_status == 2) {
                        $lsa_status= 'NON LSA';
                    }
                    $q->where('m.lsa_status',$lsa_status);
                })
                ->orderBy("m.order_delivery_date", "ASC");
            // if ($request->buyer_id != 68 && $request->buyer_id != 44) {
            //     $query->where("m.unit_id", $request->unit_id);
            // }
            if(!empty($amendOderList)) {
                $query->orWhereIn('m.order_id', $amendOderList);
            }
            $orderQuery = $query->get()->keyBy("order_id");

            // dd($orderQuery);

            $contractOrderQuery = DB::table("mr_order_entry AS m")
                ->select(
                    "m.order_code",
                    "m.order_id",
                    "m.order_qty",
                    "m.mr_style_stl_id",
                    "m.order_delivery_date",
                    "st.stl_no as style_no",
                    "st.stl_garment_description",
                    "ms.se_name",
                    "st.stl_year",
                    "mb.br_name",
                    "b.agent_fob",
                    "m.created_by",
                    "m.order_type",
                    "m.mr_buyer_b_id",
                    "m.lsa_status",
                )
                ->leftJoin(
                    "mr_order_bom_other_costing AS b",
                    "b.mr_order_entry_order_id",
                    "=",
                    "m.order_id"
                )
                ->leftJoin(
                    "mr_style AS st",
                    "st.stl_id",
                    "=",
                    "m.mr_style_stl_id"
                )
                ->leftJoin(
                    "mr_brand AS mb",
                    "mb.br_id",
                    "=",
                    "m.mr_brand_br_id"
                )
                ->leftJoin(
                    "mr_season AS ms",
                    "ms.se_id",
                    "=",
                    "m.mr_season_se_id"
                )
                ->where("m.mr_buyer_b_id", $request->buyer_id)
                ->where("m.unit_id", $request->unit_id)
                ->where("m.order_qty", ">", 0)
                ->whereIn("m.order_id", $amendOderList)
                ->orderBy("m.order_delivery_date", "ASC");
            // if ($request->buyer_id != 68 && $request->buyer_id != 44) {
            //     $contractOrderQuery->where("m.unit_id", $request->unit_id);
            // }
            if(!empty($amendOderList)) {
                $contractOrderQuery->orWhereIn('m.order_id', $amendOderList);
            }
            $salesOrder = $contractOrderQuery->get()->keyBy("order_id");

            $orderInfo = array_merge(
                $salesOrder->toArray(),
                $orderQuery->toArray()
            );

            $order_ids = collect($orderInfo)
                ->pluck("order_id")
                ->unique();
            // dd($orderList);
            $fabric_info = DB::table("mr_order_bom_costing_booking as a")
                ->leftJoin(
                    "mr_supplier AS b",
                    "b.sup_id",
                    "=",
                    "a.mr_supplier_sup_id"
                )
                ->leftJoin("mr_article AS c", "c.id", "=", "a.mr_article_id")
                ->whereIn("order_id", $order_ids)
                ->whereIn("mr_cat_item_id", [23, 227])
                ->select(
                    "a.order_id",
                    "a.mr_supplier_sup_id",
                    "a.mr_article_id",
                    "b.sup_name",
                    "c.art_name"
                )
                ->get()
                ->keyBy("order_id");

            $orderList = collect($orderInfo)->map(function ($q) use (
                $fabric_info,$users
            ) {
                $q->fabric_sup_id = isset(
                    $fabric_info[$q->order_id]->mr_supplier_sup_id
                )
                    ? $fabric_info[$q->order_id]->mr_supplier_sup_id
                    : "";
                $q->fabric_sup_name = isset(
                    $fabric_info[$q->order_id]->sup_name
                )
                    ? $fabric_info[$q->order_id]->sup_name
                    : "";
                $q->fabric_art_id = isset(
                    $fabric_info[$q->order_id]->mr_article_id
                )
                    ? $fabric_info[$q->order_id]->mr_article_id
                    : "";
                $q->fabric_art_name = isset(
                    $fabric_info[$q->order_id]->art_name
                )
                    ? $fabric_info[$q->order_id]->art_name
                    : "";
                $q->creator_name = isset($users[$q->created_by])
                ? $users[$q->created_by]
                : "";

                if($q->order_type == 1){
                    $order_type = 'Bulk';
                }else if($q->order_type == 2){
                    $order_type = 'FOC';
                }else if ($q->order_type ==3){
                    $order_type = 'Combine';
                }else if ($q->order_type ==4){
                    $order_type = 'Chemical';

                }else if ($q->order_type ==5){
                    $order_type = 'SMS';
                }else{
                    $order_type = 'Not Defined';
                }
                $q->order_type_text = $order_type;

                return $q;
            })->unique('order_code');

            $list = view(
                "merch.salescontract.sales_contract_order_list",
                compact("orderList", "amendOderList")
            )->render();
        }

        return $list;
    }

    public function filterOrderListDateWise(Request $request)
    {
        // dd();

        $list = "";
        $amendOderList = [];

        $query = DB::table("mr_order_entry AS m")
            ->select(
                "m.order_code",
                "m.order_id",
                "m.order_qty",
                "m.mr_style_stl_id",
                "m.order_delivery_date",
                "st.stl_no as style_no",
                "st.stl_garment_description",
                "ms.se_name",
                "st.stl_year",
                "mb.br_name",
                "b.agent_fob",
                "m.created_by",
                "m.order_type"
            )
            ->leftJoin(
                "mr_order_bom_other_costing AS b",
                "b.mr_order_entry_order_id",
                "=",
                "m.order_id"
            )
            ->leftJoin("mr_style AS st", "st.stl_id", "=", "m.mr_style_stl_id")
            ->leftJoin("mr_brand AS mb", "mb.br_id", "=", "m.mr_brand_br_id")
            ->leftJoin("mr_season AS ms", "ms.se_id", "=", "m.mr_season_se_id")
            ->where("m.mr_buyer_b_id", $request->buyer_id)
            // ->where('m.unit_id', $request->unit_id)
            ->where("m.sales_contract_status", "!=", 1)
            ->where("m.order_qty", ">", 0)
            ->whereBetween("m.order_delivery_date", [
                $request->toDate,
                $request->fromDate,
            ])
            ->orderBy("m.order_delivery_date", "ASC");
        if (isset($request->brand) && count($request->brand) > 0) {
            $query->whereIn("mb.br_id", $request->brand);
        }

        // if ($request->buyer_id != 68) {
        //     $query->where("m.unit_id", $request->unit_id);
        // }
        $orderList = $query->get();

        $order_ids = collect($orderList)
            ->pluck("order_id")
            ->unique();
        // dd($orderList);
        $fabric_info = DB::table("mr_order_bom_costing_booking as a")
            ->leftJoin(
                "mr_supplier AS b",
                "b.sup_id",
                "=",
                "a.mr_supplier_sup_id"
            )
            ->leftJoin("mr_article AS c", "c.id", "=", "a.mr_article_id")
            ->whereIn("order_id", $order_ids)
            ->whereIn("mr_cat_item_id", [23, 227])
            ->select(
                "a.order_id",
                "a.mr_supplier_sup_id",
                "a.mr_article_id",
                "b.sup_name",
                "c.art_name"
            )
            ->get()
            ->keyBy("order_id");
        $users = DB::table("users")->pluck('name','id');
        $orderList = collect($orderList)->map(function ($q) use ($fabric_info,$users) {
            $q->fabric_sup_id = isset(
                $fabric_info[$q->order_id]->mr_supplier_sup_id
            )
                ? $fabric_info[$q->order_id]->mr_supplier_sup_id
                : "";
            $q->fabric_sup_name = isset($fabric_info[$q->order_id]->sup_name)
                ? $fabric_info[$q->order_id]->sup_name
                : "";
            $q->fabric_art_id = isset($fabric_info[$q->order_id]->mr_article_id)
                ? $fabric_info[$q->order_id]->mr_article_id
                : "";
            $q->fabric_art_name = isset($fabric_info[$q->order_id]->art_name)
                ? $fabric_info[$q->order_id]->art_name
                : "";
            $q->creator_name = isset($users[$q->created_by])
            ? $users[$q->created_by]
            : "";

            if($q->order_type == 1){
                $order_type = 'Bulk';
            }else if($q->order_type == 2){
                $order_type = 'FOC';
            }else if ($q->order_type ==3){
                $order_type = 'Combine';

            }else if ($q->order_type ==4){
                $order_type = 'Chemical';

            }else if ($q->order_type ==5){
                $order_type = 'SMS';
            }else{
                $order_type = 'Not Defined';
            }
            $q->order_type_text = $order_type;

            return $q;
        })->unique('order_code');

        $list = view(
            "merch.salescontract.sales_contract_order_list",
            compact("orderList", "contractOrderIds")
        )->render();
        return $list;
    }

    public function filterOrderListDateWiseForAmend(Request $request)
    {
        $list = "";
        $amendmentId = $request->amendment_id;
        $contract_id = $request->contract_id;
        $amendOderInfo = DB::table("cm_sales_contract_order")
            ->where("cm_sales_contract_amend_id", $amendmentId)
            ->get()
            ->keyBy("mr_order_entry_order_id");
        // dd($amendOderInfo);

        $common_destination = "LSE";
        if (!empty(array_values($amendOderInfo->toArray())[0]->destination)) {
            $common_destination = array_values($amendOderInfo->toArray())[0]
                ->destination;
        } else {
            $common_destination = array_values($amendOderInfo->toArray())[
                count($amendOderInfo) - 1
            ]->destination;
        }

        $amendOderList = collect($amendOderInfo)
            ->pluck("mr_order_entry_order_id")->unique()
            ->toArray();

        $contractOderInfo = DB::table("cm_sales_contract_order")
            ->where("cm_sales_contract_id", $contract_id)
            ->get()
            ->keyBy("mr_order_entry_order_id");

        $contractOrderIds = collect($contractOderInfo)
            ->pluck("mr_order_entry_order_id")
            ->toArray();

        $users = DB::table("users")->pluck('name','id');
        if ($request->is_amend != 1) {
            $query = DB::table("mr_order_entry AS m")
                ->select(
                    "m.order_code",
                    "m.order_id",
                    "m.order_qty",
                    "m.mr_style_stl_id",
                    "m.order_delivery_date",
                    "st.stl_no as style_no",
                    "st.stl_garment_description",
                    "ms.se_name",
                    "st.stl_year",
                    "mb.br_name",
                    "b.agent_fob",
                    "m.created_by",
                    "m.order_type"
                )
                ->leftJoin(
                    "mr_order_bom_other_costing AS b",
                    "b.mr_order_entry_order_id",
                    "=",
                    "m.order_id"
                )
                ->leftJoin(
                    "mr_style AS st",
                    "st.stl_id",
                    "=",
                    "m.mr_style_stl_id"
                )
                ->leftJoin(
                    "mr_brand AS mb",
                    "mb.br_id",
                    "=",
                    "m.mr_brand_br_id"
                )
                ->leftJoin(
                    "mr_season AS ms",
                    "ms.se_id",
                    "=",
                    "m.mr_season_se_id"
                )
                ->where("m.mr_buyer_b_id", $request->buyer_id)
                // ->whereNotIn('m.order_id', DB::table('cm_sales_contract_order')
                //         ->whereNotIn('cm_sales_contract_amend_id', [$amendmentId])->pluck('mr_order_entry_order_id'))
                ->where("m.sales_contract_status", "!=", 1)
                ->where("m.order_qty", ">", 0)
                ->whereBetween("m.order_delivery_date", [
                    $request->toDate,
                    $request->fromDate,
                ])
                ->orderBy("m.order_delivery_date", "ASC");
            // if ($request->buyer_id != 68) {
            //     $query->where("m.unit_id", $request->unit_id);
            // }

            if (isset($request->brand) && count($request->brand) > 0) {
                $query->whereIn("mb.br_id", $request->brand);
            }

            $orderQuery = $query->get()->keyBy("order_id");

            $amendmentOrderQuery = DB::table("mr_order_entry AS m")
                ->select(
                    "m.order_code",
                    "m.order_id",
                    "m.order_qty",
                    "m.mr_style_stl_id",
                    "m.order_delivery_date",
                    "st.stl_no as style_no",
                    "st.stl_garment_description",
                    "ms.se_name",
                    "st.stl_year",
                    "mb.br_name",
                    "b.agent_fob",
                    "m.created_by",
                    "m.order_type"
                )
                ->leftJoin(
                    "mr_order_bom_other_costing AS b",
                    "b.mr_order_entry_order_id",
                    "=",
                    "m.order_id"
                )
                ->leftJoin(
                    "mr_style AS st",
                    "st.stl_id",
                    "=",
                    "m.mr_style_stl_id"
                )
                ->leftJoin(
                    "mr_brand AS mb",
                    "mb.br_id",
                    "=",
                    "m.mr_brand_br_id"
                )
                ->leftJoin(
                    "mr_season AS ms",
                    "ms.se_id",
                    "=",
                    "m.mr_season_se_id"
                )
                ->where("m.mr_buyer_b_id", $request->buyer_id)
                ->where("m.order_qty", ">", 0)
                ->whereIn("m.order_id", $amendOderList)
                ->orderBy("m.order_delivery_date", "ASC");
            // if ($request->buyer_id != 68) {
            //     $amendmentOrderQuery->where("m.unit_id", $request->unit_id);
            // }

            $amendmentOrder = $amendmentOrderQuery->get()->keyBy("order_id");
            $orderInfo = array_merge(
                $amendmentOrder->toArray(),
                $orderQuery->toArray()
            );

            $order_ids = collect($orderInfo)
                ->pluck("order_id")
                ->unique();
            // dd($orderList);
            $fabric_info = DB::table("mr_order_bom_costing_booking as a")
                ->leftJoin(
                    "mr_supplier AS b",
                    "b.sup_id",
                    "=",
                    "a.mr_supplier_sup_id"
                )
                ->leftJoin("mr_article AS c", "c.id", "=", "a.mr_article_id")
                ->whereIn("order_id", $order_ids)
                ->whereIn("mr_cat_item_id", [23, 227])
                ->select(
                    "a.order_id",
                    "a.mr_supplier_sup_id",
                    "a.mr_article_id",
                    "b.sup_name",
                    "c.art_name"
                )
                ->get()
                ->keyBy("order_id");

            $orderList = collect($orderInfo)->map(function ($q) use (
                $amendOderInfo,
                $fabric_info,
                $users
            ) {
                $q->destination =
                    $amendOderInfo[$q->order_id]->destination ?? "";
                $q->additional_cost =
                    $amendOderInfo[$q->order_id]->additional_cost ?? 0;
                $q->sales_order_id = isset($amendOderInfo[$q->order_id]->id)
                    ? $amendOderInfo[$q->order_id]->id
                    : null;

                $q->fabric_sup_id = isset(
                    $fabric_info[$q->order_id]->mr_supplier_sup_id
                )
                    ? $fabric_info[$q->order_id]->mr_supplier_sup_id
                    : "";
                $q->fabric_sup_name = isset(
                    $fabric_info[$q->order_id]->sup_name
                )
                    ? $fabric_info[$q->order_id]->sup_name
                    : "";
                $q->fabric_art_id = isset(
                    $fabric_info[$q->order_id]->mr_article_id
                )
                    ? $fabric_info[$q->order_id]->mr_article_id
                    : "";
                $q->fabric_art_name = isset(
                    $fabric_info[$q->order_id]->art_name
                )
                    ? $fabric_info[$q->order_id]->art_name
                    : "";
                $q->creator_name = isset($users[$q->created_by])
                ? $users[$q->created_by]
                : "";

                if($q->order_type == 1){
                    $order_type = 'Bulk';
                }else if($q->order_type == 2){
                    $order_type = 'FOC';
                }else if ($q->order_type ==3){
                    $order_type = 'Combine';
                }else if ($q->order_type ==4){
                    $order_type = 'Chemical';

                }else if ($q->order_type ==5){
                    $order_type = 'SMS';
                }else{
                    $order_type = 'Not Defined';
                }
                $q->order_type_text = $order_type;

                return $q;
            })->unique('order_code');

            $list = view(
                "merch.salescontract.order_list_amend",
                compact("orderList", "amendOderList", "common_destination")
            )->render();
        } else {
            $query = DB::table("mr_order_entry AS m")
                ->select(
                    "m.order_code",
                    "m.order_id",
                    "m.order_qty",
                    "m.mr_style_stl_id",
                    "m.order_delivery_date",
                    "st.stl_no as style_no",
                    "st.stl_garment_description",
                    "ms.se_name",
                    "st.stl_year",
                    "mb.br_name",
                    "b.agent_fob",
                    "m.created_by",
                    "m.order_type"
                )
                ->leftJoin(
                    "mr_order_bom_other_costing AS b",
                    "b.mr_order_entry_order_id",
                    "=",
                    "m.order_id"
                )
                ->leftJoin(
                    "mr_style AS st",
                    "st.stl_id",
                    "=",
                    "m.mr_style_stl_id"
                )
                ->leftJoin(
                    "mr_brand AS mb",
                    "mb.br_id",
                    "=",
                    "m.mr_brand_br_id"
                )
                ->leftJoin(
                    "mr_season AS ms",
                    "ms.se_id",
                    "=",
                    "m.mr_season_se_id"
                )
                ->where("m.mr_buyer_b_id", $request->buyer_id)
                // ->where('m.unit_id', $request->unit_id)
                ->where("m.sales_contract_status", "!=", 1)
                ->where("m.order_qty", ">", 0)
                ->whereBetween("m.order_delivery_date", [
                    $request->toDate,
                    $request->fromDate,
                ])
                ->orderBy("m.order_delivery_date", "ASC");
            // if ($request->buyer_id != 68) {
            //     $query->where("m.unit_id", $request->unit_id);
            // }

            $orderQuery = $query->get()->keyBy("order_id");

            $contractOrderQuery = DB::table("mr_order_entry AS m")
                ->select(
                    "m.order_code",
                    "m.order_id",
                    "m.order_qty",
                    "m.mr_style_stl_id",
                    "m.order_delivery_date",
                    "st.stl_no as style_no",
                    "st.stl_garment_description",
                    "ms.se_name",
                    "st.stl_year",
                    "mb.br_name",
                    "b.agent_fob",
                    "m.created_by",
                    "m.order_type"
                )
                ->leftJoin(
                    "mr_order_bom_other_costing AS b",
                    "b.mr_order_entry_order_id",
                    "=",
                    "m.order_id"
                )
                ->leftJoin(
                    "mr_style AS st",
                    "st.stl_id",
                    "=",
                    "m.mr_style_stl_id"
                )
                ->leftJoin(
                    "mr_brand AS mb",
                    "mb.br_id",
                    "=",
                    "m.mr_brand_br_id"
                )
                ->leftJoin(
                    "mr_season AS ms",
                    "ms.se_id",
                    "=",
                    "m.mr_season_se_id"
                )
                ->where("m.mr_buyer_b_id", $request->buyer_id)
                ->where("m.order_qty", ">", 0)
                ->whereIn("m.order_id", $amendOderList)
                ->orderBy("m.order_delivery_date", "ASC");
            // if ($request->buyer_id != 68) {
            //     $contractOrderQuery->where("m.unit_id", $request->unit_id);
            // }

            $salesOrder = $contractOrderQuery->get()->keyBy("order_id");

            $orderInfo = array_merge(
                $salesOrder->toArray(),
                $orderQuery->toArray()
            );

            $order_ids = collect($orderInfo)
                ->pluck("order_id")
                ->unique();
            // dd($orderList);
            $fabric_info = DB::table("mr_order_bom_costing_booking as a")
                ->leftJoin(
                    "mr_supplier AS b",
                    "b.sup_id",
                    "=",
                    "a.mr_supplier_sup_id"
                )
                ->leftJoin("mr_article AS c", "c.id", "=", "a.mr_article_id")
                ->whereIn("order_id", $order_ids)
                ->whereIn("mr_cat_item_id", [23, 227])
                ->select(
                    "a.order_id",
                    "a.mr_supplier_sup_id",
                    "a.mr_article_id",
                    "b.sup_name",
                    "c.art_name"
                )
                ->get()
                ->keyBy("order_id");

            $orderList = collect($orderInfo)->map(function ($q) use (
                $fabric_info,$users
            ) {
                $q->fabric_sup_id = isset(
                    $fabric_info[$q->order_id]->mr_supplier_sup_id
                )
                    ? $fabric_info[$q->order_id]->mr_supplier_sup_id
                    : "";
                $q->fabric_sup_name = isset(
                    $fabric_info[$q->order_id]->sup_name
                )
                    ? $fabric_info[$q->order_id]->sup_name
                    : "";
                $q->fabric_art_id = isset(
                    $fabric_info[$q->order_id]->mr_article_id
                )
                    ? $fabric_info[$q->order_id]->mr_article_id
                    : "";
                $q->fabric_art_name = isset(
                    $fabric_info[$q->order_id]->art_name
                )
                    ? $fabric_info[$q->order_id]->art_name
                    : "";
                $q->creator_name = isset($users[$q->created_by])
                ? $users[$q->created_by]
                : "";

                if($q->order_type == 1){
                    $order_type = 'Bulk';
                }else if($q->order_type == 2){
                    $order_type = 'FOC';
                }else if ($q->order_type ==3){
                    $order_type = 'Combine';
                }else if ($q->order_type ==4){
                    $order_type = 'Chemical';

                }else if ($q->order_type ==5){
                    $order_type = 'SMS';
                }else{
                    $order_type = 'Not Defined';
                }
                $q->order_type_text = $order_type;

                return $q;
            })->unique('order_code');

            $list = view(
                "merch.salescontract.sales_contract_order_list",
                compact("orderList", "amendOderList")
            )->render();
        }

        return $list;
    }


    public function salesStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "buyer" => "required|max:11",
            "unit" => "required|max:11",
            "contract_no" => "required|max:45",
            "exlc_contract_no" => "required|max:45",
            "contract_value" => "required",
            "elc_date" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                toastr()->error($message);
            }
            return back()->withInput();
        } else {
            $checkExisting = SalesContract::where(
                "mr_buyer_b_id",
                $request->buyer
            )
                ->where("hr_unit_id", $request->unit)
                ->where("contract_no_by", $request->contract_no)
                ->where("lc_contract_no", $request->exlc_contract_no)
                ->where("lc_contract_type", $request->lctype)
                ->exists();
            // dd($request->all());
            if ($checkExisting == false) {
                DB::beginTransaction();
                $lsa_status = 0;
                if($request->buyer == 68){
                    $lsa_status = 1;
                }
                if ($request->buyer == Buyer::BUYER_CENTRIC) {
                    $lsa_status = 1;
                }
                // if($request->buyer == 68 && isset($request->group_type)){
                //     $lsa_status = $request->group_type??0;
                // }
                // dd($lsa_status);
                try {
                    $newsales = new SalesContract();
                    $newsales->mr_buyer_b_id = $request->buyer;
                    $newsales->hr_unit_id = $request->unit;
                    $newsales->contract_no_by = $request->contract_no;
                    $newsales->lc_contract_no = $request->exlc_contract_no;
                    $newsales->lc_contract_type = $request->lctype;
                    $newsales->contract_issue_date = $request->elc_date;
                    $newsales->lc_open_bank_id = $request->lc_bank;
                    $newsales->close_date = $request->close_date;
                    $newsales->lsd = $request->lsd;
                    $newsales->created_by = auth()->user()->id;
                    if($request->buyer == 68 || $request->buyer == Buyer::BUYER_CENTRIC) {
                        $lsa_status = 1;
                        $newsales->ref_unit_id = DB::table('hr_unit')->where('hr_unit_short_name', 'ARAL')->select('hr_unit_id')->pluck('hr_unit_id')->first()??null;
                        $newsales->ref_buyer_id = DB::table('mr_buyer')->where('b_shortname', 'ARAL')->select('b_id')->pluck('b_id')->first()??null;
                        $getCont = (object)[
                            'unit_id' => $request->unit,
                            'b_id' => $request->buyer,
                            'lsa_status' => $lsa_status,
                        ];
                        $newsales->ref_contract_no = $this->getContractSerial($getCont, 'ref_contract_no');
                    }
                    $newsales->lsa_status = $lsa_status;
                    $newsales->save();

                    $last_id = $newsales->id;
                    $last_sales_id = $last_id;
                    $last_id = SalesContractAmend::insertGetId([
                        "amend_no" => 0,
                        "elc_amend_date" => $request->elc_date,
                        "contract_qty" => $request->contract_qty,
                        "contract_value" => $request->contract_value,
                        "expire_date" => $request->exp_date,
                        "cm_sales_contract_id" => $last_id,
                        "created_by" => auth()->user()->id,
                    ]);

                    if ($newsales->save()) {
                        if (isset($request->upload_sales_contract)) {
                            if ($request->hasfile("upload_sales_contract")) {
                                foreach (
                                    $request->file("upload_sales_contract")
                                    as $file
                                ) {
                                    $fileFullName =
                                        uniqid() .
                                        "-" .
                                        $file->getClientOriginalName();
                                    $directory =
                                        "assets/files/salesContract/" .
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
                                    "subject_id" => $newsales->id,
                                    "subject_type" => "sales_contract",
                                    "file" => $dataName[$i],
                                ]);
                            }
                        }
                    }

                    $get_po = DB::table("mr_purchase_order")
                                ->whereIn(
                                    "mr_order_entry_order_id",
                                    $request->order_id
                                )
                                ->select(
                                    "po_id",
                                    "po_no",
                                    "po_qty",
                                    "po_ex_fty",
                                    "po_delivery_country",
                                    "remarks",
                                    "port_id",
                                    "clr_id",
                                    "mr_order_entry_order_id",
                                    "entry_status",
                                    "country_address"
                                )
                                ->get()
                                ->groupBy("mr_order_entry_order_id", true);
                    $insert = [];
                    $updateOrd = [];
                    $lsa_value = 0;
                    if (!empty($request->order_id)) {
                        for ($i = 0; $i < sizeof($request->order_id); $i++) {

                            $po_info = $get_po[$request->order_id[$i]]??[];
                            $po_info = json_encode($po_info);
                            $dValue = [
                                "cm_sales_contract_id" => $last_sales_id,
                                "mr_order_entry_order_id" =>
                                    $request->order_id[$i],
                                "order_no" => $request->order_code[$i],
                                "fabric_supplier_id" =>
                                    $request->ord_fabric_sup_id[$i],
                                "fabric_supplier" =>
                                    $request->ord_fabric_sup_name[$i],
                                "fabric_article_id" =>
                                    $request->ord_fabric_art_id[$i],
                                "fabric_art_name" =>
                                    $request->fabric_art_name[$i],
                                "stl_id" => $request->style_id[$i],
                                "stl_no" => $request->stl_no[$i],
                                "stl_garment_description" =>
                                    $request->style_gmt_desc[$i],
                                "order_qty" => $request->qty[$i],
                                "po_info" => $po_info,
                                "order_exfactory_date" =>
                                    $request->order_delivery_date[$i],
                                "contract_fob" =>
                                    $request->fob[$i] != null
                                        ? $request->fob[$i]
                                        : 0,
                                "contract_value" =>
                                    $request->order_value[$i] != null
                                        ? $request->order_value[$i]
                                        : 0,
                                "cm_sales_contract_amend_id" => $last_id,
                                "order_type" => $request->orderType[$i],

                            ];
                            if ($request->buyer == 68 || $request->buyer == Buyer::BUYER_CENTRIC) {
                                $dValue['destination'] = $request->destination[$i] != null
                                            ? $request->destination[$i]
                                            : "";
                                $dValue['additional_cost'] = $request->rfid[$i] != null
                                            ? $request->rfid[$i]
                                            : 0;
                                $dValue['order_fob'] = $request->order_fob[$i] != null
                                ? $request->order_fob[$i]
                                : 0;
                                if($lsa_status == 1){
                                    if(isset($request->lsa_status[$i]) && $request->lsa_status[$i] == 'LSA'){
                                        $percentage = 3;
                                        $calLess = ($percentage / 100) * $dValue['contract_fob'];
                                        $contractFob = number_format(($dValue['contract_fob'] - $calLess),2,'.',',');
                                        
                                    }else{
                                        $contractFob = number_format(($dValue['contract_fob']),2,'.',',');
                                    }
                                    $contractValue = (float)($contractFob * $dValue['order_qty']);
                                    $lsa_value += $contractValue;
                                }

                            }else{
                                $dValue['order_fob'] = $request->fob[$i] != null ? $request->fob[$i] : 0;

                            }
                            $insert[] = $dValue;
                            $ord = [
                                'sales_contract_status' => 1,
                                'sales_contract_id' => $last_sales_id
                            ];
                            $updateOrd[] = [
                                'data' => $ord,
                                'keyval' => $request->order_id[$i]
                            ];

                        }
                    }

                    if($lsa_status == 1){
                        SalesContractAmend::where('id', $last_id)->update(['lsa_value' => number_format($lsa_value,2,'.','')]);
                    }

                    if(count($insert)>0){
                        $chunkIns = collect($insert)->chunk(100);
                        foreach ($chunkIns as $key => $n) {
                            DB::table('cm_sales_contract_order')->insertOrIgnore(collect($n)->toArray());
                        }
                    }
                    // order update
                    if(count($updateOrd) > 0){
                        $chunkOrdUp = array_chunk($updateOrd, 100);
                        foreach($chunkOrdUp as $key => $ordUp){
                            (new QueryExtra)
                            ->table('mr_order_entry')
                            ->whereKey('order_id')
                            ->bulkup($ordUp);
                        }
                    }

                    $this->logFileWrite(
                        "Commercial Sales Contract Saved",
                        $last_sales_id
                    ); //log entry
                    DB::commit();
                    toastr()->success("Contract Sales Saved Successfully!!");
                    return redirect(
                        "merch/sales_contract/amendment/" . $last_sales_id
                    );
                } catch (\Exception $e) {
                    DB::rollback();
                    $msg = $e->getMessage();
                    return back()->with("error", $msg);
                }
            } else {
                return back()->with(
                    "error",
                    "Same Sales Contract already exists!!"
                );
            }
        }
    }

    public function getContractSerial($request, $select_column='lc_contract_no')
    {
        $list = 1;

        $query = SalesContract::where([
            ['hr_unit_id', $request->unit_id],
            ['mr_buyer_b_id', $request->b_id],
            ['contract_no_by', 'In House'],
        ]);

        $lsaStatus = $request->lsa_status == 1 ? 1 : 0;
        $query->where('lsa_status', $lsaStatus);
        $maxLcNo = $query->orderByDesc('id')->pluck($select_column)->first();
        $unitName = strtoupper(unit_by_id()[$request->unit_id]['hr_unit_name'] ?? 'MBM');
        $unitShort = substr($unitName, 0, 3);
        $lsa = 'ARAL';

        $replaces = [$lsa, $unitShort, date('Y'), date('Y', strtotime('-1 year')), $lsa, '/'];
        $repNo = str_replace($replaces, '', $maxLcNo);

        // Generate the incremental list number
        $order = is_numeric($repNo) ? (int)$repNo : -1;
        $list = $order >= 0 ? $order + 1 : 0;
        $list = str_pad($list, 2, '0', STR_PAD_LEFT);

        return "$lsa/$unitShort/$list/".date('Y');
    }

    # Contract Sales list
    public function salesContractList()
    {

        $buyer = Buyer::pluck("b_name", "b_id");
        $bank = Bank::pluck("bank_name", "id");
        $country = Country::pluck("cnt_name", "cnt_id");
        $unit = Unit::pluck("hr_unit_name", "hr_unit_id");

        return view(
            "merch.salescontract.salescontract_list",
            compact("buyer", "bank", "unit")
        );
    }

    public function salesContractListNew()
    {
        $buyer = Buyer::pluck("b_name", "b_id");
        $bank = Bank::pluck("bank_name", "id");
        $country = Country::pluck("cnt_name", "cnt_id");
        $unit = Unit::pluck("hr_unit_short_name", "hr_unit_id");
        $super_admin = auth()->user()->hasRole("Super Admin");
        $approve_and_Send_to_commercial = auth()->user()->can("Send to Commercial");
        return view("merch.salescontract.salescontract_list_new", compact("buyer", "approve_and_Send_to_commercial", "unit", "super_admin"));
    }

    # Contract Sales Data
    public function getData()
    {
            $approve_and_Send_to_commercial = auth()->user()->can("Send to Commercial");
            $sales_contract_report  = auth()->user()->can("Sales Contract Report");
            $sales_contract_amend = auth()->user()->can("Sales Contract Amend");
            $view_sales_contract = auth()->user()->can("View Sales Contract");
            $delete_sales_contract = auth()->user()->can("Delete Sales Contract");
            $new_sales_contract = auth()->user()->can("New Sales Contract");
            $contract_edit_amend = auth()->user()->can("Contract Edit Amend");
            $btb_list = auth()->user()->can("BTB List");
            $export_list = auth()->user()->can("Export List");



            $data = DB::table("cm_sales_contract AS co")
                ->select(
                    "co.*",
                    "b.b_name",
                    "u.hr_unit_name",
                    "f.file_no",
                    DB::raw('CASE WHEN co.ref_contract_no IS NOT NULL AND created_at < "2025-05-01 00:00:00" THEN co.ref_contract_no ELSE co.lc_contract_no END as lc_contract_no')
                )
                ->leftJoin("mr_buyer AS b", "b.b_id", "=", "co.mr_buyer_b_id")
                ->leftJoin("hr_unit AS u", "u.hr_unit_id", "=", "co.hr_unit_id")
                ->leftJoin(
                    "cm_sales_contract_order AS sordr",
                    "co.id",
                    "=",
                    "sordr.cm_sales_contract_id"
                )
                ->leftJoin(
                    "mr_order_entry",
                    "sordr.mr_order_entry_order_id",
                    "mr_order_entry.order_id"
                )
                ->leftJoin('cm_file as f', 'co.file_no_id', 'f.id')
                ->whereIn(
                    "co.mr_buyer_b_id",
                    auth()
                        ->user()
                        ->buyer_permissions()
                )
                ->orderBy("co.id", "desc")
                ->groupBy("co.id")
                ->get();

        $cm_pi_all = DB::table("cm_pi_master")->where('btb_status',1)->get()->groupBy('contract_id', true);
        $getSales = SalesContractAmend::orderBy('id', 'desc')->get()->groupBy('cm_sales_contract_id', true);

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('contract_qty', function ($data)use($getSales) {

                // return SalesContractAmend::where('cm_sales_contract_id', $data->id)
                //     ->orderBy('id', 'desc')
                //     ->pluck('contract_qty')->first()??0;
                $salesCont = $getSales[$data->id]??'';
                if($salesCont != ''){
                    return collect($getSales[$data->id])
                        ->sortByDesc('id')
                        ->pluck('contract_qty')->first()??0;
                }
                return 0;

            })
            ->addColumn('contract_value', function ($data)use($getSales) {
                $salesCont = $getSales[$data->id]??'';
                if($salesCont != ''){
                    return collect($getSales[$data->id])
                        ->sortByDesc('id')
                        ->pluck('contract_value')->first()??0;
                }
                return 0;

            })
            ->addColumn('latest_amend_no', function ($data)use($getSales) {
                $salesCont = $getSales[$data->id]??'';
                if($salesCont != ''){
                    return collect($getSales[$data->id])
                        ->sortByDesc('id')
                        ->pluck('amend_no')->first()??0;
                }
                return 0;

            })
            ->addColumn('amend_date', function ($data)use($getSales) {
                $salesCont = $getSales[$data->id]??'';
                if($salesCont != ''){
                    return date('d-m-Y', strtotime(collect($getSales[$data->id])
                    ->sortByDesc('id')
                    ->pluck('elc_amend_date')->first()??0));
                }
                return 0;

            })
            ->addColumn('contract_issue_date', function ($data)use($getSales) {
                return date('d-m-Y', strtotime($data->contract_issue_date));

            })
            ->addColumn('btb_value', function ($data)use($getSales,$cm_pi_all) {

               // $cm_pi = collect($cm_pi_all)->where('contract_id',$data->id)->all();

               $cm_pi = $cm_pi_all[$data->id]??[];

                if(!empty($cm_pi))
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
                else{
                    $contract_btb_value = collect($btb_pi)->groupBy('contract_id')->map(function($q){
                        return number_format(collect($q)->sum('total_pi_value'),2,'.','');
                    });
                }

                return $contract_btb_value[$data->id];
               }
               else
               {
                return '';
               }

            })
            ->addColumn('percentage', function ($data)use($getSales,$cm_pi_all) {
                //$cm_pi = collect($cm_pi_all)->where('contract_id',$data->id)->all();
                $cm_pi = $cm_pi_all[$data->id]??[];
                if(!empty($cm_pi))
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
                else{
                    $contract_btb_value = collect($btb_pi)->groupBy('contract_id')->map(function($q){
                        return number_format(collect($q)->sum('total_pi_value'),2,'.','');
                    });
                }

                $btb_value = $contract_btb_value[$data->id];
                $sc_value = collect($getSales[$data->id])->sortByDesc('id')->pluck('contract_value')->first()??0;
                return  $sc_value > 0 ? number_format(($btb_value/$sc_value) * 100,2,'.','') : 0;
               }
               else
               {
                return '';
               }


            })
            ->addColumn("buyer_status", function ($data) use($getSales) {

                $salesCont = $getSales[$data->id]??'';
                if($salesCont != ''){
                    $lock_status = collect($getSales[$data->id])
                    ->sortByDesc('id')
                    ->pluck('lock_status')->first()??0;
                }
                if($lock_status == 0){
                    return '<span class="label bg-primary">Pending</span>';
                }else if($lock_status == 1){
                    return '<span class="label bg-success">Approved</span>';
                }else if($lock_status == 2){
                    return '<span class="label bg-info">Return</span>';
                }else if($lock_status == 3){
                    return '<span class="label bg-danger">Rejected</span>';
                }else if($lock_status == 4){
                    return '<span class="label custom-label-warning">Approval Process</span>';
                }

            })
            ->addColumn("action", function ($data) use(
            $approve_and_Send_to_commercial,
            $sales_contract_report,
            $sales_contract_amend,
            $view_sales_contract,
            $delete_sales_contract,
            $new_sales_contract,
            $contract_edit_amend,
            $btb_list,
            $export_list) {
                $return = " <center><div class=\"btn-group \">
											<a type=\"button\"  data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"true\" title=\"Action\">
											<i class=\"las la-cog icon-action action-icon-group\"></i>
											</a>
										<div class=\"dropdown-menu \">";

                if (
                    $data->buyer_status != 1 && $approve_and_Send_to_commercial

                ) {
                    $return .= "<a onClick='sendToCommercial($data->id)' class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Approve and Send to Commercial\">
											<center><i class=\"ace-icon fa fa-check-circle text-success\"></i></center>
											</a>";
                }
                if ($sales_contract_report) {
                    $return .=
                        "<a href=" .
                        url(
                            "merch/sales_contract/sales_contract_report/" .
                                $data->id
                        ) .
                        " class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Report\">
							<center><i class=\"ace-icon fa fa-file text-primary\"></i></center></a>";
                }
                if ($sales_contract_amend) {
                    $return .=
                        "<a href=" .
                        url("merch/sales_contract/amendment/" . $data->id) .
                        " class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Amend\">
											<center><i class=\"ace-icon fa fa-pencil icon-color-costing\"></i></center>
                                         </a>";
                }
                if ($view_sales_contract) {
                    $return .=
                        "<a href=" .
                        url(
                            "merch/sales_contract/sales_contract_view/" .
                                $data->id
                        ) .
                        " class=\"dropdown-item btn btn-xs btn-secondary\" data-toggle=\"tooltip\" title=\"View\">
											<center><i class=\"ace-icon fa fa-eye icon-color-costing\"></i></center>
											</a>
                                            ";
                }
                if (auth()->user()->hasRole("Super Admin") || $delete_sales_contract) {
                    $return .= "<a class=\"dropdown-item btn btn-sm btn-dropdown-icon text-white\" data-toggle=\"tooltip\" id=\"delete_contract_$data->id\" title=\"Delete Contract\" data-contract_no=\"$data->lc_contract_no\" onClick='rollBackSalesContract($data->id)'>
            <center>
            <i class=\"ace-icon fa fa-trash bigger-120 icon-color-delete\"></i>
            </center>
              </a>";
                }

                $return .= "					</div>

									</div></center>";
                return $return;
            })
            ->addColumn("hidden_action", function ($data) use(
                $approve_and_Send_to_commercial,
                $sales_contract_report,
                $sales_contract_amend,
                $view_sales_contract,
                $delete_sales_contract,
                $new_sales_contract,
                $contract_edit_amend,
                $btb_list,
                $export_list) {
                $return='';
                if ($new_sales_contract) {
                    $return .=
                        '<a href="' .
                        url("merch/sales_contract/sales_contract_entry") .
                        '" class="dropdown-item btn btn-md iq-header popover-text" ><i class="fa fa-plus icon-action"></i> New Sales Contract</a>';
                }
                if ($contract_edit_amend) {
                    $return .=
                        '<a href="' .
                        url("merch/sales_contract/amendment/$data->id") .
                        '" class="dropdown-item btn btn-md iq-header popover-text"><i class="ace-icon fa fa-pencil icon-color-edit bigger-120"></i>  Contract Edit/Amend</a>';
                }
                if ($sales_contract_report) {
                    $return .=
                        '<a href="' .
                        url(
                            "merch/sales_contract/sales_contract_report/$data->id"
                        ) .
                        '" class="dropdown-item btn btn-md popover-text"><i class="las la-file-invoice-dollar icon-action"></i> Sales Contract Report</a>';
                }
                if ($view_sales_contract) {
                    $return .=
                        '<a href="' .
                        url(
                            "merch/sales_contract/sales_contract_view/$data->id"
                        ) .
                        '" class="dropdown-item btn btn-md popover-text"><i class="las la-eye icon-action"></i> Sales Contract View</a>';
                }
                if ($btb_list) {
                    $return .=
                        '<a onClick="showBTBList(' .
                        $data->id .
                        ')" class="dropdown-item btn btn-md iq-header popover-text"><i class="ace-icon fa fa-list icon-color-edit bigger-120"></i>  BTB List</a>';
                }
                if ($export_list) {
                    $return .=
                        '<a onClick="showExportList(' .
                        $data->id .
                        ')" class="dropdown-item btn btn-md popover-text"><i class="ace-icon fa fa-list icon-color-edit bigger-120"></i>  Export List</a>';
                }
                return $return;
            })
            ->rawColumns([
                // "serial_no",
                "action",
                "contract_qty",
                "contract_value",
                "elc_date",
                "buyer_status",
                "hidden_action",
            ])
            ->toJson();
    }

    public function getDataNew(Request $request)
    {
        $getSales = SalesContractAmend::orderBy('id', 'desc')->get()->groupBy('cm_sales_contract_id', true);
        $btbValues = DB::table('cm_pi_master')
        ->select(
            'contract_id',
            DB::raw('SUM(
                CASE
                    WHEN ref_pi_id IS NOT NULL THEN
                        (CASE WHEN revision_status = 1 THEN pi_revision_value ELSE total_pi_value END) - ref_pi_value
                    ELSE
                        (CASE WHEN revision_status = 1 THEN pi_revision_value ELSE total_pi_value END)
                END
            ) AS btb_value')
        )
        ->where('btb_status', 1)
        ->groupBy('contract_id')
        ->get();

        $btbValueMap = $btbValues->pluck('btb_value', 'contract_id')->toArray();
        $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
        $unitList = collect(unit_by_id())->pluck(
            "hr_unit_short_name",
            "hr_unit_id"
        );
        $files = DB::table("cm_file")->get()->pluck("file_no", "id");

        // Subquery for contract_qty
        $contractQtySubquery = DB::table('cm_sales_contract_amend')
        ->select('cm_sales_contract_id', DB::raw('MAX(contract_qty) as contract_qty'))
        ->groupBy('cm_sales_contract_id')->pluck('contract_qty','cm_sales_contract_id');

        // $contractValueSubquery = DB::table('cm_sales_contract_amend')
        // ->select('cm_sales_contract_id', DB::raw('MAX(contract_value) as contract_value'))
        // ->groupBy('cm_sales_contract_id')->pluck('contract_value','cm_sales_contract_id');

        // last amend contract value
        $contractValueSubquery = DB::table('cm_sales_contract_amend')
        ->select('cm_sales_contract_id', DB::raw('(
            SELECT contract_value FROM cm_sales_contract_amend as t2
            WHERE t2.cm_sales_contract_id = cm_sales_contract_amend.cm_sales_contract_id
            ORDER BY t2.id DESC
            LIMIT 1
        ) as contract_value'))
        ->groupBy('cm_sales_contract_id')->pluck('contract_value','cm_sales_contract_id');

        $query = DB::table('cm_sales_contract AS co')
        ->select(
            'co.*',
            DB::raw("(
                SELECT MAX(amend_no)
                FROM cm_sales_contract_amend
                WHERE cm_sales_contract_id = co.id
            ) AS latest_amend_no"),
            DB::raw("(
                SELECT MAX(elc_amend_date)
                FROM cm_sales_contract_amend
                WHERE cm_sales_contract_id = co.id
            ) AS amend_date"),
            DB::raw("(
                SELECT lock_status
                FROM cm_sales_contract_amend
                WHERE cm_sales_contract_id = co.id
                ORDER BY id DESC LIMIT 1
            ) AS lock_status"),
        )
        ->whereIn('co.mr_buyer_b_id', auth()->user()->buyer_permissions())
        ->groupBy('co.id')
        ->orderBy('co.id', 'desc')
        ->when($request->filled('search'), function ($q) use ($request, $buyerList, $files, $contractQtySubquery, $contractValueSubquery) {
            $value = trim($request->search);
            if (!empty($value)) {
                $filteredBuyerIds = $buyerList->filter(function ($shortname) use ($value) {
                    return stripos($shortname, $value) !== false;
                })->keys()->toArray();
                $filteredfiles = $files->filter(function ($shortname) use ($value) {
                    return stripos($shortname, $value) !== false;
                })->keys()->toArray();
                $filteredQty = $contractQtySubquery->filter(function ($shortname) use ($value) {
                    return stripos($shortname, $value) !== false;
                })->keys()->toArray();
                $filteredValue = $contractValueSubquery->filter(function ($shortname) use ($value) {
                    return stripos($shortname, $value) !== false;
                })->keys()->toArray();
                $q->whereIn('co.mr_buyer_b_id', $filteredBuyerIds)
                    ->orWhere('co.lc_contract_no', 'like', "%{$value}%")
                    ->orWhereIn('co.file_no_id', $filteredfiles)
                    ->orWhereIn('co.id', $filteredQty)
                    ->orWhereIn('co.id', $filteredValue);
            }
        })
        ->when($request->filled('filter'), function ($q) use ($request, $buyerList, $files, $contractQtySubquery, $contractValueSubquery) {
            $filter = json_decode($request->filter, true);
            if ($filter) {
                foreach ($filter as $name => $value) {
                    $value = trim($value);
                    if (!empty($value)) {
                        switch ($name) {
                            case 'buyer':
                                $filteredBuyerIds = $buyerList->filter(function ($shortname) use ($value) {
                                    return stripos($shortname, $value) !== false;
                                })->keys()->toArray();
                                $q->whereIn('co.mr_buyer_b_id', $filteredBuyerIds);
                                break;
                            case 'file':
                                $filteredfiles = $files->filter(function ($shortname) use ($value) {
                                    return stripos($shortname, $value) !== false;
                                })->keys()->toArray();
                                $q->whereIn('co.file_no_id', $filteredfiles);
                                break;
                            case 'contract_qty':
                                $filteredQty = $contractQtySubquery->filter(function ($shortname) use ($value) {
                                    return stripos($shortname, $value) !== false;
                                })->keys()->toArray();
                                $q->whereIn('co.id', $filteredQty);
                                break;
                            case 'contract_value':
                                $filteredValue = $contractValueSubquery->filter(function ($shortname) use ($value) {
                                    return stripos($shortname, $value) !== false;
                                })->keys()->toArray();
                                $q->whereIn('co.id', $filteredValue);
                                break;
                            case 'unit':
                                $q->where('co.hr_unit_id', $value);
                                break;
                            case 'contract_qty':
                                $q->where('co.contract_qty', $value);
                                break;
                            default:
                                $q->where($name, 'like', "%{$value}%");
                                break;
                        }
                    }
                }
            }
        });

        if ($request->export == 'excel') {
            return $this->exportToExcel($query, $files, $buyerList, $unitList,$contractQtySubquery, $contractValueSubquery, $btbValueMap, $getSales);
        }

        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);

        $results->getCollection()->transform(function ($item) use ($btbValueMap, $buyerList, $unitList, $files, $contractQtySubquery, $contractValueSubquery) {
            $btb_value = $btbValueMap[$item->id] ?? 0;
            $contract_value = $contractValueSubquery[$item->id] ?? 0;
            $percentage = ((int)$contract_value > 0) ? number_format(((float)$btb_value / (float)$contract_value) * 100, 2, '.', '') : 0;

            $item->btb_value = $btb_value;
            $item->percentage = $percentage;
            $item->buyer = $buyerList[$item->mr_buyer_b_id] ?? '';
            $item->unit = $unitList[$item->hr_unit_id] ?? '';
            $item->file = $files[$item->file_no_id] ?? '';
            $item->contract_qty = $contractQtySubquery[$item->id] ?? '';
            $item->contract_value = $contractValueSubquery[$item->id] ?? '';

            return $item;
        });

        return new QueryBuilderBaseDataTableCollection($results);
    }

    private function exportToExcel($query, $files, $buyerList, $unitList,$contractQtySubquery, $contractValueSubquery, $btbValueMap, $getSales)
    {
        $filename = 'Style-List.xlsx';
        $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use($files, $buyerList, $unitList, $contractQtySubquery, $contractValueSubquery, $btbValueMap, $getSales) {
            $btb_value = $btbValueMap[$row->id] ?? 0;
            $contract_value = $contractValueSubquery[$row->id] ?? 0;
            $salesCont = $getSales[$row->id]??'';
            $status = '';
            if($salesCont != ''){
                $lock_status = collect($getSales[$row->id])
                ->sortByDesc('id')
                ->pluck('lock_status')->first()??0;
            }
            if($lock_status == 0){
                $status = 'Pending';
            }else if($lock_status == 1){
                $status = 'Approved';
            }else if($lock_status == 2){
                $status = 'Return';
            }else if($lock_status == 3){
                $status = 'Rejected';
            }else if($lock_status == 4){
                $status = 'Approval Process';
            }
            return [
                'Export LC / Contract No' => $row->lc_contract_no,
                'File No' => $files[$row->file_no_id] ?? '',
                'Buyer' => $buyerList[$row->mr_buyer_b_id] ?? "",
                'Unit' => $unitList[$row->hr_unit_id] ?? "",
                'Quantity' => $contractQtySubquery[$row->id] ?? '',
                'Value' => $contractValueSubquery[$row->id] ?? '',
                'Issue Date' => $row->contract_issue_date,
                'Latest Amendment' => $row->latest_amend_no,
                'Amendment date' => $row->amend_date,
                'BTB Value' => $btbValueMap[$row->id] ?? 0,
                'Value Used' => ((int)$contract_value > 0) ? number_format(((float)$btb_value / (float)$contract_value) * 100, 2, '.', '') : 0,
                'Status' => $status,
            ];
        });

        $explodedPath = explode('/', $exportedFilePath);
        $fileName = end($explodedPath);
        return response()->json(['download' => config('app.url') . '/' . $fileName]);
    }

    public function view($id)
    {
        $buyer = Buyer::pluck("b_name", "b_id");
        $file = DB::table("cm_file")->get()->pluck("file_no", "id");
        $bank = DB::table("bank")->get()->pluck("bank_name", "id");
        $unit = Unit::pluck("hr_unit_name", "hr_unit_id");
        $sales = SalesContract::where("id", $id)->first();


        $amend = SalesContractAmend::where("cm_sales_contract_id", $id)
            ->get()
            ->keyBy("id");
        $sales->last_amend_no =
            collect($amend)->count() > 0
                ? collect($amend)->last()->amend_no
                : "";
        $total_qty = collect($amend)->last()->contract_qty;
        $total_value = collect($amend)->last()->contract_value;
        $last_amend_lock_status = collect($amend)->last()->lock_status;

        $sales_order = DB::table("cm_sales_contract_order AS co")
        ->select([
            "co.*"
        ])
        ->orderBy("co.cm_sales_contract_amend_id", "ASC")
        ->where("cm_sales_contract_id", $id)
        ->get()
        ->groupBy("cm_sales_contract_amend_id");


        $amendData = collect($amend)->map(function ($q, $k) use ($sales_order) {
            $q->details = $sales_order[$q->id] ?? [];
            return $q;
        });

        // dd($sales_order);

        return view(
            "merch.salescontract.salesContractView",
            compact(
                "buyer",
                "unit",
                "sales",
                "amend",
                "sales_order",
                "amendData",
                "total_qty",
                "total_value",
                'last_amend_lock_status','file','bank'
            )
        );
    }

    public function salesDelete($id)
    {
        $data["status"] = "error";
        DB::beginTransaction();
        try {
            $cm_sales_contract_oreder_id = SalesContractOrder::where(
                "cm_sales_contract_id",
                $id
            )
                ->get()
                ->pluck("mr_order_entry_order_id");

            for ($i = 0; $i < sizeof($cm_sales_contract_oreder_id); $i++) {
                MrOrderEntry::where([
                    "order_id" => $cm_sales_contract_oreder_id[$i],
                ])->update([
                    "sales_contract_status" => 0,
                ]);
            }

            SalesContract::where("id", $id)->delete();
            SalesContractAmend::where("cm_sales_contract_id", $id)->delete();
            SalesContractOrder::where("cm_sales_contract_id", $id)->delete();

            $this->logFileWrite("Commercial-> Sales Contract Deleted", $id);
            DB::commit();
            $data["status"] = "success";
            $data["message"] = "Successfully delete record";
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data["message"] = $e->getMessage();
            return response()->json($data);
        }
    }

    //Amendment Form
    public function amendmentForm($id)
    {
        $buyer = Buyer::pluck("b_name", "b_id");
        $country = Country::pluck("cnt_name", "cnt_id");
        $bank = Bank::pluck("bank_name", "id");
        $unit = Unit::pluck("hr_unit_name", "hr_unit_id");
        $sales = SalesContract::where("id", $id)->first();
        $contract_id = $id;
        $brand = collect(brand_by_id())
            ->where("b_id", $sales->mr_buyer_b_id)
            ->pluck("br_name", "br_id");

        $amend = SalesContractAmend::where("cm_sales_contract_id", $id)
            ->get()
            ->keyBy("id");


        // $last_amend_id = SalesContractAmend::where('cm_sales_contract_id', $id)
        //     ->value(DB::raw('max(id)'));
        // dd($amend);

        $sales->last_amend_no =
            collect($amend)->count() > 0
                ? collect($amend)->last()->amend_no
                : "";
        $last_amend_id = collect($amend)->last()->id;
        $last_amend_lock_status = collect($amend)->last()->lock_status;
        $total_qty = collect($amend)->last()->contract_qty;
        $total_value = collect($amend)->last()->contract_value;
        // $total_qty = collect($amend)->sum('contract_qty');
        // $total_value = collect($amend)->sum('contract_value');

        $sales_order = DB::table("cm_sales_contract_order AS co")
            ->select("co.*", "moe.lsa_status")
            ->leftJoin('mr_order_entry as moe', 'moe.order_id','co.mr_order_entry_order_id')
            ->where("cm_sales_contract_id", $id)
            ->orderBy("co.cm_sales_contract_amend_id", "ASC")
            ->get()
            ->groupBy("cm_sales_contract_amend_id");

        $valeus["subject_id"] = $id;
        $valeus["subject_type"] = "sales_contract";
        $fileName = MrFile::files($valeus);
        $sales_order = collect($sales_order)->map(function ($q) {

            $q = collect($q)->map(function($p){
                if($p->order_type == 1){
                    $order_type = 'Bulk';
                }else if($p->order_type == 2){
                    $order_type = 'FOC';
                }else if ($p->order_type ==3){
                    $order_type = 'Combine';
                }else{
                    $order_type = '';
                }

                $p->order_type_text = $order_type;

                return $p;
            });

            return $q;

        });
        $amendData = collect($amend)->map(function ($q, $k) use ($sales_order) {
            $q->details = $sales_order[$q->id] ?? [];
            return $q;
        });
        $ordInfo = $sales_order[$last_amend_id]??'';
        if($sales->lsa_status == 1){
            $sales->lsa_value = $amend[$last_amend_id]['lsa_value']??0;
        }

        return view(
            "merch.salescontract.salescontract_amend",
            compact(
                "buyer",
                "bank",
                "unit",
                "sales",
                "amend",
                "amendData",
                "total_qty",
                "total_value",
                "fileName",
                "brand",
                "contract_id",
                "last_amend_id",
                "last_amend_lock_status"
            )
        );
    }

    //amendment store
    public function amendmentStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "total_contract_qty" => "required|max:45",
            "total_contract_value" => "required|max:45",
            "close_date" => "required|max:45",
            "lsd" => "required|max:45",
            // 'con_id' => 'required|max:11',
        ]);

        if ($validator->fails()) {
            return back()
                ->withInput()
                ->with("error", "Incorrect Input!");
        } else {
            // dd($request->all());
            DB::beginTransaction();
            try {
                $lsa_status = 0;
                if($request->buyer == 68 || $request->buyer == Buyer::BUYER_CENTRIC){
                    $lsa_status = 1;
                }
                if (isset($request->order_id)) {
                    // get all po
                    $get_po = DB::table("mr_purchase_order")
                                ->whereIn(
                                    "mr_order_entry_order_id",
                                    $request->order_id
                                )
                                ->select(
                                    "po_id",
                                    "po_no",
                                    "po_qty",
                                    "po_ex_fty",
                                    "po_delivery_country",
                                    "remarks",
                                    "port_id",
                                    "clr_id",
                                    "mr_order_entry_order_id",
                                    "entry_status",
                                    "country_address"
                                )
                                ->get()
                                ->groupBy("mr_order_entry_order_id", true);

                    // update deleted order in order entry table
                    $cm_sales_contract_oreder_info = SalesContractOrder::where(
                        "cm_sales_contract_id",
                        $request->con_id
                    )
                        ->where(
                            "cm_sales_contract_amend_id",
                            $request->amendment_id
                        )
                        ->get()->toArray();
                    $cm_sales_contract_oreder_info_json = json_encode($cm_sales_contract_oreder_info);

                    $amend_info = SalesContractAmend::where(
                            "id",
                            $request->amendment_id
                        )->first();

                    // save history
                    $historyUpdate = new SalesContractHistory();
                    $historyUpdate->cm_sales_contract_id = $request->con_id;
                    $historyUpdate->amend_id = $request->amendment_id;
                    $historyUpdate->amend_no = $amend_info->amend_no;
                    $historyUpdate->contract_qty = $amend_info->contract_qty;
                    $historyUpdate->contract_value = $amend_info->contract_value;
                    $historyUpdate->order_info = $cm_sales_contract_oreder_info_json;
                    $historyUpdate->created_by = auth()->user()->id;
                    $historyUpdate->save();

                    $cm_sales_contract_oreder_id = collect($cm_sales_contract_oreder_info)->pluck("id", "mr_order_entry_order_id");
                            // dd($cm_sales_contract_oreder_info,$cm_sales_contract_oreder_id);
                    $cm_sales_contract_oreder_id_keys = collect($cm_sales_contract_oreder_id)->keys();

                    $deleted_order_id = array_diff(
                        $cm_sales_contract_oreder_id_keys->toArray(),
                        $request->order_id

                    );
                    $deleted_order_id = array_values($deleted_order_id);
                    if(!empty($deleted_order_id)){
                        for ($i = 0; $i < sizeof($deleted_order_id); $i++) {
                            MrOrderEntry::where([
                                "order_id" => $deleted_order_id[$i],
                            ])->update([
                                "sales_contract_status" => 0,
                                "sales_contract_id" => null
                            ]);
                        }

                    }

                    if (isset($request->total_amend_qty)) {
                        $contract_qty = $request->total_amend_qty;
                        $contract_value = $request->total_amend_value;
                    }
                    if (isset($request->is_amend) && $request->is_amend == 1) {
                        $previous_amend_no = $amend_info['amend_no'];

                        $amend = new SalesContractAmend();

                        $amend->amend_no = $previous_amend_no + 1;
                        $amend->elc_amend_date = !empty(
                            $request->elc_amend_date
                        )
                            ? $request->elc_amend_date
                            : date("Y-m-d");
                        $amend->contract_qty = $contract_qty;
                        $amend->contract_value = $contract_value;
                        $amend->cm_sales_contract_id = $request->con_id;
                        $amend->expire_date = $request->exp_date;
                        $amend->created_by = auth()->user()->id;

                        $amend->save();
                        $last_id = $amend->id;

                        $insert = [];
                        $updateOrd = [];
                        $lsa_value = 0;
                        if (!empty($request->order_id)) {
                            for ( $i = 0; $i < sizeof($request->order_id); $i++) {

                                $po_info = $get_po[$request->order_id[$i]]??[];
                                $po_info = json_encode($po_info);
                                $dValue = [
                                    "cm_sales_contract_id" => $request->con_id,
                                    "mr_order_entry_order_id" =>
                                        $request->order_id[$i],
                                    "order_no" => $request->order_code[$i],
                                    "fabric_supplier_id" =>
                                        $request->ord_fabric_sup_id[$i],
                                    "fabric_supplier" =>
                                        $request->ord_fabric_sup_name[$i],
                                    "fabric_article_id" =>
                                        $request->ord_fabric_art_id[$i],
                                    "fabric_art_name" =>
                                        $request->fabric_art_name[$i],
                                    "stl_id" => $request->style_id[$i],
                                    "stl_no" => $request->stl_no[$i],
                                    "stl_garment_description" =>
                                        $request->style_gmt_desc[$i],
                                    "order_qty" => $request->qty[$i],
                                    "po_info" => $po_info,
                                    "order_exfactory_date" =>
                                        $request->order_delivery_date[$i],
                                    "contract_fob" =>
                                        $request->fob[$i] != null
                                            ? $request->fob[$i]
                                            : 0,
                                    "contract_value" =>
                                        $request->order_value[$i] != null
                                            ? $request->order_value[$i]
                                            : 0,
                                    "cm_sales_contract_amend_id" => $last_id,
                                    "order_type" => $request->orderType[$i],

                                ];
                                if ($request->buyer == 68 || $request->buyer == Buyer::BUYER_CENTRIC) {
                                    $dValue['destination'] = $request->destination[$i] != null
                                                ? $request->destination[$i]
                                                : "";
                                    $dValue['additional_cost'] = $request->rfid[$i] != null
                                                ? $request->rfid[$i]
                                                : 0;
                                    $dValue['order_fob'] = $request->order_fob[$i] != null
                                    ? $request->order_fob[$i]
                                    : 0;
                                    if($lsa_status == 1 && isset($request->orderType[$i]) && in_array($request->orderType[$i], [1,3,5,7,9])){
                                        if(isset($request->lsa_status) && $request->lsa_status[$i] == 'LSA') {
                                            $percentage = 3;
                                            $calLess = ($percentage / 100) * $dValue['contract_fob'];
                                            $contractFob = number_format(($dValue['contract_fob'] - $calLess),2,'.',',');
                                        }else{
                                            $contractFob = number_format(($dValue['contract_fob']),2,'.',',');
                                        }
                                        
                                        $contractValue = (float)($contractFob * $dValue['order_qty']);
                                        $lsa_value += $contractValue;
                                    }
                                }else{
                                    $dValue['order_fob'] = $request->fob[$i] != null ? $request->fob[$i] : 0;

                                }

                                $insert[] = $dValue;
                                $ord = [
                                    'sales_contract_status' => 1,
                                    'sales_contract_id' => $request->con_id
                                ];
                                $updateOrd[] = [
                                    'data' => $ord,
                                    'keyval' => $request->order_id[$i]
                                ];


                            }


                        }
                        SalesContractAmend::where([
                            "id" => $request->amendment_id,
                        ])->update([
                            "lock_status" => 1,
                        ]);

                        if(count($insert)>0){
                            $chunkIns = collect($insert)->chunk(100);
                            foreach ($chunkIns as $key => $n) {
                                DB::table('cm_sales_contract_order')->insertOrIgnore(collect($n)->toArray());
                            }
                        }
                        // order update
                        if(count($updateOrd) > 0){
                            $chunkOrdUp = array_chunk($updateOrd, 100);
                            foreach($chunkOrdUp as $key => $ordUp){
                                (new QueryExtra)
                                ->table('mr_order_entry')
                                ->whereKey('order_id')
                                ->bulkup($ordUp);
                            }
                        }

                        $this->logFileWrite(
                            "Sales Contract Amendment Saved",
                            $request->con_id
                        ); //log entry
                        toastr()->success("Amendment Add Successfully");
                    } else {
                        $amend_qty = $contract_qty;
                        $amend_value = $contract_value;
                        $amend = SalesContractAmend::findOrFail(
                            $request->amendment_id
                        );
                        $amend->contract_qty = $amend_qty;
                        $amend->contract_value = $amend_value;
                        $amend->elc_amend_date = !empty(
                            $request->elc_amend_date
                        )
                            ? $request->elc_amend_date
                            : date("Y-m-d");
                        $amend->updated_by = auth()->user()->id;

                        $amend->save();
                        $last_id = $amend->id;
                        if ($amend->save()) {
                            if (isset($request->upload_sales_contract)) {
                                if (
                                    $request->hasfile("upload_sales_contract")
                                ) {
                                    foreach (
                                        $request->file("upload_sales_contract")
                                        as $file
                                    ) {
                                        $fileFullName =
                                            uniqid() .
                                            "-" .
                                            $file->getClientOriginalName();
                                        $directory =
                                            "assets/files/salesContract/" .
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
                                        $dataName[] =
                                            $directory . $fileFullName;
                                    }
                                }

                                for ($i = 0; $i < count($dataName); $i++) {
                                    DB::table("mr_file")->insert([
                                        "subject_id" => $request->con_id,
                                        "subject_type" => "sales_contract",
                                        "file" => $dataName[$i],
                                    ]);
                                }
                            }
                        }


                        $deleted_id_sales_order = array_diff(
                            $cm_sales_contract_oreder_id->toArray(),
                            $request->sales_order_id
                        );
                        SalesContractOrder::destroy($deleted_id_sales_order);
                        $insert = [];
                        $update = [];
                        $updateOrd = [];
                        $lsa_value = 0;
                        if (!empty($request->order_id)) {

                            if ($request->last_amend_lock_status != 1) {
                                for ( $i = 0; $i < sizeof($request->order_id); $i++) {
                                    $po_info = $get_po[$request->order_id[$i]]??[];
                                    $po_info = json_encode($po_info);

                                    $dValue = [
                                        "cm_sales_contract_id" => $request->con_id,
                                        "mr_order_entry_order_id" =>
                                            $request->order_id[$i],
                                        "order_no" => RemoveSpecialChar($request->order_code[$i]),
                                        "fabric_supplier_id" =>
                                            $request->ord_fabric_sup_id[$i],
                                        "fabric_supplier" =>
                                        RemoveSpecialChar($request->ord_fabric_sup_name[$i]),
                                        "fabric_article_id" =>
                                            $request->ord_fabric_art_id[$i],
                                        "fabric_art_name" =>
                                        RemoveSpecialChar($request->fabric_art_name[$i]),
                                        "stl_id" => $request->style_id[$i],
                                        "stl_no" => RemoveSpecialChar($request->stl_no[$i]),
                                        "stl_garment_description" =>
                                        RemoveSpecialChar($request->style_gmt_desc[$i]),
                                        "order_qty" => $request->qty[$i],
                                        "po_info" => $po_info,
                                        "order_exfactory_date" =>
                                            $request->order_delivery_date[$i],
                                        "contract_fob" =>
                                            $request->fob[$i] != null
                                                ? $request->fob[$i]
                                                : 0,
                                        "contract_value" =>
                                            $request->order_value[$i] != null
                                                ? $request->order_value[$i]
                                                : 0,
                                        "cm_sales_contract_amend_id" => $request->amendment_id,
                                        "order_type" => $request->orderType[$i],

                                    ];
                                    if ($request->buyer == 68 || $request->buyer == Buyer::BUYER_CENTRIC) {//levis
                                        $dValue['destination'] = $request->destination[$i] != null
                                                    ? $request->destination[$i]
                                                    : "";
                                        $dValue['additional_cost'] = $request->rfid[$i] != null
                                                    ? $request->rfid[$i]
                                                    : 0;
                                        $dValue['order_fob'] = $request->order_fob[$i] != null
                                        ? $request->order_fob[$i]
                                        : 0;
                                        if($lsa_status == 1 && isset($request->orderType[$i]) && in_array($request->orderType[$i], [1,3,5,7,9])){
                                            if(isset($request->lsa_status) && $request->lsa_status[$i] == 'LSA') {
                                                $percentage = 3;
                                                $calLess = ($percentage / 100) * $dValue['contract_fob'];
                                                $contractFob = number_format(($dValue['contract_fob'] - $calLess),2,'.',',');
                                            }else{
                                                $contractFob = number_format(($dValue['contract_fob']),2,'.',',');
                                            }
                                            $contractValue = (float)($contractFob * $dValue['order_qty']);
                                            $lsa_value += $contractValue;
                                        }
                                    }else{
                                        $dValue['order_fob'] = $request->fob[$i] != null ? $request->fob[$i] : 0;

                                    }
                                    $salesId = $request->sales_order_id[$i];
                                    if($salesId != null && in_array($salesId, $request->sales_order_id)){

                                        $update[] = [
                                            'data' => $dValue,
                                            'keyval' => $salesId
                                        ];
                                    }else{
                                        // insert
                                        $insert[] = $dValue;
                                    }
                                    $ord = [
                                        'sales_contract_status' => 1,
                                        'sales_contract_id' => $request->con_id
                                    ];
                                    $updateOrd[] = [
                                        'data' => $ord,
                                        'keyval' => $request->order_id[$i]
                                    ];
                                }
                                //    dd($insert,$update);
                                //insert
                                if(count($insert)>0){
                                    $chunkIns = collect($insert)->chunk(100);
                                    foreach ($chunkIns as $key => $n) {
                                        DB::table('cm_sales_contract_order')->insertOrIgnore(collect($n)->toArray());
                                    }
                                }

                                // update
                                if(count($update) > 0){
                                    $chunkUp = array_chunk($update, 100);
                                    foreach($chunkUp as $key => $salesOrd){
                                        (new QueryExtra)
                                        ->table('cm_sales_contract_order')
                                        ->whereKey('id')
                                        ->bulkup($salesOrd);
                                    }
                                }
                                // dd($update);
                                // order update
                                if(count($updateOrd) > 0){
                                    $chunkOrdUp = array_chunk($updateOrd, 100);
                                    foreach($chunkOrdUp as $key => $ordUp){
                                        (new QueryExtra)
                                        ->table('mr_order_entry')
                                        ->whereKey('order_id')
                                        ->bulkup($ordUp);
                                    }
                                }


                                toastr()->success("Amendment Updated");
                            } else {
                                toastr()->error("Amendment Already Locked!");
                            }
                        }

                        $this->logFileWrite(
                            "Sales Contract Amendment Saved",
                            $request->con_id
                        ); //log entry
                    }
                } elseif (isset($request->upload_sales_contract)) {
                    if ($request->hasfile("upload_sales_contract")) {
                        foreach (
                            $request->file("upload_sales_contract")
                            as $file
                        ) {
                            $fileFullName =
                                uniqid() . "-" . $file->getClientOriginalName();
                            $directory =
                                "assets/files/salesContract/" .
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
                            "subject_id" => $request->con_id,
                            "subject_type" => "sales_contract",
                            "file" => $dataName[$i],
                        ]);
                    }
                    toastr()->success("Amendment Updated");
                } else {
                    $amend = SalesContractAmend::findOrFail(
                        $request->amendment_id
                    );
                    $amend->elc_amend_date = !empty($request->elc_amend_date)
                        ? $request->elc_amend_date
                        : date("Y-m-d");
                    $amend->updated_by = auth()->user()->id;

                    $amend->save();

                    if ($amend->save()) {
                        if (isset($request->upload_sales_contract)) {
                            if ($request->hasfile("upload_sales_contract")) {
                                foreach (
                                    $request->file("upload_sales_contract")
                                    as $file
                                ) {
                                    $fileFullName =
                                        uniqid() .
                                        "-" .
                                        $file->getClientOriginalName();
                                    $directory =
                                        "assets/files/salesContract/" .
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
                                    "subject_id" => $request->con_id,
                                    "subject_type" => "sales_contract",
                                    "file" => $dataName[$i],
                                ]);
                            }
                        }
                    }
                    toastr()->success("Amendment Updated");
                }

                $salesContractUpdate = SalesContract::where([
                    "id" => $request->con_id,
                    // "lc_contract_no" => $request->exlc_contract_no,
                ])->update([
                    "close_date" => $request->close_date,
                    "lsd" => $request->lsd,
                ]);

                // update lsa value
                if($lsa_status == 1 && isset($last_id) && isset($lsa_value)){
                    SalesContractAmend::where('id', $last_id)->update(['lsa_value' => number_format($lsa_value,2,'.','')]);
                }
                
                DB::commit();
                return redirect()->back();
            } catch (\Exception $e) {
                // dd($e->getMessage());
                DB::rollback();
                if ($e->getCode() == 23000) {
                    $msg =
                        "Please check amendment checkbox before selecting orders";
                } else {
                    $msg = $e->getMessage();
                }
                toastr()->error($msg);
                return back();
            }
        }
    }


    public function salesContractReport(int $id)
    {
        $sales = SalesContract::with(
            "mr_buyer",
            "mr_unit",
            "approver",
            "buyer_contact"
        )
            ->where("id", $id)
            ->first();
        $amend = SalesContractAmend::where("cm_sales_contract_id", $id)
            ->get()
            ->keyBy("id");
        $last_amend_id = collect($amend)->last()->id;
        $first_amend_id = collect($amend)->first()->id;
        $sales->total_qty = collect($amend)->last()->contract_qty;
        $sales->total_value = collect($amend)->last()->contract_value;
        $last_amend_lock_status = collect($amend)->last()->lock_status;

        $sales->buyer_address = $sales
            ? ($sales->mr_buyer_b_id
                ? DB::table("buyer_addresses as a")
                    ->select("a.*", "c.cnt_name as country_name")
                    ->join("mr_country as c", "a.country_id", "=", "c.cnt_id")
                    ->where("mr_buyer_id", $sales->mr_buyer_b_id)
                    ->first()
                : "")
            : "";
        $sales->buyer_bank = $sales
            ? ($sales->mr_buyer_b_id
                ? DB::table("buyer_bank_accounts as bb")
                    ->select(
                        "bb.*",
                        "b.bank_name",
                        "br.branch_name",
                        "br.address"
                    )
                    ->join("bank as b", "bb.bank_id", "=", "b.id")
                    ->join(
                        "bank_branch as br",
                        "bb.bank_branch_id",
                        "=",
                        "br.id"
                    )
                    ->where("bb.mr_buyer_id", $sales->mr_buyer_b_id)
                    ->first()
                : "")
            : "";

        if ($sales->mr_buyer_b_id == 68) {
            $sales_order = DB::table("cm_sales_contract_order AS co")
                ->select(["co.*", "m.order_delivery_date"])
                ->leftJoin(
                    "mr_order_entry AS m",
                    "m.order_id",
                    "=",
                    "co.mr_order_entry_order_id"
                )
                ->orderBy("co.cm_sales_contract_amend_id", "ASC")
                ->where("cm_sales_contract_id", $id)
                ->where("cm_sales_contract_amend_id", $last_amend_id)
                ->get();
            // dd($sales_order);
        } elseif ($sales->mr_buyer_b_id == 47) {
            $sales_order = DB::table("cm_sales_contract_order AS co")
                ->select(["co.*", "m.order_delivery_date"])
                ->leftJoin(
                    "mr_order_entry AS m",
                    "m.order_id",
                    "=",
                    "co.mr_order_entry_order_id"
                )
                ->orderBy("co.cm_sales_contract_amend_id", "ASC")
                ->where("cm_sales_contract_id", $id)
                ->where("cm_sales_contract_amend_id", $first_amend_id)
                ->get();
        } else {
            $sales_order = DB::table("cm_sales_contract_order AS co")
                ->select(["co.*", "m.order_delivery_date"])
                ->leftJoin(
                    "mr_order_entry AS m",
                    "m.order_id",
                    "=",
                    "co.mr_order_entry_order_id"
                )
                ->orderBy("co.cm_sales_contract_amend_id", "ASC")
                ->where("cm_sales_contract_id", $id)
                ->where("cm_sales_contract_amend_id", $last_amend_id)
                ->get();
        }

        // dd(collect($sales_order)->sortByDesc('order_delivery_date')->pluck('order_delivery_date')->all());
        if ($sales->mr_buyer_b_id == 47) {
            $sales->last_order_delivery_date =
                collect($sales_order)->count() > 0
                    ? date(
                        "d-m-Y",
                        strtotime(
                            collect($sales_order)
                                ->sortByDesc("order_delivery_date")
                                ->first()->order_delivery_date
                        )
                    )
                    : "";
        } else {
            $sales->last_order_delivery_date =
                collect($sales_order)->count() > 0
                    ? date(
                        "d-m-Y",
                        strtotime(
                            "+21 days",
                            strtotime(
                                collect($sales_order)
                                    ->sortByDesc("order_delivery_date")
                                    ->first()->order_delivery_date
                            )
                        )
                    )
                    : "";
        }
        $sales->shipment_date =
            collect($sales_order)->count() > 0
                ? date(
                    "d-m-Y",
                    strtotime(
                        collect($sales_order)
                            ->sortByDesc("order_delivery_date")
                            ->last()->order_delivery_date
                    )
                )
                : "";

        $sales->last_amend_no =
            collect($amend)->count() > 0
                ? collect($amend)->last()->amend_no
                : "";

        if ($sales->mr_buyer->b_id == 49 && count($amend) > 1) {
            foreach ($amend as $key => $element) {
                if ($element["amend_no"] == 0) {
                    unset($amend[$key]);
                } else {
                    $sales->amend_info = $amend;
                    $sales->amend_row_span = count($amend);
                }
            }
        } else {
        }

        $amendment_condition_levis = "";

        if ($sales->mr_buyer_b_id == 68) {
            $sales->elc_amend_date =
                collect($amend)->count() > 0
                    ? collect($amend)->last()->elc_amend_date
                    : "";
            $total_qty = $sales->total_qty;
            $total_value = $sales->total_value;
            // dd($amend->toArray());
            $lastPopAmend = $amend->toArray();

            array_pop($lastPopAmend);

            $secondLastAmend_contract_qty =
                collect($lastPopAmend)->last()["contract_qty"] ?? 0;
            $secondLastAmend_contract_value =
                collect($lastPopAmend)->last()["contract_value"] ?? 0;
            // dd($secondLastAmend_contract_qty,$secondLastAmend_contract_value,collect($lastPopAmend)->last());
            $qty_difference = $total_qty - $secondLastAmend_contract_qty;
            $value_difference = $total_value - $secondLastAmend_contract_value;
            if ($sales->last_amend_no != 0) {
                if ($qty_difference >= 0) {
                    $amendment_condition_levis =
                        "Amend on " .
                        date("F j, Y", strtotime($sales->elc_amend_date)) .
                        " due to increased qty & value.";
                } elseif ($qty_difference < 0) {
                    $amendment_condition_levis =
                        "Amend on " .
                        date("F j, Y", strtotime($sales->elc_amend_date)) .
                        " due to reduced qty & value.";
                }
            }

            // dd($total_qty,$total_value,$lastPopAmend,$lastAmend_contract_qty,$lastAmend_contract_value);
        }

        $replace_key = [
            "{LC_CONTRACT_NO}",
            "{CURRENCY_NAME}",
            "{CURRENCY_CODE}",
            "{CONTRACT_VALUE}",
            "{CONTRACT_DATE}",
            "{EXPIRY_DATE}",
            "{SHIPMENT_DATE}",
            "{UNIT_NAME}",
            "{AMEND_CONDITION_LEVIS}",
        ];
        $replace_key_value = [
            $sales->lc_contract_no,
            "USD",
            '$',
            number_format($sales->total_value, 2, ".", ","),
            date("F j, Y", strtotime($sales->contract_issue_date)),
            $sales->last_order_delivery_date,
            $sales->shipment_date,
            $sales->mr_unit->hr_unit_name,
            $amendment_condition_levis,
        ];

        $sales->buyer_terms_conditions_one = $sales->mr_buyer
            ->terms_conditions_one
            ? str_replace(
                $replace_key,
                $replace_key_value,
                $sales->mr_buyer->terms_conditions_one
            )
            : "";
        $sales->buyer_terms_conditions_two = $sales->mr_buyer
            ->terms_conditions_two
            ? str_replace(
                $replace_key,
                $replace_key_value,
                $sales->mr_buyer->terms_conditions_two
            )
            : "";
        $sales->buyer_terms_conditions_three = $sales->mr_buyer
            ->terms_conditions_three
            ? str_replace(
                $replace_key,
                $replace_key_value,
                $sales->mr_buyer->terms_conditions_three
            )
            : "";

        return view(
            "merch.salescontract.report",
            compact("sales", "sales_order",'last_amend_lock_status')
        );
    }


    public function download_report_pdf(int $id,Request $request)
    {
        $type = $request['type'];
        // dd($type);
        $sales = SalesContract::with("mr_buyer","mr_unit","approver", "buyer_contact")
            ->where("id", $id)
            ->first();
        // dd($sales->elc_amend_date);
        $codes = $sales->hs_code ? array_unique(json_decode($sales->hs_code ?? [],true)) : [];
        // dd($codes);

        // $codes = collect($codes)->unique()->toArray(); // Now $codes is unique array of IDs
        
        $hs_code_query = DB::table("mbmcomm.garment_hs_code")
            ->whereIn("id", $codes)
            ->pluck('hs_code')
            ->toArray();
        
        // dd($hs_code_query);
        $salesAmend = SalesContractAmend::where("cm_sales_contract_id", $id)
            ->get()
            ->keyBy("id");
        if(!empty($request->amend_seclected_id)) {
            $amend = SalesContractAmend::where("cm_sales_contract_id", $id)->where('id',$request->amend_seclected_id)
            ->get()
            ->keyBy("id");
            $salesAmend = collect($salesAmend)->where('id', '<=', $request->amend_seclected_id);
        }else {
            $amend = SalesContractAmend::where("cm_sales_contract_id", $id)->where('lock_status',1)
            ->get()
            ->keyBy("id");
            
        }
        $last_amend = collect($amend)->last();
        $last_amend_id = collect($amend)->last()->id;
        if (!empty($request->amend_seclected_id)) {
            $last_amend = $amend->firstWhere('id', $request->amend_seclected_id);
            if ($amend->firstWhere('id', $request->amend_seclected_id)) {
                $last_amend_id = $last_amend->id;
            }
        }
        
        $first_amend_id = collect($amend)->first()->id;
        $sales->total_qty = collect($amend)->last()->contract_qty;
        $sales->total_value = collect($amend)->last()->contract_value;
        $sales->last_amend = $last_amend;
        $sales->buyer_address = $sales
            ? ($sales->mr_buyer_b_id
                ? DB::table("buyer_addresses as a")
                    ->select("a.*", "c.cnt_name as country_name")
                    ->join("mr_country as c", "a.country_id", "=", "c.cnt_id")
                    ->where("mr_buyer_id", $sales->mr_buyer_b_id)
                    ->first()
                : "")
            : "";
        $sales->buyer_bank = $sales
            ? ($sales->mr_buyer_b_id
                ? DB::table("buyer_bank_accounts as bb")
                    ->select(
                        "bb.*",
                        "b.bank_name",
                        "br.branch_name",
                        "br.address"
                    )
                    ->join("bank as b", "bb.bank_id", "=", "b.id")
                    ->join(
                        "bank_branch as br",
                        "bb.bank_branch_id",
                        "=",
                        "br.id"
                    )
                    ->where("bb.mr_buyer_id", $sales->mr_buyer_b_id)
                    ->first()
                : "")
            : "";

        if ($sales->mr_buyer_b_id == 47) {
            $sales_order_info = DB::table("cm_sales_contract_order AS co")
                ->select(["co.*"])
                ->orderBy("order_exfactory_date", "ASC")
                ->where("cm_sales_contract_id", $id)
                ->where("cm_sales_contract_amend_id", $first_amend_id)
                ->where("order_type",'!=', 2)
                ->get();
            $po_list = array_column($sales_order_info->toArray(), "po_info");
            $po_info = [];
            foreach ($po_list as $key => $po) {
                $p = (array) json_decode($po);
                if(!isset(array_values($p)[0])){
                    toastr()->error('PO Not Found for Some Order!');
                    return back();
                }
                if (count($po_info) > 0) {
                    $po_info = array_merge($po_info, array_values($p)[0]);
                } else {
                    $po_info = array_values($p)[0];
                }
            }

            $sales_order_info = collect($sales_order_info)->map(function ($q) {
                $p = (array) json_decode($q->po_info);
                $r = array_values($p);
                $s = $r[0];
                $q->po_ids = collect($s)
                    ->pluck("po_id")
                    ->toArray();
                return $q;
            });

            $sales_order = collect($po_info)
                ->map(function ($q) use ($sales_order_info) {
                    $p = (object) [];
                    foreach ($sales_order_info as $ord) {
                        if (in_array($q->po_id, $ord->po_ids)) {
                            $p = collect($q)->merge($ord);
                            return $p;
                        }
                    }
                })
                ->filter()
                ->all();


            $sales_order = collect($sales_order)
                ->groupBy("po_no", true)
                ->map(function ($q) {
                    $p = (object) [];
                    $p = $q->first();
                    $p["total_po_qty"] = $q->sum("po_qty");
                    $p["contract_value"] =
                        $p["total_po_qty"] * $p["contract_fob"];
                    return $p;
                })
                ->sortBy("id");

            $sales->total_qty = collect($sales_order)->sum("total_po_qty");
            $sales->total_value = collect($sales_order)->sum("contract_value");


        }
        elseif($sales->mr_buyer_b_id == 51)
        {
            $sales_order_info = DB::table("cm_sales_contract_order AS co")
            ->select(["co.*"])
            ->orderBy("order_exfactory_date", "ASC")
            ->where("cm_sales_contract_id", $id)
            ->where("cm_sales_contract_amend_id", $last_amend_id)
            ->where("order_type",'!=', 2)
            ->get();

            $amend_info = DB::table("cm_sales_contract_amend")
            ->where("id", $last_amend_id)
            ->first();
            $colorList = material_color_by_id();
           // $item['clr_id'] != null ? $colorList[$item['clr_id']]:''
            $po_list = array_column($sales_order_info->toArray(), "po_info");

            $po_info = [];
            foreach ($po_list as $key => $po) {

                $p = (array) json_decode($po);

                if(!isset(array_values($p)[0]))
                {
                    toastr()->error('PO Not Found for Some Order!');
                    return back();
                }

                if (count($po_info) > 0 )
                {
                   $po_info[] =  collect($po_info)->merge(array_values($p)[0]);
                }
                else
                {
                    $po_info[] =  collect($po_info)->merge(array_values($p)[0]);
                }
            }



            $sales_order_info = collect($sales_order_info)->map(function ($q) {
                $p = (array) json_decode($q->po_info);

                $r = array_values($p);

                if(isset($r)){
                    $s = $r;
                    $q->po_ids = collect($s)
                        ->pluck("po_id")
                        ->toArray();
                    return $q;
                }


            });
            $sales_order = collect($po_info)
                ->map(function ($q) use ($sales_order_info) {
                    $p = (object) [];
                    if(isset($q['po_id']))
                    {
                    foreach ($sales_order_info as $ord) {
                        if (in_array($q['po_id'], $ord->po_ids)) {
                            $p = collect($q)->merge($ord);
                            return $p;
                        }
                    }
                    }
                })
                ->filter()
                ->all();
            $sales_order = collect($sales_order)
                ->groupBy("po_no", true)
                ->map(function ($q) use ($colorList) {
                    $p = (object) [];
                    $p = $q->first();
                    $p["color_name"] = $p['clr_id'] != null ? $colorList[$p['clr_id']]->clr_name:'';
                    $p["total_po_qty"] = $q->sum("po_qty");
                    $p["contract_value"] =
                        $p["total_po_qty"] * $p["contract_fob"];
                    return $p;
                })
                ->sortBy("id");
                $sales->amndment_no = $amend_info->amend_no;
                $sales->amndment_date = $amend_info->elc_amend_date;

            $sales->total_qty = collect($sales_order)->sum("total_po_qty");
            $sales->total_value = collect($sales_order)->sum("contract_value");

        }
        elseif ($sales->mr_buyer_b_id == 44)
        {
            $sales_order_info = DB::table("cm_sales_contract_order as co")
            ->select(["co.*"])
            ->orderBy("order_exfactory_date", "ASC")
            ->where("cm_sales_contract_id", $id)
            ->where("cm_sales_contract_amend_id",$last_amend_id)
            ->where("order_type",'!=', 2)
            ->get();

            $amend_info = DB::table("cm_sales_contract_amend")
            ->where("id",$last_amend_id)
            ->first();

            $colorList = material_color_by_id();
            $po_list = array_column($sales_order_info->toArray(), "po_info");
            $po_info = [];

            $pData = [];

            $getType = '';

            foreach ($po_list as $key => $po)
             {
                $p = (array) json_decode($po);

                 foreach($p as $pm)
                {
                $getType = gettype($pm);
                $poData[] =  $pm;
                }

                if(!isset(array_values($p)[0])){
                    toastr()->error('PO Not Found for Some Order!');
                    return back();
                }

            }

            $sales_order_info = collect($sales_order_info)->map(function ($q) use ($getType)
            {

                $p = (array) json_decode($q->po_info);

                if($getType!='object')
                {
                    $r = array_values($p);
                    if(!empty($r[0]))
                    {
                    $q->po_ids = collect($r[0])->pluck("po_id")->toArray();
                    return $q;
                    }

                }
                else
                {
                    $r = array_values($p);
                    if(!empty($r))
                     {
                     $q->po_ids = collect($r)->pluck("po_id")->toArray();
                     return $q;
                     }
                }

            });


            $sales_order = collect($poData)
                ->map(function ($q) use ($sales_order_info) {
                    $p = (object) [];

                if(gettype($q)!='object')
                {
                    foreach ($sales_order_info as $ord)
                    {
                        foreach($q as $po_info)
                        {
                                if (in_array($po_info->po_id, $ord->po_ids))
                                {
                                    $p = collect($po_info)->merge($ord);
                                    return $p;
                                }
                        }
                    }
                }
                else
                {
                    foreach ($sales_order_info as $ord)
                    {
                       if (in_array($q->po_id, $ord->po_ids))
                       {
                           $p = collect($q)->merge($ord);
                           return $p;
                       }
                    }
                }

                })
                ->filter()
                ->all();


            $sales_order = collect($sales_order)->map(function($q){
                $q['group'] = $q['mr_order_entry_order_id'].'-'.$q['po_no'];
                return $q;
            });
            $sales_order = collect($sales_order)
            ->groupBy('group', true)
            ->map(function ($q) use ($colorList,$type) {
                $p = (object) [];
                $p = $q->first();
                $p["color_name"] = $p['clr_id'] != null ? $colorList[$p['clr_id']]->clr_name:'';
                $p["total_po_qty"] = $q->sum("po_qty");
                // $p["contract_value"] =
                //     $p["total_po_qty"] * $p["contract_fob"];
                if($type == 'comm_sales_contract')
                {
                $p["contract_fob"] = isset($q->first()['po_fob']) ? ($q->first()['po_fob'])-((6/100)*($q->first()['po_fob'])) : ($p["contract_fob"])-((6/100)*($p["contract_fob"]));
                }
                else
                {
                $p["contract_fob"] = isset($q->first()['po_fob']) ? $q->first()['po_fob'] : $p["contract_fob"];
                }

                $p["contract_value"] = $p["total_po_qty"] * $p["contract_fob"];
                return $p;
            })
            ->sortBy("id");
            $sales->amndment_no = $amend_info->amend_no;
            $sales->amndment_date = $amend_info->elc_amend_date;



            $sales->total_qty = collect($sales_order)->sum("total_po_qty");
            $sales->total_value = collect($sales_order)->sum("contract_value");


        }
        elseif ($sales->mr_buyer_b_id == 134)
        {
            $sales_order_info = DB::table("cm_sales_contract_order as co")
            ->select(["co.*"])
            ->orderBy("order_exfactory_date", "ASC")
            ->where("cm_sales_contract_id", $id)
            ->where("cm_sales_contract_amend_id",$last_amend_id)
            ->where("order_type",'!=', 2)
            ->get();
            
            // dd($sales_order_info);
            $amend_info = DB::table("cm_sales_contract_amend")
            ->where("id",$last_amend_id)
            ->first();

            $colorList = material_color_by_id();
            $po_list = array_column($sales_order_info->toArray(), "po_info");

            $po_info = [];
            $poData = [];

            foreach ($po_list as $key => $po)
             {
                $p = (array) json_decode($po);

                 foreach($p as $pm)
                {
                $poData[] =  $pm;
                }

                if(!isset(array_values($p)[0])){
                    toastr()->error('PO Not Found for Some Order!');
                    return back();
                }

             }

            $sales_order_info = collect($sales_order_info)->map(function ($q)
            {
                $item_description_info = DB::table("mr_order_bom_costing_booking")
                ->select('item_description')
                ->where("mr_style_stl_id", $q->stl_id)
                ->where("item_description","<>", "TBA")
                ->where("mr_material_category_mcat_id",1)
                ->pluck('item_description')
                ->unique()
                ->filter()
                ->all();

                $q->stl_description = !empty($item_description_info)?implode(',', $item_description_info):'';
                $p = (array) json_decode($q->po_info);
                $r = array_values($p);
                if(!empty($r))
                 {
                 $s = $r;
                 $q->po_ids = collect($s)->pluck("po_id")->toArray();
                 return $q;
                 }

            });

            $sales_order = collect($poData)
                ->map(function ($q) use ($sales_order_info) {
                    $p = (object) [];

                    foreach ($sales_order_info as $ord)
                     {
                        if (in_array($q->po_id, $ord->po_ids))
                        {
                            $p = collect($q)->merge($ord);
                            return $p;
                        }
                     }
                })
                ->filter()
                ->all();


            $sales_order = collect($sales_order)->map(function($q)
            {
                $q['group'] = $q['mr_order_entry_order_id'].'-'.$q['po_no'];
                return $q;
            });

            $sales_order = collect($sales_order)
            ->groupBy('group', true)
            ->map(function ($q) use ($colorList,$type) {
                $p = (object) [];
                $p = $q->first();
                $p["color_name"] = isset($colorList[$p['clr_id']]) ? $colorList[$p['clr_id']]->clr_name:'';
                $p["total_po_qty"] = $q->sum("po_qty");
                $p["contract_fob"] = isset($q->first()['po_fob']) ? $q->first()['po_fob'] : $p["contract_fob"];
                $p["contract_value"] = $p["total_po_qty"] * $p["contract_fob"];
                return $p;
            })
            ->sortBy("id");

            $sales->amndment_no = $amend_info->amend_no;
            $sales->amndment_date = $amend_info->elc_amend_date;

            $sales->total_qty = collect($sales_order)->sum("total_po_qty");
            $sales->total_value = collect($sales_order)->sum("contract_value");
            $sales->season_id = 0;
            $getOrder = collect($sales_order)->whereNotNull('mr_order_entry_order_id')->pluck("mr_order_entry_order_id")->first();
            if(!empty($getOrder)) {
                $seasonIds = DB::table('mr_order_entry')->where('order_id', $getOrder)->pluck('mr_season_se_id')->first();
                $sales->season_id = $seasonIds;
            }
            // dd($sales_order);

        }
        elseif ($sales->mr_buyer_b_id == 49) {

                $sales_order = DB::table("cm_sales_contract_order AS co")
                ->select([
                    "co.*",
                    "o.order_delivery_date",
                    "p.prd_type_name"
                ])
                 ->leftJoin(
                    "mr_order_entry as o",
                    "o.order_id",
                    "=",
                    "co.mr_order_entry_order_id"
                )
                 ->leftJoin(
                    "mr_style AS s",
                    "o.mr_style_stl_id",
                    "=",
                    "s.stl_id"
                          )
                ->leftJoin(
                    "mr_product_type as p",
                    "s.prd_type_id",
                    "=",
                    "p.prd_type_id"
                )

                ->orderBy("co.cm_sales_contract_amend_id", "ASC")
                ->where("cm_sales_contract_id", $id)
                ->where("cm_sales_contract_amend_id", $last_amend_id)
                ->where("co.order_type","<>",'2')
                ->get();

               $amend_info = DB::table("cm_sales_contract_amend")
               ->where("id",$last_amend_id)
               ->first();

                $po_list = array_column($sales_order->toArray(), "po_info");
               // $po_info = [];
                $poData = [];

                foreach ($sales_order as $key => $order)
                {
                 $po_info = (array) json_decode($order->po_info);



                    if(!empty($po_info)){
                        foreach($po_info as $po){

                           if(gettype($po)!='object')
                           {
                            foreach(array_values($po) as $po_merge)
                            {
                                $poData[] = collect($po_merge)->merge($order);
                            }

                           }
                           else
                           {
                            $poData[] = collect($po)->merge($order);
                           }
                        }
                    }
                    else
                    {
                    $custom_po_info = array(
                        'po_id' => null,
                        'po_no' => 4500000001,
                        'po_qty' => $order->order_qty,
                        'po_delivery_country' =>null,
                        'remarks' => $order->stl_no.'-00000000000',
                        'port_id' => null,
                        'clr_id' => null,
                        'mr_order_entry_order_id' => null,
                        'order_exfactory_date' => $order->order_delivery_date,
                        'entry_status' => null
                    );

                    $poData[] = collect($custom_po_info)->merge($order);

                    }
                };

            $sales_order = collect($poData)
            ->groupBy(function($item, $key){
                return $item['mr_order_entry_order_id'];
            })
            ->map(function ($q) {
                $p = (object) [];
                $p = $q->first();
                $p["total_po_qty"] = $q->sum("po_qty");

                $p["contract_value"] =
                    $p["total_po_qty"] * $p["contract_fob"];
                return $p;
            })
            ->sortBy("id");


           $sales->amndment_no = $amend_info->amend_no;
           $sales->amndment_date = $amend_info->elc_amend_date;

           $sales->total_qty = collect($sales_order)->sum("total_po_qty");
           $sales->total_value = collect($sales_order)->sum("contract_value");

        }
        elseif ($sales->mr_buyer_b_id == 68) {
            $sales_order = DB::table("cm_sales_contract_order AS co")
                ->select(["co.*","moe.lsa_status", 's.prd_type_id', 'moe.mr_season_se_id'])
                ->leftJoin('mr_order_entry as moe','moe.order_id','co.mr_order_entry_order_id')
                ->leftJoin('mr_style as s','co.stl_id','s.stl_id')
                ->orderBy("co.order_exfactory_date", "ASC")
                ->where("co.cm_sales_contract_id", $id)
                ->where("co.cm_sales_contract_amend_id", $last_amend_id)
                // ->where("co.order_type",'!=', 2)
                ->whereIn("co.order_type", [1,3,5,7,9])
                ->get();

        } else {
            $sales_order = DB::table("cm_sales_contract_order AS co")
                ->select(["co.*"])

                ->orderBy("order_exfactory_date", "ASC")
                ->where("cm_sales_contract_id", $id)
                ->where("cm_sales_contract_amend_id", $last_amend_id)
                ->where("order_type",'!=', 2)
                ->get();
        }
        // dd($type);
        // dd($sales->mr_buyer->b_id, ($amend));
        if ($sales->mr_buyer->b_id == 49 && count($salesAmend) > 1) {
            foreach ($salesAmend as $key => $element) {
                if ($element["amend_no"] == 0) {
                    unset($salesAmend[$key]);
                } else {
                    $sales->amend_info = $salesAmend;
                    $sales->amend_row_span = count($salesAmend);
                }
            }
        }
         else {
            $sales->last_amend_no =
                collect($sales_order)->count() > 0
                    ? collect($salesAmend)->last()->amend_no
                    : "";
            $sales->elc_amend_date =
                collect($salesAmend)->count() > 0
                    ? collect($salesAmend)->last()->elc_amend_date
                    : "";
        }

        $amendment_condition_levis = "";
        if ($sales->mr_buyer_b_id == 68 || $sales->mr_buyer_b_id == 167) {
            $total_qty = $sales->total_qty;
            $total_value = $sales->total_value;
            // dd($amend->toArray());
            $lastPopAmend = $amend->toArray();
            array_pop($lastPopAmend);

            $secondLastAmend_contract_qty =
                collect($lastPopAmend)->last()["contract_qty"] ?? 0;
            $secondLastAmend_contract_value =
                collect($lastPopAmend)->last()["contract_value"] ?? 0;
            // dd($secondLastAmend_contract_qty,$secondLastAmend_contract_value,collect($lastPopAmend)->last());
            $qty_difference = $total_qty - $secondLastAmend_contract_qty;
            $value_difference = $total_value - $secondLastAmend_contract_value;
            $amend_seclected_id = request()->has('amend_seclected_id') ? request()->amend_seclected_id : '';
            $cm_sales_contract_qty_diff = $cm_sales_contract_value_diff = 0;
            $applied_word = "";
            if($amend_seclected_id){
                $inc_dec_cq = DB::table("cm_sales_contract_amend")->where("id", $amend_seclected_id)->where('amend_no', '>', 0)->first();
                if($inc_dec_cq){
                    $ammend_no = $inc_dec_cq->amend_no;
                    $cm_sales_contract_id = $inc_dec_cq->cm_sales_contract_id;
                    $cm_sales_contract_qty = $inc_dec_cq->contract_qty;
                    $cm_sales_contract_value = $inc_dec_cq->contract_value;
                    $inc_dec_cq2 = DB::table("cm_sales_contract_amend")->where("cm_sales_contract_id", $cm_sales_contract_id)->where('amend_no', ($ammend_no - 1))->first();
                    $cm_sales_contract_qty2 = $inc_dec_cq2->contract_qty;
                    $cm_sales_contract_value2 = $inc_dec_cq2->contract_value;
                    $cm_sales_contract_qty_diff = $cm_sales_contract_qty - $cm_sales_contract_qty2;
                    $cm_sales_contract_qty_dcm_sales_contract_value_diffiff = $cm_sales_contract_value - $cm_sales_contract_value2; 
                    if($cm_sales_contract_qty_diff > 0){
                        $applied_word = 'increased';
                    } else {
                        $applied_word = 'decreased';
                    }    
                }                
            }

            if ($sales->last_amend_no != 0) {
                if(isset($type) &&  $type == 'lsa_sales_contract'){
                    if ($qty_difference >= 0 && $value_difference >= 0) {
                        $amendment_condition_levis =
                            "Amend on " .
                            date("F j, Y", strtotime($last_amend->amend_apparel_date)) .
                            " due to $applied_word qty & value.";
                    } elseif ($qty_difference < 0 && $value_difference < 0) {
                        $amendment_condition_levis =
                            "Amend on " .
                            date("F j, Y", strtotime($last_amend->amend_apparel_date)) .
                            " due to $applied_word qty & value.";
                    }
                } else{
                    if ($qty_difference >= 0 && $value_difference >= 0) {
                        $amendment_condition_levis =
                            "Amend on " .
                            date("F j, Y", strtotime($sales->elc_amend_date)) .
                            " due to $applied_word qty & value.";
                    } elseif ($qty_difference < 0 && $value_difference < 0) {
                        $amendment_condition_levis =
                            "Amend on " .
                            date("F j, Y", strtotime($sales->elc_amend_date)) .
                            " due to $applied_word qty & value.";
                    }
                }
                
            }
            if(isset($type) &&  $type == 'lsa_sales_contract'){
                $sales->total_value = collect($amend)->last()->lsa_value;;
            }
        }
        $buyerNotifyChunk = collect([]);
        $replace_key = [
            "{LC_CONTRACT_NO}",
            "{CURRENCY_NAME}",
            "{CURRENCY_CODE}",
            "{CONTRACT_VALUE}",
            "{CONTRACT_DATE}",
            "{EXPIRY_DATE}",
            "{SHIPMENT_DATE}",
            "{UNIT_NAME}",
            "{AMEND_CONDITION_LEVIS}",
            "{SHIPMENT_COUNTRY}",
            "{BUYER_NOTIFY}"
        ];
        $shipmetCountry = '';
        $buyerNotify = '';
        if($sales->mr_buyer_b_id == 68){
            if($type != 'lsa_sales_contract'){
                $shipmetCountry = 'USA/CANADA/MEXICO/CHILE/PERU/PANAMA/BOLIVIA/BRAZIL/COLOMBIA/ ARGENTINA/URUGUAY/VENEZULEA';
                $buyerNotify = "1. LEVI STRAUSS & CO. (LEVI'S PLAZA) 1155 BATTERY STREET SAN FRANCISCO, CA 94111, USA
                    <br>2. LEVI STRAUSS & CO. ( CANADA) INC. 90 CLAIREVILLE DRIVE ETOBICOKE ON CANADA M9W 5Y1
                    <br>3. LEVI STRAUSS DE MEXICO S.A. DE C. V. JAIME BALMES NO. 8 OFICINA 502 COL.LOS MORALES POLANCO, DELEGACION MIGUEL HIDALGO,C.P.11510,MEXICO,D.F.
                    <br>4. LEVI STRAUSS DO BRASIL IND COM LTDA AVENIDA PORTUGAL ,400,GALPOES 5B E 6B-ITAQUL ITAPEVI/SP-BRAZIL
                    <br>5. LEVI STRAUSS CHILE LIMITADA BADAJOZ 45 EDIFICIO BADAJOZ, OFICINA 1101 CONJUNTO FUNDADORES COMUNA DE LAS CONDES, SANTIAGO DE CHILE
                    <br>6. LEVI STRAUSS BOLIVIA SRL EDIF. AMBASSADOR BUSINESS CENTER, PISO 18, AV. SAN MARTÍN Nº 155, EQUIPETROL, SANTA CRUZ, BOLIVIA
                    <br>7. LS BATWING PERU SRL RUC: 20605214038 AV. SANTA CRUZ NRO. 515, MIRAFLORES LIMA - PERU
                    <br>8. COL OTM S.A.S NIT: 900.451.936 - 8 EXPOFARO S.A.S NIT. 800.080.027-2APOYO LOGISTICO ZF SAS NIT: 901.080.526-2ZONA FRANCA RIO NEGRO BOD 174 ANTIOQUIA - COLOMBIA / CARGA EN OTM
                    <br>9. LEURU S.A AV. DEL LIBERTADOR 6350 PISO 10 CP 1428 CIUDAD AUTÓNOMA DE BUENOS AIRES ARGENTINA
                    <br>10. MARTEX S.A. MARCELINO SOSA 2416 MONTEVIDEO- CP 11800 URUGUAY
                    <br>11. INTERNATIONAL APPAREL CORP. MANZANA 50,ANENIDA 6 CON CALLE 4,LOCAL #5 FRANCE FIELD,ZONA LIBRE DE COLON REP DE PANAMA
                    <br>12. NIUZAI ZONA LIBRE, S.A. INTERPLAZA, LOCAL 9, SEGUNDO PISO,CALLE A FRANCE FIELD, ZONA LIBRE DE COLONDIAGONAL A LA ADMINISTRACION.";    
            }
            
            $latestSeason = collect($sales_order)->where('mr_season_se_id', '>=', 178)->count();
            if($latestSeason > 0){
                $buyerNotifyData = DB::table('mr_buyer_notify_parties as bnp')
                    ->select(DB::raw('UPPER(c.cnt_name) as cnt_name'), 'c.cnt_id', 'bnp.address')
                    ->leftJoin('mr_country as c', 'bnp.country_id', 'c.cnt_id')
                    ->where('bnp.mr_buyer_id', 68)
                    ->whereNull('bnp.deleted_at')
                    ->get();
                $cntName = collect($buyerNotifyData)->pluck('cnt_name')->unique();
                $shipmetCountry = implode('/', $cntName->toArray());
                $buyerNotify = '';
                $i = 0;
                $j = 0;
                $buyerNotifyChunk = collect($buyerNotifyData)->chunk(25);
                // dd($buyerNotifyChunk);
                foreach ($buyerNotifyChunk as $key => $bnData) {
                    ++$j;
                    $buyerNotify .= '<div class="pagebreak pagebreak-'.$j.'" style="width:100%;">';
                    foreach ($bnData as $key => $bnd) {
                        // dd($bnd);
                        // $i = $i+1;
                        $addressRmvTag = strip_tags($bnd->address);
                        $addressRmvLine = preg_replace('/([\r\n\t])/', '', $addressRmvTag);
                        $buyerNotify .= '<ol style="width:650px;">'.++$i.'. '.$addressRmvLine.'</ol>'.'</br>';
                    }
                    $buyerNotify .= '</ul></div>';
                }
                
            }

            $new_total_value = 0;
            if(isset($type) &&  $type == 'lsa_sales_contract'){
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
            } else {
                foreach ($sales_order as $new_item){                
                    $new_total_value += $new_item->contract_value;
                }
            }
        } else {
            $new_total_value = $sales->total_value;
        }

        $replace_key_value = [
            $sales->lc_contract_no,
            "USD",
            '$',
            number_format($new_total_value, 2, ".", ","), //number_format($sales->total_value, 2, ".", ","),
            (isset($type) && $type == 'lsa_sales_contract')?date("F j, Y", strtotime($sales->apparel_issue_date ? $sales->apparel_issue_date : $sales->contract_issue_date)):date("F j, Y", strtotime($sales->contract_issue_date)),
            date("d-m-Y",strTotime($sales->close_date)),
            date("d-m-Y",strTotime($sales->lsd)),
            $sales->mr_unit->hr_unit_name,
            $amendment_condition_levis,
            $shipmetCountry,
            $buyerNotify
        ];
        $sales->countBuyerNotify = count($buyerNotifyChunk)??0;
        $sales->buyer_terms_conditions_one = $sales->mr_buyer
            ->terms_conditions_one
            ? str_replace(
                $replace_key,
                $replace_key_value,
                $sales->mr_buyer->terms_conditions_one
            )
            : "";
        $sales->buyer_terms_conditions_two = $sales->mr_buyer
            ->terms_conditions_two
            ? str_replace(
                $replace_key,
                $replace_key_value,
                $sales->mr_buyer->terms_conditions_two
            )
            : "";
            

            // dd($sales->buyer_terms_conditions_two);
        $sales->buyer_terms_conditions_three = $sales->mr_buyer
            ->terms_conditions_three
            ? str_replace(
                $replace_key,
                $replace_key_value,
                $sales->mr_buyer->terms_conditions_three
            )
            : "";
            
        
        if ($sales->mr_buyer->b_id == 47) {
            $pdf = PDF::loadView("merch.salescontract.report-pdf-hm",compact("sales", "sales_order"));
            return $pdf->stream("sales-contract-" . $sales->lc_contract_no . ".pdf");
        }
        elseif ($sales->mr_buyer->b_id == 134)
        {
            $pdf = PDF::loadView("merch.salescontract.report-pdf-idkids",compact("sales", "sales_order"));
            $pdf->output();
            $dom_pdf = $pdf->getDomPDF();
            $canvas = $dom_pdf->get_canvas();
            $canvas->page_text(520,800,"Page {PAGE_NUM} of {PAGE_COUNT}",null,10,[0, 0, 0]);
            return $pdf->stream( "sales-contract-" . $sales->lc_contract_no . ".pdf");
        }
        elseif ($sales->mr_buyer->b_id == 68) {
            if(isset($sales->lsa_status) && ($sales->lsa_status == 0 || $sales->lsa_status == 1)){
                $byr = DB::table('mr_buyer')->select('b_id', 'b_name', 'b_shortname', 'b_address', 'terms_conditions_one', 'terms_conditions_two', 'terms_conditions_three')->where('b_shortname', 'ARAL')->first();

                if($byr != null){
                    $sales->mr_buyer->terms_conditions_one = $byr->terms_conditions_one;
                    $sales->mr_buyer->terms_conditions_two = $byr->terms_conditions_two;
                    $sales->mr_buyer->terms_conditions_three = $byr->terms_conditions_three;
                    $sales->buyer_lsa_address = $byr->b_address??$sales->b_mr_buyer->b_address;
                    $sales->buyer_lsa_name = $byr->b_name??$sales->b_mr_buyer->b_name;
                    $sales->buyer_bank = $byr->b_id
                        ? DB::table("buyer_bank_accounts as bb")
                            ->select(
                                "bb.*",
                                "b.bank_name",
                                "br.branch_name",
                                "br.address"
                            )
                            ->join("bank as b", "bb.bank_id", "=", "b.id")
                            ->join(
                                "bank_branch as br",
                                "bb.bank_branch_id",
                                "=",
                                "br.id"
                            )
                            ->where("bb.mr_buyer_id", $byr->b_id)
                            ->first()
                        : $sales->buyer_bank;
                }
                $sales->buyer_terms_conditions_one = $sales->mr_buyer
                    ->terms_conditions_one
                    ? str_replace(
                        $replace_key,
                        $replace_key_value,
                        $sales->mr_buyer->terms_conditions_one
                    )
                    : "";
                $sales->buyer_terms_conditions_two = $sales->mr_buyer
                    ->terms_conditions_two
                    ? str_replace(
                        $replace_key,
                        $replace_key_value,
                        $sales->mr_buyer->terms_conditions_two
                    )
                    : "";
                    $insertRow = '
                        <tr>
                        <td align="left" valign="middle" height="21">(07)</td>
                        <td align="left" valign="middle">HS Code</td>
                        <td align="left" valign="middle">&nbsp;</td>
                        <td align="left" valign="middle"><strong>' . (count($hs_code_query) > 0 ? implode(', ', $hs_code_query) : '') . '</strong></td>
                        </tr>
                        ';
                    $search = '<td style="width: 100%; height: 35.2188px;" colspan="4" align="left" valign="middle" height="21">(Quantity, Price &amp; Delivery date may be changed at both Buyer &amp; Seller&rsquo;s concurrence)</td>';

                    if (strpos($sales->buyer_terms_conditions_two , $search) !== false) {
                        // Insert the new row just before the search text
                        $sales->buyer_terms_conditions_two  = str_replace(
                            $search,
                            $insertRow . $search,
                            $sales->buyer_terms_conditions_two 
                        );
                    }
                $sales->buyer_terms_conditions_three = $sales->mr_buyer
                    ->terms_conditions_three
                    ? str_replace(
                        $replace_key,
                        $replace_key_value,
                        $sales->mr_buyer->terms_conditions_three
                    )
                    : "";

            }
            if(isset($type) &&  $type == 'lsa_sales_contract'){
                $product_type = DB::table('mr_product_type')->pluck('prd_type_name', 'prd_type_id');
                // dd($product_type);
                $pdf = PDF::loadView("merch.salescontract.report-pdf-levis-lsa",compact("sales", "sales_order", 'product_type'));
                // return view("merch.salescontract.report-pdf-levis-lsa",compact("sales", "sales_order"));
            }else{
                $pdf = PDF::loadView("merch.salescontract.report-pdf-levis",compact("sales", "sales_order"));
                // return view("merch.salescontract.report-pdf-levis",compact("sales", "sales_order"));
            }
            // dd($sales->buyer_terms_conditions_two );
            // dd($sales);
            $pdf->output();
            $dom_pdf = $pdf->getDomPDF();
            $canvas = $dom_pdf->get_canvas();
            $canvas->page_text( 520, 800, "Page {PAGE_NUM} of {PAGE_COUNT}",null,10,[0, 0, 0]);
            return $pdf->stream("sales-contract-" . $sales->lc_contract_no . ".pdf");

        }
        elseif ($sales->mr_buyer->b_id == 49)
        {
            // dd($sales->amend_info);
            $pdf = PDF::loadView( "merch.salescontract.report-pdf-gstar",compact("sales", "sales_order") );
            return $pdf->stream("sales-contract-" . $sales->lc_contract_no . ".pdf");
        }

        elseif ($sales->mr_buyer->b_id == 44 && $type == 'comm_sales_contract')
        {
            $pdf = PDF::loadView("merch.salescontract.report-pdf-jcp-comm",compact("sales", "sales_order"));
            return $pdf->stream("sales-contract-" . $sales->lc_contract_no . ".pdf");
        }
        elseif ($sales->mr_buyer->b_id == 44)
         {
            $pdf = PDF::loadView("merch.salescontract.report-pdf-jcp",compact("sales", "sales_order"));
            return $pdf->stream("sales-contract-" . $sales->lc_contract_no . ".pdf");
        }
         elseif ($sales->mr_buyer->b_id == 51)
         {
            $pdf = PDF::loadView("merch.salescontract.report-pdf-ovs",compact("sales", "sales_order"));
            return $pdf->stream("sales-contract-" . $sales->lc_contract_no . ".pdf" );
        }
        elseif ($sales->mr_buyer->b_id == 170 && $type == 'comm_sales_contract')
        {
            $colorList = collect(material_color_by_id())->pluck('clr_name','clr_id');
            $pdf = PDF::loadView("merch.salescontract.report-pdf-piazza-comm",compact("sales", "sales_order", "colorList"));
            return $pdf->stream("sales-contract-" . $sales->lc_contract_no . ".pdf");
        }
        elseif ($sales->mr_buyer->b_id == 170)
        {
            $colorList = collect(material_color_by_id())->pluck('clr_name','clr_id');
            $pdf = PDF::loadView("merch.salescontract.report-pdf-piazza",compact("sales", "sales_order", "colorList"));
            return $pdf->stream("sales-contract-" . $sales->lc_contract_no . ".pdf" );
        } elseif ($sales->mr_buyer->b_id == 167) {
            $last_item = $sales_order[count($sales_order) - 1] ?? [];
            $po_ex_fty = null;
            $po_info = json_decode($last_item->po_info, true);
            $po_info_values = array_values($po_info);
            $po_info_object = [];
            if (!empty($po_info_values)) {
                $po_info_object = $po_info_values[0];
            }
            $last_po_ex_fty = $po_info_object['po_ex_fty'] ?? null;
            if(!empty($last_po_ex_fty)){
                $sales->last_po_ex_fty = $last_po_ex_fty;
            };

            $hs_code_string = null;
            if (!empty($sales->hs_code)) {
                $hs_code_string = trim($sales->hs_code, '[]');
                $hs_code_array = explode(',', $hs_code_string);
    
                $hs_code_array = array_map(function($item) {
                    return intval(trim($item, '"'));
                }, $hs_code_array);

                $hs_query = DB::table("mbmcomm.garment_hs_code")->whereIn("id", $hs_code_array)->get()->pluck('hs_code')->toArray();
                $hs_code_string = implode(', ', $hs_query);
                $sales->hs_code_string = $hs_code_string;
            }
            
            $colorList = collect(material_color_by_id())->pluck('clr_name','clr_id');
            $pdf = PDF::loadView("merch.salescontract.report-pdf-quetico",compact("sales", "sales_order", "colorList"));
            // return view("merch.salescontract.report-pdf-quetico",compact("sales", "sales_order", "colorList"));
            return $pdf->stream("sales-contract-" . $sales->lc_contract_no . ".pdf" );
        }
        else
         {
            $pdf = PDF::loadView("merch.salescontract.report-pdf",compact("sales", "sales_order") );
            return $pdf->stream( "sales-contract-" . $sales->lc_contract_no . ".pdf" );
        }
    }
    public function download_report_pdf_copy(int $id,Request $request)
    {
        $type = $request['type'];
        $sales = SalesContract::with("mr_buyer","mr_unit","approver", "buyer_contact")
            ->where("id", $id)
            ->first();

        $amend = SalesContractAmend::where("cm_sales_contract_id", $id)
            ->get()
            ->keyBy("id");

        $last_amend_id = collect($amend)->last()->id;
        $first_amend_id = collect($amend)->first()->id;
        $sales->total_qty = collect($amend)->last()->contract_qty;
        $sales->total_value = collect($amend)->last()->contract_value;

        $sales->buyer_address = $sales
            ? ($sales->mr_buyer_b_id
                ? DB::table("buyer_addresses as a")
                    ->select("a.*", "c.cnt_name as country_name")
                    ->join("mr_country as c", "a.country_id", "=", "c.cnt_id")
                    ->where("mr_buyer_id", $sales->mr_buyer_b_id)
                    ->first()
                : "")
            : "";
        $sales->buyer_bank = $sales
            ? ($sales->mr_buyer_b_id
                ? DB::table("buyer_bank_accounts as bb")
                    ->select(
                        "bb.*",
                        "b.bank_name",
                        "br.branch_name",
                        "br.address"
                    )
                    ->join("bank as b", "bb.bank_id", "=", "b.id")
                    ->join(
                        "bank_branch as br",
                        "bb.bank_branch_id",
                        "=",
                        "br.id"
                    )
                    ->where("bb.mr_buyer_id", $sales->mr_buyer_b_id)
                    ->first()
                : "")
            : "";

        if ($sales->mr_buyer_b_id == 47) {
            $sales_order_info = DB::table("cm_sales_contract_order AS co")
                ->select(["co.*"])
                ->orderBy("order_exfactory_date", "ASC")
                ->where("cm_sales_contract_id", $id)
                ->where("cm_sales_contract_amend_id", $first_amend_id)
                ->where("order_type",'!=', 2)
                ->get();

            $po_list = array_column($sales_order_info->toArray(), "po_info");
            $po_info = [];
            foreach ($po_list as $key => $po) {
                $p = (array) json_decode($po);
                if(!isset(array_values($p)[0])){
                    toastr()->error('PO Not Found for Some Order!');
                    return back();
                }
                if (count($po_info) > 0) {
                    $po_info = array_merge($po_info, array_values($p)[0]);
                } else {
                    $po_info = array_values($p)[0];
                }
            }

            $sales_order_info = collect($sales_order_info)->map(function ($q) {
                $p = (array) json_decode($q->po_info);
                $r = array_values($p);
                $s = $r[0];
                $q->po_ids = collect($s)
                    ->pluck("po_id")
                    ->toArray();
                return $q;
            });

            $sales_order = collect($po_info)
                ->map(function ($q) use ($sales_order_info) {
                    $p = (object) [];
                    foreach ($sales_order_info as $ord) {
                        if (in_array($q->po_id, $ord->po_ids)) {
                            $p = collect($q)->merge($ord);
                            return $p;
                        }
                    }
                })
                ->filter()
                ->all();

            // dd($sales_order[0],$sales_order1[0]);

            $order_delivery_date = collect($sales_order)
                ->pluck("order_exfactory_date")
                ->values();

            $latest_date_of_shipment = date(
                "Y-m-d",
                strTotime($order_delivery_date->last())
            );
            $expiry_date_of_shipment = date(
                "Y-m-d",
                strtotime("+30 days", strTotime($latest_date_of_shipment))
            );

            $sales_order = collect($sales_order)
                ->groupBy("po_no", true)
                ->map(function ($q) {
                    $p = (object) [];
                    $p = $q->first();
                    $p["total_po_qty"] = $q->sum("po_qty");
                    $p["contract_value"] =
                        $p["total_po_qty"] * $p["contract_fob"];
                    return $p;
                })
                ->sortBy("id");

            $sales->total_qty = collect($sales_order)->sum("total_po_qty");
            $sales->total_value = collect($sales_order)->sum("contract_value");


        }
        elseif($sales->mr_buyer_b_id == 51)
        {
            $sales_order_info = DB::table("cm_sales_contract_order AS co")
            ->select(["co.*"])
            ->orderBy("order_exfactory_date", "ASC")
            ->where("cm_sales_contract_id", $id)
            ->where("cm_sales_contract_amend_id", $last_amend_id)
            ->where("order_type",'!=', 2)
            ->get();

            $amend_info = DB::table("cm_sales_contract_amend")
            ->where("id", $last_amend_id)
            ->first();

            $colorList = material_color_by_id();
           // $item['clr_id'] != null ? $colorList[$item['clr_id']]:''
            $po_list = array_column($sales_order_info->toArray(), "po_info");
            $po_info = [];
            foreach ($po_list as $key => $po) {
                $p = (array) json_decode($po);
                if(!isset(array_values($p)[0])){
                    toastr()->error('PO Not Found for Some Order!');
                    return back();
                }
                if (count($po_info) > 0) {
                    $po_info = array_merge($po_info, array_values($p)[0]);
                } else {
                    $po_info = array_values($p)[0];
                }
            }

            $sales_order_info = collect($sales_order_info)->map(function ($q) {
                $p = (array) json_decode($q->po_info);
                $r = array_values($p);
                $s = $r[0];
                $q->po_ids = collect($s)
                    ->pluck("po_id")
                    ->toArray();
                return $q;
            });

            $sales_order = collect($po_info)
                ->map(function ($q) use ($sales_order_info) {
                    $p = (object) [];
                    foreach ($sales_order_info as $ord) {
                        if (in_array($q->po_id, $ord->po_ids)) {
                            $p = collect($q)->merge($ord);

                            return $p;
                        }
                    }
                })
                ->filter()
                ->all();

            // dd($sales_order[0],$sales_order1[0]);

            $order_delivery_date = collect($sales_order)
                ->pluck("order_exfactory_date")
                ->values();


            $latest_date_of_shipment = date(
                "Y-m-d",
                strTotime($order_delivery_date->last())
            );
            $expiry_date_of_shipment = date(
                "Y-m-d",
                strtotime("+30 days", strTotime($latest_date_of_shipment))
            );

            $sales_order = collect($sales_order)
                ->groupBy("po_no", true)
                ->map(function ($q) use ($colorList) {
                    $p = (object) [];
                    $p = $q->first();
                    $p["color_name"] = $p['clr_id'] != null ? $colorList[$p['clr_id']]->clr_name:'';
                    $p["total_po_qty"] = $q->sum("po_qty");
                    $p["contract_value"] =
                        $p["total_po_qty"] * $p["contract_fob"];
                    return $p;
                })
                ->sortBy("id");
                $sales->amndment_no = $amend_info->amend_no;
                $sales->amndment_date = $amend_info->elc_amend_date;

            $sales->total_qty = collect($sales_order)->sum("total_po_qty");
            $sales->total_value = collect($sales_order)->sum("contract_value");

        }
        elseif ($sales->mr_buyer_b_id == 44)
        {
            $sales_order_info = DB::table("cm_sales_contract_order as co")
            ->select(["co.*"])
            ->orderBy("order_exfactory_date", "ASC")
            ->where("cm_sales_contract_id", $id)
            ->where("cm_sales_contract_amend_id",$last_amend_id)
            ->where("order_type",'!=', 2)
            ->get();

            $amend_info = DB::table("cm_sales_contract_amend")
            ->where("id",$last_amend_id)
            ->first();

            $colorList = material_color_by_id();
            $po_list = array_column($sales_order_info->toArray(), "po_info");
            $po_info = [];

            $pData = [];
            // foreach ($po_list as $key => $po)
            //  {
            //     $p = (array) json_decode($po);
            //     foreach($p as $pm)
            //     {
            //      if(count($pData) > 0)
            //      {
            //      $pData = array_merge($pData, array_values($pm));
            //      }
            //      else
            //      {
            //      $pData = array_values($pm);
            //      }
            //     }
            //     if(!isset(array_values($p)[0]))
            //     {
            //         toastr()->error('PO Not Found for Some Order!');
            //         return back();
            //     }
            // }

            foreach ($po_list as $key => $po)
             {
                $p = (array) json_decode($po);

                 foreach($p as $pm)
                {
                $poData[] =  $pm;
                }

                if(!isset(array_values($p)[0])){
                    toastr()->error('PO Not Found for Some Order!');
                    return back();
                }

             }

            // $sales_order_info = collect($sales_order_info)->map(function ($q)
            // {
            //     $p = (array) json_decode($q->po_info);
            //     $r = array_values($p);
            //     if(!empty($r)) {
            //         $s = $r[0];
            //         $q->po_ids = collect($s)
            //             ->pluck("po_id")
            //             ->toArray();
            //         return $q;
            //     }

            // });

            $sales_order_info = collect($sales_order_info)->map(function ($q)
            {

                $p = (array) json_decode($q->po_info);
                $r = array_values($p);
                if(!empty($r))
                 {
                 $s = $r;
                 $q->po_ids = collect($s)->pluck("po_id")->toArray();
                 return $q;
                 }

            });

            // $sales_order = collect($pData)
            //     ->map(function ($q) use ($sales_order_info) {
            //         $p = (object) [];
            //         foreach ($sales_order_info as $ord) {
            //             if (in_array($q->po_id, $ord->po_ids)) {
            //                 $p = collect($q)->merge($ord);
            //                 return $p;
            //             }
            //         }
            //     })
            //     ->filter()
            //     ->all();
            $sales_order = collect($poData)
                ->map(function ($q) use ($sales_order_info) {
                    $p = (object) [];

                    foreach ($sales_order_info as $ord)
                     {
                        if (in_array($q->po_id, $ord->po_ids))
                        {
                            $p = collect($q)->merge($ord);
                            return $p;
                        }
                     }
                })
                ->filter()
                ->all();

            $order_delivery_date = collect($sales_order)
                ->pluck("po_ex_fty")
                ->values()
                ->toArray();

            $latest_date_of_shipment = date("d-M-y",strTotime(max($order_delivery_date)));
            $expiry_date_of_shipment = date("d-M-y",strtotime("+30 days", strTotime($latest_date_of_shipment)));

            $sales_order = collect($sales_order)->map(function($q){
                $q['group'] = $q['mr_order_entry_order_id'].'-'.$q['po_no'];
                return $q;
            });
            $sales_order = collect($sales_order)
            ->groupBy('group', true)
            ->map(function ($q) use ($colorList,$type) {
                $p = (object) [];
                $p = $q->first();
                $p["color_name"] = $p['clr_id'] != null ? $colorList[$p['clr_id']]->clr_name:'';
                $p["total_po_qty"] = $q->sum("po_qty");
                // $p["contract_value"] =
                //     $p["total_po_qty"] * $p["contract_fob"];
                if($type == 'comm_sales_contract')
                {
                $p["contract_fob"] = isset($q->first()['po_fob']) ? ($q->first()['po_fob'])-((6/100)*($q->first()['po_fob'])) : ($p["contract_fob"])-((6/100)*($p["contract_fob"]));
                }
                else
                {
                $p["contract_fob"] = isset($q->first()['po_fob']) ? $q->first()['po_fob'] : $p["contract_fob"];
                }

                $p["contract_value"] = $p["total_po_qty"] * $p["contract_fob"];
                return $p;
            })
            ->sortBy("id");
            $sales->amndment_no = $amend_info->amend_no;
            $sales->amndment_date = $amend_info->elc_amend_date;



            $sales->total_qty = collect($sales_order)->sum("total_po_qty");
            $sales->total_value = collect($sales_order)->sum("contract_value");


        }
        elseif ($sales->mr_buyer_b_id == 134)
        {
            $sales_order_info = DB::table("cm_sales_contract_order as co")
            ->select(["co.*"])
            ->orderBy("order_exfactory_date", "ASC")
            ->where("cm_sales_contract_id", $id)
            ->where("cm_sales_contract_amend_id",$last_amend_id)
            ->where("order_type",'!=', 2)
            ->get();

            $amend_info = DB::table("cm_sales_contract_amend")
            ->where("id",$last_amend_id)
            ->first();

            $colorList = material_color_by_id();
            $po_list = array_column($sales_order_info->toArray(), "po_info");

            // dd(po_list);

            $po_info = [];
            $poData = [];

            foreach ($po_list as $key => $po)
             {
                $p = (array) json_decode($po);

                 foreach($p as $pm)
                {
                $poData[] =  $pm;
                }

                if(!isset(array_values($p)[0])){
                    toastr()->error('PO Not Found for Some Order!');
                    return back();
                }

             }

            $sales_order_info = collect($sales_order_info)->map(function ($q)
            {
                $item_description_info = DB::table("mr_order_bom_costing_booking")
                ->select('item_description')
                ->where("mr_style_stl_id", $q->stl_id)
                ->where("item_description","<>", "TBA")
                ->where("mr_material_category_mcat_id",1)
                ->pluck('item_description')
                ->unique()
                ->filter()
                ->all();

                $q->stl_description = !empty($item_description_info)?implode(',', $item_description_info):'';
                $p = (array) json_decode($q->po_info);
                $r = array_values($p);
                if(!empty($r))
                 {
                 $s = $r;
                 $q->po_ids = collect($s)->pluck("po_id")->toArray();
                 return $q;
                 }

            });

            $sales_order = collect($poData)
                ->map(function ($q) use ($sales_order_info) {
                    $p = (object) [];

                    foreach ($sales_order_info as $ord)
                     {
                        if (in_array($q->po_id, $ord->po_ids))
                        {
                            $p = collect($q)->merge($ord);
                            return $p;
                        }
                     }
                })
                ->filter()
                ->all();


            $order_delivery_date = collect($sales_order)
                ->pluck("po_ex_fty")
                ->values()->toArray();

            $latest_date_of_shipment = $order_delivery_date ?date("d-M-y",strTotime(min($order_delivery_date))):'';
            $expiry_date_of_shipment = $order_delivery_date ?date("d-M-y",strTotime(max($order_delivery_date))):'';

            $sales_order = collect($sales_order)->map(function($q)
            {
                $q['group'] = $q['mr_order_entry_order_id'].'-'.$q['po_no'];
                return $q;
            });

            $sales_order = collect($sales_order)
            ->groupBy('group', true)
            ->map(function ($q) use ($colorList,$type) {
                $p = (object) [];
                $p = $q->first();
                $p["color_name"] = $p['clr_id'] != null ? $colorList[$p['clr_id']]->clr_name:'';
                $p["total_po_qty"] = $q->sum("po_qty");
                $p["contract_fob"] = isset($q->first()['po_fob']) ? $q->first()['po_fob'] : $p["contract_fob"];
                $p["contract_value"] = $p["total_po_qty"] * $p["contract_fob"];
                return $p;
            })
            ->sortBy("id");

            $sales->amndment_no = $amend_info->amend_no;
            $sales->amndment_date = $amend_info->elc_amend_date;

            $sales->total_qty = collect($sales_order)->sum("total_po_qty");
            $sales->total_value = collect($sales_order)->sum("contract_value");

        }
        elseif ($sales->mr_buyer_b_id == 49) {
            // $sales_order = DB::table("cm_sales_contract_order AS co")
            //     ->select([
            //         "co.*",
            //         "m.po_no as order_code",
            //         "m.country_address as country_address",
            //         "m.mr_order_entry_order_id as order_id",
            //         "m.po_ex_fty as order_delivery_date",
            //         "b.agent_fob",
            //         "s.stl_no",
            //         "s.stl_garment_description as stl_description",
            //     ])
            //     ->leftJoin(
            //         "mr_purchase_order AS m",
            //         "m.mr_order_entry_order_id",
            //         "=",
            //         "co.mr_order_entry_order_id"
            //     )
            //     ->leftJoin(
            //         "mr_order_entry AS o",
            //         "o.order_id",
            //         "=",
            //         "co.mr_order_entry_order_id"
            //     )
            //     ->leftJoin(
            //         "mr_order_bom_other_costing AS b",
            //         "b.mr_order_entry_order_id",
            //         "=",
            //         "o.order_id"
            //     )
            //     ->leftJoin(
            //         "mr_style AS s",
            //         "o.mr_style_stl_id",
            //         "=",
            //         "s.stl_id"
            //     )
            //     ->orderBy("co.cm_sales_contract_amend_id", "ASC")
            //     ->where("cm_sales_contract_id", $id)
            //     ->where("cm_sales_contract_amend_id", $last_amend_id)
            //     ->where("co.order_type","<>",'2')
            //     ->groupBy("m.po_no")
            //     ->get();

                $sales_order = DB::table("cm_sales_contract_order AS co")
                ->select([
                    "co.*",
                    "o.order_delivery_date",
                    "p.prd_type_name"
                ])
                 ->leftJoin(
                    "mr_order_entry as o",
                    "o.order_id",
                    "=",
                    "co.mr_order_entry_order_id"
                )
                 ->leftJoin(
                    "mr_style AS s",
                    "o.mr_style_stl_id",
                    "=",
                    "s.stl_id"
                          )
                ->leftJoin(
                    "mr_product_type as p",
                    "s.prd_type_id",
                    "=",
                    "p.prd_type_id"
                )

                ->orderBy("co.cm_sales_contract_amend_id", "ASC")
                ->where("cm_sales_contract_id", $id)
                ->where("cm_sales_contract_amend_id", $last_amend_id)
                ->where("co.order_type","<>",'2')
                ->get();



               $amend_info = DB::table("cm_sales_contract_amend")
               ->where("id",$last_amend_id)
               ->first();

                $po_list = array_column($sales_order->toArray(), "po_info");
               // $po_info = [];
                $poData = [];

                foreach ($sales_order as $key => $order)
                {
                 $po_info = (array) json_decode($order->po_info);



                    if(!empty($po_info)){
                        foreach($po_info as $po){

                           if(gettype($po)!='object')
                           {
                            foreach(array_values($po) as $po_merge)
                            {
                                $poData[] = collect($po_merge)->merge($order);
                            }

                           }
                           else
                           {
                            $poData[] = collect($po)->merge($order);
                           }
                        }
                    }
                    else
                    {
                    $custom_po_info = array(
                        'po_id' => null,
                        'po_no' => 4500000001,
                        'po_qty' => $order->order_qty,
                        'po_delivery_country' =>null,
                        'remarks' => $order->stl_no.'-00000000000',
                        'port_id' => null,
                        'clr_id' => null,
                        'mr_order_entry_order_id' => null,
                        'order_exfactory_date' => $order->order_delivery_date,
                        'entry_status' => null
                    );

                    $poData[] = collect($custom_po_info)->merge($order);

                    }
                };

            $sales_order = collect($poData)
            ->groupBy(function($item, $key){
                return $item['mr_order_entry_order_id'];
            })
            ->map(function ($q) {
                $p = (object) [];
                $p = $q->first();
                $p["total_po_qty"] = $q->sum("po_qty");

                $p["contract_value"] =
                    $p["total_po_qty"] * $p["contract_fob"];
                return $p;
            })
            ->sortBy("id");


           $sales->amndment_no = $amend_info->amend_no;
           $sales->amndment_date = $amend_info->elc_amend_date;

           $sales->total_qty = collect($sales_order)->sum("total_po_qty");
           $sales->total_value = collect($sales_order)->sum("contract_value");

        }
         elseif ($sales->mr_buyer_b_id == 68) {
            $sales_order = DB::table("cm_sales_contract_order AS co")
                ->select(["co.*"])
                ->orderBy("order_exfactory_date", "ASC")
                ->where("cm_sales_contract_id", $id)
                ->where("cm_sales_contract_amend_id", $last_amend_id)
                ->where("order_type",'!=', 2)
                ->get();
        } else {
            $sales_order = DB::table("cm_sales_contract_order AS co")
                ->select(["co.*"])

                ->orderBy("order_exfactory_date", "ASC")
                ->where("cm_sales_contract_id", $id)
                ->where("cm_sales_contract_amend_id", $last_amend_id)
                ->where("order_type",'!=', 2)
                ->get();
        }

        if ($sales->mr_buyer_b_id == 47) {
            $sales->shipment_date = date(
                "d/M/Y",
                strtotime($latest_date_of_shipment)
            );
            $sales->last_order_delivery_date = date(
                "d/M/Y",
                strtotime($expiry_date_of_shipment)
            );
        }
        elseif ($sales->mr_buyer_b_id == 51) {
            $sales->shipment_date = date(
                "d/M/Y",
                strtotime($latest_date_of_shipment)
            );
            $sales->last_order_delivery_date = $expiry_date_of_shipment;

        }
        elseif ($sales->mr_buyer_b_id == 49) {

            $sales->last_order_delivery_date =
                collect($sales_order)->count() > 0
                    ? date(
                        "d-m-Y",
                        strtotime(
                            "+21 days",
                            strtotime(
                                collect($sales_order)
                                    ->sortByDesc("order_exfactory_date")
                                    ->first()['order_exfactory_date']
                            )
                        )
                    )
                    : "";
            $sales->shipment_date =
                collect($sales_order)->count() > 0
                    ? date(
                        "d-m-Y",
                        strtotime(
                            collect($sales_order)
                                ->sortByDesc("order_exfactory_date")
                                ->last()['order_exfactory_date']
                        )
                    )
                    : "";
        }
        elseif ( $sales->mr_buyer_b_id == 44 ) {
            $sales->last_order_delivery_date = $expiry_date_of_shipment;
            $sales->shipment_date = $latest_date_of_shipment;
        }
        elseif ( $sales->mr_buyer_b_id == 134 ) {
            $sales->last_order_delivery_date = $expiry_date_of_shipment;
            $sales->shipment_date = $latest_date_of_shipment;
        }
        else {
            $sales->last_order_delivery_date =
                collect($sales_order)->count() > 0
                    ? date(
                        "d-m-Y",
                        strtotime(
                            "+21 days",
                            strtotime(
                                collect($sales_order)
                                    ->sortByDesc("order_exfactory_date")
                                    ->first()->order_exfactory_date
                            )
                        )
                    )
                    : "";
            $sales->shipment_date =
                collect($sales_order)->count() > 0
                    ? date(
                        "d-m-Y",
                        strtotime(
                            collect($sales_order)
                                ->sortByDesc("order_exfactory_date")
                                ->last()->order_exfactory_date
                        )
                    )
                    : "";
        }

        if ($sales->mr_buyer->b_id == 49 && count($amend) > 1) {
            foreach ($amend as $key => $element) {
                if ($element["amend_no"] == 0) {
                    unset($amend[$key]);
                } else {
                    $sales->amend_info = $amend;
                    $sales->amend_row_span = count($amend);
                }
            }
        }
         else {
            $sales->last_amend_no =
                collect($sales_order)->count() > 0
                    ? collect($amend)->last()->amend_no
                    : "";
            $sales->elc_amend_date =
                collect($amend)->count() > 0
                    ? collect($amend)->last()->elc_amend_date
                    : "";
        }

        $amendment_condition_levis = "";
        if ($sales->mr_buyer_b_id == 68) {
            $total_qty = $sales->total_qty;
            $total_value = $sales->total_value;
            // dd($amend->toArray());
            $lastPopAmend = $amend->toArray();
            array_pop($lastPopAmend);

            $secondLastAmend_contract_qty =
                collect($lastPopAmend)->last()["contract_qty"] ?? 0;
            $secondLastAmend_contract_value =
                collect($lastPopAmend)->last()["contract_value"] ?? 0;
            // dd($secondLastAmend_contract_qty,$secondLastAmend_contract_value,collect($lastPopAmend)->last());
            $qty_difference = $total_qty - $secondLastAmend_contract_qty;
            $value_difference = $total_value - $secondLastAmend_contract_value;
            if ($sales->last_amend_no != 0) {
                if ($qty_difference >= 0 && $value_difference >= 0) {
                    $amendment_condition_levis =
                        "Amend on " .
                        date("F j, Y", strtotime($sales->elc_amend_date)) .
                        " due to increased qty & value.";
                } elseif ($qty_difference < 0 && $value_difference < 0) {
                    $amendment_condition_levis =
                        "Amend on " .
                        date("F j, Y", strtotime($sales->elc_amend_date)) .
                        " due to reduced qty & value.";
                }
            }

            // dd($total_qty,$total_value,$lastPopAmend,$lastAmend_contract_qty,$lastAmend_contract_value);
        }
        $replace_key = [
            "{LC_CONTRACT_NO}",
            "{CURRENCY_NAME}",
            "{CURRENCY_CODE}",
            "{CONTRACT_VALUE}",
            "{CONTRACT_DATE}",
            "{EXPIRY_DATE}",
            "{SHIPMENT_DATE}",
            "{UNIT_NAME}",
            "{AMEND_CONDITION_LEVIS}"
        ];
        $replace_key_value = [
            $sales->lc_contract_no,
            "USD",
            '$',
            number_format($sales->total_value, 2, ".", ","),
            date("F j, Y", strtotime($sales->contract_issue_date)),
            $sales->last_order_delivery_date,
            $sales->shipment_date,
            $sales->mr_unit->hr_unit_name,
            $amendment_condition_levis,
        ];

        $sales->buyer_terms_conditions_one = $sales->mr_buyer
            ->terms_conditions_one
            ? str_replace(
                $replace_key,
                $replace_key_value,
                $sales->mr_buyer->terms_conditions_one
            )
            : "";
        $sales->buyer_terms_conditions_two = $sales->mr_buyer
            ->terms_conditions_two
            ? str_replace(
                $replace_key,
                $replace_key_value,
                $sales->mr_buyer->terms_conditions_two
            )
            : "";
        $sales->buyer_terms_conditions_three = $sales->mr_buyer
            ->terms_conditions_three
            ? str_replace(
                $replace_key,
                $replace_key_value,
                $sales->mr_buyer->terms_conditions_three
            )
            : "";

        if ($sales->mr_buyer->b_id == 47) {
            $pdf = PDF::loadView("merch.salescontract.report-pdf-hm",compact("sales", "sales_order"));
            return $pdf->stream("sales-contract-" . $sales->lc_contract_no . ".pdf");
        }
        elseif ($sales->mr_buyer->b_id == 134)
        {
            // dd($sales);
            $pdf = PDF::loadView("merch.salescontract.report-pdf-idkids",compact("sales", "sales_order"));
            $pdf->output();
            $dom_pdf = $pdf->getDomPDF();
            $canvas = $dom_pdf->get_canvas();
            $canvas->page_text(520,800,"Page {PAGE_NUM} of {PAGE_COUNT}",null,10,[0, 0, 0]);
            return $pdf->stream( "sales-contract-" . $sales->lc_contract_no . ".pdf");
        }

        elseif ($sales->mr_buyer->b_id == 68) {
            $pdf = PDF::loadView("merch.salescontract.report-pdf-levis",compact("sales", "sales_order"));
            $pdf->output();
            $dom_pdf = $pdf->getDomPDF();
            $canvas = $dom_pdf->get_canvas();
            $canvas->page_text( 520, 800, "Page {PAGE_NUM} of {PAGE_COUNT}",null,10,[0, 0, 0]);
            return $pdf->stream("sales-contract-" . $sales->lc_contract_no . ".pdf");

        }
        elseif ($sales->mr_buyer->b_id == 49)
         {
            // dd($sales,$sales_order);
            $pdf = PDF::loadView( "merch.salescontract.report-pdf-gstar",compact("sales", "sales_order") );
            return $pdf->stream("sales-contract-" . $sales->lc_contract_no . ".pdf");
        }

        elseif ($sales->mr_buyer->b_id == 44 && $type == 'comm_sales_contract')
        {
            $pdf = PDF::loadView("merch.salescontract.report-pdf-jcp-comm",compact("sales", "sales_order"));
            return $pdf->stream("sales-contract-" . $sales->lc_contract_no . ".pdf");
        }
        elseif ($sales->mr_buyer->b_id == 44)
         {
            $pdf = PDF::loadView("merch.salescontract.report-pdf-jcp",compact("sales", "sales_order"));
            return $pdf->stream("sales-contract-" . $sales->lc_contract_no . ".pdf");
        }
         elseif ($sales->mr_buyer->b_id == 51)
         {
            $pdf = PDF::loadView("merch.salescontract.report-pdf-ovs",compact("sales", "sales_order"));
            return $pdf->stream("sales-contract-" . $sales->lc_contract_no . ".pdf" );
        }
        else
         {
            $pdf = PDF::loadView("merch.salescontract.report-pdf",compact("sales", "sales_order") );
            return $pdf->stream( "sales-contract-" . $sales->lc_contract_no . ".pdf" );
        }
    }


    public function amendPdf(int $id)
    {
        $sales = SalesContract::with(
            "mr_buyer",
            "mr_unit",
            "approver",
            "buyer_contact"
        )
            ->where("id", $id)
            ->first();

        $amend = SalesContractAmend::where("cm_sales_contract_id", $id)
            ->orderBy("id", "asc")
            ->get()
            ->keyBy("id");

        $last_amend_id = collect($amend)->last()->id;
        $sales->last_amend_no = collect($amend)->last()->amend_no ?? "";
        $sales->last_amend_date = collect($amend)->last()->elc_amend_date ?? "";

        $sales->total_qty = collect($amend)->last()["contract_qty"] ?? 0;
        $sales->total_value = collect($amend)->last()["contract_value"] ?? 0;

        $lastPopAmend = $amend->toArray();
        array_pop($lastPopAmend);
        $second_lastAmend_id = collect($lastPopAmend)->last()["id"];
        $secondLastAmend_contract_qty =
            collect($lastPopAmend)->last()["contract_qty"] ?? 0;
        $secondLastAmend_contract_value =
            collect($lastPopAmend)->last()["contract_value"] ?? 0;

        // $lastAmend['contract_qty'] = collect($lastPopAmend)->sum('contract_qty') ?? 0;
        // $lastAmend['contract_value'] = collect($lastPopAmend)->sum('contract_value') ?? 0;
        // $sales->total_qty = collect($amend)->sum('contract_qty');
        // $sales->total_value = collect($amend)->sum('contract_value');
        // $sales->last_amend_no = collect($amend)->last()->amend_no ?? '';
        // $sales->last_amend_date = collect($amend)->last()->elc_amend_date ?? '';

        $sales->buyer_address = $sales
            ? ($sales->mr_buyer_b_id
                ? DB::table("buyer_addresses as a")
                    ->select("a.*", "c.cnt_name as country_name")
                    ->join("mr_country as c", "a.country_id", "=", "c.cnt_id")
                    ->where("mr_buyer_id", $sales->mr_buyer_b_id)
                    ->first()
                : "")
            : "";
        $sales->buyer_bank = $sales
            ? ($sales->mr_buyer_b_id
                ? DB::table("buyer_bank_accounts as bb")
                    ->select(
                        "bb.*",
                        "b.bank_name",
                        "br.branch_name",
                        "br.address"
                    )
                    ->join("bank as b", "bb.bank_id", "=", "b.id")
                    ->join(
                        "bank_branch as br",
                        "bb.bank_branch_id",
                        "=",
                        "br.id"
                    )
                    ->where("bb.mr_buyer_id", $sales->mr_buyer_b_id)
                    ->first()
                : "")
            : "";

        if ($sales->mr_buyer_b_id == 47) {

            $sales_order_info = DB::table("cm_sales_contract_order AS co")
                ->select(["co.*"])

                ->orderBy("order_exfactory_date", "ASC")
                ->where("cm_sales_contract_id", $id)
                ->where("cm_sales_contract_amend_id", $last_amend_id)
                ->where("order_type","!=",'2')
                ->get();

            $po_list = array_column($sales_order_info->toArray(), "po_info");
            $po_info = [];
            foreach($po_list as $key => $po){
                $p = (array)json_decode($po);
                if(!isset(array_values($p)[0])){
                    toastr()->error('PO Not Found for Some Order!');

                    return back();
                }
                if(count($po_info) > 0){
                    $po_info = array_merge($po_info, array_values($p)[0]);
                } else {
                    $po_info = array_values($p)[0];
                }
            }

            $sales_order_info = collect($sales_order_info)->map(function ($q) {
                $p = (array) json_decode($q->po_info);
                $r = array_values($p);
                $s = $r[0];
                $q->po_ids = collect($s)
                    ->pluck("po_id")
                    ->toArray();
                return $q;
            });


            $sales_order = collect($po_info)
                ->map(function ($q) use ($sales_order_info) {
                    $p = (object) [];
                    foreach ($sales_order_info as $ord) {
                        if (in_array($q->po_id, $ord->po_ids)) {
                            $p = collect($q)->merge($ord);
                            return $p;
                        }
                    }
                }
            )->filter()->all();
            // dd($sales_order);

            $description_with_po = collect($sales_order)
                ->groupBy("stl_garment_description")
                ->map(function ($q) {
                    return implode(
                        ", ",
                        collect($q)
                            ->map(function ($p) {
                                $exploded_array = explode("-", $p["po_no"]);
                                // return explode('-',$p->order_code)[0];
                                return reset($exploded_array);
                            })
                            ->unique()
                            ->all()
                    );
                })
                ->all();

            // dd($description_with_po);

            $order_delivery_date = collect($sales_order)
                ->pluck("order_exfactory_date")
                ->values();

            $latest_date_of_shipment = date(
                "Y-m-d",
                strTotime($order_delivery_date->last())
            );
            $expiry_date_of_shipment = date(
                "Y-m-d",
                strtotime("+30 days", strTotime($latest_date_of_shipment))
            );

            $sales_order = collect($sales_order)
                ->groupBy("po_no", true)
                ->map(function ($q) {
                    $p = (object) [];
                    $p = $q->first();
                    $p["total_po_qty"] = $q->sum("po_qty");
                    $p["contract_value"] =
                        $p["total_po_qty"] * $p["contract_fob"];
                    return $p;
                })
                ->sortBy("id");

            //  $sales->total_qty = collect($sales_order)->sum('total_po_qty') ?? 0;
            //  $sales->total_value = collect($sales_order)->sum('contract_value') ?? 0;

            $second_last_sales_order_info = DB::table(
                "cm_sales_contract_order AS co"
            )
                ->select(["co.*"])

                ->orderBy("order_exfactory_date", "ASC")
                ->where("cm_sales_contract_id", $id)
                ->where("cm_sales_contract_amend_id", $second_lastAmend_id)
                ->where("order_type","!=",'2')
                ->get();

            $second_last_po_list = array_column($second_last_sales_order_info->toArray(),"po_info");
            $second_last_po_info = [];
            foreach ($second_last_po_list as $key => $po) {
                $p = (array) json_decode($po);
                if (count($second_last_po_info) > 0) {
                    $second_last_po_info = array_merge(
                        $second_last_po_info,
                        array_values($p)[0]
                    );
                } else {
                    $second_last_po_info = array_values($p)[0];
                }
            }

            $second_last_sales_order_info = collect(
                $second_last_sales_order_info
            )->map(function ($q) {
                $p = (array) json_decode($q->po_info);
                $r = array_values($p);
                $s = $r[0];
                $q->po_ids = collect($s)
                    ->pluck("po_id")
                    ->toArray();
                return $q;
            });

            $second_last_sales_order = collect($second_last_po_info)
                ->map(function ($q) use ($second_last_sales_order_info) {
                    $p = (object) [];
                    foreach ($second_last_sales_order_info as $ord) {
                        if (in_array($q->po_id, $ord->po_ids)) {
                            $p = collect($q)->merge($ord);
                            return $p;
                        }
                    }
                })
                ->filter()
                ->all();

            $second_last_sales_order = collect($second_last_sales_order)
                ->groupBy("po_no", true)
                ->map(function ($q) {
                    $p = (object) [];
                    $p = $q->first();
                    $p["total_po_qty"] = $q->sum("po_qty");
                    $p["contract_value"] =
                        $p["total_po_qty"] * $p["contract_fob"];
                    return $p;
                })
                ->sortBy("id");
        }

        if ($sales->mr_buyer_b_id == 47) {
            $sales->shipment_date = $latest_date_of_shipment;
            $sales->last_order_delivery_date = $expiry_date_of_shipment;
        }

        $replace_key = [
            "{LC_CONTRACT_NO}",
            "{CURRENCY_NAME}",
            "{CURRENCY_CODE}",
            "{CONTRACT_VALUE}",
            "{CONTRACT_DATE}",
            "{EXPIRY_DATE}",
            "{SHIPMENT_DATE}",
            "{UNIT_NAME}"
        ];
        $replace_key_value = [
            $sales->lc_contract_no,
            "USD",
            '$',
            number_format($sales->total_value, 2, ".", ","),
            date("F j, Y", strtotime($sales->contract_issue_date)),
            $sales->last_order_delivery_date,
            $sales->shipment_date,
            $sales->mr_unit->hr_unit_name,
        ];
        $orderDept = array_keys($sales_order->toArray());
        $secondLastOrderDept = array_keys($second_last_sales_order->toArray());

        $orders = [];
        $depts = [];
        foreach ($orderDept as $value) {
            // foreach()
            $order_dep = explode("-", $value);
            if (count($order_dep) > 0) {
                $depts[] = $order_dep[1];
            }
            $orders[] = $order_dep[0];
        }
        $secondLastOrders = [];
        foreach ($secondLastOrderDept as $value) {
            // foreach()
            $second_last_order_dep = explode("-", $value);

            $secondLastOrders[] = $second_last_order_dep[0];
        }

        $removed_po = array_diff($secondLastOrders, $orders);

        $details["order_no"] = implode(", ", array_unique($orders));
        $details["depts_no"] = implode(", ", array_unique($depts));
        $details["description"] = $description_with_po;
        //dd($sales_order);
        // $details["unit_price"] = array_unique(
        //     array_column($sales_order->toArray(), "agent_fob")
        // );
         $details["unit_price"] = array_unique(
            array_column($sales_order->toArray(), "contract_fob")
        );
        $details["value"] = array_unique(
            array_column($sales_order->toArray(), "contract_value")
        );

        // dd($sales, $sales_order, $details);

        if ($sales->mr_buyer->b_id == 47) {
            $pdf = PDF::loadView(
                "merch.salescontract.report-pdf-hm-amend",
                compact(
                    "sales",
                    "sales_order",
                    "details",
                    "description_with_po",
                    "secondLastAmend_contract_qty",
                    "secondLastAmend_contract_value",
                    "removed_po"
                )
            );
            return $pdf->stream(
                "sales-contract-amendment" . $sales->lc_contract_no . ".pdf"
            );
        }
    }



    public function amendment_report_pdf_download($sales_id, $amendment_id)
    {
        $sales = SalesContract::with(
            "mr_buyer",
            "mr_unit",
            "approver",
            "buyer_contact"
        )
            ->where("id", $sales_id)
            ->first();
        $amend = SalesContractAmend::find($amendment_id);
        $sales->total_qty = $amend->contract_qty;
        $sales->total_value = $amend->contract_value;

        $sales->buyer_address = $sales
            ? ($sales->mr_buyer_b_id
                ? DB::table("buyer_addresses as a")
                    ->select("a.*", "c.cnt_name as country_name")
                    ->join("mr_country as c", "a.country_id", "=", "c.cnt_id")
                    ->where("mr_buyer_id", $sales->mr_buyer_b_id)
                    ->first()
                : "")
            : "";
        $sales->buyer_bank = $sales
            ? ($sales->mr_buyer_b_id
                ? DB::table("buyer_bank_accounts as bb")
                    ->select(
                        "bb.*",
                        "b.bank_name",
                        "br.branch_name",
                        "br.address"
                    )
                    ->join("bank as b", "bb.bank_id", "=", "b.id")
                    ->join(
                        "bank_branch as br",
                        "bb.bank_branch_id",
                        "=",
                        "br.id"
                    )
                    ->where("bb.mr_buyer_id", $sales->mr_buyer_b_id)
                    ->first()
                : "")
            : "";

        $sales_order = DB::table("cm_sales_contract_order AS co")
            ->select([
                "co.*",
                "m.order_code",
                "m.order_id",
                "m.order_qty",
                "m.order_delivery_date",
                "b.agent_fob",
                "s.stl_no",
                "s.stl_description",
            ])
            ->leftJoin(
                "mr_order_entry AS m",
                "m.order_id",
                "=",
                "co.mr_order_entry_order_id"
            )
            ->leftJoin(
                "mr_order_bom_other_costing AS b",
                "b.mr_order_entry_order_id",
                "=",
                "m.order_id"
            )
            ->leftJoin("mr_style AS s", "m.mr_style_stl_id", "=", "s.stl_id")
            ->orderBy("co.cm_sales_contract_amend_id", "ASC")
            ->where([
                ["cm_sales_contract_id", $sales_id],
                ["cm_sales_contract_amend_id", $amendment_id],
            ])
            ->get();

        if ($sales->mr_buyer_b_id == 47) {
            $sales->last_order_delivery_date =
                collect($sales_order)->count() > 0
                    ? date(
                        "d-m-Y",
                        strtotime(
                            collect($sales_order)
                                ->sortByDesc("order_delivery_date")
                                ->first()->order_delivery_date
                        )
                    )
                    : "";
        } else {
            $sales->last_order_delivery_date =
                collect($sales_order)->count() > 0
                    ? date(
                        "d-m-Y",
                        strtotime(
                            "+21 days",
                            strtotime(
                                collect($sales_order)
                                    ->sortByDesc("order_delivery_date")
                                    ->first()->order_delivery_date
                            )
                        )
                    )
                    : "";
        }
        $sales->shipment_date =
            collect($sales_order)->count() > 0
                ? date(
                    "d-m-Y",
                    strtotime(
                        collect($sales_order)
                            ->sortByDesc("order_delivery_date")
                            ->last()->order_delivery_date
                    )
                )
                : "";
        $sales->last_amend_no =
            collect($sales_order)->count() > 0 ? $amend->amend_no : "";

        $replace_key = [
            "{LC_CONTRACT_NO}",
            "{CURRENCY_NAME}",
            "{CURRENCY_CODE}",
            "{CONTRACT_VALUE}",
            "{CONTRACT_DATE}",
            "{EXPIRY_DATE}",
            "{SHIPMENT_DATE}",
            "{UNIT_NAME}",
        ];
        $replace_key_value = [
            $sales->lc_contract_no,
            "USD",
            '$',
            number_format($sales->total_value, 2, ".", ","),
            date("F j, Y", strtotime($sales->contract_issue_date)),
            $sales->last_order_delivery_date,
            $sales->shipment_date,
            $sales->mr_unit->hr_unit_name,
        ];

        $sales->buyer_terms_conditions_one = $sales->mr_buyer
            ->terms_conditions_one
            ? str_replace(
                $replace_key,
                $replace_key_value,
                $sales->mr_buyer->terms_conditions_one
            )
            : "";
        $sales->buyer_terms_conditions_two = $sales->mr_buyer
            ->terms_conditions_two
            ? str_replace(
                $replace_key,
                $replace_key_value,
                $sales->mr_buyer->terms_conditions_two
            )
            : "";
        $sales->buyer_terms_conditions_three = $sales->mr_buyer
            ->terms_conditions_three
            ? str_replace(
                $replace_key,
                $replace_key_value,
                $sales->mr_buyer->terms_conditions_three
            )
            : "";
        $pdf = PDF::loadView(
            "merch.salescontract.report-pdf",
            compact("sales", "sales_order")
        );
        if ($sales->mr_buyer->b_id == 47) {
            $pdf = PDF::loadView(
                "merch.salescontract.report-pdf-hm",
                compact("sales", "sales_order")
            );
            return $pdf->stream(
                "sales-contract-" . $sales->lc_contract_no . "-amendment.pdf"
            );
        } elseif ($sales->mr_buyer->b_id == 68) {
            $pdf = PDF::loadView(
                "merch.salescontract.report-pdf-levis",
                compact("sales", "sales_order")
            );
            return $pdf->stream(
                "sales-contract-" . $sales->lc_contract_no . "-amendment.pdf"
            );
        } else {
            $pdf = PDF::loadView(
                "merch.salescontract.report-pdf",
                compact("sales", "sales_order")
            );
            return $pdf->stream(
                "sales-contract-" . $sales->lc_contract_no . "-amendment.pdf"
            );
        }
        //return $pdf->download('sales-contract-'.$sales->lc_contract_no.'-amendment-'.$amend->amend_no.'.pdf');
    }

    public function send_report_via_mail(int $id, int $type)
    {
        $data["type"] = "error";
        try {
            $sales = SalesContract::with(
                "mr_buyer",
                "mr_unit",
                "approver",
                "buyer_contact"
            )
                ->where("id", $id)
                ->first();
            $amend = SalesContractAmend::where("cm_sales_contract_id", $id)
                ->get()
                ->keyBy("id");
            $sales->total_qty = collect($amend)->sum("contract_qty");
            $sales->total_value = collect($amend)->sum("contract_value");

            $sales->buyer_address = $sales
                ? ($sales->mr_buyer_b_id
                    ? DB::table("buyer_addresses as a")
                        ->select("a.*", "c.cnt_name as country_name")
                        ->join(
                            "mr_country as c",
                            "a.country_id",
                            "=",
                            "c.cnt_id"
                        )
                        ->where("mr_buyer_id", $sales->mr_buyer_b_id)
                        ->first()
                    : "")
                : "";
            $sales->buyer_bank = $sales
                ? ($sales->mr_buyer_b_id
                    ? DB::table("buyer_bank_accounts as bb")
                        ->select(
                            "bb.*",
                            "b.bank_name",
                            "br.branch_name",
                            "br.address"
                        )
                        ->join("bank as b", "bb.bank_id", "=", "b.id")
                        ->join(
                            "bank_branch as br",
                            "bb.bank_branch_id",
                            "=",
                            "br.id"
                        )
                        ->where("bb.mr_buyer_id", $sales->mr_buyer_b_id)
                        ->first()
                    : "")
                : "";

            $sales_order = DB::table("cm_sales_contract_order AS co")
                ->select([
                    "co.*",
                    "m.order_code",
                    "m.order_id",
                    "m.order_qty",
                    "m.order_delivery_date",
                    "b.agent_fob",
                    "s.stl_no",
                    "s.stl_description",
                ])
                ->leftJoin(
                    "mr_order_entry AS m",
                    "m.order_id",
                    "=",
                    "co.mr_order_entry_order_id"
                )
                ->leftJoin(
                    "mr_order_bom_other_costing AS b",
                    "b.mr_order_entry_order_id",
                    "=",
                    "m.order_id"
                )
                ->leftJoin(
                    "mr_style AS s",
                    "m.mr_style_stl_id",
                    "=",
                    "s.stl_id"
                )
                ->orderBy("co.cm_sales_contract_amend_id", "ASC")
                ->where("cm_sales_contract_id", $id)
                ->get();
            if ($sales->mr_buyer_b_id == 47) {
                $sales->last_order_delivery_date =
                    collect($sales_order)->count() > 0
                        ? date(
                            "d-m-Y",
                            strtotime(
                                collect($sales_order)
                                    ->sortByDesc("order_delivery_date")
                                    ->first()->order_delivery_date
                            )
                        )
                        : "";
            } else {
                $sales->last_order_delivery_date =
                    collect($sales_order)->count() > 0
                        ? date(
                            "d-m-Y",
                            strtotime(
                                "+21 days",
                                strtotime(
                                    collect($sales_order)
                                        ->sortByDesc("order_delivery_date")
                                        ->first()->order_delivery_date
                                )
                            )
                        )
                        : "";
            }
            $sales->shipment_date =
                collect($sales_order)->count() > 0
                    ? date(
                        "d-m-Y",
                        strtotime(
                            collect($sales_order)
                                ->sortByDesc("order_delivery_date")
                                ->last()->order_delivery_date
                        )
                    )
                    : "";

            $sales->last_amend_no = collect($amend)->last()->amend_no;

            $replace_key = [
                "{LC_CONTRACT_NO}",
                "{CURRENCY_NAME}",
                "{CURRENCY_CODE}",
                "{CONTRACT_VALUE}",
                "{CONTRACT_DATE}",
                "{EXPIRY_DATE}",
                "{SHIPMENT_DATE}",
                "{UNIT_NAME}",
            ];
            $replace_key_value = [
                $sales->lc_contract_no,
                "USD",
                '$',
                number_format($sales->total_value, 2, ".", ","),
                date("F j, Y", strtotime($sales->contract_issue_date)),
                $sales->last_order_delivery_date,
                $sales->shipment_date,
                $sales->mr_unit->hr_unit_name,
            ];

            $sales->buyer_terms_conditions_one = $sales->mr_buyer
                ->terms_conditions_one
                ? str_replace(
                    $replace_key,
                    $replace_key_value,
                    $sales->mr_buyer->terms_conditions_one
                )
                : "";
            $sales->buyer_terms_conditions_two = $sales->mr_buyer
                ->terms_conditions_two
                ? str_replace(
                    $replace_key,
                    $replace_key_value,
                    $sales->mr_buyer->terms_conditions_two
                )
                : "";
            $sales->buyer_terms_conditions_three = $sales->mr_buyer
                ->terms_conditions_three
                ? str_replace(
                    $replace_key,
                    $replace_key_value,
                    $sales->mr_buyer->terms_conditions_three
                )
                : "";

            $data["filename"] =
                str_replace(
                    "--",
                    "-",
                    str_replace(
                        [" ", "&"],
                        ["-"],
                        strtolower($sales->mr_buyer->b_name)
                    )
                ) . "-sales-contract.pdf";
            $data["folder_name"] = date("d-m-Y");
            $old_file = public_path(
                "/assets/files/sales-contract-report/" .
                    date("d-m-Y", strtotime(date("Y-m-d") . " -1 day"))
            );
            if (File::exists($old_file)) {
                File::deleteDirectory($old_file);
            }
            // dd($data);
            $data["path"] = public_path(
                "/assets/files/sales-contract-report/" . $data["folder_name"]
            );
            if (!File::exists($data["path"])) {
                File::makeDirectory($data["path"], 755, true);
            }

            PDF::loadView(
                "merch.salescontract.report-pdf",
                compact("sales", "sales_order")
            )->save($data["path"] . "/" . $data["filename"]);

            if ($type == 1) {
                $data["subject"] =
                    $sales->mr_buyer->b_name .
                    " Sales Contract " .
                    $sales->lc_contract_no;
                $data["body"] =
                    "This is to inform you that buyer <b>" .
                    $sales->mr_buyer->b_name .
                    '</b> new sales contract <b>"' .
                    $sales->lc_contract_no .
                    '"</b> file is attached.';

                $teams = collect(
                    DB::table("mr_team_user")
                        ->join(
                            "mr_teams",
                            "mr_team_user.mr_team_id",
                            "=",
                            "mr_teams.id"
                        )
                        ->select("user_id")
                        ->where([
                            ["mr_teams.mr_buyer_id", $sales->mr_buyer->b_id],
                            ["team_lead", 1],
                        ])
                        ->get()
                )->pluck("user_id");
                $management_users = collect(
                    User::permission("Sales Contract Report")->get()
                )->pluck("id");
                $notified_users = collect($management_users)->merge($teams);
                $users = User::whereIn("id", $notified_users)->get();
                if (!$users->isEmpty()) {
                    foreach ($users as $user) {
                        $user->notify(
                            (new SendEmailWithAttachment($data))->delay(
                                now()->addSeconds(2)
                            )
                        );
                    }
                }
            } else {
                $data["sales"] = $sales;
                $data["sales_order"] = $sales_order;
                $data["subject"] = "Sales Contract " . $sales->lc_contract_no;
                $data["body"] =
                    'This is to inform you that your new sales contract <b>"' .
                    $sales->lc_contract_no .
                    '"</b> file is attached.';
                $buyer = Buyer::find($sales->mr_buyer->b_id);
                $data["email"] = $buyer->buyer_email;
                SendEmailToBuyerWithAttachment::dispatch($data)->delay(
                    now()->addSeconds(2)
                );
            }

            $data["type"] = "success";
            $data["message"] = "Email Sent Successfully";
        } catch (\Throwable $th) {
            $data["message"] = $th->getMessage();
        }
        return response()->json($data);
    }
    public function transfer_to_commercial($id)
    {
        $data["type"] = "error";
        DB::beginTransaction();
        try {
            $sales = SalesContract::with("mr_buyer", "mr_unit")->find($id);
            $buyer_contact = DB::table("mr_buyer_contact")
                ->where("b_id", $sales->mr_buyer->b_id)
                ->first();
            if ($buyer_contact) {
                $sales->update([
                    "buyer_status" => 1,
                    "approved_by" => auth()->user()->id,
                    "mr_buyer_contact_id" => $buyer_contact
                        ? $buyer_contact->bcont_id
                        : null,
                ]);
                $amend = SalesContractAmend::where(
                    "cm_sales_contract_id",
                    $id
                )
                    ->get()
                    ->keyBy("id");

                $last_amend_info = collect($amend)->last();
                if($last_amend_info["amend_no"] == 0){

                    SalesContractAmend::where("id", $last_amend_info["id"])->update([
                        "lock_status" => 1
                    ]);
                }
                DB::commit();
                if ($sales->buyer_status == 1) {
                    $sales = SalesContract::with(
                        "mr_buyer",
                        "mr_unit",
                        "approver",
                        "buyer_contact"
                    )
                        ->where("id", $id)
                        ->first();



                    $sales->total_qty = $last_amend_info["contract_qty"];
                    $sales->total_value = $last_amend_info["contract_value"];

                    $sales->buyer_address = $sales
                        ? ($sales->mr_buyer_b_id
                            ? DB::table("buyer_addresses as a")
                                ->select("a.*", "c.cnt_name as country_name")
                                ->join(
                                    "mr_country as c",
                                    "a.country_id",
                                    "=",
                                    "c.cnt_id"
                                )
                                ->where("mr_buyer_id", $sales->mr_buyer_b_id)
                                ->first()
                            : "")
                        : "";
                    $sales->buyer_bank = $sales
                        ? ($sales->mr_buyer_b_id
                            ? DB::table("buyer_bank_accounts as bb")
                                ->select(
                                    "bb.*",
                                    "b.bank_name",
                                    "br.branch_name",
                                    "br.address"
                                )
                                ->join("bank as b", "bb.bank_id", "=", "b.id")
                                ->join(
                                    "bank_branch as br",
                                    "bb.bank_branch_id",
                                    "=",
                                    "br.id"
                                )
                                ->where("bb.mr_buyer_id", $sales->mr_buyer_b_id)
                                ->first()
                            : "")
                        : "";

                    if ($sales->mr_buyer_b_id == 47) {
                        $sales_order = DB::table(
                            "cm_sales_contract_order AS co"
                        )
                            ->select([
                                "co.*",
                                "m.po_no as order_code",
                                "m.mr_order_entry_order_id as order_id",
                                "m.po_qty",
                                "m.po_ex_fty as order_delivery_date",
                                "b.agent_fob",
                                "s.stl_no",
                                "s.stl_garment_description as stl_description",
                                "scm.amend_no",
                            ])
                            ->leftJoin(
                                "cm_sales_contract_amend AS scm",
                                "scm.id",
                                "=",
                                "co.cm_sales_contract_amend_id"
                            )
                            ->leftJoin(
                                "mr_purchase_order AS m",
                                "m.mr_order_entry_order_id",
                                "=",
                                "co.mr_order_entry_order_id"
                            )
                            ->leftJoin(
                                "mr_order_entry AS o",
                                "o.order_id",
                                "=",
                                "co.mr_order_entry_order_id"
                            )
                            ->leftJoin(
                                "mr_order_bom_other_costing AS b",
                                "b.mr_order_entry_order_id",
                                "=",
                                "o.order_id"
                            )
                            ->leftJoin(
                                "mr_style AS s",
                                "o.mr_style_stl_id",
                                "=",
                                "s.stl_id"
                            )
                            ->orderBy("order_delivery_date", "ASC")
                            ->where("co.cm_sales_contract_id", $id)
                            ->where("scm.amend_no", 0)
                            ->whereNotNull("m.po_no")
                            ->get();

                        $order_delivery_date = collect($sales_order)
                            ->pluck("order_delivery_date")
                            ->values();

                        $latest_date_of_shipment = date(
                            "Y-m-d",
                            strTotime($order_delivery_date->last())
                        );
                        $expiry_date_of_shipment = date(
                            "Y-m-d",
                            strtotime(
                                "+30 days",
                                strTotime($latest_date_of_shipment)
                            )
                        );

                        $sales_order = collect($sales_order)
                            ->groupBy("order_code", true)
                            ->map(function ($q) {
                                $p = (object) [];
                                $p = $q->first();
                                $p->order_qty = $q->sum("po_qty");
                                $p->contract_value =
                                    $p->order_qty * $p->contract_fob;
                                return $p;
                            })
                            ->sortBy("id");

                        $sales->total_qty = collect($sales_order)->sum(
                            "order_qty"
                        );
                        $sales->total_value = collect($sales_order)->sum(
                            "contract_value"
                        );
                    }
                    elseif ($sales->mr_buyer_b_id == 49) {
                        $sales_order = DB::table(
                            "cm_sales_contract_order AS co"
                        )
                            ->select([
                                "co.*",
                                "m.po_no as order_code",
                                "m.country_address as country_address",
                                "m.mr_order_entry_order_id as order_id",
                                DB::raw("SUM(m.po_qty) as order_qty"),
                                DB::raw(
                                    "(SUM(m.po_qty) * co.contract_fob) as contract_value"
                                ),
                                "m.po_ex_fty as order_delivery_date",
                                "b.agent_fob",
                                "s.stl_no",
                                "s.stl_garment_description as stl_description",
                            ])
                            ->leftJoin(
                                "mr_purchase_order AS m",
                                "m.mr_order_entry_order_id",
                                "=",
                                "co.mr_order_entry_order_id"
                            )
                            ->leftJoin(
                                "mr_order_entry AS o",
                                "o.order_id",
                                "=",
                                "co.mr_order_entry_order_id"
                            )
                            ->leftJoin(
                                "mr_order_bom_other_costing AS b",
                                "b.mr_order_entry_order_id",
                                "=",
                                "o.order_id"
                            )
                            ->leftJoin(
                                "mr_style AS s",
                                "o.mr_style_stl_id",
                                "=",
                                "s.stl_id"
                            )
                            ->orderBy("co.cm_sales_contract_amend_id", "ASC")
                            ->where("cm_sales_contract_id", $id)
                            ->whereNotNull("m.po_no")
                            ->groupBy("m.po_no")
                            ->get();
                        $sales->total_qty = collect($sales_order)->sum(
                            "order_qty"
                        );
                        $sales->total_value = collect($sales_order)->sum(
                            "contract_value"
                        );
                    }
                    elseif ($sales->mr_buyer_b_id == 68) {
                        $sales_order = DB::table(
                            "cm_sales_contract_order AS co"
                        )
                            ->select([
                                "co.*",
                                "m.order_code",
                                "m.order_id",
                                "m.order_qty",
                                "m.order_delivery_date",
                                "b.agent_fob",
                                "s.stl_no",
                                "s.stl_garment_description as stl_description",
                            ])
                            ->leftJoin(
                                "mr_order_entry AS m",
                                "m.order_id",
                                "=",
                                "co.mr_order_entry_order_id"
                            )
                            ->leftJoin(
                                "mr_order_bom_other_costing AS b",
                                "b.mr_order_entry_order_id",
                                "=",
                                "m.order_id"
                            )
                            ->leftJoin(
                                "mr_style AS s",
                                "m.mr_style_stl_id",
                                "=",
                                "s.stl_id"
                            )
                            ->orderBy("order_delivery_date", "ASC")
                            ->where("cm_sales_contract_id", $id)
                            ->get();

                        $order_ids = collect($sales_order)
                            ->pluck("mr_order_entry_order_id")
                            ->unique();

                        $fabric_info = DB::table(
                            "mr_order_bom_costing_booking as a"
                        )
                            ->leftJoin(
                                "mr_supplier AS b",
                                "b.sup_id",
                                "=",
                                "a.mr_supplier_sup_id"
                            )
                            ->leftJoin(
                                "mr_article AS c",
                                "c.id",
                                "=",
                                "a.mr_article_id"
                            )
                            ->whereIn("order_id", $order_ids)
                            ->whereIn("mr_cat_item_id", [23, 227])
                            ->select("a.order_id", "b.sup_name", "c.art_name")
                            ->get()
                            ->keyBy("order_id");
                        $sales_order = collect($sales_order)->map(function (
                            $q
                        ) use ($fabric_info) {
                            $q->fab_miller =
                                $fabric_info[$q->mr_order_entry_order_id]
                                    ->sup_name ?? "";
                            $q->fab_art =
                                $fabric_info[$q->mr_order_entry_order_id]
                                    ->art_name ?? "";

                            return $q;
                        });
                    } else {
                        $sales_order = DB::table(
                            "cm_sales_contract_order AS co"
                        )
                            ->select([
                                "co.*",
                                "m.order_code",
                                "m.order_id",
                                "m.order_qty",
                                "m.order_delivery_date",
                                "b.agent_fob",
                                "s.stl_no",
                                "s.stl_description",
                            ])
                            ->leftJoin(
                                "mr_order_entry AS m",
                                "m.order_id",
                                "=",
                                "co.mr_order_entry_order_id"
                            )
                            ->leftJoin(
                                "mr_order_bom_other_costing AS b",
                                "b.mr_order_entry_order_id",
                                "=",
                                "m.order_id"
                            )
                            ->leftJoin(
                                "mr_style AS s",
                                "m.mr_style_stl_id",
                                "=",
                                "s.stl_id"
                            )
                            ->orderBy("co.cm_sales_contract_amend_id", "ASC")
                            ->where("cm_sales_contract_id", $id)
                            ->get();
                    }

                    if ($sales->mr_buyer_b_id == 47) {
                        $sales->shipment_date = date(
                            "d/M/Y",
                            strtotime($latest_date_of_shipment)
                        );
                        $sales->last_order_delivery_date = date(
                            "d/M/Y",
                            strtotime($expiry_date_of_shipment)
                        );
                    } else {
                        $sales->last_order_delivery_date =
                            collect($sales_order)->count() > 0
                                ? date(
                                    "d-m-Y",
                                    strtotime(
                                        "+21 days",
                                        strtotime(
                                            collect($sales_order)
                                                ->sortByDesc(
                                                    "order_delivery_date"
                                                )
                                                ->first()->order_delivery_date
                                        )
                                    )
                                )
                                : "";
                        $sales->shipment_date =
                            collect($sales_order)->count() > 0
                                ? date(
                                    "d-m-Y",
                                    strtotime(
                                        collect($sales_order)
                                            ->sortByDesc("order_delivery_date")
                                            ->last()->order_delivery_date
                                    )
                                )
                                : "";
                    }

                    if ($sales->mr_buyer->b_id == 49 && count($amend) > 1) {
                        foreach ($amend as $key => $element) {
                            if ($element["amend_no"] == 0) {
                                unset($amend[$key]);
                            } else {
                                $sales->amend_info = $amend;
                                $sales->amend_row_span = count($amend);
                            }
                        }
                    } else {
                        $sales->last_amend_no =
                            collect($sales_order)->count() > 0
                                ? collect($amend)->last()->amend_no
                                : "";
                        $sales->elc_amend_date =
                            collect($amend)->count() > 0
                                ? collect($amend)->last()->elc_amend_date
                                : "";
                    }

                    $amendment_condition_levis = "";
                    if ($sales->mr_buyer_b_id == 68) {
                        $total_qty = $sales->total_qty;
                        $total_value = $sales->total_value;
                        // dd($amend->toArray());
                        $lastPopAmend = $amend->toArray();
                        array_pop($lastPopAmend);

                        $lastAmend_contract_qty =
                            collect($lastPopAmend)->sum("contract_qty") ?? 0;
                        $lastAmend_contract_value =
                            collect($lastPopAmend)->sum("contract_value") ?? 0;
                        $qty_difference = $total_qty - $lastAmend_contract_qty;

                        $value_difference = $total_value - $lastAmend_contract_value;

                        if ($sales->last_amend_no != 0) {
                            if ($qty_difference >= 0) {
                                $amendment_condition_levis =
                                    "Amend on " .
                                    date("F j, Y", strtotime($sales->elc_amend_date)) .
                                    " due to increased qty & value.";
                            } elseif ($qty_difference < 0) {
                                $amendment_condition_levis =
                                    "Amend on " .
                                    date("F j, Y", strtotime($sales->elc_amend_date)) .
                                    " due to reduced qty & value.";
                            }
                        }


                    }


                    // $replace_key = ['{LC_CONTRACT_NO}','{CURRENCY_NAME}','{CURRENCY_CODE}','{CONTRACT_VALUE}','{CONTRACT_DATE}','{EXPIRY_DATE}','{SHIPMENT_DATE}','{UNIT_NAME}'];
                    $replace_key = [
                        "{LC_CONTRACT_NO}",
                        "{CURRENCY_NAME}",
                        "{CURRENCY_CODE}",
                        "{CONTRACT_VALUE}",
                        "{CONTRACT_DATE}",
                        "{EXPIRY_DATE}",
                        "{SHIPMENT_DATE}",
                        "{UNIT_NAME}",
                        "{AMEND_CONDITION_LEVIS}",
                    ];
                    $replace_key_value = [
                        $sales->lc_contract_no,
                        "USD",
                        '$',
                        number_format($sales->total_value, 2, ".", ","),
                        date("F j, Y", strtotime($sales->contract_issue_date)),
                        $sales->last_order_delivery_date,
                        $sales->shipment_date,
                        $sales->mr_unit->hr_unit_name,
                        $amendment_condition_levis,
                    ];

                    $sales->buyer_terms_conditions_one = $sales->mr_buyer
                        ->terms_conditions_one
                        ? str_replace(
                            $replace_key,
                            $replace_key_value,
                            $sales->mr_buyer->terms_conditions_one
                        )
                        : "";
                    $sales->buyer_terms_conditions_two = $sales->mr_buyer
                        ->terms_conditions_two
                        ? str_replace(
                            $replace_key,
                            $replace_key_value,
                            $sales->mr_buyer->terms_conditions_two
                        )
                        : "";
                    $sales->buyer_terms_conditions_three = $sales->mr_buyer
                        ->terms_conditions_three
                        ? str_replace(
                            $replace_key,
                            $replace_key_value,
                            $sales->mr_buyer->terms_conditions_three
                        )
                        : "";

                    $data["filename"] =
                        str_replace(
                            "--",
                            "-",
                            str_replace(
                                [" ", "&"],
                                ["-"],
                                strtolower($sales->mr_buyer->b_name)
                            )
                        ) . "-sales-contract.pdf";
                    $data["folder_name"] =
                        date("Y") . "/" . date("m") . "/" . date("d") . "/";
                    $old_file = public_path(
                        "/assets/files/sales-contract-report/" .
                            date("d-m-Y", strtotime(date("Y-m-d") . " -1 day"))
                    );
                    if (File::exists($old_file)) {
                        File::deleteDirectory($old_file);
                    }
                    // dd($data);
                    $data["path"] = public_path(
                        "/assets/files/sales-contract-report/" .
                            $data["folder_name"]
                    );
                    if (!File::exists($data["path"])) {
                        File::makeDirectory($data["path"], 755, true);
                    }
                    if ($sales->mr_buyer->b_id == 47) {
                        $pdf = PDF::loadView(
                            "merch.salescontract.report-pdf-hm",
                            compact("sales", "sales_order")
                        );
                    } elseif ($sales->mr_buyer->b_id == 68) {
                        $pdf = PDF::loadView(
                            "merch.salescontract.report-pdf-levis",
                            compact("sales", "sales_order")
                        );

                        $pdf->output();
                        $dom_pdf = $pdf->getDomPDF();

                        $canvas = $dom_pdf->get_canvas();
                        $canvas->page_text(
                            520,
                            800,
                            "Page {PAGE_NUM} of {PAGE_COUNT}",
                            null,
                            10,
                            [0, 0, 0]
                        );
                    } elseif ($sales->mr_buyer->b_id == 49) {
                        $pdf = PDF::loadView(
                            "merch.salescontract.report-pdf-gstar",
                            compact("sales", "sales_order")
                        );
                    } elseif ($sales->mr_buyer->b_id == 44) {
                        $pdf = PDF::loadView(
                            "merch.salescontract.report-pdf-jcp",
                            compact("sales", "sales_order")
                        );
                    } else {
                        $pdf = PDF::loadView(
                            "merch.salescontract.report-pdf",
                            compact("sales", "sales_order")
                        );
                    }

                    $pdf->save($data["path"] . "/" . $data["filename"]);
                    $data["btn_link"] = url(
                        "merch/sales_contract/sales_contract_report/" .
                            $sales->id
                    );
                    $data["subject"] =
                        $sales->mr_buyer->b_name .
                        " Approved Sales Contract " .
                        $sales->lc_contract_no;
                    $data["body"] =
                        "This is to inform you that buyer <b>" .
                        $sales->mr_buyer->b_name .
                        '</b> approved sales contract <b>"' .
                        $sales->lc_contract_no .
                        '"</b> file is attached.';
                    $users = User::permission(
                        "Sales Contract Approval Notification"
                    )->get();

                    if (!$users->isEmpty()) {
                        foreach ($users as $user) {
                            $user->notify(
                                (new NotifyEmailWithAttachment($data))->delay(
                                    now()->addSeconds(2)
                                )
                            );
                        }
                    }
                    $data["type"] = "success";
                    $data["message"] = "Sales contract approved successfully";
                } else {
                    $data["message"] = "Failed to approve";
                }
            } else {
                $data["message"] =
                    "Buyer has no contact person. Please create contact person first!";
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $data["message"] = $th->getMessage();
        }
        return response()->json($data);
    }


    public function salesContractExportList(int $id)
    {
        $data["items"] = DB::table("mbmcomm.export_master as e")
            ->join(
                "cm_sales_contract as s",
                "e.cm_sales_contract_id",
                "=",
                "s.id"
            )
            ->join("cm_file as f", "s.file_no_id", "=", "f.id")
            ->join("mr_buyer as byr", "s.mr_buyer_b_id", "=", "byr.b_id")
            ->leftJoin("bank as b", "s.lc_open_bank_id", "=", "b.id")
            ->leftJoin("bank as bb", "s.btb_bank_id", "=", "bb.id")
            ->select(
                "e.*",
                "s.lc_contract_no as elc_no",
                "s.contract_issue_date as elc_date",
                "f.file_no",
                "f.id as file_id",
                "b.id as bank_id",
                "b.bank_name",
                "bb.bank_name as buyer_bank_name",
                "byr.b_id",
                "byr.b_name"
            )
            ->where("e.cm_sales_contract_id", $id)
            ->orderByDesc("e.id")
            ->get();
        $data["lc_no"] = DB::table("cm_sales_contract")
            ->where("id", $id)
            ->value("lc_contract_no");
        return response()->json($data);
    }

    public function salesContractBTBList(int $id)
    {
        $data["lc_no"] = DB::table("cm_sales_contract")
            ->where("id", $id)
            ->value("lc_contract_no");
        $data["items"] = DB::table("mbmcomm.import_child_pi as i")
            ->select(
                "b.lc_number",
                "b.lc_date",
                "f.file_no",
                "bb.bank_name",
                "s.sup_name",
                "b.lc_status"
            )
            ->leftJoin("mbmcomm.import_child as c", "i.import_child_id", "c.id")
            ->leftJoin("mbmcomm.import_master as m", "c.import_id", "m.id")
            ->leftJoin("mbmcomm.btb_master as b", "m.btb_master_id", "b.id")
            ->leftJoin("cm_file as f", "b.file_id", "f.id")
            ->leftJoin("bank as bb", "b.bank_id", "bb.id")
            ->leftJoin("mr_supplier as s", "b.mr_supplier_id", "s.sup_id")
            ->leftJoin("mbmcomm.setup_lc_type as l", "b.lc_type_id", "l.id")
            ->leftJoin("cm_pi_details as pid", "i.cm_pi_details_id", "pid.id")
            ->leftJoin(
                "cm_sales_contract_order as o",
                "pid.order_id",
                "o.mr_order_entry_order_id"
            )
            ->where("o.cm_sales_contract_id", $id)
            ->get();
        if (!$data["items"]->isEmpty()) {
            $data["items"] = collect($data["items"])
                ->groupBy("btb_master_id")
                ->map(function ($q) {
                    $btb = (object) [];
                    $btb = collect($q)->first();
                    return $btb;
                })
                ->values();
        }

        return response()->json($data);
    }


    // public function lockLastAmendment($last_amend_id)
    // {
    //     $data["type"] = "error";
    //     DB::beginTransaction();
    //     try {

    //         $amend = SalesContractAmend::find($last_amend_id);
    //         $sales_id = $amend['cm_sales_contract_id'];
    //         $sales = SalesContract::with("mr_buyer", "mr_unit")->find($sales_id);
    //         $amend->update([
    //             "lock_status" => 1,
    //             "sent_by" => Auth::user()->id
    //         ]);

    //         if($amend['amend_no'] ==0){
    //             $sales->update([
    //                 "buyer_status" => 1
    //             ]);
    //         }

    //         DB::commit();
    //         $data["btn_link"] = url("merch/sales_contract/amendment/" .$sales_id);
    //         $data["subject"] =
    //             $sales->mr_buyer->b_name .
    //             " has a new amendment of contract " .
    //             $sales->lc_contract_no;
    //         $data["body"] =
    //             "This is to inform you that <b>new amendment no: ".$amend["amend_no"] ." of contract no:". $sales->lc_contract_no . "</b> has been created.";

    //         $users = User::permission(
    //             "Sales Contract Amendment Notification"
    //         )->get();
    //         if (!$users->isEmpty()) {
    //             foreach ($users as $user) {
    //                 $user->notify(
    //                     (new NotifyEmailWithAttachment($data))->delay(
    //                         now()->addSeconds(2)
    //                     )
    //                 );
    //             }
    //         }
    //         $data["type"] = "success";
    //         $data["message"] = "Amendment Sent to Commercial Successfully";


    //     } catch (\Throwable $th) {
    //         DB::rollBack();
    //         $data["message"] = $th->getMessage();
    //     }
    //     return response()->json($data);
    // }
    public function lockLastAmendment($last_amend_id)
    {


        $data["type"] = "error";
        DB::beginTransaction();
        try {

            $buyer_permission = auth()->user()->buyer_permissions();
            $getProcess = SalesContractAmend::getProcess();
            $amend = SalesContractAmend::find($last_amend_id);
            $sales_id = $amend['cm_sales_contract_id'];
            $sales = SalesContract::with("mr_buyer", "mr_unit")->find($sales_id);

            if($getProcess != null && count($getProcess->active_process) > 0){
                $amend->update([
                    "lock_status" => 4,
                ]);
                $firstStage = $getProcess->active_process[0];
                $approval = [
                    'process_id' => $firstStage->id,
                    'approval_name' => 'sales_contract_amend',
                    'description' => 'Sales Contract Amendment Approval',
                    'subject_type' => 'App\Models\Commercial\SalesContractAmend',
                    'subject_id' => $amend['id'],
                    'causer_type' => 'App\User',
                    'position' => 1,
                    'stage_status' => $firstStage->serial,
                    'permission' => $firstStage->permission,
                    'created_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s')
                ];

                $data = $approval;
                $data['notifiable_type'] = 'sales_contract_amend';
                $data['mail_subject'] = 'Sales contract '.$sales->lc_contract_no.' Approval Notification - Amendment No '.$amend['amend_no'];
                // $data['mail_body'] = 'This is to inform you that Sales Contract No.: <b>"'.$sales->lc_contract_no.'"</b> Amendment No <b>'.$amend['amend_no'].'</b> is
                // pending for approval process. Please kindly click the below button to complete the approval process.';
                $data['mail_body'] ='This is to inform you that Sales Contract No.: <b>"'.$sales->lc_contract_no.'"</b> Amendment No <b>'.$amend['amend_no'].'</b> Expiry Date :<b>'.$sales->close_date.'</b> Last Shipment Date :<b>'.$sales->lsd.'</b> is pending for approval process. Please kindly click the below button to complete the approval process.';

                $notified_users = [];

                $users = User::permission($firstStage->permission)->get();

                if(!$users->isEmpty())
                {
                    foreach ($users as $user) {
                        $buyer = explode(",", $user->buyer_permissions);
                        if(in_array($sales['mr_buyer_b_id'], $buyer)){
                            array_push($notified_users,$user->id);
                            $data['btn_link'] = url('verify-order-costing-approval-url?email='.$user->email.'&&_token='.base64_encode('sales_contract_amendment'));
                            $user->notify((new SalesContractApprovalNotification($data))->delay(now()->addSeconds(2)));
                        }
                    }
                }
                $approval['notified_id'] = implode(",",$notified_users);
                // dd($approval);
                MrCommonApproval::insertOrIgnore($approval);

            }else{
                $amend->update([
                    "lock_status" => 1,
                    "sent_by" => Auth::user()->id
                ]);

                if($amend['amend_no'] ==0 || $sales['buyer_status'] != 1){
                    $sales->update([
                        "buyer_status" => 1
                    ]);
                }

            }



            Cache::forget('typewise_approval_count');
            DB::commit();
            $data["type"] = "success";
            $data["message"] = "Sent Approval";


        } catch (\Throwable $th) {
            DB::rollBack();
            $data["message"] = $th->getMessage();
        }
        return response()->json($data);

    }

    public function downloadCentric($contract)
    {
        $salesContract = DB::table('cm_sales_contract as s')
            ->leftJoin('cm_sales_contract_amend as a', function ($join) {
                $join->on('a.cm_sales_contract_id', '=', 's.id')
                    ->whereRaw('a.amend_no = (
                        SELECT MAX(a2.amend_no)
                        FROM cm_sales_contract_amend a2
                        WHERE a2.cm_sales_contract_id = s.id
                    )');
            })
            ->leftJoin("hr_unit as u", "u.hr_unit_id", "s.hr_unit_id")
            ->leftJoin('cm_sales_contract_order as o', 'o.cm_sales_contract_amend_id', '=', 'a.id')
            ->leftJoin('mr_order_entry as oe', 'oe.order_id', 'o.mr_order_entry_order_id')
            ->leftJoin('mr_purchase_order as p', 'p.mr_order_entry_order_id', 'o.mr_order_entry_order_id')
            ->leftJoin('mr_material_color as c', 'c.clr_id', 'p.clr_id')
            ->leftJoin('mr_style as st', 'st.stl_id', 'o.stl_id')
            ->leftJoin('mr_garment_type as g', 'g.gmt_id', 'st.gmt_id')
            ->where('s.id', $contract)
            ->select('a.amend_no', 's.lc_contract_no', 's.ref_contract_no', DB::raw("DATE_FORMAT(s.contract_issue_date, '%d/%m/%Y') AS contract_issue_date"), 's.lsd', 's.close_date', DB::raw("DATE_FORMAT(s.apparel_issue_date, '%d/%m/%Y') AS apparel_issue_date"), 's.lsa_status', 'a.*', 'o.*', 'u.hr_unit_name', 'u.hr_unit_address', 'st.stl_product_name', 'g.gmt_name', 'p.po_no', 'p.po_qty', 'p.po_ex_fty', 'p.selling_fob', 'c.clr_name', 'c.clr_addt_name', 'oe.mr_season_se_id')
            ->get();

        $max_season = $salesContract->pluck('mr_season_se_id')->unique()->max();

        $aralReducePercentage = $max_season < 285 ? 3 : 10;

        $garments = implode(', ', null_clean_array($salesContract->pluck('gmt_name')->unique()->toArray()));

        $data = [
            'sales_contract' => $salesContract->first()->lc_contract_no,
            'ref_contract' => $salesContract->first()->ref_contract_no,
            'contract_issue_date' => $salesContract->first()->contract_issue_date,
            'apparel_issue_date' => $salesContract->first()->apparel_issue_date,
            'last_shipment_date' => $salesContract->first()->lsd,
            'expire_date' => $salesContract->first()->close_date,
            'lsa_status' => $salesContract->first()->lsa_status,
            'garments' => $garments,
            'unit' => [
                'name' => $salesContract->first()->hr_unit_name, 
                'address' => $salesContract->first()->hr_unit_address
            ],
            'details' => $salesContract->groupBy('lc_contract_no')->first(),
            'aral_reduce_percentage' => $aralReducePercentage,
            'amendment_no' => $salesContract->first()->amend_no
        ];

        // return view('merch.salescontract.centric_pdf', compact('data'));
        $pdf = PDF::loadView('merch.salescontract.centric_pdf', compact('data'))
                ->setPaper('A4', 'portrait');
        if (request()->has('lsa') && request()->lsa == 1) {
            $pdf = PDF::loadView('merch.salescontract.centric_lsa_pdf', compact('data'))
                ->setPaper('A4', 'portrait');
        }
        $dompdf = $pdf->getDomPDF();
        $dompdf->set_option('enable_php', true);
        $pdf->render();
        $canvas = $dompdf->getCanvas();
        $canvas->page_text(512, 820, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 9, [0,0,0]);

        return $pdf->stream('sales_contract' . $salesContract->first()->lc_contract_no . '.pdf');
    }
    public function downloadIac($contract)
    {
        $salesContract = DB::table('cm_sales_contract as s')
            ->leftJoin('cm_sales_contract_amend as a', function ($join) {
                $join->on('a.cm_sales_contract_id', '=', 's.id')
                    ->whereRaw('a.amend_no = (
                        SELECT MAX(a2.amend_no)
                        FROM cm_sales_contract_amend a2
                        WHERE a2.cm_sales_contract_id = s.id
                    )');
            })
            ->leftJoin("hr_unit as u", "u.hr_unit_id", "s.hr_unit_id")
            ->leftJoin('cm_sales_contract_order as o', 'o.cm_sales_contract_amend_id', '=', 'a.id')
            ->leftJoin('mr_purchase_order as p', 'p.mr_order_entry_order_id', 'o.mr_order_entry_order_id')
            ->leftJoin('mr_material_color as c', 'c.clr_id', 'p.clr_id')
            ->leftJoin('mr_style as st', 'st.stl_id', 'o.stl_id')
            ->leftJoin('mr_garment_type as g', 'g.gmt_id', 'st.gmt_id')
            ->leftJoin('mr_country as cn', 'cn.cnt_id', 'p.po_delivery_country')
            ->where('s.id', $contract)
            ->select('s.lc_contract_no', 
                's.ref_contract_no', 
                DB::raw("DATE_FORMAT(s.contract_issue_date, '%d/%m/%Y') AS contract_issue_date"), 
                's.lsd', 
                's.close_date', 
                DB::raw("DATE_FORMAT(s.apparel_issue_date, '%d/%m/%Y') AS apparel_issue_date"), 
                's.lsa_status',
                'a.*', 
                'o.*', 
                'u.hr_unit_name', 
                'u.hr_unit_address', 
                'st.stl_product_name', 
                'g.gmt_name', 
                // 'p.po_no', 
                DB::raw("CASE WHEN p.po_no IS NOT NULL THEN p.po_no ELSE 'TBA' END as po_no"),
                'p.po_qty', 
                DB::raw("CASE WHEN p.po_no IS NOT NULL THEN p.po_qty ELSE o.order_qty END as qty"),
                'p.po_ex_fty', 
                DB::raw("CASE WHEN p.po_no IS NOT NULL THEN p.po_ex_fty ELSE o.order_exfactory_date END as ex_factory_date"),
                'p.selling_fob', 
                DB::raw("CASE WHEN p.po_no IS NOT NULL THEN p.selling_fob ELSE o.order_fob END as fob"),
                'c.clr_name', 
                'c.clr_addt_name', DB::raw("CASE WHEN cn.cnt_name IS NOT NULL THEN cn.cnt_name ELSE 'TBA' END as cnt_name"), DB::raw("CASE WHEN cn.cnt_code IS NOT NULL THEN cn.cnt_code ELSE 'TBA' END as cnt_code"),
                's.hs_code'
            )
            ->get();

        $hsCodeString = $salesContract->first()->hs_code;  // Your value from database or variable

        $hsCodeId = is_array($decoded = json_decode($hsCodeString)) 
            ? array_map('intval', $decoded)
            : array_map('intval', array_filter(explode(',', str_replace(['[', ']', '"', "'", ' '], '', $hsCodeString))));

        $hsCode = implode(', ', DB::table("mbmcomm.garment_hs_code")->select('hs_code')->whereIn('id', $hsCodeId)->pluck('hs_code')->toArray());
        
        $salesContract = $salesContract->map(function ($item) use ($hsCode) {
            $item->hs_code = $hsCode;

            return $item;
        });
        // return $salesContract;

        $garments = implode(', ', null_clean_array($salesContract->pluck('gmt_name')->unique()->toArray()));

        $data = [
            'sales_contract' => $salesContract->first()->lc_contract_no,
            'ref_contract' => $salesContract->first()->ref_contract_no,
            'contract_issue_date' => $salesContract->first()->contract_issue_date,
            'apparel_issue_date' => $salesContract->first()->apparel_issue_date,
            'last_shipment_date' => $salesContract->first()->lsd,
            'expire_date' => $salesContract->first()->close_date,
            'lsa_status' => $salesContract->first()->lsa_status,
            'garments' => $garments,
            'unit' => [
                'name' => $salesContract->first()->hr_unit_name, 
                'address' => $salesContract->first()->hr_unit_address
            ],
            'details' => $salesContract->groupBy('lc_contract_no')->first(),
        ];

        $pdf = PDF::loadView('merch.salescontract.iac_pdf', compact('data'))
                ->setPaper('A4', 'portrait');
        if (request()->has('lsa') && request()->lsa == 1) {
            $pdf = PDF::loadView('merch.salescontract.iac_lsa_pdf', compact('data'))
                ->setPaper('A4', 'portrait');
        }
        $dompdf = $pdf->getDomPDF();
        $dompdf->set_option('enable_php', true);
        $pdf->render();
        $canvas = $dompdf->getCanvas();
        $canvas->page_text(512, 820, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 9, [0,0,0]);

        return $pdf->stream('sales_contract' . $salesContract->first()->lc_contract_no . '.pdf');
    }
    public function downloadBor($contract)
    {
        $salesContract = DB::table('cm_sales_contract as s')
            ->leftJoin('cm_sales_contract_amend as a', function ($join) {
                $join->on('a.cm_sales_contract_id', '=', 's.id')
                    ->whereRaw('a.amend_no = (
                        SELECT MAX(a2.amend_no)
                        FROM cm_sales_contract_amend a2
                        WHERE a2.cm_sales_contract_id = s.id
                    )');
            })
            ->leftJoin("hr_unit as u", "u.hr_unit_id", "s.hr_unit_id")
            ->leftJoin('cm_sales_contract_order as o', 'o.cm_sales_contract_amend_id', '=', 'a.id')
            ->join('mr_purchase_order as p', 'p.mr_order_entry_order_id', 'o.mr_order_entry_order_id')
            // ->leftJoin('mr_order_entry as ord', 'odr.order_id', 'o.mr_order_entry_order_id')
            ->leftJoin('mr_material_color as c', 'c.clr_id', 'p.clr_id')
            ->leftJoin('mr_style as st', 'st.stl_id', 'o.stl_id')
            ->leftJoin('mr_garment_type as g', 'g.gmt_id', 'st.gmt_id')
            ->leftJoin('mr_country as cn', 'cn.cnt_id', 'p.po_delivery_country')
            ->where('s.id', $contract)
            ->select('s.lc_contract_no', 
                's.ref_contract_no', 
                DB::raw("DATE_FORMAT(s.contract_issue_date, '%d/%m/%Y') AS contract_issue_date"), 
                's.lsd', 
                's.close_date', 
                DB::raw("DATE_FORMAT(s.apparel_issue_date, '%d/%m/%Y') AS apparel_issue_date"), 
                's.lsa_status',
                'a.id as amendment_id',
                'a.contract_qty as amendment_contract_qty',
                'a.contract_value as amendment_contract_value',
                'a.*', 
                'o.*', 
                'u.hr_unit_name', 
                'u.hr_unit_address', 
                'st.stl_product_name', 
                'g.gmt_name', 
                'p.po_no', 
                DB::raw("CASE WHEN p.po_no IS NOT NULL THEN p.po_no ELSE 'TBA' END as po_no"),
                'p.po_qty', 
                DB::raw("CASE WHEN p.po_no IS NOT NULL THEN p.po_qty ELSE o.order_qty END as qty"),
                'p.po_ex_fty', 
                DB::raw("CASE WHEN p.po_no IS NOT NULL THEN p.po_ex_fty ELSE o.order_exfactory_date END as ex_factory_date"),
                'p.selling_fob', 
                DB::raw("CASE WHEN p.po_no IS NOT NULL THEN p.selling_fob ELSE o.order_fob END as fob"),
                'p.ship_mode',
                DB::raw("COALESCE(NULLIF(TRIM(p.others), ''), 0) + 0  as other_price"),
                'c.clr_name', 
                'c.clr_addt_name', DB::raw("CASE WHEN cn.cnt_name IS NOT NULL THEN cn.cnt_name ELSE 'TBA' END as cnt_name"), DB::raw("CASE WHEN cn.cnt_code IS NOT NULL THEN cn.cnt_code ELSE 'TBA' END as cnt_code"),
                's.hs_code',
                'st.stl_no'
            )
            ->get();

        // dd($salesContract);


        $hsCodeString = $salesContract->first()->hs_code;  // Your value from database or variable

        $hsCodeId = is_array($decoded = json_decode($hsCodeString)) 
            ? array_map('intval', $decoded)
            : array_map('intval', array_filter(explode(',', str_replace(['[', ']', '"', "'", ' '], '', $hsCodeString))));

        $hsCode = implode(', ', DB::table("mbmcomm.garment_hs_code")->select('hs_code')->whereIn('id', $hsCodeId)->pluck('hs_code')->toArray());
        
        $salesContract = $salesContract->map(function ($item) use ($hsCode) {
            $item->hs_code = $hsCode;

            return $item;
        });
        // return $salesContract;

        $garments = implode(', ', null_clean_array($salesContract->pluck('gmt_name')->unique()->toArray()));

        $data = [
            'amend_no' => $salesContract->first()->amend_no,
            'sales_contract' => $salesContract->first()->lc_contract_no,
            'ref_contract' => $salesContract->first()->ref_contract_no,
            'contract_issue_date' => $salesContract->first()->contract_issue_date,
            'apparel_issue_date' => $salesContract->first()->apparel_issue_date,
            'last_shipment_date' => $salesContract->first()->lsd,
            'expire_date' => $salesContract->first()->close_date,
            'lsa_status' => $salesContract->first()->lsa_status,
            'garments' => $garments,
            'unit' => [
                'name' => $salesContract->first()->hr_unit_name, 
                'address' => $salesContract->first()->hr_unit_address
            ],
            'details' => $salesContract->groupBy('lc_contract_no')->first(),
            'ship_modes' => implode('/', $salesContract->pluck('ship_mode')->map(function($item) {
                if (strlen($item) > 0) {
                    return Str::upper($item);
                } else {
                    return false;
                }
                
            })->filter()->unique()->toArray()),
            'num_to_word' => function ($num) {
                return convert_number_to_words($num, 'USD');
            },
        ];

        // dd($salesContract->pluck('ship_mode')->map(function($item) {
        //         if (strlen($item) > 0) {
        //             return Str::upper($item);
        //         } else {
        //             return false;
        //         }
        //     })->filter()->unique());

        // return view('merch.salescontract.borch.pdf', compact('data'));
        $pdf = PDF::loadView('merch.salescontract.borch.pdf', compact('data'))
                ->setPaper('A4', 'portrait');
        // if (request()->has('lsa') && request()->lsa == 1) {
        //     $pdf = PDF::loadView('merch.salescontract.iac_lsa_pdf', compact('data'))
        //         ->setPaper('A4', 'portrait');
        // }
        $dompdf = $pdf->getDomPDF();
        $dompdf->set_option('enable_php', true);
        $pdf->render();
        $canvas = $dompdf->getCanvas();
        $canvas->page_text(512, 820, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 9, [0,0,0]);

        return $pdf->stream('sales_contract' . $salesContract->first()->lc_contract_no . '.pdf');
    }
    public function downloadOrb($contract)
    {
        $salesContract = DB::table('cm_sales_contract as s')
            ->leftJoin('cm_sales_contract_amend as a', function ($join) {
                $join->on('a.cm_sales_contract_id', '=', 's.id')
                    ->whereRaw('a.amend_no = (
                        SELECT MAX(a2.amend_no)
                        FROM cm_sales_contract_amend a2
                        WHERE a2.cm_sales_contract_id = s.id
                    )');
            })
            ->leftJoin("hr_unit as u", "u.hr_unit_id", "s.hr_unit_id")
            ->leftJoin('cm_sales_contract_order as o', 'o.cm_sales_contract_amend_id', '=', 'a.id')
            ->join('mr_purchase_order as p', 'p.mr_order_entry_order_id', 'o.mr_order_entry_order_id')
            // ->leftJoin('mr_order_entry as ord', 'odr.order_id', 'o.mr_order_entry_order_id')
            ->leftJoin('mr_material_color as c', 'c.clr_id', 'p.clr_id')
            ->leftJoin('mr_style as st', 'st.stl_id', 'o.stl_id')
            ->leftJoin('mr_garment_type as g', 'g.gmt_id', 'st.gmt_id')
            ->leftJoin('mr_country as cn', 'cn.cnt_id', 'p.po_delivery_country')
            ->where('s.id', $contract)
            ->select('s.lc_contract_no', 
                's.ref_contract_no', 
                DB::raw("DATE_FORMAT(s.contract_issue_date, '%d/%m/%Y') AS contract_issue_date"), 
                's.lsd', 
                's.close_date', 
                DB::raw("DATE_FORMAT(s.apparel_issue_date, '%d/%m/%Y') AS apparel_issue_date"), 
                's.lsa_status',
                'a.id as amendment_id',
                'a.contract_qty as amendment_contract_qty',
                'a.contract_value as amendment_contract_value',
                'a.*', 
                'o.*', 
                'u.hr_unit_name', 
                'u.hr_unit_address', 
                'st.stl_product_name', 
                'g.gmt_name', 
                'p.po_no', 
                DB::raw("CASE WHEN p.po_no IS NOT NULL THEN p.po_no ELSE 'TBA' END as po_no"),
                'p.po_qty', 
                DB::raw("CASE WHEN p.po_no IS NOT NULL THEN p.po_qty ELSE o.order_qty END as qty"),
                'p.po_ex_fty', 
                DB::raw("CASE WHEN p.po_no IS NOT NULL THEN p.po_ex_fty ELSE o.order_exfactory_date END as ex_factory_date"),
                'p.selling_fob', 
                DB::raw("CASE WHEN p.po_no IS NOT NULL THEN p.selling_fob ELSE o.order_fob END as fob"),
                'p.ship_mode',
                DB::raw("COALESCE(NULLIF(TRIM(p.others), ''), 0) + 0  as other_price"),
                'c.clr_name', 
                'c.clr_addt_name', DB::raw("CASE WHEN cn.cnt_name IS NOT NULL THEN cn.cnt_name ELSE 'TBA' END as cnt_name"), DB::raw("CASE WHEN cn.cnt_code IS NOT NULL THEN cn.cnt_code ELSE 'TBA' END as cnt_code"),
                's.hs_code',
                'st.stl_no'
            )
            ->get();

        $hsCodeString = $salesContract->first()->hs_code;  // Your value from database or variable

        $hsCodeId = is_array($decoded = json_decode($hsCodeString)) 
            ? array_map('intval', $decoded)
            : array_map('intval', array_filter(explode(',', str_replace(['[', ']', '"', "'", ' '], '', $hsCodeString))));

        $hsCode = implode(', ', DB::table("mbmcomm.garment_hs_code")->select('hs_code')->whereIn('id', $hsCodeId)->pluck('hs_code')->toArray());
        
        $salesContract = $salesContract->map(function ($item) use ($hsCode) {
            $item->hs_code = $hsCode;

            return $item;
        });

        $garments = implode(', ', null_clean_array($salesContract->pluck('gmt_name')->unique()->toArray()));

        $data = [
            'amend_no' => $salesContract->first()->amend_no,
            'sales_contract' => $salesContract->first()->lc_contract_no,
            'ref_contract' => $salesContract->first()->ref_contract_no,
            'contract_issue_date' => $salesContract->first()->contract_issue_date,
            'apparel_issue_date' => $salesContract->first()->apparel_issue_date,
            'last_shipment_date' => $salesContract->first()->lsd,
            'expire_date' => $salesContract->first()->close_date,
            'lsa_status' => $salesContract->first()->lsa_status,
            'garments' => $garments,
            'unit' => [
                'name' => $salesContract->first()->hr_unit_name, 
                'address' => $salesContract->first()->hr_unit_address
            ],
            'details' => $salesContract->groupBy('lc_contract_no')->first(),
            'ship_modes' => implode('/', $salesContract->pluck('ship_mode')->map(function($item) {
                if (strlen($item) > 0) {
                    return Str::upper($item);
                } else {
                    return false;
                }
                
            })->filter()->unique()->toArray()),
            'num_to_word' => function ($num) {
                return convert_number_to_words($num, 'USD');
            },
        ];

        // return view('merch.salescontract.orbico.pdf', compact('data'));
        $pdf = PDF::loadView('merch.salescontract.orbico.pdf', compact('data'))
                ->setPaper('A4', 'portrait');
        if (request()->has('lsa') && request()->lsa == 1) {
            $pdf = PDF::loadView('merch.salescontract.orbico.lsa_pdf', compact('data'))
                ->setPaper('A4', 'portrait');
        }
        $dompdf = $pdf->getDomPDF();
        $dompdf->set_option('enable_php', true);
        $pdf->render();
        $canvas = $dompdf->getCanvas();
        $canvas->page_text(512, 820, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 9, [0,0,0]);

        return $pdf->stream('sales_contract' . $salesContract->first()->lc_contract_no . '.pdf');
    }

    public function downloadLiv($contract)
    {
        $salesContract = DB::table('cm_sales_contract as s')
            ->leftJoin('cm_sales_contract_amend as a', function ($join) {
                $join->on('a.cm_sales_contract_id', '=', 's.id')
                    ->whereRaw('a.amend_no = (
                        SELECT MAX(a2.amend_no)
                        FROM cm_sales_contract_amend a2
                        WHERE a2.cm_sales_contract_id = s.id
                    )');
            })
            ->leftJoin("hr_unit as u", "u.hr_unit_id", "s.hr_unit_id")
            ->leftJoin('cm_sales_contract_order as o', 'o.cm_sales_contract_amend_id', '=', 'a.id')
            ->join('mr_purchase_order as p', 'p.mr_order_entry_order_id', 'o.mr_order_entry_order_id')
            // ->leftJoin('mr_order_entry as ord', 'odr.order_id', 'o.mr_order_entry_order_id')
            ->leftJoin('mr_material_color as c', 'c.clr_id', 'p.clr_id')
            ->leftJoin('mr_style as st', 'st.stl_id', 'o.stl_id')
            ->leftJoin('mr_garment_type as g', 'g.gmt_id', 'st.gmt_id')
            ->leftJoin('mr_country as cn', 'cn.cnt_id', 'p.po_delivery_country')
            ->where('s.id', $contract)
            ->select('s.lc_contract_no', 
                's.ref_contract_no', 
                DB::raw("DATE_FORMAT(s.contract_issue_date, '%d/%m/%Y') AS contract_issue_date"), 
                's.lsd', 
                's.close_date', 
                DB::raw("DATE_FORMAT(s.apparel_issue_date, '%d/%m/%Y') AS apparel_issue_date"), 
                's.lsa_status',
                'a.id as amendment_id',
                'a.contract_qty as amendment_contract_qty',
                'a.contract_value as amendment_contract_value',
                'a.*', 
                'o.*', 
                'u.hr_unit_name', 
                'u.hr_unit_address', 
                'st.stl_product_name', 
                'g.gmt_name', 
                'p.po_no', 
                'p.ref_po_no', 
                DB::raw("CASE WHEN p.po_no IS NOT NULL THEN p.po_no ELSE 'TBA' END as po_no"),
                'p.po_qty', 
                DB::raw("CASE WHEN p.po_no IS NOT NULL THEN p.po_qty ELSE o.order_qty END as qty"),
                'p.po_ex_fty', 
                DB::raw("CASE WHEN p.po_no IS NOT NULL THEN p.po_ex_fty ELSE o.order_exfactory_date END as ex_factory_date"),
                'p.selling_fob', 
                DB::raw("CASE WHEN p.po_no IS NOT NULL THEN p.selling_fob ELSE o.order_fob END as fob"),
                'p.ship_mode',
                DB::raw("COALESCE(NULLIF(TRIM(p.others), ''), 0) + 0  as other_price"),
                'c.clr_name', 
                'c.clr_addt_name', DB::raw("CASE WHEN cn.cnt_name IS NOT NULL THEN cn.cnt_name ELSE 'TBA' END as cnt_name"), DB::raw("CASE WHEN cn.cnt_code IS NOT NULL THEN cn.cnt_code ELSE 'TBA' END as cnt_code"),
                's.hs_code',
                'st.stl_no'
            )
            ->get();

        $hsCodeString = $salesContract->first()->hs_code;  // Your value from database or variable

        $hsCodeId = is_array($decoded = json_decode($hsCodeString)) 
            ? array_map('intval', $decoded)
            : array_map('intval', array_filter(explode(',', str_replace(['[', ']', '"', "'", ' '], '', $hsCodeString))));

        $hsCode = implode(', ', DB::table("mbmcomm.garment_hs_code")->select('hs_code')->whereIn('id', $hsCodeId)->pluck('hs_code')->toArray());
        
        $salesContract = $salesContract->map(function ($item) use ($hsCode) {
            $item->hs_code = $hsCode;

            return $item;
        });

        $garments = implode(', ', null_clean_array($salesContract->pluck('gmt_name')->unique()->toArray()));

        $data = [
            'amend_no' => $salesContract->first()->amend_no,
            'sales_contract' => $salesContract->first()->lc_contract_no,
            'ref_contract' => $salesContract->first()->ref_contract_no,
            'contract_issue_date' => $salesContract->first()->contract_issue_date,
            'apparel_issue_date' => $salesContract->first()->apparel_issue_date,
            'last_shipment_date' => $salesContract->first()->lsd,
            'expire_date' => $salesContract->first()->close_date,
            'lsa_status' => $salesContract->first()->lsa_status,
            'garments' => $garments,
            'unit' => [
                'name' => $salesContract->first()->hr_unit_name, 
                'address' => $salesContract->first()->hr_unit_address
            ],
            'details' => $salesContract->groupBy('lc_contract_no')->first(),
            'ship_modes' => implode('/', $salesContract->pluck('ship_mode')->map(function($item) {
                if (strlen($item) > 0) {
                    return Str::upper($item);
                } else {
                    return false;
                }
                
            })->filter()->unique()->toArray()),
            'num_to_word' => function ($num) {
                return convert_number_to_words($num, 'USD');
            },
        ];

        // return view('merch.salescontract.liverpool.pdf', compact('data'));
        $pdf = PDF::loadView('merch.salescontract.liverpool.pdf', compact('data'))
                ->setPaper('A4', 'portrait');
        if (request()->has('lsa') && request()->lsa == 1) {
            $pdf = PDF::loadView('merch.salescontract.liverpool.lsa_pdf', compact('data'))
                ->setPaper('A4', 'portrait');
        }
        $dompdf = $pdf->getDomPDF();
        $dompdf->set_option('enable_php', true);
        $pdf->render();
        $canvas = $dompdf->getCanvas();
        $canvas->page_text(512, 820, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 9, [0,0,0]);

        return $pdf->stream('sales_contract' . $salesContract->first()->lc_contract_no . '.pdf');
    }

    public function downloadLucky(Request $request, $contract)
    {
        $salesContract = DB::table('cm_sales_contract as s')
            ->leftJoin('cm_sales_contract_amend as a', function ($join) {
                $join->on('a.cm_sales_contract_id', '=', 's.id')
                    ->whereRaw('a.amend_no = (
                        SELECT MAX(a2.amend_no)
                        FROM cm_sales_contract_amend a2
                        WHERE a2.cm_sales_contract_id = s.id
                    )');
            })
            ->leftJoin("hr_unit as u", "u.hr_unit_id", "s.hr_unit_id")
            ->leftJoin('cm_sales_contract_order as o', 'o.cm_sales_contract_amend_id', '=', 'a.id')
            // ->join('mr_purchase_order as p', 'p.mr_order_entry_order_id', 'o.mr_order_entry_order_id')
            // ->leftJoin('mr_order_entry as ord', 'odr.order_id', 'o.mr_order_entry_order_id')
            // ->leftJoin('mr_material_color as c', 'c.clr_id', 'p.clr_id')
            ->leftJoin('mr_style as st', 'st.stl_id', 'o.stl_id')
            ->leftJoin('mr_garment_type as g', 'g.gmt_id', 'st.gmt_id')
            // ->leftJoin('mr_country as cn', 'cn.cnt_id', 'p.po_delivery_country')
            ->where('s.id', $contract)
            ->select('s.lc_contract_no', 
                's.ref_contract_no', 
                DB::raw("DATE_FORMAT(s.contract_issue_date, '%d/%m/%Y') AS contract_issue_date"), 
                's.lsd', 
                's.close_date', 
                DB::raw("DATE_FORMAT(s.apparel_issue_date, '%d/%m/%Y') AS apparel_issue_date"), 
                's.lsa_status',
                'a.id as amendment_id',
                'a.contract_qty as amendment_contract_qty',
                'a.contract_value as amendment_contract_value',
                'a.*', 
                'o.*', 
                'u.hr_unit_name', 
                'u.hr_unit_address', 
                'u.hr_unit_logo', 
                'st.stl_product_name', 
                'g.gmt_name', 
                // 'p.po_no', 
                // DB::raw("CASE WHEN p.po_no IS NOT NULL THEN p.po_no ELSE 'TBA' END as po_no"),
                // 'p.po_qty', 
                DB::raw("o.order_qty as qty"),
                // 'p.po_ex_fty', 
                DB::raw("o.order_exfactory_date as ex_factory_date"),
                // 'p.selling_fob', 
                DB::raw("o.order_fob as fob"),
                DB::raw("'SEA/AIR' as ship_mode"),
                // 'p.ship_mode',
                // DB::raw("COALESCE(NULLIF(TRIM(p.others), ''), 0) + 0  as other_price"),
                // 'c.clr_name', 
                // 'c.clr_addt_name', 
                DB::raw("'United States' as cnt_name"), 
                DB::raw("'USA' as cnt_code"),
                's.hs_code',
                'st.stl_no',
                'st.stl_description',
                'st.stl_garment_description'
            )
            ->get();

        // dd($salesContract);

        $hsCodeString = $salesContract->first()->hs_code;  // Your value from database or variable

        $hsCodeId = is_array($decoded = json_decode($hsCodeString)) 
            ? array_map('intval', $decoded)
            : array_map('intval', array_filter(explode(',', str_replace(['[', ']', '"', "'", ' '], '', $hsCodeString))));

        $hsCode = implode(', ', DB::table("mbmcomm.garment_hs_code")->select('hs_code')->whereIn('id', $hsCodeId)->pluck('hs_code')->toArray());
        
        $salesContract = $salesContract->map(function ($item) use ($hsCode) {
            $item->hs_code = $hsCode;

            return $item;
        });

        $garments = implode(', ', null_clean_array($salesContract->pluck('gmt_name')->unique()->toArray()));

        $data = [
            'amend_no' => $salesContract->first()->amend_no,
            'sales_contract' => $salesContract->first()->lc_contract_no,
            'ref_contract' => $salesContract->first()->ref_contract_no,
            'contract_issue_date' => $salesContract->first()->contract_issue_date,
            'last_amend_date' => $salesContract->first()->elc_amend_date,
            'apparel_issue_date' => $salesContract->first()->apparel_issue_date,
            'last_shipment_date' => $salesContract->first()->lsd,
            'expire_date' => $salesContract->first()->close_date,
            'lsa_status' => $salesContract->first()->lsa_status,
            'garments' => $garments,
            'hs_code' => $hsCode,
            'unit' => [
                'name' => $salesContract->first()->hr_unit_name, 
                'address' => $salesContract->first()->hr_unit_address, 
                'logo' => $salesContract->first()->hr_unit_logo
            ],
            'details' => $salesContract->groupBy('lc_contract_no')->first(),
            'ship_modes' => implode('/', $salesContract->pluck('ship_mode')->map(function($item) {
                if (strlen($item) > 0) {
                    return Str::upper($item);
                } else {
                    return false;
                }
                
            })->filter()->unique()->toArray()),
            'num_to_word' => function ($num) {
                return convert_number_to_words($num, 'USD');
            },
        ];

        // dd($data);

        // return view('merch.salescontract.lucky.lsa_pdf', compact('data'));
        $pdf = PDF::loadView('merch.salescontract.lucky.pdf', compact('data'))
                ->setPaper('A4', 'portrait');
        if (request()->has('gsl') && request()->gsl == 1) {
            $pdf = PDF::loadView('merch.salescontract.lucky.lsa_pdf', compact('data'))
                ->setPaper('A4', 'portrait');
        }
        $dompdf = $pdf->getDomPDF();
        $dompdf->set_option('enable_php', true);
        $pdf->render();
        $canvas = $dompdf->getCanvas();
        $canvas->page_text(512, 820, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 9, [0,0,0]);

        return $pdf->stream('sales_contract' . $salesContract->first()->lc_contract_no . '.pdf');
    }
}
