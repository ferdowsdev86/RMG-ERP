<div class="panel panel-info">
    <div class="panel-body">
        <table id="example1" class="table table-striped table-bordered">
            <thead>
                <tr class="success">
                    <th width="2%">SL.</th>
                    <th width="8%">Order No</th>
                    <th width="15%">Unit</th>
                    <th width="10%">Buyer</th>
                    <th width="8%">Brand</th>
                    <th width="8%">Season</th>
                    <th width="13%">Style No</th>
                    <th width="5%">Quantity</th>
                    <th width="9%">Delivery Date</th>
                    <th width="5%">FOB</th>
                </tr>
            </thead>
            <tbody>
                @php $i=0; @endphp
                @foreach($getOrder as $order)
                <tr>
                    <td>{{ ++$i }}</td>
                    <td>{{ $order->order_code }}</td>
                    <td>{{ $unit[$order->unit_id]['hr_unit_short_name'] ?? '' }}</td>
                    <td>{{ $buyer[$order->mr_buyer_b_id]->b_shortname ?? '' }}</td>
                    <td>{{ $brand[$order->style->mr_brand_br_id]->br_name ?? '' }}</td>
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
            </tbody>
        </table>
    </div>
</div>

@include('common.drop-down-menu')