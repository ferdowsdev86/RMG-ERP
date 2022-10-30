<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body{
            font-family: Poppins, sans-serif;
            font-weight: 500;
            margin: 0;
            padding:0;
        }
        .empty-cell {
            border: 1px solid white !important;
            background: white;
            padding: 5px;
        }
        .text-center{text-align: center;}
        .text-left{text-align: left;}
        .text-right{text-align: right;}
        .text-justify{text-align: justify;}
        .table-bordered {
            border: 1px solid #dee2e6;
        }
        table {
            border-collapse: collapse;
        }
        .table-bordered thead th, .table-bordered thead td {
            border-bottom-width: 2px;
            
        }
        .table-bordered thead th {
        border-bottom: 2px solid #dee2e6;
        }
        .table-bordered th, .table-bordered td {
            border: 1px solid #dee2e6;
        }
        .table-bordered td {
            padding: 3px 10px;
        }
     

        .line-height-15 {
            line-height: 15px;
        }
        .bt-1 {
            border-top: 1px solid #ccc;
        }
        .min-width-td {
            min-width: 50px;
            display: block;
        }
        .td-fields-text {
            padding: 3px 4px !important;
        }
        .table-customization {
            color: #fff;
            background: linear-gradient(to right, #089bab 0, #0db5c8 100%);
        }
        .red-bold {
            color: red;
            font-weight: bold;
        }
        .tr-right-border {
            border-right: 2px solid #70ddf5;
        }
        .table-warning th, .table-warning td, .table-warning thead th, .table-warning tbody + tbody {
            border-color: #e0d994;
        }
        .text-blue5{
            color: #0066ff;
        }

    </style>
</head>
<body>
<table class="table table-bordered" style="margin:0;padding:0;">
    <tr><td colspan="22" style="text-align: center;font-size: 26px; font-weight: bolder;border: 1px solid white;"><b>Capacity Utilization Report</td></tr>
    <tr><td colspan="22" style="text-align: center;font-size: 20px;border: 1px solid white;">( From {{ $data['from_month_year'] }} To {{ $data['to_month_year'] }} )</td></tr>
    @foreach ($data['report_main_unit'] as $u => $unitData)
        <tr>
            <th rowspan="2" class="table-customization" style="text-align: left !important; color: white;padding-left:10px;">{{ $u }}</th>
            <th rowspan="2" class="empty-cell" style="border-bottom: 1px solid white;"></th>

            @foreach ($data['months'] as $mkey => $m)
                <th colspan="3" class="table-customization tr-right-border" style="text-align: center; color: white;border-right: 2px solid #70ddf5;">{{ $m }}</th>
            @endforeach


            <th rowspan="2" class="empty-cell" style="border-bottom: 1px solid white;"></th>
            <th rowspan="2" class="table-customization" style="text-align: center; color: white;">Total</th>
        </tr>
        <tr>
            @foreach ($data['months'] as $mkey => $m)
                <th class="table-customization " style="text-align: center; color: white;">Res.</th>
                <th class="table-customization " style="text-align: center; color: white;">Act.</th>
                <th class="table-customization tr-right-border" style="text-align: center; color: white;border-right: 2px solid #70ddf5;">Var.</th>
            @endforeach
        </tr>

        @foreach ($unitData as $b => $d)

            <tr>

                <td>{{ $b }}</td>
                <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
                @foreach ($d as $bmkey => $bm)

                    <td class="text-center text-blue5" style="text-align: center;">{{ $bm->r_qty }}</td>
                    <td class="text-center" style="text-align: center;">{{ $bm->o_qty }}</td>
                    @if((int)($bm->per_divi) > 5)
                        @if ($bm->d_qty < 0)
                            @if (!in_array($bm->month, $data['reqMonth']))
                                <td class="text-center tr-right-border" style="color:red;border-right: 2px solid #70ddf5;text-align: center;">({{ abs($bm->d_qty) }})</td>
                            @else
                                <td class="text-center text-blue5 tr-right-border" style="border-right: 2px solid #70ddf5;text-align: center;">({{ abs($bm->d_qty) }})</td>
                            @endif
                        @else
                            <td class="text-center text-blue5 tr-right-border" style="border-right: 2px solid #70ddf5;text-align: center;">{{ $bm->d_qty }}</td>
                        @endif
                    @else
                    <td class="text-center text-blue5 tr-right-border" style="border-right: 2px solid #70ddf5;"></td>
                    @endif
                @endforeach

                <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
                <td class="text-center" style="text-align: center;">{{ $data['byrTotal'][$u][$b]->bTotal??0 }}</td>
            </tr>
        @endforeach
        <tr>
            <td style="background: #c7eed8; border:1px solid #98dfb6;">TOTAL</td>
            <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
            @foreach ($data['months'] as $m)


                <td class="text-center text-blue5" style="background: #c7eed8; border:1px solid #98dfb6;text-align: center;">
                    <b>{{isset($data['reserveNdevi'][$u][$m])?$data['reserveNdevi'][$u][$m]->r_qty:0}}</b>
                </td>
                <td class="text-center" style="background: #c7eed8; border:1px solid #98dfb6;text-align: center;">
                    <b>{{
                        $data['byrmnthtot'][$u][$m]->o_qty
                    }}</b>
                </td>
                @php
                    $d_qty = isset($data['reserveNdevi'][$u][$m]) ? (int)$data['reserveNdevi'][$u][$m]->d_qty : 0;
                @endphp
                @if ($d_qty< 0)
                    @if (!in_array($m, $data['reqMonth']))
                        <td class="text-center tr-right-border" style="color:red;background: #c7eed8; border:1px solid #98dfb6;border-right: 2px solid #70ddf5;text-align: center;">({{ abs($d_qty) }})</td>
                    @else
                        <td class="text-center text-blue5 tr-right-border" style="background: #c7eed8; border:1px solid #98dfb6;border-right: 2px solid #70ddf5;text-align: center;">({{ abs($d_qty) }})</td>
                    @endif
                @else
                    <td class="text-center text-blue5 tr-right-border" style="background: #c7eed8; border:1px solid #98dfb6;border-right: 2px solid #70ddf5;text-align: center;">{{ abs($d_qty) }}</td>
                @endif
            @endforeach
            <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
            <td  class="text-center" style="background: #c7eed8; border:1px solid #98dfb6;text-align: center;">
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
            <td style="background: #c6e0f5; border:1px solid #95c5ed;">Act.SAH</td>
            <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
            @foreach ($data['months'] as $mkey => $m)
                <td class="text-center tr-right-border" colspan="3" style="background: #c6e0f5; border:1px solid #95c5ed;border-right: 2px solid #70ddf5;text-align: center;">
                    <b>{{$data['byrmnthtot'][$u][$m]->o_sah}}</b>
                </td>
            @endforeach

            <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
            @php
                $sahTotal=0;
                foreach ($data['byrTotal'][$u] as $sahData) {
                    $sahTotal += (int)$sahData->sahTotal;
                }
            @endphp
            <td class="text-center" style="background: #c6e0f5; border:1px solid #95c5ed;text-align: center;">{{$sahTotal}}</td>
        </tr>

        <tr>
            <td style="background: #d6d8db; border:1px solid #b3b7bb;">Cap.SAH</td>
            <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
            @foreach ($data['months'] as $mkey => $m)
                <td class="text-center tr-right-border" colspan="3" style="background: #d6d8db; border:1px solid #b3b7bb;border-right: 2px solid #70ddf5;text-align: center;">
                    <b>{{isset($data['reserveNdevi'][$u][$m])?$data['reserveNdevi'][$u][$m]->c_qty:0}}</b>
                </td>
            @endforeach

            <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
            <td class="text-center" style="background: #d6d8db; border:1px solid #b3b7bb;text-align: center;">
                {{$data['reserveNdeviSum'][$u] ? $data['reserveNdeviSum'][$u]->c_sum_qty : 0}}
            </td>
        </tr>
        <tr >
            <td style="background: #fffacc; border:1px solid #e0d994; border-bottom:2px solid #e0d994;">CAPACITY(%)</td>
            <td class="empt-cell" style="border-bottom: 1px solid white;"></td>
            @foreach ($data['months'] as $mkey => $m)
                @if(isset($data['reserveNdevi'][$u][$m]) && $data['reserveNdevi'][$u][$m]->over_booked == true)
                    <td class="text-center tr-right-border" colspan="3" style="color: red;background: #fffacc; border:1px solid #e0d994;border-bottom:2px solid #e0d994;border-right: 2px solid #70ddf5;text-align: center;"><b>{{$data['reserveNdevi'][$u][$m]->booking_percentage??0}}%</b></td>
                @else
                    <td class="text-center tr-right-border" colspan="3" style="background: #fffacc; border:1px solid #e0d994;border-bottom:2px solid #e0d994;border-right: 2px solid #70ddf5;text-align: center;">{{$data['reserveNdevi'][$u][$m]->booking_percentage??0}}%</td>
                @endif
            @endforeach


            <td class="empt-cell" style="border-bottom: 1px solid white;"></td>
            @if ($data['reserveNdeviSum'][$u]->over_booked === true)
                <td class="text-center" style="color: red;background: #fffacc; border:1px solid #e0d994;border-bottom:2px solid #e0d994;text-align: center;">{{$data['reserveNdeviSum'][$u]->booking_percentage}}%</td>
            @else
                <td class="text-center" style="background: #fffacc; border:1px solid #e0d994;border-bottom:2px solid #e0d994;text-align: center;">{{$data['reserveNdeviSum'][$u]->booking_percentage??0}}%</td>
            @endif
        </tr>
        <tr>
            <td colspan="{{ (count($data['months']) * 3) + 4 }}" style="height:20px;border: 1px solid white;"></td>
        </tr>
    @endforeach
    @if(count($data['report_main_unit']) > 1)
    <tr>
        <td style="background: #c7eed8; border:1px solid #98dfb6;">G. TOTAL</td>
        <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
        @foreach ($data['months'] as $m)
            <td class="text-center text-blue5" style="background: #c7eed8; border:1px solid #98dfb6;text-align: center;">
                @php
                    $mbm_r_qty = isset($data['reserveNdevi']['MBM'][$m])?$data['reserveNdevi']['MBM'][$m]->r_qty:0;
                    $ceil_r_qty = isset($data['reserveNdevi']['CEIL'][$m])?$data['reserveNdevi']['CEIL'][$m]->r_qty:0;
                    $aql_r_qty = isset($data['reserveNdevi']['AQL'][$m])?$data['reserveNdevi']['AQL'][$m]->r_qty:0;
                    // order
                    $mbm_o_qty = isset($data['reserveNdevi']['MBM'][$m])?$data['reserveNdevi']['MBM'][$m]->o_qty:0;
                    $ceil_o_qty = isset($data['reserveNdevi']['CEIL'][$m])?$data['reserveNdevi']['CEIL'][$m]->o_qty:0;
                    $aql_o_qty = isset($data['reserveNdevi']['AQL'][$m])?$data['reserveNdevi']['AQL'][$m]->o_qty:0;
                    // divi
                    $mbm_d_qty = isset($data['reserveNdevi']['MBM'][$m])?$data['reserveNdevi']['MBM'][$m]->d_qty:0;
                    $ceil_d_qty = isset($data['reserveNdevi']['CEIL'][$m])?$data['reserveNdevi']['CEIL'][$m]->d_qty:0;
                    $aql_d_qty = isset($data['reserveNdevi']['AQL'][$m])?$data['reserveNdevi']['AQL'][$m]->d_qty:0;
                @endphp
                <b>{{ ($mbm_r_qty+$ceil_r_qty+$aql_r_qty) }}</b>
            </td>
            <td class="text-center" style="background: #c7eed8; border:1px solid #98dfb6;text-align: center;">
                <b>{{ ($mbm_o_qty+$ceil_o_qty+$aql_o_qty) }}</b>
            </td>
            @php
                $d_qty = ($mbm_d_qty+$ceil_d_qty+$aql_d_qty);
            @endphp
            @if ($d_qty< 0)
                @if (!in_array($m, $data['reqMonth']))
                    <td class="text-center tr-right-border" style="color:red;background: #c7eed8; border:1px solid #98dfb6;border-right: 2px solid #70ddf5;text-align: center;">({{ abs($d_qty) }})</td>
                @else
                    <td class="text-center text-blue5 tr-right-border" style="background: #c7eed8; border:1px solid #98dfb6;border-right: 2px solid #70ddf5;text-align: center;">({{ abs($d_qty) }})</td>
                @endif
            @else
                <td class="text-center text-blue5 tr-right-border" style="background: #c7eed8; border:1px solid #98dfb6;border-right: 2px solid #70ddf5;text-align: center;">{{ abs($d_qty) }}</td>
            @endif
        @endforeach
        <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
        <td  class="text-center" style="background: #c7eed8; border:1px solid #98dfb6;text-align: center;">
            @php
                $combainTotal=0;
                foreach ($data['byrTotal'] as $keunit => $comData) {
                    if(in_array($keunit, ['MBM', 'CEIL', 'AQL'])){
                        foreach ($comData as $key => $value) {
                            $combainTotal += (int)$value->bTotal;
                        }
                    }
                    
                }
            @endphp
            {{$combainTotal}}
        </td>
    </tr>
    <tr>
        <td style="background: #c6e0f5; border:1px solid #95c5ed;">G.Act.SAH</td>
        <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
        @foreach ($data['months'] as $mkey => $m)
            <td class="text-center tr-right-border" colspan="3" style="background: #c6e0f5; border:1px solid #95c5ed;border-right: 2px solid #70ddf5;text-align: center;">
                @php
                    $mbm_o_sah = isset($data['byrmnthtot']['MBM'][$m])?$data['byrmnthtot']['MBM'][$m]->o_sah:0;
                    $ceil_o_sah = isset($data['byrmnthtot']['CEIL'][$m])?$data['byrmnthtot']['CEIL'][$m]->o_sah:0;
                    $aql_o_sah = isset($data['byrmnthtot']['AQL'][$m])?$data['byrmnthtot']['AQL'][$m]->o_sah:0;
                @endphp
                <b>{{ ($mbm_o_sah+$ceil_o_sah+$aql_o_sah) }}</b>
            </td>
        @endforeach

        <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
        @php
            $sahTotal=0;
            foreach ($data['byrTotal'] as $keunit => $sahData) {
                if(in_array($keunit, ['MBM', 'CEIL', 'AQL'])){
                    foreach ($sahData as $key => $value) {
                        $sahTotal += (int)$value->sahTotal;
                    }
                }
            }
        @endphp
        <td class="text-center" style="background: #c6e0f5; border:1px solid #95c5ed;text-align: center;">{{$sahTotal}}</td>
    </tr>

    <tr>
        <td style="background: #d6d8db; border:1px solid #b3b7bb;">G.Cap.SAH</td>
        <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
        @foreach ($data['months'] as $mkey => $m)
            <td class="text-center tr-right-border" colspan="3" style="background: #d6d8db; border:1px solid #b3b7bb;border-right: 2px solid #70ddf5;text-align: center;">
                @php
                    $mbm_c_qty = isset($data['reserveNdevi']['MBM'][$m])?$data['reserveNdevi']['MBM'][$m]->c_qty:0;
                    $ceil_c_qty = isset($data['reserveNdevi']['CEIL'][$m])?$data['reserveNdevi']['CEIL'][$m]->c_qty:0;
                    $aql_c_qty = isset($data['reserveNdevi']['AQL'][$m])?$data['reserveNdevi']['AQL'][$m]->c_qty:0;
                @endphp
                <b>{{ ($mbm_c_qty+$ceil_c_qty+$aql_c_qty) }}</b>
                
            </td>
        @endforeach

        <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
        <td class="text-center" style="background: #d6d8db; border:1px solid #b3b7bb;text-align: center;">
            @php
                $cTotal=0;
                foreach ($data['reserveNdevi'] as $keunit => $cData) {
                    if(in_array($keunit, ['MBM', 'CEIL', 'AQL'])){
                        foreach ($cData as $key => $value) {
                            $cTotal += (int)$value->c_qty;
                        }
                    }
                    
                }
            @endphp
            {{ $cTotal }}
        </td>
    </tr>
    <tr >
        <td style="background: #fffacc; border:1px solid #e0d994; border-bottom:2px solid #e0d994;">G.CAPACITY(%)</td>
        <td class="empt-cell" style="border-bottom: 1px solid white;"></td>
        @foreach ($data['months'] as $mkey => $m)
            @php
                $mbm_o_sah = isset($data['byrmnthtot']['MBM'][$m])?$data['byrmnthtot']['MBM'][$m]->o_sah:0;
                $ceil_o_sah = isset($data['byrmnthtot']['CEIL'][$m])?$data['byrmnthtot']['CEIL'][$m]->o_sah:0;
                $aql_o_sah = isset($data['byrmnthtot']['AQL'][$m])?$data['byrmnthtot']['AQL'][$m]->o_sah:0;
                $totalOrdSah = ($mbm_o_sah+$ceil_o_sah+$aql_o_sah);
                
                $mbm_c_qty = isset($data['reserveNdevi']['MBM'][$m])?$data['reserveNdevi']['MBM'][$m]->c_qty:0;
                $ceil_c_qty = isset($data['reserveNdevi']['CEIL'][$m])?$data['reserveNdevi']['CEIL'][$m]->c_qty:0;
                $aql_c_qty = isset($data['reserveNdevi']['AQL'][$m])?$data['reserveNdevi']['AQL'][$m]->c_qty:0;
                $totalCapSah = ($mbm_c_qty+$ceil_c_qty+$aql_c_qty);
                $capacityPer = 0;
                if($totalCapSah > 0 && $totalOrdSah > 0){
                    $capacityPer = round((($totalOrdSah/$totalCapSah) * 100));
                }
                
            @endphp
            @if($capacityPer > 100)
                <td class="text-center tr-right-border" colspan="3" style="color: red;background: #fffacc; border:1px solid #e0d994;border-bottom:2px solid #e0d994;border-right: 2px solid #70ddf5;text-align: center;"><b>{{ $capacityPer }}%</b></td>
            @else
                <td class="text-center tr-right-border" colspan="3" style="background: #fffacc; border:1px solid #e0d994;border-bottom:2px solid #e0d994;border-right: 2px solid #70ddf5;text-align: center;">{{ $capacityPer }}%</td>
            @endif
        @endforeach


        <td class="empt-cell" style="border-bottom: 1px solid white;"></td>
        @php
            $totalCapaPer = 0;
            if($sahTotal > 0 && $cTotal > 0){
                $totalCapaPer = round((($sahTotal/$cTotal) * 100));
            }
        @endphp
        @if ($totalCapaPer > 100)
            <td class="text-center" style="color: red;background: #fffacc; border:1px solid #e0d994;border-bottom:2px solid #e0d994;text-align: center;">{{ $totalCapaPer }}%</td>
        @else
            <td class="text-center" style="background: #fffacc; border:1px solid #e0d994;border-bottom:2px solid #e0d994;text-align: center;">{{  $totalCapaPer }}%</td>
        @endif
    </tr>
    <tr>
        <td colspan="{{ (count($data['months']) * 3) + 4 }}" style="height:20px;border: 1px solid white;"></td>
    </tr>
    @endif
    @foreach ($data['report_other_unit'] as $u => $unitData)
        <tr>
            <th rowspan="2" class="table-customization" style="text-align: left !important; color: white;padding-left:10px;">{{ $u }}</th>
            <th rowspan="2" class="empty-cell" style="border-bottom: 1px solid white;"></th>

            @foreach ($data['months'] as $mkey => $m)
                <th colspan="3" class="table-customization tr-right-border" style="text-align: center; color: white;border-right: 2px solid #70ddf5;">{{ $m }}</th>
            @endforeach


            <th rowspan="2" class="empty-cell" style="border-bottom: 1px solid white;"></th>
            <th rowspan="2" class="table-customization" style="text-align: center; color: white;">Total</th>
        </tr>
        <tr>
            @foreach ($data['months'] as $mkey => $m)
                <th class="table-customization " style="text-align: center; color: white;">Res.</th>
                <th class="table-customization " style="text-align: center; color: white;">Act.</th>
                <th class="table-customization tr-right-border" style="text-align: center; color: white;border-right: 2px solid #70ddf5;">Var.</th>
            @endforeach
        </tr>

        @foreach ($unitData as $b => $d)

            <tr>

                <td>{{ $b }}</td>
                <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
                @foreach ($d as $bmkey => $bm)

                    <td class="text-center text-blue5" style="text-align: center;">{{ $bm->r_qty }}</td>
                    <td class="text-center" style="text-align: center;"><b>{{ $bm->o_qty }}</b></td>
                    @if((int)($bm->per_divi) > 5)
                        @if ($bm->d_qty < 0)
                            @if (!in_array($bm->month, $data['reqMonth']))
                                <td class="text-center tr-right-border" style="color:red;border-right: 2px solid #70ddf5;text-align: center;">({{ abs($bm->d_qty) }})</td>
                            @else
                                <td class="text-center text-blue5 tr-right-border" style="border-right: 2px solid #70ddf5;text-align: center;">({{ abs($bm->d_qty) }})</td>
                            @endif
                        @else
                            <td class="text-center text-blue5 tr-right-border" style="border-right: 2px solid #70ddf5;text-align: center;">{{ $bm->d_qty }}</td>
                        @endif
                    @else
                    <td class="text-center text-blue5 tr-right-border" style="border-right: 2px solid #70ddf5;"></td>
                    @endif
                @endforeach

                <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
                <td class="text-center" style="text-align: center;">{{ $data['byrTotal'][$u][$b]->bTotal??0 }}</td>
            </tr>
        @endforeach
        <tr>
            <td style="background: #c7eed8; border:1px solid #98dfb6;">TOTAL</td>
            <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
            @foreach ($data['months'] as $m)


                <td class="text-center text-blue5" style="background: #c7eed8; border:1px solid #98dfb6;text-align: center;">
                    <b>{{isset($data['reserveNdevi'][$u][$m])?$data['reserveNdevi'][$u][$m]->r_qty:0}}</b>
                </td>
                <td class="text-center" style="background: #c7eed8; border:1px solid #98dfb6;text-align: center;">
                    <b>{{
                        $data['byrmnthtot'][$u][$m]->o_qty
                    }}</b>
                </td>
                @php
                    $d_qty = isset($data['reserveNdevi'][$u][$m]) ? (int)$data['reserveNdevi'][$u][$m]->d_qty : 0;
                @endphp
                @if ($d_qty< 0)
                    @if (!in_array($m, $data['reqMonth']))
                        <td class="text-center tr-right-border" style="color:red;background: #c7eed8; border:1px solid #98dfb6;border-right: 2px solid #70ddf5;text-align: center;">({{ abs($d_qty) }})</td>
                    @else
                        <td class="text-center text-blue5 tr-right-border" style="background: #c7eed8; border:1px solid #98dfb6;border-right: 2px solid #70ddf5;text-align: center;">({{ abs($d_qty) }})</td>
                    @endif
                @else
                    <td class="text-center text-blue5 tr-right-border" style="background: #c7eed8; border:1px solid #98dfb6;border-right: 2px solid #70ddf5;text-align: center;">{{ abs($d_qty) }}</td>
                @endif
            @endforeach
            <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
            <td  class="text-center" style="background: #c7eed8; border:1px solid #98dfb6;text-align: center;">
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
            <td style="background: #c6e0f5; border:1px solid #95c5ed;">Act.SAH</td>
            <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
            @foreach ($data['months'] as $mkey => $m)
                <td class="text-center tr-right-border" colspan="3" style="background: #c6e0f5; border:1px solid #95c5ed;border-right: 2px solid #70ddf5;text-align: center;">
                    <b>{{$data['byrmnthtot'][$u][$m]->o_sah}}</b>
                </td>
            @endforeach

            <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
            @php
                $sahTotal=0;
                foreach ($data['byrTotal'][$u] as $sahData) {
                    $sahTotal += (int)$sahData->sahTotal;
                }
            @endphp
            <td class="text-center" style="background: #c6e0f5; border:1px solid #95c5ed;text-align: center;">{{$sahTotal}}</td>
        </tr>

        <tr>
            <td style="background: #d6d8db; border:1px solid #b3b7bb;">Cap.SAH</td>
            <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
            @foreach ($data['months'] as $mkey => $m)
                <td class="text-center tr-right-border" colspan="3" style="background: #d6d8db; border:1px solid #b3b7bb;border-right: 2px solid #70ddf5;text-align: center;">
                    <b>{{isset($data['reserveNdevi'][$u][$m])?$data['reserveNdevi'][$u][$m]->c_qty:0}}</b>
                </td>
            @endforeach

            <td class="empty-cell" style="border-bottom: 1px solid white;"></td>
            <td class="text-center" style="background: #d6d8db; border:1px solid #b3b7bb;text-align: center;">
                {{$data['reserveNdeviSum'][$u] ? $data['reserveNdeviSum'][$u]->c_sum_qty : 0}}
            </td>
        </tr>
        <tr >
            <td style="background: #fffacc; border:1px solid #e0d994; border-bottom:2px solid #e0d994;">CAPACITY(%)</td>
            <td class="empt-cell" style="border-bottom: 1px solid white;"></td>
            @foreach ($data['months'] as $mkey => $m)
                @if(isset($data['reserveNdevi'][$u][$m]) && $data['reserveNdevi'][$u][$m]->over_booked == true)
                    <td class="text-center tr-right-border" colspan="3" style="color: red;background: #fffacc; border:1px solid #e0d994;border-bottom:2px solid #e0d994;border-right: 2px solid #70ddf5;text-align: center;"><b>{{$data['reserveNdevi'][$u][$m]->booking_percentage??0}}%</b></td>
                @else
                    <td class="text-center tr-right-border" colspan="3" style="background: #fffacc; border:1px solid #e0d994;border-bottom:2px solid #e0d994;border-right: 2px solid #70ddf5;text-align: center;">{{$data['reserveNdevi'][$u][$m]->booking_percentage??0}}%</td>
                @endif
            @endforeach


            <td class="empt-cell" style="border-bottom: 1px solid white;"></td>
            @if ($data['reserveNdeviSum'][$u]->over_booked === true)
                <td class="text-center" style="color: red;background: #fffacc; border:1px solid #e0d994;border-bottom:2px solid #e0d994;text-align: center;">{{$data['reserveNdeviSum'][$u]->booking_percentage}}%</td>
            @else
                <td class="text-center" style="background: #fffacc; border:1px solid #e0d994;border-bottom:2px solid #e0d994;text-align: center;">{{$data['reserveNdeviSum'][$u]->booking_percentage??0}}%</td>
            @endif
        </tr>
        <tr>
            <td colspan="{{ (count($data['months']) * 3) + 4 }}" style="height:20px;border: 1px solid white;"></td>
        </tr>
    @endforeach
</table>
</body>
</html>