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
        <table class="table table-borderless" width="100%">
            <tbody>
                <tr>
                    <td style="text-transform:uppercase;text-align:center;position:relative;">
                        
                        <h2 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">{{ $export->hr_unit_name }}</h2>
                        <span class="address" style="text-transform:uppercase;margin:0;color:black;">{{ $export->hr_unit_address }}</span>
                        <h4 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">COMMERCIAL INVOICE</h4>
                    </td>
                </tr>
            </tbody>
        </table>
        <table class="table table-bordered custom-table" width="100%">
            <tbody>
                <tr>
                    <td style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;" width="50%">
                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;">Shipper/Exporter:</b></p>
                        <p style="margin:0;">
                            
                                {{ $export->hr_unit_name }} <br>
                                {{ $export->hr_unit_address }}
                            
                        </p>
                    </td>
                    <td style="text-transform:uppercase;padding: 5px 0;" width="50%">
                        <table class="table table-borderless" width="100%" style="margin:0px;">
                            <tbody>
                                <tr>
                                    <td style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Invoice No.</b></td>
                                    <td style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>: </b> {{ $export->invoice_no }}</td>
                                    <td style="text-align:right;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                                    <td style="text-align:right;border-top:0px;border-right:0px;border-left:0px;padding: 0 5px;"><b>: </b>{{ $export->invoice_date }}</td>
                                </tr>
                                <tr>
                                    <td style="text-align:left;border-left:0px;border-left:0px;border-right:0px;padding: 5px;"><b>Exp No.</b></td>
                                    <td style="text-align:left;border-left:0px;border-right:0px;padding: 5px;"><b>: </b>{{ $export->exp_no }}</td>
                                    <td style="text-align:right;border-left:0px;border-right:0px;padding: 5px;"><b>Date</b></td>
                                    <td style="text-align:right;border-right:0px;border-right:0px;border-left:0px;padding: 5px;"><b>: </b>{{ $export->exp_date }}</td>
                                </tr>
                                <tr>
                                    <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>{{ $export->lc_contract_type === 'Contract' ? 'Contract' : 'L/C' }} No.</b></td>
                                    <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>: </b>{{ $export->lc_contract_no }}</td>
                                    <td style="text-align:right;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                                    <td style="text-align:right;border-bottom:0px;border-right:0px;border-left:0px;padding: 0 5px;"><b>: </b>{{ $export->contract_issue_date }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                    
                </tr>
                <tr>
                    <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Negotiating Bank:</b></p>
                        <p style="margin:0;">
                            {{ $export->negotiating_bank }}<br>
                            {{ $export->lc_bank_branch_name }}<br>
                            {{ $export->lc_bank_branch_address }}
                        </p>
                    </td>
                    <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ $export->lc_contract_type === 'Contract' ? 'Contract' : 'L/C' }} Issuing Bank:</b></p>
                        <p style="margin:0;">
                            {{ $export->lc_issue_bank }}<br>
                            {{ $export->buyer_bank_branch_name }}<br>
                            {{ $export->buyer_bank_branch_address }}
                        </p>
                    </td>
                </tr>

                @if($export->mr_buyer_b_id == 47)
                    <tr>
                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">APPLICANT:</b></p>
                            <p style="margin:0;">
                                {{ $export->b_name }}<br>
                                @if($export->address){{ $export->address }}, {{ $export->city }} - {{ $export->zip }}<br>@endif
                                {{ $export->cnt_name }}
                            </p>
                        </td>
                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">CONSIGNEE:</b></p>
                            <p style="margin:0;">
                                {{ $export->np_name }}<br>
                                {{ $export->np_contact_no }}<br>
                                {{ $export->np_address }}<br>
                                {{ $export->destination }}
                            </p>
                        </td>
                    </tr>
                @else
                    @if(!$export->delivery_address && count($export->notify_party_contacts) == 0)
                        <tr>
                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">For Account And Risk Of:</b></p>
                                <p style="margin:0;">
                                    {{ $export->b_name }}<br>
                                    @if($export->address){{ $export->address }}, {{ $export->city }} - {{ $export->zip }}<br>@endif
                                    {{ $export->cnt_name }}
                                </p>
                            </td>
                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                                <p style="margin:0;">
                                    {{ $export->np_name }}<br>
                                    {{ $export->np_contact_no }}<br>
                                    {{ $export->np_address }}<br>
                                    {{ $export->destination }}
                                </p>
                            </td>
                        </tr>
                    @endif
                    
                    @if($export->delivery_address && count($export->notify_party_contacts) > 0)
                        <tr>
                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">For Account And Risk Of:</b></p>
                                <p style="margin:0;">
                                    {{ $export->b_name }}<br>
                                    @if($export->address){{ $export->address }}, {{ $export->city }} - {{ $export->zip }}<br>@endif
                                    {{ $export->cnt_name }}
                                </p>
                            </td>
                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                                <p style="margin:0;">
                                    {{ $export->np_name }}<br>
                                    {{ $export->np_contact_no }}<br>
                                    {{ $export->np_address }}<br>
                                    {{ $export->destination }}
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Delivery Address:</b></p>
                                <p style="margin:0;">
                                    {{ $export->delivery_address }}<br>
                                </p>
                            </td>
                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                @if(!$export->notify_party_contacts->isEmpty())
                                    @foreach ($export->notify_party_contacts as $key => $party)
                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ $key+1 }}:</b></p>
                                    <p style="margin:0;margin-bottom:5px;">
                                        {{ $party->name }}<br>
                                        {{ $party->contact_no }}<br>
                                        {{ $party->address }}<br>
                                        {{ $export->destination }}
                                    </p>
                                    @endforeach
                                @endif
                            </td>
                        </tr>
                    @endif
                
                    @if($export->delivery_address && count($export->notify_party_contacts) === 0)
                        <tr>
                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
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
                                    {{ $export->destination }}
                                </p>
                            </td>
                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Delivery Address:</b></p>
                                <p style="margin:0;">
                                    {{ $export->delivery_address }}<br>
                                </p>
                            </td>
                        </tr>
                    @endif
                    
                    @if(!$export->delivery_address && count($export->notify_party_contacts) > 0)
                        <tr>
                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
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
                                    {{ $export->destination }}
                                </p>
                            </td>
                            <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                                @if(!$export->notify_party_contacts->isEmpty())
                                    @foreach ($export->notify_party_contacts as $key => $party)
                                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ $key+1 }}:</b></p>
                                    <p style="margin:0;margin-bottom:5px;">
                                        {{ $party->name }}<br>
                                        {{ $party->contact_no }}<br>
                                        {{ $party->address }}<br>
                                        {{ $export->destination }}
                                    </p>
                                    @endforeach
                                @endif
                            </td>
                        </tr>
                    @endif
                @endif

            </tbody>
        </table>

        <table class="table table-bordered custom-table" width="100%">
            <tbody>
                <tr>
                    <td style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Country of Origin</b></td>
                    <td style="text-align:left;border-top:0px;border-left:0px;text-transform:uppercase;padding:5px;"><b>: </b>Bangladesh</td>
                    <td style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Shipment Mode</b></td>
                    <td style="text-align:left;border-top:0px;border-left:0px;text-transform:uppercase;padding:5px;">
                        <b>: </b> {{ $export->shipping_mode_name }}
                    </td>
                    <td style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Port of Loading</b></td>
                    <td style="text-align:left;border-top:0px;border-left:0px;text-transform:uppercase;padding:5px;"><b>: </b>{{ $export->port_of_loading }}</td>
                </tr>
                <tr>
                    <td style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Final Destination</b></td>
                    <td style="text-align:left;border-left:0px;text-transform:uppercase;padding:5px;"><b>: </b>{{ $export->port_name }}, {{ $export->destination }}</td>
                    <td style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Sailing On/Or About</b></td>
                    <td style="text-align:left;border-left:0px;text-transform:uppercase;padding:5px;"><b>: </b></td>
                    <td style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Inco Term</b></td>
                    <td style="text-align:left;border-left:0px;text-transform:uppercase;padding:5px;"><b>: </b>{{ $export->incoterm }}</td>
                </tr>
            </tbody>
        </table>
        <table class="table table-bordered custom-table" width="100%">
            <tbody>
                <tr>
                    <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>PO No.</b></td>
                    @if($export->mr_buyer_b_id != 47)<td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Style No.</b></td>@endif
                    <!-- <td width="10%" style="text-align:center;border-top:0px;"><b>Order No.</b></td> -->
                    @if($export->mr_buyer_b_id != 47)<td width="15%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Fabric Description</b></td>@endif
                    <td width="15%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b> {{ $export->mr_buyer_b_id == 47 ? 'Description Of Goods' : 'Fabric Composition'}}</b></td>
                    <!-- <td style="text-align:center;"><b>Ctn Measurement</b></td> -->
                    @if($export->mr_buyer_b_id != 47)<td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>HS Code</b></td>@endif
                    <td width="7%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Quantity <br>(Pcs)</b></td>
                    <td width="8%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Carton Qty</b></td>
                    <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Unit Price <br> Fob/Pc </b></td>
                    <td width="15%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Amount <br> Fob {{ $export->currency_name }} </b></td>
                </tr>
                @if(!$export->po_info->isEmpty())
                    @foreach ($export->po_info as $po)
                    <tr>
                        <td style="text-align:center;" class="pt-6">{{ $po->po_no }}</td>
                        @if($export->mr_buyer_b_id != 47)<td style="text-align:center;" class="pt-6">{{ $po->stl_no }}</td>@endif
                        <!-- <td style="text-align:center;">{{ $po->order_code }}</td> -->
                        @if($export->mr_buyer_b_id != 47)<td style="text-align:left;" class="pt-6">{{ $po->fabric_description }}</td>@endif
                        <td style="text-align:left;" class="pt-6">{{ $po->garment_description }}</td>
                        @if($export->mr_buyer_b_id != 47)<td style="text-align:center;" class="pt-6">{{ $po->hs_code }}</td>@endif
                        <!-- <td style="text-align:center;">889797</td> -->
                        <td style="text-align:center;" class="pt-6">{{ (int) $po->inv_qty }}</td>
                        <td style="text-align:center;" class="pt-6">{{ (int) $po->carton_qty }}</td>
                        <td style="text-align:right;" class="pt-6">{{ $export->currency_symbol }} {{ number_format($po->unit_price,2,'.',',') }}</td>
                        <td style="text-align:right;" class="pt-6">{{ $export->currency_symbol }} {{ number_format($po->value,2,'.',',') }}</td>
                    </tr>
                    @endforeach
                @endif
                

                <tr>
                    <td style="text-align:right;" colspan="{{ $export->mr_buyer_b_id == 47 ? '2' : '5' }}"><b>TOTAL</b></td>
                    <td style="text-align:center;"><b>{{ (int) $export->total_invoice_qty }}</b></td>
                    <td style="text-align:center;"><b>{{ (int) $export->total_ctn_qty }}</b></td>
                    <td></td>
                    <td style="text-align:right;"><b>{{ $export->currency_symbol }} {{ number_format($export->total_invoice_value,2,'.',',') }}</b></td>
                </tr>
                @if($export->mr_buyer_b_id == 47)
                <tr>
                    <td colspan="6" style="padding-top:10px;{{ $export->mr_buyer_b_id== 47 ? 'border-bottom:1px solid white;border-left:1px solid white;border-right:1px solid white;' : 'border:1px solid black;' }}">
                        <p><span style="text-decoration:underline;text-decoration-thickness: 1.2px;margin-bottom:10px;"><b>FABRICATION:</b> </span> {{ $export->fabric_description }}</p>
                        <p style="text-decoration:underline;text-decoration-thickness: 1.2px;"><b>SHIPPING MARKS</b></p>
                        <p>VIA HAMBURG IN TRANSIT</p>
                        <p><b>To :</b> {{ $export->dc_code }}</p>
                        <p style="margin-top:5px;margin-bottom:10px;"><b>ORDER NO.</b> {{ $export->order_code }}</p>
                        <p><b>COLOR:</b> </p>
                        <p><b>SIZE:</b> </p>
                        <p><b>TOTAL PCS IN CTN:</b> {{ (int) $export->total_invoice_qty }}</p>
                        <p><b>TOTAL NO OF CTNS:</b> {{ (int) $export->total_ctn_qty }}</p>
                        <p><b>CTN NO.:</b> </p>
                        <p style="margin-top:10px;"><b>COUNTRY OF MANUFACTURER:</b> Bangladesh</p>
                        <p><b>COUNTRY OF ORIGIN:</b> Bangladesh</p>
                        <p><b>TOTAL NET WEIGHT:</b> {{ number_format($export->total_net_weight,2,'.','') }} KGS</p>
                        <p><b>TOTAL GROSS WEIGHT:</b> {{number_format($export->total_gross_weight,2,'.','')}} KGS</p>
                        <p><b>HS CODE:</b> {{ $export->hs_code }}</p>
                    </td>
                </tr>
                @endif
                <tr>
                    <td colspan="{{ $export->mr_buyer_b_id == 47 ? '6' : '9' }}" style="text-transform:uppercase;{{ $export->mr_buyer_b_id == 47 ? 'text-align:left;border:1px solid white;' : 'text-align:center;border:1px solid black;' }}">
                        @if($export->mr_buyer_b_id == 47)
                        <b>INVOICE VALUE IN WORDS:</b> {{ $export->total_invoice_value_in_words }}
                        @else
                        <b>INVOICE VALUE IN WORDS: {{ $export->total_invoice_value_in_words }}</b>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
        @if($export->mr_buyer_b_id != 47)
        <table class="table table-bordered custom-table" width="100%">
            <tbody>
                <tr>
                    <td width="30%" style="padding-top:5px;padding-left:5px;text-align:left;text-transform:uppercase;border-bottom:0px;border-right:0px;border-top:0px;"><b>Total Gross Weight</b></td>
                    <td style="padding-top:5px;padding-left:5px;text-align:left;text-transform:uppercase;border-bottom:0px;border-left:0px;border-top:0px;"><b>: </b>{{ number_format($export->total_gross_weight,2,'.',',') }} KGS</td>
                </tr>
                <tr>
                    <td width="30%" style="padding-left:5px;text-align:left;text-transform:uppercase;border-bottom:0px;border-top:0px;border-right:0px;"><b>Total Net Weight</b></td>
                    <td style="padding-left:5px;text-align:left;text-transform:uppercase;border-bottom:0px;border-top:0px;border-left:0px;"><b>: </b>{{ number_format($export->total_net_weight,2,'.',',') }} KGS</td>
                </tr>
                <tr>
                    <td width="30%" style="padding-left:5px;text-align:left;text-transform:uppercase;border-top:0px;border-bottom:0px;border-right:0px;"><b>Total CBM</b></td>
                    <td style="padding-left:5px;text-align:left;text-transform:uppercase;border-left:0px;border-top:0px;border-bottom:0px;border-left:0px;"><b>: </b>{{ number_format($export->total_cbm,2,'.',',') }}</td>
                </tr>
                <tr>
                    <td width="30%" style="padding-bottom:5px;padding-left:5px;text-align:left;text-transform:uppercase;border-top:0px;border-right:0px;"><b>Carton Measurement</b></td>
                    <td style="padding-bottom:5px;padding-left:5px;text-align:left;text-transform:uppercase;border-left:0px;border-top:0px;border-left:0px;"><b>: </b>{{ $export->carton_measurement }}</td>
                </tr>
            </tbody>
        </table>
        @endif
    </div>
</body>
</html>