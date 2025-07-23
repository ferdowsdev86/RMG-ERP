
@if ($input['report_type'] == 'sales_contract_monitoring')
<table class="table table-bordered">
    <tbody>
        <tr>
            <td colspan="13" style="margin:4px 10px; font-weight: bold; text-align: center;font-size:15px;"><b>Sales Contract Monitoring Report</b></td>
        </tr>
        <tr>
            <td colspan="13"><b>Run Time: </b> {{ date('l, F d Y').' '.date('h:i A') }}</td>
        </tr>
        <tr>
            <td style="text-align:center;border: 1px solid #000;"><b>UNIT</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>BUYER</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>CONTRACT VALUE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>ILC VALUE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>IMPORT DUE</b><br><small>Contract 75%</small></td>
            <td style="text-align:center;border: 1px solid #000;"><b>ACCEPTANCE DOCUMENT VALUE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>PAID VALUE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>PAYMENT DUE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>EXPORT VALUE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>RECEIVED VALUE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>EXPORT DUE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>CONTRACT QTY</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>EXPORT QTY</b></td>
        </tr>
        @if (count($data['sales_contracts']) > 0)
            @foreach ($data['sales_contracts'] as $key => $unit)
                @foreach ($unit->buyers as $ikey => $buyer)
                    @if($ikey == 0)
                        <tr>
                            <td style="text-align:center;border: 1px solid #000;" rowspan="{{count($unit->buyers)}}">{{ $unit->name }}</td>
                            <td style="text-align:center;border: 1px solid #000;">{{ $buyer->name }}</td>
                            <td style="text-align:right;border: 1px solid #000;">{{ $buyer->sc_value }}</td>
                            <td style="text-align:right;border: 1px solid #000;">{{ $buyer->imp_value }}</td>
                            <td style="text-align:right;border: 1px solid #000;">{{ $buyer->imp_due }}</td>
                            <td style="text-align:right;border: 1px solid #000;">{{ $buyer->accpt_value }}</td>
                            <td style="text-align:right;border: 1px solid #000;">{{ $buyer->paid_value }}</td>
                            <td style="text-align:right;border: 1px solid #000;">{{ $buyer->payment_due_value }}</td>
                            <td style="text-align:right;border: 1px solid #000;">{{ $buyer->exp_value }}</td>
                            <td style="text-align:right;border: 1px solid #000;">{{ $buyer->exp_rim_value }}</td>
                            <td style="text-align:right;border: 1px solid #000;">{{ $buyer->exp_due_value }}</td>
                            <td style="text-align:right;border: 1px solid #000;">{{ $buyer->sc_po_qty }}</td>
                            <td style="text-align:right;border: 1px solid #000;">{{ $buyer->exp_po_qty }}</td>
                        </tr>
                    @else
                    <tr>
                        <td style="text-align:center;border: 1px solid #000;">{{ $buyer->name }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $buyer->sc_value }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $buyer->imp_value }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $buyer->imp_due }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $buyer->accpt_value }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $buyer->paid_value }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $buyer->payment_due_value }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $buyer->exp_value }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $buyer->exp_rim_value }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $buyer->exp_due_value }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $buyer->sc_po_qty }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $buyer->exp_po_qty }}</td>
                    </tr>
                    @endif
                @endforeach
                <tr>
                    <td style="text-align:left;border: 1px solid #000;" colspan="2"><b>{{ $unit->name }} Total</b></td>
                    <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->sc_value }}</b></td>
                    <td class="hover-bg" style="text-align:right;border: 1px solid #000;"><b>{{ $unit->imp_value }}</b></td>
                    <td class="hover-bg" style="text-align:right;border: 1px solid #000;"><b>{{ $unit->imp_due }}</b></td>
                    <td class="hover-bg" style="text-align:right;border: 1px solid #000;"><b>{{ $unit->accpt_value }}</b></td>
                    <td class="hover-bg" style="text-align:right;border: 1px solid #000;"><b>{{ $unit->paid_value }}</b></td>
                    <td class="hover-bg" style="text-align:right;border: 1px solid #000;"><b>{{ $unit->payment_due_value }}</b></td>
                    <td class="hover-bg" style="text-align:right;border: 1px solid #000;"><b>{{ $unit->exp_value }}</b></td>
                    <td class="hover-bg" style="text-align:right;border: 1px solid #000;"><b>{{ $unit->exp_rim_value }}</b></td>
                    <td class="hover-bg" style="text-align:right;border: 1px solid #000;"><b>{{ $unit->exp_due_value }}</b></td>
                    <td class="hover-bg" style="text-align:right;border: 1px solid #000;"><b>{{ $unit->sc_po_qty }}</b></td>
                    <td class="hover-bg" style="text-align:right;border: 1px solid #000;"><b>{{ $unit->exp_po_qty }}</b></td>
                </tr>
                <tr>
                    <td style="text-align:left;vertical-align:top !important;height:25px;" colspan="13"></td>
                </tr>
            @endforeach
            <tr>
                <td style="text-align:left;border: 1px solid #000;" colspan="2"><b>Grand Total</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data['sc_value'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data['imp_value'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data['imp_due'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data['accpt_value'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data['paid_value'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data['payment_due_value'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data['exp_value'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data['exp_rim_value'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data['exp_due_value'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data['sc_po_qty'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data['exp_po_qty'] }}</b></td>
            </tr>
        @endif

    </tbody>
</table>

@elseif ($input['report_type'] == 'monthly_payable_monitoring')
<table class="table table-bordered">
    <tbody>
        <tr>
            <td colspan="8" style="margin:4px 10px; font-weight: bold; text-align: center;font-size:15px;"><b>Monthly Payable Monitoring Report</b></td>
        </tr>
        <tr>
            <td colspan="8"><b>Run Time: </b> {{ date('l, F d Y').' '.date('h:i A') }}</td>
        </tr>
        <tr>
            <td style="text-align:center;border: 1px solid #000;"><b>BANK</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>FILE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>SUPPLIER</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>ILC</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>ILC VALUE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>PAYABLE AMOUNT</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>PAID AMOUNT</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>DUE AMOUNT</b></td>
        </tr>

        @if (count($data['bank_acceptances']) > 0)
            @foreach ($data['bank_acceptances'] as $i => $unit)
                <tr>
                    <td colspan="8" style="border: 1px solid #000;"><b>Unit: {{ $unit->name }}</b></td>
                </tr>
                @foreach ($unit->banks as $j => $bank)
                    @foreach ($bank->files as $k => $file)
                        @foreach ($file->suppliers as $l => $supplier)
                            @foreach ($supplier->imports as $m => $import)

                                @if($m==0)
                                <tr>
                                    @if($m==0 && $l == 0 && $k==0)
                                    <td style="text-align:center;border: 1px solid #000;" rowspan="{{(int)$bank->rows + count($bank->files)}}">{{ $bank->name }}</td>
                                    @endif
                                    @if($m==0 && $l == 0)
                                    <td style="text-align:center;border: 1px solid #000;" rowspan="{{$file->rows}}">{{ $file->file_no }}</td>
                                    @endif
                                    <td style="text-align:left;border: 1px solid #000;" rowspan="{{$supplier->rows}}">{{ Str::upper($supplier->name) }}</td>
                                    <td style="text-align:left;border: 1px solid #000;">{{ (String) $import->lc_no }}</td>
                                    <td style="text-align:right;border: 1px solid #000;">{{ $import->lc_value }}</td>
                                    <td style="text-align:right;border: 1px solid #000;">{{ $import->payable_amount }}</td>
                                    <td style="text-align:right;border: 1px solid #000;">{{ $import->paid_amount }}</td>
                                    <td style="text-align:right;border: 1px solid #000;">{{ $import->due_amount }}</td>
                                </tr>
                                @else
                                <tr>
                                    <td style="text-align:left;border: 1px solid #000;">{{ (String) $import->lc_no }}</td>
                                    <td style="text-align:right;border: 1px solid #000;">{{ $import->lc_value }}</td>
                                    <td style="text-align:right;border: 1px solid #000;">{{ $import->payable_amount }}</td>
                                    <td style="text-align:right;border: 1px solid #000;">{{ $import->paid_amount }}</td>
                                    <td style="text-align:right;border: 1px solid #000;">{{ $import->due_amount }}</td>
                                </tr>
                                @endif


                            @endforeach
                        @endforeach
                        <tr>
                            <td style="text-align:left;border: 1px solid #000;" colspan="3"><b>{{ $file->file_no }} Total</b></td>
                            <td style="text-align:right;border: 1px solid #000;"><b>{{ $file->lc_value }}</b></td>
                            <td style="text-align:right;border: 1px solid #000;"><b>{{ $file->payable_amount }}</b></td>
                            <td style="text-align:right;border: 1px solid #000;"><b>{{ $file->paid_amount }}</b></td>
                            <td style="text-align:right;border: 1px solid #000;"><b>{{ $file->due_amount }}</b></td>
                        </tr>
                    @endforeach
                    <tr>
                        <td style="text-align:left;border: 1px solid #000;" colspan="4"><b style="margin-left: 10px;">{{ $bank->name }} Total</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $bank->lc_value }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $bank->payable_amount }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $bank->paid_amount }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $bank->due_amount }}</b></td>
                    </tr>
                @endforeach
                <tr>
                    <td style="text-align:left;border: 1px solid #000;" colspan="4"><b>{{ $unit->name }} Total</b></td>
                    <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->lc_value }}</b></td>
                    <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->payable_amount }}</b></td>
                    <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->paid_amount }}</b></td>
                    <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->due_amount }}</b></td>
                </tr>
                <tr>
                    <td style="text-align:left;border: 1px solid #000;vertical-align:top !important;height:25px;" colspan="8"></td>
                </tr>
            @endforeach
            <tr>
                <td class="bg-primary" style="text-align:left;border: 1px solid #000;" colspan="4"><b>Grand Total</b></td>
                <td class="bg-primary" style="text-align:right;border: 1px solid #000;"><b>{{ $data['lc_value'] }}</b></td>
                <td class="bg-primary" style="text-align:right;border: 1px solid #000;"><b>{{ $data['payable_amount'] }}</b></td>
                <td class="bg-primary" style="text-align:right;border: 1px solid #000;"><b>{{ $data['paid_amount'] }}</b></td>
                <td class="bg-primary" style="text-align:right;border: 1px solid #000;"><b>{{ $data['due_amount'] }}</b></td>
            </tr>
        @endif
    </tbody>
