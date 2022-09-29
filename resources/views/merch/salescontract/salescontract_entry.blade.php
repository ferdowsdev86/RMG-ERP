@extends('merch.layout')
@section('title', 'Create Sales Contract')
@push('css')
<style>
    input[type=text],
    input[type=number] {
        padding: 10px !important;
    }
    input[type="date"i] {
        padding: 10px !important;

    }
    @media only screen and (max-width: 767px) {

        .modal {
            padding-top: 50px;
        }
    }
    .label_background label::after {

        background: #e9ecef;

    }
    .modal-header {
        position: sticky;
        top: 0;
        background-color: inherit; /* [1] */
        z-index: 1055; /* [2] */
    }

    .modal-footer{
        position: sticky;
        bottom: 0;
        background-color: inherit; /* [1] */
        z-index: 1055; /* [2] */
    }
    .fif-width{
        width: 15%;
        margin-right: 5px;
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
                        <a href="#">Merchandising</a>
                    </li>

                    <li class="active">Sales Contract Entry</li>
                    <li class="top-nav-btn">
                        <a class="btn btn-sm btn-primary" href="{{ url('merch/sales_contract/sales_contract_list') }}"><i class="las la-list"></i></a>
                    </li>
                </ul><!-- /.breadcrumb -->
            </div>

            <div class="panel">
                {{-- <div class="page-header">
                    <h1>Commercial <small><i class="ace-icon fa fa-angle-double-right"></i> Sales Contract Entry  </small></h1>
                </div> --}}

                <div class="panel-body">

                    @include('inc/message')


                    <form class="form-horizontal" role="form" method="post" action=" {{ url('merch/sales_contract/sales_contract_store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">


                            <div class="col-md-4">

                                <div class="form-group has-float-label select-search-group has-required">
                                    {{ Form::select('buyer', $buyer, null, ['placeholder'=>'Select Buyer','id'=> 'buyer','class'=> 'form-control col-xs-10', 'required' => 'required']) }}
                                    <label for="product" >Buyer </label>

                                </div>

                                <div class="form-group has-float-label select-search-group has-required">
                                    {{ Form::select('unit', $unit, null, ['placeholder'=>'Select','id'=>'unit','class'=> 'form-control col-xs-10', 'required' => 'required']) }}
                                    <label for="unit" >Unit </label>

                                </div>

                                <div class="form-group has-float-label select-search-group has-required">
                                    {{ Form::select('contract_no', array('In House'=>'In House', 'Buyer'=>'Buyer'), null, ['placeholder'=>'Select','id'=>'c_number_by','class'=> 'form-control col-xs-10', 'required' => 'required']) }}
                                    <label for="contract_no" >Contract Source: </label>

                                </div>

                                <div class="row" id="lev_info">
                                    
                                </div>


                                <div class="form-group">
                                    <button type="button" class="btn btn-primary btn-sm" id="add_order_button" data-toggle="modal" data-target="#right_modal_lg-group" style="width:100%;border-radius: 5px;">Add Order</button>

                                </div>

                            </div>
                            <div class="col-md-4">

                                <div class="form-group has-float-label has-required label_background">

                                    <input type="text" name="exlc_contract_no"  value="" placeholder="Enter Value" id="exlc_contract_no" class="col-xs-12 form-control" autocomplete="off" required readonly="readonly"/>
                                    <label for="exlc_contract_no" > Export LC / Contract No. </label>
                                </div>


                                <div class="form-group has-float-label has-required">

                                    <input type="text" name="contract_qty"  value="" placeholder="Enter Value" id="contract_qty" class="col-xs-12 form-control" autocomplete="off" required/>
                                    <label for="contract_qty" > Contract Qty: </label>
                                </div>

                                <div class="form-group has-float-label has-required">

                                    <input type="text" name="contract_value"  value="" placeholder="Enter Value" id="contract_value" class="col-xs-12 form-control" autocomplete="off" required/>
                                    <label for="contract_value" > Contract Value: </label>
                                   <!-- <strong id="contract_value_suggestion"></strong> -->
                                </div>

                                <div class="form-group has-float-label">

                                    <input type="date" name="elc_date"  value="" placeholder="yyyy-mm-dd" id="elc_date" class=" form-control datepicker" required/>
                                    <label for="elc_date" > Contract Issue Date: </label>
                                </div>


                            </div>
                            <div class="col-md-4 ">

                                <div class="form-group file-zone ">

                                    <label> Sales Contract Upload </label>
                                    <input type="file" name="upload_sales_contract[]" multiple="multiple" id="upload_sales_contract" data-validation="mime size"
                                        data-validation-allowing="docx, doc, pdf, jpg, png, jpeg"
                                        data-validation-max-size="1M"
                                        data-validation-error-msg-size="You can not upload file larger than 1MB"
                                        data-validation-error-msg-mime="You can only upload docx, doc, pdf, jpeg, jpg or png type file">
                                    <span id="upload_error" class="red"
                                        style="display: none; font-size: 14px;">You
                                        can only upload <strong>docx, doc, pdf, jpeg, jpg or png</strong> type file(
                                        <1 MB).</span>

                                </div>

                                <div class="form-group ">
                                    <label class="form-check-label col-sm-12 control-label no-padding-right pl-0" for="cmpc" >Export Type: </label>

                                    <div class="col-sm-12">
                                        <input type="radio" class="form-check-input" id="lctype" name="lctype" value="ELC" checked> ELC<br/>
                                        <input type="radio" class="form-check-input" name="lctype" value="Contract"> Contract
                                    </div>
                                </div>
                            </div>
                        </div>

                        

                         <div class="row">
                          <div class="col-md-12 table-responsive"  style="margin-top: 20px;">
                            <table  class="table  table-bordered" >
                              <thead id="table_head">

                              </thead>

                              <tbody id="order_list_des">
                              </tbody>
                              <tfoot id="table_foot">

                              </tfoot>
                            </table>
                          </div>
                        </div>



                        <div class="form-group">
                            <button class="btn btn-sm btn-success" type="submit">
                                <i class="fa fa-save"></i> Submit
                            </button>

                            
                        </div>

                    </form>

                </div> <!-- /.end panel body -->


            </div><!-- /.end panel -->
        </div><!-- /.main-content inner -->
    </div> <!-- /.main-content -->

    <!--New Modal Start -->

    <div class="modal right fade" id="right_modal_lg-group" tabindex="-1" role="dialog" aria-labelledby="right_modal_lg-group">
        <div class="modal-dialog modal-lg right-modal-width" role="document" > 
          <div class="modal-content">
            <div class="modal-header">
              <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                  <i class="las la-chevron-left"></i>
              </a>
              <h5 class="modal-title right-modal-title text-center" id="modal-title-right-group">  </h5>
                <div class="form-group has-float-label select-search-group fif-width">
                    <input id="orderSearch" type="text" class="text form-control " placeholder="Search Order">
                    <label for="orderSearch" >Search Order: </label>
                </div>
                &nbsp;
                <div class="form-group has-float-label select-search-group fif-width">
                    <input id="styleSearch" type="text" class="text form-control " placeholder="Search Style">
                    <label for="styleSearch" >Search Style: </label>
                </div>
                <div class="form-group has-float-label select-search-group fif-width">
                    <input id="brandSearch" type="text" class="text form-control " placeholder="Search Brand">
                    <label for="brandSearch" >Search Brand: </label>
                </div>
                <div class="form-group has-float-label select-search-group fif-width">
                    <input id="seasonSearch" type="text" class="text form-control" placeholder="Search Season">
                    <label for="seasonSearch" >Search Season: </label>
                </div>
                <div class="form-group has-float-label select-search-group fif-width">
                    <input id="deliverySearch" type="text" class="text form-control" placeholder="Search Delivery Date">
                    <label for="deliverySearch" >Search Delivery Date: </label>
                </div>
                <div class="form-group has-float-label select-search-group">
                    <button type="button" class="btn btn-primary" id="searchFilter"><i class="fa fa-search"></i></button>
                </div>
            
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="modal-content-result content-result" id="body_result_section">
                  
              </div>
            </div>
            <div class="modal-footer">
              <div class="inner_buttons">
                
                
      
                <button class=" btn btn-sm btn-outline-success confirm-disbursed" id="modal_data" type="submit" tabindex="0">
                 <i class="las la-check"></i> Done
                </button>
                <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"><i class="las la-times"></i> Cancel </a>
               
              </div>
            </div>
          </div>
        </div>
      </div>
    <!--New Modal End -->
@endsection


@push('js')
<script type="text/javascript">

    // #######

    // function check_all() {

    //     console.log('check all')
    //     if($('#checkAll:checked').length == 1){
    //         $('.select_data').prop('checked',true); 
    //     }else{
    //         $('.select_data').prop('checked',false);
    //     }
    // }

    function check_all() {
        var checked =$('#checkAll').prop('checked');
        console.log('hi',checked);
        if(!checked) {
            selectemp = $('#orderListTable tr.add input:checkbox:checked').length;


        } else {
            selectemp = $('#orderListTable tr.add input:checkbox:not(:checked)').length;
        }
        $('#orderListTable tr.add input:checkbox').prop('checked', checked);
    }

    // $("body").on("click", "#AssociateSearch", function(e) {
    //     if(e.keyCode == 13){
    //         var value = $(this).val().toLowerCase();
    //         // $('#AssociateTable tr input:checkbox').prop('checked', false);
    //         $('#AssociateTable tr').removeAttr('class');
    //         $("#AssociateTable #user_info tr").filter(function() {
    //             $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
    //             if($(this).text().toLowerCase().indexOf(value) > -1) {
    //                 $(this).attr('class','add');
    //                 var numberOfChecked = $('#AssociateTable tr.add input:checkbox:checked').length;
    //                 var numberOfCheckBox = $('#AssociateTable tr.add input:checkbox').length;
    //                 if(numberOfChecked == numberOfCheckBox) {
    //                     $('#checkAll').prop('checked', true);
    //                 } else {
    //                     $('#checkAll').prop('checked', false);
    //                 }
    //             }
    //         });
    //     }
    // });

    // function on_check_all_item_checked_check_all(){
    //     var total = $('.select_data').length; //count total checkbox
    //     var total_checked =  $('.select_data:checked').length;//count total checked checkbox
    //     (total == total_checked) ? $('#select_all').prop('checked',true) : $('#select_all').prop('checked',false);
    // }

    // $('#checkAll').click(function(){
    //     var checked =$(this).prop('checked');
    //     console.log('hi');

    //     if(!checked) {
    //         selectemp = $('#orderListTable tr.add input:checkbox:checked').length;
    //         selectemp = totalempcount - selectemp;
    //         totalempcount = 0;
    //     } else {
    //         selectemp = $('#orderListTable tr.add input:checkbox:not(:checked)').length;
    //     }
    //     $('#orderListTable tr.add input:checkbox').prop('checked', checked);
    //     totalempcount = totalempcount+selectemp;
       
    // });

    // $('#checkAll').click(function(){
    //     var checked =$(this).prop('checked');
    //     var selectemp = 0;
    //     if(!checked) {
    //         selectemp = $('#AssociateTable tr.add input:checkbox:checked').length;
    //         selectemp = totalempcount - selectemp;
    //         totalempcount = 0;
    //     } else {
    //         selectemp = $('#AssociateTable tr.add input:checkbox:not(:checked)').length;
    //     }
    //     $('#AssociateTable tr.add input:checkbox').prop('checked', checked);
    //     totalempcount = totalempcount+selectemp;
    //     $('#selectEmp').text(totalempcount);
    // });

    // #########

    $(document).ready(function(){

        /*$("body").on("keyup", "#orderSearch", function(e) {
            if(e.keyCode == 13){
                var value = $(this).val().toLowerCase();
                var value = $.trim(value);
                $('#orderListTable tr').removeAttr('class');
                $("#orderListTable #order_info tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                    // $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                    if($(this).text().toLowerCase().indexOf(value) > -1) {
                        $(this).attr('class','add');
                        var numberOfChecked = $('#orderListTable tr.add input:checkbox:checked').length;
                        var numberOfCheckBox = $('#orderListTable tr.add input:checkbox').length;
                        if(numberOfChecked == numberOfCheckBox) {
                            $('#checkAll').prop('checked', true);
                        } else {
                            $('#checkAll').prop('checked', false);
                        }
                    }
                });
            }
        });*/
        $(document).on('click', '#searchFilter', function(event) {
            event.preventDefault();
            var order = $.trim($('#orderSearch').val().toLowerCase());
            var style = $.trim($('#styleSearch').val().toLowerCase());
            var brand = $.trim($('#brandSearch').val().toLowerCase());
            var season = $.trim($('#seasonSearch').val().toLowerCase());
            var delivery = $.trim($('#deliverySearch').val().toLowerCase());
            
            $('#orderListTable tr').removeAttr('class');
            $("#orderListTable #order_info tr").filter(function() {
                $(this).toggle($(this).find("td:eq(0)").text().toLowerCase().indexOf(order) > -1 && $(this).find("td:eq(1)").text().toLowerCase().indexOf(style) > -1 && $(this).find("td:eq(2)").text().toLowerCase().indexOf(brand) > -1 && $(this).find("td:eq(3)").text().toLowerCase().indexOf(season) > -1 && $(this).find("td:eq(5)").text().toLowerCase().indexOf(delivery) > -1);

                // if($(this).text().toLowerCase().indexOf(orderNo) > -1) {
                //     $(this).attr('class','add');
                //     var numberOfChecked = $('#orderListTable tr.add input:checkbox:checked').length;
                //     var numberOfCheckBox = $('#orderListTable tr.add input:checkbox').length;
                //     if(numberOfChecked == numberOfCheckBox) {
                //         $('#checkAll').prop('checked', true);
                //     } else {
                //         $('#checkAll').prop('checked', false);
                //     }
                // }
                if($(this).find("td:eq(0)").text().toLowerCase().indexOf(order) > -1 && $(this).find("td:eq(1)").text().toLowerCase().indexOf(style) > -1 && $(this).find("td:eq(2)").text().toLowerCase().indexOf(brand) > -1 && $(this).find("td:eq(3)").text().toLowerCase().indexOf(season) > -1 && $(this).find("td:eq(5)").text().toLowerCase().indexOf(delivery) > -1) {
                
                    $(this).attr('class','add');
                    var numberOfChecked = $('#orderListTable tr.add input:checkbox:checked').length;
                    var numberOfCheckBox = $('#orderListTable tr.add input:checkbox').length;
                    if(numberOfChecked == numberOfCheckBox) {
                        $('#checkAll').prop('checked', true);
                    } else {
                        $('#checkAll').prop('checked', false);
                    }
                }
                
            });
        });

        var order_num=0;

        /*
         * Restrict modal open if Contract Source is not selected
         * -----------------------
         */
        $("#add_order_button").on("click", function(e){
            var b_id = $('#buyer').val();
            var selected_option= $("#c_number_by option:selected").text();
            if(selected_option == "Select"){
                alert("Please select Contract Source!");
                e.stopPropagation();
            }
            if(b_id == 68){
                var common_destination= $("#common_destination").val();
                var common_additional_cost= $("#common_additional_cost").val();
                console.log(common_destination,common_additional_cost);
                if(common_destination === "" || common_additional_cost === ""){
                    alert("Destination / Additional Cost Empty!");
                    e.stopPropagation();
                }
                
            }else{
                var common_destination = '';
                var common_cost = 0;
            }

            
        });

        $('#buyer').on("change",function(){
            var buyer = $("#buyer").val();
            $("#lev_info").html("");
            if(buyer == 68){
                lev_info='<div class="col">\
                                        <div class="form-group has-float-label">\
                                            <input type="text" name="common_destination"  value="" placeholder="Enter Destination" id="common_destination" class="col-xs-12 form-control" autocomplete="off"/>\
                                            <label for="common_destination" > Destination: </label>\
                                        </div>\
                                    </div>\
                                    <div class="col">\
                                        <div class="form-group has-float-label">\
                                            <input type="number" step="any" name="common_additional_cost"  value="" placeholder="Enter Common Cost" id="common_additional_cost" class="col-xs-12 form-control" autocomplete="off"/>\
                                            <label for="common_additional_cost" > Additional Cost: </label>\
                                        </div>\
                                    </div>';
            
            $("#lev_info").html(lev_info);
            }
        });

        /*
         * Export LC / Contract No. GENERATE
         * -----------------------
         */

        $("#buyer,#c_number_by, #unit").on("change", function(){

            var buyer = $("#buyer").val();
            
            var unit  = $("#unit").val();

            // Action Element list
            $.ajax({
                url : "{{ url('merch/sales_contract/getcontractlist')}}",
                type: 'get',
                data: {b_id:buyer,unit_id:unit},
                success: function(data)
                {
                    // Set Contract Value


                    // Get Buyer First 3 character
                    var buyerinput = $("#buyer option:selected").text();
                    var buyer      = buyerinput.trim().replace(/ /g,'');
                    var buyerChar  = (buyer.substr(0, 3)).toUpperCase();

                    // Get Unit First 3 character
                    var unitText   = $("#unit option:selected").html();
                    var unit       = unitText.trim().replace(/ /g,'');
                    var unitChar   = (unit.substr(0, 3)).toUpperCase();

                    // Get Contract Number First 3 character
                    var contractText   = $("#c_number_by option:selected").html();
                    var contract       = contractText.trim().replace(/ /g,'');
                    var contractChar   = (contract.substr(0, 3)).toUpperCase();

                    var year=new Date().getFullYear().toString().substr(-2);
                    var exlc_contract = buyerChar.toUpperCase()+'/'+unitChar+'/'+data+'/'+year;

                    if(contractText=='In House'){

                        $("#exlc_contract_no").val(exlc_contract);
                        $("#exlc_contract_no").prop('readonly',true);
                    }
                    else{
                        $("#exlc_contract_no").val("");
                        $("#exlc_contract_no").prop('readonly',false);
                    }
                },
                error: function()
                {
                    alert('failed...');

                }
            });

        });

        /*
         * MODAL ITEM BASED ON BUYER & UNIT
         * -----------------------
         */
        $("#buyer,#unit").on("change",function(){

            $("#body_result_section").html("<span>No Order Found, Please select Buyer and Unit</span>");
            $("#order_list_des").html("");

            var b_id = $('#buyer').val();
            var unit  = $("#unit").val();
            if(b_id == 68){
                var common_destination = $("#common_destination").val();
                var common_cost = $("#common_additional_cost").val();
                console.log(common_destination,common_cost)
            }else{
                var common_destination = '';
                var common_cost = 0;
            }
            if(b_id != '' && unit!=''){
                // Action Element list
                $.ajax({
                    url : "{{ url('merch/sales_contract/getorderlist') }}",
                    type: 'get',
                    data: {buyer_id:b_id,unit_id:unit},
                    success: function(data)
                    {
                        if(data!=""){
                            $("#body_result_section").html(data);
                        }

                    },
                    error: function()
                    {
                        $("#body_result_section").html("<span>No Order, Please select Buyer and Unit</span>");
                    }
                });
            }
            else{
                $("#body_result_section").html("<span>No Order, Please select Buyer and Unit </span>");
                $("#order_list_des").html("");
            }
        });

        /*
         * SHOW DATA AFTER MODAL HIDE
         * -----------------------
         */
        var sgmodal = $("#right_modal_lg-group");
        $("body").on("click", "#modal_data", function(e) {

            order_num=0; //initialize order number
            var data= '';
            var table_head='';
            var table_foot='';
            var sum_qty = 0;
            var sum_value = 0;
            var buyer = $("#buyer").val();
            var contractText   = $("#c_number_by option:selected").html();

            if(buyer == 68){

                var common_destination= $("#common_destination").val();
                var common_additional_cost= $("#common_additional_cost").val();

                table_head='<tr>\
                      <th class="text-center" width="15%">Order Number</th>\
                      <th class="text-center" width="15%">Destination</th>\
                      <th class="text-center" width="15%">FOB</th>\
                      <th class="text-center" width="15%">RFID</th>\
                      <th class="text-center" width="10%">Fob with RFID</th>\
                      <th class="text-center" width="15%">Qty</th>\
                      <th class="text-center" width="15%">Value</th>\
                    <tr>';

                table_foot='<th width="20%" class="text-right" colspan="5"><b>Total :</b></th>\
                            <th >\
                              <input type="text" name="total_qty" readonly="readonly" id="total_qty" style="padding:0 !important; width: 100% !important;">\
                            </th>\
                            <th width="20%">\
                              <input type="text" name="total_value" readonly="readonly" id="total_value" style="padding:0 !important; width: 100% !important;">\
                            </th>';

            }else{

                var common_destination= '';
                var common_additional_cost= 0;

                table_head='<tr>\
                      <th class="text-center" width="10%">Order Number</th>\
                      <th class="text-center" width="10%">FOB</th>\
                      <th class="text-center" width="10%">Qty</th>\
                      <th class="text-center" width="10%">Value</th>\
                    <tr>';

                table_foot='<th width="20%" class="text-right" colspan="2"><b>Total :</b></th>\
                            <th >\
                              <input type="text" name="total_qty" readonly="readonly" id="total_qty">\
                            </th>\
                            <th width="20%">\
                              <input type="text" name="total_value" readonly="readonly" id="total_value">\
                            </th>';
            }
            
            
            $("#table_head").html(table_head);
            $("#table_foot").html(table_foot);

            $('.checkbox-input').each(function(i, v){
                // $("#select_item .modal-body").find('input:checkbox').prop('checked', true);
                if ($(this).is(":checked"))
                {
                    //count number of order
                    order_num++;
                    var id= $(this).val();
                    
                    // console.log($(this).parent().parent().find('tr').html());
                    var item_name= $(this).next().text();
                    var qty= $(this).next().next('.qty').val();
                    var destination = common_destination;
                    var fob= $(this).next().next().next('.fob').val();
                    var rfid= common_additional_cost;
                    var final_fob= (parseFloat(fob) + parseFloat(rfid)).toFixed(4);
                    var order_del_date= $(this).next().next().next().next('.ord_del_date').val();
                    var po_del_date= $(this).next().next().next().next().next('.po_del_date').val();

                    // var cvalue=(qty*fob).toFixed(4);
                    var cvalue=parseFloat(qty*final_fob).toFixed(4);
                    // var cvalue=qty*fob;
                    if(buyer == 68){
                        data+='<tr>\
                            <td class="text-center" width="10%"><input type="hidden" name="order_id[]" value="'+id+'" readonly/>\
                            <input type="hidden" name="order_no[]" id="items[]" placeholder="" value="'+item_name+'" readonly/>'+item_name+'</td>\
                            <td width="10%"><input type="text" name="destination[]" class="destination text-center" placeholder="" value="'+destination+'" style="padding:0 !important; width: 100% !important"/></td>\
                            <td class="text-center" width="10%">'+fob+'</td>\
                            <td width="10%"><input type="number" step="any" name="rfid[]" class="rfid text-center" id="rfid_'+id+'" data-rfid="'+id+'" data-fob="'+fob+'" data-qty="'+qty+'" value="'+rfid+'" style="padding:0 !important; width: 100% !important"/></td>\
                            <td width="10%"><input type="text" class="final_fob text-center" name="fob[]"  id="final_fob_'+id+'" value="'+final_fob+'"  readonly style="padding:0 !important; width: 100% !important; border: none !important;"/></td>\
                            <input style="" type="hidden" name="order_delivery_date[]" class="order_delivery_date datepicker text-center" placeholder="yyyy-mm-dd" value="'+order_del_date+'"  readonly/></td>\
                            <td class="text-center" width="10%"><input type="hidden" name="qty[]" class="qty" placeholder="" value="'+qty+'"  readonly/>'+qty+'</td>\
                            <td width="10%">\
                            <input type="text" name="order_value[]" class="order_value text-center" value="'+cvalue+'" id="final_value_'+id+'"  readonly style="padding:0 !important; width: 100% !important; border: none !important;"/></td>\
                            </tr>';

                    }else{
                        data+='<tr>\
                            <td class="text-center" width="20%"><input type="hidden" name="order_id[]" class="text-center" value="'+id+'" readonly/>\
                            <input type="hidden" name="order_no[]" id="items[]" placeholder="" class="text-center" value="'+item_name+'" readonly/>'+item_name+'</td>\
                            <td class="text-center" width="20%"><input type="hidden" class="text-center" name="fob[]"  placeholder="" value="'+fob+'"  readonly/>'+fob+'</td>\
                            <input style="" type="hidden" name="order_delivery_date[]" class="order_delivery_date datepicker text-center" placeholder="yyyy-mm-dd" value="'+order_del_date+'"  readonly/></td>\
                            <td class="text-center" width="20%"><input type="hidden" name="qty[]" class="qty text-center" placeholder="" value="'+qty+'"  readonly/>'+qty+'</td>\
                            <td class="text-center" width="20%">\
                            <input type="hidden" name="order_value[]" class="order_value text-center" value="'+cvalue+'"  readonly/>'+cvalue+'</td>\
                            </tr>';

                    }
                    




                    // Calculate Total Quantity & Value

                    sum_qty += parseInt(qty);
                    sum_value += parseFloat(cvalue);
                }
            });

            

            // Set Values
            $("#order_list_des").html(data);
            $("#total_qty").val(sum_qty);
            
            sum_value = parseFloat(sum_value).toFixed(4);
            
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

                var suggestion_string= "- 5% ="+decreased_value+"; + 5% ="+increased_value;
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
        $(document).on("keyup blur", ".rfid", function(e) {
            var sum_value = 0;
            var current_rfid= $(this).val();
            var order_id= $(this).data('rfid');
            var fob= $(this).data('fob');
            var qty= $(this).data('qty');
            var final_fob = (parseFloat(fob) + parseFloat(current_rfid)).toFixed(4);
            var final_value = parseFloat(qty*final_fob).toFixed(4);
            $("#final_fob_"+order_id).val(final_fob);
            $("#final_value_"+order_id).val(final_value);

            $(".order_value").each(function(){
                sum_value += parseFloat($(this).val());
            });
            $("#contract_value").val(sum_value);
            $("#total_value").val(sum_value);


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
            var sumValue= parseFloat($("#total_value").val()).toFixed(4);
            var contractText   = $("#c_number_by option:selected").html();
            //alert(contract_qty);
            if(contractText == "Buyer"){
                calculateNewFOB(contract_value, contractText);
                // calculateNewValue(contract_value);
            }

            // if(sumValue!=""){
            //   checkValue(contract_value,sumValue);
            // }

        });

        //calculate new FOB
        function calculateNewFOB(contract_value, contractText){
            var old_total_value= parseFloat($("#total_value").val()).toFixed(4);
            var new_total_value= contract_value;

            var value_difference= (new_total_value - old_total_value);
            var extra_value=  parseFloat(value_difference / order_num).toFixed(4);

            $("#order_list_des").find(".qty").each(function(){
                var qty= parseFloat($(this).val()).toFixed(4);
                var old_fob= parseFloat($(this).parent().next().find('.fob').val()).toFixed(4);

                var old_value= parseFloat($(this).parent().next().next().next().find('.order_value').val()).toFixed(4);
                var test= old_value+extra_value;
                var new_value= parseFloat(parseFloat(old_value)+parseFloat(extra_value)).toFixed(4);

                var new_fob= parseFloat(new_value / qty).toFixed(4);


                $(this).parent().next().next().find('.new_fob').val(new_fob);
                $(this).parent().next().next().next().next().find('.new_order_value').val(new_value);
                $("#new_total_value").val(contract_value);
            });

            if(contractText == "Buyer"){
                var increased_value= parseFloat(parseFloat(old_total_value) + parseFloat(getPercentage(old_total_value, 5))).toFixed(4);

                var decreased_value= parseFloat(parseFloat(old_total_value) - parseFloat(getPercentage(old_total_value, 5))).toFixed(4);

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
            //console.log(date_array.length);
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
@endpush