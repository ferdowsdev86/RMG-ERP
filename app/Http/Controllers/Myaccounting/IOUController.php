<?php
namespace App\Http\Controllers\Myaccounting;

use DB;
use Illuminate\Http\Request;
use App\Models\PmsModels\IOU;
use App\Models\PmsModels\Suppliers;
use App\Models\PmsModels\Accounts\Tag;
use App\Http\Controllers\BaseController;
use App\Models\PmsModels\EmployeeLedger;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\SupplierPayment;
use App\Models\PmsModels\Accounts\Company;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\CurrencyType;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Accounts\AdvanceCategory;

class IOUController extends BaseController
{
    protected $model;
    protected $financeService;
    protected const payment_types = ['cash','cheque','bank-transfer'];
    public function __construct(IOU $model,FinanceService $financeService)
    {
        $this->model = $model;
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
    }

    public function index()
    {
        $data['title'] = 'IOU LIST';
        return view('accounting.backend.pages.iou.index',$data);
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
                if(auth()->user()->canany(['finance-iou-edit']) &&  $value->approval_status == 0){
                    $action .= ' <a class="dropdown-item btn btn-sm" href="'.url("accounting/iou/$value->id/edit").'"><i class="fa fa-edit text-primary mr-2"></i> Edit</a>';
                }
                if(auth()->user()->canany(['finance-iou-view'])){
                    $action .= ' <a class="dropdown-item btn btn-sm view_item" href="javascript:void(0);" data-id="'.$value->id.'" data-code="'.$value->iou_code.'"><i class="fa fa-eye text-warning mr-2"></i> View</a>';
                }
                if(auth()->user()->canany(['finance-iou-edit']) && $value->approval_status == 0){
                    $action .= ' <a class="dropdown-item btn btn-sm reject_item" href="javascript:void(0);" data-id="'.$value->id.'" data-code="'.$value->iou_code.'" ><i class="fa fa-undo text-danger mr-2"></i> Reject</a>';
                }
                $no++;
                $row = [];
                $row[] = $no;
                $row[] = '<a class="view_item" href="javascript:void(0);" data-code="'.$value->iou_code.'" data-id="'.$value->id.'">'.$value->iou_code.'</a>';
                $row[] = $value->iou_date;
                $row[] = collect($value->ijo)->count() > 0 ? collect($value->ijo)->first()->total_ijo : 0;
                $row[] = $value->total_amount;
                $row[] = optional($value->receiver)->name.' ('.optional($value->receiver)->associate_id.')';
                $row[] = $value->payment_type ? optional($value->approver)->name.' ('.optional($value->approver)->associate_id.')' : '';
                $row[] = $value->approved_date ? date('d-M-Y',strtotime($value->approved_date)) : '';
                $row[] = $value->payment_type ? ucfirst(str_replace('-',' ',$value->payment_type)) : '';
                $row[] = $value->approval_status == 0 ? "<span class='btn btn-sm btn-warning'>Pending</span>" : ($value->approval_status == 1 ? "<span class='btn btn-sm btn-success'>Approved</span>" : "<span class='btn btn-sm btn-danger'>Rejected</span>");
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

            $iou_data = IOU::with('po','receiver')->find($id);
            $cost_center = CostCentre::find(collect($iou_data->po)->first()->cost_centre_id);
            $company = Company::where('id', $cost_center->company_id)->first();
            $accountDefaultSettings = accountDefaultSettings();
            $data = [
                'title' => 'IOU Advance Entry',
                'accountDefaultSettings' => $accountDefaultSettings,
                'systemCurrency' => systemCurrency($accountDefaultSettings['currency_id'], $accountDefaultSettings),
                'company' => $company,
                'tags' => Tag::all(),
                'fiscalYear' => getActiveFiscalYear($company->id),
                'currencyTypes' => CurrencyType::with(['currencies'])->get(),
                'costCentres' => getCostCentres(true, $company->id),
                'chartOfAccountsOptions' => chartOfAccountsOptions([], 0, 0, getAllGroupAndLedgers()),
                'iou_data' => $iou_data,
                'advanceCategories' => AdvanceCategory::all(),
                'receving_coa' => ChartOfAccount::where('code',1020608)->selectRaw("id,name,code")->first(),
                'payment_type' => self::payment_types
            ];
            // dd($data);
            return view('accounting.backend.pages.iou.create', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }


    public function update(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {

            $iou_data = IOU::findOrFail($request->update_id)->update(collect($request->all())
            ->except(['update_id'])->merge(['approval_status'=>'1','approved_by'=>auth()->user()->id])->all());

            if($iou_data)
            {
                $iou = IOU::with(['employee','po','fiscalYear','cost_center','currency','debit_coa','credit_coa'])->findOrFail($request->update_id);
                PurchaseOrder::whereIn('id',collect($iou->po)->pluck('id')->all())->update([
                    'is_send'     =>   'yes',
                    'cash_status' => "approved",
                ]);

                SupplierPayment::where('purchase_order_id',collect($iou->po)->pluck('id')->all())
                    ->where('bill_type', "po-advance")
                    ->update([
                        'status' =>"audited",
                    ]);


                $rate = getExchangeRates($request->pcr_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
                $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;

                $json_data = (object)[
                    'source_point' => 'GIT Bank Acceptance',
                    'show_json_data' => 1,
                    'details' => [
                        ['key'=> 'IOU NO.','value'=> $iou->iou_code],
                        ['key'=> 'EMPLOYEE','value'=> $iou->employee->name.' ['.$iou->employee->associate_id.']'],
                        ['key'=> 'AMOUNT','value'=> $iou->total_rcvd_amount],
                        ['key'=> 'EMPLOYEE ADVANCE','value'=> 'YES'],
                    ],
                    'subject_id' => $iou->id,
                    'subject_type' => 'iou'
                ];

                $item_data = [];
                array_push($item_data, [
                    'cost_centre_id' => $iou->cost_center_id,
                    'chart_of_account_id' => $iou->dr_coa_id,
                    'debit' => $iou->total_rcvd_amount,
                    'credit' => 0,
                    'narration' => "IOU :: $iou->iou_code Employee Advance To ". $iou->employee->name.' ['.$iou->employee->associate_id.']',
                    'type' => 'iou',
                    'source' => $iou->id,
                ]);
                array_push($item_data, [
                    'cost_centre_id' => $iou->cost_center_id,
                    'chart_of_account_id' => $iou->cr_coa_id,
                    'debit' => 0,
                    'credit' => $iou->total_rcvd_amount,
                    'narration' => "IOU :: $iou->iou_code Employee Advance Paid By ".$iou->credit_coa->name.' ['.$iou->credit_coa->code.']',
                    'type' => 'iou',
                    'source' => $iou->id
                ]);
                $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'IOU', $item_data,$exchangeRateId, 0, 0, 0, $iou->cost_center_id, $json_data);
                $bank_account = BankAccount::where('chart_of_account_id',$iou->cr_coa_id)->first();
                EmployeeLedger::create([
                    'employee_id' => $iou->employee_id,
                    'date' => date('Y-m-d',strtotime($iou->approved_date)),
                    'debit' => $iou->total_rcvd_amount,
                    'credit' => 0,
                    'payment_type' => $iou->payment_type,
                    'payment_details' => 'IOU Employee Advance Payment',
                    'notes' => "IOU :: $iou->iou_code Employee Advance To ". $iou->employee->name.' ['.$iou->employee->associate_id."] Paid By ".$iou->credit_coa->name.' ['.$iou->credit_coa->code.']',
                    'bank_account_id' => $bank_account ? $bank_account->id : 0,
                    'exchange_rate_id' => $exchangeRateId,
                    'subject_type' => 'App\Models\PmsModels\IOU',
                    'subject_id'   => $iou->id
                ]);
                $data['status'] = 'success';
                $data['message'] = 'Data has been saved';
            }else{
                $data['message'] = 'Failed to save';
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
            $data['iou'] = IOU::with('po','receiver','approver','debit_coa','credit_coa')->findOrFail($id);
            if($data['iou'])
            {
                $data['status'] = 'success';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function reject_iou(int $id)
    {
        $data['status'] = 'error';
        try {
            $status_update = IOU::find($id)->update(['approval_status'=>'2']);
            if($status_update)
            {
                $data['status'] = 'success';
                $data['message'] = 'Rejected successfully';
            }else{
                $data['message'] = 'Failed to reject!';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
