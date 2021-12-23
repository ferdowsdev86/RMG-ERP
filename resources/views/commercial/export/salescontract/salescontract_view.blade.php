@extends('commercial.index')
@push('css')
<style>
    input[type=text], input[type=number] {
    padding: 4px !important;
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
                <li class="active">Sales Contract View</li>
            </ul><!-- /.breadcrumb -->
        </div>

          <div class="page-content">
            <?php $url = explode('/',Request::url()); ?>

            @include('inc/message')
            <br><br><br>
            <form class="form-horizontal" role="form" method="post" action=" {{ url('commercial/export/sales_contract/sales_contract_update') }}" enctype="multipart/form-data">
              {{ csrf_field() }}
                      <div class="row">
                              <div class="col-md-6 ">

                                  <div class="form-group">
                                      <label class="col-sm-3 control-label no-padding-right" for="buyer" >Buyer </label>
                                      <div class="col-sm-6">
                                       <input type="text" name="buyer" id="buyer" placeholder="Enter" class=" form-control" value="{{$buyer->b_name}}" readonly=/>
                                      </div>
                                  </div>
                                  <div class="form-group">
                                      <label class="col-sm-3 control-label no-padding-right" for="unit" >Unit</label>
                                      <div class="col-sm-6">
                                       <input type="text" name="unit" id="unit" placeholder="Enter" class=" form-control" value="{{$unit->hr_unit_name}}" readonly=/>
                                      </div>
                                  </div>
                                  <div class="form-group">
                                      <label class="col-sm-3 control-label no-padding-right" for="export_type" >Export Type </label>
                                      <div class="col-sm-6">
                                       <input type="text" name="export_type" id="export_type" placeholder="Enter" class=" form-control" value="{{$sales->lc_contract_type}}" readonly=/>
                                      </div>
                                  </div>
                                  <div class="form-group">
                                      <label class="col-sm-3 control-label no-padding-right" for="exp_date" >Exp Date: </label>
                                      <div class="col-sm-6">
                                       <input type="text" name="exp_date" id="exp_date" placeholder="Enter" class=" form-control datepicker" value="{{$exdate}}" readonly=/>
                                      </div>
                                  </div>

                              </div>
                              <div class="col-md-6">

                                  <div class="form-group">
                                      <label class="col-sm-5 control-label no-padding-right" for="exlc_contract_no" >Export LC / Contract No.</label>
                                      <div class="col-sm-6">
                                       <input type="text" name="exlc_contract_no"  value="{{$sales->lc_contract_no}}" placeholder="Enter" id="exlc_contract_no" class=" form-control" readonly="readonly" data-validation ="required" value="{{$sales->lc_contract_no}}" />
                                      </div>
                                  </div>
                                  <div class="form-group ">
                                      <label class="col-sm-5 control-label no-padding-right" for="contract_qty" >Contract Qty</label>
                                       <div class="col-sm-6">
                                         <input type="text" name="contract_qty" id="contract_qty" placeholder="Enter" class=" form-control"  data-validation ="required" value="{{$contractqty}}" readonly />
                                      </div>
                                  </div>
                                  <div class="form-group ">
                                      <label class="col-sm-5 control-label no-padding-right" for="contract_value" >Contract Value</label>
                                       <div class="col-sm-6">
                                         <input type="text" name="contract_value" id="contract_value"  placeholder="Enter" class="contract_value form-control"  data-validation ="required" value="{{$contractval}}" readonly="" />
                                         
                                      </div>
                                  </div>

                                  <div class="form-group">
                                      <label class="col-sm-5 control-label no-padding-right" for="elc_date" >ELC Date: </label>
                                      <div class="col-sm-6">
                                       <input type="text" name="elc_date" id="elc_date" placeholder="Enter" class=" form-control datepicker" value="{{$elcdate}}" readonly=/>
                                      </div>
                                  </div>
                              </div>
                              
                      </div>
                      
                <div class="row" style="margin-top: 50px;">
                  <div class="col-md-7 form-horizontal">
                      <div class="tabbable">
                        <ul class="nav nav-tabs">
                            <li class="active">
                                <a data-toggle="tab" href="#amendment" aria-expanded="true">Amendment</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <!-- Amendment -->
                            <div id="amendment" class="tab-pane fade in active">
                                  <!-- Amendment -->
                              <table  class="table table-responsive table-bordered"  style="table-layout: fixed;">
                                  <thead>
                                    <tr>
                                      <th>Amendment No.</th>
                                      <th width="23%">Amendment Date</th>
                                      <th width="23%">Expiry Date</th>
                                      <th>ELC Amount</th>
                                      <th>Total Amount</th>
                                    <tr>
                                  </thead>

                                  <tbody id="add_amend">
                                      <?php $amend_data=''; $total_amount=0;?>
                                      @foreach($amendList as $eachAmend)
                                        <?php $total_amount+= $eachAmend->contract_value;?>
                                        <tr>
                                          <td>{{$eachAmend->amend_no}}</td>
                                          <td>{{$eachAmend->elc_amend_date}}</td>
                                          <td>{{$eachAmend->expire_date}}</td>
                                          <td>{{$eachAmend->contract_value}}</td>
                                          <td>{{$total_amount}}</td>
                                        </tr>
                                      @endforeach
                                  </tbody>

                              </table>

                            </div>

                        
                        </div>
                      </div>
                  </div>

                  <div class="col-md-5">
                    <div class="" style="margin-top: 35px;">
                      <table  class="table table-responsive table-bordered"   style="table-layout: fixed;">
                          <thead>
                            <tr>
                              <th width="20%">Amendment Number</th>
                              <th width="20%">Order Number</th>
                              <th width="20%">Qty</th>
                              <th width="20%">Agent FOB</th>
                              <th width="20%">Value</th>
                            <tr>
                          </thead>

                          <tbody id="order_list_des">
                            <?php $sum_qty=0; $sum_value=0;?>
                            @foreach($sales_order as $value)
                                 <?php 
                                 $cvalue=$value->order_qty*$value->agent_fob;
                                 $sum_qty += $value->order_qty;
                                 $sum_value += $cvalue;
                                  ?>
                                <tr>
                                 <td>{{$value->amend_no}}</td>
                                 <td><input type="hidden" class="form-control" name="order_id[]" value="{{$value->id}}" readonly/>
                                 <input type="text" class="form-control" name="order_no[]" id="items[]" placeholder="" value="{{$value->order_code}}" readonly/></td>
                                 <td><input type="text" class="form-control qty" name="qty[]" placeholder="" value="{{$value->order_qty}}"  readonly/></td>
                                 <td><input type="text" class="form-control" name="fob[]"  placeholder="" value="{{$value->agent_fob}}"  readonly/></td>
                                 <td>
                                 <input type="text" class="form-control order_value" name="order_value[]" value="{{$cvalue}}"  readonly/></td>
                              </tr>
                            @endforeach

                          </tbody>
                          <tfoot>
                            <th width="20%" align="right"><b>Total :</b></th>
                            <th colspan="3" >
                              <input type="text" name="total_qty" readonly="readonly" id="total_qty" class="col-sm-6" value="{{$sum_qty}}">
                            </th>

                            <th width="20%">
                              <input type="text" name="total_value" readonly="readonly" id="total_value" class="form-control" value="{{$sum_value}}">
                            </th>
                          </tfoot>
                      </table>
                    </div>
                  </div>
                    

                </div>
                     

                      
            </form>

          </div>
                <!-- PAGE CONTENT ENDS -->
    </div>

</div><!-- /.page-content -->


<script type="text/javascript">
  $(document).ready(function(){

    var order_num=0;

    function makeReadOnly(){
      var selected_option= $("#c_number_by option:selected").text();
      if(selected_option == "In House"){
        $("#contract_value").prop("readonly", "readonly");
      }
      else{
        var value= parseFloat($("#contract_value").val());
        var five_percent= parseFloat((value*5)/100);
        var suggestion_string= "+ 5% ="+(parseFloat(value+five_percent).toFixed(2))+"; - 5% ="+(parseFloat(value-five_percent).toFixed(2));
        $("#contract_value_suggestion").text(suggestion_string);
      }
      var count=0;
      $("#order_list_des").find('.edit_rows').each(function(){
        count++;
      });
      order_num=count;
    }
    //make readonly or show suggestion on load
    makeReadOnly();

     /*
      * Restrict modal open if Contract Source is not selected
      * -----------------------
      */
    $("#add_order_button").on("click", function(e){
        var selected_option= $("#c_number_by option:selected").text();
        if(selected_option == "Select"){
            alert("Please select Contract Source!");
            e.stopPropagation();
        }
    });
 /*
  * SHOW DATA AFTER MODAL HIDE
  * -----------------------
  */
    var sgmodal = $("#select_item");
    $("body").on("click", "#modal_data", function(e) {

        order_num=0; //initialize order number
        var data= '';
        var table_head='';
        var table_foot='';
        var sum_qty = 0;
        var sum_value = 0;
        var contractText   = $("#c_number_by option:selected").html();

        if(contractText == "In House"){
            table_head='<tr>\
                          <th width="20%">Order Number</th>\
                          <th width="20%">Qty</th>\
                          <th width="20%">FOB</th>\
                          <th width="20%">Value</th>\
                        <tr>';

            table_foot='<th width="20%" align="right"><b>Total :</b></th>\
                                <th colspan="2" >\
                                  <input type="text" name="total_qty" readonly="readonly" id="total_qty">\
                                </th>\
                                <th width="20%">\
                                  <input type="text" name="total_value" readonly="readonly" id="total_value">\
                                </th>';
        }
        else{
            table_head= '<tr>\
                          <th width="10%">Order Number</th>\
                          <th width="10%">Qty</th>\
                          <th width="10%">FOB</th>\
                          <th width="10%">New FOB</th>\
                          <th width="10%">Value</th>\
                          <th width="10%">New Value</th>\
                          <th width="20%">Order Delivery Date</th>\
                          <th width="20%">PO Delivery Date</th>\
                        <tr>';

            table_foot='<th width="10%" align="right"><b>Total :</b></th>\
                                <th width="10%" colspan="3" >\
                                  <input type="text" name="total_qty" readonly="readonly" id="total_qty">\
                                </th>\
                                <th width="10%">\
                                  <input type="text" name="total_value" readonly="readonly" id="total_value">\
                                </th>\
                                <th width="10%" colspan="3">\
                                  <input type="text" name="new_total_value" readonly="readonly" id="new_total_value">\
                                </th>';
        }

        var existing_orders= [];

        $("#order_list_des").find(".edit_rows").each(function(){
            existing_orders.push(parseInt($(this).attr('id')));

        });
        console.log(existing_orders);

        $("#table_head").html(table_head);
        $("#table_foot").html(table_foot);

        $('.checkbox-input').each(function(i, v){
                // $("#select_item .modal-body").find('input:checkbox').prop('checked', true);


              if ($(this).is(":checked"))
            {
                //count number of order
                order_num++;
                var id= $(this).val();
               // console.log(id);
                var item_name= $(this).next().text();
                var qty= $(this).next().next('.qty').val();
                var fob= $(this).next().next().next('.fob').val();
                var order_del_date= $(this).next().next().next().next('.ord_del_date').val();
                var po_del_date= $(this).next().next().next().next().next('.po_del_date').val();

                var cvalue=(qty*fob).toFixed(2);

                if(jQuery.inArray(id, existing_orders) !== -1){
                  data+= $("#order_list_des").find("#"+id)[0].outerHTML;
                }
                else{
                  if(contractText == "In House"){
                      data+='<tr class="edit_rows" id="'+id+'">\
                         <td width="20%"><input type="hidden" name="order_id[]" value="'+id+'" readonly/>\
                         <input type="text" name="order_no[]" id="items[]" placeholder="" value="'+item_name+'" readonly/></td>\
                         <td width="20%"><input type="text" name="qty[]" class="qty" placeholder="" value="'+qty+'"  readonly/></td>\
                         <td width="20%"><input type="text" name="fob[]"  placeholder="" value="'+fob+'"  readonly/></td>\
                         <td width="20%">\
                         <input type="text" name="order_value[]" class="order_value" value="'+cvalue+'"  readonly/></td>\
                        </tr>';
                  }
                  else{
                      data+='<tr class="edit_rows" id="'+id+'">\
                         <td width="10%"><input style="width:56px" type="hidden" name="order_id[]" value="'+id+'" readonly/>\
                         <input style="width:50px" type="text" name="order_no[]" id="items[]" placeholder="" value="'+item_name+'" readonly/></td>\
                         <td width="10%"><input style="" type="text" name="qty[]" class="qty" placeholder="" value="'+qty+'"  readonly/></td>\
                         <td width="10%">\
                         <input style="width:50px" type="text" class="fob" name="fob[]"  placeholder="" value="'+fob+'"  readonly/></td>\
                         <td width="10%">\
                         <input style="width:50px" type="text" class="new_fob" name="new_fob[]"  placeholder="" value=""  readonly/></td>\
                         <td width="10%">\
                         <input style="" type="text" name="order_value[]" class="order_value" value="'+cvalue+'"  readonly/></td>\
                         <td width="10%">\
                         <input style="" type="text" name="new_order_value[]" class="new_order_value" value=""  readonly/></td>\
                         <td width="20%">\
                         <input style="" type="text" name="order_delivery_date[]" class="order_delivery_date datepicker" placeholder="yyyy-mm-dd" value="'+order_del_date+'"  readonly/></td>\
                         <td width="20%">\
                         <input style="" type="text" name="po_delivery_date[]" class="po_delivery_date datepicker" placeholder="yyyy-mm-dd" value="'+po_del_date+'"  readonly/></td>\
                        </tr>';
                  }
                }

              // Calculate Total Quantity & Value

                sum_qty += parseInt(qty);
                sum_value += parseFloat(cvalue);
            }
          });

        // Set Values
        $("#order_list_des").html(data);
        $("#total_qty").val(sum_qty);
        $("#total_value").val(sum_value);

        if(contractText == "In House"){
            $("#contract_qty").val(sum_qty);
            $("#contract_value").val(sum_value);
            $("#contract_value_suggestion").text("");
        }
        else{
            $("#contract_qty").val(sum_qty);
            $("#contract_value").val(sum_value);

            var increased_value= sum_value + getPercentage(sum_value, 5);
            var decreased_value= sum_value - getPercentage(sum_value, 5);
            calculateNewFOB(sum_value, "Buyer");

            var suggestion_string= "+ 5% ="+decreased_value+"; - 5% ="+increased_value;
            $("#contract_value_suggestion").text(suggestion_string);
        }




        var expire_date = new Date(getExpireDate());
        // var currentDate = new Date();
        var dateLimit = new Date(Date.parse(new Date(expire_date.getFullYear(), expire_date.getMonth(), expire_date.getDate() + 15)));

        $("#exp_date").val(getFormattedDate(dateLimit));

        sgmodal.modal('hide');

        // Checking for Contract Qty and Contract Value
        var contract_qty= $("#contract_qty").val();
        var contract_value= $("#contract_value").val();
        checkQuantity(contract_qty,sum_qty);
        checkValue(contract_value,sum_value);
    });


    function getFormattedDate(date) {
        var year = date.getFullYear();
        var month = (1 + date.getMonth()).toString();
        month = month.length > 1 ? month : '0' + month;

        var day = date.getDate().toString();
        day = day.length > 1 ? day : '0' + day;

        return year + '-' +month + '-' + day;
    }


    //calculate percentage
    function getPercentage(value, percent){
        return ((value*percent)/100);
    }

    $("#contract_qty").on("keyup", function() {
        var contractQty= $("#contract_qty").val();
        var sumQty= $("#total_qty").val();

        //alert(contract_qty);
        if(sumQty!=""){
          checkQuantity(contractQty,sumQty);
        }

    });
    $("#contract_value").on("change", function() {

        var contract_value= $("#contract_value").val();
        var sumValue= $("#total_value").val();
        var contractText   = $("#c_number_by option:selected").html();

        calculateNewFOB(contract_value, contractText);
    });

    //calculate new FOB
    function calculateNewFOB(contract_value, contractText){
        var old_total_value= parseFloat($("#total_value").val()).toFixed(2);
        var new_total_value= contract_value;

        var value_difference= (new_total_value - old_total_value);
        var extra_value=  parseFloat(value_difference / order_num).toFixed(2);

        $("#order_list_des").find(".qty").each(function(){
            var qty= parseFloat($(this).val()).toFixed(2);
            var old_fob= parseFloat($(this).parent().next().find('.fob').val()).toFixed(2);

            var old_value= parseFloat($(this).parent().next().next().next().find('.order_value').val()).toFixed(2);
            var test= old_value+extra_value;
            var new_value= parseFloat(parseFloat(old_value)+parseFloat(extra_value)).toFixed(2);

            var new_fob= parseFloat(new_value / qty).toFixed(2);

          console.log(new_fob);
          //console.log(sumValue);
          //console.log(contractText);



            $(this).parent().next().next().find('.new_fob').val(new_fob);
            $(this).parent().next().next().next().next().find('.new_order_value').val(new_value);
            $("#new_total_value").val(contract_value);
        });

        if(contractText == "Buyer"){
            var increased_value= parseFloat(parseFloat(old_total_value) + parseFloat(getPercentage(old_total_value, 5))).toFixed(2);

            var decreased_value= parseFloat(parseFloat(old_total_value) - parseFloat(getPercentage(old_total_value, 5))).toFixed(2);

            checkValueWhenBuyer(contract_value, increased_value, decreased_value, old_total_value);
        }
        else{
            checkValue(contract_value,old_total_value);
        }

    }

    //expire date calculation
    function getExpireDate(){
        var date_array= [];
        $("#order_list_des").find('.po_delivery_date').each(function(){
            if($(this).val() != ""){
                date_array.push($(this).val());
            }
        });
        //if no po delivery date, then find order delivery date

        if(date_array.length==0){
            date_array= [];
            $("#order_list_des").find('.order_delivery_date').each(function(){
                if($(this).val() != null){
                    date_array.push($(this).val());
                }
            });
        }
        if(date_array.length>0){
            date_array.sort();
            date_array.reverse();
            return date_array[0];
        }
        else
            return null;
    }

    function checkQuantity(contract_qty,sum_qty){
       if(contract_qty>sum_qty){
        alert('Contract quantity is Greater than Order Quantity');
      }

    }

    function checkValue(contract_value,sum_value){
       if(contract_value>sum_value){
        alert('Contract Value is Greater than Order Value');

      }
    }

    //check contract value when source is buyer
    function checkValueWhenBuyer(contract_value,increased_value,decreased_value,old_total_value){

        var msg= 'Contract value will be between '+decreased_value+' and '+increased_value;
        contract_value= parseFloat(contract_value);
        increased_value= parseFloat(increased_value);
        decreased_value= parseFloat(decreased_value);
        old_total_value= parseFloat(old_total_value);

        if(contract_value>increased_value){
            alert(msg);
            $("#contract_value").val(old_total_value);
            calculateNewFOB(old_total_value, "Buyer");
        }
        if(contract_value<decreased_value){
            alert(msg);
            $("#contract_value").val(old_total_value);
            calculateNewFOB(old_total_value, "Buyer");
        }
    }
});

</script>
@endsection
