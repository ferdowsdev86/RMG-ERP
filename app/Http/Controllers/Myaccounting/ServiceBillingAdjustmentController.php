<?php
namespace App\Http\Controllers\Myaccounting;

use App\User;
use App\Models\Employee;
use Exception;
use App\Models\Hr\Unit;

use Illuminate\Http\Request;
use App\Models\PmsModels\IOU;
use App\Models\Merch\Supplier;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\Suppliers;
use App\Http\Controllers\Controller;
use App\Models\Transport\TrSupplier;
use App\Models\Merch\MrSampleCourier;
use App\Models\Merch\MrCommonApproval;
use App\Models\PmsModels\HrDepartment;
use App\Services\Common\CommonService;
use App\Http\Controllers\BaseController;
use App\Models\BillTracking\AccountHead;
use App\Models\BillTracking\BillReceive;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\Commercial\Setup\CnfAgent;
use App\Models\Merch\SubContractSupplier;
use App\Models\BillTracking\accountJournal;
use App\Models\BillTracking\Setup\BillType;

use App\Exceptions\UserDisplayableException;
use App\Models\Commercial\BTBChildInsurance;
use App\Models\Commercial\CFExportBillMaster;
use App\Models\Commercial\CFImportBillMaster;
use App\Models\Commercial\ImportBillCategory;
use File, Cache, Validator, Excel, ZipArchive;

use App\Models\BillTracking\BillReceiveHistory;
use App\Models\BillTracking\Setup\TransportName;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Services\Finance\SupplierPaymentService;
use App\Models\Commercial\ImportBillCategoryType;
use App\Services\BillTracking\BillTrackingService;
use App\Models\Commercial\Setup\InsuranceCompanyName;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Notifications\BillReceive\BillSubmissionNotification;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\Accounts\BankAccount;

class ServiceBillingAdjustmentController extends BaseController{

