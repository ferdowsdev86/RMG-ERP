
@if($input['show_details'] == "true")

<table class="table table-bordered table-responsive" border="1">
    <thead>
        <tr>
            <th style="font-weight: bold; font-size:13px;border:1px solid black; background:#d9d9d9;text-align:center;"
                colspan="23">'Order PO Details Report</th>

        </tr>
        <tr>
            <th style="font-weight: bold; font-size:11px;border:1px solid black; background:#d9d9d9;text-align:center;"
                colspan="5">Total Order: {{ $total_order ?? '' }}</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black; background:#d9d9d9;text-align:center;"
                colspan="5">Total PO:{{ $total_po ?? '' }}</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black; background:#d9d9d9;text-align:center;"
                colspan="4">Total CM:{{ $total_cm ?? '' }}</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black; background:#d9d9d9;text-align:center;"
                colspan="4">Total Wash:{{ $total_wash ?? '' }}</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black; background:#d9d9d9;text-align:center;"
                colspan="4">Total FOB:{{ $total_fob ?? '' }}</th>

        </tr>
        <tr>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Unit </th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Order No </th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">File No </th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Sales Contract No </th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Month</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Year</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Buyer</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Brand</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Style</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Season</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Order Quantity</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Ex-Factory Date</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Pcd Date</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">CM</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">SMV</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">SAH</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Wash CM</th>
            @if (count($wash_columns) > 0)
            @foreach ($wash_columns as $value)
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">
                {{ ucwords(str_replace('_',' ',$value)) }}</th>
            @endforeach
            @endif
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Total FOB</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Po Number</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Po Color</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Po Description</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Po Ex-Factory Date</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Po Quantity</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;">Total Po</th>
        </tr>

    </thead>



    <tbody>

        @foreach ($data['buyer_wise_data'] as $bkey => $buyer)
        <tr>
            <td colspan="25"><b>{{$bkey}}</b></td>
        </tr>
        @foreach ($buyer as $item)
        @php
