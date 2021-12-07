@extends('commercial.layout')
@section('title', 'Export L/C Entry')
@push('css')
<style type="text/css">
    #boms_table caption{
        text-align: center;
        background: #d3ffcb;
        border: 1px solid #d1d1d1;
        border-bottom: none;
        font-weight: 600;
        font-size: 16px;
    }
    .vertical-align-center{
        background-color: #fff;
    } 
    #boms_table>tbody>tr>td{
        padding: 5px 8px !important;
        line-height: 1.32857143;
        vertical-align: middle;
    }
    .shipped_qty{
        text-align: center;
        width: 80px !important;
        height: 24px !important;
    }
</style>
@endpush
@section('main-content')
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
                    <li class="#"> Import Data</li>
                    <li class="active"> Import Data Entry</li>
                </ul><!-- /.breadcrumb -->
            </div>

            <!-- PAGE CONTENT BEGINS -->
            <div class="page-content">
                
                <!---Form -->
                <h5 class="page-header">Add Information  </h5>
                <form class="form-horizontal" role="form" method="post" action="{{ url('commercial/import/import_data/store')}}" enctype="multipart/form-data">
                    {{ csrf_field() }}

                    <div class="row">
                        <!-- Display Erro/Success Message -->
                        @include('inc/message')
                        <div class="col-sm-4">

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="importcode" >Import Code :<span style="color: red">&#42;</span> </label>
                                <div class="col-sm-8">
                                    <input type="text" id="importcode" name="importcode" class="col-xs-12" value="{{ $importCode }}" data-validation="required" readonly="readonly" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="bank" >Bank: <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    {{ Form::select('bank', $bankList, null, ['placeholder'=>'Select Bank','class'=> 'form-control col-xs-10', 'data-validation'=>'required']) }}
                                </div>
                            </div>


                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="tr_doc1" >Transport Doc No. 1: <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    <input type="text" name="tr_doc1" placeholder="Enter" class="col-xs-12 form-control" data-validation="required"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="tr_doc_date" >Transport Doc Date: <span style="color: red">&#42;</span> </label>

                                <div class="col-sm-8">
                                    <input type="text" name="tr_doc_date" placeholder="Y-m-d" class="col-xs-12 datepicker" data-validation="date required"/>

                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="tr_doc2" >Transport Doc No-2:</label>

                                <div class="col-sm-8">
                                    <input type="text" name="tr_doc2" placeholder="Enter" class="col-xs-12" />

                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="ship" >Ship Mode <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">

                                    {{ Form::select('ship', array('Sea'=>'Sea','Air'=>'Air','Road'=>'Road'), null, ['placeholder'=>'Select ','class'=> 'form-control col-xs-10', 'data-validation' => 'required']) }}

                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="weight" >Weight (kg):</label>

                                <div class="col-sm-8">
                                    <input type="text" name="weight" placeholder="Enter"  class="col-xs-12" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="weight" >Cubio Measurement:</label>

                                <div class="col-sm-8">
                                    <input type="text" name="cubic_measurement" placeholder="Enter"  class="col-xs-12" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="country" >Country Of Origin: <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    {{ Form::select('country', $countryList, null, ['placeholder'=>'Select Country', 'class'=> 'form-control col-xs-10', 'data-validation' => 'required']) }}
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="carrier" >Carrier :</label>

                                <div class="col-sm-8">
                                    <input type="text" name="carrier" placeholder="Enter" class="form-control" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="carrier" >Freight : <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">

                                    {{ Form::select('freight', array('Prepaid'=>'Prepaid','Collect'=>'Collect'), null, ['placeholder'=>'Select','class'=> 'form-control col-xs-10', 'data-validation' => 'required']) }}
                                </div>
                            </div>

                        </div>

                        <div class="col-sm-4">

                            <!-- SECOND COLUMN BEGINS -->

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="ship_com" >Ship Company :</label>

                                <div class="col-sm-8">
                                    <input type="text" name="ship_com" placeholder="Enter" class="form-control" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="container1" >Container-1 :</label>

                                <div class="col-sm-8">
                                    <input type="text" name="container1" placeholder="Enter" class="form-control" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="container2" >Container-2 :</label>

                                <div class="col-sm-8">
                                    <input type="text" name="container2" placeholder="Enter" class="form-control" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="container3" >Container-3 :</label>

                                <div class="col-sm-8">
                                    <input type="text" name="container3" placeholder="Enter" class="form-control" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="package" >Package: <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    <input type="text" name="package" placeholder="Enter" class="col-xs-12 form-control" data-validation="required"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="doc_type" >Doc Type: <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">

                                    <?php
                                    $docList = array(
                                        "Email" => "Email",
                                        "Original" => "Original",
                                        "Phone" => "Phone",
                                        "Others" => "Others",
                                        "Shipment Advice" => "Shipment Advice",
                                        "Non-negotiable Partial" => "Non-negotiable Partial");
                                    ?>

                                    {{ Form::select('doc_type', $docList, null, ['placeholder'=>'Select','class'=> 'form-control col-xs-10', 'data-validation' => 'required']) }}
                                </div>
                            </div>


                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="docdate" >Doc Receive <br/>Date :</label>
                                <div class="col-sm-8">
                                    <input type="text" name="docdate" placeholder="Y-m-d" class="col-xs-12 datepicker">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="quantity" >Quantity : <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    <input type="text" id="total_qty" name="quantity" placeholder="Enter"  class="form-control col-xs-12" data-validation="required" readonly="readonly"/>

                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="value" >value : <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    <input type="text" id="pi_value_shipped" name="value" placeholder="Enter" class="col-sm-6" data-validation="required" readonly="readonly"/>

                                    <select class="col-sm-4" name="currency" data-validation="required length" data-validation-length="1-45">
                                        <option value="USD" selected="selected">USD</option>
                                        <option value="BDT">BDT</option>
                                        <option value="EUR">EUR</option>
                                        <option value="GBP">GBP</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="port_loading" >Port Of Loading <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    {{ Form::select('port_loading', $portList, null, ['placeholder'=>'Select ','class'=> 'form-control col-xs-10', 'data-validation' => 'required']) }}
                                </div>

                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="container-size" >Container Size :</label>

                                <div class="col-sm-8">
                                    {{ Form::select('container_size', array('FCL'=>'FCL','LCL'=>'LCL'), null, ['placeholder'=>'Select ','class'=> 'form-control col-xs-10']) }}
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="mother_vessel" >Mother Vessel : </label>

                                <div class="col-sm-8">
                                    {{ Form::select('mother_vessel', $vesselList, null, ['placeholder'=>'Select','id'=> 'mother_vessel','class'=> 'form-control col-xs-10 mother_vessel', 'data-dependent' => 'voyage_name']) }}
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="voyage_no" >Voyage No : </label>

                                <div class="col-sm-8">

                                    <select name="voyage_no" id="voyage_name" class="col-xs-12">
                                        <option value="">Select Mother Vessel </option>
                                    </select>
                                </div>
                            </div>

                        </div>

                        <div class="col-sm-4"  >
                            <div class="panel panel-default"> 
                                <div class="panel-heading">
                                    <h6>ILC</h6>
                                </div>
                                <div class="panel-body" style="text-align: center;">
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="file_no" style="margin-left: 10px;">File No:<span style="color: red">&#42;</span> </label>
                                        <div class="col-sm-6">
                                            {{ Form::select('file_no', $fileList, null, ['placeholder'=>'Select File','id'=> 'file_no','class'=> 'form-control col-xs-10 file_no', 'data-validation' => 'required']) }}
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="unit_name" style="margin-left: 10px;">Unit : </label>
                                        <div class="col-sm-6">
                                            <input type="text" name="unit_name" placeholder="Enter" id="unit_name"  value="" class="form-control unit_name" readonly="readonly" />
                                            <input type="hidden" name="unit_id" placeholder="Enter" id="unit_id"  value="" class="form-control unit_id" readonly="readonly" />
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="supplier_no" style="margin-left: 10px;">Supplier<span style="color: red">&#42;</span> </label>

                                        <div class="col-sm-6">
                                            <select name="supplier_no" id="supplier_no" class="form-control col-xs-10 supplier_no" data-validation="required">
                                                <option value="">Select File</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="ilc_no" style="margin-left: 10px;">ILC No:<span style="color: red">&#42;</span> </label>

                                        <div class="col-sm-6">
                                            <select name="ilc_no" id="ilc_no" class="form-control col-xs-10 ilc_no" data-validation="required">
                                                <option value="">Select Supplier</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>

                            <!-- PAGE CONTENT BEGINS -->
                            

                            <div class="space-10"></div>
                            <div class="table-responsive pi_div bck_clr2 btn_fix inp">

                            </div>

                            <div class="table-responsive">
                                <table id="bomTable" class="table table-bordered table-striped table-highlight">
                                    <thead>
                                    <tr><th>Invoice No.</th>
                                    <th>Invoice Date</th>
                                    <th>Action</th>
                                    </tr></thead>
                                    <tbody class="addRemoves min-font btn_fix bck_clr inp">
                                        <tr class="no-padding">
                                            <td>
                                                <input type="text" name="invoice_no" id="invoice_no" placeholder="Enter" class="form-control invoice_no" data-validation="required">
                                            </td>

                                            <td style="max-width:122px;">
                                                <input type="text" placeholder="Y-m-d" name="invoice_date" id="invoice_date" class="form-control datepicker" data-validation="required">
                                            </td>

                                            <td>
                                                <button type="button" class="btn btn-xs btn-primary Addpi">Add PI</button>
                                            </td>
                                        </tr>
                                    </tbody>

                                </table>
                            </div>
                            

                        </div>

                        <!-- /.col -->
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive bom_wrapper_div bck_clr2 btn_fix2 inp">
                            </div>
                            <table class="table table-bordered table-striped" id="boms_table" >
                                <caption style="display:none;"></caption>
                                <thead>
                                    <tr>
                                        <th>Main Category</th>
                                        <th>Item</th>
                                        <th>Article</th>
                                        <th>Construction<br>
                                        <th>Consumption <br>
                                        & Extra (%)</th>
                                        <th>Uom</th>
                                        <!-- <th>Unit Price</th> -->
                                        <th>Color</th>
                                        <th>Size</th>
                                        <th>Currency</th>
                                        <th>PI Qty</th>
                                        <th>Ship Qty</th>
                                        <th>PI Value</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_bomitems">
                                    
                                </tbody>
                                
                                
                            </table>

                            
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="clearfix form-actions">
                            <div class="col-md-offset-5 col-md-7">
                                <input type="hidden" name="impdatatype"placeholder="Enter" class="form-control" value="Foreign" />

                                <input type="hidden" name="import_id" placeholder="Enter" class="form-control" value="" />

                                <button class="btn btn-info" type="submit">
                                    <i class="ace-icon fa fa-check bigger-110"></i> Add
                                </button>
                                <button class="btn" type="reset">
                                    <i class="ace-icon fa fa-undo bigger-110"></i> Reset
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div><!---page content---->
        </div><!-- main-content-inner -->
    </div><!--main-content-->
