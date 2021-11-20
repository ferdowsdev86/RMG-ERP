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
                <li class="active">  Export L/C Entry Update 2   </li>
            </ul><!-- /.breadcrumb -->
        </div>
        <div class="page-content">
              
            <form class="form-horizontal" role="form" method="post" enctype="multipart/form-data">
                    {{ csrf_field() }}
              <div class="row">
                <div class="col-sm-12">
                  <div class="panel panel-info"> 
                    <div class="panel-heading page-headline-bar">
                        <h5> 
                          Export L/C Entry Update 2 Edit
                          <div class="pull-right">
                            <a href="{{ url('/commercial/export/export-lc-update-screen-list') }}" class="btn btn-primary btn-sm" role="button" rel='tooltip' data-tooltip-location='left' style="padding:3px 5px;margin-left:5px;z-index:100;" data-tooltip='Export L/C Entry Update 2 List' aria-disabled="true"><i class="fa fa-list"></i> 
                            </a> 
                            @if($check)
                            <a href="{{ url('commercial/export/export-lc-update-screen3-edit/'.$check->id )}}" class="btn btn-sm btn-success "  rel='tooltip' data-tooltip-location='left' data-tooltip='View Export L/C Entry Update 3' style="padding:3px 7px;">
                              <i class="fa fa-angle-double-right"></i>
                              </a>
                           @else
                            <a href="{{ url('commercial/export/export-lc-update-screen3?invoice=').$update2->invoice_no.'&&unit='.$update2->unit_id }}" rel='tooltip' data-tooltip-location='left' data-tooltip='Add Export L/C Entry Update 3' style="padding:3px 7px;" class="btn btn-danger btn-sm ">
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
                              <label class="col-sm-4 control-label no-padding-right" for="unit" >Unit: <span style="color: red">&#42;</span></label>
                              <div class="col-sm-7">
                                  {{ Form::select('unit', $hr_unit, $update2->unit_id, ['placeholder'=>'Select ','id' =>'unit','class'=> 'form-control col-xs-10', 'disabled'=>'disabled']) }}
                              </div>
                            </div>
                            <div class="form-group">
                              <label class="col-sm-4 control-label no-padding-right" for="invoiceno" > Invoice No.: <span style="color: red">&#42;</span></label>
                              <div class="col-sm-7">
                                <select name="invoiceno" id="invoiceno" class="col-xs-12 form-control" data-validation="required" disabled="disabled">
                                    <option value="">Select</option>

                                </select>
                              </div>
                            </div>
                                  <div class="form-group">
                                  <label class="col-sm-4 control-label no-padding-right" for="cf_doc_dispatch_date" >C&F Doc Dispatch Date : </label>
                                  <div class="col-sm-7">
                                     <input type="text"  name="cf_doc_dispatch_date" class="col-xs-12 datepicker"  value="{{$update2->cnf_doc_dispatch_date}}" />
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label class="col-sm-4 control-label no-padding-right" for="ex_fty_date" >Ex-Fty Date:<span style="color: red">&#42;</span></label>
                                  <div class="col-sm-3">
                                       <input type="text" name="ex_fty_date" placeholder="Y-m-d" class="col-xs-12 datepicker" value="{{$update2->ex_fty_date}}" data-validation="required"/>
                                  </div>
                                  <div class="col-sm-4">
                                    <input type="text" name="agent_invoice_no" id="agent-invoice-no" placeholder="enter" value="{{$update2->agent_inv_no}}" class="col-xs-12" readonly/>
                                  </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label no-padding-right" for="shipping_company" >Shipping Company: </label>
                                    <div class="col-sm-7">
                                      <input type="text" name="shipping_company" placeholder="Enter" class="col-xs-12" value="{{$update2->ship_company}}" />
                                    </div>
                                  </div>
                              <div class="form-group">
                                  <label class="col-sm-4 control-label no-padding-right" for="staffing_date" >Staffing Date: </label>
                                  <div class="col-sm-7">
                                    <input type="text" name="staffing_date" placeholder="Y-m-d" class="col-xs-12 datepicker" value="{{$update2->staffing_date}}" />
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label class="col-sm-4 control-label no-padding-right" for="feeder_vessel_name_no" >Feeder Vessel Name & No:</label>
                                  <div class="col-sm-7"> 
                                    <input type="text" name="feeder_vessel_name_no" class="col-xs-12" value="{{$update2->feeder_vessel_details}}" />
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label class="col-sm-4 control-label no-padding-right" for="vessel_berth" >Vessel Berth:</label>
                                  <div class="col-sm-7">
                                     <input type="text" name="vessel_berth" placeholder="Enter"  class="col-xs-12" value="{{$update2->vessel_berth}}" />
                                  </div>
                             </div>
                          </div>
                          <div class="col-sm-6">

                            <!-- SECOND COLUMN BEGINS -->
                              <div class="form-group">
                                  <label class="col-sm-4 control-label no-padding-right" for="shipping_bill_no" >Shipping Bill No.:</label>
                                  <div class="col-sm-7">
                                      <input type="text" name="shipping_bill_no" placeholder="Enter" class="form-control" value="{{$update2->ship_bill_no}}" />
                                  </div>
                             </div>
                             <div class="form-group">
                                  <label class="col-sm-4 control-label no-padding-right" for="shipping_bill_date" >Shipping Bill Date:</label>
                                  <div class="col-sm-7">
                                      <input type="text" name="shipping_bill_date" placeholder="Y-m-d" class="form-control datepicker" value="{{$update2->ship_bill_date}}" />
                                  </div>
                             </div>
                             <div class="form-group">
                                  <label class="col-sm-4 control-label no-padding-right" for="examine_date" >Examine Date:</label>
                                  <div class="col-sm-7">
                                      <input type="text" name="examine_date" placeholder="Y-m-d" class="form-control datepicker" value="{{$update2->examine_date}}" />
                                  </div>
                             </div>
                             <div class="form-group">
                                  <label class="col-sm-4 control-label no-padding-right" for="exp_release_date" >Exp. Release Date:</label>
                                  <div class="col-sm-7">
                                    <input type="text" name="exp_release_date" placeholder="Y-m-d" class="col-xs-12 datepicker" value="{{$update2->exp_release_date}}" />
                                  </div>
                                </div>
                                <div class="form-group ">
                                    <div class="checkbox">
                                      <label>
                                        <input id="final_date" name="final_date" class="ace ace-checkbox-2" type="checkbox" <?= $update2->final_date_status == 1 ? 'checked':''; ?>>
                                        <span class="lbl"> Final Date</span>
                                      </label>
                                    </div>
                                </div>
                                <div class="form-group">
                                  <label class="col-sm-4 control-label no-padding-right" for="transport_doc_no_of_ship_co" >Transport Doc No of Ship. Co.:</label>
                                  <div class="col-sm-7">
                                      <input type="text" id="transport_doc_no" name="transport_doc_no_of_ship_co"placeholder="Enter" class="form-control" value="{{$update2->transp_doc_no}}" />
                                  </div>
                             </div>
                            <div class="form-group">
                                  <label class="col-sm-4 control-label no-padding-right" for="transport_doc_date_of_ship_co" >Transport Doc Date of Ship. Co.:</label>
                                  <div class="col-sm-7">
                                      <input type="text" id="transport_doc_date" name="transport_doc_date_of_ship_co"placeholder="Enter" class="form-control datepicker" value="{{$update2->transp_doc_date}}" />
                                  </div>
                             </div>

                           </div>
                       <!-- /.col -->
                        <div class="row">
                          <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="bomTable" class="table table-bordered table-highlight" >
                                    <thead>
                                        <th>Container No.</th>
                                        <th>Size</th>
                                        <th>Container SI.</th>
                                        <th>Quantity</th>
                                        <th>UoM</th>
                                        <th>PKg</th>
                                        <th></th>
                                    </thead>
                                    <tbody class="addRemove min-font" style="background-color: none;" >
                                      <?php if(count($update2_container) == 0) { ?>
                                        <tr id="invoice0" class="no-padding" style="padding-bottom: 0px; margin-bottom: 0px;">
                                            <td style="max-height: 100%;">
                                               <input type="text" name="data[0][containerno]" placeholder="Enter" class="form-control outline-none" style="min-width: 100%; height: 100%;border: none; border-width: 0;
                                               box-shadow: none; " />
                                               <!-- <input type="hidden" name="rowno[]" value="invoice0"  class="invrow" /> -->
                                            </td>
                                            <td style="max-width:122px;">
                                                 <input type="text" name="data[0][size]" class="form-control" placeholder="Enter" style="min-width: 100%; height: 100%;border: none; border-width: 0; box-shadow: none; "/>
                                            </td>

                                            <td style="max-width:122px;">
                                               <input type="text" name="data[0][containersi]" id="pidate" class="form-control pidate" placeholder="Enter" style="min-width: 100%; height: 100%;border: none; border-width: 0; box-shadow: none; "/>
                                            </td>

                                            <td>
                                               <input type="text" name="data[0][qty]" id="qty" class="form-control" placeholder="Enter" style="min-width: 100%; height: 100%;border: none; border-width: 0; box-shadow: none; " />
                                            </td>

                                            <td style="max-width:100px; " >
                                               

                                                 {{ Form::select('data[0][uom]', $uom, null, ['placeholder'=>'Select ','class'=> 'form-control', 'style'=>'height: 26px; ' ]) }}
                                            </td>
                                            <td>
                                               <input type="text" name="data[0][pkg]" id="pkg" class="form-control" placeholder="Enter" style="min-width: 100%; height: 100%;border: none; border-width: 0; box-shadow: none; " />
                                            </td>
                                            <td style="vertical-align: middle;text-align: center;">
                                                <button style="border-bottom-width: 0px; border-top-width: 0px;" type="button" class="btn btn-xs btn-success AddBtn">+</button>&nbsp
                                                <button style="border-bottom-width: 0px; border-top-width: 0px;" type="button" class="btn btn-xs btn-danger RemoveBtn"><i class="fa fa-trash"></i></button>
                                            </td>
                                        </tr>
                                      <?php } ?>
                                      <?php foreach ($update2_container as $container) {?>

                                        <tr id="invoice0" class="no-padding" style="padding-bottom: 0px; margin-bottom: 0px;">
                                            <td style="max-height: 100%;">
                                               <input type="text" name="data[0][containerno]" placeholder="Enter" class="form-control outline-none" style="min-width: 100%; height: 100%;border: none; border-width: 0;
                                               box-shadow: none; " value="{{$container->container_no}}"/>
                                               <!-- <input type="hidden" name="rowno[]" value="invoice0"  class="invrow" /> -->
                                            </td>
                                            <td style="max-width:122px;">
                                                 <input type="text" name="data[0][size]" class="form-control" placeholder="Enter" style="min-width: 100%; height: 100%;border: none; border-width: 0; box-shadow: none; " value="{{$container->size}}"/>
                                            </td>

                                            <td style="max-width:122px;">
                                               <input type="text" name="data[0][containersi]" id="pidate" class="form-control pidate" placeholder="Enter" style="min-width: 100%; height: 100%;border: none; border-width: 0; box-shadow: none; " value="{{$container->container_sl}}"/>
                                            </td>

                                            <td>
                                               <input type="text" name="data[0][qty]" id="qty" class="form-control" placeholder="Enter" style="min-width: 100%; height: 100%;border: none; border-width: 0; box-shadow: none; " value="{{$container->qty}}"/>
                                            </td>

                                            <td style="max-width:100px; " >
                                              

                                                 {{ Form::select('data[0][uom]', $uom, $container->uom, ['placeholder'=>'Select ','class'=> 'form-control', 'style'=>'height: 26px; ' ]) }}
                                            </td>
                                            <td>
                                               <input type="text" name="data[0][pkg]" id="pkg" class="form-control" placeholder="Enter" style="min-width: 100%; height: 100%;border: none; border-width: 0; box-shadow: none; " value="{{$container->pkg}}"/>
                                            </td>
                                            <td style="vertical-align: middle;text-align: center;">
                                                <button style="border-bottom-width: 0px; border-top-width: 0px;" type="button" class="btn btn-xs btn-success AddBtn">+</button>&nbsp
                                                <button style="border-bottom-width: 0px; border-top-width: 0px;" type="button" class="btn btn-xs btn-danger RemoveBtn"><i class="fa fa-trash"></i></button>
                                            </td>
                                        </tr>
                                      <?php  } ?>
                                    </tbody>
                                </table>
                              </div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                              <div class="clearfix form-actions">
                                    <div class="col-sm-offset-5 col-sm-7"> <input type="hidden" name="impdatatype"placeholder="Enter" class="form-control" value="Foreign" />
                                       <input type="hidden" name="import_id" placeholder="Enter" class="form-control" value="" />
                                        <button class="btn btn-info" type="submit">
                                            <i class="ace-icon fa fa-check bigger-110"></i> Update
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
              </div><!--- /. Row Form 1---->
            </form>
          </div><!-- /.page-content -->
    </div>
