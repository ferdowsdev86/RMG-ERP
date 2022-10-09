<div class="row fs-10">
    <div class="col-md-12">
        <table class="table table-bordered" style="width:100%;">
            @if ($buyer_id == 47)
                @if ($booking_category == 'Greige')
                    <tr>
                        <td><b>To:</b></td>
                        <td>{{ $bookingMaster->first()->sup_name??'' }}</td>
                        <td><b>Greige Booking Date:</b></td>
                        <td>{{ date('d-M-y',strtotime($greige_date??'')) }}</td>
                    </tr>
                    <tr>
                        <td><b>Attn:</b></td>
                        <td>{{ $bookingMaster->first()->scp_details??'' }}</td>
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
                        <td>{{ $bookingMaster->first()->b_name??'' }}</td>
                        <td><b>Order No:</b></td>
                        <td>{{ $po_no??'' }}</td>
                    </tr>
                    <tr>
                        <td><b>Booking Ref No:</b></td>               
                        <td>{{ $bookingMaster->first()->mr_booking_id??'' }}</td>   
                        <td><b>Order Ref No:</b></td>
                        <td>{{ $order_ref_no??'' }}</td>        
                    </tr>
                    <tr>
                        <td><b>Product No:</b></td>
                        <td >{{ $product_no }}</td> 
                        <td><b>Ex-Mil Date:</b></td>
                        <td><b>{{ date('d-M-y',strtotime($bookingMaster->first()->delivery_date??'')) }}</b></td>           
                    </tr>
                    <tr>
                        <td><b>Wash:</b></td>
                        <td colspan="3"><b>{{ $styleWash }}</b></td>   
                    </tr>

                @elseif ($booking_category == 'Assort' && $greige_date != '') 
                    <tr>
                        <td><b>To:</b></td>
                        <td>{{ $bookingMaster->first()->sup_name??'' }}</td>
                        <td><b>Greige Booking Date:</b></td>
                        <td>{{ date('d-M-y',strtotime($greige_date??'')) }}</td>
                    </tr>
                    <tr>
                        <td><b>Attn:</b></td>
                        <td>{{ $bookingMaster->first()->scp_details??'' }}</td>
                        <td><b>Assort Booking Date:</b></td>
                        <td>{{ date('d-M-y',strtotime($booking_date??'')) }}</td>
                    </tr>
                    <tr>
                        <td><b>From:</b></td>
                        <td>{{ ucfirst($userName) }}</td>
                        <td><b>Season:</b></td>
                        <td>{{ $season??'' }}</td> 
                    </tr>
                    <tr>
                        <td><b>Buyer:</b></td>
                        <td>{{ $bookingMaster->first()->b_name??'' }}</td>
                        <td><b>Style:</b></td>
                        <td>{{ $stl_no??'' }}</td>
                        
                        
                    </tr>
                    <tr>
                        
                        <td><b>Booking Ref No:</b></td>
                        <td>{{ $bookingMaster->first()->b_name??'' }}</td>
                        <td><b>Order No:</b></td>
                        <td>{{ $po_no??'' }}</td>    
                    </tr>
                    <tr>
                        <td><b>Ex-Mil Date:</b></td>
                        <td><b>{{ date('d-M-y',strtotime($bookingMaster->first()->delivery_date??'')) }}</b></td> 
                        <td><b>Order Ref No:</b></td>
                        <td>{{ $order_ref_no??'' }}</td>
                        
                    </tr>
                    <tr>
                        <td><b>Wash:</b></td>
                        <td ><b>{{ $styleWash }}</b></td> 
                        <td><b>Product No:</b></td>
                        <td >{{ $product_no }}</td>   
                    </tr>

                @elseif ($booking_category == 'Assort' && $greige_date == '') 
                    <tr>
                        <td><b>To:</b></td>
                        <td>{{ $bookingMaster->first()->sup_name??'' }}</td>
                        <td><b>Booking Date:</b></td>
                        <td>{{ date('d-M-y',strtotime($booking_date??'')) }}</td>
                    </tr>
                    <tr>
                        <td><b>Attn:</b></td>
                        <td>{{ $bookingMaster->first()->scp_details??'' }}</td>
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
                        <td>{{ $bookingMaster->first()->b_name??''}}</td>
                        <td><b>Order No:</b></td>
                        <td>{{ $po_no??'' }}</td>
                    </tr>
                    <tr>
                        <td><b>Booking Ref No:</b></td>               
                        <td>{{ $bookingMaster->first()->mr_booking_id??'' }}</td>   
                        <td><b>Order Ref No:</b></td>
                        <td>{{ $order_ref_no??'' }}</td>
                                      
                    </tr>
                    <tr>
                        <td><b>Product No:</b></td>
                        <td >{{ $product_no }}</td>  
                        <td><b>Ex-Mil Date:</b></td>
                        <td><b>{{ date('d-M-y',strtotime($bookingMaster->first()->delivery_date??'')) }}</b></td>              
                    </tr>
                    <tr>
                        <td><b>Wash:</b></td>
                        <td colspan="3"><b>{{ $styleWash }}</b></td>   
                    </tr>
            
                @endif

            @else
                @if ($booking_category == 'Greige')
                    <tr>
                        <td><b>To:</b></td>
                        <td>{{ $bookingMaster->first()->sup_name??'' }}</td>
                        <td><b>Greige Booking Date:</b></td>
                        <td>{{ date('d-M-y',strtotime($greige_date??'')) }}</td> 
                    </tr>
                    <tr>
                        <td><b>Attn:</b></td>
                        <td>{{ $bookingMaster->first()->scp_details??'' }}</td>
                        <td><b>Ex-Mil Date:</b></td>
                        <td>{{ date('d-M-y',strtotime($bookingMaster->first()->delivery_date??'')) }}</td> 
                    </tr>
                    <tr>
                        <td><b>From:</b></td>
                        <td>{{ ucfirst($userName) }}</td>
                        <td><b>Ref No:</b></td>
                        <td>{{ $bookingMaster->first()->mr_booking_id??'' }}</td>
                        
                    </tr>
                    <tr>
                        <td><b>Subject:</b></td>
                        <td>{{ $item_name.' Fabric ('.$booking_category.')'.' booking information'}}</td>
                        <td><b>Buyer:</b></td>
                        <td>{{ $bookingMaster->first()->b_name??'' }}</td>
                        
                    </tr>
                    <tr>
                        <td><b>Wash:</b></td>
                        <td >{{ $styleWash }}</td> 
                        <td><b>Garment Ex-factory:</b></td>               
                        <td>{{ date('d-M-y',strtotime($garment_exfactory_date??'')) }}</td>              
                    </tr>
                @elseif ($booking_category == 'Assort' && $greige_date != '') 
                    <tr>
                        <td><b>To:</b></td>
                        <td>{{ $bookingMaster->first()->sup_name??'' }}</td>
                        <td><b>Greige Booking Date:</b></td>
                        <td>{{ date('d-M-y',strtotime($greige_date??'')) }}</td>
                    </tr>
                    <tr>
                        <td><b>Attn:</b></td>
                        <td>{{ $bookingMaster->first()->scp_details??'' }}</td>
                        <td><b>Assort Booking Date:</b></td>
                        <td>{{ date('d-M-y',strtotime($booking_date??'')) }}</td>
                        
                        
                        
                    </tr>
                    <tr>
                        <td><b>From:</b></td>
                        <td>{{ ucfirst($userName) }}</td>
                        <td><b>Ex-Mil Date:</b></td>
                        <td>{{ date('d-M-y',strtotime($bookingMaster->first()->delivery_date??'')) }}</td>
                        
                        
                    </tr>
                    <tr>
                        <td><b>Subject:</b></td>
                        <td>{{ $item_name.'  Fabric  ('.$booking_category.')'.' booking information'}}</td>
                        <td><b>Ref No:</b></td>
                        <td>{{ $bookingMaster->first()->mr_booking_id??'' }}</td>
                        
                        
                    </tr>
                    <tr>
                        
                        <td><b>Buyer:</b></td>
                        <td>{{ $bookingMaster->first()->b_name??'' }}</td>
                        <td><b>Garment Ex-factory:</b></td>               
                        <td>{{ date('d-M-y',strtotime($garment_exfactory_date??'')) }}</td>     
                    </tr>
                    <tr>
                        <td><b>Wash:</b></td>
                        <td colspan="3">{{ $styleWash }}</td>
                        
                    </tr>

                @elseif ($booking_category == 'Assort' && $greige_date == '') 
                    <tr>
                        <td><b>To:</b></td>
                        <td>{{ $bookingMaster->first()->sup_name??'' }}</td>
                        <td><b>Assort Booking Date:</b></td>
                        <td>{{ date('d-M-y',strtotime($booking_date??'')) }}</td>
                    </tr>
                    <tr>
                        <td><b>Attn:</b></td>
                        <td>{{ $bookingMaster->first()->scp_details??'' }}</td>
                        <td><b>Ex-Mil Date:</b></td>
                        <td>{{ date('d-M-y',strtotime($bookingMaster->first()->delivery_date??'')) }}</td> 
                    </tr>
                    <tr>
                        <td><b>From:</b></td>
                        <td>{{ ucfirst($userName) }}</td>
                        <td><b>Ref No:</b></td>
                        <td>{{ $bookingMaster->first()->mr_booking_id??'' }}</td>
                        
                    </tr>
                    <tr>
                        <td><b>Subject:</b></td>
                        <td>{{ $item_name.'  Fabric  ('.$booking_category.')'.' booking information'}}</td>
                        <td><b>Buyer:</b></td>
                        <td>{{ $bookingMaster->first()->b_name??'' }}</td>
                        
                    </tr>
                    <tr>
                        <td><b>Wash:</b></td>
                        <td >{{ $styleWash }}</td>
                        <td><b>Garment Ex-factory:</b></td>               
                        <td>{{ date('d-M-y',strtotime($garment_exfactory_date??'')) }}</td>                 
                    </tr>
                
                @endif
                
            @endif
            
            
        </table>
    </div>
</div>