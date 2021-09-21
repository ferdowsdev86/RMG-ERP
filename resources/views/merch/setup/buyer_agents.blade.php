@extends('merch.layout')
@section('title', 'Agent')
@section('main-content')
    @push('css')
    <style type="text/css">
        @media only screen and (max-width: 767px) {
            #tableDiv{padding-right: 10px !important; padding-left: 0px;}
            .dataTables_wrapper .col-sm-12{width: 100%;}
        }
        fieldset.group  {
            margin: 0;
            padding: 0;
            margin-bottom: 1.25em;
            padding: .125em;
            border-bottom: 1px solid lightgray;
            border-right: 1px solid lightgray;
            border-top: 1px solid lightgray;
          }

          fieldset.group legend {
            margin: 0;
            padding: 0;
            font-weight: bold;
            margin-left: 20px;
            color: black;
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 8px;
          }


          ul.checkbox  {
            margin: 0;
            padding: 0;
            margin-left: 20px;
            list-style: none;
          }

          ul.checkbox li input {
            margin-right: .25em;
          }

          ul.checkbox li {
            border: 1px transparent solid;
          }

          ul.checkbox li:hover,
          ul.checkbox li.focus  {
            background-color: lightyellow;
            border: 1px gray solid;
          }
          .checkbox label, .radio label {
            padding-left: 0px;
            font-size: 10px;
        }
        #dataTables{
            width: 100% !important; 
        }

        @media only screen and (max-width: 1125px) {
            #buttonDiv{padding-left: 35px;}
            .add_remove_div{padding-left: 0px; padding-right: 0px;}
        }

        @media only screen and (max-width: 767px) {
            #buttonDiv{padding-left: 0px;}
            .dataTables_wrapper .col-sm-12{width: 100%;}
            .modal-dialog{padding-top: 50px;}
            
        }
        @media only screen and (max-width: 480px) {
            
            .modal-dialog{padding-top: 90px;}
            
        }
    </style>
    @endpush
    <div class="breadcrumbs ace-save-state" id="breadcrumbs">
        <ul class="breadcrumb">
            <li>
                <i class="ace-icon fa fa-home home-icon"></i>
                <a href="#"> Merchandising </a>
            </li> 
            <li>
                <a href="#"> Setup </a>
            </li>
            <li class="active"> Agent </li>
        </ul><!-- /.breadcrumb --> 
    </div>
    <div class="row">
       
       <div class="col mail-box-detail">
            <div class="iq-accordion career-style mat-style ">
                <div class="iq-card iq-accordion-block">
                   <div class="active-mat clearfix">
                      <div class="container-fluid">
                         <div class="row">
                            <div class="col-sm-12"><a class="accordion-title"><span class="header-title">  Create New Agent </span> </a></div>
                         </div>
                      </div>
                   </div>
                   <div class="accordion-details">
                      <div class="row1">
                          <div class="col-12">
                            <div class="panel-body pb-0">
                               <form class="form-horizontal" id="agentForm" role="form" enctype="multipart/form-data">
                                    {{ csrf_field() }} 
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-6">
                                                  <div class="form-group has-float-label has-required">
                                                      <input type="text" class=" form-control" id="march_agent_name" name="march_agent_name" placeholder="Enter Agent Name" value="" autocomplete="off" required />
                                                    <label for="march_agent_name">Agent Name</label>
                                                  </div>
                                                  <div class="form-group has-float-label has-required">
                                                    
                                                    <input type="text" id="march_agent_address" name="march_agent_address" placeholder="Enter Age Address" class="form-control" autocomplete="off" />
                                                    <label for="march_agent_address">Agent Address</label>
                                                  </div>
                                                  
                                                  
                                                  
                                                
                                                </div>
                                                <div class="col-6">

                                                  

                                                    
                                                    {{-- <div class="form-group has-float-label select-search-group has-required">
                                                        {{ Form::select('b_id[]', $buyer, null, ['placeholder'=>'Select Buyer', 'class'=> 'form-control', 'id'=>"b_id", 'required' => 'required']) }}
                                                        <label for="b_id" >Buyer </label>
            
                                                    </div> --}}
                                                    <div class="form-group has-float-label select-search-group">
                                                        {{ Form::select('b_id[]', $buyer, null, ['id'=>'b_id', 'class'=> 'form-control ','multiple']) }}
                                                        <label for="b_id"> Buyer  </label>
                                                    </div>
                                                    
                                                  <div class="form-group">
                                                    <button class="btn btn-outline-success btn-md" type="button" id="agentAddBtn"><i class="fa fa-save"></i> Save</button>
                                                    </div>
                                                  
                                                  
                                                 
                                                </div>
                                                
                                            </div>
                                        </div>
                                        
                                      
                                          
                                    </div>
                                    <!-- Add Sample Type  Modal-->
                                    

                                    <!-- Add product size modal  -->
                                    

                                    <!-- Select Size Items Modal -->
                                    

                                    <!-- Add Season Modal-->
                                    
                                   <!--  <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <button class="btn btn-outline-success btn-md" type="button" id="buyerAddBtn"><i class="fa fa-save"></i> Save</button>
                                            </div>
                                        </div>
                                    </div> -->
                                </form> 
                            </div>
                          </div>
                      </div>
                   </div>
                </div>
                <div class="iq-card iq-accordion-block accordion-active">
                    <div class="active-mat clearfix">
                       <div class="container-fluid">
                          <div class="row">
                             <div class="col-sm-12"><a class="accordion-title"><span class="header-title">  List Of Agents </span> </a></div>
                          </div>
                       </div>
                    </div>
                    <div class="accordion-details">
                       <div class="row1">
                         <div class="col-12">
                             <div class="panel-body worker-list">
                               <table id="dataTables" class="table table-striped table-bordered table-head table-responsive" style="display: block;overflow-x: auto;width: 100%;" border="1">
                                 <thead>
                                     <tr>
                                         <th width="1%">SL.</th>
                                         <th width="10%">Agent Name</th>
                                         <th width="10%">Buyers</th>
                                         <th width="10%">Agent Address</th>
                                         {{-- <th width="15%">Agent Contact</th> --}}
                                       
                                         <th width="1%">Action</th>
                                     </tr>
                                 </thead>
                                 <tbody>
                                     @php $i=0; @endphp
                                     @foreach($agents as $agent)
                                     @php
                                       
                                    $strToArray = explode(",",$agent->buyer_id);
                                    
                                    
                                     @endphp
                                         <tr>
                                             <td>{{ ++$i }}</td>
                                             <td>{{ $agent->agent_name }}</td>
                                             <td>
                                                @php $i=1; @endphp 
                                                @foreach($strToArray as $b)
                                                    
                                                    {{ $buyer[$b]??'' }} 
                                                    @if(count($strToArray) != $i) , @endif
                                                    @php $i++; @endphp
                                                @endforeach
                                             </td>
                                             <td>{{ $agent->agent_address }}</td>
                                             
                                             
                                             {{-- <td>
                                                 @if(isset($getBuyerContact[$buyer->b_id]) && count($getBuyerContact[$buyer->b_id]) > 0)
                                                   {!! implode(', ',$getBuyerContact[$buyer->b_id]) !!}
                                                 @endif
                                             </td> --}}
                                             <td>
                                               <div class="btn-group">
                                                 <a type="button" class="btn btn-sm btn-primary generate-drawer text-white" title="Update" data-url="{{ url('merch/setup/agent_edit/'.$agent->id) }}" data-headline="{{ $agent->agent_name }}"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                                 
                                                 {{-- <a type="button" href="{{ url('merch/setup/buyer_profile/'.$buyer->b_id) }}" class='btn btn-sm btn-info' title="View"><i class="ace-icon fa fa-eye bigger-120"></i></a> --}}
                                                  {{-- <a href="{{ url('merch/setup/buyerdelete/'.$buyer->b_id) }}" type="button" class='btn btn-sm btn-danger' onclick="return confirm('Are you sure you want to delete this Buyer?');" title="Delete"><i class="ace-icon fa fa-trash bigger-120"></i></a> --}}
                                               </div>
                                             </td>
                                         </tr>
                                     @endforeach
                                 </tbody>
                             </table>
                           </div>
                             <!-- PAGE CONTENT ENDS -->
                         </div>
                         <!-- /.col -->
                     </div>
                    </div>
                 </div>
                
                <!-- Agents -->
            </div>
       </div>
    </div>
    <div class="modal right fade" id="right_modal_lg" tabindex="-1" role="dialog" aria-labelledby="right_modal_lg">
        <div class="modal-dialog modal-lg right-modal-width" role="document" > 
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view " data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center" id="modal-title-right-extra"> &nbsp; </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    
                    <div class="modal-content-result-extra" id="content-result-extra">
              
                    </div>
                </div>
          
            </div>
        </div>
    </div>
    

    @push('js')

    <script>
        jQuery('#agentAddBtn').click(function(event) {
            $("#app-loader").show();
            var curStep = jQuery(this).closest("#agentForm"),
              curInputs = curStep.find("input[type='text'],input[type='email'],input[type='password'],input[type='month'],input[type='url'],input[type='date'],input[type='checkbox'],input[type='radio'],textarea,select"),
              isValid = true;
            jQuery(".form-group").removeClass("has-error");
            for (var i = 0; i < curInputs.length; i++) {
               if (!curInputs[i].validity.valid) {
                  isValid = false;
                  jQuery(curInputs[i]).closest(".form-group").addClass("has-error");
               }
            }

            if (isValid){
               $.ajax({
                  type: "POST",
                  url: '{{ url("/merch/setup/ajax_save_agent") }}',
                  headers: {
                      'X-CSRF-TOKEN': '{{ csrf_token() }}',
                  },
                  data: curInputs.serialize(), // serializes the form's elements.
                  success: function(response)
                  {
                    $("#app-loader").hide();
                    console.log(response)
                    $.notify(response.message, response.type);
                     if(response.type === 'success'){
                        setTimeout(function() {
                           window.location.href=response.url;
                        }, 500);
                     }
                  },
                  error: function (reject) {
                    $("#app-loader").hide();
                    if( reject.status === 400) {
                        var data = $.parseJSON(reject.responseText);
                         $.notify(data.message, {
                            type: data.type,
                            allow_dismiss: true,
                            delay: 100,
                            timer: 300
                        });
                    }else if(reject.status === 422){
                      var data = $.parseJSON(reject.responseText);
                      var errors = data.errors;
                      // console.log(errors);
                      for (var key in errors) {
                        var value = errors[key];
                        $.notify(value[0], 'error');
                      }
                       
                    }
                  }
               });
            }else{
                $("#app-loader").hide();
                $.notify("Some field are required", {
                  type: 'error',
                  allow_dismiss: true,
                  delay: 100,
                  z_index: 1031,
                  timer: 300
                });
            }
            
        });

        $(document).on('click','.generate-drawer', function(){
            var url = $(this).data('url'),
                headline = $(this).data('headline')+' Agent Edit';
            $("#modal-title-right-extra").html(headline);
            $('#right_modal_lg').modal('show');
            $("#content-result-extra").html(loaderContent);
            
            $.ajax({
                url: url,
                type: "GET",
                success: function(response){
                    // console.log(response);
                    if(response !== 'error'){
                        setTimeout(function(){
                            $("#content-result-extra").html(response);
                            $('#b_id_edit').select2({
                                dropdownParent: $('#right_modal_lg')
                            });
                        }, 1000);
                    }else{
                        console.log(response);
                    }
                }
                
            });

        });

        $(document).on('click','#buyerAgentEdit', function(){
            $('.app-loader').hide();
            var form = $("#agentFormEdit").serialize();
            $.ajax({
                url: '{{ url("/merch/setup/agent_update") }}',
                type: "POST",
                headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            data: form,
            success: function(response)
            {
                // console.log(response);
                $.notify(response.message, response.type);
                if(response.type === 'success'){
                    setTimeout(function(){
                        $(".close").click();
                        location.reload();
                    },500);
                }
            },
            error: function(response)
            {
                $.notify(response, 'error');
            }
                
            });

        });



        $('body').on('click', '.RemoveBtn_bu', function(){
            $(this).parent().parent().remove();
        });

        // $(document).ready(function(){
        //     //Data TAble Buyer///
        //     $('#dataTables').DataTable();

        //     //Add More Buyer Contact Person
        //     var co=1;
        //     $(".AddContactBtn_bu").on('click',function(){
        //       cohtml = '<div class="row"><div class="col-10 pr-0"><div class="form-group has-float-label">';
        //       cohtml += '<input type="text" id="contact'+co+'" name="march_buyer_contact[]" placeholder="Enter Contact Person (Name, Cell No, Email)" class="form-control march_buyer_contact"/>';
        //       cohtml += '<label for="contact'+co+'"> Contact Person </label></div></div><div class="col-2">';
        //       cohtml += '<button type="button" class="btn btn-xs btn-outline-danger RemoveBtn_bu">-</button></div></div>';
              
        //       $('#contactPersonData').append(cohtml);
        //       $('#contact'+co).focus();
        //       co++;
        //     });

        //     //Add More Sample Type
        //     var sa=1;
        //     $(".AddSampleBtn_bu").on('click',function(){
        //       sahtml = '<div class="row"><div class="col-10 pr-0"><div class="form-group has-required has-float-label">';
        //       sahtml += '<input type="text" id="sample'+sa+'" name="sample_name[]" placeholder="Enter Sample Type" class="form-control sample_name"/>';
        //       sahtml += '<label for="sample'+sa+'"> Sample Type </label>';
        //       sahtml += '</div></div><div class="col-2">';
        //       sahtml += '<button type="button" class="btn btn-xs btn-outline-danger RemoveBtn_bu">-</button></div></div>';
              
        //       $('#sampleTypeData').append(sahtml);
        //       $('#sample'+sa).focus();
        //       sa++;
        //     });

        //     //Add more Brand Name
            var ba=1;
            $(".AddBtnBrand_bu").on('click',function(){
              bahtml = '<div class="row"><div class="col-10 pr-0"><div class="form-group has-required has-float-label">';
              bahtml += '<input type="text" id="brand'+ba+'" name="brand_name[]" placeholder="Enter Brand name" class="form-control brand_name"/>';
              bahtml += '<label for="brand'+ba+'"> Brand name </label>';
              bahtml += '</div></div><div class="col-2">';
              bahtml += '<button type="button" class="btn btn-xs btn-outline-danger RemoveBtn_bu">-</button></div></div>';
              
              $('#addBrand').append(bahtml);
              $('#brand'+ba).focus();
              ba++;
            });

        //     //Select Product Sizes
        //     var modal = $("#sizeModal");
        //     $("body").on("click", "#sizeModalDone", function(e) {
        //         var data="";
        //         //-------- modal actions ------------------
        //         modal.find('.modal-body input[type=checkbox]').each(function(i,v) {
        //             if ($(this).prop("checked") == true)
        //             {
        //                 data+= '<button type="button" class="btn btn-sm btn-info" style="margin:2px; padding:2px;">'+$(this).next().text()+'</button>';
        //                 data+= '<input type="hidden" name="seleted_sizes[]" value="'+$(this).next().text()+'"></input>';
        //             }
        //         });
        //         modal.modal('hide');
        //         $("#show_selected_sizes").html(data);
        //     });


        //     // Sample Type 2 modal
        //     var modal2 = $("#sampleTypeModal");
        //     $("body").on("click", "#sampleTypeModalDone", function(e) {
        //         if(modal2.find('input[name="sample_name[]"]').val()){
        //             var data="";
        //             var tr_end = 0;
        //             //-------- modal actions ------------------
        //             data += '<table class="table" style="margin-top: 0px;">';
        //             data += '<tbody>';
        //             modal2.find('input[name="sample_name[]"]').each(function(i,v) {
        //             if ($(this).val()) {
        //                 if((i/4) % 1 === 0) {
        //                     data += '<tr>';
        //                     tr_end = i+3;
        //                 }
        //                 data += '<td style="border: 1px solid lightgray;" class="text-center"><strong>'+$(this).val()+'</strong></td>';
        //                 data+= '<input type="hidden" name="sample_name[]" value="'+$(this).val()+'"></input>';
        //                 if(tr_end == 4) {
        //                     data += '</tr>';
        //                 }
        //             }
        //             });
        //             data += '</tbody>';
        //             data += '</table>';
        //             $("#added_sample_type").html(data);
        //         }
        //         modal2.modal('hide');
        //     });


        //     //Product Size Modal
        //     var modal3 = $("#addProductSizeModal");
        //     $("body").on("click", "#addProductSizeModalDone", function(e) {
        //         if(modal3.find('input[name="sg_name"]').val() ){
        //             var data="";
        //             var tr_end = 0;
        //             //-------- modal actions ------------------
        //             data += '<table class="table table-bordered">';
        //             // gender
        //             data += '<tr>';
        //             data += '<td style="font-weight:bold">Gender</td>';
        //             data += '<td>'+modal3.find('select[name="gender"]').attr('selected', true).val()+'</td>';
        //             data += '</tr>';
        //             // group name
        //             data += '<tr>';
        //             data += '<td style="font-weight:bold">Group Name</td>';
        //             modal3.find('input[name="sg_name"]').each(function(i,v) {
        //             if ($(this).val() != null) {
        //                     data += '<td>'+$(this).val();
        //                     data += '</td>';
        //                 }
        //             });
        //             data += '</tr>';
        //             // product type
        //             data += '<tr>';
        //             data += '<td style="font-weight:bold">Product Type</td>';
        //             data += '<td>'+modal3.find('select[name="product_type"] option:selected').text()+'</td>';
        //             data += '</tr>';
        //             // size
        //             data += '<tr>';
        //             data += '<td style="font-weight:bold">Sizes</td>';
        //             data += '<td>';
        //             modal.find('.modal-body input[type=checkbox]').each(function(i,v) {
        //                 if ($(this).prop("checked") == true) {
        //                     if(i == 0) {
        //                         data += $(this).next().text()+', ';
        //                     } else {
        //                         data += $(this).next().text()+', ';
        //                     }
        //                 }
        //             });
        //             data += '</td>';
        //             data += '</tr>';

        //             data += '</table>';
        //             $("#added_product_size").html(data);
        //         }
        //         modal3.modal('hide');
        //     });

        //     //end of product size modal

        //     //Add Season Modal
        //     var modal5 = $("#addSeasonModal");
        //     $("body").on("click", "#addSeasonModalDone", function(e) {
        //         if(modal5.find('input[name="se_name"]').val() && modal5.find('input[name="se_mm_start"]').val() && modal5.find('input[name="se_mm_end"]').val()){

        //             var data="";
        //             var tr_end = 0;
        //             //-------- modal actions ------------------
        //             data += '<table class="table table-bordered" style="margin-top: 0px;">';
        //             data += '<thead>';
        //             data += '<tr>';
        //             data += '<td colspan="3" class="text-center">Season Name</td>';
        //             data += '<td colspan="3" class="text-center">Start</td>';
        //             data += '<td colspan="3" class="text-center">End</td>';
        //             data += '</tr>';
        //             data += '</thead>';
        //             data += '<tbody>';
        //             data += '<tr>';
        //             data += '<td style="border-bottom: 1px solid lightgray;" class="text-center" colspan="3"><strong>'+modal5.find('input[name="se_name"]').val()+'</strong></td>';
        //             data += '<td style="border-bottom: 1px solid lightgray;" class="text-center" colspan="3"><strong>'+modal5.find('input[name="se_mm_start"]').val()+'</strong></td>';
        //             data += '<td style="border-bottom: 1px solid lightgray;" class="text-center" colspan="3"><strong>'+modal5.find('input[name="se_mm_end"]').val()+'</strong></td>';
        //             data += '</tr>';
        //             data += '</tbody>';
        //             data += '</table>';
        //             $("#added_season").html(data);
        //         }
        //         modal5.modal('hide');
        //     });
        // });
    </script>
    @endpush
@endsection

