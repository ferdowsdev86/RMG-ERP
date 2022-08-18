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
        }

        .text-center{text-align: center;}
        .text-left{text-align: left;}
        .text-right{text-align: right;}
        .text-justify{text-align: justify;}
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
        .table td {
            font-size:8pt;
        }



    </style>
</head>
<body>
    <div style="width:100%;"  id="printArea">
        <table class="table table-borderless" width="100%">
            <tbody>
                <tr>
                    <td style="text-transform:uppercase;text-align:center;">
                        <h3 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">{{ $export->hr_unit_name }}</h3>
                        <span class="address" style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">{{ $export->hr_unit_address }}</span>
                        <h5 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">COMMERCIAL INVOICE</h5>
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
                            <b>
                                {{ $export->hr_unit_name }} <br>
                                {{ $export->hr_unit_address }}
                            </b>
                        </p>
                    </td>
                    <td style="text-transform:uppercase;padding: 5px 0;" width="50%">
                        <table class="table table-borderless" width="100%" style="margin:0px;">
                            <tbody>
                                <tr>
                                    <td style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Invoice No.</b></td>
                                    <td style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>: {{ $export->invoice_no }}</b></td>
                                    <td style="text-align:right;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                                    <td style="text-align:right;border-top:0px;border-right:0px;border-left:0px;padding: 0 5px;"><b>: {{ $export->invoice_date }}</b></td>
                                </tr>
                                <tr>
                                    <td style="text-align:left;border-left:0px;border-left:0px;border-right:0px;padding: 5px;"><b>Exp No.</b></td>
                                    <td style="text-align:left;border-left:0px;border-right:0px;padding: 5px;"><b>: {{ $export->exp_no }}</b></td>
                                    <td style="text-align:right;border-left:0px;border-right:0px;padding: 5px;"><b>Date</b></td>
                                    <td style="text-align:right;border-right:0px;border-right:0px;border-left:0px;padding: 5px;"><b>: {{ $export->exp_date }}</b></td>
                                </tr>
                                <tr>
                                    <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>L/C No.</b></td>
                                    <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>: {{ $export->lc_contract_no }}</b></td>
                                    <td style="text-align:right;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                                    <td style="text-align:right;border-bottom:0px;border-right:0px;border-left:0px;padding: 0 5px;"><b>: {{ $export->contract_issue_date }}</b></td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                    
                </tr>
                <tr>
                    <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Negotiating Bank:</b></p>
                        <p style="margin:0;">
                            <b>{{ $export->negotiating_bank }}</b><br>
                            <b>{{ $export->lc_bank_branch_name }}</b><br>
                            <b>{{ $export->lc_bank_branch_address }}</b>
                        </p>
                    </td>
                    <td style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="50%">
                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">L/C Issuing Bank:</b></p>
                        <p style="margin:0;">
                            <b>{{ $export->lc_issue_bank }}</b><br>
                            <b>{{ $export->buyer_bank_branch_name }}</b><br>
                            <b>{{ $export->buyer_bank_branch_address }}</b>
                        </p>
                    </td>
                </tr>
                @if(!$export->delivery_address && count($export->notify_party_contacts) == 0)
                    <tr>
                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">For Account And Risk Of:</b></p>
                            <p style="margin:0;">
                                <b>{{ $export->b_name }}</b><br>
                                <b v-if="$export->address">{{ $export->address }}, {{ $export->city }} - {{ $export->zip }}</b><br>
                                <b>{{ $export->cnt_name }}</b>
                            </p>
                        </td>
                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                            <p style="margin:0;">
                                <b>{{ $export->np_name }}</b><br>
                                <b>{{ $export->np_contact_no }}</b><br>
                                <b>{{ $export->np_address }}</b><br>
                                <b>{{ $export->cnt_name }}</b>
                            </p>
                        </td>
                    </tr>
                @endif
                
                @if($export->delivery_address && count($export->notify_party_contacts) > 0)
                    <tr>
                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">For Account And Risk Of:</b></p>
                            <p style="margin:0;">
                                <b>{{ $export->b_name }}</b><br>
                                <b v-if="$export->address">{{ $export->address }}, {{ $export->city }} - {{ $export->zip }}</b><br>
                                <b>{{ $export->cnt_name }}</b>
                            </p>
                        </td>
                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                            <p style="margin:0;">
                                <b>{{ $export->np_name }}</b><br>
                                <b>{{ $export->np_contact_no }}</b><br>
                                <b>{{ $export->np_address }}</b><br>
                                <b>{{ $export->cnt_name }}</b>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Delivery Address:</b></p>
                            <p style="margin:0;">
                                <b>{{ $export->delivery_address }}</b><br>
                            </p>
                        </td>
                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                            @if(!$export->notify_party_contacts->isEmpty())
                                @foreach ($export->notify_party_contacts as $key => $party)
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ $key+1 }}:</b></p>
                                <p style="margin:0;margin-bottom:5px;">
                                    <b>{{ $party->name }}</b><br>
                                    <b>{{ $party->contact_no }}</b><br>
                                    <b>{{ $party->address }}</b><br>
                                    <b>{{ $export->cnt_name }}</b>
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
                                <b>{{ $export->b_name }}</b><br>
                                <b v-if="$export->address">{{ $export->address }}, {{ $export->city }} - {{ $export->zip }}</b><br>
                                <b>{{ $export->cnt_name }}</b>
                            </p>
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                            <p style="margin:0;">
                                <b>{{ $export->np_name }}</b><br>
                                <b>{{ $export->np_contact_no }}</b><br>
                                <b>{{ $export->np_address }}</b><br>
                                <b>{{ $export->cnt_name }}</b>
                            </p>
                        </td>
                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Delivery Address:</b></p>
                            <p style="margin:0;">
                                <b>{{ $export->delivery_address }}</b><br>
                            </p>
                        </td>
                    </tr>
                @endif
                
                @if(!$export->delivery_address && count($export->notify_party_contacts) > 0)
                    <tr>
                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">For Account And Risk Of:</b></p>
                            <p style="margin:0;margin-bottom:10px;">
                                <b>{{ $export->b_name }}</b><br>
                                <b v-if="$export->address">{{ $export->address }}, {{ $export->city }} - {{ $export->zip }}</b><br>
                                <b>{{ $export->cnt_name }}</b>
                            </p>
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                            <p style="margin:0;">
                                <b>{{ $export->np_name }}</b><br>
                                <b>{{ $export->np_contact_no }}</b><br>
                                <b>{{ $export->np_address }}</b><br>
                                <b>{{ $export->cnt_name }}</b>
                            </p>
                        </td>
                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" width="50%">
                            @if(!$export->notify_party_contacts->isEmpty())
                                @foreach ($export->notify_party_contacts as $key => $party)
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ $key+1 }}:</b></p>
                                <p style="margin:0;margin-bottom:5px;">
                                    <b>{{ $party->name }}</b><br>
                                    <b>{{ $party->contact_no }}</b><br>
                                    <b>{{ $party->address }}</b><br>
                                    <b>{{ $export->cnt_name }}</b>
                                </p>
                                @endforeach
                            @endif
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>

        <table class="table table-bordered custom-table" width="100%">
            <tbody>
                <tr>
                    <td style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Country of Origin</b></td>
                    <td style="text-align:left;border-top:0px;border-left:0px;text-transform:uppercase;padding:5px;"><b>: Bangladesh</b></td>
                    <td style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Shipment Mode</b></td>
                    <td style="text-align:left;border-top:0px;border-left:0px;text-transform:uppercase;padding:5px;">
                        <b v-if="$export->ship_mode_id === '2'">: Sea</b>
                        <b v-if="$export->ship_mode_id === '3'">: Air</b>
                    </td>
                    <td style="text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>Port of Loading</b></td>
                    <td style="text-align:left;border-top:0px;border-left:0px;text-transform:uppercase;padding:5px;"><b>: {{ $export->port_of_loading }}</b></td>
                </tr>
                <tr>
                    <td style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Final Destination</b></td>
                    <td style="text-align:left;border-left:0px;text-transform:uppercase;padding:5px;"><b>: {{ $export->port_name }}, {{ $export->destination }}</b></td>
                    <td style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Sailing On/Or About</b></td>
                    <td style="text-align:left;border-left:0px;text-transform:uppercase;padding:5px;"><b>: </b></td>
                    <td style="text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>Inco Term</b></td>
                    <td style="text-align:left;border-left:0px;text-transform:uppercase;padding:5px;"><b>: {{ $export->incoterm }}</b></td>
                </tr>
            </tbody>
        </table>
        <table class="table table-bordered custom-table" width="100%">
            <tbody>
                <tr>
                    <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>PO No.</b></td>
                    <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Style No.</b></td>
                    <!-- <td width="10%" style="text-align:center;border-top:0px;"><b>Order No.</b></td> -->
                    <td width="15%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Fabric Description</b></td>
                    <td width="15%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Fabric Composition</b></td>
                    <!-- <td style="text-align:center;"><b>Ctn Measurement</b></td> -->
                    <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>HS Code</b></td>
                    <td width="7%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Quantity <br>(Pcs)</b></td>
                    <td width="8%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Carton Qty</b></td>
                    <td width="10%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Unit Price <br> Fob/Pc </b></td>
                    <td width="15%" style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Amount <br> Fob {{ $export->currency_name }} </b></td>
                </tr>
                @if(!$export->po_info->isEmpty())
                    @foreach ($export->po_info as $po)
                    <tr>
                        <td style="text-align:center;" class="pt-6">{{ $po->po_no }}</td>
                        <td style="text-align:center;" class="pt-6">{{ $po->stl_no }}</td>
                        <!-- <td style="text-align:center;">{{ $po->order_code }}</td> -->
                        <td style="text-align:left;" class="pt-6">{{ $po->fabric_description }}</td>
                        <td style="text-align:left;" class="pt-6">{{ $po->garment_description }}</td>
                        <td style="text-align:center;" class="pt-6">{{ $po->hs_code }}</td>
                        <!-- <td style="text-align:center;">889797</td> -->
                        <td style="text-align:center;" class="pt-6">{{ number_format($po->inv_qty,2,'.',',') }}</td>
                        <td style="text-align:center;" class="pt-6">{{ number_format($po->carton_qty,2,'.',',') }}</td>
                        <td style="text-align:right;" class="pt-6">{{ $export->currency_symbol }} {{ number_format($po->unit_price,2,'.',',') }}</td>
                        <td style="text-align:right;" class="pt-6">{{ $export->currency_symbol }} {{ number_format($po->value,2,'.',',') }}</td>
                    </tr>
                    @endforeach
                @endif
                

                <tr>
                    <td style="text-align:right;" colspan="5"><b>TOTAL</b></td>
                    <td style="text-align:center;"><b>{{ number_format($export->total_invoice_qty,2,'.',',') }}</b></td>
                    <td style="text-align:center;"><b>{{ number_format($export->total_ctn_qty,2,'.',',') }}</b></td>
                    <td></td>
                    <td style="text-align:right;"><b>{{ $export->currency_symbol }} {{ number_format($export->total_invoice_value,2,'.',',') }}</b></td>
                </tr>
                <tr>
                    <td colspan="9" style="text-align:center;text-transform:uppercase;">
                        <b>(IN WORDS) {{ $export->total_invoice_value_in_words }}</b>
                    </td>
                </tr>
            </tbody>
        </table>
        <table class="table table-bordered custom-table" width="100%">
            <tbody>
                <tr>
                    <td width="30%" style="text-align:left;padding-top:10px;text-transform:uppercase;border-bottom:0px;border-right:0px;border-top:0px;"><b>Total Gross Weight</b></td>
                    <td style="text-align:left;padding-top:10px;text-transform:uppercase;border-bottom:0px;border-left:0px;border-top:0px;"><b>: {{ number_format($export->total_gross_weight,2,'.',',') }} KGS</b></td>
                </tr>
                <tr>
                    <td width="30%" style="text-align:left;text-transform:uppercase;border-bottom:0px;border-top:0px;border-right:0px;"><b>Total Net Weight</b></td>
                    <td style="text-align:left;text-transform:uppercase;border-bottom:0px;border-top:0px;border-left:0px;"><b>: {{ number_format($export->total_net_weight,2,'.',',') }} KGS</b></td>
                </tr>
                <tr>
                    <td width="30%" style="text-align:left;text-transform:uppercase;border-top:0px;border-bottom:0px;border-right:0px;"><b>Total CBM</b></td>
                    <td style="text-align:left;text-transform:uppercase;border-left:0px;border-top:0px;border-bottom:0px;border-left:0px;"><b>: {{ number_format($export->total_cbm,2,'.',',') }}</b></td>
                </tr>
                <tr>
                    <td width="30%" style="text-align:left;text-transform:uppercase;border-top:0px;border-right:0px;"><b>Carton Measurement</b></td>
                    <td style="text-align:left;text-transform:uppercase;border-left:0px;border-top:0px;border-left:0px;"><b>: {{ $export->carton_measurement }}</b></td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>