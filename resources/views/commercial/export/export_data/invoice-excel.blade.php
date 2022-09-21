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
                <tr>
                    <td style="text-transform:uppercase;text-align:center;padding-top:0;margin-top:0;border:1px solid white;" colspan="9">
                        <h1 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:18px;"><b>{{strtoupper($export->hr_unit_name)}}</b></h1><br>
                        <small class="address" style="text-transform:uppercase;margin:0;color:black;font-size:10px;font-weight:normal;">{{ strtoupper($export->hr_unit_address) }}</small><br>
                        <small class="address" style="text-transform:uppercase;margin:0;color:black;font-size:10px;font-weight:normal;">{{ strtoupper($export->hr_unit_telephone) }}</small><br>
                        <span style="text-transform:uppercase;font-weight:bold;margin:0;color:black;"><b>COMMERCIAL INVOICE</b></span>
                    </td>
                </tr>
                <tr><td colspan="9" style="border:1px solid white;"></td></tr>
                <tr>
                    <td colspan="3" rowspan="3" style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;border:1px solid black;">
                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;text-transform:uppercase;">SHIPPER/EXPORTER:</b></p>
                        <p style="margin:0;">
                            {{ strtoupper($export->hr_unit_name) }}<br>
                            {{ strtoupper($export->hr_unit_address) }}<br>
                            {{ strtoupper($export->hr_unit_telephone) }}
                        </p>
                    </td>
                    <td style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-right:1px solid white;"><b>INVOICE NO.</b></td>
                    <td colspan="2" style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>: </b> {{ $export->invoice_no }}</td>
                    <td style="text-align:right;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>DATE</b></td>
                    <td  colspan="2" style="text-align:right;border-top:0px;border-right:0px;border-left:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;"><b>: </b>{{ $export->invoice_date }}</td>
                </tr>

                <tr>
                    <td style="text-align:left;border-left:0px;border-left:0px;border-right:0px;padding: 5px;text-transform:uppercase;border:1px solid black;border-right:1px solid white;"><b>EXP NO.</b></td>
                    <td colspan="2" style="text-align:left;border-left:0px;border-right:0px;padding: 5px;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>: </b>{{ $export->exp_no }}</td>
                    <td style="text-align:right;border-left:0px;border-right:0px;padding: 5px;text-transform:uppercase;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>DATE</b></td>
                    <td colspan="2" style="text-align:right;border-right:0px;border-right:0px;border-left:0px;padding: 5px;border:1px solid black;border-left:1px solid white;"><b>: </b>{{ $export->exp_date }}</td>
                </tr>
                <tr>
                    <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-right:1px solid white;"><b>{{ $export->lc_contract_type === 'Contract' ? 'CONTRACT' : 'L/C' }} NO.</b></td>
                    <td colspan="2" style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>: </b>{{ $export->lc_contract_no }}</td>
                    <td style="text-align:right;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>DATE</b></td>
                    <td colspan="2" style="text-align:right;border-bottom:0px;border-right:0px;border-left:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;"><b>: </b>{{ $export->contract_issue_date }}</td>
                </tr>
                <tr>
                    <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;border:1px solid black;">
                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform:uppercase;">NEGOTIATING BANK:</b></p>
                        <p style="margin:0;"> {{  strtoupper($export->negotiating_bank) }}</p>
                        <p style="margin:0;"> {{ strtoupper($export->lc_bank_branch_name) }}</p>
                        <p style="margin:0;">{{ strtoupper($export->lc_bank_branch_address) }}</p>
                    </td>
                    <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;border:1px solid black;">
                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform:uppercase;">{{ $export->lc_contract_type === 'Contract' ? 'CONTRACT' : 'L/C' }} ISSUING BANK:</b></p>
                        <p style="margin:0;"> {{ strtoupper($export->lc_issue_bank) }}</p>
                        <p style="margin:0;"> {{ strtoupper($export->buyer_bank_branch_name) }}</p>
                        <p style="margin:0;">{{ strtoupper($export->buyer_bank_branch_address) }}</p>
                    </td>
                </tr>


                @if ($export->mr_buyer_b_id == 47)
                    
                <tr>
                    <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;border:1px solid black;">
                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">APPLICANT:</b></p>
                        <p style="margin:0;">{{ strtoupper($export->b_name) }} {{ 'HENNES & MAURITZ GBC AB' }}</p>
                        <p style="margin:0;"> {{ strtoupper($export->address) }} {{ strtoupper($export->city) }}, {{ strtoupper($export->cnt_name) }}</p>
                    </td>
                    <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;border:1px solid black;">
                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">CONSIGNEE:</b></p>
                        <p style="margin:0;">
                            {{ strtoupper($export->np_address) }}
                        </p>
                    </td>
                </tr>

                @else
                    @if(!$export->delivery_address && count($export->notify_party_contacts) == 0)
                        <tr>
                            <td colspan="4" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;border:1px solid black;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ strtoupper('For Account And Risk Of') }}:</b></p>
                                <p style="margin:0;">
                                    {{ strtoupper($export->address) }}
                                </p>
                            </td>
                            <td colspan="5" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;border:1px solid black;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ strtoupper('Notify Party') }}:</b></p>
                                <p style="margin:0;">
                                    {{ strtoupper($export->np_address) }}
                                </p>
                            </td>
                        </tr>
                    @endif

                    @if($export->delivery_address && count($export->notify_party_contacts) > 0)
                        <tr>
                            <td colspan="4" style="border:1px solid black;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ strtoupper('For Account And Risk Of') }}:</b></p>
                                <p style="margin:0;">
                                    {{ $export->address }}
                                </p>
                            </td>
                            <td  colspan="5" style="border:1px solid black;">
                                @foreach ($export->notify_party_contacts as $key => $party)
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ strtoupper('Also Notify Party') }} {{ $key+1 }}:</b></p>
                                <p style="margin:0;margin-bottom:5px;">
                                    {{ $party->address }}
                                </p>
                                @endforeach
                            </td>
                        </tr>

                        <tr>
                            <td colspan="4" style="border:1px solid black;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ strtoupper('Notify Party') }}:</b></p>
                                <p style="margin:0;">
                                    {{ strtoupper($export->np_address) }}
                                </p>
                            </td>
                            <td  colspan="5" style="border:1px solid black;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ strtoupper('Delivery Address') }}:</b></p>
                                <p style="margin:0;">
                                    {{ strtoupper($export->delivery_address) }}
                                </p>
                            </td>
                        </tr>
                    @endif

                    @if($export->delivery_address && count($export->notify_party_contacts) === 0)
                        <tr>
                            <td colspan="3" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">For Account And Risk Of:</b></p>
                                <p style="margin:0;margin-bottom:10px;">
                                    {{ $export->address }}
                                </p>
                            </td>
                            <td colspan="3" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                                <p style="margin:0;">
                                    {{ $export->np_address }}
                                </p>

                            </td>
                            <td colspan="3" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Delivery Address:</b></p>
                                <p style="margin:0;">
                                    {{ $export->delivery_address }}<br>
                                </p>
                            </td>
                        </tr>
                    @endif

                    @if(!$export->delivery_address && count($export->notify_party_contacts) > 0)
                        <tr>
                            <td colspan="3" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">For Account And Risk Of:</b></p>
                                <p style="margin:0;margin-bottom:10px;">
                                    {{ $export->address }}
                                </p>
                            </td>
                            <td colspan="3" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                                <p style="margin:0;"> {{ $export->np_address }}</p>
                            </td>
                            <td colspan="3" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                @if(!$export->notify_party_contacts->isEmpty())
                                    @foreach ($export->notify_party_contacts as $key => $party)
                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ $key+1 }}:</b></p>
                                    <p style="margin:0;margin-bottom:5px;">
                                        {{ $party->address }}
                                    </p>
                                    @endforeach
                                @endif
                            </td>
                        </tr>
                    @endif
                @endif

                <tr>
                    <td colspan="3" style="text-align:left;border:1px solid black;"><b>Country of Origin : Bangladesh</b></td>
                    <td colspan="2" style="text-align:left;border:1px solid black;"><b>Port of Loading : {{ $export->port_of_loading }}</b></td>
                    <td colspan="2" style="text-align:left;border:1px solid black;"><b>Shipment Mode : {{ $export->shipping_mode_name ?? '' }}</b></td>
                    <td colspan="2" style="text-align:left;border:1px solid black;"><b>Inco Term : {{ $export->incoterm }}</b></td>
                </tr>
                <tr>
                    <td colspan="3" style="text-align:left;border:1px solid black;"><b>Final Destination : {{ $export->destination }}</b></td>
                    <td colspan="2" style="text-align:left;border:1px solid black;"><b>Shipment To : {{ $export->port_name }}</b></td>
                    <td colspan="2" style="text-align:left;border:1px solid black;"><b>Feeder VSL : {{ $export->feeder_vessel }}</b></td>
                    <td colspan="2" style="text-align:left;border:1px solid black;"><b>Sailing On/Or About : {{ $export->vessel_sail }}</b></td>
                </tr>

                <tr>
                    <td style="text-align:center;border:1px solid black;"><b>PO NO.</b></td>
                    @if($export->mr_buyer_b_id != 47)<td style="text-align:center;border:1px solid black;"><b>{{ $export->mr_buyer_b_id == 68 ? 'MATERIAL' : 'STYLE NO' }}</b></td>@endif
                    <!-- <td style="text-align:center;border-top:0px;"><b>Order No.</b></td> -->
                    
                    <td style="text-align:center;border:1px solid black;"><b>DESCRIPTION OF GOODS</b></td>
                    <td style="text-align:center;border:1px solid black;"><b>{{ $export->mr_buyer_b_id == 47 ? 'FABRICATION' : 'FABRIC COMPOSITION'}}</b></td>
                    <!-- <td style="text-align:center;"><b>Ctn Measurement</b></td> -->
                    <td style="text-align:center;border:1px solid black;"><b>HS CODE</b></td>
                    <td style="text-align:center;border:1px solid black;"><b>QUNATITY <br>(PCS)</b></td>
                    <td style="text-align:center;border:1px solid black;"><b>CARTON QTY</b></td>
                    <td style="text-align:center;border:1px solid black;"><b>UNIT PRICE <br> FOB/PC </b></td>
                    <td style="text-align:center;border:1px solid black;" colspan="{{ $export->mr_buyer_b_id == 47 ? 2 : 1}}"><b>AMOUNT <br> FOB {{ $export->currency_name }} </b></td>
                </tr>
                @if(!$export->po_info->isEmpty())
                    @foreach ($export->po_info as $po)
                    <tr>
                        <td style="text-align:center;border:1px solid black;" class="pt-6">{{ $po->po_no }}</td>
                        @if($export->mr_buyer_b_id != 47)<td style="text-align:center;border:1px solid black;" class="pt-6">{{ $export->mr_buyer_b_id == 68 ? $po->pc9 : $po->stl_no }}</td>@endif
                        <!-- <td style="text-align:center;">{{ $po->order_code }}</td> -->
                        
                        <td style="text-align:left;border:1px solid black;" class="pt-6">{{ $po->garment_description }}</td>
                        <td style="text-align:left;border:1px solid black;" class="pt-6">{{ $po->fabric_description }}</td>
                        <td style="text-align:center;border:1px solid black;" class="pt-6">{{ $po->hs_code }}</td>
                        <!-- <td style="text-align:center;">889797</td> -->
                        <td style="text-align:center;border:1px solid black;" class="pt-6">{{ (int) $po->inv_qty }}</td>
                        <td style="text-align:center;border:1px solid black;" class="pt-6">{{ (int) $po->carton_qty }}</td>
                        <td style="text-align:right;border:1px solid black;" class="pt-6">{{ $export->currency_symbol }} {{ number_format($po->unit_price,2,'.',',') }}</td>
                        <td style="text-align:right;border:1px solid black;" class="pt-6" colspan="{{ $export->mr_buyer_b_id == 47 ? 2 : 1}}">{{ $export->currency_symbol }} {{ number_format($po->value,2,'.',',') }}</td>
                    </tr>
                    @endforeach
                @endif
                <tr>
                    <td style="text-align:right;border:1px solid black;"  colspan="{{ $export->mr_buyer_b_id == 47 ? '4' : '5' }}"><b>TOTAL</b></td>
                    <td style="text-align:center;border:1px solid black;"><b>{{ (int) $export->total_invoice_qty }}</b></td>
                    <td style="text-align:center;border:1px solid black;"><b>{{ (int) $export->total_ctn_qty }}</b></td>
                    <td style="border:1px solid black;"></td>
                    <td style="text-align:right;border:1px solid black;" colspan="{{ $export->mr_buyer_b_id == 47 ? 2 : 1}}"><b>{{ $export->currency_symbol }} {{ number_format($export->total_invoice_value,2,'.',',') }}</b></td>
                </tr>
                <tr>
                    <td colspan="9" style="text-transform:uppercase;text-align:center;border:1px solid black;">
                        <b>INVOICE VALUE IN WORDS: {{ strtoupper($export->total_invoice_value_in_words) }}</b>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="border:1px solid black;border-bottom:1px solid white;border-right:1px solid white;"><b>TOTAL GROSS WEIGHT</b></td>
                    <td colspan="7" style="border:1px solid black;border-bottom:1px solid white;border-left:1px solid white;"><b>: </b>{{ number_format($export->total_gross_weight,2,'.',',') }} KGS</td>
                </tr>
                <tr>
                    <td colspan="2" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;border-right:1px solid white;"><b>TOTAL NET WEIGHT</b></td>
                    <td colspan="7" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;border-left:1px solid white;"><b>: </b>{{ number_format($export->total_net_weight,2,'.',',') }} KGS</td>
                </tr>
                <tr>
                    <td colspan="2" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;border-right:1px solid white;"><b>TOTAL CBM</b></td>
                    <td colspan="7" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;border-left:1px solid white;"><b>: </b>{{ number_format($export->total_cbm,2,'.',',') }}</td>
                </tr>
                <tr>
                    <td colspan="2" style="border:1px solid black;border-top:1px solid white;border-right:1px solid white;padding-bottom:5px;"><b>CARTON MEASUREMENT</b></td>
                    <td colspan="7" style="border:1px solid black;border-top:1px solid white;border-left:1px solid white;padding-bottom:5px;"><b>: </b>{{ $export->carton_measurement }}</td>
                </tr>
                @if($export->mr_buyer_b_id == 68)
                <tr>
                    <td colspan="9" style="border:1px solid black;border-bottom:1px solid white;">
                        <p style="text-decoration:underline;text-decoration-thickness: 1.2px;"><b>SHIPPING MARKS</b></p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                        <p><b>{{ $export->warehouse_address_id ? $export->warehouse_address : $export->destination }}</b></p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;"></td>
                </tr>
                <tr>
                    <td colspan="9" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                        <p style="margin-top:5px;margin-bottom:10px;"><b>C/NO:</b></p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9" style="border:1px solid black;border-top:1px solid white;">
                        <p style="margin-top:5px;margin-bottom:10px;"><b>MADE IN BANGLADESH</b></p>
                    </td>
                </tr>
                @endif
                @if($export->mr_buyer_b_id == 47)
                <tr>
                    <td colspan="9" style="border:1px solid black;border-bottom:1px solid white;">
                        <p style="text-decoration:underline;text-decoration-thickness: 1.2px;"><b>SHIPPING MARKS</b></p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                        <p>VIA HAMBURG IN TRANSIT</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                        <p><b>To :</b> {{ $export->dc_code }}</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;"></td>
                </tr>
                <tr>
                    <td colspan="9" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                        <p style="margin-top:5px;margin-bottom:10px;"><b>ORDER NO.</b> {{ $export->order_code }}</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;"></td>
                </tr>
                <tr>
                    <td colspan="9" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                        <p><b>COLOR:</b> </p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                        <p><b>SIZE:</b> </p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                        <p><b>TOTAL PCS IN CTN:</b> </p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                        <p><b>TOTAL NO OF CTNS:</b> </p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                        <p><b>CTN NO.:</b> </p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;"></td>
                </tr>
                <tr>
                    <td colspan="9" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                        <p style="margin-top:10px;"><b>COUNTRY OF MANUFACTURER:</b> </p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                        <p><b>COUNTRY OF ORIGIN:</b> </p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9" style="border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                        <p><b>TOTAL NET WEIGHT:</b> </p>
                    </td>
                </tr>
                <tr>
                    <td colspan="9" style="border:1px solid black;border-top:1px solid white;">
                        <p><b>TOTAL GROSS WEIGHT:</b> </p>
                    </td>
                </tr>
                
                @endif
               
            </tbody>
        </table>

    </div>
</body>
</html>