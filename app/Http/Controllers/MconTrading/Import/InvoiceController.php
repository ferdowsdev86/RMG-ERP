<?php

namespace App\Http\Controllers\MconTrading\Import;

use DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PmsModels\Warehouses as Warehouse;
use App\Models\MconTrading\Customer;
use App\Models\Commercial\BTBMaster;
use App\Models\Commercial\ImportMaster;
use App\Models\Commercial\ChemicalDutyInfo;
use App\Models\MconTrading\ConsignmentDispatch;
use App\Models\MconTrading\ChallanDetails;
use App\Models\MconTrading\ChallanItemsChild;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\InventoryModels\InventoryActionControl;
class InvoiceController extends Controller
{
    public function index(){
        $data['duties'] = ChemicalDutyInfo::get();
        $qry = ImportMaster::with(['btb_master', 'uom', 'product_unit', 'btb_master.mcon_supplier'])->whereHas('btb_master', function($q){
            $q->where('btb_type', 7);
        })->where(function($q){
            $q->whereNotNull('delivery')->orWhere('delivery', '!=', '');
        })->get();
        // return $qry;
        $data['qry'] = $qry;
        return view('mcontrading.import.invoice-list', compact('data'));
    }

    public function gateInEntry(){
        return view('mcontrading.import.gate-in-entry');
    }

    public function challanList(){
        $data['req_type'] = request()->has('type') ? request()->type : '';;
        $qry = ConsignmentDispatch::with(['warehouse', 'gate_in_by'])->get();
        $data['qry'] = $qry;

        return view('mcontrading.import.challan-list', compact('data'));
    }

    public function qualityEnsure($id){
        $data['qry'] = ConsignmentDispatch::with(['challan_items.mcon_items.productUnit', 'challan_items.uom', 'warehouse', 'gate_in_by'])->find($id);
        // return $data['qry'];
        return view('mcontrading.import.quality-ensure', compact('data'));
    }

    public function challanDownload($terms){
        $type = request()->has('type') ? request()->type : '';
        $qry = ConsignmentDispatch::with(['challan_items.mcon_items.productUnit', 'challan_items.uom', 'warehouse']);
        if($type == 'pdf'){
            $data['qry'] = $qry->find($terms);
            $data['title'] = 'DELIVERY CHALLAN';
            return viewMPDF('mcontrading.import.challan-pdf', $data, $data['title'], $data['title'], 'a4', 'P');
        } else if($type == 'search'){
            return $qry->where('challan_no', $terms)->first();
        }
    }

    public function labeling(){
        $data['uoms'] = DB::table('uom')->orderBy('measurement_short_name', 'asc')->get();
        $qry = ConsignmentDispatch::with([
            'challan_items.mcon_items.productUnit', 
            'challan_items.uom', 
            'challan_items.challan_item_childs',
            'warehouse', 'gate_in_by',
            'quality_ensure_by', 'grn_by'
        ])->where('packing_status', 1)->get();
        $arr = [];
        foreach($qry as $ftc){
            $challan_items = $ftc->challan_items;
            foreach($challan_items as $challan_item){
                $challan_item_childs = collect($challan_item->challan_item_childs);
                if($challan_item_childs->count() > 0){
                    $arr[] = [
                        'name' => $challan_item->mcon_items->name,
                        'packing_qty' => (int) $challan_item_childs[0]['packing_qty'],
                        'barcodes' => $challan_item_childs->pluck('barcode'),
                        'barcode_copy' => $challan_item_childs->count(),
                        'packing_uom' => (int) $challan_item_childs[0]['packing_uom']
                    ];
                }
            }
        }
        
        $data['qry'] = $arr;
        return view('mcontrading.import.labeling', compact('data'));
    }

    public function packingStore(Request $req){
        $items = $req->input('items');
        DB::beginTransaction();
        try {
            $cd = ChallanDetails::find($items['id']);
            $cd->packing_qty = $cd->packing_qty + $items['packing_qty'];
            $cd->barcode_copy = $cd->barcode_copy + $items['barcode_copy'];
            if(!$cd->packing_unit_id){
                $cd->packing_unit_id = $items['packing_unit_id'];
            }            
            $cd->save();

            $cdp = ConsignmentDispatch::find($cd->challan_id);
            $cdp->packing_status = 1;
            $cdp->save();

            $cq = ChallanItemsChild::whereDate('created_at', date('Y-m-d'))->count() + 1;
            $barcode = date('ymd').$cq;        
            if($cq < 10){
                $barcode = date('ymd').'00'.$cq;
            } else if($cq < 100){
                $barcode = date('ymd').'0'.$cq;
            }
            
            for($i = 1; $i <= $items['barcode_copy']; $i++){
                $cic = new ChallanItemsChild;
                $cic->challan_items_id = $items['id'];
                $cic->packing_qty = $items['packing_qty'];
                $cic->packing_uom = $items['packing_unit_id'];
                $cic->barcode_copy = 1;//$items['barcode_copy'];
                $cic->barcode = $barcode.$i;
                $cic->created_by = auth()->user()->id;
                $cic->save();    
            }

            // $info = ChallanItemsChild::with(['challan_info.mcon_items', 'challan_info.uom'])->find($cic->id);

            DB::commit();
            return response()->json([
                'err' => 'success',
                'msg' => 'Action is Successful',
                'data' => [], //$info
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'err' => 'error',
                'msg' => 'Something went wrong: ' . $e->getMessage()
            ]);
        }
    }

