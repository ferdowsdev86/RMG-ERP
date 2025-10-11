<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Actual Profit And Loss Details Report</title>
    <style>
        /* Define styles for @page margins */
        @page {
            margin: 25px;
        }

        body {
            margin: 0;
            font-family: Poppins, sans-serif;
        }

        /* Style for the header and footer */
        .header, .footer {
            text-align: center;
            position: relative;
        }


        /* Adjust content to avoid overlapping with header and footer */
        .content {
            page-break-inside: auto;
        }

        .table-heading th, .table-heading td {
            font-size: 10px;
            padding: 0 !important;
        }
        .table-heading p {
            font-size: 12px;
            padding: 0 !important;
            margin: 0 !important;
        }
        .table-authorize {
            font-size: 12px;
            padding: 0 !important;
        }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .text-justify { text-align: justify; }
        .terms_conditions { font-size: 12px; }
        .terms_conditions table { font-size: 12px; }
        .table-head th, .table-head td {
            font-size: 9px;
            vertical-align: middle;
        }
        /* .table-head th {
            background-color: #fff;
            color: #000;
        } */
        .table-bordered {
            border: 1px solid #000;
        }
        table {
            border-collapse: collapse;
        }
        table tr{
            page-break-inside: avoid;
        }
        /* .table-bordered thead th, .table-bordered thead td {
            border-bottom-width: 2px;
        } */
        /* .table-bordered thead th {
            border-bottom: 1px solid #ccc;
        } */
        .table-bordered th, .table-bordered td {
            border: 1px solid #000;
        }
        .table-bordered td {
            padding: 3px 10px;
        }
        .terms_conditions table td {
            vertical-align: top;
            padding: 3px 10px;
        }
    </style>
</head>
<body>

<!-- Main content area -->
<table style="width: 100%;" border="0">
    <tr>
        <td style="width: 15%;"></td>
        <td style="width: 60%;text-align:center;">
            <h3 style="text-text-transform: uppercase;font-size:14px;">
                @if($data['unit_id'] == -1)
                {{'ALL UNIT'}}
                @else
                    @if ($data['unit_id'] == -2)
                        @if (!empty($data['sub_unit_id']))
                            {{$data['sub_unit_id'] == 8 ? 'CUTTING EDGE INDUSTRIES LTD. (WASHING PLANT UNIT-1)' : 'CUTTING EDGE INDUSTRIES LTD. (WASHING PLANT UNIT-2)'}}
                        @else
                            {{'CUTTING EDGE WASH'}}
                        @endif
                    @else
                    {{$data['unit']->hr_unit_name}}
                    @endif
                @endif
            </h3>
            <h4 style="text-text-transform: uppercase;font-size:13px;">Actual Profit And Loss Details Report</h4>
            <h5 style="text-text-transform: uppercase;font-size:12px;">{{$data['month']}}</h5>
        </td>
        <td style="width: 15%;text-align:right;">
            {{-- <img src="{{asset($data['unit']->hr_unit_logo)}}" style="height:70px;" /> --}}
        </td>
    </tr>
