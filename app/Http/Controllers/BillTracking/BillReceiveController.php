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
use App\Models\PmsModels\Suppliers;
use App\Models\Transport\TrVehicle;
use App\Http\Controllers\Controller;
use App\Models\Commercial\BTBMaster;
use App\Models\Transport\TrBillType;
use App\Models\Transport\TrSupplier;
use Illuminate\Support\Facades\File;
use Rap2hpoutre\FastExcel\FastExcel;
use Illuminate\Support\Facades\Cache;
use App\Models\BillTracking\BtInvoice;
use App\Models\Commercial\Bank\CmFile;
use App\Models\Merch\MrCommonApproval;
use App\Models\PmsModels\HrDepartment;
use App\Services\Common\CommonService;
use App\Models\Commercial\ExportMaster;
use App\Models\Commercial\ImportMaster;
use App\Models\BillTracking\AccountHead;
use App\Models\BillTracking\BillReceive;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\EmployeeLedger;
use App\Services\Finance\FinanceService;
use App\Models\Commercial\Setup\CnfAgent;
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
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\BillTracking\BillTrackingTruck;
use App\Models\BillTracking\BillReceiveHistory;
use App\Models\BillTracking\BtCommercialInvoice;
use App\Models\BillTracking\Setup\TransportName;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\Commercial\ImportBillCategoryType;
use App\Services\BillTracking\BillTrackingService;
use App\Exports\BillReceive\BillReceiveReportExport;
use App\Models\Commercial\Setup\InsuranceCompanyName;
use App\Models\BillTracking\Setup\ServiceSupportBillType;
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

    //supplier types in supplier ledger type
    // 1=Merchandise Supplier,
    // 2=PMS Supplier,
    // 3=Transport Supplier,
    // 4=Shipping Company,
    // 5=Export Forwarder,
    // 6=Insurance Company,
    // 8=CnfAgent,
    // 9=Buyer,
    // 10=Sub Contract,
    // 11=FCL Supplier,
    // 12=Utilities,
    // 13=Office & Factory Rent Suppliers,
    // 14=Receivable Local Supplier,
    // 15=License Renewal Suppliers,
    // 16=MCon Trading Suppliers

    //supplier type in bill type
    // 1=Merchandising,
    // 2=Transport,
    // 3=Shipping Company,
    // 4=Freight Forwarder,
    // 5=Insurance Company,
    // 6=Purchase,
    // 10=Sub Contract
    
    protected const SUPPLIER_TYPE = [
        1 => 'App\Models\Merch\Supplier',
        2 => 'App\Models\Merch\Supplier',//'App\Models\Transport\TrSupplier',
        3 => 'App\Models\Merch\Supplier',//'App\Models\Commercial\Setup\ShippingCompany',
        4 => 'App\Models\Merch\Supplier',//'App\Models\Commercial\Setup\ExportForwarder',
        5 => 'App\Models\Merch\Supplier',//'App\Models\Commercial\Setup\InsuranceCompanyName',
        6 => 'App\Models\Merch\Supplier',//'App\Models\PmsModels\Suppliers',
        7 => 'App\Models\Merch\Supplier',//'App\Models\Commercial\Setup\CnfAgent',
        9 => 'App\Models\Commercial\MrBuyer',
        10 => 'App\Models\Merch\Supplier',//'App\Models\Merch\SubContractSupplier',
        11 => 'App\Models\Merch\Supplier',//'App\Models\PmsModels\FCLCustomer',
        12 => 'App\Models\Merch\Supplier',//'App\Models\PmsModels\Utilities',
        13 => 'App\Models\Merch\Supplier',//'App\Models\PmsModels\OfficeFactoryRentSupplier',
        15 => 'App\Models\Merch\Supplier',//'App\Models\PmsModels\LicenseRenewalSupplier',
    ];

    // protected const SUPPLIER_TYPE = [
    //     0 => 'App\User',
    //     1 => 'App\Models\Merch\Supplier',
    //     2 => 'App\Models\PmsModels\Suppliers',
    //     3 => 'App\Models\Transport\TrSupplier',
    //     4 => 'App\Models\Commercial\Setup\ShippingCompany',
    //     5 => 'App\Models\Commercial\Setup\ExportForwarder',
    //     6 => 'App\Models\Commercial\Setup\InsuranceCompanyName',
    //     7 => 'App\Models\Transport\TrVehicle',
    //     8 => 'App\Models\Commercial\Setup\CnfAgent',
    //     9 => 'App\Models\Commercial\MrBuyer',
    //     10 => 'App\Models\Merch\SubContractSupplier',
    //     11 => 'App\Models\PmsModels\FCLCustomer',
    //     12 => 'App\Models\PmsModels\Utilities',
    //     13 => 'App\Models\PmsModels\OfficeFactoryRentSupplier',
    //     15 => 'App\Models\PmsModels\LicenseRenewalSupplier',
    // ];

    /**
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $data['billType'] = [];
        if (auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Developer')) {
            $data['billType'] = BillType::select('id', 'bill_type', 'supplier_type','coa_id','section_type','tt_rtgs')->get();
        } else {
            $data['billType'] = BillType::with('many_departments')->where(function($q){
                $q->whereHas('many_departments', function ($query){
                    $query->where('department_id', auth()->user()->employee->as_department_id);
                });
            })->select('id', 'bill_type', 'supplier_type','coa_id','section_type','tt_rtgs')->get();
        }
        $merchant_supplier = Supplier::select(
            "sup_id as id",
            "sup_name as name",
            DB::raw("'1' as st"),
            DB::raw("CONCAT_WS('_',sup_id,1) as sup_group")
        )
        ->addSelect(DB::raw("'App\\\\Models\\\\Merch\\\\Supplier' as subject_type"))
        ->where('status', 1)
        ->where('sup_name', '!=', '')
        ->orderBy('sup_name', 'asc')
        ->get();

        // return $merchant_supplier;
        // $transport_suppliers = TrSupplier::where('status',1)->selectRaw("id,name,'App\\\\Models\\\\Transport\\\\TrSupplier' as subject_type,'2' as st,CONCAT_WS('_',id,2) as sup_group")->get()->toArray();
        // $shipping_supplier = ShippingCompany::select('id', 'ship_company_name as name',DB::raw("'3' as st"),DB::raw("CONCAT_WS('_',id,3) as sup_group"))->addSelect(DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\ShippingCompany' as subject_type"))->get()->toArray();
        // $export_forwarder = ExportForwarder::select('id', 'name',DB::raw("'4' as st"),DB::raw("CONCAT_WS('_',id,4) as sup_group"), DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\ExportForwarder' as subject_type"))->get()->toArray();
        // $insurance_companies = InsuranceCompanyName::select('id', 'company_name as name',DB::raw("'5' as st"),DB::raw("CONCAT_WS('_',id,5) as sup_group"), DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\InsuranceCompanyName' as subject_type"))->get()->toArray();
        // $pms_supplier = Suppliers::select('id', 'name',DB::raw("'6' as st"),DB::raw("CONCAT_WS('_',id,6) as sup_group"), DB::raw("'App\\\\Models\\\\PmsModels\\\\Suppliers' as subject_type"))->whereIn('approved_by',['purchase-approved','management-approved'])->get()->toArray();
        // $cnf_agents = CnfAgent::select('id', 'agent_name as name',DB::raw("'7' as st"),DB::raw("CONCAT_WS('_',id,7) as sup_group"), DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\CnfAgent' as subject_type"))->get()->toArray();
        // $suppliers = array_merge($merchant_supplier,$shipping_supplier,$export_forwarder,$transport_suppliers,$insurance_companies,$pms_supplier,$cnf_agents);
        $data['supplier'] = $data['input_suppliers'] = $merchant_supplier;
        $data['local_supplier'] = $localSuppliers = DB::table('pms.local_suppliers as ls')
        ->select('ls.id', 'ls.name') // add more columns if needed
        ->whereNull('ls.deleted_at') // if soft delete exists
        ->where('ls.status', 1)
        ->orderBy('ls.name')
        ->get();
        // $data['insurance_companies'] = InsuranceCompanyName::select('id','company_name')->get();
        $data['vehicles'] = TrVehicle::select('id','vehicle_no')->get();
        $data['transport_bill_types'] = TrBillType::select('id','name','ledger_type')->get();
        $data['freight_modes'] = [
            [
                'label' => '(None)',
                'value' =>BillReceive::FREIGHT_BILL_MODE_NONE,
            ],
            [
                'label' => 'Ocean',
                'value' =>BillReceive::FREIGHT_BILL_MODE_OCEAN,
            ],
            [
                'label' => 'Air',
                'value' =>BillReceive::FREIGHT_BILL_MODE_AIR,
            ],
            [
                'label' => 'Ocean/ Air',
                'value' =>BillReceive::FREIGHT_BILL_MODE_OCEAN_AIR,
            ]
        ];
        $data['service_support_bill_types'] = ServiceSupportBillType::select('id','name')->get();
        $data['departments'] = HrDepartment::select('hr_department_id','hr_department_name')->get();
        $data['epzs'] = DB::table('mbmcomm.cm_epz')->select('id','name')->get();

        $data['merchandisers'] = User::whereHas('employee',function($q){
            $q->whereIn('as_department_id',[53,57,72]);
        })->select('id',DB::raw("CONCAT(name,' | ',associate_id) as name"))->get()->toArray();
        $data['unitList'] = Unit::where('hr_unit_id','<>',5)->get();
        $data['currencies'] = DB::table('currencies')->get();
        $data['current_date'] = date('Y-m-d');
        $data['super_admin'] = auth()->user()->hasRole('Super Admin') ? true : false;
        $data['unit_bill_viewer'] = auth()->user()->canany(['Unit Bill List']) ? true : false;
        $data['finance_user'] = auth()->user()->canany(['Bill Approval Settlement',
        'Bill Approval Finance Reviewer']) ? true : false;
        $data['user_id'] = auth()->user()->id;
        $data['buyers'] = DB::table('mr_buyer')->selectRaw("b_id,b_name")->get()->keyBy('b_id');

        $data['users'] = [];
        if(!auth()->user()->hasRole('Super Admin') && auth()->user()->canany(['Unit Bill List'])){
            $qry = BillReceive::with(['submitted_by'])
            ->where('department_id', (int) auth()->user()->employee->as_department_id)
            ->groupBy('created_by')->get();
            foreach($qry as $ftc){
                $data['users'][] = [
                    'id' => $ftc->created_by,
                    'name' => $ftc->submitted_by->name.' | '.$ftc->submitted_by->associate_id,
                ];
            }
        } else {
            $data['users'] = User::selectRaw("id,CONCAT(name,' | ',associate_id) as name")->get();
        }
        return view('bill-tracking.bill_recieve', compact('data'));
    }

    public function getLocalSuppliers(Request $request){
        $localSuppliers = DB::table('pms.local_suppliers as ls')
        ->select('ls.id', 'ls.name') // add more columns if needed
        ->whereNull('ls.deleted_at') // if soft delete exists
        ->where('ls.status', 1)
        ->orderBy('ls.name')
        ->get();

        return response()->json([
            'status' => true,
            'localSuppliers'   => $localSuppliers
        ]);
    }

    public function list(Request $request)
    {
        // dd(auth()->user()->canany(['Unit Bill List']));
        // dd($request->bill_type_id == 1);
        // dd($request->all());
        $query = BillReceive::with(['subject','truck_no','vehicle_no','supplier','local_supplier']);
        // dd($query);
        // ->where('bill_receive_type','<>',94);//94 = Sub Contract Expense (Sewing)
        $userId = auth()->user()->id;

        if (($request->has('bill_type_id') && $request->bill_type_id == 1) && in_array(auth()->user()->id, BillReceive::$grp_user)) {
            $query->where(function($q) use ($userId){
                $q->whereIn('author_id', BillReceive::$grp_user)->orWhere('created_by', BillReceive::$grp_user);
            });
        } else if (!auth()->user()->hasRole('Super Admin') && !auth()->user()->canany(['Bill Approval Settlement','Bill Approval Finance Reviewer'])) {
            if(auth()->user()->canany(['Bill Draft'])){
                $query->where(function($q) use ($userId){
                    $q->where('author_id', $userId)->orWhere('is_draft', 1);
                });
            } else if (auth()->user()->canany(['Unit Bill List'])){
                // dd(auth()->user()->employee->as_department_id);
                $query->where(function($q){
                    $q->where('department_id', (int) auth()->user()->employee->as_department_id);
                });
                // dd($query->get());

                if(!isset($request->user_id)){
                    $query->where(function($q) use ($userId){
                        $q->where('author_id', $userId)->orWhere('created_by', $userId);
                    });
                }
            } else {
                $query->where(function($q) use ($userId){
                    $q->where('author_id', $userId)->orWhere('created_by', $userId);
                });
            }
        }

        $query->when(isset($request->invoice_no) && !empty($request->invoice_no),function($q) use ($request){
            $q->where('invoice_no','LIKE',"%".$request->invoice_no."%");
        })
        ->when(isset($request->from_date) && !empty($request->from_date) && isset($request->to_date) && !empty($request->to_date),function($q) use ($request){
                $q->whereBetween('bill_of_date',[$request->from_date,$request->to_date]);
        })
        ->when(isset($request->bill_type_id) && !empty($request->bill_type_id),function($q) use ($request){
            $q->where('bill_receive_type',$request->bill_type_id);
        })
        ->when(isset($request->transport_bill_type) && !empty($request->transport_bill_type),function($q) use ($request){
            $q->where('transport_bill_type',$request->transport_bill_type);
        })
        ->when(isset($request->service_support_bill_type) && !empty($request->service_support_bill_type),function($q) use ($request){
            $q->where('service_support_bill_type',$request->service_support_bill_type);
        })
        ->when(isset($request->vehicle_id) && !empty($request->vehicle_id),function($q) use ($request){
            $q->where([['supplier_id',$request->vehicle_id],['supplier_type','App\Models\Transport\TrVehicle']]);
        })
        ->when(isset($request->tr_supplier_id) && !empty($request->tr_supplier_id),function($q) use ($request){
            $q->where([['supplier_id',$request->tr_supplier_id],['supplier_type','App\Models\Transport\TrSupplier']]);
        })
        ->when(isset($request->insurance_company_id) && !empty($request->insurance_company_id),function($q) use ($request){
            $q->where([['supplier_id',$request->insurance_company_id],['supplier_type','App\Models\Commercial\Setup\InsuranceCompanyName']]);
        })
        ->when(isset($request->other_supplier_id) && !empty($request->other_supplier_id),function($q) use ($request){
            $supplier_explode = explode('_',$request->other_supplier_id);
            if(isset($supplier_explode[1])){
                $q->where([['supplier_id',$supplier_explode[0]],['supplier_type',self::SUPPLIER_TYPE[$supplier_explode[1]]]]);
            }
        })
        ->when(isset($request->local_supplier_id) && !empty($request->local_supplier_id),function($q) use ($request){
            $q->where('local_supplier_id',$request->local_supplier_id);            
        })
        ->when(isset($request->unit_id) && !empty($request->unit_id),function($q) use ($request){
            $q->where('unit_id',$request->unit_id);
        })
        ->when(isset($request->amount) && !empty($request->amount),function($q) use ($request){
            $q->where('amount',$request->amount);
        })
        ->when(isset($request->min_amount) && !empty($request->min_amount) && isset($request->max_amount) && !empty($request->max_amount),function($q) use ($request){
            $q->whereBetween('amount',[$request->min_amount,$request->max_amount]);
        })
        ->when(isset($request->user_id) && !empty($request->user_id),function($q) use ($request){
            $q->where('author_id',$request->user_id);
        })
        ->when(isset($request->billStatus),function($q) use ($request){
            $q->where('status', $request->billStatus);
        })

        ->when(isset($request->reference_no) && !empty($request->reference_no),function($q) use ($request){
            $q->whereHas('com_invoice',function($query) use ($request) {
                $query->where('invoice_no','like' ,'%' . $request->reference_no. '%');
            })
            ->orWhereHasMorph('subject',
                    [
                        CFImportBillMaster::class,
                        CFExportBillMaster::class
                    ],
                    function ($query, $type) use($request) {
                        if($type == "App\Models\Commercial\CFImportBillMaster")
                        {
                            $query->whereHas('import_master', function($query) use($request) {
                                $query->where('transp_doc_no1','like' ,'%' . $request->reference_no. '%');
                            });
                        }elseif ($type == "App\Models\Commercial\CFExportBillMaster") {
                            $query->whereHas('export_master', function($query) use($request) {
                                $query->where('bl_no','like' ,'%' . $request->reference_no. '%')
                                ->orWhere('invoice_no','like' ,'%' . $request->reference_no. '%');
                            });
                        }
                    });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('id');
        });
        // if ($request->has('search') && trim($request->get('search')) != '') {
        //     $searchKey = trim($request->get('search'));
        //     $query = $query->orWhere('amount', $searchKey)
        //         ->orWhere('invoice_no','LIKE',"%{$searchKey}%")
        //         ->orWhere('code','LIKE',"%{$searchKey}%")
        //         ->orWhereHas('unit', function (Builder $unit_builder) use ($searchKey) {
        //             $unit_builder->where('hr_unit_short_name', 'LIKE', "%{$searchKey}%");
        //         })
        //         ->orWhereHas('bill', function (Builder $builder) use ($searchKey) {
        //             $builder->where('bill_type', 'LIKE', "%{$searchKey}%");
        //         })
        //         // ->orWhereIn('expense_head', $accountHead)
        //         ->orWhereHas('costcenter', function (Builder $builder) use ($searchKey) {
        //             $builder->where('hr_department_name', 'LIKE', "%{$searchKey}%");
        //         })
        //         ->orWhereHas('invoice', function (Builder $builder) use ($searchKey) {
        //             $builder->where('invoice', 'LIKE', "%{$searchKey}%");
        //         })
        //         ->orWhereHas('com_invoice', function (Builder $builder) use ($searchKey) {
        //             $builder->where('invoice_no', 'LIKE', "%{$searchKey}%");
        //         })
        //         ->orWhereHas('insurance_list', function (Builder $builder) use ($searchKey) {
        //             $builder->where('mc_prefix_code', 'LIKE', "%{$searchKey}%");
        //         })
        //         ->orwhereHasMorph('subject',
        //         [
        //             CFImportBillMaster::class,
        //             CFExportBillMaster::class,
        //             InsuranceCompany::class,
        //         ],
        //         function ($query, $type) use($searchKey) {
        //             if($type == "App\Models\Commercial\CFImportBillMaster")
        //             {
        //                 $query->where('bill_no','like' ,'%' . $searchKey. '%')
        //                 ->orWhereHas('import_master', function($query) use($searchKey) {
        //                     $query->where('transp_doc_no1','like' ,'%' . $searchKey. '%');
        //                 });
        //             }elseif ($type == "App\Models\Commercial\CFExportBillMaster") {
        //                 $query->whereHas('export_master', function($query) use($searchKey) {
        //                     $query->where('bl_no','like' ,'%' . $searchKey. '%')
        //                     ->orWhere('invoice_no','like' ,'%' . $searchKey. '%');
        //                 });
        //             }elseif ($type == "App\Models\Commercial\InsuranceCompany") {
        //                 $query->where('company_name','like' ,'%' . $searchKey. '%');
        //             }
        //         });
        // }

        if(isset($request->excel) && $request->excel == 'download')
        {

            $data = $query->get();
            $cNfBillMasterIds = $data->where('bill_receive_type', 22)->pluck('subject_id')->unique()->filter(function ($value) {
                return $value !== null;
            });
            $cNfBillMaster = [];
            if ($cNfBillMasterIds->isNotEmpty()) {
                $cNfBillMaster = DB::table('mbmcomm.cf_import_bill_master as bm')
                    ->whereIn('bm.id', $cNfBillMasterIds)
                    ->leftJoin('cm_sales_contract as s', 'bm.file_id', '=', 's.file_no_id')
                    ->leftJoin('mr_buyer as b', 's.mr_buyer_b_id', '=', 'b.b_id')
                    ->pluck('s.mr_buyer_b_id', 'bm.id');
            }
            return $this->excelDownload($data, $cNfBillMaster);
        }

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $query = $query->paginate($per_page);

        $cNfBillMasterIds = $query->where('bill_receive_type', 22)->pluck('subject_id')->unique()->filter(function ($value) {
            return $value !== null;
        });

        if ($cNfBillMasterIds->isNotEmpty()) {
            $cNfBillMaster = DB::table('mbmcomm.cf_import_bill_master as bm')
                ->whereIn('bm.id', $cNfBillMasterIds)
                ->leftJoin('cm_sales_contract as s', 'bm.file_id', '=', 's.file_no_id')
                ->leftJoin('mr_buyer as b', 's.mr_buyer_b_id', '=', 'b.b_id')
                ->pluck('b.b_shortname', 'bm.id');

            $query->getCollection()->transform(function ($q) use ($cNfBillMaster) {
                $q->buyer_name = $cNfBillMaster[$q->subject_id] ?? null;
                return $q;
            });
        }

        return new QueryBuilderBaseDataTableCollection($query);
    }

    private function excelDownload($data, $cNfBillMaster = [])
    {
        $filename = storage_path('bill-list.xlsx');
        $buyerInfo = buyer_by_id();
       (new FastExcel($data))->export($filename, function($q)use($cNfBillMaster, $buyerInfo){
            $buyer = null;
            if($q->bill_receive_type == 22 && !empty($cNfBillMaster) && isset($cNfBillMaster[$q->subject_id])){
                $buyer = $buyerInfo[$cNfBillMaster[$q->subject_id]]->b_shortname??null;
            }
            return [
                'Unit' => optional($q->unit)->hr_unit_short_name,
                'Buyer' => $buyer,
                'Bill Type' => optional($q->bill)->bill_type.(isset($q->tr_bill_type) ? ' ('.$q->tr_bill_type->name.')' : ''),
                'Beneficiary' => !empty($q->supplier_name) ? $q->supplier_name : $this->subject_data($q),
                'Invoice No' => $q->invoice_no,
                'Invoice Date' => $q->bill_of_date,
                'Currency' => optional($q->currencyData)->currency_name,
                'Amount' => number_format($q->amount,2,'.',''),
                'Prepared By' => $q->author ? @$q->author->name : '',
                'Department' => optional($q->department)->hr_department_name,
                'Status' => $this->bill_status($q->status),
            ];
        });
        return response()->download($filename)->deleteFileAfterSend(true);
    }

    private function bill_status($value)
    {
        $status = '';
        switch ($value) {
            case '1':
                $status = 'Sent to HOD';
                break;
            case '2':
                $status = 'HOD Rejected';
                break;
            case '3':
                $status = 'Sent to Merchant';
                break;
            case '4':
                $status = 'Merchant Rejected';
                break;
            case '5':
                $status = 'Sent to Audit';
                break;
            case '6':
                $status = 'Audit Rejected';
                break;
            case '7':
                $status = 'Sent to Finance';
                break;
            case '8':
                $status = 'Finance Rejected';
                break;
            case '9':
                $status = 'Sent To Settlement';
                break;
            case '10':
                $status = 'Sent To Bill Reveiwer';
                break;
            case '11':
                $status = 'Bill Reviewer Accept';
                break;
            case '12':
                $status = 'Bill Reviewer Reject';
                break;
            case '13':
                $status = 'Sent To Audit Review';
                break;
            case '14':
                $status = 'Sent To Finance Reviewer';
                break;
            case '15':
                $status = 'Finance Reviewer Rejected';
                break;
            case '52':
                $status = 'Sent to Management Approval';
                break;
            case '16':
                $status = 'Complete';
                break;
            default:
                $status = 'Pending';
                break;
        }
        return $status;
    }

    private function subject_data($value)
    {
        $name = '';
        if(str_replace('\\', '-', $value->supplier_type) == 'App-Models-Merch-Supplier'){
            $name = @$value->supplier->sup_name;
        }elseif(str_replace('\\', '-', $value->supplier_type) == 'App-Models-Transport-TrVehicle'){
            $name = @$value->supplier->vehicle_no;
        }elseif(str_replace('\\', '-', $value->supplier_type) == 'App-Models-Transport-TrSupplier'){
            $name = @$value->supplier->name;
        }elseif(str_replace('\\', '-', $value->supplier_type) == 'App-Models-Commercial-Setup-ShippingCompany'){
            $name = @$value->supplier->ship_company_name;
        }elseif(str_replace('\\', '-', $value->supplier_type) == 'App-Models-Commercial-Setup-ExportForwarder'){
            $name = @$value->supplier->name;
        }elseif(str_replace('\\', '-', $value->supplier_type) == 'App-Models-Commercial-Setup-InsuranceCompanyName'){
            $name = @$value->supplier->company_name;
        }elseif(str_replace('\\', '-', $value->supplier_type) == 'App-Models-Commercial-Setup-CnfAgent'){
            $name = @$value->supplier->agent_name;
        }else{
            $name = $value && $value->supplier ? @$value->supplier->name : '';
        }
        return $name;
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $data['status'] = 'error';
        $input = json_decode($request->fields);
        // dd($input);
        $departmentId = $input->department_id ? $input->department_id : auth()->user()->employee->as_department_id;
        $cost_center = CostCentre::where(['hr_unit_id'=>$input->unit_id,'hr_department_id'=>$departmentId])->first();
        if(isset($input->cost_center_id) && (int) $input->cost_center_id > 0){
            $input->cost_center = (int) $input->cost_center_id;
        } else if($cost_center){
            $input->cost_center = (int) $cost_center->id;
        }

        $vehicle_model_type = '';
        $validation = [];
        $validation["unit_id"] = 
        $validation["cost_center"] = 
        $validation["bill_receive_type"] = 
        $validation["amount"] = 
        $validation["bill_of_date"] = 
        $validation["invoice_no"]  = 'required';
        if($input->bill_receive_type == 1)
        {          
            if($input->transport_bill_type)
            {
                $ledger_type = TrBillType::where('id',$input->transport_bill_type)->value('ledger_type');
                if($ledger_type == 1)
                {
                    if($input->supplier_id == ''){
                        $input->supplier_id = $input->vehicle_id;
                        $input->vehicle_id = '';
                    }

                    if(empty($input->supplier_id))
                    {
                        $data["message"][] = 'This vehicle is required';
                        return response()->json($data);
                    }
                    $vehicle_model_type = 'App\Models\Transport\TrVehicle';
                }else{
                    if(empty($input->supplier_id) && empty($input->supplier_name))
                    {
                        $data["message"][] = 'This supplier is required';
                    }

                }

                //dd($input);
            }
        } else if($input->bill_receive_type == BillType::BILL_TYPE_SERVICE_N_SUPPORT) {        
            if($input->service_support_bill_type) {
                if(empty($input->supplier_id) && empty($input->supplier_name)) {
                    $data["message"][] = 'This supplier is required';
                }
            }
        } else if($input->bill_receive_type == 13) {
            $validation["insurance_company_id"] = 'required';
        }else{
            if($input->local_supplier_id){
                $validation["local_supplier_id"] = 'required';
            }else if($input->supplier_name)
            {
                $validation["supplier_name"] = 'required';
            }else{
                $validation["supplier_id"] = 'required';
            }
        }
        
        $validator = Validator::make(collect($input)->all(), $validation);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return response()->json($data);
        }
        if($input->bill_receive_type == 1)
        {
            if($input->supplier_id)
            {
                if(BillReceive::where([['bill_receive_type',$input->bill_receive_type],
                ['invoice_no',$input->invoice_no],['transport_bill_type',$input->transport_bill_type],['supplier_id',$input->supplier_id]])->exists())
                {
                    $data["message"][] = 'This invoice no already submiited!';
                    return response()->json($data);
                }
            }else{
                if(BillReceive::where([['bill_receive_type',$input->bill_receive_type],
                ['invoice_no',$input->invoice_no],['transport_bill_type',$input->transport_bill_type]])->exists())
                {
                    $data["message"][] = 'This invoice no already submiited!';
                    return response()->json($data);
                }
            }
        } else if($input->bill_receive_type == BillType::BILL_TYPE_SERVICE_N_SUPPORT) {
            if($input->supplier_id) {
                if(BillReceive::where([['bill_receive_type',$input->bill_receive_type],
                ['invoice_no',$input->invoice_no],['service_support_bill_type',$input->service_support_bill_type],['supplier_id',$input->supplier_id]])->exists())
                {
                    $data["message"][] = 'This invoice no already submiited!';
                    return response()->json($data);
                }
            } else {
                if(BillReceive::where([['bill_receive_type',$input->bill_receive_type],
                ['invoice_no',$input->invoice_no],['service_support_bill_type', $input->service_support_bill_type]])->exists())
                {
                    $data["message"][] = 'This invoice no already submiited!';
                    return response()->json($data);
                }
            }
        }else{
            if($input->local_supplier_id){
                if(BillReceive::where([['bill_receive_type',$input->bill_receive_type],
                ['invoice_no',$input->invoice_no],['local_supplier_id',$input->local_supplier_id]])->exists())
                {
                    $data["message"][] = 'This invoice no already submiited!';
                    return response()->json($data);
                }
            }
            else if($input->supplier_id)
            {
                if(BillReceive::where([['bill_receive_type',$input->bill_receive_type],
                ['invoice_no',$input->invoice_no],['supplier_id',$input->supplier_id]])->exists())
                {
                    $data["message"][] = 'This invoice no already submiited!';
                    return response()->json($data);
                }
            }else{
                if(BillReceive::where([['bill_receive_type',$input->bill_receive_type],['invoice_no',$input->invoice_no]])->exists())
                {
                    $data["message"][] = 'This invoice no already submiited!';
                    return response()->json($data);
                }
            }
        }

        // dd($input);


        $billType = BillType::find($input->bill_receive_type);

        // dd($billType);

        if($billType->section_type != 3)
        {
            if(count($input->commercial_invoice) == 0 && !in_array($input->bill_receive_type,[1,13,14]))
            {
                $data["message"][] = $billType->section_type == 2 ? 'Commercial Invoice Is Required' : 'Commercial BL No Is Required';
                return response()->json($data);
            }
        }

        DB::beginTransaction();
        try {
            $supplierType = '';
            if($vehicle_model_type)
            {
                $supplierType = $vehicle_model_type;
            }else if ($input->local_supplier_id) {
                $supplierType = '';
            }else{
                $supplierType = empty($input->supplier_name) ? self::SUPPLIER_TYPE[$billType->supplier_type] : '';

                if($input->bill_receive_type == 23){
                    $input['supplier_id'] = 3588;
                    $supplierType = 'App\Models\Merch\Supplier';
                }
            }
            // dd($supplierType);
            $sType = self::SUPPLIER_TYPE[$billType->supplier_type] ?? null;
            $sup_type = $sType ? basename(str_replace('\\', '/', $sType)) : '';
            $supplierTypes = [
                'Supplier' => 1,
                // 'Suppliers' => 2,
                // 'TrSupplier' => 3,
                // 'ShippingCompany' => 4,
                // 'ExportForwarder' => 5,
                // 'InsuranceCompanyName' => 6,
                'TrVehicle' => 7,
                // 'CnfAgent' => 8,
                'MrBuyer' => 9,
                // 'SubContractSupplier' => 10,
                // 'FCLCustomer' => 11,
                // 'Utilities' => 12,
                // 'OfficeFactoryRentSupplier' => 13,
                // 'LicenseRenewalSupplier' => 15
            ];

            $suptype = null;
            if($input->supplier_id){
                $suptype = $supplierTypes[$sup_type] ?? null;

                if($sup_type == 'CnfAgent' && $input->supplier_id && in_array($input->supplier_id, [3583, 3587, 3588])){
                    $suptype = null;
                }
            }
            
            $billReceive = [
                'code' => 'BL'.date('ymdHis'),
                'invoice_no' => $input->invoice_no,
                'bill_receive_type' => $input->bill_receive_type,
                'transport_bill_type' => $input->transport_bill_type,
                'service_support_bill_type' => $input->service_support_bill_type,
                'department_id' => $departmentId,
                'amount' => $input->amount,
                'rate' => $input->rate,
                'dollar_amount' => $input->dollar_amount,
                'buyer_id' => $input->buyer_id,
                'import_supplier' => $input->import_supplier,
                'remarks' => $input->remarks,
                'currency' => $input->currency,
                'cost_center' => $input->cost_center,
                'sub_cost_center_id' => isset($input->sub_cost_center_id) ? $input->sub_cost_center_id : NULL,
                'unit_id' => $input->unit_id,
                'supplier_id' => $input->supplier_id,
                'vehicle_id' => isset($input->vehicle_id) ? $input->vehicle_id : null,
                'supplier_name' => $input->supplier_name,
                'local_supplier_id' => $input->local_supplier_id,
                'season' => $input->season ?? null,
                'iou_adjust' => $input->iou_adjust,
                'iou_id' => $input->iou_id,
                'iou_adjustment' => $input->iou_adjust == 2 ? 1 : 0,
                'supplier_type' => $supplierType,
                'suptype' => $suptype,
                'bill_of_date' => $input->bill_of_date ? $input->bill_of_date : date('Y-m-d'),
                'created_by' => auth()->user()->id,
                'author_id' => auth()->user()->id == 348 ? 620 : ($input->is_draft == 2 ? auth()->user()->id : null),
                'tt_rtgs' => $input->tt_rtgs,
                'is_draft' => $input->is_draft ? $input->is_draft : 2,
            ];

            if($input->bill_receive_type == 13)//Insurance Charge Import
            {
                $billReceive['subject_type'] = 'App\Models\Merch\Supplier';
                $billReceive['subject_id'] = $input->insurance_company_id;
                $billReceive['supplier_id'] = $input->insurance_company_id;
            }

            if(in_array($input->bill_receive_type, [BillReceive::BILL_TYPE_FREIGHT_CHARGE_EXPROT, BillReceive::BILL_TYPE_FREIGHT_CHARGE_IMPORT]))//Insurance Charge Import
            {
                $billReceive['freight_mode'] = $input->freight_mode;
            }

            // dd($billReceive);
            $result = BillReceive::create($billReceive);

            BillReceiveHistory::create([
                'bill_recieve_id' => $result->id,
                'status' => 0,
                'receive_status' => 0,
                'comment' => 'New Bill Created',
                'date' => date('Y-m-d'),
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
            if (count($input->commercial_invoice) > 0) {
                foreach ($input->commercial_invoice as $key => $value) {
                    if(DB::table('mbm_bt.bt_commercial_invoice as ci')
                    ->join('mbm_bt.bill_receive as b','ci.bill_recieve_id','b.id')
                    ->where([
                        'b.bill_receive_type' => $input->bill_receive_type,
                        'ci.source_type'=> $value->source_type,
                        'ci.source_id'=> $value->source_id,
                    ])->exists())
                    {
                        DB::rollBack();
                        $data["message"][] = "This {$value->invoice_no} has already been submitted";
                        return response()->json($data);
                    }else{
                        BtCommercialInvoice::create(collect($value)->only(['source_id','source_type','invoice_no','invoice_date','bill_no','unit_id','amount','rate','dollar_amount'])->merge([
                                'bill_recieve_id'=>$result->id,
                                'created_by'=>auth()->user()->id,
                                'created_at'=>date('Y-m-d H:i:d')
                            ])->all());
                    }
                }

            }

            //Bill Invoice Information
            if (count($input->invoice_information) != 0) {
                $invoices = collect($input->invoice_information)->map(function($q) use ($result){
                    if($q->description && $q->amount)
                    {
                        return ['bill_recieve_id'=>$result->id,'invoice'=>$q->invoice,'invoice_date'=>$q->invoice_date,
                        'description'=>$q->description,'amount'=>$q->amount,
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
                        $filename = time() . "-" . preg_replace('/[^a-zA-Z0-9.]/','-',$file->getClientOriginalName());
                        $directory = 'assets/files/BillTracking/BillReceive/' . date('ymdHis') . '/';
                        if (!is_dir($directory)) {
                            mkdir($directory, 0755, true);
                        }

                        $file->move(public_path($directory), $filename);
                        $dir = $directory . $filename;
                        $bill_receive_file[] = [
                            'bill_receive_id' => $result->id,
                            'file_path' => $dir,
                            'file_name' => preg_replace('/[^a-zA-Z0-9.]/','-',$file->getClientOriginalName()),
                            'extension' => $file->getClientOriginalExtension()
                        ];
                    }
                    DB::table('mbm_bt.bill_receive_file')->insert($bill_receive_file);

                }
                if(DB::table('mbm_bt.bill_receive_file')->where('bill_receive_id',$result->id)->count() > 0)
                {
                    BillReceive::findOrFail($result->id)->update(['file_path'=>1]);
                }
            }

            if($input->bill_receive_type == 13 && $result){
                BTBChildInsurance::whereIn('id',$input->insurance_list)->update(['bill_rcv_id'=>$result->id]);
            }
            if($result)
            {

                $data['status'] = 'success';
                $data['message'] = 'Data Saved Successfully';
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


    public function show($id)
    {
        //
    }

    public function statusChange(Request $request, $id)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $billReceive = BillReceive::with('bill','tr_bill_type')->findOrFail($id);
            $bill_name = $billReceive->bill->bill_type.(isset($billReceive->tr_bill_type->name) ? ' ('.$billReceive->tr_bill_type->name.')' : '');

            if($billReceive->bill->approval_process_id == 11)
            {
                $billReceive->status = 10;//Sent to Reviewer
                $receive_status = 10;//Sent to Reviewer
                $comment = "Sent For Review";
                $approval_name = 'cf_bill';
                $description = 'Cost and Freight Bill';
                $getProcess = BillReceive::getCFBillProcess();
                //dd($getProcess->active_process[0]);
            }else {
                if($billReceive->tt_rtgs == 1)
                {
                    if(in_array($billReceive->bill_receive_type,[10]))
                    {
                        $billReceive->status = 3;//3=Sent to merchandiser
                        $receive_status = 3;//3=Sent to merchandiser
                        $comment = "Sent For Merchandiser Approval";
                    }else{
                        $billReceive->status = 1;//3=Sent HOD Approval
                        $receive_status = 1;//3=Sent HOD Approval
                        $comment = "Sent For Supervisor Approval";
                    }
                    $billReceive->merchandiser_id = in_array($billReceive->bill_receive_type,[10]) ? $request->merchandiser_id : '';
                    $approval_name = 'bill_approval';
                    $description = 'Bill';
                    $getProcess = BillReceive::getBillProcess();
                }else{
                    if($billReceive->tt_rtgs == 2){
                        $billReceive->status = 1;//3=Sent HOD Approval
                        $receive_status = 1;//3=Sent HOD Approval
                        $comment = "Sent For Supervisor Approval";
                        $approval_name = 'tt_bill';
                        $description = 'TT Bill';
                        $getProcess = BillReceive::getTTProcess();
                    } else {
                        $billReceive->status = 1;//3=Sent HOD Approval
                        $receive_status = 1;//3=Sent HOD Approval
                        $comment = "Sent For Supervisor Approval";
                        $approval_name = 'tt_rtgs_bill';
                        $description = 'TT RTGS Bill';
                        $getProcess = BillReceive::getTtRtgsProcess();
                    }
                }

            }

            $flag = 1;
            if($getProcess != null && count($getProcess->active_process) > 0){
                $firstStage = $getProcess->active_process[0];

                if(in_array($billReceive->bill_receive_type,[10]))
                {
                    $users = User::where('id',$request->merchandiser_id)->get();
                }elseif (auth()->user()->canany(['Bill Approval Approver','Own Bill Approver','TT RTGS Level One'])) {
                    if(auth()->user()->canany(['Own Bill Approver']))
                    {
                        $users = User::where('id',auth()->user()->id)->get();
                    }else{
                        $users = User::where('associate_id',auth()->user()->employee->reporting_to)->get();
                    }
                }elseif (in_array(auth()->user()->employee->as_department_id,[56])) {
                    $users = User::with('employee')->permission($firstStage->permission)->whereHas('employee',function($q) use ($billReceive){
                        $q->where('as_department_id',$billReceive->department_id);
                    })->get();
                }else{
                    if(in_array($billReceive->bill_receive_type,[15])){
                        $users = User::with('employee')->permission($firstStage->permission)->get();
                    } else {
                        $users = User::where('associate_id',auth()->user()->employee->reporting_to)->get();
                    }
                }

                //dd($users);

                if($users->isEmpty()){
                    $flag = 0;
                }
                if($flag == 0){
                    $data['message'] = 'No approval person found!';
                    return response()->json($data);
                }
                $approval = [
                    'process_id' => $firstStage->id,
                    'approval_name' => $approval_name,
                    'description' => $description,
                    'subject_type' => 'App\Models\BillTracking\BillReceive',
                    'subject_id' => $id,
                    'causer_type' => 'App\User',
                    'position' => 1,
                    'stage_status' => $firstStage->serial,
                    'permission' => $firstStage->permission,
                    'created_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s')
                ];
                if(auth()->user()->canany(['Bill Draft']) && empty($billReceive->author_id))
                {
                    $billReceive->author_id = auth()->user()->id;
                }
                $billReceive->save();
                $approve_data_exist = false;
                // if(in_array($billReceive->status,[1,3]))
                // {
                //     if(in_array($billReceive->bill_receive_type,[10]))
                //     {
                //         $approve_data_exist = !MrCommonApproval::where('approval_name',$approval_name)
                //         ->where('permission',$firstStage->permission)
                //         ->where('status',0)
                //         ->where('subject_id',$id)->exists();
                //     }else{
                //         $approve_data_exist = !MrCommonApproval::where('approval_name',$approval_name)
                //         ->where('permission',$firstStage->permission)
                //         ->where('status',0)
                //         ->where('subject_id',$id)->exists();
                //     }

                // }elseif ($billReceive->status == 10) {
                    $approve_data_exist = !MrCommonApproval::where('approval_name',$approval_name)
                    ->where('permission',$firstStage->permission)
                    ->where('status',0)
                    ->where('subject_id',$id)->exists();
                // }

                if($approve_data_exist)
                {
                    $notified_users = [];
                    if(!$users->isEmpty())
                    {
                        foreach ($users as $user) {
                            array_push($notified_users,$user->id);
                            $notification_data = [];
                            $notification_data['url'] = url('/bill-tracking-approval');
                            $notification_data['title'] = "New ".strtolower($bill_name)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";
                            $user->notify(new BillSubmissionNotification($notification_data));
                        }
                    }
                    $approval['notified_id'] = implode(",",$notified_users);
                    MrCommonApproval::insertOrIgnore($approval);
                    BillReceiveHistory::create([
                        'bill_recieve_id' =>  $billReceive->id,
                        'status' => 2,
                        'receive_status' => $receive_status,
                        'comment' => $comment,
                        'date' => date('Y-m-d'),
                        'created_by' => auth()->user()->id,
                        'created_at' => date('Y-m-d H:i:s'),
                        'notified_id' => $approval['notified_id']
                    ]);
                }

                Cache::forget('typewise_approval_count');
            }

            if(in_array($billReceive->status,[1,3,10]))
            {
                $data['status'] = 'success';
                $data['message'] = $comment;
                $data["value"] = $billReceive;
            }else{
                $data['message'] = 'Failed to send!';
            }

            DB::commit();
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

        $vehicle_model_type = '';
        if($input->bill_receive_type == 1)
        {
            $validation = [];
            $validation[ "bill_receive_type"] = 'required';
            $validation["amount"] = 'required';
            $validation["bill_of_date"] = 'required';
            $validation["invoice_no" ]  = 'required';
            if($input->transport_bill_type)
            {
                $ledger_type = TrBillType::where('id',$input->transport_bill_type)->value('ledger_type');
                if($ledger_type == 1)
                {
                    if(empty($input->supplier_id))
                    {
                        $data["message"][] = 'This vehicle is required';
                        return $data;
                    }
                    $vehicle_model_type = 'App\Models\Transport\TrVehicle';
                }else{
                    if(empty($input->supplier_id) && empty($input->supplier_name))
                    {
                        $data["message"][] = 'This supplier is required';
                    }
                }
            }
        }else if($input->bill_receive_type == 13)
        {
            $validation = [
                "bill_receive_type" => 'required',
                "amount" => 'required',
                "bill_of_date" => 'required',
                "invoice_no"   => 'required',
                "insurance_company_id"   => 'required',
            ];
        }else{
            if($input->local_supplier_id){
                $validation = [
                    "bill_receive_type" => 'required',
                    "amount" => 'required',
                    "bill_of_date" => 'required',
                    "invoice_no"   => 'required',
                    "local_supplier_id"   => 'required',
                ];
            }else if($input->supplier_name)
            {
                $validation = [
                    "bill_receive_type" => 'required',
                    "amount" => 'required',
                    "bill_of_date" => 'required',
                    "invoice_no"   => 'required',
                    "supplier_name"   => 'required',
                ];
            }else{
                $validation = [
                    "bill_receive_type" => 'required',
                    "amount" => 'required',
                    "bill_of_date" => 'required',
                    "invoice_no"   => 'required',
                    "supplier_id"   => 'required',
                ];
            }
        }
        $validator = Validator::make(collect($input)->all(), $validation);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return response()->json($data);
        }
        if($input->bill_receive_type == 1)
        {
            if($input->supplier_id)
            {
                if(BillReceive::where([['id','<>',$id],['bill_receive_type',$input->bill_receive_type],
                ['invoice_no',$input->invoice_no],['transport_bill_type',$input->transport_bill_type],['supplier_id',$input->supplier_id]])->exists())
                {
                    $data["message"][] = 'This invoice no already submiited!';
                    return response()->json($data);
                }
            }else{
                if(BillReceive::where([['id','<>',$id],['bill_receive_type',$input->bill_receive_type],
                ['invoice_no',$input->invoice_no],['transport_bill_type',$input->transport_bill_type]])->exists())
                {
                    $data["message"][] = 'This invoice no already submiited!';
                    return response()->json($data);
                }
            }
        }else{
            if($input->local_supplier_id){
                if(BillReceive::where([['id','<>',$id],['bill_receive_type',$input->bill_receive_type],
                ['invoice_no',$input->invoice_no],['local_supplier_id',$input->local_supplier_id]])->exists())
                {
                    $data["message"][] = 'This invoice no already submiited!';
                    return response()->json($data);
                }
            }else if($input->supplier_id)
            {
                if(BillReceive::where([['id','<>',$id],['bill_receive_type',$input->bill_receive_type],
                ['invoice_no',$input->invoice_no],['supplier_id',$input->supplier_id]])->exists())
                {
                    $data["message"][] = 'This invoice no already submiited!';
                    return response()->json($data);
                }
            }else{
                if(BillReceive::where([['id','<>',$id],['bill_receive_type',$input->bill_receive_type],['invoice_no',$input->invoice_no]])->exists())
                {
                    $data["message"][] = 'This invoice no already submiited!';
                    return response()->json($data);
                }
            }
        }
        // if(BillReceive::where([['id','<>',$id],['bill_receive_type',$input->bill_receive_type],['invoice_no',$input->invoice_no]])->exists())
        // {
        //     $data["message"][] = 'This invoice no already submiited!';
        //     return response()->json($data);
        // }
        $billType = BillType::find($input->bill_receive_type);

        if($billType->section_type != 3)
        {
            if(count($input->commercial_invoice) == 0 && !in_array($input->bill_receive_type,[1,13,14]))
            {
                $data["message"][] = $billType->section_type == 2 ? 'Commercial Invoice Is Required' : 'Commercial BL No Is Required';
                return response()->json($data);
            }
        }
        DB::beginTransaction();
        try {
            $departmentId = $input->department_id ? $input->department_id : auth()->user()->employee->as_department_id;
            $cost_center = CostCentre::where(['hr_unit_id'=>$input->unit_id,'hr_department_id'=>$departmentId])->first();
            $supplierType = '';
            if($vehicle_model_type)
            {
                $supplierType = $vehicle_model_type;
            }else if($input->local_supplier_id){ 
                $supplierType = "";
            }else{
                $supplierType = empty($input->supplier_name) ? self::SUPPLIER_TYPE[$billType->supplier_type] : '';
            }
            $billReceive = BillReceive::findOrFail($id);
            $collection = collect($input)->only(['bill_receive_type','amount','rate','buyer_id','dollar_amount','import_supplier','currency','unit_id','remarks','invoice_no','bill_of_date','iou_id','iou_adjust', 'freight_mode'])
            ->merge([
                'department_id' => $departmentId,
                'cost_center' => isset($input->cost_center_id) ? $input->cost_center_id : ($cost_center ? $cost_center->id : null),
                'sub_cost_center_id' => isset($input->sub_cost_center_id) ? $input->sub_cost_center_id : NULL,
                //'cost_center' => $cost_center ? $cost_center->id : null,
                'updated_by'=>auth()->user()->id,
                'supplier_name' => $input->supplier_name ? $input->supplier_name : '',
                'supplier_id' => $input->supplier_id > 0 ? $input->supplier_id : NULL,
                'local_supplier_id' => $input->local_supplier_id > 0 ? $input->local_supplier_id : NULL,
                'supplier_type' => $supplierType,
                'season' => $input->season ?? null,
                'transport_bill_type' => $input->bill_receive_type == 1 ? $input->transport_bill_type : '',
                'tt_rtgs' => $input->tt_rtgs,
                'is_draft' => $input->is_draft ? $input->is_draft : 2,
                'author_id' => $input->is_draft == 2 ? auth()->user()->id : ($billReceive->author_id ? ($billReceive->author_id == $billReceive->created_by ? null : $billReceive->author_id) : null),
                'iou_adjustment' => $input->iou_adjust == 2 ? 1 : 0,
                'status' => 0
            ]);

            if($input->bill_receive_type == 13)//Insurance Charge Import
            {
                $collection = $collection->merge([
                    'subject_id'   => $input->insurance_company_id,
                    'supplier_id'   => $input->insurance_company_id,
                ]);
                BTBChildInsurance::where('bill_rcv_id',$id)->update(['bill_rcv_id'=>'']);
                BTBChildInsurance::whereIn('id',$input->insurance_list)->update(['bill_rcv_id'=>$id]);
            }
            $billReceive->update($collection->all());

            BillReceiveHistory::create([
                'bill_recieve_id' => $id,
                'status' => 1,
                'receive_status' => 0,
                'comment' => 'Bill Updated',
                'date' => date('Y-m-d'),
                'created_by' => auth()->user()->id
            ]);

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
                foreach ($input->commercial_invoice as $key => $value) {
                    if(DB::table('mbm_bt.bt_commercial_invoice as ci')
                    ->join('mbm_bt.bill_receive as b','ci.bill_recieve_id','b.id')
                    ->where([
                        'b.bill_receive_type' => $input->bill_receive_type,
                        'ci.source_type'=> $value->source_type,
                        'ci.source_id'=> $value->source_id,
                    ])->where('ci.bill_recieve_id','<>',$id)->exists())
                    {
                        DB::rollBack();
                        $data["message"][] = "This {$value->invoice_no} has already been submitted";
                        return response()->json($data);
                    }else{
                        $invoiceData = BtCommercialInvoice::where([
                            'source_type'=> $value->source_type,
                            'source_id'=> $value->source_id,
                            'bill_recieve_id' => $id
                        ])->first();
                        if($invoiceData)
                        {
                            $invoiceData->update(collect($value)->only(['source_id','source_type','invoice_no','invoice_date','bill_no','unit_id','amount','rate','dollar_amount'])->merge([
                                'updated_by'=>auth()->user()->id,
                                'updated_at'=>date('Y-m-d H:i:d')
                            ])->all());
                        }else{
                            BtCommercialInvoice::create(collect($value)->only(['source_id','source_type','invoice_no','invoice_date','bill_no','unit_id','amount','rate','dollar_amount'])->merge([
                                'bill_recieve_id'=>$id,
                                'created_by'=>auth()->user()->id,
                                'created_at'=>date('Y-m-d H:i:d')
                            ])->all());
                        }

                    }
                }
            }

            if (count($input->invoice_information) != 0) {
                DB::table('mbm_bt.bt_invoice')->where('bill_recieve_id', $id)->delete();
                $invoices = collect($input->invoice_information)->map(function($q) use ($id){
                    if($q->description && $q->amount)
                    {
                        return ['bill_recieve_id'=>$id,'invoice'=>$q->invoice,'invoice_date'=>$q->invoice_date,
                        'description'=>$q->description,'amount'=>$q->amount,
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
                $bill_files = DB::table('mbm_bt.bill_receive_file')->where('bill_receive_id',$billReceive->id)->get();
                foreach ($request->files as $files) {
                    $bill_receive_file = [];
                    foreach ($files as $file) {
                        $filename = time() . "_" . preg_replace('/[^a-zA-Z0-9.]/','-',$file->getClientOriginalName());
                        $directory = 'assets/files/BillTracking/BillReceive/' . date('ymdHis') . '/';
                        if (!is_dir($directory)) {
                            mkdir($directory, 0755, true);
                        }
                        $file->move(public_path($directory), $filename);
                        $dir = $directory . $filename;
                        $bill_receive_file[] = [
                            'bill_receive_id' => $billReceive->id,
                            'file_path' => $dir,
                            'file_name' => preg_replace('/[^a-zA-Z0-9.]/','-',$file->getClientOriginalName()),
                            'extension' => $file->getClientOriginalExtension()
                        ];
                    }
                    DB::table('mbm_bt.bill_receive_file')->insert($bill_receive_file);
                }
                if(DB::table('mbm_bt.bill_receive_file')->where('bill_receive_id',$billReceive->id)->count() > 0)
                {
                    BillReceive::findOrFail($id)->update(['file_path'=>1]);
                }
                foreach ($bill_files as $key => $value) {
                    if(!empty($value->file_path) && file_exists(public_path($value->file_path))){
                        unlink(public_path($value->file_path));
                        DB::table('mbm_bt.bill_receive_file')->where('id',$value->id)->delete();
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
        //dd($request->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $input = json_decode($request->fields);
            //dd($input);
            $bill_no_exist_check = DB::table('mbmcomm.cf_import_bill_master')
            ->where('file_id',$input->file_id)
            ->where('bill_type',$input->bill_type)
            ->when(!empty($input->subject_id), function ($q) use ($input) {
                $q->where('id', '<>', $input->subject_id);
            });
            if($input->bill_type == 1)
            {
                $bill_no_exist_check->where('import_master_id',$input->import_master_id);
            }else{
                $bill_no_exist_check->where('import_foc_id',$input->import_master_id);
            }
            if($input->type == 'External')
            {
                $bill_no_exist_check->where('cnf_agent_id',$input->cnf_agent_id);
            }
            if ($bill_no_exist_check->exists()) {
                $data['message'] = "This Bill already submitted!";
                return response()->json($data);
            }

            $collection = collect($input)->only(['bill_no', 'file_id','cnf_agent_id','type','bill_type','epz_id']);

            $collection = empty($input->subject_id) ? $collection->merge([
                'created_by' => auth()->user()->id,
                'import_master_id' => $input->bill_type == 1 ? $input->import_master_id : 0,
                'import_foc_id' => $input->bill_type == 2 ? $input->import_master_id : 0
            ]) : $collection->merge([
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
                    'sub_total' => $input->external->sub_total,
                    'discount_amount' => $input->external->discount_amount,
                    'grand_total' => $input->external->grand_total,
                ]);
                $grand_total = $input->external->grand_total;
            }


            if (isset($input->subject_id) && !empty($input->subject_id)) {
                $bill_master = CFImportBillMaster::with('bill_child')->findOrFail($input->subject_id);
                $bill_master->update($collection->all());
            } else {
                $bill_master = CFImportBillMaster::create($collection->all());
                $bill_master = CFImportBillMaster::with('bill_child')->find($bill_master->id);
            }

            if ($bill_master) {
                if (empty($input->id)) {
                    if($input->bill_type == 1)
                    {
                        DB::table('mbmcomm.import_master')->where('id', $input->import_master_id)->update(['cf_bill_status' => '1']);
                    }else{
                        DB::table('mbmcomm.import_foc')->where('id', $input->import_master_id)->update(['cf_bill_status' => '1']);
                    }
                }

                $file = CmFile::find($input->file_id);
                $departmentId = auth()->user()->employee->as_department_id;
                $cost_center = CostCentre::where(['hr_unit_id'=>$file->hr_unit,'hr_department_id'=>$departmentId])->first();
                $billData = [
                    'bill_receive_type' => $input->bill_receive_type,
                    'invoice_no' => $bill_master->bill_no,
                    'department_id' => $departmentId,
                    'amount' => $grand_total,
                    'currency' => 2,//2=BDT
                    'unit_id' => $file->hr_unit,
                    'cost_center' => $cost_center ? $cost_center->id : null,
                    'file_path' => $request->hasFile("files") ? 1 : null,
                    'bill_of_date' => $input->bill_of_date ?? date('Y-m-d'),
                    'created_by' => auth()->user()->id,
                    'author_id' => auth()->user()->id,
                    'subject_id' => $bill_master->id,
                    'subject_type' => 'App\Models\Commercial\CFImportBillMaster',
                    'exchange_rate' => $input->exchange_rate,
                    'remarks' => $input->remarks,
                    'supplier_id' => $input->type == 'Internal' ? null : $input->cnf_agent_id,
                    'supplier_type'=> $input->type == 'Internal' ? null : ($input->cnf_agent_id ? 'App\Models\Commercial\Setup\CnfAgent' : ''),
                    'status' => 0
                ];

                if(empty($input->id))
                {
                    $billData['code'] = 'BL'.date('ymdHis');
                }
                $billReceive = BillReceive::updateOrCreate(['id' => $input->id],$billData);

                BillReceiveHistory::create([
                    'bill_recieve_id' => $billReceive->id,
                    'status' => !empty($input->subject_id) ? 1 : 0,
                    'receive_status' => 0,
                    'comment' => !empty($input->subject_id) ? 'Bill Updated':'Bill Created',
                    'date' => date('Y-m-d'),
                    'created_by' => auth()->user()->id
                ]);

                $types = [];
                //dd($input->internal->category_groups);
                if($input->type == 'Internal')
                {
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

                if ($request->hasFile("files")) {
                    $bill_files = DB::table('mbm_bt.bill_receive_file')->where('bill_receive_id',$billReceive->id)->get();
                    foreach ($request->files as $files) {
                        $bill_receive_file = [];
                        foreach ($files as $file) {
                            $filename = time() . "-" . preg_replace('/[^a-zA-Z0-9.]/','-',$file->getClientOriginalName());
                            $directory = 'assets/files/BillTracking/BillReceive/' . date('ymdHis') . '/';
                            if (!is_dir($directory)) {
                                mkdir($directory, 0755, true);
                            }
                            $file->move(public_path($directory), $filename);
                            $dir = $directory . $filename;
                            $bill_receive_file[] = [
                                'bill_receive_id' => $billReceive->id,
                                'file_path' => $dir,
                                'file_name' => preg_replace('/[^a-zA-Z0-9.]/','-',$file->getClientOriginalName()),
                                'extension' => $file->getClientOriginalExtension()
                            ];
                        }
                        DB::table('mbm_bt.bill_receive_file')->insert($bill_receive_file);
                        if(DB::table('mbm_bt.bill_receive_file')->where('bill_receive_id',$billReceive->id)->count() > 0)
                        {
                            BillReceive::findOrFail($billReceive->id)->update(['file_path'=>1]);
                        }
                    }
                    foreach ($bill_files as $key => $value) {
                        if(!empty($value->file_path) && file_exists(public_path($value->file_path))){
                            unlink(public_path($value->file_path));
                            DB::table('mbm_bt.bill_receive_file')->where('id',$value->id)->delete();
                        }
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
                $cost_center = CostCentre::where(['hr_unit_id'=>$exportMaster->file->hr_unit,'hr_department_id'=>$departmentId])->first();
                $billData = [
                    'bill_receive_type' => $input->bill_receive_type,
                    'invoice_no' => $bill_master->export_master->invoice_no,
                    'department_id' => $departmentId,
                    'amount' => $bill_master->grand_total,
                    'currency' => 2,//2=BDT
                    'unit_id' => $exportMaster->file->hr_unit,
                    'cost_center' => $cost_center ? $cost_center->id : null,
                    'bill_of_date' => $input->bill_of_date,
                    'created_by' => auth()->user()->id,
                    'author_id' => auth()->user()->id,
                    'subject_id' => $bill_master->id,
                    'subject_type' => 'App\Models\Commercial\CFExportBillMaster',
                    'status' => 0
                ];
                if(empty($input->id))
                {
                    $billData['code'] = 'BL'.date('ymdHis');
                }

                $billReceive = BillReceive::updateOrCreate(['id' => $input->id],$billData);

                BillReceiveHistory::create([
                    'bill_recieve_id' => $billReceive->id,
                    'status' => !empty($input->subject_id) ? 1 : 0,
                    'receive_status' => 0,
                    'comment' => !empty($input->subject_id) ? 'Bill Updated':'Bill Created',
                    'date' => date('Y-m-d'),
                    'created_by' => auth()->user()->id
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
                            $filename = time() . "-" . preg_replace('/[^a-zA-Z0-9.]/','-',$file->getClientOriginalName());
                            $directory = 'assets/files/BillTracking/BillReceive/' . date('ymdHis') . '/';
                            if (!is_dir($directory)) {
                                mkdir($directory, 0755, true);
                            }
                            $file->move(public_path($directory), $filename);
                            $dir = $directory . $filename;
                            $bill_receive_file[] = [
                                'bill_receive_id' => $billReceive->id,
                                'file_path' => $dir,
                                'file_name' => preg_replace('/[^a-zA-Z0-9.]/','-',$file->getClientOriginalName()),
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

    public function commercial_invoice_list(Request $request)
    {
        $type        = $request->type;
        $search_text = $request->search_text;
        $data = [];
        if($type && $search_text)
        {
            if($type == 1)
            {
                $import_data = DB::table('mbmcomm.import_master as im')
                ->join('mbmcomm.btb_master as btb','im.btb_master_id','btb.id')
                ->join('cm_file as f','btb.file_id','f.id')
                ->leftJoin('mbmcomm.setup_inco_term as i','im.inco_term_id','i.id')
                ->leftJoin('mr_supplier as s','btb.mr_supplier_id','s.sup_id')
                ->leftJoin(DB::raw('
                        (SELECT ic.import_id, pi.mr_buyer_b_id
                        FROM mbmcomm.import_child ic
                        JOIN cm_pi_master pi ON ic.cm_pi_master_id = pi.id
                        GROUP BY ic.import_id
                        ) as buyer_data
                    '), 'im.id', '=', 'buyer_data.import_id')
                ->select('im.id as source_id','im.transp_doc_date as invoice_date','f.hr_unit as unit_id','i.name as incoterm','s.sup_name','s.sup_id','im.ship_company_id')
                ->selectRaw("'App\\\\Models\\\\Commercial\\\\ImportMaster' as source_type,null as bill_no,
                CONCAT(CONCAT('MBL',': ',COALESCE(im.transp_doc_no1,'')),' | ',CONCAT('HBL',': ',COALESCE(im.transp_doc_no2,''))) as
                invoice_no,null as amount,null as rate,null as dollar_amount,
                 buyer_data.mr_buyer_b_id as buyer_id")
                ->where(function($q) use ($search_text){
                    $q->where("im.transp_doc_no1","LIKE","%{$search_text}%")->orWhere('im.transp_doc_no2',"LIKE","%{$search_text}%");
                })
                ->get()
                ->toArray();

                $foc_data = DB::table('mbmcomm.import_foc as foc')
                ->join('cm_file as f','foc.file_id','f.id')
                ->leftJoin('mr_supplier as s','foc.supplier_sup_id','s.sup_id')
                ->leftJoin('cm_sales_contract as sc','foc.sales_contract_id','sc.id')
                ->select('foc.id as source_id','foc.bl_date as invoice_date','f.hr_unit as unit_id')
                ->selectRaw("'App\\\\Models\\\\Commercial\\\\ImportFoc' as source_type,null as incoterm,null as bill_no,
                CONCAT(CONCAT('MBL',': ',COALESCE(foc.bl_no,'')),' | ',CONCAT('HBL',': ',COALESCE(foc.hbl_no,''))) as invoice_no,s.sup_id,
                s.sup_name,sc.mr_buyer_b_id as buyer_id,null as amount,null as rate,null as dollar_amount,foc.ship_co_id as ship_company_id")
                ->where(function($q) use ($search_text){
                    $q->where("foc.bl_no","LIKE","%{$search_text}%")->orWhere('foc.hbl_no',"LIKE","%{$search_text}%");
                })
                ->get()->toArray();

                $data = array_merge($import_data,$foc_data);
                // dd($data);
            }elseif ($type == 2) {
                $data = DB::table('mbmcomm.export_master as e')
                ->join('cm_file as f','e.file_id','f.id')
                ->select('e.id as source_id','e.invoice_no','e.invoice_date','f.hr_unit as unit_id','e.bl_no','e.bl_date','e.buyer_id')
                ->selectRaw("null as amount,null as rate,null as dollar_amount")
                ->addSelect(DB::raw("'App\\\\Models\\\\Commercial\\\\ExportMaster' as source_type"))
                ->where("invoice_no","LIKE","%{$search_text}%")
                ->get()->toArray();
            }
        }

        return response()->json($data);
    }

    public function bill_history(int $id, $get_approval_name = null)
    {
        $bill_history = MrCommonApproval::with(['creator','approver'])->where('subject_id',$id)->where(function($q) use($get_approval_name){
            if($get_approval_name){
                $approval_name = [$get_approval_name];
            } else {
                $approval_name = ['bill_approval','cf_bill','tt_rtgs_bill','tt_bill','sub_contract_bill_approval','courier_document_approval'];
            }

            return $q->whereIn('approval_name', $approval_name);
        })
        ->orderBy('id','asc')->get();
        $history = [];
        if(!$bill_history->isEmpty())
        {
            $icons = [0 => "las la-clock",1=> "las la-check-circle",2=> "las la-times-circle"];
            $bg = [0 => "bg-warning",1=> "bg-success",2=> "bg-danger"];
            $status = [0 => "Pending",1=> "Approved",2=> "Rejected"];
            $satge = [
                'Bill Approval Approver' => 'Sent To HOD Approve',
                'Cost and Freight Bill Approver' => 'Sent To HOD Approve',
                'TT RTGS Level One' => 'Sent To HOD Approve',
                'TT RTGS Level Two' => 'Sent To Re Approver',
                'TT RTGS Level Three' => 'Sent To Management Approver',
                'TT RTGS Level Four' => 'Sent To Final Approver',
                'TT RTGS Audit' => 'Sent To Audit',
                'TT RTGS Audit Head' => 'Sent To Audit Head',
                'TT RTGS Finance Reviewer' => 'Sent To Finance Reviewer',
                'TT RTGS Finance' => 'Sent To Finance HOD Approve',
                'TT RTGS Settlement' => 'Sent To Finance Settlement',
                'TT Bill Submiitter' => 'Sent to HOD Approve',
                'TT HOD' => 'Sent to Audit',
                'TT Audit' => 'Sent to Audit Head',
                'TT Audit Head' => 'Sent to Management Approval',
                'TT Management Approval' => 'Sent to Settlement',
                'TT Settlement' => 'Settlement',
                'Cost and Freight Bill Reviewer' => 'Sent To Reviewer',
                'Bill Approval Audit' => 'Sent To Audit',
                'Bill Approval Top Management' => 'Sent To Management Approval',
                'Cost and Freight Bill Audit' => 'Sent To Audit',
                'Bill Approval Audit Head' => 'Sent To Audit Head',
                'Cost and Freight Bill Audit Head' => 'Sent To Audit Head',
                'Bill Approval Finance Reviewer' => 'Sent To Finance Reviewer',
                'Cost and Freight Bill Finance Reviewer' => 'Sent To Finance Reviewer',
                'Bill Approval Finance' => 'Sent To Finance HOD Approve',
                'Cost and Freight Bill Finance' => 'Sent To Finance HOD Approve',
                'Bill Approval Settlement' => 'Sent To Finance Settlement',
                'Cost and Freight Bill Settlement' => 'Sent To Finance Settlement',
                'Sub Contract Bill Bill Settle' => 'Bill Sent to Settlement',
                'Sub Contract Bill Finance Head' => 'Bill Sent to Finance Head',
                'Sub Contract Bill DMD' => 'Bill Sent to DMD',
                'Sub Contract Bill CEO' => 'Bill Sent to CEO',
                'Courier Document HOD' => 'HOD Approval',
                'Courier Document Audit' => 'Document on Audit',
                'Courier Document Finance Approve' => 'Document Finance Approve',
                'Courier Document Finance Settlement' => 'Document Finance Settlement',
                'Courier Document Finance Bill Submission' => 'Courier Document Bill Submission',
                'TT Next 2 HOD' => 'TT Next 2 HOD',
                'Bill Approval Top Management' => 'Sent to Management for Approval'
            ];

            foreach ($bill_history as $value) {
                $notifer = User::whereIn('id',explode(',',$value->notified_id))->pluck('name')->toArray();
                $history[] = [
                    'stage' => $satge[$value->permission],
                    'comment' => $value->comment,
                    'status' => $status[$value->status],
                    'icon'    => $icons[$value->status],
                    'bg'      => $bg[$value->status],
                    'creator' => $value->creator->name,
                    'notified_user' => count($notifer) > 0 ? implode(', ',$notifer) : '',
                    'approver' => optional($value->approver)->name,
                    'send_date'    => date('d-M-Y h:i:s A',strtotime($value->created_at)),
                    'approve_date'  => date('d-M-Y h:i:s A',strtotime($value->updated_at))
                ];
            }
        }
        // dd($history);
        return response()->json($history);
    }

    public function pi_season_list(Request $request)
    {
        $import_ids = collect($request->invoices)->where('source_type','App\Models\Commercial\ImportMaster')->pluck('source_id')->unique()->all();
        $foc_ids = collect($request->invoices)->where('source_type','App\Models\Commercial\ImportFoc')->pluck('source_id')->unique()->all();

        $seasons1 = DB::table('mbmcomm.import_child as ic')
        ->join('mbmcomm.import_child_pi as icp','ic.id','icp.import_child_id')
        ->join('mr_order_entry as o','icp.order_id','o.order_id')
        ->join('mr_season as s','o.mr_season_se_id','s.se_id')
        ->whereIn('ic.import_id',$import_ids)
        ->distinct()
        ->pluck('s.se_name')
        ->toArray();

        $seasons2 = DB::table('mbmcomm.import_foc as foc')
        ->leftJoin('mr_foc as mf','foc.mr_foc_id','mf.id')
        ->leftJoin('mr_booking_masters as b','mf.mr_booking_master_id','b.id')
        ->leftJoin('mr_booking as mb','b.mr_booking_id','mb.mr_booking_id')
        ->leftJoin('mr_order_entry as o','mb.order_id','o.order_id')
        ->leftJoin('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->leftJoin('mr_season as se','s.mr_season_se_id','se.se_id')
        ->whereIn('foc.id',$foc_ids)
        ->distinct()
        ->pluck('se.se_name')
        ->toArray();

        $seasons = array_unique(array_filter(array_merge($seasons1, $seasons2), fn($value) => !is_null($value)));
        $season_name = count($seasons) > 0 ? implode(', ',$seasons) : '';
        return response()->json($season_name);
    }
}

