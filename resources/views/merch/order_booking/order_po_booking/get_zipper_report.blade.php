<div class="row fs-10 print-thread">
    <div class="col-sm-12">
        <table class="table table-bordered" style="width: 100%;">
            @foreach ($bookingDetails as $key => $booking )
                @if($key == 0)
                        <tr class="text-left">
                            <td><b>Order Ref No:</b></td>
                            <td>{{ $booking->order_code??'' }}</td>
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
            @endforeach
        </table>
                            
    </div>
</div>
<div class="row fs-10 print-zipper m-0">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100% !important;">
            <tr class="text-center">
                <th width="2">SL</th>
                <th width="10">Item</th>
                <th width="10">Article</th>
                <th width="10">Description</th>
                <th width="10">Color</th>
                <th width="10">Tape Color</th>
                <th width="10">Size</th>
                <th width="10">Mesurement <br> (in {{$zipper_uom}})</th>
                <th width="10">Booking qty<br> (in Piece)</th>
                <th width="10">Construction</th>
                <th width="10">UOM</th>
                <th width="10">Consumption</th>
                {{-- <th width="5">Price</th> --}}
                
                
                <th width="10">Garment qty</th>
                <th width="10">Trade Term</th>
            </tr>
            @php
            $i =1;
            $totalBooking = 0;
            @endphp
            @if ($export == 'mesaurementPdf')

                @foreach ($getDetails as $masterDetails)
                    @foreach ($masterDetails as $details)
                    <tr class="text-center">
                        <td>{{ $i++ }}</td>
                        <td>{{ $booking->item_name??''}}</td>
                        <td>{{ $article[$booking->art_id]->art_name??''}}</td>
                        <td>{{ $details->description??'' }}</td>
                        <td>
                            @if ($buyer_id == 68)
                                {{$details->pc_nine}} <br>
                            @endif 
                            @if (isset($details->crl_id))
                                @if ($color[$details->crl_id]->clr_addt_name != '')
                                    {{$color[$details->crl_id]->clr_addt_name??''}} <br>
                                    {{$details->teeth_color??''}} <br>
                                    {{$details->puller_color??''}} 
                                @else
                                    {{ $color[$details->crl_id]->clr_name??'' }}<br>
                                    {{$details->teeth_color??''}} <br>
                                    {{$details->puller_color??''}} 
                                @endif
                            @endif                                     
                        </td>
                        <td>{{ isset($details->tape_id) ? $tape_color[$details->tape_id]->tape_color : '' }}</td>
                        <td>{{ isset($details->size_id) ? $size[$details->size_id]->mr_product_pallete_name : '' }}</td>
                        <td>{{ $details->size_length??'' }}</td>
                        <td>{{ $details->qty??0 }}</td> 
                        <td>{{ $booking->construction??'' }}</td>
                        <td>{{ $booking->uom??'' }}</td>
                        <td>{{ $details->unit_consumption??0 }}</td>
                        <td>{{ $details->garment_qty??0 }}</td>                                          
                        <td>{{ $booking->bom_term??'' }}</td>
                    </tr>
                    @php
                    $totalBooking += $details->qty;
                    @endphp
                    @endforeach
                @endforeach
            @else
                @foreach ($bookingDetails as $booking )

                    @if(count($getDetails) > 0)
                        @foreach($getDetails as $masterDetails)
                            @foreach ($masterDetails as $details)
                            <tr class="text-center">
                                <td>{{ $i++ }}</td>
                                <td>{{ $booking->item_name??''}}</td>
                                <td>{{ $article[$booking->art_id]->art_name??''}}</td>
                                <td>{{ $details->description??'' }}</td>
                                <td>
                                    @if ($buyer_id == 68)
                                            {{$details->pc_nine}} <br>
                                        @endif 
                                        @if (isset($details->crl_id))
                                            @if ($color[$details->crl_id]->clr_addt_name != '')
                                                {{$color[$details->crl_id]->clr_addt_name??''}} <br>
                                                {{$details->teeth_color??''}} <br>
                                                {{$details->puller_color??''}} 
                                            @else
                                                {{ $color[$details->crl_id]->clr_name??'' }}<br>
                                                {{$details->teeth_color??''}} <br>
                                                {{$details->puller_color??''}} 
                                            @endif
                                        @endif                                     
                                </td>
                                <td>{{ isset($details->tape_id) ? $tape_color[$details->tape_id]->tape_color : '' }}</td>
                                <td>{{ isset($details->size_id) ? $size[$details->size_id]->mr_product_pallete_name : '' }}</td>
                                <td>{{ $details->size_length??'' }}</td>
                                <td>{{ $details->qty??0 }}</td> 
                                <td>{{ $booking->construction??'' }}</td>
                                <td>{{ $booking->uom??'' }}</td>
                                <td>{{ $details->unit_consumption??0 }}</td>
                                <td>{{ $details->garment_qty??0 }}</td>                                          
                                <td>{{ $booking->bom_term??'' }}</td>
                            </tr>
                            @php
                            $totalBooking += $details->qty;
                            @endphp
                            @endforeach
                            {{-- @if (count($getDetails) > 1)
                                <div class="pagebreak"> </div>
                            @endif --}}
                        
                        @endforeach
                        
                    @endif
                    
                @endforeach
            @endif
            <tr class="font-bold text-center">
                <td colspan="8" class="text-right">Total</td>
                <td>{{ $bookingDetails->first()->booking_qty }}</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                
            </tr>

        </table>
    </div>
</div>