    public function packing($id){
        $data['uoms'] = DB::table('uom')->orderBy('measurement_short_name', 'asc')->get();
        $data['qry'] = ConsignmentDispatch::with(['challan_items.mcon_items.productUnit', 'challan_items.uom'])->find($id);
        return view('mcontrading.import.packing', compact('data'));
    }

    public function GrnConfirm(Request $req){
        $grn_items = $req->input('grn_items');
        $grn_id = $req->input('challan_id');
        // dd($grn_items);
        DB::beginTransaction();
        try {
            $cdp = ConsignmentDispatch::find($grn_id);
            $cdp->grn_status    = 1;
            $cdp->grn_by        = auth()->user()->id;
            $cdp->grn_date      = now();
            $cdp->save();

            foreach ($grn_items as $grn_item) {
                // dd($grn_item['challan_id'], $grn_item['item_id'], $grn_item['total_price']);
                $dd = DB::table('mcontrading.challan_items')->where([
                    'challan_id' => $grn_item['challan_id'],
                    'item_id' => $grn_item['item_id']
                    ])->first();
                $cc = ChallanDetails::find((int) $dd->id);
                $cc->landed_cost = $grn_item['total_price'];
                $cc->save();
                    // dd($cc);
                    
                $qry = ChallanDetails::with(['challan_item_childs'])->where('challan_id', $grn_item['challan_id'])->where('item_id', $grn_item['item_id'])->get();
                // dd($qry);
                if($qry){
                    foreach($qry as $ftc){
                        foreach($ftc->challan_item_childs as $challan_item_child){
                            $product = Product::find($ftc['item_id']);
                            // dd($ftc['landed_cost']);
                            new InventoryActionControl($product, $cdp->warehouse_id, $ftc['landed_cost'], $challan_item_child['packing_qty'], 'active', $grn_id, 2, $grn_id, $challan_item_child['barcode']);
                        }    
                    }
                }                
            }

            DB::commit();
            // dd('33');
            return response()->json([
                'err' => 'success',
                'msg' => 'GRN is Successfully Done',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'err' => 'error',
                'msg' => 'Something went wrong: ' . $e->getMessage()
            ]);
        }
    }

