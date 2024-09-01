
<div class="row fs-10 m-0">
    @if($export->mr_buyer_b_id == 49)
    <table class="table table-borderless">
        <tbody>
            <tr>
                <td style="text-transform:uppercase;text-align:center;padding-top:0;margin-top:0;border-top:1px solid black;border-left:1px solid black;border-right:1px solid black;border-bottom:1px solid white;font-size:16px;" colspan="13">
                    <b>{{Str::upper($export->hr_unit_name)}}</b><br/>
                </td>
            </tr>
            <tr>
                <td style="text-transform:uppercase;text-align:center;padding-top:0;margin-top:0;border-left:1px solid black;border-right:1px solid black;border-top:1px solid white;border-bottom:1px solid white;font-size:8px;" colspan="13">
                    {{ Str::upper($export->hr_unit_address) }}
                </td>
            </tr>
            <tr>
                <td style="text-transform:uppercase;text-align:center;padding-top:0;margin-top:0;border-top:1px solid white;border-left:1px solid black;border-right:1px solid black;border-bottom:1px solid black;font-size:14px;" colspan="13">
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
                <td colspan="5"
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
                <td colspan="5"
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
                    <b>{{ $export->lc_type === 2 ? 'L/C' : 'S/C' }} NO.</b></td>
                <td colspan="5"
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
                <td colspan="5"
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
                <td style="border:1px solid black;font-size:10px;" colspan="8">
                    <p style="margin:0;margin-bottom:2px;"><b style="margin:0;">COUNTRY OF ORIGIN OF GOODS:</b></p>
                    <p style="margin:0;">BANGLADESH</p>
                </td>
            </tr>
            <tr>
                <td style="border:1px solid black;font-size:10px;" colspan="8">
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
                <td style="border:1px solid black;font-size:10px;" colspan="8" rowspan="3">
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
                <td style="border:1px solid black;" colspan="6">
                    <p><b style="text-transform: uppercase;">DESCRIPTION OF GOODS &amp;/OR SERVICES</b></p>
                    @foreach ($export->po_garment_description as $garment_description)
                    <p style="margin:0;text-transform:uppercase;">{{ Str::upper($garment_description) }}</p>
                    @endforeach
                </td>
                <td style="border:1px solid black;" colspan="7">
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
                <td style="text-align:center;border:1px solid black;text-transform:uppercase;" ><b>MATERIAL/GROUP</b></td>
                <td style="text-align:center;border:1px solid black;text-transform:uppercase;" ><b>FABRIC COMPOSITION</b></td>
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
                <td style="text-align:center;border:1px solid black;">{{ $po->material_group }}</td>
                <td style="text-align:center;border:1px solid black;">{{ $po->fabric_description }}</td>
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
                <td style="text-align:center;border:1px solid black;"></td>
                <td style="text-align:center;border:1px solid black;"></td>
                <td style="text-align:center;border:1px solid black;"><b>{{ number_format($export->total_net_weight,2,'.','') }}</b></td>
                <td style="text-align:center;border:1px solid black;"><b>{{ number_format($export->total_gross_weight,2,'.','') }}</b></td>
                <td style="text-align:center;border:1px solid black;"><b>{{ number_format($export->total_cbm,4,'.','') }}</b></td>
                <td style="text-align:center;border:1px solid black;"><b>CM</b></td>
                <td style="border:1px solid black;"></td>
                <td style="border:1px solid black;"></td>
                <td style="text-align:center;border:1px solid black;"><b>{{ $export->currency_symbol }} {{ number_format($export->total_invoice_value,2,'.','') }}</b></td>
            </tr>

            <tr>
                <td colspan="13" style="text-transform:uppercase;text-align:center;border:1px solid black;font-weight:bold;">
                    INVOICE VALUE IN WORDS: U.S. DOLLARS {{ strtoupper($export->total_invoice_value_in_words) }}
                </td>
            </tr>
            @if($export->decleration == true)
            <tr>
                <td colspan="13" style="border:1px solid white;border-top:1px solid black;border-left:1px solid black;border-right:1px solid black;text-align:justify;padding:5px 5px 15px 5px;text-transform:uppercase; ">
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
                    <p style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;font-size:10px !important;"><b>SHIPPING MARKS</b></p>
                    <p style="margin:0;font-size:10px !important;">G.S</p>
                    <p style="margin:0;text-transform: uppercase;font-size:10px !important;">ORDER NO. : </p>
                    <p style="margin:0;text-transform: uppercase;font-size:10px !important;">STYLE NO. : </p><br>
                    <p style="margin:0;font-size:10px !important;">C/NO. : </p>
                </td>
                <td colspan="3" style="text-transform:uppercase;padding: 5px;vertical-align: top;border:1px solid black;">
                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform: uppercase;font-size:10px !important;">DELIVERY ADDRESS:</b></p>
                    <div style="margin:0;text-transform:uppercase;font-size:10px !important;font-size:10px !important;">{!! Str::upper(str_replace('&','&amp;' ,$export->delivery_address)) !!}</div>
                </td>
                <td colspan="2" style="text-transform:uppercase;padding: 5px;vertical-align: top;border:1px solid black;">
                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform: uppercase;font-size:10px !important;">NOTIFY PARTY:</b></p>
                    <div style="margin:0;text-transform:uppercase;font-size:10px !important;">{!! Str::upper(str_replace('&','&amp;' ,$export->np_address)) !!}</div>
                </td>
                <td colspan="3" style="text-transform:uppercase;padding: 5px;vertical-align: top;border:1px solid black;">
                    <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform: uppercase;font-size:10px !important;">ORIGINAL SHIPPING DOCUMENTS:</b></p>
                    <div style="margin:0;text-transform:uppercase;font-size:10px !important;">{!! Str::upper(str_replace('&','&amp;' ,$export->documents_address)) !!}</div>
                </td>
                <td colspan="4" style="text-transform:uppercase;padding: 5px;vertical-align: top;border:1px solid black;">
                    @if ($export->lc_type != 4)
                    <div style="margin:0;text-transform:uppercase;font-size:10px !important;">
                        <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;text-transform:uppercase;text-transform: uppercase;font-size:10px !important;">ADVISING BANK:</b><br/>
                        {{ Str::upper($export->negotiating_bank) }}
                        {!! Str::upper($export->lc_bank_branch_address) !!}
                        <br/>ACCOUNT NO: {{ $export->lean_bank_acc_no }}
                        <br/>SWIFT NO: {{ $export->lean_bank_swift_code }}
                    </div>
                    @endif

                </td>
            </tr>

            @if(intval($export->tc_po)>0)
            <tr>
                <td colspan="13">

                </td>
            </tr>
            <tr>
                <td colspan="13" style="text-transform:uppercase;text-align:center;border:1px solid black; border-bottom:1px solid white;font-weight:bold;">

                </td>
            </tr>

            <tr>
                <td colspan="3" style="text-align:center;border-top:white;border-right:white;border-left:black;border-bottom: 1px solid white;text-transform:uppercase;"><b>PO/MATERIAL</b></td>
                <td colspan="2" style="text-align:center;border:1px solid white;text-transform:uppercase;"><b>TOTAL PIECES</b></td>
                <td style="text-align:center; border:1px solid white; text-transform:uppercase;" ><b>TOTAL CTNS</b></td>
                <td style="text-align:center; border:1px solid white; text-transform:uppercase;"><b>TOTAL NET WEIGHT</b></td>
                <td style="text-align:center; border:1px solid white; text-transform:uppercase;"><b>TOTAL GROSS WEIGHT</b></td>
                <td style="text-align:center; border:1px solid white; text-transform:uppercase;"><b>TOTAL CBM</b></td>
                <td style="text-align:center; border:1px solid white; text-transform:uppercase;"><b>H.S. CODE</b></td>
                <td colspan="3" style="text-align:center; border-right:1px solid black; border-left:white; border-top:white; border-bottom: 1px solid white; text-transform:uppercase;" ><b>FABRIC COMPOSITION</b></td>
            </tr>
            @foreach ($export->po_info as $po)
                <tr>
                    <td colspan="3" style="text-align:center;border-top:white;border-right:white;border-left:black;border-bottom: 1px solid white;text-transform:uppercase;">{{ $po->po_no }}/{{ $po->stl_no }}</td>
                    <td colspan="2" style="text-align:center;border:1px solid white;text-transform:uppercase;">{{ (int) $po->inv_qty }}</td>
                    <td style="text-align:center; border:1px solid white; text-transform:uppercase;" >{{ (int) $po->carton_qty }}</td>
                    <td style="text-align:center; border:1px solid white; text-transform:uppercase;">{{ number_format($po->net_weight,2,'.','') }}</td>
                    <td style="text-align:center; border:1px solid white; text-transform:uppercase;">{{ number_format($po->gross_weight,2,'.','') }}</td>
                    <td style="text-align:center; border:1px solid white; text-transform:uppercase;">{{ number_format($po->cbm,4,'.','') }}</td>
                    <td style="text-align:center; border:1px solid white; text-transform:uppercase;">{{ $po->hs_code }}</td>
                    <td colspan="3" style="text-align:center; border-right:1px solid black; border-left:white; border-top:white; border-bottom: 1px solid white; text-transform:uppercase;" >{{$po->fabric_description}}</td>
                </tr>
            @endforeach
             <tr>
                <td colspan="13" style="text-transform:uppercase;text-align:center;border:1px solid black;font-weight:bold;border-top:1px solid white;">

                </td>
            </tr>
            @endif

        </tbody>
    </table>
    @elseif($export->mr_buyer_b_id == 159)
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
                <tr class="text-center">
                    <th colspan="10" style="
                            text-align: center;
                            font-weight: bold;
                            border-left: 1px solid black;
                            border-right: 1px solid black;
                            border-top: 1px solid black;
                            border-bottom: 1px solid white;
                            vertical-align: middle;
                            font-size: 23px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        {{$export->hr_unit_name}}
                    </th>
                </tr>
                <tr class="text-center">
                    <th colspan="10" style="
                            text-align: center;
                            font-weight: bold;
                            border-left: 1px solid black;
                            border-right: 1px solid black;
                            border-top: 1px solid white;
                            border-bottom: 1px solid black;
                            vertical-align: middle;
                            font-size: 10px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        {{$export->hr_unit_address}}
                    </th>
                </tr>
                <tr class="text-center">
                    <th colspan="10" style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: middle;
                            font-size: 18px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        COMMERCIAL INVOICE
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr class="text-center">
                    <th colspan="5" rowspan="3"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        SHIPPERS/EXPORTER: <br />
                        {{$export->hr_unit_name}} <br />
                        {{$export->hr_unit_address}}
                    </th>
                    <th colspan="3" style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        INVOICE NO.: {{$export->invoice_no}}
                    </th>
                    <th colspan="2" style="
                            text-align: right;
                            font-weight: bold;
                            border-left: 1px solid white;
                            border-right: 1px solid black;
                            border-top: 1px solid white;
                            border-bottom: 1px solid black;
                            vertical-align: middle;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        DATE: {{$export->invoice_date}}
                    </th>
                </tr>
                <tr class="text-center">
                    <th colspan="3" style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        EXP NO.: {{$export->exp_no}}
                    </th>
                    <th colspan="2" style="
                            text-align: right;
                            font-weight: bold;
                            border-left: 1px solid white;
                            border-right: 1px solid black;
                            border-top: 1px solid black;
                            border-bottom: 1px solid black;
                            vertical-align: middle;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        DATE: {{$export->exp_date}}
                    </th>
                </tr>
                <tr class="text-center">
                    <th colspan="3" style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        {{ $export->lc_type == 1 ? 'CONTRACT' : 'L/C'}} NO.: {{strtoupper($export->elc_no)}}
                    </th>
                    <th colspan="2" style="
                            text-align: right;
                            font-weight: bold;
                            border-left: 1px solid white;
                            border-right: 1px solid black;
                            border-top: 1px solid black;
                            border-bottom: 1px solid black;
                            vertical-align: middle;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        DATE: {{$export->elc_date}}
                    </th>
                </tr>

                <tr class="text-center">
                    <th colspan="5" style="font-weight: bold; border: 1px solid black; vertical-align: top;
                         font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important;
                          padding-top: 0px !important; padding-bottom: 0px !important;height:100px;">
                        NEGOTIATING BANK:<br>
                        {{strtoupper($export->negotiating_bank)}} <br>
                        {!! str_replace('&','&amp;' ,Str::upper($export->lc_bank_branch_address)) !!}
                        @if (in_array($export->mr_buyer_b_id,[70,72]))
                        <br>
                        SWIFT CODE : {{strtoupper($export->lc_bank_branch_swift_code)}} <br />
                        A/C NO - {{strtoupper($export->lc_bank_branch_acc_no)}}
                        @endif
                    </th>
                    <th colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                         margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        {{ $export->lc_type == 1 ? 'CONTRACT' : 'L/C'}} ISSUING BANK: <br>
                        {{strtoupper($export->lc_issue_bank)}} <br>
                        {!! str_replace('&','&amp;' ,Str::upper($export->buyer_bank_branch_address)) !!}
                    </th>
                </tr>

                @if(!$export->delivery_address && count($export->notify_party_contacts) == 0)
                <tr>
                    <td colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                       margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        APPLICANT ADDRESS: <br>
                        {!! str_replace('&','&amp;',Str::upper($export->address)) !!}
                    </td>
                    <td colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                       margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        NOTIFY PARTY: <br>
                        {!! str_replace('&','&amp;' ,Str::upper($export->np_address)) !!}
                    </td>
                </tr>
                @endif

                @if($export->delivery_address && count($export->notify_party_contacts) > 0)
                <tr>
                    <td colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                       margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        APPLICANT ADDRESS: <br>
                        {!! str_replace('&','&amp;',Str::upper($export->address)) !!}
                    </td>

                    <td colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                       margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:{{80 * count($export->notify_party_contacts)}}px;">
                        @foreach ($export->notify_party_contacts as $key => $party)
                        ALSO NOTIFY PARTY {{ count($export->notify_party_contacts) > 1 ? $key+1 : '' }}:<br>
                        {!! str_replace('&','&amp;' ,Str::upper($party->address)) !!}
                        @endforeach
                    </td>
                </tr>

                <tr>
                    <td colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                       margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        NOTIFY PARTY: <br>
                        {!! str_replace('&','&amp;' ,Str::upper($export->np_address)) !!}
                    </td>
                    <td colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                      margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        DELIVERY ADDRESS: <br>
                        {!! str_replace('&','&amp;' ,Str::upper($export->delivery_address)) !!}
                    </td>
                </tr>


                @endif


                @if($export->delivery_address && count($export->notify_party_contacts) === 0)
                <tr>
                    <td colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                     margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        APPLICANT ADDRESS: <br>
                        {!! str_replace('&','&amp;' ,Str::upper($export->address)) !!}
                    </td>
                    <td colspan="5" rowspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                      margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        DELIVERY ADDRESS:
                        {!! str_replace('&','&amp;' ,Str::upper($export->delivery_address)) !!}
                    </td>
                </tr>
                <tr>
                    <td colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                      margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        NOTIFY PARTY:
                        {!! str_replace('&','&amp;' ,Str::upper($export->np_address)) !!}
                    </td>
                </tr>
                @endif


                @if(!$export->delivery_address && count($export->notify_party_contacts) > 0)
                <tr>
                    <td colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                     margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        APPLICANT ADDRESS: <br>
                        {!! str_replace('&','&amp;' ,Str::upper($export->address)) !!}
                    </td>
                    <td colspan="5" rowspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                      margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:{{80 * count($export->notify_party_contacts)}}px;">
                        @if(!$export->notify_party_contacts->isEmpty())
                        @foreach ($export->notify_party_contacts as $key => $party)
                        ALSO NOTIFY PARTY {{ $key+1 }}: <br>
                        {!! str_replace('&','&amp;' ,Str::upper($party->address)) !!}
                        @endforeach
                        @endif
                    </td>
                </tr>

                <tr>
                    <td colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                     margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        NOTIFY PARTY: <br>
                        {!! str_replace('&','&amp;' ,Str::upper($export->np_address)) !!}
                    </td>
                </tr>
                @endif

                <tr class="text-center">
                    <th colspan="3"
                        style="height:30px;font-weight: bold; border: 1px solid black; vertical-align: top;
                        font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        COUNTRY OF ORIGIN : BANGLADESH
                    </th>
                    <th colspan="2"
                        style="height:30px;font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                        margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        PORT OF LOADING : {{strtoupper($export->port_of_loading)}}
                    </th>
                    <th colspan="3"
                        style="height:30px;font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                        margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        SHIPMENT MODE : {{strtoupper($export->shipping_mode_name)}}
                    </th>
                    <th colspan="2"
                        style="height:30px;font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                         margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        INCO TERM : {{strtoupper($export->incoterm)}}
                    </th>
                </tr>

                <tr class="text-center">
                    <th colspan="3"
                        style="height:30px;font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                         margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        FINAL DESTINATION : {{strtoupper($export->destination)}}
                    </th>
                    <th colspan="2"
                        style="height:30px;font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                        margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        PORT OF DISCHARGE : {{strtoupper($export->port_name)}}
                    </th>
                    <th colspan="3"
                        style="height:30px;font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                        margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        FEEDER VSL : {{strtoupper($export->feeder_vessel)}} {{strtoupper($export->feeder_voyage_no)}}
                    </th>
                    <th colspan="2"
                        style="height:30px;font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                        margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        SAILING ON/OR ABOUT : {{strtoupper($export->vessel_sail)}}
                    </th>
                </tr>

                <tr class="text-center">
                    <th style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        PO NO.
                    </th>
                    <th style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        JOB NO.
                    </th>
                    <th style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        STYLE NO
                    </th>
                    <th style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        DESCRIPTION OF GOODS
                    </th>
                    <th style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        FABRIC COMPOSITION
                    </th>
                    <th style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        HS CODE
                    </th>
                    <th style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        CARTON QTY
                    </th>
                    <th style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        QUANTITY(PCS)
                    </th>
                    <th style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        UNIT PRICE <br />
                        FOB/PC
                    </th>
                    <th style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        AMOUNT <br />
                        FOB USD
                    </th>
                </tr>
                @foreach ($export->po_info as $key => $value)
                <tr class="text-center">
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        {{$value->po_no}}
                    </td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        {{$value->job_no}}
                    </td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        {{$value->stl_no}}
                    </td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        {{$value->garment_description}}
                    </td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        {{$value->fabric_description}}
                    </td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        {{$value->hs_code}}
                    </td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        {{$value->carton_qty}}
                    </td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        {{$value->inv_qty}}
                    </td>
                    <td style="
                            text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        @if ($export->mr_buyer_b_id == 72)
                        ${{ ($export->view_type == 1) ? $value->unit_price : $value->custom_price }}
                        @else
                        ${{ $value->unit_price}}
                        @endif

                    </td>
                    <td style="
                            text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        ">
                        @if ($export->mr_buyer_b_id == 72)
                        ${{ ($export->view_type == 1) ? number_format((float)$value->value, 2, '.', '') : number_format((float)$value->custom_total, 2, '.', '')}}
                        @else
                        ${{number_format((float)$value->value, 2, '.', '')}}

                        @endif
                    </td>
                </tr>
                @endforeach


                <tr class="text-center">
                    <td colspan="5" style="
                            text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        TOTAL
                    </td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        {{$export->total_ctn_qty}}
                    </td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        {{$export->total_invoice_qty}}
                    </td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "></td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "></td>
                    <td style="
                            text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">

                        ${{number_format((float)$export->total_invoice_value, 2, '.', '')}}
                    </td>
                </tr>

                <tr class="text-center">
                    <td colspan="10" style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">

                        INVOICE VALUE IN WORDS: U.S. DOLLARS {{strtoupper($export->total_invoice_value_in_words)}}

                    </td>
                </tr>

                <tr class="text-center">
                    <td colspan="10" style="
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            height: 70px;
                        ">
                        TOTAL GROSS WEIGHT : {{$export->total_gross_weight}} KG <br />
                        TOTAL NET WEIGHT : {{$export->total_net_weight}} KG <br />
                        TOTAL CBM : {{$export->total_cbm}} <br />
                        CARTON MEASUREMENT : {{$export->carton_measurement}}<br />
                        @if ($export->mr_buyer_b_id == 161)
                        CAT NO : {{$export->cat_no}}
                        @endif
                    </td>
                </tr>



                @if($export->decleration == true)
                <tr>
                    <td colspan="10"
                        style=" font-weight: bold;
                        border: 1px solid black;
                        vertical-align: top;
                        font-size: 9px;
                        margin-top: 0px !important;
                        margin-bottom: 0px !important;
                        padding-top: 0px !important;
                        padding-bottom: 0px !important;
                        height: 70px;">
                        DECLARATION :<br>
                        @if ($export->hr_unit_id == 1)

                        The Exporter "MBM GARMENTS LTD." having the REX number "{{ $export->decleration_data->rex_no }}"
                        of the products covered by this documents declares that, except where otherwise clearly
                        indicated these products are of Bangladesh preferential origin according to the rules of origin
                        of the Generalized System of Preferences of European Union
                        and that the origin criterion in "W" HS CODE {{ $export->hs_code }}
                        @elseif ($export->hr_unit_id == 2)
                        The Exporter "Cutting Edge Industries Ltd." having the REX number
                        "{{ $export->decleration_data->rex_no }}" dt. {{ $export->decleration_data->rex_date }} of the
                        products covered by
                        this documents declares that, except where otherwise clearly indicated these products are of
                        Bangladesh preferential origin according
                        to the rules of origin of the Generalized System of Preferences of European Union and that the
                        origin criterion in "W" HS CODE {{ $export->hs_code }}
                        @elseif ($export->hr_unit_id == 3)
                        The Exporter "ABSOLUTE QUALITY WEAR LTD." having the REX number
                        "{{ $export->decleration_data->rex_no }}" of the products covered by this documents declares
                        that, except where otherwise clearly
                        indicated these products are of Bangladesh preferential origin according to the rules of origin
                        of the Generalized System of Preferences of European Union and that
                        the origin criterion in "W" HS CODE {{ $export->hs_code }}
                        @endif

                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

    @else
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
                <tr class="text-center">
                    <th colspan="9" style="
                            text-align: center;
                            font-weight: bold;
                            border-left: 1px solid black;
                            border-right: 1px solid black;
                            border-top: 1px solid black;
                            border-bottom: 1px solid white;
                            vertical-align: middle;
                            font-size: 23px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        {{$export->hr_unit_name}}
                    </th>
                </tr>
                <tr class="text-center">
                    <th colspan="9" style="
                            text-align: center;
                            font-weight: bold;
                            border-left: 1px solid black;
                            border-right: 1px solid black;
                            border-top: 1px solid white;
                            border-bottom: 1px solid black;
                            vertical-align: middle;
                            font-size: 10px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        {{$export->hr_unit_address}}
                    </th>
                </tr>
                <tr class="text-center">
                    <th colspan="9" style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: middle;
                            font-size: 18px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        COMMERCIAL INVOICE
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr class="text-center">
                    <th colspan="4" rowspan="3"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        SHIPPERS/EXPORTER: <br />
                        {{$export->hr_unit_name}} <br />
                        {{$export->hr_unit_address}}
                    </th>
                    <th colspan="3" style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        INVOICE NO.: {{$export->invoice_no}}
                    </th>
                    <th colspan="2" style="
                            text-align: right;
                            font-weight: bold;
                            border-left: 1px solid white;
                            border-right: 1px solid black;
                            border-top: 1px solid white;
                            border-bottom: 1px solid black;
                            vertical-align: middle;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        DATE: {{$export->invoice_date}}
                    </th>
                </tr>
                <tr class="text-center">
                    <th colspan="3" style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        EXP NO.: {{$export->exp_no}}
                    </th>
                    <th colspan="2" style="
                            text-align: right;
                            font-weight: bold;
                            border-left: 1px solid white;
                            border-right: 1px solid black;
                            border-top: 1px solid black;
                            border-bottom: 1px solid black;
                            vertical-align: middle;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        DATE: {{$export->exp_date}}
                    </th>
                </tr>
                <tr class="text-center">
                    <th colspan="3" style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        {{ $export->lc_type == 1 ? 'CONTRACT' : 'L/C'}} NO.: {{strtoupper($export->elc_no)}}
                    </th>
                    <th colspan="2" style="
                            text-align: right;
                            font-weight: bold;
                            border-left: 1px solid white;
                            border-right: 1px solid black;
                            border-top: 1px solid black;
                            border-bottom: 1px solid black;
                            vertical-align: middle;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        DATE: {{$export->elc_date}}
                    </th>
                </tr>

                <tr class="text-center">
                    <th colspan="4" style="font-weight: bold; border: 1px solid black; vertical-align: top;
                         font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important;
                          padding-top: 0px !important; padding-bottom: 0px !important;height:100px;">
                        NEGOTIATING BANK:<br>
                        {{strtoupper($export->negotiating_bank)}} <br>
                        {!! str_replace('&','&amp;' ,Str::upper($export->lc_bank_branch_address)) !!}
                        @if (in_array($export->mr_buyer_b_id,[70,72]))
                        <br>
                        SWIFT CODE : {{strtoupper($export->lc_bank_branch_swift_code)}} <br />
                        A/C NO - {{strtoupper($export->lc_bank_branch_acc_no)}}
                        @endif
                    </th>
                    <th colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                         margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        {{ $export->lc_type == 1 ? 'CONTRACT' : 'L/C'}} ISSUING BANK: <br>
                        {{strtoupper($export->lc_issue_bank)}} <br>
                        {!! str_replace('&','&amp;' ,Str::upper($export->buyer_bank_branch_address)) !!}
                        <br />
                        SWIFT : NDEA DK KK
                    </th>
                </tr>

                @if(!$export->delivery_address && count($export->notify_party_contacts) == 0)
                <tr>
                    <td colspan="4"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                       margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        {{$export->mr_buyer_b_id == 72 ? 'FOR ACCOUNT AND RISK OF' : 'APPLICANT ADDRESS'}}: <br>
                        {!! str_replace('&','&amp;',Str::upper($export->address)) !!}
                    </td>
                    <td colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                       margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        NOTIFY PARTY:
                        {!! str_replace('&','&amp;' ,Str::upper($export->np_address)) !!}
                    </td>
                </tr>
                @endif

                @if($export->delivery_address && count($export->notify_party_contacts) > 0)
                <tr>
                    <td colspan="4"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                       margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        {{$export->mr_buyer_b_id == 72 ? 'FOR ACCOUNT AND RISK OF' : 'APPLICANT ADDRESS'}}: <br>
                        {!! str_replace('&','&amp;',Str::upper($export->address)) !!}
                    </td>

                    <td colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                       margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:{{80 * count($export->notify_party_contacts)}}px;">
                        @foreach ($export->notify_party_contacts as $key => $party)
                        ALSO NOTIFY PARTY {{ count($export->notify_party_contacts) > 1 ? $key+1 : '' }}:
                        {!! str_replace('&','&amp;' ,Str::upper($party->address)) !!}
                        @endforeach
                    </td>
                </tr>

                <tr>
                    <td colspan="4"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                       margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        NOTIFY PARTY:
                        {!! str_replace('&','&amp;' ,Str::upper($export->np_address)) !!}
                    </td>
                    <td colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                      margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        DELIVERY ADDRESS:
                        {!! str_replace('&','&amp;' ,Str::upper($export->delivery_address)) !!}
                    </td>
                </tr>


                @endif


                @if($export->delivery_address && count($export->notify_party_contacts) === 0)
                <tr>
                    <td colspan="4"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                     margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        {{$export->mr_buyer_b_id == 72 ? 'FOR ACCOUNT AND RISK OF' : 'APPLICANT ADDRESS'}}: <br>
                        {!! str_replace('&','&amp;' ,Str::upper($export->address)) !!}
                    </td>
                    <td colspan="5" rowspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                      margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        DELIVERY ADDRESS:
                        {!! str_replace('&','&amp;' ,Str::upper($export->delivery_address)) !!}
                    </td>
                </tr>
                <tr>
                    <td colspan="4"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                      margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        NOTIFY PARTY:
                        {!! str_replace('&','&amp;' ,Str::upper($export->np_address)) !!}
                    </td>
                </tr>
                @endif


                @if(!$export->delivery_address && count($export->notify_party_contacts) > 0)
                <tr>
                    <td colspan="4"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                     margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        {{$export->mr_buyer_b_id == 72 ? 'FOR ACCOUNT AND RISK OF' : 'APPLICANT ADDRESS'}}: <br>
                        {!! str_replace('&','&amp;' ,Str::upper($export->address)) !!}
                    </td>
                    <td colspan="5" rowspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                      margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:{{80 * count($export->notify_party_contacts)}}px;">
                        @if(!$export->notify_party_contacts->isEmpty())
                        @foreach ($export->notify_party_contacts as $key => $party)
                        ALSO NOTIFY PARTY {{ $key+1 }}:
                        {!! str_replace('&','&amp;' ,Str::upper($party->address)) !!}
                        @endforeach
                        @endif
                    </td>
                </tr>

                <tr>
                    <td colspan="4"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                     margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        NOTIFY PARTY:
                        {!! str_replace('&','&amp;' ,Str::upper($export->np_address)) !!}
                    </td>
                </tr>
                @endif

                @if($export->country_id==99)
                <tr class="text-center">
                    <th colspan="9"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                        margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        PAYMENT TERM: TT ADVANCE
                    </th>
                </tr>
                @endif

                @if($export->mr_buyer_b_id==121) <!-- PEPE JEANS -->
                <tr class="text-center">
                    <th colspan="9"
                        style="text-align:center;font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                        margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        TERMS OF DELIVERY AND PAYMENT: 90 DAYS AT SIGHT
                    </th>
                </tr>
                @endif

                <tr class="text-center">
                    <th colspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top;
                        font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;height:50px !important;">
                        COUNTRY OF ORIGIN : BANGLADESH
                    </th>
                    <th colspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                        margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;height:50px !important;">
                        PORT OF LOADING : {{strtoupper($export->port_of_loading)}}
                    </th>
                    <th colspan="3"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                        margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;height:50px !important;">
                        SHIPMENT MODE : {{strtoupper($export->shipping_mode_name)}}
                    </th>
                    <th colspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                         margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;height:50px !important;">
                        INCO TERM : {{strtoupper($export->incoterm)}}
                    </th>
                </tr>

                <tr class="text-center">
                    <th colspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                         margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        FINAL DESTINATION : {{strtoupper($export->destination)}}
                    </th>
                    <th colspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                        margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        PORT OF DISCHARGE : {{strtoupper($export->port_name)}}
                    </th>
                    <th colspan="3"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                        margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        FEEDER VSL : {{strtoupper($export->feeder_vessel)}} {{strtoupper($export->feeder_voyage_no)}}
                    </th>
                    <th colspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                        margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        SAILING ON/OR ABOUT : {{strtoupper($export->vessel_sail)}}
                    </th>
                </tr>
                @if($export->mr_buyer_b_id == 157)
                    <tr class="text-center">
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            PO NO.
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            STYLE NO.
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            ARTICLE
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            DESCRIPTION OF GOODS
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            FABRIC COMPOSITION
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            CARTON QTY
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            QUANTITY(PCS)
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            UNIT PRICE <br />
                            FOB/PC
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            AMOUNT <br />
                            FOB USD
                        </th>
                    </tr>
                    @foreach ($export->po_info as $key => $value)
                    <tr class="text-center">
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->po_no}}
                        </td>
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->stl_no}}
                        </td>
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{isset($export->order_costing[$value->mr_order_entry_order_id]) ? $export->order_costing[$value->mr_order_entry_order_id] : ''}}
                        </td>
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->garment_description}}
                        </td>
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->fabric_description}}
                        </td>
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->carton_qty}}
                        </td>
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->inv_qty}}
                        </td>
                        <td style="
                                text-align: right;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            ${{ $value->unit_price}}
                        </td>
                        <td style="
                                text-align: right;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            @if ($export->mr_buyer_b_id == 72)
                            ${{ ($export->view_type == 1) ? number_format((float)$value->value, 2, '.', '') : number_format((float)$value->custom_total, 2, '.', '') }}
                            @else
                            ${{number_format((float)$value->value, 2, '.', '')}}
                            @endif
                        </td>
                    </tr>
                    @endforeach
                @elseif ($export->mr_buyer_b_id == 159 || $export->mr_buyer_b_id == 161 || $export->mr_buyer_b_id == 72)
                    <tr class="text-center">
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            PO NO.
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            STYLE NO
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            DESCRIPTION OF GOODS
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            FABRIC COMPOSITION
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            HS CODE
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            CARTON QTY
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            QUANTITY(PCS)
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            UNIT PRICE <br />
                            FOB/PC
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            AMOUNT <br />
                            FOB USD
                        </th>
                    </tr>
                    @foreach ($export->po_info as $key => $value)
                    <tr class="text-center">
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->po_no}}
                        </td>
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->stl_no}}
                        </td>
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->garment_description}}
                        </td>
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->fabric_description}}
                        </td>
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->hs_code}}
                        </td>
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->carton_qty}}
                        </td>
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->inv_qty}}
                        </td>
                        <td style="
                                text-align: right;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            @if ($export->mr_buyer_b_id == 72)
                            ${{ ($export->view_type == 1) ? $value->unit_price : $value->custom_price }}
                            @else
                            ${{ $value->unit_price}}
                            @endif

                        </td>
                        <td style="
                                text-align: right;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            @if ($export->mr_buyer_b_id == 72)
                            ${{ ($export->view_type == 1) ? number_format((float)$value->value, 2, '.', '') : number_format((float)$value->custom_total, 2, '.', '') }}
                            @else
                           ${{number_format((float)$value->value, 2, '.', '')}}
                            @endif
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr class="text-center">
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            PO NO.
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            MATERIAL
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            DESCRIPTION OF GOODS
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            FABRIC COMPOSITION
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            HS CODE
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            CARTON QTY
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            QUANTITY(PCS)
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            UNIT PRICE <br />
                            FOB/PC
                        </th>
                        <th style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            AMOUNT <br />
                            FOB USD
                        </th>
                    </tr>
                    @foreach ($export->po_info as $key => $value)
                    <tr class="text-center">
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->po_no}}
                        </td>
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->pc9}}
                        </td>
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->garment_description}}
                        </td>
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->fabric_description}}
                        </td>
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->hs_code}}
                        </td>
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->carton_qty}}
                        </td>
                        <td style="
                                text-align: center;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            {{$value->inv_qty}}
                        </td>
                        <td style="
                                text-align: right;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            @if ($export->mr_buyer_b_id == 72)
                            ${{ ($export->view_type == 1) ? $value->unit_price : $value->custom_price }}
                            @else
                            ${{ $value->unit_price}}
                            @endif

                        </td>
                        <td style="
                                text-align: right;
                                font-weight: bold;
                                border: 1px solid black;
                                vertical-align: top;
                                font-size: 9px;
                                margin-top: 0px !important;
                                margin-bottom: 0px !important;
                                padding-top: 0px !important;
                                padding-bottom: 0px !important;

                            ">
                            @if ($export->mr_buyer_b_id == 72)
                            ${{ ($export->view_type == 1) ? number_format((float)$value->value, 2, '.', '')  : number_format((float)$value->custom_total, 2, '.', '') }}
                            @else
                            ${{number_format((float)$value->value, 2, '.', '')}}
                            @endif
                        </td>
                    </tr>

                    @endforeach
                @endif

                @if($export->mr_buyer_b_id == 157)
                <tr>
                    <td style="text-align:right;border: 1px solid black;" colspan="5"></td>
                    <td colspan="3" style="height:40px;border: 1px solid black;vertical-align: top; font-size: 9px;font-weight: bold;">H.S CODE: {{ $export->hs_code }}<br>
                    CAT: {{$export->cat_no}}</td>
                    <td style="border: 1px solid black;"></td>
                </tr>
                @endif
                @if($export->mr_buyer_b_id == 157)
                <tr class="text-center">
                    <td colspan="5" style="
                            text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        TOTAL
                    </td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        {{$export->total_ctn_qty}}
                    </td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        {{$export->total_invoice_qty}}
                    </td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "></td>

                    <td style="
                            text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        ${{number_format((float)$export->total_invoice_value, 2, '.', '')}}
                    </td>
                </tr>
                @elseif ($export->mr_buyer_b_id == 171)
                <tr class="text-center">
                    <td colspan="5" style="
                            text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        TOTAL
                    </td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        {{$export->total_ctn_qty}}
                    </td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        {{$export->total_invoice_qty}}
                    </td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "></td>

                    <td style="
                            text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        ${{number_format((float)$export->invoice_value, 2, '.', '')}}
                    </td>
                </tr>
                <tr>
                    <td colspan="8" style=" text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;">
                    {{$export->discount_remarks}} (-)

                    </td>
                    <td style=" text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;">
                        ${{ number_format($export->total_discount_amount, 2, '.', '') }}
                    </td>
                </tr>
                <tr>
                    <td colspan="8" style="text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;">
                    {{$export->prc_remarks}} (-)

                    </td>
                    <td style=" text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;">
                        ${{ number_format($export->total_prc_amount, 2, '.', '') }}
                    </td>
                </tr>
                <tr>
                    <td colspan="8" style="text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;">
                    GRAND TOTAL
                    </td>
                    <td style=" text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;">
                        ${{ number_format($export->total_invoice_value, 2, '.', '') }}
                    </td>
                </tr>
                @else
                <tr class="text-center">
                    <td colspan="5" style="
                            text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        TOTAL
                    </td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        {{$export->total_ctn_qty}}
                    </td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        {{$export->total_invoice_qty}}
                    </td>
                    <td style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "></td>

                    <td style="
                            text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        @if ($export->mr_buyer_b_id == 72)
                        ${{ ($export->view_type == 1) ? number_format((float)$export->total_invoice_value, 2, '.', '') : $export->custom_total }}
                        @else
                        ${{number_format((float)$export->total_invoice_value, 2, '.', '')}}
                        @endif
                    </td>
                </tr>
                @endif

                <tr class="text-center">
                    <td colspan="9" style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        ">
                        @if ($export->mr_buyer_b_id == 72)
                        INVOICE VALUE IN WORDS: U.S. DOLLARS
                        {{($export->view_type == 1) ? strtoupper($export->total_invoice_value_in_words) : strtoupper($export->custom_total_invoice_value_in_words) }}
                        @else
                        INVOICE VALUE IN WORDS: U.S. DOLLARS {{strtoupper($export->total_invoice_value_in_words)}}
                        @endif

                    </td>
                </tr>

                <tr class="text-center">
                    <td colspan="9" style="
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            height: 70px;
                        ">
                        TOTAL GROSS WEIGHT : {{$export->total_gross_weight}} KG <br />
                        TOTAL NET WEIGHT : {{$export->total_net_weight}} KG <br />
                        TOTAL CBM : {{$export->total_cbm}} <br />
                        CARTON MEASUREMENT : {{$export->carton_measurement}}<br />
                        @if ($export->mr_buyer_b_id == 161)
                        CAT NO : {{$export->cat_no}}
                        @endif
                    </td>
                </tr>



                @if($export->decleration == true)
                <tr>
                    <td colspan="9"
                        style=" font-weight: bold;
                        border: 1px solid black;
                        vertical-align: top;
                        font-size: 9px;
                        margin-top: 0px !important;
                        margin-bottom: 0px !important;
                        padding-top: 0px !important;
                        padding-bottom: 0px !important;
                        height: 70px;">
                        DECLARATION :<br>
                        @if ($export->hr_unit_id == 1)

                        The Exporter "MBM GARMENTS LTD." having the REX number "{{ $export->decleration_data->rex_no }}"
                        of the products covered by this documents declares that, except where otherwise clearly
                        indicated these products are of Bangladesh preferential origin according to the rules of origin
                        of the Generalized System of Preferences of European Union
                        and that the origin criterion in "W" HS CODE {{ $export->hs_code }}
                        @elseif ($export->hr_unit_id == 2)
                        The Exporter "Cutting Edge Industries Ltd." having the REX number
                        "{{ $export->decleration_data->rex_no }}" dt. {{ $export->decleration_data->rex_date }} of the
                        products covered by
                        this documents declares that, except where otherwise clearly indicated these products are of
                        Bangladesh preferential origin according
                        to the rules of origin of the Generalized System of Preferences of European Union and that the
                        origin criterion in "W" HS CODE {{ $export->hs_code }}
                        @elseif ($export->hr_unit_id == 3)
                        The Exporter "ABSOLUTE QUALITY WEAR LTD." having the REX number
                        "{{ $export->decleration_data->rex_no }}" of the products covered by this documents declares
                        that, except where otherwise clearly
                        indicated these products are of Bangladesh preferential origin according to the rules of origin
                        of the Generalized System of Preferences of European Union and that
                        the origin criterion in "W" HS CODE {{ $export->hs_code }}
                        @endif

                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
    @endif
</div>



