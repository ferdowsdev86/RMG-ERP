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
                            border: 1px solid black;
                            vertical-align: middle;
                            font-size: 14px;
                          
                        "
                    >
                        COMMERCIAL INVOICE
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
                            border-top: 1px solid black;
                            border-bottom: 1px solid white;
                            vertical-align: middle;
                            font-size: 14px;
                          
                        "
                    >
                        MANUFACTURER'S NAME AND ADDRESS: {{$export->hr_unit_name}}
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
                          
                        "
                    >
                        {{$export->hr_unit_address}}
                    </th>
                </tr>
             
            </thead>
            <tbody>
                <tr class="text-center">
                    <th
                        colspan="3"
                        rowspan="2"
                        style="font-weight: bold; border-bottom: 1px solid black; border-top: 1px solid black; border-left: 1px solid black; border-right: 1px solid white; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        S/C NO.: {{$export->elc_no}}
                    </th>
                     <th
                        colspan="2"
                        rowspan="2"
                        style="text-align: right; font-weight: bold; border-bottom: 1px solid black; border-top: 1px solid black; border-left: 1px solid white; border-right: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        DATE: {{$export->elc_date}}
                    </th>
                    
                    <th
                        colspan="3"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid white;
                            vertical-align: middle;
                            font-size: 9px;
                          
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
                          
                        "
                    >
                        EXP NO.: {{strtoupper($export->exp_no)}}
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
                       S/C ISSUING BANK NAME &amp; ADDRESS&nbsp;&nbsp;: <br>
                       {{Str::upper($export->lc_issue_bank)}} <br>
                       {!! str_replace('&','&amp;' ,Str::upper($export->buyer_bank_branch_address)) !!}
                       <br>
                       <br>
                       MARKS &amp; NUMBER&nbsp;&nbsp;: <br>
                       VENDOR&nbsp;&nbsp;#<br>
                       PRODUCT&nbsp;ID<br>
                       MEAS&nbsp;:&nbsp;&nbsp;&nbsp;&nbsp;INCH<br>
                       G.&nbsp;W.&nbsp;:&nbsp;&nbsp;&nbsp;&nbsp;KGS<br>
                       N.&nbsp;W.&nbsp;:&nbsp;&nbsp;&nbsp;&nbsp;KGS<br>
                       CARTON&nbsp;COUNT&nbsp;:&nbsp;&nbsp;&nbsp;&nbsp;OF<br>
                       P.O.&nbsp;#&nbsp;:<br>
                       STYLE&nbsp;:<br>
                       COLOR&nbsp;:<br>
                       SIZE&nbsp;:<br>
                       QUANTITY&nbsp;:&nbsp;&nbsp;&nbsp;&nbsp;PCS<br>
                       MADE IN BANGLADESH<br>
                      
                    </th>
                    <th
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        ADVISING BANK: <br>
                        {{Str::upper($export->negotiating_bank)}}<br>
                        {!! str_replace('&','&amp;' ,Str::upper($export->lc_bank_branch_address)) !!}
                        <br>   
                        <br> 
                        APPLICANT: <br>
                        {!! str_replace('&','&amp;' ,Str::upper($export->address)) !!}
                         <br>
                         <br>
                        NOTIFY {{count($export->notify_party_contacts)> 0 ? ': 1' : ''}} 
                         {!! str_replace('&','&amp;' ,Str::upper($export->np_address)) !!}
                        <br>
                        <br>
                        @foreach ($export->notify_party_contacts as $key =>$party)
                        NOTIFY : {{count($export->notify_party_contacts)> 1 ? $key+1 : 2 }} 
                        {!! str_replace('&','&amp;' ,Str::upper($party->address)) !!}
                        <br>
                        <br>
                        @endforeach
                                
                        
                    </th>
                </tr>
                <tr>
                    <td colspan="5"
                      style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                    >
                    PORT OF LOADING:  {{strtoupper($export->port_of_loading)}}, BANGLADESH <br>
                    ULTIMATE DESTINATION: {{strtoupper($export->port_name)}} <br>
                    INCO TERM: {{strtoupper($export->incoterm)}} <br>
                    COUNTRY OF ORIGIN: BANGLADESH <br>
                    FREIGHT: COLLECT <br>
                    MID CODE NUMBER: BDCUTEDG1612GAZ <br>
                    </td>
                    <td colspan="5"
                      style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:100px;"
                    >
                      TTL GROSS WEIGHT: {{$export->total_gross_weight}} KGS <br>
                      TTL NET WEIGHT: {{$export->total_net_weight}} KGS <br>
                      TOTAL CBM: {{$export->total_cbm}} CBM <br>
                      CTN MEASUREMENT:{{$export->ctn_measurement}} <br>
                    </td>
                </tr>
               

                <tr class="text-center">
                   <th colspan="5"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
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
                        "
                    >
                     QUANTITY <br/>PCS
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
                        CTN<br/>QTY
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
                        UNIT PRICE <br />
                        FOB/PC
                    </th>
                    <th colspan="2"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                          
                           
                        "
                    >
                        AMOUNT IN <br />
                        US$
                    </th>
                 
                  
                </tr>
                @foreach ($export->export_po_list as $key => $value)
             <tr class="text-center">
                 <td colspan="10"
                        style="
                            font-weight: bold;
                            border: 1px solid white;
                            border-left: 1px solid black;
                            border-right: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                          
                        "
                    >
                      {{$value->description}}
                </td>
              </tr>

                <tr class="text-center">
                 <td colspan="3"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid white;
                            border-left: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                          
                        "
                    >
                      PO NO.
                </td>
                <td colspan="2"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid white;
                            vertical-align: top;
                            font-size: 9px;
                          
                        "
                    >
                      STYLE NO.
                </td>
                <td colspan="5"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid white;
                            border-right: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                          
                        "
                    >
                     
                </td>
          
              </tr>

              @foreach ($value->po_list as $key2 => $po)
              <tr class="text-center">
                <td colspan="3"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid white;
                            border-left: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                          
                        "
                    >
                     {{$po->po_no}}
                </td>
                <td colspan="2"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid white;
                            vertical-align: top;
                            font-size: 9px;
                          
                        "
                    >
                      {{$po->stl_no}}
                </td>
                <td 
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid white;
                          
                            vertical-align: top;
                            font-size: 9px;
                          
                        "
                    >
                      {{$po->qty}}
                </td>
                 <td 
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid white;
                            vertical-align: top;
                            font-size: 9px;
                          
                        "
                    >
                      {{$po->ctn_qty}}
                </td>
                 <td 
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid white;
                            vertical-align: top;
                            font-size: 9px;
                          
                        "
                    >
                     $ {{$po->price}}
                </td>
                 <td  colspan="2"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid white;
                            border-right: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                          
                        "
                    >
                     $ {{$po->value}}
                </td>

                 </tr>
               @endforeach
                 
               <tr>
                <td colspan="10"
                        style="
                            font-weight: bold;
                             border: 1px solid white;
                              border-left: 1px solid black;
                            border-right: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                          
                        "
                    >
                      HTS CODE # {{$value->hs_code}} CATEGORY # {{$value->cat_no}}
                </td>
                </tr>

                @endforeach

                <tr class="text-center">
                    <td
                        colspan="5"
                        style="
                            font-weight: bold;
                            border: 1px solid black;
                            border-right: 1px solid white;
                            vertical-align: top;
                            font-size: 9px;
                          
                        "
                    >
                        TOTAL
                    </td>
                    <td
                       
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            border-left: 1px solid white;
                            border-right: 1px solid white;
                            vertical-align: top;
                            font-size: 9px;
                          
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
                            border-left: 1px solid white;
                            border-right: 1px solid white;
                          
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
                            border-left: 1px solid white;
                            border-right: 1px solid white;
                          
                        "
                    ></td>
                    <td
                       colspan="2"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            border-left: 1px solid white;
                            vertical-align: top;
                            font-size: 9px;
                          
                        "
                    >
                        $ {{$export->total_invoice_value}}
                    </td>
                </tr>
                <tr class="text-center">
                    <td
                        colspan="10"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                          
                        "
                    >
                        U.S. DOLLARS {{strtoupper($export->total_invoice_value_in_words)}}
                    </td>
                </tr>
                   <tr class="text-center">
                    <td
                        colspan="10"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid black;
                            vertical-align: top;
                            font-size: 9px;
                          
                        "
                    >
                       WE CERTIFY NO WOOD PACKING MATERIAL IS IN THIS SHIPMENT
                    </td>
                </tr>
                   <tr class="text-center">
                    <td
                        colspan="10"
                        style="
                            text-align: center;
                            font-weight: bold;
                            border: 1px solid white;
                            vertical-align: top;
                            font-size: 9px;
                          
                        "
                    >
                       GOODS ARE OF BANGLADESH ORIGIN
                    </td>
                </tr>

                  
            </tbody>
        </table>
    </div>
</div>