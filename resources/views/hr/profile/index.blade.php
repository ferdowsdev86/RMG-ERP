@extends('hr.layout')
@section('title', $info->as_name.' Information')
@section('main-content')
@push('css')
<style type="text/css">
table{
  border-collapse: collapse;
  width: 100%;
}

table td, table th {
  border: 1px solid #ffebbb;
  padding: 6px;
  text-align: center;
}

table tr:nth-child(even){background-color: #f2f2f2;}
.nav-tabs li {
    width: auto;
}


table th {
  padding-top: 8px;
  padding-bottom: 8px;
  background-color: #ffebbb;
  color: #393939;
}

.fc-prev-button, .fc-next-button, .fc-today-button{display: none;}
.progress[data-percent]:after {
    display: none;
}

.btn {
	border-radius: 2px;
}
.user-details-block .user-profile {
    margin-top: -85px !important;
    width: 130px;
    height: auto;
    margin: 0 auto;
}
.avatar-130 {
    height: 100%;
    width: 100%;
}
.avatar-130 {
    border-radius: 6% !important;
}
</style>
@endpush

<div  class="main-content">
	<div class="main-content-inner">
		<div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Human Resource</a>
                </li>
                <li>
                    <a href="#">Employee</a>
                </li>
                <li>
                    <a href="{{ url("hr/recruitment/employee/show/$info->associate_id") }}" data-toggle="tooltip" data-placement="top" title="" data-original-title='View Profile' class="font-weight-bold">{{$info->associate_id}}</a>
                </li>
                @if(auth()->user()->canany(['Manage Employee']) || auth()->user()->hasRole('Super Admin'))
                <li class="top-nav-btn">
                    @php 
                        $act_page = ''; 
                        $associate_id = $info->associate_id;
                    @endphp
                    @include('hr.common.emp_profile_pagination')

                </li>
                @endif
            </ul>
 
        </div>
        <div class="profile-info-section">
        	{{-- <employee-info></employee-info> --}}
        </div>
        <div class="row">
      		<div class="col-4">
		        <div class="iq-card iq-card-block iq-card-stretch iq-card-height iq-user-profile-block" style="height: calc(100% - 80px);">
		            <div class="iq-card-body">
		               <div class="user-details-block">
		                  <div class="user-profile text-center">
		                        <img class="avatar-130 img-fluid" src="{{ emp_profile_picture($info) }} ">
		                     
		                  </div>
		                  <div class="text-center mt-3">
		                     <h2><strong>{{ $info->as_name }}</strong></h2>
		                     <p class="mb-0">{{ $info->hr_designation_name }}, {{ $info->hr_department_name }}</p>
		                     <p class="">{{ $info->hr_unit_name }}</p>
		                  	 <p class="mb-0">Associate ID: {{ $info->associate_id }} </p>
		                     <p class="">Today's Status: 
		                     	@if($info->as_status == 1)
									 @if($status['status']==2)
									    <span class="label label-warning "> Leave </span>
									    <span class="label label-success "> {{ $status['type'] }} </span>
									 @elseif($status['status']==1)
									    <span class="label label-success"> Present </span>
									 @else
									    <span class="label label-danger "> Absent </span>
									 @endif
								@elseif($info->as_status == 6)
									<span class="label label-success"> Maternity </span>
								@endif
							 </p>
							 <div class="buttons mt-3">
			                	@if(auth()->user()->canany(['Manage Employee']) || auth()->user()->hasRole('Super Admin'))
				                    <div class="btn-group"> 
				                        

				                        <a  href='{{url("hr/recruitment/employee/pdf/$info->associate_id")}}' target="_blank" data-toggle="tooltip" data-placement="top" title="" data-original-title='Download Employee Profile'  style="border-radius: 2px !important; padding: 4px; "><i class="fa fa-file-pdf-o bigger-120"></i> Get PDF</a> 
				                        
				                    </div>
			                    @endif
			                </div>
		                  </div>
		               </div>
		            </div>
		        </div>
      		</div>
  			<div class="col-lg-8">
  				<div class="iq-card iq-card-block iq-card-stretch iq-card-height">
		            <div class="iq-card-body">
		            	<div class="row">
		            		<div class="col-12">
		            			<div class="progress pos-rel" data-percent="{{$per_complete}}%">
									<div class="progress-bar" style="width:{{$per_complete}}%;">This profile is {{$per_complete}}% complete.</div>
								</div>
		            		</div>
		            		<div class="col-6">
								<div class="profile-user-info adv-info">
											
									<div class="profile-info-row">
										<div class="profile-info-name"> Gender </div>
										<div class="profile-info-value">
											<span> {{ $info->as_gender }} </span>
										</div>
									</div>

									<div class="profile-info-row">
										<div class="profile-info-name"> Date of Birth </div>
										<div class="profile-info-value">
											<span>
												{{ (!empty($info->as_dob)?(date("d-M-Y",strtotime($info->as_dob))):null) }}
											</span>
										</div>
									</div>
									@if(auth()->user()->canany(['Advance Info List','Manage Employee']) || auth()->user()->hasRole('Super Admin'))
									<div class="profile-info-row">
										<div class="profile-info-name"> Contact  </div>
										<div class="profile-info-value">
											<span> {{ $info->as_contact }} </span>
										</div>
									</div>
									@endif
									<div class="profile-info-row">
										<div class="profile-info-name"> OT Status </div>
										<div class="profile-info-value">
											<span> @if($info->as_ot == 0) Non OT @else OT @endif </span>
										</div>
									</div>


									<div class="profile-info-row">
										<div class="profile-info-name"> Joining Date </div>
										<div class="profile-info-value">
											<span>
												{{ (!empty($info->as_doj)?(date("d-M-Y",strtotime($info->as_doj))):null) }}
											</span>
										</div>
									</div>


									<div class="profile-info-row">
										<div class="profile-info-name"> Status</div>
										<div class="profile-info-value">
											<span>
												@if($info->as_status == 1) 
													Active 
												@else {{emp_status_name($info->as_status)}}@endif 
											</span>
										</div>
									</div>

								</div>
							</div>

							<div class="col-6">
								<div class="profile-user-info adv-info">

									<div class="profile-info-row">
										<div class="profile-info-name"> Type </div>
										<div class="profile-info-value">
											<span> {{ $info->hr_emp_type_name }} </span>
										</div>
									</div>

									<div class="profile-info-row">
										<div class="profile-info-name"> Area </div>
										<div class="profile-info-value">
											<span> {{ $info->hr_area_name }} </span>
										</div>
									</div>

									<div class="profile-info-row">
										<div class="profile-info-name"> Section </div>
										<div class="profile-info-value">
											<span> {{ $info->hr_section_name }} </span>
										</div>
									</div>

									<div class="profile-info-row">
										<div class="profile-info-name"> Sub Section </div>
										<div class="profile-info-value">
											<span> {{ $info->hr_subsec_name }} </span>
										</div>
									</div>

									<div class="profile-info-row">
										<div class="profile-info-name"> Floor </div>
										<div class="profile-info-value">
											<span> {{ $info->hr_floor_name }} </span>
										</div>
									</div>


									<div class="profile-info-row">
										<div class="profile-info-name"> Line </div>
										<div class="profile-info-value">
											<span> {{ $info->hr_line_name }} </span>
										</div>
									</div>


									<div class="profile-info-row">
										<div class="profile-info-name"> Shift </div>
										<div class="profile-info-value">
											<span> {{ $roasterShift!=null?$roasterShift.' (Changed)':$info->as_shift_id.' (Default)' }} </span>
										</div>
									</div>
								</div>
							</div>
							<div class="col-12">
								<div class="profile-info-name">Current Station</div>
								<table class="table">
									<body>
										<tr>
									        <td>Floor</td>
									        <td>Line</td>
									        <td>Start</td>
									        <td>End</td>
									        <td>Changed by</td>
									    </tr>
									    @if($station)
										<tr>
											<td>{{ $station->hr_floor_name }}</td>
											<td>{{ $station->hr_line_name }}</td>
											<td>{{ $station->start_date }}</td>
											<td>{{ $station->end_date }}</td>
											<td>{{ $station->name }}</td>
										</tr>
										@else
										<tr><td colspan="5"> No data found!</td></tr>
										@endif
									</body>
								</table>
							</div>
		            	</div>
		            </div>
		        </div>
  			</div>
      	</div>
	</div>
</div>
  
@endsection