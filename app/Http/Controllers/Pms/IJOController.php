<?php

namespace App\Http\Controllers\Pms;

use DB;
use Illuminate\Http\Request;
use App\Models\PmsModels\IJO;
use App\Models\PmsModels\Requisition;
use App\Http\Controllers\BaseController;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Purchase\PurchaseOrderItem;

class IJOController extends BaseController
{
    protected $model;
    public function __construct(IJO $model)
    {
        $this->model = $model;
        ini_set('zlib.output_compression', 1);
    }

    public function index()
    {
        $data['title'] = 'Internal Job Order';
        return view('pms.backend.pages.ijo.index',$data);
    }

    public function dataTable(Request $request)
    {
        if($request->ajax()){
            // dd($request->all());
            if (!empty($request->ijo_no)) {
                $this->model->setReferenceNo($request->ijo_no);
            }
            if (!empty($request->quotation_no)) {
                $this->model->setQuotationNo($request->quotation_no);
            }
            if (!empty($request->ijo_from_date)) {
                $this->model->setIJOFromDate($request->ijo_from_date);
            }
            if (!empty($request->ijo_to_date)) {
                $this->model->setIJOToDate($request->ijo_to_date);
            }

            $this->set_datatable_default_properties($request);//set datatable default properties
            $list = $this->model->getDatatableList();//get table data
            $data = [];
            $no = $request->input('start');
            foreach ($list as $value) {
                $action = '';
                if(auth()->user()->canany(['Internal Job Order Edit']) && $value->is_service != 1 && $value->send_to_gate_in != 2){//!auth()->user()->hasRole('Department-Head') && 
                    $action .= '<a class="btn btn-primary btn-sm mr-3" target="_blank" href="'.url("pms/internal-job-order-edit/$value->id").'"><i class="fa fa-edit"></i></a>';
                    $action .= '<a class="btn btn-success btn-sm send_to_gate_in" data-id="'.$value->id.'" data-code="'.$value->reference_no.'"><i class="fa fa-paper-plane"></i></a>';
                }
                $no++;
                $row = [];
                $row[] = $no;
                $row[] =  '<a href="javascript:void(0)" onclick="purchaseOrderDetails($(this))" class="font-weight-bold" data-src="'.route('pms.purchase.order-list.show',$value->id).'">'.$value->reference_no.'</a>';
                $row[] = date('Y-m-d', strtotime($value->po_date));
                $row[] = $value->supplier_name.' <br>('.$value->sup_code.')';
                $row[] = $value->quotation_no;
                $row[] = $value->total_price;
                $row[] = $value->vat;
                $row[] = $value->gross_price;
                $row[] = $value->name.' <br>('.$value->associate_id.')';
                $row[] = $value->iou_code;
                if($value->is_service == 1)
                {
                    $row[] = '';
                }else{
                    if($value->send_to_gate_in == 2)
                    {
                        $row[] = '<span class="badge badge-success">All Item Sent</span>';
                    }elseif ($value->send_to_gate_in == 1) {
                        $row[] = '<span class="badge badge-warning">Partial Item Sent</span>';
                    }else{
                        $row[] = '<span class="badge badge-danger">Pending</span>';
                    }
                }
                $row[] = $action;//custom helper function for action button
                $data[] = $row;
            }
            return $this->datatable_draw($request->input('draw'),$this->model->count_all(),
            $this->model->count_filtered(), $data);
        }
    }

    public function show(int $id)
    {
        $modal = PurchaseOrder::with([
            'relQuotation.relSuppliers.SupplierRatings',
            'relQuotation.exchangeRate.currency',
            'relPurchaseOrderItems.relMaterial',
            'relPurchaseOrderItems.relProduct.category.category',
            'relPurchaseOrderItems.relProduct.productUnit',
            'relPurchaseOrderItems.relProduct.attributes.attributeOption.attribute',
            'purchaseOrderRequisitions',
            'creator'
        ])->findOrFail($id);
        $requisition = Requisition::with('requisitionItems')->find($modal->purchaseOrderRequisitions[0]['requisition_id']);

        $systemCurrency = systemCurrency();
        $currency = $modal->relQuotation->exchangeRate->currency->code;
        $exchangeRate = exchangeRate($modal->relQuotation->exchangeRate, $systemCurrency->id);
        $same = ($systemCurrency->id == $modal->relQuotation->exchangeRate->currency_id ? true : false);
        return view('pms.backend.pages.ijo.show',[
            'purchaseOrder' => $modal,
            'systemCurrency' => $systemCurrency,
            'currency' => $currency,
            'exchangeRate' => $exchangeRate,
            'same' => $same,
            'requisition' => $requisition
        ])->render();
    }

