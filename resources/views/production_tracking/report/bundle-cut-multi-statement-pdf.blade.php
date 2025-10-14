<!DOCTYPE html>
<html>
<head>
    <title>Cutting Statements</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table-bordered th, .table-bordered td { border: 1px solid #000; padding: 5px; text-align: center; }
        h4 { text-align: center; text-decoration: underline; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
    @php
        // group by line_id
        $grouped = [];
        $grandTotal = 0;

        foreach ($finalBundles as $data) {
            $lineId = $data['bundle']->line_id;
            $grouped[$lineId][] = $data;

            // accumulate grand total
            $grandTotal += $data['bundle']->total_qty;
        }
        $grouped = array_values($grouped); // reset keys
    @endphp

    <!-- Header (once per line group) -->
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 80px;">
        <div style="width:33%; float: left"></div>
        <div style="width:33%; float: left">
            <div style="text-align: center; font-weight: bold; text-decoration: underline; font-size:16px;">
                Cutting Statement
            </div>
        </div>
        <div style="width:33%; float: left; text-align: right;">
            @php $first = $grouped[0][0]['bundle']; @endphp
            @if($first->unit_logo)
                <img src="{{ $first->unit_logo }}" alt="{{ $first->unit_name }}" style="width:100px;">
            @else
                Unit: {{ $first->unit_name }}
            @endif
        </div>
    </div>

    @foreach($grouped as $lineIndex => $group)
        @php $first = $group[0]['bundle']; @endphp

        <!-- Summary (once per line group) -->
        <table class="table-bordered">
            <tr>
                <td><b>Buyer</b></td>
                <td>{{ $first->buyer_name ?? '' }}</td>
                <td><b>Order</b></td>
                <td>{{ $first->order_no }}</td>
                <td><b>Description</b></td>
                <td colspan="3">{{ $first->stl_description }}</td>
            </tr>
            <tr>
                <td><b>Gmt. Qty</b></td>
                <td>{{ $first->garment_qty }}</td>
                <td><b>Color</b></td>
                <td>{{ $first->clr_name }}</td>
                <td><b>Color Qty</b></td>
                <td colspan="3">{{ $first->clr_qty }}, <b>Excess Cut - {{ $first->excess_cut_prctg }}%</b></td>
            </tr>
            <tr>
                <td><b>Line</b></td>
                <td>{{ $first->line_name }}</td>
                <td><b>Input Date</b></td>
                <td>{{ $first->statement_date }}</td>
                <td><b>Style</b></td>
                <td>{{ $first->stl_no }}</td>
                <td><b>Season</b></td>
                <td>{{ $first->se_name}}</td>
            </tr>
        </table>

        <!-- Multiple PO tables -->
        @foreach($group as $data)
            @php
                $bundle   = $data['bundle'];
                $sizes    = $data['sizes'];
                $po_data  = $data['po_data'];
            @endphp

            <h4 style="text-align: left;">ST-{{ $bundle->id }}</h4>

            <!-- (Shrinkage - {{ $bundle->st_sg }}) -->

            <table class="table-bordered">
                <thead>
                    <tr>
                        <th>{{ $bundle->cut_marker }}</th>
                        <th>PO</th>
                        @foreach($sizes as $size)
                            <th>{{ $size['size_no'] }}</th>
                        @endforeach
                        <th>Total</th>
                        <th>Delivery Date</th>
                        <th>Country</th>
                    </tr>
                </thead>
                <tbody>
                    @php $i=0; @endphp
                    @foreach($po_data as $po)
                        <tr>
                            <td>{{ ++$i }}</td>
                            <td>
                                {{ $po->po_no ?? '' }}
                                @if($po->split_po_no)
                                    <br><span style="color:red;">Split-{{ $po->split_po_no }}</span>
                                @endif
                            </td>
                            @foreach($sizes as $size)
                                <td>{{ $po->size[$size['size_no']] ?? 0 }}</td>
                            @endforeach
                            <td>{{ $po->total_qty }}</td>
                            <td>{{ $po->delivery_dt }}</td>
                            <td>{{ $po->country }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="2"><strong>Total</strong></td>
                        @foreach($sizes as $size)
                            <td><strong>{{ $size['size_qty'] }}</strong></td>
                        @endforeach
                        <td><strong>{{ $bundle->total_qty }}</strong></td>
                        <td colspan="2"></td>
                    </tr>
                </tbody>
            </table>
        @endforeach
    @endforeach

    <!-- Footer (only once at the very end) -->
    <div class="footer-content" style="margin-top:40px; clear:both;">
        <div style="width:33%; float: left; text-align:center;">
            <div>{{ $first->created_by }}</div>
            <hr style="margin:1px;">
            <div>Issued</div>
        </div>
        <div style="width:33%; float: left; text-align:center;">
            <div>Grand Total Qty : <strong>{{ $grandTotal }}</strong></div>
        </div>
        <div style="width:33%; float: left; text-align:center;">
            <div>&nbsp;</div>
            <hr style="margin:1px;">
            <div>Received</div>
        </div>
    </div>
</body>
</html>
