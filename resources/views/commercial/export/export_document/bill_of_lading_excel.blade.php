<html>

<table>
    <tbody>
        <tr valign="middle">
            <td colspan="12"
                style="text-transform: uppercase;font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ "BILL OF LADING DRAFT" }}
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style="font-weight: bold; font-size:9px;border:1px solid black;  background:#fff;text-align:center;text-transform: uppercase;">
                {{ "SHIPPER (FULL NAME & ADDRESS)" }}
            </td>
            <td colspan="2" rowspan="15" style="border:1px solid black;">
            </td>
            <td colspan="3" rowspan="1"
                style=" font-size:9px;border-left:1px solid black;border-top:1px solid black;border-bottom:1px solid black;  background:#fff; text-align:left;text-transform: uppercase !important;">
                {{ "CARRIER BL NO:" }}</td>
            <td colspan="3" rowspan="1"
                style=" font-size:9px;border-right:1px solid black;border-top:1px solid black;border-bottom:1px solid black;  background:#fff; text-align:left;text-transform: uppercase !important;">
                {{$export['export']->bl_no??null}}</td>
        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style="border-top:1px solid black; font-size:9px;border-right:1px solid black; border-left:1px solid black;  background:#fff;text-align:left; vertical-align: middle !important;">
                <p>{{$export['export']->hr_unit_name??null}}</p>
            </td>

            <td colspan="6" rowspan="1" style="border:1px solid black;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="3"
                style="border-bottom:1px solid black; font-size:9px;border-right:1px solid black; border-left:1px solid black;  background:#fff;text-align:left; vertical-align: middle !important;">

                <p>{{$export['export']->hr_unit_address??null}}</p>
            </td>

            <td colspan="6" rowspan="1"
                style="font-weight: bold;border:1px solid black; font-size:9px;  background:#fff;text-align:center; text-transform: uppercase;">
                {{"EXPORT REFERENCES"}}</td>

        </tr>
        <tr valign="middle">

            <td colspan="3" rowspan="1"
                style="border-top:1px solid black; border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                {{"INV NO:"}}</td>
            <td colspan="3" rowspan="1"
                style="border-top:1px solid black; border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                {{(string)$export['export']->invoice_no??null}}</td>
        </tr>
        <tr valign="middle">
            <td colspan="3" rowspan="1"
                style="border-top:1px solid black; border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                {{"INV DATE:"}}</td>
            <td colspan="3" rowspan="1"
                style="border-top:1px solid black; border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                {{$export['export']->invoice_date?date('d-m-Y',strTotime($export['export']->invoice_date)):null}}</td>
        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style="font-weight: bold;font-size:9px;border:1px solid black;  background:#fff;text-align:center;text-transform: uppercase;">

                <p>{{"CONSIGNEE : (FULL NAME & ADDRESS)"}}</p>
            </td>
            <td colspan="3" rowspan="1"
                style="border-top:1px solid black; border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                {{"EXP NO:"}}</td>
            <td colspan="3" rowspan="1"
                style="border-top:1px solid black; border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                {{ $export['export']->exp_no }}</td>
        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style="border-top:1px solid black; font-size:9px;border-right:1px solid black; border-left:1px solid black;  background:#fff;text-align:left; vertical-align: middle !important;">
                <p>{{"TO THE ORDER OF"}}</p>
            </td>
            <td colspan="3" rowspan="1"
                style="border-top:1px solid black; border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                {{"EXP DATE:"}}</td>
            <td colspan="3" rowspan="1"
                style="border-top:1px solid black; border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                {{$export['export']->exp_date?date('d-m-Y',strTotime($export['export']->exp_date)):null}}</td>
        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style="font-size:9px;border-right:1px solid black; border-left:1px solid black;  background:#fff;text-align:left; vertical-align: middle !important;">
                <p>{{$export['export']->bank_name}}</p>
            </td>
            <td colspan="3" rowspan="1"
                style="border-top:1px solid black; border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                @if ($export['export']->b_id=='51')
                {{"LC NO:"}}
                @else
                {{"CNT NO:"}}
                @endif
            </td>
            <td colspan="3" rowspan="1"
                style="border-top:1px solid black; border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                {{$export['export']->lc_contract_no??null}}</td>
        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="3"
                style="font-size:9px;border-right:1px solid black; border-left:1px solid black; border-bottom:1px solid black; background:#fff;text-align:left; vertical-align: middle !important;">
                {!! str_replace('&','&amp;' ,Str::upper($export['export']->bank_branch_address)) ?? '' !!}

            </td>
            <td colspan="3" rowspan="1"
                style="border-top:1px solid black; border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                @if ($export['export']->b_id=='51')
                {{"LC DATE:"}}
                @else
                {{"CNT DATE:"}}
                @endif
            </td>
            <td colspan="3" rowspan="1"
                style="border-top:1px solid black; border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                {{$export['export']->contract_issue_date?date('d-m-Y',strTotime($export['export']->contract_issue_date)):null}}
            </td>

        </tr>
        <tr valign="middle">
            <td colspan="3" rowspan="1"
                style="border-top:1px solid black; border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                {{ "SHIPPING BILL NO:" }}</td>
            <td colspan="3" rowspan="1"
                style="border-top:1px solid black; border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                {{ $export['export']->shipping_bill_no??null }}</td>
        </tr>
        <tr valign="middle">
            <td colspan="3" rowspan="1"
                style="border-top:1px solid black; border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                {{ "SHIPPING BILL DATE:" }}</td>
            <td colspan="3" rowspan="1"
                style="border-top:1px solid black; border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                {{$export['export']->shipping_bill_date?date('d-m-Y',strTotime($export['export']->shipping_bill_date)):null}}
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style="font-weight: bold;font-size:9px;border:1px solid black;  background:#fff;text-align:center;text-transform: uppercase;">

                <p>{{"NOTIFY PARTY:"}}</p>
            </td>
            <td colspan="6" rowspan="1"
                style=" font-weight: bold;border:1px solid black; border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:center; text-transform: uppercase;">
                DELIVERY ADDRESS:</td>
        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style="height: 100px;font-size:9px;border:1px solid black;  background:#fff;text-transform: uppercase;">

                {!! str_replace('&','&amp;' ,Str::upper($export['export']->notify_party->first()->address)) ?? '' !!}
            </td>
            <td colspan="6" rowspan="1"
                style="height:100px;border:1px solid black; font-size:9px;border-right:1px solid black; background:#fff;text-align:left; vertical-align: middle !important;">

                {!! str_replace('&','&amp;' ,Str::upper($export['export']->delivery_address)) ?? '' !!}
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style="font-weight: bold;font-size:9px;border:1px solid black;  background:#fff;text-align:center;text-transform: uppercase;">
                ALSO NOTIFY PARTY:
            </td>
            <td colspan="6" rowspan="2"
                style="font-weight: bold;font-size:9px;border:1px solid black;  background:#fff;text-align:center;text-transform: uppercase;">
            </td>
        </tr>

        <tr valign="middle">

            <td colspan="4" rowspan="1"
                style="border:1px solid black;  font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;height:150px">
                @foreach ($export['export']->also_notify_party as $key => $notify )
                {!! str_replace('&','&amp;' ,Str::upper($notify->address)) ?? '' !!}
                @endforeach
            </td>

        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                PRE-CARRIGE BY</td>
            <td colspan="4" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-top:1px solid black; background:#fff; text-align:left;">
                PLACE OF RECIEPT</td>
            <td colspan="4" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;  border-bottom:1px solid black;background:#fff; text-align:left;">
                SPECIAL INSTRUCTION</td>
        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                {{$export['export']->feeder_vessel??''}} {{ $export['export']->feeder_voyage_no }}</td>
            <td colspan="4" rowspan="1"
                style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:left;">
                {{$export['export']->port_of_loading??''}}</td>
            <td colspan="4" rowspan="5"
                style=" font-size:11px; border-right:1px solid black;  border-bottom:1px solid black;background:#fff; text-align:left;">
                <p>THIS B/L IS ISSUED FOR SHIPMENTS UNDER FCR NO. {{$export['export']->fcr_no??''}} ISSUED BY
                    {{$export['export']->forwarder_name??''}}</p>
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                OCEAN VESSEL / VOYAGE NO</td>
            <td colspan="4" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-top:1px solid black; background:#fff; text-align:left;">
                PORT OF LOADING</td>

        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                {{$export['export']->mother_vessel??''}} {{ $export['export']->mother_voyage_no }}</td>
            <td colspan="4" rowspan="1"
                style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:left;">
                {{$export['export']->port_of_loading??''}}</td>

        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                PORT OF DISCHARGE</td>
            <td colspan="4" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-top:1px solid black; background:#fff; text-align:left;">
                PORT OF DELIVERY</td>

        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                {{$export['export']->port_name??''}}</td>
            <td colspan="4" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:left;">
                {{$export['export']->port_name??''}}</td>

        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:center;">
                SHIPPING MARKS</td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                QUANTITY</td>
            <td colspan="5" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                DESCRIPTION OF GOODS</td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                {{"(KGS)"}}</td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                {{"(CBM)"}}</td>

        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;height:100px;">
                <p>{{$export['export']->warehouse_address? $export['export']->warehouse_address
                    :$export['export']->cnt_name}}</p>
                <p>C/NO:</p>
                <p>MADE IN BANGLADESH</p>
            </td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;">
                {{$export['export']->total_carton??''}} CTNS</td>
            <td colspan="5" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:left;">
                @if ($export['export']->buyer_id == 49)
                    @foreach ($export['export']->fabric_description as $fd_key => $fd)
                        <p>
                            @if(isset($export['export']->garment_description[$fd_key]))
                                {{ $export['export']->garment_description[$fd_key] }} - {{ $fd }}
                            @else
                                {{ 'Fabric Only: '.$fd }}
                            @endif
                        </p>
                    @endforeach
                @else
                    @foreach ($export['export']->garment_description as $gd)
                        <p>{{$gd}}</p>
                    @endforeach
                @endif
            </td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;">
                {{ $export['export']->total_weight?round($export['export']->total_weight,2):null }}

            </td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;">
                {{ $export['export']->total_cbm?round($export['export']->total_cbm,2):null }}
            </td>

        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; border-left:1px solid black; background:#fff; text-align:left;">

            </td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;"></td>
            <td colspan="2" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                MATERIAL
            </td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                PO NO
            </td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                QUANTITY
            </td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                CARTONS
            </td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;"></td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;"></td>

        </tr>
        @foreach ($export['export']->po_info as $key => $po)
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">

            </td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;"></td>
            <td colspan="2" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                {{ $export['export']->buyer_id == 68 ? $po->remarks : $po->material}}
            </td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                {{$po->sl_no ? $po->po_no.'-'.$po->sl_no : $po->po_no}}
            </td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                {{$po->inv_qty}} PCS
            </td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                {{$po->carton_qty}} CTNS
            </td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;"></td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;"></td>

        </tr>
        @endforeach
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">

            </td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;"></td>
            <td colspan="5" rowspan="1"
                style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:left;">

            </td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;"></td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;"></td>

        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">

            </td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
            </td>
            <td colspan="5" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:left; height:200px;">
                <p>Stuffing Location:</p>
                <p>{{$export['export']->staffing_location??''}}</p>
                <p></p>

                @if($export['export']->buyer_id == 68 && $export['export']->country_id == 30)
                <p>NCM CODE:{{$export['export']->hs_code??''}}</p>
                @else
                <p>HS CODE:{{$export['export']->hs_code??''}}</p>
                @endif
                <p></p>
                <p>CUSTOM CODE: {{$export['export']->custom_code??''}}</p>
                <p>
                    @if($export['export']->buyer_id == '49' && !empty($export['export']->booking_no))
                        BOOKING NO: {{$export['export']->booking_no??''}}
                    @endif
                </p>
            </td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
            </td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
            </td>

        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:center;">
                CONTAINER NO</td>
            <td colspan="2" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                SIZE</td>
            <td colspan="2" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                SEAL NO</td>
            <td colspan="2" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                QUANTITY</td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                {{"(KGS)"}}</td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                {{"(CBM)"}}</td>

        </tr>
        <tr valign="middle">
            <td colspan="4" rowspan="1"
                style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:center;">
                {{$export['export']->container_no??''}}</td>
            <td colspan="2" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;vertical-align: baseline;">
                {{$export['export']->container_size??''}}
            </td>
            <td colspan="2" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                {{$export['export']->container_sl??''}}
            </td>
            <td colspan="2" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                {{$export['export']->total_po_qty??''}}</td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                {{ $export['export']->total_weight?round($export['export']->total_weight,2):null }}
            </td>
            <td colspan="1" rowspan="1"
                style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;vertical-align: baseline;">
                {{ $export['export']->total_cbm?round($export['export']->total_cbm,2):null }}
            </td>

        </tr>
        <tr valign="middle">
            <td colspan="12" rowspan="1"
                style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:center;">
                FREIGHT: {{$export['export']->feeder_mode??''}}</td>


        </tr>
        <tr valign="middle">
            <td colspan="12" rowspan="1"
                style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:center;">
                <p>ORIGINAL B/L ISSUE</p>
                <p>3 {{"(THREE)"}}</p>
            </td>


        </tr>
        <tr valign="middle">
            <td colspan="12" rowspan="1"
                style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                <p style="border-botom:1px solid black !important;text-align: left;">SHIPPED ON BOARD</p>
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="12" rowspan="1"
                style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                <p style="border-botom:1px solid black !important;text-align: left;">
                    Date:{{$export['export']->vessel_sail?date('d-m-Y',strTotime($export['export']->vessel_sail)):null}}
                </p>
            </td>
        </tr>
    </tbody>
</table>

</html>
