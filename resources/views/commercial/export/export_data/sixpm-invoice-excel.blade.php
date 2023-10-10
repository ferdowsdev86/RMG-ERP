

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
               <tr >
                    <th
                        colspan="3"
                        style="text-align: left; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; "
                    > 
                    Buyer
                    </th>
                      <th
                        colspan="3"
                        style="text-align: left; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                     Buyer Bank
                    </th>
                    <th
                        colspan="2"
                        style="text-align: left; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                        Medici Invoice No:
                    </th>
                   <th
                        colspan="2"
                        style="text-align: left; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                      Date:  
                    </th>
                </tr>

                <tr class="text-center">
                    <th
                        colspan="3"
                        rowspan="3"
                        style="text-align: left; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                    Medici Fashion DMCC	<br>
                    3407, Mazaya Business Avenue, AA1	<br>
                    Dubai, United Arab Emirates	<br>
                    Tel: +971 582518337	<br>
                    VAT REG: '100572069100003	<br>
                    LICENSE: DMCC-761081 <br>
                       
                    </th>
                    <th
                        colspan="3"
                        rowspan="3"
                        style="text-align: left; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                    HSBC Bank Middle East Limited	<br>
                    Account Name: MEDICI FASHON DMCC	<br>
                    Account No: 023-525819-101	<br>
                    Swift Code: BBMEAEAD	<br>
                    IBAN No: AE02 0200 0000 2352 5819 101 	<br>
                    Currency: USD<br>
                       
                    </th>
                    <th
                        colspan="2"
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
                        "
                    >
                       Manufacturer Invoice No. : {{strtoupper($export->invoice_no)}}
                    </th>

                    <th
                        colspan="2"
                        style="
                            text-align: left;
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
                        colspan="2"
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
                        "
                    >
                        SC No : {{strtoupper($export->elc_no)}}
                    </th>
                    <th
                        colspan="2"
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
                        "
                    >
                        Date: {{$export->elc_date}}
                    </th>
                </tr>


                <tr class="text-center">
                    <th
                        colspan="2"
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
                        "
                    >
                        Exp No.: {{strtoupper($export->exp_no)}}
                    </th>
                    <th
                        colspan="2"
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
                        "
                    >
                        Date: {{$export->exp_date}}
                    </th>
                </tr>

                   <tr >
                    <th
                        colspan="3"
                        style="text-align: left; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; "
                    > 
                   Manufacturer
                    </th>
                      <th
                        colspan="3"
                        style="text-align: left; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                     Manufacturer Bank
                    </th>
                    <th
                        colspan="4"
                        style="text-align: left; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                       Shipment Details :
                    </th>
                  
                </tr>



                       <tr >
                    <th
                        colspan="3"
                        style="text-align: left; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; "
                    > 
                 ABSOLUTE QUALITYWEAR LTD.	<br>
                TEK KATHORA, POST- SALNA BAZAR,GAZIPUR SADAR PS,<br>
                GAZIPUR-1702, BANGLADESH<br>
                09611-433433<br>	
                Vat No:	<br>
                    </th>
                      <th
                        colspan="3"
                        style="text-align: left; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                    DHAKA BANK LIMITED	<br>
                    HEAD OFFICE, CPC TRADE OPERATIONS	<br>
                    HOLDING NO: 71 (7TH FLOOR) ROAD NO: 13(NEW) 36 (OLD),	<br>
                    THANA: PALTAN, DHAKA, BANGLADESH	<br>
                    SWIFT Code: DHBLBDDH	<br>
                    </th>
                    <th
                        colspan="2"
                        style="text-align: left; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                    Forwarder:<br>
                    Transport Method:<br>
                    BL/HAWB No:<br>
                    BL Date:<br>
                    Shipment Date:<br>
                    Payment Term:<br>
                    Shipment Term:<br>
                    Country of Origin:<br>
                    Port/Airport of Departure:<br>
                    Port / Airport of Destination:<br>
                    </th>
                      <th
                        colspan="2"
                        style="text-align: left; font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                    Seko<br>				
                    SEA	<br>		
                    TBC	<br>			
                    TBC	<br>			
                    TBC	<br>			
                    CAD 15 Days	<br>			
                    FOB Chittagong Port (Incoterms 2020) <br>				
                    BANGLADESH		<br>		
                    CHATTOGRAM, BANGLADESH	<br>			
                    Rotterdam/Hamburg, The Netherlands/Germany	<br>			
                    </th>
                  
                </tr>



                

                <tr class="text-center">
                    <th
                        colspan="5"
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
                        ULTIMATE CONSIGNEE/BUYER: <br>
                       {!! str_replace('&','&amp;' ,Str::upper($export->address)) !!}
                    </th>
                </tr>
                <tr>
                    <td colspan="5"
                      style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:80px;"
                    >
                        FOR ACCOUNT AND RISK OF: <br>
                        {!!str_replace('&','&amp;',Str::upper($export->address)) !!}
                    </td>
                    <td colspan="5"
                      style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:80px;"
                    >
                        DELIVERY TO PARTY:
                        {!! str_replace('&','&amp;' ,Str::upper($export->warehouse_address)) !!}
                    </td>
                </tr>
               
              

                <tr class="text-center">
                    <th
                        colspan="3"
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
                        colspan="3"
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
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                     AS PER CONTRACT: {{strtoupper($export->buyer_contract)}}
                       
                    </th>
                    <th
                        colspan="5"
                        style="font-weight: bold; border: 1px solid black; vertical-align: top; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"
                    >
                      PAYMENT: T.T PAYMENT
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
                       LOT NO.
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
                        DELIVERY ID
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
                        QUANTITY <br/>(PCS)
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
                        {{$value->lot_no}}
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
                        {{$value->delivery_id}}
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
                        $ {{$value->value}}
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
                        $ {{$export->invoice_value}}
                    </td>
                </tr>

                 <tr class="text-center">
                    <td
                        colspan="9"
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
                      DEDUCT {{$export->pli_discount}} PERCENT FOR P.L.I. ( - ) 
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
                       $ {{$export->pli_discount_amount}}
                    </td>
                </tr>
                 <tr class="text-center">
                    <td
                        colspan="9"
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
                     DEDUCT {{$export->spl_discount}} PERCENT FOR SPECIAL PROGRAM ( - )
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
                       $ {{$export->spl_discount_amount}}
                    </td>
                </tr>

                  <tr class="text-center">
                    <td
                        colspan="9"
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
                     TOTAL INVOICE VALUE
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
                        colspan="10"
                        style="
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
                        TOTAL GROSS WEIGHT : {{$export->total_gross_weight}} KG <br />
                        TOTAL NET WEIGHT : {{$export->total_net_weight}} KG <br />
                        TOTAL CBM : {{$export->total_cbm}} <br />
                        CARTON MEASUREMENT : {{$export->carton_measurement}}<br />
                    </td>
                </tr>
                   @if($export->decleration == true)
                    <tr>
                        <td colspan="10" 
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
@php
    dd($export);
@endphp