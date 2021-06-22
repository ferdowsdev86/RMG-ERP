<style>.text-bold{font-weight:bold;font-size:14px;}</style>
@php $unit = unit_by_id() @endphp


<div class="col-sm-5">
    <div class="user-details-block benefit-employee">
        <div class="user-profile text-center mt-0">
            <img id="avatar" class="avatar-130 img-fluid" src="{{ emp_profile_picture($employee) }} " onerror="this.onerror=null;this.src='{{ asset("assets/images/user/09.jpg") }}';">
        </div>
        <div class="text-center mt-3">
            <h4><b id="user-name">{{$employee->as_name}} </b></h4>
            <p class="mb-0" id="designation">
                Associate ID: {{$employee->associate_id}} </p>
            <p class="mb-0" >
                Oracle ID: {{$employee->as_oracle_code}} </p>
            <p class="mb-0" >
                  Unit: {{$unit[$employee->as_unit_id]['hr_unit_name']}} </p>
            <p class="mb-0" >
                  Date of Join: {{$employee->as_doj->format('d-m-Y')}} </p>
          </div>
    </div>
    <center>
        <div style="margin-top: 20px">
            <button class="btn btn-sm btn-success" onclick="printDiv('DivIdToPrint')">Print Leave Application</button>
        </div>
    </center>
</div>


<div class="col-sm-7">
    <ul class="speciality-list m-0 p-0">
        <li class="d-flex mb-4 align-items-center">
           <div class="user-img img-fluid"><a href="#" class="iq-bg-primary"><i class="las f-18 la-calendar-day"></i></a></div>
           <div class="media-support-info ml-3">
              <h6>Casual Leave</h6>
              <p class="mb-0">
                <span class="text-danger">Total:</span>  
                <span class="text-bold">{{$balance->casual->total??0}}</span>
                <span class="text-danger">Enjoyed:</span> 
                <span class="text-bold">{{$balance->casual->enjoyed??0}}</span >
                <span class="text-danger">Remained:</span> 
                <span class="text-bold">{{ $balance->casual->total - $balance->casual->enjoyed}}</span></p>
           </div>
        </li>
        <li class="d-flex mb-4 align-items-center">
           <div class="user-img img-fluid"><a href="#" class="iq-bg-warning"><i class="las f-18 la-stethoscope"></i></a></div>
           <div class="media-support-info ml-3">
              <h6>Sick Leave</h6>
              <p class="mb-0">
                <span class="text-danger">Total: </span>  
                <span class="text-bold">{{$balance->sick->total??0}}</span>
                <span class="text-danger">Enjoyed: </span> 
                <span class="text-bold">{{$balance->sick->enjoyed??0}}</span >
                <span class="text-danger">Remained: </span> 
                <span class="text-bold">{{$balance->sick->total - $balance->sick->enjoyed}}</span>
            </p>
           </div>
        </li>

        <li class="d-flex mb-4 align-items-center">
           <div class="user-img img-fluid"><a href="#" class="iq-bg-info"><i class="las f-18 la-dollar-sign"></i></a></div>
           <div class="media-support-info ml-3">
              <h6>Earned Leave</h6>
              <p class="mb-0">
                <span class="text-danger">Total: </span>  
                <span class="text-bold">{{$balance->earned->total??0}}</span>
                <span class="text-danger">Enjoyed: </span> 
                <span class="text-bold">{{$balance->earned->enjoyed??0}}</span >
                <span class="text-danger">Remained: </span> 
                <span class="text-bold">{{$balance->earned->total - $balance->earned->enjoyed}}</span></p>
           </div>
        </li>
        <li class="d-flex mb-4 align-items-center">
           <div class="user-img img-fluid"><a href="#" class="iq-bg-warning"><i class="las f-18 la-gift"></i></a></div>
           <div class="media-support-info ml-3">
              <h6>Special Leave</h6>
              <p class="mb-0">{{ $balance->special??0}}</p>
           </div>
        </li>
     </ul>
</div>


@include('hr/timeattendance/leave_application_form')

