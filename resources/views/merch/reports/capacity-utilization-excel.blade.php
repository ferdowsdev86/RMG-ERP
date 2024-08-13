<table>
    <tr><td colspan="22" style="text-align: center;font-size: 26px; font-weight: bolder;">
        @if(isset($data['unit_category']) && $data['unit_category'] == 'production')
            Capacity Utilization Report
        @else
            Capacity Utilization Base On Contract Report
        @endif
    </td></tr>
    <tr><td colspan="22" style="text-align: center;font-size: 20px;">( For {{ $data['from_month_year'] }} To {{ $data['to_month_year'] }} )</td></tr>
    @foreach ($data['mornthbyr'] as $u => $unitData)
        <tr>
            <th rowspan="2" style="text-align: center; color: white; background: #0db5c8; border: 1px solid #dee2e6;">{{ $u }}</th>
            <th rowspan="2"></th>

            @foreach ($data['months'] as $mkey => $m)
                <th colspan="3" style="text-align: center; color: white; background: #0db5c8; border: 1px solid #dee2e6;">{{ $m }}</th>
            @endforeach


            <th rowspan="2"></th>
            <th rowspan="2" style="text-align: center; color: white; background: #0db5c8; border: 1px solid #dee2e6;">Total</th>
        </tr>
        <tr>
            @foreach ($data['months'] as $mkey => $m)
                <th style="text-align: center; color: white; background: #0db5c8;border: 1px solid #dee2e6;">Res.</th>
                <th style="text-align: center; color: white; background: #0db5c8;border: 1px solid #dee2e6;">Act.</th>
                <th style="text-align: center; color: white; background: #0db5c8;border: 1px solid #dee2e6;">Var.</th>
            @endforeach
        </tr>

        @foreach ($unitData as $b => $d)

            <tr>

                <td>{{ $b }}</td>
                <td></td>
                @foreach ($d as $bmkey => $bm)

                    <td>{{ $bm->r_qty }}</td>
                    <td>{{ $bm->o_qty }}</td>
                    @if ($bm->d_qty < 0)
                        @if (!in_array($bm->month, $data['reqMonth']))
                            <td style="color:red">({{ abs($bm->d_qty) }})</td>
                        @else
                            <td>({{ abs($bm->d_qty) }})</td>
                        @endif
                    @else
                        <td>{{ $bm->d_qty }}</td>
                    @endif
                @endforeach

                <td></td>
                <td>{{ $data['byrTotal'][$u][$b]->bTotal??0 }}</td>
            </tr>
        @endforeach
        <tr>
            <td style="background: #c7eed8; border:1px solid #98dfb6;">Total</td>
            <td style="background: #c7eed8; border:1px solid #98dfb6;"></td>
            @foreach ($data['months'] as $m)


                <td style="background: #c7eed8; border:1px solid #98dfb6;">
                    {{isset($data['reserveNdevi'][$u][$m])?$data['reserveNdevi'][$u][$m]->r_qty:0}}
                </td>
                <td style="background: #c7eed8; border:1px solid #98dfb6;">
                    {{
                        $data['byrmnthtot'][$u][$m]->o_qty
                    }}
                </td>
                @php
                    $d_qty = isset($data['reserveNdevi'][$u][$m]) ? (int)$data['reserveNdevi'][$u][$m]->d_qty : 0;
                @endphp
                @if ($d_qty< 0)
                    @if (!in_array($m, $data['reqMonth']))
                        <td style="color:red;background: #c7eed8; border:1px solid #98dfb6;">({{ abs($d_qty) }})</td>
                    @else
                        <td style="background: #c7eed8; border:1px solid #98dfb6;">({{ abs($d_qty) }})</td>
                    @endif
                @else
                    <td style="background: #c7eed8; border:1px solid #98dfb6;">{{ abs($d_qty) }}</td>
                @endif
            @endforeach
            <td style="background: #c7eed8; border:1px solid #98dfb6;"></td>
            <td style="background: #c7eed8; border:1px solid #98dfb6;">
                @php
                    $combainTotal=0;
                    foreach ($data['byrTotal'][$u] as $comData) {
                        $combainTotal += (int)$comData->bTotal;
                    }
                @endphp
                {{$combainTotal}}
            </td>
        </tr>
        <tr>
            <td style="background: #c6e0f5; border:1px solid #95c5ed;">SAH</td>
            <td style="background: #c6e0f5; border:1px solid #95c5ed;"></td>
            @foreach ($data['months'] as $mkey => $m)
                <td colspan="3" style="background: #c6e0f5; border:1px solid #95c5ed;">{{$data['byrmnthtot'][$u][$m]->o_sah}}</td>
            @endforeach

            <td style="background: #c6e0f5; border:1px solid #95c5ed;"></td>
            @php
                $sahTotal=0;
                foreach ($data['byrTotal'][$u] as $sahData) {
                    $sahTotal += (int)$sahData->sahTotal;
                }
            @endphp
            <td style="background: #c6e0f5; border:1px solid #95c5ed;"> {{$sahTotal}}</td>
        </tr>

        <tr>
            <td style="background: #d6d8db; border:1px solid #b3b7bb;">CAPACITY</td>
            <td style="background: #d6d8db; border:1px solid #b3b7bb;"></td>
            @foreach ($data['months'] as $mkey => $m)
                <td colspan="3" style="background: #d6d8db; border:1px solid #b3b7bb;">
                    {{isset($data['reserveNdevi'][$u][$m])?$data['reserveNdevi'][$u][$m]->c_qty:0}}
                </td>
            @endforeach

            <td style="background: #d6d8db; border:1px solid #b3b7bb;"></td>
            <td style="background: #d6d8db; border:1px solid #b3b7bb;">
                {{$data['reserveNdeviSum'][$u] ? $data['reserveNdeviSum'][$u]->c_sum_qty : 0}}
            </td>
        </tr>
        <tr >
            <td style="background: #fffacc; border:1px solid #fff6a1;">Capacity(%)</td>
            <td style="background: #fffacc; border:1px solid #fff6a1;"></td>
            @foreach ($data['months'] as $mkey => $m)
                @if(isset($data['reserveNdevi'][$u][$m]) && $data['reserveNdevi'][$u][$m]->over_booked == true)
                    <td colspan="3" style="color: red;background: #fffacc; border:1px solid #fff6a1;">{{$data['reserveNdevi'][$u][$m]->booking_percentage??0}}%</td>
                @else
                    <td colspan="3" style="background: #fffacc; border:1px solid #fff6a1;">{{$data['reserveNdevi'][$u][$m]->booking_percentage??0}}%</td>
                @endif
            @endforeach


            <td style="background: #fffacc; border:1px solid #fff6a1;"></td>
            @if ($data['reserveNdeviSum'][$u]->over_booked === true)
                <td style="color: red;background: #fffacc; border:1px solid #fff6a1;">{{$data['reserveNdeviSum'][$u]->booking_percentage}}%</td>
            @else
                <td style="background: #fffacc; border:1px solid #fff6a1;">{{$data['reserveNdeviSum'][$u]->booking_percentage??0}}%</td>
            @endif
        </tr>
        <tr>
            <td colspan="22" >
            </td>
        </tr>
    @endforeach
</table>
