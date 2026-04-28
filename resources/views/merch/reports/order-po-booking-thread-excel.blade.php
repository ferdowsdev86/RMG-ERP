<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title>Thread Excel Report</title>
</head>
<body>
<table class="table table-bordered" style="width: 100%;">
    <tr>
        <td colspan="2">
            <img src="{{ public_path($bookingMaster[0]->hr_unit_logo) }}" alt="{{ $bookingMaster[0]->hr_unit_name }}" width="60" height="60" />
        </td>
        <td colspan="6" style="text-align: center;">
            <b style="margin:0;text-align:center; font-size: 12px;">{{ $bookingMaster[0]->hr_unit_name??'' }}</b><br />
            <span style="margin:0;text-align:center; font-size: 10px;">{{ $bookingMaster[0]->hr_unit_address??'' }} </span><br />
            <span style="margin:0;text-align:center; font-size: 8px;"> Email: support@mbmdhaka.com.com ; Tel :
                {{ $bookingMaster[0]->hr_unit_telephone??'' }}</span>
        </td>
        <td colspan="2"></td>
    </tr>
    <tr>
        <td colspan="10"></td>
    </tr>
    <tr>
        <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>To:</b></td>
        <td colspan="3" style="font-size: 11px; border: 1px solid black;">{{ $bookingMaster[0]->sup_name??'' }}</td>
        <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Booking Date:</b></td>
        <td colspan="3" style="font-size: 11px; border: 1px solid black;">{{ date('d-M-y') }}</td>
    </tr>
    <tr>
        <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Attn:</b></td>
        <td colspan="3" style="font-size: 11px; border: 1px solid black;">{{ $bookingMaster[0]->scp_details??'' }}</td>
        <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Ex-Mil Date:</b></td>
        <td colspan="3"
            style="font-size: 11px; border: 1px solid black;">{{ date('d-M-y',strtotime($bookingMaster[0]->delivery_date??'')) }}</td>
    </tr>
    <tr>
        <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>From:</b></td>
        <td colspan="3" style="font-size: 11px; border: 1px solid black;">{{ ucfirst($userName) }}</td>
        <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Ref No</b></td>
        <td colspan="3"
            style="font-size: 11px; border: 1px solid black;">:{{ $bookingMaster[0]->mr_booking_id??'' }}</td>
    </tr>
    <tr>
        <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Subject:</b></td>
        <td colspan="3" style="font-size: 11px; border: 1px solid black;">{{ $item_name.' booking information'}}</td>
        <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Buyer:</b></td>
        <td colspan="3" style="font-size: 11px; border: 1px solid black;">{{ $bookingMaster[0]->b_name??'' }}</td>
    </tr>
    @if ($buyer_id == 47)
        <tr>
            <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Order No:</b></td>
            <td colspan="3" style="font-size: 11px; border: 1px solid black;">{{ $poNo }}</td>
            <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Product No:</b></td>
            <td colspan="3" style="font-size: 11px; border: 1px solid black;">{{ $product_no }}</td>
        </tr>
    @endif
    <tr>
        <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Wash:</b></td>
        <td colspan="3" style="font-size: 11px; border: 1px solid black;"><b>{{ $styleWash }}</b></td>
        <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Order Ref No:</b></td>
        <td colspan="3" style="font-size: 11px; border: 1px solid black;">{{ $order_ref_no }}</td>
    </tr>
    <tr>
        <td colspan="2"><b>Notify Unit:</b></td>
        <td colspan="5">{{$bookingMaster[0]->notify_unit}}</td>
    </tr>
</table>

@php
    $i =1; $totalBooking = 0;
@endphp
@if ($buyer_id == 68)
    @if(count($getDetails) > 0)
        @foreach ($getDetails as $items)
            @foreach ($items as $colorWise)
                @foreach($colorWise->colors as $colors)
                    @foreach ($colors->shades as $details)
                        @php $totalBooking += $details->qty @endphp
                    @endforeach
                @endforeach
            @endforeach
        @endforeach
    @endif
@endif

