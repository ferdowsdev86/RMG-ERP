<?php

namespace App\Http\Controllers\Pms\Accounts;

use DB;
use App;
use Auth;
use DataTables;
use Illuminate\Http\Request;
use App\Models\Commercial\MrBuyer;
use App\Models\PmsModels\Suppliers;
use App\Models\Transport\TrVehicle;
use App\Http\Controllers\Controller;
use App\Models\Inventory\MrSupplier;
// use Illuminate\Database\Eloquent\Builder;
use App\Models\Transport\TrSupplier;
use App\Models\Commercial\Setup\CnfAgent;
use App\Models\PmsModels\SupplierLedgers;
use App\Models\PmsModels\SupplierPayment;
use App\Models\Commercial\InsuranceCompany;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\Merch\SubContractSupplier;
use App\Models\PmsModels\FCLCustomer;
use App\Models\PmsModels\Utilities;
use App\Models\PmsModels\OfficeFactoryRentSupplier;
use App\Models\PmsModels\LicenseRenewalSupplier;
use App\Models\BillTracking\BillReceive;

class SupplierLedgerController extends Controller
{
    /**
     * Set global data table headers.
     *
     * @return headerColumns
     */

    // 1=Merchandise Supplier,
    // 2=PMS Supplier,
    // 3=Transport Supplier,
    // 4=Shipping Company,
    // 5=Export Forwarder,
    // 6=Insurance Company,
    // 7=Transport Vehicle,
    // 8=CnfAgent,
    // 9=Buyer,
    // 10=Sub Contract,
    // 11=FCL Supplier,
    // 12=Utilities,
    // 13=Office & Factory Rent Suppliers,
    // 14=Receivable Local Supplier,
    // 15=License Renewal Suppliers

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

