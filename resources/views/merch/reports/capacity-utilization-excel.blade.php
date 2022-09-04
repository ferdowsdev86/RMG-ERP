<table>
    <tr><td colspan="22" style="text-align: center;">Capacity Utilization Report</td></tr>
    <tr><td colspan="22" style="text-align: center;">( For {{ $data['from_month_year'] }} To {{ $data['to_month_year'] }} )</td></tr>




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
                <td>{{ $data['byrTotal'][$u][$b]->bTotal }}</td>
            </tr>
        @endforeach
        <tr>
            <td>Total</td>
            <td></td>
            @foreach ($data['months'] as $m)


                <td>
                    {{isset($data['reserveNdevi'][$u][$m])?$data['reserveNdevi'][$u][$m]->r_qty:0}}
                </td>
                <td>
                    {{
                        $data['byrmnthtot'][$u][$m]->o_qty
                    }}
                </td>
                @php
                    $d_qty = isset($data['reserveNdevi'][$u][$m]) ? (int)$data['reserveNdevi'][$u][$m]->d_qty : 0;
                @endphp
                @if ($d_qty< 0)
                    @if (!in_array($m, $data['reqMonth']))
                        <td style="color:red">({{ abs($d_qty) }})</td>
                    @else
                        <td >({{ abs($d_qty) }})</td>
                    @endif
                @else
                    <td >{{ abs($d_qty) }}</td>
                @endif
            @endforeach
            <td></td>
            <td>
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
            <td>SAH</td>
            <td></td>
            @foreach ($data['months'] as $mkey => $m)
                <td colspan="3">{{$data['byrmnthtot'][$u][$m]->o_sah}}</td>
            @endforeach

            <td></td>
            @php
                $sahTotal=0;
                foreach ($data['byrTotal'][$u] as $sahData) {
                    $sahTotal += (int)$sahData->sahTotal;
                }
            @endphp
            <td> {{$sahTotal}}</td>
        </tr>

        <tr>
            <td>CAPACITY</td>
            <td></td>
            @foreach ($data['months'] as $mkey => $m)
                <td colspan="3">
                    {{isset($data['reserveNdevi'][$u][$m])?$data['reserveNdevi'][$u][$m]->c_qty:0}}
                </td>
            @endforeach

            <td></td>
            <td>
                {{$data['reserveNdeviSum'][$u] ? $data['reserveNdeviSum'][$u]->c_sum_qty : 0}}
            </td>
        </tr>
        <tr >
            <td>Capacity(%)</td>
            <td></td>
            @foreach ($data['months'] as $mkey => $m)
                @if(isset($data['reserveNdevi'][$u][$m]) && $data['reserveNdevi'][$u][$m]->over_booked == true)
                    <td colspan="3" style="color: red">{{$data['reserveNdevi'][$u][$m]->booking_percentage??0}}%</td>
                @else
                    <td colspan="3">{{$data['reserveNdevi'][$u][$m]->booking_percentage??0}}%</td>
                @endif
            @endforeach


            <td></td>
            @if ($data['reserveNdeviSum'][$u]->over_booked === true)
                <td style="color: red">{{$data['reserveNdeviSum'][$u]->booking_percentage}}%</td>
            @else
                <td>{{$data['reserveNdeviSum'][$u]->booking_percentage??0}}%</td>
            @endif
        </tr>
        <tr>
            <td colspan="22" >
                <br />
            </td>
        </tr>
    @endforeach
</table>
