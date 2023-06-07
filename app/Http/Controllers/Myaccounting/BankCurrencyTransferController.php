<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\BankAccount;
use \App\Models\PmsModels\Accounts\ExchangeRate;
use \App\Models\PmsModels\Accounts\Entry;

use App,DB;
use Illuminate\Support\Facades\Auth;
use DataTables;

class BankCurrencyTransferController extends Controller
{   

    public function index()
    {
        try {
            return view('accounting.backend.pages.bankCurrencyTransfers.index', [
                'title' => 'Bank Currency Transfer',
                'bankAccounts' => BankAccount::with([
                    'chartOfAccount',
                    'currency'
                ])
                ->orderBy('name', 'asc')
                ->get(),
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        $receiving_amount = 0;
        $gain_loss = 0;
        try {
            $fromAccount = BankAccount::findOrFail(request()->get('from_bank_account_id'));
            $toAccount = BankAccount::findOrFail(request()->get('to_bank_account_id'));
            
            $exchangeRates = getExchangeRates($fromAccount->currency_id);
            $rate = isset($exchangeRates['rates'][$toAccount->currency_id]['rate']) ? $exchangeRates['rates'][$toAccount->currency_id]['rate'] : 1;

            return response()->json([
                'receiving_amount' => systemDoubleValue(request()->get('sending_amount')*$rate),
                'gain_loss' => systemDoubleValue(0),
                'same' => ($fromAccount->currency_id == $toAccount->currency_id ? 1 : 0)
            ]);
        }catch (\Throwable $th){
            return response()->json([
                'receiving_amount' => $receiving_amount,
                'gain_loss' => $gain_loss,
                'same' => 1
            ]);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'from_bank_account_id' => 'required',
            'to_bank_account_id' => 'required',
            'sending_amount' => 'required',
            'estimated_amount' => 'required',
            'receiving_amount' => 'required',
            'gain_loss' => 'required',
        ]);

        DB::beginTransaction();
        try{

            if($request->from_bank_account_id <= 0){
                return  response()->json([
                    'success' => false,
                    'message' => "Please choose Sending Bank Account"
                ]);
            }

            if($request->to_bank_account_id <= 0){
                return  response()->json([
                    'success' => false,
                    'message' => "Please choose Receiving Bank Account"
                ]);
            }

            if($request->from_bank_account_id == $request->to_bank_account_id){
                return  response()->json([
                    'success' => false,
                    'message' => "Please choose Different Bank Account"
                ]);
            }

            if($request->sending_amount <= 0){
                return  response()->json([
                    'success' => false,
                    'message' => "Please enter Sending amount"
                ]);
            }

            if($request->receiving_amount <= 0){
                return  response()->json([
                    'success' => false,
                    'message' => "Please enter Receiving amount"
                ]);
            }

            $accountDefaultSettings = accountDefaultSettings();

            $fromAccount = BankAccount::findOrFail($request->from_bank_account_id);
            $fromExchangeRates = getExchangeRates($fromAccount->currency_id);
            $fromExchangeRate = $fromExchangeRates['rate']->id;

            $toAccount = BankAccount::findOrFail($request->to_bank_account_id);
            $toExchangeRates = getExchangeRates($toAccount->currency_id);
            $toExchangeRate = $toExchangeRates['rate']->id;
            

            $reference = '';

            $items = array([
                'cost_centre_id' => auth()->user()->costCentre->id,
                'chart_of_account_id' => $fromAccount->chart_of_account_id,
                'debit' => 0,
                'credit' => $request->sending_amount,
                'narration' => 'Currency Transfer :: Sending Bank Account Credit',
                'type' => 'currency-transfer',
                'source' => $fromAccount->id
            ], [
                'cost_centre_id' => auth()->user()->costCentre->id,
                'chart_of_account_id' => ($fromExchangeRate == $toExchangeRate ? $toAccount->chart_of_account_id : $accountDefaultSettings['currency_carry_account']),
                'debit' => $request->sending_amount,
                'credit' => 0,
                'narration' => 'Currency Transfer :: '.($fromExchangeRate == $toExchangeRate ? 'Receiving Bank Account' : 'Carry GL').' Debit',
                'type' => 'currency-transfer',
                'source' => $fromAccount->id
            ]);

            $entry = saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Currency Transfer', $items, $fromExchangeRate, 0, 0, 0, getCostCentreCompany(auth()->user()->costCentre->id));
            $reference = $entry['entry']->number;


            if($fromExchangeRate != $toExchangeRate){
                $items = array([
                    'cost_centre_id' => auth()->user()->costCentre->id,
                    'chart_of_account_id' => $toAccount->chart_of_account_id,
                    'debit' => $request->receiving_amount,
                    'credit' => 0,
                    'narration' => 'Currency Transfer :: Receiving Bank Account Debit',
                    'type' => 'currency-transfer',
                    'source' => $toAccount->id
                ], [
                    'cost_centre_id' => auth()->user()->costCentre->id,
                    'chart_of_account_id' => $accountDefaultSettings['currency_carry_account'],
                    'debit' => 0,
                    'credit' => $request->receiving_amount+($request->gain_loss < 0 ? $request->gain_loss*(-1) : 0)-($request->gain_loss > 0 ? $request->gain_loss : 0),
                    'narration' => 'Currency Transfer :: Carry GL Credit',
                    'type' => 'currency-transfer',
                    'source' => $toAccount->id
                ]);

                if($request->gain_loss != 0){
                    if($request->gain_loss > 0){
                        array_push($items, [
                            'cost_centre_id' => auth()->user()->costCentre->id,
                            'chart_of_account_id' => $accountDefaultSettings['currency_gain_loss_account'],
                            'debit' => 0,
                            'credit' => $request->gain_loss,
                            'narration' => 'Currency Transfer :: Currency Gain Credit',
                            'type' => 'currency-transfer',
                            'source' => $toAccount->id
                        ]);
                    }

                    if($request->gain_loss < 0){
                        array_push($items, [
                            'cost_centre_id' => auth()->user()->costCentre->id,
                            'chart_of_account_id' => $accountDefaultSettings['currency_gain_loss_account'],
                            'debit' => $request->gain_loss*(-1),
                            'credit' => 0,
                            'narration' => 'Currency Transfer :: Currency Gain Debit',
                            'type' => 'currency-transfer',
                            'source' => $toAccount->id
                        ]);
                    }
                }

                $entry = saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, $reference, 'Currency Transfer', $items, $toExchangeRate, 0, 0, 0, getCostCentreCompany(auth()->user()->costCentre->id));
                $reference = $entry['entry']->number;
            }

            DB::commit();
            session()->flash('alert-type', 'success');
            session()->flash('message', 'Currency has been transfered successfully.');
            return response()->json([
                'success' => true,
                'reference' => $reference,
            ]);
        }catch (\Throwable $th){
            return  response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function show($reference)
    {
        try{
            return view('accounting.backend.pages.bankCurrencyTransfers.transactions', [
                'title' => 'Currency Transfer #'.$reference,
                'systemCurrency' => systemCurrency(),
                'entries' => Entry::with([
                    'entryType',
                    'exchangeRate.currency',
                    'fiscalYear',
                    'items.chartOfAccount.accountGroup',
                    'items.costCentre.company',
                ])->where('number', $reference)->get()
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }
}
