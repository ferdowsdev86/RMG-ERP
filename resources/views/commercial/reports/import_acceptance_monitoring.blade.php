<table class="table table-bordered table-sm w-100" border="1">
    <thead>
        <tr>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>SL</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Unit</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Bank</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>File No.</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Supplier</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Country</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>L/C No.</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>L/C Date</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Local/Foreign</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>LC Type</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Item</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Tenor</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Payment Term</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Currency</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>L/C Value</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Bank Bill No</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Acpt. Date</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Due Date</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Supplier Due Date</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Exc. Rate</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Value</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Acpt. Commission</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Days Of Interest</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Interest Rate</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Inerest Amount</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Paid Amount</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Paid Date</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Reimbursement Charge</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>B/L No</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>B/L Date</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Shipping Mode</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Value</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Fab Qty</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Assesment Date</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Container Unstaff Date</b></th>
        <th style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Delivery Date</b></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $h => $chunk)
            @foreach ($chunk as $i => $record)
                @foreach ($record->consignments as $j => $inv)
                    <tr>
                        @if ($j === 0)
                            @php
                                $rowspan = $record->consignments->count();
                                $rowClass = $rowspan > 1 ? 'vertical-align-top' : '';
                            @endphp

                            <td style="text-align:center;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $i + 1 }}</td>
                            <td style="text-align:center;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->unit }}</td>
                            <td style="text-align:center;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->bank }}</td>
                            <td style="text-align:center;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->file_no }}</td>
                            <td style="text-align:left;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->supplier_name }}</td>
                            <td style="text-align:center;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->country }}</td>
                            <td style="text-align:center;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->lc_number }}</td>
                            <td style="text-align:center;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->lc_date }}</td>
                            <td style="text-align:center;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->status }}</td>
                            <td style="text-align:center;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->lc_type }}</td>
                            <td style="text-align:center;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->item }}</td>
                            <td style="text-align:center;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->tenor }}</td>
                            <td style="text-align:center;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->applicant_payment_term_at_bank }}</td>
                            <td style="text-align:center;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->currency }}</td>
                            <td style="text-align:right;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->lc_value }}</td>
                            <td style="text-align:center;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->bank_bill_no }}</td>
                            <td style="text-align:center;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->acceptance_date }}</td>
                            <td style="text-align:center;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->due_date }}</td>
                            <td style="text-align:center;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->supplier_due_date }}</td>
                            <td style="text-align:right;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->exchange_rate }}</td>
                            <td style="text-align:right;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->value }}</td>
                            <td style="text-align:right;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->acceptance_comm }}</td>
                            <td style="text-align:center;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->days_of_int }}</td>
                            <td style="text-align:right;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->interest_rate }}</td>
                            <td style="text-align:right;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->interest_amount }}</td>
                            <td style="text-align:right;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->dad_amount }}</td>
                            <td style="text-align:center;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->dad_date }}</td>
                            <td style="text-align:right;white-space: nowrap;border:1px solid black;" rowspan="{{ $rowspan }}" class="{{ $rowClass }}">{{ $record->reimbursement_charge }}</td>
                        @endif
                        <td style="text-align:center;white-space: nowrap;border:1px solid black;">{{ $inv->bl_no }}</td>
                        <td style="text-align:center;white-space: nowrap;border:1px solid black;">{{ $inv->bl_date }}</td>
                        <td style="text-align:center;white-space: nowrap;border:1px solid black;">{{ $inv->ship_mode }}</td>
                        <td style="text-align:right;white-space: nowrap;border:1px solid black;">{{ $inv->value }}</td>
                        <td style="text-align:right;white-space: nowrap;border:1px solid black;">{{ $inv->fabric_qty }}</td>
                        <td style="text-align:center;white-space: nowrap;border:1px solid black;">{{ $inv->assesment_date }}</td>
                        <td style="text-align:center;white-space: nowrap;border:1px solid black;">{{ $inv->container_unstaff_date }}</td>
                        <td style="text-align:center;white-space: nowrap;border:1px solid black;">{{ $inv->delivery_date }}</td>
                    </tr>
                @endforeach
            @endforeach
        @endforeach

    </tbody>
</table>