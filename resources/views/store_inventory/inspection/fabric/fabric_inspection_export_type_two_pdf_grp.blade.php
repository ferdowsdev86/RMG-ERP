<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Fabric Inspection</title>

    {{--
    <link rel="stylesheet" href="{{ asset('/assets/css/bootstrap-5-2-0.css') }}"> --}}
</head>
<style>
    table,
    th,
    td {
        /* border: 1px solid black; */
        border-collapse: collapse;
    }
</style>

<body style="font-size: 8px">
    <div class="container mt-5" style="page-break-after: always;">
        @php
        $no_of_wash = $export['inspection_data'][0]->wash_data->count();
        @endphp

        <table style="width: 100%">
            <thead>
                <tr>
                    <td colspan="9" style="font-size: larger;">
                        <b>{{ $export['gate']->unit_name }}</b>
                    </td>
                    <td colspan="{{ (4*$no_of_wash)+1 }}"></td>
                </tr>
                <tr>
                    <td colspan="5" style="border-bottom:double;">
                        <b>SHRINKAGE TEST &amp; SHADE BAND REPORT .</b>
                    </td>
                    <td colspan="1">
                    </td>
                    <td style="text-align: right;">
                        <b>Package:</b>
                    </td>
                    <td>
                        <b>
                            {{ $export['gate'][0]['package'] }}&nbsp;{{ $export['gate']->pkg_uom_name }}
                        </b>
                    </td>
                    <td colspan="{{ (4*$no_of_wash)+2 }}"></td>
                </tr>
                <tr>
                    <td>
                        <b>
                            Date:
                        </b>
                    </td>
                    <td>
                        <b>
                            {{ $export['gate']->current_date }}
                        </b>
                    </td>
                    <td></td>
                    <td style="background: #ffff00;">
                        <b>
                            Gmt&nbsp;Qty:
                        </b>
                    </td>
                    <td>
                        <b>
                            {{ $export['additional_info']->garments_qty??null }}
                        </b>
                    </td>
                    <td colspan="1">
                    </td>
                    <td style="text-align: right;">
                        <b>Fabric&nbsp;Qnty:</b>
                    </td>
                    <td>
                        <b>
                            {{ $export['inspection_data']->sum('inv_yds') }}&nbsp;Yds
                        </b>
                    </td>
                    <td colspan="{{ (4*$no_of_wash)+2 }}"></td>
                </tr>
                {{-- <tr></tr>
                <tr></tr> --}}

                 @foreach ($export['shrinkageGroupData'] as $value )
                    <tr>
                        {{-- <td colspan = "13"> </td> --}}
                        <td colspan="10" style=" font-weight: bold; border: 1px solid white; border-right: 1px solid black;">
                        </td>
                        @if ($no_of_wash==1)
                        <td colspan="4" style=" font-weight: bold; border: 1px solid black;">
                            {{$value}}
                        </td>
                        @else
                        <td colspan="{{ (4*($no_of_wash-1)) }}"></td>
                        <td colspan="4" style=" font-weight: bold; border: 1px solid black;">
                            {{$value}}
                        </td>
                        @endif
                       
                   </tr>
                 @endforeach

                <tr>
                    <td>
                        <b>
                            Buyer:
                        </b>
                    </td>
                    <td>
                        <b>
                            {{ $export['gate']->buyer_name }}
                        </b>
                    </td>
                    <td>
                        <b></b>
                    </td>
                    <td style="background: #ffff00;">
                        <b>
                            Group Qty:
                        </b>
                    </td>
                    <td>
                        <b>
                            {{ $export['additional_info']->group_qty??null }}
                        </b>
                    </td>

                    <td colspan="2" style="text-align: right;">
                        <b>Supplier / Mill:</b>
                    </td>
                    <td colspan="3">
                        <b>
                            {{ $export['gate']->supplier_name}}
                        </b>
                    </td>
                   
                    <td colspan="{{ (4*$no_of_wash) }}"></td>
                </tr>
                <tr>
                    <td>
                        <b>
                            PC9/Style:
                        </b>
                    </td>
                    <td>
                        <b>
                            {{ $export['additional_info']->pc9_or_style??null }}
                        </b>
                    </td>
                    <td>
                        <b></b>
                    </td>
                    <td style="background: #ffff00;">
                        <b>
                            Ex&nbsp;Fty&nbsp;Dt:
                        </b>
                    </td>
                    <td>
                        <b>
                            {{ $export['additional_info']->ex_factory_dt??null }}
                        </b>
                    </td>
                    <td colspan="2" style="text-align: right;">
                        <b> Wash&nbsp;Detail:</b>
                    </td>
                    <td>
                        <b>
                            {{ $export['additional_info']->wash_detail??null }}
                        </b>
                    </td>
                    <td colspan="{{ (4*$no_of_wash)+2 }}"></td>
                </tr>
                <tr>
                    <td>
                        <b>
                            Orders:
                        </b>
                    </td>
                    <td colspan="3">
                        <b>
                            {{ $export['orders'] }}
                        </b>
                    </td>
                </tr>
                <tr>
                    <td>
                        <b>
                            Invoice#
                        </b>
                    </td>
                    <td>
                        <b>
                            {{ $export['gate'][0]['challan_no'] }}
                        </b>
                    </td>
                    <td>
                        <b>

                        </b>
                    </td>
                    <td>
                        <b>

                        </b>
                    </td>
                    <td></td>
                    <td colspan="2" style="text-align: right;">
                        <b>Fabric&nbsp;content:</b>
                    </td>
                    <td>
                        <b>
                            {{ $export['additional_info']->fabric_content??null }}
                        </b>
                    </td>
                    <td colspan="{{ (4*$no_of_wash)+1 }}"></td>
                </tr>
                <tr>
                    <td>
                        <b>
                            Color:
                        </b>
                    </td>
                    <td>
                        <b>
                            {{ $export['gate']->color }}
                        </b>
                    </td>
                    <td>
                        <b>

                        </b>
                    </td>
                    <td style="background:#ffd966;">
                        <b>
                            Season:
                        </b>
                    </td>
                    <td style="background:#ffd966;">
                        <b>
                            {{ $export['additional_info']->season??null }}
                        </b>
                    </td>
                    <td>
                    </td>
                    <td colspan="2" style="text-align: right;">
                        <b>Fabric&nbsp;Stretchability:</b>
                    </td>
                    <td>
                        <b>
                            {{ $export['additional_info']->fabric_stretchability??null }}
                        </b>
                    </td>
                    <td style="background:#ffd966;">
                        <b>
                            Fabric&nbsp;weight:
                        </b>
                    </td>
                    <td style="background:#ffd966;">
                        <b>
                            {{ $export['additional_info']->fabric_weight??null }}
                        </b>
                    </td>
                    <td></td>
                    <td style="background:#ffd966;">
                        <b>
                            Fab&nbsp;Art:
                        </b>
                    </td>
                    <td style="background:#ffd966;">
                        <b>
                            {{ $export['gate']->art_name }}
                        </b>
                    </td>
                </tr> 
                <tr>
                    <th rowspan="2" style="border:1px solid;background: #92CFFF;">
                        <b>Factory Roll No</b>
                    </th>
                    <th rowspan="2" style="border:1px solid;background: #92CFFF;">
                        <b>Challan No</b>
                    </th>
                    <th rowspan="2" style="border:1px solid;background: #92CFFF;">
                        <b>Invoice roll no</b>
                    </th>
                    <th rowspan="2" style="border:1px solid;background: #92CFFF;">
                        <b>Mtr</b>
                    </th>
                    <th rowspan="2" style="border:1px solid;background: #92CFFF;">
                        <b>Yds</b>
                    </th>
                    <th rowspan="2" style="border:1px solid;background: #92CFFF;">
                        <b>Shade</b>
                    </th>
                    <th rowspan="2" style="border:1px solid;background: #92CFFF;">
                        <b>Shrinkage Group</b>
                    </th>
                    <th rowspan="2" style="border:1px solid;background: #92CFFF;">
                        <b>C/width</b>
                    </th>

                    @foreach (range(1, $no_of_wash) as $i )
                    <th colspan="4"
                        style="border:1px solid;text-align: center;{{ ($i % 2) == 0 ?  'background:  #ffc000;':'background: #00b0f0;'  }}">
                        <b>Wash {{ $i }}</b>
                    </th>
                    @endforeach
                    <th rowspan="2" style="background: #92d050;border:1px solid;">
                        <b>A/W shrinkage % Length</b>
                    </th>
                    <th rowspan="2" style="background: #92d050;border:1px solid;">
                        <b>A/W shrinkage % Width</b>
                    </th>
                    <th rowspan="2" style="border:1px solid;background: #92CFFF;">
                        <b>Remarks</b>
                    </th>
                </tr>
                <tr>
                    @foreach (range(1, $no_of_wash) as $i )
                    <th style="background: #00b0f0;border:1px solid;">
                        <b>B/Wash Length</b>
                    </th>
                    <th style="border:1px solid;background: #00b0f0">
                        <b>B/Wash Width</b>
                    </th>
                    <th style="border:1px solid;background: #ffff00">
                        <b>A/Wash Length</b>
                    </th>
                    <th style="border:1px solid;background: #ffff00">
                        <b>A/Wash Width</b>
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($export['inspection_data'] as $index => $row)
                <tr>
                    <td style="border:1px solid;">
                        <b>{{ $row->roll_no ?? '' }}</b>
                    </td>
                    <td style="border:1px solid;">
                        <b>{{ $row->challan_no ?? '' }}</b>
                    </td>
                    <td style="border:1px solid;">
                        <b>{{ $row->sup_roll_no ?? '' }}</b>
                    </td>
                    <td style="border:1px solid;">
                        <b></b>
                    </td>
                    <td style="border:1px solid;">
                        <b>{{ $row->inv_yds }}</b>
                    </td>
                    <td style="border:1px solid;">
                        <b>{{ $row->shade }}</b>
                    </td>
                    <td style="border:1px solid;">
                        <b>{{ $row->shrinkage_group }}</b>
                    </td>
                    <td style="border:1px solid;">
                        <b>{{ $row->act_width }}</b>
                    </td>

                    @foreach ($row->wash_data as $w_i=>$wash )
                    @php
                    $wash=collect($wash);
                    @endphp
                    <td style="border:1px solid;">
                        <b>{{ $wash['before_wash_length'] }}</b>
                    </td>
                    <td style="border:1px solid;">
                        <b>{{ $wash['before_wash_width'] }}</b>
                    </td>
                    <td style="border:1px solid;">
                        <b>{{ $wash['avg_length'] }}</b>
                    </td>
                    <td style="border:1px solid;">
                        <b>{{ $wash['avg_width'] }}</b>
                    </td>
                    @endforeach
                    <td style="border:1px solid;">
                        <b>{{ $row->avg_shrinkage_length }}</b>
                    </td>
                    <td style="border:1px solid;">
                        <b>{{ $row->avg_shrinkage_width }}</b>
                    </td>
                    <td style="border:1px solid;">
                        <b>{{ $row->remarks }}</b>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>
        <p style="text-align: center;font-size:large;border-bottom:double;">SHRINKAGE SUMMARY REPORT</p>
        
        <table style="width: 100%;text-align: center;">
            <thead>

                <tr>
                    <th style="border:1px solid;background: #92CFFF;">
                        <b>Shrinkage Group</b>
                    </th>
                    <th style="border:1px solid;background: #92CFFF;">
                        <b>Shade</b>
                    </th>
                    <th style="border:1px solid;background: #92CFFF;">
                        <b>C/width</b>
                    </th>
                    <th style="border:1px solid;background: #92CFFF;">
                        <b>Count of roll</b>
                    </th>
                    <th style="border:1px solid;background: #92CFFF;">
                        <b>Sum of Yds</b>
                    </th>
                </tr>

            </thead>
            <tbody>
                @php
                $grand_count_total = 0;
                $grand_inv_yds_total = 0;
                @endphp
                @foreach ($export['pivot_data'] as $index => $shrinkage_group)
                @php
                $i =0;
                $shinkage_count_total = 0;
                $shinkage_inv_yds_total = 0;
                @endphp
                @foreach ($shrinkage_group as $shade_k => $shade)
                @php
                $j =0;
                $cut_count_total = 0;
                $cut_inv_yds_total = 0;
                @endphp
                @foreach ($shade as $cut_k => $cut)
                @php
                $cut_count_total += $cut->count();
                $cut_inv_yds_total +=$cut->sum('inv_yds');
                @endphp
                <tr>
                    <td style="border:1px solid;">
                        <b>{{ $i==0&&$j==0?$index : '' }}</b>
                    </td>
                    <td style="border:1px solid;">
                        <b>{{ $j==0?$shade_k : '' }}</b>
                    </td>
                    <td style="border:1px solid;">
                        <b>{{ $cut_k??'' }}</b>
                    </td>
                    <td style="border:1px solid;">
                        <b> {{$cut->count()}} </b>
                    </td>
                    <td style="border:1px solid;">
                        <b>{{ $cut->sum('inv_yds') }} </b>
                    </td>
                </tr>
                @php
                $j++;
                @endphp
                @endforeach

                @php
                $i++;
                @endphp
                <tr>
                    <td style="border:1px solid;">
                        <b></b>
                    </td>
                    <td style="border:1px solid;background:#FFECAF;">
                        <b>{{ $shade_k. ' Total' }}</b>
                    </td>
                    <td style="border:1px solid;background:#FFECAF;">
                        <b></b>
                    </td>
                    <td style="border:1px solid;background:#FFECAF;">
                        <b>{{ $cut_count_total }}</b>
                    </td>
                    <td style="border:1px solid;background:#FFECAF;">
                        <b>{{ $cut_inv_yds_total }}</b>
                    </td>
                </tr>
                @php
                $shinkage_count_total += $cut_count_total;
                $shinkage_inv_yds_total += $cut_inv_yds_total;
                @endphp
                @endforeach
                <tr>
                    <td style="border:1px solid;background:#FFB07F;">
                        <b>{{ $index.' Total' ?? '' }}</b>
                    </td>
                    <td style="border:1px solid;background:#FFB07F;">
                        <b></b>
                    </td>
                    <td style="border:1px solid;background:#FFB07F;">
                        <b></b>
                    </td>
                    <td style="border:1px solid;background:#FFB07F;">
                        <b>{{ $shinkage_count_total }}</b>
                    </td>
                    <td style="border:1px solid;background:#FFB07F;">
                        <b>{{ $shinkage_inv_yds_total }}</b>
                    </td>
                </tr>
                @php
                $grand_count_total += $shinkage_count_total;
                $grand_inv_yds_total += $shinkage_inv_yds_total;
                @endphp
                @endforeach
                <tr>
                    <td style="border:1px solid;background:#F79BD3;">
                        <b>Grand Total</b>
                    </td>
                    <td style="border:1px solid;background:#F79BD3;">
                        <b></b>
                    </td>
                    <td style="border:1px solid;background:#F79BD3;">
                        <b></b>
                    </td>
                    <td style="border:1px solid;background:#F79BD3;">
                        <b>{{ $grand_count_total }}</b>
                    </td>
                    <td style="border:1px solid;background:#F79BD3;">
                        <b>{{ $grand_inv_yds_total }}</b>
                    </td>
                </tr>
            </tbody>
        </table>
        @php
        // dd('🤪');
        @endphp
    </div>
</body>

</html>
@php
// dd('🤪');
@endphp