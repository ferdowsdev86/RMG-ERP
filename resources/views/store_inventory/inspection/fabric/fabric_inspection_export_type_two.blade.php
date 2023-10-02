@php
$no_of_wash = $export['inspection_data'][0]->wash_data->count();
@endphp

<table>
    <thead>
        <tr>
            <td colspan="9" style="font-size: larger;">
                <b>{{ $export['gate']->unit_name }}</b>
            </td>
        </tr>
        <tr>
            <td colspan="5" style="border-bottom:double;">
                <b>SHRINKAGE TEST &amp; SHADE BAND REPORT .</b>
            </td>
            <td colspan="2">
            </td>
            <td style="font-size: large;text-align: right;">
                <b>Package:</b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['gate']->package }}&nbsp;{{ $export['gate']->pkg_uom_name }}
                </b>
            </td>
        </tr>
        <tr>
            <td style="font-size: large;">
                <b>
                    Date:
                </b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['gate']->current_date }}
                </b>
            </td>
            <td></td>
            <td style="font-size: large;background: #ffff00;">
                <b>
                    Gmt&nbsp;Qty:
                </b>
            </td>
            <td>
                <b>
                    {{ $export['additional_info']->garments_qty??null }}
                </b>
            </td>
            <td colspan="2">
            </td>
            <td style="font-size: large;text-align: right;">
                <b>Fabric&nbsp;Qnty:</b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['inspection_data']->sum('inv_yds') }}&nbsp;Yds
                </b>
            </td>
            <td> </td>
            
        </tr>
        {{-- <tr></tr>
        <tr></tr> --}}
        {{-- dd()  --}}
    
          @foreach ($export['shrinkageGroupData'] as $value )
                    <tr>
                        {{-- <td colspan = "13"> </td> --}}
                        <td colspan="11" style=" font-weight: bold;">
                        </td>
                        @if ($no_of_wash==1)
                        <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                            {{$value}}
                        </td>
                        
                        @else
                        <td colspan="{{ (4*($no_of_wash-1)) }}"></td>
                        <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                            {{$value}}
                        </td>
                        @endif
                       
                   </tr>
             @endforeach

        <tr>
            <td style="font-size: large;">
                <b>
                    Buyer:
                </b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['gate']->buyer_name }}
                </b>
            </td>
            <td style="font-size: large;background:#ffd966;">
                <b>
                    {{ $export['gate']->buyer_name }}
                </b>
            </td>
            <td style="font-size: large;background: #ffff00;">
                <b>
                    Group&nbsp;Qty:
                </b>
            </td>
            <td>
                <b>
                    {{ $export['additional_info']->group_qty??null }}
                </b>
            </td>
            <td>
            </td>
            <td colspan="2" style="font-size: large;text-align: right;">
                <b>Supplier/Mill:</b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['gate']->supplier_name}}
                </b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['inspection_data']->count()}}
                </b>
            </td>
          
        </tr>
        <tr>
            <td style="font-size: large;">
                <b>
                    PC9/Style:
                </b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['additional_info']->pc9_or_style??null }}
                </b>
            </td>
            <td style="font-size: large;">
                <b>

                </b>
            </td>
            <td style="font-size: large;background: #ffff00;">
                <b>
                    Ex&nbsp;Fty&nbsp;Dt:
                </b>
            </td>
            <td>
                <b>
                    {{ $export['additional_info']->ex_factory_dt??null }}
                </b>
            </td>
            <td>
            </td>
            <td colspan="2" style="font-size: large;text-align: right;">
                <b> Wash&nbsp;Detail:</b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['additional_info']->wash_detail??null }}
                </b>
            </td>
        </tr>
        <tr>
            <td style="font-size: large;">
                <b>
                    Invoice#
                </b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['gate']->challan_no }}
                </b>
            </td>
            <td style="font-size: large;">
                <b>

                </b>
            </td>
            <td style="font-size: large;">
                <b>

                </b>
            </td>
            <td></td>
            <td>
            </td>
            <td colspan="2" style="font-size: large;text-align: right;">
                <b>Fabric&nbsp;content:</b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['additional_info']->fabric_content??null }}
                </b>
            </td>
        </tr>
        <tr>
            <td style="font-size: large;">
                <b>
                    Color:
                </b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['gate']->color }}
                </b>
            </td>
            <td style="font-size: large;">
                <b>

                </b>
            </td>
            <td style="font-size: large;background:#ffd966;">
                <b>
                    Season:
                </b>
            </td>
            <td style="font-size: large;background:#ffd966;">
                <b>
                    {{ $export['additional_info']->season??null }}
                </b>
            </td>
            <td>
            </td>
            <td colspan="2" style="font-size: large;text-align: right;">
                <b>Fabric&nbsp;Stretchability:</b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['additional_info']->fabric_stretchability??null }}
                </b>
            </td>
            <td style="font-size: large;background:#ffd966;">
                <b>
                    Fabric&nbsp;weight:
                </b>
            </td>
            <td style="font-size: large;background:#ffd966;">
                <b>
                    {{ $export['additional_info']->fabric_weight??null }}
                </b>
            </td>
            <td></td>
            <td style="font-size: large;background:#ffd966;">
                <b>
                    Fab&nbsp;Art:
                </b>
            </td>
            <td style="font-size: large;background:#ffd966;">
                <b>
                    {{ $export['gate']->art_name }}
                </b>
            </td>
        </tr>
        <tr>
            <th rowspan="2" style="border:solid;background: #92CFFF;">
                <b>ERP &amp; Factory Roll No</b>
            </th>
            <th rowspan="2" style="border:solid;background: #92CFFF;">
                <b>Invoice roll no</b>
            </th>
            <th rowspan="2" style="border:solid;background: #92CFFF;">
                <b>Mtr</b>
            </th>
            <th rowspan="2" style="border:solid;background: #92CFFF;">
                <b>Yds</b>
            </th>
            <th rowspan="2" style="border:solid;background: #92CFFF;">
                <b>Shade</b>
            </th>
            <th rowspan="2" style="border:solid;background: #92CFFF;">
                <b>Shrinkage Group</b>
            </th>
            <th rowspan="2" style="border:solid;background: #92CFFF;">
                <b>C/width</b>
            </th>

            @foreach (range(1, $no_of_wash) as $i )
            <th colspan="4"
                style="border:solid;text-align: center;{{ ($i % 2) == 0 ?  'background:  #ffc000;':'background: #00b0f0;'  }}">
                <b>Wash {{ $i }}</b>
            </th>
            @endforeach
            <th rowspan="2" style="background: #92d050;border:solid;">
                <b>A/W shrinkage % Length</b>
            </th>
            <th rowspan="2" style="background: #92d050;border:solid;">
                <b>A/W shrinkage % Width</b>
            </th>
            <th rowspan="2" style="border:solid;background: #92CFFF;">
                <b>Remarks</b>
            </th>
        </tr>
        <tr>
            @foreach (range(1, $no_of_wash) as $i )
            <th style="background: #00b0f0;border:solid;">
                <b>B/Wash Length</b>
            </th>
            <th style="border:solid;background: #00b0f0">
                <b>B/Wash Width</b>
            </th>
            <th style="border:solid;background: #ffff00">
                <b>A/Wash Length</b>
            </th>
            <th style="border:solid;background: #ffff00">
                <b>A/Wash Width</b>
            </th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach ($export['inspection_data'] as $index => $row)
        <tr>
            <td style="border:solid;">

                <b>{{ $row->roll_no ?? '' }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $row->sup_roll_no ?? '' }}</b>
            </td>
            <td style="border:solid;">
                <b></b>
            </td>
            <td style="border:solid;">
                <b>{{ $row->inv_yds }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $row->shade }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $row->shrinkage_group }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $row->act_width }}</b>
            </td>

            @foreach ($row->wash_data as $w_i=>$wash )
            @php
            $wash=collect($wash);
            @endphp
            <td style="border:solid;">
                <b>{{ $wash['before_wash_length'] }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $wash['before_wash_width'] }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $wash['avg_length'] }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $wash['avg_width'] }}</b>
            </td>
            @endforeach
            <td style="border:solid;">
                <b>{{ $row->avg_shrinkage_length }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $row->avg_shrinkage_width }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $row->remarks }}</b>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@php
// dd('🤪');
@endphp