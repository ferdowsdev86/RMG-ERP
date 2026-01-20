<?php

namespace App\Http\Controllers\Pms;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\BaseController;
use App\Models\PmsModels\SupplierPayment;
use App\Models\PmsModels\Grn\GoodsReceivedNote;
use Validator;
class ChallanController extends BaseController
{
    protected $model;
    public function __construct(GoodsReceivedNote $model)
    {
        $this->model = $model;
        ini_set('zlib.output_compression', 1);
    }

    public function index()
    {
        $data['title'] = 'Bill List';
        return view('pms.backend.pages.billing.bill-list',$data);
    }

    public function dataTable(Request $request)
    {
        if($request->ajax()){
            // dd($request->all());
            if (!empty($request->reference_no)) {
                $this->model->setReferenceNo($request->reference_no);
            }
            if (!empty($request->grn_no)) {
                $this->model->setGrnNo($request->grn_no);
            }
            if (!empty($request->gate_in_no)) {
                $this->model->setGateInNo($request->gate_in_no);
            }
            if (!empty($request->bill_no)) {
                $this->model->setBillNo($request->bill_no);
            }
            if (!empty($request->bill_from_date)) {
                $this->model->setBillFromDate($request->bill_from_date);
            }
            if (!empty($request->bill_to_date)) {
                $this->model->setBillToDate($request->bill_to_date);
            }

            $this->set_datatable_default_properties($request);//set datatable default properties
            $list = $this->model->getDatatableList();//get table data
            $data = [];
            $no = $request->input('start');
            foreach ($list as $value) {
                $action = '';
                if(auth()->user()->canany(['upload-po-attachment'])){
                    if(!in_array($value->audit_status,[1,3])){
                        $action .= '<a class="dropdown-item btn btn-sm edit_item" href="javascript:void(0)" onclick="UploadPOAttachment($(this))"  data-id="' . $value->id . '"><i class="fa fa-cloud-upload text-primary"></i> Attachment</a>';
                        if($value->bill_no && $value->invoice_file)
                        {
                            $action .= '<a class="dropdown-item btn btn-sm send_audit" href="javascript:void(0)" onclick="sendToAudit($(this))"  data-id="' . $value->id . '" data-bill="'.$value->grn_reference_no.'"><i class="fa fa-paper-plane text-success"></i> Send To Audit</a>';
                        }
                    }
                }
                $no++;
                $row = [];
                $row[] = $no;
                $row[] = $value->bill_no;
                $row[] = $value->bill_date ? date('d-M-y', strtotime($value->bill_date)) : '';
                $row[] =  '<a href="javascript:void(0)" onclick="purchaseOrderDetails($(this))" class="font-weight-bold text-primary" data-src="'.route('pms.purchase.order-list.show',(isset($value->relPurchaseOrder->id) ? $value->relPurchaseOrder->id : 0)).'">'.(isset($value->relPurchaseOrder->reference_no) ? $value->relPurchaseOrder->reference_no : '').'</a>';
                $row[] =  '<a class="text-success font-weight-bold" href="'.url('pms/grn-slip/'.$value->id).'" target="_blank">'.$value->grn_reference_no.'</a>';
                $row[] =  '<a href="javascript:void(0)" class="font-weight-bold" style="color:#084aab;" onclick="showGRNPODetails($(this))" data-src="'.route('pms.grn.grn-process.show',$value->id).'" data-title="Gate-In Details">'.$value->reference_no.'</a>';

                $row[] = (isset($value->relPurchaseOrder->relQuotation->relSuppliers->sup_name) ? $value->relPurchaseOrder->relQuotation->relSuppliers->sup_name . ' (' . $value->relPurchaseOrder->relQuotation->relSuppliers->sup_code . ')' : '');
                $row[] = isset($value->relPurchaseOrder->relPurchaseOrderItems) ? $value->relPurchaseOrder->relPurchaseOrderItems->sum('qty') : 0;
                $row[] = $value->relGoodsReceivedItems->sum('qty');
                $row[] = $value->relPurchaseOrder->gross_price;

                $row[] = poAdvance($value->purchase_order_id)['advance'];
                $row[] = $value->gross_price;
                if($value->bill_no)
                {
                    if($value->audit_status == 0)
                    {
                        $row[] = "<span class='btn btn-sm btn-warning'>Pending</span>";
                    }elseif ($value->audit_status == 1) {
                        $row[] = "<span class='btn btn-sm btn-primary'>Sent</span>";
                    }elseif ($value->audit_status == 2) {
                        $row[] = "<span class='btn btn-sm btn-danger'>Rejected</span>";
                    }elseif ($value->audit_status == 3) {
                        $row[] = "<span class='btn btn-sm btn-success'>Approved</span>";
                    }
                }else{
                    $row[] = '';
                }
                $row[] = $value->invoice_file ? '<a href="' . asset($value->invoice_file) . '" target="_blank" class="btn btn-primary btn-xs"><i class="las la-file-invoice"></i></a>' : '';
                $row[] = $value->vat_file ? '<a href="' . asset($value->vat_file) . '" target="_blank" class="btn btn-success btn-xs"><i class="las la-file-invoice"></i></a>' : '';
                $row[] = action_button($action);//custom helper function for action button
                $data[] = $row;
            }
            return $this->datatable_draw($request->input('draw'),$this->model->count_all(),
            $this->model->count_filtered(), $data);
        }
    }

