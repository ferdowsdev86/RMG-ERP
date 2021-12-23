@extends('commercial.index')
@push('css')
<style type="text/css">
  th,td{vertical-align: middle!important;}
  td{padding:3px!important;}
  

  #purchase_table {
      width: 100%;
      overflow: auto;
      border-collapse: inherit;
      overflow-x:auto;
      display:block;
      white-space: nowrap;
  }
  .btn-group-sm>.btn, .btn-sm {
    border-width: 4px;
    font-size: 13px;
    padding: 2px 8px;
    line-height: 1.38;
  }
  .btn-danger{
    padding: 2px 6px;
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
                    <a href="#">Commercial</a>
                </li>
                <li>
                    <a href="#">Export </a>
                </li>
                <li class="active">Export Data Entry-1A Edit</li>
            </ul><!-- /.breadcrumb -->
        </div>

          <div class="page-content">
            <div class="page-header">
                <h1>Commercial <small><i class="ace-icon fa fa-angle-double-right"></i>  Export <i class="ace-icon fa fa-angle-double-right"></i> Export Data Entry-1A Edit  </small>
                  <div class="pull-right">
                   @if($check)
                    <a href="{{ url('commercial/export/export-lc-update-screen-edit/'.$check->id )}}" class="btn btn-sm btn-success"  rel='tooltip' data-tooltip-location='left' data-tooltip='View Export L/C Entry Update 2' style="padding:3px 7px;">
                      <i class="fa fa-angle-double-right"></i>
                      </a>
                   @else
                    <a href="{{ url('commercial/export/export-lc-update-screen?invoice=').$base_data->inv_no.'&&unit='.$base_data->unit_id }}" rel='tooltip' data-tooltip-location='left' data-tooltip='Add Export L/C Entry Update  2' style="padding:3px 7px;" class="btn btn-danger btn-sm ">
                          <i class="fa fa-angle-double-right"></i>
                    </a>
                    @endif
                    <a href="{{ url('commercial/export/view_exportdata') }}" rel='tooltip' data-tooltip-location='left' data-tooltip='Export Data Entry-1A  List' style="padding:3px 5px;" class="btn btn-info btn-sm ">
                          <i class="fa fa-list"></i>
                    </a>
                  </div>
                </h1>
            </div>
            <form class="form-horizontal" role="form" method="post" action=" {{ url('commercial/export/export_data_entry_1a_update') }}" enctype="multipart/form-data">
                      {{ csrf_field() }}
                      <div class="row">
                            @include('inc/message')
                        <div class="col-sm-8 ">
                          <div class="panel panel-info"> 
                              <div class="panel-heading">
                                  <h6>Export Data Entry-1A : {{isset($base_data->inv_no)?$base_data->inv_no:''}}</h6>
                              </div>
                              <div class="panel-body" style="text-align: center;">

                              <div class="col-sm-6 ">
                                  
                                  <div class="form-group ">
                                      <label class="form-check-label col-sm-5 control-label no-padding-right" for="agentname" >Agent Name: </label>

                                       <div class="col-sm-7">
                                         {{ Form::select('agentname', $agent, isset($base_data->cm_agent_id)?$base_data->cm_agent_id:null, ['placeholder'=>'Select','id'=>'agentname','class'=> 'form-control col-xs-10']) }}

                                     </div>
                                  </div>
                                  
                                  <div class="form-group ">
                                      <label class=" col-sm-5 control-label no-padding-right" for="invoiceno" >Invoice No.: <span style="color: red">&#42;</span></label>

                                       <div class="col-sm-7">
                                           <input type="text" name="invoiceno" id="invoiceno" value="{{isset($base_data->inv_no)?$base_data->inv_no:''}}" placeholder="Enter" class=" form-control" readonly />
                                        </div>
                                  </div>
                                  <div class="form-group">
                                      <label class="col-sm-5 control-label no-padding-right" for="invoice_date" >Invoice Date:  <span style="color: red">&#42;</span></label>
                                      <div class="col-sm-7">
                                       <input type="text" name="invoice_date" id="exp_date" value="{{isset($base_data->inv_date)?$base_data->inv_date:''}}" placeholder="Y-m-d" class=" form-control datepicker" data-validation="required"/>
                                      </div>
                                  </div>

                                  

                                  <div class="form-group">
                                      <label class="col-sm-5 control-label no-padding-right" for="elc_date" >ELC Date: </label>
                                      <div class="col-sm-7">
                                       <input type="text" name="elc_date" id="elc_date" value="{{isset($base_data->elc_date)?$base_data->elc_date:''}}"placeholder="Y-m-d" class=" form-control datepicker" readonly="readonly" />
                                      </div>
                                  </div>
                                  <div class="form-group">
                                      <label class="col-sm-5 control-label no-padding-right" for="lc_open_bank" >LC Open Bank: </label>
                                      <div class="col-sm-7">
                                       <input type="text" name="lc_open_bank" id="lc_open_bank" value="{{isset($base_data->bank_name)?$base_data->bank_name:''}}"  class="form-control col-xs-10" readonly="readonly" />
                                       <input type="hidden" name="lc_open_bank_id" id="lc_open_bank_id" value=""class=" form-control datepicker" readonly="readonly" />
                                      </div>
                                  </div>

                                  <div class="form-group ">
                                      <label class=" col-sm-5 control-label no-padding-right" for="product" >Buyer: <span style="color: red">&#42;</span></label>
                                      <div class="col-sm-7">

                                           <input type="text" name="buyer1" readonly="readonly" id="buyer" value="{{isset($base_data->buyer)?$base_data->buyer:''}}" class="form-control col-xs-10">

                                           <input type="hidden" name="buyer" readonly="readonly" id="buyer_id" class="form-control col-xs-10" value="">
                                        </div>
                                   </div>



                                  <div class="form-group ">
                                      <label class="col-sm-5 control-label no-padding-right" for="cancelmark" >Cancel Mark: </label>
                                       <div class="col-sm-2">
                                        @if($base_data->cancel_status == 0)
                                          <input type="checkbox" name="cancelmark" id="cancelmark" class="" />
                                        @else
                                          <input type="checkbox" name="cancelmark" id="cancelmark" class="" checked="checked" />
                                        @endif
                                      </div>
                                  </div>
                                  <div class="form-group ">
                                      <label class="col-sm-5 control-label no-padding-right" for="reason" >Reason:</label>
                                       <div class="col-sm-7">
                                         <input type="text" name="reason" value="{{isset($base_data->cancel_reason)?$base_data->cancel_reason:''}}" id="reason" placeholder="Enter" class=" form-control" />
                                      </div>
                                  </div>
                                  <div class="form-group">
                                      <label class="col-sm-5 control-label no-padding-right" for="cancel_date value" >Date: </label>
                                      <div class="col-sm-7">
                                          <input type="text" name="cancel_date" id="cancel_date" value="{{isset($base_data->canel_date)?$base_data->canel_date:''}}" placeholder="Y-m-d" class="form-control datepicker" />

                                      </div>
                                  </div>
                                  <div class="form-group">
                                      <label class="col-sm-5 control-label no-padding-right" for="incoterms" >Incoterms: </label>
                                      <div class="col-sm-7">
                                        {{ Form::select('incoterms', $incoterm, isset($base_data->cm_inco_term_id)?$base_data->cm_inco_term_id:null, ['placeholder'=>'Select','id'=>'incoterm','class'=>'form-control col-xs-10']) }}

                                      </div>
                                  </div>
                                  <div class="form-group">
                                      <label class="col-sm-5 control-label no-padding-right" for="exp_no" >Exp No.: </label>
                                      <div class="col-sm-7">
                                       <input type="text" name="exp_no" id="exp_no" value="{{isset($base_data->exp_no)?$base_data->exp_no:''}}" placeholder="Enter" class=" form-control"  />
                                      </div>
                                  </div>


                              </div>
                              <div class="col-sm-6">

                                  

                                  

                                  <div class="form-group">
                                        <label class="col-sm-5 control-label no-padding-right" for="exp_date" >Exp Date </label>
                                        <div class="col-sm-7">

                                            <input type="text" name="exp_date" id="exp_date" value="{{isset($base_data->exp_date)?$base_data->exp_date:''}}" placeholder="Y-m-d" class=" form-control datepicker"/>

                                        </div>
                                  </div>
                                  
                                  <div class="form-group">
                                      <label class="col-sm-5 control-label no-padding-right" for="fab_desc" >Fabric Desc.</label>
                                      <div class="col-sm-7">
                                        <input type="text" name="fab_desc" id="fab_desc" class="form-control col-xs-10"
                                        value="{{isset($base_data->fabric_desc)?$base_data->fabric_desc:''}}" >
                                      </div>
                                  </div>
                                  <div class="form-group">
                                      <label class="col-sm-5 control-label no-padding-right" for="garmb_desc" >Garment Desc.</label>
                                      <div class="col-sm-7">
                                        <input type="text" name="garm_desc" id="garm_desc" class="form-control col-xs-10"
                                        value="{{isset($base_data->garment_desc)?$base_data->garment_desc:''}}" >
                                      </div>
                                  </div>

                                  <div class="form-group">
                                      <label class="col-sm-5 control-label no-padding-right" for="model" >Mode: <span style="color: red">&#42;</span></label>
                                      <div class="col-sm-7">
                                        {{ Form::select('mode', array('Sea' => 'Sea', 'Air' => 'Air'), isset($base_data->mode)?$base_data->mode:null, ['placeholder'=>'Select','id'=>'model','class'=> 'form-control col-xs-10','data-validation-required']) }}
                                      </div>
                                  </div>
                                  <div class="form-group">
                                      <label class="col-sm-5 control-label no-padding-right" for="cash_incentive">Cash Incentive</label>
                                      <div class="col-sm-7">
                                        <input type="text" name="cash_incentive" id="cash_incentive" value="" placeholder="Enter" class=" form-control" readonly="readonly" />
                                      </div>
                                  </div>
                                  <hr>
                                  <div class="form-group">
                                      <label class="col-sm-5 control-label no-padding-right" for="cat_no" >Category Number:</label>
                                      <div class="col-sm-7">

                                        <select name="cat_no[]" id="cat_no" class="form-control col-xs-12" multiple="multiple">
                                          @foreach($category as $cat)
                                          @php
                                            if(in_array($cat->id,$thisCat)){
                                              $ss = 'selected=selected';
                                            }else{
                                              $ss = '';
                                            }

                                          @endphp
                                           <option value="{{$cat->id}}" {{$ss}}>{{$cat->cat_no_name}} - {{$cat->cat_no_code}}</option>
                                          @endforeach
                                        </select>
                                      </div>
                                  </div>
                                  <div class="form-group">
                                      <label class="col-sm-5 control-label no-padding-right" for="insp_order_no" >Inspection Order Number:</label>
                                      <div class="col-sm-7">
                                        <input type="text" name="insp_order_no" id="insp_order_no" value="{{isset($base_data->inspec_order_no)?$base_data->inspec_order_no:''}}" placeholder="Enter" class=" form-control"/>
                                      </div>
                                  </div>
                                  <div class="form-group">
                                      <label class="col-sm-5 control-label no-padding-right" for="brand_name" >Brand Name:</label>
                                      <div class="col-sm-7">
                                        <input type="text" name="brand_name" id="brand_name" value="{{isset($base_data->brand_name)?$base_data->brand_name:''}}" placeholder="Enter" class=" form-control" />
                                      </div>
                                  </div>




                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-sm-4 ">
                            <div class="panel panel-info"> 
                              <div class="panel-heading">
                                  <h6>Purchase Order</h6>
                              </div>
                              <div class="panel-body" style="text-align: center;">
                                <div class="form-group " >
                                    <label class="col-sm-5 control-label no-padding-right font-weight-bold" for="unit">Unit:<span style="color: red">&#42;</span> </label>

                                    <div class="col-sm-7">{{--
                                      {{ Form::select('unit', , , ['placeholder'=>'Select','id'=>'unit','class'=> 'form-control col-xs-10', 'data-validation' =>'required','disabled'=>'disabled'  ]) }} --}}
                                      <select id="unit" name="unit" class="form-control" disabled="disabled">
                                        <option value="{{isset($base_data->unit_id)?$base_data->unit_id:''}}">{{isset($base_data->hr_unit_name)?$base_data->hr_unit_name:''}}</option>
                                      </select>
                                    </div>
                                </div>
                                <div class="form-group" >
                                    <label class="col-sm-5 control-label no-padding-right" for="fileno" >File No.:  <span style="color: red">&#42;</span></label>
                                    <div class="col-sm-7">
                                       <select name="fileno" id="fileno" class="form-control col-xs-12" data-validation ="required" disabled="disabled">
                                         <option value="{{isset($base_data->cm_file_id)?$base_data->cm_file_id:''}}"> {{isset($base_data->file_no)?$base_data->file_no:''}}</option>
                                       </select>

                                    </div>
                                </div>
                                <div class="form-group">
                                  <label class="col-sm-5 control-label no-padding-right" for="destination" >Destination<span style="color: red">&#42;</span></label>
                                  <div class="col-sm-7">
                                    {{ Form::select('destination', $country, isset($base_data->cnt_id)?$base_data->cnt_id:null, ['placeholder'=>'Select','id'=>'destination','class'=> 'form-control col-xs-10','disabled'=>'disabled']) }}
                                  </div>
                                </div>
                                <div class="form-group" >
                                      <label class="col-sm-5 control-label no-padding-right" for="invoice_date" >ELC No.: <span style="color: red">&#42;</span>
                                      </label>
                                      <div class="col-sm-7">

                                      <select name="elcno" id="elcno" class="form-control col-xs-10"disabled='disabled'>
                                        <option value="{{isset($base_data->lc_contract_no)?$base_data->lc_contract_no:''}}">{{isset($base_data->lc_contract_no)?$base_data->lc_contract_no:''}}</option>
                                      </select>
                                      </div>
                                  </div>
                              </div>
                            </div>
                            <div class="space-10"></div>
                            <div class="form-group">
                              <label class="col-sm-5 control-label no-padding-right" for="port_destination" >Port Of Destination:</label>
                              <div class="col-sm-7">
                                {{ Form::select('port_destination', $port, isset($base_data->cm_port_id)?$base_data->cm_port_id:null, ['placeholder'=>'Select','id'=>'port_destination','class'=> 'form-control col-xs-10']) }}

                              </div>
                            </div>
                            <div id="portdestination_ammend" style="background: #eee; padding: 10px;">
                            @if($delivery_data)
                              @foreach($delivery_data as $dlv)
                                <div class="portdestination">
                                  <div class="form-group" >
                                      <label class="col-sm-5 control-label no-padding-right" for="delv_cnt_code" >Delivery Center Code:</label>
                                      <div class="col-sm-7">

                                        <input type="text" name="delv_cnt_code[]" id="delv_cnt_code[]" value="{{isset($dlv->delivery_centre_code)?$dlv->delivery_centre_code:''}}" placeholder="Enter" class="col-sm-7 "/>
                                        <button type="button" class="btn btn-sm btn-success AddBtn_port">+</button>
                                        <button type="button" class="btn btn-sm btn-danger RemoveBtn_port"><i class="fa fa-trash"></i></button>
                                      </div>
                                  </div>
                                  <div class="form-group">
                                      <label class="col-sm-5 control-label no-padding-right" for="quantity" >Quantity:</label>
                                      <div class="col-sm-7">
                                        <input type="text" name="quantity[]" id="quantity" value="{{isset($dlv->qty)?$dlv->qty:''}}" placeholder="Enter" class=" form-control"/>
                                      </div>
                                  </div>
                                  <div class="form-group">
                                      <label class="col-sm-5 control-label no-padding-right" for="carton" >Carton:</label>
                                      <div class="col-sm-7">
                                        <input type="text" name="carton[]" id="carton" value="{{isset($dlv->cartoon)?$dlv->cartoon:''}}" placeholder="Enter" class=" form-control"/>
                                      </div>
                                  </div>
                               </div>
                               @endforeach
                            @else
                              <div class="portdestination">
                                  <div class="form-group" >
                                      <label class="col-sm-5 control-label no-padding-right" for="delv_cnt_code" >Delivery Center Code:</label>
                                      <div class="col-sm-7">

                                        <input type="text" name="delv_cnt_code[]" id="delv_cnt_code[]" value=""placeholder="Enter" class="col-sm-7 "/>
                                        <button type="button" class="btn btn-sm btn-success AddBtn_port">+</button>
                                        <button type="button" class="btn btn-sm btn-danger RemoveBtn_port"><i class="fa fa-trash"></i></button>
                                      </div>
                                  </div>
                                  <div class="form-group">
                                      <label class="col-sm-5 control-label no-padding-right" for="quantity" >Quantity:</label>
                                      <div class="col-sm-7">
                                        <input type="text" name="quantity[]" id="quantity" value=""placeholder="Enter" class=" form-control"/>
                                      </div>
                                  </div>
                                  <div class="form-group">
                                      <label class="col-sm-5 control-label no-padding-right" for="carton" >Carton:</label>
                                      <div class="col-sm-7">
                                        <input type="text" name="carton[]" id="carton" value=""placeholder="Enter" class=" form-control"/>
                                      </div>
                                  </div>
                               </div>
                              @endif
                            </div>

                        </div>
                      </div>
                      <hr/>
                      <div class="row" style="">
                          <div class="col-md-12">
                            <div class="" style="margin-top: 20px;">
                              <table id="purchase_table" class="table table-responsive table-bordered" style="table-layout: fixed">
                                 <thead>
                                    <tr>
                                      <th>Order No.</th>
                                      <th>Style No.</th>
                                      <th>HS Code</th>
                                      <th>Po No.</th>
                                      <th>Delivery Country</th>
                                      <th>Color</th>
                                      <th>Dept. No./ISD</th>
                                      <th>PO Qty</th>
                                      <th>Rem. Qty</th>
                                      <th>Invoice Qty</th>
                                      <th>Unit Price</th>
                                      <th>Unit Price2</th>
                                      <th>Value</th>
                                      <th>Currency</th>
                                      <th>Ctn</th>
                                      <th>Agent Unit Price</th>
                                      <th>Agent Value</th>
                                      <th>FOB Date</th>
                                      <th>CBM</th>
                                      <th>Gross Weight</th>
                                      <th>Net Weight</th>
                                      <th>N.N. Weight</th>
                                    <tr>
                                 </thead>

                                 <tbody id="purchase">
                                 {!!$poItems!!}
                                 </tbody>
                                 <tfoot class="no padding">
                                    <th align="right"><b>Total :</b></th>
                                    <th></th>
                                    <th colspan="5">
                                    </th>
                                    <th>
                                      <input type="text" name="total_po_qty" readonly="readonly" id="total_po_qty" class="col-sm-2 pull-right" style="margin-right: 0;text-align: right;width: 100%;">
                                      
                                    </th>
                                    <th>
                                      <input type="text" name="total_rem_qty" readonly="readonly" id="total_rem_qty" class="col-sm-12">
                                    </th>

                                    <th>
                                      <input type="text" name="total_inv_qty" readonly="readonly" id="total_inv_qty" class="col-sm-12">
                                    </th>
                                    <th colspan="3">
                                      <input type="text" name="total_value" readonly="readonly" id="total_value" class="col-sm-6 pull-right" style="margin-right: 0;text-align: right;width: 90px;">
                                    </th>
                                    <th colspan="2">
                                      <input type="text" name="total_cnt" readonly="readonly" id="total_cnt" class="col-sm-4 pull-right">
                                    </th>
                                    <th colspan="2">
                                      <input type="text" name="total_agent_val" readonly="readonly" id="total_agent_val" class="col-sm-5 pull-right" style="margin-right: 0;text-align: right;">
                                    </th>
                                    <th colspan="7">

                                    </th>
                                 </tfoot>
                              </table>
                            </div>
                          </div>

                      </div>

                      <div class="clearfix form-actions">
                          <div class="col-md-offset-3 col-md-9">
                              <button class="btn btn-info" type="submit">
                                  <i class="ace-icon fa fa-check bigger-110"></i> Submit
                                  <input type="hidden" name="exp_data_entry_1a_id" id="exp_data_entry_1a_id" value="{{$base_data->id}}">
                                  <input type="hidden" name="cm_sales_contract_id" id="cm_sales_contract_id" value="{{$base_data->cm_sales_contract_id}}" >
                              </button>

                              &nbsp; &nbsp; &nbsp;
                              <button class="btn" type="reset">
                                  <i class="ace-icon fa fa-undo bigger-110"></i> Reset
                              </button>
                              <input type="hidden" name="salescontractid" id="salesid" >
                          </div>
                      </div>
                </form>

          </div>
                <!-- PAGE CONTENT ENDS -->
    </div>

</div><!-- /.page-content -->



<script type="text/javascript">

  function calculation(){
    var sum_invo_qty = 0;
    $('.total_exp_qty').each(function(i, v){
        var inv=$(this).val();
        sum_invo_qty+=parseInt(inv);
    });
    $("#total_exp_val").val(sum_invo_qty);

    var sum_po_qty = 0;
    $('.po_qty').each(function(i, v){
        var inv=$(this).val();
        sum_po_qty+=parseInt(inv);
    });
    $("#total_po_qty").val(sum_po_qty);

    var sum_inv_qty = 0;
    $('.inv_qty').each(function(i, v){
        var inv=$(this).val();
        sum_inv_qty+=parseInt(inv);
    });
    $("#total_inv_qty").val(sum_inv_qty);

    var sum_rem_qty = 0;
    $('.rem_qty').each(function(i, v){
        var rem=$(this).val();
        sum_rem_qty+=parseInt(rem);
    });
    $("#total_rem_qty").val(sum_rem_qty);

    var sum_unit_value = 0;
    $('.unit_value').each(function(i, v){
        var inv=$(this).val();
        sum_unit_value+=parseFloat(inv);
    });
    $("#total_value").val(sum_unit_value);
    var sum_cnt = 0;
    $('.cnt').each(function(i, v){
        var inv=$(this).val();
        sum_cnt+=parseInt(inv);
    });
    $("#total_cnt").val(sum_cnt);
    var sum_agent_value = 0;
    $('.agent_value').each(function(i, v){
        var inv=$(this).val();
        sum_agent_value+=parseFloat(inv);
    });
    $("#total_agent_val").val(sum_agent_value);
  }
  $(document).ready(function(){
      calculation();

  });

 

 /*
  * Value Calculation
  * -----------------------
  */
  // console.log($('#purchase .purchase_row').length);

  // console.log($('#purchase .purchase_row').parent().html());

  var puchase_rows_amount = $('#purchase .purchase_row').each(function(i,v){
    var that= $(this);
    var inv_val= that.closest('tr').find('.inv_qty').val();
    var poqty= that.closest('tr').find('.po_qty').val();
    var unitprice1= that.closest('tr').find('.unit_price1').val();
    var value= parseFloat(inv_val)*parseFloat(unitprice1);

    that.closest('tr').find('.unit_value').val(value); // Set Value

  });
  


  $('body').on('keyup load', '.inv_qty', function() {

    var that= $(this);
    var inv_val= $(this).val();
    var poqty= that.closest('tr').find('.po_qty').val();
    var unitprice1= that.closest('tr').find('.unit_price1').val();
    var value=inv_val*unitprice1;
    //alert(value);

    that.closest('tr').find('.unit_value').val(value); // Set Value

    // Total Value CAlculation
     var sum_total_val = 0;
     $('.unit_value').each(function(i, v){
         var unit_val=$(this).val();
         sum_total_val+=parseFloat(unit_val);
     });
     $("#total_value").val(sum_total_val); // set Total Value


    });
 /*
  * Agent Value Calculation
  * -----------------------
  */
  $('body').on('keyup load', '.inv_qty, .agent_unit_price', function() {

    var that= $(this);
    var agent_price=that.closest('tr').find('.agent_unit_price').val();
    var poqty= that.closest('tr').find('.po_qty').val();
    var invqty= that.closest('tr').find('.inv_qty').val();
    var value=agent_price*invqty;
    //alert(value);

    that.closest('tr').find('.agent_value').val(value);

  //Total Agent Value calculation
     var sum_agent_t = 0;
     $('.agent_value').each(function(i, v){
         var agentval=$(this).val();
         sum_agent_t+=parseFloat(agentval);
     });
     $("#total_agent_val").val(sum_agent_t); // set Total agent value


    }).change();
 /*
  * Total CNT calculation
  * -----------------------
  */

$('body').on('keyup load', '.cnt', function() {

  var sum_cnt_qty_t = 0;
     $('.cnt').each(function(i, v){
         var cntval=$(this).val();
         sum_cnt_qty_t+=parseInt(cntval);
     });
     $("#total_cnt").val(sum_cnt_qty_t); // set Total CNT
}).change();


  $('body').on('keyup load', '.inv_qty', function() {

    //var that = $(this);

    var sum_invo_qty_t = 0;
     $('.inv_qty').each(function(i, v){
         var inv=$(this).val();
         sum_invo_qty_t+=parseFloat(inv);
     });
     $("#total_inv_qty").val(sum_invo_qty_t); // set Total Inv quantity
  }).change();

  /*
  * Add More hc code
  * -----------------------
  */

   var data = $("#hscode").html();
    $('body').on('click', '.AddBtn_hs', function(){
        $("#hscode").append(data);
    });

    $('body').on('click', '.RemoveBtn_hc', function(){
        $(this).parent().parent().remove();

    });
 /*
  * Add More Port Destination
  * -----------------------
  */

   var data1 = $("#portdestination_ammend").html();
   $('body').on('click', '.AddBtn_port', function(){
        $("#portdestination_ammend").append(data1);
    });

   $('body').on('click', '.RemoveBtn_port', function(){

    $(this).closest('.portdestination').remove();
  });

</script>
@endsection
