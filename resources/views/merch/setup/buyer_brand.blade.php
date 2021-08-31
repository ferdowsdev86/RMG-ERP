@extends('merch.layout')
@section('title', 'Buyer Brand')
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
            <li class="active"> Buyer_brand </li>
        </ul>
    </div>
    <div class="row">
       
       <div class="col mail-box-detail">
            <div class="iq-accordion career-style mat-style  ">
                <div class="iq-card iq-accordion-block">
                   <div class="active-mat clearfix">
                      <div class="container-fluid">
                         <div class="row">
                            <div class="col-sm-12"><a class="accordion-title"><span class="header-title"> Buyer Brand </span> </a></div>
                         </div>
                      </div>
                   </div>
                   <div class="accordion-details">
                      <div class="row1">
                          <div class="col-12">
                            <div class="panel-body pb-0">
                               <form class="form-horizontal" id="BrandForm" role="form" enctype="multipart/form-data">
                                    {{ csrf_field() }} 
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="row">
                                              <div class="col-6">
                                                <!-- <div class="form-group has-float-label has-required">
                                                  <input type="text" class=" form-control" id="march_buyer_name" name="march_buyer_name" placeholder="Enter Supplier Name" value="" autocomplete="off" required />
                                                  <label for="march_buyer_name">Buyer Name</label>
                                                </div> -->
                                                 <div class="form-group has-float-label has-required select-search-group">
                                                    {{ Form::select('march_buyer_name', $buyers, null, ['placeholder'=>'Select Country Name','id'=>'march_buyer_name','class'=> 'form-control filter', 'required']) }}
                                                    <label for="march_buyer_name">Buyer Name</label>
                                                  </div>
                                                <div class="row">
                                                  <div class="col-10 pr-0">
                                                    <div class="form-group has-required has-float-label">
                                                      <input type="text" id="brand0" name="brand_name" placeholder="Enter Brand Name" class="form-control" autocomplete="off" required />
                                                      <label for="brand0" > Brand Name </label>
                                                    </div>
                                                  </div>
                                                </div>
                                                <div class="form-group">
                                                  <button class="btn btn-outline-success btn-md" type="button" id="brandAddBtn"><i class="fa fa-save"></i> Save</button>
                                                </div>
                                              </div>

                                               <!--  <div class="col-6">

                                                  <div class="form-group has-float-label has-required select-search-group">
                                                    {{ Form::select('country', $country, null, ['placeholder'=>'Select Country Name','id'=>'country_id','class'=> 'form-control filter', 'required']) }}
                                                    <label for="country_id">Country</label>
                                                  </div>

                                                 
                                                </div> -->
                                                
                                            </div>
                                        </div>
                                        
                                    </div>
                                    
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
                            <div class="col-sm-12"><a class="accordion-title"><span class="header-title">  List Of Buyer Brand </span> </a></div>
                         </div>
                      </div>
                   </div>
                   <div class="accordion-details">
                      <div class="row1">
                        <div class="col-12">
                            <div class="panel-body worker-list">
                              <table id="dataTables" class="table table-striped table-bordered table-head" style="display: block;overflow-x: auto;width: 100%;" border="1">
                                <thead>
                                    <tr>
                                        <th width="5%">SL.</th>
                                        <th width="15%">Buyer Name</th>
                                        <th width="10%">Buyer Brand</th>
                                        <!-- <th width="15%">Country</th> -->
                                        <th width="10%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i=0; @endphp
                                    @foreach($brand as $brand)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            <td>{!! $brand->b_name !!}</td>
                                            <td>{!! $brand->br_name !!}</td>
                                            <td>
                                              <div class="btn-group">
                                                {{-- <a type="button" href="{{ url('merch/setup/buyer_info_edit/'.$buyer->b_id) }}" class='btn btn-sm btn-primary' title="Update"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                                <a type="button" href="{{ url('merch/setup/buyer_profile/'.$buyer->b_id) }}" class='btn btn-sm btn-info' title="View"><i class="ace-icon fa fa-eye bigger-120"></i></a> --}}
                                                 <a href="{{ url('merch/setup/buyerdelete/'.$brand->br_id) }}" type="button" class='btn btn-sm btn-danger' onclick="return confirm('Are you sure you want to delete this Buyer?');" title="Delete"><i class="ace-icon fa fa-trash bigger-120"></i></a>
                                              </div>
                                            </td>
                                            
                                        </tr>
                                    @endforeach
                                
                                </tbody>
                            </table>
                          </div>
                        </div>
                    </div>
                   </div>
                </div>
                
            </div>
       </div>
    </div>
    

    @push('js')

    <script>

        jQuery('#brandAddBtn').click(function(event) {
            $("#app-loader").show();
            var curStep = jQuery(this).closest("#BrandForm"),
              curInputs = curStep.find("input[type='text'],input[type='email'],input[type='password'],input[type='month'],input[type='url'],input[type='date'],input[type='checkbox'],input[type='radio'],textarea,select"),
              isValid = true;
            jQuery(".form-group").removeClass("has-error");
            // for (var i = 0; i < curInputs.length; i++) {
            //    if (!curInputs[i].validity.valid) {
            //       isValid = false;
            //       jQuery(curInputs[i]).closest(".form-group").addClass("has-error");
            //    }
            // }

            if (isValid){
               $.ajax({
                  type: "POST",
                  url: '{{ url("/merch/setup/ajax_save_buyer_brand") }}',
                  headers: {
                      'X-CSRF-TOKEN': '{{ csrf_token() }}',
                  },
                  data: curInputs.serialize(), // serializes the form's elements.
                  success: function(response)
                  {
                    location.reload();
                    // $("#app-loader").hide();
                    // console.log(response)
                    // $.notify(response.message, response.type);
                    //  if(response.type === 'success'){
                    //     setTimeout(function() {
                    //        window.location.href=response.url;
                    //     }, 500);
                    //  }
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

       
    </script>
    @endpush
@endsection

