<?php

namespace App\Http\Controllers\BillTracking;

use App\User;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use Barryvdh\DomPDF\Facade as PDF;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use DB, Validator, Excel, ZipArchive;
use App\Models\BillTracking\BtInvoice;
use App\Services\Common\CommonService;
use App\Models\BillTracking\AccountHead;
use App\Models\BillTracking\BillReceive;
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
use App\Http\Resources\BillTracking\BillReceiveDataTableCollection;

class BillReceiveController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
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
        //        $transportSupplierData = [
        //            [
        //                "id" => "3274",
        //                "name" => "Perfect Transport Ltd",
        //                "cod" => "",
        //                "supplier" => "Perfect Transport Ltd",
        //            ],
        //            [
        //                "id" => "3275",
        //                "name" => "Oriental Transport Ltd",
        //                "cod" => "",
        //                "supplier" => "Oriental Transport Ltd",
        //            ],
        //            [
        //                "id" => "3276",
        //                "name" => "Jony Transport Ltd",
        //                "cod" => "",
        //                "supplier" => "Jony Transport Ltd",
        //            ],
        //            [
        //                "id" => "3277",
        //                "name" => "Sonali Transport Ltd",
        //                "cod" => "",
        //                "supplier" => "Sonali Transport Ltd",
        //            ],
        //            [
        //                "id" => "3278",
        //                "name" => "Shymoli Transport Ltd",
        //                "cod" => "",
        //                "supplier" => "Shymoli Transport Ltd",
        //            ],
        //            [
        //                "id" => "3279",
        //                "name" => "Driver Unnoyon Somiti",
        //                "cod" => "",
        //                "supplier" => "Driver Unnoyon Somiti",
        //            ],
        //            [
        //                "id" => "3280",
        //                "name" => "Arnisha Transport Ltd",
        //                "cod" => "",
        //                "supplier" => "Arnisha Transport Ltd",
        //            ],
        //            [
        //                "id" => "3281",
        //                "name" => "MBM Transport Ltd",
        //                "cod" => "",
        //                "supplier" => "MBM Transport Ltd",
        //            ],
        //            [
        //                "id" => "3282",
        //                "name" => "Arafat Alim Transport Ltd",
        //                "cod" => "",
        //                "supplier" => "Arafat Alim Transport Ltd",
        //            ],
        //            [
        //                "id" => "3283",
        //                "name" => "APL Logistics Ltd",
        //                "cod" => "",
        //                "supplier" => "APL Logistics Ltd",
        //            ],
        //        ];
        //        $suppliers = DB::connection("oracle")
        //            ->table("comp_lb")
        //            ->select(
        //                "id",
        //                "name",
        //                "cod",
        //                DB::raw("CONCAT(CONCAT(cod, ' | '), name) as supplier")
        //            )
        //            ->get();
        //
        //        $collection = collect($suppliers)
        //            ->merge($transportSupplierData)
        //            ->all();
        //
        ////         $data['transportNameView'] = collect($suppliers)
        ////         ->merge($transportSupplierData)
        ////         ->pluck('name', 'id')
        ////         ->all();
        //        $data["transportName"] = $collection;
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

        if ($departmentId != '') {
            $query->where('department_id', $departmentId);
        }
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
            $billReceive->status = 0;
            $billReceive->created_by = auth()->user()->id;
            $billReceive->save();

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
            dd($request->all());
            $bill_no_exist_check = DB::table('mbmcomm.cf_import_bill_master')->where('bill_no', $request->bill_no)->when(!empty($request->id), function ($q) use ($request) {
                $q->where('id', '<>', $request->id);
            })->exists();
            if ($bill_no_exist_check) {
                $data['message'] = "This B/E Number already exist!";
                return response()->json($data);
            }

            $collection = collect($request->all())->only(['bill_no', 'file_id', 'import_master_id', 'total_micellaneous_cost', 'total_charge', 'grand_total','type']);
            $collection = empty($request->id) ? $collection->merge(['created_by' => auth()->user()->id]) : $collection->merge([
                'miscellaneous_coa_id' => isset($request->internal) ? $request->internal['miscellaneous_account_id'] : null,
                'updated_by' => auth()->user()->id
            ]);
            if (!empty($request->id)) {
                $bill_master = CFImportBillMaster::with('bill_child')->findOrFail($request->id);
                $bill_master->update($collection->all());
            } else {
                $bill_master = CFImportBillMaster::create($collection->all());

                $bill_master = CFImportBillMaster::with('bill_child')->find($bill_master->id);
            }
            if ($bill_master) {
                if (empty($request->id)) {
                    DB::table('mbmcomm.import_master')->where('id', $request->import_master_id)->update(['cf_bill_status' => '1']);
                }

                $types = [];
                if($request->type == 'Internal')
                {
                    foreach ($request->internal['category_groups'] as $group) {
                        foreach ($group as $category) {
                            // dd($category);
                            foreach ($category['type_list'] as $type) {
                                if (!empty($type['amount']) && ($type['amount'] > 0)) {
                                    $types[] = [
                                        'bill_master_id' => $bill_master->id,
                                        'imp_bill_cat_id' => $category['imp_bill_cat_id'],
                                        'imp_bill_type_id' => $type['type_id'],
                                        'calculation' => $type['calculation'],
                                        'amount' => $type['amount'],
                                        'coa_id' => isset($type['account_id']) ? $type['account_id'] : null,
                                        'created_by' => auth()->user()->id
                                    ];
                                }
                            }
                        }
                    }
                }else{
                    foreach ($request->external['category'] as $type) {
                        if (!empty($type['amount']) && ($type['amount'] > 0)) {
                            $types[] = [
                                'bill_master_id' => $bill_master->id,
                                'imp_bill_cat_id' => $type['imp_bill_cat_id'],
                                'imp_bill_type_id' => $type['id'],
                                'calculation' => $type['calculation'],
                                'amount' => $type['amount'],
                                'coa_id' => isset($type['account_id']) ? $type['account_id'] : null,
                                'created_by' => auth()->user()->id
                            ];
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


                
                $data['type'] = 'success';
                $data['message'] = 'Data saved successfully';

                $data['value'] =  DB::table('mbmcomm.cf_import_bill_master AS a')
                    ->join('mbmcomm.import_master as im', 'a.import_master_id', '=', 'im.id')
                    ->join('cm_file as f', 'a.file_id', '=', 'f.id')
                    ->where('a.id', $bill_master->id)
                    ->orderBy('a.id', 'DESC')
                    ->select('a.*', 'f.file_no', 'im.transp_doc_no1 as bl_no', 'im.transp_doc_date as bl_date', 'im.package', 'im.pkg_value')
                    ->first();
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
