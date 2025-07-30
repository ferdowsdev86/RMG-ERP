<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sewing Production & Efficiency Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .dashboard {
            width: 100%;
            border: 1px solid #dee2e6;
            border-radius: 0;
            margin-bottom: 20px;
        }
        .panel-heading {
            background-color: #089bab;
            color: white;
            text-align: center;
            padding: 5px;
            border-radius: 0;
        }
        .panel-body {
            padding: 10px;
            text-align: center;
        }
        .metric-panel {
            box-shadow: 0 1px 3px 0 rgba(0,0,0,0.5);
            border-radius: 10px;
            margin: 5px;
            display: inline-block;
            width: 100%;
        }
        .chart-container {
            height: 250px;
            margin: 10px 0;
        }
        .bar-chart, .pie-chart {
            width: 100%;
            height: 100%;
        }
        .donut-container {
            display: inline-block;
            width: 15%;
            margin: 5px;
            box-shadow: 0 1px 3px 0 rgba(0,0,0,0.5);
            border-radius: 10px;
        }
        .donut {
            width: 80px;
            height: 80px;
            position: relative;
        }
        .donut .background, .donut .progress {
            fill: none;
            stroke-width: 10;
        }
        .donut .background {
            stroke: #ccc;
        }
        .donut .progress {
            stroke: #089bab;
        }
        .donut text {
            font-size: 12px;
            text-anchor: middle;
            dominant-baseline: central;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 2px 5px;
            text-align: center;
        }
        th {
            background: linear-gradient(to right, #089bab, #0db5c8);
            color: white;
            position: sticky;
            top: 0;
        }
        .text-danger {
            color: red;
        }
        .text-success {
            color: green;
        }
        .page-break {
            page-break-after: always; /* Forces a page break after this element */
        }
        .details-table th,
        .details-table td{
            font-size: 10px !important;
        }
    </style>
</head>
<body>
    <div class="dashboard">

        @foreach ($data as $key => $details_data)
        @php
            switch($key) {
                case 1: 
                    $unit = 'MBM';
                    break;
                case 2:
                    $unit = 'CEIL';
                    break;
                case 3:
                    $unit = 'AQL';
                    break;
            }
            // $details_data['data'] = gettype($details_data['value']) ? $details_data['value']->toArray() : $details_data['value'];
            $details_data['data'] = is_object($details_data['value']) ? $details_data['value']->toArray() : $details_data['value'];
        @endphp
            <div class="panel-heading">
                <h4>{{ $unit }} Sewing Production & Efficiency Report</h4>
            </div>
            <div class="panel-body">
                <div style="display: flex;">

                    @if ($details_data['snapshot'])
                        <div class="snapshot-container">
                            <img src="{{ $details_data['snapshot'] }}" alt="Snapshot for {{ $unit }}">
                        </div>
                    @endif
                    
                    <div style="width: 10%;">
                    </div>
                    <div style="width: 90%;">
                        <div style="display: flex;">
                            
                        </div>
                        
                    </div>
                </div>
                <table class="details-table">
                    <thead>
                        <tr>
                            <th rowspan="2">Floor</th>
                            <th rowspan="2">Present MP</th>
                            <th colspan="2">W. Hour</th>
                            <th colspan="3">Day Qty.</th>
                            <th colspan="3">Month Qty</th>
                            {{-- <th colspan="4">SAH Status</th>
                            <th colspan="2">Man Hours</th> --}}
                            <th colspan="4">Efficiency (%)</th>
                            {{-- <th colspan="3">Profit/Loss</th> --}}
                        </tr>
                        <tr>
                            <th>Day</th>
                            <th>MTD</th>
                            <th>Plan Tgt.</th>
                            <th>Output</th>
                            <th>Devi.</th>
                            <th>MTD Plan</th>
                            <th>MTD Output</th>
                            <th>MTD Devi.</th>
                            {{-- <th>Plan Day SAH</th>
                            <th>Day Achieve SAH</th>
                            <th>Plan MTD SAH</th>
                            <th>MTD Achieve SAH</th>
                            <th>Day Hours</th>
                            <th>MTD Hours</th> --}}
                            <th>Plan Day%</th>
                            <th>Plan MTD %</th>
                            <th>Achive Day%</th>
                            <th>Achive MTD %</th>
                            {{-- <th>Earn MTD</th>
                            <th>Cost MTD</th>
                            <th>P/L- MTD</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($details_data['data'] as $item)
                            <tr>
                                <td>{{ $item['hr_floor_name'] }}</td>
                                <td>{{ $item['present_mp'] }}</td>
                                <td>{{ number_format($item['day_man_hrs_in_floor'], 2, '.', ',') }}</td>
                                <td>{{ $item['monthly_day_working_hour'] }}</td>
                                <td>{{ number_format($item['plan_target'], 0, '.', ',') }}</td>
                                <td>{{ number_format($item['output_qty'], 0, '.', ',') }}</td>
                                <td class="{{ ($item['output_qty'] - $item['plan_target']) < 0 ? 'text-danger' : 'text-success' }}">{{ number_format($item['output_qty'] - $item['plan_target'], 0, '.', ',') }}</td>
                                <td>{{ number_format($item['monthly_plan_target'], 0, '.', ',') }}</td>
                                <td>{{ number_format($item['monthly_output_qty'], 0, '.', ',') }}</td>
                                <td class="{{ ($item['monthly_output_qty'] - $item['monthly_plan_target']) < 0 ? 'text-danger' : 'text-success' }}">{{ number_format($item['monthly_output_qty'] - $item['monthly_plan_target'], 0, '.', ',') }}</td>
                                {{-- <td>{{ number_format($item['plan_day_sah'], 2, '.', ',') }}</td>
                                <td>{{ number_format($item['day_achieve_sah'], 2, '.', ',') }}</td>
                                <td>{{ number_format($item['monthly_plan_day_sah'], 2, '.', ',') }}</td>
                                <td>{{ number_format($item['monthly_day_achieve_sah'], 2, '.', ',') }}</td>
                                <td>{{ number_format($item['total_man_hrs'], 2, '.', ',') }}</td>
                                <td>{{ number_format($item['monthly_day_man_hrs'], 2, '.', ',') }}</td> --}}
                                <td style="background-color:#fffacc;">{{ $item['plan_eff_day'] }}%</td>
                                <td style="background-color:#fffacc;">{{ $item['plan_eff_mtd'] }}%</td>
                                <td style="background-color: #c7eed8;">{{ number_format($item['eff_day'], 2, '.', ',') }}%</td>
                                <td style="background-color: #c7eed8;">{{ number_format(($item['monthly_day_achieve_sah'] / $item['monthly_day_man_hrs']) * 100, 2, '.', ',') }}%</td>
                                {{-- <td>{{ number_format($item['earn_mtd'], 2, '.', ',') }}</td>
                                <td>{{ number_format($item['cost_mtd'], 2, '.', ',') }}</td>
                                <td class="{{ ($item['earn_mtd'] - $item['cost_mtd']) < 0 ? 'text-danger' : 'text-success' }}">{{ number_format($item['earn_mtd'] - $item['cost_mtd'], 2, '.', ',') }}</td> --}}
                            </tr>
                        @endforeach
                        <tr style="font-weight: bold; background-color: #f2f2f2;">
                            <td>Total</td>
                            <td>{{ totalPresentManPower($details_data['data']) }}</td>
                            <td>{{ totalPresentManPower($details_data['data']) > 0 ? number_format($details_data['summary']['total_day_man_hrs'] / totalPresentManPower($details_data['data']), 2, '.', ',') : 0 }}</td>
                            <td>{{ mtdPresentManPower($details_data['data']) > 0 ? number_format($details_data['summary']['mtd_total_day_man_hrs'] / mtdPresentManPower($details_data['data']), 2, '.', ',') : 0 }}</td>
                            <!-- <td>{{ number_format(totalMtd($details_data['data']), 2, '.', ',') }}</td> -->
                            <td>{{ $details_data['summary']['total_plan_target'] }}</td>
                            <td>{{ totalOutputQty($details_data['data']) }}</td>
                            <td class="{{ (totalOutputQty($details_data['data'], false) - $details_data['summary']['total_plan_target']) < 0 ? 'text-danger' : 'text-success' }}">{{ totalDayDeviation($details_data['data']) }}</td>
                            <td>{{ totalMonthlyPlanTarget($details_data['data']) }}</td>
                            <td>{{ totalMonthlyOutputQty($details_data['data']) }}</td>
                            <td class="{{ (totalMonthlyOutputQty($details_data['data'], false) - totalMonthlyPlanTarget($details_data['data'], false)) < 0 ? 'text-danger' : 'text-success' }}">{{ totalMonthlyDeviation($details_data['data']) }}</td>
                            {{-- <td>{{ $details_data['summary']['total_plan_sah'] }}</td>
                            <td>{{ totalDayAchieveSah($details_data['data']) }}</td>
                            <td>{{ totalMonthlyPlanSah($details_data['data']) }}</td>
                            <td>{{ totalMonthlyAchieveSah($details_data['data']) }}</td>
                            <td>{{ totalDayHrs($details_data['data']) }}</td>
                            <td>{{ totalMtdHrs($details_data['data']) }}</td> --}}
                            <td style="background-color:#fffacc;">{{ $details_data['total_plan_day_eff'] }}%</td>
                            <td style="background-color:#fffacc;">{{ $details_data['total_plan_month_eff'] }}%</td>
                            <td style="background-color: #c7eed8;">{{ $details_data['total_day_avg_eff'] }}%</td>
                            <td style="background-color: #c7eed8;">{{ number_format((totalMonthlyAchieveSah($details_data['data'], false) / totalMtdHrs($details_data['data'], false)) * 100, 2, '.', ',') }}%</td>
                            {{-- <td>{{ totalEarnMtd($details_data['data']) }}</td>
                            <td>{{ totalCostMtd($details_data['data']) }}</td>
                            <td class="{{ (totalEarnMtd($details_data['data'], false) - totalCostMtd($details_data['data'], false)) < 0 ? 'text-danger' : 'text-success' }}">{{ totalPLMtd($details_data['data']) }}</td> --}}
                        </tr>
                    </tbody>
                </table>
            </div>   
            @if (!$loop->last)
                <div class="page-break"></div>
            @endif
        @endforeach
        
    </div>

    @php
        function totalPresentManPower($data) {
            return array_reduce($data, fn($carry, $item) => $carry + (!is_numeric($item['present_mp']) || $item['present_mp'] === null || $item['present_mp'] === "" ? 0 : (int)$item['present_mp']), 0);
        }

        function mtdPresentManPower($data) {
            return array_reduce($data, fn($carry, $item) => $carry + (!is_numeric($item['mtd_present_mp']) || $item['mtd_present_mp'] === null || $item['mtd_present_mp'] === "" ? 0 : (int)$item['mtd_present_mp']), 0);
        }

        function totalMtd($data, $isNumFormat = true) {
            $total = array_reduce($data, fn($carry, $item) => $carry + (!is_numeric($item['monthly_day_working_hour']) || $item['monthly_day_working_hour'] === null || $item['monthly_day_working_hour'] === "" ? 0 : (float)$item['monthly_day_working_hour']), 0);
            return $isNumFormat ? number_format($total / count($data), 2, '.', ',') : $total;
        }

        function totalPlanTarget($data, $isNumFormat = true) {
            $total = array_reduce($data, fn($carry, $item) => $carry + (!is_numeric($item['plan_target']) || $item['plan_target'] === null || $item['plan_target'] === "" ? 0 : (int)$item['plan_target']), 0);
            return $isNumFormat ? number_format($total, 0, '.', ',') : $total;
        }

        function totalOutputQty($data, $isNumFormat = true) {
            $total = array_reduce($data, fn($carry, $item) => $carry + (!is_numeric($item['output_qty']) || $item['output_qty'] === null || $item['output_qty'] === "" ? 0 : (int)$item['output_qty']), 0);
            return $isNumFormat ? number_format($total, 0, '.', ',') : $total;
        }

        function totalDayDeviation($data, $isNumFormat = true) {
            $deviation = totalOutputQty($data, false) - totalPlanTarget($data, false);
            
            return $isNumFormat ? number_format($deviation, 0, '.', ',') : $deviation;
        }

        function totalMonthlyPlanTarget($data, $isNumFormat = true) {
            $total = array_reduce($data, fn($carry, $item) => $carry + (!is_numeric($item['monthly_plan_target']) || $item['monthly_plan_target'] === null || $item['monthly_plan_target'] === "" ? 0 : (int)$item['monthly_plan_target']), 0);
            return $isNumFormat ? number_format($total, 0, '.', ',') : $total;
        }

        function totalMonthlyOutputQty($data, $isNumFormat = true) {
            $total = array_reduce($data, fn($carry, $item) => $carry + (!is_numeric($item['monthly_output_qty']) || $item['monthly_output_qty'] === null || $item['monthly_output_qty'] === "" ? 0 : (int)$item['monthly_output_qty']), 0);
            return $isNumFormat ? number_format($total, 0, '.', ',') : $total;
        }

        function totalMonthlyDeviation($data, $isNumFormat = true) {
            $deviation = totalMonthlyOutputQty($data, false) - totalMonthlyPlanTarget($data, false);
            $class = $deviation < 0 ? 'text-danger' : ($deviation > 0 ? 'text-success' : '');
            return $isNumFormat ? number_format($deviation, 0, '.', ',') : $deviation;
        }

        function totalDayPlanSah($data, $isNumFormat = true) {
            $total = array_reduce($data, fn($carry, $item) => $carry + (!is_numeric($item['plan_day_sah']) || $item['plan_day_sah'] === null || $item['plan_day_sah'] === "" ? 0 : (float)$item['plan_day_sah']), 0);
            return $isNumFormat ? number_format($total, 2, '.', ',') : $total;
        }

        function totalDayAchieveSah($data, $isNumFormat = true) {
            $total = array_reduce($data, fn($carry, $item) => $carry + (!is_numeric($item['day_achieve_sah']) || $item['day_achieve_sah'] === null || $item['day_achieve_sah'] === "" ? 0 : (float)$item['day_achieve_sah']), 0);
            return $isNumFormat ? number_format($total, 2, '.', ',') : $total;
        }

        function totalMonthlyPlanSah($data, $isNumFormat = true) {
            $total = array_reduce($data, fn($carry, $item) => $carry + (!is_numeric($item['monthly_plan_day_sah']) || $item['monthly_plan_day_sah'] === null || $item['monthly_plan_day_sah'] === "" ? 0 : (float)$item['monthly_plan_day_sah']), 0);
            return $isNumFormat ? number_format($total, 2, '.', ',') : $total;
        }

        function totalMonthlyAchieveSah($data, $isNumFormat = true) {
            $total = array_reduce($data, fn($carry, $item) => $carry + (!is_numeric($item['monthly_day_achieve_sah']) || $item['monthly_day_achieve_sah'] === null || $item['monthly_day_achieve_sah'] === "" ? 0 : (float)$item['monthly_day_achieve_sah']), 0);
            return $isNumFormat ? number_format($total, 2, '.', ',') : $total;
        }

        function totalDayHrs($data, $isNumFormat = true) {
            $total = array_reduce($data, fn($carry, $item) => $carry + (!is_numeric($item['total_man_hrs']) || $item['total_man_hrs'] === null || $item['total_man_hrs'] === "" ? 0 : (float)$item['total_man_hrs']), 0);
            return $isNumFormat ? number_format($total, 2, '.', ',') : $total;
        }

        function totalMtdHrs($data, $isNumFormat = true) {
            $total = array_reduce($data, fn($carry, $item) => $carry + (!is_numeric($item['monthly_day_man_hrs']) || $item['monthly_day_man_hrs'] === null || $item['monthly_day_man_hrs'] === "" ? 0 : (float)$item['monthly_day_man_hrs']), 0);
            return $isNumFormat ? number_format($total, 2, '.', ',') : $total;
        }

        function totalEarnMtd($data, $isNumFormat = true) {
            $total = array_reduce($data, fn($carry, $item) => $carry + (!is_numeric($item['earn_mtd']) || $item['earn_mtd'] === null || $item['earn_mtd'] === "" ? 0 : (float)$item['earn_mtd']), 0);
            return $isNumFormat ? number_format($total, 2, '.', ',') : $total;
        }

        function totalCostMtd($data, $isNumFormat = true) {
            $total = array_reduce($data, fn($carry, $item) => $carry + (!is_numeric($item['cost_mtd']) || $item['cost_mtd'] === null || $item['cost_mtd'] === "" ? 0 : (float)$item['cost_mtd']), 0);
            return $isNumFormat ? number_format($total, 2, '.', ',') : $total;
        }

        function totalPLMtd($data, $isNumFormat = true) {
            $deviation = totalEarnMtd($data, false) - totalCostMtd($data, false);
            $class = $deviation < 0 ? 'text-danger' : ($deviation > 0 ? 'text-success' : '');
            return $isNumFormat ? number_format($deviation, 2, '.', ',') : $deviation;
        }
    @endphp
</body>
</html>
