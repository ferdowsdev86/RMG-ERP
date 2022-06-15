@php
// dd(merchandise_approval_notification());


    $typeWiseCount = typewise_approval_count();
    $leftCount = $typeWiseCount[5]??0;
    $resignCount = $typeWiseCount[2]??0;
    $maternityCount = maternity_approval_count();
    $leaveCount = leave_approval_count();
    $recruitCount = recruit_approval_count();
    $assessmentCount = assessment_approval_count();
    // $styleCostingCount = style_costing_approval_count();
    // $styleCostingCount = is_array($styleCostingCount)?$styleCostingCount:[];
    // $orderUnitChangeCount = order_unit_change_approval_count();
    // $orderUnitChangeCount = is_array($orderUnitChangeCount)?$orderUnitChangeCount:[];
    
    $hrGroupCountApproval = ($leftCount+$resignCount+$maternityCount+$leaveCount+$recruitCount+$assessmentCount);

    // $merchandiseGroupCountApproval = count($styleCostingCount) + count($orderUnitChangeCount);
    // $countApproval = ($hrGroupCountApproval+$merchandiseGroupCountApproval);

    $merchandise_notification = merchandise_approval_notification();
    $countApproval = ($hrGroupCountApproval+$merchandise_notification->total_notification);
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
                @if($hrGroupCountApproval > 0)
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

                <!-- Start:: Merchandise Notification Group -->
                @if($merchandise_notification->total_notification > 0)
                <div class='w-100'>
                    <h5 class="ml-3 font-weight-bolder mt-3">Merchandise</h5>
                    <div class="w-100" style="height: 260px;overflow-y:scroll;">
                        <!-- Start :: Order Unit Change Notification -->
                        @if(count($merchandise_notification->order_unit_approval) > 0)
                            @foreach ($merchandise_notification->order_unit_approval as $item)
                                @php
                                $user = '';
                                $stage = $item->process_details->label_name;
                                if ($item->has_process->status == 0){
                                    $badge_color =  'badge-light';
                                    $bg_color = 'bg-warning';
                                    $status =  'Pending';
                                    $user = 'Sent By: '.$item->sender->name;
                                    $user = 'Sent By: '.$item->sender->name;

                                }elseif ($item->has_process->status == 1){
                                    $badge_color =  'badge-success';
                                    $status =  'Approved';
                                    $bg_color = 'bg-success';
                                    $user = 'Approved By: '.$item->approver->name;
                                }else{
                                    $badge_color =  'badge-danger';
                                    $status =  'Rejected';
                                    $bg_color = 'bg-danger';
                                    $user = 'Reject By: '.$item->approver->name;
                                }
                                @endphp
                                    <a href="{{ $item->has_process->status == 0 ? url('merch/order/order-unit-approval-list') : url('merch/orders') }}" class="iq-sub-card" >
                                        <div class="media align-items-center">
                                            <div data-toggle="tooltip" data-placement="top" title="{{$status}}" class="{{$bg_color}}" style="width: 35px; height: 35px;border-radius: 50%;color:white;font-size:14px;display: flex;justify-content: center;align-items: center;">
                                                {{substr($status, 0, 1)}}
                                            </div>
                                            <div class="media-body ml-3">
                                                <h6 class="">@if ($item->buyer)
                                                    <b>{{$item->buyer.' '}}</b>
                                                @endif Order Unit Change <b>(#{{$item->order_code}})</b> Approval</h6>
                                                <div><b>{{$stage}}</b></div>
                                                <div>
                                                    <small class="float-left">{{$user}}</small>
                                                    @if(date('Y-m-d') == date('Y-m-d',strtotime($item->has_process->created_at)))
                                                    <small class="float-right">{{ date('h:i A',strtotime($item->has_process->created_at)) }}</small>
                                                    @else
                                                    <small class="float-right">{{ date('d-m-Y',strtotime($item->has_process->created_at)) }}</small>
                                                    @endif
                                                </div>

                                            </div>
                                        </div>
                                    </a>
                            @endforeach
                        @endif
                        <!-- End :: Order Unit Change Notification -->
                        
                        <!-- Start :: Style Costing Notification -->
                        @if(count($merchandise_notification->order_costing_approval) > 0)
                            @foreach ($merchandise_notification->order_costing_approval as $item)
                                @php
                                $user = '';
                                $stage = $item->process_details->label_name;
                                if ($item->has_process->status == 0){
                                    $badge_color =  'badge-light';
                                    $bg_color = 'bg-warning';
                                    $status =  'Pending';
                                    $user = 'Sent By: '.$item->sender->name;
                                    $user = 'Sent By: '.$item->sender->name;

                                }elseif ($item->has_process->status == 1){
                                    $badge_color =  'badge-success';
                                    $status =  'Approved';
                                    $bg_color = 'bg-success';
                                    $user = 'Approved By: '.$item->approver->name;
                                }else{
                                    $badge_color =  'badge-danger';
                                    $status =  'Rejected';
                                    $bg_color = 'bg-danger';
                                    $user = 'Reject By: '.$item->approver->name;
                                }
                                @endphp
                                    <a href="{{ $item->has_process->status == 0 ? url('merch/order/costing-approval-list') : url('merch/orders') }}" class="iq-sub-card" >
                                        <div class="media align-items-center">
                                            <div data-toggle="tooltip" data-placement="top" title="{{$status}}" class="{{$bg_color}}" style="width: 35px; height: 35px;border-radius: 50%;color:white;font-size:14px;display: flex;justify-content: center;align-items: center;">
                                                {{substr($status, 0, 1)}}
                                            </div>
                                            <div class="media-body ml-3">
                                                <h6 class="">@if ($item->buyer)
                                                    <b>{{$item->buyer.' '}}</b>
                                                @endif Order Costing <b>(#{{$item->order_code}})</b> Approval</h6>
                                                <div><b>{{$stage}}</b></div>
                                                <div>
                                                    <small class="float-left">{{$user}}</small>
                                                    @if(date('Y-m-d') == date('Y-m-d',strtotime($item->has_process->created_at)))
                                                    <small class="float-right">{{ date('h:i A',strtotime($item->has_process->created_at)) }}</small>
                                                    @else
                                                    <small class="float-right">{{ date('d-m-Y',strtotime($item->has_process->created_at)) }}</small>
                                                    @endif
                                                </div>

                                            </div>
                                        </div>
                                    </a>
                            @endforeach
                        @endif
                        <!-- End :: Style Costing Notification -->


                        <!-- Start :: Style Costing Notification -->
                        @if(count($merchandise_notification->style_costing_approval) > 0)
                            @foreach ($merchandise_notification->style_costing_approval as $item)
                                @php
                                $user = '';
                                $stage = $item->process_details->label_name;
                                if ($item->has_process->status == 0){
                                    $badge_color =  'badge-light';
                                    $bg_color = 'bg-warning';
                                    $status =  'Pending';
                                    $user = 'Sent By: '.$item->sender->name;
                                    $user = 'Sent By: '.$item->sender->name;

                                }elseif ($item->has_process->status == 1){
                                    $badge_color =  'badge-success';
                                    $status =  'Approved';
                                    $bg_color = 'bg-success';
                                    $user = 'Approved By: '.$item->approver->name;
                                }else{
                                    $badge_color =  'badge-danger';
                                    $status =  'Rejected';
                                    $bg_color = 'bg-danger';
                                    $user = 'Reject By: '.$item->approver->name;
                                }
                                @endphp
                                    <a href="{{ $item->has_process->status == 0 ? url('merch/style/style-approval-list') : url('merch/style/style_list') }}" class="iq-sub-card" >
                                        <div class="media align-items-center">
                                            <div data-toggle="tooltip" data-placement="top" title="{{$status}}" class="{{$bg_color}}" style="width: 35px; height: 35px;border-radius: 50%;color:white;font-size:14px;display: flex;justify-content: center;align-items: center;">
                                                {{substr($status, 0, 1)}}
                                            </div>
                                            <div class="media-body ml-3">
                                                <h6 class="">@if ($item->buyer)
                                                    <b>{{$item->buyer.' '}}</b>
                                                @endif Style Costing <b>(#{{$item->stl_no}})</b> Approval</h6>
                                                <div><b>{{$stage}}</b></div>
                                                <div>
                                                    <small class="float-left">{{$user}}</small>
                                                    @if(date('Y-m-d') == date('Y-m-d',strtotime($item->has_process->created_at)))
                                                    <small class="float-right">{{ date('h:i A',strtotime($item->has_process->created_at)) }}</small>
                                                    @else
                                                    <small class="float-right">{{ date('d-m-Y',strtotime($item->has_process->created_at)) }}</small>
                                                    @endif
                                                </div>

                                            </div>
                                        </div>
                                    </a>
                            @endforeach
                        @endif
                        <!-- End :: Style Costing Notification -->


                    </div>
                </div>
                @endif
                <!-- End:: Merchandise Notification Group -->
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
