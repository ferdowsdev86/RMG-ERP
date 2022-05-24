<h3 style="text-align: center;">PO Cutting Sheet</h3>
<table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
    <tr>
        <td>
            Buyer :
            @if ($data['buyer_name'])
                @php
                    $totalBuyer = count($data['buyer_name']);
                    $i = 0;
                @endphp
                @foreach ($data['buyer_name'] as $kay => $buyer_name)
                    {{ $buyer_name }}

                    @if ($totalBuyer != ++$i)
                        ,
                    @endif
                @endforeach
            @else
                ALL Buyer
            @endif
        </td>
        <td>
            Delivery Date :
            @if (isset($input['delivery_date']))
                {{ $input['delivery_date'] }}
            @else
                ALL
            @endif
        </td>
    </tr>
    <tr>
        <td>
            Style :
            @if (isset($data['style']->stl_no))
                {{ $data['style']->stl_no }}
            @else
                ALL Style
            @endif
        </td>
        <td>

            @if (isset($data['style']->stl_description))
                Style Description : {{ $data['style']->stl_description }}
            @endif
        </td>
    </tr>
</table>
<br>
<table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:center" border="1">
    <thead>
        <tr>
            <th style="text-align: center">PO NO</th>
            <th style="text-align: center">Color</th>
            <th class="delivery_date" style="text-align: center">Delivery Date</th>
            <th style="text-align: center">Contract No</th>
            @foreach ($data['sizes'] as $size)
                <th style="text-align: center">{{ $size }}</th>
            @endforeach
            <th style="text-align: center">Grand Total</th>
        </tr>
    </thead>
    <tbody>
        @if ($data['po'])
            @foreach ($data['po_no'] as $index1 => $item1)
                <tr>
                    @php
                        $count = 0;
                        foreach ($data['po'][$index1] as $index2 => $item2) {
                            foreach ($data['po'][$index1][$index2] as $index3 => $item3) {
                                $count++;
                            }
                        }
                    @endphp
                    <td rowspan="{{ ($count==0)?1:$count }}">
                        {{ $item1 }}
                    </td>
                    @php
                        $countColor=0;
                    @endphp
                    @foreach ($data['po'][$index1] as $index2 => $item2)
                    @if (++$countColor>1)
                        <tr>
                    @endif
                        <td rowspan="{{ count($data['po'][$index1][$index2]) }}">
                            {{ $data['colors'][$index2]->clr_name }}
                        </td>
                        @php
                            $countDate=0;
                        @endphp
                        @foreach ($data['po'][$index1][$index2] as $index3 => $item3)
                        @if (++$countDate>1)
                            <tr>
                        @endif
                            <td>
                                {{ $index3 }}
                            </td>
                            <td>
                                K-0001
                            </td>
                            @foreach ($data['sizes'] as $size)
                                @php
                                    $sizeWiseQuantity = 0;
                                    foreach ($item3 as $sizQty) {
                                        if ($size == $sizQty->mr_product_pallete_name) {
                                            $sizeWiseQuantity += (int)$sizQty->qty;
                                        }
                                    }
                                @endphp
                                <td>{{ $sizeWiseQuantity }}</td>
                            @endforeach
                            @php
                                $dateWiseTatalQty = 0;
                                foreach ($item3 as $sizQty) {

                                    if (isset($sizQty->mr_product_pallete_name)) {
                                        $dateWiseTatalQty += (int)$sizQty->qty;
                                    }
                                }
                            @endphp
                            <td>{{ $dateWiseTatalQty }}</td>

                            </tr>
                        @endforeach
                    @endforeach
                <tr>
                    <td colspan="4" style="background: yellow;">
                        Grand Total
                    </td>
                    @foreach ($data['sizes'] as $size)
                        @php
                            $columnWiseGrandTotal = 0;
                            foreach ($data['po'][$index1] as $index2 => $item2) {
                                foreach ($item2 as $index3 => $item3) {
                                    foreach ($item3 as $index4 => $item4) {
                                        if ($size == $item4->mr_product_pallete_name) {
                                            $columnWiseGrandTotal += (int)$item4->qty;
                                        }
                                    }
                                }
                            }
                        @endphp

                        <td style="background: yellow;">{{ $columnWiseGrandTotal }}</td>
                    @endforeach

                    @php
                        $rowWiseGrandTotal = 0;
                        foreach ($data['po'][$index1] as $index2 => $item2) {
                            foreach ($item2 as $index3 => $item3) {
                                foreach ($item3 as $index4 => $item4) {
                                    if (isset($item4->mr_product_pallete_name)) {
                                        $rowWiseGrandTotal += (int)$item4->qty;
                                    }
                                }
                            }
                        }
                    @endphp
                    <td style="background: yellow;">{{ $rowWiseGrandTotal }}</td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="5" style="text-align: center">
                    No Data Found!
                </td>
            </tr>
        @endif
    </tbody>
</table>
