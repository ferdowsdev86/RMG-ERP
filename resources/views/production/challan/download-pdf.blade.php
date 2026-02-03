<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Delivery Challan</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
        }

        .header {
            width: 100%;
            margin-bottom: 10px;
        }

        .header td {
            vertical-align: top;
            font-size: 11px;
        }

        .title {
            text-align: center;
            margin: 10px 0;
            font-size: 12px;
            font-weight: bold;
        }

        .remarks {
            margin-top: 15px;
            font-size: 11px;
        }

        .sign {
            margin-top: 50px;
            text-align: center;
            font-size: 11px;
        }
    </style>
</head>

<body>
    {{-- Header --}}
    <table class="header" style="width: 100%; border-collapse: collapse; font-weight: bold;">
        <tr>
            {{-- Factory Address --}}
            <td style="width: 50%; padding-right: 10px; vertical-align: top; border-right: 1px solid #000;">
                <strong>Factory Address :</strong><br>
                @if ($data['master_data']->challan_type == 3 && $data['master_data']->to_unit_id == 16)
                    GSL <br>
                    East Sadarpur, Ashulia, Savar, Dhaka
                @elseif($data['master_data']->challan_type == 3 && $data['master_data']->to_unit_id !== 16)
                    @if (!empty($data['master_data']->os_unit_id))
                        {{ $data['master_data']->os_unit_info->unit_name }}
                        <br>{{ $data['master_data']->os_unit_info->address ?? '' }}
                    @elseif(!empty($data['master_data']->unit_id))
                        {{ $data['master_data']->factory_information['hr_unit_name'] ?? '' }}<br>
                        {{ $data['master_data']->factory_information['hr_unit_address'] ?? '' }}<br>
                        {{ $data['master_data']->factory_information['hr_unit_telephone'] ?? '' }}
                    @endif
                @else
                    {{ $data['master_data']->factory_information['hr_unit_name'] ?? '' }}<br>
                    {{ $data['master_data']->factory_information['hr_unit_address'] ?? '' }}<br>
                    {{ $data['master_data']->factory_information['hr_unit_telephone'] ?? '' }}
                @endif
            </td>

            {{-- To Address --}}
            <td style="width: 50%; padding-left: 10px; vertical-align: top; text-align: left;">
                <strong>To Address :</strong><br>
                @if ($data['master_data']->challan_type == 2 && !empty($data['master_data']->destination_address))
                    {{ $data['master_data']->destination_unit ?? '' }} <br>
                    {{ $data['master_data']->destination_address ?? '' }} <br>
                    {{ $data['master_data']->destination_telephone ?? '' }}
                @elseif($data['master_data']->challan_type == 3)
                    @if(($data['master_data']->unit_id == '' || $data['master_data']->unit_id == null) && $data['master_data']->to_unit_id)
                        {{ $data['master_data']->destination_unit }}<br />
                        {{ $data['master_data']->destination_address }}
                    @elseif($data['master_data']->unit_id && (int) $data['master_data']->to_unit_id == 16 && $data['master_data']->os_unit_id)
                        {{ $data['master_data'] && $data['master_data']->os_unit_info ? $data['master_data']->os_unit_id->unit_name : '' }}<br />
                        {{ $data['master_data'] && $data['master_data']->os_unit_info ? $data['master_data']->os_unit_id->address : '' }}
                    @elseif((int) $data['master_data']->os_unit_id != 16 && $data['master_data']->to_unit_id)
                        {{ $data['master_data']->destination_unit }}<br />
                        {{ $data['master_data']->destination_address }}
                    @elseif($data['master_data']->os_unit_id)
                        {{ $data['master_data']->os_unit_info->unit_name }}<br />
                        {{ $data['master_data']->os_unit_info->address }}
                    @endif
                
                    {{-- @if ((empty($data['master_data']->unit_id) || $data['master_data']->unit_id == null) && !empty($data['master_data']->to_unit_id))
                        {{ $data['master_data']->destination_unit ?? '' }} <br>
                        {{ $data['master_data']->destination_address ?? '' }}
                    @elseif(!empty($data['master_data']->os_unit_id))
                        {{ $data['master_data']->os_unit_info->unit_name }} <br>
                        {{ $data['master_data']->os_unit_info->address ?? '' }}
                    @elseif(!empty($data['master_data']->unit_id) && !empty($data['master_data']->to_unit_id))
                        {{ $data['master_data']->destination_unit ?? '' }} <br>
                        {{ $data['master_data']->destination_address ?? '' }}
                    @endif --}}
                @else
                    @if ($data['master_data']->challan_type == 1)
                        @if ($data['master_data']->to_unit_id == -1)
                            {{ $data['master_data']->to_address ?? '' }}
                        @else
                            {{ $data['master_data']->destination_unit ?? '' }} <br>
                            {{ $data['master_data']->destination_address ?? '' }} <br>
                            {{ $data['master_data']->destination_telephone ?? '' }}
                        @endif
                    @elseif($data['master_data']->challan_type == 6)
                        {{ $data['master_data']->destination_address ?? '' }}
                    @else
                        {{ $data['master_data']->to_address ?? '' }}
                    @endif
                @endif
            </td>
        </tr>
    </table>

    {{-- Title --}}
    @if ($data['master_data']->challan_type == 2 || $data['master_data']->challan_type == 5)
        <h3 class="title">Wash Delivery Challan</h3>
    @else
        <h3 class="title">Delivery Challan</h3>
    @endif

    <!-- Start Table -->
    <div style="{{ $data['master_data']->challan_type == 3 && $data['master_data']->rm_garment == 1 && $data['master_data']->material_type == 1 && ($data['master_data']->to_unit_id == 16 || $data['master_data']->os_unit_id) ? 'width: 75%;float:left;' : 'width:100%;' }}">
    <table class="border-none">
        
        <tr>
            <td style="font-weight: bold">
                Challan No :
                {{ $data['master_data']->challan_no }}
            </td>
            <td>
                Driver Name :
                {{ $data['master_data']->driver_name }}
            </td>
            <td>
                Shiping Mode :
                {{ $data['master_data']->shipping_mode_name }}
            </td>
        </tr>
        <tr>
            <td>
                Transport Name :
                {{ $data['master_data']->transport_name }}
            </td>
            <td>
                Drever Licence No :
                {{ $data['master_data']->licence_no }}
            </td>
            <td>
                Challan Date :
                {{ $data['master_data']->challan_date }}
            </td>
        </tr>
        <tr>
            <td>
                Lock No :
                {{ $data['master_data']->lock_no }}
            </td>
            <td>
                Driver Contact No :
                {{ $data['master_data']->contact }}
            </td>
            <td>
                Transport In Date :
                {{ $data['master_data']->transport_in_date }}
            </td>

        </tr>
        @if (
            $data['master_data']->challan_type == 3 &&
                $data['master_data']->rm_garment == 1 &&
                $data['master_data']->material_type == 1 &&
                ($data['master_data']->to_unit_id == 16 || $data['master_data']->os_unit_id))
            <tr>
                <td>
                    Vechicle No :
                    {{ $data['master_data']->vehicle_no }}
                </td>
                <td>
                    Order No. :
                    {{ $data['master_data']->order_code }}
                </td>
                <td>
                    Style No. :
                    {{ $data['master_data']->style_no }}
                </td>
            </tr>
            <tr>
                <td>
                    Color:
                    {{ $data['master_data']->clr_name }}
                </td>
                <td colspan="2">
                    <!-- Article: {{ $data['master_data']->art_name }} -->
                </td>
            </tr>
        @elseif(
            $data['master_data']->challan_type == 3 &&
                $data['master_data']->rm_garment == 1 &&
                $data['master_data']->material_type == 2 &&
                ($data['master_data']->to_unit_id == 16 || $data['master_data']->os_unit_id))
            <tr>
                <td>
                    Vechicle No :
                    {{ $data['master_data']->vehicle_no }}
                </td>
                <td>
                    Order No. :
                    {{ $data['master_data']->order_code }}
                </td>
                <td>
                    Style No. :
                    {{ $data['master_data']->style_no }}
                </td>
            </tr>
            <tr>
                <td>
                    Color:
                    {{ $data['master_data']->clr_name }}
                </td>
                <td colspan="2">
                    <!-- Article: {{ $data['master_data']->art_name }} -->
                </td>
            </tr>
        @elseif(
            $data['master_data']->challan_type == 3 &&
                $data['master_data']->rm_garment == 1 &&
                $data['master_data']->material_type == 1 &&
                $data['master_data']->to_unit_id !== 16 &&
                !$data['master_data']->os_unit_id)
            <tr>
                <td>
                    PI No. :
                    {{ $data->pi_no }}
                </td>

                <td colspan="2">
                    Style No. :
                    {{ $data->stl_no }}
                </td>
            </tr>
        @else
            <tr>
                @if ($data['master_data']->challan_type == 0)
                    <td>
                        Destination :
                        {{ $data['master_data']->destination }}
                    </td>
                @endif
                <td>
                    Vechicle No :
                    {{ $data['master_data']->vehicle_no }}
                </td>
                <td>
                    @if ($data['master_data']->wash_type && data['master_data']->wash_type > 0)
                        Type:
                        {{ $data['master_data']->wash_type == 1 ? 'Wash' : ($data['master_data']->wash_type == 2 ? 'Rewash' : 'Rhinestone') }}
                    @endif
                </td>
            </tr>
        @endif

    </table>
    </div>

    @if (
        $data['master_data']->challan_type == 3 &&
            $data['master_data']->rm_garment == 1 &&
            $data['master_data']->material_type == 1 &&
            ($data['master_data']->to_unit_id == 16 || $data['master_data']->os_unit_id) &&
            count($data['shrinkage_group']) > 0)
            <dov style="width: 25%;float:left;">
        <table class="table table-bordered table-sm">
            <tbody>
                <tr>
                    <td style="text-align: center;"><b>Shrinkage</b></td>
                    <td style="text-align: center;"><b>No. of Rolls</b></td>
                    <td style="text-align: center;"><b>Qty (Yds)</b></td>
                </tr>
                @if (!empty($data['shrinkage_group']))
                    @foreach ($data['shrinkage_group'] as $sg_data)
                        <tr>
                            <td>{{ $sg_data['sg'] }}</td>
                            <td>{{ $sg_data['roll'] }}</td>
                            <td>{{ $sg_data['qty'] }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="3" class="text-center">No Data Available</td>
                    </tr>
                @endif
            </tbody>
        </table>
            </dov>
    @endif
    <div style="clear: both;"></div>
    <div style="width: 100%;">

    @if ($data['master_data']->challan_type === 0)
        <table class="table table-sm table-bordered  mt-2" style="display: table">
            <thead>
                <tr>
                    <th style="text-align: center;" scope="col">SL#</th>
                    <th style="text-align: center;" scope="col">Order No</th>
                    <th style="text-align: center;" scope="col">Invoice</th>
                    <th style="text-align: center;" scope="col">Buyer</th>
                    <th style="text-align: center;" scope="col">Brand</th>
                    <th style="text-align: center;" scope="col">Style No</th>
                    <th style="text-align: center;" scope="col">Description</th>
                    <th style="text-align: center;" scope="col">Po NO</th>
                    <th style="text-align: center;" scope="col">Color</th>
                    <th style="text-align: center;" scope="col">Country</th>
                    <th style="text-align: center;" scope="col">Shipped Qty</th>
                    <th style="text-align: center;" scope="col">UOM</th>
                    <th style="text-align: center;" scope="col">Carton Qty</th>
                    <th style="text-align: center;" scope="col">UOM</th>
                    <th style="text-align: center;" scope="col">Remarks</th>
                </tr>
            </thead>
            <tbody>
                @if (empty($data['child_data']) || count($data['child_data']) == 0)
                    <tr>
                        <td colspan="15" style="text-align: center">
                            No Po Found
                        </td>
                    </tr>
                @else
                    @php
                        $total_shift_qty = 0;
                        $total_carton_qty = 0;
                    @endphp

                    @foreach ($data['child_data'] as $index => $order_item)
                        @php
                            $total_shift_qty += $order_item['shift_qty'] ?? 0;
                            $total_carton_qty += $order_item['carton_qty'] ?? 0;
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $order_item['order_code'] ?? '' }}</td>
                            <td>{{ $order_item['invoice'] ?? '' }}</td>
                            <td>{{ $data['master_data']->b_name ?? '' }}</td>
                            <td>{{ $order_item['brand'] ?? '' }}</td>
                            <td>{{ $order_item['stl_no'] ?? '' }}</td>
                            <td>{{ $order_item['stl_description'] ?? '' }}</td>
                            <td>{{ $order_item['po_no'] ?? '' }}</td>
                            <td>{{ $order_item['clr_name'] ?? '' }}</td>
                            <td>{{ $order_item['cnt_name'] ?? '' }}</td>
                            <td>{{ $order_item['shift_qty'] ?? 0 }}</td>
                            <td>{{ $order_item['shift_uom_name'] ?? '' }}</td>
                            <td>{{ $order_item['carton_qty'] ?? 0 }}</td>
                            <td>{{ $order_item['carton_uom_name'] ?? '' }}</td>
                            <td>{{ $order_item['remarks'] ?? '' }}</td>
                        </tr>
                    @endforeach

                    <tr>
                        <td colspan="10" style="text-align: right;"><b>Total</b></td>
                        <td><b>{{ $total_shift_qty }}</b></td>
                        <td></td>
                        <td><b>{{ $total_carton_qty }}</b></td>
                        <td colspan="2"></td>
                    </tr>
                @endif
            </tbody>
        </table>
    @endif
    @if ($data['master_data']->challan_type === 1)
        <table class="table table-sm table-bordered mt-2" style="display: table">
            <thead>
                <tr>
                    <th scope="col" style="text-align:center;">SL#</th>
                    {{-- Static headers since challan_table_columns is Vue-specific --}}
                    <th scope="col" style="text-align:center;">Item</th>
                    <th scope="col" style="text-align:center;">Buyer</th>
                    <th scope="col" style="text-align:center;">Brand</th>
                    <th scope="col" style="text-align:center;">Style No</th>
                    <th scope="col" style="text-align:center;">Order Code</th>
                    <th scope="col" style="text-align:center;">PO No</th>
                    <th scope="col" style="text-align:center;">Style Desc</th>
                    <th scope="col" style="text-align:center;">Color</th>
                    <th scope="col" style="text-align:center;">PO Qty</th>
                    <th scope="col" style="text-align:center;">Shift Qty</th>
                    <th scope="col" style="text-align:center;">Shift UOM</th>
                    <th scope="col" style="text-align:center;">Carton Qty</th>
                    <th scope="col" style="text-align:center;">Carton UOM</th>
                    <th scope="col" style="text-align:center;">Invoice</th>
                    <th scope="col" style="text-align:center;">Remarks</th>
                </tr>
            </thead>
            <tbody>
                @if (empty($data['child_data']) || count($data['child_data']) == 0)
                    <tr>
                        <td colspan="16" style="text-align: center">
                            No Po Found
                        </td>
                    </tr>
                @else
                    @php
                        $total_shift_qty = 0;
                        $total_carton_qty = 0;
                    @endphp

                    @foreach ($data['child_data'] as $index => $order_item)
                        @php
                            $total_shift_qty += $order_item['shift_qty'] ?? 0;
                            $total_carton_qty += $order_item['carton_qty'] ?? 0;
                        @endphp
                        <tr>
                            <td style="text-align:center;">{{ $index + 1 }}</td>
                            <td>{{ $order_item['item_name'] ?? '' }}</td>
                            <td>{{ $order_item['buyer'] ?? ($order_item['b_name'] ?? '') }}</td>
                            <td>{{ $order_item['br_name'] ?? '' }}</td>
                            <td>{{ $order_item['stl_no'] ?? '' }}</td>
                            <td>{{ $order_item['order_code'] ?? '' }}</td>
                            <td>{{ $order_item['po_no'] ?? '' }}</td>
                            <td>{{ $order_item['stl_description'] ?? '' }}</td>
                            <td>{{ $order_item['clr_name'] ?? '' }}</td>
                            <td>{{ $order_item['po_qty'] ?? 0 }}</td>
                            <td>{{ $order_item['shift_qty'] ?? 0 }}</td>
                            <td>{{ $order_item['shift_uom_name'] ?? '' }}</td>
                            <td>{{ $order_item['carton_qty'] ?? 0 }}</td>
                            <td>{{ $order_item['carton_uom_name'] ?? '' }}</td>
                            <td>{{ $order_item['invoice'] ?? '' }}</td>
                            <td>{{ $order_item['remarks'] ?? '' }}</td>
                        </tr>
                    @endforeach

                    <tr>
                        <td colspan="10" style="font-weight: 600 !important; text-align: right;">Total</td>
                        <td style="font-weight: 600 !important; text-align: center;">{{ $total_shift_qty }}</td>
                        <td></td>
                        @if ($total_carton_qty > 0)
                            <td style="font-weight: 600 !important; text-align: center;">{{ $total_carton_qty }}</td>
                            <td colspan="2"></td>
                        @else
                            <td colspan="3"></td>
                        @endif
                    </tr>
                @endif
            </tbody>
        </table>
    @endif

    @if ((int) $data['master_data']->challan_type === 2)
        <table class="table table-sm table-bordered mt-2" style="display: table">
            {{-- If wash_colors exist --}}
            @if (count($data['wash_colors']) > 0)
                <thead>
                    <tr>
                        <th scope="col" style="text-align: center;">SL</th>
                        <th scope="col" style="text-align: center;">Buyer</th>
                        <th scope="col" style="text-align: center;">Brand</th>
                        <th scope="col" style="text-align: center;">Order No</th>
                        <th scope="col" style="text-align: center;">Style No</th>
                        <th scope="col" style="text-align: center;">Color</th>
                        <th scope="col" style="text-align: center;">Qty</th>
                        <th scope="col" style="text-align: center;">Shipped Qty</th>
                        @if (in_array((int) $data['master_data']->unit_id, [8, 17]))
                            <th scope="col" style="text-align: center;">Reject Qty</th>
                        @endif
                        <th scope="col" style="text-align: center;">Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data['wash_colors'] as $index => $order_item)
                        <tr>
                            <td style="text-align: center;">{{ $index + 1 }}</td>
                            <td style="text-align: center;">{{ $order_item->b_name }}</td>
                            <td style="text-align: center;">{{ $order_item->br_name }}</td>
                            <td style="text-align: center;">{{ $order_item->order_code }}</td>
                            <td style="text-align: center;">{{ $order_item->stl_no }}</td>
                            <td style="text-align: center;">{{ $order_item->clr_name }}</td>
                            <td style="text-align: center;">{{ $order_item->clr_qty }}</td>
                            <td style="text-align: center;">{{ $order_item->shift_qty }}</td>
                            @if (in_array((int) $data['master_data']->unit_id, [8, 17]))
                                <td style="text-align: center;">{{ $order_item->reject_qty }}</td>
                            @endif
                            <td style="text-align: center;">{{ $order_item->remarks }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align: center;">No Po Found</td>
                        </tr>
                    @endforelse

                    {{-- Totals --}}
                    <tr>
                        <td colspan="6" style="font-weight:600; text-align:right;">Total</td>
                        <td style="font-weight:600; text-align:center;">
                            {{ $data['wash_colors']->sum('clr_qty') }}
                        </td>
                        <td style="font-weight:600; text-align:center;">
                            {{ $data['wash_colors']->sum('shift_qty') }}
                        </td>
                        @if (in_array((int) $data['master_data']->unit_id, [8, 17]))
                            <td style="font-weight:600; text-align:center;">
                                {{ $data['wash_colors']->sum('reject_qty') }}
                            </td>
                        @endif
                        <td></td>
                    </tr>
                </tbody>
            @else
                {{-- If wash_colors not exist, show child_general_data --}}
                <thead>
                    <tr>
                        <th scope="col" style="text-align: center;">SL#</th>
                        <th scope="col" style="text-align: center;">Buyer</th>
                        <th scope="col" style="text-align: center;">Order No</th>
                        <th scope="col" style="text-align: center;">Style No</th>
                        <th scope="col" style="text-align: center;">Po No</th>
                        <th scope="col" style="text-align: center;">Country</th>
                        <th scope="col" style="text-align: center;">Color</th>
                        <th scope="col" style="text-align: center;">PO Qty</th>
                        <th scope="col" style="text-align: center;">Shipped Qty</th>
                        @if (in_array((int) $data['master_data']->unit_id, [8, 17]))
                            <th scope="col" style="text-align: center;">Reject Qty</th>
                        @endif
                        <th scope="col" style="text-align: center;">Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data['child_general_data'] as $index => $order_item)
                        <tr>
                            <td style="text-align: center;">{{ $index + 1 }}</td>
                            <td style="text-align: center;">{{ $order_item->b_name }}</td>
                            <td style="text-align: center;">{{ $order_item->order_code }}</td>
                            <td style="text-align: center;">{{ $order_item->stl_no }}</td>
                            <td style="text-align: center;">{{ $order_item->po_no }}</td>
                            <td style="text-align: center;">{{ $order_item->cnt_name }}</td>
                            <td style="text-align: center;">{{ $order_item->clr_name }}</td>
                            <td style="text-align: center;">{{ $order_item->po_qty }}</td>
                            <td style="text-align: center;">{{ $order_item->shift_qty }}</td>
                            @if (in_array((int) $data['master_data']->unit_id, [8, 17]))
                                <td style="text-align: center;">{{ $order_item->reject_qty }}</td>
                            @endif
                            <td style="text-align: center;">{{ $order_item->remarks }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align: center;">No Po Found</td>
                        </tr>
                    @endforelse

                    {{-- Totals --}}
                    <tr>
                        <td colspan="7" style="font-weight:600; text-align:right;">Total</td>
                        <td style="font-weight:600; text-align:center;">
                            {{ $data['child_general_data']->sum('po_qty') }}
                        </td>
                        <td style="font-weight:600; text-align:center;">
                            {{ $data['child_general_data']->sum('shift_qty') }}
                        </td>
                        @if (in_array((int) $data['master_data']->unit_id, [8, 17]))
                            <td style="font-weight:600; text-align:center;">
                                {{ $data['child_general_data']->sum('reject_qty') }}
                            </td>
                        @endif
                        <td></td>
                    </tr>
                </tbody>
            @endif
        </table>
    @endif

    @if ((int) $data['master_data']->challan_type === 3 && (int) $data['master_data']->rm_garment === 2)
        <table class="table table-sm table-bordered mt-2" style="display: table">
            <thead>
                <tr>
                    <th scope="col" class="text-center">SL</th>
                    <th scope="col" class="text-center">Buyer</th>
                    <th scope="col" class="text-center">Style No</th>
                    <th scope="col" class="text-center">Order No</th>
                    @if (!$data['master_data']->os_unit_id)
                        <th scope="col" class="text-center">Po No</th>
                       
                    @endif
                     <th scope="col" class="text-center">Color</th>
                    <th scope="col" class="text-center">PO Qty</th>
                    <th scope="col" class="text-center">Shipped Qty</th>
                    <th scope="col" class="text-center">Remarks</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data['child_general_data'] as $index => $order_item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-center">
                            {{ $order_item->buyer ? $order_item->buyer_shortname : $order_item->b_shortname }}
                        </td>
                        <td class="text-center">{{ $order_item->stl_no }}</td>
                        <td class="text-center">{{ $order_item->order_code }}</td>
                        @if (!$data['master_data']->os_unit_id)
                            <td class="text-center">{{ $order_item->po_no }}</td>
                            
                        @endif
                        <td class="text-center">{{ $order_item->clr_id }}</td>
                        <td class="text-center">{{ $order_item->po_qty }}</td>
                        <td class="text-center">{{ $order_item->shift_qty }}</td>
                        <td class="text-center">{{ $order_item->remarks }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center">No Po Found</td>
                    </tr>
                @endforelse

                {{-- Totals --}}
                <tr>
                    <td colspan="{{ $data['master_data']->os_unit_id ? 5 : 6 }}" class="text-end fw-bold">Total</td>
                    <td class="text-center fw-bold">
                        {{ $data['child_general_data']->sum('po_qty') }}
                    </td>
                    <td class="text-center fw-bold">
                        {{ $data['child_general_data']->sum('shift_qty') }}
                    </td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    @endif

    @if (
        (int) $data['master_data']->challan_type === 3 &&
            (int) $data['master_data']->rm_garment === 1 &&
            (int) $data['master_data']->material_type === 1 &&
            ((int) $data['master_data']->to_unit_id === 16 || $data['master_data']->os_unit_id))
        <table class="table table-sm table-bordered mt-2 " style="margin-top: 10px;">
            <thead>
                <tr>
                    <th style="text-align: center;">Sl</th>
                    <th style="text-align: center;">Roll No.</th>
                    <th style="text-align: center;">Supplier Roll No.</th>
                    <th style="text-align: center;">Color</th>
                    <th style="text-align: center;">Shade</th>
                    <th style="text-align: center;">Pattern</th>
                    <th style="text-align: center;">Package</th>
                    <th style="text-align: center;">Qty (Yds)</th>
                </tr>
            </thead>
            <tbody>
                @if (count($data['child_general_data']) > 0)
                    @foreach ($data['child_general_data'] as $i => $roll)
                        <tr>
                            <td style="text-align: center;">{{ $i + 1 }}</td>
                            <td style="text-align: center;">{{ $roll->roll_no }}</td>
                            <td style="text-align: center;">{{ $roll->sup_roll_no }}</td>
                            <td style="text-align: center;">{{ $roll->final_clr_id }}</td>
                            <td style="text-align: center;">{{ $roll->shade }}</td>
                            <td style="text-align: center;">{{ $roll->shrinkage_group }}</td>
                            <td style="text-align: center;">{{ $roll->package }}</td>
                            <td style="text-align: center;">{{ $roll->transfer_qty }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="6" style="text-align: right;"><b>Total</b></td>
                        <td style="text-align: center;">
                            <b>{{ $data['child_general_data']->sum('transfer_qty') }}</b>
                        </td>
                    </tr>
                @else
                    <tr>
                        <td colspan="7" class="text-center text-danger font-weight-bold">No Data Available</td>
                    </tr>
                @endif
            </tbody>
        </table>
    @endif

    @if (
        (int) $data['master_data']->challan_type === 3 &&
            (int) $data['master_data']->rm_garment === 1 &&
            (int) $data['master_data']->material_type === 1 &&
            (int) $data['master_data']->to_unit_id !== 16 &&
            !$data['master_data']->os_unit_id)
        <table class="table table-sm table-bordered mt-2" style="margin-top: 10px;">
            <thead>
                <tr>
                    <th style="text-align: center;">Sl</th>
                    <th style="text-align: center;">Roll No.</th>
                    <th style="text-align: center;">Supplier Roll No.</th>
                    <th style="text-align: center;">Order</th>
                    <th style="text-align: center;">Style</th>
                    <th style="text-align: center;">Color</th>
                    <th style="text-align: center;">Qty (Yds)</th>
                </tr>
            </thead>
            <tbody>
                @if ($data['child_general_data']->count() > 0)
                    @foreach ($data['child_general_data'] as $i => $roll)
                        <tr>
                            <td style="text-align: center;">{{ $i + 1 }}</td>
                            <td style="text-align: center;">{{ $roll->roll_no }}</td>
                            <td style="text-align: center;">{{ $roll->sup_roll_no }}</td>
                            <td style="text-align: center;">{{ $roll->order_code }}</td>
                            <td style="text-align: center;">{{ $roll->stl_no }}</td>
                            <td style="text-align: center;">{{ $roll->clr_name }}</td>
                            <td style="text-align: center;">{{ $roll->inv_yds }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="6" style="text-align: right;"><b>Total</b></td>
                        <td style="text-align: center;">
                            <b>{{ $data['child_general_data']->sum('inv_yds') }}</b>
                            {{-- or use master_data total --}}
                            {{-- <b>{{ $data['master_data']->total_roll_qty }}</b> --}}
                        </td>
                    </tr>
                @else
                    <tr>
                        <td colspan="7" class="text-center text-danger font-weight-bold">No Data Available</td>
                    </tr>
                @endif
            </tbody>
        </table>
    @endif

    @if (
        (int) $data['master_data']->challan_type === 3 &&
            (int) $data['master_data']->rm_garment === 1 &&
            (int) $data['master_data']->material_type === 2)
        <table class="table table-sm table-bordered mt-2" style="margin-top: 10px;">
            <thead>
                <tr>
                    <th style="text-align: center;">SL</th>
                    <th style="text-align: center;">Item</th>
                    <th style="text-align: center;">Description</th>
                    <th style="text-align: center;">Quantity</th>
                    <th style="text-align: center;">UOM</th>
                    <th style="text-align: center;">Remarks</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalTransferQty = 0;
                @endphp

                @if (count($data['accessories']) > 0)
                    @foreach ($data['accessories'] as $i => $acc)
                        @php
                            $totalTransferQty += $acc['transfer_qty'] ?? 0;
                        @endphp
                        <tr>
                            <td style="text-align: center;">{{ $i + 1 }}</td>
                            <td style="text-align: center;">{{ $acc['item_name'] ?? '' }}</td>
                            <td>
                                @if (!empty($acc['shade_name']))
                                    <strong>Shade:</strong> {{ $acc['shade_name'] }}<br>
                                @endif
                                @if (!empty($acc['tex_name']))
                                    <strong>Tex:</strong> {{ $acc['tex_name'] }}<br>
                                @endif
                                @if (!empty($acc['size_no']))
                                    <strong>Size:</strong> {{ $acc['size_no'] }}<br>
                                @endif
                                @if (!empty($acc['tape_color']))
                                    <strong>Tape Color:</strong> {{ $acc['tape_color'] }}<br>
                                @endif
                                @if (!empty($acc['size_length']))
                                    <strong>Measurement:</strong> {{ $acc['size_length'] }} (Inch)<br>
                                @endif
                            </td>
                            <td style="text-align: right;">{{ $acc['transfer_qty'] ?? 0 }}</td>
                            <td style="text-align: center; text-transform: uppercase;">
                                {{ $acc['measurement_short_name'] ?? '' }}
                            </td>
                            <td></td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="3" style="text-align: right;"><b>Total</b></td>
                        <td style="text-align: right;">
                            <b>{{ $totalTransferQty }}</b>
                        </td>
                        <td colspan="2"></td>
                    </tr>
                @else
                    <tr>
                        <td colspan="6" class="text-center text-danger font-weight-bold">No Data Available</td>
                    </tr>
                @endif
            </tbody>

        </table>
    @endif
    <!-- end table -->


    {{-- Remarks --}}
    <div class="remarks">
        <strong>Remarks:</strong> {{ $data['master_data']->remarks ?? '' }}
    </div>
    {{-- Signature --}}
    <table class="sign" width="100%">
        <tr>
            <td>
                {{ $data['master_data']->send_by ?? '' }} <br>
                ({{ $data['master_data']->associate_id ?? '' }}) <br>
                -------------------------- <br>
                Send By
            </td>


            <td>
                {{ $data['master_data']->receive_by ?? '' }} <br>
                {{ $data['master_data']->receive_id ?? '' }} <br>
                ---------------------------------- <br>
                Receive By
            </td>


            <td>
                {{ $data['master_data']->check_by ?? '' }} <br>
                {{ $data['master_data']->check_id ?? '' }} <br>
                -------------------------- <br>
                Check By
            </td>


            <td>
                {{ $data['master_data']->authorized_by ?? '' }} <br>
                {{ $data['master_data']->authorized_id ?? '' }} <br>
                -------------------------- <br>
                Authorized By
            </td>
        </tr>
    </table>

    </div>
</body>

</html>
