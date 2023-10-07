<?php

namespace App\Http\Controllers\BillTracking;

use App\User;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use Barryvdh\DomPDF\Facade as PDF;
use App\Http\Controllers\Controller;
use App\Models\Commercial\BTBMaster;
use Illuminate\Support\Facades\File;
use DB, Validator, Excel, ZipArchive;
use App\Models\BillTracking\BtInvoice;
use App\Models\Commercial\Bank\CmFile;
use App\Services\Common\CommonService;
use App\Models\BillTracking\AccountHead;
use App\Models\BillTracking\BillReceive;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\EmployeeLedger;
use App\Services\Finance\FinanceService;
use Illuminate\Database\Eloquent\Builder;
use App\Models\BillTracking\accountJournal;
use App\Models\BillTracking\Setup\BillType;
use App\Models\BillTracking\BillReceiveFile;
use App\Models\BillTracking\ChildAccountHead;
use App\Models\Commercial\CFImportBillMaster;
use App\Models\Commercial\ImportBillCategory;
use App\Models\BillTracking\BillTrackingTruck;
use App\Models\BillTracking\BillReceiveHistory;
use App\Models\BillTracking\BtCommercialInvoice;
use App\Models\BillTracking\Setup\TransportName;
use App\Models\Commercial\ImportBillCategoryType;
use App\Exports\BillReceive\BillReceiveReportExport;
use App\Models\Commercial\Setup\InsuranceCompanyName;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Http\Resources\BillTracking\BillReceiveDataTableCollection;

class BillReceiveController extends Controller
{
    protected $commService;
    protected $financeService;
    public function __construct(CommonService $commService,FinanceService $financeService)
    {
        $this->commService = $commService;
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
    }


