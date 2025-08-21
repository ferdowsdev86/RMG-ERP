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

                    <td width="79%" class="text-right"> <b>Total Garment Qty:</b>
                    </td>

                        <td><b>{{ $greige_order_qty }}</b></td>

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
                <th width="13%">Style</th>
                <th width="5%">Season</th>
                @endif
                <th width="5%">Item</th>
                <th width="5%">Article</th>
                <th width="9%">Description</th>

                @if ($buyer_id != 47)
                @if (($buyer_id == 68)&&($depends_on == 2 || $depends_on == 3 ))
                <th width="5%">PO No</th>
                <th width="5%">Vendor Code</th>
                @else
                <th width="5%">Construction</th>
                @endif
                
                <th width="5%">Consumption</th>
                @endif
                {{-- <th width="5">Price</th> --}}
                <th width="5%">Size/Width</th>
                <th width="5%">Color</th>
                <th width="5%">Booking qty</th>
                <th width="5%">UOM</th>
                @if ($buyer_id != 47)
                <th width="5%">Garment qty</th>
                @endif
                <th width="5%">Trade Term</th>
            </tr>
            @foreach ($bookingDetails as $booking )
            <tr class="text-center">
                <td>{{ $i++ }}</td>
                @if ($buyer_id != 47)
                <td>{{ $booking->order_code??'' }}</td>
                <td>{{ $booking->stl_no??'' }}</td>
                <td>{{ isset($booking->mr_season_se_id) ? $getSeason[$booking->mr_season_se_id]->se_name : '' }}{{ '-'.$booking->stl_year??''}}</td>
                @endif
                <td>{{ $booking->item_name??''}}</td>
                <td>
                    {{ isset($booking->art_id, $article[$booking->art_id]) ? $article[$booking->art_id]->art_name : '' }}
                </td>

                <td>
                    @if($booking->carton_type_id != '' && $booking->carton_type_id != 0)
                        {{$carton_type[$booking->carton_type_id]->type}}
                        <br>
                    @endif
                    @if ($booking->description != '')
                    {{$booking->description??'' }}

                    @else
                    {{ $booking->details_description??'' }}
                    @endif
                </td>
                @if ($buyer_id != 47)
                @if (($buyer_id == 68)&&($depends_on == 2 || $depends_on == 3 ))
                <td>{{ $booking->po_no??'' }}</td>
                <td>{{ $booking->vendor_code??'' }}</td>
                @else
                <td>{{ $booking->construction??'' }}</td>
                @endif
                
                <td>
                    @if ($booking->details_consumption != '')
                    {{$booking->details_consumption??0 }}

                    @else

                    {{ $booking->booking_consumption??0 }}
                    @endif
                </td>
                @endif
                {{-- <td>{{ $details->price??0 }}</td> --}}

                <td>@if ($booking->greige_size != '')
                    {{$booking->greige_size}}
                    @else
                        @php
                            $sizeName = $size[$booking->size_id]->mr_product_pallete_name??'';
                        @endphp
                        @if (isset($booking->size_id))
                            @if ($booking->size_id != null && $sizeName)
                            {{$depends_on == 6 ? explode('x', $sizeName)[0] : $sizeName }}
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

                    @if (isset($booking->crl_id) && $booking->crl_id > 0)
                        @if ($color[$booking->crl_id]->clr_addt_name != '')
                            @if ($buyer_id == 68)
                            {{$color[$booking->crl_id]->clr_addt_name??''}}
                            @endif
                            {{ $color[$booking->crl_id]->clr_name??'' }}
                        @else
                            <p class="nowrap">{{ $color[$booking->crl_id]->clr_name??'' }}</p>
                        @endif
                    @else
                        @if (isset($booking->mr_material_color_id) && $booking->mr_material_color_id != 0)
                            @if ($color[$booking->mr_material_color_id]->clr_addt_name != '')
                                @if ($buyer_id == 68)
                                {{$color[$booking->mr_material_color_id]->clr_addt_name??''}}
                                @endif

                                {{ $color[$booking->mr_material_color_id]->clr_name??'' }}
                            @else
                                <p class="nowrap">{{ $color[$booking->mr_material_color_id]->clr_name??'' }}</p>
                            @endif
                        @endif
                    @endif
                    @if($booking->depends_on == 1 && $booking->remarks != null)
                        <p class="nowrap">GMT- {{ $booking->remarks }}</p>     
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
                    @if (isset($booking->booking_uom) && $booking->booking_uom != 0)
                        {{ $uom[$booking->booking_uom]->measurement_name??''}}
                    @else
                        {{ $booking->uom??'' }}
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
                @if ($buyer_id == 47)

                    <td  colspan="6"  class="text-right">Total</td>
                    @if(count($getDetails) > 0)
                        <td>{{$totalBookingDetails}}</td>
                    @else
                        <td>{{ $totalBooking }}</td>
                    @endif
                    <td></td>


                @else

                    <td  colspan="11"  class="text-right">Total</td>
                    @if(count($getDetails) > 0)
                        <td>{{$totalBookingDetails}}</td>
                    @else
                        <td>{{ $totalBooking }}</td>
                    @endif
                    <td></td>
                    <td></td>
                    <td></td>
                @endif


            </tr>

        </table>
    </div>
</div>
