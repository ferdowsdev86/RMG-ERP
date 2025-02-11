<?php

namespace App\Http\Controllers\Myaccounting;

use App;
use App\Http\Controllers\Controller;
use App\Models\Commercial\Bank\Bank;
use App\Models\PmsModels\Accounts\AccountGroup;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Accounts\CurrencyType;
use DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class BankAccountsController extends Controller
{
    public function headerColumns($value = '')
    {
        return array(
            ['SL', 'SL'],
            ['code', 'code', 'text-center'],
            ['type', 'type', 'text-center'],
            ['name', 'name', 'text-center'],
            ['number', 'number', 'text-center'],
            ['bank_name', 'bank_name', 'text-center'],
            ['bank_address', 'bank_address', 'text-center'],
            ['currency', 'currency', 'text-center'],
            ['ledger', 'ledger', 'text-center'],
            // ['charges_account', 'charges_account', 'text-center'],
            ['status', 'status', 'text-center'],
            ['actions', 'actions', 'text-center']
        );
    }

    public function index()
    {

        try {
            if (request()->ajax()) {
                return DataTables::of(BankAccount::with([
                        'currency', 'chartOfAccount', 'bankChargesAccount','type'
                    ])->orderByDesc('id'))
                    ->addIndexColumn()
                    ->addColumn('type', function ($bankAccount) {
                        return bankAccountTypes()[$bankAccount->type]['name'];
                    })
                    ->filterColumn('type', function ($query, $keyword) {
                        return $query->whereHas('type', function ($query) use ($keyword) {
                            $query->where('type', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->addColumn('currency', function ($bankAccount) {
                        return $bankAccount->currency->code;
                    })
                    ->filterColumn('currency', function ($query, $keyword) {
                        return $query->whereHas('currency', function ($query) use ($keyword) {
                            $query->where('code', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->orderColumn('currency', function ($query, $order) {
                        return pleaseSortMe($query, $order, Currency::select('currencies.name')
                            ->whereColumn('currencies.id', 'bank_accounts.currency_id')
                            ->take(1)
                        );
                    })
                    ->addColumn('ledger', function ($bankAccount) {
                        return isset($bankAccount->chartOfAccount->code) ? '['.$bankAccount->chartOfAccount->code.'] '.$bankAccount->chartOfAccount->name : '';
                    })
                    ->filterColumn('ledger', function ($query, $keyword) {
                        return $query->whereHas('chartOfAccount', function ($query) use ($keyword) {
                            $query->where('code', 'LIKE', '%' . $keyword . '%')
                                  ->orWhere('name', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->orderColumn('ledger', function ($query, $order) {
                        return pleaseSortMe($query, $order, ChartOfAccount::select('chart_of_accounts.name')
                            ->whereColumn('chart_of_accounts.id', 'bank_accounts.chart_of_account_id')
                            ->take(1)
                        );
                    })
                    ->addColumn('charges_account', function ($bankAccount) {
                        return isset($bankAccount->bankChargesAccount->code) ? '['.$bankAccount->bankChargesAccount->code.'] '.$bankAccount->bankChargesAccount->name : '';
                    })
                    ->filterColumn('charges_account', function ($query, $keyword) {
                        return $query->whereHas('bankChargesAccount', function ($query) use ($keyword) {
                            $query->where('code', 'LIKE', '%' . $keyword . '%')
                                  ->orWhere('name', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->orderColumn('charges_account', function ($query, $order) {
                        return pleaseSortMe($query, $order, ChartOfAccount::select('chart_of_accounts.name')
                            ->whereColumn('chart_of_accounts.id', 'bank_accounts.bank_charges_account')
                            ->take(1)
                        );
                    })
                    ->addColumn('status', function ($bankAccount) {
                        return view('accounting.backend.pages.approval-stage',[
                            'object' => $bankAccount
                        ])->render();
                    })
                    ->addColumn('actions', function ($bankAccount) {
                        $actions = '';
                        if(auth()->user()->hasPermissionTo('bank-account-edit') || auth()->user()->hasRole('Super Admin')){
                            $actions .= '<a class="btn btn-xs btn-primary" href="'.url('accounting/bank-accounts/'.$bankAccount->id.'/edit').'"><i class="la la-edit"></i></a>&nbsp;';
                        }

                        if(auth()->user()->hasPermissionTo('bank-account-delete') || auth()->user()->hasRole('Super Admin')){
                            $actions .= '<a class="btn btn-xs btn-danger" onclick="deleteFromCRUD($(this))" data-src="'.route('accounting.bank-accounts.destroy', $bankAccount->id).'"><i class="la la-trash"></i></a>&nbsp;';
                        }

                        $actions .= view('accounting.backend.pages.approval', [
                            'object' => $bankAccount,
                            'table' => 'bank_accounts'
                        ])->render();

                        return $actions;
                    })
                    ->rawColumns(['status', 'actions'])
                    ->toJson();
            }

            return view('accounting.backend.pages.bankAccounts.index', [
                'title' => 'Bank Accounts',
                'headerColumns' => $this->headerColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        $groups = AccountGroup::get();
        $data = [
            'title' => 'New Bank Account',
            'code' => BankAccount::orderByDesc('id')->first()->code+1,
            'banks' => BankAccount::groupBy('bank_name')->pluck('bank_name')->toArray(),
            'currencyTypes' => CurrencyType::with(['currencies'])->get(),
            'accountDefaultSettings' => accountDefaultSettings(),
            'accountGroupOptions' => chartOfAccountsOptions(!$groups->isEmpty() ? $groups : [], 0, 2, getAllGroupAndLedgers()),
            'bank_list' => DB::table('bank')->where('status',1)->select('id','bank_name')->get(),
            'units'=> unit_by_id(),
            'bank_types' => DB::table('pms.bank_account_types')->where('status',1)->select('id','type')->get()
        ];
        // dd($data['bank_list'],$data['units'],$data['bank_types']);
        return view('accounting.backend.pages.bankAccounts.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:pms.bank_accounts',
            'type' => 'required',
            'name' => 'required',
            'number' => 'required',
            'bank_name' => 'required',
            'bank_address' => 'required',
            //'ledger_name' => ['required'],
            'ledger_type' => ['required'],
            'chart_of_account_id' => ['required'],
            'opening_balance' => ['required'],
            'currency_id' => ['required'],
            'bank_id' => ['required'],
            'unit_id' => ['required'],
            'bat_id' => ['required'],
        ]);

        DB::beginTransaction();
        try{
            $bank_account = BankAccount::create($request->all());
            reviewStatus($bank_account);
            // update chart of account
            $chart = ChartOfAccount::findOrFail($request->chart_of_account_id);
            $chart->update([
                'opening_balance'=>$request->opening_balance['chart_of_account_id']??0,
                'type'=>$request->ledger_type['chart_of_account_id']??'D',
            ]);
            // $ledgerGroup = $this->getLedgerGroup($bank_account);
            // saveGLForObjects($bank_account, $bank_account->chartOfAccount, $request, 'chart_of_account_id', $ledgerGroup);

            // saveGLForObjects($bank_account, $bank_account->bankChargesAccount, $request, 'bank_charges_account', $ledgerGroup);

            DB::commit();
            return $this->redirectBackWithSuccess("Bank Account has been created successfully", 'accounting.bank-accounts.create');
        }catch (\Throwable $th){
            DB::rollBack();
            return $this->backWithError($th->getMessage());
        }
    }

    public function getLedgerGroup($bank_account)
    {
        $parent = AccountGroup::find(accountDefaultSettings()['bank_account_group']);
        if(isset($parent->id)){
            $parentGroup = AccountGroup::where([
                'parent_id' => $parent->id,
                'name' => trim(bankAccountTypes()[$bank_account->type]['name']),
            ])->first();
            if(!isset($parentGroup->id)){
                $parentGroup = AccountGroup::create([
                    'parent_id' => $parent->id,
                    'code' => uniqueCodeWithoutPrefix(4,'pms.account_groups','id'),
                    'name' => trim(bankAccountTypes()[$bank_account->type]['name']),
                    'account_class_id' => $parent->account_class_id,
                ]);
            }

            $group = AccountGroup::where([
                'parent_id' => $parentGroup->id,
                'name' => $bank_account->bank_name,
            ])->first();
            if(!isset($group->id)){
                $group = AccountGroup::create([
                    'parent_id' => $parentGroup->id,
                    'code' => uniqueCodeWithoutPrefix(4,'pms.account_groups','id'),
                    'name' => $bank_account->bank_name,
                    'account_class_id' => $parentGroup->account_class_id,
                ]);
            }

            return $group->id;
        }

        return false;
    }

    public function show($id)
    {

    }

    public function edit($id)
    {
        $groups = AccountGroup::get();
        $bankAccount = BankAccount::with([
            'chartOfAccount', 'bankChargesAccount'
        ])->findOrFail($id);
        $data = [
            'title' => 'Edit Bank Account',
            'bankAccount' => $bankAccount,
            'banks' => BankAccount::groupBy('bank_name')->pluck('bank_name')->toArray(),
            'currencyTypes' => CurrencyType::with(['currencies'])->get(),
            'accountGroupOptions' => chartOfAccountsOptions(!$groups->isEmpty() ? $groups : [], 0, 2, getAllGroupAndLedgers()),
            'bank_list' => DB::table('bank')->where('status',1)->select('id','bank_name')->get(),
            'units'=> unit_by_id(),
            'bank_types' => DB::table('pms.bank_account_types')->where('status',1)->select('id','type')->get()
        ];
        // dd($bankAccount);
        return view('accounting.backend.pages.bankAccounts.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|unique:pms.bank_accounts,code,'.$id,
            'type' => 'required',
            'name' => 'required',
            'number' => 'required',
            'bank_name' => 'required',
            'bank_address' => 'required',

            // 'ledger_name' => ['required'],
            'chart_of_account_id' => ['required'],
            'ledger_type' => ['required'],
            'opening_balance' => ['required'],

            'currency_id' => ['required'],
            'bank_id' => ['required'],
            'unit_id' => ['required'],
            'bat_id' => ['required'],
        ]);

        DB::beginTransaction();
        try{
            $bank_account = BankAccount::find($id);
            $bank_account->fill($request->all());
            $bank_account->save();
            reviewStatus($bank_account);

            $chart = ChartOfAccount::findOrFail($request->chart_of_account_id);
            $chart->update([
                'opening_balance'=>$request->opening_balance['chart_of_account_id']??0,
                'type'=>$request->ledger_type['chart_of_account_id']??'D',
            ]);
            // $ledgerGroup = $this->getLedgerGroup($bank_account);
            // saveGLForObjects($bank_account, $bank_account->chartOfAccount, $request, 'chart_of_account_id', $ledgerGroup);
            // saveGLForObjects($bank_account, $bank_account->bankChargesAccount, $request, 'bank_charges_account', $ledgerGroup);

            \DB::commit();
            return $this->redirectBackWithSuccess("Bank Account has been updated successfully", 'accounting.bank-accounts.index');
        }catch (\Throwable $th){
            \DB::rollBack();
            return $this->backWithError($th->getMessage());
        }
    }

    public function destroy($id)
    {
        \DB::beginTransaction();
        try{
            BankAccount::find($id)->delete();
            \DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Bank Account has been Deleted!"
            ]);
        }catch (\Throwable $th){
            \DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }
}