    public function DoGRN($id){
        $data['uoms'] = DB::table('uom')->orderBy('measurement_short_name', 'asc')->get();
        $qry = ConsignmentDispatch::with([
            'import_master.import_child_item_details',
            'challan_items.mcon_items.productUnit', 
            'challan_items.uom', 
            'challan_items.challan_item_childs',
            'warehouse', 
            'gate_in_by',
            'quality_ensure_by',
            'grn_by'
        ])->where('packing_status', 1)->whereNull('grn_status')->find($id);
        // return $qry;

        $uoms = DB::table('uom')->orderBy('measurement_short_name', 'asc')->get()->keyBy('id');
        $duties = isset($qry->consignment_id) ? ImportMaster::with(['bill_entry.custom_duty.chemical_duty'])->find($qry->consignment_id) : '';
        // return $duties;
        $acceptance_amount = $duty_amount_tk = $freight_charge = 0;
        //bill of entry cost
        $total_cost = $bill_of_entry_cost = 0;
        //bill of entry - custom duty cost
        $duty_amount = $assesment_value = $other_cost = $transport_cost = $others_charge = 0;
        if($duties){
            $acceptance_amount = $duties->acceptance_amount;
            $duty_amount_tk = $duties->duty_amount_tk;
            $freight_charge = $duties->freight_charge;
            $total_cost += $acceptance_amount + $duty_amount_tk + $freight_charge;
            if($duties->bill_entry){
                $bill_of_entry = $duties->bill_entry;
                $duty_amount = $bill_of_entry->duty_amount;
                $assesment_value = $bill_of_entry->assesment_value;
                $other_cost = $bill_of_entry->other_cost;
                $transport_cost = $bill_of_entry->transport_cost;
                $others_charge = $bill_of_entry->others_charge;
                $bill_of_entry_cost += $duty_amount + $assesment_value + $other_cost + $transport_cost + $others_charge;
                $total_cost += $bill_of_entry_cost;
            }
        }

        $arr = [];
        $challan_items = $qry->challan_items;
        foreach($challan_items as $challan_item){
            $challan_item_childs = collect($challan_item->challan_item_childs);
            if($challan_item_childs->count() > 0){
                $unit_price = 0;
                foreach($challan_item->challan_item_childs as $challan_item_child){
                    $custom_duty_value = $bill_of_entry_cost;
                    $duty_cost = 0;
                    if($duties){
                        if($duties->bill_entry){
                            foreach($duties->bill_entry->custom_duty as $custom_duty){
                                // dd($custom_duty->item_id, $challan_item->item_id);
                                if($custom_duty->item_id == $challan_item->item_id){
                                    $custom_duty_value += collect($custom_duty->chemical_duty)->sum('amount');
                                    // dd($custom_duty_value);
                                }
                            }    
                        }
                    }
                    
                    foreach($qry->import_master->import_child_item_details as $import_child_item_detail){
                        if($import_child_item_detail->mr_cat_item_id == $challan_item->item_id){
                            // dd($import_child_item_detail->mr_cat_item_id, $challan_item->item_id);
                            $unit_price = ($import_child_item_detail->imp_value + $custom_duty_value) / $import_child_item_detail->pi_qty;
                        }
                    }
                }
                $arr[] = [
                    'id' => $challan_item->id,
                    'challan_id' => (int) $challan_item->challan_id,
                    'item_name' => $challan_item->mcon_items->name,
                    'item_id' => $challan_item->mcon_items->id,
                    'packing_qty' => (int) $challan_item_childs[0]['packing_qty'],
                    'barcode_copy' => $challan_item_childs->count(),
                    'packing_uom' => (int) $challan_item_childs[0]['packing_uom'],

                    'unit_price' => number_format($unit_price, 2, '.', ''),
                    'total_price' => number_format($challan_item_childs[0]['packing_qty'] * $unit_price, 2, '.', ''),
                    'bill_of_entry_cost' => $bill_of_entry_cost,
                    'duty_cost' => $duty_cost
                ];
            }
        }

        $data['qry'] = $arr;
        $data['challan_id'] = $id;
        return view('mcontrading.import.do-grn', compact('data'));
    }

    public function grnList(){
        $type = request()->has('type') ? request()->type : '';
        $data['qry'] = ConsignmentDispatch::with([
            'challan_items'
        ])->get();
        // return $data['qry'];
        return view('mcontrading.import.grn-list', compact('data'));
    }

    public function qualityEnsureApprovalList(){
        $data['qry'] = ConsignmentDispatch::with([
            'challan_items.mcon_items.productUnit', 
            'challan_items.uom', 
            'warehouse', 
            'gate_in_by',
            'quality_ensure_by',
            'grn_by'
        ])->get();
        return view('mcontrading.import.quality-ensure-approval-list', compact('data'));
    }

    public function qualityEnsureConfirm(Request $req){
        $challan_items = $req->input('challan_items');
        $challan_id = $req->input('challan_id'); 
        // dd($challan_id, $challan_items);
        DB::beginTransaction();
        try {
            $cdp = ConsignmentDispatch::find($challan_id);
            $cdp->quality_ensure_status = 1;
            $cdp->quality_ensure_date = now();
            $cdp->quality_ensure_by = auth()->user()->id;
            $cdp->save();

            foreach ($challan_items as $challan_item) {
                $cld = ChallanDetails::find($challan_item['id']);
                if($challan_item['quality_ensure_qty'] > 0){
                    $cld->quality_ensure_qty = $challan_item['quality_ensure_qty'];
                    $cld->save();    
                }
            }

            DB::commit();
            return response()->json([
                'err' => 'success',
                'msg' => 'Quality Ensure is Successful',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'err' => 'error',
                'msg' => 'Something went wrong: ' . $e->getMessage()
            ]);
        }
    }

