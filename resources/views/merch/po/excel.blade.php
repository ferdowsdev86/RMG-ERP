<table>
    <tr>
        <td align="center" colspan="13"
            style=" font-weight: bold; font-size:15px; border:1px solid black; background:#d9d9d9;"><h4>Po Bom</h4></td>
    </tr>

    <tr>

        <th colspan="2" style="font-weight: bold; font-size:11px;border:1px solid black;">Internal Order No :</th>
        <td colspan="2"
            style="font-weight: bold; font-size:11px; border:1px solid black;">{{ (!empty($order->order_code)?$order->order_code:null) }}</td>

        <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Order Quantity :</th>
        <td colspan="2"
            style="font-weight: bold; font-size:11px; text-align: left; border:1px solid black;">{{ (!empty($order->order_qty)?$order->order_qty:null) }}</td>

    </tr>
    <tr>
        <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Buyer :</th>
        <td colspan="2"
            style="font-weight: bold; font-size:11px; border:1px solid black;">{!! $order->b_name??'' !!}</td>


        <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Unit</th>
        <td colspan="2"
            style="font-weight: bold; font-size:11px; border:1px solid black;"> {{ $order->hr_unit_name??'' }} </td>

    </tr>
    <tr>
        <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Delivery Date</th>
        <td colspan="2"
            style="font-weight: bold; font-size:11px; border:1px solid black;">{{ $order->order_delivery_date??'' }}</td>


        <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Style No</th>
        <td colspan="2"
            style="font-weight: bold; font-size:11px; border:1px solid black;">{!! $order->stl_no??'' !!}</td>
    </tr>
    <tr>
        <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Season No</th>
        <td colspan="2"
            style="font-weight: bold; font-size:11px; border:1px solid black;">{!! $order->se_name??'' !!}</td>

        <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Po No</th>
        <td colspan="2"
            style="font-weight: bold; font-size:11px; border:1px solid black;">{!! $order->po_no??'' !!}</td>
    </tr>

    <tr>
        <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Po Qty</th>
        <td colspan="2"
            style="font-weight: bold; font-size:11px;  text-align: left; border:1px solid black;">{!! $order->po_qty??'' !!}</td>

        <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Po Ex FTY</th>
        <td colspan="2"
            style="font-weight: bold; font-size:11px; border:1px solid black;">{!! $order->po_ex_fty??'' !!}</td>
    </tr>

    <tr>
        <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Country Name</th>
        <td colspan="2"
            style="font-weight: bold; font-size:11px; border:1px solid black;">{!! $order->cnt_name??'' !!}</td>

        <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Color</th>
        <td colspan="2"
            style="font-weight: bold; font-size:11px; border:1px solid black;">{!! $order->clr_name??'' !!}</td>
    </tr>

</table>


<table>
    <thead>
    <tr>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Main Category</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Item Name</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Item <br>Description</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Supplier</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Article No/<br>Item Code <br><small>(Thread-tex/count)</small></th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Color/<br>Shades</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Size/Width</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Thread Brand</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">dependency</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">UoM</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Consumption</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Extra (%)</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Extra Qty</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Per Unit Consumption</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Garments Qty</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Required Qty</th>
    </tr>
    </thead>
    <tbody>

    @foreach ($po_bom as $po)
        <tr>
            <td style="font-weight: bold; font-size:11px; border:1px solid black;">{{ $po->mcat_name}}</td>
            <td style="font-weight: bold; font-size:11px; border:1px solid black;">{{ $po->item_name}}</td>
            <td style="font-weight: bold; font-size:11px; border:1px solid black;">{{ $po->item_description}}</td>
            <td style="font-weight: bold; font-size:11px; border:1px solid black;">{{ $po->sup_name}}</td>
            <td style="font-weight: bold; font-size:11px; border:1px solid black;">{{ $po->art_name}}</td>
            <td style="font-weight: bold; font-size:11px; border:1px solid black;">{{ $po->clr_name}}</td>
            <td style="font-weight: bold; font-size:11px; border:1px solid black;">{{ $po->size}}</td>
            <td style="font-weight: bold; font-size:11px; border:1px solid black;">{{ $po->thread_brand}}</td>
            <td style="font-weight: bold; font-size:11px; border:1px solid black;">@if($po->depends_on == 1) Color @elseif($po->depends_on == '2') Size @elseif($po->depends_on == '3') Color & Size @else  @endif</td>
            <td style="font-weight: bold; font-size:11px; border:1px solid black;">{{ $po->uom}}</td>
            <td style="font-weight: bold; font-size:11px; border:1px solid black;">{{ $po->consumption}}</td>
            <td style="font-weight: bold; font-size:11px; border:1px solid black;">{{ $po->extra_percent}}</td>
            <td style="font-weight: bold; font-size:11px; border:1px solid black;"><?= ($po->consumption * $po->extra_percent) / 100 ?></td>
            <td style="font-weight: bold; font-size:11px; border:1px solid black;"><?= $po->extra_percent != 0 ? (($po->consumption * $po->extra_percent) / 100) + $po->consumption : 0  ?></td>
            <td style="font-weight: bold; font-size:11px; border:1px solid black;">{{$po->gmt_qty}}</td>
            <td style="font-weight: bold; font-size:11px; border:1px solid black;">{{$po->requiredqty}}</td>
        </tr>
    @endforeach
    </tbody>
</table>


