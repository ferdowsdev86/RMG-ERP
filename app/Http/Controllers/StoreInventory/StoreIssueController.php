<?php

namespace App\Http\Controllers\StoreInventory;

use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Support\Collection;
use App\Models\StoreInventory\StoreInventoryRequisition;
use App\Models\StoreInventory\StoreInventoryRequisitionDetails;
use App\Models\StoreInventory\StoreInventoryIssue;
use DB;
use App\User;
use Illuminate\Http\Request;

class StoreIssueController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    public function issue()
    {
        //
        $getRequisition = [];

        return view('store_inventory.issue.list',compact('getRequisition'));
    }

    public function issueList()
    {
        //
        $buyer = buyer_by_id();

        $getRequisition = DB::table('mbm_store_inventory.st_issue as i')
        ->leftJoin('mbm_store_inventory.st_requisition as r','i.requisition_id', 'r.id')
        ->leftJoin('mr_style as s', 'r.style_id', 's.stl_id')
        ->leftJoin('mr_order_entry as o', 'r.order_id', 'o.order_id')
        ->select('r.*','i.issue_no','s.stl_no', 'o.order_code','i.id as i_id')
        ->get();
            
        $itemCat = item_category_by_id();
        $user = DB::table('users')->pluck('name', 'id');

        $getRequisition = collect($getRequisition)
            ->map(function($q)use($buyer, $itemCat, $user){
                $q->buyer_name = $buyer[$q->buyer_id]->b_shortname??'';
                $q->item_category = $itemCat[$q->item_type]->mcat_name??'';
                $q->approval_name = $user[$q->approve_by]??'';
                return $q;
            });

        $perPage = $request->itemsPerPage??10;
        // dd($getRequisition);
        return (new Collection($getRequisition))->paginate($perPage);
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

            //
            try {
                $uom = uom_by_id();
                $unit = unit_authorization_by_id();
                $item = store_item_by_id();
                $color = material_color_by_id();
                $department = department_by_id();
    
                $requisition = StoreInventoryRequisition::with('details')->findOrFail($id);
    
    
                $unit_id_get= DB::table("mr_order_entry as me")->select(
                    "me.*")
                    ->where('order_id',$requisition->order_id)
                ->first();
    
                $po_get= DB::table("mr_purchase_order as mp")->select(
                    "mp.*")
                ->where('po_id',$requisition->po_id)
                ->first();
    
                $style_get= DB::table("mr_style as ms")->select(
                    "ms.*")
                ->where('stl_id',$requisition->style_id)
                ->first();
    
                $buyer_get= DB::table("mr_buyer as mb")->select(
                    "mb.*")
                ->where('b_id',$requisition->buyer_id)
                ->first();
    
                $user = DB::table("users")
                    ->leftJoin(
                        "mbm_store.issue as issue",
                        "users.id",
                        "=",
                        "issue.created_by"
                    )
                    ->leftJoin(
                        "hr_as_basic_info",
                        "users.associate_id",
                        "=",
                        "hr_as_basic_info.associate_id"
                    )
                    ->leftJoin(
                        "hr_designation",
                        "hr_as_basic_info.as_designation_id",
                        "=",
                        "hr_designation.hr_designation_id"
                    )
                    ->leftJoin(
                        "hr_department",
                        "hr_as_basic_info.as_department_id",
                        "=",
                        "hr_department.hr_department_id"
                    )
                    ->select(
                        "users.id as id",
                        "users.name as name",
                        "hr_designation.hr_designation_name as designation_name",
                        "hr_department.hr_department_name as department_name",
                        "issue.requisition_id as issue_requisition_id"
                    )
                    ->get();
                    $user =collect($user);
                    $requisition->issued_by=$user->where('issue_requisition_id', $id)->first();
                    $requisition->created_by=$user->where('id', $requisition->created_by)->first();
                    $requisition->approve_by=$user->where('id', $requisition->approve_by)->first();
                    $requisition->unit_name = $unit[$unit_id_get->unit_id]['hr_unit_name']??'';
                    $requisition->unit_logo = $unit[$unit_id_get->unit_id]['hr_unit_logo']??'';
                    $requisition->unit_address = $unit[$unit_id_get->unit_id]['hr_unit_address']??'';
                    $requisition->unit_telephone = $unit[$unit_id_get->unit_id]['hr_unit_telephone']??'';
                    $requisition->po_no = $po_get->po_no??'';
                    $requisition->style_no = $style_get->stl_no??'';
                    $requisition->buyer_name = $buyer_get->b_shortname??'';
    
                    // $requisition->department_name = $department[$requisition->department_id]['hr_department_name']??'';
    
                $details = collect($requisition->details)->map(function ($q) use (
                    $uom,
                    $item,
                    $color
    
                ) {
                    $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
                    $q->item_name = $item[$q->item_id]->item_name??'';
                    $q->color_name = $color[$q->clr_id]->clr_name??'';
                    return $q;
    
                    return $q;
                });
    
           
    
                return view(
                    "store_inventory.requisition_view",
                    compact("requisition")
                );
            } catch (\Exception $e) {
                $data["message"] = $e->getMessage();
                return response($data);
            }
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
        try {
            $uom = uom_by_id();
            $unit = unit_authorization_by_id();
            $item = store_item_by_id();
            $color = material_color_by_id();
            $department = department_by_id();
            $tapeColor = tape_color_by_id();
            $getShade =thread_shade_by_id();
            $size = size_by_id();


             $issue = StoreInventoryIssue::with('details','requisition')->findOrFail($id);
          
            $po_get= DB::table("mr_purchase_order as mp")->select(
                "mp.*")
            ->where('po_id',$issue->po_id)
            ->first();

           
            $buyer_get= DB::table("mr_buyer as mb")->select(
                "mb.*")
            ->where('b_id',$issue->buyer_id)
            ->first();

            $user = DB::table("users")
                ->leftJoin(
                    "mbm_store.issue as issue",
                    "users.id",
                    "=",
                    "issue.created_by"
                )
                ->leftJoin(
                    "hr_as_basic_info",
                    "users.associate_id",
                    "=",
                    "hr_as_basic_info.associate_id"
                )
                ->leftJoin(
                    "hr_designation",
                    "hr_as_basic_info.as_designation_id",
                    "=",
                    "hr_designation.hr_designation_id"
                )
                ->leftJoin(
                    "hr_department",
                    "hr_as_basic_info.as_department_id",
                    "=",
                    "hr_department.hr_department_id"
                )
                ->select(
                    "users.id as id",
                    "users.name as name",
                    "hr_designation.hr_designation_name as designation_name",
                    "hr_department.hr_department_name as department_name",
                    "issue.requisition_id as issue_requisition_id"
                )
                ->get();
                $user =collect($user);
                $issue->issued_by=$user->where('issue_requisition_id', $id)->first();
                $issue->created_by=$user->where('id', $issue->created_by)->first();
                $issue->approve_by=$user->where('id', $issue->approve_by)->first();
              
                $issue->buyer_name = $buyer_get->b_shortname??'';



               // dd($requisitionDetails);

                // $requisition->department_name = $department[$requisition->department_id]['hr_department_name']??'';

            $details = collect($issue->details)->map(function ($q) use (
                $uom,
                $item,
                $color,
                $tapeColor,
                $getShade
              
            ) {

                $requisitionDetails= StoreInventoryRequisitionDetails::where('id', $q->requisition_details_id)->first();
                
               
                $q->item_name = $item[$requisitionDetails->item_id]->item_name??'';
                $q->color_name = $color[$requisitionDetails->clr_id]->clr_name??'';
                $q->order_qty = $requisitionDetails->garment_qty??'';
                $q->issue_req_qty = $q->req_qty??'';
                $q->total_issue_qty = $q->qty??'';
                $q->available_qty = $requisitionDetails->available_qty??'';
                $q->total_qty = $requisitionDetails->qty??'';
                $q->today_issue = $q->qty??'';
                $q->roll_qty = count(json_decode($q->qty_seg))??'';
                $q->shade_name = $getShade[$requisitionDetails->shade_id]->shade_name??'';
                $q->tape_color = $tapeColor[$requisitionDetails->tape_id]->tape_color??'';
                $q->size_length = $requisitionDetails->size_length??'';
                $q->remarks = $requisitionDetails->remarks??'';
                return $q;
            });

            return view(
                "store_inventory.issue_view",
                compact("issue")
            );
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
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

    public function issuePending($value='')
    {
        $getRequisition = [];
        return view('store_inventory.issue.pending-list',compact('getRequisition'));
    }

    public function issuePendingList(Request $request)
    {
        $buyer = buyer_by_id();
        $getRequisition = DB::table('mbm_store_inventory.st_requisition as r')
            ->select('r.*', 's.stl_no', 'o.order_code')
            ->where('r.delivery_status', '!=', 1)
            ->leftJoin('mr_style as s', 'r.style_id', 's.stl_id')
            ->leftJoin('mr_order_entry as o', 'r.order_id', 'o.order_id')
            ->get();
        $itemCat = item_category_by_id();
        $user = DB::table('users')->pluck('name', 'id');
        $getRequisition = collect($getRequisition)
            ->map(function($q)use($buyer, $itemCat, $user){
                $q->buyer_name = $buyer[$q->buyer_id]->b_shortname??'';
                $q->item_category = $itemCat[$q->item_type]->mcat_name??'';
                $q->approval_name = $user[$q->approve_by]??'';
                return $q;
            });
        $perPage = $request->itemsPerPage??10;
        // dd($getRequisition);
        return (new Collection($getRequisition))->paginate($perPage);
    }

    public function pendingView($id)
    {
        try {
            $requisition = DB::table('mbm_store_inventory.st_requisition as r')
                ->select('r.*', 's.stl_no', 'o.order_code')
                ->leftJoin('mr_buyer as b', 'r.buyer_id', 'b.b_id')
                ->leftJoin('mr_style as s', 'r.style_id', 's.stl_id')
                ->leftJoin('mr_order_entry as o', 'r.order_id', 'o.order_id')
                ->leftJoin('hr_unit as u', 'o.unit_id', 'u.hr_unit_id')
                ->where([['r.id', $id],['r.delivery_status','<>',1]])
                ->first();

            $requisition->details = DB::table('mbm_store_inventory.st_requisition_details as rd')
                ->leftJoin('mbm_store_inventory.st_requisition as r', 'rd.requisition_id', 'r.id')
                ->leftJoin('mr_cat_item as i', 'rd.item_id', 'i.id')
                ->leftJoin('mr_cat_item as i', 'rd.item_id', 'i.id')
                ->leftJoin('mr_cat_item as i', 'rd.item_id', 'i.id')
                ->leftJoin('mr_cat_item as i', 'rd.item_id', 'i.id')
                ->leftJoin('mr_cat_item as i', 'rd.item_id', 'i.id')
                ->leftJoin('mr_cat_item as i', 'rd.item_id', 'i.id')
                ->where('requisition_id', $requisition->id)
                ->get();
            return view('store_inventory.issue.pending', compact('requisition'));
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return back();
        }
    }
}