</table>
@elseif ($input['report_type'] == 'import_payment_history')
<table class="table table-bordered">
    <tbody>
        <tr>
            <td colspan="15" style="margin:4px 10px; font-weight: bold; text-align: center;font-size:15px;"><b>Import Payment History Report</b></td>
        </tr>
        @if($data['date_range'])
        <tr>
            <td colspan="15" style="margin:4px 10px; font-weight: bold; text-align: center;font-size:12px;"><b>Payment Date: </b>{{$data['date_range']}}</td>
        </tr>
        @endif
        <tr>
            <td colspan="7"><b>Run Time: </b> {{ date('l, F d Y').' '.date('h:i A') }}</td>
            <td colspan="8" style="text-align: right;"><b>Total Paid: </b> {{ collect($data['imports'])->reduce(function ($carry, $item) {
                return $carry + ($item->amt_pd ?? 0);
            }, 0) }}</td>
        </tr>
        <tr>
            <th style="text-align:center;border: 1px solid #000;"><b>Unit</b></th>
            <th style="text-align:center;border: 1px solid #000;"><b>Bank</b></th>
            <th style="text-align:center;border: 1px solid #000;"><b>File No</b></th>
            <th style="text-align:center;border: 1px solid #000;"><b>Supplier</b></th>
            <th style="text-align:center;border: 1px solid #000;"><b>LC No</b></th>
            <th style="text-align:center;border: 1px solid #000;"><b>LC Type</b></th>
            <th style="text-align:center;border: 1px solid #000;"><b>Item</b></th>
            <th style="text-align:center;border: 1px solid #000;"><b>BL No</b></th>
            <th style="text-align:center;border: 1px solid #000;"><b>Acceptance Date</b></th>
            <th style="text-align:center;border: 1px solid #000;"><b>Due Date</b></th>
            <th style="text-align:center;border: 1px solid #000;"><b>Value</b></th>
            <th style="text-align:center;border: 1px solid #000;"><b>Interest Amount</b></th>
            <th style="text-align:center;border: 1px solid #000;"><b>Amount Paid</b></th>
            <th style="text-align:center;border: 1px solid #000;"><b>Payment Date</b></th>
            <th style="text-align:center;border: 1px solid #000;"><b>Exchange Rate</b></th>
        </tr>

        @if (count($data['imports']) > 0)
            @foreach ($data['imports'] as $import)

                <tr>
                    <td style="text-align:center;border: 1px solid #000;">{{ $import->hr_unit_short_name }}</td>
                    <td style="text-align:center;border: 1px solid #000;">{{ $import->bnk }}</td>
                    <td style="text-align:center;border: 1px solid #000;">{{ $import->fno }}</td>
                    <td style="text-align:center;border: 1px solid #000;">{{ $import->supp_name }}</td>
                    <td style="text-align:center;border: 1px solid #000;">{{ $import->ilc_nbr }}</td>
                    <td style="text-align:center;border: 1px solid #000;">{{ $import->lc_type }}</td>
                    <td style="text-align:center;border: 1px solid #000;">{{ $import->item }}</td>
                    <td style="text-align:center;border: 1px solid #000;">{{ $import->tdno1 }}</td>
                    <td style="text-align:center;border: 1px solid #000;">{{ $import->acpdt }}</td>
                    <td style="text-align:center;border: 1px solid #000;">{{ $import->duedt }}</td>
                    <td style="text-align:right;border: 1px solid #000;">{{ $import->value }}</td>
                    <td style="text-align:right;border: 1px solid #000;">{{ $import->dpi }}</td>
                    <td style="text-align:right;border: 1px solid #000;">{{ $import->amt_pd }}</td>
                    <td style="text-align:center;border: 1px solid #000;">{{ $import->pmtdt }}</td>
                    <td style="text-align:right;border: 1px solid #000;">{{ $import->exrate }}</td>
                </tr>

            @endforeach

        @endif
    </tbody>
</table>


