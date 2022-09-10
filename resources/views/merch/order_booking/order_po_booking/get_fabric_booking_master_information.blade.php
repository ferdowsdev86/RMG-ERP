<div class="row fs-10">
    <div class="col-md-12">
        <table class="table table-bordered" style="width:100%;">
            @if ($booking_category == 'Greige')
                <tr>
                    <td><b>To:</b></td>
                    <td>{{ $bookingMaster[0]->sup_name??'' }}</td>
                    <td><b>Greige Booking Date:</b></td>
                    <td>{{ $greige_date }}</td>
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
                    <td>{{ $item_name.' Fabric ('.$booking_category.')'.' booking information'}}</td>
                    <td><b>Buyer:</b></td>
                    <td>{{ $bookingMaster[0]->b_name??'' }}</td>
                    
                </tr>
                <tr>
                    <td><b>Wash:</b></td>
                    <td colspan="3">{{ $styleWash }}</td> 
                    <td><b>Garment Exfactory:</b></td>               
                    <td>{{ date('d-M-y',strtotime($garment_exfactory_date??'')) }}</td>              
                </tr>
            @elseif ($booking_category == 'Assort' && $greige_date != '') 
                <tr>
                    <td><b>To:</b></td>
                    <td>{{ $bookingMaster[0]->sup_name??'' }}</td>
                    <td><b>Greaige Booking Date:</b></td>
                    <td>{{ $greige_date }}</td>
                </tr>
                <tr>
                    <td><b>Attn:</b></td>
                    <td>{{ $bookingMaster[0]->scp_details??'' }}</td>
                    <td><b>Assort Booking Date:</b></td>
                    <td>{{ date('d-M-y',strtotime($bookingMaster[0]->created_at??'')) }}</td>
                    
                    
                    
                </tr>
                <tr>
                    <td><b>From:</b></td>
                    <td>{{ ucfirst($userName) }}</td>
                    <td><b>Ex-Mil Date:</b></td>
                    <td>{{ date('d-M-y',strtotime($bookingMaster[0]->delivery_date??'')) }}</td>
                    
                    
                </tr>
                <tr>
                    <td><b>Subject:</b></td>
                    <td>{{ $item_name.'  Fabric  ('.$booking_category.')'.' booking information'}}</td>
                    <td><b>Ref No:</b></td>
                    <td>{{ $bookingMaster[0]->mr_booking_id??'' }}</td>
                    
                    
                </tr>
                <tr>
                    
                    <td><b>Buyer:</b></td>
                    <td>{{ $bookingMaster[0]->b_name??'' }}</td>
                    <td><b>Garment Exfactory:</b></td>               
                    <td>{{ date('d-M-y',strtotime($garment_exfactory_date??'')) }}</td>     
                </tr>
                <tr>
                    <td><b>Wash:</b></td>
                    <td colspan="3">{{ $styleWash }}</td>
                      
                </tr>

            @elseif ($booking_category == 'Assort' && $greige_date == '') 
                <tr>
                    <td><b>To:</b></td>
                    <td>{{ $bookingMaster[0]->sup_name??'' }}</td>
                    <td><b>Assort Booking Date:</b></td>
                    <td>{{ date('d-M-y',strtotime($bookingMaster[0]->created_at??'')) }}</td>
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
                    <td>{{ $item_name.' ('.$booking_category.')'.' booking information'}}</td>
                    <td><b>Buyer:</b></td>
                    <td>{{ $bookingMaster[0]->b_name??'' }}</td>
                    
                </tr>
                <tr>
                    <td><b>Wash:</b></td>
                    <td >{{ $styleWash }}</td>
                    <td><b>Garment Exfactory:</b></td>               
                    <td>{{ date('d-M-y',strtotime($garment_exfactory_date??'')) }}</td>                 
                </tr>
                
            @endif
            
        </table>
    </div>
</div>