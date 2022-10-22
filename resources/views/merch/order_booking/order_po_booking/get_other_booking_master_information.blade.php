<div class="row fs-10">
    
    <div class="col-md-12">
        <table class="table table-bordered" style="width:100%;">
            
            <tr>
                <td><b>To:</b></td>
                <td>{{ $bookingMaster[0]->sup_name??'' }}</td>
                <td><b>Booking Date:</b></td>
                <td>{{ date('d-M-y') }}</td>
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
            @if ($buyer_id == 47)
            <tr>
                <td><b>Order No:</b></td>
                <td>{{ $poNo }}</td>
                <td><b>Product No:</b></td>
                <td>{{ $product_no }}</td> 
            </tr>
            @endif
            <tr><td><b>Order Ref No:</b></td>
                <td>{{ $order_ref_no }}</td>
                <td><b>Garment Exfactory:</b></td>
                <td>{{ date('d-M-y',strtotime($garment_exfactory_date??'')) }}</td>
                
            </tr>
            <tr>
                <td ><b>Wash:</b></td>
                <td colspan="3"><b>{{ $styleWash }}</b></td>
                
            </tr>
            
            
        </table>
    </div>
</div>