@elseif ($input['report_type'] == 'monthly_receivable_monitoring')
<table class="table table-bordered">
    <tbody>
        <tr>
            <td colspan="9" style="margin:4px 10px; font-weight: bold; text-align: center;font-size:15px;"><b>Monthly Receivable Monitoring Report</b></td>
        </tr>
        <tr>
            <td colspan="9"><b>Run Time: </b> {{ date('l, F d Y').' '.date('h:i A') }}</td>
        </tr>

        <tr>
            <td style="text-align:center;border: 1px solid #000;" rowspan="2"><b>BANK</b></td>
            <td style="text-align:center;border: 1px solid #000;" rowspan="2"><b>BUYER</b></td>
            <td style="text-align:center;border: 1px solid #000;" rowspan="2"><b>FILE</b></td>
            <td style="text-align:center;border: 1px solid #000;" colspan="4"><b>RECEIVABLE</b></td>
            <td style="text-align:center;border: 1px solid #000;" rowspan="2"><b>RECEIVED</b></td>
            <td style="text-align:center;border: 1px solid #000;" rowspan="2"><b>TOTAL</b></td>
        </tr>
        <tr>
            <td style="text-align:center;border: 1px solid #000;"><b>OVERDUE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>RECEIVABLE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>EXPECTED</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>TOTAL</b></td>
        </tr>

        @if (count($data['master_data']) > 0)
            @foreach ($data['master_data'] as $i => $unit)
                <tr>
                    <td colspan="9" style="border: 1px solid #000;"><b>Unit: {{ $unit->name }}</b></td>
                </tr>
                @foreach ($unit->banks as $j => $bank)
                    @foreach ($bank->buyers as $k => $buyer)
                        @foreach ($buyer->files as $l => $file)
                        <tr>
                            @if($l==0)
                                @if($l==0 && $k==0)
                                <td rowspan="{{(int) $bank->rows + count($bank->buyers)}}" style="text-align:center;border: 1px solid #000;">{{ $bank->name }}</td>
                                @endif
                                <td rowspan="{{(int)$buyer->rows}}" v-if="l===0" style="text-align:center;border: 1px solid #000;">{{ $buyer->name }}</td>

                                <td style="text-align:center;border: 1px solid #000;">{{ $file->file_no }}</td>
                                <td style="text-align:right;color:red;border: 1px solid #000;">{{ $file->overdue }}</td>
                                <td style="text-align:right;color:#00B050;border: 1px solid #000;">{{ $file->receivable }}</td>
                                <td style="text-align:right;color:#963634;border: 1px solid #000;">{{ $file->expected }}</td>
                                <td style="text-align:right;border: 1px solid #000;">{{ $file->total_receivable }}</td>
                                <td style="text-align:right;border: 1px solid #000;">{{ $file->received }}</td>
                                <td style="text-align:right;border: 1px solid #000;">{{ $file->total }}</td>
                            @else
                            <td style="text-align:center;border: 1px solid #000;">{{ $file->file_no }}</td>
                            <td style="text-align:right;color:red;border: 1px solid #000;">{{ $file->overdue }}</td>
                            <td style="text-align:right;color:#00B050;border: 1px solid #000;">{{ $file->receivable }}</td>
                            <td style="text-align:right;color:#963634;border: 1px solid #000;">{{ $file->expected }}</td>
                            <td style="text-align:right;border: 1px solid #000;">{{ $file->total_receivable }}</td>
                            <td style="text-align:right;border: 1px solid #000;">{{ $file->received }}</td>
                            <td style="text-align:right;border: 1px solid #000;">{{ $file->total }}</td>
                            @endif
                        </tr>
                        @endforeach
                        <tr>
                            <td style="text-align:left;border: 1px solid #000;" colspan="2"><b style="margin-left: 10px;">{{ $buyer->name }} Total</b></td>
                            <td style="text-align:right;border: 1px solid #000;"><b>{{ $buyer->overdue }}</b></td>
                            <td style="text-align:right;border: 1px solid #000;"><b>{{ $buyer->receivable }}</b></td>
                            <td style="text-align:right;border: 1px solid #000;"><b>{{ $buyer->expected }}</b></td>
                            <td style="text-align:right;border: 1px solid #000;"><b>{{ $buyer->total_receivable }}</b></td>
                            <td style="text-align:right;border: 1px solid #000;"><b>{{ $buyer->received }}</b></td>
                            <td style="text-align:right;border: 1px solid #000;"><b>{{ $buyer->total }}</b></td>
                        </tr>
                    @endforeach
                    <tr :key="i+'_'+j+'_bank_total'">
                        <td style="text-align:left;border: 1px solid #000;" colspan="3"><b style="margin-left: 10px;">{{ $bank->name }} Total</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $bank->overdue }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $bank->receivable }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $bank->expected }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $bank->total_receivable }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $bank->received }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $bank->total }}</b></td>
                    </tr>
                @endforeach
                <tr :key="i+'_unit_total'">
                    <td style="text-align:left;border: 1px solid #000;" colspan="3"><b>{{ $unit->name }} Total</b></td>
                    <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->overdue }}</b></td>
                    <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->receivable }}</b></td>
                    <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->expected }}</b></td>
                    <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->total_receivable }}</b></td>
                    <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->received }}</b></td>
                    <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->total }}</b></td>
                </tr>
                <tr :key="i+'_unit_name_gap'">
                    <td style="text-align:left;border: 1px solid #000;height:25px;" colspan="9"></td>
                </tr>
            @endforeach
            <tr>
                <td class="bg-primary" style="text-align:left;border: 1px solid #000;" colspan="3"><b>Grand Total</b></td>
                <td class="bg-primary" style="text-align:right;border: 1px solid #000;"><b>{{ $data['overdue'] }}</b></td>
                <td class="bg-primary" style="text-align:right;border: 1px solid #000;"><b>{{ $data['receivable'] }}</b></td>
                <td class="bg-primary" style="text-align:right;border: 1px solid #000;"><b>{{ $data['expected'] }}</b></td>
                <td class="bg-primary" style="text-align:right;border: 1px solid #000;"><b>{{ $data['total_receivable'] }}</b></td>
                <td class="bg-primary" style="text-align:right;border: 1px solid #000;"><b>{{ $data['received'] }}</b></td>
                <td class="bg-primary" style="text-align:right;border: 1px solid #000;"><b>{{ $data['total'] }}</b></td>
            </tr>
        @endif
    </tbody>
</table>

