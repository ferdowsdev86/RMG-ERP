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
                            font-size: 30px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        {{strtoupper($export->hr_unit_name)}}
                    </th>
                </tr>
                <tr class="text-center">
                    <th
                        colspan="10"
                        style="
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
                        "
                    >
                        {{strtoupper($export->hr_unit_address)}}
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
                            font-size: 18px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        COMMERCIAL INVOICE
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th
                        colspan="3"
                        style="
                            text-align: left;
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
                        BUYER
                    </th>
                    <th
                        colspan="3"
                        style="
                            text-align: left;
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
                        BUYER BANK
                    </th>
                    <th
                        colspan="3"
                        style="
                            text-align: left;
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid white;
                            vertical-align: middle !important;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        Medici Invoice No:
                    </th>
                    <th
                        style="
                            text-align: right;
                            font-weight: bold;
                            border-left: 1px solid white;
                            border-right: 1px solid black;
                            border-top: 1px solid black;
                            border-bottom: 1px solid black;
                            vertical-align: middle !important;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        DATE:
                    </th>
                </tr>

                <tr class="text-center">
                    <th
                        colspan="3"
                        rowspan="6"
                        style="
                            text-align: left;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            vertical-align: middle !important;
                        "
                    >
                        {!! str_replace('&','&amp;' ,Str::upper($export->address)) !!}
                    </th>
                    <th
                        colspan="3"
                        rowspan="6"
                        style="
                            text-align: left;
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
                        {{strtoupper($export->lc_issue_bank)}} <br />
                        Account Name: MEDICI FASHON DMCC <br />
                        Account No: 023-525819-101 <br />
                        Swift Code: BBMEAEAD <br />
                        IBAN No: AE02 0200 0000 2352 5819 101 <br />
                        Currency: USD<br />
                    </th>
                    <th
                        colspan="3"
                        rowspan="2"
                        style="
                            text-align: left;
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid white;
                            vertical-align: middle !important;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        Manufacturer Invoice No. : {{strtoupper($export->invoice_no)}}
                    </th>

                    <th
                        rowspan="2"
                        style="
                            text-align: right;
                            font-weight: bold;
                            border-left: 1px solid white;
                            border-right: 1px solid black;
                            border-top: 1px solid white;
                            border-bottom: 1px solid black;
                            vertical-align: middle !important;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        DATE: {{$export->invoice_date}}
                    </th>
                </tr>

                <tr></tr>

                <tr class="text-center">
                    <th
                        colspan="3"
                        rowspan="2"
                        style="
                            text-align: left;
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid white;
                            vertical-align: middle !important;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            height: 20px;
                        "
                    >
                        {{ $export->lc_type == 2 ? 'LC' : 'SC'}} No : {{strtoupper($export->elc_no)}}
                    </th>
                    <th
                        rowspan="2"
                        style="
                            text-align: right;
                            font-weight: bold;
                            border-left: 1px solid white;
                            border-right: 1px solid black;
                            border-top: 1px solid black;
                            border-bottom: 1px solid black;
                            vertical-align: middle !important;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            height: 20px;
                        "
                    >
                        DATE: {{$export->elc_date}}
                    </th>
                </tr>

                <tr></tr>

                <tr class="text-center">
                    <th
                        colspan="3"
                        rowspan="2"
                        style="
                            text-align: left;
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid white;
                            vertical-align: middle !important;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        Exp No.: {{$export->exp_no }}
                    </th>
                    <th
                        rowspan="2"
                        style="
                            text-align: right;
                            font-weight: bold;
                            border-left: 1px solid white;
                            border-right: 1px solid black;
                            border-top: 1px solid black;
                            border-bottom: 1px solid black;
                            vertical-align: middle !important;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        DATE: {{$export->exp_date}}
                    </th>
                </tr>

                <tr></tr>

                <tr>
                    <th
                        colspan="3"
                        style="
                            text-align: left;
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
                        MANUFACTURER
                    </th>
                    <th
                        colspan="3"
                        style="
                            text-align: left;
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
                        MANUFACTURER BANK
                    </th>
                    <th
                        colspan="4"
                        style="
                            text-align: left;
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
                        SHIPMENT DETAILS :
                    </th>
                </tr>

                <tr>
                    <th
                        colspan="3"
                        style="
                            text-align: left;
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
                        {{ strtoupper($export->hr_unit_name)}} <br />
                        {{ strtoupper($export->hr_unit_address)}} <br />
                        {{ strtoupper($export->hr_unit_telephone)}}
                    </th>
                    <th
                        colspan="3"
                        style="
                            text-align: left;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            height: 160px;
                        "
                    >
                        {{$export->negotiating_bank }}<br />
                        {!! str_replace('&','&amp;' ,Str::upper($export->lc_bank_branch_address)) !!}<br />
                        <b>
                            Swift No: {{ $export->lc_bank_branch_swift_code }}<br />
                            Account No: {{ $export->lc_bank_branch_acc_no }}
                        </b>
                    </th>
                    <th
                        colspan="3"
                        style="
                            text-align: left;
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            height: 160px;
                        "
                    >
                        FORWARDER<br />
                        TRANSPORT METHOD<br />
                        BL/HAWB NO <br />
                        BL DATE<br />
                        SHIPMENT DATE<br />
                        PAYMENT TERM<br />
                        SHIPMENT TERM<br />
                        COUNTRY OF ORIGIN<br />
                        PORT/AIRPORT OF DEPARTURE<br />
                        PORT/AIRPORT OF DESTINATION<br />
                    </th>
                    <th
                        style="
                            text-align: left;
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
                            height: 160px;
                            text-transform: uppercase !important;
                        "
                    >
                        : {{ strtoupper($export->ship_company_name) }}<br />
                        : {{ strtoupper($export->shipping_mode_name) }}<br />
                        : {{ $export->bl_no ? strtoupper($export->bl_no) : 'TBC' }} <br />
                        : {{ $export->bl_date ? strtoupper($export->bl_date) : 'TBC' }} <br />
                        : {{ $export->vessel_sail ? strtoupper($export->vessel_sail) : 'TBC' }} <br />
                        : CAD 15 Days <br />
                        : {{ strtoupper($export->incoterm) }} {{ strtoupper($export->port_of_loading) }} PORT (INCOTERMS 2020) <br />
                        : BANGLADESH <br />
                        : {{ strtoupper($export->port_of_loading) }}, BANGLADESH <br />
                        : {{ strtoupper($export->port_name) }}, {{ strtoupper($export->destination) }} <br />
                    </th>
                </tr>

                <tr>
                    <th
                        colspan="3"
                        style="
                            text-align: left;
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
                        CONSIGNEE
                    </th>
                    <th
                        colspan="3"
                        style="
                            text-align: left;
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
                        CONSIGNEE BANK
                    </th>
                    {{--
                    <th
                        colspan="2"
                        style="
                            text-align: left;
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
                        NOTIFY 1
                    </th>
                    <th
                        colspan="2"
                        style="
                            text-align: left;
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
                        NOTIFY 2
                    </th>
                    --}} @if (count($export->notify_party_contacts) > 0) @foreach ($export->notify_party_contacts as $key => $party)
                    <th
                        colspan="2"
                        style="
                            text-align: left;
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
                        NOTIFY {{$key+1}}
                    </th>

                    @endforeach @else
                    <th
                        colspan="4"
                        style="
                            text-align: left;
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
                        NOTIFY 1
                    </th>
                    @endif
                </tr>

                <tr>
                    <th
                        colspan="3"
                        style="
                            text-align: left;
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
                        {{-- {!! str_replace('&','&amp;' ,Str::upper($export->np_address)) !!}<br /> --}}
