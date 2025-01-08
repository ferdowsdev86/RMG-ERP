@php
    $no_of_wash = $export['inspection_data'][0]->wash_data->count();
@endphp

<table>
    <thead>

        <tr>
            <td colspan="9" style="font-size: larger; font-size: 20px;">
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
                    {{ $export['gate'][0]['package'] }}&nbsp;{{ $export['gate']->pkg_uom_name }}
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
                    {{ isset($export['additional_info']) && isset($export['additional_info']->garments_qty) ? $export['additional_info']->garments_qty : null }}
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
        {{-- dd() --}}
        @if (collect($export['shrinkageGroupData'])->count() > 3)
            @php
                $shrinkageGroupDataArray = collect($export['shrinkageGroupData'])->toArray();
                $shrinkageGroupDataFirstPart = array_slice(
                    $shrinkageGroupDataArray,
                    0,
                    count($shrinkageGroupDataArray) - 3,
                );
                $shrinkageGroupDataLastPart = array_slice(
                    $shrinkageGroupDataArray,
                    count($shrinkageGroupDataArray) - 3,
                    3,
                );
            @endphp
            @foreach ($shrinkageGroupDataFirstPart as $value)
                <tr>
                    <td colspan="11" style=" font-weight: bold;"></td>
                    @if ($no_of_wash == 1)
                        <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                            {{ $value }}
                        </td>
                    @else
                        <td colspan="{{ 4 * ($no_of_wash - 1) }}"></td>
                        <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                            {{ $value }}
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
                        {{ isset($export['additional_info']) && isset($export['additional_info']->group_qty) ? $export['additional_info']->group_qty : null }}
                    </b>
                </td>
                <td>
                </td>
                <td colspan="2" style="font-size: large;text-align: right;">
                    <b>Supplier/Mill:</b>
                </td>
                <td colspan="2" style="font-size: large;">
                    <b>
                        {{ $export['gate']->supplier_name }}
                    </b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ $export['inspection_data']->count() }}
                    </b>
                </td>
                @if ($no_of_wash == 1)
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                        {{ $shrinkageGroupDataLastPart[0] }}
                    </td>
                @else
                    <td colspan="{{ 4 * ($no_of_wash - 1) }}"></td>
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                        {{ $shrinkageGroupDataLastPart[0] }}
                    </td>
                @endif

            </tr>
            <tr>
                <td style="font-size: large;">
                    <b>
                        PC9/Style:
                    </b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ isset($export['additional_info']) && isset($export['additional_info']->pc9_or_style) ? $export['additional_info']->pc9_or_style : null }}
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
                        {{ isset($export['additional_info']) && isset($export['additional_info']->ex_factory_dt) ? $export['additional_info']->ex_factory_dt : null }}
                    </b>
                </td>
                <td>
                </td>
                <td colspan="2" style="font-size: large;text-align: right;">
                    <b> Wash&nbsp;Detail:</b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ isset($export['additional_info']) && isset($export['additional_info']->wash_detail) ? $export['additional_info']->wash_detail : null }}
                    </b>
                </td>
                <td colspan="2"></td>
                @if ($no_of_wash == 1)
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                        {{ $shrinkageGroupDataLastPart[1] ?? '' }}
                    </td>
                @else
                    <td colspan="{{ 4 * ($no_of_wash - 1) }}"></td>
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                        {{ $shrinkageGroupDataLastPart[1] ?? '' }}
                    </td>
                @endif
            </tr>
            @if (strpos($export['orders'], ',') == false)
                <tr>
                    <td style="font-size: large;">
                        <b>
                            Orders:
                        </b>
                    </td>
                    <td style="font-size: large;">
                        <b>
                            {{ $export['orders'] }}
                        </b>
                    </td>
                </tr>
            @endif
            <tr>
                <td style="font-size: large;">
                    <b>
                        Invoice#
                    </b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ $export['gate'][0]['challan_no'] }}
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
                        {{ isset($export['additional_info']) && isset($export['additional_info']->fabric_content) ? $export['additional_info']->fabric_content : null }}
                    </b>
                </td>
                <td colspan="2"></td>
                @if ($no_of_wash == 1)
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                        {{ $shrinkageGroupDataLastPart[2] ?? '' }}
                    </td>
                @else
                    <td colspan="{{ 4 * ($no_of_wash - 1) }}"></td>
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                        {{ $shrinkageGroupDataLastPart[2] ?? '' }}
                    </td>
                @endif
            </tr>
        @elseif (collect($export['shrinkageGroupData'])->count() == 3)
            @php
                $shrinkageGroupDataArray = collect($export['shrinkageGroupData'])
                    ->values()
                    ->toArray();
            @endphp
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
                        {{ isset($export['additional_info']) && isset($export['additional_info']->group_qty) ? $export['additional_info']->group_qty : null }}
                    </b>
                </td>
                <td>
                </td>
                <td colspan="2" style="font-size: large;text-align: right;">
                    <b>Supplier/Mill:</b>
                </td>
                <td colspan="2" style="font-size: large;">
                    <b>
                        {{ $export['gate']->supplier_name }}
                    </b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ $export['inspection_data']->count() }}
                    </b>
                </td>
                @if ($no_of_wash == 1)
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                        {{ $shrinkageGroupDataArray[0] }}
                    </td>
                @else
                    <td colspan="{{ 4 * ($no_of_wash - 1) }}"></td>
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                        {{ $shrinkageGroupDataArray[0] }}
                    </td>
                @endif

            </tr>
            <tr>
                <td style="font-size: large;">
                    <b>
                        PC9/Style:
                    </b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ isset($export['additional_info']) && isset($export['additional_info']->pc9_or_style) ? $export['additional_info']->pc9_or_style : null }}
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
                        {{ isset($export['additional_info']) && isset($export['additional_info']->ex_factory_dt) ? $export['additional_info']->ex_factory_dt : null }}
                    </b>
                </td>
                <td>
                </td>
                <td colspan="2" style="font-size: large;text-align: right;">
                    <b> Wash&nbsp;Detail:</b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ isset($export['additional_info']) && isset($export['additional_info']->wash_detail) ? $export['additional_info']->wash_detail : null }}
                    </b>
                </td>
                <td colspan="2"></td>
                @if ($no_of_wash == 1)
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                        {{ $shrinkageGroupDataArray[1] ?? '' }}
                    </td>
                @else
                    <td colspan="{{ 4 * ($no_of_wash - 1) }}"></td>
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                        {{ $shrinkageGroupDataArray[1] ?? '' }}
                    </td>
                @endif
            </tr>
            @if (strpos($export['orders'], ',') == false)
                <tr>
                    <td style="font-size: large;">
                        <b>
                            Orders:
                        </b>
                    </td>
                    <td style="font-size: large;">
                        <b>
                            {{ $export['orders'] }}
                        </b>
                    </td>
                </tr>
            @endif
            <tr>
                <td style="font-size: large;">
                    <b>
                        Invoice#
                    </b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ $export['gate'][0]['challan_no'] }}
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
                        {{ isset($export['additional_info']) && isset($export['additional_info']->fabric_content) ? $export['additional_info']->fabric_content : null }}
                    </b>
                </td>
                <td colspan="2"></td>
                @if ($no_of_wash == 1)
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                        {{ $shrinkageGroupDataArray[2] ?? '' }}
                    </td>
                @else
                    <td colspan="{{ 4 * ($no_of_wash - 1) }}"></td>
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                        {{ $shrinkageGroupDataArray[2] ?? '' }}
                    </td>
                @endif
            </tr>
        @elseif (collect($export['shrinkageGroupData'])->count() == 2)
            @php
                $shrinkageGroupDataArray = collect($export['shrinkageGroupData'])
                    ->values()
                    ->toArray();
            @endphp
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
                        {{ isset($export['additional_info']) && isset($export['additional_info']->group_qty) ? $export['additional_info']->group_qty : null }}
                    </b>
                </td>
                <td>
                </td>
                <td colspan="2" style="font-size: large;text-align: right;">
                    <b>Supplier/Mill:</b>
                </td>
                <td colspan="2" style="font-size: large;">
                    <b>
                        {{ $export['gate']->supplier_name }}
                    </b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ $export['inspection_data']->count() }}
                    </b>
                </td>
                @if ($no_of_wash == 1)
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                    </td>
                @else
                    <td colspan="{{ 4 * ($no_of_wash - 1) }}"></td>
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                    </td>
                @endif

            </tr>
            <tr>
                <td style="font-size: large;">
                    <b>
                        PC9/Style:
                    </b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ isset($export['additional_info']) && isset($export['additional_info']->pc9_or_style) ? $export['additional_info']->pc9_or_style : null }}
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
                        {{ isset($export['additional_info']) && isset($export['additional_info']->ex_factory_dt) ? $export['additional_info']->ex_factory_dt : null }}
                    </b>
                </td>
                <td>
                </td>
                <td colspan="2" style="font-size: large;text-align: right;">
                    <b> Wash&nbsp;Detail:</b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ isset($export['additional_info']) && isset($export['additional_info']->wash_detail) ? $export['additional_info']->wash_detail : null }}
                    </b>
                </td>
                <td colspan="2"></td>
                @if ($no_of_wash == 1)
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                        {{ $shrinkageGroupDataArray[0] }}
                    </td>
                @else
                    <td colspan="{{ 4 * ($no_of_wash - 1) }}"></td>
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                        {{ $shrinkageGroupDataArray[0] ?? '' }}
                    </td>
                @endif
            </tr>
            @if (strpos($export['orders'], ',') == false)
                <tr>
                    <td style="font-size: large;">
                        <b>
                            Orders:
                        </b>
                    </td>
                    <td style="font-size: large;">
                        <b>
                            {{ $export['orders'] }}
                        </b>
                    </td>
                </tr>
            @endif
            <tr>
                <td style="font-size: large;">
                    <b>
                        Invoice#
                    </b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ $export['gate'][0]['challan_no'] }}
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
                        {{ isset($export['additional_info']) && isset($export['additional_info']->fabric_content) ? $export['additional_info']->fabric_content : null }}
                    </b>
                </td>
                <td colspan="2"></td>
                @if ($no_of_wash == 1)
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                        {{ $shrinkageGroupDataArray[1] ?? '' }}
                    </td>
                @else
                    <td colspan="{{ 4 * ($no_of_wash - 1) }}"></td>
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                        {{ $shrinkageGroupDataArray[1] ?? '' }}
                    </td>
                @endif
            </tr>
        @elseif (collect($export['shrinkageGroupData'])->count() == 1)
            @php
                $shrinkageGroupDataArray = collect($export['shrinkageGroupData'])
                    ->values()
                    ->toArray();
            @endphp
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
                        {{ isset($export['additional_info']) && isset($export['additional_info']->group_qty) ? $export['additional_info']->group_qty : null }}
                    </b>
                </td>
                <td>
                </td>
                <td colspan="2" style="font-size: large;text-align: right;">
                    <b>Supplier/Mill:</b>
                </td>
                <td colspan="2" style="font-size: large;">
                    <b>
                        {{ $export['gate']->supplier_name }}
                    </b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ $export['inspection_data']->count() }}
                    </b>
                </td>
                @if ($no_of_wash == 1)
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                    </td>
                @else
                    <td colspan="{{ 4 * ($no_of_wash - 1) }}"></td>
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                    </td>
                @endif

            </tr>
            <tr>
                <td style="font-size: large;">
                    <b>
                        PC9/Style:
                    </b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ isset($export['additional_info']) && isset($export['additional_info']->pc9_or_style) ? $export['additional_info']->pc9_or_style : null }}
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
                        {{ isset($export['additional_info']) && isset($export['additional_info']->ex_factory_dt) ? $export['additional_info']->ex_factory_dt : null }}
                    </b>
                </td>
                <td>
                </td>
                <td colspan="2" style="font-size: large;text-align: right;">
                    <b> Wash&nbsp;Detail:</b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ isset($export['additional_info']) && isset($export['additional_info']->wash_detail) ? $export['additional_info']->wash_detail : null }}
                    </b>
                </td>
                <td colspan="2"></td>
                @if ($no_of_wash == 1)
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                    </td>
                @else
                    <td colspan="{{ 4 * ($no_of_wash - 1) }}"></td>
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                    </td>
                @endif
            </tr>
            @if (strpos($export['orders'], ',') == false)
                <tr>
                    <td style="font-size: large;">
                        <b>
                            Orders:
                        </b>
                    </td>
                    <td style="font-size: large;">
                        <b>
                            {{ $export['orders'] }}
                        </b>
                    </td>
                </tr>
            @endif
            <tr>
                <td style="font-size: large;">
                    <b>
                        Invoice#
                    </b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ $export['gate'][0]['challan_no'] }}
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
                        {{ isset($export['additional_info']) && isset($export['additional_info']->fabric_content) ? $export['additional_info']->fabric_content : null }}
                    </b>
                </td>
                <td colspan="2"></td>
                @if ($no_of_wash == 1)
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                        {{ $shrinkageGroupDataArray[0] }}
                    </td>
                @else
                    <td colspan="{{ 4 * ($no_of_wash - 1) }}"></td>
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                        {{ $shrinkageGroupDataArray[0] ?? '' }}
                    </td>
                @endif
            </tr>
        @else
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
                        {{ isset($export['additional_info']) && isset($export['additional_info']->group_qty) ? $export['additional_info']->group_qty : null }}
                    </b>
                </td>
                <td>
                </td>
                <td colspan="2" style="font-size: large;text-align: right;">
                    <b>Supplier/Mill:</b>
                </td>
                <td colspan="2" style="font-size: large;">
                    <b>
                        {{ $export['gate']->supplier_name }}
                    </b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ $export['inspection_data']->count() }}
                    </b>
                </td>
                @if ($no_of_wash == 1)
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                    </td>
                @else
                    <td colspan="{{ 4 * ($no_of_wash - 1) }}"></td>
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                    </td>
                @endif

            </tr>
            <tr>
                <td style="font-size: large;">
                    <b>
                        PC9/Style:
                    </b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ isset($export['additional_info']) && isset($export['additional_info']->pc9_or_style) ? $export['additional_info']->pc9_or_style : null }}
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
                        {{ isset($export['additional_info']) && isset($export['additional_info']->ex_factory_dt) ? $export['additional_info']->ex_factory_dt : null }}
                    </b>
                </td>
                <td>
                </td>
                <td colspan="2" style="font-size: large;text-align: right;">
                    <b> Wash&nbsp;Detail:</b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ isset($export['additional_info']) && isset($export['additional_info']->wash_detail) ? $export['additional_info']->wash_detail : null }}
                    </b>
                </td>
                <td colspan="2"></td>
                @if ($no_of_wash == 1)
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                    </td>
                @else
                    <td colspan="{{ 4 * ($no_of_wash - 1) }}"></td>
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                    </td>
                @endif
            </tr>
            @if (strpos($export['orders'], ',') == false)
                <tr>
                    <td style="font-size: large;">
                        <b>
                            Orders:
                        </b>
                    </td>
                    <td style="font-size: large;">
                        <b>
                            {{ $export['orders'] }}
                        </b>
                    </td>
                </tr>
            @endif
            <tr>
                <td style="font-size: large;">
                    <b>
                        Invoice#
                    </b>
                </td>
                <td style="font-size: large;">
                    <b>
                        {{ $export['gate'][0]['challan_no'] }}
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
                        {{ isset($export['additional_info']) && isset($export['additional_info']->fabric_content) ? $export['additional_info']->fabric_content : null }}
                    </b>
                </td>
                <td colspan="2"></td>
                @if ($no_of_wash == 1)
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                    </td>
                @else
                    <td colspan="{{ 4 * ($no_of_wash - 1) }}"></td>
                    <td colspan="3" style=" font-weight: bold; border: 1px solid black;">
                    </td>
                @endif
            </tr>
        @endif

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
                    {{ isset($export['additional_info']) && isset($export['additional_info']->season) ? $export['additional_info']->season : null }}
                </b>
            </td>
            <td>
            </td>
            <td colspan="2" style="font-size: large;text-align: right;">
                <b>Fabric&nbsp;Stretchability:</b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ isset($export['additional_info']) && isset($export['additional_info']->fabric_stretchability) ? $export['additional_info']->fabric_stretchability : null }}
                </b>
            </td>
            <td style="font-size: large;background:#ffd966;">
                <b>
                    Fabric&nbsp;weight:
                </b>
            </td>
            <td style="font-size: large;background:#ffd966;">
                <b>
                    {{ isset($export['additional_info']) && isset($export['additional_info']->fabric_weight) ? $export['additional_info']->fabric_weight : null }}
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
        @if ($no_of_wash > 1)
            <tr>
                <th rowspan="2" style="border:solid;background: #92CFFF; text-align: center; width: 150px;">
                    <b>ERP &amp; Factory Roll No</b>
                </th>
                <th rowspan="2" style="border:solid;background: #92CFFF; text-align: center; width: 50px;">
                    <b>Challan No.</b>
                </th>
                <th rowspan="2" style="border:solid;background: #92CFFF; text-align: center; width: 50px;">
                    <b>Invoice roll no</b>
                </th>
                @if (strpos($export['orders'], ',') != false)
                    <th rowspan="2" style="border:solid;background: #92CFFF; text-align: center; width: 50px;">
                        <b>Order</b>
                    </th>
                @endif
                <th rowspan="2" style="border:solid;background: #92CFFF; text-align: center; width: 50px;">
                    <b>Mtr</b>
                </th>
                <th rowspan="2" style="border:solid;background: #92CFFF; text-align: center; width: 80px;">
                    <b>Yds</b>
                </th>
                <th rowspan="2" style="border:solid;background: #92CFFF; text-align: center; width: 80px;">
                    <b>Lot No.</b>
                </th>
                <th rowspan="2" style="border:solid;background: #92CFFF; text-align: center; width: 50px;">
                    <b>Shade</b>
                </th>
                <th rowspan="2" style="border:solid;background: #92CFFF; text-align: center; width: 50px;">
                    <b>Shrinkage Group</b>
                </th>
                <th rowspan="2" style="border:solid;background: #92CFFF; text-align: center; width: 80px;">
                    <b>C/width</b>
                </th>

                @foreach (range(1, $no_of_wash) as $i)
                    <th colspan="4"
                        style="border:solid;text-align: center;  {{ $i % 2 == 0 ? 'background:  #ffc000;' : 'background: #00b0f0;' }}">
                        <b>Wash {{ $i }}</b>
                    </th>
                @endforeach
                <th rowspan="2" style="background: #92d050;border:solid; text-align: center; width: 100px;">
                    <b>A/W shrinkage % Length</b>
                </th>
                <th rowspan="2" style="background: #92d050;border:solid; text-align: center; width: 100px;">
                    <b>A/W shrinkage % Width</b>
                </th>
                <th rowspan="2" style="border:solid;background: #92CFFF; text-align: center; width: 100px;">
                    <b>Remarks</b>
                </th>
            </tr>
            <tr>
                @foreach (range(1, $no_of_wash) as $i)
                    <th style="background: #00b0f0;border:solid; text-align: center; width: 80px;">
                        <b>B/Wash Length</b>
                    </th>
                    <th style="border:solid;background: #00b0f0; text-align: center; width: 80px;">
                        <b>B/Wash Width</b>
                    </th>
                    <th style="border:solid;background: #ffff00; text-align: center; width: 80px;">
                        <b>A/Wash Length</b>
                    </th>
                    <th style="border:solid;background: #ffff00; text-align: center; width: 80px;">
                        <b>A/Wash Width</b>
                    </th>
                @endforeach
            </tr>
        @else
            <tr>
                <th style="border:solid;background: #92CFFF; text-align: center; width: 150px;">
                    <b>ERP &amp; Factory Roll No</b>
                </th>
                <th style="border:solid;background: #92CFFF; text-align: center; width: 50px;">
                    <b>Challan No.</b>
                </th>
                <th style="border:solid;background: #92CFFF; text-align: center; width: 50px;">
                    <b>Invoice roll no</b>
                </th>
                @if (strpos($export['orders'], ',') != false)
                    <th style="border:solid;background: #92CFFF; text-align: center; width: 50px;">
                        <b>Order</b>
                    </th>
                @endif
                <th style="border:solid;background: #92CFFF; text-align: center; width: 50px;">
                    <b>Mtr</b>
                </th>
                <th style="border:solid;background: #92CFFF; text-align: center; width: 80px;">
                    <b>Yds</b>
                </th>
                <th style="border:solid;background: #92CFFF; text-align: center; width: 80px;">
                    <b>Lot No.</b>
                </th>
                <th style="border:solid;background: #92CFFF; text-align: center; width: 50px;">
                    <b>Shade</b>
                </th>
                <th style="border:solid;background: #92CFFF; text-align: center; width: 50px;">
                    <b>Shrinkage Group</b>
                </th>
                <th style="border:solid;background: #92CFFF; text-align: center; width: 80px;">
                    <b>B/width</b>
                </th>
                <th style="border:solid;background: #92CFFF; text-align: center; width: 80px;">
                    <b>C/width</b>
                </th>

                @if (isset($with_use_n_use_balance) && $with_use_n_use_balance === true)
                <th style="border:solid;background: #92CFFF; text-align: center; width: 80px;">
                    <b>Use</b>
                </th>

                <th style="border:solid;background: #92CFFF; text-align: center; width: 80px;">
                    <b>Use Balance</b>
                </th>
                @endif

                <th style="background: #00b0f0;border:solid; text-align: center; width: 80px;">
                    <b>B/Wash Length</b>
                </th>
                <th style="border:solid;background: #00b0f0; text-align: center; width: 80px;">
                    <b>B/Wash Width</b>
                </th>
                <th style="border:solid;background: #ffff00; text-align: center; width: 80px;">
                    <b>A/Wash Length</b>
                </th>
                <th style="border:solid;background: #ffff00; text-align: center; width: 80px;">
                    <b>A/Wash Width</b>
                </th>

                <th style="background: #92d050;border:solid; text-align: center; width: 100px;">
                    <b>A/W shrinkage % Length</b>
                </th>
                <th style="background: #92d050;border:solid; text-align: center; width: 100px;">
                    <b>A/W shrinkage % Width</b>
                </th>
                <th style="border:solid;background: #92CFFF; text-align: center; width: 100px;">
                    <b>Remarks</b>
                </th>
            </tr>
        @endif

    </thead>
    <tbody>
        @foreach ($export['inspection_data'] as $index => $row)
            <tr>
                <td style="border:solid; text-align: center; font-size: 20px;">
                    <b>{{ $row->roll_no ?? '' }}</b>
                </td>
                <td style="border:solid; text-align: center; font-size: 20px;">
                    <b>{{ $row->challan_no ?? '' }}</b>
                </td>
                <td style="border:solid; text-align: center; font-size: 20px;">
                    <b>{{ $row->sup_roll_no ?? '' }}</b>
                </td>
                @if (strpos($export['orders'], ',') != false)
                    <td style="border:solid; text-align: center; font-size: 20px;">
                        <b>{{ $row->order_code ?? '' }}</b>
                    </td>
                @endif
                <td style="border:solid; text-align: center; font-size: 20px;">
                    <b></b>
                </td>
                <td style="border:solid; text-align: center; font-size: 20px;">
                    <b>{{ $row->inv_yds }}</b>
                </td>
                <td style="border:solid; text-align: center; font-size: 20px;">
                    <b>{{ $row->lot_no }}</b>
                </td>
                <td style="border:solid; text-align: center; font-size: 20px;">
                    <b>{{ $row->shade }}</b>
                </td>
                <td style="border:solid; text-align: center; font-size: 20px;">
                    <b>{{ $row->shrinkage_group }}</b>
                </td>

                <td style="border:solid; text-align: center; font-size: 20px;">
                    <b>{{ $row->inv_width }}</b>
                </td>
                <td style="border:solid; text-align: center; font-size: 20px;">
                    <b>{{ $row->act_width }}</b>
                </td>

                @if (isset($with_use_n_use_balance) && $with_use_n_use_balance === true)
                <td style="border:solid; text-align: center; font-size: 20px;">
                    <b>{{ $row->used }}</b>
                </td>

                <td style="border:solid; text-align: center; font-size: 20px;">
                    <b>{{ $row->use_balance }}</b>
                </td>
                @endif

                @foreach ($row->wash_data as $w_i => $wash)
                    @php
                        $wash = collect($wash);
                    @endphp
                    <td style="border:solid; text-align: center; font-size: 20px;">
                        <b>{{ $wash['before_wash_length'] }}</b>
                    </td>
                    <td style="border:solid; text-align: center; font-size: 20px;">
                        <b>{{ $wash['before_wash_width'] }}</b>
                    </td>
                    <td style="border:solid; text-align: center; font-size: 20px;">
                        <b>{{ $wash['avg_length'] }}</b>
                    </td>
                    <td style="border:solid; text-align: center; font-size: 20px;">
                        <b>{{ $wash['avg_width'] }}</b>
                    </td>
                @endforeach
                <td style="border:solid; text-align: center; font-size: 20px;">
                    <b>{{ $row->avg_shrinkage_length }}</b>
                </td>
                <td style="border:solid; text-align: center; font-size: 20px;">
                    <b>{{ $row->avg_shrinkage_width }}</b>
                </td>
                <td style="border:solid; text-align: center; font-size: 20px;">
                    <b>{{ $row->remarks }}</b>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