@elseif ($input['report_type'] == 'fund_position_summary')
<table class="table table-bordered">
    <tbody>
        <tr>
            <td colspan="27" style="margin:4px 10px; font-weight: bold; text-align: center;font-size:15px;"><b>Fund Position Summary Report</b></td>
        </tr>
        <tr>
            <td colspan="27"><b>Run Time: </b> {{ date('l, F d Y').' '.date('h:i A') }}</td>
        </tr>

        <tr>
            <td colspan="3" style="border: 1px solid #000;"></td>
            <td colspan="8" style="text-align:center;border: 1px solid #000;"><b>Import</b></td>
            <td colspan="10" style="text-align:center;border: 1px solid #000;"><b>Export</b></td>
            <td colspan="7" style="text-align:center;border: 1px solid #000;"> <b>Fund Position</b></td>
        </tr>
        <tr>
            <td style="text-align:center;border: 1px solid #000;"><b>Unit</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>File No.</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>Buyer</b></td>

            <td style="text-align:center;border: 1px solid #000;"><b>BTB Opened</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>BTB %</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>EX Per 75%</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>Paid Amount</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>Payment Due</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>Accp Due</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>BTB Available Amount</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>Total Liability</b></td>

            <td style="text-align:center;border: 1px solid #000;"><b>Exp Order Value</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>Export Done</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>Export Realized</b></td>
            <!-- <td style="text-align:center;border: 1px solid #000;"><b>Export %</b></td> -->
            <td style="text-align:center;border: 1px solid #000;"><b>Submit For Payment</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>Ex-BD</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>Ex-Factory</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>Document Made</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>Shipment Dropped</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>Export Due</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>Total Receivable</b></td>

            <td style="text-align:center;border: 1px solid #000;"><b>PSF</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>Encashment</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>DAD</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>Total Available Fund</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>Net Available Fund</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>Reconciled BTB %</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>L.S.D</b></td>
        </tr>

        @if (count($data->banks) > 0)
            @foreach ($data->banks as $i => $bank)
                <tr>
                    <td colspan="27" style="border: 1px solid #000;"><b>{{$bank->name}}</b></td>
                </tr>
                @foreach ($bank->units as $j => $unit)
                    @foreach ($unit->files as $k => $file)
                    <tr>
                        @if ($k == 0)
                        <td rowspan="{{collect($unit->files)->count() > 0 ? collect($unit->files)->count() : 1}}"  style="text-align:center;border: 1px solid #000;">{{ $unit->unit_name }}</td>
                        <td style="text-align:center;border: 1px solid #000;">{{ $file->fno }}</td>
                        <td style="text-align:center;border: 1px solid #000;">{{ $file->byr }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->btb_opened }}</td>
                        <td style="text-align:center;border: 1px solid #000;">{{ $file->btb_percentage }}%</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->ex_percentage }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->bills_paid }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->bills_due }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->accp_due }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->btb_due }}</td>
                        <td style="text-align:right;border: 1px solid #000;background: #d6f5b0;">{{ $file->total_lib }}</td>

                        <td style="text-align:right;border: 1px solid #000;">{{ $file->exp_order_value }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->export_done }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->export_realize }}</td>
                        {{-- <td style="text-align:right;border: 1px solid #000;">{{ $file->exp_percentage) }}%</td> --}}
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->sfp }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->xbd }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->xf }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->dm }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->exp_s_ship }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->export_due }}</td>
                        <td style="text-align:right;border: 1px solid #000;background: #d6f5b0;">{{ $file->total_receivable }}</td>

                        <td style="text-align:right;border: 1px solid #000; background: #ffcb6c;">{{ $file->psf }}</td>
                        <td style="text-align:right;border: 1px solid #000; background: #ffc1d5;">{{ $file->others_withdraw }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->dad_balance }}</td>
                        <td style="text-align:right;border: 1px solid #000;background: #a6c5ff;">{{ $file->total_fund }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->net_position }}</td>
                        <td style="text-align:center;border: 1px solid #000;">{{ $file->reconciled_btb }}%</td>
                        <td style="text-align:center;border: 1px solid #000;">{{ $file->lsd }}</td>
                        @else
                        <td style="text-align:center;border: 1px solid #000;">{{ $file->fno }}</td>
                        <td style="text-align:center;border: 1px solid #000;">{{ $file->byr }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->btb_opened }}</td>
                        <td style="text-align:center;border: 1px solid #000;">{{ $file->btb_percentage }}%</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->ex_percentage }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->bills_paid }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->bills_due }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->accp_due }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->btb_due }}</td>
                        <td style="text-align:right;border: 1px solid #000;background: #d6f5b0;">{{ $file->total_lib }}</td>

                        <td style="text-align:right;border: 1px solid #000;">{{ $file->exp_order_value }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->export_done }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->export_realize }}</td>
                        {{-- <td style="text-align:right;border: 1px solid #000;">{{ $file->exp_percentage) }}%</td> --}}
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->sfp }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->xbd }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->xf }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->dm }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->exp_s_ship }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->export_due }}</td>
                        <td style="text-align:right;border: 1px solid #000;background: #d6f5b0;">{{ $file->total_receivable }}</td>

                        <td style="text-align:right;border: 1px solid #000; background: #ffcb6c;">{{ $file->psf }}</td>
                        <td style="text-align:right;border: 1px solid #000; background: #ffc1d5;">{{ $file->others_withdraw }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->dad_balance }}</td>
                        <td style="text-align:right;border: 1px solid #000;background: #a6c5ff;">{{ $file->total_fund }}</td>
                        <td style="text-align:right;border: 1px solid #000;">{{ $file->net_position }}</td>
                        <td style="text-align:center;border: 1px solid #000;">{{ $file->reconciled_btb }}%</td>
                        <td style="text-align:center;border: 1px solid #000;">{{ $file->lsd }}</td>
                        @endif
                    </tr>
                    @endforeach
                    <tr>
                        <td colspan="3" style="border: 1px solid #000;"><b>{{ $unit->unit_name }} UNIT TOTAL</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->unit_total_btb_opened }}</b></td>
                        <td style="border: 1px solid #000;"></td>
                        <td style="border: 1px solid #000;"></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->unit_total_bills_paid }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->unit_total_bills_due }}</b></td>

                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->unit_total_accp_due }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->unit_total_btb_due }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;background: #d6f5b0;"><b>{{ $unit->unit_total_lib }}</b></td>

                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->unit_total_exp_order_value }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->unit_total_export_done }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->unit_total_export_realize }}</b></td>

                        <!-- <td></td> -->
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->unit_total_sfp }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->unit_total_xbd }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->unit_total_xf }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->unit_total_dm }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->unit_total_exp_s_ship }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->unit_total_export_due }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;background: #d6f5b0;"><b>{{ $unit->unit_total_receivable }}</b></td>

                        <td style="text-align:right;border: 1px solid #000; background: #ffcb6c;"><b>{{ $unit->unit_total_psf }}</b></td>
                        <td style="text-align:right;border: 1px solid #000; background: #ffc1d5;"><b>{{ $unit->unit_total_others_withdraw }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->unit_total_dad_balance }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;background: #a6c5ff;"><b>{{ $unit->unit_total_total_fund }}</b></td>
                        <td style="text-align:right;border: 1px solid #000;"><b>{{ $unit->unit_total_net_position }}</b></td>
                        <td style="border: 1px solid #000;"></td>
                        <td style="border: 1px solid #000;"></td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="3" style="border: 1px solid #000;"><b>{{$bank->name}} BANK TOTAL</b></td>
                    <td style="border: 1px solid #000;text-align:right;"><b>{{ $bank->bank_total_btb_opened }}</b></td>
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;text-align:right;"><b>{{ $bank->bank_total_bills_paid }}</b></td>
                    <td style="border: 1px solid #000;text-align:right;"><b>{{ $bank->bank_total_bills_due }}</b></td>

                    <td style="border: 1px solid #000;text-align:right;"><b>{{ $bank->bank_total_accp_due }}</b></td>
                    <td style="border: 1px solid #000;text-align:right;"><b>{{ $bank->bank_total_btb_due }}</b></td>
                    <td style="text-align:right;border: 1px solid #000;background: #d6f5b0;"><b>{{ $bank->bank_total_lib }}</b></td>

                    <td style="border: 1px solid #000;text-align:right;"><b>{{ $bank->bank_total_exp_order_value }}</b></td>
                    <td style="border: 1px solid #000;text-align:right;"><b>{{ $bank->bank_total_export_done }}</b></td>
                    <td style="border: 1px solid #000;text-align:right;"><b>{{ $bank->bank_total_export_realize }}</b></td>

                    <!-- <td style="border: 1px solid #000;"></td> -->
                    <td style="border: 1px solid #000;text-align:right;"><b>{{ $bank->bank_total_sfp }}</b></td>
                    <td style="border: 1px solid #000;text-align:right;"><b>{{ $bank->bank_total_xbd }}</b></td>
                    <td style="border: 1px solid #000;text-align:right;"><b>{{ $bank->bank_total_xf }}</b></td>
                    <td style="border: 1px solid #000;text-align:right;"><b>{{ $bank->bank_total_dm }}</b></td>
                    <td style="border: 1px solid #000;text-align:right;"><b>{{ $bank->bank_total_exp_s_ship }}</b></td>
                    <td style="border: 1px solid #000;text-align:right;"><b>{{ $bank->bank_total_export_due }}</b></td>
                    <td style="text-align:right;border: 1px solid #000;background: #d6f5b0;"><b>{{$bank->bank_total_receivable}}</b></td>

                    <td style="text-align:right;border: 1px solid #000; background: #ffcb6c;"><b>{{ $bank->bank_total_psf }}</b></td>
                    <td style="text-align:right;border: 1px solid #000; background: #ffc1d5;"><b>{{ $bank->bank_total_others_withdraw }}</b></td>
                    <td style="border: 1px solid #000;text-align:right;"><b>{{ $bank->bank_total_dad_balance }}</b></td>
                    <td style="background: #a6c5ffborder: 1px solid #000;;text-align:right;"><b>{{ $bank->bank_total_total_fund }}</b></td>
                    <td style="border: 1px solid #000;text-align:right;"><b>{{ $bank->bank_total_net_position }}</b></td>
                    <td style="border: 1px solid #000;"></td>
                    <td style="border: 1px solid #000;"></td>
                </tr>
                <tr>
                    <td colspan="27" style="border: 1px solid #000;height:25px;"></td>
                </tr>
            @endforeach
            <tr>
                <td colspan="3" style="border: 1px solid #000;"><b>GRAND TOTAL</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_btb_opened }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"></td>
                <td style="text-align:right;border: 1px solid #000;"></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_bills_paid }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_bills_due }}</b></td>

                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_accp_due }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_btb_due }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_lib }}</b></td>

                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_exp_order_value }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_export_done }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_export_realize }}</b></td>

                <!-- <td style="text-align:right;border: 1px solid #000;"></td> -->
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_sfp }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_xbd }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_xf }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_dm }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_exp_s_ship }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_export_due }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{$data->grand_total_receivable}}</b></td>

                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_psf }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_others_withdraw }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_dad_balance }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_total_fund }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data->grand_total_net_position }}</b></td>
                <td style="border: 1px solid #000;"></td>
                <td style="border: 1px solid #000;"></td>
            </tr>
        @endif
    </tbody>
