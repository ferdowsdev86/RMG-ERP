<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\Company;
use App\Models\PmsModels\CoaOb;
use \App\Models\PmsModels\Accounts\AccountGroup;
use \App\Models\PmsModels\Accounts\ChartOfAccount;
use \App\Models\PmsModels\Accounts\CurrencyType;
use \App\Models\PmsModels\Accounts\Currency;
use \App\Models\PmsModels\Accounts\ExchangeRate;
use \App\Imports\COAImport;

use App,DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ChartOfAccountsController extends Controller
{
    public function index()
    {
        if(request()->has('import')){
            return $this->import();
        }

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
                'levels' => coaLevels([], 0, 0, $all),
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
            'units'=> unit_by_id(),
            // 'code' => uniqueCodeWithoutPrefix(4,'chart_of_accounts','code')
        ];

        return view('accounting.backend.pages.chartOfAccounts.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'account_group_id' => 'required',
            'code' => 'required|unique:pms.chart_of_accounts',
            'name' => 'required',
            'notes' => 'required',

            'currency_id' => 'required',
            'date' => 'required',
            'time' => 'required',
            'unit_id'=> 'nullable'
        ]);

        DB::beginTransaction();
        try{
            $account = new ChartOfAccount();
            $account->account_group_id = $request->account_group_id;
            $account->code = $request->code;
            $account->name = $request->name;
            $account->opening_balance_date = $request->date;
            $account->opening_balance_time = $request->time;
            $account->type = $request->type;
            $account->opening_balance = $request->opening_balance;
            $account->unit_id = $request->unit_id;
            $account->notes = $request->notes;
            $account->depreciation_rate = $request->depreciation_rate / 100;
            //$account->fill($request->all());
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
        return $group->coa_code_starts_at+ChartOfAccount::where('account_group_id', $account_group_id)->count();
    }

    public function edit($id)
    {
        $account = ChartOfAccount::with(['openingBalances'])->findOrFail($id);
        //return $account->openingBalances;
        $data = [
            'title' => 'Edit Ledger',
            'currencyTypes' => CurrencyType::all(),
            'groups' => accountGroupOptions([], $account->account_group_id, 0, getAllGroupAndLedgers()),
            'account' => $account,
            'units'=> unit_by_id(),
        ];

        return view('accounting.backend.pages.chartOfAccounts.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'account_group_id' => 'required',
            'code' => 'required|unique:pms.chart_of_accounts,code,'.$id,
            'name' => 'required',
            'notes' => 'required',

            'currency_id' => 'required',
            'opening_balance_date' => 'required',
            'opening_balance_time' => 'required',
            'unit_id'=> 'nullable'
        ]);

        DB::beginTransaction();
        try{
            $unit_id = $request->unit_id;
            $type = $request->type;
            $coaob = $request->opening_balance;
            $request['depreciation_rate'] = $request->depreciation_rate / 100;            
            if(count($unit_id) > 0){
                $request['unit_id'] = $unit_id[0];
            } else {
                $request['unit_id'] = NULL;
            }
            $account = ChartOfAccount::find($id);
            $data = $request->except('unit_id');
            $data['unit_id'] = $request->ledger_unit_id ?: null;
            $account->fill($data);
            // $account->fill(collect($request->all())->except(['unit_id'])->merge(['unit_id' => $request->ledger_unit_id ?  $request->ledger_unit_id : null])->all());
            
            $account->bank_or_cash = isset($request->bank_or_cash) ? 1 : 0;
            $account->reconciliation = isset($request->reconciliation) ? 1 : 0;
            $account->exchange_rate_id = getExchangeRates($request->currency_id, $request->date, $request->time)['rate']->id;
           
            $account->opening_balance = count($coaob) > 0 ? array_sum($coaob) : 0;
            $account->save();

            if(count($unit_id) > 0){
                $ob_ck = CoaOb::where('coa_id', $id);
                if($ob_ck->exists()){
                    $ob_ck->delete();
                }

                for($i = 0; $i < count($unit_id); $i++){
                    if($unit_id[$i]){
                        $cob = new CoaOb;
                        $cob->coa_id = $id;
                        $cob->balance_type = $type[$i];
                        $cob->unit_id = $unit_id[$i];
                        $cob->amount = $coaob[$i];
                        $cob->created_by = auth()->user()->id;
                        $cob->save();
                    }
                }
            }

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

    public function upload(Request $request)
    {
        $this->validate($request, [
            'chart_of_accounts' => 'required|mimes:xls,xlsx'
        ]);

        DB::beginTransaction();
        try {
            $sheets = Excel::toArray(new COAImport(), $request->file('chart_of_accounts')->getRealPath());

            $groups = [];
            foreach($sheets as $key => $sheet){
                foreach($sheet as $key => $row){
                    $code = $row['gl_code'];

                    $type = 'group';
                    $name = '';
                    for($i=0;$i<=5;$i++){
                        if(!empty($row['group_'.$i])){
                            if(isset($row['group_'.($i-1)])){
                                if(!(isset($row['group_'.($i+1)]) && !empty($row['group_'.($i+1)])) && $i > 2){
                                    $type = 'account';
                                }
                            }

                            $name = $row['group_'.$i];
                        }
                    }

                    $groups[$code] = [
                        'type' => $type,
                        'name' => $name,
                    ];
                }
            }

            return $groups;
            DB::commit();
            return $this->backWithSuccess('Chart of Accounts Data Imported successfully.');
        }catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            DB::rollback();
            $errorMessage='';
            $rowNumber=1;
            $rowNumber+=$e->failures()[0]->row();
            $column=$e->failures()[0]->attribute();

            $errorMessage.=$e->failures()[0]->errors()[0].' for row '.$rowNumber.' on Column '.$column;

            return $this->backWithError($errorMessage);
        }
    }

    public function import()
    {
        $groups = [
            '1' => [
                'name' => "Assets",
                'class' => 1,
                'groups' => [
                    '11' => [
                        'name' => "Non-current assets",
                        'groups' => [
                            "11 01" => [
                                'name' => "Property, plant and equipment",
                                'groups' => [
                                    '11 01 01' => [
                                        'name' => "Cost- property, plant and equipment",
                                        'groups' => [],
                                        'accounts' => [
                                            '11 01 01 01' => 'Land and land development',
                                            '11 01 01 02' => 'Civil constructions',
                                            '11 01 01 03' => 'Leasehold properties',
                                            '11 01 01 04' => 'Plant and machinery',
                                            '11 01 01 05' => 'Office equipment ',
                                            '11 01 01 06' => 'Furniture and fixture',
                                            '11 01 01 07' => 'Electrical installations',
                                            '11 01 01 08' => 'Motor vehicles',
                                            '11 01 01 09' => 'Renovations and modifications',
                                        ]
                                    ],
                                    '11 01 02' => [
                                        'name' => "Accumulated depreciation- property, plant and equipment ",
                                        'groups' => [],
                                        'accounts' => [
                                            '11 01 02 01' => 'Land and land development',
                                            '11 01 02 02' => 'Civil constructions',
                                            '11 01 02 03' => 'Leasehold properties',
                                            '11 01 02 04' => 'Plant and machinery',
                                            '11 01 02 05' => 'Office equipment ',
                                            '11 01 02 06' => 'Furniture and fixture',
                                            '11 01 02 07' => 'Electrical installations',
                                            '11 01 02 08' => 'Motor vehicles',
                                            '11 01 02 09' => 'Renovations and modifications',
                                            '11 01 02 12' => 'Computers and related equipments',
                                            '11 01 02 13' => 'Safety and security installations',
                                            '11 01 02 14' => 'Gas line installations',
                                        ]
                                    ],
                                ]
                            ],
                            "11 02" => [
                                'name' => "Capital work-in-progress",
                                'groups' => [],
                                'accounts' => [
                                    '11 02 01' => 'Land and land development',
                                    '11 02 02' => 'Civil constructions',
                                    '11 02 03' => 'Leasehold properties',
                                    '11 02 04' => 'Plant and machinery',
                                    '11 02 05' => 'Office equipment ',
                                    '11 02 07' => 'Electrical installations',
                                    '11 02 09' => 'Renovations and modifications',
                                    '11 02 13' => 'Safety and security installations',
                                ]
                            ],
                            "11 03" => [
                                'name' => "Intangible assets",
                                'groups' => [],
                                'accounts' => [
                                    '11 03 01' => 'Software- at cost',
                                    '11 03 02' => 'Software- accumulated depreciation',
                                    '11 03 03' => 'Goodwill',
                                ]
                            ],
                            "11 06" => [
                                'name' => "Investment in subsidiaries",
                                'groups' => [],
                                'accounts' => [
                                    '11 06 01' => 'Champion Industries Limited ',
                                    '11 06 02' => 'MBM Garments Limited',
                                    '11 06 03' => 'Absolute Quality Wear Limited (AQL)'
                                ]
                            ],
                            "11 07" => [
                                'name' => "Financial assets",
                                'groups' => [
                                    '11 07 02' => [
                                        'name' => "Loans and advances",
                                        'groups' => [
                                            '11 07 02' => [
                                                'name' => 'Loans and advances',
                                                'groups' => [],
                                                'accounts' => [
                                                    '11 07 02 01' => 'Loans to employees'
                                                ]
                                            ]
                                        ]
                                    ]
                                ],
                                'accounts' => [
                                    '11 07 01' => "Fixed deposits"
                                ]
                            ],
                            "11 08" => [
                                'name' => "Deferred tax assets",
                                'groups' => [],
                                'accounts' => [
                                    '11 08 01' => 'Property, plant and equipment',
                                    '11 08 02' => 'Right of use asset',
                                ]
                            ],
                        ],
                        'accounts' => [
                            '11 04' => 'Right of use asset',
                            '11 05' => 'Investment properties',
                        ]
                    ],
                ],
                'accounts' => [],
            ],
        ];

        AccountGroup::where('id', '!=', '')->delete();
        ChartOfAccount::where('id', '!=', '')->delete();

        foreach($groups as $gl => $value){
            $this->processGroup(0, $gl, $value);
        }
    }

    public function processGroup($parent_id, $gl, $value){
        if(isset($value['accounts'])){
            $parent = AccountGroup::find($parent_id);
            $group = AccountGroup::where('code', trim(str_replace(' ', '', $gl)))->first();
            if(!isset($group->id)){
                $group = AccountGroup::create([
                    'parent_id' => isset($parent->id) ? $parent->id : 0,
                    'code' => trim(str_replace(' ', '', $gl)),
                    'name' => $value['name'],
                    'account_class_id' =>  isset($parent->id) ? $parent->account_class_id : $value['class'],
                    'is_reviewed' => 'approved',
                    'is_assessed' => 'approved',
                    'is_approved' => 'approved',
                    'created_by' => auth()->user()->id,
                    'updated_by' => auth()->user()->id,
                ]);
            }

            if(is_array($value['groups']) && count($value['groups']) > 0){
                foreach($value['groups'] as $this_gl => $this_group){
                    $this->processGroup($group->id, $this_gl, $this_group);
                }
            }

            if(is_array($value['accounts']) && count($value['accounts']) > 0){
                foreach($value['accounts'] as $this_coa_gl => $this_coa_name){
                    $this->processAccount($group->id, trim(str_replace(' ', '', $this_coa_gl)), $this_coa_name);
                }
            }
        }
    }

    public function processAccount($account_group_id, $gl, $name)
    {
        ChartOfAccount::updateOrCreate([
            'account_group_id' => $account_group_id,
            'code' => $gl,
            'name' => $name,
            'type' => 'D',
            'exchange_rate_id' => 3,
            'opening_balance' => 0,
            'bank_or_cash' => 0,
            'reconciliation' => 0,
            'notes' => '',
            'is_reviewed' => 'approved',
            'is_assessed' => 'approved',
            'is_approved' => 'approved',
            'created_by' => auth()->user()->id
        ],[
            'updated_by' => auth()->user()->id,
        ]);
    }
}