    protected $billTrackingService;
    protected $supplier_payment;
    protected $financeService;
    public function __construct(BillTrackingService $billTrackingService, SupplierPaymentService $supplier_payment, FinanceService $financeService)
    {
        $this->supplier_payment = $supplier_payment;
        $this->billTrackingService = $billTrackingService;
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 5000);
    }

    // protected const SUPPLIER_TYPE = [
    //     1 => 'App\Models\Merch\Supplier',
    //     2 => 'App\Models\Transport\TrSupplier',
    //     3 => 'App\Models\Commercial\Setup\ShippingCompany',
    //     4 => 'App\Models\Commercial\Setup\ExportForwarder',
    //     5 => 'App\Models\Commercial\Setup\InsuranceCompanyName',
    //     6 => 'App\Models\PmsModels\Suppliers',
    //     7 => 'App\Models\Commercial\Setup\CnfAgent',
    //     10 => 'App\Models\Merch\SubContractSupplier'

    // ];

    protected const SUPPLIER_TYPE = [
        0 => 'App\User',
        1 => 'App\Models\Merch\Supplier',
        2 => 'App\Models\PmsModels\Suppliers',
        3 => 'App\Models\Transport\TrSupplier',
        4 => 'App\Models\Commercial\Setup\ShippingCompany',
        5 => 'App\Models\Commercial\Setup\ExportForwarder',
        6 => 'App\Models\Commercial\Setup\InsuranceCompanyName',
        7 => 'App\Models\Transport\TrVehicle',
        8 => 'App\Models\Commercial\Setup\CnfAgent',
        9 => 'App\Models\Commercial\MrBuyer',
        10 => 'App\Models\Merch\SubContractSupplier',
        11 => 'App\Models\PmsModels\FCLCustomer',
        12 => 'App\Models\PmsModels\Utilities',
        13 => 'App\Models\PmsModels\OfficeFactoryRentSupplier',
        15 => 'App\Models\PmsModels\LicenseRenewalSupplier',
    ];
    
    public function index()
    {
        $qry = BillReceive::where(function($q){
            $q->whereNull('cost_center')
            ->orWhere('cost_center', 0);
        })->get();
        if(count($qry) > 0){
            foreach($qry as $ftc){
                if($ftc->unit_id && $ftc->department_id){
                    $cost_center = $this->financeService->cost_center_by_unit_dept($ftc->unit_id, $ftc->department_id);
                    if($cost_center){
                        BillReceive::where('id', $ftc->id)->update([
                            'cost_center' => $cost_center->id,
                            'updated_at' => $ftc->updated_at
                        ]);
                    }    
                }
            }
        }
        
        $data['billType'] = BillType::select('id', 'bill_type', 'supplier_type','coa_id','section_type')->get();
        $getAllGroupAndLedgers = getAllGroupAndLedgers();
        $data['chart_of_accounts'] = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);
        $data['units'] = Unit::get();
        $data['departments'] = HrDepartment::get();
        $data['users'] = User::selectRaw("id,CONCAT(name,' | ',associate_id) as name")->get();
        $data['finance_reviewer'] = auth()->user()->canany(['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer']) ?? false;
        $data['finance_admin'] = auth()->user()->canany(['Cost and Freight Bill Finance','Bill Approval Finance']) ?? false;
        $data['finance_user'] = auth()->user()->canany(['Cost and Freight Bill Settlement','Bill Approval Settlement','Courier Document Finance Settlement']) ?? false;
        $data['banks'] = DB::table('pms.bank_accounts as b')
                ->leftJoin('hr_unit as u','b.unit_id','u.hr_unit_id')
                ->selectRaw("b.*,CONCAT(CONCAT(CONCAT(b.bank_name,' (',b.number),') [', u.hr_unit_short_name),']') as bank")
                ->get();
        $data['cash_ledgers'] = get_cash_ledgers();

        $suppliers = Supplier::select(
            "sup_id as id",
            "sup_name as name",
            "payable_account_id",
            DB::raw("'1' as st"),
            DB::raw("CONCAT_WS('_',sup_id,1) as sup_group")
        )->addSelect(
            DB::raw("'App\\\\Models\\\\Merch\\\\Supplier' as subject_type")
        )
        ->where('status',1)
        ->orderBy('sup_name', 'asc')
        ->get();
        // $pms_supplier = Suppliers::select('id', 'name','payable_account_id',DB::raw("'2' as st"),DB::raw("CONCAT_WS('_',id,2) as sup_group"), DB::raw("'App\\\\Models\\\\PmsModels\\\\Suppliers' as subject_type"))->get()->toArray();
        // $transport_suppliers = TrSupplier::where('status',1)->selectRaw("id,name,payable_account_id,'App\\\\Models\\\\Transport\\\\TrSupplier' as subject_type,'3' as st,CONCAT_WS('_',id,3) as sup_group")->get()->toArray();
        // $shipping_supplier = ShippingCompany::select('id', 'ship_company_name as name','payable_account_id',DB::raw("'4' as st"),DB::raw("CONCAT_WS('_',id,4) as sup_group"))->addSelect(DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\ShippingCompany' as subject_type"))->get()->toArray();
        // $export_forwarder = ExportForwarder::select('id', 'name','payable_account_id',DB::raw("'5' as st"),DB::raw("CONCAT_WS('_',id,5) as sup_group"), DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\ExportForwarder' as subject_type"))->get()->toArray();
        // $insurance_companies = InsuranceCompanyName::select('id', 'company_name as name','payable_account_id',DB::raw("'6' as st"),DB::raw("CONCAT_WS('_',id,6) as sup_group"), DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\InsuranceCompanyName' as subject_type"))->get()->toArray();
        // $cnf_agents = CnfAgent::select('id','agent_name as name','payable_account_id',DB::raw("'8' as st"),DB::raw("CONCAT_WS('_',id,8) as sup_group"),DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\CnfAgent' as subject_type"))->get()->toArray();
        // $SubContractSuppliers = SubContractSupplier::select('id', 'sup_name as name','payable_account_id', DB::raw("'10' as st"),
        // DB::raw("CONCAT_WS('_',id,10) as sup_group"), DB::raw("'App\\\\Models\\\\Merch\\\\SubContractSupplier' as subject_type"))->get()->toArray();

        //have to add more
        // 7 => 'App\Models\Transport\TrVehicle', // no need to add as this is vehicle numbers available
        // 11 => 'App\Models\PmsModels\FCLCustomer',
        // 12 => 'App\Models\PmsModels\Utilities',
        // 13 => 'App\Models\PmsModels\OfficeFactoryRentSupplier',
        // 15 => 'App\Models\PmsModels\LicenseRenewalSupplier',

        // $suppliers = array_merge($merchant_supplier,$shipping_supplier,$export_forwarder,$transport_suppliers,$insurance_companies,$pms_supplier,$cnf_agents,$SubContractSuppliers);
        // $data['cost_centers'] = DB::table('pms.cost_centres')
        //         ->pluck("name","id")
        //         ->toArray();
        $data['cost_centers'] = unitWiseCostCenters(0,'yes');
        $data['sub_cost_centers'] = unitWiseCostCenters(0,'no');
        $data['suppliers'] = $suppliers;
        $data['local_supplier'] = $localSuppliers = DB::table('pms.local_suppliers as ls')
        ->select('ls.id', 'ls.name') // add more columns if needed
        ->whereNull('ls.deleted_at') // if soft delete exists
        ->where('ls.status', 1)
        ->orderBy('ls.name')
        ->get();
        $data['random_code'] = auth()->user()->id . '-'. date('ymdHis') . '-'. rand(1000, 9999) . '-'. uniqid();
        return view('accounting.backend.pages.service-bill-adjustment.index', compact('data'));

        //ex codes
        // $merchant_supplier = Supplier::select("sup_id as id","sup_name as name","payable_account_id",DB::raw("'1' as st"),DB::raw("CONCAT_WS('_',sup_id,1) as sup_group"))->addSelect(DB::raw("'App\\\\Models\\\\Merch\\\\Supplier' as subject_type"))->where('status',1)->get()->toArray();
        // $transport_suppliers = TrSupplier::where('status',1)->selectRaw("id,name,payable_account_id,'App\\\\Models\\\\Transport\\\\TrSupplier' as subject_type,'2' as st,CONCAT_WS('_',id,2) as sup_group")->get()->toArray();
        // $shipping_supplier = ShippingCompany::select('id', 'ship_company_name as name','payable_account_id',DB::raw("'3' as st"),DB::raw("CONCAT_WS('_',id,3) as sup_group"))->addSelect(DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\ShippingCompany' as subject_type"))->get()->toArray();
        // $export_forwarder = ExportForwarder::select('id', 'name','payable_account_id',DB::raw("'4' as st"),DB::raw("CONCAT_WS('_',id,4) as sup_group"), DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\ExportForwarder' as subject_type"))->get()->toArray();
        // $insurance_companies = InsuranceCompanyName::select('id', 'company_name as name','payable_account_id',DB::raw("'5' as st"),DB::raw("CONCAT_WS('_',id,5) as sup_group"), DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\InsuranceCompanyName' as subject_type"))->get()->toArray();
        // $pms_supplier = Suppliers::select('id', 'name','payable_account_id',DB::raw("'6' as st"),DB::raw("CONCAT_WS('_',id,6) as sup_group"), DB::raw("'App\\\\Models\\\\PmsModels\\\\Suppliers' as subject_type"))->get()->toArray();
        // $cnf_agents = CnfAgent::select('id','agent_name as name','payable_account_id',DB::raw("'7' as st"),DB::raw("CONCAT_WS('_',id,7) as sup_group"),DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\CnfAgent' as subject_type"))->get()->toArray();
        // $SubContractSuppliers = SubContractSupplier::select('id', 'sup_name as name','payable_account_id', DB::raw("'10' as st"),
        // DB::raw("CONCAT_WS('_',id,10) as sup_group"), DB::raw("'App\\\\Models\\\\Merch\\\\SubContractSupplier' as subject_type"))->get()->toArray();
        // $suppliers = array_merge($merchant_supplier,$shipping_supplier,$export_forwarder,$transport_suppliers,$insurance_companies,$pms_supplier,$cnf_agents,$SubContractSuppliers);
    }

    public function monitoring(){
        $data['billType'] = BillType::select('id', 'bill_type', 'supplier_type','coa_id','section_type')->get();
        $data['units'] = Unit::get();
        $unit = request()->has('unit') && !empty(request()->unit) ? request()->unit : '';
        $bill_type = request()->has('bill_type') && !empty(request()->bill_type) ? request()->bill_type : '';
        $invoice_no = request()->has('invoice') && !empty(request()->invoice) ? request()->invoice : '';
        $bill_date_from = request()->has('bill_date_from') && !empty(request()->bill_date_from) ? request()->bill_date_from : '';
        $bill_date_to = request()->has('bill_date_to') && !empty(request()->bill_date_to) ? request()->bill_date_to : '';
        $bill_entry_from = request()->has('bill_entry_from') && !empty(request()->bill_entry_from) ? request()->bill_entry_from : '';
        $bill_entry_to = request()->has('bill_entry_to') && !empty(request()->bill_entry_to) ? request()->bill_entry_to : '';
        $status = request()->has('status') && !empty(request()->status) ? [request()->status] : [9, 16];
        $qry = BillReceive::with([
            'bill',
            'bill.acc_head',
            'submitted_by',
            'author',
            'entries',
            'entries.items',
            'entries.items.chartOfAccount',
            'tr_bill_type',
            'transport_name',
            'department',
            'costcenter'
        ]);

        if($unit){
            $qry = $qry->where('unit_id', $unit);
        }

        if($bill_type){
            $qry = $qry->where('bill_receive_type', $bill_type);
        }

        if($invoice_no){
            $qry = $qry->where('invoice_no', 'like', '%'.$invoice_no.'%');
        }

        if($bill_date_from && $bill_date_to){
            $qry = $qry->whereBetween('bill_of_date', [$bill_date_from, $bill_date_to]);
        }

        if($bill_entry_from && $bill_entry_to){
            $qry = $qry->whereBetween('created_at', [$bill_entry_from.' 00:00:01', $bill_entry_to.' 23:59:59']);
        } else {
            $qry = $qry->whereDate('created_at', '>', '2024-11-30');
        }

        $qry = $qry->whereIn('status', $status)->latest()->paginate(100);
        $data['qry'] = $qry;
        return view('bill-tracking.bill-monitoring', $data);
    }

    public function dataTable(Request $request)
    {
        $query = MrCommonApproval::with(['subject','subject.vehicle_no','approver','creator', 'subject.local_supplier'])
        ->whereIn('approval_name',['cf_bill','bill_approval','sub_contract_bill_approval','tt_rtgs_bill'])
        ->whereIn('permission',['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer','Cost and Freight Bill Finance','Bill Approval Finance','Cost and Freight Bill Settlement','Bill Approval Settlement','Courier Document Finance Settlement','Courier Document Finance Approve','Sub Contract Bill Finance Head'])
        ->whereHasMorph('subject', '*')
        ->when(!auth()->user()->hasRole('Super Admin'),function($q){
            $q->where('status',0)->where('notified_id','LIKE',"%".auth()->user()->id."%");
        })
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->when(isset($request->invoice_no) && !empty($request->invoice_no),function($q) use ($request){
                    $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                        $u->where('invoice_no','LIKE',"%".$request->search."%");
                    });
                });
            });
        })
        ->when(isset($request->invoice_no) && !empty($request->invoice_no),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('invoice_no','LIKE',"%".$request->invoice_no."%");
            });
        })
        ->when(isset($request->amount) && !empty($request->amount),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('amount',$request->amount);
            });
        })
        ->when(isset($request->from_date) && !empty($request->from_date) && isset($request->to_date) && !empty($request->to_date),function($q) use ($request){
                // $q->whereBetween('created_at',[$request->from_date.' 00:00:01',$request->to_date.' 23:59:59']);
                $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                    // dd($request->from_date,$request->to_date);
                    $u->whereBetween('bill_of_date',[$request->from_date,$request->to_date]);
                });
        })
        ->when(isset($request->bill_type_id) && !empty($request->bill_type_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('bill_receive_type',$request->bill_type_id);
            });
        })
        ->when(isset($request->unit_id) && !empty($request->unit_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->whereIn('unit_id',$request->unit_id);
            });
        })
        ->when(isset($request->expense) && $request->expense == 'true',function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where(function($s){
                    $s->whereNull('supplier_id')->orWhere('supplier_id',0);
                });
            });
        })
        ->when(isset($request->supplier_id) && !empty($request->supplier_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $supplier_explode = explode('_',$request->supplier_id);
                $u->where([['supplier_id',$supplier_explode[0]],['supplier_type',self::SUPPLIER_TYPE[$supplier_explode[1]]]]);
            });
        })
        ->when(isset($request->local_supplier_id) && !empty($request->local_supplier_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('local_supplier_id',$request->local_supplier_id); 
            });            
        })
        ->when(isset($request->department_id) && !empty($request->department_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('department_id',$request->department_id);
            });
        })
        ->when(isset($request->user_id) && !empty($request->user_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('author_id',$request->user_id);
            });
        })
        ->when(isset($request->min_amount) && !empty($request->min_amount) && isset($request->max_amount) && !empty($request->max_amount),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->whereBetween('amount',[$request->min_amount,$request->max_amount]);
            });
        })
        ->orderBy('status','asc')
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('id');
        })
        ->when(true, function ($q) {
            $q->where(function ($innerQuery) {
                $innerQuery->whereHasMorph('subject', [BillReceive::class], function ($u) {
                    $u->whereIn('bill_receive_type', [1, 58])
                    ->where('entry_id', '>', 0);
                })
                ->orWhereHasMorph('subject', [BillReceive::class], function ($u) {
                    $u->whereIn('bill_receive_type', [1, 58])
                    ->where('supplier_type', 'NOT LIKE', '%TrSupplier%');
                })
                ->orWhereHasMorph('subject', [BillReceive::class], function ($u) {
                    $u->whereNotIn('bill_receive_type', [1, 58]);
                })
                ->orWhereHasMorph('subject', [BillReceive::class], function ($u) {
                    $u->whereIn('bill_receive_type', [1, 58])
                    ->whereNotIn('status', [9, 16]);
                });
            });
        });

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }
        // $query->map(function($q){//entry_id
        //     if(in_array([1,58], $q->bill_receive_type)){
        //         if($q->entry_id > 0){
        //             return $q;
        //         }
        //     }else{
        //         return $q;
        //     }
        // });
        $query = $query->paginate($per_page);

        return new QueryBuilderBaseDataTableCollection($query);
    }

    public function changeBillApprovalStatus(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $approvalStatus = $request->status;
            $user = auth()->user();

            if ($user->hasRole('Bill Tracking Finance Head')) {
                $billStatus = $approvalStatus == 1 ? 9 : 8;
            } elseif ($user->canany(['Cost and Freight Bill Finance Reviewer', 'Bill Approval Finance Reviewer'])) {
                $billStatus = $approvalStatus == 1 ? 14 : 15;
            }

            $comment = $request->comment;
            $approvalIds = $request->ids;

            $approvals = DB::table('mr_common_approval as mca')
                ->join('mbm_bt.bill_receive as br', 'mca.subject_id', 'br.id')
                ->join('mbm_bt.bill_type as bt', 'br.bill_receive_type', 'bt.id')
                ->select('mca.id as approval_id', 'br.id as bill_id', 'bt.approval_process_id', 'mca.permission')
                ->whereIn('mca.id', $approvalIds)
                ->where('mca.status', 0)
                ->groupBy('mca.subject_id')
                ->get();

            $approvalProcessIds = $approvals->pluck('approval_process_id')->unique()->values();
            $approvalProcessWiseBills = $approvals->groupBy('approval_process_id');
            $newApprovalProcess = [];

            foreach ($approvalProcessIds as $processId) {
                $getProcess = $processId == 12 ? BillReceive::getBillProcess() : BillReceive::getCFBillProcess();
                $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                $approvalProcessKeys = array_keys($approvalProcess->toArray());

                if ($user->hasRole('Bill Tracking Finance Head')) {
                    $nextPermission = end($approvalProcessKeys);
                } else {
                    $nextPermission = $approvalProcessKeys[array_search($processId == 12 ? 'Bill Approval Finance Reviewer' : 'Cost and Freight Bill Finance Reviewer', $approvalProcessKeys) + 1];
                }

                $nextProcess = $approvalProcess[$nextPermission];
                $notifiedUsers = User::permission($nextProcess['permission'])->pluck('id')->toArray();
                $bills = $approvalProcessWiseBills[$processId] ?? [];

                if (count($notifiedUsers) > 0 && $bills->count() > 0) {
                    foreach ($bills as $bill) {
                        $newApprovalProcess[] = [
                            'notified_id' => implode(",", $notifiedUsers),
                            'process_id' => $nextProcess['id'],
                            'approval_name' => 'bill_approval',
                            'description' => 'Bill',
                            'subject_type' => 'App\Models\BillTracking\BillReceive',
                            'subject_id' => $bill->bill_id,
                            'causer_type' => 'App\User',
                            'status' => 0,
                            'position' => $nextPermission,
                            'stage_status' => $nextProcess['serial'],
                            'permission' => $nextProcess['permission'],
                            'created_by' => $user->id,
                            'created_at' => now(),
                        ];
                    }
                }
            }

            if ($approvals->count() == count($newApprovalProcess)) {
                $causerId = $user->id;

                $allApprovalsUpdated = MrCommonApproval::whereIn('id', $approvalIds)
                    ->where('status', 0)
                    ->update([
                        'comment' => $comment,
                        'status' => $approvalStatus,
                        'causer_id' => $causerId,
                        'updated_by' => $causerId,
                        'updated_at' => now()
                    ]);

                $allBillStatusUpdated = BillReceive::whereIn('id', collect($newApprovalProcess)->pluck('subject_id'))
                    ->update([
                        'status' => $billStatus,
                        'finance_approved_by' => $billStatus == 9 ? $causerId : null,
                        'finance_approved_dt' => $billStatus == 9 ? now() : null,
                    ]);

                $newApprovalCreated = MrCommonApproval::insert($newApprovalProcess);

                if ($allApprovalsUpdated && $allBillStatusUpdated && $newApprovalCreated) {
                    DB::commit();
                    $data['status'] = 'success';
                    $data['message'] = 'Bill status updated successfully';
                } else {
                    DB::rollback();
                    $data['message'] = 'Failed to update status';
                }
            } else {
                DB::rollback();
                $data['message'] = 'System Error!';
            }
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);

    }

    public function billRecieve(Request $request, $id)
    {
        // dd($request->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $approval = MrCommonApproval::with('process_details')->findOrFail($id);
            if($approval->status == 0)
            {
                $billReceive = BillReceive::with(['truck_no','invoice','tr_bill_type','bill','subject','author'])->findOrFail($approval->subject_id);
                // dd($billReceive);
                $approval->update([
                    'comment' => $request->comment ?? '',
                    'status' => in_array($request->status,[9,14]) || auth()->user()->canany(['Cost and Freight Bill Settlement','Bill Approval Settlement','TT RTGS Settlement','Courier Document Finance Settlement']) ? 1 : 2,
                    'causer_id' =>  auth()->user()->id,
                    'updated_by' => auth()->user()->id
                ]);
                if($billReceive->bill->approval_process_id == 11){
                    $getProcess = BillReceive::getCFBillProcess();
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                }elseif($billReceive->bill->approval_process_id == 15){
                    $getProcess = MrSampleCourier::getCourierDocumentProcess();
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                }else{
                    $getProcess = BillReceive::getBillProcess();
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                }
                $approvalProcessKeys = array_keys($approvalProcess->toArray());

                if($approval->status == 1){
                    $finalFlag = 0;
                    if(!auth()->user()->canany(['Cost and Freight Bill Settlement','Bill Approval Settlement','TT RTGS Settlement','Courier Document Finance Settlement']))
                    {
                        if(!isset($approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1])){
                            $finalFlag = 1;
                        }
                    }

                    if($finalFlag == 0)
                    {
                        $approve_data_exist = false;
                        $notification_data = [];
                        if(auth()->user()->canany(['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer','TT RTGS Finance Reviewer']))
                        {
                            if(auth()->user()->canany(['Cost and Freight Bill Finance','Bill Approval Finance','TT RTGS Finance']))
                            {
                                $nextPermission = end($approvalProcessKeys);
                                $nextProcess = $approvalProcess[$nextPermission];
                                $billReceive->status = 9;
                                $notification_data['url'] = url('/accounting/service-bill-adjustment');
                                $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for settlement. Bill Invoice No. $billReceive->invoice_no";
                                $comment = 'Fiance Approved And Sent For Settlement';
                            }else{
                                $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                                $nextProcess = $approvalProcess[$nextPermission];
                                $billReceive->status = 14;
                                $notification_data['url'] = url('/accounting/service-bill-adjustment');
                                $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";
                                $comment = 'Fiance Reviewed And Sent For Approval';
                            }
                        }elseif(auth()->user()->canany(['Cost and Freight Bill Finance','Bill Approval Finance','TT RTGS Finance']))
                        {
                            $nextPermission = end($approvalProcessKeys);
                            $nextProcess = $approvalProcess[$nextPermission];
                            $billReceive->status = 9;
                            $notification_data['url'] = url('/accounting/service-bill-adjustment');
                            $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for settlement. Bill Invoice No. $billReceive->invoice_no";
                            $comment = 'Fiance Approved And Sent For Settlement';
                        }elseif (auth()->user()->canany(['Cost and Freight Bill Settlement','Bill Approval Settlement','TT RTGS Settlement','Courier Document Finance Settlement'])){
                            $billReceive->status = 16;
                            $billReceive->bank_id = $request->bank_id;
                            $billReceive->payment_method = $request->payment_method;
                            $billReceive->iou_id = $request->iou_id;
                            $billReceive->coa_id = $request->coa_id;
                            $billReceive->iou_adjust = $request->iou_adjust;
                            $billReceive->vat_amount = $request->vat_amount;
                            $billReceive->tax_pct = $request->tax_percentage;
                            $billReceive->tax_amount = $request->tax_amount;
                            $billReceive->payable_amount = $request->payable_amount > 0 ? $request->payable_amount : 0;
                            $billReceive->cheque_amount = $request->cheque_amount ? $request->cheque_amount : 0;
                            $billReceive->receivable_amount = $request->receivable_amount > 0 ? $request->receivable_amount : 0;
                            $billReceive->total_iou_amount = $request->total_iou_amount > 0 ? $request->total_iou_amount : 0;
                            $billReceive->remarks = $request->comment ?? null;
                            $billReceive->total_paid = $billReceive->total_paid + $request->payable_amount + $request->cheque_amount + $request->receivable_amount + ($request->payment_method == 3 ? $billReceive->amount : 0);
                            $comment = 'Finance Settlement Done';
                            $nextProcess = null;
                        }
                        $billReceive->update();

                        if($nextProcess != null)
                        {
                            $approve_data_exist = !MrCommonApproval::where('approval_name',$approval->approval_name)
                            ->where('permission',$nextProcess['permission'])
                            ->where('status',0)
                            ->where('subject_id',$billReceive->id)->exists();
                        }

                        if($nextProcess != null && $approve_data_exist)
                        {
                            $users =  User::permission($nextProcess['permission'])->get();
                            $approval = array(
                                'process_id' => $nextProcess['id'],
                                'approval_name' => $approval->approval_name,
                                'description' => $approval->description,
                                'subject_type' => $approval->subject_type,
                                'subject_id' => $approval->subject_id,
                                'causer_type' => 'App\User',
                                'status' => 0,
                                'position' => $nextPermission,
                                'stage_status' => $nextProcess['serial'],
                                'permission' => $nextProcess['permission'],
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s')
                            );
                            $notified_users = [];

                            foreach ($users as $user) {
                                array_push($notified_users,$user->id);
                                $user->notify(new BillSubmissionNotification($notification_data));
                            }
                            $approval['notified_id'] = implode(",",$notified_users);
                            MrCommonApproval::insertOrIgnore($approval);
                            BillReceiveHistory::create([
                                'bill_recieve_id' =>  $billReceive->id,
                                'status' => 2,
                                'receive_status' => $billReceive->status,
                                'comment' => isset($request->comment) ? $request->comment : (in_array($request->status,[9,14]) ? $comment : 'Rejected By Finance'),
                                'date' => date('Y-m-d'),
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s'),
                                'notified_id' => $approval['notified_id']
                            ]);
                            Cache::forget('typewise_approval_count');

                        }else{
                            BillReceiveHistory::create([
                                'bill_recieve_id' =>  $billReceive->id,
                                'status' => 2,
                                'receive_status' => 16,
                                'comment' => 'Finance Settlement Done',
                                'date' => date('Y-m-d'),
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s')
                            ]);
                        }

                    }
                }else{
                    $billReceive->status = auth()->user()->canany(['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer','TT RTGS Finance Reviewer']) ? 15 : 8;
                    $billReceive->update();
                    BillReceiveHistory::create([
                        'bill_recieve_id' =>  $billReceive->id,
                        'status' => 2,
                        'receive_status' =>  auth()->user()->canany(['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer','TT RTGS Finance Reviewer']) ? 15 : 8,
                        'comment' => isset($request->comment) ? $request->comment : ( auth()->user()->canany(['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer','TT RTGS Finance Reviewer']) ? 'Rejected By Finance Reviewer' : 'Rejected By Finance Approver'),
                        'date' => date('Y-m-d'),
                        'created_by' => auth()->user()->id,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                }

                if(in_array($billReceive->status,[8,9,14,15,16]))
                {
                    $data['type'] = 'success';
                    $data['message'] = 'Status updated';
                    if($billReceive->status == 16)
                    {
                        if($billReceive->bill_receive_type == 13)
                        {
                            BTBChildInsurance::where('bill_rcv_id',$id)->update(['finance_settlement_status'=>1]);
                        }

                        //this code implemented in custom expense process only for 'transport' bill and 'support & service' bill [route: custom-expense-process]
                        if($billReceive->bill_receive_type == 1)
                        {
                            if($billReceive->transport_bill_type == 1)
                            {
                                $journal = $this->billTrackingService->payable_create_journal($billReceive);
                                if($journal['status'] == false)
                                {
                                    $data['type'] = 'error';
                                    $data['message'] = $journal['message'];
                                    DB::rollback();
                                    return response()->json($data);
                                }
                            }
                        }

                        if($billReceive->bill_receive_type == 115){
                            //Update Courier Sample Document Payment Information
                            MrSampleCourier::where('invoice_number', $billReceive->invoice_no)->update([
                                'status' => 9,
                                'payment_status' => 1
                            ]);
                        }

                        if (in_array(intval($billReceive->bill_receive_type), [22, 23])) {
                            // dd($request->cnf_bank_id);
                            $journal = $this->billTrackingService->cnfSettlement($billReceive, [
                                'amount' => $request->amount,
                                'amount_paid' => $request->amount_paid,
                                'payment_method' => $request->payment_method,
                                'cnf_bank_id' => $request->cnf_bank_id,
                                'cnf_amount_paid' => $request->cnf_amount_paid,
                                'cnf_charges' => $request->cnf_charges
                            ]);
                        //} else if (intval($billReceive->bill_receive_type) != 22) {
                        } else if (intval($billReceive->bill_receive_type) != 22) {
                            $journal = $this->billTrackingService->journal($billReceive, $approval, $request->cheque_type, $request->employee_id, $request);                            
                        }

                        if($journal['status'] == false){
                            DB::rollback();
                            $data['type'] = 'error';
                            $data['message'] = $journal['message'];
                            return response()->json($data);
                        }else{
                            $data['vat_tax_entry'] = $journal['vat_tax_entry'] ?? null;
                            $data['entry'] = $journal['entry'];
                            $data['type'] = 'success';
                        }

                        // dd($journal);

                        $data['random_code'] = isset($journal) ? $journal['random_code'] : '';
                        $data['entry'] = isset($journal) ? $journal['entry'] : '';
                        
                        $due_check = $billReceive->amount - ($billReceive->total_paid + ($billReceive->tax_amount && $billReceive->tax_amount > 0 ? $billReceive->tax_amount : 0) + ($billReceive->vat_amount && $billReceive->vat_amount > 0 ? $billReceive->vat_amount : 0));
                        if((int) $due_check > 0){
                            $bR = BillReceive::find($billReceive->id);
                            $bR->status = 16;
                            $billReceive->update();

                            $approval = array(
                                'process_id'    => $approval->process_id,
                                'approval_name' => $approval->approval_name,
                                'description'   => $approval->description,
                                'subject_type'  => $approval->subject_type,
                                'subject_id'    => $approval->subject_id,
                                'causer_type'   => 'App\User',
                                'status'        => 0,
                                'position'      => $approval->position,
                                'stage_status'  => $approval->stage_status,
                                'permission'    => $approval->permission,
                                'created_by'    => auth()->user()->id,
                                'created_at'    => date('Y-m-d H:i:s'),
                                'notified_id'   => $approval->notified_id
                            );
                            
                            MrCommonApproval::insertOrIgnore($approval);
                        }

                    }elseif (in_array($billReceive->status,[8,15])) {
                        $remove_journal = $this->billTrackingService->remove_previous_journal($billReceive);
                        if($remove_journal['status'] == 'error')
                        {
                            DB::rollback();
                            $data['message'] = $remove_journal['message'];
                            return response()->json($data);
                        }
                    }
                }else{
                    $data['message'] = 'Failed to update!';
                }
            }else{
                $causer = User::find($approval->causer_id);
                $data['message'] = 'Bill already '.($approval->status == 1 ? 'approved by' : 'rejected by').' '.$causer->name.'. Please click refresh button.';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    protected function processNextSerial($current_serial)
    {
        switch ($current_serial) {
            case 1:
                return 6;
                break;
            case 2:
                return 5;
                break;
            case 3:
                return 4;
                break;
            case 4:
                return 3;
                break;
            case 5:
                return 2;
                break;
            case 6:
                return 1;
                break;
        }
    }

    public function employee_iou_list(int $id)
    {
        $iou_list = IOU::where('employee_id',$id)
        ->where('iou_category', 0)
        ->where([['aj_status','<>',2]])
        ->whereNotNull('paid_by')
        ->get();
        return response()->json($iou_list);
    }

    public function bill_journals(int $id)
    {
        $data['status'] = 'error';
        try {
            $entries = Entry::with(['unit','items.costCentre','items.chartOfAccount.accountGroup','fiscalYear','exchangeRate'])
            ->where('subject_id',$id)
            ->whereIn('subject_type',['Bill Provision','Bill Payable','Bill Settlement'])
            ->orderBy('id','asc')
            ->get();
            if(!$entries->isEmpty())
            {
                $data['status'] = 'success';
                $data['entries'] = $entries;
            }else{
                $data['message'] = 'No Journal Data Found';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }


    public function cf_import_bill_show($id)
    {
        $data['type'] = 'error';
        try {
            $bill_master = CFImportBillMaster::with(['import_master','import_foc','cm_file','has_bill_child','cnf_agent','epz'])->findOrFail($id);

            if($bill_master)
            {
                $bill = (object)[];
                $bill->id = $bill_master->id;
                $bill->import_master_id = $bill_master->bill_type == 1 ? $bill_master->import_master_id : $bill_master->import_foc_id;
                $bill->bill_no = $bill_master->bill_no;
                $bill->bill_type = $bill_master->bill_type;
                $bill->type = $bill_master->type;
                $bill->cnf_agent_id = (int) $bill_master->cnf_agent_id;
                $bill->epz_id = (int) $bill_master->epz_id;
                $bill->bill_date = date('d-M-Y',strtotime($bill_master->created_at));
                $bill->total_micellaneous_cost = $bill_master->total_micellaneous_cost;
                $bill->total_charge = $bill_master->total_charge;
                $bill->sub_total = $bill_master->sub_total;
                $bill->discount_amount = $bill_master->discount_amount;
                $bill->grand_total = $bill_master->grand_total;
                $bill->file_id = $bill_master->file_id;
                $bill->file_no = $bill_master->cm_file->file_no;
                $bill->cnf_agent_name = $bill_master->type == 'External' ? $bill_master->cnf_agent['agent_name'] : '';
                $bill->epz_name = $bill_master->type == 'External' ? $bill_master->epz['name'] : '';
                $bill->bl_no = $bill_master->bill_type == 1 ? $bill_master->import_master->transp_doc_no1 : $bill_master->import_foc->bl_no;
                $bill->bl_date = $bill_master->bill_type == 1 ? $bill_master->import_master->transp_doc_date : $bill_master->import_foc->bl_date;
                $bill->package = $bill_master->bill_type == 1 ? $bill_master->import_master->package : $bill_master->import_foc->package;
                $bill->pkg_value = $bill_master->bill_type == 1 ? $bill_master->import_master->pkg_value : $bill_master->import_foc->value;

                $bill->childs = collect($bill_master->has_bill_child)->groupBy('imp_bill_type_id')->map(function($q){

                    return (object)[
                        'type_id' => $q->first()->imp_bill_type_id,
                        'calculation' => $q->first()->calculation,
                        'amount' => $q->first()->amount,
                    ];
                })->all();

                $data['bill'] = $bill;
                $data['type'] = 'success';
            }else{
                $data['message'] = 'No Data Found';
            }

        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function cf_export_bill_show($id)
    {
        $data['type'] = 'error';
        try {
            $bill_master = CFExportBillMaster::with('export_master','has_bill_child')->findOrFail($id);
            if($bill_master)
            {
                $bill = (object)[];
                $bill->id = $bill_master->id;
                $bill->export_master_id = $bill_master->export_master_id;
                $bill->invoice_no = $bill_master->export_master->invoice_no;
                $bill->total_invoice_value = $bill_master->export_master->total_invoice_value;
                $bill->bl_no = $bill_master->export_master->bl_no;
                $bill->bl_date = $bill_master->export_master->bl_date;
                $bill->total_micellaneous_cost = $bill_master->total_micellaneous_cost;
                $bill->total_charge = $bill_master->total_charge;
                $bill->grand_total = $bill_master->grand_total;
                $bill->total_invoice_qty = $bill_master->export_master->total_invoice_qty;
                $bill->childs = collect($bill_master->has_bill_child)->groupBy('imp_bill_type_id')->map(function($q){
                    return (object)[
                        'type_id' => $q->first()->imp_bill_type_id,
                        'calculation' => $q->first()->calculation,
                        'amount' => $q->first()->amount,
                    ];
                })->all();

                $data['bill'] = $bill;
                $data['type'] = 'success';
            }else{
                $data['message'] = 'No Data Found';
            }

        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function getExportCategories(){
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

    public function getCategories(){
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

    public function paymentJournal(int $id){
        return response()->json($this->supplier_payment->paymentJournal($id));
    }

    public function getBillInfo(Request $request)
    {
        try {
            if (!$request->has('bill_master_id')) {
                throw new UserDisplayableException("Invalid request without bill information");
            }

            // DB::enableQueryLog();
            $data = DB::table("mbmcomm.cf_import_bill_child")->select(
                DB::raw("CASE WHEN calculation = 1 THEN 'bill_amount' WHEN calculation = 2 THEN 'charges' END as bill_type"),
                DB::raw("SUM(amount) as amount")
            )->where('bill_master_id', $request->bill_master_id)->groupBy('calculation')->get();

            // dd(DB::getQueryLog());
            return response()->json(['message' => 'Bill information retrive successful!', 'status' => 'success', 'data' => $data], 200);
        } catch (Exception $exception) {
            return response()->json(['message' => $exception->getMessage(), 'status' => 'success'], 200);
        }

    }


    public function settleMultipleBill(Request $request)
    {
        return response()->json($this->billTrackingService->multipleBillSettlement($request));
    }
}
