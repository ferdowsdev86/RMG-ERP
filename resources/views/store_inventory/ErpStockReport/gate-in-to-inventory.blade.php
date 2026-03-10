<style>
    table,
    th,
    td {
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>

@if($attrs['prev_request']['category'] == 1)
@php
    $thStyle = 'vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;';
    $tdStyle = 'border: 1px solid black; vertical-align: middle; background-color: #fde9d9;';
@endphp

<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100%;">
            <thead>
                <tr class="text-center">
                    <td colspan="12" style="text-align: center; font-weight: bold;">
                        <h3>{{ $attrs['title'] }}</h3>
                    </td>
                </tr>
                <tr class="text-center">
                    @php
                        $headers = [
                            'Serial', 'Stock', 'Buyer', 'Mill', 'Order Unit', 'Order Code', 'Order Month', 'Other Year',
                            'PCD', 'Ex Factory Date', 'Order Qty.', 'Color', 'Style', 'Article', 'PI', 'Gate In', 'Challan No',
                            'Package', 'Item', 'UOM', 'Aging (days)', 'Incomplete Stock', 'Inventory Qty.', 'Stock Qty.',
                            'Leftover Qty.', 'Receive Qty.', 'Issue Qty.', 'Receive Date', 'Claimed Yds.', 'Claimed Roll Count',
                            'Pre Cost Unit Price'
                        ];
                    @endphp

                    @foreach ($headers as $header)
                        <th style="{{ $thStyle }}">{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>

            <tbody>
                @foreach ($data as $key => $row)
                    <tr data-key="{{ $key }}">
                        @if ($row->serial != -1)
                            <td style="{{ $tdStyle }} text-align: right;">{{ $row->serial ?? '' }}</td>
                            <td style="{{ $tdStyle }} text-align: right;">{{ $row->stock_id ?? '' }}</td>
                            <td style="{{ $tdStyle }} text-align: left;">{{ $row->buyer ?? '' }}</td>
                            <td style="{{ $tdStyle }} text-align: left;">{{ $row->sup_name ?? '' }}</td>
                            <td style="{{ $tdStyle }} text-align: left;">{{ $row->unit ?? '' }}</td>
                            <td style="{{ $tdStyle }} text-align: left;">{{ $row->order_code ?? '' }}</td>
                            <td style="{{ $tdStyle }} text-align: center;">{{ $row->order_month ?? '' }}</td>
                            <td style="{{ $tdStyle }} text-align: center;">{{ $row->order_year ?? '' }}</td>
                            <td style="{{ $tdStyle }} text-align: center;">{{ $row->pcd ?? '' }}</td>
                            <td style="{{ $tdStyle }} text-align: center;">{{ $row->ex_factory_date ?? '' }}</td>
                            <td style="{{ $tdStyle }} text-align: right;">{{ number_format($row->order_qty, 0, '.', ',') }}</td>
                            <td style="{{ $tdStyle }} text-align: center;">{{ $row->color ?? '' }}</td>
                            <td style="{{ $tdStyle }} text-align: center;">{{ $row->stl_no ?? '' }}</td>
                            <td style="{{ $tdStyle }} text-align: center;">{{ $row->art_name ?? '' }}</td>
                            <td style="{{ $tdStyle }} text-align: center;">{{ $row->pi_no ?? '' }}</td>
                            <td style="{{ $tdStyle }} text-align: center;">{{ $row->gate_in_code ?? '' }}</td>
                            <td style="{{ $tdStyle }} text-align: center;">{{ $row->challan_no ?? '' }}</td>
                            <td style="{{ $tdStyle }} text-align: center;">{{ $row->package ?? '' }}</td>
                            <td style="{{ $tdStyle }} text-align: center;">{{ $row->item_name ?? '' }}</td>
                            <td style="{{ $tdStyle }} text-align: center;">Yard</td>
                            <td style="{{ $tdStyle }} text-align: center;">{{ $row->aging }} / {{ $row->additional_aging ?? null }}</td>
                            <td style="{{ $tdStyle }} text-align: right;">{{ number_format($row->incomplete_stock_qty, 2, '.', ',') }}</td>
                            <td style="{{ $tdStyle }} text-align: right;">{{ number_format($row->inventory_qty, 2, '.', ',') }}</td>
                            <td style="{{ $tdStyle }} text-align: right;">{{ number_format($row->stock_qty, 2, '.', ',') }}</td>
                            <td style="{{ $tdStyle }} text-align: right;">{{ number_format($row->leftover, 2, '.', ',') }}</td>
                            <td style="{{ $tdStyle }} text-align: right;">{{ number_format($row->receive, 2, '.', ',') }}</td>
                            <td style="{{ $tdStyle }} text-align: right;">{{ number_format($row->issue, 2, '.', ',') }}</td>
                            <td style="{{ $tdStyle }} text-align: right;">{{ $row->receive_date }}</td>
                            <td style="{{ $tdStyle }} text-align: right;">{{ number_format($row->total_claimed_yds ?? 0, 2, '.', ',') }}</td>
                            <td style="{{ $tdStyle }} text-align: right;">{{ number_format($row->total_claimed_rolls ?? 0, 2, '.', ',') }}</td>
                            <td style="{{ $tdStyle }} text-align: right;">{{ number_format($row->precost_unit_price ?? 0, 2, '.', ',') }}</td>
                        @else
                            <td colspan="21" style="{{ $tdStyle }} font-weight:bold;">Total</td>
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_incomplete'] == 'true' && $row->incomplete_stock_qty ? number_format($row->incomplete_stock_qty, 0, '.', ',') : '' }}
                            </th>
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_inventory'] == 'true' && $row->inventory_qty ? number_format($row->inventory_qty, 0, '.', ',') : '' }}
                            </th>
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_stock'] == 'true' && $row->stock_qty ? number_format($row->stock_qty, 0, '.', ',') : '' }}
                            </th>
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_leftover'] == 'true' && $row->leftover ? number_format($row->leftover, 0, '.', ',') : '' }}
                            </th>
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_receive'] == 'true' && $row->receive ? number_format($row->receive, 0, '.', ',') : '' }}
                            </th>
                            {{-- continue for other columns if needed --}}
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@else
<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive">
        {{-- @dd($heading) --}}
        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
                <tr class="text-center">
                    {{-- <td colspan="23" style="text-align: center; font-weight: bold;"><h1>{{$heading['unit_name']}}</h1></td> --}}
                </tr>
                <tr class="text-center">
                    <td colspan="12" style="text-align: center; font-weight: bold;">
                        <h3>{{ $attrs['title'] }}</h3>
                    </td>
                </tr>

            </thead>
            <thead>
                <tr class="text-center">

                    <th
                        style="vertical-align: middle; text-align: right; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Serial</th>
                    <th
                        style="vertical-align: middle; text-align: right; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Stock</th>
                    <th
                        style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Buyer</th>
                    <th
                        style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Supplier</th>
                    <th
                        style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Order Unit</th>
                    <th
                        style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Order Code</th>

                    <th
                        style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Order Qty.</th>

                    <th
                        style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Gate In</th>
                    <th
                        style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Challan</th>
                    <th
                        style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Package</th>


                    <th
                        style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Item</th>
                    <th
                        style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Description</th>
                    <th
                        style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        UOM</th>

                    <th
                        style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Incomplete Stock</th>
                    <th
                        style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Inventory Qty.</th>
                    <th
                        style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Stock Qty.</th>
                    <th
                        style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Leftover Qty.</th>
                    <th
                        style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Receive Qty.</th>
                    <th
                        style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Issue Qty.</th>
                    <th
                        style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Receive Date</th>
                    <th
                        style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Claimed</th>

                </tr>
            </thead>

            <tbody>
                @foreach ($data as $key => $row)
                    <tr data-key="{{ $key }}">




                        @if ($row->serial != -1)
                            <td
                                style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">
                                {{ $row->serial ?? '' }}</td>
                            <td
                                style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">
                                {{ $row->stock_id ?? '' }}</td>
                            <td
                                style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">
                                {{ $row->buyer ?? '' }}</td>
                            <td
                                style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">
                                {{ $row->mr_supplier_id ?? '' }}</td>
                            <td
                                style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">
                                {{ $row->unit ?? '' }}</td>
                            <td
                                style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">
                                {{ $row->order_code ?? '' }}</td>

                            <td
                                style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">
                                {{ number_format($row->order_qty, 0, '.', ',') ?? '' }}</td>

                            <td
                            style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">
                            {{ $row->gate_in_code ?? '' }}</td>
                            <td
                            style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">
                            {{ $row->challan_no ?? '' }}</td>
                            <td
                            style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">
                            {{ $row->package ?? '' }}</td>
                            <td
                                style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">
                                {{ $row->item_name ?? '' }}</td>

                            <td
                                style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">
                                @foreach ($row->description as $rows)
                                <p>  {{ strip_tags($rows) }} </p>
                                @endforeach
                            </td>

                            <td
                                style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">
                                {{ $row->uom ?? 'N/A' }}</td>

                            <td
                                style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">
                                {{ number_format($row->incomplete_stock_qty, 2, '.', ',') ?? '' }}</td>
                            <td
                                style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">
                                {{ number_format($row->inventory_qty, 2, '.', ',') ?? '' }}</td>
                            <td
                                style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">
                                {{ number_format($row->stock_qty, 2, '.', ',') ?? '' }}</td>
                            <td
                                style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">
                                {{ number_format($row->leftover, 2, '.', ',') ?? '' }}</td>
                            <td
                                style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">
                                {{ number_format($row->receive, 2, '.', ',') ?? '' }}</td>
                            <td
                                style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">
                                {{ number_format($row->issue, 2, '.', ',') ?? '' }}</td>
                            <td
                                style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">
                                {{ $row->receive_date }}</td>
                            <td
                                style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">
                                {{ number_format($row->total_claimed_yds ?? 0, 2, '.', ',') ?? '' }}</td>

                        @else
                            <td colspan="13">Total</td>
                            <th
                                style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9; font-weight: bold;">
                                {{ $attrs['prev_request']['has_incomplete'] == 'true' && $row->incomplete_stock_qty ? number_format($row->incomplete_stock_qty, 0, '.', ',') : '' }}
                            </th>
                            <th
                                style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9; font-weight: bold;">
                                {{ $attrs['prev_request']['has_inventory'] == 'true' && $row->inventory_qty ? number_format($row->inventory_qty, 0, '.', ',') : '' }}
                            </th>
                            <th
                                style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9; font-weight: bold;">
                                {{ $attrs['prev_request']['has_stock'] == 'true' && $row->stock_qty ? number_format($row->stock_qty, 0, '.', ',') : '' }}
                            </th>
                            <th
                                style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9; font-weight: bold;">
                                {{ $attrs['prev_request']['has_leftover'] == 'true' && $row->leftover ? number_format($row->leftover, 0, '.', ',') : '' }}
                            </th>
                            <th
                                style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9; font-weight: bold;">
                                {{ $attrs['prev_request']['has_receive'] == 'true' && $row->receive ? number_format($row->receive, 0, '.', ',') : '' }}
                            </th>
                            <th
                                style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9; font-weight: bold;">
                                {{ $attrs['prev_request']['has_issue'] == 'true' && $row->issue ? number_format($row->issue, 0, '.', ',') : '' }}
                            </th>
                            <th>&nbsp;</th>

                            <th
                                style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9; font-weight: bold;">
                                {{ $row->claimed_roll_count ? number_format($row->claimed_roll_count, 0, '.', ',') : '' }}
                            </th>
                        @endif
                    </tr>

                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

