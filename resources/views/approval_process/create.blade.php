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
                      @if(isset($process) && $process != null)
                       <input type="text" name="module" id="module" class="form-control" placeholder="Enter module name" value="{{ $process->module??''}}" required="required" autocomplete="off" {{ $readonly }}>
                      @else
                       {{ Form::select('module', module_name(),$process->module??'HR', ['id'=>'module', 'class'=> 'form-control select-search no-select', 'data-validation'=>'required', 'placeholder'=>'Choose Module', $readonly]) }}
                      @endif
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
		                                             
					</div>
	    	</div>
			<div class='row'>
	            <div class='col-sm-12 table-wrapper-scroll-y table-custom-scrollbar'>
	                <table class="table table-bordered table-hover table-fixed table-head" id="itemList">
	                    <thead>
	                        <tr class="text-center active">
	                            <th width="5%" ></th>
	                            <th width="22%" >Label Name</th>
	                            <th width="15%" >Min Designation</th>
	                            <th width="15%" >Max Designation</th>
	                            <th width="15%" >Status</th>
	                            <th width="15%" >Access Employee Type</th>
	                            <th width="20%" >Final Stage <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Employee Type approval final step marking" class="btn btn-sm pl-0 pr-0" ><i class="fa fa-info-circle" style="font-size: 22px;"></i></a></th>
	                        </tr>
	                    </thead>
	                    <tbody class="xyz-body">
	                    	@if(isset($process) && $process != null)
	                    	@foreach($process->process_label as $p)
	                    	@php
	                    		$rowNo = $process->id.$p->id.$p->serial;
	                    	@endphp
	                    	<tr id="itemRow_{{ $rowNo }}">
                          <td class="right-btn">
                              <a class="btn btn-sm btn-outline-primary arrows-alt" data-toggle="tooltip" data-placement="top" title="" data-original-title='Right Click Action'><i class="las la-arrows-alt"></i></a>
                              <div class="context-menu" id="context-menu-file-" style="display:none;position:absolute;z-index:1;">
                                  <ul>
                                    <li>
                                      <a class="textblack arrows-context add-arrows" data-catid=""><i class="las la-cart-plus"></i> Add Row</a>
                                    </li>
                                    
                                  </ul>
                              </div>
                          </td>
                          
                          <td>
                          	<input type="hidden" name="old_label_id[]" value="{{ $p->id }}">
                          	<input type="hidden" name="old_rowid[]" value="{{ $rowNo }}">
                              <input type="text" name="old_label_name[]" id="labelname_{{ $rowNo }}" class="form-control labelname" placeholder="Enter label name" value="{{ $p->label_name }}" required="required" autocomplete="off">
                          </td>
                          <td>
                            	{{ Form::select('old_min_designation[]', $designation,$p->min_designation, ['id'=>'mindesignation_'.$rowNo, 'class'=> 'form-control filter1', 'data-validation'=>'required', 'placeholder'=>'Choose Min Designation']) }}
                          </td>
                          <td>
                            	{{ Form::select('old_max_designation[]', $designation,$p->max_designation, ['id'=>'maxdesignation_'.$rowNo, 'class'=> 'form-control select-search no-select filter1', 'data-validation'=>'required', 'placeholder'=>'Choose Max Designation']) }}
                          </td>
                          <td>
                          	<div class="iq-card-body">
		                          <div class="custom-control custom-radio custom-radio-color-checked inline">
		                              <input type="radio" id="active_{{$rowNo}}" name="old_status{{$rowNo}}" class="custom-control-input bg-success" @if($p->status == '1') checked @endif>
		                              <label class="custom-control-label" for="active_{{$rowNo}}"> Active </label>
		                          </div>
		                          &nbsp;
		                          <div class="custom-control custom-radio custom-radio-color-checked inline">
		                              <input type="radio" id="inactive_{{$rowNo}}" name="old_status{{$rowNo}}" class="custom-control-input bg-danger" @if($p->status == '0') checked @endif>
		                              <label class="custom-control-label" for="inactive_{{$rowNo}}"> Inactive </label>
		                          </div>
		                           
		                        </div>
                          </td>
                          
                          <td>
                          	<div class="access_label">
					                    @foreach($emp_type as $key=>$emp)
					                    <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
					                    	
					                      <input type="checkbox" name="old_access_emp_type{{ $rowNo }}[]" class="custom-control-input bg-primary" value="{{ $key }}" id="accesslabel{{ $rowNo }}-{{$key}}" checked>
					                      <label class="custom-control-label" for="accesslabel{{ $rowNo }}-{{$key}}"> {{ $emp }} </label>
					                    </div>
					                    @endforeach
						              	</div>
                          </td>
                          <td>
                          	<div class="final_label">
					                    @foreach($emp_type as $key=>$emp)
					                    <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
					                      <input type="checkbox" name="old_approval_emp_type{{ $rowNo }}[]" class="custom-control-input bg-primary" value="{{ $key }}" id="label{{ $rowNo }}-{{$key}}">
					                      <label class="custom-control-label" for="label{{ $rowNo }}-{{$key}}"> {{ $emp }} </label>
					                    </div>
					                    @endforeach
						              	</div>
                          </td>
                        </tr>
	                    	@endforeach
	                    	@endif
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
                          	<div class="iq-card-body">
		                          <div class="custom-control custom-radio custom-radio-color-checked inline">
		                              <input type="radio" id="active_0" name="status0" class="custom-control-input bg-success" checked value="1">
		                              <label class="custom-control-label" for="active_0"> Active </label>
		                          </div>
		                          &nbsp;
		                          <div class="custom-control custom-radio custom-radio-color-checked inline">
		                              <input type="radio" id="inactive_0" name="status0" class="custom-control-input bg-danger" value="0">
		                              <label class="custom-control-label" for="inactive_0"> Inactive </label>
		                          </div>
		                           
		                        </div>
                          </td>
                          <td>
                          	<div class="access_label">
					                    @foreach($emp_type as $key=>$emp)
					                    <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
					                      <input type="checkbox" name="access_emp_type0[]" class="custom-control-input bg-primary" value="{{ $key }}" id="accesslabel0-{{$key}}" checked>
					                      <label class="custom-control-label" for="accesslabel0-{{$key}}"> {{ $emp }} </label>
					                    </div>
					                    @endforeach
						              	</div>
                          </td>
                          <td>
                          	<div class="final_label">
					                    @foreach($emp_type as $key=>$emp)
					                    <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
					                      <input type="checkbox" name="approval_emp_type0[]" class="custom-control-input bg-primary" value="{{ $key }}" id="label0-{{$key}}">
					                      <label class="custom-control-label" for="label0-{{$key}}"> {{ $emp }} </label>
					                    </div>
					                    @endforeach
						              	</div>
                          </td>
                        </tr>
	                    </tbody>
	                </table>

	            </div>
	        </div>
	        <div class="form-group">
	        	@if(isset($process))
	            <button type="button" class="btn btn-outline-primary pull-right" onclick="changeUpdateApproval()"><i class="fa fa-save"></i> Change</button>
	          @else
	            <button type="button" class="btn btn-outline-primary pull-right" onclick="changeSaveApproval()"><i class="fa fa-save"></i> Save</button>
	          @endif
	        </div>
		</form>
	</div>
</div>