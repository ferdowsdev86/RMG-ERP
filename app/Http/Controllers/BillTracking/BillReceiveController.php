<?php

namespace App\Http\Controllers\BillTracking;

use App\User;
use App\Models\Hr\Unit;
use App\Models\Employee;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use Validator, Excel, ZipArchive;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\BTBMaster;
use App\Models\Transport\TrSupplier;
use Illuminate\Support\Facades\File;
use App\Models\BillTracking\BtInvoice;
use App\Models\Commercial\Bank\CmFile;
use App\Services\Common\CommonService;
use App\Models\Commercial\ExportMaster;
use App\Models\BillTracking\AccountHead;
use App\Models\BillTracking\BillReceive;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\EmployeeLedger;
use App\Services\Finance\FinanceService;
use Illuminate\Database\Eloquent\Builder;
use App\Models\BillTracking\accountJournal;
use App\Models\BillTracking\Setup\BillType;
use App\Models\Commercial\InsuranceCompany;
use App\Models\BillTracking\BillReceiveFile;
use App\Models\Commercial\BTBChildInsurance;
use App\Models\BillTracking\ChildAccountHead;
use App\Models\Commercial\CFExportBillMaster;
use App\Models\Commercial\CFImportBillMaster;
use App\Models\Commercial\ImportBillCategory;
use App\Models\BillTracking\BillTrackingTruck;
use App\Models\BillTracking\BillReceiveHistory;
use App\Models\BillTracking\BtCommercialInvoice;
use App\Models\BillTracking\Setup\TransportName;
use App\Models\Commercial\ImportBillCategoryType;
use App\Services\BillTracking\BillTrackingService;
use App\Exports\BillReceive\BillReceiveReportExport;
use App\Models\Commercial\Setup\InsuranceCompanyName;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Notifications\BillReceive\BillSubmissionNotification;
use App\Http\Resources\BillTracking\BillReceiveDataTableCollection;

class BillReceiveController extends Controller
{
    protected $commService;
    protected $financeService;
    protected $billTrackingService;
    public function __construct(CommonService $commService,FinanceService $financeService,BillTrackingService $billTrackingService)
    {
        $this->commService = $commService;
        $this->financeService = $financeService;
        $this->billTrackingService = $billTrackingService;
        ini_set('zlib.output_compression', 1);
    }


