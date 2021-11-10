<div class="row">
	<div class="col-5">
	    <div class="iq-card iq-card-block iq-card-stretch iq-card-height " style="height: calc(100% - 100px; overflow: auto;">
	        <div class="iq-card-body">
	           <div class=" ">
	           	@if($getRecruit->cv != null)
                    <a href='{{ url("$getRecruit->cv") }}' target="_blank"><img class="img-thumbnail" src="{{ $getRecruit->cv }} " style="width: 100%;"></a>
                @else
                	<h2 class="text-center"> No CV Found!</h2>
                @endif
              	</div>
	        </div>
	    </div>
	</div>
	<div class="col-7">
		<div class="iq-card iq-card-block iq-card-stretch iq-card-height">
        	<div class="iq-card-body">
        		<div class="user-details-block">
	              	
	              	<div class="text-center mt-3">
	                
		                <div class="row">
		                	<div class="col">
		                		<div class="profile-user-info adv-info">
		                			<div class=" ">
					                    <img class="avatar-130 img-fluid" src="{{ ($getRecruit->worker_gender == 'Female'?'/assets/images/user/1.jpg':'/assets/images/user/09.jpg') }} ">
					              	</div>
			                		<div class="profile-info-row">
										<div class="profile-info-name"> Name </div>
										<div class="profile-info-value">
											<span> {{ $getRecruit->worker_name }}</span>
										</div>
									</div>
									<div class="profile-info-row">
										<div class="profile-info-name"> Gender </div>
										<div class="profile-info-value">
											<span> {{ $getRecruit->worker_gender }} </span>
										</div>
									</div>

									<div class="profile-info-row">
										<div class="profile-info-name"> Date of Birth </div>
										<div class="profile-info-value">
											<span>
												{{ (!empty($getRecruit->worker_dob)?(date("d-M-Y",strtotime($getRecruit->worker_dob))):null) }}
											</span>
										</div>
									</div>
									
									<div class="profile-info-row">
										<div class="profile-info-name"> Contact  </div>
										<div class="profile-info-value">
											<span> {{ $getRecruit->worker_contact }} </span>
										</div>
									</div>
									<div class="profile-info-row">
										<div class="profile-info-name"> Last Organization </div>
										<div class="profile-info-value">
											<p> {{ $getRecruit->last_org }} </p>
										</div>
									</div>
									<div class="profile-info-row">
										<div class="profile-info-name"> Last Education </div>
										<div class="profile-info-value">
											<p> {{ $levelList[$getRecruit->education_level_id]??'' }} </p>
											<p>{{ $getRecruit->education_institute_name }}</p>
										</div>
									</div>
								</div>
		                	</div>
		                	<div class="col">
		                		<div class="profile-user-info adv-info">
			                		<div class="profile-info-row">
										<div class="profile-info-name"> Unit </div>
										<div class="profile-info-value">
											<span> {{ $unit[$getRecruit->worker_unit_id]['hr_unit_name']??'' }} </span>
										</div>
									</div>
									<div class="profile-info-row">
										<div class="profile-info-name"> Location </div>
										<div class="profile-info-value">
											<span> {{ $location[$getRecruit->location_id]['hr_location_name']??'' }} </span>
										</div>
									</div>
									<div class="profile-info-row">
										<div class="profile-info-name"> Designation </div>
										<div class="profile-info-value">
											<span> {{ $designation[$getRecruit->worker_designation_id]['hr_designation_name']??'' }} </span>
										</div>
									</div>
									<div class="profile-info-row">
										<div class="profile-info-name"> Department </div>
										<div class="profile-info-value">
											<span> {{ $department[$getRecruit->worker_department_id]['hr_department_name']??'' }} </span>
										</div>
									</div>
									
									<div class="profile-info-row">
										<div class="profile-info-name"> Joining Date </div>
										<div class="profile-info-value">
											<span>
												{{ (!empty($getRecruit->worker_doj)?(date("d-M-Y",strtotime($getRecruit->worker_doj))):null) }}
											</span>
										</div>
									</div>
									<div class="profile-info-row">
										<div class="profile-info-name"> Type </div>
										<div class="profile-info-value">
											<span> {{ $empType[$getRecruit->worker_emp_type_id]['hr_emp_type_name']??'' }} </span>
										</div>
									</div>

									<div class="profile-info-row">
										<div class="profile-info-name"> Area </div>
										<div class="profile-info-value">
											<span> {{ $area[$getRecruit->worker_area_id]['hr_area_name']??'' }} </span>
										</div>
									</div>

									<div class="profile-info-row">
										<div class="profile-info-name"> Section </div>
										<div class="profile-info-value">
											<span> {{ $section[$getRecruit->worker_section_id]['hr_section_name']??'' }} </span>
										</div>
									</div>

									<div class="profile-info-row">
										<div class="profile-info-name"> Sub Section </div>
										<div class="profile-info-value">
											<span> {{ $subsection[$getRecruit->worker_subsection_id]['hr_subsec_name']??'' }} </span>
										</div>
									</div>
									<div class="profile-info-row">
										<div class="profile-info-name"> OT Status </div>
										<div class="profile-info-value">
											<span> @if($getRecruit->worker_ot == 0) Non OT @else OT @endif </span>
										</div>
									</div>
								</div>
		                	</div>
		                </div>
		                <hr>
		                <div class="row">
		                	<div class="col">
		                		<div class="profile-info-row">
									<div class="profile-info-name"> Initial Proposed </div>
									<div class="profile-info-value">
										<span> {{ $getRecruit->worker_salary }}</span>
									</div>
								</div>
								
								{{-- @foreach($layer as $l)
                                	@php
                                		$approvalLength = explode(',',$l->approval_emp_type);
                                	@endphp       
									<div class="profile-info-row">
										<div class="profile-info-name"> {{ $l->label_name }} @if(count($approvalLength) > 2)Approve @else Review @endif </div>
										<div class="profile-info-value">
											
											@php $value = ''; @endphp
	                                        @foreach($getRecruit->process as $p)
	                                            @if($l->id == $p->process_id)
	                                            	@php $value = $p->salary; @endphp
	                                            @endif
	                                        @endforeach
	                                        
	                                        @if($value != '')
	                                        <input type="text" name="increment" class="form-control text-right"  value="{{ $value }}" style="width:120px;margin:auto;height:25px;font-size: 11px;" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" data-checked="1" >
	                                        @else
	                                        <p class="text-right">-</p>
	                                        @endif
	                                        
										</div>
									</div>

								@endforeach --}}
								@php $access = 0; $checkerConut = 0;@endphp
								@foreach($layer as $l)
									@php
                                        $approvalLength = explode(',',$l->approval_emp_type);
                                    @endphp
                                	<div class="profile-info-row">
										<div class="profile-info-name"> {{ $l->label_name }} @if(count($approvalLength) > 2)Approve @else Review @endif </div>
										
									
										<div class="profile-info-value">
		                                    @php $showFlag = 0; @endphp
		                                    @foreach($getRecruit->process as $p)
		                                        @if($l->id == $p->process_id)
		                                            @if($p->status == 0 && auth()->user()->canany([$p->permission]))
		                                                @if($access != 1)
		                                                    @php
		                                                    $access = 1;
		                                                    ++$checkerConut;
		                                                    @endphp
		                                                @endif
		                                                <input type="hidden" name="recruit[{{ $getRecruit->worker_id }}][approval]" value="{{ $p->permission }}">

		                                                <input type="hidden" name="recruit[{{ $getRecruit->worker_id }}][id]" value="{{ $getRecruit->worker_id }}">
		                                                <input type="hidden" name="recruit[{{ $getRecruit->worker_id }}][emp_type]" value="{{ $getRecruit->worker_emp_type_id }}">
		                                                
		                                                <input type="hidden" name="recruit[{{ $getRecruit->worker_id }}][app_emp_type]" value="{{ $l->approval_emp_type }}">

		                                                <input id="inc_{{$getRecruit->worker_id}}" type="text" name="recruit[{{ $getRecruit->worker_id }}][amount]" class="form-control text-right recruit-amount" id="" value="{{ $p->salary }}" style="width:120px;margin:auto;height:25px;font-size: 11px;" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" data-checked="1">
		                                                
		                                            @else
		                                                {{ $p->salary }}
		                                            @endif

		                                            @php
		                                                $showFlag = 1;
		                                                break;
		                                            @endphp   
		                                        @endif

		                                    @endforeach
		                                    @if($showFlag == 0)
		                                    <p class="text-right">-</p>
		                                    @endif
	                                    </div>
	                                </div>
                                @endforeach

		                	</div>
		                	<div class="col">
		                		<div class="text-left mt-5" >
		                			<button type="submit" class="btn btn-sm btn-success"><i class="fa fa-save"></i> Approve</button>
		                		</div>
		                	</div>
		                </div>
	              	</div>
	           	</div>
        	
        	</div>
    	</div>
	</div>
	
</div>