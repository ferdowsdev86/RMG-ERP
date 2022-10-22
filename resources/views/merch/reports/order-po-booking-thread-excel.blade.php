<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        <title>Document</title>
    </head>
    <body>
        <table class="table table-bordered" style="width: 100%;">
            <tr>
                <td style="font-size: 11px; border: 1px solid black;" width="20"><b>To:</b></td>
                <td style="font-size: 11px; border: 1px solid black;" width="20">{{ $bookingMaster[0]->sup_name??'' }}</td>
                <td style="font-size: 11px; border: 1px solid black;" width="20"><b>Booking Date:</b></td>
                <td style="font-size: 11px; border: 1px solid black;" width="20">{{ date('d-M-y') }}</td>
            </tr>
            <tr>
                <td style="font-size: 11px; border: 1px solid black;" width="20"><b>Attn:</b></td>
                <td style="font-size: 11px; border: 1px solid black;" width="20">{{ $bookingMaster[0]->scp_details??'' }}</td>
                <td style="font-size: 11px; border: 1px solid black;" width="20"><b>Ex-Mil Date:</b></td>
                <td style="font-size: 11px; border: 1px solid black;" width="20">{{ date('d-M-y',strtotime($bookingMaster[0]->delivery_date??'')) }}</td>
            </tr>
            <tr>
                <td><b>From:</b></td>
                <td>{{ ucfirst($userName) }}</td>
                <td><b>Ref No:</b></td>
                <td>{{ $bookingMaster[0]->mr_booking_id??'' }}</td>
            </tr>
            <tr>
                <td><b>Subject:</b></td>
                <td>{{ $item_name.' booking information'}}</td>
                <td><b>Buyer:</b></td>
                <td>{{ $bookingMaster[0]->b_name??'' }}</td>
            </tr>
            @if ($buyer_id == 47)
            <tr>
                <td><b>Order No:</b></td>
                <td>{{ $poNo }}</td>
                <td><b>Product No:</b></td>
                <td>{{ $product_no }}</td>
            </tr>
            @endif
            <tr>
                <td><b>Wash:</b></td>
                <td><b>{{ $styleWash }}</b></td>
                <td><b>Order Ref No:</b></td>
                <td>{{ $order_ref_no }}</td>
            </tr>
        </table>

        @php $i =1; $totalBooking = 0; @endphp @if ($buyer_id == 68) @foreach ($bookingDetails as $booking ) @if(count($getDetails) > 0) @foreach ($getDetails as $colorWise) @foreach($colorWise->colors as $colors) @foreach ($colors->shades
        as $details) @php $totalBooking += $details->qty @endphp @endforeach @endforeach @endforeach @endif @endforeach @endif

        <table class="table table-bordered" style="width: 100%;">
            @foreach ($bookingDetails as $key => $booking ) @if($key == 0)
            <tr class="text-left">
                <td style="font-size: 11px; border: 1px solid black;" width="20"><b>Order Ref No:</b></td>
                <td style="font-size: 11px; border: 1px solid black;" width="20">{{ $booking->order_code??'' }}</td>
                <td style="font-size: 11px; border: 1px solid black;" width="20"><b>Style:</b></td>
                <td style="font-size: 11px; border: 1px solid black;" width="20">{{ $booking->stl_no??'' }}</td>
                <td style="font-size: 11px; border: 1px solid black;" width="20"><b>Season:</b></td>
                <td style="font-size: 11px; border: 1px solid black;" width="20">{{ isset($booking->mr_season_se_id) ? $getSeason[$booking->mr_season_se_id]->se_name : '' }}{{ '-'.$booking->stl_year??''}}</td>
                @if ($buyer_id == 68)
                <td style="font-size: 11px; border: 1px solid black;" width="20"><b>Total Garment Qty:</b></td>
                <td style="font-size: 11px; border: 1px solid black;" width="20">{{ $greige_order_qty }}</td>
                @endif
            </tr>

            @endif @endforeach
        </table>
        <table class="table table-bordered" style="width: 100% !important;">
            <tr class="text-center">
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black; height: 50px !important;" width="5">SL</th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Item</th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Article</th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="20">Description</th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Construction</th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">UOM</th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="20">Color</th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Shade</th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Remarks</th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Thread Brand</th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Tex</th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Consumption</th>
                {{--
                <th width="10">Price</th>
                --}}
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">
                    Booking qty<br />
                    (in Cone)
                </th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Garment qty</th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Trade Term</th>
            </tr>

            @foreach ($bookingDetails as $booking ) @if(count($getDetails) > 0) @foreach ($getDetails as $colorWise) @foreach($colorWise->colors as $colors) @foreach ($colors->shades as $details)
            <tr class="text-center">
                <td style="font-size: 11px; border: 1px solid black;">{{ $i++ }}</td>
                <td style="font-size: 11px; border: 1px solid black;">{{ $booking->item_name??''}}</td>
                <td style="font-size: 11px; border: 1px solid black;">{{ isset($booking->art_id)? $article[$booking->art_id]->art_name: ''}}</td>
                <td style="font-size: 11px; border: 1px solid black;">{{ $details->description??'' }}</td>
                <td style="font-size: 11px; border: 1px solid black;">{{ $booking->construction??'' }}</td>
                <td style="font-size: 11px; border: 1px solid black;">{{ $booking->uom??'' }}</td>
                @if ($loop->parent->index == 0 && $loop->index == 0)
                <td style="font-size: 11px; border: 1px solid black;" rowspan="{{$colorWise->colorRowSpan}}">
                    @if ($buyer_id == 68) {{$details->pc_nine}} <br />
                    @endif @if (isset($details->crl_id)) @if ($color[$details->crl_id]->clr_addt_name != '') {{$color[$details->crl_id]->clr_addt_name??''}} @else {{ $color[$details->crl_id]->clr_name??'' }} @endif @endif
                </td>
                @endif @if ($loop->index == 0)
                <td rowspan="{{$colors->shadeRowSpan}}">{{ $getShade[$details->shade_id]->shade_name??'' }}</td>
                @endif
                <td style="font-size: 11px; border: 1px solid black;">{{ $details->remarks??'' }}</td>
                <td style="font-size: 11px; border: 1px solid black;">{{ $details->brand??'' }}</td>
                <td style="font-size: 11px; border: 1px solid black;">{{ isset($details->tex_id) ? $getTex[$details->tex_id]->tex_name : '' }}</td>
                <td style="font-size: 11px; border: 1px solid black;">{{ $details->unit_consumption??0 }}</td>
                {{--
                <td>{{ $details->price??0 }}</td>
                --}}
                <td style="font-size: 11px; border: 1px solid black;">{{ $details->qty??0 }}</td>
                <td style="font-size: 11px; border: 1px solid black;">{{ $details->garment_qty??0 }}</td>
                <td style="font-size: 11px; border: 1px solid black;">{{ $booking->bom_term??'' }}</td>
            </tr>
            @php $totalBooking += $details->qty @endphp @endforeach @endforeach @endforeach @endif @endforeach
        </table>
    </body>
</html>