    /**
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $query = DB::table('mbmcomm.btb_child as btc')
    ->select(
        'iis.*',
        DB::raw("GROUP_CONCAT(CONCAT(SUBSTRING_INDEX(SUBSTRING_INDEX(btc.mc_code, '/', 4), '/', -1),'-',btc.marine_cover_no) SEPARATOR ', ') AS marine_cover_no")
    )
    ->leftJoin('mbmcomm.import_insurance_submission as iis', 'iis.id', '=', 'btc.insurance_submit_id')
    ->when($request->filled('search'), function ($q) use ($request) {
        $q->where(function ($o) use ($request) {
            $o->where('iis.code', 'like', "%{$request->search}%")
                ->orWhere('iis.date', 'like', "%{$request->search}%")
                ->orWhere('iis.total_invoice_value', 'like', "%{$request->search}%")
                ->orWhere('iis.total_premium_amount', 'like', "%{$request->search}%")
                ->orWhereRaw("GROUP_CONCAT(CONCAT(SUBSTRING_INDEX(SUBSTRING_INDEX(btc.mc_code, '/', 4), '/', -1),'-',btc.marine_cover_no) SEPARATOR ', ') LIKE ?", ["%$request->search%"]);
        });
    })
    ->groupBy('iis.id');
        // dd(BillReceive::with('subject')->find(34)->subject->import_master);
        $data['billType'] = [];
        if (auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Developer')) {
            $data['billType'] = BillType::select('id', 'bill_type', 'supplier_type','coa_id')->get();
        } else {
            $data['billType'] = BillType::with('many_departments')->where(function($q){
                $q->whereHas('many_departments', function ($query){
                    $query->where('department_id', auth()->user()->employee->as_department_id);
                });
            })->select('id', 'bill_type', 'supplier_type','coa_id')->get();
        }

        $data['supplier'] = collect(supplier_by_id())->where('status', 1)->values();
        $data['transport_suppliers'] = TrSupplier::where('status',1)->selectRaw("id,CONCAT(CONCAT(code,' | ',name),' | ',mobile) as name")->get();
        $data['insurance_companies'] = InsuranceCompanyName::select('id','company_name')->get();
        // $getAllGroupAndLedgers = getAllGroupAndLedgers();
        // $data['chart_of_accounts'] = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);
        // $data['getUser'] = User::pluck('name', 'id');
        // $data['department'] = collect(department_by_id())->values();

        //        $data['accountHead'] = AccountHead::get();
        $data['unitList'] = Unit::get();
        $data['currencies'] = DB::table('currencies')->get();
        $data['current_date'] = date('Y-m-d');
        return view('bill-tracking.bill_recieve', compact('data'));
    }

    public function transportInfo()
    {
        // $transportSupplierData = [
        //     [
        //         "id" => "3274",
        //         "name" => "Perfect Transport Ltd",
        //         "cod" => "",
        //         "supplier" => "Perfect Transport Ltd",
        //     ],
        //     [
        //         "id" => "3275",
        //         "name" => "Oriental Transport Ltd",
        //         "cod" => "",
        //         "supplier" => "Oriental Transport Ltd",
        //     ],
        //     [
        //         "id" => "3276",
        //         "name" => "Jony Transport Ltd",
        //         "cod" => "",
        //         "supplier" => "Jony Transport Ltd",
        //     ],
        //     [
        //         "id" => "3277",
        //         "name" => "Sonali Transport Ltd",
        //         "cod" => "",
        //         "supplier" => "Sonali Transport Ltd",
        //     ],
        //     [
        //         "id" => "3278",
        //         "name" => "Shymoli Transport Ltd",
        //         "cod" => "",
        //         "supplier" => "Shymoli Transport Ltd",
        //     ],
        //     [
        //         "id" => "3279",
        //         "name" => "Driver Unnoyon Somiti",
        //         "cod" => "",
        //         "supplier" => "Driver Unnoyon Somiti",
        //     ],
        //     [
        //         "id" => "3280",
        //         "name" => "Arnisha Transport Ltd",
        //         "cod" => "",
        //         "supplier" => "Arnisha Transport Ltd",
        //     ],
        //     [
        //         "id" => "3281",
        //         "name" => "MBM Transport Ltd",
        //         "cod" => "",
        //         "supplier" => "MBM Transport Ltd",
        //     ],
        //     [
        //         "id" => "3282",
        //         "name" => "Arafat Alim Transport Ltd",
        //         "cod" => "",
        //         "supplier" => "Arafat Alim Transport Ltd",
        //     ],
        //     [
        //         "id" => "3283",
        //         "name" => "APL Logistics Ltd",
        //         "cod" => "",
        //         "supplier" => "APL Logistics Ltd",
        //     ],
        // ];
        // $suppliers = DB::connection("oracle")
        //     ->table("comp_lb")
        //     ->select(
        //         "id",
        //         "name",
        //         "cod",
        //         DB::raw("CONCAT(CONCAT(cod, ' | '), name) as supplier")
        //     )
        //     ->get();

        // return collect($suppliers)
        //     ->merge($transportSupplierData)->unique('id')
        //     ->all();
    }

    public function list(Request $request)
    {
        $users = DB::table('hr_as_basic_info as e')->join('users as u','e.associate_id','u.associate_id')->where('e.reporting_to',auth()->user()->id)->pluck('u.id')->toArray();
        $users = array_push($users,auth()->user()->id);
        // $departmentId = auth()->user()->employee->as_department_id;
        $query = BillReceive::query()->with('truck_no','subject', 'bill_receive_history','submitted_by', 'supplier', 'bill_receive_file', 'transport_name', 'invoice', 'com_invoice','insurance_list');

        if (!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Developer')) {
            $query->where('created_by', $users);
        }
        if ($request->has('status')) {
            $query->whereIn('status', $request->get('status'));
        }

        if ($request->has('search') && trim($request->get('search')) != '') {
            $searchKey = trim($request->get('search'));

            // $accountHead = AccountHead::query()->where('head_name', 'LIKE', "%{$searchKey}%")->pluck('head_code');
            $query = $query->orWhere('amount', $searchKey)
                ->orWhere('code','LIKE',"%{$searchKey}%")
                ->orWhereHas('unit', function (Builder $unit_builder) use ($searchKey) {
                    $unit_builder->where('hr_unit_short_name', 'LIKE', "%{$searchKey}%");
                })
                ->orWhereHas('bill', function (Builder $builder) use ($searchKey) {
                    $builder->where('bill_type', 'LIKE', "%{$searchKey}%");
                })
                // ->orWhereIn('expense_head', $accountHead)
                ->orWhereHas('costcenter', function (Builder $builder) use ($searchKey) {
                    $builder->where('hr_department_name', 'LIKE', "%{$searchKey}%");
                })
                ->orWhereHas('invoice', function (Builder $builder) use ($searchKey) {
                    $builder->where('invoice', 'LIKE', "%{$searchKey}%");
                })
                ->orWhereHas('com_invoice', function (Builder $builder) use ($searchKey) {
                    $builder->where('commercial_invoice', 'LIKE', "%{$searchKey}%");
                })
                ->orwhereHasMorph('subject',
                [
                    CFImportBillMaster::class,
                    CFExportBillMaster::class,
                    InsuranceCompany::class,
                ],
                function ($query, $type) use($searchKey) {
                    if($type == "App\Models\Commercial\CFImportBillMaster")
                    {
                        $query->where('bill_no','like' ,'%' . $searchKey. '%')
                        ->orWhereHas('import_master', function($query) use($searchKey) {
                            $query->where('transp_doc_no1','like' ,'%' . $searchKey. '%');
                        });
                    }elseif ($type == "App\Models\Commercial\CFExportBillMaster") {
                        $query->whereHas('export_master', function($query) use($searchKey) {
                            $query->where('bl_no','like' ,'%' . $searchKey. '%')
                            ->orWhere('invoice_no','like' ,'%' . $searchKey. '%');
                        });
                    }elseif ($type == "App\Models\Commercial\InsuranceCompany") {
                        $query->where('company_name','like' ,'%' . $searchKey. '%');
                    }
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

    public function store(Request $request)
    {
        $data['status'] = false;
        $input = json_decode($request->fields);
        $validator = Validator::make(collect($input)->all(), [
            "bill_receive_type" => 'required',
            "amount" => 'required',
            "bill_of_date" => 'required',
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        DB::beginTransaction();
        try {
            // dd($input);
            $departmentId = auth()->user()->employee->as_department_id;
            $billType = BillType::find($input->bill_receive_type);
            $billReceive = [
                'code' => date('ymdHis'),
                'bill_receive_type' => $input->bill_receive_type,
                'department_id' => $departmentId,
                'amount' => $input->amount,
                'remarks' => $input->remarks,
                'currency' => $input->currency,
                'cost_center' => $billType->cost_center,
                'unit_id' => $input->unit_id,
                'supplier_id' => $input->supplier_id,
                'supplier_name' => $input->supplier_name,
                'file_path' => $request->hasFile("files") ? 1 : null,
                'bill_of_date' => $request->bill_of_date ?? date('Y-m-d'),
                'created_by' => auth()->user()->id,
            ];

            if($input->bill_receive_type == 1)//Transport
            {
                if($input->supplier_id)
                {
                    $billReceive['subject_type'] = 'App\Models\Transport\TrSupplier';
                    $billReceive['subject_id'] = $input->supplier_id;
                }
            }

            if($input->bill_receive_type == 13)//Insurance Charge Import
            {
                $billReceive['subject_type'] = 'App\Models\Commercial\InsuranceCompany';
                $billReceive['subject_id'] = $input->insurance_company_id;
                // $billReceive['coa_id'] = $input->coa_id;
                // $billReceive['department_id'] = auth()->user()->employee->as_department_id;
            }

            $result = BillReceive::create($billReceive);

            BillReceiveHistory::create([
                'bill_recieve_id' => $result->id,
                'status' => 0,
                'receive_status' => 0,
                'comment' => 'New Bill Created',
                'date' => $request->bill_of_date,
                'created_by' => auth()->user()->id
            ]);

            //Bill Truck No
            if (count($input->truck_no) != 0) {
                $trucks = collect($input->truck_no)->map(function($q) use ($result){
                    if($q->text)
                    {
                        return ['bill_recieve_id'=>$result->id,'truck_no'=>$q->text,'created_by'=>auth()->user()->id,'created_at'=>date('Y-m-d H:i:d')];
                    }
                    return null;
                })->filter()->values()->all();
                if(count($trucks) > 0)
                {
                    BillTrackingTruck::insert($trucks);
                }
            }

            //Bill Commercial Invoices
            if (count($input->commercial_invoice) != 0) {
                $commercial_invoices = collect($input->commercial_invoice)->map(function($q) use ($result){
                    if($q->text)
                    {
                        return ['bill_recieve_id'=>$result->id,'commercial_invoice'=>$q->text,'created_by'=>auth()->user()->id,'created_at'=>date('Y-m-d H:i:d')];
                    }
                    return null;
                })->filter()->values()->all();
                if(count($commercial_invoices) > 0)
                {
                    BtCommercialInvoice::insert($commercial_invoices);
                }
            }

            //Bill Invoice Information
            if (count($input->invoice_information) != 0) {
                $invoices = collect($input->invoice_information)->map(function($q) use ($result){
                    if($q->invoice)
                    {
                        return ['bill_recieve_id'=>$result->id,'invoice'=>$q->invoice,'invoice_date'=>$q->invoice_date,
                        'created_by'=>auth()->user()->id,'created_at'=>date('Y-m-d H:i:d')];
                    }
                    return null;
                })->filter()->values()->all();
                if(count($invoices) > 0){
                    BtInvoice::insert($invoices);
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
                            'bill_receive_id' => $result->id,
                            'file_path' => $dir,
                            'file_name' => $file->getClientOriginalName(),
                            'extension' => $file->getClientOriginalExtension()
                        ];
                    }
                    DB::table('mbm_bt.bill_receive_file')->insert($bill_receive_file);
                }
            }

            if($input->bill_receive_type == 13 && $result){
                BTBChildInsurance::whereIn('id',$input->insurance_list)->update(['bill_rcv_id'=>$result->id]);
            }

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = BillReceive::with('unit', 'truck_no', 'bill_receive_history', 'supplier', 'bill', 'bill_receive_file', 'transport_name', 'acc_head', 'costcenter', 'invoice', 'com_invoice')
                ->findOrFail($result->id);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }


    public function show($id)
    {
        //
    }

    public function statusChange(Request $request, $id)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $billReceiveHistory = new  BillReceiveHistory();
            $billReceiveHistory->bill_recieve_id = $id;
            $billReceiveHistory->status = 6;
            $billReceiveHistory->receive_status = 4;
            $billReceiveHistory->comment = 'Send To Approval';
            $billReceiveHistory->date = date('Y-m-d');
            $billReceiveHistory->created_by = auth()->user()->id;
            $billReceiveHistory->created_at = date('Y-m-d H:i:s');
            $billReceiveHistory->save();

            $billReceive = BillReceive::with('bill')->findOrFail($id);
            $billReceive->status = 6;
            $billReceive->save();
            DB::commit();
            if($billReceive)
            {
                $notify_user = User::where('associate_id',auth()->user()->employee->reporting_to)->first();
                if($notify_user)
                {
                    $notification_data = [];
                    $notification_data['url'] = url('/bill-tracking-approval');
                    $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill submitted for approval. Bill tracking code is #$billReceive->code";
                    $notify_user->notify(new BillSubmissionNotification($notification_data));
                }

                $data['status'] = 'success';
                $data['message'] = 'Sent for approval.';
                $data["value"] = BillReceive::with('unit', 'truck_no', 'bill_receive_history', 'supplier', 'bill', 'bill_receive_file', 'transport_name', 'acc_head', 'costcenter', 'invoice', 'com_invoice')->findOrFail($id);
            }else{
                $data['message'] = 'Failed to send!';
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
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


    public function update(Request $request, $id)
    {
        $data['status'] = false;
        $input = json_decode($request->fields);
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

        DB::beginTransaction();
        try {

            $collection = collect($input)->only(['amount','currency','unit_id','supplier_id','coa_id','remarks','updated_by']);
            $billReceive = BillReceive::findOrFail($id);

            if($input->bill_receive_type == 1)//Transport
            {
                $collection = $collection->merge([
                    'subject_id'   => $input->supplier_id
                ]);
            }

            if($input->bill_receive_type == 13)//Insurance Charge Import
            {
                $collection = $collection->merge([
                    'subject_id'   => $input->insurance_company_id
                ]);
                BTBChildInsurance::where('bill_rcv_id',$id)->update(['bill_rcv_id'=>'']);
                BTBChildInsurance::whereIn('id',$input->insurance_list)->update(['bill_rcv_id'=>$id]);
            }
            $billReceive->update($collection->all());

            if (count($input->truck_no) != 0) {
                DB::table('mbm_bt.bill_tracking_truck')->where('bill_recieve_id', $id)->delete();
                $trucks = collect($input->truck_no)->map(function($q) use ($id){
                    if($q->text)
                    {
                        return ['bill_recieve_id'=>$id,'truck_no'=>$q->text,'created_by'=>auth()->user()->id,'created_at'=>date('Y-m-d H:i:d')];
                    }
                    return null;
                })->filter()->values()->all();
                if(count($trucks) > 0)
                {
                    BillTrackingTruck::insert($trucks);
                }

            }

            if (count($input->commercial_invoice) != 0) {
                DB::table('mbm_bt.bt_commercial_invoice')->where('bill_recieve_id', $id)->delete();
                $commercial_invoices = collect($input->commercial_invoice)->map(function($q) use ($id){
                    if($q->text)
                    {
                       return ['bill_recieve_id'=>$id,'commercial_invoice'=>$q->text,'created_by'=>auth()->user()->id,'created_at'=>date('Y-m-d H:i:d')];
                    }
                    return null;
                })->filter()->values()->all();
                if(count($commercial_invoices) > 0)
                {
                    BtCommercialInvoice::insert($commercial_invoices);
                }
            }

            if (count($input->invoice_information) != 0) {
                DB::table('mbm_bt.bt_invoice')->where('bill_recieve_id', $id)->delete();
                $invoices = collect($input->invoice_information)->map(function($q) use ($id){
                    if($q->invoice)
                    {
                        return ['bill_recieve_id'=>$id,'invoice'=>$q->invoice,'invoice_date'=>$q->invoice_date,
                        'created_by'=>auth()->user()->id,'created_at'=>date('Y-m-d H:i:d')];
                    }
                    return null;
                })->filter()->values()->all();
                if(count($invoices) > 0)
                {
                    BtInvoice::insert($invoices);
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
                    if(DB::table('mbm_bt.bill_receive_file')->where('bill_receive_id',$billReceive->id)->count() > 0)
                    {
                        BillReceive::findOrFail($id)->update(['file_path'=>1]);
                    }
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


    public function destroy($id)
    {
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
        // $getAllGroupAndLedgers = getAllGroupAndLedgers();
        // $data['chart_of_accounts'] = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);

        return $data;
    }
    public function getExportCategories()
    {
        return collect(ImportBillCategory::with('export_types')->where('status','1')->where('imp_exp','LIKE','%2%')->orderBy('sorting','asc')->orderBy('type','asc')->get())->map(function($q){
            return (object)[
                'imp_bill_cat_id' => $q->id,
                'cat_name' => $q->cat_name,
                'type' => $q->type,
                'type_list' => collect($q->export_types)->map(function($t){
                    return (object)[
                        'type_id'     => $t->id,
                        'type_name'   => $t->type_name,
                        'calculation' => $t->calculation,
                        'amount'      => ''
                    ];
                })
            ];
        })->groupBy('type');
    }
    public function import_cnf_bill_store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $input = json_decode($request->fields);
            // dd($input);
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
                // $import_charge = collect(Entry::where('subject_id',$input->import_master_id)->whereIn('subject_type',[
                //     'git_cnf_commission',
                //     'git_custom_duties',
                //     'git_port_charge',
                //     'git_demmurrage_charge',
                //     'git_micellaneous_cost',
                //     'git_freight_charge',
                //     'git_terminal_handling_charge'])->orderBy('id')->get())->groupBy('subject_type')->map(function($q){
                //         return collect($q)->first();
                //     });
                // //3010305 = Provision for LC Related charges,15010104 = COGS manual charges
                // $coa = collect(DB::table('pms.chart_of_accounts')
                //     ->whereIn('code',[3010305,15010104])->select('id','code','name')->get())->groupBy('code')->map(function($q){
                //         return collect($q)->first();
                //     });
                // $exchange_rate = $this->financeService->current_exchange_rate('USD');

                // $billType = BillType::find($input->bill_receive_type);
                $file = CmFile::find($input->file_id);
                $departmentId = auth()->user()->employee->as_department_id;
                $billReceive = BillReceive::updateOrCreate(['id' => $input->id],[
                    'bill_receive_type' => $input->bill_receive_type,
                    'department_id' => $departmentId,
                    'amount' => $grand_total,
                    'currency' => 2,//2=BDT
                    'unit_id' => $file->hr_unit,
                    'file_path' => $request->hasFile("files") ? 1 : null,
                    'bill_of_date' => date('Y-m-d'),
                    'created_by' => auth()->user()->id,
                    'subject_id' => $bill_master->id,
                    'subject_type' => 'App\Models\Commercial\CFImportBillMaster'
                ]);

                $billReceiveHistory = BillReceiveHistory::create([
                    'bill_recieve_id' => $billReceive->id,
                    'status' => 0,
                    'receive_status' => 0,
                    'comment' => 'New C&F Import Bill Created',
                    'date' => date('Y-m-d'),
                    'created_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);

                $types = [];
                // $provision_types = [
                //     61 => ['git_cnf_commission','C&F COMMISSION'],
                //     33 => ['git_port_charge','PORT CHARGE'],
                //     34 => ['git_custom_duties','CUSTOM DUTIES'],
                //     62 => ['git_custom_duties','CUSTOM DUTIES'],
                //     35 => ['git_demmurrage_charge','DEMMURRAGE CHARGE'],
                //     36 => ['git_terminal_handling_charge','TERMINAL HANDLING CHARGES'],
                //     64 => ['git_terminal_handling_charge','TERMINAL HANDLING CHARGES'],
                //     60 => ['git_freight_charge','FREIGHT CHARGE'],
                //     63 => ['git_micellaneous_cost','MICELLANEOUS COST'],
                // ];
                // $user = auth()->user();

                if($input->type == 'Internal')
                {
                    // if($input->internal->total_miscellaneous_cost > 0 && $input->internal->miscellaneous_account_id)
                    // {
                    //     $misc_provision_cost = isset($import_charge['git_micellaneous_cost']) ? $import_charge['git_micellaneous_cost']->debit : 0;
                    //     $misc_cost_diff = $input->internal->total_miscellaneous_cost - $misc_provision_cost;
                    //     $total_amount = number_format($input->internal->total_miscellaneous_cost,2,'.','');
                    //     $json_data = (object)[
                    //         'source_point' => "C&F Import Charge (Miscellanous Cost) Payable Create ",
                    //         'show_json_data' => 1,
                    //         'details' => [
                    //             ['key'=> 'SOURCE','value'=> 'Miscellanous Cost Payable'],
                    //             ['key'=> 'B/L NO.','value'=> $input->bill_no],
                    //             ['key'=> 'AMOUNT','value'=> $total_amount],
                    //             ['key'=> 'PCP','value'=> 'YES'],//PCP = Provision Charges Payable
                    //         ],
                    //         'subject_id' => $billReceive->id,
                    //         'subject_type' => 'pcp_micellaneous_cost',
                    //     ];

                    //     $item_data = [];
                    //     array_push($item_data, [
                    //         'cost_centre_id' => 2,
                    //         'chart_of_account_id' => $coa[3010305]->id,
                    //         'debit' => $total_amount,
                    //         'credit' => 0,
                    //         'narration' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] Miscellanous Cost",
                    //         'type' => 'pcp',
                    //         'source' => $input->import_master_id,
                    //     ]);
                    //     array_push($item_data, [
                    //         'cost_centre_id' => 2,
                    //         'chart_of_account_id' => $input->internal->miscellaneous_account_id,
                    //         'debit' => 0,
                    //         'credit' => $total_amount,
                    //         'narration' => "Provision Charge Payable :: $user->name ($user->associate_id)",
                    //         'type' => 'pcp',
                    //         'source' => $input->import_master_id
                    //     ]);
                    //     if($misc_cost_diff < 0)
                    //     {
                    //         array_push($item_data, [
                    //             'cost_centre_id' => 2,
                    //             'chart_of_account_id' => $coa[15010104]->id,
                    //             'debit' => number_format(str_replace('-','',$misc_cost_diff),2,'.',''),
                    //             'credit' => 0,
                    //             'narration' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] Miscellanous Cost",
                    //             'type' => 'pcp',
                    //             'source' => $input->import_master_id,
                    //         ]);
                    //     }elseif ($misc_cost_diff > 0) {
                    //         array_push($item_data, [
                    //             'cost_centre_id' => 2,
                    //             'chart_of_account_id' => $coa[15010104]->id,
                    //             'debit' => 0,
                    //             'credit' => number_format($misc_cost_diff,2,'.',''),
                    //             'narration' => "Provision Charge Payable :: $user->name ($user->associate_id)",
                    //             'type' => 'pcp',
                    //             'source' => $input->import_master_id,
                    //         ]);
                    //     }
                    //     $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'PCP', $item_data, $exchange_rate->id, 0, 0, 0, 0, $json_data);

                    //     $el = EmployeeLedger::create([
                    //         'employee_id' => $user->id,
                    //         'date' => date('Y-m-d'),
                    //         'debit' => 0,
                    //         'credit' => $total_amount,
                    //         'payment_type' => 'cash',
                    //         'payment_details' => 'Provision Charge Payable',
                    //         'notes' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] Miscellanous Cost @ $user->name ($user->associate_id)",
                    //         'bank_account_id' => 0,
                    //         'exchange_rate_id' => $exchange_rate->id,
                    //         'subject_type' => 'App\Models\Commercial\ImportMaster',
                    //         'subject_id'   => $input->import_master_id
                    //     ]);
                    // }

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

                                    // if($type->amount > 0 && (isset($type->account_id) && !empty($type->account_id)))
                                    // {
                                    //     $provision_cost = isset($import_charge[$provision_types[$type->type_id][0]]) ? $import_charge[$provision_types[$type->type_id][0]]->debit : 0;
                                    //     $misc_cost_diff = $type->amount - $provision_cost;
                                    //     $total_amount = number_format($type->amount,2,'.','');
                                    //     $json_data = (object)[
                                    //         'source_point' => "C&F Import Charge (".$provision_types[$type->type_id][1].") Payable Create ",
                                    //         'show_json_data' => 1,
                                    //         'details' => [
                                    //             ['key'=> 'SOURCE','value'=> $provision_types[$type->type_id][1].' Payable'],
                                    //             ['key'=> 'B/L NO.','value'=> $input->bill_no],
                                    //             ['key'=> 'AMOUNT','value'=> $total_amount],
                                    //             ['key'=> 'PCP','value'=> 'YES'],//PCP = Provision Charges Payable
                                    //         ],
                                    //         'subject_id' => $billReceive->id,
                                    //         'subject_type' => 'pcp_'.str_replace(' ','_',str_replace('&','n',strtolower($provision_types[$type->type_id][1]))),
                                    //     ];

                                    //     $item_data = [];
                                    //     array_push($item_data, [
                                    //         'cost_centre_id' => 2,
                                    //         'chart_of_account_id' => $coa[3010305]->id,
                                    //         'debit' => $total_amount,
                                    //         'credit' => 0,
                                    //         'narration' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] ".$provision_types[$type->type_id][1],
                                    //         'type' => 'pcp',
                                    //         'source' => $input->import_master_id,
                                    //     ]);
                                    //     array_push($item_data, [
                                    //         'cost_centre_id' => 2,
                                    //         'chart_of_account_id' => $type->account_id,
                                    //         'debit' => 0,
                                    //         'credit' => $total_amount,
                                    //         'narration' => "Provision Charge Payable :: $user->name ($user->associate_id)",
                                    //         'type' => 'pcp',
                                    //         'source' => $input->import_master_id
                                    //     ]);
                                    //     if($misc_cost_diff < 0)
                                    //     {
                                    //         array_push($item_data, [
                                    //             'cost_centre_id' => 2,
                                    //             'chart_of_account_id' => $coa[15010104]->id,
                                    //             'debit' => number_format(str_replace('-','',$misc_cost_diff),2,'.',''),
                                    //             'credit' => 0,
                                    //             'narration' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] ".$provision_types[$type->type_id][1],
                                    //             'type' => 'pcp',
                                    //             'source' => $input->import_master_id,
                                    //         ]);
                                    //     }elseif ($misc_cost_diff > 0) {
                                    //         array_push($item_data, [
                                    //             'cost_centre_id' => 2,
                                    //             'chart_of_account_id' => $coa[15010104]->id,
                                    //             'debit' => 0,
                                    //             'credit' => number_format($misc_cost_diff,2,'.',''),
                                    //             'narration' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] ".$provision_types[$type->type_id][1],
                                    //             'type' => 'pcp',
                                    //             'source' => $input->import_master_id,
                                    //         ]);
                                    //     }
                                    //     $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'PCP', $item_data, $exchange_rate->id, 0, 0, 0, 0, $json_data);

                                    //     EmployeeLedger::create([
                                    //         'employee_id' => $user->id,
                                    //         'date' => date('Y-m-d'),
                                    //         'debit' => 0,
                                    //         'credit' => $total_amount,
                                    //         'payment_type' => 'cash',
                                    //         'payment_details' => 'Provision Charge Payable',
                                    //         'notes' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] ".$provision_types[$type->type_id][1]." @ $user->name ($user->associate_id)",
                                    //         'bank_account_id' => 0,
                                    //         'exchange_rate_id' => $exchange_rate->id,
                                    //         'subject_type' => 'App\Models\Commercial\ImportMaster',
                                    //         'subject_id'   => $input->import_master_id
                                    //     ]);
                                    // }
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

                            // if($type->amount > 0 && (isset($type->account_id) && !empty($type->account_id)))
                            // {
                            //     $provision_cost = isset($import_charge[$provision_types[$type->id][0]]) ? $import_charge[$provision_types[$type->id][0]]->debit : 0;
                            //     $misc_cost_diff = $type->amount - $provision_cost;
                            //     $total_amount = number_format($type->amount,2,'.','');
                            //     $json_data = (object)[
                            //         'source_point' => "C&F Import Charge (".$provision_types[$type->id][1].") Payable Create ",
                            //         'show_json_data' => 1,
                            //         'details' => [
                            //             ['key'=> 'SOURCE','value'=> $provision_types[$type->id][1].' Payable'],
                            //             ['key'=> 'B/L NO.','value'=> $input->bill_no],
                            //             ['key'=> 'AMOUNT','value'=> $total_amount],
                            //             ['key'=> 'PCP','value'=> 'YES'],//PCP = Provision Charges Payable
                            //         ],
                            //         'subject_id' => $billReceive->id,
                            //         'subject_type' => 'pcp_'.str_replace(' ','_',str_replace('&','n',strtolower($provision_types[$type->id][1]))),
                            //     ];

                            //     $item_data = [];
                            //     array_push($item_data, [
                            //         'cost_centre_id' => 2,
                            //         'chart_of_account_id' => $coa[3010305]->id,
                            //         'debit' => $total_amount,
                            //         'credit' => 0,
                            //         'narration' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] ".$provision_types[$type->id][1],
                            //         'type' => 'pcp',
                            //         'source' => $input->import_master_id,
                            //     ]);
                            //     array_push($item_data, [
                            //         'cost_centre_id' => 2,
                            //         'chart_of_account_id' =>$type->account_id,
                            //         'debit' => 0,
                            //         'credit' => $total_amount,
                            //         'narration' => "Provision Charge Payable :: $user->name ($user->associate_id)",
                            //         'type' => 'pcp',
                            //         'source' => $input->import_master_id
                            //     ]);
                            //     if($misc_cost_diff < 0)
                            //     {
                            //         array_push($item_data, [
                            //             'cost_centre_id' => 2,
                            //             'chart_of_account_id' => $coa[15010104]->id,
                            //             'debit' => number_format(str_replace('-','',$misc_cost_diff),2,'.',''),
                            //             'credit' => 0,
                            //             'narration' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] ".$provision_types[$type->id][1],
                            //             'type' => 'pcp',
                            //             'source' => $input->import_master_id,
                            //         ]);
                            //     }elseif ($misc_cost_diff > 0) {
                            //         array_push($item_data, [
                            //             'cost_centre_id' => 2,
                            //             'chart_of_account_id' => $coa[15010104]->id,
                            //             'debit' => 0,
                            //             'credit' => number_format($misc_cost_diff,2,'.',''),
                            //             'narration' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] ".$provision_types[$type->id][1],
                            //             'type' => 'pcp',
                            //             'source' => $input->import_master_id,
                            //         ]);
                            //     }
                            //     $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'PCP', $item_data, $exchange_rate->id, 0, 0, 0, 0, $json_data);

                            //     EmployeeLedger::create([
                            //         'employee_id' => $user->id,
                            //         'date' => date('Y-m-d'),
                            //         'debit' => 0,
                            //         'credit' => $total_amount,
                            //         'payment_type' => 'cash',
                            //         'payment_details' => 'Provision Charge Payable',
                            //         'notes' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] ".$provision_types[$type->type_id][1]." @ $user->name ($user->associate_id)",
                            //         'bank_account_id' => 0,
                            //         'exchange_rate_id' => $exchange_rate->id,
                            //         'subject_type' => 'App\Models\Commercial\ImportMaster',
                            //         'subject_id'   => $input->import_master_id
                            //     ]);
                            // }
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

    public function export_cnf_bill_store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            // dd(json_decode($request->fields));
            $input = json_decode($request->fields);
            // dd($input);
            $bill_no_exist_check = DB::table('mbmcomm.cf_export_bill_master')
            ->where('export_master_id',$input->export_master_id)
            ->when(isset($input->subject_id) && !empty($input->subject_id),function($q) use ($input){
                $q->where('id','<>',$input->subject_id);
            })->exists();
            if($bill_no_exist_check)
            {
                $data['message'] = "This Invoice already exist!";
                return response()->json($data);
            }

            $collection = collect($input)->only(['export_master_id','total_micellaneous_cost', 'total_charge', 'grand_total']);
            $collection = empty($input->id) ? $collection->merge(['created_by' => auth()->user()->id]) : $collection->merge(['updated_by' => auth()->user()->id]);

            if(!empty($input->subject_id))
            {
                $bill_master = CFExportBillMaster::with('bill_child')->findOrFail($input->subject_id);
                $bill_master->update($collection->all());
            }else{
                $bill_master = CFExportBillMaster::create($collection->all());
                $bill_master = CFExportBillMaster::with('bill_child')->find($bill_master->id);
            }
            if($bill_master)
            {
                $exportMaster = ExportMaster::with('file')->find($input->export_master_id);
                $exportMaster->update(['cf_bill_status'=>'1']);

                $departmentId = auth()->user()->employee->as_department_id;
                $billReceive = BillReceive::updateOrCreate(['id' => $input->id],[
                    'bill_receive_type' => $input->bill_receive_type,
                    'department_id' => $departmentId,
                    'amount' => $bill_master->grand_total,
                    'currency' => 2,//2=BDT
                    'unit_id' => $exportMaster->file->hr_unit,
                    // 'file_path' => $request->hasFile("files") ? 1 : null,
                    'bill_of_date' => $input->bill_of_date,
                    'created_by' => auth()->user()->id,
                    'subject_id' => $bill_master->id,
                    'subject_type' => 'App\Models\Commercial\CFExportBillMaster'
                ]);

                $billReceiveHistory = BillReceiveHistory::create([
                    'bill_recieve_id' => $billReceive->id,
                    'status' => 0,
                    'receive_status' => 0,
                    'comment' => 'New C&F Import Bill Created',
                    'date' => date('Y-m-d'),
                    'created_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);

                $types = [];
                foreach ($input->category_groups as $group) {
                    foreach ($group as $category) {
                        foreach ($category->type_list as $type) {
                            if(!empty($type->amount) && ($type->amount > 0))
                            {
                                $types[] = [
                                    'bill_master_id' => $bill_master->id,
                                    'imp_bill_cat_id' => $category->imp_bill_cat_id,
                                    'imp_bill_type_id' => $type->type_id,
                                    'calculation' => $type->calculation,
                                    'amount' => $type->amount,
                                    'created_by' => auth()->user()->id
                                ];
                            }

                        }
                    }
                }
                if(count($types) > 0)
                {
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
                        if(DB::table('mbm_bt.bill_receive_file')->where('bill_receive_id',$billReceive->id)->count() > 0)
                        {
                            BillReceive::findOrFail($billReceive->id)->update(['file_path'=>1]);
                        }
                    }
                }

                $data['type'] = 'success';
                $data['message'] = 'Data saved successfully';

            }else{
                $data['message'] = 'Failed to save data';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function insurance_list(Request $request)
    {
        $insurance_company_id = $request->insurance_company_id;
        $bill_rcv_id  = isset($request->bill_rcv_id) ? $request->bill_rcv_id : null;
        return response()->json($this->billTrackingService->insurance_list($insurance_company_id, $bill_rcv_id));
    }
}
