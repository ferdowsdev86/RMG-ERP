@extends('commercial.index')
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
                    <a href="#">Bank</a>   
                </li> 
                <li class="active">Fund Transfer Entry Edit</li>
            </ul><!-- /.breadcrumb -->
        </div>
        {{-- page content --}}
        <div class="page-content">
            <div class="page-header">
                <h1>Commercial <small><i class="ace-icon fa fa-angle-double-right"></i>Fund Transfer Entry Edit</small></h1>
            </div>
            @include('inc/message')
            {{-- <div class="space-10"> </div> --}}
            @if($from && $to)
            {{Form::open(["url"=>"commercial/bank/fund_transfer_from_to_update", "class"=>"form-horizontal col-xs-12"])}}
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
                         <select id="from_file_no_id" name="from_file_no_id" class="col-xs-12">
                            <option value="-1">Select File No.</option>
                            @foreach($file_list as $fl)
                              <option value="{{$fl->id}}" 
                                @if($fl->id == $from->cm_file_id)
                                selected="selected"
                                @endif
                                >{{$fl->file_no}}</option>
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
                         <select id="from_account_type" name="from_account_type" class="col-xs-12 form-control" data-validation="required">
                              <option value="-1">Select Account Type</option>
                              @foreach($acc_type as $acc)
                                  <option value="{{$acc->id}}"
                                    @if($acc->id == $from->cm_acc_type_id)
                                    selected="selected"
                                    @endif
                                    >{{$acc->acc_type_name}}</option>
                              @endforeach
                            {{-- @endif --}}

                         </select>
                        </div>
                    </div>

                    <div calss="form-group">
                            <label class="col-sm-4 control-label no-padding-right align-left" for="date_entry" >Date{{-- <span style="color: red">&#42;</span> --}} </label>
                            <div class="col-sm-6" style="margin-bottom: 20px;">
                                 <input type="text" name="date_entry" id="date_entry" class="col-xs-12 form-control datepicker" value="{{$from->date}}" data-validation="required" placeholder="yyyy-mm-dd" />
                            </div>
                    </div>

                    <div calss="form-group">
                            <label class="col-sm-4 control-label no-padding-right align-left" for="naration" >Naration{{-- <span style="color: red">&#42;</span> --}} </label>
                            <div class="col-sm-6" style="margin-bottom: 20px;">
                                 <input type="text" name="naration" id="naration" value="{{$from->narration}}" class="col-xs-12 form-control" data-validation="required"  />
                            </div>
                    </div>

                    <div calss="form-group">
                            <label class="col-sm-4 control-label no-padding-right align-left" for="amount" >Amount<span style="color: red">&#42;</span> </label>
                            <div class="col-sm-4" >
                                 <input type="float" name="amount" id="amount"  class="col-xs-12 form-control" style="padding-right: 0px; font-size: 12px;"  value="{{$from->amount*(-1)}}"  />
                            </div>
                            <div class="col-sm-2" style="margin-bottom: 20px; padding-left: 0px;">
                                 <select class="col-xs-12" id="currency" name="currency" >
                                  {{-- @foreach($from->curr as $cur) --}}
                                     <option value="{{$from->currency}}"><font size="10px">{{$from->curr}}</font></option> 
                                  {{-- @endforeach --}}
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
                                 <input type="text" name="from_balance" id="from_balance" value="{{$from->pre_amount_from}}" class="col-xs-12 form-control" readonly="readonly"  />
                            </div>
                    </div>

                    <div calss="form-group">
                        <label class="col-sm-4 control-label no-padding-right align-left" for="agent"> Agent <span style="color: red">&#42;</span> </label>
                        <div class="col-sm-6" style="margin-bottom: 20px;">
                         <select id="agent" name="agent" class="col-xs-12" data-validation="required">
                            <option value="-1">Select Agent</option>
                            @foreach($agent_list as $ag)
                              <option value="{{$ag->id}}"
                                @if($ag->id == $from->cm_agent_id)
                                selected="selected"
                                @endif 
                                >{{$ag->agent_name}}</option>
                            @endforeach
                         </select>
                        </div>
                    </div>

                    <div calss="form-group">
                            <label class="col-sm-4 control-label no-padding-right align-left" for="exchange_rate" >Exchange Rate{{-- <span style="color: red">&#42;</span> --}} </label>
                            <div class="col-sm-6" style="margin-bottom: 20px;">
                              <input type="text" name="exchange_rate" id="exchange_rate" class="col-xs-12 form-control" value="{{$from->exchange_rate}}" data-validation="required length custom" data-validation-length="1-45" data-validation-regexp="^([,-./;:_()%$&a-z A-Z0-9]+)$"/>
                            </div>
                    </div>
                  </div>{{--  panel-body end --}}
                </div> {{-- panel-end --}}
                </div>
                           
                <div class="col-sm-6">
                  <div class="panel panel-default" style="height:600px;">
                   <div class="panel-body">
                       <div class="panel panel-info"><div class="panel-body" style="height:40px; padding:0px;">
                                 <h4 class="align-center">To</h4>
                               </div></div>

                       {{--  <div class="col-sm-10" style="margin-bottom: 20px;"> 
                         Previous File: <font color="red">{{isset($to->to_file->file_no)?$to->to_file->file_no:" " }}</font><br> 
                         Previous Account Type:<font color="red"> {{isset($to->to_acc->acc_type_name)?$to->to_acc->acc_type_name:"" }}</font>
                        </div> --}}
                    <div calss="form-group">
                        <label class="col-sm-4 control-label no-padding-right align-left  " for="to_file_no_id"  >File No. <span style="color: red">&#42;</span> </label>
                        <div class="col-sm-6" style="margin-bottom: 20px;" name="to_file_focus" id="to_file_focus">
                         <select id="to_file_no_id" name="to_file_no_id" class="col-xs-12 form-control">
                            {{-- <option value="{{$to->to_file->id}}">{{$to->to_file->file_no}}</option> --}}
                            <option value="-1">Select File No.</option>
                            @foreach($file_list as $fl)
                              <option value="{{$fl->id}}" 
                                @if($fl->id == $to->cm_file_id)
                                selected="selected"
                                @endif
                                >{{$fl->file_no}}</option>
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
                        <label class="col-sm-4 control-label no-padding-right align-left" for="to_account_type"> Account Type <span style="color: red">&#42;</span> </label>
                        <div class="col-sm-6" style="margin-bottom: 20px;">

                         <select id="to_account_type" name="to_account_type" class="col-xs-12 form-control" >
                          {{-- <option value="{{$to->to_acc->id}}">{{$to->to_acc->acc_type_name}}</option> --}}
                            <option value="-1">Select Account Type</option>
                            @foreach($acc_type as $acc)
                                <option value="{{$acc->id}}"
                                    @if($acc->id == $to->cm_acc_type_id)
                                    selected="selected"
                                    @endif
                                    >{{$acc->acc_type_name}}</option>
                            @endforeach    
                         </select>
                        </div>
                    </div>

                    <div calss="form-group">
                            <label class="col-sm-4 control-label no-padding-right align-left" for="to_balance" >Balance{{-- <span style="color: red">&#42;</span> --}} </label>
                            <div class="col-sm-6" style="margin-bottom: 20px;">
                                 <input type="text" name="to_balance" id="to_balance" value="{{$to->pre_amount_to}}" class="col-xs-12 form-control to_balance" readonly="readonly"  />
                            </div>
                    </div>
                </div> {{-- panel-body end --}}
              </div> {{-- panel-end --}}
             </div>

             </div> {{-- End Form Row --}}
             <div class="row">

                <div class="panel panel-info"><div class="panel-body" style="padding:4px; height:54px;">
                      <div class="form-group align-center">
                        <input type="hidden" name="from_id" id="from_id" value={{$from->id}}>
                        <input type="hidden" name="to_id" id="to_id" value={{$from->id+1}}>
                         <button class="btn btn-info btn-lg align-center" type="submit" style="width:100px;"> Update </button>
                      </div>
                   </div></div>

                    {{-- <div class="col-sm-11">
                      <input type="hidden" name="from_id" id="from_id" value={{$from->id}}>
                      <input type="hidden" name="to_id" id="to_id" value={{$from->id+1}}>
                        <button class="btn btn-info btn-sm pull-right" type="submit"> Update </button>
                    </div> --}}
                    
             </div>
           </form> 
           @endif

                
        </div>
<script type="text/javascript">
     $(window).load(function() {
        var amount="";
        var balancing_amount_val = $('#amount').val();
        var acc_type = "";
        var file_tmp_id = "";
        var first_to_acc_type_id = $('#to_account_type').val();
        $('#from_file_no_id').change(function () {
            var file_id = $(this).val();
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
                   console.log('SUCCESS: ',data);
                   document.getElementById('bank_name').placeholder = data.bank;
                   document.getElementById('buyer_id').placeholder = data.buyer;
                   document.getElementById('bank_id_hidden').value = data.bank_id;
                   document.getElementById('buyer_id_hidden').value = data.buyer_id;
                   // document.getElementById('from_balance').value = data.pre_amount;
                  
                },
                error: function(){
                    console.log('ERROR: ', data);
                },
              });
        }
    }).change();

            $('#from_account_type').change(function () {
                var acc_type_id = $(this).val();
                var file_id = $('#from_file_no_id').val();
                if(acc_type_id == -1) {
                  document.getElementById('from_balance').value = "";
                }
                else{

                acc_type = acc_type_id;
                // console.log(acc_type_id);
                                            
                $.ajax({        //pre_amount_get start
                    url:  "{{url('commercial/bank/get_pre_amount')}}",
                    type: 'get',
                    dataType: 'json',
                    data: { file_id : file_id, acc_type_id: acc_type_id, _token: '{{csrf_token()}}' },
                    success : function(data){  
                        // console.log("Success: ", data);
                        document.getElementById('from_balance').value = data.pre_amount;
                      

                    },
                    error: function(data){
                        console.log("Error: ", data);    
                    },
                });  //pre_amount_get end
                
              }
              });
            //for amount calculation 

          // $('body').on('change','#amount', function () {
          $('#amount').change(function () {
            var amnt = $(this).val();
            var acc_type_id = $('#from_account_type').val();
            var file_id = $('#from_file_no_id').val();
            // $('#to_file_no_id').val(-1);

            // $("#to_file_no_id").val(-1).change();
            // $("#to_account_type").val(parseInt($("#to_account_type").val())).change();
            // $("#to_account_type").val(-1).change();

            amount = amnt;
            // console.log(amount);
            $.ajax({
                url: "{{url('commercial/bank/set_balance')}}",
                type: "get",
                dataType: 'json',
                data: {  file_id : file_id, amount : amnt, acc_type_id : acc_type_id, _token: '{{csrf_token()}}' },
                success: function(data){
                       // console.log('SUCCESS: ', data);
                      // document.getElementById('from_balance').value = data.from_balance;
                        document.getElementById('to_file_no_id').focus();
                        // document.getElementById('to_account_type').focus();
                       
                },
                error: function(data){
                       console.log('ERROR: ', data); 
                }, 
            
            });
            
           }).change(); //end-amount 
           //Amount Calculation End 
         // } //else inner end
            
        // }); //end-account type

       // }  //else outer
   
      // }).change(); //end-file no 

      $('#to_file_no_id').change(function() {
          var to_file_id = $(this).val();
          if(to_file_id==-1) {
            document.getElementById('read_buyer').placeholder = "";
            document.getElementById('to_balance').value = "";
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
                       
                       document.getElementById('read_buyer').placeholder = data.buyer;
                       // document.getElementById('bank_id_hidden').value = data.bank_id;
                       // document.getElementById('buyer_id_hidden').value = data.buyer_id;
                        document.getElementById('to_balance').value = data.to_balance;
                        // document.getElementById('to_account_type').focus();
                        
                    },
                    error: function(data){
                        console.log('ERROR: ', data);
                    },
                  }); //ajax-end
              //   }
              //  }
              // }).change();

              setTimeout(function(){ 
              $('#to_account_type').change(function() {
                  var to_acc_type_id = $(this).val();
                  if(to_acc_type_id==-1){
                    // document.getElementById('from_balance').value = "";
                    document.getElementById('to_balance').value = "";
                  }

                  // var str = "Select Another";
                  // if(acc_type == to_acc_type_id ){
                  //   alert(str);
                  // }
                  
              // $('#amount').change(function () {
              //   var amnt = $(this).val();
              //   amount = amnt;
                // console.log(amount);
                else{

                    $.ajax({
                    url: "{{url('commercial/bank/set_balance_2')}}",
                    type: "get",
                    dataType: 'json',
                    data: {  to_file_id : to_file_id, amount : amount, to_acc_type_id : to_acc_type_id, _token: '{{csrf_token()}}' },
                    success: function(data){
                        // console.log('SUCCESS: ', data);
                        // document.getElementById('from_balance').value = ((-1.0) * data.balance_minus);
                        // document.getElementById('to_balance').value = data.balance_plus;
                        console.log(data.balance_plus);
                        if(first_to_acc_type_id == to_acc_type_id){
                            $('.to_balance').val(data.balance_plus - parseFloat(balancing_amount_val) );
                        }
                        else{
                            $('.to_balance').val(data.balance_plus);
                        }
                       
                    },
                    error: function(data){
                       console.log('ERROR: ', data); 
                    }, 
              
                  });
                }
              
                // }); //end-amount 
                //Amount Calculation End 
             }).change();
            }, 1000);
          } //end else of file id section
        }  //outer else end
      }).change();

          
    });//end-window

</script>


        </div>{{-- main-content-inner end --}}
    </div>{{-- main-content end --}}
@endsection