</table>

@elseif ($input['report_type'] == 'overdue_monitoring')
<table class="table table-bordered">
    <tbody>
        <tr>
            <td colspan="12" style="margin:4px 10px; font-weight: bold; text-align: center;font-size:15px;"><b>Overdue Monitoring Report</b></td>
        </tr>
        <tr>
            <td colspan="6"><b>Run Time: </b> {{ date('l, F d Y').' '.date('h:i A') }}</td>
            <td colspan="6" style="text-align: right;color:red;"><b style="color:red;">Jennyfer Bankruptcy:  ${{$data['jnf_invoice_value']}} Overdue</b></td>
        </tr>

        <tr>
            <th style="text-align: center;border: 1px solid #000;"><b>SL.</b></th>
            <th style="text-align: center;border: 1px solid #000;"><b>Buyer</b></th>
            <th style="text-align: center;border: 1px solid #000;"><b>Bank</b></th>
            <th style="text-align: center;border: 1px solid #000;"><b>File No.</b></th>
            <th style="text-align: center;border: 1px solid #000;"><b>Invoice No.</b></th>
            <th style="text-align: center;border: 1px solid #000;"><b>Invoice Date</b></th>
            <th style="text-align: center;border: 1px solid #000;"><b>Order No.</b></th>
            <th style="text-align: center;border: 1px solid #000;"><b>PO No.</b></th>
            <th style="text-align: center;border: 1px solid #000;"><b>BL Date</b></th>
            <th style="text-align: center;border: 1px solid #000;"><b>Expected Receive Date</b></th>
            <th style="text-align: center;border: 1px solid #000;"><b>Overdue Days</b></th>
            <th style="text-align: center;border: 1px solid #000;"><b>Value</b></th>
        </tr>

        @if (count($data['master_data']) > 0)
            @foreach ($data['master_data'] as $i => $po)
            <tr>
                <td style="border: 1px solid #000;text-align: center;">{{ $i+1 }}</td>
                <td style="border: 1px solid #000;text-align: center;">{{ $po->byr }}</td>
                <td style="border: 1px solid #000;text-align: center;">{{ $po->bnk }}</td>
                <td style="border: 1px solid #000;text-align: center;">{{ $po->fno }}</td>
                <td style="border: 1px solid #000;text-align: left;">{{ $po->invno }}</td>
                <td style="border: 1px solid #000;text-align: center;">{{ $po->invdt }}</td>
                <td style="border: 1px solid #000;">{{ $po->mbm_order }}</td>
                <td style="border: 1px solid #000;">{{ $po->po_no }}</td>
                <td style="border: 1px solid #000;text-align: center;">{{ $po->bl_date }}</td>
                <td style="border: 1px solid #000;text-align: center;">{{ $po->expected_dt }}</td>
                <td style="border: 1px solid #000;text-align: center;{{$po->overdue_days > 15 ? 'color:red;' : ''}}">{{ $po->overdue_days }}</td>
                <td style="border: 1px solid #000;text-align: right;">{{ $po->po_value }}</td>
            </tr>
            @endforeach
            <tr class="bg-primary text-white">
                <th colspan="11" style="border: 1px solid #000;text-align: right;"><b>Total PO Value</b></th>
                <th style="border: 1px solid #000;text-align: right;"><b>{{$data['po_value']}}</b></th>
            </tr>
            <tr class="bg-primary text-white">
                <th colspan="11" style="border: 1px solid #000;text-align: right;"><b>Total Invoice Value</b></th>
                <th style="border: 1px solid #000;text-align: right;"><b>{{$data['invoice_value']}}</b></th>
            </tr>
            <tr class="bg-primary text-white">
                <th colspan="11" style="border: 1px solid #000;text-align: right;"><b>Total Difference</b></th>
                <th style="border: 1px solid #000;text-align: right;"><b>{{$data['diff_value']}}</b></th>
            </tr>
        @endif
    </tbody>
</table>

