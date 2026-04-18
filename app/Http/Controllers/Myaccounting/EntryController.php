<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\User;
use App\Models\PmsModels\Accounts\Company;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\Accounts\FiscalYear;
use App\Models\PmsModels\Accounts\EntryType;
use App\Models\PmsModels\Accounts\Tag;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\IOUAdjustment;
use App\Models\Transport\TrVehicle;
use App\Models\PmsModels\Suppliers;
use App\Models\PmsModels\LicenseRenewalSupplier;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Grn\GoodsReceivedItemStockIn;
use App\Models\PmsModels\SupplierPayment;
use App\Models\PmsModels\SupplierLedgers;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\AdvanceCategory;
use App\Models\PmsModels\Purchase\PurchaseOrderEntry;
use App\Models\Merch\MrCommonApproval;
use App\Models\PmsModels\Accounts\CurrencyType;
use App\Models\PmsModels\Accounts\Currency;
use App\Models\PmsModels\Accounts\ExchangeRate;
use App\Models\PmsModels\EmployeeLedger;
use App, DB, DataTables, File;
use App\Models\Hr\Unit;
use Illuminate\Support\Facades\Auth;
use App\Services\Finance\FinanceService;
use App\Imports\Accounting\BankStatementImport;
use App\Models\PmsModels\IOU;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\PmsModels\FCLCustomer;
use App\Models\PmsModels\ReceivableLocalSupplier;
use App\Models\PmsModels\Utilities;
use App\Models\PmsModels\Grn\GoodsReceivedNote;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\Commercial\InsuranceCompany;
use App\Models\Transport\TrSupplier;
use App\Models\BillTracking\BillReceive;
use App\Models\PmsModels\OfficeFactoryRentSupplier;
use App\Models\Merch\SubContractSupplier;
use App\Models\Commercial\Setup\CnfAgent;
use App\Models\Inventory\MrSupplier;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\MrBuyer;
use App\Models\PmsModels\CoaOb;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Merch\Supplier;
class EntryController extends Controller
{
    public $financeService;
    public function __construct(FinanceService $financeService){
        $this->financeService = $financeService;
    }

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

    public function headerColumns($value='')
    {
        return array(
            ['SL', 'SL'],
            ['unit', 'unit', 'text-center'],
            ['date', 'date', 'text-center'],
            ['code', 'code', 'text-center'],
            ['reference', 'reference', 'text-center'],
            ['debit_ledger', 'debit_ledger', 'text-center'],
            ['credit_ledger', 'credit_ledger', 'text-center'],
            ['source', 'source', 'text-center'],
            //['currency', 'currency', 'text-center'],
            ['debit', 'debit', 'text-right'],
            ['credit', 'credit', 'text-right'],
            //['options', 'options', 'text-center','width:15%']
        );
    }

    public function custom_qry(){
        $qry = SupplierLedgers::whereNull('coa_id')
        ->where('entry_id', '>', 0)
        //->whereIn('id', [60956, 60955, 60954])
        ->orderBy('created_at', 'desc')
        ->get();
        $arr = [];
        $sl = 1;
        foreach($qry as $ftc){
            $items = EntryItem::whereEntryId($ftc->entry_id);
            if($ftc->debit > 0){
                $items = $items->where('amount', $ftc->debit)->where('debit_credit', 'D');
            }

            if($ftc->credit > 0){
                $items = $items->where('amount', $ftc->credit)->where('debit_credit', 'C');
            }

            $items = $items->first();

            if($items){
                SupplierLedgers::where('id', $ftc->id)->update([
                    'coa_id' => $items->chart_of_account_id
                ]);
                $sl++;
            }

            $arr[] = [
                'id' => $ftc->id,
                'entry_id' => $ftc->entry_id,
                'debit' => $ftc->debit,
                'credit' => $ftc->credit,
                'coa_id' => $items ? $items->chart_of_account_id : '',
                'type' => $items ? $items->debit_credit : '',
            ];
        }

        return $sl;

        // "id": 47407,
        // "supplier_id": "253",
        // "supplier_payment_id": "0",
        // "date": "2024-12-28",
        // "exchange_rate_id": "3",
        // "opening_balance": "-147464",
        // "debit": "60500",
        // "credit": "0",
        // "closing_balance": "-207964",
        // "payment_type": "cash",
        // "bank_account_id": "0",
        // "payment_details": "Bill Settlement",
        // "notes": " Bill Settlement :: [Bill NO:: 7028]",
        // "created_by": "368",
        // "updated_by": null,
        // "created_at": "2024-12-27T22:23:24.000000Z",
        // "updated_at": "2024-12-27T22:23:24.000000Z",
        // "deleted_at": null,
        // "supplier_type": "6",
        // "entry_id": "104014",
        // "coa_id": null

        // $qry = DB::table('pms.supplier_ledgers as sl')
        // ->join('pms.entries as e', 'e.id', 'sl.entry_id')
        // ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
        // ->select(
        //     'sl.id as sl_id',
        //     'sl.debit as sl_debit',
        //     'sl.credit as sl_credit',
        //     'ei.amount',
        //     'ei.chart_of_account_id as coa_id',
        //     'e.debit as e_debit',
        //     'e.credit as e.credit',
        //     'sl.entry_id as sl_entry',
        //     'ei.entry_id as ei_entry',
        //     'e.id as e_entry',
        // )
        // ->where('e.is_manual', 1)
        // ->where('sl.entry_id', '>', 0)
        // ->whereNull('sl.coa_id')
        // ->orderBy('e.id', 'desc')
        // ->limit(20)
        // ->get();
        //SupplierLedgers:: with(['items'])->whereNull('coa_id')->get();
        return $arr;
    }

    public function unit2entries(){
        $qry = EntryItem::where(function($q){
            $q->whereNull('unit_id')->orWhere('unit_id', 0);
        })->latest()->get(['id', 'cost_centre_id', 'entry_id']);
        $effected_rows = 0;
        foreach($qry as $ftc){
            if($ftc->cost_centre_id){
                $unit_id = CostCentre::find($ftc->cost_centre_id)->hr_unit_id;
                EntryItem::where('id', $ftc->id)->update([
                    'unit_id' => $unit_id
                ]);
                Entry::where('id', $ftc->entry_id)->update([
                    'unit_id' => $unit_id
                ]);

                $effected_rows++;
            }
        }

        return $effected_rows;
    }

    public function new_index(){
        // dd(User::permission('TT Bill Submiitter')->pluck('name')->sort()->implode(', '));
        $this->unit2entries();
        $coa_ids = DB::table('pms.chart_of_accounts')
        ->select(
            'id',
            DB::raw("CONCAT(code, ' - ', name) as name")
        )
        ->orderBy('code', 'asc')
        ->get();

        $cost_centers = CostCentre::orderBy('name', 'asc')->get();
        $md_sir_cost_centers = CostCentre::whereIn('id', Entry::$md_sir_cost_centre)->orderBy('name', 'asc')->get();
        $data['data'] = [
            'title' => 'Entries',
            'entryTypes' => EntryType::all(),
            'units' => Unit::where('hr_unit_id', '<>', 5)->get(),
            'entry_edit' => auth()->user()->can('Voucher Edit'),
            'cost_centers' => $cost_centers,
            'md_sir_cost_centers' => $md_sir_cost_centers,
            'coa_ids' => $coa_ids,
            'supplier_ledger_selection_coa_ids' => ChartOfAccount::where('supplier_ledger_selection', 1)->pluck('id'),
            'vehicle_selection_coa_ids' => ChartOfAccount::where('vehicle_selection', 1)->pluck('id'),
            'employee_selection_coa_ids' => ChartOfAccount::where('employee_selection', 1)->pluck('id'),
            'suppliers' => Supplier::orderBy('sup_name', 'asc')->where('status', 1)->get(['sup_id', 'sup_name']),
            'vehicles' => TrVehicle::select('id','vehicle_no', DB::raw("'7' as supplier_type"))->get(),
            'employees' => User::orderBy('name', 'asc')->whereNotNull('name')->select(
                'id',
                DB::raw("CONCAT(name, ' - ', associate_id) as name")
            )->get()
        ];
        return view('accounting.backend.pages.entries.index-new', $data);
    }

    public function dataTable(Request $e){
        // dd($e->all());
        $qry = Entry::with([
            'unit',
            'items',
            'items.chartOfAccount'
        ])
        ->where(function($q){
            $q->where('debit', '>', 0)
            ->orWhere('credit', '>', 0);
        })
        ->when($e->code, function($q) use ($e){
            $q->where(function($p) use ($e){
                $p->where('code', 'like', '%'.$e->code.'%')
                ->orWhere('number', 'like', '%'.$e->code.'%');
            });
        })
        ->when($e->usd, function($q) use ($e){
            $q->where('json_details', 'like', '%usd '.$e->usd.'%');
        })
        ->when($e->amount, function($q) use ($e){
            $q->where('debit', $e->amount)->orWhere('credit', $e->amount);
        })
        ->when($e->ledger_code, function($q) use ($e){
            $q->whereHas('items.chartOfAccount', function($r) use ($e){
                $r->where('code', $e->ledger_code);
            });
        })
        ->when($e->coa_id, function($q) use ($e){
            $q->whereHas('items', function($r) use ($e){
                $r->whereIn('chart_of_account_id', $e->coa_id);
            });
        })
        ->when($e->cheque_no, function($q) use ($e){
            $q->where('notes', 'like', '%'.$e->cheque_no.'%');
            $q->whereHas('items', function($r) use ($e){
                $r->where('narration', 'like', '%'.$e->cheque_no.'%');
            });
        })
        ->when($e->narration, function($q) use ($e){
            $q->where('notes', 'like', '%'.$e->narration.'%');
            $q->whereHas('items', function($r) use ($e){
                $r->where('narration', 'like', '%'.$e->narration.'%');
            });
        })
        ->when($e->unit_id, function($q) use ($e){
            $q->whereIn('unit_id', $e->unit_id);
        })
        ->when($e->comp_status, function($q) use ($e){
            $q->where('compliance_status', $e->comp_status);
        })
        ->when($e->from_date && $e->to_date, function($q) use ($e){
            $q->whereBetween('date', [$e->from_date, $e->to_date]);
        })
        // ->when(isset($e->is_audit), function($q) use ($e){
        //     $q->where('tr_to_audit', 0);
        // })
        ->orderBy('date', 'desc');

        if($e->per_page == 'All' && $qry->count() > 0) {
            $per_page = $qry->count();
        } else if ($e->per_page == 'All' && $qry->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $e->per_page;
        }
        $qry = $qry->paginate($per_page);
        
        return new QueryBuilderBaseDataTableCollection($qry);
    }

