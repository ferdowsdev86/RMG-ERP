<table class="table table-bordered table-sm" border="1" style="width:100%;">
    <tbody>
        <tr><td colspan="9" style="text-align: right;" id="opening_balance"><b>Opening Balance: {{ number_format($opening_balance) }}</b></td></tr>
    </tbody>
</table>
<div id="reportSection">
    <table class="table table-bordered table-sm" border="1" id="ledger_data" style="width:100%;">
        <thead>
            <tr>
                <th class="sticky-head" style="text-align: center;">SL.</th>
                <th class="sticky-head" style="text-align: center;">Date</th>
                <th class="sticky-head" style="text-align: center;">Payment Details</th>
                <th class="sticky-head" style="text-align: center;">Notes</th>
                <th class="sticky-head" style="text-align: center;white-space:nowrap;">Journal</th>
                <th class="sticky-head" style="text-align: center;">Debit</th>
                <th class="sticky-head" style="text-align: center;">Credit</th>
                <th class="sticky-head" style="text-align: center;">Balance</th>
            </tr>
        </thead>
        @php $total_debit = $total_credit = 0; $sl = 1; $balance = 0; @endphp
        @foreach($data as $unit)
        @php $unit_total_dr = $unit_total_cr = 0; @endphp
        <tr style="background: aliceblue;">
            <td colspan="9"><strong>{{ $unit->unit }}</strong></td>
        </tr>
        @foreach(json_decode($unit->items) as $k => $dt)
            @php

            if($sl == 1){
                $balance = $opening_balance + $dt->debit - $dt->credit;                
            } else {
                $balance += $dt->debit - $dt->credit;
            }

            $total_debit += $dt->debit;
            $total_credit += $dt->credit;

            $unit_total_dr += $dt->debit;
            $unit_total_cr += $dt->credit;
            @endphp
        <tr>
            <td style="text-align:center;vertical-align: top;">{{ $sl++ }}</td>
            <td style="text-align:center;white-space:nowrap;vertical-align: top;">{{ $dt->date }}</td>
            <td style="text-align:left;vertical-align: top;">{{ $dt->payment_details }}</td>
            <td style="text-align:left;vertical-align: top;">{{ $dt->notes }}</td>
            <td style="text-align:center;text-transform:capitalize;vertical-align: top;">
                <a href="{{ url('accounting/entries', $dt->entry_id) }}" target="_blank">{{ $dt->journal_no }}</a>
            </td>
            <td style="text-align:right;vertical-align: top;">{{ $dt->debit }}</td>
            <td style="text-align:right;vertical-align: top;">{{ $dt->credit }}</td>
            <td style="text-align:right;vertical-align: top;">{{ number_format($balance, 2) }}</td>
        </tr>
        @endforeach
        <tr>
            <td colspan="5" class="text-right"><strong>Unit :: [{{ $unit->unit }}] - Total</strong></td>
            <td class="text-right"><strong>{{ $unit_total_dr }}</strong></td>
            <td class="text-right"><strong>{{ $unit_total_cr }}</strong></td>
            <td class="text-right"></td>
        </tr>        
        @endforeach
        <tfoot>
            <tr>
                <td class="sticky-footer" colspan="5" style="text-align: right;"><b>Grand Total</b></td>
                <td class="sticky-footer" style="text-align: right;" id="total_debit"><b>{{ $total_debit }}</b></td>
                <td class="sticky-footer" style="text-align: right;" id="total_credit"><b>{{ $total_credit }}</b></td>
                <td class="sticky-footer" style="text-align: right;" id="total_balance"><b>{{ $balance }}</b></td>
            </tr>
        </tfoot>
    </table>
</div>