@php
    $typeWiseCount = typewise_approval_count();
    $leftCount = $typeWiseCount[5]??0;
    $resignCount = $typeWiseCount[2]??0;
    $maternityCount = maternity_approval_count();
    $leaveCount = leave_approval_count();
    $recruitCount = recruit_approval_count();
    $assessmentCount = assessment_approval_count();
    $countApproval = ($leftCount+$resignCount+$maternityCount+$leaveCount+$recruitCount+$assessmentCount);
@endphp

@if($countApproval > 0)
<ul class="navbar-nav ml-auto navbar-list">

   <li class="nav-item">
       <a href="#" class="search-toggle iq-waves-effect inline">
       {{-- <i class="fa fa-bell"></i> --}}
       <i class="las la-bell icon-28"></i>
       {{-- <i class="lab la-atlassian icon-28"></i> --}}
       <span class="bg-danger @if($countApproval > 0) dots @endif"></span>
       </a>
       <div class="iq-sub-dropdown">
          <div class="iq-card shadow-none m-0">
             <div class="iq-card-body p-0 ">
                <div class="bg-primary p-3">
                  {{-- <a href="{{ url('hr/approval') }}"> --}}
                    <a href="javascript::void(0);">
                   <h5 class="mb-0 text-white">All Approval<small class="badge  badge-light float-right pt-1">{{ $countApproval }}</small></h5>
                  </a>
                </div>
                <!-- Start:: HR Notification Group -->
                @if($countApproval > 0)
                    <div class='w-100'>
                        <h5  class="ml-3 font-weight-bolder">HR</h5>
                        <div class="w-100">

                            @if($leftCount > 0)
                                <a href="{{ url('hr/approval/process/5') }}" class="iq-sub-card" >
                                <div class="media align-items-center">
                                    <div class="">
                                        <i class="las la-user-times icon-28 rounded" styles="font-size:22px !important;"></i>
                                    </div>
                                    <div class="media-body ml-3">
                                        <h6 class="">Left Approval <small class="badge  badge-light float-right pt-1">{{ $leftCount }}</small></h6>

                                    </div>
                                </div>
                                </a>
                            @endif
                            @if($resignCount > 0)
                                <a href="{{ url('hr/approval/process/2') }}" class="iq-sub-card" >
                                <div class="media align-items-center">
                                    <div class="">
                                        <i class="las la-user-minus icon-28 rounded" styles="font-size:22px !important;"></i>
                                    </div>
                                    <div class="media-body ml-3">
                                        <h6 class="">Resign Approval <small class="badge  badge-light float-right pt-1">{{ $resignCount }}</small></h6>

                                    </div>
                                </div>
                                </a>
                            @endif
                            @if($maternityCount > 0)
                                <a href="{{ url('hr/approval/process/6') }}" class="iq-sub-card" >
                                <div class="media align-items-center">
                                    <div class="">
                                        <i class="las la-female icon-28 rounded" styles="font-size:22px !important;"></i>
                                    </div>
                                    <div class="media-body ml-3">
                                        <h6 class="">Maternity Approval <small class="badge badge-light float-right pt-1">{{ $maternityCount }}</small></h6>

                                    </div>
                                </div>
                                </a>
                            @endif
                            @if($leaveCount > 0)
                                <a href="{{ url('hr/approval/process/leave') }}" class="iq-sub-card" >
                                <div class="media align-items-center">
                                    <div class="">
                                        <i class="las la-user-injured icon-28 rounded" styles="font-size:22px !important;"></i>
                                    </div>
                                    <div class="media-body ml-3">
                                        <h6 class="">Leave Approval <small class="badge badge-light float-right pt-1">{{ $leaveCount }}</small></h6>

                                    </div>
                                </div>
                                </a>
                            @endif
                            @if($recruitCount > 0)
                                <a href="{{ url('hr/approval/process/recruitment') }}" class="iq-sub-card" >
                                <div class="media align-items-center">
                                    <div class="">
                                        <i class="las la-user-plus icon-28 rounded" styles="font-size:22px !important;"></i>
                                    </div>
                                    <div class="media-body ml-3">
                                        <h6 class="">Recruitment Approval <small class="badge badge-light float-right pt-1">{{ $recruitCount }}</small></h6>

                                    </div>
                                </div>
                                </a>
                            @endif
                            @if($assessmentCount > 0)
                                <a href="{{ url('hr/approval/process/assessment') }}" class="iq-sub-card" >
                                <div class="media align-items-center">
                                    <div class="">
                                        <i class="las la-user-shield icon-28 rounded" styles="font-size:22px !important;"></i>
                                    </div>
                                    <div class="media-body ml-3">
                                        <h6 class="">Recruitment Assessment <small class="badge badge-light float-right pt-1">{{ $assessmentCount }}</small></h6>

                                    </div>
                                </div>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
                <!-- End:: HR Notification Group -->
             </div>
          </div>
       </div>
   </li>
    {{-- <li class="nav-item dropdown">
       <a href="#" class="search-toggle iq-waves-effect">
       <i class="las la-comments"></i>
       <span class="bg-primary count-mail"></span>
       </a>
       <div class="iq-sub-dropdown">
          <div class="iq-card shadow-none m-0">
             <div class="iq-card-body p-0 ">
                <div class="bg-primary p-3">
                   <h5 class="mb-0 text-white">All Messages<small class="badge  badge-light float-right pt-1">5</small></h5>
                </div>
                <a href="#" class="iq-sub-card" >
                   <div class="media align-items-center">
                      <div class="">
                         <img class="avatar-40 rounded" src="{{ asset('assets/images/user/01.jpg') }}" alt="">
                      </div>
                      <div class="media-body ml-3">
                         <h6 class="mb-0 ">Bini Emma Watson</h6>
                         <small class="float-left font-size-12">13 Jun</small>
                      </div>
                   </div>
                </a>
                <a href="#" class="iq-sub-card" >
                   <div class="media align-items-center">
                      <div class="">
                         <img class="avatar-40 rounded" src="{{ asset('assets/images/user/02.jpg') }}" alt="">
                      </div>
                      <div class="media-body ml-3">
                         <h6 class="mb-0 ">Lorem Ipsum Watson</h6>
                         <small class="float-left font-size-12">20 Apr</small>
                      </div>
                   </div>
                </a>
                <a href="#" class="iq-sub-card" >
                   <div class="media align-items-center">
                      <div class="">
                         <img class="avatar-40 rounded" src="{{ asset('assets/images/user/03.jpg') }}" alt="">
                      </div>
                      <div class="media-body ml-3">
                         <h6 class="mb-0 ">Why do we use it?</h6>
                         <small class="float-left font-size-12">30 Jun</small>
                      </div>
                   </div>
                </a>
                <a href="#" class="iq-sub-card" >
                   <div class="media align-items-center">
                      <div class="">
                         <img class="avatar-40 rounded" src="{{ asset('assets/images/user/04.jpg') }}" alt="">
                      </div>
                      <div class="media-body ml-3">
                         <h6 class="mb-0 ">Variations Passages</h6>
                         <small class="float-left font-size-12">12 Sep</small>
                      </div>
                   </div>
                </a>
                <a href="#" class="iq-sub-card" >
                   <div class="media align-items-center">
                      <div class="">
                         <img class="avatar-40 rounded" src="{{ asset('assets/images/user/05.jpg') }}" alt="">
                      </div>
                      <div class="media-body ml-3">
                         <h6 class="mb-0 ">Lorem Ipsum generators</h6>
                         <small class="float-left font-size-12">5 Dec</small>
                      </div>
                   </div>
                </a>
             </div>
          </div>
       </div>
    </li> --}}
</ul>
@endif