</div>

<script type="text/javascript">
$(document).ready(function(){

   var count = 1;
  //Add More Invoice Table

    $('body').on('click', '.AddBtn', function(){

        var data = '<tr id="invoice'+count+'" class="no-padding">'+
            '<td>'+
           '<input type="text" name="data['+count+'][containerno]" placeholder="Enter" class="form-control" style="min-width: 100%; height: 100%;border: none; border-width: 0; box-shadow: none; " />'+

        '</td>'+
        '<td>'+
             '<input type="text" name="data['+count+'][size]" class="form-control" placeholder="Enter" style="min-width: 100%; height: 100%;border: none; border-width: 0; box-shadow: none; " />'+
       ' </td>'+

       '<td>'+
          '<input type="text" name="data['+count+'][containersi]" id="pidate" class="form-control pidate" placeholder="Enter" style="min-width: 100%; height: 100%;border: none; border-width: 0; box-shadow: none; "  />'+
       '</td>'+
            '<td>'+
               '<input type="text" name="data['+count+'][qty]" id="qty" class="form-control" placeholder="Enter" style="min-width: 100%; height: 100%;border: none; border-width: 0; box-shadow: none; " />'+
            '</td>'+
            '<td style="max-width:100px;">'+
                 '<select name="data['+count+'][uom]"  class="form-control" style="height: 26px;">'+
                     '<option value="">Select</option>'+
                     '<?php foreach ($uom as $key => $value) { ?>'+
                       '<option value="'+'<?= $value ?>'+'">'+'<?= $value ?>'+'</option>'+
                     '<?php } ?>'+
                 '</select>'+
            '</td>'+
            '<td>'+
               '<input type="text" name="data['+count+'][pkg]" id="pkg" class="form-control" placeholder="Enter" style="min-width: 100%; height: 100%;border: none; border-width: 0; box-shadow: none; " />'+
            '</td>'+
            '<td style="vertical-align: middle;text-align: center;">'+
                '<button style="border-bottom-width: 0px; border-top-width: 0px;" type="button" class="btn btn-xs btn-success AddBtn">+</button> &nbsp'+
                '<button style="border-bottom-width: 0px; border-top-width: 0px;" type="button" class="btn btn-xs btn-danger RemoveBtn"><i class="fa fa-trash"></></button>'+
            '</td>'+
      '</tr>';

    $('.addRemove').append(data);
    $('select').select2();
      count++;
    });

    $('body').on('click', '.RemoveBtn', function(){
        //
        var rowid=$(this).parent().parent().attr("id");
         if(rowid != 'invoice0'){
           $(this).parent().parent().remove();
           $("table."+rowid).remove();
          }
      // remove table with rowid class name
    });

    var unit_id = $('#unit').find(":selected").val();
    // console.log(unit_id);
    if(unit_id){
         $.ajax({
            // url:'/commercial/export/get-invoice-no-by-hr-unit-id/'+unit_id,
            url:"{{url('commercial/export/get-invoice-no-by-hr-unit-id')}}",
            type: 'get',
            data: { unit_id: unit_id },
            success: function (response) {
                if(response.length!=0){
                    var response = JSON.parse(response);
                    $('#invoiceno').empty();
                    $("#invoiceno").html('<option value="">Select</option>\n');
                    $.each(response, function( key,value ) {
                      $c='';
                      if(value == '<?= $update2->invoice_no; ?>'){
                        $c='selected';
                      }
                    var data = '<option value="">Select</option>\n'+
                    '<option value="'+key+'" '+$c+'>'+ value+'</option>\n';
                    $("#invoiceno").html(data);
                  });

                  }
                }
               })
             }else{
                $('#invoiceno').empty();
                $("#invoiceno").html('<option value="">Select</option>\n');
             }

    $("#unit").on('change',function(e){
      var unit_id = $('#unit').find(":selected").val();
      // console.log(unit_id);
      if(unit_id){
           $.ajax({
              // url:'/commercial/export/get-invoice-no-by-hr-unit-id/'+unit_id,
              url:"{{url('commercial/export/get-invoice-no-by-hr-unit-id')}}",
              type: 'get',
              data: { unit_id: unit_id },
              success: function (response) {
                  if(response.length!=0){
                      var response = JSON.parse(response);
                      $('#invoiceno').empty();
                      $("#invoiceno").html('<option value="">Select</option>\n');
                      $.each(response, function( key,value ) {
                      var data = '<option value="">Select</option>\n'+
                      '<option value="'+key+'">'+ value+'</option>\n';
                      $("#invoiceno").html(data);
                    });

                    }
                  }
                 })
               }else{
                  $('#invoiceno').empty();
                  $("#invoiceno").html('<option value="">Select</option>\n');
               }
    });
    $("#invoiceno").on('change',function(e){
      var invoiceno = $('#invoiceno').find(":selected").val();
      if(invoiceno){
           $.ajax({
              // url:'/commercial/export/get-agent-code-by-invoice-no/'+invoiceno,
              url:"{{url('commercial/export/get-agent-code-by-invoice-no')}}",
              type: 'get',
              data: {invoiceno: invoiceno },
              success: function (response) {

                      //var response = JSON.parse(response);
                      // $('#agent-invoice-no').empty();
                      console.log(response);
                      $("#agent-invoice-no").val(response);


                  }
                 })
               }else{
                 $('#agent-invoice-no').empty();
               }
    });


     $(document).on('keyup',"#transport_doc_no", function(){
       var transport_doc_date = $('#transport_doc_date').val();
       var transport_doc_no = $('#transport_doc_no').val();
       if(transport_doc_date && transport_doc_no){
          $("#final_date").prop( "checked", true );
      }else{
          $("#final_date").prop( "checked", false );
      }
    });

    $(document).on('dp.change',"#transport_doc_date", function(){
       var transport_doc_date = $('#transport_doc_date').val();
       var transport_doc_no = $('#transport_doc_no').val();
       if(transport_doc_date && transport_doc_no){
          $("#final_date").prop( "checked", true );
      }else{
          $("#final_date").prop( "checked", false );
      }
    });

});

</script>
@endsection