<table class="table table-bordered" style="width: 100%;">
    @foreach ($bookingDetails as $key => $booking )
        @if($key == 0)
            <tr class="text-left">
                <td style="font-size: 11px; border: 1px solid black;" colspan="2"><b>Order Ref No:</b></td>
                <td style="font-size: 11px; border: 1px solid black;" colspan="2">{{ $booking->order_code??'' }}</td>
                @if($supply_send == 0)
                <td style="font-size: 11px; border: 1px solid black;"><b>ODD:</b></td>
                <td style="font-size: 11px; border: 1px solid black;">{{ $booking->order_delivery_date??'' }}</td>
                @endif
                <td style="font-size: 11px; border: 1px solid black;" colspan="2"><b>Style:</b></td>
                <td style="font-size: 11px; border: 1px solid black;" colspan="2">{{ $booking->stl_no??'' }}</td>
                <td style="font-size: 11px; border: 1px solid black;" colspan="2"><b>Season:</b></td>
                <td style="font-size: 11px; border: 1px solid black;"
                    colspan="2">{{ isset($booking->mr_season_se_id) ? $getSeason[$booking->mr_season_se_id]->se_name : '' }}{{ '-'.$booking->stl_year??''}}</td>
                @if ($buyer_id == 68)
                    <td style="font-size: 11px; border: 1px solid black;" colspan="2"><b>Total Garment Qty:</b></td>
                    <td style="font-size: 11px; border: 1px solid black;" colspan="2">{{ $greige_order_qty }}</td>
                @endif
            </tr>

        @endif
    @endforeach
