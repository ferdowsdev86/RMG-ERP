@extends('commercial.index')
@section('content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Merchandising </a>
                </li>
                <li>
                    <a href="#"> Import </a>
                </li>
                <li class="active">BTB(Fabric, Accessories) Edit</li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="page-content">
            <div class="page-header">
                <h1>Import <small><i class="ace-icon fa fa-angle-double-right"></i> BTB(Fabric, Accessories) Amend</small></h1>
            </div>
            @include('inc/message')
            <form class="form-horizontal" role="form" method="post" action="{{ url('commercial/import/ilc/btb_amend')  }}" enctype="multipart/form-data">
                <div class="row">
                  <!-- Display Erro/Success Message -->
                
                     {{ csrf_field() }}
                    {{-- Part 1 --}}
                    <div class="col-sm-12">
                        <input type="hidden" name="btb_id" value="{{ $btb->id }}">
                        <input type="hidden" name="btb_lc_no" value="{{ $btb->lc_no }}">
                        <div class="col-sm-4">
                            <div class="form-group" style='pointer-events: none;'>
                                <label class="col-sm-4 control-label no-padding-right" for="cm_file_id" > File No<span style="color: red">&#42;</span></label>
                                <div class="col-sm-8">
                                    {{ Form::select('cm_file_id', $fileList, $btb->cm_file_id, ['id'=>'cm_file_id', 'placeholder' =>'Select File', 'class' => 'col-xs-12', 'data-validation'=>'required','disabled'=>'disabled'])}}
                                </div>
                            </div>

                            <div class="form-group" style='pointer-events: none;'>
                                <label class="col-sm-4 control-label no-padding-right" for="mr_supplier_sup_id" > Supplier<span style="color: red">&#42;</span></label>
                                <div class="col-sm-8">
                                    {{ Form::select('mr_supplier_sup_id', $supplierList, $btb->mr_supplier_sup_id, ['id'=>'mr_supplier_sup_id', 'placeholder' =>'Select Supplier', 'class' => 'col-xs-12', 'data-validation'=>'required','disabled'=>'disabled'])}}
                                </div>
                            </div>
                            
                            <div class="form-group ">
                                <label class="col-sm-4 control-label no-padding-right" for="lc_no"> L/C No <span style="color: red">&#42;</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="lc_no" id="lc_no" value="{{ $btb->lc_no }}" placeholder="Import L/C No" class="col-xs-12 form-control" data-validation="required length custom" data-validation-length="1-45" readonly="readonly" />
                                </div>
                            </div>
                            <div class="form-group ">
                                <label class="col-sm-4 control-label no-padding-right" for="b2b_amend_total_amount">L/C Amount <span style="color: red">&#42;</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="b2b_amend_total_amount" id="b2b_amend_total_amount" value="{{ (!empty($last_amend->amend_total_lc_amount)?$last_amend->amend_total_lc_amount:null ) }}" placeholder="L/C Amount" class="col-xs-12 form-control" data-validation="required number" data-validation-allowing="float"/>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                                
                            <table class="panel table table-bordered" border="1">
                                <thead>
                                    <tr>
                                        <th>Ref No</th>
                                        <th>PI No</th>
                                        <th>PI Value</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="pi_bom_table">
                                    {!!$pi_raws!!}
                                </tbody>
                            </table>
                        </div>
                        <div class="col-sm-4">
                            @if(count($newAmend)>0)
                            <div class="panel panel-danger" style="padding:0;">
                                <div class="panel-heading">
                                    <h6>Need Amendment</h6>
                                </div>
                                <div class="panel-body"  style="padding:10px;" >
                                    <table class="table table-bordered" border="1">
                                        <thead>
                                            <tr>
                                                <th>PI No</th>
                                                <th>PI Value</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody >
                                        @foreach($newAmend as $newA)
                                            <tr>
                                                <th>{{$newA->pi_no}}</th>
                                                <th>{{$newA->total_pi_value}}</th>
                                                <th><input type="checkbox" class="btb_amend_checkbox" data-pi="{{$newA->total_pi_value}}" value="{{$newA->pi_id}}" ></th>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @endif
                        </div>
                            
                        
                    </div>
                    <div class="col-sm-12" id="amend_div">
                        <legend>New Amendment</legend>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="am_amend_id" >Amendment No</label>
                                <div class="col-sm-8">
                                    <input type="text" name="am_amend_id" id="am_amend_id" value="{{ (!empty($last_amend->amend_no)?($last_amend->amend_no+1):$last_amend->amend_no+1) }}" class="col-xs-12 form-control" readonly/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="am_amend_date" >Amendment Date<span style="color: red">&#42;</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="am_amend_date" id="am_amend_date" value="{{ old('am_amend_date') }}" class="col-xs-12 form-control datepicker" data-validation="required" placeholder="Amendment Date"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="am_reason" >Amendment Reason<span style="color: red">&#42;</span></label>
                                <div id="am-reason" class="col-sm-8">
                                    <select class="col-xs-12 am_reason" name="am_reason" id="am_reason" style="width: 100%" data-validation="required">
                                        <option value="">Select Amendment Reason</option>
                                        <option value="Value Increase">Value Increase</option>
                                        <option value="Value Decrease">Value Decrease</option>
                                        <option value="Others">Others</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="am_amend_value" >Amendment Value<span style="color: red">&#42;</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="am_amend_value" id="am_amend_value" value="{{ old('am_amend_value') }}" class="col-xs-12 form-control am_value" data-validation="required number" data-validation-allowing="float" placeholder="Amendment Value"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="am_ship_date" >Last Ship Date<span style="color: red">&#42;</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="am_ship_date" id="am_ship_date" value="{{ old('am_ship_date') }}" class="col-xs-12 form-control datepicker" data-validation="required" placeholder="Last Ship Date"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="am_expiry_date" >Expiry Date <span style="color: red">&#42;</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="am_expiry_date" id="am_expiry_date" value="{{ old('am_expiry_date') }}" class="col-xs-12 form-control datepicker" data-validation="required" placeholder="Expiry Date"/>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="am_lca_no" >LCA No<span style="color: red">&#42;</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="am_lca_no" id="am_lca_no" value="{{ old('am_lca_no') }}" placeholder="LCA No" class="col-xs-12 form-control" data-validation="required length custom" data-validation-length="1-45"/>
                                </div>
                            </div>

                            <div class="form-group ">
                                <label class="col-sm-4 control-label no-padding-right" for="am_remark">Remarks<span style="color: red">&#42;</span></label>
                                <div class="col-sm-8">
                                    <textarea name="am_remark" class="col-xs-12" id="am_remark" data-validation="required" placeholder="Amendment Remarks">{{old('am_remark')}}</textarea>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="am_total_amount" >Total Amount</label>
                                <div class="col-sm-8">
                                    <input type="text" id="am_total_amount" name="am_total_amount"   class="col-xs-12 form-control" value='{{ (!empty($last_amend->amend_total_lc_amount)?$last_amend->amend_total_lc_amount:null ) }}' placeholder="Total Amount" readonly/>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
$(document).ready(function(){
     //show amendment div
    var checked_pi = [];
    $("#amend_button").on('click', function(){
        var total_am_val = $('#b2b_amend_total_amount').val();
        $('#amend_div').removeClass('hide');
        $('#amend_button').attr("disabled","disabled");
        $('#am_total_amount').val(total_am_val);
        $("#am_amend_value").val(0);
        
    });
    
    var am_amount = 0;
    $(document).on('click','.btb_amend_checkbox',function() {
        var val = $(this).val();
        var lc_amount = parseFloat($("#am_total_amount").val());
        if($(this).is(":checked")) {
            checked_pi.push(val);
            if(checked_pi.length > 0) {
                $('#amend_div').removeClass('hide');
                $('#amend_button').attr("disabled","disabled");
                $('#am-reason').attr("style","pointer-events:none;");
                $("#am_reason option[value='Value Increase']").attr('selected', 'selected');
                $("#am_reason").select2().val('Value Increase');
            }
            lc_amount += parseFloat($(this).data('pi'));
            am_amount += parseFloat($(this).data('pi'));
            //$('#am_total_amount').val(lc_amount);
            //$("#am_amend_value").val(am_amount);
            var appendItem = '<input class="amend_pi" type="hidden" name="amend_pi[]" value="'+val+'"></input>';
            $(this).parent().append(appendItem);
        }else{
            $(this).parent().find('.amend_pi').remove();
                checked_pi = jQuery.grep(checked_pi, function(value) {
                  return value != val;
            });
            lc_amount = lc_amount-parseFloat($(this).data('pi'));
            am_amount = am_amount-parseFloat($(this).data('pi'));
            
            if(checked_pi.length < 1) {
                $('#amend_div').addClass('hide');
                $('#amend_button').removeAttr("disabled");
                $('#am-reason').removeAttr("style");
                $("#am_reason").select2().val('');
                lc_amount =  $('#b2b_amend_total_amount').val();
                am_amount = 0;      
            }
        }
        $('#am_total_amount').val(lc_amount);
        $("#am_amend_value").val(am_amount);


        //update l/c amount
        
        /*$.each($("input[class='btb_amend_checkbox']:checked"), function(){
                
        });
        */

    });

    $(document).on('click','.amemded_pi_checkbox',function() {
        var val = $(this).val();
        var lc_amount = parseFloat($("#am_total_amount").val());
        if($(this).is(":checked")) {
            $("#am_reason option[value='Value Increase']").attr('selected', 'selected');
            $("#am_reason").select2().val('Value Increase');
            lc_amount += parseFloat($(this).data('pi'));
            am_amount += parseFloat($(this).data('pi'));
        }else{
            $("#am_reason option[value='Value Decrease']").attr('selected', 'selected');
            $("#am_reason").select2().val('Value Decrease');
            lc_amount = lc_amount-parseFloat($(this).data('pi'));
            am_amount = am_amount-parseFloat($(this).data('pi'));
        }
        $('#amend_div').removeClass('hide');
        $('#amend_button').attr("disabled","disabled");
        $('#am-reason').attr("style","pointer-events:none;");
        $('#am_total_amount').val(lc_amount);
        $("#am_amend_value").val($(this).data('pi'));

    });


    //calculate amendment total
    $("#am_amend_value").on('keyup', function(){
        var lc_amount= parseFloat($("#am_total_amount").val());
        var amend_amount= parseFloat($(this).val());
        if($("#am_reason").val()== "Value Decrease"){
            var total_amount= parseFloat((parseFloat(lc_amount)-parseFloat(amend_amount)).toFixed(2));
        }
        else{
            var total_amount= parseFloat((parseFloat(lc_amount)+parseFloat(amend_amount)).toFixed(2));
        }

        $("#am_total_amount").val(total_amount);
    });

     //select amendment reason
    $("#am_reason").on("change", function(){
        $("#am_amend_value").val("");
    });

    //show cancel date field
    $("#btb_status").on("change", function(){
        if($(this).val() == "0"){
            $("#cancel_date_div").removeClass("hide");
        }
        else{
            $("#cancel_date_div").addClass("hide");
        }
    });

});
</script>
@endsection
