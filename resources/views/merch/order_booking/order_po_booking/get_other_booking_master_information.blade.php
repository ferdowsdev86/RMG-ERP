<div class="row fs-10">

    <div class="col-md-12">
        <table class="table table-bordered" style="width:100%;">
            @if ($buyer_id != 47)

                <tr>
                    <td><b>To:</b></td>
                    <td>{{ $bookingMaster[0]->sup_name??'' }}</td>
                    <td><b>Booking Date:</b></td>
                    @php
                        $bookingDate = $bookingMaster[0]->created_at != ''?$bookingMaster[0]->created_at:'';
                    @endphp
                    <td>
                        @if($bookingDate != '')
                        {{ date('d-M-y', strtotime($bookingDate)) }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td><b>Attn:</b></td>
                    <td>{{ $bookingMaster[0]->scp_details??'' }}</td>
                    <td><b>Ex-Mil Date:</b></td>
                    <td>{{ date('d-M-y',strtotime($bookingMaster[0]->delivery_date??'')) }}</td>


                </tr>
                <tr>
                    <td><b>From:</b></td>
                    <td>{{ ucfirst($userName) }}</td>
                    <td><b>Ref No:</b></td>
                    <td>{{ $bookingMaster[0]->mr_booking_id??'' }}</td>

                </tr>
                <tr>
                    <td><b>Subject:</b></td>
                    <td>{{ $item_name.' booking information'}}</td>
                    <td><b>Buyer:</b></td>
                    <td>{{ $bookingMaster[0]->b_name??'' }}</td>

                </tr>

                <tr><td><b>Order Ref No:</b></td>
                    <td>{{ $order_ref_no }}</td>
                    <td><b>Garment Exfactory:</b></td>
                    <td>{{ date('d-M-y',strtotime($garment_exfactory_date??'')) }}</td>

                </tr>
                @if (!empty($po_numbers))
                    <tr>
                        <td><b>PO No:</b></td>
                        <td colspan="3">{{ $po_numbers }}</td>
                    </tr>
                @endif
                <tr>
                    <td ><b>Wash:</b></td>
                    <td colspan="{{$notify_unit ? '1' : '3'}}">{{ $styleWash }}</td>
                    @if($notify_unit)
                    <td ><b>Notify Unit:</b></td>
                    <td>{{ $notify_unit ? $notify_unit->hr_unit_name : null }}</td>
                    @endif
                </tr>
            @else

            <tr>
                <td><b>To:</b></td>
                <td>{{ $bookingMaster[0]->sup_name??'' }}</td>
                <td><b>Booking Date:</b></td>
                @php
                    $bookingDate = $bookingMaster[0]->created_at != ''?$bookingMaster[0]->created_at:'';
                @endphp
                <td>
                    @if($bookingDate != '')
                    {{ date('d-M-y', strtotime($bookingDate)) }}
                    @endif
                </td>
            </tr>
            <tr>
                <td><b>Attn:</b></td>
                <td>{{ $bookingMaster[0]->scp_details??'' }}</td>
                <td><b>Season:</b></td>
                <td>{{ $season??'' }}</td>


            </tr>
            <tr>
                <td><b>From:</b></td>
                <td>{{ ucfirst($userName) }}</td>
                <td><b>Style:</b></td>
                <td>{{ $stl_no??'' }}</td>

            </tr>
            <tr>
                <td><b>Buyer:</b></td>
                <td>{{ $bookingMaster[0]->b_name??''}}</td>
                <td><b>Order No:</b></td>
                <td>{{ $poNo }}</td>

            </tr>

            <tr>
                <td><b>Booking Ref No:</b></td>
                <td>{{ $bookingMaster[0]->mr_booking_id??'' }}</td>
                <td><b>Order Ref No:</b></td>
                <td>{{ $order_ref_no }}</td>
            </tr>

            <tr><td><b>Product No:</b></td>
                <td>{{ $product_no }}</td>
                <td><b>Ex-Mill Date:</b></td>
                <td><b>{{ date('d-M-y',strtotime($bookingMaster[0]->delivery_date??'')) }}</b></td>

            </tr>
            <tr>
                <td ><b>Wash:</b></td>
                <td colspan="3"><b>{{ $styleWash }}</b></td>
            </tr>

            @endif



        </table>
    </div>
</div>
