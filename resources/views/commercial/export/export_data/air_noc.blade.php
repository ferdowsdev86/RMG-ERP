php
<html>

<head>

    <style>
        @page {
            margin: 60px 50px;
        }

        #header {
            position: fixed;
            left: 0px;
            top: -60px;
            right: 0px;
            height: 100px;
            text-align: left;
        }

        #footer {
            position: fixed;
            left: 0px;
            bottom: -60px;
            right: 0px;
            height: 60px;
        }

        #footer .page:after {
            content: counter(page, upper-roman);
        }

        body {
            font-family: Poppins, sans-serif;
        }

        td,
        tr {
            height: 20px !important;
            font-size: 11px;
        }

        .table-heading th,
        .table-heading td {
            font-size: 11px;
            padding: 0 !important;
        }

        .table-heading p {
            font-size: 11px;
            padding: 0 !important;
            margin: 0 !important;
        }

        .table-authorize {
            font-size: 11px;
            padding: 0 !important;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .text-justify {
            text-align: justify;
        }

        .terms_conditions {
            font-size: 11px;
        }

        .terms_conditions table {
            font-size: 11px;
        }

        .finish-goods th,
        .finish-goods td {
            font-size: 11px;
            vertical-align: middle;
        }

        .table-bordered {
            border: 1px solid #dee2e6;
        }

        table {
            height: auto !important;
            border-collapse: collapse;
        }

        .table-bordered thead th,
        .table-bordered thead td {
            border-bottom-width: 2px;
        }

        .table-bordered thead th {
            border-bottom: 2px solid #dee2e6;
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #dee2e6;
        }

        .fa {
            display: inline;
            font-style: normal;
            font-variant: normal;
            font-weight: normal;
            font-size: 14px;
            line-height: 1;
            font-family: FontAwesome;
            font-size: inherit;
            text-rendering: auto;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        p, div p{
            font-size: 15px;
        }
    </style>

<body>
    <table class="table finish-goods" style="width:100%;">
        <tbody>
            <tr>
                <td style="text-align: right;">
                    <img src="{{public_path($export_data->hr_unit_logo)}}" width="170" alt="No Image">
                </td>
            </tr>
            <tr><td style="padding-bottom: 20px;"><p>Date: {{date('d-M-y')}}</p></td></tr>
            <tr>
                <td style="padding-bottom: 10px;">
                   <p>
                    Geodic Bangladesh Ltd.<br>
                    9th floor, Alauddin Tower, House: 17, Road: 113/A Gulshan-2, Dhaka,<br>
                    Bangladesh
                   </p>
                </td>
            </tr>
            <tr>
                <td style="padding-bottom: 20px;">
                    <p style="text-align: justify;">
                    Sub: Letter of authority to deliver cargo {{$export_data->lc_type == 2 ? 'ELC' : 'S/C'}} #
                    {{ $export_data->elc_no.' & Date:'.$export_data->elc_date}},
                    Exp # {{ $export_data->exp_no.' & Date:'.$export_data->exp_date}}, Invoice #
                    {{ $export_data->invoice_no.' & Date:'.$export_data->invoice_date}},
                    HAWB # {{ $export_data->bl_no.' & Date:'.$export_data->bl_date}} directly to consignee<br>
                    </p>
                   <p>{!!$export_data->address!!}</p>
                </td>
            </tr>
            <tr>
                <td style="padding-bottom: 20px;">
                    <p style="text-align: justify;">
                    Reference to the above subject you are requested to instruct your agent
                    to deliver above said cargo under HAWB # {{$export_data->bl_no}}, directly to Consignee<br>
                    </p>
                   <p> {!!$export_data->address!!}</p>
                </td>
            </tr>

            <tr>
                <td style="padding-bottom: 10px;">
                   <p style="text-align: justify;">
                    “We also declare that, if any problem arises for above “GEODIC BANGLADESH
                    LTD" & GEODIC DENMARK A/S" will not be liable and all responsibilities will
                    be on our shoulder.
                   </p>
                </td>
            </tr>
            <tr>
                <td style="padding-bottom: 20px;">
                    <p>
                        <br>
                    Thanks for your co-operations.<br><br><br>
                    Thanking you
                    </p>
                    <br>
                    <br>
                    <img src="{{ public_path($signatureImage)}}" style="vertical-align: text-top; margin:0px; padding:0px;"
                        width="170" height="70" alt="No Image">

                    <p>
                    <br>
                    Abu Zahead<br>
                    Sr. Manager (Commercial)
                    </p>
                </td>
            </tr>

            <tr>
                <td>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <h3 style="font-weight:bold;color:orange;font-size:18px;margin-bottom:10px;">{{$export_data->hr_unit_name}}</h3>
                    <br>
                    <p>

                        <i>
                            National Export Trophy winner, Gold - 2007 - 2008<br><br>
                            {{$export_data->hr_unit_address}}<br>
                            Phone: {{$export_data->hr_unit_telephone}} E-mail: mbmcomm@mbmdhaka.com
                        </i>
                    </p>
                </td>
            </tr>
        </tbody>
    </table>
</body>
</html>
