<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\Company;
use \App\Models\PmsModels\Accounts\AccountGroup;
use \App\Models\PmsModels\Accounts\ChartOfAccount;
use \App\Models\PmsModels\Accounts\CurrencyType;
use \App\Models\PmsModels\Accounts\Currency;
use \App\Models\PmsModels\Accounts\ExchangeRate;

use App,DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ChartOfAccountsController extends Controller
{
    public function index()
    {
        if(0){
            $groups = [
                '10000' => [
                    '101999' => "Capital Work In Progress (CWIP)",
                ],
                '10100' => [
                    '101000' => "Land & Land Developments", 
                    '101005' => "Land & Land Developments (Revaluation)", 
                    '101010' => "Building and Developments- Factory/School", 
                    '101015' => "Building and Developments- Factory (Revaluation)", 
                    '101020' => "Building and Developments- Office", 
                    '101030' => "Plant & Machinery", 
                    '101035' => "Plant & Machinery (Revaluation)", 
                    '101040' => "Furniture & Fixture Factory/School", 
                    '101050' => "Furniture & Fixture Office", 
                    '101070' => "Vehicle -Office", 
                    '101080' => "Factory/School Equipment", 
                    '101090' => "Office Equipment", 
                    '101100' => "Computer & Accessories", 
                    '101110' => "Decoration & Modification", 
                    '101120' => "Electric Fixture & Fittings", 
                    '101125' => "Low Value Assets", 
                    '101555' => "Assets under constraction", 
                ],
                '10900' =>[
                    '109010' => "Acc - Dep - Building & Development Factory/School",
                    '109015' => "Acc - Dep - Building & Dev.Factory Revaluation",
                    '109020' => "Acc - Dep - Building & Development Office",
                    '109030' => "Acc - Dep - Plant & Machinery",
                    '109035' => "Acc - Dep - Plant & Machinery Revaluation",
                    '109040' => "Acc - Dep - Furniture & Fixture Factory/School",
                    '109050' => "Acc - Dep - Furniture & Fixture Office",
                    '109070' => "Acc - Dep - Vehicles- Office",
                    '109080' => "Acc- Dep- Factory/School Equipment",
                    '109090' => "Acc - Dep - Office Equipment",
                    '109100' => "Acc-  Dep- Computer & Accessories",
                    '109110' => "Acc - Dep - Decoration & Modification",
                    '109120' => "Acc - Dep - Electric Fixture & Fittings",
                    '109190' => "Amor - Low Value Assets",
                ],
                '17000' => [
                    '170100' => "Share Certificate",
                    '170200' => "IPO",
                ],
                '17500' => [
                    '175100' => "Share Certificate",
                    '175200' => "IPO",
                ],
                '18000' => [
                    '180200' => "Software Application"
                ],
                '18500' => [
                    '185020' => "Amor - Software Application",
                ],
                '11000' => [
                    '110000' => "Inventory - Raw Materials"
                ],
                '11100' => [
                    '111000' => "Inventory - Semi-Finished Goods"
                ],
                '11200' => [
                    '112900' => "Goods In Transit- Machinary / Raw Material",
                    '112910' => "Inventory- Goods in Transit",
                ],
                '11300' => [
                    '113020' => "Inventory -  Waste (Salable/Usable)",
                    '113030' => "Inventory - Packaging Materials",
                    '113535' => "Inventory - Spare Parts",
                    '113545' => "Inventory - Books & Stationary",
                    '113550' => "Inventory - Consumables/House-Keeping",
                    '113590' => "Inventory - Capital Goods",
                    '113010' => "Inventory",
                ],
                '12000' => [
                    '120000' => "A/cts Receivable",
                    '120010' => "A/cnts Receivable - Adjustment - Domestic",
                ],
                '12100' => [
                    '121400' => "A/cnts Receivable - Foreign",
                    '121420' => "UNREALISED EXCHANGE GAIN/LOSS",
                ],
                '12200' => [
                    '122010' => "Interest Receivable-FDR",
                ],
                '12300' => [
                    '123100' => "Intercompany Receivable/Payables  from Ruth (6000)",
                    '123200' => "Intercompany Receivable/Payables from LMS (7000)",
                    '123300' => "Intercompany Receivable/Payables from Eco Co(8000)",
                    '123400' => "Intercompany Receivable/Payables from VAL(A000)",
                    '123500' => "Intercompany Receivable / Payable To  PHIS (P000)",
                    '123600' => "Intercompany Receivable / Payable To Bikash (9090)",
                ],
                '13000' => [
                    '130020' => "Insurance",
                    '130040' => "Deferred  Expenses",
                ],
                '13100' => [
                    '131200' => "Down Payments Made- Vendor",
                    '131400' => "Advance Income Tax",
                    '131410' => "Tax deducted at sources",
                    '131540' => "House Hold Assets Loan (MS)",
                    '131690' => "Advance Against Salaries & Wages",
                ],
                '13200' => [
                    '132010' => "Security Deposit",
                    '132020' => "Deposits - BTTB",
                    '132030' => "Deposits - Electricity",
                    '132040' => "Deposits - Gas",
                    '132050' => "Deposit -  L/C Margin Import",
                    '132070' => "Deposit - Margin - BG",
                ],
                '14000' => [
                    '140010' => "Cash in Hand - Corporate Office",
                    '140020' => "Cash in Hand-BDT(Factory)",
                    '140060' => "Cash in Hand - Salary",
                    '140070' => "Cash in Hand - Stamp",
                    '140090' => "Cash in Hand-Perquisite Corporate",
                ],
                '14100' => [
                    
                ],
                '14200' => [
                    '142000' => "Fixed Deposit(New)",
                ],
                '20000' => [
                    '200100' => "Issued & Subscribed Paid up capital ",
                    '200200' => "Capital in Excess of Par Value  ",
                    '200300' => "Share Money Deposit ",
                ],
                '20100' => [
                    '201600' => "Tax Holiday Reserve ",
                    '201700' => "Revaluation Reserve ",
                    '201800' => "Available for sale  ",
                ],
                '21000' => [
                    '210000' => "Retained Earnings",
                    '210900' => "Share Holders' Dividend",
                    '210910' => "Prior year Adjustment",
                ],
                '22000' => [
                    '220000' => "LONG TERM LOAN-HSBC",
                ],
                '23000' => [
                    '230000' => "GR/IR Account - Materials",
                    '230010' => "GR/IR Account - Freight",
                    '230020' => "GR/IR Account - C & F",
                    '230030' => "GR/IR Account - Insurance",
                    '230040' => "GR/IR Account - Transport",
                ],
                '23100' => [
                    '231000' => "Trade Payable- Foreign (Non - MRP)",
                ],
                '23200' => [
                    '232000' => "Trade Payable- Domestic",
                    '232010' => "Trade Payables - Adjustments Domestic",
                ],
                '23300' => [
                    '233010' => "A/ctns Payable  CAPEX",
                    '233030' => "Advance Foreign Bill Purchase (New)",
                ],
                '23400' => [
                    '234000' => "Down Payments - Customers",
                ],
                '23500' => [
                    '235000' => "Loan - From Directors",
                ],
                '23600' => [
                    '236000' => "EBL - OD Account - BDT - 1012040131520",
                ],
                '23700' => [
                    '237000' => "Short Term Loan",
                    '237010' => "Short Term Loan -UPAS",
                    '237020' => "Import Loan",
                ],
                '23800' => [
                    '238040' => "PAYABLES: (Employees)",
                    '238050' => "Payable Salary and Wages",
                    '238060' => "Provisions for Interest",
                    '238070' => "Provision for Salary",
                    '238080' => "Provision for Expenses 2",
                    '238090' => "Provision for Festival Bonus",
                    '238100' => "Provision for ISP",
                    '238110' => "Provident Fund Payable (Former Member)",
                    '238120' => "Provision for WPPF",
                    '238130' => "Provisions for Gratuity",
                    '238140' => "Provisions for Service Benifit",
                    '238150' => "AIT Payable (Withholding Tax)-Sec 52",
                    '238160' => "Tax Deducted at Source-Salary",
                    '238170' => "AIT Payable (Withholding Tax)",
                    '238180' => "VAT Payable (Withholding VAT)",
                ],
                '23900' => [
                    '239100' => "Account Receivable - Inter company",
                    '239200' => "Intercompany Receivable/Payables from VTL (2000)",
                    '239300' => "Intercompany Receivable/Payables  from ISML (5000)",
                    '239400' => "Intercompany Receivable/Payables from EcoFab(9000)",
                ],
                '23980' => [
                    '239800' => "Tax payable",
                ],
                '40000' => [
                    '400000' => "Sales - Export",
                    '400001' => "Sales - Exp (Manual)",
                ],
                '41000' => [
                    '410000' => "Sales - Local",
                    '410040' => "Sales- Raw Cotton",
                    '410080' => "Inter Company - Revenue",
                ],
                '45000' => [
                    '450000' => "Services - Export",
                ],
                '46000' => [
                    '460000' => "Services - Local",
                ],
                '50000' => [
                    '500010' => "Consumption - Raw Materials",
                    '500020' => "Consumption - Packaging Material",
                    '500030' => "Consumption - Semi Finished Goods",
                    '500080' => "Consumption - Waste",
                    '500090' => "Consumption - Miscellaneous Inventory",
                ],
                '50100' => [
                    '501000' => "Cost of Goods Sold (without Cost Element)",
                ],
                '50200' => [
                    '502030' => "Food Expenses",
                ],
                '50300' => [
                    '503000' => "Gain/Loss Inventory Variance",
                    '503010' => "Gain/Loss Inventory Transfer",
                    '503020' => "Production Order - Settlement Standard",
                    '503030' => "Production Order - Settlement Variance",
                    '503040' => "Gain/Loss Production Variance",
                ],
                '50400' => [
                    '504000' => "Gain/Loss Material Revaluation",
                    '504010' => "Gain/Loss PRICE/QTY Variances (Manual Posting)",
                    '504020' => "Gain/Loss PRICE Variances  Account",
                ],
                '50500' => [
                    '505010' => "Wages  - Workers",
                    '505020' => "Salary  & Allowances",
                    '505030' => "Overtime",
                    '505040' => "Festival Bonus",
                    '505050' => "Maternity Allowance",
                    '505060' => "Holiday Allowance",
                    '505070' => "Night Allowance",
                    '505080' => "Tiffin Bill ",
                    '505090' => "Earn Leave Benefit",
                    '505100' => "Service Benefit",
                    '505110' => "Medical Expenses",
                    '505120' => "Lunch Expenses",
                    '505130' => "Attendance Bonus",
                    '505140' => "Uniform & Liveries",
                ],
                '55000' => [
                    '550010' => "R & M- Vehicle",
                    '550020' => "R & M - Generator",
                    '550030' => "R & M - Plant & Machineries",
                    '550040' => "R & M - Electric",
                    '550050' => "R & M - Equipment",
                    '550060' => "R & M - Building",
                    '550070' => "R & M -Air Condition",
                    '550080' => "Maintenance - Software",
                ],
                '55100' => [
                    '551010' => "Insurance Expenses-Marine",
                    '551020' => "Discount-Payment",
                    '551030' => "C & F Charges - Import",
                    '551040' => "Transportation (Inward)",
                    '551050' => "Freight Charge (Inward)",
                    '551060' => "Carrying Charge (Inward )",
                    '551070' => "Bank Charges-Import",
                    '551080' => "Loading & Unloading Charges",
                    '551090' => "Commission Charges",
                    '551100' => "Transport Facility",
                    '551110' => "Toll Charges",
                    '551120' => "Electric Bill",
                    '551130' => "Gas Bill",
                    '551140' => "Service Charges-Cleaning",
                    '551150' => "Service Charges-Others",
                    '551160' => "Miscellaneous Expenses",
                    '551170' => "Conveyance",
                    '551180' => "Rent Vehicle",
                    '551190' => "Entertainment",
                    '551200' => "Printing & Stationery",
                    '551210' => "Fuel & Lubricant",
                    '551220' => "Profit Participation Fund (WPPF)",
                    '551230' => "Postage & Courier",
                    '551240' => "Group Insurance-Worker",
                    '551250' => "Group Insurance Premium",
                    '551260' => "Inspection Charges (Materials)",
                    '551270' => "Stamp Charges",
                    '551280' => "Fire Fighting & First Aid Expenses",
                    '551290' => "Production Consumable",
                    '551300' => "Security Service",
                    '551310' => "Spare Parts",
                    '551320' => "Factory Expenses",
                    '551330' => "Insurance expenses- Fire",
                    '551340' => "Rent- Workers Res.",
                    '551350' => "Rent - Land",
                    '551360' => "Testing Charges",
                    '551370' => "Interest on import loan- RM",
                    '551380' => "Inspection Charges",
                    '551390' => "Bank Charges-Import",
                ],
                '55800' => [
                    '558010' => "Dep - Building & Developments Factory/School",
                    '558020' => "Dep - Building & Dev. Factory Revaluation",
                    '558030' => "Dep - Plant & Machinery",
                    '558040' => "Dep - Plant & Machinery Revaluation",
                    '558050' => "Dep - Furniture & Fixture Factory/School",
                    '558080' => "Dep- Factory/School Equipment",
                    '558090' => "Dep - Electric Fixture & Fittings",
                ],
                '60000' => [
                    '600010' => "Dep on Building & Development Office",
                    '600020' => "Dep on Decoration & Modification",
                    '600030' => "Dep on Furniture & Fixture Office",
                    '600040' => "Dep on Office Equipment",
                    '600050' => "Dep on Vehicle Office",
                    '600060' => "Dep on Computer & Accessories",
                ],
                '60100' => [
                    '601000' => "Amor - Software Application",
                ],
                '60200' => [
                    '602000' => "Salary & Allowances",
                    '602010' => "Director's Remuneration",
                    '602020' => "Gratuity-M S",
                    '602030' => "Festival-Bonus",
                    '602040' => "Holiday Allowance",
                    '602050' => "Group Insurance Premium",
                    '602060' => "Transport Facility (car allowances)",
                    '602070' => "Conveyance",
                    '602080' => "Compliance & Inspection Exp.",
                    '602090' => "Lunch Expenses",
                    '602100' => "Mobile Bill",
                    '602110' => "Fire Fighting & First Aid Expenses",
                    '602120' => "Tiffin Bill",
                    '602130' => "Medical Expenses",
                    '602140' => "ID Card Expenses",
                    '602150' => "Entertainment",
                    '602160' => "Donation & Subscription",
                    '602170' => "Electric Bill - H/O",
                    '602180' => "Wasa Bill -H/O",
                    '602190' => "Gardening Expenses - OFFICE",
                    '602200' => "Telephone Bill",
                    '602210' => "Internet Bill",
                    '602220' => "Printing & Stationery",
                    '602230' => "Photocopy & Type",
                    '602240' => "Traveling  Expenses",
                    '602250' => "Fuel & Lubricant- Vehicles",
                    '602260' => "Crockery's & Cutleries",
                    '602270' => "Postage & Courier",
                    '602280' => "Rent- Office Building",
                    '602290' => "Rent- Vehicle",
                    '602300' => "Office Expenses",
                    '602310' => "Legal Fees",
                    '602320' => "Audit Fees",
                    '602330' => "Consultancy Fees",
                    '602340' => "License Fees",
                    '602350' => "Renewals & Registration Fees",
                    '602360' => "Security service",
                    '602370' => "Service Benefit",
                    '602380' => "Insurance Expenses-Car & Overseas",
                    '602390' => "Stamp Charges",
                    '602400' => "VAT on Services (FI only)",
                    '602410' => "Service charges- cleaning",
                    '602420' => "Service charges-Others",
                    '602430' => "IT SUPPORT AND SOFTWARE MAINTENANCE SERVICE",
                    '602440' => "CSR or Charity Expenses",
                    '602450' => "Fees & Form",
                    '602460' => "Miscellaneous Expenses",
                ],
                '60300' => [
                    '603000' => "R & M - Vehicle",
                    '603010' => "R & M - Furniture & Fixture",
                    '603020' => "R & M - Office Equipment",
                    '603030' => "R & M - Electric",
                    '603040' => "R & M - Others",
                    '603050' => "R & M - Computer",
                    '603060' => "R & M - Building",
                    '603070' => "R & M - Soft wear (SAP & Others)",
                ],
                '60400' => [
                    '602455' => "Allocated Common Cost",
                    '602465' => "Allocated Common Cost -ISS",
                    '602470' => "Allocated Common Cost - Commercial",
                    '602480' => "Allocated Common Cost -A & F",
                    '602490' => "Allocated Common Cost -Welfare Trust",
                    '602500' => "Allocated Common Cost (secretariat)",
                ],
                '61000' => [
                    '610000' => "Documentation Charges",
                    '610010' => "Carrying Charge (outward)",
                    '610020' => "Bank Charges-Export",
                    '610030' => "Advertisement Expenses",
                    '610040' => "Business promotion",
                    '610050' => "Mobile Bill",
                    '610060' => "Printing & Stationery",
                    '610070' => "BTMA Expenses",
                    '610080' => "Gift & Souvenir",
                    '610090' => "Helicopter Expenses",
                    '610100' => "Miscellaneous Expenses",
                ],
                '70000' => [
                    '700000' => "Interest Charges-Export",
                    '700010' => "Interest Expenses",
                    '700020' => "Interest Expense -Inter Company",
                    '700030' => "Interest on FDR",
                    '700040' => "Interest Income (Bank & Others)",
                ],
                '70100' => [
                    '701000' => "Interest income-Intercompany",
                ],
                '70200' => [
                    '702000' => "Wastage Sales",
                    '702090' => "Cost of wastage",
                ],
                '70300' => [
                    '703000' => "Tuition/Term  Fees",
                ],
                '70400' => [
                    '704000' => "Discount Received",
                    '704010' => "Bank Service Charges",
                    '704020' => "Insurance Claim",
                    '704030' => "Discount  Quality",
                    '704040' => "Bank Service Charges",
                ],
                '70500' => [
                    '705000' => "Commission Received",
                    '705010' => "Gain/Loss-Prov Adj/s",
                    '705020' => "Gain/Loss on Adv. Rl",
                    '705030' => "Loss from Assets Sales",
                    '705040' => "Loss from Assets Tra",
                ],
                '70600' => [
                    '706000' => "Gain from Assets sales",
                ],
                '70700' => [
                    '707000' => "Currency Exchange Ga",
                    '707010' => "F.E Gain (loss) - Realised",
                    '707020' => "F.E transactional Gain (loss) -in  BDT currency",
                    '707030' => "F.E transactional Gain (loss) -in  USD currency",
                    '707040' => "F.E Gain (loss)Realized (Margin and FC account)",
                    '707050' => "UNREALISED EXCHANGE GAIN/LOSS",
                ],
                '80000' => [
                    '800000' => "Income Tax Company - Current year Payment",
                    '800010' => "Income Tax Company - Current year Provision",
                ],
            ];

            foreach($groups as $group_code => $accounts){
                $group = AccountGroup::where('code', $group_code)->first();
                if(isset($group->id)){
                    if(count($accounts) > 0){
                        foreach($accounts as $account_code => $name){
                            ChartOfAccount::updateOrCreate([
                                'account_group_id' => $group->id,
                                'code' => $account_code,
                            ], [
                                'name' => $name,
                                'notes' => $name
                            ]);
                        }
                    }
                }else{
                    return $group_code;
                }
            }
        }

        // $groups = AccountGroup::where('group_code_starts_at', '>', '100000')->get();
        // foreach($groups as $key => $group){
        //     $group->group_code_starts_at = $group->code.'01';
        //     $group->group_code_ends_at = $group->code.'99';
        //     $group->save();
        // }

        // $groups = AccountGroup::all();
        // foreach($groups as $key => $group){
        //     $group->coa_code_starts_at = $group->code.'001';
        //     $group->coa_code_ends_at = $group->code.'999';
        //     $group->save();
        // }

        // $accounts = ChartOfAccount::all();
        // foreach($accounts as $key => $account){
        //     $account->code = ChartOfAccount::where('account_group_id', $account->account_group_id)->where('id', '<', $account->id)->count()+$account->accountGroup->coa_code_starts_at;
        //     $account->save();
        // }

        $title = 'Chart of Accounts';
        $companies = Company::all();
        try {
            $all = getAllGroupAndLedgers();

            if(request()->has('pdf')){
                $data = [
                    'title' => $title,
                    'companies' => $companies,
                    'accountGroups' => accountGroups([], 0, false, 10, $all),
                ];
                return viewMPDF('accounting.backend.pages.chartOfAccounts.pdf', $data, $title, $title);
            }

            $level = request()->has('level') ? (int)(request()->get('level')) : 1;
            $data = [
                'title' => $title,
                'companies' => $companies,
                'level' => $level,
                'accountGroupTree' => accountGroupTree([], 0, true, $level, $all),
                'accountGroups' => accountGroups([], 0, true, $level, $all),
                'levels' => coaLevels([], -2, 0, $all),
            ];

            return view('accounting.backend.pages.chartOfAccounts.index', $data);
        }catch (\Throwable $th){
             return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        $data = [
            'title' => 'New Ledger',
            'currencyTypes' => CurrencyType::all(),
            'groups' => accountGroupOptions([], 0, 0, getAllGroupAndLedgers()),
            'accountDefaultSettings' => accountDefaultSettings(),
            // 'code' => uniqueCodeWithoutPrefix(4,'chart_of_accounts','code')
        ];

        return view('accounting.backend.pages.chartOfAccounts.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'account_group_id' => 'required',
            'code' => 'required|unique:chart_of_accounts',
            'name' => 'required',
            'notes' => 'required',

            'currency_id' => 'required',
            'date' => 'required',
            'time' => 'required',
        ]);

        DB::beginTransaction();
        try{
            $account = new ChartOfAccount();
            $account->fill($request->all());
            $account->bank_or_cash = isset($request->bank_or_cash) ? 1 : 0;
            $account->reconciliation = isset($request->reconciliation) ? 1 : 0;
            $account->exchange_rate_id = getExchangeRates($request->currency_id, $request->date, $request->time)['rate']->id;
            $account->save();

            reviewStatus($account);

            $notification = [
                'message' => "Ledger Account has been created successfully",
                'alert-type' => 'success'
            ];

            DB::commit();
            return redirect('accounting/chart-of-accounts/create?company_id='.$account->accountGroup->company_id)->with($notification);
        }catch (\Throwable $th){
            Db::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function show($account_group_id)
    {
        if(request()->has('account_id')){
            $account = ChartOfAccount::find(request()->get('account_id'));
            if($account->account_group_id == $account_group_id){
                return $account->code;
            }
        }

        $group = AccountGroup::find($account_group_id);
        return ChartOfAccount::where('account_group_id', $account_group_id)->count()+$group->coa_code_starts_at;
    }

    public function edit($id)
    {
        $account = ChartOfAccount::findOrFail($id);
        $data = [
            'title' => 'Edit Ledger',
            'currencyTypes' => CurrencyType::all(),
            'groups' => accountGroupOptions([], $account->account_group_id, 0, getAllGroupAndLedgers()),
            'account' => $account
        ];

        return view('accounting.backend.pages.chartOfAccounts.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'account_group_id' => 'required',
            'code' => 'required|unique:chart_of_accounts,code,'.$id,
            'name' => 'required',
            'notes' => 'required',

            'currency_id' => 'required',
            'date' => 'required',
            'time' => 'required',
        ]);

        DB::beginTransaction();
        try{
            $account = ChartOfAccount::find($id);
            $account->fill($request->all());
            $account->bank_or_cash = isset($request->bank_or_cash) ? 1 : 0;
            $account->reconciliation = isset($request->reconciliation) ? 1 : 0;
            $account->exchange_rate_id = getExchangeRates($request->currency_id, $request->date, $request->time)['rate']->id;
            $account->save();

            reviewStatus($account);

            $notification = [
                'message' => "Ledger Account has been updated successfully",
                'alert-type' => 'success'
            ];

            DB::commit();
            return redirect('accounting/chart-of-accounts?company_id='.$account->accountGroup->company_id)->with($notification);
        }catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try{
            ChartOfAccount::find($id)->delete();

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Account has been Deleted!"
            ]);
        }catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }
}
