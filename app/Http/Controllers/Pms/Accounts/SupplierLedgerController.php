<?php

namespace App\Http\Controllers\Pms\Accounts;

use DB;
use App;
use Auth;
use DataTables;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Hr\Unit;
use App\Models\Commercial\MrBuyer;
use App\Models\PmsModels\Suppliers;
use App\Models\Transport\TrVehicle;
use App\Models\Inventory\MrSupplier;
use App\Models\Transport\TrSupplier;
use App\Models\Commercial\Setup\CnfAgent;
use App\Models\PmsModels\SupplierLedgers;
use App\Models\Commercial\InsuranceCompany;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\Merch\SubContractSupplier;
use App\Models\PmsModels\FCLCustomer;
use App\Models\PmsModels\Utilities;
use App\Models\PmsModels\OfficeFactoryRentSupplier;
use App\Models\PmsModels\LicenseRenewalSupplier;
use \App\Models\PmsModels\Accounts\Entry;
// use Illuminate\Database\Eloquent\Builder;
use App\Models\PmsModels\SupplierPayment;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\BillTracking\BillReceive;
use App\Models\Merch\MrCommonApproval;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\BillingMaster;

class SupplierLedgerController extends Controller{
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
    public function index(){
        // if(request()->has('nuk')){
        //     $sl_ids = [];
        //     $total_row_effected = 0;
        //     for($i = 0; $i < count($sl_ids); $i++){
        //         $upd = SupplierLedgers::find($sl_ids[$i]);
        //         $item = EntryItem::where('narration', 'LIKE', '%'.$upd->note3.'%')
        //         ->where('amount', $upd->debit)
        //         ->where('debit_credit', 'D')
        //         ->first();
        //         if($item){
        //             $upd->entry_id = $item->entry_id;
        //             $upd->coa_id = $item->chart_of_account_id;
        //             $upd->update();
        //         }
        //         // $notes = str_replace('Supplier Payment & Loan Creation ILC NO.::', '', $upd->notes);
        //         // $notes = explode(' B/L NO :: ', $notes);
        //         // $note2 = $notes[0];
        //         // $note3 = $notes[1];
        //         // $upd->note2 = $note2;
        //         // $upd->note3 = $note3;
        //         // $upd->update();
        //         // $total_row_effected++;
        //     }
        //     return $total_row_effected;
        // }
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
            $from_date = request()->has('from_date') ? request()->from_date : date("Y-m-d", strtotime(date('Y-m-01')));
            $to_date = request()->has('to_date') ? request()->to_date : date("Y-m-d", strtotime(date('Y-m-t')));
            if($from_date < '2024-10-31'){
                $from_date = '2024-10-31';
            }
            if($to_date < '2024-10-31'){
                $to_date = '2024-10-31';
            }
            
            $coa = request()->has('coa') ? request()->coa : '';
            $supplier_id_and_type = request()->has('supplier_id_and_type') ? request()->get('supplier_id_and_type') : null;
            $supplier_id = explode('_', $supplier_id_and_type)[0] ?? null;
            $supplier_type = explode('_', $supplier_id_and_type)[1] ?? null;
            $unit_ids = request()->has('unit_ids') ? request()->unit_ids : "";
            $get_units = "";
            if($unit_ids){
                if($unit_ids == 'all'){
                    $unit_ids = Unit::pluck('hr_unit_id')->implode(',');
                }

                $unit_ids = explode(",", $unit_ids);
                sort($unit_ids);
                $get_units = Unit::whereIn('hr_unit_id', $unit_ids)->orderBy('hr_unit_short_name', 'asc')->pluck('hr_unit_short_name')->implode(', ');
            }

            $supplier_ob = 0;
            if ($supplier_type == 11) {
                $sup_info = FCLCustomer::select('opening_balance')->find($supplier_id);
                $supplier_ob = $sup_info ? $sup_info->opening_balance : 0;
            }

            $sl_op_bal = DB::table('pms.supplier_ledgers as sl')
            ->join('pms.entries as e', 'e.id', 'sl.entry_id')
            ->where('sl.supplier_id', $supplier_id)
            ->where('sl.supplier_type', $supplier_type)
            ->where('sl.date', '<', $from_date)
            ->where('sl.date', '>=', '2024-10-31')
            ->where('sl.notes', 'not like', '%GRN NO ::%')
            ->where('sl.entry_id', '>', 0)
            ->when($coa, function($q) use ($coa) {
                $q->where('sl.coa_id', (int) $coa);
            })
            ->when($unit_ids, function($q) use ($unit_ids) {
                $q->whereIn('e.unit_id', $unit_ids);
            })
            ->selectRaw('SUM(sl.debit - sl.credit) as op_bal')
            ->get();
            
            $op_bal = (count($sl_op_bal) > 0 ? $sl_op_bal[0]->op_bal : 0) + $supplier_ob;
            
            $qry = DB::table('pms.supplier_ledgers as sl')
            ->join('pms.entries as e', 'e.id', 'sl.entry_id')
            ->join('pms.entry_types as et', 'et.id', 'e.entry_type_id')
            ->where('sl.supplier_id', $supplier_id)
            ->where('sl.supplier_type', $supplier_type)
            ->whereBetween('sl.date', [$from_date, $to_date])
            ->where('sl.date', '>=', '2024-10-31')
            ->where('sl.notes', 'not like', '%GRN NO ::%')
            ->where('sl.entry_id', '>', 0)
            ->when($coa, function($q) use ($coa) {
                $q->where('sl.coa_id', (int) $coa);
            })
            ->when($unit_ids, function($q) use ($unit_ids) {
                $q->whereIn('e.unit_id', $unit_ids);
            })
            ->select(
                'sl.id', 
                'sl.date', 
                'sl.debit', 
                'sl.credit', 
                'sl.notes', 
                'sl.entry_id', 
                'et.name as entry_type',
                'e.unit_id',
                'e.code',
                'e.subject_type'
            )
            ->orderBy('e.unit_id')
            ->orderBy('e.date')
            ->get()
            ->groupBy('unit_id');

            $units = Unit::get(['hr_unit_id', 'hr_unit_short_name'])->keyBy('hr_unit_id');
            $unit_wise_qry = [];
            foreach ($qry as $unit => $ftc) {
                $items = [];
                foreach ($ftc as $entry) {
                    $items[] = $entry;
                }
                $unit_wise_qry[] = (object) [
                    'unit' => $units[$unit]['hr_unit_short_name'],
                    'items' => $items,
                    'debit' => collect($items)->sum('debit'),
                    'credit' => collect($items)->sum('credit')
                ];
            }

            $ledgerHeads = DB::table('pms.supplier_ledgers as sl')
            ->join('pms.chart_of_accounts as coa', 'coa.id', 'sl.coa_id')
            ->where('sl.coa_id', '>', 0)
            ->select('coa.code', 'coa.name', 'coa.id')
            ->distinct()
            ->get();

            $data = [
                'title' => 'Supplier Ledger',
                'from_date' => $from_date,
                'to_date' => $to_date,
                'coa' => $coa,
                'suptype' => $supplier_id_and_type,
                'suppliers' => $this->getSuppliers(1),
                'selected_supplier' => $supplier_id_and_type ? $this->getSuppliers(1)[$supplier_id_and_type]['name'] : '',
                'unit_wise_qry' => $unit_wise_qry,
                'supplier_ob' => $op_bal,
                'ledgerHeads' => $ledgerHeads,
                'units' => $units,
                'get_units' => $get_units,
                'unit_ids' => $unit_ids
            ];

            return view('pms.backend.pages.accounts.unit-wise-supplier-ledger', $data);

            // $supplier_ob = 0;
            // if ($supplier_type == "1") {
            //     $selected_supplier = MrSupplier::select('sup_name as name')->find($supplier_id);
            // } elseif ($supplier_type == "3") {
            //     $selected_supplier = TrSupplier::select('name')->find($supplier_id);
            // } elseif ($supplier_type == "4") {
            //     $selected_supplier = ShippingCompany::select('short_name as name')->find($supplier_id);
            // } elseif ($supplier_type == "5") {
            //     $selected_supplier = ExportForwarder::select('name')->find($supplier_id);
            // } elseif ($supplier_type == "6") {
            //     $selected_supplier = InsuranceCompany::select('company_name as name')->find($supplier_id);
            // } elseif ($supplier_type == "7") {
            //     $selected_supplier = TrVehicle::select('vehicle_no as name')->find($supplier_id);
            // } elseif ($supplier_type == "8") {
            //     $selected_supplier = CnfAgent::select('agent_name as name')->find($supplier_id);
            // } elseif ($supplier_type == "9") {
            //     $selected_supplier = MrBuyer::select('b_name as name')->where('b_id',$supplier_id)->first();
            // } elseif ($supplier_type == "10") {
            //     $selected_supplier = SubContractSupplier::select('sup_name as name')->find($supplier_id);
            // } elseif ($supplier_type == "11") {
            //     $selected_supplier = FCLCustomer::select('name', 'opening_balance')->find($supplier_id);
            //     $supplier_ob = $selected_supplier ? $selected_supplier->opening_balance : 0;
            // } elseif ($supplier_type == "12") {
            //     $selected_supplier = Utilities::select('name')->find($supplier_id);
            // } elseif ($supplier_type == "13") {
            //     $selected_supplier = OfficeFactoryRentSupplier::select('name')->find($supplier_id);
            // } elseif ($supplier_type == "15") {
            //     $selected_supplier = LicenseRenewalSupplier::select('name')->find($supplier_id);
            // } else {
            //     $selected_supplier = Suppliers::find($supplier_id);
            // }

            // $merch_supplier = MrSupplier::where('status', 1)->whereHas('supplierLedgers')->select('sup_id as id', 'sup_name as name', 'sup_code as code')->selectRaw("'1' AS supplier_type")->get()->toArray();
            // $pms_suppliers = Suppliers::where('status', 'Active')->whereHas('supplierLedgers')->select('id', 'name', 'code')->selectRaw("'2' AS supplier_type")->get()->toArray();
            // $transport_supplier = TrSupplier::where('status', 1)->whereHas('supplierLedgers')->select('id', 'name', 'code')->selectRaw("'3' AS supplier_type")->get()->toArray();
            // $shipping_supplier = ShippingCompany::whereHas('supplierLedgers')->select('id', 'short_name as name', DB::raw("null as code"))->selectRaw("'4' AS supplier_type")->get()->toArray();
            // $export_forwarder = ExportForwarder::whereHas('supplierLedgers')->select('id', 'name', DB::raw("null as code"))->selectRaw("'5' AS supplier_type")->get()->toArray();
            // $insurance_company = InsuranceCompany::whereHas('supplierLedgers')->select('id', 'company_name as name', DB::raw("null as code"))->selectRaw("'6' AS supplier_type")->get()->toArray();
            // $vehicles = TrVehicle::whereHas('supplierLedgers')->select('id', 'vehicle_no as name', DB::raw("null as code"))->selectRaw("'7' AS supplier_type")->get()->toArray();
            // $cnf_agents = CnfAgent::whereHas('supplierLedgers')->select('id', 'agent_name as name', DB::raw("null as code"))->selectRaw("'8' AS supplier_type")->get()->toArray();
            // $buyers = MrBuyer::whereHas('supplierLedgers')->select('b_id as id', 'b_name as name', DB::raw("null as code"))->selectRaw("'9' AS supplier_type")->get()->toArray();
            // $sub_contract_suppliers = SubContractSupplier::whereHas('supplierLedgers')->select('id', 'sup_name as name', DB::raw("null as code"))->selectRaw("'10' AS supplier_type")->get()->toArray();
            // $fcl_customers = FCLCustomer::select('id', 'name', DB::raw("null as code"))->selectRaw("'11' AS supplier_type")->get()->toArray();
            // $utlity_bills = Utilities::whereHas('supplierLedgers')->select('id', 'name', DB::raw("meter_no as code"))->selectRaw("'12' AS supplier_type")->get()->toArray();
            // $office_factory_rent_suppliers = OfficeFactoryRentSupplier::whereHas('supplierLedgers')->select('id', 'name', DB::raw("null as code"))->selectRaw("'13' AS supplier_type")->get()->toArray();
            // $LicenseRenewalSupplier = LicenseRenewalSupplier::whereHas('supplierLedgers')->select('id', 'name', DB::raw("null as code"))->selectRaw("'15' AS supplier_type")->get()->toArray();
            // //return $utlity_bills;
            // $suppliers = array_merge($merch_supplier, $pms_suppliers, $transport_supplier,$insurance_company,$shipping_supplier,$export_forwarder,$vehicles,$cnf_agents+$buyers, $sub_contract_suppliers, $fcl_customers, $utlity_bills, $office_factory_rent_suppliers, $LicenseRenewalSupplier);

            // //group by unit section start
            // $entryIds = DB::table('pms.supplier_ledgers')
            // ->where('supplier_id', $supplier_id)
            // ->where('supplier_type', $supplier_type)
            // ->whereBetween('date', [$from_date, $to_date])
            // ->where('date', '>=', '2024-10-31')
            // ->distinct()
            // ->pluck('entry_id')
            // ->toArray();

            // $entries = DB::table('pms.entries as e')            
            // ->join('pms.entry_items as ei', 'e.id', 'ei.entry_id')
            // ->join('pms.supplier_ledgers as sl', 'e.id', 'sl.entry_id')
            // ->join('cuttingedgedb.hr_unit as unit', 'unit.hr_unit_id', 'e.unit_id')           
            // ->leftJoin('pms.entry_types as et', 'e.entry_type_id', 'et.id')
            // ->whereIn('e.id', $entryIds)
            // ->where('ei.amount', '>', 0)
            // ->where('sl.supplier_id', $supplier_id)
            // ->where('sl.supplier_type', $supplier_type)
            // ->when($coa, function($q) use ($coa){
            //     $q->where('ei.chart_of_account_id', (int) $coa);
            // })
            // ->when($unit_ids && !empty($unit_ids), function($q) use ($unit_ids){
            //     $q->whereIn('e.unit_id', $unit_ids);
            // })
            // ->select(
            //     'e.id as entry_id', 
            //     'e.date', 
            //     'e.unit_id', 
            //     'e.code', 
            //     'e.subject_type', 
            //     'e.json_details', 
            //     'e.entry_type_id',                
            //     'et.name as entry_type',
            //     'ei.id as entry_item_id',
            //     'ei.chart_of_account_id',
            //     'ei.debit_credit',
            //     'sl.id as sup_ledger_id',
            //     'sl.supplier_id',
            //     'sl.supplier_type',
            //     'sl.notes','ei.amount',
            //     'unit.hr_unit_short_name as unit',
            //     DB::raw("CONCAT(e.id,'_',sl.id,'_',ei.chart_of_account_id,'_',ei.id,'_',e.unit_id,'_',sl.supplier_id,'_',sl.supplier_type,'_',ei.amount,'_',sl.debit,'_',sl.credit) as gkey"),                
            //     DB::raw("case when sl.debit > 0 and ei.debit_credit = 'D' then sl.debit else 0 end as debit"),
            //     DB::raw("case when sl.credit > 0 and ei.debit_credit = 'C' then sl.credit else 0 end as credit")
            // )
            // ->groupBy('gkey')
            // ->get();
            // $entries= collect($entries)->groupBy('entry_id')->map(function($q){
            //     return $q->filter(function($f){
            //         return $f->amount == $f->debit || $f->amount == $f->credit; 
            //     });
            // })->flatMap(fn($m) => $m)->groupBy('unit_id');

            // $units = Unit::get(['hr_unit_id', 'hr_unit_short_name', 'hr_unit_name'])->keyBy('hr_unit_id');
            // $unit_wise_qry = [];
            // foreach ($entries as $unit => $groupedEntries) {
            //     $items = [];
            //     foreach ($groupedEntries as $entry) {
            //         $items[] = $entry;
            //     }
            //     $unit_wise_qry[] = (object) [
            //         'unit' => $units[$unit]['hr_unit_name'],
            //         'items' => $items,
            //         'debit' => collect($items)->sum('debit'),
            //         'credit' => collect($items)->sum('credit')
            //     ];
            // }

            // $ledgerHeads = DB::table('pms.supplier_ledgers as sl')
            // ->join('pms.chart_of_accounts as coa', 'coa.id', 'sl.coa_id')
            // ->where('sl.coa_id', '>', 0)
            // ->select('coa.code', 'coa.name', 'coa.id')
            // ->distinct()
            // ->get();
            // return $ledgerHeads;

            // $data = [
            //     'title' => 'Supplier Ledger',
            //     'from_date' => $from_date,
            //     'to_date' => $to_date,
            //     'coa' => $coa,
            //     'supplier_id_and_type' => $supplier_id_and_type,
            //     'chooseSuppliers' => $suppliers,
            //     'selected_supplier' => $selected_supplier,
            //     'unit_wise_qry' => $unit_wise_qry,
            //     'supplier_ob' => $supplier_ob,
            //     'total_debit' => 0, //$total_debit,
            //     'total_credit' => 0, //$total_credit,
            //     'closing_balance' => $closing_balance,
            //     'ledgerHeads' => $ledgerHeads,
            //     'units' => $units,
            //     'get_units' => $get_units,
            //     'unit_ids' => $unit_ids
            // ];

            // return view('pms.backend.pages.accounts.unit-wise-supplier-ledger', $data);
            
            // return $unit_wise_qry;

            // $entries = $entries->map(function($q){
            //     $f = $q->first();
                
            //     $isDebit = $f->debit > 0 ?? 0;
            //     $isCredit = $f->credit > 0 ?? 0;
            //     $isNotes = $f->notes;

            //     // $coa_codes = collect($q->items)
            //     //     ->where('debit_credit', $isDebit ? 'C' : ($isCredit ? 'D' : null))
            //     //     ->pluck('chart_of_account.code')
            //     //     ->implode(', ');

            //     return (object)[
            //         'date' => $q->date,
            //         'debit' => $isDebit,
            //         'credit' => $isCredit,
            //         'unit_id' => $q->unit_id,
            //         'unit' => $q->unit,
            //         'entry_id' => $q->id,
            //         'notes' => $isNotes,
            //         'code' => $q->code,
            //         // 'coa_codes' => $coa_codes,
            //         'subject_type' => $q->subject_type,
            //         'json_details' => $q->json_details,
            //         'entry_type' => $q->entry_type,
            //     ];
            // });
            //http://127.0.0.1:8000/pms/accounts/supplier-ledgers?coa=181&from_date=2025-07-01&supplier_id_and_type=178_2&to_date=2025-07-31&unit_ids=all

            

            // $unit_wise_qry = $entries->sortBy('unit')->groupBy('unit_id')->map(function($q){
            //     $qF = $q->first();
            //     return (object)[
            //         'unit' => $qF && $qF->unit ?? '',
            //         'items' => $q->sortBy('date'),
            //         'debit' => $q->sum('debit'),
            //         'credit' => $q->sum('credit'),
            //     ];
            // });

            // return $unit_wise_qry;
            // return $unit_ids;
            // $entries = Entry::with(['entryType', 'items.chartOfAccount', 'supplierLedgers', 'unit'])
            // ->select('id', 'date', 'unit_id', 'code', 'subject_type', 'json_details', 'entry_type_id')
            // ->whereIn('id', $matchedEntryIds)
            // ->when($coa, function($q) use ($coa){
            //     $q->whereHas('items', function($q) use($coa){
            //         $q->amount('amount', '>', 0)->where('chart_of_account_id', $coa);
            //     });
            // })
            // ->when($unit_ids && !empty($unit_ids), function($q) use ($unit_ids){
            //     $q->whereIn('unit_id', $unit_ids);
            // })
            // ->get();
            // return $entries;

            // $entries = $entries->map(function($q){
            //     $supplierLedger = $q->supplierLedgers->first();
                
            //     $isDebit = $supplierLedger && $supplierLedger->debit > 0 ? $supplierLedger->debit : 0;
            //     $isCredit = $supplierLedger && $supplierLedger->credit > 0 ? $supplierLedger->credit : 0;
            //     $isNotes = $supplierLedger ? $supplierLedger->notes : '';

            //     $coa_codes = collect($q->items)
            //         ->where('debit_credit', $isDebit ? 'C' : ($isCredit ? 'D' : null))
            //         ->pluck('chart_of_account.code')
            //         ->implode(', ');

            //     return (object)[
            //         'date' => $q->date,
            //         'debit' => $isDebit,
            //         'credit' => $isCredit,
            //         'unit_id' => $q->unit_id,
            //         'unit' => $q->unit->hr_unit_short_name ?? '',
            //         'entry_id' => $q->id,
            //         'notes' => $isNotes,
            //         'code' => $q->code,
            //         'coa_codes' => $coa_codes,
            //         'subject_type' => $q->subject_type,
            //         'json_details' => $q->json_details,
            //         'entry_type' => $q->entryType->name ?? '',
            //     ];
            // });

            // $unit_wise_qry = $entries->sortBy('unit')->groupBy('unit_id')->map(function($q){
            //     $qF = $q->first();
            //     return (object)[
            //         'unit' => $qF && $qF->unit ?? '',
            //         'items' => $q->sortBy('date'),
            //         'debit' => $q->sum('debit'),
            //         'credit' => $q->sum('credit'),
            //     ];
            // });

            // $entries1 = Entry::select('id', 'date', 'unit_id', 'code', 'subject_type', 'json_details', 'entry_type_id')
            // ->with([
            //     'entryType',
            //     'items.chartOfAccount',
            //     'supplierLedgers',
            //     'unit'
            // ])
            // ->whereHas('items', function($q) use($coa){
            //     $q->where('amount', '>', 0)->where('chart_of_account_id', $coa);
            // })
            // ->whereHas('supplierLedgers', function($q) use($supplier_id, $from_date, $to_date){
            //     $sup_exp = explode("_", $supplier_id);
            //     $q->where('supplier_id', $sup_exp[0])
            //     ->where('supplier_type', $sup_exp[1])
            //     ->whereBetween('date', [$from_date, $to_date])
            //     ->where('date', '>=', '2024-10-31')
            //     ->where('entry_id', '>', 0);
            // })
            // ->when($unit_ids && !empty($unit_ids), function($q) use ($unit_ids){
            //     $q->whereIn('unit_id', $unit_ids);
            // })
            // ->get()
            // ->map(function($q){
            //     $supplierLedger = $q->supplierLedgers->first();
            //     $coa_codes = '';
            //     if($supplierLedger && $supplierLedger->debit > 0){
            //         $coa_codes = collect($q->items)->where('debit_credit', 'C')->pluck('chart_of_account.code')->implode(', ');
            //     } else if($supplierLedger && $supplierLedger->credit > 0){
            //         $coa_codes = collect($q->items)->where('debit_credit', 'D')->pluck('chart_of_account.code')->implode(', ');
            //     }
                
            //     return (Object)[
            //         'date' => $q->date,
            //         'debit' => $supplierLedger ? $supplierLedger->debit : 0,
            //         'credit' => $supplierLedger ? $supplierLedger->credit : 0,
            //         'unit_id' => $q->unit_id,
            //         'unit' => isset($q->unit) ? $q->unit->hr_unit_short_name : '',
            //         'entry_id' => $q->id,
            //         'notes' => $supplierLedger ? $supplierLedger->notes : '',
            //         'code' => $q->code,
            //         'coa_codes' => rtrim($coa_codes, ", "),
            //         'subject_type' => $q->subject_type,
            //         'json_details' => $q->json_details,
            //         'entry_type' => isset($q->entryType) ? $q->entryType->name : ''
            //     ];
            // })
            // ->sortBy('unit')->groupBy('unit_id')->map(function($q){
            //     return (Object)[
            //         'unit' => $q ? $q->first()->unit : '',
            //         'items' => $q ? collect($q)->sortBy('date') : '',
            //         'debit' => $q ? $q->sum('debit') : '',
            //         'credit' => $q ? $q->sum('credit') : ''
            //     ];
            // });
            
            // $queries = SupplierLedgers::with(['entry.items', 'entry.items.chartOfAccount', 'entry.items.costCentre.unit'])
            // ->when($unit_ids && !empty($unit_ids), function($q) use ($unit_ids){
            //     $q->whereHas('entry', function($p) use ($unit_ids){
            //         $p->whereIn('unit_id', $unit_ids);
            //     });
            // })
            // ->when($coa, function($q) use ($coa){
            //     $q->whereHas('entry.items', function($p) use ($coa){
            //         $p->where('chart_of_account_id', $coa);
            //     });
            // })
            // ->where('supplier_id', $supplier_id)
            // ->where('supplier_type', $supplier_type)
            // ->whereBetween('date', [$from_date, $to_date])
            // ->where('date', '>=', '2024-10-31')
            // ->where('entry_id', '>', 0)
            // ->orderBy('date','asc')
            // ->get()
            // ->map(function($q){
            //     $coa_codes = '';
            //     // if(count($q->entry->items) > 0){
            //         if($q->credit > 0){
            //             $coa_codes = collect($q->entry->items)->where('debit_credit', 'C')->pluck('chart_of_account.code')->implode(', ');
            //         } else if($q->debit > 0){
            //             $coa_codes = collect($q->entry->items)->where('debit_credit', 'D')->pluck('chart_of_account.code')->implode(', ');
            //         }
            //     // }
            //     return (Object)[
            //         'date' => $q->date,
            //         'debit' => $q->debit,
            //         'credit' => $q->credit,
            //         'unit_id' => isset($q->entry) ? $q->entry->unit_id : '',
            //         'unit' => $q->entry && isset($q->entry->unit) ? $q->entry->unit->hr_unit_short_name : '',
            //         'entry_id' => $q->entry_id,
            //         'notes' => $q->notes,
            //         'code' => $q->entry ? $q->entry->code : '',
            //         'coa_codes' => rtrim($coa_codes, ", "),
            //         'subject_type' => $q->entry ? $q->entry->subject_type : '',
            //         'json_details' => $q->entry ? $q->entry->json_details : '',
            //         'entry_type' => isset($q->entry->entryType) ? $q->entry->entryType->name : '',
            //         // 'items' => $q->entry->items
            //     ];
            // })
            // ->sortBy('unit')->groupBy('unit_id')->map(function($q){
            //     return (Object)[
            //         'unit' => $q ? $q->first()->unit : '',
            //         'items' => $q ? collect($q)->sortBy('date') : '',
            //         'debit' => $q ? $q->sum('debit') : '',
            //         'credit' => $q ? $q->sum('credit') : ''
            //     ];
            // });

            // $unit_wise_qry = [];
            // foreach($queries as $qFtc){
            //     $unit_wise_items = [];
            //     foreach($qFtc->items as $k => $itemFtc){
            //         $cb = 0;
            //         if($k == 0){
            //             $cb = $itemFtc->debit - $itemFtc->credit;
            //         } else {
            //             $cb += $itemFtc->debit - $itemFtc->credit;
            //         }
            //         $unit_wise_items[] = (object) [
            //             'date' => $itemFtc->date,
            //             'code' => $itemFtc->code,
            //             'notes' => $itemFtc->notes,
            //             'debit' => $itemFtc->debit,
            //             'credit' => $itemFtc->credit,
            //             'entry_id' => $itemFtc->entry_id,
            //             'entry_type' => $itemFtc->entry_type,
            //             'subject_type' => $itemFtc->subject_type,
            //             'coa_codes' => $itemFtc->coa_codes,
            //             'cb' => $cb
            //         ];
            //     }
            //     $unit_wise_qry[] = (object) [
            //         'unit' => $qFtc->unit,
            //         'debit' => $qFtc->debit,
            //         'credit' => $qFtc->credit,
            //         'items' => $unit_wise_items
            //     ];
            // }
            //group by unit section end

            // $ledgers = SupplierLedgers::with(['entry', 'entry.unit', 'entry.entryType'])
            // ->when($unit_ids && !empty($unit_ids), function($q) use ($unit_ids){
            //     $q->whereHas('entry', function($p) use ($unit_ids){
            //         $p->whereIn('unit_id', $unit_ids);
            //     });
            // })
            // ->where('supplier_id', $supplier_id)
            // ->where('date', '>=', '2024-10-31')
            // ->where('entry_id', '>', 0)
            // ->where('supplier_type', $supplier_type);
            // if($coa){
            //     $ledgers = $ledgers->where('coa_id', $coa);
            // }

            // $ledgers = $ledgers->whereBetween('date', [$from_date, $to_date])
            // ->orderBy('date', 'asc')
            // ->get();
            //return $ledgerHeads;
            // $ledger_balance = SupplierLedgers::with(['entry', 'entry.unit'])
            // ->when($unit_ids && !empty($unit_ids), function($q) use ($unit_ids){
            //     $q->whereHas('entry', function($p) use ($unit_ids){
            //         $p->whereIn('unit_id', $unit_ids);
            //     });
            // })
            // ->where('supplier_id', $supplier_id)
            // ->where('supplier_type', $supplier_type)
            // ->whereDate('date', '<', $from_date)
            // ->where('entry_id', '>', 0)
            // ->where('date', '>=', '2024-10-31');

            // if($coa){
            //     $ledger_balance = $ledger_balance->where('coa_id', $coa);
            // }
            // $ledger_balance = $ledger_balance->get();
            // $ledger_balance_collects = collect($ledger_balance);
            // $supplier_ob = $ledger_balance_collects->sum('debit') - $ledger_balance_collects->sum('credit') + $supplier_ob;
            //return $ledgers;
            // $arr = [];
            // $total_debit = $total_credit = $cb = 0;
            // foreach($ledgers as $k => $ledger){
            //     $total_debit += $ledger->debit;
            //     $total_credit += $ledger->credit;
            //     if($k == 0){
            //         $cb = $supplier_ob + $ledger->debit - $ledger->credit;
            //     } else {
            //         $cb += $ledger->debit - $ledger->credit;
            //     }
            //     $arr[] = (object) [
            //         'date' => $ledger->date,
            //         'debit' => $ledger->debit,
            //         'credit' => $ledger->credit,
            //         'unit' => $ledger->entry && isset($ledger->entry->unit) ? $ledger->entry->unit->hr_unit_short_name : '',
            //         'entry_id' => $ledger->entry_id,
            //         'notes' => $ledger->notes,
            //         'code' => $ledger->entry ? $ledger->entry->code : '',
            //         'subject_type' => $ledger->entry ? $ledger->entry->subject_type : '',
            //         'json_details' => $ledger->entry ? $ledger->entry->json_details : '',
            //         'entry_type' => isset($ledger->entry->entryType) ? $ledger->entry->entryType->name : '',
            //         'cb' => $cb
            //     ];
            // }

            //return $arr;
            // $closing_balance = $supplier_ob;// + $total_debit - $total_credit;

            // $units = Unit::where('hr_unit_id', '<>', 5)->orderBy('hr_unit_short_name', 'asc')->get(['hr_unit_id', 'hr_unit_short_name']);
            // // return $units;
            // $data = [
            //     'title' => 'Supplier Ledger',
            //     'from_date' => $from_date,
            //     'to_date' => $to_date,
            //     'coa' => $coa,
            //     // 'supplier_id' => $supplier_id,
            //     'supplier_id_and_type' => $supplier_id_and_type,
            //     'chooseSuppliers' => $suppliers,
            //     'selected_supplier' => $selected_supplier,
            //     // 'headerColumns' => $this->headerColumns(),
            //     // 'ledgers' => $arr,
            //     'unit_wise_qry' => $unit_wise_qry,
            //     'supplier_ob' => $supplier_ob,
            //     'total_debit' => 0, //$total_debit,
            //     'total_credit' => 0, //$total_credit,
            //     'closing_balance' => $closing_balance,
            //     'ledgerHeads' => $ledgerHeads,
            //     'units' => $units,
            //     'get_units' => $get_units,
            //     'unit_ids' => $unit_ids
            // ];

            // return view('pms.backend.pages.accounts.unit-wise-supplier-ledger', $data);
            // return view('pms.backend.pages.accounts.supplier-ledger-list', $data);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function supplier_aging_report(){
        $qry = DB::table('pms.billing_master')
            ->select('id', 'status', 'payment_status', 'bill_amount', 'sub_total_amount', 'vat_amount', 'tax_amount', 'paid_amount')
            ->whereIn('status', ['2','4']) 
            ->whereIn('payment_status', ['0','1'])
            ->where('paid_amount', '>', 0)
            ->orderBy('id', 'desc')
            ->get();
        foreach($qry as $ftc){
            $rest_amount = ($ftc->vat_amount + $ftc->tax_amount + $ftc->paid_amount) - $ftc->bill_amount;
            if($rest_amount > 0){                
                DB::table('pms.billing_master')->where('id', $ftc->id)->update([
                    'payment_status' => '2'
                ]);
            }
        }
        $supplierTypes = [
            '%Merch%' => 1,
            '%PmsModels%' => 2,
            '%TrSupplier%' => 3,
            '%ShippingCompany%' => 4,
            '%ExportForwarder%' => 5,
            '%InsuranceCompanyName%' => 6,
            '%TrVehicle%' => 7,
            '%CnfAgent%' => 8,
        ];

        foreach ($supplierTypes as $pattern => $suptype) {
            DB::table('mbm_bt.bill_receive')
                ->where('supplier_type', 'like', $pattern)
                ->where(function($q){
                    $q->whereNull('suptype')
                    ->orWhere('suptype', '');
                })
                ->update(['suptype' => $suptype]);
        }

        DB::table('mbm_bt.bill_receive')->where('suptype', 8)->whereIn('supplier_id', [2, 7, 8])->update([
            'suptype' => NULL
        ]);
        
        $date = request()->has('date') ? request()->date : '';
        $previous = "";
        if($date && $date <= '2024-10-30'){
            $previous = 1;
            $data['rslt'] = [];
            $data['total'] = [
                'total_due' => 0,
                'due_30' => 0,
                'due_60' => 0,
                'due_90' => 0,
                'due_120' => 0
            ];
            $data['unit_summary'] = [];     
            $data['unit_summary_total'] = 0;
            return $data;
        }

        // dd($date);
        $get_suppliers = $this->getSuppliers(1);
        $get_units = Unit::select('hr_unit_id', 'hr_unit_short_name')->get()->keyBy('hr_unit_id');
        $supplier_id = request()->has('supplier_id') ? request()->supplier_id : '';
        $sup_type = '';
        if($supplier_id){
            $explode_sup_id = explode('_', $supplier_id);
            $supplier_id  = $explode_sup_id[0];
            $sup_type  = $explode_sup_id[1];    
        }
        
        // dd($supplier_id, $sup_type);
        $bill_type = request()->has('bill_type') ? request()->bill_type : '';
        $unit = request()->has('unit') ? request()->unit : '';
        // dd($bill_type);
        $units = "";
        if($unit){
            if(in_array('-1', $unit)){
                $units = Unit::where('hr_unit_id', '<>', 5)->pluck('hr_unit_id')->toArray();
            } else if(in_array('-2', $unit)){
                $units = Unit::where('hr_unit_id', '<>', 5)->whereIn('hr_unit_id', [2, 8, 17])->pluck('hr_unit_id')->toArray();
            } else if(in_array('-3', $unit)){
                $units = Unit::where('hr_unit_id', '<>', 5)->whereNotIn('hr_unit_id', [2, 8, 17])->pluck('hr_unit_id')->toArray();
            } else {
                $units = $unit;
            }
        }
        
        if($previous){
            $date = '2024-10-30';
            $_30days = $_30days1 = $_60days = $_60days1 = $_90days = $date;
        } else {
            if($bill_type && in_array($bill_type, [7, 8, 9])){
                $_30days = $date ? date('Y-m-d', strtotime('30 days', strtotime($date))) : date('Y-m-d', strtotime('30 days'));
                $_30days1 = $date ? date('Y-m-d', strtotime('31 days', strtotime($date))) : date('Y-m-d', strtotime('31 days'));
                $_60days = $date ? date('Y-m-d', strtotime('60 days', strtotime($date))) : date('Y-m-d', strtotime('60 days'));
                $_60days1 = $date ? date('Y-m-d', strtotime('61 days', strtotime($date))) : date('Y-m-d', strtotime('61 days'));
                $_90days = $date ? date('Y-m-d', strtotime('90 days', strtotime($date))) : date('Y-m-d', strtotime('90 days'));
            } else {
                $_30days = $date ? date('Y-m-d', strtotime('-30 days', strtotime($date))) : date('Y-m-d', strtotime('-30 days'));
                if($_30days <= '2024-10-30'){
                    $_30days = '2024-10-30';
                }
                $_30days1 = $date ? date('Y-m-d', strtotime('-31 days', strtotime($date))) : date('Y-m-d', strtotime('-31 days'));
                if($_30days1 <= '2024-10-30'){
                    $_30days1 = '2024-10-30';
                }
                $_60days = $date ? date('Y-m-d', strtotime('-60 days', strtotime($date))) : date('Y-m-d', strtotime('-60 days'));
                if($_60days <= '2024-10-30'){
                    $_60days = '2024-10-30';
                }
                $_60days1 = $date ? date('Y-m-d', strtotime('-61 days', strtotime($date))) : date('Y-m-d', strtotime('-61 days'));
                if($_60days1 <= '2024-10-30'){
                    $_60days1 = '2024-10-30';
                }
                $_90days = $date ? date('Y-m-d', strtotime('-90 days', strtotime($date))) : date('Y-m-d', strtotime('-90 days'));
                if($_90days <= '2024-10-30'){
                    $_90days = '2024-10-30';
                }
            }
        }  

        if($bill_type && in_array($bill_type, [7, 8, 9])){
            $po_bills = DB::table('pms.supplier_payments as sp')
            ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
            ->whereDate('sp.pay_date', '>=', date('Y-m-d'))
            ->where('sp.bill_type', 'po-advance')
            ->whereIn('sp.payment_status', ['0', '1'])
            ->whereNotIn('sp.supplier_id', [0, 12])
            ->when($supplier_id, function($q) use($supplier_id){
                $q->where('sp.supplier_id', $supplier_id);
            })
            ->when($date, function($q) use($date){
                $q->whereDate('sp.pay_date', '>=', $date);
            })
            ->when($units, function($q) use ($units){
                $q->whereIn('po.hr_unit_id', $units);
            })
            ->when($bill_type && in_array($bill_type, [7, 8]), function($q) use($bill_type){
                if($bill_type == 7){
                    $q->where('po.project_id', '>', 0);
                } else if($bill_type == 8){
                    $q->where('po.project_id', 0);
                }
            })
            ->select(
                DB::raw("CONCAT_WS('_', supplier_id, 2) as id"),
                DB::raw('sum(sp.pay_amount) as bill_amount'),
                DB::raw("'0' as paid_amount"),
                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) >= '". date('Y-m-d') ."' AND DATE(sp.pay_date) <= '". $_30days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_30"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) >= '". $_30days1 ."' AND DATE(sp.pay_date) <= '". $_60days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_60"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) >= '". $_60days1 ."' AND DATE(sp.pay_date) <= '". $_90days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_90"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) > '". $_90days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_120"),
                DB::raw('sum(sp.pay_amount) as total')
            )
            ->havingRaw('total > 0')
            ->groupBy(DB::raw("CONCAT_WS('_',supplier_id,'2')"))
            ->get();

            $grouped = collect($po_bills)->groupBy('id')->map(function($q,$id) use($get_suppliers){
                $data['id'] = $id;
                $data['name'] = $get_suppliers[$id]['name'];
                $data['due_30'] =  $q->sum('due_30');
                $data['due_60'] =  $q->sum('due_60');
                $data['due_90'] = $q->sum('due_90');
                $data['due_120'] = $q->sum('due_120');
                $data['bill_amount'] = $q->sum('bill_amount');
                $data['paid_amount'] =  $q->sum('paid_amount');
                $data['total'] = $data['due_30'] + $data['due_60'] + $data['due_90'] + $data['due_120'];
                return $data;
            })->values();
            
            $total_due_30 = $grouped->sum('due_30');
            $total_due_60 = $grouped->sum('due_60');
            $total_due_90 = $grouped->sum('due_90');
            $total_due_gt_90 = $grouped->sum('due_120');
            $total_due = $grouped->sum('total');

            $merge_qry_sum = $grouped->toArray();
            usort($merge_qry_sum, function ($a, $b) {
                return strcmp($a['name'], $b['name']);
            });

            $data['rslt'] = $merge_qry_sum;
            $data['total'] = [
                'total_due' => $total_due,
                'due_30' => $total_due_30,
                'due_60' => $total_due_60,
                'due_90' => $total_due_90,
                'due_120' => $total_due_gt_90,
            ];

            //unit summary
            $unit_summary_po_bills = DB::table('pms.supplier_payments as sp')
            ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
            ->whereDate('sp.pay_date', '>=', date('Y-m-d'))
            ->where('sp.bill_type', 'po-advance')
            ->whereIn('sp.payment_status', ['0', '1'])
            ->whereNotIn('sp.supplier_id', [0, 12])
            ->when($supplier_id, function($q) use($supplier_id){
                $q->where('sp.supplier_id', $supplier_id);
            })
            ->when($date, function($q) use($date){
                $q->whereDate('sp.pay_date', '>=', $date);
            })
            ->when($units, function($q) use ($units){
                $q->whereIn('po.hr_unit_id', $units);
            })
            ->when($bill_type && in_array($bill_type, [7, 8]), function($q) use($bill_type){
                if($bill_type == 7){
                    $q->where('po.project_id', '>', 0);
                } else if($bill_type == 8){
                    $q->where('po.project_id', 0);
                }
            })
            ->select(
                'po.hr_unit_id',
                DB::raw("CONCAT_WS('_', supplier_id, 2) as id"),
                DB::raw('sum(sp.pay_amount) as bill_amount'),
                DB::raw("'0' as paid_amount"),
                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) >= '". date('Y-m-d') ."' AND DATE(sp.pay_date) <= '". $_30days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_30"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) >= '". $_30days1 ."' AND DATE(sp.pay_date) <= '". $_60days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_60"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) >= '". $_60days1 ."' AND DATE(sp.pay_date) <= '". $_90days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_90"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) > '". $_90days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_120"),
                DB::raw('sum(sp.pay_amount) as total')
            )
            ->havingRaw('total > 0')
            ->groupBy(DB::raw("CONCAT_WS('_',supplier_id,'2')"))
            ->get()
            ->groupBy('hr_unit_id')
            ->map(function($q){
                $br_sum = 0;
                $br_sum += $q->sum('due_30');
                $br_sum += $q->sum('due_60');
                $br_sum += $q->sum('due_90');
                $br_sum += $q->sum('due_120');

                return (Object) ['due_amount' => $br_sum];
            });

            $unit_wise_adv_arr = [];
            foreach($unit_summary_po_bills as $k => $unit_wise_advance){
                $unit_wise_adv_arr[] = [
                    'unit' => $get_units[$k]->hr_unit_short_name,
                    'due_amount' => $unit_wise_advance->due_amount
                ];
            }

            $data['unit_summary'] = $unit_wise_adv_arr; 
            $data['unit_summary_total'] = collect($unit_wise_adv_arr)->sum('due_amount');
            
            return $data;
        }
        
        //local/project advance
        if($bill_type && in_array($bill_type, [4, 5])){
            $po_advance = DB::table('pms.supplier_payments as sp')
                ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
                ->select(
                    'sp.supplier_id',
                    DB::raw("GROUP_CONCAT(DISTINCT sp.purchase_order_id) as po_ids"),
                    DB::raw("SUM(sp.total_amount) as bill_amount"),
                    DB::raw("SUM(sp.paid_amount) as paid_amount2"),
                    DB::raw("SUM(sp.vat_amount + sp.tax_amount + sp.paid_amount) as paid_amount"),

                    DB::raw("SUM(CASE WHEN DATE(sp.pay_date) >= '". $_30days ."' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_30"),
                    DB::raw("SUM(CASE WHEN DATE(sp.pay_date) >= '". $_60days ."' AND DATE(sp.pay_date) <= '". $_30days1 ."' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_60"),
                    DB::raw("SUM(CASE WHEN DATE(sp.pay_date) >= '". $_90days ."' AND DATE(sp.pay_date) <= '". $_60days1 ."' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_90"),
                    DB::raw("SUM(CASE WHEN DATE(sp.pay_date) < '". $_90days ."' AND DATE(sp.pay_date) > '2024-10-30' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_120")
                )
                ->where('sp.bill_type', 'po-advance')
                ->when($supplier_id, function($q) use ($supplier_id) {
                    $q->where('sp.supplier_id', $supplier_id);
                })
                ->when($date, function($q) use ($date) {
                    $q->whereDate('sp.pay_date', '<=', $date);
                })
                ->when($units, function($q) use ($units) {
                    $q->whereIn('po.hr_unit_id', $units);
                })
                ->when($bill_type && in_array($bill_type, [4, 5]), function($q) use ($bill_type) {
                    if ($bill_type == 5) {
                        $q->where('po.project_id', '>', 0);
                    } elseif ($bill_type == 4) {
                        $q->where('po.project_id', 0);
                    }
                })
                ->whereDate('sp.pay_date', '>', '2024-10-30')
                ->groupBy('sp.supplier_id')
                ->havingRaw('paid_amount2 > 0')
                ->get()
                ->keyBy('supplier_id');

            $po_ids = $po_advance
                ->flatMap(function ($item) {
                    return explode(',', $item->po_ids);
                })
                ->map(function ($id) {
                    return (int) $id; // convert to int for proper numeric sorting
                })
                ->unique()
                ->sort()
                ->values(); // reindex after sorting
                
            $po_adjustment = DB::table('pms.supplier_payments as sp')
            ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
            ->select(
                'sp.supplier_id',
                DB::raw("SUM(COALESCE(sp.vat_amount + sp.tax_amount + sp.paid_amount, 0)) as paid_amount"),
                DB::raw("SUM(COALESCE(sp.advance_adjustment, 0)) as adjustment"),
                DB::raw("SUM(CASE WHEN DATE(sp.transection_date) >= '" . $_30days . "' THEN COALESCE(sp.advance_adjustment, 0) ELSE 0 END) as due_30"),
                DB::raw("SUM(CASE WHEN DATE(sp.transection_date) >= '" . $_60days . "' AND DATE(sp.transection_date) <= '" . $_30days1 . "' THEN COALESCE(sp.advance_adjustment, 0) ELSE 0 END) as due_60"),
                DB::raw("SUM(CASE WHEN DATE(sp.transection_date) >= '" . $_90days . "' AND DATE(sp.transection_date) <= '" . $_60days1 . "' THEN COALESCE(sp.advance_adjustment, 0) ELSE 0 END) as due_90"),
                DB::raw("SUM(CASE WHEN DATE(sp.transection_date) < '" . $_90days . "' THEN COALESCE(sp.advance_adjustment, 0) ELSE 0 END) as due_120")
            )
            ->whereIn('sp.purchase_order_id', $po_ids)
            ->when($supplier_id, function ($q) use ($supplier_id) {
                $q->where('sp.supplier_id', $supplier_id);
            })
            ->when($date, function ($q) use ($date) {
                $q->whereDate('sp.transection_date', '<=', $date);
            })
            ->when($units, function ($q) use ($units) {
                $q->whereIn('po.hr_unit_id', $units);
            })
            ->when($bill_type && in_array($bill_type, [4, 5]), function ($q) use ($bill_type) {
                if ($bill_type == 5) {
                    $q->where('po.project_id', '>', 0);
                } elseif ($bill_type == 4) {
                    $q->where('po.project_id', 0);
                }
            })
            ->groupBy('sp.supplier_id')
            ->havingRaw('adjustment > 0')
            ->get()
            ->keyBy('supplier_id');
            
            $supplier_ids = collect($po_advance)->pluck('supplier_id');
            $getSuppliers = Suppliers::whereIn('id', $supplier_ids)
                ->select('id', 'name')
                ->orderBy('name', 'asc')
                ->get()
                ->keyBy('id');

            $adv_arr = [];
            foreach($po_advance as $k => $advance){
                if(isset($po_adjustment[$k])){
                    $balance = $po_advance[$k]->paid_amount - $po_adjustment[$k]->adjustment;
                    $due_30 = $po_advance[$k]->due_30 - $po_adjustment[$k]->due_30; 
                    $due_60 = $po_advance[$k]->due_60 - $po_adjustment[$k]->due_60; 
                    $due_90 = $po_advance[$k]->due_90 - $po_adjustment[$k]->due_90; 
                    $due_120 = $po_advance[$k]->due_120 - $po_adjustment[$k]->due_120; 
                    if($balance > 0){
                        $adv_arr[] = [
                            'id' => $k.'_2',
                            'name' => $getSuppliers[$k]->name,
                            'due_30' => $due_30,
                            'due_60' => $due_60,
                            'due_90' => $due_90,
                            'due_120' => $due_120,
                            'bill_amount' => $po_advance[$k]->bill_amount,
                            'paid_amount' => $po_advance[$k]->paid_amount,
                            'total' => $balance,
                        ];    
                    }
                }
            }

            $clc = collect($adv_arr);
            $total_due_30 = $clc->sum('due_30');
            $total_due_60 = $clc->sum('due_60');
            $total_due_90 = $clc->sum('due_90');
            $total_due_gt_90 = $clc->sum('due_120');
            $total_due = $total_due_30 + $total_due_60 + $total_due_90 + $total_due_gt_90;

            $data['rslt'] = $adv_arr;
            $data['total'] = [
                'total_due' => $total_due,
                'due_30' => $total_due_30,
                'due_60' => $total_due_60,
                'due_90' => $total_due_90,
                'due_120' => $total_due_gt_90,
            ];

            //PO Advance - Unit Summary
            $unit_wise_po_advance = DB::table('pms.supplier_payments as sp')
                ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
                ->select(
                    'po.hr_unit_id',
                    DB::raw("GROUP_CONCAT(DISTINCT sp.purchase_order_id) as po_ids"),
                    DB::raw("SUM(sp.total_amount) as bill_amount"),
                    DB::raw("SUM(sp.paid_amount) as paid_amount2"),
                    DB::raw("SUM(sp.vat_amount + sp.tax_amount + sp.paid_amount) as paid_amount"),

                    DB::raw("SUM(CASE WHEN DATE(sp.pay_date) >= '". $_30days ."' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_30"),
                    DB::raw("SUM(CASE WHEN DATE(sp.pay_date) >= '". $_60days ."' AND DATE(sp.pay_date) <= '". $_30days1 ."' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_60"),
                    DB::raw("SUM(CASE WHEN DATE(sp.pay_date) >= '". $_90days ."' AND DATE(sp.pay_date) <= '". $_60days1 ."' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_90"),
                    DB::raw("SUM(CASE WHEN DATE(sp.pay_date) < '". $_90days ."' AND DATE(sp.pay_date) > '2024-10-30' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_120")
                )
                ->where('sp.bill_type', 'po-advance')
                ->when($supplier_id, function($q) use ($supplier_id) {
                    $q->where('sp.supplier_id', $supplier_id);
                })
                ->when($date, function($q) use ($date) {
                    $q->whereDate('sp.pay_date', '<=', $date);
                })
                ->when($units, function($q) use ($units) {
                    $q->whereIn('po.hr_unit_id', $units);
                })
                ->when($bill_type && in_array($bill_type, [4, 5]), function($q) use ($bill_type) {
                    if ($bill_type == 5) {
                        $q->where('po.project_id', '>', 0);
                    } elseif ($bill_type == 4) {
                        $q->where('po.project_id', 0);
                    }
                })
                ->whereDate('sp.pay_date', '>', '2024-10-30')
                ->groupBy('po.hr_unit_id')
                ->havingRaw('paid_amount2 > 0')
                ->get()
                ->keyBy('hr_unit_id');

            $unit_wise_po_ids = $unit_wise_po_advance
                ->flatMap(function ($item) {
                    return explode(',', $item->po_ids);
                })
                ->map(function ($id) {
                    return (int) $id; // convert to int for proper numeric sorting
                })
                ->unique()
                ->sort()
                ->values();

            $unit_wise_po_adjustment = DB::table('pms.supplier_payments as sp')
            ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
            ->select(
                'po.hr_unit_id',
                DB::raw("SUM(COALESCE(sp.vat_amount + sp.tax_amount + sp.paid_amount, 0)) as paid_amount"),
                DB::raw("SUM(COALESCE(sp.advance_adjustment, 0)) as adjustment"),
                DB::raw("SUM(CASE WHEN DATE(sp.transection_date) >= '" . $_30days . "' THEN COALESCE(sp.advance_adjustment, 0) ELSE 0 END) as due_30"),
                DB::raw("SUM(CASE WHEN DATE(sp.transection_date) >= '" . $_60days . "' AND DATE(sp.transection_date) <= '" . $_30days1 . "' THEN COALESCE(sp.advance_adjustment, 0) ELSE 0 END) as due_60"),
                DB::raw("SUM(CASE WHEN DATE(sp.transection_date) >= '" . $_90days . "' AND DATE(sp.transection_date) <= '" . $_60days1 . "' THEN COALESCE(sp.advance_adjustment, 0) ELSE 0 END) as due_90"),
                DB::raw("SUM(CASE WHEN DATE(sp.transection_date) < '" . $_90days . "' THEN COALESCE(sp.advance_adjustment, 0) ELSE 0 END) as due_120")
            )
            ->whereIn('sp.purchase_order_id', $unit_wise_po_ids)
            ->when($supplier_id, function ($q) use ($supplier_id) {
                $q->where('sp.supplier_id', $supplier_id);
            })
            ->when($date, function ($q) use ($date) {
                $q->whereDate('sp.transection_date', '<=', $date);
            })
            ->when($units, function ($q) use ($units) {
                $q->whereIn('po.hr_unit_id', $units);
            })
            ->when($bill_type && in_array($bill_type, [4, 5]), function ($q) use ($bill_type) {
                if ($bill_type == 5) {
                    $q->where('po.project_id', '>', 0);
                } elseif ($bill_type == 4) {
                    $q->where('po.project_id', 0);
                }
            })
            ->groupBy('po.hr_unit_id')
            ->havingRaw('adjustment > 0')
            ->get()
            ->keyBy('hr_unit_id');

            $unit_ids = collect($unit_wise_po_advance)->pluck('hr_unit_id');
            $get_units = Unit::whereIn('hr_unit_id', $unit_ids)
                ->select('hr_unit_id', 'hr_unit_short_name')
                ->orderBy('hr_unit_short_name', 'asc')
                ->get()
                ->keyBy('hr_unit_id');

            $unit_wise_adv_arr = [];
            foreach($unit_wise_po_advance as $k => $unit_wise_advance){
                if(isset($unit_wise_po_adjustment[$k])){
                    $balance = $unit_wise_po_advance[$k]->paid_amount - $unit_wise_po_adjustment[$k]->adjustment;
                    $due_30 = $unit_wise_po_advance[$k]->due_30 - $unit_wise_po_adjustment[$k]->due_30; 
                    $due_60 = $unit_wise_po_advance[$k]->due_60 - $unit_wise_po_adjustment[$k]->due_60; 
                    $due_90 = $unit_wise_po_advance[$k]->due_90 - $unit_wise_po_adjustment[$k]->due_90; 
                    $due_120 = $unit_wise_po_advance[$k]->due_120 - $unit_wise_po_adjustment[$k]->due_120;
                    $total =  $due_30 + $due_60 + $due_90 + $due_120;
                    if($balance > 0){
                        $unit_wise_adv_arr[] = [
                            'unit' => $get_units[$k]->hr_unit_short_name,
                            'due_amount' => $total
                        ];    
                    }
                }
            }

            $data['unit_summary'] = $unit_wise_adv_arr; 
            $data['unit_summary_total'] = collect($unit_wise_adv_arr)->sum('due_amount');

            return $data;



            $subQuery = DB::table('pms.supplier_payments as sp')
                ->select(
                    'sp.supplier_id',
                    'sp.purchase_order_id',
                    DB::raw('SUM(sp.total_amount) as bill_amount'),
                    DB::raw('SUM(sp.paid_amount) as due_amount'),
                    DB::raw('MAX(sp.transection_date) as transection_date'),
                    DB::raw("SUM(CASE WHEN sp.bill_type = 'po-advance' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as paid_amount"),
                    DB::raw("SUM(CASE WHEN sp.bill_type = 'po' THEN sp.advance_adjustment ELSE 0 END) as po_adjustment")
                )
                ->where(function($q){
                    $q->where('sp.paid_amount', '>', 0)
                    ->orWhere('sp.advance_adjustment', '>', 0);
                })
                ->whereDate('sp.transection_date', '>', '2024-10-30')
                ->groupBy('sp.supplier_id', 'sp.purchase_order_id')
                ->havingRaw("
                    SUM(CASE WHEN sp.bill_type = 'po-advance' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END)
                    - SUM(CASE WHEN sp.bill_type = 'po' THEN sp.advance_adjustment ELSE 0 END)
                    > 0
                ");

            $adv_qry = DB::table(DB::raw("({$subQuery->toSql()}) as p"))
                ->mergeBindings($subQuery)
                ->join('pms.purchase_orders as po', 'po.id', '=', 'p.purchase_order_id')
                ->join('pms.suppliers as s', 's.id', '=', 'p.supplier_id')
                ->select(
                    DB::raw("CONCAT_WS('_', p.supplier_id, '2') as id"),
                    DB::raw('SUM(p.bill_amount) as bill_amount'),
                    DB::raw('SUM(p.paid_amount) as paid_amount'),
                    DB::raw('SUM(p.due_amount) as due_amount'),

                    // Aging buckets
                    DB::raw("SUM(CASE WHEN DATE(p.transection_date) >= '". $_30days ."' THEN p.due_amount ELSE 0 END) as due_30"),
                    DB::raw("SUM(CASE WHEN DATE(p.transection_date) >= '". $_60days ."' AND DATE(p.transection_date) <= '". $_30days1 ."' THEN p.due_amount ELSE 0 END) as due_60"),
                    DB::raw("SUM(CASE WHEN DATE(p.transection_date) >= '". $_90days ."' AND DATE(p.transection_date) <= '". $_60days1 ."' THEN p.due_amount ELSE 0 END) as due_90"),
                    DB::raw("SUM(CASE WHEN DATE(p.transection_date) < '". $_90days ."' AND DATE(p.transection_date) > '2024-10-30' THEN p.due_amount ELSE 0 END) as due_120"),

                    DB::raw("SUM(p.due_amount) as total")
                )
                ->havingRaw('total > 0')
                ->when($supplier_id && $sup_type, function($q) use ($supplier_id) {
                    $q->where('p.supplier_id', $supplier_id);
                })
                ->when($date, function($q) use ($date) {
                    $q->whereDate('p.transection_date', '<=', $date);
                })
                ->when($units, function($q) use ($units) {
                    $q->whereIn('po.hr_unit_id', $units);
                })
                ->when($bill_type && in_array($bill_type, [4, 5]), function($q) use ($bill_type) {
                    if ($bill_type == 5) {
                        $q->where('po.project_id', '>', 0);
                    } elseif ($bill_type == 4) {
                        $q->where('po.project_id', 0);
                    }
                })
                ->groupBy('p.supplier_id')
                ->get();

            $arr = [];
            foreach($adv_qry as $ftc){
                if(isset($get_suppliers[$ftc->id]) && $get_suppliers[$ftc->id]['name']){
                    $arr[] = [
                        'name' => $get_suppliers[$ftc->id]['name'],
                        'id' => $ftc->id,
                        'bill_amount' => $ftc->bill_amount,
                        'paid_amount' => $ftc->paid_amount,
                        'due_30' => $ftc->due_30,
                        'due_60' => $ftc->due_60,
                        'due_90' => $ftc->due_90,
                        'due_120' => $ftc->due_120,
                        'total' => $ftc->total,
                    ];
                }            
            }

            usort($arr, function ($a, $b) {
                return strcmp($a['name'], $b['name']);
            });
            
            $clc = collect($arr);
            $total_due_30 = $clc->sum('due_30');
            $total_due_60 = $clc->sum('due_60');
            $total_due_90 = $clc->sum('due_90');
            $total_due_gt_90 = $clc->sum('due_120');
            $total_due = $total_due_30 + $total_due_60 + $total_due_90 + $total_due_gt_90;

            $data['rslt'] = $arr;
            $data['total'] = [
                'total_due' => $total_due,
                'due_30' => $total_due_30,
                'due_60' => $total_due_60,
                'due_90' => $total_due_90,
                'due_120' => $total_due_gt_90,
            ];

            $unit_summary = DB::table('pms.supplier_payments as sp')
                ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
                ->join('cuttingedgedb.hr_unit as unit', 'unit.hr_unit_id', 'po.hr_unit_id')
                ->whereDate('sp.transection_date', '>', '2024-10-30')
                // ->where('sp.bill_type', 'po-advance')
                ->select(
                    'unit.hr_unit_short_name as unit',
                    DB::raw("sum(CASE WHEN DATE(sp.transection_date) >= '". $_30days ."' 
                            THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount - sp.advance_adjustment) 
                            ELSE 0 END) as due_30"),

                    DB::raw("sum(CASE WHEN DATE(sp.transection_date) >= '". $_60days ."' 
                                AND DATE(sp.transection_date) <= '". $_30days1."' 
                                THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount - sp.advance_adjustment) 
                                ELSE 0 END) as due_60"),

                    DB::raw("sum(CASE WHEN DATE(sp.transection_date) >= '". $_90days ."' 
                                AND DATE(sp.transection_date) <= '". $_60days1."' 
                                THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount - sp.advance_adjustment) 
                                ELSE 0 END) as due_90"),

                    DB::raw("sum(CASE WHEN DATE(sp.transection_date) < '". $_90days ."' 
                                AND DATE(sp.transection_date) > '2024-10-30' 
                                THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount - sp.advance_adjustment) 
                                ELSE 0 END) as due_120"),

                    DB::raw('sum(sp.vat_amount + sp.tax_amount + sp.paid_amount - sp.advance_adjustment) as total')
                )
                ->havingRaw('total > 0')
                ->when($supplier_id && $sup_type, function($q) use($supplier_id, $sup_type){
                    $q->where('sp.supplier_id', $supplier_id);
                })
                ->when($date, function($q) use($date){
                    $q->whereDate('sp.transection_date', '<=', $date);
                })
                ->when($units, function($q) use ($units){
                    $q->whereIn('po.hr_unit_id', $units);
                })
                ->when($bill_type && in_array($bill_type, [4, 5]), function($q) use($bill_type){
                    if($bill_type == 5){
                        $q->where('po.project_id', '>', 0);
                    } else if($bill_type == 4){
                        $q->where('po.project_id', 0);
                    }
                })
                ->groupBy('po.hr_unit_id')
                ->get();
                
            $unit_summary = $unit_summary->map(function ($row) {
                $row->due_amount = $row->due_30 + $row->due_60 + $row->due_90 + $row->due_120;
                return $row;
            });

            $uarr = [];
            foreach($unit_summary as $unit_summary_ftc){
                $uarr[] = [
                    "unit" => $unit_summary_ftc->unit,
                    "due_30" => $unit_summary_ftc->due_30,
                    "due_60" => $unit_summary_ftc->due_60,
                    "due_90" => $unit_summary_ftc->due_90,
                    "due_120" => $unit_summary_ftc->due_120,
                    "due_amount" => $unit_summary_ftc->due_amount
                ]; 
            }
            
            $data['unit_summary'] = $uarr; 
            $uclc = collect($unit_summary);
            $unit_total = $uclc->sum('due_30') + $uclc->sum('due_60') + $uclc->sum('due_90') + $uclc->sum('due_120');
            $data['unit_summary_total'] = $unit_total;
            return $data;
        }

        // dd($_30days, $_30days1, $_60days, $_60days1, $_90days);
        $brcv = DB::table('mbm_bt.bill_receive as br')
        ->join('pms.entries as e', 'e.subject_id', 'br.id')
        ->where('br.status', 9)
        ->where('br.supplier_id', '>', 0)
        ->where('e.subject_type', 'Bill Payable')
        ->where('e.date', '>', '2024-10-30')
        ->whereNotIn('br.suptype', [0, 7])
        ->select(
            DB::raw("CONCAT_WS('_',supplier_id,suptype) as id"),
            DB::raw('sum(br.amount) as bill_amount'),
            DB::raw('sum(br.total_paid) as paid_amount'),
            DB::raw("sum(case when e.date >= '". $_30days ."' then (br.amount - br.total_paid) else 0 end) as due_30"),
            DB::raw("sum(case when e.date >= '". $_60days ."' and e.date <= '". $_30days1."' then (br.amount - br.total_paid) else 0 end) as due_60"),
            DB::raw("sum(case when e.date >= '". $_90days ."' and e.date <= '". $_60days1."' then (br.amount - br.total_paid) else 0 end) as due_90"),
            DB::raw("sum(case when e.date < '". $_90days ."' and e.date > '2024-10-30' then (br.amount - br.total_paid) else 0 end) as due_120"),
            DB::raw('sum(br.amount - br.total_paid) as total'),
        )
        ->havingRaw('total > 0')
        ->when($supplier_id && $sup_type, function($q) use($supplier_id, $sup_type){
            $q->where('br.supplier_id', $supplier_id)->where('br.suptype', $sup_type);
        })
        ->when($date, function($q) use($date){
            $q->where('e.date', '<=', $date);
        })
        ->when($units, function($q) use ($units){
            $q->whereIn('br.unit_id', $units);
        })
        ->groupBy(DB::raw("CONCAT_WS('_',supplier_id,suptype)"))
        ->get();
        // ->keyBy('id');
        // dd($bill_type);
        if($bill_type && in_array($bill_type, [2, 3])){
            $brcv = [];
        }
        
        $rslt = DB::table('pms.billing_master as bm')
            ->join('pms.entries as e', 'e.subject_id', 'bm.id')            
            ->join('pms.purchase_orders as po', 'po.id', 'bm.po_id')
            ->where('e.subject_type', 'po-bill')
            ->where('e.date', '>', '2024-10-30')
            ->whereIn('bm.status', ['2', '4']) 
            ->whereIn('bm.payment_status', ['0', '1'])
            ->whereNotIn('bm.supplier_id', [0, 12])
            ->when($supplier_id, function($q) use($supplier_id){
                $q->where('bm.supplier_id', $supplier_id);
            })
            ->when($date, function($q) use($date){
                $q->where('e.date', '<=', $date);
            })
            ->when($units, function($q) use ($units){
                $q->whereIn('po.hr_unit_id', $units);
            })
            ->when($bill_type && in_array($bill_type, [2, 3, 10]), function($q) use($bill_type){
                if($bill_type == 2){
                    $q->where('po.project_id', '>', 0);
                } else if(in_array($bill_type, [3, 10])){
                    $q->where('po.project_id', 0);
                }
            })
            ->select(
                DB::raw("CONCAT_WS('_',supplier_id,'2') as id"),
                DB::raw('sum(bm.bill_amount) as bill_amount'),
                DB::raw('sum(bm.paid_amount) as paid_amount'),
                DB::raw("sum(case when e.date >= '". $_30days ."' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_30"),
                DB::raw("sum(case when e.date >= '". $_60days ."' and e.date <= '". $_30days1."' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_60"),
                DB::raw("sum(case when e.date >= '". $_90days ."' and e.date <= '". $_60days1."' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_90"),
                DB::raw("sum(case when e.date < '". $_90days ."' and e.date > '2024-10-30' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_120"),
                DB::raw('sum(bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) as total')
            )
            ->havingRaw('total > 0')
            ->groupBy(DB::raw("CONCAT_WS('_',supplier_id,'2')"))
            ->get();

        if($bill_type && in_array($bill_type, [6])){
            $rslt = [];
        }

        $merge_qry_sum = collect($brcv)->merge($rslt)->groupBy('id')->map(function($q,$id) use($get_suppliers){            
            $data['due_30'] =  $q->sum('due_30');
            $data['due_60'] =  $q->sum('due_60');
            $data['due_90'] = $q->sum('due_90');
            $data['due_120'] = $q->sum('due_120');
            $data['bill_amount'] = $q->sum('bill_amount');
            $data['paid_amount'] =  $q->sum('paid_amount');
            $data['total'] = $data['due_30'] + $data['due_60'] + $data['due_90'] + $data['due_120'];
            $data['name'] = $get_suppliers[$id]['name'];
            $data['id'] = $id;
            return $data;
        })->values();  
        
        // dd($merge_qry_sum);

        // $merge_qry_sum2 = collect($brcv)->merge($rslt);        
        // $merge_qry_summary =  $merge_qry_sum2->sum('due_30');
        // $merge_qry_summary +=  $merge_qry_sum2->sum('due_60');
        // $merge_qry_summary +=$merge_qry_sum2->sum('due_90');
        // $merge_qry_summary +=  $merge_qry_sum2->sum('due_120');
        // dd(collect($merge_qry_sum)->sum('total'),$merge_qry_summary);

        // $brcv_sum = collect($brcv);
        // $br_summary = $brcv_sum->sum('due_30');
        // $br_summary += $brcv_sum->sum('due_60');
        // $br_summary += $brcv_sum->sum('due_90');
        // $br_summary += $brcv_sum->sum('due_120');
        
        // $rslt_sum = collect($rslt);
        // $bm_summary = $rslt_sum->sum('due_30');
        // $bm_summary += $rslt_sum->sum('due_60');
        // $bm_summary += $rslt_sum->sum('due_90');
        // $bm_summary += $rslt_sum->sum('due_120');
        // dd($br_summary, $bm_summary, $br_summary + $bm_summary, $merge_qry_sum->sum('total'));

        // $clc = collect($new_arr);
        $total_due_30 = $merge_qry_sum->sum('due_30');
        $total_due_60 = $merge_qry_sum->sum('due_60');
        $total_due_90 = $merge_qry_sum->sum('due_90');
        $total_due_gt_90 = $merge_qry_sum->sum('due_120');
        $total_due = $merge_qry_sum->sum('total');

        $merge_qry_sum = $merge_qry_sum->toArray();
        usort($merge_qry_sum, function ($a, $b) {
            return strcmp($a['name'], $b['name']);
        });

        $data['rslt'] = $merge_qry_sum;
        $data['total'] = [
            'total_due' => $total_due,
            'due_30' => $total_due_30,
            'due_60' => $total_due_60,
            'due_90' => $total_due_90,
            'due_120' => $total_due_gt_90,
        ];
        // dd($data['total']);
        
        //unit summary query
        $brcv_unit_summary = DB::table('mbm_bt.bill_receive as br')
            ->join('pms.entries as e', 'e.subject_id', 'br.id')
            ->where('br.status', 9)
            ->where('br.supplier_id', '>', 0)
            ->where('e.subject_type', 'Bill Payable')
            ->where('e.date', '>', '2024-10-30')
            ->whereNotIn('br.suptype', [0, 7])
            ->when($supplier_id && $sup_type, function($q) use($supplier_id, $sup_type){
                $q->where('br.supplier_id', $supplier_id)->where('br.suptype', $sup_type);
            })
            ->when($date, function($q) use($date){
                $q->where('e.date', '<=', $date);
            })
            ->when($units, function($q) use ($units){
                $q->whereIn('br.unit_id', $units);
            })
            ->select(
                'br.unit_id',
                DB::raw("CONCAT_WS('_',supplier_id,suptype) as id"),
                DB::raw('sum(br.amount) as bill_amount'),
                DB::raw('sum(br.total_paid) as paid_amount'),
                DB::raw("sum(case when e.date >= '". $_30days ."' then (br.amount - br.total_paid) else 0 end) as due_30"),
                DB::raw("sum(case when e.date >= '". $_60days ."' and e.date <= '". $_30days1."' then (br.amount - br.total_paid) else 0 end) as due_60"),
                DB::raw("sum(case when e.date >= '". $_90days ."' and e.date <= '". $_60days1."' then (br.amount - br.total_paid) else 0 end) as due_90"),
                DB::raw("sum(case when e.date < '". $_90days ."' and e.date > '2024-10-30' then (br.amount - br.total_paid) else 0 end) as due_120"),
                DB::raw('sum(br.amount - br.total_paid) as total'),
            )
            ->havingRaw('total > 0')
            ->groupBy(DB::raw("CONCAT_WS('_',supplier_id,suptype)"))
            ->get()->groupBy('unit_id')->map(function($q){
                $br_sum = 0;
                $br_sum += $q->sum('due_30');
                $br_sum += $q->sum('due_60');
                $br_sum += $q->sum('due_90');
                $br_sum += $q->sum('due_120');

                return (Object) ['due_amount' => $br_sum];
            });
        
        if($bill_type && in_array($bill_type, [2, 3])){
            $brcv_unit_summary = [];
        }
        
        // $br_unit_sum = collect($brcv_unit_summary);
        // $br_unit_summary = $br_unit_sum->sum('due_30') > 0 ? $br_unit_sum->sum('due_30') : 0;
        // $br_unit_summary += $br_unit_sum->sum('due_60') > 0 ? $br_unit_sum->sum('due_60') : 0;
        // $br_unit_summary += $br_unit_sum->sum('due_90') > 0 ? $br_unit_sum->sum('due_90') : 0;
        // $br_unit_summary += $br_unit_sum->sum('due_120') > 0 ? $br_unit_sum->sum('due_120') : 0;

        $unit_summary = DB::table('pms.billing_master as bm')
            ->join('pms.entries as e', 'e.subject_id', 'bm.id')            
            ->join('pms.purchase_orders as po', 'po.id', 'bm.po_id')
            ->where('e.subject_type', 'po-bill')
            ->where('e.date', '>', '2024-10-30')
            ->whereIn('bm.status', ['2', '4']) 
            ->whereIn('bm.payment_status', ['0', '1'])
            ->whereNotIn('bm.supplier_id', [0, 12])
            ->when($supplier_id, function($q) use($supplier_id){
                $q->where('bm.supplier_id', $supplier_id);
            })
            ->when($date, function($q) use($date){
                $q->where('e.date', '<=', $date);
            })
            ->when($units, function($q) use ($units){
                $q->whereIn('po.hr_unit_id', $units);
            })
            ->when($bill_type && in_array($bill_type, [2, 3, 10]), function($q) use($bill_type){
                if($bill_type == 2){
                    $q->where('po.project_id', '>', 0);
                } else if(in_array($bill_type, [3, 10])){
                    $q->where('po.project_id', 0);
                }
            })
            ->select(
                'po.hr_unit_id',
                DB::raw("CONCAT_WS('_',supplier_id,'2') as id"),
                DB::raw('sum(bm.bill_amount) as bill_amount'),
                DB::raw('sum(bm.paid_amount) as paid_amount'),
                DB::raw("sum(case when e.date >= '". $_30days ."' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_30"),
                DB::raw("sum(case when e.date >= '". $_60days ."' and e.date <= '". $_30days1."' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_60"),
                DB::raw("sum(case when e.date >= '". $_90days ."' and e.date <= '". $_60days1."' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_90"),
                DB::raw("sum(case when e.date < '". $_90days ."' and e.date > '2024-10-30' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_120"),
                DB::raw('sum(bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) as total')
            )
            ->havingRaw('total > 0')
            ->groupBy(DB::raw("CONCAT_WS('_',supplier_id,'2')"))
            ->get()->groupBy('hr_unit_id')->map(function($q){
                $br_sum = 0;
                $br_sum += $q->sum('due_30');
                $br_sum += $q->sum('due_60');
                $br_sum += $q->sum('due_90');
                $br_sum += $q->sum('due_120');

                return (Object) ['due_amount' => $br_sum];
            });

        $uarr = collect();
        // Get all unique keys from both collections
        $allKeys = [];
        if($bill_type && in_array($bill_type, [2, 3])){
            $allKeys = $unit_summary->keys();
        } else if($bill_type && in_array($bill_type, [6])){
            $allKeys = $brcv_unit_summary->keys();
        } else {            
            $allKeys = $brcv_unit_summary->keys()->merge($unit_summary->keys())->unique();
        }
        
        foreach ($allKeys as $key) {
            $amountOne = $amountTwo = 0;
            if($bill_type && in_array($bill_type, [2, 3])){

            } else {
                $amountOne = optional($brcv_unit_summary->get($key))->due_amount ?? 0;
            }
            
            if($bill_type && in_array($bill_type, [6])){

            } else {
                $amountTwo = optional($unit_summary->get($key))->due_amount ?? 0;
            }
            
            // Use original key as array key, and include it in the object
            $uarr->put($key, (object)[
                'unit' => $get_units[$key]['hr_unit_short_name'],
                'due_amount' => $amountOne + $amountTwo,
            ]);
        }        
        $data['unit_summary'] = $uarr;
        $data['unit_summary_total'] = collect($uarr)->sum('due_amount');

        if($date || $supplier_id || $bill_type || $unit){
            // dd($date, $supplier_id, $bill_type, $unit);
            return $data;
        }
        
        $data['get_suppliers'] = $this->getSuppliers();
        $data['units'] = combineUnits();
        return view('accounting.backend.pages.reports.supplier-aging-report', $data);
    }

    public function supplier_aging_report_info(Request $e){
        // dd($e->all());
        $get_suppliers = $this->getSuppliers(1);
        $bill_type = $e->bill_type;
        $unit = request()->has('unit') ? request()->unit : '';

        $units = "";
        if($unit){
            if(in_array('-1', $unit)){
                $units = Unit::where('hr_unit_id', '<>', 5)->pluck('hr_unit_id')->toArray();
            } else if(in_array('-2', $unit)){
                $units = Unit::where('hr_unit_id', '<>', 5)->whereIn('hr_unit_id', [2, 8, 17])->pluck('hr_unit_id')->toArray();
            } else if(in_array('-3', $unit)){
                $units = Unit::where('hr_unit_id', '<>', 5)->whereNotIn('hr_unit_id', [2, 8, 17])->pluck('hr_unit_id')->toArray();
            } else {
                $units = $unit;
            }
        }
        
        $sup            = explode('_', $e->supplier_id);
        $supplier_id    = $sup[0];
        $suptype        = $sup[1];
        // dd($supplier_id, $suptype);
        $date           = $e->date;
        $previous = "";
        if($date && $date <= '2024-10-30'){
            $previous = 1;
        }
        
        if($previous){
            $date = '2024-10-30';
            $_30days = $_30days1 = $_60days = $_60days1 = $_90days = $date;
        } else {
            if(in_array($bill_type, [7, 8, 9])){
                $_30days = $date ? date('Y-m-d', strtotime('30 days', strtotime($date))) : date('Y-m-d', strtotime('30 days'));
                $_30days1 = $date ? date('Y-m-d', strtotime('31 days', strtotime($date))) : date('Y-m-d', strtotime('31 days'));
                $_60days = $date ? date('Y-m-d', strtotime('60 days', strtotime($date))) : date('Y-m-d', strtotime('60 days'));
                $_60days1 = $date ? date('Y-m-d', strtotime('61 days', strtotime($date))) : date('Y-m-d', strtotime('61 days'));
                $_90days = $date ? date('Y-m-d', strtotime('90 days', strtotime($date))) : date('Y-m-d', strtotime('90 days'));
            } else {
                $_30days = $date ? date('Y-m-d', strtotime('-30 days', strtotime($date))) : date('Y-m-d', strtotime('-30 days'));
                if($_30days <= '2024-10-30'){
                    $_30days = '2024-10-30';
                }
                $_30days1 = $date ? date('Y-m-d', strtotime('-31 days', strtotime($date))) : date('Y-m-d', strtotime('-31 days'));
                if($_30days1 <= '2024-10-30'){
                    $_30days1 = '2024-10-30';
                }
                $_60days = $date ? date('Y-m-d', strtotime('-60 days', strtotime($date))) : date('Y-m-d', strtotime('-60 days'));
                if($_60days <= '2024-10-30'){
                    $_60days = '2024-10-30';
                }
                $_60days1 = $date ? date('Y-m-d', strtotime('-61 days', strtotime($date))) : date('Y-m-d', strtotime('-61 days'));
                if($_60days1 <= '2024-10-30'){
                    $_60days1 = '2024-10-30';
                }
                $_90days = $date ? date('Y-m-d', strtotime('-90 days', strtotime($date))) : date('Y-m-d', strtotime('-90 days'));
                if($_90days <= '2024-10-30'){
                    $_90days = '2024-10-30';
                }    
            }            
        }  

        if($bill_type && in_array($bill_type, [7, 8, 9])){
            // dd(date('Y-m-d').'-'.$_30days, $_30days1.'-'.$_60days, $_60days1.'-'.$_90days);
            $po_bills = DB::table('pms.supplier_payments as sp')
            ->join('pms.purchase_orders as p', 'p.id', 'sp.purchase_order_id')
            ->whereDate('sp.pay_date', '>', date('Y-m-d'))
            ->where('sp.bill_type', 'po-advance')
            ->whereIn('sp.payment_status', ['0', '1'])
            ->whereNotIn('sp.supplier_id', [0, 12])
            ->where('sp.supplier_id', $supplier_id)
            ->when($units, function($q) use ($units){
                $q->whereIn('p.hr_unit_id', $units);
            })
            ->when($bill_type && in_array($bill_type, [7, 8]), function($q) use($bill_type){
                if($bill_type == 7){
                    $q->where('p.project_id', '>', 0);
                } else if($bill_type == 8){
                    $q->where('p.project_id', 0);
                }
            })
            ->select(
                'sp.id',                
                "sp.bill_number as notes",
                "p.reference_no as po_no",
                "p.project_id",
                DB::raw("DATE_FORMAT(sp.pay_date, '%Y-%m-%d') as date"),
                DB::raw('sum(sp.pay_amount) as bill_amount'),
                DB::raw("'po' as type"),
                DB::raw("'0' as paid_amount"),
                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) >= '". date('Y-m-d') ."' AND DATE(sp.pay_date) <= '". $_30days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_30"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) >= '". $_30days1 ."' AND DATE(sp.pay_date) <= '". $_60days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_60"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) >= '". $_60days1 ."' AND DATE(sp.pay_date) <= '". $_90days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_90"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) > '". $_90days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_120"),
                DB::raw('sum(sp.pay_amount) as amount')
            )
            ->havingRaw('amount > 0')
            ->groupBy('sp.id')
            ->orderBy('sp.pay_date', 'desc')
            ->get();
            
            $total_due_30 = $po_bills->sum('due_30');
            $total_due_60 = $po_bills->sum('due_60');
            $total_due_90 = $po_bills->sum('due_90');
            $total_due_gt_90 = $po_bills->sum('due_120');
            $total_due = $po_bills->sum('total');

            $merge_qry_sum = $po_bills->toArray();

            $data['rslt'] = $merge_qry_sum;
            $data['total'] = [
                'total_due' => $total_due,
                'due_30' => $total_due_30,
                'due_60' => $total_due_60,
                'due_90' => $total_due_90,
                'due_120' => $total_due_gt_90,
            ];
            
            return $data;
        }

        //local/project advance
        if($bill_type && in_array($bill_type, [4, 5])){
            $po_advance = DB::table('pms.supplier_payments as sp')
                ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
                ->select(
                    'sp.id as bill_id',
                    'sp.supplier_id',
                    'po.project_id',
                    'po.reference_no',
                    'sp.bill_number as notes',
                    'sp.pay_date as date',
                    DB::raw("SUM(sp.total_amount) as bill_amount"),
                    DB::raw("SUM(sp.vat_amount + sp.tax_amount + sp.paid_amount) as paid_amount"),

                    DB::raw("SUM(CASE WHEN DATE(sp.pay_date) >= '". $_30days ."' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_30"),
                    DB::raw("SUM(CASE WHEN DATE(sp.pay_date) >= '". $_60days ."' AND DATE(sp.pay_date) <= '". $_30days1 ."' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_60"),
                    DB::raw("SUM(CASE WHEN DATE(sp.pay_date) >= '". $_90days ."' AND DATE(sp.pay_date) <= '". $_60days1 ."' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_90"),
                    DB::raw("SUM(CASE WHEN DATE(sp.pay_date) < '". $_90days ."' AND DATE(sp.pay_date) > '2024-10-30' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_120")
                )
                ->where('sp.bill_type', 'po-advance')
                ->where('sp.paid_amount', '>', 0)
                ->where('sp.supplier_id', $supplier_id)
                ->when($date, function($q) use ($date) {
                    $q->whereDate('p.pay_date', '<=', $date);
                })
                ->when($units, function($q) use ($units) {
                    $q->whereIn('po.hr_unit_id', $units);
                })
                ->when($bill_type && in_array($bill_type, [4, 5]), function($q) use ($bill_type) {
                    if ($bill_type == 5) {
                        $q->where('po.project_id', '>', 0);
                    } elseif ($bill_type == 4) {
                        $q->where('po.project_id', 0);
                    }
                })
                ->whereDate('sp.pay_date', '>', '2024-10-30')
                ->groupBy('supplier_id')
                ->get()
                ->keyBy('supplier_id');

            $po_adjustment = DB::table('pms.supplier_payments as sp')
                ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
                ->select(
                    'sp.supplier_id',
                    DB::raw("SUM(sp.advance_adjustment) as adjustment"),

                    DB::raw("SUM(CASE WHEN DATE(sp.transection_date) >= '". $_30days ."' THEN sp.advance_adjustment ELSE 0 END) as due_30"),
                    DB::raw("SUM(CASE WHEN DATE(sp.transection_date) >= '". $_60days ."' AND DATE(sp.transection_date) <= '". $_30days1 ."' THEN sp.advance_adjustment ELSE 0 END) as due_60"),
                    DB::raw("SUM(CASE WHEN DATE(sp.transection_date) >= '". $_90days ."' AND DATE(sp.transection_date) <= '". $_60days1 ."' THEN sp.advance_adjustment ELSE 0 END) as due_90"),
                    DB::raw("SUM(CASE WHEN DATE(sp.transection_date) < '". $_90days ."' AND DATE(sp.transection_date) > '2024-10-30' THEN sp.advance_adjustment ELSE 0 END) as due_120")
                )
                ->where('sp.paid_amount', '>', 0)
                ->where('sp.advance_adjustment', '>', 0)
                ->where('sp.supplier_id', $supplier_id)
                ->when($date, function($q) use ($date) {
                    $q->whereDate('p.transection_date', '<=', $date);
                })
                ->when($units, function($q) use ($units) {
                    $q->whereIn('po.hr_unit_id', $units);
                })
                ->when($bill_type && in_array($bill_type, [4, 5]), function($q) use ($bill_type) {
                    if ($bill_type == 5) {
                        $q->where('po.project_id', '>', 0);
                    } elseif ($bill_type == 4) {
                        $q->where('po.project_id', 0);
                    }
                })
                ->whereDate('sp.transection_date', '>', '2024-10-30')
                ->groupBy('supplier_id')
                ->get()
                ->keyBy('supplier_id');

            $arr = [];
            foreach($po_advance as $k => $advance){
                if(isset($po_adjustment[$k])){
                    $balance = $po_advance[$k]->paid_amount - $po_adjustment[$k]->adjustment;
                    $due_30 = $po_advance[$k]->due_30 - $po_adjustment[$k]->due_30; 
                    $due_60 = $po_advance[$k]->due_60 - $po_adjustment[$k]->due_60; 
                    $due_90 = $po_advance[$k]->due_90 - $po_adjustment[$k]->due_90; 
                    $due_120 = $po_advance[$k]->due_120 - $po_adjustment[$k]->due_120; 
                    if($balance > 0){
                        $arr[] = [
                            'id' => (int) $advance->bill_id,
                            'type' => 'po',
                            'notes' => $advance->notes,
                            'project_id' => $advance->project_id,
                            'po_no' => $advance->reference_no,
                            'name' => '',
                            'date' => $advance->date,
                            'bill_amount' => $advance->bill_amount,
                            'paid_amount' => $advance->paid_amount,
                            'due_30' => $due_30,
                            'due_60' => $due_60,
                            'due_90' => $due_90,
                            'due_120' => $due_120,
                            'amount' => $balance
                        ];    
                    }
                }
            }
            
            $data['rslt'] = $arr;
            $clc = collect($arr);
            $data['total'] = [
                'due_30' => $clc->sum('due_30'),
                'due_60' => $clc->sum('due_60'),
                'due_90' => $clc->sum('due_90'),
                'due_120' => $clc->sum('due_120'),
                'bill_amount' => $clc->sum('bill_amount'),
                'paid_amount' => $clc->sum('paid_amount'),
                'due_amount' => $clc->sum('due_amount'),
            ];
            return $data;
        }
        
        $brcv = DB::table('mbm_bt.bill_receive as br')
        ->join('pms.entries as e', 'e.subject_id', 'br.id')
        ->where('br.status', 9)
        ->where('br.supplier_id', '>', 0)
        ->where('e.subject_type', 'Bill Payable')
        ->where('e.date', '>', '2024-10-30')
        ->whereNotIn('br.suptype', [0, 7])
        ->where('br.supplier_id', $supplier_id)
        ->where('br.suptype', $suptype)
        ->when($date, function($q) use($date){
            $q->where('e.date', '<=', $date);
        })
        ->when($units, function($q) use ($units){
            $q->whereIn('br.unit_id', $units);
        })
        ->select(
            'br.id as bill_id',
            'br.invoice_no as notes',
            'e.date as date',
            DB::raw("CONCAT_WS('_',supplier_id,suptype) as sid"),
            DB::raw('sum(br.amount) as bill_amount'),
            DB::raw('sum(br.total_paid) as paid_amount'),
            DB::raw("sum(case when e.date >= '". $_30days ."' then (br.amount - br.total_paid) else 0 end) as due_30"),
            DB::raw("sum(case when e.date >= '". $_60days ."' and e.date <= '". $_30days1."' then (br.amount - br.total_paid) else 0 end) as due_60"),
            DB::raw("sum(case when e.date >= '". $_90days ."' and e.date <= '". $_60days1."' then (br.amount - br.total_paid) else 0 end) as due_90"),
            DB::raw("sum(case when e.date < '". $_90days ."' and e.date > '2024-10-30' then (br.amount - br.total_paid) else 0 end) as due_120"),
            DB::raw('sum(br.amount - br.total_paid) as total'),
        )
        ->selectRaw("'sb' AS get_bill_type")
        ->havingRaw('total > 0')
        ->groupBy('br.id')
        ->get();

        $arr = [];
        foreach($brcv as $brcv_ftc){
            $sup_name = "";
            if(isset($get_suppliers[$brcv_ftc->sid])){
                $sup_name = $get_suppliers[$brcv_ftc->sid]['name'];
            }

            $dueAmount = 0;
            if($brcv_ftc->due_30 > 0){
                $dueAmount += $brcv_ftc->due_30;
            }

            if($brcv_ftc->due_60 > 0){
                $dueAmount += $brcv_ftc->due_60;
            }

            if($brcv_ftc->due_90 > 0){
                $dueAmount += $brcv_ftc->due_90;
            }

            if($brcv_ftc->due_120 > 0){
                $dueAmount += $brcv_ftc->due_120;
            }
            
            $arr[] = [
                'id' => (int) $brcv_ftc->bill_id,
                'type' => $brcv_ftc->get_bill_type,
                'notes' => $brcv_ftc->notes,
                'project_id' => '',
                'po_no' => '',
                'name' => $sup_name,
                'date' => $brcv_ftc->date,
                'bill_amount' => $brcv_ftc->bill_amount > 0 ? $brcv_ftc->bill_amount : 0,
                'paid_amount' => $brcv_ftc->paid_amount > 0 ? $brcv_ftc->paid_amount : 0,
                'due_30' => $brcv_ftc->due_30 > 0 ? $brcv_ftc->due_30 : 0,
                'due_60' => $brcv_ftc->due_60 > 0 ? $brcv_ftc->due_60 : 0,
                'due_90' => $brcv_ftc->due_90 > 0 ? $brcv_ftc->due_90 : 0,
                'due_120' => $brcv_ftc->due_120 > 0 ? $brcv_ftc->due_120 : 0,
                'amount' => $dueAmount > 0 ? $dueAmount : 0,
            ];
        }

        if($bill_type && !in_array($bill_type, [6, 10])){
            $arr = [];
        }
        
        if($suptype == 2){
            $rslt = DB::table('pms.billing_master as bm')
            ->join('pms.entries as e', 'e.subject_id', 'bm.id')            
            ->join('pms.purchase_orders as po', 'po.id', 'bm.po_id')
            ->where('e.subject_type', 'po-bill')
            ->where('e.date', '>', '2024-10-30')
            ->whereIn('bm.status', ['2', '4']) 
            ->whereIn('bm.payment_status', ['0', '1'])
            ->whereNotIn('bm.supplier_id', [0, 12])
            ->when($supplier_id, function($q) use($supplier_id){
                $q->where('bm.supplier_id', $supplier_id);
            })
            ->when($date, function($q) use($date){
                $q->where('e.date', '<=', $date);
            })
            ->when($units, function($q) use ($units){
                $q->whereIn('po.hr_unit_id', $units);
            })
            ->when($bill_type && in_array($bill_type, [2, 3, 10]), function($q) use($bill_type){
                if($bill_type == 2){
                    $q->where('po.project_id', '>', 0);
                } else if(in_array($bill_type, [3, 10])){
                    $q->where('po.project_id', 0);
                }
            })
            ->select(
                'bm.id',
                'bm.id as bill_id',
                'po.reference_no as po_no',
                'po.project_id',
                'bm.bill_no as notes',
                'e.date as date',
                DB::raw("CONCAT_WS('_',supplier_id,'2') as sid"),
                DB::raw('sum(bm.bill_amount) as bill_amount'),
                DB::raw('sum(bm.paid_amount) as paid_amount'),
                DB::raw("sum(case when e.date >= '". $_30days ."' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_30"),
                DB::raw("sum(case when e.date >= '". $_60days ."' and e.date <= '". $_30days1."' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_60"),
                DB::raw("sum(case when e.date >= '". $_90days ."' and e.date <= '". $_60days1."' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_90"),
                DB::raw("sum(case when e.date < '". $_90days ."' and e.date > '2024-10-30' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_120"),
                DB::raw('sum(bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) as total')
            )
            ->selectRaw("'po' AS get_bill_type")
            ->havingRaw('total > 0')
            ->groupBy('bm.id')
            ->get();
            
            if($bill_type && in_array($bill_type, [6])){
                $rslt = [];
            }
                
            foreach($rslt as $rslt_ftc){
                $dueAmount = 0;
                if($rslt_ftc->due_30 > 0){
                    $dueAmount += $rslt_ftc->due_30;
                }

                if($rslt_ftc->due_60 > 0){
                    $dueAmount += $rslt_ftc->due_60;
                }

                if($rslt_ftc->due_90 > 0){
                    $dueAmount += $rslt_ftc->due_90;
                }

                if($rslt_ftc->due_120 > 0){
                    $dueAmount += $rslt_ftc->due_120;
                }

                $arr[] = [
                    'id' => (int) $rslt_ftc->bill_id,
                    'type' => $rslt_ftc->get_bill_type,
                    'notes' => $rslt_ftc->notes,
                    'date' => $rslt_ftc->date,
                    'project_id' => $rslt_ftc->project_id,
                    'po_no' => $rslt_ftc->po_no,
                    // 'name' => $rslt_ftc->name,
                    'bill_amount' => $rslt_ftc->bill_amount > 0 ? $rslt_ftc->bill_amount : 0,
                    'paid_amount' => $rslt_ftc->paid_amount > 0 ? $rslt_ftc->paid_amount : 0,
                    'due_30' => $rslt_ftc->due_30 > 0 ? $rslt_ftc->due_30 : 0,
                    'due_60' => $rslt_ftc->due_60 > 0 ? $rslt_ftc->due_60 : 0,
                    'due_90' => $rslt_ftc->due_90 > 0 ? $rslt_ftc->due_90 : 0,
                    'due_120' => $rslt_ftc->due_120 > 0 ? $rslt_ftc->due_120 : 0,
                    'amount' => $dueAmount > 0 ? $dueAmount : 0,
                ];
            }
        }

        usort($arr, function ($a, $b) {
            return strcmp($a['date'], $b['date']);
        });

        $data['rslt'] = $arr;
        $clc = collect($arr);
        $data['total'] = [            
            'due_30' => $clc->sum('due_30'),
            'due_60' => $clc->sum('due_60'),
            'due_90' => $clc->sum('due_90'),
            'due_120' => $clc->sum('due_120'),
            'bill_amount' => $clc->sum('bill_amount'),
            'paid_amount' => $clc->sum('paid_amount'),
            'due_amount' => $clc->sum('due_amount'),
        ];
        return $data;
    }

    public function make_bill_paid($id, $type){
        if($type == 'po'){            
            $qry = BillingMaster::find((int) $id);
            $qry->payment_status = 2;
            $qry->paid_amount = $qry->sub_total_amount + $qry->vat_amount + $qry->tax_amount;
            $log = [];
            if($qry->log && count(json_decode($qry->log)) > 0){
                $log[] = json_decode($qry->log);
            }
            $log[] = 'Status Changed to Paid by '.auth()->user()->name.' ['.auth()->user()->associate_id.'] at '.now();
            $qry->log = json_encode($log);
            if($qry->save()){
                return response()->json([
                    'error' => false,
                    'msg' => 'Success'
                ]);
            }

            return response()->json([
                'error' => true,
                'msg' => 'Unable to update status'
            ]);
        }

        if($type == 'sb'){            
            $qry = BillReceive::find((int) $id);
            $qry->status = 16;
            $qry->total_paid = $qry->amount + $qry->vat_amount + $qry->tax_amount;
            $log = [];
            if($qry->log && count(json_decode($qry->log)) > 0){
                $log[] = json_decode($qry->log);
            }
            $log[] = 'Status Changed to Paid by '.auth()->user()->name.' ['.auth()->user()->associate_id.'] at '.now();
            $qry->log = json_encode($log);
            if($qry->save()){
                $uqry = MrCommonApproval::where('subject_id', $qry->id)->where('permission', 'like', '%settlement%');
                if($uqry->exists()){
                    $uqry->update([
                        'status' => 1
                    ]);
                }
                return response()->json([
                    'error' => false,
                    'msg' => 'Success'
                ]);
            }

            return response()->json([
                'error' => true,
                'msg' => 'Unable to update status'
            ]);
        }
        return response()->json([
            'error' => false,
            'id' => (int) $id,
            'type' => $type
        ]);
    }

    public function supplier_ledger_summary(){
        // $get_suppliers = $this->getSuppliers2();
        // return $get_suppliers;
        $fdt = $data['fdt'] = request()->has('fdt') ? request()->fdt : date('Y-m-01');
        $fcl = $data['fcl'] = request()->has('fcl') && request()->fcl == 'on' ? request()->fcl : '';
        $tdt = $data['tdt'] = request()->has('tdt') ? request()->tdt : date('Y-m-d');
        $unit = $data['unit'] = request()->has('unit') ? request()->unit : '';
        $coa = $data['coa'] = request()->has('coa') ? request()->coa : '';
        $data['units'] = Unit::where('hr_unit_id', '<>', 5)->orderBy('hr_unit_name', 'asc')->get();
        $data['unit_names'] = $unit ? Unit::whereIn('hr_unit_id', $unit)->pluck('hr_unit_short_name')->implode(', ') : '';
        $data['coas'] = ChartOfAccount::whereIn('id', [181,182,225,226,227,228,229,289,585,586,931])->get();

        //SupplierLedgers::with('coa')->whereNotNull('coa_id')->where('coa_id', '!=', '')->groupBy('coa_id')->get();
        // return $data['coas'];
        //ChartOfAccount::whereIn('id', [181,182,225,226,227,228,229,289,931])->get();
        //SupplierLedgers::with('coa')->whereNotNull('coa_id')->where('coa_id', '!=', '')->groupBy('coa_id')->get();
        //return $data['coas'];

        $suppliers = $this->getSuppliers2($fcl); //FCLCustomer::orderBy('name', 'asc')->get();
        // return $suppliers;
        // $suppliers = Suppliers::orderBy('name', 'asc')->get();
        // $customer_ids = collect($suppliers)->pluck('id')->all();
        // return $suppliers;

        $openingBalance = $fdt ? SupplierLedgers::with(['entry.unit'])
            ->when($unit, function($q) use ($unit){
                $q->whereHas('entry.unit', function($r) use ($unit){
                    $r->whereIn('unit_id', $unit);
                });
            })
            ->when($coa, function($q) use ($coa){
                $q->where('coa_id', $coa);
            })
            ->when($fcl, function($q){
                $q->where('supplier_type', 11);
            })
            ->where('date', '<', $fdt)
            ->where('date', '>=', '2024-10-31')
            // ->where('date', '>', '2024-10-30')
            ->whereNotIn('supplier_type', [0, 7])
            ->where('supplier_id', '>', 0)
            ->where('entry_id', '>', 0)
            ->where('notes', 'not like', '%GRN NO ::%')
            ->selectRaw("SUM(debit)-SUM(credit) as opening, supplier_id, supplier_type,CONCAT(supplier_id, '_',supplier_type) as gkey")
            ->groupBy('gkey')
            ->pluck('opening', 'gkey')
            ->toArray() : [];
        // return $openingBalance;

        if($fdt <= '2024-10-31'){
            $fdt = '2024-10-31';
        }

        $supplierBalance = SupplierLedgers::with(['entry.unit'])
            ->when($unit, function($q) use ($unit){
                $q->whereHas('entry.unit', function($r) use ($unit){
                    $r->whereIn('unit_id', $unit);
                });
            })
            ->when($coa, function($q) use ($coa){
                $q->where('coa_id', $coa);
            })
            ->when($fcl, function($q){
                $q->where('supplier_type', 11);
            })
            ->when($fdt && $tdt, function($q) use ($fdt,$tdt){
                $q->whereBetween('date',[$fdt,$tdt]);
            })
            ->where('date', '>=', '2024-10-31')
            ->whereNotIn('supplier_type', [0, 7])
            ->where('supplier_id', '>', 0)
            ->where('entry_id', '>', 0)
            ->where('notes', 'not like', '%GRN NO ::%')
            ->selectRaw("SUM(debit) as debit, SUM(credit) as credit, supplier_id, supplier_type,CONCAT(supplier_id, '_',supplier_type) as gkey")
            ->groupBy('gkey')
            ->get()
            ->keyBy('gkey');        
        // return $supplierBalance;

        $arr = [];
        foreach($suppliers as $k => $ftc){
            $op_bal = isset($openingBalance[$k]) ? (int) $openingBalance[$k] : 0;
            $op_bal = $ftc['op_bal'] > 0 ? $op_bal + $ftc['op_bal'] : $op_bal - $ftc['op_bal'];
            $tr_dr = isset($supplierBalance[$k]) ? (int) $supplierBalance[$k]['debit'] : 0;
            $tr_cr = isset($supplierBalance[$k]) ? (int) $supplierBalance[$k]['credit'] : 0;
            $cl_bal = $op_bal + $tr_dr - $tr_cr;
            if($op_bal <> 0 || $tr_dr <> 0 || $tr_cr <> 0 || $cl_bal <> 0){
                $arr[] = [
                    'id' => $ftc['id'],
                    'name' => $ftc['name'].' ['.str_replace('_', '-', $ftc['id']).'] ',
                    'ob' => $op_bal,
                    'dr' => $tr_dr,
                    'cr' => $tr_cr,
                    'cb' => $cl_bal
                ];
            }
        }

        // Sort by 'name' alphabetically
        usort($arr, function ($a, $b) {
            return strcmp($a['name'], $b['name']);
        });
        
        $data['qry'] = $arr;
        return view('accounting.backend.pages.reports.supplier-summary-report', $data);
    }

    //1=Merchandise Supplier,
    //2=PMS Supplier,
    //3=Transport Supplier,
    //4=Shipping Company,
    //5=Export Forwarder,
    //6=Insurance Company,
    //7=Transport Vehicle,
    //8=CnfAgent,
    //9=Buyer,
    //10=Sub Contract,
    //11=FCL Supplier,
    //12=Utilities,
    //13=Office & Factory Rent Suppliers,
    //14=Receivable Local Supplier,
    //15=License Renewal Suppliers,
    //16=MCon Trading Suppliers

    public function getLedgerSuppliers($coa_id){
        $qry = SupplierLedgers::where('coa_id', $coa_id)
        ->where('entry_id', '>', 0)
        ->select(
            'supplier_id',
            'supplier_type',
            DB::raw("CONCAT(supplier_id, '_', supplier_type) as sup_group")
        )
        ->groupBy(DB::raw("CONCAT(supplier_id, '_', supplier_type)"))
        ->get()
        ->keyBy('sup_group');
        $sups = $this->getSuppliers2();
        $arr = [];
        foreach($qry as $ftc){
            if(isset($sups[$ftc->sup_group]) && $sups[$ftc->sup_group]['id'] == $ftc->sup_group){
                $arr[] = [
                    'id' => $ftc->sup_group,
                    'name' => $sups[$ftc->sup_group]['name']
                ];
            }
        }
        return $arr;
    }

    public function getSuppliers2($fcl = null){
        $sup1 = DB::table('mr_supplier as s')
            ->join('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.sup_id')
            ->select('s.sup_id as id', 's.sup_name as name', DB::raw("CONCAT_WS('_',sl.supplier_id,1) as sup_group"))
            ->selectRaw("'1' AS stype")
            ->where('sl.supplier_type', 1)
            ->groupBy('sl.supplier_id')
            ->get()
            ->toArray();
        $sup2 = DB::table('pms.suppliers as s')
            ->join('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.id')
            ->select('s.id', 's.name', DB::raw("CONCAT_WS('_',sl.supplier_id,2) as sup_group"))
            ->selectRaw("'2' AS stype")
            ->where('sl.supplier_type', 2)
            ->where('s.id', '<>', 12)
            ->groupBy('sl.supplier_id')
            ->get()
            ->toArray();
        $sup3 = DB::table('mbm_transport.tr_suppliers as s')
            ->join('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.id')
            ->select('s.id', 's.name', DB::raw("CONCAT_WS('_',sl.supplier_id,3) as sup_group"))
            ->selectRaw("'3' AS stype")
            ->where('sl.supplier_type', 3)
            ->groupBy('sl.supplier_id')
            ->get()
            ->toArray();
        $sup4 = DB::table('mbmcomm.setup_shipping_company_name as s')
            ->join('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.id')
            ->select('s.id', 's.ship_company_name as name', DB::raw("CONCAT_WS('_',sl.supplier_id,4) as sup_group"))
            ->selectRaw("'4' AS stype")
            ->where('sl.supplier_type', 4)
            ->groupBy('sl.supplier_id')
            ->get()
            ->toArray();
        $sup5 = DB::table('mbmcomm.export_forwarder as s')
            ->join('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.id')
            ->select('s.id', 's.name', DB::raw("CONCAT_WS('_',sl.supplier_id,5) as sup_group"))
            ->selectRaw("'5' AS stype")
            ->where('sl.supplier_type', 5)
            ->groupBy('sl.supplier_id')
            ->get()
            ->toArray();
        $sup6 = DB::table('mbmcomm.setup_insurance_company_name as s')
            ->join('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.id')
            ->select('s.id', 's.company_name as name', DB::raw("CONCAT_WS('_',sl.supplier_id,6) as sup_group"))
            ->selectRaw("'6' AS stype")
            ->where('sl.supplier_type', 6)
            ->groupBy('sl.supplier_id')
            ->get()
            ->toArray();
        $sup8 = DB::table('mbmcomm.setup_cnf_agent_master as s')
            ->join('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.id')
            ->select('s.id', 's.agent_name as name', DB::raw("CONCAT_WS('_',sl.supplier_id,8) as sup_group"))
            ->selectRaw("'8' AS stype")
            ->where('sl.supplier_type', 8)
            ->whereNotIn('s.id', [2, 7, 8])
            ->groupBy('sl.supplier_id')
            ->get()
            ->toArray();
        $sup9 = DB::table('mr_buyer as s')
            ->join('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.b_id')
            ->select('s.b_id as id', 's.b_name as name', DB::raw("CONCAT_WS('_',sl.supplier_id,9) as sup_group"))
            ->selectRaw("'9' AS stype")
            ->where('sl.supplier_type', 9)
            ->groupBy('sl.supplier_id')
            ->get()
            ->toArray();
        $sup10 = DB::table('sub_contract_supplier as s')
            ->join('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.id')
            ->select('s.id', 's.sup_name as name', DB::raw("CONCAT_WS('_',sl.supplier_id,10) as sup_group"))
            ->selectRaw("'10' AS stype")
            ->where('sl.supplier_type', 10)
            ->groupBy('sl.supplier_id')
            ->get()
            ->toArray();
        if($fcl){
            $sup11 = DB::table('pythondb.contact_customer as s')
                ->leftJoin('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.id')
                ->select('s.id', 's.name', 's.opening_balance', DB::raw("CONCAT_WS('_',sl.supplier_id,11) as sup_group"))
                ->selectRaw("'11' AS stype")
                // ->where('sl.supplier_type', 11)
                ->groupBy('sl.supplier_id')
                ->get()
                ->toArray();
            $rslt = $sup11; 
        } else {
            $rslt = array_merge($sup1,$sup2,$sup3,$sup4,$sup5,$sup6,$sup8+$sup9,$sup10);
        }
        
        $arr = [];
        foreach($rslt as $k => $f){
            $arr[$f->sup_group] = [
                'id' => $f->sup_group,
                'name' => ltrim(rtrim($f->name, ' '), ' '),
                'op_bal' => isset($f->opening_balance) && $f->opening_balance <> 0 ? $f->opening_balance : 0
            ];
        }

        // Sort by 'name' alphabetically
        // usort($arr, function ($a, $b) {
        //     return strcmp($a['name'], $b['name']);
        // });

        return $arr;
    }

    public function getSuppliers($type = null){
        $sup1 = MrSupplier::select('sup_id as id', 'sup_name as name', DB::raw("CONCAT_WS('_',sup_id,1) as sup_group"))->selectRaw("'1' AS stype")->get()->toArray();
        $sup2 = Suppliers::select('id', 'name', DB::raw("CONCAT_WS('_',id,2) as sup_group"))->selectRaw("'2' AS stype")->get()->toArray();
        $sup3 = TrSupplier::select('id', 'name', DB::raw("CONCAT_WS('_',id,3) as sup_group"))->selectRaw("'3' AS stype")->get()->toArray();
        $sup4 = ShippingCompany::select('id', 'short_name as name', DB::raw("CONCAT_WS('_',id,4) as sup_group"))->selectRaw("'4' AS stype")->get()->toArray();
        $sup5 = ExportForwarder::select('id', 'name', DB::raw("CONCAT_WS('_',id,5) as sup_group"))->selectRaw("'5' AS stype")->get()->toArray();
        $sup6 = InsuranceCompany::select('id', 'company_name as name', DB::raw("CONCAT_WS('_',id,6) as sup_group"))->selectRaw("'6' AS stype")->get()->toArray();
        $sup7 = TrVehicle::select('id', 'vehicle_no as name', DB::raw("CONCAT_WS('_',id,7) as sup_group"))->selectRaw("'7' AS stype")->get()->toArray();
        $sup8 = CnfAgent::select('id', 'agent_name as name', DB::raw("CONCAT_WS('_',id,8) as sup_group"))->selectRaw("'8' AS stype")->get()->toArray();
        $sup9 = MrBuyer::select('b_id as id', 'b_name as name', DB::raw("CONCAT_WS('_',b_id,9) as sup_group"))->selectRaw("'9' AS stype")->get()->toArray();
        $sup10 = SubContractSupplier::select('id', 'sup_name as name', DB::raw("CONCAT_WS('_',id,10) as sup_group"))->selectRaw("'10' AS stype")->get()->toArray();
        $sup11 = FCLCustomer::select('id', 'name', DB::raw("CONCAT_WS('_',id,11) as sup_group"))->selectRaw("'11' AS stype")->get()->toArray();
        $sup12 = Utilities::select('id', 'name', DB::raw("CONCAT_WS('_',id,12) as sup_group"))->selectRaw("'12' AS stype")->get()->toArray();
        $sup13 = OfficeFactoryRentSupplier::select('id', 'name', DB::raw("CONCAT_WS('_',id,13) as sup_group"))->selectRaw("'13' AS stype")->get()->toArray();
        $sup15 = LicenseRenewalSupplier::select('id', 'name', DB::raw("CONCAT_WS('_',id,15) as sup_group"))->selectRaw("'15' AS stype")->get()->toArray();
        $rslt = array_merge($sup1,$sup2,$sup3,$sup4,$sup5,$sup6,$sup7,$sup8+$sup9,$sup10,$sup11,$sup12,$sup13,$sup15);
        $arr = [];
        foreach($rslt as $k => $f){
            if($type){
                $arr[$f['sup_group']] = [
                    'id' => $f['sup_group'],
                    'name' => ltrim(rtrim($f['name'], ' '), ' '),
                ];    
            } else {
                $arr[] = [
                    'id' => $f['sup_group'],
                    'name' => ltrim(rtrim($f['name'], ' '), ' '),
                ];
            }            
        }

        // usort($arr, function($a, $b) {
        //     return strcmp($a['name'], $b['name']); // for object properties
        // });
        return $arr;
    }
}
