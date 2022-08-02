<div class="modal-body">
    <div class="row">
        <div class="col-6">Article: {{$bookingdetails->first()->art_name}}</div>
        <div class="col-6">Size:{{$bookingdetails->first()->size}}</div>
    </div>
    <div class="row">
        <div class="col-6">Color:{{$bookingdetails->first()->clr_name}}</div>
        @if (isset($bookingdetails->first()->tex_count)&&$bookingdetails->first()->tex_count!="")
            <div class="col-6">Tax Count:{{$bookingdetails->first()->tex_count}}</div>
        @endif
    </div>
    <table class="table table-striped table-bordered" style="display: table; background: aliceblue;">
        <thead>
            <tr>
                <th scope="col">SL.</th>
                <th scope="col">Order No.</th>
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
                    <td>{{ $bookingdetail->order_code}}</td>
                    <td>{{ round($bookingdetail->req_qty,4)}}</td>
                    <td>{{ round($bookingdetail->precost_req_qty,4) }}</td>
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


