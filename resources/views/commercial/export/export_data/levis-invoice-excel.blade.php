
@if($export->mr_buyer_b_id == 68 && $export->lsa_status == 1)
<table class="table table-bordered"  style="width: 100% !important;">
    <tbody>
        <tr class="text-center">
            <th colspan="11" style="
                    text-align: center;
                    font-weight: bold;
                    border: 1px solid white;
                    vertical-align: middle;
                    font-size: 30px;
                    margin-top: 0px !important;
                    margin-bottom: 0px !important;
                    padding-top: 0px !important;
                    padding-bottom: 0px !important;
                ">
                {{$export->hr_unit_name}}
            </th>
        </tr>
        <tr class="text-center">
            <th colspan="11" style="
                    text-align: center;
                    font-weight: bold;
                    border: 1px solid white;
                    vertical-align: middle;
                    font-size: 10px;
                    margin-top: 0px !important;
                    margin-bottom: 0px !important;
                    padding-top: 0px !important;
                    padding-bottom: 0px !important;
                ">
                {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->hr_unit_address))!!}
            </th>
        </tr>
        <tr class="text-center">
            <th colspan="11" style="
                    text-align: center;
                    font-weight: bold;
                    border-bottom: 1px solid black;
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
        <tr>
            <td rowspan="3" colspan="6"
                style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;border: 1px solid black;
                    border-right: 1px solid white;"
                width="50%">
                <p style="margin:0;margin-bottom:2px;"><b
                        style="text-decoration:underline;text-decoration-thickness: 1.2px;text-transform:uppercase;">{{Str::upper('Manufacturer / Exporter:')}}</b>
                </p>
                <p style="margin:0;">
                    <b>
                        {{ $export->hr_unit_name }} <br>
                        {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->hr_unit_address)) !!}
                    </b>
                </p>
            </td>
            <td style="border-left: 1px solid black;border-bottom:1px solid black;
                    border-right: 1px solid white;text-align:left;padding: 0px 5px 5px 5px;">
                <b>{{Str::upper('Invoice No.')}}</b></td>
            <td colspan="2"
                style="border-bottom:1px solid black;border-left: 1px solid white;border-right: 1px solid white;text-align:left;padding: 0px 5px 5px 5px;"><b>:
                    {{ $export->invoice_no }}</b></td>
            <td style="border-bottom:1px solid black;border-left: 1px solid white;border-right: 1px solid white;text-align:right;padding: 0px 5px 5px 5px;">
                <b>DATE</b></td>
            <td style="border-bottom:1px solid black;border-left: 1px solid white;border-right: 1px solid black;text-align:left;padding: 0px 5px 5px 5px;"><b>:
                    {{ $export->invoice_date }}</b></td>
        </tr>
        <tr>
            <td style="border-bottom:1px solid black;border-left: 1px solid black;border-right: 1px solid white;border-top:1px solid white;text-align:left;padding: 5px;"><b>EXP NO.</b></td>
            <td colspan="2" style="border-bottom:1px solid black;border-left: 1px solid white;border-right: 1px solid white;border-top:1px solid white;text-align:left;padding: 5px;"><b>:{{ $export->exp_no }}</b></td>
            <td style="border-bottom:1px solid black;border-left: 1px solid white;border-right: 1px solid white;border-top:1px solid white;text-align:right;padding: 5px;"><b>DATE</b></td>
            <td style="border-bottom:1px solid black;border-left: 1px solid white;border-right: 1px solid black;border-top:1px solid white;text-align:left;padding: 5px;"><b>: {{ $export->exp_date }}</b></td>
        </tr>
        <tr>
            <td style="border-bottom:1px solid black;border-left: 1px solid black;
                    border-right: 1px solid white;border-top:1px solid white;text-align:left;padding: 5px 5px 0px 5px;">
                <b>{{ $export->lc_type == 2 ?  'L/C NO.':'CONTRACT NO.' }}</b></td>
            <td colspan="2"
                style="border-bottom:1px solid black;border-left: 1px solid white;border-right: 1px solid white;border-top:1px solid white;text-align:left;padding: 5px 5px 0px 5px;">
                <b>: {{ $export->elc_no }}</b></td>
            <td style="border-bottom:1px solid black;border-left: 1px solid white;border-right: 1px solid white;border-top:1px solid white;text-align:right;padding: 5px 5px 0px 5px;">
                <b>DATE</b></td>
            <td style="border-bottom:1px solid black;border-left: 1px solid white;border-right: 1px solid black;border-top:1px solid white;text-align:left;padding: 5px 5px 0px 5px;"><b>:
                    {{ $export->elc_date }}</b></td>
        </tr>
        <tr>
            <td colspan="6"
                style="border: 1px solid black;text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;height:100px;"
                >
                <p style="margin:0;margin-bottom:2px;"><b
                        style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{Str::upper('Negotiating
                        Bank:')}}</b></p>
                <p style="margin:0;">
                    <b>{{ $export->negotiating_bank }}</b><br>
                    <b>{!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->lc_bank_branch_address)) !!}</b>

                </p>
            </td>
            <td colspan="5"
                style="border: 1px solid black;text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;height:100px;">
                <p style="margin:0;margin-bottom:2px;"><b
                        style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">{{ $export->lc_type == 2 ?  'L/C':'CONTRACT' }}
                        ISSUING BANK:</b></p>
                <p style="margin:0;">
                    <b>{{ Str::upper($export->lsa_bank_name) }}</b><br>
                    <b>{!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->lsa_bank_branch_address)) !!}</b>
                </p>
            </td>
        </tr>
        {{-- @dd($export->delivery_address,$export->notify_party_contacts) --}}
        <tr>
            <td colspan="6" style="border: 1px solid black;text-transform:uppercase;vertical-align:top !important;padding: 5px;height:100px;">
                <p style="margin:0;margin-bottom:2px;">
                    <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">BUYER ADDRESS:</b>
                </p>
                <p style="margin:0;">
                    <b>{!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->apparel_address)) !!}</b>
                </p>
            </td>
            <td rowspan="2" colspan="5"
                style="border: 1px solid black;text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;">
                <p style="margin:0;margin-bottom:2px;"><b
                        style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">NOTIFY PARTY:</b>
                </p>
                <p style="margin:0;">
                    <b>{!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->np_address)) !!}</b>
                </p>
                @if($export->delivery_address && count($export->notify_party_contacts) === 0)
                <br>
                <p style="margin:0;margin-bottom:2px;"><b
                    style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">SHIP TO:</b></p>
                <p style="margin:5px 0;font-weight: bold;" class="custom-address">{!!
                str_replace(['&NBSP;','&','Perú;','logístico'],['','&amp;','Per&uacute;;','log&iacute;stico'] ,Str::upper($export->delivery_address)) !!}</p>
                @endif
                @if(!$export->delivery_address && count($export->notify_party_contacts) > 0)
                    @foreach($export->notify_party_contacts as $i => $party)
                    <br>
                    <p style="margin:0;margin-bottom:2px;"><b
                            style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">ALSO NOTIFY PARTY
                            {{ count($export->notify_party_contacts) > 1 ? $i+1 : '' }}:</b></p>
                    <p style="margin:0 0 5px 0;font-weight: bold;" class="custom-address">{!!
                        str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($party->address)) !!}</p>
                    @endforeach
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="6" style="border: 1px solid black;text-transform:uppercase;vertical-align:top !important;padding: 5px;height:100px;">
                <p style="margin:0;margin-bottom:2px;">
                    <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">ULTIMATE BUYER NAME &amp; ADDRESS:</b>
                </p>
                <p style="margin:0;">
                    <b>{!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->address)) !!}</b>
                </p>
            </td>
        </tr>
        @if($export->delivery_address && count($export->notify_party_contacts) > 0)
        <tr>
            <td colspan="6" style="border: 1px solid black;text-transform:uppercase;vertical-align:top !important;padding: 5px;height:120px;">
                <p style="margin:0;margin-bottom:2px;"><b
                        style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">SHIP TO:</b></p>
                <p style="margin:5px 0;font-weight: bold;" class="custom-address">{!!
                    str_replace(['&NBSP;','&','Per&uacute;;','log&iacute;stico'],['','&amp;','Peru','logistico'] ,Str::upper($export->delivery_address)) !!}</p>
            </td>
            <td colspan="5" style="border: 1px solid black;text-transform:uppercase;vertical-align:top !important;padding: 5px;height:120px;">
                @foreach($export->notify_party_contacts as $i => $party)
                <p style="margin:0;margin-bottom:2px;"><b
                        style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">ALSO NOTIFY PARTY
                        {{ count($export->notify_party_contacts) > 1 ? $i+1 : '' }}:</b></p>
                <p style="margin:0 0 5px 0;font-weight: bold;" class="custom-address">{!!
                    str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($party->address)) !!}</p>
                @endforeach
            </td>
        </tr>
        @endif
        <tr>
            <td width="25%" colspan="3"
                style="border: 1px solid black;text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>{{Str::upper('Country
                    of Origin : Bangladesh')}}</b></td>
            <td width="25%" colspan="3"
                style="border: 1px solid black;text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;"><b>PORT OF
                    LOADING : {{ Str::upper($export->port_of_loading) }}</b></td>
            <td colspan="2"
                style="border: 1px solid black;text-align:left;border-top:0px;border-right:0px;text-transform:uppercase;padding:5px;">
                <b>SHIPMENT MODE : {{ Str::upper($export->shipping_mode_name) }}</b></td>
            <td colspan="3" style="border: 1px solid black;text-align:left;border-top:0px;text-transform:uppercase;padding:5px;"><b>INCO TERM :
                    {{ Str::upper($export->incoterm) }}</b></td>
        </tr>
        <tr>
            <td colspan="3" style="border: 1px solid black;text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>FINAL
                    DESTINATION : {{ Str::upper($export->destination) }}</b></td>
            <td colspan="3" style="border: 1px solid black;text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>PORT OF
                    DISCHARGE : {{ Str::upper($export->port_name) }}</b></td>
            <td colspan="2" style="border: 1px solid black;text-align:left;border-right:0px;text-transform:uppercase;padding:5px;"><b>FEEDER VSL
                    : {{ $export->feeder_vessel }} {{ $export->feeder_voyage_no }}</b></td>
            <td colspan="3" style="border: 1px solid black;text-align:left;text-transform:uppercase;padding:5px;"><b>SAILING ON/OR ABOUT :
                    {{ $export->vessel_sail }}</b></td>
        </tr>

        <tr>
            <th style="border: 1px solid black;text-align:center;border-top:0px;text-transform:uppercase;white-space:nowrap;"><b>PO NO.</b></th>
            <th  style="border: 1px solid black;text-align:center;border-top:0px;text-transform:uppercase;white-space:nowrap;"><b>MATERIAL</b></th>
            <th  style="border: 1px solid black;text-align:center;border-top:0px;text-transform:uppercase;white-space:nowrap;"><b>HANGER</b></th>
            <th style="border: 1px solid black;text-align:center;border-top:0px;text-transform:uppercase;white-space:nowrap;"><b>DESCRIPTION OF GOODS</b></th>
            <th  style="border: 1px solid black;text-align:center;border-top:0px;text-transform:uppercase;white-space:nowrap;"><b>FABRIC COMPOSITION</b>
            </th>
            <th style="border: 1px solid black;text-align:center;border-top:0px;text-transform:uppercase;white-space:nowrap;"><b>HS CODE</b></th>
            <th  style="border: 1px solid black;text-align:center;border-top:0px;text-transform:uppercase;white-space:nowrap;"><b>CARTON QTY</b></th>
            <th style="border: 1px solid black;text-align:center;border-top:0px;text-transform:uppercase;white-space:nowrap;"><b>QUANTITY <br>(PCS)</b>
            </th>
            <th style="border: 1px solid black;text-align:center;border-top:0px;text-transform:uppercase;white-space:nowrap;"><b>UNIT PRICE <br> FOC/PC
                </b></th>
            <th  colspan="2"
                style="border: 1px solid black;text-align:center;border-top:0px;text-transform:uppercase;white-space:nowrap;"><b>AMOUNT FOB
                    {{ $export->currency_name }} </b></th>
        </tr>

        @foreach($export->po_info as $po)
        <tr>
            <td style="border: 1px solid black;text-align:center;white-space:nowrap;" class="pt-6">{{ $po->po_no }}{{ $po->sl_no ? ('-'+$po->sl_no) : '' }}</td>
            <td style="border: 1px solid black;text-align:center;white-space:nowrap;" class="pt-6">{{ $po->pc9}}</td>
            <td style="border: 1px solid black;text-align:center;white-space:nowrap;" class="pt-6">{{ $po->hanger_status }}</td>
            <td style="border: 1px solid black;text-align:left;padding-left:3px;padding-right:3px;white-space:nowrap;" class="pt-6">{{ Str::upper($po->garment_description) }}
            </td>
            <td style="border: 1px solid black;text-align:left;padding-left:3px;padding-right:3px;white-space:nowrap;" class="pt-6">{{ Str::upper($po->fabric_description) }}
            </td>
            <td style="border: 1px solid black;text-align:center;white-space:nowrap;" class="pt-6">{{ $po->hs_code }}</td>
            <td style="border: 1px solid black;text-align:center;white-space:nowrap;" class="pt-6">{{ $po->carton_qty ? $po->carton_qty : 0 }}</td>
            <td style="border: 1px solid black;text-align:center;white-space:nowrap;" class="pt-6">{{ $po->inv_qty }}</td>
            <td style="border: 1px solid black;text-align:right;padding-right:3px;white-space:nowrap;" class="pt-6">{{ $export->currency_symbol }}
                {{ number_format($po->unit_price,2,'.','') }}</td>
            <td colspan="2" style="border: 1px solid black;text-align:right;padding-right:3px;white-space:nowrap;" class="pt-6">{{ $export->currency_symbol }}
                {{ number_format($po->value,2,'.','') }}</td>
        </tr>
        @endforeach

        <tr>
            <td style="border: 1px solid black;text-align:right;" colspan="6"><b>TOTAL</b></td>
            <td style="border: 1px solid black;text-align:center;"><b>{{ $export->total_ctn_qty }}</b></td>
            <td style="border: 1px solid black;text-align:center;"><b>{{ $export->total_invoice_qty }}</b></td>
            <td style="border: 1px solid black;text-align:center;"></td>
            <td colspan="2" style="border: 1px solid black;text-align:right;padding-right:3px;"><b>{{ $export->currency_symbol }}
                    {{ number_format($export->total_invoice_value,2,'.','') }}</b></td>
        </tr>
        <tr>
            <td colspan="11" style="text-transform:uppercase;border: 1px solid black;text-align:center;">
                <b>INVOICE VALUE IN WORDS: U.S. DOLLARS {{ strtoupper($export->total_invoice_value_in_words) }}</b>
            </td>
        </tr>
        @if($export->country_id == 231)
        <tr>
            <td colspan="11" style="text-transform:uppercase;border: 1px solid black;text-align:center;">
                <b>THE SUBJECT MERCHANDISE CAN ONLY BE SENT TO THE UNITED STATES</b>
            </td>
        </tr>
        <tr>
            <td colspan="11" style="text-transform:uppercase;border: 1px solid black;text-align:center;">
                <b>THE SUBJECT PRODUCTS ARE INTNEDED TO BE ADMITED TO A UNITED STATES FOREIGN TRADE ZONE</b>
            </td>
        </tr>
        @endif
        <tr>
            <td width="20%" colspan="2"
                style="border-left: 1px solid black;border-right:1px solid white;border-bottom:1px solid white;text-align:left;padding-top:5px;padding-left:5px;text-transform:uppercase;">
                <b>{{Str::upper('Total Gross Weight')}}</b></td>
            <td colspan="9"
                style="border-right: 1px solid black;border-left:1px solid white;border-bottom:1px solid white;text-align:left;padding-top:5px;text-transform:uppercase;">
                <b>: {{ number_format($export->total_gross_weight ?? 0,2,'.','') }} KG</b></td>
        </tr>
        <tr>
            <td width="20%" colspan="2"
                style="border-left: 1px solid black;border-right:1px solid white;border-top:1px solid white;border-bottom:1px solid white;text-align:left;padding-left:5px;text-transform:uppercase;">
                <b>{{Str::upper('Total Net Weight')}}</b></td>
            <td colspan="9"
                style="border-right: 1px solid black;border-left:1px solid white;border-top:1px solid white;border-bottom:1px solid white;text-align:left;text-transform:uppercase;"><b>:
                    {{ number_format($export->total_net_weight ?? 0,2,'.','') }} KG</b></td>
        </tr>
        <tr>
            <td width="20%" colspan="2"
                style="border-left: 1px solid black;border-right:1px solid white;border-top:1px solid white;border-bottom:1px solid white;text-align:left;padding-left:5px;text-transform:uppercase;">
                <b>{{Str::upper('Total CBM')}}</b></td>
            <td colspan="9"
                style="border-right: 1px solid black;border-left:1px solid white;border-top:1px solid white;border-bottom:1px solid white;text-align:left;text-transform:uppercase;">
                <b>: {{ number_format($export->total_cbm ?? 0,2,'.','') }}</b></td>
        </tr>
        <tr>
            <td width="20%" colspan="2"
                style="border-left: 1px solid black;border-right:1px solid white;border-top:1px solid white;text-align:left;padding-left:5px;padding-bottom:5px;text-transform:uppercase;">
                <b>{{Str::upper('Carton Measurement')}}</b></td>
            <td colspan="9"
                style="border-right: 1px solid black;border-left:1px solid white;border-top:1px solid white;text-align:left;text-transform:uppercase;padding-bottom:5px;">
                <b>: {{ $export->carton_measurement }}</b></td>
        </tr>
        <tr>
            <td colspan="11" style="border: 1px solid black;padding:5px;text-transform:uppercase;height:100px;">
                <p style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;"><b>SHIPPING MARKS</b></p>
                <p style="margin:5px 0;">
                    <b>{{ strtoupper($export->destination) }}</b>
                </p>
                <p style="margin:0;"><b>C/NO:</b> </p>
                <p style="margin:0;"><b>MADE IN BANGLADESH</b> </p>
            </td>
        </tr>
    </tbody>
