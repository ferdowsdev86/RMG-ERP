<?php
namespace App\Http\Controllers\Myaccounting;

use DB;
use Illuminate\Http\Request;
use App\Models\PmsModels\IOUPO;
use App\Models\PmsModels\Accounts\Tag;
use App\Models\PmsModels\IOUAdjustment;
use App\Http\Controllers\BaseController;
use App\Models\PmsModels\EmployeeLedger;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\SupplierPayment;
use App\Models\PmsModels\Accounts\Company;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\CurrencyType;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Accounts\AdvanceCategory;
use App\Models\PmsModels\Grn\GoodsReceivedItemStockIn;

class IOUAdjustmentController extends BaseController
{
    protected $model;
    protected $financeService;

    public function __construct(IOUAdjustment $model,FinanceService $financeService)
    {
        $this->model = $model;
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
    }

    public function index()
    {
        $data['title'] = 'IOU Adjustment List';
        return view('accounting.backend.pages.iou-adjustment.index',$data);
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
                if(auth()->user()->canany(['IOU Adjustment Edit']) &&  $value->aj_status != 2){
                    $action .= ' <a class="dropdown-item btn btn-sm" href="'.url("accounting/iou-adjustment/$value->id/edit").'"><i class="fa fa-edit text-primary mr-2"></i> Edit</a>';
                }
                if(auth()->user()->canany(['IOU Adjustment View'])){
                    $action .= ' <a class="dropdown-item btn btn-sm view_item" href="javascript:void(0);" data-id="'.$value->id.'" data-code="'.$value->iou_code.'"><i class="fa fa-eye text-warning mr-2"></i> View</a>';
                }

                $no++;
                $row = [];
                $row[] = $no;
                $row[] = '<a class="view_item" href="javascript:void(0);" data-code="'.$value->iou_code.'" data-id="'.$value->id.'">'.$value->iou_code.'</a>';
                $row[] = $value->iou_date;
                $row[] = collect($value->ijo)->count() > 0 ? collect($value->ijo)->first()->total_ijo : 0;
                $row[] = $value->total_amount;
                $row[] = $value->total_rcvd_amount ?? '0.00';
                $row[] = number_format($value->total_amount - ($value->total_rcvd_amount ?? 0),2,'.','');
                $row[] = optional($value->receiver)->name.' ('.optional($value->receiver)->associate_id.')';
                $row[] = $value->aj_status == 0 ? "<span class='btn btn-sm btn-danger'>Not Adjusted</span>" : ($value->aj_status == 1 ? "<span class='btn btn-sm btn-warning'>Partial</span>" : "<span class='btn btn-sm btn-success'>Full</span>");
                $row[] = action_button($action);//custom helper function for action button
                $data[] = $row;
            }
            return $this->datatable_draw($request->input('draw'),$this->model->count_all(),
            $this->model->count_filtered(), $data);
        }
    }

    public function edit(int $id)
    {
        try{
            $iou_data = IOUAdjustment::with('po','receiver','debit_coa','credit_coa')->find($id);
            $goods_received_items =  GoodsReceivedItemStockIn::whereIn('purchase_order_id', collect($iou_data->po)->pluck('id')->all())->where('is_grn_complete', 'yes')->select('id','purchase_order_id')->get();
            $entry_items = EntryItem::whereIn('source',collect($goods_received_items)->pluck('id')->all())
            ->where([['type','grn'],['debit_credit','D']])->groupBy('source')->selectRaw("source,SUM(amount) as amount")->pluck('amount','source');

            $po_items = collect($goods_received_items)->groupBy('purchase_order_id')->map(function($q){
                return collect($q)->pluck('id')->all();
            })->all();

            $po_amount = [];
            foreach ($po_items as $po => $item) {
                $po_amount[$po] = 0;
                foreach ($item as $id) {
                    $po_amount[$po] += isset($entry_items[$id]) ? $entry_items[$id] : 0;
                }
            }
            $data = [
                'title' => 'IOU Adjustment',
                'iou_data' => $iou_data,
                'po_amount' => $po_amount
            ];
            return view('accounting.backend.pages.iou-adjustment.create', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }


    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $grir_id = accountDefaultSettings()['grir_account'];
            if($grir_id)
            {
                $iou_data = IOUAdjustment::with('debit_coa','employee')->findOrFail($request->update_id);
                $aj_log = [];
                $aj_log[] = json_decode($iou_data->aj_log);
                array_push($aj_log,$request->iou_po);
                $iou_data->total_rcvd_amount += $request->total_aj_amount;
                $iou_data->aj_status = $iou_data->total_rcvd_amount == $iou_data->total_amount ? 2 : 1;//1=Partial,2=Full
                $iou_data->aj_log = json_encode($aj_log);
                $iou_data->save();

                if($iou_data)
                {
                    $iou_po = collect($request->iou_po)->where('po_check','on');
                    foreach ($iou_po as $key => $value) {
                        $po = IOUPO::find($value['id']);
                        if($po)
                        {
                            $po->aj_amount += $value['aj_amount'] ?? 0;
                            $po->aj_status = $po->aj_amount == $po->amount ? 2 : 1;
                            $po->save();
                        }
                    }

                    $rate = getExchangeRates($iou_data->pcr_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
                    $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;

                    $json_data = (object)[
                        'source_point' => 'IOU ADJUSTMENT',
                        'show_json_data' => 1,
                        'details' => [
                            ['key'=> 'IOU NO.','value'=> $iou_data->iou_code],
                            ['key'=> 'EMPLOYEE','value'=> $iou_data->employee->name.' ['.$iou_data->employee->associate_id.']'],
                            ['key'=> 'AMOUNT','value'=> $request->total_aj_amount],
                            ['key'=> 'IOU ADJUSTMENT','value'=> 'YES'],
                        ],
                        'subject_id' => $iou_data->id,
                        'subject_type' => 'iou_adjustment'
                    ];

                    $item_data = [];
                    array_push($item_data, [
                        'cost_centre_id' => $iou_data->cost_center_id,
                        'chart_of_account_id' => $grir_id,
                        'debit' => $request->total_aj_amount,
                        'credit' => 0,
                        'narration' => "IOU :: $iou_data->iou_code GR/IR Adjustment ",
                        'type' => 'iou_adjustment',
                        'source' => $iou_data->id,
                    ]);
                    array_push($item_data, [
                        'cost_centre_id' => $iou_data->cost_center_id,
                        'chart_of_account_id' => $iou_data->dr_coa_id,
                        'debit' => 0,
                        'credit' => $request->total_aj_amount,
                        'narration' => "IOU :: $iou_data->iou_code Employee Adjustment  ". $iou_data->employee->name.' ['.$iou_data->employee->associate_id.']',
                        'type' => 'iou_adjustment',
                        'source' => $iou_data->id
                    ]);
                    $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'IOU Adjustment', $item_data,$exchangeRateId, 0, 0, 0, $iou_data->cost_center_id, $json_data);

                    EmployeeLedger::create([
                        'employee_id' => $iou_data->employee_id,
                        'date' => date('Y-m-d'),
                        'debit' => 0,
                        'credit' => $request->total_aj_amount,
                        'payment_type' => 'cash',
                        'payment_details' => 'IOU Adjustment',
                        'notes' => "IOU :: $iou_data->iou_code Adjustment to GR/IR By Employee ". $iou_data->employee->name.' ['.$iou_data->employee->associate_id."]",
                        'bank_account_id' => 0,
                        'exchange_rate_id' => $exchangeRateId,
                        'subject_type' => 'App\Models\PmsModels\IOU',
                        'subject_id'   => $iou_data->id
                    ]);
                    $data['status'] = 'success';
                    $data['message'] = 'Data has been saved';
                }else{
                    $data['message'] = 'Failed to save';
                }
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function show(int $id)
    {
        $data['status'] = 'error';
        try {
            $data['iou'] = IOUAdjustment::with('po','receiver','approver','debit_coa','credit_coa')->findOrFail($id);
            if($data['iou'])
            {
                $data['status'] = 'success';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

}
