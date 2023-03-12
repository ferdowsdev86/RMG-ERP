<table class="export-table" style="width: 100%">
    <tbody>
        <tr>
            <td colspan="3" class="pt-3 pb-3">
                <h5>Ledger statement for <strong>[{{ $account->code }}] {{ $account->name }}</strong> from <strong>{{ date('d-M-Y', strtotime($from)) }}</strong> to <strong>{{ date('d-M-Y', strtotime($to)) }}</strong></h5>
            </td>
        </tr>
        <tr>
            <td style="width: 50%" class="pr-3">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <td style="width: 50% !important">Bank or cash account</td>
                            <td style="width: 50% !important">{{ $account->bank_or_cash == 1 ? 'Yes' : 'No' }}</td>
                        </tr>
                        <tr>
                            <td style="width: 50% !important">Notes</td>
                            <td style="width: 50% !important">{{ $account->notes }}</td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <table class="table table-striped table-hover" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th style="width: 8%">Date</th>
                            <th style="width: 10%">Number</th>
                            <th style="width: 15%">Ledger</th>
                            <th style="width: 10%">Type</th>
                            <th style="width: 7%" class="text-right">Currency</th>
                            <th style="width: 10%" class="text-right">Debit</th>
                            <th style="width: 10%" class="text-right">Credit</th>
                            <th style="width: 10%" class="text-right">Debit ({{ $currency->code }})</th>
                            <th style="width: 10%" class="text-right">Credit ({{ $currency->code }})</th>
                         </tr>
                   </thead>
                   <tbody>
                    @if(isset($entries[0]))
                    @foreach($entries as $key => $entry)
                    @php
                        $debit = 0;
                        $credit = 0;
                        if($entry->items->where('chart_of_account_id', $chart_of_account_id)->count() > 0){
                            foreach($entry->items->where('chart_of_account_id', $chart_of_account_id) as $key => $item){
                                $debit += ($item->debit_credit == "D" ? $item->amount : 0);
                                $credit += ($item->debit_credit == "C" ? $item->amount : 0);
                            }
                        }

                        $exchangeRate = 1;
                        if($entry->exchangeRate->currency_id != $currency->id){
                            $exchangeRate = json_decode($entry->exchangeRate->rates, true)[$currency->id]['rate'];
                        }
                    @endphp
                    <tr>
                        <td>{{ $entry->date }}</td>
                        <td>{{ $entry->number }}</td>
                        <td>
                            <p>Debit: {{ $entry->items->where('debit_credit', 'D')->pluck('chartOfAccount.code')->implode(', ') }}</p>
                            <p>Credit: {{ $entry->items->where('debit_credit', 'C')->pluck('chartOfAccount.code')->implode(', ') }}</p>
                        </td>
                        <td>{{ $entry->entryType ? $entry->entryType->name : '' }}</td>
                        <td class="text-center">{{ $entry->exchangeRate->currency->code }}</td>
                        <td class="text-right">{{ $debit > 0 ? $debit : '' }}</td>
                        <td class="text-right">{{ $credit > 0 ? $credit : '' }}</td>
                        <td class="text-right">{{ $debit > 0 ? $debit*$exchangeRate : '' }}</td>
                        <td class="text-right">{{ $credit > 0 ? $credit*$exchangeRate : '' }}</td>
                    </tr>
                    @endforeach
                    @endif
                   </tbody>
                </table>
            </td>
        </tr>
    </tbody>
</table>