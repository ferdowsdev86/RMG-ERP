<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PI Report</title>

    <style>
        @page {
            margin: 60px 40px;
            border: 1px solid black;
        }

        #footer {
            position: fixed;
            left: 0px;
            bottom: -60px;
            right: 0px;
            height: 60px;
        }

        #footer .page:after {
            content: counter(page, upper-roman);
        }

        body {
            font-family: Poppins, sans-serif;
        }

        td,
        tr {

            font-size: 9px;
        }

        td p {
            padding: 0px;
            margin: 0px;
            font-size: 10px;
        }

        .table-heading th,
        .table-heading td {
            font-size: 9px;
            padding: 0 !important;
        }

        .table-heading p {
            font-size: 9px;
            padding: 0 !important;
            margin: 0 !important;
        }

        .table-authorize {
            font-size: 9px;
            padding: 0 !important;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .text-justify {
            text-align: justify;
        }

        .terms_conditions {
            font-size: 9px;
        }

        .terms_conditions table {
            font-size: 9px;
        }

        th,
        td {
            font-size: 9px;
            vertical-align: middle;
            padding: 5px 8px;
        }

        .table-bordered {
            border: 1px solid #dee2e6;
        }

        table {
            border-collapse: collapse;
        }

        .table-bordered thead th,
        .table-bordered thead td {
            border-bottom-width: 2px;
        }

        .table-bordered thead th {
            border-bottom: 2px solid #dee2e6;
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #dee2e6;
        }

        .print-thread {
            margin-bottom: 1%;
        }

        .h6 {
            margin: 0;
            padding: 0;
        }
    </style>

<body>

    <div id="footer">

    </div>
    <div id="content">
        <div style="float: left; width: 15%;">
            <div style="width: 100px; height: 60px;">
                <img src="{{ public_path($piMaster->hr_unit_logo) }}" alt="{{ $piMaster->hr_unit_name }}"
                    height="60" />
            </div>
        </div>
        <div style="margin-left: 1%; margin-top:1%;  width: 80%; height: 6%;">
            <h3 style="margin:0;text-align:center; font-size: 16px;">{{ $piMaster->hr_unit_name ?? '' }}</h3>
            <h6 style="margin:0;text-align:center; font-size: 10px;">{{ $piMaster->hr_unit_address ?? '' }} </h6>
            <h6 style="margin:0;text-align:center; font-size: 8px;"> Email: support@mbmdhaka.com.com ; Tel :
                {{ $piMaster->hr_unit_telephone ?? '' }}</h6>
        </div>

        <div class="row">
            <div class="col-md-12" style="padding: 0px 20px;">
                <table class="table table-bordered" style="width: 100%">
                    <tbody>
                        <tr>
                            <th class="text-left" style="width: 20%; padding: 3px 5px;">Unit</th>
                            <td style="width: 30%;">{{ $piMaster->hr_unit_name }}</td>
                            <th class="text-left" style="width: 20%; padding: 3px 5px;">Sales Contract No</th>
                            <td style="width: 30%;">{{ $piMaster->lc_contract_no }}</td>
                        </tr>
                        <tr>
                            <th class="text-left" style="width: 20%; padding: 3px 5px;">Buyer</th>
                            <td style="width: 30%;">{{ $piMaster->b_name }}</td>
                            <th class="text-left" style="width: 20%; padding: 3px 5px;">File No</th>
                            <td style="width: 30%;">{{ $piMaster->file_no }}</td>
                        </tr>
                        <tr>
                            <th class="text-left" style="width: 20%; padding: 3px 5px;">Supplier</th>
                            <td style="width: 30%;">{{ $piMaster->sup_name }}</td>
                            <th class="text-left" style="width: 20%; padding: 3px 5px;">Booking No</th>
                            <td style="width: 30%;">{{ $piMaster->booking_no }}</td>
                        </tr>
                        <tr>
                            <th class="text-left" style="width: 20%; padding: 3px 5px;">Style</th>
                            <td style="width: 30%;">{{ $piDetailsMetaFirst->stl_no }}</td>
                            <th class="text-left" style="width: 20%; padding: 3px 5px;">PI No</th>
                            <td style="width: 30%;">{{ $piMaster->pi_no }}</td>
                        </tr>
                        <tr>
                            <th class="text-left" style="width: 20%; padding: 3px 5px;">Season</th>
                            <td style="width: 30%;">{{ $piDetailsMetaFirst->se_name }}</td>
                            <th class="text-left" style="width: 20%; padding: 3px 5px;">PI Quantity</th>
                            <td style="width: 30%;">{{ $piMaster->total_pi_qty }}</td>
                        </tr>
                        <tr>
                            <th class="text-left" style="width: 20%; padding: 3px 5px;">Garment Qty</th>
                            <td style="width: 30%;">{{ $piDetailsMetaFirst->order_qty }}</td>
                            <th class="text-left" style="width: 20%; padding: 3px 5px;">PI Value</th>
                            <td style="width: 30%;">{{ $piMaster->total_pi_value }}</td>
                        </tr>
                        <tr>
                            <th class="text-left" style="width: 20%; padding: 3px 5px;">Garment Ex Factory</th>
                            <td style="width: 30%;">{{ $piDetailsMetaFirst->order_delivery_date }}</td>
                            <th class="text-left" style="width: 20%; padding: 3px 5px;">PI Date</th>
                            <td style="width: 30%;">{{ $piMaster->pi_date }}</td>
                        </tr>
                        <tr>
                            <th class="text-left" style="width: 20%; padding: 3px 5px;">Last Shipment Date</th>
                            <td style="width: 30%;">{{ $piMaster->last_shipment_date }}</td>
                            <th class="text-left" style="width: 20%; padding: 3px 5px;">HS Code</th>
                            <td style="width: 30%;">{{ $piMaster->hs_code }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div><!-- PI Info -->
        
        <div class="row">
            @if (!empty($_data['zipper_data']) && $_data['zipper_data']->count() > 0)
                @php
                    $groups = [];
                @endphp

                {{-- GROUPING --}}
                @foreach($_data['zipper_data'] as $row)
                    @php
                        $groupKey = implode('|||', [
                            $row->item ?? '',
                            $row->hs_code ?? '',
                            $row->article ?? '',
                            $row->po ?? '',
                            ($row->color1 ?? '') . '|' . ($row->color2 ?? ''),
                            $row->tape_color ?? ''
                        ]);

                        if (!isset($groups[$groupKey])) {
                            $groups[$groupKey] = [
                                'item' => $row->item,
                                'hs_code' => $row->hs_code,
                                'article' => $row->article,
                                'po' => $row->po,
                                'color1' => $row->color1,
                                'color2' => $row->color2,
                                'tape_color' => $row->tape_color,
                                'rows' => [],
                                'rowspan' => 0
                            ];
                        }

                        $groups[$groupKey]['rows'][] = $row;
                        $groups[$groupKey]['rowspan']++;
                    @endphp
                @endforeach

                <div class="col-md-12" style="padding:0 20px;">
                    <h6 style="margin: 10px 0px 5px 0px"><b>Zipper:</b></h6>

                    <table class="table table-bordered mb-3" style="width: 100%">
                        <thead>
                            <tr>
                                <th>Serial</th>
                                <th>Item</th>
                                <th>HS Code</th>
                                <th>Article</th>
                                <th>PO No.</th>
                                <th>Color</th>
                                <th>Tape Color</th>
                                <th>Size</th>
                                <th>Measurement</th>
                                <th>PI Qty</th>
                                <th>Price</th>
                                <th>Value</th>
                                <th>Consumption</th>
                                <th>Garment Qty</th>
                            </tr>
                        </thead>

                        <tbody>
                        @php
                            $grandQty = 0;
                            $grandValue = 0;
                        @endphp

                        @forelse($groups as $gIndex => $group)
                            @foreach($group['rows'] as $rIndex => $row)
                                <tr>

                                    {{-- MERGED COLUMNS --}}
                                    @if($rIndex === 0)
                                        <td rowspan="{{ $group['rowspan'] }}">{{ $loop->parent->iteration }}</td>
                                        <td rowspan="{{ $group['rowspan'] }}">{{ $group['item'] }}</td>
                                        <td rowspan="{{ $group['rowspan'] }}">{{ $group['hs_code'] }}</td>
                                        <td rowspan="{{ $group['rowspan'] }}">{{ $group['article'] }}</td>
                                        <td rowspan="{{ $group['rowspan'] }}">{{ $group['po'] }}</td>

                                        <td rowspan="{{ $group['rowspan'] }}">
                                            {{ $group['color1'] ?? '-' }}<br>
                                            {{ $group['color2'] ?? '-' }}
                                        </td>

                                        <td rowspan="{{ $group['rowspan'] }}">{{ $group['tape_color'] ?? '-' }}</td>
                                    @endif

                                    {{-- ROW-LEVEL COLUMNS --}}
                                    <td>{{ $row->size ?? '-' }}</td>
                                    <td>{{ $row->size_length ?? '-' }}</td>
                                    <td>{{ $row->qty }}</td>
                                    <td>{{ $row->price }}</td>
                                    <td>{{ number_format($row->value, 2, '.', ',') }}</td>
                                    <td>{{ $row->consumption ?? '-' }}</td>
                                    <td>{{ $row->garments_qty ?? '-' }}</td>

                                </tr>

                                @php
                                    $grandQty += (float) $row->qty;
                                    $grandValue += (float) $row->value;
                                @endphp
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="14" class="text-center">No data found!</td>
                            </tr>
                        @endforelse

                        {{-- GRAND TOTAL --}}
                        @if(count($groups))
                            <tr class="table-primary font-weight-bold">
                                <th colspan="9" class="text-right">Total</th>
                                <th>{{ $grandQty }}</th>
                                <th></th>
                                <th>{{ number_format($grandValue, 2, '.', ',') }}</th>
                                <th colspan="2"></th>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                </div>

            @endif
            @if (!empty($_data['thread_data']) && $_data['thread_data']->count() > 0)
                @php
                    $groups = [];
                @endphp

                @foreach($_data['thread_data'] as $row)
                    @php
                        $groupKey = implode('|', [
                            $row->item ?? '',
                            $row->uom ?? '',
                            $row->color1 ?? '',
                            $row->shade_name ?? ''
                        ]);

                        if (!isset($groups[$groupKey])) {
                            $groups[$groupKey] = [
                                'item' => $row->item,
                                'uom' => $row->uom,
                                'color1' => $row->color1 ?? '',
                                'color2' => $row->color2 ?? '',
                                'shade_name' => $row->shade_name ?? '',
                                'brand_name' => $row->brand_name ?? '',
                                'tex_name' => $row->tex_name ?? '',
                                'rows' => [],
                                'rowspan' => 0,
                                'totalQty' => 0,
                                'totalValue' => 0
                            ];
                        }

                        $groups[$groupKey]['rows'][] = $row;
                        $groups[$groupKey]['rowspan']++;
                        $groups[$groupKey]['totalQty'] += (float) ($row->qty ?? 0);
                        $groups[$groupKey]['totalValue'] += (float) ($row->value ?? 0);
                    @endphp
                @endforeach

                <div class="col-md-12" style="padding: 0 20px;">
                    <h6 style="margin: 10px 0px 5px 0px"><b>Thread:</b></h6>

                    <table class="table table-bordered mb-3" style="width: 100%">
                        <thead>
                            <tr>
                                <th>Serial</th>
                                <th>Item</th>
                                <th>Color</th>
                                <th>Shade</th>
                                <th>Thread Brand</th>
                                <th>Tex</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Value</th>
                            </tr>
                        </thead>

                        <tbody>
                        @php
                            $grandQty = 0;
                            $grandValue = 0;
                        @endphp

                        @forelse($groups as $gIndex => $group)

                            {{-- DETAIL ROWS --}}
                            @foreach($group['rows'] as $rIndex => $row)
                                <tr>

                                    {{-- MERGED COLUMNS --}}
                                    @if($rIndex === 0)
                                        <td rowspan="{{ $group['rowspan'] }}">{{ $loop->parent->iteration }}</td>

                                        <td rowspan="{{ $group['rowspan'] }}">
                                            {{ $group['item'] }}
                                        </td>

                                        <td rowspan="{{ $group['rowspan'] }}">
                                            {{ $group['color1'] }}<br>
                                            {{ $group['color2'] }}
                                        </td>

                                        <td rowspan="{{ $group['rowspan'] }}">
                                            {{ $group['shade_name'] }}
                                        </td>

                                        <td rowspan="{{ $group['rowspan'] }}">
                                            {{ $group['brand_name'] }}
                                        </td>

                                        <td rowspan="{{ $group['rowspan'] }}">
                                            {{ $group['tex_name'] }}
                                        </td>
                                    @endif

                                    {{-- ROW LEVEL --}}
                                    <td>{{ $row->qty ?? 0 }}</td>
                                    <td>{{ $row->price ?? '' }}</td>
                                    <td>{{ number_format($row->value ?? 0, 2, '.', ',') }}</td>
                                </tr>
                            @endforeach

                            {{-- SUB TOTAL --}}
                            <tr class="font-weight-bold">
                                <th colspan="6" class="text-right">Sub Total</th>
                                <th>{{ $group['totalQty'] }}</th>
                                <th>&nbsp;</th>
                                <th>{{ number_format($group['totalValue'], 2, '.', ',') }}</th>
                            </tr>

                            @php
                                $grandQty += $group['totalQty'];
                                $grandValue += $group['totalValue'];
                            @endphp

                        @empty
                            <tr>
                                <td colspan="9" class="text-center">No data found!</td>
                            </tr>
                        @endforelse

                        {{-- FINAL TOTAL --}}
                        @if(count($groups))
                            <tr class="table-primary font-weight-bold">
                                <th colspan="6" class="text-right">Total</th>
                                <th>{{ $grandQty }}</th>
                                <th>&nbsp;</th>
                                <th>{{ number_format($grandValue, 2, '.', ',') }}</th>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                </div>

            @endif
            @if (!empty($_data['other_data']) && $_data['other_data']->count() > 0)
                <div class="col-md-12" style="padding: 0px 20px;">
                    <h6 style="margin: 10px 0px 5px 0px"><b>Other:</b></h6>

                    @php
                        $columns = [
                            ['key' => 'serial', 'title' => 'Serial'],
                            ['key' => 'item', 'title' => 'Item'],
                            ['key' => 'article', 'title' => 'Article'],
                            ['key' => 'description', 'title' => 'Description'],
                            ['key' => 'color', 'title' => 'Color Code'],
                            ['key' => 'qty', 'title' => 'PI Qty'],
                            ['key' => 'uom', 'title' => 'UOM'],
                            ['key' => 'price', 'title' => 'PI Price'],
                            ['key' => 'value', 'title' => 'PI Value'],
                        ];

                        // totals
                        $totalBookingQty = 0;
                        $grandTotalValueQty = 0;

                        foreach ($_data['other_data'] as $row) {
                            $totalBookingQty += (float) ($row->qty ?? 0);
                            $grandTotalValueQty += (float) ($row->value ?? 0);
                        }

                        // colspan before qty
                        $qtyIndex = collect($columns)->search(fn ($c) => $c['key'] === 'qty');
                        $colspanBeforeQty = $qtyIndex !== false ? $qtyIndex : count($columns);
                    @endphp

                    <table class="table table-bordered mb-3" style="width: 100%">
                        <thead>
                            <tr>
                                @foreach ($columns as $column)
                                    <th>{{ $column['title'] }}</th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                        {{-- When there is data --}}
                        @if (count($_data['other_data']) > 0)

                            @foreach ($_data['other_data'] as $index => $item)
                                <tr>
                                    @foreach ($columns as $column)
                                        <td>
                                            @if ($column['key'] === 'serial')
                                                {{ $index + 1 }}

                                            @elseif ($column['key'] === 'color')
                                                {{ $item->color1 ?? '' }} <br>
                                                {{ $item->color2 ?? '' }}

                                            @else
                                                {{ $item->{$column['key']} ?? '' }}
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach

                            {{-- TOTAL ROW --}}
                            <tr class="table-primary font-weight-bold">
                                <th colspan="{{ $colspanBeforeQty }}" class="text-right">Total</th>
                                <th>{{ $totalBookingQty }}</th>
                                <th colspan="2">&nbsp;</th>
                                <th>{{ number_format($grandTotalValueQty, 2, '.', ',') }}</th>
                            </tr>

                        {{-- No data --}}
                        @else
                            <tr>
                                <td colspan="{{ count($columns) }}" class="text-center">
                                    No data found!
                                </td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                </div>

            @endif
        </div>

        <div class="row">
            <div class="col-md-12" style="margin-top: 20px; padding: 0px 20px;">
                <p style="margin: 0px; padding: 0px;">(ORDER DETAILS):</p>
            </div>

            @if (!empty($_data['zipper_data']) && $_data['zipper_data']->count() > 0)
                <div class="col-md-12" style="padding: 0px 20px;">
                    <h6 style="margin: 10px 0px 5px 0px"><b>Zipper:</b></h6>

                    @php
                        $columns = [
                            ['key' => 'serial', 'title' => 'Serial'],
                            ['key' => 'order', 'title' => 'Order Ref No.'],
                            ['key' => 'item', 'title' => 'Item'],
                            ['key' => 'article', 'title' => 'Article'],
                            ['key' => 'description', 'title' => 'Description'],
                            ['key' => 'width', 'title' => 'Width'],
                            ['key' => 'color', 'title' => 'Color Code'],
                            ['key' => 'qty', 'title' => 'PI QTY'],
                            ['key' => 'uom', 'title' => 'UOM'],
                            ['key' => 'price', 'title' => 'PI Price'],
                            ['key' => 'value', 'title' => 'PI Value'],
                        ];

                        $headerColorSuffix = count($_data['zipper_data']) > 0 ? ($_data['zipper_data'][0]->color_suffix ?? '') : '';

                        $grandTotalBookingQty = 0;
                        $grandTotalValueQty = 0;

                        foreach ($_data['zipper_data'] as $row) {
                            $grandTotalBookingQty += (float) ($row->qty ?? 0);
                            $grandTotalValueQty += (float) ($row->value ?? 0);
                        }

                        $qtyIndex = collect($columns)->search(fn ($c) => $c['key'] === 'qty');
                        $colspanBeforeQty = $qtyIndex !== false ? $qtyIndex : count($columns);
                    @endphp

                    <table class="table table-bordered mb-3" style="width: 100%">
                        <thead>
                            <tr>
                                @foreach ($columns as $column)
                                    <th>
                                        @if (in_array($column['key'], ['teeth_color', 'puller_color']))
                                            {{ $column['title'] }} {{ $headerColorSuffix }}
                                        @else
                                            {{ $column['title'] }}
                                        @endif
                                    </th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                        @if (count($_data['zipper_data']) > 0)

                            @foreach ($_data['zipper_data'] as $index => $item)
                                <tr>
                                    {{-- Serial --}}
                                    <td>{{ $item->serial ?? $index + 1 }}</td>

                                    {{-- Order --}}
                                    <td class="text-center">
                                        @if (($request['view_type'] ?? '') === 'commercial_view')
                                            <span
                                                class="badge badge-info cursor-pointer"
                                                onclick="openAuditModal({{ $item->pi_details_id }})">
                                                {{ $item->order ?? '' }}
                                            </span>
                                        @else
                                            {{ $item->order ?? '' }}
                                        @endif
                                    </td>

                                    {{-- Item --}}
                                    <td>{{ $item->item ?? '' }}</td>

                                    {{-- Article --}}
                                    <td>
                                        {{ $item->article ?? '' }} <br>
                                        {{ $item->composition ?? '' }} <br>
                                        {{ $item->construction ?? '' }}
                                    </td>

                                    {{-- Description --}}
                                    <td>{{ $item->description ?? '-' }}</td>

                                    {{-- Width --}}
                                    <td>{{ $item->width ?? '-' }}</td>

                                    {{-- Color --}}
                                    <td>
                                        {{ $item->color1 ?? '-' }} <br>
                                        {{ $item->color2 ?? '-' }}
                                    </td>

                                    {{-- Qty --}}
                                    <td>{{ $item->qty ?? 0 }}</td>

                                    {{-- UOM --}}
                                    <td>{{ $item->uom ?? '-' }}</td>

                                    {{-- Price --}}
                                    <td>{{ $item->price ?? 0 }}</td>

                                    {{-- Value --}}
                                    <td>{{ number_format($item->value ?? 0, 2, '.', ',') }}</td>
                                </tr>
                            @endforeach

                            {{-- TOTAL --}}
                            <tr class="table-primary font-weight-bold">
                                <th colspan="{{ $colspanBeforeQty }}" class="text-right">Total</th>
                                <th>{{ $grandTotalBookingQty }}</th>
                                <th></th>
                                <th></th>
                                <th>{{ number_format($grandTotalValueQty, 2, '.', ',') }}</th>
                            </tr>

                        @else
                            <tr>
                                <td colspan="{{ count($columns) }}" class="text-center">No data found!</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                </div>
            @endif
            @if (!empty($_data['thread_data']) && $_data['thread_data']->count() > 0)
                <div class="col-md-12" style="padding: 0px 20px;">
                    <h6 style="margin: 10px 0px 5px 0px"><b>Thread:</b></h6>

                    @php
                        $columns = [
                            ['key' => 'serial', 'title' => 'Serial'],
                            ['key' => 'order', 'title' => 'Order Ref No'],
                            ['key' => 'item', 'title' => 'Item'],
                            ['key' => 'article', 'title' => 'Article'],
                            ['key' => 'description', 'title' => 'Description'],
                            ['key' => 'color', 'title' => 'Color'],
                            ['key' => 'qty', 'title' => 'Qty'],
                            ['key' => 'uom', 'title' => 'UOM'],
                            ['key' => 'price', 'title' => 'Price'],
                            ['key' => 'value', 'title' => 'Value'],
                        ];

                        $totalQty = 0;
                        $totalValue = 0;

                        foreach ($_data['thread_data'] as $row) {
                            $totalQty += (float) ($row->qty ?? 0);
                            $totalValue += (float) ($row->value ?? 0);
                        }
                    @endphp

                    <table class="table table-bordered mb-3" style="width: 100%">
                        <thead>
                            <tr>
                                @foreach ($columns as $column)
                                    <th>{{ $column['title'] }}</th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                        @if (count($_data['thread_data']) === 0)

                            <tr>
                                <td colspan="{{ count($columns) }}" class="text-center">
                                    No data found!
                                </td>
                            </tr>

                        @else

                            {{-- DETAIL ROWS --}}
                            @foreach ($_data['thread_data'] as $index => $item)
                                <tr>
                                    {{-- Serial --}}
                                    <td>{{ $index + 1 }}</td>

                                    {{-- Order --}}
                                    <td class="text-center">
                                        @if (($request['view_type'] ?? '') === 'commercial_view')
                                            <span
                                                class="badge badge-info cursor-pointer"
                                                onclick="openAuditModal({{ $item->pi_details_id }})">
                                                {{ $item->order ?? '' }}
                                            </span>
                                        @else
                                            {{ $item->order ?? '' }}
                                        @endif
                                    </td>

                                    {{-- Item --}}
                                    <td>{{ $item->item ?? '' }}</td>

                                    {{-- Article --}}
                                    <td>{{ $item->article ?? '' }}</td>

                                    {{-- Description --}}
                                    <td>{{ $item->description ?? '' }}</td>

                                    {{-- Color --}}
                                    <td>
                                        {{ $item->color1 ?? '' }} <br>
                                        {{ $item->color2 ?? '' }}
                                    </td>

                                    {{-- Qty --}}
                                    <td>{{ $item->qty ?? 0 }}</td>

                                    {{-- UOM --}}
                                    <td>{{ $item->uom ?? '' }}</td>

                                    {{-- Price --}}
                                    <td>{{ $item->price ?? '' }}</td>

                                    {{-- Value --}}
                                    <td>{{ number_format($item->value ?? 0, 2, '.', ',') }}</td>
                                </tr>
                            @endforeach

                            {{-- FINAL TOTAL --}}
                            <tr class="table-primary font-weight-bold">
                                <th colspan="6" class="text-right">Total</th>
                                <th>{{ $totalQty }}</th>
                                <th colspan="2"></th>
                                <th>{{ number_format($totalValue, 2, '.', ',') }}</th>
                            </tr>

                        @endif
                        </tbody>
                    </table>
                </div>

            @endif
            @if (!empty($_data['other_data']) && $_data['other_data']->count() > 0)
                @php
                    $columns = [
                        ['key' => 'serial', 'title' => 'Serial'],
                        ['key' => 'order', 'title' => 'Order Ref No'],
                        ['key' => 'item', 'title' => 'Item'],
                        ['key' => 'article', 'title' => 'Article'],
                        ['key' => 'description', 'title' => 'Description'],
                        ['key' => 'size', 'title' => 'Width'],
                        ['key' => 'color', 'title' => 'Color Code'],
                        ['key' => 'qty', 'title' => 'PI QTY'],
                        ['key' => 'uom', 'title' => 'UOM'],
                        ['key' => 'price', 'title' => 'PI Price'],
                        ['key' => 'value', 'title' => 'PI Value'],
                    ];

                    $totalBookingQty = collect($_data['other_data'])->sum(fn ($row) => (float) ($row->qty ?? 0));
                    $grandTotalValueQty = collect($_data['other_data'])->sum(fn ($row) => (float) ($row->value ?? 0));

                    $qtyIndex = collect($columns)->search(fn ($c) => $c['key'] === 'qty');
                @endphp

                <div class="col-md-12" style="padding: 0 20px;">
                    <h6 style="margin: 10px 0px 5px 0px"><b>Other:</b></h6>

                    <table class="table table-bordered mb-3" style="width: 100%">
                        <thead>
                            <tr>
                                @foreach ($columns as $column)
                                    <th>{{ $column['title'] }}</th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($_data['other_data'] as $row)
                                <tr>
                                    @foreach ($columns as $column)
                                        <td>
                                            {{-- ORDER --}}
                                            @if ($column['key'] === 'order')
                                                {{ $row->order ?? '' }}

                                            {{-- COLOR --}}
                                            @elseif ($column['key'] === 'color')
                                                {{ $row->color1 ?? '' }}<br>
                                                {{ $row->color2 ?? '' }}

                                            {{-- SIZE --}}
                                            @elseif ($column['key'] === 'size')
                                                {{ $row->size ?? '' }}<br>
                                                {{ $row->size_length ?? '' }}

                                            {{-- DEFAULT --}}
                                            @else
                                                {{ $row->{$column['key']} ?? '' }}
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ count($columns) }}" class="text-center">
                                        No data found!
                                    </td>
                                </tr>
                            @endforelse

                            {{-- TOTAL ROW --}}
                            @if(count($_data['other_data']))
                                <tr class="table-primary font-weight-bold">
                                    <th colspan="{{ $qtyIndex }}" class="text-right">Total</th>
                                    <th>{{ number_format($totalBookingQty, 2) }}</th>
                                    <th colspan="2">&nbsp;</th>
                                    <th>{{ number_format($grandTotalValueQty, 2) }}</th>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

            @endif
        </div>

        <div>
            @if ($piMaster->remarks != '')
                <h6 style="margin: 10px 0px 5px 0px">Remarks: {{ $piMaster->remarks }}</h6>
            @endif
        </div>
        <div class="row fs-10 terms_conditions" style="padding: 0px 20px;">
            @if (!empty($supplierTerms))
                <div class="col-sm-12 pl-custom px-3">
                    <h4 style="margin: 10px 0px 5px 0px;">Terms & Conditions:</h4>
                    {!! $supplierTerms !!}
                </div>
            @endif

        </div>

    </div>

</body>

</html>
