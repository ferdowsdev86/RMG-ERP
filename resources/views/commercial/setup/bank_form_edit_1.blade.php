@extends('commercial.index')
@section('content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Commercial </a>
                </li> 
                <li>
                    <a href="#"> Setup </a>
                </li>
                <li class="active">Bank Form </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="page-content"> 
            <div class="page-header">
                <h1>Setup <small><i class="ace-icon fa fa-angle-double-right"></i>Bank Form Update</small></h1>
            </div>

            <div class="row">           
                <div class="col-sm-6">
                    <h5 class="page-header">Update From Date</h5>
                    <!-- PAGE CONTENT BEGINS --> 
                    {{ Form::open(["url"=>"commercial/setup/form_dimension_update", "class"=>"form-horizontal"]) }}

                                <div class="form-group">
                                  <label class="col-sm-3 control-label no-padding-right align-left" for="form_id" > Form Type<span style="color: red">&#42;</span> </label>

                                  @if($form_dimension_edit->form_id==1)
                                      <div class="col-sm-9">
                                        <select type="text" name="form_id" id="form_id" class="col-xs-12" data-validation="required" />
                                        <option value="1" selected="selected">EXP Form</option>
                                        <option value="2">L/C Application</option>
                                        </select>
                                     </div>
                                  @else
                                        <div class="col-sm-9">
                                        <select type="text" name="form_id" id="form_id" class="col-xs-12" data-validation="required" />
                                        <option value="1">EXP Form</option>
                                        <option value="2"  selected="selected">L/C Application</option>
                                        </select>
                                     </div>
                                  @endif
                                </div>

                                <div class="form-group">
                                  <label class="col-sm-3 control-label no-padding-right align-left" for="height" > Height<span style="color: red">&#42;</span> </label>

                                  <div class="col-sm-9">
                                    <input type="number" name="height" id="height" placeholder="Enter Numbers Only" value="{{$form_dimension_edit->form_height}}" class="col-xs-12" data-validation="required" />
                                  </div>
                                </div> 
                                <div class="form-group">
                                  <label class="col-sm-3 control-label no-padding-right align-left" for="width" > Width<span style="color: red">&#42;</span> </label>

                                  <div class="col-sm-9">
                                    <input type="number" name="width" id="width" placeholder="Enter Numbers Only" class="col-xs-12" value="{{$form_dimension_edit->form_width}}" data-validation="required" />
                                  </div>
                                </div> 
                                
                        <div class="clearfix form-actions">
                            <div class="col-md-offset-3 col-md-9"> 
                               <input type="hidden" name="form_dimension_id" value="{{$form_dimension_edit->id}}">  
                                <button class="btn btn-info" type="submit">
                                    <i class="ace-icon fa fa-check bigger-110"></i> Update
                                </button>

                                &nbsp; &nbsp; &nbsp;
                                <button class="btn" type="reset">
                                    <i class="ace-icon fa fa-undo bigger-110"></i> Reset
                                </button>
                            </div>
                        </div>
                        <!-- /.row --> 
                    </form> 
                    <!-- PAGE CONTENT ENDS -->
                </div>
                <!-- /.col -->
        
          
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

@endsection