6PM GMBH <br>
MAINZER LANDSTR. 33<br>
60329 FRANKFURT A. M.<br>
GERMANY<br>
VAT:DE332145080
                   
                    </th>
                    <th
                        colspan="3"
                        style="
                            text-align: left;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    ></th>

                    @if (count($export->notify_party_contacts) > 0) @foreach ($export->notify_party_contacts as $key => $party)
                    <th
                        colspan="2"
                        style="
                            text-align: left;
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
                        {!! str_replace('&','&amp;' , Str::upper($party->address)) !!}
                    </th>

                    @endforeach @else
                    <th
                        colspan="4"
                        style="
                            text-align: left;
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
                        NOTIFY 1
                    </th>
                    @endif
                </tr>

                <tr>
                    <th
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
                        PO NO.
                    </th>
                    <th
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
                        STYLE NO.
                    </th>
                    <th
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
                        SNIPES PO
                    </th>
                    <th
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
                        colspan="2"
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
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    >
                        HS CODE
                    </th>
                    <th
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
                        SHIPPED <br />
                        QTY (CTN)
                    </th>
                    <th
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
                        SHIPPED <br />
                        QTY (PCS)
                    </th>
                    <th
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
                        UNIT PRICE(USD)
                    </th>
                    <th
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
                        TOTAL AMOUNT <br />
                        (USD)
                    </th>
                </tr>

                {{-- ///Start/// --}} @foreach ($export->po_info as $key => $value)
                <tr class="text-center">
                    <td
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
                        {{$value->po_no}}
                    </td>
                    <td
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
                        {{$value->stl_no}}
                    </td>
                    <td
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
                        {{$value->sl_no}}
                    </td>
                    <td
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
                        {{strtoupper($value->fabric_description)}}
                    </td>

                    <td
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
                        {{$value->hs_code}}
                    </td>
                    <td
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
                        {{ $value->carton_qty ? $value->carton_qty : 0 }}
                    </td>

                    <td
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
                        {{$value->inv_qty}}
                    </td>
                    <td
                        style="
                            text-align: right;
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
                        $ {{$value->unit_price}}
                    </td>
                    <td
                        style="
                            text-align: right;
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
                        $ {{$value->value}}
                    </td>
                </tr>

                @endforeach

                <tr class="text-center">
                    <td
                        colspan="5"
                        style="
                            text-align: right;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    ></td>
                    <td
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
                        TOTAL UNIT
                    </td>
                    <td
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
                    ></td>
                    <td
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
                    ></td>
                    <td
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
                        USD
                    </td>
                    <td
                        style="
                            text-align: right;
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
                        $ {{$export->invoice_value}}
                    </td>
                </tr>

                <tr class="text-center">
                    <td
                        colspan="6"
                        style="
                            text-align: left;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            text-transform: uppercase !important;
                        "
                    >
                        AMOUNT IN WORDS: USD {{strtoupper($export->total_invoice_value_in_words)}}
                    </td>
                    <td
                        colspan="3"
                        style="
                            text-align: left;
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
                        TOTAL AMOUNT DUE (USD)
                    </td>
                    <td
                        style="
                            text-align: left;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    ></td>
                </tr>

                <tr class="text-center">
                    <td
                        colspan="10"
                        style="
                            text-align: left;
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
                        REX DECLARATION
                    </td>
                </tr>
                @if($export->decleration == true)
                <tr>
                    <td
                        colspan="10"
                        style="border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height: 50px;"
                    >
                        @if ($export->hr_unit_id == 1) The Exporter "MBM GARMENTS LTD." having the REX number "{{ $export->decleration_data->rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                        indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union and that the origin criterion in "W" HS CODE {{
                        $export->hs_code }} @elseif ($export->hr_unit_id == 2) The Exporter "Cutting Edge Industries Ltd." having the REX number "{{ $export->decleration_data->rex_no }}" dt. {{ $export->decleration_data->rex_date }} of the
                        products covered by this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of
                        Preferences of European Union and that the origin criterion in "W" HS CODE {{ $export->hs_code }} @elseif ($export->hr_unit_id == 3) The Exporter "ABSOLUTE QUALITY WEAR LTD." having the REX number "{{
                        $export->decleration_data->rex_no }}" of the products covered by this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according to the rules of
                        origin of the Generalized System of Preferences of European Union and that the origin criterion in "W" HS CODE {{ $export->hs_code }} @endif
                    </td>
                </tr>
                @endif
                <tr class="text-center">
                    <td
                        colspan="3"
                        style="
                            text-align: left;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            height: 100px;
                        "
                    >
                        TOTAL NO. OF PCS <br />
                        TOTAL NO. OF CARTONS <br />
                        TOTAL GROSS WEIGHT <br />
                        TOTAL NET WEIGHT <br />
                        TOTAL VOLUME <br />
                        DIMENSION OF BOXES <br />
                    </td>
                    <td
                        colspan="5"
                        style="
                            text-align: left;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            height: 100px;
                        "
                    >
                        : {{$export->total_invoice_qty}} PCS<br />
                        : {{$export->total_ctn_qty}} CTN<br />
                        : {{$export->total_gross_weight}} KGS<br />
                        : {{$export->total_net_weight}} KGS<br />
                        : {{$export->total_cbm}} CBM<br />
                        : {{$export->carton_measurement}}<br />
                    </td>
                    <td
                        colspan="2"
                        style="
                            text-align: left;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    ></td>
                </tr>
                <tr class="text-center">
                    <td
                        colspan="8"
                        style="
                            text-align: left;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                        "
                    ></td>

                    <td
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
                        Signature &amp; Date
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
{{-- @php dd('🤪🤪🤪',$export); @endphp --}}
