@extends('merch.layout')
@section('title', 'Wash Type')
@push('css')
<style type="text/css">
    @media only screen and (max-width: 767px) {
        
        .dataTables_wrapper .col-sm-12{width: 100%; overflow-x: auto; display: block;}
        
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
                    <a href="#"> Merchandising </a>
                </li> 
                <li>
                    <a href="#"> Setup </a>
                </li>
                <li class="active"> Wash Type </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <div class="row">
            <div class="col-sm-4">
                
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Wash Type</h6>
                    </div>
                    <div class="panel-body">
                        <form class="form-horizontal" role="form" method="post" action="{{ url('merch/setup/wash_type')}}" enctype="multipart/form-data">
                            {{ csrf_field() }} 
                            
                            <div class="row">
                              <div class="col-10">
                                <div class="form-group has-required has-float-label select-search-group">
                                  {{ Form::select('wash_category', $washCategory, null, ['placeholder'=>'Select Wash Category','id'=>'wash_category','class'=> 'form-control', 'required']) }}
                                  <label for="wash_category" > Wash Category </label>
                                  
                                </div>
                              </div>
                              <div class="col-2">
                                <button type="button" class="btn btn-sm btn-success" style="padding: 3px;" data-toggle="modal" data-target="#categoryModal">+</button>
                              </div>
                            </div>
                            <div class="form-group has-required has-float-label">
                                <input type="text" id="wash_name" name="wash_name" placeholder="Enter Wash Type Name" class="form-control" autocomplete="off" />
                                <label for="wash_name" > Wash Name </label>
                                
                            </div>

                            <div class="form-group has-required has-float-label">
                                <input type="text" id="process_time" name="process_time" placeholder="Enter Time in Minutes" class="form-control" autocomplete="off" />
                                <label for="process_time" > Process Time</label>
                                
                            </div>

                            <div class="form-group has-required has-float-label">
                                <input type="text" id="chemical" name="chemical" placeholder="Enter Chemical" class="form-control" autocomplete="off" />
                                <label for="chemical" > Chemical </label>
                                
                            </div>

                            <div class="form-group has-required has-float-label">
                                <input type="text" id="consumption_rate" name="consumption_rate" placeholder="Enter Consumption Rate " class="form-control" autocomplete="off" />
                                <label for="consumption_rate" > Consumption Rate </label>
                                
                            </div>
                            <div class="form-group">
                                <button class="btn btn-outline-success" type="submit">
                                    <i class="fa fa-save"></i> Save
                                </button>
                            </div>                                 
                        </form>  
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="panel panel-info">
                    <div class="panel-body table-responsive"  style="margin-bottom: 5px;">
                        <table id="global-datatable" class="table table-bordered  table-hover">
                            <thead>
                                <tr>
                                    <th>SL.</th>
                                    <th>Wash Category</th>
                                    <th>Wash Name</th>
                                    <th>Process Time</th>
                                    <th>Chemical</th>
                                    <th>Consumption Rate</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i=0; @endphp
                                @foreach($washList as $wash)
                                  <tr id="row-{{ $wash->id?$wash->id:''}}">
                                    <td>{{ ++$i }}</td>
                                    <td id="wash-name-{{ $wash->id }}">{{ $wash->wash_name?$wash->wash_name:'' }}</td>
                                    <td id="wash-category-{{ $wash->id }}">{{ $wash->mr_wash_category?$wash->mr_wash_category->category_name:'' }}</td>
                                    <td id="wash-process-{{ $wash->id }}">{{ $wash->process_time?$wash->process_time:'' }}</td>
                                    <td id="wash-chemical-{{ $wash->id }}">{{ $wash->chemical?$wash->chemical:'' }}</td>
                                    <td id="wash-consumption-{{ $wash->id }}">{{ $wash->consumption_rate?$wash->consumption_rate:''}}</td>
                                   

                                    <td width="20%">
                                        <div class="btn-group">
                                            
                                            <a type="button" class='btn btn-sm btn-primary text-white wash-update' title="Update" data-wash_category_id = "{{ $wash->mr_wash_category?$wash->mr_wash_category->id:'' }}" data-wash_name="{{ $wash->wash_name }}" data-process_time ="{{ $wash->process_time }}" data-chemical="{{ $wash->chemical }}" data-consumption_rate="{{ $wash->consumption_rate }}" data-id="{{ $wash->id }}" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                            {{-- <a href="{{ url('merch/setup/wash_type_delete/'.$wash->id) }}" class='btn btn-sm btn-danger' onclick="return confirm('Are you sure?')"><i class="fa fa-trash"></i></a> --}}
                                            
                                        </div>
                                    </td>
                                  </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                    <div class="popover bs-popover-left content-section-popover popover-left" id="content-section-popover" role="tooltip" id="popover" x-placement="left" style="display:none;position:absolute;z-index:3; width: 100%;">
                        <div class="arrow" style="top: 50px;"></div>
                        <h3 class="popover-header"><span id="popover-header"></span>  <i class="fa fa-close popover-close"></i></h3>
                        <div class="popover-body">
                            <br>
                            <input type="hidden" id="wash_type_id_edit" value="">
                            <div class="form-group has-required has-float-label select-search-group">
                                {{ Form::select('wash_category', $washCategory, null , ['placeholder'=>'Select Wash Category','id'=>'wash_category_id_edit','class'=> 'form-control', 'required']) }}
                                <label for="wash_category_id_edit" > Wash Category </label>
                                
                              </div>
                                    
                              <div class="form-group has-required has-float-label">
                                <input type="text" id="wash_name_edit" name="wash_name" placeholder="Enter Wash Type Name" class="form-control" autocomplete="off" />
                                <label for="wash_name" > Wash Name </label>
                                
                            </div>

                            <div class="form-group has-required has-float-label">
                                <input type="text" id="process_time_edit" name="process_time" placeholder="Enter Time in Minutes" class="form-control" autocomplete="off" />
                                <label for="process_time" > Process Time</label>
                                
                            </div>

                            <div class="form-group has-required has-float-label">
                                <input type="text" id="chemical_edit" name="chemical" placeholder="Enter Chemical" class="form-control" autocomplete="off" />
                                <label for="chemical" > Chemical </label>
                                
                            </div>

                            <div class="form-group has-required has-float-label">
                                <input type="text" id="consumption_rate_edit" name="consumption_rate" placeholder="Enter Consumption Rate " class="form-control" autocomplete="off" />
                                <label for="consumption_rate" > Consumption Rate </label>
                                
                            </div>
                        </div>
                        <div class="popover-footer">
                            
                            <button type="button" class="btn btn-outline-success btn-sm sample-change-btn" data-status="2" style="font-size: 13px; margin-left: 7px; margin-bottom: 8px;"><i class="fa fa-save"></i> Save</button>
                            <button type="button" class="btn btn-outline-danger btn-sm sample-close-btn" data-status="2" style="font-size: 13px; margin-left: 7px; margin-bottom: 8px;"><i class="fa fa-close"></i> Cancel</button>
                        </div>
                    </div>
                    <!-- Modal -->
                    <div id="categoryModal" class="modal fade" role="dialog">
                        <div class="modal-dialog">

                                <!-- Modal content-->

                            <form class="form-horizontal" role="form" method="post" action="{{ url('merch/setup/wash_category_add')}}" enctype="multipart/form-data">
                                    {{ csrf_field() }}
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    <h4 class="modal-title">Add Wash Category</h4>
                                </div>
                                <div class="modal-body">

                                    <div class="form-group">
                                    <label class="col-sm-3 control-label no-padding-right" for="wash_category" >Category Name<span style="color: red">&#42;</span> </label>
                                    <div class="col-sm-6">
                                        <input type="text" name="wash_category" id="wash_category" placeholder="Wash Category"  class="col-xs-12" value="" data-validation="required length custom" data-validation-length="1-45"/>
                                    </div>
                                    </div>
                                    
                                    <div class="space-10"></div>

                                </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                                    <button class="btn btn-success btn-sm" type="submit">
                                    <i class="ace-icon fa fa-check bigger-110"></i> Save</button>

                                  </div>
                                </div><!--Modal content end-->
                            </form>

                        </div>
                    </div><!--Modal end-->
                    {{-- <div class="popover bs-popover-left content-section-popover popover-left" id="content-section-popover" role="tooltip" id="popover" x-placement="left" style="display:none;position:absolute;z-index:1; width: 100%; box-shadow: 0px 1px 7px 1px;">
                        <div class="arrow" style="top: 37px;"></div>
                        <h3 class="popover-header"><span id="popover-header"></span>  <i class="fa fa-close popover-close"></i></h3>
                        <div class="popover-body">
                            <br>
                            <div class="form-group has-float-label has-required select-search-group">
                              {{ Form::select('buyerid', $buyerList, null, ['placeholder'=>'Select Buyer','id'=>'buyer-id','class'=> 'form-control', 'required']) }}
                              <label for="buyer-id">Buyer</label>
                            </div>
                            <input type="hidden" id="se_id" value="">
                            <div class="form-group has-required has-float-label">
                              <input type="text" id="Wash Type" placeholder="Enter Wash Type Name" class="form-control" autocomplete="off" />
                              <label for="Wash Type" > Wash Type Name </label>
                            </div>
                            <div class="form-group has-required has-float-label">
                              <input type="text" id="start-month-year" placeholder="Enter Start Month-Year" class="form-control" autocomplete="off" />
                              <label for="start-month-year" > Start Month-Year </label>
                            </div>
                            <div class="form-group has-required has-float-label">
                              <input type="text" id="end-month-year" placeholder="Enter End Month-Year" class="form-control" autocomplete="off" />
                              <label for="end-month-year" > End Month-Year </label>
                            </div>
                        </div>
                        <div class="popover-footer">
                            
                            <button type="button" class="btn btn-outline-success btn-sm sample-change-btn" data-status="2" style="font-size: 13px; margin-left: 7px; margin-bottom: 8px;"><i class="fa fa-save"></i> Save</button>
                            <button type="button" class="btn btn-outline-danger btn-sm sample-close-btn" data-status="2" style="font-size: 13px; margin-left: 7px; margin-bottom: 8px;"><i class="fa fa-close"></i> Cancel</button>
                        </div>
                    </div> --}}
                </div>
            </div>    
        </div><!-- /.page-content -->
    </div>
</div>

@push('js')
<script type="text/javascript">
    
    $(document).on("click", ".wash-update", function(e) {
    
      var top = e.pageY-165;
      var left = e.pageX-1055;
      var wash_id = $(this).data('id');
      
    //   var name = $(this).attr('data-wash');
    var wash_category_id = $(this).attr('data-wash_category_id');
      var name = $(this).attr('data-wash_name');
      
      var process_time = $(this).attr('data-process_time');
      var chemical = $(this).attr('data-chemical');
      var consumption_rate = $(this).attr('data-consumption_rate');
      
    
      $("#popover-header").html(name);
      $("#wash_name_edit").val(name);
      $("#wash_category_id_edit").val(wash_category_id).trigger('change');;
      $("#process_time_edit").val(process_time);
      $("#chemical_edit").val(chemical);
      $("#consumption_rate_edit").val(consumption_rate);
    //   $("#wash_name").val(name);
      $("#wash_type_id_edit").val(wash_id);
    
      
      
      // Show context menu
      $("#content-section-popover").toggle(100).css({
         top: top + "px",
         left: left + "px"
      });
      
      return false;
    });
    $(document).on("click", ".popover-close, .sample-close-btn", function(e) {
        $(".content-section-popover").hide();
    });

    $(document).on("click", ".sample-change-btn", function(e) {
        $('.app-loader').show();
        var wash_type_id = $("#wash_type_id_edit").val();
        $.ajax({
          url : "{{ url('merch/setup/wash_type_update-ajax') }}",
          type: 'post',
          headers: {
              'X-CSRF-TOKEN': '{{ csrf_token() }}',
          },
          data: {
            wash_type_id: $("#wash_type_id_edit").val(),
            wash_type_name: $("#wash_name_edit").val(),
            wash_category_id: $("#wash_category_id_edit").val(),
            process_time: $("#process_time_edit").val(),
            chemical_time: $("#chemical_edit").val(),
            consumption_time: $("#consumption_rate_edit").val(),
          },
          success: function(data)
          {
            $('.app-loader').hide();
            $.notify(data.msg, data.type);
            if(data.type === 'success'){
            $("#wash-category-"+wash_type_id).html(data.category_name);
            
              $("#wash-name-"+wash_type_id).html($("#wash_name_edit").val());
              
              $("#wash-process-"+wash_type_id).html($("#process_time_edit").val());
              $("#wash-chemical-"+wash_type_id).html($("#chemical_edit").val());
              $("#wash-consumption-"+wash_type_id).html($("#consumption_rate_edit").val());
              
              
              setTimeout(function() {
                $("#row-"+wash_type_id).addClass('highlight');
                $(".content-section-popover").hide();
              }, 200);
            }
          },
          error: function(reject)
          {
             $.notify(reject, 'error');
          }
      });
    });
    
    
    
    </script>
@endpush
@endsection
