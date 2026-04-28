@php $i =1;   $totalRequired = 0;$totalBooking = 0;$totalStock = 0; @endphp
@if ($buyer_id == 68)
    @if(count($getDetails) > 0)
        @foreach ($getDetails as $items )
            @foreach ($items as $colorWise)
                @foreach($colorWise->colors as $colors)
                    @foreach ($colors->shades as $details)
                        @php
                            $totalRequired += $details->req_qty ?? 0;
                            $totalBooking += $details->qty ?? 0;
                            $totalStock += $details->stock_booking_qty ?? 0;
                        @endphp
                    @endforeach
                @endforeach
            @endforeach
        @endforeach
    @endif
@endif

<div class="row fs-10 print-thread">
    <div class="col-sm-12">
        <table class="table table-bordered" style="width: 100%;">
                        @foreach ($bookingDetails as $key => $booking )
                            @if($key == 0)
                                {{-- @if ($buyer_id != 47) --}}
                                    <tr class="text-left">
                                        <td><b>Style:</b></td>
                                        <td>{{ $booking->stl_no??'' }}</td>
                                        @if($supply_send == 0)
                                        <td><b>ODD:</b></td>
                                        <td>{{ $booking->order_delivery_date??'' }}</td>
                                        @endif
                                        <td><b>Season:</b></td>
                                        <td>{{ isset($booking->mr_season_se_id) ? $getSeason[$booking->mr_season_se_id]->se_name : '' }}{{ '-'.$booking->stl_year??''}}</td>
                                        {{-- @if ($buyer_id == 68) --}}
                                            <td><b>Total Garment Qty:</b></td>
                                            <td>{{ $greige_order_qty }}</td>
                                        {{-- @endif --}}
                                    </tr>

                                {{-- @endif --}}
                            @endif
                        @endforeach
        </table>

    </div>
