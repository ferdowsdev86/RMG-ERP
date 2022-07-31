<div class="modal-body">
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
                        <input type="number" name="mulbookqty[]"   style="background:#FFFFFF;"
                        class="form-control changesNoBook bookqty bookqtynotify_{{$bookingdetail->order_id}} bookqty_{{$bookingdetail->mr_order_bom_costing_booking_id}}"  onkeyup="checkMulBookQty(this, {{$bookingdetail->precost_req_qty}}, {{$bookingdetail->mr_order_bom_costing_booking_id}})" id='bookqty' autocomplete="off">
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
<button type="button" class="btn btn-primary mul_order_booking_save_btn" onclick="multipleItemadd({{$bookingdetails->first()->mr_order_bom_costing_booking_id}})">Save</button>
</div>