<script type="text/javascript">
    $(document).ready(function(){
        $('#mother_vessel').change(function(){

            if($(this).val() != '')
            {
                $.ajax({
                    url: "{{url('commercial/import/import_data/get_voyage_by_vessel')}}",
                    data: { mother_vessel: $(this).val() },
                    success: function (result) {
                        $('#voyage_name').html(result);
                    }
                });
            }
            else{
                $("#voyage_name").html("<option>Select Mother Vessel </option>");
            }
        });

        $("body").on("keyup",'.total_shipped_qty', function(){
            var totalPi = parseFloat($(this).data('pi'));
            var totalQty = parseFloat($(this).val());
            if(isNaN(totalQty)){
                totalQty = 0;
                $(this).val(0);
            }
            if(totalQty<=totalPi){
                $(this).parent().find(".shipped_qty").each(function(e){
                    var thisVal = parseFloat($(this).data('pi'));
                    if(totalQty>thisVal && totalQty> 0){
                        totalQty = parseFloat(totalQty - thisVal).toFixed(2);
                        $(this).val(thisVal);
                    }else if(totalQty<=thisVal && totalQty> 0) {
                        $(this).val(totalQty);
                        totalQty = 0;
                    }else{
                        $(this).val(0);
                    }
                    
                });            
            }else{
                alert('Shipped Qty is greater than PI Qty!');
                $(this).val(totalPi);
                $(this).parent().find(".shipped_qty").each(function(e){
                    var thisVal = parseFloat($(this).data('pi'));
                    $(this).val(thisVal);
                });
            }
            //change shipped qty
            var total_shipped = 0;
            var total_val = 0;
            $(".shipped_qty").each(function(e){
                total_shipped += parseFloat($(this).val());
                
            });

            $(this).parent().find(".shipped_qty").each(function(e){
                total_val += (parseFloat($(this).val())*parseFloat($(this).data('price')));
            });

            $("#total_qty").val(parseFloat(total_shipped.toFixed(6)));
            //change pi value
            //var thisPrice = $(this).data('price');
            //var thisValue = parseFloat(thisPrice)*parseFloat($(this).val());
            $(this).parent().next().find(".pi_value").val(parseFloat(total_val.toFixed(6)));

            
            //change total value
            var shipped_val = 0;
            $(".pi_value").each(function(e){
                shipped_val += parseFloat($(this).val());
            });

            $("#pi_value_shipped").val(parseFloat(shipped_val.toFixed(6)));

        });

        //get supplier list and unit name by file
        $("#file_no").on('change', function(){
            var file_no= $(this).val();
            $("#tbody_bomitems" ).html('');
            $("#boms_table caption").hide().html('');
            $('.pi_div').html('');
            $(".Addpi").attr("disabled",false);
            if(file_no){
                $.ajax({
                    url: '{{ url("commercial/import/import_data/get_unit_name") }}',
                    data: { file_no },
                    success: function(result){
                        $("#unit_name").val(result.name);
                        $("#unit_id").val(result.id);
                    }
                });

                $.ajax({
                    method: "get",
                    url : "{{ url('commercial/import/import_data/get_supplier_list') }}",
                    dataType: 'json',
                    data: {file_id: file_no},
                    success: function(result)
                    {  
                        $("#supplier_no").html(result);
                    },
                    error: function(xhr)
                    {
                        alert('failed...');
                    }
                });
            }
            else{
                $("#unit_name").val("");
                $("#supplier_no").html("<option>Select File </option>");
            }
        });

        //get ilc list on change supplier
        $("#supplier_no").on("change", function(){
            var supplier_no= $(this).val();
            var file_no= $("#file_no").val();
            $("#tbody_bomitems" ).html('');
            $("#boms_table caption").hide().html('');
            $('.pi_div').html('');
            $(".Addpi").attr("disabled",false);
            if(supplier_no && file_no){
                $.ajax({
                    url: '{{ url("commercial/import/import_data/get_ilc_list") }}',
                    data: { supplier_no, file_no },
                    success: function(result){
                        $("#ilc_no").html(result);
                    }
                });
            }
            else{
                $("#ilc_no").html("<option>Select Supplier</option>");
            }
        });

        $("#ilc_no").on("change", function(){
            var supplier_no= $('#supplier_no').val();
            var file_no= $("#file_no").val();
            var ilc_no= $(this).val();
            $('.pi_div').html('');
            $("#tbody_bomitems" ).html('');
            $("#boms_table caption").hide().html('');
            $(".Addpi").attr("disabled",false);
            if(supplier_no && file_no && ilc_no){
                $.ajax({
                    url: '{{ url("commercial/import/import_data/get_pi_list") }}',
                    data: { supplier_no, file_no, ilc_no},
                    success: function(result){
                        $('.pi_div').html(result);
                    }
                });
            }
            else{
                $("#ilc_no").html('No data found');

            }
        });

    

         $('body').on('click', '.Addpi', function(){

            var ilc_no= $('body').find(".ilc_no option:selected").val();
            var invoice_no= $("#invoice_no").val();
            var invoice_date= $("#invoice_date").val();           
            //console.log(pi_row);
            $.ajax({
                url: "{{url('commercial/import/import_data/get_pi_bom_list')}}",
                type: 'get',
                data: {
                    ilc_no: ilc_no,
                    _token: '{{csrf_token()}}',
                },                            
                success: function (response) {
                    $("#tbody_bomitems" ).html(response);
                    $("#boms_table caption").show().html('Invoice No: '+invoice_no);
                    $(".Addpi").attr("disabled",true);

                    var total_shipped = 0;
                    $(".shipped_qty").each(function(e){
                        total_shipped += parseFloat($(this).val());
                    });

                    $("#total_qty").val(parseFloat(total_shipped).toFixed(3));

                    var shipped_val = 0;
                    $(".pi_value").each(function(e){
                        shipped_val += parseFloat($(this).val());
                    });

                    $("#pi_value_shipped").val(parseFloat(shipped_val).toFixed(3));

                }
            });
        });




    });
</script>

@endsection