    public function edit($id)
    {
        $data['title'] = 'IJO Edit';
        $data['purchaseOrder'] = PurchaseOrder::with([
            'relPurchaseOrderItems.relProduct.productUnit',
            'relPurchaseOrderItems.relMaterial',
            'purchaseOrderRequisitions'
        ])->find($id);
        $data['requisition'] = Requisition::with('requisitionItems')->find($data['purchaseOrder']->purchaseOrderRequisitions[0]['requisition_id']);
        $data['chartOfAccountsOptions'] = chartOfAccountsOptions([], 0, 0, getAllGroupAndLedgers());

        return view('pms.backend.pages.ijo.edit',$data);
    }

    public function editModal($id)
    {
        $data['title'] = 'IJO Edit';
        $data['purchaseOrder'] = PurchaseOrder::with([
            'relPurchaseOrderItems.relProduct.productUnit',
            'relPurchaseOrderItems.relMaterial',
            'purchaseOrderRequisitions'
        ])->find($id);
        $data['requisition'] = Requisition::with('requisitionItems')->find($data['purchaseOrder']->purchaseOrderRequisitions[0]['requisition_id']);
        $data['chartOfAccountsOptions'] = chartOfAccountsOptions([], 0, 0, getAllGroupAndLedgers());

        return view('pms.backend.pages.ijo.editModal',$data);
    }

    public function update(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $purchaseOrder = PurchaseOrder::find($request->update_id);
            $purchaseOrder->update([
                'total_price' => $request->sum_of_subtotal,
                'discount_percentage' => $request->discount_percent,
                'discount' => $request->discount,
                'vat' =>  $request->vat,
                'gross_price' => $request->gross_price,
                'type' => $request->type,
                'updated_by' => auth()->user()->id
            ]);

            if($purchaseOrder)
            {
                foreach ($request->po_items as $key => $value) {
                    if(!empty($value['coa_type']) && !empty( $value['account_id']))
                    {
                        $po_item = PurchaseOrderItem::find($value['id']);
                        if($po_item)
                        {
                            $po_item->update([
                                'unit_price' => $value['unit_price'],
                                'qty' => $value['qty'],
                                'sub_total_price' => $value['sub_total_price'],
                                'discount_percentage' => $value['item_discount_percent'],
                                'discount' => $value['item_discount_amount'],
                                'vat_percentage' => $value['product_vat'],
                                'vat' => $value['sub_total_vat_price'],
                                'coa_type' => $value['coa_type'],
                                'inventory_account_id' => $value['coa_type'] == 1 ? $value['account_id'] : '',
                                'cwip_asset_account_id' => $value['coa_type'] == 2 ? $value['account_id'] : '',
                                'service_account_id' => $value['coa_type'] == 3 ? $value['account_id'] : '',
                                'total_price' => $value['sub_total_price'] + ($value['sub_total_vat_price'] ?? 0)
                            ]);
                        }
                    }else{
                        DB::rollback();
                        $data['message'] = 'Please kindly set ledger account head!';
                        return response()->json($data);
                    }

                }
                $data['status'] = 'success';
                $data['message'] = 'Data Has Been Saved';
            }else{
                $data['message'] = 'Failed To Save Data';
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function sendToGateIn(Request $request)
    {
        DB::beginTransaction();
        try {
            $po = PurchaseOrder::with('relPurchaseOrderItems')->findOrFail($request->po_id);
            if($po)
            {
                if(count($request->item_id) > 0)
                {
                    PurchaseOrderItem::whereIn('id',$request->item_id)->update([
                        'send_to_gate_in' => 1,
                        'sent_by' => auth()->user()->id,
                        'sent_time' => date('Y-m-d H:i:s'),
                    ]);
                    $total_sent = PurchaseOrderItem::where([['po_id',$request->po_id],['send_to_gate_in',1]])->count();
                    if($total_sent > 0)
                    {
                        if($total_sent == count($po->relPurchaseOrderItems))
                        {
                            $po->send_to_gate_in = 2;
                            $po->is_send = 'yes';
                        }elseif ($total_sent != count($po->relPurchaseOrderItems) && $total_sent > 0) {
                            $po->send_to_gate_in = 1;
                            $po->is_send = 'yes';
                        }else{
                            $po->send_to_gate_in = 0;
                            $po->is_send = 'no';
                        }
                        if($po->update())
                        {
                            $data['status'] = 'success';
                            $data['message'] = 'Sent to gate in';
                        }else{
                            $data['status'] = 'error';
                            $data['message'] = 'Failed to send';
                        }
                    }else{
                        $data['status'] = 'error';
                        $data['message'] = 'Failed to send';
                    }
                }
            }else{
                $data['status'] = 'error';
                $data['message'] = 'No IJO Data Found';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function ijo_product_list(int $id)
    {
        $po = PurchaseOrder::with('relPurchaseOrderItems')->findOrFail($id);
        return response()->json($po);
    }
}
