<style>
    table,
    th,
    td {
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>
<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive">
        {{-- @dd($heading) --}}
        @if($attrs['prev_request']['category'] == 1)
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
                            Mill</th>
                        <th
                            style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                            Unit</th>

                        <th
                            style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                            Color</th>

                        <th
                            style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                            Article</th>

                        <th
                            style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                            Item</th>
                        <th
                            style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                            UOM</th>


                        <th
                            style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                            Stock Qty.</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $total = 0; ?>
                    @foreach ($data as $key => $row)

                        <tr data-key="{{ $key }}">
                            @if ($row->serial != -1)
                            <?php $total += $row->stock_qty; ?>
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
                                    {{ $row->sup_name ?? '' }}</td>
                                <td
                                    style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">
                                    {{ $row->unit ?? '' }}</td>

                                <td
                                    style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">
                                    {{ $row->color ?? '' }}</td>

                                <td
                                    style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">
                                    {{ $row->art_name ?? '' }}</td>


                                <td
                                    style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">
                                    {{ $row->item_name ?? '' }}</td>
                                <td
                                    style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">
                                    {{ $row->uom ?? 'Yard' }} </td>

                                <td
                                    style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">
                                    {{ number_format($row->stock_qty, 2, '.', ',') ?? '' }}</td>

                            @else
                                <td colspan="9">Total</td>

                                <th
                                    style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9; font-weight: bold;">
                                    {{  $total ? number_format($total, 0, '.', ',') : '' }}
                                </th>

                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @else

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
                            Order Code</th>
                        <th
                            style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                            Unit</th>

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
                            Inventory Qty</th>

                        <th
                            style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                            Stock Qty</th>
                        <th
                            style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                            Booking Qty</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $totalInvQty = 0; $totalAtockQty = 0; $totalBookingQty = 0; ?>
                    @foreach ($data as $key => $row)

                        <tr data-key="{{ $key }}">
                            @if ($row->serial != -1)
                            <?php $totalInvQty += $row->inv_qty; $totalAtockQty += $row->stock_qty; $totalBookingQty += $row->booking_qty; ?>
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
                                    {{ $row->order_code ?? '' }}</td>
                                <td
                                    style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">
                                    {{ $row->unit ?? '' }}</td>

                                <td
                                    style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">
                                    {{ $row->item_name ?? '' }}</td>

                                <td
                                    style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">
                                    @foreach ($row->description as $rows)
                                    <p>  {{ strip_tags($rows) }} </p>
                                    @endforeach
                                </td>

                                <td
                                    style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">
                                    {{ $row->uom ?? 'Yard' }} </td>

                                <td
                                    style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">
                                    {{ number_format($row->inv_qty, 2, '.', ',') ?? '' }}</td>

                                <td
                                    style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">
                                    {{ number_format($row->stock_qty, 2, '.', ',') ?? '' }}</td>

                                <td
                                    style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">
                                    {{ number_format($row->booking_qty, 2, '.', ',') ?? '' }}</td>

                            @else
                                <td colspan="8">Total</td>

                                <th
                                    style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9; font-weight: bold;">
                                    {{  $totalInvQty ? number_format($totalInvQty, 0, '.', ',') : '' }}
                                </th>
                                <th
                                    style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9; font-weight: bold;">
                                    {{  $totalAtockQty ? number_format($totalAtockQty, 0, '.', ',') : '' }}
                                </th>
                                <th
                                    style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9; font-weight: bold;">
                                    {{  $totalBookingQty ? number_format($totalBookingQty, 0, '.', ',') : '' }}
                                </th>

                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @endif
    </div>
</div>
