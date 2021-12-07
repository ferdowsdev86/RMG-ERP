@extends('commercial.index')

@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
    <style type="text/css">
        .pad_rt{
            padding-right: unset !important;
        }
        .btn_fix tr td button{
            height: 28px !important;
        }
        .btn_fix2 tr td button{
            height: 28px !important;
            padding-left: 4px !important;
            padding-right: 4px !important;
            padding-top: 2px !important;
            padding-bottom: 2px !important;
        }
        .bck_clr tr td{
            background-color: white !important;
            padding: unset !important;
        }
        .bck_clr2 tr td{
            background-color: whitesmoke !important;
            padding: 2px !important;
        }
        .inp input, select{
            border: none !important;
            height: 28px !important;
            /*font-weight: bold !important;*/
        }

    </style>
@endpush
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
                        <a href="#"> New Import </a>
                    </li>
                    <li class="#"> New Import Data</li>
                    <li class="active"> New Import Data Edit</li>
                </ul><!-- /.breadcrumb -->
            </div>


            <div class="page-content">
                <div class="page-header">
                    <h1> New Import Data <small><i class="ace-icon fa fa-angle-double-right"></i> New Import Data Edit</small></h1>
                </div>
                <!---Form -->
                <h5 class="page-header">Add Information  </h5>
                <form class="form-horizontal" role="form" method="post" action="{{ url('comm/newimportstore')}}" enctype="multipart/form-data">
                    {{ csrf_field() }}

                    <div class="row">
                        <!-- Display Erro/Success Message -->
                        @include('inc/message')
                        <div class="col-sm-4">

                            <!-- PAGE CONTENT BEGINS -->

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="importcode" >Import Code :<span style="color: red">&#42;</span> </label>

                                <div class="col-sm-8">
                                    <input type="text" value="{{ $import->imp_code }}" id="importcode" name="importcode" class="col-xs-12" data-validation="required" readonly="readonly" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="bank" >Bank: <span style="color: red">&#42;</span></label>

                                <div class="col-sm-8">
                                    <select name="bank" id="" class="form-control">
                                        <option value="">Select</option>
                                        @foreach($bank as $bak)
                                            <option value="{{ $bak->id }}" @if($import->cm_bank_id == $bak->id) selected @endif>{{ $bak->bank_name }}</option>
                                        @endforeach
                                    </select>

                                </div>
                            </div>


                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="tr_doc1" >Transport Doc No. 1:</label>

                                <div class="col-sm-8">
                                    <input type="text" value="{{ $import->transp_doc_no1 }}" name="tr_doc1" placeholder="Auto" class="col-xs-12"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="tr_doc_date" >Transport Doc Date: </label>

                                <div class="col-sm-8">
                                    <input type="date" value="{{ $import->transp_doc_date }}" name="tr_doc_date" placeholder="Enter" class="col-xs-12"/>

                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="tr_doc2" >Transport Doc No-2:</label>

                                <div class="col-sm-8">
                                    <input type="text" value="{{ $import->transp_doc_no2 }}" name="tr_doc2" class="col-xs-12" />

                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="ship" >Ship Mode </label>

                                <div class="col-sm-8">

                                    <?php
                                    $shipMode = array(
                                        "Ship" => "Ship",
                                        "Air" => "Air",
                                        "Road" => "Road"
                                    );
                                    ?>

                                    <select name="ship" id="" class="form-control">
                                        <option value="">Select</option>
                                        @foreach($shipMode as $sm)
                                            <option value="{{ $sm }}" @if($import->ship_mode == $sm) selected @endif>{{ $sm }}</option>
                                        @endforeach
                                    </select>

                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="weight" >Weight (kg):</label>

                                <div class="col-sm-8">
                                    <input type="text" value="{{ $import->weight }}" name="weight" placeholder="Enter"  class="col-xs-12" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="country" >Country Of Origin: </label>

                                <div class="col-sm-8">

                                    <select name="country" id="" class="form-control">
                                        <option value="">Select</option>
                                        @foreach($country as $ct)
                                            <option value="{{ $ct->cnt_id }}" {{ $import->cnt_id == $ct->cnt_id ? 'selected' : ''}}>{{ $ct->cnt_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="carrier" >Carrier :</label>

                                <div class="col-sm-8">
                                    <input type="text" value="{{ $import->carrier }}" name="carrier" placeholder="Enter" class="form-control" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="carrier" >Freight :</label>

                                <div class="col-sm-8">


                                    <?php
                                    $freightMode = array(
                                        "Prepaid" => "Prepaid",
                                        "Collect" => "Collect"
                                    );
                                    ?>

                                    <select name="freight" id="" class="form-control">
                                        <option value="">Select</option>
                                        @foreach($freightMode as $fm)
                                            <option value="{{ $fm }}" {{ $import->freight == $fm ? 'selected' : ''}}>{{ $fm }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="ship_com" >Ship Company :</label>

                                <div class="col-sm-8">
                                    <input type="text" value="{{ $import->ship_company }}" name="ship_com" placeholder="Enter" class="form-control" />
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-4">

                            <!-- SECOND COLUMN BEGINS -->

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="container1" >Container-1 :</label>

                                <div class="col-sm-8">
                                    <input type="text" value="{{ $import->container_1 }}" name="container1" placeholder="Enter" class="form-control" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="container2" >Container-2 :</label>

                                <div class="col-sm-8">
                                    <input type="text" value="{{ $import->container_2 }}" name="container2" placeholder="Enter" class="form-control" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="container3" >Container-3 :</label>

                                <div class="col-sm-8">
                                    <input type="text" value="{{ $import->container_3 }}" name="container3" placeholder="Enter" class="form-control" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="package" >Package:</span> </label>

                                <div class="col-sm-8">
                                    <input type="text" value="{{ $import->package }}" name="package" placeholder="Enter" class="col-xs-12" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="doc_type" >Doc Type:</label>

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

                                    <select name="doc_type" id="" class="form-control">
                                        <option value="">Select</option>
                                        @foreach($docList as $dl)
                                            <option value="{{ $dl }}" @if($import->doc_type == $dl) selected @endif>{{ $dl }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="docdate" >Doc Receive <br/>Date :</label>
                                <div class="col-sm-8">
                                    <input type="date" value="{{ $import->doc_recv_date }}" name="docdate" placeholder="Enter" class="col-xs-12">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="quantity" >Quantity : </label>

                                <div class="col-sm-8">
                                    <input type="text" value="{{ $import->qty }}"  name="quantity" placeholder="Enter"  class="form-control"/>

                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="value" >value :</label>

                                <div class="col-sm-8">
                                    <input type="text" value="{{ $import->value }}" name="value" placeholder="Enter" class="col-xs-8" />

                                    <select class="col-sm-3" name="currency" data-validation="required length" data-validation-length="1-45">
                                        <option value="USD" selected="selected">USD</option>
                                        <option value="BDT">BDT</option>
                                        <option value="EUR">EUR</option>
                                        <option value="GBP">GBP</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="port_loading" >Port Of Loading </label>

                                <div class="col-sm-8">

                                    <select name="port_loading" id="" class="form-control">
                                        <option value="">Select</option>
                                        @foreach($port as $prt)
                                            <option value="{{ $prt->cnt_id }}" {{ $import->cm_port_id == $prt->cnt_id ? 'selected' :'' }}>{{ $prt->port_name }}</option>
                                        @endforeach
                                    </select>
                                </div>


                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="container-size" >Container Size :</label>

                                <div class="col-sm-8">

                                    <?php
                                    $container = array(
                                        'FCL' => 'FCL',
                                        'LCL' => 'LCL'
                                    );

                                    ?>

                                    <select name="container_size" id="" class="form-control">
                                        <option value="">Select</option>
                                        @foreach($container as $cont)
                                            <option value="{{ $cont }}" {{ $import->container_size == $cont ? 'selected' : ''}}>{{ $cont }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="mother_vessel" >Mother Vessel : </label>

                                <div class="col-sm-8">
                                    {{--{{ Form::select('mother_vessel', $vessel, null, ['placeholder'=>'Select','id'=> 'id','class'=> 'form-control col-xs-10 dynamic', 'data-dependent' => 'voyage_name']) }}--}}

                                    <select name="mother_vessel" id="id" class="form-control dynamic" data-dependent="voyage_name">
                                        <option value="">Select</option>
                                        @foreach($vessel as $vess)
                                            <option value="{{ $vess->id }}" {{ $import->cm_vessel_id == $vess->id ? 'selected' :'' }}>{{ $vess->vessel_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="voyage_no" >Voyage No : </label>

                                <div class="col-sm-8">

                                    <select name="voyage_no" id="voyage_name" class="col-xs-12">
                                        <option value="">Select Mother Vessel </option>
                                        @foreach($voyage as $voage)
                                            <option value="{{ $voage->cm_vessel_id }}" {{ $import->cm_voyage_vessel_id == $voage->cm_vessel_id ? 'selected':'' }}>{{ $voage->voyage_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                        </div>

                        <div class="col-sm-4"  style="background:#ccc;padding: 20px 20px 20px 0;text-align: center;">

                            <!-- PAGE CONTENT BEGINS -->
                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="examine_date" style="margin-left: 10px;">File No: </label>

                                <div class="col-sm-6">
                                    {{ Form::select('file_no', $cm_file, $import->cm_file_id, ['placeholder'=>'Select','id'=> 'idf','class'=> 'form-control col-xs-10 file_no']) }}
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="unit" style="margin-left: 10px;">Unit : </label>

                                <div class="col-sm-6">
                                    <input type="text" name="unit" placeholder="Enter" id="unitname"  value="{{ $unit_name }}" class="form-control unitName" readonly="readonly" />
                                    <input type="hidden" name="unit_id" placeholder="Enter" id="unitid" value="{{ $import->hr_unit }}" class="form-control unitid" readonly>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="supplier" style="margin-left: 10px;">Supplier</label>

                                <div class="col-sm-6">
                                    {{ Form::select('supplier', $cm_supplier, $import->mr_supplier_sup_id, ['placeholder'=>'Select','id'=> 'ids','class'=> 'form-control col-xs-10 supplier_no']) }}
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label no-padding-right" for="ilcno" style="margin-left: 10px;">ILC No : </label>

                                <div class="col-sm-6">
                                    <div>{{ Form::select('btb_id',$ilc_list, $import->cm_btb_id, ['placeholder'=>'Select','id'=> 'ilc','class'=> 'form-control col-xs-10']) }}
                                    </div>
                                </div>
                            </div>

                        </div>
                        <!-- /.col -->
                    </div>


                    <div class="row">
                        <div class="col-md-4">
                            <div class="table-responsive">
                                <table id="bomTable" class="table table-bordered table-striped table-highlight" >
                                    <thead>
                                    <th>Invoice No.</th>
                                    <th>Invoice Date</th>
                                    <th>Action</th>
                                    </thead>
                                    <tbody class="addRemoves min-font btn_fix bck_clr inp">
                                        @foreach($cm_invoice AS $invoice)
                                        <tr id="invoice-0" class="no-padding">
                                            <td>
                                                <input type="text" name="invoiceno[]" id="invoice_to_prompt" placeholder="Enter" class="form-control invoice_to_prompt" value="{{ $invoice->invoice_no }}" />
                                                <input type="hidden" name="rowno[]" value="invoice-0" class="invrow"/>
                                            </td>

                                            <td style="max-width:122px;">
                                                <input type="date" name="invoicedate[]" class="form-control" value="{{ $invoice->invoice_date }}" />
                                            </td>

                                            <td>
                                                <!-- <button type="button"  class="btn btn-xs btn-success Addbtn">+</button> -->
                                                <button type="button" id="invoice-0" class="btn btn-xs btn-primary Addpi">Add PI</button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="table-responsive dd bck_clr2 btn_fix inp">

                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive wrapper bck_clr2 btn_fix2 inp">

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
        $(document).ready(function () {
            //-------------------------------------------
            //Promting Invoice
            var countt = 1;
            $('body').on('click', '.Addpi', function() {
                var inv_no = $(this).parent().prev().prev().find('.invoice_to_prompt').val();
                $(this).parent().find('.pass').val(countt);
                var id = 'ss'+countt;
                if(inv_no==null || inv_no=='' ){
                    // console.log("Invoice Not Written");
                }
                else{
                    // console.log("Invoice", inv_no);
                    var label = '<div id="'+id+'">\
                    <label  style="font-size: small;">Invoice No: </label><input type="text" class="inv_no_prompt" value="'+inv_no+'" readonly="readonly" style="boder: none; background-color:white !important;"></div>';
                    $('.dd').append(label);
                    countt++;
                }
            });

            //Prompting PI
            var counttt = 1;
            $('body').on('change', '#pi_no', function() {
                var pi_no_to_prompt = $(this).find('option:selected').text();
                var invoice = $(this).parent().parent().parent().parent().prev().find('.inv_no_prompt').val();
                // console.log(invoice);
                // console.log(pi_no_to_prompt);
                var id = 'pp_'+counttt;

                    console.log("PI No: ", pi_no_to_prompt);
                    var label = '<div id ="'+id+'" class="pp">\
                                    <label  style="font-size: small;">PI No: </label><input type="text" class="pi_no_to_prompt" value="'+ pi_no_to_prompt+'" readonly="readonly" style="boder: none; background-color:white !important;">\
                                    <label  style="font-size: small;">Invoice No: </label><input type="text" class="inv_no_prompt" value="'+invoice+'" readonly="readonly" style="boder: none; background-color:white !important;">\
                                </div>';
                    $('.wrapper').append(label);
                    counttt++;
            });
            //-------------------------------------------------


            //Add More Invoice Table
            var count = 1;
            $('body').on('click', '.Addbtn', function(){

                var data = '<tr id="invoice-'+count+'" class="no-padding">'+

                    '<td>'+
                    '<input type="text" name="invoiceno[]" id="invoice_to_prompt" placeholder="Enter" class="form-control invoice_to_prompt" />'+
                    '<input type="hidden" name="rowno[]" value="invoice-'+count+'" class="invrow" />'+
                    '</td>'+

                    '<td>'+
                    '<input type="date" name="invoicedate[]" class="datepicker form-control" />'+
                    '</td>'+

                    '<td>'+
                    '<input type="hidden" name="pass" class="pass" id="pass">'+
                    '<button type="button" class="btn btn-xs btn-success Addbtn">+</button>'+
                    '&nbsp<button type="button" id="invoice-'+count+'" class="btn btn-xs btn-primary Addpi">Add PI</button>'+
                    '&nbsp<button type="button" class="btn btn-xs btn-danger Removebtn">-</button>'+
                    '</td>'+
                    '</tr>';

                $('.addRemoves').append(data);
                count++;
            });

            $(document).on('click', ".Removebtn", function() {

            //$('body').on('click', '.Removebtn', function(){
                var piSection= $(this).parent().parent().parent().parent().attr('id');
                var piRowSection = $(this).parent().parent().attr('id');
                var piSplit = piRowSection.split('-');
                var piRowId = piSplit[1];
                //console.log(piRowId);
                // console.log($("#pi_invoice-"+piRowId).prev().html());
                // var hid_num = $(this).parent().find('.pass').val();
                // console.log("Hidden Number: ", hid_num);
                // var find_div = '#ss'+hid_num;

                //removing the label
                // console.log($("#pi_invoice-"+piRowId).prev().html());
                $("#pi_invoice-"+piRowId).prev().remove();

                $("#pi_invoice-"+piRowId).remove();

                $(this).parent().parent().remove();
                var piSectionDiv = $(this).parent().parent().parent();

                //console.log(rowid);
                //$("table."+rowid).remove();  // remove table with rowid class name
            });

            //invoice wise pi table show
            $(document).on('click', '.Addpi', function () {
                var na = $(this).parent().parent().attr('id');
                //console.log(na);
                $.ajax({
                    url: "{{url('comm/pi_no')}}/"+na,

                    type: 'get',
                    success: function (response) {
                        //console.log(response);
                        $('.dd').append(response);
                    }
                });

                if($('.file_no').val() == ''){
                    //alert('Please Select FIle Unit And Supplier Info');
                    $.alert({
                        title: 'Alert!',
                        content: 'Please Select FIle Unit And Supplier Info!',
                    });
                    setTimeout(function () {
                        $('.dd').empty();
                    },200);

                }else {
                    //var that = $(this);
                    var pino = $(".pi_no");
                    var file_no = $('.file_no').val();
                    var supplier_no = $('.supplier_no').val();

                    $.ajax({
                        url : "{{ url('comm/piNo') }}",
                        type: "get",
                        data: {file_no: file_no, supplier_no: supplier_no},
                        success: function (data) {
                            console.log(data);

                            $("#pi_no").empty();
                            $('#pi_no').append($("<option value >select</option>"));

                            $('#pi_no').append($("<option value="+data.id+" >"+data.pi_no+"</option>"));

                            // $.each($("#pi_no option"), function(){
                            //     console.log($(this).val());
                            //     var s ='';
                            //     if($(this).val() == data.pi_no){
                            //         var s = 'selected';
                            //         // $(this).append('selected');
                            //     }
                            //
                            // });


                        },
                        error: function () {
                            console.log('something went wrong');
                        }
                    });
                }
            });

            //Add More pi Table
            var counts = 1;
            $(document).on('click', ".AddBtn1", function() {
                //$('body').on('click', '.AddBtn', function(){
                var invoiceId = $(this).attr('id');
                var invoiceIdSpild = invoiceId.split('-');
                var piCount = parseInt(invoiceIdSpild[2]) + 1;
                var invoicePiNoId = invoiceIdSpild[0]+'-'+invoiceIdSpild[1]+'-'+piCount;
                var data = '<tr id="'+invoicePiNoId+'" class="no-padding">'+

                    '<td style="min-width:75px;">'+
                    '<select name="pi_no[]" id="pi_no"class="pi_no form-control">'+
                    '<option>Select</option>'+
                    '@foreach($cm_pi as $pno)'+
                    '<option value="{{$pno->id}}">{{$pno->pi_no}}'+
                    '</option>'+
                    '@endforeach'+
                    '</select>'+
                    '<input type="hidden" name="pirowno[]" value="'+invoiceId+'-'+counts+'" class="pirow" />'+
                    ' </td>'+


                    '<td>'+
                    '<input type="date" name="pidate[]" id="pidate" class="form-control pidate" readonly="readonly" />'+
                    '</td>'+

                    '<td>'+
                    '<button type="button" id="'+invoicePiNoId+'" class="btn btn-xs btn-success AddBtn1">+</button>'+
                    '&nbsp<button type="button" class="btn btn-xs btn-danger RemoveBtn1">-</button>'+
                    '</td>'+
                    '</tr>';

                $(this).parent().parent().parent().append(data);
                counts++;
                var ths =  $(this);
                setTimeout(function(){
                  var pino = $(".pi_no");
                  var file_no = $('.file_no').val();
                  var supplier_no = $('.supplier_no').val();
                    ths.parent().parent().parent().find('tr:last').find('#pi_no').empty();
                    ths.parent().parent().parent().find('tr:last').find('#pi_no').append($("<option value >select</option>"));
                  $.ajax({
                      url : "{{ url('comm/piNo') }}",
                      type: "get",
                      data: {file_no: file_no, supplier_no: supplier_no},
                      success: function (data) {
                        ths.parent().parent().parent().find('tr:last').find('#pi_no').append($("<option value="+data.id+" >"+data.pi_no+"</option>"));
                      },
                      error: function () {
                          console.log('something went wrong');
                      }
                  });

                }, 1000);

            });

            $(document).on('click', ".RemoveBtn1", function() {

                //$('body').on('click', '.RemoveBtn', function(){
                var piSection= $(this).parent().parent().parent().parent().attr('id');
                var piRowSection = $(this).parent().parent().attr('id');
                var piSplit = piRowSection.split('-');
                var piS = piSplit[1];
                var piRowId = piSplit[2];
                //console.log(piRowId);

                //label removing
                $(".bom_pirowinvoice-"+piS+'-'+piRowId).prev().remove();

                $(".bom_pirowinvoice-"+piS+'-'+piRowId).remove();
                if(piRowId == 0){
                  $(this).parent().parent().parent().parent().remove();
                }else{

                  $(this).parent().parent().remove();
                }

                var piSectionDiv = $(this).parent().parent().parent();

                //console.log($(this).parent().parent().parent().find(pi_invoice-0));

                //console.log(piRowSection);
                //$("table."+rowid).remove();  // remove table with rowid class name

                //$("table#"+rowid).remove();
                // $("table#table_id_"+ $(this).parent().parent().attr("id")).remove();
            });


            //Pi no wise select table show
            $(document).on('change', '#pi_no', function(e){

                var pi_master_id = $(this).val();

                var an = $(this).parent().parent().attr('id');

                if(pi_master_id){
                    $.ajax({
                        url: "{{url('comm/Pi_bom')}}/"+an,
                        type: 'get',
                        data: {pi_master_id: pi_master_id ,_token: '{{csrf_token()}}' },
                        success: function (response) {
                            $('.wrapper').append(response);

                            $("#t_qty, #u_price").keyup(function(){
                                var rate = parseFloat($('#t_qty').val()) || 0;
                                var box = parseFloat($('#u_price').val()) || 0;

                                $('#pi_values').val(rate * box);
                            });
                        }
                    })
                }else{
                    $('.wrapper').empty();
                }

            });

            //Add more bom table
            var countss = 1;
            $(document).on('click', ".AddBtns", function() {
                //$('body').on('click', '.AddBtns', function () {
                var piId = $(this).attr('id');
                var bomPiInvoiceSplit = piId.split('-');
                var bomCount = parseInt(bomPiInvoiceSplit[3]) + 1;
                var bomPiInvoiceId = bomPiInvoiceSplit[0]+'-'+bomPiInvoiceSplit[1]+'-'+bomPiInvoiceSplit[2]+'-'+bomCount;
                //console.log(bomPiInvoiceId);

                //var link = $(this).parent().parent().find("td").find("input").val();

                //console.log(link);
                var data = '<tr id="'+bomPiInvoiceId+'" class="no-padding">' +

                    '<td>' +
                    '<input type="text" readonly name="category" id="category" class="form-control category" value="">'+

                    '<input type="hidden" value="" name="id-'+bomPiInvoiceSplit[1]+'[]" class="form-control ids" />' +

                    '<input type="hidden" value="" name="cm_pi_master_id-'+bomPiInvoiceSplit[1]+'[]" class="form-control master" />' +

                    '<input type="hidden" name="bomrowno[]" value="pibom-' + countss + '" class="pirow" />' +

                    '</td>' +

                    '<td>'+
                    '<select name="item" id="item" class="form-control item">' +
                    '<option>Select</option>' +
                    '@foreach($pi as $pb)'+
                    '<option value="{{ $pb->id }}">{{ $pb->item_name }}'+
                    '</option>' +
                        '@endforeach'+
                    '</select>' +
                    '</td>'+

                    '<td>' +
                    '<input type="text" readonly value="" name="description" id="description" class="form-control description" />' +
                    '</td>' +

                    '<td>' +
                    '<input type="text" readonly value="" name="color" id="color" class="form-control color" />' +
                    '</td>' +

                    '<td>' +
                    '<input type="text" readonly value="" name="article" id="article" class="form-control article" />' +
                    '</td>' +

                    '<td>' +
                    '<input type="text" readonly value="" name="composition" id="composition" class="form-control composition" />' +
                    '</td>' +

                    '<td>' +
                    '<input type="text" readonly value="" name="construction" id="construction" class="form-control construction" />' +
                    '</td>' +

                    '<td>' +
                    '<input type="text" readonly value="" name="uom" id="uom" class="form-control uom" />' +

                    '</td>' +

                    '<td>' +
                    '<input type="text" readonly value="" name="consumption" id="consumption" class="form-control consumption"/>' +
                    '</td>' +

                    '<td>' +
                    '<input type="text" readonly value="" name="extra" id="extra" class="form-control extra" />' +
                    '</td>' +

                    '<td>' +
                    '<input type="text" readonly value="" name="t_qty" id="t_qtys" class="form-control t_qty" />' +
                    '</td>' +

                    '<td>' +
                    '<input type="text" readonly value="" name="u_price" id="u_prices" class="form-control u_price" />' +
                    '</td>' +

                    '<td>' +
                    '<input type="text" readonly value="" name="currency" id="currency" class="form-control currency" />' +
                    '</td>' +

                    '<td>' +
                    '<input type="text" readonly value="" name="pi_qty" id="pi_qty" class="form-control pi_qty" />' +
                    '</td>' +

                    '<td>' +
                    '<input type="text" readonly name="pi_value" id="pi_value" value="" class="form-control pi_value" />' +
                    '</td>' +

                    '<td>' +
                    '<input type="text" name="shipped_qty-'+bomPiInvoiceSplit[1]+'[]" value="" id="shipped_qty" class="form-control shipped_qty" />' +
                    '</td>' +

                    '<td>' +
                    '<button type="button" id="'+bomPiInvoiceId+'" class="btn btn-xs btn-success AddBtns">+</button>' +
                    '<button type="button" class="btn btn-xs btn-danger RemoveBtns">-</button>' +
                    '</td>' +
                    '</tr>';


                $(this).parent().parent().parent().append(data);
                countss++;
            });

            $('body').on('click', '.RemoveBtns', function(){
                $(this).parent().parent().remove();
                var rowid=$(this).parent().parent().attr("id");
                // console.log(rowid);
                $("table."+rowid).remove();  // remove table with rowid class name

            });

            $(document).keyup("#t_qtys, #u_prices",function(){
                var rate = parseFloat($('#t_qtys').val()) || 0;
                var box = parseFloat($('#u_prices').val()) || 0;

                $('#pi_value').val(rate * box);
            });


            //PI Date Based On PI No.
            var basedonpi = $(".pi_no");
            $("body").on("change", ".pi_no", function(){

                var that = $(this);
                var action_date = $(".pidate");
                var pi_no = $(this).val();
                // Action Element list
                $.ajax({
                    url: "{{ url('comm/pidate') }}",
                    type: 'get',
                    data: {pi_no: pi_no},
                    success: function (data) {
                        that.parent().parent().find(".pidate").val(data);
                    },
                    error: function () {

                    }
                });

            });

            //bom category wise data show in bom table
            var basedoncategory = $(".item");
            $(document).on('change','.item',function(){
                //$("body").on("change", ".item", function () {

                var that = $(this);
                // console.log(that.html());
                var ids = $(".ids");
                var master = $(".master");
                var cat = $(".category");
                var des = $(".description");
                var clr = $(".color");
                var article = $(".article");
                var comp = $(".composition");
                var cons = $(".construction");
                var uom = $(".uom");
                var cl = $(".consumption");
                var extra = $(".extra");
                var tqty = $(".t_qty");
                var uprice = $(".u_price");
                var cur = $(".currency");
                var piqty = $(".pi_qty");

                var item = $(this).val();

                $.ajax({
                    url: "{{ url('comm/bomdata') }}",
                    type: 'get',
                    data: {item: item},
                    success: function (data) {
                        //console.log(data);
                        that.parent().parent().find(".ids").val(data.id);
                        that.parent().parent().find(".master").val(data.cm_pi_master_id);
                        that.parent().parent().parent().find(".category").val(data.mcat_name);
                        that.parent().parent().parent().find(".description").val(data.item_description);
                        that.parent().parent().parent().find(".color").val(data.clr_name);
                        that.parent().parent().parent().find(".article").val(data.art_name);
                        that.parent().parent().parent().find(".composition").val(data.comp_name);
                        that.parent().parent().parent().find(".construction").val(data.construction_name);
                        that.parent().parent().parent().find(".uom").val(data.uom );
                        that.parent().parent().parent().find(".consumption").val(data.consumption);
                        that.parent().parent().parent().find(".extra").val(data.extra);
                        that.parent().parent().parent().find(".t_qty").val(data.total_qty);
                        that.parent().parent().parent().find(".u_price").val(data.unit_price);
                        that.parent().parent().parent().find(".currency").val(data.currency);
                        that.parent().parent().parent().find(".pi_qty").val(data.pi_qty);
                        that.parent().parent().parent().find(".pi_value").val(data.total_qty * data.unit_price);

                    },
                    error: function () {

                    }
                 });
            });

            // Import Auto Code Ajax
            var importcode = $(this).val();
            $.ajax({
                url : "{{ url('comm/import/importdata/importcode') }}",
                type: 'get',
                data: {importcode:importcode},
                success: function(data)
                {
                    $("#importcode").val(data);
                },
                error: function()
                {
                    alert('failed...');
                }
            });

            // Voyage select Based On Mother Vessel
            $('.dynamic').change(function(){
                if($(this).val() != '')
                {
                    var select = $(this).attr("id");
                    var value = $(this).val();
                    var dependent = $(this).data('dependent');
                    var _token = $('input[name="_token"]').val();
                    $.ajax({
                        url: " {{ url('comm/import/importdata/voyage') }} ",
                        method: "POST",
                        data: {select:select, value:value, _token:_token, dependent:dependent},
                        success: function (result) {
                            $('#'+dependent).html(result);
                        }
                    })
                }
            });

            // FIle wise unit show.
            var basedonfile = $(".file_no");
            $("body").on("change", ".file_no", function(){

                var that = $(this);
                var action_date = $(".unitName");
                var action_id = $(".unitid");
                var file_no = $(this).val();
                
                // Action Element list
                $.ajax({
                    url: "{{ url('comm/import/importdata/fileUnit') }}",
                    type: 'get',
                    data: {file_no: file_no},
                    success: function (data) {
                        $(".unitName").val(data.file_no.hr_unit_name);
                        $(".unitid").val(data.file_no.hr_unit);
                        var lcNo = '<option value="" ></option>';
                        for(var i = 0; i < data.lc_no.length; i++){

                            $( "#ilc" ).append( "<option value="+data.lc_no[i].id+" >"+data.lc_no[i].lc_no+"</option>" );
                        }
                    },
                    error: function () {
                    }
                });

                $.ajax({
                    method: "get",
                    url : "{{ url('commercial/import/pi/get_supplier_list') }}",
                    dataType: 'json',
                    data: {file_id: file_no},
                    success: function(data)
                    {
                        $("#ids").empty();
                        $("#ids").html(data);
                    },
                    error: function(xhr)
                    {
                        alert('failed...');
                    }
                });

            });

            // supplier wise lcno show.
            {{--var basedonsupplier = $(".supplier_no");--}}
            {{--$("body").on("change", ".supplier_no", function(){--}}

            {{--    var that = $(this);--}}
            {{--    var action_date = $(".ilcNo");--}}
            {{--    var action_btb = $(".btbid");--}}
            {{--    var supplier_no = $(this).val();--}}
            {{--    // Action Element list--}}
            {{--    $.ajax({--}}
            {{--        url: "{{ url('comm/import/importdata/supplierIlcNo') }}",--}}
            {{--        type: 'get',--}}
            {{--        data: {supplier_no: supplier_no},--}}
            {{--        success: function (data) {--}}
            {{--            $(".ilcNo").val(data.lc_no);--}}
            {{--            $(".btbid").val(data.btb_id);--}}
            {{--        },--}}
            {{--        error: function () {--}}

            {{--        }--}}
            {{--    });--}}

            {{--});--}}

        });
    </script>
    @push('js')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>
    @endpush
@endsection
