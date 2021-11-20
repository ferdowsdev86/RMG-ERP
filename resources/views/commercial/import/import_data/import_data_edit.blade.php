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
                    <li class="#"> Import Data</li>
                    <li class="active"> Import Data Entry</li>
                </ul><!-- /.breadcrumb -->
            </div>

            <!-- PAGE CONTENT BEGINS -->
            <div class="page-content">
                
                
                <!---Form -->
                <h5 class="page-header">Add Information  </h5>
                <form class="form-horizontal" role="form" method="post" action="{{ url('commercial/import/import_data/edit/'.$importData->id)}}" enctype="multipart/form-data">
                    {{ csrf_field() }}

                    <div class="row">
                        <!-- Display Erro/Success Message -->
                        @include('inc/message')
                        <div class="col-sm-4">

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="importcode" >Import Code :<span style="color: red">&#42;</span> </label>
                                <div class="col-sm-8">
                                    <input type="hidden" name="data_entry_id" value="{{ $importData->id }}">
                                    <input type="text" id="importcode" name="importcode" class="col-xs-12" value="{{ $importData->imp_code }}" data-validation="required" readonly="readonly" />

                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="bank" >Bank: <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    {{ Form::select('bank', $bankList, $importData->cm_bank_id, ['placeholder'=>'Select Bank','class'=> 'form-control col-xs-10', 'data-validation'=>'required']) }}
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="tr_doc1" >Transport Doc No. 1: <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    <input type="text" name="tr_doc1" placeholder="Enter" class="col-xs-12 form-control" value="{{ $importData->transp_doc_no1 }}" data-validation="required"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="tr_doc_date" >Transport Doc Date: <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    <input type="text" name="tr_doc_date" placeholder="Y-m-d" class="col-xs-12 datepicker" value="{{ $importData->transp_doc_date }}" validation="required"/>

                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="tr_doc2" >Transport Doc No-2:</label>

                                <div class="col-sm-8">
                                    <input type="text" name="tr_doc2" class="col-xs-12" value="{{ $importData->transp_doc_no2 }}"/>

                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="ship" >Ship Mode <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    <!-- <select class="form-control col-xs-10" data-validation="required">

                                     </select> -->
                                    
                                    {{ Form::select('ship', array('Ship'=>'Ship','Air'=>'Air','Road'=>'Road'), $importData->ship_mode, ['placeholder'=>'Select ','class'=> 'form-control col-xs-10', 'data-validation' => 'required']) }}

                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="weight" >Weight (kg):</label>

                                <div class="col-sm-8">
                                    <input type="text" name="weight" placeholder="Enter"  class="col-xs-12" value="{{ $importData->weight }}"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="weight" >Cubio Measurement:</label>

                                <div class="col-sm-8">
                                    <input type="text" name="cubic_measurement" placeholder="Enter"  class="col-xs-12" value="{{ $importData->cubic_measurement }}"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="country" >Country Of Origin: <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    {{ Form::select('country', $countryList, $importData->cnt_id, ['placeholder'=>'Select Country', 'class'=> 'form-control col-xs-10', 'data-validation' => 'required']) }}
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="carrier" >Carrier :</label>

                                <div class="col-sm-8">
                                    <input type="text" name="carrier" placeholder="Enter" class="form-control" value="{{ $importData->carrier }}"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="carrier" >Freight : <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">

                                    {{ Form::select('freight', array('Prepaid'=>'Prepaid','Collect'=>'Collect'), $importData->freight, ['placeholder'=>'Select','class'=> 'form-control col-xs-10', 'data-validation' => 'required']) }}
                                </div>
                            </div>

                        </div>

                        <div class="col-sm-4">

                            <!-- SECOND COLUMN BEGINS -->

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="ship_com" >Ship Company :</label>

                                <div class="col-sm-8">
                                    <input type="text" name="ship_com" placeholder="Enter" class="form-control" value="{{ $importData->ship_company }}"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="container1" >Container-1 :</label>

                                <div class="col-sm-8">
                                    <input type="text" name="container1" placeholder="Enter" class="form-control" value="{{ $importData->container_1 }}"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="container2" >Container-2 :</label>

                                <div class="col-sm-8">
                                    <input type="text" name="container2" placeholder="Enter" class="form-control" value="{{ $importData->container_2 }}"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="container3" >Container-3 :</label>

                                <div class="col-sm-8">
                                    <input type="text" name="container3" placeholder="Enter" class="form-control" value="{{ $importData->container_3 }}"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="package" >Package: <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    <input type="text" name="package" placeholder="Enter" class="col-xs-12" value="{{ $importData->package }}" data-validation="required"/>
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

                                    {{ Form::select('doc_type', $docList, $importData->doc_type, ['placeholder'=>'Select','class'=> 'form-control col-xs-10', 'data-validation' => 'required']) }}
                                </div>
                            </div>


                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="docdate" >Doc Receive <br/>Date :</label>
                                <div class="col-sm-8">
                                    <input type="text" name="docdate" placeholder="Y-m-d" class="col-xs-12 datepicker" value="{{ $importData->doc_recv_date }}">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="quantity" >Quantity : <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    <input type="text" id="total_qty" name="quantity" placeholder="Enter"  class="form-control" value="{{ $importData->qty }}" data-validation="required" readonly="readonly"/>

                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="value" >value : <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    <input type="text" id="pi_value_shipped" name="value" placeholder="Enter" value="{{ $importData->value }}" class="col-sm-6" data-validation="required" readonly="readonly"/>

                                    <select class="col-sm-4 no-select" name="value_currency" data-validation="required length" data-validation-length="1-45">
                                        <option value="USD" {{ ($importData->value_currency == "USD")? "selected":null }}>USD</option>
                                        <option value="BDT" {{ ($importData->value_currency == "BDT")? "selected":null }}>BDT</option>
                                        <option value="EUR" {{ ($importData->value_currency == "EUR")? "selected":null }}>EUR</option>
                                        <option value="GBP" {{ ($importData->value_currency == "GBP")? "selected":null }}>GBP</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="port_loading" >Port Of Loading <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    {{ Form::select('port_loading', $portList, $importData->cm_port_id, ['placeholder'=>'Select ','class'=> 'form-control col-xs-10', 'data-validation' => 'required']) }}
                                </div>

                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="container-size" >Container Size :</label>

                                <div class="col-sm-8">
                                    {{ Form::select('container_size', array('FCL'=>'FCL','LCL'=>'LCL'), $importData->container_size, ['placeholder'=>'Select ','class'=> 'form-control col-xs-10']) }}
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="mother_vessel" >Mother Vessel : </label>

                                <div class="col-sm-8">
                                    {{ Form::select('mother_vessel', $vesselList, $importData->cm_vessel_id, ['placeholder'=>'Select','id'=> 'mother_vessel','class'=> 'form-control col-xs-10 mother_vessel', 'data-dependent' => 'voyage_name']) }}
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="voyage_no" >Voyage No : </label>

                                <div class="col-sm-8">

                                    <select name="voyage_no" id="voyage_name" class="col-xs-12">
                                        <option value="">Select Mother Vessel </option>
                                        @foreach($voyageList AS $key => $value)
                                            <option value="{{ $key }}" {{ ($key== $importData->cm_voyage_vessel_id)? "selected":null }}>{{ $value }} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                        </div>

                        <div class="col-sm-4">
                            <div class="panel panel-default"> 
                                <div class="panel-heading">
                                    <h6>ILC</h6>
                                </div>
                                <div class="panel-body" style="text-align: center;">

                                    <!-- PAGE CONTENT BEGINS -->
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="file_no" style="margin-left: 10px;">File No:<span style="color: red">&#42;</span> </label>
                                        <div class="col-sm-6">
                                            {{ Form::select('file_no', $fileList, $importData->cm_file_id, ['placeholder'=>'Select File','id'=> 'file_no','class'=> 'form-control col-xs-10 file_no', 'data-validation' => 'required', 'disabled' => 'disabled']) }}
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="unit_name" style="margin-left: 10px;">Unit : </label>
                                        <div class="col-sm-6">
                                            <input type="text" name="unit_name" placeholder="Enter" id="unit_name"  value="{{ $importData->hr_unit_name }}" class="form-control unit_name" readonly="readonly" />
                                            <input type="hidden" name="unit_id" placeholder="Enter" id="unit_id"  value="{{ $importData->hr_unit }}" class="form-control unit_id" readonly="readonly" />
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="supplier_no" style="margin-left: 10px;">Supplier<span style="color: red">&#42;</span> </label>

                                        <div class="col-sm-6">
                                            {{ Form::select('supplier_no', $suppliers, $importData->mr_supplier_sup_id, ['placeholder'=>'Select File','id'=> 'supplier_no','class'=> 'form-control col-xs-10 supplier_no', 'data-validation' => 'required', 'disabled' => 'disabled']) }}
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="ilc_no" style="margin-left: 10px;">ILC No:<span style="color: red">&#42;</span> </label>

                                        <div class="col-sm-6">
                                            {{ Form::select('ilc_no', $ilcs, $importData->cm_btb_id, ['placeholder'=>'Select File','id'=> 'ilc_no','class'=> 'form-control col-xs-10 ilc_no', 'data-validation' => 'required', 'disabled' => 'disabled']) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="space-10"></div>
                            <table id="pi_no" class="table table-bordered table-striped table-highlight">
                                <thead>
                                    <th>SL.</th>
                                    <th>PI No.</th>
                                    <th>Rem. PI Qty</th>
                                    <th>PI Date</th>
                                </thead>
                                <tbody class="">
                                    @php $count = 0; @endphp
                                    @foreach($cm_pi as $pno)
                                    @php 
                                        $count++; 
                                        //$remQty = Custom::getRemQty($pno->id);
                                    @endphp
                                    <tr class="no-padding" >
                                        <td>{{$count}} </td>
                                        <td>{{$pno->pi_no}}</td>
                                        <td>{{$pno->shipped_qty}}</td>
                                        <td>{{$pno->pi_date}} </td>
                                        
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>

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
                                                <input type="hidden" name="invoice_id" value="{{ $invoiceInfo->id }}">
                                                <input type="text" name="invoice_no" id="invoice_no" placeholder="Enter" value="{{ $invoiceInfo->invoice_no }}" class="form-control invoice_no" data-validation="required">
                                            </td>

                                            <td style="max-width:122px;">
                                                <input type="text" name="invoice_date" id="invoice_date" class="form-control datepicker" value="{{ $invoiceInfo->invoice_date }}" data-validation="required">
                                            </td>

                                            <td>
                                                <button type="button" class="btn btn-xs btn-primary Addpi" disabled>Add PI</button>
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
                                <table class="table table-bordered table-striped" id="boms_table" >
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
                                    {!!$piBomList!!}
                                    <tfoot id="sum-tfoot" class="sum-tfoot" style="text-align: right;">
                                    
                                    </tfoot>

                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="clearfix form-actions">
                            <div class="col-md-offset-5 col-md-7">
                                <input type="hidden" name="impdatatype"placeholder="Enter" class="form-control" value="Foreign" />

                                <input type="hidden" name="import_id" placeholder="Enter" class="form-control" value="" />

                                <button class="btn btn-info" type="submit">
                                    <i class="ace-icon fa fa-check bigger-110"></i> Update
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
        // var previous_pi=null;
        var previous_pi= $('body').find(".pi_no option:selected").val();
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


    });
</script>

@endsection
