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
        <table class="table table-bordered" style="width: 100%;" border="1">
            <thead>
                <tr class="text-center">
                    <td colspan="12" style="text-align: center; font-weight: bold;">
                        <h3>{{ $attrs['title'] }}</h3>
                    </td>
                </tr>
                <tr class="text-center">
                    @php
                        $headers = [
                            'Serial', 'Buyer', 'Mill', 'Order Unit', 'Order Code', 'Order Month', 'Other Year',
                            'PCD', 'Ex Factory Date', 'Order Qty.', 'Color', 'Style', 'Article', 'PI', 'Gate In', 'Challan No',
                            'Package', 'Item', 'UOM', 'Aging (days)', 'Receive Qty.', 'Inprocess', 'Inprocess Roll Count', 'Non QC Inv', 'Non QC Roll Count', 'QC Inv', 'QC INV Roll Count', 'SQC Inv', 'SQC INV Roll Count', 'Total Inv', 'Stock Qty.', 'Stock Roll Count', 'Liability', 'Liability Roll Count',
                            'Leftover Qty.', 'Leftover Roll Count', 'Issue Qty.', 'Store in Hand', 'Store in Hand Rolls (Count)', 'Receive Date', 'Claimed Yds.', 'Claimed Roll Count',
                            'Pre Cost Unit Price', 'KEY'
                        ];
                    @endphp

                    @foreach ($headers as $header)
                        <th style="{{ $thStyle }}">{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>

            <tbody>
                @php $serial = 1; @endphp
                @foreach ($data as $key => $row)
                    @if (isset($row->details))
                        @foreach ($row->details as $_key => $_data)
                            {{-- @dd($_data) --}}
                            @if ($_key == 0)
                                <tr data-key="{{ $key }}_{{ $_key }}">
                                    <td style="{{ $tdStyle }} text-align: right;">{{ $serial }}</td>
                                    <td style="{{ $tdStyle }} text-align: left;">{{ $_data->buyer ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: left;">{{ $_data->sup_name ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: left;">{{ $_data->unit ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: left;">{{ $_data->order_code ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->order_month ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->order_year ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->pcd ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->ex_factory_date ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->order_qty, 0, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->color ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->stl_no ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->art_name ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->pi_no ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->gate_in_code ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->challan_no ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->package ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->item_name ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">Yard</td>
                                    <td style="{{ $tdStyle }} text-align: center;">
                                        {{ $_data->aging }}
                                        @if($_data->additional_aging != null)
                                        / {{ $_data->additional_aging ?? null }}
                                        @endif
                                    </td>
                                    <td rowspan="{{ $row->issued_row_span }}" style="{{ $tdStyle }} text-align: right;">{{ number_format($row->receive, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->incomplete_stock_qty, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->inprocess_rolls, 0, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->non_qc_inv, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->non_qc_inv_rolls, 0, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->qc_inventory_qty, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->qc_inventory_rolls, 0, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->sqc_inventory_qty, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->sqc_inventory_rolls, 0, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->inv_total_qty, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->stock_qty, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->stock_rolls, 0, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->liability_qty, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->liability_rolls, 0, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->leftover, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->leftover_rolls, 2, '.', ',') }}</td>
                                    <td rowspan="{{ $row->issued_row_span }}" style="{{ $tdStyle }} text-align: right;">{{ number_format($row->issued_qty, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->store_in_hand, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->store_in_hand_rolls, 0, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ $_data->receive_date }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->total_claimed_yds ?? 0, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->total_claimed_rolls ?? 0, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->precost_unit_price ?? 0, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ $_data->order_id . "-" . $_data->aw_clr_id . "-" . $_data->art_id . "-" . $_data->item_id }}</td>
                                @php $serial++; @endphp
                            @else
                                <tr data-key="{{ $key }}_{{ $_key }}">
                                    <td style="{{ $tdStyle }} text-align: right;">{{ $serial }}</td>
                                    <td style="{{ $tdStyle }} text-align: left;">{{ $_data->buyer ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: left;">{{ $_data->sup_name ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: left;">{{ $_data->unit ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: left;">{{ $_data->order_code ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->order_month ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->order_year ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->pcd ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->ex_factory_date ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->order_qty, 0, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->color ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->stl_no ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->art_name ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->pi_no ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->gate_in_code ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->challan_no ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->package ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->item_name ?? '' }}</td>
                                    <td style="{{ $tdStyle }} text-align: center;">Yard</td>
                                    <td style="{{ $tdStyle }} text-align: center;">{{ $_data->aging }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->incomplete_stock_qty, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->inprocess_rolls, 0, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->non_qc_inv, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->non_qc_inv_rolls, 0, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->qc_inventory_qty, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->qc_inventory_rolls, 0, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->sqc_inventory_qty, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->sqc_inventory_rolls, 0, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->inv_total_qty, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->stock_qty, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->stock_rolls, 0, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->liability_qty, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->liability_rolls, 0, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->leftover, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->leftover_rolls, 0, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->store_in_hand, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->store_in_hand_rolls, 0, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ $_data->receive_date }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->total_claimed_yds ?? 0, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->total_claimed_rolls ?? 0, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ number_format($_data->precost_unit_price ?? 0, 2, '.', ',') }}</td>
                                    <td style="{{ $tdStyle }} text-align: right;">{{ $_data->order_id . "-" . $_data->aw_clr_id . "-" . $_data->art_id . "-" . $_data->item_id }}</td>
                                </tr>
                                @php $serial++; @endphp
                            @endif
                        @endforeach
                    @else
                        <tr>
                            <td colspan="20" style="{{ $tdStyle }} font-weight:bold;">Total</td>
                            
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_receive'] == 'true' && $row->receive ? number_format($row->receive, 0, '.', ',') : '' }}
                            </th>
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_incomplete'] == 'true' 
                                && $row->incomplete_stock_qty 
                                    ? number_format($row->incomplete_stock_qty, 0, '.', ',') 
                                    : '' }}
                            </th>
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_inventory'] == 'true' && $row->inprocess_rolls ? number_format($row->inprocess_rolls, 0, '.', ',') : '' }}
                            </th>

                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_inventory'] == 'true' && $row->non_qc_inv ? number_format($row->non_qc_inv, 0, '.', ',') : '' }}
                            </th>
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_inventory'] == 'true' && $row->non_qc_inv_rolls ? number_format($row->non_qc_inv_rolls, 0, '.', ',') : '' }}
                            </th>

                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_inventory'] == 'true' && $row->inventory_qty ? number_format($row->qc_inventory_qty, 0, '.', ',') : '' }}
                            </th>
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_inventory'] == 'true' && $row->inventory_rolls ? number_format($row->qc_inventory_rolls, 0, '.', ',') : '' }}
                            </th>

                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_inventory'] == 'true' && $row->inventory_qty ? number_format($row->sqc_inventory_qty, 0, '.', ',') : '' }}
                            </th>
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_inventory'] == 'true' && $row->inventory_rolls ? number_format($row->sqc_inventory_rolls, 0, '.', ',') : '' }}
                            </th>

                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_inventory'] == 'true' && $row->inventory_qty ? number_format($row->inv_total_qty, 0, '.', ',') : '' }}
                            </th>
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_stock'] == 'true' && $row->stock_qty ? number_format($row->stock_qty, 0, '.', ',') : '' }}
                            </th>
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_stock'] == 'true' && $row->stock_rolls ? number_format($row->stock_rolls, 0, '.', ',') : '' }}
                            </th>
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $row->liability_qty ? number_format($row->liability_qty, 0, '.', ',') : '' }}
                            </th>
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $row->liability_rolls ? number_format($row->liability_rolls, 0, '.', ',') : '' }}
                            </th>
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_leftover'] == 'true' && $row->leftover ? number_format($row->leftover, 0, '.', ',') : '' }}
                            </th>
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_leftover'] == 'true' && $row->leftover_rolls ? number_format($row->leftover_rolls, 0, '.', ',') : '' }}
                            </th>
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ $attrs['prev_request']['has_issue'] == 'true' && $row->issue ? number_format($row->issue, 0, '.', ',') : '' }}
                            </th>
                            <td style="{{ $tdStyle }} text-align: right; font-weight:bold;">{{ number_format($row->store_in_hand, 2, '.', ',') }}</td>
                            <td style="{{ $tdStyle }} text-align: right; font-weight:bold;">{{ number_format($row->store_in_hand_rolls, 0, '.', ',') }}</td>
                            <th style="{{ $tdStyle }}">&nbsp;</th>
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ number_format($row->claimed_yds, 2, '.', ',') }}
                            </th>
                            <th style="{{ $tdStyle }} text-align:right; font-weight:bold;">
                                {{ number_format($row->claimed_roll_count, 0, '.', ',') }}
                            </th>
                            <th style="{{ $tdStyle }}">&nbsp;</th>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endif

