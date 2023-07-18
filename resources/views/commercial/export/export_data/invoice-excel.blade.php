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

    </style>
</head>
<body>
    <div style="width:100%;"  id="printArea">
        @if($export->mr_buyer_b_id == 49)
            <table class="table table-borderless">
                <tbody>
                    <tr>
                        <td style="text-transform:uppercase;text-align:center;padding-top:0;margin-top:0;border-top:1px solid black;border-left:1px solid black;border-right:1px solid black;border-bottom:1px solid white;font-size:16px;" colspan="11">
                            <b>{{Str::upper($export->hr_unit_name)}}</b><br/>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-transform:uppercase;text-align:center;padding-top:0;margin-top:0;border-left:1px solid black;border-right:1px solid black;border-top:1px solid white;border-bottom:1px solid white;font-size:8px;" colspan="11">
                            {{ Str::upper($export->hr_unit_address) }}
                        </td>
                    </tr>
                    <tr>
                        <td style="text-transform:uppercase;text-align:center;padding-top:0;margin-top:0;border-top:1px solid white;border-left:1px solid black;border-right:1px solid black;border-bottom:1px solid black;font-size:14px;" colspan="11">
                            <b>COMMERCIAL INVOICE</b>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" rowspan="4"
                            style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;border:1px solid black;font-size:10px;">
                            <p style="margin:0;margin-bottom:2px;"><b>EXPORTER:</b>
                            </p>
                            <p style="margin:0;">
                                {{ strtoupper($export->hr_unit_name) }}<br>
                                {{ strtoupper($export->hr_unit_address) }}
                            </p>
                        </td>
                        <td
                            style="font-size:10px;text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-right:1px solid white;">
                            <b>INVOICE NO.</b></td>
                        <td colspan="3"
                            style="font-size:10px;text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;border-right:1px solid white;">
                            <b>: </b> {{ $export->invoice_no }}</td>
                        <td
                            style="font-size:10px;text-align:right;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-left:1px solid white;border-right:1px solid white;">
                            <b>DATE</b></td>
                        <td
                            style="font-size:10px;text-align:right;border-top:0px;border-right:0px;border-left:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;">
                            <b>: </b>{{ $export->invoice_date }}</td>
                    </tr>

                    <tr>
                        <td
                            style="font-size:10px;text-align:left;border-left:0px;border-left:0px;border-right:0px;padding: 5px;text-transform:uppercase;border:1px solid black;border-right:1px solid white;">
                            <b>U/D NO.</b></td>
                        <td colspan="3"
                            style="font-size:10px;text-align:left;border-left:0px;border-right:0px;padding: 5px;border:1px solid black;border-left:1px solid white;border-right:1px solid white;">
                            <b>: </b>{{ $export->ud_no }} </td>
                        <td
                            style="font-size:10px;text-align:right;border-left:0px;border-right:0px;padding: 5px;text-transform:uppercase;border:1px solid black;border-left:1px solid white;border-right:1px solid white;">
                            <b>DATE</b></td>
                        <td
                            style="font-size:10px;text-align:right;border-right:0px;border-right:0px;border-left:0px;padding: 5px;border:1px solid black;border-left:1px solid white;">
                            <b>: </b> {{ $export->ud_date }}</td>
                    </tr>
                    <tr>
                        <td
                            style="font-size:10px;text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-right:1px solid white;">
                            <b>{{ $export->lc_type === 1 ? 'CONTRACT' : 'L/C' }} NO.</b></td>
                        <td colspan="3"
                            style="font-size:10px;text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;border-right:1px solid white;">
                            <b>: </b>{{ $export->elc_no }}</td>
                        <td
                            style="font-size:10px;text-align:right;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-left:1px solid white;border-right:1px solid white;">
                            <b>DATE</b></td>
                        <td
                            style="font-size:10px;text-align:right;border-bottom:0px;border-right:0px;border-left:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;">
                            <b>: </b>{{ $export->elc_date }}</td>
                    </tr>
                    <tr>
                        <td
                            style="font-size:10px;text-align:left;border-left:0px;border-left:0px;border-right:0px;padding: 5px;text-transform:uppercase;border:1px solid black;border-right:1px solid white;">
                            <b>EXP NO.</b></td>
                        <td colspan="3"
                            style="font-size:10px;text-align:left;border-left:0px;border-right:0px;padding: 5px;border:1px solid black;border-left:1px solid white;border-right:1px solid white;">
                            <b>: </b>{{ $export->exp_no }}</td>
                        <td
                            style="font-size:10px;text-align:right;border-left:0px;border-right:0px;padding: 5px;text-transform:uppercase;border:1px solid black;border-left:1px solid white;border-right:1px solid white;">
                            <b>DATE</b></td>
                        <td
                            style="font-size:10px;text-align:right;border-right:0px;border-right:0px;border-left:0px;padding: 5px;border:1px solid black;border-left:1px solid white;">
                            <b>: </b>{{ $export->exp_date }}</td>
                    </tr>

                    <tr>
                        <td style="border:1px solid black;font-size:10px;" rowspan="2" colspan="5">
                            <div style="margin:0;">
                                <b style="margin:0;">INVOICE ADDRESS &amp; CONSIGNEE ADDRESS:</b><br/>
                                {!! Str::upper(str_replace('&','&amp;' ,$export->address)) !!}
                            </div>
                        </td>
                        <td style="border:1px solid black;font-size:10px;" colspan="6">
                            <p style="margin:0;margin-bottom:2px;"><b style="margin:0;">COUNTRY OF ORIGIN OF GOODS:</b></p>
                            <p style="margin:0;">BANGLADESH</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="border:1px solid black;font-size:10px;" colspan="6">
                            <p style="margin:0;margin-bottom:2px;"><b style="margin:0;">TERMS OF DELIVERY AND PAYMENT:</b></p>
                            <p style="margin:0;">{{ $export->incoterm }}, DHAKA <br>ADVANCE TT (SELF-BILLING)</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="border:1px solid black;font-size:10px;" colspan="2">
                            <p style="margin:0;margin-bottom:2px;"><b>PRE-CARRIAGE BY:</b></p>
                            <p style="margin:0;">{{ 'TRUCK'}}</p>
                        </td>
                        <td style="border:1px solid black;font-size:10px;" colspan="3">
                            <p style="margin:0;margin-bottom:2px;"><b>PLACE OF RECEIPT BY PRE-CARRIER:</b>
                            </p>
                            <p style="margin:0;">{{ Str::upper($export->port_of_loading) }}</p>
                        </td>
                        <td style="border:1px solid black;font-size:10px;" colspan="6" rowspan="3">
                            <div style="margin:0;text-transform:uppercase;">
                                <b>CORRESPONDING BANK:</b><br/>
                                {{ Str::upper($export->lc_issue_bank) }}<br>
                                {!! Str::upper($export->buyer_bank_branch_address) !!}
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="border:1px solid black;font-size:10px;" colspan="2">
                            <p style="margin:0;margin-bottom:2px;"><b>VESSEL NO:</b>{{ Str::upper($export->feeder_vessel) }}</p>
                            <p style="margin:0;text-transform:uppercase;">BY {{ str_replace(['/Ship','Land/'],['',''],Str::upper($export->shipping_mode_name)) }}</p>
                        </td>
                        <td style="border:1px solid black;font-size:10px;" colspan="3">
                            <p style="margin:0;margin-bottom:2px;"><b>PORT OF LOADING:</b></p>
                            <p style="margin:0;text-transform:uppercase;">{{ Str::upper($export->port_of_loading) }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="border:1px solid black;font-size:10px;" colspan="2">
                            <p style="margin:0;margin-bottom:2px;"><b>PORT OF DISCHARGE:</b></p>
                            <p style="margin:0;text-transform:uppercase;">{{ Str::upper($export->port_name) }}</p>
                        </td>
                        <td style="border:1px solid black;font-size:10px;" colspan="3">
                            <p style="margin:0;margin-bottom:2px;"><b>FINAL DESTINATION:</b></p>
                            <p style="margin:0;text-transform:uppercase;">{{ Str::upper($export->destination) }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="border:1px solid black;" colspan="5">
                            <p><b style="text-transform: uppercase;">DESCRIPTION OF GOODS &amp;/OR SERVICES</b></p>
                            @foreach ($export->po_garment_description as $garment_description)
                            <p style="margin:0;text-transform:uppercase;">{{ Str::upper($garment_description) }}</p>
                            @endforeach
                        </td>
                        <td style="border:1px solid black;" colspan="6">
                            @foreach ($export->po_fabric_description as $fabric_description)
                            <p style="margin:0;text-transform:uppercase;">{{ Str::upper($fabric_description) }}</p>
                            @endforeach
                        </td>
                    </tr>

                    <tr>
                        <td style="text-align:center;border:1px solid black;text-transform:uppercase;"><b>PO/MATERIAL</b></td>
                        <td style="text-align:center;border:1px solid black;text-transform:uppercase;"><b>TOTAL PACK<br>PIECES</b></td>
                        <td style="text-align:center;border:1px solid black;text-transform:uppercase;"><b>TOTAL <br>PIECES</b></td>
                        <td style="text-align:center;border:1px solid black;text-transform:uppercase;" ><b>TOTAL CTNS</b></td>
                        <td style="text-align:center;border:1px solid black;text-transform:uppercase;"><b>TOTAL NET<br>WEIGHT</b></td>
                        <td style="text-align:center;border:1px solid black;text-transform:uppercase;"><b>TOTAL GROSS<br>WEIGHT</b></td>
                        <td style="text-align:center;border:1px solid black;text-transform:uppercase;"><b>TOTAL<br>CBM</b></td>
                        <td style="text-align:center;border:1px solid black;text-transform:uppercase;"><b>UNIT</b></td>
                        <td style="text-align:center;border:1px solid black;text-transform:uppercase;"><b>H.S. CODE</b></td>
                        <td style="text-align:center;border:1px solid black;text-transform:uppercase;"><b>RATE <br> {{ $export->currency_name }}/PK </b></td>
                        <td style="text-align:center;border:1px solid black;text-transform:uppercase;"><b>AMOUNT <br>{{ $export->currency_name }} </b></td>
                    </tr>
                    @foreach ($export->po_info as $po)
                    <tr>
                        <td style="text-align:left;border:1px solid black;">{{ $po->po_no }}/{{ $po->stl_no }}</td>
                        <td style="text-align:center;border:1px solid black;">{{ (int) $po->inv_qty }}</td>
                        <td style="text-align:center;border:1px solid black;">{{ (int) $po->inv_qty }}</td>
                        <td style="text-align:center;border:1px solid black;">{{ (int) $po->carton_qty }}</td>
                        <td style="text-align:center;border:1px solid black;">{{ number_format($po->net_weight,2,'.','') }}</td>
                        <td style="text-align:center;border:1px solid black;">{{ number_format($po->gross_weight,2,'.','') }}</td>
                        <td style="text-align:center;border:1px solid black;">{{ number_format($po->cbm,4,'.','') }}</td>
                        <td style="text-align:center;border:1px solid black;">CM</td>
                        <td style="text-align:center;border:1px solid black;">{{ $po->hs_code }}</td>
                        <td style="text-align:center;border:1px solid black;">{{ $export->currency_symbol }} {{ number_format($po->unit_price,2,'.','') }}</td>
                        <td style="text-align:center;border:1px solid black;">{{ $export->currency_symbol }} {{ number_format($po->value,2,'.','') }}</td>
                    </tr>
                    @endforeach

                    <tr>
                        <td style="text-align:right;border:1px solid black;"><b>GRAND TOTAL</b></td>
                        <td style="text-align:center;border:1px solid black;"><b>{{ (int) $export->total_invoice_qty }} PK</b></td>
                        <td style="text-align:center;border:1px solid black;"><b>{{ (int) $export->total_invoice_qty }} PCS</b></td>
                        <td style="text-align:center;border:1px solid black;"><b>{{ (int) $export->total_ctn_qty }} CTNS</b></td>
                        <td style="text-align:center;border:1px solid black;"><b>{{ number_format($export->total_net_weight,2,'.','') }}</b></td>
                        <td style="text-align:center;border:1px solid black;"><b>{{ number_format($export->total_gross_weight,2,'.','') }}</b></td>
                        <td style="text-align:center;border:1px solid black;"><b>{{ number_format($export->total_cbm,4,'.','') }}</b></td>
                        <td style="text-align:center;border:1px solid black;"><b>CM</b></td>
                        <td style="border:1px solid black;"></td>
                        <td style="border:1px solid black;"></td>
                        <td style="text-align:center;border:1px solid black;"><b>{{ $export->currency_symbol }} {{ number_format($export->total_invoice_value,2,'.','') }}</b></td>
                    </tr>

                    <tr>
                        <td colspan="11" style="text-transform:uppercase;text-align:center;border:1px solid black;font-weight:bold;">
                            INVOICE VALUE IN WORDS: U.S. DOLLARS {{ strtoupper($export->total_invoice_value_in_words) }}
                        </td>
                    </tr>
                    @if($export->decleration == true)
                    <tr>
                        <td colspan="11" style="border:1px solid white;border-top:1px solid black;border-left:1px solid black;border-right:1px solid black;text-align:justify;padding:5px 5px 15px 5px;text-transform:uppercase; ">
                            @if ($export->hr_unit_id == 1)
                                The Exporter "MBM GARMENTS LTD." having the REX number "{{ $export->decleration_data->rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union
                                and that the origin criterion in "W" HS CODE {{ $export->hs_code }}
                            @elseif ($export->hr_unit_id == 2)
                                The Exporter "Cutting Edge Industries Ltd." having the REX number "{{ $export->decleration_data->rex_no }}" dt. {{ $export->decleration_data->rex_date }} of the products covered by
                                this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according
                                to the rules of origin of the Generalized System of Preferences of European Union and that the origin criterion in "W" HS CODE {{ $export->hs_code }}
                            @elseif ($export->hr_unit_id == 3)
                                The Exporter "ABSOLUTE QUALITY WEAR LTD." having the REX number "{{ $export->decleration_data->rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union and that
                                the origin criterion in "W" HS CODE {{ $export->hs_code }}
                            @endif

                        </td>
                    </tr>
                    @endif
                    <tr>
                        <td style="padding:5px;text-transform:uppercase;vertical-align: top;border:1px solid black;">
                            <p style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;"><b>SHIPPING MARKS</b></p>
                            <p style="margin:0;">G.S</p>
                            <p style="margin:0;text-transform: uppercase;">ORDER NO. : </p>
                            <p style="margin:0;text-transform: uppercase;">STYLE NO. : </p><br>
                            <p style="margin:0;">C/NO. : </p>
                        </td>
                        <td colspan="2" style="text-transform:uppercase;padding: 5px;vertical-align: top;border:1px solid black;">
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform: uppercase;">DELIVERY ADDRESS:</b></p>
                            <div style="margin:0;text-transform:uppercase;">{!! Str::upper(str_replace('&','&amp;' ,$export->delivery_address)) !!}</div>
                        </td>
                        <td colspan="2" style="text-transform:uppercase;padding: 5px;vertical-align: top;border:1px solid black;">
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform: uppercase;">NOTIFY PARTY:</b></p>
                            <div style="margin:0;text-transform:uppercase;">{!! Str::upper(str_replace('&','&amp;' ,$export->np_address)) !!}</div>
                        </td>
                        <td colspan="3" style="text-transform:uppercase;padding: 5px;vertical-align: top;border:1px solid black;">
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform: uppercase;">ORIGINAL SHIPPING DOCUMENTS:</b></p>
                            <div style="margin:0;text-transform:uppercase;">{!! Str::upper(str_replace('&','&amp;' ,$export->documents_address)) !!}</div>
                        </td>
                        <td colspan="3" style="text-transform:uppercase;padding: 5px;vertical-align: top;border:1px solid black;">
                            <div style="margin:0;text-transform:uppercase;">
                                <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform:uppercase;text-transform: uppercase;">ADVISING BANK:</b><br/>
                                {{ Str::upper($export->negotiating_bank) }}
                                {!! Str::upper($export->lc_bank_branch_address) !!}
                                <br/>ACCOUNT NO: {{ $export->lean_bank_acc_no }}
                                <br/>SWIFT NO: {{ $export->lean_bank_swift_code }}
                            </div>
                        </td>
                    </tr>
                  
                   @if(intval($export->tc_po)>0)
                     <tr>
                        <td colspan="11">
                            
                        </td>
                    </tr>
                     <tr>
                        <td colspan="11" style="text-transform:uppercase;text-align:center;border:1px solid black; border-bottom:1px solid white;font-weight:bold;">
                          
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2" style="text-align:center;border-top:white;border-right:white;border-left:black;border-bottom: 1px solid white;text-transform:uppercase;"><b>PO/MATERIAL</b></td>
                        <td colspan="2" style="text-align:center;border:1px solid white;text-transform:uppercase;"><b>TOTAL PIECES</b></td>
                        <td style="text-align:center; border:1px solid white; text-transform:uppercase;" ><b>TOTAL CTNS</b></td>
                        <td style="text-align:center; border:1px solid white; text-transform:uppercase;"><b>TOTAL NET WEIGHT</b></td>
                        <td style="text-align:center; border:1px solid white; text-transform:uppercase;"><b>TOTAL GROSS WEIGHT</b></td>
                        <td style="text-align:center; border:1px solid white; text-transform:uppercase;"><b>TOTAL CBM</b></td>
                        <td style="text-align:center; border:1px solid white; text-transform:uppercase;"><b>H.S. CODE</b></td>
                        <td colspan="2" style="text-align:center; border-right:1px solid black; border-left:white; border-top:white; border-bottom: 1px solid white; text-transform:uppercase;" ><b>FABRIC COMPOSITION</b></td>
                    </tr>
                        @foreach ($export->po_info as $po)
                    <tr>
                        <td colspan="2" style="text-align:center;border-top:white;border-right:white;border-left:black;border-bottom: 1px solid white;text-transform:uppercase;">{{ $po->po_no }}/{{ $po->stl_no }}</td>
                        <td colspan="2" style="text-align:center;border:1px solid white;text-transform:uppercase;">{{ (int) $po->inv_qty }}</td>
                        <td style="text-align:center; border:1px solid white; text-transform:uppercase;" >{{ (int) $po->carton_qty }}</td>
                        <td style="text-align:center; border:1px solid white; text-transform:uppercase;">{{ number_format($po->net_weight,2,'.','') }}</td>
                        <td style="text-align:center; border:1px solid white; text-transform:uppercase;">{{ number_format($po->gross_weight,2,'.','') }}</td>
                        <td style="text-align:center; border:1px solid white; text-transform:uppercase;">{{ number_format($po->cbm,4,'.','') }}</td>
                        <td style="text-align:center; border:1px solid white; text-transform:uppercase;">{{ $po->hs_code }}</td>
                        <td colspan="2" style="text-align:center; border-right:1px solid black; border-left:white; border-top:white; border-bottom: 1px solid white; text-transform:uppercase;" >{{$po->fabric_description}}</td>
                    </tr>
                    @endforeach
                     <tr>
                        <td colspan="11" style="text-transform:uppercase;text-align:center;border:1px solid black;font-weight:bold;border-top:1px solid white;">
                          
                        </td>
                    </tr>
                    @endif

                </tbody>
            </table>
            <div> 
            
            </div>

        @elseif ($export->mr_buyer_b_id == 51)
            <table class="table table-bordered custom-table" width="100%">
                <tbody>
                    <tr>
                        <td style="text-align:center;border:1px solid white;border-bottom:1px solid black;" colspan="6"><b style="font-size:15px;">COMMERCIAL INVOICE</b></td>
                    </tr>
                    <tr>
                        <td colspan="3" rowspan="4" style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;">
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;">Shipper/Exporter:</b></p>
                            <p style="margin:0;">
                                {{ strtoupper($export->hr_unit_name) }}<br>
                                {{ strtoupper($export->hr_unit_address) }}
                            </p>
                        </td>
                        <td colspan="1" style="text-align:left;border-left:0px;border-right:0px;padding: 0 5px;"><b>Invoice Number</b></td>
                        <td colspan="2" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ $export->invoice_no }}</b></td>
                    </tr>
                    <tr>
                        <td colspan="1" style="text-align:left;border-left:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                        <td colspan="2" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ $export->invoice_date }}</b></td>
                    </tr>
                    <tr>
                        <td colspan="1" style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>LC Number</b></td>
                        <td colspan="2" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;"><b>: {{ $export->elc_no }}</b></td>
                    </tr>
                    <tr>
                        <td colspan="1" style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                        <td colspan="2" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;"><b>: {{ $export->elc_date }}</b></td>
                    </tr>
                    <tr>
                        <td colspan="3" rowspan="5" style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;">
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;">For Accounts &amp; Risk Of:</b></p>
                            <p style="margin:0;">{!! str_replace('&','&amp;' ,$export->address) !!}</p>
                        </td>
                        <td colspan="1" style="text-align:left;border-left:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Exp No.</b></td>
                        <td colspan="2" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ $export->exp_no }}</b></td>
                    </tr>
                    <tr>
                        <td colspan="1" style="text-align:left;border-left:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                        <td colspan="2" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ $export->exp_date }}</b></td>
                    </tr>
                    <tr>
                        <td colspan="1" style="text-align:left;border-left:0px;border-right:0px;padding: 0 5px;"><b>B/L No.</b></td>
                        <td colspan="2" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ $export->bl_no }}</b></td>
                    </tr>
                    <tr>
                        <td colspan="1" style="text-align:left;border-left:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                        <td colspan="2" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ $export->bl_date }}</b></td>
                    </tr>
                    <tr>
                        <td colspan="1" style="text-align:left;border-left:0px;border-right:0px;padding: 0 5px;"><b>Vessel No.</b></td>
                        <td colspan="2" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ $export->feeder_vessel }}</b></td>
                    </tr>
                    <tr>
                        <td colspan="3" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify:</b></p>
                            <p style="margin:0;">{!! str_replace('&','&amp;' ,$export->np_address) !!}</p>
                        </td>
                        <td colspan="1" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;">
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">LC Issuing Bank:</b></p>
                            <p style="margin:0;">
                                {{ $export->lc_issue_bank }}<br>
                                {{ $export->buyer_bank_branch_address }} @if($export->buyer_bank_branch_address)<br>@endif
                                {{ $export->buyer_bank_branch_name }}
                            </p>
                        </td>
                        <td colspan="2" rowspan="5"  style="text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                            <p style="text-decoration:underline;text-decoration-thickness: 1.2px;"><b>SHIPPING MARKS</b></p>
                            <p style="margin:0 0 5px 0;"><b>{{$export->b_name}} {{$export->destination}}</b></p>
                            <p style="margin:0;">CARTON NO</p>
                            <p style="margin:0;">GROSS WEIGHT</p>
                            <p style="margin:0;">NET WEIGHT</p>
                            <p style="margin:0;">SUPPLIER ITEM CODE</p>
                            <p style="margin:0;">OVIESSE ITEM CODE</p>
                            <p style="margin:0;">PS PER INNER BOX/BLISTER</p>
                            <p style="margin:0;">TOTAL PCS PER MASTER</p>
                            <p style="margin:0;">CARTON</p>

                        </td>
                    </tr>
                    <tr>
                        <td width="20%" style="text-align:left;border-right:0px;padding: 0 5px;"><b>Country Of Origin</b></td>
                        <td width="30%" colspan="2" style="text-align:left;border-left:0px;padding: 0 5px;text-transform:uppercase;"><b>: </b>Bangladesh</td>

                        <td rowspan="4"  colspan="1" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;" width="25%">
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Beneficiary Bank:</b></p>
                            <p style="margin:0;">
                                {{ $export->negotiating_bank }}<br>
                                {{ $export->lc_bank_branch_address }}@if($export->lc_bank_branch_address)<br>@endif
                                {{ $export->lc_bank_branch_name }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td width="20%" style="text-align:left;border-right:0px;padding: 0 5px;"><b>Term</b></td>
                        <td width="30%" colspan="2" style="text-align:left;border-left:0px;padding: 0 5px;text-transform:uppercase;"><b>: </b>{{ $export->incoterm }}</td>
                    </tr>
                    <tr>
                        <td width="20%" style="text-align:left;border-right:0px;padding: 0 5px;"><b>Port Of Loading</b></td>
                        <td width="30%" colspan="2" style="text-align:left;border-left:0px;padding: 0 5px;text-transform:uppercase;"><b>: </b>{{ $export->port_of_loading }}, Bangladesh</td>
                    </tr>
                    <tr>
                        <td width="20%" style="text-align:left;border-right:0px;padding: 0 5px;"><b>Country Of Destination</b></td>
                        <td width="30%" colspan="2" style="text-align:left;border-left:0px;padding: 0 5px;text-transform:uppercase;"><b>: </b>{{$export->port_name}}, {{ $export->destination }}</td>
                    </tr>
                    @if($export->packing_data_length > 0)
                        <tr>
                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" rowspan="2"><b>Style No.</b></td>
                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" colspan="2"><b>Goods Description</b></td>
                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" rowspan="2"><b>Quantity</b></td>
                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" rowspan="2"><b>Unit Price <br> {{ $export->currency_name }} </b></td>
                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" rowspan="2"><b>Amount <br> Fob {{ $export->currency_name }} </b></td>
                        </tr>
                        <tr>
                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Description</b></td>
                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Composition</b></td>
                        </tr>
                        @foreach ($export->packing_data as $po)
                            @foreach ($po->list as $k => $po_item)
                                <tr>
                                    @if($k === 0)<td rowspan="{{$po->rowspan}}">{{$po->style}}</td>@endif
                                    <td style="text-align:center;">{{$po_item->description}}</td>
                                    @if($k === 0)<td style="text-align:center;" rowspan="{{$po->rowspan}}">{{$po->composition}}</td>@endif
                                    <td style="text-align:right;">{{$po_item->total_qty}} Pcs</td>
                                    <td style="text-align:right;">{{ $export->currency_symbol }}{{number_format($po_item->unit_price,2,'.',',')}}</td>
                                    <td style="text-align:right;">{{ $export->currency_symbol }}{{number_format($po_item->value,2,'.',',')}}</td>
                                </tr>
                            @endforeach
                        @endforeach
                        <tr>
                            <td></td>
                            <td></td>
                            <td style="text-align:left;">
                            Cat No: {{$export->cat_no}}<br>
                            HS Code: {{$export->packing_hs_code}}
                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td style="text-align:center;"><b>{{$export->packing_carton}} CTN</b></td>
                            <td style="text-align:center;"><b>TOTAL</b></td>
                            <td style="text-align:right;"><b>{{number_format($export->packing_qty,0,'',',')}} Pcs</b></td>
                            <td></td>
                            <td style="text-align:right;"><b>{{ $export->currency_symbol }}{{number_format($export->packing_value,2,'.',',')}}</b></td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-align:right;"><b>LESS {{$export->inspection_charge}}% INSPECTION CHARGE =</b></td>
                            <td style="text-align:right;"><b>{{ $export->currency_symbol }}{{number_format($export->total_discount_amount,2,'.',',')}}</b></td>
                        </tr>
                        <tr>
                            <td colspan="2" style=""></td>
                            <td style="text-align:center;"><b>TOTAL</b></td>
                            <td style="border-left:1px solid white;text-align:right;"><b>{{number_format($export->packing_qty,0,'',',')}} Pcs</b></td>
                            <td  style="border-left:1px solid white;"></td>
                            <td style="text-align:right;"><b>{{ $export->currency_symbol }}{{number_format($export->total_invoice_value,2,'.',',')}}</b></td>
                        </tr>
                        <tr><td colspan="6" style="text-transform:uppercase;text-align: center;"><b>Total U.S. Dollars {{$export->total_invoice_value_in_words}}</b></td></tr>

                    @else
                        <tr>
                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" rowspan="2"><b>Style No.</b></td>
                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" colspan="2"><b>Goods Description</b></td>
                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" rowspan="2"><b>Quantity</b></td>
                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" rowspan="2"><b>Unit Price <br> {{ $export->currency_name }} </b></td>
                            <td style="text-align:center;border-top:0px;text-transform:uppercase;" rowspan="2"><b>Amount <br> Fob {{ $export->currency_name }} </b></td>
                        </tr>
                        <tr>
                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Description</b></td>
                            <td style="text-align:center;border-top:0px;text-transform:uppercase;"><b>Composition</b></td>
                        </tr>
                        @foreach ($export->po_info as $k => $po)
                        <tr>
                            <td style="text-align:center;" class="pt-6">{{ $po->po_no }}</td>
                            <td style="text-align:left;padding-left:3px;padding-right:3px;" class="pt-6"></td>
                            <td style="text-align:left;width:200px;padding-left:3px;padding-right:3px;" class="pt-6">{{ $po->fabric_description }}</td>
                            <td style="text-align:right;" class="pt-6">{{ (int) $po->inv_qty }} Pcs</td>
                            <td style="text-align:right;padding-right:3px;" class="pt-6">{{ $export->currency_symbol }} {{ number_format($po->unit_price,2,'.',',') }}</td>
                            <td style="text-align:right;padding-right:3px;" class="pt-6">{{ $export->currency_symbol }} {{ number_format($po->value,2,'.',',') }}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <td></td>
                            <td></td>
                            <td style="text-align:left;">
                            Cat No: {{$export->cat_no}}<br>
                            HS Code: {{$export->hs_code}}
                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td style="text-align:center;"><b>{{$export->total_ctn_qty}} CTN</b></td>
                            <td style="text-align:center;"><b>TOTAL</b></td>
                            <td style="text-align:right;"><b>{{number_format($export->total_invoice_qty,0,'',',')}} Pcs</b></td>
                            <td></td>
                            <td style="text-align:right;"><b>{{ $export->currency_symbol }}{{number_format($export->invoice_value,2,'.',',')}}</b></td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-align:right;"><b>LESS {{$export->inspection_charge}}% INSPECTION CHARGE =</b></td>
                            <td style="text-align:right;"><b>{{ $export->currency_symbol }}{{number_format($export->total_discount_amount,2,'.',',')}}</b></td>
                        </tr>
                        <tr>
                            <td colspan="2"></td>
                            <td style="text-align:center;"><b>TOTAL</b></td>
                            <td style="border-left:1px solid white;text-align:right;"><b>{{number_format($export->total_invoice_qty,0,'',',')}} Pcs</b></td>
                            <td  style="border-left:1px solid white;"></td>
                            <td style="text-align:right;"><b>{{ $export->currency_symbol }}{{number_format($export->total_invoice_value,2,'.',',')}}</b></td>
                        </tr>
                        <tr><td colspan="6" style="text-transform:uppercase;text-align: center;"><b>Total U.S. Dollars {{$export->total_invoice_value_in_words}}</b></td></tr>
                    @endif
                    @if($export->decleration)
                    <tr v-if="item.decleration">
                        <td colspan="6" style="border:1px solid white;text-align:justify;padding:5px 5px 15px 5px;text-transform:uppercase; ">
                            @if($export->hr_unit_id == 2)
                            <p>
                                <b>REX DECLARATION :</b><br>The Exporter "Cutting Edge Industries Ltd." having the REX number "{{ $export->decleration_data->rex_no }}" dt. {{ $export->decleration_data->rex_date }} of the products covered by
                                this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according
                                to the rules of origin of the Generalized System of Preferences of European Union and that the origin criterion in "W" {{ $export->packing_hs_code ? $export->packing_hs_code : $export->hs_code }}
                            </p>
                            @elseif ($export->hr_unit_id == 1)
                            <p>
                                <b>REX DECLARATION :</b><br>The Exporter "MBM GARMENTS LTD." having the REX number "{{ $export->decleration_data->rex_no }}" dt. {{ $export->decleration_data->rex_date }} of the products covered by this documents declares that, except where otherwise clearly
                                indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union
                                and that the origin criterion in "W" {{ $export->packing_hs_code ? $export->packing_hs_code : $export->hs_code }}
                            </p>
                            @elseif ($export->hr_unit_id == 3)
                            <p>
                                <b>REX DECLARATION :</b><br>The Exporter "ABSOLUTE QUALITY WEAR LTD." having the REX number "{{ $export->decleration_data->rex_no }}" dt. {{ $export->decleration_data->rex_date }} of the products covered by this documents declares that, except where otherwise clearly
                                indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union and that
                                the origin criterion in "W" {{ $export->packing_hs_code ? $export->packing_hs_code : $export->hs_code }}
                            </p>
                            @endif
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        @elseif($export->mr_buyer_b_id == 44)
            <table class="table table-borderless">
                <tbody>
                    <tr> <td style="text-transform:uppercase;text-align:center;padding-top:0;margin-top:0;border:1px solid white;font-size:18px;" colspan="10"><b>{{strtoupper($export->hr_unit_name)}}</b></td></tr>
                    <tr> <td style="text-transform:uppercase;text-align:center;padding-top:0;margin-top:0;border:1px solid white;font-size:10px;" colspan="10"><b>{{ strtoupper($export->hr_unit_address) }}</b></td></tr>
                    <tr> <td style="text-transform:uppercase;text-align:center;padding-top:0;margin-top:0;border:1px solid white;font-size:10px;" colspan="10"><b>{{ strtoupper($export->hr_unit_telephone) }}</b></td></tr>
                    <tr> <td style="text-transform:uppercase;text-align:center;padding-top:0;margin-top:0;border:1px solid white;font-size:14px;" colspan="10"><b>COMMERCIAL INVOICE</b></td></tr>
                    <tr><td colspan="10" style="border:1px solid white;"></td></tr>
                    <tr>
                        <td colspan="4" rowspan="3" style="font-size:10px;text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;border:1px solid black;">
                            <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;text-transform:uppercase;">SHIPPER/EXPORTER:</b></p>
                            <p style="font-size:10px;margin:0;">
                                {{ strtoupper($export->hr_unit_name) }}<br>
                                {{ strtoupper($export->hr_unit_address) }}
                            </p>
                        </td>
                        <td style="font-size:10px;text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-right:1px solid white;"><b>INVOICE NO.</b></td>
                        <td colspan="2" style="font-size:10px;text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>: </b> {{ $export->invoice_no }}</td>
                        <td style="font-size:10px;text-align:right;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>DATE</b></td>
                        <td  colspan="2" style="font-size:10px;text-align:right;border-top:0px;border-right:0px;border-left:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;"><b>: </b>{{ $export->invoice_date }}</td>
                    </tr>

                    <tr>
                        <td style="font-size:10px;text-align:left;border-left:0px;border-left:0px;border-right:0px;padding: 5px;text-transform:uppercase;border:1px solid black;border-right:1px solid white;"><b>EXP NO.</b></td>
                        <td colspan="2" style="font-size:10px;text-align:left;border-left:0px;border-right:0px;padding: 5px;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>: </b>{{ $export->exp_no }}</td>
                        <td style="font-size:10px;text-align:right;border-left:0px;border-right:0px;padding: 5px;text-transform:uppercase;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>DATE</b></td>
                        <td colspan="2" style="font-size:10px;text-align:right;border-right:0px;border-right:0px;border-left:0px;padding: 5px;border:1px solid black;border-left:1px solid white;"><b>: </b>{{ $export->exp_date }}</td>
                    </tr>
                    <tr>
                        <td style="font-size:10px;text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-right:1px solid white;"><b>{{ $export->lc_contract_type === 'Contract' ? 'CONTRACT' : 'L/C' }} NO.</b></td>
                        <td colspan="2" style="font-size:10px;text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>: </b>{{ $export->lc_contract_no }}</td>
                        <td style="font-size:10px;text-align:right;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>DATE</b></td>
                        <td colspan="2" style="font-size:10px;text-align:right;border-bottom:0px;border-right:0px;border-left:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;"><b>: </b>{{ $export->contract_issue_date }}</td>
                    </tr>
                    <tr>
                        <td colspan="5" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;border:1px solid black;">
                            <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform:uppercase;">NEGOTIATING BANK:</b></p>
                            <p style="font-size:10px;margin:0;"> {{  strtoupper($export->negotiating_bank) }}</p>
                            <p style="font-size:10px;margin:0;">{{ strtoupper($export->lc_bank_branch_address) }}</p>
                            <p style="font-size:10px;margin:0;"> {{ strtoupper($export->lc_bank_branch_name) }}</p>

                        </td>
                        <td colspan="5" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;border:1px solid black;">
                            <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform:uppercase;">ULTIMATE CONSIGNEE / BUYER:</b></p>
                            <p style="font-size:10px;margin:0;"> <b>JC PENNEY PURCHASING LLC <br> 6501 LEGACY DRIVE.<br>PLANO, TX, U.S.A. 75024-3698</b></p>

                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;padding: 5px;border:1px solid black;">
                            <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">FOR ACCOUNT AND RISK OF:</b></p>
                            <p style="font-size:10px;margin:0;">GREAT SYNERGY LIMITED <br>UNIT D, 8/F, MORRISON PLAZA, 9 <br>MORRISON HILL ROAD, WANCHAI, HONG KONG</p>
                        </td>
                        <td colspan="5" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;padding: 5px;border:1px solid black;">
                            <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">DELIVERY TO PARTY:</b></p>
                            <p style="font-size:10px;margin:0;">
                                {!! str_replace('&','&amp;' ,$export->np_address) !!}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3" style="font-size:10px;text-align:left;border:1px solid black;"><b>Country of Origin : Bangladesh</b></td>
                        <td colspan="2" style="font-size:10px;text-align:left;border:1px solid black;"><b>Port of Loading : {{ $export->port_of_loading }}</b></td>
                        <td colspan="3" style="font-size:10px;text-align:left;border:1px solid black;"><b>Shipment Mode : {{ str_replace(['/Ship','Land/'],['',''],$export->shipping_mode_name) ?? '' }}</b></td>
                        <td colspan="2" style="font-size:10px;text-align:left;border:1px solid black;"><b>Inco Term : {{ $export->incoterm }}</b></td>
                    </tr>
                    <tr>
                        <td colspan="3" style="font-size:10px;text-align:left;border:1px solid black;"><b>Final Destination : {{ $export->destination }}</b></td>
                        <td colspan="2" style="font-size:10px;text-align:left;border:1px solid black;"><b>Port Of Discharge : {{ $export->port_name }}</b></td>
                        <td colspan="3" style="font-size:10px;text-align:left;border:1px solid black;"><b>Feeder VSL : {{ $export->feeder_vessel }} {{$export->feeder_voyage_no}}</b></td>
                        <td colspan="2" style="font-size:10px;text-align:left;border:1px solid black;"><b>Sailing On/Or About : {{ $export->vessel_sail }}</b></td>
                    </tr>
                    <tr>
                        <td colspan="5" style="font-size:10px;text-align:left;border:1px solid black;"><b>As Per Contract : {{$export->buyer_contract}}</b></td>
                        <td colspan="5" style="font-size:10px;text-align:left;border:1px solid black;"><b>Payment : T.T PAYMENT</b></td>
                    </tr>
                    <tr>
                        <td style="font-size:10px;text-align:center;border:1px solid black;"><b>PO NO.</b></td>
                        <td style="font-size:10px;text-align:center;border:1px solid black;"><b>STYLE NO</b></td>
                        <td style="font-size:10px;text-align:center;border:1px solid black;"><b>LOT NO</b></td>
                        <td style="font-size:10px;text-align:center;border:1px solid black;"><b>DESCRIPTION OF GOODS</b></td>
                        <td style="font-size:10px;text-align:center;border:1px solid black;"><b>FABRIC COMPOSITION</b></td>
                        <td style="font-size:10px;text-align:center;border:1px solid black;"><b>HS CODE</b></td>
                        <td style="font-size:10px;text-align:center;border:1px solid black;"><b>CARTON QTY</b></td>
                        <td style="font-size:10px;text-align:center;border:1px solid black;"><b>QUNATITY <br>(PCS)</b></td>
                        <td style="font-size:10px;text-align:center;border:1px solid black;"><b>UNIT PRICE <br> FOB/PC </b></td>
                        <td style="font-size:10px;text-align:center;border:1px solid black;"><b>AMOUNT <br> FOB {{ $export->currency_name }} </b></td>
                    </tr>
                    @if(!$export->po_info->isEmpty())
                        @foreach ($export->po_info as $po)
                        <tr>
                            <td style="font-size:10px;text-align:center;border:1px solid black;" class="pt-6">{{ $po->po_no }}</td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;" class="pt-6">{{$po->stl_no}}</td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;" class="pt-6">{{$po->lot_no}}</td>
                            <td style="font-size:10px;text-align:left;border:1px solid black;" class="pt-6">{{ str_replace('&','&amp;' ,$po->garment_description) }}</td>
                            <td style="font-size:10px;text-align:left;border:1px solid black;" class="pt-6">{{ str_replace('&','&amp;' ,$po->fabric_description) }}</td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;" class="pt-6">{{ $po->hs_code }}</td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;" class="pt-6">{{ (int) $po->carton_qty }}</td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;" class="pt-6">{{ (int) $po->inv_qty }}</td>
                            <td style="font-size:10px;text-align:right;border:1px solid black;" class="pt-6">{{ $export->currency_symbol }} {{ number_format($po->unit_price,2,'.',',') }}</td>
                            <td style="font-size:10px;text-align:right;border:1px solid black;" class="pt-6">{{ $export->currency_symbol }} {{ number_format($po->value,2,'.',',') }}</td>
                        </tr>
                        @endforeach
                    @endif
                    <tr>
                        <td style="font-size:10px;text-align:right;border:1px solid black;"  colspan="6"><b>TOTAL</b></td>
                        <td style="font-size:10px;text-align:center;border:1px solid black;"><b>{{ (int) $export->total_ctn_qty }}</b></td>
                        <td style="font-size:10px;text-align:center;border:1px solid black;"><b>{{ (int) $export->total_invoice_qty }}</b></td>
                        <td style="font-size:10px;border:1px solid black;"></td>
                        <td style="font-size:10px;text-align:right;border:1px solid black;"><b>{{ $export->currency_symbol }} {{ number_format($export->total_invoice_value,2,'.',',') }}</b></td>
                    </tr>
                    <tr>
                        <td colspan="10" style="font-size:10px;text-transform:uppercase;text-align:center;border:1px solid black;">
                            <b>INVOICE VALUE IN WORDS: {{ strtoupper($export->total_invoice_value_in_words) }} ONLY</b>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2" style="font-size:10px;border:1px solid black;border-bottom:1px solid white;border-right:1px solid white;"><b>TOTAL GROSS WEIGHT</b></td>
                        <td colspan="8" style="font-size:10px;border:1px solid black;border-bottom:1px solid white;border-left:1px solid white;"><b>: </b>{{ number_format($export->total_gross_weight,2,'.',',') }} KGS</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;border-right:1px solid white;"><b>TOTAL NET WEIGHT</b></td>
                        <td colspan="8" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;border-left:1px solid white;"><b>: </b>{{ number_format($export->total_net_weight,2,'.',',') }} KGS</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;border-right:1px solid white;"><b>TOTAL CBM</b></td>
                        <td colspan="8" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;border-left:1px solid white;"><b>: </b>{{ number_format($export->total_cbm,2,'.',',') }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-right:1px solid white;padding-bottom:5px;"><b>CARTON MEASUREMENT</b></td>
                        <td colspan="8" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-left:1px solid white;padding-bottom:5px;"><b>: </b>{{ $export->carton_measurement }}</td>
                    </tr>

                    @if($export->decleration == true)
                    <tr>
                        <td colspan="10" style="border:1px solid white;border-top:1px solid black;text-align:justify;padding:5px 5px 15px 5px; ">
                            @if ($export->hr_unit_id == 1)
                                <b>DECLARATION :</b><br>
                                The Exporter "MBM GARMENTS LTD." having the REX number "{{ $export->decleration_data->rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union
                                and that the origin criterion in "W" HS CODE {{ $export->hs_code }}
                            @elseif ($export->hr_unit_id == 2)
                                <b>DECLARATION :</b><br>
                                The Exporter "Cutting Edge Industries Ltd." having the REX number "{{ $export->decleration_data->rex_no }}" dt. {{ $export->decleration_data->rex_date }} of the products covered by
                                this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according
                                to the rules of origin of the Generalized System of Preferences of European Union and that the origin criterion in "W" HS CODE {{ $export->hs_code }}
                            @elseif ($export->hr_unit_id == 3)
                                <b>DECLARATION :</b><br>
                                The Exporter "ABSOLUTE QUALITY WEAR LTD." having the REX number "{{ $export->decleration_data->rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union and that
                                the origin criterion in "W" HS CODE {{ $export->hs_code }}
                            @endif

                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        @else
            @if($export->mr_buyer_b_id == 47 && $export->size_group_status == 1)
                <table class="table table-borderless">
                    <tbody>
                        <tr> <td style="text-transform:uppercase;text-align:center;padding-top:0;margin-top:0;border:1px solid white;font-size:18px;" colspan="10"><b>{{strtoupper($export->hr_unit_name)}}</b></td></tr>
                        <tr> <td style="text-transform:uppercase;text-align:center;padding-top:0;margin-top:0;border:1px solid white;font-size:10px;" colspan="10"><b>{{ strtoupper($export->hr_unit_address) }}</b></td></tr>
                        <tr> <td style="text-transform:uppercase;text-align:center;padding-top:0;margin-top:0;border:1px solid white;font-size:10px;" colspan="10"><b>{{ strtoupper($export->hr_unit_telephone) }}</b></td></tr>
                        <tr> <td style="text-transform:uppercase;text-align:center;padding-top:0;margin-top:0;border:1px solid white;font-size:14px;" colspan="10"><b>COMMERCIAL INVOICE</b></td></tr>
                        <tr><td colspan="10" style="border:1px solid white;"></td></tr>
                        <tr>
                            <td colspan="5" rowspan="3" style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;border:1px solid black;font-size:10px;">
                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;text-transform:uppercase;">SHIPPER/EXPORTER:</b></p>
                                <p style="margin:0;">
                                    {{ strtoupper($export->hr_unit_name) }}<br>
                                    {{ strtoupper($export->hr_unit_address) }}<br>
                                    {{ strtoupper($export->hr_unit_telephone) }}
                                </p>
                            </td>
                            <td style="font-size:10px;text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-right:1px solid white;"><b>INVOICE NO.</b></td>
                            <td colspan="2" style="font-size:10px;text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>: </b> {{ $export->invoice_no }}</td>
                            <td style="font-size:10px;text-align:right;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>DATE</b></td>
                            <td style="font-size:10px;text-align:right;border-top:0px;border-right:0px;border-left:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;"><b>: </b>{{ $export->invoice_date }}</td>
                        </tr>

                        <tr>
                            <td style="font-size:10px;text-align:left;border-left:0px;border-left:0px;border-right:0px;padding: 5px;text-transform:uppercase;border:1px solid black;border-right:1px solid white;"><b>EXP NO.</b></td>
                            <td colspan="2" style="font-size:10px;text-align:left;border-left:0px;border-right:0px;padding: 5px;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>: </b>{{ $export->exp_no }}</td>
                            <td style="font-size:10px;text-align:right;border-left:0px;border-right:0px;padding: 5px;text-transform:uppercase;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>DATE</b></td>
                            <td style="font-size:10px;text-align:right;border-right:0px;border-right:0px;border-left:0px;padding: 5px;border:1px solid black;border-left:1px solid white;"><b>: </b>{{ $export->exp_date }}</td>
                        </tr>
                        <tr>
                            <td style="font-size:10px;text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-right:1px solid white;"><b>{{ $export->lc_contract_type === 'Contract' ? 'CONTRACT' : 'L/C' }} NO.</b></td>
                            <td colspan="2" style="font-size:10px;text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>: </b>{{ $export->lc_contract_no }}</td>
                            <td style="font-size:10px;text-align:right;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>DATE</b></td>
                            <td style="font-size:10px;text-align:right;border-bottom:0px;border-right:0px;border-left:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;"><b>: </b>{{ $export->contract_issue_date }}</td>
                        </tr>
                        <tr>
                            <td colspan="5" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;border:1px solid black;">
                                <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform:uppercase;">NEGOTIATING BANK:</b></p>
                                <p style="font-size:10px;margin:0;"> {{  strtoupper($export->negotiating_bank) }}</p>
                                <p style="font-size:10px;margin:0;">{{ strtoupper($export->lc_bank_branch_address) }}</p>
                                <p style="font-size:10px;margin:0;"> {{ strtoupper($export->lc_bank_branch_name) }}</p>

                            </td>
                            <td colspan="5" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;border:1px solid black;">
                                <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform:uppercase;">{{ $export->lc_contract_type === 'Contract' ? 'CONTRACT' : 'L/C' }} ISSUING BANK:</b></p>
                                <p style="font-size:10px;margin:0;"> {{ strtoupper($export->lc_issue_bank) }}</p>
                                <p style="font-size:10px;margin:0;">{{ strtoupper($export->buyer_bank_branch_address) }}</p>
                                <p style="font-size:10px;margin:0;"> {{ strtoupper($export->buyer_bank_branch_name) }}</p>

                            </td>
                        </tr>

                        <tr>
                            <td colspan="5" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;padding: 5px;border:1px solid black;">
                                <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">APPLICANT:</b></p>
                                <p style="font-size:10px;margin:0;">{{ strtoupper($export->b_name) }} {{ 'HENNES & MAURITZ GBC AB' }}</p>
                                <p style="font-size:10px;margin:0;"> {{ strtoupper($export->address) }} {{ strtoupper($export->city) }}, {{ strtoupper($export->cnt_name) }}</p>
                            </td>
                            <td colspan="5" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;padding: 5px;border:1px solid black;">
                                <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">CONSIGNEE:</b></p>
                                <p style="font-size:10px;margin:0;">
                                    {!! str_replace('&','&amp;' ,$export->np_address) !!}
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2" style="font-size:10px;text-align:left;border:1px solid black;"><b>Country of Origin : Bangladesh</b></td>
                            <td colspan="3" style="font-size:10px;text-align:left;border:1px solid black;"><b>Port of Loading : {{ $export->port_of_loading }}</b></td>
                            <td colspan="3" style="font-size:10px;text-align:left;border:1px solid black;"><b>Shipment Mode : {{ str_replace(['/Ship','Land/'],['',''],$export->shipping_mode_name) ?? '' }}</b></td>
                            <td colspan="2" style="font-size:10px;text-align:left;border:1px solid black;"><b>Inco Term : {{ $export->incoterm }}</b></td>
                        </tr>
                        <tr>
                            <td colspan="2" style="font-size:10px;text-align:left;border:1px solid black;"><b>Final Destination : {{ $export->destination }}</b></td>
                            <td colspan="3" style="font-size:10px;text-align:left;border:1px solid black;"><b>Port Of Discharge : {{ $export->port_name }}</b></td>
                            <td colspan="3" style="font-size:10px;text-align:left;border:1px solid black;"><b>Feeder VSL : {{ $export->feeder_vessel }} {{$export->feeder_voyage_no}}</b></td>
                            <td colspan="2" style="font-size:10px;text-align:left;border:1px solid black;"><b>Sailing On/Or About : {{ $export->vessel_sail }}</b></td>
                        </tr>

                        <tr>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>PO NO.</b></td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>DESCRIPTION OF GOODS</b></td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>FABRICATION</b></td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>HS CODE</b></td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>CARTON QTY</b></td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>DOZ QTY</b></td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"></td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>QUNATITY <br>(PCS)</b></td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>UNIT PRICE <br> FOB/PC </b></td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>AMOUNT <br> FOB {{ $export->currency_name }} </b></td>
                        </tr>
                        @if(!$export->po_info->isEmpty())
                            @php $alphabets = ['A','B','C','D','E','F','G','H','I']; @endphp
                            @foreach ($export->po_info as $po)
                                <tr>
                                    <td rowspan="{{ count($po->size_group) }}" style="font-size:10px;text-align:center;border:1px solid black;" class="pt-6">{{ $po->po_no }}</td>
                                    <td rowspan="{{ count($po->size_group) }}" style="font-size:10px;text-align:left;border:1px solid black;" class="pt-6">{{ $po->garment_description }}</td>
                                    <td rowspan="{{ count($po->size_group) }}" style="font-size:10px;text-align:left;border:1px solid black;" class="pt-6">{{ $po->fabric_description }}</td>
                                    <td rowspan="{{ count($po->size_group) }}" style="font-size:10px;text-align:center;border:1px solid black;" class="pt-6">{{ $po->hs_code }}</td>
                                    <td rowspan="{{ count($po->size_group) }}" style="font-size:10px;text-align:center;border:1px solid black;" class="pt-6">{{ (int) $po->carton_qty }}</td>
                                    <td rowspan="{{ count($po->size_group) }}" style="font-size:10px;text-align:center;border:1px solid black;" class="pt-6">{{ number_format($po->size_total_qty/12,2,'.','') }}</td>
                                    @foreach ($po->size_group as $key => $item)
                                        @if ($key == 0)
                                        <td style="font-size:10px;text-align:left;border:1px solid black;" class="pt-6">({{ $alphabets[$key] }}) {{ $item->group_name }}</td>
                                        <td style="font-size:10px;text-align:center;border:1px solid black;" class="pt-6">{{ (int) $item->size }}</td>
                                        <td style="font-size:10px;text-align:right;border:1px solid black;" class="pt-6">{{ $export->currency_symbol }} {{ number_format($po->unit_price,2,'.',',') }}</td>
                                        <td style="font-size:10px;text-align:right;border:1px solid black;" class="pt-6">{{ $export->currency_symbol }} {{ number_format($item->size  * $po->unit_price,2,'.',',') }}</td>
                                        @endif
                                    @endforeach

                                </tr>
                                @foreach ($po->size_group as $key => $item)
                                        @if ($key != 0)
                                            <tr>
                                                <td style="font-size:10px;text-align:left;border:1px solid black;" class="pt-6">({{ $alphabets[$key] }}) {{ $item->group_name }}</td>
                                                <td style="font-size:10px;text-align:center;border:1px solid black;" class="pt-6">{{ (int) $item->size }}</td>
                                                <td style="font-size:10px;text-align:right;border:1px solid black;" class="pt-6">{{ $export->currency_symbol }} {{ number_format($po->unit_price,2,'.',',') }}</td>
                                                <td style="font-size:10px;text-align:right;border:1px solid black;" class="pt-6">{{ $export->currency_symbol }} {{ number_format($item->size  * $po->unit_price,2,'.',',') }}</td>
                                            </tr>
                                        @endif
                                @endforeach
                            @endforeach
                        @endif
                        <tr>
                            <td style="font-size:10px;text-align:right;border:1px solid black;"  colspan="4"><b>TOTAL</b></td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>{{ (int) $export->total_ctn_qty }}</b></td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>{{ number_format($export->total_size_dzn_qty,2,'.','') }}</b></td>
                            <td style="font-size:10px;border:1px solid black;"></td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>{{ (int) $export->total_size_qty }}</b></td>
                            <td style="font-size:10px;border:1px solid black;"></td>
                            <td style="font-size:10px;text-align:right;border:1px solid black;"><b>{{ $export->currency_symbol }} {{ number_format($export->total_invoice_value,2,'.',',') }}</b></td>
                        </tr>
                        <tr>
                            <td colspan="10" style="font-size:10px;text-transform:uppercase;text-align:center;border:1px solid black;font-weight:bold;">
                                INVOICE VALUE IN WORDS: {{ strtoupper($export->total_invoice_value_in_words) }}
                            </td>
                        </tr>



                        <tr>
                            <td colspan="2" style="font-size:10px;border:1px solid black;border-bottom:1px solid white;border-right:1px solid white;"><b>TOTAL GROSS WEIGHT</b></td>
                            <td colspan="8" style="font-size:10px;border:1px solid black;border-bottom:1px solid white;border-left:1px solid white;"><b>: </b>{{ number_format($export->total_gross_weight,2,'.',',') }} KGS</td>
                        </tr>
                        <tr>
                            <td colspan="2" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;border-right:1px solid white;"><b>TOTAL NET WEIGHT</b></td>
                            <td colspan="8" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;border-left:1px solid white;"><b>: </b>{{ number_format($export->total_net_weight,2,'.',',') }} KGS</td>
                        </tr>
                        <tr>
                            <td colspan="2" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;border-right:1px solid white;"><b>TOTAL CBM</b></td>
                            <td colspan="8" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;border-left:1px solid white;"><b>: </b>{{ number_format($export->total_cbm,2,'.',',') }}</td>
                        </tr>
                        <tr>
                            <td colspan="2" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-right:1px solid white;padding-bottom:5px;"><b>CARTON MEASUREMENT</b></td>
                            <td colspan="8" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-left:1px solid white;padding-bottom:5px;"><b>: </b>{{ $export->carton_measurement }}</td>
                        </tr>


                        <tr>
                            <td colspan="10" style="font-size:10px;border:1px solid black;border-bottom:1px solid white;">
                                <p style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;"><b>SHIPPING MARKS</b></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="10" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p>VIA HAMBURG IN TRANSIT</p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="10" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p><b>To :</b> {{ $export->dc_code }}</p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="10" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;"></td>
                        </tr>
                        <tr>
                            <td colspan="10" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p style="font-size:10px;margin-top:5px;margin-bottom:10px;"><b>ORDER NO.</b> {{ $export->order_code }}</p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="10" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;"></td>
                        </tr>
                        <tr>
                            <td colspan="10" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p><b>COLOR:</b> </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="10" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p><b>SIZE:</b> </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="10" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p><b>TOTAL PCS IN CTN:</b> </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="10" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p><b>TOTAL NO OF CTNS:</b> </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="10" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p><b>CTN NO.:</b> </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="10" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;"></td>
                        </tr>
                        <tr>
                            <td colspan="10" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p style="font-size:10px;margin-top:10px;"><b>COUNTRY OF MANUFACTURER:</b> </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="10" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p><b>COUNTRY OF ORIGIN:</b> </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="10" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p><b>TOTAL NET WEIGHT:</b> </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="10" style="font-size:10px;border:1px solid black;border-top:1px solid white;">
                                <p><b>TOTAL GROSS WEIGHT:</b> </p>
                            </td>
                        </tr>
                        @if($export->decleration == true)
                        <tr>
                            <td colspan="10" style="border:1px solid white;border-top:1px solid black;text-align:justify;padding:5px 5px 15px 5px; ">
                                @if ($export->hr_unit_id == 1)
                                    <b>DECLARATION :</b><br>
                                    The Exporter "MBM GARMENTS LTD." having the REX number "{{ $export->decleration_data->rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                    indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union
                                    and that the origin criterion in "W" HS CODE {{ $export->hs_code }}
                                @elseif ($export->hr_unit_id == 2)
                                    <b>DECLARATION :</b><br>
                                    The Exporter "Cutting Edge Industries Ltd." having the REX number "{{ $export->decleration_data->rex_no }}" dt. {{ $export->decleration_data->rex_date }} of the products covered by
                                    this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according
                                    to the rules of origin of the Generalized System of Preferences of European Union and that the origin criterion in "W" HS CODE {{ $export->hs_code }}
                                @elseif ($export->hr_unit_id == 3)
                                    <b>DECLARATION :</b><br>
                                    The Exporter "ABSOLUTE QUALITY WEAR LTD." having the REX number "{{ $export->decleration_data->rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                    indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union and that
                                    the origin criterion in "W" HS CODE {{ $export->hs_code }}
                                @endif

                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            @else
                <table class="table table-borderless">
                    <tbody>
                        <tr> <td style="text-transform:uppercase;text-align:center;padding-top:0;margin-top:0;border:1px solid white;font-size:18px;" colspan="9"><b>{{strtoupper($export->hr_unit_name)}}</b></td></tr>
                        <tr> <td style="text-transform:uppercase;text-align:center;padding-top:0;margin-top:0;border:1px solid white;font-size:10px;" colspan="9"><b>{{ strtoupper($export->hr_unit_address) }}</b></td></tr>
                        <tr> <td style="text-transform:uppercase;text-align:center;padding-top:0;margin-top:0;border:1px solid white;font-size:10px;" colspan="9"><b>{{ strtoupper($export->hr_unit_telephone) }}</b></td></tr>
                        <tr> <td style="text-transform:uppercase;text-align:center;padding-top:0;margin-top:0;border:1px solid white;font-size:14px;" colspan="9"><b>COMMERCIAL INVOICE</b></td></tr>
                        <tr><td colspan="9" style="border:1px solid white;"></td></tr>
                        <tr>
                            <td colspan="3" rowspan="3" style="font-size:10px;text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;border:1px solid black;">
                                <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;text-transform:uppercase;">SHIPPER/EXPORTER:</b></p>
                                <p style="font-size:10px;margin:0;">
                                    {{ strtoupper($export->hr_unit_name) }}<br>
                                    {{ strtoupper($export->hr_unit_address) }}
                                </p>
                            </td>
                            <td style="font-size:10px;text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-right:1px solid white;"><b>INVOICE NO.</b></td>
                            <td colspan="2" style="font-size:10px;text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>: </b> {{ $export->invoice_no }}</td>
                            <td style="font-size:10px;text-align:right;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>DATE</b></td>
                            <td  colspan="2" style="font-size:10px;text-align:right;border-top:0px;border-right:0px;border-left:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;"><b>: </b>{{ $export->invoice_date }}</td>
                        </tr>

                        <tr>
                            <td style="font-size:10px;text-align:left;border-left:0px;border-left:0px;border-right:0px;padding: 5px;text-transform:uppercase;border:1px solid black;border-right:1px solid white;"><b>EXP NO.</b></td>
                            <td colspan="2" style="font-size:10px;text-align:left;border-left:0px;border-right:0px;padding: 5px;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>: </b>{{ $export->exp_no }}</td>
                            <td style="font-size:10px;text-align:right;border-left:0px;border-right:0px;padding: 5px;text-transform:uppercase;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>DATE</b></td>
                            <td colspan="2" style="font-size:10px;text-align:right;border-right:0px;border-right:0px;border-left:0px;padding: 5px;border:1px solid black;border-left:1px solid white;"><b>: </b>{{ $export->exp_date }}</td>
                        </tr>
                        <tr>
                            <td style="font-size:10px;text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-right:1px solid white;"><b>{{ $export->lc_contract_type === 'Contract' ? 'CONTRACT' : 'L/C' }} NO.</b></td>
                            <td colspan="2" style="font-size:10px;text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>: </b>{{ $export->lc_contract_no }}</td>
                            <td style="font-size:10px;text-align:right;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;text-transform:uppercase;border:1px solid black;border-left:1px solid white;border-right:1px solid white;"><b>DATE</b></td>
                            <td colspan="2" style="font-size:10px;text-align:right;border-bottom:0px;border-right:0px;border-left:0px;padding: 0 5px;border:1px solid black;border-left:1px solid white;"><b>: </b>{{ $export->contract_issue_date }}</td>
                        </tr>
                        @if ($export->mr_buyer_b_id == 44)
                        <tr>
                            <td colspan="4" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;border:1px solid black;">
                                <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform:uppercase;">NEGOTIATING BANK:</b></p>
                                <p style="font-size:10px;margin:0;"> {{  strtoupper($export->negotiating_bank) }}</p>
                                <p style="font-size:10px;margin:0;">{{ strtoupper($export->lc_bank_branch_address) }}</p>
                                <p style="font-size:10px;margin:0;"> {{ strtoupper($export->lc_bank_branch_name) }}</p>

                            </td>
                            <td colspan="5" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;border:1px solid black;">
                                <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform:uppercase;">ULTIMATE CONSIGNEE / BUYER:</b></p>
                                <p style="font-size:10px;margin:0;"> <b>JC PENNEY PURCHASING LLC <br> 6501 LEGACY DRIVE.<br>PLANO, TX, U.S.A. 75024-3698</b></p>

                            </td>
                        </tr>
                        @else
                        <tr>
                            <td colspan="4" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;border:1px solid black;">
                                <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform:uppercase;">NEGOTIATING BANK:</b></p>
                                <p style="font-size:10px;margin:0;"> {{  strtoupper($export->negotiating_bank) }}</p>
                                <p style="font-size:10px;margin:0;">{{ strtoupper($export->lc_bank_branch_address) }}</p>
                                <p style="font-size:10px;margin:0;"> {{ strtoupper($export->lc_bank_branch_name) }}</p>

                            </td>
                            <td colspan="5" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;border:1px solid black;">
                                <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform:uppercase;">{{ $export->lc_contract_type === 'Contract' ? 'CONTRACT' : 'L/C' }} ISSUING BANK:</b></p>
                                <p style="font-size:10px;margin:0;"> {{ strtoupper($export->lc_issue_bank) }}</p>
                                <p style="font-size:10px;margin:0;">{{ strtoupper($export->buyer_bank_branch_address) }}</p>
                                <p style="font-size:10px;margin:0;"> {{ strtoupper($export->buyer_bank_branch_name) }}</p>

                            </td>
                        </tr>
                        @endif



                        @if ($export->mr_buyer_b_id == 47)

                        <tr>
                            <td colspan="4" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;padding: 5px;border:1px solid black;">
                                <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">APPLICANT:</b></p>
                                <p style="font-size:10px;margin:0;">{{ strtoupper($export->b_name) }} {{ 'HENNES & MAURITZ GBC AB' }}</p>
                                <p style="font-size:10px;margin:0;"> {{ strtoupper(str_replace('&','&amp;' ,$export->address)) }} {{ strtoupper($export->city) }}, {{ strtoupper($export->cnt_name) }}</p>
                            </td>
                            <td colspan="5" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;padding: 5px;border:1px solid black;">
                                <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">CONSIGNEE:</b></p>
                                <p style="font-size:10px;margin:0;">
                                    {!! str_replace('&','&amp;' ,$export->np_address) !!}
                                </p>
                            </td>
                        </tr>
                        @elseif ($export->mr_buyer_b_id == 44)
                        <tr>
                            <td colspan="4" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;padding: 5px;border:1px solid black;">
                                <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">FOR ACCOUNT AND RISK OF:</b></p>
                                <p style="font-size:10px;margin:0;">GREAT SYNERGY LIMITED <br>UNIT D, 8/F, MORRISON PLAZA, 9 <br>MORRISON HILL ROAD, WANCHAI, HONG KONG</p>
                            </td>
                            <td colspan="5" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;padding: 5px;border:1px solid black;">
                                <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">DELIVERY TO PARTY:</b></p>
                                <p style="font-size:10px;margin:0;">
                                    {!! str_replace('&','&amp;' ,$export->np_address) !!}
                                </p>
                            </td>
                        </tr>
                        @else
                            @if(!$export->delivery_address && count($export->notify_party_contacts) == 0)
                                <tr>
                                    <td colspan="4" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;padding: 5px;border:1px solid black;">
                                        <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ $export->mr_buyer_b_id == 68 ? 'APPLICANT ADDRESS' : strtoupper('For Account And Risk Of') }}:</b></p>
                                        <p style="font-size:10px;margin:0;">
                                            {!! str_replace('&','&amp;',$export->address) !!}
                                        </p>
                                    </td>
                                    <td colspan="5" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;padding: 5px;border:1px solid black;">
                                        <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ strtoupper('Notify Party') }}:</b></p>
                                        <p style="font-size:10px;margin:0;">
                                            {!! str_replace('&','&amp;' ,$export->np_address) !!}
                                        </p>
                                    </td>
                                </tr>
                            @endif

                            @if($export->delivery_address && count($export->notify_party_contacts) > 0)
                                <tr>
                                    <td colspan="4" style="font-size:10px;border:1px solid black;">
                                        <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ $export->mr_buyer_b_id == 68 ? 'APPLICANT ADDRESS' : strtoupper('For Account And Risk Of') }}:</b></p>
                                        <p style="font-size:10px;margin:0;">
                                            {!! str_replace('&','&amp;',$export->address) !!}
                                        </p>
                                    </td>
                                    <td  colspan="5" style="font-size:10px;border:1px solid black;">
                                        @foreach ($export->notify_party_contacts as $key => $party)
                                        <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ strtoupper('Also Notify Party') }} {{ collect($export->notify_party_contacts)->count() > 1 ? $key+1 : '' }}:</b></p>
                                        <p style="font-size:10px;margin:0;margin-bottom:5px;">
                                            {!! str_replace('&','&amp;' ,$party->address) !!}
                                        </p>
                                        @endforeach
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="4" style="font-size:10px;border:1px solid black;">
                                        <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ strtoupper('Notify Party') }}:</b></p>
                                        <p style="font-size:10px;margin:0;">
                                            {!! str_replace('&','&amp;' ,$export->np_address) !!}
                                        </p>
                                    </td>
                                    <td  colspan="5" style="font-size:10px;border:1px solid black;">
                                        <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ strtoupper('Delivery Address') }}:</b></p>
                                        <p style="font-size:10px;margin:0;">
                                            {!! str_replace('&','&amp;' ,$export->delivery_address) !!}
                                        </p>
                                    </td>
                                </tr>
                            @endif

                            @if($export->delivery_address && count($export->notify_party_contacts) === 0)
                                <tr>
                                    <td colspan="3" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                        <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ $export->mr_buyer_b_id == 68 ? 'APPLICANT ADDRESS' : strtoupper('For Account And Risk Of') }}:</b></p>
                                        <p style="font-size:10px;margin:0;margin-bottom:10px;">
                                            {!! str_replace('&','&amp;' ,$export->address) !!}
                                        </p>
                                    </td>
                                    <td colspan="3" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                        <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                                        <p style="font-size:10px;margin:0;">
                                            {!! str_replace('&','&amp;' ,$export->np_address) !!}
                                        </p>

                                    </td>
                                    <td colspan="3" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                        <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Delivery Address:</b></p>
                                        <p style="font-size:10px;margin:0;">
                                            {!! str_replace('&','&amp;' ,$export->delivery_address) !!}<br>
                                        </p>
                                    </td>
                                </tr>
                            @endif

                            @if(!$export->delivery_address && count($export->notify_party_contacts) > 0)
                                <tr>
                                    <td colspan="3" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                        <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ $export->mr_buyer_b_id == 68 ? 'APPLICANT ADDRESS' : strtoupper('For Account And Risk Of') }}:</b></p>
                                        <p style="font-size:10px;margin:0;margin-bottom:10px;">
                                            {!! str_replace('&','&amp;' ,$export->address) !!}
                                        </p>
                                    </td>
                                    <td colspan="3" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                        <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify Party:</b></p>
                                        <p style="font-size:10px;margin:0;"> {!! str_replace('&','&amp;' ,$export->np_address) !!}</p>
                                    </td>
                                    <td colspan="3" style="font-size:10px;text-transform:uppercase;vertical-align:top !important;padding: 5px;">
                                        @if(!$export->notify_party_contacts->isEmpty())
                                            @foreach ($export->notify_party_contacts as $key => $party)
                                            <p style="font-size:10px;margin:0;margin-bottom:2px;"><b style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Also Notify Party {{ $key+1 }}:</b></p>
                                            <p style="font-size:10px;margin:0;margin-bottom:5px;">
                                                {!! str_replace('&','&amp;' ,$party->address) !!}
                                            </p>
                                            @endforeach
                                        @endif
                                    </td>
                                </tr>
                            @endif
                        @endif

                        <tr>
                            <td colspan="2" style="font-size:10px;text-align:left;border:1px solid black;"><b>Country of Origin : Bangladesh</b></td>
                            <td colspan="2" style="font-size:10px;text-align:left;border:1px solid black;"><b>Port of Loading : {{ $export->port_of_loading }}</b></td>
                            <td colspan="3" style="font-size:10px;text-align:left;border:1px solid black;"><b>Shipment Mode : {{ str_replace(['/Ship','Land/'],['',''],$export->shipping_mode_name) ?? '' }}</b></td>
                            <td colspan="2" style="font-size:10px;text-align:left;border:1px solid black;"><b>Inco Term : {{ $export->incoterm }}</b></td>
                        </tr>
                        <tr>
                            <td colspan="2" style="font-size:10px;text-align:left;border:1px solid black;"><b>Final Destination : {{ $export->destination }}</b></td>
                            <td colspan="2" style="font-size:10px;text-align:left;border:1px solid black;"><b>Port Of Discharge : {{ $export->port_name }}</b></td>
                            <td colspan="3" style="font-size:10px;text-align:left;border:1px solid black;"><b>Feeder VSL : {{ $export->feeder_vessel }} {{$export->feeder_voyage_no}}</b></td>
                            <td colspan="2" style="font-size:10px;text-align:left;border:1px solid black;"><b>Sailing On/Or About : {{ $export->vessel_sail }}</b></td>
                        </tr>
                        @if ($export->mr_buyer_b_id == 44)
                        <tr>
                            <td colspan="9" style="font-size:10px;text-align:left;border:1px solid black;"><b>Payment : T.T PAYMENT</b></td>
                        </tr>
                        @endif

                        <tr>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>PO NO.</b></td>
                            @if($export->mr_buyer_b_id != 47)<td style="font-size:10px;text-align:center;border:1px solid black;"><b>{{ $export->mr_buyer_b_id == 68 ? 'MATERIAL' : 'STYLE NO' }}</b></td>@endif
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>DESCRIPTION OF GOODS</b></td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>{{ $export->mr_buyer_b_id == 47 ? 'FABRICATION' : 'FABRIC COMPOSITION'}}</b></td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>HS CODE</b></td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>CARTON QTY</b></td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>QUNATITY <br>(PCS)</b></td>
                            @if($export->mr_buyer_b_id == 47)<td style="font-size:10px;text-align:center;border:1px solid black;"><b>DOZ QTY</b></td>@endif
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>UNIT PRICE <br> FOB/PC </b></td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>AMOUNT <br> FOB {{ $export->currency_name }} </b></td>
                        </tr>
                        @if(!$export->po_info->isEmpty())
                            @foreach ($export->po_info as $po)
                            <tr>
                                <td style="font-size:10px;text-align:center;border:1px solid black;" class="pt-6">{{ $po->po_no }}</td>
                                @if($export->mr_buyer_b_id != 47)<td style="font-size:10px;text-align:center;border:1px solid black;" class="pt-6">{{ $export->mr_buyer_b_id == 68 ? $po->pc9 : $po->stl_no }}</td>@endif
                                <td style="font-size:10px;text-align:left;border:1px solid black;" class="pt-6">{{ str_replace('&','&amp;' ,$po->garment_description) }}</td>
                                <td style="font-size:10px;text-align:left;border:1px solid black;" class="pt-6">{{ str_replace('&','&amp;' ,$po->fabric_description) }}</td>
                                <td style="font-size:10px;text-align:center;border:1px solid black;" class="pt-6">{{ $po->hs_code }}</td>
                                <td style="font-size:10px;text-align:center;border:1px solid black;" class="pt-6">{{ (int) $po->carton_qty }}</td>
                                <td style="font-size:10px;text-align:center;border:1px solid black;" class="pt-6">{{ (int) $po->inv_qty }}</td>
                                @if($export->mr_buyer_b_id == 47)<td style="font-size:10px;text-align:center;border:1px solid black;" class="pt-6">{{ number_format($po->inv_qty/12,2,'.','') }}</td>@endif
                                <td style="font-size:10px;text-align:right;border:1px solid black;" class="pt-6">{{ $export->currency_symbol }} {{ number_format($po->unit_price,2,'.',',') }}</td>
                                <td style="font-size:10px;text-align:right;border:1px solid black;" class="pt-6">{{ $export->currency_symbol }} {{ number_format($po->value,2,'.',',') }}</td>
                            </tr>
                            @endforeach
                        @endif
                        <tr>
                            <td style="font-size:10px;text-align:right;border:1px solid black;"  colspan="{{ $export->mr_buyer_b_id == 47 ? '4' : '5' }}"><b>TOTAL</b></td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>{{ (int) $export->total_ctn_qty }}</b></td>
                            <td style="font-size:10px;text-align:center;border:1px solid black;"><b>{{ (int) $export->total_invoice_qty }}</b></td>
                            @if($export->mr_buyer_b_id == 47)<td style="font-size:10px;text-align:center;border:1px solid black;"><b>{{ number_format($export->total_invoice_qty/12,2,'.','') }}</b></td>@endif
                            <td style="font-size:10px;border:1px solid black;"></td>
                            <td style="font-size:10px;text-align:right;border:1px solid black;"><b>{{ $export->currency_symbol }} {{ number_format($export->total_invoice_value,2,'.',',') }}</b></td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;text-transform:uppercase;text-align:center;border:1px solid black;">
                                <b>INVOICE VALUE IN WORDS: {{ strtoupper($export->total_invoice_value_in_words) }}</b>
                            </td>
                        </tr>


                        <tr>
                            <td colspan="2" style="font-size:10px;border:1px solid black;border-bottom:1px solid white;border-right:1px solid white;"><b>TOTAL GROSS WEIGHT</b></td>
                            <td colspan="7" style="font-size:10px;border:1px solid black;border-bottom:1px solid white;border-left:1px solid white;"><b>: </b>{{ number_format($export->total_gross_weight,2,'.',',') }} KGS</td>
                        </tr>
                        <tr>
                            <td colspan="2" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;border-right:1px solid white;"><b>TOTAL NET WEIGHT</b></td>
                            <td colspan="7" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;border-left:1px solid white;"><b>: </b>{{ number_format($export->total_net_weight,2,'.',',') }} KGS</td>
                        </tr>
                        <tr>
                            <td colspan="2" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;border-right:1px solid white;"><b>TOTAL CBM</b></td>
                            <td colspan="7" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;border-left:1px solid white;"><b>: </b>{{ number_format($export->total_cbm,2,'.',',') }}</td>
                        </tr>
                        <tr>
                            <td colspan="2" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-right:1px solid white;padding-bottom:5px;"><b>CARTON MEASUREMENT</b></td>
                            <td colspan="7" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-left:1px solid white;padding-bottom:5px;"><b>: </b>{{ $export->carton_measurement }}</td>
                        </tr>
                        @if($export->mr_buyer_b_id == 68)
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-bottom:1px solid white;">
                                <p style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;"><b>SHIPPING MARKS</b></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p><b>{{ $export->warehouse_address_id ? $export->warehouse_address : $export->destination }}</b></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;"></td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p style="font-size:10px;margin-top:5px;margin-bottom:10px;"><b>C/NO:</b></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-top:1px solid white;">
                                <p style="font-size:10px;margin-top:5px;margin-bottom:10px;"><b>MADE IN BANGLADESH</b></p>
                            </td>
                        </tr>
                        @endif
                        @if($export->mr_buyer_b_id == 47)
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-bottom:1px solid white;">
                                <p style="font-size:10px;text-decoration:underline;text-decoration-thickness: 1.2px;"><b>SHIPPING MARKS</b></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p>VIA HAMBURG IN TRANSIT</p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p><b>To :</b> {{ $export->dc_code }}</p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;"></td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p style="font-size:10px;margin-top:5px;margin-bottom:10px;"><b>ORDER NO.</b> {{ $export->order_code }}</p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;"></td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p><b>COLOR:</b> </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p><b>SIZE:</b> </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p><b>TOTAL PCS IN CTN:</b> </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p><b>TOTAL NO OF CTNS:</b> </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p><b>CTN NO.:</b> </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;"></td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p style="font-size:10px;margin-top:10px;"><b>COUNTRY OF MANUFACTURER:</b> </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p><b>COUNTRY OF ORIGIN:</b> </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-top:1px solid white;border-bottom:1px solid white;">
                                <p><b>TOTAL NET WEIGHT:</b> </p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="9" style="font-size:10px;border:1px solid black;border-top:1px solid white;">
                                <p><b>TOTAL GROSS WEIGHT:</b> </p>
                            </td>
                        </tr>

                        @endif
                        @if($export->decleration == true)
                        <tr>
                            <td colspan="9" style="border:1px solid white;border-top:1px solid black;text-align:justify;padding:5px 5px 15px 5px; ">
                                @if ($export->hr_unit_id == 1)
                                    <b>DECLARATION :</b><br>
                                    The Exporter "MBM GARMENTS LTD." having the REX number "{{ $export->decleration_data->rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                    indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union
                                    and that the origin criterion in "W" HS CODE {{ $export->hs_code }}
                                @elseif ($export->hr_unit_id == 2)
                                    <b>DECLARATION :</b><br>
                                    The Exporter "Cutting Edge Industries Ltd." having the REX number "{{ $export->decleration_data->rex_no }}" dt. {{ $export->decleration_data->rex_date }} of the products covered by
                                    this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according
                                    to the rules of origin of the Generalized System of Preferences of European Union and that the origin criterion in "W" HS CODE {{ $export->hs_code }}
                                @elseif ($export->hr_unit_id == 3)
                                    <b>DECLARATION :</b><br>
                                    The Exporter "ABSOLUTE QUALITY WEAR LTD." having the REX number "{{ $export->decleration_data->rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                    indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union and that
                                    the origin criterion in "W" HS CODE {{ $export->hs_code }}
                                @endif

                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            @endif
        @endif
    </div>
</body>
</html>
