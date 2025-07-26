<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Excel Report</title>

<body>
<table class="table table-bordered" style="width:100%;">
    <tbody>
        <tr>
            <td colspan="4">
                <img src="{{ public_path($bookingMaster[0]->hr_unit_logo) }}" alt="{{ $bookingMaster[0]->hr_unit_name }}" width="60" height="60" />
            </td>
            <td colspan="6" style="text-align: center;">
                <b style="margin:0;text-align:center; font-size: 12px;">{{ $bookingMaster[0]->hr_unit_name??'' }}</b><br />
                <span style="margin:0;text-align:center; font-size: 10px;">{{ $bookingMaster[0]->hr_unit_address??'' }} </span><br />
                <span style="margin:0;text-align:center; font-size: 8px;"> Email: support@mbmdhaka.com.com ; Tel :
                    {{ $bookingMaster[0]->hr_unit_telephone??'' }}</span>
            </td>
            <td colspan="5"></td>
        </tr>
        <tr>
            <td colspan="15"></td>
        </tr>
        <tr>
            <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="3"><b>To:</b></td>
            <td style="font-weight: bold; font-size:11px;border:1px solid black;"
                colspan="4">{{ $bookingMaster[0]->sup_name??'' }}</td>
            <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="4"><b>Booking Date:</b></td>
            <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="4">{{ date('d-M-y') }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="3"><b>Attn:</b></td>
            <td style="font-weight: bold; font-size:11px;border:1px solid black;"
                colspan="4">{{ $bookingMaster[0]->scp_details??'' }}</td>
            @if ($buyer_id == 68)
            <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="4"><b>Required 
                {{ $bookingDetails[0]->item_name??'' }}
                 Delivery Date:</b></td>
            <td style="font-weight: bold; font-size:11px;border:1px solid black;"
                colspan="4">{{ date('d-M-y',strtotime('+10 days', strtotime($bookingMaster[0]->delivery_date??''))) }}</td>
            @else
            <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="4"><b>Ex-Mil Date:</b></td>
            <td style="font-weight: bold; font-size:11px;border:1px solid black;"
                colspan="4">{{ date('d-M-y',strtotime($bookingMaster[0]->delivery_date??'')) }}</td>
            @endif

        </tr>
        <tr>
            <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="3"><b>From:</b></td>
            <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="4">{{ ucfirst($userName) }}</td>
            <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="4"><b>Ref No:</b></td>
            <td style="font-weight: bold; font-size:11px;border:1px solid black;"
                colspan="4">' {{ $bookingMaster[0]->mr_booking_id ?? '' }}</td>

        </tr>
        <tr>
            <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="3"><b>Subject:</b></td>
            <td style="font-weight: bold; font-size:11px;border:1px solid black;"
                colspan="4">{{ $item_name.' booking information'}}</td>
            <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="4"><b>Buyer:</b></td>
            <td style="font-weight: bold; font-size:11px;border:1px solid black;"
                colspan="4">{{ $bookingMaster[0]->b_name??'' }}</td>

        </tr>
        @if ($buyer_id == 47)
            <tr>
                <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="3"><b>Product No:</b></td>
                <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="4">{{ $product_no }}</td>
                <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="4"><b>Wash:</b></td>
                <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="4">{{ $styleWash }}</td>
            </tr>
        @elseif ($buyer_id == 68)
            <tr>
                <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="3"><b>Wash:</b></td>
                <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="4">{{ $styleWash }}</td>
                <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="4"><b>Order Delivery Date:</b></td>
                <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="4">
                    @if(isset($bookingDetails[0]))
                    {{ date('d-M-y',strtotime($bookingDetails[0]->order_delivery_date??'')) }}
                    @endif
                </td>
            </tr>
        @else
            <tr>
                <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="5"><b>Wash:</b></td>
                <td colspan="10" style="font-weight: bold; font-size:11px;border:1px solid black;">{{ $styleWash }}</td>
            </tr>
        @endif
    </tbody>

</table>
<table class="table table-bordered" style="width: 100%;">
    <tbody>
    @foreach ($bookingDetails as $key => $booking )
        @if($key == 0)
            <tr class="text-left">
                <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="2"><b>Order Ref No:</b>
                </td>
                <td style="font-weight: bold; font-size:11px;border:1px solid black;"
                    colspan="2">{{ $booking->order_code??'' }}</td>
                <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="2"><b>Style:</b></td>
                <td style="font-weight: bold; font-size:11px;border:1px solid black;"
                    colspan="3">{{ $booking->stl_no??'' }}</td>
                <td style="font-weight: bold; font-size:11px;border:1px solid black;" colspan="2"><b>Season:</b></td>
                <td style="font-weight: bold; font-size:11px;border:1px solid black;"
                    colspan="2">{{ isset($booking->mr_season_se_id) ? $getSeason[$booking->mr_season_se_id]->se_name : '' }}{{ '-'.$booking->stl_year??''}}</td>
                @if ($buyer_id == 68)
                    <td style="font-weight: bold; font-size:11px;border:1px solid black;"><b>Total Garment Qty:</b></td>
                    <td style="font-weight: bold; font-size:11px;border:1px solid black;">{{  $bookingDetails->sum('greige_order_qty') ?? $bookingDetails }}</td>
                @endif

            </tr>

        @endif
    @endforeach
    </tbody>
</table>
<table class="table table-bordered" style="width: 100% !important;">
    <tr class="text-center">
        <th style="font-weight: bold; font-size:11px;border:1px solid black; height:50px !important;" width="5">SL</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black;" width="10">Item</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black;" width="10">Article</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black;" width="10">Description</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black;" width="10">Color</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black;" width="10">Tape Color</th>
        @if (in_array($buyer_id, [49, 51]))
            <th style="font-weight: bold; font-size:11px;border:1px solid black;" width="10">Teeth Color</th>
            <th style="font-weight: bold; font-size:11px;border:1px solid black;" width="10">Puller Color</th>
        @endif
        @if($buyer_id == 68)
            <th style="font-weight: bold; font-size:11px;border:1px solid black;" width="10">PC Nine</th>
        @endif
        <th style="font-weight: bold; font-size:11px;border:1px solid black;" width="10">Size</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black;" width="10">Measurement <br>
            @if ($buyer_id == 51)
                ( cm ) 
            @else
                ( in )
            @endif
        </th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black;" width="10">Booking qty<br> (in Piece)</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black;" width="10">Construction</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black;" width="10">UOM</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black;" width="10">Consumption</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black;" width="10">Garment qty</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black;" width="10">Trade Term</th>
    </tr>
    @php
        $i =1;
        $totalBooking = 0;

    @endphp

    @foreach($getDetails as $gkey =>$getDetail)
        @php $booking = $bookingDetails->where('id',$gkey)->first(); @endphp
        @foreach ($getDetail['items']  as $key => $clr)
            @foreach ($clr->tape as $tkey => $tape)
                @foreach ($tape->sizes as $index => $details)
                    {{-- @foreach ($masterDetails as $details) --}}

                    <tr class="text-center">
                        <td style="font-weight: bold; font-size:11px;border:1px solid black;">{{ $i++ }}</td>
                        <td style="font-weight: bold; font-size:11px;border:1px solid black;">{{ $booking->item_name??''}}</td>
                        <td style="font-weight: bold; font-size:11px;border:1px solid black;">{{ $article[$booking->art_id]->art_name??''}}</td>
                        <td style="font-weight: bold; font-size:11px;border:1px solid black;">{{ $details->description??'' }}</td>
                        <td style="font-weight: bold; font-size:11px;border:1px solid black;">
                            @if ($buyer_id == 68)
                                {{$details->pc_nine}} <br>
                            @endif
                            
                            @if (isset($clr->clr_id))
                                @if (isset($color[$clr->clr_id]->clr_addt_name) && !empty($color[$clr->clr_id]->clr_addt_name))
                                    {{$color[$clr->clr_id]->clr_addt_name??''}} <br>
                                    @if(!in_array($buyer_id, [49, 51]))
                                        {{$clr->teeth_color??''}} <br>
                                        {{$clr->puller_color??''}}
                                    @endif
                                @else                                
                                    {{ $color[$clr->clr_id]->clr_name ?? '-' }}<br>                           
                                    @if(!in_array($buyer_id, [49, 51]))
                                        {{$clr->teeth_color ?? null}} <br>
                                        {{$clr->puller_color ?? null}}
                                    @endif
                                @endif
                            @endif
                        </td>
                        <td style="font-weight: bold; font-size:11px;border:1px solid black;">{{ isset($tape->tape_id) ? $tape_color[$tape->tape_id]->tape_color : '' }}</td>
                        @if (in_array($buyer_id, [49, 51]))
                            <td style="font-weight: bold; font-size:11px;border:1px solid black;">{{$clr->teeth_color??''}}
                                <br>{{$clr->teeth_color_reference??''}}</td>
                            <td style="font-weight: bold; font-size:11px;border:1px solid black;">{{$clr->puller_color??''}}
                                <br> {{$clr->puller_color_reference??''}}</td>
                        @endif
                        @if($buyer_id == 68)
                          <td style="font-weight: bold; font-size:11px;border:1px solid black;">
                            {{$details->pc_nine}}
                          </td>
                        @endif
                        <td style="font-weight: bold; font-size:11px;border:1px solid black;">{{ $details->size_name }}</td>
                        <td style="font-weight: bold; font-size:11px;border:1px solid black;">{{ $details->size_length??'' }}</td>
                        <td style="font-weight: bold; font-size:11px;border:1px solid black;">{{ $details->booking_qty??0 }}</td>
                        <td style="font-weight: bold; font-size:11px;border:1px solid black;">{{ $booking->construction??'' }}</td>
                        <td style="font-weight: bold; font-size:11px;border:1px solid black;">{{ $booking->uom??'' }}</td>
                        <td style="font-weight: bold; font-size:11px;border:1px solid black;">{{ $details->unit_consumption??0 }}</td>
                        <td style="font-weight: bold; font-size:11px;border:1px solid black;">{{ $details->qty??0 }}</td>
                        <td style="font-weight: bold; font-size:11px;border:1px solid black;">{{ $booking->bom_term??'' }}</td>
                    </tr>
                    @php
                        $totalBooking += $details->booking_qty;
                    @endphp
                    {{-- @endforeach --}}
                @endforeach
            @endforeach
        @endforeach
    @endforeach

    <tr class="font-bold text-center">
        @if (in_array($buyer_id, [49, 51]))
        <td colspan="10" class="text-right" style="font-weight: bold; font-size:11px; border:1px solid black;">Total</td>
        @elseif ($buyer_id == 68)
            <td colspan="9" class="text-right" style="font-weight: bold; font-size:11px; border:1px solid black;">Total</td>
        @else
            <td colspan="8" class="text-right" style="font-weight: bold; font-size:11px; border:1px solid black;">Total</td>
        @endif
        <td style="font-weight: bold; font-size:11px;border:1px solid black;">{{ $totalBooking }}</td>
        <td style="font-weight: bold; font-size:11px;border:1px solid black;"></td>
        <td style="font-weight: bold; font-size:11px;border:1px solid black;"></td>
        <td style="font-weight: bold; font-size:11px;border:1px solid black;"></td>
        <td style="font-weight: bold; font-size:11px;border:1px solid black;"></td>
        <td style="font-weight: bold; font-size:11px;border:1px solid black;"></td>
    </tr>
</table>
</body>
</html>

