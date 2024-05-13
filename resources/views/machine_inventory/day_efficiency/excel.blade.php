@php
    $data = $export['value'];

    function lineEfficiency($lineData, $isNumberFormat = true) {
        $lineData = $lineData->toArray();
        $lineEfficiency = 0;
        for ($i = 0; $i <= count($lineData) - 1; $i++) {
            for ($j = 0; $j <= count($lineData[$i]) - 1; $j++) {
                $lineEfficiency += calculatePoEfficiency($lineData[$i][$j], false);
            }
        }

        if ($isNumberFormat) {
            return number_format($lineEfficiency, 2, '.', ',');
        }

        return $lineEfficiency;
    }

    function calculatePoEfficiency($item, $isNumberFormat = true) {
        $productionQty = is_null($item['out_d_p_prod_qty']) || (int)$item['out_d_p_prod_qty'] == 0 ? 0 : (int)$item['out_d_p_prod_qty'];

        $productionSmv = is_null($item['production_smv']) || (float)$item['production_smv'] == 0.0 ? 0.0 : (float)$item['production_smv'];

        $sah = ($productionQty * $productionSmv) / 60;

        $efficiency = $item['total_man_hrs'] > 0 ? ($sah / $item['total_man_hrs']) * 100: 0.0;

        if ($isNumberFormat) {
            return number_format($efficiency, 2, '.', ',');
        }

        return $efficiency;
    }

    function poSah($item, $isNumberFormat = true) {
        $productionQty = is_null($item['out_d_p_prod_qty']) || (int)$item['out_d_p_prod_qty'] == 0 ? 0 : (int)$item['out_d_p_prod_qty'];

        $productionSmv = is_null($item['production_smv']) || (float)$item['production_smv'] == 0.0 ? 0.0 : (float)$item['production_smv'];

        $sah = ($productionQty * $productionSmv) / 60;

        if ($isNumberFormat) {
            return number_format($sah, 2, '.', ',');
        }

        return $sah;
    }


    function totalDayWorkingHrs($data, $isNumberFormat = true) {

        $dayWorkingHours = [];
        $count = 0;

        $data = $data->toArray();
        collect($data)->map(function ($lineScope) use (&$dayWorkingHours, &$count) {
            collect($lineScope)->map(function ($orderScope) use (&$dayWorkingHours, &$count) {
                collect($orderScope)->map(function ($poScope) use (&$dayWorkingHours, &$count) {
                    if (isset($poScope['day_working_hour_centicimal'])) {
                        $dayWorkingHours[$poScope['hr_line_id']] = (float)$poScope['day_working_hour_centicimal'];
                    }
                });
            });
        });

        $_totalDayWorkingHrs = array_sum($dayWorkingHours) / count($dayWorkingHours);

        // $hour_data = explode(".", $_totalDayWorkingHrs) ?? 0;
        // $_totalDayWorkingHrs = $hour_data[0] . '.' . (int)ceil(($_totalDayWorkingHrs - $hour_data[0]) * 60);
        
        if ($isNumberFormat) {
            return number_format($_totalDayWorkingHrs, 2, '.', ',');
        }

        return $_totalDayWorkingHrs;
    }

    function avgCostingSMV($data, $isNumberFormat = true) {
        $_totalCostingSMV = 0;
        $count = 0;
        collect($data)->map(function ($lineScope) use (&$_totalCostingSMV, &$count) {
            collect($lineScope)->map(function ($orderScope) use (&$_totalCostingSMV, &$count) {
                collect($orderScope)->map(function ($poScope) use (&$_totalCostingSMV, &$count) {
                    if (isset($poScope['stl_smv'])) {
                        $_totalCostingSMV += (float)$poScope['stl_smv'];
                        $count++;
                    }
                });
            });
        });
        
        $_totalCostingSMV = $_totalCostingSMV / $count;
        
        if ($isNumberFormat) {
            return number_format($_totalCostingSMV, 2, '.', ',');
        }

        return $_totalCostingSMV;
    }

    function avgSewingSMV($data, $isNumberFormat = true) {
        $_totalSewingSMV = 0;
        $count = 0;
        collect($data)->map(function ($lineScope) use (&$_totalSewingSMV, &$count) {
            collect($lineScope)->map(function ($orderScope) use (&$_totalSewingSMV, &$count) {
                collect($orderScope)->map(function ($poScope) use (&$_totalSewingSMV, &$count) {
                    if (isset($poScope['production_smv'])) {
                        $_totalSewingSMV += (float)$poScope['production_smv'];
                        $count++;
                    }
                });
            });
        });
        
        $_totalSewingSMV = $_totalSewingSMV / $count;
        
        if ($isNumberFormat) {
            return number_format($_totalSewingSMV, 2, '.', ',');
        }

        return $_totalSewingSMV;
    }
    // function getTotalSah($data) {
    //     dump($data);
    // }
    // getTotalSah($data)
