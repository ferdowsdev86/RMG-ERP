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
                        <a href="#"> Import </a>
                    </li>
                    <li class="#"> Asset Data</li>
                    <li class="active"> Asset Data Edit</li>
                </ul><!-- /.breadcrumb -->
            </div>

            <!-- PAGE CONTENT BEGINS -->
            <div class="page-content">
                
                <!---Form -->
                <h5 class="page-header">Add Information  </h5>
                <form class="form-horizontal" role="form" method="post" action="{{ url('commercial/import/asset_data/edit/'.$asset->id)}}" enctype="multipart/form-data">
                    {{ csrf_field() }}

                    <div class="row">
                        <!-- Display Erro/Success Message -->
                        @include('inc/message')
                        <div class="col-sm-4">

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="importcode" >Import Code :<span style="color: red">&#42;</span> </label>
                                <div class="col-sm-8">
                                    <input type="text" id="importcode" name="importcode" class="col-xs-12" value="{{ $asset->imp_code }}" data-validation="required" readonly="readonly" />
                                </div>

                                <input type="hidden" name="asset_id" value="{{ $asset->id }}">
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="bank" >Bank: <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    {{ Form::select('bank', $bankList, $asset->cm_bank_id, ['placeholder'=>'Select Bank','class'=> 'form-control col-xs-10', 'data-validation'=>'required']) }}
                                </div>
                            </div>


                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="tr_doc1" >Transport Doc No. 1:</label>

                                <div class="col-sm-8">
                                    <input type="text" name="tr_doc1" placeholder="Enter" class="col-xs-12 form-control" value="{{ $asset->transp_doc_no1 }}"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="tr_doc_date" >Transport Doc Date: </label>

                                <div class="col-sm-8">
                                    <input type="text" name="tr_doc_date" placeholder="Y-m-d" class="col-xs-12 datepicker" value="{{ $asset->transp_doc_date }}"/>

                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="tr_doc2" >Transport Doc No-2:</label>

                                <div class="col-sm-8">
                                    <input type="text" name="tr_doc2" placeholder="Enter" class="col-xs-12" value="{{ $asset->transp_doc_no2 }}"/>

                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="ship" >Ship Mode <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">

                                    {{ Form::select('ship', array('Ship'=>'Ship','Air'=>'Air','Road'=>'Road'), $asset->ship_mode, ['placeholder'=>'Select ','class'=> 'form-control col-xs-10', 'data-validation' => 'required']) }}

                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="weight" >Weight (kg):</label>

                                <div class="col-sm-8">
                                    <input type="text" name="weight" placeholder="Enter"  class="col-xs-12" value="{{ $asset->weight }}"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="weight" >Cubio Measurement:</label>

                                <div class="col-sm-8">
                                    <input type="text" name="cubic_measurement" placeholder="Enter"  class="col-xs-12" value="{{ $asset->cubic_measurement }}"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="country" >Country Of Origin: <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    {{ Form::select('country', $countryList, $asset->cnt_id, ['placeholder'=>'Select Country', 'class'=> 'form-control col-xs-10', 'data-validation' => 'required']) }}
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="carrier" >Carrier :</label>

                                <div class="col-sm-8">
                                    <input type="text" name="carrier" placeholder="Enter" class="form-control" value="{{ $asset->carrier }}"/>
                                </div>
                            </div>


                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="ship_com" >Ship Company :</label>

                                <div class="col-sm-8">
                                    <input type="text" name="ship_com" placeholder="Enter" class="form-control" value="{{ $asset->ship_company }}"/>
                                </div>
                            </div>

                        </div>

                        <div class="col-sm-4">

                            <!-- SECOND COLUMN BEGINS -->

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="container1" >Container-1 :</label>

                                <div class="col-sm-8">
                                    <input type="text" name="container1" placeholder="Enter" class="form-control" value="{{ $asset->container_1 }}"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="container2" >Container-2 :</label>

                                <div class="col-sm-8">
                                    <input type="text" name="container2" placeholder="Enter" class="form-control" value="{{ $asset->container_2 }}"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="container3" >Container-3 :</label>

                                <div class="col-sm-8">
                                    <input type="text" name="container3" placeholder="Enter" class="form-control" value="{{ $asset->container_3 }}"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="package" >Package: <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    <input type="text" name="package" placeholder="Enter" class="col-xs-12 form-control" data-validation="required" value="{{ $asset->package }}"/>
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

                                    {{ Form::select('doc_type', $docList, $asset->doc_type, ['placeholder'=>'Select','class'=> 'form-control col-xs-10', 'data-validation' => 'required']) }}
                                </div>
                            </div>


                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="docdate" >Doc Receive <br/>Date :</label>
                                <div class="col-sm-8">
                                    <input type="text" name="docdate" placeholder="Y-m-d" class="col-xs-12 datepicker" value="{{ $asset->doc_recv_date }}"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="quantity" >Quantity : <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    <input type="text" name="quantity" placeholder="Enter"  class="form-control col-xs-12" data-validation="required" value="{{ $asset->qty }}"/>

                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="value" >value : <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    <input type="text" name="value" placeholder="Enter" class="col-xs-8 form-control" data-validation="required" value="{{ $asset->value }}"/>

                                    <select class="col-sm-3" name="currency" data-validation="required length" data-validation-length="1-45">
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
                                    {{ Form::select('port_loading', $portList, $asset->cm_port_id, ['placeholder'=>'Select ','class'=> 'form-control col-xs-10', 'data-validation' => 'required']) }}
                                </div>

                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="container-size" >Container Size :</label>

                                <div class="col-sm-8">
                                    {{ Form::select('container_size', array('FCL'=>'FCL','LCL'=>'LCL'), $asset->container_size, ['placeholder'=>'Select ','class'=> 'form-control col-xs-10']) }}
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="mother_vessel" >Mother Vessel : </label>

                                <div class="col-sm-8">
                                    {{ Form::select('mother_vessel', $vesselList, $asset->cm_vessel_id, ['placeholder'=>'Select','id'=> 'mother_vessel','class'=> 'form-control col-xs-10 mother_vessel', 'data-dependent' => 'voyage_name']) }}
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="voyage_no" >Voyage No : </label>

                                <div class="col-sm-8">
                                    {{ Form::select('voyage_no', $voyageList, $asset->cm_voyage_vessel_id, ['placeholder'=>'Select','id'=> 'voyage_name','class'=> 'form-control col-xs-12', 'data-dependent' => 'voyage_name']) }}
                                </div>
                            </div>

                        </div>

                        <div class="col-sm-4"  style="background:#ccc;padding: 20px 20px 20px 0;text-align: center;">

                            <!-- PAGE CONTENT BEGINS -->
                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="file_no" style="margin-left: 10px;">File No:<span style="color: red">&#42;</span> </label>
                                <div class="col-sm-6">
                                    {{ Form::select('file_no', $fileList, $asset->cm_file_id, ['placeholder'=>'Select File','id'=> 'file_no','class'=> 'form-control col-xs-10 file_no', 'data-validation' => 'required']) }}
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="unit_name" style="margin-left: 10px;">Unit : </label>
                                <div class="col-sm-6">
                                    <input type="text" name="unit_name" placeholder="Enter" id="unit_name"  value="{{ $asset->hr_unit_name }}" class="form-control unit_name" readonly="readonly" />
                                    <input type="hidden" name="unit_id" placeholder="Enter" id="unit_id"  value="{{$asset->hr_unit}}" class="form-control unit_id" readonly="readonly" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="supplier_no" style="margin-left: 10px;">Supplier<span style="color: red">&#42;</span> </label>

                                <div class="col-sm-6">
                                    {{ Form::select('supplier_no', $supplierList, $asset->mr_supplier_sup_id, ['placeholder'=>'Select','id'=> 'supplier_no','class'=> 'form-control col-xs-10 supplier_no', 'data-validation' => 'required']) }}
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="ilc_no" style="margin-left: 10px;">ILC No:<span style="color: red">&#42;</span> </label>

                                <div class="col-sm-6">
                                    <select name="ilc_no" id="ilc_no" class="form-control col-xs-10 ilc_no" data-validation="required">
                                        {!! $ilcList !!}
                                    </select>
                                </div>
                            </div>

                        </div>

                        <!-- /.col -->
                    </div>

                    <div class="row">
                        <div class="col-md-4">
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
                                                <input type="text" name="invoice_no" id="invoice_no" placeholder="Enter" class="form-control invoice_no" value="{{ $invoice->invoice_no }}" data-validation="required">
                                                <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
                                            </td>

                                            <td style="max-width:122px;">
                                                <input type="text" name="invoice_date" id="invoice_date" value="{{ $invoice->invoice_date }}" class="form-control datepicker" data-validation="required">
                                            </td>

                                            <td>
                                                <button type="button" class="btn btn-xs btn-primary Addpi" disabled>Add PI</button>
                                            </td>
                                        </tr>
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="table-responsive pi_div bck_clr2 btn_fix inp">
                                <table id="pi_{{ $invoice->id }}" class="table table-bordered table-striped table-highlight">
                                    <thead>
                                        <th>PI No.</th>
                                        <th>PI Date</th>
                                        <th>Action</th>
                                    </thead>
                                    <tbody class="addRemove min-font">
                                        @foreach($piList as $Pi)
                                        <tr id="pirow{{$invoice->id}}-0" class="no-padding">

                                            <td style="min-width:75px;">
                                                <select name="pi_no[]" id="pi_no" class="pi_no form-control no-select">
                                                    <option value="">Select</option>
                                                    @foreach($piList as $pno)
                                                        <option value="{{$pno->id}}" selected>{{$pno->pi_no}}</option>
                                                    @endforeach
                                                </select>
                                            </td>

                                            <td style="max-width:122px;">
                                                <input type="text" name="pidate[]" id="pidate" value="{{ $Pi->pi_date }}" class="form-control pidate datepicker" readonly="readonly" />
                                            </td>

                                            <td>
                                                <button type="button" id="pirow{{$invoice->id}}-0" class="btn btn-xs btn-success AddBtn">+</button>
                                                <button type="button" class="btn btn-xs btn-danger RemoveBtn">-</button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive bom_wrapper_div bck_clr2 btn_fix2 inp">
                                <table id="bomTable" class="table table-bordered table-striped table-highlight pi_base">
                                    <thead>
                                        <th>Machine Type</th>
                                        <th>Model No</th>
                                        <th>Description</th>
                                        <th>Manufacture</th>
                                        <th>Section</th>
                                        <th>Quantity</th>
                                        <th>Uom</th>
                                        <th>Unit Price</th>
                                        <th>Currency</th>
                                        <th>Pi Amount</th>
                                        <th>Shipped Qty</th>
                                        <th>Action</th>
                                    </thead>

                                    <tbody class="addRemovees min-font" pi-bom-id="">
                                    @foreach($piBomList as $eachPi)
                                        <tr id="{{$eachPi->bom_id}}" class="no-padding {{ $eachPi->bom_id }}" bom-id="{{ $eachPi->bom_id }}">
                                            <td>
                                                <input type="text" value="{{ $eachPi->type_name }}" readonly>
                                                <input type="hidden" name="cm_pi_asset_description_id[]" value="{{$eachPi->bom_id}}" class="pirow" />
                                            </td>

                                            <td>
                                                <input type="text" readonly value="{{ $eachPi->model_no }}" class="form-control" />

                                            </td>


                                            <td>
                                                <input type="text" readonly class="form-control" value="{{ $eachPi->description }}">

                                            </td>


                                            <td>
                                                <input type="text" readonly class="form-control" value="{{ $eachPi->manufacturer  }}">
                                            </td>


                                            <td>
                                                <input type="text" readonly class="form-control" value="{{ $eachPi->section_name }}">

                                            </td>

                                            <td>
                                                <input type="text" readonly class="form-control" value="{{ $eachPi->qty }}">
                                            </td>


                                            <td>

                                                <input type="text" readonly value="{{ $eachPi->uom}}" id="uom" class="form-control">

                                            </td>


                                            <td>
                                                <input readonly type="text" value="{{ $eachPi->unit_price }}" id="consumption" class="form-control" />
                                            </td>


                                            <td>
                                                <input readonly type="text" value="{{ $eachPi->currency }}" id="extra" class="form-control" />
                                            </td>


                                            <td>
                                                <input readonly type="text" name="pi_value" id="pi_values" class="form-control g_input" value="{{ $eachPi->qty * $eachPi->unit_price }}" />
                                            </td>

                                            
                                            <td>
                                                <input type="text" name="shipped_qty[]" data-validation="required" value="0">
                                            </td>


                                            <td>

                                                <button type="button" id="bom{{$eachPi->bom_id}}-0" class="btn btn-xs btn-success AddBtns" bom-row-id="{{$eachPi->cm_pi_asset_description_id}}">+</button>
                                                <button type="button" class="btn btn-xs btn-danger RemoveBtns">-</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>




                            </div>
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="clearfix form-actions">
                            <div class="col-md-offset-3 col-md-9">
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

        var pi_row_id=0;
        var previous_pi=null;
        // Voyage select Based On Mother Vessel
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

        //get supplier list and unit name by file
        $("#file_no").on('change', function(){
            var file_no= $(this).val();

            if(file_no){
                $.ajax({
                    url: '{{ url("commercial/import/import_data/get_unit_name") }}',
                    data: { file_no },
                    success: function(result){
                        $("#unit_name").val(result.name);
                        $("#unit_id").val(result.id);
                    }
                });

                // $.ajax({
                //     method: "get",
                //     url : "{{ url('commercial/import/pi/get_supplier_list') }}",
                //     dataType: 'json',
                //     data: {file_id: file_no},
                //     success: function(result)
                //     {  
                //         $("#supplier_no").html(result);
                //     },
                //     error: function(xhr)
                //     {
                //         alert('failed...');
                //     }
                // });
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
            if(supplier_no && file_no){
                $.ajax({
                    url: '{{ url("commercial/import/asset_data/get_ilc_list") }}',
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

        //Add Pi button actions
        $('body').on('click', '.Addpi', function(){

            var file_no= $('body').find(".file_no option:selected").val();
            var supplier_no= $('body').find(".supplier_no option:selected").val();
            var invoice_no= $("#invoice_no").val();
            var invoice_date= $("#invoice_date").val();

            if(file_no && supplier_no && invoice_no && invoice_date){
                $('.bom_wrapper_div').html("");

                var invoice_id= invoice_no.replace(/ /g,"_");

                var label = '<div class="invoice_id"> <label style="font-size: small;">Invoice No: '+ invoice_no +'</label></div>';
                $(".pi_div").html(label);

                // start
                    
                    $.ajax({
                        url: "{{url('commercial/import/asset_data/get_pi_list')}}",
                        type: 'get',
                        data: {invoice_id, file_no, supplier_no},
                        success: function (response) {
                            $('.pi_div').append(response);
                        }
                    });
                // end
            }
            else{
                alert("Enter File, Supplier, Invoice no and Invoice date!");
            }
        });


        //add more pi + button actions
        $('body').on('click', '.AddBtn', function(){
            $(this).parent().parent().clone().appendTo( ".addRemove" );  
        });

        //remove pi - button actions
        $('body').on('click', '.RemoveBtn', function(){
            var selected= $(this).parent().parent().find('.pi_no option:selected').val();
            var new_this= $(this);
            if(selected){
                $('body').find('.'+selected).each(function(){
                    $(this).remove();
                });
            }
            new_this.parent().parent().remove();
        });


        //Prompting PI
        var counttt = 1;
        
        $('body').on('focus', '.pi_no', function(){
            previous_pi= $(this).val();

            console.log(previous_pi);
        });

        $('body').on('change', '.pi_no', function(e) {
            var that= $(this);
            var selected_pi = $(this).find('option:selected').text();
            var selected_pi_no = $(this).find('option:selected').val();
            var supplier_no= $('body').find(".supplier_no option:selected").val();
            var invoice = $("#invoice_no").val();

            //one pi can not be selected more than one time
            var pi_count=0;
            $('body').find('.pi_no option:selected').each(function(){
                if($(this).val()== selected_pi_no){
                    pi_count++;
                }
            });
            if(pi_count>1){
                alert("This PI is already selected");
                that.val("");
                e.preventDefault();
            }
            else{

                if(selected_pi && invoice && selected_pi_no){
                    
                    //remove previous BOMS
                    if(previous_pi){
                        $('body').find('.'+previous_pi).each(function(){
                            $(this).remove();
                        });
                    }
                    previous_pi= selected_pi_no;


                    //get pi date
                    $.ajax({
                        url: "{{ url('commercial/import/asset_data/get_pi_date') }}",
                        type: 'get',
                        data: {pi_no: selected_pi_no},
                        success: function (data) {
                            that.parent().next().find(".pidate").val(data);
                        }
                    });

                    var label = '<div class="'+selected_pi_no+' bom_tables">\
                                    <label  style="font-size: small; background-color: grey">PI No: '+selected_pi+'</label>\
                                    <label  style="font-size: small; background-color: grey">Invoice No: '+invoice+'</label>\
                                </div>';
                    $('.bom_wrapper_div').append(label);

                    //get bom List

                    // console.log(selected_pi_no);

                    $.ajax({
                            url: "{{url('commercial/import/asset_data/get_pi_bom_list')}}",
                            type: 'get',
                            data: {pi_master_id: selected_pi_no ,_token: '{{csrf_token()}}' },
                            success: function (response) {
                                $('.bom_wrapper_div').append(response);

                                $("#t_qty, #u_price").keyup(function(){
                                    var rate = parseFloat($('#t_qty').val()) || 0;
                                    var box = parseFloat($('#u_price').val()) || 0;

                                    $('#pi_values').val(rate * box);
                                });
                            }
                        })
                }
                else{
                    //remove previous BOMS
                    if(previous_pi){
                        that.parent().next().find(".pidate").val("");
                        $('body').find('.'+previous_pi).each(function(){
                            $(this).remove();
                        });
                        $('body').find('.pi_'+previous_pi).each(function(){
                            $(this).remove();
                        });
                        $('body').find('.pi_base').each(function(){
                            $(this).remove();
                        });
                    }
                }
            }
        });


        //Add more bom table
        var countss = 1;
        $('body').on('click', ".AddBtns", function() {
            var piId = $(this).attr('bom-row-id');
            var that= $(this);
            
            
            $.ajax({
                url: "{{url('commercial/import/asset_data/get_pi_bom_list_after_plus_bbtton')}}",
                data: {piId},
                success: function(response){

                    var data=   '<tr id="'+piId+'" class="no-padding '+piId+'" bom-id="'+piId+'">'+
                        '<td>\
                            <select class="machine" name="bomrowno" data-validation="required"><option value="">Select</option>'+ response+
                            '</select>\
                            <input type="hidden" name="cm_pi_asset_description_id[]" class="cm_pi_asset_description_id"/>\
                        </td>'+
                        '<td>\
                            <input type="text" readonly value="" class="form-control modelno" />\
                        </td>'+
                        '<td>\
                            <input type="text" readonly class="form-control description" value="">\
                        </td>'+
                        '<td>\
                            <input type="text" readonly class="form-control manufacturer" value="">\
                        </td>'+
                        '<td>\
                            <input type="text" readonly class="form-control section_name" value="">\
                        </td>'+
                        '<td>\
                            <input type="text" readonly class="form-control qty" value="">\
                        </td>'+
                        '<td>\
                            <input type="text" readonly value="" id="uom" class="form-control uom">\
                        </td>'+
                        '<td>\
                            <input readonly type="text" value="" name="consumption" id="consumption" class="form-control" />\
                        </td>'+
                        '<td>\
                            <input readonly type="text" value="" name="currency" id="currency" class="form-control currency" />\
                        </td>'+
                        '<td>\
                            <input readonly type="text" name="pi_value" id="pi_values" class="form-control g_input pi_values" value="" />\
                        </td>'+
                        '<td>\
                            <input type="text" name="shipped_qty[]" data-validation="required" value="0">\
                        </td>'+
                        '<td>\
                            <button type="button" id="bom'+piId+'-0" class="btn btn-xs btn-success AddBtns" bom-row-id="'+piId+'">+</button>\
                                <button type="button" class="btn btn-xs btn-danger RemoveBtns">-</button>\
                        </td>'+
                    '</tr>';


                    that.parent().parent().parent().append(data);

                }
            });            
        });

        $('body').on('click', '.RemoveBtns', function(){
            $(this).parent().parent().remove();
        });

        //get bom details on select item
        $('body').on('change','.item',function(e){

            var item = $(this).val();
            var that= $(this);
            var item_count=0;
            // that.parent().parent().parent().find('.item option:selected').each(function(){
            //     if(item== $(this).val()){
            //         item_count++;
            //     }
            // });
            // that.parent().parent().parent().find('.item_imput').each(function(){
            //     if(item== $(this).val()){
            //         item_count++;
            //     }
            // });
            // if(item_count>1){
            //     alert("This Item is already selected!");
            //     $(this).val("");
            //     e.preventDefault();
            // }
            // else{
                $.ajax({
                    url: "{{ url('commercial/import/import_data/get_bom_item_data') }}",
                    type: 'get',
                    data: {item: item},
                    success: function (data) {

                        that.parent().prev().find('.category').val(data.mcat_name);
                        that.parent().prev().find('.cat_id').val(data.mr_material_category_mcat_id);
                        that.parent().prev().find('.master').val(data.id);

                        that.parent().parent().find(".description").val(data.item_description);
                        that.parent().parent().find(".color").val(data.clr_name);
                        that.parent().parent().find(".article").val(data.art_name);
                        that.parent().parent().find(".composition").val(data.comp_name);
                        that.parent().parent().find(".construction").val(data.construction_name);
                        that.parent().parent().find(".uom").val(data.uom );
                        that.parent().parent().find(".consumption").val(data.consumption);
                        that.parent().parent().find(".extra").val(data.extra);
                        that.parent().parent().find(".t_qty").val(data.total_qty);
                        that.parent().parent().find(".u_price").val(data.unit_price);
                        that.parent().parent().find(".currency").val(data.currency);
                        that.parent().parent().find(".pi_qty").val(data.pi_qty);
                        that.parent().parent().find(".pi_value").val(data.total_qty * data.unit_price);
                    },
                    error: function () {

                    }
                });
            //}


                
        });

        $('body').on('change','.machine',function(){
                //$("body").on("change", ".item", function () {

                var that = $(this);
                var ids = $(".ids");
                var master = $(".master");
                var model = $(".modelno");
                var des = $(".description");
                var manuf = $(".manufacturer");
                var section = $(".section_name");
                var qty = $(".qty");
                var uom = $(".uom");
                var uprice = $(".unit_price");
                var cur = $(".currency");
                var pamount = $(".pi_amount");

                var machine = $(this).val();

                $.ajax({
                    url: "{{ url('commercial/import/asset_data/get_bom_item_data') }}",
                    type: 'get',
                    data: {machine: machine},
                    success: function (data) {
                        console.log(data);
                        that.parent().parent().find(".cm_pi_asset_description_id").val(data.id);
                        that.parent().parent().find(".master").val(data.cm_pi_asset_id);
                        that.parent().parent().parent().find(".modelno").val(data.model_no);
                        that.parent().parent().parent().find(".description").val(data.description);
                        that.parent().parent().parent().find(".manufacturer").val(data.manufacturer);
                        that.parent().parent().parent().find(".section_name").val(data.section_name);
                        that.parent().parent().parent().find(".qty").val(data.qty);
                        that.parent().parent().parent().find(".uom").val(data.uom );
                        that.parent().parent().parent().find(".unit_price").val(data.unit_price);
                        that.parent().parent().parent().find(".currency").val(data.currency);
                        that.parent().parent().parent().find(".pi_amount").val(data.qty * data.unit_price);

                    },
                    error: function () {

                    }
                });
            });


    });
</script>

@endsection
