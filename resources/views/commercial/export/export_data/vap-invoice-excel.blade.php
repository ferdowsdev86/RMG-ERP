<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
                <tr class="text-center">
                    <th
                        colspan="10"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border-left: 1px solid black;
                            border-right: 1px solid black;
                            border-top: 1px solid black;
                            border-bottom: 1px solid white;
                            vertical-align: middle;
                            font-size: 20px;
                            
                        "
                    >
                        {{$export->hr_unit_name}}
                    </th>
                </tr>
                <tr class="text-center">
                    <th
                        colspan="10"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: middle;
                            font-size: 12px;
                            
                        "
                    >
                        COMMERCIAL INVOICE
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr class="text-center">
                    <th
                        colspan="5"
                        rowspan="3"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        01.SHIPPER/EXPORTER: <br />
                        {{strtoupper($export->hr_unit_name)}} <br />
                        {{strtoupper($export->hr_unit_address)}}
                    </th>
                    <th
                        colspan="3"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid white;
                            border-bottom: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                            
                        "
                    >
                        10. INVOICE NO.: {{$export->invoice_no}}
                    </th>
                    <th
                        colspan="2"
                        style="
                            text-align: right;
                            font-weight: bold;
                            border-left: 1px solid white;
                            border-right: 1px solid black;
                            border-top: 1px solid white;
                            border-bottom: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                            
                        "
                    >
                        DATE: {{$export->invoice_date}}
                    </th>
                </tr>
                <tr class="text-center">
                    <th
                        colspan="3"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid white;
                            border-top: 1px solid white;
                            border-bottom: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                            
                        "
                    >
                        11. CONT. NO.: {{strtoupper($export->elc_no)}}
                    </th>
                    <th
                        colspan="2"
                        style="
                            text-align: right;
                            font-weight: bold;
                            border-left: 1px solid white;
                            border-right: 1px solid black;
                            border-top: 1px solid white;
                            border-bottom: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                            
                        "
                    >
                        DATE: {{$export->elc_date}}
                    </th>
                </tr>
                <tr class="text-center">
                    <th
                        colspan="3"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-left: 1px solid white;
                            border-right: 1px solid white;
                            border-top: 1px solid white;
                            border-bottom: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                            
                        "
                    >
                        12. EXP NO.: {{$export->exp_no}}
                    </th>
                    <th
                        colspan="2"
                        style="
                            text-align: right;
                            font-weight: bold;
                            border-left: 1px solid white;
                            border-right: 1px solid black;
                            border-top: 1px solid white;
                            border-bottom: 1px solid black;
                            vertical-align: middle;
                            font-size: 9px;
                            
                        "
                    >
                        DATE: {{$export->exp_date}}
                    </th>
                </tr>

                <tr class="text-center">
                    <th
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        02. FOR ACCOUNT AND RISK OF: <br />
                        {!!str_replace('&','&amp;',Str::upper($export->address)) !!}
                    </th>
                    <th
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        13. NAME &amp; ADDRESS OF NEGOTIATING BANK :<br />
                        {{strtoupper($export->negotiating_bank)}} <br />
                        {!! str_replace('&','&amp;' ,Str::upper($export->lc_bank_branch_address)) !!} <br />
                        A/C # {{strtoupper($export->lc_bank_branch_acc_no)}} <br />
                        SWIFT # {{strtoupper($export->lc_bank_branch_swift_code)}}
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
                            
                            height: 80px;
                        "
                    >
                        03. NOTIFY PARTY AND CONSIGNEE : {!! str_replace('&','&amp;' ,Str::upper($export->np_address)) !!}
                    </td>
                    <td
                        colspan="5"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                            height: 80px;
                        "
                    >
                        14. PAYMENT MODE: <br />
                        TT PAYMENT AGAINST COPY OF BILL OF LADING
                    </td>
                </tr>

                <tr>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        04. TERMS OF DELIVIRY: {{strtoupper($export->incoterm)}}, BANGLADESH
                    </td>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        15. CONSIGNMENT OF : READYMADE GARMENTS.
                    </td>
                </tr>

                <tr>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        05. PORT OF LOADING: {{strtoupper($export->port_of_loading)}}, BANGLADESH
                    </td>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        16. DESPATCH: BY {{strtoupper($export->shipping_mode_name)}}
                    </td>
                </tr>
                <tr>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        06. PORT OF DELIVERY: {{$export->port_name}}
                    </td>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        17. CONTAINER NO.:
                    </td>
                </tr>
                <tr>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        07. FEEDER VESSEL: {{$export->feeder_vessel}}
                    </td>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        18. SEAL NO:
                    </td>
                </tr>
                <tr>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        08. SHIPPED ON BOARD:
                    </td>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        19. CARGO GROSS WEIGHT: {{$export->total_gross_weight}} KGS
                    </td>
                </tr>
                <tr>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        09. BILL OF LOADING NO: {{$export->bl_no}}
                    </td>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        20. CARGO VOLUME: {{$export->total_cbm}} CBM
                    </td>
                </tr>
                <tr class="text-center">
                    <th
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    >
                        ITEM NO.
                    </th>
                    <th
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                        colspan="3"
                    >
                        DESCRIPTION OF GOODS
                    </th>
                    <th
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    >
                        PO NUMBER
                    </th>

                    <th
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    >
                        HS CODE NO.:
                    </th>
                    <th
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    >
                        CTN QNTY
                    </th>
                    <th
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    >
                        QUANTITY
                    </th>
                    <th
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    >
                        UNIT PRICES ( FOB CTG.)
                    </th>
                    <th
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    >
                        AMOUNT
                    </th>
                </tr>
                @foreach ($export->po_info as $key => $value)
                <tr class="text-center">
                    <td
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    >
                        {{$value->stl_no}}
                    </td>
                    <td
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                        colspan="3"
                    >
                        {{$value->garment_description}}
                    </td>
                    <td
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    >
                        {{$value->po_no}}
                    </td>
                    <td
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    >
                        {{$value->hs_code}}
                    </td>
                    <td
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    >
                        {{$value->carton_qty}}
                    </td>
                    <td
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    >
                        {{$value->inv_qty}} PCS
                    </td>

                    <td
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    >
                        US$ {{$value->unit_price}} /PC
                    </td>

                    <td
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    >
                        US$ {{number_format((float)$value->value, 2, '.', '')}}
                    </td>
                </tr>

                @endforeach

                <tr class="text-center">
                    <td
                        colspan="6"
                        style="
                            text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    ></td>
                    <td
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    ></td>
                    <td
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    ></td>
                    <td
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    ></td>
                    <td
                        style="
                            text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    ></td>
                </tr>

                <tr class="text-center">
                    <td
                        colspan="6"
                        style="
                            text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    >
                        TOTAL:
                    </td>
                    <td
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    >
                        {{$export->total_ctn_qty}}
                    </td>
                    <td
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    >
                        {{$export->total_invoice_qty}} PCS
                    </td>
                    <td
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    ></td>
                    <td
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    >
                        US$ {{ number_format((float)$export->invoice_value, 2, '.', '')}}
                    </td>
                </tr>

                <tr class="text-center">
                    <td
                        colspan="10"
                        style="
                            text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                        "
                    ></td>
                </tr>

                @if($export->decleration == true)
                <tr>
                    <td
                        colspan="10"
                        style="
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                            height: 50px;
                            font-weight: bold;
                        "
                    >
                        @if ($export->hr_unit_id == 1) The Exporter "MBM GARMENTS LTD." having the REX number "{{ $export->decleration_data->rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                        indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union and that the origin criterion in "W" {{ $export->hs_code }}
                        @elseif ($export->hr_unit_id == 2) The Exporter "Cutting Edge Industries Ltd." having the REX number "{{ $export->decleration_data->rex_no }}" dt. {{ $export->decleration_data->rex_date }} of the products covered by
                        this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union
                        and that the origin criterion in "W" {{ $export->hs_code }} @elseif ($export->hr_unit_id == 3) The Exporter "ABSOLUTE QUALITY WEAR LTD." having the REX number "{{ $export->decleration_data->rex_no }}" of the products
                        covered by this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of
                        European Union and that the origin criterion in "W" {{ $export->hs_code }} @endif
                        <br />
                    </td>
                </tr>
                @endif
                <tr class="text-center">
                    <td
                        colspan="3"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        SHIPPING MARKS:
                    </td>
                    <td
                        colspan="7"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        FABRICATION : {{$export->fabric_description}}
                    </td>
                </tr>

                <tr class="text-center">
                    <td
                        colspan="3"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                            height: 140px;
                        "
                    >
                        P.O. NUMBER : <br />
                        STYLE NO : <br />
                        DESCRIPTION : <br />
                        COLOUR : <br />
                        SIZE : <br />
                        QUANTITY : <br />
                        MONTH/YEAR : <br />
                        CARTON NUMBER :
                    </td>
                    <td
                        colspan="7"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            
                            height: 140px;
                        "
                    >
                        <br />
                        <br />
                        <br />
                        TOTAL US DOLLARS : {{strtoupper($export->total_invoice_value_in_words)}}
                        <br />
                        <br />
                        <br />
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
