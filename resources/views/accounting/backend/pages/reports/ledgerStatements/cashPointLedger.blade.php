@php $global_balance = 0; @endphp
<table class="table table-bordered" id="export_data_excel">
    <tr>
        <td colspan="8">
            <h3 class="font-weight-bold">Date: {{ date("M d, Y", strtotime($from)) }} to {{ date("M d, Y", strtotime($to)) }}</h3>
            <!-- <a href="javascript:" onclick="print();">Print</a> -->
        </td>
    </tr>
    <tr class="text-center">
        <td style="width: 5%"><strong>Date</strong></td>
        <td style="width: 8%"><strong>Cost Center</strong></td>
        <td style="width: 8%"><strong>Reference</strong></td>
        <td style="width: 10%"><strong>Ledger</strong></td>
        <td style="width: 8%"><strong>Type</strong></td>
        <td style="width: 9%" class="text-right"><strong>Debit</strong></td>
        <td style="width: 9%" class="text-right"><strong>Credit</strong></td>
        <td style="width: 14%" class="text-right"><strong>Closing Balance</strong></td>
    </tr>
    <tr>
        <td style="width: 8%" colspan="5" class="text-right"><strong>Opening Balance</strong></td>
        <td style="width: 9%" class="text-right"><strong> {{ $global_balance > 0 ? $global_balance : '' }}</strong></td>
        <td style="width: 9%" class="text-right"><strong> {{ $global_balance < 0 ? -$global_balance : '' }}</strong></td>
        <td style="width: 14%" class="text-right"><strong></strong></td>
    </tr>
    @php $grand_debit = $grand_credit = 0; @endphp
    @foreach($g_entries as $g_entry)
    @if($g_entry->entry_count > 0)
    <tr class="bg-aliceblue">
        <td colspan="5">
            <h4 class="py-2 font-weight-bold">
                {{ $g_entry->cash_ledger }}
            </h4>
        </td>
        <td class="text-right">{{ $g_entry->op_balance > 0 ? systemMoneyFormat($g_entry->op_balance) : '' }}</td>
        <td class="text-right">{{ $g_entry->op_balance < 0 ? systemMoneyFormat(-$g_entry->op_balance) : '' }}</td>
        <td></td>
    </tr>
    @php $total_debit = 0; $total_credit = 0; $closing_balance = 0; $row_cl_balance = 0; @endphp
    @foreach($g_entry->entries as $key2 => $entry)
    @php
        $debit = 0;
        $credit = 0;

        foreach($entry->items->where('chart_of_account_id', $g_entry->ci_coaid) as $key => $item){
            $debit += ($item->debit_credit == "D" ? $item->amount : 0);
            $credit += ($item->debit_credit == "C" ? $item->amount : 0);
        }

        $total_debit += ($debit > 0 ? $debit : 0);
        $total_credit += ($credit > 0 ? $credit : 0);
        $ind_closing_balance = ($closing_balance+(($debit > 0 ? $debit : 0)-($credit > 0 ? $credit : 0)));
        $closing_balance = $ind_closing_balance;
        
        if($key2 == 0){
            $row_cl_balance = $g_entry->op_balance + $debit - $credit;
        } else {
            $row_cl_balance += $debit - $credit;
        }
    @endphp
    <tr>
        <td>{{ $entry->date }}</td>
        <td>{{ $item->costCentre->name }}<br>[{{ $item->costCentre->code }}]</td>
        <td><a href="{{ url('accounting/entries', $entry->id) }}" target="_blank">{{ $entry->code }}</a></td>
        <td>
            <a class="text-primary" onclick="getShortDetails($(this))" data-id="{{ $entry->id }}" data-entry-type="{{ $entry->entryType->name }}" data-code="{{ $entry->code }}">
                <p>Debit: {{ $entry->items->where('debit_credit', 'D')->pluck('chartOfAccount.name')->implode(', ').'['.$entry->items->where('debit_credit', 'D')->pluck('chartOfAccount.code')->implode(', ').']' }}</p>
                <p>Credit: {{ $entry->items->where('debit_credit', 'C')->pluck('chartOfAccount.name')->implode(', ').'['.$entry->items->where('debit_credit', 'C')->pluck('chartOfAccount.code')->implode(', ').']' }}</p>
            </a>
        </td>
        <td>{{ $entry->entryType ? $entry->entryType->name : '' }}</td>
        <td class="text-right">{{ $debit > 0 ? $debit : '' }}</td>
        <td class="text-right">{{ $credit > 0 ? $credit : '' }}</td>
        <td class="text-right">{{ systemMoneyFormat($row_cl_balance > 0 ? $row_cl_balance : -$row_cl_balance) }}</td>
    </tr>
    @endforeach
    @php 
    $global_balance += $closing_balance; 
    $grand_debit += $total_debit > 0 ? $total_debit : 0;
    $grand_credit += $total_credit > 0 ? $total_credit : 0;
    @endphp
    <tr>
        <td colspan="5" class="text-right"><strong>Balance: </strong></td>
        <td class="text-right"><strong>{{ $total_debit > 0 ? systemMoneyFormat($total_debit) : '' }}</strong></td>
        <td class="text-right"><strong>{{ $total_credit > 0 ? systemMoneyFormat($total_credit) : '' }}</strong></td>
        <td class="text-right"><strong>{{ systemMoneyFormat($row_cl_balance > 0 ? $row_cl_balance : -$row_cl_balance) }}</strong></td>
    </tr>
    @endif
    @endforeach
    <!-- <tr>
        <td colspan="5" class="text-right"><strong>Grand Total</strong></td>
        <td class="text-right"><strong>{{ $grand_debit > 0 ? systemMoneyFormat($grand_debit) : '' }}</strong></td>
        <td class="text-right"><strong>{{ $grand_credit > 0 ? systemMoneyFormat($grand_credit) : '' }}</strong></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="5" class="text-right"><strong>Closing Balance</strong></td>
        <td class="text-right"><strong>{{ $global_balance > 0 ? $global_balance : '' }}</strong></td>
        <td class="text-right"><strong>{{ $global_balance < 0 ? -$global_balance : '' }}</strong></td>
        <td></td>
    </tr> -->
</table>

<style>
.bg-aliceblue{
    background: aliceblue;
}
</style>
<script type="text/javascript">
    console.log("{{ $pdf_link }}");
    //$("#ledger_report_pdf").attr("href", "<?=$pdf_link;?>");
    function getShortDetails(element) {
        $.dialog({
            title: (element.attr('data-entry-type'))+" Voucher #"+(element.attr('data-code')),
            content: "url:{{ url('accounting/entries') }}/"+(element.attr('data-id'))+"?short-details",
            animation: 'scale',
            columnClass: 'col-md-12',
            closeAnimation: 'scale',
            backgroundDismiss: true
        });
    }

    $(document).on('click','#printBtn',function(){
        var base_url = window.location.origin;
        var print = new SimplePrint({
            styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/finance/journal.css"],
        });

        print.render(document.getElementById("printArea"));
    });

    function viewPDFReport(url = '') {
        var form = $('#report-form');
        if(form.attr('action')){
            $('#report_type').val('pdf');

            var link = form.attr('action')+'?';
            $.each(form.serializeArray(), function(index, val) {
                link += val['name']+'='+val['value']+'&';
            });

            window.open(link, '_blank');
        }else{
            window.open(url+"?pdf", '_blank');
        }
    }
</script>