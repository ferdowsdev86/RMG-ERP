<?php
namespace App\Services\Finance;

use App\User;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\SupplierLedgers;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\Accounts\EntryType;
use App\Models\PmsModels\Accounts\FiscalYear;
use App\Models\PmsModels\Accounts\ExchangeRate;

class FinanceService
{
    public function goodsAndTransitTradePayable($bank_acceptance)
    {
        try {
            $goods_and_transit_account = coa_info('120101');

            $btb_master = DB::table('mbmcomm.btb_master as btb')
            ->join('mr_supplier as s','btb.mr_supplier_id','s.sup_id')
            ->select('btb.lc_number','sup.sup_id','sup.sup_name','sup.sup_code','sup.payable_account_id')
            ->where('btb.id',$bank_acceptance->btb_master_id)
            ->first();

            $import_bl_numbers = DB::table('mbmcomm.import_masters')->where('cm_bank_acpt_id',$bank_acceptance->id)->pluck('transp_doc_no1');

            $bl_numbers = implode(', ',$import_bl_numbers->toArray());
            $exchange_rate_data = $this->usd_to_bdt_exchange_rate();
            $exchange_rate = collect(json_decode($exchange_rate_data->rates))->first()->rate;
            $total_amount = number_format($bank_acceptance->value * $exchange_rate,2,'.','');
            $json_data = (object)[
                'source_point' => 'GIT Bank Acceptance',
                'show_json_data' => 1,
                'details' => [
                    ['key'=> 'B/L NO.','value'=> $bl_numbers],
                    ['key'=> 'L/C NO.','value'=> $btb_master->lc_number],
                    ['key'=> 'SUPPLIER','value'=> $btb_master->sup_name.' ['.$btb_master->sup_code.']'],
                    ['key'=> 'AMOUNT','value'=> $total_amount],
                    ['key'=> 'GIT','value'=> 'YES'],
                ]
            ];

            $item_data = [];
            array_push($item_data, [
                'cost_centre_id' => 2,
                'chart_of_account_id' => $goods_and_transit_account->id,
                'debit' => $total_amount,
                'credit' => 0,
                'narration' => "GIT :: $bl_numbers",
                'type' => 'git',
                'source' => $bank_acceptance->id,

            ]);
            array_push($item_data, [
                'cost_centre_id' => 2,
                'chart_of_account_id' => $btb_master->payable_account_id,
                'debit' => 0,
                'credit' => $total_amount,
                'narration' => $btb_master->sup_name.' ['.$btb_master->sup_code.']',
                'type' => 'git',
                'source' => $bank_acceptance->id
            ]);
            $this->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'GIT', $item_data, $exchange_rate_data->id, 0, 0, 0, 0, $json_data);
            $supplier_ledger = (object)[
                'supplier_id' => $btb_master->sup_id,
                'date' => date('Y-m-d'),
                'debit' => 0,
                'credit' => $total_amount,
                'payment_type' => 'bank_transfer',
                'payment_details' => 'GIT Bank Acceptance Trade Payable',
                'notes' => 'GIT :: Bank Acceptance Supplier Payable',
                'bank_account_id' => 0,
                'supplier_payment_id' => 0,
                'exchange_rate_id' =>  $exchange_rate_data->id
            ];
            $supplier_ledger_data =  $this->saveSupplierLedger($supplier_ledger);
            return $supplier_ledger_data ? true : false;

        } catch (\Throwable $th) {
            return false;
        }

    }
    public function saveLedgerEntries($entry_type_id, $datetime, $tag_id, $number, $notes, $items, $exchange_rate_id = 3, $is_advance = 0, $advance_category_id = 0, $is_manual = 0, $company_id = 0,$json_data){
        if($company_id == 0){
            $company_id = auth()->user()->costCentre ? auth()->user()->costCentre->company_id : 0;
        }

        if(isset($items[0]) && collect($items)->sum('debit')+collect($items)->sum('credit') > 0){
            DB::beginTransaction();
            try{
                $entryType = EntryType::findOrFail($entry_type_id);
                $fiscalYear = FiscalYear::whereDoesntHave('fromFiscalYearClosing', function($query) use($company_id){
                    return $query->where('company_id', $company_id);
                })
                ->first();
                $code = entryUniqueCode(strlen($entryType->prefix)+12, $entryType->prefix.'-'.date('ymd', strtotime($datetime)).'-', 'pms.entries', 'code');

                $entry = Entry::create([
                    'code' => $code,
                    'fiscal_year_id' => $fiscalYear->id,
                    'entry_type_id' => $entryType->id,
                    'tag_id' => $tag_id,
                    'number' => (empty($number) ? $code : $number),
                    'date' => date('Y-m-d', strtotime($datetime)),
                    'time' => date('H:i:s', strtotime($datetime)),
                    'exchange_rate_id' => $exchange_rate_id,
                    'debit' => collect($items)->sum('debit'),
                    'credit' => collect($items)->sum('credit'),
                    'is_advance' => $is_advance,
                    'advance_category_id' => $advance_category_id,
                    'notes' => (empty($notes) ? $code : $notes),
                    'is_manual' => $is_manual,
                    'subject_id' => $json_data->subject_id,
                    'subject_type' => $json_data->subject_type,
                    'source_point' => $json_data->source_point,
                    'show_json_data' => $json_data->show_json_data,
                    'json_details' => $json_data->details
                ]);

                reviewStatus($entry, true);

                foreach($items as $key => $item){
                    if($item['debit'] > 0 || $item['credit'] > 0){
                        EntryItem::create([
                            'entry_id' => $entry->id,
                            'cost_centre_id' => isset($item['cost_centre_id']) ? $item['cost_centre_id'] : 0,
                            'chart_of_account_id' => $item['chart_of_account_id'],
                            'amount' => ($item['debit'] > 0 ? $item['debit'] : $item['credit']),
                            'debit_credit' => ($item['debit'] > 0 ? 'D' : 'C'),
                            'narration' => isset($item['narration']) ? $item['narration'] : '',
                            'type' => isset($item['type']) ? $item['type'] : '',
                            'source' => isset($item['source']) ? $item['source'] : '',
                        ]);
                    }
                }

                if($entry->is_reviewed == 'pending'){
                    $reviewer = User::role('Accounts-Reviewer')->first();
                    if(isset($reviewer->id)){
                        $message = '<span class="notification-links" data-title="Waiting for Review">A New '.$entryType->name.' Entry with code #'.$entry->code.' has been submitted and waiting for review</span>';
                        CreateOrUpdateNotification('', $reviewer->id, $message, 'unread', 'accounting-review');
                    }
                }

                DB::commit();
                return [
                    'success' => true,
                    'message' => "Entry Has been saved successfully.",
                    'entry' => $entry
                ];
            }catch (\Throwable $th){
                DB::rollback();
                return [
                    'success' => false,
                    'message' => $th->getMessage()
                ];
            }
        }

        return [
            'success' => false,
            'message' => "No Items Available!"
        ];
    }

    public function saveSupplierLedger($supplier_ledger){
        $opening_balance = $this->supplierOpeningBalance($supplier_ledger->supplier_id);
        $closing_balance = ((($supplier_ledger->debit*-1)+$supplier_ledger->credit))+$opening_balance['balance'];

        return SupplierLedgers::create([
            'supplier_id' => $supplier_ledger->supplier_id,
            'supplier_payment_id' => $supplier_ledger->supplier_payment_id,
            'date' => $supplier_ledger->date,
            'exchange_rate_id' => $supplier_ledger->exchange_rate_id,
            'opening_balance' => $opening_balance['balance'],
            'debit' => $supplier_ledger->debit,
            'credit' => $supplier_ledger->credit,
            'closing_balance' => $closing_balance,
            'payment_type' => $supplier_ledger->payment_type,
            'payment_details' => $supplier_ledger->payment_details,
            'notes' => $supplier_ledger->notes,
            'bank_account_id' => $supplier_ledger->bank_account_id,
        ]);
    }

    public function supplierOpeningBalance($supplier_id){
        $query = SupplierLedgers::where([['supplier_id', $supplier_id],['supplier_type',1]]);

        return [
            'debit' => $query->sum('debit'),
            'credit' => $query->sum('credit'),
            'balance' => (-1*$query->sum('debit'))+$query->sum('credit'),
        ];
    }

    public function current_exchange_rate($currency_type)
    {
        $systemCurrency = systemCurrency();
        $systemExchangeRates = getExchangeRates($systemCurrency->id, date('Y-m-d'), date('H:i:s'));
        $exchangeRateId = isset($systemExchangeRates['rate']->id) ? $systemExchangeRates['rate']->id : false;
        if($currency_type == 'USD')
        {
            $exchangeRate = isset($systemExchangeRates['rates'][2]['rate']) ? $systemExchangeRates['rates'][2]['rate'] : 0;
        }elseif ($currency_type == 'EUR') {
            $exchangeRate = isset($systemExchangeRates['rates'][3]['rate']) ? $systemExchangeRates['rates'][3]['rate'] : 0;
        }elseif ($currency_type == 'GBP') {
            $exchangeRate = isset($systemExchangeRates['rates'][4]['rate']) ? $systemExchangeRates['rates'][4]['rate'] : 0;
        }
        return (object)['id'=>$exchangeRateId,'rate'=>(float) $exchangeRate];
    }
}
