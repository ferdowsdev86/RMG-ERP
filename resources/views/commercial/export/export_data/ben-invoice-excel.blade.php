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
                        {{strtoupper($export->hr_unit_name)}}
                    </th>
                </tr>
                 <tr class="text-center">
                    <th
                        colspan="10"
                        style="
                            text-align: center;
                            border-left: 1px solid black;
                            border-right: 1px solid black;
                            border-top: 1px solid white;
                            border-bottom: 1px solid white;
                            vertical-align: middle;
                            font-size: 12px;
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
                        colspan="2"
                        rowspan="4"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                       Shipper/Exporter: 
                    </th>
                    <th
                        colspan="4"
                        rowspan="4"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        {{strtoupper($export->hr_unit_name)}} <br />
                        {{strtoupper($export->hr_unit_address)}}
                    </th>
                    <th
                        colspan="4"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid black;
                            border-bottom: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                            
                        "
                    >
                       INVOICE NO.: {{$export->invoice_no}}
                    </th>
                   
               </tr>
                <tr class="text-center">
                    <th
                        colspan="4"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid black;
                            border-bottom: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                            
                        "
                    >
                       DATE 
                    </th>
                </tr>
                  <tr class="text-center">
                    <th
                        colspan="4"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid black;
                            border-bottom: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                            
                        "
                    >
                      EXP NO.
                    </th>
                </tr>
                      <tr class="text-center">
                    <th
                        colspan="4"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid black;
                            border-bottom: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                            
                        "
                    >
                       DATE 
                    </th>
                </tr>

                <tr class="text-center">
                  <th
                        colspan="2"
                        rowspan="3"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                       For Account &amp; Risk of: 
                    </th>
                    <th
                        colspan="4"
                        rowspan="3"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        {{strtoupper($export->hr_unit_name)}} <br />
                        {{strtoupper($export->hr_unit_address)}}
                    </th>
                    <th
                        colspan="4"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid black;
                            border-bottom: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                        "
                    >
                      S/C NO.
                    </th>
                </tr>

                 <tr class="text-center">
                    <th
                        colspan="4"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid black;
                            border-bottom: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                        "
                    >
                    Date
                    </th>
                </tr>

                
                 <tr class="text-center">
                    <th
                        colspan="4"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid black;
                            border-bottom: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                             height:50px;
                        "
                    >
                  
                    </th>
                </tr>
                <tr class="text-center">
                  <th
                        colspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                       Consignee/Notify :
                    </th>
                    <th
                        colspan="4"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        {{strtoupper($export->hr_unit_name)}} <br />
                        {{strtoupper($export->hr_unit_address)}}
                    </th>
                    <th
                        colspan="4"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid black;
                            border-bottom: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                            height:50px;
                        "
                    >
                    S/C Issuing Bank: <br>
                    HABIB BANK ZURICH (HK) LTD <br>
                    (PROCESSING UNIT)UNIT H, 29TH FLOOR, LEGEND TOWER <br>
                    7 SHING YIP STREET KWUN TONG, KOWLOON, HONG KONG
                       
                    </th>
                </tr>
                  <tr class="text-center">
                  <th
                        colspan="2"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                   
                    </th>
                    <th
                        colspan="4"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                    </th>
                    <th
                        colspan="4"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid black;
                            border-bottom: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                            height:50px;
                        "
                    >
                    Negotiating Bank: <br>
                    DHAKA BANK LTD. <br>
                    HEAD OFFICE, CPC TRADE OPERATIONS <br>
                    HOLDING NO: 71 (7th FLOOR) ROAD NO: 13(New) 36 (Old), <br>
                    THANA: PALTAN, DHAKA, BANGLADESH <br>
                    SWIFT CODE : DHBLBDDH <br>
                    A/C NO - 223.10000.10999
                    </th>
                </tr>
                <tr>
                    <td
                        colspan="2"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            height: 80px;
                        "
                    >
                    From    <br>
                    To      <br>
                    Vsl / Voy    : <br>
                    Sailing On / About :  <br>
                    <br>
                    Department No. <br>
                    TK Maxx PO  No.
                    </td>
                     <td
                        colspan="4"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            height: 80px;
                        "
                    >
                

                    </td>
                    <td
                        colspan="4"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                            height: 80px;
                        "
                    >
                     Shipment Term : FOB  CHITTAGONG <br>
                    Payment Term :  T/T AT SIGHT. <br>
                    BL NUMBER:
                      
                    </td>
                </tr>

                <tr>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        TERMS OF DELIVIRY: {{strtoupper($export->incoterm)}}, BANGLADESH
                    </td>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        CONSIGNMENT OF : READYMADE GARMENTS.
                    </td>
                </tr>

                <tr>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                       PORT OF LOADING: {{strtoupper($export->port_of_loading)}}, BANGLADESH
                    </td>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                       DESPATCH: BY {{strtoupper($export->shipping_mode_name)}}
                    </td>
                </tr>
                <tr>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        PORT OF DELIVERY: {{$export->port_name}}
                    </td>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                      CONTAINER NO.:
                    </td>
                </tr>
                <tr>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                       FEEDER VESSEL: {{$export->feeder_vessel}}
                    </td>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        SEAL NO:
                    </td>
                </tr>
                <tr>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        SHIPPED ON BOARD:
                    </td>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                       CARGO GROSS WEIGHT: {{$export->total_gross_weight}} KGS
                    </td>
                </tr>
                <tr>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        BILL OF LOADING NO: {{$export->bl_no}}
                    </td>
                    <td
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        CARGO VOLUME: {{$export->total_cbm}} CBM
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
                        US$ {{$value->value}}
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
                        US$ {{$export->invoice_value}}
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
