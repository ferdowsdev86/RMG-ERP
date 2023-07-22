<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
                <tr class="text-center">
                    <th
                        colspan="10"
                        style="text-align: center; font-weight: bold; border-left: 1px solid black; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid white; vertical-align: middle; font-size: 20px;"
                    >
                        {{strtoupper($export->hr_unit_name)}}
                    </th>
                </tr>
                <tr class="text-center">
                    <th colspan="10" style="text-align: center; border-left: 1px solid black; border-right: 1px solid black; border-top: 1px solid white; border-bottom: 1px solid white; vertical-align: middle; font-size: 12px;">
                        {{strtoupper($export->hr_unit_address)}}
                    </th>
                </tr>
                <tr class="text-center">
                    <th colspan="10" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 12px;">
                        COMMERCIAL INVOICE
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr class="text-center">
                    <th
                        colspan="2"
                        rowspan="4"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-bottom: 1px solid white;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            border-right: 1px solid white;
                        "
                    >
                        Shipper/Exporter:
                    </th>

                    <th
                        colspan="4"
                        rowspan="4"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-bottom: 1px solid white;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            border-left: 1px solid white;
                        "
                    >
                        {{strtoupper($export->hr_unit_name)}} <br />
                        {{strtoupper($export->hr_unit_address)}}
                    </th>
                    <th colspan="2" style="font-weight: bold; border: 1px solid black; border-right: 1px solid white; border-bottom: 1px solid white; vertical-align: middle; font-size: 9px;">
                        INVOICE NO.
                    </th>
                    <th colspan="2" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; border-right: 1px solid black; border-bottom: 1px solid white; vertical-align: middle; font-size: 9px;">
                        {{strtoupper($export->invoice_no)}}
                    </th>
                </tr>
                <tr class="text-center">
                    <th colspan="2" style="font-weight: bold; border: 1px solid black; border-right: 1px solid white; border-bottom: 1px solid white; vertical-align: middle; font-size: 9px;">
                        DATE
                    </th>
                    <th colspan="2" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; border-right: 1px solid black; border-bottom: 1px solid white; vertical-align: middle; font-size: 9px;">
                        {{$export->invoice_date}}
                    </th>
                </tr>
                <tr class="text-center">
                    <th colspan="2" style="font-weight: bold; border: 1px solid black; border-right: 1px solid white; border-bottom: 1px solid white; vertical-align: middle; font-size: 9px;">
                        EXP NO.
                    </th>
                    <th colspan="2" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; border-right: 1px solid black; border-bottom: 1px solid white; vertical-align: middle; font-size: 9px;">
                        {{strtoupper($export->exp_no)}}
                    </th>
                </tr>
                <tr class="text-center">
                    <th colspan="2" style="font-weight: bold; border: 1px solid black; border-right: 1px solid white; border-bottom: 1px solid white; vertical-align: middle; font-size: 9px;">
                        DATE
                    </th>
                    <th colspan="2" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; border-right: 1px solid black; border-bottom: 1px solid white; vertical-align: middle; font-size: 9px;">
                        {{$export->exp_date}}
                    </th>
                </tr>

                <tr class="text-center">
                    <th
                        colspan="2"
                        rowspan="3"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            border-bottom: 1px solid white;
                            border-top: 1px solid white;
                            border-right: 1px solid white;
                        "
                    >
                        For Account &amp; Risk of:
                    </th>
                    <th
                        colspan="4"
                        rowspan="3"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-left: 1px solid white;
                            border-right: 1px solid white;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            border-bottom: 1px solid white;
                            border-top: 1px solid white;
                        "
                    >
                        {!! str_replace('&','&amp;' ,Str::upper($export->address)) !!}
                    </th>
                    <th colspan="2" style="font-weight: bold; border: 1px solid black; border-right: 1px solid white; border-bottom: 1px solid white; vertical-align: middle; font-size: 9px;">
                        S/C NO.
                    </th>
                    <th colspan="2" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; border-right: 1px solid black; border-bottom: 1px solid white; vertical-align: middle; font-size: 9px;">
                        {{$export->elc_no}}
                    </th>
                </tr>

                <tr class="text-center">
                    <th colspan="2" style="font-weight: bold; border: 1px solid black; border-right: 1px solid white; border-bottom: 1px solid white; vertical-align: middle; font-size: 9px;">
                        Date
                    </th>
                    <th colspan="2" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; border-right: 1px solid black; border-bottom: 1px solid white; vertical-align: middle; font-size: 9px;">
                        {{$export->elc_date}}
                    </th>
                </tr>

                <tr class="text-center">
                    <th colspan="4" style="font-weight: bold; border: 1px solid black; border-right: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px; height: 40px;"></th>
                </tr>
                <tr class="text-center">
                    <th
                        colspan="2"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            border-bottom: 1px solid white;
                            border-top: 1px solid white;
                            border-right: 1px solid white;
                        "
                    >
                        Consignee/Notify :
                    </th>
                    <th
                        colspan="4"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-left: 1px solid white;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            height: 110px;
                            border-bottom: 1px solid white;
                            border-top: 1px solid white;
                        "
                    >
                        {!! str_replace('&','&amp;' ,Str::upper($export->np_address)) !!}
                    </th>
                    <th colspan="4" style="font-weight: bold; border: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid white; vertical-align: middle; font-size: 9px; height: 110px;">
                        S/C Issuing Bank: <br />
                        {!! str_replace('&','&amp;' ,Str::upper($export->lc_issue_bank)) !!} <br />
                        {!! str_replace('&','&amp;' ,Str::upper($export->buyer_bank_branch_address)) !!}
                    </th>
                </tr>
                <tr class="text-center">
                    <th
                        colspan="2"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            border-bottom: 1px solid white;
                            border-top: 1px solid white;
                            border-right: 1px solid white;
                        "
                    ></th>
                    <th
                        colspan="4"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            border-bottom: 1px solid white;
                            border-top: 1px solid white;
                            border-left: 1px solid white;
                        "
                    ></th>
                    <th colspan="4" style="font-weight: bold; border: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid white; vertical-align: middle; font-size: 9px; height: 110px;">
                        Negotiating Bank: <br />
                        {{strtoupper($export->negotiating_bank)}} <br />
                        {!! str_replace('&','&amp;' ,Str::upper($export->lc_bank_branch_address)) !!} <br />
                        SWIFT CODE : {{strtoupper($export->lc_bank_branch_swift_code)}} <br />
                        A/C NO - {{strtoupper($export->lc_bank_branch_acc_no)}}
                    </th>
                </tr>
                <tr>
                    <td colspan="2" style="font-weight: bold; border: 1px solid black; border-right: 1px solid white; vertical-align: top; font-size: 9px; height: 120px;">
                        From <br />
                        To <br />
                        Vsl / Voy : <br />
                        Sailing On / About : <br />
                        <br />
                        Department No. <br />
                        TK Maxx PO No.
                    </td>
                    <td colspan="4" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: top; font-size: 9px; height: 120px;">
                        : {{strtoupper($export->port_of_loading)}} <br />
                        : {{strtoupper($export->port_name)}} <br />
                        <br />
                        {{strtoupper($export->shipping_mode_name)}} <br />
                        <br />
                        23 <br />
                        {{$export->order_code}}
                    </td>
                    <td colspan="4" style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; height: 120px;">
                        Shipment Term : {{strtoupper($export->incoterm)}} {{strtoupper($export->port_of_loading)}}. <br />
                        Payment Term : T/T AT SIGHT. <br />
                        BL NUMBER: {{$export->bl_no}}
                    </td>
                </tr>

                <tr>
                    <td
                        colspan="10"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        DESCRIPTION OF GOODS: {{$export->fabric_description}} Cat. {{$export->cat_no}}, HS Code: {{$export->hs_code}}
                    </td>
                </tr>

                <tr class="text-center">
                    <th style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        BMB PO No.
                    </th>
                    <th style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;" colspan="2">
                        TK Maxx PO No.
                    </th>
                    <th style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        Style number
                    </th>

                    <th style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        Colour
                    </th>
                    <th style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        Q'ty/Qtn
                    </th>
                    <th style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        Q'ty/Pcs
                    </th>
                    <th style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        Unit Price
                    </th>
                    <th style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;" colspan="2">
                        AMOUNT
                    </th>
                </tr>
                @foreach ($export->po_info as $key => $value)
                <tr class="text-center">
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;"></td>
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;" colspan="2">{{$value->po_no}}</td>
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">{{$value->stl_no}}</td>
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">{{$value->pc9}}</td>
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">{{$value->cat_no}} CTN</td>
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">{{$value->inv_qty}} PCS</td>
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">$ {{$value->unit_price}}</td>
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;" colspan="2">$ {{$value->value}}</td>
                </tr>

                @endforeach

                <tr class="text-center">
                    <td colspan="5" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">TOTAL</td>
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">{{$export->total_ctn_qty}} CTN</td>
                    <td style="text-align: right; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">{{$export->total_invoice_qty}} PCS</td>
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;"></td>
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;" colspan="2">${{$export->total_invoice_value}}</td>
                </tr>

                <tr class="text-center">
                    <td colspan="10" style="text-align: right; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;"></td>
                </tr>

                <tr class="text-center">
                    <td colspan="3" style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        NO OF CARTON:
                    </td>
                    <td style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        {{$export->total_ctn_qty}} CTN
                    </td>
                    <td colspan="6" rowspan="6" style="text-align: right; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        @if($export->decleration == true) @if ($export->hr_unit_id == 1) The Exporter "MBM GARMENTS LTD." having the REX number "{{ $export->decleration_data->rex_no }}" of the products covered by this documents declares
                        that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union and that the origin
                        criterion in "W" {{ $export->hs_code }} @elseif ($export->hr_unit_id == 2) The Exporter "Cutting Edge Industries Ltd." having the REX number "{{ $export->decleration_data->rex_no }}" dt. {{
                        $export->decleration_data->rex_date }} of the products covered by this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according to the rules of
                        origin of the Generalized System of Preferences of European Union and that the origin criterion in "W" {{ $export->hs_code }} @elseif ($export->hr_unit_id == 3) The Exporter "ABSOLUTE QUALITY WEAR LTD." having the
                        REX number "{{ $export->decleration_data->rex_no }}" of the products covered by this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according to
                        the rules of origin of the Generalized System of Preferences of European Union and that the origin criterion in "W" {{ $export->hs_code }} @endif @endif
                    </td>
                </tr>

                <tr class="text-center">
                    <td colspan="3" style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        TOTAL QUANTITY:
                    </td>
                    <td style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">{{$export->total_invoice_qty}} PCS</td>
                </tr>

                <tr class="text-center">
                    <td colspan="3" style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        TOTAL NET WEIGHT:
                    </td>
                    <td style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">{{$export->total_net_weight}} KGS</td>
                </tr>

                <tr class="text-center">
                    <td colspan="3" style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        TOTAL GROSS WEIGHT:
                    </td>
                    <td style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">{{$export->total_gross_weight}} KGS</td>
                </tr>

                <tr class="text-center">
                    <td colspan="3" style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        TOTAL VOLUME:
                    </td>
                    <td style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">{{$export->total_cbm}} CBM</td>
                </tr>
                <tr class="text-center">
                    <td colspan="3" style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        CARTON MEASUREMENT:
                    </td>
                    <td style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">{{$export->ctn_measurement}} CM</td>
                </tr>
                <tr class="text-center">
                    <td colspan="10" style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; height: 80px;">
                        REMARKS <br />
                        1) COUNTRY OF ORIGIN : BANGLADESH <br />
                        2) FLAT CARTON PACKING (SHIPPING MARK on CARTON) <br />
                        3) SINGLE PACK
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