</table>
<table class="table table-bordered table-hover table-head" style="width:100%;margin-top:20px;margin-bottom:0;font-size:14px;text-align:left" cellpadding="5">
    <thead>
        <tr class="sticky-head">
            <th style="text-align: center;white-space: nowrap;background:#089bab;color:white;"
                colspan="2">Account Description</th>
            @foreach ($data['months'] as $i => $month)
            <th style="text-align: center;white-space: nowrap;border-right: none;background:#089bab;color:white;{{$i !== 0 ? 'border-left: none;' : ''}}">
                {{$month['month_year']}} ({{ $data['currency'] }})
            </th>
            @endforeach

            <th style="text-align: center;white-space: nowrap;border-left: none;background:#089bab;color:white;">Total</th>
        </tr>
        @if((auth()->user()->can('exchange_rate_view') || auth()->user()->hasRole('Super Admin')) && $data['currency'] === 'USD')
        <tr >
            <td style="white-space: nowrap;font-weight: bold;" colspan="2">Exchange Rate</td>
            @foreach ($data['months'] as $i => $month)
            <th style="text-align: center;white-space: nowrap;border-right: none;{{$i !== 0 ? 'border-left: none;' : ''}}">
                {{$month['rate']}}
            </th>
            @endforeach
            <td style="border-left: none;font-weight: bold;"></td>
        </tr>
        @endif

    </thead>
    <tbody>
        @foreach(array_values($data['shipment_ledger_data']['ledgers']) as $i => $ledger)
            @if($ledger['total_amount'] > 0)
            <tr>
                <td style="border-right: none;border-bottom: none;cursor: pointer;{{$i !== 0 ? 'border-top: none;' : ''}}">{{ $ledger['code'] }}</td>
                <td style="border-bottom: none;border-left: none;cursor: pointer;{{$i !== 0 ? 'border-top: none;' : ''}}">{{ $ledger['name'] }}</td>
                @foreach ($data['months'] as $j => $month)
                <td style="text-align: right;white-space: nowrap;border-right: none;border-bottom: none;border-top: none;{{$j !== 0 ? 'border-left: none;' : ''}}">
                {{ number_format($ledger['months'][$month['month_year']],0,'.',',') }}
                </td>
                @endforeach
                <td style="text-align: right;white-space: nowrap;border-bottom: none;border-top: none;border-left: none;">
                    {{ number_format($ledger['total_amount'],0,'.',',') }}
                </td>
            </tr>
            @endif
        @endforeach

        <tr>
            <td colspan="2" style="border-top: none"><b>Total Revenue</b></td>
            @foreach ($data['months'] as $j => $month)
            <td style="text-align: right;white-space: nowrap;font-weight: bold;border-right: none;{{$j !== 0 ? 'border-left: none;' : ''}}">
                {{ number_format($data['shipment_ledger_data']['months'][$month['month_year']],0,'.',',') }}
            </td>
            @endforeach
            <td
                style="text-align: right;white-space: nowrap;font-weight: bold;border-left: none;">
                {{ number_format($data['shipment_ledger_data']['total_amount'],0,'.',',') }}</td>
        </tr>
        <tr>
            <td colspan="{{count($data['months'])+3}}"
                style="border-left: 1px solid white;border-right: 1px solid white;height: 10px;">
            </td>
        </tr>
        <tr>
            <td colspan="2"><b>Discount/Penalty (5010108)</b></td>
             @foreach ($data['months'] as $j => $month)
            <td style="text-align: right;white-space: nowrap;font-weight: bold;border-right: none;{{$j !== 0 ? 'border-left: none;' : ''}}">
                {{ number_format($data['discount_transaction'][$month['month_year']]->amount ?? 0,2,'.',',') }}
            </td>
            @endforeach
            <td
                style="text-align: right;white-space: nowrap;font-weight: bold;border-left: none;">
                {{ number_format($data['discount_transaction_total_amount'],2,'.',',') }}</td>
        </tr>
        <tr>
            <td colspan="{{count($data['months'])+3}}"
                style="border-left: 1px solid white;border-right: 1px solid white;height: 10px;">
            </td>
        </tr>
        @foreach(array_values($data['cost_ledger_data']['ledgers']) as $i => $ledger)
            @if($ledger['total_amount'] > 0)
            <tr>
                <td style="border-right: none;border-bottom: none;cursor: pointer;{{$i !== 0 ? 'border-top: none;' : ''}}">{{ $ledger['code'] }}</td>
                <td style="border-bottom: none;border-left: none;cursor: pointer;{{$i !== 0 ? 'border-top: none;' : ''}}">{{ $ledger['name'] }}</td>
                @foreach ($data['months'] as $j => $month)
                <td style="text-align: right;white-space: nowrap;border-right: none;border-bottom: none;border-top: none;{{$j !== 0 ? 'border-left: none;' : ''}}">
                {{ number_format($ledger['months'][$month['month_year']],0,'.',',') }}
                </td>
                @endforeach
                <td style="text-align: right;white-space: nowrap;border-bottom: none;border-top: none;border-left: none;">
                    {{ number_format($ledger['total_amount'],0,'.',',') }}
                </td>
            </tr>
            @endif
        @endforeach

        <tr>
            <td colspan="2" style="border-top: none"><b>Cost Of Sales</b></td>
            @foreach ($data['months'] as $j => $month)
            <td style="text-align: right;white-space: nowrap;font-weight: bold;border-right: none;{{$j !== 0 ? 'border-left: none;' : ''}}">
                {{ number_format($data['cost_ledger_data']['months'][$month['month_year']],0,'.',',') }}
            </td>
            @endforeach
            <td
                style="text-align: right;white-space: nowrap;font-weight: bold;border-left: none;">
                {{ number_format($data['cost_ledger_data']['total_amount'],0,'.',',') }}</td>
        </tr>
        <tr>
            <td colspan="{{count($data['months'])+3}}"
                style="border-left: 1px solid white;border-right: 1px solid white;height: 10px;">
            </td>
        </tr>

        <tr>
            <td colspan="2" style="background: #d2f4ff;"><b>Total Earning</b></td>
            @foreach ($data['months'] as $j => $month)
            <td style="background: #d2f4ff;text-align: right;white-space: nowrap;font-weight: bold;border-right: none;{{$j !== 0 ? 'border-left: none;' : ''}}">
                {{ number_format($data['earning_data'][$month['month_year']],0,'.',',') }}</td>
            @endforeach
            <td
                style="background: #d2f4ff;text-align: right;white-space: nowrap;font-weight: bold;border-left: none;">
                {{ number_format(collect($data['earning_data'])->reduce(function ($total, $earning) {
                    return $total + (float) ($earning ?? 0);
                }, 0),0,'.',',') }}
            </td>
        </tr>
        <tr>
            <td colspan="2" style="background: #fff7c7;"><b>Total Expense</b></td>
            @foreach ($data['months'] as $j => $month)
            <td style="background: #fff7c7;text-align: right;white-space: nowrap;font-weight: bold;border-right: none;{{$j !== 0 ? 'border-left: none;' : ''}}">
                {{ number_format($data['expense_data'][$month['month_year']],0,'.',',') }}</td>
            @endforeach
            <td
                style="background: #fff7c7;text-align: right;white-space: nowrap;font-weight: bold;border-left: none;">
                {{ number_format(collect($data['expense_data'])->reduce(function ($total, $expense) {
                    return $total + (float) ($expense ?? 0);
                }, 0),0,'.',',') }}
            </td>
        </tr>
        <tr>
            <td colspan="{{count($data['months'])+3}}"
                style="border-left: 1px solid white;border-right: 1px solid white;height: 10px;">
            </td>
        </tr>
        <tr>
            <td colspan="2" style="background: #daffda;border-bottom: none;"><b>Profit/Loss</b></td>
            @foreach ($data['months'] as $j => $month)
            <td style="background: #daffda;text-align: right;white-space: nowrap;font-weight: bold;border-bottom: none;border-right: none;
            {{$data['profit_loss_data'][$month['month_year']] < 0 ? 'color:red;' : ''}}{{$j !== 0 ? 'border-left:none;' : ''}}">
                {{ number_format($data['profit_loss_data'][$month['month_year']],0,'.',',') }}
            </td>
            @endforeach
            <td style="background: #daffda;text-align: right;white-space: nowrap;font-weight: bold;border-bottom: none;border-left: none;{{
            collect($data['profit_loss_data'])->reduce(function ($total, $value) {
                    return $total + (float) ($value ?? 0);
                }, 0) < 0 ? 'color:red;' : ''}}">
                {{ number_format(collect($data['profit_loss_data'])->reduce(function ($total, $value) {
                    return $total + (float) ($value ?? 0);
                }, 0),0,'.',',') }}
            </td>
        </tr>
        <tr>
            <td colspan="2" style="background: #daffda;border-top: none;"><b>Profit/Loss Margin</b></td>
            @foreach ($data['months'] as $j => $month)
            @php
                $profitLossValue = $data['profit_loss_data'][$month['month_year']];
                $shipmentValue = $data['shipment_ledger_data']['months'][$month['month_year']];
                $percentage = 0;

                if ($profitLossValue > 0 && $shipmentValue > 0) {
                    $percentage = round(($profitLossValue / $shipmentValue) * 100);
                }

                $colorStyle = $profitLossValue < 0 ? 'color:red;' : '';
                $borderLeftStyle = $j !== 0 ? 'border-left:none;' : '';
            @endphp

            <td style="background: #daffda; text-align: right; white-space: nowrap; font-weight: bold; border-right: none; border-top: none; {{ $colorStyle }} {{ $borderLeftStyle }}">
                {{ $percentage }}%
            </td>

            @endforeach
            @php
                $profitLossTotal = collect($data['profit_loss_data'])->reduce(function ($total, $value) {
                    return $total + (float) ($value ?? 0);
                }, 0);

                $percentage = 0;
                if ($profitLossTotal > 0 && $data['shipment_ledger_data']['total_amount'] > 0) {
                    $percentage = round(($profitLossTotal / $data['shipment_ledger_data']['total_amount']) * 100);
                }

                $colorStyle = $profitLossTotal < 0 ? 'color:red;' : '';
            @endphp

            <td style="background: #daffda; text-align: right; white-space: nowrap; font-weight: bold; border-top: none; border-left: none; {{ $colorStyle }}">
                {{ $percentage }}%
            </td>

        </tr>

        <tr>
            <td colspan="{{count($data['months'])+3}}"
                style="border-left: 1px solid white;border-right: 1px solid white;height: 15px;">
            </td>
        </tr>
        <tr>
            <td colspan="{{count($data['months'])+3}}" style="font-size:16px;background: #ffe2c2;">
                <b style="font-size:16px;">Head Wise Expense</b>
            </td>
        </tr>
        @foreach($data['expense_ledger_data'] as $i => $group)
            @if($group['expand'] == true)
            @foreach ($group['ledgers'] as $k => $ledger)
            <tr>
                <td style="border-right: none;border-bottom: none;{{$k !== 0 ? 'border-top: none;' : ''}}">{{ $ledger['code'] }}</td>
                <td style="border-bottom: none;border-left: none;{{$k !== 0 ? 'border-top: none;' : ''}}">{{ $ledger['name'] }}</td>
                @foreach ($data['months'] as $j => $month)
                <td style="text-align: right;white-space: nowrap;border-right: none;border-bottom: none;border-top: none;{{$j !== 0 ? 'border-left: none;' : ''}}">
                    {{ number_format($ledger['months'][$month['month_year']],0,'.',',') }}
                </td>
                @endforeach
                <td style="text-align: right;white-space: nowrap;border-bottom: none;border-top: none;border-left: none;">
                    {{ number_format($ledger['total_expense'],0,'.',',') }}
                </td>
            </tr>
            @endforeach
            @endif

            <tr>
                <td colspan="2" style="text-transform: capitalize;{{$group['expand'] == true ? 'border-top: none;' : ''}}">
                    <b style="text-transform: capitalize;">
                        {{ $group['name'] }}

                    </b><br>
                    @if($group['id'] == 29)
                    <b style="color:red;">(Not Include In Total Expense)</b>
                    @endif
                </td>
                @foreach ($data['months'] as $j => $month)
                <td style="text-align: right;white-space: nowrap;border-right: none;{{$j !== 0 ? 'border-left: none;' : ''}}">
                    <b>{{ number_format($group['months'][$month['month_year']],0,'.',',') }}</b>
                </td>
                @endforeach
                <td style="text-align: right;white-space: nowrap;border-left: none;">
                    <b>{{ number_format($group['total_expense'],0,'.',',') }}</b></td>
            </tr>
        @endforeach
    </tbody>
</table>
</body>
</html>