</table>
<table class="table table-bordered" style="width: 100% !important;">
    <tr class="text-center">
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black; height: 60px !important;" width="5">SL
        </th>
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Item</th>
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Article</th>
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="20">Description</th>
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="12">Construction</th>
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">UOM</th>
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="20">Color</th>
        @if ($buyer_id == 68)
            <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="15">PC Nine</th>
        @endif
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Shade</th>
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Remarks</th>
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="12">Thread Brand</th>
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Tex</th>
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="12">Consumption</th>
        @if ($supply_send == 0)
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="12">Extra</th>
        @endif
        {{--
        <th width="10">Price</th>
        --}}
        @if($supply_send == 0)
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;" width="15">
            Required qty <br/>
            (in Cone)
        </th>
        @endif
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;" width="15">
            Booking qty <br/>
            (in Cone)
        </th>
        @if($supply_send == 0)
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;" width="15">
            Stock qty <br/>
            (in Cone)
        </th>
        @endif
        @if($supply_send == 0 && $buyer_id == 44)
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;" width="15">
            Percentage <br/>
            (%)
        </th>
        @endif
        @if($supply_send == 0 && $buyer_id == 44)
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;" width="15">
            Extra Qty <br/>
            (in Cone)
        </th>
        @endif
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="12">Garment qty</th>
        <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Trade Term</th>
    </tr>
    @php $totalRequired = 0;$totalStock = 0; @endphp
    @if(count($getDetails) > 0)
        @foreach ($getDetails as $items)
            @foreach ($items as $colorWise)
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
                    @foreach ($colors->shades as $details)
                        <tr class="text-center">
                            <td style="font-size: 11px; border: 1px solid black;">{{ $i++ }}</td>
                            <td style="font-size: 11px; border: 1px solid black;">{{ $booking->item_name??''}}</td>
                            <td style="font-size: 11px; border: 1px solid black;">{{ isset($booking->art_id)? $article[$booking->art_id]->art_name: ''}}</td>
                            <td style="font-size: 11px; border: 1px solid black;">{{ $details->description??'' }}</td>
                            <td style="font-size: 11px; border: 1px solid black;">{{ $booking->construction??'' }}</td>
                            <td style="font-size: 11px; border: 1px solid black;">Cone</td>
                            {{-- <td style="font-size: 11px; border: 1px solid black;">{{ $booking->uom??'' }}</td> --}}
                            @if ($loop->parent->index == 0 && $loop->index == 0)
                                <td style="font-size: 11px; border: 1px solid black;"
                                    rowspan="{{$colorWise->colorRowSpan}}">
                                    {{-- @if ($buyer_id == 68)
                                    {{$details->pc_nine}} <br />
                                    @endif --}}
                                    @if (isset($details->crl_id))
                                        @if ($color[$details->crl_id]->clr_addt_name != '')
                                            {{$color[$details->crl_id]->clr_addt_name??''}} <br/>
                                            {{ $color[$details->crl_id]->clr_name??'' }}
                                        @else
                                            {{ $color[$details->crl_id]->clr_name??'' }}
                                        @endif
                                    @endif
                                </td>
                            @endif

                            @if ($buyer_id == 68 && $loop->parent->index == 0 && $loop->index == 0)
                                <td style="font-size: 11px; border: 1px solid black;"
                                    rowspan="{{$colorWise->colorRowSpan}}">
                                    {{$details->pc_nine}} <br/>
                                </td>
                            @endif

                            @if ($loop->index == 0)
                                <td style="font-size: 11px; border: 1px solid black;" rowspan="{{$colors->shadeRowSpan}}">{{ $getShade[$details->shade_id]->shade_name??'' }}</td>
                            @endif
                            <td style="font-size: 11px; border: 1px solid black;">{{ $details->remarks??'' }}</td>
                            <td style="font-size: 11px; border: 1px solid black;">{{ isset($thread_brand[$details->brand]) ? $thread_brand[$details->brand]->name : '' }}</td>
                            <td style="font-size: 11px; border: 1px solid black;">{{ isset($details->tex_id) ? $getTex[$details->tex_id]->tex_name : '' }}</td>
                            <td style="font-size: 11px; border: 1px solid black;">{{ $details->unit_consumption??0 }}</td>
                            @if ($supply_send == 0)
                            <td style="font-size: 11px; border: 1px solid black; text-align: right;">{{ $details->percentage??0 }}%</td>
                            @endif
                            {{--
                            <td>{{ $details->price??0 }}</td>
                            --}}
                            @if($supply_send == 0)
                            <td style="font-size: 11px; border: 1px solid black;">{{ $details->req_qty??0 }}</td>
                            @endif
                            <td style="font-size: 11px; border: 1px solid black;">{{ $details->qty??0 }}</td>
                            @if($supply_send == 0)
                            <td style="font-size: 11px; border: 1px solid black;">{{ $details->stock_booking_qty??0 }}</td>
                            @endif
                            @if($supply_send == 0 && $buyer_id == 44)
                            <td style="font-size: 11px; border: 1px solid black;">{{ $details->percentage??0 }}</td>
                            @endif
                            @if($supply_send == 0 && $buyer_id == 44)
                            <td style="font-size: 11px; border: 1px solid black;">{{ $details->extra_qty??0 }}</td>
                            @endif
                            @php
                            $totalRequired += $details->req_qty??0;
                            $totalStock += $details->stock_booking_qty??0;
                            @endphp
                            <td style="font-size: 11px; border: 1px solid black;">{{ $details->garment_qty??0 }}</td>
                            <td style="font-size: 11px; border: 1px solid black;">{{ $booking->bom_term??'' }}</td>
                        </tr>
                        @php $totalBooking += $details->qty @endphp
                    @endforeach
                @endforeach
            @endforeach
        @endforeach
    @endif

    <tr class="font-bold text-center">
        @if ($buyer_id == 68)
            <td colspan="14" class="text-right" style="font-size: 11px; border: 1px solid black; text-align: right;"><b>Total</b>
            </td>
        @elseif ($buyer_id == 44)
            <td colspan="12" class="text-right" style="font-size: 11px; border: 1px solid black; text-align: right;"><b>Total</b>
            </td>
        @else
            <td colspan="12" class="text-right" style="font-size: 11px; border: 1px solid black; text-align: right;"><b>Total</b>
            </td>
        @endif
        @if($supply_send == 0)
        <td style="font-size: 11px; border: 1px solid black;">{{ $totalRequired }}</td>
        @endif
        <td style="font-size: 11px; border: 1px solid black;">{{ $total_booking_qty_master }}</td>
        @if($supply_send == 0)
        <td style="font-size: 11px; border: 1px solid black;">{{ $totalStock }}</td>
        @endif
        <td style="font-size: 11px; border: 1px solid black;"></td>
        <td style="font-size: 11px; border: 1px solid black;"></td>

    </tr>
    <tr></tr>
    <tr class="font-bold text-center">
        @if ($buyer_id == 68)
            <td colspan="2" class="text-right" style="font-size: 11px; border: 1px solid black; text-align: right;"><b>Remarks:</b>
            </td>
            <td colspan="14" style="font-size: 11px; border: 1px solid black;">{{$bookingMaster[0]->remarks}}</td>
        @elseif ($buyer_id == 44)
            <td colspan="2" class="text-right" style="font-size: 11px; border: 1px solid black; text-align: right;"><b>Remarks:</b>
            </td>
            <td colspan="17" style="font-size: 11px; border: 1px solid black;">{{$bookingMaster[0]->remarks}}</td>

        @else
            <td colspan="2" class="text-right" style="font-size: 11px; border: 1px solid black; text-align: right;"><b>Remarks:</b>
            </td>
            <td colspan="15" style="font-size: 11px; border: 1px solid black;">{{$bookingMaster[0]->remarks}}</td>

        @endif

    </tr>
</table>
</body>
</html>
