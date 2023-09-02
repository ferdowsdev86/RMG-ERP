
<div class="px-3 w-100 table-responsive">
    <table
        class="table table-sm table-bordered table-hover"
        style="display: table"
    >
        <thead>
            <tr
                class="sticky-top"
                style="
                    background: aliceblue;
                    z-index: 0;
                "
            >
                <th scope="col">Po NO</th>
                <th scope="col">Order Code</th>
                <th scope="col" style="width: 95px">Style No</th>
                <th scope="col">Country</th>
                <th scope="col">Color</th>
                <th scope="col">Po Delivery Date</th>
                <th scope="col">Total Po Qty</th>
                <th scope="col">Total pkg Qty</th>
                <th scope="col">Size</th>
                <th scope="col">Po Qty</th>
                <th scope="col">Packing Qty</th>
                @if (isset($po->first()->mr_buyer_b_id) && $po->first()->mr_buyer_b_id=="51")
                    <th scope="col">Gender</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @if ($po->count()==0)
                 <tr>
                    <td
                        colspan="11"
                        style="text-align: center"
                    >
                        No Po Found
                    </td>
                </tr>
            @else
                @foreach ($po as $po_item)
                    @php
                        $rowspan = ($po_item->po_size_qty->count()!=0)?$po_item->po_size_qty->count():1;
                    @endphp
                    <tr>
                        <td rowspan="{{$rowspan}}">{{ $po_item->po_no }}</td>
                        <td rowspan="{{$rowspan}}">{{ $po_item->order_code }}</td>
                        <td rowspan="{{$rowspan}}">{{ $po_item->stl_no }}</td>
                        <td rowspan="{{$rowspan}}">{{ $po_item->po_delivery_country_name}}</td>
                        <td rowspan="{{$rowspan}}">{{ $po_item->color }}</td>
                        <td rowspan="{{$rowspan}}">{{ $po_item->po_ex_fty }}</td>
                        <td rowspan="{{$rowspan}}">{{ $po_item->po_qty }}</td>
                        <td rowspan="{{$rowspan}}">{{ $po_item->total_packing_qty }}</td>
                        @php
                            $count=1;
                        @endphp
                        @foreach ($po_item->po_size_qty as $po_size_qty)
                            @if ($count++==1)
                                    <td>{{$po_size_qty->mr_product_pallete_name}}</td>
                                    <td>{{$po_size_qty->qty}}</td>
                                    <td>{{$po_size_qty->packing_qty}}</td>
                                    @if (isset($po->first()->mr_buyer_b_id) && $po->first()->mr_buyer_b_id=="51")
                                        <td>{{$po_size_qty->gender}}</td>
                                    @endif
                                </tr>
                            @else
                                <tr>
                                    <td>{{$po_size_qty->mr_product_pallete_name}}</td>
                                    <td>{{$po_size_qty->qty}}</td>
                                    <td>{{$po_size_qty->packing_qty}}</td>
                                    @if (isset($po->first()->mr_buyer_b_id) && $po->first()->mr_buyer_b_id=="51")
                                        <td>{{$po_size_qty->gender}}</td>
                                    @endif
                                </tr>
                            @endif
                        @endforeach
                @endforeach
            @endif
        </tbody>
    </table>
</div>
