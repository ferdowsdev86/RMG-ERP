<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Order Booking</title>
    <style type="text/css">
        .w100{width: 100%;}
        body{
            font-family: Poppins,sans-serif;
        }
        .table-heading th,.table-heading td{
            font-size: 12px;
            padding: 5px !important;
        }
        .table-heading p{
            font-size: 12px;
            padding: 0 !important;
            margin: 0 !important;
        }
        .table-authorize{
            font-size: 12px;
            padding: 0 !important;
        }
        .text-center{text-align: center;}
        .text-left{text-align: left;}
        .text-right{text-align: right;}
        .text-justify{text-align: justify;}
        .terms_conditions{
            font-size: 12px;
        }
        .terms_conditions h1,
        .terms_conditions h2,
        .terms_conditions h3,
        .terms_conditions h4,
        .terms_conditions h5,
        .terms_conditions h6
        {font-weight: bold !important;}

        .terms_conditions{
            font-size: 14px;
        }
        .finish-goods th,.finish-goods td{
            font-size: 10px;
            vertical-align: middle;
        }
        .table-bordered {
        border: 1px solid #dee2e6;
        }
        table {
        border-collapse: collapse;
        }
        .table-bordered thead th, .table-bordered thead td {
        border-bottom-width: 2px;
        }
        .table-bordered thead th {
        border-bottom: 2px solid #dee2e6;
        }
        .table-bordered th, .table-bordered td {
        border: 1px solid #dee2e6;
        }
        .table-bordered td {
            padding: 3px 10px;
        }
        .terms_conditions table td{
            vertical-align: top;
            padding: 3px 10px;
        }

   </style>
</head>

<body>
    @php

        $bookingDetails = $data['bookingDetails'];
        $styleWash = $data['styleWash'];
        $bookingTerms=$data['bookingTerms'];

        $userName=$data['userName'];
        $amountInWords=$data['amountInWords'];
        $totalBooking=$data['totalBooking'];
        $totalPrice=$data['totalPrice'];
        $currency=$data['currency'];
        $cuSymbol=$data['cuSymbol'];
        $uniqueBooking=$data['uniqueBooking'];
        $orderQty=$data['orderQty'];

        // dd($bookingDetails[0]->hr_unit_name);
    @endphp

    <div class="panel w100">
        <div class="col-sm-12 text-center page-header" style="margin-bottom: 15px;position: relative;">
            <div style="position: absolute;left:0;top:0;">
                <img src="{{ asset($bookingDetails[0]->hr_unit_logo) }}" alt="{{ $bookingDetails[0]->hr_unit_name }}" style="max-height:50px;" />
            </div>
            <table class="table table-borderless " style="width:100%;">
                <tbody>
                    <tr>
                        <td style="text-align:center;"><p style="margin:0;text-align:center;font-weight:600;color:black;">{{ $bookingDetails[0]->hr_unit_name }}</p></td></tr>
                    <tr><td style="text-align:center;"><p style="margin:0;text-align:center;font-size:10px;">
                        {{ $bookingDetails[0]->hr_unit_address??'' }} </p></tr>
                    <tr><td style="text-align:center;"><p style="margin:0;text-align:center;font-size:10px;"> Email:
                        support@mbmdhaka.com.com ; Tel : {{ $bookingDetails[0]->hr_unit_telephone??'' }}
                    </p></td></tr>
                </tbody>
            </table>
        </div>
        <br>
        <table class="table table-bordered table-heading" style="width:100%;">
            <tbody>
                <tr>
                    <td><b>To:</b></td>
                    <td>{{ $bookingDetails[0]->sup_name??'' }}</td>
                    <td><b>Date:</b></td>
                    <td>{{ date('d-M-y') }}</td>
                </tr>
                <tr>
                    <td><b>Attn:</b></td>
                    <td>{{ $bookingDetails[0]->scp_details??'' }}</td>
                    <td><b>Ref No:</b></td>
                    <td>{{ $bookingDetails[0]->mr_booking_id??'' }}</td>
                </tr>
                <tr>
                    <td><b>From:</b></td>
                    <td>{{ ucfirst($userName) }}</td>
                    <td><b>Buyer:</b></td>
                    <td>{{ $bookingDetails[0]->b_name??'' }}</td>
                </tr>
                <tr>
                    <td><b>Wash:</b></td>
                    <td>{{ $styleWash }}</td>
                    <td></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
        <br>
        <table class="table table-bordered finish-goods"  style="width:100%;">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Order No</th>
                    <th>Item</th>
                    <th>Style Ref</th>
                    <th>Description</th>
                    <th>Construction</th>
                    <th>Cuttable Width<br> (Inch)</th>
                    <th>GMT Color Code</th>
                    <th>Booking qty<br> (in {{ $bookingDetails[0]->uom??'' }})</th>
                    <th>Trade Term</th>
                </tr>
            </thead>
            <tbody>
            @php
            $i =1;
            @endphp
            @foreach ($bookingDetails as $booking )
            <tr>
                <td>{{ $i++ }}</td>
                <td>{{ $booking->order_code??'' }}</td>
                <td>{{ $booking->item_name??'' }}</td>
                <td>{{ $booking->stl_no??'' }}</td>
                <td>{{ $booking->stl_description??'' }}</td>
                <td>{{ $booking->construction??'' }}</td>
                <td>{{ $booking->size??'' }}</td>
                <td>{{ $booking->clr_name??'' }}</td>
                <td>{{ $booking->booking_qty??'' }}</td>
                <td>{{ $booking->bom_term??'' }}</td>
            </tr>
            @endforeach

            <tr class="font-bold text-center">
                <td colspan="8" style="text-align:right;font-weight:bold;">Total</td>
                <td style="font-weight:bold;">{{ $totalBooking }}</td>
                <td></td>
            </tr>
            </tbody>

        </table>
        <br>
        @if (!empty($bookingTerms))
            <div class="col-sm-12 pl-custom px-3 terms_conditions" style="width: 100%;">
                {!! $bookingTerms !!}
            </div>
        @else
            <div class="col-sm-12" style="width: 100%;">
                <table>
                    <tr>
                        <td class="font-style-red" style="font-size: 14px !important;">
                            No boking terms added for supplier
                            {{ strtoupper($bookingDetails[0]->sup_name)??'' }}. To add booking terms; browse
                            setup->Booking Terms.
                        </td>
                    </tr>
                </table>
            </div>
        @endif

        <br>
        <table class="table table-borderless table-heading" style="margin-top:50px;">
            <tbody>
                <tr>
                    <td>
                        <div style="width: 200px;text-align: center;">
                            <p style="border-bottom: 1px solid black; margin-top: 70px;width: 200px;margin:0;">
                                <b>{{ ucfirst($userName) }}</b>
                            </p>
                            <p style="width: 200px;margin:0;">Authorized Signature</p>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
