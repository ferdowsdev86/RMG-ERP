<!DOCTYPE html>
<html>
<head>
    <title>Cutting Statement</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table-bordered th, .table-bordered td { border: 1px solid #000; padding: 5px; text-align: center; }
        h4 { text-align: center; text-decoration: underline; }
        .text-center {text-align: center;}
        .text-left {text-align: left;}
        .text-right {text-align: right;}
        .mb-10 {margin-bottom: 10px;}
    </style>
</head>
<body>
    <!-- <h4 class="text-center">Cutting Statement</h4>
    <table class="border-0" border="0" style="width:100%;">
        <tr>
            <td><h5 class="text-left">Unit-{{ $bundle->unit_name }}</h5></td>
            <td><h5 class="text-right">{{ $bundle->code }}</h5></td>
        </tr>
    </table> -->
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 20px;">
        <div style="width:100%;">
            <div style="width:33%; float: left">
                <div style="font-weight: bold;">{{ $bundle->code }}</div>
            </div>
            <div style="width:33%; float: left">
                <div style="text-align: center; font-weight: bold; text-decoration: underline; font-size:16px;">
                    Cutting Statement
                </div>
            </div>
            <div style="width:33%; float: left; text-align: right;">
                @if($bundle->unit_logo)
                    <img src="{{ $bundle->unit_logo }}" alt="{{ $bundle->unit_name }}" style="width:80px;">
                @else
                Unit: {{ $bundle->unit_name }}
                @endif
            </div>
        </div>
    </div>
    <br>
    <table class="table-bordered">
        <tr>
            <td><b>Buyer</b></td>
            <td>{{ $bundle->buyer_name??null }}</td>
            <td><b>Order</b></td>
            <td>{{ $bundle->order_no }}</td>
            <td><b>Description</b></td>
            <td>{{ $bundle->stl_description }}</td>
        </tr>
        <tr>
            <td><b>Gmt. Qty</b></td>
            <td>{{ $bundle->garment_qty }}</td>
            <td><b>Color</b></td>
            <td>{{ $bundle->clr_name }}</td>
            <td><b>Color Qty</b></td>
            <td>{{ $bundle->clr_qty }}, <b>Excess Cut - {{ $bundle->excess_cut_prctg }}%</b></td>
        </tr>
        <tr>
            <td><b>Line</b></td>
            <td>{{ $bundle->line_name }}</td>
            <td><b>Input Date</b></td>
            <td>{{ $bundle->statement_date }}</td>
            <td><b>Style</b></td>
            <td>{{ $bundle->stl_no }}</td>
        </tr>
    </table>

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
                        {{ $po->po_no??null }}
                        @if($po->split_po_no && $po->split_po_no != null)
                        <span class="text-red">
                            <br>
                            Split-{{ $po->split_po_no }}
                        </span>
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
    <br>
    <div class="footer-content">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-top: 10px;">
            <div style="width:100%;">
                <div style="width:33%; float: left">
                    <div style="text-align: center;">{{ $bundle->created_by }}</div>
                    <hr style="margin: 1px;">
                    <div style="text-align: center;">Issued</div>
                </div>
                <div style="width:33%; float: left;">
                    <div style="text-align: center;">&nbsp;</div>
                </div>
                <div style="width:33%; float: left;">
                    <div style="text-align: center;">&nbsp;</div>
                    <hr style="margin: 1px;">
                    <div style="text-align: center;">Received</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
