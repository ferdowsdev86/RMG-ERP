
<div class="row fs-10 print-thread">
    <div class="col-sm-12">
        <table class="table table-bordered" style="width: 100%;">
            @foreach ($bookingDetails as $key => $booking )
                @if($key == 0)
                @if ($buyer_id != 47)
                        <tr class="text-left">                            
                            <td><b>Style:</b></td>
                            <td>{{ $booking->stl_no??'' }}</td>
                            <td><b>Season:</b></td>
                            <td>{{ isset($booking->mr_season_se_id) ? $getSeason[$booking->mr_season_se_id]->se_name : '' }}{{ '-'.$booking->stl_year??''}}</td>
                            @if ($buyer_id == 68)
                            <td><b>Total Garment Qty:</b></td>
                            <td>{{ $greige_order_qty }}</td>
                            @endif
                            
                        </tr>
                       
                      
                 @endif      
                 @endif      
            @endforeach
        </table>
                            
    </div>
</div>
<div class="row fs-10 print-zipper m-0">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100% !important;">
            <tr class="text-center">
                <th width="2%">SL</th>
                <th width="5%">Item</th>
                <th width="5%">Article</th>
                <th width="20%">Description</th>
                @if ($buyer_id == 47)
                <th width="13%">Metal Color</th>
                @else
                <th width="13%">Color</th>
                @endif
                
                
                <th width="10%">Tape Color</th>
                <th width="5%">Size</th>
                <th width="5%">Mesurement <br> (in {{$zipper_uom}})</th>
                <th width="5%">Booking qty<br> (in Piece)</th>
                
                @if ($buyer_id != 47)
                    <th width="5%">Construction</th>
                @endif
                {{-- <th width="5%">UOM</th> --}}
                
                {{-- <th width="5">Price</th> --}}
                
                
                
                @if ($buyer_id != 47)
                <th width="5%">Consumption</th>
                    <th width="5%">Garment qty</th>
                @endif
                <th width="5%">Trade Term</th>
            </tr>
            @php
            $i =1;
            $totalBooking = 0;
            @endphp
            

                @foreach ($getDetails as $details)
                    {{-- @foreach ($masterDetails as $details) --}}
                    <tr class="text-center">
                        
                        @if ($loop->first)
                        <td rowspan="{{$getDetails->rowSpan}}">{{ $i++ }}</td>
                        <td rowspan="{{$getDetails->rowSpan}}">{{ $booking->item_name??''}}</td>
                        <td rowspan="{{$getDetails->rowSpan}}">{{ $article[$booking->art_id]->art_name??''}}</td>
                        <td rowspan="{{$getDetails->rowSpan}}">{{ $details->description??'' }}</td>

                        <td rowspan="{{$getDetails->rowSpan}}">
                            @if ($buyer_id == 68)
                                {{$details->pc_nine}} <br>
                            @endif
                            @if ($buyer_id == 47)
                                @if (isset($details->clr_id))
                                    {{$details->teeth_color??''}} <br>
                                @endif  
                            @else

                                @if (isset($details->clr_id))
                                    @if ($color[$details->clr_id]->clr_addt_name != '')
                                        {{$color[$details->clr_id]->clr_addt_name??''}} <br>
                                        {{$details->teeth_color??''}} <br>
                                        {{$details->puller_color??''}} 
                                    @else
                                        {{ $color[$details->clr_id]->clr_name??'' }}<br>
                                        {{$details->teeth_color??''}} <br>
                                        {{$details->puller_color??''}} 
                                    @endif
                                @endif  

                            @endif 
                                                               
                        </td>
                        <td rowspan="{{$getDetails->rowSpan}}">{{ isset($details->tape_id) ? $tape_color[$details->tape_id]->tape_color : '' }}</td>
                        @endif
                        
                        
                        
                        
                        @if ($buyer_id == 47)
                        <td>{{ $details->mr_product_size_name??'' }}</td>
                        @else
                        <td>{{ $details->size_name }} @if(($export != 'mesaurementPdf' || $export != 'pdf') && !empty($details->mr_product_size_name))<br>({{ $details->mr_product_size_name }}) @endif</td>
                        @endif
                        <td>{{ $details->size_length??'' }}</td>
                        <td>{{ $details->booking_qty??0 }}</td> 
                        
                        @if ($buyer_id != 47)
                            <td>{{ $booking->construction??'' }}</td>  
                        @endif
                        {{-- <td>{{ $booking->uom??'' }}</td> --}}
                        
                        @if ($buyer_id != 47)
                            <td>{{ $details->unit_consumption??0 }}</td>
                            <td>{{ $details->qty??0 }}</td>    
                        @endif
                                                              
                        <td>{{ $booking->bom_term??'' }}</td>
                    </tr>
                    @php
                    $totalBooking += $details->booking_qty;
                    @endphp
                    {{-- @endforeach --}}
                @endforeach

            <tr class="font-bold text-center">
                
                @if ($buyer_id == 47) 
                    <td colspan="7" class="text-right">Total</td>
                    <td>{{ $totalBooking }}</td>
                    <td></td>
                    <td></td> 
                @else
                    <td colspan="7" class="text-right">Total</td>
                    <td>{{ $totalBooking }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td> 
                @endif
                
                
            </tr>

        </table>
    </div>
</div>