<?php

namespace App\Http\Controllers\Merch\OthersOrder;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Notifications\Merch\NotifyWithEmail;
use App\Models\Commercial\SalesContract;
use App\Models\Commercial\SalesContractAmend;
use App\Models\Commercial\SalesContractOrder;
use App\Models\Merch\Style;
use App\User;
use DB;

class OthersOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $buyer = buyer_by_id();
        $unit = unit_by_id();
       
        // $data = DB::table('mr_foc as a')
        //     ->leftJoin('mr_style as b', 'a.style_id', 'b.stl_id')
        //     ->leftJoin('cm_sales_contract as c', 'a.cm_sales_contract_id', 'c.id')
        //     ->leftJoin('cm_file as d', 'c.file_no_id', 'd.id')
        //     ->leftJoin('mr_booking_masters as e', 'a.mr_booking_master_id', 'e.id')
        //     ->leftJoin('mr_order_entry as f', 'a.order_id', 'f.order_id')
        //     ->select('a.*', 'b.stl_no', 'c.lc_contract_no', 'd.file_no', 'e.mr_booking_id as booking_no', 'f.order_code')
        //     ->orderBy('id', 'desc')
        //     ->get();
        // collect($data)->map(function ($q) use ($buyer, $unit, $supplier, $import_foc) {
        //     $q->buyer_name = $buyer[$q->buyer_id]->b_name ?? null;
        //     $q->unit_name = $unit[$q->unit_id]['hr_unit_short_name'] ?? null;
        //     $q->supplier_name = $supplier[$q->supplier_id]->sup_name ?? null;
        //    
        //     return $q;
        // });

        $data = DB::table('mr_order_entry as oe')
            ->leftJoin('mr_style as b', 'oe.mr_style_stl_id', 'b.stl_id')
            ->select('oe.order_code','oe.mr_buyer_b_id','oe.unit_id','oe.order_qty','oe.order_delivery_date','oe.order_ref_no','oe.order_delivery_date', 'b.stl_no')
            ->orderBy('oe.order_id', 'desc')
            ->where('oe.order_type', 4)
            ->get();

        collect($data)->map(function ($q) use ($buyer, $unit) {
            $q->buyer_name = $buyer[$q->mr_buyer_b_id]->b_name ?? null;
            $q->unit_name = $unit[$q->unit_id]['hr_unit_short_name'] ?? null;
            return $q;
        });
      
       
        return view('merch.others_order.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try {
            $data['buyer'] = buyer_by_id();
            $data['unit'] = unit_by_id();
            $data['supplier'] = supplier_by_id();
            $data['items'] = item_by_id();
            $data['uom'] = uom_by_id();
            $data['color'] = material_color_by_id();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            $data['type'] = 'success';
            return $data;
        }
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $style = Style::where('stl_no', $request->stl_no)->where('mr_buyer_b_id', $request->buyer)->first();
            $item = DB::table('mr_cat_item')->whereIn('id', collect($request->items)->pluck('item_id'))->distinct()->get();
            if (!isset($style)) {
                $style = new Style();
                $style->stl_no = $request->stl_no;
                $style->mr_buyer_b_id = $request->buyer;
                $style->created_by = auth()->user()->id;
                $style->save();
                DB::table('mr_stl_bom_other_costing')->insert([
                    'mr_style_stl_id' => $style->stl_id,
                ]);
                foreach ($request->items as $item_value) {
                    DB::table('mr_stl_bom_n_costing')->insert([
                        'mr_style_stl_id' => $style->stl_id,
                        'mr_material_category_mcat_id' => $item->where('id', $item_value['item_id'])->first()->mcat_id ?? null,
                        'mr_cat_item_id' => $item_value['item_id'] ?? null,
                        'mr_supplier_sup_id' => $request->supplier ?? null,
                    ]);
                }
            }
            $order_data['b_id'] = $request->buyer;
            $order_code = make_order_number($order_data);

            $order_id = DB::table('mr_order_entry')->insertGetId([
                'order_code' => $order_code ?? null,
                'unit_id' => $request->unit ?? null,
                'mr_buyer_b_id' => $request->buyer ?? null,
                'mr_style_stl_id' => $style->stl_id ?? null,
                'order_type' => 4,
                'created_by' => auth()->user()->id,
            ]);
            DB::table('mr_order_bom_other_costing')->insert([
                'mr_style_stl_id' => $style->stl_id,
                'mr_order_entry_order_id' => $order_id,
            ]);
            $bookingID = rand(0, 10000) . date('ymd') . $request->supplier;
            // $booking_master_id = DB::table('mr_booking_masters')->insertGetId([
            //     'unit_id' => $request->unit ?? null,
            //     'mr_booking_id' => $bookingID ?? null,
            //     'mr_buyer_b_id' => $request->buyer ?? null,
            //     'mr_supplier_sup_id' => $request->supplier ?? null,
            //     'created_by' => auth()->user()->id,
            // ]);

            foreach ($request->items as $item_value) {
                $order_bom_costing_booking_id = DB::table('mr_order_bom_costing_booking')->insertGetId([
                    'mr_style_stl_id' => $style->stl_id,
                    'mr_material_category_mcat_id' => $item->where('id', $item_value['item_id'])->first()->mcat_id ?? null,
                    'mr_cat_item_id' => $item_value['item_id'] ?? null,
                    'order_id' => $order_id,
                    'uom' => $item_value['uom_id'],
                    // 'clr_id' => $item_value['color_id'],
                    // 'mr_article_id' => $item_value['article_id'],
                    // 'item_description' => $item_value['description'],
                    'mr_supplier_sup_id' => $request->supplier ?? null,
                ]);
                
               
             

                // DB::table('mr_booking')->insert([
                //     'mr_booking_id' => $bookingID,
                //     'mr_order_bom_costing_booking_id' => $order_bom_costing_booking_id,
                //     'mr_cat_item_mcat_id' => $item->where('id', $item_value['item_id'])->first()->mcat_id ?? null,
                //     'mr_cat_item_id' => $item_value['item_id'] ?? null,
                //     'qty' => $item_value['qty'] ?? null,
                //     'order_id' => $order_id,
                //     'mr_supplier_sup_id' => $request->supplier ?? null,
                // ]);
            }

            $sales_contract = SalesContract::where('lc_contract_no', $request->contract_no)->first();
           
           
            if (!isset($sales_contract)) {
                $sales_contract = new SalesContract();
                $sales_contract->mr_buyer_b_id = $request->buyer;
                $sales_contract->hr_unit_id = $request->unit;
                $sales_contract->contract_no_by = $request->contract_source;
                $sales_contract->lc_contract_no = $request->contract_no;
                $sales_contract->contract_issue_date = date('Y-m-d');
                $sales_contract->lc_contract_type = 'FOC';
                $sales_contract->created_by = auth()->user()->id;
                $sales_contract->save();

                $sales_contract_amend = new SalesContractAmend();
                $sales_contract_amend->amend_no = 0;
                $sales_contract_amend->elc_amend_date = date('Y-m-d');
                $sales_contract_amend->contract_qty = 0;
                $sales_contract_amend->cm_sales_contract_id = $sales_contract->id;
                $sales_contract_amend->created_by = auth()->user()->id;
                $sales_contract_amend->save();

                $sales_contract_order = new SalesContractOrder();
                $sales_contract_order->cm_sales_contract_id = $sales_contract->id;
                $sales_contract_order->mr_order_entry_order_id = $order_id;
                $sales_contract_order->cm_sales_contract_amend_id = $sales_contract_amend->id;
                $sales_contract_order->stl_id = $style->stl_id;
                $sales_contract_order->order_type = 4;
                $sales_contract_order->save();

            }
            else
            {
                if(!empty($sales_contract->id)){
                    $sales_contact_amend = DB::table('cm_sales_contract_amend')->where('cm_sales_contract_id',$sales_contract->id)->orderByDesc('amend_no')->first();
                    if($sales_contact_amend)
                    {
                        DB::table('cm_sales_contract_order')->insert([
                            'cm_sales_contract_id'=>$sales_contract->id,
                            'mr_order_entry_order_id' => $order_id,
                            'order_qty' => 0,
                            'stl_no' =>'',
                            'order_no' => '',
                            'order_fob' => 0,
                            'additional_cost' =>0,
                            'contract_fob' => 0,
                            'contract_value' => 0,
                            'cm_sales_contract_amend_id' => $sales_contact_amend->id,
                            'destination' => '',
                            'stl_id' => $style->stl_id,
                            'fabric_article_id' => '',
                            'fabric_art_name' => '',
                            'fabric_supplier_id' => '',
                            'fabric_supplier' => '',
                            'order_exfactory_date' => '',
                            'po_info' => '',
                            'stl_garment_description' => '',
                            'order_type'=> 4,
                        ]);
    
                    }
    
                }

            }


            // $foc_no = $this->autoCode();
            // $foc_id = DB::table('mr_foc')->insertGetId([
            //     'foc_no' => $foc_no,
            //     'courier_no' => $request->courier_no ?? null,
            //     'buyer_id' => $request->buyer,
            //     'supplier_id' => $request->supplier,
            //     'unit_id' => $request->unit,
            //     'style_id' => $style->stl_id,
            //     'cm_sales_contract_id' => $sales_contract->id,
            //     'mr_booking_master_id' => null,
            //     'order_id' =>  $order_id,
            //     'created_by' => auth()->user()->id,
            // ]);
            // foreach ($request->items as $item_value) {
            //     DB::table('mr_foc_item')->insert([
            //         'mr_foc_id' => $foc_id,
            //         'item_id' => $item_value['item_id'],
            //         'article_id' => $item_value['article_id'],
            //         'color_id' => $item_value['color_id'],
            //         'description' => $item_value['description'],
            //         'unit_price' => $item_value['unit_price'],
            //         'qty' => $item_value['qty'],
            //         'uom_id' => $item_value['uom_id'],
            //         'value' => $item_value['value'],
            //     ]);
            // }

            $data["btn_link"] = url("commercial/import/foc_entry_list");

            // $data["subject"] = "New FOC No. $foc_no";
            // $data['body'] = 'This is to inform you that a new FOC No. <b>"' . $foc_no . '"</b> has been created by <b>' . auth()->user()->name . '</b>.';
            // $users = User::permission("FOC Created Notification")->get();

            // if (!$users->isEmpty()) {
            //     foreach ($users as $user) {
            //         $user->notify(
            //             (new NotifyWithEmail($data))->delay(
            //                 now()->addSeconds(2)
            //             )
            //         );
            //     }
            // }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Others Order inserted';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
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

    public function get_style(Request $request)
    {
        try {
            $data['style'] = Style::where('mr_buyer_b_id', $request->buyer_id)->get();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            $data['type'] = 'success';
            return $data;
        }
    }
    public function get_article(Request $request)
    {
        try {
            $data['article'] = collect(article_by_id())->where('mr_supplier_sup_id', $request->supplier_id) ?? null;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            $data['type'] = 'success';
            return $data;
        }
    }
    public function get_sales_contract(Request $request)
    {
        try {
            $sales_contract = DB::table('cm_sales_contract')->where('mr_buyer_b_id', $request->buyer_id)->where('hr_unit_id', $request->unit_id)->get();
            $data['sales_contract'] = $sales_contract->last();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            $data['type'] = 'success';
            return $data;
        }
    }
    public function autoCode()
    {
        $length = 8;
        $randstr = "";
        srand((float) microtime() * 1000000);
        //our array add all letters and numbers if you wish
        $chars = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
        for ($rand = 1; $rand <= $length; $rand++) {
            $random = rand(0, count($chars) - 1);
            $randstr .= $chars[$random];
        }
        return ($randstr . date('ymd'));
    }
}