@elseif ($input['report_type'] == 'cash_incentive_monitoring')
<table class="table table-bordered">
    <tbody>
        <tr>
            <td colspan="16" style="margin:4px 10px; font-weight: bold; text-align: center;font-size:15px;"><b>Cash Incentive Monitoring Report</b></td>
        </tr>
        <tr>
            <td colspan="16"><b>Run Time: </b> {{ date('l, F d Y').' '.date('h:i A') }}</td>
        </tr>
        <tr>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>FILE</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>BANK</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>BUYER</b></td>
            <td style="text-align:center;border: 1px solid #000;" colspan="2"><b>AVAILABLE INVOICE</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>RECEIVED<br> AMOUNT</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>FREIGHT<br> CHARGE</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>INSURANCE<br> CHARGE</b></td>
            <td style="text-align:center;border: 1px solid #000;" colspan="3"><b>INCENTIVE AMOUNT</b></td>
            <td style="text-align:center;border: 1px solid #000;" colspan="2"><b>MISSED INVOICE</b></td>
            <td style="text-align:center;border: 1px solid #000;" colspan="2"><b>APPLIED INVOICE</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>APPLIED<br> INCENTIVE VALUE</b></td>
        </tr>
        <tr>
            <td style="text-align:center;border: 1px solid #000;"><b>1%</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>4%</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>1%</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>4%</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>TOTAL</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>1%</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>4%</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>1%</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>4%</b></td>
        </tr>
        @if (count($data['incentives']) > 0)
            @foreach ($data['incentives'] as $i => $file)
            <tr>
                <td style="text-align:center;border: 1px solid #000;">{{ $file->file_no }}</td>
                <td style="text-align:center;border: 1px solid #000;">{{ $file->bank }}</td>
                <td style="text-align:center;border: 1px solid #000;">{{ $file->buyer }}</td>
                <td style="text-align:center;border: 1px solid #000;background: beige;">{{ $file->total_one_percent_invoices }}</td>
                <td style="text-align:center;border: 1px solid #000;background: beige;">{{ $file->total_four_percent_invoices }}</td>
                <td style="text-align:right;border: 1px solid #000;background: beige;">${{ $file->total_rim_value }}</td>
                <td style="text-align:right;border: 1px solid #000;background: beige;">${{ $file->total_freight_value }}</td>
                <td style="text-align:right;border: 1px solid #000;background: beige;">${{ $file->total_insurance_value }}</td>
                <td style="text-align:right;border: 1px solid #000;background: beige;">${{ $file->total_one_percent_incentive_value }}</td>
                <td style="text-align:right;border: 1px solid #000;background: beige;">${{ $file->total_four_percent_incentive_value }}</td>
                <td style="text-align:right;border: 1px solid #000;background: beige;">${{ $file->total_incentive_value }}</td>
                <td style="text-align:center;border: 1px solid #000;background: #ffc1d3;">{{ $file->one_percent_missed_invoices }}</td>
                <td style="text-align:center;border: 1px solid #000;background: #ffc1d3;">{{ $file->four_percent_missed_invoices }}</td>
                <td style="text-align:right;border: 1px solid #000;background: #d3ffd3;">{{ $file->one_percent_applied_invoices }}</td>
                <td style="text-align:right;border: 1px solid #000;background: #d3ffd3;">{{ $file->four_percent_applied_invoices }}</td>
                <td style="text-align:right;border: 1px solid #000;background: #d3ffd3;">${{ $file->applied_incentive_value }}</td>
            </tr>


            @endforeach
            <tr class="sticky-footer">
                <td style="text-align:left;border: 1px solid #000;" colspan="3"><b>Total</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>{{ $data['total_one_percent_invoices'] }}</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>{{ $data['total_four_percent_invoices'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['total_rim_value'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['total_freight_value'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['total_insurance_value'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['total_one_percent_incentive_value'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['total_four_percent_incentive_value'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['total_incentive_value'] }}</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>{{ $data['one_percent_missed_invoices'] }}</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>{{ $data['four_percent_missed_invoices'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data['one_percent_applied_invoices'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>{{ $data['four_percent_applied_invoices'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['applied_incentive_value'] }}</b></td>
            </tr>
        @endif


        <tr><td style="text-align: center;height:30px;" colspan="8"></td></tr>
        <tr>
            <td colspan="8" style="margin:4px 10px; font-weight: bold; text-align: center;font-size:15px;"><b>WIP (Applicable To Submit)</b></td>
        </tr>
        <tr>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>FILE</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>BANK</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>BUYER</b></td>
            <td style="text-align:center;border: 1px solid #000;" colspan="2"><b>AVAILABLE INVOICE</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>INVOICE AMOUNT</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>RECEIVED AMOUNT</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>INCENTIVE AMOUNT</b></td>
        </tr>
        <tr>
            <td class="bg-primary sticky-head2" style="text-align:center;border: 1px solid #000;"><b>1%</b></td>
            <td class="bg-primary sticky-head2" style="text-align:center;border: 1px solid #000;"><b>4%</b></td>
        </tr>
        @if (count($data['wip_incentives']) > 0)
            @foreach ($data['wip_incentives'] as $i => $file)
            <tr>
                <td style="text-align:center;border: 1px solid #000;">{{ $file->file_no }}</td>
                <td style="text-align:center;border: 1px solid #000;">{{ $file->bank }}</td>
                <td style="text-align:center;border: 1px solid #000;">{{ $file->buyer }}</td>
                <td style="text-align:center;border: 1px solid #000;">{{ $file->one_percent_remaining_invoices }}</td>
                <td style="text-align:center;border: 1px solid #000;">{{ $file->four_percent_remaining_invoices }}</td>
                <td style="text-align:right;border: 1px solid #000;">${{ $file->total_remaining_invoice_value }}</td>
                <td style="text-align:right;border: 1px solid #000;">${{ $file->total_remaining_rim_value }}</td>
                <td style="text-align:right;border: 1px solid #000;">${{ $file->total_remaining_incentive_value }}</td>
            </tr>


            @endforeach
            <tr class="sticky-footer">
                <td style="text-align:left;border: 1px solid #000;" colspan="3"><b>Total</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>{{ $data['one_percent_remaining_invoices'] }}</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>{{ $data['four_percent_remaining_invoices'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['total_remaining_invoice_value'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['total_remaining_rim_value'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['total_remaining_incentive_value'] }}</b></td>
            </tr>
        @else
        <tr><td style="text-align: center;border: 1px solid #000;" colspan="8">No Data Found</td></tr>
        @endif

        <tr><td style="text-align: center;height:30px;" colspan="8"></td></tr>
        <tr>
            <td colspan="8" style="margin:4px 10px; font-weight: bold; text-align: center;font-size:15px;"><b>Submitted To Lean Bank</b></td>
        </tr>
        <tr>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>FILE</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>BANK</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>BUYER</b></td>
            <td style="text-align:center;border: 1px solid #000;" colspan="2"><b>INVOICE</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>INVOICE AMOUNT</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>RECEIVED AMOUNT</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>INCENTIVE AMOUNT</b></td>
        </tr>
        <tr>
            <td style="text-align:center;border: 1px solid #000;"><b>1%</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>4%</b></td>
        </tr>
        @if (count($data['bs_incentives']) > 0)
            @foreach ($data['bs_incentives'] as $i => $file)
            <tr>
                <td style="text-align:center;border: 1px solid #000;">{{ $file->file_no }}</td>
                <td style="text-align:center;border: 1px solid #000;">{{ $file->bank }}</td>
                <td style="text-align:center;border: 1px solid #000;">{{ $file->buyer }}</td>
                <td style="text-align:center;border: 1px solid #000;">{{ $file->bs_one_percent_applied_invoices }}</td>
                <td style="text-align:center;border: 1px solid #000;">{{ $file->bs_four_percent_applied_invoices }}</td>
                <td style="text-align:right;border: 1px solid #000;">${{ $file->bs_total_invoice_value }}</td>
                <td style="text-align:right;border: 1px solid #000;">${{ $file->bs_total_rim_value }}</td>
                <td style="text-align:right;border: 1px solid #000;">${{ $file->bs_total_incentive_value }}</td>
            </tr>
            @endforeach
            <tr class="sticky-footer">
                <td style="text-align:left;border: 1px solid #000;" colspan="3"><b>Total</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>{{ $data['bs_one_percent_applied_invoices'] }}</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>{{ $data['bs_four_percent_applied_invoices'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['bs_total_invoice_value'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['bs_total_rim_value'] }}</b></td>
                <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['bs_total_incentive_value'] }}</b></td>
            </tr>
        @else
        <tr><td style="text-align: center;border: 1px solid #000;" colspan="8">No Data Found</td></tr>
        @endif

        <tr><td style="text-align: center;height:30px;" colspan="8"></td></tr>
        <tr>
            <td colspan="8" style="margin:4px 10px; font-weight: bold; text-align: center;font-size:15px;"><b>Submitted To Audit</b></td>
        </tr>
        <tr>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>FILE</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>BANK</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>BUYER</b></td>
            <td style="text-align:center;border: 1px solid #000;" colspan="2"><b>INVOICE</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>INVOICE AMOUNT</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>RECEIVED AMOUNT</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>INCENTIVE AMOUNT</b></td>
        </tr>
        <tr>
            <td style="text-align:center;border: 1px solid #000;"><b>1%</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>4%</b></td>
        </tr>
        @if (count($data['as_incentives']) > 0)
        @foreach ($data['as_incentives'] as $i => $file)
        <tr>
            <td style="text-align:center;border: 1px solid #000;">{{ $file->file_no }}</td>
            <td style="text-align:center;border: 1px solid #000;">{{ $file->bank }}</td>
            <td style="text-align:center;border: 1px solid #000;">{{ $file->buyer }}</td>
            <td style="text-align:center;border: 1px solid #000;">{{ $file->as_one_percent_applied_invoices }}</td>
            <td style="text-align:center;border: 1px solid #000;">{{ $file->as_four_percent_applied_invoices }}</td>
            <td style="text-align:right;border: 1px solid #000;">${{ $file->as_total_invoice_value }}</td>
            <td style="text-align:right;border: 1px solid #000;">${{ $file->as_total_rim_value }}</td>
            <td style="text-align:right;border: 1px solid #000;">${{ $file->as_total_incentive_value }}</td>
        </tr>


        @endforeach
        <tr class="sticky-footer">
            <td style="text-align:left;border: 1px solid #000;" colspan="3"><b>Total</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>{{ $data['as_one_percent_applied_invoices'] }}</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>{{ $data['as_four_percent_applied_invoices'] }}</b></td>
            <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['as_total_invoice_value'] }}</b></td>
            <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['as_total_rim_value'] }}</b></td>
            <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['as_total_incentive_value'] }}</b></td>
        </tr>
        @else
        <tr><td style="text-align: center;border: 1px solid #000;" colspan="8">No Data Found</td></tr>
        @endif
        <tr><td style="text-align: center;height:30px;" colspan="8"></td></tr>
        <tr>
            <td colspan="8" style="margin:4px 10px; font-weight: bold; text-align: center;font-size:15px;"><b> Submitted To Bangladesh Bank</b></td>
        </tr>
        <tr>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>FILE</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>BANK</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>BUYER</b></td>
            <td style="text-align:center;border: 1px solid #000;" colspan="2"><b>INVOICE</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>INVOICE AMOUNT</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>RECEIVED AMOUNT</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>INCENTIVE AMOUNT</b></td>
        </tr>
        <tr>
            <td style="text-align:center;border: 1px solid #000;"><b>1%</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>4%</b></td>
        </tr>
        @if (count($data['bbs_incentives']) > 0)
        @foreach ($data['bbs_incentives'] as $i => $file)
        <tr>
            <td style="text-align:center;border: 1px solid #000;">{{ $file->file_no }}</td>
            <td style="text-align:center;border: 1px solid #000;">{{ $file->bank }}</td>
            <td style="text-align:center;border: 1px solid #000;">{{ $file->buyer }}</td>
            <td style="text-align:center;border: 1px solid #000;">{{ $file->bbs_one_percent_applied_invoices }}</td>
            <td style="text-align:center;border: 1px solid #000;">{{ $file->bbs_four_percent_applied_invoices }}</td>
            <td style="text-align:right;border: 1px solid #000;">${{ $file->bbs_total_invoice_value }}</td>
            <td style="text-align:right;border: 1px solid #000;">${{ $file->bbs_total_rim_value }}</td>
            <td style="text-align:right;border: 1px solid #000;">${{ $file->bbs_total_incentive_value }}</td>
        </tr>
        @endforeach
        <tr class="sticky-footer">
            <td style="text-align:left;border: 1px solid #000;" colspan="3"><b>Total</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>{{ $data['bbs_one_percent_applied_invoices'] }}</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>{{ $data['bbs_four_percent_applied_invoices'] }}</b></td>
            <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['bbs_total_invoice_value'] }}</b></td>
            <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['bbs_total_rim_value'] }}</b></td>
            <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['bbs_total_incentive_value'] }}</b></td>
        </tr>
        @else
        <tr><td style="text-align: center;border: 1px solid #000;" colspan="8">No Data Found</td></tr>
        @endif

        <tr><td style="text-align: center;height:30px;" colspan="8"></td></tr>
        <tr>
            <td colspan="8" style="margin:4px 10px; font-weight: bold; text-align: center;font-size:15px;"><b>Cash Received</b></td>
        </tr>
        <tr>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>FILE</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>BANK</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>BUYER</b></td>
            <td style="text-align:center;border: 1px solid #000;" colspan="2"><b>INVOICE</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>INVOICE AMOUNT</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>RECEIVED AMOUNT</b></td>
            <td rowspan="2" style="text-align:center;border: 1px solid #000;"><b>INCENTIVE AMOUNT</b></td>
        </tr>
        <tr>
            <td style="text-align:center;border: 1px solid #000;"><b>1%</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>4%</b></td>
        </tr>
        @if (count($data['crs_incentives']) > 0)
        @foreach ($data['crs_incentives'] as $i => $file)
        <tr>
            <td style="text-align:center;border: 1px solid #000;">{{ $file->file_no }}</td>
            <td style="text-align:center;border: 1px solid #000;">{{ $file->bank }}</td>
            <td style="text-align:center;border: 1px solid #000;">{{ $file->buyer }}</td>
            <td style="text-align:center;border: 1px solid #000;">{{ $file->crs_one_percent_applied_invoices }}</td>
            <td style="text-align:center;border: 1px solid #000;">{{ $file->crs_four_percent_applied_invoices }}</td>
            <td style="text-align:right;border: 1px solid #000;">${{ $file->crs_total_invoice_value }}</td>
            <td style="text-align:right;border: 1px solid #000;">${{ $file->crs_total_rim_value }}</td>
            <td style="text-align:right;border: 1px solid #000;">${{ $file->crs_total_incentive_value }}</td>
        </tr>


        @endforeach
        <tr class="sticky-footer">
            <td style="text-align:left;border: 1px solid #000;" colspan="3"><b>Total</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>{{ $data['crs_one_percent_applied_invoices'] }}</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>{{ $data['crs_four_percent_applied_invoices'] }}</b></td>
            <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['crs_total_invoice_value'] }}</b></td>
            <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['crs_total_rim_value'] }}</b></td>
            <td style="text-align:right;border: 1px solid #000;"><b>${{ $data['crs_total_incentive_value'] }}</b></td>
        </tr>
        @else
        <tr><td style="text-align: center;border: 1px solid #000;" colspan="8">No Data Found</td></tr>
        @endif
    </tbody>
