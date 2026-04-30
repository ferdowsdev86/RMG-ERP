<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        <title>Other Excel Report</title>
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
            @if ($buyer_id != 47)
                <tr>
                    <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>To:</b></td>
                    <td colspan="3" style="font-size: 11px; border: 1px solid black;">{{ $bookingMaster[0]->sup_name??'' }}</td>
                    <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Booking Date:</b></td>
                    <td colspan="3" style="font-size: 11px; border: 1px solid black;">{{ date('d-M-y') }}</td>
                </tr>
                <tr>
                    <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Attn:</b></td>
                    <td colspan="3"
                        style="font-size: 11px; border: 1px solid black;">{{ $bookingMaster[0]->scp_details??'' }}</td>
                    <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Ex-Mil Date:</b></td>
                    <td colspan="3"
                        style="font-size: 11px; border: 1px solid black;">{{ date('d-M-y',strtotime($bookingMaster[0]->delivery_date??'')) }}</td>
                </tr>
                <tr>
                    <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>From:</b></td>
                    <td colspan="3" style="font-size: 11px; border: 1px solid black;">{{ ucfirst($userName) }}</td>
                    <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Ref No:</b></td>
                    <td colspan="3" style="font-size: 11px; border: 1px solid black;">' {{ $bookingMaster[0]->mr_booking_id??'' }}</td>
                </tr>
                <tr>
                    <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Subject:</b></td>
                    <td colspan="3"
                        style="font-size: 11px; border: 1px solid black;">{{ $item_name.' booking information'}}</td>
                    <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Buyer:</b></td>
                    <td colspan="3"
                        style="font-size: 11px; border: 1px solid black;">{{ $bookingMaster[0]->b_name??'' }}</td>
                </tr>
                <tr>
                    <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Order Ref No:</b></td>
                    <td colspan="3" style="font-size: 11px; border: 1px solid black;">{{ $order_ref_no }}</td>
                    <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Garment Exfactory:</b></td>
                    <td colspan="3"
                        style="font-size: 11px; border: 1px solid black;">{{ date('d-M-y',strtotime($garment_exfactory_date??'')) }}</td>
                </tr>

                <tr>
                    <td colspan="4" style="font-size: 11px; border: 1px solid black;"><b>Wash:</b></td>
                    <td colspan="6" style="font-size: 11px; border: 1px solid black;"><b>{{ $styleWash }}</b></td>
                </tr>

            @else
                <tr>
                    <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>To:</b></td>
                    <td colspan="3"
                        style="font-size: 11px; border: 1px solid black;">{{ $bookingMaster[0]->sup_name??'' }}</td>
                    <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Booking Date:</b></td>
                    <td colspan="3" style="font-size: 11px; border: 1px solid black;">{{ date('d-M-y') }}</td>
                </tr>
                <tr>
                    <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Attn:</b></td>
                    <td colspan="3"
                        style="font-size: 11px; border: 1px solid black;">{{ $bookingMaster[0]->scp_details??'' }}</td>
                    <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Season:</b></td>
                    <td colspan="3" style="font-size: 11px; border: 1px solid black;">{{ $season??'' }}</td>
                </tr>
                <tr>
                    <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Buyer:</b></td>
                    <td colspan="3"
                        style="font-size: 11px; border: 1px solid black;">{{ $bookingMaster[0]->mr_booking_id??'' }}</td>
                    <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Order Ref No:</b></td>
                    <td colspan="3" style="font-size: 11px; border: 1px solid black;">{{ $order_ref_no }}</td>
                </tr>
                <tr>
                    <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Product No:</b></td>
                    <td colspan="3" style="font-size: 11px; border: 1px solid black;">{{ $product_no }}</td>
                    <td colspan="2" style="font-size: 11px; border: 1px solid black;"><b>Ex-Mill Date:</b></td>
                    <td colspan="3"
                        style="font-size: 11px; border: 1px solid black;">{{ date('d-M-y',strtotime($bookingMaster[0]->delivery_date??'')) }}</td>
                </tr>

                <tr>
                    <td colspan="4" style="font-size: 11px; border: 1px solid black;"><b>Wash:</b></td>
                    <td colspan="6" style="font-size: 11px; border: 1px solid black;"><b>{{ $styleWash }}</b></td>
                </tr>
            @endif
        </table>

        @php $i =1; $totalBookingDetails = 0; $totalBooking = 0; @endphp @foreach ($bookingDetails as $booking )
            @php if($booking->qty != ''){ $totalBookingDetails += $booking->qty; }else{ $totalBookingDetails += $booking->booking_qty; }
            @endphp
        @endforeach @if ($buyer_id == 68)
            <table class="table table-bordered" style="width: 100%;">
                <tr class="text-left">
                    <td style="font-size: 11px; border: 1px solid black; text-align: center;" colspan="4"><b>Total
                            Garment Qty:</b></td>
                    <td style="font-size: 11px; border: 1px solid black; text-align: center;"
                        colspan="6">{{ $greige_order_qty }}</td>
                </tr>
            </table>
        @endif
        <table class="table table-bordered" style="width: 100% !important;">
            <tr class="text-center">
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black; height: 60px !important;"
                    width="5">SL
                </th>
                @if ($buyer_id != 47)
                    <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Order Ref No
                    </th>
                    <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Style</th>
                    <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="20">Season</th>
                @endif

                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Item</th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Article</th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="20">Description</th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="20">PO No</th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="20">Vendor Code</th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="20">Country</th>
                @if ($buyer_id != 47)
                    <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Construction
                    </th>
                    
                    <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="20">Consumption</th>
                @endif

                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="12">Size/Width</th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Color</th>
                @if ($buyer_id == 68)
                    <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">PC Nine</th>
                @endif
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="20">
                    Adjustment Stock
                </th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="20">
                    Booking qty
                </th>
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">UOM</th>
                @if ($buyer_id != 47)
                    <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Garment qty</th>
                @endif
                <th style="font-weight: bold; font-size: 11px; border: 1px solid black;" width="10">Trade Term</th>
            </tr>
            @foreach ($bookingDetails as $booking )

                <tr class="text-center">
                    <td style="font-size: 11px; border: 1px solid black;">{{ $i++ }}</td>
                    @if ($buyer_id != 47)
                        <td style="font-size: 11px; border: 1px solid black;">{{ $booking->order_code??'' }}</td>
                        <td style="font-size: 11px; border: 1px solid black;">{{ $booking->stl_no??'' }}</td>
                        <td style="font-size: 11px; border: 1px solid black;">{{ isset($booking->mr_season_se_id) && $booking->mr_season_se_id != 0 && $getSeason[$booking->mr_season_se_id] ? $getSeason[$booking->mr_season_se_id]->se_name : '' }}{{ '-'.$booking->stl_year??''}}</td>
                    @endif
                    <td style="font-size: 11px; border: 1px solid black;">{{ $booking->item_name??''}}</td>
                    <td style="font-size: 11px; border: 1px solid black;">{{ isset($booking->art_id) ? $article[$booking->art_id]->art_name : ''}}</td>
                    <td style="font-size: 11px; border: 1px solid black;">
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
                    <td style="font-size: 11px; border: 1px solid black;">{{ $booking->po_no??'' }}</td>
                    <td style="font-size: 11px; border: 1px solid black;">{{ $booking->vendor_code??'' }}</td>
                    <td style="font-size: 11px; border: 1px solid black;">{{ $country[$booking->country_id]->cnt_name??'' }}</td>
                    @if ($buyer_id != 47)
                        <td style="font-size: 11px; border: 1px solid black;">{{ $booking->construction??'' }}</td>
                        
                        <td style="font-size: 11px; border: 1px solid black;">
                            @if ($booking->details_consumption != '')
                                {{$booking->details_consumption??0 }}
                            @else
                                {{ $booking->booking_consumption??0 }}
                            @endif
                        </td>
                    @endif

                    <td style="font-size: 11px; border: 1px solid black;">
                        @if ($booking->greige_size != '')
                            {{$booking->greige_size}}
                        @else
                            @if (isset($booking->size_id))
                                @if ($booking->size_id != null)
                                    {{$depends_on == 6 ? explode('x', $size[$booking->size_id]->mr_product_pallete_name)[0] : $size[$booking->size_id]->mr_product_pallete_name }}
                                @else
                                    {{$booking->assort_size??'' }}
                                @endif
                            @endif
                        @endif
                    </td>
                    <td>
                        @if (isset($booking->crl_id) && $booking->crl_id != '')
                            @if (!empty($color[$booking->crl_id]) && $color[$booking->crl_id]->clr_addt_name != '')
                                @if ($buyer_id == 68)
                                    {{$color[$booking->crl_id]->clr_addt_name??''}}
                                @endif
                                {{ $color[$booking->crl_id]->clr_name??'' }}
                            @else
                                {{ $color[$booking->crl_id]->clr_name??'' }}
                            @endif

                        @else
                            @if (isset($booking->mr_material_color_id) && $booking->mr_material_color_id != 0)
                                @if ($color[$booking->mr_material_color_id]->clr_addt_name != '')
                                    @if ($buyer_id == 68)
                                        {{$color[$booking->mr_material_color_id]->clr_addt_name??''}}
                                    @endif

                                    {{ $color[$booking->mr_material_color_id]->clr_name??'' }}
                                @else
                                    {{ $color[$booking->mr_material_color_id]->clr_name??'' }}
                                @endif
                            @endif
                        @endif

                    </td>
                    @if ($buyer_id == 68)
                        <td style="font-size: 11px; border: 1px solid black;">{{$booking->pc_nine}}</td>
                    @endif
                    <td style="font-size: 11px; border: 1px solid black;">{{ $booking->stock_booking_qty??0 }}</td>
                    <td style="font-size: 11px; border: 1px solid black;">
                        @if ($booking->qty != '')
                            {{ $booking->qty??0 }}
                        @else
                            {{ $booking->booking_qty??0 }}
                        @endif
                    </td>
                    <td style="font-size: 11px; border: 1px solid black;">
                        @if (isset($booking->booking_uom) && $booking->booking_uom != 0)
                            {{ $uom[$booking->booking_uom]->measurement_name??''}}
                        @else
                            {{ $booking->uom??'' }}
                        @endif
                    </td>
                    @if ($buyer_id != 47)
                        <td style="font-size: 11px; border: 1px solid black;">
                            @if ($booking->details_gmt_qty != '')
                                {{$booking->details_gmt_qty??0 }}
                            @else
                                {{ $booking->mr_booking_garment_qty??0 }}
                            @endif
                        </td>
                    @endif
                    <td style="font-size: 11px; border: 1px solid black;">{{ $booking->bom_term??'' }}</td>
                </tr>

            @endforeach

            <tr class="font-bold text-center">
                <td
                    @if ($buyer_id == 47)
                        colspan="7"
                    @elseif($buyer_id == 68)
                        colspan="14"
                    @else colspan="13"
                    @endif
                    class="text-right" style="font-size: 11px; border: 1px solid black; text-align: right;">
                    <b>Total</b></td>
                @if(count($getDetails) > 0)
                    <td style="font-size: 11px; border: 1px solid black;">{{$totalBookingDetails}}</td>
                @else
                    <td style="font-size: 11px; border: 1px solid black;">{{ $totalBooking }}</td>
                @endif
                <td style="font-size: 11px; border: 1px solid black;"></td>

                <td style="font-size: 11px; border: 1px solid black;"></td>
                <td style="font-size: 11px; border: 1px solid black;"></td>

            </tr>
            <tr></tr>

            <tr class="font-bold text-center">
                <td colspan="4" class="text-right" style="font-size: 11px; border: 1px solid black; text-align: right;">
                    <b>Remarks:</b></td>
                <td colspan="14" style="font-size: 11px; border: 1px solid black;">{{$bookingMaster[0]->remarks}}</td>
            </tr>
        </table>
    </body>
</html>