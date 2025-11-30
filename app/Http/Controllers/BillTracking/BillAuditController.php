<?php

namespace App\Http\Controllers\BillTracking;

use Auth;
use App\User;
use Carbon\Carbon;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\Suppliers;
use App\Models\Transport\TrVehicle;
use App\Http\Controllers\Controller;
use App\Models\Transport\TrBillType;
use App\Models\Transport\TrSupplier;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Merch\MrSampleCourier;
use Illuminate\Support\Facades\Cache;
use App\Models\Merch\MrCommonApproval;
use App\Models\PmsModels\HrDepartment;
use App\Models\BillTracking\BillReceive;
use App\Models\PmsModels\Accounts\Entry;
use App\Services\Finance\FinanceService;
use App\Models\Commercial\Setup\CnfAgent;
use App\Models\Merch\SubContractSupplier;
use App\Models\BillTracking\Setup\BillType;
use App\Exceptions\UserDisplayableException;
use App\Models\Commercial\BTBChildInsurance;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\BillTracking\BillReceiveHistory;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Services\BillTracking\BillTrackingService;
use App\Models\Commercial\Setup\InsuranceCompanyName;
use App\Models\BillTracking\Setup\ServiceSupportBillType;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Notifications\BillReceive\BillSubmissionNotification;

class BillAuditController extends Controller
{