</table>

@elseif ($input['report_type'] == 'monthly_plan')
<table class="table table-bordered">
    <tbody>
        <tr>
            <td colspan="10" style="margin:4px 10px; font-weight: bold; text-align: center;font-size:15px;"><b>{{  'Monthly Plan Report' }}</b></td>
        </tr>
        @if ($input['report_type'] == 'monthly_plan')
        <tr>
            <td colspan="4"><b>Run Time: </b> {{ $data['run_time'] }}</td>
            <td colspan="3" style="text-align:right;"><b>{{ $data['from_month'] }} Total Value:</b> ${{ number_format($data['from_month_value'],2,'.',',') }}</td>
            <td colspan="3" style="text-align:right;"><b>After {{ $data['from_month'] }} Total Value:</b> ${{ number_format($data['next_month_value'],2,'.',',') }}</td>
        </tr>
        @else
        <tr>
            <td colspan="10"><b>Run Time: </b> {{ $data['run_time'] }}</td>
        </tr>
        @endif


        <tr>
            <td style="text-align:center;border: 1px solid #000;"><b>UNIT</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>BUYER</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>ORDER NO</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>PO NO</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>COUNTRY</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>QTY</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>PRICE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>VALUE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>EX-FTY DATE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>EXPECTED DATE</b></td>
        </tr>


        @if (count($data['master_data']) > 0)
            @foreach ($data['master_data'] as $i => $po)
            <tr>
                <td style="border: 1px solid #000;text-align: center;">{{ $po->unit }}</td>
                <td style="border: 1px solid #000;text-align: center;">{{ $po->buyer }}</td>
                <td style="border: 1px solid #000;text-align: center;">{{ $po->order_code }}</td>
                <td style='border: 1px solid #000;text-align: center;mso-number-format:\"\\@\";'>{{ $po->po_no }}</td>
                <td style="border: 1px solid #000;text-align: center;">{{ $po->cnt_name }}</td>
                <td style="border: 1px solid #000;text-align: center;">{{ $po->po_qty }}</td>
                <td style="border: 1px solid #000;text-align:right;">{{ $po->selling_fob }}</td>
                <td style="border: 1px solid #000;text-align:right;">{{ $po->value }}</td>
                <td style="border: 1px solid #000;text-align: center;">{{ $po->po_ex_fty }}</td>
                <td style="border: 1px solid #000;text-align: center;">{{ $po->expected_dt }}</td>
            @endforeach
            <tr class="bg-primary text-white">
                <th colspan="5" style="border: 1px solid #000;text-align: right;"><b>Total</b></th>
                <th style="border: 1px solid #000;text-align: center;"><b>{{$data['total_qty']}}</b></th>
                <th style="border: 1px solid #000;text-align: right;"></th>
                <th style="border: 1px solid #000;text-align: right;"><b>{{$data['total_value']}}</b></th>
                <th colspan="2" style="border: 1px solid #000;text-align: right;"></th>
            </tr>

        @endif
    </tbody>
