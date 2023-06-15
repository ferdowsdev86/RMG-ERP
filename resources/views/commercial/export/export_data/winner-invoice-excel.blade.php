<table class="table table-bordered custom-table" width="100%">
    <tbody>
        <tr>
            <td style="text-align:center;font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 15px;" colspan="9">
               COMMERCIAL INVOICE
            </td>
        </tr>
        <tr>
            <td style="font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;" rowspan="4" colspan="4">
                A/C &amp; RISK:<br>
               {!! str_replace('&','&amp;' ,Str::upper($export->address)) !!}
            </td>
            <td style="font-weight: bold; border: 1px solid black; border-right: 1px solid white; vertical-align: middle; font-size: 9px;">INVOICE NO.</td>
            <td colspan="2" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; border-right: 1px solid white; vertical-align: middle; font-size: 9px;">: {{ $export->invoice_no }}</td>
            <td style="text-align:right; font-weight: bold; border: 1px solid black; border-left: 1px solid white; border-right: 1px solid white; vertical-align: middle; font-size: 9px;">DATE : </td>
            <td style="text-align:right; font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;">{{$export->invoice_date }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold; border: 1px solid black; border-right: 1px solid white; vertical-align: middle; font-size: 9px;">{{ $export->lc_type === 1 ?  'Contract NO.':'L/C NO.' }}</td>
            <td colspan="2" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; border-right: 1px solid white; vertical-align: middle; font-size: 9px;">: {{  $export->elc_no }}</td>
            <td style="text-align:right; font-weight: bold; border: 1px solid black; border-left: 1px solid white; border-right: 1px solid white; vertical-align: middle; font-size: 9px;">DATE: </td>
            <td style="text-align:right; font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;">{{$export->elc_date}}</td>
        </tr>
        <tr>
            <td style="font-weight: bold; border: 1px solid black; border-right: 1px solid white; vertical-align: middle; font-size: 9px;">EXP NO.</td>
            <td colspan="2" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; border-right: 1px solid white; font-size: 9px;">: {{  $export->exp_no }}</td>
            <td style="text-align:right; font-weight: bold; border: 1px solid black; border-left: 1px solid white; border-right: 1px solid white; vertical-align: middle; font-size: 9px;">DATE:</td>
            <td style="text-align:right; font-weight: bold; border: 1px solid black; border-left: 1px solid white; font-size: 9px;">{{$export->exp_date }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold; border: 1px solid black; border-right: 1px solid white; vertical-align: middle; font-size: 9px;">MASTER LC.</td>
            <td colspan="2" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; border-right: 1px solid white; vertical-align: middle; font-size: 9px;">: {{  $export->master_lc }}</td>
            <td style="text-align:right; font-weight: bold; border: 1px solid black; border-left: 1px solid white; border-right: 1px solid white; vertical-align: middle; font-size: 9px;">DATE:</td>
            <td style="text-align:right; font-weight: bold;border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;">{{$export->master_lc_date??''}}</td>
        </tr>

        <tr>
            <td colspan="4" style="font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
                SHIPPER/EXPORTER/MANUFACTURER: <br>
                   {{strtoupper($export->hr_unit_name) }} <br>
                    {{strtoupper($export->hr_unit_address) }}
           
            </td>
            <td colspan="3" style="font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
              PAYING BANK:<br>
               {{  $export->lc_issue_bank }} <br>
                {!! str_replace('&','&amp;' ,Str::upper($export->buyer_bank_branch_address)) !!}<br>
              TERMS OF PAYMENT:  DAY AT 90 DAYS FROM SHIP DATE
            </td>
            <td colspan="2" style="font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
               EXPORTER BANK: <br>
              {{  $export->negotiating_bank }} <br>
                {!! str_replace('&','&amp;' ,Str::upper( $export->lc_bank_branch_address)) !!}
           
            </td>
        </tr>
        <tr>
            <td colspan="4"  style="font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 9px;">
              NOTIFY PARTY 
                {!! str_replace('&','&amp;' ,Str::upper( $export->np_address)) !!}
             
            </td>
               <td colspan="2" style="font-weight: bold; border: 1px solid black; border-right: 1px solid white; vertical-align: middle;font-size: 9px;">
               GOODS ORIGIN<br>
               TERMS OF SHIPMENT<br>
               SHIPMENT MODE<br>
            </td>
            <td colspan="3" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle;font-size: 9px;">
               :BANGLADESH<br>
               :{{strtoupper($export->incoterm)}} BANGLADESH<br>
               :BY {{strtoupper($export->shipping_mode_name) }}
            </td>
        
        </tr>
      
        <tr>
            <td colspan="2" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;">CARRIER: {{strtoupper($export->ship_company_name)}}</td>
            <td colspan="2" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;">SAILING ON / ABOUT: {{strtoupper($export->vessel_sail )}}</td>
            <td colspan="5" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;">BILL OF LADING NO: {{strtoupper($export->bl_no) }}</td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;">PORT OF LOADING:<br>{{strtoupper($export->port_of_loading) }}</td>
            <td colspan="2" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;">FINAL DESTINATION: <br>{{strtoupper($export->port_name) }}, {{strtoupper($export->destination)}}</td>
            <td colspan="2" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;">REMARKS: </td>
            <td colspan="1" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;">CAT NO:{{  $export->cat_no }}</td>
            <td colspan="2" style="font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;">HTS:{{  $export->hs_code }}</td>
        </tr>
        <tr>
            <td style="text-align:center; font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;" colspan="2">MARKS AND NUMBERS</td>
            <td style="text-align:center; font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;" colspan="3">DESCRIPTION OF GOODS</td>
            <td style="text-align:center; font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;" colspan="2">QUANTITY</td>
            <td style="text-align:center; font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;">UNIT <br>PRICE</td>
            <td style="text-align:center; font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;">VALUE<br>U.S. DOLLARS</td>
        </tr>
        <tr>
            <td colspan="2" style="border-right:0px;border-bottom:0;"></td>
            <td colspan="3" style="text-align:center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">READY MADE GARMENTS:</td>
            <td colspan="4" style="text-align:right; font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: middle; font-size: 9px;">{{strtoupper($export->incoterm)}} {{strtoupper($export->port_of_loading)}}, BANGLADESH<br>IN U.S. DOLLARS</td>
        </tr>
        <tr>
            <td style="text-align:center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;" colspan="2">SHIPPING MARKS:</td>
            <td style="text-align:center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">PO NO.</td>
            <td style="text-align:center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">STYLE NO.</td>
            <td style="text-align:center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">COLOR</td>
            <td style="text-align:center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">QTY/PCS</td>
            <td style="text-align:center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">CTN QTY</td>
            <td style="text-align:center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;"></td>
            <td style="text-align:center; font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: middle; font-size: 9px;"></td>
        </tr>
        <tr>
            <td style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;" colspan="2" rowspan="{{ count($export->po_info) + 2 }}">
                FGL SHIPMENT<br>
                CANADA<br><br>
                WHITE WEAVE SPORTSWEAR<br><br>
                5800 FERRIER, MONTREAL,<br><br>
                QUEBEC H4P 1M7<br>
                PO #<br>
                STYLE NO.<br>
                STYLE NAME :<br>
                COLOR :<br>
                SIZE :<br>
                QNTY :<br>
                CTN NO.<br>
                MADE IN BANGALDESH<br>
                CTN NO.<br>
                MADE IN BANGALDESH<br>
                <br><br>
                1 TO {{ $export->total_ctn_qty}} CTN
                <br>
                <br>
                FABRIC CONTENTS:
                @foreach ($export->po_fabric_description as $fab_desc)
                   BANGLADESH{{ $fab_desc }}
                @endforeach
            </td>
            <td colspan="3" style="font-weight: bold; border: 1px solid white;  vertical-align: middle; font-size: 9px;">
                @foreach ($export->po_garment_description as $gd_desc)
                   {{ $gd_desc }}
                @endforeach
            </td>
            <td colspan="4" style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px; border-right: 1px solid black;"></td>

        </tr>
        @foreach ( $export->po_info as $k => $po)
            <tr style="height:30px;">
              <td style="text-align:center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">{{ $po->po_no }}</td>
              <td style="text-align:center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">{{ $po->stl_no }}</td>
              <td style="text-align:center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">{{ $po->pc9 }}</td>
              <td style="text-align:center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">{{ $po->inv_qty }}</td>
              <td style="text-align:center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;;">{{ $po->carton_qty ? $po->carton_qty : 0 }}</td>
              <td style="text-align:center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">{{  $export->currency_symbol }} {{ $po->unit_price}}</td>
              <td style="text-align:center; font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: middle; font-size: 9px;">{{  $export->currency_symbol }} {{ $po->value }}</td>
          </tr>
        @endforeach
        
        <tr>
            <td colspan="7" style="border: 1px solid white; border-right: 1px solid black; height:{{ 460 - count($export->po_info) * 30}}px;"></td>
        </tr>

        <tr>
            <td colspan="5" style="text-align:right; font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;">TOTAL</td>
            <td style="text-align:right; font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;">{{ $export->total_invoice_qty }} PCS</td>
            <td style="text-align:right; font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;">{{ $export->total_ctn_qty }} CTN</td>
            <td style="text-align:right; font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;">USD</td>
            <td style="text-align:right; font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;">{{  $export->currency_symbol }}{{  $export->total_invoice_value }}</td>
        </tr>
        <tr>
            <td colspan="9" style="text-align:center; font-weight: bold; border: 1px solid black; border-left: 1px solid white; vertical-align: middle; font-size: 9px;">IN WORDS: U.S. DOLLARS {{strtoupper($export->total_invoice_value_in_words) }}</td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">REMARKS:</td>
            <td colspan="3" style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;text-align:right;">SALER/VENDOR NAME:</td>
            <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: middle; font-size: 9px;">WINNERS CREATIONS LTD.</td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;"></td>
            <td colspan="3" style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;text-align:right;">ADDRESS:</td>
            <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: middle; font-size: 9px;">HOUSE NO. 10-KA, ROAD NO.10, BARIDHARA, GULSHAN</td>
        </tr>
        <tr>
            <td style="font-weight: bold; border: 1px solid white;  vertical-align: middle; font-size: 9px;">TTL QUANTITY</td>
            <td style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">:{{ $export->total_invoice_qty }} PCS</td>
            <td colspan="3" style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;text-align:right;">ZIP CODE:</td>
            <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: middle; font-size: 9px;">1212</td>
        </tr>
        <tr>
            <td style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">TTL CARTONS</td>
            <td style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">: {{ $export->total_ctn_qty }} CTN</td>
            <td colspan="3" style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;text-align:right;">CITY:</td>
            <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: middle; font-size: 9px;">DHAKA</td>
        </tr>
        <tr>
            <td style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">TTL GRS WT.</td>
            <td style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">: {{ $export->total_gross_weight }} KG</td>
            <td colspan="3" style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;text-align:right;">COUNTRY:</td>
            <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: middle; font-size: 9px;">BANGLADESH</td>
        </tr>
        <tr>
            <td style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">TTL NET WT.</td>
            <td style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">: {{ $export->total_net_weight }} KG</td>
            <td colspan="3" style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;"></td>
            <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: middle; font-size: 9px;">Tel: (88)-02-8832060, 8832421</td>
        </tr>
        <tr>
            <td style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">TTL VOLUME</td>
            <td style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;">: {{ $export->total_cbm }} CBM</td>
            <td colspan="3" style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;"></td>
            <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: middle; font-size: 9px;">FAX: 88-02-9891702.</td>
        </tr>
        
        <tr>
            <td colspan="2" style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;"></td>
            <td colspan="3" style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;text-align:right;">MANUFACTURER'S FULL NAME:</td>
            <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: middle; font-size: 9px;">{{strtoupper($export->hr_unit_name)}}</td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;"></td>
            <td colspan="3" style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px;text-align:right;">ADDRESS:</td>
            <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: middle; font-size: 9px;">{{strtoupper( $export->hr_unit_address)}}</td>
        </tr>
        <tr>
            <td colspan="2" rowspan="3" style="font-weight: bold; border: 1px solid white; border-bottom: 1px solid black; vertical-align: middle; font-size: 9px;">"FREIGHT {{  $export->feeder_mode ?  strtoupper($export->feeder_mode) : 'COLLECT' }}"</td>
            <td colspan="3" style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px; text-align:right;">CITY:</td>
            <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: middle; font-size: 9px;"> GAZIPUR</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 9px; text-align:right;">ZIP CODE:</td>
            <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; vertical-align: middle; font-size: 9px;"> 1702</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; border: 1px solid white;  border-bottom: 1px solid black; vertical-align: middle; font-size: 9px;text-align:right;">COUNTRY:</td>
            <td colspan="4" style="font-weight: bold; border: 1px solid white; border-right: 1px solid black; border-bottom: 1px solid black; vertical-align: middle; font-size: 9px;"> BANGLADESH</td>
        </tr>
    </tbody>
</table>