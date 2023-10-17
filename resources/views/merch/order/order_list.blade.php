<div class="panel panel-info">
    <div class="panel-body">
        <table id="example1" class="table table-striped table-bordered">
            <thead>
                <tr class="success">
                    <th class="bg-primary" width="2%">SL.</th>
                    <th class="bg-primary" width="8%">Order No</th>
                    <th class="bg-primary" width="15%">Unit</th>
                    <th class="bg-primary" width="10%">Buyer</th>
                    <th class="bg-primary" width="8%">Brand</th>
                    <th class="bg-primary" width="8%">Product</th>
                    <th class="bg-primary" width="8%">Season</th>
                    <th class="bg-primary" width="13%">Style No</th>
                    <th class="bg-primary" width="5%">Quantity</th>
                    <th class="bg-primary" width="9%">Delivery Date</th>
                    <th class="bg-primary" width="5%">FOB</th>
                </tr>
            </thead>
            <tbody>
                @php $i=0; @endphp
                @foreach($getOrder as $order)
                <tr>
                    <td>{{ ++$i }}</td>
                    <td>
                        <a class="add-new-child" id="order-view-click-{{ $order->order_id}}" data-orderid="{{ $order->order_id}}" data-type="PO List" data-toggle="tooltip" data-placement="top" title="" data-original-title="PO List">
                            {{ $order->order_code }}
                        </a>
                        
                    </td>
                    <td>{{ $unit[$order->unit_id]['hr_unit_short_name'] ?? '' }}</td>
                    <td>{{ $buyer[$order->mr_buyer_b_id]->b_shortname ?? '' }}</td>
                    <td>{{ $brand[$order->style->mr_brand_br_id]->br_name ?? '' }}</td>
                    <td>{{ $product_type[$order->style->prd_type_id]->prd_type_name ?? '' }}</td>
                    <td>
                        {{ $season[$order->style->mr_season_se_id]->se_name ?? '' }}
                        - {{ date('y', strtotime($order->style->stl_year.'-01-01')) }}
                    </td>
                    <td>{{ $order->style->stl_no??'' }}</td>
                    <td>{{ $order->order_qty }}</td>
                    <td>{{ $order->order_delivery_date }}</td>
                    <td>{{ $orderFOB[$order->order_id] ?? 0 }}</td>
                </tr>
                @endforeach
                @if(count($getOrder) > 1)
                <tr>
                    <td colspan="8">
                        <h4 class="text-right">Total </h4>
                    </td>
                    <td>
                        <h4>{{ $getOrder->sum('order_qty')??0 }}</h4>
                    </td>
                    <td colspan="2"></td>
                </tr>
                @endif
                @if(count($getOrder) == 0)
                <tr>
                    <td colspan="10" class="text-center">No Data Found!</td>
                </tr>
                @endif

            </tbody>
        </table>
    </div>
</div>