dd($item);
        $rowNumber = count($item->poList) == 0 ? 1 : count($item->poList);

        @endphp

        <tr>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}"> {{ $item->unit ?? ''}}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}"> {{ $item->order_no ?? ''}}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}"> {{ $item->file_no ?? '' }}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}">{{ $item->sales_contract_no ?? '' }}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}"> {{ $item->month ?? '' }}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}"> {{ $item->year ?? '' }}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}"> {{ $item->buyer ?? '' }}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}"> {{ $item->brand ?? '' }}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}"> {{ $item->style ?? '' }}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}"> {{ $item->season ?? '' }}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}"> {{ $item->order_qty ?? '' }}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}">{{ $item->ex_factory_date ?? '' }}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}"> {{ $item->pcd_date ?? '' }}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}"> {{ $item->cm ?? '' }}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}"> {{ $item->smv ?? '' }}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}"> {{ $item->sah ?? '' }}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}"> {{ $item->wsh_cm ?? '' }}</td>
            @foreach ($wash_columns as $value)
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}">
                @if(isset($item->wash_type_data[$value]))
                {{ $item->wash_type_data[$value] }}
                @endif
            </td>
            @endforeach
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}"> {{ $item->total_fob ?? '' }}</td>
            @if (count($item->poList) == 0)
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}">{{'-'}}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}">{{'-'}}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}">{{'-'}}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}">{{'-'}}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}">{{'-'}}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}">{{'-'}}</td>
            @elseif (count($item->poList) == 1)
            @foreach ($item->poList as $po)
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}">{{ $po->po_no ?? 0 }}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}">{{ $po->clr_name ?? 0 }}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}">
                {{ $po->item_description ?? '' }}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}">{{ $po->po_ex_fty ?? 0 }}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}">{{ $po->po_qty ?? 0 }}</td>
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}"> {{ $item->total_po }}</td>
            @endforeach
            @else
            <?php $flag = false; ?>
            @foreach ($item->poList as $key => $po)
            @if (!$flag)
            <td style="font-size:11px;border:1px solid black;">{{ $po->po_no ?? 0 }}</td>
            <td style="font-size:11px;border:1px solid black;">{{ $po->clr_name ?? 0 }}</td>
            <td style="font-size:11px;border:1px solid black;">{{ $po->item_description ?? '' }}</td>
            <td style="font-size:11px;border:1px solid black;">{{ $po->po_ex_fty ?? 0 }}</td>
            <td style="font-size:11px;border:1px solid black;">{{ $po->po_qty ?? 0 }}</td>
            @if ($loop->first)
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}"> {{ $item->total_po }}
            </td>
            @endif
        </tr>
        @else
        <tr>
            <td style="font-size:11px;border:1px solid black;">{{ $po->po_no ?? 0 }}</td>
            <td style="font-size:11px;border:1px solid black;">{{ $po->clr_name ?? 0 }}</td>
            <td style="font-size:11px;border:1px solid black;">{{ $po->item_description ?? '' }}</td>
            <td style="font-size:11px;border:1px solid black;">{{ $po->po_ex_fty ?? 0 }}</td>
            <td style="font-size:11px;border:1px solid black;">{{ $po->po_qty ?? 0 }}</td>
            @if ($loop->first)
            <td style="font-size:11px;border:1px solid black;" rowspan="{{ $rowNumber }}"> {{ $item->total_po }}
            </td>
            @endif
        </tr>
        @endif


        <?php $flag = true; ?>
        @endforeach
        @endif
        @endforeach
        <tr>
            <td colspan="10"><b>{{$bkey}} TOTAL</b></td>
            <td><b>{{collect($buyer)->reduce(function($total,$order){
                return $total + ($order->order_qty ?? 0);
            },0)}}</b></td>
            <td colspan="2"></td>
            <td><b>{{collect($buyer)->reduce(function($total,$order){
                return $total + ($order->cm ?? 0);
            },0)}}</b></td>
            <td colspan="2"></td>
            <td><b>{{collect($buyer)->reduce(function($total,$order){
                return $total + ($order->wsh_cm ?? 0);
            },0)}}</b></td>
            <td></td>
            <td><b>{{collect($buyer)->reduce(function($total,$order){
                return $total + ($order->total_fob ?? 0);
            },0)}}</b></td>
            <td colspan="4"></td>
            <td><b>{{collect($buyer)->reduce(function($total,$order){
                return $total + ($order->total_po ?? 0);
            },0)}}</b></td>
            <td></td>
        </tr>
        @endforeach


    </tbody>

