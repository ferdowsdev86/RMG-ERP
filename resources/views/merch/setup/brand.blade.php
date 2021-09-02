@extends('merch.layout')
@section('title', 'Brand')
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
                <li class="active"> Brand </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <div class="row">
                            <div class="col-sm-4">

                                <div class="panel panel-info">
                                    <div class="panel-heading">
                                        <h6>Brand</h6>
                                    </div>
                                    <div class="panel-body">
                                        <form class="form-horizontal" role="form" method="post" action=" {{ url('merch/setup/brandstore') }}" enctype="multipart/form-data">
                                            {{ csrf_field() }} 

                                           <!--  <div class="form-group">
                                                <label class="col-sm-3 control-label no-padding-right" for="march_buyer_name2" > Buyer Name<span style="color: red">&#42;</span> </label>
                                                <div class="col-sm-9">


                                                    {{ Form::select('march_buyer_name2', $buyers, null, ['placeholder'=>'Select Buyer', 'id'=> 'march_buyer_name2','class'=> 'col-xs-12','data-validation' => 'required']) }}

                                                </div>
                                            </div> -->
                                            <div class="form-group has-required has-float-label select-search-group">

                                           <!--  {{ Form::select('buyer', $buyers, null, ['placeholder'=>'Select Buyer','id'=>'bid','class'=> 'form-control', 'required']) }} -->
                                           {{ Form::select('march_buyer_name2', $buyers, null, ['placeholder'=>'Select Buyer', 'id'=> 'march_buyer_name2','class'=> 'col-xs-12','data-validation' => 'required']) }}
                                            <label for="bid"> Buyer Name  </label>
                                            </div>

                                            <div class="form-group has-required has-float-label">
                                            <input type="text" id="march_brand_name2" name="march_brand_name2" placeholder="Brand Name" class="form-control" data-validation="required length custom" data-validation-length="1-50" />
                                            <label  for="march_brand_name2" > Brand Name</label>
                                            </div>

                                             <div class="form-group has-required has-float-label">
                                            <input type="text" id="march_brand_short_name2" name="march_brand_short_name2" placeholder="Brand short Name" class="form-control" data-validation="required length custom" data-validation-length="1-50" />
                                            <label  for="march_brand_name2" > Brand Short Name</label>
                                            </div>
<!-- 
                                            <div class="form-group has-required has-float-label">
                                                    <input type="text" id="march_brand_short_name2" name="march_brand_short_name2" placeholder="Enter Text" class="form-control" data-validation="required length custom" data-validation-length="1-50" />
                                                     <label for="march_buy er_short_name2" > Brand Short Name<span >&#42;</span> </label>
                                                
                                            </div>    -->              
                                            <div class="form-group has-required has-float-label select-search-group">
                                            
                                                    {{ Form::select('country', $country, null, ['placeholder'=>'Select Country','class'=> 'from-control','data-validation' => 'required']) }} 
                                                <label for="action_type" > Country <span >&#42;</span> </label>
                                            </div>
                                            <div id="contactPersonData2"> 

                                                 <div class="form-group has-required has-float-label">
                                                        <input type="text" id="contact0" name="march_brand_contact" placeholder="Enter Contact Person (Name, Cell No, Email)" class="form-control" data-validation="required length" 
                                                        data-validation-length="0-128" autocomplete="off" required />
                                                        <label for="contact0" > Contact Person </label>
                                                      </div>
                                              <!--   <div class="form-group">
                                                    <label class="col-sm-3 control-label no-padding-right" for="march_brand_contact" > Contact Person <span >&#42;</span>(<span style="font-size: 9px">Name, Cell No, Email</span>)</label>
                                                    <div class="col-sm-9">

                                                        <textarea name="march_brand_contact[]" class="col-sm-9" data-validation="required length" data-validation-length="0-128"></textarea>
                                                          <a href=""><h5>+ Add More</h5></a>
                                                        <div class="form-group col-xs-3 col-sm-3">
                                                            <button type="button" class="btn btn-xs btn-success AddBtn2">+</button>
                                                            <button type="button" class="btn btn-xs btn-danger RemoveBtn2">-</button>
                                                        </div>        
                                                    </div>

                                                </div>   --> 
                                            </div>    

                                            <!-- <div class="clearfix form-actions">
                                                <div class="col-md-offset-3 col-md-9"> 
                                                    <button class="btn btn-info" type="submit">
                                                        <i class="ace-icon fa fa-check bigger-110"></i> Save
                                                    </button>

                                                    &nbsp; &nbsp; &nbsp;
                                                    <button class="btn" type="reset">
                                                        <i class="ace-icon fa fa-undo bigger-110"></i> Reset
                                                    </button>
                                                </div>
                                            </div>    --> 
                                        <div class="form-group">
                                        <button class="btn btn-outline-success" type="submit">
                                        <i class="fa fa-save"></i> Save
                                        </button>
                                        </div>                   
                                        </form> 
                                    </div> 
                                </div>
                            </div>


<!-- /.col -->
                            <div class="col-sm-8">
                                <!-- <h5 class="page-header">Brand List</h5> -->
                                <div class="panel panel-info">
                                    <div class="panel-body table-responsive"  style="margin-bottom: 5px;">
                                        <table id="dataTables_brand" class="table table-striped table-bordered responsive">
                                            <thead>
                                                <tr>
                                                    <th>Buyer Name</th>
                                                    <th>Brand Name</th>
                                                    <th>Brand Short Name</th>
                                                    <th>Country</th>                      
                                                    <th>Contact Person</th>             
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($brands as $brand)
                                                <tr>
                                                    <td>{{ $brand->b_name }}</td>
                                                    <td>{{ $brand->br_name }}</td>
                                                    <td>{{ $brand->br_shortname }}</td>
                                                    <td>{{ $brand->br_country}}</td>
                                                    <td>{!! $brand->contact_person !!}</td>
                                                    <td>
                                                        <div class="btn-group">
                                                            <a type="button" href="{{ url('merch/setup/brandupdate/'.$brand->br_id) }}" class='btn btn-xs btn-primary' title="Update"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                                            <a href="{{ url('merch/setup/brand_delete/'.$brand->br_id) }}" type="button" class='btn btn-xs btn-danger' onclick="return confirm('Are you sure you want to delete this Brand?');" title="Delete"><i class="ace-icon fa fa-trash bigger-120"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

        </div> <!-- /.row -->
    </div> <!-- /.page-content -->
</div>


<script type="text/javascript">
    $(document).ready(function(){ 


//Add More2     
var data2 = $("#contactPersonData2").html();
$('body').on('click', '.AddBtn2', function(){
    $("#contactPersonData2").append(data2);
});

$('body').on('click', '.RemoveBtn2', function(){
    $(this).parent().parent().parent().remove();
});


///Data TAble Brand///
$('#dataTables_brand').DataTable();
});
</script>
@endsection