    public function gateInStore(Request $req){
        $challan_items = $req->input('challan_items');
        $challan_id = $req->input('challan_id'); 
        DB::beginTransaction();
        try {
            $gate_in_no = count(ConsignmentDispatch::whereDate('gate_in_date', date('Y-m-d'))->get()) + 1;
            $gate_in_no = date('dmy', strtotime(now())) . ($gate_in_no < 9 ? '0'.$gate_in_no : $gate_in_no);

            $cdp = ConsignmentDispatch::find($challan_id);
            $cdp->gate_in_no = $gate_in_no;
            $cdp->gate_in_status = 1;
            $cdp->gate_in_date = now();
            $cdp->gate_in_by = auth()->user()->id;
            if($cdp->save()){
                foreach ($challan_items as $challan_item) {
                    $cld = ChallanDetails::find($challan_item['id']);
                    if($challan_item['receive_qty'] > 0){
                        $cld->gate_in_qty = $challan_item['receive_qty'];
                        $cld->gate_in_date = date('Y-m-d');
                        $cld->gate_in_by = auth()->user()->id;
                        $cld->save();    
                    }
                }

                DB::commit();
                return response()->json([
                    'err' => 'success',
                    'msg' => 'Gate In Successful',
                ]);
            }

            DB::commit();
            return response()->json([
                'err' => 'error',
                'msg' => 'Unable to Gate In, please try later.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'err' => 'error',
                'msg' => 'Something went wrong: ' . $e->getMessage()
            ]);
        }
    }

    public function getChallanInfo(Request $e){
        //
    }

    public function saveLandingCost(Request $req){
        $data = $req->data;
        // dd($data['item_id']);
        $qry = ChallanDetails::where('challan_id', $data['challan_id'])->where('item_id', $data['item_id'])->update([
            'landed_cost' => $data['landed_cost'],
            'sales_margin_p' => $data['sales_margin_p'],
            'sales_margin' => $data['sales_margin'],
            'selling_price_p' => $data['selling_price_p'],
            'selling_price' => $data['selling_price'],
        ]);
    }

    public function salesMarginSetupItemData($id){
        
        $qry = ConsignmentDispatch::with([
            'import_master.import_child_item_details',
            'challan_items.mcon_items.productUnit', 
            'challan_items.uom', 
            'challan_items.challan_item_childs',
            'warehouse', 
            'gate_in_by',
            'quality_ensure_by',
            'grn_by'
        ])
        ->where('packing_status', 1)
        ->whereHas('challan_items', function($q) use($id){
            $q->where('item_id', $id);
            // ->where(function($r){
            //     $r->whereNull('landed_cost')->orWhere('landed_cost', 0);
            // });
        })
        // ->whereNull('grn_status')
        ->first();
        // dd($qry);

        $uoms = DB::table('uom')->orderBy('measurement_short_name', 'asc')->get()->keyBy('id');
        $data['challan_info'] = $qry->challan_items;
        $data['duties'] = $qry && isset($qry->consignment_id) ? ImportMaster::with(['bill_entry.custom_duty.chemical_duty.chemical_duty_info'])->find($qry->consignment_id) : '';

        // return $duties;
        // $acceptance_amount = $duty_amount_tk = $freight_charge = 0;
        // //bill of entry cost
        // $total_cost = $bill_of_entry_cost = 0;
        // //bill of entry - custom duty cost
        // $duty_amount = $assesment_value = $other_cost = $transport_cost = $others_charge = 0;
        // if($duties){
        //     $acceptance_amount = $duties->acceptance_amount;
        //     $duty_amount_tk = $duties->duty_amount_tk;
        //     $freight_charge = $duties->freight_charge;
        //     $total_cost += $acceptance_amount + $duty_amount_tk + $freight_charge;
        //     if($duties->bill_entry){
        //         $bill_of_entry = $duties->bill_entry;
        //         $duty_amount = $bill_of_entry->duty_amount;
        //         $assesment_value = $bill_of_entry->assesment_value;
        //         $other_cost = $bill_of_entry->other_cost;
        //         $transport_cost = $bill_of_entry->transport_cost;
        //         $others_charge = $bill_of_entry->others_charge;
        //         $bill_of_entry_cost += $duty_amount + $assesment_value + $other_cost + $transport_cost + $others_charge;
        //         $total_cost += $bill_of_entry_cost;
        //     }
        // }
        return $data;
        // return $qry->consignment_id;
        // $arr = [];
        // foreach($qry as $ftc){
        //     $duties = isset($qry->consignment_id) ? ImportMaster::with(['bill_entry.custom_duty.chemical_duty'])->find($qry->consignment_id) : '';
        //     $arr[] = [

        //     ];
        // }
    }

    public function salesMarginSetupData(Request $e){
        $qry = ChallanDetails::with(['mcon_items', 'challan_info'])->groupBy('item_id')->groupBy('challan_id')->latest()->get();
        return $qry;
    }

    public function salesMarginSetup(){
        return view('mcontrading.import.setup-sales-margin');
    }

    public function show($id){
        $qry = ImportMaster::with(['btb_master', 'uom', 'btb_master.mcon_supplier', 'bill_entry.custom_duty.mcon_item', 'bill_entry.custom_duty.chemical_duty.chemical_duty_info'])->find($id);
        return $qry;
    }

    public function edit(Request $e){
        //
    }

    public function update(Request $e){
        //
    }

    public function destroy(Request $e){
        //
    }
}
