@extends('commercial.layout')
@section('title', 'Export L/C Entry')
@push('css')
    <style type="text/css">
      .mrg{
        margin-top: 10px !important;
      }
      .lbl{
        margin-top: 10px !important;
        padding-left: 0px !important;
        /*font-size: 13px !important;*/
      }
      .fxw{
        width:260px !important;
        padding: 0 !important;
      }
      .fxw1{
        width:330px !important;
        padding: 0 !important;
      }
      .fxw2{
        width:190px !important;
        padding: 0 !important;
      }

    </style>
@endpush
@section('main-content')
<div class="main-content">
  <div class="main-content-inner">

        {{--this is the start of 1st line of the body, it gives short link of the pages, it's called breadcrumb--}}
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Commercial</a>
                </li>
                <li>
                    <a href="#">Bank</a>
                </li>
                <li class="active">Import Bill Settlement Screen</li>
            </ul><!-- /.breadcrumb -->
        </div>
        {{--end of the breadcrumb--}}


        <div class="page-content">
          {{--this is the start of second line of the body, it shows the module name in the header --}}
            <div class="page-header">
                <h1>Commercial <small><i class="ace-icon fa fa-angle-double-right"></i>Import Bill Settlement</small></h1>
            </div>
          {{--end of header--}}
          @include('inc.message')


              <div class="container">

                {{--start of the insert info row--}}
                <div class="row" style=" padding-left: 10px; ">
                    <div class="col-sm-3 fxw" >
                      <label class="col-sm-3 no-padding align-left" for="file_no">File No.<span style="color: red;">*</span></label>
                        <select id="file_no" name="file_no" class="col-sm-6" >
                            <option value="">Select</option>
                            @foreach($fileno as $fn)
                             <option value="{{$fn->id}}">{{ $fn->file_no }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-sm-3 fxw">
                      <label class="col-sm-3 no-padding align-left" for="value" >Value</label>
                        <select id="value" name="value" class="col-sm-6" >
                            <option value="">Select</option>
                            @foreach($fileno as $fn)
                             <option value="{{$fn->value}}">{{ $fn->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-sm-3 fxw1">
                      <label class="col-sm-6 no-padding align-left" for="tdoc" >Transport Doc. No.</label>
                        <select id="tdoc" name="tdoc" class="col-sm-6" >
                            <option value="">Select</option>
                            @foreach($fileno as $fn)
                             <option value="{{$fn->transp_doc_no1}}">{{ $fn->transp_doc_no1 }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-sm-2 fxw2">
                      <button id="search_button" type="button" class="btn btn-sm btn-info pull-right">
                        <span class="glyphicon glyphicon-search"></span>&nbsp Search</button>
                    </div>

                </div>{{--this is row div--}}
                {{--end of the insert info row--}}


                {{-- Showing Search Result --}}
                <div class="space-10"></div>
                  <div id="search_result" class="row">
                      <div class="col-sm-9 offset-sm-2">
                         <table class="table table-bordered">
                            <thead>
                            <th>File No.</th>
                            <th>Transport Doc. No.</th>
                            <th>L/C No.</th>
                            <th>Value</th>
                            <th>Acceptance Date</th>
                            <th>Due Date</th>
                            <th>Difference</th>
                            <th>Check</th>
                            </thead>

                            <tbody id="search_result_row" name="search_result_row">
                                <tr>
                                  <td colspan="8"> <h4 class="align-center">Search Result</h4> </td>
                                </tr>
                            </tbody>

                         </table>


                            <div id="test"></div>
                            {{--the above div contains the form after clicking radio button--}}

                      </div>

                          <div class="col-sm-2" style=" padding-left: 0px; padding-right: 1.5%;">
                            <a href="{{url( 'commercial/bank/import_bill_settlement_view' )}}" class="btn btn-sm btn-info pull-right">View Previous Entries</a>
                          </div>

                  </div>

 <script type="text/javascript">
    $(document).ready(function() {

//Search
$('#search_button').click(function() {
//event.preventDefault();

    $("#test").html('');

    var file_no = $("#file_no").val();
    if(file_no == null || file_no == ''){
      $("#file_no").focus();
    }
    else{
      var value = $("#value").val();
      var tdoc = $("#tdoc").val();
      // alert("ndvbfhb");


      $.ajax({
            type: 'get',
            url: "{{url('commercial/bank/showdata')}}",
            dataType: 'json',
            data: { file_no : file_no, value:value , tdoc:tdoc, _token: '{{csrf_token()}}' },
            // data: { test : 'test' },
            success: function(data){
                  // alert("success")
                   // console.log('SUCCESS: ', data);
                  if(data!="")
                    $("#search_result_row").html(data);
                  else
                    $("#search_result_row").html('<td colspan="8"><h4 class="text-center">No data found</h4></td>');

                  // $("#search_result_row").html(data);
                  // var $table = $('<div></div>');
                  // $table.append(results)
                  },
            error: function(data){
            alert('failed');
             //console.log('ERROR: ', data);
                },

          });
    }


     $('body').on('click','.ck',function(){

           // alert('sd');


            var settle_id=$(this).parent().parent().find('.settle_id').val();
            var payment_date=$(this).parent().parent().find('.payment_date').val();
            var days_interest=$(this).parent().parent().find('.days_interest').val();
            var interest_rate=$(this).parent().parent().find('.interest_rate').val();
            var amount=$(this).parent().parent().find('.amount').val();
            var accounttype=$(this).parent().parent().find('.accounttype').val();
            var status=$(this).parent().parent().find('.status').val();

            var file_id = $('#file_no').val();




          var id = $(this).val();

          if(status=='1') {

                     var populate_form = '{{Form::open(["url"=>"commercial/bank/enterdata", "class"=>"form-horizontal col-xs-12"])}}\
                            <input type="hidden" name="import_id" value="'+id+'">\
                            <input type="hidden" name="file_id" value="'+file_id+'">\
                            <br>\
                               <div class="row" style="border: 1px solid #b2beb5; ">\
                               <div class="row" style=" margin-left: 5px; margin-right: 0px;">\
                                 <div class="col-sm-4">\
                                    <div class="form-group">\
                                      <label class="col-sm-5 control-label no-padding-right align-left lbl" for="paydate" >Payment Date</label>\
                                      <div class="col-sm-7">\
                                      <input type="date" name="paydate" id="paydate"  class="col-xs-12 mrg" value="'+payment_date+'" />\
                                      </div>\
                                    </div>\
                                 </div>\
                                 <div class="col-sm-4">\
                                    <div class="form-group">\
                                      <label class="col-sm-5 control-label no-padding-right align-left lbl">Days of Interest <span style="color: red">&#42;</span></label>\
                                      <div class="col-sm-7">\
                                        <input type="text" name="doi" id="doi"  class="col-xs-12 mrg" value="'+days_interest+'" data-validation="required" />\
                                      </div>\
                                    </div>\
                                 </div>\
                                 <div class="col-sm-4">\
                                    <div class="form-group">\
                                      <label class="col-sm-5 control-label no-padding-right align-left lbl" for="acceptance_date" >Interest Rate <span style="color: red">&#42;</span></label>\
                                      <div class="col-sm-7">\
                                        <input type="text" name="ir" id="ir"  class="col-xs-12 mrg" value="'+interest_rate+'" data-validation="required"/>\
                                      </div>\
                                    </div>\
                                 </div>\
                                </div>\
                                <div class="row" style=" margin-left: 5px; margin-right: 0px; ">\
                                 <div class="col-sm-4">\
                                    <div class="form-group">\
                                      <label class="col-sm-5 control-label no-padding-right align-left lbl" for="acceptance_date" >Amount ($) <span style="color: red">&#42;</span></label>\
                                      <div class="col-sm-7">\
                                        <input type="text" name="amount" id="amount"  class="col-xs-12 mrg" value="'+amount+'" data-validation="required"/>\
                                      </div>\
                                    </div>\
                                 </div>\
                                 <div class="col-sm-4">\
                                    <div class="form-group">\
                                        <label class="col-sm-5 control-label no-padding-right align-left lbl">Account type <span style="color: red">&#42; </span></label>\
                                        <div class="radio col-sm-7">\
                                        <select id="acc_type_id" name="acc_type_id" class="col-sm-12 acc_type_id" >\
                                            <option value="">Select</option>\
                                            @foreach($accountType as $type)\
                                                @php $c = ''; @endphp\
                                            @if($type->id == "'+accounttype+'")\
                                                @php $c = 'selected'; @endphp\
                                            @endif\
                                             <option value="{{$type->id}}" {{ $c }}>{{ $type->acc_type_name }}</option>\
                                            @endforeach\
                                        </select>\
                                        </div>\
                                    </div>\
                                 </div>\
                                </div>\
                                <div class="col-sm-12" style=" margin-bottom: 5px;">\
                                <br>\
                                <button id="save_button" type="Submit" class="btn btn-sm btn-info pull-right">Update</button>\
                                </div>\
                              </div>\
                             </form> ';



                              $("#test").html(populate_form);
                              $(".acc_type_id").select2();

                              $("#acc_type_id").val(accounttype);
                              $("#acc_type_id").change();

                              if($(this).parent().parent().find('.accounttype').val() == 1)
                                {
                                $('.mob').prop("checked",true);
                                }
                              else if($(this).parent().parent().find('.accounttype').val() == 0)
                                {
                                $('.erq').prop("checked",false);
                                $('.mob').prop("checked",false);
                                }
                                else
                                {
                                  $('.erq').prop("checked",true);
                                }

                      }

                  else{

                           var populate_form = '{{Form::open(["url"=>"commercial/bank/enterdata", "class"=>"form-horizontal col-xs-12"])}}\
                            <input type="hidden" name="import_id" value="'+id+'">\
                            <input type="hidden" name="file_id" value="'+file_id+'">\
                            <br>\
                               <div class="row" style="border: 1px solid #b2beb5;">\
                                <div class="row" style=" margin-left: 5px; margin-right: 0px;">\
                                 <div class="col-sm-4">\
                                    <div class="form-group">\
                                      <label class="col-sm-5 control-label no-padding-right align-left lbl" for="paydate" >Payment Date</label>\
                                      <div class="col-sm-7">\
                                        <input type="date" name="paydate" id="paydate"  class="col-xs-12" style="" />\
                                      </div>\
                                    </div>\
                                 </div>\
                                 <div class="col-sm-4">\
                                    <div class="form-group">\
                                      <label class="col-sm-5 control-label no-padding-right align-left lbl">Days of Interest <span style="color: red">&#42;</span></label>\
                                      <div class="col-sm-7">\
                                        <input type="text" name="doi" id="doi"  class="col-xs-12" value="" data-validation="required" />\
                                      </div>\
                                    </div>\
                                 </div>\
                                 <div class="col-sm-4">\
                                    <div class="form-group">\
                                      <label class="col-sm-5 control-label no-padding-right align-left lbl" for="acceptance_date" >Interest Rate <span style="color: red">&#42;</span></label>\
                                      <div class="col-sm-7">\
                                        <input type="text" name="ir" id="ir"  class="col-xs-12" style="" data-validation="required"/>\
                                      </div>\
                                    </div>\
                                 </div>\
                                </div>\
                                <div class="row" style=" margin-left: 5px; margin-right: 0px;">\
                                 <div class="col-sm-4">\
                                    <div class="form-group">\
                                      <label class="col-sm-5 control-label no-padding-right align-left lbl" for="acceptance_date" >Amount ($) <span style="color: red">&#42;</span></label>\
                                      <div class="col-sm-7">\
                                        <input type="text" name="amount" id="amount"  class="col-xs-12" style="" data-validation="required"/>\
                                      </div>\
                                    </div>\
                                 </div>\
                                 <div class="col-sm-4">\
                                  <div class="form-group">\
                                      <label class="col-sm-5 control-label no-padding-right align-left lbl">Account type<span style="color: red">&#42; </span></label>\
                                      <div class="col-sm-7 radio"> \
                                      <select id="acc_type_id" name="acc_type_id" class="col-sm-12 acc_type_id" >\
                                          <option value="">Select</option>\
                                          @foreach($accountType as $type)\
                                           <option value="{{$type->id}}">{{ $type->acc_type_name }}</option>\
                                          @endforeach\
                                      </select>\
                                      </div>\
                                  </div>\
                                 </div>\
                                </div>\
                                <div class="col-sm-12" style=" margin-bottom: 5px;">\
                                <br>\
                                <button id="save_button" type="Submit" class="btn btn-sm btn-info pull-right">Save</button>\
                                </div>\
                              </div>\
                             </form> ';

                              $("#test").html(populate_form);
                              $(".acc_type_id").select2();


                              }

                         });

                   });



  });

</script>



              </div>{{--this is container div--}}

        </div>{{--this ois page content div--}}
  </div> {{--this is main comntent inner div--}}
</div> {{--this is main content div--}}



@endsection
