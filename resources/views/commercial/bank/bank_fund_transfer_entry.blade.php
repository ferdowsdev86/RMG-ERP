@extends('commercial.layout')
@section('title', 'Export L/C Entry')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Commercial</a>
                </li>
                <li>
                    <a href="#">Bank</a>
                </li>
                <li class="active">Fund Transfer Entry Screen (Internal Mechanism)</li>
            </ul><!-- /.breadcrumb -->
        </div>
        {{-- page content --}}
        <div class="page-content">
            <div class="page-header">
                <h1>Commercial <small><i class="ace-icon fa fa-angle-double-right"></i>Fund Transfer Entry Screen (Internal Mechanism)</small></h1>
            </div>
            @include('inc/message')
            <div class="custom-error">

            </div>

          {{--   <div class="row">
              <div class="col-sm-6"><div class="panel panel-info" style="margin-left: 11px;"><div class="panel-body">
                                 <h4>From</h4>
                               </div></div></div>
              <div class="col-sm-6"><div class="panel panel-info" style="margin-right: 11px;"><div class="panel-body">
                                 <h4>To</h4>
                               </div></div></div>
            </div> --}}
            {{-- <div class="space-10"> </div> --}}
            {{Form::open(["url"=>"commercial/bank/save_entry", "class"=>"form-horizontal col-xs-12"])}}
            <div class="row">
                <div class="col-sm-6">
                  <div class="panel panel-default" style="height:600px;">
                    <div class="panel-body">
                      <div class="panel panel-info"><div class="panel-body" style="height:40px; padding:0px;">
                                 <h4 class="align-center">From</h4>
                               </div></div>

                      <div calss="form-group">
                          <label class="col-sm-4 control-label no-padding-right align-left  " for="from_file_no_id"  >File No. <span style="color: red">&#42;</span> </label>
                          <div class="col-sm-6" style="margin-bottom: 20px;">
                           <select id="from_file_no_id" name="from_file_no_id" class="col-xs-12" {{-- onchange="focus('#from_account_type')" --}}>
                              <option value="-1">Select File No.</option>
                              @foreach($file_list as $fl)
                                <option value="{{$fl->id}}" >{{$fl->file_no}}</option>
                              @endforeach
                           </select>
                          </div>
                      </div>

                      <div calss="form-group">
                              <label class="col-sm-4 control-label no-padding-right align-left" for="buyer_id">Buyer {{-- <span style="color: red">&#42;</span> --}} </label>
                              <div class="col-sm-6" style="margin-bottom: 20px;">
                                   <input type="text" name="buyer_id" id="buyer_id" class="col-xs-12 form-control" readonly="readonly"  />
                                   <input type="hidden" name="buyer_id_hidden" id="buyer_id_hidden" value = "" />
                              </div>
                      </div>

                      <div calss="form-group">
                              <label class="col-sm-4 control-label no-padding-right align-left" for="bank_name" >Bank{{-- <span style="color: red">&#42;</span> --}} </label>
                              <div class="col-sm-6" style="margin-bottom: 20px;">
                                   <input type="text" name="bank_name" id="bank_name" class="col-xs-12 form-control" value ="" placeholder="" readonly="readonly"  />
                                   <input type="hidden" name="bank_id_hidden" id="bank_id_hidden" value = "" />
                              </div>
                      </div>

                      <div calss="form-group">
                          <label class="col-sm-4 control-label no-padding-right align-left" for="from_account_type"> Account Type <span style="color: red">&#42;</span> </label>
                          <div class="col-sm-6" style="margin-bottom: 20px;">
                           <select id="from_account_type" name="from_account_type" class="col-xs-12 form-control from_account_type" data-validation="required">
                              <option value="-1">Select Account Type</option>
                              @foreach($acc_type as $acc)
                                  <option value="{{$acc->id}}">{{$acc->acc_type_name}}</option>
                              @endforeach

                           </select>
                          </div>
                      </div>

                      <div calss="form-group">
                              <label class="col-sm-4 control-label no-padding-right align-left" for="date_entry" >Date{{-- <span style="color: red">&#42;</span> --}} </label>
                              <div class="col-sm-6" style="margin-bottom: 20px;">
                                   <input type="text" name="date_entry" id="date_entry" class="col-xs-12 form-control datepicker" data-validation="required" placeholder="yyyy-mm-dd"  />
                              </div>
                      </div>

                      <div calss="form-group">
                              <label class="col-sm-4 control-label no-padding-right align-left" for="naration" >Naration{{-- <span style="color: red">&#42;</span> --}} </label>
                              <div class="col-sm-6" style="margin-bottom: 20px;">
                                   <input type="text" name="naration" id="naration" class="col-xs-12 form-control" data-validation="required"  />
                              </div>
                      </div>

                      <div calss="form-group">
                              <label class="col-sm-4 control-label no-padding-right align-left" for="amount" >Amount<span style="color: red">&#42;</span> </label>
                              <div class="col-sm-4" >
                                     <input type="float" name="amount" id="amount" value="0"  class="col-xs-12 form-control" style="padding-right: 0px; font-size: 12px;"{{-- onchange="return confirm('Want to transfer to another account?')" --}}  />
                              </div>
                              <div class="col-sm-2" style="margin-bottom: 20px; padding-left: 0px;">
                                   <select class="col-xs-12" id="currency" name="currency" >
                                       <option value="USD"><font size="10px"> USD $ </font></option>
                                       <option value="EUR"><font size="10px"> EUR € </font></option>
                                       <option value="GBP"><font size="10px"> GBP £ </font></option>
                                       <option value="TK"><font size="10px"> TK ৳ </font> </option>
                                   </select>
                              </div>
                      </div>
                      <div calss="form-group">
                              <label class="col-sm-4 control-label no-padding-right align-left" for="from_balance" >Balance{{-- <span style="color: red">&#42;</span> --}} </label>
                              <div class="col-sm-6" style="margin-bottom: 20px;">
                                   <input type="text" name="from_balance" id="from_balance" value="" class="col-xs-12 form-control" readonly="readonly"  />
                                   <input type="hidden" name="from_balance_hidden" id="from_balance_hidden" />
                              </div>
                      </div>

                      <div calss="form-group">
                          <label class="col-sm-4 control-label no-padding-right align-left" for="agent"> Agent <span style="color: red">&#42;</span> </label>
                          <div class="col-sm-6" style="margin-bottom: 20px;">
                           <select id="agent" name="agent" class="col-xs-12" data-validation="required">
                              <option value="-1">Select Agent</option>
                              @foreach($agent_list as $ag)
                                <option value="{{$ag->id}}">{{$ag->agent_name}}</option>
                              @endforeach
                           </select>
                          </div>
                      </div>

                      <div calss="form-group">
                              <label class="col-sm-4 control-label no-padding-right align-left" for="exchange_rate" >Exchange Rate{{-- <span style="color: red">&#42;</span> --}} </label>
                              <div class="col-sm-6" style="margin-bottom: 20px;">
                                <input type="text" name="exchange_rate" id="exchange_rate" class="col-xs-12 form-control" placeholder="Enter" data-validation="required length custom" data-validation-length="1-45" data-validation-regexp="^([,-./;:_()%$&a-z A-Z0-9]+)$"/>
                              </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-sm-6">
                  <div class="panel panel-default" style="height:600px;">
                   <div class="panel-body">
                       <div class="panel panel-info"><div class="panel-body" style="height:40px; padding:0px;">
                                 <div class="row no-padding no-margin">

                                  <label class="pull-left">
                                    <input id="transfer_or_not" name="transfer_or_not" type="checkbox" style="margin-top: 8px; height: 18px; width: 18px;" value="1" />
                                  </label>
                                    <h4 class="align-center">To</h4>

                                 </div>
                               </div></div>
                    <div class="row no-margin no-padding to_section" id="to_section">
                    <div calss="form-group">
                        <label class="col-sm-4 control-label no-padding-right align-left  " for="to_file_no_id"  >File No. {{-- <span style="color: red">&#42;</span> --}} </label>
                        <div class="col-sm-6" style="margin-bottom: 20px;">
                         <select id="to_file_no_id" name="to_file_no_id" class="col-xs-12">
                            <option value="-1">Select File No.</option>
                            @foreach($file_list as $fl)
                              <option value="{{$fl->id}}" >{{$fl->file_no}}</option>
                            @endforeach
                         </select>
                        </div>
                    </div>

                    <div calss="form-group">
                            <label class="col-sm-4 control-label no-padding-right align-left" for="read_buyer" >Buyer{{-- <span style="color: red">&#42;</span> --}} </label>
                            <div class="col-sm-6" style="margin-bottom: 20px;">
                                 <input type="text" name="read_buyer" id="read_buyer" value="" class="col-xs-12 form-control" readonly="readonly"  />
                            </div>
                    </div>

                    <div calss="form-group">
                        <label class="col-sm-4 control-label no-padding-right align-left" for="to_account_type"> Account Type {{-- <span style="color: red">&#42;</span> --}} </label>
                        <div class="col-sm-6" style="margin-bottom: 20px;">
                         <select id="to_account_type" name="to_account_type" class="col-xs-12" >
                            <option value="-1">Select Account Type</option>
                            @foreach($acc_type as $acc)
                                <option value="{{$acc->id}}">{{$acc->acc_type_name}}</option>
                            @endforeach
                         </select>
                        </div>
                    </div>

                    <div calss="form-group">
                            <label class="col-sm-4 control-label no-padding-right align-left" for="pre_to_balance" >Pre. Balance{{-- <span style="color: red">&#42;</span> --}} </label>
                            <div class="col-sm-6" style="margin-bottom: 20px;">
                                 <input type="text" name="pre_to_balance" id="pre_to_balance" value="" class="col-xs-12 form-control" readonly="readonly"  />
                            </div>
                    </div>

                    <div calss="form-group">
                            <label class="col-sm-4 control-label no-padding-right align-left" for="to_balance" >Balance{{-- <span style="color: red">&#42;</span> --}} </label>
                            <div class="col-sm-6" style="margin-bottom: 20px;">
                                 <input type="text" name="to_balance" id="to_balance" value="" class="col-xs-12 form-control" readonly="readonly"  />
                            </div>
                    </div>
                    </div>
                   </div>
                  </div>
                  {{-- <div class="form-group">
                     <button class="btn btn-info btn-sm pull-right" style="margin-right: 85%;" type="submit"> Save </button>
                  </div> --}}
                </div>

             </div> {{-- End Form Row --}}
             {{-- <div class="row">
                    <div class="col-sm-11">
                        <button class="btn btn-info btn-sm pull-right" style="margin-right: 40%;" type="submit"> Save </button>
                    </div>

             </div> --}}
             <div class="panel panel-info"><div class="panel-body" style="padding:4px; height:54px;">
                  <div class="form-group align-center">
                     <input type="hidden" name="transfer_or_not_status" id="transfer_or_not_status"  >
                     <button class="btn btn-info btn-lg btn-round align-center" type="submit" style="width:100px;"> Save </button>
                  </div>
             </div></div>

           </form>


        </div>
<script type="text/javascript">
    $(window).load(function() {
        //on load the to section is disabled
        $("#to_section *").prop('disabled',true);
        $("#transfer_or_not_status").val("no");

        $('#from_account_type').val(-1).change();
        $('#from_account_type').prop('disabled',true);


        var amount="";
        var acc_type = "";
        var file_tmp_id = "";
        $('#from_file_no_id').change(function () {
            
            $('#amount').val(0);
            $('#from_account_type').val(-1).change();

            var file_id = $(this).val();
              $('.custom-error').empty();
            if(file_id == -1) {
              document.getElementById('bank_name').placeholder = "";
              document.getElementById('buyer_id').placeholder = "";
              document.getElementById('bank_id_hidden').value = "";
              document.getElementById('buyer_id_hidden').value = "";

              $('#from_account_type').val(-1).change();
              $('#from_account_type').prop('disabled',true);

              file_tmp_id = "";
            }
            else{
             $('#from_account_type').prop('disabled',false); 

            file_tmp_id = file_id;
            // console.log(file_id);
            $.ajax({
                url: "{{url('commercial/bank/get_buyer_and_bank')}}",
                type: "get",
                dataType: 'json',
                data: { file_id : file_id, _token: '{{csrf_token()}}' } ,

                success: function(data){
                   // console.log('SUCCESS: ',data);
                   document.getElementById('bank_name').placeholder = data.bank;
                   document.getElementById('buyer_id').placeholder = data.buyer;
                   document.getElementById('bank_id_hidden').value = data.bank_id;
                   document.getElementById('buyer_id_hidden').value = data.buyer_id;
                   // document.getElementById('from_balance').value = data.pre_amount;
                   $('#from_account_type').focus();

                },
                error: function(request, textStatus, error){
                    var err = eval("(" + request.responseText + ")");
                    //console.log(err.message);
                    var messg ='<div class="alert alert-danger alert-dismissible" role="alert">'+err.message
                    +'<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>'+
                    '</div>';
                    $('.custom-error').append(messg);

                },
              });

            $('#from_account_type').change(function () {
              $('#amount').val(0);
                var acc_type_id = $(this).val();
                if(acc_type_id == -1) {
                  document.getElementById('from_balance').value = "";
                }
                else{

                acc_type = acc_type_id;
                // console.log(acc_type_id);
              setTimeout(function(){

                $.ajax({        //pre_amount_get start
                    url:  "{{url('commercial/bank/get_pre_amount')}}",
                    type: 'get',
                    dataType: 'json',
                    data: { file_id : file_id, acc_type_id: acc_type_id, _token: '{{csrf_token()}}' },
                    success : function(data){
                        // console.log("Success: ", data);
                        document.getElementById('from_balance').value = data.pre_amount;
                        $('#from_balance_hidden').val(data.pre_amount);


                    },
                    error: function(data){
                        console.log("Error: ", data);
                    },
                });  //pre_amount_get end

                }, 500);
            //for amount calculation

          $('#amount').change(function () {
            var amnt = $(this).val();

            amount = amnt;
            // console.log(amount);

            if($("#transfer_or_not_status").val() == "yes"){
              $('#to_balance').val(parseFloat($('#pre_to_balance').val()) + parseFloat(amount) );
              $('#from_balance').val(parseFloat($('#from_balance_hidden').val()) - parseFloat(amount) );
            }
            else{
              setTimeout(function(){
              $.ajax({
                  url: "{{url('commercial/bank/set_balance')}}",
                  type: "get",
                  dataType: 'json',
                  data: {  file_id : file_id, amount : amnt, acc_type_id : acc_type_id, _token: '{{csrf_token()}}' },
                  success: function(data){
                         // console.log('SUCCESS: ', data);
                         document.getElementById('from_balance').value = data.from_balance;
                            // document.getElementById('to_file_no_id').focus();

                  },
                  error: function(data){
                         console.log('ERROR: ', data);
                  },

              });
             },500); 
            }

           }); //end-amount
           //Amount Calculation End
         } //else inner end

        }); //end-account type

       }  //else outer

      }); //end-file no

      //Tranfer or Not
      $('body').on('click', '#transfer_or_not', function(){
            var checked = $(this).val();
            console.log(checked);
            if(checked == 1){
              $(this).val(0);
               $("#to_section *").prop('disabled',false);
               $("#to_account_type").prop('disabled',true);
               $("#transfer_or_not_status").val("yes");


               //showing the balance of from file
              var tmp_val = $('#from_balance_hidden').val();
              // document.getElementById('from_balance').value = parseFloat(tmp_val) - parseFloat($('#amount').val());
              $('#from_balance').val(parseFloat(tmp_val) - parseFloat($('#amount').val()) );
            }
            else{
               $(this).val(1);

               $("#to_file_no_id").val(-1).change();
               $("#to_account_type").val(-1).change();
               $("#to_section *").prop('disabled',true);
               $("#transfer_or_not_status").val("no");

                //showing the balance of from file
               var tmp_val = $('#from_balance_hidden').val();
               // document.getElementById('from_balance').value = parseFloat(tmp_val) + parseFloat($('#amount').val());
               $('#from_balance').val(parseFloat(tmp_val) + parseFloat($('#amount').val()) );
            }
      });

      $('#to_file_no_id').change(function() {
          $("#to_account_type").val(-1).change();
          $('#pre_to_balance').val('0');
          var to_file_id = $(this).val();
          if(to_file_id==-1) {
            document.getElementById('read_buyer').placeholder = "";
            document.getElementById('to_balance').value = "";
            $('#pre_to_balance').val("");

            $("#to_account_type").val(-1).change();
            $("#to_account_type").prop('disabled',true);
          }
          else{

            $("#to_account_type").prop('disabled',false);

              var str = "Select Another";
             if(file_tmp_id == to_file_id ){
                     $("#to_file_no_id").val(-1).change();
                     $("#to_account_type").val(-1).change();
                    alert(str);
               }
             else{
              $.ajax({
                    url: "{{url('commercial/bank/get_buyer_balance_to')}}",
                    type: "get",
                    dataType: 'json',
                    data: { to_file_id : to_file_id,  _token: '{{csrf_token()}}' } ,

                    success: function(data){
                       // console.log('SUCCESS: ',data);

                       // document.getElementById('read_buyer').placeholder = data.buyer;
                       $('#read_buyer').val(data.buyer);
                       // document.getElementById('bank_id_hidden').value = data.bank_id;
                       // document.getElementById('buyer_id_hidden').value = data.buyer_id;
                        // document.getElementById('to_balance').value = data.to_balance;
                        $('#pre_to_balance').val(data.to_balance);
                        $('#to_balance').val(data.to_balance);
                        // document.getElementById('to_account_type').focus();
                        $('#to_account_type').focus();

                    },
                    error: function(data){
                        console.log('ERROR: ', data);
                    },
                  }); //ajax-end

              $('#to_account_type').change(function( $e) {

                  $e.preventDefault();

                  var to_acc_type_id = $(this).val();

                  if(to_acc_type_id==-1 ) {
                    // document.getElementById('from_balance').value = "";
                    // console.log("On to section acc-type changes",to_acc_type_id, to_file_id);
                    // $('#from_balance').val('');
                    $('#to_balance').val('');
                    // document.getElementById('to_balance').value = "";
                  }

                  // var str = "Select Another";
                  // // if(acc_type == to_acc_type_id ){
                  // //   alert(str);
                  // // }
                  else{


              // $('#amount').change(function () {
              //   var amnt = $(this).val();
              //   amount = amnt;
                // console.log(amount);
                setTimeout(function() { 
                    $.ajax({
                    url: "{{url('commercial/bank/set_balance_2')}}",
                    type: "get",
                    dataType: 'json',
                    data: {  to_file_id : to_file_id, amount : amount, to_acc_type_id : to_acc_type_id, _token: '{{csrf_token()}}' },
                    success: function(data){
                        // console.log('SUCCESS: ', data);
                        // document.getElementById('from_balance').value = ((-1.0) * data.balance_minus);
                        // document.getElementById('to_balance').value = data.balance_plus;
                        $('#pre_to_balance').val(data.balance_plus - parseFloat($('#amount').val()));
                        $('#to_balance').val(data.balance_plus);

                    },
                    error: function(data){
                       //console.log('ERROR: ', data);
                    },

                  });
                  }, 1000);

                // }); //end-amount
                //Amount Calculation End
             }  // end else of ac type
             });
          } //end else of file id section
        }  //outer else end
      });

      // function focusing(id){
      //   id.focus(true);
      // }

    });//end-window

</script>


        </div>{{-- main-content-inner end --}}
    </div>{{-- main-content end --}}
@endsection
