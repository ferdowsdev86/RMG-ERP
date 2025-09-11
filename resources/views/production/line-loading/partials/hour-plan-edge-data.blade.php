<div class="table-responsive" style="height: 80vh; overflow-y: auto; overflow-x: auto;">
    <table id="app-table" class="table table-bordered" style="min-width: 100%; border-collapse: collapse;">
        <thead style="position: sticky; top: 0; background-color: white; z-index: 2; box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);">
            @php
                $unitNames = [
                    1 => 'MBM',
                    2 => 'CEIL',
                    3 => 'AQL'
                ];

                // Get month & year from request or first record
                $monthYear = $request->month ?? ($planData[0]->plan_month_year ?? date('Y-m'));
                [$year, $month] = explode('-', $monthYear);

                // Get total days for that month
                $totalDays = cal_days_in_month(CAL_GREGORIAN, (int)$month, (int)$year);

                // Prepare full date strings for header: "d-m-Y"
                $monthDays = [];
                for ($day = 1; $day <= $totalDays; $day++) {
                    $monthDays[] = sprintf('%02d-%02d-%04d', $day, $month, $year);
                }

                // Group plan data by line
                $groupedData = [];
                foreach ($planData as $data) {
                    $details = json_decode($data->details, true);

                    // Create day-wise array for the month length
                    $dayWiseTargets = array_fill(1, $totalDays, null);

                    if (is_array($details)) {
                        foreach ($details as $detail) {
                            $dayNum = (int) date('j', strtotime($detail['date'])); 
                            if ($dayNum >= 1 && $dayNum <= $totalDays) {
                                $dayWiseTargets[$dayNum] = ['target'=>$detail['hour_target'], 'efficiency'=>$detail['efficiency'], 'night_hour_target'=>$detail['night_hour_target'], 'night_efficiency'=>$detail['night_efficiency']];
                            }
                        }
                    }
                    
                    $groupedData[$data->line] = [
                        'unit' => $unitNames[$data->unit_id] ?? $data->unit_id,
                        'man_power' => $data->man_power,
                        'night_man_power' => $data->night_man_power,
                        'opr_id' => $data->opr_id,
                        'targets' => $dayWiseTargets,
                    ];
                }
            @endphp
            <tr>
                <th nowrap class="text-center table-title">Serial</th>
                <th nowrap class="text-center table-title">Unit</th>
                <th nowrap class="text-center table-title">Line</th>
                <th nowrap class="text-center table-title">Man Power</th>
                <th nowrap class="text-center table-title">OPR</th>
                @foreach($monthDays as $day)
                    <th>
                        <p class="nowrap">{{ $day }}</p>
                        <span>Hour/Eff</span>
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @php $i = 0; @endphp
            @foreach($groupedData as $line => $data)
                <tr>
                    <td nowrap class="text-center">{{ ++$i }}</td>
                    <td nowrap class="text-center">{{ $data['unit'] }}</td>
                    <td nowrap class="text-center">{{ $line }}</td>
                    @if($shift === 'night')
                        <td nowrap class="text-center">{{ $data['night_man_power'] }}</td>
                    @else
                        <td nowrap class="text-center">{{ $data['man_power'] }}</td>
                    @endif
                    <td nowrap class="text-center">{{ $data['opr_id'] }}</td>
                    @foreach($data['targets'] as $row)
                        @if($shift === 'night')
                            <td nowrap class="text-center">
                                {{ $row['night_hour_target'] ?? '-' }}/{{ $row['night_efficiency'] ?? '-' }}
                            </td>
                        @else
                            <td nowrap class="text-center">
                                {{ $row['target'] ?? '-' }}/{{ $row['efficiency'] ?? '-' }}
                            </td>
                        @endif
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