    /**
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $data['billType'] = [];
        if (auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Developer')) {
            $data['billType'] = BillType::select('id', 'bill_type', 'department_id')->get();
        } else {
            if (count(auth()->user()->userPriorities) != 0) {
                $hr_department_ids = auth()->user()->userPriorities->pluck('hr_department_id')->unique()->toArray();
                $billType = BillType::select('id', 'bill_type', 'department_id')->where('department_id', '!=', null)->where('department_id', '!=', "")->get();
                $data['billType'] = collect($billType)->filter(function ($q) use ($hr_department_ids) {
                    $exist_department = array_intersect(json_decode($q->department_id), $hr_department_ids);
                    if (count($exist_department) > 0) {
                        return $q;
                    }
                })->values();
            } else {
                $departmentId = isset(auth()->user()->employee) && auth()->user()->employee != null ? auth()->user()->employee->as_department_id : '';
                if ($departmentId != '') {
                    $billType = BillType::select('id', 'bill_type', 'department_id')->where('department_id', '!=', null)->where('department_id', '!=', "")->get();
                    $data['billType'] = collect($billType)->filter(function ($q) use ($departmentId) {
                        if (in_array($departmentId, json_decode($q->department_id))) {
                            return $q;
                        }
                    })->values();
                }
            }
        }




        $data['supplier'] = collect(supplier_by_id())->where('status', 1)->values();
        $data['insurance_companies'] = InsuranceCompanyName::select('id','company_name')->get();
        $getAllGroupAndLedgers = getAllGroupAndLedgers();
        $data['chart_of_accounts'] = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);
        $data['getUser'] = User::pluck('name', 'id');
        $data['department'] = collect(department_by_id())->values();
        //        $data['accountHead'] = AccountHead::get();
        $data['unitList'] = Unit::get();


        // $data['billReceive'] = BillReceive::with('truck_no','bill_receive_history','supplier')->orderBy('id', 'desc')->get();
        $data['billReceive'] = [];
        return view('bill-tracking.bill_recieve', compact('data'));
    }

    public function transportInfo()
    {
        $transportSupplierData = [
            [
                "id" => "3274",
                "name" => "Perfect Transport Ltd",
                "cod" => "",
                "supplier" => "Perfect Transport Ltd",
            ],
            [
                "id" => "3275",
                "name" => "Oriental Transport Ltd",
                "cod" => "",
                "supplier" => "Oriental Transport Ltd",
            ],
            [
                "id" => "3276",
                "name" => "Jony Transport Ltd",
                "cod" => "",
                "supplier" => "Jony Transport Ltd",
            ],
            [
                "id" => "3277",
                "name" => "Sonali Transport Ltd",
                "cod" => "",
                "supplier" => "Sonali Transport Ltd",
            ],
            [
                "id" => "3278",
                "name" => "Shymoli Transport Ltd",
                "cod" => "",
                "supplier" => "Shymoli Transport Ltd",
            ],
            [
                "id" => "3279",
                "name" => "Driver Unnoyon Somiti",
                "cod" => "",
                "supplier" => "Driver Unnoyon Somiti",
            ],
            [
                "id" => "3280",
                "name" => "Arnisha Transport Ltd",
                "cod" => "",
                "supplier" => "Arnisha Transport Ltd",
            ],
            [
                "id" => "3281",
                "name" => "MBM Transport Ltd",
                "cod" => "",
                "supplier" => "MBM Transport Ltd",
            ],
            [
                "id" => "3282",
                "name" => "Arafat Alim Transport Ltd",
                "cod" => "",
                "supplier" => "Arafat Alim Transport Ltd",
            ],
            [
                "id" => "3283",
                "name" => "APL Logistics Ltd",
                "cod" => "",
                "supplier" => "APL Logistics Ltd",
            ],
        ];
        $suppliers = DB::connection("oracle")
            ->table("comp_lb")
            ->select(
                "id",
                "name",
                "cod",
                DB::raw("CONCAT(CONCAT(cod, ' | '), name) as supplier")
            )
            ->get();

        return collect($suppliers)
            ->merge($transportSupplierData)->unique('id')
            ->all();
    }

    public function list(Request $request)
    {
        $departmentId = isset(auth()->user()->employee) && auth()->user()->employee != null ? auth()->user()->employee->as_department_id : '';
        $query = BillReceive::query()->with('truck_no', 'bill_receive_history', 'supplier', 'bill_receive_file', 'transport_name', 'invoice', 'com_invoice');

        // if ($departmentId != '') {
        //     $query->where('department_id', $departmentId);
        // }
        if ($request->has('status')) {
            $query->whereIn('status', $request->get('status'));
        }

        if ($request->has('search') && trim($request->get('search')) != '') {
            $searchKey = trim($request->get('search'));

            $accountHead = AccountHead::query()->where('head_name', 'LIKE', "%{$searchKey}%")->pluck('head_code');
            $query = $query->orWhere('amount', $searchKey)
                ->orWhereHas('unit', function (Builder $unit_builder) use ($searchKey) {
                    $unit_builder->where('hr_unit_short_name', 'LIKE', "%{$searchKey}%");
                })->orWhereHas('bill', function (Builder $builder) use ($searchKey) {
                    $builder->where('bill_type', 'LIKE', "%{$searchKey}%");
                })
                ->orWhereIn('expense_head', $accountHead)
                ->orWhereHas('costcenter', function (Builder $builder) use ($searchKey) {
                    $builder->where('hr_department_name', 'LIKE', "%{$searchKey}%");
                });
        }

        if ($request->filled('orderBy') && $request->filled('orderDir')) {
            if ($request->get('orderBy') === 'unit') $query->with(['unit' => fn ($unit) => $unit->orderBy('hr_unit_short_name', request('orderDir'))]);
            if ($request->get('orderBy') === 'bill') $query->with(['bill' => fn ($bill) => $bill->orderBy('bill_type', request('orderDir'))]);
            if ($request->get('orderBy') === 'acc_head') $query->with(['acc_head' => fn ($acc_head) => $acc_head->orderBy('head_name', request('orderDir'))]);
            if ($request->get('orderBy') === 'costcenter') $query->with(['costcenter' => fn ($costcenter) => $costcenter->orderBy('hr_department_name', request('orderDir'))]);
            if ($request->get('orderBy') === 'amount') $query->orderBy('amount', request('orderDir'));
            if ($request->get('orderBy') === 'id') $query->orderBy('id', request('orderDir'));

            $relation = array_filter(['unit', 'bill', 'costcenter', 'acc_head'], fn ($item) => $item != request('orderBy'));
            $query->with($relation);
        } else {
            $query->with(['unit', 'bill', 'costcenter', 'acc_head'])->orderBy('id', 'desc');
        }
        $itemsPerPage = 10;
        if ($request->has('per_page')) {
            $itemsPerPage = $request->get('per_page');
            if ($itemsPerPage == -1) {
                $itemsPerPage = $query->count();
            }
        }

        return new BillReceiveDataTableCollection($query->paginate($itemsPerPage), []);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $input = json_decode($request->fields);

        $data['status'] = false;
        $validator = Validator::make(collect($input)->all(), [
            "bill_receive_type" => 'required',
            "amount" => 'required',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        // else{
        //     if(DB::table('mbm_bt.bill_receive')->where('invoice',$input->invoice)->exists())
        //     {
        //         $data["message"] = "This record already used!";
        //         return $data;
        //     }
        // }

        DB::beginTransaction();
        try {

            $billType = BillType::find($input->bill_receive_type);

            $billReceive = new BillReceive();
            $billReceive->bill_receive_type = $input->bill_receive_type;
            $billReceive->department_id = $billType->department_id;
            $billReceive->amount = $input->amount;
            $billReceive->remarks = $input->remarks;
            $billReceive->currency = $input->currency;
            $billReceive->expense_head = $billType->head_code;
            $billReceive->cost_center = $billType->cost_center;
            $billReceive->unit_id = $input->unit_id;
            $billReceive->supplier_id = $input->supplier_id;
            $billReceive->file_path = $request->hasFile("files") ? 1 : null;
            $billReceive->bill_of_date = date('Y-m-d');

            $billReceive->created_by = auth()->user()->id;

            if($input->bill_receive_type == 13)
            {
                $billReceive->btb_master_id = $input->btb_master_id;
                $billReceive->ins_com_id = $input->insurance_company_id;
                $billReceive->coa_id = $input->coa_id;
                $billReceive->status = 1;
            }else{
                $billReceive->status = 0;
            }
            $result = $billReceive->save();

            if($input->bill_receive_type == 13 && $result){
                $btb = BTBMaster::with(['ins_comp'])->find($input->btb_master_id);
                $file_info = $this->financeService->file_info($btb->file_id);
                $cost_center = $this->financeService->cost_center_by_unit_dept($file_info->hr_unit,56);//56=Commercial Department
                $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
                $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
                $json_data = (object)[
                    'source_point' => 'INSURANCE CHARGE SETTLEMENT',
                    'show_json_data' => 1,
                    'details' => [
                        ['key'=> 'ILC NO.','value'=> $btb->lc_number],
                        ['key'=> 'INSURANCE COMPANY','value'=> $btb->ins_comp->name],
                        ['key'=> 'AMOUNT','value'=> $input->amount],
                        ['key'=> 'PROVISION CHARGE SETTLEMENT','value'=> 'YES'],
                    ],
                    'subject_id' => $btb->id,
                    'subject_type' => 'ics',
                ];

                $item_data = [];

                $coa_account = collect(DB::table('pms.chart_of_accounts')->whereIn('code',[3010305])->select('id','code','name')->get())->groupBy('code')->map(function($q){
                    return collect($q)->first();
                });

                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $coa_account[3010305]->id,
                    'debit' => $input->amount,
                    'credit' => 0,
                    'narration' => "Provision Insurance Charge Settlement :: [ILC NO:: $btb->lc_number ]",
                    'type' => 'ics',
                    'source' => $btb->id
                ]);

                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $input->coa_id,
                    'debit' => 0,
                    'credit' => $input->amount,
                    'narration' => "Provision Insurance Charge Settlement :: ".$btb->ins_comp->name,
                    'type' => 'ics',
                    'source' =>$btb->id,
                ]);

                $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'PCP', $item_data,  $exchangeRateId , 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);//LS = Loan Settlement

            }

            $billReceiveHistory = new  BillReceiveHistory();
            $billReceiveHistory->bill_recieve_id = $billReceive->id;
            $billReceiveHistory->status = 0;
            $billReceiveHistory->receive_status = 0;
            $billReceiveHistory->comment = 'Create New Bill';
            $billReceiveHistory->date = date('Y-m-d');
            $billReceiveHistory->created_by = auth()->user()->id;
            $billReceiveHistory->created_at = date('Y-m-d H:i:s');
            $billReceiveHistory->save();


            if (count($input->truck_no) != 0) {
                foreach ($input->truck_no as $x => $val) {
                    $billTrackingTruck = new BillTrackingTruck();
                    $billTrackingTruck->bill_recieve_id = $billReceive->id;
                    $billTrackingTruck->truck_no = $val->text;
                    $billTrackingTruck->created_by = auth()->user()->id;
                    $billTrackingTruck->save();
                }
            }

            if (count($input->commercial_invoice) != 0) {
                foreach ($input->commercial_invoice as $x => $val) {
                    $commercialInvoice = new BtCommercialInvoice();
                    $commercialInvoice->bill_recieve_id = $billReceive->id;
                    $commercialInvoice->commercial_invoice = $val->text;
                    $commercialInvoice->created_by = auth()->user()->id;
                    $commercialInvoice->save();
                }
            }

            if (count($input->invoice_information) != 0) {
                foreach ($input->invoice_information as $x => $val) {
                    $invoice = new BtInvoice();
                    $invoice->bill_recieve_id = $billReceive->id;
                    $invoice->invoice = $val->invoice;
                    $invoice->invoice_date = $val->invoice_date;
                    $invoice->created_by = auth()->user()->id;
                    $invoice->save();
                }
            }

            if ($request->hasFile("files")) {
                foreach ($request->files as $files) {

                    $bill_receive_file = [];

                    foreach ($files as $file) {

                        $filename = time() . "-" . $file->getClientOriginalName();

                        $directory = 'assets/files/BillTracking/BillReceive/' . date('ymdHis') . '/';
                        if (!is_dir($directory)) {
                            mkdir($directory, 0755, true);
                        }

                        $file->move(public_path($directory), $filename);

                        $dir = $directory . $filename;


                        $bill_receive_file[] = [
                            'bill_receive_id' => $billReceive->id,
                            'file_path' => $dir,
                            'file_name' => $file->getClientOriginalName(),
                            'extension' => $file->getClientOriginalExtension()
                        ];
                    }

                    DB::table('mbm_bt.bill_receive_file')->insert($bill_receive_file);
                }
            }


            $data['status'] = true;


            $data['message'] = 'Data Saved Successfully';


            $data["value"] = BillReceive::with('unit', 'truck_no', 'bill_receive_history', 'supplier', 'bill', 'bill_receive_file', 'transport_name', 'acc_head', 'costcenter', 'invoice', 'com_invoice')
                ->findOrFail($billReceive->id);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    public function statusChange(Request $request, $id)
    {
        $billReceiveHistory = new  BillReceiveHistory();
        $billReceiveHistory->bill_recieve_id = $id;
        $billReceiveHistory->status = 6;
        $billReceiveHistory->receive_status = 4;
        $billReceiveHistory->comment = 'Send To Approval';
        $billReceiveHistory->date = date('Y-m-d');
        $billReceiveHistory->created_by = auth()->user()->id;
        $billReceiveHistory->created_at = date('Y-m-d H:i:s');
        $billReceiveHistory->save();

        $billReceive = BillReceive::findOrFail($id);
        $billReceive->status = 6;
        $billReceive->save();

        $data["value"] = BillReceive::with('unit', 'truck_no', 'bill_receive_history', 'supplier', 'bill', 'bill_receive_file', 'transport_name', 'acc_head', 'costcenter', 'invoice', 'com_invoice')->findOrFail($id);
        return response()->json($data);
    }

    public function expenseCostChange(Request $request, $id)
    {

        $billReceive = BillReceive::findOrFail($id);
        $billReceive->expense_head = $request->expense_head;
        $billReceive->cost_center = $request->cost_center;
        $billReceive->save();

        $data["status"] = 'success';
        $data["value"] = BillReceive::with('unit', 'truck_no', 'bill_receive_history', 'supplier', 'bill', 'bill_receive_file', 'transport_name', 'acc_head', 'costcenter', 'invoice', 'com_invoice')->findOrFail($id);
        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $input = json_decode($request->fields);

        $data['status'] = false;
        $validator = Validator::make(collect($input)->all(), [
            "bill_receive_type" => 'required',
            "amount" => 'required',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        // else{
        //     if(DB::table('mbm_bt.bill_receive')->where([['invoice',$input->invoice],['id','<>',$id]])->exists())
        //     {
        //         $data["message"] = "This record already used!";
        //         return $data;
        //     }
        // }

        DB::beginTransaction();
        try {
            //            $billType = BillType::find($input->bill_receive_type);
            $billReceive = BillReceive::findOrFail($id);
            $billReceive->bill_receive_type = $input->bill_receive_type;
            $billReceive->amount = $input->amount;
            $billReceive->currency = $input->currency;
            $billReceive->unit_id = $input->unit_id;
            $billReceive->supplier_id = $input->supplier_id;
            $billReceive->remarks = $input->remarks;
            $billReceive->updated_by = auth()->user()->id;
            $billReceive->save();


            $truck_no_length = DB::table('mbm_bt.bill_tracking_truck')->where([['bill_recieve_id', $id]])->count();
            $commercial_invoice_length = DB::table('mbm_bt.bt_commercial_invoice')->where([['bill_recieve_id', $id]])->count();


            if (count($input->truck_no) != 0 && count($input->truck_no) != $truck_no_length) {
                DB::table('mbm_bt.bill_tracking_truck')->where('bill_recieve_id', $id)->delete();
                foreach ($input->truck_no as $x => $val) {
                    $billTrackingTruck = new BillTrackingTruck();
                    $billTrackingTruck->bill_recieve_id = $billReceive->id;
                    $billTrackingTruck->truck_no = $val->text;
                    $billTrackingTruck->created_by = auth()->user()->id;
                    $billTrackingTruck->save();
                }
            }


            if (count($input->commercial_invoice) != 0 && count($input->commercial_invoice) != $commercial_invoice_length) {
                DB::table('mbm_bt.bt_commercial_invoice')->where('bill_recieve_id', $id)->delete();
                foreach ($input->commercial_invoice as $x => $val) {
                    $commercialInvoice = new BtCommercialInvoice();
                    $commercialInvoice->bill_recieve_id = $billReceive->id;
                    $commercialInvoice->commercial_invoice = $val->text;
                    $commercialInvoice->created_by = auth()->user()->id;
                    $commercialInvoice->save();
                }
            }


            if (count($input->invoice_information) != 0) {
                DB::table('mbm_bt.bt_invoice')->where('bill_recieve_id', $id)->delete();
                foreach ($input->invoice_information as $x => $val) {
                    $invoice = new BtInvoice();
                    $invoice->bill_recieve_id = $billReceive->id;
                    $invoice->invoice = $val->invoice;
                    $invoice->invoice_date = $val->invoice_date;
                    $invoice->created_by = auth()->user()->id;
                    $invoice->save();
                }
            }

            if ($request->hasFile("files")) {
                foreach ($request->files as $files) {

                    $bill_receive_file = [];

                    foreach ($files as $file) {

                        $filename = time() . "-" . $file->getClientOriginalName();

                        $directory = 'assets/files/BillTracking/BillReceive/' . date('ymdHis') . '/';
                        if (!is_dir($directory)) {
                            mkdir($directory, 0755, true);
                        }

                        $file->move(public_path($directory), $filename);

                        $dir = $directory . $filename;


                        $bill_receive_file[] = [
                            'bill_receive_id' => $billReceive->id,
                            'file_path' => $dir,
                            'file_name' => $file->getClientOriginalName(),
                            'extension' => $file->getClientOriginalExtension()
                        ];
                    }

                    DB::table('mbm_bt.bill_receive_file')->insert($bill_receive_file);
                }
            }



            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';


            $data["value"] = BillReceive::with('unit', 'truck_no', 'bill_receive_history', 'supplier', 'bill', 'bill_receive_file', 'transport_name', 'acc_head', 'costcenter', 'invoice', 'com_invoice')
                ->findOrFail($id);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        $billReceive["type"] = "error";
        try {
            $billReceive = BillReceive::findOrFail($id);
            $billReceive->delete();
            $billReceiveFile = BillReceiveFile::where('bill_receive_id', $id);
            $billReceiveFile->delete();

            $billReceive["type"] = "success";
            $billReceive["message"] = "Successfully Deleted";
            return response($billReceive);
        } catch (\Exception $e) {
            $billReceive["message"] = $e->getMessage();
            return response($billReceive);
        }
    }


    public function downloadFile($type, Request $request)
    {

        if ($type == 'excel') {
            $data['billReceive'] = BillReceive::with('truck_no', 'bill_receive_history', 'supplier', 'bill')->orderBy('id', 'desc')->get();
            $filename = 'BillReceiveReport.xlsx';
            return Excel::download(new BillReceiveReportExport($data), $filename);
        }
        if ($type == 'pdf') {
            $billReceive = BillReceive::with('truck_no', 'bill_receive_history', 'supplier', 'bill')->orderBy('id', 'desc')->get();
            $pdf = PDF::loadView('bill-tracking.reports.bill-recieve-report_pdf', compact('billReceive'));
            return $pdf->stream('BillReceiveReport.pdf');
        }
        if ($type == 'journal') {
            $pdf = PDF::loadView('bill-tracking.reports.journal_report_pdf');
            return $pdf->stream('JournalReport.pdf');
        }
    }

    public function journalReport($id)
    {
        // return $id;
        $journal = accountJournal::where('bill_recieve_id', $id)->orderBy('id', 'desc')->get();
        $pdf = PDF::loadView('bill-tracking.reports.journal_report_pdf', compact('journal'));
        return $pdf->stream('JournalReport.pdf');
    }

    public function downloadZipFile($id)
    {

        $billReceiveFiles = DB::table('mbm_bt.bill_receive_file')->where('bill_receive_id', $id)->get();

        $BasePath = public_path('assets/files/billReceiveZip/');

        if (!File::isDirectory($BasePath)) {
            File::makeDirectory($BasePath, 0777, true, true);
        }

        $fileName = 'assets/files/billReceiveZip/' . $id . '.zip';
        if (File::exists(public_path($fileName))) {
            File::delete(public_path($fileName));
        }

        $zip = new ZipArchive;

        if ($zip->open(public_path($fileName), ZipArchive::CREATE) == true) {
            foreach ($billReceiveFiles as $key => $billReceiveFile) {
                $filepath = public_path($billReceiveFile->file_path);
                if (File::exists($filepath)) {
                    $zip->addFile($filepath, $billReceiveFile->file_name);
                }
            }
            $zip->close();
        }
        if (File::exists(public_path($fileName))) {
            return response()->download(public_path($fileName));
        }

        return response()->json(['messages' => 'No File Found!']);
    }
    public function getCategories()
    {
        $data['internal_categories'] = collect(ImportBillCategory::with('import_types')->where('status', '1')->where('imp_exp', 'LIKE', '%1%')->orderBy('sorting', 'asc')->orderBy('type', 'asc')->get())->map(function ($q) {
            return (object)[
                'imp_bill_cat_id' => $q->id,
                'cat_name' => $q->cat_name,
                'type' => $q->type,
                'type_list' => collect($q->import_types)->map(function ($t) {
                    return (object)[
                        'type_id'     => $t->id,
                        'type_name'   => $t->type_name,
                        'calculation' => $t->calculation,
                        'amount'      => ''
                    ];
                })
            ];
        })->groupBy('type');
        $data['external_categories'] = ImportBillCategoryType::where('status', '1')->where([['imp_bill_cat_id', 8], ['imp_exp', 'LIKE', '%1%']])->orderBy('id', 'asc')->get();
        $getAllGroupAndLedgers = getAllGroupAndLedgers();
        $data['chart_of_accounts'] = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);
        return $data;
    }
    public function cnf_bill_store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $input = json_decode($request->fields);
            $bill_no_exist_check = DB::table('mbmcomm.cf_import_bill_master')->where('bill_no', $input->bill_no)->when(!empty($input->subject_id), function ($q) use ($input) {
                $q->where('id', '<>', $input->subject_id);
            })->exists();
            if ($bill_no_exist_check) {
                $data['message'] = "This B/E Number already exist!";
                return response()->json($data);
            }

            $collection = collect($input)->only(['bill_no', 'file_id', 'import_master_id','type']);
            $collection = empty($input->subject_id) ? $collection->merge(['created_by' => auth()->user()->id]) : $collection->merge([
                'miscellaneous_coa_id' => isset($input->internal) ? $input->internal['miscellaneous_account_id'] : null,
                'updated_by' => auth()->user()->id
            ]);
            $grand_total = 0;
            if($input->type == 'Internal')
            {
                $collection = collect($collection)->merge([
                    'total_micellaneous_cost' => $input->internal->total_miscellaneous_cost,
                    'total_charge' => $input->internal->total_charge,
                    'grand_total' => $input->internal->grand_total,
                ]);
                $grand_total = $input->internal->grand_total;
            }else{
                $collection = collect($collection)->merge([
                    'grand_total' => $input->external->grand_total,
                ]);
                $grand_total = $input->external->grand_total;
            }
            if (!empty($input->subject_id)) {
                $bill_master = CFImportBillMaster::with('bill_child')->findOrFail($input->id);
                $bill_master->update($collection->all());
            } else {
                $bill_master = CFImportBillMaster::create($collection->all());
                $bill_master = CFImportBillMaster::with('bill_child')->find($bill_master->id);
            }
            if ($bill_master) {
                if (empty($input->id)) {
                    DB::table('mbmcomm.import_master')->where('id', $input->import_master_id)->update(['cf_bill_status' => '1']);
                }
                $import_charge = collect(Entry::where('subject_id',$input->import_master_id)->whereIn('subject_type',[
                    'git_cnf_commission',
                    'git_custom_duties',
                    'git_port_charge',
                    'git_demmurrage_charge',
                    'git_micellaneous_cost',
                    'git_freight_charge',
                    'git_terminal_handling_charge'])->orderBy('id')->get())->groupBy('subject_type')->map(function($q){
                        return collect($q)->first();
                    });
                //3010305 = Provision for LC Related charges,15010104 = COGS manual charges
                $coa = collect(DB::table('pms.chart_of_accounts')
                    ->whereIn('code',[3010305,15010104])->select('id','code','name')->get())->groupBy('code')->map(function($q){
                        return collect($q)->first();
                    });
                $exchange_rate = $this->financeService->current_exchange_rate('USD');

                $billType = BillType::find($input->bill_receive_type);
                $file = CmFile::find($input->file_id);

                $billReceive = BillReceive::updateOrCreate(['id' => $input->id],[
                    'bill_receive_type' => $input->bill_receive_type,
                    'department_id' => $billType->department_id,
                    'amount' => $grand_total,
                    'currency' => 2,//2=BDT
                    'unit_id' => $file->hr_unit,
                    'file_path' => $request->hasFile("files") ? 1 : null,
                    'bill_of_date' => date('Y-m-d'),
                    'status' => 1,
                    'created_by' => auth()->user()->id,
                    'subject_id' => $bill_master->id,
                    'subject_type' => 'cf_import_bill_master'
                ]);

                $billReceiveHistory = BillReceiveHistory::create([
                    'bill_recieve_id' => $billReceive->id,
                    'status' => 0,
                    'receive_status' => 0,
                    'comment' => 'Create New C&F Import Bill',
                    'date' => date('Y-m-d'),
                    'created_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);

                $types = [];
                $provision_types = [
                    61 => ['git_cnf_commission','C&F COMMISSION'],
                    33 => ['git_port_charge','PORT CHARGE'],
                    34 => ['git_custom_duties','CUSTOM DUTIES'],
                    62 => ['git_custom_duties','CUSTOM DUTIES'],
                    35 => ['git_demmurrage_charge','DEMMURRAGE CHARGE'],
                    36 => ['git_terminal_handling_charge','TERMINAL HANDLING CHARGES'],
                    64 => ['git_terminal_handling_charge','TERMINAL HANDLING CHARGES'],
                    60 => ['git_freight_charge','FREIGHT CHARGE'],
                    63 => ['git_micellaneous_cost','MICELLANEOUS COST'],
                ];
                $user = auth()->user();

                if($input->type == 'Internal')
                {
                    if($input->internal->total_miscellaneous_cost > 0 && $input->internal->miscellaneous_account_id)
                    {
                        $misc_provision_cost = isset($import_charge['git_micellaneous_cost']) ? $import_charge['git_micellaneous_cost']->debit : 0;
                        $misc_cost_diff = $input->internal->total_miscellaneous_cost - $misc_provision_cost;
                        $total_amount = number_format($input->internal->total_miscellaneous_cost,2,'.','');
                        $json_data = (object)[
                            'source_point' => "C&F Import Charge (Miscellanous Cost) Payable Create ",
                            'show_json_data' => 1,
                            'details' => [
                                ['key'=> 'SOURCE','value'=> 'Miscellanous Cost Payable'],
                                ['key'=> 'B/L NO.','value'=> $input->bill_no],
                                ['key'=> 'AMOUNT','value'=> $total_amount],
                                ['key'=> 'PCP','value'=> 'YES'],//PCP = Provision Charges Payable
                            ],
                            'subject_id' => $billReceive->id,
                            'subject_type' => 'pcp_micellaneous_cost',
                        ];

                        $item_data = [];
                        array_push($item_data, [
                            'cost_centre_id' => 2,
                            'chart_of_account_id' => $coa[3010305]->id,
                            'debit' => $total_amount,
                            'credit' => 0,
                            'narration' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] Miscellanous Cost",
                            'type' => 'pcp',
                            'source' => $input->import_master_id,
                        ]);
                        array_push($item_data, [
                            'cost_centre_id' => 2,
                            'chart_of_account_id' => $input->internal->miscellaneous_account_id,
                            'debit' => 0,
                            'credit' => $total_amount,
                            'narration' => "Provision Charge Payable :: $user->name ($user->associate_id)",
                            'type' => 'pcp',
                            'source' => $input->import_master_id
                        ]);
                        if($misc_cost_diff < 0)
                        {
                            array_push($item_data, [
                                'cost_centre_id' => 2,
                                'chart_of_account_id' => $coa[15010104]->id,
                                'debit' => number_format(str_replace('-','',$misc_cost_diff),2,'.',''),
                                'credit' => 0,
                                'narration' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] Miscellanous Cost",
                                'type' => 'pcp',
                                'source' => $input->import_master_id,
                            ]);
                        }elseif ($misc_cost_diff > 0) {
                            array_push($item_data, [
                                'cost_centre_id' => 2,
                                'chart_of_account_id' => $coa[15010104]->id,
                                'debit' => 0,
                                'credit' => number_format($misc_cost_diff,2,'.',''),
                                'narration' => "Provision Charge Payable :: $user->name ($user->associate_id)",
                                'type' => 'pcp',
                                'source' => $input->import_master_id,
                            ]);
                        }
                        $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'PCP', $item_data, $exchange_rate->id, 0, 0, 0, 0, $json_data);

                        $el = EmployeeLedger::create([
                            'employee_id' => $user->id,
                            'date' => date('Y-m-d'),
                            'debit' => 0,
                            'credit' => $total_amount,
                            'payment_type' => 'cash',
                            'payment_details' => 'Provision Charge Payable',
                            'notes' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] Miscellanous Cost @ $user->name ($user->associate_id)",
                            'bank_account_id' => 0,
                            'exchange_rate_id' => $exchange_rate->id,
                            'subject_type' => 'App\Models\Commercial\ImportMaster',
                            'subject_id'   => $input->import_master_id
                        ]);
                    }

                    foreach ($input->internal->category_groups as $group) {
                        foreach ($group as $category) {
                            foreach ($category->type_list as $type) {

                                if (!empty($type->amount) && ($type->amount > 0)) {

                                    $types[] = [
                                        'bill_master_id' => $bill_master->id,
                                        'imp_bill_cat_id' => $category->imp_bill_cat_id,
                                        'imp_bill_type_id' => $type->type_id,
                                        'calculation' => $type->calculation,
                                        'amount' => $type->amount,
                                        'coa_id' => isset($type->account_id) ? $type->account_id : null,
                                        'created_by' => auth()->user()->id
                                    ];

                                    if($type->amount > 0 && (isset($type->account_id) && !empty($type->account_id)))
                                    {
                                        $provision_cost = isset($import_charge[$provision_types[$type->type_id][0]]) ? $import_charge[$provision_types[$type->type_id][0]]->debit : 0;
                                        $misc_cost_diff = $type->amount - $provision_cost;
                                        $total_amount = number_format($type->amount,2,'.','');
                                        $json_data = (object)[
                                            'source_point' => "C&F Import Charge (".$provision_types[$type->type_id][1].") Payable Create ",
                                            'show_json_data' => 1,
                                            'details' => [
                                                ['key'=> 'SOURCE','value'=> $provision_types[$type->type_id][1].' Payable'],
                                                ['key'=> 'B/L NO.','value'=> $input->bill_no],
                                                ['key'=> 'AMOUNT','value'=> $total_amount],
                                                ['key'=> 'PCP','value'=> 'YES'],//PCP = Provision Charges Payable
                                            ],
                                            'subject_id' => $billReceive->id,
                                            'subject_type' => 'pcp_'.str_replace(' ','_',str_replace('&','n',strtolower($provision_types[$type->type_id][1]))),
                                        ];

                                        $item_data = [];
                                        array_push($item_data, [
                                            'cost_centre_id' => 2,
                                            'chart_of_account_id' => $coa[3010305]->id,
                                            'debit' => $total_amount,
                                            'credit' => 0,
                                            'narration' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] ".$provision_types[$type->type_id][1],
                                            'type' => 'pcp',
                                            'source' => $input->import_master_id,
                                        ]);
                                        array_push($item_data, [
                                            'cost_centre_id' => 2,
                                            'chart_of_account_id' => $type->account_id,
                                            'debit' => 0,
                                            'credit' => $total_amount,
                                            'narration' => "Provision Charge Payable :: $user->name ($user->associate_id)",
                                            'type' => 'pcp',
                                            'source' => $input->import_master_id
                                        ]);
                                        if($misc_cost_diff < 0)
                                        {
                                            array_push($item_data, [
                                                'cost_centre_id' => 2,
                                                'chart_of_account_id' => $coa[15010104]->id,
                                                'debit' => number_format(str_replace('-','',$misc_cost_diff),2,'.',''),
                                                'credit' => 0,
                                                'narration' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] ".$provision_types[$type->type_id][1],
                                                'type' => 'pcp',
                                                'source' => $input->import_master_id,
                                            ]);
                                        }elseif ($misc_cost_diff > 0) {
                                            array_push($item_data, [
                                                'cost_centre_id' => 2,
                                                'chart_of_account_id' => $coa[15010104]->id,
                                                'debit' => 0,
                                                'credit' => number_format($misc_cost_diff,2,'.',''),
                                                'narration' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] ".$provision_types[$type->type_id][1],
                                                'type' => 'pcp',
                                                'source' => $input->import_master_id,
                                            ]);
                                        }
                                        $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'PCP', $item_data, $exchange_rate->id, 0, 0, 0, 0, $json_data);

                                        EmployeeLedger::create([
                                            'employee_id' => $user->id,
                                            'date' => date('Y-m-d'),
                                            'debit' => 0,
                                            'credit' => $total_amount,
                                            'payment_type' => 'cash',
                                            'payment_details' => 'Provision Charge Payable',
                                            'notes' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] ".$provision_types[$type->type_id][1]." @ $user->name ($user->associate_id)",
                                            'bank_account_id' => 0,
                                            'exchange_rate_id' => $exchange_rate->id,
                                            'subject_type' => 'App\Models\Commercial\ImportMaster',
                                            'subject_id'   => $input->import_master_id
                                        ]);
                                    }
                                }
                            }
                        }
                    }
                }else{
                    foreach ($input->external->category as $type) {
                        if (!empty($type->amount) && ($type->amount > 0)) {
                            $types[] = [
                                'bill_master_id' => $bill_master->id,
                                'imp_bill_cat_id' => $type->imp_bill_cat_id,
                                'imp_bill_type_id' => $type->id,
                                'calculation' => $type->calculation,
                                'amount' => $type->amount,
                                'coa_id' => isset($type->account_id) ? $type->account_id : null,
                                'created_by' => auth()->user()->id
                            ];

                            if($type->amount > 0 && (isset($type->account_id) && !empty($type->account_id)))
                            {
                                $provision_cost = isset($import_charge[$provision_types[$type->id][0]]) ? $import_charge[$provision_types[$type->id][0]]->debit : 0;
                                $misc_cost_diff = $type->amount - $provision_cost;
                                $total_amount = number_format($type->amount,2,'.','');
                                $json_data = (object)[
                                    'source_point' => "C&F Import Charge (".$provision_types[$type->id][1].") Payable Create ",
                                    'show_json_data' => 1,
                                    'details' => [
                                        ['key'=> 'SOURCE','value'=> $provision_types[$type->id][1].' Payable'],
                                        ['key'=> 'B/L NO.','value'=> $input->bill_no],
                                        ['key'=> 'AMOUNT','value'=> $total_amount],
                                        ['key'=> 'PCP','value'=> 'YES'],//PCP = Provision Charges Payable
                                    ],
                                    'subject_id' => $billReceive->id,
                                    'subject_type' => 'pcp_'.str_replace(' ','_',str_replace('&','n',strtolower($provision_types[$type->id][1]))),
                                ];

                                $item_data = [];
                                array_push($item_data, [
                                    'cost_centre_id' => 2,
                                    'chart_of_account_id' => $coa[3010305]->id,
                                    'debit' => $total_amount,
                                    'credit' => 0,
                                    'narration' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] ".$provision_types[$type->id][1],
                                    'type' => 'pcp',
                                    'source' => $input->import_master_id,
                                ]);
                                array_push($item_data, [
                                    'cost_centre_id' => 2,
                                    'chart_of_account_id' =>$type->account_id,
                                    'debit' => 0,
                                    'credit' => $total_amount,
                                    'narration' => "Provision Charge Payable :: $user->name ($user->associate_id)",
                                    'type' => 'pcp',
                                    'source' => $input->import_master_id
                                ]);
                                if($misc_cost_diff < 0)
                                {
                                    array_push($item_data, [
                                        'cost_centre_id' => 2,
                                        'chart_of_account_id' => $coa[15010104]->id,
                                        'debit' => number_format(str_replace('-','',$misc_cost_diff),2,'.',''),
                                        'credit' => 0,
                                        'narration' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] ".$provision_types[$type->id][1],
                                        'type' => 'pcp',
                                        'source' => $input->import_master_id,
                                    ]);
                                }elseif ($misc_cost_diff > 0) {
                                    array_push($item_data, [
                                        'cost_centre_id' => 2,
                                        'chart_of_account_id' => $coa[15010104]->id,
                                        'debit' => 0,
                                        'credit' => number_format($misc_cost_diff,2,'.',''),
                                        'narration' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] ".$provision_types[$type->id][1],
                                        'type' => 'pcp',
                                        'source' => $input->import_master_id,
                                    ]);
                                }
                                $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'PCP', $item_data, $exchange_rate->id, 0, 0, 0, 0, $json_data);

                                EmployeeLedger::create([
                                    'employee_id' => $user->id,
                                    'date' => date('Y-m-d'),
                                    'debit' => 0,
                                    'credit' => $total_amount,
                                    'payment_type' => 'cash',
                                    'payment_details' => 'Provision Charge Payable',
                                    'notes' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] ".$provision_types[$type->type_id][1]." @ $user->name ($user->associate_id)",
                                    'bank_account_id' => 0,
                                    'exchange_rate_id' => $exchange_rate->id,
                                    'subject_type' => 'App\Models\Commercial\ImportMaster',
                                    'subject_id'   => $input->import_master_id
                                ]);
                            }
                        }
                    }
                }

                if (count($types) > 0) {
                    $bill_child = [];
                    foreach ($types as $key => $value) {
                        $bill_child[$value['imp_bill_type_id']] = collect($value)->except(['imp_bill_type_id'])->all();
                    }
                    $bill_master->bill_child()->sync($bill_child);
                }

                if ($request->hasFile("files")) {
                    foreach ($request->files as $files) {
                        $bill_receive_file = [];
                        foreach ($files as $file) {
                            $filename = time() . "-" . $file->getClientOriginalName();
                            $directory = 'assets/files/BillTracking/BillReceive/' . date('ymdHis') . '/';
                            if (!is_dir($directory)) {
                                mkdir($directory, 0755, true);
                            }
                            $file->move(public_path($directory), $filename);
                            $dir = $directory . $filename;
                            $bill_receive_file[] = [
                                'bill_receive_id' => $billReceive->id,
                                'file_path' => $dir,
                                'file_name' => $file->getClientOriginalName(),
                                'extension' => $file->getClientOriginalExtension()
                            ];
                        }
                        DB::table('mbm_bt.bill_receive_file')->insert($bill_receive_file);
                    }
                }

                $data['type'] = 'success';
                $data['message'] = 'Data saved successfully';

                // $data['value'] =  DB::table('mbmcomm.cf_import_bill_master AS a')
                //     ->join('mbmcomm.import_master as im', 'a.import_master_id', '=', 'im.id')
                //     ->join('cm_file as f', 'a.file_id', '=', 'f.id')
                //     ->where('a.id', $bill_master->id)
                //     ->orderBy('a.id', 'DESC')
                //     ->select('a.*', 'f.file_no', 'im.transp_doc_no1 as bl_no', 'im.transp_doc_date as bl_date', 'im.package', 'im.pkg_value')
                //     ->first();
            } else {
                $data['message'] = 'Failed to save data';
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
