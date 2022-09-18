<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Export Invoice</title>
   
    <style>
       body{
            font-family: Poppins, sans-serif;
            color:black;
            font-size:6pt;
        }

        .text-center{text-align: center;}
        .text-left{text-align: left;}
        .text-right{text-align: right;}
        .text-justify{text-align: justify;}
        /* .table-bordered {
            border: 1px solid #000;
        }
        table {
            border-collapse: collapse;
        }
        .table-bordered thead th, .table-bordered thead td {
            border-bottom-width: 2px;
            
        }
        .table-bordered thead th {
        border-bottom: 2px solid #000;
        }
        .table-bordered th, .table-bordered td {
        border: 1px solid #000;
        } */
        /* .table-bordered td {
            padding: 3px 10px;
        } */
        .address{ font-size: 6pt !important;}
    .print-hide,.hidden-print{display: none;}
    .show-print{visibility:visible;}
    table {
        border-collapse: collapse;
    }
    table {
        margin:0 !important;
        color: black !important;
    }
    .table-bordered{
        border: 0px !important;
    }
    .table-bordered th, .table-bordered td{
        border: 1px solid black;
    }
    .custom-table td{
        font-size: 6pt !important;
    }
    .pt-6{
        font-size: 5pt !important;
    }

    </style>
</head>
<body>
    <div style="width:100%;"  id="printArea">
        <table class="table table-borderless">
            <tbody>
                <tr><td style="text-transform:uppercase;text-align:center;" colspan="{{ $export->mr_buyer_b_id == 47 ? '6' : '9' }}">
                    <h1 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:18px;"><b>{{ $export->hr_unit_name }}</b></h1></td></tr>
                <tr>
                    <td style="text-transform:uppercase;text-align:center;" colspan="{{ $export->mr_buyer_b_id == 47 ? '6' : '9' }}">
                        <span class="address" style="text-transform:uppercase;margin:0;color:black;">{{ $export->hr_unit_address }}</span>
                    </td>
                </tr>
                <tr>
                    <td style="text-transform:uppercase;text-align:center;" colspan="{{ $export->mr_buyer_b_id == 47 ? '6' : '9' }}">
                        <span style="text-transform:uppercase;font-weight:bold;margin:0;color:black;"><b>COMMERCIAL INVOICE</b></span>
                    </td>
                </tr>
                <tr>
                    <td colspan="4" rowspan="3" style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;">
                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;">Shipper/Exporter:</b></p>
                        <p style="margin:0;">
                                {{ $export->hr_unit_name }} <br>
                                {{ $export->hr_unit_address }}
                        </p>
                    </td>
                    <td style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Invoice No.</b></td>
                    <td colspan="2" style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>: </b> {{ $export->invoice_no }}</td>
                    <td style="text-align:right;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                    <td style="text-align:right;border-top:0px;border-right:0px;border-left:0px;padding: 0 5px;"><b>: </b>{{ $export->invoice_date }}</td>
                </tr>

                <tr>
                    <td style="text-align:left;border-left:0px;border-left:0px;border-right:0px;padding: 5px;"><b>Exp No.</b></td>
                    <td colspan="2" style="text-align:left;border-left:0px;border-right:0px;padding: 5px;"><b>: </b>{{ $export->exp_no }}</td>
                    <td style="text-align:right;border-left:0px;border-right:0px;padding: 5px;"><b>Date</b></td>
                    <td style="text-align:right;border-right:0px;border-right:0px;border-left:0px;padding: 5px;"><b>: </b>{{ $export->exp_date }}</td>
                </tr>
                <tr>
                    <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>{{ $export->lc_contract_type === 'Contract' ? 'Contract' : 'L/C' }} No.</b></td>
                    <td colspan="2" style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>: </b>{{ $export->lc_contract_no }}</td>
                    <td style="text-align:right;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                    <td style="text-align:right;border-bottom:0px;border-right:0px;border-left:0px;padding: 0 5px;"><b>: </b>{{ $export->contract_issue_date }}</td>
                </tr>
                <tr>
                    <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;">
                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Negotiating Bank:</b></p>
                    </td>
                    <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;">
                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ $export->lc_contract_type === 'Contract' ? 'Contract' : 'L/C' }} Issuing Bank:</b></p>
                    </td>
                </tr>
                <tr>
                    <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;">
                        <p style="margin:0;">
                            {{ $export->negotiating_bank }}
                        </p>
                    </td>
                    <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;">
                        <p style="margin:0;">
                            {{ $export->lc_issue_bank }}
                        </p>
                    </td>
                </tr>
                <tr>
                    <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;">
                        <p style="margin:0;">
                            {{ $export->lc_bank_branch_name }}<br>
                        </p>
                    </td>
                    <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;">
                        <p style="margin:0;">
                            {{ $export->buyer_bank_branch_name }}<br>
                        </p>
                    </td>
                </tr>
                <tr>
                    <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;">
                         <p style="margin:0;">
                            {{ $export->lc_bank_branch_address }}
                        </p>
                    </td>
                    <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;">
                        <p style="margin:0;">
                            {{ $export->buyer_bank_branch_address }}
                        </p>
                    </td>
                </tr>

                @if ($export->mr_buyer_b_id == 47)
                    
                <tr>
                    <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">APPLICANT:</b></p>
                    </td>
                    <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">CONSIGNEE:</b></p>
                    </td>
                </tr>
                <tr>
                    <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                    <p style="margin:0;">
                            {{ $export->b_name }}
                        </p>
                    </td>
                    <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                        <p style="margin:0;">
                            {{ $export->np_name }}
                        </p>
                    </td>
                </tr>
                <tr>
                    <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                        <p style="margin:0;">
                            @if($export->address){{ $export->address }}, {{ $export->city }} - {{ $export->zip }}<br>@endif
                        </p>
                    </td>
                    <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                        <p style="margin:0;">
                            {{ $export->np_contact_no }}
                        </p>
                    </td>
                </tr>
                <tr>
                    <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                        <p style="margin:0;">
                            {{ $export->cnt_name }}
                        </p>
                    </td>
                    <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                        <p style="margin:0;">
                            {{ $export->np_address }}
                        </p>
                    </td>
                </tr>
                <tr>
                    <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                        <p style="margin:0;"></p>
                    </td>
                    <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                        <p style="margin:0;">
                            {{ $export->cnt_name }}
                        </p>
                    </td>
                </tr>
                @else
                    @if(!$export->delivery_address && count($export->notify_party_contacts) == 0)
                        <tr>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">For Account And Risk Of:</b></p>
                            </td>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                            <p style="margin:0;">
                                    {{ $export->b_name }}
                                </p>
                            </td>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;">
                                    {{ $export->np_name }}
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;">
                                    @if($export->address){{ $export->address }}, {{ $export->city }} - {{ $export->zip }}<br>@endif
                                </p>
                            </td>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;">
                                    {{ $export->np_contact_no }}
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;">
                                    {{ $export->cnt_name }}
                                </p>
                            </td>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                                <p style="margin:0;">
                                    {{ $export->np_address }}
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;"></p>
                            </td>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;">
                                    {{ $export->cnt_name }}
                                </p>
                            </td>
                        </tr>
                    @endif

                    @if($export->delivery_address && count($export->notify_party_contacts) > 0)
                        <tr>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">For Account And Risk Of:</b></p>
                            </td>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;">
                                    {{ $export->b_name }}
                                </p>
                            </td>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;">
                                    {{ $export->np_name }}
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;">
                                    @if($export->address){{ $export->address }}, {{ $export->city }} - {{ $export->zip }}<br>@endif
                                </p>
                            </td>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;">
                                    {{ $export->np_contact_no }}
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;">
                                    {{ $export->cnt_name }}
                                </p>
                            </td>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;">
                                    {{ $export->np_address }}
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;"></p>
                            </td>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;">
                                    {{ $export->cnt_name }}
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td  colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Delivery Address:</b></p>
                            </td>
                            <td  colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                
                                @foreach ($export->notify_party_contacts as $key => $party)
                                @if ($key == 0)
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ $key+1 }}:</b></p>
                                @endif
                                @endforeach
                                
                            </td>
                        </tr>
                        @foreach ($export->notify_party_contacts as $key => $party)
                            @if ($key != 0)
                            <tr>
                                <td colspan="5"></td>
                                <td  colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ $key+1 }}:</b></p>  
                                </td>
                            </tr>
                            @endif

                            <tr>
                                @if($key != 0)
                                <td colspan="5"></td>
                                @else
                                <td  colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                    <p style="margin:0;">
                                        {{ $export->delivery_address }}
                                    </p>
                                </td>
                                @endif
                                <td  colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                    <p style="margin:0;margin-bottom:5px;">
                                        {{ $party->name }}
                                    </p>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="5"></td>
                                <td  colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                    <p style="margin:0;margin-bottom:5px;">
                                        {{ $party->contact_no }}
                                    </p>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="5"></td>
                                <td  colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                    <p style="margin:0;margin-bottom:5px;">
                                        {{ $party->address }}
                                    </p>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="5"></td>
                                <td  colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                    <p style="margin:0;margin-bottom:5px;">
                                        {{ $export->cnt_name }}
                                    </p>
                                </td>
                            </tr>
                        @endforeach
                    @endif

                    @if($export->delivery_address && count($export->notify_party_contacts) === 0)
                        <tr>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">For Account And Risk Of:</b></p>
                            </td>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Delivery Address:</b></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;margin-bottom:10px;">
                                    {{ $export->b_name }}
                                </p>
                            </td>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;">
                                    {{ $export->delivery_address }}<br>
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;margin-bottom:10px;">
                                    @if($export->address){{ $export->address }}, {{ $export->city }} - {{ $export->zip }}<br>@endif
                                </p>
                            </td>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;"> </td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;margin-bottom:10px;">
                                    {{ $export->cnt_name }}
                                </p>
                            </td>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;"></td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>

                            </td>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;"></td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;">
                                    {{ $export->np_name }}
                                </p>
                            </td>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;"></td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;">
                                    {{ $export->np_contact_no }}
                                </p>
                            </td>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;"></td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;">
                                    {{ $export->np_address }}
                                </p>
                            </td>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;"></td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;">
                                    {{ $export->cnt_name }}
                                </p>
                            </td>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;"></td>
                        </tr>
                    @endif

                    @if(!$export->delivery_address && count($export->notify_party_contacts) > 0)
                        <tr>
                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">For Account And Risk Of:</b></p>
                                <p style="margin:0;margin-bottom:10px;">
                                    {{ $export->b_name }}<br>
                                    @if($export->address){{ $export->address }}, {{ $export->city }} - {{ $export->zip }}<br>@endif
                                    {{ $export->cnt_name }}
                                </p>
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                                <p style="margin:0;">
                                    {{ $export->np_name }}<br>
                                    {{ $export->np_contact_no }}<br>
                                    {{ $export->np_address }}<br>
                                    {{ $export->cnt_name }}
                                </p>
                            </td>
                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                @if(!$export->notify_party_contacts->isEmpty())
                                    @foreach ($export->notify_party_contacts as $key => $party)
                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ $key+1 }}:</b></p>
                                    <p style="margin:0;margin-bottom:5px;">
                                        {{ $party->name }}<br>
                                        {{ $party->contact_no }}<br>
                                        {{ $party->address }}<br>
                                        {{ $export->cnt_name }}
                                    </p>
                                    @endforeach
                                @endif
                            </td>
                        </tr>
                    @endif
                @endif

                <tr>
                    <td colspan="2" style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Country of Origin</b></td>
                    <td style="text-align:left;border-top:0px;border-left:0px;text-transform:uppercase;padding:5px;"><b>: </b>Bangladesh</td>
                    <td colspan="2" style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Shipment Mode</b></td>
                    <td style="text-align:left;border-top:0px;border-left:0px;text-transform:uppercase;padding:5px;">
                        <b>: </b> {{ $export->shipping_mode_name }}
                    </td>
                    <td colspan="2" style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Port of Loading</b></td>
                    <td style="text-align:left;border-top:0px;border-left:0px;text-transform:uppercase;padding:5px;"><b>: </b>{{ $export->port_of_loading }}</td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Final Destination</b></td>
                    <td style="text-align:left;border-left:0px;text-transform:uppercase;padding:5px;"><b>: </b>{{ $export->port_name }}, {{ $export->destination }}</td>
                    <td colspan="2" style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Sailing On/Or About</b></td>
                    <td style="text-align:left;border-left:0px;text-transform:uppercase;padding:5px;"><b>: </b></td>
                    <td colspan="2" style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Inco Term</b></td>
                    <td style="text-align:left;border-left:0px;text-transform:uppercase;padding:5px;"><b>: </b>{{ $export->incoterm }}</td>
                </tr>

                <tr>
                    <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>PO No.</b></td>
                    @if($export->mr_buyer_b_id != 47)<td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Style No.</b></td>@endif
                    <!-- <td style="text-align:center;border-top:0px;"><b>Order No.</b></td> -->
                    @if($export->mr_buyer_b_id != 47)<td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Fabric Description</b></td>@endif
                    <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>{{ $export->mr_buyer_b_id == 47 ? 'Description Of Goods' : 'Fabric Composition'}}</b></td>
                    <!-- <td style="text-align:center;"><b>Ctn Measurement</b></td> -->
                    @if($export->mr_buyer_b_id != 47)<td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>HS Code</b></td>@endif
                    <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Quantity <br>(Pcs)</b></td>
                    <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Carton Qty</b></td>
                    <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Unit Price <br> Fob/Pc </b></td>
                    <td style="text-align:center;border-top:0px;text-transform:uppercase;" colspan="{{ $export->mr_buyer_b_id == 47 ? 4 : 1}}"><b>Amount <br> Fob {{ $export->currency_name }} </b></td>
                </tr>
                @if(!$export->po_info->isEmpty())
                    @foreach ($export->po_info as $po)
                    <tr>
                        <td style="text-align:center;" class="pt-6">{{ $po->po_no }}</td>
                        @if($export->mr_buyer_b_id != 47)<td style="text-align:center;" class="pt-6">{{ $po->stl_no }}</td>@endif
                        <!-- <td style="text-align:center;">{{ $po->order_code }}</td> -->
                        @if($export->mr_buyer_b_id != 47) <td style="text-align:left;" class="pt-6">{{ $po->fabric_description }}</td>@endif
                        <td style="text-align:left;" class="pt-6">{{ $po->garment_description }}</td>
                        @if($export->mr_buyer_b_id != 47)<td style="text-align:center;" class="pt-6">{{ $po->hs_code }}</td>@endif
                        <!-- <td style="text-align:center;">889797</td> -->
                        <td style="text-align:center;" class="pt-6">{{ (int) $po->inv_qty }}</td>
                        <td style="text-align:center;" class="pt-6">{{ (int) $po->carton_qty }}</td>
                        <td style="text-align:right;" class="pt-6">{{ $export->currency_symbol }} {{ number_format($po->unit_price,2,'.',',') }}</td>
                        <td style="text-align:right;" class="pt-6" colspan="{{ $export->mr_buyer_b_id == 47 ? 4 : 1}}">{{ $export->currency_symbol }} {{ number_format($po->value,2,'.',',') }}</td>
                    </tr>
                    @endforeach
                @endif
                <tr>
                    <td style="text-align:right;"  colspan="{{ $export->mr_buyer_b_id == 47 ? '2' : '5' }}"><b>TOTAL</b></td>
                    <td style="text-align:center;"><b>{{ (int) $export->total_invoice_qty }}</b></td>
                    <td style="text-align:center;"><b>{{ (int) $export->total_ctn_qty }}</b></td>
                    <td></td>
                    <td style="text-align:right;" colspan="{{ $export->mr_buyer_b_id == 47 ? 4 : 1}}"><b>{{ $export->currency_symbol }} {{ number_format($export->total_invoice_value,2,'.',',') }}</b></td>
                </tr>
                @if($export->mr_buyer_b_id == 47)
                <tr>
                    <td colspan="9" style="padding-top:10px;{{ $export->mr_buyer_b_id== 47 ? 'border-bottom:1px solid white;border-left:1px solid white;border-right:1px solid white;' : 'border:1px solid black;' }}">
                        <p><span style="text-decoration:underline;text-decoration-thickness: 1.2px;margin-bottom:10px;"><b>FABRICATION:</b> </span> {{ $export->fabric_description }}</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9">
                        <p style="text-decoration:underline;text-decoration-thickness: 1.2px;"><b>SHIPPING MARKS</b></p>
                        <p>VIA HAMBURG IN TRANSIT</p>
                        <p><b>To :</b> {{ $export->dc_code }}</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9">
                        <p style="margin-top:5px;margin-bottom:10px;"><b>ORDER NO.</b> {{ $export->order_code }}</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9">
                        <p><b>COLOR:</b> </p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9">
                        <p><b>SIZE:</b> </p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9">
                        <p><b>TOTAL PCS IN CTN:</b> {{ (int) $export->total_invoice_qty }}</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9">
                        <p><b>TOTAL NO OF CTNS:</b> {{ (int) $export->total_ctn_qty }}</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9">
                        <p><b>CTN NO.:</b> </p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9">
                        <p style="margin-top:10px;"><b>COUNTRY OF MANUFACTURER:</b> Bangladesh</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9">
                        <p><b>COUNTRY OF ORIGIN:</b> Bangladesh</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9">
                        <p><b>TOTAL NET WEIGHT:</b> {{ number_format($export->total_net_weight,2,'.','') }} KGS</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9">
                        <p><b>TOTAL GROSS WEIGHT:</b> {{number_format($export->total_gross_weight,2,'.','')}} KGS</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9">
                        <p><b>HS CODE:</b> {{ $export->hs_code }}</p>
                    </td>
                </tr>
                @endif
                <tr>
                    <td colspan="{{ $export->mr_buyer_b_id == 47 ? '9' : '9' }}" style="text-transform:uppercase;{{ $export->mr_buyer_b_id == 47 ? 'text-align:left;border:1px solid white;' : 'text-align:center;border:1px solid black;' }}">
                        @if($export->mr_buyer_b_id == 47)
                        <b>INVOICE VALUE IN WORDS:</b> {{ $export->total_invoice_value_in_words }}
                        @else
                        <b>INVOICE VALUE IN WORDS: {{ $export->total_invoice_value_in_words }}</b>
                        @endif
                    </td>
                </tr>
                @if($export->mr_buyer_b_id != 47)
                <tr>
                    <td colspan="2" style="padding-top:5px;padding-left:5px;text-align:left;text-transform:uppercase;border-bottom:0px;border-right:0px;border-top:0px;"><b>Total Gross Weight</b></td>
                    <td colspan="7" style="padding-top:5px;padding-left:5px;text-align:left;text-transform:uppercase;border-bottom:0px;border-left:0px;border-top:0px;"><b>: </b>{{ number_format($export->total_gross_weight,2,'.',',') }} KGS</td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-left:5px;text-align:left;text-transform:uppercase;border-bottom:0px;border-top:0px;border-right:0px;"><b>Total Net Weight</b></td>
                    <td colspan="7" style="padding-left:5px;text-align:left;text-transform:uppercase;border-bottom:0px;border-top:0px;border-left:0px;"><b>: </b>{{ number_format($export->total_net_weight,2,'.',',') }} KGS</td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-left:5px;text-align:left;text-transform:uppercase;border-top:0px;border-bottom:0px;border-right:0px;"><b>Total CBM</b></td>
                    <td colspan="7" style="padding-left:5px;text-align:left;text-transform:uppercase;border-left:0px;border-top:0px;border-bottom:0px;border-left:0px;"><b>: </b>{{ number_format($export->total_cbm,2,'.',',') }}</td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-bottom:5px;padding-left:5px;text-align:left;text-transform:uppercase;border-top:0px;border-right:0px;"><b>Carton Measurement</b></td>
                    <td colspan="7" style="padding-bottom:5px;padding-left:5px;text-align:left;text-transform:uppercase;border-left:0px;border-top:0px;border-left:0px;"><b>: </b>{{ $export->carton_measurement }}</td>
                </tr>
                @endif
            </tbody>
        </table>

    </div>
</body>
</html>