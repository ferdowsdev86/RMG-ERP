@if (Auth::user()->unreadNotifications->count() > 0)
    <ul class="navbar-nav ml-auto navbar-list">

        <li class="nav-item">
            <a href="#" class="search-toggle iq-waves-effect inline">
                {{-- <i class="fa fa-bell"></i> --}}
                <i class="las la-bell icon-28"></i>
                {{-- <i class="lab la-atlassian icon-28"></i> --}}
                <span class="bg-danger @if (Auth::user()->unreadNotifications->count() > 0) dots @endif"></span>
            </a>
            <div class="iq-sub-dropdown">
                <div class="iq-card shadow-none m-0">
                    <div class="iq-card-body p-0 ">
                        <div class="bg-primary p-3">
                            <a href="javascript::void();">
                                <h5 class="mb-0 text-white">All Notifications<small
                                        class="badge  badge-light float-right pt-1">{{ Auth::user()->unreadNotifications->count() }}</small>
                                </h5>
                            </a>
                        </div>
                        <div class='w-100'>
                            <div class="w-100" style="height: 200px;overflow-y:scroll;">
                                @foreach (Auth::user()->unreadNotifications as $key => $notification)
                                    @if (isset($notification->data['sample']))
                                        <a href="{{ url('merch/sample/sample_requisition_list') }}" class="iq-sub-card">
                                            <div class="media align-items-center">
                                                <div class="bg-primary"
                                                    style="width: 35px; height: 35px;border-radius: 50%;color:white;font-size:14px;display: flex;justify-content: center;align-items: center;">
                                                    {{ $key + 1 }}
                                                </div>
                                                <div class="media-body ml-3">
                                                    <h6 class="">This <b>{{ $notification->data['sample'] }}</b>
                                                        {{ $notification->data['message'] }}
                                                        <b>{{ $notification->data['stage'] }}</b> stage</h6>
                                                    <div>
                                                        @if (date('Y-m-d') == date('Y-m-d', strtotime($notification->created_at)))
                                                            <small
                                                                class="float-left text-muted">{{ date('h:i A', strtotime($notification->created_at)) }}</small>
                                                        @else
                                                            <small
                                                                class="float-left text-muted">{{ date('d-m-Y', strtotime($notification->created_at)) }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    @else
                                        <a href="{{ $notification->data['url'] ?? '' }}" class="iq-sub-card">
                                            <div class="media align-items-center">
                                                <div class="bg-primary"
                                                    style="width: 35px; height: 35px;border-radius: 50%;color:white;font-size:14px;display: flex;justify-content: center;align-items: center;">
                                                    {{ $key + 1 }}
                                                </div>
                                                <div class="media-body ml-3">
                                                    <h6 class="">{{ $notification->data['title'] ?? '' }}</h6>
                                                    <div>
                                                        @if (date('Y-m-d') == date('Y-m-d', strtotime($notification->created_at)))
                                                            <small
                                                                class="float-left text-muted">{{ date('h:i A', strtotime($notification->created_at)) }}</small>
                                                        @else
                                                            <small
                                                                class="float-left text-muted">{{ date('d-m-Y', strtotime($notification->created_at)) }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                            <div class="p-3 d-flex align-items-center justify-content-between"
                                style="border-top: 1px solid #ddd;
                        border-radius: 0;">
                                <a href="{{ url('mark-all-notification-read') }}" class="btn btn-sm btn-primary  ">
                                    <b><i class="fa fa-check"></i>Mark All As Read</b>
                                </a>
                                <a href="{{ url('delete-all-notification') }}" class="btn btn-sm btn-danger ">
                                    <b><i class="fa fa-trash"></i>Delete All</b>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

    </ul>
@endif
