<div class="row fs-10">
    
    <div class="col-md-12">
        <table class="table table-bordered" style="width:100%;">
                <tr>
                    <td><b>Unit:</b></td>
                    <td>{{$pIMaster->first()->hr_unit_name??''}}</td>
                    <td><b>Booking No:</b></td>
                    <td>{{ $booking_no??'' }}</td>
                </tr>
                
                <tr>
                    <td><b>Buyer </b></td>
                    <td>{{ $pIMaster->first()->b_name??'' }}</td>
                    <td><b>Garment Qty:</b></td>
                    <td>{{ $greige_order_qty??'' }}</td>
                    
                </tr>
                <tr>
                    <td><b>Supplier:</b></td>
                    <td>{{ $pIMaster->first()->sup_name??''}}</td>
                    <td><b>PI No:</b></td>
                    <td>{{ $pIMaster->first()->pi_no??'' }}</td>
                    
                </tr>
                
                <tr><td><b>Sales Contract No:</b></td>
                    <td>{{ $sales_contract_no }}</td>
                    <td><b>PI Date</b></td>
                    <td>{{ date('d-M-y',strtotime($pIMaster->first()->pi_date??'')) }}</td>
                    
                </tr>
                <tr><td><b>Style:</b></td>
                    <td>{{ $stl_no??'' }}</td>
                    <td><b>Season</b></td>
                    <td>{{ $season??'' }}</td>
                    
                </tr>
                
        </table>
    </div>
</div>