</div>
<div class="row fs-10 print-thread">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100%;">
            <tr class="text-center">
                <th width="2%">SL</th>
                <th width="5%">Item</th>
                {{-- <th width="13%">Article</th> --}}
                <th width="15%">Description</th>
                {{-- <th width="5%">Construction</th> --}}

                {{-- @if ($buyer_id == 47)
                    <th width="10%">Garment Color</th>
                @else --}}
                    <th width="10%">Color</th>
                {{-- @endif --}}
                <th width="5%">Shade</th>
                <th width="5%">Remarks</th>
                <th width="5%">Thread Brand</th>
                <th width="10%">Tex</th>
                @if($supply_send == 0)
                <th width="10%">Extra</th>
                @endif
                @if($supply_send == 0)
                <th width="5%">Required qty</th>
                @endif
                <th width="5%">Booking qty</th>
                @if($supply_send == 0)
                <th width="5%">Stock qty</th>
                @endif
                <th width="5%">UOM</th>
                {{-- <th width="10">Price</th> --}}
                {{-- <th width="5%">Consumption</th> --}}
                {{-- @if ($buyer_id == 68) --}}
                    <th width="5%">Garment qty</th>
                {{-- @endif --}}
                <th width="5%">Trade Term</th>
            </tr>

            <!-- @if(count($getDetails) > 0)
                @foreach ($getDetails as $items )
                    @foreach ($items as $colorWise)
                        @foreach($colorWise->colors as $colors)
                            @foreach ($colors->shades as $details)
                                <tr class="text-center">


                                    @if ($loop->parent->index == 0 && $loop->index == 0)
                                        <td rowspan="{{$colorWise->colorRowSpan}}">{{ $i++ }}</td>
                                        <td rowspan="{{$colorWise->colorRowSpan}}">{{ $booking->item_name??''}}</td>
                                        {{-- <td>{{ isset($booking->art_id)? $article[$booking->art_id]->art_name: ''}}</td> --}}
                                        <td rowspan="{{$colorWise->colorRowSpan}}">{{ $details->description??'' }}</td>
                                        {{-- <td>{{ $booking->construction??'' }}</td> --}}
                                        <td rowspan="{{$colorWise->colorRowSpan}}">
                                            {{-- @if ($buyer_id == 68)
                                                {{$details->pc_nine}} <br>
                                            @endif --}}
                                            @if (isset($color[$details->crl_id]) && !empty($color[$details->crl_id]->clr_addt_name))
                                                @if ($color[$details->crl_id]->clr_addt_name != '')
                                                    {{$color[$details->crl_id]->clr_addt_name??''}} <br>
                                                    {{ $color[$details->crl_id]->clr_name??'' }}
                                                @else
                                                    {{ $color[$details->crl_id]->clr_name??'' }}
                                                @endif
                                            @else
                                                {{ $color[$details->crl_id]->clr_name??'' }}
                                            @endif

                                        </td>
                                    @endif
                                    @if ($loop->index == 0)
                                        <td rowspan="{{$colors->shadeRowSpan}}">{{ $getShade[$details->shade_id]->shade_name??'' }}</td>
                                    @endif
                                    <td>{{ $details->remarks??'' }}</td>
                                    <td>{{ isset($thread_brand[$details->brand]) ? $thread_brand[$details->brand]->name : '' }}</td>
                                    <td>
                                        {{ isset($details->tex_id) ? $getTex[$details->tex_id]->tex_name : '' }}
                                        ({{ isset($details->tex_id) ? $getTex[$details->tex_id]->length.'M' : '' }})
                                    </td>
                                    {{-- <td>{{ $details->unit_consumption??0 }}</td> --}}
                                    {{-- <td>{{ $details->price??0 }}</td>                   --}}
                                    @if($supply_send == 0)
                                    <td>{{ $details->req_qty??0 }}</td>
                                    @endif
                                    <td>{{ $details->qty??0 }}</td>
                                    @if($supply_send == 0)
                                    <td>{{ $details->stock_booking_qty??0 }}</td>
                                    @endif
                                    @if ($loop->parent->index == 0 && $loop->index == 0)
                                        <td rowspan="{{$colorWise->colorRowSpan}}">CONE</td>
                                        {{-- <td rowspan="{{$colorWise->colorRowSpan}}">{{ $booking->uom??'' }}</td> --}}
                                    @endif
                                    {{-- @if ($buyer_id == 68) --}}
                                        <td>{{ $details->garment_qty??0 }}</td>
                                    {{-- @endif --}}
                                    {{-- <td>{{ $details->garment_qty??0 }}</td>                                             --}}
                                    <td>{{ $booking->bom_term??'' }}</td>
                                </tr>
                                @php
                                    $totalBooking += $details->qty
                                @endphp
                            @endforeach
                        @endforeach
                    @endforeach

                @endforeach
            @endif -->
            @if(count($getDetails) > 0)
                @foreach ($getDetails as $items )
                    @foreach ($items as $colorWise )
                        @php
                            $validColors = [];
                            foreach ($colorWise->colors as $c) {
                                if ($supply_send == 1) {
                                    // Only include shades with qty > 0
                                    $validShades = collect($c->shades)->where('qty', '>', 0)->values();
                                } else {
                                    // Keep all shades
                                    $validShades = collect($c->shades)->values();
                                }

                                if ($validShades->count() > 0) {
                                    $c->shadeRowSpan = $validShades->count();
                                    $c->shades = $validShades;
                                    $validColors[] = $c;
                                }
                            }
                            $colorWise->colors = $validColors;
                            $colorWise->colorRowSpan = collect($validColors)->sum('shadeRowSpan');
                            $firstRow = true; // for each colorWise
                        @endphp

                        @foreach($colorWise->colors as $colors)
                            @foreach($colors->shades as $details)
                                <tr class="text-center">
                                    @if ($firstRow)
                                        <td rowspan="{{$colorWise->colorRowSpan}}">{{ $i++ }}</td>
                                        <td rowspan="{{$colorWise->colorRowSpan}}">{{ $booking->item_name??''}}</td>
                                        <td rowspan="{{$colorWise->colorRowSpan}}">{{ $details->description??'' }}</td>
                                        <td rowspan="{{$colorWise->colorRowSpan}}">
                                            @if (isset($details->crl_id))
                                                @if (isset($color[$details->crl_id]) && !empty($color[$details->crl_id]->clr_addt_name))
                                                    {{$color[$details->crl_id]->clr_addt_name??''}} <br>
                                                    {{ $color[$details->crl_id]->clr_name??'' }}
                                                @else
                                                    {{ $color[$details->crl_id]->clr_name??'' }}
                                                @endif
                                            @endif
                                        </td>
                                        @php $firstRow = false; @endphp
                                    @endif
                                    @if ($loop->index == 0)
                                        <td rowspan="{{$colors->shadeRowSpan}}">{{ $getShade[$details->shade_id]->shade_name??'' }}</td>
                                    @endif
                                    <td>{{ $details->remarks??'' }}</td>
                                    <td>{{ isset($thread_brand[$details->brand]) ? $thread_brand[$details->brand]->name : '' }}</td>
                                    <td>
                                        {{ isset($details->tex_id) ? $getTex[$details->tex_id]->tex_name : '' }}
                                        ({{ isset($details->tex_id) ? $getTex[$details->tex_id]->length.'M' : '' }})
                                    </td>
                                    @if($supply_send == 0)
                                    <td>{{ $details->percentage ?? 0 }}%</td>
                                    @endif
                                    @if($supply_send == 0)
                                    <td>{{ $details->req_qty??0 }}</td>
                                    @endif
                                    <td>{{ $details->qty??0 }}</td>
                                    @if($supply_send == 0)
                                    <td>{{ $details->stock_booking_qty??0 }}</td>
                                    @endif
                                    @if ($loop->parent->index == 0 && $loop->index == 0)
                                        <td rowspan="{{$colorWise->colorRowSpan}}">CONE</td>
                                        {{-- <td rowspan="{{$colorWise->colorRowSpan}}">{{ $booking->uom??'' }}</td> --}}
                                    @endif
                                    <td>{{ $details->garment_qty??0 }}</td>
                                    <td>{{ $booking->bom_term??'' }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    @endforeach
                @endforeach
            @endif

            <tr class="font-bold text-center">
                @if($supply_send == 0)
                <td>&nbsp;</td>
                @endif
                <td colspan="8" class="text-right">Total</td>
                @if($supply_send == 0)
                <td>{{ $totalRequired }}</td>
                @endif
                <td>{{ $total_booking_qty_master }}</td>
                @if($supply_send == 0)
                <td>{{ $totalStock }}</td>
                @endif
                <td></td>
                <td></td>
                {{-- @if ($buyer_id == 68) --}}
                <td></td>
                {{-- @endif --}}

            </tr>

        </table>
    </div>
</div>
