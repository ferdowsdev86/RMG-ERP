<div class="row fs-10 print-zipper">
    <div class="col-sm-12">
        <table class="table table-bordered" style="width: 100% !important;">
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
                <th width="10">Tape Color</th>
                <th width="10">Color</th>
                <th width="10">Size</th>
                <th width="10">Mesurement</th>
                <th width="10">Booking qty<br> (in {{ $bookingDetails[0]->uom??'' }})</th>
                <th width="10">Trade Term</th>
            </tr>
            @php
            $i =1;
            @endphp
            @foreach ($bookingDetails as $booking )

                @if(count($getDetails) > 0)
                    @php $j =1; @endphp
                    @foreach($getDetails as $masterDetails)
                        @foreach ($masterDetails as $details)
                        <tr class="text-center">
                            <td>{{ $j++ }}</td>
                            <td>{{ $booking->order_code??'' }}</td>
                            <td>{{ $booking->stl_no??'' }}</td>
                            <td>{{ $getSeason[$booking->mr_season_se_id]->se_name??'' }}{{ '-'.$booking->stl_year??''}}</td>
                            <td>{{ $booking->item_name??''}}</td>
                            <td>{{ $details->description??'' }}</td>
                            <td>{{ $booking->construction??'' }}</td>
                            <td>{{ $booking->uom??'' }}</td>
                            <td>{{ $details->unit_consumption??0 }}</td>
                            <td>{{ $details->price??0 }}</td>
                            <td>{{ $tape_color[$details->tape_id]->tape_color??'' }}</td>
                            <td>@if ($color[$details->crl_id]->clr_addt_name != '')
                                {{$color[$details->crl_id]->clr_addt_name??''}}
                                @else
                                {{ $color[$details->crl_id]->clr_name??'' }}
                                @endif
                            </td>  
                            <td>{{ $size[$details->size_id]->mr_product_pallete_name??'' }}</td>
                            <td>{{ $details->size_length??'' }}</td>
                            
                                                
                            <td>{{ $details->qty??0 }}</td>                                            
                            <td>{{ $booking->bom_term??'' }}</td>
                        </tr>
                            
                        @endforeach
                        {{-- @if (count($getDetails) > 1)
                            <div class="pagebreak"> </div>
                        @endif --}}
                    
                    @endforeach
                    @else
                    <tr class="text-center">
                        <td>{{ $i++ }}</td>
                        <td>{{ $booking->order_code??'' }}</td>
                        <td>{{ $booking->stl_no??'' }}</td>
                        <td>{{ $brandList[$booking->mr_brand_br_id]->br_name??'' }}</td>
                        <td>{{ $getSeason[$booking->mr_season_se_id]->se_name??'' }}{{ '-'.$booking->stl_year??''}}</td>
                        <td>{{ $booking->item_name??''}}</td>
                        <td>{{ $booking->description??'' }}</td>
                        <td>{{ $booking->construction??'' }}</td>
                        <td>{{ $booking->uom??'' }}</td>
                        <td>{{ $booking->greige_consumption??'' }}</td>
                        <td>{{ $booking->greige_unit_price??'' }}</td>
                        <td>{{ $booking->greige_size??'' }}</td>
                        <td>{{ $color[$booking->mr_material_color_id]->clr_name??'' }}</td>
                        <td>{{ $booking->booking_qty??'' }}</td>
                        <td>{{ $booking->bom_term??'' }}</td>
                    </tr>
                @endif
                
            @endforeach

            <tr class="font-bold text-center">
                <td   colspan="14" class="text-right">Total</td>
                <td>{{ $totalBooking }}</td>
                <td></td>
                
            </tr>

        </table>
    </div>
</div>