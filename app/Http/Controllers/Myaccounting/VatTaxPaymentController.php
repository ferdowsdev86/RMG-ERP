<?php
namespace App\Http\Controllers\Myaccounting;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\Suppliers;
use App\Http\Controllers\Controller;
use App\Models\Inventory\MrSupplier;
use App\Models\Transport\TrSupplier;
use App\Models\PmsModels\BillingMaster;
use App\Models\BillTracking\BillReceive;
use App\Services\Finance\FinanceService;
use App\Models\Commercial\Setup\CnfAgent;
use App\Models\PmsModels\SupplierLedgers;
use App\Models\Commercial\InsuranceCompany;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\PmsModels\Accounts\ChequeBookPage;
use App\Models\PmsModels\Accounts\ChequeRegister;
use App\Models\Merch\SubContractSupplier;
use App\Models\PmsModels\FCLCustomer;
use App\Models\PmsModels\Utilities;
use App\Models\PmsModels\OfficeFactoryRentSupplier;
use App\Models\PmsModels\LicenseRenewalSupplier;
use App\Models\Commercial\MrBuyer;
use App\Models\PmsModels\Accounts\EntryItem;

class VatTaxPaymentController extends Controller
{
    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
    }
    public function index()
    {
        if(auth()->user()->canany(['Vat & Tax']))
        {
            $data = [];
            $data['bank_accounts'] = collect(BankAccount::with([
                'currency','unit','chequeBooks.pages'
            ])
            ->whereHas('chequeBooks.pages')
            ->orderBy('id','desc')
            ->get())->map(function($q){
                $cheque_book_pages = collect($q->chequeBooks)->map(function($c){
                    return collect($c->pages)->whereNull('entry_id')->count();
                })->sum();
                return (Object)[
                    'id' => $q->id,
                    'name' => $q->bank_name.' ('.$q->number.') ['.$q->unit->hr_unit_short_name.'] [Cheque Book Pages: '.$cheque_book_pages.']'
                ];
            })->values();
            $data['cost_centers'] = unitWiseCostCenters(0,'no');
            $data['units'] = DB::table('hr_unit')->select('hr_unit_short_name','hr_unit_id')->get();
            $data['cash_ledgers'] = get_cash_ledgers();
            return view('accounting.backend.pages.vat-tax.index', compact('data'));
        }else{
            return $this->backWithError('Don\'t have permission to access this page!');
        }
    }

    public function paymentData(Request $request)
    {
        $bills = [];
        $units = DB::table('hr_unit')->pluck('hr_unit_short_name','hr_unit_id')->toArray();
        // $costCenters = collect(DB::table('pms.cost_centres')->select('id','hr_unit_id','hr_department_id')->get())->groupBy('hr_unit_id')->map(function($q){
        //     return collect($q)->pluck('id','hr_department_id')->all();
        // })->all();

        if(empty($request->bill_type) || $request->bill_type == 1)
        {
            $purchase_bills = BillingMaster::with('purchase_order','supplier')
            ->when($request->type == 1,function($q){
                $q->where('vat_amount','>',0)->where('vat_payment_status','<>',1);
            })
            ->when($request->type == 2,function($q){
                $q->where('tax_amount','>',0)->where('tax_payment_status','<>',1);
            })
            ->when($request->bill_no,function($q) use ($request){
                $q->where('bill_no','LIKE',"%".$request->bill_no."%");
            })
            ->when($request->supplier_id,function($q) use ($request){
                $q->where('supplier_id',$request->supplier_id);
            })
            ->when($request->unit_id,function($q) use ($request){
                $q->whereHas('purchase_order',function($p) use ($request){
                    $p->where('hr_unit_id',$request->unit_id);
                });
            })
            ->get();
            if(!$purchase_bills->isEmpty())
            {
                foreach ($purchase_bills as $bill) {
                    $bills[] = (Object)[
                        'key' => 'PB#'.$bill->id,
                        // 'cost_center_id' => $bill->purchase_order->cost_centre_id,
                        'unit_id' => $bill->purchase_order->hr_unit_id,
                        'unit_name' => $units[$bill->purchase_order->hr_unit_id] ?? null,
                        'bill_id' => $bill->id,
                        'bill_no' => $bill->bill_no,
                        'bill_date' => $bill->bill_date,
                        'bill_amount' => $bill->bill_amount,
                        'bill_type' => 'Purchase Bill',
                        'supplier'  => $bill->supplier->name,
                        'supplier_id'  => $bill->supplier_id,
                        'supplier_type'  => 2,
                        'po_no' => $bill->purchase_order->reference_no,
                        'bill_amount' => $bill->bill_amount,
                        'payable_amount' => $request->type == 1 ? $bill->vat_amount : $bill->tax_amount
                    ];
                }
            }
        }
        if(empty($request->bill_type) || $request->bill_type == 2)
        {
            $service_bills = BillReceive::with('bill','supplier')
            ->when($request->type == 1,function($q){
                $q->where('vat_amount','>',0)->where('vat_payment_status','<>',1);
            })
            ->when($request->type == 2,function($q){
                $q->where('tax_amount','>',0)->where('tax_payment_status','<>',1);
            })
            ->when($request->bill_no,function($q) use ($request){
                $q->where('invoice_no','LIKE',"%".$request->bill_no."%");
            })
            ->when($request->unit_id,function($q) use ($request){
                $q->where('unit_id',$request->unit_id);
            })
            ->when($request->supplier_id && $request->supplier_type,function($q) use ($request){
                $q->where('supplier_id',$request->supplier_id)->where('supplier_type',$this->supplierNameSpace($request->supplier_type));
            })
            ->get();

            if(!$service_bills->isEmpty())
            {
                foreach ($service_bills as $bill) {
                    $bills[] = (Object)[
                        'key' => 'SB#'.$bill->id,
                        // 'cost_center_id' => $costCenters[$bill->unit_id][$bill->department_id],
                        'unit_id' => $bill->unit_id,
                        'unit_name' => $units[$bill->unit_id] ?? null,
                        'bill_id' => $bill->id,
                        'bill_no' => $bill->invoice_no,
                        'bill_date' => $bill->bill_of_date,
                        'bill_amount' => $bill->amount,
                        'bill_type' => $bill->bill->bill_type,
                        'supplier'  => $this->supplier($bill),
                        'supplier_id'  => $bill->supplier_id,
                        'supplier_type'  => $this->supplierType($bill),
                        'po_no' => null,
                        'bill_amount' => $bill->amount,
                        'payable_amount' => $request->type == 1 ? $bill->vat_amount : $bill->tax_amount
                    ];
                }
            }
        }
        return response()->json($bills);
    }

    protected function supplier($bill)
    {
        $type = $bill->supplier_type ? preg_replace('/\\\\/', '-', $bill->supplier_type) : 'Default';
        switch ($type) {
            case 'App-Models-Merch-Supplier':
                return optional($bill->supplier)->sup_name;
            case 'App-Models-Transport-TrSupplier':
                return optional($bill->supplier)->name;
            case 'App-Models-Transport-TrVehicle':
                return optional($bill->supplier)->vehicle_no;
            case 'App-Models-Commercial-Setup-ShippingCompany':
                return optional($bill->supplier)->ship_company_name;
            case 'App-Models-Commercial-Setup-ExportForwarder':
                return optional($bill->supplier)->name;
            case 'App-Models-Commercial-Setup-InsuranceCompanyName':
                return optional($bill->supplier)->company_name;
            case 'App-Models-Commercial-Setup-CnfAgent':
                return optional($bill->supplier)->agent_name;
            case 'App-Models-PmsModels-Suppliers':
                return optional($bill->supplier)->name;
            default:
                return $bill->supplier_name;
        }
    }

    protected function supplierType($bill)
    {
        $type = $bill->supplier_type ? preg_replace('/\\\\/', '-', $bill->supplier_type) : 'Default';
        switch ($type) {
            case 'App-Models-Merch-Supplier':
                return 1;
            case 'App-Models-PmsModels-Suppliers':
                return 2;
            case 'App-Models-Transport-TrSupplier':
                return 3;
            case 'App-Models-Commercial-Setup-ShippingCompany':
                return 4;
            case 'App-Models-Commercial-Setup-ExportForwarder':
                return 5;
            case 'App-Models-Commercial-Setup-InsuranceCompanyName':
                return 6;
            case 'App-Models-Transport-TrVehicle':
                return 7;
            case 'App-Models-Commercial-Setup-CnfAgent':
                return 8;
        }
    }

    protected function supplierNameSpace($type)
    {
        switch ($type) {
            case 1:
                return 'App\Models\Merch\Supplier';
            case 2:
                return 'App\Models\PmsModels\Suppliers';
            case 3:
                return 'App\Models\Transport\TrSupplier';
            case 4:
                return 'App\Models\Commercial\Setup\ShippingCompany';
            case 5:
                return 'App\Models\Commercial\Setup\ExportForwarder';
            case 6:
                return 'App\Models\Commercial\Setup\InsuranceCompanyName';
            case 7:
                return 'App\Models\Transport\TrVehicle';
            case 8:
                return 'App\Models\Commercial\Setup\CnfAgent';
        }
    }

    public function store(Request $request)
    {
        //dd($request->all());
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $multi_unit_exist = collect($request->bills)->pluck('unit_id')->unique()->count() > 1 ? true  : false;
            if($multi_unit_exist)
            {
                $data['message'] = "Multiple unit payment not possbile!";
                return response()->json($data);
            }
            $purchaseBills = collect($request->bills)->where('bill_type','Purchase Bill')->pluck('bill_id')->all();
            $serviceBills  = collect($request->bills)->where('bill_type','<>','Purchase Bill')->pluck('bill_id')->all();
            if(count($purchaseBills) > 0)
            {
                $request->type == 1 ? BillingMaster::whereIn('id',$purchaseBills)->update(['vat_payment_status' => 1]) : BillingMaster::whereIn('id',$purchaseBills)->update(['tax_payment_status' => 1]);
            }
            if(count($serviceBills) > 0)
            {
                $request->type == 1 ? BillReceive::whereIn('id',$serviceBills)->update(['vat_payment_status' => 1]) : BillReceive::whereIn('id',$serviceBills)->update(['tax_payment_status' => 1]);
            }
            $cost_center_id = $request->cost_center_id;
            $accountDefaultSettings = accountDefaultSettings();
            $debit_account = $request->type == 1 ? $accountDefaultSettings['vat_payable'] : $accountDefaultSettings['tax_payable'];
            if($request->payment_type == 1){
                $credit_account = $request->cash_ledger; //$accountDefaultSettings['cash_in_hand_account'];
            }else{
                $bankAccount = BankAccount::find($request->bank_account_id);
                $credit_account = $bankAccount->chart_of_account_id ? $bankAccount->chart_of_account_id : $accountDefaultSettings['bank_account'];
            }
            $json_data = (object)[
                'source_point' => 'SUPPLIER PAYMENT',
                'show_json_data' => 1,
                'details' => [
                    ['key'=> 'BILL NO.','value'=> implode(', ',collect($request->bills)->pluck('bill_no')->unique()->filter()->all())],
                    ['key'=> 'PO NO.','value'=> implode(', ',collect($request->bills)->pluck('po_no')->unique()->filter()->all())],
                    ['key'=> 'AMOUNT','value'=> 'BDT '.number_format($request->total_amount,2,'.',',')],
                    ['key'=> 'DATE','value'=> date('d-M-Y',strtotime($request->date))],
                ],
                'subject_id' => null,
                'subject_type' => $request->type == 1 ? 'vat-payment' : 'tax-payment'
            ];
            $items = [
                [
                    'cost_centre_id' => $cost_center_id,
                    'chart_of_account_id' => $debit_account,
                    'debit' => $request->total_amount,
                    'credit' => 0,
                    'narration' => ($request->type == 1 ? 'Vat' : 'Tax').' Payment :: Debit',
                    'type' => $request->type == 1 ? 'vat-payment' : 'tax-payment',
                    'source' => null
                ],
                [
                    'cost_centre_id' => $cost_center_id,
                    'chart_of_account_id' => $credit_account,
                    'debit' => 0,
                    'credit' => $request->total_amount,
                    'narration' => ($request->payment_type == 1 ? 'Cash' : 'Bank').' Payment :: Credit',
                    'type' => $request->type == 1 ? 'vat-payment' : 'tax-payment',
                    'source' => null
                ]
            ];
            $rate = getExchangeRates(1, date('Y-m-d'), date('H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            $journal = saveLedgerEntries(4, $request->date, 1, '', ($request->type == 1 ? 'Vat Payment' : 'Tax Payment'), $items,  $exchangeRateId, 0, 0, 0, getCostCentreCompany($cost_center_id),$json_data);
            if($journal['success'] == true)
            {
                if($request->payment_type == 2)
                {

                    // $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
                    //             ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
                    //             ->where('cb.bank_account_id',$request->bank_account_id)
                    //             ->where(function($q){
                    //                 $q->whereNull('cbp.entry_id')
                    //                 ->where('cbp.is_damaged','<>',1);
                    //             })
                    //             ->where('cb.status',1)
                    //             ->select('cbp.id')
                    //             ->orderBy('cbp.id','asc')
                    //             ->first();

                    $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
                    ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
                    ->leftJoin('pms.cheque_registers as cr','cbp.id','cr.cheque_book_page_id')
                    ->where('cb.bank_account_id',$request->bank_account_id)
                    ->where('cbp.is_damaged','<>',1)
                    ->whereNull('cr.id')
                    ->select('cbp.*')
                    ->orderBy('cbp.id','asc')
                    ->first();
                    if($cheque_book_page)
                    {
                        $cheque_register = ChequeRegister::create([
                            'bank_account_id' => $request->bank_account_id,
                            'entry_id' =>  $journal['entry']->id,
                            'supplier_ledger_id' => null,
                            'cheque_number' => null,
                            'cheque_date' => $request->date,
                            'source' => 'payment',
                            'type' => 'cash',
                            'debit_credit' => 'C',
                            'amount' => $request->total_amount,
                            'narration' => $request->type == 1 ? 'Vat Payment' : 'Tax Payment',
                            'cheque_book_page_id' => $cheque_book_page->id,
                            'subject_type' => null,
                            'subject_id' => null,
                        ]);
                        if($cheque_register)
                        {
                            ChequeBookPage::find($cheque_book_page->id)->update(['entry_id'=>$journal['entry']->id]);
                        }else{
                            DB::rollBack();
                            $data['message'] = 'Failed to register cheque book';
                            return response()->json($data);
                        }
                    }else{
                        DB::rollBack();
                        $data['message'] = 'No cheque book page available for this bank. Please add a new cheque book.';
                        return response()->json($data);
                    }
                }
                foreach ($request->bills as $bill)
                {
                    if($bill['supplier_id'])
                    {
                        $coa_id = '';
                        $entry_id = $journal['entry']->id;
                        $debit = $bill['payable_amount'];
                        if($entry_id){
                            $items = EntryItem::whereEntryId($entry_id);
                            if($debit > 0){
                                $items = $items->where('amount', $debit)->where('debit_credit', 'D');
                            }

                            $items = $items->first();
                            $coa_id = $items ? $items->chart_of_account_id : '';
                        }

                        $supplier_ledger = SupplierLedgers::updateOrCreate([
                            'supplier_id' => $bill['supplier_id'],
                            'supplier_payment_id' => $bill['bill_id'],
                            'debit' => $debit,
                            'entry_id' => $entry_id,
                        ],[
                            'supplier_id' => $bill['supplier_id'],
                            'supplier_payment_id' => $bill['bill_id'],
                            'date' => $request->date,
                            'exchange_rate_id' => $exchangeRateId,
                            'opening_balance' => 0,
                            'debit' => $debit,
                            'credit' => 0,
                            'closing_balance' => 0,
                            'payment_type' => $request->payment_typ == 1 ? 'cash' : 'cheque',
                            'payment_details' => $request->type == 1 ? 'Vat Payment' : 'Tax Payment',
                            'notes' => $bill['bill_type'].$request->type == 1 ? ' Vat Payment' : ' Tax Payment',
                            'bank_account_id' => $request->bank_account_id ?? 0,
                            'supplier_type' => $bill['supplier_type'],
                            'entry_id' => $entry_id,
                            'created_by' => auth()->user()->id,
                            'created_at' => date('Y-m-d H:i:s'),
                            'coa_id' => $coa_id
                        ]);
                        if(!$supplier_ledger)
                        {
                            DB::rollback();
                            $data['message'] = 'Failed to create supplier ledger';
                            return response()->json($data);
                        }
                    }
                }
                DB::commit();
                $data['entry'] = $journal['entry'];
                $data['status'] = 'success';
                $data['message'] = 'Payment data has been saved successfully';
            }else{
                DB::rollback();
                $data['message'] = 'Failed to create journal';
                return response()->json($data);
            }
        } catch (\Throwable $th) {
            DB::rollback();;
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function supplierList()
    {
        //1=Merchandise Supplier,2=PMS Supplier,3=Transport Supplier,4=Shipping Company,5=Export Forwarder,6=Insurance Company,7=Transport Vehicle,8=CnfAgent,9=Buyer,10=Sub Contract,11=FCL Supplier,12=Utilities,13=Office & Factory Rent Suppliers,14=Receivable Local Supplier,15=License Renewal Suppliers

        $merch_supplier = MrSupplier::select('sup_id as id', 'sup_name as name', 'status')->selectRaw("'Merchandise Supplier' AS supplier_type")->get()->toArray();
        $pms_suppliers = Suppliers::select('id', 'name', 'status')->selectRaw("'PMS Supplier' AS supplier_type")->get()->toArray();
        $transport_supplier = TrSupplier::select('id', 'name', 'status')->selectRaw("'Transport Supplier' AS supplier_type")->get()->toArray();
        $shipping_supplier = ShippingCompany::select('id', 'ship_company_name as name', 'status')->selectRaw("'Shipping Company' AS supplier_type")->get()->toArray();
        $export_forwarder = ExportForwarder::select('id', 'name')->selectRaw("'Export Forwarder' AS supplier_type")->selectRaw("'1' AS status")->get()->toArray();
        $insurance_company = InsuranceCompany::select('id', 'company_name as name', 'status')->selectRaw("'Insurance Company' AS supplier_type")->get()->toArray();
        $cnf_agents = CnfAgent::select('id', 'agent_name as name', 'status')->selectRaw("'C&F Agent' AS supplier_type")->get()->toArray();
        $buyers = MrBuyer::select('b_id as id', 'b_name as name')->selectRaw("'Buyer' AS supplier_type")->selectRaw("'1' AS status")->get()->toArray();
        $sub_contract_suppliers = SubContractSupplier::select('id', 'sup_name as name', 'status')->selectRaw("'Sub Contract' AS supplier_type")->get()->toArray();
        $fcl_customers = FCLCustomer::select('id', 'name')->selectRaw("'FCL Customer/Receivable Local Supplier' AS supplier_type")->selectRaw("'1' AS status")->get()->toArray(); //included supplier type 14
        $utlity_bills = Utilities::select('id', 'name')->selectRaw("'Utilities' AS supplier_type")->selectRaw("'1' AS status")->get()->toArray();
        $office_factory_rent_suppliers = OfficeFactoryRentSupplier::select('id', 'name')->selectRaw("'Office & Factory Rent Suppliers' AS supplier_type")->selectRaw("'1' AS status")->get()->toArray();
        $LicenseRenewalSupplier = LicenseRenewalSupplier::select('id', 'name')->selectRaw("'License Renewal Suppliers' AS supplier_type")->selectRaw("'1' AS status")->get()->toArray();
        
        $counter = 0;
        $data['qry'] = collect(array_merge($pms_suppliers, $merch_supplier, $transport_supplier,$insurance_company,$shipping_supplier,$export_forwarder,$cnf_agents,$buyers,$sub_contract_suppliers,$fcl_customers,$utlity_bills,$office_factory_rent_suppliers,$LicenseRenewalSupplier))
        ->map(function($q) use (&$counter){
            $counter++;
            $q['id'] = $q['id'].'-'.$counter;
            $q['key'] = $counter;
            $q['name'] = trim($q['name']);
            $q['type'] = $q['supplier_type'];
            return $q;
        })->sortBy('name')->values();
        return view('accounting.backend.pages.reports.all-suppliers', $data);
        return response()->json($suppliers);
    }
}
