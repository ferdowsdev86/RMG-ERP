<?php

namespace App\Http\Controllers\StoreInventory;

use App\Http\Controllers\Controller;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\StoreInventoryRequisition;
use App\Services\Common\CommonService;
use App\Support\Collection;
use App\User;
use DB;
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
        $getRequisition = DB::table('mbm_store_inventory.st_requisition as r')
            ->select('r.*', 's.stl_no', 'o.order_code')
            ->where('r.delivery_status', '=', 1)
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
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $issueNo = date('ymdHs').rand(0,100);
            // 
            $issue = [
                'requisition_id' => $request->id,
                'issue_no' => $issueNo,
                'type' => $request->item_type,
                'po_no' => $request->po_no,
                'order_no' => $request->order_code,
                'style_no' => $request->stl_no,
                'buyer_id' => $request->buyer_id,
                'po_id' => $request->po_id,
                'created_by' => auth()->user()->id
            ];
            // dd($request->all());
            $issueId = DB::table('mbm_store_inventory.st_issue')->insertGetId($issue);
            //
            $details = [];
            foreach ($request->details as $value) {
                if($value['item_name'] == 'Zipper' || $value['item_name'] == 'Hidden Zipper'){
                    // stock get / update
                    $stock = DB::table('mbm_store_inventory.st_stocks')
                        ->where('order_id', $value['order_id'])
                        ->where('item_id', $value['item_id'])
                        ->where('clr_id', $value['clr_id'])
                        ->where('size_length', $value['size_length'])
                        ->where('tape_id', $value['tape_id'])
                        ->first();
                    // st inventory update
                    $getStInv = DB::table('mbm_store_inventory.st_inventory')
                        ->where('order_id', $value['order_id'])
                        ->where('item_id', $value['item_id'])
                        ->where('clr_id', $value['clr_id'])
                        ->where('size_length', $value['size_length'])
                        ->where('tape_id', $value['tape_id'])
                        ->where('remaining_qty', '>', 0)
                        ->orderBy('id', 'desc')
                        ->get();
                    $reQty = $value['qty'];
                    $qty_inv_seg = [];
                    foreach ($getStInv as $inv) {
                        if($reQty > 0){
                            $remainQty = 0;
                            if((float)$inv->remaining_qty >= (float)$reQty){
                                $remainQty = (float)$inv->remaining_qty - (float)$reQty;
                                $reQty = 0;
                                $qty_inv_seg[] = $inv;
                            }else{
                                $reQty = (float)$reQty - (float)$inv->remaining_qty;
                                $remainQty = 0;
                                $qty_inv_seg[] = $inv;
                            }
                            DB::table('mbm_store_inventory.st_inventory')
                            ->where('id', $inv->id)
                            ->update(['remaining_qty' => $remainQty]);
                            if($reQty == 0){
                                break;
                            }
                        }
                    }
                    
                }else{
                    $qty_inv_seg = $value['qty_inv_seg'];
                    // stock get / update
                    $stock = DB::table('mbm_store_inventory.st_stocks')
                        ->where('order_id', $value['order_id'])
                        ->where('item_id', $value['item_id'])
                        ->where('clr_id', $value['clr_id'])
                        ->where('item_type', $request->item_type)
                        ->first();
                    // st inventory update
                    foreach ($value['qty_inv_seg'] as $key => $inv) {
                        $stInv = StInventory::findOrFail($inv['id']);
                        $stInv->update(['remaining_qty' => 0]);
                    }
                }
                $issueDetails = [
                    'issue_id' => $issueId,
                    'order_id' => $value['order_id'],
                    'item_id' => $value['item_id'],
                    'uom_id' => $value['uom_id'],
                    'qty' => $value['qty'],
                    'req_qty' => $value['req_qty'],
                    'qty_seg' => json_encode($qty_inv_seg),
                    'requisition_details_id' => $value['id']
                ];
                $details[] = $issueDetails;
                
                if($stock != '' && $stock->qty >= $value['qty']){
                    $qty = $stock->qty - $value['qty'];
                    DB::table('mbm_store_inventory.st_stocks')->where('id', $stock->id)->update(['qty' => $qty]);
                }else{
                    DB::rollback();
                    $data['message'] = $value['item_name'].' - '.$value['qty'].' stock qty not found';
                    return $data;
                }
            }
            // st issue details 
            if(count($details) > 0){
                $chunk = collect($details)->chunk(10);
                foreach ($chunk as $key => $n) {        
                    DB::table('mbm_store_inventory.st_issue_details')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // requisition update
            DB::table('mbm_store_inventory.st_requisition')->where('id', $request->id)->update(['delivery_status'=>1]);

            DB::commit();
            $data['type'] = 'success';
            $data['url'] = url('/store_inventory/store-issue');
            $data['message'] = 'Successfully Issue';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return $data;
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
            $uom = uom_by_id();
            $item = item_by_id();
            $color = material_color_by_id();
            $buyer = buyer_by_id();
            $unit = unit_by_id();
            $tape_color = tape_color_by_id();

            $requisition = DB::table('mbm_store_inventory.st_requisition as r')
                ->select('r.*', 's.stl_no', 'o.order_code', 'o.unit_id')
                ->leftJoin('mr_style as s', 'r.style_id', 's.stl_id')
                ->leftJoin('mr_order_entry as o', 'r.order_id', 'o.order_id')
                ->where([['r.id', $id],['r.delivery_status','<>',1]])
                ->first();
            $requisition->buyer_name = $buyer[$requisition->buyer_id]->b_shortname??'';
            $requisition->unit_name = $unit[$requisition->unit_id]['hr_unit_name']??'';

            $details = DB::table('mbm_store_inventory.st_requisition_details')
                ->where('requisition_id', $requisition->id)
                ->get();
            
            $requisition->details = collect($details)->map(function($q)use($item, $color,$uom, $tape_color){
                $q->item_name = $item[$q->item_id]->item_name??'';
                $q->color_name = $color[$q->clr_id]->clr_name??'';
                $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
                $q->req_qty = $q->qty;
                // $q->qty = $q->depend_type != 1?$q->qty:0;
                $q->qty = 0;
                $q->qty_inv_seg = (array)[];
                $q->roll_count = 0;
                $q->tape_color_name = $q->tape_id != null?$tape_color[$q->tape_id]->tape_color:'';
                return $q;
            });
            return view('store_inventory.issue.pending', compact('requisition'));
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return back();
        }
    }

    public function getRoll(Request $request)
    {
        $input = $request->all();
        $data['type'] = 'error';
        try {
            $inv = StInventory::where('roll', $request->roll)->where('remaining_qty', '>', 0)->first();
            if($inv != null){
                $data['type'] = 'success';
                $data['value'] = $inv;
            }else{
                $data['message'] = 'No Quantity Found!';
            }
            return response()->json($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
    }
}
