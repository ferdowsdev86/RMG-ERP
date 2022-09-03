<div class="row fs-10">
    <div class="col-sm-12 table-responsive">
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
                {{-- <th width="5">Price</th> --}}
                <th width="10">Size</th>
                <th width="10">Color</th>
                <th width="10">Booking qty<br> (in {{ $bookingDetails[0]->uom??'' }})</th>
                <th width="10">Garment qty</th>
                <th width="10">Trade Term</th>
            </tr>
            @php
            $i =1;
            $totalBookingDetails = 0;
            $totalBooking = 0;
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
                                {{-- <td>{{ $details->price??0 }}</td> --}}
                                
                                <td>@if ($booking->greige_size != '')
                                    {{$booking->greige_size}}
                                    @else
                                        @if ($details->size_id != null)
                                            {{ $size[$details->size_id]->mr_product_pallete_name??'' }}
                                        @else
                                            {{ $booking->assort_size??'' }}
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    @if ($buyer_id == 68)
                                        {{$details->pc_nine}} <br>
                                    @endif
                                    @if (isset($color[$details->crl_id]) && $color[$details->crl_id]->clr_addt_name != '')
                                        {{$color[$details->crl_id]->clr_addt_name??''}}
                                    @else
                                        {{ $color[$details->crl_id]->clr_name??'' }}
                                    @endif 
                                </td>  
                                                    
                                <td>{{ $details->qty??0 }}</td>
                                <td>{{ $details->garment_qty??0 }}</td>                                            
                                <td>{{ $booking->bom_term??'' }}</td>
                            </tr>
                            @php
                            $totalBookingDetails += $details->qty;
                        @endphp
                        @endforeach
                    
                    @endforeach
                    @else
                    <tr class="text-center">
                        <td>{{ $i++ }}</td>
                        <td>{{ $booking->order_code??'' }}</td>
                        <td>{{ $booking->stl_no??'' }}</td>
                        <td>{{ $getSeason[$booking->mr_season_se_id]->se_name??'' }}{{ '-'.$booking->stl_year??''}}</td>
                        <td>{{ $booking->item_name??''}}</td>
                        <td>{{ $booking->description??'' }}</td>
                        <td>{{ $booking->construction??'' }}</td>
                        <td>{{ $booking->uom??'' }}</td>
                        <td>{{ number_format(((($booking->greige_consumption ?? 0) * ($booking->extra_percent ?? 0))/100) + $booking->greige_consumption,4,'.','') }}</td>
                        {{-- <td>{{ $booking->greige_unit_price??'' }}</td> --}}
                        <td>
                            @if ($booking->greige_size != '')
                            {{$booking->greige_size}}
                            @else
                            {{ $booking->assort_size??'' }}
                            @endif
                        </td>
                        <td>
                            @if ($booking->mr_material_color_id != 0)
                            {{$color[$booking->mr_material_color_id]->clr_name}}
                            @else
                            {{ $color[$booking->assort_clr_id]->clr_name??'' }}
                            @endif
                        </td>
                        <td>{{ $booking->booking_qty??'' }}</td>
                        <td>{{ $booking->mr_booking_garment_qty??0 }}</td>
                        <td>{{ $booking->bom_term??'' }}</td>
                    </tr>
                    @php
                    $totalBooking += $booking->booking_qty
                    @endphp
                @endif
                
            @endforeach

            <tr class="font-bold text-center">
                <td colspan="11" class="text-right">Total</td>
                @if(count($getDetails) > 0)
                    <td>{{$totalBookingDetails}}</td>
                @else
                    <td>{{ $totalBooking }}</td>
                @endif
                <td></td>
                <td></td>
                
            </tr>

        </table>
    </div>
</div>