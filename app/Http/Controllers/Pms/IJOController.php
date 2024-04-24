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
                if(auth()->user()->canany(['Internal Job Order Edit']) && $value->is_service != 1 && $value->is_send == 'no'){
                        $action .= '<a class="btn btn-primary btn-sm mr-3" target="_blank" href="'.url("pms/internal-job-order-edit/$value->id").'"><i class="fa fa-edit"></i></a>';
                        $action .= '<a class="btn btn-success btn-sm send_to_gate_in" data-id="'.$value->id.'" data-code="'.$value->reference_no.'"><i class="fa fa-paper-plane"></i></a>';
                }
                $no++;
                $row = [];
                $row[] = $no;
                $row[] =  '<a href="javascript:void(0)" onclick="purchaseOrderDetails($(this))" class="font-weight-bold" data-src="'.route('pms.purchase.order-list.show',$value->id).'">'.$value->reference_no.'</a>';
                $row[] = date('Y-m-d', strtotime($value->po_date));
                $row[] = $value->supplier_name.' <br>('.$value->code.')';
                $row[] = $value->quotation_no;
                $row[] = $value->total_price;
                $row[] = $value->vat;
                $row[] = $value->gross_price;
                $row[] = $value->name.' <br>('.$value->associate_id.')';
                $row[] = $value->iou_code;
                $row[] = $action;//custom helper function for action button
                $data[] = $row;
            }
            return $this->datatable_draw($request->input('draw'),$this->model->count_all(),
            $this->model->count_filtered(), $data);
        }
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

    public function update(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            // dd($request->all());
            $purchaseOrder = PurchaseOrder::find($request->update_id);
            $purchaseOrder->update([
                'total_price' => $request->sum_of_subtotal,
                'discount_percentage' => $request->discount_percent,
                'discount' => $request->discount,
                'vat' =>  $request->vat,
                'gross_price' => $request->gross_price,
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
                                'inventory_account_id' => $value['coa_type'] == 1 ? $value['account_id'] : 0,
                                'cwip_asset_account_id' => $value['coa_type'] == 2 ? $value['account_id'] : 0,
                                'total_price' => $value['sub_total_price'] + ($value['sub_total_vat_price'] ?? 0)
                            ]);
                        }
                    }else{
                        DB::rollback();
                        $data['message'] = 'Please kindly set ledger account head!';
                        break;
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

    public function sendToGateIn(int $id)
    {
        $is_send = PurchaseOrder::find($id)->update(['is_send' => 'yes']);
        if($is_send)
        {
            $data['status'] = 'success';
            $data['message'] = 'Sent to gate in';
        }else{
            $data['status'] = 'error';
            $data['message'] = 'Failed to send';
        }
        return response()->json($data);
    }
}
