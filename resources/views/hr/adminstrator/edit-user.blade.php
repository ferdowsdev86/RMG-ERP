@extends('hr.layout')
@section('title', 'Edit Users '. $user->name)
@push('css')
	<style type="text/css">
		.btn-special{
			border: 1px solid #089eaf;
			border-radius: 20px;
			padding: 2px 15px;
			color: #089eaf;
			text-transform: uppercase;
		}
		.btn-special:hover{
			color: #fff;
			background: #089eaf;
		}
		#team_data_table .select2-container{width:100% !important;}
	</style>

@endpush
@section('main-content')
   <div class="breadcrumbs ace-save-state" id="breadcrumbs">
	  <ul class="breadcrumb">
		  <li>
			 <a href="/"><i class="ace-icon fa fa-home home-icon"></i>Human Resource</a>
		  </li>
		  <li>
			  <a href="#">Administrator</a>
		  </li>
		  <li>
			  <a href="#">{{$user->name}}</a>
		  </li>
		  <li class="active">Edit</li>
		  <li class="top-nav-btn">
			  <a href="{{url('hr/adminstrator/user/create')}}" class="btn btn-sm btn-primary pull-right"> Add User</a>
		  </li>
	  </ul><!-- /.breadcrumb -->
  </div>
  @include('inc/message')


	<div class="row">
		<div class="col-md-12">