    public function attachmentUploadForm(Request $request)
    {
        $grn = $this->model->with(['relPurchaseOrder.relQuotation.exchangeRate.currency','relPurchaseOrder.relPurchaseOrderItems','relGoodsReceivedItems'])->findOrFail($request->id);
        // if ($grn->relPurchaseOrder->relQuotation->type == 'direct-purchase') {
        //     return view('pms.backend.pages.billing.direct-purchase.bill-upload', compact('grn'));
        // }
        return view('pms.backend.pages.billing.bill-upload', compact('grn'));
    }

    public function attachmentUpdate(Request $request)
    {
        $data['status'] = 'error';
        $grn = $this->model->with('relPurchaseOrder.relQuotation')->findOrFail($request->grn_id);
        if (empty($grn)) {
            return $this->backWithError('No data found!!');
        }
        if(empty($grn->invoice_file))
        {
            $validator = Validator::make($request->all(), [
                // 'purchase_order_id'  => "required|max:100",
                'bill_number'  => "required",
                'invoice_file' => 'mimes:jpeg,jpg,png,gif,pdf|required|max:5048',
                'vat_challan_file' => 'mimes:jpeg,jpg,png,gif,pdf|nullable|max:5048'
            ]);
            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $message) {
                    $data["message"][] = $message;
                }
                return response()->json($data);
            }
        }

        DB::beginTransaction();
        try {
            $invoice_file = $grn->invoice_file ?? '';
            $vat_challan_file = $grn->vat_file ?? '';
            if ($request->hasFile('invoice_file')) {
                $invoice_file = $this->fileUpload($request->file('invoice_file'), 'upload/purchase-order/invoice');
                if (!empty($grn->invoice_file) && $invoice_file ) {
                    if (file_exists(public_path($grn->invoice_file))) {
                        unlink(public_path($grn->invoice_file));
                    }
                }

            }
            if ($request->hasFile('vat_challan_file')) {
                $vat_challan_file = $this->fileUpload($request->file('vat_challan_file'), 'upload/purchase-order/vat-chalan');
                if (!empty($grn->vat_file) && $vat_challan_file) {
                    if (file_exists(public_path($grn->vat_file))) {
                        unlink(public_path($grn->vat_file));
                    }
                }

            }

            $grn->update([
                'invoice_file' => $invoice_file,
                'vat_file' => $vat_challan_file,
                'bill_date' => $request->bill_date,
                'bill_no' => $request->bill_number,
                'updated_by' => auth()->user()->id,
            ]);


            $supplier_payment = SupplierPayment::updateOrCreate(
                [
                    'supplier_id' => $grn->relPurchaseOrder->relQuotation->supplier_id,
                    'purchase_order_id' => $grn->purchase_order_id,
                    'goods_received_note_id' => $grn->id,
                ],
                [
                    'transection_date' => date('Y-m-d H:i:s',strtotime($request->bill_date)),
                    'transection_type' => 'purchase',
                    'exchange_rate_id' => $grn->relPurchaseOrder->relQuotation->exchange_rate_id,
                    'bill_amount' => $grn->gross_price,
                    'bill_number' => $request->bill_number,
                ]
            );

            //Notification
            $message = '<span class="notification-links" data-src="' . url('pms/grn-slip/117', $grn->id) . '" data-title="Bill Details">Reference No:' . $grn->grn_reference_no . '. Waiting for the Audited.</span>';

            CreateOrUpdateNotification('', getManagerInfo('Audit'), $message, 'unread', 'send-to-audit', '');

            if($supplier_payment)
            {
                $data['status'] = 'success';
                $data['message'] = 'Successfully uploaded invoice & vat file.';
            }else{
                $data['message'] = 'Failed to save data';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] =  $th->getMessage();
        }
        return response()->json($data);
    }

    public function sendToAudit(int $id)
    {
        $data['status'] = 'error';
        $updated = $this->model->findOrFail($id)->update(['audit_status'=>1]);
        if($updated)
        {
            $data['status'] = 'success';
            $data['message'] = 'Sent to audit';
        }else{
            $data['message'] = 'Failed to send';
        }
        return response()->json($data);

    }
}
