@php
$i =1;
$totalBookingDetails = 0;
$totalBooking = 0;
@endphp
            
@foreach ($bookingDetails as $booking )
@php
    if($booking->qty != ''){
        $totalBookingDetails += $booking->qty;
    }else{
        $totalBookingDetails += $booking->booking_qty;
    }
    
@endphp
@endforeach
@if ($buyer_id == 68)
<div class="row fs-10 ">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100%;">
            
            <tbody>
                <tr>
                
                    <td width="79%" class="text-right"> <b>Total:</b>
                    </td>
                    @if(count($getDetails) > 0)
                        <td><b>{{$totalBookingDetails}}</b></td>
                    @else
                        <td><b>{{ $totalBooking }}</b></td>
                    @endif
                </tr>

            </tbody>
            
                       
        </table>
                            
    </div>
</div>   
@endif
<div class="row fs-10">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100%;">
            <tr class="text-center">
                <th width="5">SL</th>
                <th width="10">Order Ref No</th>
                <th width="100">Style</th>
                <th width="10">Season</th>
                <th width="10">Item</th>
                <th width="10">Article</th>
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
            
            @foreach ($bookingDetails as $booking )

            <tr class="text-center">
                <td>{{ $i++ }}</td>
                <td>{{ $booking->order_code??'' }}</td>
                <td>{{ $booking->stl_no??'' }}</td>
                <td>{{ isset($booking->mr_season_se_id) ? $getSeason[$booking->mr_season_se_id]->se_name : '' }}{{ '-'.$booking->stl_year??''}}</td>
                <td>{{ $booking->item_name??''}}</td>
                <td>{{ isset($booking->art_id) ? $article[$booking->art_id]->art_name : ''}}</td>
                <td>@if ($booking->description != '')
                    {{$booking->description??'' }}
                        
                    @else
                    
                    {{ $booking->details_description??'' }}
                    @endif
                </td>
                <td>{{ $booking->construction??'' }}</td>
                <td>{{ $booking->uom??'' }}</td>
                <td>
                    @if ($booking->details_consumption != '')
                    {{$booking->details_consumption??0 }}
                        
                    @else
                    
                    {{ $booking->booking_consumption??0 }}
                    @endif
                </td>
                {{-- <td>{{ $details->price??0 }}</td> --}}
                
                <td>@if ($booking->greige_size != '')
                    {{$booking->greige_size}}
                    @else
                        @if (isset($booking->size_id))
                            @if ($booking->size_id != null)
                            {{ $size[$booking->size_id]->mr_product_pallete_name??'' }}
                            @else
                                {{ $booking->assort_size??'' }}
                            @endif
                        @endif
                        
                    @endif
                </td>
                <td>
                    {{-- @if ($buyer_id == 68)
                        {{$details->pc_nine}} <br>
                    @endif --}}
                    @if (isset($booking->crl_id) && $booking->crl_id != '')
                        @if ($color[$booking->crl_id]->clr_addt_name != '')
                            {{$color[$booking->crl_id]->clr_addt_name??''}}
                        @else
                            {{ $color[$booking->crl_id]->clr_name??'' }}
                        @endif 
                        
                    @else
                        @if (isset($booking->mr_material_color_id) && $booking->mr_material_color_id != 0)
                            @if ($color[$booking->mr_material_color_id]->clr_addt_name != '')
                                {{$color[$booking->mr_material_color_id]->clr_addt_name??''}}
                            @else
                                {{ $color[$booking->mr_material_color_id]->clr_name??'' }}
                            @endif
                        @endif
                    @endif
                    
                </td>  
                                    
                <td>
                    @if ($booking->qty != '')
                        {{ $booking->qty??0 }}
                    @else
                        {{ $booking->booking_qty??0 }}
                    @endif
                </td>
                <td>
                    @if ($booking->details_gmt_qty != '')
                    {{$booking->details_gmt_qty??0 }}
                        
                    @else
                    
                    {{ $booking->mr_booking_garment_qty??0 }}
                    @endif
                </td>                                            
                <td>{{ $booking->bom_term??'' }}</td>
            </tr>
            
                
            @endforeach

            <tr class="font-bold text-center">
                <td colspan="12" class="text-right">Total</td>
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