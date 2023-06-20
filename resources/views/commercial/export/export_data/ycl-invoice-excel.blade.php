<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
                <tr class="text-center">
                    <th colspan="10" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 14px;">
                        COMMERCIAL INVOICE
                    </th>
                </tr>
                
            </thead>
            <tbody>
                <tr class="text-center">
                    <th colspan="5" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
                        INVOICE NO.: {{$export->invoice_no}}
                    </th>
                    <th colspan="5" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
                        DATE: {{$export->invoice_date}}
                    </th>
                </tr>
                <tr class="text-center">
                    <th colspan="5" style="font-weight: bold; border: 1px solid black; border-right: 1px solid white; vertical-align: middle; font-size: 9px;"></th>
                    <th
                        colspan="5"
                        style="text-align: right; font-weight: bold; border-left: 1px solid white; border-right: 1px solid black; border-top: 1px solid white; border-bottom: 1px solid black; vertical-align: middle; font-size: 9px;"
                    ></th>
                </tr>
                <tr class="text-center">
                    <th colspan="5" style="font-weight: bold; border: 1px solid black; border-right: 1px solid white; vertical-align: middle; font-size: 9px;">
                        FOR ACCOUNT AND RISK OF
                    </th>
                    <th colspan="5" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
                        SHIPPER
                    </th>
                </tr>
                <tr class="text-center">
                    <th colspan="5" style="font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px; height: 65px;">
                        {!!str_replace('&','&amp;',Str::upper($export->address)) !!}
                    </th>
                    <th colspan="5" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; height: 65px;">
                        {!!str_replace('&','&amp;',Str::upper($export->hr_unit_name))!!}<br />
                        {!!str_replace('&','&amp;',Str::upper($export->hr_unit_address))!!}
                    </th>
                </tr>

                <tr class="text-center">
                    <th colspan="5" style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        NOTIFY
                    </th>
                    <th
                        colspan="5"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        NEGOTIATING BANK
                    </th>
                </tr>
                <tr>
                    <td
                        colspan="5"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            height: 110px;
                        "
                    >
                        {!! str_replace('&','&amp;' ,Str::upper( $export->np_address)) !!}
                    </td>
                    <td
                        colspan="5"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            height: 110px;
                        "
                    >
                        {{strtoupper($export->negotiating_bank)}} <br />
                        {!! str_replace('&','&amp;' ,Str::upper($export->lc_bank_branch_address)) !!} <br />
                        SWIFT CODE : {{strtoupper($export->lc_bank_branch_swift_code)}} <br />
                        A/C NO - {{strtoupper($export->lc_bank_branch_acc_no)}}
                    </td>
                </tr>

                <tr class="text-center">
                    <th
                        colspan="10"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        TERMS OF DELIVERY AND PAYMENT: {{strtoupper($export->incoterm)}} {{strtoupper($export->port_of_loading)}}.
                    </th>
                </tr>

                <tr class="text-center">
                    <th
                        colspan="10"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        DRAWN UNDER PURCHASE CONTRACT NO. {{strtoupper($export->lc_contract_no)}} DATE : {{$export->contract_issue_date}}
                    </th>
                </tr>
                <tr class="text-center">
                    <th
                        colspan="10"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        APPLICANT BANK
                    </th>
                </tr>
                <tr class="text-center">
                    <th
                        colspan="10"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            height: 65px;
                        "
                    >
                        {{strtoupper($export->lc_issue_bank)}} <br />
                        {!! str_replace('&','&amp;' ,Str::upper($export->buyer_bank_branch_address)) !!} <br />
                    </th>
                </tr>

                <tr class="text-center">
                    <th
                        colspan="3"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        EXP NUMBER
                    </th>
                    <th
                        colspan="2"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        {{strtoupper($export->exp_no)}}
                    </th>
                    <th
                        colspan="3"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        EXP DATE
                    </th>
                    <th
                        colspan="2"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        {{$export->exp_date}}
                    </th>
                </tr>

                <tr class="text-center">
                    <th
                        colspan="3"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        MODE OF SHIPMENT
                    </th>
                    <th
                        colspan="2"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        {{strtoupper($export->shipping_mode_name)}}
                    </th>
                    <th
                        colspan="3"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        COUNTRY OF ORIGIN
                    </th>
                    <th
                        colspan="2"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        BANGLADESH
                    </th>
                </tr>
                <tr class="text-center">
                    <th
                        colspan="3"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        PORT OF LOADING
                    </th>
                    <th
                        colspan="2"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        {{strtoupper($export->port_of_loading)}}
                    </th>
                    <th
                        colspan="3"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        PORT OF DESTINATION
                    </th>
                    <th
                        colspan="2"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        {{strtoupper($export->destination)}}
                    </th>
                </tr>

                <tr class="text-center">
                    <th
                        colspan="3"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        B/L NO.
                    </th>
                    <th
                        colspan="2"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        {{strtoupper($export->bl_no)}}
                    </th>
                    <th
                        colspan="3"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        B/L DATE
                    </th>
                    <th
                        colspan="2"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        {{strtoupper($export->bl_date)}}
                    </th>
                </tr>

                <tr class="text-center">
                    <th rowspan="2" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
                        ORDER NO.
                    </th>
                    <th rowspan="2" colspan="2" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
                        STYLE NO.
                    </th>
                    <th rowspan="2" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
                        COLOR
                    </th>
                    <th rowspan="2" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
                        QUANTITY<br />
                        IN PCS
                    </th>
                    <th rowspan="2" colspan="3" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
                        DESCRIPTION OF GOODS
                    </th>
                    <th colspan="2" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
                        {{strtoupper($export->incoterm)}} {{strtoupper($export->port_of_loading)}}
                    </th>
                </tr>

                <tr class="text-center">
                    <th style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;"></th>
                    <th style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;"></th>
                </tr>

                @foreach ($export->po_info as $key => $value)
                <tr class="text-center">
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
                        {{$value->po_no}}
                    </td>
                    <td colspan="2" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
                        {{$value->stl_no}}
                    </td>
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
                        {{$value->pc9}}
                    </td>
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
                        {{$value->inv_qty}}
                    </td>

                    <td colspan="3" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
                        {{$value->garment_description}}
                    </td>
                    <td style="text-align: right; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
                        $ {{$value->unit_price}}
                    </td>
                    <td style="text-align: right; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
                        $ {{$value->value}}
                    </td>
                </tr>

                @endforeach

                <tr class="text-center">
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;"></td>
                    <td colspan="2" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;"></td>
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;"></td>
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;"></td>

                    <td colspan="3" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;"></td>
                    <td style="text-align: right; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;"></td>
                    <td style="text-align: right; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;"></td>
                </tr>

                <tr class="text-center">
                    <td colspan="5" style="text-align: right; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;"></td>
                    <td colspan="3" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        TOTAL
                    </td>
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;"></td>

                    <td style="text-align: right; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        $ {{$export->invoice_value}}
                    </td>
                </tr>

                <tr class="text-center">
                    <td colspan="9" style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        FAB : {{$export->fabric_description}}
                    </td>
                    <td style="text-align: right; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;"></td>
                </tr>
                <tr class="text-center">
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        TOTAL
                    </td>
                    <td colspan="2" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        {{$export->total_invoice_qty}}
                    </td>
                    <td colspan="6" style="text-align: right; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;"></td>
                    <td style="text-align: right; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;"></td>
                </tr>
                <tr class="text-center">
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;"></td>
                    <td colspan="2" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;">
                        PCS
                    </td>
                    <td colspan="6" style="text-align: right; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;"></td>
                    <td style="text-align: right; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;"></td>
                </tr>

                <tr class="text-center">
                    <td colspan="3" style="font-weight: bold; border: 1px solid white; border-left: 1px solid black; vertical-align: top; font-size: 9px;"></td>
                    <td colspan="3" style="font-weight: bold; border: 1px solid white; vertical-align: top; font-size: 9px;"></td>
                    <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: top; font-size: 9px;">DESCRIPTION</td>
                </tr>

                <tr class="text-center">
                    <td colspan="3" style="font-weight: bold; border: 1px solid white; border-left: 1px solid black; vertical-align: top; font-size: 9px;">TOTAL QTY.</td>
                    <td colspan="3" style="font-weight: bold; border: 1px solid white; vertical-align: top; font-size: 9px;">{{$export->total_invoice_qty}}</td>
                    <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: top; font-size: 9px;">COMPOSITION</td>
                </tr>

                <tr class="text-center">
                    <td colspan="3" style="font-weight: bold; border: 1px solid white; border-left: 1px solid black; vertical-align: top; font-size: 9px;">TOTAL CTN</td>
                    <td colspan="3" style="font-weight: bold; border: 1px solid white; vertical-align: top; font-size: 9px;">{{$export->total_ctn_qty}}</td>
                    <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: top; font-size: 9px;">COLOR/SIZE</td>
                </tr>

                <tr class="text-center">
                    <td colspan="3" style="font-weight: bold; border: 1px solid white; border-left: 1px solid black; vertical-align: top; font-size: 9px;">TOTAL G.W.</td>
                    <td colspan="3" style="font-weight: bold; border: 1px solid white; vertical-align: top; font-size: 9px;">{{$export->total_gross_weight}}</td>
                    <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: top; font-size: 9px;">PACKAGE</td>
                </tr>

                <tr class="text-center">
                    <td colspan="3" style="font-weight: bold; border: 1px solid white; border-left: 1px solid black; vertical-align: top; font-size: 9px;">TOTAL N.W.</td>
                    <td colspan="3" style="font-weight: bold; border: 1px solid white; vertical-align: top; font-size: 9px;">{{$export->total_net_weight}}</td>
                    <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: top; font-size: 9px;">PACKAGE WEIGHT</td>
                </tr>

                <tr class="text-center">
                    <td colspan="3" style="font-weight: bold; border: 1px solid white; border-left: 1px solid black; vertical-align: top; font-size: 9px;">CTN Measerment</td>
                    <td colspan="3" style="font-weight: bold; border: 1px solid white; vertical-align: top; font-size: 9px;">AS MENTIONED IN PACKING LIST</td>
                    <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: top; font-size: 9px;">QUANTITY</td>
                </tr>

                <tr class="text-center">
                    <td colspan="3" style="font-weight: bold; border: 1px solid white; border-left: 1px solid black; vertical-align: top; font-size: 9px;">TOTAL CBM:</td>
                    <td colspan="3" style="font-weight: bold; border: 1px solid white; vertical-align: top; font-size: 9px;">{{$export->total_cbm}}</td>
                    <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: top; font-size: 9px;">PO NO</td>
                </tr>

                <tr class="text-center">
                    <td colspan="3" style="font-weight: bold; border: 1px solid white; border-left: 1px solid black; vertical-align: top; font-size: 9px;">H.S.CODE:</td>
                    <td colspan="3" style="font-weight: bold; border: 1px solid white; vertical-align: top; font-size: 9px;">{{$export->hs_code}}</td>
                    <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: top; font-size: 9px;">SUPPLIER ITEM NO</td>
                </tr>
                <tr class="text-center">
                    <td  style="font-weight: bold; border: 1px solid black; border-right: 1px solid white; font-size: 9px; height:65px; ">
                       <br>
                        Notes :
                    </td>
                    <td colspan="9" style="font-weight: bold;  border: 1px solid black; border-left: 1px solid white; font-size: 8px; height:65px;">
                    <br>
                        The exporter of the products covered by this document customs identification number {{$export->shipping_bill_no}} declares that, except 
                         where otherwise clearly indicated, these products are of BANGLADESH preferential origin in accordance with the rules of origin of 
                         the Generalised Scheme of Preferences of the UK and that the origin criterion met is ‘W’ “{{$export->declaration_hscode}}”.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
