@php
    $merchandise_notification = merchandise_approval_notification();
    $count_notification = count(Auth::user()->unreadNotifications) +  $merchandise_notification->total_notification;
@endphp

@if($count_notification > 0)
<ul class="navbar-nav ml-auto navbar-list">
   <li class="nav-item">
       <a href="#" class="search-toggle iq-waves-effect inline">
       <i class="las la-bell icon-28"></i>
       <span class="bg-danger @if($count_notification > 0) dots @endif"></span>
       </a>
       <div class="iq-sub-dropdown">
          <div class="iq-card shadow-none m-0">
             <div class="iq-card-body p-0 ">
                <div class="bg-primary p-3">
                    <a href="javascript::void(0);">
                   <h5 class="mb-0 text-white">All Approval<small class="badge  badge-light float-right pt-1">{{ $count_notification }}</small></h5>
                  </a>
                </div>


                <!-- Start:: Merchandise Notification Group -->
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

                        <!-- Start :: Order Costing Notification -->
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
                        <!-- End :: Order Costing Notification -->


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

                        <!-- Start :: Sales Contract Notification -->
                        @if(count($merchandise_notification->sales_contract_amendment_approval) > 0)
                            @foreach ($merchandise_notification->sales_contract_amendment_approval as $item)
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
                                    <a href="{{ $item->has_process->status == 0 ? url('merch/sales_contract/apporval_list') : url('merch/sales_contract/sales_contract_list') }}" class="iq-sub-card" >
                                        <div class="media align-items-center">
                                            <div data-toggle="tooltip" data-placement="top" title="{{$status}}" class="{{$bg_color}}" style="width: 35px; height: 35px;border-radius: 50%;color:white;font-size:14px;display: flex;justify-content: center;align-items: center;">
                                                {{substr($status, 0, 1)}}
                                            </div>
                                            <div class="media-body ml-3">
                                                
                                                <h6 class="">Sales Contract <b>{{$item->get_contract->lc_contract_no}} Amendment No {{$item->amend_no}}</b> Approval</h6>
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

                        @foreach (Auth::user()->unreadNotifications as $key => $notification)
                        @if(isset($notification->data['sample']))
                        <a href="{{ url('merch/sample/sample_requisition_list')}}" class="iq-sub-card notification-select" data-id="{{ $notification->id }}">
                            <div class="media align-items-center">
                                <div class="bg-primary" style="width: 35px; height: 35px;border-radius: 50%;color:white;font-size:14px;display: flex;justify-content: center;align-items: center;">
                                    {{ $key+1 }}
                                </div>
                                <div class="media-body ml-3">
                                    <h6 class="">This <b>{{ $notification->data['sample'] }}</b> {{$notification->data['message']}} <b>{{$notification->data['stage']}}</b> stage</h6>
                                    <div>
                                        @if(date('Y-m-d') == date('Y-m-d',strtotime($notification->created_at)))
                                        <small class="float-left text-muted">{{ date('h:i A',strtotime($notification->created_at)) }}</small>
                                        @else
                                        <small class="float-left text-muted">{{ date('d-m-Y',strtotime($notification->created_at)) }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                        @else  
                        <a href="{{ $notification->data['url'] }}" class="iq-sub-card notification-select" data-id="{{ $notification->id }}">
                            <div class="media align-items-center">
                                <div class="bg-primary" style="width: 35px; height: 35px;border-radius: 50%;color:white;font-size:14px;display: flex;justify-content: center;align-items: center;">
                                    {{ $key+1 }}
                                </div>
                                <div class="media-body ml-3">
                                    <h6 class="">{!! $notification->data['title'] !!}</h6>
                                    <div>
                                        @if(date('Y-m-d') == date('Y-m-d',strtotime($notification->created_at)))
                                        <small class="float-left text-muted">{{ date('h:i A',strtotime($notification->created_at)) }}</small>
                                        @else
                                        <small class="float-left text-muted">{{ date('d-m-Y',strtotime($notification->created_at)) }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                        @endif
                        @endforeach
                    </div>
                </div>
                <!-- End:: Merchandise Notification Group -->
             </div>
          </div>
       </div>
   </li>

</ul>
@endif

@push('js')
    <script>
        $(document).on('click', '.notification-select', function(){
            let id = $(this).data('id');
            if(id != null){
                $.ajax({
                    type: "GET",
                    url: '{{ url("/notification-readable") }}',
                    data: {
                        id: id
                    },
                    success: function(response)
                    {
                      console.log(response)
                    },
                    error: function (reject) {
                      $.notify(reject, 'error')
                    }
                });
            }
            console.log(id)
        });
    </script>
@endpush
