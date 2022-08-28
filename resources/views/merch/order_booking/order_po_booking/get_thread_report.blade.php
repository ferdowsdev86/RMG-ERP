<div class="row fs-10 print-thread">
    <div class="col-sm-12">
        <table class="table table-bordered" style="width: 100%;">
            <tr class="text-center">
                <th width="5">SL</th>
                <th width="10">Order No</th>
                <th width="100">Style</th>
                <th width="10">Season</th>
                <th width="10">Item</th>
                <th width="10">Description</th>
                <th width="10">Construction</th>
                <th width="10">UOM</th>
                <th width="10">Consumption</th>
                <th width="5">Price</th>
                <th width="10">Color</th>
                <th width="10">Size</th>
                <th width="10">Booking qty<br> (in {{ $bookingDetails[0]->uom??'' }})</th>
                <th width="10">Trade Term</th>
            </tr>
            @foreach ($bookingDetails as $booking )
                @php $i =1; @endphp
                @foreach($getDetails as $masterDetails)
                    @foreach ($masterDetails as $details)
                    <tr class="text-center">
                        <td>{{ $i++ }}</td>
                        <td>{{ $booking->order_code??'' }}</td>
                        <td>{{ $booking->stl_no??'' }}</td>
                        <td>{{ $getSeason[$booking->mr_season_se_id]->se_name??'' }}{{ '-'.$booking->stl_year??''}}</td>
                        <td>{{ $booking->item_name??''}}</td>
                        <td>{{ $details->description??'' }}</td>
                        <td>{{ $booking->construction??'' }}</td>
                        <td>{{ $booking->uom??'' }}</td>
                        <td>{{ $details->unit_consumption??0 }}</td>
                        <td>{{ $details->price??0 }}</td>
                        <td>{{ $booking->assort_size??'' }}</td>
                        <td>@if ($color[$details->crl_id]->clr_addt_name != '')
                            {{$color[$details->crl_id]->clr_addt_name??''}}
                            @else
                            {{ $color[$details->crl_id]->clr_name??'' }}
                            @endif
                        </td>  
                                            
                        <td>{{ $details->qty??0 }}</td>                                            
                        <td>{{ $booking->bom_term??'' }}</td>
                    </tr>
                    @endforeach
                @endforeach 
            @endforeach

            <tr class="font-bold text-center">
                <td   colspan="12" class="text-right">Total</td>
                <td>{{ $totalBooking }}</td>
                <td></td>
                
            </tr>

        </table>
    </div>
</div>