    public function headerColumns($value = '')
    {
        $rows =  array(
            ['SL', 'SL'],
            ['supplier', 'supplier', 'text-center'],
            ['date', 'date', 'text-center'],
            ['type', 'type', 'text-center'],
            ['payment_details', 'payment_details', 'text-left'],
            ['notes', 'notes', 'text-left'],
            ['opening_balance', 'opening_balance', 'text-right'],
            ['debit', 'debit', 'text-right'],
            ['credit', 'credit', 'text-right'],
            ['closing_balance', 'closing_balance', 'text-right']
        );
        return $rows;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Suppliers::where('status', 'Active')->whereHas('supplierLedgers', function (Builder $query) {
        //     $query->where('supplier_type', '2');
        // })->select('id', 'name', 'code')->selectRaw("'2' AS supplier_type")->get();

        if(request()->has('check') && isset(request()->check)){
            $qry = DB::table('pms.supplier_ledgers as sl')
            ->join('pms.entries as e', 'e.id', 'sl.entry_id')
            ->select(
                'e.code',
                'sl.supplier_id'
            )
            ->where(function($q){
                $q->whereNull('sl.supplier_type')->orWhere('sl.supplier_type', 0);
            })
            ->limit(5)->latest()->get();
            return $qry;
        }

        try {
            $from_date = request()->has('from_date') && !empty(request()->get('from_date')) ? date("Y-m-d", strtotime(request()->get('from_date'))) : date("Y-m-d", strtotime(date('Y-m-01')));
            $to_date = request()->has('to_date') && !empty(request()->get('to_date')) ? date("Y-m-d", strtotime(request()->get('to_date'))) : date("Y-m-d", strtotime(date('Y-m-t')));
            $coa = request()->has('coa') ? request()->coa : '';
            $supplier_id_and_type = request()->has('supplier_id_and_type') ? request()->get('supplier_id_and_type') : null;
            $supplier_id = explode('_', $supplier_id_and_type)[0] ?? null;
            $supplier_type = explode('_', $supplier_id_and_type)[1] ?? null;
            $supplier_ob = 0;
            if ($supplier_type == "1") {
                $selected_supplier = MrSupplier::select('sup_id as id', 'sup_code as code', 'sup_name as name', 'email', 'phone', 'mobile as mobile_no', 'tin', 'trade', 'bin', 'vat', 'website', 'owner_name', 'owner_nid', 'owner_photo', 'owner_contact as owner_contact_no', 'payable_account_id', 'advance_account_id', 'created_at', 'updated_at', 'terms_conditions as term_condition', 'status', 'created_by', 'updated_by')
                    ->find($supplier_id);
            } elseif ($supplier_type == "3") {
                $selected_supplier = TrSupplier::select('id', 'code', 'name', 'email', 'phone', 'mobile as mobile_no', 'tin_no as tin', 'trade_no as trade', 'owner_name', 'owner_nid', 'owner_mobile as owner_contact_no', 'payable_account_id', 'status')
                    ->find($supplier_id);
            } elseif ($supplier_type == "4") {
                $selected_supplier = ShippingCompany::select('id', DB::raw("null as code"), 'short_name as name','payable_account_id')
                    ->selectRaw("null AS email")
                    ->selectRaw("null AS phone")
                    ->selectRaw("null AS mobile_no")
                    ->selectRaw("null AS tin")
                    ->selectRaw("null AS trade")
                    ->selectRaw("null AS owner_name")
                    ->selectRaw("null AS owner_nid")
                    ->selectRaw("null AS owner_contact_no")
                    ->find($supplier_id);
            } elseif ($supplier_type == "5") {
                $selected_supplier = ExportForwarder::select('id', DB::raw("null as code"), 'name','payable_account_id')
                ->selectRaw("null AS email")
                ->selectRaw("null AS phone")
                ->selectRaw("null AS mobile_no")
                ->selectRaw("null AS tin")
                ->selectRaw("null AS trade")
                ->selectRaw("null AS owner_name")
                ->selectRaw("null AS owner_nid")
                ->selectRaw("null AS owner_contact_no")
                    ->find($supplier_id);
            } elseif ($supplier_type == "6") {
                $selected_supplier = InsuranceCompany::select('id', DB::raw("null as code"), 'company_name as name')
                ->selectRaw("null AS email")
                ->selectRaw("null AS phone")
                ->selectRaw("null AS mobile_no")
                ->selectRaw("null AS tin")
                ->selectRaw("null AS trade")
                ->selectRaw("null AS owner_name")
                ->selectRaw("null AS owner_nid")
                ->selectRaw("null AS owner_contact_no")
                    ->find($supplier_id);
            } elseif ($supplier_type == "7") {
                $selected_supplier = TrVehicle::select('id', DB::raw("null as code"), 'vehicle_no as name')
                ->selectRaw("null AS email")
                ->selectRaw("null AS phone")
                ->selectRaw("null AS mobile_no")
                ->selectRaw("null AS tin")
                ->selectRaw("null AS trade")
                ->selectRaw("null AS owner_name")
                ->selectRaw("null AS owner_nid")
                ->selectRaw("null AS owner_contact_no")
                    ->find($supplier_id);
            } elseif ($supplier_type == "8") {
                $selected_supplier = CnfAgent::select('id', DB::raw("null as code"), 'agent_name as name')
                ->selectRaw("null AS email")
                ->selectRaw("null AS phone")
                ->selectRaw("null AS mobile_no")
                ->selectRaw("null AS tin")
                ->selectRaw("null AS trade")
                ->selectRaw("null AS owner_name")
                ->selectRaw("null AS owner_nid")
                ->selectRaw("null AS owner_contact_no")
                    ->find($supplier_id);
            } elseif ($supplier_type == "9") {
                $selected_supplier = MrBuyer::select('b_id as id', DB::raw("null as code"), 'b_name as name')
                ->selectRaw("null AS email")
                ->selectRaw("null AS phone")
                ->selectRaw("null AS mobile_no")
                ->selectRaw("null AS tin")
                ->selectRaw("null AS trade")
                ->selectRaw("null AS owner_name")
                ->selectRaw("null AS owner_nid")
                ->selectRaw("null AS owner_contact_no")
                    ->where('b_id',$supplier_id)->first();
            } elseif ($supplier_type == "10") {
                $selected_supplier = SubContractSupplier::select('id as id', DB::raw("null as code"), 'sup_name as name')
                ->selectRaw("null AS email")
                ->selectRaw("null AS phone")
                ->selectRaw("null AS mobile_no")
                ->selectRaw("null AS tin")
                ->selectRaw("null AS trade")
                ->selectRaw("null AS owner_name")
                ->selectRaw("null AS owner_nid")
                ->selectRaw("null AS owner_contact_no")
                    ->where('id',$supplier_id)->first();
            } elseif ($supplier_type == "11") {
                $selected_supplier = FCLCustomer::select('id as id', DB::raw("null as code"), 'name', 'opening_balance')
                ->selectRaw("null AS email")
                ->selectRaw("null AS phone")
                ->selectRaw("null AS mobile_no")
                ->selectRaw("null AS tin")
                ->selectRaw("null AS trade")
                ->selectRaw("null AS owner_name")
                ->selectRaw("null AS owner_nid")
                ->selectRaw("null AS owner_contact_no")
                    ->where('id', $supplier_id)->first();
                $supplier_ob = $selected_supplier ? $selected_supplier->opening_balance : 0;
            } elseif ($supplier_type == "12") {
                $selected_supplier = Utilities::select('id as id', DB::raw("meter_no as code"), 'name')
                ->selectRaw("null AS email")
                ->selectRaw("null AS phone")
                ->selectRaw("null AS mobile_no")
                ->selectRaw("null AS tin")
                ->selectRaw("null AS trade")
                ->selectRaw("null AS owner_name")
                ->selectRaw("null AS owner_nid")
                ->selectRaw("null AS owner_contact_no")
                    ->where('id', $supplier_id)->first();
            } elseif ($supplier_type == "13") {
                $selected_supplier = OfficeFactoryRentSupplier::select('id', 'name')
                ->selectRaw("null AS code")
                ->selectRaw("null AS email")
                ->selectRaw("null AS phone")
                ->selectRaw("null AS mobile_no")
                ->selectRaw("null AS tin")
                ->selectRaw("null AS trade")
                ->selectRaw("null AS owner_name")
                ->selectRaw("null AS owner_nid")
                ->selectRaw("null AS owner_contact_no")
                    ->where('id', $supplier_id)->first();
            } elseif ($supplier_type == "15") {
                $selected_supplier = LicenseRenewalSupplier::select('id', 'name')
                ->selectRaw("null AS code")
                ->selectRaw("null AS email")
                ->selectRaw("null AS phone")
                ->selectRaw("null AS mobile_no")
                ->selectRaw("null AS tin")
                ->selectRaw("null AS trade")
                ->selectRaw("null AS owner_name")
                ->selectRaw("null AS owner_nid")
                ->selectRaw("null AS owner_contact_no")
                    ->where('id', $supplier_id)->first();
            } else {
                $selected_supplier = Suppliers::find($supplier_id);
            }

            $merch_supplier = MrSupplier::where('status', 1)->whereHas('supplierLedgers')->select('sup_id as id', 'sup_name as name', 'sup_code as code')->selectRaw("'1' AS supplier_type")->get()->toArray();
            $pms_suppliers = Suppliers::where('status', 'Active')->whereHas('supplierLedgers')->select('id', 'name', 'code')->selectRaw("'2' AS supplier_type")->get()->toArray();            
            $transport_supplier = TrSupplier::where('status', 1)->whereHas('supplierLedgers')->select('id', 'name', 'code')->selectRaw("'3' AS supplier_type")->get()->toArray();
            $shipping_supplier = ShippingCompany::whereHas('supplierLedgers')->select('id', 'short_name as name', DB::raw("null as code"))->selectRaw("'4' AS supplier_type")->get()->toArray();
            $export_forwarder = ExportForwarder::whereHas('supplierLedgers')->select('id', 'name', DB::raw("null as code"))->selectRaw("'5' AS supplier_type")->get()->toArray();
            $insurance_company = InsuranceCompany::whereHas('supplierLedgers')->select('id', 'company_name as name', DB::raw("null as code"))->selectRaw("'6' AS supplier_type")->get()->toArray();
            $vehicles = TrVehicle::whereHas('supplierLedgers')->select('id', 'vehicle_no as name', DB::raw("null as code"))->selectRaw("'7' AS supplier_type")->get()->toArray();
            $cnf_agents = CnfAgent::whereHas('supplierLedgers')->select('id', 'agent_name as name', DB::raw("null as code"))->selectRaw("'8' AS supplier_type")->get()->toArray();
            $buyers = MrBuyer::whereHas('supplierLedgers')->select('b_id as id', 'b_name as name', DB::raw("null as code"))->selectRaw("'9' AS supplier_type")->get()->toArray();
            $sub_contract_suppliers = SubContractSupplier::whereHas('supplierLedgers')->select('id', 'sup_name as name', DB::raw("null as code"))->selectRaw("'10' AS supplier_type")->get()->toArray();
            $fcl_customers = FCLCustomer::select('id', 'name', DB::raw("null as code"))->selectRaw("'11' AS supplier_type")->get()->toArray();
            $utlity_bills = Utilities::whereHas('supplierLedgers')->select('id', 'name', DB::raw("meter_no as code"))->selectRaw("'12' AS supplier_type")->get()->toArray();
            $office_factory_rent_suppliers = OfficeFactoryRentSupplier::whereHas('supplierLedgers')->select('id', 'name', DB::raw("null as code"))->selectRaw("'13' AS supplier_type")->get()->toArray();
            $LicenseRenewalSupplier = LicenseRenewalSupplier::whereHas('supplierLedgers')->select('id', 'name', DB::raw("null as code"))->selectRaw("'15' AS supplier_type")->get()->toArray();
            //return $utlity_bills;
            $suppliers = array_merge($merch_supplier, $pms_suppliers, $transport_supplier,$insurance_company,$shipping_supplier,$export_forwarder,$vehicles,$cnf_agents+$buyers, $sub_contract_suppliers, $fcl_customers, $utlity_bills, $office_factory_rent_suppliers, $LicenseRenewalSupplier);

            $ledgers = SupplierLedgers::with(['entry.entryType'])
            ->where('supplier_id', $supplier_id)->where('supplier_type', $supplier_type);
            if($coa){
                $ledgers = $ledgers->where('coa_id', $coa);
            }

            $ledgers = $ledgers->whereBetween('date', [$from_date, $to_date])
            ->orderBy('date', 'asc')
            ->get();

            $ledgerHeads = SupplierLedgers::with('coa')->select('coa_id')->where('coa_id', '>', 0)->groupBy('coa_id')->get();
            //return $ledgerHeads;
            $ledger_balance = SupplierLedgers::where('supplier_id', $supplier_id)->where('supplier_type', $supplier_type)->whereDate('date', '<', $from_date);

            if($coa){
                $ledger_balance = $ledger_balance->where('coa_id', $coa);
            }

            $supplier_ob = $ledger_balance->sum('debit') - $ledger_balance->sum('credit') + $supplier_ob;
            //return $ledgers;
            $arr = [];
            $total_debit = $total_credit = $cb = 0;
            foreach($ledgers as $k => $ledger){
                $total_debit += $ledger->debit;
                $total_credit += $ledger->credit;                
                if($k == 0){
                    $cb = $supplier_ob + $ledger->debit - $ledger->credit;
                } else {
                    $cb += $ledger->debit - $ledger->credit;
                }
                $arr[] = (object) [
                    'date' => $ledger->date,
                    'debit' => $ledger->debit,
                    'credit' => $ledger->credit,
                    'entry_id' => $ledger->entry_id,
                    'notes' => $ledger->notes,
                    'code' => $ledger->entry ? $ledger->entry->code : '',
                    'subject_type' => $ledger->entry ? $ledger->entry->subject_type : '',
                    'json_details' => $ledger->entry ? $ledger->entry->json_details : '',                    
                    'entry_type' => isset($ledger->entry->entryType) ? $ledger->entry->entryType->name : '',
                    'cb' => $cb
                ];
            }

            //return $arr;
            $closing_balance = $supplier_ob + $total_debit - $total_credit;
            $data = [
                'title' => 'Supplier Ledger',
                'from_date' => $from_date,
                'to_date' => $to_date,
                'coa' => $coa,
                // 'supplier_id' => $supplier_id,
                'supplier_id_and_type' => $supplier_id_and_type,
                'chooseSuppliers' => $suppliers,
                'selected_supplier' => $selected_supplier,
                'headerColumns' => $this->headerColumns(),
                'ledgers' => $arr,
                'supplier_ob' => $supplier_ob,
                'total_debit' => $total_debit,
                'total_credit' => $total_credit,
                'closing_balance' => $closing_balance,
                'ledgerHeads' => $ledgerHeads
            ];

            return view('pms.backend.pages.accounts.supplier-ledger-list', $data);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }
}
