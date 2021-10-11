<div class="row">
    	
	<div class="col">
		<br>
		<form class="form-horizontal" id="itemForm" role="form" method="post">
	    	<div class="row">
	    		<div class="offset-3 col-6">
				    <input type="hidden" name="_token" value="{{ csrf_token() }}" />
				    <div class="row">
		                <div class="col-md-12 ml-auto mr-auto">
		                    @php
		                    	if(isset($process) && $process != null){
		                    		$readonly = 'readonly';
		                    	}else{
		                    		$readonly = '';
		                    	}
		                    @endphp
		                    <div class="form-group has-float-label has-required select-search-group">
		                       {{ Form::select('module', module_name(),$process->module??'HR', ['id'=>'module', 'class'=> 'form-control select-search no-select', 'data-validation'=>'required', 'placeholder'=>'Choose Module', $readonly]) }}
		                        <label for="module">Module</label> 
		                    </div>
		                </div>
		                
		                <div class="col-md-12 ml-auto mr-auto">
		                    
		                    <div class="form-group has-float-label has-required">
		                        <input type="text" name="name" id="process-name" class="form-control" placeholder="Enter process name" value="{{ $process->name??''}}" required="required" autocomplete="off" {{ $readonly }}>
		                        <label for="process-name">Process Name</label> 
		                    </div>
		                </div>
		            </div>
		            {{-- <div class="row">
		                <div class="col-md-12 ml-auto mr-auto">
		                    
		                    <div class="form-group has-float-label has-required">
		                        <input type="text" name="label_name[]" id="labelname1" class="form-control" placeholder="Enter label name" value="" required="required">
		                        <label for="labelname1">Label Name</label> 
		                    </div>
		                </div>
		                <div class="col-md-12 ml-auto mr-auto">
		                    
		                    <div class="form-group has-float-label has-required select-search-group">
		                       {{ Form::select('min_designation', $designation,'', ['id'=>'mindesignation', 'class'=> 'form-control select-search no-select filter1', 'data-validation'=>'required', 'placeholder'=>'Choose Min Designation']) }}
		                        <label for="mindesignation">Min Designation</label> 
		                    </div>
		                </div>
		                <div class="col-md-12 ml-auto mr-auto">
		                    
		                    <div class="form-group has-float-label has-required select-search-group">
		                       {{ Form::select('max_designation', $designation,'', ['id'=>'maxdesignation', 'class'=> 'form-control select-search no-select filter1', 'data-validation'=>'required', 'placeholder'=>'Choose Max Designation']) }}
		                        <label for="maxdesignation">Max Designation</label> 
		                    </div>
		                </div>
		            </div>
		            <div class="form-group mb-2">
		              <label for="" class="m-0 fwb">Final Stage <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Employee Type approval final step marking" class="btn btn-sm pl-0 pr-0" ><i class="fa fa-info-circle" style="font-size: 22px;"></i></a></label>
		              <hr class="mt-2">
		              	<div class="row">
		                
		                  <div class="col pr-0">
		                    @foreach($emp_type as $key=>$emp)
		                    <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline inline">
		                      <input type="checkbox" name="emp_type[]" class="custom-control-input bg-primary" value="{{ $key }}" id="label-{{$key}}">
		                      <label class="custom-control-label" for="label-{{$key}}"> {{ $emp }} </label>
		                    </div>
		                    @endforeach
		                  </div>
		                
		              	</div>
		            </div> --}}
		                                             
				</div>
	    	</div>
			<div class='row'>
	            <div class='col-sm-12 table-wrapper-scroll-y table-custom-scrollbar'>
	                <table class="table table-bordered table-hover table-fixed table-head" id="itemList">
	                    <thead>
	                        <tr class="text-center active">
	                            <th width="5%" ></th>
	                            {{-- <th width="5%" >Serial</th> --}}
	                            <th width="22%" >Label Name</th>
	                            <th width="15%" >Min Designation</th>
	                            <th width="15%" >Max Designation</th>
	                            <th width="20%" >Final Stage <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Employee Type approval final step marking" class="btn btn-sm pl-0 pr-0" ><i class="fa fa-info-circle" style="font-size: 22px;"></i></a></th>
	                        </tr>
	                    </thead>
	                    <tbody class="xyz-body">
	                    	<tr id="itemRow_0">
                                <td class="right-btn">
                                    <a class="btn btn-sm btn-outline-primary arrows-alt" data-toggle="tooltip" data-placement="top" title="" data-original-title='Right Click Action'><i class="las la-arrows-alt"></i></a>
                                    <div class="context-menu" id="context-menu-file-" style="display:none;position:absolute;z-index:1;">
                                        <ul>
                                          <li>
                                            <a class="textblack arrows-context add-arrows" data-catid=""><i class="las la-cart-plus"></i> Add Row</a>
                                          </li>
                                          <li>
                                            <a class="textblack arrows-context remove-arrows"  data-catid="" ><i class="las la-trash"></i> Remove Row</a>
                                          </li>
                                          
                                        </ul>
                                    </div>

                                </td>
                                {{-- <td>1</td> --}}
                                <td>
                                    <input type="text" name="label_name[]" id="labelname_0" class="form-control labelname" placeholder="Enter label name" value="" required="required" autocomplete="off">
                                </td>
                                <td>
                                  	{{ Form::select('min_designation[]', $designation,'', ['id'=>'mindesignation_0', 'class'=> 'form-control filter1', 'data-validation'=>'required', 'placeholder'=>'Choose Min Designation']) }}
                                </td>
                                <td>
                                  	{{ Form::select('max_designation[]', $designation,'', ['id'=>'maxdesignation_0', 'class'=> 'form-control select-search no-select filter1', 'data-validation'=>'required', 'placeholder'=>'Choose Max Designation']) }}
                                </td>
                                <td>
                                	<div class="row">
		                
					                  <div class="col pr-0">
					                    @foreach($emp_type as $key=>$emp)
					                    <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline inline">
					                      <input type="checkbox" name="emp_type0[]" class="custom-control-input bg-primary" value="{{ $key }}" id="label0-{{$key}}">
					                      <label class="custom-control-label" for="label0-{{$key}}"> {{ $emp }} </label>
					                    </div>
					                    @endforeach
					                  </div>
					                
					              	</div>
                                </td>
                            </tr>
	                    </tbody>
	                </table>

	            </div>
	        </div>
	        <div class="form-group">
	            <button type="button" class="btn btn-outline-primary pull-right" onclick="changeSaveApproval()"><i class="fa fa-save"></i> Save</button>
	        </div>
		</form>
	</div>
</div>