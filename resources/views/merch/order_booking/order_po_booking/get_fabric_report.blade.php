@php
            $i =1;
            $totalBookingDetails = 0;
            $totalBooking = 0;
            @endphp
@if ($buyer_id == 68)
<div class="row fs-10 ">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100%;">
            @foreach ($bookingDetails as $booking )
                    @php
                        if($booking->qty != ''){
                            $totalBookingDetails += $booking->qty;
                        }else{
                            $totalBookingDetails += $booking->booking_qty;
                        }
                        
                    @endphp
            @endforeach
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
                <th width="3%">SL</th>
                @if ($buyer_id != 47)
                    <th width="5%">Order Ref No</th>
                    <th width="15%">Style</th>
                    <th width="6%">Season</th> 
                @endif
                
                <th width="4%">Item</th>
                <th width="15%">Article</th>
                <th width="6%">Description</th>
                @if ($buyer_id != 47)
                <th width="6%">Construction</th>
               
                <th width="3%">UOM</th>
                <th width="3%">Consumption</th> 
                @endif
                <th width="4%">Width</th>
                <th width="4%">Color Code</th>
                <th width="4%">Booking qty<br> (in {{ $bookingDetails[0]->uom??'' }})</th>
                @if ($buyer_id != 47)
                    <th width="4%">Garment qty</th>
                @endif
                <th width="4%">Trade Term</th>
            </tr>
            {{-- @php
            $i =1;
            $totalBookingDetails = 0;
            $totalBooking = 0;
            @endphp --}}
            {{-- @foreach ($bookingDetails as $booking )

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
                                <td>{{ $article[$booking->art_id]->art_name??''}}</td>
                                <td>{{ $details->description??'' }}</td>
                                
                                <td>
                                    @if ($buyer_id != 68)
                                    {{ $booking->construction??'' }}
                                    @endif
                                </td>
                                
                                
                                <td>{{ $booking->uom??'' }}</td>
                                <td>{{ $details->unit_consumption??0 }}</td>
                  
                                <td>{{ $booking->assort_size??'' }}</td>
                                <td>
                                    
                                    @if ($color[$details->crl_id]->clr_addt_name != '')
                                    {{$color[$details->crl_id]->clr_addt_name??''}} <br>
                                    {{ $color[$details->crl_id]->clr_name??'' }}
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
                        <td>{{ $article[$booking->art_id]->art_name??''}}</td>
                        <td>{{ $booking->description??'' }}</td>
                        <td>
                            @if ($buyer_id != 68)
                            {{ $booking->construction??'' }}
                            @endif
                        </td>
                        <td>{{ $booking->uom??'' }}</td>
                        <td>{{ $booking->booking_consumption??0 }}</td>
                        
                        <td>{{ $booking->greige_size??'' }}</td>
                        <td>{{ $color[$booking->mr_material_color_id]->clr_name??'' }}</td>
                        <td>{{ $booking->booking_qty??'' }}</td>
                        <td>{{ $booking->mr_booking_garment_qty??0 }}</td>
                        <td>{{ $booking->bom_term??'' }}</td>
                    </tr>
                    @php
                    $totalBooking += $booking->booking_qty
                    @endphp
                @endif
                
                
                
            @endforeach --}}

            @foreach ($bookingDetails as $booking )

            
                
                        <tr class="text-center">
                            <td>{{ $i++ }}</td>
                            @if ($buyer_id != 47)
                                <td>{{ $booking->order_code??'' }}</td>
                                <td>{{ $booking->stl_no??'' }}</td>
                                <td>{{ isset($booking->mr_season_se_id) ? $getSeason[$booking->mr_season_se_id]->se_name :'' }}{{ '-'.$booking->stl_year??''}}</td>
                            @endif
                            
                            <td>{{ $booking->item_name??''}}</td>
                            <td>{{ isset($booking->art_id) ? $article[$booking->art_id]->art_name : ''}}</td>
                            <td>@if ($booking->description != '')
                                {{$booking->description??'' }}
                                    
                                @else
                                
                                {{ $booking->details_description??'' }}
                                @endif
                            </td>
                            @if ($buyer_id != 47)

                                <td>
                                    @if ($buyer_id != 68)
                                    {{ $booking->construction??'' }}
                                    @endif
                                </td>
                            
                            
                                <td>{{ $booking->uom??'' }}</td>
                                <td>
                                    @if ($booking->details_consumption != '')
                                    {{$booking->details_consumption??0 }}
                                        
                                    @else
                                    
                                    {{ $booking->booking_consumption??0 }}
                                    @endif
                                </td>
                            @endif
                            
                            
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
                                    @if ($buyer_id == 47)
                                            {{ $color[$booking->crl_id]->clr_name??'' }}
                                    @else 
                                        @if ($color[$booking->crl_id]->clr_addt_name != '')
                                        {{$color[$booking->crl_id]->clr_addt_name??''}} <br>
                                        {{ $color[$booking->crl_id]->clr_name??'' }}
                                        @else
                                            {{ $color[$booking->crl_id]->clr_name??'' }}
                                        @endif 
                                    @endif  
                                    
                                    
                                @else
                                    @if (isset($booking->mr_material_color_id) && $booking->mr_material_color_id != 0)
                                        @if ($buyer_id == 47)
                                            {{ $color[$booking->mr_material_color_id]->clr_name??'' }}
                                        @else 
                                            @if ($color[$booking->mr_material_color_id]->clr_addt_name != '')
                                                {{$color[$booking->mr_material_color_id]->clr_addt_name??''}}
                                            @else
                                                {{ $color[$booking->mr_material_color_id]->clr_name??'' }}
                                            @endif 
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
                            @if ($buyer_id != 47)
                                <td>
                                    @if ($booking->details_gmt_qty != '')
                                    {{$booking->details_gmt_qty??0 }}
                                        
                                    @else
                                    
                                    {{ $booking->mr_booking_garment_qty??0 }}
                                    @endif
                                </td> 
                            @endif
                                                                       
                            <td>{{ $booking->bom_term??'' }}</td>
                        </tr>
                        
            
        @endforeach

            <tr class="font-bold text-center">
                <td 
                    @if ($buyer_id != 47)
                        colspan="12" 
                    @else 
                        colspan="6"
                    @endif   
                    class="text-right">Total
                </td>
                @if(count($getDetails) > 0)
                    <td>{{$totalBookingDetails}}</td>
                @else
                    <td>{{ $totalBooking }}</td>
                @endif
                @if ($buyer_id == 47)
                    <td></td>
                @else 
                    <td></td>
                    <td></td>
                @endif 


                
            </tr>

        </table>
    </div>
</div>