@extends('commercial.index')
@section('content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Commercial </a>
                </li>
                <li>
                    <a href="#"> Export </a>
                </li>
                <li class="#"> Export L/C</li>
                <li class="active">  Export L/C Entry Update  3   </li>
            </ul><!-- /.breadcrumb -->
        </div>
        <div class="page-content">
              
             <form class="form-horizontal" role="form" method="post"  enctype="multipart/form-data">
                    {{ csrf_field() }}
              <div class="row">
                <div class="col-sm-12">
                    <div class="panel panel-info"> 
                      <div class="panel-heading page-headline-bar">
                          <h5>
                            Export L/C Entry Update  3 Edit
                              <div class="pull-right">
                                <a href="{{ url('/commercial/export/export-lc-update-screen-list-3') }}" class="btn btn-primary btn-sm" role="button" rel='tooltip' data-tooltip-location='left' style="padding:3px 5px;margin-left:5px;z-index:100;" data-tooltip='Export L/C Entry Update  3 List' aria-disabled="true"><i class="fa fa-list"></i> 
                                </a> 
                                @if($check)
                                <a href="{{ url('commercial/export/exportLcEntry_edit/'.$check->id )}}" class="btn btn-sm btn-success "  rel='tooltip' data-tooltip-location='left' data-tooltip='View Export L/C Entry Update  5' style="padding:3px 7px;">
                                  <i class="fa fa-angle-double-right"></i>
                                  </a>
                               @else
                                <a href="{{ url('commercial/export/exportLcEntry?invoice=').$update2->invoice_no.'&&unit='.$update2->unit_id }}" rel='tooltip' data-tooltip-location='left' data-tooltip='Add Export L/C Entry Update  5' style="padding:3px 7px;" class="btn btn-danger btn-sm ">
                                      <i class="fa fa-angle-double-right"></i>
                                </a>
                                @endif
                          </div>
                          </h5>
                      </div>
                      <div class="panel-body">
                  <!-- Display Erro/Success Message -->
                        @include('inc/message')
                          <div class="col-sm-6">
                              <!-- PAGE CONTENT BEGINS -->
                              <div class="form-group">
                                <div class="col-sm-1"></div>
                                <label class="col-sm-4 control-label no-padding-right" for="unit" >Unit: <span style="color: red">&#42;</span></label>
                                <div class="col-sm-6">
                                    {{ Form::select('unit', $hr_unit, $update3->hr_unit, ['placeholder'=>'Select ','id' =>'unit','class'=> 'form-control col-xs-10', 'data-validation'=>'required']) }}
                                </div>
                              </div>
                              <div class="form-group">
                              <div class="col-sm-1"></div>
                                <label class="col-sm-4 control-label no-padding-right" for="invoiceno" > Invoice No.: <span style="color: red">&#42;</span></label>
                                <div class="col-sm-6">
                                  <select name="invoiceno" id="invoiceno" class="col-xs-12 form-control" data-validation="required">
                                      <option value="">Select</option>

                                  </select>
                                </div>
                              </div>
                                    <div class="form-group">
                                    <div class="col-sm-1"></div>
                                    <label class="col-sm-4 control-label no-padding-right" for="vessel_sail" > Vessel Sail:<span style="color: red">&#42;</span> </label>
                                    <div class="col-sm-6">
                                       <input type="text" placeholder="Y-m-d"  name="vessel_sail" class="col-xs-12 datepicker" data-validation="required" value="{{$update3->vessel_sail}}" />
                                    </div>
                                  </div>
                                  <div class="form-group">
                                  <div class="col-sm-1"></div>
                                    <label class="col-sm-4 control-label no-padding-right" for="forwarder_name" >Forwarder Name: <span style="color: red">&#42;</span></label>
                                    <div class="col-sm-6">
                                         <input type="text" name="forwarder_name" placeholder="enter" class="col-xs-12" value="{{$update3->forwarder_name}}" data-validation="required"/>
                                    </div>
                                  </div>
                                  <div class="form-group">
                                  <div class="col-sm-1"></div>
                                      <label class="col-sm-4 control-label no-padding-right" for="fcr_no" >FCR No: </label>
                                      <div class="col-sm-6">
                                        <input type="text" name="fcr_no" placeholder="Enter" class="col-xs-12" value="{{$update3->fcr_no}}" />
                                      </div>
                                    </div>
                                <div class="form-group">
                                <div class="col-sm-1"></div>
                                    <label class="col-sm-4 control-label no-padding-right" for="fcr_date" >FCR Date: <span style="color: red">&#42;</span></label>
                                    <div class="col-sm-6">
                                      <input type="text" name="fcr_date" placeholder="Y-m-d" class="col-xs-12 datepicker" value="{{$update3->fcr_date??''}}" data-validation="required"/>
                                    </div>
                                  </div>
                                  <div class="form-group">
                                  <div class="col-sm-1"></div>
                                    <label class="col-sm-4 control-label no-padding-right" for="hub" >Hub: </label>
                                    <div class="col-sm-6">
                                        {{ Form::select('hub', $hub, $update3->cm_hub_id, ['placeholder'=>'Select ','id' =>'unit','class'=> 'form-control col-xs-10']) }}
                                    </div>
                                  </div>
                                  <div class="form-group">
                                  <div class="col-sm-1"></div>
                                    <label class="col-sm-4 control-label no-padding-right" for="mother_vessel" >Mother Vessel: </label>
                                    <div class="col-sm-6">
                                      <input type="text" name="mother_vessel" placeholder="enter" class="col-xs-12" value="{{$update3->mother_vessel}}" />
                                    </div>
                                  </div>
                                  <div class="form-group">
                                  <div class="col-sm-1"></div>
                                    <label class="col-sm-4 control-label no-padding-right" for="voyage" >Voyage: </label>
                                    <div class="col-sm-6">
                                       <input type="text" name="voyage"placeholder="Enter"  class="col-xs-12" value="{{$update3->voyage}}" />
                                    </div>
                               </div>
                                  <div class="form-group">
                                  <div class="col-sm-1"></div>
                                    <label class="col-sm-4 control-label no-padding-right" for="etd_hub" >ETD Hub: </label>
                                    <div class="col-sm-6">
                                        <input type="text" name="etd_hub" placeholder="Y-m-d" class="form-control datepicker" value="{{$update3->etd_hub}}" />
                                    </div>
                               </div>
                              <div class="form-group">
                              <div class="col-sm-1"></div>
                                    <label class="col-sm-4 control-label no-padding-right" for="eta_destination" >ETD Destination: </label>
                                    <div class="col-sm-6">
                                        <input type="text" name="eta_destination" placeholder="Y-m-d" class="form-control datepicker" value="{{$update3->eta_destination}}" />
                                    </div>
                               </div>
                               <div class="form-group">
                               <div class="col-sm-1"></div>
                                   <label class="col-sm-4 control-label no-padding-right" for="doc_sub_to_buyer" >Doc Sub. To Buyer: </label>
                                   <div class="col-sm-6">
                                       <input type="text" name="doc_sub_to_buyer" placeholder="Y-m-d" class="form-control datepicker" value="{{$update3->doc_sub_buyer}}" />
                                   </div>
                              </div>
                              <div class="form-group">
                              <div class="col-sm-1"></div>
                                   <label class="col-sm-4 control-label no-padding-right" for="payment_invoice_sd" >Payment Invoice SD: </label>
                                   <div class="col-sm-6">
                                       <input type="text" name="payment_invoice_sd" placeholder="Enter" class="form-control " value="{{$update3->payment_inv_sd}}" />
                                   </div>
                              </div>
                              <div class="form-group">
                              <div class="col-sm-1"></div>
                                   <label class="col-sm-4 control-label no-padding-right" for="bi_surrender_date" >BI. Surrender Date: </label>
                                   <div class="col-sm-6">
                                       <input type="text" name="bi_surrender_date" placeholder="Y-m-d" class="form-control datepicker" value="{{$update3->bl_surrender_date}}" />
                                   </div>
                              </div>
                              
                             </div>
                            <div class="col-sm-6">
                              <!-- SECOND COLUMN BEGINS -->
                                  <div class="form-group">
                                  <div class="col-sm-1"></div>

                                   <label class="col-sm-4 control-label no-padding-right" for="ic_rec_date" >I.C Rec Date: </label>
                                   <div class="col-sm-6">
                                     <input type="text" name="ic_rec_date" placeholder="Y-m-d" class="col-xs-12 datepicker" value="{{$update3->ic_rec_date}}" />
                                   </div>
                                 </div>
                                 <div class="form-group">
                                 <div class="col-sm-1"></div>
                                      <label class="col-sm-4 control-label no-padding-right" for="f_amount" >F. Amount: </label>
                                      <div class="col-sm-3">
                                        <input type="text" name="f_amount" placeholder="enter" class="col-xs-12" value="{{$update3->f_amount}}" />
                                      </div>
                                      <div class="col-sm-3">
                                        <?php
                                            $currancy = array(
                                                   'USD' => 'USD',
                                                   'EUR' => 'EUR',
                                                   'GBP' => 'GBP',
                                                   'BDT' => 'BDT'
                                                  );
                                        ?>
                                        {{ Form::select('f_amount_currancy', $currancy, $update3->amount_currency, ['placeholder'=>'Currancy','id' =>'unit','class'=> 'form-control col-xs-10']) }}
                                      </div>
                                    </div>

                                 <div class="form-group">
                                 <div class="col-sm-1"></div>
                                   <label class="col-sm-4 control-label no-padding-right" for="marine_insurance_value" >Marine Insurance Value: </label>
                                    <div class="col-sm-3">
                                      <input type="text" name="marine_insurance_value" placeholder="enter" class="col-xs-12" value="{{$update3->marine_ins_value}}" />
                                    </div>
                                    <div class="col-sm-3">
                                      {{ Form::select('marine_insurance_value_currancy', $currancy, $update3->marine_ins_currency, ['placeholder'=>'Currancy','id' =>'unit','class'=> 'form-control col-xs-10']) }}
                                    </div>
                                </div>
                                <div class="form-group">
                                <div class="col-sm-1"></div>
                                     <label class="col-sm-4 control-label no-padding-right" for="insurance_charge" >Insurance Charge: </label>
                                     <div class="col-sm-3">
                                       <input type="text" name="insurance_charge" placeholder="enter" class="col-xs-12" value="{{$update3->insurance_charge}}" />
                                     </div>
                                     <div class="col-sm-3">
                                       {{ Form::select('insurance_charge_currancy', $currancy, $update3->insurance_currency, ['placeholder'=>'Currancy','id' =>'unit','class'=> 'form-control col-xs-10']) }}
                                     </div>
                                </div>
                                <div class="form-group">
                                <div class="col-sm-1"></div>
                                      <label class="col-sm-4 control-label no-padding-right" for="shipping_doc_courier_name" >Shipping DOc Courier Name: </label>
                                      <div class="col-sm-6">
                                        <input type="text" name="shipping_doc_courier_name" placeholder="enter" class="col-xs-12" value="{{$update3->shipping_doc_courier_name}}" />
                                      </div>
                                </div>
                                <div class="form-group">
                                <div class="col-sm-1"></div>
                                     <label class="col-sm-4 control-label no-padding-right" for="shipping_doc_courier_number" >Shipping DOc Courier Number: </label>
                                     <div class="col-sm-6">
                                       <input type="text" name="shipping_doc_courier_number" placeholder="enter" class="col-xs-12" value="{{$update3->shipping_doc_courier_no}}" />
                                     </div>
                                </div>
                                <div class="form-group">
                                <div class="col-sm-1"></div>
                                      <label class="col-sm-4 control-label no-padding-right" for="shipping_doc_courier_date" >Shipping DOc Courier Date: </label>
                                      <div class="col-sm-6">
                                        <input type="text" name="shipping_doc_courier_date" class="col-xs-12 datepicker" value="{{$update3->shipping_doc_courier_date}}" />
                                      </div>
                                </div>
                                <div class="form-group">
                                <div class="col-sm-1"></div>
                                     <label class="col-sm-4 control-label no-padding-right" for="carrier_name" >Carrier Name: </label>
                                     <div class="col-sm-6">
                                       <input type="text" name="carrier_name" placeholder="enter" class="col-xs-12" value="{{$update3->carrier_name}}" />
                                     </div>
                                </div>
                                <div class="form-group">
                                <div class="col-sm-1"></div>
                                    <label class="col-sm-4 control-label no-padding-right" for="actual_freight_amt" >Actual Freight Amt: </label>
                                    <div class="col-sm-3">
                                      <input type="text" name="actual_freight_amt" placeholder="enter" class="col-xs-12" value="{{$update3->actual_fright_amt}}"/>
                                    </div>
                                    <div class="col-sm-3">
                                      {{ Form::select('actual_freight_amt_currancy', $currancy, $update3->actual_fright_currency, ['placeholder'=>'Currancy','id' =>'unit','class'=> 'form-control col-xs-10']) }}
                                    </div>
                                </div>
                                <div class="form-group">
                                <div class="col-sm-1"></div>
                                     <label class="col-sm-4 control-label no-padding-right" for="actual_freight_date" >Actual Freight Date: </label>
                                     <div class="col-sm-6">
                                       <input type="text" name="actual_freight_date" placeholder="Y-m-d" class="col-xs-12 datepicker" value="{{$update3->actual_fright_date}}" />
                                     </div>
                                </div>
                                <div class="form-group">
                                <div class="col-sm-1"></div>
                                    <label class="col-sm-4 control-label no-padding-right" for="import_fabric_from_epz" >Import Fabric from EPZ: </label>
                                    <!-- Default inline 1-->
                                    <?php
                                         $y=$n='';
                                         if($update3->import_from_epz == 1){
                                           $y ='checked';
                                         }elseif ($update3->import_from_epz == 0) {
                                           $n = "checked";
                                         }
                                    ?>
                                    <div class="col-sm-2">
                                    <div class="custom-control custom-radio custom-control-inline">
                                      <input type="radio" class="custom-control-input" id="defaultInline1" <?= $y; ?>  name="import_fabric_from_epz" value="1">
                                      <label class="custom-control-label" for="import_fabric_from_epz">YES</label>
                                    </div>
                                  </div>
                                    <!-- Default inline 2-->
                                    <div class="col-sm-2">
                                    <div class="custom-control custom-radio custom-control-inline">
                                      <input type="radio" class="custom-control-input" id="defaultInline2" <?= $n; ?> name="import_fabric_from_epz" value="0">
                                      <label class="custom-control-label" for="import_fabric_from_epz">No</label>
                                    </div>
                                  </div>
                                </div>

                                <div class="form-group">
                                <div class="col-sm-1"></div>
                                     <label class="col-sm-4 control-label no-padding-right" for="pass_book_vol_no" >Pass Book Vol No.: </label>
                                     <div class="col-sm-6">
                                       {{ Form::select('pass_book_vol_no', $passBookVol, $update3->volume_no, ['placeholder'=>'Select ','id' =>'pass_book_vol_no','class'=> 'form-control col-xs-10']) }}
                                     </div>
                                </div>
                                <div class="form-group">
                                <div class="col-sm-1"></div>
                                    <label class="col-sm-4 control-label no-padding-right" for="pass_book_page_no" >Pass Book Page No.: </label>
                                    <div class="col-sm-6">
                                      {{ Form::select('pass_book_page_no', $passBookPage, $update3->page_no, ['placeholder'=>'Select ','id' =>'pass_book_page_no','class'=> 'form-control col-xs-10']) }}
                                    </div>
                                </div>
                             </div>
                         <!-- /.col -->
                          <div class="col-sm-12">
                            <div class="clearfix form-actions">
                                  <div class="col-md-offset-5 col-md-7"> <input type="hidden" name="impdatatype"placeholder="Enter" class="form-control" value="Foreign" />
                                     <input type="hidden" name="import_id" placeholder="Enter" class="form-control" value="" />
                                      <button class="btn btn-info" type="submit">
                                          <i class="ace-icon fa fa-check bigger-110"></i> Submit
                                      </button>
                                      <button class="btn" type="reset">
                                          <i class="ace-icon fa fa-undo bigger-110"></i> Reset
                                      </button>
                                  </div>
                              </div>
                          </div>
                      </div>
                    </div>
                  </div>
                </div>
            </form>
          </div><!-- /.page-content -->
    </div>
</div>

<script type="text/javascript">
$(document).ready(function(){
  var unit_id = $('#unit').find(":selected").val();
  if(unit_id){
       $.ajax({
          // url:'/commercial/export/get-invoice-no-by-hr-unit-id/'+unit_id,
          url:"{{url('commercial/export/get-invoice-no-by-hr-unit-id')}}",
          type: 'get',
          data: {unit_id: unit_id },
          success: function (response) {
              if(response.length!=0){
                  var response = JSON.parse(response);
                  var data = '<option value="">Select</option>\n';
                  $.each(response, function( key,value ) {
                    $c='';
                    if(value == '<?= $update3->invoice_no; ?>'){
                      $c='selected';
                    }
                    data += '<option value="'+key+'" '+$c+'>'+ value+'</option>\n';
                  });
                  $("#invoiceno").html(data);
                }
              }
             })
           }else{
              $('#invoiceno').empty();
              $("#invoiceno").html('<option value="">Select</option>\n');
           }
    $("#unit").on('change',function(e){
      var unit_id = $('#unit').find(":selected").val();
      if(unit_id){
           $.ajax({
              // url:'/commercial/export/get-invoice-no-by-hr-unit-id/'+unit_id,
              url:"{{url('commercial/export/get-invoice-no-by-hr-unit-id')}}",
              type: 'get',
              data: {unit_id: unit_id },
              success: function (response) {
                  if(response.length!=0){
                      var response = JSON.parse(response);
                      var data = '<option value="">Select</option>\n';
                      $.each(response, function( key,value ) {
                        data+='<option value="'+key+'">'+ value+'</option>\n';
                      });

                      $("#invoiceno").html(data);
                    }
                  }
                 })
               }else{
                  $('#invoiceno').empty();
                  $("#invoiceno").html('<option value="">Select</option>\n');
               }
    });
    $("#pass_book_vol_no").on('change',function(e){
      var pass_book_vol_no = $('#pass_book_vol_no').find(":selected").val();
      if(pass_book_vol_no){
           $.ajax({
              // url:'/commercial/export/get-invoice-no-by-hr-unit-id/'+unit_id,
              url:"{{url('commercial/export/get-pass-book-page-no-by-pass-book-vol-no')}}",
              type: 'get',
              data: {pass_book_vol_no: pass_book_vol_no },
              success: function (response) {
                  if(response.length!=0){
                      var response = JSON.parse(response);
                      var data = '<option value="">Select</option>\n';
                      $("#pass_book_page_no").html('<option value="">Select</option>\n');
                      $.each(response, function( key,value ) {
                        data += '<option value="'+value+'">'+ value+'</option>\n';
                      });
                      $("#pass_book_page_no").html(data);
                    }
                  }
                 })
               }else{
                  $('#invoiceno').empty();
                  $("#invoiceno").html('<option value="">Select</option>\n');
               }
    });
});

</script>
@endsection
