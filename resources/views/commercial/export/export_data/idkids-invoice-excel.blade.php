<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive">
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
                        SHIPPERS/EXPORTER: <br />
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
                        {{ $export->lc_type === 1 ? 'CONTRACT' : 'L/C' }} NO.: {{strtoupper($export->elc_no)}}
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

                <tr class="text-center">
                    <th
                        colspan="4"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        NEGOTIATING BANK:<br>
                        {{strtoupper($export->negotiating_bank)}} <br>
                       {!! str_replace('&','&amp;' ,Str::upper($export->lc_bank_branch_address)) !!}
                    </th>
                    <th
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        {{ $export->lc_type === 1 ? 'CONTRACT' : 'L/C' }} ISSUING BANK: <br>
                        {{strtoupper($export->lc_issue_bank)}} <br>
                       {{-- {!! str_replace('&','&amp;' ,Str::upper($export->buyer_bank_branch_address)) !!} --}}
                       {{strtoupper($export->buyer_bank_branch_address)}}
                    </th>
                </tr>

                @if(!$export->delivery_address && count($export->notify_party_contacts) == 0)
                <tr>
                    <td colspan="4"
                      style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:80px;"
                    >
                        FOR ACCOUNT AND RISK OF:
                        {!!str_replace('&','&amp;',Str::upper($export->address)) !!}
                    </td>
                    <td colspan="5"
                      style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:80px;"
                    >
                        NOTIFY PARTY:
                        {!! str_replace('&','&amp;' ,Str::upper($export->np_address)) !!}
                    </td>
                </tr>
                @endif

                 @if($export->delivery_address && count($export->notify_party_contacts) > 0)
                <tr>
                    <td colspan="4"
                      style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:80px;"
                    >
                        FOR ACCOUNT AND RISK OF:
                       {!! str_replace('&','&amp;',Str::upper($export->address)) !!}
                    </td>

                    <td colspan="5" 
                      style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:80px;"
                    > 
                        @foreach ($export->notify_party_contacts as $key => $party)
                        ALSO NOTIFY PARTY {{ count($export->notify_party_contacts) > 1 ? $key+1 : '' }}:
                        {!! str_replace('&','&amp;' ,Str::upper($party->address)) !!}
                         @endforeach
                    </td>
                </tr>

                <tr>
                    <td colspan="4"
                      style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:80px;"
                    >
                        NOTIFY PARTY:
                       {!! str_replace('&','&amp;' ,Str::upper($export->np_address)) !!}
                    </td>
                    <td colspan="5"
                      style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:80px;"
                    >
                        DELIVERY ADDRESS:
                       {!! str_replace('&','&amp;' ,Str::upper($export->delivery_address)) !!}
                    </td>
                </tr>


                @endif 


                @if($export->delivery_address && count($export->notify_party_contacts) === 0)
                <tr>
                    <td colspan="4"
                     style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:80px;"
                    >
                        FOR ACCOUNT AND RISK OF: 
                       {!! str_replace('&','&amp;' ,Str::upper($export->address)) !!}
                    </td>
                    <td colspan="5" rowspan="2"
                     style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:80px;"
                    >
                      DELIVERY ADDRESS: 
                       {!! str_replace('&','&amp;' ,Str::upper($export->delivery_address)) !!}
                    </td>
                </tr>
                 <tr>
                    <td colspan="4"
                     style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:80px;"
                    >
                        NOTIFY PARTY:
                       {!! str_replace('&','&amp;' ,Str::upper($export->np_address)) !!}
                    </td>
                </tr>
                @endif


             @if(!$export->delivery_address && count($export->notify_party_contacts) > 0)
                <tr>
                    <td colspan="4"
                     style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:80px;"
                    >
                        FOR ACCOUNT AND RISK OF: <br>
                       {!! str_replace('&','&amp;' ,Str::upper($export->address)) !!}
                    </td>
                    <td colspan="5" rowspan="2"
                     style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:80px;"
                    >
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
                     style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:80px;"
                    >
                        NOTIFY PARTY:
                        {!! str_replace('&','&amp;' ,Str::upper($export->np_address)) !!}
                    </td>
                </tr>
            @endif 
                <tr class="text-center">
                    <th
                        colspan="9"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        TERMS OF PAYMENT: AT 60 DAYS END OF THE MONTH AFTER SHIPMENT DATE
                    </th>
                </tr>
              

                <tr class="text-center">
                    <th
                        colspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        COUNTRY OF ORIGIN : BANGLADESH
                    </th>
                    <th
                        colspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        PORT OF LOADING : {{strtoupper($export->port_of_loading)}}
                    </th>
                    <th
                        colspan="3"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        SHIPMENT MODE : {{strtoupper($export->shipping_mode_name)}}
                    </th>
                    <th
                        colspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        INCO TERM : {{strtoupper($export->incoterm)}}
                    </th>
                </tr>

                <tr class="text-center">
                    <th
                        colspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        FINAL DESTINATION : {{strtoupper($export->destination)}}
                    </th>
                    <th
                        colspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        PORT OF DISCHARGE : {{strtoupper($export->port_name)}}
                    </th>
                    <th
                        colspan="3"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        FEEDER VSL : {{strtoupper($export->feeder_vessel)}} {{strtoupper($export->feeder_voyage_no)}}
                    </th>
                    <th
                        colspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        SAILING ON/OR ABOUT : {{strtoupper($export->vessel_sail)}}
                    </th>
                </tr>

                 <tr class="text-center">
                    <th
                        colspan="4"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height: 40px;"
                    >
                        H.S CODE: {{$export->hs_code}} <br>
                        CAT: {{$export->cat_no}}
                    </th>
                     <th
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height: 40px;"
                    >
                        BILL OF LADING NO: {{$export->bl_no}} <br>
                        DATE: {{$export->bl_date}}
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
                       SHIPPING MARK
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
                @if($key==0)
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
                            height:90px;
                             
                        "
                        rowspan="{{count($export->po_info)}}"
                    >
                       ENTREPOT<br>
                       CONTINENTAL<br>
                       LOGLEERS<br>
                       LOG GRIMONPRE<br>
                       FRANCE
                    </td>
                @endif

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
                            height:{{count($export->po_info)==1?90:45}}px;
                             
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
                              height:{{count($export->po_info)==1?90:45}}px;
                             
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
                              height:{{count($export->po_info)==1?90:45}}px;
                             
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
                              height:{{count($export->po_info)==1?90:45}}px;
                             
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
                              height:{{count($export->po_info)==1?90:45}}px;
                             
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
                              height:{{count($export->po_info)==1?90:45}}px;
                             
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
                              height:{{count($export->po_info)==1?90:45}}px;
                             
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
                            height:{{count($export->po_info)==1?90:45}}px;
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
                        $ {{$export->total_invoice_value}}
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
                            height: 100px;
                        "
                    >
                        TOTAL GROSS WEIGHT : {{$export->total_gross_weight}} KG <br />
                        TOTAL NET WEIGHT : {{$export->total_net_weight}} KG <br />
                        TOTAL PCS QTY : {{$export->total_invoice_qty}}<br />
                        TOTAL CTNS QTY : {{$export->total_ctn_qty}}<br />
                        TOTAL CBM : {{$export->total_cbm}} <br />
                        CARTON MEASUREMENT : {{$export->carton_measurement}}<br />
                    </td>
                </tr>
                   @if($export->decleration == true)
                    <tr>
                        <td colspan="9" 
                         style="
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            margin-top: 0px !important;
                            margin-bottom: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;
                            height: 50px;
                        "
                        >
                        <b>DECLARATION</b> <br>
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
            </tbody>
        </table>
    </div>
</div>
