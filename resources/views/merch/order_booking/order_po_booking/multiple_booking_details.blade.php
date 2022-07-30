<table class="table table-striped" style="display: table;">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Gmt Qty</th>
            <th scope="col">Req Qty</th>
            <th scope="col">Booking Qty</th>
        </tr>
    </thead>
    <tbody>
        @php
            $i=1;
        @endphp
        @foreach ($bookingdetails as $bookingdetail)
            <tr>
                <th scope="row">{{$i++}}</th>
                <td>{{ $bookingdetail->req_qty}}</td>
                <td>{{ $bookingdetail->precost_req_qty }}</td>
                <td>
                    <input type="number" name="bookqty[]"   style="background:#FFFFFF;"
                    class="form-control changesNoBook bookqty bookqtynotify_{{$bookingdetail->order_id}}"  onkeyup="checkMulBookQty(this, {{$bookingdetail->precost_req_qty}}, {{$bookingdetail->mr_order_bom_costing_booking_id}})" id='bookqty' autocomplete="off">
                </td>
            </tr>

        @endforeach

    </tbody>
  </table>