</table>
@elseif ($input['report_type'] == 'monthly_receivable_as_per_plan')
<table class="table table-bordered">
    <tbody>
        <tr>
            <td colspan="24" style="margin:4px 10px; font-weight: bold; text-align: center;font-size:15px;"><b>{{  'Monthly Receivable As Per Plan'}}</b></td>
        </tr>
        @foreach($data['po_confirm_data'] as $key => $mData)
            <tr>
                <td colspan="24" style="margin:4px 10px; font-weight: bold; text-align: left;font-size:13px;"><b>{{  $key }} Stage Details</b></td>
            </tr>
            <tr>
                <td style="text-align:center;border: 1px solid #000;"><b>UNIT</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>BUYER</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>BANK</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>FILE NO</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>AS UNIT</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>CONTRACT NO</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>ORDER NO</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>PO NO</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>COUNTRY</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>PO QTY</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>Inv QTY</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>Short Qty</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>Excess  Qty</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>PRICE</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>VALUE</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>PO EX-FTY DATE</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>ACT. EX-FTY DATE</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>EXPECTED DATE</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>BL DATE</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>RDT</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>INVOICE NO.</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>BUYER AGEING</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>PO STATUS</b></td>
                <td style="text-align:center;border: 1px solid #000;"><b>STATUS</b></td>
            </tr>
            @if (count($mData) > 0)
                @foreach ($mData['data'] as $i => $po)
                <tr style="background: {{$po->bg}};">
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">{{ $po->unit }}</td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">{{ $po->buyer }}</td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">{{ $po->bank }}</td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">{{ $po->file_no }}</td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">{{ $po->file_unit }}</td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">{{ $po->contract_no }}</td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">{{ $po->order_code }}</td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">{{ $po->po_no }}</td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">{{ $po->cnt_name }}</td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">{{ $po->actual_po_qty }}</td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">{{ $po->po_qty }}</td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">
                        {{ ($po->actual_po_qty - $po->po_qty) > 0?($po->actual_po_qty - $po->po_qty):0 }}
                    </td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">
                        {{ ($po->po_qty - $po->actual_po_qty) > 0?($po->po_qty - $po->actual_po_qty):0 }}
                    </td>
                    <td style="border: 1px solid #000;text-align:right;background: {{$po->bg}};">{{ $po->selling_fob }}</td>
                    <td style="border: 1px solid #000;text-align:right;background: {{$po->bg}};">{{ $po->value }}</td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">{{ $po->po_ex_fty }}</td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">{{ $po->invoice_ex_fty }}</td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">{{ $po->expected_dt }}</td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">{{ $po->bl_date }}</td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">{{ $po->rdt }}</td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">{{ $po->invoice_no }}</td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">{{ $po->buyer_ageing }}</td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">
                        {{ $po->po_month_status }}
                        @if(($po->actual_po_qty - $po->po_qty) > 0)
                            Short
                        @elseif(($po->po_qty - $po->actual_po_qty) > 0)
                            Excess
                        @endif
                    </td>
                    <td style="border: 1px solid #000;text-align: center;background: {{$po->bg}};">{{ $po->status }}</td>
                @endforeach
                <tr class="bg-primary text-white">
                    <th colspan="9" style="border: 1px solid #000;text-align: right;"><b>Total</b></th>
                    <th style="border: 1px solid #000;text-align: center;"><b>{{$mData['total_qty']}}</b></th>
                    <th colspan="4" style="border: 1px solid #000;text-align: right;"></th>
                    <th style="border: 1px solid #000;text-align: right;"><b>{{$mData['total_value']}}</b></th>
                    <th colspan="8" style="border: 1px solid #000;text-align: right;"></th>
                </tr>

            @endif
        @endforeach
    </tbody>
</table>
@elseif ($input['report_type'] == 'receivable_vs_shipped')
<table class="table table-bordered">
    <tbody>
        <tr>
            <td colspan="16" style="margin:4px 10px; font-weight: bold; text-align: center;font-size:15px;"><b>Receivable VS Shipped</b></td>
        </tr>
        <tr>
            <td colspan="16"><b>Run Time: </b> {{ $data['run_time'] }}</td>
        </tr>

        <tr>
            <td style="text-align:center;border: 1px solid #000;"><b>UNIT</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>BANK</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>BUYER</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>ORDER NO</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>PO NO</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>COUNTRY</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>QTY</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>PRICE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>VALUE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>PO EX-FTY DATE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>PO EXPECTED DATE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>INVOICE NO</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>SHIPPED QTY</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>SHIPPED VALUE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>EXPECTED DATE</b></td>
            <td style="text-align:center;border: 1px solid #000;"><b>STAGE</b></td>
        </tr>


        @if (count($data['master_data']) > 0)
            @foreach ($data['master_data'] as $i => $po)
                @foreach ($po->invoice_list as $j => $inv)
                    @if ($j == 0)
                    <tr>
                        <td rowspan="{{$po->rows}}" style="border: 1px solid #000;text-align: center;">{{ $po->unit }}</td>
                        <td rowspan="{{$po->rows}}" style="border: 1px solid #000;text-align: center;">{{ $po->bank }}</td>
                        <td rowspan="{{$po->rows}}" style="border: 1px solid #000;text-align: center;">{{ $po->buyer }}</td>
                        <td rowspan="{{$po->rows}}" style="border: 1px solid #000;text-align: center;">{{ $po->order_code }}</td>
                        <td rowspan="{{$po->rows}}" style="border: 1px solid #000;text-align: left;">{{ $po->po_no }}</td>
                        <td rowspan="{{$po->rows}}" style="border: 1px solid #000;text-align: center;">{{ $po->cnt_name }}</td>
                        <td rowspan="{{$po->rows}}" style="border: 1px solid #000;text-align: center;">{{ $po->po_qty }}</td>
                        <td rowspan="{{$po->rows}}" style="border: 1px solid #000;text-align: right;">{{ $po->selling_fob }}</td>
                        <td rowspan="{{$po->rows}}" style="border: 1px solid #000;text-align: right;">{{ $po->value }}</td>
                        <td rowspan="{{$po->rows}}" style="border: 1px solid #000;text-align: center;">{{ $po->po_ex_fty }}</td>
                        <td rowspan="{{$po->rows}}" style="border: 1px solid #000;text-align: center;">{{ $po->expected_dt }}</td>
                        <td style="border: 1px solid #000;text-align: center;">{{ $inv->inv_no }}</td>
                        <td style="border: 1px solid #000;text-align: center;">{{ $inv->inv_qty }}</td>
                        <td style="border: 1px solid #000;text-align: right;">{{ $inv->inv_value }}</td>
                        <td style="border: 1px solid #000;text-align: center;">{{ $inv->inv_exfty ? $inv->inv_exfty : 'X' }}</td>
                        <td style="border: 1px solid #000;text-align: center;">{{ $inv->stage ? $inv->stage : 'X' }}</td>
                    </tr>
                    @else
                    <tr>
                        <td style="border: 1px solid #000;text-align: center;">{{ $inv->inv_no }}</td>
                        <td style="border: 1px solid #000;text-align: center;">{{ $inv->inv_qty }}</td>
                        <td style="border: 1px solid #000;text-align: right;">{{ $inv->inv_value }}</td>
                        <td style="border: 1px solid #000;text-align: center;">{{ $inv->inv_exfty ? $inv->inv_exfty : 'X' }}</td>
                        <td style="border: 1px solid #000;text-align: center;">{{ $inv->stage ? $inv->stage : 'X' }}</td>
                    </tr>
                    @endif
                @endforeach

            @endforeach
            <tr class="bg-primary text-white">
                <th colspan="6" style="border: 1px solid #000;text-align: right;"><b>Total</b></th>
                <th style="border: 1px solid #000;text-align: center;"><b>{{$data['total_qty']}}</b></th>
                <th style="border: 1px solid #000;text-align: right;"></th>
                <th style="border: 1px solid #000;text-align: right;"><b>{{$data['total_value']}}</b></th>
                <th colspan="3" style="border: 1px solid #000;text-align: right;"></th>
                <th style="border: 1px solid #000;text-align: center;"><b>{{$data['shipped_qty']}}</b></th>
                <th style="border: 1px solid #000;text-align: right;"><b>{{$data['shipped_value']}}</b></th>
                <th style="border: 1px solid #000;text-align: right;" colspan="2"></th>
            </tr>

        @endif
    </tbody>
</table>
@endif
