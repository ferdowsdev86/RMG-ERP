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

// use Illuminate\Database\Eloquent\Builder;
use App\Models\PmsModels\SupplierPayment;
use App\Models\PmsModels\Purchase\PurchaseOrder;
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
            $unit_ids = request()->has('unit_ids') ? request()->unit_ids : "";
            $get_units = "";
            if($unit_ids){
                $unit_ids = explode(",", $unit_ids);
                sort($unit_ids);
                $get_units = Unit::whereIn('hr_unit_id', $unit_ids)->orderBy('hr_unit_short_name', 'asc')->pluck('hr_unit_short_name')->implode(', ');
            }
            
            $queries = SupplierLedgers::with(['entry.unit'])
            ->when($unit_ids && !empty($unit_ids), function($q) use ($unit_ids){                
                $q->whereHas('entry', function($p) use ($unit_ids){
                    $p->whereIn('unit_id', $unit_ids);
                });
            })
            ->where('supplier_id', $supplier_id)
            ->where('supplier_type', $supplier_type)
            ->whereBetween('date', [$from_date, $to_date])
            ->orderBy('date','asc')
            ->get()
            ->map(function($q){
                return (Object)[
                    'date' => $q->date,
                    'debit' => $q->debit,
                    'credit' => $q->credit,
                    'unit' => $q->entry->unit->hr_unit_short_name,
                    'entry_id' => $q->entry_id,
                    'notes' => $q->notes,
                    'code' => $q->entry ? $q->entry->code : '',
                    'subject_type' => $q->entry ? $q->entry->subject_type : '',
                    'json_details' => $q->entry ? $q->entry->json_details : '',
                    'entry_type' => isset($q->entry->entryType) ? $q->entry->entryType->name : ''
                ];
            })
            ->sortBy('unit_id')->groupBy('unit_id')->map(function($q){
                return (Object)[
                    'unit' => $q ? $q->first()->unit : '',
                    'items' => $q ? collect($q)->sortBy('date') : '',
                    'debit' => $q ? $q->sum('debit') : '',
                    'credit' => $q ? $q->sum('credit') : ''
                ];
            });

            $supplier_ob = 0;
            if ($supplier_type == "1") {
                $selected_supplier = MrSupplier::select('sup_name as name')->find($supplier_id);
            } elseif ($supplier_type == "3") {
                $selected_supplier = TrSupplier::select('name')->find($supplier_id);
            } elseif ($supplier_type == "4") {
                $selected_supplier = ShippingCompany::select('short_name as name')->find($supplier_id);
            } elseif ($supplier_type == "5") {
                $selected_supplier = ExportForwarder::select('name')->find($supplier_id);
            } elseif ($supplier_type == "6") {
                $selected_supplier = InsuranceCompany::select('company_name as name')->find($supplier_id);
            } elseif ($supplier_type == "7") {
                $selected_supplier = TrVehicle::select('vehicle_no as name')->find($supplier_id);
            } elseif ($supplier_type == "8") {
                $selected_supplier = CnfAgent::select('agent_name as name')->find($supplier_id);
            } elseif ($supplier_type == "9") {
                $selected_supplier = MrBuyer::select('b_name as name')->where('b_id',$supplier_id)->first();
            } elseif ($supplier_type == "10") {
                $selected_supplier = SubContractSupplier::select('sup_name as name')->find($supplier_id);
            } elseif ($supplier_type == "11") {
                $selected_supplier = FCLCustomer::select('name')->find($supplier_id);
                $supplier_ob = $selected_supplier ? $selected_supplier->opening_balance : 0;
            } elseif ($supplier_type == "12") {
                $selected_supplier = Utilities::select('name')->find($supplier_id);
            } elseif ($supplier_type == "13") {
                $selected_supplier = OfficeFactoryRentSupplier::select('name')->find($supplier_id);
            } elseif ($supplier_type == "15") {
                $selected_supplier = LicenseRenewalSupplier::select('name')->find($supplier_id);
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

            $ledgers = SupplierLedgers::with(['entry', 'entry.unit', 'entry.entryType'])
            ->when($unit_ids && !empty($unit_ids), function($q) use ($unit_ids){                            
                $q->whereHas('entry', function($p) use ($unit_ids){
                    $p->whereIn('unit_id', $unit_ids);
                });
            })
            ->where('supplier_id', $supplier_id)
            ->where('supplier_type', $supplier_type);
            if($coa){
                $ledgers = $ledgers->where('coa_id', $coa);
            }

            $ledgers = $ledgers->whereBetween('date', [$from_date, $to_date])
            ->orderBy('date', 'asc')
            ->get();

            $ledgerHeads = SupplierLedgers::with('coa')->select('coa_id')->where('coa_id', '>', 0)->groupBy('coa_id')->get();
            //return $ledgerHeads;
            $ledger_balance = SupplierLedgers::with(['entry', 'entry.unit'])
            ->when($unit_ids && !empty($unit_ids), function($q) use ($unit_ids){                            
                $q->whereHas('entry', function($p) use ($unit_ids){
                    $p->whereIn('unit_id', $unit_ids);
                });
            })
            ->where('supplier_id', $supplier_id)
            ->where('supplier_type', $supplier_type)
            ->whereDate('date', '<', $from_date);

            if($coa){
                $ledger_balance = $ledger_balance->where('coa_id', $coa);
            }
            $ledger_balance = $ledger_balance->get();
            $ledger_balance_collects = collect($ledger_balance);
            $supplier_ob = $ledger_balance_collects->sum('debit') - $ledger_balance_collects->sum('credit') + $supplier_ob;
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
                    'unit' => $ledger->entry->unit->hr_unit_short_name,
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

            $units = Unit::where('hr_unit_id', '<>', 5)->orderBy('hr_unit_short_name', 'asc')->get(['hr_unit_id', 'hr_unit_short_name']);
            // return $units;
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
                'queries' => $queries,
                'supplier_ob' => $supplier_ob,
                'total_debit' => $total_debit,
                'total_credit' => $total_credit,
                'closing_balance' => $closing_balance,
                'ledgerHeads' => $ledgerHeads,
                'units' => $units,
                'get_units' => $get_units,
                'unit_ids' => $unit_ids
            ];

            return view('pms.backend.pages.accounts.supplier-ledger-list', $data);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function supplier_ledger_summary(){
        $fdt = $data['fdt'] = request()->has('fdt') ? request()->fdt : '';
        $tdt = $data['tdt'] = request()->has('tdt') ? request()->tdt : '';
        $unit = $data['unit'] = request()->has('unit') ? request()->unit : '';
        $coa = $data['coa'] = request()->has('coa') ? request()->coa : '';
        $data['units'] = Unit::where('hr_unit_id', '<>', 5)->orderBy('hr_unit_name', 'asc')->get();
        $data['coas'] = SupplierLedgers::with('coa')->whereNotNull('coa_id')->where('coa_id', '!=', '')->groupBy('coa_id')->get();
        // return $data['coas'];

        $fcl_customers = FCLCustomer::orderBy('name', 'asc')->get();
        $fcl_cutomer_ids = $fcl_customers->pluck('id')->all();
        $openingBalance = $fdt ? SupplierLedgers::with(['entry.unit'])
            ->when($unit, function($q) use ($unit){
                $q->whereHas('entry.unit', function($r) use ($unit){
                    $r->where('unit_id', $unit);
                });
            })
            ->when($coa, function($q) use ($coa){
                $q->where('coa_id', $coa);
            })
            ->where('supplier_type', 11)
            ->whereIn('supplier_id',  $fcl_cutomer_ids)
            ->where('date','<',$fdt)
            ->selectRaw("SUM(debit)-SUM(credit) as opening,supplier_id")
            ->groupBy('supplier_id')
            ->pluck('opening','supplier_id')
            ->toArray() : [];
        $supplierBalance = SupplierLedgers::with(['entry.unit'])
            ->when($unit, function($q) use ($unit){
                $q->whereHas('entry.unit', function($r) use ($unit){
                    $r->where('unit_id', $unit);
                });
            })
            ->when($coa, function($q) use ($coa){
                $q->where('coa_id', $coa);
            })
            ->where('supplier_type', 11)
            ->whereIn('supplier_id',  $fcl_cutomer_ids)
            ->when($fdt && $tdt, function($q) use ($fdt,$tdt){
                $q->whereBetween('date',[$fdt,$tdt]);
            })
            ->selectRaw("SUM(debit) as debit,SUM(credit) as credit,supplier_id")
            ->groupBy('supplier_id')
            ->get()
            ->keyBy('supplier_id');
            
        $data['qry'] = [];
        $sl = 1;
        foreach($fcl_customers as $ftc){
            $bt = $ftc->balance_type;
            $ob = ($ftc->opening_balance ?? 0)+($openingBalance[$ftc->id]??0);
            $dr = $supplierBalance[$ftc->id]->debit ?? 0;
            $cr = $supplierBalance[$ftc->id]->credit ?? 0;
            $cb = $bt == 'D' ? $ob + $dr - $cr : -$ob + $dr - $cr;

            if($ob != 0 || $dr != 0 || $cr != 0 || $cb != 0){
                $data['qry'][] = (object) [
                    'sl' => $sl++,
                    'name' => $ftc->name,
                    'ob' => $ob,
                    'dr' => $dr,
                    'cr' => $cr,
                    'cb' => $cb
                ];
            }
        }

        return view('accounting.backend.pages.reports.supplier-summary-report', $data);
    }

    public function supplier_aging_report(){
        $today = date('Y-m-d');
        $_30days = date('Y-m-d', strtotime('-30 days'));
        $_30days1 = date('Y-m-d', strtotime('-31 days'));
        $_60days = date('Y-m-d', strtotime('-60 days'));
        $_60days1 = date('Y-m-d', strtotime('-61 days'));
        $_90days = date('Y-m-d', strtotime('-90 days'));

        $sups = $this->getSuppliers();

        $qry = SupplierLedgers::select(
            DB::raw("CONCAT_WS('_',supplier_id,supplier_type) as sup_type"),
            DB::raw("sum(case when date > '". $_30days ."' then (debit - credit) else 0 end) as due_30"),
            DB::raw("sum(case when date > '". $_60days ."' and date < '". $_30days1."' then (debit - credit) else 0 end) as due_60"),
            DB::raw("sum(case when date >= '". $_90days ."' and date < '". $_60days1."' then (debit - credit) else 0 end) as due_90"),
            DB::raw("sum(case when date < '". $_90days ."' then (debit - credit) else 0 end) as due_120")
        )
        ->where('supplier_id', '>', 0)
        ->whereNotIn('coa_id', [585, 586])
        ->whereNotIn('supplier_type', [7])
        ->groupBy('supplier_id', 'supplier_type')
        ->get();

        $rslt = [];
        $total_due_30 = $total_due_60 = $total_due_90 = $total_due_gt_90 = $total_due = 0;
        foreach($qry as $ftc){
            $sup_name = "";
            foreach($sups as $ftc2){
                if($ftc->sup_type == $ftc2['id']){
                    $sup_name = $ftc2['name'];
                }                
            }
            if($sup_name){
                $total = 0; 
                if($ftc->due_30 > 0){
                    $total += $ftc->due_30; 
                    $total_due_30 += $ftc->due_30;
                }

                if($ftc->due_60 > 0){
                    $total += $ftc->due_60; 
                    $total_due_60 += $ftc->due_60;
                }

                if($ftc->due_90 > 0){
                    $total += $ftc->due_90; 
                    $total_due_90 += $ftc->due_90;
                }

                if($ftc->due_120 > 0){
                    $total += $ftc->due_120;
                    $total_due_gt_90 += $ftc->due_120;
                }

                if($total > 0){
                    $total_due += $total;
                    $rslt[] = [
                        'id' => $ftc->sup_type,
                        'name' => $sup_name,
                        'address' => '',
                        'due_30' => $ftc->due_30 > 0 ? number_format($ftc->due_30) : 0,
                        'due_60' => $ftc->due_60 > 0 ? number_format($ftc->due_60) : 0,
                        'due_90' => $ftc->due_90 > 0 ? number_format($ftc->due_90) : 0,
                        'due_120' => $ftc->due_120 > 0 ? number_format($ftc->due_120) : 0,
                        'total' => number_format($total),
                    ];
                }
            }
        }
        
        return $rslt;

        $unit_summary = DB::table('pms.supplier_payments as ss')
        ->join('pms.purchase_orders as po', 'po.id', 'ss.purchase_order_id')
        ->join('hr_unit as unit', 'unit.hr_unit_id', 'po.hr_unit_id')
        ->select(
            'unit.hr_unit_short_name as unit',
            DB::raw("sum(ss.bill_amount) as amount"),
            DB::raw("sum(ss.pay_amount) as pay_amount"),
        )
        //->havingRaw('amount > 0')
        ->whereIn('ss.payment_status', [0, 1])
        ->groupBy('po.hr_unit_id')
        ->get();

        // $suppliers = DB::table('pms.supplier_payments as ss')
        //     ->join('pms.suppliers as s', 's.id', 'ss.supplier_id')
        //     ->leftJoin('pms.supplier_addresses as adrs', 'adrs.supplier_id', 's.id')
        //     ->select(
        //         's.id',
        //         's.name',
        //         'adrs.address',
        //         DB::raw("sum(case when ss.created_at > '". $_30days ." 00:00:00' then ss.bill_amount - (case when ss.paid_amount then ss.paid_amount else 0 end) else 0 end) / 2 due_30"),
        //         DB::raw("sum(case when ss.created_at > '". $_60days ." 00:00:00' and ss.created_at < '". $_30days1." 23:59:59' then ss.bill_amount - (case when ss.paid_amount then ss.paid_amount else 0 end) else 0 end) / 2 due_60"),
        //         DB::raw("sum(case when ss.created_at >= '". $_90days ." 00:00:00' and ss.created_at < '". $_60days1." 23:59:59' then ss.bill_amount - (case when ss.paid_amount then ss.paid_amount else 0 end) else 0 end) / 2 due_90"),
        //         DB::raw("sum(case when ss.created_at < '". $_90days ." 00:00:00' then ss.bill_amount - (case when ss.paid_amount then ss.paid_amount else 0 end) else 0 end) / 2 due_120"),
        //     )
        //     ->where('ss.bill_amount', '>', 0)
        //     ->whereIn('ss.payment_status', [0, 1])
        //     ->havingRaw('due_30 > 0')
        //     ->orHavingRaw('due_60 > 0')
        //     ->orHavingRaw('due_90 > 0')
        //     ->orHavingRaw('due_120 > 0')
        //     ->groupBy('ss.supplier_id')
        //     ->orderBy('s.name', 'asc')
        //     ->get();

        // $data = [];
        // $total_due_30 = $total_due_60 = $total_due_90 = $total_due_gt_90 = $total_due = 0;
        // foreach($suppliers as $supplier){
        //     $total_due_30 += $supplier->due_30;
        //     $total_due_60 += $supplier->due_60;
        //     $total_due_90 += $supplier->due_90;
        //     $total_due_gt_90 += $supplier->due_120;
        //     $total_due += $supplier->due_30 + $supplier->due_60 + $supplier->due_90 + $supplier->due_120;

        //     $data[] = [
        //         'id' => $supplier->id,
        //         'name' => $supplier->name,
        //         'address' => $supplier->address,
        //         'total' => number_format($supplier->due_30 + $supplier->due_60 + $supplier->due_90 + $supplier->due_120),
        //         'due_30' => number_format($supplier->due_30),
        //         'due_60' => number_format($supplier->due_60),
        //         'due_90' => number_format($supplier->due_90),
        //         'due_120' => number_format($supplier->due_120),
        //     ];
        // }

        $data['suppliers'] = $rslt;// $data;
        $data['supplier_data'] = DB::table('pms.supplier_payments as ss')
            ->join('pms.suppliers as s', 's.id', 'ss.supplier_id')
            ->where('ss.bill_amount', '>', 0)
            ->whereIn('ss.payment_status', [0, 1])
            ->groupBy('ss.supplier_id')
            ->orderBy('s.name', 'asc')
            ->select('s.name', 's.id')
            ->get();
        $data['total'] = [
            'total_due' => number_format($total_due),
            'due_30' => number_format($total_due_30),
            'due_60' => number_format($total_due_60),
            'due_90' => number_format($total_due_90),
            'due_120' => number_format($total_due_gt_90),
        ];
        $data['unit_summary'] = $unit_summary;
        $data['unit_summary_total'] = $unit_summary->sum('amount');

        //new codes
        $data['get_suppliers'] = $this->getSuppliers();
        //return $data;
        return view('accounting.backend.pages.reports.supplier-aging-report', $data);
    }

    public function supplier_aging_report_info(Request $e){
        $sup            = explode('_', $e->supplier_id);
        $supplier_id    = $sup[0];
        $supplier_type  = $sup[1];
        $date           = $e->date;
        $_30days        = date('Y-m-d', strtotime('-30 days'));
        $_30days1       = date('Y-m-d', strtotime('-31 days'));
        $_60days        = date('Y-m-d', strtotime('-60 days'));
        $_60days1       = date('Y-m-d', strtotime('-61 days'));
        $_90days        = date('Y-m-d', strtotime('-90 days'));

        $data['days_90'] = $_90days;
        $data['data'] = SupplierLedgers::select(
            'date',
            'notes',
            DB::raw("sum(debit - credit) as amount"),
            // DB::raw("sum(case when date > '". $_30days ."' then (debit - credit) else 0 end) as due_30"),
            // DB::raw("sum(case when date > '". $_60days ."' and date < '". $_30days1."' then (debit - credit) else 0 end) as due_60"),
            // DB::raw("sum(case when date >= '". $_90days ."' and date < '". $_60days1."' then (debit - credit) else 0 end) as due_90"),
            // DB::raw("sum(case when date < '". $_90days ."' then (debit - credit) else 0 end) as due_120")
        )        
        ->where('supplier_id', $supplier_id)
        ->where('supplier_type', $supplier_type)
        ->whereBetween('date', [$_90days, date('Y-m-d')])
        ->whereNotIn('coa_id', [585, 586])
        ->havingRaw('amount > 0')
        ->groupBy('date')
        ->get();
        

        //return $data;
        // $data['data'] = DB::table('pms.supplier_payments as bm')
        //     ->join('pms.purchase_orders as po', 'po.id', 'bm.purchase_order_id')
        //     ->select(
        //         'po.reference_no',
        //         DB::raw("sum(bm.bill_amount) as bill_amount")
        //     )
        //     ->selectRaw('DATE_FORMAT(bm.created_at,"%Y-%m-%d") as bill_date')
        //     ->where('bm.supplier_id', $supplier_id)
        //     ->whereIn('bm.payment_status', [0, 1])
        //     ->where('bm.bill_amount', '>', 0);

        //     if($date){
        //         $data['data'] = $data['data']->whereDate('bm.created_at', '<=', $date);
        //     }

        //     $data['data'] = $data['data']->groupBy('bm.id')
        //     ->get();

        $data['total'] = number_format($data['data']->sum('amount'));

        $data['invoice_info'] = DB::table('pms.supplier_payments as bm')
            //->join('pms.purchase_orders as po', 'po.id', 'bm.purchase_order_id')
            ->select(
                DB::raw("sum(bm.bill_amount) as invoice_amount"),
                DB::raw("sum(case when bm.paid_amount then bm.paid_amount + bm.vat_paid + bm.tax_amount else 0 end) as paid_amount"),
                DB::raw("sum(bm.bill_amount - (case when bm.paid_amount then bm.paid_amount + bm.vat_paid + bm.tax_amount else 0 end)) as due_amount"),
            )
            ->where('bm.supplier_id', $supplier_id);
            if($date){
                $data['invoice_info'] = $data['invoice_info']->whereDate('bm.created_at', '<=', $date);
            }
            
            $data['invoice_info'] = $data['invoice_info']->groupBy('bm.supplier_id')->first();

        $d_one = DB::table('pms.supplier_payments as bm')
            ->join('pms.purchase_orders as po', 'po.id', 'bm.purchase_order_id')
            ->select(
                'bm.bill_amount',
                'po.reference_no'
            )
            ->selectRaw('DATE_FORMAT(bm.created_at,"%Y-%m-%d") as bill_date')
            ->whereDate('bm.created_at', '>', $_30days);

            if($date){
                $d_one = $d_one->whereDate('bm.created_at', '<=', $date);
            }

            $d_one = $d_one->where('bm.supplier_id', $supplier_id)
            ->whereIn('bm.payment_status', [0, 1])
            ->where('bm.bill_amount', '>', 0)
            ->sum('bm.bill_amount');

        $data['one'] = number_format($d_one);

        $d_two = DB::table('pms.supplier_payments as bm')
            ->join('pms.purchase_orders as po', 'po.id', 'bm.purchase_order_id')
            ->select(
                'bm.bill_amount',
                'po.reference_no'
            )
            ->selectRaw('DATE_FORMAT(bm.created_at,"%Y-%m-%d") as bill_date')
            ->whereBetween('bm.created_at', [$_60days.' 00:00:00', $_30days1.' 23:23:59'])
            ->where('bm.supplier_id', $supplier_id)
            ->whereIn('bm.payment_status', [0, 1])
            ->where('bm.bill_amount', '>', 0);
            if($date){
                $d_two = $d_two->whereDate('bm.created_at', '<=', $date);
            }

            $d_two = $d_two->sum('bm.bill_amount');
        
        $data['two'] = number_format($d_two);

        $d_three = DB::table('pms.supplier_payments as bm')
            ->join('pms.purchase_orders as po', 'po.id', 'bm.purchase_order_id')
            ->select(
                'bm.bill_amount',
                'po.reference_no'
            )
            ->selectRaw('DATE_FORMAT(bm.created_at,"%Y-%m-%d") as bill_date')
            ->whereBetween('bm.created_at', [$_90days.' 00:00:00', $_60days1.' 23:23:59'])
            ->where('bm.supplier_id', $supplier_id)
            ->whereIn('bm.payment_status', [0, 1])
            ->where('bm.bill_amount', '>', 0);
            if($date){
                $d_three = $d_three->whereDate('bm.created_at', '<=', $date);
            }

            $d_three = $d_three->sum('bm.bill_amount');
        $data['three'] = number_format($d_three);

        $d_four = DB::table('pms.supplier_payments as bm')
            ->join('pms.purchase_orders as po', 'po.id', 'bm.purchase_order_id')
            ->select(
                'bm.bill_amount',
                'po.reference_no'
            )
            ->selectRaw('DATE_FORMAT(bm.created_at,"%Y-%m-%d") as bill_date')
            ->whereDate('bm.created_at', '<', $_90days)
            ->where('bm.supplier_id', $supplier_id)
            ->whereIn('bm.payment_status', [0, 1])
            ->where('bm.bill_amount', '>', 0);
            if($date){
                $d_four = $d_four->whereDate('bm.created_at', '<=', $date);
            }

            $d_four = $d_four->sum('bm.bill_amount');
        $data['four'] = number_format($d_four);

        return $data;
    }

    public function get_supplier_aging_report(){
        $date = request()->has('date') ? request()->date : '';
        $supplier_id = request()->has('supplier_id') ? request()->supplier_id : '';
        
        $_30days = date('Y-m-d', strtotime('-30 days'));
        $_30days1 = date('Y-m-d', strtotime('-31 days'));
        $_60days = date('Y-m-d', strtotime('-60 days'));
        $_60days1 = date('Y-m-d', strtotime('-61 days'));
        $_90days = date('Y-m-d', strtotime('-90 days'));

        $unit_summary = DB::table('pms.supplier_payments as ss')
        ->join('pms.purchase_orders as po', 'po.id', 'ss.purchase_order_id')
        ->join('hr_unit as unit', 'unit.hr_unit_id', 'po.hr_unit_id')
        ->select(
            'unit.hr_unit_short_name as unit',
            DB::raw("sum(ss.bill_amount) as amount"),
            DB::raw("sum(ss.pay_amount) as pay_amount"),
        )
        //->havingRaw('amount > 0')
        ->whereIn('ss.payment_status', [0, 1]);
        if($date){
            $unit_summary = $unit_summary->whereDate('ss.created_at', '<=', $date);
        }

        if($supplier_id){
            $unit_summary = $unit_summary->where('ss.supplier_id', $supplier_id);
        }

        $unit_summary = $unit_summary->groupBy('po.hr_unit_id')
        ->get();

        $suppliers = DB::table('pms.supplier_payments as ss')
            ->join('pms.suppliers as s', 's.id', 'ss.supplier_id')
            ->leftJoin('pms.supplier_addresses as adrs', 'adrs.supplier_id', 's.id')
            ->select(
                's.id',
                's.name',
                'adrs.address',
                DB::raw("sum(case when ss.created_at > '". $_30days ." 00:00:00' then ss.bill_amount - (case when ss.paid_amount then ss.paid_amount else 0 end) else 0 end) / 2 due_30"),
                DB::raw("sum(case when ss.created_at > '". $_60days ." 00:00:00' and ss.created_at < '". $_30days1." 23:59:59' then ss.bill_amount - (case when ss.paid_amount then ss.paid_amount else 0 end) else 0 end) / 2 due_60"),
                DB::raw("sum(case when ss.created_at >= '". $_90days ." 00:00:00' and ss.created_at < '". $_60days1." 23:59:59' then ss.bill_amount - (case when ss.paid_amount then ss.paid_amount else 0 end) else 0 end) / 2 due_90"),
                DB::raw("sum(case when ss.created_at < '". $_90days ." 00:00:00' then ss.bill_amount - (case when ss.paid_amount then ss.paid_amount else 0 end) else 0 end) / 2 due_120"),
            )
            ->where('ss.bill_amount', '>', 0)
            ->whereIn('ss.payment_status', [0, 1]);

            if($date){
                $suppliers = $suppliers->whereDate('ss.created_at', '<=', $date);
            }

            if($supplier_id){
                $suppliers = $suppliers->where('ss.supplier_id', $supplier_id);
            }

            $suppliers = $suppliers->havingRaw('due_30 > 0')
            ->orHavingRaw('due_60 > 0')
            ->orHavingRaw('due_90 > 0')
            ->orHavingRaw('due_120 > 0')
            ->groupBy('ss.supplier_id')
            ->orderBy('s.name', 'asc')
            ->get();

        $data = [];
        $total_due_30 = $total_due_60 = $total_due_90 = $total_due_gt_90 = $total_due = 0;
        foreach($suppliers as $supplier){
            $total_due_30 += $supplier->due_30;
            $total_due_60 += $supplier->due_60;
            $total_due_90 += $supplier->due_90;
            $total_due_gt_90 += $supplier->due_120;
            $total_due += $supplier->due_30 + $supplier->due_60 + $supplier->due_90 + $supplier->due_120;

            $data[] = [
                'id' => $supplier->id,
                'name' => $supplier->name,
                'address' => $supplier->address,
                'total' => number_format($supplier->due_30 + $supplier->due_60 + $supplier->due_90 + $supplier->due_120),
                'due_30' => number_format($supplier->due_30),
                'due_60' => number_format($supplier->due_60),
                'due_90' => number_format($supplier->due_90),
                'due_120' => number_format($supplier->due_120),
            ];
        }

        $data['suppliers'] = $data;        
        $data['total'] = [
            'total_due' => number_format($total_due),
            'due_30' => number_format($total_due_30),
            'due_60' => number_format($total_due_60),
            'due_90' => number_format($total_due_90),
            'due_120' => number_format($total_due_gt_90),
        ];
        $data['unit_summary'] = $unit_summary;
        $data['unit_summary_total'] = $unit_summary->sum('amount');
        return response()->json($data);
    }

    public function getSuppliers(){
        $sup1 = MrSupplier::select('sup_id as id', 'sup_name as name', DB::raw("CONCAT_WS('_',sup_id,1) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'1' AS stype")->get()->toArray();
        $sup2 = Suppliers::select('id', 'name', DB::raw("CONCAT_WS('_',id,2) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'2' AS stype")->get()->toArray();
        $sup3 = TrSupplier::select('id', 'name', DB::raw("CONCAT_WS('_',id,3) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'3' AS stype")->get()->toArray();
        $sup4 = ShippingCompany::select('id', 'short_name as name', DB::raw("CONCAT_WS('_',id,4) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'4' AS stype")->get()->toArray();
        $sup5 = ExportForwarder::select('id', 'name', DB::raw("CONCAT_WS('_',id,5) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'5' AS stype")->get()->toArray();
        $sup6 = InsuranceCompany::select('id', 'company_name as name', DB::raw("CONCAT_WS('_',id,6) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'6' AS stype")->get()->toArray();
        $sup7 = TrVehicle::select('id', 'vehicle_no as name', DB::raw("CONCAT_WS('_',id,7) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'7' AS stype")->get()->toArray();
        $sup8 = CnfAgent::select('id', 'agent_name as name', DB::raw("CONCAT_WS('_',id,8) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'8' AS stype")->get()->toArray();
        $sup9 = MrBuyer::select('b_id as id', 'b_name as name', DB::raw("CONCAT_WS('_',b_id,9) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'9' AS stype")->get()->toArray();
        $sup10 = SubContractSupplier::select('id', 'sup_name as name', DB::raw("CONCAT_WS('_',id,10) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'10' AS stype")->get()->toArray();
        $sup11 = FCLCustomer::select('id', 'name', DB::raw("CONCAT_WS('_',id,11) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'11' AS stype")->get()->toArray();
        $sup12 = Utilities::select('id', 'name', DB::raw("CONCAT_WS('_',id,12) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'12' AS stype")->get()->toArray();
        $sup13 = OfficeFactoryRentSupplier::select('id', 'name', DB::raw("CONCAT_WS('_',id,13) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'13' AS stype")->get()->toArray();
        $sup15 = LicenseRenewalSupplier::select('id', 'name', DB::raw("CONCAT_WS('_',id,15) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'15' AS stype")->get()->toArray();
        $rslt = array_merge($sup1,$sup2,$sup3,$sup4,$sup5,$sup6,$sup7,$sup8+$sup9,$sup10,$sup11,$sup12,$sup13,$sup15);
        $arr = [];
        foreach($rslt as $k => $f){
            $arr[] = [
                'id' => $f['sup_group'],
                'name' => rtrim($f['name'], ' '),
            ];
        }
        return $arr;
    }

    // public function supplier_aging_report(){
    //     $date = request()->has('date') ? request()->date : '';
    //     $supplier_id = request()->has('supplier_id') ? request()->supplier_id : '';

    //     $_30days = date('Y-m-d', strtotime('-30 days'));
    //     $_30days1 = date('Y-m-d', strtotime('-31 days'));
    //     $_60days = date('Y-m-d', strtotime('-60 days'));
    //     $_60days1 = date('Y-m-d', strtotime('-61 days'));
    //     $_90days = date('Y-m-d', strtotime('-90 days'));

    //     $merch_supplier = MrSupplier::select('sup_id as id', 'sup_name as name', DB::raw("CONCAT_WS('_',id,1) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'1' AS supplier_type")->get()->toArray();
    //     $pms_suppliers = Suppliers::select('id', 'name', DB::raw("CONCAT_WS('_',id,2) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'2' AS supplier_type")->get()->toArray();
    //     $transport_supplier = TrSupplier::select('id', 'name', DB::raw("CONCAT_WS('_',id,3) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'3' AS supplier_type")->get()->toArray();
    //     $shipping_supplier = ShippingCompany::select('id', 'short_name as name', DB::raw("CONCAT_WS('_',id,4) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'4' AS supplier_type")->get()->toArray();
    //     $export_forwarder = ExportForwarder::select('id', 'name', DB::raw("CONCAT_WS('_',id,5) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'5' AS supplier_type")->get()->toArray();
    //     $insurance_company = InsuranceCompany::select('id', 'company_name as name', DB::raw("CONCAT_WS('_',id,6) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'6' AS supplier_type")->get()->toArray();
    //     $vehicles = TrVehicle::select('id', 'vehicle_no as name', DB::raw("CONCAT_WS('_',id,7) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'7' AS supplier_type")->get()->toArray();
    //     $cnf_agents = CnfAgent::select('id', 'agent_name as name', DB::raw("CONCAT_WS('_',id,8) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'8' AS supplier_type")->get()->toArray();
    //     $buyers = MrBuyer::select('b_id as id', 'b_name as name', DB::raw("CONCAT_WS('_',id,9) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'9' AS supplier_type")->get()->toArray();
    //     $sub_contract_suppliers = SubContractSupplier::select('id', 'sup_name as name', DB::raw("CONCAT_WS('_',id,10) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'10' AS supplier_type")->get()->toArray();
    //     $fcl_customers = FCLCustomer::select('id', 'name', DB::raw("CONCAT_WS('_',id,11) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'11' AS supplier_type")->get()->toArray();
    //     $utlity_bills = Utilities::select('id', 'name', DB::raw("CONCAT_WS('_',id,12) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'12' AS supplier_type")->get()->toArray();
    //     $office_factory_rent_suppliers = OfficeFactoryRentSupplier::select('id', 'name', DB::raw("CONCAT_WS('_',id,13) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'13' AS supplier_type")->get()->toArray();
    //     $LicenseRenewalSupplier = LicenseRenewalSupplier::select('id', 'name', DB::raw("CONCAT_WS('_',id,15) as sup_group"))->whereHas('supplierLedgers')->selectRaw("'15' AS supplier_type")->get()->toArray();

    //     $suppliers = array_merge($merch_supplier, $pms_suppliers, $transport_supplier,$insurance_company,$shipping_supplier,$export_forwarder,$vehicles,$cnf_agents+$buyers, $sub_contract_suppliers, $fcl_customers, $utlity_bills, $office_factory_rent_suppliers, $LicenseRenewalSupplier);

    //     $unit_summary = DB::table('pms.supplier_ledgers as ldgr')
    //     ->join('pms.entries as e', 'e.id', 'ldgr.entry_id')
    //     ->join('hr_unit as unit', 'unit.hr_unit_id', 'e.unit_id')
    //     ->select(
    //         'unit.hr_unit_short_name as unit',
    //         DB::raw("sum(ldgr.credit) as amount"),
    //         DB::raw("sum(ldgr.debit) as pay_amount"),
    //     )
    //     ->orderBy('unit.hr_unit_name', 'asc')
    //     ->groupBy('e.unit_id')
    //     ->get();

    //     if($date){
    //         $unit_summary = $unit_summary->whereDate('ldgr.date', '<=', $date);
    //     }

    //     if($supplier_id){
    //         $supplier_explode = explode('_', $supplier_id);
    //         $unit_summary = $unit_summary->where('ldgr.supplier_id', $supplier_explode[0])->where('ldgr.supplier_type', $supplier_explode[1]);
    //     }

    //     $unit_summary = $unit_summary->groupBy('po.hr_unit_id')->get();

    //     $qry = DB::table('pms.supplier_ledgers as ldgr')
    //     ->select(
    //         'ldgr.supplier_id',
    //         'ldgr.supplier_type',
    //         DB::raw("sum(case when ldgr.date > '". $_30days ."' then ldgr.credit - ldgr.debit else 0 end) as due_30"),
    //         DB::raw("sum(case when ldgr.date > '". $_60days ."' and ldgr.date < '". $_30days1."' then ldgr.credit - ldgr.debit else 0 end) as  due_60"),
    //         DB::raw("sum(case when ldgr.date >= '". $_90days ."' and ldgr.date < '". $_60days1."' then ldgr.credit - ldgr.debit else 0 end) as due_90"),
    //         DB::raw("sum(case when ldgr.date < '". $_90days ."' then ldgr.credit - ldgr.debit else 0 end) as due_120"),
    //     )
    //     ->whereNotNull('supplier_type')
    //     ->where('supplier_type', '>', 0);
    //     if($date){
    //         $qry = $qry->whereDate('ldgr.date', '<=', $date);
    //     }

    //     if($supplier_id){
    //         $supplier_explode = explode('_', $supplier_id);
    //         $qry = $qry->where('ldgr.supplier_id', $supplier_explode[0])->where('ldgr.supplier_type', $supplier_explode[1]);
    //     }

    //     $qry = $qry->havingRaw('due_30 > 0')
    //     ->orHavingRaw('due_60 > 0')
    //     ->orHavingRaw('due_90 > 0')
    //     ->orHavingRaw('due_120 > 0')
    //     ->groupBy(['supplier_type', 'supplier_id'])
    //     ->get();
        
    //     $arr = [];
    //     $total_due_30 = $total_due_60 = $total_due_90 = $total_due_gt_90 = $total_due = 0;
    //     foreach($qry as $ftc){
    //         $sup_info = "";
    //         if ($ftc->supplier_type == "1") {
    //             $sup_info = MrSupplier::select('sup_id as id', 'sup_name as name')->where('sup_id', $ftc->supplier_id)->first();
    //         } elseif ($ftc->supplier_type == "3") {
    //             $sup_info = TrSupplier::select('id', 'name')->find($ftc->supplier_id);
    //         } elseif ($ftc->supplier_type == "4") {
    //             $sup_info = ShippingCompany::select('id', 'short_name as name')->find($ftc->supplier_id);
    //         } elseif ($ftc->supplier_type == "5") {
    //             $sup_info = ExportForwarder::select('id', 'name')->find($ftc->supplier_id);
    //         } elseif ($ftc->supplier_type == "6") {
    //             $sup_info = InsuranceCompany::select('id', 'company_name as name')->find($ftc->supplier_id);
    //         } elseif ($ftc->supplier_type == "7") {
    //             $sup_info = TrVehicle::select('id', 'vehicle_no as name')->find($ftc->supplier_id);
    //         } elseif ($ftc->supplier_type == "8") {
    //             $sup_info = CnfAgent::select('id', 'agent_name as name')->find($ftc->supplier_id);
    //         } elseif ($ftc->supplier_type == "9") {
    //             $sup_info = MrBuyer::select('b_id as id', 'b_name as name')->where('b_id', $ftc->supplier_id)->first();
    //         } elseif ($ftc->supplier_type == "10") {
    //             $sup_info = SubContractSupplier::select('id', 'sup_name as name')->find($ftc->supplier_id);
    //         } elseif ($ftc->supplier_type == "11") {
    //             $sup_info = FCLCustomer::select('id', 'name', 'opening_balance')->find($ftc->supplier_id);
    //             $supplier_ob = $sup_info ? $sup_info->opening_balance : 0;
    //         } elseif ($ftc->supplier_type == "12") {
    //             $sup_info = Utilities::select('id', 'name')->find($ftc->supplier_id);
    //         } elseif ($ftc->supplier_type == "13") {
    //             $sup_info = OfficeFactoryRentSupplier::select('id', 'name')->find($ftc->supplier_id);
    //         } elseif ($ftc->supplier_type == "15") {
    //             $sup_info = LicenseRenewalSupplier::select('id', 'name')->find($ftc->supplier_id);
    //         } else {
    //             $sup_info = Suppliers::find($ftc->supplier_id);
    //         }

    //         $total_due_30 += $ftc->due_30 > 0 ? $ftc->due_30 : 0;
    //         $total_due_60 += $ftc->due_60 > 0 ? $ftc->due_60 : 0;
    //         $total_due_90 += $ftc->due_90 > 0 ? $ftc->due_90 : 0;
    //         $total_due_gt_90 += $ftc->due_120 > 0 ? $ftc->due_120 : 0;
    //         $total_due += ($ftc->due_30 > 0 ? $ftc->due_30 : 0) + ($ftc->due_60 > 0 ? $ftc->due_60 : 0) + ($ftc->due_90 > 0 ? $ftc->due_90 : 0) + ($ftc->due_120 > 0 ? $ftc->due_120 : 0);

    //         $arr[] = [
    //             "name"      => $sup_info ? $sup_info->name : '',
    //             "id"        => $ftc->supplier_id,
    //             "type"      => $ftc->supplier_type,
    //             "total"     => number_format(($ftc->due_30 > 0 ? $ftc->due_30 : 0) + ($ftc->due_60 > 0 ? $ftc->due_60 : 0) + ($ftc->due_90 > 0 ? $ftc->due_90 : 0) + ($ftc->due_120 > 0 ? $ftc->due_120 : 0), 0),
    //             "due_30"    => $ftc->due_30 > 0 ? number_format($ftc->due_30, 0) : 0,
    //             "due_60"    => $ftc->due_60 > 0 ? number_format($ftc->due_60, 0) : 0,
    //             "due_90"    => $ftc->due_90 > 0 ? number_format($ftc->due_90, 0) : 0,
    //             "due_120"   => $ftc->due_120 > 0 ? number_format($ftc->due_120, 0) : 0,
    //         ];
    //     }
    //     $data['total'] = [
    //         'total_due' => number_format($total_due),
    //         'due_30' => number_format($total_due_30),
    //         'due_60' => number_format($total_due_60),
    //         'due_90' => number_format($total_due_90),
    //         'due_120' => number_format($total_due_gt_90),
    //     ];
    //     $data['suppliers'] = $arr;
    //     $data['unit_summary'] = $unit_summary;
    //     $data['unit_summary_total'] = $unit_summary->sum('amount');
    //     $data['supplier_data'] = $suppliers;
    //     if(request()->has('nk') && request()->nk == 1){
    //         return $data;
    //     }
        
    //     return view('accounting.backend.pages.reports.supplier-aging-report', $data);
    // }
}