</table>
@else
<table class="table table-bordered" style="width: 100% !important;">
    <thead>
        <tr class="text-center">
            <th
                colspan="9"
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
                {{$export->hr_unit_name}}
            </th>
        </tr>
        <tr class="text-center">
            <th
                colspan="9"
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
                {{$export->hr_unit_address}}
            </th>
        </tr>
        <tr class="text-center">
            <th
                colspan="9"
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
        <tr class="text-center">
            <th
                colspan="4"
                rowspan="3"
                style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
            >
            @if($export->country_id==30)
            MANUFACTURER / EXPORTER / SELLER / SHIPPER: <br/>
            @else
            SHIPPERS/EXPORTER: <br />
            @endif

                {{$export->hr_unit_name}} <br />
                {{$export->hr_unit_address}}
            </th>
            <th
                colspan="3"
                style="
                    font-weight: bold;
                    border: 1px solid black;
                    border-right: 1px solid white;
                    vertical-align: middle;
                    font-size: 9px;
                    margin-top: 0px !important;
                    margin-bottom: 0px !important;
                    padding-top: 0px !important;
                    padding-bottom: 0px !important;
                "
            >
                INVOICE NO.: {{$export->invoice_no}}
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
                    margin-top: 0px !important;
                    margin-bottom: 0px !important;
                    padding-top: 0px !important;
                    padding-bottom: 0px !important;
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
                    vertical-align: middle;
                    font-size: 9px;
                    margin-top: 0px !important;
                    margin-bottom: 0px !important;
                    padding-top: 0px !important;
                    padding-bottom: 0px !important;
                "
            >
                EXP NO.: {{$export->exp_no}}
            </th>
            <th
                colspan="2"
                style="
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
                "
            >
                DATE: {{$export->exp_date}}
            </th>
        </tr>
        <tr class="text-center">
            <th
                colspan="3"
                style="
                    font-weight: bold;
                    border: 1px solid black;
                    border-right: 1px solid white;
                    vertical-align: middle;
                    font-size: 9px;
                    margin-top: 0px !important;
                    margin-bottom: 0px !important;
                    padding-top: 0px !important;
                    padding-bottom: 0px !important;
                "
            >
            {{ $export->lc_type == 2 ? 'L/C' : 'CONTRACT'}} NO.: {{strtoupper($export->elc_no)}}
            </th>
            <th
                colspan="2"
                style="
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
                "
            >
                DATE: {{$export->elc_date}}
            </th>
        </tr>

        @if($export->mr_buyer_b_id == 68 && $export->country_id == 10)
            <tr>
                <th colspan="4" style="font-weight: bold; border: 1px solid black; vertical-align: top;
                    font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important;
                    padding-top: 0px !important; padding-bottom: 0px !important;height:100px;"
                >
                <p style="margin: 0;">CONSIGNEE:</p>
                {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->np_address)) !!}
                </th>
                <th colspan="5"
                    style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                    margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                >
                    {{ $export->lc_type == 2 ? 'L/C' : 'CONTRACT'}} ISSUING BANK: <br>
                    {{strtoupper($export->lc_issue_bank)}} <br>
                {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->buyer_bank_branch_address)) !!}
                </th>
            </tr>
            @if(!$export->delivery_address && count($export->notify_party_contacts) == 0)
                <tr>
                    <td colspan="4"
                    style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                    margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                    >
                        APPLICANT ADDRESS: <br>
                        {!! str_replace(['&NBSP;','&'],['','&amp;'],Str::upper($export->address)) !!}
                    </td>
                    <td colspan="5"
                    style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                    margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                    >
                    <p style="margin:0;">NEGOTIATING BANK:</p>
                    {{strtoupper($export->negotiating_bank)}} <br>
                    {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->lc_bank_branch_address)) !!}
                    @if ($export->mr_buyer_b_id == 70)
                    <br>
                    SWIFT CODE : {{strtoupper($export->lc_bank_branch_swift_code)}} <br />
                    A/C NO - {{strtoupper($export->lc_bank_branch_acc_no)}}
                    @endif
                    </td>
                </tr>
            @endif
            @if($export->delivery_address && count($export->notify_party_contacts) > 0)
            <tr>
                <td colspan="4"
                style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                >
                    APPLICANT ADDRESS: <br>
                    {!! str_replace(['&NBSP;','&'],['','&amp;'],Str::upper($export->address)) !!}
                </td>
                <td colspan="5"
                style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                >
                NEGOTIATING BANK:
                {{strtoupper($export->negotiating_bank)}} <br>
                {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->lc_bank_branch_address)) !!}
                @if ($export->mr_buyer_b_id == 70)
                <br>
                SWIFT CODE : {{strtoupper($export->lc_bank_branch_swift_code)}} <br />
                A/C NO - {{strtoupper($export->lc_bank_branch_acc_no)}}
                @endif
                </td>
            </tr>
            <tr>
                <td colspan="4"
                style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                >
                    <p style="margin:0;">DELIVERY ADDRESS: </p>
                {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->delivery_address)) !!}
                </td>
                <td colspan="5"
                style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:{{80 * count($export->notify_party_contacts)}}px;"
                >
                    @foreach ($export->notify_party_contacts as $key => $party)
                    <p style="margin:0;">ALSO NOTIFY PARTY {{ count($export->notify_party_contacts) > 1 ? $key+1 : '' }}:</p>
                    {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($party->address)) !!}
                    @endforeach
                </td>
            </tr>
            @endif

            @if($export->delivery_address && count($export->notify_party_contacts) == 0)
            <tr>
                <td colspan="4"
                style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                >
                    APPLICANT ADDRESS: <br>
                    {!! str_replace(['&NBSP;','&'],['','&amp;'],Str::upper($export->address)) !!}
                </td>
                <td colspan="5" rowspan="2"
                style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                >
                NEGOTIATING BANK:<br>
                {{strtoupper($export->negotiating_bank)}} <br>
                {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->lc_bank_branch_address)) !!}
                @if ($export->mr_buyer_b_id == 70)
                <br>
                SWIFT CODE : {{strtoupper($export->lc_bank_branch_swift_code)}} <br />
                A/C NO - {{strtoupper($export->lc_bank_branch_acc_no)}}
                @endif
                </td>
            </tr>
            <tr>
                <td colspan="4"
                style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                >
                <p style="margin:0;">DELIVERY ADDRESS:</p>
                {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->delivery_address)) !!}
                </td>
            </tr>
            @endif

            @if(!$export->delivery_address && count($export->notify_party_contacts) > 0)
            <tr>
                <td colspan="4"
                style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                >
                    APPLICANT ADDRESS: <br>
                    {!! str_replace(['&NBSP;','&'],['','&amp;'],Str::upper($export->address)) !!}
                </td>
                <td colspan="5" rowspan="2"
                style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                >
                NEGOTIATING BANK:<br>
                {{strtoupper($export->negotiating_bank)}} <br>
                {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->lc_bank_branch_address)) !!}
                @if ($export->mr_buyer_b_id == 70)
                <br>
                SWIFT CODE : {{strtoupper($export->lc_bank_branch_swift_code)}} <br />
                A/C NO - {{strtoupper($export->lc_bank_branch_acc_no)}}
                @endif
                </td>
            </tr>
            <tr>
                <td colspan="4"
                style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                >
                @if(!$export->notify_party_contacts->isEmpty())
                @foreach ($export->notify_party_contacts as $key => $party)
                <p style="margin:0;">ALSO NOTIFY PARTY {{ count($export->notify_party_contacts) > 1 ? $key+1 : '' }}:</p>
                {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($party->address)) !!}
                @endforeach
                @endif
                </td>
            </tr>
            @endif
        @else
            <tr>
                <th
                    colspan="4"
                    style="font-weight: bold; border: 1px solid black; vertical-align: top;
                    font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important;
                    padding-top: 0px !important; padding-bottom: 0px !important;height:100px;"
                >
                    NEGOTIATING BANK:<br>
                    {{strtoupper($export->negotiating_bank)}} <br>
                {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->lc_bank_branch_address)) !!}
                @if ($export->mr_buyer_b_id == 70)
                <br>
                SWIFT CODE : {{strtoupper($export->lc_bank_branch_swift_code)}} <br />
                A/C NO - {{strtoupper($export->lc_bank_branch_acc_no)}}
                @endif
                </th>
                <th
                    colspan="5"
                    style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                    margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                >
                    {{ $export->lc_type == 2 ? 'L/C' : 'CONTRACT'}} ISSUING BANK: <br>
                    {{strtoupper($export->lc_issue_bank)}} <br>
                {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->buyer_bank_branch_address)) !!}
                </th>
            </tr>

            @if(!$export->delivery_address && count($export->notify_party_contacts) == 0)
                <tr>
                    <td colspan="4"
                    style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                    margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                    >
                        APPLICANT ADDRESS: <br>
                        {!! str_replace(['&NBSP;','&'],['','&amp;'],Str::upper($export->address)) !!}
                    </td>
                    <td colspan="5"
                    style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                    margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                    >
                        <p style="margin:0;">NOTIFY PARTY:</p>
                        {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->np_address)) !!}
                    </td>
                </tr>
            @endif

            @if($export->delivery_address && count($export->notify_party_contacts) > 0)
                <tr>
                    <td colspan="4"
                    style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                    margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                    >
                        APPLICANT ADDRESS: <br>
                    {!! str_replace(['&NBSP;','&'],['','&amp;'],Str::upper($export->address)) !!}
                    </td>

                    <td colspan="5"
                    style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                    margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:{{80 * count($export->notify_party_contacts)}}px;"
                    >
                        @foreach ($export->notify_party_contacts as $key => $party)
                        <p style="margin: 0;">ALSO NOTIFY PARTY {{ count($export->notify_party_contacts) > 1 ? $key+1 : '' }}:</p>
                        {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($party->address)) !!}
                        @endforeach
                    </td>
                </tr>

                <tr>
                    <td colspan="4"
                    style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                    margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                    >
                        <p style="margin: 0;">NOTIFY PARTY:</p>
                    {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->np_address)) !!}
                    </td>
                    <td colspan="5"
                    style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                    margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                    >
                        <p style="margin: 0;">DELIVERY ADDRESS:</p>
                    {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->delivery_address)) !!}
                    </td>
                </tr>
            @endif

            @if($export->delivery_address && count($export->notify_party_contacts) == 0)
                <tr>
                    <td colspan="4"
                    style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                    margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                    >
                        APPLICANT ADDRESS: <br>
                    {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->address)) !!}
                    </td>
                    <td colspan="5" rowspan="2"
                    style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                    margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                    >
                    <p style="margin: 0;">DELIVERY ADDRESS:</p>
                    {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->delivery_address)) !!}
                    </td>
                </tr>
                <tr>
                    <td colspan="4"
                    style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                    margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                    >
                    <p style="margin: 0;">NOTIFY PARTY:</p>
                    {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->np_address)) !!}
                    </td>
                </tr>
            @endif

            @if(!$export->delivery_address && count($export->notify_party_contacts) > 0)
                <tr>
                    <td colspan="4"
                    style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important;
                    margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                    >
                    APPLICANT ADDRESS:<br>
                    {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->address)) !!}
                    </td>
                    <td colspan="5" rowspan="2"
                    style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                    margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:{{80 * count($export->notify_party_contacts)}}px;"
                    >
                        @if(!$export->notify_party_contacts->isEmpty())
                        @foreach ($export->notify_party_contacts as $key => $party)
                        <p style="margin: 0;"> ALSO NOTIFY PARTY {{ count($export->notify_party_contacts) > 1 ? $key+1 : '' }}:</p>
                        {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($party->address)) !!}
                        @endforeach
                        @endif
                    </td>
                </tr>

                <tr>
                    <td colspan="4"
                    style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                    margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                    >
                        <p style="margin: 0;">NOTIFY PARTY:</p>
                        {!! str_replace(['&NBSP;','&'],['','&amp;'] ,Str::upper($export->np_address)) !!}
                    </td>
                </tr>
            @endif

        @endif

        @if($export->country_id==99)
        <tr class="text-center">
            <th
                colspan="9"
                style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
            >
                PAYMENT TERM: TT ADVANCE
            </th>
        </tr>
        @endif

        <tr class="text-center">
            <th
                colspan="2"
                style="font-weight: bold; border: 1px solid black; vertical-align: top;
                font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
            >
                COUNTRY OF ORIGIN : BANGLADESH
            </th>
            <th
                colspan="2"
                style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
            >
                PORT OF LOADING : {{strtoupper($export->port_of_loading)}}
            </th>
            <th
                colspan="3"
                style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
            >
                SHIPMENT MODE : {{strtoupper($export->shipping_mode_name)}}
            </th>
            <th
                colspan="2"
                style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                    margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
            >
                INCO TERM : {{strtoupper($export->incoterm)}}
            </th>
        </tr>

        <tr class="text-center">
            <th
                colspan="2"
                style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                    margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
            >
                FINAL DESTINATION : {{strtoupper($export->destination)}}
            </th>
            <th
                colspan="2"
                style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
            >
                PORT OF DISCHARGE : {{strtoupper($export->port_name)}}
            </th>
            <th
                colspan="3"
                style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
            >
                FEEDER VSL : {{strtoupper($export->feeder_vessel)}} {{strtoupper($export->feeder_voyage_no)}}
            </th>
            <th
                colspan="2"
                style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px;
                margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
            >
                SAILING ON/OR ABOUT : {{strtoupper($export->vessel_sail)}}
            </th>
        </tr>

        <tr class="text-center">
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
                MATERIAL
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
                FABRIC COMPOSITION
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
            {{ in_array($export->country_id,[30,283]) ? 'NCM CODE' :  'HS CODE'}}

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
                CARTON QTY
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
                QUANTITY(PCS)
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
                UNIT PRICE <br />
                FOB/PC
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
                AMOUNT <br />
                FOB USD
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
                {{$value->pc9}}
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
                {{$value->garment_description}}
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
                {{$value->fabric_description}}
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
                {{ $value->hs_code}}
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
                {{$value->carton_qty}}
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
                $ {{number_format((float)$value->value, 2, '.', '')}}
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
            >
                TOTAL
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
                {{$export->total_ctn_qty}}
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
                {{$export->total_invoice_qty}}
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
            {{-- <td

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
            ></td> --}}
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
                $ {{number_format((float)$export->total_invoice_value, 2, '.', '')}}
            </td>
        </tr>

        <tr class="text-center">
            <td
                colspan="9"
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
                INVOICE VALUE IN WORDS: U.S. DOLLARS {{strtoupper($export->total_invoice_value_in_words)}}
            </td>
        </tr>

        <tr class="text-center">
            <td
                colspan="9"
                style="
                    font-weight: bold;
                    border: 1px solid black;
                    vertical-align: top;
                    font-size: 9px;
                    margin-top: 0px !important;
                    margin-bottom: 0px !important;
                    padding-top: 0px !important;
                    padding-bottom: 0px !important;
                    height: 70px;
                "
            >
                TOTAL GROSS WEIGHT : {{$export->total_gross_weight}} KG <br />
                TOTAL NET WEIGHT : {{$export->total_net_weight}} KG <br />
                TOTAL CBM : {{$export->total_cbm}} <br />
                CARTON MEASUREMENT : {{$export->carton_measurement}}<br />
            </td>
        </tr>

        <tr class="text-center">
            <td
                colspan="9"
                style="
                    font-weight: bold;
                    border: 1px solid black;
                    vertical-align: top;
                    font-size: 9px;
                    margin-top: 0px !important;
                    margin-bottom: 0px !important;
                    padding-top: 0px !important;
                    padding-bottom: 0px !important;
                    height: 70px;
                "
            >
                SHIPPING MARKS <br />
                {{strtoupper($export->destination)}} <br />
                C/NO: <br />
                MADE IN BANGALDESH
            </td>
        </tr>

        <tr class="text-center">
            <td
                colspan="9"
                style="
                    font-weight: bold;
                    border: 1px solid white;
                    vertical-align: top;
                    font-size: 9px;
                    margin-top: 0px !important;
                    margin-bottom: 0px !important;
                    padding-top: 0px !important;
                    padding-bottom: 0px !important;
                    height: 50px;
                "
            ></td>
        </tr>
        @if($export->country_id==99)
        <tr class="text-center">
            <td
                colspan="2"
                style="
                    text-align: center;
                    font-weight: bold;
                    border: 1px solid white;
                    vertical-align: top;
                    font-size: 9px;
                    margin-top: 0px !important;
                    margin-bottom: 0px !important;
                    padding-top: 0px !important;
                    padding-bottom: 0px !important;
                "
            ></td>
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
                "
            >
                MRP BREAKDOWN:
            </td>
            <td
                colspan="2"
                style="
                    text-align: center;
                    font-weight: bold;
                    border: 1px solid white;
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
                colspan="2"
                style="
                    text-align: center;
                    font-weight: bold;
                        border: 1px solid white;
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
                STYLE NO.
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
                PO NO.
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
                QTY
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
                MRP-Rs/PCS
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
                TTL VALUE
            </td>
            <td
                colspan="2"
                style="
                    text-align: center;
                    font-weight: bold;
                    border: 1px solid white;
                    vertical-align: top;
                    font-size: 9px;
                    margin-top: 0px !important;
                    margin-bottom: 0px !important;
                    padding-top: 0px !important;
                    padding-bottom: 0px !important;
                "
            ></td>
        </tr>

        @foreach ($export->po_info as $key => $value)
        <tr class="text-center">
            <td
                colspan="2"
                style="
                    text-align: center;
                    font-weight: bold;
                    border: 1px solid white;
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
                RS {{$value->inr}}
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
                RS {{$value->inr_total}}
            </td>
            <td
                colspan="2"
                style="
                    text-align: center;
                    font-weight: bold;
                    border: 1px solid white;
                    vertical-align: top;
                    font-size: 9px;
                    margin-top: 0px !important;
                    margin-bottom: 0px !important;
                    padding-top: 0px !important;
                    padding-bottom: 0px !important;

                "
            ></td>
        </tr>
        @endforeach

        <tr class="text-center">
            <td
                colspan="2"
                style="
                    text-align: center;
                    font-weight: bold;
                        border: 1px solid white;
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
                TOTAL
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
                {{$export->total_invoice_qty}} PCS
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
                RS {{$export->inr_total}}
            </td>
            <td
                colspan="2"
                style="
                    text-align: center;
                    font-weight: bold;
                        border: 1px solid white;
                    vertical-align: top;
                    font-size: 9px;
                    margin-top: 0px !important;
                    margin-bottom: 0px !important;
                    padding-top: 0px !important;
                    padding-bottom: 0px !important;
                "
            ></td>
        </tr>
        @endif
    </tbody>
</table>
@endif

