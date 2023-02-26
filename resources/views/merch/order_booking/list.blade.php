<div class="panel panel-info">
    <div class="panel-body">
        <table class="table table-striped table-bordered">
            <thead>
                <tr class="success">
                    <th width="5%">SL.</th>
                    <th width="10%">Item</th>
                    <th width="10%">Supplier</th>
                    <th width="10%">Article</th>
                    <th width="10%">Consumption</th>
                    <th width="10%">UOM</th>
                    <th width="10%">Depends</th>
                    <th width="10%">Unit Price</th>
                    <th width="10%">Total Price</th>
                    <th width="10%">Booking Status</th>
                </tr>
            </thead>
            <tbody>
                @php $i=0; @endphp
                @if(count($fabrics) > 0)
                <tr class="type-active">
                    <td colspan="9"> 
                        <h4 class="capilize">Fabric</h4> 
                    </td>
                </tr>
                @endif
                @foreach($fabrics as $item)
                <tr>
                    <td>{{ ++$i }}</td>
                    <td>{{ $item->item_name }}</td>
                    <td>{{ $item->supplier != null?$item->supplier->text:'' }}</td>
                    <td>{{ $item->article != null?$item->article->text:'' }}</td>
                    <td>{{ $item->unit_consumption }}</td>
                    <td>{{ $item->unit_of_measurement != null?$item->unit_of_measurement->measurement_name:'' }}</td>
                    <td> {{ $item->precost_unit_price }}</td>
                    <td> {{ $item->depends_on }}</td>
                    <td> {{ $item->total }}</td>
                    <td> 
                        @if(isset($getBooking[$item->mr_cat_item_id]))
                            @php

                            $bookingId = $getBooking[$item->mr_cat_item_id]->mr_booking_id;
                            @endphp
                            <a class="" href='{{ url("merch/order_po_booking/booking_report/$bookingId") }}' target="_blank" data-toggle="tooltip" data-placement="top" title="" data-original-title="{{ $bookingId }}">
                                Booking complete
                            </a>
                        @else
                            <a class="text-red" href='{{ url("merch/order-booking/create") }}' target="_blank" data-toggle="tooltip" data-placement="top" title="" data-original-title="No Booking">
                                Create Booking
                            </a>
                        @endif
                    </td>
                </tr>
                @endforeach
                @if(count($trims) > 0)
                <tr class="type-active">
                    <td colspan="10"> 
                        <h4 class="capilize">Trims</h4> 
                    </td>
                </tr>
                @endif
                @foreach($trims as $item)
                <tr>
                    <td>{{ ++$i }}</td>
                    <td>{{ $item->item_name }}</td>
                    <td>{{ $item->supplier != null?$item->supplier->text:'' }}</td>
                    <td>{{ $item->article != null?$item->article->text:'' }}</td>
                    <td>{{ $item->unit_consumption }}</td>
                    <td>{{ $item->unit_of_measurement != null?$item->unit_of_measurement->measurement_name:'' }}</td>
                    <td> {{ $item->precost_unit_price }}</td>
                    <td> {{ $item->depends_on }}</td>
                    <td> {{ $item->total }}</td>
                    <td> 
                        @if(isset($getBooking[$item->mr_cat_item_id]))
                            @php

                            $bookingId = $getBooking[$item->mr_cat_item_id]->mr_booking_id;
                            @endphp
                            <a class="" href='{{ url("merch/order_po_booking/booking_report/$bookingId") }}' target="_blank" data-toggle="tooltip" data-placement="top" title="" data-original-title="{{ $bookingId }}">
                                Booking complete
                            </a>
                        @else
                            <a class="text-red" href='{{ url("merch/order-booking/create") }}' target="_blank" data-toggle="tooltip" data-placement="top" title="" data-original-title="No Booking">
                                Create Booking
                            </a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>