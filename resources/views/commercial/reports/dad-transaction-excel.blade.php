<div class="panel">
    <div class="panel-body"> 
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">

                    <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
                        <tr>
                            <td colspan="5" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4><b>DAD Transaction</b></h4> </td>
                        </tr>
                        <tr>
                            <td colspan="5" style="margin:4px 10px; font-weight: bold; text-align: center; "><b>{{ $data['unit'] }}</b></td>
                        </tr>
                        <tr>
                            <td colspan="5" style="margin:4px 10px; font-weight: bold; text-align: center; ">{{ $data['bank'] }}</td>
                        </tr>
                        <tr><td  colspan="5" style="text-align: center;">(Amount in US Dollars)</td></tr>
                        @if($data['date'])<tr><td colspan="5" style="margin:4px 10px; font-weight: bold; text-align: center; ">Date: {{ $data['date'] }}</td></tr>@endif
                       <tr> <td colspan="5" style="text-align: left;">Run Time: {{ $data['run_time'] }}</td></tr>
                    </table>

                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size:14px; text-align: center;">
                        <tr>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>Date</b></th>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>Transaction Particular</b></th>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>Deposit</b></th>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>Withdrawl</b></th>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>Balance</b></th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($data['transactions']) && count($data['transactions']) > 0)
                            @foreach($data['transactions'] as $date => $transaction)
                                <tr>
                                    <td rowspan="{{ count($transaction['items']) }}">{{ $date }}</td>
                                    @foreach ($transaction['items'] as $key => $item)
                                        @if ($key == 0)
                                            <td>{{ $item->particular }}</td>
                                            <td style="text-align:right;">{{ $item->amount > 0 ? number_format($item->amount,2,'.','') : ''  }}</td>
                                            <td style="text-align:right;">{{ $item->amount < 0 ? number_format(abs($item->amount),2,'.','') : ''  }}</td>
                                            <td></td>
                                        @endif
                                    @endforeach
                                    
                                    <td rowspan="{{ count($transaction['items']) }}"></td>
                                </tr>
                                @foreach ($transaction['items'] as $key => $item)
                                    @if ($key != 0)
                                    <tr>
                                        <td>{{ $item->particular }}</td>
                                        <td style="text-align:right;">{{ $item->amount > 0 ? number_format($item->amount,2,'.','') : ''  }}</td>
                                        <td style="text-align:right;">{{ $item->amount < 0 ? number_format(abs($item->amount),2,'.','') : ''  }}</td>
                                        <td></td>
                                    </tr>
                                    @endif
                                @endforeach
                                <tr><td style="text-align:right;" colspan="5"><b>{{ $transaction['balance'] }}</b></td></tr>
                            @endforeach
                            <tr>
                                <td class="text-center" colspan="2" style="border:1px solid #ccc !important;;"><b>Total</b></td>
                                <td class="text-right" style="border:1px solid #ccc !important;text-align:right;"><b>{{ number_format($data['total_deposit'],2,'.','') }}</b></td>
                                <td class="text-right" style="border:1px solid #ccc !important;text-align:right;"><b>{{ number_format(abs($data['total_withdrawl']),2,'.','') }}</b></td>
                                <td class="text-right" style="border:1px solid #ccc !important;text-align:right;"><b>{{ number_format($data['current_balance'],2,'.','') }}</b></td>
                            </tr>
                        @endif
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>
