<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">

                    <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
                        <tr>
                            <td colspan="8" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;"> {{ ucwords(str_replace('_',' ',$input['report_type'])).' Report' }} </h4> </td>
                        </tr>
                        <tr>
                            <td colspan="8" style="margin:4px 10px; font-weight: bold; text-align: center; "><h6 style="text-transform: capitalize;"> Date : {{$data->start_month.' To '.$data->end_month}} </h6> </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size:14px; text-align: center;">
                        <tr>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>Month</b></th>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>Planed EXF Qty</b></th>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>FOB Value</b></th>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>Expected Payment Received Amount</b></th>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>B2B Liability</b></th>
                            @if (auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole(['Commercial Admin']))
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>Oracle B2B Liability</b></th>
                            @endif
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>Opening DAD Balance</b></th>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>Monthly Expense</b></th>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>Month End Balance</b></th>
                        </tr>
                    </thead>
                    <tbody>
                    @if(count($data->data) > 0)
                        @foreach($data->data as $key => $d)
                            <tr>
                                <td style="border:1px solid #ccc !important;text-align:right;">{{$key}}</td>
                                <td style="border:1px solid #ccc !important;text-align:right;">{{$d['planed_exp_qty']}} Pcs</td>
                                <td style="border:1px solid #ccc !important;text-align:right;">$ {{$d['fob_value']}}</td>
                                <td style="border:1px solid #ccc !important;text-align:right;">$ {{$d['expected_receive_amount']}}</td>
                                <td style="border:1px solid #ccc !important;text-align:right;">$ {{$d['payable_amount']}}</td>
                                @if (auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole(['Commercial Admin']))
                                <td style="border:1px solid #ccc !important;text-align:right;">$ {{$d['oracle_payable_amount']}}</td>
                                @endif
                                <td style="border:1px solid #ccc !important;text-align:right;">$ {{$d['opening_dad_balance']}}</td>
                                <td style="border:1px solid #ccc !important;text-align:right;">$ {{$d['expense_amount']}}</td>
                                <td style="border:1px solid #ccc !important;text-align:right;">$ {{$d['current_balance']}}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td style="border:1px solid #ccc !important;text-align:center;"><b>Total</b></td>
                            <td style="border:1px solid #ccc !important;text-align:right;"><b>{{$data->total_planed_exp_qty}} Pcs</b></td>
                            <td style="border:1px solid #ccc !important;text-align:right;"><b>$ {{$data->total_fob_value}}</b></td>
                            <td style="border:1px solid #ccc !important;text-align:right;"><b>$ {{$data->total_expected_receive_amount}}</b></td>
                            <td style="border:1px solid #ccc !important;text-align:right;"><b>$ {{$data->total_btb_payable_amount}}</b></td>
                            @if (auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole(['Commercial Admin']))
                            <td style="border:1px solid #ccc !important;text-align:right;"><b>$ {{$data->total_oracle_btb_payable_amount}}</b></td>
                            @endif
                            <td style="border:1px solid #ccc !important;"></td>
                            <td style="border:1px solid #ccc !important;text-align:right;"><b>$ {{$data->total_expense_amount}}</b></td>
                            <td style="border:1px solid #ccc !important;"></td>
                        </tr>
                    @endif
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>
