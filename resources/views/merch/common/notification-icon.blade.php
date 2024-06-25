@php
    $count_notification = count(Auth::user()->unreadNotifications);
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
                        <a href="{{ $notification->data['url'] ?? '' }}" class="iq-sub-card notification-select" data-id="{{ $notification->id }}">
                            <div class="media align-items-center">
                                <div class="bg-primary" style="width: 35px; height: 35px;border-radius: 50%;color:white;font-size:14px;display: flex;justify-content: center;align-items: center;">
                                    {{ $key+1 }}
                                </div>
                                <div class="media-body ml-3">
                                    <h6 class="">{!! $notification->data['title'] ?? '' !!}</h6>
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
