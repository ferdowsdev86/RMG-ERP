<?php

namespace App\Http\Controllers\Pms;

use DB;
use Illuminate\Http\Request;
use App\Models\PmsModels\IJO;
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
            // if (!empty($request->buyer_id)) {
            //     $this->model->setBuyerID($request->buyer_id);
            // }
            // if (!empty($request->stl_no)) {
            //     $this->model->setStlNo($request->stl_no);
            // }
            // if (!empty($request->product)) {
            //     $this->model->setProduct($request->product);
            // }
            // if (!empty($request->brand)) {
            //     $this->model->setBrand($request->brand);
            // }
            // if (!empty($request->smv)) {
            //     $this->model->setSMV($request->smv);
            // }
            $this->set_datatable_default_properties($request);//set datatable default properties
            $list = $this->model->getDatatableList();//get table data
            $data = [];
            $no = $request->input('start');
            foreach ($list as $value) {
                $action = '';
                if(auth()->user()->canany(['Internal Job Order Edit']) && $value->is_service != 1){
                    $action .= '<a class="btn btn-primary btn-sm" target="_blank" href="'.url("pms/internal-job-order-edit/$value->id").'"><i class="fa fa-edit"></i>Edit</a>';
                }
                $no++;
                $row = [];
                $row[] = $no;
                $row[] =  '<a href="javascript:void(0)" onclick="purchaseOrderDetails($(this))" class="btn btn-link" data-src="'.route('pms.purchase.order-list.show',$value->id).'">'.$value->reference_no.'</a>';
                $row[] = date('Y-m-d', strtotime($value->po_date));
                $row[] = $value->name.' ('.$value->code.')';
                $row[] = $value->quotation_no;
                $row[] = $value->total_price;
                $row[] = $value->vat;
                $row[] = $value->gross_price;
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
        $data['title'] = 'PO Edit';
        $data['purchaseOrder'] = PurchaseOrder::with([
            'relPurchaseOrderItems.relProduct.productUnit'
        ])->find($id);

        return view('pms.backend.pages.ijo.edit',$data);
    }


    public function update(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {

            $purchaseOrder = PurchaseOrder::find($request->update_id);
            $purchaseOrder->update([
                'total_price' => $request->sum_of_subtoal,
                'discount_percentage' => $request->discount_percent,
                'discount' => $request->discount,
                'vat_percentage',
                'vat' =>  $request->vat,
                'gross_price' => $request->gross_price,
                'updated_by' => auth()->user()->id
            ]);
            if($purchaseOrder)
            {
                foreach ($request->po_items as $key => $value) {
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
                            'total_price' => $value['sub_total_price'] + ($value['sub_total_vat_price'] ?? 0)
                        ]);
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

}