@endphp
@foreach ($data as $line_index => $line_data)
@php
    $total_qty = collect($line_data)->flatten(1)->sum('out_d_p_prod_qty');
    // $total_child = collect($line_data)->flatten(1)->count();
    $avg_effeciency = 0;
@endphp
@foreach ($line_data as $order_index =>$order_data)
@foreach ($order_data as $po_index => $item)
@php
    $sah = number_format((($item['out_d_p_prod_qty'] ?? 0) * ($item['stl_smv'] ?? 0)) / 60,2,'.','');
    $avg_hour_per_pc = $total_qty > 0 ? ($item['total_man_hrs'] ?? 0) / $total_qty : 0;
    $each_item_total_hours = $avg_hour_per_pc * ($item['out_d_p_prod_qty'] ?? 0);
    $item['efficiency_percentage'] = $each_item_total_hours > 0 ? (($sah / $each_item_total_hours) * 100) : 0;
    // dd($item['out_d_p_prod_qty'],$item['stl_smv'],$sah,$avg_hour_per_pc,$each_item_total_hours,$item['efficiency_percentage']);
@endphp
@endforeach
@endforeach
@endforeach

<table>
    <thead>
        <tr>
            <td colspan="6"></td>
            <td colspan="30"><b>Unit : {{ $export['unit_name'] }}</b></td>
        </tr>
        <tr>
            <td colspan="6"></td>
            <td colspan="30"><b>Date : {{ $export['production_date'] }}</b></td>
        </tr>
        <tr>
            <th colspan="8" style="text-align: center; border: solid;"><b>Order Details</b></th>
            <th colspan="2" style="text-align: center; border: solid;"><b>SMV</b></th>
            <th colspan="7" style="text-align: center; border: solid;"><b>Plan</b></th>
            <th colspan="6" style="text-align: center; border: solid;"><b>Total Worker Present</b></th>
            <th colspan="9" style="text-align: center; border: solid;"><b>Productivity &amp; Efficiency</b></th>
            <th colspan="5" style="text-align: center; border: solid;"><b>Profit Margin</b></th>
        </tr>
        <tr>
            <th style="text-align: center;  border: solid;"><b>Floor</b></th>
            <th style="text-align: center;  border: solid;"><b>Sewing Line No</b></th>
            <th style="text-align: center;  border: solid;"><b>Buyer</b></th>
            <th style="text-align: center;  border: solid;"><b>Order No/Style</b></th>
            <th style="text-align: center;  border: solid;"><b>Product Category</b></th>
            <th style="text-align: center;  border: solid;"><b>MBM Order No.</b></th>
            <th style="text-align: center;  border: solid;"><b>PO NO</b></th>
            <th style="text-align: center;  border: solid;"><b>Color</b></th>
            <th style="text-align: center;  border: solid;"><b>Costing SMV</b></th>
            <th style="text-align: center;  border: solid;"><b>Sewing SMV</b></th>
            <th style="text-align: center;  border: solid;"><b>Plan MP</b></th>
            <th style="text-align: center;  border: solid;"><b>Plan Target</b></th>
            <th style="text-align: center;  border: solid;"><b>Plan WH</b></th>
            <th style="text-align: center;  border: solid;"><b>Plan Man Hour</b></th>
            <th style="text-align: center;  border: solid;"><b>Plan SAH</b></th>
            <th style="text-align: center;  border: solid;"><b>Plan Target Effi %</b></th>
            <th style="text-align: center;  border: solid;"><b>Product CM ($)</b></th>
            <th style="text-align: center;  border: solid;"><b>MO</b></th>
            <th style="text-align: center;  border: solid;"><b>HP</b></th>
            <th style="text-align: center;  border: solid;"><b>IM</b></th>
            <th style="text-align: center;  border: solid;"><b>Total Manpower</b></th>
            <th style="text-align: center;  border: solid;"><b>Plan Vs Present MP</b></th>
            <th style="text-align: center;  border: solid;"><b>Day Working Hour</b></th>
            <th style="text-align: center;  border: solid;"><b>Input Qty (Pcs)</b></th>
            <th style="text-align: center;  border: solid;"><b>Total Output Qty (Pcs)</b></th>
            <th style="text-align: center;  border: solid;"><b>WIP</b></th>
            <th style="text-align: center;  border: solid;"><b>Sewing Start Date</b></th>
            <th style="text-align: center;  border: solid;"><b>Running Days</b></th>
            <th style="text-align: center;  border: solid;"><b>Day Man Hour</b></th>
            <th style="text-align: center;  border: solid;"><b>Day SAH</b></th>
            <th style="text-align: center;  border: solid;"><b>Efficiency %</b></th>
            <th style="text-align: center;  border: solid;"><b>Avg. Efficiency %</b></th>
            <th style="text-align: center;  border: solid;"><b>CPM ($)</b></th>
            <th style="text-align: center;  border: solid;"><b>Line Cost as per CPM</b></th>
            <th style="text-align: center;  border: solid;"><b>Line Earn as per CM</b></th>
            <th style="text-align: center;  border: solid;"><b>Profit/Loss</b></th>
            <th style="text-align: center;  border: solid;"><b>Remarks</b></th>
        </tr>
    </thead>
    <tbody>
        @if ($data->count()==0)
        <tr>
            <td colspan="6"></td>
            <td colspan="30"><b>No Data Found!</b></td>
        </tr>
        @endif
        @php
        $totalMP = 0;
        $totalTarget = 0;
        $totalManHr = 0;
        $totalPlanSah = 0;
        $totalInput = 0;
        $totalOutput = 0;
        $totalWip = 0;
        $totalDayManHr = 0;
        $totalSah = 0;
        $totalCpm = 0;
        $totalCostCpm = 0;
        $totalEarnCpm = 0;
        $totalProfitLoss = 0;

        $planSah = [];
        $daySah = [];

        $totalProductionSMV = 0;
        $totalProductionSMVCount = 0;
        $totalPlanWorkingHrs = [];
        $totalPlanTargetEfficiency = 0;
        $totalAchieveTargetEfficiency = 0;

        $totalCM = 0;
        $totalMO = [];
        $totalHP = [];
        $totalIM = [];
        $totalManPower = [];

        $totalNumberOfWorkers = 0;
        $totalManPowers = 0;

        $totalDayWorkingHrs = [];
        $totalInputQtys = 0;
        @endphp
        @foreach ($data as $line_index => $line_data)
        @php
            $avg_effeciency = collect($line_data)->flatten(1)->avg('efficiency_percentage');
            // dd($avg_effeciency);
            // $total_qty = collect($line_data)->flatten(1)->sum('out_d_p_prod_qty');
            $total_child = collect($line_data)->flatten(1)->count();
            // $avg_effeciency = 0;

            $totalMP += isset($line_data[0]) && isset($line_data[0][0]) ? (int)$line_data[0][0]['number_worker'] : 0;
            $totalTarget += isset($line_data[0]) && isset($line_data[0][0]) ? (int)$line_data[0][0]['plan_target'] : 0;
            $totalManHr += isset($line_data[0]) && isset($line_data[0][0]) ? ((int)$line_data[0][0]['number_worker'] * (int)$line_data[0][0]['hour']) : 0;
            $totalDayManHr += isset($line_data[0]) && isset($line_data[0][0]) ? $line_data[0][0]['total_man_hrs'] : 0;

        @endphp
        @foreach ($line_data as $order_index =>$order_data)
        @foreach ($order_data as $po_index => $item)
        @php
        $planSah[$item['stl_id']] = [
            'stl_smv' => $item['stl_smv'],
            'plan_target' => $item['plan_target']
        ];
        // $totalPlanSah += (float)(($item['stl_smv'] * $item['plan_target']) / 60);
        $totalInput += $item['in_d_p_prod_qty'];
        $totalOutput += $item['out_d_p_prod_qty'];
        $totalWip += $item['wip'];
        // $totalDayManHr += $item['total_man_hrs'];
        if (!is_null($item['out_d_p_prod_qty']) && (int)$item['out_d_p_prod_qty'] > 0) {
            $daySah[] = [
                'hr_line_name' => $item['hr_line_name'],
                'hr_line_id' => $item['hr_line_id'],
                'total_man_hrs' => $item['total_man_hrs'],
                'out_d_p_prod_qty' => $item['out_d_p_prod_qty'],
                'production_smv' => $item['production_smv']
            ];
        }
        
        // $totalSah += (float)($item['out_d_p_prod_qty']*$item['stl_smv'] / 60);
        $totalCpm += $item['cpm'];
        $totalCostCpm += (float) $item['line_cost_as_per_cpm'];
        $totalEarnCpm += ((float)($item['out_d_p_prod_qty']*$item['cm']));
        $totalProfitLoss += (float) (($item['out_d_p_prod_qty'] * $item['cm']) - $item['line_cost_as_per_cpm']);

        // calculate total costing smv
        $totalProductionSMV += intval($item['production_smv']);
        $totalProductionSMVCount++;

        $totalPlanWorkingHrs[$item['hr_line_id']] = $item['hour'];

        $totalCM += floatval($item['cm']);
        $totalMO[$item['hr_line_id']] = $item['mo'];
        $totalHP[$item['hr_line_id']] = $item['helper'];
        $totalIM[$item['hr_line_id']] = $item['iron_man'];
        $totalManPower[$item['hr_line_id']] = $item['total_man_power'];

        $totalNumberOfWorkers += floatval($item['number_worker']);
        $totalManPowers += floatval($item['total_man_power']);

        $totalDayWorkingHrs[$item['total_man_power']] = $item['day_working_hour'];

        $totalInputQtys += $item['in_d_p_prod_qty'] ? intval($item['in_d_p_prod_qty']) : 0;

        @endphp
        @if($order_index == 0 && $po_index == 0)
        
        <tr>
            <td style="text-align: center;  border: solid;">{{ $item['hr_floor_name'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['hr_line_name'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['buyer'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['stl_no'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['prd_type_name'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['order_code'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['po_no'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['color_name'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['stl_smv'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['production_smv'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['number_worker'] }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format($item['plan_target'], 0, '.', ',') }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['hour'] }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format(($item['number_worker']*$item['hour']), 0, '.', ',') }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format((float)(($item['stl_smv'] * $item['plan_target']) / 60), 2, '.', ',') }}</td>
            <td style="text-align: center;  border: solid;">{{
                isset($item['plan_target_efficiency'])&&$item['plan_target_efficiency']!='' ?
                $item['plan_target_efficiency'] . '%' : '' }} </td>
            <td style="text-align: center;  border: solid;">${{number_format((float)$item['cm'], 2, '.', ',')  }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['mo'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['helper'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['iron_man'] }}</td>
            <td style="text-align: center;  border: solid; vertical-align: middle;" rowspan="{{$total_child}}">{{ $item['total_man_power'] }}</td>
            <td style="text-align: center;  border: solid;">{{$item['number_worker'] - $item['total_man_power']}}</td>
            <td style="text-align: center;  border: solid;">{{ number_format($item['day_working_hour'], 2, '.', ',') }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['in_d_p_prod_qty'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['out_d_p_prod_qty'] }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format($item['wip'], 0, '.', ',') }}
            </td>
            <td style="text-align: center;  border: solid;">{{ $item['sewing_start_date'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['running_days'] }}</td>
            <td style="text-align: center;  border: solid; vertical-align: middle;" rowspan="{{$total_child}}">{{ $item['total_man_hrs'] }}</td>
            <td style="text-align: center;  border: solid;">{{ poSah($item) }}</td>
            <td style="text-align: center;  border: solid;">{{ calculatePoEfficiency($item) }}% </td>
            <td style="text-align: center;  border: solid; vertical-align: middle;" rowspan="{{$total_child}}">{{lineEfficiency($line_data)}}%</td>
            <td style="text-align: center;  border: solid;">{{$item['cpm'] }}</td>
            <td style="text-align: center;  border: solid;">{{number_format((float) $item['line_cost_as_per_cpm'], 2, '.', '') }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format((float) ($item['out_d_p_prod_qty']*$item['cm']), 2, '.', ',')}}</td>
            <td style="text-align: center;  border: solid;">{{ number_format((float) (($item['out_d_p_prod_qty'] * $item['cm']) - $item['line_cost_as_per_cpm']), 2, '.', ',')  }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['remarks'] }}</td>
        </tr>
        @else
        <tr>
            <td style="text-align: center;  border: solid;">{{ $item['hr_floor_name'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['hr_line_name'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['buyer'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['stl_no'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['prd_type_name'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['order_code'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['po_no'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['color_name'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['stl_smv'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['production_smv'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['number_worker'] }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format($item['plan_target'], 0, '.', ',') }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['hour'] }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format(($item['number_worker']*$item['hour']), 0, '.', ',') }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format((float)(($item['stl_smv'] * $item['plan_target']) / 60), 2, '.', ',') }}</td>
            <td style="text-align: center;  border: solid;">{{
                isset($item['plan_target_efficiency'])&&$item['plan_target_efficiency']!='' ?
                $item['plan_target_efficiency'] . '%' : '' }} </td>
            <td style="text-align: center;  border: solid;">${{number_format((float)$item['cm'], 2, '.', ',')  }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['mo'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['helper'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['iron_man'] }}</td>
            {{-- <td style="text-align: center;  border: solid;" rowspan="{{$total_child}}">{{ $item['total_man_power'] }}</td> --}}
            <td style="text-align: center;  border: solid;">{{ $item['number_worker'] - $item['total_man_power'] }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format($item['day_working_hour'], 2, '.', ',') }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format($item['in_d_p_prod_qty'], 0, '.', ',') }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format($item['out_d_p_prod_qty'], 0, '.', ',') }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format($item['wip'], 0, '.', ',') }}
            </td>
            <td style="text-align: center;  border: solid;">{{ $item['sewing_start_date'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['running_days'] }}</td>
            {{-- <td style="text-align: center;  border: solid;">{{ $item['total_man_hrs'] }}</td> --}}
            <td style="text-align: center;  border: solid;">{{ poSah($item) }}</td>
            <td style="text-align: center;  border: solid;">{{ calculatePoEfficiency($item) }}%</td>
            {{-- <td style="text-align: center;  border: solid;" rowspan="{{$total_child}}">{{ $total_child > 0 ? number_format((float)$avg_effeciency/$total_child, 2, '.', '') : 0  }}%</td> --}}
            <td style="text-align: center;  border: solid;">{{$item['cpm'] }}</td>
            <td style="text-align: center;  border: solid;">{{number_format((float) $item['line_cost_as_per_cpm'], 2, '.', ',') }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format((float) ($item['out_d_p_prod_qty']*$item['cm']), 2, '.', ',')}}</td>
            <td style="text-align: center;  border: solid;">{{ number_format((float) (($item['out_d_p_prod_qty'] * $item['cm']) - $item['line_cost_as_per_cpm']), 2, '.', ',')  }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['remarks'] }}</td>
        </tr>
        @endif

        @endforeach
        @endforeach
        @endforeach
        @php
            foreach($planSah as $sk => $sah) {
                $planSah[$sk]['sah'] = ((float)$sah['stl_smv'] * (float)$sah['plan_target']) / 60;
            }
            $totalPlanSah = collect($planSah)->sum('sah');

            foreach($daySah as $dk => $sah) {
                $daySah[$dk]['sah'] = ((float)$sah['production_smv'] * (float)$sah['out_d_p_prod_qty']) / 60;
            }
            // dd($daySah);
            $totalAchieveSah = collect($daySah)->filter(function($item) {
                return $item['hr_line_id'] != '406' && (float)$item['total_man_hrs'] > 0 ? true : false;
            })->sum('sah');
            // $totalPlanSah = collect($daySah)->filter(function($item) {
            //     return $item['hr_line_id'] != '406' && (float)$item['total_man_hrs'] > 0 ? true : false;
            // })->sum('sah');

            // calculate total sewing smv
            $totalSewingSMV = $totalSah * 60 / $totalOutput;

            // calculate total plan target efficiency
            $totalAchieveTargetEfficiency += $totalAchieveSah / $totalDayManHr * 100;
            $totalPlanTargetEfficiency += $totalPlanSah / $totalManHr * 100;

            
        @endphp
        <tr>
            <td colspan="8" style="text-align: left; border: solid; font-weight: 700;">Total</td>
            <td style="text-align: center; border: solid; font-weight: 700;">{{ avgCostingSMV($data) }}</td>
            <td style="text-align: center; border: solid; font-weight: 700;">{{ avgSewingSMV($data) }}</td>
            <td style="text-align: center;  border: solid; font-weight: 700;">{{ number_format($totalMP, 0, '.', ',') }}</td>
            <td style="text-align: center;  border: solid; font-weight: 700;">{{ number_format($totalTarget, 0, '.', ',') }}</td>
            <td style="border: solid; text-align: center; font-weight: 700;">{{ number_format(array_sum($totalPlanWorkingHrs) / count($totalPlanWorkingHrs), 2, '.', ',') }}</td>
            <td style="text-align: center;  border: solid; font-weight: 700;">{{ number_format($totalManHr, 0, '.', ',') }}</td>
            <td style="text-align: center;  border: solid; font-weight: 700;">{{ number_format($totalPlanSah, 2, '.', ',') }}</td>
            <td style="border: solid; text-align: center; font-weight: 700;">{{ number_format($totalPlanTargetEfficiency, 2, '.', ',') }}%</td>
            <td style="border: solid; text-align: center; font-weight: 700;">${{ number_format($totalCM, 4, '.', ',') }}</td>
            <td style="border: solid; text-align: center; font-weight: 700;">{{ number_format(array_sum($totalMO), 0, '.', ',') }}</td>
            <td style="border: solid; text-align: center; font-weight: 700;">{{ number_format(array_sum($totalHP), 0, '.', ',') }}</td>
            <td style="border: solid; text-align: center; font-weight: 700;">{{ number_format(array_sum($totalIM), 0, '.', ',') }}</td>
            <td style="border: solid; text-align: center; font-weight: 700;">{{ number_format(array_sum($totalManPower), 0, '.', ',') }}</td>
            <td style="border: solid; text-align: center; font-weight: 700;">{{ number_format($totalNumberOfWorkers / $totalManPowers, 2, '.', ',') }}</td>
            <td style="border: solid; text-align: center; font-weight: 700;">{{ number_format(totalDayWorkingHrs($data), 2, '.', ',') }}</td>
            <td style="border: solid; text-align: center; font-weight: 700;">{{ number_format($totalInputQtys, 0, '.', ',') }}</td>
            <td style="text-align: center;  border: solid; font-weight: 700;">{{ number_format($totalInput, 0, '.', ',') }}</td>
            <td style="text-align: center;  border: solid; font-weight: 700;">{{ number_format($totalOutput, 0, '.', ',') }}</td>
            <td style="text-align: center;  border: solid; font-weight: 700;">{{ number_format($totalWip, 0, '.', ',') }}</td>
            <td colspan="1" style="border: solid;">&nbsp;</td>
            <td style="text-align: center;  border: solid; font-weight: 700;">{{ number_format($totalDayManHr, 2, '.', ',') }}</td>
            <td style="text-align: center;  border: solid; font-weight: 700;">{{ number_format($totalAchieveSah, 2, '.', ',') }}</td>
            <td style="border: solid; text-align: center; font-weight: 700;">{{ number_format($totalAchieveSah / $totalDayManHr * 100 , 2, '.', ',') }}%</td>
            <td style="border: solid; text-align: center; font-weight: 700;">{{ number_format($totalAchieveSah / $totalDayManHr * 100 , 2, '.', ',') }}%</td>
            <td style="text-align: center;  border: solid; font-weight: 700;">{{ number_format($totalCpm, 2, '.', ',') }}</td>
            <td style="text-align: center;  border: solid; font-weight: 700;">{{ number_format($totalCostCpm, 2, '.', ',') }}</td>
            <td style="text-align: center;  border: solid; font-weight: 700;">{{ number_format($totalEarnCpm, 2, '.', ',') }}</td>
            <td style="text-align: center;  border: solid; font-weight: 700;">{{ number_format($totalProfitLoss, 2, '.', ',') }}</td>
            <td style="border: solid;"></td>
    </tbody>
</table>
