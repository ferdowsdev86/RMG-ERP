<table>
    <thead>
        <tr>
            <td colspan="6"></td>
            <td colspan="15" style="text-align: center;"><b>Unit : {{ $export['unit_name'] }}</b></td>
        </tr>
        <tr>
            <td colspan="6"></td>
            <td colspan="15" style="text-align: center;"><b>Date : {{ $export['production_date'] }}</b></td>
        </tr>
        <tr>
            <th style="text-align: center; border: solid; background: #aed3f4;" rowspan="2">Floor</th>
            <th style="text-align: center; border: solid; background: #aed3f4;" rowspan="2">Present MP</th>
            <th style="text-align: center; border: solid; background: #aed3f4;" colspan="2">W. Hour</th>
            <th style="text-align: center; border: solid; background: #aed3f4;" colspan="3">Day Qty.</th>
            <th style="text-align: center; border: solid; background: #aed3f4;" colspan="3">Month Qty</th>
            <th style="text-align: center; border: solid; background: #aed3f4;" colspan="4">SAH Status</th>
            <th style="text-align: center; border: solid; background: #aed3f4;" colspan="2">Man Hours</th>
            <th style="text-align: center; border: solid; background: #aed3f4;" colspan="2">Efficiency (%)</th>
            <th style="text-align: center; border: solid; background: #aed3f4;" colspan="3">Profit/Loss</th>
        </tr>
        <tr>
            <th style="text-align: center; border: solid; background: #aed3f4;">Day</th>
            <th style="text-align: center; border: solid; background: #aed3f4;">MTD</th>
            <th style="text-align: center; border: solid; background: #aed3f4;">Plan Tgt.</th>
            <th style="text-align: center; border: solid; background: #aed3f4;">Output</th>
            <th style="text-align: center; border: solid; background: #aed3f4;">Devi.</th>
            <th style="text-align: center; border: solid; background: #aed3f4;">MTD Plan</th>
            <th style="text-align: center; border: solid; background: #aed3f4;">MTD Output</th>
            <th style="text-align: center; border: solid; background: #aed3f4;">MTD Devi.</th>
            <th style="text-align: center; border: solid; background: #aed3f4;">Plan Day SAH</th>
            <th style="text-align: center; border: solid; background: #aed3f4;">Day Achieve SAH</th>
            <th style="text-align: center; border: solid; background: #aed3f4;">Plan MTD SAH</th>
            <th style="text-align: center; border: solid; background: #aed3f4;">MTD Achieve SAH</th>
            <th style="text-align: center; border: solid; background: #aed3f4;">Day Hours</th>
            <th style="text-align: center; border: solid; background: #aed3f4;">MTD Hours</th>
            <th style="text-align: center; border: solid; background: #aed3f4;">Day%</th>
            <th style="text-align: center; border: solid; background: #aed3f4;">MTD %</th>
            <th style="text-align: center; border: solid; background: #aed3f4;">Earn MTD</th>
            <th style="text-align: center; border: solid; background: #aed3f4;">Cost MTD</th>
            <th style="text-align: center; border: solid; background: #aed3f4;">P/L- MTD</th>


        </tr>
    </thead>
    <tbody>
        @if ($export['value']->count()==0)
        <tr>
            <td colspan="21" style="text-align: center; border: solid;">No Data Found!</td>
        </tr>
        @else
        @php
        $totalPresentMp = 0;
        $totalDay = 0;
        $totalMtd = 0;
        $totalPlanTarget = 0;
        $totalOutputQty = 0;
        $totalDayDeviation = 0;
        $totalMonthlyPlanTarget = 0;
        $totalMonthlyOutputQty = 0;
        $totalMonthlyDeviation = 0;
        $totalDayPlanSah = 0;
        $totalDayAchieveSah = 0;
        $totalMonthlyPlanSah = 0;
        $totalMonthlyAchieveSah = 0;
        $totalDayHrs = 0;
        $totalMtdHrs = 0;
        $totalEarnMtd = 0;
        $totalCostMtd = 0;
        $totalPLMtd = 0;
        @endphp
        @foreach ($export['value'] as $line_index => $item)
        @php
        $totalPresentMp += $item['present_mp'];
        $totalDay += $item['day_working_hour'];
        $totalMtd += $item['monthly_day_working_hour'];
        $totalPlanTarget += $item['plan_target'];
        $totalOutputQty += $item['output_qty'];
        // $totalDayDeviation += $item['present_mp'];
        $totalMonthlyPlanTarget += $item['monthly_plan_target'];
        $totalMonthlyOutputQty += $item['monthly_output_qty'];
        // $totalMonthlyDeviation += $item['present_mp'];
        $totalDayPlanSah += $item['plan_day_sah'];
        $totalDayAchieveSah += $item['day_achieve_sah'];
        $totalMonthlyPlanSah += $item['monthly_plan_day_sah'];
        $totalMonthlyAchieveSah += $item['monthly_day_achieve_sah'];
        $totalDayHrs += $item['day_man_hrs'];
        $totalMtdHrs += $item['monthly_day_man_hrs'];
        $totalEarnMtd += $item['earn_mtd'];
        $totalCostMtd += $item['cost_mtd'];
        // $totalPLMtd += $item['cost_mtd'];
        @endphp
        <tr>
            <th style="text-align: center; border: solid;" scope="row">{{ $item['hr_floor_name'] }}</th>
            <td style="text-align: center; border: solid;">{{ $item['present_mp'] }}</td>
            <td style="text-align: center; border: solid;">{{ $item['day_working_hour'] }}</td>
            <td style="text-align: center; border: solid;">{{ $item['monthly_day_working_hour'] }}</td>
            <td style="text-align: center; border: solid;">{{ $item['plan_target'] }}</td>
            <td style="text-align: center; border: solid;">{{ $item['output_qty'] }}</td>
            <td
                style="{{ ($item['output_qty'] - $item['plan_target']) < 0 ? 'text-align: center; border: solid; color:red;' : 'text-align: center; border: solid; color:#4BACC6;' }}">
                {{ $item['output_qty'] - $item['plan_target'] }}
            </td>
            <td style="text-align: center; border: solid;">{{ $item['monthly_plan_target'] }}</td>
            <td style="text-align: center; border: solid;">{{ $item['monthly_output_qty'] }}</td>
            <td
                style="{{ ($item['monthly_output_qty']-$item['monthly_plan_target']) < 0 ? 'text-align: center; border: solid; color:red;' : 'text-align: center; border: solid; color:#4BACC6;' }}">
                {{ $item['monthly_output_qty']-$item['monthly_plan_target'] }}
            </td>
            <td style="text-align: center; border: solid;">{{ $item['plan_day_sah'] }}</td>
            <td style="text-align: center; border: solid;">{{ $item['day_achieve_sah'] }}</td>
            <td style="text-align: center; border: solid;">{{ $item['monthly_plan_day_sah'] }}</td>
            <td style="text-align: center; border: solid;">{{ $item['monthly_day_achieve_sah'] }}</td>
            <td style="text-align: center; border: solid;">{{ $item['day_man_hrs'] }}</td>
            <td style="text-align: center; border: solid;">{{ $item['monthly_day_man_hrs'] }}</td>
            <td style="text-align: center; border: solid;">
                {{ number_format((isset($item['without_minute_day_man_hrs'])&&$item['without_minute_day_man_hrs']!=0?
                $item['day_achieve_sah']/$item['without_minute_day_man_hrs']* 100:0), 2, '.', ',') }}%
            </td>
            <td style="text-align: center; border: solid;">
                {{ number_format(((isset($item['without_minute_monthly_day_man_hrs'])&&$item['without_minute_monthly_day_man_hrs']!=0
                )?$item['monthly_day_achieve_sah']/$item['without_minute_monthly_day_man_hrs']* 100:0), 2, '.', ',') }}%
            </td>
            <td style="text-align: center; border: solid;">{{ $item['earn_mtd'] }}</td>
            <td style="text-align: center; border: solid;">{{ $item['cost_mtd'] }}</td>
            <td
                style="{{ ($item['earn_mtd']-$item['cost_mtd']) < 0 ? 'text-align: center; border: solid; color:red;' : 'text-align: center; border: solid; color:#4BACC6;' }}">
                {{ $item['earn_mtd']-$item['cost_mtd'] }}
            </td>
        </tr>
        @endforeach
        <tr>
            <td>&nbsp;</td>
            <td style="text-align: center; border: solid;">{{ $totalPresentMp }}</td>
            <td style="text-align: center; border: solid;">{{ $totalDay }}</td>
            <td style="text-align: center; border: solid;">{{ $totalMtd }}</td>
            <td style="text-align: center; border: solid;">{{ $totalPlanTarget }}</td>
            <td style="text-align: center; border: solid;">{{ $totalOutputQty }}</td>
            <td style="{{ ($totalOutputQty - $totalPlanTarget) < 0 ? 'text-align: center; border: solid; color:red;' : 'text-align: center; border: solid; color:#4BACC6;' }}">{{ $totalOutputQty - $totalPlanTarget }}</td>
            <td style="text-align: center; border: solid;">{{ $totalMonthlyPlanTarget }}</td>
            <td style="text-align: center; border: solid;">{{ $totalMonthlyOutputQty }}</td>
            <td style="{{ ($totalMonthlyOutputQty - $totalMonthlyPlanTarget) < 0 ? 'text-align: center; border: solid; color:red;' : 'text-align: center; border: solid; color:#4BACC6;' }}">{{ $totalMonthlyOutputQty - $totalMonthlyPlanTarget }}</td>
            <td style="text-align: center; border: solid;">{{ $totalDayPlanSah }}</td>
            <td style="text-align: center; border: solid;">{{ $totalDayAchieveSah }}</td>
            <td style="text-align: center; border: solid;">{{ $totalMonthlyPlanSah }}</td>
            <td style="text-align: center; border: solid;">{{ $totalMonthlyAchieveSah }}</td>
            <td style="text-align: center; border: solid;">{{ $totalDayHrs }}</td>
            <td style="text-align: center; border: solid;">{{ $totalMtdHrs }}</td>
            <td colspan="2">&nbsp;</td>
            <td style="text-align: center; border: solid;">{{ $totalEarnMtd }}</td>
            <td style="text-align: center; border: solid;">{{ $totalCostMtd }}</td>
            <td style="{{ ($totalEarnMtd - $totalCostMtd) < 0 ? 'text-align: center; border: solid; color:red;' : 'text-align: center; border: solid; color:#4BACC6;' }}">{{ $totalEarnMtd - $totalCostMtd }}</td>
        </tr>
        @endif
    </tbody>
</table>
