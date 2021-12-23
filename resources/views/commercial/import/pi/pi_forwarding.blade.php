@extends('commercial.layout')
@section('title', 'PI Forwarding Create List')
@section('main-content')
@push('css')
    <style>
        #example tr th:nth-child(2) input{
            width: 40px !important;
        }
        
        #example tr th:nth-child(8) input{
            width: 40px !important;
        }

       #example tr th:nth-child(10) input{
            width: 40px !important;
        }

    </style>
@endpush
<div class="main-content">
    <div class="main-content-inner">

        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Commercial </a>
                </li>
                <li>
                    <a href="#"> Import </a>
                </li>
                <li class="active"> PI Forwarding Create</li>
            </ul><!-- /.breadcrumb -->
        </div>


        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <div class="panel">
                <div class="panel-body">
                    <div class="style_section">
                        <div class="worker-list">
                            <table id="example" class="table table-striped table-bordered table-head" style="overflow-x: auto;width: 100%;" border="1">
                                <thead>
                                    <tr>
                                        <th width="05%">Sl.</th>
                                        <th width="05%">Unit </th>
                                        <th width="40%">Supplier</th>
                                        <th width="10%">PI No</th>
                                        <th width="5%">PI Date</th>
                                        <th width="10%">PI Quantity</th>
                                        <th width="10%">PI Value</th>
                                        <th width="5%">Buyer</th>
                                        <th width="5%">Ship Mode</th>
                                        <th width="5%">File</th>
                                        {{-- <th width="10%">Action</th> --}}
                                    </tr> 
                                </thead>     
                            </table>
                        </div><!-- /.col -->
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>


@push('js')
<script type="text/javascript">

$(document).ready(function(){ 
    // var selectable = [5];

    var exportColName = ['SL','unit','sup_name','pi_no', 'pi_date', 'pi_qty','pi_value','buyer_name','ship_mode','file_number'];
    var searchable = [1,2,3,4,7,9];
                    // var selectable = [2,4,7];
                    {{-- var dropdownList = { 
                        '2' :[@foreach($supplierList as $e) <?php echo "\"$e\"," ?> @endforeach],
                        '4' :['Foreign', 'Local'],
                         '6' :[@foreach($typeList as $e) <?php echo "\"$e\"," ?> @endforeach], 
                        '7' :['Active','Cancel']
                    };
                --}}
    var exportCol = [0,1,2,3,4,5,6,7,8,9];

    var dt = $('#example').DataTable({
        responsive: true,
          order: [], //reset auto order
          lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
          processing: true,
          language: {
              processing: '<i class="fa fa-spinner fa-spin orange bigger-500" style="font-size:60px;margin-top:50px;z-index:100;"></i>'
          },
          responsive: true,
          serverSide: true,
          pagingType: "full_numbers", 
          ajax: {
               url: '{!! url("commercial/import/pi/pi_list") !!}',
               type: "get",
              // data:  {
              //       unit  = $('#unit').val(),
              //       emp_type = $('#emp_type').val(),
              //       as_status = $('#as_status').val(),
              //       otnonot = $('#otnonot').val(),
              //       doj_from = $('#doj_from').val(),
              //       doj_to = $('#doj_to').val()
              //   },

               headers: {
                     'X-CSRF-TOKEN': '{{ csrf_token() }}'
               } 
          }, 
          dom: "lBftrip",
          buttons: [   
                 {
                  extend: 'csv', 
                  className: 'btn btn-sm btn-success',
                  title: 'Employee list',
                  header: true,
                  footer: false,
                  exportOptions: {
                      columns: exportCol,
                      format: {
                          header: function ( data, columnIdx ) {
                              return exportColName[columnIdx];
                          }
                      }
                  },
                  "action": allExport,
                  messageTop: ''
              }, 


              {
                  extend: 'pdf', 
                  className: 'btn btn-sm btn-primary', 
                  title: 'PI list',
                  header: true,
                  footer: false,
                  exportOptions: {
                      columns: exportCol,
                      format: {
                          header: function ( data, columnIdx ) {
                              return exportColName[columnIdx];
                          }
                      }
                  },
                  "action": allExport,
                  messageTop: ''
              }, 
              {
                  extend: 'print', 
                  className: 'btn btn-sm btn-default',
                  title: '',
                  header: true,
                  footer: false,
                  exportOptions: {
                      columns: exportCol,
                      format: {
                          header: function ( data, columnIdx ) {
                              return exportColName[columnIdx];
                          }
                      }
                  },
                  "action": allExport,
                  messageTop: customReportHeader('Style list', { })
              } 
          ],
          columns: [
              { data: 'DT_RowIndex', name: 'DT_RowIndex' }, 
            { data: 'hr_unit_short_name', name: 'hr_unit_short_name' }, 
            { data: 'sup_name',  name: 'sup_name' }, 
            { data: 'pi_no', name: 'pi_no' }, 
            { data: 'pi_date', name: 'pi_date' }, 
            { data: 'pi_qty', name: 'pi_qty' }, 
            { data: 'pi_value', name: 'pi_value' }, 
            { data: 'buyer_name', name: 'buyer_name' },
            { data: 'ship_mode', name: 'ship_mode' }, 
            { data: 'file_number', name: 'file_number' } 
            // ,{ data: 'action', name: 'action', orderable: false, searchable: false }

          ],

          initComplete: function () {   
                var api =  this.api();

                // Apply the search 
                api.columns(searchable).every(function () {
                    var column = this; 
                    var input = document.createElement("input"); 
                    input.setAttribute('placeholder', $(column.header()).text());
                    input.setAttribute('style', 'width: 120px; height:25px; border:1px solid whitesmoke;');

                    $(input).appendTo($(column.header()).empty())
                    .on('keyup', function () {
                        column.search($(this).val(), false, false, true).draw();
                    });

                    $('input', this.column(column).header()).on('click', function(e) {
                        e.stopPropagation();
                    });
                });
             }
       }); 

}); 