    public function index()
    {
        return redirect(url('accounting/entries-new'));
        try {

            $this->unit2entries();

            $title = 'Entries';
            $entries = Entry::with([
                'purchaseOrder',
                'exchangeRate.currency',
                'items.chartOfAccount',
                'entryType',
                'items.costCentre.company'
            ])
            ->whereHas('items', function($query){
                $query->where('amount', '>', 0);
            })
            ->when(!datatableOrdering(), function($query){
                return $query->orderBy('date', 'desc');
            });

            if (request()->ajax()) {
                return DataTables::of($entries)
                ->addIndexColumn()
                ->addColumn('unit', function($entry){
                    return entryUnits($entry);
                })
                ->addColumn('reference', function($entry){
                    if(auth()->user()->hasPermissionTo('entry-view')){
                        return '<a class="text-primary" target="_blank" href="'.url('accounting/entries/'.$entry->id).'">'.$entry->number.'</a>';
                    }

                    return $entry->number;
                })
                ->filterColumn('code', function ($query, $keyword) {
                    return $query->where('code', 'LIKE', '%'.$keyword.'%');
                })
                ->filterColumn('reference', function ($query, $keyword) {
                    return $query->where('number', 'LIKE', '%'.$keyword.'%');
                })
                ->orderColumn('reference', function ($query, $order) {
                    return $query->orderby('number', $order);
                })
                ->addColumn('debit_ledger', function($entry){
                    return  '<a class="text-primary" onclick="getShortDetails($(this))" data-id="'.($entry->id).'" data-entry-type="'.($entry->entryType->name).'" data-code="'.($entry->code).'">
                                <p style="width: 150px;white-space: normal">'.implode(', ', array_unique($entry->items->where('debit_credit', 'D')->pluck('chartOfAccount.code')->toArray())).'</p>
                            </a>';
                })
                ->filterColumn('debit_ledger', function ($query, $keyword) {
                    return $query->whereHas('items.chartOfAccount', function ($query) use($keyword) {
                        $query->where('code', 'LIKE', '%'.$keyword.'%');
                    })
                    ->whereHas('items', function ($query) use($keyword) {
                        $query->where('debit_credit', 'D');
                    });
                })
                ->orderColumn('debit_ledger', function ($query, $order) {
                    return pleaseSortMe($query, $order, EntryItem::select('chart_of_accounts.code')
                        ->join('chart_of_accounts', 'chart_of_accounts.id', '=', 'entry_items.chart_of_account_id')
                        ->whereColumn('entry_items.entry_id', 'entries.id')
                        ->take(1)
                    );
                })
                ->addColumn('credit_ledger', function($entry){
                    return  '<a class="text-primary" onclick="getShortDetails($(this))" data-id="'.($entry->id).'" data-entry-type="'.($entry->entryType->name).'" data-code="'.($entry->code).'">
                                <p style="width: 150px;white-space: normal">'.implode(', ', array_unique($entry->items->where('debit_credit', 'C')->pluck('chartOfAccount.code')->toArray())).'</p>
                            </a>';
                })
                ->filterColumn('credit_ledger', function ($query, $keyword) {
                    return $query->whereHas('items.chartOfAccount', function ($query) use($keyword) {
                        $query->where('code', 'LIKE', '%'.$keyword.'%');
                    })
                    ->whereHas('items', function ($query) use($keyword) {
                        $query->where('debit_credit', 'C');
                    });
                })
                ->orderColumn('credit_ledger', function ($query, $order) {
                    return pleaseSortMe($query, $order, EntryItem::select('chart_of_accounts.code')
                        ->join('chart_of_accounts', 'chart_of_accounts.id', '=', 'entry_items.chart_of_account_id')
                        ->whereColumn('entry_items.entry_id', 'entries.id')
                        ->take(1)
                    );
                })
                ->addColumn('type', function($entry){
                    return $entry->entryType->name;
                })
                ->filterColumn('type', function ($query, $keyword) {
                    return $query->whereHas('entryType', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('type', function ($query, $order) {
                    return pleaseSortMe($query, $order, EntryType::select('entry_types.name')
                        ->whereColumn('entry_types.id', 'entries.entry_type_id')
                        ->take(1)
                    );
                })
                ->addColumn('source', function($entry){
                    $entry_notes = $entry->notes;
                    if($entry->purchaseOrder){
                        $entry_notes .= ' | '. ucwords(str_replace('-', ' ', $entry->purchaseOrder->type));
                    } else if($entry->items->first() && $entry->items->first()->narration){
                        $entry_notes .= ' | '. $entry->items->first()->narration;
                    }
                    return $entry_notes;
                })
                ->filterColumn('source', function ($query, $keyword) {
                    return $query->where(function($query) use($keyword){
                        return $query->where(function($query) use($keyword){
                            return $query->whereHas('purchaseOrder', function ($query) use($keyword) {
                                $query->where('type', 'LIKE', '%'.$keyword.'%');
                            });
                        })
                        ->orWhere(function($query) use($keyword){
                            return $query->where('notes', 'LIKE', '%'.$keyword.'%');
                        });
                    });
                })
                ->orderColumn('source', function ($query, $order) {
                    return pleaseSortMe($query, $order, PurchaseOrderEntry::select('purchase_order_entries.type')
                        ->whereColumn('purchase_order_entries.entry_id', 'entries.id')->take(1)
                    );
                })
                ->addColumn('currency', function($entry){
                    return $entry->exchangeRate ? $entry->exchangeRate->currency->code : '';
                })
                ->filterColumn('currency', function ($query, $keyword) {
                    return $query->whereHas('exchangeRate.currency', function ($query) use($keyword) {
                        $query->where('code', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('currency', function ($query, $order) {
                    return pleaseSortMe($query, $order, ExchangeRate::select('currencies.code')
                        ->join('currencies', 'currencies.id', '=', 'exchange_rates.currency_id')
                        ->whereColumn('exchange_rates.id', 'entries.exchange_rate_id')
                        ->take(1)
                    );
                })
                ->addColumn('options', function($entry){
                    $actions = view('accounting.backend.pages.approval-stage',[
                        'object' => $entry
                    ])->render();

                    $actions .= view('accounting.backend.pages.approval',[
                        'object' => $entry,
                        'table' => 'entries'
                    ])->render();

                    if(auth()->user()->canany(['reverse-finance-posting']) && $entry->is_manual == 1 && $entry->is_reversed == 0){
                        $actions .= '<a class="btn btn-xs btn-danger mt-1 mb-1" href="'.url('accounting/entries/'.$entry->id.'?reverse').'"><i class="las la-retweet"></i>&nbsp;Reverse</a>';
                    }

                    return $actions;
                })
                ->rawColumns(['reference', 'debit_ledger', 'credit_ledger', 'options'])
                ->make(true);
            }

            return view('accounting.backend.pages.entries.index', [
                'title' => $title,
                // 'companies' => Company::has('costCentres')->get(),
                'units' => Unit::where('hr_unit_id','<>',5)->get(),
                'entryTypes' => EntryType::all(),
                'headerColumns' => $this->headerColumns()
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function missing_journal_entries(Request $e){
        return 'on-hold';
        //journal section
        $datetime = date('Y-m-d H:i:s', strtotime($e->date.' '.$e->time));
        $exchangeRateId = '';
        $json_data = (object)[];

        $item_data = [];
        // array_push($item_data, [
        //     'cost_centre_id' => '',
        //     'chart_of_account_id' => '',
        //     'debit' => $e->debit_amount,
        //     'credit' => '',
        //     'narration' => $e->narrative,
        //     'type' => '',
        //     'source' => '',
        // ]);

        // array_push($item_data, [
        //     'cost_centre_id' => '',
        //     'chart_of_account_id' => '',
        //     'debit' => '',
        //     'credit' => $e->debit_amount,
        //     'narration' => $e->narrative,
        //     'type' => '',
        //     'source' => '',
        // ]);

        //$entry_type_id, $datetime, $tag_id, $number, $notes, $items, $exchange_rate_id = 3, $is_advance = 0, $advance_category_id = 0, $is_manual = 0, $company_id = 0,$json_data, $meta = []
        $x = $this->financeService->saveLedgerEntries(
            4, $datetime, 1, '', 'Bank Charge', $item_data, $exchangeRateId, 0, 0, 0, '', $json_data
        );
        return $x;
    }

    // public function bank_statement_preview(Request $e){
    //     $file = $e->file('bank_statement_upload');

    //     $arr = [];
    //     if($file){
    //         $sheets = Excel::toArray(new BankStatementImport, $file);
    //         if(isset($sheets[0])){
    //             foreach($sheets as $sheet){
    //                 $arr = collect($sheet)->toArray();
    //             }
    //         }
    //     }

    //     $data = [];
    //     foreach($arr as $ftc){
    //         $bank_info = DB::table('pms.bank_accounts as ba')
    //         ->join('pms.bank_account_types as bat', 'bat.id', 'ba.type')
    //         ->join('pms.chart_of_accounts as coa', 'coa.id', 'ba.chart_of_account_id')
    //         ->join('pms.account_groups as ag', 'ag.id', 'coa.account_group_id')
    //         ->join('pms.account_groups as ag2', 'ag2.id', 'ag.parent_id')
    //         ->select(
    //             'coa.name as ledger_head',
    //             'coa.id as coa_id',
    //             'coa.code as ledger_code',
    //             'ag.code as group_code',
    //             'ag.name as group_name',
    //             'ag2.name as group2_name',
    //             'ag2.code as group2_code',
    //         )->where('ba.number', $ftc['account_number']);
    //         $bank = $bank_info->exists() ? $bank_info->first() : '';

    //         $data[] = [
    //             "ledger_head" => $bank ? $bank->ledger_head : '',
    //             "ledger_code" => $bank ? $bank->ledger_code : '',
    //             "group_code" => $bank ? $bank->group_code : '',
    //             "group_name" => $bank ? $bank->group_name : '',
    //             "group2_name" => $bank ? $bank->group2_name : '',
    //             "group2_code" => $bank ? $bank->group2_code : '',
    //             "coa_id" => $bank ? $bank->coa_id : '',
    //             "narrative" => $ftc['narrative'],
    //             "value_date" => $ftc['value_date'],
    //             "time" => $ftc['time'],
    //             "account_name" => $ftc['account_name'],
    //             "currency" => $ftc['currency'],
    //             "debit_amount" => $ftc['debit_amount'] ?: 0,
    //             "credit_amount" => $ftc['credit_amount'] ?: 0,
    //             "effective_ledger_code" => $ftc['effective_ledger_code'],
    //             "unique_type_number" => $ftc['unique_type_number'],
    //             "most_related_source" => $ftc['most_related_source'],
    //         ];
    //     }

    //     return $data;
    // }

    public function edit($id){
        // $data = $this->create($id);
        // return view('accounting.backend.pages.entries.latest-edit', $data);
        // return $data;

        $supType00 = User::select('id', 'name', 'associate_id', DB::raw("'0' AS supplier_type"), DB::raw("'Employee' AS stype"))->get()->toArray();
        $supType01 = MrSupplier::select('sup_id as id', 'sup_name as name', DB::raw("'1' AS supplier_type"), DB::raw("'Merchandising' AS stype"))->where('status', 1)->orderBy('sup_name', 'asc')->get()->toArray();
        $supType07 = TrVehicle::select('id','vehicle_no as name', DB::raw("'7' as supplier_type"), DB::raw("'Vehicle' AS stype"))->get()->toArray();
        $supType09 = MrBuyer::select('b_id as id', 'b_name as name', DB::raw("'9' AS supplier_type"), DB::raw("'MR Buyer' AS stype"))->get()->toArray();
        $all_sups = array_merge($supType00, $supType01, $supType07, $supType09);
        $suppliers = [];
        foreach($all_sups as $k => $ftc){
            $suppliers[] = (object) [
                'sl'        => $k+1,
                'id'        => $ftc['id'],
                'name'      => ltrim($ftc['name'], " ") . ' ['. $ftc['stype'] .']',
                'emp_id'    => @$ftc['associate_id'] ? ' ['. $ftc['associate_id'] .']' : '',
                'stype'     => $ftc['supplier_type']
            ];
        }

        usort($suppliers, function($a, $b) {
            return $a->name <=> $b->name;
        });

        $entry = Entry::with(['items', 'supplierLedgers', 'employeeLedger'])->findOrFail($id);
        $get_unit_id = request()->has('unit') ? request()->unit : $entry->items[0]->costCentre->hr_unit_id;
        $unit = Unit::where('hr_unit_id', $get_unit_id)->first();
        $employees = User::orderBy('name', 'asc')->get(['id', 'name', 'associate_id']);
        $cc = CostCentre::where('hr_unit_id', $unit->hr_unit_id)->whereNotNull('account_group_id')->get(['id', 'name', 'code']);

        $data = [
            'title' => 'Edit '.$entry->entryType->name.' Entry #'.$entry->code,
            'tags' => Tag::all(),
            'fiscalYear' => getActiveFiscalYear($entry->items[0]->costCentre->company_id),
            'chartOfAccountsOptions' => chartOfAccountsOptions([], 0, 0, getAllGroupAndLedgers()),
            'entry' => $entry,
            'costCentres' => getUnitCostCentres(false, $unit->hr_unit_id, 'yes'),
            'mdSirCostCentres' => getMDSirCostCentres(),
            'subCostCentres' => $cc,
            'mdSirCoa' => Entry::MD_SIR_COA,
            'unit' => $unit,
            'employees' => $employees,
            'suppliers' => $suppliers,
            'units' => Unit::where('hr_unit_id','<>',5)->get(),
        ];

        return view('accounting.backend.pages.entries.edit', $data);
    }

    public function getPurchaseOrders(Request $e){
        // $accountDefaultSettings = accountDefaultSettings();
        // $qry = PurchaseOrder::where('is_closed', 0)->where('reference_no', 'like', '%'.$e->terms.'%')->take(10)->get();
        // $arr = [];
        // foreach($qry as $ftc){
        //     $supplier = $ftc->relQuotation->relSuppliers;
        //     $advance_account = (isset($supplier->advance_account_id) && $supplier->advance_account_id > 0 ? $supplier->advance_account_id : $accountDefaultSettings['supplier_advance_account']);
        //     $payable_account = (isset($supplier->payable_account_id) && $supplier->payable_account_id > 0 ? $supplier->payable_account_id : $accountDefaultSettings['tpl_acc_id']);

        //     if($ftc->project_id > 0){
        //         $advance_account = (isset($supplier->advance_account_id_project) && $supplier->advance_account_id_project > 0 ? $supplier->advance_account_id_project : $accountDefaultSettings['supplier_advance_account_project']);
        //         $payable_account = (isset($supplier->payable_account_id_project) && $supplier->payable_account_id_project > 0 ? $supplier->payable_account_id_project : $accountDefaultSettings['tpp_acc_id']);
        //     }

        //     $credit_account = $accountDefaultSettings['bank_account'];
        //     $getPODueAmount = getPODueAmount($ftc);
        //     if($getPODueAmount > 0){
        //         $arr[] = [
        //             'id' => $ftc->id,
        //             'advance_account' => $advance_account,
        //             'payable_account' => $payable_account,
        //             'credit_account' => $credit_account,
        //             'getPODueAmount' => $getPODueAmount,
        //             'supplier_id' => $ftc->relQuotation->supplier_id,
        //             'currency_id' => $ftc->relQuotation->exchangeRate->currency_id,
        //             'symbol' => $ftc->relQuotation->exchangeRate->currency->symbol,
        //             'reference_no' => $ftc->reference_no,
        //             'po_date' => $ftc->po_date,
        //         ];
        //     }            
        // }

        // return $arr;
    }

    public function create($id = null){
        $hr_unit_id     = request()->get('unit');
        $company_id     = request()->get('company');
        $journal_type   = request()->get('type');

        if($id){
            $info = Entry::with(['unit', 'entryType'])->find($id);
            $hr_unit_id     = $info->unit->hr_unit_id;
            $company_id     = $info->unit->company_id;
            $journal_type   = $info->entryType->label;
        }

        try{
            $general_suppliers = MrSupplier::select('sup_id as id', 'sup_code as code', 'sup_name as name')->selectRaw("'1' AS supplier_type")->where('status', 1)->orderBy('sup_name', 'asc')->get();
            // $pms_suppliers = Suppliers::where('status', 'Active')->whereIn('approved_by',['purchase-approved','management-approved'])->select('id', 'name', 'code')->selectRaw("'2' AS supplier_type")->get()->toArray();
            // $transport_supplier = TrSupplier::where('status', 1)->select('id', 'name', 'code')->selectRaw("'3' AS supplier_type")->get()->toArray();
            // $shipping_supplier = ShippingCompany::select('id', 'short_name as name', DB::raw("null as code"))->selectRaw("'4' AS supplier_type")->get()->toArray();
            // $export_forwarder = ExportForwarder::select('id', DB::raw("null as code"), 'name')->selectRaw("'5' AS supplier_type")->get()->toArray();
            // $insurance_company = InsuranceCompany::select('id', 'company_name as name', DB::raw("null as code"))->selectRaw("'6' AS supplier_type")->get()->toArray();
            // $vehicles = TrVehicle::select('id','vehicle_no as name', DB::raw("'7' as supplier_type"))->get()->toArray();
            // $cnf_agent = CnfAgent::select('id', 'agent_name as name', DB::raw("'8' as supplier_type"))->get()->toArray();
            // $mr_buyer = MrBuyer::select('b_id as id', 'b_name as name', DB::raw("'9' as supplier_type"))->get()->toArray();            
            // $subContractSuppliers1 = SubContractSupplier::select('id', 'sup_name as name', DB::raw("'10' as supplier_type"))->selectRaw("'10' AS supplier_type")->orderBy('sup_name', 'asc')->get()->toArray();
            // $combine_suppliers1 = FCLCustomer::select('id', 'name', DB::raw("'11' as supplier_type"))->get()->toArray();
            // $OfficeFactoryRentSupplier1 = OfficeFactoryRentSupplier::select('id', 'name', DB::raw("'13' as supplier_type"))->get()->toArray();
            // $LicenseRenewalSupplier = LicenseRenewalSupplier::select('id','name', DB::raw("'15' as supplier_type"))->orderBy('name', 'asc')->get()->toArray();

            // $general_suppliers = array_merge($mr_suppliers, $pms_suppliers, $transport_supplier, $shipping_supplier, $export_forwarder, $insurance_company, $cnf_agent, $mr_buyer, $OfficeFactoryRentSupplier1, $subContractSuppliers1, $combine_suppliers1);
            //return $general_suppliers;

            // $OfficeFactoryRentSupplier = OfficeFactoryRentSupplier::select('id', 'name', DB::raw("null as code"))->selectRaw("'13' AS supplier_type")->get();
            // $subContractSuppliers = SubContractSupplier::select('id', 'sup_name as name', DB::raw("null as code"))->selectRaw("'10' AS supplier_type")->orderBy('sup_name', 'asc')->get();
            // $combine_suppliers = FCLCustomer::select('id', 'name')->selectRaw("'11' AS supplier_type")->orderBy('name', 'asc')->get();
            //$rcv_lcl_sups = ReceivableLocalSupplier::select('id', 'name', 'code')->selectRaw("'14' AS supplier_type")->orderBy('name', 'asc')->get()->toArray();
            //$combine_suppliers = array_merge($fcl_customers, $rcv_lcl_sups);
            // $utilities = Utilities::all();

            $unit = Unit::where('hr_unit_id', $hr_unit_id)->first();
            $cash_point = ChartOfAccount::whereIn('account_group_id', [221,222])->where('unit_id', $unit->hr_unit_id);
            $cash_point_id = "";
            if($cash_point->exists()){
                $cash_point_id = $cash_point->first()->id;
            }
            if(!$unit){
                return redirect('accounting/entries');
            }
            $company = Company::where('id', $company_id)->first();
            if(!isset($company->id)){
                return redirect('accounting/entries');
            }

            $entryType = EntryType::where('label', $journal_type)->first();
            if(!isset($entryType->id)){
                return redirect('accounting/entries');
            }

            // $purchaseOrders = [];
            // if($journal_type == "payment"){
            //     $purchaseOrders = PurchaseOrder::where('is_closed', 0)->get();
            // }

            $accountDefaultSettings = accountDefaultSettings();
            $vehicles = TrVehicle::select('id','vehicle_no as name', DB::raw("'7' as supplier_type"))->get()->toArray();
            $LicenseRenewalSupplier = LicenseRenewalSupplier::select('id','name', DB::raw("'15' as supplier_type"))->orderBy('name', 'asc')->get()->toArray();
            $combine_suppliers2 = array_merge($LicenseRenewalSupplier, $vehicles);
            $employees = User::orderBy('name', 'asc')->get(['id', 'name', 'associate_id']);

            $cc = CostCentre::where('hr_unit_id', $unit->hr_unit_id)->whereNotNull('account_group_id')->get(['id', 'name', 'code']);
            $data = [
                'title' => 'New '.$entryType->name.' Entry',
                'suppliers' => Supplier::has('relQuotations.relPurchaseOrder')
                ->where([
                    'approved_by' => 'management-approved',
                    'status' => 1
                ])->get(),
                'accountDefaultSettings' => $accountDefaultSettings,
                'systemCurrency' => systemCurrency($accountDefaultSettings['currency_id'], $accountDefaultSettings),
                'unit' => $unit,
                'units' => Unit::where('hr_unit_id', '<>', 5)->get(),
                'company' => $company,
                'entryType' => $entryType,
                'vehicles' => $vehicles,
                //'fcl_customers' => $fcl_customers,
                'general_suppliers' => $general_suppliers,
                'utilities' => $general_suppliers,
                'employees' => $employees,
                'tags' => Tag::all(),
                'fiscalYear' => getActiveFiscalYear($company->id),
                'currencyTypes' => CurrencyType::with(['currencies'])->get(),
                'costCentres' => getUnitCostCentres(false, $unit->hr_unit_id, 'yes'),
                'mdSirCostCentres' => getMDSirCostCentres(),
                'mdSirCoa' => Entry::MD_SIR_COA,
                'subCostCentres' => $cc,
                //'chartOfAccountsOptions' => chartOfAccountsOptions([], 0, 0, getAllGroupAndLedgers(), $hr_unit_id, 'nospace'),
                'chartOfAccountsOptions' => chartOfAccountsOptions([], 0, 0, getAllGroupAndLedgers(), '', 'nospace'),
                // 'purchaseOrders' => $purchaseOrders,
                // 'suppliers' => Suppliers::whereHas('relQuotations.relPurchaseOrder', function($query) use($purchaseOrders){
                //     return $query->whereIn('id', isset($purchaseOrders[0]) ? $purchaseOrders->pluck('id')->toArray() : []);
                // })->get(),
                'advanceCategories' => AdvanceCategory::all(),
                'OfficeFactoryRentSuppliers' => $general_suppliers,
                'subContractSuppliers' => $general_suppliers,
                'combine_suppliers' => $general_suppliers,
                'combine_suppliers2' => $general_suppliers,
                'cash_point_id' => $cash_point_id
            ];

            // if($id){
            //     return $data;
            // }

            return view('accounting.backend.pages.entries.create', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    //new version will apply using this codes
    // public function create($id = null){
    //     //old version

    //     //new version
    //     $hr_unit_id     = request()->get('unit');
    //     $company_id     = request()->get('company');
    //     $journal_type   = request()->get('type');

    //     if($id){
    //         $info = Entry::with(['unit', 'entryType'])->find($id);
    //         $hr_unit_id     = $info->unit->hr_unit_id;
    //         $company_id     = $info->unit->company_id;
    //         $journal_type   = $info->entryType->label;
    //     }

    //     try{
    //         $sup_1 = MrSupplier::select('sup_id as id', 'sup_name as name', DB::raw("'1' as supplier_type"))->get()->toArray();
    //         $sup_2 = Suppliers::select('id', 'name', DB::raw("'2' as supplier_type"))->get()->toArray();
    //         $sup_3 = TrSupplier::select('id', 'name', DB::raw("'3' as supplier_type"))->get()->toArray();
    //         $sup_4 = ShippingCompany::select('id', 'short_name as name', DB::raw("'4' as supplier_type"))->get()->toArray();
    //         $sup_5 = ExportForwarder::select('id', 'name', DB::raw("'5' as supplier_type"))->get()->toArray();
    //         $sup_6 = InsuranceCompany::select('id', 'company_name as name', DB::raw("'6' as supplier_type"))->get()->toArray();
    //         $sup_7 = TrVehicle::select('id','vehicle_no as name', DB::raw("'7' as supplier_type"))->get()->toArray();
    //         $sup_8 = CnfAgent::select('id', 'agent_name as name', DB::raw("'8' as supplier_type"))->get()->toArray();
    //         $sup_9 = MrBuyer::select('b_id as id', 'b_name as name', DB::raw("'9' as supplier_type"))->get()->toArray();            
    //         $sup_10 = SubContractSupplier::select('id', 'sup_name as name', DB::raw("'10' as supplier_type"))->get()->toArray();
    //         $sup_11 = FCLCustomer::select('id', 'name', DB::raw("'11' as supplier_type"))->get()->toArray();
    //         $sup_12 = Utilities::select('id', 'name', DB::raw("'12' as supplier_type"))->get()->toArray();
    //         $sup_13 = OfficeFactoryRentSupplier::select('id', 'name', DB::raw("'13' as supplier_type"))->get()->toArray();
    //         $sup_15 = LicenseRenewalSupplier::select('id','name', DB::raw("'15' as supplier_type"))->get()->toArray();

    //         $csups = array_merge($sup_1, $sup_2, $sup_3, $sup_4, $sup_5, $sup_6, $sup_7, $sup_8, $sup_9, $sup_10, $sup_11, $sup_12, $sup_13, $sup_15);

    //         $general_suppliers = [];
    //         foreach($csups as $csup){
    //             $general_suppliers[] = [
    //                 'id' => $csup['id'],
    //                 'name' => ltrim($csup['name'], ' '),
    //                 'supplier_type' => $csup['supplier_type'],
    //             ];
    //         }

    //         usort($general_suppliers, function ($a, $b) {
    //             return strcmp($a['name'], $b['name']);
    //         });

    //         // $OfficeFactoryRentSupplier = OfficeFactoryRentSupplier::select('id', 'name', DB::raw("null as code"))->selectRaw("'13' AS supplier_type")->get();
    //         $subContractSuppliers = SubContractSupplier::select('id', 'sup_name as name', DB::raw("null as code"))->selectRaw("'10' AS supplier_type")->orderBy('sup_name', 'asc')->get();
    //         $combine_suppliers = FCLCustomer::select('id', 'name')->selectRaw("'11' AS supplier_type")->orderBy('name', 'asc')->get();
    //         //$rcv_lcl_sups = ReceivableLocalSupplier::select('id', 'name', 'code')->selectRaw("'14' AS supplier_type")->orderBy('name', 'asc')->get()->toArray();
    //         //$combine_suppliers = array_merge($fcl_customers, $rcv_lcl_sups);
    //         // $utilities = Utilities::all();

    //         $unit = Unit::where('hr_unit_id', $hr_unit_id)->first();
    //         $cash_point = ChartOfAccount::whereIn('account_group_id', [221,222])->where('unit_id', $unit->hr_unit_id);
    //         $cash_point_id = "";
    //         if($cash_point->exists()){
    //             $cash_point_id = $cash_point->first()->id;
    //         }
    //         if(!$unit){
    //             return redirect('accounting/entries');
    //         }
    //         $company = Company::where('id', $company_id)->first();
    //         if(!isset($company->id)){
    //             return redirect('accounting/entries');
    //         }

    //         $entryType = EntryType::where('label', $journal_type)->first();
    //         if(!isset($entryType->id)){
    //             return redirect('accounting/entries');
    //         }

    //         // $purchaseOrders = [];
    //         // if($journal_type == "payment"){
    //         //     $purchaseOrders = PurchaseOrder::where('is_closed', 0)->get();
    //         // }

    //         $accountDefaultSettings = accountDefaultSettings();
    //         $vehicles = TrVehicle::select('id','vehicle_no as name', DB::raw("'7' as supplier_type"))->get()->toArray();
    //         // $LicenseRenewalSupplier = LicenseRenewalSupplier::select('id','name', DB::raw("'15' as supplier_type"))->orderBy('name', 'asc')->get()->toArray();
    //         // $combine_suppliers2 = array_merge($LicenseRenewalSupplier, $vehicles);

    //         $cc = CostCentre::where('hr_unit_id', $unit->hr_unit_id)->whereNotNull('account_group_id')->get(['id', 'name', 'code']);
    //         $data = [
    //             'title' => 'New '.$entryType->name.' Entry',
    //             'suppliers' => Suppliers::has('relQuotations.relPurchaseOrder')
    //             ->where([
    //                 'approved_by' => 'management-approved',
    //                 'status' => 'Active'
    //             ])->get(),
    //             'accountDefaultSettings' => $accountDefaultSettings,
    //             'systemCurrency' => systemCurrency($accountDefaultSettings['currency_id'], $accountDefaultSettings),
    //             'unit' => $unit,
    //             'units' => Unit::where('hr_unit_id', '<>', 5)->get(),
    //             'company' => $company,
    //             'entryType' => $entryType,
    //             'vehicles' => $vehicles,
    //             //'fcl_customers' => $fcl_customers,
    //             'general_suppliers' => $general_suppliers,
    //             // 'utilities' => $utilities,
    //             'employees' => User::orderBy('name', 'asc')->get(['id', 'name', 'associate_id']),
    //             'tags' => Tag::all(),
    //             'fiscalYear' => getActiveFiscalYear($company->id),
    //             'currencyTypes' => CurrencyType::with(['currencies'])->get(),
    //             'costCentres' => getUnitCostCentres(false, $unit->hr_unit_id, 'yes'),
    //             'mdSirCostCentres' => getMDSirCostCentres(),
    //             'mdSirCoa' => Entry::MD_SIR_COA,
    //             'subCostCentres' => $cc,
    //             //'chartOfAccountsOptions' => chartOfAccountsOptions([], 0, 0, getAllGroupAndLedgers(), $hr_unit_id, 'nospace'),
    //             'chartOfAccountsOptions' => chartOfAccountsOptions([], 0, 0, getAllGroupAndLedgers(), '', 'nospace'),
    //             // 'purchaseOrders' => $purchaseOrders,
    //             // 'suppliers' => Suppliers::whereHas('relQuotations.relPurchaseOrder', function($query) use($purchaseOrders){
    //             //     return $query->whereIn('id', isset($purchaseOrders[0]) ? $purchaseOrders->pluck('id')->toArray() : []);
    //             // })->get(),
    //             'advanceCategories' => AdvanceCategory::all(),
    //             // 'OfficeFactoryRentSuppliers' => $OfficeFactoryRentSupplier,
    //             'subContractSuppliers' => $subContractSuppliers,
    //             'combine_suppliers' => $combine_suppliers,
    //             // 'combine_suppliers2' => $combine_suppliers2,
    //             'cash_point_id' => $cash_point_id
    //         ];

    //         // if($id){
    //         //     return $data;
    //         // }

    //         return view('accounting.backend.pages.entries.create', $data);
    //     }catch (\Throwable $th){
    //         return $this->backWithError($th->getMessage());
    //     }
    // }

    public function entrySave(Request $req){
        // dd($req->entries);
        // $req->validate([
        //     'unit_id' => 'required',
        //     'journal_type' => 'required',
        // ]);

        $data['status'] = 'error';
        $data['ids'] = '';
        DB::beginTransaction();
        try{
            $dr_amount = number_format(collect($req->entries)->sum('debit'), 2, '.', '');
            $cr_amount = number_format(collect($req->entries)->sum('credit'), 2, '.', '');
            if($dr_amount <> $cr_amount){
                $data['message'] = 'Debit and Credit Balance Mismatch!';
                return $data;
            }

            $prefix = 'JNL';
            if($req->journal_type == 4){
                $prefix = 'PAY';
            } else if($req->journal_type == 3){
                $prefix = 'RPT';
            }

            $random_code = auth()->user()->id . '-'. date('ymdHis') . '-'. rand(100000, 999999) . '-'. uniqid().'-'.time();
            $entry_check = Entry::whereRandomCode($random_code)->exists();
            if($entry_check){
                DB::rollback();
                $data['message'] = 'Please re-submit. RC-'.$random_code;
                return $data;
            }

            $code = entryUniqueCode(strlen($prefix)+12, $prefix.'-'.date('ymd', strtotime($req->date)).'-', 'pms.entries', 'code');
            if(DB::table('pms.entries')->where('code',$code )->exists()){
                $code = entryUniqueCode(strlen($prefix)+12, $prefix.'-'.date('ymd', strtotime($req->date)).'-', 'pms.entries', 'code');
            }

            $entry = new Entry;
            $entry->unit_id = $req->unit_id;
            $entry->debit = $dr_amount;
            $entry->credit = $cr_amount;
            $entry->code = $code;
            $entry->number = $code;
            $entry->entry_type_id = $req->journal_type;
            $entry->notes = $req->notes;
            $entry->tag_id = 1;
            $entry->date = $req->date;
            $entry->time = date('H:i:s');
            $entry->created_by = auth()->user()->id;
            $entry->prepared_by = auth()->user()->id;
            $entry->reviewed_by = auth()->user()->id;
            $entry->assessed_by = auth()->user()->id;
            $entry->approved_by = auth()->user()->id;
            $entry->is_manual = 1;
            $entry->fiscal_year_id = 7;
            $entry->random_code = $req->random_code;
            if($entry->save()){
                $data['ids'] = $entry->id;
                $items = $req->entries;
                // dd($items);
                foreach($items as $ftc){
                    if(isset($ftc['cost_center_id']) && isset($ftc['coa_id'])){
                        $item = new EntryItem;
                        $item->unit_id = $req->unit_id;
                        $item->cost_centre_id = $ftc['cost_center_id'];
                        $item->entry_id = $entry->id;
                        $item->chart_of_account_id = $ftc['coa_id'];
                        $item->amount = isset($ftc['debit']) && $ftc['debit'] > 0 ? $ftc['debit'] : $ftc['credit'];
                        $item->debit_credit = isset($ftc['debit']) && $ftc['debit'] > 0 ? 'D' : 'C';
                        $item->save();
                        
                        //hit on supplier
                        if(isset($ftc['supplier_id'])){
                            $qry = new SupplierLedgers;
                            $qry->supplier_id = (int) $ftc['supplier_id'];
                            $qry->supplier_payment_id = 0;
                            $qry->date = $req->date;
                            $qry->exchange_rate_id = 3;
                            $qry->payment_type = 'cash';
                            $qry->payment_details = '';
                            $qry->bank_account_id = 0;
                            $qry->supplier_type = 1;
                            $qry->entry_id = $entry->id;
                            if(isset($ftc['debit']) && $ftc['debit'] > 0){
                                $qry->debit = $ftc['debit'];
                            } else if(isset($ftc['credit']) && $ftc['credit'] > 0){
                                $qry->credit = $ftc['credit'];
                            } 
                            $qry->notes = $req->notes;
                            $qry->coa_id = $ftc['coa_id'];
                            $qry->save();
                        }

                        //hit on employee ledger
                        $uInfo = $iouData = "";
                        $billAmount = $entry->credit;
                        if(isset($ftc['employee_id'])){
                            $uInfo = User::find($ftc['employee_id']);
                            if($uInfo){
                                $json_data[] = [
                                    'Employee Name' => $uInfo['name']
                                ];
                            }

                            $iou_txt = 'IOU';
                            $iou_txt2 = 'Adjustment';
                            $iou_adjusted = 0;
                            if(isset($ftc['credit']) && $ftc['credit'] > 0){
                                //cash amount adjust against IOU/LOAN
                                if($req->journal_type == 3){
                                    $iou_category = 1;
                                    $iou_txt = 'LOAN';
                                } else {
                                    $iou_category = 0;
                                    $iou_txt = 'IOU';
                                }

                                $billAmount = $ftc['credit'];

                                $iou_list = IOUAdjustment::with('debit_coa','employee')
                                ->where('iou_category', $iou_category)
                                ->where([
                                    ['employee_id', $ftc['employee_id']],
                                    ['aj_status', '<>', 2]
                                ])
                                ->whereNotNull('paid_by')
                                ->orderBy('id','asc')
                                ->get();

                                if(!$iou_list->isEmpty()){
                                    $iouAmount = collect($iou_list)->map(function($i){
                                        return $i->total_amount - ($i->total_rcvd_amount ?? 0);
                                    })->sum();

                                    if(($iouAmount) >= $billAmount)
                                    {
                                        $total_aj_amount = 0;
                                        foreach ($iou_list as $key => $iou) {
                                            if($billAmount > 0){
                                                $iou_data = IOUAdjustment::find($iou->id);
                                                $iou_total_aj_amount = 0;
                                                $iou_due_amount = $iou_data->total_amount - ($iou_data->total_rcvd_amount ?? 0);
                                                $adjusted_amount = $iou_due_amount == $billAmount ? $billAmount : ($iou_due_amount > $billAmount ? $billAmount : $iou_due_amount);
                                                $billAmount -= $adjusted_amount;
                                                $iou_data->total_rcvd_amount += $adjusted_amount;
                                                $iou_total_aj_amount += $adjusted_amount;
                                                $total_aj_amount += $adjusted_amount;
                                                $iou_data->aj_status = $iou_data->total_rcvd_amount == $iou_data->total_amount ? 2 : 1;//1=Partial,2=Full
                                                $iou_data->update();
                                                $iouData .= $iou_data->iou_code.', ';
                                                $iou_adjusted = 1;
                                            }
                                        }
                                    }else{
                                        $data['message'] = $iou_txt." amount $iouAmount not enough to adjust bill!";
                                        return $data;
                                    }
                                } else {
                                    $data['message'] = 'No '.$iou_txt.' Data Found to Adjust!';
                                    return $data;
                                }

                                if($iouData){
                                    $d = Entry::find($entry->id);
                                    $d->notes = $d->notes ? $d->notes.", ".$iou_txt." :: $iouData Adjustment. ". ($uInfo ? $uInfo->name.' ('.$uInfo->associate_id.')' : '') : $d->notes;
                                    $d->save();
                                }
                            } else if(isset($ftc['debit']) && $ftc['debit'] > 0){
                                if($req->journal_type == 4){
                                    $iou_txt = 'ADV';
                                    $iou_qry = new IOU;
                                    $iou_qry->hr_unit_id = $req->unit_id;
                                    $iou_qry->iou_date = $req->date;
                                    $iou_qry->cost_center_id = $ftc['cost_center_id'];
                                    $iou_qry->created_by = $ftc['employee_id'];
                                    $iou_qry->employee_id = $ftc['employee_id'];
                                    $iou_qry->iou_category = 0;
                                    $iou_qry->status = 1;
                                    $iou_qry->finance_sent_dt = now();
                                    $iou_qry->iou_approval_status = 1;
                                    $iou_qry->iou_approved_by = auth()->user()->id;
                                    $iou_qry->approved_by = auth()->user()->id;
                                    $iou_qry->approval_status = 1;
                                    $iou_qry->approved_date = date('Y-m-d');
                                    $iou_qry->total_amount = $ftc['debit'] ?? 0;
                                    $iou_qry->paid_amount = $ftc['debit'] ?? 0;
                                    $iou_qry->paid_status = 2;
                                    $iou_qry->is_service = 0;
                                    $iou_qry->paid_by = auth()->user()->id;
                                    $iou_qry->paid_date = $req->date;
                                    $iou_qry->remarks = 'Manual Journal Entry';
                                    $iou_qry->entry_id = $entry->id;
                                    $iou_qry->save();

                                    IOU::where('id', $iou_qry->id)->update([
                                        'iou_code' => 'adv-'.date('y').'-'.$iou_qry->id
                                    ]);

                                    $d = Entry::find($entry->id);
                                    $d->notes = $d->notes ? $d->notes.", ".$iou_txt." :: $iouData Advance. ". ($uInfo ? $uInfo->name.' ('.$uInfo->associate_id.')' : '') : $d->notes;
                                    $d->save();

                                    $iou_txt2 = 'Advance';    
                                }
                            }
                            
                            EmployeeLedger::create([
                                'employee_id' => $ftc['employee_id'],
                                'date' => $req->date,
                                'debit' => isset($ftc['debit']) ? $ftc['debit'] : 0,
                                'credit' => isset($ftc['credit']) ? $ftc['credit'] : 0,
                                'payment_type' => 'cash',
                                'payment_details' => $iou_txt.' '.$iou_txt2,
                                'notes' => $iou_txt." :: $iouData ".$iou_txt2,
                                'bank_account_id' => 0,
                                'exchange_rate_id' => 194,
                                'subject_type' => 'App\Models\PmsModels\Accounts\Entry',
                                'subject_id' => '',
                                'entry_id' => $entry->id,
                                'created_by' => auth()->user()->id,
                                'iou_adjusted' => $iou_adjusted
                            ]);
                        }
                    } else {
                        DB::rollback();
                        $data['message'] = 'Please check Cost Center and Chart of Account is available in every row';
                        return $data;
                    }                    
                }

                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'Data Successfully Saved';
            } else {
                DB::rollback();
                $data['message'] = 'Unable to save data';
            }
        } catch (\Throwable $th){
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        
        return $data;
    }

    public function store(Request $request)
    {
        //dd($request->all());
        //dd(count($request->vehicle_id));
        $request->validate([
            'cost_centre_id' => 'required',
            'cost_centre_id.*' => 'required',
            'chart_of_account_id' => 'required',
            'chart_of_account_id.*' => 'required',
        ]);

        $is_manual = 1;

        if(isset($request->form_type) && $request->form_type == 'with_po'){
            $is_manual = 0;
            $request->validate([
                'supplier_id' => 'required',
                'purchase_order_id' => 'required',
                /*'is_advance' => 'required',*/
                'advance_category_id' => 'required',
            ]);

            /* if($request->is_advance == 1){
                $request->validate([
                    'advance_category_id' => 'required',
                ]);
            } */

            $due_amount = $this->getDueAmount($request->purchase_order_id);
            if($due_amount < $this->amount($request)['debit']){
                return response()->json([
                    'success' => false,
                    'message' => "Total Transaction Amount cannot be greater than Due Amount of ".$due_amount
                ]);
            }
        }

        /*
        if(isset($request->form_type) && $request->form_type == 'without_po'){
            if($request->wp_supplier_id > 0){
                $is_manual = 0;
                $request->validate([
                    'is_advance' => 'required',
                    'advance_category_id' => 'required',
                ]);

                if($request->is_advance == 1){
                    $request->validate([
                        'advance_category_id' => 'required',
                    ]);
                }
            }
        }*/

        if($this->amount($request)['debit'] <= 0 || $this->amount($request)['credit'] <= 0){
            return response()->json([
                'success' => false,
                'message' => "Please add some Debit or Credit amount"
            ]);
        }

        if($this->amount($request)['debit'] != $this->amount($request)['credit']){
            return response()->json([
                'success' => false,
                'message' => "Debit & Credit amount must be same"
            ]);
        }

        DB::beginTransaction();
        try{
            $items = [];
            $json_data = [];
            $cost_center = "";
            if(isset($request->chart_of_account_id[0])){
                foreach($request->chart_of_account_id as $key => $chart_of_account_id){
                    $uInfo = "";
                    if(count($request->combine_supplier_id) > 0){
                        for($fcc = 0; $fcc < count($request->combine_supplier_id); $fcc++) {
                            if($request->combine_supplier_id[$fcc]){
                                $uInfo = FCLCustomer::find($request->combine_supplier_id[$fcc]);
                                if($uInfo){
                                    $json_data[] = [
                                        'Customer Name' => $uInfo['name']
                                    ];
                                }
                            }
                        }
                    }

                    if(count($request->employee_id) > 0){
                        for($emp = 0; $emp < count($request->employee_id); $emp++) {
                            if($request->employee_id[$emp]){
                                $uInfo = User::find($request->employee_id[$emp]);
                                if($uInfo){
                                    $json_data[] = [
                                        'Employee Name' => $uInfo['name']
                                    ];
                                }
                            }
                        }
                    }

                    //dd($json_data);

                    array_push($items, [
                        'cost_centre_id' => $request->cost_centre_id[$key],
                        'sub_cost_center_id' => isset($request->sub_cost_center_id[$key]) ? $request->sub_cost_center_id[$key] : NULL,
                        'chart_of_account_id' => $request->chart_of_account_id[$key],
                        'debit' => $request->debit[$key],
                        'credit' => $request->credit[$key],
                        'amount' => ($request->debit[$key] > 0 ? $request->debit[$key] : $request->credit[$key]),
                        'debit_credit' => ($request->debit[$key] > 0 ? 'D' : 'C'),
                        'notes' => $uInfo ? $uInfo->name : '',
                        'narration' => $uInfo ? $uInfo->name : '',
                        'unit_id' => $request->unit_id
                    ]);

                    $cost_center = $request->cost_centre_id[$key];
                }
            }

            $entryType = EntryType::where('label', request()->get('type'))->first();
            $unit = Unit::where('hr_unit_id', request()->get('unit'))->first();
            $company = Company::where('id', request()->get('company'))->first();
            $optional_data = (object)[
                'source_point' => null,
                'show_json_data' => 1,
                'details' => $json_data,
                'subject_id' => null,
                'subject_type' => null,
                'unit_id' => $request->unit_id,
                'random_code' => $request->random_code
            ];

            if(number_format(collect($items)->sum('debit'),2,'.','') != number_format(collect($items)->sum('credit'),2,'.','')){
                return response()->json([
                    'success' => false,
                    'message' => "Debit & Credit amount must be same"
                ]);
            }
            $v_date = $request->date.' '.date('H:i:s');
            $exc_rate = getExchangeRates($request->currency_id, $request->date, date('H:i:s'))['rate']->id;
            $entry = saveLedgerEntries($entryType->id, $v_date, 1, $request->number, $request->notes, $items, $exc_rate, 1, $request->advance_category_id, $is_manual, $company->id,$optional_data);
            // dd($entry);

            if(isset($entry['success']) && $entry['success']){
                // if(isset($request->form_type) && $request->form_type == 'with_po'){
                //     $purchaseOrder = PurchaseOrder::findOrFail($request->purchase_order_id);
                //     $payment = SupplierPayment::create([
                //         'supplier_id' => $request->supplier_id,
                //         'purchase_order_id' => $request->purchase_order_id,
                //         'transection_date' => $request->date,
                //         'transection_type' => 'purchase',
                //         'exchange_rate_id' => $purchaseOrder->relQuotation->exchange_rate_id,
                //         'bill_number' => $purchaseOrder->reference_no,
                //         'bill_amount' => 0,
                //         'pay_amount' => $this->amount($request)['debit'],
                //         'pay_date' => $request->date,
                //         /*'bill_type' => ($request->is_advance == 1 ? 'po-advance' : 'po'),*/
                //         'bill_type' => 'po-advance',
                //         'status' => 'pending'
                //     ]);

                //     $paymentInfo = $this->checkPaymentType($request);
                //     $supplierLedger = saveSupplierLedger($request->supplier_id, $request->date, $this->amount($request)['debit'], 0, $paymentInfo['payment_type'], $request->notes, $request->notes, $paymentInfo['bank_account_id'], $payment->id, $purchaseOrder->relQuotation->exchange_rate_id);
                //     /*savePOEntry($entry, $request->supplier_id, $request->purchase_order_id, ($request->is_advance == 1 ? 'advance' : 'supplier-payment'));*/
                //     savePOEntry($entry, $request->supplier_id, $request->purchase_order_id, 'advance');

                //     if($paymentInfo['payment_type'] == 'cheque'){
                //         saveCheque($paymentInfo['bank_account_id'], $entry['entry']->id, $supplierLedger->id, $request->date, 'supplier-payment', $paymentInfo['payment_type'], $entry['entry']->number, 'C', $this->amount($request)['debit']);
                //     }
                // }elseif(isset($request->form_type) && $request->form_type == 'without_po'){
                    
                // }

                $iouData = '';
                $billAmount = $entry['entry']->credit;
                if(count($request->employee_id) > 0){
                    for($empp = 0; $empp < count($request->employee_id); $empp++) {
                        if($request->employee_id[$empp]){
                            $iou_txt = 'IOU';
                            $iou_txt2 = 'Adjustment';
                            if($request->credit[$empp] && $request->credit[$empp] > 0){
                                //cash amount receive against LOAN
                                $iou_category = 0;
                                if($request->journal_type == 'receipt'){
                                    $iou_category = 1;
                                    $iou_txt = 'LOAN';

                                    $iou_list = IOUAdjustment::with('debit_coa','employee')
                                    ->where('iou_category', $iou_category)
                                    ->where([['employee_id', $request->employee_id[$empp]],['aj_status','<>',2]])
                                    ->whereNotNull('paid_by')
                                    ->orderBy('id','asc')
                                    ->get();

                                    if(!$iou_list->isEmpty()){
                                        $iouAmount = collect($iou_list)->map(function($i){
                                            return $i->total_amount - ($i->total_rcvd_amount ?? 0);
                                        })->sum();

                                        if(($iouAmount) >= $billAmount)
                                        {
                                            $total_aj_amount = 0;
                                            foreach ($iou_list as $key => $iou) {
                                                if($billAmount > 0){
                                                    $iou_data = IOUAdjustment::find($iou->id);
                                                    $iou_total_aj_amount = 0;
                                                    $iou_due_amount = $iou_data->total_amount - ($iou_data->total_rcvd_amount ?? 0);
                                                    $adjusted_amount = $iou_due_amount == $billAmount ? $billAmount : ($iou_due_amount > $billAmount ? $billAmount : $iou_due_amount);
                                                    $billAmount -= $adjusted_amount;
                                                    $iou_data->total_rcvd_amount += $adjusted_amount;
                                                    $iou_total_aj_amount += $adjusted_amount;
                                                    $total_aj_amount += $adjusted_amount;
                                                    $iou_data->aj_status = $iou_data->total_rcvd_amount == $iou_data->total_amount ? 2 : 1;//1=Partial,2=Full
                                                    $iou_data->update();
                                                    $iouData .= $iou_data->iou_code.', ';
                                                }
                                            }
                                        }else{
                                            $data['message'] = $iou_txt." amount $iouAmount not enough to adjust bill!";
                                            return $data;
                                        }
                                    } else {
                                        $data['message'] = 'No '.$iou_txt.' Data Found to Adjust!';
                                        return $data;
                                    }

                                    if($iouData){
                                        $d = Entry::find($entry['entry']->id);
                                        $d->notes = $d->notes ? $d->notes.", ".$iou_txt." :: $iouData Adjustment" : $d->notes;
                                        $d->save();
                                    }
                                }
                            } else if($request->debit[$empp] && $request->debit[$empp] > 0){
                                if($request->journal_type == 'payment'){
                                    $iou_txt = 'ADV';
                                }

                                $iou_qry = new IOU;
                                $iou_qry->hr_unit_id = $request->unit_id;
                                $iou_qry->iou_date = $request->date;
                                $iou_qry->cost_center_id = $cost_center;
                                $iou_qry->created_by = auth()->user()->id;
                                $iou_qry->employee_id = $request->employee_id[$empp];
                                $iou_qry->iou_category = 0;
                                $iou_qry->status = 1;
                                $iou_qry->finance_sent_dt = now();
                                $iou_qry->iou_approval_status = 1;
                                $iou_qry->iou_approved_by = auth()->user()->id;
                                $iou_qry->approval_status = 1;
                                $iou_qry->approved_date = date('Y-m-d');
                                $iou_qry->total_amount = $request->debit[$empp] ?? 0;
                                $iou_qry->paid_amount = $request->debit[$empp] ?? 0;
                                $iou_qry->paid_status = 2;
                                $iou_qry->is_service = 0;
                                $iou_qry->paid_by = auth()->user()->id;
                                $iou_qry->paid_date = $request->date;
                                $iou_qry->remarks = 'Manual Journal Entry';
                                $iou_qry->entry_id = $entry['entry']->id;
                                $iou_qry->save();

                                IOU::where('id', $iou_qry->id)->update([
                                    'iou_code' => 'adv-'.date('y').'-'.$iou_qry->id
                                ]);

                                $d = Entry::find($entry['entry']->id);
                                $d->notes = $d->notes ? $d->notes.", ".$iou_txt." :: $iouData Advance" : $d->notes;
                                $d->save();

                                $iou_txt2 = 'Advance';
                            }

                            EmployeeLedger::create([
                                'employee_id' => $request->employee_id[$empp],
                                'date' => $request->date,
                                'debit' => $request->debit[$empp] ?? 0,
                                'credit' => $request->credit[$empp] ?? 0,
                                'payment_type' => 'cash',
                                'payment_details' => $iou_txt.' '.$iou_txt2,
                                'notes' => $iou_txt." :: $iouData ".$iou_txt2,
                                'bank_account_id' => 0,
                                'exchange_rate_id' => 194,
                                'subject_type' => 'App\Models\PmsModels\Accounts\Entry',
                                'subject_id' => '',
                                'entry_id' => $entry['entry']->id
                            ]);
                        }
                    }
                }

                // foreach($request->chart_of_account_id as $coa_key => $lp_coa_id){
                    if(count($request->combine_supplier_id) > 0){
                        for($fccc = 0; $fccc < count($request->combine_supplier_id); $fccc++) {
                            if($request->combine_supplier_id[$fccc]){
                                $combine_supplier_type = $request->combine_supplier_type[$fccc];
                                $v_debit = $request->debit[$fccc] ?? 0;
                                $v_credit = $request->credit[$fccc] ?? 0;

                                $qry = new SupplierLedgers;
                                $qry->supplier_id = (int) $request->combine_supplier_id[$fccc];
                                $qry->supplier_payment_id = 0;
                                $qry->date = $request->date;
                                $qry->exchange_rate_id = 3;
                                $qry->payment_type = 'cash';
                                $qry->payment_details = '';
                                $qry->bank_account_id = 0;
                                $qry->supplier_type = $combine_supplier_type;
                                $qry->entry_id = $entry['entry']->id;
                                $qry->debit = $v_debit;
                                $qry->credit = $v_credit;
                                $qry->notes = $request->notes;
                                $qry->coa_id = $request->chart_of_account_id[$fccc];
                                $qry->save();
                            }
                        }
                    }
                // }

                

                if(count($request->office_factory_rent_supplier_id) > 0){
                    for($ofrs = 0; $ofrs < count($request->office_factory_rent_supplier_id); $ofrs++) {
                        if($request->office_factory_rent_supplier_id[$ofrs]){
                            $opening_balance = supplierOpeningBalance((int) $request->office_factory_rent_supplier_id[$ofrs], 13);
                            $v_debit = $request->debit[$ofrs] ?? 0;
                            $v_credit = $request->credit[$ofrs] ?? 0;
                            $closing_balance = ((($v_debit*-1)+$v_credit))+$opening_balance['balance'];

                            $qry = new SupplierLedgers;
                            $qry->supplier_id = (int) $request->office_factory_rent_supplier_id[$ofrs];
                            $qry->supplier_payment_id = 0;
                            $qry->date = $request->date;
                            $qry->exchange_rate_id = 3;
                            $qry->payment_type = 'cash';
                            $qry->payment_details = '';
                            $qry->bank_account_id = 0;
                            $qry->supplier_type = 13;
                            $qry->entry_id = $entry['entry']->id;
                            $qry->opening_balance = $opening_balance['balance'];
                            $qry->debit = $v_debit;
                            $qry->credit = $v_credit;
                            $qry->closing_balance = $closing_balance;
                            $qry->notes = $request->notes;
                            $qry->coa_id = $request->chart_of_account_id[$ofrs];
                            $qry->save();
                        }
                    }
                }

                if(count($request->sub_contract_supplier_id) > 0){
                    for($scs = 0; $scs < count($request->sub_contract_supplier_id); $scs++) {
                        if($request->sub_contract_supplier_id[$scs]){
                            $opening_balance = supplierOpeningBalance((int) $request->sub_contract_supplier_id[$scs], 10);
                            $v_debit = $request->debit[$scs] ?? 0;
                            $v_credit = $request->credit[$scs] ?? 0;
                            $closing_balance = ((($v_debit*-1)+$v_credit))+$opening_balance['balance'];

                            $qry = new SupplierLedgers;
                            $qry->supplier_id = (int) $request->sub_contract_supplier_id[$scs];
                            $qry->supplier_payment_id = 0;
                            $qry->date = $request->date;
                            $qry->exchange_rate_id = 3;
                            $qry->payment_type = 'cash';
                            $qry->payment_details = '';
                            $qry->bank_account_id = 0;
                            $qry->supplier_type = 10;
                            $qry->entry_id = $entry['entry']->id;
                            $qry->opening_balance = $opening_balance['balance'];
                            $qry->debit = $v_debit;
                            $qry->credit = $v_credit;
                            $qry->closing_balance = $closing_balance;
                            $qry->notes = $request->notes;
                            $qry->coa_id = $request->chart_of_account_id[$scs];
                            $qry->save();
                        }
                    }
                }

                if(count($request->general_supplier_id) > 0){
                    //ocl ref inv
                    $ocl_ref_inv_no = $request->ocl_ref_inv_no;
                    $ocl_ref_inv_val = $request->ocl_ref_inv_val;

                    $users = User::with('employee')->permission('Bill Approval Settlement')->pluck('id');
                    $notify_to = "";
                    for($usr = 0; $usr < count($users); $usr++){
                        $notify_to .= $users[$usr].',';
                    }
                    $notify_to = rtrim($notify_to,',');
                    //return $notify_to;

                    for($gsi = 0; $gsi < count($request->general_supplier_id); $gsi++) {
                        if($request->general_supplier_id[$gsi]){
                            $v_debit = $request->debit[$gsi] ?? 0;
                            $v_credit = $request->credit[$gsi] ?? 0;

                            $qry = new SupplierLedgers;
                            $qry->supplier_id = (int) $request->general_supplier_id[$gsi];
                            $qry->supplier_payment_id = 0;
                            $qry->date = $request->date;
                            $qry->exchange_rate_id = 3;
                            $qry->payment_type = 'cash';
                            $qry->payment_details = '';
                            $qry->bank_account_id = 0;
                            $qry->supplier_type = $request->supplier_type[$gsi];
                            $qry->entry_id = $entry['entry']->id;
                            $qry->debit = $v_debit;
                            $qry->credit = $v_credit;
                            $qry->notes = $request->notes;
                            $qry->coa_id = $request->chart_of_account_id[$gsi];
                            $qry->save();

                            $ocl_invs = "";
                            if(isset($request->journal_type) && $request->journal_type == 'journal'){
                                if(count($ocl_ref_inv_no) > 0){
                                    for($ocl_i = 0; $ocl_i < count($ocl_ref_inv_no); $ocl_i++){
                                        if(isset($ocl_ref_inv_no[$ocl_i]) && $qry->credit > 0){
                                            $ocl_invs .= $ocl_ref_inv_no[$ocl_i].', ';
                                            $billData = [
                                                'code'              => 'BL'.date('ymdHis'),
                                                'invoice_no'        => $ocl_ref_inv_no[$ocl_i],
                                                'bill_receive_type' => 129,
                                                'department_id'     => auth()->user()->employee->as_department_id,
                                                'amount'            => $ocl_ref_inv_val[$ocl_i],
                                                'status'            => 9,
                                                'remarks'           => 'Oracle Ref',
                                                'currency'          => 2,
                                                'cost_center'       => $request->cost_centre_id[$gsi],
                                                'unit_id'           => $request->unit_id,
                                                'supplier_id'       => $qry->supplier_id,
                                                'supplier_type'     => self::SUPPLIER_TYPE[$request->supplier_type[$gsi]],
                                                'bill_of_date'      => date('Y-m-d'),
                                                'created_by'        => auth()->user()->id,
                                                'author_id'         => auth()->user()->id,
                                                'subject_type'      => 'App\Models\PmsModels\Suppliers',
                                                'json_data'         => ''
                                            ];

                                            $brid = BillReceive::create($billData);

                                            $approval = [
                                                'process_id'    => 24,
                                                'approval_name' => 'bill_approval',
                                                'description'   => 'Oracel Ref',
                                                'subject_type'  => 'App\Models\BillTracking\BillReceive',
                                                'subject_id'    => $brid->id,
                                                'causer_type'   => 'App\User',
                                                'position'      => 1,
                                                'stage_status'  => 1,
                                                'status'        => 0,
                                                'notified_id'   => $notify_to,
                                                'permission'    => 'Bill Approval Settlement',
                                                'comment'       => 'Oracel Ref',
                                                'created_by'    => auth()->user()->id,
                                                'created_at'    => date('Y-m-d H:i:s')
                                            ];

                                            MrCommonApproval::create($approval);
                                        }
                                    }

                                    $ocl_invs = rtrim($ocl_invs, ', ');
                                    SupplierLedgers::where('id', $qry->id)->update([
                                        'notes' => $qry->notes ? 'Inv No: '.$ocl_invs.', '.$qry->notes : $ocl_invs
                                    ]);
                                }    
                            }
                        }
                    }
                }

                if(isset($request->utilities_supplier_id) && count($request->utilities_supplier_id) > 0){
                    for($utid = 0; $utid < count($request->utilities_supplier_id); $utid++) {
                        if($request->utilities_supplier_id[$utid]){
                            $v_debit = $request->debit[$utid] ?? 0;
                            $v_credit = $request->credit[$utid] ?? 0;

                            $qry = new SupplierLedgers;
                            $qry->supplier_id = (int) $request->utilities_supplier_id[$utid];
                            $qry->supplier_payment_id = 0;
                            $qry->date = $request->date;
                            $qry->exchange_rate_id = 3;
                            $qry->payment_type = 'cash';
                            $qry->payment_details = '';
                            $qry->bank_account_id = 0;
                            $qry->supplier_type = 12;
                            $qry->entry_id = $entry['entry']->id;
                            $qry->debit = $v_debit;
                            $qry->credit = $v_credit;
                            $qry->notes = $request->notes;
                            $qry->coa_id = $request->chart_of_account_id[$utid];
                            $qry->save();
                        }
                    }
                }

                if(count($request->vehicle_id) > 0){
                    for($vi = 0; $vi < count($request->vehicle_id); $vi++) {
                        if($request->vehicle_id[$vi]){
                            $combine_supplier_type2 = $request->combine_supplier_type2[$vi];
                            $opening_balance = supplierOpeningBalance((int) $request->vehicle_id[$vi], $combine_supplier_type2);
                            $v_debit = $request->debit[$vi] ?? 0;
                            $v_credit = $request->credit[$vi] ?? 0;
                            $closing_balance = ((($v_debit*-1)+$v_credit))+$opening_balance['balance'];

                            $qry = new SupplierLedgers;
                            $qry->supplier_id = (int) $request->vehicle_id[$vi];
                            $qry->supplier_payment_id = 0;
                            $qry->date = $request->date;
                            $qry->exchange_rate_id = 3;
                            $qry->payment_type = 'cash';
                            $qry->payment_details = '';
                            $qry->bank_account_id = 0;
                            $qry->supplier_type = $combine_supplier_type2;
                            $qry->entry_id = $entry['entry']->id;
                            $qry->opening_balance = $opening_balance['balance'];
                            $qry->debit = $v_debit;
                            $qry->credit = $v_credit;
                            $qry->closing_balance = $closing_balance;
                            $qry->notes = $request->notes;
                            $qry->coa_id = $request->chart_of_account_id[$vi];
                            $qry->save();
                        }
                    }
                }

                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => $entry['message'],
                    'id' => $entry['entry']->id,
                    'code' => $entry['entry']->code,
                    'entry_type' => $entry['entry']->entryType->name,
                    'random_code' => $entry['random_code']
                ]);
            }else{
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => $entry['message']
                ]);
            }
        }catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function checkPaymentType($request)
    {
        $chart_of_account_id = 0;
        foreach($request->credit as $key => $credit){
            if($credit > 0){
                $chart_of_account_id = $request->chart_of_account_id[$key];
            }
        }

        $payment_type = 'cash';
        $bankAccount = BankAccount::where('chart_of_account_id', $chart_of_account_id)->first();
        if($chart_of_account_id > 0 && isset($bankAccount->id)){
            $payment_type = 'cheque';
        }

        return [
            'payment_type' => $payment_type,
            'bank_account_id' => isset($bankAccount->id) ? $bankAccount->id : 0,
        ];
    }

    public function show($id)
    {

        if(request()->has('source')){
            $item = EntryItem::with(['entry','costCentre.unit'])->findOrFail($id);
            // dd($item->toArray());
            return view('accounting.backend.pages.entries.source', [
                'item' => $item
            ]);
        }

        if(request()->has('get-purchase-orders')){
            $orders = PurchaseOrder::when($id > 0, function($query) use($id){
                return $query->whereHas('relQuotation', function($query) use($id){
                    return $query->where('supplier_id', $id);
                });
            })->get();
            $accountDefaultSettings = accountDefaultSettings();
            $purchaseOrders = '<option value="0" data-debit-account="'.$accountDefaultSettings['supplier_advance_account'].'" data-credit-account="'.$accountDefaultSettings['supplier_advance_account'].'" data-gross-amount="'.systemDoubleValue(0, 2).'" data-paid-amount="'.systemDoubleValue(0, 2).'" data-due-amount="'.systemDoubleValue(0, 2).'" data-supplier-id="">Choose Purchase order</option>';
            if(isset($orders[0])){
                foreach($orders as $key => $order){
                    $supplier = $order->relQuotation->relSuppliers;
                    $advance_account = (isset($supplier->advance_account_id) && $supplier->advance_account_id > 0 ? $supplier->advance_account_id : $accountDefaultSettings['supplier_advance_account']);
                    $payable_account = (isset($supplier->payable_account_id) && $supplier->payable_account_id > 0 ? $supplier->payable_account_id : $accountDefaultSettings['supplier_payable_account']);
                    $credit_account = $accountDefaultSettings['cash_in_hand_account'];

                    $purchaseOrders .= '<option value="'.$order->id.'" data-advance-account="'.$advance_account.'" data-payable-account="'.$payable_account.'" data-credit-account="'.$credit_account.'" data-gross-amount="'.systemDoubleValue($order->gross_price, 2).'" data-paid-amount="'.systemDoubleValue(0, 2).'" data-due-amount="'.systemDoubleValue(0, 2).'" data-supplier-id="'.$order->relQuotation->supplier_id.'">'.$order->reference_no.'&nbsp;|&nbsp;'.date('Y-m-d', strtotime($order->po_date)).'</option>';
                }
            }

            return response()->json([
                'orders' => $purchaseOrders
            ]);
        }

        $entry = Entry::with([
            'entryType',
            'exchangeRate.currency',
            'fiscalYear',
            'items.chartOfAccount.accountGroup',
            'items.costCentre.company',
            'items.subCostCenter.company',
        ])->whereHas('items', function($query){
            $query->where('amount', '>', 0);
        })->findOrFail($id);

        //return $entry->items[0]->costCentre->unit;

        $systemCurrency = systemCurrency();
        $data = [
            'title' => $entry->entryType->name.' Voucher #'.$entry->code,
            'entry' => $entry,
            'unit_code' => $entry->items[0]->costCentre->unit->hr_unit_short_name,
            'currency' => $entry->exchangeRate->currency->code,
            'systemCurrency' => $systemCurrency,
            'same' => ($entry->exchangeRate->currency_id == $systemCurrency->id ? true : false),
            'exchangeRate' => exchangeRate($entry->exchangeRate, $systemCurrency->id),
        ];

        if(request()->has('reverse')){
            if($entry->is_manual == 0 || $entry->is_reversed == 1){
                session()->flash('alert-type', 'error');
                session()->flash('message', 'This Transaction cannot be reversed!');
                return redirect('accounting/entries');
            }

            return view('accounting.backend.pages.entries.reverse', $data);
        }

        if(request()->has('short-details')){
            return view('accounting.backend.pages.entries.short-details', $data);
        }

        if(request()->has('print')){
            return viewMPDF('accounting.backend.pages.entries.entry-pdf-print', $data, $data['title'], $data['title']);
        }

        if(request()->has('pdf')){
            return downloadMPDF('accounting.backend.pages.entries.entry-pdf-print', $data, $data['title'], $data['title']);
        }

        return view('accounting.backend.pages.entries.entry', $data);
    }

    public function update(Request $request, $id)
    {
        //dd($request->all());
        $entry = Entry::find($id);
        if(request()->has('reverse')){
            if($entry->is_manual == 0 || $entry->is_reversed == 1){
                return response()->json([
                    'success' => false,
                    'message' => "This Transaction cannot be reversed!"
                ]);
            }

            DB::beginTransaction();
            try{
                $items = [];
                if($entry->items->count() > 0){
                    foreach($entry->items as $key => $item){
                        array_push($items, [
                            'cost_centre_id' => $item->cost_centre_id,
                            'chart_of_account_id' => $item->chart_of_account_id,
                            'debit' => ($item->debit_credit == 'C' ? $item->amount : 0),
                            'credit' => ($item->debit_credit == 'D' ? $item->amount : 0),
                            'amount' => $item->amount,
                            'debit_credit' => ($item->debit_credit == 'C' ? 'D' : 'C'),
                            'narration' => $item->narration,
                        ]);
                    }
                }

                $newEntry = saveLedgerEntries($entry->entry_type_id, $entry->date.' '.$entry->time, 1, $entry->number, $request->notes, $items, $entry->exchange_rate_id, $entry->is_advance, $entry->advance_category_id, $entry->is_manual, $entry->items[0]->costCentre->company_id);

                if(isset($newEntry['success']) && $newEntry['success']){
                    $entry->is_reversed = 1;
                    $entry->save();

                    DB::commit();
                    return response()->json([
                        'success' => true,
                    ]);
                }else{
                    DB::rollback();
                    return response()->json([
                        'success' => false,
                        'message' => $newEntry['message']
                    ]);
                }
            }catch (\Throwable $th){
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => $th->getMessage()
                ]);
            }
        }

        $request->validate([
            'cost_centre_id' => 'required',
            'cost_centre_id.*' => 'required',
            'chart_of_account_id' => 'required',
            'chart_of_account_id.*' => 'required',
        ]);

        if($this->amount($request)['debit'] <= 0 || $this->amount($request)['credit'] <= 0){
            return response()->json([
                'success' => false,
                'message' => "Please add some Debit or Credit amount"
            ]);
        }

        if($this->amount($request)['debit'] != $this->amount($request)['credit']){
            return response()->json([
                'success' => false,
                'message' => "Debit & Credit amount must be same"
            ]);
        }
        
        DB::beginTransaction();
        try{
            $entry_logs = [];
            if($entry->number != $request->number){
                $entry_logs[] = [
                    'Number' => $entry->number.' to '.$request->number
                ];
            }
            if($entry->date != $request->date){
                $entry_logs[] = [
                    'Date' => $entry->date.' to '.$request->date
                ];
            }
            if($entry->unit_id != $request->unit_id){
                $entry_logs[] = [
                    'Unit' => $entry->unit_id.' to '.$request->unit_id
                ];
            }
            if($entry->debit != $this->amount($request)['debit']){
                $entry_logs[] = [
                    'Debit' => $entry->debit.' to '.$this->amount($request)['debit']
                ];
            }
            if($entry->credit != $this->amount($request)['credit']){
                $entry_logs[] = [
                    'Credit' => $entry->credit.' to '.$this->amount($request)['credit']
                ];
            }
            if($entry->notes != $request->notes){
                $entry_logs[] = [
                    'Notes' => $entry->notes.' to '.$request->notes
                ];
            }

            $entry_logs[] = [
                'Updated Time' => now()
            ];
            
            $entry->tag_id = 1;
            $entry->number = $request->number;
            $entry->date = $request->date;
            $entry->notes = $request->notes;
            $entry->updated_by = auth()->user()->id;
            $entry->unit_id = $request->unit_id;
            $entry->logs = json_encode($entry_logs);

            if($entry->is_manual == 1){
                $entry->debit = $this->amount($request)['debit'];
                $entry->credit = $this->amount($request)['credit'];
            }

            if($entry->save()){
                //reviewStatus($entry, true);
                $req_item_id = $request->item_id;
                $get_chart_of_account_id = $request->chart_of_account_id;
                if(count($get_chart_of_account_id) > 0){
                    $entry_logs = [];
                    for($rii = 0; $rii < count($get_chart_of_account_id); $rii++){
                        $item_logs = [];
                        if(isset($req_item_id[$rii])){
                            $item = EntryItem::find($req_item_id[$rii]);
                        } else {
                            $item = new EntryItem;
                        }
                        
                        if($item->unit_id != $request->unit_id){
                            $item_logs[] = [
                                'Unit' => $item->unit_id .' to '. $request->unit_id
                            ];
                        }
                        if($item->cost_centre_id != $request->cost_centre_id[$rii]){
                            $item_logs[] = [
                                'Cost Center' => $item->cost_centre_id .' to '. $request->cost_centre_id[$rii]
                            ];
                        }
                        if(isset($request->sub_cost_center_id[$rii])){
                            if($item->sub_cost_center_id != $request->sub_cost_center_id[$rii]){
                                $item_logs[] = [
                                    'Sub Cost Center' => $item->cost_centre_id .' to '. $request->sub_cost_center_id[$rii]
                                ];
                            }    
                        }
                        if($item->chart_of_account_id != $request->chart_of_account_id[$rii]){
                            $item_logs[] = [
                                'Chart of Account' => $item->chart_of_account_id .' to '. $request->chart_of_account_id[$rii]
                            ];
                        }

                        if($entry->is_manual == 1){
                            if($request->debit[$rii] > 0){
                                if($item->amount != $request->debit[$rii]){
                                    $item_logs[] = [
                                        'Debit' => $item->amount .' to '. $request->debit[$rii]
                                    ];
                                }

                                $item->amount = $request->debit[$rii];
                                $item->debit_credit = 'D';
                            }

                            if($request->credit[$rii] > 0){
                                if($item->amount != $request->credit[$rii]){
                                    $item_logs[] = [
                                        'Credit' => $item->amount .' to '. $request->credit[$rii]
                                    ];
                                }

                                $item->amount = $request->credit[$rii];
                                $item->debit_credit = 'C';
                            }
                        }

                        $item_logs[] = [
                            'Updated Time' => now()
                        ];

                        $item->unit_id = $request->unit_id;
                        $item->cost_centre_id = $request->cost_centre_id[$rii];
                        $item->sub_cost_center_id = @$request->sub_cost_center_id[$rii];
                        $item->chart_of_account_id = $request->chart_of_account_id[$rii];
                        $item->updated_at = now();
                        $item->logs = json_encode($item_logs);
                        if($item->is_deleted == 1){
                            $item->amount = 0;
                        }
                        $item->save();

                        //update supplier ledger
                        $get_sup_id = $request->supplier_id;
                        $get_sup_type = $request->supplier_type;
                        if(isset($get_sup_id[$rii])){
                            $sup_id = $get_sup_id[$rii];
                            $sup_type = $get_sup_type[$rii];
                            //general suppliers
                            if($sup_type > 0){
                                $ex_lgr_cq = SupplierLedgers::where('entry_id', $item->entry_id)->where('coa_id', $request->old_coa[$rii]);
                                $v_debit = $request->debit[$rii] ?? 0;
                                $v_credit = $request->credit[$rii] ?? 0;
                                if($ex_lgr_cq->exists()){
                                    $ex_lgr_cq->update([
                                        "date" => $request->date,
                                        "debit" => $v_debit,
                                        "credit" => $v_credit,
                                        "coa_id" => $request->chart_of_account_id[$rii],
                                        "supplier_id" => $sup_id,
                                        "supplier_type" => $sup_type
                                    ]);

                                    $entry_logs[] = [
                                        ["Supplier Ledger Date" => $request->date],
                                        ["Supplier Ledger Debit" => $v_debit],
                                        ["Supplier Ledger Credit" => $v_credit],
                                    ];
                                } else {
                                    $qry = new SupplierLedgers;
                                    $qry->supplier_id = $sup_id;
                                    $qry->supplier_payment_id = 0;
                                    $qry->date = $request->date;
                                    $qry->exchange_rate_id = 3;
                                    $qry->payment_type = 'cash';
                                    $qry->payment_details = '';
                                    $qry->bank_account_id = 0;
                                    $qry->supplier_type = $sup_type;
                                    $qry->debit = $v_debit;
                                    $qry->credit = $v_credit;
                                    $qry->notes = $request->notes;
                                    $qry->entry_id = $item->entry_id;
                                    $qry->coa_id = $request->chart_of_account_id[$rii];
                                    $qry->save();

                                    $entry_logs[] = [
                                        "Supplier Ledger Hit" => $qry->supplier_id.'_'.$qry->supplier_type
                                    ];
                                }
                            } else { //employee iou/loan
                                $ex_lgr_cq = EmployeeLedger::where('entry_id', $item->entry_id);
                                $v_debit = $request->debit[$rii] ?? 0;
                                $v_credit = $request->credit[$rii] ?? 0;
                                if($ex_lgr_cq->exists()){
                                    $ex_lgr_cq->update([
                                        "date" => $request->date,
                                        "debit" => $v_debit,
                                        "credit" => $v_credit,
                                        "employee_id" => $sup_id
                                    ]);

                                    $iou_upd = IOU::where('entry_id', $item->entry_id);
                                    if($iou_upd->exists()){
                                        $iou_upd->update([
                                            "iou_date" => $request->date,
                                            "total_amount" => $v_debit,
                                            "paid_amount" => $v_debit
                                        ]);
                                    }

                                    $entry_logs[] = [
                                        ["Employee Ledger Date" => $request->date],
                                        ["Employee Ledger Debit" => $v_debit],
                                        ["Employee Ledger Credit" => $v_credit],
                                        ["IOU Amount" => $v_debit],
                                        ["IOU Date" => $request->date],
                                    ];
                                } else {
                                    $iou_qry = new IOU;
                                    $iou_qry->employee_id = $sup_id;
                                    $iou_qry->iou_category = 0;
                                    $iou_qry->status = 1;
                                    $iou_qry->created_by = auth()->user()->id;
                                    $iou_qry->finance_sent_dt = now();
                                    $iou_qry->iou_approval_status = 1;
                                    $iou_qry->iou_approved_by = auth()->user()->id;
                                    $iou_qry->approval_status = 1;
                                    $iou_qry->approved_date = date('Y-m-d');
                                    $iou_qry->paid_status = 2;
                                    $iou_qry->is_service = 0;
                                    $iou_qry->paid_by = auth()->user()->id;
                                    $iou_qry->remarks = 'Manual Journal Entry';
                                    $iou_qry->entry_id = $item->entry_id;
                                    $iou_qry->hr_unit_id = $item->unit_id;
                                    $iou_qry->iou_date = $request->date;
                                    $iou_qry->cost_center_id = $item->cost_center;
                                    $iou_qry->paid_date = $request->date;

                                    $iou_qry->total_amount = $v_debit ?? 0;
                                    $iou_qry->paid_amount = $v_debit ?? 0;
                                    $iou_qry->save();

                                    IOU::where('id', $iou_qry->id)->update([
                                        'iou_code' => 'adv-'.date('y').'-'.$iou_qry->id
                                    ]);
                                }
                            }
                        }
                    }

                    $entry = Entry::find($id);
                    $entry->logs = json_encode($entry_logs);
                    $entry->save();
                }
            }
            
            DB::commit();
            session()->flash('alert-type', 'success');
            session()->flash('message', 'Entry has been updated successfully');
            return response()->json([
                'success' => true,
                //'message' => 'Entry has been updated successfully',
                'back' => url()->previous()
            ]);

            // if(isset($request->chart_of_account_id[0])){
            //     EntryItem::where('entry_id', $id)->delete();
            //     foreach($request->chart_of_account_id as $key => $chart_of_account_id){
            //         $account = ChartOfAccount::find($chart_of_account_id);
            //         EntryItem::create([
            //             //'entry_id' => $entry->id,
            //             'unit_id' => $request->unit_id,
            //             'cost_centre_id' => $request->cost_centre_id[$key],
            //             'sub_cost_center_id' => @$request->sub_cost_center_id[$key],
            //             'chart_of_account_id' => $request->chart_of_account_id[$key],
            //             'amount' => ($request->debit[$key] > 0 ? $request->debit[$key] : $request->credit[$key]),
            //             'debit_credit' => ($request->debit[$key] > 0 ? 'D' : 'C'),
            //             'narration' => $request->notes
            //             // 'narration' => $request->narration[$key],
            //         ]);
            //     }
            // }

            // EmployeeLedger::where('entry_id', $id)->update([
            //     'date' => $request->date,
            //     'updated_by' => auth()->user()->id
            // ]);

            // SupplierLedgers::where('entry_id', $id)->update([
            //     'date' => $request->date,
            //     'updated_by' => auth()->user()->id
            // ]);

            // DB::commit();
            // return response()->json([
            //     'success' => true,
            //     'message' => $entry['message'],
            //     'id' => $entry['entry']->id,
            //     'code' => $entry['entry']->code,
            //     'entry_type' => $entry['entry']->entryType->name,
            // ]);
        }catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function itemDelete($id){
        try{
            $qry = EntryItem::find($id);
            if($qry->logs){
                $logs = json_decode($qry->logs);
                $logs[] = [
                    "Deleted" => now()
                ];
            }
            $qry->is_deleted = 1;
            $qry->logs = json_encode($logs);
            if($qry->save()){
                return response()->json([
                    'error' => false,
                    'msg' => "Item has been removed"
                ]);
            }
            
            return response()->json([
                'error' => true,
                'msg' => "Unable to delete, please try later"
            ]);

        }catch (\Throwable $th){
            return response()->json([
                'error' => true,
                'msg' => $th->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        try{
            Entry::find($id)->delete();
            return response()->json([
                'success' => true,
                'message' => "Entry has been Deleted!"
            ]);
        }catch (\Throwable $th){
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function amount($request)
    {
        return [
            'debit' => array_sum($request->debit),
            'credit' => array_sum($request->credit),
        ];
    }

    public function getDueAmount($purchase_order_id)
    {
        $purchaseOrder = PurchaseOrder::find($purchase_order_id);
        return getPODueAmount($purchaseOrder);
    }
}
