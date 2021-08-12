@extends('hr.layout')
@section('title', 'Designation Library')
@section('main-content')
@push('css')
    <style>
        .list-group-item {border: 0px; padding: 5px 5px 5px 2px;}
        .aminul {border: 0px; padding: 0px 0px 0px 20px;}
        ul.list-group{border: 0px solid #ccc}
        .first-child{border-left: 0px solid #ccc;}
    </style>

   
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Human Resource </a>
                </li> 
                <li>
                    <a href="#"> Setup </a>
                </li>
                <li class="active">Designation Hierarchy </li>

              <li class="top-nav-btn" style="text-align: Right">
                               <a id="" href="{{ url('hr/setup/designation')}}" class="btn-sm btn btn-primary" >
                                Back
                            </a>
                        </li>

            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')

        <div class="row">
            <div class="col-sm-6">
                <div class="panel panel-info">
                    <div class="panel-heading"><h6>Top Management</h6></div> 
                    <div class="panel-body">
                        <div class="hidden output"></div>
                        @foreach($designation_for_top_managenent as $taxonomy)
                        <ul class="list-group ">
                 
                            <li class="list-group-item" > &nbsp; <i class="fa fa-angle-right" aria-hidden="true"  ></i>
                    <a style="cursor: pointer;color:#58C0D2;" data-id="{{$taxonomy->hr_designation_id}}"   id="viewletter"  data-toggle="tooltip" data-placement="top" title="Double Click For Update" >
                             &nbsp; {{$taxonomy->hr_designation_name}}      
                    </a>
                            </li>
                            @if(count($taxonomy->subcategory))
                            @include('hr.setup.designation_tree_include',['subcategory' => $taxonomy->subcategory])
                            @endif
                        </ul>
                        @endforeach

                    </div>
                </div>


                <div class="panel panel-info">
                    <div class="panel panel-info">
                        <div class="panel-heading"><h6> Worker</h6></div> 
                        <div class="panel-body">
                            <div class="hidden output"></div>
                            @foreach($designation_for_worker as $taxonomyw)
                            <ul class="list-group ">
                                <li class="list-group-item" > &nbsp; <i class="fa fa-angle-right" aria-hidden="true"></i> &nbsp; {{$taxonomyw->hr_designation_name}}</li>
                                @if(count($taxonomyw->subcategory))
                                @include('hr.setup.designation_tree_include',['subcategory' => $taxonomyw->subcategory])
                                @endif
                            </ul>
                            @endforeach

                        </div>
                    </div>
                </div>


            </div>

            <div class="col-sm-6">
                <div class="panel panel-info">
                    <div class="panel panel-info">
                        <div class="panel-heading"><h6>Management & Stuff </h6></div> 
                        <div class="panel-body">
                            <div class="hidden output"></div>
                            @foreach($designation_for_managenent_staff as $taxonomy)
                            <ul class="list-group ">
                                <li class="list-group-item" > &nbsp; <i class="fa fa-angle-right" aria-hidden="true"></i> <a style="cursor: pointer;color:#58C0D2;" data-id="{{$taxonomy->hr_designation_id}}"   id="viewletter"  data-toggle="tooltip" data-placement="top" title="Double Click For Update" >
                             &nbsp; {{$taxonomy->hr_designation_name}}      
                    </a> </li>
                                @if(count($taxonomy->subcategory))
                                @include('hr.setup.designation_tree_include',['subcategory' => $taxonomy->subcategory])
                                @endif
                            </ul>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /.page-content -->

    </div>
</div> 





<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">New message</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="showdata">
        <form>
            <div class="row">
                <div class="col-sm-12">
                    <div class="panel panel-info">
                        <div class="panel-heading"><h6>Designation</h6></div> 
                        <div class="panel-body">
                            <div class="hidden output"></div>
                            <form class="form-horizontal" role="form" method="post" action="{{ url('hr/setup/designation')  }}" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group has-required has-float-label select-search-group">
                                    {{ Form::select('hr_designation_emp_type', $emp_type, null, ['placeholder'=>'Select Associate Type', 'id'=>'hr_designation_emp_type', 'class'=> 'form-control', 'required'=>'required']) }}  
                                    <label  for="hr_designation_emp_type"> Associate Type  </label> 
                                </div>

                                <div class="form-group has-required has-float-label">
                                    <input type="text" name="hr_designation_name" placeholder="Designation Name" class="form-control" required="required" />
                                    <label  for="hr_designation_name" > Designation Name  </label>
                                </div>  

                                <div class="form-group has-required has-float-label">
                                    <input type="text" id="hr_designation_name_bn" name="hr_designation_name_bn" placeholder="পদের নাম" class="form-control"  />
                                    <label  for="hr_designation_name_bn" > পদবী (বাংলা) </label>
                                </div>  


                                <div class="form-group has-required has-float-label">
                                    <input type="text" name="designation_short_name" placeholder="Grade" class="form-control" required="required" />
                                    <label  for="designation_short_name" >Sort Name </label>
                                </div> 


                                <div class="form-group has-required has-float-label select-search-group">
                                    {{ Form::select('hr_designation_grade',$hr_grade, null, ['placeholder'=>'Select Grade', 'id'=>'hr_designation_grade', 'class'=> 'form-control', 'required'=>'required']) }}  
                                    <label  for="hr_designation_grade">Grade list</label>
                                </div>


                                <div class="form-group has-float-label select-search-group">
                                    <select name="parent_id" class="form-control capitalize select-search" id="parent_id" required="required">
                                        <option selected="" value="">Choose...</option>
                                    </select>
                                    <label for="parent_id">Parent Id</label>
                                </div>


                                <div class="form-group">
                                    <button class="btn btn-success" type="submit">
                                        <i class=" fa fa-check bigger-110"></i> Submit
                                    </button>

                                </div>
                            </form>
                        </div>
                    </div>




                </div>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Send message</button>
      </div>
    </div>
  </div>
</div>


@push('js')


<script type="text/javascript">
$('#global-datatable1').DataTable();


$(document).on('dblclick','#viewletter', function(){
     viewletter($(this).data('id'));
    });

    function viewletter(id = null) {
         console.log(id);
    $('#content-result-drawer').html(loaderContent);
    $("#exampleModal").modal();
    // $.ajax({
    // type:'get',  
    // url: '{{url("hr/reports/viewletter/")}}/'+id,   
    // data:{
    // 'to_date':$('#to_date').val(),
    // 'from_date':$('#from_date').val(),
    // 'manager':$('#manager').val(),

    // },
    // success:function(data){
    //     console.log('ok2');
    //     $('#content-result-drawer').html(data);
    // }
    // });
    }


</script>
@endpush
@endsection