    protected $billTrackingService;
    protected $financeService;
    public function __construct(BillTrackingService $billTrackingService, FinanceService $financeService)
    {
        $this->billTrackingService = $billTrackingService;
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1000);
    }
    protected const SUPPLIER_TYPE = [
        1 => 'App\Models\Merch\Supplier',
        2 => 'App\Models\Transport\TrSupplier',
        3 => 'App\Models\Commercial\Setup\ShippingCompany',
        4 => 'App\Models\Commercial\Setup\ExportForwarder',
        5 => 'App\Models\Commercial\Setup\InsuranceCompanyName',
        // 6 => 'App\Models\Transport\TrVehicle',
        6 => 'App\Models\PmsModels\Suppliers',
        7 => 'App\Models\Commercial\Setup\CnfAgent',
        10 => 'App\Models\Merch\SubContractSupplier'
    ];
    public function index()
    {
        $data['billType'] = BillType::select('id', 'bill_type', 'supplier_type','coa_id','section_type')->get();
        $data['units'] = Unit::get();
        $data['departments'] = HrDepartment::get();
        $data['transport_bill_types'] = TrBillType::select('id','name','ledger_type')->get();
        $data['service_support_bill_types'] = ServiceSupportBillType::select('id','name')->get();
        $data['users'] = User::selectRaw("id,CONCAT(name,' | ',associate_id) as name")->get();
        $data['audit_admin'] = auth()->user()->canany(['Cost and Freight Bill Audit Head','Bill Approval Audit Head']) ?? false;
        $data['audit_user'] = auth()->user()->canany(['Cost and Freight Bill Audit','Bill Approval Audit']) ?? false;
        $data['audit_users'] = User::permission(['Cost and Freight Bill Audit','Bill Approval Audit','Cost and Freight Bill Audit Head','Bill Approval Audit Head'])->get();
        $merchant_supplier = Supplier::select("sup_id as id","sup_name as name",DB::raw("'1' as st"),DB::raw("CONCAT_WS('_',sup_id,1) as sup_group"))->addSelect(DB::raw("'App\\\\Models\\\\Merch\\\\Supplier' as subject_type"))->where('status',1)->get()->toArray();
        $transport_suppliers = TrSupplier::where('status',1)->selectRaw("id,name,'App\\\\Models\\\\Transport\\\\TrSupplier' as subject_type,'2' as st,CONCAT_WS('_',id,2) as sup_group")->get()->toArray();
        $shipping_supplier = ShippingCompany::select('id', 'ship_company_name as name',DB::raw("'3' as st"),DB::raw("CONCAT_WS('_',id,3) as sup_group"))->addSelect(DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\ShippingCompany' as subject_type"))->get()->toArray();
        $export_forwarder = ExportForwarder::select('id', 'name',DB::raw("'4' as st"),DB::raw("CONCAT_WS('_',id,4) as sup_group"), DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\ExportForwarder' as subject_type"))->get()->toArray();
        $insurance_companies = InsuranceCompanyName::select('id', 'company_name as name',DB::raw("'5' as st"),DB::raw("CONCAT_WS('_',id,5) as sup_group"), DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\InsuranceCompanyName' as subject_type"))->get()->toArray();
        $pms_supplier = Suppliers::select('id', 'name',DB::raw("'6' as st"),DB::raw("CONCAT_WS('_',id,6) as sup_group"), DB::raw("'App\\\\Models\\\\PmsModels\\\\Suppliers' as subject_type"))->get()->toArray();
        $cnf_agents = CnfAgent::select('id','agent_name as name',DB::raw("'7' as st"),DB::raw("CONCAT_WS('_',id,7) as sup_group"),DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\CnfAgent' as subject_type"))->get()->toArray();
        $SubContractSuppliers = SubContractSupplier::select('id', 'sup_name as name', DB::raw("'10' as st"),
        DB::raw("CONCAT_WS('_',id,10) as sup_group"), DB::raw("'App\\\\Models\\\\Merch\\\\SubContractSupplier' as subject_type"))->get()->toArray();
        $suppliers = array_merge($merchant_supplier,$shipping_supplier,$export_forwarder,$transport_suppliers,$insurance_companies,$pms_supplier,$cnf_agents,$SubContractSuppliers);

        $data['supplier'] = $suppliers;
        $data['insurance_companies'] = InsuranceCompanyName::select('id','company_name')->get();
        $data['vehicles'] = TrVehicle::select('id','vehicle_no')->get();

        return view('bill-tracking.bill_audit',compact('data'));
    }

    public function customExpenseProcess(Request $request){
        DB::enableQueryLog();
        try {
            $input = $request->all();
            $bill = [];
            //$ab = [];

            $journalDate = $request->journal_date;
            $journalData = collect($request->data)->where('checked', true)->whereNotNull('bill_receive_dr')->all();
            if(count($journalData) == 0){
                return response()->json([
                    'type' => 'error',
                    'msg' => 'No record selected'
                ]);
            }

            if(empty($journalDate)){
                return response()->json([
                    'type' => 'error',
                    'msg' => 'Please select Journal Date'
                ]);
            }

            //dd($journalData);
            foreach($journalData as $inp){
                if(isset($inp['bill_receive_dr'])){

                    $qry = BillReceive::find($inp['id']);
                    if ($qry->cost_center != $inp['cost_center']) {
                        $qry->cost_center = $inp['cost_center'];
                        $qry->save();
                    }

                    $cq_entry_item = EntryItem::where('source', $inp['id'])->where('type', 'Bill Payable')->where('debit_credit', 'D');
                    if($cq_entry_item->exists()){
                        $entryId = $cq_entry_item->first()->entry_id;
                        $cq_entry_item->update([
                            'chart_of_account_id' => $inp['bill_receive_dr'],
                            'updated_by' => Auth::id()
                        ]);

                        $qry->entry_id = $entryId;
                        $qry->save();
                    } else {
                        $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
                        $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
                        $exchangeRate = $qry->currencyData->pms_currency->code != 'BDT' ? $rate['rates'][$qry->currencyData->pms_currency->id]['rate'] : 0;

                        $json_details = [];
                        $json_details[] =  ['key'=> 'Invoice No.','value'=> $qry->invoice_no];
                        $json_details[] =  ['key'=> 'AMOUNT','value'=> $qry->amount];
                        if($exchangeRate > 0)
                            {
                                $json_details[] =  ['key'=> 'CURRENCY','value'=> $qry->currencyData->pms_currency->code];
                                $json_details[] =  ['key'=> 'EXCHANGE RATE','value'=> $exchangeRate];
                            }
                        // $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y',strtotime($billReceive->bill_of_date))];
                        $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y')];
                        $json_data = (object)[
                            'source_point' => strtoupper($qry->bill->bill_type).' BILL',
                            'show_json_data' => 1,
                            'details' => $json_details,
                            'subject_id' => $qry->id,
                            'subject_type' => 'Bill Payable',
                            'unit_id' => $qry->unit_id
                        ];

                        $item_data = [];

                        if($qry->cost_center){
                            $cost_center = $qry->cost_center;
                        } else {
                            $cost_center = $this->financeService->cost_center_by_unit_dept($qry->unit_id,$qry->department_id);
                            $cost_center = $cost_center ? $cost_center->id : null;
                        }

                        $sub_cost_center_id = $qry->sub_cost_center_id;
                        array_push($item_data, [
                            'cost_centre_id' => $cost_center,
                            'sub_cost_center_id' => $sub_cost_center_id,
                            'chart_of_account_id' => $inp['bill_receive_dr'],
                            'debit' => $qry->amount,
                            'credit' => 0,
                            'narration' => $qry->bill->bill_type." bill payable:: [Bill No. $qry->invoice_no]",
                            'type' => 'Bill Payable',
                            'source' => $inp['id']
                        ]);

                        array_push($item_data, [
                            'cost_centre_id' => $cost_center,
                            'sub_cost_center_id' => $sub_cost_center_id,
                            'chart_of_account_id' => 181,
                            'debit' => 0,
                            'credit' => $qry->amount,
                            'narration' => $qry->bill->bill_type." bill payable :: [Bill No. $qry->invoice_no]",
                            'type' => 'Bill Payable',
                            'source' => $inp['id']
                        ]);
                        $currentHour = date('H:i:s');
                        $journalDateTime = date('Y-m-d H:i:s', strtotime($journalDate.' '.$currentHour));
                        $journal = $this->financeService->saveLedgerEntries(5, $journalDateTime, 1, '', 'Bill Payable', $item_data,  $exchangeRateId , 0, 0, 0, 0, $json_data);

                        if($journal['success'] == true){
                            $qry->entry_id = $journal['entry']->id;
                            $qry->save();

                            //supplier ledger hit
                            $supplier_type = '';
                            if($qry->supplier_type == 'App\Models\Transport\TrSupplier'){
                                $supplier_type = 3;
                            } else if($qry->supplier_type == 'App\Models\PmsModels\Suppliers'){
                                $supplier_type = 2;
                            }

                            //store in supplier ledger
                            if($qry->supplier_id){
                                $supplier_ledger = (object)[
                                    'supplier_id' => $qry->supplier_id,
                                    'date' => $journalDate,
                                    'debit' => 0,
                                    'credit' => $qry->amount,
                                    'payment_type' => '',
                                    'payment_details' => $qry->bill->bill_type.' Bill Payable',
                                    'notes' => $qry->bill->bill_type." Bill Payable :: [Bill NO:: ".$qry->invoice_no."]",
                                    'bank_account_id' => 0,
                                    'supplier_payment_id' => 0,
                                    'exchange_rate_id' =>  $exchangeRateId,
                                    'supplier_type'=> $supplier_type,
                                    'entry_id' => @$journal['entry']->id
                                ];
                                $this->financeService->saveSupplierLedger($supplier_ledger, $supplier_type, 181);
                            }
                        }
                    }
                }
            }

            // DB::rollBack();
            DB::commit();

            return response()->json([
                'type' => 'success',
                'msg' => 'Successfully saved data'
            ]);
        } catch (UserDisplayableException $e) {
            DB::rollBack();

            return response()->json(['type' => 'error', 'msg'=> $e->getMessage()], 400);
        }
    }

    public function customExpenseListDataTable(Request $request)
    {
        $request['bill_type_id'] = $request->bill_type_id ? $request->bill_type_id : 1;
        $status = $request->status ? $request->status : 9;
        $qry = BillReceive::with(['items', 'supplier', 'vehicle_no'])->whereStatus($status)
        ->when(isset($request->bill_type_id) && !empty($request->bill_type_id),function($q) use ($request){
            $q->where('bill_receive_type',$request->bill_type_id);
        })
        ->when(isset($request->unit_id) && !empty($request->unit_id),function($q) use ($request){
            $q->where('unit_id',$request->unit_id);
        })
        ->when(isset($request->department_id) && !empty($request->department_id),function($q) use ($request){
            $q->where('department_id',$request->department_id);
        })
        ->when(isset($request->cost_center) && !empty($request->cost_center),function($q) use ($request){
            $q->where('cost_center',$request->cost_center);
        })
        ->when(isset($request->invoice_no) && !empty($request->invoice_no),function($q) use ($request){
            $q->where('invoice_no','LIKE',"%".$request->invoice_no."%");
        })
        ->when(isset($request->bill_of_date_from) && isset($request->bill_of_date_to) && !empty($request->bill_of_date_from) && !empty($request->bill_of_date_to),function($q) use ($request){
            $q->whereBetween('bill_of_date', [$request->bill_of_date_from, $request->bill_of_date_to]);
        })
        ->where('supplier_type', 'NOT LIKE', '%TrVehicle%')
        ->where('supplier_id', '>', 0);

        if ($request->per_page == 'All' && $qry->count() > 0) {
            $per_page = $qry->count();
        } else if ($request->per_page == 'All' && $qry->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $qry = $qry->where('supplier_id', '>', 0)->whereNull('entry_id')->paginate($per_page);
        $qry->getCollection()->transform(function ($q){
            $q->bill_receive_dr = collect($q->items)->pluck('chart_of_account_id')->first()??null;
            $q->bill_receive_dr = (int)$q->bill_receive_dr > 0?(int)$q->bill_receive_dr:null;
            $q->entry_date = date('Y-m-d', strtotime($q->created_at));
            $q->checked = false;
            return $q;
        });

        return new QueryBuilderBaseDataTableCollection($qry);
    }

    public function customExpenseList()
    {
        $data['billType'] = BillType::with([
            'acc_head', 'acc_head.accountGroup'
        ])->select('id', 'bill_type', 'supplier_type', 'coa_id', 'section_type')
        ->whereIn('id', [1, 58])->get();

        $data['cost_centres'] = DB::table('pms.cost_centres')
            ->select('id', 'hr_unit_id', 'code', 'name')
            ->orderBy('hr_unit_id', 'ASC') // Select only necessary fields
            ->get()
            ->groupBy('hr_unit_id') // Group by hr_unit_id
            ->map(function ($items) {
                return $items->map(function ($item) {
                    return [
                        'value' => $item->id,
                        'label' => "[{$item->code}] {$item->name}"
                    ];
                })->toArray();
            })->toArray(); // Convert collection to array for the desired format

        //return $data['billType'];
        $data['units'] = Unit::get();
        $data['coas'] = ChartOfAccount::with(['accountGroup'])
        ->selectRaw("id,CONCAT('[',code,'] ',name) as name")
        ->where(function($q){
            $q->where('code', 'like', '50%')->orWhere('code', '102061403');
        })
        ->orderBy('code', 'asc')
        ->get();
        $data['liablities_coas'] = ChartOfAccount::with(['accountGroup'])->selectRaw("id,CONCAT('[',code,'] ',name) as name")->where('code', 'like', '30%')->orderBy('code', 'asc')->get();
        $data['departments'] = HrDepartment::get();
        $data['transport_bill_types'] = TrBillType::select('id','name','ledger_type')->get();

        return view('pms.backend.pages.accounts.custom-expense-process', [
            'title' => "Custom Expense Process List",
            'data' => $data,
            // 'cost_centres' => $costCentres
        ]);
    }

    public function dataTable(Request $request)
    {
        $query = MrCommonApproval::with(['subject', 'subject.vehicle_no','creator','approver']);
        // if(auth()->user()->canany(['Cost and Freight Bill Audit Head','Bill Approval Audit Head']))
        // {
        //     $query->select(DB::raw('MAX(mr_common_approval.id) as id'),
        //     DB::raw('MAX(mr_common_approval.process_id)'),
        //     DB::raw('MAX(mr_common_approval.stage_status)'),
        //     DB::raw('MAX(mr_common_approval.created_at)'),
        //     'mr_common_approval.subject_id', 'mr_common_approval.subject_type', 'mr_common_approval.created_by', 'mr_common_approval.causer_id','mr_common_approval.status')
        //     ->groupBy('mr_common_approval.subject_id')
        //     ->orderBy('mr_common_approval.id', 'asc')
        //     ->whereIn('mr_common_approval.approval_name',['cf_bill','bill_approval'])
        //     ->whereIn('mr_common_approval.permission',['Cost and Freight Bill Audit','Bill Approval Audit','Cost and Freight Bill Audit Head','Bill Approval Audit Head']);
        // }else{
            // $query->where('status',0)
            $query->orderBy('status', 'asc')
            ->whereIn('approval_name',['cf_bill','bill_approval','tt_rtgs_bill','tt_bill','courier_document_bill'])
            ->whereIn('permission',['Cost and Freight Bill Audit','Bill Approval Audit','Cost and Freight Bill Audit Head',
            'Bill Approval Audit Head','TT RTGS Audit Head','TT RTGS Audit','Courier Document Audit','TT Audit','TT Audit Head']);
        // }
        $query->where('notified_id','LIKE',"%".auth()->user()->id."%")
        ->where('is_trashed', 0)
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
                $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                    $u->whereBetween('bill_of_date',[$request->from_date,$request->to_date]);
                });
        })
        ->when(isset($request->from_audit_date) && !empty($request->from_audit_date) && isset($request->to_audit_date) && !empty($request->to_audit_date),function($q) use ($request){
            $q->where('status','<>',0)->whereBetween('updated_at',[$request->from_audit_date.' 00:00:01',$request->to_audit_date.' 23:59:59']);
        })
        ->when(isset($request->bill_type_id) && !empty($request->bill_type_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('bill_receive_type',$request->bill_type_id);
            });
        })
        ->when(isset($request->unit_id) && !empty($request->unit_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('unit_id',$request->unit_id);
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
        ->when(isset($request->transport_bill_type) && !empty($request->transport_bill_type),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('transport_bill_type',$request->transport_bill_type);
            });
        })
        ->when(isset($request->service_support_bill_type) && !empty($request->service_support_bill_type),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('service_support_bill_type',$request->service_support_bill_type);
            });
        })
        ->when(isset($request->vehicle_id) && !empty($request->vehicle_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where([['supplier_id',$request->vehicle_id],['supplier_type','App\Models\Transport\TrVehicle']]);
            });
        })
        ->when(isset($request->tr_supplier_id) && !empty($request->tr_supplier_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where([['supplier_id',$request->tr_supplier_id],['supplier_type','App\Models\Transport\TrSupplier']]);
            });
        })
        ->when(isset($request->insurance_company_id) && !empty($request->insurance_company_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where([['supplier_id',$request->insurance_company_id],['supplier_type','App\Models\Commercial\Setup\InsuranceCompanyName']]);
            });
        })
        ->when(isset($request->other_supplier_id) && !empty($request->other_supplier_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $supplier_explode = explode('_',$request->other_supplier_id);
                $u->where([['supplier_id',$supplier_explode[0]],['supplier_type',self::SUPPLIER_TYPE[$supplier_explode[1]]]]);
            });
        })

        ->when(isset($request->causer_id) && !empty($request->causer_id),function($q) use ($request){
            $q->where('causer_id',$request->causer_id);
        })
        ->when(isset($request->min_amount) && !empty($request->min_amount) && isset($request->max_amount) && !empty($request->max_amount),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->whereBetween('amount',[$request->min_amount,$request->max_amount]);
            });
        });
        // if(!auth()->user()->canany(['Cost and Freight Bill Audit Head','Bill Approval Audit Head']))
        // {
            $query->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
                $q->orderByDesc('id');
            });
        // }
        if(isset($request->excel) && $request->excel == 'download')
        {
            $data = $query->get();
            return $this->excelDownload($data);
        }

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $query = $query->paginate($per_page);
        return new QueryBuilderBaseDataTableCollection($query);
    }

    private function excelDownload($data)
    {
        $filename = storage_path('audit-list.xlsx');
       (new FastExcel($data))->export($filename,function($row){
            if(isset($row->subject) && !empty($row->subject))
            {
                return [
                    'Unit' => optional($row->subject->unit)->hr_unit_short_name,
                    'Bill Type' => optional($row->subject->bill)->bill_type.(isset($row->subject->tr_bill_type) ? ' ('.$row->subject->tr_bill_type->name.')' : '') ?? '',
                    'Beneficiary' => $row->subject->supplier_name ? $row->subject->supplier_name : ($row->subject->supplier_id ? $this->subject_data($row) : ''),
                    'Invoice No' => $row->subject->invoice_no,
                    'Invoice Date' => $row->subject->bill_of_date,
                    'Currency' => optional($row->subject->currencyData)->currency_name,
                    'Amount' => (float) $row->subject->amount,
                    'Submitted By' => optional($row->subject->author)->name,
                    'Department' => $row->subject->department->hr_department_name,
                    'Status' => $row->status == 1 ? 'Approved' : ($row->status == 2 ? 'Rejected' : 'Pending'),
                    'Approved By' => $row->creator->name,
                    'Approved Date' => Carbon::parse($row->created_at)->format('Y-m-d'),
                    'Audited By' => isset($row->approver->name) ? $row->approver->name : '',
                    'Audited Date' => isset($row->approver->name) ? Carbon::parse($row->updated_at)->format('Y-m-d') : '',
                    'Remarks' => $row->comment,
                ];
            }
        });
        return response()->download($filename)->deleteFileAfterSend(true);
    }

    private function subject_data($value)
    {
        $name = '';
        if(str_replace('\\', '-', $value->subject->supplier_type) == 'App-Models-Merch-Supplier'){
            $name = optional(optional($value->subject)->supplier)->sup_name;
        }elseif(str_replace('\\', '-', $value->subject->supplier_type) == 'App-Models-Transport-TrVehicle'){
            $name = optional(optional($value->subject)->supplier)->vehicle_no;
        }elseif(str_replace('\\', '-', $value->subject->supplier_type) == 'App-Models-Transport-TrSupplier'){
            $name = optional(optional($value->subject)->supplier)->name;
        }elseif(str_replace('\\', '-', $value->subject->supplier_type) == 'App-Models-Commercial-Setup-ShippingCompany'){
            $name = optional(optional($value->subject)->supplier)->ship_company_name;
        }elseif(str_replace('\\', '-', $value->subject->supplier_type) == 'App-Models-Commercial-Setup-ExportForwarder'){
            $name = optional(optional($value->subject)->supplier)->name;
        }elseif(str_replace('\\', '-', $value->subject->supplier_type) == 'App-Models-Commercial-Setup-InsuranceCompanyName'){
            $name = optional(optional($value->subject)->supplier)->company_name;
        }elseif(str_replace('\\', '-', $value->subject->supplier_type) == 'App-Models-Commercial-Setup-CnfAgent'){
            $name = optional(optional($value->subject)->supplier)->agent_name;
        }elseif(str_replace('\\', '-', $value->subject->supplier_type) == 'App-Models-Merch-SubContractSupplier'){
            $name = optional(optional($value->subject)->supplier)->sup_name;
        }else{
            $name = $value->subject->supplier_name;
        }
        return $name;
    }

    public function billRecieve(Request $request, $id)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $approval = MrCommonApproval::with('process_details')->findOrFail($id);
            if($approval->status == 0)
            {
                $billReceive = BillReceive::with('bill','subject','tr_bill_type', 'vehicle_no', 'invoice')->findOrFail($approval->subject_id);
                //dd($billReceive);
                $approval->update([
                    'comment' => $request->comment ?? '',
                    'status' => $request->status == BillReceive::STATUS_SENT_TO_FINANCE ? MrCommonApproval::STATUS_APPROVED : 2,
                    'causer_id' =>  auth()->user()->id,
                    'updated_by' => auth()->user()->id
                ]);
                if($billReceive->bill->approval_process_id == 11) {
                    $getProcess = BillReceive::getCFBillProcess();
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                } elseif($billReceive->bill->approval_process_id == 15) {
                    $getProcess = MrSampleCourier::getCourierDocumentProcess();
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                } elseif($billReceive->tt_rtgs == 2 && $billReceive->bill->approval_process_id == 12) {
                    $getProcess = BillReceive::getTTProcess();
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                } else {
                    $getProcess = BillReceive::getBillProcess();
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                }
                
                $approvalProcessKeys = array_keys($approvalProcess->toArray());
                // dd($approvalProcessKeys);
                $bill_status = $request->status;
                if($approval->status == MrCommonApproval::STATUS_APPROVED) {
                    $finalFlag = 0;
                    if(!isset($approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1])) {
                        $finalFlag = 1;
                    }
                    $flag = 1;

                    if($finalFlag == 0) {
                        $notification_data = [];

                        $current_permission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)];
                        $current_process = $approvalProcess[$current_permission];
                        // dd($current_process);

                        if(auth()->user()->canany(['Cost and Freight Bill Audit Head','Bill Approval Audit Head','TT RTGS Audit Head','TT Audit Head'])) {
                            $bl_status = "";
                            //if(in_array($approval['process_details']['permission'],['Cost and Freight Bill Audit','Bill Approval Audit','TT RTGS Audit','TT Audit Head'])) {
                                if($current_process->max_amount > 0) {
                                    if(($billReceive->currency == 2 && $billReceive->amount > $current_process->max_amount) || ($billReceive->root_currency == 1 && $billReceive->usd_amount > $current_process->max_amount)){
                                        $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                                        $nextProcess = $approvalProcess[$nextPermission];
                                        $billReceive->status = 52;
                                    } else {
                                        $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+2];
                                        $nextProcess = $approvalProcess[$nextPermission];
                                        if(auth()->user()->canany(['Cost and Freight Bill Audit Head','Bill Approval Audit Head'])) {
                                            $billReceive->status = 7;
                                        } else if(auth()->user()->canany(['TT RTGS Audit Head','TT Audit Head'])) {
                                            $billReceive->status = 9;
                                        }
                                    }
                                }

                                $bl_status = $billReceive->status;
                                // dd($billReceive->status, $billReceive->tt_rtgs);
                                // dd($current_process->max_amount, $billReceive->currency, $billReceive->amount, $billReceive->root_currency, $billReceive->usd_amount, $billReceive->status);

                                if($billReceive->tt_rtgs == 2){
                                    if($current_process->max_amount > 0) {

                                    } else {
                                        $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+2];
                                        $nextProcess = $approvalProcess[$nextPermission];
                                        $billReceive->status = 9;
                                    }

                                    $notification_data['url'] = url('/accounting/bill-tracking-approval');
                                    $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";
                                    $comment = 'Approved And Sent For Settlement';
                                } else {
                                    if(in_array($approval['process_details']['permission'],['Cost and Freight Bill Audit','Bill Approval Audit','TT RTGS Audit'])) {
                                        $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+3];
                                        $nextProcess = $approvalProcess[$nextPermission];
                                    } elseif(in_array($approval['process_details']['permission'],['Cost and Freight Bill Audit Head','Bill Approval Audit Head','Courier Document Audit'])) {
                                        $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+2];
                                        $nextProcess = $approvalProcess[$nextPermission];
                                    }
                                    $billReceive->status = $bl_status ? $bl_status : BillReceive::STATUS_SENT_TO_FINANCE;
                                    $notification_data['url'] = url('/accounting/service-bill-adjustment');
                                    $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";
                                    $comment = 'Approved And Sent For Finance Approval';    
                                }

                                // dd($billReceive->status);

                                // $current_permission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)];
                                // $current_process = $approvalProcess[$current_permission];
                                // if($billReceive->tt_rtgs == 2){
                                //     if($current_process->max_amount > 0) {
                                //         if(($billReceive->currency == 1 && $billReceive->amount > $current_process->max_amount) || ($billReceive->root_currency == 1 && $billReceive->usd_amount > $current_process->max_amount)){
                                //             $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                                //             $nextProcess = $approvalProcess[$nextPermission];
                                //             $billReceive->status = 52;
                                //         } else {
                                //             $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+2];
                                //             $nextProcess = $approvalProcess[$nextPermission];
                                //             $billReceive->status = 9;
                                //         }
                                //     } else {
                                //         $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+2];
                                //         $nextProcess = $approvalProcess[$nextPermission];
                                //         $billReceive->status = 9;
                                //     }

                                //     $notification_data['url'] = url('/accounting/bill-tracking-approval');
                                //     $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";
                                //     $comment = 'Approved And Sent For Settlement';
                                // }  else {
                                //     $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+2];
                                //     $nextProcess = $approvalProcess[$nextPermission];
                                //     $billReceive->status = BillReceive::STATUS_SENT_TO_FINANCE;

                                //     $notification_data['url'] = url('/accounting/service-bill-adjustment');
                                //     $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";
                                //     $comment = 'Approved And Sent For Finance Approval';
                                // }
                            // } elseif(in_array($approval['process_details']['permission'],['Cost and Freight Bill Audit Head','Bill Approval Audit Head','Courier Document Audit','TT Audit Head'])) {
                            //     $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                            //     $nextProcess = $approvalProcess[$nextPermission];
                            //     $billReceive->status = auth()->user()->canany(['TT Audit Head']) ?  9 : BillReceive::STATUS_SENT_TO_FINANCE;

                            //     $notification_data['url'] = url('/accounting/service-bill-adjustment');
                            //     $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";
                            //     $comment = 'Approved And Sent For Finance Approval';
                            // }
                        } else {
                            $current_permission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)];
                            $current_process = $approvalProcess[$current_permission];
                            if($billReceive->tt_rtgs <> 2 && $current_process->max_amount > 0) {
                                if($billReceive->currency == 1 && $billReceive->amount > 110) { //USD
                                    $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                                    $nextProcess = $approvalProcess[$nextPermission];
                                    $billReceive->status = 13;
                                    $notification_data['url'] = url('/bill-audit');
                                    $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for audit. Bill Invoice No. $billReceive->invoice_no";
                                    $comment = 'Audit Reviewer Approved And Sent For Audit Head Approval';
                                } elseif($billReceive->amount > $current_process->max_amount) {
                                    $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                                    $nextProcess = $approvalProcess[$nextPermission];
                                    $billReceive->status = 13;
                                    $notification_data['url'] = url('/bill-audit');
                                    $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for audit. Bill Invoice No. $billReceive->invoice_no";
                                    $comment = 'Audit Reviewer Approved And Sent For Audit Head Approval';
                                } else {
                                    $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+3];
                                    $nextProcess = $approvalProcess[$nextPermission];
                                    $billReceive->status = 7;
                                    $notification_data['url'] = url('/accounting/service-bill-adjustment');
                                    $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";
                                    $comment = 'Approved And Sent For Finance Approval';
                                }
                            } else {
                                if($billReceive->tt_rtgs == 2){
                                    $p_key = 1;
                                    $b_status = 13;
                                    $notification_data['url'] = url('/bill-audit');
                                    $comment = 'Audit Reviewer Approved And Sent For Audit Head Approval';
                                } else {
                                    $p_key = 2;
                                    $b_status = 7;
                                    $notification_data['url'] = url('/accounting/service-bill-adjustment');
                                    $comment = 'Approved And Sent For Finance Approval';
                                }

                                $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+$p_key];
                                $nextProcess = $approvalProcess[$nextPermission];
                                $billReceive->status = $b_status;
                                $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";
                            }
                        }

                        // dd($nextPermission, $billReceive->status);
                        $approve_data_exist = !MrCommonApproval::where('approval_name',$approval->approval_name)
                        ->where('permission',$nextProcess['permission'])
                        ->where('status',0)
                        ->where('subject_id',$billReceive->id)->exists();

                        if($request->invoice_no && $billReceive->invoice_no != $request->invoice_no){
                            $billReceive->invoice_no = $request->invoice_no;
                        }

                        // dd($billReceive->status);
                        
                        $billReceive->update();
                        $users =  User::permission($nextProcess['permission'])->get();

                        if($users->isEmpty()){
                            $flag = 0;
                        }
                        if($flag == 0){
                            $data['message'] = 'No approval person found!';
                            return response()->json($data);
                        }

                        if($nextProcess != null && $approve_data_exist)
                        {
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
                                'receive_status' => $bill_status,
                                'comment' => isset($request->comment) ? $request->comment : ($request->status == BillReceive::STATUS_SENT_TO_FINANCE ? $comment : 'Rejected By Audit'),
                                'date' => date('Y-m-d'),
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s'),
                                'notified_id' => $approval['notified_id']
                            ]);
                            if($billReceive->status == BillReceive::STATUS_SENT_TO_FINANCE && $billReceive->bill_receive_type == 13)
                            {
                                BTBChildInsurance::where('bill_rcv_id',$id)->update(['audit_status'=>1]);
                            }

                            // dd($billReceive->status, BillReceive::STATUS_SENT_TO_FINANCE);
                            if($billReceive->status == BillReceive::STATUS_SENT_TO_FINANCE )
                            {
                                // dd(2);
                                // dd($billReceive->subject->type);
                                if (in_array($billReceive->bill_receive_type,[22, 23])) {
                                    if($billReceive->subject->type == 'Internal' || $billReceive->bill_receive_type == 23) {
                                        $journal = $this->billTrackingService->cnf_import_expense_journal($billReceive);
                                        if($journal['status'] == false)
                                        {
                                            $data['type'] = 'error';
                                            $data['message'] = $journal['message'];
                                            DB::rollback();
                                            return response()->json($data);
                                        }
                                    } else {
                                        $not_payable_bill_types = [BillType::BILL_TYPE_TRANSPORT, BillType::BILL_TYPE_SERVICE_N_SUPPORT];
                                        $entry_cq = Entry::where('subject_id', $billReceive->id)->where('subject_type', 'Bill Payable');
                                        if(!$entry_cq->exists() && !in_array($billReceive->bill_receive_type, $not_payable_bill_types)){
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
                                } else {
                                    if($billReceive->supplier_id)
                                    {
                                        if($billReceive->bill_receive_type == 115) //Sample Courier Document
                                        {
                                            $mbm_bt = DB::table('mbm_bt.bill_type')->find($billReceive->bill_receive_type);

                                            $crr_name = '';
                                            $payable_acc = 181;
                                            $suptype = 4;
                                            if($billReceive->suptype == 4){
                                                $courier = ShippingCompany::find($billReceive->supplier_id);
                                                $crr_name = $courier->short_name;
                                                $payable_acc = $courier->payable_account_id;
                                            } else if($billReceive->suptype == 5){
                                                $courier = ExportForwarder::find($billReceive->supplier_id);
                                                $crr_name = $courier->name;
                                                $payable_acc = $courier->payable_account_id;
                                                $suptype = 5;
                                            }
                                            
                                            //payable journal
                                            $json_data = (object)[
                                                'source_point' => 'Courier Bill',
                                                'show_json_data' => 1,
                                                'details' => [
                                                    ['key'=> 'Courier','value'=> $crr_name],
                                                    ['key'=> 'Invoice Number','value'=> $billReceive->invoice_no],
                                                    ['key'=> 'Amount','value'=> $billReceive->amount],
                                                    ['key'=> 'Date','value'=> $billReceive->bill_of_date]
                                                ],
                                                'subject_id' => $billReceive->id,
                                                'subject_type' => 'Bill Payable',
                                                'unit_id' => $billReceive->unit_id
                                            ];

                                            $item_data = [];
                                            array_push($item_data, [
                                                'cost_centre_id' => $billReceive->cost_center,
                                                'chart_of_account_id' => $mbm_bt->coa_id,
                                                'debit' => $billReceive->amount,
                                                'credit' => 0,
                                                'narration' => "Courier Bill Payable :: Courier - ". $crr_name,
                                                'type' => 'courier-bill-payable',
                                                'source' => $billReceive->id,
                                            ]);
                                            array_push($item_data, [
                                                'cost_centre_id' => $billReceive->cost_center,
                                                'chart_of_account_id' => $payable_acc,
                                                'debit' => 0,
                                                'credit' => $billReceive->amount,
                                                'narration' => "Courier Bill :: Courier - ". $crr_name,
                                                'type' => 'courier-bill-payable',
                                                'source' => $billReceive->id,
                                            ]);

                                            $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'COURIER BILL', $item_data, 135, 0, 0, 0, '', $json_data);
                                            // dd($journal);
                                            if($journal['success'] == true){
                                                $supplier_ledger = (object) [
                                                    'supplier_id' => $billReceive->supplier_id,
                                                    'date' => date('Y-m-d'),
                                                    'debit' => 0,
                                                    'credit' => $billReceive->amount,
                                                    'payment_type' => 'bank-transfer',
                                                    'payment_details' => 'Invoice No: '. $billReceive->invoice_no.' '. $billReceive->bill->bill_type.' Bill Payable',
                                                    'notes' => "Courier Bill (".$billReceive->invoice_no.") Payable :: Courier - ". $crr_name,
                                                    'bank_account_id' => 0,
                                                    'supplier_payment_id' => 0,
                                                    'exchange_rate_id' =>  $journal['entry']->exchange_rate_id,
                                                    'supplier_type'=> $suptype,
                                                    'entry_id' => $journal['entry']->id
                                                ];
                                                // dd($supplier_ledger);
                                                $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger, $suptype, $payable_acc);
                                                if($supplier_ledger_data){
                                                    BillReceive::where('id', $billReceive->id)->update([
                                                        'status' => 9,
                                                        'audit_date' => now(),
                                                        'audited_by' => auth()->user()->id,
                                                        'audit_entry_id' => $journal['entry']->id
                                                    ]);
                                                } else {
                                                    $data['type'] = 'error';
                                                    $data['message'] = 'Unable to create Supplier Ledger. L854';
                                                    DB::rollback();
                                                    return response()->json($data);
                                                }
                                            } else {
                                                $data['type'] = 'error';
                                                $data['message'] = $journal['message'];
                                                DB::rollback();
                                                return response()->json($data);
                                            }
                                        } else {
                                            if(str_replace('\\', '-', $billReceive->supplier_type) == 'App-Models-Transport-TrVehicle')
                                            {
                                                $journal = $this->billTrackingService->payable_create_journal($billReceive);
                                                if($journal['status'] == false)
                                                {
                                                    $data['type'] = 'error';
                                                    $data['message'] = $journal['message'];
                                                    DB::rollback();
                                                    return response()->json($data);
                                                }
                                            }else{
                                                $not_payable_bill_types = [BillType::BILL_TYPE_TRANSPORT,BillType::BILL_TYPE_SERVICE_N_SUPPORT, 94];
                                                $entry_cq = Entry::where('subject_id', $billReceive->id)->where('subject_type', 'Bill Payable');
                                                if(!$entry_cq->exists() && !in_array($billReceive->bill_receive_type, $not_payable_bill_types)){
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
                                        }
                                    }
                                }
                            }
                            // dd(3);
                            Cache::forget('typewise_approval_count');
                        }
                    }
                } else {
                    $billReceive->status = BillReceive::STATUS_AUDIT_REJECTED;
                    if($request->invoice_no && $billReceive->invoice_no != $request->invoice_no){
                        $billReceive->invoice_no = $request->invoice_no;
                    }
                    $billReceive->update();
                    BillReceiveHistory::create([
                        'bill_recieve_id' =>  $billReceive->id,
                        'status' => 2,
                        'receive_status' => BillReceive::STATUS_AUDIT_REJECTED,
                        'comment' => isset($request->comment) ? $request->comment : 'Rejected By Audit',
                        'date' => date('Y-m-d'),
                        'created_by' => auth()->user()->id,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                    // dd(5);
                }

                // dd($billReceive->status);
                if(in_array($billReceive->status,[BillReceive::STATUS_SENT_TO_FINANCE, 9, 13, 52])) {
                    $data['type'] = 'success';
                    $data['message'] = "Approved";
                } else {
                    $data['message'] = "Rejected";
                    $remove_journal = $this->billTrackingService->remove_previous_journal($billReceive);
                    if($remove_journal['status'] == 'error') {
                        DB::rollback();
                        $data['message'] = $remove_journal['message'];
                        return response()->json($data);
                    }
                }
            } else {
                $causer = User::find($approval->causer_id);
                $data['message'] = 'Bill already '.($approval->status == 1 ? 'approved by' : 'rejected by').' '.$causer->name.'. Please click refresh button.';
            }
            // DB::rollback();
            // dd('---');
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);

    }




}
