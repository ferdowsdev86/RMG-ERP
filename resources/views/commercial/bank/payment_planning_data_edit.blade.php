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
                <li class="active">Payment Planning</li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="page-content"> 
            <div class="page-header">
                <h1>Commercial <small><i class="ace-icon fa fa-angle-double-right"></i>Payment Planning Edit Data</small></h1>
            </div>
        @include('inc.message')
            <div class="space-10"></div>
            
            {{Form::open(["url"=>"commercial/bank/updatePlanningData", "class"=>"form-horizontal col-xs-12"])}}
                        <div class="row">
                        <div class="col-md-5">
                            <div class="form-group">
                                <label class=" col-sm-6 control-label no-padding-right" for="product" >Export Entry ID</label>

                                <div class="col-sm-6">

                                   <select class="col-xs-11" id="expid" name="expid" >
                                      <?php foreach($file_id as $files) {?>
                                        <?php if($files->cm_file_id == $data->expfile_id){
                                            $s = 'selected';
                                        }else{
                                          $s='';
                                        }?>
                                       <option value="{{$files->cm_file_id}}" {{ $s }}>{{$files->file_no}}
                                       </option>
                                       <?php } ?>
                                   </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class=" col-sm-6 control-label no-padding-right" for="product" >Import Entry ID</label>

                                <div class="col-sm-6">
                                   <select class="col-xs-11" id="impid" name="impid">
                                       <?php foreach($file_id as $files) {?>
                                        <?php if($files->cm_file_id == $data->expfile_id){
                                            $s = 'selected';
                                        }else{
                                          $s='';
                                        }?>
                                       <option value="{{$files->cm_file_id}}" {{ $s }}>{{$files->file_no}}
                                       </option>
                                       <?php } ?>
                                   </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class=" col-sm-6 control-label no-padding-right" for="product" >Planning Code</label>

                                <div class="col-sm-6">
                                   <input class="col-xs-11" type="text" name="planning_code" id="planning_code" value="{{$data->planning_code}}">
                                </div>
                            </div>
                            <input type="hidden" name="planning_id" id="planning_id" value="{{$data->id}}">
                        </div>    
                        </div>
                        <div class="space-30"></div>

                          <div class="col-md-offset-3 col-md-9">
                              <button class="btn btn-info" type="submit">
                                  <i class="ace-icon fa fa-check bigger-110"></i> Submit
                              </button>

                              &nbsp; &nbsp; &nbsp;
                              <button class="btn" type="reset">
                                  <i class="ace-icon fa fa-undo bigger-110"></i> Reset
                              </button>
                          </div>
                      
        </form>
                                  



            {{-- page content end --}}
        </div>
    </div>
</div>

@endsection