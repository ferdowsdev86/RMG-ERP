<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StoreInventory\StoreInventoryRequisition;
use App\Models\StoreInventory\StoreInventoryRequisitionDetails;
use App\User;
use DB, Validator;

class RequisitionsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data["buyerList"] = DB::table("mr_buyer")
            ->select("b_id", "b_shortname")
            ->get();
        $data["uomList"] = DB::table("uom")
            ->select("id", "measurement_name", "measurement_short_name")
            ->get();
        $data["unitList"] = DB::table("hr_unit")
            ->select("hr_unit_id", "hr_unit_short_name")
            ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
            ->whereIn('hr_unit_id', [1,2,3,8])
            ->get();
        $unitIds = array_column($data["unitList"]->toArray(), 'hr_unit_id');
        $data['unit_id'] = '';
        $data['buyer_id'] = '';
        if(in_array(1, $unitIds)){
            $data['unit_id'] = '1';
            $data['buyer_id'] = '68';
        }elseif(in_array(2, $unitIds)){
            $data['unit_id'] = '2';
        }elseif(in_array(3, $unitIds)){
            $data['unit_id'] = '3';
        }elseif(in_array(8, $unitIds)){
            $data['unit_id'] = '8';
        }
        $data['current_date'] = date('Y-m-d');
        return view('production.requisition.create', compact("data"));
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
        $validator = Validator::make($request->all(), [
            'requisition_date' => 'required',
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'] = $message;
                return $result;
            }
        }
        $getItem = item_by_id();
        // dd($request->all());
        DB::beginTransaction();
        try {
            $requisition_no = StoreInventoryRequisition::generateRequisitionNo(10);
            // $requisition_no = StoreInventoryRequisition::generateRequisitionNo(10);
            $requisition = StoreInventoryRequisition::create(collect($request->all())->only(['style_id','order_id','unit_id', 'buyer_id','remarks'])->merge([
                'requisition_no' => $requisition_no,
                'requisition_date' => $request->requisition_date,
                'item_type' => $request->type,
                'requisition_type' => $request->requisition_type,
                'created_by' => auth()->user()->id,
                'status' => 0,
                'delivery_status' => 0
            ])->all());
            
            // get issue details
            $inv_details = [];
            $details = [];
            $totalReqQty = 0;
            foreach ($request->items as $items) {
                foreach ($items['values'] as $key => $value) {
                    if($request->requisition_type == 2){
                        $reqGarment = collect($value['shrinkage_width'])->sum('qty')??0;
                    }else{
                        $reqGarment = collect($value['shrinkage_width'])->sum('pcs')??0;
                    }
                    
                    if($reqGarment > 0){
                        // $avaQty = (float)$value['qty'] + (float)$value['stock'];
                        // $totalReqQty += $reqGarment;
                        $reqItem = collect($value)->only([
                            "item_id", "uom_id","clr_id", 'art_id', 'size_id','shade_id', 'size_length', 'tex_id','tape_id', 'cutting_percentage' 
                        ])->merge([
                            'requisition_id' => $requisition->id,
                            'unit_consumption' => $value['pi_consumption'],
                            'garment_qty' => $value['order_qty']??$request->order['order_qty'],
                            // 'available_qty' => $avaQty,
                            'stock_id' => $value['id'],
                            'created_by' => auth()->user()->id
                        ])->all();
                        foreach ($value['shrinkage_width'] as $key => $shrinkWid) {
                            $reqItem['shrinkage'] = $shrinkWid['shrinkage'];
                            $reqItem['width'] = $shrinkWid['width'];
                            $reqItem['shade'] = null;
                            if($request->requisition_type == 4){
                                foreach ($shrinkWid['shade_data'] as $key => $shade) {
                                    if((int)$shade['pcs'] > 0){
                                        $totalReqQty += $shade['pcs'];
                                        $reqItem['shade'] = $shade['shade_name'];
                                        $reqItem['qty'] = $shade['pcs'];
                                        $reqItem['total_require_qty'] = $shade['pcs'];
                                        $reqItem['available_qty'] = $shade['total_roll']??0;
                                        $reqItem['qty_seg'] = json_encode([]);
                                        $details[] = $reqItem;
                                    }  
                                }
                            }elseif($request->requisition_type == 3){
                                if((int)$shrinkWid['pcs'] > 0){
                                    $totalReqQty += $shrinkWid['pcs'];
                                    $reqItem['qty'] = $shrinkWid['pcs'];
                                    $reqItem['total_require_qty'] = $shrinkWid['pcs'];
                                    $reqItem['available_qty'] = $shade['no_of_roll']??0;
                                    $reqItem['qty_seg'] = json_encode([]);
                                    $details[] = $reqItem;
                                }
                            }else{
                                if((float)$shrinkWid['qty'] > 0){
                                    $totalReqQty += $shrinkWid['qty'];
                                    $reqItem['qty'] = $shrinkWid['qty'];
                                    $reqItem['total_require_qty'] = $shrinkWid['qty'];
                                    $reqItem['available_qty'] = $shrinkWid['available_qty']??0;
                                    $reqItem['qty_seg'] = json_encode(collect($shrinkWid['data'])->where('checked', true));
                                    $details[] = $reqItem;
                                }
                            }
                            
                        }
                    }
                }
            }
            // dd($details);
            if($totalReqQty > 0){
                StoreInventoryRequisition::where('id', $requisition->id)->update(['requisition_qty'=>$totalReqQty]);
            }
            // requisition details insert
            if(count($details) > 0){
                $chunk = collect($details)->chunk(10);
                foreach ($chunk as $key => $n) {
                    DB::table('mbm_store_inventory.st_requisition_details')->insertOrIgnore(collect($n)->toArray());
                }
            }
            
            DB::commit();
            $data['type'] = 'success';
            $data['url'] = url("/store_inventory/requisition/requisition-operation/$requisition->id?send=requisition");
            $data['message'] = 'Successfully requisition created';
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
}