<!--			<div class="row justify-content-center">-->
			<div class="row">
				<div class="col-sm-3 " style="margin-top: 85px;">

					<form class="needs-validation" novalidate method="post" action="{{url('hr/adminstrator/user/update/'.$user->id)}}">
						<div class="panel">
							<div class="panel-body" style="height: 140px;">
								<div class="user-details-block" style="top: -85px;position: relative;">
									<div class=" text-center mt-0" >
										@if($user->employee)
										<img id="avatar" class="avatar-130 img-fluid" src="{{ emp_profile_picture($user->employee) }} " >
										@else
										<img id="avatar" class="avatar-130 img-fluid" src="{{ asset('assets/images/user/09.jpg') }} " >
										@endif
									</div>
									<div class="text-center mt-3">
										<h4><b id="emp-name">{{ $user->name }}</b></h4>
										<p class="mb-0" id="designation">
										{{ $user->email }}</p>

									</div>
									<form class="needs-validation" novalidate method="post" action="{{url('hr/adminstrator/user/update/'.$user->id)}}">
										@csrf
										<div class="panel">
											<!-- <div class="panel-heading text-center">
												<h6>Password</h6>
											</div> -->
											<div class="panel-body">
												<div class="form-group has-float-label">
														<label  for="password">Reset Password<span class="text-danger">*</span></label>
														<input type="text" id="password" name="password" placeholder="Change Password"  class="form-control" required  />
														<div class="invalid-feedback">
															Please enter password!
														</div>
													</div>
													<div class="form-group text-center">
													<button class="btn btn btn-special btn-100" type="submit">Reset</button>
												</div>
											</div>
										</div>
									</form>
								</div>
							</div>
						</div>
					</form>
				</div>

				<div class="col-sm-9 pl-0 pr-0">
					<form class="needs-validation" novalidate method="post" action="{{url('hr/adminstrator/user/update/'.$user->id)}}">
						@csrf
						<div class="panel" style="min-height: 315px;">
							<div class="panel-heading text-center">
								<h6>Info</h6>
							</div>
							<div class="panel-body">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group has-float-label select-search-group">
                                            @if($user->associate_id)
                                                <input name="associate_id" type="text" class="form-control"  value="{{ $user->associate_id }}" readonly>
                                            @else
                                                {{ Form::select('associate_id', [], null, ['placeholder'=>'Select Associate ID', 'id'=>'associate_id', 'class'=> 'associates form-control']) }}
                                            @endif
                                            <label  for="associate_id"> Associate's ID </label>
                                            <div class="invalid-feedback">
                                                Please select associate id!
                                            </div>
                                        </div>
                                        <div class="form-group has-float-label has-required">
                                            <label  for="name"> Name</label>
                                            <input type="text" id="name" name="name" placeholder="Enter name" class="form-control"  value="{{ $user->name }}" required>
                                            <div class="invalid-feedback">
                                                Please enter name!
                                            </div>
                                        </div>
                                        <div class="form-group has-float-label has-required">
                                            <label  for="associate_id"> Email</label>
                                            <input type="text" id="email" name="email" placeholder="Email Address"  value="{{ $user->email }}" class="form-control" required  />
                                            <div class="invalid-feedback">
                                                Please enter email address!
                                            </div>
                                        </div>
                                        <div class="form-group has-float-label select-search-group has-required">
                                            {!! Form::select('role[]', $roles, $role, ['class' => 'form-control', 'required' => 'required', 'multiple']) !!}
                                            <label  for="role"> Role </label>
                                            <div class="invalid-feedback pt-40">
                                                Please select a role!
                                            </div>
                                        </div>
                                        @if(isset($user->employee))
                                            <div class="form-group has-float-label select-search-group has-required">
                                                {{ Form::select('reporting_to', [$user->employee->reporting_to=>$user->employee->reporting_to], $user->employee->reporting_to, ['placeholder'=>'Select Associate\'s ID', 'id'=>'reporting', 'class'=> 'associates form-control', 'required'=>'required']) }}
                                                <label  for="reporting"> Reporting Supervisor </label>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-sm-4">
                                    	<div class="form-group has-float-label select-search-group">
                                            {!! Form::select('cost_center', $cost_center, $user->cost_centre_id, ['class' => 'form-control cost_center', 'placeholder' => 'Select Cost Center']) !!}
                                            <label  for="cost_center"> Cost Center</label>
                                            <div class="invalid-feedback pt-40">
                                                Please select a cost center!
                                            </div>
                                        </div>
                                        <div class="form-group has-float-label select-search-group">
                                            {!! Form::select('departments[]', $departments, $user_assign_departments, ['class' => 'form-control department', 'id' => 'departments', 'multiple']) !!}
                                            <label  for="department"> Departments</label>
                                            <div class="invalid-feedback pt-40">
                                                Please select a Departments!
                                            </div>
                                        </div>

                                    	<div class="form-group has-float-label select-search-group">
                                            {!! Form::select('warehouses[]', $warehouses, $user_assign_warehouse, ['class' => 'form-control warehouses', 'multiple']) !!}
                                            <label  for="warehouses"> Warehouses</label>
                                            <div class="invalid-feedback pt-40">
                                                Please select a warehouses!
                                            </div>
                                        </div>
                                        <div class="form-group has-float-label select-search-group">
                                            {!! Form::select('sections[]', $user_sections, $user_assign_sections, ['class' => 'form-control sections', 'id' => 'sections', 'multiple']) !!}
                                            <label  for="sections"> Sections</label>
                                            <div class="invalid-feedback pt-40">
                                                Please select a Sections!
                                            </div>
                                        </div>

                                        <div class="form-group has-float-label">
                                            <label  for="iou_limit"> IOU Limit Amount (BDT)</label>
                                            <input type="text" id="iou_limit" name="iou_limit"   value="{{ $user->iou_limit }}" class="form-control text-right" placeholder="0" min="0" />

                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group text-center">
                                            <button class="btn btn btn-special btn-100" type="submit">Update</button>
                                            <a style="margin-left:20px; color:#089bab;" onclick="printMe('PrintArea')">Generate QR Code </a>
                                            <div class="generate_qr hide" id="PrintArea" style=" float:right;">
                                            	@php
							                        $url = "https://chart.googleapis.com/chart?cht=qr&chl=".$user->associate_id."&chs=50x50&choe=UTF-8&chld=L|2";
							                    @endphp
							                    <img src="{{ $url }}" rel="nofollow" alt="qr code" style="height: 150px;">
							                    <p style="font-weight:bold; margin-left:15px; font-size:20px">{{ $user->name }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
						</div>
					</div>
                        <div class="form-group " style="display: none">
                            <label  for="roles" ><b>Unit</b> </label>
                            <br>
                            @php
                                $unit_permission = [];
                                if($user->unit_permissions){
                                   $unit_permission =  explode(",",$user->unit_permissions);
                                }
                            @endphp
                            @foreach($units as $key => $unit)
                                <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
                                    <input class="custom-control-input bg-success" type="checkbox" value="{{ $unit->hr_unit_id }}" name="unit_permissions[]"  @if(in_array($unit->hr_unit_id, $unit_permission)) checked  @endif>
                                    <label class="custom-control-label">
                                        {{ $unit->hr_unit_short_name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
					</form>


				</div>

				<!-- <div class="col-sm-3 " style="margin-top: 85px;">

				</div> -->
			</div>
		</div>


		<div class="col-md-12 " style="padding-right: 15px;">
			<form class="needs-validation" novalidate method="post" action="{{url('hr/adminstrator/user/update/'.$user->id)}}">
				@csrf
                <div class="form-group has-float-label select-search-group" style="display: none">
                    {!! Form::select('sections[]', $user_sections, $user_assign_sections, ['multiple']) !!}
                    <label  for="sections"> Sections</label>
                    <div class="invalid-feedback pt-40">
                        Please select a Sections!
                    </div>
                </div>
				<div class="panel" style="min-height: 400px;">
					<div class="panel-heading text-center">
						<h6>Permission</h6>
					</div>
					<div class="panel-body">
						<div class="row">
							<div class="col-sm-2 pr-0">
							  <div class="form-group ">
								 <label  for="roles" ><b>Unit</b> </label>
								 <br>
								 @php
									$unit_permission = [];
									if($user->unit_permissions){
									   $unit_permission =  explode(",",$user->unit_permissions);
									}
								 @endphp
								 @foreach($units as $key => $unit)
								 <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
									<input class="custom-control-input bg-success" type="checkbox" value="{{ $unit->hr_unit_id }}" id="unit{{ $unit->hr_unit_id }}" name="unit_permissions[]"  @if(in_array($unit->hr_unit_id, $unit_permission)) checked  @endif>
									<label class="custom-control-label" for="unit{{ $unit->hr_unit_id }}">
									{{ $unit->hr_unit_short_name }}
									</label>
								 </div>
								 @endforeach
							  </div>

							</div>
							<div class="col-sm-2">

							  <div class="form-group ">
								 <label  for="roles" ><b>Location</b> </label>
								 <br>
								 @php
									$location_permission = [];
									if($user->location_permission){
									   $location_permission =  explode(",",$user->location_permission);
									}
								 @endphp
								 @foreach($locations as $key => $location)
								 <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
									<input class="custom-control-input bg-success" type="checkbox" value="{{ $location->hr_location_id }}" id="location{{ $location->hr_location_id }}" name="location_permission[]"  @if(in_array($location->hr_location_id, $location_permission)) checked  @endif>
									<label class="custom-control-label" for="location{{ $location->hr_location_id }}">
									{{ $location->hr_location_name }}
									</label>
								 </div>
								 @endforeach
							  </div>

							</div>
							
							<!-- GSL Unit Permission -->
							<div class="col-sm-2">
								<div class="form-group">
									<label for="roles"><b>GSL Unit</b></label>

									<!-- Check All -->
									<div class="custom-control custom-checkbox custom-checkbox-color-check">
										<input type="checkbox" class="custom-control-input bg-success" id="select_all_gsl">
										<label class="custom-control-label" for="select_all_gsl">Check All</label>
									</div>

									<!-- Scrollable List -->
									<div class="card card-body px-0 pt-0 mt-0" style="height: 260px; overflow:scroll;">
										@php
											$gsl_unit_permissions = [];
											if ($user->gsl_unit_permissions) {
												$gsl_unit_permissions = explode(",", $user->gsl_unit_permissions);
											}
										@endphp

										@foreach($gsl_units as $gsl_unit)
											<div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
												<input
													type="checkbox"
													class="custom-control-input bg-success select_data_gsl"
													value="{{ $gsl_unit->id }}"
													id="gsl_unit{{ $gsl_unit->id }}"
													name="gsl_unit_permissions[]"
													@if(in_array($gsl_unit->id, $gsl_unit_permissions)) checked @endif
												>
												<label class="custom-control-label" for="gsl_unit{{ $gsl_unit->id }}">
													{{ $gsl_unit->unit_name }}
												</label>
											</div>
										@endforeach
									</div>
								</div>
							</div>
							
							<div class="col-sm-3">
							  	<div class="form-group ">
									<div class="">
										<label  for="roles" ><b>Buyer</b> </label>
										<div class="custom-control custom-checkbox custom-checkbox-color-check">
											<input type="checkbox" class="custom-control-input bg-success" id="select_all" onchange="check_all()">
											<label class="custom-control-label" for="select_all">Check All</label>
										</div>
									</div>
									<div class="card card-body px-0 pt-0 mt-0" style="height: 260px;overflow:scroll;">
										@php
											$buyer_permissions = [];
											if($user->buyer_permissions){
											$buyer_permissions =  explode(",",$user->buyer_permissions);
											}
										@endphp
										@foreach($buyers as $key => $buyer)
										<div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
											<input class="custom-control-input bg-success select_data" onchange="on_check_all_item_checked_check_all()" type="checkbox" value="{{ $buyer->b_id }}" id="buyer{{ $buyer->b_id }}" name="buyer_permissions[]"  @if(in_array($buyer->b_id, $buyer_permissions)) checked  @endif>
											<label class="custom-control-label" for="buyer{{ $buyer->b_id }}">
											{{ $buyer->b_name }}
											</label>
										</div>
										@endforeach
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group col-md-12 has-float-label select-search-group" data-select2-id="3">
								   <select name="team[]" id="team" multiple class="form-control capitalize select-search select2-hidden-accessible"
								   data-select2-id="team" tabindex="-1" aria-hidden="true">
								   <option value="">Select Please </option>
								   @if (!$teams->isEmpty())
									   @foreach ($teams as $key => $value)
									   		@php
												$user_teams = collect($user->user_team)->pluck('id');
											@endphp
										   <option value="{{ $key }}" {{ collect($user_teams)->contains($key) ? 'selected' : '' }}>{{ $value }}</option>
									   @endforeach
								   @endif
								   </select>
								   <label for="team">Team <span class="text-danger">*</span></label>
							   </div>
								<div class="form-group col-md-12 px-0" data-select2-id="3">
								   <table class="table table-bordered" id="team_data_table">
									  <thead>
										 <tr>
											<th>Team</th>
											<th>Team Lead</th>
										 </tr>
									  </thead>
									  <tbody>
										@if (!$user->user_team->isEmpty())
										@foreach ($user->user_team as $key => $team)
										<tr id="row_{{ $team->id }}">
											<td>{{ $team->team_name }} <input type="hidden" name="team_data[{{ $key+1 }}][team_id]" value="{{ $team->id }}" /></td>
											<td>
											   <select name="team_data[{{ $key+1 }}][team_lead]" class="form-control w-100">
												  <option value="">Select Please </option>
												  <option value="1" {{ $team->pivot->team_lead == 1 ? 'selected' : '' }}>Yes</option>
												  <option value="2" {{ $team->pivot->team_lead == 2 ? 'selected' : '' }}>No</option>
											   </select>
											</td>
											</tr>
										@endforeach
									@endif
									  </tbody>
								   </table>
							   </div>
							   <div class="form-group col-md-12 mt-5 text-right">
								<button class="btn btn-special btn-100" type="submit">Update</button>
								</div>
							 </div>

						</div>
					</div>
				</div>
			</form>
		</div>
	</div>


@endsection

@push('js')
<script type="text/javascript">

$(document).on('change', '.user_role', function(){
   if($(this).val() === 'Super Admin')
   {
      $('.unit_permissions,.location_permission').prop('checked',true);
      $('#select_all').prop('checked',true);
   }else{
      $('.unit_permissions,.location_permission').prop('checked',false);
      $('#select_all').prop('checked',false);
   }
   check_all();
});
$(document).on('change', '#team', function(){
	const teams = $('#team').val();
	const data = teams_data.filter(function(value){
	return teams.includes(value.id);
	});
	team_data(data)
// console.log(data);
});
function check_all() {
	console.log('check_all');
    if($('#select_all:checked').length == 1){
        $('.select_data').prop('checked',true);
    }else{
        $('.select_data').prop('checked',false);
    }
    getTeamData();
}

function on_check_all_item_checked_check_all(){
	var total = $('.select_data').length; //count total checkbox
	var total_checked =  $('.select_data:checked').length;//count total checked checkbox
	(total == total_checked) ? $('#select_all').prop('checked',true) : $('#select_all').prop('checked',false);
	getTeamData();
}

function getTeamData()
{
   let buyers = [];
   let teams = [];
   $('.select_data').each(function() {
      if($(this).is(':checked')){
         buyers.push($(this).val());
      }
   });
   if(buyers.length > 0)
   {
      teams_data = [];
      $.ajax({
         url : "{{ url('merch/setup/buyer_wise_team_list') }}",
         type: 'json',
         method: 'post',
         data: {buyers: buyers,_token:"{{ csrf_token() }}"},
         success: function(data)
         {
            let html = '<option>Select Please</option>';
            let team_html = '';
            $.each(data,function(key,value){
               html += `<option value="${key}">${value}</option>`;
               teams.push(key);
               teams_data.push({id:key,name:value});
            });
            $('#team').empty().html(html).trigger('change');
            (teams.length > 0) ? $('#team').val(teams).trigger('change') : $('#team').val(null).trigger('change');
            team_data(teams_data);
         }
      });
   }else{
      $('#team').empty().trigger('change');
      $('#team').val('').trigger('change');
   }
}
function team_data(teams_data)
{
   let team_html = '';
   if (team_data.length > 0) {
      $.each(teams_data,function(key,value){
         team_html += `<tr id="row_${value.id}">
                     <td>${value.name} <input type="hidden" name="team_data[${key}][team_id]" value="${value.id}" /></td>
                     <td>
                        <select name="team_data[${key}][team_lead]" class="form-control">
                           <option value="">Select Please </option>
                           <option value="1">Yes</option>
                           <option value="2" selected>No</option>
                        </select>
                     </td>
                     </tr>`;
      });
      $('#team_data_table tbody').empty().html(team_html);
   }
}
$("#departments").on("change", function (){
    let departments = $(this).val()
    $.get("{{ route('department-sections') }}", {'departments': departments}, function (response){
        let options = ''
        response.forEach(item => {
            options += `<option value="${item.hr_section_id}">${item.department.hr_department_name} - ${item.hr_section_name}</option>`
        })
        $("#sections").html(options)
    })
})

// check_all function for gsl

$(document).ready(function () {
    // When "Check All" is clicked
    $('#select_all_gsl').on('change', function () {
        const isChecked = $(this).is(':checked');
        $('.select_data_gsl').prop('checked', isChecked);
        updateGslCheckAllStatus();
    });

    // When any individual checkbox is clicked
    $(document).on('change', '.select_data_gsl', function () {
        updateGslCheckAllStatus();
    });

    // Initial page load
    updateGslCheckAllStatus();
});

function updateGslCheckAllStatus() {
    const total = $('.select_data_gsl').length;
    const checked = $('.select_data_gsl:checked').length;

    $('#select_all_gsl').prop('checked', total === checked);

    // Add or remove a hidden field to handle empty selection
    if (checked === 0) {
        if ($('#empty_gsl_unit_fallback').length === 0) {
            $('<input>').attr({
                type: 'hidden',
                id: 'empty_gsl_unit_fallback',
                name: 'gsl_unit_permissions[]',
                value: ''
            }).appendTo('form');
        }
    } else {
        $('#empty_gsl_unit_fallback').remove();
    }
}

</script>
@endpush
