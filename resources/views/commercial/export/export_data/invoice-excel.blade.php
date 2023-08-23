<div class="row fs-10 m-0">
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
                    </th>
                </tr>

                @if(!$export->delivery_address && count($export->notify_party_contacts) == 0)
                <tr>
                    <td colspan="4"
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
                    <td colspan="4"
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
                    <td colspan="4"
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
                    <td colspan="4"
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
                    <td colspan="4"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                     margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;">
                        NOTIFY PARTY: <br>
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
                        font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        COUNTRY OF ORIGIN : BANGLADESH
                    </th>
                    <th colspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                        margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        PORT OF LOADING : {{strtoupper($export->port_of_loading)}}
                    </th>
                    <th colspan="3"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                        margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
                        SHIPMENT MODE : {{strtoupper($export->shipping_mode_name)}}
                    </th>
                    <th colspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                         margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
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
                        ${{ ($export->view_type == 1) ? $value->value : $value->custom_total }}
                        @else
                        ${{ $value->value}}
                        @endif
                    </td>
                </tr>

                @endforeach

                <tr class="text-center">
                    <td colspan="4" style="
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
                        @if ($export->mr_buyer_b_id == 72)
                        ${{ ($export->view_type == 1) ? $export->total_invoice_value : $export->custom_total }}
                        @else
                        ${{ $export->total_invoice_value}}
                        @endif
                    </td>
                </tr>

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
</div>