</table>
@else
<table class="table table-bordered table-responsive" border="1">
    <thead>
        <tr>
            <th style="font-weight: bold; font-size:13px;border:1px solid white;text-align:center;"
                colspan="12">Order PO Summary Report</th>

        </tr>
        <tr>
            <th style="font-weight: bold; font-size:11px;border:1px solid white;text-align:center;"
                colspan="3">Total Order: {{ $total_order ?? '' }}</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid white;text-align:center;"
                colspan="3">Total PO:{{ $total_po ?? '' }}</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid white;text-align:center;"
                colspan="2">Total CM:{{ $total_cm ?? '' }}</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid white;text-align:center;"
                colspan="2">Total Wash:{{ $total_wash ?? '' }}</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid white;text-align:center;"
                colspan="2">Total FOB:{{ $total_fob ?? '' }}</th>

        </tr>
        <tr class="sticky-head text-center">
            <th style="text-aling:center;border:1px solid black;"><b>Buyer</b></th>
            <th style="text-aling:center;border:1px solid black;"><b>Total Style</b></th>
            <th style="text-aling:center;border:1px solid black;"><b>Total Order</b></th>
            <th style="text-aling:center;border:1px solid black;"><b>Order Qty</b></th>
            <th style="text-aling:center;border:1px solid black;"><b>CM</b></th>
            <th style="text-aling:center;border:1px solid black;"><b>Total CM</b></th>
            <th style="text-aling:center;border:1px solid black;"><b>Wash CM</b></th>
            <th style="text-aling:center;border:1px solid black;"><b>Total Wash CM</b></th>
            <th style="text-aling:center;border:1px solid black;"><b>Total FOB</b></th>
            <th style="text-aling:center;border:1px solid black;"><b>Total FOB Value</b></th>
            <th style="text-aling:center;border:1px solid black;"><b>Total PO</b></th>
            <th style="text-aling:center;border:1px solid black;"><b>Total PO Qty</b></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['unit_wise_data'] as $unit)
            <tr>
                <td style="background:#e7ffdd;text-aling:center;border:1px solid black;"><b>{{ $unit->name }}</b></td>
                <td style="background:#e7ffdd;text-aling:center;border:1px solid black;"><b>{{ $unit->total_style }}</b></td>
                <td style="background:#e7ffdd;text-aling:center;border:1px solid black;"><b>{{ $unit->total_order }}</b></td>
                <td style="background:#e7ffdd;text-aling:right;border:1px solid black;"><b>{{ $unit->order_qty }}</b></td>
                <td style="background:#e7ffdd;text-aling:right;border:1px solid black;"><b>{{ number_format($unit->cm,4,'.','') }}</b></td>
                <td style="background:#e7ffdd;text-aling:right;border:1px solid black;"><b>{{ number_format($unit->total_cm,4,'.','') }}</b></td>
                <td style="background:#e7ffdd;text-aling:right;border:1px solid black;"><b>{{ number_format($unit->wash_cm,2,'.','') }}</b></td>
                <td style="background:#e7ffdd;text-aling:right;border:1px solid black;"><b>{{ number_format($unit->total_wash_cm,2,'.','') }}</b></td>
                <td style="background:#e7ffdd;text-aling:right;border:1px solid black;"><b>{{ number_format($unit->fob,2,'.','') }}</b></td>
                <td style="background:#e7ffdd;text-aling:right;border:1px solid black;"><b>{{ number_format($unit->total_fob,2,'.','') }}</b></td>
                <td style="background:#e7ffdd;text-aling:center;border:1px solid black;"><b>{{ $unit->total_po }}</b></td>
                <td style="background:#e7ffdd;text-aling:right;border:1px solid black;"><b>{{$unit->po_qty }}</b></td>
            </tr>
            @foreach ($unit->buyers as $buyer)
                <tr>
                    <td style="text-aling:center;border:1px solid black;">{{ $buyer->name }}</td>
                    <td style="text-aling:center;border:1px solid black;">{{ $buyer->total_style }}</td>
                    <td style="text-aling:center;border:1px solid black;">{{ $buyer->total_order }}</td>
                    <td style="text-aling:right;border:1px solid black;">{{ $buyer->order_qty }}</td>
                    <td style="text-aling:right;border:1px solid black;">{{ number_format($buyer->cm,4,'.','') }}</td>
                    <td style="text-aling:right;border:1px solid black;">{{ number_format($buyer->total_cm,4,'.','') }}</td>
                    <td style="text-aling:right;border:1px solid black;">{{ number_format($buyer->wash_cm,2,'.','') }}</td>
                    <td style="text-aling:right;border:1px solid black;">{{ number_format($buyer->total_wash_cm,2,'.','') }}</td>
                    <td style="text-aling:right;border:1px solid black;">{{ number_format($buyer->fob,2,'.','') }}</td>
                    <td style="text-aling:right;border:1px solid black;">{{ number_format($buyer->total_fob,2,'.','') }}</td>
                    <td style="text-aling:center;border:1px solid black;">{{ $buyer->total_po }}</td>
                    <td style="text-aling:right;border:1px solid black;">{{ $buyer->po_qty }}</td>
                </tr>
            @endforeach
        @endforeach
    </tbody>
</table>
@endif
