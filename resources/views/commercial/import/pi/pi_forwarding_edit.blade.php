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
                <li class="active"> PI Forwarding </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="page-content">

                  <!-- Display Erro/Success Message -->
                
            <div class="row">
                <div class="panel panel-info">
                    <div class="panel-heading"><h6>PI Forwarding
                        <a href="{{ url('commercial/import/pi/pi-forwarding-list') }}" rel='tooltip' data-tooltip-location='left' data-tooltip='PI Forwarding List' class="btn-success btn-xx pull-right">PI Forwarding List
                        <i class="fa fa-list"></i>
                        </a>
                    </h6>
                    </div>

                    <!-- Widget Body -->
                    <div class="panel-body">
                        @include('inc/message')

                        <form class="form-horizontal" role="form" method="post" action="{{ url('commercial/import/pi/pi-forwarding-update')  }}" enctype="multipart/form-data">
                             {{ csrf_field() }}
                             <input type="hidden" name="pif_id" value="{{$piForwardMaster->id}}">
                             {{-- Part 1 --}}
                            <div class="col-sm-12">
                                <div class="col-sm-4">
                                    
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="cm_file_id" > File No<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            {{ Form::select('cm_file_id', $fileList, $piForwardMaster->cm_file_id, ['id'=>'cm_file_id', 'placeholder' =>'Select File', 'class' => 'col-xs-12', 'data-validation'=>'required', 'disabled'=>'disabled'])}}
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="mr_supplier_sup_id" > Supplier<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            {{ Form::select('mr_supplier_sup_id', $supplierList, $piForwardMaster->mr_supplier_sup_id, ['id'=>'mr_supplier_sup_id', 'placeholder' =>'Select Supplier', 'class' => 'col-xs-12', 'data-validation'=>'required', 'disabled'=>'disabled'])}}
                                        </div>
                                    </div>
                                    <div class="form-group" id="ref-form">
                                        <label class="col-sm-4 control-label no-padding-right" for="ref_no" > Ref. No<span style="color: red">&#42;</span> </label>
                                        <div class="col-sm-8">
                                            <input type="text" id="ref_no" name="ref_no" placeholder="Reference No" value="{{$piForwardMaster->ref_no}}" class="form-control col-xs-12" data-validation="required" data-validation-length="1-20" readonly="readonly" />
                                            <span id="error_stl_no"></span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="cm_payment_type_id" > Payment Type<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            {{ Form::select('cm_payment_type_id', $paymentTypeList, $piForwardMaster->cm_payment_type_id, ['id'=>'cm_payment_type_id', 'placeholder' =>'Select Payment Type', 'class' => 'col-xs-12','data-validation'=>'required'])}}
                                        </div>
                                    </div>
                                    <div class="form-group ">
                                        <label class="form-check-label col-sm-4 control-label no-padding-right" for="lc_status" >LC Status<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <div class="radio">
                                                
                                                <label>
                                                    <input class="ace" data-validation="required"  name="lc_status" type="radio" value="Foreign" {{ $piForwardMaster->lc_status == 'Foreign' ? 'checked' : '' }}>
                                                    <span class="lbl" value="Foreign"> Foreign</span>
                                                </label>
                                                <label>
                                                    <input class="ace" name="lc_status" type="radio" value="Local" {{ $piForwardMaster->lc_status == 'Local' ? 'checked' : '' }}>
                                                    <span class="lbl" value="Local"> Local</span>
                                                </label>
                                            </div>
                                       </div>
                                    </div>

                                    


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="cm_inco_term_id" >Inco Terms<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">

                                          {{ Form::select('cm_inco_term_id', $termList, $piForwardMaster->cm_inco_term_id,['id'=>'cm_inco_term_id', 'placeholder'=>'Select Inco. Term', 'class'=>'col-xs-12 form-control', 'data-validation'=>'required'])}}
                                        </div>
                                    </div>

                                    <div class="form-group ">
                                        <label class="col-sm-4 control-label no-padding-right" for="lc_amount">L/C Amount <span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="lc_amount" id="lc_amount" value="{{ $piForwardMaster->lc_amount }}" placeholder="L/C Amount" class="col-xs-12 form-control" data-validation="required number" data-validation-allowing="float" readonly/>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="lc_currency" >Currency<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <select class="col-xs-12" name="lc_currency" id="lc_currency" style="width: 100%" data-validation="required">
                                                <option value="">Select Currency</option>
                                                <option value="USD" {{ $piForwardMaster->lc_currency == 'USD' ? 'selected' : '' }}>USD</option>
                                                <option value="EUR" {{ $piForwardMaster->lc_currency == 'EUR' ? 'selected' : '' }}>EUR</option>
                                                <option value="GBD" {{ $piForwardMaster->lc_currency == 'GBD' ? 'selected' : '' }}>GBD</option>
                                                <option value="TK" {{ $piForwardMaster->lc_currency == 'TK' ? 'selected' : '' }}>TK</option>
                                          </select>
                                        </div>
                                    </div>


                                    <div class="form-group ">
                                        <label class="col-sm-4 control-label no-padding-right" for="remarks">Remarks</label>
                                        <div class="col-sm-8">
                                            <textarea name="remarks" class="col-xs-12" id="remarks" data-validation="required" placeholder="Remarks" data-validation="required length" data-validation-length="1-255" data-validation-optional="true">{{ $piForwardMaster->remarks }}</textarea>
                                        </div>
                                    </div>

                                    
                                </div>
                                {{-- Box 1 --}}
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="insurance_no" >Insurance No<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="insurance_no" id="insurance_no" value="{{ $piForwardMaster->insurance_no }}" placeholder="Marine Insurance No" class="col-xs-12 form-control" data-validation="required"  data-validation="required length custom" data-validation-length="1-45"/>
                                        </div>
                                    </div>

                                    <div class="form-group ">
                                        <label class="col-sm-4 control-label no-padding-right" for="cover_date">Cover Date <span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="cover_date" id="cover_date" value="{{ $piForwardMaster->cover_date}}" placeholder="Insurance Cover Date" class="col-xs-12 form-control datepicker" data-validation="required" />
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="lca_no" >LCA No<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="lca_no" id="lca_no" placeholder="LCA No" value="{{ $piForwardMaster->lca_no }}" class="col-xs-12 form-control" data-validation="required"  data-validation="required length custom" data-validation-length="1-45"/>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="shipment_date" >Shipment Date<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="shipment_date" id="shipment_date" value="{{ $piForwardMaster->shipment_date }}" placeholder="Last Shipment Date" class="col-xs-12 form-control datepicker" data-validation="required"/>
                                        </div>
                                    </div>


                                    <div class="form-group ">
                                        <label class="col-sm-4 control-label no-padding-right" for="expiry_date">Expiry Date <span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="expiry_date" id="expiry_date" value="{{ $piForwardMaster->expiry_date }}" placeholder="Expiry Date" class="col-xs-12 form-control datepicker" data-validation="required"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="cm_period_id" >Period<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            {{ Form::select('cm_period_id', $periodList, $piForwardMaster->cm_period_id,['id'=>'cm_period_id', 'placeholder'=>'Select Period', 'class'=>'col-xs-12 form-control', 'data-validation'=>'required'])}}
                                        </div>
                                    </div>

                                    <div class="form-group ">
                                        <label class="col-sm-4 control-label no-padding-right" for="cm_from_date">From date of <span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="cm_from_date" id="cm_from_date" value="{{ $piForwardMaster->cm_from_date }}" placeholder="From Date" class="col-xs-12 form-control datepicker" data-validation="required"/>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="cm_lc_type_id" >L/C Type<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            {{ Form::select('cm_lc_type_id', $lcTypeList, $piForwardMaster->cm_lc_type_id,['id'=>'cm_lc_type_id', 'placeholder'=>'Select L/C Type', 'class'=>'col-xs-12 form-control', 'data-validation'=>'required'])}}
                                        </div>
                                    </div>

                                    <div class="form-group ">
                                        <label class="form-check-label col-sm-4 control-label no-padding-right" for="interest" >Interest<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <div class="radio">
                                                <label>
                                               
                                                    <input class="ace valid" data-validation="required"  name="interest" type="radio" value="With Interest" {{ $piForwardMaster->interest == 'With Interest' ? 'checked' : '' }}>
                                                    <span class="lbl" value="With Interest"> WITH INTEREST</span>
                                                </label>
                                                <label>
                                                    <input class="ace valid" data-validation="required"  name="interest" type="radio" value="Without Interest" {{ $piForwardMaster->interest == 'Without Interest' ? 'checked' : '' }}>
                                                    <span class="lbl" value="Without Interest"> WITH OUT INTEREST</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                                {{-- Box 2 --}}
                                <div class="col-sm-4">
                                    <div class="col-xs-12 panel panel-default" style="padding-top: 10px;max-height: 300px;overflow-y: auto;">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>PI No</th>
                                                    <th>PI Qty</th>
                                                    <th>PI Value</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody id="pi_bom_table">
                                                {!!$piList!!}
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>


                            @if(!empty($btbInfo))
                            <div class="col-sm-12 hide" id="amend_div">
                                <legend>PI Amendment to BTB ({{$btbInfo['btb']->lc_no}}) </legend>
                                <input type="hidden" name="btb_id" value="{{$btbInfo['btb']->id}}">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="am_amend_id" >Amendment No</label>
                                        <div class="col-sm-8">
                                            <input type="hidden" name="am_amend_id" id="am_amend_id" value="{{ (!empty($btbInfo['lastAmend'])?($btbInfo['lastAmend']->amend_no+1):'0') }}" class="col-xs-12 form-control" />
                                            <input type="text" name="pifm_amend_id" id="pifm_amend_id" value="{{ (!empty($btbInfo['amendments'])?(count($btbInfo['amendments'])):'0') }}" class="col-xs-12 form-control" readonly/>
                                        </div>
                                    </div>
                                    

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="am_reason" >Amendment Reason<span style="color: red">&#42;</span></label>
                                        <div id="am-reason" class="col-sm-8">
                                            <input type="text" class="col-xs-12 am_reason" name="am_reason" id="am_reason" style="width: 100%" data-validation="required" value="" readonly="readonly">
                                
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="am_amend_value" >Amendment Value<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="am_amend_value" id="am_amend_value" value="0" class="col-xs-12 form-control am_value" data-validation="required number" data-validation-allowing="float" placeholder="Amendment Value" readonly/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="marine_ins_no" >Insurance No<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="marine_ins_no" id="marine_ins_no" value="" placeholder="Marine Insurance No" class="col-xs-12 form-control" data-validation="required"  data-validation="required length custom" data-validation-length="1-45"/>
                                        </div>
                                    </div>

                                
                                </div>
                                <div class="col-sm-4">
                                    
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="am_amend_date" >Amendment Date<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="am_amend_date" id="am_amend_date" value="{{ date('Y-m-d') }}" class="col-xs-12 form-control datepicker" data-validation="required" placeholder="Amendment Date"/>
                                        </div>
                                    </div>
                                    <div class="form-group ">
                                        <label class="col-sm-4 control-label no-padding-right" for="marine_ins_cover_date">Insurance Cover Date <span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="marine_ins_cover_date" id="marine_ins_cover_date" value="" placeholder="Insurance Cover Date" class="col-xs-12 form-control datepicker" data-validation="required" />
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
                                            <input type="hidden" id="am_total_amount" name="am_total_amount"   class="col-xs-12 form-control" value="{{ (!empty($btbInfo['lastAmend'])?($btbInfo['lastAmend']->amend_total_lc_amount):$piForwardMaster->lc_amount) }}" placeholder="Total Amount" />
                                            <input type="text" id="last_pi_lc_amount" name="last_pi_lc_amount"   class="col-xs-12 form-control" value="{{ $piForwardMaster->lc_amount }}" placeholder="Total Amount" readonly/>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif



                            <!-- SUBMIT -->
                            <div class="col-sm-12">
                                <div class="space-4"></div>
                                <div class="space-4"></div>
                                <div class="space-4"></div>
                                <div class="space-4"></div>
                                <div class="space-4"></div>
                                <div class="clearfix form-actions">
                                    <div class="col-md-offset-4 col-md-8">
                                        <button class="btn btn-info" type="submit" >
                                            <i class="ace-icon fa fa-check bigger-110"></i> Submit
                                        </button>

                                        &nbsp; &nbsp; &nbsp;
                                        <button class="btn" type="reset">
                                            <i class="ace-icon fa fa-undo bigger-110"></i> Reset
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            <!-- These Divs are for amendments -->
                            <div class="col-sm-12">
                                @if(isset($btbInfo['amendments'])&& count($btbInfo['amendments'])>0)
                                    <legend> Amendments</legend>
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <td>Amendment No</td>
                                                <td>Date</td>
                                                <td>Reason</td>
                                                <td>Value</td>
                                                <td>Ship Date</td>
                                                <td>Expiry Date</td>
                                                <td>LCA No</td>
                                                <td>Total Amount</td>
                                                <td>Marine Ins No</td>
                                                <td>Cover Date</td>
                                                <td>Remarks</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $amc=0; @endphp
                                            @foreach($btbInfo['amendments'] AS $amendment)
                                                
                                                <tr>
                                                    <td> {{ $amc}} </td>
                                                    <td> {{ $amendment->amend_date }} </td>
                                                    <td> {{ $amendment->amend_reason }} </td>
                                                    <td> {{ $amendment->amend_value }} </td>
                                                    <td> {{ $amendment->last_ship_date }} </td>
                                                    <td> {{ $amendment->expiry_date }} </td>
                                                    <td> {{ $amendment->lca_no }} </td>
                                                    <td> {{ $amendment->last_pi_lc_amount }} </td>
                                                    <td> {{ $amendment->marine_ins_no }} </td>
                                                    <td> {{ $amendment->marine_ins_cover_date }} </td>
                                                    <td> {{ $amendment->amend_remark }} </td>
                                                </tr>
                                                @php $amc++; @endphp
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>
<script type="text/javascript">
$(document).ready(function(){
    $("#amend_div input").prop("disabled", true);
    var checked_pi = <?php echo json_encode($forwardPis) ?>;
    $(document).on('click','.supplier_pi_checkbox',function() {
        var lc_amount = 0;
        var val = $(this).val();
        if($(this).is(":checked")) {
            checked_pi.push(val);
            if(checked_pi.length == 1) {
                $('.btn-info').attr("disabled", false);
            }
            var appendItem = '<input class="forwarding_pi" type="hidden" name="forwarding_pi[]" value="'+val+'"></input>';
            $(this).parent().append(appendItem);
        }else{
            $(this).parent().find('.forwarding_pi').remove();
            checked_pi = jQuery.grep(checked_pi, function(value) {
                  return value != val;
                });
            if(checked_pi.length < 1) {
                $('.btn-info').attr("disabled", true);
            }
        }


        //update l/c amount
        $("input[type='checkbox']:checked").each(function () {
            lc_amount += parseFloat($(this).data('pi'));
            //console.log(lc_amount);
        });
        $('#lc_amount').val(lc_amount);
        $('#last_pi_lc_amount').val(lc_amount);

    });

    var am_amount = 0;
    $(document).on('click','.amemded_pi_checkbox',function() {

        var val = $(this).val();
        var lca_amount = parseFloat($("#am_total_amount").val());
        var piAdd = ''; 
        var piRemove = '';
        if($(this).is(":checked")) {
            //console.log('checked');    
            lca_amount += parseFloat($(this).data('pi'));
            am_amount += parseFloat($(this).data('pi'));
        }else{
            //console.log('unchecked');        
            lca_amount = lca_amount-parseFloat($(this).data('pi'));
            am_amount = am_amount-parseFloat($(this).data('pi'));
        }
        if(am_amount>=0){
            $("#am_reason").val('Value Increase');
        }else{
            $("#am_reason").val('Value Decrease');
        }

        $("input[data-new]:checked").each(function () {
            piAdd = piAdd+$(this).data('new')+', ';
        });

        $("input[data-prev]").each(function () {
            if(!$(this).is(':checked')){
                piRemove = piRemove+$(this).data('prev')+', ';   
            }
        });
        var amendRemark = '';
        if(piAdd != ''){
            amendRemark = 'New PI : '+piAdd+'\n'; 
        }
        if(piRemove != ''){
            amendRemark = amendRemark+'Removed PI : '+piRemove; 
        }
        //console.log(piAdd,piRemove);
        $('#amend_div').removeClass('hide');
        $('#amend_button').attr("disabled","disabled");
        $('#am_remark').html(amendRemark);
        $('#am_total_amount').val(lca_amount);
        $("#am_amend_value").val(Math.abs(am_amount));
        $("#amend_div input").prop("disabled", false);

    });
});
</script>
@endsection
