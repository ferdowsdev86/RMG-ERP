<?php
namespace App\Services\Finance;

use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\Accounts\EntryType;
use App\Models\PmsModels\Accounts\ExchangeRate;
use App\Models\PmsModels\Accounts\FiscalYear;
use App\Models\PmsModels\SupplierLedgers;
use App\User;
use Illuminate\Support\Facades\DB;

class FinanceService
{
    public function saveLedgerEntries($entry_type_id, $datetime, $tag_id, $number, $notes, $items, $exchange_rate_id = 3, $is_advance = 0, $advance_category_id = 0, $is_manual = 0, $company_id = 0,$json_data = [], $meta = [], $scheduler = null){

        if($company_id == 0){
            $company_id = auth()->user()->costCentre ? auth()->user()->costCentre->company_id : 0;
        }

        if(isset($items[0]) && collect($items)->sum('debit')+collect($items)->sum('credit') > 0){
            DB::beginTransaction();
            try {
                $entryType = EntryType::findOrFail($entry_type_id);
                $fiscalYear = FiscalYear::whereDoesntHave('fromFiscalYearClosing', function($query) use($company_id){
                    return $query->where('company_id', $company_id);
                })
                ->first();
                $code = entryUniqueCode(strlen($entryType->prefix)+12, $entryType->prefix.'-'.date('ymd', strtotime($datetime)).'-', 'pms.entries', 'code');
                if(DB::table('pms.entries')->where('code',$code )->exists())
                {
                    $code = $code.rand(1,99);
                }

                $entry_check = false;
                $randCode = isset($json_data->random_code) ? $json_data->random_code.'-'.rand(100,999) : NULL;
                $random_code = $randCode;
                if($randCode){
                    $entry_check = Entry::whereRandomCode($randCode)->exists();
                }

                $fiscalDate = date('Y-m-d', strtotime($datetime));
                $FiscalYearID = 7; //for current 2025-2026
                if($fiscalDate){
                    $fyId = FiscalYear::where('start', '<', $fiscalDate)->orderBy('start', 'desc')->first();
                    if($fyId){
                        $FiscalYearID = $fyId->id;
                    }
                }

                // dd(collect($items)->sum('debit'), collect($items)->sum('credit'));
                if(!$entry_check){
                    $entry = Entry::create([
                        'code' => $code,
                        'fiscal_year_id' => $FiscalYearID, //@$fiscalYear->id,
                        'entry_type_id' => $entryType->id,
                        'tag_id' => $tag_id,
                        'number' => (empty($number) ? $code : $number),
                        'date' => $fiscalDate,
                        'time' => date('H:i:s', strtotime($datetime)),
                        'exchange_rate_id' => $exchange_rate_id,
                        'debit' => collect($items)->sum('debit'),
                        'credit' => collect($items)->sum('credit'),
                        'is_advance' => $is_advance,
                        'advance_category_id' => $advance_category_id,
                        'notes' => (empty($notes) ? $code : $notes),
                        'is_manual' => $is_manual,
                        'is_reversed' => isset($json_data->is_reversed) ? $json_data->is_reversed : 0,
                        'subject_id' => isset($json_data->subject_id) ? $json_data->subject_id : '',
                        'subject_type' => isset($json_data->subject_type) ? $json_data->subject_type : '',
                        'source_point' => isset($json_data->source_point) ? $json_data->source_point : '',
                        'show_json_data' => isset($json_data->show_json_data) ? $json_data->show_json_data : '',
                        'json_details' => isset($json_data->details) ? $json_data->details : '',
                        'unit_id' => isset($json_data->unit_id) ? $json_data->unit_id : null,
                        'meta' => $meta,
                        'prepared_by' => @auth()->user()->id,
                        'reviewed_by' => @auth()->user()->id,
                        'assessed_by' => @auth()->user()->id,
                        'approved_by' => @auth()->user()->id,
                        'is_reviewed' => 'approved',
                        'is_assessed' => 'approved',
                        'is_approved' => 'approved',
                        'random_code' => $random_code
                    ]);
                    // dd($entry);

                    // if($scheduler == ''){
                    //     reviewStatus($entry, true);
                    // }

                    // $unit_id = NULL;
                    // dd($items);
                    foreach($items as $key => $item){
                        if($item['debit'] > 0 || $item['credit'] > 0){
                            EntryItem::create([
                                'entry_id' => $entry->id,
                                'cost_centre_id' => isset($item['cost_centre_id']) ? $item['cost_centre_id'] : 0,
                                'sub_cost_center_id' => isset($item['sub_cost_center_id']) ? $item['sub_cost_center_id'] : 0,
                                'chart_of_account_id' => $item['chart_of_account_id'],
                                'amount' => ($item['debit'] > 0 ? $item['debit'] : $item['credit']),
                                'debit_credit' => ($item['debit'] > 0 ? 'D' : 'C'),
                                'narration' => isset($item['narration']) ? $item['narration'] : '',
                                'type' => isset($item['type']) ? $item['type'] : '',
                                'source' => isset($item['source']) ? $item['source'] : '',
                                'supplier_id' => isset($item['supplier_id']) ? $item['supplier_id'] : '',
                                'supplier_type' => isset($item['supplier_type']) ? $item['supplier_type'] : '',
                                'unit_id' => isset($json_data->unit_id) ? $json_data->unit_id : null,
                            ]);
                        }
                    }

                    // Entry::where('id', $entry->id)->update([
                    //     'unit_id' => $unit_id
                    // ]);

                    // if($entry->is_reviewed == 'pending'){
                    //     $reviewer = User::role('Accounts-Reviewer')->first();
                    //     if(isset($reviewer->id)){
                    //         $message = '<span class="notification-links" data-title="Waiting for Review">A New '.$entryType->name.' Entry with code #'.$entry->code.' has been submitted and waiting for review</span>';
                    //         CreateOrUpdateNotification('', $reviewer->id, $message, 'unread', 'accounting-review');
                    //     }
                    // }

                    DB::commit();
                    return [
                        'success' => true,
                        'message' => "Entry Has been saved successfully.",
                        'entry' => $entry,
                        'random_code' => auth()->user()->id . '-'. date('ymdHis') . '-'. rand(1000, 9999) . '-'. uniqid() . rand(100, 999)
                    ];
                } else {
                    DB::rollback();
                    return [
                        'success' => false,
                        'message' => 'Something wrong at '. basename(__FILE__) .' and line '.__LINE__,
                        'entry' => '',
                        'random_code' => auth()->user()->id . '-'. date('ymdHis') . '-'. rand(1000, 9999) . '-'. uniqid() . rand(100, 999)
                    ];
                }
            } catch (\Exception $th) {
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

    public function saveSupplierLedger($supplier_ledger,$supplier_type=null, $get_coa_id = null){
        $opening_balance = $this->supplierOpeningBalance($supplier_ledger->supplier_id,$supplier_type);
        $closing_balance = ((($supplier_ledger->debit*-1)+$supplier_ledger->credit))+$opening_balance['balance'];

        $coa_id = $get_coa_id;
        $entry_id = isset($supplier_ledger->entry_id) ? $supplier_ledger->entry_id : 0;
        if($get_coa_id == null){
            if($entry_id > 0){
                $items = EntryItem::whereEntryId($entry_id);
                if($supplier_ledger->debit > 0){
                    $items = $items->where('amount', $supplier_ledger->debit)->where('debit_credit', 'D');
                }

                if($supplier_ledger->credit > 0){
                    $items = $items->where('amount', $supplier_ledger->credit)->where('debit_credit', 'C');
                }

                $items = $items->first();
                $coa_id = $items ? $items->chart_of_account_id : '';
            }
        }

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
            'supplier_type' => isset($supplier_ledger->supplier_type) ? $supplier_ledger->supplier_type : ($supplier_type ? $supplier_type : 1),
            'entry_id' => $entry_id,
            'coa_id' => isset($supplier_ledger->coa_id) ? $supplier_ledger->coa_id : $coa_id,
            'entry_item_id' => isset($supplier_ledger->entry_item_id) ? $supplier_ledger->entry_item_id : NULL
        ]);
    }

    public function supplierOpeningBalance($supplier_id,$supplier_type=null){
        $query = SupplierLedgers::where([['supplier_id', $supplier_id],['supplier_type', $supplier_type ? $supplier_type : 1]]);

        return [
            'debit' => $query->sum('debit'),
            'credit' => $query->sum('credit'),
            'balance' => (-1*$query->sum('debit'))+$query->sum('credit'),
        ];
    }

    public function current_exchange_rate($currency_type,$date = null)
    {
        $systemCurrency = systemCurrency();
        $systemExchangeRates = getDailyExchangeRates($systemCurrency->id, $date ?? date('Y-m-d'), $date ? '23:59:59' : date('H:i:s'));
        $exchangeRateId = isset($systemExchangeRates['rate']->id) ? $systemExchangeRates['rate']->id : false;
        // if($currency_type == 'USD')
        // {

            $exchangeRate = isset($systemExchangeRates['rates'][$currency_type]['rate']) ? $systemExchangeRates['rates'][$currency_type]['rate'] : 0;
            $exchangeBuyingRate = isset($systemExchangeRates['rates'][$currency_type]['buying_rate']) ? $systemExchangeRates['rates'][$currency_type]['buying_rate'] : 0;
            $exchangeSellingRate = isset($systemExchangeRates['rates'][$currency_type]['selling_rate']) ? $systemExchangeRates['rates'][$currency_type]['selling_rate'] : 0;
            $exchangeTTCleanRate = isset($systemExchangeRates['rates'][$currency_type]['tt_clean_rate']) ? $systemExchangeRates['rates'][$currency_type]['tt_clean_rate'] : $exchangeSellingRate;
        // }elseif ($currency_type == 'EUR') {
        //     $exchangeRate = isset($systemExchangeRates['rates'][3]['rate']) ? $systemExchangeRates['rates'][3]['rate'] : 0;
        // }elseif ($currency_type == 'GBP') {
        //     $exchangeRate = isset($systemExchangeRates['rates'][4]['rate']) ? $systemExchangeRates['rates'][4]['rate'] : 0;
        // }
        return (object)[
            'id'=>$exchangeRateId,
            'rate'=>(float) $exchangeRate,
            'buying_rate'=>(float) $exchangeBuyingRate,
            'selling_rate'=>(float) $exchangeSellingRate,
            'tt_clean_rate' => (float) $exchangeTTCleanRate
        ];
    }

    public function cost_center_by_unit_dept($unit_id, $department_id)
    {
        return CostCentre::where('hr_unit_id', $unit_id)->where('hr_department_id', $department_id)->first();
    }

    public function checkLedgerEntries($subject_id, $subject_type, $source_point=null)
    {
        $query = Entry::where('subject_id', $subject_id)->where('subject_type', $subject_type);
        if($source_point != null){
            $query->where('source_point', $source_point);
        }
        $data = $query->first();
        return $data;
    }

    public function file_info(int $id)
    {
        return DB::table('cm_file')->where('id',$id)->first();
    }

    public function bank_accounts(int $bank_id)
    {
        return DB::table('pms.bank_accounts')->where('bank_id',$bank_id)->get();
    }

    public function bank_coa(int $bank_id,int $unit_id)
    {
        return DB::table('bank_coa')->where('bank_id',$bank_id)->where('unit_id',$unit_id)->first();
    }
}