</script>
@endpush
@endsection
{{-- <script type="text/javascript">
$(document).ready(function(){
    var checked_pi = [];
    var ref = false;
    
    $('.btn-info').attr("disabled", true);
    $("body").on("keyup",'#ref_no', function(){
        //
        var ref_no = $('#ref_no').val();
        var pi_date = $('#pi_date').val();
        var pi_last_date = $('#pi_last_date').val();
        var _token = $('input[name="_token"]').val();

        if(ref_no != '' && ref_no != null){
            $.ajax({
                url:"{{URL::to('commercial/import/pi/pi_forwarding/check-forward-pi')}}",
                method:"POST",
                data:{ref_no:ref_no, _token:_token},
                success:function(result)
                {
                    if(result === 'no'){
                        ref = true;
                        $('#error_stl_no').html('<label class="control-label status-label" for="inputSuccess">Ref. no is available</label>');
                        $('#ref-form').removeClass('has-error');
                        $('#ref-form').addClass('has-success');
                        //$('#submit_btn').show();
                        if(checked_pi.length > 0) {
                            $('.btn-info').attr("disabled", false);
                        }
                    }else{
                        ref = false;
                        $('#error_stl_no').html('<label class="control-label status-label" for="inputError">Ref. no is not available</label>');
                        $('#ref-form').removeClass('has-success');
                        $('#ref-form').addClass('has-error');
                        $('.btn-info').attr("disabled", true);
                    }
                }
            });
        }else{
            ref = false;
            $('#ref-form').removeClass('has-error');
            $('#ref-form').removeClass('has-success');
            $('#error_stl_no').html('');
        }

    });
   
    
    $(document).on('click','.supplier_pi_checkbox',function() {
        var lc_amount = 0;
        var val = $(this).val();
        if($(this).is(":checked")) {
            checked_pi.push(val);
            if(checked_pi.length > 0 && ref==true) {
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
        $.each($("input[class='supplier_pi_checkbox']:checked"), function(){
            var dis = $(this).attr('disabled');
            if(dis !== 'disabled'){
                lc_amount += parseFloat($(this).data('pi'));
            }
        });
        $('#lc_amount').val(lc_amount);

    });

    // get PI Informations on select payment type
    $("#cm_file_id").on('change',function(){
        var supplier= $("#mr_supplier_sup_id").val();
        var file= $("#cm_file_id").val();
        // if(file!= "" && supplier == ''){
            $("#cm_payment_type_id").val("").change();
            $.ajax({
                url: '{{ url("commercial/import/pi/pi_forwarding/cancel_close_info") }}',
                dataType: 'json',
                data: {file_no: $(this).val()},
                success: function(data)
                {
                    if(data[2]==0) {
                        $("#cancel_amount").val("");
                        $("#cancel_date").val("");
                        $("#file_close_date").val(data[3]);
                        alert("This File is closed, Select Another!");
                    } else {
                        var options = [];
                        $.each(data.supData, function (key, value) {
                            options.push({
                                text: value,
                                id: key,

                            })
                        });
                        $("#cancel_amount").val(data[0]);
                        $("#cancel_date").val(data[1]);
                        $("#mr_supplier_sup_id").empty().append('<option value="">Select Supplier</option>').select2({ data: options });
                        $("#pi_bom_table").html(data['piData']);
                        $("#file_close_date").val("");
                    }
                },
                error: function(xhr)
                {
                    console.log(xhr);
                }
            });
        // }
    });
    $("#mr_supplier_sup_id").on('change',function(){
        var supplier= $("#mr_supplier_sup_id").val();
        var file= $("#cm_file_id").val();
        console.log(file,supplier);
        if(supplier != "" && file!= ""){
            $.ajax({
                url: '{{ url("commercial/import/pi/pi_forwarding/pi_master_info") }}',
                data: {supplier: supplier, file: file},
                success: function(data)
                {
                    // console.log(data);
                    $("#pi_bom_table").html(data);
                },
                error: function(xhr)
                { //alert('failed');
                }
            });
        }
    });
});
</script> --}}
{{-- @endsection --}}


{{--         <div class="page-content">

                  <!-- Display Erro/Success Message -->
                @include('inc/message')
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

                        <form class="form-horizontal" role="form" method="post" action="{{ url('commercial/import/pi/pi_forwarding')  }}" enctype="multipart/form-data">
                             {{ csrf_field() }}
                           
                            <div class="col-sm-12">
                                <div class="col-sm-4">
                                    
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="cm_file_id" > File No<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            {{ Form::select('cm_file_id', $fileList, null, ['id'=>'cm_file_id', 'placeholder' =>'Select File', 'class' => 'col-xs-12', 'data-validation'=>'required'])}}
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="mr_supplier_sup_id" > Supplier<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            {{ Form::select('mr_supplier_sup_id', $supplierList, null, ['id'=>'mr_supplier_sup_id', 'placeholder' =>'Select Supplier', 'class' => 'col-xs-12', 'data-validation'=>'required'])}}
                                        </div>
                                    </div>
                                    <div class="form-group" id="ref-form">
                                        <label class="col-sm-4 control-label no-padding-right" for="ref_no" > Ref. No<span style="color: red">&#42;</span> </label>
                                        <div class="col-sm-8">
                                            <input type="text" id="ref_no" name="ref_no" placeholder="Reference No" value="" class="form-control col-xs-12" data-validation="required" data-validation-length="1-20"/>
                                            <span id="error_stl_no"></span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="cm_payment_type_id" > Payment Type<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            {{ Form::select('cm_payment_type_id', $paymentTypeList, null, ['id'=>'cm_payment_type_id', 'placeholder' =>'Select Payment Type', 'class' => 'col-xs-12','data-validation'=>'required'])}}
                                        </div>
                                    </div>
                                    <div class="form-group ">
                                        <label class="form-check-label col-sm-4 control-label no-padding-right" for="lc_status" >LC Status<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <div class="radio">
                                                <label>
                                                    {{ Form::radio('lc_status', 'Foreign', true, ['class'=>'ace' ,'data-validation'=>'required']) }}
                                                    <span class="lbl" value="Foreign"> Foreign</span>
                                                </label>
                                                <label>
                                                    {{Form::radio('lc_status', 'Local', false, ['class'=>'ace']) }}
                                                    <span class="lbl" value="Local"> Local</span>
                                                </label>
                                            </div>
                                       </div>
                                    </div>

                                    


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="cm_inco_term_id" >Inco Terms<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">

                                          {{ Form::select('cm_inco_term_id', $termList, null,['id'=>'cm_inco_term_id', 'placeholder'=>'Select Inco. Term', 'class'=>'col-xs-12 form-control', 'data-validation'=>'required'])}}
                                        </div>
                                    </div>

                                    <div class="form-group ">
                                        <label class="col-sm-4 control-label no-padding-right" for="lc_amount">L/C Amount <span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="lc_amount" id="lc_amount" value="{{ old('lc_amount') }}" placeholder="L/C Amount" class="col-xs-12 form-control" data-validation="required number" data-validation-allowing="float" readonly/>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="lc_currency" >Currency<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <select class="col-xs-12" name="lc_currency" id="lc_currency" style="width: 100%" data-validation="required">
                                                <option value="">Select Currency</option>
                                                <option value="USD">USD</option>
                                                <option value="EUR">EUR</option>
                                                <option value="GBD">GBD</option>
                                                <option value="TK">TK</option>
                                          </select>
                                        </div>
                                    </div>


                                    <div class="form-group ">
                                        <label class="col-sm-4 control-label no-padding-right" for="remarks">Remarks</label>
                                        <div class="col-sm-8">
                                            <textarea name="remarks" class="col-xs-12" id="remarks" data-validation="required" placeholder="Remarks" data-validation="required length" data-validation-length="1-255" data-validation-optional="true">{{ old('remarks') }}</textarea>
                                        </div>
                                    </div>

                                    
                                </div>
                              
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="insurance_no" >Insurance No<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="insurance_no" id="insurance_no" value="{{ old('insurance_no') }}" placeholder="Marine Insurance No" class="col-xs-12 form-control" data-validation="required"  data-validation="required length custom" data-validation-length="1-45"/>
                                        </div>
                                    </div>

                                    <div class="form-group ">
                                        <label class="col-sm-4 control-label no-padding-right" for="cover_date">Cover Date <span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="cover_date" id="cover_date" value="{{ old('cover_date') }}" placeholder="Insurance Cover Date" class="col-xs-12 form-control datepicker" data-validation="required" />
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="lca_no" >LCA No<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="lca_no" id="lca_no" placeholder="LCA No" value="{{ old('lca_no') }}" class="col-xs-12 form-control" data-validation="required"  data-validation="required length custom" data-validation-length="1-45"/>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="shipment_date" >Shipment Date<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="shipment_date" id="shipment_date" value="{{ old('shipment_date') }}" placeholder="Last Shipment Date" class="col-xs-12 form-control datepicker" data-validation="required"/>
                                        </div>
                                    </div>


                                    <div class="form-group ">
                                        <label class="col-sm-4 control-label no-padding-right" for="expiry_date">Expiry Date <span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="expiry_date" id="expiry_date" value="{{ old('expiry_date') }}" placeholder="Expiry Date" class="col-xs-12 form-control datepicker" data-validation="required"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="cm_period_id" >Period<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            {{ Form::select('cm_period_id', $periodList, null,['id'=>'cm_period_id', 'placeholder'=>'Select Period', 'class'=>'col-xs-12 form-control', 'data-validation'=>'required'])}}
                                        </div>
                                    </div>

                                    <div class="form-group ">
                                        <label class="col-sm-4 control-label no-padding-right" for="cm_from_date">From date of <span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="cm_from_date" id="cm_from_date" value="{{ old('cm_from_date') }}" placeholder="From Date" class="col-xs-12 form-control datepicker" data-validation="required"/>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="cm_lc_type_id" >L/C Type<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            {{ Form::select('cm_lc_type_id', $lcTypeList, null,['id'=>'cm_lc_type_id', 'placeholder'=>'Select L/C Type', 'class'=>'col-xs-12 form-control', 'data-validation'=>'required'])}}
                                        </div>
                                    </div>

                                    <div class="form-group ">
                                        <label class="form-check-label col-sm-4 control-label no-padding-right" for="interest" >Interest<span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <div class="radio">
                                                <label>
                                                    {{ Form::radio('interest', 'With Interest', true, ['class'=>'ace' ,'data-validation'=>'required']) }}
                                                    <span class="lbl" value="With Interest"> WITH INTEREST</span>
                                                </label>
                                                <label>
                                                    {{Form::radio('interest', 'Without Interest', false, ['class'=>'ace']) }}
                                                    <span class="lbl" value="Without Interest"> WITH OUT INTEREST</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                              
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
                                                <tr><td colspan="4">No Pi found</td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            


                            <!-- SUBMIT -->
                            <div class="col-sm-12">
                                <div class="space-4"></div>
                                <div class="space-4"></div>
                                <div class="space-4"></div>
                                <div class="space-4"></div>
                                <div class="space-4"></div>
                                <div class="clearfix form-actions">
                                    <div class="col-md-offset-4 col-md-8">
                                        <button class="btn btn-info" type="submit" disabled="disabled">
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
                    </div>
                </div>
            </div>
        </div><!-- /.page-content --> --}}