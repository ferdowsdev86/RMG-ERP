
<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive">
<table class="table table-bordered" style="width: 100% !important;">
      <thead>
      {{-- {{dd($export)}} --}}
             <tr class="text-center">
                <th colspan="20" style="text-align: center; font-weight: bold; border-left: 1px solid black; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid white; vertical-align: middle;  font-size: 30px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$export->hr_unit_name}}</th>
            </tr>
            <tr class="text-center">
                <th colspan="20" style="text-align: center; font-weight: bold; border-left: 1px solid black; border-right: 1px solid black; border-top: 1px solid white; border-bottom: 1px solid black; vertical-align: middle; font-size: 10px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$export->hr_unit_address}}</th>
            </tr>
             <tr class="text-center">
                <th colspan="20" style="text-align: center; font-weight: bold; border: 1px solid black; vertical-align: middle; font-size: 18px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">COMMERCIAL INVOICE</th>
            </tr>
        </thead>
            <tbody>
            <tr class="text-center">
             <th colspan="10" style="font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">SHIPPERS/EXPORTER:</th>
             <th colspan="5" style="font-weight: bold; border: 1px solid black; border-right: 1px solid white;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">INVOICE No: {{$export->invoice_no}}</th>
             <th colspan="5" style="text-align: right; font-weight: bold;  border-left: 1px solid white; border-right: 1px solid black; border-top: 1px solid white; border-bottom: 1px solid black; vertical-align: middle; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">DATE: {{$export->invoice_date}}</th>
            </tr>
            <tr class="text-center">
             <th colspan="10" rowspan="4" style=" font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$export->hr_unit_name}} <br>{{$export->hr_unit_address}}</th>
             <th colspan="5" style=" font-weight: bold; border: 1px solid black; border-right: 1px solid white; vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">EXP NO: {{$export->exp_no}}</th>
             <th colspan="5" style="text-align: right; font-weight: bold; border-left: 1px solid white; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">DATE: {{$export->exp_date}}</th>
            </tr>
            <tr class="text-center">

             <th colspan="5" style=" font-weight: bold; border: 1px solid black; border-right: 1px solid white; vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{ $export->lc_type == 1 ? 'CONTRACT' : 'L/C'}} NO: {{strtoupper($export->elc_no)}}</th>
             <th colspan="5" style="text-align: right; font-weight: bold; border-left: 1px solid white; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">DATE: {{$export->elc_date}}</th>
            </tr>
            <tr class="text-center">

             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">L/C ISSUING BANK : {{strtoupper($export->lc_issue_bank)}} {{strtoupper($export->buyer_bank_branch_address)}}</th>

            </tr>

             <tr class="text-center">

             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"></th>

            </tr>

            <tr class="text-center">
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">FOR ACCOUNT &amp; RISK OF:</th>
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">SHIPPER BANK :</th>
            </tr>

            <tr class="text-center">
             <th colspan="10" rowspan="2" style=" font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"> {!! str_replace('&','&amp;' ,Str::upper($export->address)) !!}</th>
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{!! str_replace('&','&amp;' ,Str::upper($export->lc_bank_branch_address)) !!}</th>
            </tr>

             <tr class="text-center">
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">EXPORT REGISTRATION NO: 83917</th>
            </tr>

            <tr class="text-center">
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">NOTIFY PARTY:</th>
             <th colspan="5" style=" font-weight: bold; border: 1px solid black; border-right: 1px solid white; vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">B/L NO: {{strtoupper($export->bl_no)}}</th>
             <th colspan="5" style="text-align: right; font-weight: bold; border-left: 1px solid white; border-right: 1px solid black; vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">DATE: {{$export->bl_date}}</th>
            </tr>

            <tr class="text-center">
             <th colspan="10" rowspan="4" style=" font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{!! str_replace('&','&amp;' ,Str::upper($export->np_address)) !!}</th>
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">COUNTRY OF ORIGIN: BANGLADESH</th>
            </tr>

            <tr class="text-center">
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">FINAL DESTINATION: {{strtoupper($export->port_name)}} {{strtoupper($export->destination)}}</th>
            </tr>

            <tr class="text-center">
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">TERMS OF DELIVERY : {{strtoupper($export->incoterm)}} {{strtoupper($export->port_name)}} BY {{strtoupper($export->shipping_mode_name)}}</th>
            </tr>

            <tr class="text-center">
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">PAYMENT TERMS : 60 DAYS AFTER SIGHT</th>
            </tr>

             <tr class="text-center">
             <th colspan="8" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">PORT OF LOADING : {{strtoupper($export->port_of_loading)}}, BANGLADESH</th>
            <th colspan="2" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"></th>
             <th colspan="5" style=" font-weight: bold; border: 1px solid black; border-right: 1px solid white; vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">UD NUMBER : {{strtoupper($export->ud_no)}}</th>
             <th colspan="5" style="text-align: right; font-weight: bold; border-left: 1px solid white; border-right: 1px solid black; vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">DATE: {{$export->ud_date}}</th>
            </tr>

          <tr class="text-center">
             <th colspan="8" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">CARRIER :&nbsp;&nbsp;&nbsp;&nbsp;BY&nbsp;{{strtoupper($export->shipping_mode_name)}}</th>
            <th colspan="12" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"></th>
            </tr>

          <tr class="text-center">
            <th colspan="20" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"></th>
          </tr>

           <tr class="text-center">
            <th colspan="3" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">MARKS &amp; NO'S</th>
            <th colspan="7" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">Description of Goods</th>
            <th colspan="2" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">CTN QTY</th>
            <th colspan="2" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">QTY PCS</th>
            <th colspan="3" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">UNIT PRICE</th>
            <th colspan="3" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">TOTAL AMOUNT</th>
          </tr>
           @foreach ($export->po_info as $key => $value)
           <tr class="text-center">
           @if($key==0)
            <th colspan="3" rowspan="{{count($export->po_info)+8}}" style=" font-weight: bold;  border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
            <p style="border-bottom: 1px solid black;"><u>MAIN MARK</u></p><br>
            TOP TEN10 <br>
            STYLE: <br>
            SIZE: <br>
            COLOR: <br>
            CARTON:
            </th>
            @endif
            <th colspan="7" style=" text-align: center;  font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height: 60px;">{{$value->garment_description}}</th>
            <th colspan="2" style=" text-align: center;  font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height: 60px;">{{$value->carton_qty}} CTN</th>
            <th colspan="2" style=" text-align: center;  font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height: 60px;">{{$value->inv_qty}} PCS</th>
            <th colspan="3" style=" text-align: center;  font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height: 60px;">{{$value->unit_price}}</th>
            <th colspan="3" style=" text-align: right;  font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height: 60px;">{{$value->value}}</th>
          </tr>
            @endforeach

          <tr class="text-center">
            <th colspan="7" style="font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height: 100px;" >
            {{implode(", ", $export->po_garment_description)}} <br>
            STYLE : {{ implode(", ", $export->po_stl_no)}} <br>
            HS CODE : {{$export->hs_code}}
            </th>
            <th colspan="2" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height: 100px;"></th>
            <th colspan="2" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height: 100px;"></th>
            <th colspan="3" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height: 100px;"></th>
            <th colspan="3" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height: 100px;"></th>
          </tr>

           <tr class="text-center">
            <th colspan="7" style=" text-align: center;  font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">TOTAL:</th>
            <th colspan="2" style=" text-align: center;  font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$export->total_ctn_qty}} CTN</th>
            <th colspan="2" style=" text-align: center;  font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$export->total_invoice_qty}} PCS</th>
            <th colspan="6" style=" text-align: right;  font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">US$ {{$export->total_invoice_value}}</th>
          </tr>

          <tr class="text-center">
            <th colspan="17" style="font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">(SAY: US DOLLARS {{strtoupper($export->total_invoice_value_in_words)}})</th>
          </tr>

           <tr class="text-center">
          <th colspan="3" style="font-weight: bold; border-left: 1px solid black; border-right: 1px solid white; border-top: 1px solid black; border-bottom: 1px solid white; vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">TOTAL QTY / PCS</th>
            <th colspan="1" style="font-weight: bold; border-left: 1px solid white; border-right: 1px solid white; border-top: 1px solid black; border-bottom: 1px solid white;   vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">:</th>
          <th colspan="13" style="text-align: center; font-weight: bold; border-left: 1px solid white; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid white;   vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$export->total_invoice_qty}} PCS</th>
          </tr>

           <tr class="text-center">
            <th colspan="3" style="font-weight: bold; border-left: 1px solid black; border-right: 1px solid white; border-top: 1px solid white; border-bottom: 1px solid white; vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">TOTAL QTY / CTNS</th>
              <th colspan="1" style="font-weight: bold; border-left: 1px solid white; border-right: 1px solid white; border-top: 1px solid white; border-bottom: 1px solid white;   vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">:</th>
            <th colspan="13" style="text-align: center; font-weight: bold; border-left: 1px solid white; border-right: 1px solid black; border-top: 1px solid white; border-bottom: 1px solid white;   vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$export->total_ctn_qty}} CTNS</th>
          </tr>

           <tr class="text-center">
            <th colspan="3" style="font-weight: bold; border-left: 1px solid black; border-right: 1px solid white; border-top: 1px solid white; border-bottom: 1px solid white; vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">TOTAL  CBM</th>
              <th colspan="1" style="font-weight: bold; border-left: 1px solid white; border-right: 1px solid white; border-top: 1px solid white; border-bottom: 1px solid white;   vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">:</th>
            <th colspan="13" style="text-align: center; font-weight: bold; border-left: 1px solid white; border-right: 1px solid black; border-top: 1px solid white; border-bottom: 1px solid white;   vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$export->total_cbm}} CBM</th>
          </tr>

           <tr class="text-center">
            <th colspan="3" style="font-weight: bold; border-left: 1px solid black; border-right: 1px solid white; border-top: 1px solid white; border-bottom: 1px solid white; vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">TOTAL GROSS WEIGHT</th>
             <th colspan="1" style="font-weight: bold; border-left: 1px solid white; border-right: 1px solid white; border-top: 1px solid white; border-bottom: 1px solid white;   vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">:</th>
            <th colspan="13" style="text-align: center; font-weight: bold; border-left: 1px solid white; border-right: 1px solid black; border-top: 1px solid white; border-bottom: 1px solid white;   vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$export->total_gross_weight}} KGS</th>
          </tr>

           <tr class="text-center">
            <th colspan="3" style="font-weight: bold; border-left: 1px solid black; border-right: 1px solid white; border-top: 1px solid white; border-bottom: 1px solid white; vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">TOTAL NET WEIGHT</th>
            <th colspan="1" style="font-weight: bold; border-left: 1px solid white; border-right: 1px solid white; border-top: 1px solid white; border-bottom: 1px solid white;   vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">:</th>
            <th colspan="13" style="text-align: center; font-weight: bold; border-left: 1px solid white; border-right: 1px solid black; border-top: 1px solid white; border-bottom: 1px solid white;   vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$export->total_net_weight}} KGS</th>
          </tr>

            <tr class="text-center">
            <th colspan="20" style="vertical-align: middle;  font-weight: bold; border: 1px solid black; height: 150px; text-align: right;">

            FOR {{$export->hr_unit_name}} <br>
            <br>
            <br>
            <br>
            <br>
            Authorised Signature
            </th>
          </tr>





            </tbody>

</table>

    </div>
</div>
