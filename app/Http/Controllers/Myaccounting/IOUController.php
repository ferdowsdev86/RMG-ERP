<?php
namespace App\Http\Controllers\Myaccounting;

use DB;
use App\User;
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
use App\Models\PmsModels\Accounts\ChequeRegister;
use App\Models\PmsModels\Accounts\ChequeBookPage;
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

    public function iou_payment_monitoring(){
        $uri_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri_segments = explode('/', $uri_path);
        $data['title'] = 'IOU Payment Monitoring List';
        $data['departments'] = department_by_id();
        $data['units'] = unit_by_id();
        $data['users'] = User::permission(['Bill Approval Settlement','Bill Approval Finance', 'IOU List', 'IOU Monitoring'])->get();
        $data['layout_load'] = $uri_segments[1];
        return view('accounting.backend.pages.iou.payment-monitoring',$data);
    }

    public function payment_monitoring_datatable(Request $request){
        if($request->ajax()){
            if (!empty($request->iou_no)) {
                $this->model->setIOUCode($request->iou_no);
            }
            if (!empty($request->unit_id)) {
                $this->model->setUnitID($request->unit_id);
            }
            if (!empty($request->department_id)) {
                $this->model->setDepartmentID($request->department_id);
            }
            if (!empty($request->iou_from_date)) {
                $this->model->setFromDate($request->iou_from_date);
            }
            if (!empty($request->iou_to_date)) {
                $this->model->setToDate($request->iou_to_date);
            }
            if (!empty($request->paid_from_date)) {
                $this->model->setPaidFromDate($request->paid_from_date);
            }
            if (!empty($request->paid_to_date)) {
                $this->model->setPaidToDate($request->paid_to_date);
            }
            if (!empty($request->user_id) && count(collect($request->user_id)->filter()->all()) > 0) {
                $this->model->setUserID($request->user_id);
            }
            if (!empty($request->paidby) && count(collect($request->paidby)->filter()->all()) > 0) {
                $this->model->setPaidBy($request->paidby);
            }
            $this->set_datatable_default_properties($request);//set datatable default properties
            $list = $this->model->getDatatableListFinance();//get table data
            $data = [];
            $no = $request->input('start');
            $total_amount = $paid_amount = $payable_amount = $adjusted_amount = $due_amount = 0;
            foreach ($list as $value) {
                $total_amount += $value->total_amount;
                $paid_amount += $value->paid_amount;
                $payable_amount += $value->total_amount - $value->paid_amount;
                $adjusted_amount += $value->total_rcvd_amount;
                $due_amount += $value->total_amount - $value->total_rcvd_amount;
                $no++;
                $row = [];
                $row[] = $no;
                $row[] = $value->hr_unit_short_name;
                $row[] = '<a class="view_item font-weight-bold" href="javascript:void(0);" data-code="'.$value->iou_code.'" data-id="'.$value->id.'">'.$value->iou_code.'</a>';
                $row[] = $value->emp_name.'<br> ('.$value->emp_associate_id.')<br>'.(isset($departments[$value->as_department_id]) ? $departments[$value->as_department_id]['hr_department_name'] : '');
                $row[] = $value->approval_status == 1 && $value->cr_coa_id ? date('d-M-y',strtotime($value->paid_date)).' '.date('h:i A',strtotime($value->paid_date)) : '';
                $row[] = number_format($value->total_amount,2,'.',',');
                $row[] = number_format($value->paid_amount,2,'.',',');
                $row[] = number_format($value->total_amount - $value->paid_amount,2,'.',',');
                $row[] = number_format($value->total_rcvd_amount,2,'.',',');
                $row[] = $value->paid_status > 0 ? number_format($value->total_amount - $value->total_rcvd_amount,2,'.',',') : '0.00';
                $data[] = $row;
            }

            $row1 = [];
            $row1[] = '';
            $row1[] = '';
            $row1[] = '';
            $row1[] = '';
            $row1[] = '<label class="font-weight-bold">Total</label>';
            $row1[] = "<label class='font-weight-bold'>". number_format($total_amount,2,'.',',') ."</label>";
            $row1[] = "<label class='font-weight-bold'>". number_format($paid_amount,2,'.',',') ."</label>";
            $row1[] = "<label class='font-weight-bold'>". number_format($payable_amount ,2,'.',',') ."</label>";
            $row1[] = "<label class='font-weight-bold'>". number_format($adjusted_amount,2,'.',',') ."</label>";
            $row1[] = "<label class='font-weight-bold'>". number_format($due_amount,2,'.',',') ."</label>";
            $data[] = $row1;
            
            return $this->datatable_draw($request->input('draw'),$this->model->count_all_finance(),
            $this->model->count_filtered_finance(), $data);
        }
    }

    public function index()
    {
        $data['title'] = 'IOU List';
        $data['departments'] = department_by_id();
        $data['units'] = unit_by_id();
        $data['users'] = User::permission(['Bill Approval Settlement','Bill Approval Finance'])->get();
        return view('accounting.backend.pages.iou.index',$data);
    }

    public function dataTable(Request $request)
    {
        if($request->ajax()){
            //dd($request->all());
            $departments = department_by_id();
            if (!empty($request->iou_no)) {
                $this->model->setIOUCode($request->iou_no);
            }
            if (!empty($request->unit_id)) {
                $this->model->setUnitID($request->unit_id);
            }
            if (!empty($request->cash_refund)) {
                $this->model->setCashRefund($request->cash_refund);
            }
            if (!empty($request->department_id)) {
                $this->model->setDepartmentID($request->department_id);
            }
            if (!empty($request->iou_from_date)) {
                $this->model->setFromDate($request->iou_from_date);
            }
            if (!empty($request->iou_to_date)) {
                $this->model->setToDate($request->iou_to_date);
            }
            if (!empty($request->paid_from_date)) {
                $this->model->setPaidFromDate($request->paid_from_date);
            }
            if (!empty($request->paid_to_date)) {
                $this->model->setPaidToDate($request->paid_to_date);
            }
            if (!empty($request->user_id) && count(collect($request->user_id)->filter()->all()) > 0) {
                $this->model->setUserID($request->user_id);
            }
            if (!empty($request->paidby) && count(collect($request->paidby)->filter()->all()) > 0) {
                $this->model->setPaidBy($request->paidby);
            }
            $this->set_datatable_default_properties($request);//set datatable default properties
            $list = $this->model->getDatatableListFinance();//get table data

            $data = [];
            $no = $request->input('start');
            foreach ($list as $value) {
                // dd(optional($value->cost_center->unit));
                $action = '';
                if(auth()->user()->canany(['Finance IOU Edit','Finance IOU Payment']) && $value->approval_status == 1 && $value->paid_status != 2){
                    $action .= ' <a class="dropdown-item btn btn-sm" target="_blank" href="'.url("accounting/iou/$value->id/edit").'"><i class="fa fa-edit text-primary mr-2"></i> Payment</a>';
                }
                if(auth()->user()->canany(['Finance IOU View'])){
                    $action .= ' <a class="dropdown-item btn btn-sm view_item" href="javascript:void(0);" data-id="'.$value->id.'" data-code="'.$value->iou_code.'"><i class="fa fa-eye text-warning mr-2"></i> View</a>';
                }
                if($value->iou_category == 0 && auth()->user()->canany(['Finance IOU Edit']) && !in_array($value->aj_status,[1,2])){
                    $action .= ' <a class="dropdown-item btn btn-sm cancel_item" href="javascript:void(0);" data-id="'.$value->id.'" data-code="'.$value->iou_code.'"><i class="fa fa-money text-success mr-2"></i> Cash Refund</a>';
                }

                $due = $value->paid_status > 0 && $value->aj_status == 1 ? $value->total_amount - $value->total_rcvd_amount : 0;

                $no++;
                $row = [];
                $row[] = $no;
                $row[] = $value->hr_unit_short_name;
                $row[] = $due > 0 && isset($request->cash_refund) && $request->cash_refund == 'on' ? "<input type='checkbox' class='single-iou-select iou-adjust-".$value->id."' data-price='".$due."' data-code='".$value->iou_code."' data-id='".$value->id."'>" : "";
                $row[] = '<a class="view_item font-weight-bold" href="javascript:void(0);" data-code="'.$value->iou_code.'" data-id="'.$value->id.'">'.$value->iou_code.'</a>';
                $row[] = "<table class='table table-borderless table-sm w-100 m-0'>
                <tr><td class='text-left p-0' width='30%'><b>Request</b></td><td width='5%'><b>:</b></td><td width='65%' class='text-right p-0'>".(number_format($value->total_amount,2,'.',','))."</td></tr>
                <tr><td class='text-left p-0'><b>Paid</b></td><td><b>:</b></td><td class='text-right p-0'>".(number_format($value->paid_amount,2,'.',','))."</td></tr>
                <tr><td class='text-left p-0'><b>Payable</b></td><td><b>:</b></td><td class='text-right p-0'>".(number_format($value->total_amount - $value->paid_amount,2,'.',','))."</td></tr>
                </table>";
                $row[] = "<table class='table table-borderless table-sm w-100 m-0'>
                <tr><td class='text-left p-0' width='30%'><b>Adjusted</b></td><td width='5%'><b>:</b></td><td width='65%' class='text-right p-0'>".(number_format($value->total_rcvd_amount,2,'.',','))."</td></tr>
                <tr><td class='text-left p-0'><b>Due</b></td><td><b>:</b></td><td class='text-right p-0'>".($value->paid_status > 0 ? number_format($value->total_amount - $value->total_rcvd_amount,2,'.',',') : '0.00')."</td></tr>
                </table>";
                $row[] = $value->emp_name.'<br> ('.$value->emp_associate_id.')<br>'.(isset($departments[$value->as_department_id]) ? $departments[$value->as_department_id]['hr_department_name'] : '');
                $row[] = $value->hod_name.'<br> ('.$value->hod_associate_id.')<br>'.date('d-M-y',strtotime($value->finance_sent_dt)).'<br>'.date('h:i:s A',strtotime($value->finance_sent_dt));

                if(auth()->user()->canany(['Finance IOU Approve']) && $value->approval_status == 0){
                    $row[] = "<select class='form-control iou_approval_status' style='width:110;' id='iou_approval_status_.$value->id.' onchange='ChangeApprovalStatus(this.value,$value->id,`$value->iou_code`)'>
                    <option value='0' data-id='$value->id'>Pending</option>
                    <option value='1' data-id='$value->id'>Approve</option>
                    <option value='2' data-id='$value->id'>Reject</option>
                    </select>";
                }else{
                    $row[] = $value->approval_status == 0 ? "<span class='badge badge-warning'>Pending</span>" : ($value->approval_status == 1 ? "<span class='badge badge-success'>Approved</span>" : "<span class='badge badge-danger'>Rejected</span>");
                }
                $row[] = $value->approval_status != 0 ? $value->approver_name.'<br> ('.$value->approver_associate_id.')<br>' .date('d-M-y',strtotime($value->approved_date)).'<br>'.date('h:i:s A',strtotime($value->approved_date)) : '';
                $row[] = $value->approval_status == 1 && $value->cr_coa_id ? $value->paidby_name.'<br> ('.$value->paidby_associate_id.')<br>' .date('d-M-y',strtotime($value->paid_date)).'<br>'.date('h:i:s A',strtotime($value->paid_date)) : '';
                $row[] = $value->paid_status == 2 ? "<span class='badge badge-success'>Full</span>" : ($value->paid_status == 1 ? "<span class='badge badge-warning'>Partial</span>" : "<span class='badge badge-danger'>Pending</span>");
                $row[] = $value->aj_status == 2 ? "<span class='badge badge-success'>Full</span>" : ($value->aj_status == 1 ? "<span class='badge badge-warning'>Partial</span>" : "<span class='badge badge-danger'>Pending</span>");
                $row[] = action_button($action);//custom helper function for action button
                $data[] = $row;
            }
            return $this->datatable_draw($request->input('draw'),$this->model->count_all_finance(),
            $this->model->count_filtered_finance(), $data);
        }
    }

    public function edit(int $id)
    {
        try{
            $iou_data = IOU::with(['po','receiver','unit','employee'])->find($id);
            if($iou_data->iou_category == 1){
                $coa_code = 1020612;
                $cost_center = CostCentre::find($iou_data->cost_center_id);
            }else{
                $coa_code = 1020608;
                $cost_center = CostCentre::find(collect($iou_data->po)->first()->cost_centre_id);
            }
            if($iou_data != null && $iou_data['iou_category'] == '1'){
                $employee = DB::table('hr_as_basic_info')->select('as_name', 'associate_id', 'as_department_id', 'as_designation_id')->where('associate_id', $iou_data->employee->associate_id)->first();
                $iou_data['name'] = $employee->as_name??null;
                $iou_data['associate_id'] = $employee->associate_id??null;
                $iou_data['department'] = department_by_id()[$employee->as_department_id]['hr_department_name']??null;
                $iou_data['designation'] = designation_by_id()[$employee->as_designation_id]['hr_designation_name']??null;
            }

            //dd(collect($iou_data->po)->first()->cost_centre_id);
            $company = Company::where('id', $cost_center->company_id)->first();
            $accountDefaultSettings = accountDefaultSettings();
            $banks = DB::table('pms.bank_accounts as b')
                ->leftJoin('hr_unit as u','b.unit_id','u.hr_unit_id')
                ->selectRaw("b.*,CONCAT(CONCAT(CONCAT(b.bank_name,' (',b.number),') [', u.hr_unit_short_name),']') as bank")
                ->get();
            // return $banks;
            $data = [
                'title' => 'IOU Payment Entry',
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
                'receving_coa' => ChartOfAccount::where('code', $coa_code)->selectRaw("id,name,code")->first(),
                'payment_type' => self::payment_types,
                'cash_ledgers' => get_cash_ledgers(),
                'banks' => $banks
            ];

            return view('accounting.backend.pages.iou.create', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }


    public function update(Request $request)
    {
        $data['status'] = 'error';
        //dd($request->all());
        DB::beginTransaction();
        try {
            $iou_data = IOU::with('employee')->findOrFail($request->update_id);
            //return $iou_data;
            if($iou_data && $iou_data->paid_status != 2)
            {
                $paid_amount = ($iou_data->paid_amount ?? 0) + $request->payable_amount;
                if($iou_data->iou_category == 0){
                    $user_due = number_format(employee_due($iou_data->created_by),2,'.','');
                    $iou_limit = $iou_data->employee->iou_limit ?? 0;
                    if(($paid_amount+$user_due) > $iou_limit)
                    {
                        $text = "IOU Limit is $iou_limit.";
                        if($user_due > 0)
                        {
                            $text .= $iou_data->employee->name." Previous due $user_due.";
                        }
                        $text .= "Exceeding the IOU limit, this amount cannot be paid. You can only pay ".($iou_limit-$user_due)." now.";
                        $data['message'] = $text;
                        return response()->json($data);
                    }
                }

                $paid_status = $paid_amount >= $iou_data->total_amount ? 2 : 1;
                $request['cr_coa_id'] = $request->cash_ledger;
                $iou_data->update(collect($request->all())
                ->except(['update_id', 'employee_id', 'total_amount','payable_amount','due_amount','paid_amount', 'cash_ledger','bank_id','payment_type','cheque_type','cheque_number'])->merge(['paid_by'=>auth()->user()->id,'paid_date'=>date('Y-m-d H:i:s'),'paid_amount'=>$paid_amount,'paid_status'=>$paid_status])->all());
                $iou = IOU::with(['employee','po','fiscalYear','cost_center','currency','debit_coa','credit_coa'])->findOrFail($request->update_id);
                //return $iou;
                PurchaseOrder::whereIn('id',collect($iou->po)->pluck('id')->all())->update([
                    'cash_status' => "approved",
                ]);
                $rate = getExchangeRates($request->pcr_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
                $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
                $employeeName = $iou->employee->name;
                $employeeId = $iou->employee->associate_id;
                if($iou_data->iou_category == 1){
                    $narrationTitle = 'IOU-LOAN';
                    $paymentDetails = 'IOU Employee Loan Payment';
                    $narrationHead = "IOU-LOAN :: $iou->iou_code Employee Loan To ". $employeeName.' ['.$employeeId.']';
                    $notes = "IOU-LOAN :: $iou->iou_code Employee Loan To ". $employeeName.' ['.$employeeId."] Paid By ".$iou->credit_coa->name.' ['.$iou->credit_coa->code.']';
                }else{
                    $narrationTitle = 'IOU';
                    $paymentDetails = 'IOU Employee Advance Payment';
                    $narrationHead = "IOU :: $iou->iou_code Employee Advance To ". $employeeName.' ['.$employeeId.']';
                    $notes = "IOU :: $iou->iou_code Employee Advance To ". $employeeName.' ['.$employeeId."] Paid By ".$iou->credit_coa->name.' ['.$iou->credit_coa->code.']';
                }
                $keyEmp = $iou_data->iou_category == 1?'EMPLOYEE LOAN':'EMPLOYEE ADVANCE';
                $json_data = (object)[
                    'source_point' => $iou_data->iou_category == 1?'IOU EMPLOYEE LOAN':'IOU EMPLOYEE ADVANCE',
                    'show_json_data' => 1,
                    'details' => [
                        ['key'=> 'IOU NO.','value'=> $iou->iou_code],
                        ['key'=> 'EMPLOYEE','value'=> $employeeName.' ['.$employeeId.']'],
                        ['key'=> 'AMOUNT','value'=> $request->payable_amount],
                        ['key'=> $keyEmp,'value'=> 'YES'],
                    ],
                    'subject_id' => $iou->id,
                    'unit_id' => $iou->hr_unit_id,
                    'subject_type' => strtolower($narrationTitle)
                ];

                $item_data = [];
                
                array_push($item_data, [
                    'cost_centre_id' => $iou->cost_center_id,
                    'chart_of_account_id' => $iou->dr_coa_id,
                    'debit' => $request->payable_amount,
                    'credit' => 0,
                    'narration' => $narrationHead,
                    'type' => strtolower($narrationTitle),
                    'source' => $iou->id,
                    'unit_id' => $iou->hr_unit_id
                ]);

                $credit_acc = $iou->cr_coa_id;
                $cont = 'Cash';
                $bank_info = "";
                if($request->payment_type == 'cheque'){
                    $bank_info = BankAccount::find($request->bank_id);
                    $credit_acc = $bank_info->chart_of_account_id;
                    $cont = 'CQ#'.$request->cheque_number;
                }

                array_push($item_data, [
                    'cost_centre_id' => $iou->cost_center_id,
                    'chart_of_account_id' => $credit_acc,
                    'debit' => 0,
                    'credit' => $request->payable_amount,
                    'narration' => $narrationTitle." :: $iou->iou_code paid through ".$cont,
                    'type' => strtolower($narrationTitle),
                    'source' => $iou->id,
                    'unit_id' => $iou->hr_unit_id
                ]);
                // dd($item_data);

                $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', $narrationTitle.', '.$narrationHead, $item_data,$exchangeRateId, 0, 0, 0, $iou->cost_center_id, $json_data);
                if($journal['success'] == true){
                    if(!EmployeeLedger::where([['subject_id',$iou->id],['employee_id',$iou->employee_id], ['debit','>',0]])->exists())
                    {
                        EmployeeLedger::create([
                            'employee_id' => $iou->employee_id,
                            'date' => date('Y-m-d',strtotime($iou->approved_date)),
                            'debit' => $request->payable_amount,
                            'credit' => 0,
                            'payment_type' => $iou->payment_type,
                            'payment_details' => $paymentDetails,
                            'notes' => $notes,
                            'bank_account_id' => $bank_info ? $bank_info->id : 0,
                            'exchange_rate_id' => $exchangeRateId,
                            'subject_type' => 'App\Models\PmsModels\IOU',
                            'subject_id'   => $iou->id,
                            'entry_id' => $journal['entry']->id
                        ]);
                    }

                    if($request->payment_type == 'cheque'){
                        $journal_ids[] = [
                            "entry_id" => $journal['entry']->id,
                            "code" => $journal['entry']->code
                        ];
                        $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
                        ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
                        ->leftJoin('pms.cheque_registers as cr','cbp.id','cr.cheque_book_page_id')
                        ->where('cb.bank_account_id', $request->bank_id)
                        ->where('cbp.is_damaged','<>',1)
                        ->whereNull('cr.id')
                        ->select('cbp.*')
                        ->orderBy('cbp.id','asc')
                        ->first();

                        if($cheque_book_page){
                            $cheque_type = $request->cheque_type;
                            $beneficiary = User::find($iou->employee_id);                        
                            $cq_data = [
                                'bank_account_id' => $request->bank_id,
                                'entry_id' => $journal['entry']->id,
                                'supplier_ledger_id' => NULL,
                                'cheque_number' => $cheque_book_page->page_number,
                                'cheque_date' => date('Y-m-d', strtotime($iou->approved_date)),
                                'source' => 'bank-payment',
                                'type' => $request->cheque_type,
                                'debit_credit' => 'C',
                                'amount' => $request->payable_amount,
                                'narration' => $narrationTitle." :: $iou->iou_code paid",
                                'cheque_book_page_id' => $cheque_book_page->id,
                                'subject_type' => 'App\User',
                                'subject_id' => $iou->employee_id,
                                'beneficiary' => $cheque_type == 'cash' ? 'CASH' : ($beneficiary ? $beneficiary->name : NULL),
                                'tax' => 0,
                                'vat' => 0,
                                'json_journal' => json_encode($journal_ids)
                            ];

                            $register = ChequeRegister::create($cq_data);

                            if($register){
                                ChequeBookPage::find($cheque_book_page->id)->update([
                                    'entry_id' => $journal['entry']->id,
                                    'json_journal' => json_encode($journal_ids)
                                ]);
                            }else{
                                DB::rollback();
                                $data['status'] = 'error';
                                $data['message'] = 'Cheque book register failed';
                                return $data;
                            }
                        }else{
                            DB::rollback();
                            $data['status'] = 'error';
                            $data['message'] = 'No cheque book page available';
                            return $data;
                        }
                    }

                    $data['status'] = 'success';
                    $data['message'] = 'Data has been saved';
                }else{
                    DB::rollback();
                    $data['message'] = 'Failed to create journal';
                    return response()->json($data);
                }
            }else{
                $data['message'] = 'IOU Data Payment Fully Done';
            }
            //dd('ok');
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function iou_cash_adjustment(Request $e){
        //dd($e->all());
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $iou_cash_adjustments = $e->iou_adjust_id;
            $iou_codes = '';
            $iou_adj_amounts = 0;
            $cost_center = "";
            $cr_account = $dr_account = "";
            $employee_info = "";
            $emp_id = "";
            for($i = 0; $i < count($iou_cash_adjustments); $i++){
                $iou_data = IOU::findOrFail($iou_cash_adjustments[$i]);
                $amount = $e->iou_adjust_amount[$i] + $iou_data->total_rcvd_amount;

                if($iou_data && in_array($iou_data->paid_status,[1,2]) && $iou_data->aj_status == 1){
                    $iou_codes .= $iou_data->iou_code.', ';
                    $iou_adj_amounts += $e->iou_adjust_amount[$i];
                    $cost_center = $iou_data->cost_center_id;
                    $cr_account = $iou_data->cr_coa_id;
                    $dr_account = $iou_data->dr_coa_id;
                    $employee_info = $iou_data->employee;
                    $emp_id = $iou_data->employee_id;
                    
                    $iou_data->update([
                        'total_rcvd_amount' => $amount,
                        'aj_status' => 2
                    ]);
                }    
            }

            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            $json_data = (object)[
                'source_point' => 'IOU CASH REFUNDED',
                'show_json_data' => 1,
                'details' => [
                    ['key'=> 'IOU NO.','value'=> rtrim($iou_codes, ', ')],
                    ['key'=> 'EMPLOYEE','value'=> $employee_info->name.' ['.$employee_info->associate_id.']'],
                    ['key'=> 'AMOUNT','value'=> $iou_adj_amounts],
                    ['key'=> 'DATE','value'=> date('d-M-Y')],
                ],
                'subject_id' => '',
                'subject_type' => 'iou_cash_refunded'
            ];

            $item_data = [];
            array_push($item_data, [
                'cost_centre_id' => $cost_center,
                'chart_of_account_id' => $dr_account,
                'debit' => $iou_adj_amounts,
                'credit' => 0,
                'narration' => "IOU :: ".rtrim($iou_codes, ', ')." cash debit ",
                'type' => 'iou_cash_refunded',
                'source' => ''
            ]);
            array_push($item_data, [
                'cost_centre_id' => $cost_center,
                'chart_of_account_id' => $cr_account,
                'debit' => 0,
                'credit' => $iou_adj_amounts,
                'narration' => "IOU :: ".rtrim($iou_codes, ', ')." employee advance credit ". $employee_info->name.' ['.$employee_info->associate_id.']',
                'type' => 'iou_cash_refunded',
                'source' => '',
            ]);

            $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'IOU CASH REFUNDED', $item_data,$exchangeRateId, 0, 0, 0,$cost_center, $json_data);
            if($journal['success'] == true){
                EmployeeLedger::create([
                    'employee_id' => $emp_id,
                    'date' => date('Y-m-d'),
                    'debit' => 0,
                    'credit' => $iou_adj_amounts,
                    'payment_type' => 'cash',
                    'payment_details' => 'IOU Cash Refunded',
                    'notes' => "IOU :: ".rtrim($iou_codes, ', ')." cash refunded",
                    'bank_account_id' => 0,
                    'exchange_rate_id' => $exchangeRateId,
                    'subject_type' => 'App\Models\PmsModels\IOU',
                    'subject_id'   => '',
                    'entry_id' => $journal['entry']->id
                ]);
                $data['status'] = 'success';
                $data['message'] = 'Data has been saved';
            }else{
                DB::rollback();
                $data['message'] = 'Failed to create journal';
                return response()->json($data);
            }
            
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function cancel_iou(int $id)
    {

        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $iou_data = IOU::findOrFail($id);
            if($iou_data && in_array($iou_data->paid_status,[1,2]) && !in_array($iou_data->aj_status,[1,2]))
            {
                $iou_data->update([
                    'total_rcvd_amount' => $iou_data->paid_amount,
                    'aj_status' => 2
                ]);
                $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
                $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
                $json_data = (object)[
                    'source_point' => 'IOU CASH REFUNDED',
                    'show_json_data' => 1,
                    'details' => [
                        ['key'=> 'IOU NO.','value'=> $iou_data->iou_code],
                        ['key'=> 'EMPLOYEE','value'=> $iou_data->employee->name.' ['.$iou_data->employee->associate_id.']'],
                        ['key'=> 'AMOUNT','value'=> $iou_data->paid_amount],
                        ['key'=> 'DATE','value'=> date('d-M-Y')],
                    ],
                    'subject_id' => $iou_data->id,
                    'subject_type' => 'iou_cash_refunded'
                ];

                $item_data = [];
                array_push($item_data, [
                    'cost_centre_id' => $iou_data->cost_center_id,
                    'chart_of_account_id' => $iou_data->cr_coa_id,
                    'debit' => $iou_data->paid_amount,
                    'credit' => 0,
                    'narration' => "IOU :: $iou_data->iou_code cash debit ",
                    'type' => 'iou_cash_refunded',
                    'source' => $iou_data->id
                ]);
                array_push($item_data, [
                    'cost_centre_id' => $iou_data->cost_center_id,
                    'chart_of_account_id' => $iou_data->dr_coa_id,
                    'debit' => 0,
                    'credit' => $iou_data->paid_amount,
                    'narration' => "IOU :: $iou_data->iou_code employee advance credit ". $iou_data->employee->name.' ['.$iou_data->employee->associate_id.']',
                    'type' => 'iou_cash_refunded',
                    'source' => $iou_data->id,
                ]);

                $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'IOU CASH REFUNDED', $item_data,$exchangeRateId, 0, 0, 0, $iou_data->cost_center_id, $json_data);
                if($journal['success'] == true){
                    if(!EmployeeLedger::where([['subject_id',$iou_data->id],['employee_id',$iou_data->employee_id], ['credit',$iou_data->paid_amount]])->exists())
                    {
                        EmployeeLedger::create([
                            'employee_id' => $iou_data->employee_id,
                            'date' => date('Y-m-d'),
                            'debit' => 0,
                            'credit' => $iou_data->paid_amount,
                            'payment_type' => 'cash',
                            'payment_details' => 'IOU Cash Refunded',
                            'notes' => "IOU :: $iou_data->iou_code cash refunded",
                            'bank_account_id' => 0,
                            'exchange_rate_id' => $exchangeRateId,
                            'subject_type' => 'App\Models\PmsModels\IOU',
                            'subject_id'   => $iou_data->id,
                            'entry_id' => $journal['entry']->id
                        ]);
                    }
                    $data['status'] = 'success';
                    $data['message'] = 'Data has been saved';
                }else{
                    DB::rollback();
                    $data['message'] = 'Failed to create journal';
                    return response()->json($data);
                }
            }else{
                $data['message'] = "IOU Cash Can\'t Refund!";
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
            $data['iou'] = IOU::with('po','employee', 'receiver','iou_approver','approver','paid_by','debit_coa','credit_coa','unit')->findOrFail($id);
            if($data['iou'])
            {
                if($data['iou']->iou_category == 1){
                    $employee = DB::table('hr_as_basic_info')->select('as_name', 'associate_id', 'as_department_id', 'as_designation_id')->where('associate_id', $data['iou']->employee->associate_id)->first();
                    $data['iou']->name = $employee->as_name??null;
                    $data['iou']->associate_id = $employee->associate_id??null;
                    $data['iou']->department = department_by_id()[$employee->as_department_id]['hr_department_name']??null;
                    $data['iou']->designation = designation_by_id()[$employee->as_designation_id]['hr_designation_name']??null;
                }
                $data['iou']->iou_date = date('d-M-Y',strtotime( $data['iou']->iou_date));
                $data['print_date'] = date('d-M-Y');
                $data['status'] = 'success';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function approval_iou($id,Request $request)
    {
        $data['status'] = 'error';
        try {
            $status = $request->status;
            $iou = IOU::with('employee')->find($id);
            if($iou->iou_category == 0){
                if($status == 1)
                {
                    $user_due = number_format(employee_due($iou->created_by),2,'.','');
                    $iou_limit = $iou->employee->iou_limit ?? 0;
                    if(($iou->total_amount+$user_due) > $iou_limit)
                    {
                        $text = "IOU Limit is $iou_limit.";
                        if($user_due > 0)
                        {
                            $text .= $iou->employee->name." Previous due $user_due.";
                        }
                        $text .= "Exceeding the IOU limit, cannot approve this $iou->total_amount amount. ";
                        $data['message'] = $text;
                        return response()->json($data);
                    }
                }
            }

            $iou->approval_status = $status;
            $iou->approved_by = auth()->user()->id;
            $iou->approved_date = date('Y-m-d H:i:s');
            if($iou->update())
            {
                if($iou->approval_status == 1)
                {
                    $users = User::permission('Finance IOU Payment')->get();
                    if(!$users->isEmpty())
                    {
                        $message= '<span class="notification-links" data-src="'.url('accounting/iou-list').'" data-title="IOU Payment">IOU No:'.$iou->iou_code.'.Waiting For Payment.</span>';
                        foreach ($users as $user) {
                            CreateOrUpdateNotification('',$user->id,$message,'unread','send-to-finance','');
                        }
                    }

                }

                $data['status'] = 'success';
                $data['message'] = 'Status Changed successfully';
            }else{
                $data['message'] = 'Failed!';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function departmentWiseEmployee(Request $request)
    {
        $departmentID = isset($request->department_id) ? $request->department_id : '';
        $users = DB::table('users as u')
        ->join('hr_as_basic_info as e','u.associate_id','e.associate_id')
        ->when(!empty($departmentID),function($q) use ($departmentID){
            $q->where('e.as_department_id',$departmentID);
        })
        ->selectRaw("u.id,CONCAT(u.name,' | ',u.associate_id) as name")
        ->get();
        return response()->json($users);
    }
}
