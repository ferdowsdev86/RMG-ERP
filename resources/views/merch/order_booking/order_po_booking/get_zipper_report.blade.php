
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
                                <td>{{ $bookingDetails->sum('greige_order_qty') ?? $bookingDetails }}</td>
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
            <thead>
            <tr class="text-center">
                <th width="2%">SL</th>
                <th width="5%">Item</th>
                <th width="5%">Article</th>
                <th width="20%">Description</th>
                @if($bookingMaster[0]->library_type > 0)
                <th width="20%">PO</th>
                @endif
                
                @if ($buyer_id == 47)
                    <th width="13%">Metal Color</th>
                @else
                    <th width="13%">Color</th>
                @endif
                <th width="10%">Tape Color</th>
                @if (in_array($buyer_id, [49, 51]))
                    <th width="10%">Teeth Color</th>
                    <th width="10%">Puller Color</th>
                @endif
                <th width="5%">Size</th>
                <th width="5%">
                    Measurement <br>
                    @if ($buyer_id == 51)
                        ( cm )
                    @else
                        ( in )
                    @endif
                </th>
                <th width="5%">Booking qty<br> (in Piece)</th>

                @if ($buyer_id != 47)
                    <th width="5%">Construction</th>
                @endif
                <th width="5%">UOM</th>

                {{-- <th width="5">Price</th> --}}

                @if ($buyer_id != 47)
                    <th width="5%">Consumption</th>
                    <th width="5%">Garment qty</th>
                @endif
                <th width="5%">Trade Term</th>
            </tr>
            </thead>
            <tbody>
            @php
                $i =1;
                $totalBooking = 0;
            @endphp
                       {{-- @dd($getDetails) --}}
            @foreach($getDetails as $gkey =>$getDetail)
                @php $booking = $bookingDetails->where('id',$gkey)->first(); @endphp
                @foreach ($getDetail['items'] as $key => $clr)
                    @foreach ($clr->tape as $tkey => $tape)
                        @foreach ($tape->sizes as $index => $details)
                            <tr class="text-center">
                                @if($key == 0 && $tkey == 0 && $index == 0)
                                    <td rowspan="{{$getDetail['rowSpan']}}">{{ $i++ }}</td>
                                    <td rowspan="{{$getDetail['rowSpan']}}">{{ $booking->item_name??''}}</td>
                                    <td rowspan="{{$getDetail['rowSpan']}}">{{ $article[$booking->art_id]->art_name??''}}</td>
                                    <td rowspan="{{$getDetail['rowSpan']}}">{{ $clr->description??'' }}</td>
                                @endif

                                @if ($tkey == 0 && $index == 0)
                                    @if($bookingMaster[0]->library_type > 0)
                                    <td rowspan="{{$clr->rowSpan}}"> {{$clr->po_no}}</td>
                                    @endif
                                    <td rowspan="{{$clr->rowSpan}}">
                                        @if ($buyer_id == 68)
                                            {{$clr->pc_nine}} <br>
                                        @endif
                                        @if ($buyer_id == 47)
                                            @if (isset($clr->clr_id))
                                                {{$clr->teeth_color??''}} <br>
                                            @endif
                                        @else
                                            @if ($clr->clr_id)
                                                @if (isset($color[$clr->clr_id]->clr_addt_name) && !empty($color[$clr->clr_id]->clr_addt_name))
                                                  
                                                    {{$color[$clr->clr_id]->clr_name??'' }}<br>{{$color[$clr->clr_id]->clr_addt_name??''}}

                                                @else
                                                    {{$color[$clr->clr_id]->clr_name??'' }}<br>
                                                @endif
                                            @endif

                                        @endif

                                    </td>
                                    @if (in_array($buyer_id, [49, 51]))
                                    <td rowspan="{{$clr->rowSpan}}">{{$clr->teeth_color??''}}
                                        <br>{{$clr->teeth_color_reference??''}}</td>
                                    <td rowspan="{{$clr->rowSpan}}">{{$clr->puller_color??''}}
                                        <br> {{$clr->puller_color_reference??''}}</td>
                                    @endif
                                   
                                    
                                @endif
                                @if ($index == 0)
                                     <td rowspan="{{$tape->rowSpan}}">{{ isset($tape->tape_id) ? $tape_color[$tape->tape_id]->tape_color : '' }}</td>
                                @endif
                                
                                @if ($buyer_id == 47)
                                    <td>{{ $details->mr_product_size_name??'' }}</td>
                                @else
                                    <td>{{ $details->size_name }} @if($buyer_id != 49)
                                            @if(($export != 'pdf') && !empty($details->mr_product_size_name))
                                                <br>({{ $details->mr_product_size_name }})
                                            @endif
                                        @endif</td>
                                @endif
                                <td>{{ $details->size_length??'' }}</td>
                                <td>{{ $details->booking_qty??0 }}</td>

                                @if ($buyer_id != 47)
                                    <td>{{ $booking->construction??'' }}</td>
                                @endif
                                <td>{{ $booking->uom??'' }}</td>

                                @if ($buyer_id != 47)
                                    <td>{{ $details->unit_consumption??0 }}</td>
                                    <td>{{ $details->qty??0 }}</td>
                                @endif


                                <td>{{ $booking->bom_term??'' }}</td>
                            </tr>
                            @php
                                $totalBooking += $details->booking_qty;
                            @endphp
                        @endforeach
                    @endforeach
                @endforeach
                <tr class="font-bold text-center">
                    <td 
                        @if (in_array($buyer_id, [49, 51]))
                        colspan="{{$bookingMaster[0]->library_type > 0 ? 11 : 10}}"
                        @elseif ($buyer_id == 47)
                        colspan="{{$bookingMaster[0]->library_type > 0 ? 9 : 8}}"
                        @else 
                        colspan="{{$bookingMaster[0]->library_type > 0 ? 9 : 8}}"
                        @endif class="text-right">Sub Total</td>
                    <td>{{ $booking->booking_qty }}</td>
                    <td></td>
                    <td></td>
                    @if ($buyer_id != 47)
                    <td></td>
                    <td></td>
                    <td></td>
                    @endif
                </tr>
            @endforeach


            <tr class="font-bold text-center">
                @if (in_array($buyer_id, [49, 51]))
                    <td colspan="{{$bookingMaster[0]->library_type > 0 ? 11 : 10}}" class="text-right">Total</td>
                    <td>{{ $totalBooking }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                @elseif ($buyer_id == 47)
                    <td colspan="{{$bookingMaster[0]->library_type > 0 ? 9 : 8}}" class="text-right">Total</td>
                    <td>{{ $totalBooking }}</td>
                    <td></td>
                    <td></td>
                @else
                    <td colspan="{{$bookingMaster[0]->library_type > 0 ? 9 : 8}}" class="text-right">Total</td>
                    <td>{{ $totalBooking }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                @endif
            </tr>
            </tbody>
        </table>
    </div>
</div>
