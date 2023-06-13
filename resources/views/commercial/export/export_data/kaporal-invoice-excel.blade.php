
<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive">
<table class="table table-bordered" style="width: 100% !important;">
      <thead>
      {{-- {{dd($export,$export->notify_party_contacts[0]->name,$export->notify_party_contacts[0])}} --}}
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
             <th colspan="10" rowspan="3" style="font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">SHIPPERS/EXPORTER: <br> {{$export->hr_unit_name}} <br>{{$export->hr_unit_address}}</th>
             <th colspan="5" style="font-weight: bold; border: 1px solid black; border-right: 1px solid white;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">INVOICE NO.: {{$export->invoice_no}}</th>
             <th colspan="5" style="text-align: right; font-weight: bold;  border-left: 1px solid white; border-right: 1px solid black; border-top: 1px solid white; border-bottom: 1px solid black; vertical-align: middle; font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">DATE: {{$export->invoice_date}}</th>
            </tr>
            <tr class="text-center">
             <th colspan="5" style=" font-weight: bold; border: 1px solid black; border-right: 1px solid white; vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">EXP NO.: {{$export->exp_no}}</th>
             <th colspan="5" style="text-align: right; font-weight: bold; border-left: 1px solid white; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">DATE: {{$export->exp_date}}</th>
            </tr>
            <tr class="text-center">
             
             <th colspan="5" style=" font-weight: bold; border: 1px solid black; border-right: 1px solid white; vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">S/C NO: {{strtoupper($export->elc_no)}}</th>
             <th colspan="5" style="text-align: right; font-weight: bold; border-left: 1px solid white; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">DATE: {{$export->elc_date}}</th>
            </tr>

            <tr class="text-center">
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
             SUPPLIER NAME:
             {!! str_replace('&','&amp;',Str::upper($export->notify_party_contacts[0]?$export->notify_party_contacts[0]->address:'')) !!}</th>
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
             NEGOTIATING BANK: <br>
             {{strtoupper($export->negotiating_bank)}} <br>
            {!! str_replace('&','&amp;' ,Str::upper($export->lc_bank_branch_address)) !!}
             </th>
            </tr>

            <tr class="text-center">
             <th colspan="10"  style=" font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
             CONSIGNEE: <br>
            {!! str_replace('&','&amp;' ,Str::upper($export->address)) !!}
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
             DRAWEE BANK: <br>
             {{strtoupper($export->lc_issue_bank)}} <br>
             {!! str_replace('&','&amp;' ,Str::upper($export->buyer_bank_branch_address)) !!}
            </tr>

            <tr class="text-center">
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
             NOTIFIY PARTY:
             {!! str_replace('&','&amp;' ,Str::upper($export->np_address)) !!}
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
             </th>
            </tr>

            <tr class="text-center">
             <th colspan="5" style=" font-weight: bold; border: 1px solid black; border-right: 1px solid white; vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">PAYMENT TERMS:</th>
             <th colspan="5" style=" font-weight: bold; border-left: 1px solid white; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black; vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">45 DAYS AFTER BL DATE</th>
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">BL NO: {{$export->bl_no}}</th>
            </tr>
              <tr class="text-center">
             <th colspan="5" style=" font-weight: bold; border: 1px solid black; border-right: 1px solid white;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">INCOTERMS 2020 :</th>
             <th colspan="5" style=" font-weight: bold; border-left: 1px solid white; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black; vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{strtoupper($export->incoterm)}} {{strtoupper($export->port_of_loading)}}</th>
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">DATE: {{$export->bl_date}}</th>
            </tr>
              <tr class="text-center">
             <th colspan="5" style=" font-weight: bold; border: 1px solid black; border-right: 1px solid white;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">PORT OF LOADING:</th>
             <th colspan="5" style=" font-weight: bold; border-left: 1px solid white; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{strtoupper($export->port_of_loading)}}</th>
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">ETA : </th>
            </tr>
              <tr class="text-center">
             <th colspan="5" style=" font-weight: bold; border: 1px solid black; border-right: 1px solid white;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">PORT OF DISCHARGE:</th>
             <th colspan="5" style=" font-weight: bold; border-left: 1px solid white; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black; vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{strtoupper($export->port_name)}} {{strtoupper($export->cnt_name)}}</th>
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"></th>
            </tr>
            <tr class="text-center">
             <th colspan="5" style=" font-weight: bold; border: 1px solid black; border-right: 1px solid white; vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">FINAL DESTINATION:</th>
             <th colspan="5" style=" font-weight: bold; border-left: 1px solid white; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black; vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{strtoupper($export->cnt_name)}}</th>
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"></th>
            </tr>
            <tr class="text-center">
             <th colspan="5" style=" font-weight: bold; border: 1px solid black; border-right: 1px solid white; vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">SHIP MODE:</th>
             <th colspan="5" style=" font-weight: bold; border-left: 1px solid white; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black; vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">BY {{strtoupper($export->shipping_mode_name)}}</th>
             <th colspan="10" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"></th>
            </tr>

           <tr class="text-center">
            <th colspan="3" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">SHIPPING MARKS &amp; NUMBERS</th>
            <th colspan="11" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">DESCRIPTION OF GOODS</th>
            <th colspan="1" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">CTNS</th>
            <th colspan="1" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">PCS</th>
            <th colspan="1" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">UNIT <br> PRICE <br> (USD/PC)</th>
            <th colspan="3" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">TOTAL AMOUNT <br>USD</th>
          </tr>

          <tr class="text-center">
            <th colspan="3" rowspan="{{count($export->po_info)+3}}" style=" font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">
            COMMANDE N': <br>
            REFERENCE: <br>
            TAILLE: <br>
            COULEUR: <br>
            QTY(PCS):<br>
            DIMENSIONS:<br>
            N'COLIS/TOTAL: <br>
            NET WEIGHT: 
            </th>
            <th colspan="11" style=" text-align: left; font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">COMODITY AND TYPE OF GARMENTS: <br>
            <br>
              {!! str_replace('&','&amp;',implode("<br>", $export->po_garment_description)) !!}
            </th>
            <th colspan="1" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"></th>
            <th colspan="1" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"></th>
            <th colspan="1" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"></th>
            <th colspan="3" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"></th>
          </tr>

          <tr class="text-center">
            <th colspan="3" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">STYLES NAME</th>
            <th colspan="3" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">CONTRACT NO.</th>
            <th colspan="2" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">PO NAME</th>
            <th colspan="3" style=" font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">COLOR</th>
            <th colspan="1" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"></th>
            <th colspan="1" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"></th>
            <th colspan="1" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"></th>
            <th colspan="3" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"></th>
          </tr>
          @foreach ($export->po_info as $key => $value)
          <tr class="text-center">
            <th colspan="3" style="font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$value->stl_no}}</th>
            <th colspan="3" style="font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"></th>
            <th colspan="2" style="font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$value->po_no}}</th>
            <th colspan="3" style="font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$value->pc9}}</th>
            <th colspan="1" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$value->carton_qty}} CTNS</th>
            <th colspan="1" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$value->inv_qty}} PCS</th>
            <th colspan="1" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">$ {{$value->unit_price}}</th>
            <th colspan="3" style=" text-align: right; font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">$ {{$value->value}}</th>
          </tr>
          @endforeach

          <tr class="text-center">
            <th colspan="11" style="text-align: left; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:200px;">
            HTS CODE :  {{$export->hs_code}}<br>
            CATEGORY :  {{$export->cat_no}}<br>
            <br>
            TOTAL CTN         :  {{$export->total_ctn_qty}} CTNS<br>
            TOTAL PCS         :  {{$export->total_invoice_qty}} PCS<br>
            TTL GR WT         :  {{$export->total_gross_weight}} KGS<br>
            TTL NET WT        :  {{$export->total_net_weight}} KGS<br>
            TTL CBM (VOLUME)  :  {{$export->total_cbm}} CBM<br>
            <br>
            COUNTRY OF ORIGIN : BANGLADESH
            </th>
            <th colspan="1" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:200px;"></th>
            <th colspan="1" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:200px;"></th>
            <th colspan="1" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:200px;"></th>
            <th colspan="3" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:200px;"></th>
          </tr>


           <tr class="text-center">
            <th colspan="14" style=" text-align: right; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">TOTAL</th>
            <th colspan="1" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$export->total_ctn_qty}} CTNS</th>
            <th colspan="1" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$export->total_invoice_qty}} PCS</th>
            <th colspan="1" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;"></th>
            <th colspan="3" style=" text-align: right; font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">$ {{$export->total_invoice_value}}</th>
          </tr>

          <tr class="text-center">
            <th colspan="17" style=" text-align: right; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">Grand Total :</th>
          
            <th colspan="3" style=" text-align: right; font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">$ {{$export->total_invoice_value}}</th>
          </tr>

          <tr class="text-center">
            <th colspan="20" style=" text-align: center; font-weight: bold; border: 1px solid black;  vertical-align: middle;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">SAY US DOLLARS: {{strtoupper($export->total_invoice_value_in_words)}}</th>
          </tr>
          <tr class="text-center">

            <th colspan="20" style=" text-align: left; font-weight: bold; border: 1px solid black;  vertical-align: top;  font-size: 9px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important; height:40px;">
             @if($export->hr_unit_id == 2)
             The Exporter "Cutting Edge Industries Ltd." having the REX number "{{ $export->decleration_data->rex_no }}" dt. {{ $export->decleration_data->rex_date }} of the products covered by this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according to <br>the rules of origin of the Generalized System of Preferences of European Union and that the origin criterion in "W" {{ $export->declaration_hscode }}
                          
            @elseif ($export->hr_unit_id == 1)
            The Exporter "MBM GARMENTS LTD." having the REX number "{{ $export->decleration_data->rex_no }}" dt. {{ $export->decleration_data->rex_date }} of the products covered by this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according to <br>the rules of origin of the Generalized System of Preferences of European Union and that the origin criterion in "W" {{ $export->declaration_hscode}}
                         
            @elseif ($export->hr_unit_id == 3)
            The Exporter "ABSOLUTE QUALITY WEAR LTD." having the REX number "{{ $export->decleration_data->rex_no }}" dt. {{ $export->decleration_data->rex_date }} of the products covered by this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according to <br>the rules of origin of the  Generalized System of Preferences of European Union and that the origin criterion in "W" {{ $export->declaration_hscode}}
             @endif
            </th>
          </tr>

          

            </tbody>

</table>

    </div>
</div>
